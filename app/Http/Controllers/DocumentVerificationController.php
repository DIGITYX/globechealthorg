<?php

namespace App\Http\Controllers;

use App\Models\AddInstitute;
use App\Models\DocumentAuthentication;
use App\Models\InstituteDocument;
use App\Models\InstituteStudentPersonalDetails;
use App\Models\OnlineApplication;
use App\Models\StudentDocument;
use App\Models\StudentPersonalDetails;
use Illuminate\Http\Request;

class DocumentVerificationController extends Controller
{
    public function show(string $token)
    {
        $document = StudentDocument::where('qr_token', $token)->firstOrFail();
        return view('verification.document', ['document' => $document, 'student' => $this->student($document)]);
    }

    public function showInstitute(string $token)
    {
        $document = InstituteDocument::where('qr_token', $token)->firstOrFail();
        $institute = AddInstitute::where('institute_code', $document->institute_code)->first();
        return view('verification.institute-document', compact('document', 'institute'));
    }

    /**
     * PUBLIC Verify LANDING — type or scan an Auth No (or a barcode value,
     * which equals the Auth No) and jump to its verify page.
     *
     * This is how a scanned BARCODE value is checked. It is public only; the
     * admin scanner is untouched (guardrail G6).
     */
    public function authLanding(Request $request)
    {
        $authNo = strtoupper(trim((string) $request->query('auth_no', '')));
        if ($authNo !== '') {
            return redirect()->route('verify-auth', $authNo);
        }

        return view('verification.auth-landing');
    }

    /**
     * PUBLIC Auth-No verification — registry driven (docs/DOCUMENT_AUTHENTICATION_SYSTEM.md §8/§9).
     *
     * Looks the Auth No up in document_authentications and renders the result
     * from the frozen registry snapshot ONLY — no joins to the content tables.
     */
    public function verifyByAuthNo(string $authNo)
    {
        $authNo = strtoupper(trim($authNo));
        $document = DocumentAuthentication::where('auth_no', $authNo)->first();

        $result = match (true) {
            $document === null => 'INVALID',
            $document->status === DocumentAuthentication::STATUS_CANCELLED => 'CANCELLED',
            $document->status === DocumentAuthentication::STATUS_DUPLICATE => 'DUPLICATE',
            $document->status === DocumentAuthentication::STATUS_REISSUED => 'REISSUED',
            default => 'VERIFIED',
        };

        return view('verification.auth-document', [
            'document' => $document,
            'result' => $result,
            'authNo' => $authNo,
            'verifiedAt' => now(),
        ]);
    }

    public function scanner()
    {
        return view('verification.scanner');
    }

    public function scan(Request $request)
    {
        $request->validate(['barcode' => ['required', 'string', 'max:100']]);
        $document = StudentDocument::where('barcode_value', trim($request->barcode))->first();
        return view('verification.scanner', compact('document'));
    }

    private function student(StudentDocument $document): mixed
    {
        return match ($document->student_type) {
            'admin' => StudentPersonalDetails::where('applicant_enrollment_no', $document->enrollment_no)->first(),
            'institute' => InstituteStudentPersonalDetails::where('applicant_enrollment_no', $document->enrollment_no)->first(),
            'online' => OnlineApplication::where('online_applicant_enrollment_no', $document->enrollment_no)->first(),
            default => null,
        };
    }
}
