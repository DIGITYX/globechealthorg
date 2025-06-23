<?php

namespace App\Http\Controllers;

use App\Models\AddInstitute;
use App\Models\AdmissionAcademicDetails;
use App\Models\CreateDepartment;
use App\Models\OnlineApplication;
use App\Models\StudentPersonalDetails;
use Illuminate\Http\Request;

class StudentSupportController extends Controller
{
    public function StudentMarksheet()
    {
        return view('studentsupport.marksheet');
    }
    public function StudentCertificate()
    {
        return view('studentsupport.student-certificate');
    }

    public function Onlineapply()
    {
        $allDepartments = CreateDepartment::all();
        $allInstitute = AddInstitute::select('institute_name')->get();
        return view('studentsupport.student-portal', compact('allDepartments', 'allInstitute'));
    }

    public function onlineApplication(Request $request)
    {
        $getData = $request->validate([
            'applicant-name' => 'required|min:2',
            'applicant-father-name' => 'required|min:2',
            'applicant-mother-name' => 'required|min:2',
            'applicant-mobile-number' => 'required|numeric|digits:10',
            'applicant-email-id' => 'required|email',
            'applicant-Aadhaar' => 'required|numeric|digits:12',
            'applicant-caste' => 'required',
            'inlineRadioOptions' => 'required',
            'applicant-religion' => 'required',
            'applicant-physicall' => 'required',
            'applicant-BG' => 'required',
            'applicant-CD' => 'required',
            'applicant-CHcourse' => 'required',
            'applicant-CSession' => 'required',
            'applicant-CHMonths' => 'required',
            'applicant-DOB' => 'required',
            'applicant-profile' => 'required|mimes:jpg,png,jpeg|max:300',
            'applicant-aadhaar' => 'required|mimes:pdf',
            'applicant-Nationality' => 'required',
            'online-applicant-district' => 'required',
            'online-applicant-village' => 'required',
            'online-applicant-post' => 'required',
            'online-applicant-city' => 'required',
            'online-applicant-zip' => 'required',
            'online-applicant-state' => 'required',
            'applicant-institute' => 'required',
        ], [
            'applicant-name.required' => 'Please enter your name.',
            'applicant-name.min' => 'Please enter your full name.',
            'applicant-father-name.required' => 'Please enter your father name.',
            'applicant-father-name.min' => 'Please enter your father full name.',
            'applicant-mother-name.required' => 'Please enter your mother name.',
            'applicant-mother-name.min' => 'Please enter your mother full name.',
            'applicant-mobile-number.required' => 'Please enter your mobile number.',
            'applicant-mobile-number.digits' => 'Please enter your 10 digit mobile number.',
            'applicant-mobile-number.numeric' => 'Mobile number should be numeric.',
            'applicant-email-id.required' => 'Please enter your email id.',
            'applicant-email-id.email' => 'Please enter your valid email id.',
            'applicant-Aadhaar.required' => 'Please enter your Aadhaar number.',
            'applicant-Aadhaar.numeric' => 'Aadhaar number should be numeric.',
            'applicant-Aadhaar.digits' => 'Please enter valid aadhaar number.',
            'applicant-caste.required' => 'Please select your caste.',
            'inlineRadioOptions.required' => 'Please select your category.',
            'applicant-religion.required' => 'Please select your religion.',
            'applicant-physicall.required' => 'Please select your physical status.',
            'applicant-BG.required' => 'Please select your Blood Group.',
            'applicant-CD.required' => 'Please select your course department.',
            'applicant-Nationality.required' => 'Please select your Nationality.',
            'online-applicant-district.required' => 'Please enter your district.',
            'online-applicant-village.required' => 'Please enter your village.',
            'online-applicant-city.required' => 'Please enter your city.',
            'online-applicant-zip.required' => 'Please enter your pin code.',
            'applicant-CHcourse.required' => 'Please select your course.',
            'applicant-CSession.required' => 'Please select your session.',
            'applicant-CHMonths.required' => 'Please select your month.',
            'applicant-DOB.required' => 'Please select your date of birth.',
            'applicant-profile.required' => 'Please upload your profile picture.',
            'applicant-profile.mimes' => 'Please upload only jpg, png, jpeg image.',
            'applicant-profile.max' => 'Profile picture size should not be more than 300 KB.',
            'applicant-aadhaar.required' => 'Please upload your aadhaar document.',
            'applicant-aadhaar.mimes' => 'Please upload only pdf document.',
            'online-applicant-post.required' => 'Please enter your post office.',
            'online-applicant-state.required' => 'Please select your state.',
            'applicant-institute.required' => 'Please select your institute.',
        ]);

        $matchData = [
            'online_applicant_enrollment_no' => 'G' . rand(100000000, 999999999),
            'online_applicant_applicstion_no' => rand(1000000000, 9999999999),
            'online_applicant_name' => $getData['applicant-name'],
            'online_applicant_father_name' => $getData['applicant-father-name'],
            'online_applicant_mother_name' => $getData['applicant-mother-name'],
            'online_applicant_mobile_no' => $getData['applicant-mobile-number'],
            'online_applicant_email_id' => $getData['applicant-email-id'],
            'online_applicant_aadhaar' => $getData['applicant-Aadhaar'],
            'online_applicant_caste' => $getData['applicant-caste'],
            'online_applicant_gender' => $getData['inlineRadioOptions'],
            'online_applicant_religion' => $getData['applicant-religion'],
            'online_applicant_physical_status' => $getData['applicant-physicall'],
            'online_applicant_bg' => $getData['applicant-BG'],
            'online_applicant_cd' => $getData['applicant-CD'],
            'online_applicant_nationality' => $getData['applicant-Nationality'],
            'online_applicant_district' => $getData['online-applicant-district'],
            'online_applicant_village' => $getData['online-applicant-village'],
            'online_applicant_city' => $getData['online-applicant-city'],
            'online_applicant_zip' => $getData['online-applicant-zip'],
            'online_applicant_chcourse' => $getData['applicant-CHcourse'],
            'online_applicant_csession' => $getData['applicant-CSession'],
            'online_applicant_chmonths' => $getData['applicant-CHMonths'],
            'online_applicant_dob' => $getData['applicant-DOB'],
            'online_applicant_post' => $getData['online-applicant-post'],
            'online_applicant_state' => $getData['online-applicant-state'],
            'applicant_institute' => $getData['applicant-institute'],
        ];

        if ($request->hasFile('applicant-profile')) {
            $matchData['online_applicant_profile'] = $request->file('applicant-profile')->store('studentdetails', 'public');
        }

        if ($request->hasFile('applicant-aadhaar')) {
            $matchData['online_applicant_aadhaar_document'] = $request->file('applicant-aadhaar')->store('studentdetails', 'public');
        }

        session()->forget('applicationo');
        $onlineApplication = OnlineApplication::create($matchData);
        $application_no = $onlineApplication->online_applicant_applicstion_no;
        session()->put('applicationo', $application_no);
        return redirect()->route('online-application-academic-details');
    }

    public function OnlineapplyAcademicdetails()
    {
        return view('studentsupport.online-admission-academic-details');
    }

    public function Onlineapplicationstatuscheck()
    {
        return view('studentsupport.status-check');
    }

    public function onlineApplicationAcademicdetails(Request $request)
    {
        $request->validate([
            'last-qualification' => 'required',
            'class-tenth-document' => 'required|max:30',
            'class-twelveth-document' => 'nullable|max:30',
            'diploma-document' => 'nullable|max:30',
        ], [
            'last-qualification.required' => 'Please select your last qualification',
            'class-tenth-document.max' => 'File size should not be greater than 30KB',
            'class-tenth-document.required' => 'Please upload class 10th document',
            'class-twelveth-document.max' => 'File size should not be greater than 30KB for 12th document',
            'diploma-document.max' => 'File size should not be greater than 30KB for diploma document',
        ]);

        if (!$request->input('application_no')) {
            return back()->with('error', 'Please sumit the personal details first!');
        }

        $matchData = [
            'application_no' => $request->input('application_no'),
            'last_qualification' => $request->input('last-qualification'),
        ];

        if ($request->hasFile('class-tenth-document')) {
            $matchData['class_tenth'] = $request->file('class-tenth-document')->store('studentdetails', 'public');
        }
        if ($request->hasFile('class-twelveth-document')) {
            $matchData['class_twelveth'] = $request->file('class-twelveth-document')->store('studentdetails', 'public');
        }
        if ($request->hasFile('diploma-document')) {
            $matchData['diploma'] = $request->file('diploma-document')->store('studentdetails', 'public');
        }

        $result = AdmissionAcademicDetails::create($matchData);
        $applicationno = $result->application_no;
        if ($result) {
            session()->forget('applicationo');
            return back()->with('success', 'Academic details saved successfully, Now you can check your application status')->with('new-applicationno', $applicationno);
        } else {
            return back()->with('error', 'Failed to save academic details');
        }
    }

    public function AdmissionStatusCheck(Request $request)
    {
        $request->validate([
            'student-application-no' => 'required|digits:10|integer',
            'student-dob' => 'required|date',
        ], [
            'student-application-no.required' => 'Please enter your application number',
            'student-application-no.digits' => 'Application number should be 10 digits',
            'student-application-no.integer' => 'Application number should be integer',
            'student-dob.required' => 'Please enter your date of birth',
            'student-dob.date' => 'Invalid date of birth',
        ]);

        $statusdata = OnlineApplication::where('online_applicant_applicstion_no', $request['student-application-no'])->where('online_applicant_dob', $request['student-dob'])->first();
        $status = $statusdata->status;
        if ($status == 'rejected') {
            return back()->with('rejected', 'Application rejected')->with('dueto', $statusdata->rejected_reason);
        } elseif ($status == 'approved') {
            return back()->with('approved', 'Congratulations! Your application is approved');
        } else {
            return back()->with('pending', 'Your application is pending');
        }
    }
}
