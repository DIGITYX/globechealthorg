<?php

namespace App\Http\Controllers;

use App\Models\AddInstitute;
use App\Models\AddSign;
use App\Models\CreateCourse;
use App\Models\CreateDepartment;
use App\Models\InstituteStudentPersonalDetails;
use App\Models\MarksheetSubmit;
use App\Models\OldMarksheetSubmit;
use App\Models\OldStudentfromInstituteNew;
use App\Models\OldStudents;
use App\Models\Syllabus;
use Illuminate\Http\Request;

class InstituteController extends Controller
{
    public function index()
    {
        $instituteDocuments = AddInstitute::first();
        $allDepartments = CreateDepartment::all();
        $instituteStudents = InstituteStudentPersonalDetails::all();
        $oldstudents = OldStudents::all();
        $newoldStudents = OldStudentfromInstituteNew::all();
        return view('institute.dashboard', compact('instituteDocuments', 'allDepartments', 'instituteStudents', 'oldstudents', 'newoldStudents'));
    }

    public function AddInstituteStudentPersonalDetails(Request $request)
    {
        $getData = $request->validate(
            [
                'applicant-first-name' => 'required|min:2',
                'applicant-last-name' => 'required|min:2',
                'applicant-father-name' => 'required|min:2',
                'applicant-mother-name' => 'required|min:2',
                'applicant-mobile-no' => 'required|numeric|digits:10',
                'applicant-email-id' => 'required|email',
                'applicant-aadhaar-no' => 'required|numeric|digits:12',
                'applicant-caste' => 'required',
                'applicant-gender' => 'required',
                'applicant-religion' => 'required',
                'applicant-physicallychallenged' => 'required',
                'applicant-blood-grp' => 'required',
                'applicant-course-department' => 'required',
                'applicant-course' => 'required',
                'applicant-months' => 'required',
                'applicant-session' => 'required',
                'applicant-nationality' => 'required',
                'applicant-village' => 'required',
                'applicant-post' => 'required',
                'applicant-district' => 'required',
                'applicant-state' => 'required',
                'applicant-city' => 'required',
                'applicant-zip' => 'required|digits:6',
                'applicant-dob' => 'required',
                'applicant-profile-img' => 'required|mimes:png,jpg,jpeg|max:300',
                'applicant-aadhaar-img' => 'required|mimes:pdf',
                'applicant-centre' => 'required',
            ],
            [
                'applicant-first-name.required' => 'Please enter students first name.',
                'applicant-first-name.min' => 'First name should be at least 2 characters.',
                'applicant-last-name.required' => 'Please enter students last name.',
                'applicant-last-name.min' => 'Last name should be at least 2 characters.',
                'applicant-father-name.required' => 'Please enter students father name.',
                'applicant-father-name.min' => 'Father name should be at least 2 characters.',
                'applicant-mother-name.required' => 'Please enter student mother name.',
                'applicant-mother-name.min' => 'Mother name should be at least 2 characters.',
                'applicant-mobile-no.required' => 'Please enter student mobile number.',
                'applicant-mobile-no.numeric' => 'Mobile number should be numeric.',
                'applicant-mobile-no.digits' => 'Mobile number should be at least 10 digits.',
                'applicant-email-id.required' => 'Please enter student email id.',
                'applicant-email-id.email' => 'Invalid email id.',
                'applicant-aadhaar-no.required' => 'Please enter student aadhaar number.',
                'applicant-aadhaar-no.numeric' => 'Aadhaar number should be numeric.',
                'applicant-aadhaar-no.digits' => 'Aadhaar number should 12 digits long.',
                'applicant-caste.required' => 'Please select student caste.',
                'applicant-gender.required' => 'Please select student gender.',
                'applicant-religion.required' => 'Please select student religion.',
                'applicant-physicallychallenged.required' => 'Please select student physically challenged status.',
                'applicant-blood-grp.required' => 'Please select student blood group.',
                'applicant-course-department.required' => 'Please select student course department.',
                'applicant-course.required' => 'Please select student course.',
                'applicant-months.required' => 'Please select student months.',
                'applicant-session.required' => 'Please select student session.',
                'applicant-nationality.required' => 'Please select student nationality.',
                'applicant-district.required' => 'Please enter student district.',
                'applicant-village.required' => 'Please enter student village.',
                'applicant-post.required' => 'Please enter student post.',
                'applicant-state.required' => 'Please enter student state.',
                'applicant-city.required' => 'Please enter student city.',
                'applicant-zip.required' => 'Please enter student zip.',
                'applicant-zip.digits' => 'Pin code must be 6 digits long.',
                'applicant-dob.required' => 'Please enter DOB.',
                'applicant-profile-img.required' => 'Please upload student profile image.',
                'applicant-profile-img.mimes' => 'Only png, jpg, jpeg file is allowed.',
                'applicant-profile-img.max' => 'File size should not be greater than 300KB.',
                'applicant-aadhaar-img.required' => 'Please upload student aadhaar.',
                'applicant-aadhaar-img.mimes' => 'Only pdf file is allowed.',
                'applicant-centre.required' => 'Please select student centre.',
            ]
        );

        $matchData = [
            'application_no' => rand(1000000000, 9999999999),
            'applicant_enrollment_no' => 'G' . rand(100000000, 999999999),
            'applicant_first_name' => $getData['applicant-first-name'],
            'applicant_last_name' => $getData['applicant-last-name'],
            'applicant_father_name' => $getData['applicant-father-name'],
            'applicant_mother_name' => $getData['applicant-mother-name'],
            'applicant_mobile_no' => $getData['applicant-mobile-no'],
            'applicant_email_id' => $getData['applicant-email-id'],
            'applicant_aadhaar_no' => $getData['applicant-aadhaar-no'],
            'applicant_caste' => $getData['applicant-caste'],
            'applicant_gender' => $getData['applicant-gender'],
            'applicant_religion' => $getData['applicant-religion'],
            'applicant_physicallychallenged' => $getData['applicant-physicallychallenged'],
            'applicant_blood_grp' => $getData['applicant-blood-grp'],
            'applicant_course_department' => $getData['applicant-course-department'],
            'applicant_course' => $getData['applicant-course'],
            'applicant_course_month' => $getData['applicant-months'],
            'applicant_course_session' => $getData['applicant-session'],
            'applicant_post' => $getData['applicant-post'],
            'applicant_state' => $getData['applicant-state'],
            'applicant_nationality' => $getData['applicant-nationality'],
            'applicant_district' => $getData['applicant-district'],
            'applicant_village' => $getData['applicant-village'],
            'applicant_city' => $getData['applicant-city'],
            'applicant_zip' => $getData['applicant-zip'],
            'applicant_dob' => $getData['applicant-dob'],
            'institute_name' => $getData['applicant-centre'],
        ];

        if ($request->hasFile('applicant-profile-img')) {
            $matchData['applicant_profile'] = $request->file('applicant-profile-img')->store('studentdetails', 'public');
        }

        if ($request->hasFile('applicant-aadhaar-img')) {
            $matchData['applicant_aadhaar'] = $request->file('applicant-aadhaar-img')->store('studentdetails', 'public');
        }

        InstituteStudentPersonalDetails::create($matchData);
        return response()->json([
            'status' => 'success',
            'message' => 'Student personal details added successfully!'
        ]);
    }

    public function CourseFetchInstitute(Request $request)
    {
        $request->validate([
            'department' => 'required',
        ]);

        $result = CreateCourse::where('choose_course', $request->department)->get();

        if ($result->isNotEmpty()) {
            return response()->json([
                'status' => 200,
                'course' => $result,
            ]);
        } else {
            return response()->json([
                'status' => 200,
                'course' => [],
                'message' => 'No Course Found!'
            ]);
        }
    }

    public function EditMarksheetInstitute(string $enrollmentno)
    {
        $studentDetails = InstituteStudentPersonalDetails::where('applicant_enrollment_no', $enrollmentno)->first();
        $enrollmentNo = $studentDetails->applicant_enrollment_no;

        $previousResult = MarksheetSubmit::where('enrollment_no', $enrollmentNo)->get();
        $data = InstituteStudentPersonalDetails::where('applicant_enrollment_no', $enrollmentno)->first();
        $courses = Syllabus::where('course', $data->applicant_course)
            ->orderBy('year')
            ->orderBy('semester')
            ->get()
            ->groupBy('semester');
        return view('institute.marksheet-edit-page', compact('data', 'courses', 'previousResult'));
    }

    public function Institutemarksheet($enrollmentno)
    {
        $students = MarksheetSubmit::where('enrollment_no', $enrollmentno)->get();
        $studentsprofile = InstituteStudentPersonalDetails::where('applicant_enrollment_no', $enrollmentno)->first();
        $groupedByYear = $students->groupBy('syllabus_year');
        $course = CreateCourse::where('academic_course_name', $studentsprofile->applicant_course)->first();
        $student = $students->first();
        $sign = AddSign::first();
        return view('institute.marksheet', compact('groupedByYear', 'student', 'studentsprofile', 'course', 'sign'));
    }

    public function Institutemarksheetsecond($enrollmentno)
    {
        $students = MarksheetSubmit::where('enrollment_no', $enrollmentno)->get();
        $studentsprofile = InstituteStudentPersonalDetails::where('applicant_enrollment_no', $enrollmentno)->first();
        $groupedByYear = $students->groupBy('syllabus_year');
        $course = CreateCourse::where('academic_course_name', $studentsprofile->applicant_course)->first();
        $student = $students->first();
        $sign = AddSign::first();
        return view('institute.marksheet-second-year', compact('groupedByYear', 'student', 'studentsprofile', 'course', 'sign'));
    }

    public function Institutemarksheetthird($enrollmentno)
    {
        $students = MarksheetSubmit::where('enrollment_no', $enrollmentno)->get();
        $studentsprofile = InstituteStudentPersonalDetails::where('applicant_enrollment_no', $enrollmentno)->first();
        $groupedByYear = $students->groupBy('syllabus_year');
        $course = CreateCourse::where('academic_course_name', $studentsprofile->applicant_course)->first();
        $student = $students->first();
        $sign = AddSign::first();
        return view('institute.marksheet-third-year', compact('groupedByYear', 'student', 'studentsprofile', 'course', 'sign'));
    }

    public function Institutemarksheetfourth($enrollmentno)
    {
        $students = MarksheetSubmit::where('enrollment_no', $enrollmentno)->get();
        $studentsprofile = InstituteStudentPersonalDetails::where('applicant_enrollment_no', $enrollmentno)->first();
        $groupedByYear = $students->groupBy('syllabus_year');
        $course = CreateCourse::where('academic_course_name', $studentsprofile->applicant_course)->first();
        $student = $students->first();
        $sign = AddSign::first();
        return view('institute.marksheet-fourth-year', compact('groupedByYear', 'student', 'studentsprofile', 'course', 'sign'));
    }

    public function InstituteMarksheetEntry(Request $request)
    {
        $studentName     = $request->input('edit-student-name');
        $fatherName      = $request->input('edit-student-father-name');
        $enrollmentNo    = $request->input('edit-student-enrollment-no');
        $courseName      = $request->input('edit-student-course-name');
        $generalDate     = $request->input('main-date-of-issue');
        $generalExamHeld = $request->input('main-exam-held');

        $syllabusYears = $request->input('syllabus_years', []);

        foreach ($syllabusYears as $semester) {
            $subjects           = $request->input("edit-student-subject.$semester", []);
            $theoryMaxMarks     = $request->input("edit-student-theory-total-marks.$semester", []);
            $practicalMaxMarks  = $request->input("edit-student-practical-total-marks.$semester", []);
            $theoryMarks        = $request->input("edit-student-theory-marks.$semester", []);
            $practicalMarks     = $request->input("edit-student-practical-marks.$semester", []);
            $totalMarks         = $request->input("edit-student-total-marks.$semester", []);
            $results            = $request->input("edit-student-result-marks.$semester", []);
            $grades             = $request->input("edit-student-grade-marks.$semester", []);
            $gradePoints        = $request->input("edit-student-grade-points.$semester", []);
            $dateOfIssueBySem   = $request->input("edit-student-date-of-issue-by-year.$semester");
            $examHeldBySem      = $request->input("edit-student-exam-held-by-year.$semester");

            foreach ($subjects as $index => $subject) {
                if (empty($subject)) continue;

                if (
                    empty($theoryMarks[$index]) &&
                    empty($practicalMarks[$index]) &&
                    empty($totalMarks[$index]) &&
                    empty($results[$index]) &&
                    empty($grades[$index]) &&
                    empty($gradePoints[$index])
                ) {
                    continue;
                }

                $existing = MarksheetSubmit::where('enrollment_no', $enrollmentNo)
                    ->where('syllabus_year', $semester)
                    ->where('subject_name', $subject)
                    ->first();

                $serialNo = $existing->serial_no ?? rand(10000, 99999);
                $barCode  = $existing->bar_code ?? rand(100000000000, 999999999999);

                MarksheetSubmit::updateOrCreate(
                    [
                        'enrollment_no' => $enrollmentNo,
                        'syllabus_year' => $semester,
                        'subject_name'  => $subject,
                    ],
                    [
                        'student_name'        => $studentName,
                        'father_name'         => $fatherName,
                        'course_name'         => $courseName,

                        'main_dateofissue'    => $generalDate,
                        'main_examheld'       => $generalExamHeld,

                        'theory_max_marks'    => $theoryMaxMarks[$index] ?? null,
                        'practical_max_marks' => $practicalMaxMarks[$index] ?? null,
                        'theory_marks'        => $theoryMarks[$index] ?? null,
                        'practical_marks'     => $practicalMarks[$index] ?? null,
                        'total_marks'         => $totalMarks[$index] ?? null,
                        'result'              => $results[$index] ?? null,
                        'grade'               => $grades[$index] ?? null,
                        'grade_point'         => $gradePoints[$index] ?? null,

                        'exam_held_date'      => $examHeldBySem,
                        'date_of_issue'       => $dateOfIssueBySem,
                        'serial_no'           => $serialNo,
                        'bar_code'            => $barCode,
                    ]
                );
            }
        }

        return redirect()->back()->with('success', 'Marks saved successfully!');
    }

    private function generateStrongPassword($length = 8)
    {
        $upper = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ';
        $lower = 'abcdefghijklmnopqrstuvwxyz';
        $numbers = '0123456789';
        $special = '@$!%*#?&';

        $password = [
            $upper[random_int(0, strlen($upper) - 1)],
            $lower[random_int(0, strlen($lower) - 1)],
            $numbers[random_int(0, strlen($numbers) - 1)],
            $special[random_int(0, strlen($special) - 1)],
        ];

        $all = $upper . $lower . $numbers . $special;
        for ($i = 4; $i < $length; $i++) {
            $password[] = $all[random_int(0, strlen($all) - 1)];
        }
        shuffle($password);

        return implode('', $password);
    }

    public function InstituteOldStudentAdmission(Request $request)
    {
        $request->validate([
            'old-name' => 'required',
            'old-fathername' => 'required',
            'old-mothername' => 'required',
            'old-email' => 'required|email',
            'old-mobile-number' => 'required|digits:10',
            'old-aadhaar-no' => 'required|digits:12',
            'old-caste' => 'required',
            'old-gender' => 'required',
            'old-religion' => 'required',
            'old-physicallychallenged' => 'required',
            'old-blood-grp' => 'required',
            'old-course-department' => 'required',
            'old-course' => 'required',
            'old-session' => 'required',
            'old-months' => 'required',
            'old-nationality' => 'required',
            'old-centre' => 'required',
            'old-dob' => 'required|date',
            'old-profile-img' => 'required|mimes:jpg,jpeg,png,gif|max:25',
            'old-aadhaar-img' => 'required|mimes:pdf|max:80',
            'old-village' => 'required',
            'old-post' => 'required',
            'old-city' => 'required',
            'old-district' => 'required',
            'old-zip' => 'required',
            'old-state' => 'required',
            'old-class-tenschoolorinstitution' => 'nullable',
            'old-class-tenboardorcouncil' => 'nullable',
            'old-class-tenfullmarks' => 'nullable',
            'old-class-tenmarksobtained' => 'nullable',
            'old-class-tensupporteddocument' => 'nullable|mimes:pdf|max:80',
            'old-class-professionalinstitution' => 'nullable',
            'old-class-professionalboard' => 'nullable',
            'old-class-professionalfullmarks' => 'nullable',
            'old-class-professionalmarksobtained' => 'nullable',
            'old-class-professionalsupporteddocument' => 'nullable|mimes:pdf|max:80',
            'applicant-transaction-id' => 'nullable',
            'applicant-transaction-supported-document' => 'nullable|mimes:pdf|max:80',
            'applicant-transaction-supported-document-offline' => 'nullable|mimes:pdf|max:80',
            'old-class-twschoolinstitution' => 'nullable',
            'old-class-twboardorcouncil' => 'nullable',
            'old-class-twfullmarks' => 'nullable',
            'old-class-twmarksobtained' => 'nullable',
            'old-class-twsupporteddocument' => 'nullable|mimes:pdf|max:80',
        ], [
            'old-name.required' => 'Please Enter Students Name',
            'old-fathername.required' => 'Please Enter Students Father Name',
            'old-mothername.required' => 'Please Enter Students Mother Name',
            'old-email.required' => 'Please Enter Students Email',
            'old-email.email' => 'Please Enter Valid Email',
            'old-mobile-number.required' => 'Please Enter Students Mobile Number',
            'old-mobile-number.digits' => 'Please Enter 10 Digit Mobile Number',
            'old-aadhaar-no.required' => 'Please Enter Aadhaar Number',
            'old-aadhaar-no.digits' => 'Please Enter 12 Digit Aadhaar Number',
            'old-caste.required' => 'Please Select Students Caste',
            'old-gender.required' => 'Please Select Students Gender',
            'old-religion.required' => 'Please Select Students Religion',
            'old-physicallychallenged.required' => 'Please Select Students Physically Challenged',
            'old-blood-grp.required' => 'Please Select Students Blood Group',
            'old-course-department.required' => 'Please Select Students Course Department',
            'old-course.required' => 'Please Select Students Course',
            'old-session.required' => 'Please Select Students Session',
            'old-months.required' => 'Please Select Students Months',
            'old-nationality.required' => 'Please Select Students Nationality',
            'old-centre.required' => 'Please Select Students Centre',
            'old-dob.required' => 'Please Enter Students Date of Birth',
            'old-profile-img.required' => 'Please Upload Students Profile Image',
            'old-profile-img.mimes' => 'Please Upload Only Image File',
            'old-profile-img.max' => 'Please Upload Only Image File',
            'old-aadhaar-img.required' => 'Please Upload Students Aadhaar Image',
            'old-aadhaar-img.mimes' => 'Please Upload Only PDF File',
            'old-aadhaar-img.max' => 'PDF must be less than 80KB',
            'old-village.required' => 'Please Enter Students Village',
            'old-post.required' => 'Please Enter Students Post',
            'old-city.required' => 'Please Enter Students City',
            'old-district.required' => 'Please Enter Students District',
            'old-zip.required' => 'Please Enter Students Zip',
            'old-state.required' => 'Please Enter Students State',
        ]);

        $matchData = [
            'old_name' => $request['old-name'],
            'old_fathername' => $request['old-fathername'],
            'old_mothername' => $request['old-mothername'],
            'old_email' => $request['old-email'],
            'old_mobile_number' => $request['old-mobile-number'],
            'old_aadhaar_no' => $request['old-aadhaar-no'],
            'old_caste' => $request['old-caste'],
            'old_gender' => $request['old-gender'],
            'old_religion' => $request['old-religion'],
            'old_physicallychallenged' => $request['old-physicallychallenged'],
            'old_blood_grp' => $request['old-blood-grp'],
            'old_course_department' => $request['old-course-department'],
            'old_course' => $request['old-course'],
            'old_session' => $request['old-session'],
            'old_months' => $request['old-months'],
            'old_nationality' => $request['old-nationality'],
            'old_centre' => $request['old-centre'],
            'old_dob' => $request['old-dob'],
            'old_village' => $request['old-village'],
            'old_post' => $request['old-post'],
            'old_city' => $request['old-city'],
            'old_district' => $request['old-district'],
            'old_zip' => $request['old-zip'],
            'old_state' => $request['old-state'],
            'old_class_tenschoolorinstitution' => $request['old-class-tenschoolorinstitution'],
            'old_class_tenboardorcouncil' => $request['old-class-tenboardorcouncil'],
            'old_class_tenfullmarks' => $request['old-class-tenfullmarks'],
            'old_class_tenmarksobtained' => $request['old-class-tenmarksobtained'],
            'old_class_professionalinstitution' => $request['old-class-professionalinstitution'],
            'old_class_professionalboard' => $request['old-class-professionalboard'],
            'old_class_professionalfullmarks' => $request['old-class-professionalfullmarks'],
            'old_class_professionalmarksobtained' => $request['old-class-professionalmarksobtained'],
            'applicant_transaction_id' => $request['applicant-transaction-id'],
            'bar_code' => rand(1000000000, 9999999999),
            'serial_no' => 'R50' . rand(100, 999),
            'application_no' => rand(1000000000, 9999999999),
            'password' => $this->generateStrongPassword(8),
            'enrollment_no' => 'R1' . rand(10000000, 99999999),
            'old_class_twschoolinstitution' => $request['old-class-twschoolinstitution'],
            'old_class_twboardorcouncil' => $request['old-class-twboardorcouncil'],
            'old_class_twfullmarks' => $request['old-class-twfullmarks'],
            'old_class_twmarksobtained' => $request['old-class-twmarksobtained'],
        ];

        if ($request->hasFile('old-profile-img')) {
            $matchData['old_profile_img'] = $request->file('old-profile-img')->store('studentdetails', 'public');
        }

        if ($request->hasFile('old-aadhaar-img')) {
            $matchData['old_aadhaar_img'] = $request->file('old-aadhaar-img')->store('studentdetails', 'public');
        }

        if ($request->hasFile('old-class-tensupporteddocument')) {
            $matchData['old_class_tensupporteddocument'] = $request->file('old-class-tensupporteddocument')->store('studentdetails', 'public');
        }

        if ($request->hasFile('old-class-professionalsupporteddocument')) {
            $matchData['old_class_professionalsupporteddocument'] = $request->file('old-class-professionalsupporteddocument')->store('studentdetails', 'public');
        }

        if ($request->hasFile('applicant-transaction-supported-document')) {
            $matchData['applicant_transaction_supported_document'] = $request->file('applicant-transaction-supported-document')->store('studentdetails', 'public');
        }

        if ($request->hasFile('applicant-transaction-supported-document-offline')) {
            $matchData['applicant_transaction_supported_document_offline'] = $request->file('applicant-transaction-supported-document-offline')->store('studentdetails', 'public');
        }

        if ($request->hasFile('old-class-twsupporteddocument')) {
            $matchData['old_class_twsupporteddocument'] = $request->file('old-class-twsupporteddocument')->store('studentdetails', 'public');
        }

        $result = OldStudentfromInstituteNew::create($matchData);
        if ($result) {
            return response()->json([
                'status' => 200,
                'message' => 'Student Data Successfully Added',
            ]);
        } else {
            return response()->json([
                'status' => 500,
                'message' => 'Something went wrong!',
            ]);
        }
    }

    public function EditInstituteOldMarksheet(string $enrollmentno)
    {
        $previousResult = OldMarksheetSubmit::where('enrollment_no', $enrollmentno)->get();
        $data = OldStudentfromInstituteNew::where('enrollment_no', $enrollmentno)->first();
        $courses = Syllabus::where('course', $data->old_course)
            ->orderBy('year')
            ->orderBy('semester')
            ->get()
            ->groupBy('semester');
        return view('institute.old-marksheet-edit-page', compact('data', 'courses', 'previousResult'));
    }

    public function OldMarksheetEntryInstitute(Request $request)
    {
        $studentName     = $request->input('edit-student-name');
        $fatherName      = $request->input('edit-student-father-name');
        $enrollmentNo    = $request->input('edit-student-enrollment-no');
        $courseName      = $request->input('edit-student-course-name');
        $generalDate     = $request->input('main-date-of-issue');
        $generalExamHeld = $request->input('main-exam-held');

        $syllabusYears = $request->input('syllabus_years', []);

        foreach ($syllabusYears as $semester) {
            $subjects           = $request->input("edit-student-subject.$semester", []);
            $theoryMaxMarks     = $request->input("edit-student-theory-total-marks.$semester", []);
            $practicalMaxMarks  = $request->input("edit-student-practical-total-marks.$semester", []);
            $theoryMarks        = $request->input("edit-student-theory-marks.$semester", []);
            $practicalMarks     = $request->input("edit-student-practical-marks.$semester", []);
            $totalMarks         = $request->input("edit-student-total-marks.$semester", []);
            $results            = $request->input("edit-student-result-marks.$semester", []);
            $grades             = $request->input("edit-student-grade-marks.$semester", []);
            $gradePoints        = $request->input("edit-student-grade-points.$semester", []);
            $dateOfIssueBySem   = $request->input("edit-student-date-of-issue-by-year.$semester");
            $examHeldBySem      = $request->input("edit-student-exam-held-by-year.$semester");

            foreach ($subjects as $index => $subject) {
                if (empty($subject)) continue;

                if (
                    empty($theoryMarks[$index]) &&
                    empty($practicalMarks[$index]) &&
                    empty($totalMarks[$index]) &&
                    empty($results[$index]) &&
                    empty($grades[$index]) &&
                    empty($gradePoints[$index])
                ) {
                    continue;
                }

                $existing = OldMarksheetSubmit::where('enrollment_no', $enrollmentNo)
                    ->where('syllabus_year', $semester)
                    ->where('subject_name', $subject)
                    ->first();

                $serialNo = $existing->serial_no ?? rand(10000, 99999);
                $barCode  = $existing->bar_code ?? rand(100000000000, 999999999999);

                OldMarksheetSubmit::updateOrCreate(
                    [
                        'enrollment_no' => $enrollmentNo,
                        'syllabus_year' => $semester,
                        'subject_name'  => $subject,
                    ],
                    [
                        'student_name'        => $studentName,
                        'father_name'         => $fatherName,
                        'course_name'         => $courseName,

                        'main_dateofissue'    => $generalDate,
                        'main_examheld'       => $generalExamHeld,

                        'theory_max_marks'    => $theoryMaxMarks[$index] ?? null,
                        'practical_max_marks' => $practicalMaxMarks[$index] ?? null,
                        'theory_marks'        => $theoryMarks[$index] ?? null,
                        'practical_marks'     => $practicalMarks[$index] ?? null,
                        'total_marks'         => $totalMarks[$index] ?? null,
                        'result'              => $results[$index] ?? null,
                        'grade'               => $grades[$index] ?? null,
                        'grade_point'         => $gradePoints[$index] ?? null,

                        'exam_held_date'      => $examHeldBySem,
                        'date_of_issue'       => $dateOfIssueBySem,
                        'serial_no'           => $serialNo,
                        'bar_code'            => $barCode,
                    ]
                );
            }
        }

        return redirect()->back()->with('success', 'Marks saved successfully!');
    }
}
