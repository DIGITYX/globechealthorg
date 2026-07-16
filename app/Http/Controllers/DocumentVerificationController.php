<?php

namespace App\Http\Controllers;

use App\Models\AddInstitute;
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
