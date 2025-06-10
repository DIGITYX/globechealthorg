<?php

namespace App\Http\Controllers;

use App\Models\AdmissionAcademicDetails;
use App\Models\OnlineApplication;
use App\Models\StudentPersonalDetails;
use Illuminate\Http\Request;

class StudentSupportController extends Controller
{
    public function StudentIdCard($id)
    {
        $StudentDetails = StudentPersonalDetails::find($id);
        return view('studentsupport.idCard', compact('StudentDetails'));
    }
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
        return view('studentsupport.student-portal');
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
        ]);

        $matchData = [
            'online_applicant_enrollment_no' => rand(1000000000, 9999999999),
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
            'class-tenth-document' => 'required|array',
            'class-tenth-document.*' => 'mimes:pdf|max:30',
            'class-twelveth-document' => 'nullable|array',
            'class-twelveth-document.*' => 'mimes:pdf|max:30',
            'diploma-document' => 'nullable|array',
            'diploma-document.*' => 'mimes:pdf|max:30',
        ], [
            'last-qualification.required' => 'Please select your last qualification',
            'class-tenth-document.*.max' => 'File size should not be greater than 30KB',
            'class-tenth-document.*.mimes' => 'Only PDF file is allowed for 10th document',
            'class-tenth-document.required' => 'Please upload class 10th document',
            'class-twelveth-document.*.mimes' => 'Only PDF file is allowed for 12th document',
            'class-twelveth-document.*.max' => 'File size should not be greater than 30KB for 12th document',
            'diploma-document.*.mimes' => 'Only PDF file is allowed for diploma document',
            'diploma-document.*.max' => 'File size should not be greater than 30KB for diploma document',
        ]);

        $matchData = [
            'application_no' => $request->input('application_no'),
            'last_qualification' => $request->input('last-qualification'),
        ];

        if ($request->hasFile('class-tenth-document')) {
            $tenthDocuments = [];
            foreach ($request->file('class-tenth-document') as $file) {
                $tenthDocuments[] = $file->store('studentdetails', 'public');
            }
            $matchData['class_tenth'] = json_encode($tenthDocuments);
        }

        if ($request->hasFile('class-twelveth-document')) {
            $twelvethDocuments = [];
            foreach ($request->file('class-twelveth-document') as $file) {
                $twelvethDocuments[] = $file->store('studentdetails', 'public');
            }
            $matchData['class_twelveth'] = json_encode($twelvethDocuments);
        }

        if ($request->hasFile('diploma-document')) {
            $diplomaDocuments = [];
            foreach ($request->file('diploma-document') as $file) {
                $diplomaDocuments[] = $file->store('studentdetails', 'public');
            }
            $matchData['diploma'] = json_encode($diplomaDocuments);
        }

        $result = AdmissionAcademicDetails::create($matchData);

        if ($result) {
            session()->forget('applicationo');
            return back()->with('success', 'Academic details saved successfully');
        } else {
            return back()->with('error', 'Failed to save academic details');
        }
    }
}
