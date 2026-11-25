<?php

namespace App\Http\Controllers;

use App\Models\AffiliationApplication;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\URL;

/**
 * Public "Application for Affiliation" form (Institute Zone → online
 * affiliation). The form itself is generated from AffiliationApplication::steps()
 * — the same field list drives the Blade page, the validation below and the
 * admin review — so there is only one place to change a question.
 */
class AffiliationController extends Controller
{
    /**
     * Server-side rules for the whole multi-step form, built from the shared
     * field list. Required fields come from the config (including `r_if`,
     * which makes a field required only while another field holds a value),
     * and files are checked against the per-type size caps the page
     * advertises — JPG/JPEG 100 KB and PDF 300 KB are the only uploads this
     * form accepts.
     *
     * @param array|null $input the submitted values, needed for `r_if`
     */
    public static function rules(?array $input = null): array
    {
        $rules = [];
        $input = $input ?? [];

        foreach (AffiliationApplication::steps() as $step) {
            foreach ($step['f'] as $field) {
                if (!empty($field['k'])) {
                    $key = $field['k'];
                    $type = $field['t'] ?? 'text';
                    $required = !empty($field['r']);

                    // r_if: only mandatory while the gate field has a value
                    // (e.g. the receipt no. and payment date once a payment
                    // mode is chosen).
                    if (!$required && !empty($field['r_if'])) {
                        $required = trim((string) ($input[$field['r_if']] ?? '')) !== '';
                    }

                    if ($type === 'file') {
                        $base = [self::fileSizeRule()];
                        // Photograph / logo fields are images only, exactly as
                        // their `accept` attribute says; every other upload is
                        // a document (JPG or PDF).
                        $mimes = !empty($field['img']) ? 'jpg,jpeg' : AffiliationApplication::DOC_MIMES;
                        if (!empty($field['multi'])) {
                            $rules[$key] = ($required ? 'required' : 'nullable') . '|array';
                            $rules[$key . '.*'] = array_merge(['file', 'mimes:' . $mimes], $base);
                        } else {
                            $rules[$key] = array_merge(
                                [$required ? 'required' : 'nullable', 'file', 'mimes:' . $mimes],
                                $base
                            );
                        }
                        continue;
                    }

                    if ($type === 'consent') {
                        // The checkbox sends "Yes"; it has to be ticked.
                        $rules[$key] = $required ? 'required|in:Yes' : 'nullable';
                        continue;
                    }

                    if ($type === 'email') {
                        $rules[$key] = ($required ? 'required' : 'nullable') . '|email|max:255';
                        continue;
                    }

                    if ($type === 'date') {
                        $rules[$key] = ($required ? 'required' : 'nullable') . '|date';
                        continue;
                    }

                    if ($type === 'year') {
                        $rules[$key] = ($required ? 'required' : 'nullable') . '|integer|min:1950|max:' . now()->year;
                        continue;
                    }

                    if ($type === 'number') {
                        $rules[$key] = ($required ? 'required' : 'nullable') . '|integer|min:0|max:99999';
                        continue;
                    }

                    $max = $type === 'area' ? 2000 : 255;
                    $rules[$key] = ($required ? 'required' : 'nullable') . '|string|max:' . $max;
                    continue;
                }

                if (!empty($field['tbl'])) {
                    foreach (AffiliationApplication::infraRows() as $rowKey => $rowLabel) {
                        foreach (AffiliationApplication::infraCols() as $colKey => $colLabel) {
                            $rules['inf_' . $rowKey . '_' . $colKey] = 'nullable|integer|min:0|max:999999';
                        }
                    }
                }

                if (!empty($field['rep'])) {
                    $rep = $field['rep'];
                    $rules[$rep] = (!empty($field['r']) ? 'required' : 'nullable') . '|array';
                    $rules[$rep . '.*.' . 'name'] = 'required|string|max:255';
                    foreach ($field['cols'] as $col) {
                        if ($col[0] !== 'name') {
                            $rules[$rep . '.*.' . $col[0]] = 'nullable|string|max:500';
                        }
                    }
                }
            }
        }

        return $rules;
    }

    /**
     * Size cap rule: JPG/JPEG 100 KB, PDF 300 KB — the only types this form
     * takes, so nothing is ever allowed near 5 MB. A closure so one `.*`
     * rule can still judge each uploaded file by its own extension.
     */
    protected static function fileSizeRule(): \Closure
    {
        return function ($attribute, $value, $fail) {
            if (!$value instanceof \Illuminate\Http\UploadedFile || !$value->isValid()) {
                return;
            }

            $extension = strtolower($value->getClientOriginalExtension() ?: (string) $value->extension());
            $maxKb = AffiliationApplication::maxKb($extension);

            if ($value->getSize() > $maxKb * 1024) {
                $label = in_array($extension, ['jpg', 'jpeg'], true)
                    ? 'JPG/JPEG'
                    : strtoupper($extension ?: 'File');
                $fail($label . ' files must be ' . AffiliationApplication::maxKbLabel($maxKb) . ' or smaller.');
            }
        };
    }

    /**
     * Store one application. Answers go into `payload`, documents into
     * `files` on the public disk, and the applicant gets the application
     * reference back.
     */
    public function Store(Request $request)
    {
        $data = $request->validate($this->rules($request->all()), [
            'required' => 'Please fill in :attribute.',
            'email' => ':attribute must be a valid email address.',
            'mimes' => ':attribute must be a JPG image or a PDF.',
            'max' => ':attribute may not be larger than 5 MB.',
            'in' => 'Please accept the :attribute to continue.',
            'pay_ref.required' => 'Enter the receipt / draft / cheque / transaction no. — required once a payment mode is selected.',
            'pay_date.required' => 'Enter the payment date — required once a payment mode is selected.',
            'st.required' => 'Add at least one staff member.',
            'gb.required' => 'Add at least one governing body member.',
            'st.*.name.required' => 'Every staff row needs a name.',
            'gb.*.name.required' => 'Every governing body row needs a name.',
        ]);

        $labels = AffiliationApplication::fieldLabels();

        // Everything except the uploads and the repeaters/infrastructure (kept
        // structured) lands in the payload exactly as answered.
        $payload = [];
        foreach ($request->all() as $key => $value) {
            if (!isset($labels[$key]) || !is_scalar($value)) {
                continue;
            }
            $value = trim((string) $value);
            if ($value !== '') {
                $payload[$key] = $value;
            }
        }

        foreach (AffiliationApplication::infraRows() as $rowKey => $rowLabel) {
            foreach (AffiliationApplication::infraCols() as $colKey => $colLabel) {
                $key = 'inf_' . $rowKey . '_' . $colKey;
                $value = $request->input($key);
                if ($value !== null && trim((string) $value) !== '') {
                    $payload[$key] = trim((string) $value);
                }
            }
        }

        foreach (['st' => 'st', 'gb' => 'gb'] as $rep) {
            $rows = [];
            foreach ((array) $request->input($rep, []) as $row) {
                if (!is_array($row)) {
                    continue;
                }
                $row = array_filter(array_map(
                    fn ($value) => is_scalar($value) ? trim((string) $value) : '',
                    $row
                ), fn ($value) => $value !== '');
                if ($row) {
                    $rows[] = $row;
                }
            }
            if ($rows) {
                $payload[$rep] = $rows;
            }
        }

        $application = AffiliationApplication::create([
            'reference' => AffiliationApplication::makeReference(),
            'org_name' => $payload['org_name'] ?? null,
            'email' => $payload['email'] ?? null,
            'phone' => $payload['mobile'] ?? ($payload['landline'] ?? null),
            'state' => $payload['state'] ?? null,
            'head_name' => $payload['head_name'] ?? null,
            'payload' => $payload,
            'status' => 'pending',
        ]);

        // Documents are stored per application so the admin review can list and
        // download exactly what was uploaded with this form.
        $files = [];
        foreach (AffiliationApplication::fieldLabels() as $key => $label) {
            if (!$request->hasFile($key)) {
                continue;
            }
            $uploaded = $request->file($key);
            $uploaded = is_array($uploaded) ? $uploaded : [$uploaded];
            foreach ($uploaded as $file) {
                if ($file && $file->isValid()) {
                    $files[$key][] = $file->store('affiliation-documents/' . $application->id, 'public');
                }
            }
        }

        if ($files) {
            $application->files = $files;
            $application->save();
        }

        \App\Support\FormNotifier::submitted('affiliation application', [
            'Reference' => $application->reference,
            'Institute' => $application->org_name,
            'Head of institute' => $application->head_name,
            'State' => $application->state,
            'Phone' => $application->phone,
            'Email' => $application->email,
            'Documents uploaded' => $files ? count($files, COUNT_RECURSIVE) - count($files) : 0,
        ], $application->email, $application->head_name ?: $application->org_name, $application->reference);

        return response()->json([
            'status' => 200,
            'message' => 'Your application for affiliation has been received.',
            'reference' => $application->reference,
            // The success panel's "Print Acknowledgement" downloads this PDF
            // instead of printing the whole web page. Temporary and signed, so
            // no login is needed and the link is not guessable.
            'acknowledgement_url' => URL::temporarySignedRoute(
                'affiliation-acknowledgement',
                now()->addDays(7),
                ['application' => $application->id]
            ),
        ]);
    }

    /**
     * Download one submitted application as a PDF acknowledgement — the form
     * with its answers, not the website around it. Reached through the signed
     * URL returned by Store().
     */
    public function Acknowledgement(AffiliationApplication $application)
    {
        $pdf = Pdf::loadView('aboutus.affiliation-acknowledgement-pdf', [
            'application' => $application,
        ]);

        return $pdf->download('Affiliation-Acknowledgement-' . $application->reference . '.pdf');
    }
}
