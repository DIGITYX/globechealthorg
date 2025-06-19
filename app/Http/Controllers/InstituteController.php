<?php

namespace App\Http\Controllers;

use App\Models\AddInstitute;
use App\Models\AddSign;
use App\Models\CreateCourse;
use App\Models\CreateDepartment;
use App\Models\InstituteStudentPersonalDetails;
use App\Models\MarksheetSubmit;
use App\Models\OldStudentfromNew;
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
        $newoldStudents = OldStudentfromNew::all();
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

    public function ApprovecenterAdmission(Request $request)
    {
        $request->validate([
            'id' => 'required|integer',
        ], [
            'id.required' => 'Please select student id.',
            'id.integer' => 'Student id should be integer.',
        ]);

        $status = InstituteStudentPersonalDetails::where('application_no', $request['id'])->first();
        $status->status = 'approved';
        $status->save();

        return response()->json([
            'status' => 200,
            'message' => 'Student admission approved successfully!'
        ]);
    }

    public function RejectInstituteAdmission(Request $request)
    {
        $validated = $request->validate([
            'id' => 'required|integer',
            'val' => 'required|string',
        ], [
            'id.required' => 'Please select student id.',
            'id.integer' => 'Student id should be integer.',
            'val.required' => 'Please select reason for rejecting student online admission.',
            'val.string' => 'Reason for rejecting student online admission should be string.',
        ]);

        $application = InstituteStudentPersonalDetails::where('application_no', $validated['id'])->first();
        $application->status = 'reject';
        $application->rejected_reason = $validated['val'];
        $application->save();

        return response()->json([
            'status' => 200,
            'message' => 'Student admission rejected successfully!'
        ]);
    }

    public function DeleteinstituteAdmission(Request $request)
    {
        $request->validate([
            'id' => 'required|integer',
        ], [
            'id.required' => 'Please select student id.',
            'id.integer' => 'Student id should be integer.',
        ]);

        $status = InstituteStudentPersonalDetails::where('application_no', $request['id'])->first();
        $status->delete();

        return response()->json([
            'status' => 200,
            'message' => 'Student admission deleted successfully!'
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
}
