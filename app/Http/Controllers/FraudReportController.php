<?php

namespace App\Http\Controllers;

use App\Models\FraudReport;
use App\Support\PanelSecurity;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

/**
 * Reporting a fake centre, a fake certificate, or money the Council never asked
 * for - and the office's side of it.
 *
 * A report may be made without giving a name. Someone reporting the centre they
 * study at has something to lose, and a report the Council can check is worth
 * having whether or not it is signed.
 */
class FraudReportController extends Controller
{
    /* --------------------------------- Public -------------------------------- */

    public function form()
    {
        return view('report-fraud', ['kinds' => FraudReport::KINDS]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'kind' => 'required|in:' . implode(',', array_keys(FraudReport::KINDS)),
            'subject' => 'required|string|min:5|max:200',
            'details' => 'required|string|min:20|max:4000',
            'about_centre' => 'nullable|string|max:200',
            'about_person' => 'nullable|string|max:200',
            'about_document' => 'nullable|string|max:100',
            'is_anonymous' => 'nullable|boolean',
            'reporter_name' => 'nullable|string|max:120',
            'reporter_phone' => ['nullable', 'string', 'regex:/^(\+?91[\s\-]?)?[6-9]\d{9}$/'],
            'reporter_email' => 'nullable|email|max:150',
            'evidence' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:5120',
        ], [
            'kind.required' => 'Choose what you are reporting.',
            'subject.required' => 'Write one line saying what happened.',
            'subject.min' => 'Write a little more in the one-line summary.',
            'details.required' => 'Please describe what happened.',
            'details.min' => 'Please write a few sentences, so the office can actually check it.',
            'reporter_phone.regex' => 'Please enter a valid 10-digit mobile number, or leave it blank.',
            'evidence.mimes' => 'Attach a PDF or a photo (JPG or PNG).',
            'evidence.max' => 'The attachment must be 5 MB or smaller.',
        ]);

        $anonymous = (bool) ($data['is_anonymous'] ?? false);
        $fields = [
            'kind' => $data['kind'],
            'subject' => trim($data['subject']),
            'details' => trim($data['details']),
            'about_centre' => trim((string) ($data['about_centre'] ?? '')) ?: null,
            'about_person' => trim((string) ($data['about_person'] ?? '')) ?: null,
            'about_document' => trim((string) ($data['about_document'] ?? '')) ?: null,
            'is_anonymous' => $anonymous,
            // Asked to stay anonymous means exactly that: the contact fields are
            // not stored at all, not merely hidden from the list.
            'reporter_name' => $anonymous ? null : (trim((string) ($data['reporter_name'] ?? '')) ?: null),
            'reporter_phone' => $anonymous ? null : (trim((string) ($data['reporter_phone'] ?? '')) ?: null),
            'reporter_email' => $anonymous ? null : (trim((string) ($data['reporter_email'] ?? '')) ?: null),
            'status' => 'new',
            'ip' => $request->ip(),
        ];

        if ($file = $request->file('evidence')) {
            $fields['evidence_path'] = $file->store('fraud-evidence', 'public');
            $fields['evidence_name'] = basename($file->getClientOriginalName());
        }

        $report = FraudReport::create($fields);

        \App\Support\FormNotifier::submitted('fraud report', [
            'What' => $report->kindLabel(),
            'Summary' => $report->subject,
            'Centre named' => $report->about_centre,
            'Person named' => $report->about_person,
            'Document' => $report->about_document,
            'Reported by' => $anonymous ? 'Anonymous' : ($report->reporter_name ?: 'Not given'),
        ], $report->reporter_email, $report->reporter_name, 'FR-' . $report->id);

        return redirect()->route('report-fraud')->with('fraud_ref', 'FR-' . $report->id);
    }

    /* --------------------------------- Office -------------------------------- */

    public function manage(Request $request)
    {
        $only = (string) $request->query('status', '');

        return view('panel.fraud-reports', [
            'rows' => FraudReport::query()
                ->when(array_key_exists($only, FraudReport::STATUSES), fn ($q) => $q->where('status', $only))
                ->orderByDesc('id')->limit(500)->get(),
            'statuses' => FraudReport::STATUSES,
            'only' => $only,
            'counts' => ['all' => FraudReport::count(), 'open' => FraudReport::open()->count()],
        ]);
    }

    public function setStatus(Request $request, int $id)
    {
        $data = $request->validate([
            'status' => 'required|in:' . implode(',', array_keys(FraudReport::STATUSES)),
            'office_note' => 'nullable|string|max:2000',
        ]);

        $report = FraudReport::findOrFail($id);
        $report->update([
            'status' => $data['status'],
            'office_note' => trim((string) ($data['office_note'] ?? '')) ?: $report->office_note,
            'handled_by' => Auth::guard('admin')->id(),
            'handled_at' => now(),
        ]);
        $this->audit('admin.fraud_report.status', ['id' => $report->id, 'status' => $report->status]);

        return back()->with('success', 'Report FR-' . $report->id . ' marked "' . $report->statusLabel() . '".');
    }

    /** The attachment, for the office only. */
    public function evidence(int $id)
    {
        $report = FraudReport::findOrFail($id);
        $disk = Storage::disk('public');
        if (!$report->evidence_path || !$disk->exists($report->evidence_path)) {
            abort(404, 'No attachment on this report.');
        }

        return response()->download($disk->path($report->evidence_path), $report->evidence_name ?: 'evidence');
    }

    private function audit(string $action, array $meta = []): void
    {
        $a = Auth::guard('admin')->user();
        PanelSecurity::audit('admin', $a?->getAuthIdentifier(), $a->adminemail ?? null, $action, $meta);
    }
}
