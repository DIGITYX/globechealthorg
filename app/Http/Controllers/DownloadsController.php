<?php

namespace App\Http\Controllers;

use App\Models\Download;
use App\Support\PanelSecurity;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

/**
 * The public downloads library, and the office's side of it.
 *
 * A file is served through this controller rather than by its storage URL, so a
 * file that has been switched off stops being reachable and every download is
 * counted. The office can then see which forms people actually use.
 */
class DownloadsController extends Controller
{
    /* --------------------------------- Public -------------------------------- */

    public function index()
    {
        $rows = Download::published()->get();

        return view('downloads', [
            'groups' => $rows->groupBy('category'),
            'categories' => Download::CATEGORIES,
            'total' => $rows->count(),
        ]);
    }

    /** Streams one file and counts it. Switched-off files are not served. */
    public function file(int $id)
    {
        $row = Download::where('is_active', true)->findOrFail($id);
        $disk = Storage::disk('public');
        if (!$row->file_path || !$disk->exists($row->file_path)) {
            abort(404, 'That file is no longer on the server. Please tell the office.');
        }
        // increment() and not save(): two people downloading at once must both count.
        DB::table('downloads')->where('id', $row->id)->increment('hits');

        return response()->download($disk->path($row->file_path), $row->file_name ?: 'download');
    }

    /* --------------------------------- Office -------------------------------- */

    public function manage(Request $request)
    {
        return view('panel.downloads', [
            'rows' => Download::orderBy('category')->orderBy('position')->orderByDesc('id')->get(),
            'categories' => Download::CATEGORIES,
            'edit' => $request->filled('edit') ? Download::find((int) $request->query('edit')) : null,
        ]);
    }

    public function save(Request $request, ?int $id = null)
    {
        $row = $id ? Download::findOrFail($id) : null;

        $data = $request->validate([
            'title' => 'required|string|min:3|max:200',
            'description' => 'nullable|string|max:500',
            'category' => 'required|in:' . implode(',', Download::CATEGORIES),
            'position' => 'nullable|integer|min:0|max:9999',
            // Only formats an office actually publishes. No archives and no
            // anything-executable: this file is handed to the whole public.
            'file' => ($row ? 'nullable' : 'required') . '|file|mimes:pdf,doc,docx,xls,xlsx,jpg,jpeg,png|max:10240',
        ], [
            'title.required' => 'Give the file a title people will recognise.',
            'category.in' => 'Choose one of the listed categories.',
            'file.required' => 'Choose the file to publish.',
            'file.mimes' => 'Only PDF, Word, Excel, JPG and PNG files can be published.',
            'file.max' => 'The file must be 10 MB or smaller.',
        ]);

        $fields = [
            'title' => trim($data['title']),
            'description' => trim((string) ($data['description'] ?? '')) ?: null,
            'category' => $data['category'],
            'position' => (int) ($data['position'] ?? 0),
            'uploaded_by' => Auth::guard('admin')->id(),
        ];

        if ($file = $request->file('file')) {
            // The old file is left on disk on purpose: a link already given out
            // keeps nothing, but the office can still see what was published.
            $fields['file_path'] = $file->store('downloads', 'public');
            $fields['file_name'] = basename($file->getClientOriginalName());
            $fields['file_size'] = $file->getSize();
            $fields['file_mime'] = $file->getClientMimeType();
        }

        if ($row) {
            $row->update($fields);
            $this->audit('admin.downloads.updated', ['id' => $row->id, 'title' => $row->title]);
            $msg = 'Saved.';
        } else {
            $row = Download::create($fields + ['is_active' => true]);
            $this->audit('admin.downloads.added', ['id' => $row->id, 'title' => $row->title]);
            $msg = 'Published. It is now on the downloads page.';
        }

        return redirect()->route('admin-downloads')->with('success', $msg);
    }

    /** On or off. A file is never deleted - a published document stays on record. */
    public function toggle(int $id)
    {
        $row = Download::findOrFail($id);
        $row->update(['is_active' => !$row->is_active]);
        $this->audit('admin.downloads.' . ($row->is_active ? 'shown' : 'hidden'), ['id' => $row->id, 'title' => $row->title]);

        return redirect()->route('admin-downloads')->with('success', $row->is_active
            ? '"' . $row->title . '" is on the downloads page again.'
            : '"' . $row->title . '" is off the downloads page. The file is kept.');
    }

    private function audit(string $action, array $meta = []): void
    {
        $a = Auth::guard('admin')->user();
        PanelSecurity::audit('admin', $a?->getAuthIdentifier(), $a->adminemail ?? null, $action, $meta);
    }
}
