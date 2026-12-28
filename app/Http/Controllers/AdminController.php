<?php

namespace App\Http\Controllers;

use App\Models\AcademicSession;
use App\Models\AddInstitute;
use App\Models\AddSign;
use App\Models\Admin;

use App\Models\BlogsContent;
use App\Models\CareerPathContent;
use App\Models\AhaEdgeContent;
use App\Models\CampusContents;
use App\Models\CourseContent;
use App\Models\CreateCourse;
use App\Models\CreateDepartment;
use App\Models\InstituteStudentPersonalDetails;
use App\Models\LandingContents;
use App\Models\ExamHeld;
use App\Models\MarksheetSemester;
use App\Models\MarksheetSubmit;
use App\Models\OldMarksheetSemester;
use App\Models\OldMarksheetSemester226;
use App\Models\MemberContent;
use App\Models\NoticeContent;
use App\Models\OldMarksheetSubmit;
use App\Models\OldMarksheetSubmit226;
use App\Models\OldStudentfromInstituteNew;
use App\Models\OldStudentfromNew;
use App\Models\OldStudents;
use App\Models\ClgAdmission;
use App\Models\ClgAdmissionOld;
use App\Models\ClgCertificate;
use App\Models\ClgOnlineVerification;
use App\Models\ClgDepartmentOld;
use App\Models\ClgSkillDevelopment;
use App\Models\ClgSubjectOld;
use App\Models\ClgSessionOld;
use App\Models\ClgBatchScheduleOld;
use App\Models\ClgOccupiedOld;
use App\Models\ClgExamHeldOld;
use App\Models\ClgDepartment226;
use App\Models\ClgSkillDevelopment226;
use App\Models\ClgAdmission226;
use App\Models\ClgSubject;
use App\Models\OldStudentfromNew226;
use App\Models\OldStudentfromInstituteNew226;
use App\Models\ClgSession226;
use App\Models\ClgBatchSchedule226;
use App\Models\ClgOccupied226;
use App\Models\ClgExamHeld226;
use App\Models\OldCenterFee226;
use App\Models\OnlineApplication;
use App\Services\ClgOldStudentViewService;
use App\Services\OldMarksheetNumberService;
use App\Services\OldMarksheetNumberService226;
use App\Services\SeatAvailabilityService;
use App\Services\StudentTotalsService;
use App\Services\UniqueDocumentNumberService;
use App\Models\PassoutStudent;
use App\Models\PassoutDocumentAccessLog;
use App\Models\PlacementpartnerContent;
use App\Models\studentacademicdetails;
use App\Models\StudentAcademicPgDetails;
use App\Models\StudentOfflinePayment;
use App\Models\StudentOnlinePayment;
use App\Models\StudentPersonalDetails;
use App\Models\Syllabus;
use App\Models\YoutubeContent;
use App\Models\TestimonialContent;
use App\Models\InstituteWallet;
use App\Models\LandingStatistic;
use App\Models\WalletTransaction;
use App\Models\WalletCreditRequest;
use App\Models\InstituteRenewalPlan;
use App\Models\InstituteRenewalRequest;
use App\Models\LatestNews;
use App\Exceptions\InsufficientWalletBalanceException;
use App\Services\WalletService;
use App\Services\PassoutService;
use App\Services\StudentDocumentService;
use Exception;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;

class AdminController extends Controller
{
    public function __construct()
    {
        // GetCourseDetails + AddStudentAcademicBasicDetails are shared with the
        // institute (centre) panel, so they carry their own auth:admin,center
        // route middleware — see routes/web.php.
        $this->middleware("auth:admin", [
            "except" => [
                "ConsolidatedMarksheet",
                "PassoutMigrationCard",
                "PassoutTranscriptCard",
                "PassoutCertificate",
                "CourseFetch",
                "GetCourseDetails",
                "AddStudentAcademicBasicDetails",
            ],
        ]);
    }

    private function findStudentByEnrollment(string $enrollmentNo): mixed
    {
        return StudentPersonalDetails::where('applicant_enrollment_no', $enrollmentNo)->first()
            ?? InstituteStudentPersonalDetails::where('applicant_enrollment_no', $enrollmentNo)->first()
            ?? OnlineApplication::where('online_applicant_enrollment_no', $enrollmentNo)->first();
    }

    private function findCourseByName(string $courseName): mixed
    {
        return CreateCourse::where('academic_course_name', $courseName)->first();
    }

    public function index()
    {
        $onlineApplications = OnlineApplication::with("academicDetails")->get();
        $allDepartments = CreateDepartment::all();
        // Only departments ticked as visible to institutes appear in the add-syllabus dropdown
        $visibleDepartments = CreateDepartment::where('is_visible', true)->get();
        $institutesdata = AddInstitute::with('affiliations', 'legacyData', 'affiliationApplication')->get();
        $adminStudents = StudentPersonalDetails::all();
        $allSyllabuses = Syllabus::all();
        // Master affiliation option lists grouped by field (for the add/edit institute form checkboxes)
        $affiliationEntities = \App\Models\AffiliationEntity::orderBy('id')->get();
        $affiliationEntitiesByField = [
            'affiliation_type' => $affiliationEntities->where('field_type', 'affiliation_type')->values(),
            'scope_of_affiliation' => $affiliationEntities->where('field_type', 'scope_of_affiliation')->values(),
            'level_of_courses' => $affiliationEntities->where('field_type', 'level_of_courses')->values(),
        ];
        try {
            $oldstudents = OldStudents::all();
            $oldStudentsConnectionError = false;
        } catch (\Exception $e) {
            $oldstudents = collect();
            $oldStudentsConnectionError = true;
        }
        // Live admissions first, newest on top; the 34 legacy-imported rows sit below.
        // (The marks entry list and old students view - new both show this order.)
        $newoldStudents = OldStudentfromInstituteNew::orderByRaw('legacy_clg_admission_id IS NOT NULL ASC')
            ->orderByDesc('id')
            ->get();

        // Admin old marks entry list: only students who still have at least one
        // non-approved semester marksheet. Once ALL their year marksheets are
        // approved, they disappear from here (the result views still show them).
        $adminOldMarksEntryStudents = OldStudentfromInstituteNew::with('semesterStatuses')
            ->orderByRaw('legacy_clg_admission_id IS NOT NULL ASC')
            ->orderByDesc('id')
            ->get()
            ->filter(fn ($s) => $s->status === 'approved' && $s->hasPendingMarksheets())
            ->values();

        // Admin 22-26 marks entry list: only students who still have at least one
        // non-approved semester marksheet (same rule as the old-student list above).
        $admin226MarksEntryStudents = OldStudentfromInstituteNew226::with('semesterStatuses226')
            ->orderByDesc('id')
            ->get()
            ->filter(fn ($s) => $s->status === 'approved' && $s->hasPendingMarksheets226())
            ->values();
        $clgAdmissions = ClgAdmission::paginate(15);
        $signdata = AddSign::all();
        // Departments whose students receive a different certificate (no marksheet)
        // — those students are excluded from the admin marks-entry list.
        $noMarksheetDepartments = CreateDepartment::where('no_marksheet', true)->pluck('academic_department_name')->all();
        $institutestudents = InstituteStudentPersonalDetails::with('semesterStatuses')
            ->where('status', 'approved')
            ->get()
            ->filter(fn ($s) => $s->hasPendingMarksheets())
            ->filter(fn ($s) => !in_array($s->applicant_course_department, $noMarksheetDepartments))
            ->values();
        // Flag students who came from online admission
        $onlineEnrollments = OnlineApplication::whereNotNull('online_applicant_enrollment_no')
            ->pluck('online_applicant_enrollment_no')
            ->map(fn ($e) => trim($e))
            ->filter()
            ->values();
        $institutestudents->each(function ($s) use ($onlineEnrollments) {
            $s->is_online = $onlineEnrollments->contains($s->applicant_enrollment_no);
        });
        $instituteOldStudents = OldStudentfromInstituteNew::all();
        $submittedEnrollments = MarksheetSubmit::pluck(
            "enrollment_no",
        )->toArray();
        $passoutApplications = PassoutStudent::where(
            "status",
            "pending",
        )->get();
        $approvedPassouts = PassoutStudent::where("status", "approved")->get();
        $rejectedPassouts = PassoutStudent::where("status", "rejected")->get();
        $courseView = CreateCourse::all();
        $allSessions = AcademicSession::where('status', 'active')->orderBy('session_name')->get();
        // Departments set as "No Syllabus" — admission forms for syllabus departments
        // only offer the set current session (new session), not old sessions.
        $noSyllabusDepartments = CreateDepartment::where('has_syllabus', false)->pluck('academic_department_name')->all();
        $allEligibilities = \App\Models\Eligibility::orderBy('name')->get();

        // Student 22-26 module: departments & sessions come from the academic 22-26 module
        $student226Departments = \App\Models\ClgDepartment226::where('deleted', 0)->orderBy('department')->get();
        $student226Sessions = \App\Models\ClgSession226::orderBy('session_name')->get();

        // Calculate next auto-generated institute code (SDI10101 format)
        $nextInstituteCode = 'SDI10101';
        $lastInst = AddInstitute::where('institute_code', 'LIKE', 'SDI%')
            ->orderByRaw('LENGTH(institute_code) DESC, institute_code DESC')
            ->first();
        if ($lastInst) {
            $lastNum = (int) substr($lastInst->institute_code, 3);
            $nextInstituteCode = sprintf('SDI%05d', $lastNum + 1);
        }

        // Academic OLD dropdown data for the old-student admission form
        // (departments + sessions come from the academic old module).
        $oldDepartments = ClgDepartmentOld::where('is_visible', 1)->where('deleted', 0)->orderBy('department')->get();
        $oldSessions = ClgSessionOld::where('status', 'active')->orderBy('session_name')->get();

        return view(
            "admindashboard.dashboard",
            compact(
                "onlineApplications",
                "allDepartments",
                "visibleDepartments",
                "institutesdata",
                "adminStudents",
                "allSyllabuses",
                "affiliationEntitiesByField",
                "oldstudents",
                "oldStudentsConnectionError",
                "newoldStudents",
                "adminOldMarksEntryStudents",
                "admin226MarksEntryStudents",
                "clgAdmissions",
                "signdata",
                "institutestudents",
                "instituteOldStudents",
                "submittedEnrollments",
                "passoutApplications",
                "approvedPassouts",
                "rejectedPassouts",
                "courseView",
                "allSessions",
                "noSyllabusDepartments",
                "nextInstituteCode",
                "student226Departments",
                "student226Sessions",
                "oldDepartments",
                "oldSessions",
                "allEligibilities",
            ),
        );
    }

    public function UpdateLandingContent(Request $request)
    {
        $getData = $request->validate(
            [
                "website-headline" => "required|min:2",
                "website-video-tagline" => "required",
                "website-video" => "required|mimes:mp4,avi,mkv|max:40960",
            ],
            [
                "website-headline.required" => "The headline is required!",
                "website-headline.min" =>
                    "The headline must be at least 2 characters long!",
                "website-video-tagline.required" =>
                    "The video tagline is required!",
                "website-video.required" => "A video file is required!",
                "website-video.mimes" =>
                    "The video must be an MP4, AVI, or MKV file!",
                "website-video.max" =>
                    "The video file size must not exceed 40 MB!",
            ],
        );

        $matchData = [
            "landing_headline" => $getData["website-headline"],
            "landing_videotagline" => $getData["website-video-tagline"],
        ];

        if ($request->hasFile("website-video")) {
            $matchData["landing_videofile"] = $request
                ->file("website-video")
                ->store("landingvideo", "public");
        }

        $landingData = LandingContents::first();
        if ($landingData) {
            $landingData->update($matchData);
        } else {
            LandingContents::create($matchData);
        }

        return response()->json([
            "status" => "success",
            "message" => "Landing content updated successfully!",
        ]);
    }

    public function CreateCampusContent(Request $request)
    {
        $getData = $request->validate(
            [
                "website-campus-images-tagline" => "required|min:2",
                "website-campus-images" =>
                    "required|mimes:png,jpg,jpeg|max:2048",
            ],
            [
                "website-campus-images-tagline.required" =>
                    "The campus images tagline is required!",
                "website-campus-images-tagline.min" =>
                    "The campus images tagline must be at least 2 characters long!",
                "website-campus-images.required" => "A Img file is required!",
                "website-campus-images.mimes" =>
                    "The file must be an png, jpg, or jpeg file!",
                "website-campus-images.max" =>
                    "The image file size must not exceed 2 MB!",
            ],
        );

        $matchData = [
            "img_tag" => $getData["website-campus-images-tagline"],
        ];

        if ($request->hasFile("website-campus-images")) {
            // Saved at a web-friendly size (see App\Support\ImageCompressor).
            $matchData["campus_img"] = \App\Support\ImageCompressor::storePublic(
                $request->file("website-campus-images"),
                "landingcampus",
            );
        }

        CampusContents::create($matchData);

        return response()->json([
            "status" => "success",
            "message" => "Campus image added successfully!",
        ]);
    }

    public function FetchCampusContent()
    {
        $fetchCampuscontent = CampusContents::all();
        return response()->json($fetchCampuscontent);
    }

    public function DeleteCampusContent($id)
    {
        try {
            $deleteCampuscontent = CampusContents::find($id);
            if (!$deleteCampuscontent) {
                return response()->json([
                    "message" => "Campus content not found.",
                ]);
            }
            $deleteCampuscontent->delete();
            return response()->json([
                "message" => "Campus content deleted successfully.",
            ]);
        } catch (\Exception $e) {
            return response()->json([
                "message" => "An error occurred while deleting the content.",
            ]);
        }
    }

    public function UpdateCampusContent($id)
    {
        $updateCampusContent = CampusContents::find($id);

        if (!$updateCampusContent) {
            return response()->json(
                [
                    "status" => "error",
                    "message" => "Campus content not found.",
                ],
                404,
            );
        }

        $getData = request()->validate(
            [
                "update-campus-modal-firstinput" => "nullable|min:2",
                "update-campus-modal-secondinput" =>
                    "nullable|mimes:png,jpg,jpeg|max:2048",
            ],
            [
                "update-campus-modal-firstinput.min" =>
                    "The campus image tagline must be at least 2 characters long!",
                "update-campus-modal-secondinput.mimes" =>
                    "The file must be a PNG, JPG, or JPEG image!",
                "update-campus-modal-secondinput.max" =>
                    "The image file size must not exceed 2 MB!",
            ],
        );

        try {
            $matchData = [
                "img_tag" => $getData["update-campus-modal-firstinput"],
            ];

            if (request()->hasFile("update-campus-modal-secondinput")) {
                if ($updateCampusContent->campus_img) {
                    Storage::disk("public")->delete(
                        $updateCampusContent->campus_img,
                    );
                }

                // Saved at a web-friendly size (see App\Support\ImageCompressor).
                $matchData["campus_img"] = \App\Support\ImageCompressor::storePublic(
                    request()->file("update-campus-modal-secondinput"),
                    "landingcampus",
                );
            }

            $updateCampusContent->update($matchData);

            return response()->json([
                "status" => "success",
                "message" => "Campus image updated successfully!",
            ]);
        } catch (\Exception $e) {
            return response()->json(
                [
                    "status" => "error",
                    "message" => "An error occurred while updating the image.",
                ],
                500,
            );
        }
    }

    /**
     * Render the About Us content-management pane for one page (or the hub
     * listing all pages). Used by the admin panel's About Us submenu.
     */
    public function AboutContentPage(Request $request)
    {
        $pages = \App\Models\AboutUsContent::allPages();
        $page = $request->get('page');
        if ($page && !isset($pages[$page])) {
            abort(404);
        }

        return view('admindashboard.about-content', [
            'pages' => $pages,
            'page' => $page,
            'cfg' => $page ? $pages[$page] : null,
            // mapRaw: only what was actually saved (drives the customized/
            // default badges). map: saved merged over the design defaults so
            // the form always shows every slot in order, filled with what is
            // live on the website right now.
            'saved' => $page ? \App\Models\AboutUsContent::mapRaw($page) : [],
            'data' => $page ? \App\Models\AboutUsContent::map($page) : [],
        ]);
    }

    /**
     * Upsert one section of one About Us page. The admin form posts the
     * section key plus the fields defined for that section in the model map.
     */
    public function SaveAboutContent(Request $request)
    {
        $pages = \App\Models\AboutUsContent::allPages();

        try {
            $data = $request->validate([
                'page' => 'required|string',
                'section' => 'required|string',
                'title' => 'nullable|string|max:500',
                'subtitle' => 'nullable|string|max:500',
                'body' => 'nullable|string|max:20000',
                'description' => 'nullable|string|max:200000',
                'items' => 'nullable|array',
                'items.*.title' => 'nullable|string|max:500',
                'items.*.subtitle' => 'nullable|string|max:500',
                'items.*.value' => 'nullable|string|max:100',
                'items.*.text' => 'nullable|string|max:10000',
                'items.*.body' => 'nullable|string|max:10000',
                // Membership content items carry a footnote per card.
                'items.*.note' => 'nullable|string|max:20000',
                'items.*.url' => 'nullable|string|max:2000',
                // Media cards keep their current file path here (new uploads
                // arrive separately in video_files[] / image_files[]).
                'items.*.video' => 'nullable|string|max:2000',
                'items.*.image' => 'nullable|string|max:2000',
                // Social posts carry the platform tag and the post link.
                'items.*.platform' => 'nullable|string|max:100',
                // Live events carry their kind, start date & time and the
                // optional registration link.
                'items.*.type' => 'nullable|string|max:100',
                'items.*.date' => 'nullable|string|max:50',
                // Press coverage carries its publication and year/date.
                'items.*.outlet' => 'nullable|string|max:200',
                // Activity images — handled separately via file upload.
                'images' => 'nullable|array',
                'existing_images' => 'nullable|string',
            ]);

            $page = $data['page'];
            if (!isset($pages[$page]['sections'][$data['section']])) {
                return response()->json(['status' => 422, 'message' => 'Unknown section.'], 422);
            }

            // Keep the posted positions: items arrive as items[0][..],
            // items[1][..], ... and slot 0 must stay slot 0 so each saved
            // row keeps updating the same card/tile on the website.
            $items = null;
            if (array_key_exists('items', $data)) {
                $items = [];
                foreach ($data['items'] as $item) {
                    $items[] = array_filter($item ?? [], fn ($v) => $v !== null && trim((string) $v) !== '');
                }
            }

            // Handle activity image uploads (for activity-* pages).
            $existingImagesRaw = $data['existing_images'] ?? '[]';
            $images = is_string($existingImagesRaw)
                ? json_decode($existingImagesRaw, true)
                : $existingImagesRaw;
            $images = is_array($images) ? $images : [];
            if ($request->hasFile('activity_images') && in_array($page, array_keys($pages))) {
                $pageCfg = $pages[$page];
                if (isset($pageCfg['sections'][$data['section']])) {
                    foreach ($request->file('activity_images') as $imageFile) {
                        $images[] = $imageFile->store('activity-images', 'public');
                    }
                }
            }

            // Media card lists (Video Gallery, Photo Gallery, Social Media
            // Highlights, Student & Alumni Spotlight): the posted rows are the
            // whole list. Each row is { title, <pathKey> } plus its own extra
            // fields, where the row's own upload field (video_files[i] /
            // image_files[i]) replaces its current file. Rows removed in the
            // form have their files deleted from disk, so add / edit / delete
            // all round-trip through this one save.
            $sectionType = $pages[$page]['sections'][$data['section']]['type'] ?? null;
            if (in_array($sectionType, ['video_crud', 'photo_crud', 'social_crud', 'spotlight_crud'], true)) {
                $isVideo = $sectionType === 'video_crud';
                $fileField = $isVideo ? 'video_files' : 'image_files';
                $pathKey = $isVideo ? 'video' : 'image';
                $fileRules = $isVideo
                    ? 'nullable|file|mimes:mp4|max:20480'
                    : 'nullable|file|mimes:png,jpg,jpeg|max:100';
                $fileLabel = $isVideo ? 'video (.mp4, max 20 MB)' : 'photo (PNG/JPG/JPEG, max 100 KB)';
                // Social posts also carry the platform they belong to, the
                // post text and the link to the post itself (all per row);
                // spotlight cards carry the person's position/company/
                // location line and their message.
                $extraKeys = match ($sectionType) {
                    'social_crud' => ['platform', 'url', 'text'],
                    'spotlight_crud' => ['subtitle', 'body'],
                    default => [],
                };

                $request->validate([
                    $fileField => 'nullable|array',
                    $fileField . '.*' => $fileRules,
                ], [
                    $fileField . '.*.mimes' => 'Each ' . $fileLabel . ' must be the right file type.',
                    $fileField . '.*.max' => 'Each ' . $fileLabel . ' is too large.',
                    $fileField . '.*.uploaded' => 'A file could not be uploaded — check its size (' . $fileLabel . ').',
                ]);

                $postedRows = $request->input('items', []);
                $postedFiles = $request->file($fileField, []);
                $postedFiles = is_array($postedFiles) ? $postedFiles : [];

                $cardItems = [];
                $keptPaths = [];
                foreach ((array) $postedRows as $index => $row) {
                    $filePath = trim((string) ($row[$pathKey] ?? ''));
                    $file = $postedFiles[$index] ?? null;

                    if ($file instanceof \Illuminate\Http\UploadedFile) {
                        // A new upload for this card replaces its old file.
                        if ($filePath !== '') {
                            Storage::disk('public')->delete($filePath);
                        }
                        $filePath = $file->store('activity-images', 'public');
                    }

                    if ($filePath === '') {
                        continue; // a card without a file has nothing to show
                    }

                    $cardItems[] = [
                        'title' => trim((string) ($row['title'] ?? '')),
                        $pathKey => $filePath,
                    ] + collect($extraKeys)->mapWithKeys(
                        fn ($key) => [$key => trim((string) ($row[$key] ?? ''))]
                    )->all();
                    $keptPaths[] = $filePath;
                }

                // Delete the files of cards the admin removed. Files saved
                // before this list existed lived in `images`, so those are
                // cleaned up here too once they are no longer referenced.
                $previous = \App\Models\AboutUsContent::query()
                    ->where('page', $page)
                    ->where('section', $data['section'])
                    ->first();
                $previousPaths = [];
                foreach ((array) ($previous->items ?? []) as $oldItem) {
                    if (is_array($oldItem) && !empty($oldItem[$pathKey])) {
                        $previousPaths[] = $oldItem[$pathKey];
                    }
                }
                foreach ((array) ($previous->images ?? []) as $oldImage) {
                    if (is_string($oldImage)) {
                        $previousPaths[] = $oldImage;
                    }
                }
                foreach (array_unique($previousPaths) as $oldPath) {
                    if ($oldPath !== '' && !in_array($oldPath, $keptPaths, true)) {
                        Storage::disk('public')->delete($oldPath);
                    }
                }

                $items = $cardItems;
                $images = [];
            }

            // Infographics & Reports: the rows are the progress bars (a label
            // plus a percent), and the annual report is a single PDF held in
            // `images`, replaced whenever a new one is uploaded. The stat tiles
            // above the bars are NOT stored here — they read the landing
            // statistics managed from the admin home menu, so both places can
            // never disagree.
            if ($sectionType === 'report_crud') {
                $request->validate([
                    'report_file' => 'nullable|file|mimes:pdf|max:10240',
                ], [
                    'report_file.mimes' => 'The annual report must be a PDF file.',
                    'report_file.max' => 'The annual report must not be larger than 10 MB.',
                ]);

                $barItems = [];
                foreach ((array) $request->input('items', []) as $row) {
                    $label = trim((string) ($row['title'] ?? ''));
                    if ($label === '' || ! is_numeric($row['value'] ?? null)) {
                        continue; // a bar needs both a label and a percent
                    }
                    $barItems[] = [
                        'title' => $label,
                        'value' => max(0, min(100, (int) $row['value'])),
                    ];
                }

                $previous = \App\Models\AboutUsContent::query()
                    ->where('page', $page)
                    ->where('section', $data['section'])
                    ->first();
                $currentReport = collect((array) ($previous->images ?? []))
                    ->first(fn ($path) => is_string($path)
                        && strtolower(pathinfo($path, PATHINFO_EXTENSION)) === 'pdf');

                if ($request->hasFile('report_file')) {
                    if ($currentReport) {
                        Storage::disk('public')->delete($currentReport);
                    }
                    $images = [$request->file('report_file')->store('activity-images', 'public')];
                } else {
                    $images = $currentReport ? [$currentReport] : [];
                }

                $items = $barItems;
            }

            // Live Events & Webinars: the rows are the sessions themselves —
            // a title, its kind, the start date/time and an optional
            // registration link. No files are involved, so the posted rows are
            // the whole list and a removed card disappears from the page.
            if ($sectionType === 'events_crud') {
                $request->validate([
                    'image_files' => 'nullable|array',
                    'image_files.*' => 'nullable|file|mimes:png,jpg,jpeg|max:100',
                ], [
                    'image_files.*.mimes' => 'Each event photo must be a PNG, JPG or JPEG file.',
                    'image_files.*.max' => 'Each event photo must not be larger than 100 KB.',
                ]);

                $postedFiles = $request->file('image_files', []);
                $postedFiles = is_array($postedFiles) ? $postedFiles : [];

                $eventItems = [];
                $keptImages = [];
                foreach ((array) $request->input('items', []) as $index => $row) {
                    $title = trim((string) ($row['title'] ?? ''));
                    if ($title === '') {
                        continue; // a card without a title has nothing to show
                    }

                    // The card's photo is optional; a new upload replaces the
                    // event's current one (and deletes the old file).
                    $imagePath = trim((string) ($row['image'] ?? ''));
                    $file = $postedFiles[$index] ?? null;
                    if ($file instanceof \Illuminate\Http\UploadedFile) {
                        if ($imagePath !== '') {
                            Storage::disk('public')->delete($imagePath);
                        }
                        $imagePath = $file->store('activity-images', 'public');
                    }

                    // datetime-local posts "YYYY-MM-DDTHH:MM"; store what the
                    // admin picked (blank when no date is set yet).
                    $start = trim((string) ($row['date'] ?? ''));
                    $eventItems[] = [
                        'title' => $title,
                        'type' => trim((string) ($row['type'] ?? '')),
                        'date' => $start !== '' && strtotime($start) !== false ? $start : '',
                        'url' => trim((string) ($row['url'] ?? '')),
                        'image' => $imagePath,
                    ];
                    if ($imagePath !== '') {
                        $keptImages[] = $imagePath;
                    }
                }

                // Remove the photos of events the admin deleted.
                $previous = \App\Models\AboutUsContent::query()
                    ->where('page', $page)
                    ->where('section', $data['section'])
                    ->first();
                foreach ((array) ($previous->items ?? []) as $oldItem) {
                    $oldPath = is_array($oldItem) ? trim((string) ($oldItem['image'] ?? '')) : '';
                    if ($oldPath !== '' && !in_array($oldPath, $keptImages, true)) {
                        Storage::disk('public')->delete($oldPath);
                    }
                }

                $items = $eventItems;
                $images = [];
            }

            // Press & Media Coverage: one coverage item per row — headline,
            // publication, date/year, optional photo and the article link. The
            // posted rows are the whole list; a removed item's photo is deleted.
            if ($sectionType === 'press_crud') {
                $request->validate([
                    'image_files' => 'nullable|array',
                    'image_files.*' => 'nullable|file|mimes:png,jpg,jpeg|max:100',
                ], [
                    'image_files.*.mimes' => 'Each coverage photo must be a PNG, JPG or JPEG file.',
                    'image_files.*.max' => 'Each coverage photo must not be larger than 100 KB.',
                ]);

                $postedFiles = $request->file('image_files', []);
                $postedFiles = is_array($postedFiles) ? $postedFiles : [];

                $pressItems = [];
                $keptImages = [];
                foreach ((array) $request->input('items', []) as $index => $row) {
                    $title = trim((string) ($row['title'] ?? ''));
                    if ($title === '') {
                        continue; // a card without a headline has nothing to show
                    }

                    // The thumbnail is optional; a new upload replaces the
                    // item's current photo (and deletes the old file).
                    $imagePath = trim((string) ($row['image'] ?? ''));
                    $file = $postedFiles[$index] ?? null;
                    if ($file instanceof \Illuminate\Http\UploadedFile) {
                        if ($imagePath !== '') {
                            Storage::disk('public')->delete($imagePath);
                        }
                        $imagePath = $file->store('activity-images', 'public');
                    }

                    $pressItems[] = [
                        'title' => $title,
                        'outlet' => trim((string) ($row['outlet'] ?? '')),
                        'date' => trim((string) ($row['date'] ?? '')),
                        'url' => trim((string) ($row['url'] ?? '')),
                        'image' => $imagePath,
                    ];
                    if ($imagePath !== '') {
                        $keptImages[] = $imagePath;
                    }
                }

                // Remove the photos of coverage items the admin deleted.
                $previous = \App\Models\AboutUsContent::query()
                    ->where('page', $page)
                    ->where('section', $data['section'])
                    ->first();
                foreach ((array) ($previous->items ?? []) as $oldItem) {
                    $oldPath = is_array($oldItem) ? trim((string) ($oldItem['image'] ?? '')) : '';
                    if ($oldPath !== '' && !in_array($oldPath, $keptImages, true)) {
                        Storage::disk('public')->delete($oldPath);
                    }
                }

                $items = $pressItems;
                $images = [];
            }

            // Publications & Research Papers: one paper per row — title, the
            // publishing cell/year line and an optional link. No files are
            // involved, so the posted rows are the whole list.
            if ($sectionType === 'publication_crud') {
                $request->validate([
                    'image_files' => 'nullable|array',
                    'image_files.*' => 'nullable|file|mimes:png,jpg,jpeg|max:100',
                ], [
                    'image_files.*.mimes' => 'Each cover image must be a PNG, JPG or JPEG file.',
                    'image_files.*.max' => 'Each cover image must not be larger than 100 KB.',
                ]);

                $postedFiles = $request->file('image_files', []);
                $postedFiles = is_array($postedFiles) ? $postedFiles : [];

                $publicationItems = [];
                $keptImages = [];
                foreach ((array) $request->input('items', []) as $index => $row) {
                    $title = trim((string) ($row['title'] ?? ''));
                    if ($title === '') {
                        continue; // a cover without a title has nothing to show
                    }

                    // The cover image is optional; without one the page draws
                    // the generated gradient cover. An upload replaces the
                    // paper's current cover (and deletes the old file).
                    $imagePath = trim((string) ($row['image'] ?? ''));
                    $file = $postedFiles[$index] ?? null;
                    if ($file instanceof \Illuminate\Http\UploadedFile) {
                        if ($imagePath !== '') {
                            Storage::disk('public')->delete($imagePath);
                        }
                        $imagePath = $file->store('activity-images', 'public');
                    }

                    $publicationItems[] = [
                        'title' => $title,
                        'subtitle' => trim((string) ($row['subtitle'] ?? '')),
                        'url' => trim((string) ($row['url'] ?? '')),
                        'image' => $imagePath,
                    ];
                    if ($imagePath !== '') {
                        $keptImages[] = $imagePath;
                    }
                }

                // Remove the cover images of papers the admin deleted.
                $previous = \App\Models\AboutUsContent::query()
                    ->where('page', $page)
                    ->where('section', $data['section'])
                    ->first();
                foreach ((array) ($previous->items ?? []) as $oldItem) {
                    $oldPath = is_array($oldItem) ? trim((string) ($oldItem['image'] ?? '')) : '';
                    if ($oldPath !== '' && !in_array($oldPath, $keptImages, true)) {
                        Storage::disk('public')->delete($oldPath);
                    }
                }

                $items = $publicationItems;
                $images = [];
            }

            \App\Models\AboutUsContent::updateOrCreate(
                ['page' => $page, 'section' => $data['section']],
                [
                    'title' => $data['title'] ?? null,
                    'subtitle' => $data['subtitle'] ?? null,
                    'body' => $data['body'] ?? null,
                    'description' => $data['description'] ?? null,
                    'items' => $items,
                    // The posted rows are the whole list from now on, so adding
                    // or removing item rows (FAQ entries, cards, chips) sticks.
                    'items_exact' => $items !== null,
                    'images' => $images,
                ]
            );

            return response()->json([
                'status' => 200,
                'message' => 'Section saved. The website page now shows this content.',
            ]);
        } catch (\Exception $e) {
            return response()->json(['status' => 500, 'message' => 'Error: ' . $e->getMessage()], 500);
        }
    }

    /**
     * Saved content for one page — the admin preview and the frontend both
     * consume the same payload shape (section => {title, subtitle, body, items}).
     */
    public function FetchAboutContent($page)
    {
        $pages = \App\Models\AboutUsContent::allPages();
        if (!isset($pages[$page])) {
            return response()->json(['status' => 422, 'message' => 'Unknown page.'], 422);
        }

        return response()->json([
            'status' => 200,
            'data' => \App\Models\AboutUsContent::map($page),
        ]);
    }

    /**
     * Delete a saved section override — the frontend falls back to the
     * hardcoded defaults again.
     */
    public function ResetAboutSection(Request $request)
    {
        try {
            $data = $request->validate([
                'page' => 'required|string',
                'section' => 'required|string',
            ]);

            \App\Models\AboutUsContent::query()
                ->where('page', $data['page'])
                ->where('section', $data['section'])
                ->delete();

            return response()->json([
                'status' => 200,
                'message' => 'Section reset. The page now shows the original static content.',
            ]);
        } catch (\Exception $e) {
            return response()->json(['status' => 500, 'message' => 'Error: ' . $e->getMessage()], 500);
        }
    }

    public function CreatenoticeContent(Request $request)
    {
        $getData = $request->validate(
            [
                "website-notices-content" => "required|min:2",
                "website-notices-file" => "required|mimes:pdf",
                "website-notices-new-until" => "required|date",
            ],
            [
                "website-notices-content.required" =>
                    "The notices content tagline is required!",
                "website-notices-content.min" =>
                    "The notices content tagline must be at least 2 characters long!",
                "website-notices-file.required" =>
                    "A notices file is required!",
                "website-notices-file.mimes" => "The file must be an PDF file!",
            ],
        );

        $matchData = [
            "notice_content" => $getData["website-notices-content"],
            "new_until" => $getData["website-notices-new-until"] ?? null,
        ];

        if ($request->hasFile("website-notices-file")) {
            $matchData["notice_file"] = $request
                ->file("website-notices-file")
                ->store("landingnotice", "public");
        }

        NoticeContent::create($matchData);

        return response()->json([
            "status" => "success",
            "message" => "Notice added successfully!",
        ]);
    }

    public function DeleteNoticeContent($id)
    {
        try {
            $deleteNoticecontent = NoticeContent::find($id);
            if (!$deleteNoticecontent) {
                return response()->json([
                    "message" => "Campus content not found.",
                ]);
            }
            $deleteNoticecontent->delete();
            return response()->json([
                "message" => "Campus content deleted successfully.",
            ]);
        } catch (\Exception $e) {
            return response()->json([
                "message" => "An error occurred while deleting the content.",
            ]);
        }
    }

    public function FetchNoticeContent()
    {
        $fetchNoticecontent = NoticeContent::all();
        return response()->json($fetchNoticecontent);
    }

    public function UpdateNoticeContent($id)
    {
        try {
            $updateNoticeContent = NoticeContent::find($id);

            if (!$updateNoticeContent) {
                return response()->json(["message" => "Notice not found."]);
            } else {
                $getData = request()->validate(
                    [
                        "update-notice-modal-firstinput" => "nullable|min:2",
                        "update-notice-modal-secondinput" =>
                            "nullable|mimes:pdf",
                        "update-notice-modal-thirdinput" => "nullable|date",
                    ],
                    [
                        "update-notice-modal-firstinput.min" =>
                            "The notice content must be at least 2 characters long!",
                        "update-notice-modal-secondinput.mimes" =>
                            "The file must be a pdf file!",
                    ],
                );
                $matchData = [
                    "notice_content" =>
                        $getData["update-notice-modal-firstinput"],
                    "new_until" => $getData["update-notice-modal-thirdinput"] ?? null,
                ];

                if (request()->hasFile("update-notice-modal-secondinput")) {
                    if ($updateNoticeContent->notice_file) {
                        Storage::disk("public")->delete(
                            $updateNoticeContent->notice_file,
                        );
                    }

                    $matchData["notice_file"] = request()
                        ->file("update-notice-modal-secondinput")
                        ->store("landingnotice", "public");
                }

                $updateNoticeContent->update($matchData);
                return response()->json([
                    "status" => "success",
                    "message" => "Notice updated successfully!",
                ]);
            }
        } catch (\Exception $e) {
            return response()->json([
                "message" => "An error occurred while updating the notice.",
            ]);
        }
    }

    // ─── LATEST NEWS CRUD ──────────────────────────────────────────

    public function AddLatestNews(Request $request)
    {
        $request->validate([
            'news-content' => 'required|min:2',
            'news-new-until' => 'nullable|date',
        ], [
            'news-content.required' => 'Please enter news content.',
            'news-content.min' => 'News content must be at least 2 characters.',
        ]);

        $matchData = [
            'news_content' => $request['news-content'],
            'new_until' => $request['news-new-until'] ?? null,
            'is_active' => 1,
        ];

        $result = LatestNews::create($matchData);

        if ($result) {
            return response()->json([
                'status' => 200,
                'message' => 'Latest news added successfully!',
            ]);
        }
    }

    public function FetchLatestNews()
    {
        $news = LatestNews::orderBy('id', 'desc')->get()->map(function ($item) {
            $item->is_new = $item->is_new;
            return $item;
        });
        return response()->json($news);
    }

    public function UpdateLatestNews($id)
    {
        $news = LatestNews::find($id);
        if (!$news) {
            return response()->json(['status' => 404, 'message' => 'News not found.']);
        }

        $getData = request()->validate([
            'update-news-content' => 'nullable|min:2',
            'update-news-new-until' => 'nullable|date',
            'update-news-is-active' => 'nullable|boolean',
        ]);

        $matchData = [];
        if (isset($getData['update-news-content'])) {
            $matchData['news_content'] = $getData['update-news-content'];
        }
        if (array_key_exists('update-news-new-until', $getData)) {
            $matchData['new_until'] = $getData['update-news-new-until'];
        }
        if (request()->has('update-news-is-active')) {
            $matchData['is_active'] = request('update-news-is-active');
        }

        $news->update($matchData);

        return response()->json([
            'status' => 200,
            'message' => 'Latest news updated successfully!',
        ]);
    }

    public function DeleteLatestNews($id)
    {
        try {
            $news = LatestNews::find($id);
            if (!$news) {
                return response()->json(['message' => 'News not found.']);
            }
            $news->delete();
            return response()->json([
                'status' => 200,
                'message' => 'Latest news deleted successfully.',
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'An error occurred while deleting.',
            ]);
        }
    }

    public function CreatecourseContent(Request $request)
    {
        try {
            $request->validate([
                "website-course-about" => "required|min:2",
                "website-course-description" => "nullable|string",
                "website-course-image-tags" => "required|min:2",
                "website-course-image" => "required|mimes:png,jpg,jpeg|max:2048",
            ], [
                "website-course-about.required" => "The course content is required!",
                "website-course-about.min" => "The course content must be at least 2 characters long!",
                "website-course-image-tags.required" => "The course img tags are required!",
                "website-course-image-tags.min" => "The course img tags must be at least 2 characters long!",
                "website-course-image.required" => "A course img file is required!",
                "website-course-image.mimes" => "The course img must be an PNG, JPG, JPEG file!",
                "website-course-image.max" => "The course image must not exceed 2 MB!",
            ]);

            $image = $request->file("website-course-image");
            $imagePath = $image->getPathname();
            $imageSize = @getimagesize($imagePath);
            
            if (!$imageSize) {
                return response()->json([
                    "status" => "error",
                    "message" => "Invalid image file. Please upload a valid PNG, JPG, or JPEG image.",
                ], 422);
            }
            
            if ($imageSize[0] < 800 || $imageSize[1] < 400) {
                return response()->json([
                    "status" => "error",
                    "message" => "Image dimensions must be at least 800x400 pixels!",
                ], 422);
            }

            $getData = $request->only([
                "website-course-about",
                "website-course-description",
                "website-course-image-tags",
            ]);

            $matchData = [
                "about_course" => $getData["website-course-about"],
                "course_description" => $getData["website-course-description"] ?? null,
                "course_img_tags" => $getData["website-course-image-tags"],
            ];

            if ($request->hasFile("website-course-image")) {
                // Saved at a web-friendly size (see App\Support\ImageCompressor).
                $matchData["course_img"] = \App\Support\ImageCompressor::storePublic(
                    $request->file("website-course-image"),
                    "landingcourse",
                );
            }

            CourseContent::create($matchData);

            return response()->json([
                "status" => "success",
                "message" => "Course added successfully!",
            ]);
        } catch (\Exception $e) {
            return response()->json([
                "status" => "error",
                "message" => "An error occurred: " . $e->getMessage(),
            ], 500);
        }
    }

    public function FetchCourseContent()
    {
        $fetchCoursecontent = CourseContent::all();
        return response()->json($fetchCoursecontent);
    }

    public function DeleteCourseContent($id)
    {
        try {
            $deleteCoursecontent = CourseContent::find($id);
            if (!$deleteCoursecontent) {
                return response()->json([
                    "message" => "Course content not found.",
                ]);
            }
            $deleteCoursecontent->delete();
            return response()->json([
                "message" => "Course content deleted successfully.",
            ]);
        } catch (\Exception $e) {
            return response()->json([
                "message" => "An error occurred while deleting the content.",
            ]);
        }
    }

    public function UpdateCourseContent($id)
    {
        $updateCourseContent = CourseContent::find($id);

        if (!$updateCourseContent) {
            return response()->json(
                ["status" => "error", "message" => "Course not found."],
                404,
            );
        }

        $getData = request()->validate(
            [
                "update-course-modal-firstinput" => "nullable|min:2",
                "update-course-modal-thirdinput" => "nullable|min:2",
                "update-course-modal-description" => "nullable",
                "update-course-modal-secondinput" =>
                    "nullable|mimes:png,jpg,jpeg|max:2048",
            ],
            [
                "update-course-modal-firstinput.min" =>
                    "About course must be at least 2 characters long!",
                "update-course-modal-thirdinput.min" =>
                    "Course image tags must be at least 2 characters long!",
                "update-course-modal-secondinput.mimes" =>
                    "Course image must be a PNG, JPG, or JPEG file!",
                "update-course-modal-secondinput.max" =>
                    "The course image must not exceed 2 MB!",
            ],
        );

        if (request()->hasFile("update-course-modal-secondinput")) {
            $image = request()->file("update-course-modal-secondinput");
            $imageSize = getimagesize($image);
            if ($imageSize[0] < 800 || $imageSize[1] < 400) {
                return response()->json([
                    "status" => "error",
                    "message" => "Image dimensions must be at least 800x400 pixels!",
                ], 422);
            }
        }

        try {
            $matchData = [
                "about_course" => $getData["update-course-modal-firstinput"],
                "course_description" => $getData["update-course-modal-description"],
                "course_img_tags" => $getData["update-course-modal-thirdinput"],
            ];

            if (request()->hasFile("update-course-modal-secondinput")) {
                if ($updateCourseContent->course_img) {
                    Storage::disk("public")->delete(
                        $updateCourseContent->course_img,
                    );
                }
                // Saved at a web-friendly size (see App\Support\ImageCompressor).
                $matchData["course_img"] = \App\Support\ImageCompressor::storePublic(
                    request()->file("update-course-modal-secondinput"),
                    "landingcourse",
                );
            }

            $updateCourseContent->update($matchData);

            return response()->json([
                "status" => "success",
                "message" => "Course updated successfully!",
            ]);
        } catch (\Exception $e) {
            return response()->json(
                [
                    "status" => "error",
                    "message" => "An error occurred while updating the course.",
                ],
                500,
            );
        }
    }

    public function CreatevideoContent(Request $request)
    {
        $getData = $request->validate(
            [
                "website-youtube-videos-images-tags" => "required|min:2",
                "website-youtube-videos-url" => "required|min:2|url",
                "website-video-image" => "required|mimes:png,jpg,jpeg|max:500",
            ],
            [
                "website-youtube-videos-images-tags.required" =>
                    "The video content is required!",
                "website-youtube-videos-images-tags.min" =>
                    "The video content must be at least 2 characters long!",
                "website-youtube-videos-url.required" =>
                    "The video url is required!",
                "website-youtube-videos-url.min" =>
                    "The video url must be at least 2 characters long!",
                "website-youtube-videos-url.url" =>
                    "The video url must be valid url!",
                "website-video-image.required" =>
                    "A video img file is required!",
                "website-video-image.mimes" =>
                    "The video img must be an PNG, JPG, JPEG file!",
                "website-video-image.max" =>
                    "The video Img file size must not exceed 500 KB!",
            ],
        );

        $matchData = [
            "video_img_tag" => $getData["website-youtube-videos-images-tags"],
            "video_url" => $getData["website-youtube-videos-url"],
        ];

        if ($request->hasFile("website-video-image")) {
            $matchData["video_img"] = $request
                ->file("website-video-image")
                ->store("landingyoutubevideos", "public");
        }

        YoutubeContent::create($matchData);

        return response()->json([
            "status" => "success",
            "message" => "Video added successfully!",
        ]);
    }

    public function FetchVideoContent()
    {
        $fetchVideocontent = YoutubeContent::orderByRaw('published_at IS NULL')->orderByDesc('published_at')->orderByDesc('id')->get();
        return response()->json($fetchVideocontent);
    }

    public function DeleteVideoContent($id)
    {
        try {
            $deleteVideoscontent = YoutubeContent::find($id);
            if (!$deleteVideoscontent) {
                return response()->json([
                    "message" => "Youtube content not found.",
                ]);
            }
            $deleteVideoscontent->delete();
            return response()->json([
                "message" => "Youtube content deleted successfully.",
            ]);
        } catch (\Exception $e) {
            return response()->json([
                "message" => "An error occurred while deleting the content.",
            ]);
        }
    }

    public function UpdateVideosContent($id)
    {
        try {
            $updateVideosContent = YoutubeContent::find($id);

            if (!$updateVideosContent) {
                return response()->json([
                    "message" => "Video content not found.",
                ]);
            } else {
                $getData = request()->validate(
                    [
                        "update-youtube-modal-firstinput" => "nullable|min:2",
                        "update-youtube-modal-thirdinput" => "nullable|min:2",
                        "update-youtube-modal-secondinput" =>
                            "nullable|mimes:png,jpg,jpeg|max:500",
                    ],
                    [
                        "update-youtube-modal-firstinput.min" =>
                            "About course must be at least 2 characters long!",
                        "update-youtube-modal-thirdinput.min" =>
                            "Course image tags must be at least 2 characters long!",
                        "update-youtube-modal-secondinput.mimes" =>
                            "Course image must be a png jpg or jpeg file!",
                    ],
                );
                $matchData = [
                    "video_img_tag" =>
                        $getData["update-youtube-modal-firstinput"],
                    "video_url" => $getData["update-youtube-modal-thirdinput"],
                ];

                if (request()->hasFile("update-youtube-modal-secondinput")) {
                    if ($updateVideosContent->video_img) {
                        Storage::disk("public")->delete(
                            $updateVideosContent->video_img,
                        );
                    }

                    $matchData["video_img"] = request()
                        ->file("update-youtube-modal-secondinput")
                        ->store("landingyoutubevideos", "public");
                }

                $updateVideosContent->update($matchData);
                return response()->json([
                    "status" => "success",
                    "message" => "Video content updated successfully!",
                ]);
            }
        } catch (\Exception $e) {
            return response()->json([
                "message" =>
                    "An error occurred while updating the video content.",
            ]);
        }
    }

    public function CreatepartnerContent(Request $request)
    {
        $getData = $request->validate(
            [
                "website-partner-name" => "required|min:2",
                "website-partner-image" =>
                    "required|mimes:png,jpg,jpeg|max:250",
            ],
            [
                "website-partner-name.required" =>
                    "The partner name is required!",
                "website-partner-name.min" =>
                    "The partner name must be at least 2 characters long!",
                "website-partner-image.required" =>
                    "A partner img file is required!",
                "website-partner-image.mimes" =>
                    "The partner img must be an PNG, JPG, JPEG file!",
                "website-partner-image.max" =>
                    "The partner Img file size must not exceed 250 KB!",
            ],
        );

        $matchData = [
            "partner_name" => $getData["website-partner-name"],
        ];

        if ($request->hasFile("website-partner-image")) {
            // Saved at a web-friendly size (see App\Support\ImageCompressor).
            $matchData["partner_img"] = \App\Support\ImageCompressor::storePublic(
                $request->file("website-partner-image"),
                "landingpartner",
                600,
            );
        }

        PlacementpartnerContent::create($matchData);

        return response()->json([
            "status" => "success",
            "message" => "Partner added successfully!",
        ]);
    }

    public function FetchPartnerContent()
    {
        $fetchPartnercontent = PlacementpartnerContent::all();
        return response()->json($fetchPartnercontent);
    }

    public function UpdatePartnerContent($id)
    {
        try {
            $updatePartnerContent = PlacementpartnerContent::find($id);

            if (!$updatePartnerContent) {
                return response()->json(["message" => "Partner not found."]);
            } else {
                $getData = request()->validate(
                    [
                        "update-placement-modal-firstinput" => "nullable|min:2",
                        "update-placement-modal-secondinput" =>
                            "nullable|mimes:png,jpg,jpeg",
                    ],
                    [
                        "update-placement-modal-firstinput.min" =>
                            "The partner name must be at least 2 characters long!",
                        "update-placement-modal-secondinput.mimes" =>
                            "The image must be a PNG, JPG, JPEG file!",
                    ],
                );
                $matchData = [
                    "partner_name" =>
                        $getData["update-placement-modal-firstinput"],
                ];

                if (request()->hasFile("update-placement-modal-secondinput")) {
                    if ($updatePartnerContent->partner_img) {
                        Storage::disk("public")->delete(
                            $updatePartnerContent->partner_img,
                        );
                    }

                    // Saved at a web-friendly size (see App\Support\ImageCompressor).
                    $matchData["partner_img"] = \App\Support\ImageCompressor::storePublic(
                        request()->file("update-placement-modal-secondinput"),
                        "landingpartner",
                        600,
                    );
                }

                $updatePartnerContent->update($matchData);
                return response()->json([
                    "status" => "success",
                    "message" => "Partner updated successfully!",
                ]);
            }
        } catch (\Exception $e) {
            return response()->json([
                "message" => "An error occurred while updating the partner.",
            ]);
        }
    }

    public function DeletePlacementContent($id)
    {
        try {
            $deletePartnerscontent = PlacementpartnerContent::find($id);
            if (!$deletePartnerscontent) {
                return response()->json([
                    "message" => "Partner content not found.",
                ]);
            }
            $deletePartnerscontent->delete();
            return response()->json([
                "message" => "Partner content deleted successfully.",
            ]);
        } catch (\Exception $e) {
            return response()->json([
                "message" => "An error occurred while deleting the content.",
            ]);
        }
    }

    public function CreatememberContent(Request $request)
    {
        $getData = $request->validate(
            [
                "website-member-name" => "required|min:2",
                "website-member-image" => "required|mimes:png,jpg,jpeg|max:250",
            ],
            [
                "website-member-name.required" =>
                    "The member name is required!",
                "website-member-name.min" =>
                    "The member name must be at least 2 characters long!",
                "website-member-image.required" =>
                    "A member img file is required!",
                "website-member-image.mimes" =>
                    "The member img must be an PNG, JPG, JPEG file!",
                "website-member-image.max" =>
                    "The member Img file size must not exceed 250 KB!",
            ],
        );

        $matchData = [
            "member_name" => $getData["website-member-name"],
        ];

        if ($request->hasFile("website-member-image")) {
            // Saved at a web-friendly size (see App\Support\ImageCompressor).
            $matchData["member_img"] = \App\Support\ImageCompressor::storePublic(
                $request->file("website-member-image"),
                "landingmember",
                600,
            );
        }

        MemberContent::create($matchData);

        return response()->json([
            "status" => "success",
            "message" => "Member added successfully!",
        ]);
    }

    public function FetchMemberContent()
    {
        $fetchMembercontent = MemberContent::all();
        return response()->json($fetchMembercontent);
    }

    public function DeleteMemberContent($id)
    {
        try {
            $deleteMemberscontent = MemberContent::find($id);
            if (!$deleteMemberscontent) {
                return response()->json([
                    "message" => "Member content not found.",
                ]);
            }
            $deleteMemberscontent->delete();
            return response()->json([
                "message" => "Member content deleted successfully.",
            ]);
        } catch (\Exception $e) {
            return response()->json([
                "message" => "An error occurred while deleting the content.",
            ]);
        }
    }

    public function UpdateMemberContent($id)
    {
        try {
            $updateMemberContent = MemberContent::find($id);

            if (!$updateMemberContent) {
                return response()->json(["message" => "Member not found."]);
            } else {
                $getData = request()->validate(
                    [
                        "update-member-modal-firstinput" => "nullable|min:2",
                        "update-member-modal-secondinput" =>
                            "nullable|mimes:png,jpg,jpeg",
                    ],
                    [
                        "update-member-modal-firstinput.min" =>
                            "The member name must be at least 2 characters long!",
                        "update-member-modal-secondinput.mimes" =>
                            "The image must be a PNG, JPG, JPEG file!",
                    ],
                );
                $matchData = [
                    "member_name" => $getData["update-member-modal-firstinput"],
                ];

                if (request()->hasFile("update-member-modal-secondinput")) {
                    if ($updateMemberContent->member_img) {
                        Storage::disk("public")->delete(
                            $updateMemberContent->member_img,
                        );
                    }

                    // Saved at a web-friendly size (see App\Support\ImageCompressor).
                    $matchData["member_img"] = \App\Support\ImageCompressor::storePublic(
                        request()->file("update-member-modal-secondinput"),
                        "landingmember",
                        600,
                    );
                }

                $updateMemberContent->update($matchData);
                return response()->json([
                    "status" => "success",
                    "message" => "Partner updated successfully!",
                ]);
            }
        } catch (\Exception $e) {
            return response()->json([
                "message" => "An error occurred while updating the partner.",
            ]);
        }
    }

    public function CreateblogContent(Request $request)
    {
        $getData = $request->validate(
            [
                "website-blog-title" => "required|min:2",
                "website-blog-content" => "required",
                "website-blog-image" => "required|mimes:png,jpg,jpeg|max:500",
            ],
            [
                "website-blog-title.required" => "The blog title is required!",
                "website-blog-title.min" =>
                    "The blog title must be at least 2 characters long!",
                "website-blog-content.required" =>
                    "The blog content is required!",
                "website-blog-image.required" =>
                    "A blog image is required!",
                "website-blog-image.mimes" =>
                    "The blog image must be a PNG, JPG, or JPEG file!",
                "website-blog-image.max" =>
                    "The blog image file size must not exceed 500 KB!",
            ],
        );

        $matchData = [
            "blog_title" => $getData["website-blog-title"],
            "blog_content" => $getData["website-blog-content"],
        ];

        if ($request->hasFile("website-blog-image")) {
            // Saved at a web-friendly size (see App\Support\ImageCompressor).
            $matchData["blog_image"] = \App\Support\ImageCompressor::storePublic(
                $request->file("website-blog-image"),
                "landingblogs",
                1200,
            );
        }

        BlogsContent::create($matchData);

        return response()->json([
            "status" => "success",
            "message" => "Blog added successfully!",
        ]);
    }

    public function FetchBlogContent()
    {
        $fetchBlogcontent = BlogsContent::all();
        return response()->json($fetchBlogcontent);
    }

    public function DeleteBlogContent($id)
    {
        try {
            $deleteBlogscontent = BlogsContent::find($id);
            if (!$deleteBlogscontent) {
                return response()->json([
                    "message" => "Blogs content not found.",
                ]);
            }
            $deleteBlogscontent->delete();
            return response()->json([
                "message" => "Blogs content deleted successfully.",
            ]);
        } catch (\Exception $e) {
            return response()->json([
                "message" => "An error occurred while deleting the content.",
            ]);
        }
    }

    public function UpdateBlogContent($id)
    {
        try {
            $updateBlogContent = BlogsContent::find($id);

            if (!$updateBlogContent) {
                return response()->json(["message" => "Blog not found."]);
            } else {
                $getData = request()->validate(
                    [
                        "update-blog-modal-firstinput" => "nullable|min:2",
                        "update-blog-modal-thirdinput" => "nullable",
                        "update-blog-modal-secondinput" =>
                            "nullable|mimes:png,jpg,jpeg|max:500",
                    ],
                    [
                        "update-blog-modal-firstinput.min" =>
                            "Blog title must be at least 2 characters long!",
                        "update-blog-modal-secondinput.mimes" =>
                            "Blog image must be a png jpg or jpeg file!",
                    ],
                );
                $matchData = [
                    "blog_title" => $getData["update-blog-modal-firstinput"],
                    "blog_content" => $getData["update-blog-modal-thirdinput"],
                ];

                if (request()->hasFile("update-blog-modal-secondinput")) {
                    if ($updateBlogContent->blog_image) {
                        Storage::disk("public")->delete(
                            $updateBlogContent->blog_image,
                        );
                    }

                    // Saved at a web-friendly size (see App\Support\ImageCompressor).
                    $matchData["blog_image"] = \App\Support\ImageCompressor::storePublic(
                        request()->file("update-blog-modal-secondinput"),
                        "landingblogs",
                        1200,
                    );
                }

                $updateBlogContent->update($matchData);
                return response()->json([
                    "status" => "success",
                    "message" => "Blog updated successfully!",
                ]);
            }
        } catch (\Exception $e) {
            return response()->json([
                "message" => "An error occurred while updating the blog.",
            ]);
        }
    }

    // ─── CAREER PATH CRUD ──────────────────────────────────────────

    public function CreateCareerPathContent(Request $request)
    {
        $getData = $request->validate(
            [
                "career-path-title" => "required|min:2",
                "career-path-content" => "required",
                "career-path-short-desc" => "nullable",
            ],
            [
                "career-path-title.required" => "The career path title is required!",
                "career-path-title.min" =>
                    "The career path title must be at least 2 characters long!",
                "career-path-content.required" =>
                    "The career path content is required!",
            ],
        );

        $matchData = [
            "title" => $getData["career-path-title"],
            "short_desc" => $getData["career-path-short-desc"] ?? null,
            "content" => $getData["career-path-content"],
        ];

        CareerPathContent::create($matchData);

        return response()->json([
            "status" => "success",
            "message" => "Career path added successfully!",
        ]);
    }

    public function FetchCareerPathContent()
    {
        $fetchCareerPath = CareerPathContent::all();
        return response()->json($fetchCareerPath);
    }

    public function DeleteCareerPathContent($id)
    {
        try {
            $deleteCareerPath = CareerPathContent::find($id);
            if (!$deleteCareerPath) {
                return response()->json([
                    "message" => "Career path content not found.",
                ]);
            }
            $deleteCareerPath->delete();
            return response()->json([
                "status" => "success",
                "message" => "Career path content deleted successfully.",
            ]);
        } catch (\Exception $e) {
            return response()->json([
                "message" => "An error occurred while deleting the content.",
            ]);
        }
    }

    public function ToggleCareerPathVisibility(Request $request)
    {
        $request->validate([
            'id' => 'required|integer|exists:career_path_contents,id',
            'is_visible' => 'required|boolean',
        ]);

        $careerPath = CareerPathContent::findOrFail($request->id);
        $careerPath->is_visible = $request->is_visible;
        $careerPath->save();

        $status = $request->is_visible ? 'visible' : 'hidden';
        return response()->json([
            'status' => 'success',
            'message' => "Career path is now {$status} on the frontend.",
        ]);
    }

    public function UpdateCareerPathContent($id)
    {
        try {
            $updateCareerPath = CareerPathContent::find($id);

            if (!$updateCareerPath) {
                return response()->json(["message" => "Career path not found."]);
            } else {
                $getData = request()->validate(
                    [
                        "update-career-path-title" => "nullable|min:2",
                        "update-career-path-content" => "nullable",
                        "update-career-path-short-desc" => "nullable",
                    ],
                    [
                        "update-career-path-title.min" =>
                            "Career path title must be at least 2 characters long!",
                    ],
                );
                $matchData = [
                    "title" => $getData["update-career-path-title"],
                    "content" => $getData["update-career-path-content"],
                    "short_desc" => $getData["update-career-path-short-desc"] ?? null,
                ];

                $updateCareerPath->update($matchData);
                return response()->json([
                    "status" => "success",
                    "message" => "Career path updated successfully!",
                ]);
            }
        } catch (\Exception $e) {
            return response()->json([
                "message" => "An error occurred while updating the career path.",
            ]);
        }
    }

    // ─── AHA EDGE CRUD ──────────────────────────────────────────

    public function CreateAhaEdgeContent(Request $request)
    {
        $getData = $request->validate(
            [
                "aha-edge-title" => "required|min:2",
                "aha-edge-content" => "required",
                "aha-edge-short-desc" => "nullable",
            ],
            [
                "aha-edge-title.required" => "The AHA Edge title is required!",
                "aha-edge-title.min" =>
                    "The AHA Edge title must be at least 2 characters long!",
                "aha-edge-content.required" =>
                    "The AHA Edge content is required!",
            ],
        );

        $matchData = [
            "title" => $getData["aha-edge-title"],
            "short_desc" => $getData["aha-edge-short-desc"] ?? null,
            "content" => $getData["aha-edge-content"],
        ];

        AhaEdgeContent::create($matchData);

        return response()->json([
            "status" => "success",
            "message" => "AHA Edge content added successfully!",
        ]);
    }

    public function FetchAhaEdgeContent()
    {
        $fetchAhaEdge = AhaEdgeContent::all();
        return response()->json($fetchAhaEdge);
    }

    public function DeleteAhaEdgeContent($id)
    {
        try {
            $deleteAhaEdge = AhaEdgeContent::find($id);
            if (!$deleteAhaEdge) {
                return response()->json([
                    "message" => "AHA Edge content not found.",
                ]);
            }
            $deleteAhaEdge->delete();
            return response()->json([
                "status" => "success",
                "message" => "AHA Edge content deleted successfully.",
            ]);
        } catch (\Exception $e) {
            return response()->json([
                "message" => "An error occurred while deleting the content.",
            ]);
        }
    }

    public function ToggleAhaEdgeVisibility(Request $request)
    {
        $request->validate([
            'id' => 'required|integer|exists:aha_edge_contents,id',
            'is_visible' => 'required|boolean',
        ]);

        $ahaEdge = AhaEdgeContent::findOrFail($request->id);
        $ahaEdge->is_visible = $request->is_visible;
        $ahaEdge->save();

        $status = $request->is_visible ? 'visible' : 'hidden';
        return response()->json([
            'status' => 'success',
            'message' => "AHA Edge is now {$status} on the frontend.",
        ]);
    }

    public function UpdateAhaEdgeContent($id)
    {
        try {
            $updateAhaEdge = AhaEdgeContent::find($id);

            if (!$updateAhaEdge) {
                return response()->json(["message" => "AHA Edge content not found."]);
            } else {
                $getData = request()->validate(
                    [
                        "update-aha-edge-title" => "nullable|min:2",
                        "update-aha-edge-content" => "nullable",
                        "update-aha-edge-short-desc" => "nullable",
                    ],
                    [
                        "update-aha-edge-title.min" =>
                            "AHA Edge title must be at least 2 characters long!",
                    ],
                );
                $matchData = [
                    "title" => $getData["update-aha-edge-title"],
                    "content" => $getData["update-aha-edge-content"],
                    "short_desc" => $getData["update-aha-edge-short-desc"] ?? null,
                ];

                $updateAhaEdge->update($matchData);
                return response()->json([
                    "status" => "success",
                    "message" => "AHA Edge content updated successfully!",
                ]);
            }
        } catch (\Exception $e) {
            return response()->json([
                "message" => "An error occurred while updating the AHA Edge content.",
            ]);
        }
    }

    // ─── ADMIN INFO CRUD ──────────────────────────────────────────

    public function SaveAdminInfo(Request $request)
    {
        $request->validate([
            "address" => "nullable",
            "phone" => "nullable",
            "email" => "nullable|email",
            "website" => "nullable|url",
            "emergency_contact" => "nullable",
            "facebook" => "nullable|url",
            "twitter" => "nullable|url",
            "instagram" => "nullable|url",
            "linkedin" => "nullable|url",
            "youtube" => "nullable|url",
            "thread" => "nullable|url",
            // Contact Us page — repeatable FAQs and a per-day office-hour
            // schedule (a day with either time left blank is closed).
            "faqs" => "nullable|array",
            "faqs.*.question" => "nullable|string|max:255",
            "faqs.*.answer" => "nullable|string|max:2000",
            "office_hours" => "nullable|array",
            "office_hours.*.closed" => "nullable|boolean",
            "office_hours.*.open" => ["nullable", "regex:/^([01]\d|2[0-3]):[0-5]\d(:[0-5]\d)?$/"],
            "office_hours.*.close" => ["nullable", "regex:/^([01]\d|2[0-3]):[0-5]\d(:[0-5]\d)?$/"],
        ], [
            "office_hours.*.open.regex" => "Please enter a valid opening time (HH:MM).",
            "office_hours.*.close.regex" => "Please enter a valid closing time (HH:MM).",
            "faqs.*.question.max" => "FAQ question must be under 255 characters.",
            "faqs.*.answer.max" => "FAQ answer must be under 2000 characters.",
        ]);

        // FAQ rows: drop blank ones, then require every kept row to be complete.
        $faqs = collect($request->input("faqs", []))
            ->map(fn ($faq) => [
                "question" => trim((string) ($faq["question"] ?? "")),
                "answer" => trim((string) ($faq["answer"] ?? "")),
            ])
            ->filter(fn ($faq) => $faq["question"] !== "" || $faq["answer"] !== "")
            ->values();

        if ($faqs->contains(fn ($faq) => $faq["question"] === "" || $faq["answer"] === "")) {
            return response()->json([
                "status" => "error",
                "message" => "Every FAQ needs both a question and an answer.",
                "errors" => ["faqs" => ["Every FAQ needs both a question and an answer."]],
            ], 422);
        }

        // Office hours — one entry per day. A day ticked as "Closed" (or left
        // with a blank time) is stored as null, which the Contact Us page reads
        // as closed.
        $officeHours = [];
        foreach (\App\Models\AdminInfo::OFFICE_DAYS as $day) {
            $slot = $request->input("office_hours.$day", []);
            $open = substr(trim((string) ($slot["open"] ?? "")), 0, 5);
            $close = substr(trim((string) ($slot["close"] ?? "")), 0, 5);

            if (!empty($slot["closed"]) || $open === "" || $close === "") {
                $officeHours[$day] = null;
                continue;
            }

            if (strcmp($close, $open) <= 0) {
                return response()->json([
                    "status" => "error",
                    "message" => ucfirst($day) . ": the closing time must be after the opening time.",
                    "errors" => [
                        "office_hours.$day" => [ucfirst($day) . ": the closing time must be after the opening time."],
                    ],
                ], 422);
            }

            $officeHours[$day] = ["open" => $open, "close" => $close];
        }

        $adminInfo = \App\Models\AdminInfo::first();
        if (!$adminInfo) {
            $adminInfo = new \App\Models\AdminInfo();
        }

        $adminInfo->address = $request->address;
        $adminInfo->phone = $request->phone;
        $adminInfo->email = $request->email;
        $adminInfo->website = $request->website;
        $adminInfo->emergency_contact = $request->emergency_contact;
        $adminInfo->facebook = $request->facebook;
        $adminInfo->twitter = $request->twitter;
        $adminInfo->instagram = $request->instagram;
        $adminInfo->linkedin = $request->linkedin;
        $adminInfo->youtube = $request->youtube;
        $adminInfo->thread = $request->thread;
        $adminInfo->faqs = $faqs->all();
        $adminInfo->office_hours = $officeHours;
        $adminInfo->save();

        return response()->json([
            "status" => "success",
            "message" => "Admin info saved successfully!",
        ]);
    }

    public function FetchAdminInfo()
    {
        $adminInfo = \App\Models\AdminInfo::first();
        return response()->json($adminInfo ?: []);
    }

    public function ToggleAdminInfo(Request $request)
    {
        $request->validate([
            'is_active' => 'required|boolean',
        ]);

        $adminInfo = \App\Models\AdminInfo::first();
        if (!$adminInfo) {
            return response()->json([
                'status' => 'error',
                'message' => 'No admin info found. Save info first.',
            ]);
        }

        $adminInfo->is_active = $request->is_active;
        $adminInfo->save();

        $status = $request->is_active ? 'enabled' : 'disabled';
        return response()->json([
            'status' => 'success',
            'message' => "Admin info is now {$status}. Dynamic data will " . ($request->is_active ? 'be used' : 'NOT be used') . " on documents.",
        ]);
    }

    // ─── CONTACT US MESSAGES ──────────────────────────────────────

    /** Messages submitted from the public Contact Us form. */
    public function FetchContactMessages()
    {
        $messages = \App\Models\ContactMessage::orderByDesc("id")->get()->map(function ($message) {
            return [
                "id" => $message->id,
                "topic" => $message->topic ?: "Other",
                "name" => $message->name,
                "phone" => $message->phone,
                "email" => $message->email,
                "message" => $message->message,
                "is_read" => (bool) $message->is_read,
                "received_at" => $message->created_at?->timezone("Asia/Kolkata")->format("d M Y, h:i A"),
            ];
        });

        return response()->json([
            "status" => "success",
            "data" => $messages,
            "unread" => $messages->where("is_read", false)->count(),
        ]);
    }

    public function ToggleContactMessageRead(Request $request)
    {
        $request->validate(["id" => "required|integer"]);

        $message = \App\Models\ContactMessage::find($request->id);
        if (!$message) {
            return response()->json(["status" => "error", "message" => "Message not found."], 404);
        }

        $message->is_read = !$message->is_read;
        $message->save();

        return response()->json([
            "status" => "success",
            "is_read" => (bool) $message->is_read,
            "message" => $message->is_read ? "Marked as read." : "Marked as unread.",
        ]);
    }

    public function DeleteContactMessage(Request $request)
    {
        $request->validate(["id" => "required|integer"]);

        $message = \App\Models\ContactMessage::find($request->id);
        if (!$message) {
            return response()->json(["status" => "error", "message" => "Message not found."], 404);
        }

        $message->delete();

        return response()->json(["status" => "success", "message" => "Message deleted."]);
    }

    // ─── CAREERS: JOB POSTINGS ────────────────────────────────────

    public function FetchCareerJobs()
    {
        $jobs = \App\Models\CareerJob::orderByDesc("posted_at")->orderByDesc("id")->get()
            ->map(function ($job) {
                return [
                    "id" => $job->id,
                    "title" => $job->title,
                    "organization" => $job->organization,
                    "is_own" => (bool) $job->is_own,
                    "location" => $job->location,
                    "job_type" => $job->job_type,
                    "experience" => $job->experience,
                    "salary" => $job->salary,
                    "description" => $job->description,
                    "requirements" => implode("\n", $job->requirements ?? []),
                    "responsibilities" => implode("\n", $job->responsibilities ?? []),
                    "posted_at" => optional($job->posted_at)->format("Y-m-d"),
                    "posted_label" => optional($job->posted_at)->format("d M Y"),
                    "posted_ago" => $job->postedAgo(),
                    "is_active" => (bool) $job->is_active,
                    "applications" => \App\Models\CareerApplication::where("career_job_id", $job->id)->count(),
                ];
            });

        return response()->json(["status" => "success", "data" => $jobs]);
    }

    public function SaveCareerJob(Request $request)
    {
        $request->validate([
            "id" => "nullable|integer",
            "title" => "required|string|max:150",
            "organization" => "required|string|max:150",
            "is_own" => "nullable|boolean",
            "location" => "required|string|in:" . implode(",", \App\Models\CareerJob::LOCATIONS),
            "job_type" => "required|string|in:" . implode(",", \App\Models\CareerJob::JOB_TYPES),
            "experience" => "nullable|string|max:100",
            "salary" => "nullable|string|max:100",
            "description" => "nullable|string|max:2000",
            "requirements" => "nullable|string|max:4000",
            "responsibilities" => "nullable|string|max:4000",
            "posted_at" => "nullable|date",
            "is_active" => "nullable|boolean",
        ], [
            "title.required" => "Please enter the job title.",
            "organization.required" => "Please enter the organization name.",
            "posted_at.date" => "Please enter a valid posted date.",
            "location.required" => "Please choose a location.",
            "location.in" => "Please choose a location from the list.",
            "job_type.required" => "Please choose a job type.",
            "job_type.in" => "Please choose a job type from the list.",
        ]);

        $job = null;
        if ($request->id) {
            $job = \App\Models\CareerJob::find($request->id);
            if (!$job) {
                return response()->json(["status" => "error", "message" => "Job not found."], 404);
            }
        }

        // One requirement / responsibility per line in the admin form.
        $lines = function ($value) {
            return collect(preg_split("/\r\n|\r|\n/", (string) $value))
                ->map(fn ($line) => trim($line))
                ->filter()
                ->values()
                ->all();
        };

        if (!$job) {
            $job = new \App\Models\CareerJob();
            $job->posted_at = now();
        }

        $job->title = trim($request->title);
        $job->organization = trim($request->organization);
        $job->is_own = $request->boolean("is_own");
        $job->location = trim((string) $request->location) ?: null;
        $job->job_type = trim((string) $request->job_type) ?: null;
        $job->experience = trim((string) $request->experience) ?: null;
        $job->salary = trim((string) $request->salary) ?: null;
        $job->description = trim((string) $request->description) ?: null;
        $job->requirements = $lines($request->requirements);
        $job->responsibilities = $lines($request->responsibilities);
        if ($request->filled("posted_at")) {
            $job->posted_at = \Carbon\Carbon::parse($request->posted_at)->startOfDay();
        } elseif (!$job->posted_at) {
            $job->posted_at = now();
        }
        $job->is_active = $request->boolean("is_active");
        $job->save();

        $message = $job->wasRecentlyCreated ? "Job posted" : "Job updated";
        $message .= $job->is_active
            ? " and is live on the Careers page."
            : " as a draft — tick Published to show it on the Careers page.";

        return response()->json([
            "status" => "success",
            "message" => $message,
            "is_active" => (bool) $job->is_active,
            "id" => $job->id,
        ]);
    }

    public function ToggleCareerJobStatus(Request $request)
    {
        $request->validate(["id" => "required|integer"]);

        $job = \App\Models\CareerJob::find($request->id);
        if (!$job) {
            return response()->json(["status" => "error", "message" => "Job not found."], 404);
        }

        $job->is_active = !$job->is_active;
        $job->save();

        return response()->json([
            "status" => "success",
            "is_active" => (bool) $job->is_active,
            "message" => $job->is_active
                ? "Job published — it is now visible on the Careers page."
                : "Job unpublished — it is now a draft and hidden from the Careers page.",
        ]);
    }

    public function DeleteCareerJob(Request $request)
    {
        $request->validate(["id" => "required|integer"]);

        $job = \App\Models\CareerJob::find($request->id);
        if (!$job) {
            return response()->json(["status" => "error", "message" => "Job not found."], 404);
        }

        // Applications keep their job_title / organization copy for the record.
        $job->delete();

        return response()->json(["status" => "success", "message" => "Job deleted."]);
    }

    // ─── CAREERS: APPLICATIONS ───────────────────────────────────

    public function FetchCareerApplications()
    {
        $applications = \App\Models\CareerApplication::orderByDesc("id")->get()->map(function ($application) {
            return [
                "id" => $application->id,
                "job_title" => $application->job_title,
                "organization" => $application->organization,
                "name" => $application->name,
                "email" => $application->email,
                "phone" => $application->phone,
                "experience" => $application->experience,
                "note" => $application->note,
                "resume_name" => $application->resume_name,
                "resume_url" => route("download-career-resume", $application->id),
                "resume_view_url" => route("download-career-resume", $application->id) . "?view=1",
                "resume_viewable" => in_array(
                    strtolower((string) pathinfo((string) $application->resume_path, PATHINFO_EXTENSION)),
                    ["pdf", "jpg", "jpeg", "png", "webp"],
                    true
                ),
                "is_read" => (bool) $application->is_read,
                "received_at" => $application->created_at?->timezone("Asia/Kolkata")->format("d M Y, h:i A"),
            ];
        });

        return response()->json([
            "status" => "success",
            "data" => $applications,
            "unread" => $applications->where("is_read", false)->count(),
        ]);
    }

    public function ToggleCareerApplicationRead(Request $request)
    {
        $request->validate(["id" => "required|integer"]);

        $application = \App\Models\CareerApplication::find($request->id);
        if (!$application) {
            return response()->json(["status" => "error", "message" => "Application not found."], 404);
        }

        $application->is_read = !$application->is_read;
        $application->save();

        return response()->json([
            "status" => "success",
            "is_read" => (bool) $application->is_read,
            "message" => $application->is_read ? "Marked as read." : "Marked as unread.",
        ]);
    }

    /**
     * The CV an applicant uploaded. ?view=1 opens it in the browser instead of
     * downloading it, so the office can read a CV in another tab without saving
     * a copy. storage/career-resumes is blocked at the web server, so this admin
     * route is the only way to it.
     */
    public function DownloadCareerResume($id, Request $request)
    {
        $application = \App\Models\CareerApplication::findOrFail($id);
        $disk = \Illuminate\Support\Facades\Storage::disk("public");

        if (!$application->resume_path || !$disk->exists($application->resume_path)) {
            abort(404, "Resume file not found.");
        }

        $path = $disk->path($application->resume_path);
        $name = $application->resume_name ?: "resume.pdf";

        if (!$request->boolean("view")) {
            return response()->download($path, $name);
        }

        // Only formats a browser renders safely are shown inline; anything else
        // (.doc, .docx, .zip) is downloaded, because an inline unknown type
        // invites the browser to run it.
        $inlineTypes = [
            "pdf" => "application/pdf",
            "jpg" => "image/jpeg",
            "jpeg" => "image/jpeg",
            "png" => "image/png",
            "webp" => "image/webp",
        ];
        $extension = strtolower(pathinfo($application->resume_path, PATHINFO_EXTENSION));
        if (!isset($inlineTypes[$extension])) {
            return response()->download($path, $name);
        }

        return response()->file($path, [
            "Content-Type" => $inlineTypes[$extension],
            "Content-Disposition" => 'inline; filename="' . addslashes($name) . '"',
            "X-Content-Type-Options" => "nosniff",
            "Content-Security-Policy" => "default-src 'none'; img-src 'self'; object-src 'none'; sandbox",
            "Cache-Control" => "no-store, private",
            "X-Robots-Tag" => "noindex",
        ]);
    }

    public function DeleteCareerApplication(Request $request)
    {
        $request->validate(["id" => "required|integer"]);

        $application = \App\Models\CareerApplication::find($request->id);
        if (!$application) {
            return response()->json(["status" => "error", "message" => "Application not found."], 404);
        }

        $disk = \Illuminate\Support\Facades\Storage::disk("public");
        if ($application->resume_path && $disk->exists($application->resume_path)) {
            $disk->delete($application->resume_path);
        }
        $application->delete();

        return response()->json(["status" => "success", "message" => "Application deleted."]);
    }

    // ─── EMPLOYER REGISTRATIONS ──────────────────────────────────

    public function FetchEmployerRegistrations()
    {
        $registrations = \App\Models\EmployerRegistration::orderByDesc("id")->get()->map(function ($r) {
            return [
                "id" => $r->id,
                "reference" => $r->reference,
                "org_name" => $r->org_name,
                "org_type" => $r->org_type,
                "sector" => $r->sector,
                "intl" => $r->intl,
                "address" => $r->address,
                "city" => $r->city,
                "state" => $r->state,
                "country" => $r->country,
                "pin" => $r->pin,
                "website" => $r->website,
                "org_doc_name" => $r->org_doc_name,
                "org_doc_url" => $r->org_doc_path ? route("download-employer-document", $r->id) : null,
                "contact_name" => $r->contact_name,
                "designation" => $r->designation,
                "email" => $r->email,
                "phone" => $r->phone,
                "alt_phone" => $r->alt_phone,
                "alt_email" => $r->alt_email,
                "collab" => $r->collab ?: [],
                "collab_other" => $r->collab_other,
                "jobs" => $r->jobs ?: [],
                "job_note" => $r->job_note,
                "int_area" => $r->int_area,
                "int_dur" => $r->int_dur,
                "int_elig" => $r->int_elig,
                "int_num" => $r->int_num,
                "int_loc" => $r->int_loc,
                "int_sup" => $r->int_sup,
                "skills_req" => $r->skills_req,
                "remarks" => $r->remarks,
                "consents" => $r->consents ?: [],
                "status" => $r->status,
                "status_label" => $r->statusLabel(),
                "is_read" => (bool) $r->is_read,
                "admin_note" => $r->admin_note,
                "employer_id" => $r->employer_id,
                "review_note" => $r->review_note,
                // Pending rows have neither timestamp, so this must stay null-safe
                // (optional(null)->timezone() returns null and the ->format() then crashes).
                "decided_at" => ($r->approved_at ?? $r->rejected_at)?->timezone("Asia/Kolkata")->format("d M Y, h:i A"),
                "received_at" => $r->created_at?->timezone("Asia/Kolkata")->format("d M Y, h:i A"),
            ];
        });

        return response()->json([
            "status" => "success",
            "data" => $registrations,
            "unread" => $registrations->where("is_read", false)->count(),
            "statuses" => \App\Models\EmployerRegistration::STATUSES,
        ]);
    }

    public function ToggleEmployerRegistrationRead(Request $request)
    {
        $request->validate(["id" => "required|integer"]);

        $registration = \App\Models\EmployerRegistration::find($request->id);
        if (!$registration) {
            return response()->json(["status" => "error", "message" => "Registration not found."], 404);
        }

        $registration->is_read = !$registration->is_read;
        $registration->save();

        return response()->json([
            "status" => "success",
            "is_read" => (bool) $registration->is_read,
            "message" => $registration->is_read ? "Marked as read." : "Marked as unread.",
        ]);
    }

    public function UpdateEmployerRegistrationStatus(Request $request)
    {
        $request->validate([
            "id" => "required|integer",
            "status" => "required|string|in:" . implode(",", array_keys(\App\Models\EmployerRegistration::STATUSES)),
            "admin_note" => "nullable|string|max:2000",
        ]);

        $registration = \App\Models\EmployerRegistration::find($request->id);
        if (!$registration) {
            return response()->json(["status" => "error", "message" => "Registration not found."], 404);
        }

        // Decisions are final: an approved or rejected registration is
        // read-only. This mirrors the pending → approved / rejected flow of
        // the pledge and enrollment-verification sections, where decided
        // rows can only be viewed — the modal hides its editor as well.
        if (in_array($registration->status, ["approved", "rejected"], true)) {
            return response()->json([
                "status" => "error",
                "message" => "This registration is already " . strtolower($registration->statusLabel()) . " and can no longer be edited.",
            ], 422);
        }

        $note = trim((string) $request->admin_note) ?: null;
        $registration->admin_note = $note;

        // The decision itself goes through the model so approving mints the
        // employer ID exactly once and rejecting clears it again.
        if ($request->status === "approved") {
            $registration->approve($note);
        } elseif ($request->status === "rejected") {
            $registration->reject($note);
        } else {
            $registration->status = "pending";
            $registration->approved_at = null;
            $registration->rejected_at = null;
            $registration->is_read = true;
            $registration->save();
        }

        if (in_array($request->status, ["approved", "rejected"], true)) {
            \App\Support\FormNotifier::statusChanged('employer registration', $request->status === "approved", $registration->email, $registration->contact_name, $registration->reference,
                ['Organisation' => $registration->org_name, 'Employer ID' => $registration->employer_id],
                $request->status === "rejected" ? $note : null);
        }

        return response()->json([
            "status" => "success",
            "message" => $request->status === "approved"
                ? "Registration approved. Employer ID " . $registration->employer_id . " generated."
                : "Status updated to " . $registration->statusLabel() . ".",
            "status_label" => $registration->statusLabel(),
            "employer_id" => $registration->employer_id,
            "review_note" => $registration->review_note,
        ]);
    }

    public function DownloadEmployerDocument($id)
    {
        $registration = \App\Models\EmployerRegistration::findOrFail($id);
        $disk = \Illuminate\Support\Facades\Storage::disk("public");

        if (!$registration->org_doc_path || !$disk->exists($registration->org_doc_path)) {
            abort(404, "Organisation document not found.");
        }

        return response()->download($disk->path($registration->org_doc_path), $registration->org_doc_name ?: "organisation-proof");
    }

    public function DeleteEmployerRegistration(Request $request)
    {
        $request->validate(["id" => "required|integer"]);

        $registration = \App\Models\EmployerRegistration::find($request->id);
        if (!$registration) {
            return response()->json(["status" => "error", "message" => "Registration not found."], 404);
        }

        $disk = \Illuminate\Support\Facades\Storage::disk("public");
        if ($registration->org_doc_path && $disk->exists($registration->org_doc_path)) {
            $disk->delete($registration->org_doc_path);
        }
        $registration->delete();

        return response()->json(["status" => "success", "message" => "Registration deleted."]);
    }

    // ─── MEMBERSHIP APPLICATIONS / ENGAGEMENT INTERESTS ──────────

    public function FetchMembershipSubmissions(Request $request)
    {
        $type = trim((string) $request->get("type", ""));

        $query = \App\Models\MembershipSubmission::orderByDesc("id");
        if (array_key_exists($type, \App\Models\MembershipSubmission::TYPES)) {
            $query->where("type", $type);
        }

        $rows = $query->get()->map(function ($row) {
            $files = [];
            foreach ((array) ($row->files ?? []) as $key => $file) {
                if (!is_array($file) || empty($file["path"])) {
                    continue;
                }
                $files[$key] = [
                    "name" => $file["name"] ?? basename($file["path"]),
                    "size" => $file["size"] ?? null,
                    "url" => route("download-membership-file", [$row->id, $key]),
                ];
            }

            return [
                "id" => $row->id,
                "type" => $row->type,
                "type_label" => $row->typeLabel(),
                "reference" => $row->reference,
                "membership_no" => $row->membership_no,
                "name" => $row->name,
                "email" => $row->email,
                "mobile" => $row->mobile,
                "category" => $row->category,
                "city" => $row->city,
                "state" => $row->state,
                "status" => $row->status,
                "status_label" => $row->statusLabel(),
                "is_read" => (bool) $row->is_read,
                "admin_note" => $row->admin_note,
                "review_note" => $row->review_note,
                "payload" => $row->payload ?: [],
                "files" => $files,
                "decided_at" => ($row->approved_at ?? $row->rejected_at)?->timezone("Asia/Kolkata")->format("d M Y, h:i A"),
                "received_at" => $row->created_at?->timezone("Asia/Kolkata")->format("d M Y, h:i A"),
                // What the applicant says they paid, for the office to check against
                // the bank before approving. The amount comes from the fee settings,
                // never from the form.
                "payment_required" => (bool) $row->payment_required,
                "payment_amount" => $row->payment_required ? (float) $row->payment_amount : null,
                "payment_mode" => $row->payment_mode === "qr" ? "UPI / QR" : ($row->payment_mode ? "Bank transfer" : null),
                "payment_reference" => $row->payment_reference,
                "payment_bank" => $row->payment_bank,
                "payment_date" => $row->payment_date?->format("d M Y"),
                "payment_proof" => $row->payment_screenshot ? route("download-membership-payment", $row->id) : null,
                "payment_verified_at" => $row->payment_verified_at?->timezone("Asia/Kolkata")->format("d M Y, h:i A"),
                "certificate_url" => \App\Support\Membership::certified($row) ? route("membership-certificate", $row->id) : null,
            ];
        });

        return response()->json([
            "status" => "success",
            "data" => $rows,
            "unread" => $rows->where("is_read", false)->count(),
            "types" => \App\Models\MembershipSubmission::TYPES,
            "statuses" => \App\Models\MembershipSubmission::STATUSES,
        ]);
    }

    public function ToggleMembershipSubmissionRead(Request $request)
    {
        $request->validate(["id" => "required|integer"]);

        $submission = \App\Models\MembershipSubmission::find($request->id);
        if (!$submission) {
            return response()->json(["status" => "error", "message" => "Submission not found."], 404);
        }

        $submission->is_read = !$submission->is_read;
        $submission->save();

        return response()->json([
            "status" => "success",
            "is_read" => (bool) $submission->is_read,
            "message" => $submission->is_read ? "Marked as read." : "Marked as unread.",
        ]);
    }

    public function UpdateMembershipSubmissionStatus(Request $request)
    {
        $request->validate([
            "id" => "required|integer",
            "status" => "required|string|in:" . implode(",", array_keys(\App\Models\MembershipSubmission::STATUSES)),
            "admin_note" => "nullable|string|max:2000",
        ]);

        $submission = \App\Models\MembershipSubmission::find($request->id);
        if (!$submission) {
            return response()->json(["status" => "error", "message" => "Submission not found."], 404);
        }

        // Decisions are final, exactly like employer registrations.
        if (in_array($submission->status, ["approved", "rejected"], true)) {
            return response()->json([
                "status" => "error",
                "message" => "This submission is already " . strtolower($submission->statusLabel()) . " and can no longer be edited.",
            ], 422);
        }

        $note = trim((string) $request->admin_note) ?: null;
        $submission->admin_note = $note;

        if ($request->status === "approved") {
            $submission->approve($note);
        } elseif ($request->status === "rejected") {
            $submission->reject($note);
        } else {
            $submission->status = "pending";
            $submission->approved_at = null;
            $submission->rejected_at = null;
            $submission->is_read = true;
            $submission->save();
        }

        if (in_array($request->status, ["approved", "rejected"], true)) {
            // On approval the certificate exists straight away, so the email carries a
            // signed link to it as the next step rather than asking the member to write in.
            $nextStep = null;
            if (\App\Support\Membership::certified($submission)) {
                $nextStep = 'Your certificate is ready. Open or print it here: '
                    . \Illuminate\Support\Facades\URL::signedRoute('membership-certificate-mine', ['id' => $submission->id]);
            }

            \App\Support\FormNotifier::statusChanged(str_replace(['-', '_'], ' ', (string) $submission->type) . ' application', $request->status === "approved",
                $submission->email, $submission->name, $submission->reference,
                ['Membership no.' => $submission->membership_no, 'Category' => $submission->category],
                $request->status === "rejected" ? $note : null, $nextStep);
        }

        return response()->json([
            "status" => "success",
            "message" => $request->status === "approved"
                ? ($submission->membership_no
                    ? "Application approved. Membership number " . $submission->membership_no . " generated."
                    : "Submission approved.")
                : "Status updated to " . $submission->statusLabel() . ".",
            "status_label" => $submission->statusLabel(),
            "membership_no" => $submission->membership_no,
            "review_note" => $submission->review_note,
        ]);
    }

    public function DownloadMembershipFile($id, $field)
    {
        $submission = \App\Models\MembershipSubmission::findOrFail($id);
        $files = (array) ($submission->files ?? []);
        $file = $files[$field] ?? null;

        $disk = \Illuminate\Support\Facades\Storage::disk("public");
        if (!$file || empty($file["path"]) || !$disk->exists($file["path"])) {
            abort(404, "Document not found.");
        }

        return response()->download($disk->path($file["path"]), $file["name"] ?? basename($file["path"]));
    }

    /** The payment screenshot or receipt an applicant uploaded. Admin only. */
    public function DownloadMembershipPayment($id)
    {
        $submission = \App\Models\MembershipSubmission::findOrFail($id);
        $disk = \Illuminate\Support\Facades\Storage::disk("public");
        if (!$submission->payment_screenshot || !$disk->exists($submission->payment_screenshot)) {
            abort(404, "Payment proof not found.");
        }

        return response()->download(
            $disk->path($submission->payment_screenshot),
            $submission->reference . "-payment." . pathinfo($submission->payment_screenshot, PATHINFO_EXTENSION)
        );
    }

    public function UpdateAhaEdgeImage(Request $request)
    {
        $request->validate([
            "aha-edge-image-input" => "required|mimes:png,jpg,jpeg|max:2048|dimensions:max_width=150,max_height=180",
        ], [
            "aha-edge-image-input.required" => "Please select an image!",
            "aha-edge-image-input.mimes" => "The image must be a PNG, JPG, or JPEG file!",
            "aha-edge-image-input.max" => "The image file size must not exceed 2 MB!",
            "aha-edge-image-input.dimensions" => "The image must be 150px wide or smaller, and 180px tall or smaller!",
        ]);

        $landing = \App\Models\LandingContents::first();
        if (!$landing) {
            $landing = \App\Models\LandingContents::create([]);
        }

        if ($landing->aha_edge_image) {
            \Illuminate\Support\Facades\Storage::disk("public")->delete($landing->aha_edge_image);
        }

        $path = $request->file("aha-edge-image-input")->store("ahaedge", "public");
        $landing->aha_edge_image = $path;
        $landing->save();

        return response()->json([
            "status" => "success",
            "message" => "AHA Edge image updated successfully!",
            "image_url" => asset("storage/" . $path),
        ]);
    }

    public function CreateTestimonialContent(Request $request)
    {
        $getData = $request->validate(
            [
                "testimonial-name" => "required|min:2",
                "testimonial-designation" => "required|min:2",
                "testimonial-review" => "required|min:5",
                "testimonial-rating" => "required|integer|min:1|max:5",
                "testimonial-image" => "nullable|mimes:png,jpg,jpeg|max:2048",
            ],
            [
                "testimonial-name.required" => "Name is required!",
                "testimonial-designation.required" =>
                    "Designation is required!",
                "testimonial-review.required" => "Review is required!",
                "testimonial-rating.required" => "Rating is required!",
                "testimonial-image.mimes" => "Image must be PNG, JPG or JPEG!",
                "testimonial-image.max" => "Image must not exceed 2 MB!",
            ],
        );

        $matchData = [
            "testimonial_name" => $getData["testimonial-name"],
            "testimonial_designation" => $getData["testimonial-designation"],
            "testimonial_review" => $getData["testimonial-review"],
            "testimonial_rating" => $getData["testimonial-rating"],
        ];

        if ($request->hasFile("testimonial-image")) {
            $matchData["testimonial_image"] = $request
                ->file("testimonial-image")
                ->store("landingtestimonials", "public");
        }

        TestimonialContent::create($matchData);

        return response()->json([
            "status" => "success",
            "message" => "Testimonial added successfully!",
        ]);
    }

    public function FetchTestimonialContent()
    {
        return response()->json(
            TestimonialContent::orderBy("id", "desc")->get(),
        );
    }

    public function DeleteTestimonialContent($id)
    {
        $item = TestimonialContent::find($id);
        if (!$item) {
            return response()->json(
                ["status" => "error", "message" => "Testimonial not found."],
                404,
            );
        }
        if ($item->testimonial_image) {
            Storage::disk("public")->delete($item->testimonial_image);
        }
        $item->delete();
        return response()->json([
            "status" => "success",
            "message" => "Testimonial deleted successfully.",
        ]);
    }

    public function UpdateTestimonialContent($id)
    {
        $item = TestimonialContent::find($id);
        if (!$item) {
            return response()->json(
                ["status" => "error", "message" => "Testimonial not found."],
                404,
            );
        }

        $getData = request()->validate(
            [
                "update-testimonial-name" => "nullable|min:2",
                "update-testimonial-designation" => "nullable|min:2",
                "update-testimonial-review" => "nullable|min:5",
                "update-testimonial-rating" => "nullable|integer|min:1|max:5",
                "update-testimonial-image" =>
                    "nullable|mimes:png,jpg,jpeg|max:2048",
            ],
            [
                "update-testimonial-image.mimes" =>
                    "Image must be PNG, JPG or JPEG!",
                "update-testimonial-image.max" => "Image must not exceed 2 MB!",
            ],
        );

        try {
            $matchData = [
                "testimonial_name" =>
                    $getData["update-testimonial-name"] ??
                    $item->testimonial_name,
                "testimonial_designation" =>
                    $getData["update-testimonial-designation"] ??
                    $item->testimonial_designation,
                "testimonial_review" =>
                    $getData["update-testimonial-review"] ??
                    $item->testimonial_review,
                "testimonial_rating" =>
                    $getData["update-testimonial-rating"] ??
                    $item->testimonial_rating,
            ];

            if (request()->hasFile("update-testimonial-image")) {
                if ($item->testimonial_image) {
                    Storage::disk("public")->delete($item->testimonial_image);
                }
                $matchData["testimonial_image"] = request()
                    ->file("update-testimonial-image")
                    ->store("landingtestimonials", "public");
            }

            $item->update($matchData);

            return response()->json([
                "status" => "success",
                "message" => "Testimonial updated successfully!",
            ]);
        } catch (\Exception $e) {
            return response()->json(
                [
                    "status" => "error",
                    "message" => "An error occurred while updating.",
                ],
                500,
            );
        }
    }

    public function AddStudentPersonalDetails(Request $request)
    {
        // Seat check — this does NOT stop the admin from filling the form. The new
        // student record is always saved as PENDING (approval comes later, after the
        // academic details); the batch's seat is checked when it is approved
        // (ApprovecenterAdmission).
        $seatState = SeatAvailabilityService::resolve(
            SeatAvailabilityService::NEW_STUDENT,
            $request->input('applicant-course'),
            $request->input('applicant-session'),
            $request->input('applicant-months')
        );

        $getData = $request->validate(
            [
                "applicant-first-name" => "required|min:2",
                "applicant-last-name" => "required|min:1|max:100",   // one letter is allowed: many students (e.g. South India) use an initial such as "G"
                "applicant-father-name" => "required|min:2",
                "applicant-mother-name" => "required|min:2",
                "applicant-mobile-no" => "required|numeric|digits:10",
                "applicant-email-id" => "required|email",
                "applicant-aadhaar-no" => "required|numeric|digits:12",
                "applicant-caste" => "required",
                "applicant-gender" => "required",
                "applicant-religion" => "required",
                "applicant-physicallychallenged" => "required",
                "applicant-blood-grp" => "required",
                "applicant-course-department" => "required",
                "applicant-course" => "required",
                "applicant-months" => "required",
                "applicant-year" => "required",
                "applicant-session" => "required",
                "applicant-nationality" => "required",
                "applicant-village" => "required",
                "applicant-post" => "required",
                "applicant-district" => "required",
                "applicant-state" => "required",
                "applicant-city" => "required",
                "applicant-zip" => "required|digits:6",
                "applicant-dob" => "required",
                "applicant-profile-img" =>
                    "required|mimes:png,jpg,jpeg|max:300",
                "applicant-aadhaar-img" => "required|mimes:pdf",
                "applicant-category-document" =>
                    "required_unless:applicant-caste,Unreversed|mimes:pdf|max:300",
                "applicant-disability-document" =>
                    "required_if:applicant-physicallychallenged,Yes|mimes:pdf|max:300",
                "applicant-signature" => "required|mimes:jpg,png,jpeg|max:300",
                "applicant-centre" => [
                    'required_without:applicant-course-department',
                    function ($attribute, $value, $fail) use ($request) {
                        $department = $request->input('applicant-course-department');
                        if ($department) {
                            $dept = \App\Models\CreateDepartment::where('academic_department_name', $department)->first();
                            // Departments awarded online (Fellowship) have no
                            // study centre, so the field is neither shown nor required.
                            if ($dept && $dept->requires_centre && empty($value)) {
                                $fail('Please select student centre.');
                            }
                        }
                    },
                ],
            ],
            [
                "applicant-first-name.required" =>
                    "Please enter students first name.",
                "applicant-first-name.min" =>
                    "First name should be at least 2 characters.",
                "applicant-last-name.required" =>
                    "Please enter the student's last name (an initial such as G is fine).",
                "applicant-last-name.min" =>
                    "Please enter the student's last name (an initial such as G is fine).",
                "applicant-father-name.required" =>
                    "Please enter students father name.",
                "applicant-father-name.min" =>
                    "Father name should be at least 2 characters.",
                "applicant-mother-name.required" =>
                    "Please enter student mother name.",
                "applicant-mother-name.min" =>
                    "Mother name should be at least 2 characters.",
                "applicant-mobile-no.required" =>
                    "Please enter student mobile number.",
                "applicant-mobile-no.numeric" =>
                    "Mobile number should be numeric.",
                "applicant-mobile-no.digits" =>
                    "Mobile number should be at least 10 digits.",
                "applicant-email-id.required" =>
                    "Please enter student email id.",
                "applicant-email-id.email" => "Invalid email id.",
                "applicant-aadhaar-no.required" =>
                    "Please enter student aadhaar number.",
                "applicant-aadhaar-no.numeric" =>
                    "Aadhaar number should be numeric.",
                "applicant-aadhaar-no.digits" =>
                    "Aadhaar number should 12 digits long.",
                "applicant-caste.required" => "Please select student caste.",
                "applicant-gender.required" => "Please select student gender.",
                "applicant-religion.required" =>
                    "Please select student religion.",
                "applicant-physicallychallenged.required" =>
                    "Please select student physically challenged status.",
                "applicant-blood-grp.required" =>
                    "Please select student blood group.",
                "applicant-course-department.required" =>
                    "Please select student course department.",
                "applicant-course.required" => "Please select student course.",
                "applicant-months.required" => "Please select student months.",
                "applicant-year.required" => "Please select student year.",
                "applicant-session.required" =>
                    "Please select student session.",
                "applicant-nationality.required" =>
                    "Please select student nationality.",
                "applicant-district.required" =>
                    "Please enter student district.",
                "applicant-village.required" => "Please enter student village.",
                "applicant-post.required" => "Please enter student post.",
                "applicant-state.required" => "Please enter student state.",
                "applicant-city.required" => "Please enter student city.",
                "applicant-zip.required" => "Please enter student zip.",
                "applicant-zip.digits" => "Pin code must be 6 digits long.",
                "applicant-dob.required" => "Please enter DOB.",
                "applicant-profile-img.required" =>
                    "Please upload student profile image.",
                "applicant-profile-img.mimes" =>
                    "Only png, jpg, jpeg file is allowed.",
                "applicant-profile-img.max" =>
                    "File size should not be greater than 300KB.",
                "applicant-aadhaar-img.required" =>
                    "Please upload student aadhaar.",
                "applicant-aadhaar-img.mimes" => "Only pdf file is allowed.",
                "applicant-signature.required" =>
                    "Please upload student signature.",
                "applicant-signature.mimes" =>
                    "Only jpg, png, jpeg files are allowed for signature.",
                "applicant-signature.max" =>
                    "Signature size should not be greater than 300KB.",
                "applicant-centre.required" => "Please select student centre.",
            ],
        );

        $duplicate = $this->findDuplicateAadhaarAdmission(
            $getData["applicant-aadhaar-no"],
            $getData["applicant-course"],
            $getData["applicant-session"],
            $getData["applicant-months"]
        );
        if ($duplicate) {
            return response()->json([
                "status" => 422,
                "message" => "A student with this Aadhaar number has already taken admission in this course.",
                "errors" => ["applicant-aadhaar-no" => ["A student with this Aadhaar number has already taken admission in this course."]],
            ], 422);
        }

        $matchData = [
            "application_no" => $this->uniqueApplicationNo(),
            "applicant_enrollment_no" => "G" . rand(100000000, 999999999),
            "applicant_first_name" => $getData["applicant-first-name"],
            "applicant_last_name" => $getData["applicant-last-name"],
            "applicant_father_name" => $getData["applicant-father-name"],
            "applicant_mother_name" => $getData["applicant-mother-name"],
            "applicant_mobile_no" => $getData["applicant-mobile-no"],
            "applicant_email_id" => $getData["applicant-email-id"],
            "applicant_aadhaar_no" => $getData["applicant-aadhaar-no"],
            "applicant_caste" => $getData["applicant-caste"],
            "applicant_gender" => $getData["applicant-gender"],
            "applicant_religion" => $getData["applicant-religion"],
            "applicant_physicallychallenged" =>
                $getData["applicant-physicallychallenged"],
            "applicant_blood_grp" => $getData["applicant-blood-grp"],
            "applicant_course_department" =>
                $getData["applicant-course-department"],
            "applicant_course" => $getData["applicant-course"],
            "applicant_course_month" => $getData["applicant-months"],
            "applicant_course_session" => $getData["applicant-session"],
            'applicant_course_year' => $getData['applicant-year'] ?? null,
            "applicant_post" => $getData["applicant-post"],
            "applicant_state" => $getData["applicant-state"],
            "applicant_nationality" => $getData["applicant-nationality"],
            "applicant_district" => $getData["applicant-district"],
            "applicant_village" => $getData["applicant-village"],
            "applicant_city" => $getData["applicant-city"],
            "applicant_zip" => $getData["applicant-zip"],
            "applicant_dob" => $getData["applicant-dob"],
            "institute_name" => $getData["applicant-centre"],
        ];

        if ($request->hasFile("applicant-profile-img")) {
            $matchData["applicant_profile"] = $request
                ->file("applicant-profile-img")
                ->store("studentdetails", "public");
        }

        if ($request->hasFile("applicant-aadhaar-img")) {
            $matchData["applicant_aadhaar"] = $request
                ->file("applicant-aadhaar-img")
                ->store("studentdetails", "public");
        }

        if ($request->hasFile("applicant-category-document")) {
            $matchData["category_document"] = $request
                ->file("applicant-category-document")
                ->store("studentdetails", "public");
        }

        if ($request->hasFile("applicant-disability-document")) {
            $matchData["disability_document"] = $request
                ->file("applicant-disability-document")
                ->store("studentdetails", "public");
        }

        if ($request->hasFile("applicant-signature")) {
            $matchData["applicant_signature"] = $request
                ->file("applicant-signature")
                ->store("studentdetails", "public");
        }

        // Save to InstituteStudentPersonalDetails (same as institute panel new student)
        // No enrollment generated yet, no wallet check - wallet is checked after academic
        // details. This is step 1 of 2, so the record is kept as a DRAFT: it only
        // becomes a submitted (pending) application once the academic step is
        // saved, and an incomplete form never shows in the pending tabs nor adds
        // to the institute's amount due. A full batch / missing seat only warns
        // here; the seat itself is checked when the admin approves the student.
        $matchData['applicant_enrollment_no'] = null;
        $matchData['status'] = 'draft';

        // Re-sending step 1 (e.g. after a page refresh) updates the same
        // unfinished draft instead of creating a second application.
        $draft = InstituteStudentPersonalDetails::where('applicant_aadhaar_no', $getData['applicant-aadhaar-no'])
            ->where('applicant_course', $getData['applicant-course'])
            ->where('applicant_course_session', $getData['applicant-session'])
            ->where('applicant_course_month', $getData['applicant-months'])
            ->where('status', 'draft')
            ->first();

        if ($draft) {
            unset($matchData['application_no']);
            $draft->update($matchData);
            $student = $draft;
        } else {
            $student = InstituteStudentPersonalDetails::create($matchData);
        }

        $seatWarning = ! $seatState['configured']
            ? 'No seat is created for this course batch. Create the seat in Academics → Occupied, then approve this application from the pending tab.'
            : (! empty($seatState['full'])
                ? 'All ' . $seatState['total'] . ' seat(s) of this course batch are already occupied. Increase the seat limit, then approve this application from the pending tab.'
                : null);

        return response()->json([
            'status' => 'success',
            'message' => $seatWarning
                ? 'Personal details saved. Complete the academic details to submit the application. ' . $seatWarning
                : 'Personal details saved. Complete the academic details to submit the application.',
            'seat_warning' => $seatWarning,
            'application_no' => $student->application_no,
        ]);
    }

    public function AddStudentAcademicBasicDetails(Request $request)
    {
        // Determine if 12th class is required based on course eligibility level
        // Level 1 = 10th only, Level 2+ = requires 12th
        $requireTwelfth = true; // default: require 12th
        $enrollmentNo = $request->input('student_enrollment_no_one');
        if ($enrollmentNo) {
            $student = InstituteStudentPersonalDetails::where('applicant_enrollment_no', $enrollmentNo)
                ->orWhere('application_no', $enrollmentNo)
                ->first();
            if ($student) {
                // Direct query: get eligibility from course name
                $courseEligibility = \App\Models\CreateCourse::where('academic_course_name', $student->applicant_course)->value('choose_eligibility');
                if ($courseEligibility) {
                    $eligibilityLevel = (int) (\App\Models\Eligibility::where('name', $courseEligibility)->value('qualification_level') ?? 0);
                    if ($eligibilityLevel <= 1) {
                        $requireTwelfth = false;
                    }
                }
            }
        }

        // 12th fields are always nullable — frontend validation handles required logic
        $twelfthRule = "nullable|min:2";
        $twelfthMarksRule = "nullable|numeric";
        $twelfthDocRule = "nullable|mimes:png,jpg,jpeg,pdf|max:300";

        $getData = $request->validate(
            [
                "applicant-class-tenschoolorinstitution" => "required|min:2",
                "applicant-class-tenboardorcouncil" => "required|min:2",
                "applicant-class-tenfullmarks" => "required|numeric",
                "applicant-class-tenmarksobtained" => "required|numeric",
                "applicant-class-tensupporteddocument" =>
                    "required|mimes:png,jpg,jpeg,pdf|max:300",
                "applicant-class-twschoolinstitution" => $twelfthRule,
                "applicant-class-twboardorcouncil" => $twelfthRule,
                "applicant-class-twfullmarks" => $twelfthMarksRule,
                "applicant-class-twmarksobtained" => $twelfthMarksRule,
                "applicant-class-twsupporteddocument" => $twelfthDocRule,
                "student_enrollment_no_one" => "required",
            ],
            [
                "applicant-class-tenschoolorinstitution.required" =>
                    "Please enter student 10th institution name.",
                "applicant-class-tenschoolorinstitution.min" =>
                    "Student institution name should be at least 2 characters.",
                "applicant-class-tenboardorcouncil.required" =>
                    "Please enter student 10th board or council name.",
                "applicant-class-tenboardorcouncil.min" =>
                    "Student 10th board or council name should be at least 2 characters.",
                "applicant-class-tenfullmarks.required" =>
                    "Please enter students 10th full marks.",
                "applicant-class-tenfullmarks.numeric" =>
                    "Student 10th full marks should be numeric.",
                "applicant-class-tenmarksobtained.required" =>
                    "Please enter students 10th marks obtained.",
                "applicant-class-tenmarksobtained.numeric" =>
                    "Student 10th marks obtained should be numeric.",
                "applicant-class-tensupporteddocument.required" =>
                    "Please attached student 10th supported document.",
                "applicant-class-tensupporteddocument.mimes" =>
                    "Attached document should be in png, jpg, jpeg, pdf format.",
                "applicant-class-tensupporteddocument.max" =>
                    "Attached document size should not be more than 300 KB.",
                "applicant-class-twschoolinstitution.required" =>
                    "Please enter student 12th institution name.",
                "applicant-class-twschoolinstitution.min" =>
                    "Student institution name should be at least 2 characters.",
                "applicant-class-twboardorcouncil.required" =>
                    "Please enter student 12th board or council name.",
                "applicant-class-twboardorcouncil.min" =>
                    "Student 12th board or council name should be at least 2 characters.",
                "applicant-class-twfullmarks.required" =>
                    "Please enter students 12th full marks.",
                "applicant-class-twfullmarks.numeric" =>
                    "Student 12th full marks should be numeric.",
                "applicant-class-twmarksobtained.required" =>
                    "Please enter student 12th marks obtained.",
                "applicant-class-twmarksobtained.numeric" =>
                    "Student 12th marks obtained should be numeric.",
                "applicant-class-twsupporteddocument.required" =>
                    "Please attach student 12th supported document.",
                "applicant-class-twsupporteddocument.mimes" =>
                    "Attached document should be in png, jpg, jpeg, pdf format.",
                "student_enrollment_no_one.required" =>
                    "Please fillup the personal details first.",
            ],
        );

        $matchData = [
            "class_ten_school_institution" =>
                $getData["applicant-class-tenschoolorinstitution"],
            "class_ten_board_council" =>
                $getData["applicant-class-tenboardorcouncil"],
            "class_ten_full_marks" => $getData["applicant-class-tenfullmarks"],
            "class_ten_marks_obtained" =>
                $getData["applicant-class-tenmarksobtained"],
            "class_tw_school_institution" =>
                $getData["applicant-class-twschoolinstitution"],
            "class_tw_board_council" =>
                $getData["applicant-class-twboardorcouncil"],
            "class_tw_full_marks" => $getData["applicant-class-twfullmarks"],
            "class_tw_marks_obtained" =>
                $getData["applicant-class-twmarksobtained"],
            "student_enrollment_no_one" =>
                $getData["student_enrollment_no_one"],
            // The "Last Qualification" picked in the admission form rides along
            // with the academic details — the edit modal and the student profile
            // read it back from here (it used to be posted and thrown away).
            "last_qualification" =>
                (($qualification = trim((string) $request->input("admin-last-qualification", ""))) !== "")
                    ? $qualification
                    : null,
        ];

        if ($request->hasFile("applicant-class-tensupporteddocument")) {
            $matchData["class_ten_supported_document"] = $request
                ->file("applicant-class-tensupporteddocument")
                ->store("studentdetails", "public");
        }

        if ($request->hasFile("applicant-class-twsupporteddocument")) {
            $matchData["class_tw_supported_document"] = $request
                ->file("applicant-class-twsupporteddocument")
                ->store("studentdetails", "public");
        }

        studentacademicdetails::create($matchData);

        // If professional/PG or master fields are present in the request, also save PG details
        // Note: PG fields are not in the validation rules, so use $request->input() instead of $getData[]
        if ($request->filled("applicant-class-professionalinstitution") || $request->filled("applicant-class-masterinstitution")) {
            $pgMatchData = [
                "professionalinstitution" => $request->input("applicant-class-professionalinstitution"),
                "professionalboard" => $request->input("applicant-class-professionalboard"),
                "professionalfullmarks" => $request->input("applicant-class-professionalfullmarks"),
                "professionalmarksobtained" => $request->input("applicant-class-professionalmarksobtained"),
                "student_enrollment_no_two" => $getData["student_enrollment_no_one"],
                // Master block (Level 5 - Graduation + Master)
                "masterinstitution" => $request->input("applicant-class-masterinstitution"),
                "masterboard" => $request->input("applicant-class-masterboard"),
                "masterfullmarks" => $request->input("applicant-class-masterfullmarks"),
                "mastermarksobtained" => $request->input("applicant-class-mastermarksobtained"),
            ];

            if ($request->hasFile("applicant-class-professionalsupporteddocument")) {
                $pgMatchData["professionalsupporteddocument"] = $request
                    ->file("applicant-class-professionalsupporteddocument")
                    ->store("studentdetails", "public");
            }

            if ($request->hasFile("applicant-class-mastersupporteddocument")) {
                $pgMatchData["mastersupporteddocument"] = $request
                    ->file("applicant-class-mastersupporteddocument")
                    ->store("studentdetails", "public");
            }

            \App\Models\StudentAcademicPgDetails::create($pgMatchData);
        }

        // After academic details saved the student simply stays PENDING — same as
        // the online admission flow. Wallet is checked/cut only when admin approves
        // from the pending tab, never automatically here.
        $linkKey = $getData["student_enrollment_no_one"];
        $student = \App\Models\InstituteStudentPersonalDetails::where('application_no', $linkKey)
            ->orWhere('applicant_enrollment_no', $linkKey)
            ->first();

        if ($student) {
            $student->update(['status' => 'pending']);
        }

        $applicationNo = $student ? $student->application_no : $linkKey;

        return response()->json([
            'status' => 'success',
            'message' => 'Academic details saved successfully! Application submitted for admin approval.',
            'application_no' => $applicationNo,
            'enrollment_no' => null,
            'approved' => false,
            'wallet_warning' => null,
        ]);
    }

    public function AddStudentAcademicPgDetails(Request $request)
    {
        $getData = $request->validate(
            [
                "applicant-class-professionalinstitution" => "required|min:2",
                "applicant-class-professionalboard" => "required|min:2",
                "applicant-class-professionalfullmarks" => "required|numeric",
                "applicant-class-professionalmarksobtained" =>
                    "required|numeric",
                "applicant-class-professionalsupporteddocument" =>
                    "required|mimes:png,jpg,jpeg,pdf|max:300",
                "student_enrollment_no_two" => "required",
            ],
            [
                "applicant-class-professionalinstitution.required" =>
                    "Please enter student 10th institution name.",
                "applicant-class-professionalinstitution.min" =>
                    "Student institution name should be at least 2 characters.",
                "applicant-class-professionalboard.required" =>
                    "Please enter student 10th board or council name.",
                "applicant-class-professionalboard.min" =>
                    "Student 10th board or council name should be at least 2 characters.",
                "applicant-class-professionalfullmarks.required" =>
                    "Please enter students 10th full marks.",
                "applicant-class-professionalfullmarks.numeric" =>
                    "Student 10th full marks should be numeric.",
                "applicant-class-professionalmarksobtained.required" =>
                    "Please enter students 10th marks obtained.",
                "applicant-class-professionalmarksobtained.numeric" =>
                    "Student 10th marks obtained should be numeric.",
                "applicant-class-professionalsupporteddocument.required" =>
                    "Please attached student 10th supported document.",
                "applicant-class-professionalsupporteddocument.mimes" =>
                    "Attached document should be in png, jpg, jpeg, pdf format.",
                "applicant-class-professionalsupporteddocument.max" =>
                    "Attached document size should not be more than 300 KB.",
                "student_enrollment_no_two.required" =>
                    "Please fillup the personal details first..",
            ],
        );

        $matchData = [
            "professionalinstitution" =>
                $getData["applicant-class-professionalinstitution"],
            "professionalboard" =>
                $getData["applicant-class-professionalboard"],
            "professionalfullmarks" =>
                $getData["applicant-class-professionalfullmarks"],
            "professionalmarksobtained" =>
                $getData["applicant-class-professionalmarksobtained"],
            "student_enrollment_no_two" =>
                $getData["student_enrollment_no_two"],
        ];

        if (
            $request->hasFile("applicant-class-professionalsupporteddocument")
        ) {
            $matchData["professionalsupporteddocument"] = $request
                ->file("applicant-class-professionalsupporteddocument")
                ->store("studentdetails", "public");
        }

        StudentAcademicPgDetails::create($matchData);
        return response()->json([
            "status" => "success",
            "message" => "Student Pg academic details added successfully!",
        ]);
    }

    public function AddapplicantonlinePaymentDetails(Request $request)
    {
        $getData = $request->validate(
            [
                "applicant-transaction-id" => "required|min:2",
                "applicant-transaction-supported-document" =>
                    "required|mimes:png,jpg,jpeg,pdf|max:300",
                "student_enrollment_no_three" => "required",
            ],
            [
                "applicant-transaction-id.required" =>
                    "Please enter transaction id.",
                "applicant-transaction-id.min" =>
                    "Transaction id should be at least 2 characters.",
                "applicant-transaction-supported-document.required" =>
                    "Please attached supported document.",
                "applicant-transaction-supported-document.mimes" =>
                    "Attached document should be in png, jpg, jpeg, pdf format.",
                "applicant-transaction-supported-document.max" =>
                    "Attached document size should not be more than 300 KB.",
                "student_enrollment_no_three.required" =>
                    "Please fillup the personal details first..",
            ],
        );

        $matchData = [
            "online_tr_id" => $getData["applicant-transaction-id"],
            "student_enrollment_no_three" =>
                $getData["student_enrollment_no_three"],
        ];

        if ($request->hasFile("applicant-transaction-supported-document")) {
            $matchData["online_tr_supported_document"] = $request
                ->file("applicant-transaction-supported-document")
                ->store("studentpaymentdetails", "public");
        }

        StudentOnlinePayment::create($matchData);
        return response()->json([
            "status" => "success",
            "message" => "Student online payment details added successfully!",
        ]);
    }

    public function AddapplicantofflinePaymentDetails(Request $request)
    {
        $getData = $request->validate(
            [
                "applicant-transaction-supported-document-offline" =>
                    "required|mimes:png,jpg,jpeg,pdf|max:300",
                "student_enrollment_no_four" => "required",
            ],
            [
                "applicant-transaction-supported-document-offline.required" =>
                    "Please attached supported document.",
                "applicant-transaction-supported-document-offline.mimes" =>
                    "Attached document should be in png, jpg, jpeg, pdf format.",
                "applicant-transaction-supported-document-offline.max" =>
                    "Attached document size should not be more than 300 KB.",
                "student_enrollment_no_four.required" =>
                    "Please fillup the personal details first..",
            ],
        );

        $matchData = [
            "student_enrollment_no_four" =>
                $getData["student_enrollment_no_four"],
        ];

        if (
            $request->hasFile(
                "applicant-transaction-supported-document-offline",
            )
        ) {
            $matchData["supported_document"] = $request
                ->file("applicant-transaction-supported-document-offline")
                ->store("studentpaymentdetails", "public");
        }

        StudentOfflinePayment::create($matchData);
        return response()->json([
            "status" => "success",
            "message" => "Student offline payment details added successfully!",
        ]);
    }

    public function destroy(Request $request)
    {
        // Log audit trail before logout
        if (config('security.audit_log.enabled')) {
            $admin = Auth::guard('admin')->user();
            $loginTime = session('login_time');
            \App\Models\AuditLog::create([
                'user_type'  => 'admin',
                'user_id'    => $admin ? $admin->id : null,
                'email'      => $admin ? $admin->adminemail : null,
                'action'     => 'admin.logout',
                'ip_address' => $request->ip(),
                'user_agent' => $request->userAgent(),
                'meta'       => [
                    'session_duration_seconds' => $loginTime ? now()->diffInSeconds($loginTime) : null,
                ],
                'created_at' => now(),
            ]);
        }

        Auth::guard("admin")->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()
            ->route("Adminlogin")
            ->withHeaders([
                "Cache-Control" =>
                    "no-store, no-cache, must-revalidate, max-age=0",
                "Cache-Control" => "post-check=0, pre-check=0",
                "Pragma" => "no-cache",
            ])
            ->with("adminLogout", "Admin logout successfully!");
    }

    public function ApproveonlineAdmission(Request $request)
    {
        $request->validate(
            [
                "id" => "required|integer",
            ],
            [
                "id.required" => "Please select student id.",
                "id.integer" => "Student id should be integer.",
            ],
        );

        $status = OnlineApplication::where(
            "online_applicant_applicstion_no",
            $request["id"],
        )->first();
        if (!$status) {
            $status = StudentPersonalDetails::where(
                "application_no",
                $request["id"],
            )->first();
        }

        if (!$status) {
            return response()->json([
                "status" => 404,
                "message" => "Application not found.",
            ], 404);
        }

        // Cross-section duplicate check at approval time: same Aadhaar + course +
        // session + batch must not already exist in any student table.
        $aadhaar = $status->online_applicant_aadhaar ?? $status->applicant_aadhaar_no ?? '';
        $course = $status->online_applicant_chcourse ?? $status->applicant_course ?? '';
        $session = $status->online_applicant_csession ?? $status->applicant_course_session ?? '';
        $batch = $status->online_applicant_chmonths ?? $status->applicant_course_month ?? '';
        if ($aadhaar && $course && $session && $batch) {
            $duplicate = $this->findDuplicateAadhaarAdmission($aadhaar, $course, $session, $batch, $status->id, $status->getTable());
            if ($duplicate) {
                return response()->json([
                    "status" => 422,
                    "message" => "Cannot approve: a student with this Aadhaar number already has an admission in this course, session and batch.",
                ], 422);
            }
        }

        $instituteName = $status->applicant_institute ?? $status->institute_name ?? null;
        $courseName = $status->online_applicant_chcourse ?? $status->applicant_course ?? null;

        // Departments not ticked/visible to institutes have no institute assigned,
        // so the enrollment number must stay blank when the admin approves.
        // Departments set as "No Syllabus" (has_syllabus = 0) also get a blank
        // enrollment — they have no exam/marksheet flow, so no enrollment is needed.
        $departmentName = $status->online_applicant_cd ?? $status->applicant_course_department ?? null;
        $departmentVisible = true;
        $departmentHasSyllabus = true;
        if ($departmentName) {
            $dept = \App\Models\CreateDepartment::where('academic_department_name', $departmentName)->first();
            $departmentVisible = $dept ? (bool) $dept->is_visible : true;
            $departmentHasSyllabus = $dept ? (bool) $dept->has_syllabus : true;
        }

        $institute = $instituteName ? AddInstitute::where('institute_name', $instituteName)->first() : null;

        try {
                // Only auto-generate an enrollment number when the department is
                // assigned (visible) to an institute AND has syllabus; otherwise
                // keep it blank.
                if ($departmentVisible && $departmentHasSyllabus && !$status->applicant_enrollment_no && !$status->online_applicant_enrollment_no) {
                    $status->online_applicant_enrollment_no = "G" . rand(100000000, 999999999);
                }
            DB::transaction(function () use ($status, $institute, $request, $instituteName, $departmentVisible, $departmentHasSyllabus) {
                $status->status = "approved";
                $status->updated_at = now();
                $status->save();

                // Case 1: Student has institute + visible dept + syllabus →
                // Also create InstituteStudentPersonalDetails so they appear
                // in the institute panel and can receive marks entry from institute.
                if ($institute && $departmentVisible && $departmentHasSyllabus && $status->online_applicant_enrollment_no) {
                    $existingInst = InstituteStudentPersonalDetails::where('applicant_enrollment_no', $status->online_applicant_enrollment_no)->first();
                    if (!$existingInst) {
                        $instNameParts = explode(' ', $status->online_applicant_name, 2);
                        $firstName = $instNameParts[0] ?? '';
                        $lastName = $instNameParts[1] ?? '';
                        InstituteStudentPersonalDetails::create([
                            'application_no' => $status->online_applicant_applicstion_no,
                            'applicant_enrollment_no' => $status->online_applicant_enrollment_no,
                            'applicant_first_name' => $firstName,
                            'applicant_last_name' => $lastName,
                            'applicant_father_name' => $status->online_applicant_father_name ?? '',
                            'applicant_mother_name' => $status->online_applicant_mother_name ?? '',
                            'applicant_mobile_no' => $status->online_applicant_mobile_no ?? '',
                            'applicant_email_id' => $status->online_applicant_email_id ?? '',
                            'applicant_aadhaar_no' => $status->online_applicant_aadhaar ?? '',
                            'applicant_caste' => $status->online_applicant_caste ?? '',
                            'applicant_gender' => $status->online_applicant_gender ?? '',
                            'applicant_religion' => $status->online_applicant_religion ?? '',
                            'applicant_physicallychallenged' => $status->online_applicant_physical_status ?? '',
                            'applicant_blood_grp' => $status->online_applicant_bg ?? '',
                            'applicant_course_department' => $status->online_applicant_cd ?? '',
                            'applicant_course' => $status->online_applicant_chcourse ?? '',
                            'applicant_course_month' => $status->online_applicant_chmonths ?? '',
                            'applicant_course_session' => $status->online_applicant_csession ?? '',
                            'applicant_course_year' => $status->online_applicant_cyear ?? '',
                            'applicant_nationality' => $status->online_applicant_nationality ?? '',
                            'applicant_district' => $status->online_applicant_district ?? '',
                            'applicant_village' => $status->online_applicant_village ?? '',
                            'applicant_post' => $status->online_applicant_post ?? '',
                            'applicant_state' => $status->online_applicant_state ?? '',
                            'applicant_city' => $status->online_applicant_city ?? '',
                            'applicant_zip' => $status->online_applicant_zip ?? '',
                            'applicant_dob' => $status->online_applicant_dob ?? '',
                            'institute_name' => $instituteName,
                            'applicant_profile' => $status->online_applicant_profile ?? null,
                            'applicant_aadhaar' => $status->online_applicant_aadhaar_document ?? null,
                            'applicant_signature' => $status->online_applicant_signature ?? null,
                            'status' => 'approved',
                        ]);
                    }
                }
            });
        } catch (\Exception $e) {
            return response()->json([
                "status" => 500,
                "message" => "Something went wrong: " . $e->getMessage(),
            ], 500);
        }

        // Freeze the current sign/stamp for the student's ID card at approval time
        // (only when an enrollment number exists — card flow requires one).
        $enrollmentNo = $status->online_applicant_enrollment_no ?? $status->applicant_enrollment_no ?? '';
        if ($enrollmentNo) {
            try {
                $docService = app(\App\Services\StudentDocumentService::class);
                $docService->freezeSigns($docService->issueIdCard($enrollmentNo, 'institute'));
            } catch (\Throwable $e) {
                \Log::warning('ID card sign freeze failed: ' . $e->getMessage());
            }
        }

        \App\Support\FormNotifier::statusChanged('online admission', true,
            $status->online_applicant_email_id ?? $status->applicant_email_id ?? null,
            $status->online_applicant_name ?? trim(($status->applicant_first_name ?? '') . ' ' . ($status->applicant_last_name ?? '')),
            $status->online_applicant_applicstion_no ?? $status->application_no ?? null,
            [
                'Enrollment no.' => $enrollmentNo,
                'Course' => $courseName,
                'Institute' => $instituteName,
            ],
            null,
            $enrollmentNo ? 'You can now log in to the student portal with your enrollment number.' : null);

        return response()->json([
            "status" => 200,
            "message" => "Student online admission approved successfully!",
        ]);
    }

    public function RejectonlineAdmission(Request $request)
    {
        $validated = $request->validate(
            [
                "id" => "required|integer",
                "val" => "required|string",
            ],
            [
                "id.required" => "Please select student id.",
                "id.integer" => "Student id should be integer.",
                "val.required" =>
                    "Please select reason for rejecting student online admission.",
                "val.string" =>
                    "Reason for rejecting student online admission should be string.",
            ],
        );

        $application = OnlineApplication::where(
            "online_applicant_applicstion_no",
            $validated["id"],
        )->first();
        if (!$application) {
            $application = StudentPersonalDetails::where(
                "application_no",
                $validated["id"],
            )->first();
        }

        if (!$application) {
            return response()->json([
                "status" => 404,
                "message" => "Student application not found.",
            ], 404);
        }

        $application->status = "reject";
        $application->rejected_reason = $validated["val"];
        $application->save();

        \App\Support\FormNotifier::statusChanged('online admission', false,
            $application->online_applicant_email_id ?? $application->applicant_email_id ?? null,
            $application->online_applicant_name ?? trim(($application->applicant_first_name ?? '') . ' ' . ($application->applicant_last_name ?? '')),
            $application->online_applicant_applicstion_no ?? $application->application_no ?? null,
            [], $validated["val"]);

        return response()->json([
            "status" => 200,
            "message" => "Student online admission rejected successfully!",
        ]);
    }

    public function DeleteonlineAdmission(Request $request)
    {
        $request->validate(
            [
                "id" => "required|integer",
            ],
            [
                "id.required" => "Please select student id.",
                "id.integer" => "Student id should be integer.",
            ],
        );

        $status = OnlineApplication::where(
            "online_applicant_applicstion_no",
            $request["id"],
        )->first();
        if (!$status) {
            $status = StudentPersonalDetails::where(
                "application_no",
                $request["id"],
            )->first();
        }

        if (!$status) {
            return response()->json([
                "status" => 404,
                "message" => "Student application not found.",
            ], 404);
        }

        $status->delete();

        return response()->json([
            "status" => 200,
            "message" => "Student online admission deleted successfully!",
        ]);
    }

    public function FetchOnlineStudentAdmissions(Request $request)
    {
        $query = OnlineApplication::select(
            'online_applicant_applicstion_no as application_no',
            'online_applicant_enrollment_no as enrollment_no',
            'online_applicant_name as name',
            'online_applicant_father_name as father_name',
            'online_applicant_mother_name as mother_name',
            'online_applicant_mobile_no as mobile_no',
            'online_applicant_email_id as email_id',
            'online_applicant_aadhaar as aadhaar',
            'online_applicant_caste as caste',
            'online_applicant_gender as gender',
            'online_applicant_religion as religion',
            'online_applicant_physical_status as physical_status',
            'online_applicant_bg as bg',
            'online_applicant_cd as department',
            'online_applicant_chcourse as course',
            'online_applicant_csession as session',
            'online_applicant_chmonths as batch',
            'online_applicant_cyear as year',
            'online_applicant_dob as dob',
            'online_applicant_nationality as nationality',
            'online_applicant_district as district',
            'online_applicant_city as city',
            'online_applicant_state as state',
            'online_applicant_zip as zip',
            'online_applicant_village as village',
            'online_applicant_post as post',
            'online_applicant_profile as profile',
            'online_applicant_aadhaar_document as aadhaar_doc',
            'online_applicant_signature as signature',
            'applicant_institute as institute_name',
            'status', 'rejected_reason',
            'payment_status', 'payment_mode', 'payment_transaction_id', 'payment_document',
            'admission_type', 'semester_applied', 'marital_status', 'whatsapp_no', 'experience',
            'reference_through', 'reference_contact', 'payment_date', 'payment_bank', 'payment_amount',
        );

        if ($request->filled('institute')) {
            $inst = $request->institute;
            if ($inst === '__no_institute__') {
                $query->where(function ($q) {
                    $q->whereNull('applicant_institute')->orWhere('applicant_institute', '');
                });
            } else {
                $query->where('applicant_institute', $inst);
            }
        }
        if ($request->filled('search')) {
            $s = $request->search;
            $query->where(function ($q) use ($s) {
                $q->where('online_applicant_applicstion_no', 'like', "%{$s}%")
                  ->orWhere('online_applicant_name', 'like', "%{$s}%")
                  ->orWhere('online_applicant_enrollment_no', 'like', "%{$s}%");
            });
        }
        if ($request->filled('status')) {
            $status = strtolower($request->status);
            if ($status === 'pending') {
                $query->where(function ($q) {
                    $q->whereNull('status')->orWhere('status', '')
                      ->orWhereRaw('LOWER(status) = ?', ['pending']);
                });
                // Applications that never reached step 2 used to be hidden here,
                // so an applicant who closed the browser mid-way vanished from
                // the office's list while the dashboard tile kept counting them.
                // They are shown now and flagged by academic_submitted below.
            } elseif ($status === 'rejected') {
                $query->whereRaw('LOWER(status) = ?', ['reject']);
            } else {
                $query->whereRaw('LOWER(status) = ?', [$status]);
                // Approved online students WITH institute show in institute admission approved only
                if ($status === 'approved') {
                    $query->where(function ($q) {
                        $q->whereNull('applicant_institute')
                          ->orWhere('applicant_institute', '')
                          ->orWhereNotIn('online_applicant_applicstion_no', function ($sub) {
                              $sub->select('application_no')->from('institutestudentpersonaldetails');
                          });
                    });
                }
            }
        }

        // 1 when the applicant completed the academic-details step, null when the
        // application is still only step 1. The list marks the difference.
        $query->addSelect(['academic_submitted' => \Illuminate\Support\Facades\DB::table('admission_academicdetails')
            ->selectRaw('1')
            ->whereColumn('admission_academicdetails.application_no', 'online_applications.online_applicant_applicstion_no')
            ->limit(1)]);

        $results = $query->orderByDesc('id')->get();
        return response()->json($results);
    }

    public function SaveOnlineEnrollment(Request $request)
    {
        $request->validate([
            'application_no' => 'required|string',
            'enrollment_no' => 'required|string|min:3|max:30',
        ], [
            'application_no.required' => 'Application number is required.',
            'enrollment_no.required' => 'Enrollment number is required.',
            'enrollment_no.min' => 'Enrollment number is too short.',
            'enrollment_no.max' => 'Enrollment number is too long.',
        ]);

        $application = OnlineApplication::where('online_applicant_applicstion_no', $request->application_no)->first();
        if (!$application) {
            return response()->json(['status' => 404, 'message' => 'Application not found.'], 404);
        }

        // Check enrollment uniqueness across all student tables
        $enrollmentNo = trim($request->enrollment_no);
        $existsInOther = StudentPersonalDetails::where('applicant_enrollment_no', $enrollmentNo)
            ->orWhere('online_applicant_enrollment_no', $enrollmentNo)
            ->exists();
        $existsInInstitute = InstituteStudentPersonalDetails::where('applicant_enrollment_no', $enrollmentNo)->exists();
        $existsInOnline = OnlineApplication::where('online_applicant_enrollment_no', $enrollmentNo)
            ->where('online_applicant_applicstion_no', '!=', $request->application_no)
            ->exists();

        if ($existsInOther || $existsInInstitute || $existsInOnline) {
            return response()->json([
                'status' => 422,
                'message' => 'This enrollment number is already assigned to another student.',
            ], 422);
        }

        $application->online_applicant_enrollment_no = $enrollmentNo;
        $application->save();

        return response()->json([
            'status' => 200,
            'message' => 'Enrollment number saved successfully!',
        ]);
    }

    /**
     * Trim course name / short name inputs so trailing or leading
     * whitespace cannot bypass the uniqueness checks.
     */
    private function trimCourseFields(Request $request): void
    {
        foreach ([
            "academic-course-name",
            "academic-course-short-name",
            "course-name",
            "short-name",
        ] as $field) {
            if ($request->has($field) && is_string($request->input($field))) {
                $request->merge([$field => trim($request->input($field))]);
            }
        }
    }

    public function AddCourse(Request $request)
    {
        $this->trimCourseFields($request);

        $request->validate(
            [
                "choose-course" => "required",
                "academic-course-name" => "required|unique:create_courses,academic_course_name",
                "academic-course-short-name" => "required|unique:create_courses,academic_course_short_name",
                "choose-eligibility" => "required",
                "choose-duration" => "required",
                "course-hours" => "nullable|numeric|min:1",
                "course-level" => "nullable|string|max:50",
                "choose-sem-or-year" => "required",
                "choose-sem-or-year-count" => "required",
                "academic-admission-fees" => "required",
                "academic-registration-fees" => "required",
                "academic-semoryearly-fees" => "required",
                "academic-total-fees" => "required",
            ],
            [
                "choose-course.required" => "Please select course.",
                "academic-course-name.required" => "Please enter course name.",
                "academic-course-name.unique" => "This course name already exists. Please use a different course name.",
                "academic-course-short-name.required" =>
                    "Please enter course short name.",
                "academic-course-short-name.unique" =>
                    "This course short name already exists. Please use a different short name.",
                "choose-eligibility.required" => "Please select eligibility.",
                "choose-duration.required" => "Please select duration.",
                "course-hours.numeric" => "Duration hours should be a number.",
                "course-hours.min" => "Duration hours should be at least 1.",
                "choose-sem-or-year.required" => "Please select semester/year.",
                "choose-sem-or-year-count.required" =>
                    "Please select semester/year count.",
                "academic-admission-fees.required" =>
                    "Please enter admission fees.",
                "academic-registration-fees.required" =>
                    "Please enter registration fees.",
                "academic-semoryearly-fees.required" =>
                    "Please enter semester/year fees.",
                "academic-total-fees.required" => "Please enter total fees.",
            ],
        );

        $matchData = [
            "department" => $request["choose-course"],
            "choose_course" => $request["choose-course"],
            "academic_course_name" => $request["academic-course-name"],
            "academic_course_short_name" =>
                $request["academic-course-short-name"],
            "choose_eligibility" => $request["choose-eligibility"],
            "choose_duration" => $request["choose-duration"],
            "course_hours" => $request["course-hours"] ?? null,
            "course_level" => filled($request["course-level"] ?? null) ? trim($request["course-level"]) : null,
            "choose_sem_or_year" => $request["choose-sem-or-year"],
            "choose_sem_or_year_count" => $request["choose-sem-or-year-count"],
            "academic_admission_fees" => $request["academic-admission-fees"],
            "academic_registration_fees" =>
                $request["academic-registration-fees"],
            "academic_semoryearly_fees" =>
                $request["academic-semoryearly-fees"],
            "academic_total_fees" => $request["academic-total-fees"],
            "programme_overview" => $request["programme_overview"],
            "programme_objectives" => $request["programme_objectives"],
            "learning_outcomes" => $request["learning_outcomes"],
            "career_opportunities" => $request["career_opportunities"],
            "employment_sectors" => $request["employment_sectors"],
        ];

        try {
            $result = CreateCourse::create($matchData);
        } catch (\Illuminate\Database\QueryException $e) {
            // ER_DUP_ENTRY — duplicate course name/short name slipped past
            // validation (e.g. concurrent submissions); surface a friendly message.
            if (isset($e->errorInfo[1]) && $e->errorInfo[1] == 1062) {
                return response()->json([
                    "status" => 422,
                    "message" => "This course name or short name already exists. Please use different values.",
                ], 422);
            }

            Log::error("Course creation error: " . $e->getMessage());

            return response()->json([
                "status" => 500,
                "message" => "An unexpected error occurred while adding the course.",
            ], 500);
        }

        if ($result) {
            return response()->json([
                "status" => 200,
                "message" => "Course added successfully",
            ]);
        }
    }

    public function AddDepartment(Request $request)
    {
        $request->validate(
            [
                "academic-department-name" => "required",
                "academic-department-content" => "required",
            ],
            [
                "academic-department-name.required" =>
                    "Please enter department name.",
                "academic-department-content.required" =>
                    "Please enter department content.",
            ],
        );

        $matchData = [
            "academic_department_name" => $request["academic-department-name"],
            "academic_department_content" =>
                $request["academic-department-content"],
            "is_visible" => $request->has('academic-department-visibility') ? 1 : 0,
            "requires_centre" => $request->has('academic-department-requires-centre') ? 1 : 0,
            "has_syllabus" => $request->has('academic-department-has-syllabus') ? 1 : 0,
            "full_payment" => $request->has('academic-department-full-payment') ? 1 : 0,
            "no_marksheet" => $request->has('academic-department-no-marksheet') ? 1 : 0,
        ];

        $result = CreateDepartment::create($matchData);

        if ($result) {
            return response()->json([
                "status" => 200,
                "message" => "Department added successfully",
            ]);
        }
    }

    public function updateDepartment(Request $request)
    {
        $validated = $request->validate(
            [
                "id" => "required|integer",
                "department-name" => "required|string",
                "department-description" => "required|string",
            ],
            [
                "id.required" => "Please enter department id.",
                "department-name.required" => "Please enter department name.",
                "department-description.required" =>
                    "Please enter department description.",
            ],
        );

        $department = CreateDepartment::updateOrCreate(
            ["id" => $validated["id"]],
            [
                "academic_department_name" => $validated["department-name"],
                "academic_department_content" =>
                    $validated["department-description"],
                "is_visible" => $request->has('department-is-visible') ? 1 : 0,
                "requires_centre" => $request->has('department-requires-centre') ? 1 : 0,
                "has_syllabus" => $request->has('department-has-syllabus') ? 1 : 0,
                "full_payment" => $request->has('department-full-payment') ? 1 : 0,
                "no_marksheet" => $request->has('department-no-marksheet') ? 1 : 0,
            ],
        );
        if ($department) {
            return response()->json([
                "status" => 200,
                "message" => "Department saved successfully.",
            ]);
        } else {
            return response()->json([
                "status" => 500,
                "message" => "Somthing went wrong.",
            ]);
        }
    }

    public function DeleteDepartment(Request $request)
    {
        $request->validate(
            [
                "id" => "required|integer",
            ],
            [
                "id.required" => "Please enter department id.",
            ],
        );

        $department = CreateDepartment::where("id", $request["id"])->delete();
        if ($department) {
            return response()->json([
                "status" => 200,
                "message" => "Department deleted successfully.",
            ]);
        } else {
            return response()->json([
                "status" => 500,
                "message" => "Somthing went wrong.",
            ]);
        }
    }

    public function FetchDepartments()
    {
        $departments = CreateDepartment::all();
        $html = view('components.department-table', compact('departments'))->render();
        return response()->json([
            'status' => 200,
            'html' => $html,
        ]);
    }

    /**
     * SQL fragment mapping a duration string ("3 Months", "1 Year", "1 Year 6 Months")
     * to an ascending month-count sort key so courses list 1 Month → 3 Months →
     * 6 Months → 1 Year → 2 Years … Unrecognised values go to the end.
     * MariaDB-compatible (CAST/SUBSTRING_INDEX, no REGEXP_SUBSTR).
     */
    private function durationSortSql(string $column): string
    {
        return "CASE " .
            "WHEN {$column} LIKE '%year%' AND {$column} LIKE '%month%' " .
            "  THEN CAST({$column} AS UNSIGNED) * 12 + CAST(SUBSTRING_INDEX(SUBSTRING_INDEX({$column}, ' ', -2), ' ', 1) AS UNSIGNED) " .
            "WHEN {$column} LIKE '%year%' " .
            "  THEN CAST({$column} AS UNSIGNED) * 12 " .
            "WHEN {$column} LIKE '%month%' " .
            "  THEN CAST({$column} AS UNSIGNED) " .
            "ELSE 999999 END ASC";
    }

    public function CourseFetch(Request $request)
    {
        $request->validate([
            "department" => "required",
        ]);

        // Regular courses from create_courses
        $regularCourses = CreateCourse::where(
            "department",
            $request->department,
        )
        ->orderByRaw($this->durationSortSql('choose_duration'))
        ->orderBy('academic_course_name')
        ->get()
        ->toArray();

        // University courses assigned to this department
        $uniCourses = \App\Models\ClgUniversityCourse::where('department', $request->department)
            ->where('deleted', 0)
            ->orderBy('course')
            ->get()
            ->map(function ($uc) {
                return [
                    'academic_course_name' => trim($uc->course),
                    'choose_eligibility'   => $uc->eligibility,
                    'choose_duration'      => $uc->duration,
                    'academic_total_fees'  => $uc->student_fees,
                    'academic_admission_fees' => $uc->admission_fees,
                    'academic_registration_fees' => 0,
                    'academic_semoryearly_fees' => $uc->center_new_student_fees,
                    'is_university_course' => true,
                ];
            })
            ->toArray();

        $result = array_merge($regularCourses, $uniCourses);

        if (count($result) > 0) {
            return response()->json([
                "status" => 200,
                "course" => $result,
            ]);
        } else {
            return response()->json([
                "status" => 200,
                "course" => [],
                "message" => "No Course Found!",
            ]);
        }
    }

    public function AddEligibility(Request $request)
    {
        $validated = $request->validate([
            'name'     => 'required|string|unique:eligibility,name',
            'qualification_level' => 'required|integer|in:1,2,3,4,5',
        ]);

        \App\Models\Eligibility::create($validated);

        return response()->json([
            'status'  => 200,
            'message' => 'Eligibility added successfully.',
        ]);
    }

    public function FetchEligibility()
    {
        $data = \App\Models\Eligibility::orderBy('name')->get();
        return response()->json([
            'status' => 200,
            'data'   => $data,
        ]);
    }

    public function UpdateEligibility(Request $request)
    {
        $validated = $request->validate([
            'id'       => 'required|integer|exists:eligibility,id',
            'name'     => 'required|string|unique:eligibility,name,' . $request->id,
            'qualification_level' => 'required|integer|in:1,2,3,4,5',
        ]);

        $eligibility = \App\Models\Eligibility::findOrFail($validated['id']);
        $eligibility->update([
            'name'     => $validated['name'],
            'qualification_level' => $validated['qualification_level'],
        ]);

        return response()->json([
            'status'  => 200,
            'message' => 'Eligibility updated successfully.',
        ]);
    }

    public function DeleteEligibility(Request $request)
    {
        $eligibility = \App\Models\Eligibility::findOrFail($request->input('id'));
        $eligibility->delete();
        return response()->json([
            'status'  => 200,
            'message' => 'Eligibility deleted successfully.',
        ]);
    }

    public function DurationFetch(Request $request)
    {
        $request->validate([
            "department" => "required",
        ]);

        $result = CreateCourse::where(
            "academic_course_name",
            $request->department,
        )->get();

        if ($result->isNotEmpty()) {
            return response()->json([
                "status" => 200,
                "course" => $result,
            ]);
        } else {
            return response()->json([
                "status" => 200,
                "course" => [],
                "message" => "No Course Found!",
            ]);
        }
    }

    public function FetchCoursesForSyllabus(Request $request)
    {
        $request->validate([
            "department" => "required|string",
        ]);

        // Get all course names that already have syllabuses for this department
        $coursesWithSyllabus = Syllabus::where('department', $request->department)
            ->select('course')
            ->distinct()
            ->pluck('course')
            ->toArray();

        // Get courses that don't have syllabuses yet
        $availableCourses = CreateCourse::where('department', $request->department)
            ->whereNotIn('academic_course_name', $coursesWithSyllabus)
            ->get();

        $allCoursesCount = CreateCourse::where('department', $request->department)->count();
        $allAdded = !empty($coursesWithSyllabus) && $allCoursesCount > 0 && $availableCourses->isEmpty();

        if ($availableCourses->isNotEmpty()) {
            return response()->json([
                "status" => 200,
                "course" => $availableCourses,
                "all_added" => false,
            ]);
        } else {
            return response()->json([
                "status" => 200,
                "course" => [],
                "all_added" => $allAdded,
                "message" => $allAdded ? "All courses have been added to syllabus." : "No Course Found!",
            ]);
        }
    }

    public function AddSyllabus(Request $request)
    {
        $validated = $request->validate([
            "choose-syllabus-department" => "required|string",
            "choose-syllabus-course" => "required|string",
            "syllbus-choose-year" => "array",
            "syllbus-choose-year.*" => "nullable|string",
            "syllabus-choose-semester" => "array",
            "syllabus-choose-semester.*" => "nullable|string",
            "syllabus-subject-name" => "required|array",
            "syllabus-subject-name.*" => "required|string",
            "syllabus-theory-max-marks" => "required|array",
            "syllabus-theory-max-marks.*" => "required|string",
            "syllabus-theory-max-hours" => "required|array",
            "syllabus-theory-max-hours.*" => "required|string",
            "syllabus-practical-max-marks" => "required|array",
            "syllabus-practical-max-marks.*" => "required|string",
            "syllabus-practical-max-hours" => "required|array",
            "syllabus-practical-max-hours.*" => "required|string",
            "syllabus-topic" => "required|array",
            "syllabus-topic.*" => "nullable|string",
            "syllabus-subject-code" => "nullable|array",
            "syllabus-subject-code.*" => "nullable|string",
        ]);

        $count = count($validated["syllabus-subject-name"]);

        // Departments with has_syllabus = 0 cannot have syllabus added at all
        $syllabusDept = CreateDepartment::where('academic_department_name', $validated["choose-syllabus-department"])->first();
        if ($syllabusDept && !$syllabusDept->has_syllabus) {
            return response()->json([
                "errors" => ["choose-syllabus-department" => ["This department is set as 'No Syllabus' — syllabus cannot be added for it."]],
            ], 422);
        }

        // ── Course hours validation: total theory + practical hours must exactly equal the course duration hours ──
        $course = CreateCourse::where("academic_course_name", $request->input("choose-syllabus-course"))->first();
        $courseHoursRaw = $course?->course_hours;
        $courseHours = ($courseHoursRaw !== null && $courseHoursRaw !== '' && is_numeric($courseHoursRaw))
            ? (int) $courseHoursRaw
            : null;

        if ($courseHours !== null) {
            $theoryHours = $validated["syllabus-theory-max-hours"] ?? [];
            $practicalHours = $validated["syllabus-practical-max-hours"] ?? [];
            $theoryMarks = $validated["syllabus-theory-max-marks"] ?? [];
            $practicalMarks = $validated["syllabus-practical-max-marks"] ?? [];
            $totalHours = 0;
            $hasHours = false;
            for ($i = 0; $i < $count; $i++) {
                $t = trim((string) ($theoryHours[$i] ?? ''));
                $p = trim((string) ($practicalHours[$i] ?? ''));
                $tm = trim((string) ($theoryMarks[$i] ?? ''));
                $pm = trim((string) ($practicalMarks[$i] ?? ''));
                $subjectName = $validated["syllabus-subject-name"][$i] ?? '';

                // Edge case: when the theory/practical field is text like "NA"
                // (or the hours field itself is text like "As per norms"), hours
                // are not needed for that component — skip it instead of failing.
                $theoryExempt = ($tm !== '' && !is_numeric($tm)) || ($t !== '' && !is_numeric($t));
                $practicalExempt = ($pm !== '' && !is_numeric($pm)) || ($p !== '' && !is_numeric($p));

                if (!$theoryExempt) {
                    if ($t === '') {
                        return response()->json([
                            "errors" => ["syllabus-theory-max-hours" => ["Theory hours for subject '{$subjectName}' are required to match the course duration."]],
                        ], 422);
                    }
                    $totalHours += (int) $t;
                    $hasHours = true;
                }
                if (!$practicalExempt) {
                    if ($p === '') {
                        return response()->json([
                            "errors" => ["syllabus-practical-max-hours" => ["Practical hours for subject '{$subjectName}' are required to match the course duration."]],
                        ], 422);
                    }
                    $totalHours += (int) $p;
                    $hasHours = true;
                }
            }
            if ($hasHours && $totalHours !== $courseHours) {
                return response()->json([
                    "errors" => ["syllabus-theory-max-hours" => ["Total theory + practical hours ({$totalHours}) must exactly equal the course duration ({$courseHours} hours)."]],
                ], 422);
            }
        }

        // Save subjects in the order they were entered (first entered = lowest id = shown on top)
        for ($i = 0; $i < $count; $i++) {
            Syllabus::create([
                "department" => $validated["choose-syllabus-department"],
                "course" => $validated["choose-syllabus-course"],
                "year" => $validated["syllbus-choose-year"][$i] ?? null,
                "semester" =>
                    $validated["syllabus-choose-semester"][$i] ?? null,
                "subject_name" => $validated["syllabus-subject-name"][$i],
                "theory_max_marks" =>
                    $validated["syllabus-theory-max-marks"][$i],
                "theory_max_hours" =>
                    $validated["syllabus-theory-max-hours"][$i],
                "practical_max_marks" =>
                    $validated["syllabus-practical-max-marks"][$i],
                "practical_max_hours" =>
                    $validated["syllabus-practical-max-hours"][$i],
                "topic" => $validated["syllabus-topic"][$i],
                "subject_code" => $validated["syllabus-subject-code"][$i] ?? null,
            ]);
        }

        return response()->json([
            "message" => "Syllabus added successfully",
        ]);
    }

    public function FetchSyllabusByDepartment(Request $request)
    {
        $request->validate(['department' => 'required|string']);
        $query = Syllabus::where('department', $request->department);
        if ($request->course) {
            $query->where('course', $request->course);
        }
        // Subjects listed in creation order — first created on top
        $data = $query->orderBy('id')->get();
        if ($data->isEmpty()) {
            return response()->json(['status' => 404, 'message' => 'No syllabus found for this department.']);
        }
        return response()->json(['status' => 200, 'data' => $data]);
    }

    public function GetMaxSubjectCode(Request $request)
    {
        $request->validate(['course' => 'required|string']);
        $shortName = $request->short_name;
        if (!$shortName) {
            return response()->json(['max' => 0]);
        }
        $safeShort = str_replace(['%', '_'], ['\\%', '\\_'], strtoupper($shortName));
        $pattern = $safeShort . '-%';
        $existing = \App\Models\Syllabus::where('course', $request->course)
            ->where('subject_code', 'like', $pattern)
            ->get();

        // Month-duration courses use plain 2-digit codes (GDA-01, GDA-02...).
        // Year-duration courses embed the year: GDA-101 (1st year), GDA-201 (2nd year), ...
        $isMonth = (int) $request->input('is_month', 0) === 1;

        if ($isMonth) {
            $maxNum = 0;
            foreach ($existing as $s) {
                if (preg_match('/-(\d+)$/', $s->subject_code, $m)) {
                    $num = (int)$m[1];
                    if ($num > $maxNum) $maxNum = $num;
                }
            }
            return response()->json(['max' => $maxNum]);
        }

        // Year-based: return the max full code per year prefix (101 → year 1, 201 → year 2...)
        $maxes = [];
        foreach ($existing as $s) {
            if (preg_match('/-(\d+)$/', $s->subject_code, $m)) {
                $num = (int)$m[1];
                if ($num >= 100) { // ignore legacy 2-digit codes
                    $year = intdiv($num, 100);
                    if (!isset($maxes[$year]) || $num > $maxes[$year]) {
                        $maxes[$year] = $num;
                    }
                }
            }
        }
        return response()->json(['maxes' => $maxes]);
    }

    // Check whether the sum of all subject hours of a course matches the course duration hours
    public function CheckSyllabusCourseHours(Request $request)
    {
        $request->validate(['course' => 'required|string']);

        $course = CreateCourse::where('academic_course_name', $request->course)->first();
        $courseHours = ($course && $course->course_hours !== null && $course->course_hours !== '' && is_numeric($course->course_hours))
            ? (int) $course->course_hours
            : null;

        $rows = Syllabus::where('course', $request->course)->get();
        $total = 0;
        $numericCount = 0;
        foreach ($rows as $r) {
            $t = trim((string) $r->theory_max_hours);
            $p = trim((string) $r->practical_max_hours);
            if ($t !== '' && is_numeric($t)) { $total += (int) $t; $numericCount++; }
            if ($p !== '' && is_numeric($p)) { $total += (int) $p; $numericCount++; }
        }

        return response()->json([
            'status'        => 200,
            'course_hours'  => $courseHours,
            'total_hours'   => $total,
            'subject_count' => $rows->count(),
            'numeric_count' => $numericCount,
            'match'         => $courseHours !== null && $total === $courseHours,
            'can_fix'       => $courseHours !== null && $total !== $courseHours && $rows->isNotEmpty(),
        ]);
    }

    // Save the admin-entered theory/practical hours for every subject of a course.
    // The admin decides each subject's hours; we only enforce that the total of all
    // numeric hours exactly equals the course duration (so it can never exceed it).
    // Non-numeric values ("As per norms"/"NA") are treated as exempt from the total.
    public function SaveSyllabusCourseHours(Request $request)
    {
        $request->validate([
            'course'         => 'required|string',
            'hours'          => 'required|array|min:1',
            'hours.*.id'     => 'required|integer|exists:syllabus,id',
            'hours.*.theory' => 'nullable|string',
            'hours.*.practical' => 'nullable|string',
        ]);

        $course = CreateCourse::where('academic_course_name', $request->course)->first();
        $courseHours = ($course && $course->course_hours !== null && $course->course_hours !== '' && is_numeric($course->course_hours))
            ? (int) $course->course_hours
            : null;
        if ($courseHours === null) {
            return response()->json(['status' => 422, 'message' => "Course duration hours are not set for '{$request->course}'."], 422);
        }

        $total = 0;
        foreach ($request->input('hours') as $h) {
            $t = trim((string) ($h['theory'] ?? ''));
            $p = trim((string) ($h['practical'] ?? ''));
            if ($t !== '' && is_numeric($t)) { $total += (int) $t; }
            if ($p !== '' && is_numeric($p)) { $total += (int) $p; }
        }

        if ($total !== $courseHours) {
            return response()->json([
                'status' => 422,
                'message' => "Total subject hours ({$total}) must exactly equal the course duration ({$courseHours} hours).",
            ], 422);
        }

        foreach ($request->input('hours') as $h) {
            Syllabus::where('id', $h['id'])->update([
                'theory_max_hours'   => trim((string) ($h['theory'] ?? '')) !== '' ? trim((string) $h['theory']) : null,
                'practical_max_hours' => trim((string) ($h['practical'] ?? '')) !== '' ? trim((string) $h['practical']) : null,
            ]);
        }

        return response()->json([
            'status' => 200,
            'message' => "Subject hours saved ({$total} / {$courseHours} hours).",
            'total_hours' => $total,
            'course_hours' => $courseHours,
        ]);
    }

    public function GenerateSyllabusPdf(Request $request)
    {
        $department = $request->input('department');
        $course = $request->input('course');

        if (!$department || !$course) {
            return response()->json(['error' => 'Department and course are required'], 400);
        }

        $syllabuses = Syllabus::where('department', $department)
            ->where('course', $course)
            ->orderBy('semester')
            ->orderBy('id')
            ->get();

        if ($syllabuses->isEmpty()) {
            return response()->json(['error' => 'No syllabus found'], 404);
        }

        // Pre-sized logo (assets/images/logo-pdf.png, 400px). The full-res logo.png
        // is multi-megapixel, so it needs GD to downscale at runtime — but a server
        // without php-gd then embeds the raw 244KB image, which Dompdf silently drops
        // (blank header + watermark). A committed small file is embedded directly, so
        // it works with or without GD and needs no runtime image cache.
        $logoBase64 = \App\Support\PdfImage::dataUri(public_path('assets/images/logo-pdf.png'), 400);

        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('institute.syllabus-pdf', [
            'syllabuses' => $syllabuses,
            'department' => $department,
            'course' => $course,
            'subject' => null,
            'logoBase64' => $logoBase64,
        ]);
        $pdf->setPaper('A4', 'portrait');

        $filename = 'syllabus-' . str_replace(['/', ' '], '-', $course) . '.pdf';
        return $pdf->stream($filename);
    }

    public function UpdateSyllabus(Request $request)
    {
        $validated = $request->validate([
            'syllabus-id'      => 'required|integer|exists:syllabus,id',
            'syllabus-subject' => 'required|string|max:255',
        ]);

        $syllabus = Syllabus::findOrFail($validated['syllabus-id']);
        $syllabus->update([
            'subject_name' => $validated['syllabus-subject'],
        ]);

        return response()->json(['status' => 200, 'message' => 'Syllabus updated successfully.']);
    }

    public function DeleteSyllabus(Request $request)
    {
        $syllabus = Syllabus::findOrFail($request->input('id'));
        $syllabus->delete();
        return response()->json(['status' => 200, 'message' => 'Syllabus deleted successfully.']);
    }

    // ===== DATESHEET =====

    public function FetchDatesheetYearSems(Request $request)
    {
        $request->validate(['department' => 'required|string', 'course' => 'required|string']);

        $rows = \App\Models\Syllabus::where('department', $request->department)
            ->where('course', $request->course)
            ->select('year', 'semester')
            ->distinct()
            ->orderBy('year')
            ->orderBy('semester')
            ->get();

        // Build a clean list of { label, year, semester } options
        $options = $rows->map(function ($r) {
            $parts = array_filter([$r->year, $r->semester ? 'Sem ' . $r->semester : null]);
            $label = implode(' — ', $parts);
            // For short courses (3/6 month) with no year/semester, show 'Final'
            if (empty($label)) {
                $label = 'Final';
            }
            return [
                'label'    => $label,
                'year'     => $r->year,
                'semester' => $r->semester,
            ];
        })->values();

        return response()->json(['status' => 200, 'options' => $options]);
    }

    public function FetchDatesheetSubjects(Request $request)
    {
        $request->validate(['department' => 'required|string', 'course' => 'required|string']);

        $query = \App\Models\Syllabus::where('department', $request->department)
            ->where('course', $request->course)
            ->select('id', 'subject_name', 'subject_code', 'year', 'semester', 'theory_max_hours', 'practical_max_hours')
            ->orderBy('year')
            ->orderBy('semester')
            ->orderBy('subject_name');

        // Filter by year/semester when provided
        if ($request->filled('year')) {
            $query->where('year', $request->year);
        }
        if ($request->filled('semester')) {
            $query->where('semester', $request->semester);
        }

        $subjects = $query->get();
        return response()->json(['status' => 200, 'subjects' => $subjects]);
    }

    public function SaveDatesheet(Request $request)
    {
        $request->validate([
            'department'   => 'required|string',
            'course'       => 'required|string',
            'session'      => 'required|string',
            'exam_held'    => 'required|string',
            'subjects'     => 'required|array|min:1',
            'subjects.*.subject_name' => 'required|string',
        ]);

        $department = $request->department;
        $course     = $request->course;
        $session    = $request->session;
        $batch      = $request->batch ?? null;
        $calYear    = $request->cal_year ?? null;
        $examHeld   = $request->exam_held;
        $year       = $request->year ?? null;
        $semester   = $request->semester ?? null;

        // Scope delete to year+semester so saving Sem 1 does not wipe Sem 2
        $deleteQuery = \App\Models\Datesheet::where('department', $department)
            ->where('course', $course)
            ->where('session', $session)
            ->where('exam_held', $examHeld)
            ->where('batch', $batch);

        if ($year !== null) {
            $deleteQuery->where('year', $year);
        }
        if ($semester !== null) {
            $deleteQuery->where('semester', $semester);
        }
        $deleteQuery->delete();

        foreach ($request->subjects as $sub) {
            if (empty($sub['subject_name'])) continue;
            \App\Models\Datesheet::create([
                'department'   => $department,
                'course'       => $course,
                'session'      => $session,
                'batch'        => $batch,
                'cal_year'     => $calYear,
                'exam_held'    => $examHeld,
                'year'         => $year,
                'semester'     => $semester,
                'subject_name' => $sub['subject_name'],
                'subject_code' => $sub['subject_code'] ?? null,
                'exam_date'    => !empty($sub['exam_date']) ? $sub['exam_date'] : null,
                'start_time'   => !empty($sub['start_time']) ? $sub['start_time'] : null,
                'end_time'     => !empty($sub['end_time']) ? $sub['end_time'] : null,
                'max_hours'    => $sub['max_hours'] ?? null,
            ]);
        }

        return response()->json(['status' => 200, 'message' => 'Datesheet saved successfully!']);
    }

    public function FetchDatesheet(Request $request)
    {
        // If 'all' parameter is passed, return all records without filters
        if ($request->filled('all')) {
            $rows = \App\Models\Datesheet::orderBy('exam_date', 'desc')->get();
            return response()->json(['status' => 200, 'datesheet' => $rows]);
        }

        $request->validate([
            'department' => 'required|string',
            'course'     => 'required|string',
            'session'    => 'required|string',
            'exam_held'  => 'required|string',
        ]);

        $query = \App\Models\Datesheet::where('department', $request->department)
            ->where('course', $request->course)
            ->where('session', $request->session)
            ->where('exam_held', $request->exam_held);

        if ($request->filled('year')) {
            $query->where('year', $request->year);
        }
        if ($request->filled('semester')) {
            $query->where('semester', $request->semester);
        }
        if ($request->filled('cal_year')) {
            $query->where('cal_year', $request->cal_year);
        }
        if ($request->filled('batch')) {
            $query->where('batch', $request->batch);
        }

        $rows = $query->orderBy('exam_date')->get();
        return response()->json(['status' => 200, 'datesheet' => $rows]);
    }

    public function DeleteDatesheetRow(Request $request)
    {
        $row = \App\Models\Datesheet::findOrFail($request->input('id'));
        $row->delete();
        return response()->json(['status' => 200, 'message' => 'Row deleted.']);
    }

    public function GenerateDatesheetPdf(Request $request)
    {
        $department = $request->input('department');
        $course = $request->input('course');
        $year = $request->input('year', '');
        $semester = $request->input('semester', '');
        $session = $request->input('session');
        $batch = $request->input('batch');
        $examHeld = $request->input('exam_held');

        $query = \App\Models\Datesheet::where('department', $department)
            ->where('course', $course)
            ->where('session', $session)
            ->where('batch', $batch)
            ->where('exam_held', $examHeld);

        if ($year) {
            $query->where('year', $year);
        }
        if ($semester) {
            $query->where('semester', $semester);
        }

        $datesheets = $query->orderBy('exam_date', 'asc')->get();

        // Use admin logo for datesheet PDF — downscaled (full size makes Dompdf extremely slow)
        $logoBase64 = \App\Support\PdfImage::dataUri(public_path('assets/images/logo.png'), 400);
        $appName = config('app.name', 'Global Allied Healthcare Skill Council');

        // Load sign & stamp from admin panel
        $signBase64 = null;
        $stampBase64 = null;
        $signName = org_name('Globe Allied Healthcare Skill Council');
        $sign = \App\Models\AddSign::first();
        if ($sign) {
            if ($sign->director_academics) {
                $signBase64 = \App\Support\PdfImage::dataUri(storage_path('app/public/' . $sign->director_academics), 400);
            }
            if ($sign->stamp_pic) {
                $stampBase64 = \App\Support\PdfImage::dataUri(storage_path('app/public/' . $sign->stamp_pic), 400);
            }
        }

        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('institute.datesheet-pdf', [
            'datesheets' => $datesheets,
            'department' => $department,
            'course' => $course,
            'session' => $session,
            'batch' => $batch,
            'examHeld' => $examHeld,
            'year' => $year,
            'semester' => $semester,
            'logoBase64' => $logoBase64,
            'appName' => $appName,
            'signBase64' => $signBase64,
            'stampBase64' => $stampBase64,
            'signName' => $signName,
        ]);

        $filename = 'datesheet_' . str_replace(['/', ' '], '-', $examHeld) . '_' . str_replace(' ', '-', $course) . '.pdf';
        return $pdf->stream($filename);
    }

    /**
     * Delete all datesheets matching a group key.
     */
    public function DeleteDatesheetGroup(Request $request)
    {
        $key = $request->input('key');
        if (!$key) {
            return response()->json(['status' => 400, 'message' => 'Missing group key.']);
        }
        $parts = explode('|', $key);
        if (count($parts) < 5) {
            return response()->json(['status' => 400, 'message' => 'Invalid group key.']);
        }
        // key = department|course|session|batch|exam_held|year|semester
        $department = $parts[0];
        $course     = $parts[1];
        $session    = $parts[2];
        $batch      = $parts[3];
        $examHeld   = $parts[4];
        $year       = $parts[5] ?? '';
        $semester   = $parts[6] ?? '';

        $query = \App\Models\Datesheet::where('department', $department)
            ->where('course', $course)
            ->where('session', $session)
            ->where('batch', $batch)
            ->where('exam_held', $examHeld);
        if ($year)   $query->where('year', $year);
        if ($semester) $query->where('semester', $semester);

        $deleted = $query->delete();
        return response()->json(['status' => 200, 'message' => "{$deleted} datesheet entries deleted."]);
    }

    // ===== EXAM HELD =====

    public function FetchExamHeldYearSems(Request $request)
    {
        $request->validate(['department' => 'required|string', 'course' => 'required|string']);

        $rows = \App\Models\Syllabus::where('department', $request->department)
            ->where('course', $request->course)
            ->select('year', 'semester')
            ->distinct()
            ->orderBy('year')
            ->orderBy('semester')
            ->get();

        $options = $rows->map(function ($r) {
            $parts = array_filter([$r->year, $r->semester ? 'Sem ' . $r->semester : null]);
            $label = implode(' — ', $parts);
            if (empty($label)) {
                $label = 'Final';
            }
            return [
                'label'    => $label,
                'year'     => $r->year,
                'semester' => $r->semester,
            ];
        })->values();

        return response()->json(['status' => 200, 'options' => $options]);
    }

    public function SaveExamHeld(Request $request)
    {
        $validated = $request->validate([
            'id'                  => 'nullable|exists:exam_helds,id',
            'department'          => 'required_without:id|string',
            'course'              => 'required_without:id|string',
            'session'             => 'required_without:id|string',
            'batch'               => 'nullable|string',
            'exam_held'           => 'required_without:id|string',
            'date_of_publication' => 'nullable|date',
            'date_of_issue'       => 'nullable|date',
            'year'                => 'nullable|string',
            'semester'            => 'nullable|string',
            'calendar_year'       => 'nullable|string',
        ]);

        if ($request->filled('id')) {
            // Update existing record
            $record = \App\Models\ExamHeld::findOrFail($request->id);
            $record->update([
                'date_of_publication' => $validated['date_of_publication'] ?? null,
                'date_of_issue'       => $validated['date_of_issue'] ?? null,
            ]);
        } else {
            // Upsert: one row per unique combination
            $record = \App\Models\ExamHeld::updateOrCreate(
                [
                    'department' => $validated['department'],
                    'course'     => $validated['course'],
                    'session'    => $validated['session'],
                    'batch'      => $validated['batch'] ?? null,
                    'exam_held'  => $validated['exam_held'],
                    'year'       => $validated['year'] ?? null,
                    'semester'   => $validated['semester'] ?? null,
                    // Calendar year is part of the identity: the same batch
                    // month can exist once per session year (June 2025 AND
                    // June 2026 for a 2025-26 session).
                    'calendar_year' => $validated['calendar_year'] ?? null,
                ],
                [
                    'date_of_publication' => $validated['date_of_publication'] ?? null,
                    'date_of_issue'       => $validated['date_of_issue'] ?? null,
                    'calendar_year'       => $validated['calendar_year'] ?? null,
                ]
            );
        }

        return response()->json(['status' => 200, 'message' => 'Exam held saved successfully!', 'id' => $record->id]);
    }

    public function FetchExamHeld(Request $request)
    {
        // If 'all' parameter is passed, return all records without filters
        if ($request->filled('all')) {
            $rows = \App\Models\ExamHeld::orderBy('exam_held', 'desc')->get();
            return response()->json(['status' => 200, 'records' => $rows]);
        }

        $request->validate([
            'department' => 'required|string',
            'course'     => 'required|string',
            'session'    => 'required|string',
        ]);

        $query = \App\Models\ExamHeld::where('department', $request->department)
            ->where('course', $request->course)
            ->where('session', $request->session);

        if ($request->filled('batch'))     $query->where('batch', $request->batch);
        if ($request->filled('exam_held')) $query->where('exam_held', $request->exam_held);

        $rows = $query->orderBy('exam_held', 'desc')->get();
        return response()->json(['status' => 200, 'records' => $rows]);
    }

    public function DeleteExamHeldRow(Request $request)
    {
        $row = \App\Models\ExamHeld::findOrFail($request->input('id'));
        $row->delete();
        return response()->json(['status' => 200, 'message' => 'Exam held entry deleted.']);
    }

            public function FetchAcademicDetails($enrollmentNo)
    {
        // Try direct lookup by enrollment number (e.g. 'G123456789')
        $academic = \App\Models\studentacademicdetails::where('student_enrollment_no_one', $enrollmentNo)
            ->first();

        // If not found, the student may have been created without an enrollment_no
        // and academic details were stored under application_no instead.
        if (!$academic) {
            $student = \App\Models\InstituteStudentPersonalDetails::where('applicant_enrollment_no', $enrollmentNo)
                ->orWhere('application_no', $enrollmentNo)
                ->first();
            if ($student && $student->application_no) {
                $academic = \App\Models\studentacademicdetails::where('student_enrollment_no_one', $student->application_no)
                    ->first();
            }
        }

        // Ensure the student record is resolved (needed to derive the qualification level)
        if (!isset($student)) {
            $student = \App\Models\InstituteStudentPersonalDetails::where('applicant_enrollment_no', $enrollmentNo)
                ->orWhere('application_no', $enrollmentNo)
                ->first();
        }

        // Fetch professional/PG details (same fallback logic)
        $pgDetails = \App\Models\StudentAcademicPgDetails::where('student_enrollment_no_two', $enrollmentNo)
            ->first();
        if (!$pgDetails && isset($student) && $student && $student->application_no) {
            $pgDetails = \App\Models\StudentAcademicPgDetails::where('student_enrollment_no_two', $student->application_no)
                ->first();
        }

        // Qualification level of the student's last qualification. Prefer the
        // actual qualification selected during the online application (stored in
        // admission_academicdetails); fall back to the course eligibility
        // requirement when nothing is stored (e.g. admin-created students).
        $applicationNo = $student && $student->application_no ? $student->application_no : $enrollmentNo;
        $storedQualification = \App\Models\AdmissionAcademicDetails::where('application_no', $applicationNo)->value('last_qualification');
        $lastQualification = $storedQualification
            ? $storedQualification
            : ($student && $student->course ? $student->course->choose_eligibility : null);
        $level = $lastQualification
            ? (int) (\App\Models\Eligibility::where('name', $lastQualification)->value('qualification_level') ?? 0)
            : 0;

        return response()->json([
            'status' => 200,
            'academic' => [
                'last_qualification' => $lastQualification,
                'level' => $level,
                'class_ten_school' => $academic ? $academic->class_ten_school_institution : null,
                'class_ten_board' => $academic ? $academic->class_ten_board_council : null,
                'class_ten_marks' => $academic ? ($academic->class_ten_marks_obtained . '/' . $academic->class_ten_full_maks) : null,
                'class_ten_doc' => $academic ? $academic->class_ten_supported_document : null,
                'class_tw_school' => $academic ? $academic->class_tw_school_institution : null,
                'class_tw_board' => $academic ? $academic->class_tw_board_council : null,
                'class_tw_marks' => $academic ? ($academic->class_tw_marks_obtained . '/' . $academic->class_tw_full_marks) : null,
                'class_tw_doc' => $academic ? $academic->class_tw_supported_document : null,
                'class_professional_institution' => $pgDetails ? $pgDetails->professionalinstitution : null,
                'class_professional_board' => $pgDetails ? $pgDetails->professionalboard : null,
                'class_professional_marks' => $pgDetails ? ($pgDetails->professionalmarksobtained . '/' . $pgDetails->professionalfullmarks) : null,
                'class_professional_doc' => $pgDetails ? $pgDetails->professionalsupporteddocument : null,
                'master_institution' => $pgDetails ? $pgDetails->masterinstitution : null,
                'master_board' => $pgDetails ? $pgDetails->masterboard : null,
                'master_marks' => $pgDetails ? ($pgDetails->mastermarksobtained . '/' . $pgDetails->masterfullmarks) : null,
                'master_doc' => $pgDetails ? $pgDetails->mastersupporteddocument : null,
            ]
        ]);
    }

    public function FetchClgAdmissions(Request $request)
    {
        $perPage = $request->get('per_page', 15);
        $admissions = ClgAdmission::orderBy('id', 'desc')->paginate($perPage);
        return response()->json($admissions);
    }

    // ── Old Student Institute Applications: Fetch (pending/approved/rejected) ──
    public function FetchOldStudentInstituteApps(Request $request)
    {
        $query = OldStudentfromInstituteNew::select(
            'id', 'application_no', 'enrollment_no', 'old_name', 'old_fathername', 'old_mothername',
            'old_mobile_number', 'old_email', 'old_dob', 'old_gender', 'old_religion',
            'old_caste', 'old_physicallychallenged', 'old_blood_grp',
            'old_aadhaar_no', 'old_profile_img', 'old_aadhaar_img',
            'old_nationality', 'old_district', 'old_city', 'old_state', 'old_zip', 'old_village', 'old_post',
            'old_course_department', 'old_course', 'old_months',
            'old_session', 'year', 'old_centre', 'status', 'reject_reason', 'legacy_clg_admission_id'
        );

        if ($request->filled('legacy')) {
            if ((string) $request->legacy === '1') {
                $query->whereNotNull('legacy_clg_admission_id');
            } else {
                $query->whereNull('legacy_clg_admission_id');
            }
        }

        if ($request->filled('institute')) {
            $query->where('old_centre', $request->institute);
        }
        if ($request->filled('session')) {
            $query->where('old_session', $request->session);
        }
        if ($request->filled('search')) {
            $s = $request->search;
            $query->where(function ($q) use ($s) {
                $q->where('application_no', 'like', "%{$s}%")
                  ->orWhere('enrollment_no', 'like', "%{$s}%")
                  ->orWhere('old_name', 'like', "%{$s}%");
            });
        }
        if ($request->filled('status')) {
            $status = strtolower($request->status);
            if ($status === 'pending') {
                $query->where(function ($q) use ($status) {
                    $q->whereNull('status')
                      ->orWhere('status', '')
                      ->orWhereRaw('LOWER(status) = ?', [$status]);
                });
            } elseif ($status === 'rejected') {
                $query->where(function ($q) use ($status) {
                    $q->whereRaw('LOWER(status) = ?', [$status])
                      ->orWhereRaw('LOWER(status) = ?', ['reject']);
                });
            } else {
                $query->whereRaw('LOWER(status) = ?', [$status]);
            }
        }

        return response()->json($query->orderByDesc('id')->get());
    }

    // ── Old Student Institute Admission: Approve ──
    public function ApproveOldStudentAdmission(Request $request)
    {
        $request->validate(['id' => 'required|integer']);

        $student = OldStudentfromInstituteNew::findOrFail($request->id);

        // Already approved → return early (prevents double-debit when the approve
        // button is clicked twice or retried after a top-up).
        if (strtolower((string) $student->status) === 'approved') {
            return response()->json([
                'status' => 200,
                'message' => 'Student admission is already approved.',
            ]);
        }

        // Seat check FIRST (before any wallet debit): the batch must have a seat
        // limit created in Academics → Old → Occupied, and it must still have a
        // free seat. Otherwise the admission stays PENDING and the admin is told
        // what to do — create the seat, or increase the seat limit.
        $seatState = SeatAvailabilityService::resolve(
            SeatAvailabilityService::OLD_STUDENT,
            $student->old_course,
            $student->old_session,
            $student->old_months
        );

        if (! $seatState['configured']) {
            return response()->json([
                'status' => 422,
                'message' => 'Cannot approve: no seat is created for this course batch'
                    . self::seatBatchLabel($student->old_course, $student->old_session, $student->old_months)
                    . '. Please create the seat in Academics → Old → Occupied, then approve this student.',
            ], 422);
        }

        if (! empty($seatState['full'])) {
            return response()->json([
                'status' => 422,
                'message' => 'Cannot approve: all ' . $seatState['total']
                    . ' seat(s) of this course batch are already occupied'
                    . self::seatBatchLabel($student->old_course, $student->old_session, $student->old_months)
                    . '. Please increase the seat limit in Academics → Old → Occupied, then approve this student.',
            ], 422);
        }

        // Cross-section duplicate check at approval time.
        if ($student->old_aadhaar_no && $student->old_course && $student->old_session && $student->old_months) {
            $duplicate = $this->findDuplicateAadhaarAdmission(
                $student->old_aadhaar_no,
                $student->old_course,
                $student->old_session,
                $student->old_months,
                $student->id,
                $student->getTable()
            );
            if ($duplicate) {
                return response()->json([
                    'status' => 422,
                    'message' => 'Cannot approve: a student with this Aadhaar number already has an admission in this course, session and batch.',
                ], 422);
            }
        }

        // Resolve institute and course fee for wallet debit (mirrors ApprovecenterAdmission).
        // Old student fee comes from the institute's allotted old fee tier
        // (old_center_fee_type → old_center_fees), NOT from the session.
        $institute = \App\Models\AddInstitute::where('institute_name', $student->old_centre)->first();

        if ($institute) {
            $courseFees = \App\Models\OldCenterFee::resolveForAdmission(
                $institute,
                $student->old_course,
                $student->old_duration ?? null
            );

            if ($courseFees > 0) {
                $walletService = new \App\Services\WalletService();
                if (!$walletService->hasSufficientBalance($institute->id, $courseFees)) {
                    $currentBalance = $walletService->getOrCreateWallet($institute->id)->balance;
                    return response()->json([
                        'status' => 'insufficient_wallet',
                        'message' => "Institute wallet has insufficient balance. Current: Rs {$currentBalance}, Required: Rs {$courseFees}. Please top-up first.",
                    ], 422);
                }

                try {
                    $walletService->debit(
                        $institute->id,
                        $courseFees,
                        'old_student_admission_institute',
                        $student->enrollment_no ?: $student->application_no,
                        'admin',
                        Auth::guard('admin')->id(),
                    );
                } catch (\App\Exceptions\InsufficientWalletBalanceException $e) {
                    $currentBalance = $walletService->getOrCreateWallet($institute->id)->balance;
                    return response()->json([
                        'status' => 'insufficient_wallet',
                        'message' => "Institute wallet has insufficient balance. Current: Rs {$currentBalance}, Required: Rs {$courseFees}. Approval was not saved.",
                    ], 422);
                }
            }
        }

        $student->status = 'approved';
        $student->updated_at = now();
        if (!$student->enrollment_no) {
            // The year the student actually joined (the "year" picked from the session)
            // decides the two digits — not the session's opening year.
            $student->enrollment_no = $this->oldStudentEnrollmentNumber($student->old_session, $student->year);
        }
        $student->save();

        return response()->json([
            'status' => 200,
            'message' => 'Student admission approved successfully!',
        ]);
    }

    /**
     * " (course – session – batch)" for the seat warning messages, or '' when the
     * student's batch key is incomplete.
     */
    private static function seatBatchLabel(?string $course, ?string $session, ?string $month): string
    {
        $parts = array_values(array_filter([
            trim((string) $course),
            trim((string) $session),
            trim((string) $month),
        ], fn ($part) => $part !== ''));

        return $parts ? ' (' . implode(' – ', $parts) . ')' : '';
    }

    // ── Old Student Institute Admission: Reject ──
    public function RejectOldStudentAdmission(Request $request)
    {
        $request->validate([
            'id' => 'required',
            'val' => 'required|string',
        ]);

        $student = OldStudentfromInstituteNew::findOrFail($request->id);
        $student->status = 'rejected';
        $student->reject_reason = $request->val;
        $student->save();

        return response()->json([
            'status' => 200,
            'message' => 'Student admission rejected successfully!',
        ]);
    }

    /**
     * Full old-student record for the admin panel's View modal (pending/approved
     * admission lists). Mirrors InstituteController::GetOldStudentDetails but is
     * NOT scoped to a logged-in institute — admin can view any student.
     */
    public function GetOldStudentDetailsAdmin($id)
    {
        $student = OldStudentfromInstituteNew::findOrFail($id);

        return response()->json([
            'status' => 200,
            'student' => $student,
            'dob_raw' => $student->getRawOriginal('old_dob'),
        ]);
    }

    public function FetchOldDepartments(Request $request)
    {
        $perPage = $request->get('per_page', 20);
        $query = ClgDepartmentOld::where('deleted', 0);

        if ($request->filled('search')) {
            $search = $request->get('search');
            $query->where('department', 'LIKE', "%{$search}%");
        }
        if ($request->filled('status')) {
            $isVisible = $request->get('status') == '1' ? 1 : 0;
            $query->where('is_visible', $isVisible);
        }

        $departments = $query->orderBy('id', 'desc')->paginate($perPage);
        return response()->json($departments);
    }

    public function FetchOldCourses(Request $request)
    {
        $perPage = $request->get('per_page', 20);
        $query = ClgSkillDevelopment::where('deleted', 0);

        if ($request->filled('search')) {
            $search = $request->get('search');
            $query->where(function ($q) use ($search) {
                $q->where('short_name', 'LIKE', "%{$search}%")
                  ->orWhere('course', 'LIKE', "%{$search}%");
            });
        }
        if ($request->filled('department')) {
            $query->where('department', $request->get('department'));
        }

        // Sort by duration (ascending): 1 Month → 3 Months → 6 Months → 1 Year →
        // 2 Years → 3 Years … — same logic as the new-student View Course table.
        // Duration strings like "1 Month", "3 Years" or "1 Year 6 Months" are
        // parsed into a month-count sort key; unrecognised values go to the end.
        $query->orderByRaw(
            "CASE " .
            "WHEN duration LIKE '%year%' AND duration LIKE '%month%' " .
            "  THEN CAST(duration AS UNSIGNED) * 12 + CAST(SUBSTRING_INDEX(SUBSTRING_INDEX(duration, ' ', -2), ' ', 1) AS UNSIGNED) " .
            "WHEN duration LIKE '%year%' " .
            "  THEN CAST(duration AS UNSIGNED) * 12 " .
            "WHEN duration LIKE '%month%' " .
            "  THEN CAST(duration AS UNSIGNED) " .
            "ELSE 999999 END ASC"
        )->orderBy('course');

        $courses = $query->paginate($perPage);
        return response()->json($courses);
    }

    /**
     * Normalize a term/year label so that every spelling of the same semester
     * maps to one canonical label: "First Year", "1 Year", "1st Year" and
     * "Term 1" all become "1st Year" (same for 2nd..6th). The 22-26 syllabus
     * stores terms as "Term 1" while imported marksheet semesters are stored
     * as "1st Year", so comparisons must normalize both sides. Unrecognized
     * values pass through trimmed unchanged.
     */
    private function normalizeOldTerm(string $term): string
    {
        $key = strtolower(trim($term));
        $map = [
            'first year' => '1st Year',
            '1st year'   => '1st Year',
            '1 year'     => '1st Year',
            '1st'        => '1st Year',
            '1'          => '1st Year',
            'term 1'     => '1st Year',
            'term1'      => '1st Year',
            'first semester' => '1st Year',
            '1st semester'   => '1st Year',
            '1 semester'     => '1st Year',
            '1st sem'        => '1st Year',
            'semester 1'     => '1st Year',
            'sem 1'          => '1st Year',
            'second year' => '2nd Year',
            '2nd year'   => '2nd Year',
            '2 year'     => '2nd Year',
            '2nd'        => '2nd Year',
            '2'          => '2nd Year',
            'term 2'     => '2nd Year',
            'term2'      => '2nd Year',
            'second semester' => '2nd Year',
            '2nd semester'    => '2nd Year',
            '2 semester'      => '2nd Year',
            '2nd sem'         => '2nd Year',
            'semester 2'      => '2nd Year',
            'sem 2'           => '2nd Year',
            'third year' => '3rd Year',
            '3rd year'   => '3rd Year',
            '3 year'     => '3rd Year',
            '3rd'        => '3rd Year',
            '3'          => '3rd Year',
            'term 3'     => '3rd Year',
            'term3'      => '3rd Year',
            'third semester' => '3rd Year',
            '3rd semester'   => '3rd Year',
            '3 semester'     => '3rd Year',
            '3rd sem'        => '3rd Year',
            'semester 3'     => '3rd Year',
            'sem 3'          => '3rd Year',
            'fourth year' => '4th Year',
            '4th year'   => '4th Year',
            '4 year'     => '4th Year',
            '4th'        => '4th Year',
            '4'          => '4th Year',
            'term 4'     => '4th Year',
            'term4'      => '4th Year',
            'fourth semester' => '4th Year',
            '4th semester'    => '4th Year',
            '4 semester'      => '4th Year',
            '4th sem'         => '4th Year',
            'semester 4'      => '4th Year',
            'sem 4'           => '4th Year',
            'fifth year' => '5th Year',
            '5th year'   => '5th Year',
            '5 year'     => '5th Year',
            '5th'        => '5th Year',
            '5'          => '5th Year',
            'term 5'     => '5th Year',
            'term5'      => '5th Year',
            'fifth semester' => '5th Year',
            '5th semester'   => '5th Year',
            '5 semester'     => '5th Year',
            '5th sem'        => '5th Year',
            'semester 5'     => '5th Year',
            'sem 5'          => '5th Year',
            'sixth year' => '6th Year',
            '6th year'   => '6th Year',
            '6 year'     => '6th Year',
            '6th'        => '6th Year',
            '6'          => '6th Year',
            'term 6'     => '6th Year',
            'term6'      => '6th Year',
            'sixth semester' => '6th Year',
            '6th semester'   => '6th Year',
            '6 semester'     => '6th Year',
            '6th sem'        => '6th Year',
            'semester 6'     => '6th Year',
            'sem 6'          => '6th Year',
        ];
        return $map[$key] ?? trim($term);
    }

    public function FetchOldSubjects(Request $request)
    {
        $perPage = $request->get('per_page', 20);
        $query = ClgSubjectOld::where('deleted', 0);

        if ($request->filled('search')) {
            $search = $request->get('search');
            $query->where(function ($q) use ($search) {
                $q->where('subject', 'LIKE', "%{$search}%")
                  ->orWhere('subject_code', 'LIKE', "%{$search}%");
            });
        }
        if ($request->filled('department')) {
            $query->where('department', $request->get('department'));
        }
        if ($request->filled('course')) {
            $query->where('courseName', $request->get('course'));
        }
        if ($request->filled('term')) {
            // Match every DB spelling that normalizes to the selected label,
            // so filtering by "1st Year" also returns rows stored as "First Year".
            $normalized = $this->normalizeOldTerm((string) $request->get('term'));
            $variants = ClgSubjectOld::where('deleted', 0)
                ->select('term')->distinct()->get()
                ->pluck('term')
                ->filter(fn ($t) => $this->normalizeOldTerm((string) $t) === $normalized)
                ->values()->all();
            $query->whereIn('term', $variants ?: [$request->get('term')]);
        }

        $subjects = $query->orderBy('id', 'desc')->paginate($perPage);
        $subjects->getCollection()->transform(function ($item) {
            $item->term = $this->normalizeOldTerm((string) $item->term);
            return $item;
        });
        return response()->json($subjects);
    }

    /**
     * Merged old-student SQL (clg_certificate + clg_online_verification) is shared
     * with the institute-scoped copy of this view via ClgOldStudentViewService.
     */

    public function FetchClgCertificates(Request $request)
    {
        $perPage = $request->get('per_page', 15);
        $search = trim((string) $request->get('search', ''));

        $query = DB::table(DB::raw(ClgOldStudentViewService::mergedSql()))
            ->where('deleted', 0);

        if ($search !== '') {
            $query = ClgOldStudentViewService::applySearch($query, $search);
        }

        $certificates = $query->orderBy('id', 'desc')->paginate($perPage);

        // Gather marksheet rows per student (linked by enrolment number), so
        // the old-students view can show a separate "Marksheet" button for each
        // year (e.g. 1st Year, 2nd Year).
        $marksheetRows = \DB::table('clg_marksheet')
            ->where('marksheet_deleted', 0)
            ->whereNotNull('enrolmentno')
            ->where('enrolmentno', '!=', '')
            ->select('enrolmentno', 'marksheet_id', 'course_years')
            ->orderBy('marksheet_date')
            ->get()
            ->groupBy(fn ($r) => trim((string) $r->enrolmentno));

        $certificates->getCollection()->transform(function ($s) use ($marksheetRows) {
            $enrollment = trim((string) $s->enrollment_no);
            $msList = $marksheetRows->get($enrollment, collect());
            $s->has_marksheet = $msList->isNotEmpty();
            $s->marksheets = $msList->map(function ($r) {
                $label = strtolower($r->course_years);
                // Title-case: capitalize first letter of each word
                $label =ucwords($label);
                // Fix ordinal suffixes: 1st, 2nd, 3rd, 4th etc.
                $label = preg_replace('/(\d)(st|nd|rd|th)\b/i', '$1$2', $label);
                return ['id' => $r->marksheet_id, 'label' => $label];
            })->values()->all();
            return $s;
        });

        return response()->json($certificates);
    }

    /**
     * View a merged old-student's marksheet built from the new legacy tables
     * (clg_marksheet + clg_marksheet_detail), rendered with the old-student
     * marksheet front design.
     */
    public function ViewClgMarksheet($enrolmentno, $marksheet_id = null)
    {
        $query = \DB::table('clg_marksheet')
            ->where('enrolmentno', $enrolmentno)
            ->where('marksheet_deleted', 0);

        // When a specific marksheet_id is provided, show only that year's marksheet.
        if ($marksheet_id) {
            $query->where('marksheet_id', $marksheet_id);
        }

        $marksheets = $query->orderBy('marksheet_date')->get();

        if ($marksheets->isEmpty()) {
            abort(404, 'Marksheet not found.');
        }

        $first = $marksheets->first();
        $ids = $marksheets->pluck('marksheet_id');

        // Subject rows across every year of this student's marksheets.
        $details = \DB::table('clg_marksheet_detail')
            ->whereIn('marksheet_id', $ids)
            ->where('marksheet_detail_deleted', 0)
            // Order the marks table by subject code (e.g. NA-01, -02, -03 …) to match
            // the official marksheet layout; rows without a code fall to the end.
            ->orderByRaw('CASE WHEN code IS NULL OR code = "" THEN 1 ELSE 0 END, code ASC')
            ->orderBy('marksheet_detail_id')
            ->get();

        // Date of birth → dd-mm-yyyy (stored raw as yyyy-mm-dd in clg_marksheet; this
        // comes from a raw DB query so there's no model accessor to format it).
        $dob = '';
        if (!empty($first->dob)) {
            try {
                $dob = \Carbon\Carbon::parse($first->dob)->format('d-m-Y');
            } catch (\Throwable $e) {
                $dob = $first->dob;
            }
        }

        // ── Student data (old-marksheet-front design expects this shape) ──
        $studentData = (object) [
            'student_name'  => $first->student_name ?? '',
            'father_name'   => $first->fathers_name ?? '',
            'mother_name'   => $first->mothers_name ?? '',
            'dob'           => $dob,
            'centre'        => $first->center_school_name ?? '',
            'course'        => $first->course_name ?? '',
            'profile_image' => $first->profile_image ?? '',
        ];

        $semSem = (object) ['enrollment_no' => $first->enrolmentno ?? $enrolmentno];
        $centreCode = $first->center_school_code ?? '';
        $serialNo = $first->serial_no ?? '';

        // Subject code map (details already carry their own code).
        $subjectCodes = [];
        foreach ($details as $d) {
            if ($d->subject && $d->code) {
                $subjectCodes[$d->subject] = $d->code;
            }
        }

        // Exam info line = the course_years label of the first marksheet
        // (e.g. "1st Year Examination, December-2021").
        $examInfo = strtolower($first->course_years ?? '');
        $examInfo = ucwords($examInfo);

        // Date of issue = marksheet date (d-m-Y).
        $issueDate = $first->marksheet_date ?? '';
        if ($issueDate) {
            try {
                $issueDate = \Carbon\Carbon::parse($issueDate)->format('d-m-Y');
            } catch (\Throwable $e) {
                // keep raw
            }
        }

        // Real dynamic barcode (Picqer) from the serial no.
        $barcodeImg = null;
        if ($serialNo !== '' && $serialNo !== null) {
            try {
                $barcodeImg = base64_encode((new \Picqer\Barcode\BarcodeGeneratorPNG())->getBarcode(
                    $serialNo,
                    \Picqer\Barcode\BarcodeGeneratorPNG::TYPE_CODE_128,
                    2,
                    45
                ));
            } catch (\Throwable $e) {
                $barcodeImg = null;
            }
        }

        // ── Year summary: always show 3 year columns (First, Second, Third). ──
        // Query ALL marksheets for this student so every year's marks are available,
        // but only show data up to the year currently being viewed.
        $labelOrdinals = [1 => 'First', 2 => 'Second', 3 => 'Third', 4 => 'Fourth', 5 => 'Fifth', 6 => 'Sixth'];
        $termOrdinals = [1 => '1st', 2 => '2nd', 3 => '3rd'];
        $allMarksheets = \DB::table('clg_marksheet')
            ->where('enrolmentno', $enrolmentno)
            ->where('marksheet_deleted', 0)
            ->get();
        $allMarksheetIds = $allMarksheets->pluck('marksheet_id');
        $allDetails = \DB::table('clg_marksheet_detail')
            ->whereIn('marksheet_id', $allMarksheetIds)
            ->where('marksheet_detail_deleted', 0)
            ->get();
        // Determine current year number from the selected marksheet
        $currentYearNum = 0;
        if ($first && !empty($first->course_years)) {
            if (preg_match('/(\d+)/', (string) $first->course_years, $cm)) {
                $currentYearNum = (int) $cm[1];
            }
        }
        $yearDataByNum = [];
        foreach ($allMarksheets as $ms) {
            $num = 0;
            if (preg_match('/(\d+)/', (string) $ms->course_years, $m)) {
                $num = (int) $m[1];
            }
            // Only include years up to the current year being viewed
            if ($num > 0 && $num <= $currentYearNum && $num <= 6) {
                $yearDetails = $allDetails->where('marksheet_id', $ms->marksheet_id);
                $full = 0;
                $obtained = 0;
                foreach ($yearDetails as $m) {
                    $full += (int) ($m->maximum_marks ?? 0);
                    $obtained += (int) ($m->total_marks ?? 0);
                }
                $yearDataByNum[$num] = [
                    'label'    => $labelOrdinals[$num] ?? 'Year ' . $num,
                    'term'     => $ms->course_years,
                    'full'     => $full > 0 ? $full : null,
                    'obtained' => $obtained > 0 ? $obtained : null,
                ];
            }
        }
        // Always show all 3 year columns; years beyond current show blank
        $yearData = [];
        for ($i = 1; $i <= 3; $i++) {
            if (isset($yearDataByNum[$i])) {
                $yearData[] = $yearDataByNum[$i];
            } else {
                $yearData[] = [
                    'label'    => $labelOrdinals[$i],
                    'term'     => ($termOrdinals[$i] ?? $i . 'th') . ' Year',
                    'full'     => null,
                    'obtained' => null,
                ];
            }
        }

        $totalFull = 0;
        $totalObtained = 0;
        foreach ($yearData as $y) {
            $totalFull += (int) ($y['full'] ?? 0);
            $totalObtained += (int) ($y['obtained'] ?? 0);
        }

        // Overall grade + grade point (same mapping as the other marksheets).
        $overallGrade = 'N/A';
        $overallGradePoint = 'N/A';
        if ($totalFull > 0) {
            $pct = round(($totalObtained / $totalFull) * 100, 2);
            if ($pct >= 90) {
                $overallGrade = 'A+'; $overallGradePoint = '10';
            } elseif ($pct >= 80) {
                $overallGrade = 'A'; $overallGradePoint = '9';
            } elseif ($pct >= 70) {
                $overallGrade = 'B+'; $overallGradePoint = '8';
            } elseif ($pct >= 60) {
                $overallGrade = 'B'; $overallGradePoint = '7';
            } elseif ($pct >= 50) {
                $overallGrade = 'C'; $overallGradePoint = '6';
            } else {
                $overallGrade = 'F'; $overallGradePoint = '0';
            }
        }

        $sign = AddSign::first();

        return view('admindashboard.clg-marksheet', compact(
            'marksheets', 'details', 'studentData', 'semSem', 'centreCode',
            'serialNo', 'subjectCodes', 'examInfo', 'issueDate', 'barcodeImg',
            'yearData', 'totalFull', 'totalObtained', 'overallGrade',
            'overallGradePoint', 'sign',
        ));
    }

    public function FetchClgAdmissionOld(Request $request)
    {
        $perPage = $request->get('per_page', 15);
        $admissions = ClgAdmissionOld::whereNotNull('enrollment_number')
            ->where('enrollment_number', '!=', '')
            ->where('deleted', 0)
            ->orderBy('id', 'desc')
            ->paginate($perPage);
        return response()->json($admissions);
    }

    public function RahscCertificate($id)
    {
        $studentData = DB::table(DB::raw(ClgOldStudentViewService::mergedSql()))
            ->where('id', $id)
            ->where('deleted', 0)
            ->first();

        if (!$studentData) {
            abort(404);
        }

        $sign = AddSign::first();

        return view("admindashboard.rahsc-certificate", compact("studentData", "sign"));
    }

    /**
     * Update a merged old-student row (profile image + serial no) directly on the
     * two source tables (clg_certificate / clg_online_verification). No new table.
     *
     * - id > 0 → certificate row: serial_no + profile_image on clg_certificate,
     *            profile mirrored to its clg_online_verification row (the merged
     *            view prefers v.profile, so both stay in sync).
     * - id < 0 → verification-only row: profile updated on clg_online_verification
     *            (these have no certificate / serial no).
     */
    public function UpdateClgStudentDetails(Request $request)
    {
        $request->validate([
            'id' => 'required|integer',
            'serial_no' => 'nullable|string|max:255',
            'profile_image' => 'nullable|image|mimes:jpeg,jpg,png|max:4096',
        ]);

        $id = (int) $request->id;
        $serialNo = trim((string) $request->input('serial_no', ''));

        // Serial no. (= certificate no.) must not be duplicated across students.
        // Positive id → ignore the certificate row being edited; negative id → new record, check all.
        if ($serialNo !== '') {
            $duplicate = ClgCertificate::where('serial_no', $serialNo)
                ->where('deleted', 0)
                ->when($id > 0, fn ($q) => $q->where('id', '!=', $id))
                ->exists();
            if ($duplicate) {
                return response()->json([
                    'status' => 'error',
                    'message' => "Serial No. {$serialNo} already belongs to another student.",
                ], 422);
            }
        }

        // Optional photo upload → old_student/ (public disk root)
        $savedFilename = null;
        if ($request->hasFile('profile_image')) {
            $file = $request->file('profile_image');
            $original = preg_replace('/[^A-Za-z0-9._-]/', '_', $file->getClientOriginalName());
            $savedFilename = time() . '_' . bin2hex(random_bytes(4)) . '_' . $original;
            $file->storeAs('old_student', $savedFilename, 'public');
        }

        if ($id > 0) {
            // ── Certificate row ──
            $cert = ClgCertificate::where('id', $id)->where('deleted', 0)->first();
            if (!$cert) {
                return response()->json(['status' => 'error', 'message' => 'Student not found.'], 404);
            }

            $changed = false;
            if ($serialNo !== '' && $serialNo !== $cert->serial_no) {
                $cert->serial_no = $serialNo;
                $changed = true;
            }
            if ($savedFilename && $savedFilename !== $cert->profile_image) {
                $cert->profile_image = $savedFilename;
                $changed = true;
            }

            if ($changed) {
                DB::transaction(function () use ($cert, $id, $savedFilename) {
                    $cert->save();
                    // Mirror the new image to the linked verification row so the merged view shows it
                    if ($savedFilename) {
                        ClgOnlineVerification::where('certificate_id', $id)->update(['profile' => $savedFilename]);
                    }
                });
            }

            return response()->json([
                'status' => 'success',
                'message' => $changed ? 'Student updated successfully.' : 'No changes were made.',
            ]);
        }

        // ── Verification-only row (negative merged id) ──
        // Serial no. == certificate no. — same as for other students it is saved on
        // clg_certificate. These students have no certificate record yet, so entering
        // a serial no. creates one (copying their verification data) and links it.
        $ver = ClgOnlineVerification::where('id', abs($id))->where('deleted', 0)->first();
        if (!$ver) {
            return response()->json(['status' => 'error', 'message' => 'Student not found.'], 404);
        }

        $changed = false;
        if ($savedFilename && $savedFilename !== $ver->profile) {
            $ver->profile = $savedFilename;
            $ver->save();
            $changed = true;
        }

        if ($serialNo !== '') {
            DB::transaction(function () use ($ver, $serialNo, $savedFilename) {
                // Already linked to an existing certificate? Just update its serial no.
                if ($ver->certificate_id > 0 && ClgCertificate::where('id', $ver->certificate_id)->exists()) {
                    ClgCertificate::where('id', $ver->certificate_id)->update([
                        'serial_no' => $serialNo,
                        'profile_image' => $savedFilename ?: $ver->profile,
                    ]);
                    return;
                }

                // No certificate record yet (or a dangling reference) → create one.
                // Serial no. = certificate no.; date columns normalized for MySQL strict mode.
                $dob = date('Y-m-d', strtotime($ver->dob));
                $issueDate = date('Y-m-d', strtotime($ver->certificate_issue_date));
                $cert = ClgCertificate::create([
                    'serial_no' => $serialNo,
                    'student_name' => $ver->student_name,
                    'father_name' => $ver->father_name,
                    'dob' => $dob && $dob !== '1970-01-01' ? $dob : null,
                    'result_status' => $ver->result_status,
                    'enrollment_no' => $ver->enrolment_no,
                    'course' => $ver->course,
                    'duration' => $ver->duration,
                    'center_name' => '',
                    'center_code' => '',
                    'exam_month' => '',
                    'date_of_issue' => $issueDate && $issueDate !== '1970-01-01' ? $issueDate : null,
                    'grade' => '',
                    'profile_image' => $savedFilename ?: $ver->profile,
                    'status' => $ver->status,
                    'deleted' => $ver->deleted,
                ]);

                $ver->certificate_id = $cert->id;
                if ($savedFilename) {
                    $ver->profile = $savedFilename;
                }
                $ver->save();
            });
            $changed = true;
        }

        return response()->json([
            'status' => 'success',
            'message' => $changed ? 'Student updated successfully.' : 'No changes were made.',
        ]);
    }

    private function generateStrongPassword($length = 8)
    {
        $upper = "ABCDEFGHIJKLMNOPQRSTUVWXYZ";
        $lower = "abcdefghijklmnopqrstuvwxyz";
        $numbers = "0123456789";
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

        return implode("", $password);
    }

    /**
     * Generate the next institute code in SDI10101, SDI10102, ... format.
     * Looks at ALL existing codes (not just SDI%) to avoid collisions with
     * legacy/seeder codes like GIT001.
     */
    private function generateInstituteCode(): string
    {
        // Single implementation on the model — an approved affiliation
        // application mints its centre code the same way.
        return AddInstitute::nextInstituteCode();
    }

    public function Addinstitute(Request $request)
    {
        $request->validate(
            [
                "institute-name" => "required|string",
                "institute-email" => "required|email|unique:add_institute,institute_email",
                "institute-date" => "required|date_format:d/m/Y",
                "institute-phone" => "nullable|unique:add_institute,institute_phone",
                "institute-address" => "nullable|string",
                "institute-logo" => "nullable|mimes:jpg,png,jpeg|max:1024",
                "institute-years" => "nullable|integer|in:1,2,3,5,10",
                "institute-password" => "required|min:8|regex:/[a-z]/|regex:/[A-Z]/|regex:/[0-9]/",
                "center-fee-type" => "nullable|in:center1,center2,center3",
                "new-old-fee-type" => "nullable|in:old_fee1,old_fee2,old_fee3",
                "old-fee-type" => "nullable|in:old_fee1,old_fee2,old_fee3,consultant_fee",
                "fee-226-type" => "nullable|in:old_fee1,old_fee2,old_fee3,new_fee,consultant_fee",
                "head-name" => "nullable|string|max:255",
                "head-aadhaar" => "nullable|mimes:pdf,jpg,jpeg,png|max:512",
                "head-pan" => "nullable|mimes:pdf,jpg,jpeg,png|max:512",
                "head-pic" => "nullable|mimes:jpg,jpeg,png|max:300",
                "head-position" => "nullable|string|max:255",
            ],
            [
                "institute-name.required" => "Please enter institute name",
                "institute-email.required" => "Please enter institute email",
                "institute-email.email" => "Please enter valid email",
                "institute-email.unique" => "This email is already registered",
                "institute-date.required" => "Please enter institute date",
                "institute-date.date_format" => "Please enter valid date (dd/mm/yyyy)",
                
                "institute-phone.unique" => "This phone number is already registered",
                "institute-logo.mimes" => "Logo must be an image file (jpg, png, jpeg)",
                "institute-logo.max" => "Logo size must not exceed 1MB",
                "institute-years.in" => "Please select a valid duration",
                "institute-password.required" => "Please enter a password",
                "institute-password.min" => "Password must be at least 8 characters",
                "institute-password.regex" => "Password must contain uppercase, lowercase & digit",
                "center-fee-type.in" => "Please select a valid center fee type",
                "new-old-fee-type.in" => "Please select a valid old fee type",
            ],
        );

        $plainPassword = $request["institute-password"];
        $endDate = null;
        if ($request->has('institute-years') && $request['institute-years']) {
            $endDate = \Carbon\Carbon::createFromFormat('d/m/Y', $request['institute-date'])->addYears((int)$request['institute-years'])->subDay()->toDateString();
        } elseif ($request->filled('institute-end-date')) {
            $endDate = $request['institute-end-date'];
        } else {
            // Match Laravel's ValidationException shape so the add-form JS renders it.
            return response()->json([
                'status' => 422,
                'errors' => ['institute-years' => ['Please select validity years — end date cannot be empty']],
            ], 422);
        }

        $logoPath = null;
        if ($request->hasFile('institute-logo')) {
            $logoPath = $request->file('institute-logo')->store('institute_logos', 'public');
        }

        $headAadhaarPath = null;
        if ($request->hasFile('head-aadhaar')) {
            $headAadhaarPath = $request->file('head-aadhaar')->store('institute_head_docs', 'public');
        }
        $headPanPath = null;
        if ($request->hasFile('head-pan')) {
            $headPanPath = $request->file('head-pan')->store('institute_head_docs', 'public');
        }
        $headPicPath = null;
        if ($request->hasFile('head-pic')) {
            $headPicPath = $request->file('head-pic')->store('institute_head_pics', 'public');
        }

        $matchData = [
            "institute_name" => $request["institute-name"],
            "institute_email" => $request["institute-email"],
            "institute_date" => $request["institute-date"] ? date("Y-m-d", strtotime(str_replace("/", "-", $request["institute-date"]))) : null,
            "institute_end_date" => $endDate ? date("Y-m-d", strtotime(str_replace("/", "-", $endDate))) : null,
            "password" => Hash::make($plainPassword),
            "password_show" => $plainPassword,
            "institute_code" => $this->generateInstituteCode(),
            "institute_logo" => $logoPath,
            "institute_phone" => $request["institute-phone"] ?? null,
            "institute_address" => $request["institute-address"] ?? null,
            "institute_years" => $request->filled('institute-years') ? $request['institute-years'] : null,
            "institute_status" => 'active',
            "center_fee_type" => $request["center-fee-type"] ?? null,
            "old_fee_type" => $request["new-old-fee-type"] ?? null,
            "old_center_fee_type" => $request["old-fee-type"] ?? null,
            "fee_226_type" => $request["fee-226-type"] ?? null,
            "head_name" => $request["head-name"] ?? null,
            "head_aadhaar" => $headAadhaarPath,
            "head_pan" => $headPanPath,
            "head_pic" => $headPicPath,
            "head_position" => $request["head-position"] ?? null,
        ];

        $result = AddInstitute::create($matchData);
        if ($result) {
            $this->syncInstituteAffiliations($result->id, $request);
            return response()->json([
                "status" => 200,
                "message" => "Institute added successfully",
                "institute" => $result,
                "next_institute_code" => $this->generateInstituteCode(),
            ]);
        } else {
            return response()->json([
                "status" => 500,
                "message" => "Something Went Wrong!",
            ]);
        }
    }

    public function UpdateInstitute(Request $request)
    {
        $id = $request->input('institute-id');
        if (!$id) {
            return response()->json(['status' => 400, 'message' => 'Institute ID is required'], 400);
        }

        $institute = AddInstitute::findOrFail($id);

        $request->validate([
            "institute-name" => "required|string",
            "institute-email" => "required|email|unique:add_institute,institute_email," . $id,
            "institute-code" => "nullable|string",
            "institute-phone" => "nullable|unique:add_institute,institute_phone," . $id,
            "institute-date" => "required|date",
            "institute-years" => "nullable|integer|in:1,2,3,5,10",
            "password" => "nullable|min:8|regex:/[a-z]/|regex:/[A-Z]/|regex:/[0-9]/",
            "institute-logo" => "nullable|mimes:jpg,png,jpeg|max:1024",
            "center-fee-type" => "nullable|in:center1,center2,center3",
            "new-old-fee-type" => "nullable|in:old_fee1,old_fee2,old_fee3",
            "old-fee-type" => "nullable|in:old_fee1,old_fee2,old_fee3,consultant_fee",
            "fee-226-type" => "nullable|in:old_fee1,old_fee2,old_fee3,new_fee,consultant_fee",
            "head-name" => "nullable|string|max:255",
            "head-aadhaar" => "nullable|mimes:pdf,jpg,jpeg,png|max:512",
            "head-pan" => "nullable|mimes:pdf,jpg,jpeg,png|max:512",
            "head-pic" => "nullable|mimes:jpg,jpeg,png|max:300",
            "head-position" => "nullable|string|max:255",
        ]);

        $endDate = null;
        if ($request->has('institute-years') && $request['institute-years']) {
            $endDate = \Carbon\Carbon::createFromFormat('d/m/Y', $request['institute-date'])->addYears((int)$request['institute-years'])->subDay()->toDateString();
        }

        // If no years were submitted, never wipe the end date — keep the form's
        // auto-calculated value if present, otherwise the institute's current one.
        if (!$endDate) {
            $endDate = $request->filled('institute-end-date')
                ? $request['institute-end-date']
                : $institute->institute_end_date;
        }

        $logoPath = $institute->institute_logo;
        if ($request->hasFile('institute-logo')) {
            if ($logoPath) {
                \Storage::disk('public')->delete($logoPath);
            }
            $logoPath = $request->file('institute-logo')->store('institute_logos', 'public');
        }

        $headAadhaarPath = $institute->head_aadhaar;
        if ($request->hasFile('head-aadhaar')) {
            if ($headAadhaarPath) {
                \Storage::disk('public')->delete($headAadhaarPath);
            }
            $headAadhaarPath = $request->file('head-aadhaar')->store('institute_head_docs', 'public');
        }
        $headPanPath = $institute->head_pan;
        if ($request->hasFile('head-pan')) {
            if ($headPanPath) {
                \Storage::disk('public')->delete($headPanPath);
            }
            $headPanPath = $request->file('head-pan')->store('institute_head_docs', 'public');
        }
        $headPicPath = $institute->head_pic;
        if ($request->hasFile('head-pic')) {
            if ($headPicPath) {
                \Storage::disk('public')->delete($headPicPath);
            }
            $headPicPath = $request->file('head-pic')->store('institute_head_pics', 'public');
        }

        $matchData = [
            "institute_name" => $request["institute-name"],
            "institute_email" => $request["institute-email"],
            "institute_date" => $request["institute-date"] ? date("Y-m-d", strtotime(str_replace("/", "-", $request["institute-date"]))) : null,
            "institute_end_date" => $endDate ? date("Y-m-d", strtotime(str_replace("/", "-", $endDate))) : null,
            "institute_code" => $request->filled("institute-code") ? $request["institute-code"] : $institute->institute_code,
            "institute_logo" => $logoPath,
            "institute_phone" => $request["institute-phone"] ?? null,
            "institute_address" => $request["institute-address"] ?? null,
            "institute_years" => $request->filled('institute-years') ? $request['institute-years'] : $institute->institute_years,
            "center_fee_type" => $request["center-fee-type"] ?? null,
            "old_fee_type" => $request["new-old-fee-type"] ?? null,
            "old_center_fee_type" => $request["old-fee-type"] ?? null,
            "fee_226_type" => $request["fee-226-type"] ?? null,
            "head_name" => $request["head-name"] ?? null,
            "head_aadhaar" => $headAadhaarPath,
            "head_pan" => $headPanPath,
            "head_pic" => $headPicPath,
            "head_position" => $request["head-position"] ?? null,
        ];

        if ($request->filled('password')) {
            $matchData['password'] = Hash::make($request['password']);
            $matchData['password_show'] = $request['password'];
        }

        $institute->update($matchData);
        $this->syncInstituteAffiliations($id, $request);

        return response()->json([
            "status" => 200,
            "message" => "Institute updated successfully",
        ]);
    }

    /**
     * Replace an institute's affiliation selections with the ticked checkbox values.
     */
    private function syncInstituteAffiliations($instituteId, Request $request)
    {
        \App\Models\InstituteAffiliation::where('institute_id', $instituteId)->delete();

        $selections = [
            'affiliation_type' => $request->input('affiliation_types', []),
            'scope_of_affiliation' => $request->input('scope_of_affiliations', []),
            'level_of_courses' => $request->input('levels_of_courses', []),
        ];

        foreach ($selections as $fieldType => $values) {
            foreach ((array) $values as $value) {
                if (trim((string) $value) === '') continue;
                \App\Models\InstituteAffiliation::create([
                    'institute_id' => $instituteId,
                    'field_type' => $fieldType,
                    'value' => trim((string) $value),
                ]);
            }
        }
    }

    public function ToggleInstituteStatus(Request $request)
    {
        $id = $request->input('institute-id');
        $institute = AddInstitute::findOrFail($id);
        $newStatus = $institute->institute_status === 'active' ? 'inactive' : 'active';
        $institute->update(['institute_status' => $newStatus]);

        return response()->json([
            "status" => 200,
            "message" => "Institute status updated to " . $newStatus,
            "institute_status" => $newStatus
        ]);
    }

    public function GetInstitute($id)
    {
        $institute = AddInstitute::with('legacyData')->findOrFail($id);
        $institute->affiliation_selections = $institute->affiliations->groupBy('field_type')->map->pluck('value')->toArray();
        $institute->legacy_affiliation = $institute->getLegacyAffiliationInfo();
        // Head documents: own column first, else the affiliation application the
        // institute was approved from (that is where an approved application's
        // head Aadhaar / PAN stay), already resolved to a public URL.
        $institute->head_aadhaar_url = $institute->headDocumentUrl('head_aadhaar');
        $institute->head_pan_url = $institute->headDocumentUrl('head_pan');
        $institute->head_document_url = $institute->headDocumentUrl('head_document');
        $institute->head_pic_url = $institute->headDocumentUrl('head_pic');
        return response()->json([
            "status" => 200,
            "institute" => $institute
        ]);
    }

    // ─── Center Fee Management ────────────────────────────────────────────────

    /**
     * Fetch all center fee rows, optionally filtered by department.
     */
    public function FetchCenterFees(Request $request)
    {
        $query = \App\Models\CenterFee::query();
        if ($request->filled('department')) {
            $query->where('department', $request->department);
        }
        $fees = $query->orderBy('department')->orderBy('course')->get();
        return response()->json(['status' => 200, 'data' => $fees]);
    }

    /**
     * Create or update a center fee row for a course.
     */
    public function SaveCenterFee(Request $request)
    {
        $validated = $request->validate([
            'department'     => 'required|string',
            'course'         => 'required|string',
            'duration'       => 'nullable|string',
            'center_fee1'    => 'required|numeric|min:0',
            'center_fee2'    => 'required|numeric|min:0',
            'center_fee3'    => 'required|numeric|min:0',
            'old_fee1'       => 'required|numeric|min:0',
            'old_fee2'       => 'required|numeric|min:0',
            'old_fee3'       => 'required|numeric|min:0',
            'consultant_fee' => 'required|numeric|min:0',
        ], [
            'department.required'     => 'Please select a department.',
            'course.required'         => 'Please select a course.',
            'center_fee1.required'    => 'Center Fee 1 is required.',
            'center_fee2.required'    => 'Center Fee 2 is required.',
            'center_fee3.required'    => 'Center Fee 3 is required.',
            'old_fee1.required'       => 'Old Fee 1 is required.',
            'old_fee2.required'       => 'Old Fee 2 is required.',
            'old_fee3.required'       => 'Old Fee 3 is required.',
            'consultant_fee.required' => 'Consultant fee is required.',
        ]);

        // Fees are unique per (department, course, DURATION) — several courses
        // share a name across durations with different course ids.
        $fee = \App\Models\CenterFee::updateOrCreate(
            ['department' => $validated['department'], 'course' => $validated['course'], 'duration' => $validated['duration'] ?? ''],
            [
                'center_fee1'    => $validated['center_fee1'],
                'center_fee2'    => $validated['center_fee2'],
                'center_fee3'    => $validated['center_fee3'],
                'old_fee1'       => $validated['old_fee1'],
                'old_fee2'       => $validated['old_fee2'],
                'old_fee3'       => $validated['old_fee3'],
                'consultant_fee' => $validated['consultant_fee'],
            ]
        );

        return response()->json(['status' => 200, 'message' => 'Center fee saved successfully.', 'data' => $fee]);
    }

    /**
     * Delete a center fee row by id.
     */
    public function DeleteCenterFee($id)
    {
        $fee = \App\Models\CenterFee::findOrFail($id);
        $fee->delete();
        return response()->json(['status' => 200, 'message' => 'Center fee deleted successfully.']);
    }

    // ─── Old Academic: Old Center Fee Management (old_center_fees) ───────────

    /**
     * Fetch all old center fee rows, optionally filtered by department.
     */
    public function FetchOldCenterFees(Request $request)
    {
        $query = \App\Models\OldCenterFee::query();
        if ($request->filled('department')) {
            $query->where('department', $request->department);
        }
        $fees = $query->orderBy('department')->orderBy('course')->get();
        return response()->json(['status' => 200, 'data' => $fees]);
    }

    /**
     * Create or update an old center fee row for a course.
     */
    public function SaveOldCenterFee(Request $request)
    {
        $validated = $request->validate([
            'department'     => 'required|string',
            'course'         => 'required|string',
            'duration'       => 'nullable|string',
            'old_fee1'       => 'required|numeric|min:0',
            'old_fee2'       => 'required|numeric|min:0',
            'old_fee3'       => 'required|numeric|min:0',
            'consultant_fee' => 'required|numeric|min:0',
        ], [
            'department.required'     => 'Please select a department.',
            'course.required'         => 'Please select a course.',
            'old_fee1.required'       => 'Old Fee 1 is required.',
            'old_fee2.required'       => 'Old Fee 2 is required.',
            'old_fee3.required'       => 'Old Fee 3 is required.',
            'consultant_fee.required' => 'Consultant fee is required.',
        ]);

        // Fees are unique per (department, course, DURATION) — several courses
        // share a name across durations with different course ids.
        $fee = \App\Models\OldCenterFee::updateOrCreate(
            ['department' => $validated['department'], 'course' => $validated['course'], 'duration' => $validated['duration'] ?? ''],
            [
                'old_fee1'       => $validated['old_fee1'],
                'old_fee2'       => $validated['old_fee2'],
                'old_fee3'       => $validated['old_fee3'],
                'consultant_fee' => $validated['consultant_fee'],
            ]
        );

        return response()->json(['status' => 200, 'message' => 'Old center fee saved successfully.', 'data' => $fee]);
    }

    /**
     * Delete an old center fee row by id.
     */
    public function DeleteOldCenterFee($id)
    {
        $fee = \App\Models\OldCenterFee::findOrFail($id);
        $fee->delete();
        return response()->json(['status' => 200, 'message' => 'Old center fee deleted successfully.']);
    }

    // ─── Institute Affiliation Options (master entities) ─────────────────────

    /**
     * Fetch all master affiliation options.
     */
    public function FetchInstituteAffiliations(Request $request)
    {
        $entities = \App\Models\AffiliationEntity::orderBy('id')->get();

        return response()->json([
            'status' => 200,
            'data' => $entities,
        ]);
    }

    /**
     * Create a new master affiliation option.
     */
    public function SaveInstituteAffiliation(Request $request)
    {
        $validated = $request->validate([
            'field_type' => 'required|in:affiliation_type,scope_of_affiliation,level_of_courses',
            'value' => 'required|string|max:255',
        ], [
            'field_type.required' => 'Please select a field.',
            'field_type.in' => 'Please select a valid field.',
            'value.required' => 'Please enter an option value.',
            'value.max' => 'Option value must be at most 255 characters.',
        ]);

        $entity = \App\Models\AffiliationEntity::create($validated);

        return response()->json([
            'status' => 200,
            'message' => 'Affiliation option added successfully.',
            'data' => $entity,
        ]);
    }

    /**
     * Delete a master affiliation option.
     */
    public function DeleteInstituteAffiliation($id)
    {
        $entity = \App\Models\AffiliationEntity::findOrFail($id);
        $fieldType = $entity->field_type;
        $value = $entity->value;
        $entity->delete();

        // Remove the same value from institutes that had it ticked, so certificates stay accurate
        \App\Models\InstituteAffiliation::where('field_type', $fieldType)
            ->where('value', $value)
            ->delete();

        return response()->json(['status' => 200, 'message' => 'Affiliation option deleted successfully.']);
    }

    // ─────────────────────────────────────────────────────────────────────────

    public function fetchByDepartmentwiseCourse(Request $request)
    {
        $validated = $request->validate(
            [
                "department" => "required|string",
            ],
            [
                "department.required" => "Please enter department",
            ],
        );

        $page = $request->input('page', 1);
        $perPage = 15;
        $search = trim((string) $request->input('search', ''));
        $fetchAll = $request->boolean('all');

        $query = CreateCourse::where("department", $validated["department"]);

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where("academic_course_name", "like", "%{$search}%")
                    ->orWhere("academic_course_short_name", "like", "%{$search}%")
                    ->orWhere("choose_eligibility", "like", "%{$search}%");
            });
        }

        // Return every course for the department (used by dropdowns that need
        // the complete list, e.g. Occupied/Seat Management).
        if ($fetchAll) {
            $courses = $query->orderBy('academic_course_name')->get();
            return response()->json([
                "status" => $courses->isEmpty() ? 404 : 200,
                "data" => $courses,
                "total" => $courses->count(),
            ]);
        }

        // Sort by duration (ascending): 1 Month → 3 Months → 6 Months → 1 Year →
        // 2 Years → 3 Years … (not alphabetical / created / updated). Duration
        // strings like "1 Month", "3 Years" or "1 Year 6 Months" are parsed into
        // a month-count sort key; unrecognised values are pushed to the end.
        // (Uses CAST/SUBSTRING_INDEX — MariaDB-compatible; REGEXP_SUBSTR's
        // signature differs between MySQL 8 and MariaDB.)
        $query->orderByRaw(
            "CASE " .
            "WHEN choose_duration LIKE '%year%' AND choose_duration LIKE '%month%' " .
            "  THEN CAST(choose_duration AS UNSIGNED) * 12 + CAST(SUBSTRING_INDEX(SUBSTRING_INDEX(choose_duration, ' ', -2), ' ', 1) AS UNSIGNED) " .
            "WHEN choose_duration LIKE '%year%' " .
            "  THEN CAST(choose_duration AS UNSIGNED) * 12 " .
            "WHEN choose_duration LIKE '%month%' " .
            "  THEN CAST(choose_duration AS UNSIGNED) " .
            "ELSE 999999 END ASC"
        )->orderBy('academic_course_name');

        $data = $query->paginate($perPage, ['*'], 'page', $page);

        if ($data->isEmpty()) {
            return response()->json([
                "status" => 404,
                "message" => "No courses found for the selected department.",
            ]);
        }

        return response()->json([
            "status" => 200,
            "data" => $data->items(),
            "current_page" => $data->currentPage(),
            "last_page" => $data->lastPage(),
            "per_page" => $data->perPage(),
            "total" => $data->total(),
        ]);
    }

    public function DeleteAcadmicCourse(Request $request)
    {
        try {
            $request->validate(
                [
                    "id" => "required|integer",
                ],
                [
                    "id.required" => "Please enter course id",
                ],
            );

            $course = CreateCourse::findOrFail($request->id);

            $course->delete();

            return response()->json([
                "status" => 200,
                "message" => "Course deleted successfully!",
            ]);
        } catch (ValidationException $e) {
            return response()->json([
                "status" => 422,
                "message" => $e->getMessage(),
                "errors" => $e->errors(),
            ]);
        } catch (ModelNotFoundException $e) {
            return response()->json([
                "status" => 404,
                "message" => "Course not found.",
            ]);
        } catch (Exception $e) {
            Log::error("Course deletion error: " . $e->getMessage());

            return response()->json([
                "status" => 500,
                "message" =>
                    "An unexpected error occurred while deleting the course.",
            ]);
        }
    }

    public function UpdateAcademicCourse(Request $request)
    {
        $this->trimCourseFields($request);

        $validated = $request->validate(
            [
                "id" => "required|integer",
                "department-name" => "required|string",
                "course-name" => "required|string|unique:create_courses,academic_course_name," . $request->id,
                "short-name" => "required|string|unique:create_courses,academic_course_short_name," . $request->id,
                "choose-eligibility" => "required|string",
                "choose-duration" => "required|string",
                "course-hours" => "nullable|numeric|min:1",
                "course-level" => "nullable|string|max:50",
                "choose-sem-or-year" => "required|string",
                "choose-sem-or-year-count" => "required|string",
                "academic-admission-fees" => "required|numeric",
                "academic-registration-fees" => "required|numeric",
                "academic-semoryearly-fees" => "required|numeric",
                "academic-total-fees" => "required|numeric",
            ],
            [
                "id.required" => "Please enter course id",
                "id.integer" => "Please enter valid course id",
                "department-name.required" => "Please enter department name",
                "department-name.string" =>
                    "Please enter valid department name",
                "course-name.required" => "Please enter course name",
                "course-name.string" => "Please enter valid course name",
                "course-name.unique" =>
                    "This course name already exists. Please use a different course name.",
                "short-name.required" => "Please enter short name",
                "short-name.string" => "Please enter valid short name",
                "short-name.unique" =>
                    "This course short name already exists. Please use a different short name.",
                "choose-eligibility.required" =>
                    "Please enter choose eligibility",
                "choose-eligibility.string" =>
                    "Please enter valid choose eligibility",
                "choose-duration.required" => "Please enter choose duration",
                "choose-duration.string" =>
                    "Please enter valid choose duration",
                "course-hours.numeric" => "Duration hours should be a number.",
                "course-hours.min" => "Duration hours should be at least 1.",
                "choose-sem-or-year.required" =>
                    "Please enter choose sem or year",
                "choose-sem-or-year.string" =>
                    "Please enter valid choose sem or year",
                "choose-sem-or-year-count.required" =>
                    "Please enter choose sem or year count",
                "choose-sem-or-year-count.string" =>
                    "Please enter valid choose sem or year count",
                "academic-admission-fees.required" =>
                    "Please enter academic admission fees",
                "academic-admission-fees.numeric" =>
                    "Please enter valid academic admission fees",
                "academic-registration-fees.required" =>
                    "Please enter academic registration fees",
                "academic-registration-fees.numeric" =>
                    "Please enter valid academic registration fees",
                "academic-semoryearly-fees.required" =>
                    "Please enter academic sem or year fees",
                "academic-semoryearly-fees.numeric" =>
                    "Please enter valid academic sem or year fees",
                "academic-total-fees.required" =>
                    "Please enter academic total fees",
                "academic-total-fees.numeric" =>
                    "Please enter valid academic total fees",
            ],
        );

        try {
            $course = CreateCourse::findOrFail($validated["id"]);

            $course->update([
                "choose_course" => $validated["department-name"],
                "academic_course_name" => $validated["course-name"],
                "academic_course_short_name" => $validated["short-name"],
                "choose_eligibility" => $validated["choose-eligibility"],
                "choose_duration" => $validated["choose-duration"],
                "course_hours" => $validated["course-hours"] ?? null,
                "course_level" => filled($validated["course-level"] ?? null) ? trim($validated["course-level"]) : null,
                "choose_sem_or_year" => $validated["choose-sem-or-year"],
                "choose_sem_or_year_count" =>
                    $validated["choose-sem-or-year-count"],
                "academic_admission_fees" =>
                    $validated["academic-admission-fees"],
                "academic_registration_fees" =>
                    $validated["academic-registration-fees"],
                "academic_semoryearly_fees" =>
                    $validated["academic-semoryearly-fees"],
                "academic_total_fees" => $validated["academic-total-fees"],
                "programme_overview" => $request->input("programme_overview"),
                "programme_objectives" => $request->input("programme_objectives"),
                "learning_outcomes" => $request->input("learning_outcomes"),
                "career_opportunities" => $request->input("career_opportunities"),
                "employment_sectors" => $request->input("employment_sectors"),
            ]);

            return response()->json([
                "status" => 200,
                "message" => "Course updated successfully!",
            ]);
        } catch (ModelNotFoundException $e) {
            return response()->json([
                "status" => 404,
                "message" => "Course not found.",
            ]);
        } catch (\Exception $e) {
            Log::error("Error updating course: " . $e->getMessage());

            return response()->json([
                "status" => 500,
                "message" => "An error occurred while updating the course.",
            ]);
        }
    }

    public function EditMarksheet(string $enrollmentno)
    {
        $data = StudentPersonalDetails::where(
            "applicant_enrollment_no",
            $enrollmentno,
        )->first();
        if (!$data) {
            $data = OnlineApplication::where(
                "online_applicant_enrollment_no",
                $enrollmentno,
            )->first();
        }
        if (!$data) { abort(404, 'Student not found.'); }
        $previousResult = $data->marksheets;
        if (!$data->course) { abort(404, 'Course information not found for this student.'); }
        $courses = $data->course
            ->syllabuses()
            ->orderBy("year")
            ->orderBy("semester")
            ->get()
            ->groupBy(function ($s) {
                return $s->semester ?: ($s->year ?: 'Final');
            });
        return view(
            "admindashboard.marksheet-edit-page",
            compact("data", "courses", "previousResult"),
        );
    }

    public function StudentIdCard($enrollmentno)
    {
        $StudentDetails = StudentPersonalDetails::where(
            "application_no",
            $enrollmentno,
        )->first();
        if (!$StudentDetails) {
            $StudentDetails = OnlineApplication::where(
                "online_applicant_applicstion_no",
                $enrollmentno,
            )->first();
        }
        return view("admindashboard.idCard", compact("StudentDetails"));
    }

    public function MarksheetEntry(Request $request)
    {
        $studentName = $request->input("edit-student-name");
        $fatherName = $request->input("edit-student-father-name");
        $enrollmentNo = $request->input("edit-student-enrollment-no");
        $courseName = $request->input("edit-student-course-name");
        $generalDate = $request->input("main-date-of-issue");
        $generalExamHeld = $request->input("main-exam-held");
        $studentType = StudentPersonalDetails::where('applicant_enrollment_no', $enrollmentNo)->exists() ? 'admin' : 'online';

        $syllabusYears = $request->input("syllabus_years", []);

        foreach ($syllabusYears as $semester) {
            $document = app(StudentDocumentService::class)->issue(
                $enrollmentNo, $studentType, 'marksheet', (string) $semester, 'MS'
            );
            $subjects = $request->input("edit-student-subject.$semester", []);
            $theoryMaxMarks = $request->input(
                "edit-student-theory-total-marks.$semester",
                [],
            );
            $practicalMaxMarks = $request->input(
                "edit-student-practical-total-marks.$semester",
                [],
            );
            $theoryMarks = $request->input(
                "edit-student-theory-marks.$semester",
                [],
            );
            $practicalMarks = $request->input(
                "edit-student-practical-marks.$semester",
                [],
            );
            $totalMarks = $request->input(
                "edit-student-total-marks.$semester",
                [],
            );
            $results = $request->input(
                "edit-student-result-marks.$semester",
                [],
            );
            $grades = $request->input("edit-student-grade-marks.$semester", []);
            $gradePoints = $request->input(
                "edit-student-grade-points.$semester",
                [],
            );
            $dateOfIssueBySem = $request->input(
                "edit-student-date-of-issue-by-year.$semester",
            );
            $examHeldBySem = $request->input(
                "edit-student-exam-held-by-year.$semester",
            );

            foreach ($subjects as $index => $subject) {
                if (empty($subject)) {
                    continue;
                }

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

                $existing = MarksheetSubmit::where(
                    "enrollment_no",
                    $enrollmentNo,
                )
                    ->where("syllabus_year", $semester)
                    ->where("subject_name", $subject)
                    ->first();

                $serialNo = $document->serial_no;
                $barCode = $document->barcode_value;

                MarksheetSubmit::updateOrCreate(
                    [
                        "enrollment_no" => $enrollmentNo,
                        "syllabus_year" => $semester,
                        "subject_name" => $subject,
                    ],
                    [
                        "student_name" => $studentName,
                        "father_name" => $fatherName,
                        "course_name" => $courseName,

                        "main_dateofissue" => $generalDate,
                        "main_examheld" => $generalExamHeld,

                        "theory_max_marks" => $theoryMaxMarks[$index] ?? null,
                        "practical_max_marks" =>
                            $practicalMaxMarks[$index] ?? null,
                        "theory_marks" => $theoryMarks[$index] ?? null,
                        "practical_marks" => $practicalMarks[$index] ?? null,
                        "total_marks" => $totalMarks[$index] ?? null,
                        "result" => $results[$index] ?? null,
                        "grade" => $grades[$index] ?? null,
                        "grade_point" => $gradePoints[$index] ?? null,

                        "exam_held_date" => $examHeldBySem,
                        "date_of_issue" => $dateOfIssueBySem,
                        "serial_no" => $serialNo,
                        "bar_code" => $barCode,
                    ],
                );
            }
        }

        return redirect()->back()->with("success", "Marks saved successfully!");
    }

    public function marksheet($enrollmentno)
    {
        $studentsprofile = StudentPersonalDetails::where(
            "applicant_enrollment_no",
            $enrollmentno,
        )->first();
        if (!$studentsprofile) {
            $studentsprofile = OnlineApplication::where(
                "online_applicant_enrollment_no",
                $enrollmentno,
            )->first();
        }
        if (!$studentsprofile) { abort(404, 'Student not found.'); }
        $students = $studentsprofile->marksheets;
        $groupedByYear = $students->groupBy("syllabus_year");
        if (!$studentsprofile->course) { abort(404, 'Course not found.'); }
        $course = $studentsprofile->course;
        $student = $students->first();
        $sign = AddSign::first();
        return view(
            "admindashboard.marksheet",
            compact(
                "groupedByYear",
                "student",
                "studentsprofile",
                "course",
                "sign",
            ),
        );
    }

    public function marksheetsecond($enrollmentno)
    {
        $studentsprofile = StudentPersonalDetails::where(
            "applicant_enrollment_no",
            $enrollmentno,
        )->first();
        if (!$studentsprofile) {
            $studentsprofile = OnlineApplication::where(
                "online_applicant_enrollment_no",
                $enrollmentno,
            )->first();
        }
        if (!$studentsprofile) { abort(404, 'Student not found.'); }
        $students = $studentsprofile->marksheets;
        $groupedByYear = $students->groupBy("syllabus_year");
        if (!$studentsprofile->course) { abort(404, 'Course not found.'); }
        $course = $studentsprofile->course;
        $student = $students->first();
        $sign = AddSign::first();
        return view(
            "admindashboard.marksheet-second-year",
            compact(
                "groupedByYear",
                "student",
                "studentsprofile",
                "course",
                "sign",
            ),
        );
    }

    public function marksheetthird($enrollmentno)
    {
        $studentsprofile = StudentPersonalDetails::where(
            "applicant_enrollment_no",
            $enrollmentno,
        )->first();
        if (!$studentsprofile) {
            $studentsprofile = OnlineApplication::where(
                "online_applicant_enrollment_no",
                $enrollmentno,
            )->first();
        }
        if (!$studentsprofile) { abort(404, 'Student not found.'); }
        $students = $studentsprofile->marksheets;
        $groupedByYear = $students->groupBy("syllabus_year");
        if (!$studentsprofile->course) { abort(404, 'Course not found.'); }
        $course = $studentsprofile->course;
        $student = $students->first();
        $sign = AddSign::first();
        return view(
            "admindashboard.marksheet-third-year",
            compact(
                "groupedByYear",
                "student",
                "studentsprofile",
                "course",
                "sign",
            ),
        );
    }

    public function marksheetfourth($enrollmentno)
    {
        $studentsprofile = StudentPersonalDetails::where(
            "applicant_enrollment_no",
            $enrollmentno,
        )->first();
        if (!$studentsprofile) {
            $studentsprofile = OnlineApplication::where(
                "online_applicant_enrollment_no",
                $enrollmentno,
            )->first();
        }
        if (!$studentsprofile) { abort(404, 'Student not found.'); }
        $students = $studentsprofile->marksheets;
        $groupedByYear = $students->groupBy("syllabus_year");
        if (!$studentsprofile->course) { abort(404, 'Course not found.'); }
        $course = $studentsprofile->course;
        $student = $students->first();
        $sign = AddSign::first();
        return view(
            "admindashboard.marksheet-fourth-year",
            compact(
                "groupedByYear",
                "student",
                "studentsprofile",
                "course",
                "sign",
            ),
        );
    }

    public function AddSignature(Request $request)
    {
        try {
            $request->validate(
                [
                    "examination-controller" =>
                        "nullable|image|mimes:png|max:200",
                    "prepared-by" => "nullable|image|mimes:png|max:200",
                    "checked-by" => "nullable|image|mimes:png|max:200",
                    "verified-by" => "nullable|image|mimes:png|max:200",
                    "director-academics" => "nullable|image|mimes:png|max:200",
                    "stamp-pic" => "nullable|image|mimes:png|max:500",
                ],
                [
                    "examination-controller.image" =>
                        "The Examination Controller signature must be a valid image file.",
                    "examination-controller.mimes" =>
                        "The Examination Controller signature must be a PNG file.",
                    "examination-controller.max" =>
                        "The Examination Controller signature must be 200KB or smaller.",
                    "prepared-by.image" =>
                        "The Prepared By signature must be a valid image file.",
                    "prepared-by.mimes" =>
                        "The Prepared By signature must be a PNG file.",
                    "prepared-by.max" =>
                        "The Prepared By signature must be 200KB or smaller.",
                    "checked-by.image" =>
                        "The Checked By signature must be a valid image file.",
                    "checked-by.mimes" =>
                        "The Checked By signature must be a PNG file.",
                    "checked-by.max" =>
                        "The Checked By signature must be 200KB or smaller.",
                    "verified-by.image" =>
                        "The Verified By signature must be a valid image file.",
                    "verified-by.mimes" =>
                        "The Verified By signature must be a PNG file.",
                    "verified-by.max" =>
                        "The Verified By signature must be 200KB or smaller.",
                    "director-academics.image" =>
                        "The Director (Academics) signature must be a valid image file.",
                    "director-academics.mimes" =>
                        "The Director (Academics) signature must be a PNG file.",
                    "director-academics.max" =>
                        "The Director (Academics) signature must be 200KB or smaller.",
                    "stamp-pic.image" =>
                        "The Stamp picture must be a valid image file.",
                    "stamp-pic.mimes" =>
                        "The Stamp picture must be a PNG file.",
                    "stamp-pic.max" =>
                        "The Stamp picture must be 500KB or smaller.",
                ],
            );
        } catch (ValidationException $e) {
            return response()->json(
                [
                    "status" => 422,
                    "message" =>
                        "Please fix the highlighted signature upload errors.",
                    "errors" => $e->errors(),
                ],
                422,
            );
        }

        // Always send ALL columns so the NOT NULL fields (examination_controller,
        // prepared_by, checked_by) are never missing on the first INSERT.
        // Existing values are preserved so an update does not wipe signatures
        // that were not re-uploaded in this request.
        $existing = AddSign::find(1);
        $matchData = [
            "examination_controller" => $existing->examination_controller ?? '',
            "prepared_by"            => $existing->prepared_by ?? '',
            "checked_by"             => $existing->checked_by ?? '',
            "verified_by"            => $existing->verified_by ?? '',
            "director_academics"     => $existing->director_academics ?? '',
            "stamp_pic"              => $existing->stamp_pic ?? '',
        ];

        if ($request->hasFile("examination-controller")) {
            $matchData["examination_controller"] = $request
                ->file("examination-controller")
                ->store("admindetails", "public");
        }
        if ($request->hasFile("prepared-by")) {
            $matchData["prepared_by"] = $request
                ->file("prepared-by")
                ->store("admindetails", "public");
        }
        if ($request->hasFile("checked-by")) {
            $matchData["checked_by"] = $request
                ->file("checked-by")
                ->store("admindetails", "public");
        }
        if ($request->hasFile("verified-by")) {
            $matchData["verified_by"] = $request
                ->file("verified-by")
                ->store("admindetails", "public");
        }
        if ($request->hasFile("director-academics")) {
            $matchData["director_academics"] = $request
                ->file("director-academics")
                ->store("admindetails", "public");
        }
        if ($request->hasFile("stamp-pic")) {
            $matchData["stamp_pic"] = $request
                ->file("stamp-pic")
                ->store("admindetails", "public");
        }

        $result = AddSign::updateOrCreate(["id" => 1], $matchData);

        if ($result) {
            // Return fresh sign data so the frontend can update the table without page reload
            $fresh = AddSign::first();
            return response()->json([
                "status" => 200,
                "message" => "Signature Stored Successfully",
                "data" => $fresh ? $fresh->toArray() : null,
            ]);
        } else {
            return response()->json(
                [
                    "status" => 500,
                    "message" =>
                        "We could not save the signatures. Please try again.",
                ],
                500,
            );
        }
    }

    public function AdminPasschange()
    {
        return view("admindashboard.password-change");
    }

    public function AdminPasswordSave(Request $request)
    {
        $request->validate(
            [
                "admin-email-id" => "required|email",
                "admin-password" => "required",
            ],
            [
                "admin-email-id.required" => "Please enter Admin Email ID",
                "admin-email-id.email" => "Please enter valid email address",
                "admin-password.required" => "Please enter Admin Password",
            ],
        );

        $admin = Auth::guard("admin")->user();
        if (!$admin) {
            return back()->with("error", "Admin not found!");
        }

        $admin->adminemail = $request->input("admin-email-id");
        $admin->password = bcrypt($request->input("admin-password"));
        $admin->save();

        return back()->with("success", "Password Changed Successfully");
    }

    public function OldStudentAdmission(Request $request)
    {
        // Seat check — this does NOT stop the admin from filling the form. A batch
        // whose seat was never created in Academics → Old → Occupied, or whose
        // seats are all occupied, is saved as PENDING instead of approved; the
        // seat is checked again when the admin approves it (ApproveOldStudentAdmission).
        $seatState = SeatAvailabilityService::resolve(
            SeatAvailabilityService::OLD_STUDENT,
            $request->input('old-course'),
            $request->input('old-session'),
            $request->input('old-months')
        );

        $request->validate(
            [
                "old-name" => "required|regex:/^[A-Za-z\\s.\'-]+$/u",
                "old-fathername" => "required|regex:/^[A-Za-z\\s.\'-]+$/u",
                "old-mothername" => "required|regex:/^[A-Za-z\\s.\'-]+$/u",
                "old-email" => "required|email",
                "old-mobile-number" => "required|digits:10",
                "old-aadhaar-no" => "required|digits:12",
                "old-caste" => "required",
                "old-gender" => "required",
                "old-religion" => "required",
                "old-physicallychallenged" => "required",
                "old-blood-grp" => "required",
                "old-course-department" => "required",
                "old-course" => "required",
                "old-course-duration" => "nullable",
                "old-session" => "required",
                "old-months" => "required",
                "year" => "required",
                "old-nationality" => "required",
                "old-centre" => "required",
                "old-dob" => "required|date",
                "old-profile-img" => "required|mimes:jpg,jpeg,png,gif|max:300",
                "old-aadhaar-img" => "required|mimes:pdf",
                "old-category-document" =>
                    "required_unless:old-caste,Unreversed|mimes:pdf|max:300",
                "old-disability-document" =>
                    "required_if:old-physicallychallenged,Yes|mimes:pdf|max:300",
                "old-village" => "required",
                "old-post" => "required",
                "old-city" => "required",
                "old-district" => "required",
                "old-zip" => "required|digits:6",
                "old-state" => "required",
                "old-class-tenschoolorinstitution" => "nullable",
                "old-class-tenboardorcouncil" => "nullable",
                "old-class-tenfullmarks" => "nullable",
                "old-class-tenmarksobtained" => "nullable",
                "old-class-tensupporteddocument" => "nullable|mimes:pdf",
                "old-class-professionalinstitution" => "nullable",
                "old-class-professionalboard" => "nullable",
                "old-class-professionalfullmarks" => "nullable",
                "old-class-professionalmarksobtained" => "nullable",
                "old-class-professionalsupporteddocument" =>
                    "nullable|mimes:pdf",
                "old-class-twschoolinstitution" => "nullable",
                "old-class-twboardorcouncil" => "nullable",
                "old-class-twfullmarks" => "nullable",
                "old-class-twmarksobtained" => "nullable",
                "old-class-twsupporteddocument" => "nullable|mimes:pdf",
            ],
            [
                "old-name.required" => "Please Enter Students Name",
                "old-name.regex" => "Student name should contain only letters and spaces",
                "old-fathername.required" =>
                    "Please Enter Students Father Name",
                "old-fathername.regex" => "Father name should contain only letters and spaces",
                "old-mothername.required" =>
                    "Please Enter Students Mother Name",
                "old-mothername.regex" => "Mother name should contain only letters and spaces",
                "old-email.required" => "Please Enter Students Email",
                "old-email.email" => "Please Enter Valid Email",
                "old-mobile-number.required" =>
                    "Please Enter Students Mobile Number",
                "old-mobile-number.digits" =>
                    "Please Enter 10 Digit Mobile Number",
                "old-aadhaar-no.required" => "Please Enter Aadhaar Number",
                "old-aadhaar-no.digits" =>
                    "Please Enter 12 Digit Aadhaar Number",
                "old-caste.required" => "Please Select Students Caste",
                "old-gender.required" => "Please Select Students Gender",
                "old-religion.required" => "Please Select Students Religion",
                "old-physicallychallenged.required" =>
                    "Please Select Students Physically Challenged",
                "old-blood-grp.required" =>
                    "Please Select Students Blood Group",
                "old-course-department.required" =>
                    "Please Select Students Course Department",
                "old-course.required" => "Please Select Students Course",
                "old-session.required" => "Please Select Students Session",
                "old-months.required" => "Please Select Students Months",
                "old-nationality.required" =>
                    "Please Select Students Nationality",
                "old-centre.required" => "Please Select Students Centre",
                "old-dob.required" => "Please Enter Students Date of Birth",
                "old-dob.date" => "Please Enter Valid Date of Birth",
                "old-profile-img.required" =>
                    "Please Upload Students Profile Image",
                "old-profile-img.mimes" => "Please Upload Only Image File",
                "old-profile-img.max" => "Profile image must be less than 300KB",
                "old-aadhaar-img.required" =>
                    "Please Upload Students Aadhaar Image",
                "old-aadhaar-img.mimes" => "Please Upload Only PDF File",
                "old-village.required" => "Please Enter Students Village",
                "old-post.required" => "Please Enter Students Post",
                "old-city.required" => "Please Enter Students City",
                "old-district.required" => "Please Enter Students District",
                "old-zip.required" => "Please Enter Students Zip",
                "old-zip.digits" => "Pin code must be 6 digits long.",
                "old-state.required" => "Please Enter Students State",
            ],
        );

        // Class 10th mandatory + all-or-nothing 12th/professional sections (shared rule)
        if ($academicError = $this->validateAdmissionAcademicDetails($request, "old")) {
            return response()->json($academicError, 422);
        }

        // Minimum age validation: student must be at least 16 years old
        $dob = $request["old-dob"];
        if ($dob) {
            $dobDate = \Carbon\Carbon::parse($dob);
            $age = $dobDate->diffInYears(now());
            if ($age < 16) {
                return response()->json([
                    "status" => 422,
                    "message" => "Student must be at least 16 years old. Current age: " . $age . " years.",
                    "errors" => ["old-dob" => ["Student must be at least 16 years old."]],
                ], 422);
            }
        }

        $duplicate = $this->findDuplicateAadhaarAdmission(
            $request["old-aadhaar-no"],
            $request["old-course"],
            $request["old-session"],
            $request["old-months"]
        );
        if ($duplicate) {
            return response()->json([
                "status" => 422,
                "message" => "A student with this Aadhaar number has already taken admission in this course.",
                "errors" => ["old-aadhaar-no" => ["A student with this Aadhaar number has already taken admission in this course."]],
            ], 422);
        }

        $matchData = [
            "old_name" => $request["old-name"],
            "old_fathername" => $request["old-fathername"],
            "old_mothername" => $request["old-mothername"],
            "old_email" => $request["old-email"],
            "old_mobile_number" => $request["old-mobile-number"],
            "old_aadhaar_no" => $request["old-aadhaar-no"],
            "old_caste" => $request["old-caste"],
            "old_gender" => $request["old-gender"],
            "old_religion" => $request["old-religion"],
            "old_physicallychallenged" => $request["old-physicallychallenged"],
            "old_blood_grp" => $request["old-blood-grp"],
            "old_course_department" => $request["old-course-department"],
            "old_course" => $request["old-course"],
            "old_duration" => $request["old-course-duration"] ?? null,
            "old_session" => $request["old-session"],
            "old_months" => $request["old-months"],
            "year" => $request["year"] ?? null,
            "old_nationality" => $request["old-nationality"],
            "old_centre" => $request["old-centre"],
            "old_dob" => $request["old-dob"],
            "old_village" => $request["old-village"],
            "old_post" => $request["old-post"],
            "old_city" => $request["old-city"],
            "old_district" => $request["old-district"],
            "old_zip" => $request["old-zip"],
            "old_state" => $request["old-state"],
            "old_class_tenschoolorinstitution" =>
                $request["old-class-tenschoolorinstitution"],
            "old_class_tenboardorcouncil" =>
                $request["old-class-tenboardorcouncil"],
            "old_class_tenfullmarks" => $request["old-class-tenfullmarks"],
            "old_class_tenmarksobtained" =>
                $request["old-class-tenmarksobtained"],
            "old_class_professionalinstitution" =>
                $request["old-class-professionalinstitution"],
            "old_class_professionalboard" =>
                $request["old-class-professionalboard"],
            "old_class_professionalfullmarks" =>
                $request["old-class-professionalfullmarks"],
            "old_class_professionalmarksobtained" =>
                $request["old-class-professionalmarksobtained"],
            "bar_code" => $this->uniqueBarCode(),
            "serial_no" => $this->uniqueSerialNo(),
            "application_no" => $this->uniqueApplicationNo(),
            "password" => $this->generateStrongPassword(8),
            "enrollment_no" => null,  // Enrollment generated only when approved
            "old_class_twschoolinstitution" =>
                $request["old-class-twschoolinstitution"],
            "old_class_twboardorcouncil" =>
                $request["old-class-twboardorcouncil"],
            "old_class_twfullmarks" => $request["old-class-twfullmarks"],
            "old_class_twmarksobtained" =>
                $request["old-class-twmarksobtained"],
        ];

        if ($request->hasFile("old-profile-img")) {
            $matchData["old_profile_img"] = $request
                ->file("old-profile-img")
                ->store("studentdetails", "public");
        }

        if ($request->hasFile("old-aadhaar-img")) {
            $matchData["old_aadhaar_img"] = $request
                ->file("old-aadhaar-img")
                ->store("studentdetails", "public");
        }

        if ($request->hasFile("old-category-document")) {
            $matchData["category_document"] = $request
                ->file("old-category-document")
                ->store("studentdetails", "public");
        }

        if ($request->hasFile("old-disability-document")) {
            $matchData["disability_document"] = $request
                ->file("old-disability-document")
                ->store("studentdetails", "public");
        }

        if ($request->hasFile("old-class-tensupporteddocument")) {
            $matchData["old_class_tensupporteddocument"] = $request
                ->file("old-class-tensupporteddocument")
                ->store("studentdetails", "public");
        }

        if ($request->hasFile("old-class-professionalsupporteddocument")) {
            $matchData["old_class_professionalsupporteddocument"] = $request
                ->file("old-class-professionalsupporteddocument")
                ->store("studentdetails", "public");
        }

        if ($request->hasFile("old-class-twsupporteddocument")) {
            $matchData["old_class_twsupporteddocument"] = $request
                ->file("old-class-twsupporteddocument")
                ->store("studentdetails", "public");
        }

        // The admin applies for the student on behalf of an institute — the course
        // amount is cut from the institute's wallet. No payment section in the form.
        //   • Seat free + sufficient balance → directly approved + wallet debit
        //   • Seats full / seat not created / insufficient balance → saved as PENDING
        //     with the reason shown to the admin
        // (The record is saved in every case so it can be approved later.)
        $institute = \App\Models\AddInstitute::where('institute_name', $matchData['old_centre'])->first();
        $courseFees = $institute
            ? \App\Models\OldCenterFee::resolveForAdmission($institute, $matchData['old_course'], $matchData['old_duration'] ?? null)
            : 0;

        $seatWarning = null;
        if (! $seatState['configured']) {
            $seatWarning = 'No seat is created for this course batch. Create the seat in Academics → Old → Occupied, then approve this application from the pending tab.';
        } elseif (! empty($seatState['full'])) {
            $seatWarning = 'All ' . $seatState['total'] . ' seat(s) of this course batch are already occupied. Increase the seat limit, then approve this application from the pending tab.';
        }

        $walletWarning = null;
        $walletService = new \App\Services\WalletService();

        if ($institute && $courseFees > 0 && !$walletService->hasSufficientBalance($institute->id, $courseFees)) {
            $currentBalance = $walletService->getOrCreateWallet($institute->id)->balance;
            $walletWarning = "Institute wallet has insufficient balance: ₹{$currentBalance} available, ₹{$courseFees} required. Please ask the institute to top-up, then approve from the pending tab.";
        }

        if ($seatWarning || $walletWarning) {
            // Pending applications consume no seat: the seat is checked again on approval.
            $matchData['status'] = 'pending';
        } else {
            $matchData['status'] = 'approved';
            $matchData['enrollment_no'] = $this->oldStudentEnrollmentNumber($request['old-session'] ?? null, $request['year'] ?? null);
        }

        try {
            $result = DB::transaction(function () use ($matchData, $institute, $courseFees, $walletService) {
                $student = OldStudentfromInstituteNew::create($matchData);

                // Only debit when the admission is approved (insufficient balance → saved pending, no cut)
                if (($matchData['status'] ?? '') === 'approved' && $institute && $courseFees > 0) {
                    $walletService->debit(
                        $institute->id,
                        $courseFees,
                        'old_student_admission_admin',
                        $student->enrollment_no ?: $student->application_no,
                        'admin',
                        Auth::guard('admin')->id(),
                    );
                }

                return $student;
            });
        } catch (\App\Exceptions\InsufficientWalletBalanceException $e) {
            $currentBalance = $institute ? $walletService->getOrCreateWallet($institute->id)->balance : 0;
            return response()->json([
                "status" => 422,
                "message" => "Application could not be approved: institute wallet has insufficient balance. Current: ₹{$currentBalance}, Required: ₹{$courseFees}. Please top-up first.",
            ], 422);
        }

        if ($result) {
            if ($seatWarning || $walletWarning) {
                return response()->json([
                    "status" => 200,
                    "message" => "Student data saved as PENDING (not approved). "
                        . trim($seatWarning . ' ' . $walletWarning),
                    "seat_warning" => (bool) $seatWarning,
                    "wallet_warning" => (bool) $walletWarning,
                ]);
            }

            return response()->json([
                "status" => 200,
                "message" => "Student Data Successfully Added and Approved",
                "seat_warning" => false,
                "wallet_warning" => false,
            ]);
        } else {
            return response()->json([
                "status" => 500,
                "message" => "Something went wrong!",
            ]);
        }
    }

    /**
     * Fee preview for the ADMIN old-student admission form — shows the old center
     * fee tier allotted to the selected institute (old_center_fee_type → old_center_fees).
     */
    public function ResolveOldFeeAdmin(Request $request)
    {
        $request->validate([
            'course'   => 'required|string',
            'centre'   => 'nullable|string',
            'duration' => 'nullable|string',
        ]);

        $institute = $request->centre
            ? \App\Models\AddInstitute::where('institute_name', $request->centre)->first()
            : null;

        if (!$institute) {
            return response()->json([
                'status'        => 200,
                'fee'           => 0,
                'fee_label'     => 'Select an institute to see the allotted fee',
                'has_center_fee' => false,
            ]);
        }

        $info = \App\Models\OldCenterFee::resolveInfo($institute, $request->course, $request->duration ?? null);

        return response()->json([
            'status'        => 200,
            'fee'           => $info['fee'],
            'fee_label'     => $info['fee_label'],
            'has_center_fee' => $info['has_center_fee'],
        ]);
    }

    public function certificate($enrollmentno)
    {
        $studentPersonalDetails = StudentPersonalDetails::where(
            "applicant_enrollment_no",
            $enrollmentno,
        )->first();
        if (!$studentPersonalDetails) {
            $studentPersonalDetails = OnlineApplication::where(
                "online_applicant_enrollment_no",
                $enrollmentno,
            )->first();
        }
        if (!$studentPersonalDetails) { abort(404, 'Student not found.'); }
        if (!$studentPersonalDetails->course) { abort(404, 'Course not found.'); }
        // The certificate reflects the FINAL marksheet (its serial_no,
        // main_examheld and main_dateofissue), NOT whichever row came first out
        // of the DB — the marksheets relation has no ordering, and a student
        // with 2+ marksheets each carries its own date of issue. New-student
        // marksheets label the final year "Final" (highest rank); numbered
        // years sort by number; "General" ranks lowest. Falls back to the
        // first row only when nothing ranks.
        $marksheets = $studentPersonalDetails->marksheets;
        $studentDetails = $marksheets
            ->sortBy(fn ($m) => strtolower(trim((string) $m->syllabus_year)) === 'final'
                ? PHP_INT_MAX
                : $this->oldMarksheetYearNumber($m->syllabus_year))
            ->last() ?: $marksheets->first();
        $sign = AddSign::first();
        $dates = $studentDetails;
        return view(
            "admindashboard.certificate",
            compact(
                "studentDetails",
                "studentPersonalDetails",
                "sign",
                "dates",
            ),
        );
    }

    public function EditOldMarksheet(string $enrollmentno)
    {
        $data = OldStudentfromNew::where(
            "enrollment_no",
            $enrollmentno,
        )->first();
        if (!$data) {
            $data = OldStudentfromInstituteNew::where(
                "enrollment_no",
                $enrollmentno,
            )->first();
        }
        if (!$data) { abort(404, 'Student not found.'); }
        $previousResult = $data->marksheets;
        if (!$data->course) { abort(404, 'Course information not found for this student.'); }
        $courses = $data->course
            ->syllabuses()
            ->orderBy("year")
            ->orderBy("semester")
            ->get()
            ->groupBy(function ($s) {
                return $s->semester ?: ($s->year ?: 'Final');
            });
        return view(
            "admindashboard.old-marksheet-edit-page",
            compact("data", "courses", "previousResult"),
        );
    }

    public function OldMarksheetEntry(Request $request)
    {
        $studentName = $request->input("edit-student-name");
        $fatherName = $request->input("edit-student-father-name");
        $enrollmentNo = $request->input("edit-student-enrollment-no");
        $courseName = $request->input("edit-student-course-name");
        $generalDate = $request->input("main-date-of-issue");
        $generalExamHeld = $request->input("main-exam-held");

        $syllabusYears = $request->input("syllabus_years", []);

        foreach ($syllabusYears as $semester) {
            $subjects = $request->input("edit-student-subject.$semester", []);
            $theoryMaxMarks = $request->input(
                "edit-student-theory-total-marks.$semester",
                [],
            );
            $practicalMaxMarks = $request->input(
                "edit-student-practical-total-marks.$semester",
                [],
            );
            $theoryMarks = $request->input(
                "edit-student-theory-marks.$semester",
                [],
            );
            $practicalMarks = $request->input(
                "edit-student-practical-marks.$semester",
                [],
            );
            $totalMarks = $request->input(
                "edit-student-total-marks.$semester",
                [],
            );
            $results = $request->input(
                "edit-student-result-marks.$semester",
                [],
            );
            $grades = $request->input("edit-student-grade-marks.$semester", []);
            $gradePoints = $request->input(
                "edit-student-grade-points.$semester",
                [],
            );
            $dateOfIssueBySem = $request->input(
                "edit-student-date-of-issue-by-year.$semester",
            );
            $examHeldBySem = $request->input(
                "edit-student-exam-held-by-year.$semester",
            );

            // One serial + one barcode per semester marksheet, shared by every subject row
            // (same behaviour as the modern flow). Generated/kept stable per student.
            [$serialNo, $barCode] = app(OldMarksheetNumberService::class)->resolve($enrollmentNo, $semester);

            // Subject name => subject_code lookup from the old syllabus table
            // so every saved mark row carries its subject code.
            $subjectCodeMap = [];
            if ($courseName) {
                $subjectCodeMap = ClgSubjectOld::forCourse($courseName, ClgSubjectOld::studentDurationOld($enrollmentNo))
                    ->where('deleted', 0)
                    ->whereNotNull('subject_code')
                    ->where('subject_code', '!=', '')
                    ->pluck('subject_code', 'subject')
                    ->toArray();
            }

            foreach ($subjects as $index => $subject) {
                if (empty($subject)) {
                    continue;
                }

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

                OldMarksheetSubmit::updateOrCreate(
                    [
                        "enrollment_no" => $enrollmentNo,
                        "syllabus_year" => $semester,
                        "subject_name" => $subject,
                    ],
                    [
                        "student_name" => $studentName,
                        "father_name" => $fatherName,
                        "course_name" => $courseName,
                        "subject_code" => $subjectCodeMap[$subject] ?? null,

                        "main_dateofissue" => $generalDate,
                        "main_examheld" => $generalExamHeld,

                        "theory_max_marks" => $theoryMaxMarks[$index] ?? null,
                        "practical_max_marks" =>
                            $practicalMaxMarks[$index] ?? null,
                        "theory_marks" => $theoryMarks[$index] ?? null,
                        "practical_marks" => $practicalMarks[$index] ?? null,
                        "total_marks" => $totalMarks[$index] ?? null,
                        "result" => $results[$index] ?? null,
                        "grade" => $grades[$index] ?? null,
                        "grade_point" => $gradePoints[$index] ?? null,

                        "exam_held_date" => $examHeldBySem,
                        "date_of_issue" => $dateOfIssueBySem,
                        "serial_no" => $serialNo,

                        "bar_code" => $barCode,
                    ],
                );
            }
        }

        return redirect()->back()->with("success", "Marks saved successfully!");
    }

    public function Oldmarksheet($enrollmentno)
    {
        $studentsprofile = OldStudentfromNew::where(
            "enrollment_no",
            $enrollmentno,
        )->first();
        if (!$studentsprofile) {
            $studentsprofile = OldStudentfromInstituteNew::where(
                "enrollment_no",
                $enrollmentno,
            )->first();
        }
        if (!$studentsprofile) { abort(404, 'Student not found.'); }
        $students = $studentsprofile->marksheets;
        $groupedByYear = $students->groupBy("syllabus_year");
        if (!$studentsprofile->course) { abort(404, 'Course not found.'); }
        $course = $studentsprofile->course;
        // Centre/School Code: the student's institute's ORIGINAL legacy centre
        // code (e.g. SMEG EDULABS → RAHSC/KL/101), never its current code.
        $institutecode = \App\Services\OldStudentDocumentService::centreCodeFor($studentsprofile->old_centre);
        $student = $students->first();
        $sign = AddSign::first();
        return view(
            "admindashboard.old-marksheet-first",
            compact(
                "groupedByYear",
                "student",
                "studentsprofile",
                "course",
                "sign",
                "institutecode",
            ),
        );
    }

    public function Oldmarksheetsecond($enrollmentno)
    {
        $studentsprofile = OldStudentfromNew::where(
            "enrollment_no",
            $enrollmentno,
        )->first();
        if (!$studentsprofile) {
            $studentsprofile = OldStudentfromInstituteNew::where(
                "enrollment_no",
                $enrollmentno,
            )->first();
        }
        if (!$studentsprofile) { abort(404, 'Student not found.'); }
        $students = $studentsprofile->marksheets;
        $groupedByYear = $students->groupBy("syllabus_year");
        if (!$studentsprofile->course) { abort(404, 'Course not found.'); }
        $course = $studentsprofile->course;
        // Centre/School Code: the student's institute's ORIGINAL legacy centre
        // code (e.g. SMEG EDULABS → RAHSC/KL/101), never its current code.
        $institutecode = \App\Services\OldStudentDocumentService::centreCodeFor($studentsprofile->old_centre);
        $student = $students->first();
        $sign = AddSign::first();
        return view(
            "admindashboard.old-marksheet-second",
            compact(
                "groupedByYear",
                "student",
                "studentsprofile",
                "course",
                "sign",
                "institutecode",
            ),
        );
    }

    public function Oldmarksheetthird($enrollmentno)
    {
        $studentsprofile = OldStudentfromNew::where(
            "enrollment_no",
            $enrollmentno,
        )->first();
        if (!$studentsprofile) {
            $studentsprofile = OldStudentfromInstituteNew::where(
                "enrollment_no",
                $enrollmentno,
            )->first();
        }
        if (!$studentsprofile) { abort(404, 'Student not found.'); }
        $students = $studentsprofile->marksheets;
        $groupedByYear = $students->groupBy("syllabus_year");
        if (!$studentsprofile->course) { abort(404, 'Course not found.'); }
        $course = $studentsprofile->course;
        // Centre/School Code: the student's institute's ORIGINAL legacy centre
        // code (e.g. SMEG EDULABS → RAHSC/KL/101), never its current code.
        $institutecode = \App\Services\OldStudentDocumentService::centreCodeFor($studentsprofile->old_centre);
        $student = $students->first();
        $sign = AddSign::first();
        return view(
            "admindashboard.old-marksheet-first",
            compact(
                "groupedByYear",
                "student",
                "studentsprofile",
                "course",
                "sign",
                "institutecode",
            ),
        );
    }

    public function Oldmarksheetfourth($enrollmentno)
    {
        $studentsprofile = OldStudentfromNew::where(
            "enrollment_no",
            $enrollmentno,
        )->first();
        if (!$studentsprofile) {
            $studentsprofile = OldStudentfromInstituteNew::where(
                "enrollment_no",
                $enrollmentno,
            )->first();
        }
        if (!$studentsprofile) { abort(404, 'Student not found.'); }
        $students = $studentsprofile->marksheets;
        $groupedByYear = $students->groupBy("syllabus_year");
        if (!$studentsprofile->course) { abort(404, 'Course not found.'); }
        $course = $studentsprofile->course;
        // Centre/School Code: the student's institute's ORIGINAL legacy centre
        // code (e.g. SMEG EDULABS → RAHSC/KL/101), never its current code.
        $institutecode = \App\Services\OldStudentDocumentService::centreCodeFor($studentsprofile->old_centre);
        $student = $students->first();
        $sign = AddSign::first();
        return view(
            "admindashboard.old-marksheet-first",
            compact(
                "groupedByYear",
                "student",
                "studentsprofile",
                "course",
                "sign",
                "institutecode",
            ),
        );
    }

    public function OldCertificate($enrollmentno)
    {
        $student = OldStudentfromNew::where(
            "enrollment_no",
            $enrollmentno,
        )->first();
        if (!$student) {
            $student = OldStudentfromInstituteNew::where(
                "enrollment_no",
                $enrollmentno,
            )->first();
        }
        if (!$student) {
            abort(404, 'Student not found.');
        }
        $sign = AddSign::first();
        $marksheets = $student->marksheets;
        // The certificate reflects the FINAL marksheet (highest syllabus year):
        // a student with a Dec-2020 and a Dec-2021 marksheet shows the Dec-2021
        // exam month + its date of issue, not the 1st-year ones.
        $lastMarksheet = $marksheets
            ->sortBy(fn ($m) => $this->oldMarksheetYearNumber($m->syllabus_year))
            ->last();
        $course = $student->course;
        $institute = $student->institute;

        // Overall grade across every marksheet row (same mapping as marksheet views).
        $grade = 'N/A';
        $totalFull = 0;
        $totalObtained = 0;
        foreach ($marksheets as $m) {
            $totalFull += (int) ($m->theory_max_marks ?? 0) + (int) ($m->practical_max_marks ?? 0);
            $totalObtained += (int) ($m->theory_marks ?? 0) + (int) ($m->practical_marks ?? 0);
        }
        if ($totalFull > 0) {
            $pct = round(($totalObtained / $totalFull) * 100, 2);
            $grade = 'F';
            if ($pct >= 90) {
                $grade = 'A+';
            } elseif ($pct >= 80) {
                $grade = 'A';
            } elseif ($pct >= 70) {
                $grade = 'B+';
            } elseif ($pct >= 60) {
                $grade = 'B';
            } elseif ($pct >= 50) {
                $grade = 'C';
            }
        }

        // Legacy certificate identity (owner decision): clg_admission_old stores
        // its own certificate fields per student — certificate_serial_no
        // ("5KOFG"-style SR. NO.), certificate_barcode_serial_no,
        // certificate_date, certificate_exam — distinct from the marksheet
        // serials. The certificate prints those when present; marksheet values
        // remain the fallback for students the legacy system never certificated.
        $legacyAdmission = !empty($student->legacy_clg_admission_id)
            ? \App\Models\ClgAdmissionOld::find($student->legacy_clg_admission_id)
            : null;
        $certSerial = $student->certificate_serial_no
            ?: $legacyAdmission?->certificate_serial_no
            ?: '';
        $certBarcode = $student->certificate_barcode
            ?: $legacyAdmission?->certificate_barcode_serial_no
            ?: '';
        $certExam = $legacyAdmission?->certificate_exam ?: '';
        $certIssueDate = $legacyAdmission?->certificate_date ?: '';

        // Exam month: legacy certificate's own exam date wins (e.g. Joseph's
        // certificate says Dec 2022 while his last marksheet says Jan 2022),
        // otherwise the final year's "main_examheld", else its exam_held_date.
        $examMonth = $certExam
            ? \Carbon\Carbon::parse($certExam)->format('F Y')
            : ($lastMarksheet?->main_examheld ?: $lastMarksheet?->exam_held_date);

        // Date of issue: legacy certificate_date wins, then the final marksheet
        // main_dateofissue -> date_of_issue -> highest-year semester
        // date_of_issue/date_of_publication -> latest approved_at.
        $issueDate = $lastMarksheet?->main_dateofissue ?: $lastMarksheet?->date_of_issue;
        if (!$issueDate && method_exists($student, 'semesterStatuses')) {
            $semStatuses = $student->semesterStatuses;
            $issueDate = $semStatuses
                ->sortByDesc(fn ($s) => $this->oldMarksheetYearNumber($s->syllabus_year))
                ->pluck('date_of_issue')->filter()->first()
                ?: $semStatuses->pluck('date_of_publication')->filter()->first()
                ?: $semStatuses->max('approved_at');
        }
        $issueDate = $certIssueDate ?: $issueDate;

        // Build the same data shape the RAHSC certificate blade expects, so the
        // old-student certificate reuses that exact blade design.
        //
        // Duration: old students' courses live in the OLD academic module
        // (clg_skill_development.duration, e.g. "3 Months"), NOT in create_courses
        // (the NEW module). The course() relationship resolves against
        // create_courses and returns null for old-batch courses, which left the
        // certificate duration empty. Mirror the old-view certificate behaviour:
        // read the duration from the old academic course record first, and fall
        // back to the new-module choose_duration only when no old record exists.
        $duration = \App\Models\ClgSkillDevelopment::where('course', $student->old_course)
                ->where('deleted', 0)
                ->value('duration')
            ?: $course?->choose_duration
            ?: '';
        // Barcode: the certificate's OWN legacy barcode ("QAGLYI7D"-style),
        // falling back to the admission barcode (bar_code, e.g. "R50196"),
        // then the enrollment no.
        $barcodeValue = $certBarcode ?: $student->bar_code ?: $student->enrollment_no;
        $barcodeImg = null;
        if ($barcodeValue !== '' && $barcodeValue !== null) {
            try {
                $barcodeImg = base64_encode((new \Picqer\Barcode\BarcodeGeneratorPNG())->getBarcode(
                    $barcodeValue,
                    \Picqer\Barcode\BarcodeGeneratorPNG::TYPE_CODE_128,
                    2,
                    45
                ));
            } catch (\Throwable $e) {
                $barcodeImg = null;
            }
        }

        $studentData = (object) [
            'student_name' => $student->old_name ?? '',
            'serial_no' => $certSerial ?: ($student->serial_no ?: ($lastMarksheet?->serial_no ?? '')),
            'profile_image' => $student->old_profile_img ?? '',
            'enrollment_no' => $student->enrollment_no ?? '',
            'course' => $student->old_course ?? '',
            'duration' => $duration,
            'grade' => $grade,
            'center_name' => $institute?->institute_name ?? '',
            // Institute's ORIGINAL legacy centre code (e.g. SMEG → RAHSC/KL/101),
            // never its current/renewed code.
            'center_code' => \App\Services\OldStudentDocumentService::centreCodeFor($student->old_centre ?? ''),
            'exam_month' => $examMonth ?? '',
            'date_of_issue' => $issueDate ?? '',
            'dob' => $student->old_dob ?? '',
            'bar_code' => $barcodeValue,
            'barcode_img' => $barcodeImg,
        ];

        return view(
            "admindashboard.old-certificate",
            compact("studentData", "sign", "barcodeImg", "barcodeValue"),
        );
    }

        public function ApprovecenterAdmission(Request $request)
    {
        $request->validate(
            [
                "id" => "required|integer",
            ],
            [
                "id.required" => "Please select student id.",
                "id.integer" => "Student id should be integer.",
            ],
        );

        $status = InstituteStudentPersonalDetails::where(
            "application_no",
            $request["id"],
        )->first();

        if (!$status) {
            return response()->json([
                "status" => 404,
                "message" => "Student application not found.",
            ], 404);
        }

        // Seat check FIRST (before any wallet debit): the batch must have a seat
        // limit created in Academics → Occupied and it must still have a free seat.
        // Otherwise the admission stays PENDING and the admin is told what to do.
        $seatState = SeatAvailabilityService::resolve(
            SeatAvailabilityService::NEW_STUDENT,
            $status->applicant_course,
            $status->applicant_course_session,
            $status->applicant_course_month
        );

        if (! $seatState['configured']) {
            return response()->json([
                'status' => 422,
                'message' => 'Cannot approve: no seat is created for this course batch'
                    . self::seatBatchLabel($status->applicant_course, $status->applicant_course_session, $status->applicant_course_month)
                    . '. Please create the seat in Academics → Occupied, then approve this student.',
            ], 422);
        }

        if (! empty($seatState['full'])) {
            return response()->json([
                'status' => 422,
                'message' => 'Cannot approve: all ' . $seatState['total']
                    . ' seat(s) of this course batch are already occupied'
                    . self::seatBatchLabel($status->applicant_course, $status->applicant_course_session, $status->applicant_course_month)
                    . '. Please increase the seat limit in Academics → Occupied, then approve this student.',
            ], 422);
        }

        // Cross-section duplicate check at approval time.
        if ($status->applicant_aadhaar_no && $status->applicant_course && $status->applicant_course_session && $status->applicant_course_month) {
            $duplicate = $this->findDuplicateAadhaarAdmission(
                $status->applicant_aadhaar_no,
                $status->applicant_course,
                $status->applicant_course_session,
                $status->applicant_course_month,
                $status->id,
                $status->getTable()
            );
            if ($duplicate) {
                return response()->json([
                    'status' => 422,
                    'message' => 'Cannot approve: a student with this Aadhaar number already has an admission in this course, session and batch.',
                ], 422);
            }
        }

        // Departments set as "No Syllabus" (has_syllabus = 0) have no exam/
        // marksheet flow — no enrollment number and no auto ID card on approval.
        $centerDept = $status->applicant_course_department;
        $centerDeptHasSyllabus = true;
        if ($centerDept) {
            $centerDeptRow = \App\Models\CreateDepartment::where('academic_department_name', $centerDept)->first();
            $centerDeptHasSyllabus = $centerDeptRow ? (bool) $centerDeptRow->has_syllabus : true;
        }

        // Resolve institute and course fee for wallet debit
        $institute = \App\Models\AddInstitute::where('institute_name', $status->institute_name)->first();

        // Wallet must have funds BEFORE we mutate anything (mirrors old-student approve)
        if ($institute) {
            $courseFees = \App\Models\CenterFee::resolveForAdmission(
                $institute,
                $status->applicant_course,
                $status->applicant_course_session ?? null,
                $status->applicant_course_duration ?? null
            );

            if ($courseFees > 0) {
                $walletService = new \App\Services\WalletService();
                if (!$walletService->hasSufficientBalance($institute->id, $courseFees)) {
                    $currentBalance = $walletService->getOrCreateWallet($institute->id)->balance;
                    return response()->json([
                        'status' => 'insufficient_wallet',
                        'message' => "Institute wallet has insufficient balance. Current: Rs {$currentBalance}, Required: Rs {$courseFees}. Please top-up first.",
                    ], 422);
                }

                try {
                    $walletService->debit(
                        $institute->id,
                        $courseFees,
                        'student_admission_institute',
                        $status->applicant_enrollment_no ?: $status->application_no,
                        'admin',
                        Auth::guard('admin')->id(),
                        $status->applicant_course_session ?? null,
                    );
                } catch (\App\Exceptions\InsufficientWalletBalanceException $e) {
                    $currentBalance = $walletService->getOrCreateWallet($institute->id)->balance;
                    return response()->json([
                        'status' => 'insufficient_wallet',
                        'message' => "Institute wallet has insufficient balance. Current: Rs {$currentBalance}, Required: Rs {$courseFees}. Approval was not saved.",
                    ], 422);
                }
            }
        }

        $status->status = "approved";
        $status->updated_at = now();
        if (!$status->applicant_enrollment_no && $centerDeptHasSyllabus) {
            $status->applicant_enrollment_no = "G" . rand(100000000, 999999999);
        }
        $status->save();

        // Auto-generate ID card (non-blocking - won't fail approval).
        // Skipped for no-syllabus departments — they have no id card flow.
        if ($centerDeptHasSyllabus) {
            try {
                $idCardService = new \App\Services\IdCardService();
                $idCardPath = $idCardService->generateForStudent($status);
                if ($idCardPath) {
                    $status->id_card_path = $idCardPath;
                    $status->save();
                }
            } catch (\Exception $e) {
                \Log::warning('Auto ID card generation failed: ' . $e->getMessage());
            }
        }

        // Freeze the current sign/stamp for the student's ID card at approval time.
        if (!empty($status->applicant_enrollment_no)) {
            try {
                $docService = app(\App\Services\StudentDocumentService::class);
                $docService->freezeSigns($docService->issueIdCard($status->applicant_enrollment_no, 'institute'));
            } catch (\Throwable $e) {
                \Log::warning('ID card sign freeze failed: ' . $e->getMessage());
            }
        }

        return response()->json([
            'status' => 200,
            'message' => 'Student admission approved successfully!',
        ]);
    }
    public function RejectInstituteAdmission(Request $request)
    {
        $validated = $request->validate(
            [
                "id" => "required",
                "val" => "required|string",
            ],
            [
                "id.required" => "Please select student id.",
                "val.required" =>
                    "Please select reason for rejecting student online admission.",
                "val.string" =>
                    "Reason for rejecting student online admission should be string.",
            ],
        );

        $application = InstituteStudentPersonalDetails::where(
            "application_no",
            $validated["id"],
        )->first();

        if (!$application) {
            $application = OldStudentfromInstituteNew::where(
                "enrollment_no",
                $validated["id"],
            )->first();
        }

        if (!$application) {
            return response()->json(
                [
                    "status" => 404,
                    "message" => "Student application not found.",
                ],
                404,
            );
        }

        $application->status = "rejected";

        if (Schema::hasColumn($application->getTable(), "rejected_reason")) {
            $application->rejected_reason = $validated["val"];
        } elseif (
            Schema::hasColumn($application->getTable(), "reject_reason")
        ) {
            $application->reject_reason = $validated["val"];
        }

        $application->save();

        return response()->json([
            "status" => 200,
            "message" => "Student admission rejected successfully!",
        ]);
    }

    public function DeleteinstituteAdmission(Request $request)
    {
        $request->validate(
            [
                "id" => "required|integer",
            ],
            [
                "id.required" => "Please select student id.",
                "id.integer" => "Student id should be integer.",
            ],
        );

        $status = InstituteStudentPersonalDetails::where(
            "application_no",
            $request["id"],
        )->first();

        if (!$status) {
            return response()->json([
                "status" => 404,
                "message" => "Student application not found.",
            ], 404);
        }

        $status->delete();

        return response()->json([
            "status" => 200,
            "message" => "Student admission deleted successfully!",
        ]);
    }

    public function DateentryEditMarksheetInstitute(string $enrollmentno)
    {
        $data = InstituteStudentPersonalDetails::where(
            "applicant_enrollment_no",
            $enrollmentno,
        )->first();

        if (!$data) {
            abort(404, 'Student not found.');
        }

        if (!$data->course) {
            abort(404, 'Course information not found for this student.');
        }

        $previousResult = $data->marksheets;
        $courses = $data->course
            ->syllabuses()
            ->orderBy("year")
            ->orderBy("semester")
            ->get()
            ->groupBy(function ($s) {
                return $s->semester ?: ($s->year ?: 'Final');
            });
        return view(
            "admindashboard.marksheet-edit-page",
            compact("data", "courses", "previousResult"),
        );
    }

    /**
     * Show the admin institute marksheet edit page (auto-approve mode)
     */
    public function AdminInstituteMarksheetEdit(string $enrollmentno)
    {
        $data = InstituteStudentPersonalDetails::where(
            "applicant_enrollment_no",
            $enrollmentno,
        )->first();

        if (!$data) {
            abort(404, 'Student not found.');
        }

        if (!$data->course) {
            abort(404, 'Course information not found for this student.');
        }

        $previousResult = $data->marksheets;
        $courses = $data->course
            ->syllabuses()
            ->orderBy("year")
            ->orderBy("semester")
            ->get()
            ->groupBy(function ($s) {
                return $s->semester ?: ($s->year ?: 'Final');
            });
        $semesterStatuses = $data->semesterStatuses->keyBy('syllabus_year');
        $timelineInfo = $this->getCourseTimeline($data);

        // Exam-held records for this student's course/session/batch
        $examHeldOptions = ExamHeld::where('department', $data->applicant_course_department)
            ->where('course', $data->applicant_course)
            ->where('session', $data->applicant_course_session)
            ->when($data->applicant_course_month, function ($q, $months) {
                return $q->where('batch', $months);
            })
            ->orderBy('id', 'desc')
            ->get()
            // Display-only formatted values for the exam-held select dropdown
            // (mm-yyyy exam month, dd-mm-yyyy pub/issue dates).
            ->each(function ($ex) {
                $ex->exam_held_display = $this->formatExamHeldMonth($ex->exam_held);
                $ex->date_of_publication_display = $this->formatDisplayDate($ex->date_of_publication);
                $ex->date_of_issue_display = $this->formatDisplayDate($ex->date_of_issue);
            });

        return view(
            "admindashboard.admin-institute-marksheet-edit",
            compact("data", "courses", "previousResult", "semesterStatuses", "timelineInfo", "examHeldOptions"),
        );
    }

    /**
     * Save marks for institute students entered by admin, auto-approve immediately
     */
    /**
     * Get course timeline info for display (used in admin marksheet edit)
     */
    private function getCourseTimeline($student)
    {
        $info = ['semesters' => [], 'start_date' => null, 'end_date' => null];
        try {
            $course = $student->course;
            if (!$course) return $info;

            $startDate = $this->calculateCourseStartDate($student);
            if (!$startDate) return $info;

            $info['start_date'] = $startDate->format('M Y');
            $totalMonths = $this->parseDurationMonths($course);
            $info['end_date'] = (clone $startDate)->addMonths($totalMonths)->format('M Y');

            $semCount = max((int)$course->choose_sem_or_year_count, 1);
            $monthsPerSem = $totalMonths / $semCount;

            $syllabusSems = $course->syllabuses()
                ->select('semester', 'year')
                ->distinct()
                ->orderBy('year')->orderBy('semester')
                ->get();

            foreach ($syllabusSems as $idx => $sem) {
                $label = $sem->semester ?? 'Semester ' . ($idx + 1);
                $semEnd = (clone $startDate)->addMonths((int)ceil(($idx + 1) * $monthsPerSem));
                $info['semesters'][$label] = [
                    'label' => $label,
                    'start' => $idx === 0 ? $startDate->format('M Y') : (clone $startDate)->addMonths((int)ceil($idx * $monthsPerSem))->format('M Y'),
                    'end'   => $semEnd->format('M Y'),
                    'can_submit' => now()->greaterThanOrEqualTo($semEnd),
                ];
            }
        } catch (\Exception $e) {}
        return $info;
    }

    /**
     * Calculate actual course start date from session + batch month (for admin marksheet)
     */
    private function calculateCourseStartDate($student)
    {
        $monthName = $student->applicant_course_month;
        $sessionName = $student->applicant_course_session;
        if (!$monthName || !$sessionName) return null;

        $session = \App\Models\AcademicSession::where('session_name', $sessionName)->first();
        if (!$session || !$session->start_date) return null;

        $sessionStart = \Carbon\Carbon::parse($session->start_date);
        $batchMonthNum = date('n', strtotime($monthName));
        if (!$batchMonthNum || $batchMonthNum < 1 || $batchMonthNum > 12) $batchMonthNum = 1;
        $sessionStartMonth = (int)$sessionStart->format('n');

        if ($batchMonthNum >= $sessionStartMonth) {
            return \Carbon\Carbon::create($sessionStart->year, $batchMonthNum, 1);
        } else {
            return \Carbon\Carbon::create($sessionStart->year + 1, $batchMonthNum, 1);
        }
    }

    /**
     * Parse course duration into total months (for admin marksheet)
     */
    private function parseDurationMonths($course)
    {
        $durationStr = $course->choose_duration ?? '1 Year';
        if (preg_match('/(\d+)\s*Year/i', $durationStr, $m)) {
            return (int)$m[1] * 12;
        } elseif (preg_match('/(\d+)\s*Month/i', $durationStr, $m)) {
            return (int)$m[1];
        }
        return 12;
    }

    public function AdminInstituteMarksheetSave(Request $request)
    {
        $studentName  = $request->input("edit-student-name");
        $fatherName   = $request->input("edit-student-father-name");
        $enrollmentNo = $request->input("edit-student-enrollment-no");
        $courseName   = $request->input("edit-student-course-name");
        $generalDate  = $request->input("main-date-of-issue");
        $generalExamHeld = $request->input("main-exam-held");

        $syllabusYears = $request->input("syllabus_years", []);

        foreach ($syllabusYears as $semester) {
            $document = app(StudentDocumentService::class)->issue(
                $enrollmentNo, 'institute', 'marksheet', (string) $semester, 'MS'
            );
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

            $hasAnyMarks = false;
            foreach ($subjects as $index => $subject) {
                if (empty($subject)) continue;

                if (
                    empty($theoryMarks[$index]) &&
                    empty($practicalMarks[$index]) &&
                    empty($totalMarks[$index])
                ) {
                    continue;
                }

                $hasAnyMarks = true;

                $existing = MarksheetSubmit::where("enrollment_no", $enrollmentNo)
                    ->where("syllabus_year", $semester)
                    ->where("subject_name", $subject)
                    ->first();

                $serialNo = $document->serial_no;
                $barCode  = $document->barcode_value;

                MarksheetSubmit::updateOrCreate(
                    [
                        "enrollment_no" => $enrollmentNo,
                        "syllabus_year" => $semester,
                        "subject_name"  => $subject,
                    ],
                    [
                        "student_name"        => $studentName,
                        "father_name"         => $fatherName,
                        "course_name"         => $courseName,
                        "main_dateofissue"    => $generalDate,
                        "main_examheld"       => $generalExamHeld,
                        "theory_max_marks"    => $theoryMaxMarks[$index] ?? null,
                        "practical_max_marks" => $practicalMaxMarks[$index] ?? null,
                        "theory_marks"        => $theoryMarks[$index] ?? null,
                        "practical_marks"     => $practicalMarks[$index] ?? null,
                        "total_marks"         => $totalMarks[$index] ?? null,
                        "result"              => $results[$index] ?? null,
                        "grade"               => $grades[$index] ?? null,
                        "grade_point"         => $gradePoints[$index] ?? null,
                        "exam_held_date"      => $examHeldBySem,
                        "date_of_issue"       => $dateOfIssueBySem,
                        "serial_no"           => $serialNo,
                        "bar_code"            => $barCode,
                    ]
                );
            }

            // Auto-approve this semester in marksheet_semesters
            if ($hasAnyMarks) {
                MarksheetSemester::updateOrCreate(
                    [
                        'enrollment_no' => $enrollmentNo,
                        'syllabus_year' => $semester,
                    ],
                    [
                        'semester_label'   => $semester,
                        'marksheet_status' => 'approved',
                        'approved_at'      => now(),
                        'exam_held_date'   => $examHeldBySem ?: $generalExamHeld,
                        'date_of_issue'    => $dateOfIssueBySem ?: $generalDate,
                    ]
                );
            }
        }

        return redirect()->back()->with("success", "Marks saved and auto-approved successfully! Institute can now view in download section.");
    }


    public function Institutemarksheetview($enrollmentno)
    {
        $studentsprofile = InstituteStudentPersonalDetails::where(
            "applicant_enrollment_no",
            $enrollmentno,
        )->first();
        if (!$studentsprofile) { abort(404, 'Student not found.'); }
        $students = $studentsprofile->marksheets;
        $groupedByYear = $students->groupBy("syllabus_year");
        if (!$studentsprofile->course) { abort(404, 'Course not found.'); }
        $course = $studentsprofile->course;
        $student = $students->first();
        $sign = AddSign::first();
        return view(
            "admindashboard.marksheet-institute",
            compact(
                "groupedByYear",
                "student",
                "studentsprofile",
                "course",
                "sign",
            ),
        );
    }

    public function Institutemarksheetsecondview($enrollmentno)
    {
        $studentsprofile = InstituteStudentPersonalDetails::where(
            "applicant_enrollment_no",
            $enrollmentno,
        )->first();
        if (!$studentsprofile) { abort(404, 'Student not found.'); }
        $students = $studentsprofile->marksheets;
        $groupedByYear = $students->groupBy("syllabus_year");
        if (!$studentsprofile->course) { abort(404, 'Course not found.'); }
        $course = $studentsprofile->course;
        $student = $students->first();
        $sign = AddSign::first();
        return view(
            "admindashboard.marksheet-second-year-institute",
            compact(
                "groupedByYear",
                "student",
                "studentsprofile",
                "course",
                "sign",
            ),
        );
    }

    public function Institutemarksheetthirdview($enrollmentno)
    {
        $studentsprofile = InstituteStudentPersonalDetails::where(
            "applicant_enrollment_no",
            $enrollmentno,
        )->first();
        if (!$studentsprofile) { abort(404, 'Student not found.'); }
        $students = $studentsprofile->marksheets;
        $groupedByYear = $students->groupBy("syllabus_year");
        if (!$studentsprofile->course) { abort(404, 'Course not found.'); }
        $course = $studentsprofile->course;
        $student = $students->first();
        $sign = AddSign::first();
        return view(
            "admindashboard.marksheet-third-year-institute",
            compact(
                "groupedByYear",
                "student",
                "studentsprofile",
                "course",
                "sign",
            ),
        );
    }

    public function Institutemarksheetfourthview($enrollmentno)
    {
        $studentsprofile = InstituteStudentPersonalDetails::where(
            "applicant_enrollment_no",
            $enrollmentno,
        )->first();
        if (!$studentsprofile) { abort(404, 'Student not found.'); }
        $students = $studentsprofile->marksheets;
        $groupedByYear = $students->groupBy("syllabus_year");
        if (!$studentsprofile->course) { abort(404, 'Course not found.'); }
        $course = $studentsprofile->course;
        $student = $students->first();
        $sign = AddSign::first();
        return view(
            "admindashboard.marksheet-fourth-year-institute",
            compact(
                "groupedByYear",
                "student",
                "studentsprofile",
                "course",
                "sign",
            ),
        );
    }

    public function ApproveOldStudent(Request $request)
    {
        $request->validate(
            [
                "enroll" => "required",
            ],
            [
                "enroll.required" => "Please select enrollment number",
            ],
        );

        $data = OldStudentfromInstituteNew::where(
            "enrollment_no",
            $request["enroll"],
        )->first();

        if (!$data) {
            return response()->json([
                "status" => 404,
                "message" => "Student application not found.",
            ], 404);
        }

        $data->status = "approved";
        $data->updated_at = now();
        $data->save();

        return response()->json([
            "status" => 200,
            "message" => "Student approved successfully",
        ]);
    }

    public function MigrationCard($enrollmentno)
    {
        $student =
            StudentPersonalDetails::where(
                "applicant_enrollment_no",
                $enrollmentno,
            )->first() ??
            OnlineApplication::where(
                "online_applicant_enrollment_no",
                $enrollmentno,
            )->first();
        $sign = AddSign::first();
        return view(
            "admindashboard.migration-card",
            compact("student", "sign"),
        );
    }

    public function TranscriptCard($enrollmentno)
    {
        $student =
            StudentPersonalDetails::where(
                "applicant_enrollment_no",
                $enrollmentno,
            )->first() ??
            OnlineApplication::where(
                "online_applicant_enrollment_no",
                $enrollmentno,
            )->first();
        if (!$student) { abort(404, 'Student not found.'); }
        $marksheets = $student->marksheets;
        $sign = AddSign::first();
        return view(
            "admindashboard.transcript-card",
            compact("student", "marksheets", "sign"),
        );
    }

    public function AddAcademicSession(Request $request)
    {
        $request->validate(
            [
                "session-name" => "required|string|min:2",
                "session-start-date" => "required|date",
                "session-end-date" => "required|date|after:session-start-date",
                "session-status" => "required|in:active,inactive",
            ],
            [
                "session-name.required" => "Please enter session name.",
                "session-start-date.required" => "Please select start date.",
                "session-end-date.required" => "Please select end date.",
                "session-end-date.after" =>
                    "End date must be after start date.",
                "session-status.required" => "Please select status.",
            ],
        );

        AcademicSession::create([
            "session_name" => $request["session-name"],
            "start_date" => $request["session-start-date"],
            "end_date" => $request["session-end-date"],
            "status" => $request["session-status"],
        ]);

        return response()->json([
            "status" => 200,
            "message" => "Session saved successfully!",
        ]);
    }

    public function FetchAcademicSessions(Request $request)
    {
        $course = $request->query('course');
        $source = $request->query('source', 'batch'); // 'batch' or 'occupied'

        $query = AcademicSession::latest();

        if ($course) {
            if ($source === 'occupied') {
                // For occupied: return all sessions — months are filtered later
                // in GetCourseBatchMonths (hides already-configured months from the dropdown)
                $sessions = $query->get();
                return response()->json($sessions);
            } else {
                // Session names that already have a batch configuration for this
                // course. Normalize (trim + lowercase) so that trailing spaces or
                // casing drift in the stored value doesn't let an already-added
                // session slip back into the dropdown — that was the cause of
                // "All sessions added" still occasionally showing a session.
                $configuredSessions = \App\Models\CourseBatch::where('course', $course)
                    ->pluck('session')
                    ->filter(fn($s) => $s !== null && trim($s) !== '')
                    ->map(fn($s) => mb_strtolower(trim($s)))
                    ->unique()
                    ->values()
                    ->all();

                // Return only sessions NOT already configured for this course
                // (compared on the same normalized basis).
                $sessions = $query->get()->filter(function ($s) use ($configuredSessions) {
                    return !in_array(mb_strtolower(trim($s->session_name)), $configuredSessions, true);
                })->values();

                return response()->json($sessions);
            }
        }

        $sessions = $query->get();
        return response()->json($sessions);
    }

    public function UpdateAcademicSession(Request $request, $id)
    {
        $request->validate(
            [
                "session-name" => "required|string|min:2",
                "session-start-date" => "required|date",
                "session-end-date" => "required|date|after:session-start-date",
                "session-status" => "required|in:active,inactive",
            ],
            [
                "session-name.required" => "Please enter session name.",
                "session-start-date.required" => "Please select start date.",
                "session-end-date.required" => "Please select end date.",
                "session-end-date.after" =>
                    "End date must be after start date.",
                "session-status.required" => "Please select status.",
            ],
        );

        $session = AcademicSession::find($id);
        if (!$session) {
            return response()->json([
                "status" => "error",
                "message" => "Session not found.",
            ], 404);
        }

        $session->update([
            "session_name" => $request["session-name"],
            "start_date" => $request["session-start-date"],
            "end_date" => $request["session-end-date"],
            "status" => $request["session-status"],
        ]);

        return response()->json([
            "status" => 200,
            "message" => "Session updated successfully!",
        ]);
    }

    public function ToggleAcademicSessionStatus($id)
    {
        $session = AcademicSession::find($id);
        if (!$session) {
            return response()->json(["status" => "error", "message" => "Session not found."], 404);
        }

        $newStatus = $session->status === 'active' ? 'inactive' : 'active';

        if ($newStatus === 'inactive' && $session->is_current) {
            return response()->json([
                "status" => "error",
                "message" => "Please set another session as current before deactivating this one."
            ], 422);
        }

        $session->status = $newStatus;
        $session->save();

        return response()->json(["status" => "success", "message" => "Session status updated.", "new_status" => $session->status]);
    }

    public function SetCurrentSession($id)
    {
        $session = AcademicSession::find($id);
        if (!$session) {
            return response()->json(['status' => 'error', 'message' => 'Session not found.'], 404);
        }

        if ($session->status !== 'active') {
            return response()->json([
                'status' => 'error',
                'message' => 'Only active sessions can be set as current.',
            ], 422);
        }

        // Clear is_current from all sessions, then set only this one
        AcademicSession::where('id', '!=', $id)->update(['is_current' => false]);
        $session->is_current = true;
        $session->save();

        return response()->json([
            'status'  => 'success',
            'message' => '"' . $session->session_name . '" is now the current session.',
            'session' => $session,
        ]);
    }

    public function AddOccupied(Request $request)
    {
        $request->validate([
            'department' => 'required|string',
            'course'     => 'required|string',
            'session'    => 'required|string',
            'year'       => 'nullable|string',
            'month'      => 'required|string',
            // 0 = explicitly unlimited: the batch is admittable but never reported full.
            'total_seat' => 'required|integer|min:0',
        ]);

        $seat = \App\Models\CourseSeat::updateOrCreate(
            [
                'department' => $request->department,
                'course'     => $request->course,
                'session'    => $request->session,
                'month'      => $request->month,
            ],
            [
                'total_seat' => $request->total_seat,
                'year'       => $request->year,
            ]
        );

        return response()->json([
            'status'  => 'success',
            'message' => 'Seat configuration saved successfully.',
            'data'    => $seat,
        ]);
    }

    public function UpdateOccupied(Request $request, int $id)
    {
        $seat = \App\Models\CourseSeat::findOrFail($id);
        // 0 = explicitly unlimited (batch admittable, never reported full).
        $request->validate(['total_seat' => 'required|integer|min:0']);
        $seat->update(['total_seat' => $request->total_seat]);
        return response()->json(['status' => 'success', 'message' => 'Seat updated.']);
    }

    public function DeleteOccupied(int $id)
    {
        \App\Models\CourseSeat::findOrFail($id)->delete();
        return response()->json(['status' => 'success', 'message' => 'Seat record deleted.']);
    }

    /**
     * Seat occupancy + seat-limit decisions live in App\Services\SeatAvailabilityService,
     * shared with the institute panel, so all three sections (new / old / 22-26) and
     * both panels agree on what is occupied and whether a batch can take a student.
     */
    private function countNewStudentSeats(?string $course, ?string $session, ?string $month): int
    {
        return SeatAvailabilityService::countNewStudentSeats($course, $session, $month);
    }

    /** Count approved OLD-student admissions consuming a seat (both admin + institute tables). */
    private function countOldStudentSeats(?string $course, ?string $session, ?string $month): int
    {
        return SeatAvailabilityService::countOldStudentSeats($course, $session, $month);
    }

    /** Count approved 22-26 admissions consuming a seat (both admin + institute tables). */
    private function count226StudentSeats(?string $course, ?string $session, ?string $month): int
    {
        return SeatAvailabilityService::count226StudentSeats($course, $session, $month);
    }

    /**
     * Smart seat availability check.
     *
     * "Effective occupied" = students who are genuinely consuming a seat.
     * Excluded (seat freed up):
     *  - status = 'rejected'   (rejected by admin/institute)
     *  - status = 'pending' AND no payment record (applied but never paid → seat should revert)
     *
     * Included (seat counted):
     *  - status = 'approved'
     *  - status = 'pending' WITH payment record (paid → hold the seat)
     *  - Any status other than 'rejected' (conservative: default count them)
     */
    public function CheckSeatAvailability(Request $request)
    {
        $course  = $request->course;
        $session = $request->session;
        $month   = $request->month;

        if (!$course) {
            return response()->json(['available' => null, 'message' => 'No course selected.']);
        }

        // Shared resolver: it finds the seat row case/whitespace-insensitively,
        // derives occupancy from real approved admissions, and reports a batch
        // with no configured limit as `configured = false` so the admission
        // form can be blocked until the admin sets one.
        $state = SeatAvailabilityService::resolve(SeatAvailabilityService::NEW_STUDENT, $course, $session, $month);

        return response()->json([
            'configured' => $state['configured'],
            'unlimited'  => $state['unlimited'],
            'total'      => $state['total'],
            'occupied'   => $state['occupied'],
            'available'  => $state['available'],
            'full'       => $state['full'],
            'message'    => $state['message'],
        ]);
    }

    /**
     * Free up seats for pending students who haven't paid in 30 days
     * Run this via CRON job daily or on-demand
     */
    public function FreePendingSeatsAfterExpiry()
    {
        $expiryDays = 30;
        $expiryDate = now()->subDays($expiryDays);

        // Find admin students: pending + created > 30 days ago + no payment
        $expiredAdmin = \App\Models\StudentPersonalDetails::where('status', 'pending')
            ->where('created_at', '<', $expiryDate)
            ->whereDoesntHave('onlinePayment')
            ->whereDoesntHave('offlinePayment')
            ->update(['status' => 'expired', 'rejected_reason' => "Auto-rejected after {$expiryDays} days without payment"]);

        // Find institute students: pending + created > 30 days ago + no payment
        $expiredInstitute = \App\Models\InstituteStudentPersonalDetails::where('status', 'pending')
            ->where('created_at', '<', $expiryDate)
            ->whereDoesntHave('onlinePayment')
            ->whereDoesntHave('offlinePayment')
            ->update(['status' => 'expired', 'rejected_reason' => "Auto-rejected after {$expiryDays} days without payment"]);

        // Find online applications: pending + created > 30 days ago + no admission_pdf
        $expiredOnline = \App\Models\OnlineApplication::where('status', 'pending')
            ->where('created_at', '<', $expiryDate)
            ->whereNull('admission_pdf')
            ->update(['status' => 'expired', 'rejected_reason' => "Auto-rejected after {$expiryDays} days without payment"]);

        return response()->json([
            'admin_released' => $expiredAdmin,
            'institute_released' => $expiredInstitute,
            'online_released' => $expiredOnline,
            'message' => 'Expired pending admissions released.',
        ]);
    }

    public function GetCourseBatchMonths(Request $request)
    {
        $course = $request->input('course');
        $session = $request->input('session');
        $department = $request->input('department');
        $year = $request->input('year');
        $semester = $request->input('semester');

        // The Exam Held form passes `year` as the syllabus year (e.g. "1st Year")
        // and the calendar year separately as `calendar_year`; the occupied form
        // passes its calendar year as `year`. Prefer the explicit calendar year
        // so batch months are windowed to it in both flows.
        $calendarYear = $request->input('calendar_year');
        if (! $calendarYear || ! preg_match('/^\d{4}$/', (string) $calendarYear)) {
            $calendarYear = preg_match('/^\d{4}$/', (string) $year) ? $year : null;
        }

        if (!$course || !$session) {
            return response()->json([
                'success' => false,
                'error' => 'Course and session required'
            ], 400);
        }

        try {
            $source = $request->input('source');
            $isAdmission = $source === 'admission';
            // Only the legacy datesheet / exam flows keep the "all months"
            // fallback. The new-student admission form and Seat Configuration
            // take their months from the batch schedule alone: no batch → no month.
            $fallbackToAllMonths = ! in_array($source, ['occupied', 'admission'], true);

            $batchQuery = \App\Models\CourseBatch::where('course', $course)
                ->where('session', $session)
                ->where('status', 'active');

            // Batch schedules are department-scoped. The Seat Configuration
            // (occupied) month filter must only show months from a batch
            // schedule created for THIS exact department + course + session —
            // otherwise a batch with the same course/session under a different
            // department leaks its months in. The admission form prefers this
            // department's months too, but falls back to the course's own batch
            // rows when the department label is spelt differently.
            $batches = [];
            if ($department && ! $fallbackToAllMonths) {
                $batches = (clone $batchQuery)->where('department', $department)->pluck('batch_month')->toArray();
                if (empty($batches) && $isAdmission) {
                    $batches = (clone $batchQuery)->pluck('batch_month')->toArray();
                }
            } else {
                $batches = (clone $batchQuery)->pluck('batch_month')->toArray();
            }

            if (empty($batches)) {
                if (!$fallbackToAllMonths) {
                    // Months must come from batch schedule only — no all-months fallback
                    // for the Seat Configuration (occupied) or the admission form.
                    return response()->json([
                        'success' => true,
                        'batches' => [],
                        'configured_months' => [],
                    ]);
                }
                $batches = ['January', 'February', 'March', 'April', 'May', 'June', 'July', 'August', 'September', 'October', 'November', 'December'];
            } else {
                $batches = array_map(function($month) {
                    $map = [
                        'Jan' => 'January', 'Feb' => 'February', 'Mar' => 'March', 'Apr' => 'April',
                        'May' => 'May', 'Jun' => 'June', 'Jul' => 'July', 'Aug' => 'August',
                        'Sep' => 'September', 'Oct' => 'October', 'Nov' => 'November', 'Dec' => 'December',
                        'January' => 'January', 'February' => 'February', 'March' => 'March', 'April' => 'April',
                        'May' => 'May', 'June' => 'June', 'July' => 'July', 'August' => 'August',
                        'September' => 'September', 'October' => 'October', 'November' => 'November', 'December' => 'December'
                    ];
                    return $map[$month] ?? $month;
                }, $batches);

                $batches = \App\Support\MonthHelper::calendarSort($batches);
            }

            // Filter out batches that already have datesheets for this combination.
            // This only applies to the datesheet/exam flows — the occupied (Seat
            // Configuration) filter must not hide months because of datesheets; it
            // is filtered solely by what is already configured in CourseSeat below.
            if ($fallbackToAllMonths) {
                $usedQuery = \App\Models\Datesheet::where('department', $department)
                    ->where('course', $course)
                    ->where('session', $session);

                if ($year) {
                    $usedQuery->where('year', $year);
                }
                if ($semester) {
                    $usedQuery->where('semester', $semester);
                }

                $usedBatches = $usedQuery->whereNotNull('batch')
                    ->distinct()
                    ->pluck('batch')
                    ->toArray();

                if (!empty($usedBatches)) {
                    // Compare on a normalized (trim + lowercase) basis so a datesheet
                    // batch value with trailing spaces / different casing still removes
                    // the matching month. Original batch labels are preserved for display.
                    $usedNorm = array_map(fn($b) => mb_strtolower(trim((string) $b)), $usedBatches);
                    $filtered = array_values(array_filter($batches, function ($b) use ($usedNorm) {
                        return !in_array(mb_strtolower(trim((string) $b)), $usedNorm, true);
                    }));
                    if (empty($filtered)) {
                        return response()->json([
                            'success' => true,
                            'batches' => [],
                            'all_used' => true
                        ]);
                    }
                    $batches = $filtered;
                }
            }

            // Get months already configured in CourseSeat (occupied) for this course+session
            $seatConfiguredMonths = \App\Support\MonthHelper::calendarSort(
                \App\Models\CourseSeat::where('course', $course)
                    ->where('session', $session)
                    ->pluck('month')
                    ->unique()
                    ->values()
                    ->all()
            );

            // Months already recorded in exam_held for this course+session — the
            // Exam Held batch filter uses this to hide a month once its exam-held
            // record has been added (so a month is never added twice).
            // Scoped to the selected year/sem when provided — the same batch
            // month can exist once per year/sem.
            $examHeldMonths = \App\Support\MonthHelper::calendarSort(
                $this->filterExamHeldMonths(
                    \App\Models\ExamHeld::where('course', $course)
                        ->where('session', $session)
                        ->whereNotNull('batch')
                        ->where('batch', '!=', '')
                        ->get(['batch', 'year', 'semester', 'exam_held', 'calendar_year']),
                    $year,
                    $semester,
                    $request->input('calendar_year')
                )
            );

            // When a year is selected, restrict batch months to those that fall
            // inside the intersection of that calendar year and the session's
            // start/end window (01/06 of the first year → 31/07 of the second, so
            // session 2026-27 offers June..December for 2026 and January..July for
            // 2027), exactly like the old-student and 22-26 admission forms.
            // (Applied for the new-student admission form which doesn't send a
            // 'source' param, and for the admitted flow which sends source=occupied.)
            // A year outside the session's window yields NO months; a session whose
            // window cannot be resolved at all leaves the list untouched.
            if ($calendarYear) {
                $allowedMonths = \App\Support\MonthHelper::sessionWindowMonths($session, $calendarYear, AcademicSession::class);
                if ($allowedMonths !== null) {
                    $batches = array_values(array_filter($batches, function ($m) use ($allowedMonths) {
                        return in_array($m, $allowedMonths, true);
                    }));
                }
            }

            return response()->json([
                'success' => true,
                'batches' => $batches,
                'configured_months' => $seatConfiguredMonths,
                'exam_held_months' => $examHeldMonths,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'error' => 'Error fetching batches'
            ], 500);
        }
    }

    public function AddCourseBatch(Request $request)
    {
        $request->validate([
            'batch-department' => 'required|string',
            'batch-course' => 'required|string',
            'batch-session' => 'required|string',
            'batch-months-for-form' => 'required|json',
        ]);

        try {
            $department = $request->input('batch-department');
            $course = $request->input('batch-course');
            $session = $request->input('batch-session');
            $batchMonths = json_decode($request->input('batch-months-for-form'), true) ?: [];

            if (empty($batchMonths)) {
                return response()->json(['success' => false, 'message' => 'Select at least one batch month'], 400);
            }

            \App\Models\CourseBatch::where('course', $course)
                ->where('session', $session)
                ->delete();

            foreach ($batchMonths as $month) {
                \App\Models\CourseBatch::create([
                    'department' => $department,
                    'course' => $course,
                    'session' => $session,
                    'batch_month' => $month,
                    'status' => 'active'
                ]);
            }

            return response()->json(['success' => true, 'message' => 'Batch configuration saved']);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }

    public function FetchCourseBatches(Request $request)
    {
        try {
            $query = \App\Models\CourseBatch::query();

            if ($request->department) {
                $query->where('department', $request->department);
            }
            if ($request->session) {
                $query->where('session', $request->session);
            }

            $batches = $query->orderBy('department')->orderBy('course')->orderBy('session')->get();

            $grouped = $batches->groupBy(function($batch) {
                return $batch->course . '_' . $batch->session;
            })->map(function($group) {
                $first = $group->first();
                $orderedMonths = $this->sortMonthsByCalendar($group->pluck('batch_month')->toArray());
                return [
                    'course' => $first->course,
                    'session' => $first->session,
                    'department' => $first->department,
                    'batch_months' => implode(', ', $orderedMonths),
                    'batch_type' => $this->calculateBatchType($orderedMonths),
                    'status' => $first->status,
                    'records' => $group->map(fn($b) => ['id' => $b->id, 'month' => $b->batch_month])->toArray()
                ];
            });

            return response()->json(['success' => true, 'data' => $grouped]);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'error' => $e->getMessage()], 500);
        }
    }

    /**
     * Sort month names in calendar order (January → December), accepting both
     * full and short month names (Jan, Feb, …). Unknown values sink to the end.
     */
    private function sortMonthsByCalendar(array $months): array
    {
        return \App\Support\MonthHelper::calendarSort($months);
    }

    private function calculateBatchType($batchMonths)
    {
        $count = count($batchMonths);
        if ($count >= 12) return 'Monthly';
        if ($count == 4) return 'Quarterly';
        if ($count == 2) return 'Semi-Annual';
        return 'Custom';
    }

    public function DeleteCourseBatch($id)
    {
        try {
            \App\Models\CourseBatch::findOrFail($id)->delete();
            return response()->json(['success' => true, 'message' => 'Batch deleted']);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'error' => $e->getMessage()], 500);
        }
    }

    public function DeleteCourseBatchByCourseSession(Request $request)
    {
        try {
            $request->validate([
                'course' => 'required|string',
                'session' => 'required|string',
            ]);

            $deleted = \App\Models\CourseBatch::where('course', $request->course)
                ->where('session', $request->session)
                ->delete();

            return response()->json(['success' => true, 'message' => "Deleted {$deleted} batch record(s)"]);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'error' => $e->getMessage()], 500);
        }
    }

    public function ToggleCourseBatchStatus(Request $request)
    {
        try {
            $request->validate([
                'course' => 'required|string',
                'session' => 'required|string',
            ]);

            $batch = \App\Models\CourseBatch::where('course', $request->course)
                ->where('session', $request->session)
                ->first();

            if (!$batch) {
                return response()->json(['success' => false, 'message' => 'Batch not found'], 404);
            }

            $newStatus = $batch->status === 'active' ? 'inactive' : 'active';

            \App\Models\CourseBatch::where('course', $request->course)
                ->where('session', $request->session)
                ->update(['status' => $newStatus]);

            return response()->json([
                'success' => true,
                'new_status' => $newStatus,
                'message' => 'Batch status changed to ' . ($newStatus === 'active' ? 'Active' : 'Inactive')
            ]);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }

    public function GetCourseDetails(Request $request)
    {
        $courseName = $request->input('course');

        if (!$courseName) {
            return response()->json([
                'success' => false,
                'error' => 'Course name required'
            ], 400);
        }

        try {
            $course = \App\Models\CreateCourse::where('academic_course_name', $courseName)->first();

            if (!$course) {
                return response()->json([
                    'success' => false,
                    'error' => 'Course not found'
                ], 404);
            }

            return response()->json([
                'success' => true,
                'course' => [
                    'name' => $course->academic_course_name,
                    'duration' => $course->choose_duration ?? 'N/A',
                    'eligibility' => $course->choose_eligibility ?? 'N/A',
                    'admission_fees' => $course->academic_admission_fees ?? 0,
                    'registration_fees' => $course->academic_registration_fees ?? 0,
                    'semoryearly_fees' => $course->academic_semoryearly_fees ?? 0,
                    'total_fees' => $course->academic_total_fees ?? 0
                ]
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'error' => 'Error fetching course details'
            ], 500);
        }
    }

    public function FetchOccupied(Request $request)
    {
        $seatQuery = \App\Models\CourseSeat::query();
        if ($request->department) $seatQuery->where('department', $request->department);
        if ($request->session)    $seatQuery->where('session', $request->session);
        $seats = $seatQuery->orderBy('department')->orderBy('course')->get();

        $result = $seats->map(function ($seat) {
            $state = SeatAvailabilityService::resolveForRow(SeatAvailabilityService::NEW_STUDENT, $seat);

            return [
                'id'          => $seat->id,
                'department'  => $seat->department,
                'course'      => $seat->course,
                'session'     => $seat->session,
                'year'        => $seat->year,
                'month'       => $seat->month,
                'total_seats' => $seat->total_seat,
                'occupied'    => $state['occupied'],
                'available'   => $state['available'],
                'unlimited'   => $state['unlimited'],
                'is_full'     => $state['full'],
            ];
        });

        return response()->json(['status' => 200, 'data' => $result]);
    }

    // ==================== PASSOUT STUDENTS ====================

    public function PassoutStudents()
    {
        return view("admindashboard.passout-students");
    }

    public function FetchPassoutStudents(Request $request)
    {
        $status = $request->query('status', 'pending');
        $query = PassoutStudent::with('institute');

        if ($status !== 'all') {
            $query->where('status', $status);
        }

        $passouts = $query->orderBy('created_at', 'desc')->paginate(20);

        return response()->json([
            'status' => 200,
            'passouts' => $passouts->map(function ($p) {
                $marksheetSummary = [];
                if ($p->status === 'pending') {
                    try {
                        $service = new PassoutService();
                        $rows = $service->getConsolidatedMarksheetData($p->enrollment_no, $p->student_type);
                        $marksheetSummary = $rows->groupBy('syllabus_year')->map(function ($yr) {
                            return [
                                'year' => $yr->first()->syllabus_year,
                                'subjects' => $yr->count(),
                            ];
                        })->values()->toArray();
                    } catch (\Exception $e) {
                        $marksheetSummary = [];
                    }
                }

                return [
                    'id' => $p->id,
                    'enrollment_no' => $p->enrollment_no,
                    'student_name' => $p->student_name,
                    'father_name' => $p->father_name,
                    'course_name' => $p->course_name,
                    'institute_name' => $p->institute_name,
                    'student_type' => $p->student_type,
                    'status' => $p->status,
                    'requested_at' => $p->created_at ? $p->created_at->format('d-m-Y H:i') : '',
                    'rejected_reason' => $p->rejected_reason,
                    'percentage' => $p->percentage ? (float) $p->percentage : null,
                    'division' => $p->division,
                    'result' => $p->result,
                    'passout_year' => $p->passout_year,
                    'marksheet_summary' => $marksheetSummary,
                ];
            }),
            'pagination' => [
                'current_page' => $passouts->currentPage(),
                'last_page' => $passouts->lastPage(),
                'total' => $passouts->total(),
            ],
        ]);
    }

    public function EligibilityCheck($enrollmentNo)
    {
        $service = new PassoutService();
        $result = $service->checkEligibility($enrollmentNo);
        return response()->json($result);
    }

    public function AdminDirectPassout(Request $request)
    {
        $request->validate([
            'enrollment_no' => 'required|string',
        ]);

        $adminId = Auth::guard('admin')->id();
        $service = new PassoutService();

        try {
            $passout = $service->adminDirectPassout($request->enrollment_no, $adminId);
            return response()->json([
                'status' => 200,
                'message' => 'Student passout approved successfully.',
                'passout' => ['id' => $passout->id, 'enrollment_no' => $passout->enrollment_no],
            ]);
        } catch (\Exception $e) {
            return response()->json(['status' => 400, 'message' => $e->getMessage()], 400);
        }
    }

    public function ApprovePassoutById($id)
    {
        $adminId = Auth::guard('admin')->id();
        $service = new PassoutService();

        try {
            $passout = $service->approvePassout($id, $adminId);
            return response()->json([
                'status' => 200,
                'message' => 'Passout approved. Percentage: ' . $passout->percentage . '%, Division: ' . $passout->division,
            ]);
        } catch (\Exception $e) {
            return response()->json(['status' => 400, 'message' => $e->getMessage()], 400);
        }
    }

    public function RejectPassoutById($id, Request $request)
    {
        $request->validate([
            'rejection_reason' => 'required|string|min:10',
        ]);

        $adminId = Auth::guard('admin')->id();
        $service = new PassoutService();

        try {
            $service->rejectPassout($id, $adminId, $request->rejection_reason);
            return response()->json(['status' => 200, 'message' => 'Passout request rejected.']);
        } catch (\Exception $e) {
            return response()->json(['status' => 400, 'message' => $e->getMessage()], 400);
        }
    }

    public function AdminConsolidatedMarksheet($enrollmentno)
    {
        $passout = PassoutStudent::where('enrollment_no', $enrollmentno)
            ->where('status', 'approved')
            ->first();

        if (!$passout) {
            abort(403, 'No approved passout record found.');
        }

        $service = new PassoutService();
        $data = $service->getConsolidatedMarksheet($enrollmentno);

        $service->logDocumentAccess(
            $enrollmentno, 'consolidated_marksheet', 'admin',
            Auth::guard('admin')->id() ?? 0
        );

        $studentsprofile = $this->findStudentByEnrollment($enrollmentno);
        $groupedByYear = $data['grouped_by_year'];
        $students = $data['grouped_by_year']->flatten(1)->first();
        $course = CreateCourse::where('academic_course_name', $passout->course_name)->first();
        $sign = AddSign::first();

        return view('admindashboard.consolidated-marksheet', compact(
            'groupedByYear', 'studentsprofile', 'course', 'sign', 'passout', 'students'
        ));
    }

    public function AdminMigrationCard(string $enrollmentno)
    {
        $passout = PassoutStudent::where('enrollment_no', $enrollmentno)
            ->where('status', 'approved')
            ->first();
        if (!$passout) abort(403);

        $service = new PassoutService();
        $service->logDocumentAccess($enrollmentno, 'migration_card', 'admin', Auth::guard('admin')->id() ?? 0);

        return $this->PassoutMigrationCard($enrollmentno);
    }

    public function AdminTranscriptCard(string $enrollmentno)
    {
        $passout = PassoutStudent::where('enrollment_no', $enrollmentno)
            ->where('status', 'approved')
            ->first();
        if (!$passout) abort(403);

        $service = new PassoutService();
        $service->logDocumentAccess($enrollmentno, 'transcript_card', 'admin', Auth::guard('admin')->id() ?? 0);

        return $this->PassoutTranscriptCard($enrollmentno);
    }

    private function getConsolidatedMarksheetData(string $enrollmentNo, string $studentType)
    {
        if (in_array($studentType, ['admin_student', 'institute_student'])) {
            return MarksheetSubmit::where('enrollment_no', $enrollmentNo)->get();
        }
        return OldMarksheetSubmit::where('enrollment_no', $enrollmentNo)->get();
    }

    public function InstituteListForDropdown()
    {
        $institutes = AddInstitute::select('id', 'institute_name')->orderBy('institute_name')->get();
        return response()->json(['status' => 200, 'institutes' => $institutes]);
    }

    public function SearchPassoutCandidates(Request $request)
    {
        $request->validate([
            'query' => 'nullable|string|max:100',
            'institute_id' => 'nullable|integer|exists:add_institute,id',
        ]);

        $searchTerm = trim($request->query('query', ''));
        $instituteId = $request->query('institute_id');

        if (mb_strlen($searchTerm) < 2 && !$instituteId) {
            return response()->json(['status' => 200, 'candidates' => []]);
        }

        $results = collect();
        $limit = 20;

        $alreadyPassout = PassoutStudent::whereIn('status', ['pending', 'approved'])
            ->pluck('enrollment_no')->toArray();

        // Admin-direct students
        if (!$instituteId) {
            $q = StudentPersonalDetails::query();
            if ($searchTerm !== '') {
                $q->where(function ($w) use ($searchTerm) {
                    $w->where('applicant_enrollment_no', 'like', "%{$searchTerm}%")
                      ->orWhere('applicant_first_name', 'like', "%{$searchTerm}%")
                      ->orWhere('applicant_last_name', 'like', "%{$searchTerm}%");
                });
            }
            $q->whereNotIn('applicant_enrollment_no', $alreadyPassout)
              ->limit($limit)->get()->each(function ($s) use (&$results) {
                $results->push([
                    'enrollment_no' => $s->applicant_enrollment_no,
                    'name' => trim($s->applicant_first_name . ' ' . $s->applicant_last_name),
                    'institute_name' => null,
                    'course_name' => $s->applicant_course,
                    'student_type' => 'admin_student',
                ]);
            });
        }

        // Institute students
        $iq = InstituteStudentPersonalDetails::query();
        if ($instituteId) {
            $institute = AddInstitute::find($instituteId);
            if ($institute) {
                $iq->where('institute_name', $institute->institute_name);
            }
        }
        if ($searchTerm !== '') {
            $iq->where(function ($w) use ($searchTerm) {
                $w->where('applicant_enrollment_no', 'like', "%{$searchTerm}%")
                  ->orWhere('applicant_first_name', 'like', "%{$searchTerm}%")
                  ->orWhere('applicant_last_name', 'like', "%{$searchTerm}%");
            });
        }
        $iq->whereNotIn('applicant_enrollment_no', $alreadyPassout)
           ->limit($limit)->get()->each(function ($s) use (&$results) {
            $results->push([
                'enrollment_no' => $s->applicant_enrollment_no,
                'name' => trim($s->applicant_first_name . ' ' . $s->applicant_last_name),
                'institute_name' => $s->institute_name,
                'course_name' => $s->applicant_course,
                'student_type' => 'institute_student',
            ]);
        });

        // Old admin students
        if (!$instituteId) {
            $oq = OldStudentfromNew::query();
            if ($searchTerm !== '') {
                $oq->where(function ($w) use ($searchTerm) {
                    $w->where('enrollment_no', 'like', "%{$searchTerm}%")
                      ->orWhere('old_name', 'like', "%{$searchTerm}%");
                });
            }
            $oq->whereNotIn('enrollment_no', $alreadyPassout)
               ->limit($limit)->get()->each(function ($s) use (&$results) {
                $results->push([
                    'enrollment_no' => $s->enrollment_no,
                    'name' => $s->old_name,
                    'institute_name' => null,
                    'course_name' => $s->old_course,
                    'student_type' => 'old_admin',
                ]);
            });
        }

        // Old institute students
        $oiq = OldStudentfromInstituteNew::query();
        if ($instituteId) {
            $institute = AddInstitute::find($instituteId);
            if ($institute) {
                $oiq->where('old_centre', $institute->institute_name);
            }
        }
        if ($searchTerm !== '') {
            $oiq->where(function ($w) use ($searchTerm) {
                $w->where('enrollment_no', 'like', "%{$searchTerm}%")
                  ->orWhere('old_name', 'like', "%{$searchTerm}%");
            });
        }
        $oiq->whereNotIn('enrollment_no', $alreadyPassout)
            ->limit($limit)->get()->each(function ($s) use (&$results) {
            $results->push([
                'enrollment_no' => $s->enrollment_no,
                'name' => $s->old_name,
                'institute_name' => $s->old_centre,
                'course_name' => $s->old_course,
                'student_type' => 'old_institute',
            ]);
        });

        return response()->json([
            'status' => 200,
            'candidates' => $results->take(20)->values(),
        ]);
    }

    /**
     * Passout documents (certificate, transcript, migration, consolidated marksheet) show
     * personal data, so they are not open to anyone who types an enrollment number: only
     * the admin, the student's own study centre, the student signed in to the portal, or a
     * browser that proved the enrollment number with the date of birth (Verify Enrollment).
     */
    public static function canSeePassoutDocs(string $enrollment): bool
    {
        if (Auth::guard('admin')->check()) {
            return true;
        }
        if (session('student_login') && (string) session('student_enrollment') === $enrollment) {
            return true;
        }
        if (in_array($enrollment, (array) session('passout_docs_ok', []), true)) {
            return true;
        }
        if ($centre = Auth::guard('center')->user()) {
            return PassoutStudent::where('enrollment_no', $enrollment)
                ->where(fn ($q) => $q->where('institute_id', $centre->id)->orWhere('institute_name', $centre->institute_name))->exists();
        }

        return false;
    }

    public function ConsolidatedMarksheet($enrollmentno)
    {
        abort_unless(self::canSeePassoutDocs((string) $enrollmentno), 403, 'Please sign in to the student portal (or verify the enrollment number with the date of birth) to see this document.');
        $passout = PassoutStudent::where("enrollment_no", $enrollmentno)
            ->where("status", "approved")
            ->first();

        if (!$passout) {
            abort(403, 'No approved passout record found for this enrollment number.');
        }

        $studentsprofile = $this->findStudentByEnrollment($enrollmentno);
        if (!$studentsprofile) {
            abort(404, "Student not found");
        }

        $students = MarksheetSubmit::where(
            "enrollment_no",
            $enrollmentno,
        )->get();
        $groupedByYear = $students->groupBy("syllabus_year");
        $courseName = $studentsprofile->applicant_course ?? $studentsprofile->online_applicant_chcourse ?? null;
        $course = $courseName ? $this->findCourseByName($courseName) : null;
        $student = $students->first();
        $sign = AddSign::first();

        return view(
            "admindashboard.consolidated-marksheet",
            compact(
                "groupedByYear",
                "student",
                "studentsprofile",
                "course",
                "sign",
                "passout",
            ),
        );
    }

    public function PassoutMigrationCard($enrollmentno)
    {
        abort_unless(self::canSeePassoutDocs((string) $enrollmentno), 403, 'Please sign in to the student portal (or verify the enrollment number with the date of birth) to see this document.');
        $passout = PassoutStudent::where("enrollment_no", $enrollmentno)
            ->where("status", "approved")
            ->first();

        if (!$passout) {
            abort(403, 'No approved passout record found for this enrollment number.');
        }

        $studentsprofile = $this->findStudentByEnrollment($enrollmentno);
        if (!$studentsprofile) {
            abort(404, "Student not found");
        }

        $students = MarksheetSubmit::where(
            "enrollment_no",
            $enrollmentno,
        )->get();
        $courseName = $studentsprofile->applicant_course ?? $studentsprofile->online_applicant_chcourse ?? null;
        $course = $courseName ? $this->findCourseByName($courseName) : null;
        $sign = AddSign::first();

        return view(
            "admindashboard.passout-migration",
            compact("studentsprofile", "course", "sign", "passout", "students"),
        );
    }

    public function PassoutTranscriptCard($enrollmentno)
    {
        abort_unless(self::canSeePassoutDocs((string) $enrollmentno), 403, 'Please sign in to the student portal (or verify the enrollment number with the date of birth) to see this document.');
        $passout = PassoutStudent::where("enrollment_no", $enrollmentno)
            ->where("status", "approved")
            ->first();

        if (!$passout) {
            abort(403, 'No approved passout record found for this enrollment number.');
        }

        $studentsprofile = $this->findStudentByEnrollment($enrollmentno);
        if (!$studentsprofile) {
            abort(404, "Student not found");
        }

        $students = MarksheetSubmit::where(
            "enrollment_no",
            $enrollmentno,
        )->get();
        $groupedByYear = $students->groupBy("syllabus_year");
        $courseName = $studentsprofile->applicant_course ?? $studentsprofile->online_applicant_chcourse ?? null;
        $course = $courseName ? $this->findCourseByName($courseName) : null;
        $sign = AddSign::first();

        return view(
            "admindashboard.passout-transcript",
            compact(
                "groupedByYear",
                "studentsprofile",
                "course",
                "sign",
                "passout",
                "students",
            ),
        );
    }

    public function PassoutCertificate($enrollmentno)
    {
        abort_unless(self::canSeePassoutDocs((string) $enrollmentno), 403, 'Please sign in to the student portal (or verify the enrollment number with the date of birth) to see this document.');
        $passout = PassoutStudent::where("enrollment_no", $enrollmentno)
            ->where("status", "approved")
            ->first();

        if (!$passout) {
            abort(403, 'No approved passout record found for this enrollment number.');
        }

        $studentData = $this->findStudentByEnrollment($enrollmentno);
        if (!$studentData) {
            abort(404, "Student not found");
        }

        $sign = AddSign::first();
        $students = MarksheetSubmit::where(
            "enrollment_no",
            $enrollmentno,
        )->first();
        $courseName = $studentData->applicant_course ?? $studentData->online_applicant_chcourse ?? null;
        $duration = $courseName ? $this->findCourseByName($courseName) : null;

        return view(
            "admindashboard.passout-certificate",
            compact("studentData", "sign", "students", "duration", "passout"),
        );
    }

    // ─── Wallet Methods ────────────────────────────────────────

    public function WalletIndex()
    {
        $institutes = AddInstitute::with(['wallet', 'walletCreditRequests'])
            ->get()
            ->map(function ($institute) {
                $wallet = $institute->wallet;
                return [
                    'id' => $institute->id,
                    'institute_name' => $institute->institute_name,
                    'institute_email' => $institute->institute_email,
                    'balance' => $wallet ? (float) $wallet->balance : 0.00,
                    'total_credited' => $wallet ? (float) $wallet->total_credited : 0.00,
                    'total_debited' => $wallet ? (float) $wallet->total_debited : 0.00,
                    'pending_requests' => $institute->walletCreditRequests->where('status', 'pending')->count(),
                ];
            });

        return response()->json([
            'status' => 200,
            'institutes' => $institutes,
        ]);
    }

    public function DirectTopUp(Request $request)
    {
        $request->validate([
            'institute_id' => 'required|exists:add_institute,id',
            'amount' => 'required|numeric|min:1|max:9999999',
            'note' => 'required|string|max:500',
        ], [
            'institute_id.required' => 'Please select an institute.',
            'institute_id.exists' => 'Selected institute does not exist.',
            'amount.required' => 'Please enter amount.',
            'amount.numeric' => 'Amount must be a number.',
            'amount.min' => 'Amount must be at least 1.',
            'amount.max' => 'Amount must not exceed 99,99,999.',
            'note.required' => 'Please enter a note.',
        ]);

        $adminUser = Auth::guard('admin')->user();

        $walletService = new WalletService();
        $transaction = $walletService->credit(
            (int) $request->institute_id,
            (float) $request->amount,
            'admin_topup',
            $request->note,
            'admin',
            $adminUser ? $adminUser->id : null,
            null
        );

        return response()->json([
            'status' => 200,
            'message' => 'Top-up successful. New balance: ' . $transaction->balance_after,
            'new_balance' => $transaction->balance_after,
        ]);
    }

    public function PendingRequests()
    {
        $requests = WalletCreditRequest::with('institute')
            ->where('status', 'pending')
            ->orderBy('requested_at', 'asc')
            ->get()
            ->map(function ($req) {
                return [
                    'id' => $req->id,
                    'institute_id' => $req->institute_id,
                    'institute_name' => $req->institute->institute_name ?? 'N/A',
                    'requested_amount' => (float) $req->requested_amount,
                    'payment_reference' => $req->payment_reference,
                    'payment_mode' => $req->payment_mode,
                    'payment_date' => ($req->payment_date instanceof \DateTimeInterface) ? $req->payment_date->format('d-m-Y') : ($req->payment_date ? (string)$req->payment_date : ''),
                    'payment_screenshot' => $req->payment_screenshot,
                    // Wallet screens show IST, not the UTC the ledger stores.
                    'requested_at' => $this->istTime($req->requested_at),
                ];
            });

        return response()->json([
            'status' => 200,
            'requests' => $requests,
        ]);
    }

    public function ApproveRequest($id, Request $request)
    {
        $request->validate([
            'admin_note' => 'nullable|string|max:500',
        ]);

        return DB::transaction(function () use ($id, $request) {
            $creditRequest = WalletCreditRequest::where('id', $id)
                ->lockForUpdate()
                ->first();

            if (!$creditRequest) {
                return response()->json(['status' => 404, 'message' => 'Credit request not found.'], 404);
            }

            if ($creditRequest->status !== 'pending') {
                return response()->json(['status' => 400, 'message' => 'This request has already been processed.'], 400);
            }

            $adminUser = Auth::guard('admin')->user();

            $creditRequest->status = 'approved';
            $creditRequest->admin_note = $request->admin_note;
            $creditRequest->actioned_at = now();
            $creditRequest->actioned_by = $adminUser ? $adminUser->id : null;
            $creditRequest->save();

            $walletService = new WalletService();
            $walletService->credit(
                $creditRequest->institute_id,
                (float) $creditRequest->requested_amount,
                'credit_request_approved',
                $request->admin_note,
                'admin',
                $adminUser ? $adminUser->id : null,
                (string) $creditRequest->id
            );

            return response()->json([
                'status' => 200,
                'message' => 'Credit request approved successfully.',
            ]);
        });
    }

    public function RejectRequest($id, Request $request)
    {
        $request->validate([
            'admin_note' => 'required|string|max:500',
        ], [
            'admin_note.required' => 'Please provide a reason for rejection.',
        ]);

        return DB::transaction(function () use ($id, $request) {
            $creditRequest = WalletCreditRequest::where('id', $id)
                ->lockForUpdate()
                ->first();

            if (!$creditRequest) {
                return response()->json(['status' => 404, 'message' => 'Credit request not found.'], 404);
            }

            if ($creditRequest->status !== 'pending') {
                return response()->json(['status' => 400, 'message' => 'This request has already been processed.'], 400);
            }

            $adminUser = Auth::guard('admin')->user();

            $creditRequest->status = 'rejected';
            $creditRequest->admin_note = $request->admin_note;
            $creditRequest->actioned_at = now();
            $creditRequest->actioned_by = $adminUser ? $adminUser->id : null;
            $creditRequest->save();

            return response()->json([
                'status' => 200,
                'message' => 'Credit request rejected.',
            ]);
        });
    }

    public function InstituteTransactions($instituteId)
    {
        $transactions = WalletTransaction::where('institute_id', $instituteId)
            ->orderBy('created_at', 'desc')
            ->paginate(20);

        return response()->json([
            'status' => 200,
            'transactions' => $transactions->map(function ($txn) {
                return [
                    'id' => $txn->id,
                    'type' => $txn->type,
                    'amount' => (float) $txn->amount,
                    'balance_before' => (float) $txn->balance_before,
                    'balance_after' => (float) $txn->balance_after,
                    'purpose' => $txn->purpose,
                    'purpose_label' => \App\Support\WalletPurpose::label($txn->purpose),
                    'shows_mode_badge' => \App\Support\WalletPurpose::showsModeBadge($txn->purpose),
                    'document_mode' => $txn->document_mode,
                    'reference_id' => $txn->reference_id,
                    'reference_label' => $txn->referenceLabel(),
                    'note' => $txn->note,
                    'performed_by_type' => $txn->performed_by_type,
                    // Wallet screens show IST, not the UTC the ledger stores.
                    'created_at' => $this->istTime($txn->created_at),
                ];
            }),
            'pagination' => [
                'current_page' => $transactions->currentPage(),
                'last_page' => $transactions->lastPage(),
                'total' => $transactions->total(),
            ],
        ]);
    }

    public function FetchLandingStatistics()
    {
        $stats = LandingStatistic::all()->keyBy('stat_key');

        // Live DB counts, computed once for the whole site (home page and the
        // Infographics & Reports page read the very same numbers).
        $dynamicCounts = \App\Support\LandingStats::dynamic();

        $result = [];
        foreach (['courses', 'students', 'placements', 'members', 'study_centers', 'unique_visitors'] as $key) {
            $stat = $stats->get($key);
            $result[] = [
                'id' => $stat ? $stat->id : null,
                'stat_key' => $key,
                'stat_value' => $stat ? $stat->stat_value : 0,
                'use_dynamic' => $stat ? $stat->use_dynamic : false,
                'dynamic_count' => $dynamicCounts[$key] ?? 0,
                'display_value' => ($stat && $stat->use_dynamic) ? $dynamicCounts[$key] : ($stat ? $stat->stat_value : 0),
            ];
        }

        return response()->json($result);
    }

    public function UpdateLandingStatistics(Request $request)
    {
        $request->validate([
            'stat_key' => 'required|string',
            'stat_value' => 'required|integer|min:0',
            'use_dynamic' => 'required|in:0,1',
        ]);

        LandingStatistic::updateOrCreate(
            ['stat_key' => $request->stat_key],
            [
                'stat_value' => $request->stat_value,
                'use_dynamic' => $request->use_dynamic == '1',
            ]
        );

        return response()->json([
            'status' => 200,
            'message' => 'Statistics updated successfully',
        ]);
    }

    // ========== INSTITUTE MARKSHEET APPROVAL FLOW ==========

    /**
     * Fetch all institute student admissions for admin panel
     */
    public function FetchInstituteAdmissions(Request $request)
    {
        $query = InstituteStudentPersonalDetails::select(
            'id', 'application_no', 'applicant_enrollment_no', 'applicant_first_name', 'applicant_last_name',
            'applicant_father_name', 'applicant_mother_name', 'applicant_mobile_no',
            'applicant_email_id', 'applicant_dob', 'applicant_gender', 'applicant_religion',
            'applicant_caste', 'applicant_physicallychallenged', 'applicant_blood_grp',
            'applicant_aadhaar_no', 'applicant_aadhaar', 'applicant_signature',
            'applicant_nationality', 'applicant_district', 'applicant_city', 'applicant_state', 'applicant_zip', 'applicant_village', 'applicant_post',
            'applicant_course_department', 'applicant_course', 'applicant_course_month',
            'applicant_course_session', 'applicant_course_year', 'applicant_profile', 'institute_name', 'status', 'rejected_reason',
            'category_document', 'disability_document'
        );

        if ($request->filled('institute')) {
            $query->where('institute_name', $request->institute);
        }
        if ($request->filled('session')) {
            $query->where('applicant_course_session', $request->session);
        }
        if ($request->filled('batch')) {
            $query->where('applicant_course_month', $request->batch);
        }
        if ($request->filled('search')) {
            $s = $request->search;
            $query->where(function ($q) use ($s) {
                $q->where('application_no', 'like', "%{$s}%")
                  ->orWhere('applicant_enrollment_no', 'like', "%{$s}%")
                  ->orWhere('applicant_first_name', 'like', "%{$s}%")
                  ->orWhere('applicant_last_name', 'like', "%{$s}%");
            });
        }
        if ($request->filled('status')) {
            $status = strtolower($request->status);

            if ($status === 'pending') {
                $query->where(function ($q) use ($status) {
                    $q->whereNull('status')
                      ->orWhere('status', '')
                      ->orWhereRaw('LOWER(status) = ?', [$status]);
                });
                // Only show in pending if academic details have been submitted
                $query->where(function ($q) {
                    $q->whereIn('applicant_enrollment_no', function ($sub) {
                        $sub->select('student_enrollment_no_one')->from('studentacademicdetails');
                    })->orWhereIn('application_no', function ($sub) {
                        $sub->select('student_enrollment_no_one')->from('studentacademicdetails');
                    });
                });
            } elseif ($status === 'rejected') {
                $query->where(function ($q) use ($status) {
                    $q->whereRaw('LOWER(status) = ?', [$status])
                      ->orWhereRaw('LOWER(status) = ?', ['reject']);
                });
            } else {
                $query->whereRaw('LOWER(status) = ?', [$status]);
            }
        }

        // Month filter (by updated_at — reflects when admin approved)
        if ($request->filled('month') && $request->month !== 'all') {
            $monthParts = explode('-', $request->month);
            if (count($monthParts) === 2) {
                $query->whereYear('updated_at', $monthParts[0])
                      ->whereMonth('updated_at', $monthParts[1]);
            }
        } elseif (!$request->filled('month') || $request->month === '') {
            // Default: show current month only
            $query->whereYear('updated_at', now()->year)
                  ->whereMonth('updated_at', now()->month);
        }

        $results = $query->orderByDesc('id')->get();

        // Flag students who came from online admission
        $onlineEnrollments = OnlineApplication::whereNotNull('online_applicant_enrollment_no')
            ->pluck('online_applicant_enrollment_no')
            ->map(fn ($e) => trim($e))
            ->filter()
            ->values();
        $results->each(function ($student) use ($onlineEnrollments) {
            $student->is_online = $onlineEnrollments->contains($student->applicant_enrollment_no);
        });

        return response()->json($results);
    }

    /**
     * Fetch pending marksheets (per-semester with status = 'submitted')
     */
    public function AdminInstituteMarksheetSemesterSave(Request $request)
    {
        $enrollmentNo = $request->input('enrollment_no');
        $syllabusYear = $request->input('syllabus_year');

        $student = InstituteStudentPersonalDetails::where('applicant_enrollment_no', $enrollmentNo)->first();
        if (!$student) {
            return response()->json(['status' => 404, 'message' => 'Student not found.'], 404);
        }

        $studentName  = $request->input('student_name');
        $courseName   = $request->input('course_name');
        $subjects     = $request->input('subjects', []);
        $theoryMax    = $request->input('theory_max_marks', []);
        $practicalMax = $request->input('practical_max_marks', []);
        $theoryMarks  = $request->input('theory_marks', []);
        $practicalMks = $request->input('practical_marks', []);
        $totalMarks   = $request->input('total_marks', []);
        $results      = $request->input('result', []);
        $grades       = $request->input('grade', []);
        $gradePoints  = $request->input('grade_point', []);

        // Sanitize NA / N.A. / XX / N/A values to null for integer columns
        $sanitizeNa = fn($v) => (is_string($v) && preg_match('/^(n\.?\/?a\.?|xx|na\.?|n\/a)$/i', trim($v))) ? null : $v;
        foreach ($subjects as $idx => $subject) {
            if (empty($subject)) continue;
            $theoryMax[$idx]    = $sanitizeNa($theoryMax[$idx] ?? null);
            $practicalMax[$idx] = $sanitizeNa($practicalMax[$idx] ?? null);
            $theoryMarks[$idx]  = $sanitizeNa($theoryMarks[$idx] ?? null);
            $practicalMks[$idx] = $sanitizeNa($practicalMks[$idx] ?? null);
        }

        // Max-marks validation: marks must not exceed the subject's max (NA components skipped)
        foreach ($subjects as $idx => $subject) {
            if (empty($subject)) continue;
            $tMaxRaw = $theoryMax[$idx] ?? null;
            $pMaxRaw = $practicalMax[$idx] ?? null;
            $tMarksRaw = $theoryMarks[$idx] ?? null;
            $pMarksRaw = $practicalMks[$idx] ?? null;
            $tMax = (is_numeric($tMaxRaw) && $tMaxRaw > 0) ? (float) $tMaxRaw : null;
            $pMax = (is_numeric($pMaxRaw) && $pMaxRaw > 0) ? (float) $pMaxRaw : null;
            $tMarks = is_numeric($tMarksRaw) ? (float) $tMarksRaw : null;
            $pMarks = is_numeric($pMarksRaw) ? (float) $pMarksRaw : null;
            if ($tMax !== null && $tMarks !== null && $tMarks > $tMax) {
                return response()->json(['status' => 422, 'message' => "Theory marks for '{$subject}' cannot exceed {$tMax}."], 422);
            }
            if ($pMax !== null && $pMarks !== null && $pMarks > $pMax) {
                return response()->json(['status' => 422, 'message' => "Practical marks for '{$subject}' cannot exceed {$pMax}."], 422);
            }
        }

        // Exam-held: required for approval (same pattern as old/22-26 admin save)
        $examHeldId = (int) $request->input('exam_held_id', 0);
        $examHeld = $examHeldId ? ExamHeld::find($examHeldId) : null;
        if (!$examHeld) {
            $existingSem = MarksheetSemester::where('enrollment_no', $enrollmentNo)
                ->where('syllabus_year', $syllabusYear)
                ->first();
            if ($existingSem && $existingSem->exam_held_id) {
                $examHeld = ExamHeld::find($existingSem->exam_held_id);
            } else {
                return response()->json([
                    'status' => 422,
                    'message' => 'Please select an Exam Held before saving & auto-approving this semester.',
                ], 422);
            }
        }
        $examHeldDate = $examHeld ? $this->parseExamHeldDate($examHeld->exam_held) : null;

        $document = app(StudentDocumentService::class)->issue(
            $enrollmentNo, 'institute', 'marksheet', (string) $syllabusYear, 'MS'
        );

        foreach ($subjects as $idx => $subject) {
            if (empty($subject)) continue;
            if (empty($theoryMarks[$idx]) && empty($practicalMks[$idx]) && empty($totalMarks[$idx])) continue;

            $existing = MarksheetSubmit::where('enrollment_no', $enrollmentNo)
                ->where('syllabus_year', $syllabusYear)
                ->where('subject_name', $subject)
                ->first();

            $serialNo = $document->serial_no;
            $barCode  = $document->barcode_value;

            MarksheetSubmit::updateOrCreate(
                [
                    'enrollment_no' => $enrollmentNo,
                    'syllabus_year' => $syllabusYear,
                    'subject_name'  => $subject,
                ],
                [
                    'student_name'        => $studentName,
                    'father_name'         => '',
                    'course_name'         => $courseName,
                    'theory_max_marks'    => $theoryMax[$idx] ?? null,
                    'practical_max_marks' => $practicalMax[$idx] ?? null,
                    'theory_marks'        => $theoryMarks[$idx] ?? null,
                    'practical_marks'     => $practicalMks[$idx] ?? null,
                    'total_marks'         => $totalMarks[$idx] ?? null,
                    'result'              => $results[$idx] ?? null,
                    'grade'               => $grades[$idx] ?? null,
                    'grade_point'         => $gradePoints[$idx] ?? null,
                    'serial_no'           => $serialNo,
                    'bar_code'            => $barCode,
                    'exam_held_date'      => $examHeldDate,
                    'date_of_issue'       => $examHeld?->date_of_issue,
                    'main_dateofissue'    => $examHeld?->date_of_issue,
                    'main_examheld'       => $examHeldDate,
                ]
            );
        }

        // Auto-approve the semester (no approval flow needed for admin)
        MarksheetSemester::updateOrCreate(
            [
                'enrollment_no' => $enrollmentNo,
                'syllabus_year' => $syllabusYear,
            ],
            [
                'semester_label'       => $syllabusYear,
                'marksheet_status'     => 'approved',
                'approved_at'          => now(),
                'rejected_reason'      => null,
                'exam_held_id'         => $examHeld?->id,
                'exam_held_date'       => $examHeld?->exam_held,
                'date_of_publication'  => $examHeld?->date_of_publication,
                'date_of_issue'        => $examHeld?->date_of_issue,
            ]
        );

        return response()->json([
            'status' => 200,
            'message' => 'Semester marks saved and auto-approved successfully!',
            'semester_status' => 'approved',
        ]);
    }

    public function FetchPendingMarksheets(Request $request)
    {
        // No-syllabus departments have no marksheet flow
        $noSyllabusDepts = \App\Models\CreateDepartment::where('has_syllabus', false)->pluck('academic_department_name')->all();

        $query = MarksheetSemester::where('marksheet_semesters.marksheet_status', 'submitted')
            ->join('institutestudentpersonaldetails', 'marksheet_semesters.enrollment_no', '=', 'institutestudentpersonaldetails.applicant_enrollment_no')
            ->whereNotIn('institutestudentpersonaldetails.applicant_course_department', $noSyllabusDepts)
            ->select(
                'marksheet_semesters.id as semester_id',
                'marksheet_semesters.enrollment_no',
                'marksheet_semesters.syllabus_year',
                'marksheet_semesters.semester_label',
                'marksheet_semesters.submitted_at',
                'institutestudentpersonaldetails.applicant_first_name',
                'institutestudentpersonaldetails.applicant_last_name',
                'institutestudentpersonaldetails.institute_name',
                'institutestudentpersonaldetails.applicant_course',
                'institutestudentpersonaldetails.applicant_course_session',
                'institutestudentpersonaldetails.applicant_course_year',
                'institutestudentpersonaldetails.applicant_course_month',
                'institutestudentpersonaldetails.applicant_course_department',
                'marksheet_semesters.exam_held_date'
            );

        if ($request->filled('institute')) {
            $query->where('institutestudentpersonaldetails.institute_name', $request->institute);
        }

        if ($request->filled('search')) {
            $s = $request->search;
            $query->where(function ($q) use ($s) {
                $q->where('marksheet_semesters.enrollment_no', 'like', "%{$s}%")
                  ->orWhere('institutestudentpersonaldetails.applicant_first_name', 'like', "%{$s}%")
                  ->orWhere('institutestudentpersonaldetails.applicant_last_name', 'like', "%{$s}%");
            });
        }

        $semesters = $query->orderBy('marksheet_semesters.submitted_at', 'desc')->get();

        return response()->json(['status' => 200, 'semesters' => $semesters]);
    }

    /**
     * Fetch approved marksheets (per-semester with status = 'approved')
     */
    public function FetchApprovedMarksheets(Request $request)
    {
        // No-syllabus departments have no marksheet flow
        $noSyllabusDepts = \App\Models\CreateDepartment::where('has_syllabus', false)->pluck('academic_department_name')->all();

        $query = MarksheetSemester::where('marksheet_semesters.marksheet_status', 'approved')
            ->join('institutestudentpersonaldetails', 'marksheet_semesters.enrollment_no', '=', 'institutestudentpersonaldetails.applicant_enrollment_no')
            ->whereNotIn('institutestudentpersonaldetails.applicant_course_department', $noSyllabusDepts)
            ->select(
                'marksheet_semesters.id as semester_id',
                'marksheet_semesters.enrollment_no',
                'marksheet_semesters.syllabus_year',
                'marksheet_semesters.semester_label',
                'marksheet_semesters.approved_at',
                'marksheet_semesters.exam_held_date',
                'marksheet_semesters.date_of_issue',
                'institutestudentpersonaldetails.applicant_first_name',
                'institutestudentpersonaldetails.applicant_last_name',
                'institutestudentpersonaldetails.institute_name',
                'institutestudentpersonaldetails.applicant_course',
                'institutestudentpersonaldetails.applicant_course_session',
                'institutestudentpersonaldetails.applicant_course_year',
                'institutestudentpersonaldetails.applicant_course_month'
            );

        if ($request->filled('institute')) {
            $query->where('institutestudentpersonaldetails.institute_name', $request->institute);
        }

        if ($request->filled('search')) {
            $s = $request->search;
            $query->where(function ($q) use ($s) {
                $q->where('marksheet_semesters.enrollment_no', 'like', "%{$s}%")
                  ->orWhere('institutestudentpersonaldetails.applicant_first_name', 'like', "%{$s}%")
                  ->orWhere('institutestudentpersonaldetails.applicant_last_name', 'like', "%{$s}%");
            });
        }

        // Month filter (by approved_at) — "this"/"" (the UI default, "-- Current
        // Month --") shows only semesters approved in the current month, "all"
        // disables the filter, "YYYY-MM" filters that exact month.
        $monthFilter = $request->input('month', 'this');
        if ($monthFilter === null || $monthFilter === '') {
            $monthFilter = 'this';
        }
        if ($monthFilter !== 'all') {
            if ($monthFilter === 'this') {
                $query->whereYear('marksheet_semesters.approved_at', now()->year)
                      ->whereMonth('marksheet_semesters.approved_at', now()->month);
            } else {
                $monthParts = explode('-', $monthFilter);
                if (count($monthParts) === 2) {
                    $query->whereYear('marksheet_semesters.approved_at', $monthParts[0])
                          ->whereMonth('marksheet_semesters.approved_at', $monthParts[1]);
                }
            }
        }

        $semesters = $query->orderBy('marksheet_semesters.approved_at', 'desc')->get();

        return response()->json(['status' => 200, 'semesters' => $semesters]);
    }

    /**
     * Fetch distinct months (YYYY-MM) that have approved admission records.
     * Used to populate the month filter dropdown dynamically.
     */
    public function FetchApprovedAdmissionMonths(Request $request)
    {
        $query = InstituteStudentPersonalDetails::where('status', 'approved')
            ->selectRaw('DISTINCT YEAR(updated_at) as yr, MONTH(updated_at) as mo')
            ->whereNotNull('updated_at')
            ->orderBy('yr', 'desc')
            ->orderBy('mo', 'desc');

        if ($request->filled('institute')) {
            $query->where('institute_name', $request->institute);
        }

        $months = $query->get()->map(function ($row) {
            $date = \Carbon\Carbon::create($row->yr, $row->mo, 1);
            return [
                'value' => sprintf('%04d-%02d', $row->yr, $row->mo),
                'label' => $date->format('F Y'),
            ];
        });

        return response()->json(['status' => 200, 'months' => $months]);
    }

    /**
     * Fetch distinct months (YYYY-MM) that have approved marksheet records.
     * Used to populate the month filter dropdown dynamically.
     */
    public function MarksheetBack()
    {
        // Convert background image to base64 (Dompdf cannot load external CSS background URLs)
        $bgBase64 = null;
        $bgPath = public_path('assets/images/marksheetback.png');
        if (file_exists($bgPath)) {
            $ext = strtolower(pathinfo($bgPath, PATHINFO_EXTENSION));
            $mime = $ext === 'jpg' ? 'jpeg' : $ext;
            $bgBase64 = 'data:image/' . $mime . ';base64,' . base64_encode(file_get_contents($bgPath));
        }

        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('pdf.marksheet-back', compact('bgBase64'));
        $pdf->setPaper('A4', 'portrait');
        return $pdf->stream('marksheet-back.pdf');
    }

    /**
     * Old-student marksheet back side (admin only) — standalone A4 sheet built
     * from the 'old student back marksheet' design. The Director signature is
     * dynamic and comes from the Add Sign modal (add_sign.director_academics).
     */
    public function OldMarksheetBack()
    {
        $sign = AddSign::first();

        return view('admindashboard.old-marksheet-back', compact('sign'));
    }

    /**
     * 22-26 marksheet back side (admin only) — standalone A4 sheet, exact copy
     * of the institute marksheet approved back design (pdf/marksheet-back).
     */
    public function View226MarksheetBack()
    {
        return view('admindashboard.226-marksheet-back');
    }

    /**
     * View / generate certificate for a 22-26 student (every course marksheet
     * approved) — uses the INSTITUTE MENU certificate design
     * (institute-student-certificate), with 22-26 data.
     */
    public function View226Certificate($enrollmentno)
    {
        $student = OldStudentfromInstituteNew226::where('enrollment_no', $enrollmentno)->first();
        if (!$student) {
            $student = OldStudentfromNew226::where('enrollment_no', $enrollmentno)->first();
        }
        if (!$student) {
            abort(404, 'Student not found.');
        }
        $sign = AddSign::first();
        $marksheets = $student->marksheets226;
        $firstMarksheet = $marksheets->first();
        $institute = $student->institute;

        // Duration: same pattern as the old student certificate — the course's
        // duration lives in the 22-26 academic course table
        // (clg_skill_development_22_26.duration), NOT clg_subject_22_26 (which is
        // empty for many legacy courses). Fall back to the syllabus row only when
        // the course record has no duration.
        $duration = ClgSubject::matchedDuration($student->old_course, $student->old_duration ?? null)
            ?: \App\Models\ClgSkillDevelopment226::where('course', $student->old_course)
                ->whereNotNull('duration')
                ->where('duration', '!=', '')
                ->value('duration')
            ?: ClgSubject::forCourse($student->old_course, $student->old_duration ?? null)
                ->where('deleted', 0)
                ->whereNotNull('duration')
                ->where('duration', '!=', '')
                ->value('duration')
            ?: '';

        // Certificate identity: the certificate's OWN pair (minted when the
        // last marksheet was approved). Legacy 22-26 students keep their
        // authentic legacy certificate_serial_no (already imported into
        // serial_no); new admissions get a freshly minted pair.
        $serialNo = $student->certificate_serial_no
            ?: $student->serial_no
            ?: ($firstMarksheet?->serial_no ?? '');
        $barcodeValue = $student->certificate_barcode
            ?: $student->bar_code
            ?: $student->enrollment_no;

        // Certificate no: for legacy (old) students use the certificate_no archived
        // in the admission table (e.g. "01095"); otherwise generate CERT/YYYY/serial.
        $legacyCertNo = '';
        if (!empty($student->legacy_clg_admission_id)) {
            $legacyCertNo = trim((string) (\App\Models\ClgAdmission226::find($student->legacy_clg_admission_id)?->certificate_no ?? ''));
        }
        $certificateNo = $legacyCertNo !== ''
            ? $legacyCertNo
            : ($serialNo ? 'CERT/' . date('Y') . '/' . $serialNo : '');

        // The LAST marksheet (final course year) drives both the issue date and
        // the exam month/year below. A student with 2–4 marksheets each has its
        // own date_of_issue; the certificate must show the FINAL marksheet's,
        // not whichever row happened to come first out of the database (the
        // marksheets226 relation has no explicit ordering). Sorted by
        // syllabus_year — the same ordering the exam month/year relies on.
        $lastMarksheet = $marksheets->sortBy('syllabus_year')->last();

        // ── Issue date ──
        // Priority: (1) date_of_issue from the LAST marksheet (falling back to
        // the most recent earlier marksheet that has one), (2) latest
        // date_of_issue/approved_at from semester statuses, (3) last resort:
        // batch start month + admission year (month-level only).
        $issueDate = null;
        $marksheetDoi = trim((string) ($lastMarksheet?->getRawOriginal('date_of_issue') ?? ''));
        if ($marksheetDoi === '') {
            // Last marksheet has no issue date — walk back newest → oldest.
            $marksheetDoi = $marksheets
                ->sortByDesc('syllabus_year')
                ->map(fn ($m) => trim((string) $m->getRawOriginal('date_of_issue')))
                ->first(fn ($v) => $v !== '') ?? '';
        }
        if ($marksheetDoi) {
            try {
                $issueDate = \Carbon\Carbon::createFromFormat('d-m-Y', $marksheetDoi);
            } catch (\Throwable $e) {
                try { $issueDate = \Carbon\Carbon::parse($marksheetDoi); } catch (\Throwable $e2) {}
            }
        }
        $batchMonth = $student->old_months ?? null;
        $admissionYear = $student->year ?: ($student->old_session ?? null);
        // Fallback: latest date_of_issue from approved semesters
        if (!$issueDate) {
            $semStatuses = $student->semesterStatuses226;
            $dates = $semStatuses->sortByDesc('approved_at')->first() ?: $semStatuses->last();
            if ($dates && $dates->date_of_issue) {
                try { $issueDate = \Carbon\Carbon::parse($dates->date_of_issue); } catch (\Throwable $e) {}
            }
        }
        if (!$issueDate && isset($dates)) {
            if ($dates && $dates->approved_at) {
                try { $issueDate = \Carbon\Carbon::parse($dates->approved_at); } catch (\Throwable $e) {}
            }
        }
        // Last resort: batch month + admission year (e.g. "January 2026")
        if (!$issueDate && $batchMonth && $admissionYear) {
            try {
                $issueDate = \Carbon\Carbon::parse(trim($batchMonth . ' ' . $admissionYear));
            } catch (\Throwable $e) {
                $issueDate = null;
            }
        }

        // ── Valid upto = issue date + course duration ──
        $validUpto = '';
        if ($issueDate && $duration) {
            try {
                $dt = \Carbon\Carbon::parse($issueDate);
                if (preg_match('/(\d+)\s*year/i', $duration, $m)) {
                    $validUpto = $dt->copy()->addYears((int) $m[1])->format('F Y');
                } elseif (preg_match('/(\d+)\s*month/i', $duration, $m)) {
                    $validUpto = $dt->copy()->addMonths((int) $m[1])->format('F Y');
                } else {
                    $validUpto = $dt->copy()->addYear()->format('F Y');
                }
            } catch (\Throwable $e) {
                $validUpto = '';
            }
        }

        // Exam month/year shown on the certificate body — from the LAST marksheet
        // (course end exam), not the first (mid-course exam). $lastMarksheet is
        // computed once above and shared with the issue-date logic.
        $examMonthYear = '';
        $examDate = $lastMarksheet?->getRawOriginal('main_examheld')
            ?: $lastMarksheet?->getRawOriginal('exam_held_date')
            ?: ($lastMarksheet?->exam_held_date ?? '');
        if ($examDate) {
            try {
                $examMonthYear = \Carbon\Carbon::parse($examDate)->format('M,Y');
            } catch (\Throwable $e) {
                $examMonthYear = '';
            }
        }

        // Real barcode image (Picqer) as base64 PNG so it renders in browser,
        // print/PDF and JPG (same pattern as the marksheet front view).
        $barcodeImg = null;
        if ($barcodeValue !== '' && $barcodeValue !== null) {
            try {
                $barcodeImg = base64_encode((new \Picqer\Barcode\BarcodeGeneratorPNG())->getBarcode(
                    $barcodeValue,
                    \Picqer\Barcode\BarcodeGeneratorPNG::TYPE_CODE_128,
                    2,
                    45
                ));
            } catch (\Throwable $e) {
                $barcodeImg = null;
            }
        }

        // Institute menu certificate design expects applicant_* shaped fields.
        $nameParts = preg_split('/\s+/', trim((string) $student->old_name), 2);
        $firstName = $nameParts[0] ?? '';
        $lastName = $nameParts[1] ?? '';
        $student = (object) [
            'applicant_first_name'    => $firstName,
            'applicant_last_name'     => $lastName,
            'applicant_father_name'   => $student->old_fathername ?? '',
            'applicant_course'        => $student->old_course ?? '',
            'applicant_enrollment_no' => preg_replace('/-\d+$/', '', $student->enrollment_no ?? ''),
            'institute_name'          => $institute?->institute_name ?: ($student->old_centre ?? ''),
        ];

        // QR as an inline base64 PNG — the external quickchart QR is dropped by
        // html2canvas (the JPG download), so it must be a raster data URI.
        // Documents dated on/after the legacy cutover encode the public verify
        // link; earlier ones keep the inline-details QR they were printed with.
        $__qrIssue = $issueDate instanceof \DateTimeInterface
            ? $issueDate->format('Y-m-d')
            : (string) $issueDate;
        $qrText = app(\App\Services\DocumentAuthenticationService::class)->legacyQrUrl(
            $__qrIssue,
            '22_26',
            $student->applicant_enrollment_no ?? null,
            'CT',
            null,
            null,
            [
                'student_name' => trim(($student->applicant_first_name ?? '') . ' ' . ($student->applicant_last_name ?? '')),
                'course' => $student->applicant_course ?? '',
                'issue_date' => $__qrIssue,
            ]
        ) ?: 'NAME: ' . trim(($student->applicant_first_name ?? '') . ' ' . ($student->applicant_last_name ?? ''))
            . ', ENROLLMENT NO: ' . ($student->applicant_enrollment_no ?? '')
            . ', COURSE NAME: ' . ($student->applicant_course ?? '');

        $qrImg = null;
        try {
            $qrOptions = new \chillerlan\QRCode\QROptions([
                'outputInterface' => \chillerlan\QRCode\Output\QRGdImagePNG::class,
                'outputBase64'    => false,
                'scale'           => 5,
            ]);
            $qrImg = base64_encode((new \chillerlan\QRCode\QRCode($qrOptions))->render($qrText));
        } catch (\Throwable $e) {
            $qrImg = null;
        }

        return view(
            "admindashboard.226-institute-certificate",
            compact("student", "sign", "serialNo", "barcodeValue", "certificateNo", "issueDate", "validUpto", "duration", "examMonthYear", "barcodeImg", "qrImg", "qrText"),
        );
    }

    /**
     * Fetch distinct months (YYYY-MM) that have approved marksheet records.
     * Used to populate the month filter dropdown dynamically.
     */
    public function FetchApprovedMarksheetMonths(Request $request)
    {
        $query = MarksheetSemester::where('marksheet_status', 'approved')
            ->selectRaw('DISTINCT YEAR(approved_at) as yr, MONTH(approved_at) as mo')
            ->whereNotNull('approved_at')
            ->orderBy('yr', 'desc')
            ->orderBy('mo', 'desc');

        $months = $query->get()->map(function ($row) {
            $date = \Carbon\Carbon::create($row->yr, $row->mo, 1);
            return [
                'value' => sprintf('%04d-%02d', $row->yr, $row->mo),
                'label' => $date->format('F Y'),
            ];
        });

        return response()->json(['status' => 200, 'months' => $months]);
    }

    /**
     * Fetch exam held options for a semester (for admin approval modal)
     */    public function FetchExamHeldForSemester($semesterId)
    {
        $semSem = MarksheetSemester::with('student')->findOrFail($semesterId);
        $student = $semSem->student;
        if (!$student) {
            return response()->json(['status' => 404, 'message' => 'Student not found'], 404);
        }

        $query = ExamHeld::where('department', $student->applicant_course_department)
            ->where('course', $student->applicant_course)
            ->where('session', $student->applicant_course_session);

        // Batch filter — only apply when the student has a course month set.
        // Records with NULL batch still match so "all batches" exam rows show up.
        if ($student->applicant_course_month) {
            $query->where(function ($q) use ($student) {
                $q->where('batch', $student->applicant_course_month)
                  ->orWhereNull('batch');
            });
        }

        // Year/semester filter — skip for fallback labels ("Final" / "General")
        // because exam_held records store actual year/semester values,
        // not the fallback label used when syllabus has no year/semester.
        $syllabusYear = $semSem->syllabus_year;
        $isFallbackLabel = in_array($syllabusYear, ['Final', 'General', null, '']);
        if (!$isFallbackLabel) {
            $query->where(function ($q) use ($syllabusYear) {
                $q->where('year', $syllabusYear)
                  ->orWhere('semester', $syllabusYear);
            });
        }

        $records = $query->orderBy('exam_held', 'desc')->get()
            // Session normalized in PHP — see sessionMatches().
            ->filter(fn ($ex) => $this->sessionMatches($student->applicant_course_session, $ex->session))
            ->values()
            // Display-only formatted fields for the approval modal labels
            // (mm-yyyy exam month, dd-mm-yyyy pub/issue dates).
            ->each(function ($ex) {
                $ex->exam_held_display = $this->formatExamHeldMonth($ex->exam_held);
                $ex->date_of_publication_display = $this->formatDisplayDate($ex->date_of_publication);
                $ex->date_of_issue_display = $this->formatDisplayDate($ex->date_of_issue);
            });

        return response()->json(['status' => 200, 'records' => $records, 'syllabus_year' => $syllabusYear]);
    }

    /**
     * Approve a semester marksheet with exam_held selection
     */
    public function ApproveSemester(Request $request)
    {
        try {
            $request->validate([
                'semester_id' => 'required|exists:marksheet_semesters,id',
                'exam_held_id' => 'required|exists:exam_helds,id',
            ]);

            $semSem = MarksheetSemester::findOrFail($request->semester_id);
            if ($semSem->marksheet_status !== 'submitted') {
                return response()->json(['status' => 400, 'message' => 'Semester is not in submitted status'], 400);
            }

            $examHeld = ExamHeld::findOrFail($request->exam_held_id);

            // Convert exam_held ("MM/YYYY" like 07/2026 OR "YYYY-MM" like 2026-07) to a proper date
            $examHeldDate = $this->parseExamHeldDate($examHeld->exam_held);

            $semSem->update([
                'marksheet_status' => 'approved',
                'approved_at' => now(),
                'rejected_reason' => null,
                'exam_held_id' => $examHeld->id,
                'exam_held_date' => $examHeld->exam_held,
                'date_of_publication' => $examHeld->date_of_publication,
                'date_of_issue' => $examHeld->date_of_issue,
            ]);

            // Update all marksheet_submits rows for this enrollment + syllabus_year
            MarksheetSubmit::where('enrollment_no', $semSem->enrollment_no)
                ->where('syllabus_year', $semSem->syllabus_year)
                ->update([
                    'exam_held_date' => $examHeldDate,
                    'date_of_issue' => $examHeld->date_of_issue,
                    'main_dateofissue' => $examHeld->date_of_issue,
                    'main_examheld' => $examHeldDate,
                ]);

            // Freeze the current sign images onto this semester's marksheet so later
            // Add Sign changes never alter this approved marksheet.
            try {
                $docService = app(\App\Services\StudentDocumentService::class);
                $document = $docService->issue(
                    $semSem->enrollment_no, 'institute', 'marksheet', (string) $semSem->syllabus_year, 'MS'
                );
                $docService->freezeSigns($document);
            } catch (\Throwable $e) {
                \Log::warning('Marksheet sign freeze failed: ' . $e->getMessage());
            }

            return response()->json(['status' => 200, 'message' => 'Semester marksheet approved successfully!']);
        } catch (ValidationException $e) {
            return response()->json(['status' => 422, 'message' => 'Validation error', 'errors' => $e->errors()], 422);
        } catch (\Exception $e) {
            return response()->json(['status' => 500, 'message' => 'Error: ' . $e->getMessage()], 500);
        }
    }

    /**
     * Reject a semester marksheet with reason
     */
    public function RejectSemester(Request $request)
    {
        try {
            $request->validate([
                'semester_id' => 'required|exists:marksheet_semesters,id',
                'reason' => 'required|string|min:5',
            ]);

            $semSem = MarksheetSemester::findOrFail($request->semester_id);
            if ($semSem->marksheet_status !== 'submitted') {
                return response()->json(['status' => 400, 'message' => 'Semester is not in submitted status'], 400);
            }

            $semSem->update([
                'marksheet_status' => 'rejected',
                'rejected_at' => now(),
                'rejected_reason' => $request->reason,
            ]);

            return response()->json(['status' => 200, 'message' => 'Semester marksheet rejected.']);
        } catch (ValidationException $e) {
            return response()->json(['status' => 422, 'message' => 'Validation error', 'errors' => $e->errors()], 422);
        } catch (\Exception $e) {
            return response()->json(['status' => 500, 'message' => 'Error: ' . $e->getMessage()], 500);
        }
    }

    /**
     * Admin view of a semester marksheet
     */
    public function ViewSemesterMarksheet($semesterId)
    {
        $semSem = MarksheetSemester::with('student.course')->findOrFail($semesterId);
        $student = $semSem->student;
        if (!$student) abort(404);

        $marks = MarksheetSubmit::where('enrollment_no', $semSem->enrollment_no)
            ->where('syllabus_year', $semSem->syllabus_year)
            ->get();

        $sign = AddSign::first();
        $syllabusYear = $semSem->syllabus_year;

        // Pending → simple card+table design (like old/22-26)
        // Approved → full marksheet design with logo, signatures, barcode, QR
        if ($semSem->marksheet_status === 'approved') {
            $documentService = app(StudentDocumentService::class);
            $document = $documentService->issue(
                $semSem->enrollment_no, 'institute', 'marksheet', (string) $syllabusYear, 'MS'
            );
            $documentBarcode = $documentService->barcodeImage($document);
            $documentQr = $documentService->qrImagePng($document);

            // Snapshot the sign images (approval-time freeze) and render the frozen
            // images on the marksheet; pre-feature documents fall back to Add Sign.
            $documentService->freezeSigns($document);
            foreach ($documentService->signPaths($document) as $field => $path) {
                $sign->{$field} = $path;
            }

            return view('admindashboard.marksheet-semester-view-approved', compact('marks', 'student', 'semSem', 'sign', 'syllabusYear', 'document', 'documentBarcode', 'documentQr'));
        }

        return view('admindashboard.marksheet-semester-view', compact('marks', 'student', 'semSem', 'sign', 'syllabusYear'));
    }

    // ========== OLD MARKSHEET (SEMESTER-BASED) ==========

    /**
     * Admin edit page for an old student's marksheet (auto-approve mode)
     * Mirrors the institute edit page but saves are auto-approved.
     */
    public function AdminInstituteOldMarksheetEdit(string $enrollmentno)
    {
        $data = OldStudentfromInstituteNew::where('enrollment_no', $enrollmentno)->first();
        if (!$data) {
            $data = OldStudentfromNew::where('enrollment_no', $enrollmentno)->first();
        }
        if (!$data) {
            abort(404, 'Student not found.');
        }

        $previousResult = $data->marksheets;

        // Load subjects from ClgSubjectOld (old syllabus) — same as the institute edit page
        $courses = ClgSubjectOld::where('deleted', 0)
            ->forCourse($data->old_course, $data->old_duration ?? null)
            ->when($data->old_course_department, function ($q, $dept) {
                return $q->where('department', $dept);
            })
            ->orderByRaw('FIELD(term, "First Year", "Second Year", "Third Year", "First Semester", "Second Semester", "Third Semester", "Fourth Semester", "Fifth Semester", "Sixth Semester")')
            ->orderBy('id')
            ->get()
            ->groupBy('term');

        $semesterStatuses = OldMarksheetSemester::where('enrollment_no', $enrollmentno)
            ->get()->keyBy('syllabus_year');

        // Exam-held records for this student's course/session/batch-month only —
        // same strict filter as the marksheet pending section (never show all
        // records). The batch month (old_months) must match the exam-held record's
        // batch so only the admission's own exam held appears in the dropdown.
        $examHeldOptions = ClgExamHeldOld::where('department', $data->old_course_department)
            ->where('course', $data->old_course)
            ->when($data->old_months, function ($q, $months) {
                return $q->where('batch', $months);
            })
            ->orderBy('id', 'desc')
            ->get()
            // Session normalized in PHP — student rows may store a single year
            // while exam-held rows store a range.
            ->filter(fn ($ex) => $this->sessionMatches($data->old_session, $ex->session))
            ->values()
            // Display-only formatted values for the exam-held select dropdown
            // (mm-yyyy exam month, dd-mm-yyyy pub/issue dates).
            ->each(function ($ex) {
                $ex->exam_held_display = $this->formatExamHeldMonth($ex->exam_held);
                $ex->date_of_publication_display = $this->formatDisplayDate($ex->date_of_publication);
                $ex->date_of_issue_display = $this->formatDisplayDate($ex->date_of_issue);
            });

        return view('admindashboard.admin-old-marksheet-edit', compact('data', 'courses', 'previousResult', 'semesterStatuses', 'examHeldOptions'));
    }

    /**
     * Admin save + auto-approve old semester marks
     */
    public function AdminInstituteOldMarksheetSemesterSave(Request $request)
    {
        $enrollmentNo = $request->input('enrollment_no');
        $syllabusYear = $request->input('syllabus_year');

        $studentName  = $request->input('student_name');
        $fatherName   = $request->input('father_name', '');
        $courseName   = $request->input('course_name');
        $subjects     = $request->input('subjects', []);
        $theoryMax    = $request->input('theory_max_marks', []);
        $practicalMax = $request->input('practical_max_marks', []);
        $theoryMarks  = $request->input('theory_marks', []);
        $practicalMks = $request->input('practical_marks', []);
        $totalMarks   = $request->input('total_marks', []);
        $results      = $request->input('result', []);
        $grades       = $request->input('grade', []);
        $gradePoints  = $request->input('grade_point', []);

        // Max-marks validation: marks must not exceed the subject's max (NA components skipped)
        foreach ($subjects as $idx => $subject) {
            if (empty($subject)) continue;
            $tMaxRaw = $theoryMax[$idx] ?? null;
            $pMaxRaw = $practicalMax[$idx] ?? null;
            $tMarksRaw = $theoryMarks[$idx] ?? null;
            $pMarksRaw = $practicalMks[$idx] ?? null;
            $tMax = (is_numeric($tMaxRaw) && $tMaxRaw > 0) ? (float) $tMaxRaw : null;
            $pMax = (is_numeric($pMaxRaw) && $pMaxRaw > 0) ? (float) $pMaxRaw : null;
            $tMarks = is_numeric($tMarksRaw) ? (float) $tMarksRaw : null;
            $pMarks = is_numeric($pMarksRaw) ? (float) $pMarksRaw : null;
            if ($tMax !== null && $tMarks !== null && $tMarks > $tMax) {
                return response()->json(['status' => 422, 'message' => "Theory marks for '{$subject}' cannot exceed {$tMax}."], 422);
            }
            if ($pMax !== null && $pMarks !== null && $pMarks > $pMax) {
                return response()->json(['status' => 422, 'message' => "Practical marks for '{$subject}' cannot exceed {$pMax}."], 422);
            }
        }

        // Exam-held picked on the edit page next to Save & Auto-Approve.
        // - If one is picked, use it (and it will be re-stamped everywhere).
        // - If not picked but the semester already has one, keep the existing one
        //   so a plain re-save of marks never wipes the exam-held data.
        // - If not picked and the semester has none, refuse to auto-approve.
        $examHeldId = (int) $request->input('exam_held_id', 0);
        $examHeld = $examHeldId ? ClgExamHeldOld::find($examHeldId) : null;
        if (!$examHeld) {
            $existingSem = OldMarksheetSemester::where('enrollment_no', $enrollmentNo)
                ->where('syllabus_year', $syllabusYear)
                ->first();
            if ($existingSem && $existingSem->exam_held_id) {
                $examHeld = ClgExamHeldOld::find($existingSem->exam_held_id);
            } else {
                return response()->json([
                    'status' => 422,
                    'message' => 'Please select an Exam Held before saving & auto-approving this semester.',
                ], 422);
            }
        }

        // One serial + one barcode per semester marksheet, shared by every subject row
        // (same behaviour as the modern flow). Generated/kept stable per student.
        [$serialNo, $barCode] = app(OldMarksheetNumberService::class)->resolve($enrollmentNo, $syllabusYear);

        // Subject name => subject_code lookup from the old syllabus table
        // so every saved mark row carries its subject code.
        $subjectCodeMap = [];
        if ($courseName) {
            $subjectCodeMap = ClgSubjectOld::forCourse($courseName, ClgSubjectOld::studentDurationOld($enrollmentNo))
                ->where('deleted', 0)
                ->whereNotNull('subject_code')
                ->where('subject_code', '!=', '')
                ->pluck('subject_code', 'subject')
                ->toArray();
        }

        foreach ($subjects as $idx => $subject) {
            if (empty($subject)) continue;
            if (empty($theoryMarks[$idx]) && empty($practicalMks[$idx]) && empty($totalMarks[$idx])) continue;

            OldMarksheetSubmit::updateOrCreate(
                [
                    'enrollment_no' => $enrollmentNo,
                    'syllabus_year' => $syllabusYear,
                    'subject_name'  => $subject,
                ],
                [
                    'student_name'        => $studentName,
                    'father_name'         => $fatherName,
                    'course_name'         => $courseName,
                    'subject_code'        => $subjectCodeMap[$subject] ?? null,
                    'theory_max_marks'    => $theoryMax[$idx] ?? null,
                    'practical_max_marks' => $practicalMax[$idx] ?? null,
                    'theory_marks'        => $theoryMarks[$idx] ?? null,
                    'practical_marks'     => $practicalMks[$idx] ?? null,
                    'total_marks'         => $totalMarks[$idx] ?? null,
                    'result'              => $results[$idx] ?? null,
                    'grade'               => $grades[$idx] ?? null,
                    'grade_point'         => $gradePoints[$idx] ?? null,
                    'serial_no'           => $serialNo,
                    'bar_code'            => $barCode,
                    'exam_held_date'      => $examHeld ? $this->parseExamHeldDate($examHeld->exam_held) : null,
                    'date_of_issue'       => $examHeld?->date_of_issue,
                    'main_dateofissue'    => $examHeld?->date_of_issue,
                    'main_examheld'       => $examHeld ? $this->parseExamHeldDate($examHeld->exam_held) : null,
                ]
            );
        }

        OldMarksheetSemester::updateOrCreate(
            [
                'enrollment_no' => $enrollmentNo,
                'syllabus_year' => $syllabusYear,
            ],
            [
                'semester_label'       => $syllabusYear,
                'marksheet_status'     => 'approved',
                'approved_at'          => now(),
                'rejected_reason'      => null,
                'exam_held_id'         => $examHeld?->id,
                'exam_held_date'       => $examHeld?->exam_held,
                'date_of_publication'  => $examHeld?->date_of_publication,
                'date_of_issue'        => $examHeld?->date_of_issue,
            ]
        );

        // Per-document identity at approval (legacy stamps preserved).
        [$msSerial, $msBar] = UniqueDocumentNumberService::issueMarksheetPair('old_marksheet_submits', $enrollmentNo, $syllabusYear);
        UniqueDocumentNumberService::stampMarksheet('old_marksheet_submits', 'old_marksheet_semesters', $enrollmentNo, $syllabusYear, $msSerial, $msBar);
        UniqueDocumentNumberService::issueCertificatePairIfNeeded(
            'oldstudents_fromnew_institute',
            'old_marksheet_submits',
            'old_marksheet_semesters',
            $enrollmentNo,
            function () use ($enrollmentNo) {
                $student = \App\Models\OldStudentfromInstituteNew::where('enrollment_no', $enrollmentNo)->first()
                    ?? \App\Models\OldStudentfromNew::where('enrollment_no', $enrollmentNo)->first();

                return $student ? $student->expectedSemesterTerms() : collect();
            }
        );

        return response()->json([
            'status' => 200,
            'message' => 'Semester marks saved and auto-approved successfully!',
            'semester_status' => 'approved',
        ]);
    }

    /**
     * Fetch pending old marksheets (status = 'submitted')
     */
    public function FetchOldPendingMarksheets(Request $request)
    {
        $query = OldMarksheetSemester::where('old_marksheet_semesters.marksheet_status', 'submitted')
            ->leftJoin('oldstudents_fromnew_institute', 'old_marksheet_semesters.enrollment_no', '=', 'oldstudents_fromnew_institute.enrollment_no')
            ->leftJoin('oldstudents_fromnew', 'old_marksheet_semesters.enrollment_no', '=', 'oldstudents_fromnew.enrollment_no')
            ->select(
                'old_marksheet_semesters.id as semester_id',
                'old_marksheet_semesters.enrollment_no',
                'old_marksheet_semesters.syllabus_year',
                'old_marksheet_semesters.semester_label',
                'old_marksheet_semesters.submitted_at',
                \DB::raw('COALESCE(oldstudents_fromnew_institute.old_name, oldstudents_fromnew.old_name) as old_name'),
                \DB::raw('COALESCE(oldstudents_fromnew_institute.old_centre, oldstudents_fromnew.old_centre) as old_centre'),
                \DB::raw('COALESCE(oldstudents_fromnew_institute.old_centre, oldstudents_fromnew.old_centre) as institute_name'),
                \DB::raw('COALESCE(oldstudents_fromnew_institute.old_course, oldstudents_fromnew.old_course) as old_course'),
                \DB::raw('COALESCE(oldstudents_fromnew_institute.old_session, oldstudents_fromnew.old_session) as course_session'),
                \DB::raw('COALESCE(oldstudents_fromnew_institute.old_months, oldstudents_fromnew.old_months) as course_month'),
                \DB::raw('COALESCE(oldstudents_fromnew_institute.year, oldstudents_fromnew.year) as course_year'),
                \DB::raw('COALESCE(oldstudents_fromnew_institute.old_course_department, oldstudents_fromnew.old_course_department) as course_department')
            );

        // If oldstudents_fromnew_institute is null, COALESCE falls back to oldstudents_fromnew.
        // Exclude orphan semesters whose student no longer exists in either table
        // (prevents ghost rows with blank names from appearing in the list).
        $query->where(function ($q) {
            $q->whereNotNull('oldstudents_fromnew_institute.id')
              ->orWhereNotNull('oldstudents_fromnew.id');
        });

        if ($request->filled('institute')) {
            $query->where('oldstudents_fromnew_institute.old_centre', $request->institute);
        }

        if ($request->filled('search')) {
            $s = $request->search;
            $query->where(function ($q) use ($s) {
                $q->where('old_marksheet_semesters.enrollment_no', 'like', "%{$s}%")
                  ->orWhere('oldstudents_fromnew_institute.old_name', 'like', "%{$s}%")
                  ->orWhere('oldstudents_fromnew.old_name', 'like', "%{$s}%");
            });
        }

        $semesters = $query->orderBy('old_marksheet_semesters.submitted_at', 'desc')->get();

        // Group by student — one row per student with all their pending semesters
        // together (same style as the institute old result view).
        $students = $semesters->groupBy('enrollment_no')->map(function ($group) {
            $first = $group->first();
            return [
                'enrollment_no' => $first->enrollment_no,
                'old_name'      => $first->old_name,
                'old_centre'    => $first->old_centre,
                'old_course'    => $first->old_course,
                'course_year'   => $first->course_year,
                'course_month'  => $first->course_month,
                'semesters'     => $group->map(function ($s) {
                    return [
                        'semester_id'   => $s->semester_id,
                        'syllabus_year' => $s->syllabus_year,
                        'submitted_at'  => $s->submitted_at,
                    ];
                })->values(),
            ];
        })->values();

        return response()->json(['status' => 200, 'students' => $students]);
    }

    /**
     * Fetch the admin old-student marks entry list (approved students with at least
     * one non-approved semester marksheet). Mirrors the server-rendered
     * $adminOldMarksEntryStudents dashboard list so the tab can refresh via AJAX.
     */
    public function FetchOldMarksEntryList(Request $request)
    {
        $students = OldStudentfromInstituteNew::with('semesterStatuses')
            ->orderByRaw('legacy_clg_admission_id IS NOT NULL ASC')
            ->orderByDesc('id')
            ->get()
            ->filter(fn ($s) => $s->status === 'approved' && $s->hasPendingMarksheets())
            ->values()
            ->map(fn ($s) => [
                'enrollment_no' => $s->enrollment_no,
                'old_name'      => $s->old_name,
                'old_course'    => $s->old_course,
                'old_centre'    => $s->old_centre,
                'course_year'   => $s->year,
                'course_month'  => $s->old_months,
            ]);

        return response()->json(['status' => 200, 'students' => $students]);
    }

    /**
     * Fetch approved old marksheets (status = 'approved')
     */
    public function FetchOldApprovedMarksheets(Request $request)
    {
        $query = OldMarksheetSemester::where('old_marksheet_semesters.marksheet_status', 'approved')
            ->leftJoin('oldstudents_fromnew_institute', 'old_marksheet_semesters.enrollment_no', '=', 'oldstudents_fromnew_institute.enrollment_no')
            ->leftJoin('oldstudents_fromnew', 'old_marksheet_semesters.enrollment_no', '=', 'oldstudents_fromnew.enrollment_no')
            ->select(
                'old_marksheet_semesters.id as semester_id',
                'old_marksheet_semesters.enrollment_no',
                'old_marksheet_semesters.syllabus_year',
                'old_marksheet_semesters.semester_label',
                'old_marksheet_semesters.approved_at',
                'old_marksheet_semesters.exam_held_date',
                'old_marksheet_semesters.date_of_issue',
                \DB::raw('COALESCE(oldstudents_fromnew_institute.old_name, oldstudents_fromnew.old_name) as old_name'),
                \DB::raw('COALESCE(oldstudents_fromnew_institute.old_centre, oldstudents_fromnew.old_centre) as old_centre'),
                \DB::raw('COALESCE(oldstudents_fromnew_institute.old_centre, oldstudents_fromnew.old_centre) as institute_name'),
                \DB::raw('COALESCE(oldstudents_fromnew_institute.old_course, oldstudents_fromnew.old_course) as old_course'),
                \DB::raw('COALESCE(oldstudents_fromnew_institute.old_session, oldstudents_fromnew.old_session) as course_session'),
                \DB::raw('COALESCE(oldstudents_fromnew_institute.year, oldstudents_fromnew.year) as student_year'),
                \DB::raw('COALESCE(oldstudents_fromnew_institute.old_months, oldstudents_fromnew.old_months) as old_months')
            );

        // Exclude orphan semesters whose student no longer exists in either table
        // (prevents ghost rows with blank names from appearing in the list).
        $query->where(function ($q) {
            $q->whereNotNull('oldstudents_fromnew_institute.id')
              ->orWhereNotNull('oldstudents_fromnew.id');
        });

        if ($request->filled('institute')) {
            $query->where('oldstudents_fromnew_institute.old_centre', $request->institute);
        }

        if ($request->filled('search')) {
            $s = $request->search;
            $query->where(function ($q) use ($s) {
                $q->where('old_marksheet_semesters.enrollment_no', 'like', "%{$s}%")
                  ->orWhere('oldstudents_fromnew_institute.old_name', 'like', "%{$s}%")
                  ->orWhere('oldstudents_fromnew.old_name', 'like', "%{$s}%");
            });
        }

        // Month filter — "this" (default from the UI) shows only semesters
        // approved in the current month, "all" disables the filter, and a
        // specific "YYYY-MM" value filters that exact month.
        $monthFilter = $request->input('month', 'this');
        if ($monthFilter !== 'all' && $monthFilter !== '') {
            if ($monthFilter === 'this') {
                $query->whereYear('old_marksheet_semesters.approved_at', now()->year)
                      ->whereMonth('old_marksheet_semesters.approved_at', now()->month);
            } else {
                $monthParts = explode('-', $monthFilter);
                if (count($monthParts) === 2) {
                    $query->whereYear('old_marksheet_semesters.approved_at', $monthParts[0])
                          ->whereMonth('old_marksheet_semesters.approved_at', $monthParts[1]);
                }
            }
        }

        // Latest approvals first; newest semester as the tiebreak for the
        // imported rows that all share one approval timestamp.
        $semesters = $query->orderBy('old_marksheet_semesters.approved_at', 'desc')
            ->orderBy('old_marksheet_semesters.id', 'desc')
            ->get();

        // Group by student — one row per student with all their approved semesters
        // together (same style as the institute old result view).
        $dupSemesters = DB::table('old_duplicate_documents as d')
            ->join('old_duplicate_applications as a', 'a.id', '=', 'd.application_id')
            ->where('d.doc_type', 'marksheet')
            ->where('a.status', 'approved')
            ->pluck('d.source_id')
            ->map(fn ($v) => (int) $v)
            ->all();

        $students = $semesters->groupBy('enrollment_no')->map(function ($group) use ($dupSemesters) {
            $first = $group->first();
            return [
                'enrollment_no' => $first->enrollment_no,
                'old_name'      => $first->old_name,
                'old_centre'    => $first->old_centre,
                'old_course'    => $first->old_course,
                'year'          => $first->student_year,
                'batch'         => $first->old_months,
                'has_duplicate' => $group->contains(fn ($s) => in_array((int) $s->semester_id, $dupSemesters, true)),
                'semesters'     => $group->map(function ($s) use ($dupSemesters) {
                    return [
                        'semester_id'    => $s->semester_id,
                        'syllabus_year'  => $s->syllabus_year,
                        'exam_held_date' => $s->exam_held_date,
                        'date_of_issue'  => $s->date_of_issue,
                        'has_dup'        => in_array((int) $s->semester_id, $dupSemesters, true),
                    ];
                })->values(),
            ];
        })->values();

        return response()->json(['status' => 200, 'students' => $students]);
    }

    /**
     * Fetch distinct months with approved old marksheets
     */
    public function FetchOldApprovedMarksheetMonths(Request $request)
    {
        $query = OldMarksheetSemester::where('marksheet_status', 'approved')
            ->selectRaw('DISTINCT YEAR(approved_at) as yr, MONTH(approved_at) as mo')
            ->whereNotNull('approved_at')
            ->orderBy('yr', 'desc')
            ->orderBy('mo', 'desc');

        $months = $query->get()->map(function ($row) {
            $date = \Carbon\Carbon::create($row->yr, $row->mo, 1);
            return [
                'value' => sprintf('%04d-%02d', $row->yr, $row->mo),
                'label' => $date->format('F Y'),
            ];
        });

        return response()->json(['status' => 200, 'months' => $months]);
    }

    /**
     * Fetch exam held options for an old semester (for admin approval modal)
     */
    public function FetchOldExamHeldForSemester($semesterId)
    {
        $semSem = OldMarksheetSemester::findOrFail($semesterId);

        // Get student info to query relevant exam_held_old options
        $student = OldStudentfromInstituteNew::where('enrollment_no', $semSem->enrollment_no)->first();
        if (!$student) {
            $student = OldStudentfromNew::where('enrollment_no', $semSem->enrollment_no)->first();
        }

        $examHeldOptions = collect();
        if ($student) {
            // Only exam-held records matching this student's dept + course + session
            // + batch month (same strict filter as the admin mark entry page).
            $examHeldQuery = ClgExamHeldOld::where('department', $student->old_course_department)
                ->where('course', $student->old_course);
            if ($student->old_months) {
                $examHeldQuery->where('batch', $student->old_months);
            }
            $examHeldRecords = $examHeldQuery->orderBy('id', 'desc')->get()
                // Session normalized in PHP — see sessionMatches().
                ->filter(fn ($ex) => $this->sessionMatches($student->old_session, $ex->session))
                ->values();
            // Only the exam-held row for THIS marksheet's year/semester (a 1st
            // Year and a 2nd Year marksheet used to list the same two rows).
            $examHeldRecords = $this->filterExamHeldBySemester(
                $examHeldRecords,
                $semSem->syllabus_year ?: $semSem->semester_label
            );
            $examHeldOptions = $examHeldRecords->map(function ($ex) {
                return [
                    'id' => $ex->id,
                    // Display-only formats (mm-yyyy / dd-mm-yyyy) — same as the
                    // 22-26 modal. The option value is the record id and
                    // approval re-reads the record server-side.
                    'exam_held' => $this->formatExamHeldMonth($ex->exam_held),
                    'date_of_publication' => $this->formatDisplayDate($ex->date_of_publication),
                    'date_of_issue' => $this->formatDisplayDate($ex->date_of_issue),
                    // Session year (2025/2026) so two records for the same
                    // batch month (June 2025 vs June 2026) are tellable apart.
                    'year' => $ex->calendar_year,
                    // Year/Sem + batch of the record itself, shown in the option
                    // so a leftover row is never ambiguous.
                    'term' => $this->formatExamHeldTerm($ex->year, $ex->semester),
                    'batch' => $ex->batch,
                ];
            });
        }

        return response()->json([
            'status' => 200,
            'exam_held_options' => $examHeldOptions,
            'semester' => [
                'enrollment_no' => $semSem->enrollment_no,
                'syllabus_year' => $semSem->syllabus_year,
            ],
        ]);
    }

    /**
     * Approve old semester marksheet
     */
    public function ApproveOldSemester(Request $request)
    {
        try {
            $request->validate([
                'semester_id' => 'required|exists:old_marksheet_semesters,id',
                'exam_held_id' => 'required|exists:exam_held_old,id',
            ]);

            $semSem = OldMarksheetSemester::findOrFail($request->semester_id);
            if ($semSem->marksheet_status !== 'submitted') {
                return response()->json(['status' => 400, 'message' => 'Semester is not in submitted status'], 400);
            }

            $examHeld = ClgExamHeldOld::findOrFail($request->exam_held_id);

            $examHeldDate = $this->parseExamHeldDate($examHeld->exam_held);

            $semSem->update([
                'marksheet_status' => 'approved',
                'approved_at' => now(),
                'rejected_reason' => null,
                'exam_held_id' => $examHeld->id,
                'exam_held_date' => $examHeld->exam_held,
                'date_of_publication' => $examHeld->date_of_publication,
                'date_of_issue' => $examHeld->date_of_issue,
            ]);

            OldMarksheetSubmit::where('enrollment_no', $semSem->enrollment_no)
                ->where('syllabus_year', $semSem->syllabus_year)
                ->update([
                    'exam_held_date' => $examHeldDate,
                    'date_of_issue' => $examHeld->date_of_issue,
                    'main_dateofissue' => $examHeld->date_of_issue,
                    'main_examheld' => $examHeldDate,
                ]);

            // Per-document identity: this marksheet gets its OWN serial +
            // barcode (legacy stamps are preserved), generated at approval.
            [$msSerial, $msBar] = UniqueDocumentNumberService::issueMarksheetPair('old_marksheet_submits', $semSem->enrollment_no, $semSem->syllabus_year);
            UniqueDocumentNumberService::stampMarksheet('old_marksheet_submits', 'old_marksheet_semesters', $semSem->enrollment_no, $semSem->syllabus_year, $msSerial, $msBar);

            // If that was the LAST marksheet of the course, issue the
            // certificate's own unique pair now.
            UniqueDocumentNumberService::issueCertificatePairIfNeeded(
                'oldstudents_fromnew_institute',
                'old_marksheet_submits',
                'old_marksheet_semesters',
                $semSem->enrollment_no,
                function () use ($semSem) {
                    $student = \App\Models\OldStudentfromInstituteNew::where('enrollment_no', $semSem->enrollment_no)->first()
                        ?? \App\Models\OldStudentfromNew::where('enrollment_no', $semSem->enrollment_no)->first();

                    return $student ? $student->expectedSemesterTerms() : collect();
                }
            );

            return response()->json(['status' => 200, 'message' => 'Semester marksheet approved successfully!']);
        } catch (ValidationException $e) {
            return response()->json(['status' => 422, 'message' => 'Validation error', 'errors' => $e->errors()], 422);
        } catch (\Exception $e) {
            return response()->json(['status' => 500, 'message' => 'Error: ' . $e->getMessage()], 500);
        }
    }

    /**
     * Parse an exam-held value that may be stored as "MM/YYYY" (07/2026) OR
     * "YYYY-MM" (2026-07) into a date string. Returns null when unparseable.
     */
    private function parseExamHeldDate(?string $value): ?string
    {
        $value = trim((string) $value);
        if ($value === '') {
            return null;
        }
        foreach (['m/Y', 'Y-m', 'm-Y', 'Y/m'] as $fmt) {
            try {
                return \Carbon\Carbon::createFromFormat($fmt, $value)->startOfMonth()->toDateString();
            } catch (\Throwable $e) {
                // try next format
            }
        }
        try {
            return \Carbon\Carbon::parse($value)->startOfMonth()->toDateString();
        } catch (\Throwable $e) {
            return null;
        }
    }

    /**
     * Display format for an exam-held month value in the "select exam held"
     * dropdowns (new-students, old-students & 22-26 modules). Handles both
     * "2026-09" and "09/2026" → "09-2026" (mm-yyyy). Falls back to the raw
     * value when it can't be parsed, so nothing silently disappears.
     */
    private function formatExamHeldMonth(?string $value): string
    {
        $value = trim((string) $value);
        if ($value === '') {
            return '';
        }
        $parsed = $this->parseExamHeldDate($value);
        return $parsed ? \Carbon\Carbon::parse($parsed)->format('m-Y') : $value;
    }

    /**
     * Display format for a stored date in the "select exam held" dropdowns
     * (all modules): "2026-09-01" → "01-09-2026" (dd-mm-yyyy). Falls back to
     * the raw value when it can't be parsed.
     */
    private function formatDisplayDate(?string $value): string
    {
        $value = trim((string) $value);
        if ($value === '') {
            return '';
        }
        try {
            return \Carbon\Carbon::parse($value)->format('d-m-Y');
        } catch (\Throwable $e) {
            return $value;
        }
    }

    /**
     * True when an exam-held record belongs to the given marksheet year/semester
     * label ("1st Year", "3rd Semester", "Term 2", ...). The exam-held table
     * keeps the term in `semester` and the year of study in `year`; the term is
     * what identifies the marksheet, so `year` only decides when no term is set
     * (year-based courses store their value there). Records with neither column
     * set never filter anything.
     */
    private function examHeldMatchesSemester(?string $semesterLabel, $examHeld): bool
    {
        $label = $this->normalizeOldTerm((string) $semesterLabel);
        $term  = $this->normalizeOldTerm((string) $examHeld->semester);
        if ($term === '') {
            $term = $this->normalizeOldTerm((string) $examHeld->year);
        }

        if ($term === '') {
            return true;
        }

        return $term === $label;
    }

    /**
     * Keep only the exam-held records that belong to the marksheet's own
     * year/semester. A student can hold a 1st Year and a 2nd Year marksheet in
     * the same batch/session; listing every exam-held row in both approvals made
     * the admin pick blind. Falls back to the untouched list when nothing
     * matches (legacy rows often have no year/semester), so approval is never
     * blocked by the filter.
     */
    private function filterExamHeldBySemester($records, ?string $semesterLabel)
    {
        $label = $this->normalizeOldTerm((string) $semesterLabel);
        if ($label === '' || in_array($label, ['Final', 'General'], true)) {
            return $records;
        }

        $matches = $records
            ->filter(fn ($ex) => $this->examHeldMatchesSemester($label, $ex))
            ->values();

        return $matches->isNotEmpty() ? $matches : $records;
    }

    /**
     * Display label for an exam-held record's year/semester, e.g.
     * "2nd Year — Sem 4th Year". Collapses when both columns hold the same value.
     */
    private function formatExamHeldTerm(?string $year, ?string $semester): string
    {
        $year     = trim((string) $year);
        $semester = trim((string) $semester);

        if ($year !== '' && $semester !== '' && strcasecmp($year, $semester) !== 0) {
            return $year . ' — Sem ' . $semester;
        }

        return $year !== '' ? $year : $semester;
    }

    /**
     * Compare a student's session value against an exam-held session value.
     * Sessions are stored inconsistently across tables — some rows carry a
     * single admission year ("2024", "2022") while others carry a range
     * ("2022-23", "2025-26", "2025-2026"). Rules:
     *  - exact string match always passes
     *  - a single-year student value matches when that year falls within the
     *    exam-held session's range ("2024" ∈ "2023-24")
     *  - range-vs-range only matches when both ranges are identical
     *  - empty values on either side never filter
     */
    private function sessionMatches(?string $studentSession, ?string $examSession): bool
    {
        $studentSession = trim((string) $studentSession);
        $examSession    = trim((string) $examSession);

        if ($studentSession === '' || $examSession === '') {
            return true; // nothing to compare — don't filter
        }
        if (strcasecmp($studentSession, $examSession) === 0) {
            return true;
        }

        $normYears = function (string $value): array {
            preg_match_all('/\d{2,4}/', $value, $m);
            $years = [];
            foreach ($m[0] as $y) {
                $y = (int) $y;
                if ($y < 100) {
                    $y = $y >= 70 ? 1900 + $y : 2000 + $y; // "27" -> 2027
                }
                $years[] = $y;
            }
            sort($years);
            return array_values(array_unique($years));
        };

        $sYears = $normYears($studentSession);
        $eYears = $normYears($examSession);
        if (empty($sYears) || empty($eYears)) {
            return false;
        }

        $sStart = $sYears[0];
        $sEnd   = end($sYears);
        $eStart = $eYears[0];
        $eEnd   = end($eYears);

        // Either side being a single year: that year must fall inside the
        // other side's range ("2024" ∈ "2023-24", or exam "2025" ∈ "2025-26").
        if ($sStart === $sEnd || $eStart === $eEnd) {
            return max($sStart, $eStart) <= min($sEnd, $eEnd);
        }

        // Range vs range: both ranges must be identical.
        return $sStart === $eStart && $sEnd === $eEnd;
    }

    /**
     * Reject old semester marksheet with reason
     */
    public function RejectOldSemester(Request $request)
    {
        try {
            $request->validate([
                'semester_id' => 'required|exists:old_marksheet_semesters,id',
                'reason' => 'required|string|min:5',
            ]);

            $semSem = OldMarksheetSemester::findOrFail($request->semester_id);
            if ($semSem->marksheet_status !== 'submitted') {
                return response()->json(['status' => 400, 'message' => 'Semester is not in submitted status'], 400);
            }

            $semSem->update([
                'marksheet_status' => 'rejected',
                'rejected_at' => now(),
                'rejected_reason' => $request->reason,
            ]);

            return response()->json(['status' => 200, 'message' => 'Semester marksheet rejected.']);
        } catch (ValidationException $e) {
            return response()->json(['status' => 422, 'message' => 'Validation error', 'errors' => $e->errors()], 422);
        } catch (\Exception $e) {
            return response()->json(['status' => 500, 'message' => 'Error: ' . $e->getMessage()], 500);
        }
    }

    /**
     * Admin view of an old semester marksheet
     */
    /**
     * Numeric year of an old-student syllabus-year label ("1st Year" → 1,
     * "First Year" → 1; blank/unknown → 0) so marksheets/semesters can be
     * ordered by their real year regardless of the stored label format.
     */
    private function oldMarksheetYearNumber(?string $year): int
    {
        $y = trim((string) $year);
        $digit = (int) preg_replace('/\D/', '', $y);
        if ($digit > 0) {
            return $digit;
        }
        $words = ['first' => 1, 'second' => 2, 'third' => 3, 'fourth' => 4, 'fifth' => 5, 'sixth' => 6];
        foreach ($words as $word => $n) {
            if (stripos($y, $word) === 0) {
                return $n;
            }
        }
        return 0;
    }

    /**
     * Look up institute name from old student record.
     */
    private function getOldStudentInstituteName($enrollmentNo): string
    {
        $student = OldStudentfromInstituteNew::where('enrollment_no', $enrollmentNo)->first();
        if ($student && $student->old_centre) {
            return $student->old_centre;
        }
        $adminStudent = OldStudentfromNew::where('enrollment_no', $enrollmentNo)->first();
        return $adminStudent->old_centre ?? '';
    }

    public function ViewOldSemesterMarksheet($semesterId)
    {
        $semSem = OldMarksheetSemester::findOrFail($semesterId);

        $marks = OldMarksheetSubmit::where('enrollment_no', $semSem->enrollment_no)
            ->where('syllabus_year', $semSem->syllabus_year)
            ->get();

        $sign = AddSign::first();
        $syllabusYear = $semSem->syllabus_year;
        $instituteName = $this->getOldStudentInstituteName($semSem->enrollment_no);

        // ── Front marksheet design data (admin side only) ──
        // Student profile from the old-student admission tables (institute or admin source).
        $student = OldStudentfromInstituteNew::where('enrollment_no', $semSem->enrollment_no)->first()
            ?: OldStudentfromNew::where('enrollment_no', $semSem->enrollment_no)->first();

        // Centre/School Code: the old-student section prints the student's
        // institute's ORIGINAL legacy centre code (e.g. SMEG EDULABS →
        // RAHSC/KL/101), never its current/renewed code.
        $centreCode = \App\Services\OldStudentDocumentService::centreCodeFor($instituteName);

        // Subject codes from the old syllabus (clg_subject_old.subject_code).
        $subjectCodes = [];
        if ($student && $student->old_course) {
            $subjectCodes = ClgSubjectOld::forCourse($student->old_course, $student->old_duration ?? null)
                ->where('deleted', 0)
                ->pluck('subject_code', 'subject')
                ->toArray();
        }

        // Order the marks table by subject code (AGDA-01, -02, -04, ...) to match the
        // official marksheet layout. The code isn't a column on the marks row, so we
        // sort by the looked-up code (falling back to subject name when absent).
        $marks = $marks->sortBy(function ($m) use ($subjectCodes) {
            return $subjectCodes[$m->subject_name] ?? $m->subject_name;
        })->values();

        // ── Pending: show plain info view (no barcode, no sr.no) ──
        // When the marksheet has not been approved yet, display a simple
        // result-info view similar to the institute panel instead of the
        // full approved marksheet design.
        if ($semSem->marksheet_status !== 'approved') {
            return view('admindashboard.old-marksheet-semester-view', compact(
                'marks', 'semSem', 'sign', 'syllabusYear', 'subjectCodes',
            ));
        }

        // ── Approved: full marksheet design with barcode + sr.no ──
        // Marksheet serial no + barcode from the marksheet submit rows.
        $firstMark = $marks->first();
        $serialNo = $firstMark?->serial_no ?: ($student->serial_no ?? '');
        $barcodeNo = $firstMark?->bar_code ?: ($student->bar_code ?? '');

        // Real dynamic barcode image (Picqer) as base64 PNG so it renders in
        // browser, print/PDF and JPG (no external chart service needed).
        $barcodeImg = null;
        if ($barcodeNo !== '' && $barcodeNo !== null) {
            try {
                $barcodeImg = base64_encode((new \Picqer\Barcode\BarcodeGeneratorPNG())->getBarcode(
                    $barcodeNo,
                    \Picqer\Barcode\BarcodeGeneratorPNG::TYPE_CODE_128,
                    2,
                    45
                ));
            } catch (\Throwable $e) {
                $barcodeImg = null;
            }
        }

        // Exam info line: "1st Year Examination, December-2016".
        // Use the raw stored values (accessors reformat to different layouts) and
        // normalise every source to the design's "F-Y" (e.g. December-2016) format.
        $examMonth = null;
        if ($firstMark) {
            $rawExamHeld = $firstMark->getRawOriginal('main_examheld')
                ?: $firstMark->getRawOriginal('exam_held_date');
            if ($rawExamHeld) {
                try {
                    $examMonth = \Carbon\Carbon::parse($rawExamHeld)->format('F-Y');
                } catch (\Throwable $e) {
                    $examMonth = $rawExamHeld;
                }
            }
        }
        $examInfo = trim(($syllabusYear ?: '') . ' Examination, ' . ($examMonth ?: ''));

        // Date of issue: marksheet main_dateofissue -> date_of_issue -> semester
        // -> exam held date (so it is never blank, e.g. imported rows where only
        // exam_held_date is present). Raw values are read — the model accessors
        // already format them to d-m-Y.
        $issueDate = $firstMark ? ($firstMark->getRawOriginal('main_dateofissue') ?: $firstMark->getRawOriginal('date_of_issue')) : null;
        $issueDate = $issueDate ?: $semSem->date_of_issue;
        $issueDate = $issueDate ?: ($firstMark ? $firstMark->getRawOriginal('exam_held_date') : null);
        $issueDate = $issueDate ?: $semSem->exam_held_date;
        if ($issueDate) {
            try {
                $issueDate = \Carbon\Carbon::parse($issueDate)->format('d-m-Y');
            } catch (\Throwable $e) {
                // keep raw
            }
        }

        // ── Year-wise summary (dynamic columns) ─────────────────────────────
        // The course's year list comes from the old syllabus terms
        // (clg_subject_old.term: "1st Year", "2nd Year", ...). For each year we
        // pull that year's marksheet submit rows for this student and total the
        // full marks / obtained marks, so e.g. a 2nd-year marksheet also shows
        // Always show 3 year columns for old student marksheet: First Year, Second Year, Third Year.
        // Only populate data for years up to the year currently being viewed.
        $yearTerms = ['1st Year', '2nd Year', '3rd Year'];
        // Make sure the current semester's year is always present
        if (!in_array($syllabusYear, $yearTerms, true)) {
            $yearTerms[] = $syllabusYear;
            usort($yearTerms, function ($a, $b) {
                return (int) preg_replace('/\D/', '', (string) $a) <=> (int) preg_replace('/\D/', '', (string) $b);
            });
        }
        // Determine current year number to limit data display
        $currentYearNum = (int) preg_replace('/\D/', '', (string) $syllabusYear);

        // Label ordinals for display (blade renders as "First<br>Year", "Second<br>Year"…)
        $labelOrdinals = [1 => 'First', 2 => 'Second', 3 => 'Third', 4 => 'Fourth', 5 => 'Fifth', 6 => 'Sixth'];
        $yearData = [];
        foreach ($yearTerms as $term) {
            $num = (int) preg_replace('/\D/', '', (string) $term);
            // Skip years beyond the current year being viewed
            if ($currentYearNum > 0 && $num > $currentYearNum) {
                $yearData[] = [
                    'label'    => $labelOrdinals[$num] ?? ucfirst(trim((string) $term)),
                    'term'     => $term,
                    'full'     => null,
                    'obtained' => null,
                ];
                continue;
            }
            $yearRows = OldMarksheetSubmit::where('enrollment_no', $semSem->enrollment_no)
                ->where('syllabus_year', $term)
                ->get();
            $full = 0;
            $obtained = 0;
            foreach ($yearRows as $m) {
                $full += (int) ($m->theory_max_marks ?? 0) + (int) ($m->practical_max_marks ?? 0);
                $obtained += (int) ($m->theory_marks ?? 0) + (int) ($m->practical_marks ?? 0);
            }
            $yearData[] = [
                // label is the ordinal word only ("First", "Second", ...) — the
                // blade renders it as "First<br>Year".
                'label'    => ($labelOrdinals[$num] ?? ucfirst(trim((string) $term))),
                'term'     => $term,
                'full'     => $full > 0 ? $full : null,
                'obtained' => $obtained > 0 ? $obtained : null,
            ];
        }

        // Grand totals across every year that has data.
        $totalFull = 0;
        $totalObtained = 0;
        foreach ($yearData as $y) {
            $totalFull += (int) ($y['full'] ?? 0);
            $totalObtained += (int) ($y['obtained'] ?? 0);
        }

        // Overall grade + grade point across the grand totals (same mapping as marksheet views).
        $overallGrade = 'N/A';
        $overallGradePoint = 'N/A';
        if ($totalFull > 0) {
            $pct = round(($totalObtained / $totalFull) * 100, 2);
            if ($pct >= 90) {
                $overallGrade = 'A+';
                $overallGradePoint = '10';
            } elseif ($pct >= 80) {
                $overallGrade = 'A';
                $overallGradePoint = '9';
            } elseif ($pct >= 70) {
                $overallGrade = 'B+';
                $overallGradePoint = '8';
            } elseif ($pct >= 60) {
                $overallGrade = 'B';
                $overallGradePoint = '7';
            } elseif ($pct >= 50) {
                $overallGrade = 'C';
                $overallGradePoint = '6';
            } else {
                $overallGrade = 'F';
                $overallGradePoint = '0';
            }
        }

        $studentData = (object) [
            'student_name'  => $student?->old_name ?? '',
            'father_name'   => $student?->old_fathername ?? '',
            'mother_name'   => $student?->old_mothername ?? '',
            'dob'           => $student?->old_dob ?? '',
            'centre'        => $instituteName,
            'course'        => $student?->old_course ?? '',
            'profile_image' => $student?->old_profile_img ?? '',
        ];

        return view('admindashboard.old-marksheet-front', compact(
            'marks', 'semSem', 'sign', 'syllabusYear', 'studentData',
            'centreCode', 'serialNo', 'barcodeNo', 'barcodeImg', 'subjectCodes',
            'examInfo', 'issueDate', 'yearData', 'totalFull', 'totalObtained',
            'overallGrade', 'overallGradePoint',
        ));
    }

    /**
     * Generate & download old semester marksheet as PDF
     */
    public function DownloadOldSemesterMarksheetPdf($semesterId)
    {
        $semSem = OldMarksheetSemester::findOrFail($semesterId);
        $marks = OldMarksheetSubmit::where('enrollment_no', $semSem->enrollment_no)
            ->where('syllabus_year', $semSem->syllabus_year)
            ->get();
        $sign = AddSign::first();
        $syllabusYear = $semSem->syllabus_year;
        $instituteName = $this->getOldStudentInstituteName($semSem->enrollment_no);

        $filename = 'old-marksheet-' . $semSem->enrollment_no . '-' . str_replace('/', '-', $syllabusYear) . '.pdf';

        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('pdf.old-marksheet-semester', compact('marks', 'semSem', 'sign', 'syllabusYear', 'instituteName'));
        return $pdf->stream($filename);
    }

    // ========== STUDENT 22-26 MARKSHEET (mirror of the old-student module) ==========

    /**
     * Look up institute name from a 22-26 student record.
     */
    private function get226StudentInstituteName($enrollmentNo): string
    {
        $student = OldStudentfromInstituteNew226::where('enrollment_no', $enrollmentNo)->first();
        if ($student && $student->old_centre) {
            return $student->old_centre;
        }
        $adminStudent = OldStudentfromNew226::where('enrollment_no', $enrollmentNo)->first();
        return $adminStudent->old_centre ?? '';
    }

    /**
     * Admin edit page for a 22-26 student's marksheet (auto-approve mode)
     * Mirrors the institute 22-26 edit page but saves are auto-approved.
     */
    public function Admin226MarksheetEdit(string $enrollmentno)
    {
        $data = OldStudentfromInstituteNew226::where('enrollment_no', $enrollmentno)->first();
        if (!$data) {
            $data = OldStudentfromNew226::where('enrollment_no', $enrollmentno)->first();
        }
        if (!$data) {
            abort(404, 'Student not found.');
        }

        $previousResult = $data->marksheets226;

        // Load subjects from ClgSubject (clg_subject syllabus) — same as the institute edit page
        $courses = ClgSubject::where('deleted', 0)
            ->forCourse($data->old_course, $data->old_duration ?? null)
            ->when($data->old_course_department, function ($q, $dept) {
                return $q->where('department', $dept);
            })
            ->orderByRaw('FIELD(term, "First Year", "Second Year", "Third Year", "First Semester", "Second Semester", "Third Semester", "Fourth Semester", "Fifth Semester", "Sixth Semester")')
            ->orderBy('id')
            ->get()
            ->groupBy('term');

        $semesterStatuses = OldMarksheetSemester226::where('enrollment_no', $enrollmentno)
            ->get()->keyBy('syllabus_year');

        // Exam-held records for this student's course/session/batch-month only
        // (exam_held_22_26). The batch month (old_months) must match the exam-held
        // record's batch so only the admission's own exam held appears.
        // Session is normalized in PHP because student rows may store a single
        // admission year ("2024") while exam-held rows store a range ("2022-23").
        $examHeldOptions = ClgExamHeld226::where('department', $data->old_course_department)
            ->where('course', $data->old_course)
            ->when($data->old_months, function ($q, $months) {
                return $q->where('batch', $months);
            })
            ->orderBy('id', 'desc')
            ->get()
            ->filter(fn ($ex) => $this->sessionMatches($data->old_session, $ex->session))
            ->values()
            // Decorate with display-only formatted values (mm-yyyy exam month,
            // dd-mm-yyyy pub/issue dates) for the exam-held select dropdown.
            ->each(function ($ex) {
                $ex->exam_held_display = $this->formatExamHeldMonth($ex->exam_held);
                $ex->date_of_publication_display = $this->formatDisplayDate($ex->date_of_publication);
                $ex->date_of_issue_display = $this->formatDisplayDate($ex->date_of_issue);
            });

        return view('admindashboard.admin-226-marksheet-edit', compact('data', 'courses', 'previousResult', 'semesterStatuses', 'examHeldOptions'));
    }

    /**
     * Admin save + auto-approve 22-26 semester marks
     */
    public function Admin226MarksheetSemesterSave(Request $request)
    {
        $enrollmentNo = $request->input('enrollment_no');
        $syllabusYear = $request->input('syllabus_year');

        $studentName  = $request->input('student_name');
        $fatherName   = $request->input('father_name', '');
        $courseName   = $request->input('course_name');
        $subjects     = $request->input('subjects', []);
        $theoryMax    = $request->input('theory_max_marks', []);
        $practicalMax = $request->input('practical_max_marks', []);
        $theoryMarks  = $request->input('theory_marks', []);
        $practicalMks = $request->input('practical_marks', []);
        $totalMarks   = $request->input('total_marks', []);
        $results      = $request->input('result', []);
        $grades       = $request->input('grade', []);
        $gradePoints  = $request->input('grade_point', []);

        $examHeldId = (int) $request->input('exam_held_id', 0);
        $examHeld = $examHeldId ? ClgExamHeld226::find($examHeldId) : null;
        if (!$examHeld) {
            $existingSem = OldMarksheetSemester226::where('enrollment_no', $enrollmentNo)
                ->where('syllabus_year', $syllabusYear)
                ->first();
            if ($existingSem && $existingSem->exam_held_id) {
                $examHeld = ClgExamHeld226::find($existingSem->exam_held_id);
            } else {
                return response()->json([
                    'status' => 422,
                    'message' => 'Please select an Exam Held before saving & auto-approving this semester.',
                ], 422);
            }
        }

        // One serial + one barcode per semester marksheet, shared by every subject row
        [$serialNo, $barCode] = app(OldMarksheetNumberService226::class)->resolve($enrollmentNo, $syllabusYear);

        // Subject name => subject_code lookup from the 22-26 syllabus table.
        $subjectCodeMap = [];
        if ($courseName) {
            $subjectCodeMap = ClgSubject::forCourse($courseName, ClgSubject::studentDuration226($enrollmentNo))
                ->where('deleted', 0)
                ->whereNotNull('subject_code')
                ->where('subject_code', '!=', '')
                ->pluck('subject_code', 'subject')
                ->toArray();
        }

        // Max-marks validation: marks must not exceed the subject's max (NA components skipped)
        foreach ($subjects as $idx => $subject) {
            if (empty($subject)) continue;
            $tMaxRaw = $theoryMax[$idx] ?? null;
            $pMaxRaw = $practicalMax[$idx] ?? null;
            $tMarksRaw = $theoryMarks[$idx] ?? null;
            $pMarksRaw = $practicalMks[$idx] ?? null;
            $tMax = (is_numeric($tMaxRaw) && $tMaxRaw > 0) ? (float) $tMaxRaw : null;
            $pMax = (is_numeric($pMaxRaw) && $pMaxRaw > 0) ? (float) $pMaxRaw : null;
            $tMarks = is_numeric($tMarksRaw) ? (float) $tMarksRaw : null;
            $pMarks = is_numeric($pMarksRaw) ? (float) $pMarksRaw : null;
            if ($tMax !== null && $tMarks !== null && $tMarks > $tMax) {
                return response()->json(['status' => 422, 'message' => "Theory marks for '{$subject}' cannot exceed {$tMax}."], 422);
            }
            if ($pMax !== null && $pMarks !== null && $pMarks > $pMax) {
                return response()->json(['status' => 422, 'message' => "Practical marks for '{$subject}' cannot exceed {$pMax}."], 422);
            }
        }

        foreach ($subjects as $idx => $subject) {
            if (empty($subject)) continue;
            if (empty($theoryMarks[$idx]) && empty($practicalMks[$idx]) && empty($totalMarks[$idx])) continue;

            OldMarksheetSubmit226::updateOrCreate(
                [
                    'enrollment_no' => $enrollmentNo,
                    'syllabus_year' => $syllabusYear,
                    'subject_name'  => $subject,
                ],
                [
                    'student_name'        => $studentName,
                    'father_name'         => $fatherName,
                    'course_name'         => $courseName,
                    'subject_code'        => $subjectCodeMap[$subject] ?? null,
                    'theory_max_marks'    => $theoryMax[$idx] ?? null,
                    'practical_max_marks' => $practicalMax[$idx] ?? null,
                    'theory_marks'        => $theoryMarks[$idx] ?? null,
                    'practical_marks'     => $practicalMks[$idx] ?? null,
                    'total_marks'         => $totalMarks[$idx] ?? null,
                    'result'              => $results[$idx] ?? null,
                    'grade'               => $grades[$idx] ?? null,
                    'grade_point'         => $gradePoints[$idx] ?? null,
                    'serial_no'           => $serialNo,
                    'bar_code'            => $barCode,
                    'exam_held_date'      => $examHeld ? $this->parseExamHeldDate($examHeld->exam_held) : null,
                    'date_of_issue'       => $examHeld?->date_of_issue,
                    'main_dateofissue'    => $examHeld?->date_of_issue,
                    'main_examheld'       => $examHeld ? $this->parseExamHeldDate($examHeld->exam_held) : null,
                ]
            );
        }

        OldMarksheetSemester226::updateOrCreate(
            [
                'enrollment_no' => $enrollmentNo,
                'syllabus_year' => $syllabusYear,
            ],
            [
                'semester_label'       => $syllabusYear,
                'marksheet_status'     => 'approved',
                'approved_at'          => now(),
                'rejected_reason'      => null,
                'exam_held_id'         => $examHeld?->id,
                'exam_held_date'       => $examHeld?->exam_held,
                'date_of_publication'  => $examHeld?->date_of_publication,
                'date_of_issue'        => $examHeld?->date_of_issue,
            ]
        );

        return response()->json([
            'status' => 200,
            'message' => 'Semester marks saved and auto-approved successfully!',
            'semester_status' => 'approved',
        ]);
    }

    /**
     * Fetch pending 22-26 marksheets (status = 'submitted')
     */
    public function Fetch226PendingMarksheets(Request $request)
    {
        $query = OldMarksheetSemester226::where('old_marksheet_semesters_22_26.marksheet_status', 'submitted')
            ->leftJoin('oldstudents_fromnew_institute_22_26', 'old_marksheet_semesters_22_26.enrollment_no', '=', 'oldstudents_fromnew_institute_22_26.enrollment_no')
            ->leftJoin('oldstudents_fromnew_22_26', 'old_marksheet_semesters_22_26.enrollment_no', '=', 'oldstudents_fromnew_22_26.enrollment_no')
            ->select(
                'old_marksheet_semesters_22_26.id as semester_id',
                'old_marksheet_semesters_22_26.enrollment_no',
                'old_marksheet_semesters_22_26.syllabus_year',
                'old_marksheet_semesters_22_26.semester_label',
                'old_marksheet_semesters_22_26.submitted_at',
                \DB::raw('COALESCE(oldstudents_fromnew_institute_22_26.old_name, oldstudents_fromnew_22_26.old_name) as old_name'),
                \DB::raw('COALESCE(oldstudents_fromnew_institute_22_26.old_centre, oldstudents_fromnew_22_26.old_centre) as old_centre'),
                \DB::raw('COALESCE(oldstudents_fromnew_institute_22_26.old_centre, oldstudents_fromnew_22_26.old_centre) as institute_name'),
                \DB::raw('COALESCE(oldstudents_fromnew_institute_22_26.old_course, oldstudents_fromnew_22_26.old_course) as old_course'),
                \DB::raw('COALESCE(oldstudents_fromnew_institute_22_26.old_session, oldstudents_fromnew_22_26.old_session) as course_session'),
                \DB::raw('COALESCE(oldstudents_fromnew_institute_22_26.old_months, oldstudents_fromnew_22_26.old_months) as course_month'),
                \DB::raw('COALESCE(oldstudents_fromnew_institute_22_26.year, oldstudents_fromnew_22_26.year) as course_year'),
                \DB::raw('COALESCE(oldstudents_fromnew_institute_22_26.old_course_department, oldstudents_fromnew_22_26.old_course_department) as course_department')
            );

        $query->where(function ($q) {
            $q->whereNotNull('oldstudents_fromnew_institute_22_26.id')
              ->orWhereNotNull('oldstudents_fromnew_22_26.id');
        });

        if ($request->filled('institute')) {
            $query->where('oldstudents_fromnew_institute_22_26.old_centre', $request->institute);
        }

        if ($request->filled('search')) {
            $s = $request->search;
            $query->where(function ($q) use ($s) {
                $q->where('old_marksheet_semesters_22_26.enrollment_no', 'like', "%{$s}%")
                  ->orWhere('oldstudents_fromnew_institute_22_26.old_name', 'like', "%{$s}%")
                  ->orWhere('oldstudents_fromnew_22_26.old_name', 'like', "%{$s}%");
            });
        }

        $semesters = $query->orderBy('old_marksheet_semesters_22_26.submitted_at', 'desc')->get();

        $students = $semesters->groupBy('enrollment_no')->map(function ($group) {
            $first = $group->first();
            return [
                'enrollment_no' => $first->enrollment_no,
                'old_name'      => $first->old_name,
                'old_centre'    => $first->old_centre,
                'old_course'    => $first->old_course,
                'course_year'   => $first->course_year,
                'course_month'  => $first->course_month,
                'semesters'     => $group->map(function ($s) {
                    return [
                        'semester_id'   => $s->semester_id,
                        'syllabus_year' => $s->syllabus_year,
                        'submitted_at'  => $s->submitted_at,
                    ];
                })->values(),
            ];
        })->values();

        return response()->json(['status' => 200, 'students' => $students]);
    }

    /**
     * Fetch the admin 22-26 marks entry list (approved students with at least
     * one non-approved semester marksheet). Mirrors the server-rendered
     * $admin226MarksEntryStudents dashboard list so the tab can refresh via AJAX.
     */
    public function Fetch226MarksEntryList(Request $request)
    {
        $students = OldStudentfromInstituteNew226::with('semesterStatuses226')
            ->orderByDesc('id')
            ->get()
            ->filter(fn ($s) => $s->status === 'approved' && $s->hasPendingMarksheets226())
            ->values()
            ->map(fn ($s) => [
                'enrollment_no' => $s->enrollment_no,
                'old_name'      => $s->old_name,
                'old_course'    => $s->old_course,
                'old_centre'    => $s->old_centre,
                'course_year'   => $s->year,
                'course_month'  => $s->old_months,
            ]);

        return response()->json(['status' => 200, 'students' => $students]);
    }

    /**
     * Fetch approved 22-26 marksheets (status = 'approved')
     */
    public function Fetch226ApprovedMarksheets(Request $request)
    {
        $query = OldMarksheetSemester226::where('old_marksheet_semesters_22_26.marksheet_status', 'approved')
            ->leftJoin('oldstudents_fromnew_institute_22_26', 'old_marksheet_semesters_22_26.enrollment_no', '=', 'oldstudents_fromnew_institute_22_26.enrollment_no')
            ->leftJoin('oldstudents_fromnew_22_26', 'old_marksheet_semesters_22_26.enrollment_no', '=', 'oldstudents_fromnew_22_26.enrollment_no')
            ->select(
                'old_marksheet_semesters_22_26.id as semester_id',
                'old_marksheet_semesters_22_26.enrollment_no',
                'old_marksheet_semesters_22_26.syllabus_year',
                'old_marksheet_semesters_22_26.semester_label',
                'old_marksheet_semesters_22_26.approved_at',
                'old_marksheet_semesters_22_26.exam_held_date',
                'old_marksheet_semesters_22_26.date_of_issue',
                \DB::raw('COALESCE(oldstudents_fromnew_institute_22_26.old_name, oldstudents_fromnew_22_26.old_name) as old_name'),
                \DB::raw('COALESCE(oldstudents_fromnew_institute_22_26.old_centre, oldstudents_fromnew_22_26.old_centre) as old_centre'),
                \DB::raw('COALESCE(oldstudents_fromnew_institute_22_26.old_centre, oldstudents_fromnew_22_26.old_centre) as institute_name'),
                \DB::raw('COALESCE(oldstudents_fromnew_institute_22_26.old_course, oldstudents_fromnew_22_26.old_course) as old_course'),
                \DB::raw('COALESCE(oldstudents_fromnew_institute_22_26.old_session, oldstudents_fromnew_22_26.old_session) as course_session'),
                \DB::raw('COALESCE(oldstudents_fromnew_institute_22_26.year, oldstudents_fromnew_22_26.year) as student_year'),
                \DB::raw('COALESCE(oldstudents_fromnew_institute_22_26.old_months, oldstudents_fromnew_22_26.old_months) as old_months')
            );

        $query->where(function ($q) {
            $q->whereNotNull('oldstudents_fromnew_institute_22_26.id')
              ->orWhereNotNull('oldstudents_fromnew_22_26.id');
        });

        if ($request->filled('institute')) {
            $query->where('oldstudents_fromnew_institute_22_26.old_centre', $request->institute);
        }

        if ($request->filled('search')) {
            $s = $request->search;
            $query->where(function ($q) use ($s) {
                $q->where('old_marksheet_semesters_22_26.enrollment_no', 'like', "%{$s}%")
                  ->orWhere('oldstudents_fromnew_institute_22_26.old_name', 'like', "%{$s}%")
                  ->orWhere('oldstudents_fromnew_22_26.old_name', 'like', "%{$s}%");
            });
        }

        // Month filter — "this" (default from the UI) shows only semesters
        // approved in the current month, "all" disables the filter, and a
        // specific "YYYY-MM" value filters that exact month.
        $monthFilter = $request->input('month', 'this');
        if ($monthFilter !== 'all' && $monthFilter !== '') {
            if ($monthFilter === 'this') {
                $query->whereYear('old_marksheet_semesters_22_26.approved_at', now()->year)
                      ->whereMonth('old_marksheet_semesters_22_26.approved_at', now()->month);
            } else {
                $monthParts = explode('-', $monthFilter);
                if (count($monthParts) === 2) {
                    $query->whereYear('old_marksheet_semesters_22_26.approved_at', $monthParts[0])
                          ->whereMonth('old_marksheet_semesters_22_26.approved_at', $monthParts[1]);
                }
            }
        }

        // Latest approvals first; newest semester as the tiebreak for the
        // imported rows that all share one approval timestamp.
        $semesters = $query->orderBy('old_marksheet_semesters_22_26.approved_at', 'desc')
            ->orderBy('old_marksheet_semesters_22_26.id', 'desc')
            ->get();

        $students = $semesters->groupBy('enrollment_no')->map(function ($group) {
            $first = $group->first();
            return [
                'enrollment_no' => $first->enrollment_no,
                'old_name'      => $first->old_name,
                'old_centre'    => $first->old_centre,
                'old_course'    => $first->old_course,
                'year'          => $first->student_year,
                'batch'         => $first->old_months,
                // Latest semester first (4th → 3rd → 2nd → 1st), regardless of
                // approval order — imported rows share one approval timestamp,
                // which used to leave the badges in ascending insertion order.
                'semesters'     => $group->map(function ($s) {
                    return [
                        'semester_id'    => $s->semester_id,
                        'syllabus_year'  => $s->syllabus_year,
                        'exam_held_date' => $s->exam_held_date,
                        'date_of_issue'  => $s->date_of_issue,
                    ];
                })->sortByDesc(fn ($s) => $this->oldMarksheetYearNumber($s['syllabus_year']))
                  ->values(),
            ];
        })->values();

        return response()->json(['status' => 200, 'students' => $students]);
    }

    /**
     * Fetch distinct months with approved 22-26 marksheets
     */
    public function Fetch226ApprovedMarksheetMonths(Request $request)
    {
        $query = OldMarksheetSemester226::where('marksheet_status', 'approved')
            ->selectRaw('DISTINCT YEAR(approved_at) as yr, MONTH(approved_at) as mo')
            ->whereNotNull('approved_at')
            ->orderBy('yr', 'desc')
            ->orderBy('mo', 'desc');

        $months = $query->get()->map(function ($row) {
            $date = \Carbon\Carbon::create($row->yr, $row->mo, 1);
            return [
                'value' => sprintf('%04d-%02d', $row->yr, $row->mo),
                'label' => $date->format('F Y'),
            ];
        });

        return response()->json(['status' => 200, 'months' => $months]);
    }

    /**
     * Fetch exam held options for a 22-26 semester (for admin approval modal)
     */
    public function Fetch226ExamHeldForSemester($semesterId)
    {
        $semSem = OldMarksheetSemester226::findOrFail($semesterId);

        $student = OldStudentfromInstituteNew226::where('enrollment_no', $semSem->enrollment_no)->first();
        if (!$student) {
            $student = OldStudentfromNew226::where('enrollment_no', $semSem->enrollment_no)->first();
        }

        $examHeldOptions = collect();
        if ($student) {
        $examHeldQuery = ClgExamHeld226::where('department', $student->old_course_department)
            ->where('course', $student->old_course);
        // Only exam-held records matching this student's batch month too, so a
        // 2024-2026 January admission only sees January exam-held records.
        if ($student->old_months) {
            $examHeldQuery->where('batch', $student->old_months);
        }
        $examHeldRecords = $examHeldQuery->orderBy('id', 'desc')->get()
            // Session normalized in PHP — students may store "2024" while
            // exam-held rows store "2022-23" style ranges.
            ->filter(fn ($ex) => $this->sessionMatches($student->old_session, $ex->session))
            ->values();
        // Only the exam-held row for THIS marksheet's semester (a semester-based
        // course submits one marksheet per semester, but the exam-held table has
        // a row per term, so every approval listed all of them).
        $examHeldRecords = $this->filterExamHeldBySemester(
            $examHeldRecords,
            $semSem->syllabus_year ?: $semSem->semester_label
        );
        $examHeldOptions = $examHeldRecords
            ->map(function ($ex) {
                return [
                    'id' => $ex->id,
                    // Display-only formats (mm-yyyy / dd-mm-yyyy). The option
                    // value is the record id and approval re-reads the record
                    // server-side, so formatting here never touches stored data.
                    'exam_held' => $this->formatExamHeldMonth($ex->exam_held),
                    'date_of_publication' => $this->formatDisplayDate($ex->date_of_publication),
                    'date_of_issue' => $this->formatDisplayDate($ex->date_of_issue),
                    // Session year (2025/2026) so two records for the same
                    // batch month (June 2025 vs June 2026) are tellable apart.
                    'year' => $ex->calendar_year,
                    // Year/Sem + batch of the record itself, shown in the option
                    // so a leftover row is never ambiguous.
                    'term' => $this->formatExamHeldTerm($ex->year, $ex->semester),
                    'batch' => $ex->batch,
                ];
            });
        }

        return response()->json([
            'status' => 200,
            'exam_held_options' => $examHeldOptions,
            'semester' => [
                'enrollment_no' => $semSem->enrollment_no,
                'syllabus_year' => $semSem->syllabus_year,
            ],
        ]);
    }

    /**
     * Approve 22-26 semester marksheet
     */
    public function Approve226Semester(Request $request)
    {
        try {
            $request->validate([
                'semester_id' => 'required|exists:old_marksheet_semesters_22_26,id',
                'exam_held_id' => 'required|exists:exam_held_22_26,id',
            ]);

            $semSem = OldMarksheetSemester226::findOrFail($request->semester_id);
            if ($semSem->marksheet_status !== 'submitted') {
                return response()->json(['status' => 400, 'message' => 'Semester is not in submitted status'], 400);
            }

            $examHeld = ClgExamHeld226::findOrFail($request->exam_held_id);

            $examHeldDate = $this->parseExamHeldDate($examHeld->exam_held);

            $semSem->update([
                'marksheet_status' => 'approved',
                'approved_at' => now(),
                'rejected_reason' => null,
                'exam_held_id' => $examHeld->id,
                'exam_held_date' => $examHeld->exam_held,
                'date_of_publication' => $examHeld->date_of_publication,
                'date_of_issue' => $examHeld->date_of_issue,
            ]);

            OldMarksheetSubmit226::where('enrollment_no', $semSem->enrollment_no)
                ->where('syllabus_year', $semSem->syllabus_year)
                ->update([
                    'exam_held_date' => $examHeldDate,
                    'date_of_issue' => $examHeld->date_of_issue,
                    'main_dateofissue' => $examHeld->date_of_issue,
                    'main_examheld' => $examHeldDate,
                ]);

            // Per-document identity: this marksheet gets its OWN serial +
            // barcode (legacy stamps are preserved), generated at approval.
            [$msSerial, $msBar] = UniqueDocumentNumberService::issueMarksheetPair('old_marksheet_submits_22_26', $semSem->enrollment_no, $semSem->syllabus_year);
            UniqueDocumentNumberService::stampMarksheet('old_marksheet_submits_22_26', 'old_marksheet_semesters_22_26', $semSem->enrollment_no, $semSem->syllabus_year, $msSerial, $msBar);

            // If that was the LAST marksheet of the course, issue the
            // certificate's own unique pair now.
            UniqueDocumentNumberService::issueCertificatePairIfNeeded(
                'oldstudents_fromnew_institute_22_26',
                'old_marksheet_submits_22_26',
                'old_marksheet_semesters_22_26',
                $semSem->enrollment_no,
                function () use ($semSem) {
                    $student = \App\Models\OldStudentfromInstituteNew226::where('enrollment_no', $semSem->enrollment_no)->first()
                        ?? \App\Models\OldStudentfromNew226::where('enrollment_no', $semSem->enrollment_no)->first();

                    return $student ? $student->expectedSemesterTerms226() : collect();
                }
            );

            return response()->json(['status' => 200, 'message' => 'Semester marksheet approved successfully!']);
        } catch (ValidationException $e) {
            return response()->json(['status' => 422, 'message' => 'Validation error', 'errors' => $e->errors()], 422);
        } catch (\Exception $e) {
            return response()->json(['status' => 500, 'message' => 'Error: ' . $e->getMessage()], 500);
        }
    }

    /**
     * Reject 22-26 semester marksheet with reason
     */
    public function Reject226Semester(Request $request)
    {
        try {
            $request->validate([
                'semester_id' => 'required|exists:old_marksheet_semesters_22_26,id',
                'reason' => 'required|string|min:5',
            ]);

            $semSem = OldMarksheetSemester226::findOrFail($request->semester_id);
            if ($semSem->marksheet_status !== 'submitted') {
                return response()->json(['status' => 400, 'message' => 'Semester is not in submitted status'], 400);
            }

            $semSem->update([
                'marksheet_status' => 'rejected',
                'rejected_at' => now(),
                'rejected_reason' => $request->reason,
            ]);

            return response()->json(['status' => 200, 'message' => 'Semester marksheet rejected.']);
        } catch (ValidationException $e) {
            return response()->json(['status' => 422, 'message' => 'Validation error', 'errors' => $e->errors()], 422);
        } catch (\Exception $e) {
            return response()->json(['status' => 500, 'message' => 'Error: ' . $e->getMessage()], 500);
        }
    }

    /**
     * Admin view of a 22-26 semester marksheet (design from 'student 22-26'
     * folder, converted to blade — all data dynamic).
     */
    public function View226SemesterMarksheet($semesterId)
    {
        $semSem = OldMarksheetSemester226::findOrFail($semesterId);

        $marks = OldMarksheetSubmit226::where('enrollment_no', $semSem->enrollment_no)
            ->where('syllabus_year', $semSem->syllabus_year)
            ->get();

        // AddSign record that actually carries the marksheet signs
        // (PREPARED BY / CHECKED BY / CONTROLLER OF EXAMINATION) from the
        // Add Sign modal — not blindly the first row.
        $sign = AddSign::orderByRaw("(COALESCE(prepared_by, '') <> '') + (COALESCE(checked_by, '') <> '') + (COALESCE(examination_controller, '') <> '') DESC")
            ->first() ?: AddSign::first();
        $syllabusYear = $semSem->syllabus_year;
        $instituteName = $this->get226StudentInstituteName($semSem->enrollment_no);

        // ── Front marksheet design data ──
        // Student profile from the 22-26 admission tables (institute or admin source).
        $student = OldStudentfromInstituteNew226::where('enrollment_no', $semSem->enrollment_no)->first()
            ?: OldStudentfromNew226::where('enrollment_no', $semSem->enrollment_no)->first();

        // Subject codes from the 22-26 syllabus (clg_subject.subject_code).
        $subjectCodes = [];
        if ($student && $student->old_course) {
            $subjectCodes = ClgSubject::forCourse($student->old_course, $student->old_duration ?? null)
                ->where('deleted', 0)
                ->pluck('subject_code', 'subject')
                ->toArray();
        }

        // Order the marks table by subject code (CNA-01, -02, -03, ...) to match
        // the official marksheet layout. The code isn't a column on the marks row,
        // so we sort by the looked-up code (falling back to the subject name).
        $marks = $marks->sortBy(function ($m) use ($subjectCodes) {
            return $subjectCodes[$m->subject_name] ?? $m->subject_name;
        }, SORT_NATURAL | SORT_FLAG_CASE)->values();

        // ── Pending: show plain info view (no barcode, no sr.no) ──
        // When the marksheet has not been approved yet, display a simple
        // result-info view similar to the institute panel instead of the
        // full approved marksheet design.
        if ($semSem->marksheet_status !== 'approved') {
            return view('admindashboard.226-marksheet-semester-view', compact(
                'marks', 'semSem', 'sign', 'syllabusYear', 'subjectCodes',
            ));
        }

        // ── Approved: full marksheet design with barcode + sr.no ──
        // Marksheet serial no + barcode from the marksheet submit rows.
        $firstMark = $marks->first();
        $serialNo = $firstMark?->serial_no ?: ($student->serial_no ?? '');
        $barcodeNo = $firstMark?->bar_code ?: ($student->bar_code ?? '');

        // Real dynamic barcode image (Picqer) as base64 PNG so it renders in
        // browser, print/PDF and JPG (no external chart service needed).
        $barcodeImg = null;
        if ($barcodeNo !== '' && $barcodeNo !== null) {
            try {
                $barcodeImg = base64_encode((new \Picqer\Barcode\BarcodeGeneratorPNG())->getBarcode(
                    $barcodeNo,
                    \Picqer\Barcode\BarcodeGeneratorPNG::TYPE_CODE_128,
                    2,
                    45
                ));
            } catch (\Throwable $e) {
                $barcodeImg = null;
            }
        }

        // Exam held date: normalise every stored layout ("YYYY-MM", "MM/YYYY",
        // a full date, ...) to the design's "F, Y" (e.g. January, 2026) and the
        // year shown under STATEMENT OF MARKS.
        $examHeld = '';
        $year = '';
        $rawExamHeld = $semSem->exam_held_date;
        if ($firstMark) {
            $rawExamHeld = $firstMark->getRawOriginal('main_examheld')
                ?: $firstMark->getRawOriginal('exam_held_date') ?: $rawExamHeld;
        }
        if ($rawExamHeld) {
            try {
                $examDate = \Carbon\Carbon::parse($rawExamHeld);
                $examHeld = $examDate->format('F, Y');
                $year = $examDate->format('Y');
            } catch (\Throwable $e) {
                $examHeld = $rawExamHeld;
            }
        }

        // Date of issue (RESULT DECLARED): marksheet main_dateofissue ->
        // date_of_issue -> semester -> exam held date (never blank).
        $issueDate = $firstMark ? ($firstMark->getRawOriginal('main_dateofissue') ?: $firstMark->getRawOriginal('date_of_issue')) : null;
        $issueDate = $issueDate ?: $semSem->date_of_issue;
        $issueDate = $issueDate ?: ($firstMark ? $firstMark->getRawOriginal('exam_held_date') : null);
        $issueDate = $issueDate ?: $semSem->exam_held_date;
        if ($issueDate) {
            try {
                $issueDate = \Carbon\Carbon::parse($issueDate)->format('d-m-Y');
            } catch (\Throwable $e) {
                // keep raw
            }
        }

        // Course duration from the 22-26 syllabus (e.g. "2 Years").
        $courseDuration = '';
        if ($student && $student->old_course) {
            $courseDuration = ClgSubject::forCourse($student->old_course, $student->old_duration ?? null)
                ->where('deleted', 0)
                ->whereNotNull('duration')
                ->where('duration', '!=', '')
                ->value('duration') ?: '';
        }

        // ── Semester summary (dynamic columns) ──────────────────────────────
        // Year columns come from the student's OWN semester rows
        // (old_marksheet_semesters_22_26.syllabus_year: "1st Year", "2nd Year",
        // ...) so the labels always match the marksheet submit rows. The
        // syllabus term labels ("1st Semester", "Term 1") do NOT match the
        // stored syllabus_year values, which previously left the earlier-year
        // columns empty. For each year we pull that year's submit rows for this
        // student and total the full marks / obtained marks.
        $yearTerms = OldMarksheetSemester226::where('enrollment_no', $semSem->enrollment_no)
            ->distinct()
            ->orderBy('syllabus_year')
            ->pluck('syllabus_year')
            ->values()
            ->toArray();
        if (empty($yearTerms)) {
            $yearTerms = OldMarksheetSubmit226::where('enrollment_no', $semSem->enrollment_no)
                ->distinct()
                ->orderBy('syllabus_year')
                ->pluck('syllabus_year')
                ->values()
                ->toArray();
        }
        if (!in_array($syllabusYear, $yearTerms, true)) {
            $yearTerms[] = $syllabusYear;
        }
        usort($yearTerms, function ($a, $b) {
            return (int) preg_replace('/\D/', '', (string) $a) <=> (int) preg_replace('/\D/', '', (string) $b);
        });

        // Only show terms UP TO the term currently being viewed.
        $currentYearNum = (int) preg_replace('/\D/', '', (string) $syllabusYear);
        if ($currentYearNum < 1) {
            $currentYearNum = PHP_INT_MAX;
        }
        $yearData = [];
        foreach ($yearTerms as $term) {
            $num = (int) preg_replace('/\D/', '', (string) $term);
            if ($num > $currentYearNum) {
                continue;
            }
            $yearRows = OldMarksheetSubmit226::where('enrollment_no', $semSem->enrollment_no)
                ->where('syllabus_year', $term)
                ->get();
            $full = 0;
            $obtained = 0;
            foreach ($yearRows as $m) {
                $full += (int) ($m->theory_max_marks ?? 0) + (int) ($m->practical_max_marks ?? 0);
                $obtained += (int) ($m->theory_marks ?? 0) + (int) ($m->practical_marks ?? 0);
            }
            $yearData[] = [
                'label'    => trim((string) $term),
                'term'     => $term,
                'full'     => $full > 0 ? $full : null,
                'obtained' => $obtained > 0 ? $obtained : null,
            ];
        }

        // Fixed six Sem/Year summary columns — always rendered in the footer
        // table (First…Sixth); slots without data stay empty.
        $ordinalLabels = [
            1 => 'First Sem/Year',
            2 => 'Second Sem/Year',
            3 => 'Third Sem/Year',
            4 => 'Fourth Sem/Year',
            5 => 'Fifth Sem',
            6 => 'Sixth Sem',
        ];
        $yearDataByNum = [];
        foreach ($yearData as $yd) {
            $num = (int) preg_replace('/\D/', '', (string) ($yd['term'] ?? ''));
            if ($num >= 1 && $num <= 6) {
                $yearDataByNum[$num] = $yd;
            }
        }
        $yearColumns = [];
        foreach ($ordinalLabels as $num => $label) {
            $yearColumns[] = [
                'label'    => $label,
                'full'     => $yearDataByNum[$num]['full'] ?? null,
                'obtained' => $yearDataByNum[$num]['obtained'] ?? null,
            ];
        }

        // Grand totals across every term that has data.
        $totalFull = 0;
        $totalObtained = 0;
        foreach ($yearData as $y) {
            $totalFull += (int) ($y['full'] ?? 0);
            $totalObtained += (int) ($y['obtained'] ?? 0);
        }

        // Percentage / Result / Division shown in the marks-table footer refer to
        // the CURRENT semester's subjects (the table above), not the cross-year
        // grand total. (The summary "Result Overall" grade below stays cross-year.)
        $semFull = 0;
        $semObtained = 0;
        foreach ($marks as $m) {
            $semFull += (int) ($m->theory_max_marks ?? 0) + (int) ($m->practical_max_marks ?? 0);
            $semObtained += (int) ($m->theory_marks ?? 0) + (int) ($m->practical_marks ?? 0);
        }
        $percentage = $semFull > 0 ? round(($semObtained / $semFull) * 100, 2) : 0;
        $result = $percentage >= 33 ? 'Pass' : 'Fail';
        if ($percentage >= 60) {
            $division = '1st Division';
        } elseif ($percentage >= 45) {
            $division = '2nd Division';
        } elseif ($percentage >= 33) {
            $division = '3rd Division';
        } else {
            $division = 'Fail';
        }
        if ($percentage >= 90) {
            $qualitativeValue = 'Outstanding';
        } elseif ($percentage >= 80) {
            $qualitativeValue = 'Excellent';
        } elseif ($percentage >= 70) {
            $qualitativeValue = 'Very Good';
        } elseif ($percentage >= 60) {
            $qualitativeValue = 'Good';
        } elseif ($percentage >= 50) {
            $qualitativeValue = 'Fair';
        } else {
            $qualitativeValue = 'Poor';
        }

        // Overall grade + grade point across the grand totals.
        $overallGrade = 'N/A';
        $overallGradePoint = 'N/A';
        if ($totalFull > 0) {
            $pct = round(($totalObtained / $totalFull) * 100, 2);
            if ($pct >= 90) {
                $overallGrade = 'A+';
                $overallGradePoint = '10';
            } elseif ($pct >= 80) {
                $overallGrade = 'A';
                $overallGradePoint = '9';
            } elseif ($pct >= 70) {
                $overallGrade = 'B+';
                $overallGradePoint = '8';
            } elseif ($pct >= 60) {
                $overallGrade = 'B';
                $overallGradePoint = '7';
            } elseif ($pct >= 50) {
                $overallGrade = 'C';
                $overallGradePoint = '6';
            } else {
                $overallGrade = 'F';
                $overallGradePoint = '0';
            }
        }

        $studentName = strtoupper(trim((string) ($student->old_name ?? ''))) ?: '—';
        $fatherName = $student->old_fathername ?? '';
        $courseName = $student->old_course ?? ($firstMark->course_name ?? '');

        return view('admindashboard.226-marksheet-front', compact(
            'marks', 'semSem', 'sign', 'syllabusYear', 'instituteName', 'student',
            'serialNo', 'barcodeNo', 'barcodeImg', 'subjectCodes',
            'examHeld', 'year', 'issueDate', 'courseDuration',
            'yearData', 'yearColumns', 'totalFull', 'totalObtained', 'percentage', 'result',
            'division', 'qualitativeValue', 'overallGrade', 'overallGradePoint',
            'studentName', 'fatherName', 'courseName',
        ));
    }

    /**
     * Generate & download 22-26 semester marksheet as PDF
     */
    public function Download226SemesterMarksheetPdf($semesterId)
    {
        $semSem = OldMarksheetSemester226::findOrFail($semesterId);
        $marks = OldMarksheetSubmit226::where('enrollment_no', $semSem->enrollment_no)
            ->where('syllabus_year', $semSem->syllabus_year)
            ->get();
        $sign = AddSign::first();
        $syllabusYear = $semSem->syllabus_year;
        $instituteName = $this->get226StudentInstituteName($semSem->enrollment_no);

        $filename = '226-marksheet-' . $semSem->enrollment_no . '-' . str_replace('/', '-', $syllabusYear) . '.pdf';

        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('pdf.226-marksheet-semester', compact('marks', 'semSem', 'sign', 'syllabusYear', 'instituteName'));
        return $pdf->stream($filename);
    }

    // ========== INSTITUTE RENEWAL MANAGEMENT ==========

    public function GetRenewalPlans()
    {
        $plans = \App\Models\InstituteRenewalPlan::where('status', 'active')
            ->orderBy('duration_years', 'asc')
            ->get()
            ->map(function ($plan) {
                return [
                    'id' => $plan->id,
                    'duration_years' => $plan->duration_years,
                    'price' => (float) $plan->price,
                    'status' => $plan->status,
                ];
            });

        return response()->json([
            'status' => 200,
            'plans' => $plans,
        ]);
    }

    public function UpdateRenewalPlans(Request $request)
    {
        $request->validate([
            'plans' => 'required|array',
            'plans.*.duration_years' => 'required|integer|min:1',
            'plans.*.price' => 'required|numeric|min:0.01',
        ]);

        foreach ($request->plans as $planData) {
            \App\Models\InstituteRenewalPlan::updateOrCreate(
                ['duration_years' => $planData['duration_years']],
                [
                    'price' => $planData['price'],
                    'status' => 'active',
                ]
            );
        }

        return response()->json([
            'status' => 200,
            'message' => 'Renewal plans updated successfully.',
        ]);
    }

    public function GetPendingRenewalRequests()
    {
        $requests = \App\Models\InstituteRenewalRequest::with('institute')
            ->where('status', 'pending')
            ->orderBy('requested_at', 'asc')
            ->get()
            ->map(function ($req) {
                return [
                    'id' => $req->id,
                    'institute_id' => $req->institute_id,
                    'institute_name' => $req->institute->institute_name ?? 'N/A',
                    'duration_years' => $req->duration_years,
                    'amount' => (float) $req->amount,
                    'current_expiry_date' => $req->current_expiry_date ? $req->current_expiry_date->format('d-m-Y') : 'N/A',
                    'requested_at' => $req->requested_at ? $req->requested_at->format('d-m-Y H:i') : '',
                ];
            });

        return response()->json([
            'status' => 200,
            'requests' => $requests,
        ]);
    }

    public function ApproveRenewalRequest($id, Request $request)
    {
        $request->validate([
            'admin_note' => 'nullable|string|max:500',
        ]);

        return DB::transaction(function () use ($id, $request) {
            $renewalRequest = \App\Models\InstituteRenewalRequest::where('id', $id)
                ->lockForUpdate()
                ->first();

            if (!$renewalRequest) {
                return response()->json(['status' => 404, 'message' => 'Renewal request not found.'], 404);
            }

            if ($renewalRequest->status !== 'pending') {
                return response()->json(['status' => 400, 'message' => 'This request has already been processed.'], 400);
            }

            $institute = \App\Models\AddInstitute::find($renewalRequest->institute_id);
            if (!$institute) {
                return response()->json(['status' => 404, 'message' => 'Institute not found.'], 404);
            }

            $walletService = new WalletService();
            $wallet = $walletService->getOrCreateWallet($institute->id);

            if ($wallet->balance < $renewalRequest->amount) {
                return response()->json([
                    'status' => 400,
                    'message' => 'Insufficient wallet balance. Institute has ₹' . $wallet->balance . ' but renewal costs ₹' . $renewalRequest->amount,
                ], 400);
            }

            $adminUser = Auth::guard('admin')->user();

            $renewalRequest->status = 'approved';
            $renewalRequest->new_expiry_date = $institute->institute_end_date
                ? now()->addYears($renewalRequest->duration_years)->toDateString()
                : now()->addYears($renewalRequest->duration_years)->toDateString();
            $renewalRequest->admin_note = $request->admin_note;
            $renewalRequest->actioned_at = now();
            $renewalRequest->actioned_by = $adminUser ? $adminUser->id : null;
            $renewalRequest->save();

            $walletService->debit(
                $institute->id,
                (float) $renewalRequest->amount,
                'institute_renewal',
                (string) $renewalRequest->id,
                'admin',
                $adminUser ? $adminUser->id : null,
                'Renewal for ' . $renewalRequest->duration_years . ' year(s)'
            );

            $institute->institute_end_date = $renewalRequest->new_expiry_date;
            $institute->save();

            return response()->json([
                'status' => 200,
                'message' => 'Renewal request approved successfully. Institute extended until ' . $renewalRequest->new_expiry_date,
            ]);
        });
    }

    public function RejectRenewalRequest($id, Request $request)
    {
        $request->validate([
            'admin_note' => 'required|string|max:500',
        ]);

        return DB::transaction(function () use ($id, $request) {
            $renewalRequest = \App\Models\InstituteRenewalRequest::where('id', $id)
                ->lockForUpdate()
                ->first();

            if (!$renewalRequest) {
                return response()->json(['status' => 404, 'message' => 'Renewal request not found.'], 404);
            }

            if ($renewalRequest->status !== 'pending') {
                return response()->json(['status' => 400, 'message' => 'This request has already been processed.'], 400);
            }

            $adminUser = Auth::guard('admin')->user();

            $renewalRequest->status = 'rejected';
            $renewalRequest->admin_note = $request->admin_note;
            $renewalRequest->actioned_at = now();
            $renewalRequest->actioned_by = $adminUser ? $adminUser->id : null;
            $renewalRequest->save();

            return response()->json([
                'status' => 200,
                'message' => 'Renewal request rejected.',
            ]);
        });
    }

    /**
     * Fetch institute students whose all semesters are approved (ready for certificate)
     */
    public function FetchCertificateReadyStudents(Request $request)
    {
        try {
            $query = \App\Models\InstituteStudentPersonalDetails::where('status', 'approved')
                ->with('semesterStatuses');

            if ($request->filled('institute')) {
                $query->where('institute_name', $request->institute);
            }

            if ($request->filled('search')) {
                $s = $request->search;
                $query->where(function ($q) use ($s) {
                    $q->where('applicant_enrollment_no', 'like', "%{$s}%")
                      ->orWhere('applicant_first_name', 'like', "%{$s}%")
                      ->orWhere('applicant_last_name', 'like', "%{$s}%");
                });
            }

            // Month filter — "this" (default from the UI) keeps only students
            // whose latest marksheet approval falls in the current month;
            // "all" disables the filter; "YYYY-MM" filters that exact month.
            $monthFilter = $request->input('month', 'this');

            $students = $query->get();
            $result = [];

            foreach ($students as $std) {
                $semStatuses = $std->semesterStatuses;
                $total = $semStatuses->count();
                $approved = $semStatuses->where('marksheet_status', 'approved')->count();

                if ($total > 0 && $approved === $total) {
                    // Check if certificate already issued in student_documents
                    $certIssued = \App\Models\StudentDocument::where('enrollment_no', $std->applicant_enrollment_no)
                        ->where('student_type', 'institute')
                        ->where('document_type', 'certificate')
                        ->exists();

                    $latestApprovedAt = $semStatuses
                        ->where('marksheet_status', 'approved')
                        ->max('approved_at');

                    // Month filter on the student's latest marksheet approval.
                    if ($monthFilter !== 'all' && $monthFilter !== '') {
                        if (!$latestApprovedAt) {
                            continue;
                        }
                        $latestAt = \Carbon\Carbon::parse($latestApprovedAt);
                        if ($monthFilter === 'this') {
                            if (!$latestAt->isSameMonth(now())) {
                                continue;
                            }
                        } else {
                            $monthParts = explode('-', $monthFilter);
                            if (count($monthParts) === 2
                                && ((int) $monthParts[0] !== (int) $latestAt->format('Y')
                                    || (int) $monthParts[1] !== (int) $latestAt->format('n'))) {
                                continue;
                            }
                        }
                    }

                    $result[] = [
                        'enrollment_no'    => $std->applicant_enrollment_no,
                        'first_name'       => $std->applicant_first_name,
                        'last_name'        => $std->applicant_last_name,
                        'institute_name'   => $std->institute_name,
                        'course'           => $std->applicant_course,
                        'year'             => $std->applicant_course_year,
                        'batch'            => $std->applicant_course_month,
                        'total_semesters'  => $total,
                        'approved_count'   => $approved,
                        'certificate_issued' => $certIssued,
                        'latest_approved_at' => $latestApprovedAt,
                    ];
                }
            }

            // Latest certificate-ready students first — newest final approval at
            // the top, students whose marksheets were never approved (no date)
            // pushed to the end.
            $result = collect($result)->sortByDesc('latest_approved_at')->values()->all();

            return response()->json(['status' => 200, 'students' => $result]);
        } catch (\Exception $e) {
            return response()->json(['status' => 500, 'message' => 'Error: ' . $e->getMessage()], 500);
        }
    }

    /**
     * Old students whose EVERY expected marksheet for their course is approved by
     * the admin — only these are certificate-ready. Expected terms come from the
     * old syllabus (year-wise: 1st/2nd/3rd Year; semester-wise: 4 semesters, etc.),
     * so e.g. a 3-year course needs all 3 marksheets approved before the student
     * appears here.
     */
    public function FetchOldStudentCertificateReady(Request $request)
    {
        try {
            // Newest admissions first — stable tiebreak for the imported rows
            // that all share one approval timestamp (the final sort below).
            $query = OldStudentfromInstituteNew::with('semesterStatuses')
                ->whereRaw('LOWER(status) = ?', ['approved'])
                ->orderByDesc('id');

            if ($request->filled('institute')) {
                $query->where('old_centre', $request->institute);
            }

            // Month filter — "this" (default from the UI) keeps only students
            // whose latest marksheet approval falls in the current month;
            // "all" disables the filter; "YYYY-MM" filters that exact month.
            $monthFilter = $request->input('month', 'this');

            $students = $query->get();
            $result = [];

            foreach ($students as $std) {
                // hasPendingMarksheets() === false → every expected marksheet term is approved
                if ($std->hasPendingMarksheets()) {
                    continue;
                }

                $semStatuses = $std->semesterStatuses;
                $total = $semStatuses->count();
                $approved = $semStatuses->where('marksheet_status', 'approved')->count();

                // Extra guard for courses with no old-syllabus term data: fall back to
                // the course's configured duration (choose_sem_or_year_count) so a
                // 3-year student with only 2 approved marksheets never gets a certificate.
                if ($std->expectedSemesterTerms()->isEmpty()) {
                    $course = $std->course; // CreateCourse via old_course
                    $expectedCount = $course ? (int) $course->choose_sem_or_year_count : 0;
                    if ($expectedCount > 0 && $approved < $expectedCount) {
                        continue;
                    }
                    if ($expectedCount <= 0 && $approved === 0) {
                        continue; // nothing to verify against — not certificate-ready
                    }
                }

                $latestApprovedAt = $semStatuses
                    ->where('marksheet_status', 'approved')
                    ->max('approved_at');

                // Month filter on the student's latest marksheet approval.
                if ($monthFilter !== 'all' && $monthFilter !== '') {
                    if (!$latestApprovedAt) {
                        continue;
                    }
                    $latestAt = \Carbon\Carbon::parse($latestApprovedAt);
                    if ($monthFilter === 'this') {
                        if (!$latestAt->isSameMonth(now())) {
                            continue;
                        }
                    } else {
                        $monthParts = explode('-', $monthFilter);
                        if (count($monthParts) === 2
                            && ((int) $monthParts[0] !== (int) $latestAt->format('Y')
                                || (int) $monthParts[1] !== (int) $latestAt->format('n'))) {
                            continue;
                        }
                    }
                }

                $dupIds = \App\Models\OldDuplicateApplication::duplicateDocIds($std->enrollment_no, 'certificate');
                $result[] = [
                    'enrollment_no'   => $std->enrollment_no,
                    'student_name'    => $std->old_name,
                    'institute_name'  => $std->old_centre,
                    'course'          => $std->old_course,
                    'year'            => $std->year,
                    'batch'           => $std->old_months,
                    'total_semesters' => $total,
                    'approved_count'  => $approved,
                    'student_id'      => $std->id,
                    'latest_approved_at' => $latestApprovedAt,
                    'has_duplicate'   => count($dupIds) > 0,
                    'duplicate_doc_ids' => $dupIds,
                ];
            }

            // Latest certificate-ready students first — the student whose most
            // recent marksheet approval is newest appears at the top. Ties
            // (imported batches sharing one approval timestamp) keep the
            // newest-admission-first order from the query above.
            $result = collect($result)->sort(function ($a, $b) {
                $byApproval = $b['latest_approved_at'] <=> $a['latest_approved_at'];
                if ($byApproval !== 0) {
                    return $byApproval;
                }
                return $b['student_id'] <=> $a['student_id'];
            })->values()->all();

            return response()->json(['status' => 200, 'students' => $result]);
        } catch (\Exception $e) {
            return response()->json(['status' => 500, 'message' => 'Error: ' . $e->getMessage()], 500);
        }
    }

    /**
     * Fetch 22-26 students whose EVERY course marksheet (year/semester-wise) is
     * approved — mirror of FetchOldStudentCertificateReady for the 22-26 module.
     */
    public function Fetch226StudentCertificateReady(Request $request)
    {
        try {
            // Newest admissions first — stable tiebreak for the imported rows
            // that all share one approval timestamp (the final sort below).
            $query = OldStudentfromInstituteNew226::with('semesterStatuses226')
                ->whereRaw('LOWER(status) = ?', ['approved'])
                ->orderByDesc('id');

            if ($request->filled('institute')) {
                $query->where('old_centre', $request->institute);
            }

            // Month filter — "this" (default from the UI) keeps only students
            // whose latest marksheet approval falls in the current month;
            // "all" disables the filter; "YYYY-MM" filters that exact month.
            $monthFilter = $request->input('month', 'this');

            $students = $query->get();
            $result = [];

            foreach ($students as $std) {
                $expectedTerms = $std->expectedSemesterTerms226();
                $semStatuses = $std->semesterStatuses226;
                $total = $semStatuses->count();
                $approved = $semStatuses->where('marksheet_status', 'approved')->count();

                if ($expectedTerms->isNotEmpty()) {
                    // Every expected 22-26 syllabus term must have an approved marksheet.
                    // The syllabus stores terms as "Term 1" but imported marksheet
                    // semesters use "1st Year" — normalize both sides before comparing
                    // so e.g. a student with an approved "1st Year" marksheet satisfies
                    // the syllabus' "Term 1" requirement.
                    $expectedNormalized = $expectedTerms
                        ->map(fn ($t) => $this->normalizeOldTerm((string) $t))
                        ->unique()
                        ->values();
                    $approvedYears = $semStatuses
                        ->where('marksheet_status', 'approved')
                        ->pluck('syllabus_year')
                        ->map(fn ($y) => $this->normalizeOldTerm((string) $y))
                        ->unique()
                        ->values();
                    if ($expectedNormalized->diff($approvedYears)->isNotEmpty()) {
                        continue;
                    }
                } else {
                    // No syllabus term data — fall back to the status-based check,
                    // and never treat a student with zero approved marksheets as ready.
                    if ($std->hasPendingMarksheets226()) {
                        continue;
                    }
                    if ($approved === 0) {
                        continue;
                    }
                }

                $latestApprovedAt = $semStatuses
                    ->where('marksheet_status', 'approved')
                    ->max('approved_at');

                // Month filter on the student's latest marksheet approval.
                if ($monthFilter !== 'all' && $monthFilter !== '') {
                    if (!$latestApprovedAt) {
                        continue;
                    }
                    $latestAt = \Carbon\Carbon::parse($latestApprovedAt);
                    if ($monthFilter === 'this') {
                        if (!$latestAt->isSameMonth(now())) {
                            continue;
                        }
                    } else {
                        $monthParts = explode('-', $monthFilter);
                        if (count($monthParts) === 2
                            && ((int) $monthParts[0] !== (int) $latestAt->format('Y')
                                || (int) $monthParts[1] !== (int) $latestAt->format('n'))) {
                            continue;
                        }
                    }
                }

                $result[] = [
                    'enrollment_no'   => $std->enrollment_no,
                    'student_name'    => $std->old_name,
                    'institute_name'  => $std->old_centre,
                    'course'          => $std->old_course,
                    'year'            => $std->year,
                    'batch'           => $std->old_months,
                    'total_semesters' => $total,
                    'approved_count'  => $approved,
                    'student_id'      => $std->id,
                    'latest_approved_at' => $latestApprovedAt,
                ];
            }

            // Latest certificate-ready students first — the student whose most
            // recent marksheet approval is newest appears at the top. Ties
            // (imported batches sharing one approval timestamp) keep the
            // newest-admission-first order from the query above.
            $result = collect($result)->sort(function ($a, $b) {
                $byApproval = $b['latest_approved_at'] <=> $a['latest_approved_at'];
                if ($byApproval !== 0) {
                    return $byApproval;
                }
                return $b['student_id'] <=> $a['student_id'];
            })->values()->all();

            return response()->json(['status' => 200, 'students' => $result]);
        } catch (\Exception $e) {
            return response()->json(['status' => 500, 'message' => 'Error: ' . $e->getMessage()], 500);
        }
    }

    /**
     * View / generate certificate for an institute student (all semesters approved)
     */
    public function InstituteStudentCertificate($enrollmentNo)
    {
        try {
            $student = \App\Models\InstituteStudentPersonalDetails::where('applicant_enrollment_no', $enrollmentNo)->firstOrFail();

            // Verify all semesters are approved
            $semStatuses = $student->semesterStatuses;
            $total = $semStatuses->count();
            $approved = $semStatuses->where('marksheet_status', 'approved')->count();

            if ($total === 0 || $approved !== $total) {
                abort(403, 'Not all semesters are approved. Cannot generate certificate.');
            }

            // Issue or get existing StudentDocument for this student
            $docService = app(\App\Services\StudentDocumentService::class);
            $document = $docService->issue(
                $enrollmentNo,
                'institute',
                'certificate',
                null,
                'CERT',  // truthy prefix triggers serial_no generation
                [
                    'student_name' => $student->applicant_first_name . ' ' . $student->applicant_last_name,
                    'course' => $student->applicant_course,
                    'institute' => $student->institute_name,
                ]
            );

            // Fix: if existing document has no serial_no (from earlier bug), delete and re-issue
            if (!$document->serial_no) {
                $document->delete();
                $document = $docService->issue(
                    $enrollmentNo,
                    'institute',
                    'certificate',
                    null,
                    'CERT',
                    [
                        'student_name' => $student->applicant_first_name . ' ' . $student->applicant_last_name,
                        'course' => $student->applicant_course,
                        'institute' => $student->institute_name,
                    ]
                );
            }

            // Derive certificate number from the document's serial_no (same pattern as institute affiliation cert)
            $certificateNo = 'CERT/' . date('Y') . '/' . $document->serial_no;

            // Get marksheet data for exam details (use first semester's exam info)
            $firstSem = $semStatuses->first();
            $dates = $firstSem;

            $sign = \App\Models\AddSign::first();

            // Freeze the current sign onto the certificate (only reachable once ALL
            // semesters are approved) and render the frozen image on the certificate.
            $docService->freezeSigns($document);
            foreach ($docService->signPaths($document) as $field => $path) {
                $sign->{$field} = $path;
            }

            // The QR on the certificate carries the public verification link of
            // this issued document (exactly like the marksheet), so scanning it
            // opens the record on the site instead of showing raw text.
            $documentQr = null;
            try {
                $documentQr = $docService->qrImagePng($document);
            } catch (\Throwable $e) {
                $documentQr = null;
            }

            return view('admindashboard.institute-student-certificate', compact('student', 'document', 'sign', 'dates', 'certificateNo', 'documentQr'));
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            abort(404, 'Student not found.');
        } catch (\Exception $e) {
            return response()->json(['status' => 500, 'message' => 'Error: ' . $e->getMessage()], 500);
        }
    }

    public function InstituteAffiliationCertificate($id)
    {
        try {
            $institute = \App\Models\AddInstitute::findOrFail($id);

            // Use legacy affiliation data for old (imported) institutes — same logic
            // as the View Institutes table so the certificate shows consistent data.
            $legacyInfo = $institute->getLegacyAffiliationInfo();
            $displayStart = $legacyInfo && $legacyInfo['affiliation_date'] ? $legacyInfo['affiliation_date'] : $institute->institute_date;
            $displayExpiry = $legacyInfo && $legacyInfo['expiry_date'] ? $legacyInfo['expiry_date'] : $institute->institute_end_date;
            $displayCode  = $legacyInfo && $legacyInfo['latest_center_code'] ? $legacyInfo['latest_center_code'] : $institute->institute_code;

            // Issue or get existing institute document (generates barcode, QR, serial, cert no)
            $documentService = app(\App\Services\InstituteDocumentService::class);
            $document = $documentService->issue(
                $displayCode ?? $institute->institute_code,
                'affiliation_certificate',
                null,
                null,
                [
                    'institute_name' => $institute->institute_name,
                    'institute_id' => $institute->id,
                ]
            );

            $sign = \App\Models\AddSign::first();

            // Ticked affiliation values grouped by field (shown on the certificate)
            $affiliationGroups = $institute->affiliations->groupBy('field_type')->map->pluck('value');

            // Override institute dates/code with legacy values for the view
            if ($displayStart) $institute->institute_date = $displayStart;
            if ($displayExpiry) $institute->institute_end_date = $displayExpiry;
            if ($displayCode) $institute->institute_code = $displayCode;

            $data = [
                'institute' => $institute,
                'document' => $document,
                'sign' => $sign,
                'affiliationGroups' => $affiliationGroups,
            ];

            return view('admindashboard.institute-affiliation-certificate', $data);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Failed to generate affiliation certificate: ' . $e->getMessage(),
            ], 500);
        }
    }

    // ─── RENEWAL CERTIFICATES ──────────────────────────────────────

    public function GetRenewalCertificates(Request $request)
    {
        $year = $request->get('year');

        // ── 1) Modern renewal requests (institute_renewal_requests) ──
        $query = \App\Models\InstituteRenewalRequest::with('institute')
            ->where('status', 'approved')
            ->orderBy('actioned_at', 'desc');

        if ($year) {
            $query->whereYear('actioned_at', $year);
        }

        $requests = $query->get()->map(function ($req) {
            // For legacy institutes, use affiliation_no / renew_affiliation_no as centre code
            $displayCode = $req->institute->institute_code ?? '—';
            if ($req->institute && $req->institute->relationLoaded('legacyData')) {
                // already loaded
            } else if ($req->institute) {
                $req->institute->load('legacyData');
            }
            if ($req->institute && $req->institute->legacyData) {
                $rn = $req->institute->legacyData->firstWhere('field_type', 'renew_affiliation_no');
                $an = $req->institute->legacyData->firstWhere('field_type', 'affiliation_no');
                if ($rn && $rn->value) $displayCode = $rn->value;
                elseif ($an && $an->value) $displayCode = $an->value;
            }

            return [
                'id' => $req->id,
                'institute_id' => $req->institute_id,
                'institute_name' => $req->institute->institute_name ?? 'N/A',
                'institute_code' => $displayCode,
                'duration_years' => $req->duration_years,
                'amount' => (float) $req->amount,
                'renewal_year' => $req->actioned_at ? $req->actioned_at->format('Y') : '—',
                'actioned_at' => $req->actioned_at ? $req->actioned_at->format('d-m-Y') : '—',
                'new_expiry_date' => $req->new_expiry_date ? \Carbon\Carbon::parse($req->new_expiry_date)->format('d-m-Y') : '—',
                'source' => 'modern',
            ];
        });

        // ── 2) Legacy renewal data (institute_legacy_data with renewal_date) ──
        // These are institutes imported from clg_centerlist that have
        // renewal_date / next_renewal_date stored as legacy key-value rows.
        $legacyRenewalInstitutes = \App\Models\InstituteLegacyData::where('field_type', 'renewal_date')
            ->whereNotNull('value')
            ->where('value', '!=', '')
            ->get();

        foreach ($legacyRenewalInstitutes as $legacyItem) {
            $institute = \App\Models\AddInstitute::with('legacyData')->find($legacyItem->institute_id);
            if (!$institute) continue;

            $renewalDate = $legacyItem->value;
            $renewalYear = \Carbon\Carbon::parse($renewalDate)->format('Y');

            // Get all relevant legacy fields
            $affDateItem = $institute->legacyData->firstWhere('field_type', 'affiliation_date');
            $affRenewalItem = $institute->legacyData->firstWhere('field_type', 'affiliation_renewal_date');
            $affRenewalNo = $institute->legacyData->firstWhere('field_type', 'renew_affiliation_no');
            $affNo = $institute->legacyData->firstWhere('field_type', 'affiliation_no');

            $renewalCarbon = \Carbon\Carbon::parse($renewalDate);
            $affDateCarbon = $affDateItem && $affDateItem->value ? \Carbon\Carbon::parse($affDateItem->value) : null;

            // Use affiliation_no / renew_affiliation_no as the display centre code
            $displayCode = $affRenewalNo && $affRenewalNo->value
                ? $affRenewalNo->value
                : ($affNo && $affNo->value ? $affNo->value : ($institute->institute_code ?? '—'));

            $now = \Carbon\Carbon::now();

            // ── Entry 1: Past renewal (affiliation_renewal_date exists) ──
            if ($affRenewalItem && $affRenewalItem->value) {
                $approvedCarbon = \Carbon\Carbon::parse($affRenewalItem->value);
                $approvedYear = $approvedCarbon->format('Y');
                $prevDuration = (int) ($affDateCarbon ? $affDateCarbon->diffInYears($approvedCarbon) : 1);
                if ($prevDuration < 1) $prevDuration = 1;

                if (!$year || (string) $approvedYear === (string) $year) {
                    $hasModern = \App\Models\InstituteRenewalRequest::where('institute_id', $institute->id)
                        ->where('status', 'approved')
                        ->whereYear('actioned_at', $approvedYear)->exists();
                    if (!$hasModern) {
                        $requests->push([
                            'id' => 'legacy_' . $institute->id . '_prev',
                            'institute_id' => $institute->id,
                            'institute_name' => $institute->institute_name ?? 'N/A',
                            'institute_code' => $displayCode,
                            'duration_years' => $prevDuration,
                            'amount' => 0,
                            'renewal_year' => $approvedYear,
                            'actioned_at' => $approvedCarbon->format('d-m-Y'),
                            'new_expiry_date' => $renewalCarbon->format('d-m-Y'),
                            'source' => 'legacy',
                        ]);
                    }
                }
            }

            // ── Entry 2: renewal_date only if it's in the past (not future) ──
            if ($renewalCarbon->lte($now)) {
                if (!$year || (string) $renewalYear === (string) $year) {
                    $hasModernCur = \App\Models\InstituteRenewalRequest::where('institute_id', $institute->id)
                        ->where('status', 'approved')
                        ->whereYear('actioned_at', $renewalYear)->exists();
                    if (!$hasModernCur) {
                        $durationYears = 1;
                        if ($affDateCarbon && $affRenewalItem && $affRenewalItem->value) {
                            $calcDuration = (int) $affDateCarbon->diffInYears(\Carbon\Carbon::parse($affRenewalItem->value));
                            if ($calcDuration >= 1) $durationYears = $calcDuration;
                        }
                        $expiryDate = $renewalCarbon->copy()->addYears($durationYears);
                        $requests->push([
                            'id' => 'legacy_' . $institute->id,
                            'institute_id' => $institute->id,
                            'institute_name' => $institute->institute_name ?? 'N/A',
                            'institute_code' => $displayCode,
                            'duration_years' => $durationYears,
                            'amount' => 0,
                            'renewal_year' => $renewalYear,
                            'actioned_at' => $renewalCarbon->format('d-m-Y'),
                            'new_expiry_date' => $expiryDate->format('d-m-Y'),
                            'source' => 'legacy',
                        ]);
                    }
                }
            }
        } // end foreach legacyRenewalInstitutes

        // Sort by renewal year desc, then actioned_at desc
        $requests = $requests->sortByDesc('renewal_year')->sortByDesc('actioned_at')->values();

        // Available years for filter — combine modern + legacy renewal years
        $modernYears = \App\Models\InstituteRenewalRequest::where('status', 'approved')
            ->whereNotNull('actioned_at')
            ->selectRaw('YEAR(actioned_at) as year')
            ->distinct()
            ->pluck('year');

        $legacyRenewalYears = \App\Models\InstituteLegacyData::where('field_type', 'renewal_date')
            ->whereNotNull('value')
            ->where('value', '!=', '')
            ->get()
            ->map(fn ($item) => \Carbon\Carbon::parse($item->value)->format('Y'))
            ->filter();
        $legacyAffRenewalYears = \App\Models\InstituteLegacyData::where('field_type', 'affiliation_renewal_date')
            ->whereNotNull('value')
            ->where('value', '!=', '')
            ->get()
            ->map(fn ($item) => \Carbon\Carbon::parse($item->value)->format('Y'))
            ->filter();
        $legacyYears = $legacyRenewalYears->concat($legacyAffRenewalYears)->unique()->values();

        $availableYears = $modernYears->concat($legacyYears)->unique()->sort()->reverse()->values();

        return response()->json([
            'status' => 200,
            'requests' => $requests,
            'available_years' => $availableYears,
        ]);
    }

    public function InstituteRenewalCertificate($id)
    {
        try {
            // Handle legacy renewal IDs (prefix "legacy_")
            if (is_string($id) && str_starts_with($id, 'legacy_')) {
                $isPrev = str_ends_with($id, '_prev');
                $rawId = $isPrev ? substr($id, 7, -5) : substr($id, 7);
                $instituteId = (int) $rawId;
                $institute = \App\Models\AddInstitute::with('legacyData')->findOrFail($instituteId);

                // Extract renewal data from legacy fields
                $renewalDateItem = $institute->legacyData->firstWhere('field_type', 'renewal_date');
                $affDateItem = $institute->legacyData->firstWhere('field_type', 'affiliation_date');
                $affRenewalItem = $institute->legacyData->firstWhere('field_type', 'affiliation_renewal_date');

                $affDateCarbon = $affDateItem && $affDateItem->value ? \Carbon\Carbon::parse($affDateItem->value) : null;

                // Determine renewal date and expiry based on previous vs current entry
                if ($isPrev && $affRenewalItem && $affRenewalItem->value) {
                    // Previous renewal: approved on = affiliation_renewal_date, expiry = renewal_date
                    $renewalCarbon = \Carbon\Carbon::parse($affRenewalItem->value);
                    $newExpiry = $renewalDateItem ? \Carbon\Carbon::parse($renewalDateItem->value) : $renewalCarbon->copy()->addYear();
                    $durationYears = $affDateCarbon ? $affDateCarbon->diffInYears($renewalCarbon) : 1;
                } else {
                    // Current renewal: approved on = renewal_date, expiry = renewal_date + duration
                    $renewalCarbon = \Carbon\Carbon::parse($renewalDateItem ? $renewalDateItem->value : date('Y-m-d'));
                    $durationYears = 1;
                    if ($affDateCarbon && $affRenewalItem && $affRenewalItem->value) {
                        $calcDuration = $affDateCarbon->diffInYears(\Carbon\Carbon::parse($affRenewalItem->value));
                        if ($calcDuration >= 1) $durationYears = $calcDuration;
                    }
                    $newExpiry = $renewalCarbon->copy()->addYears($durationYears);
                }

                $renewalYear = $renewalCarbon->format('Y');

                // Use legacy affiliation data for dates/code
                $legacyInfo = $institute->getLegacyAffiliationInfo();
                $displayStart = $legacyInfo && $legacyInfo['affiliation_date'] ? $legacyInfo['affiliation_date'] : $institute->institute_date;
                $displayCode = $legacyInfo && $legacyInfo['latest_center_code'] ? $legacyInfo['latest_center_code'] : $institute->institute_code;

                // Build a mock renewalRequest-like object for the certificate view
                $renewalRequest = new \stdClass();
                $renewalRequest->id = $id;
                $renewalRequest->institute_id = $institute->id;
                $renewalRequest->duration_years = $durationYears;
                $renewalRequest->current_expiry_date = $renewalCarbon;
                $renewalRequest->new_expiry_date = $newExpiry;

                // Issue or get existing renewal certificate document
                $documentService = app(\App\Services\InstituteDocumentService::class);
                $document = $documentService->issue(
                    $displayCode ?? $institute->institute_code,
                    'renewal_certificate',
                    (string) $renewalYear,
                    null,
                    [
                        'institute_name' => $institute->institute_name,
                        'institute_id' => $institute->id,
                        'renewal_request_id' => null,
                        'renewal_year' => $renewalYear,
                    ]
                );

                $sign = \App\Models\AddSign::first();

                // Override institute dates/code with legacy values
                if ($displayStart) $institute->institute_date = $displayStart;
                if ($displayCode) $institute->institute_code = $displayCode;
                $institute->institute_end_date = $newExpiry;

                $data = [
                    'institute' => $institute,
                    'document' => $document,
                    'sign' => $sign,
                    'renewalRequest' => $renewalRequest,
                    'renewalYear' => $renewalYear,
                    'renewalDate' => $renewalCarbon->format('Y-m-d'),
                ];

                return view('admindashboard.institute-renewal-certificate', $data);
            }

            // ── Modern renewal request path ──
            $renewalRequest = \App\Models\InstituteRenewalRequest::with('institute')->findOrFail($id);

            if ($renewalRequest->status !== 'approved') {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Renewal request is not approved yet.',
                ], 400);
            }

            $institute = $renewalRequest->institute;
            $renewalYear = $renewalRequest->actioned_at ? $renewalRequest->actioned_at->format('Y') : date('Y');
            $renewalDate = $renewalRequest->actioned_at ? $renewalRequest->actioned_at->format('Y-m-d') : date('Y-m-d');

            // Use legacy affiliation data for old (imported) institutes — same logic
            // as the View Institutes table so the certificate shows consistent data.
            $legacyInfo = $institute->getLegacyAffiliationInfo();
            $displayStart = $legacyInfo && $legacyInfo['affiliation_date'] ? $legacyInfo['affiliation_date'] : $institute->institute_date;
            $displayExpiry = $legacyInfo && $legacyInfo['expiry_date'] ? $legacyInfo['expiry_date'] : $institute->institute_end_date;
            $displayCode  = $legacyInfo && $legacyInfo['latest_center_code'] ? $legacyInfo['latest_center_code'] : $institute->institute_code;

            // Issue or get existing renewal certificate document
            $documentService = app(\App\Services\InstituteDocumentService::class);
            $document = $documentService->issue(
                $displayCode ?? $institute->institute_code,
                'renewal_certificate',
                (string) $renewalYear,
                null,
                [
                    'institute_name' => $institute->institute_name,
                    'institute_id' => $institute->id,
                    'renewal_request_id' => $renewalRequest->id,
                    'renewal_year' => $renewalYear,
                ]
            );

            $sign = \App\Models\AddSign::first();

            // Override institute dates/code with legacy values for the view
            if ($displayStart) $institute->institute_date = $displayStart;
            if ($displayExpiry) $institute->institute_end_date = $displayExpiry;
            if ($displayCode) $institute->institute_code = $displayCode;

            $data = [
                'institute' => $institute,
                'document' => $document,
                'sign' => $sign,
                'renewalRequest' => $renewalRequest,
                'renewalYear' => $renewalYear,
                'renewalDate' => $renewalDate,
            ];

            return view('admindashboard.institute-renewal-certificate', $data);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Failed to generate renewal certificate: ' . $e->getMessage(),
            ], 500);
        }
    }

    // ===== ADMIT CARD CASCADE FILTERS =====

    public function FetchAdmitCardSessions(Request $request)
    {
        $course = $request->course;
        $query = \App\Models\Datesheet::select('session')
            ->distinct()
            ->orderBy('session');

        if ($course) {
            $query->where('course', $course);
        }

        $sessions = $query->pluck('session')->filter()->values();

        return response()->json(['status' => 200, 'sessions' => $sessions]);
    }

    public function FetchAdmitCardYearsSems(Request $request)
    {
        $course = $request->course;
        $session = $request->session;

        $query = \App\Models\Datesheet::select('year', 'semester')
            ->distinct()
            ->orderBy('year')
            ->orderBy('semester');

        if ($course)  $query->where('course', $course);
        if ($session) $query->where('session', $session);

        $rows = $query->get();

        $options = $rows->map(function ($r) {
            $parts = array_filter([$r->year, $r->semester ? 'Sem ' . $r->semester : null]);
            return [
                'label'    => implode(' - ', $parts) ?: '',
                'year'     => $r->year,
                'semester' => $r->semester,
            ];
        })->filter(fn($o) => $o['label'] !== '')->values();

        return response()->json(['status' => 200, 'options' => $options]);
    }

    public function FetchAdmitCardBatches(Request $request)
    {
        $session = $request->session;
        $course  = $request->course;
        $year    = $request->year;

        $query = \App\Models\Datesheet::select('batch')
            ->distinct()
            ->orderBy('batch');

        if ($session) $query->where('session', $session);
        if ($course)  $query->where('course', $course);
        if ($year)    $query->where('year', $year);

        $batches = $query->pluck('batch')->filter()->values();

        // If no results from datesheet, fallback to student records
        if ($batches->isEmpty()) {
            $query2 = \App\Models\InstituteStudentPersonalDetails::where('status', 'approved')
                ->select('applicant_course_month')
                ->distinct()
                ->orderBy('applicant_course_month');

            if ($session) $query2->where('applicant_course_session', $session);
            if ($course)  $query2->where('applicant_course', $course);

            $batches = $query2->pluck('applicant_course_month')->filter()->values();
        }

        return response()->json(['status' => 200, 'batches' => \App\Support\MonthHelper::calendarSort($batches->all())]);
    }

// ===== ADMIT CARDS =====

    public function FetchAdmitCards(Request $request)
    {
        $session    = $request->session;
        $batch      = $request->batch;
        $department = $request->department;
        $course     = $request->course;
        $year       = $request->year;
        $semester   = $request->semester;
        $institute  = $request->institute;
        $search     = $request->search;

        // Check datesheet existence by ALL provided filters
        $datesheetQuery = \App\Models\Datesheet::query();
        if ($session)    $datesheetQuery->where('session', $session);
        if ($batch)      $datesheetQuery->where('batch', $batch);
        if ($department) $datesheetQuery->where('department', $department);
        if ($course)     $datesheetQuery->where('course', $course);
        if ($year)       $datesheetQuery->where('year', $year);
        if ($semester)   $datesheetQuery->where('semester', $semester);
        $hasDatesheets = $datesheetQuery->exists();

        if (!$hasDatesheets) {
            $msg = 'No datesheet found for the selected criteria.';
            if ($department) $msg .= " Department: {$department}.";
            if ($course)     $msg .= " Course: {$course}.";
            if ($session)    $msg .= " Session: {$session}.";
            if ($batch)      $msg .= " Batch: {$batch}.";
            return response()->json(['status' => 200, 'data' => [], 'has_datesheets' => false, 'message' => $msg]);
        }

        // Get approved institute students matching filters
        // No-syllabus departments have no admit card flow
        $noSyllabusDepts = \App\Models\CreateDepartment::where('has_syllabus', false)->pluck('academic_department_name')->all();
        $query = \App\Models\InstituteStudentPersonalDetails::with(['institute'])
            ->where('status', 'approved')
            ->whereNotIn('applicant_course_department', $noSyllabusDepts);

        if ($session)    $query->where('applicant_course_session', $session);
        if ($batch)      $query->where('applicant_course_month', $batch);
        if ($department) $query->where('applicant_course_department', $department);
        if ($course)     $query->where('applicant_course', $course);
        if ($institute)  $query->where('institute_name', 'LIKE', "%{$institute}%");
        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('applicant_enrollment_no', 'LIKE', "%{$search}%")
                  ->orWhere('applicant_first_name', 'LIKE', "%{$search}%")
                  ->orWhere('applicant_last_name', 'LIKE', "%{$search}%");
            });
        }

        $students = $query->orderBy('applicant_first_name')->paginate(50);

        // Attach admit card status and roll_no per student
        $students->getCollection()->transform(function ($student) use ($session, $batch, $year, $semester) {
            $admitCard = \App\Models\AdmitCard::where('student_id', $student->id)
                ->where('session', $session)
                ->where('batch', $batch)
                ->when($year, fn($q) => $q->where('year', $year))
                ->when($semester, fn($q) => $q->where('semester', $semester))
                ->first();
            $student->admit_card_status = $admitCard ? $admitCard->status : null;
            $student->admit_card_id = $admitCard ? $admitCard->id : null;
            $student->admit_card_roll_no = $admitCard ? $admitCard->roll_no : null;
            return $student;
        });

        return response()->json(['status' => 200, 'data' => $students, 'has_datesheets' => true]);
    }

    public function ApproveAllAdmitCards(Request $request)
    {
        $request->validate([
            'session'    => 'required|string',
            'batch'      => 'nullable|string',
            'department' => 'nullable|string',
            'course'     => 'nullable|string',
            'year'       => 'required_without:semester|nullable|string',
            'semester'   => 'nullable|string',
        ]);

        $session    = $request->session;
        $batch      = $request->batch;
        $department = $request->department;
        $course     = $request->course;
        $year       = $request->year;
        $semester   = $request->semester;

        // Check datesheet existence
        $datesheetQuery = \App\Models\Datesheet::where('session', $session);
        if ($batch)      $datesheetQuery->where('batch', $batch);
        if ($department) $datesheetQuery->where('department', $department);
        if ($course)     $datesheetQuery->where('course', $course);
        if ($year)       $datesheetQuery->where('year', $year);
        if ($semester)   $datesheetQuery->where('semester', $semester);
        if (!$datesheetQuery->exists()) {
            return response()->json(['status' => 400, 'message' => 'No datesheets found. Create datesheets first.'], 400);
        }

        $examHeldValues = (clone $datesheetQuery)->whereNotNull('exam_held')->distinct()->pluck('exam_held');
        if ($examHeldValues->count() !== 1) {
            return response()->json(['status' => 422, 'message' => 'The selected datesheet criteria must identify exactly one exam held.'], 422);
        }
        $examHeld = $examHeldValues->first();

        // Get approved students
        $students = \App\Models\InstituteStudentPersonalDetails::where('status', 'approved')
            ->where('applicant_course_session', $session);

        if ($batch)      $students->where('applicant_course_month', $batch);
        if ($department) $students->where('applicant_course_department', $department);
        if ($course)     $students->where('applicant_course', $course);

        $students = $students->get();
        $created = 0;
        $skipped = 0;

        foreach ($students as $student) {
            $institute = \App\Models\AddInstitute::where('institute_name', $student->institute_name)->first();
            if (!$institute) { $skipped++; continue; }

            $exists = \App\Models\AdmitCard::where('student_id', $student->id)
                ->where('session', $session)
                ->where('batch', $batch)
                ->where('year', $year)
                ->where('semester', $semester)
                ->where('exam_held', $examHeld)
                ->exists();
            if ($exists) { $skipped++; continue; }

            // Assign or reuse roll_no
            if (!$student->roll_no) {
                $rollNo = $this->generateRollNo($student->applicant_course);
                $student->roll_no = $rollNo;
                $student->save();
            } else {
                $rollNo = $student->roll_no;
            }

            \App\Models\AdmitCard::create([
                'institute_id' => $institute->id,
                'student_id'   => $student->id,
                'session'      => $session,
                'batch'        => $batch,
                'exam_held'    => $examHeld,
                'year'         => $year,
                'semester'     => $semester,
                'status'       => 'approved',
                'generated_at' => now(),
                'roll_no'      => $rollNo,
            ]);
            $created++;
        }

        $message = "{$created} admit card(s) created successfully.";
        if ($skipped > 0) {
            $message .= " {$skipped} student(s) skipped (already have cards or no institute).";
        }

        return response()->json(['status' => 200, 'message' => $message]);
    }

    public function ToggleAdmitCardHold($id)
    {
        $card = \App\Models\AdmitCard::findOrFail($id);

        if ($card->status === 'hold') {
            $card->status = 'approved';
            $card->hold_by = null;
        } else {
            $card->status = 'hold';
            $card->hold_by = Auth::guard('admin')->id();
        }
        $card->save();

        return response()->json([
            'status' => 200,
            'message' => 'Admit card status updated.',
            'new_status' => $card->status,
        ]);
    }

    private function generateRollNo(string $courseName): string
    {
        $shortName = \App\Models\CreateCourse::where('academic_course_name', $courseName)
            ->value('academic_course_short_name');

        if (!$shortName) {
            $shortName = strtoupper(substr(preg_replace('/[^A-Za-z]/', '', $courseName), 0, 4));
        }

        $maxSeq = max(
            \App\Models\StudentPersonalDetails::where('roll_no', 'LIKE', "{$shortName}%")->count(),
            \App\Models\InstituteStudentPersonalDetails::where('roll_no', 'LIKE', "{$shortName}%")->count(),
            \App\Models\OnlineApplication::where('roll_no', 'LIKE', "{$shortName}%")->count()
        );

        return $shortName . str_pad($maxSeq + 1, 5, '0', STR_PAD_LEFT);
    }

    public function GenerateAdmitCardPdf($studentId)
    {
        try {
            $student = \App\Models\InstituteStudentPersonalDetails::findOrFail($studentId);
            $admitCard = \App\Models\AdmitCard::where('student_id', $studentId)
                ->when(request('card_id'), fn($query, $cardId) => $query->whereKey($cardId))
                ->first();

            if (!$admitCard || $admitCard->status === 'hold') {
                return response()->json(['status' => 'error', 'message' => 'Admit card is on hold or not found.'], 403);
            }

            // Subjects with derived short codes
            $subjects = \App\Models\Datesheet::where('session', $admitCard->session)
                ->where('course', $student->applicant_course ?? '')
                ->where('department', $student->applicant_course_department ?? '')
                ->when($admitCard->batch, fn($query, $batch) => $query->where('batch', $batch))
                ->when($admitCard->exam_held, fn($query, $examHeld) => $query->where('exam_held', $examHeld))
                ->when($admitCard->year, fn($query, $year) => $query->where('year', $year))
                ->when($admitCard->semester, fn($query, $semester) => $query->where('semester', $semester))
                ->orderBy('exam_date')
                ->get()
                ->map(function ($sub) {
                    // Use subject_code from datesheet, or derive a short code from the name
                    if (!empty($sub->subject_code)) {
                        $sub->code = $sub->subject_code;
                    } else {
                        $name = strtoupper(preg_replace('/[^A-Z0-9]/', '', $sub->subject_name));
                        $sub->code = substr($name, 0, 4) ?: 'SUB';
                    }
                    return $sub;
                });

            // Admin logo — downscaled base64 (source is multi-megapixel; full size makes Dompdf extremely slow)
            $logoBase64 = \App\Support\PdfImage::dataUri(public_path('assets/images/logo.png'), 400);

            // Student photo — downscaled base64
            $studentPhotoBase64 = null;
            if ($student->applicant_profile) {
                $studentPhotoBase64 = \App\Support\PdfImage::dataUri(storage_path('app/public/' . $student->applicant_profile), 400);
            }

            $studentName = trim(($student->applicant_first_name ?? '') . ' ' . ($student->applicant_last_name ?? '')) ?: '—';
            $examTitle = ($admitCard->exam_held ?: 'End-Term Examination') . ' ' . ($admitCard->session ?? '');

            // Stamp from admin panel (AddSign)
            $stampBase64 = null;
            $controllerSignature = null;
            $sign = \App\Models\AddSign::first();
            if ($sign && $sign->stamp_pic) {
                $stampBase64 = \App\Support\PdfImage::dataUri(storage_path('app/public/' . $sign->stamp_pic), 400);
            }
            if ($sign && $sign->examination_controller) {
                $controllerSignature = \App\Support\PdfImage::dataUri(storage_path('app/public/' . $sign->examination_controller), 400);
            }

            // Exam Centre data from student's institute
            $instituteData = \App\Models\AddInstitute::where('institute_name', $student->institute_name)->first();
            $appName = config('app.name', ('' . org_name('Globe Allied Healthcare Skill Council') . ' (' . org_short('GAHSC') . ')'));

            $appName = config('app.name', ('' . org_name('Globe Allied Healthcare Skill Council') . ' (' . org_short('GAHSC') . ')'));

            $documentService = app(StudentDocumentService::class);
            $document = $documentService->issue(
                $student->applicant_enrollment_no, 'institute', 'admit_card', (string) $admitCard->id, null,
                ['admit_card_id' => $admitCard->id, 'session' => $admitCard->session]
            );
            $qrCodeImgBase64 = $documentService->qrImage($document);
            $barcodeBase64 = $documentService->barcodeImage($document);
            $barcodeMime = 'image/png';

            $instructions = [
                'Carry a printed copy of this <strong>Admit Card</strong> to the examination hall.',
                'Use only <strong>blue ball pens</strong> for writing answers.',
                '<strong>Mobile phones</strong> and electronic gadgets are strictly prohibited.',
                'Any <strong>misconduct</strong> will result in disqualification.',
                'Report to the examination hall <strong>15 minutes</strong> before the scheduled time.',
                'Students must bring their own <strong>stationery</strong> and <strong>calculator</strong> (if allowed).',
            ];

                        $data = [
                'student'            => $student,
                'student_name'       => $studentName,
                'student_photo'      => $studentPhotoBase64,
                'admit_card'         => $admitCard,
                'subjects'           => $subjects,
                'exam_title'         => $examTitle,
                'university_logo'    => $logoBase64,
                'university_address' => (($adminInfo = \App\Models\AdminInfo::first()) && $adminInfo->is_active && $adminInfo->address) ? $adminInfo->address : 'Registered Office: 248, Global Education House, 2nd Floor, Sector-12, Dwarka, New Delhi - 110075, India',
                'watermark_text'     => 'GLOBAL HEALTH',
                'controller_signature' => $controllerSignature,
                'stamp_img'          => $stampBase64,
                'roll_number'        => $admitCard->roll_no ?? $student->applicant_enrollment_no,
                'semester_year'      => $subjects->first() ? ($subjects->first()->semester ?? ($subjects->first()->year ?? '')) : '',
                'instructions'       => $instructions,
                'app_name'           => $appName,
                'barcode_text'       => $document->barcode_value,
                'centre_name'        => $instituteData->institute_name ?? $student->institute_name,
                'centre_address'     => $instituteData->institute_address ?? '',
                'centre_code'        => $instituteData->institute_code ?? '',
                'qr_code'            => $qrCodeImgBase64,
                'qr_mime'            => 'image/svg+xml',
                'barcode'            => $barcodeBase64,
                'barcode_mime'       => 'image/png',
            ];

            $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('pdf.admit-card', $data);
            $pdf->setPaper('A4', 'portrait');

            return $pdf->stream('admit-card-' . $student->applicant_enrollment_no . '.pdf');
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Failed to generate admit card: ' . $e->getMessage(),
            ], 500);
        }
    }
    public function GenerateIdCard($enrollmentNo)
    {
        $student = \App\Models\InstituteStudentPersonalDetails::where('applicant_enrollment_no', $enrollmentNo)->first();
        if (!$student) {
            abort(404, 'Student not found');
        }

        // Get institute
        $instituteName = $student->institute_name ?? 'Institute';
        $institute = \App\Models\AddInstitute::where('institute_name', $instituteName)->first();

        // Get signature data
        $sign = \App\Models\AddSign::first();

        $data = [
            'student' => $student,
            'institute_name' => $instituteName,
            'institute_logo' => $institute->institute_logo ?? null,
            'institute_address' => $institute->institute_address ?? ($institute->institute_city ?? '') . ', ' . ($institute->institute_state ?? ''),
            'institute_code' => $institute->institute_code ?? '',
            'theme' => [
                'primary' => '#7A0C12',
                'secondary' => '#F4B400',
                'primary_light' => '#A3151E',
            ],
            'director_signature' => $sign->director_academics ?? null,
            'official_stamp' => $sign->stamp_pic ?? null,
            'batch' => '',
            'year' => $student->applicant_course_year ?? '—',
            'session' => $student->applicant_course_session ?? '—',
            'validity_from' => $student->applicant_course_session ?? 'Issue Date',
            // Month/year only: Issued On = admission month, Valid Up To =
            // admission month + this course's duration (see IdCardService).
            'issued_on' => \App\Services\IdCardService::cardDates($student)['issued_on'],
            'validity_to' => \App\Services\IdCardService::cardDates($student)['valid_to'] ?? 'Ongoing',
            'blood_group' => $student->applicant_blood_grp ?? '—',
            'course_code' => $student->applicant_course ?? '—',
        ];

        $documentService = app(StudentDocumentService::class);
        $idCardDocument = $documentService->issueIdCard($student->applicant_enrollment_no, 'institute');
        // Freeze the current sign/stamp onto the card (already snapshotted at
        // admission approval for new approvals; this covers older students here).
        $documentService->freezeSigns($idCardDocument);
        $cardSigns = $documentService->signPaths($idCardDocument);
        $data['director_signature'] = $cardSigns['director_academics'] ?? ($sign->director_academics ?? null);
        $data['official_stamp'] = $cardSigns['stamp_pic'] ?? ($sign->stamp_pic ?? null);
        // PNG (raster) QR so it survives html2canvas export to image (SVG-in-<img> does not).
        $data['id_card_qr'] = $documentService->qrImagePng($idCardDocument);

        return view('idcard.student-id-card', $data);
    }

    /**
     * Generate Institute ID Card (Affiliation Centre ID Card) for admin panel.
     */
    public function GenerateInstituteIdCard($id)
    {
        $institute = AddInstitute::findOrFail($id);

        // Get signature & stamp from AddSign
        $sign = AddSign::first();

        // Use legacy affiliation data for old (imported) institutes — same logic
        // as the View Institutes table so the ID card shows consistent data.
        $legacyInfo = $institute->getLegacyAffiliationInfo();
        $displayStart = $legacyInfo && $legacyInfo['affiliation_date'] ? $legacyInfo['affiliation_date'] : $institute->institute_date;
        $displayExpiry = $legacyInfo && $legacyInfo['expiry_date'] ? $legacyInfo['expiry_date'] : $institute->institute_end_date;
        $displayCode  = $legacyInfo && $legacyInfo['latest_center_code'] ? $legacyInfo['latest_center_code'] : $institute->institute_code;

        // Generate QR code via InstituteDocumentService
        $documentService = app(\App\Services\InstituteDocumentService::class);
        $document = $documentService->issue($displayCode ?? $institute->institute_code, 'id_card', 'institute');
        // PNG (raster) QR so it survives html2canvas export to image (SVG-in-<img> does not).
        $qrCodeBase64 = $documentService->qrImagePng($document);

        $data = [
            'institute' => $institute,
            'centre_name' => strtoupper($institute->institute_name ?? '—'),
            'centre_code' => $displayCode ?? ($institute->institute_code ?? '—'),
            'centre_address' => $institute->institute_address ?? '—',
            'affiliation_date' => $displayStart ? \Carbon\Carbon::parse($displayStart)->format('d/m/Y') : '—',
            'valid_upto' => $displayExpiry ? \Carbon\Carbon::parse($displayExpiry)->format('d/m/Y') : '—',
            'status' => ucfirst($institute->institute_status ?? 'Active'),
            'head_name' => $institute->head_name ?? '—',
            'head_position' => $institute->head_position ?? '—',
            'head_pic' => $institute->head_pic ?? null,
            'institute_logo' => $institute->institute_logo ?? null,
            'director_signature' => $sign->director_academics ?? null,
            'official_stamp' => $sign->stamp_pic ?? null,
            'qr_code_base64' => $qrCodeBase64,
        ];

        return view('idcard.institute-id-card', $data);
    }

    /**
     * Student 22-26 ID card — uses the 22-26 id card design (id-card-bg.png).
     * Stamp comes from public/assets/images/stamp.png, director signature from
     * the Add Sign modal, and the rest of the data from the student + institute.
     */
    public function Generate226StudentIdCard($enrollmentNo)
    {
        $student = OldStudentfromInstituteNew226::where('enrollment_no', $enrollmentNo)->first();
        if (!$student) {
            $student = OldStudentfromNew226::where('enrollment_no', $enrollmentNo)->first();
        }
        if (!$student) {
            abort(404, 'Student not found');
        }

        $institute = $student->old_centre
            ? AddInstitute::where('institute_name', $student->old_centre)->first()
            : null;
        // Pick the Add Sign record that actually carries the director signature
        // (plain first() can return an empty row).
        $sign = AddSign::whereNotNull('director_academics')
            ->where('director_academics', '!=', '')
            ->latest('id')
            ->first() ?? AddSign::first();

        // ── Issue date: student's batch start month + admission year ──
        // e.g. old_months='February', old_session=2024 → issue date = February 2024
        $issueDate = null;
        $batchMonth = $student->old_months ?? null;
        $admissionYear = $student->year ?? $student->old_session ?? null;
        if ($batchMonth && $admissionYear) {
            try {
                $issueDate = \Carbon\Carbon::parse(trim($batchMonth . ' ' . $admissionYear));
            } catch (\Throwable $e) {
                $issueDate = null;
            }
        }
        // Fallback: earliest date_of_issue from approved semesters
        if (!$issueDate) {
            $issueDate = \App\Models\OldMarksheetSemester226::where('enrollment_no', $student->enrollment_no)
                ->where('marksheet_status', 'approved')
                ->whereNotNull('date_of_issue')
                ->orderBy('date_of_issue')
                ->value('date_of_issue');
        }
        // Fallback: earliest main_dateofissue from submit rows
        if (!$issueDate) {
            $issueDate = \App\Models\OldMarksheetSubmit226::where('enrollment_no', $student->enrollment_no)
                ->whereNotNull('date_of_issue')
                ->orderBy('date_of_issue')
                ->value('date_of_issue');
        }
        // Fallback: student created_at
        if (!$issueDate) {
            $issueDate = $student->created_at;
        }

        // ── Course duration from syllabus (e.g. "3 Months", "2 Years") ──
        $courseDuration = '';
        if ($student->old_course) {
            $courseDuration = \App\Models\ClgSubject::forCourse($student->old_course, $student->old_duration ?? null)
                ->where('deleted', 0)
                ->whereNotNull('duration')
                ->where('duration', '!=', '')
                ->value('duration') ?: '';
        }

        // ── Valid upto = issue date + course duration ──
        $validUpto = '';
        if ($issueDate && $courseDuration) {
            try {
                $dt = \Carbon\Carbon::parse($issueDate);
                if (preg_match('/(\d+)\s*year/i', $courseDuration, $m)) {
                    $validUpto = $dt->copy()->addYears((int) $m[1])->format('F Y');
                } elseif (preg_match('/(\d+)\s*month/i', $courseDuration, $m)) {
                    $validUpto = $dt->copy()->addMonths((int) $m[1])->format('F Y');
                } else {
                    $validUpto = $dt->copy()->addYear()->format('F Y');
                }
            } catch (\Throwable $e) {
                $validUpto = '';
            }
        }

        // Freeze the current director sign onto the card (approval-time snapshot
        // preferred; fallback = current Add Sign for pre-feature students).
        $docService = app(\App\Services\StudentDocumentService::class);
        $idCardDocument = $docService->issueIdCard($student->enrollment_no, '226');
        $docService->freezeSigns($idCardDocument);
        $directorSignature = $docService->signPaths($idCardDocument)['director_academics']
            ?? ($sign->director_academics ?? null);

        return view('idcard.student-226-id-card', [
            'student'             => $student,
            'institute'           => $institute,
            'institute_name'      => $institute->institute_name ?? ($student->old_centre ?: 'Institute'),
            'institute_address'   => $institute->institute_address ?? '',
            'institute_code'      => $institute->institute_code ?? '',
            'director_signature'  => $directorSignature,
            'adminInfo'           => \App\Models\AdminInfo::first(),
            'issueDate'           => $issueDate,
            'validUpto'           => $validUpto,
        ]);
    }

    // ═══════════════════════════════════════════════════════════════════
    // ACADEMICS OLD - CRUD Methods using old tables
    // ═══════════════════════════════════════════════════════════════════

    // ── Academics Old: Session ──
    public function AddOldAcademicSession(Request $request)
    {
        $request->validate([
            'session_name' => 'required|unique:session_old,session_name',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after:start_date',
        ]);

        ClgSessionOld::create([
            'session_name' => $request->session_name,
            'start_date' => $request->start_date,
            'end_date' => $request->end_date,
            'status' => 'active',
            'is_current' => false,
        ]);

        return response()->json(['status' => 'success', 'message' => 'Session added successfully!']);
    }

    public function FetchOldAcademicSessions()
    {
        $sessions = ClgSessionOld::orderBy('id', 'desc')->paginate(50);
        return response()->json($sessions);
    }

    public function ToggleOldAcademicSessionStatus($id)
    {
        $session = ClgSessionOld::findOrFail($id);
        $session->status = $session->status === 'active' ? 'inactive' : 'active';
        $session->save();
        return response()->json(['status' => 'success', 'message' => 'Status updated!']);
    }

    public function UpdateOldAcademicSession($id, Request $request)
    {
        // is_current is no longer settable from the UI — old student money cut is
        // based on the institute's allotted old fee tier, not on the session.
        $session = ClgSessionOld::findOrFail($id);
        $session->update($request->only(['session_name', 'start_date', 'end_date', 'status']));
        return response()->json(['status' => 'success', 'message' => 'Session updated!']);
    }

    public function DeleteOldAcademicSession($id)
    {
        ClgSessionOld::findOrFail($id)->delete();
        return response()->json(['status' => 'success', 'message' => 'Session deleted!']);
    }

    // ── Academics Old: Occupied ──
    public function FetchOldOccupied(Request $request)
    {
        $query = ClgOccupiedOld::orderBy('id', 'desc');
        
        if ($request->filled('department')) {
            $query->where('department', $request->department);
        }
        if ($request->filled('session')) {
            $query->where('session', $request->session);
        }
        
        $occupied = $query->get()->map(function($item) {
            // Shared resolver: occupancy comes from real (approved) admissions,
            // any manual filled_seats baseline still counts, and total_seats = 0
            // means the batch is explicitly unlimited.
            $state = SeatAvailabilityService::resolveForRow(SeatAvailabilityService::OLD_STUDENT, $item);
            $item->occupied = $state['occupied'];
            $item->available = $state['available'];
            $item->unlimited = $state['unlimited'];
            $item->is_full = $state['full'];
            $item->department = $item->department ? ucfirst($item->department) : '-';
            $item->course = $item->course ? ucfirst($item->course) : '-';
            $item->session = $item->session ? ucfirst($item->session) : '-';
            $item->month = $item->month ? ucfirst($item->month) : '-';
            return $item;
        });
        
        return response()->json(['status' => 200, 'data' => $occupied]);
    }

    public function AddOldOccupied(Request $request)
    {
        $request->validate([
            'department' => 'required',
            'course' => 'required',
            'session' => 'required',
            'year' => 'nullable',
            'month' => 'required',
            // 0 = explicitly unlimited (batch admittable, never reported full).
            'total_seats' => 'required|integer|min:0',
        ]);

        ClgOccupiedOld::create([
            'department' => $request->department,
            'course' => $request->course,
            'session' => $request->session,
            'year' => $request->year,
            'month' => $request->month,
            'total_seats' => $request->total_seats,
            'filled_seats' => 0,
            'status' => 'active',
        ]);

        return response()->json(['status' => 'success', 'message' => 'Seat configuration saved successfully!']);
    }

    public function UpdateOldOccupied($id, Request $request)
    {
        $occupied = ClgOccupiedOld::findOrFail($id);
        $occupied->update($request->only(['department', 'course', 'session', 'year', 'month', 'total_seats', 'filled_seats', 'status']));
        return response()->json(['status' => 'success', 'message' => 'Updated successfully!']);
    }

    public function DeleteOldOccupied($id)
    {
        ClgOccupiedOld::findOrFail($id)->delete();
        return response()->json(['status' => 'success', 'message' => 'Deleted successfully!']);
    }

    public function CheckOldSeatAvailability(Request $request)
    {
        $course = $request->query('course');
        $session = $request->query('session');
        $month = $request->query('month');
        
        // Shared resolver (same rules as the new-student / 22-26 panels): finds the
        // seat row case/whitespace-insensitively, derives occupancy from real approved
        // admissions, and reports a batch with no configured limit as
        // `configured = false` so the admission form is blocked until it is set.
        $state = SeatAvailabilityService::resolve(SeatAvailabilityService::OLD_STUDENT, $course, $session, $month);

        return response()->json([
            'configured' => $state['configured'],
            'unlimited'  => $state['unlimited'],
            'total'      => $state['total'],
            'occupied'   => $state['occupied'],
            'available'  => $state['available'],
            'is_full'    => $state['full'],
            'full'       => $state['full'],
            'message'    => $state['message'],
        ]);
    }

    public function GetOldBatchMonths(Request $request)
    {
        $course     = $request->query('course');
        $session    = $request->query('session');
        $department = $request->query('department');
        $year       = $request->query('year');
        $semester   = $request->query('semester');

        // The Exam Held form passes `year` as the syllabus year (e.g. "1st Year")
        // and the calendar year separately as `calendar_year`; the occupied form
        // passes its calendar year as `year`. Prefer the explicit calendar year
        // so batch months are windowed to it in both flows.
        $calendarYear = $request->query('calendar_year');
        if (! $calendarYear || ! preg_match('/^\d{4}$/', (string) $calendarYear)) {
            $calendarYear = preg_match('/^\d{4}$/', (string) $year) ? $year : null;
        }

        $months = collect();
        $configuredMonths = collect();
        $examHeldMonths = collect();
        if ($course && $session) {
            // Determine which months fall inside the selected calendar year for
            // this session (occupied and exam held dependency alike).
            $allowedMonths = $this->monthsForYearInSessionOld($session, $calendarYear);

            $query = ClgBatchScheduleOld::where('session', $session)
                ->where('status', 'active');

            // Batch schedules are department-scoped — the occupied (Seat
            // Configuration) month filter must only show months from a batch
            // schedule created for THIS department, otherwise a batch with the
            // same course/session under another department leaks its months in.
            if ($department) {
                $query->where('department', $department);
            }

            // Try matching by course name first
            $query->where(function($q) use ($course) {
                $q->where('course', $course);
                // Also try matching by numeric ID if the course value looks like a name
                $courseRec = ClgSkillDevelopment::where('course', $course)->first();
                if ($courseRec) {
                    $q->orWhere('course', (string)$courseRec->id);
                }
            });

            // If a calendar year is selected, restrict to months that fall
            // inside that year of the session; otherwise return all configured
            // batch months.
            if ($calendarYear && $allowedMonths) {
                $query->whereIn('batch_month', $allowedMonths);
            }

            $months = $this->sortMonthsByCalendar($query->pluck('batch_month')->unique()->values()->toArray());

            // Get months already configured in occupied_old for this course+session
            $configuredMonths = \App\Support\MonthHelper::calendarSort(
                ClgOccupiedOld::where('course', $course)
                    ->where('session', $session)
                    ->pluck('month')
                    ->unique()
                    ->values()
                    ->all()
            );

            // Months already recorded in exam_held_old for this course+session
            // (so the exam held filter can hide batches that are already added).
            // Scoped to the selected year/sem when provided — the same batch
            // month can exist once per year/sem. When the request carries an
            // explicit calendar_year (Exam Held form), a month only counts as
            // recorded for THAT calendar year: June can exist once as 06/2025
            // and again as 06/2026 within a session like 2025-26.
            $examHeldMonths = \App\Support\MonthHelper::calendarSort(
                $this->filterExamHeldMonths(
                    ClgExamHeldOld::where('course', $course)
                        ->where('session', $session)
                        ->whereNotNull('batch')
                        ->where('batch', '!=', '')
                        ->get(['batch', 'year', 'semester', 'exam_held', 'calendar_year']),
                    $year,
                    $semester,
                    $request->query('calendar_year')
                )
            );
        }
        
        return response()->json([
            'success' => true,
            'batches' => $months,
            'configured_months' => $configuredMonths,
            'exam_held_months' => $examHeldMonths,
        ]);
    }

    /**
     * Same as monthsForYearInSession() but uses ClgSessionOld for the old
     * academics module.
     */
    private function monthsForYearInSessionOld(string $session, ?string $year): array
    {
        return \App\Support\MonthHelper::monthsForSessionYear($session, $year, ClgSessionOld::class);
    }

    /**
     * Batch months that already have an exam-held record, for the Exam Held
     * form's batch filter. When the request carries a year/semester (the Exam
     * Held forms always select one), only records for THAT exact year/semester
     * hide a month — the same batch month can legitimately exist once per
     * year/sem (e.g. January for 1st Year and January again for 2nd Year).
     * Rows saved without any year/semester (legacy data) only block the
     * no-year ("Final") selection, so year-scoped entries are never deadlocked.
     *
     * When $calendarYear is provided (Exam Held flow, which sends the selected
     * session year), a month only counts as recorded for THAT calendar year:
     * June can exist once for 2025 and again for 2026 within a 2025-26 session.
     * Records saved since the calendar_year column exists are matched against
     * it; older rows fall back to the year embedded in their exam_held value
     * (mm/yyyy), and legacy rows without either never block a year-scoped view.
     */
    private function filterExamHeldMonths($rows, ?string $year, ?string $semester, ?string $calendarYear = null): array
    {
        if ($year === null && $semester === null) {
            // Legacy callers (seat config / datesheet flows) — old behaviour.
            return $rows->pluck('batch')->unique()->values()->all();
        }

        $year     = trim((string) $year);
        $semester = trim((string) $semester);

        $calendarYear = ($calendarYear !== null && trim((string) $calendarYear) !== '')
            ? trim((string) $calendarYear)
            : null;

        return $rows->filter(function ($r) use ($year, $semester, $calendarYear) {
            if (trim((string) ($r->year ?? '')) !== $year
                || trim((string) ($r->semester ?? '')) !== $semester) {
                return false;
            }
            if ($calendarYear === null) {
                return true;
            }
            // Preferred: the calendar_year saved with the record.
            $savedYear = trim((string) ($r->calendar_year ?? ''));
            if (preg_match('/^\d{4}$/', $savedYear)) {
                return $savedYear === $calendarYear;
            }
            // Fallback for rows saved before the column existed: the year
            // embedded in exam_held ("2025-06" from the month input; accept
            // any mm/yyyy-ish format containing a 4-digit year).
            $recYear = preg_match('/(\d{4})/', (string) ($r->exam_held ?? ''), $m) ? $m[1] : null;
            return $recYear !== null && $recYear === $calendarYear;
        })->pluck('batch')->unique()->values()->all();
    }

    // ── Academics Old: Batch Schedule (matched to academic batch logic) ──
    public function AddOldBatchSchedule(Request $request)
    {
        $request->validate([
            'department' => 'required',
            'course' => 'required',
            'session' => 'required',
            'batch-months-for-form' => 'required|json',
        ]);

        try {
            $department = $request->department;
            $course = $request->course;
            $session = $request->session;
            $batchMonths = json_decode($request->input('batch-months-for-form'), true) ?: [];

            if (empty($batchMonths)) {
                return response()->json(['status' => 'error', 'message' => 'Select at least one batch month'], 400);
            }

            // Delete existing records for this course+session (like academic batch)
            ClgBatchScheduleOld::where('course', $course)
                ->where('session', $session)
                ->delete();

            foreach ($batchMonths as $month) {
                ClgBatchScheduleOld::create([
                    'department' => $department,
                    'course' => $course,
                    'session' => $session,
                    'batch_month' => $month,
                    'status' => 'active',
                ]);
            }

            return response()->json(['status' => 'success', 'message' => 'Batch schedule added successfully!']);
        } catch (\Exception $e) {
            return response()->json(['status' => 'error', 'message' => $e->getMessage()], 500);
        }
    }

    public function FetchOldBatchSchedules()
    {
        try {
            $batches = ClgBatchScheduleOld::orderBy('department')->orderBy('course')->orderBy('session')->get();

            $grouped = $batches->groupBy(function($batch) {
                return $batch->course . '_' . $batch->session;
            })->map(function($group) {
                $first = $group->first();
                
                // Resolve course name — stored value might be numeric ID or name
                $courseName = $first->course;
                if (is_numeric($courseName)) {
                    $course = ClgSkillDevelopment::find($courseName);
                    if ($course) {
                        $courseName = $course->course ?: $course->short_name ?: $courseName;
                    }
                }
                
                $orderedMonths = $this->sortMonthsByCalendar($group->pluck('batch_month')->toArray());

                return [
                    'course' => $courseName,
                    'session' => $first->session,
                    'department' => $first->department,
                    'batch_months' => implode(', ', $orderedMonths),
                    'batch_type' => $this->calculateBatchType($orderedMonths),
                    'status' => $first->status,
                    'records' => $group->map(fn($b) => ['id' => $b->id, 'month' => $b->batch_month])->toArray()
                ];
            });

            return response()->json(['success' => true, 'data' => $grouped]);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'error' => $e->getMessage()], 500);
        }
    }

    public function DeleteOldBatchSchedule(Request $request)
    {
        $request->validate([
            'course'  => 'required',
            'session' => 'required',
        ]);

        $deleted = ClgBatchScheduleOld::where('course', $request->course)
            ->where('session', $request->session)
            ->delete();

        return response()->json(['status' => 'success', 'message' => "Deleted {$deleted} record(s)!"]);
    }

    public function ToggleOldBatchScheduleStatus(Request $request)
    {
        $request->validate([
            'course' => 'required',
            'session' => 'required',
        ]);

        $batch = ClgBatchScheduleOld::where('course', $request->course)
            ->where('session', $request->session)
            ->first();

        if (!$batch) {
            return response()->json(['status' => 'error', 'message' => 'Batch not found'], 404);
        }

        $newStatus = $batch->status === 'active' ? 'inactive' : 'active';

        ClgBatchScheduleOld::where('course', $request->course)
            ->where('session', $request->session)
            ->update(['status' => $newStatus]);

        return response()->json([
            'status' => 'success',
            'new_status' => $newStatus,
            'message' => 'Batch status changed to ' . ($newStatus === 'active' ? 'Active' : 'Inactive')
        ]);
    }

    public function UpdateOldBatchSchedule($id, Request $request)
    {
        $batch = ClgBatchScheduleOld::findOrFail($id);
        $batch->update($request->only(['department', 'course', 'session', 'batch_month', 'status']));
        return response()->json(['status' => 'success', 'message' => 'Batch schedule updated!']);
    }

    // ── Academics Old: Exam Held ──
    public function AddOldExamHeld(Request $request)
    {
        $request->validate([
            'department' => 'required',
            'course' => 'required',
            'session' => 'required',
            'batch' => 'required',
            'exam_held' => 'required',
            'date_of_publication' => 'required|date',
            'date_of_issue' => 'required|date',
        ]);

        ClgExamHeldOld::create($request->only([
            'department', 'course', 'session', 'year', 'semester', 'calendar_year',
            'batch', 'exam_held', 'date_of_publication', 'date_of_issue'
        ]));

        return response()->json(['status' => 'success', 'message' => 'Exam held record added successfully!']);
    }

    public function FetchOldExamHeldYearSems(Request $request)
    {
        $department = $request->input('department');
        $course = $request->input('course');

        $rows = ClgSubjectOld::where('department', $department)
            ->where('courseName', $course)
            ->where('deleted', 0)
            ->where(function ($q) {
                $q->whereNotNull('years')->orWhereNotNull('term');
            })
            ->select('years', 'term')
            ->distinct()
            ->orderByRaw('FIELD(COALESCE(NULLIF(years, ""), term), "First Year", "Second Year", "Third Year", "1st Year", "2nd Year", "3rd Year", "First Semester", "Second Semester", "Third Semester", "Fourth Semester", "Fifth Semester", "Sixth Semester")')
            ->get();

        $options = $rows->map(function ($r) {
            $year = trim((string) $r->years);
            $term = trim((string) $r->term);
            $yearNorm = $this->normalizeOldTerm($year);
            $termNorm = $this->normalizeOldTerm($term);
            if ($year !== '' && $term !== '') {
                $label    = $yearNorm . ' — Sem ' . $termNorm;
                $yearVal  = $yearNorm;
                $semester = $termNorm;
            } elseif ($year !== '') {
                $label    = $yearNorm;
                $yearVal  = $yearNorm;
                $semester = '';
            } elseif ($term !== '') {
                $label    = $termNorm;
                $yearVal  = $termNorm;
                $semester = '';
            } else {
                $label    = 'Final';
                $yearVal  = '';
                $semester = '';
            }
            return [
                'label'    => $label,
                'year'     => $yearVal,
                'semester' => $semester,
            ];
        })->values();

        return response()->json(['status' => 200, 'options' => $options]);
    }

    public function FetchOldExamHeld()
    {
        $exams = ClgExamHeldOld::orderBy('id', 'desc')->paginate(20);
        return response()->json($exams);
    }

    public function DeleteOldExamHeld($id)
    {
        ClgExamHeldOld::findOrFail($id)->delete();
        return response()->json(['status' => 'success', 'message' => 'Deleted successfully!']);
    }

    public function UpdateOldExamHeld($id, Request $request)
    {
        $exam = ClgExamHeldOld::findOrFail($id);
        $exam->update($request->only([
            'department', 'course', 'session', 'year', 'semester',
            'batch', 'exam_held', 'date_of_publication', 'date_of_issue'
        ]));
        return response()->json(['status' => 'success', 'message' => 'Exam held updated!']);
    }

    // ── Academics Old: Add Department (clg_department_old) ──
    public function AddOldClgDepartment(Request $request)
    {
        $request->validate([
            'department' => 'required|unique:clg_department_old,department',
        ]);

        ClgDepartmentOld::create([
            'department' => $request->department,
            'department_content' => $request->department_content,
            'status' => 1,
            'is_visible' => $request->has('is_visible') ? 1 : 0,
            'deleted' => 0,
        ]);

        return response()->json(['status' => 'success', 'message' => 'Department added successfully!']);
    }

    public function UpdateOldClgDepartment(Request $request)
    {
        $dept = ClgDepartmentOld::findOrFail($request->id);
        $dept->update([
            'department' => $request->department,
            'department_content' => $request->department_content,
            'is_visible' => $request->has('is_visible') ? 1 : 0,
        ]);
        return response()->json(['status' => 'success', 'message' => 'Department updated!']);
    }

    public function DeleteOldClgDepartment(Request $request)
    {
        $dept = ClgDepartmentOld::findOrFail($request->id);
        $dept->update(['deleted' => 1]);
        return response()->json(['status' => 'success', 'message' => 'Department deleted!']);
    }

    public function FetchOldClgDepartments()
    {
        $depts = ClgDepartmentOld::where('deleted', 0)->orderBy('id', 'desc')->get();
        return response()->json($depts);
    }

    // ── Academics Old: Add Course (clg_skill_development) ──
    public function AddOldClgCourse(Request $request)
    {
        $request->validate([
            'short_name' => 'required',
            'course' => 'required',
            'student_fees' => 'nullable|numeric',
        ]);

        ClgSkillDevelopment::create([
            'short_name' => $request->short_name,
            'department' => $request->department,
            'course' => $request->course,
            'duration' => $request->duration,
            'eligibility' => $request->eligibility,
            'student_fees' => $request->student_fees,
            'center_new_student_fees' => $request->center_new_student_fees,
            'center_old_student_fees' => $request->center_old_student_fees,
            'consultant_fees' => $request->consultant_fees,
            'deleted' => 0,
        ]);

        return response()->json(['status' => 'success', 'message' => 'Course added successfully!']);
    }

    public function UpdateOldClgCourse(Request $request)
    {
        $course = ClgSkillDevelopment::findOrFail($request->id);
        $course->update([
            'short_name' => $request->short_name,
            'department' => $request->department,
            'course' => $request->course,
            'duration' => $request->duration,
            'eligibility' => $request->eligibility,
            'student_fees' => $request->student_fees,
            'center_new_student_fees' => $request->center_new_student_fees,
            'center_old_student_fees' => $request->center_old_student_fees,
            'consultant_fees' => $request->consultant_fees,
        ]);
        return response()->json(['status' => 'success', 'message' => 'Course updated successfully!']);
    }

    public function DeleteOldClgCourse(Request $request)
    {
        $course = ClgSkillDevelopment::findOrFail($request->id);
        $course->update(['deleted' => 1]);
        return response()->json(['status' => 'success', 'message' => 'Course deleted!']);
    }

    public function FetchOldCoursesByDepartment(Request $request)
    {
        $department = $request->get('department');
        
        if ($department) {
            // Courses whose own department column matches, OR that have syllabus
            // subjects (clg_subject_old) registered under the selected department.
            $courses = ClgSkillDevelopment::where('deleted', 0)
                ->where(function ($q) use ($department) {
                    $q->where('department', $department)
                      ->orWhereHas('subjects', function ($sq) use ($department) {
                          $sq->where('department', $department)->where('deleted', 0);
                      });
                })
                ->orderByRaw($this->durationSortSql('duration'))
                ->orderBy('course')
                ->get();
        } else {
            // No department selected — return empty
            $courses = collect();
        }
        
        return response()->json(['courses' => $courses]);
    }

    /**
     * Admin-side copy of the institute old-student batch months fetch:
     * batch months (batch_schedule_old) for department + course + session.
     */
    public function FetchOldBatchMonthsAdmin(Request $request)
    {
        $request->validate([
            'department' => 'required|string',
            'course'     => 'required|string',
            'session'    => 'required|string',
        ]);

        $year = $request->query('year');

        $months = ClgBatchScheduleOld::activeMonthsFor(
            $request->department,
            $request->course,
            $request->session
        );

        if ($year) {
            $allowed = \App\Support\MonthHelper::monthsForSessionYear(
                $request->session, $year, ClgSessionOld::class
            );
            if ($allowed) {
                $months = array_values(array_filter($months, function ($m) use ($allowed) {
                    return in_array($m, $allowed, true);
                }));
            }
        }

        return response()->json([
            'status' => 200,
            'month'  => $months,
        ]);
    }

    public function FetchOldSessionsForBatch(Request $request)
    {
        $course = $request->query('course');
        $source = $request->query('source', 'batch'); // 'batch' or 'occupied'

        $query = ClgSessionOld::where('status', 'active');

        if ($course) {
            if ($source === 'occupied') {
                // For occupied: just return all active sessions — months are filtered later
                // in GetOldBatchMonths (hides already-configured months from the dropdown)
                $sessions = $query->orderBy('session_name')->get();
                return response()->json($sessions);
            } else {
                // Session names that already have a batch config for this course.
                // The batch table can store the course as either its name or its
                // numeric id, so match both (same as GetOldBatchMonths). Normalize
                // (trim + lowercase) so formatting drift doesn't let an already-added
                // session slip back into the dropdown.
                $courseRec = ClgSkillDevelopment::where('course', $course)->first();
                $configuredSessions = ClgBatchScheduleOld::where(function ($q) use ($course, $courseRec) {
                        $q->where('course', $course);
                        if ($courseRec) {
                            $q->orWhere('course', (string) $courseRec->id);
                        }
                    })
                    ->pluck('session')
                    ->filter(fn($s) => $s !== null && trim($s) !== '')
                    ->map(fn($s) => mb_strtolower(trim($s)))
                    ->unique()
                    ->values()
                    ->all();

                // Return only sessions NOT already configured for this course.
                $sessions = $query->orderBy('session_name')->get()->filter(function ($s) use ($configuredSessions) {
                    return !in_array(mb_strtolower(trim($s->session_name)), $configuredSessions, true);
                })->values();

                return response()->json($sessions);
            }
        }

        $sessions = $query->orderBy('session_name')->get();
        return response()->json($sessions);
    }

    // ─────────────────────────────────────────────────────────────────────
    // Academics 22-26: Department (clg_department_22_26)
    // ─────────────────────────────────────────────────────────────────────

    /**
     * Paginated department list for the 22-26 department view.
     */
    public function Fetch226Departments(Request $request)
    {
        $perPage = $request->get('per_page', 20);
        $query = ClgDepartment226::where('deleted', 0);

        if ($request->filled('search')) {
            $search = $request->get('search');
            $query->where('department', 'LIKE', "%{$search}%");
        }
        if ($request->filled('status')) {
            $isVisible = $request->get('status') == '1' ? 1 : 0;
            $query->where('is_visible', $isVisible);
        }

        $departments = $query->orderBy('id', 'desc')->paginate($perPage);
        return response()->json($departments);
    }

    /**
     * Paginated course list for the 22-26 view course page.
     */
    public function Fetch226Courses(Request $request)
    {
        $perPage = $request->get('per_page', 20);
        $query = ClgSkillDevelopment226::where('deleted', 0);

        if ($request->filled('search')) {
            $search = $request->get('search');
            $query->where(function ($q) use ($search) {
                $q->where('short_name', 'LIKE', "%{$search}%")
                  ->orWhere('course', 'LIKE', "%{$search}%");
            });
        }
        if ($request->filled('department')) {
            $query->where('department', $request->get('department'));
        }

        // Sort by duration (ascending): 1 Month → 3 Months → 6 Months → 1 Year →
        // 2 Years → 3 Years … — same logic as the new-student View Course table.
        // Duration strings like "1 Month", "3 Years" or "1 Year 6 Months" are
        // parsed into a month-count sort key; unrecognised values go to the end.
        $query->orderByRaw(
            "CASE " .
            "WHEN duration LIKE '%year%' AND duration LIKE '%month%' " .
            "  THEN CAST(duration AS UNSIGNED) * 12 + CAST(SUBSTRING_INDEX(SUBSTRING_INDEX(duration, ' ', -2), ' ', 1) AS UNSIGNED) " .
            "WHEN duration LIKE '%year%' " .
            "  THEN CAST(duration AS UNSIGNED) * 12 " .
            "WHEN duration LIKE '%month%' " .
            "  THEN CAST(duration AS UNSIGNED) " .
            "ELSE 999999 END ASC"
        )->orderBy('course');

        $courses = $query->paginate($perPage);
        return response()->json($courses);
    }

    public function Add226ClgDepartment(Request $request)
    {
        $request->validate([
            'department' => 'required|unique:clg_department_22_26,department',
        ]);

        ClgDepartment226::create([
            'department' => $request->department,
            'department_content' => $request->department_content,
            'status' => 1,
            'is_visible' => $request->has('is_visible') ? 1 : 0,
            'deleted' => 0,
        ]);

        return response()->json(['status' => 'success', 'message' => 'Department added successfully!']);
    }

    public function Update226ClgDepartment(Request $request)
    {
        $dept = ClgDepartment226::findOrFail($request->id);
        $dept->update([
            'department' => $request->department,
            'department_content' => $request->department_content,
            'is_visible' => $request->has('is_visible') ? 1 : 0,
        ]);
        return response()->json(['status' => 'success', 'message' => 'Department updated!']);
    }

    public function Delete226ClgDepartment(Request $request)
    {
        $dept = ClgDepartment226::findOrFail($request->id);
        $dept->update(['deleted' => 1]);
        return response()->json(['status' => 'success', 'message' => 'Department deleted!']);
    }

    public function Fetch226ClgDepartments()
    {
        $depts = ClgDepartment226::where('deleted', 0)->orderBy('id', 'desc')->get();
        return response()->json($depts);
    }

    // ─────────────────────────────────────────────────────────────────────
    // Academics 22-26: Course (clg_skill_development_22_26)
    // ─────────────────────────────────────────────────────────────────────

    public function Add226ClgCourse(Request $request)
    {
        $request->validate([
            'short_name' => 'required',
            'course' => 'required',
            'student_fees' => 'nullable|numeric',
        ]);

        ClgSkillDevelopment226::create([
            'short_name' => $request->short_name,
            'department' => $request->department,
            'course' => $request->course,
            'duration' => $request->duration,
            'eligibility' => $request->eligibility,
            'student_fees' => $request->student_fees,
            'center_new_student_fees' => $request->center_new_student_fees,
            'center_old_student_fees' => $request->center_old_student_fees,
            'consultant_fees' => $request->consultant_fees,
            'deleted' => 0,
        ]);

        return response()->json(['status' => 'success', 'message' => 'Course added successfully!']);
    }

    public function Update226ClgCourse(Request $request)
    {
        $course = ClgSkillDevelopment226::findOrFail($request->id);
        $course->update([
            'short_name' => $request->short_name,
            'department' => $request->department,
            'course' => $request->course,
            'duration' => $request->duration,
            'eligibility' => $request->eligibility,
            'student_fees' => $request->student_fees,
            'center_new_student_fees' => $request->center_new_student_fees,
            'center_old_student_fees' => $request->center_old_student_fees,
            'consultant_fees' => $request->consultant_fees,
        ]);
        return response()->json(['status' => 'success', 'message' => 'Course updated successfully!']);
    }

    public function Delete226ClgCourse(Request $request)
    {
        $course = ClgSkillDevelopment226::findOrFail($request->id);
        $course->update(['deleted' => 1]);
        return response()->json(['status' => 'success', 'message' => 'Course deleted!']);
    }

    public function Fetch226CoursesByDepartment(Request $request)
    {
        $department = $request->get('department');

        if ($department) {
            $courses = ClgSkillDevelopment226::where('deleted', 0)
                ->where(function ($q) use ($department) {
                    $q->where('department', $department)
                      ->orWhereHas('subjects', function ($sq) use ($department) {
                          $sq->where('department', $department)->where('deleted', 0);
                      });
                })
                ->orderByRaw($this->durationSortSql('duration'))
                ->orderBy('course')
                ->get();
        } else {
            $courses = collect();
        }

        return response()->json(['courses' => $courses]);
    }

    // ─────────────────────────────────────────────────────────────────────
    // Academics 22-26: Session (session_22_26)
    // ─────────────────────────────────────────────────────────────────────

    public function Add226AcademicSession(Request $request)
    {
        $request->validate([
            'session_name' => 'required|unique:session_22_26,session_name',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after:start_date',
        ]);

        ClgSession226::create([
            'session_name' => $request->session_name,
            'start_date' => $request->start_date,
            'end_date' => $request->end_date,
            'status' => 'active',
            'is_current' => false,
        ]);

        return response()->json(['status' => 'success', 'message' => 'Session added successfully!']);
    }

    public function Fetch226AcademicSessions()
    {
        $sessions = ClgSession226::orderBy('id', 'desc')->paginate(50);
        return response()->json($sessions);
    }

    public function Toggle226AcademicSessionStatus($id)
    {
        $session = ClgSession226::findOrFail($id);
        $session->status = $session->status === 'active' ? 'inactive' : 'active';
        $session->save();
        return response()->json(['status' => 'success', 'message' => 'Status updated!']);
    }

    public function Set226CurrentSession($id)
    {
        ClgSession226::where('is_current', true)->update(['is_current' => false]);
        $session = ClgSession226::findOrFail($id);
        $session->is_current = true;
        $session->save();
        return response()->json(['status' => 'success', 'message' => 'Current session updated!']);
    }

    /**
     * Disable ALL "current session" flags for 22-26 (is_current = 0 everywhere).
     * With no session marked current, 22-26 admissions fall back to the institute's
     * allotted OLD fee (the "no set current" state).
     */
    public function Clear226CurrentSession()
    {
        ClgSession226::where('is_current', true)->update(['is_current' => false]);
        return response()->json([
            'status'  => 'success',
            'message' => 'All current sessions disabled. 22-26 admissions will now use the allotted old fee.',
        ]);
    }

    public function Update226AcademicSession($id, Request $request)
    {
        $session = ClgSession226::findOrFail($id);
        $session->update($request->only(['session_name', 'start_date', 'end_date', 'status', 'is_current']));
        return response()->json(['status' => 'success', 'message' => 'Session updated!']);
    }

    public function Delete226AcademicSession($id)
    {
        ClgSession226::findOrFail($id)->delete();
        return response()->json(['status' => 'success', 'message' => 'Session deleted!']);
    }

    // ─────────────────────────────────────────────────────────────────────
    // Academics 22-26: Occupied (occupied_22_26)
    // ─────────────────────────────────────────────────────────────────────

    public function Fetch226Occupied(Request $request)
    {
        $query = ClgOccupied226::orderBy('id', 'desc');

        if ($request->filled('department')) {
            $query->where('department', $request->department);
        }
        if ($request->filled('session')) {
            $query->where('session', $request->session);
        }

        $occupied = $query->get()->map(function ($item) {
            // Shared resolver: occupancy comes from real (approved) admissions,
            // any manual filled_seats baseline still counts, and total_seats = 0
            // means the batch is explicitly unlimited.
            $state = SeatAvailabilityService::resolveForRow(SeatAvailabilityService::STUDENT_226, $item);
            $item->occupied = $state['occupied'];
            $item->available = $state['available'];
            $item->unlimited = $state['unlimited'];
            $item->is_full = $state['full'];
            $item->department = $item->department ? ucfirst($item->department) : '-';
            $item->course = $item->course ? ucfirst($item->course) : '-';
            $item->session = $item->session ? ucfirst($item->session) : '-';
            $item->month = $item->month ? ucfirst($item->month) : '-';
            return $item;
        });

        return response()->json(['status' => 200, 'data' => $occupied]);
    }

    public function Add226Occupied(Request $request)
    {
        $request->validate([
            'department' => 'required',
            'course' => 'required',
            'session' => 'required',
            'year' => 'nullable',
            'month' => 'required',
            // 0 = explicitly unlimited (batch admittable, never reported full).
            'total_seats' => 'required|integer|min:0',
        ]);

        ClgOccupied226::create([
            'department' => $request->department,
            'course' => $request->course,
            'session' => $request->session,
            'year' => $request->year,
            'month' => $request->month,
            'total_seats' => $request->total_seats,
            'filled_seats' => 0,
            'status' => 'active',
        ]);

        return response()->json(['status' => 'success', 'message' => 'Seat configuration saved successfully!']);
    }

    public function Update226Occupied($id, Request $request)
    {
        $occupied = ClgOccupied226::findOrFail($id);
        $occupied->update($request->only(['department', 'course', 'session', 'year', 'month', 'total_seats', 'filled_seats', 'status']));
        return response()->json(['status' => 'success', 'message' => 'Updated successfully!']);
    }

    public function Delete226Occupied($id)
    {
        ClgOccupied226::findOrFail($id)->delete();
        return response()->json(['status' => 'success', 'message' => 'Deleted successfully!']);
    }

    public function Check226SeatAvailability(Request $request)
    {
        $course = $request->query('course');
        $session = $request->query('session');
        $month = $request->query('month');

        // Shared resolver (same rules as the new-student / old-student panels): finds
        // the seat row case/whitespace-insensitively, derives occupancy from real
        // approved admissions, and reports a batch with no configured limit as
        // `configured = false` so the admission form is blocked until it is set.
        $state = SeatAvailabilityService::resolve(SeatAvailabilityService::STUDENT_226, $course, $session, $month);

        return response()->json([
            'configured' => $state['configured'],
            'unlimited'  => $state['unlimited'],
            'total'      => $state['total'],
            'occupied'   => $state['occupied'],
            'available'  => $state['available'],
            'is_full'    => $state['full'],
            'full'       => $state['full'],
            'message'    => $state['message'],
        ]);
    }

    public function Get226BatchMonths(Request $request)
    {
        $course   = $request->query('course');
        $session  = $request->query('session');
        $department = $request->query('department');
        $year     = $request->query('year');
        $semester = $request->query('semester');

        // The Exam Held form passes `year` as the syllabus year (e.g. "1st Year")
        // and the calendar year separately as `calendar_year`; the occupied form
        // passes its calendar year as `year`. Prefer the explicit calendar year
        // so batch months are windowed to it in both flows.
        $calendarYear = $request->query('calendar_year');
        if (! $calendarYear || ! preg_match('/^\d{4}$/', (string) $calendarYear)) {
            $calendarYear = preg_match('/^\d{4}$/', (string) $year) ? $year : null;
        }

        $months = collect();
        $configuredMonths = collect();
        $examHeldMonths = collect();

        if ($course && $session) {
            // Determine which months fall inside the selected year for this session.
            // Session boundaries (session_22_26.start_date / end_date) define the
            // actual active window; a year that sits partly outside the session
            // should only expose the months that really belong to that year.
            $allowedMonths = $this->monthsForYearInSession($session, $calendarYear);

            $query = ClgBatchSchedule226::where('session', $session)
                ->where('status', 'active');

            // Department-scoped: only show months from a batch schedule created
            // for THIS department (otherwise a same course/session batch under a
            // different department leaks its months into the occupied filter).
            if ($department) {
                $query->where('department', $department);
            }

            $query->where(function ($q) use ($course) {
                $q->where('course', $course);
                $courseRec = ClgSkillDevelopment226::where('course', $course)->first();
                if ($courseRec) {
                    $q->orWhere('course', (string) $courseRec->id);
                }
            });

            // If a calendar year is selected, restrict to months that fall
            // inside that year of the session; otherwise return all configured
            // batch months.
            if ($calendarYear && $allowedMonths) {
                $query->whereIn('batch_month', $allowedMonths);
            }

            $months = $this->sortMonthsByCalendar($query->pluck('batch_month')->unique()->values()->toArray());

            $configuredMonths = \App\Support\MonthHelper::calendarSort(
                ClgOccupied226::where('course', $course)
                    ->where('session', $session)
                    ->pluck('month')
                    ->unique()
                    ->values()
                    ->all()
            );

            // Months already recorded in exam_held_22_26 for this course+session
            // (so the exam held filter can hide batches that are already added).
            // Scoped to the selected year/sem when provided — the same batch
            // month can exist once per year/sem.
            $examHeldMonths = \App\Support\MonthHelper::calendarSort(
                $this->filterExamHeldMonths(
                    ClgExamHeld226::where('course', $course)
                        ->where('session', $session)
                        ->whereNotNull('batch')
                        ->where('batch', '!=', '')
                        ->get(['batch', 'year', 'semester', 'exam_held', 'calendar_year']),
                    $year,
                    $semester,
                    $request->query('calendar_year')
                )
            );
        }

        return response()->json([
            'success' => true,
            'batches' => $months,
            'configured_months' => $configuredMonths,
            'exam_held_months' => $examHeldMonths,
        ]);
    }

    /**
     * Parse a session date that may be stored in different formats (dd/mm/yyyy
     * from the jQuery UI datepicker, yyyy-mm-dd from direct DB inserts, etc.).
     * Returns null when the value can't be parsed.
     */
    /**
     * Given a session name and a target year, return the list of month names that
     * fall inside the intersection of that calendar year and the session's
     * start_date/end_date window (uses ClgSession226).
     *
     * Example: session "2026-27" with start_date 01/06/2026, end_date 30/07/2027.
     *   year=2026 → June..December 2026
     *   year=2027 → January..July 2027
     *   year=2025 → [] (session hasn't started yet)
     */
    private function monthsForYearInSession(string $session, ?string $year): array
    {
        return \App\Support\MonthHelper::monthsForSessionYear($session, $year, ClgSession226::class);
    }

    /**
     * Same as monthsForYearInSession() but uses the general AcademicSession
     * model (used by the main academics occupied / seat configuration section).
     */
    private function monthsForAcademicSessionYear(string $session, ?string $year): array
    {
        return \App\Support\MonthHelper::monthsForSessionYear($session, $year, AcademicSession::class);
    }

    // ─────────────────────────────────────────────────────────────────────
    // Academics 22-26: Batch Schedule (batch_schedule_22_26)
    // ─────────────────────────────────────────────────────────────────────

    public function Add226BatchSchedule(Request $request)
    {
        $request->validate([
            'department' => 'required',
            'course' => 'required',
            'session' => 'required',
            'batch-months-for-form' => 'required|json',
        ]);

        try {
            $department = $request->department;
            $course = $request->course;
            $session = $request->session;
            $batchMonths = json_decode($request->input('batch-months-for-form'), true) ?: [];

            if (empty($batchMonths)) {
                return response()->json(['status' => 'error', 'message' => 'Select at least one batch month'], 400);
            }

            ClgBatchSchedule226::where('course', $course)
                ->where('session', $session)
                ->delete();

            foreach ($batchMonths as $month) {
                ClgBatchSchedule226::create([
                    'department' => $department,
                    'course' => $course,
                    'session' => $session,
                    'batch_month' => $month,
                    'status' => 'active',
                ]);
            }

            return response()->json(['status' => 'success', 'message' => 'Batch schedule added successfully!']);
        } catch (\Exception $e) {
            return response()->json(['status' => 'error', 'message' => $e->getMessage()], 500);
        }
    }

    public function Fetch226BatchSchedules()
    {
        try {
            $batches = ClgBatchSchedule226::orderBy('department')->orderBy('course')->orderBy('session')->get();

            $grouped = $batches->groupBy(function ($batch) {
                return $batch->course . '_' . $batch->session;
            })->map(function ($group) {
                $first = $group->first();

                $courseName = $first->course;
                if (is_numeric($courseName)) {
                    $course = ClgSkillDevelopment226::find($courseName);
                    if ($course) {
                        $courseName = $course->course ?: $course->short_name ?: $courseName;
                    }
                }

                $orderedMonths = $this->sortMonthsByCalendar($group->pluck('batch_month')->toArray());

                return [
                    'course' => $courseName,
                    'session' => $first->session,
                    'department' => $first->department,
                    'batch_months' => implode(', ', $orderedMonths),
                    'batch_type' => $this->calculateBatchType($orderedMonths),
                    'status' => $first->status,
                    'records' => $group->map(fn($b) => ['id' => $b->id, 'month' => $b->batch_month])->toArray()
                ];
            });

            return response()->json(['success' => true, 'data' => $grouped]);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'error' => $e->getMessage()], 500);
        }
    }

    public function Delete226BatchSchedule(Request $request)
    {
        $request->validate([
            'course'  => 'required',
            'session' => 'required',
        ]);

        $deleted = ClgBatchSchedule226::where('course', $request->course)
            ->where('session', $request->session)
            ->delete();

        return response()->json(['status' => 'success', 'message' => "Deleted {$deleted} record(s)!"]);
    }

    public function Toggle226BatchScheduleStatus(Request $request)
    {
        $request->validate([
            'course' => 'required',
            'session' => 'required',
        ]);

        $batch = ClgBatchSchedule226::where('course', $request->course)
            ->where('session', $request->session)
            ->first();

        if (!$batch) {
            return response()->json(['status' => 'error', 'message' => 'Batch not found'], 404);
        }

        $newStatus = $batch->status === 'active' ? 'inactive' : 'active';

        ClgBatchSchedule226::where('course', $request->course)
            ->where('session', $request->session)
            ->update(['status' => $newStatus]);

        return response()->json([
            'status' => 'success',
            'new_status' => $newStatus,
            'message' => 'Batch status changed to ' . ($newStatus === 'active' ? 'Active' : 'Inactive')
        ]);
    }

    public function Update226BatchSchedule($id, Request $request)
    {
        $batch = ClgBatchSchedule226::findOrFail($id);
        $batch->update($request->only(['department', 'course', 'session', 'batch_month', 'status']));
        return response()->json(['status' => 'success', 'message' => 'Batch schedule updated!']);
    }

    public function Fetch226SessionsForBatch(Request $request)
    {
        $course = $request->query('course');
        $source = $request->query('source', 'batch');

        $query = ClgSession226::where('status', 'active');

        if ($course) {
            if ($source === 'occupied') {
                $sessions = $query->orderBy('session_name')->get();
                return response()->json($sessions);
            } else {
                // Match course by name OR numeric id (batch table can store either),
                // and normalize (trim + lowercase) so formatting drift doesn't let an
                // already-added session slip back into the dropdown.
                $courseRec = ClgSkillDevelopment226::where('course', $course)->first();
                $configuredSessions = ClgBatchSchedule226::where(function ($q) use ($course, $courseRec) {
                        $q->where('course', $course);
                        if ($courseRec) {
                            $q->orWhere('course', (string) $courseRec->id);
                        }
                    })
                    ->pluck('session')
                    ->filter(fn($s) => $s !== null && trim($s) !== '')
                    ->map(fn($s) => mb_strtolower(trim($s)))
                    ->unique()
                    ->values()
                    ->all();

                $sessions = $query->orderBy('session_name')->get()->filter(function ($s) use ($configuredSessions) {
                    return !in_array(mb_strtolower(trim($s->session_name)), $configuredSessions, true);
                })->values();

                return response()->json($sessions);
            }
        }

        $sessions = $query->orderBy('session_name')->get();
        return response()->json($sessions);
    }

    // ─────────────────────────────────────────────────────────────────────
    // Academics 22-26: Exam Held (exam_held_22_26)
    // ─────────────────────────────────────────────────────────────────────

    public function Add226ExamHeld(Request $request)
    {
        $request->validate([
            'department' => 'required',
            'course' => 'required',
            'session' => 'required',
            'batch' => 'required',
            'exam_held' => 'required',
            'date_of_publication' => 'required|date',
            'date_of_issue' => 'required|date',
        ]);

        ClgExamHeld226::create($request->only([
            'department', 'course', 'session', 'year', 'semester', 'calendar_year',
            'batch', 'exam_held', 'date_of_publication', 'date_of_issue'
        ]));

        return response()->json(['status' => 'success', 'message' => 'Exam held record added successfully!']);
    }

    public function Fetch226ExamHeldYearSems(Request $request)
    {
        $department = $request->input('department');
        $course = $request->input('course');

        $rows = ClgSubject::where('department', $department)
            ->where('courseName', $course)
            ->where('deleted', 0)
            ->where(function ($q) {
                $q->whereNotNull('years')->orWhereNotNull('term');
            })
            ->select('years', 'term')
            ->distinct()
            ->orderByRaw('FIELD(COALESCE(NULLIF(years, ""), term), "First Year", "Second Year", "Third Year", "1st Year", "2nd Year", "3rd Year", "First Semester", "Second Semester", "Third Semester", "Fourth Semester", "Fifth Semester", "Sixth Semester")')
            ->get();

        $options = $rows->map(function ($r) {
            $year = trim((string) $r->years);
            $term = trim((string) $r->term);
            $yearNorm = $this->normalizeOldTerm($year);
            $termNorm = $this->normalizeOldTerm($term);
            if ($year !== '' && $term !== '') {
                $label    = $yearNorm . ' — Sem ' . $termNorm;
                $yearVal  = $yearNorm;
                $semester = $termNorm;
            } elseif ($year !== '') {
                $label    = $yearNorm;
                $yearVal  = $yearNorm;
                $semester = '';
            } elseif ($term !== '') {
                $label    = $termNorm;
                $yearVal  = $termNorm;
                $semester = '';
            } else {
                $label    = 'Final';
                $yearVal  = '';
                $semester = '';
            }
            return [
                'label'    => $label,
                'year'     => $yearVal,
                'semester' => $semester,
            ];
        })->values();

        return response()->json(['status' => 200, 'options' => $options]);
    }

    public function Fetch226ExamHeld()
    {
        $exams = ClgExamHeld226::orderBy('id', 'desc')->paginate(20);
        return response()->json($exams);
    }

    public function Delete226ExamHeld($id)
    {
        ClgExamHeld226::findOrFail($id)->delete();
        return response()->json(['status' => 'success', 'message' => 'Deleted successfully!']);
    }

    public function Update226ExamHeld($id, Request $request)
    {
        $exam = ClgExamHeld226::findOrFail($id);
        $exam->update($request->only([
            'department', 'course', 'session', 'year', 'semester',
            'batch', 'exam_held', 'date_of_publication', 'date_of_issue'
        ]));
        return response()->json(['status' => 'success', 'message' => 'Exam held updated!']);
    }

    // ─────────────────────────────────────────────────────────────────────
    // Academics 22-26: Center Fee (old_center_fees_22_26)
    // ─────────────────────────────────────────────────────────────────────

    public function Fetch226CenterFees(Request $request)
    {
        $query = OldCenterFee226::query();
        if ($request->filled('department')) {
            $query->where('department', $request->department);
        }
        $fees = $query->orderBy('department')->orderBy('course')->get();
        return response()->json(['status' => 200, 'data' => $fees]);
    }

    public function Save226CenterFee(Request $request)
    {
        $validated = $request->validate([
            'department'     => 'required|string',
            'course'         => 'required|string',
            'duration'       => 'nullable|string',
            'old_fee1'       => 'required|numeric|min:0',
            'old_fee2'       => 'required|numeric|min:0',
            'old_fee3'       => 'required|numeric|min:0',
            'new_fee'        => 'required|numeric|min:0',
            'consultant_fee' => 'required|numeric|min:0',
        ], [
            'department.required'     => 'Please select a department.',
            'course.required'         => 'Please select a course.',
            'old_fee1.required'       => 'Old Fee 1 is required.',
            'old_fee2.required'       => 'Old Fee 2 is required.',
            'old_fee3.required'       => 'Old Fee 3 is required.',
            'new_fee.required'        => 'New fee is required.',
            'consultant_fee.required' => 'Consultant fee is required.',
        ]);

        // Fees are unique per (department, course, DURATION) — several courses
        // share a name across durations with different course ids.
        $fee = OldCenterFee226::updateOrCreate(
            ['department' => $validated['department'], 'course' => $validated['course'], 'duration' => $validated['duration'] ?? ''],
            [
                'old_fee1'       => $validated['old_fee1'],
                'old_fee2'       => $validated['old_fee2'],
                'old_fee3'       => $validated['old_fee3'],
                'new_fee'        => $validated['new_fee'],
                'consultant_fee' => $validated['consultant_fee'],
            ]
        );

        return response()->json(['status' => 200, 'message' => 'Center fee saved successfully.', 'data' => $fee]);
    }

    public function Delete226CenterFee($id)
    {
        $fee = OldCenterFee226::findOrFail($id);
        $fee->delete();
        return response()->json(['status' => 200, 'message' => 'Center fee deleted successfully.']);
    }

    // ─────────────────────────────────────────────────────────────────────
    // Student 22-26 — mirror of the old-student module (marks logic skipped)
    //   oldstudents_fromnew_22_26           → admin direct admission (approved)
    //   oldstudents_fromnew_institute_22_26 → institute + imported old data
    //   syllabus lives in the raw clg_subject table, related through the
    //   academic 22-26 module (departments / courses / sessions)
    // ─────────────────────────────────────────────────────────────────────

    /**
     * Admin direct 22-26 admission — approved immediately (mirrors OldStudentAdmission).
     */
    public function Student226Admission(Request $request)
    {
        // Seat check — this does NOT stop the admin from filling the form. A batch
        // whose seat was never created in Academics → 22-26 → Occupied, or whose
        // seats are all occupied, is saved as PENDING instead of approved; the seat
        // is checked again when the admin approves it (Approve226StudentAdmission).
        $seatState = SeatAvailabilityService::resolve(
            SeatAvailabilityService::STUDENT_226,
            $request->input('s226-course'),
            $request->input('s226-session'),
            $request->input('s226-months')
        );

        $request->validate([
            's226-name' => 'required|regex:/^[A-Za-z\s.\'-]+$/u',
            's226-fathername' => 'required|regex:/^[A-Za-z\s.\'-]+$/u',
            's226-mothername' => 'required|regex:/^[A-Za-z\s.\'-]+$/u',
            's226-email' => 'required|email',
            's226-mobile-number' => 'required|digits:10',
            's226-aadhaar-no' => 'required|digits:12',
            's226-caste' => 'required',
            's226-gender' => 'required',
            's226-religion' => 'required',
            's226-physicallychallenged' => 'required',
            's226-blood-grp' => 'required',
            's226-course-department' => 'required',
            's226-course' => 'required',
            's226-session' => 'required',
            's226-months' => 'required',
            'year' => 'required',
            's226-nationality' => 'required',
            's226-centre' => 'required',
            's226-dob' => 'required|date',
            's226-profile-img' => 'required|mimes:jpg,jpeg,png,gif|max:300',
            's226-aadhaar-img' => 'required|mimes:pdf',
            's226-category-document' =>
                'required_unless:s226-caste,Unreversed|mimes:pdf|max:300',
            's226-disability-document' =>
                'required_if:s226-physicallychallenged,Yes|mimes:pdf|max:300',
            's226-village' => 'required',
            's226-post' => 'required',
            's226-city' => 'required',
            's226-district' => 'required',
            's226-zip' => 'required|digits:6',
            's226-state' => 'required',
            's226-class-tenschoolorinstitution' => 'nullable',
            's226-class-tenboardorcouncil' => 'nullable',
            's226-class-tenfullmarks' => 'nullable',
            's226-class-tenmarksobtained' => 'nullable',
            's226-class-tensupporteddocument' => 'nullable|mimes:pdf',
            's226-class-professionalinstitution' => 'nullable',
            's226-class-professionalboard' => 'nullable',
            's226-class-professionalfullmarks' => 'nullable',
            's226-class-professionalmarksobtained' => 'nullable',
            's226-class-professionalsupporteddocument' => 'nullable|mimes:pdf',
            's226-class-twschoolinstitution' => 'nullable',
            's226-class-twboardorcouncil' => 'nullable',
            's226-class-twfullmarks' => 'nullable',
            's226-class-twmarksobtained' => 'nullable',
            's226-class-twsupporteddocument' => 'nullable|mimes:pdf',
        ]);

        // Class 10th mandatory + all-or-nothing 12th/professional sections (shared rule)
        if ($academicError = $this->validateAdmissionAcademicDetails($request, 's226')) {
            return response()->json($academicError, 422);
        }

        // Minimum age validation: student must be at least 16 years old
        $dob = $request['s226-dob'];
        if ($dob) {
            $dobDate = \Carbon\Carbon::parse($dob);
            $age = $dobDate->diffInYears(now());
            if ($age < 16) {
                return response()->json([
                    'status' => 422,
                    'message' => 'Student must be at least 16 years old. Current age: ' . $age . ' years.',
                    'errors' => ['s226-dob' => ['Student must be at least 16 years old.']],
                ], 422);
            }
        }

        $duplicate = $this->findDuplicateAadhaarAdmission(
            $request['s226-aadhaar-no'],
            $request['s226-course'],
            $request['s226-session'],
            $request['s226-months']
        );
        if ($duplicate) {
            return response()->json([
                'status' => 422,
                'message' => 'A student with this Aadhaar number has already taken admission in this course.',
                'errors' => ['s226-aadhaar-no' => ['A student with this Aadhaar number has already taken admission in this course.']],
            ], 422);
        }

        $matchData = [
            'old_name' => $request['s226-name'],
            'old_fathername' => $request['s226-fathername'],
            'old_mothername' => $request['s226-mothername'],
            'old_email' => $request['s226-email'],
            'old_mobile_number' => $request['s226-mobile-number'],
            'old_aadhaar_no' => $request['s226-aadhaar-no'],
            'old_caste' => $request['s226-caste'],
            'old_gender' => $request['s226-gender'],
            'old_religion' => $request['s226-religion'],
            'old_physicallychallenged' => $request['s226-physicallychallenged'],
            'old_blood_grp' => $request['s226-blood-grp'],
            'old_course_department' => $request['s226-course-department'],
            'old_course' => $request['s226-course'],
            'old_duration' => $request['s226-course-duration'] ?? null,
            'old_session' => $request['s226-session'],
            'old_months' => $request['s226-months'],
            'year' => $request['year'] ?? null,
            'old_nationality' => $request['s226-nationality'],
            'old_centre' => $request['s226-centre'],
            'old_dob' => $request['s226-dob'],
            'old_village' => $request['s226-village'],
            'old_post' => $request['s226-post'],
            'old_city' => $request['s226-city'],
            'old_district' => $request['s226-district'],
            'old_zip' => $request['s226-zip'],
            'old_state' => $request['s226-state'],
            'old_class_tenschoolorinstitution' => $request['s226-class-tenschoolorinstitution'],
            'old_class_tenboardorcouncil' => $request['s226-class-tenboardorcouncil'],
            'old_class_tenfullmarks' => $request['s226-class-tenfullmarks'],
            'old_class_tenmarksobtained' => $request['s226-class-tenmarksobtained'],
            'old_class_professionalinstitution' => $request['s226-class-professionalinstitution'],
            'old_class_professionalboard' => $request['s226-class-professionalboard'],
            'old_class_professionalfullmarks' => $request['s226-class-professionalfullmarks'],
            'old_class_professionalmarksobtained' => $request['s226-class-professionalmarksobtained'],
            'applicant_transaction_id' => $request['s226-transaction-id'] ?? null,
            'bar_code' => rand(1000000000, 9999999999),
            'serial_no' => $this->uniqueSerialNo(),
            'application_no' => $this->uniqueApplicationNo(),
            'password' => $this->generateStrongPassword(8),
            'enrollment_no' => null,  // Enrollment generated only when approved
            'old_class_twschoolinstitution' => $request['s226-class-twschoolinstitution'],
            'old_class_twboardorcouncil' => $request['s226-class-twboardorcouncil'],
            'old_class_twfullmarks' => $request['s226-class-twfullmarks'],
            'old_class_twmarksobtained' => $request['s226-class-twmarksobtained'],
        ];

        foreach ([
            's226-profile-img' => 'old_profile_img',
            's226-aadhaar-img' => 'old_aadhaar_img',
            's226-category-document' => 'category_document',
            's226-disability-document' => 'disability_document',
            's226-class-tensupporteddocument' => 'old_class_tensupporteddocument',
            's226-class-professionalsupporteddocument' => 'old_class_professionalsupporteddocument',
            's226-class-twsupporteddocument' => 'old_class_twsupporteddocument',
        ] as $input => $column) {
            if ($request->hasFile($input)) {
                $matchData[$column] = $request->file($input)->store('studentdetails', 'public');
            }
        }

        // The admin applies for the student on behalf of an institute — the course
        // amount is cut from the institute's wallet. No payment section in the form.
        //   • Seat free + sufficient balance → directly approved + wallet debit
        //   • Seats full / seat not created / insufficient balance → saved as PENDING
        //     with the reason shown to the admin
        //
        // 22-26 fee logic (session based, "set current" optional):
        //   - Selected session is marked "current" → NEW fee (old_center_fees_22_26.new_fee)
        //   - Old session selected, or no session marked current → OLD fee = the
        //     institute's allotted 22-26 tier (fee_226_type → old_center_fees_22_26)
        $institute = \App\Models\AddInstitute::where('institute_name', $matchData['old_centre'])->first();
        $courseFees = $institute
            ? \App\Models\OldCenterFee226::resolveForAdmission($institute, $matchData['old_course'], $matchData['old_session'] ?? null, $matchData['old_duration'] ?? null)
            : 0;

        $seatWarning = null;
        if (! $seatState['configured']) {
            $seatWarning = 'No seat is created for this course batch. Create the seat in Academics → 22-26 → Occupied, then approve this application from the pending tab.';
        } elseif (! empty($seatState['full'])) {
            $seatWarning = 'All ' . $seatState['total'] . ' seat(s) of this course batch are already occupied. Increase the seat limit, then approve this application from the pending tab.';
        }

        $walletWarning = null;
        $walletService = new \App\Services\WalletService();

        if ($institute && $courseFees > 0 && !$walletService->hasSufficientBalance($institute->id, $courseFees)) {
            $currentBalance = $walletService->getOrCreateWallet($institute->id)->balance;
            $walletWarning = "Institute wallet has insufficient balance: ₹{$currentBalance} available, ₹{$courseFees} required. Please ask the institute to top-up, then approve from the pending tab.";
        }

        if ($seatWarning || $walletWarning) {
            // Pending applications consume no seat: the seat is checked again on approval.
            $matchData['status'] = 'pending';
        } else {
            $matchData['status'] = 'approved';
            $matchData['enrollment_no'] = $this->student226EnrollmentNumber($request['s226-session'] ?? null, $request['year'] ?? null);
        }

        try {
            $result = DB::transaction(function () use ($matchData, $institute, $courseFees, $walletService) {
                $student = OldStudentfromInstituteNew226::create($matchData);

                // Only debit when the admission is approved (insufficient balance → saved pending, no cut)
                if (($matchData['status'] ?? '') === 'approved' && $institute && $courseFees > 0) {
                    $walletService->debit(
                        $institute->id,
                        $courseFees,
                        'student_226_admission_admin',
                        $student->enrollment_no ?: $student->application_no,
                        'admin',
                        Auth::guard('admin')->id(),
                    );
                }

                return $student;
            });
        } catch (\App\Exceptions\InsufficientWalletBalanceException $e) {
            $currentBalance = $institute ? $walletService->getOrCreateWallet($institute->id)->balance : 0;
            return response()->json([
                'status' => 422,
                'message' => "Application could not be approved: institute wallet has insufficient balance. Current: ₹{$currentBalance}, Required: ₹{$courseFees}. Please top-up first.",
            ], 422);
        }

        if ($result) {
            if ($seatWarning || $walletWarning) {
                return response()->json([
                    'status' => 200,
                    'message' => 'Student data saved as PENDING (not approved). '
                        . trim($seatWarning . ' ' . $walletWarning),
                    'seat_warning' => (bool) $seatWarning,
                    'wallet_warning' => (bool) $walletWarning,
                ]);
            }

            return response()->json([
                'status' => 200,
                'message' => 'Student Data Successfully Added and Approved',
                'seat_warning' => false,
                'wallet_warning' => false,
            ]);
        }
        return response()->json(['status' => 500, 'message' => 'Something went wrong!']);
    }

    /**
     * All 22-26 institute applications with status / legacy / institute / search filters.
     */
    public function Fetch226StudentInstituteApps(Request $request)
    {
        $query = OldStudentfromInstituteNew226::select(
            'id', 'application_no', 'enrollment_no', 'old_name', 'old_fathername', 'old_mothername',
            'old_mobile_number', 'old_email', 'old_dob', 'old_gender', 'old_religion',
            'old_caste', 'old_physicallychallenged', 'old_blood_grp',
            'old_aadhaar_no', 'old_profile_img', 'old_aadhaar_img',
            'old_nationality', 'old_district', 'old_city', 'old_state', 'old_zip', 'old_village', 'old_post',
            'old_course_department', 'old_course', 'old_months',
            'old_session', 'year', 'old_centre', 'status', 'reject_reason', 'legacy_clg_admission_id'
        );

        if ($request->filled('legacy')) {
            if ((string) $request->legacy === '1') {
                $query->whereNotNull('legacy_clg_admission_id');
            } else {
                $query->whereNull('legacy_clg_admission_id');
            }
        }

        if ($request->filled('institute')) {
            $query->where('old_centre', $request->institute);
        }
        if ($request->filled('session')) {
            $query->where('old_session', $request->session);
        }
        if ($request->filled('search')) {
            $s = $request->search;
            $query->where(function ($q) use ($s) {
                $q->where('application_no', 'like', "%{$s}%")
                  ->orWhere('enrollment_no', 'like', "%{$s}%")
                  ->orWhere('old_name', 'like', "%{$s}%");
            });
        }
        if ($request->filled('status')) {
            $status = strtolower($request->status);
            if ($status === 'pending') {
                $query->where(function ($q) {
                    $q->whereNull('status')
                      ->orWhere('status', '')
                      ->orWhereRaw('LOWER(status) = ?', ['pending']);
                });
            } elseif ($status === 'rejected') {
                $query->where(function ($q) {
                    $q->whereRaw('LOWER(status) = ?', ['rejected'])
                      ->orWhereRaw('LOWER(status) = ?', ['reject']);
                });
            } else {
                $query->whereRaw('LOWER(status) = ?', [$status]);
            }
        }

        return response()->json($query->orderByDesc('id')->get());
    }

    /**
     * Fetch students who have taken 2 or more admissions (identified by unique
     * Aadhaar number) across all 6 student tables. Each admission counts when
     * course / session / batch differs — same course in a different session or
     * batch is still a separate admission. Rejected applications are excluded.
     */
    public function FetchStudentsMultipleCourses(Request $request)
    {
        // New-student tables use applicant_* columns, old/22-26 use old_*.
        $newCols = [
            'application_no', 'applicant_enrollment_no', 'applicant_first_name', 'applicant_last_name',
            'applicant_father_name', 'applicant_mother_name', 'applicant_mobile_no', 'applicant_email_id',
            'applicant_aadhaar_no', 'applicant_caste', 'applicant_gender', 'applicant_religion',
            'applicant_physicallychallenged', 'applicant_blood_grp', 'applicant_course_department',
            'applicant_course', 'applicant_course_month', 'applicant_course_session', 'applicant_nationality',
            'applicant_district', 'applicant_village', 'applicant_post', 'applicant_state', 'applicant_city',
            'applicant_zip', 'applicant_dob', 'institute_name', 'status',
        ];
        $oldCols = [
            'application_no', 'enrollment_no', 'old_name', 'old_fathername', 'old_mothername',
            'old_mobile_number', 'old_email', 'old_aadhaar_no', 'old_caste', 'old_gender', 'old_religion',
            'old_physicallychallenged', 'old_blood_grp', 'old_course_department', 'old_course', 'old_months',
            'old_session', 'old_nationality', 'old_district', 'old_village', 'old_post', 'old_state',
            'old_city', 'old_zip', 'old_dob', 'old_centre', 'status',
        ];

        $tables = [
            ['model' => InstituteStudentPersonalDetails::class, 'cols' => $newCols, 'type' => 'new'],
            ['model' => StudentPersonalDetails::class, 'cols' => $newCols, 'type' => 'new'],
            ['model' => OldStudentfromInstituteNew::class, 'cols' => $oldCols, 'type' => 'old'],
            ['model' => OldStudentfromNew::class, 'cols' => $oldCols, 'type' => 'old'],
            ['model' => OldStudentfromInstituteNew226::class, 'cols' => $oldCols, 'type' => '226'],
            ['model' => OldStudentfromNew226::class, 'cols' => $oldCols, 'type' => '226'],
        ];

        $aadhaarCol = function ($type) {
            return $type === 'new' ? 'applicant_aadhaar_no' : 'old_aadhaar_no';
        };

        $admissions = [];
        foreach ($tables as $t) {
            $rows = $t['model']::select($t['cols'])
                ->where($aadhaarCol($t['type']), '!=', '')
                ->whereNotNull($aadhaarCol($t['type']))
                ->where(function ($q) {
                    $q->whereNull('status')
                      ->orWhere('status', '')
                      ->orWhereRaw('LOWER(status) != ?', ['rejected']);
                })
                ->get();

            foreach ($rows as $r) {
                $isNew = $t['type'] === 'new';
                $fullName = $isNew
                    ? trim(($r->applicant_first_name ?? '') . ' ' . ($r->applicant_last_name ?? ''))
                    : ($r->old_name ?? '');
                $address = implode(', ', array_filter([
                    $r->applicant_village ?? $r->old_village ?? '',
                    $r->applicant_post ?? $r->old_post ?? '',
                    $r->applicant_city ?? $r->old_city ?? '',
                    $r->applicant_district ?? $r->old_district ?? '',
                    $r->applicant_state ?? $r->old_state ?? '',
                ]));
                if (($r->applicant_zip ?? $r->old_zip ?? '')) {
                    $address .= ' - ' . ($r->applicant_zip ?? $r->old_zip ?? '');
                }

                $admissions[] = [
                    'aadhaar' => (string) ($r->applicant_aadhaar_no ?? $r->old_aadhaar_no ?? ''),
                    'name' => $fullName,
                    'type' => $t['type'],
                    'status' => $r->status ?? '',
                    'details' => [
                        'application_no' => $r->application_no ?? '',
                        'enrollment_no' => $r->applicant_enrollment_no ?? $r->enrollment_no ?? '',
                        'father_name' => $r->applicant_father_name ?? $r->old_fathername ?? '',
                        'mother_name' => $r->applicant_mother_name ?? $r->old_mothername ?? '',
                        'dob' => $r->applicant_dob ?? $r->old_dob ?? '',
                        'mobile' => $r->applicant_mobile_no ?? $r->old_mobile_number ?? '',
                        'email' => $r->applicant_email_id ?? $r->old_email ?? '',
                        'gender' => $r->applicant_gender ?? $r->old_gender ?? '',
                        'religion' => $r->applicant_religion ?? $r->old_religion ?? '',
                        'caste' => $r->applicant_caste ?? $r->old_caste ?? '',
                        'blood_group' => $r->applicant_blood_grp ?? $r->old_blood_grp ?? '',
                        'physically_challenged' => $r->applicant_physicallychallenged ?? $r->old_physicallychallenged ?? '',
                        'nationality' => $r->applicant_nationality ?? $r->old_nationality ?? '',
                        'department' => $r->applicant_course_department ?? $r->old_course_department ?? '',
                        'course' => $r->applicant_course ?? $r->old_course ?? '',
                        'session' => $r->applicant_course_session ?? $r->old_session ?? '',
                        'batch' => $r->applicant_course_month ?? $r->old_months ?? '',
                        'institute' => $r->institute_name ?? $r->old_centre ?? '',
                        'address' => $address,
                    ],
                ];
            }
        }

        // Group by Aadhaar, keep only students with 2 or more admissions
        $grouped = collect($admissions)->groupBy('aadhaar')->filter(function ($group) {
            return $group->count() >= 2;
        })->values()->map(function ($group, $idx) {
            return [
                'sr_no' => $idx + 1,
                'aadhaar' => $group->first()['aadhaar'],
                'name' => $group->first()['name'],
                'admission_count' => $group->count(),
                'admissions' => $group->values()->map(function ($adm, $i) {
                    return [
                        'sr_no' => $i + 1,
                        'type' => $adm['type'],
                        'status' => $adm['status'],
                        'course' => $adm['details']['course'],
                        'session' => $adm['details']['session'],
                        'batch' => $adm['details']['batch'],
                        'institute' => $adm['details']['institute'],
                        'enrollment' => $adm['details']['enrollment_no'],
                        'details' => $adm['details'],
                    ];
                })->all(),
            ];
        })->all();

        return response()->json([
            'status' => 200,
            'data' => $grouped,
            'total' => count($grouped),
        ]);
    }

    /**
     * Approve a pending 22-26 admission (wallet debit mirrors the old-student flow,
     * using the 22-26 fee resolver).
     */
    public function Approve226StudentAdmission(Request $request)
    {
        $request->validate(['id' => 'required|integer']);

        $student = OldStudentfromInstituteNew226::findOrFail($request->id);

        if (strtolower((string) $student->status) === 'approved') {
            return response()->json([
                'status' => 200,
                'message' => 'Student admission is already approved.',
            ]);
        }

        // Seat check FIRST (before any wallet debit): the batch must have a seat
        // limit created in Academics → 22-26 → Occupied and it must still have a
        // free seat. Otherwise the admission stays PENDING and the admin is told
        // what to do — create the seat, or increase the seat limit.
        $seatState = SeatAvailabilityService::resolve(
            SeatAvailabilityService::STUDENT_226,
            $student->old_course,
            $student->old_session,
            $student->old_months
        );

        if (! $seatState['configured']) {
            return response()->json([
                'status' => 422,
                'message' => 'Cannot approve: no seat is created for this course batch'
                    . self::seatBatchLabel($student->old_course, $student->old_session, $student->old_months)
                    . '. Please create the seat in Academics → 22-26 → Occupied, then approve this student.',
            ], 422);
        }

        if (! empty($seatState['full'])) {
            return response()->json([
                'status' => 422,
                'message' => 'Cannot approve: all ' . $seatState['total']
                    . ' seat(s) of this course batch are already occupied'
                    . self::seatBatchLabel($student->old_course, $student->old_session, $student->old_months)
                    . '. Please increase the seat limit in Academics → 22-26 → Occupied, then approve this student.',
            ], 422);
        }

        // Cross-section duplicate check at approval time.
        if ($student->old_aadhaar_no && $student->old_course && $student->old_session && $student->old_months) {
            $duplicate = $this->findDuplicateAadhaarAdmission(
                $student->old_aadhaar_no,
                $student->old_course,
                $student->old_session,
                $student->old_months,
                $student->id,
                $student->getTable()
            );
            if ($duplicate) {
                return response()->json([
                    'status' => 422,
                    'message' => 'Cannot approve: a student with this Aadhaar number already has an admission in this course, session and batch.',
                ], 422);
            }
        }

        $institute = \App\Models\AddInstitute::where('institute_name', $student->old_centre)->first();
        $courseFees = $institute
            ? \App\Models\OldCenterFee226::resolveForAdmission(
                $institute,
                $student->old_course,
                $student->old_session ?? null,
                $student->old_duration ?? null
            )
            : 0;

        $walletService = new \App\Services\WalletService();

        // Wallet must have the funds BEFORE we mutate anything (mirrors old-student approve)
        if ($institute && $courseFees > 0 && !$walletService->hasSufficientBalance($institute->id, $courseFees)) {
            $currentBalance = $walletService->getOrCreateWallet($institute->id)->balance;
            return response()->json([
                'status' => 'insufficient_wallet',
                'message' => "Institute wallet has insufficient balance. Current: Rs {$currentBalance}, Required: Rs {$courseFees}. Please top-up first.",
            ], 422);
        }

        try {
            DB::transaction(function () use ($student, $institute, $courseFees, $walletService) {
                if ($institute && $courseFees > 0) {
                    $walletService->debit(
                        $institute->id,
                        $courseFees,
                        'student_226_admission_institute',
                        $student->enrollment_no ?: $student->application_no,
                        'admin',
                        Auth::guard('admin')->id(),
                    );
                }

                $student->status = 'approved';
                $student->updated_at = now();
                if (!$student->enrollment_no) {
                    // The year the student actually joined (the "year" picked from the session)
                    // decides the two digits — not the session's opening year.
                    $student->enrollment_no = $this->student226EnrollmentNumber($student->old_session, $student->year);
                }
                $student->save();
            });
        } catch (\App\Exceptions\InsufficientWalletBalanceException $e) {
            $currentBalance = $institute ? $walletService->getOrCreateWallet($institute->id)->balance : 0;
            return response()->json([
                'status' => 'insufficient_wallet',
                'message' => "Institute wallet has insufficient balance. Current: Rs {$currentBalance}, Required: Rs {$courseFees}. Approval was not saved.",
            ], 422);
        } catch (\Throwable $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Approval failed: ' . $e->getMessage(),
            ], 500);
        }

        // Freeze the current sign for the 22-26 student's ID card at approval time.
        if (!empty($student->enrollment_no)) {
            try {
                $docService = app(\App\Services\StudentDocumentService::class);
                $docService->freezeSigns($docService->issueIdCard($student->enrollment_no, '226'));
            } catch (\Throwable $e) {
                \Log::warning('ID card sign freeze failed: ' . $e->getMessage());
            }
        }

        return response()->json([
            'status' => 200,
            'message' => 'Student admission approved successfully!',
        ]);
    }

    public function Reject226StudentAdmission(Request $request)
    {
        $request->validate([
            'id' => 'required',
            'val' => 'required|string',
        ]);

        $student = OldStudentfromInstituteNew226::findOrFail($request->id);
        $student->status = 'rejected';
        $student->reject_reason = $request->val;
        $student->save();

        return response()->json([
            'status' => 200,
            'message' => 'Student admission rejected successfully!',
        ]);
    }

    /**
     * Fee preview for the ADMIN 22-26 admission form — session based.
     *
     *  - Session marked "current" → NEW fee (old_center_fees_22_26.new_fee)
     *  - Old session / no current set → OLD fee from the institute's allotted
     *    22-26 tier (fee_226_type → old_center_fees_22_26)
     */
    public function Resolve226FeeAdmin(Request $request)
    {
        $request->validate([
            'course'   => 'required|string',
            'centre'   => 'nullable|string',
            'session'  => 'nullable|string',
            'duration' => 'nullable|string',
        ]);

        $institute = $request->centre
            ? \App\Models\AddInstitute::where('institute_name', $request->centre)->first()
            : null;

        if (!$institute) {
            return response()->json([
                'status'             => 200,
                'fee'                => 0,
                'fee_label'          => 'Select an institute to see the allotted fee',
                'is_current_session' => null,
                'has_center_fee'     => false,
            ]);
        }

        $info = \App\Models\OldCenterFee226::resolveInfo(
            $institute,
            $request->course,
            $request->session ?? null,
            $request->duration ?? null
        );

        return response()->json([
            'status'             => 200,
            'fee'                => $info['fee'],
            'fee_label'          => $info['fee_label'],
            'is_current_session' => $info['is_current_session'],
            'has_center_fee'     => $info['has_center_fee'],
        ]);
    }

    /**
     * Admin-side copy of the 22-26 admission batch months fetch
     * (batch_schedule_22_26) for department + course + session.
     */
    public function Fetch226BatchMonthsAdmin(Request $request)
    {
        $request->validate([
            'department' => 'required|string',
            'course'     => 'required|string',
            'session'    => 'required|string',
        ]);

        $year = $request->query('year');

        $months = ClgBatchSchedule226::activeMonthsFor(
            $request->department,
            $request->course,
            $request->session
        );

        if ($year) {
            $allowed = \App\Support\MonthHelper::monthsForSessionYear(
                $request->session, $year, ClgSession226::class
            );
            if ($allowed) {
                $months = array_values(array_filter($months, function ($m) use ($allowed) {
                    return in_array($m, $allowed, true);
                }));
            }
        }

        return response()->json([
            'status' => 200,
            'month'  => $months,
        ]);
    }

    /**
     * Full 22-26 student record for the admin View modal.
     */
    public function Get226StudentDetailsAdmin($id)
    {
        $student = OldStudentfromInstituteNew226::findOrFail($id);
        $student->makeVisible('bar_code');

        return response()->json([
            'status' => 200,
            'student' => $student,
            'dob_raw' => $student->getRawOriginal('old_dob'),
        ]);
    }

    /**
     * Syllabus view for Student 22-26 — reads the raw clg_subject table (the data
     * the user imported). Related to the academic 22-26 module via department/course.
     */
    public function Fetch226Subjects(Request $request)
    {
        $perPage = $request->get('per_page', 20);
        $query = ClgSubject::where('deleted', 0);

        if ($request->filled('search')) {
            $search = $request->get('search');
            $query->where(function ($q) use ($search) {
                $q->where('subject', 'LIKE', "%{$search}%")
                  ->orWhere('subject_code', 'LIKE', "%{$search}%");
            });
        }
        if ($request->filled('department')) {
            $query->where('department', $request->get('department'));
        }
        if ($request->filled('course')) {
            $query->where('courseName', $request->get('course'));
        }
        if ($request->filled('term')) {
            $normalized = $this->normalizeOldTerm((string) $request->get('term'));
            $variants = ClgSubject::where('deleted', 0)
                ->select('term')->distinct()->get()
                ->pluck('term')
                ->filter(fn ($t) => $this->normalizeOldTerm((string) $t) === $normalized)
                ->values()->all();
            $query->whereIn('term', $variants ?: [$request->get('term')]);
        }

        $subjects = $query->orderBy('id', 'desc')->paginate($perPage);
        $subjects->getCollection()->transform(function ($item) {
            $item->term = $this->normalizeOldTerm((string) $item->term);
            return $item;
        });
        return response()->json($subjects);
    }

    /**
     * Add a syllabus subject to the raw clg_subject table (department + course come
     * from the academic 22-26 module).
     */
    public function Add226Subject(Request $request)
    {
        $request->validate([
            'subject' => 'required',
            'subject_code' => 'nullable',
            'department' => 'required',
            'course' => 'required',
            'term' => 'required',
            'duration' => 'nullable',
            'years' => 'nullable',
            'theory_maximum_marks' => 'nullable|integer|min:0',
            'practical_maximum_marks' => 'nullable|integer|min:0',
            'theory_maximum_hours' => 'nullable|integer|min:0',
            'practical_maximum_hours' => 'nullable|integer|min:0',
            'topic' => 'nullable',
        ]);

        // The add-modal sends the course id; the imported clg_subject rows store the
        // skill_development id in `course` and the course name in `courseName`.
        $courseObj = \App\Models\ClgSkillDevelopment226::where('deleted', 0)
            ->where(function ($q) use ($request) {
                $q->where('course', $request->course)
                  ->orWhere('id', $request->course);
            })
            ->first();

        $subject = ClgSubject::create([
            'subject' => $request->subject,
            'subject_code' => $request->subject_code,
            'department' => $request->department,
            'course' => (string) ($courseObj?->id ?: $request->course),
            'courseName' => $courseObj?->course ?: $request->course,
            'term' => $request->term,
            'duration' => $request->duration,
            'years' => $request->years,
            'theory_maximum_marks' => $request->theory_maximum_marks,
            'practical_maximum_marks' => $request->practical_maximum_marks,
            'theory_maximum_hours' => $request->theory_maximum_hours,
            'practical_maximum_hours' => $request->practical_maximum_hours,
            'topic' => $request->topic,
            'status' => 1,
            'deleted' => 0,
        ]);

        return response()->json([
            'status' => 200,
            'message' => 'Syllabus subject added successfully!',
            'subject' => $subject,
        ]);
    }

    // ─── UNIVERSITY COURSES ──────────────────────────────────────────

    public function FetchUniversityCourses(Request $request)
    {
        $query = \App\Models\ClgUniversityCourse::where('deleted', 0);

        if ($request->filled('code')) {
            $query->where('code', $request->code);
        }
        if ($request->filled('department')) {
            $query->where('department', $request->department);
        }
        if ($request->filled('search')) {
            $s = $request->search;
            $query->where(function ($q) use ($s) {
                $q->where('course', 'like', "%{$s}%")
                  ->orWhere('code', 'like', "%{$s}%")
                  ->orWhere('certification_body', 'like', "%{$s}%");
            });
        }

        $perPage = $request->input('per_page', 15);
        $results = $query->orderBy('code')->orderBy('course')->paginate($perPage);
        return response()->json($results);
    }

    public function SaveUniversityCourse(Request $request)
    {
        $request->validate([
            'id' => 'required|integer',
            'department' => 'nullable|string',
            'eligibility' => 'nullable|string',
            'student_fees' => 'nullable|integer',
            'center_new_student_fees' => 'nullable|integer',
            'center_old_student_fees' => 'nullable|integer',
            'admission_fees' => 'nullable|integer',
        ]);

        $course = \App\Models\ClgUniversityCourse::find($request->id);
        if (!$course) {
            return response()->json(['status' => 404, 'message' => 'Course not found.'], 404);
        }

        $course->update([
            'department' => $request->department ?: null,
            'eligibility' => $request->eligibility ?: $course->eligibility,
            'student_fees' => $request->student_fees,
            'center_new_student_fees' => $request->center_new_student_fees,
            'center_old_student_fees' => $request->center_old_student_fees,
            'admission_fees' => $request->admission_fees,
        ]);

        return response()->json([
            'status' => 200,
            'message' => 'University course updated successfully!',
        ]);
    }

    // ─── BANK DETAILS CRUD ──────────────────────────────────────────

    public function SaveBankDetails(Request $request)
    {
        $request->validate([
            'qr_image' => 'nullable|mimes:png,jpg,jpeg|max:2048',
            'account_number' => 'nullable|string',
            'ifsc_code' => 'nullable|string',
            'holder_name' => 'nullable|string',
            'bank_name' => 'nullable|string',
            'branch_name' => 'nullable|string',
        ], [
            'qr_image.mimes' => 'The QR code image must be a PNG, JPG, or JPEG file!',
            'qr_image.max' => 'The QR code image file size must not exceed 2 MB!',
        ]);

        $bankDetail = \App\Models\BankDetail::first();

        $data = [
            'account_number' => $request->account_number,
            'ifsc_code' => $request->ifsc_code,
            'holder_name' => $request->holder_name,
            'bank_name' => $request->bank_name,
            'branch_name' => $request->branch_name,
        ];

        if ($request->hasFile('qr_image')) {
            // Delete old QR image if exists
            if ($bankDetail && $bankDetail->qr_image) {
                Storage::disk('public')->delete($bankDetail->qr_image);
            }
            $data['qr_image'] = $request->file('qr_image')->store('bank-qr', 'public');
        }

        if ($bankDetail) {
            $bankDetail->update($data);
        } else {
            \App\Models\BankDetail::create($data);
        }

        return response()->json([
            'status' => 'success',
            'message' => 'Bank details saved successfully!',
        ]);
    }

    public function FetchBankDetails()
    {
        $bankDetail = \App\Models\BankDetail::first();
        return response()->json($bankDetail ?: []);
    }

    // ═══════════════════════════════════════════════════════════════
    // DOCUMENT FEES (transcript / marksheet duplicate / certificate duplicate)
    // ═══════════════════════════════════════════════════════════════

    /**
     * Global document fees — one row shared by ALL old-academic courses.
     */
    public function FetchOldDocumentFees(Request $request)
    {
        try {
            $fee = \App\Models\DocumentFee::globalRow();

            return response()->json(['status' => 200, 'data' => [$fee]]);
        } catch (\Exception $e) {
            return response()->json(['status' => 500, 'message' => 'Error: ' . $e->getMessage()], 500);
        }
    }

    /**
     * 22-26 document fees (transcript + LOR / MOI / Consolidated Marksheet /
     * Migration Card — each with a new and a duplicate fee).
     */
    public function Fetch226DocumentFees(Request $request)
    {
        try {
            $fee = \App\Models\DocumentFee226::globalRow();

            return response()->json(['status' => 200, 'data' => [$fee]]);
        } catch (\Exception $e) {
            return response()->json(['status' => 500, 'message' => 'Error: ' . $e->getMessage()], 500);
        }
    }

    /**
     * Save the 22-26 document fees.
     */
    public function Save226DocumentFee(Request $request)
    {
        $validated = $request->validate([
            'transcript_new_fee'         => 'required|numeric|min:0',
            'transcript_duplicate_fee'   => 'required|numeric|min:0',
            'marksheet_duplicate_fee'    => 'required|numeric|min:0',
            'certificate_duplicate_fee'  => 'required|numeric|min:0',
            'lor_new_fee'                => 'required|numeric|min:0',
            'lor_duplicate_fee'          => 'required|numeric|min:0',
            'moi_new_fee'                => 'required|numeric|min:0',
            'moi_duplicate_fee'          => 'required|numeric|min:0',
            'consolidated_new_fee'       => 'required|numeric|min:0',
            'consolidated_duplicate_fee' => 'required|numeric|min:0',
            'migration_new_fee'          => 'required|numeric|min:0',
            'migration_duplicate_fee'    => 'required|numeric|min:0',
            // Six certificate documents (provisional/character/bonafide/transfer/
            // course-completion/attendance) — same normal + express fee pair
            'provisional_new_fee'                => 'required|numeric|min:0',
            'provisional_duplicate_fee'          => 'required|numeric|min:0',
            'character_new_fee'                  => 'required|numeric|min:0',
            'character_duplicate_fee'            => 'required|numeric|min:0',
            'bonafide_new_fee'                   => 'required|numeric|min:0',
            'bonafide_duplicate_fee'             => 'required|numeric|min:0',
            'transfer_new_fee'                   => 'required|numeric|min:0',
            'transfer_duplicate_fee'             => 'required|numeric|min:0',
            'course_completion_new_fee'          => 'required|numeric|min:0',
            'course_completion_duplicate_fee'    => 'required|numeric|min:0',
            'provisional_new_fee_express'        => 'required|numeric|min:0',
            'provisional_duplicate_fee_express'  => 'required|numeric|min:0',
            'character_new_fee_express'          => 'required|numeric|min:0',
            'character_duplicate_fee_express'    => 'required|numeric|min:0',
            'bonafide_new_fee_express'           => 'required|numeric|min:0',
            'bonafide_duplicate_fee_express'     => 'required|numeric|min:0',
            'transfer_new_fee_express'           => 'required|numeric|min:0',
            'transfer_duplicate_fee_express'     => 'required|numeric|min:0',
            'course_completion_new_fee_express'       => 'required|numeric|min:0',
            'course_completion_duplicate_fee_express' => 'required|numeric|min:0',
            // The attendance document is now the subject-wise Attendance Record
            // (hours + auto %), priced under attendance_record_*. The old
            // attendance-certificate fee fields (attendance_new_fee etc.) are not
            // offered any more and are not required here.
            'attendance_record_new_fee'         => 'required|numeric|min:0',
            'attendance_record_new_fee_express' => 'required|numeric|min:0',
            'attendance_record_duplicate_fee'         => 'required|numeric|min:0',
            'attendance_record_duplicate_fee_express' => 'required|numeric|min:0',
            // Express mode fees (0 = express not offered for that document)
            'transcript_new_fee_express'         => 'required|numeric|min:0',
            'transcript_duplicate_fee_express'   => 'required|numeric|min:0',
            'marksheet_duplicate_fee_express'    => 'required|numeric|min:0',
            'certificate_duplicate_fee_express'  => 'required|numeric|min:0',
            'lor_new_fee_express'                => 'required|numeric|min:0',
            'lor_duplicate_fee_express'          => 'required|numeric|min:0',
            'moi_new_fee_express'                => 'required|numeric|min:0',
            'moi_duplicate_fee_express'          => 'required|numeric|min:0',
            'consolidated_new_fee_express'       => 'required|numeric|min:0',
            'consolidated_duplicate_fee_express' => 'required|numeric|min:0',
            'migration_new_fee_express'          => 'required|numeric|min:0',
            'migration_duplicate_fee_express'    => 'required|numeric|min:0',
        ],
        [
            'transcript_new_fee.required' => 'Transcript new fee is required.',
            'lor_new_fee.required'        => 'LOR new fee is required.',
            'moi_new_fee.required'        => 'MOI new fee is required.',
            'consolidated_new_fee.required' => 'Consolidated Marksheet new fee is required.',
            'migration_new_fee.required'  => 'Migration Card new fee is required.',
        ]);

        try {
            $fee = \App\Models\DocumentFee226::globalRow();
            $fee->update($validated);

            return response()->json(['status' => 200, 'message' => '22-26 document fees saved successfully.']);
        } catch (\Exception $e) {
            return response()->json(['status' => 500, 'message' => 'Error: ' . $e->getMessage()], 500);
        }
    }

    /**
     * Save the global document fees (same for every old-academic course).
     */
    public function SaveOldDocumentFee(Request $request)
    {
        $validated = $request->validate([
            'transcript_new_fee'     => 'required|numeric|min:0',
            'transcript_duplicate_fee' => 'required|numeric|min:0',
            'marksheet_duplicate_fee'  => 'required|numeric|min:0',
            'certificate_duplicate_fee' => 'required|numeric|min:0',
            // Express mode fees (0 = express not offered for that document)
            'transcript_new_fee_express'     => 'required|numeric|min:0',
            'transcript_duplicate_fee_express' => 'required|numeric|min:0',
            'marksheet_duplicate_fee_express'  => 'required|numeric|min:0',
            'certificate_duplicate_fee_express' => 'required|numeric|min:0',
        ], [
            'transcript_new_fee.required' => 'Transcript new fee is required.',
            'transcript_duplicate_fee.required' => 'Transcript duplicate fee is required.',
            'marksheet_duplicate_fee.required' => 'Marksheet duplicate fee is required.',
            'certificate_duplicate_fee.required' => 'Certificate duplicate fee is required.',
        ]);

        try {
            $fee = \App\Models\DocumentFee::globalRow();
            $fee->update([
                'transcript_new_fee'      => $validated['transcript_new_fee'],
                'transcript_duplicate_fee' => $validated['transcript_duplicate_fee'],
                'marksheet_duplicate_fee'  => $validated['marksheet_duplicate_fee'],
                'certificate_duplicate_fee' => $validated['certificate_duplicate_fee'],
                'transcript_new_fee_express'      => $validated['transcript_new_fee_express'],
                'transcript_duplicate_fee_express' => $validated['transcript_duplicate_fee_express'],
                'marksheet_duplicate_fee_express'  => $validated['marksheet_duplicate_fee_express'],
                'certificate_duplicate_fee_express' => $validated['certificate_duplicate_fee_express'],
            ]);

            return response()->json([
                'status' => 200,
                'message' => 'Document fees saved successfully — applied to all courses.',
                'data' => $fee,
            ]);
        } catch (\Exception $e) {
            return response()->json(['status' => 500, 'message' => 'Error: ' . $e->getMessage()], 500);
        }
    }

    /**
     * Delete a document fee row.
     */
    public function DeleteOldDocumentFee($id)
    {
        try {
            $fee = \App\Models\DocumentFee::findOrFail($id);
            $fee->delete();
            return response()->json(['status' => 200, 'message' => 'Document fee deleted successfully.']);
        } catch (\Exception $e) {
            return response()->json(['status' => 500, 'message' => 'Error: ' . $e->getMessage()], 500);
        }
    }

    // ═══════════════════════════════════════════════════════════════
    // OLD STUDENT TRANSCRIPT (request / pending / approved)
    // ═══════════════════════════════════════════════════════════════

    /**
     * Admin list of old-student transcripts per status tab.
     * tab = request | pending | approved
     */
    public function FetchAdminTranscripts(Request $request)
    {
        try {
            $tab = $request->get('tab', 'request');

            $query = \App\Models\OldTranscript::query()->where('section', 'old');
            if ($tab === 'request') {
                $query->where('status', \App\Models\OldTranscript::STATUS_REQUEST);
            } elseif ($tab === 'pending') {
                $query->whereIn('status', [
                    \App\Models\OldTranscript::STATUS_PENDING,
                    \App\Models\OldTranscript::STATUS_SUBMITTED,
                ]);
            } elseif ($tab === 'approved') {
                $query->where('status', \App\Models\OldTranscript::STATUS_APPROVED);
            } else {
                return response()->json(['status' => 422, 'message' => 'Invalid tab.'], 422);
            }

            if ($request->filled('institute')) {
                $query->where('institute_name', $request->institute);
            }

            $service = new \App\Services\OldTranscriptService();

            $perPage = max(1, min(100, (int) $request->get('per_page', 10)));
            $page = max(1, (int) $request->get('page', 1));
            $paged = $query->orderByDesc('id')->paginate($perPage, ['*'], 'page', $page);

            // Registry Document Serial No. for old transcripts (they adopt the
            // Auth No. rule): resolved from document_authentications by source.
            $authSvc = app(\App\Services\DocumentAuthenticationService::class);
            $authMap = $authSvc->mapForSources($paged->getCollection(), 'TR');

            $rows = $paged->getCollection()->map(function ($t) use ($tab, $service, $authSvc, $authMap) {
                $row = [
                    'id' => $t->id,
                    'institute_id' => $t->institute_id,
                    'institute_name' => $t->institute_name,
                    'enrollment_no' => $t->enrollment_no,
                    'student_name' => $t->student_name,
                    'course' => $t->course,
                    'status' => $t->status,
                    'transcript_no' => $t->transcript_no,
                    'document_serial_no' => $authSvc->serialFromMap($authMap, $t),
                    'issue_date' => $t->issue_date ? \Carbon\Carbon::parse($t->issue_date)->format('d-m-Y') : null,
                    'amount' => $t->amount !== null ? (float) $t->amount : null,
                    'has_duplicate' => \App\Models\OldDuplicateApplication::hasApprovedDuplicate($t->enrollment_no, 'transcript'),
                    'duplicate_doc_ids' => \App\Models\OldDuplicateApplication::duplicateDocIds($t->enrollment_no, 'transcript'),
                    'rejection_reason' => $t->rejection_reason,
                    'requested_at' => $t->requested_at ? $t->requested_at->format('d-m-Y h:i A') : null,
                    'request_approved_at' => $t->request_approved_at ? $t->request_approved_at->format('d-m-Y h:i A') : null,
                    'hours_submitted_at' => $t->hours_submitted_at ? $t->hours_submitted_at->format('d-m-Y h:i A') : null,
                    'approved_at' => $t->approved_at ? $t->approved_at->format('d-m-Y h:i A') : null,
                    'hours_total' => $t->subjects()->count(),
                    'hours_filled' => $t->subjects()->whereNotNull('theory_hours')->whereNotNull('practical_hours')->count(),
                ];

                // Live eligibility + fee preview for the request tab.
                if ($tab === 'request' || $tab === 'pending') {
                    $student = $service->studentFor($t->enrollment_no);
                    $checks = $student ? $service->eligibilityChecks($student) : null;
                    $fee = \App\Models\DocumentFee::resolveTranscriptFee($t->course, false, $t->mode ?? 'normal');
                    $row['eligible'] = $checks
                        ? collect($checks)->every(fn ($c) => $c['ok'])
                        : false;
                    $row['checks'] = $checks ? array_values($checks) : null;
                    $row['fee'] = $fee;
                    $row['fee_configured'] = $fee > 0;
                    $row['has_approved_transcript'] = \App\Models\OldTranscript::hasApprovedTranscript($t->enrollment_no);
                }

                return $row;
            })->values();

            return response()->json([
                'status' => 200,
                'data' => $rows,
                'pagination' => [
                    'current_page' => $paged->currentPage(),
                    'per_page' => $paged->perPage(),
                    'total' => $paged->total(),
                    'last_page' => $paged->lastPage(),
                ],
            ]);
        } catch (\Exception $e) {
            return response()->json(['status' => 500, 'message' => 'Error: ' . $e->getMessage()], 500);
        }
    }

    /**
     * Admin view of the hours the institute entered for a transcript
     * (read-only — same layout as the institute's hour entry screen,
     * without any inputs).
     */
    public function FetchTranscriptHours($transcriptId)
    {
        try {
            $transcript = \App\Models\OldTranscript::with('subjects')
                ->where('section', 'old')
                ->findOrFail($transcriptId);

            $years = [];
            foreach ($transcript->subjects->groupBy('syllabus_year') as $year => $rows) {
                $years[] = [
                    'year' => $year,
                    'rows' => $rows->values()->map(function ($s) {
                        return [
                            'subject_code' => $s->subject_code,
                            'subject_name' => $s->subject_name,
                            'theory_max_marks' => $s->theory_max_marks,
                            'practical_max_marks' => $s->practical_max_marks,
                            'theory_marks' => $s->theory_marks,
                            'practical_marks' => $s->practical_marks,
                            'grade' => $s->grade,
                            'theory_hours' => $s->theory_hours,
                            'practical_hours' => $s->practical_hours,
                            'course_theory_hours' => $s->course_theory_hours,
                            'course_practical_hours' => $s->course_practical_hours,
                        ];
                    }),
                ];
            }

            return response()->json([
                'status' => 200,
                'data' => [
                    'enrollment_no' => $transcript->enrollment_no,
                    'student_name' => $transcript->student_name,
                    'course' => $transcript->course,
                    'institute_name' => $transcript->institute_name,
                    'status' => $transcript->status,
                    'hours_submitted_at' => $transcript->hours_submitted_at
                        ? $transcript->hours_submitted_at->format('d-m-Y h:i A')
                        : null,
                    'years' => $years,
                ],
            ]);
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return response()->json(['status' => 404, 'message' => 'Transcript not found.'], 404);
        } catch (\Exception $e) {
            return response()->json(['status' => 500, 'message' => 'Error: ' . $e->getMessage()], 500);
        }
    }

    /**
     * Approve a transcript REQUEST: run the three eligibility checks, verify the
     * wallet has the document fee, debit the wallet, then move request → pending
     * and snapshot the approved-year marksheet subjects for hour entry.
     */
    public function ApproveTranscriptRequest(Request $request)
    {
        $request->validate(['id' => 'required|integer']);

        try {
            $transcript = \App\Models\OldTranscript::findOrFail($request->id);

            if ($transcript->status !== \App\Models\OldTranscript::STATUS_REQUEST) {
                return response()->json(['status' => 422, 'message' => 'This transcript request is not awaiting approval.'], 422);
            }

            if (\App\Models\OldTranscript::hasApprovedTranscript($transcript->enrollment_no)) {
                return response()->json(['status' => 422, 'message' => 'A transcript is already approved for this student (duplicates are not allowed).'], 422);
            }

            $service = new \App\Services\OldTranscriptService();
            $student = $service->studentFor($transcript->enrollment_no);
            if (!$student) {
                return response()->json(['status' => 422, 'message' => 'Student record not found for this enrollment.'], 422);
            }

            // 1. Eligibility checks.
            $checks = $service->eligibilityChecks($student);
            $failing = array_values(array_filter($checks, fn ($c) => !$c['ok']));
            if (count($failing) > 0) {
                $labels = array_map(fn ($c) => $c['message'], $failing);
                return response()->json([
                    'status' => 422,
                    'message' => 'Cannot approve: ' . implode(' ', $labels),
                    'checks' => $checks,
                ], 422);
            }

            // 2. Document fee configured.
            $fee = \App\Models\DocumentFee::resolveTranscriptFee($transcript->course, false, $transcript->mode ?? 'normal');
            if ($fee <= 0) {
                return response()->json([
                    'status' => 422,
                    'message' => 'Document fee is not configured for course "' . $transcript->course . '". Please set the transcript fee first.',
                ], 422);
            }

            // 3. Wallet balance + debit.
            $institute = \App\Models\AddInstitute::find($transcript->institute_id);
            if (!$institute) {
                return response()->json(['status' => 422, 'message' => 'Institute not found for this request.'], 422);
            }

            $walletService = new \App\Services\WalletService();
            if (!$walletService->hasSufficientBalance($institute->id, $fee)) {
                $currentBalance = $walletService->getOrCreateWallet($institute->id)->balance;
                return response()->json([
                    'status' => 'insufficient_wallet',
                    'message' => "Institute wallet has insufficient balance. Current: Rs {$currentBalance}, Required: Rs {$fee}. Please top-up first.",
                ], 422);
            }

            try {
                $txn = $walletService->debit(
                    $institute->id,
                    $fee,
                    'old_student_transcript',
                    $transcript->enrollment_no,
                    'admin',
                    Auth::guard('admin')->id(),
                    'Transcript fee for ' . $transcript->student_name . ' (' . $transcript->enrollment_no . ')',
                    $transcript->mode ?? 'normal'
                );
            } catch (\App\Exceptions\InsufficientWalletBalanceException $e) {
                $currentBalance = $walletService->getOrCreateWallet($institute->id)->balance;
                return response()->json([
                    'status' => 'insufficient_wallet',
                    'message' => "Institute wallet has insufficient balance. Current: Rs {$currentBalance}, Required: Rs {$fee}. Approval was not saved.",
                ], 422);
            }

            // 4. Snapshot every approved-year subject (marks locked at approval).
            // The syllabus course hours are frozen here too — they become the
            // ceiling the institute's entered attendance hours can never exceed.
            $transcript->subjects()->delete();
            $codes = $service->subjectCodesFor($student);
            $courseHours = $service->syllabusHoursFor($student);
            foreach ($service->approvedSemesterYears($student) as $year) {
                foreach ($service->marksForYear($student->enrollment_no, $year, $codes) as $m) {
                    $ch = $courseHours[$m->subject_name] ?? null;
                    $transcript->subjects()->create([
                        'syllabus_year' => $year,
                        'subject_code' => $codes[$m->subject_name] ?? $m->subject_code,
                        'subject_name' => $m->subject_name,
                        'theory_max_marks' => $m->theory_max_marks,
                        'practical_max_marks' => $m->practical_max_marks,
                        'theory_marks' => $m->theory_marks,
                        'practical_marks' => $m->practical_marks,
                        'grade' => $m->grade,
                        'theory_hours' => null,
                        'practical_hours' => null,
                        'course_theory_hours' => is_array($ch) ? ($ch['theory'] ?: null) : null,
                        'course_practical_hours' => is_array($ch) ? ($ch['practical'] ?: null) : null,
                    ]);
                }
            }

            $transcript->status = \App\Models\OldTranscript::STATUS_PENDING;
            $transcript->amount = $fee;
            $transcript->wallet_txn_id = $txn->id;
            $transcript->rejection_reason = null;
            $transcript->request_approved_at = now();
            $transcript->save();

            return response()->json([
                'status' => 200,
                'message' => 'Transcript request approved. Fee Rs ' . number_format($fee, 2) . ' debited from the institute wallet. The institute can now enter subject hours.',
            ]);
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return response()->json(['status' => 404, 'message' => 'Transcript request not found.'], 404);
        } catch (\Exception $e) {
            return response()->json(['status' => 500, 'message' => 'Error: ' . $e->getMessage()], 500);
        }
    }

    /**
     * Reject a transcript request (before approval). Institute can then retry.
     */
    public function RejectTranscriptRequest(Request $request)
    {
        $request->validate([
            'id' => 'required|integer',
            'reason' => 'required|string|max:500',
        ]);

        try {
            $transcript = \App\Models\OldTranscript::findOrFail($request->id);

            if (!in_array($transcript->status, [
                \App\Models\OldTranscript::STATUS_REQUEST,
                \App\Models\OldTranscript::STATUS_SUBMITTED,
            ], true)) {
                return response()->json(['status' => 422, 'message' => 'This transcript cannot be rejected.'], 422);
            }

            $wasSubmitted = $transcript->status === \App\Models\OldTranscript::STATUS_SUBMITTED;

            if ($wasSubmitted) {
                // Hours were entered — send it back so the institute can fix them.
                $transcript->status = \App\Models\OldTranscript::STATUS_PENDING;
                $transcript->rejection_reason = $request->reason;
                $transcript->save();
                $message = 'Transcript sent back to the institute with the rejection reason.';
            } else {
                $transcript->status = \App\Models\OldTranscript::STATUS_REJECTED;
                $transcript->rejection_reason = $request->reason;
                $transcript->save();
                $message = 'Transcript request rejected.';
            }

            return response()->json(['status' => 200, 'message' => $message]);
        } catch (\Exception $e) {
            return response()->json(['status' => 500, 'message' => 'Error: ' . $e->getMessage()], 500);
        }
    }

    /**
     * Final approval from the admin PENDING tab. Only enabled once the institute
     * has filled the subject hours and re-sent (status = submitted). Takes the
     * date of issue (dd/mm/yyyy), generates the transcript number and freezes it.
     */
    public function ApproveTranscriptFinal(Request $request)
    {
        $request->validate([
            'id' => 'required|integer',
            'issue_date' => 'required|string',
        ]);

        try {
            $issueDate = \Carbon\Carbon::createFromFormat('d/m/Y', $request->issue_date);
        } catch (\Throwable $e) {
            return response()->json(['status' => 422, 'message' => 'Please enter a valid date of issue (dd/mm/yyyy).'], 422);
        }

        try {
            $transcript = \App\Models\OldTranscript::with('subjects')->findOrFail($request->id);

            if ($transcript->status !== \App\Models\OldTranscript::STATUS_SUBMITTED) {
                return response()->json(['status' => 422, 'message' => 'This transcript is not waiting for final approval (institute must fill hours and send it first).'], 422);
            }

            // Re-run eligibility defensively before final approval.
            $service = new \App\Services\OldTranscriptService();
            $student = $service->studentFor($transcript->enrollment_no);
            if ($student) {
                $checks = $service->eligibilityChecks($student);
                $failing = array_values(array_filter($checks, fn ($c) => !$c['ok']));
                if (count($failing) > 0) {
                    $labels = array_map(fn ($c) => $c['message'], $failing);
                    return response()->json(['status' => 422, 'message' => 'Eligibility no longer holds: ' . implode(' ', $labels)], 422);
                }
            }

            // Ensure every subject row carries hours before approving.
            $missing = $transcript->subjects->contains(fn ($s) => $s->hoursMissing());
            if ($missing) {
                return response()->json(['status' => 422, 'message' => 'Some subjects are missing theory/practical hours. Ask the institute to fill them.'], 422);
            }

            // Unique transcript number: TR/{year of admission}/5 random digits,
            // unique across the whole project (old + 22-26 + new student sections).
            $transcriptService = new \App\Services\OldTranscriptService();
            $yearOfAdmission = $transcriptService->admissionYearFor($student);
            do {
                $core = str_pad((string) random_int(0, 99999), 5, '0', STR_PAD_LEFT);
                $transcriptNo = 'TR/' . $yearOfAdmission . '/' . $core;
            } while (\App\Services\UniqueDocumentNumberService::serialTaken($core)
                || \App\Models\OldTranscript::where('transcript_no', $transcriptNo)->exists());

            $transcript->transcript_no = $transcriptNo;
            $transcript->issue_date = $issueDate->format('Y-m-d');
            $transcript->status = \App\Models\OldTranscript::STATUS_APPROVED;
            $transcript->approved_at = now();
            $transcript->save();

            // Document Authentication: mint the public Auth No. for this newly
            // generated transcript. The section column carries old/22_26/new.
            $docAuth = $this->registerDocumentAuth($transcript, $transcript->section, 'TR');

            return response()->json([
                'status' => 200,
                'message' => 'Transcript approved successfully. Serial No: ' . ($docAuth?->document_serial_no ?: '—'),
                'document_serial_no' => $docAuth?->document_serial_no,
            ]);
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return response()->json(['status' => 404, 'message' => 'Transcript not found.'], 404);
        } catch (\Exception $e) {
            return response()->json(['status' => 500, 'message' => 'Error: ' . $e->getMessage()], 500);
        }
    }

    /**
     * Admin view of the approved old-student transcript design.
     */
    public function ViewOldStudentTranscript($transcriptId)
    {
        $transcript = \App\Models\OldTranscript::with('subjects')
            ->where('section', 'old')
            ->where('status', \App\Models\OldTranscript::STATUS_APPROVED)
            ->findOrFail($transcriptId);

        return $this->renderOldTranscriptView($transcript);
    }

    /* ───────────────────────────────────────────────────────────────────
     * STUDENT 22-26 TRANSCRIPT — identical flow to old students, scoped
     * to section = '22_26' rows of old_transcripts.
     * ─────────────────────────────────────────────────────────────────── */

    /**
     * Admin 22-26 transcript lists per tab (request / pending / approved),
     * paginated 10 per page, with the same eligibility + fee preview.
     */
    public function Fetch226Transcripts(Request $request)
    {
        try {
            $tab = $request->get('tab', 'request');

            $query = \App\Models\OldTranscript::query()->where('section', '22_26');
            if ($tab === 'request') {
                $query->where('status', \App\Models\OldTranscript::STATUS_REQUEST);
            } elseif ($tab === 'pending') {
                $query->whereIn('status', [
                    \App\Models\OldTranscript::STATUS_PENDING,
                    \App\Models\OldTranscript::STATUS_SUBMITTED,
                ]);
            } elseif ($tab === 'approved') {
                $query->where('status', \App\Models\OldTranscript::STATUS_APPROVED);
            } else {
                return response()->json(['status' => 422, 'message' => 'Invalid tab.'], 422);
            }

            if ($request->filled('institute')) {
                $query->where('institute_name', $request->institute);
            }

            $service = new \App\Services\Transcript226Service();

            $perPage = max(1, min(100, (int) $request->get('per_page', 10)));
            $page = max(1, (int) $request->get('page', 1));
            $paged = $query->orderByDesc('id')->paginate($perPage, ['*'], 'page', $page);

            // 22-26 display rule: show the registry Document Serial No., never the
            // legacy transcript_no (docs/DOCUMENT_AUTHENTICATION_SYSTEM.md §14).
            $authSvc = app(\App\Services\DocumentAuthenticationService::class);
            $authMap = $authSvc->mapForSources($paged->getCollection(), 'TR');

            $rows = $paged->getCollection()->map(function ($t) use ($tab, $service, $authSvc, $authMap) {
                $row = [
                    'id' => $t->id,
                    'institute_id' => $t->institute_id,
                    'institute_name' => $t->institute_name,
                    'enrollment_no' => $t->enrollment_no,
                    'student_name' => $t->student_name,
                    'course' => $t->course,
                    'status' => $t->status,
                    'document_serial_no' => $authSvc->serialFromMap($authMap, $t),
                    'issue_date' => $t->issue_date ? \Carbon\Carbon::parse($t->issue_date)->format('d-m-Y') : null,
                    'amount' => $t->amount !== null ? (float) $t->amount : null,
                    'rejection_reason' => $t->rejection_reason,
                    'requested_at' => $t->requested_at ? $t->requested_at->format('d-m-Y h:i A') : null,
                    'request_approved_at' => $t->request_approved_at ? $t->request_approved_at->format('d-m-Y h:i A') : null,
                    'hours_submitted_at' => $t->hours_submitted_at ? $t->hours_submitted_at->format('d-m-Y h:i A') : null,
                    'approved_at' => $t->approved_at ? $t->approved_at->format('d-m-Y h:i A') : null,
                    'hours_total' => $t->subjects()->count(),
                    'hours_filled' => $t->subjects()->whereNotNull('theory_hours')->whereNotNull('practical_hours')->count(),
                ];

                // Live eligibility + fee preview for the request tab.
                if ($tab === 'request' || $tab === 'pending') {
                    $student = $service->studentFor($t->enrollment_no);
                    $checks = $student ? $service->eligibilityChecks($student) : null;
                    $fee = \App\Models\DocumentFee226::resolveTranscriptFee(false, $t->mode ?? 'normal');
                    $row['eligible'] = $checks
                        ? collect($checks)->every(fn ($c) => $c['ok'])
                        : false;
                    $row['checks'] = $checks ? array_values($checks) : null;
                    $row['fee'] = $fee;
                    $row['fee_configured'] = $fee > 0;
                    $row['has_approved_transcript'] = \App\Models\OldTranscript::hasApprovedTranscript($t->enrollment_no, '22_26');
                }

                return $row;
            })->values();

            return response()->json([
                'status' => 200,
                'data' => $rows,
                'pagination' => [
                    'current_page' => $paged->currentPage(),
                    'per_page' => $paged->perPage(),
                    'total' => $paged->total(),
                    'last_page' => $paged->lastPage(),
                ],
            ]);
        } catch (\Exception $e) {
            return response()->json(['status' => 500, 'message' => 'Error: ' . $e->getMessage()], 500);
        }
    }

    /**
     * Approve a 22-26 transcript REQUEST: eligibility checks, wallet debit,
     * then snapshot the approved-year subjects (with frozen syllabus course
     * hours) for the institute's hour entry.
     */
    public function Approve226TranscriptRequest(Request $request)
    {
        $request->validate(['id' => 'required|integer']);

        try {
            $transcript = \App\Models\OldTranscript::findOrFail($request->id);

            if ($transcript->section !== '22_26' || $transcript->status !== \App\Models\OldTranscript::STATUS_REQUEST) {
                return response()->json(['status' => 422, 'message' => 'This transcript request is not awaiting approval.'], 422);
            }

            if (\App\Models\OldTranscript::hasApprovedTranscript($transcript->enrollment_no, '22_26')) {
                return response()->json(['status' => 422, 'message' => 'A transcript is already approved for this student (duplicates are not allowed).'], 422);
            }

            if (\App\Models\OldTranscript::where('enrollment_no', $transcript->enrollment_no)
                ->where('section', '22_26')
                ->whereIn('status', [\App\Models\OldTranscript::STATUS_REQUEST, \App\Models\OldTranscript::STATUS_PENDING, \App\Models\OldTranscript::STATUS_SUBMITTED])
                ->where('id', '!=', $transcript->id)
                ->exists()) {
                return response()->json(['status' => 422, 'message' => 'Another transcript request for this student is already in progress.'], 422);
            }

            $service = new \App\Services\Transcript226Service();
            $student = $service->studentFor($transcript->enrollment_no);
            if (!$student) {
                return response()->json(['status' => 422, 'message' => '22-26 student not found for this enrollment.'], 422);
            }

            $checks = $service->eligibilityChecks($student);
            $failing = array_values(array_filter($checks, fn ($c) => !$c['ok']));
            if (count($failing) > 0) {
                $labels = array_map(fn ($c) => $c['label'] . ': ' . $c['message'], $failing);
                return response()->json(['status' => 'not_eligible', 'message' => 'Cannot approve — ' . implode(' | ', $labels)], 422);
            }

            $fee = \App\Models\DocumentFee226::resolveTranscriptFee(false, $transcript->mode ?? 'normal');
            if ($fee <= 0) {
                return response()->json(['status' => 'fee_not_configured', 'message' => 'Transcript fee is not configured in the 22-26 Document Fee screen. Set it first.'], 422);
            }

            $institute = \App\Models\AddInstitute::find($transcript->institute_id);
            if (!$institute) {
                return response()->json(['status' => 422, 'message' => 'Institute not found for this request.'], 422);
            }

            $walletService = new \App\Services\WalletService();
            if (!$walletService->hasSufficientBalance($institute->id, $fee)) {
                $currentBalance = $walletService->getOrCreateWallet($institute->id)->balance;
                return response()->json([
                    'status' => 'insufficient_wallet',
                    'message' => "Institute wallet has insufficient balance. Current: Rs {$currentBalance}, Required: Rs {$fee}. Please top-up first.",
                ], 422);
            }

            try {
                $txn = $walletService->debit(
                    $institute->id,
                    $fee,
                    'student_226_transcript',
                    $transcript->enrollment_no,
                    'admin',
                    Auth::guard('admin')->id(),
                    '22-26 transcript fee for ' . $transcript->student_name . ' (' . $transcript->enrollment_no . ')',
                    $transcript->mode ?? 'normal'
                );
            } catch (\App\Exceptions\InsufficientWalletBalanceException $e) {
                $currentBalance = $walletService->getOrCreateWallet($institute->id)->balance;
                return response()->json([
                    'status' => 'insufficient_wallet',
                    'message' => "Institute wallet has insufficient balance. Current: Rs {$currentBalance}, Required: Rs {$fee}. Approval was not saved.",
                ], 422);
            }

            // Snapshot every approved-year subject (marks locked at approval).
            // The syllabus course hours are frozen here too — the ceiling for
            // the institute's entered attendance hours.
            $transcript->subjects()->delete();
            $codes = $service->subjectCodesFor($student);
            $courseHours = $service->syllabusHoursFor($student);
            foreach ($service->approvedSemesterYears($student) as $year) {
                foreach ($service->marksForYear($transcript->enrollment_no, $year, $codes) as $m) {
                    $ch = $courseHours[$m->subject_name] ?? null;
                    $transcript->subjects()->create([
                        'syllabus_year' => $year,
                        'subject_code' => $codes[$m->subject_name] ?? $m->subject_code,
                        'subject_name' => $m->subject_name,
                        'theory_max_marks' => $m->theory_max_marks,
                        'practical_max_marks' => $m->practical_max_marks,
                        'theory_marks' => $m->theory_marks,
                        'practical_marks' => $m->practical_marks,
                        'grade' => $m->grade,
                        'theory_hours' => null,
                        'practical_hours' => null,
                        'course_theory_hours' => is_array($ch) ? ($ch['theory'] ?: null) : null,
                        'course_practical_hours' => is_array($ch) ? ($ch['practical'] ?: null) : null,
                    ]);
                }
            }

            $transcript->status = \App\Models\OldTranscript::STATUS_PENDING;
            $transcript->amount = $fee;
            $transcript->wallet_txn_id = $txn->id;
            $transcript->request_approved_at = now();
            $transcript->rejection_reason = null;
            $transcript->save();

            return response()->json([
                'status' => 200,
                'message' => 'Transcript request approved. Fee Rs ' . number_format($fee, 2) . ' debited from the institute wallet. The institute can now enter subject hours.',
            ]);
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return response()->json(['status' => 404, 'message' => 'Transcript not found.'], 404);
        } catch (\Exception $e) {
            return response()->json(['status' => 500, 'message' => 'Error: ' . $e->getMessage()], 500);
        }
    }

    /**
     * Reject / send back a 22-26 transcript (same semantics as old students).
     */
    public function Reject226Transcript(Request $request)
    {
        $request->validate([
            'id' => 'required|integer',
            'reason' => 'required|string|max:500',
        ]);

        try {
            $transcript = \App\Models\OldTranscript::findOrFail($request->id);

            if ($transcript->section !== '22_26' || !in_array($transcript->status, [
                \App\Models\OldTranscript::STATUS_REQUEST,
                \App\Models\OldTranscript::STATUS_SUBMITTED,
            ], true)) {
                return response()->json(['status' => 422, 'message' => 'This transcript cannot be rejected.'], 422);
            }

            $wasSubmitted = $transcript->status === \App\Models\OldTranscript::STATUS_SUBMITTED;

            if ($wasSubmitted) {
                $transcript->status = \App\Models\OldTranscript::STATUS_PENDING;
                $transcript->rejection_reason = $request->reason;
                $transcript->save();
                $message = 'Transcript sent back to the institute with the rejection reason.';
            } else {
                $transcript->status = \App\Models\OldTranscript::STATUS_REJECTED;
                $transcript->rejection_reason = $request->reason;
                $transcript->save();
                $message = 'Transcript request rejected.';
            }

            return response()->json(['status' => 200, 'message' => $message]);
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return response()->json(['status' => 404, 'message' => 'Transcript not found.'], 404);
        } catch (\Exception $e) {
            return response()->json(['status' => 500, 'message' => 'Error: ' . $e->getMessage()], 500);
        }
    }

    /**
     * Final approval of a 22-26 transcript: issue date + unique transcript no
     * (RAHSC/TR/{year}/{5 digits}) — identical to the old-student flow.
     */
    public function Approve226TranscriptFinal(Request $request)
    {
        $request->validate([
            'id' => 'required|integer',
            'issue_date' => 'required|string',
        ]);

        try {
            $issueDate = \Carbon\Carbon::createFromFormat('d/m/Y', $request->issue_date);
        } catch (\Throwable $e) {
            return response()->json(['status' => 422, 'message' => 'Please enter a valid date of issue (dd/mm/yyyy).'], 422);
        }

        try {
            $transcript = \App\Models\OldTranscript::with('subjects')->findOrFail($request->id);

            if ($transcript->section !== '22_26' || $transcript->status !== \App\Models\OldTranscript::STATUS_SUBMITTED) {
                return response()->json(['status' => 422, 'message' => 'This transcript is not waiting for final approval (institute must fill hours and send it first).'], 422);
            }

            // Re-run eligibility defensively before final approval.
            $service = new \App\Services\Transcript226Service();
            $student = $service->studentFor($transcript->enrollment_no);
            if ($student) {
                $checks = $service->eligibilityChecks($student);
                $failing = array_values(array_filter($checks, fn ($c) => !$c['ok']));
                if (count($failing) > 0) {
                    $labels = array_map(fn ($c) => $c['message'], $failing);
                    return response()->json(['status' => 422, 'message' => 'Eligibility no longer holds: ' . implode(' ', $labels)], 422);
                }
            }

            // Ensure every subject row carries hours before approving.
            $missing = $transcript->subjects->contains(fn ($s) => $s->hoursMissing());
            if ($missing) {
                return response()->json(['status' => 422, 'message' => 'Some subjects are missing theory/practical hours. Ask the institute to fill them.'], 422);
            }

            // Unique transcript number: RAHSC/TR/{approval year}/5 random digits.
            do {
                $transcriptNo = 'RAHSC/TR/' . date('Y') . '/' . str_pad((string) random_int(0, 99999), 5, '0', STR_PAD_LEFT);
            } while (\App\Models\OldTranscript::where('transcript_no', $transcriptNo)->exists());

            $transcript->transcript_no = $transcriptNo;
            $transcript->issue_date = $issueDate->format('Y-m-d');
            $transcript->status = \App\Models\OldTranscript::STATUS_APPROVED;
            $transcript->approved_at = now();
            $transcript->save();

            // Document Authentication: mint the public Auth No. for this newly
            // generated transcript. The section column carries old/22_26/new.
            $docAuth = $this->registerDocumentAuth($transcript, $transcript->section, 'TR');

            // Display rule (§14): 22-26 / new show the registry Document Serial
            // No. in the toast/response — never the legacy transcript_no.
            return response()->json([
                'status' => 200,
                'message' => 'Transcript approved successfully. Serial No: ' . ($docAuth?->document_serial_no ?: '—'),
                'document_serial_no' => $docAuth?->document_serial_no,
            ]);
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return response()->json(['status' => 404, 'message' => 'Transcript not found.'], 404);
        } catch (\Exception $e) {
            return response()->json(['status' => 500, 'message' => 'Error: ' . $e->getMessage()], 500);
        }
    }

    /**
     * Admin view of the hours the institute entered for a 22-26 transcript
     * (read-only — same layout as the institute hour entry screen).
     */
    public function Fetch226TranscriptHours($transcriptId)
    {
        try {
            $transcript = \App\Models\OldTranscript::with('subjects')
                ->where('section', '22_26')
                ->findOrFail($transcriptId);

            $years = [];
            foreach ($transcript->subjects->groupBy('syllabus_year') as $year => $rows) {
                $years[] = [
                    'year' => $year,
                    'rows' => $rows->values()->map(function ($s) {
                        return [
                            'subject_code' => $s->subject_code,
                            'subject_name' => $s->subject_name,
                            'theory_max_marks' => $s->theory_max_marks,
                            'practical_max_marks' => $s->practical_max_marks,
                            'theory_marks' => $s->theory_marks,
                            'practical_marks' => $s->practical_marks,
                            'grade' => $s->grade,
                            'theory_hours' => $s->theory_hours,
                            'practical_hours' => $s->practical_hours,
                            'course_theory_hours' => $s->course_theory_hours,
                            'course_practical_hours' => $s->course_practical_hours,
                        ];
                    }),
                ];
            }

            return response()->json([
                'status' => 200,
                'data' => [
                    'enrollment_no' => $transcript->enrollment_no,
                    'student_name' => $transcript->student_name,
                    'course' => $transcript->course,
                    'institute_name' => $transcript->institute_name,
                    'status' => $transcript->status,
                    'hours_submitted_at' => $transcript->hours_submitted_at
                        ? $transcript->hours_submitted_at->format('d-m-Y h:i A')
                        : null,
                    'years' => $years,
                ],
            ]);
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return response()->json(['status' => 404, 'message' => 'Transcript not found.'], 404);
        } catch (\Exception $e) {
            return response()->json(['status' => 500, 'message' => 'Error: ' . $e->getMessage()], 500);
        }
    }

    /**
     * Admin view of an approved 22-26 transcript — same official design.
     */
    public function View226Transcript($transcriptId)
    {
        $transcript = \App\Models\OldTranscript::with('subjects')
            ->where('section', '22_26')
            ->where('status', \App\Models\OldTranscript::STATUS_APPROVED)
            ->findOrFail($transcriptId);

        $data = (new \App\Services\Transcript226Service())->buildTranscriptViewData($transcript);

        return view('admindashboard.student-226-transcript', $data);
    }

    /**
     * Shared rendering of the transcript design page (used by admin + institute).
     */
    public function renderOldTranscriptView($transcript)
    {
        $data = (new \App\Services\OldTranscriptService())->buildTranscriptViewData($transcript);

        // Never cache the transcript page. The print layout is CSS-only, so a
        // browser-cached copy makes "Download PDF" print the OLD layout (wrong
        // page count / white border / toolbar visible) even after a code fix.
        return response(view('admindashboard.old-student-transcript', $data))
            ->header('Cache-Control', 'no-store, no-cache, must-revalidate, max-age=0')
            ->header('Pragma', 'no-cache')
            ->header('Expires', '0');
    }

    /* ───────────────────────────────────────────────────────────────────
     * OLD STUDENT DUPLICATE APPLICATIONS
     * ─────────────────────────────────────────────────────────────────── */

    /**
     * Admin list for the duplicate application submenu (pending / approved).
     */
    public function FetchOldDuplicateApplications(Request $request)
    {
        try {
            $tab = $request->get('tab', 'pending');
            $query = \App\Models\OldDuplicateApplication::with('documents');
            if ($tab === 'pending') {
                $query->where('status', \App\Models\OldDuplicateApplication::STATUS_REQUEST);
            } elseif ($tab === 'approved') {
                $query->where('status', \App\Models\OldDuplicateApplication::STATUS_APPROVED);
            } else {
                return response()->json(['status' => 422, 'message' => 'Invalid tab.'], 422);
            }

            if ($request->filled('institute')) {
                $query->where('institute_name', $request->institute);
            }

            $perPage = max(1, min(100, (int) $request->get('per_page', 10)));
            $page = max(1, (int) $request->get('page', 1));
            $paged = $query->orderByDesc('id')->paginate($perPage, ['*'], 'page', $page);

            $rows = $paged->getCollection()->map(function ($app) {
                $docs = $app->documents->map(function ($d) {
                    $certKey = \App\Models\Duplicate226Document::certKeyFor($d->doc_type);
                    return [
                        'id' => $d->id,
                        'doc_type' => $d->doc_type,
                        'label' => $d->doc_type === 'marksheet'
                            ? 'Marksheet (' . ($d->doc_label ?: 'Semester') . ')'
                            : ($certKey !== null
                                ? \App\Models\Cert226::cfg($certKey)['label']
                                : ucfirst($d->doc_type)),
                        'mode' => $d->mode ?? 'normal',
                        'fee' => (float) $d->fee,
                        'date_of_issue' => $d->date_of_issue ? $d->date_of_issue->format('d-m-Y') : null,
                        'duplicate_no' => $d->duplicate_no,
                    ];
                })->values();
                return [
                    'id' => $app->id,
                    'enrollment_no' => $app->enrollment_no,
                    'student_name' => $app->student_name,
                    'institute_name' => $app->institute_name,
                    'course' => $app->course,
                    'status' => $app->status,
                    'total_amount' => $app->total_amount !== null ? (float) $app->total_amount : null,
                    'rejection_reason' => $app->rejection_reason,
                    'requested_at' => $app->requested_at ? $app->requested_at->format('d-m-Y h:i A') : null,
                    'approved_at' => $app->approved_at ? $app->approved_at->format('d-m-Y h:i A') : null,
                    'documents' => $docs,
                ];
            })->values();

            return response()->json([
                'status' => 200,
                'data' => $rows,
                'pagination' => [
                    'current_page' => $paged->currentPage(),
                    'per_page' => $paged->perPage(),
                    'total' => $paged->total(),
                    'last_page' => $paged->lastPage(),
                ],
            ]);
        } catch (\Exception $e) {
            return response()->json(['status' => 500, 'message' => 'Error: ' . $e->getMessage()], 500);
        }
    }

    /**
     * Approve a duplicate application: re-check eligibility + institute wallet,
     * take the date of issue for each individual document, generate a unique
     * duplicate number per copy, debit the total fee, mark approved.
     */
    public function ApproveOldDuplicateApplication(Request $request)
    {
        $request->validate([
            'id' => 'required|integer',
            'dates' => 'required|array|min:1',
            'dates.*' => 'required|date_format:d/m/Y',
        ]);

        try {
            $app = \App\Models\OldDuplicateApplication::with('documents')
                ->findOrFail($request->id);

            if ($app->status !== \App\Models\OldDuplicateApplication::STATUS_REQUEST) {
                return response()->json(['status' => 422, 'message' => 'This application is not awaiting approval.'], 422);
            }

            // 1. Re-check eligibility per requested document type.
            $service = new \App\Services\OldDuplicateService();
            $transcriptService = new \App\Services\OldTranscriptService();
            $student = $transcriptService->studentFor($app->enrollment_no);
            if (!$student) {
                return response()->json(['status' => 422, 'message' => 'Student record not found for this enrollment.'], 422);
            }
            $options = $service->documentOptionsFor($student, $app->course);
            $requestedTypes = $app->documents->pluck('doc_type')->unique()->values()->all();
            foreach ($requestedTypes as $type) {
                $opt = $options[$type] ?? null;
                if ($opt && !$opt['enabled']) {
                    return response()->json([
                        'status' => 422,
                        'message' => 'Cannot approve: ' . ucfirst($type) . ' — ' . ($opt['reason'] ?: 'no longer eligible.'),
                    ], 422);
                }
            }

            // 2. Wallet balance + debit of the full document fee.
            $total = (float) $app->total_amount;
            $institute = \App\Models\AddInstitute::find($app->institute_id);
            if (!$institute) {
                return response()->json(['status' => 422, 'message' => 'Institute not found for this application.'], 422);
            }
            $walletService = new \App\Services\WalletService();
            if (!$walletService->hasSufficientBalance($institute->id, $total)) {
                $balance = $walletService->getOrCreateWallet($institute->id)->balance;
                return response()->json([
                    'status' => 'insufficient_wallet',
                    'message' => "Institute wallet has insufficient balance. Current: Rs {$balance}, Required: Rs {$total}. Please top-up first.",
                ], 422);
            }
            try {
                $txn = $walletService->debit(
                    $institute->id,
                    $total,
                    'old_student_duplicate',
                    $app->enrollment_no,
                    'admin',
                    Auth::guard('admin')->id(),
                    'Duplicate document fee for ' . $app->student_name . ' (' . $app->enrollment_no . ')',
                    $app->mode ?? 'normal'
                );
            } catch (\App\Exceptions\InsufficientWalletBalanceException $e) {
                $balance = $walletService->getOrCreateWallet($institute->id)->balance;
                return response()->json([
                    'status' => 'insufficient_wallet',
                    'message' => "Institute wallet has insufficient balance. Current: Rs {$balance}, Required: Rs {$total}.",
                ], 422);
            }

            // 3. Date of issue per individual document + unique duplicate number.
            $dates = (array) $request->dates;
            foreach ($app->documents as $doc) {
                $date = isset($dates[$doc->id]) ? $dates[$doc->id] : null;
                if (!$date) {
                    return response()->json(['status' => 422, 'message' => 'Date of issue is required for every requested document.'], 422);
                }
                $issueDate = \Carbon\Carbon::createFromFormat('d/m/Y', $date);
                $doc->date_of_issue = $issueDate->format('Y-m-d');

                $doc->duplicate_no = $service->generateDuplicateNo(
                    $doc->doc_type,
                    (int) $issueDate->format('Y'),
                    $app->enrollment_no,
                );
                $doc->save();
            }

            $app->status = \App\Models\OldDuplicateApplication::STATUS_APPROVED;
            $this->registerDuplicateAuth($app);
            $app->wallet_txn_id = $txn->id;
            $app->rejection_reason = null;
            $app->approved_at = now();
            $app->save();

            return response()->json([
                'status' => 200,
                'message' => 'Duplicate application approved. Fee Rs ' . number_format($total, 2) . ' debited from the institute wallet.',
            ]);
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return response()->json(['status' => 404, 'message' => 'Application not found.'], 404);
        } catch (\Illuminate\Validation\ValidationException $e) {
            throw $e;
        } catch (\Exception $e) {
            return response()->json(['status' => 500, 'message' => 'Error: ' . $e->getMessage()], 500);
        }
    }

    /**
     * Reject a duplicate application with a reason.
     */
    public function RejectOldDuplicateApplication(Request $request)
    {
        $request->validate(['id' => 'required|integer', 'reason' => 'required|string']);
        try {
            $app = \App\Models\OldDuplicateApplication::findOrFail($request->id);
            if ($app->status !== \App\Models\OldDuplicateApplication::STATUS_REQUEST) {
                return response()->json(['status' => 422, 'message' => 'This application is not awaiting approval.'], 422);
            }
            $app->status = \App\Models\OldDuplicateApplication::STATUS_REJECTED;
            $app->rejection_reason = trim($request->reason);
            $app->save();
            return response()->json(['status' => 200, 'message' => 'Application rejected.']);
        } catch (\Exception $e) {
            return response()->json(['status' => 500, 'message' => 'Error: ' . $e->getMessage()], 500);
        }
    }

    /**
     * View an approved duplicate document page (admin).
     */
    public function AdminViewOldDuplicate($dupId)
    {
        return $this->viewOldDuplicate($dupId);
    }

    /**
     * Shared duplicate-document renderer: transcript / marksheet / certificate
     * duplicates use the same official design pages as the originals.
     */
    private function viewOldDuplicate($dupId)
    {
        $doc = \App\Models\OldDuplicateDocument::with('application')->findOrFail($dupId);
        if ($doc->application->status !== \App\Models\OldDuplicateApplication::STATUS_APPROVED) {
            abort(404, 'Duplicate not approved.');
        }

        // Print the DUPLICATE's own DP Authentication No. (not the original's).
        // The _auth-strip prefers this shared registry row over the source doc.
        \Illuminate\Support\Facades\View::share(
            'authOverride',
            app(\App\Services\DocumentAuthenticationService::class)->forSource($doc->getTable(), (int) $doc->getKey(), 'DP')
        );

        if ($doc->doc_type === \App\Models\OldDuplicateDocument::TYPE_TRANSCRIPT) {
            $transcript = \App\Models\OldTranscript::with('subjects')
                ->where('status', \App\Models\OldTranscript::STATUS_APPROVED)
                ->findOrFail($doc->source_id);
            $data = (new \App\Services\OldTranscriptService())->buildTranscriptViewData($transcript, $doc);
            return view('admindashboard.old-student-transcript', $data);
        }

        $service = new \App\Services\OldDuplicateService();
        if ($doc->doc_type === \App\Models\OldDuplicateDocument::TYPE_MARKSHEET) {
            $data = $service->marksheetFrontData((int) $doc->source_id, $doc);
            return view('admindashboard.old-marksheet-front', $data);
        }

        if ($doc->doc_type === \App\Models\OldDuplicateDocument::TYPE_CERTIFICATE) {
            $data = $service->certificateData($doc->application->enrollment_no, $doc);
            return view('admindashboard.old-certificate', $data);
        }

        abort(404, 'Unknown duplicate document type.');
    }

    // ═══════════════════════════════════════════════════════════════════════
    // STUDENT 22-26 — LOR (Letter of Recommendation)
    // Simplified transcript flow: institute request → admin approve
    // (eligibility + wallet debit, LOR number minted here) → approved.
    // ═══════════════════════════════════════════════════════════════════════

    /**
     * Admin LOR lists per tab (request / approved), paginated + institute filter.
     */
    public function Fetch226Lors(Request $request)
    {
        try {
            $tab = $request->get('tab', 'request');

            $query = \App\Models\Lor226::query();
            if ($tab === 'request') {
                $query->where('status', \App\Models\Lor226::STATUS_REQUEST);
            } elseif ($tab === 'approved') {
                $query->where('status', \App\Models\Lor226::STATUS_APPROVED);
            } else {
                return response()->json(['status' => 422, 'message' => 'Invalid tab.'], 422);
            }

            if ($request->filled('institute')) {
                $query->where('institute_name', $request->institute);
            }

            $service = new \App\Services\Transcript226Service();

            $perPage = max(1, min(100, (int) $request->get('per_page', 10)));
            $page = max(1, (int) $request->get('page', 1));
            $paged = $query->orderByDesc('id')->paginate($perPage, ['*'], 'page', $page);

            // 22-26 display rule: registry Document Serial No. only (§14).
            $authSvc = app(\App\Services\DocumentAuthenticationService::class);
            $authMap = $authSvc->mapForSources($paged->getCollection(), 'LR');

            $rows = $paged->getCollection()->map(function ($l) use ($tab, $service, $authSvc, $authMap) {
                $row = [
                    'id' => $l->id,
                    'institute_name' => $l->institute_name,
                    'enrollment_no' => $l->enrollment_no,
                    'student_name' => $l->student_name,
                    'course' => $l->course,
                    'status' => $l->status,
                    'document_serial_no' => $authSvc->serialFromMap($authMap, $l),
                    'issue_date' => $l->issue_date ? \Carbon\Carbon::parse($l->issue_date)->format('d-m-Y') : null,
                    'amount' => $l->amount !== null ? (float) $l->amount : null,
                    'rejection_reason' => $l->rejection_reason,
                    'requested_at' => $l->requested_at ? $l->requested_at->format('d-m-Y h:i A') : null,
                    'approved_at' => $l->approved_at ? $l->approved_at->format('d-m-Y h:i A') : null,
                ];

                // Live eligibility + fee preview for the request tab.
                if ($tab === 'request') {
                    $student = $service->studentFor($l->enrollment_no);
                    $checks = $student ? $service->eligibilityChecks($student) : null;
                    $fee = \App\Models\DocumentFee226::resolveLorFee(false, $m->mode ?? 'normal');
                    $row['eligible'] = $checks
                        ? collect($checks)->every(fn ($c) => $c['ok'])
                        : false;
                    $row['checks'] = $checks ? array_values($checks) : null;
                    $row['fee'] = $fee;
                    $row['fee_configured'] = $fee > 0;
                    $row['has_approved_lor'] = \App\Models\Lor226::hasApprovedLor($l->enrollment_no);
                }

                return $row;
            })->values();

            return response()->json([
                'status' => 200,
                'data' => $rows,
                'pagination' => [
                    'current_page' => $paged->currentPage(),
                    'per_page' => $paged->perPage(),
                    'total' => $paged->total(),
                    'last_page' => $paged->lastPage(),
                ],
            ]);
        } catch (\Exception $e) {
            return response()->json(['status' => 500, 'message' => 'Error: ' . $e->getMessage()], 500);
        }
    }

    /**
     * Resolve the admin-entered date of issue for a document approval.
     *
     * The approve modal pre-fills today's date but the admin may change it, so
     * the client posts `issue_date` as dd/mm/yyyy. Returns 'Y-m-d', defaults to
     * today when nothing is posted, and returns null for an invalid date (the
     * caller then answers with the standard 422).
     */
    private function resolveApprovalIssueDate(Request $request): ?string
    {
        if (!$request->filled('issue_date')) {
            return now()->toDateString();
        }

        $value = trim((string) $request->issue_date);

        // Strict dd/mm/yyyy — the approve modal always sends a zero-padded date.
        if (!preg_match('/^\d{2}\/\d{2}\/\d{4}$/', $value)) {
            return null;
        }

        try {
            $date = \Carbon\Carbon::createFromFormat('d/m/Y', $value);
        } catch (\Throwable $e) {
            return null;
        }

        // Reject overflowed dates (e.g. 31/02/2026 rolls over on its own).
        return $date->format('d/m/Y') === $value ? $date->format('Y-m-d') : null;
    }

    /**
     * Approve an LOR request — eligibility + fee + wallet checked, then the
     * LOR number, serial and barcode are minted and the row is finalized.
     */
    public function Approve226Lor(Request $request)
    {
        $request->validate([
            'id' => 'required|integer',
            'issue_date' => 'nullable|string',
        ]);

        // Date of issue the admin picked in the approve modal (dd/mm/yyyy).
        $issueDate = $this->resolveApprovalIssueDate($request);
        if ($issueDate === null) {
            return response()->json(['status' => 422, 'message' => 'Please enter a valid date of issue (dd/mm/yyyy).'], 422);
        }

        try {
            $lor = \App\Models\Lor226::findOrFail($request->id);

            if ($lor->status !== \App\Models\Lor226::STATUS_REQUEST) {
                return response()->json(['status' => 422, 'message' => 'This LOR request is not awaiting approval.'], 422);
            }

            if (\App\Models\Lor226::hasApprovedLor($lor->enrollment_no)) {
                return response()->json(['status' => 422, 'message' => 'An LOR is already approved for this student.'], 422);
            }

            $service = new \App\Services\Transcript226Service();
            $student = $service->studentFor($lor->enrollment_no);
            if (!$student) {
                return response()->json(['status' => 422, 'message' => '22-26 student not found for this enrollment.'], 422);
            }

            $checks = $service->eligibilityChecks($student);
            $failing = array_values(array_filter($checks, fn ($c) => !$c['ok']));
            if (count($failing) > 0) {
                $labels = array_map(fn ($c) => $c['label'] . ': ' . $c['message'], $failing);
                return response()->json(['status' => 'not_eligible', 'message' => 'Cannot approve — ' . implode(' | ', $labels)], 422);
            }

            $fee = \App\Models\DocumentFee226::resolveLorFee(false, $lor->mode ?? 'normal');
            if ($fee <= 0) {
                return response()->json(['status' => 'fee_not_configured', 'message' => 'LOR fee is not configured in the 22-26 Document Fee screen. Set it first.'], 422);
            }

            $institute = \App\Models\AddInstitute::find($lor->institute_id);
            if (!$institute) {
                return response()->json(['status' => 422, 'message' => 'Institute not found for this request.'], 422);
            }

            $walletService = new \App\Services\WalletService();
            if (!$walletService->hasSufficientBalance($institute->id, $fee)) {
                $currentBalance = $walletService->getOrCreateWallet($institute->id)->balance;
                return response()->json([
                    'status' => 'insufficient_wallet',
                    'message' => "Institute wallet has insufficient balance. Current: Rs {$currentBalance}, Required: Rs {$fee}. Please top-up first.",
                ], 422);
            }

            try {
                $txn = $walletService->debit(
                    $institute->id,
                    $fee,
                    'student_226_lor',
                    $lor->enrollment_no,
                    'admin',
                    Auth::guard('admin')->id(),
                    '22-26 LOR fee for ' . $lor->student_name . ' (' . $lor->enrollment_no . ')',
                    $lor->mode ?? 'normal'
                );
            } catch (\App\Exceptions\InsufficientWalletBalanceException $e) {
                $currentBalance = $walletService->getOrCreateWallet($institute->id)->balance;
                return response()->json([
                    'status' => 'insufficient_wallet',
                    'message' => "Institute wallet has insufficient balance. Current: Rs {$currentBalance}, Required: Rs {$fee}. Approval was not saved.",
                ], 422);
            }

            // Unique LOR number: RAHSC/LOR/{approval year}/5 random digits.
            do {
                $lorNo = 'RAHSC/LOR/' . date('Y') . '/' . str_pad((string) random_int(0, 99999), 5, '0', STR_PAD_LEFT);
            } while (\App\Models\Lor226::where('lor_no', $lorNo)->exists());

            // Site-wide-unique serial + barcode (same discipline as every document).
            $pair = \App\Services\UniqueDocumentNumberService::generatePair();

            $lor->status = \App\Models\Lor226::STATUS_APPROVED;
            $lor->amount = $fee;
            $lor->wallet_txn_id = $txn->id;
            $lor->lor_no = $lorNo;
            $lor->serial_no = $pair[0];
            $lor->barcode = $pair[1];
            $lor->issue_date = $issueDate;
            $lor->approved_at = now();
            $lor->rejection_reason = null;
            $lor->save();

            // Document Authentication: mint the public Auth No. for this newly
            // generated LOR (idempotent — never re-codes an existing document).
            $docAuth = $this->registerDocumentAuth($lor, '22_26', 'LR');

            return response()->json([
                'status' => 200,
                'message' => 'LOR request approved. Fee Rs ' . number_format($fee, 2) . ' debited from the institute wallet. Serial No: ' . ($docAuth?->document_serial_no ?: '—'),
            ]);
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return response()->json(['status' => 404, 'message' => 'LOR request not found.'], 404);
        } catch (\Exception $e) {
            return response()->json(['status' => 500, 'message' => 'Error: ' . $e->getMessage()], 500);
        }
    }

    /**
     * Reject an LOR request with a reason (visible to the institute).
     */
    public function Reject226Lor(Request $request)
    {
        $request->validate([
            'id' => 'required|integer',
            'reason' => 'required|string|max:500',
        ]);

        try {
            $lor = \App\Models\Lor226::findOrFail($request->id);

            if ($lor->status !== \App\Models\Lor226::STATUS_REQUEST) {
                return response()->json(['status' => 422, 'message' => 'Only pending LOR requests can be rejected.'], 422);
            }

            $lor->status = \App\Models\Lor226::STATUS_REJECTED;
            $lor->rejection_reason = $request->reason;
            $lor->save();

            return response()->json(['status' => 200, 'message' => 'LOR request rejected.']);
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return response()->json(['status' => 404, 'message' => 'LOR request not found.'], 404);
        } catch (\Exception $e) {
            return response()->json(['status' => 500, 'message' => 'Error: ' . $e->getMessage()], 500);
        }
    }

    /**
     * Admin views the approved LOR document.
     */
    public function View226Lor($lorId)
    {
        $lor = \App\Models\Lor226::where('id', $lorId)
            ->where('status', \App\Models\Lor226::STATUS_APPROVED)
            ->firstOrFail();

        return view('institute.226-lor-view', ['lor' => $lor]);
    }

    // ═════════════════════════════════════════════════════════════════
    // STUDENT 22-26 — CERTIFICATE DOCUMENTS (Provisional / Character /
    // Bonafide / Transfer / Course Completion / Attendance)
    // Same LOR-style flow, config-driven by Cert226::DOCS.
    // ═════════════════════════════════════════════════════════════════

    /**
     * Admin list per tab (request / approved) for one certificate type.
     */
    public function Fetch226Certs(Request $request, string $docKey)
    {
        $cfg = \App\Models\Cert226::cfg($docKey);
        $service = new \App\Services\Transcript226Service();

        try {
            $tab = $request->get('tab', 'request');

            $query = \App\Models\Cert226::for($docKey)->newQuery();
            if ($tab === 'request') {
                // Same as Migration: pending tab shows ONLY awaiting-approval
                // rows. Rejected rows leave the admin panel; the institute's
                // request tab still shows them (rejected badge + reason) and
                // "Request Again" revives the SAME row back into this tab.
                $query->where('status', \App\Models\Cert226::STATUS_REQUEST);
            } elseif ($tab === 'approved') {
                $query->where('status', \App\Models\Cert226::STATUS_APPROVED);
            } else {
                return response()->json(['status' => 422, 'message' => 'Invalid tab.'], 422);
            }

            if ($request->filled('institute')) {
                $query->where('institute_name', $request->institute);
            }

            $perPage = max(1, min(100, (int) $request->get('per_page', 10)));
            $page = max(1, (int) $request->get('page', 1));
            $paged = $query->orderByDesc('id')->paginate($perPage, ['*'], 'page', $page);

            // 22-26 / new display rule: registry Document Serial No. only (§14).
            $authSvc = app(\App\Services\DocumentAuthenticationService::class);
            $certAuthCode = ['provisional' => 'PC', 'character' => 'CC', 'bonafide' => 'BC', 'transfer' => 'TC', 'course_completion' => 'CT', 'attendance' => 'AT'][$docKey] ?? 'PC';
            $authMap = $authSvc->mapForSources($paged->getCollection(), $certAuthCode);

            $rows = $paged->getCollection()->map(function ($c) use ($tab, $service, $docKey, $authSvc, $authMap) {
                $row = [
                    'id' => $c->id,
                    'institute_name' => $c->institute_name,
                    'enrollment_no' => $c->enrollment_no,
                    'student_name' => $c->student_name,
                    'course' => $c->course,
                    'status' => $c->status,
                    'mode' => $c->mode ?? 'normal',
                    'document_serial_no' => $authSvc->serialFromMap($authMap, $c),
                    'issue_date' => $c->issue_date ? \Carbon\Carbon::parse($c->issue_date)->format('d-m-Y') : null,
                    'amount' => $c->amount !== null ? (float) $c->amount : null,
                    'rejection_reason' => $c->rejection_reason,
                    'requested_at' => $c->requested_at ? $c->requested_at->format('d-m-Y h:i A') : null,
                    'approved_at' => $c->approved_at ? $c->approved_at->format('d-m-Y h:i A') : null,
                ];

                // Live eligibility + fee preview for the request tab.
                if ($tab === 'request') {
                    $student = $service->studentFor($c->enrollment_no);
                    $checks = $student ? $service->eligibilityChecks($student) : null;
                    $fee = \App\Models\Cert226::resolveFee($docKey, false, $c->mode ?? 'normal');
                    $row['eligible'] = $checks
                        ? collect($checks)->every(fn ($ch) => $ch['ok'])
                        : false;
                    $row['checks'] = $checks ? array_values($checks) : null;
                    $row['fee'] = $fee;
                    $row['fee_configured'] = $fee > 0;
                    $row['has_approved'] = \App\Models\Cert226::hasApproved($docKey, $c->enrollment_no);
                }

                return $row;
            })->values();

            return response()->json([
                'status' => 200,
                'label' => $cfg['label'],
                'data' => $rows,
                'pagination' => [
                    'current_page' => $paged->currentPage(),
                    'per_page' => $paged->perPage(),
                    'total' => $paged->total(),
                    'last_page' => $paged->lastPage(),
                ],
            ]);
        } catch (\Exception $e) {
            return response()->json(['status' => 500, 'message' => 'Error: ' . $e->getMessage()], 500);
        }
    }

    /**
     * Admin approve — eligibility + fee + wallet checked, then the doc number,
     * serial and barcode are minted and the row is finalized.
     */
    public function Approve226Cert(Request $request, string $docKey)
    {
        $cfg = \App\Models\Cert226::cfg($docKey);
        $request->validate([
            'id' => 'required|integer',
            'issue_date' => 'nullable|string',
        ]);

        // Date of issue the admin picked in the approve modal (dd/mm/yyyy).
        $issueDate = $this->resolveApprovalIssueDate($request);
        if ($issueDate === null) {
            return response()->json(['status' => 422, 'message' => 'Please enter a valid date of issue (dd/mm/yyyy).'], 422);
        }

        try {
            $cert = \App\Models\Cert226::for($docKey)->newQuery()->findOrFail($request->id);

            if ($cert->status !== \App\Models\Cert226::STATUS_REQUEST) {
                return response()->json(['status' => 422, 'message' => 'This ' . $cfg['label'] . ' request is not awaiting approval.'], 422);
            }

            if (\App\Models\Cert226::hasApproved($docKey, $cert->enrollment_no)) {
                return response()->json(['status' => 422, 'message' => 'A ' . $cfg['label'] . ' is already approved for this student.'], 422);
            }

            $service = new \App\Services\Transcript226Service();
            $student = $service->studentFor($cert->enrollment_no);
            if (!$student) {
                return response()->json(['status' => 422, 'message' => '22-26 student not found for this enrollment.'], 422);
            }

            $checks = $service->eligibilityChecks($student);
            $failing = array_values(array_filter($checks, fn ($c) => !$c['ok']));
            if (count($failing) > 0) {
                $labels = array_map(fn ($c) => $c['label'] . ': ' . $c['message'], $failing);
                return response()->json(['status' => 'not_eligible', 'message' => 'Cannot approve — ' . implode(' | ', $labels)], 422);
            }

            $fee = \App\Models\Cert226::resolveFee($docKey, false, $cert->mode ?? 'normal');
            if ($fee <= 0) {
                return response()->json(['status' => 'fee_not_configured', 'message' => $cfg['label'] . ' fee is not configured in the 22-26 Document Fee screen. Set it first.'], 422);
            }

            $institute = \App\Models\AddInstitute::find($cert->institute_id);
            if (!$institute) {
                return response()->json(['status' => 422, 'message' => 'Institute not found for this request.'], 422);
            }

            $walletService = new \App\Services\WalletService();
            if (!$walletService->hasSufficientBalance($institute->id, $fee)) {
                $currentBalance = $walletService->getOrCreateWallet($institute->id)->balance;
                return response()->json([
                    'status' => 'insufficient_wallet',
                    'message' => "Institute wallet has insufficient balance. Current: Rs {$currentBalance}, Required: Rs {$fee}. Please top-up first.",
                ], 422);
            }

            try {
                $txn = $walletService->debit(
                    $institute->id,
                    $fee,
                    $cfg['purpose'],
                    $cert->enrollment_no,
                    'admin',
                    Auth::guard('admin')->id(),
                    '22-26 ' . $cfg['label'] . ' fee for ' . $cert->student_name . ' (' . $cert->enrollment_no . ')',
                    $cert->mode ?? 'normal'
                );
            } catch (\App\Exceptions\InsufficientWalletBalanceException $e) {
                $currentBalance = $walletService->getOrCreateWallet($institute->id)->balance;
                return response()->json([
                    'status' => 'insufficient_wallet',
                    'message' => "Institute wallet has insufficient balance. Current: Rs {$currentBalance}, Required: Rs {$fee}. Approval was not saved.",
                ], 422);
            }

            // Unique doc number: {prefix}{year}/{5 random digits}.
            do {
                $certNo = $cfg['prefix'] . date('Y') . '/' . str_pad((string) random_int(0, 99999), 5, '0', STR_PAD_LEFT);
            } while (\App\Models\Cert226::for($docKey)->newQuery()->where('certificate_no', $certNo)->exists());

            // Site-wide-unique serial + barcode (same discipline as every document).
            $pair = \App\Services\UniqueDocumentNumberService::generatePair();

            $cert->status = \App\Models\Cert226::STATUS_APPROVED;
            $cert->amount = $fee;
            $cert->wallet_txn_id = $txn->id;
            $cert->certificate_no = $certNo;
            $cert->serial_no = $pair[0];
            $cert->barcode = $pair[1];
            $cert->issue_date = $issueDate;
            $cert->approved_at = now();
            $cert->rejection_reason = null;
            $cert->save();

            // Document Authentication: mint the public Auth No. for this new
            // 22-26 certificate document (PC/CC/BC/TC/CT/AT by type).
            $certDocCodes = ['provisional' => 'PC', 'character' => 'CC', 'bonafide' => 'BC', 'transfer' => 'TC', 'course_completion' => 'CT', 'attendance' => 'AT'];
            $docAuth = $this->registerDocumentAuth($cert, '22_26', $certDocCodes[$docKey] ?? 'PC');

            return response()->json([
                'status' => 200,
                'message' => $cfg['label'] . ' request approved. Fee Rs ' . number_format($fee, 2) . ' debited from the institute wallet. Serial No: ' . ($docAuth?->document_serial_no ?: '—'),
            ]);
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return response()->json(['status' => 404, 'message' => $cfg['label'] . ' request not found.'], 404);
        } catch (\Exception $e) {
            return response()->json(['status' => 500, 'message' => 'Error: ' . $e->getMessage()], 500);
        }
    }

    /**
     * Admin reject with a reason (visible to the institute).
     */
    public function Reject226Cert(Request $request, string $docKey)
    {
        $cfg = \App\Models\Cert226::cfg($docKey);
        $request->validate([
            'id' => 'required|integer',
            'reason' => 'required|string|max:500',
        ]);

        try {
            $cert = \App\Models\Cert226::for($docKey)->newQuery()->findOrFail($request->id);

            if ($cert->status !== \App\Models\Cert226::STATUS_REQUEST) {
                return response()->json(['status' => 422, 'message' => 'Only pending ' . $cfg['label'] . ' requests can be rejected.'], 422);
            }

            $cert->status = \App\Models\Cert226::STATUS_REJECTED;
            $cert->rejection_reason = $request->reason;
            $cert->save();

            return response()->json(['status' => 200, 'message' => $cfg['label'] . ' request rejected.']);
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return response()->json(['status' => 404, 'message' => $cfg['label'] . ' request not found.'], 404);
        } catch (\Exception $e) {
            return response()->json(['status' => 500, 'message' => 'Error: ' . $e->getMessage()], 500);
        }
    }

    /**
     * Admin views the approved certificate document.
     */
    public function View226Cert(Request $request, string $docKey, $certId)
    {
        $cfg = \App\Models\Cert226::cfg($docKey);
        $cert = \App\Models\Cert226::for($docKey)->newQuery()
            ->where('id', $certId)
            ->where('status', \App\Models\Cert226::STATUS_APPROVED)
            ->firstOrFail();

        // Admin panel prints the certificate on the official GAHSC sheet; the
        // institute side keeps its own design (institute.226-cert-view).
        return view('admindashboard.documents.cert-view', [
            'cert' => $cert,
            'docLabel' => $cfg['label'],
            'docKey' => $docKey,
            'section' => '22_26',
        ]);
    }

    // ═══════════════════════════════════════════════════════════════════════
    // STUDENT 22-26 — MOI (Medium of Instruction)
    // Same eligibility and simplified flow as the LOR: institute sends a
    // request → admin approves (eligibility + wallet debit) → institute views
    // the approved MOI. No hours stage.
    // ═══════════════════════════════════════════════════════════════════════

    /**
     * Admin MOI lists per tab (request / approved), paginated, with institute
     * filter and live eligibility + fee preview on the request tab.
     */
    public function Fetch226Moi(Request $request)
    {
        try {
            $tab = $request->get('tab', 'request');

            $query = \App\Models\Moi226::query();
            if ($tab === 'request') {
                $query->where('status', \App\Models\Moi226::STATUS_REQUEST);
            } elseif ($tab === 'approved') {
                $query->where('status', \App\Models\Moi226::STATUS_APPROVED);
            } else {
                return response()->json(['status' => 422, 'message' => 'Invalid tab.'], 422);
            }

            if ($request->filled('institute')) {
                $query->where('institute_name', $request->institute);
            }

            $service = new \App\Services\Transcript226Service();

            $perPage = max(1, min(100, (int) $request->get('per_page', 10)));
            $page = max(1, (int) $request->get('page', 1));
            $paged = $query->orderByDesc('id')->paginate($perPage, ['*'], 'page', $page);

            // 22-26 display rule: registry Document Serial No. only (§14).
            $authSvc = app(\App\Services\DocumentAuthenticationService::class);
            $authMap = $authSvc->mapForSources($paged->getCollection(), 'MI');

            $rows = $paged->getCollection()->map(function ($m) use ($tab, $service, $authSvc, $authMap) {
                $row = [
                    'id' => $m->id,
                    'institute_name' => $m->institute_name,
                    'enrollment_no' => $m->enrollment_no,
                    'student_name' => $m->student_name,
                    'course' => $m->course,
                    'status' => $m->status,
                    'document_serial_no' => $authSvc->serialFromMap($authMap, $m),
                    'issue_date' => $m->issue_date ? \Carbon\Carbon::parse($m->issue_date)->format('d-m-Y') : null,
                    'amount' => $m->amount !== null ? (float) $m->amount : null,
                    'rejection_reason' => $m->rejection_reason,
                    'requested_at' => $m->requested_at ? $m->requested_at->format('d-m-Y h:i A') : null,
                    'approved_at' => $m->approved_at ? $m->approved_at->format('d-m-Y h:i A') : null,
                ];

                // Live eligibility + fee preview for the request tab.
                if ($tab === 'request') {
                    $student = $service->studentFor($m->enrollment_no);
                    $checks = $student ? $service->eligibilityChecks($student) : null;
                    $fee = \App\Models\DocumentFee226::resolveMoiFee(false, $m->mode ?? 'normal');
                    $row['eligible'] = $checks
                        ? collect($checks)->every(fn ($c) => $c['ok'])
                        : false;
                    $row['checks'] = $checks ? array_values($checks) : null;
                    $row['fee'] = $fee;
                    $row['fee_configured'] = $fee > 0;
                    $row['has_approved_moi'] = \App\Models\Moi226::hasApprovedMoi($m->enrollment_no);
                }

                return $row;
            })->values();

            return response()->json([
                'status' => 200,
                'data' => $rows,
                'pagination' => [
                    'current_page' => $paged->currentPage(),
                    'per_page' => $paged->perPage(),
                    'total' => $paged->total(),
                    'last_page' => $paged->lastPage(),
                ],
            ]);
        } catch (\Exception $e) {
            return response()->json(['status' => 500, 'message' => 'Error: ' . $e->getMessage()], 500);
        }
    }

    /**
     * Approve an MOI request — eligibility + fee + wallet checked, then the
     * MOI number, serial and barcode are minted and the row is finalized.
     */
    public function Approve226Moi(Request $request)
    {
        $request->validate([
            'id' => 'required|integer',
            'issue_date' => 'nullable|string',
        ]);

        // Date of issue the admin picked in the approve modal (dd/mm/yyyy).
        $issueDate = $this->resolveApprovalIssueDate($request);
        if ($issueDate === null) {
            return response()->json(['status' => 422, 'message' => 'Please enter a valid date of issue (dd/mm/yyyy).'], 422);
        }

        try {
            $moi = \App\Models\Moi226::findOrFail($request->id);

            if ($moi->status !== \App\Models\Moi226::STATUS_REQUEST) {
                return response()->json(['status' => 422, 'message' => 'This MOI request is not awaiting approval.'], 422);
            }

            if (\App\Models\Moi226::hasApprovedMoi($moi->enrollment_no)) {
                return response()->json(['status' => 422, 'message' => 'An MOI is already approved for this student.'], 422);
            }

            $service = new \App\Services\Transcript226Service();
            $student = $service->studentFor($moi->enrollment_no);
            if (!$student) {
                return response()->json(['status' => 422, 'message' => '22-26 student not found for this enrollment.'], 422);
            }

            $checks = $service->eligibilityChecks($student);
            $failing = array_values(array_filter($checks, fn ($c) => !$c['ok']));
            if (count($failing) > 0) {
                $labels = array_map(fn ($c) => $c['label'] . ': ' . $c['message'], $failing);
                return response()->json(['status' => 'not_eligible', 'message' => 'Cannot approve — ' . implode(' | ', $labels)], 422);
            }

            $fee = \App\Models\DocumentFee226::resolveMoiFee(false, $moi->mode ?? 'normal');
            if ($fee <= 0) {
                return response()->json(['status' => 'fee_not_configured', 'message' => 'MOI fee is not configured in the 22-26 Document Fee screen. Set it first.'], 422);
            }

            $institute = \App\Models\AddInstitute::find($moi->institute_id);
            if (!$institute) {
                return response()->json(['status' => 422, 'message' => 'Institute not found for this request.'], 422);
            }

            $walletService = new \App\Services\WalletService();
            if (!$walletService->hasSufficientBalance($institute->id, $fee)) {
                $currentBalance = $walletService->getOrCreateWallet($institute->id)->balance;
                return response()->json([
                    'status' => 'insufficient_wallet',
                    'message' => "Institute wallet has insufficient balance. Current: Rs {$currentBalance}, Required: Rs {$fee}. Please top-up first.",
                ], 422);
            }

            try {
                $txn = $walletService->debit(
                    $institute->id,
                    $fee,
                    'student_226_moi',
                    $moi->enrollment_no,
                    'admin',
                    Auth::guard('admin')->id(),
                    '22-26 MOI fee for ' . $moi->student_name . ' (' . $moi->enrollment_no . ')',
                    $moi->mode ?? 'normal'
                );
            } catch (\App\Exceptions\InsufficientWalletBalanceException $e) {
                $currentBalance = $walletService->getOrCreateWallet($institute->id)->balance;
                return response()->json([
                    'status' => 'insufficient_wallet',
                    'message' => "Institute wallet has insufficient balance. Current: Rs {$currentBalance}, Required: Rs {$fee}. Approval was not saved.",
                ], 422);
            }

            // Unique MOI number: RAHSC/MOI/{approval year}/5 random digits.
            do {
                $moiNo = 'RAHSC/MOI/' . date('Y') . '/' . str_pad((string) random_int(0, 99999), 5, '0', STR_PAD_LEFT);
            } while (\App\Models\Moi226::where('moi_no', $moiNo)->exists());

            // Site-wide-unique serial + barcode (same discipline as every document).
            $pair = \App\Services\UniqueDocumentNumberService::generatePair();

            $moi->status = \App\Models\Moi226::STATUS_APPROVED;
            $moi->amount = $fee;
            $moi->wallet_txn_id = $txn->id;
            $moi->moi_no = $moiNo;
            $moi->serial_no = $pair[0];
            $moi->barcode = $pair[1];
            $moi->issue_date = $issueDate;
            $moi->approved_at = now();
            $moi->rejection_reason = null;
            $moi->save();

            // Document Authentication: mint the public Auth No. for this new MOI.
            $docAuth = $this->registerDocumentAuth($moi, '22_26', 'MI');

            return response()->json([
                'status' => 200,
                'message' => 'MOI request approved. Fee Rs ' . number_format($fee, 2) . ' debited from the institute wallet. Serial No: ' . ($docAuth?->document_serial_no ?: '—'),
            ]);
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return response()->json(['status' => 404, 'message' => 'MOI request not found.'], 404);
        } catch (\Exception $e) {
            return response()->json(['status' => 500, 'message' => 'Error: ' . $e->getMessage()], 500);
        }
    }

    /**
     * Reject an MOI request with a reason (visible to the institute).
     */
    public function Reject226Moi(Request $request)
    {
        $request->validate([
            'id' => 'required|integer',
            'reason' => 'required|string|max:500',
        ]);

        try {
            $moi = \App\Models\Moi226::findOrFail($request->id);

            if ($moi->status !== \App\Models\Moi226::STATUS_REQUEST) {
                return response()->json(['status' => 422, 'message' => 'Only pending MOI requests can be rejected.'], 422);
            }

            $moi->status = \App\Models\Moi226::STATUS_REJECTED;
            $moi->rejection_reason = $request->reason;
            $moi->save();

            return response()->json(['status' => 200, 'message' => 'MOI request rejected.']);
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return response()->json(['status' => 404, 'message' => 'MOI request not found.'], 404);
        } catch (\Exception $e) {
            return response()->json(['status' => 500, 'message' => 'Error: ' . $e->getMessage()], 500);
        }
    }

    /**
     * Admin views the approved MOI document.
     */
    public function View226Moi($moiId)
    {
        $moi = \App\Models\Moi226::where('id', $moiId)
            ->where('status', \App\Models\Moi226::STATUS_APPROVED)
            ->firstOrFail();

        return view('institute.226-moi-view', ['moi' => $moi]);
    }

    // ═══════════════════════════════════════════════════════════════════════
    // STUDENT 22-26 — MIGRATION CARD
    // Same eligibility and simplified flow as the LOR/MOI: institute sends a
    // request → admin approves (eligibility + wallet debit) → institute views
    // the approved Migration Card. No hours stage.
    // ═══════════════════════════════════════════════════════════════════════

    /**
     * Admin Migration Card lists per tab (request / approved), paginated, with
     * institute filter and live eligibility + fee preview on the request tab.
     */
    public function Fetch226Migration(Request $request)
    {
        try {
            $tab = $request->get('tab', 'request');

            $query = \App\Models\Migration226::query();
            if ($tab === 'request') {
                $query->where('status', \App\Models\Migration226::STATUS_REQUEST);
            } elseif ($tab === 'approved') {
                $query->where('status', \App\Models\Migration226::STATUS_APPROVED);
            } else {
                return response()->json(['status' => 422, 'message' => 'Invalid tab.'], 422);
            }

            if ($request->filled('institute')) {
                $query->where('institute_name', $request->institute);
            }

            $service = new \App\Services\Transcript226Service();

            $perPage = max(1, min(100, (int) $request->get('per_page', 10)));
            $page = max(1, (int) $request->get('page', 1));
            $paged = $query->orderByDesc('id')->paginate($perPage, ['*'], 'page', $page);

            // 22-26 display rule: registry Document Serial No. only (§14).
            $authSvc = app(\App\Services\DocumentAuthenticationService::class);
            $authMap = $authSvc->mapForSources($paged->getCollection(), 'MG');

            $rows = $paged->getCollection()->map(function ($m) use ($tab, $service, $authSvc, $authMap) {
                $row = [
                    'id' => $m->id,
                    'institute_name' => $m->institute_name,
                    'enrollment_no' => $m->enrollment_no,
                    'student_name' => $m->student_name,
                    'course' => $m->course,
                    'status' => $m->status,
                    'document_serial_no' => $authSvc->serialFromMap($authMap, $m),
                    'issue_date' => $m->issue_date ? \Carbon\Carbon::parse($m->issue_date)->format('d-m-Y') : null,
                    'amount' => $m->amount !== null ? (float) $m->amount : null,
                    'rejection_reason' => $m->rejection_reason,
                    'requested_at' => $m->requested_at ? $m->requested_at->format('d-m-Y h:i A') : null,
                    'approved_at' => $m->approved_at ? $m->approved_at->format('d-m-Y h:i A') : null,
                ];

                // Live eligibility + fee preview for the request tab.
                if ($tab === 'request') {
                    $student = $service->studentFor($m->enrollment_no);
                    $checks = $student ? $service->eligibilityChecks($student) : null;
                    $fee = \App\Models\DocumentFee226::resolveMigrationFee(false, $m->mode ?? 'normal');
                    $row['eligible'] = $checks
                        ? collect($checks)->every(fn ($c) => $c['ok'])
                        : false;
                    $row['checks'] = $checks ? array_values($checks) : null;
                    $row['fee'] = $fee;
                    $row['fee_configured'] = $fee > 0;
                    $row['has_approved_migration'] = \App\Models\Migration226::hasApprovedMigration($m->enrollment_no);
                }

                return $row;
            })->values();

            return response()->json([
                'status' => 200,
                'data' => $rows,
                'pagination' => [
                    'current_page' => $paged->currentPage(),
                    'per_page' => $paged->perPage(),
                    'total' => $paged->total(),
                    'last_page' => $paged->lastPage(),
                ],
            ]);
        } catch (\Exception $e) {
            return response()->json(['status' => 500, 'message' => 'Error: ' . $e->getMessage()], 500);
        }
    }

    /**
     * Approve a Migration Card request — eligibility + fee + wallet checked,
     * then the migration number, serial and barcode are minted.
     */
    public function Approve226Migration(Request $request)
    {
        $request->validate([
            'id' => 'required|integer',
            'issue_date' => 'nullable|string',
        ]);

        // Date of issue the admin picked in the approve modal (dd/mm/yyyy).
        $issueDate = $this->resolveApprovalIssueDate($request);
        if ($issueDate === null) {
            return response()->json(['status' => 422, 'message' => 'Please enter a valid date of issue (dd/mm/yyyy).'], 422);
        }

        try {
            $migration = \App\Models\Migration226::findOrFail($request->id);

            if ($migration->status !== \App\Models\Migration226::STATUS_REQUEST) {
                return response()->json(['status' => 422, 'message' => 'This Migration Card request is not awaiting approval.'], 422);
            }

            if (\App\Models\Migration226::hasApprovedMigration($migration->enrollment_no)) {
                return response()->json(['status' => 422, 'message' => 'A Migration Card is already approved for this student.'], 422);
            }

            $service = new \App\Services\Transcript226Service();
            $student = $service->studentFor($migration->enrollment_no);
            if (!$student) {
                return response()->json(['status' => 422, 'message' => '22-26 student not found for this enrollment.'], 422);
            }

            $checks = $service->eligibilityChecks($student);
            $failing = array_values(array_filter($checks, fn ($c) => !$c['ok']));
            if (count($failing) > 0) {
                $labels = array_map(fn ($c) => $c['label'] . ': ' . $c['message'], $failing);
                return response()->json(['status' => 'not_eligible', 'message' => 'Cannot approve — ' . implode(' | ', $labels)], 422);
            }

            $fee = \App\Models\DocumentFee226::resolveMigrationFee(false, $migration->mode ?? 'normal');
            if ($fee <= 0) {
                return response()->json(['status' => 'fee_not_configured', 'message' => 'Migration fee is not configured in the 22-26 Document Fee screen. Set it first.'], 422);
            }

            $institute = \App\Models\AddInstitute::find($migration->institute_id);
            if (!$institute) {
                return response()->json(['status' => 422, 'message' => 'Institute not found for this request.'], 422);
            }

            $walletService = new \App\Services\WalletService();
            if (!$walletService->hasSufficientBalance($institute->id, $fee)) {
                $currentBalance = $walletService->getOrCreateWallet($institute->id)->balance;
                return response()->json([
                    'status' => 'insufficient_wallet',
                    'message' => "Institute wallet has insufficient balance. Current: Rs {$currentBalance}, Required: Rs {$fee}. Please top-up first.",
                ], 422);
            }

            try {
                $txn = $walletService->debit(
                    $institute->id,
                    $fee,
                    'student_226_migration',
                    $migration->enrollment_no,
                    'admin',
                    Auth::guard('admin')->id(),
                    '22-26 Migration Card fee for ' . $migration->student_name . ' (' . $migration->enrollment_no . ')',
                    $migration->mode ?? 'normal'
                );
            } catch (\App\Exceptions\InsufficientWalletBalanceException $e) {
                $currentBalance = $walletService->getOrCreateWallet($institute->id)->balance;
                return response()->json([
                    'status' => 'insufficient_wallet',
                    'message' => "Institute wallet has insufficient balance. Current: Rs {$currentBalance}, Required: Rs {$fee}. Approval was not saved.",
                ], 422);
            }

            // Unique migration number: RAHSC/MIG/{approval year}/5 random digits.
            do {
                $migrationNo = 'RAHSC/MIG/' . date('Y') . '/' . str_pad((string) random_int(0, 99999), 5, '0', STR_PAD_LEFT);
            } while (\App\Models\Migration226::where('migration_no', $migrationNo)->exists());

            // Site-wide-unique serial + barcode (same discipline as every document).
            $pair = \App\Services\UniqueDocumentNumberService::generatePair();

            $migration->status = \App\Models\Migration226::STATUS_APPROVED;
            $migration->amount = $fee;
            $migration->wallet_txn_id = $txn->id;
            $migration->migration_no = $migrationNo;
            $migration->serial_no = $pair[0];
            $migration->barcode = $pair[1];
            $migration->issue_date = $issueDate;
            $migration->approved_at = now();
            $migration->rejection_reason = null;
            $migration->save();

            // Document Authentication: mint the public Auth No. for this new Migration Card.
            $docAuth = $this->registerDocumentAuth($migration, '22_26', 'MG');

            return response()->json([
                'status' => 200,
                'message' => 'Migration Card request approved. Fee Rs ' . number_format($fee, 2) . ' debited from the institute wallet. Serial No: ' . ($docAuth?->document_serial_no ?: '—'),
            ]);
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return response()->json(['status' => 404, 'message' => 'Migration Card request not found.'], 404);
        } catch (\Exception $e) {
            return response()->json(['status' => 500, 'message' => 'Error: ' . $e->getMessage()], 500);
        }
    }

    /**
     * Reject a Migration Card request with a reason (visible to the institute).
     */
    public function Reject226Migration(Request $request)
    {
        $request->validate([
            'id' => 'required|integer',
            'reason' => 'required|string|max:500',
        ]);

        try {
            $migration = \App\Models\Migration226::findOrFail($request->id);

            if ($migration->status !== \App\Models\Migration226::STATUS_REQUEST) {
                return response()->json(['status' => 422, 'message' => 'Only pending Migration Card requests can be rejected.'], 422);
            }

            $migration->status = \App\Models\Migration226::STATUS_REJECTED;
            $migration->rejection_reason = $request->reason;
            $migration->save();

            return response()->json(['status' => 200, 'message' => 'Migration Card request rejected.']);
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return response()->json(['status' => 404, 'message' => 'Migration Card request not found.'], 404);
        } catch (\Exception $e) {
            return response()->json(['status' => 500, 'message' => 'Error: ' . $e->getMessage()], 500);
        }
    }

    /**
     * Admin views the approved Migration Card document.
     */
    public function View226Migration($migrationId)
    {
        $migration = \App\Models\Migration226::where('id', $migrationId)
            ->where('status', \App\Models\Migration226::STATUS_APPROVED)
            ->firstOrFail();

        return view('institute.226-migration-view', ['migration' => $migration]);
    }

    // ═══════════════════════════════════════════════════════════════════════
    // STUDENT 22-26 — CONSOLIDATED MARKSHEET
    // Same eligibility and simplified flow as the LOR/MOI: institute sends a
    // request → admin approves (eligibility + wallet debit) → institute views
    // the approved Consolidated Marksheet. One sheet combining every approved
    // year's marks. No hours stage.
    // ═══════════════════════════════════════════════════════════════════════

    /**
     * Admin Consolidated Marksheet lists per tab (request / approved),
     * paginated, with institute filter and live eligibility + fee preview on
     * the request tab.
     */
    public function Fetch226Consolidated(Request $request)
    {
        try {
            $tab = $request->get('tab', 'request');

            $query = \App\Models\ConsolidatedMarksheet226::query();
            if ($tab === 'request') {
                $query->where('status', \App\Models\ConsolidatedMarksheet226::STATUS_REQUEST);
            } elseif ($tab === 'approved') {
                $query->where('status', \App\Models\ConsolidatedMarksheet226::STATUS_APPROVED);
            } else {
                return response()->json(['status' => 422, 'message' => 'Invalid tab.'], 422);
            }

            if ($request->filled('institute')) {
                $query->where('institute_name', $request->institute);
            }

            $service = new \App\Services\Transcript226Service();

            $perPage = max(1, min(100, (int) $request->get('per_page', 10)));
            $page = max(1, (int) $request->get('page', 1));
            $paged = $query->orderByDesc('id')->paginate($perPage, ['*'], 'page', $page);

            // 22-26 display rule: registry Document Serial No. only (§14).
            $authSvc = app(\App\Services\DocumentAuthenticationService::class);
            $authMap = $authSvc->mapForSources($paged->getCollection(), 'CM');

            $rows = $paged->getCollection()->map(function ($m) use ($tab, $service, $authSvc, $authMap) {
                $row = [
                    'id' => $m->id,
                    'institute_name' => $m->institute_name,
                    'enrollment_no' => $m->enrollment_no,
                    'student_name' => $m->student_name,
                    'course' => $m->course,
                    'status' => $m->status,
                    'document_serial_no' => $authSvc->serialFromMap($authMap, $m),
                    'issue_date' => $m->issue_date ? \Carbon\Carbon::parse($m->issue_date)->format('d-m-Y') : null,
                    'amount' => $m->amount !== null ? (float) $m->amount : null,
                    'rejection_reason' => $m->rejection_reason,
                    'requested_at' => $m->requested_at ? $m->requested_at->format('d-m-Y h:i A') : null,
                    'approved_at' => $m->approved_at ? $m->approved_at->format('d-m-Y h:i A') : null,
                ];

                // Live eligibility + fee preview for the request tab.
                if ($tab === 'request') {
                    $student = $service->studentFor($m->enrollment_no);
                    $checks = $student ? $service->eligibilityChecks($student) : null;
                    $fee = \App\Models\DocumentFee226::resolveConsolidatedFee(false, $m->mode ?? 'normal');
                    $row['eligible'] = $checks
                        ? collect($checks)->every(fn ($c) => $c['ok'])
                        : false;
                    $row['checks'] = $checks ? array_values($checks) : null;
                    $row['fee'] = $fee;
                    $row['fee_configured'] = $fee > 0;
                    $row['has_approved_consolidated'] = \App\Models\ConsolidatedMarksheet226::hasApprovedConsolidated($m->enrollment_no);
                }

                return $row;
            })->values();

            return response()->json([
                'status' => 200,
                'data' => $rows,
                'pagination' => [
                    'current_page' => $paged->currentPage(),
                    'per_page' => $paged->perPage(),
                    'total' => $paged->total(),
                    'last_page' => $paged->lastPage(),
                ],
            ]);
        } catch (\Exception $e) {
            return response()->json(['status' => 500, 'message' => 'Error: ' . $e->getMessage()], 500);
        }
    }

    /**
     * Approve a Consolidated Marksheet request — eligibility + fee + wallet
     * checked, then the consolidated number, serial and barcode are minted and
     * the approved years are frozen onto the row.
     */
    public function Approve226Consolidated(Request $request)
    {
        $request->validate([
            'id' => 'required|integer',
            'issue_date' => 'nullable|string',
        ]);

        // Date of issue the admin picked in the approve modal (dd/mm/yyyy).
        $issueDate = $this->resolveApprovalIssueDate($request);
        if ($issueDate === null) {
            return response()->json(['status' => 422, 'message' => 'Please enter a valid date of issue (dd/mm/yyyy).'], 422);
        }

        try {
            $consolidated = \App\Models\ConsolidatedMarksheet226::findOrFail($request->id);

            if ($consolidated->status !== \App\Models\ConsolidatedMarksheet226::STATUS_REQUEST) {
                return response()->json(['status' => 422, 'message' => 'This Consolidated Marksheet request is not awaiting approval.'], 422);
            }

            if (\App\Models\ConsolidatedMarksheet226::hasApprovedConsolidated($consolidated->enrollment_no)) {
                return response()->json(['status' => 422, 'message' => 'A Consolidated Marksheet is already approved for this student.'], 422);
            }

            $service = new \App\Services\Transcript226Service();
            $student = $service->studentFor($consolidated->enrollment_no);
            if (!$student) {
                return response()->json(['status' => 422, 'message' => '22-26 student not found for this enrollment.'], 422);
            }

            $checks = $service->eligibilityChecks($student);
            $failing = array_values(array_filter($checks, fn ($c) => !$c['ok']));
            if (count($failing) > 0) {
                $labels = array_map(fn ($c) => $c['label'] . ': ' . $c['message'], $failing);
                return response()->json(['status' => 'not_eligible', 'message' => 'Cannot approve — ' . implode(' | ', $labels)], 422);
            }

            $fee = \App\Models\DocumentFee226::resolveConsolidatedFee(false, $consolidated->mode ?? 'normal');
            if ($fee <= 0) {
                return response()->json(['status' => 'fee_not_configured', 'message' => 'Consolidated Marksheet fee is not configured in the 22-26 Document Fee screen. Set it first.'], 422);
            }

            $institute = \App\Models\AddInstitute::find($consolidated->institute_id);
            if (!$institute) {
                return response()->json(['status' => 422, 'message' => 'Institute not found for this request.'], 422);
            }

            $walletService = new \App\Services\WalletService();
            if (!$walletService->hasSufficientBalance($institute->id, $fee)) {
                $currentBalance = $walletService->getOrCreateWallet($institute->id)->balance;
                return response()->json([
                    'status' => 'insufficient_wallet',
                    'message' => "Institute wallet has insufficient balance. Current: Rs {$currentBalance}, Required: Rs {$fee}. Please top-up first.",
                ], 422);
            }

            try {
                $txn = $walletService->debit(
                    $institute->id,
                    $fee,
                    'student_226_consolidated',
                    $consolidated->enrollment_no,
                    'admin',
                    Auth::guard('admin')->id(),
                    '22-26 Consolidated Marksheet fee for ' . $consolidated->student_name . ' (' . $consolidated->enrollment_no . ')',
                    $consolidated->mode ?? 'normal'
                );
            } catch (\App\Exceptions\InsufficientWalletBalanceException $e) {
                $currentBalance = $walletService->getOrCreateWallet($institute->id)->balance;
                return response()->json([
                    'status' => 'insufficient_wallet',
                    'message' => "Institute wallet has insufficient balance. Current: Rs {$currentBalance}, Required: Rs {$fee}. Approval was not saved.",
                ], 422);
            }

            // Unique consolidated number: RAHSC/CM/{approval year}/5 random digits.
            do {
                $consolidatedNo = 'RAHSC/CM/' . date('Y') . '/' . str_pad((string) random_int(0, 99999), 5, '0', STR_PAD_LEFT);
            } while (\App\Models\ConsolidatedMarksheet226::where('consolidated_no', $consolidatedNo)->exists());

            // Site-wide-unique serial + barcode (same discipline as every document).
            $pair = \App\Services\UniqueDocumentNumberService::generatePair();

            // Freeze the approved years at approval time.
            $years = $service->approvedSemesterYears($student);

            $consolidated->status = \App\Models\ConsolidatedMarksheet226::STATUS_APPROVED;
            $consolidated->amount = $fee;
            $consolidated->wallet_txn_id = $txn->id;
            $consolidated->consolidated_no = $consolidatedNo;
            $consolidated->years = $years;
            $consolidated->serial_no = $pair[0];
            $consolidated->barcode = $pair[1];
            $consolidated->issue_date = $issueDate;
            $consolidated->approved_at = now();
            $consolidated->rejection_reason = null;
            $consolidated->save();

            // Document Authentication: mint the public Auth No. for this new Consolidated Marksheet.
            $docAuth = $this->registerDocumentAuth($consolidated, '22_26', 'CM');

            return response()->json([
                'status' => 200,
                'message' => 'Consolidated Marksheet request approved. Fee Rs ' . number_format($fee, 2) . ' debited from the institute wallet. Serial No: ' . ($docAuth?->document_serial_no ?: '—'),
            ]);
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return response()->json(['status' => 404, 'message' => 'Consolidated Marksheet request not found.'], 404);
        } catch (\Exception $e) {
            return response()->json(['status' => 500, 'message' => 'Error: ' . $e->getMessage()], 500);
        }
    }

    /**
     * Reject a Consolidated Marksheet request with a reason (visible to the institute).
     */
    public function Reject226Consolidated(Request $request)
    {
        $request->validate([
            'id' => 'required|integer',
            'reason' => 'required|string|max:500',
        ]);

        try {
            $consolidated = \App\Models\ConsolidatedMarksheet226::findOrFail($request->id);

            if ($consolidated->status !== \App\Models\ConsolidatedMarksheet226::STATUS_REQUEST) {
                return response()->json(['status' => 422, 'message' => 'Only pending Consolidated Marksheet requests can be rejected.'], 422);
            }

            $consolidated->status = \App\Models\ConsolidatedMarksheet226::STATUS_REJECTED;
            $consolidated->rejection_reason = $request->reason;
            $consolidated->save();

            return response()->json(['status' => 200, 'message' => 'Consolidated Marksheet request rejected.']);
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return response()->json(['status' => 404, 'message' => 'Consolidated Marksheet request not found.'], 404);
        } catch (\Exception $e) {
            return response()->json(['status' => 500, 'message' => 'Error: ' . $e->getMessage()], 500);
        }
    }

    /**
     * Admin views the approved Consolidated Marksheet document.
     */
    public function View226Consolidated($consolidatedId)
    {
        $consolidated = \App\Models\ConsolidatedMarksheet226::where('id', $consolidatedId)
            ->where('status', \App\Models\ConsolidatedMarksheet226::STATUS_APPROVED)
            ->firstOrFail();

        // Admin panel prints the sheet on the official GAHSC design; the
        // institute side keeps its own (institute.226-consolidated-view).
        return view('admindashboard.documents.consolidated-view', [
            'consolidated' => $consolidated,
            'section' => '22_26',
        ]);
    }

    // ═══════════════════════════════════════════════════════════════════════
    // STUDENT 22-26 — DUPLICATE DOCUMENTS
    // Same flow as the old-student duplicate: institute applies → admin
    // approves (eligibility re-check + wallet debit + per-document date of
    // issue + unique duplicate number per copy).
    // ═══════════════════════════════════════════════════════════════════════

    /**
     * Admin 22-26 duplicate lists: pending / approved tabs + institute filter.
     */
    public function Fetch226Duplicates(Request $request)
    {
        try {
            $tab = $request->get('tab', 'pending');
            $query = \App\Models\Duplicate226Application::with('documents');
            if ($tab === 'pending') {
                $query->where('status', \App\Models\Duplicate226Application::STATUS_REQUEST);
            } elseif ($tab === 'approved') {
                $query->where('status', \App\Models\Duplicate226Application::STATUS_APPROVED);
            } else {
                return response()->json(['status' => 422, 'message' => 'Invalid tab.'], 422);
            }

            if ($request->filled('institute')) {
                $query->where('institute_name', $request->institute);
            }

            $perPage = max(1, min(100, (int) $request->get('per_page', 10)));
            $page = max(1, (int) $request->get('page', 1));
            $paged = $query->orderByDesc('id')->paginate($perPage, ['*'], 'page', $page);

            // 22-26 duplicate display rule: each copy prints its own DP Document
            // Serial No. from the registry, never the legacy duplicate_no (§14).
            $authSvc = app(\App\Services\DocumentAuthenticationService::class);
            $authMap = $authSvc->mapForSources($paged->getCollection()->flatMap->documents, 'DP');

            $rows = $paged->getCollection()->map(function ($app) use ($authSvc, $authMap) {
                $docs = $app->documents->map(function ($d) use ($authSvc, $authMap) {
                    $certKey = \App\Models\Duplicate226Document::certKeyFor($d->doc_type);
                    return [
                        'id' => $d->id,
                        'doc_type' => $d->doc_type,
                        'label' => $d->doc_type === 'marksheet'
                            ? 'Marksheet (' . ($d->doc_label ?: 'Semester') . ')'
                            : ($certKey !== null
                                ? \App\Models\Cert226::cfg($certKey)['label']
                                : ucfirst($d->doc_type)),
                        'mode' => $d->mode ?? 'normal',
                        'fee' => (float) $d->fee,
                        'date_of_issue' => $d->date_of_issue ? $d->date_of_issue->format('d-m-Y') : null,
                        'document_serial_no' => $authSvc->serialFromMap($authMap, $d),
                    ];
                })->values();
                return [
                    'id' => $app->id,
                    'enrollment_no' => $app->enrollment_no,
                    'student_name' => $app->student_name,
                    'institute_name' => $app->institute_name,
                    'course' => $app->course,
                    'status' => $app->status,
                    'total_amount' => $app->total_amount !== null ? (float) $app->total_amount : null,
                    'rejection_reason' => $app->rejection_reason,
                    'requested_at' => $app->requested_at ? $app->requested_at->format('d-m-Y h:i A') : null,
                    'approved_at' => $app->approved_at ? $app->approved_at->format('d-m-Y h:i A') : null,
                    'documents' => $docs,
                ];
            })->values();

            return response()->json([
                'status' => 200,
                'data' => $rows,
                'pagination' => [
                    'current_page' => $paged->currentPage(),
                    'per_page' => $paged->perPage(),
                    'total' => $paged->total(),
                    'last_page' => $paged->lastPage(),
                ],
            ]);
        } catch (\Exception $e) {
            return response()->json(['status' => 500, 'message' => 'Error: ' . $e->getMessage()], 500);
        }
    }

    /**
     * Approve a 22-26 duplicate application: re-check eligibility per document,
     * check + debit the institute wallet, stamp every document with its own
     * date of issue + unique duplicate number, then mark approved.
     */
    public function Approve226Duplicate(Request $request)
    {
        $request->validate([
            'id' => 'required|integer',
            'dates' => 'required|array|min:1',
            'dates.*' => 'required|date_format:d/m/Y',
        ]);

        try {
            $app = \App\Models\Duplicate226Application::with('documents')
                ->findOrFail($request->id);

            if ($app->status !== \App\Models\Duplicate226Application::STATUS_REQUEST) {
                return response()->json(['status' => 422, 'message' => 'This application is not awaiting approval.'], 422);
            }

            // 1. Re-check eligibility per requested document.
            $service = new \App\Services\Duplicate226Service();
            $notEligible = $service->validateApplication($app);
            if ($notEligible) {
                return response()->json(['status' => 422, 'message' => 'Cannot approve: ' . $notEligible], 422);
            }

            // 2. Wallet balance + debit of the total fee.
            $total = (float) $app->total_amount;
            $institute = \App\Models\AddInstitute::find($app->institute_id);
            if (!$institute) {
                return response()->json(['status' => 422, 'message' => 'Institute not found for this application.'], 422);
            }
            $walletService = new \App\Services\WalletService();
            if (!$walletService->hasSufficientBalance($institute->id, $total)) {
                $balance = $walletService->getOrCreateWallet($institute->id)->balance;
                return response()->json([
                    'status' => 'insufficient_wallet',
                    'message' => "Institute wallet has insufficient balance. Current: Rs {$balance}, Required: Rs {$total}. Please top-up first.",
                ], 422);
            }
            try {
                $txn = $walletService->debit(
                    $institute->id,
                    $total,
                    'student_226_duplicate',
                    $app->enrollment_no,
                    'admin',
                    Auth::guard('admin')->id(),
                    '22-26 duplicate document fee for ' . $app->student_name . ' (' . $app->enrollment_no . ')',
                    $app->mode ?? 'normal'
                );
            } catch (\App\Exceptions\InsufficientWalletBalanceException $e) {
                $balance = $walletService->getOrCreateWallet($institute->id)->balance;
                return response()->json([
                    'status' => 'insufficient_wallet',
                    'message' => "Institute wallet has insufficient balance. Current: Rs {$balance}, Required: Rs {$total}.",
                ], 422);
            }

            // 3. Date of issue per individual document + unique duplicate number.
            $dates = (array) $request->dates;
            foreach ($app->documents as $doc) {
                $date = isset($dates[$doc->id]) ? $dates[$doc->id] : null;
                if (!$date) {
                    return response()->json(['status' => 422, 'message' => 'Date of issue is required for every requested document.'], 422);
                }
                $issueDate = \Carbon\Carbon::createFromFormat('d/m/Y', $date);
                $doc->date_of_issue = $issueDate->format('Y-m-d');

                $doc->duplicate_no = $service->generateDuplicateNo(
                    $doc->doc_type,
                    (int) $issueDate->format('Y'),
                    $app->enrollment_no,
                );
                $doc->save();
            }

            $app->status = \App\Models\Duplicate226Application::STATUS_APPROVED;
            $this->registerDuplicateAuth($app);
            $app->wallet_txn_id = $txn->id;
            $app->rejection_reason = null;
            $app->approved_at = now();
            $app->save();

            return response()->json([
                'status' => 200,
                'message' => 'Duplicate application approved. Fee Rs ' . number_format($total, 2) . ' debited from the institute wallet.',
            ]);
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return response()->json(['status' => 404, 'message' => 'Application not found.'], 404);
        } catch (\Illuminate\Validation\ValidationException $e) {
            throw $e;
        } catch (\Exception $e) {
            return response()->json(['status' => 500, 'message' => 'Error: ' . $e->getMessage()], 500);
        }
    }

    /**
     * Reject a 22-26 duplicate application with a reason.
     */
    public function Reject226Duplicate(Request $request)
    {
        $request->validate(['id' => 'required|integer', 'reason' => 'required|string']);
        try {
            $app = \App\Models\Duplicate226Application::findOrFail($request->id);
            if ($app->status !== \App\Models\Duplicate226Application::STATUS_REQUEST) {
                return response()->json(['status' => 422, 'message' => 'This application is not awaiting approval.'], 422);
            }
            $app->status = \App\Models\Duplicate226Application::STATUS_REJECTED;
            $app->rejection_reason = trim($request->reason);
            $app->save();
            return response()->json(['status' => 200, 'message' => 'Application rejected.']);
        } catch (\Exception $e) {
            return response()->json(['status' => 500, 'message' => 'Error: ' . $e->getMessage()], 500);
        }
    }

    /**
     * Admin view of an approved 22-26 duplicate document page.
     */
    public function AdminView226Duplicate($dupId)
    {
        $doc = \App\Models\Duplicate226Document::with('application')->findOrFail($dupId);
        if ($doc->application->status !== \App\Models\Duplicate226Application::STATUS_APPROVED) {
            abort(404, 'Duplicate not approved.');
        }

        // Print the DUPLICATE's own DP Authentication No. (shared registry row)
        // so the rendered page shows the DP code, not the original's.
        \Illuminate\Support\Facades\View::share(
            'authOverride',
            app(\App\Services\DocumentAuthenticationService::class)->forSource($doc->getTable(), (int) $doc->getKey(), 'DP')
        );

        $svc = new \App\Services\Duplicate226Service();

        if ($doc->doc_type === \App\Models\Duplicate226Document::TYPE_TRANSCRIPT) {
            $transcript = \App\Models\OldTranscript::with('subjects')
                ->where('section', '22_26')
                ->where('status', \App\Models\OldTranscript::STATUS_APPROVED)
                ->findOrFail($doc->source_id);
            $data = (new \App\Services\Transcript226Service())->buildTranscriptViewData($transcript, $doc);
            return view('admindashboard.student-226-transcript', $data);
        }

        if ($doc->doc_type === \App\Models\Duplicate226Document::TYPE_MARKSHEET) {
            $data = $svc->marksheetFrontData((int) $doc->source_id, $doc);
            return view('admindashboard.226-marksheet-front', $data);
        }

        if ($doc->doc_type === \App\Models\Duplicate226Document::TYPE_CERTIFICATE) {
            $data = $svc->certificateData($doc->application->enrollment_no, $doc);
            return view('admindashboard.226-institute-certificate', $data);
        }

        // Six certificate documents — the SAME official sheet the admin original
        // prints on, duplicate-stamped: a copy keeps the original's design (the
        // LOR / MOI rule), changing only its band and its own DP registry row.
        if (($certKey = \App\Models\Duplicate226Document::certKeyFor($doc->doc_type)) !== null) {
            $data = $svc->certDuplicateViewData($doc);
            $data['section'] = '22_26';
            return view('admindashboard.documents.cert-view', $data);
        }

        // Subject-wise attendance record — same official sheet as the original
        // admin document, stamped as a duplicate.
        if ($doc->doc_type === 'attendance_record') {
            $record = \App\Models\AttendanceRecord::with('subjects')
                ->where('section', '22_26')
                ->findOrFail($doc->source_id);
            $data = (new \App\Services\AttendanceRecordService())->buildViewData($record);
            $data['dupDoc'] = $doc;
            return view('admindashboard.documents.attendance-record-view', $data);
        }

        // LOR / MOI / Migration — reuse the original document view (shared
        // gahsc-document partial). The DP registry row is shared as
        // $authOverride above, so the page prints the duplicate's DP code.
        if ($doc->doc_type === \App\Models\Duplicate226Document::TYPE_LOR) {
            $lor = \App\Models\Lor226::findOrFail($doc->source_id);
            return view('institute.226-lor-view', ['lor' => $lor, 'dupDoc' => $doc]);
        }
        if ($doc->doc_type === \App\Models\Duplicate226Document::TYPE_MOI) {
            $moi = \App\Models\Moi226::findOrFail($doc->source_id);
            return view('institute.226-moi-view', ['moi' => $moi, 'dupDoc' => $doc]);
        }
        if ($doc->doc_type === \App\Models\Duplicate226Document::TYPE_MIGRATION) {
            $migration = \App\Models\Migration226::findOrFail($doc->source_id);
            return view('institute.226-migration-view', ['migration' => $migration, 'dupDoc' => $doc]);
        }
        // Consolidated Marksheet — the same official sheet as the original too.
        if ($doc->doc_type === \App\Models\Duplicate226Document::TYPE_CONSOLIDATED) {
            $consolidated = \App\Models\ConsolidatedMarksheet226::findOrFail($doc->source_id);
            return view('admindashboard.documents.consolidated-view', [
                'consolidated' => $consolidated,
                'section' => '22_26',
                'dupDoc' => $doc,
            ]);
        }

        abort(404, 'Unknown duplicate document type.');
    }

    // ═══════════════════════════════════════════════════════════════════════
    // NEW STUDENT — TRANSCRIPT (admin)
    // Exact mirror of the 22-26 transcript admin flow, resolved against the
    // new-student tables. Rows live in old_transcripts with section='new'.
    // ═══════════════════════════════════════════════════════════════════════

    public function FetchNewTranscripts(Request $request)
    {
        try {
            $tab = $request->get('tab', 'request');

            $query = \App\Models\OldTranscript::query()->where('section', 'new');
            if ($tab === 'request') {
                $query->where('status', \App\Models\OldTranscript::STATUS_REQUEST);
            } elseif ($tab === 'pending') {
                $query->whereIn('status', [
                    \App\Models\OldTranscript::STATUS_PENDING,
                    \App\Models\OldTranscript::STATUS_SUBMITTED,
                ]);
            } elseif ($tab === 'approved') {
                $query->where('status', \App\Models\OldTranscript::STATUS_APPROVED);
            } else {
                return response()->json(['status' => 422, 'message' => 'Invalid tab.'], 422);
            }

            if ($request->filled('institute')) {
                $query->where('institute_name', $request->institute);
            }

            $service = new \App\Services\TranscriptNewService();

            $perPage = max(1, min(100, (int) $request->get('per_page', 10)));
            $page = max(1, (int) $request->get('page', 1));
            $paged = $query->orderByDesc('id')->paginate($perPage, ['*'], 'page', $page);

            // New-student display rule: show the registry Document Serial No.,
            // never the legacy transcript_no (docs §14).
            $authSvc = app(\App\Services\DocumentAuthenticationService::class);
            $authMap = $authSvc->mapForSources($paged->getCollection(), 'TR');

            $rows = $paged->getCollection()->map(function ($t) use ($tab, $service, $authSvc, $authMap) {
                $row = [
                    'id' => $t->id,
                    'institute_id' => $t->institute_id,
                    'institute_name' => $t->institute_name,
                    'enrollment_no' => $t->enrollment_no,
                    'student_name' => $t->student_name,
                    'course' => $t->course,
                    'status' => $t->status,
                    'document_serial_no' => $authSvc->serialFromMap($authMap, $t),
                    'issue_date' => $t->issue_date ? \Carbon\Carbon::parse($t->issue_date)->format('d-m-Y') : null,
                    'amount' => $t->amount !== null ? (float) $t->amount : null,
                    'rejection_reason' => $t->rejection_reason,
                    'requested_at' => $t->requested_at ? $t->requested_at->format('d-m-Y h:i A') : null,
                    'request_approved_at' => $t->request_approved_at ? $t->request_approved_at->format('d-m-Y h:i A') : null,
                    'hours_submitted_at' => $t->hours_submitted_at ? $t->hours_submitted_at->format('d-m-Y h:i A') : null,
                    'approved_at' => $t->approved_at ? $t->approved_at->format('d-m-Y h:i A') : null,
                    'hours_total' => $t->subjects()->count(),
                    'hours_filled' => $t->subjects()->whereNotNull('theory_hours')->whereNotNull('practical_hours')->count(),
                ];

                // Live eligibility + fee preview for the request tab.
                if ($tab === 'request' || $tab === 'pending') {
                    $student = $service->studentFor($t->enrollment_no);
                    $checks = $student ? $service->eligibilityChecks($student) : null;
                    $fee = \App\Models\DocumentFeeNew::resolveTranscriptFee(false, $t->mode ?? 'normal');
                    $row['eligible'] = $checks
                        ? collect($checks)->every(fn ($c) => $c['ok'])
                        : false;
                    $row['checks'] = $checks ? array_values($checks) : null;
                    $row['fee'] = $fee;
                    $row['fee_configured'] = $fee > 0;
                    $row['has_approved_transcript'] = \App\Models\OldTranscript::hasApprovedTranscript($t->enrollment_no, 'new');
                }

                return $row;
            })->values();

            return response()->json([
                'status' => 200,
                'data' => $rows,
                'pagination' => [
                    'current_page' => $paged->currentPage(),
                    'per_page' => $paged->perPage(),
                    'total' => $paged->total(),
                    'last_page' => $paged->lastPage(),
                ],
            ]);
        } catch (\Exception $e) {
            return response()->json(['status' => 500, 'message' => 'Error: ' . $e->getMessage()], 500);
        }
    }

    public function ApproveNewTranscriptRequest(Request $request)
    {
        $request->validate(['id' => 'required|integer']);

        try {
            $transcript = \App\Models\OldTranscript::findOrFail($request->id);

            if ($transcript->section !== 'new' || $transcript->status !== \App\Models\OldTranscript::STATUS_REQUEST) {
                return response()->json(['status' => 422, 'message' => 'This transcript request is not awaiting approval.'], 422);
            }

            if (\App\Models\OldTranscript::hasApprovedTranscript($transcript->enrollment_no, 'new')) {
                return response()->json(['status' => 422, 'message' => 'A transcript is already approved for this student (duplicates are not allowed).'], 422);
            }

            if (\App\Models\OldTranscript::where('enrollment_no', $transcript->enrollment_no)
                ->where('section', 'new')
                ->whereIn('status', [\App\Models\OldTranscript::STATUS_REQUEST, \App\Models\OldTranscript::STATUS_PENDING, \App\Models\OldTranscript::STATUS_SUBMITTED])
                ->where('id', '!=', $transcript->id)
                ->exists()) {
                return response()->json(['status' => 422, 'message' => 'Another transcript request for this student is already in progress.'], 422);
            }

            $service = new \App\Services\TranscriptNewService();
            $student = $service->studentFor($transcript->enrollment_no);
            if (!$student) {
                return response()->json(['status' => 422, 'message' => 'New student not found for this enrollment.'], 422);
            }

            $checks = $service->eligibilityChecks($student);
            $failing = array_values(array_filter($checks, fn ($c) => !$c['ok']));
            if (count($failing) > 0) {
                $labels = array_map(fn ($c) => $c['label'] . ': ' . $c['message'], $failing);
                return response()->json(['status' => 'not_eligible', 'message' => 'Cannot approve — ' . implode(' | ', $labels)], 422);
            }

            $fee = \App\Models\DocumentFeeNew::resolveTranscriptFee(false, $transcript->mode ?? 'normal');
            if ($fee <= 0) {
                return response()->json(['status' => 'fee_not_configured', 'message' => 'Transcript fee is not configured in the New Student Document Fee screen. Set it first.'], 422);
            }

            $institute = \App\Models\AddInstitute::find($transcript->institute_id);
            if (!$institute) {
                return response()->json(['status' => 422, 'message' => 'Institute not found for this request.'], 422);
            }

            $walletService = new \App\Services\WalletService();
            if (!$walletService->hasSufficientBalance($institute->id, $fee)) {
                $currentBalance = $walletService->getOrCreateWallet($institute->id)->balance;
                return response()->json([
                    'status' => 'insufficient_wallet',
                    'message' => "Institute wallet has insufficient balance. Current: Rs {$currentBalance}, Required: Rs {$fee}. Please top-up first.",
                ], 422);
            }

            try {
                $txn = $walletService->debit(
                    $institute->id,
                    $fee,
                    'student_new_transcript',
                    $transcript->enrollment_no,
                    'admin',
                    Auth::guard('admin')->id(),
                    'New student transcript fee for ' . $transcript->student_name . ' (' . $transcript->enrollment_no . ')',
                    $transcript->mode ?? 'normal'
                );
            } catch (\App\Exceptions\InsufficientWalletBalanceException $e) {
                $currentBalance = $walletService->getOrCreateWallet($institute->id)->balance;
                return response()->json([
                    'status' => 'insufficient_wallet',
                    'message' => "Institute wallet has insufficient balance. Current: Rs {$currentBalance}, Required: Rs {$fee}. Approval was not saved.",
                ], 422);
            }

            // Snapshot every approved-year subject (marks locked at approval).
            // The syllabus course hours are frozen here too — the ceiling for
            // the institute's entered attendance hours.
            $transcript->subjects()->delete();
            $codes = $service->subjectCodesFor($student);
            $courseHours = $service->syllabusHoursFor($student);
            foreach ($service->approvedSemesterYears($student) as $year) {
                foreach ($service->marksForYear($transcript->enrollment_no, $year, $codes) as $m) {
                    $ch = $courseHours[$m->subject_name] ?? null;
                    $transcript->subjects()->create([
                        'syllabus_year' => $year,
                        'subject_code' => $codes[$m->subject_name] ?? $m->subject_code,
                        'subject_name' => $m->subject_name,
                        'theory_max_marks' => $m->theory_max_marks,
                        'practical_max_marks' => $m->practical_max_marks,
                        'theory_marks' => $m->theory_marks,
                        'practical_marks' => $m->practical_marks,
                        'grade' => $m->grade,
                        'theory_hours' => null,
                        'practical_hours' => null,
                        'course_theory_hours' => is_array($ch) ? ($ch['theory'] ?: null) : null,
                        'course_practical_hours' => is_array($ch) ? ($ch['practical'] ?: null) : null,
                    ]);
                }
            }

            $transcript->status = \App\Models\OldTranscript::STATUS_PENDING;
            $transcript->amount = $fee;
            $transcript->wallet_txn_id = $txn->id;
            $transcript->request_approved_at = now();
            $transcript->rejection_reason = null;
            $transcript->save();

            return response()->json([
                'status' => 200,
                'message' => 'Transcript request approved. Fee Rs ' . number_format($fee, 2) . ' debited from the institute wallet. The institute can now enter subject hours.',
            ]);
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return response()->json(['status' => 404, 'message' => 'Transcript not found.'], 404);
        } catch (\Exception $e) {
            return response()->json(['status' => 500, 'message' => 'Error: ' . $e->getMessage()], 500);
        }
    }

    public function RejectNewTranscript(Request $request)
    {
        $request->validate([
            'id' => 'required|integer',
            'reason' => 'required|string|max:500',
        ]);

        try {
            $transcript = \App\Models\OldTranscript::findOrFail($request->id);

            if ($transcript->section !== 'new' || !in_array($transcript->status, [
                \App\Models\OldTranscript::STATUS_REQUEST,
                \App\Models\OldTranscript::STATUS_SUBMITTED,
            ], true)) {
                return response()->json(['status' => 422, 'message' => 'This transcript cannot be rejected.'], 422);
            }

            $wasSubmitted = $transcript->status === \App\Models\OldTranscript::STATUS_SUBMITTED;

            if ($wasSubmitted) {
                $transcript->status = \App\Models\OldTranscript::STATUS_PENDING;
                $transcript->rejection_reason = $request->reason;
                $transcript->save();
                $message = 'Transcript sent back to the institute with the rejection reason.';
            } else {
                $transcript->status = \App\Models\OldTranscript::STATUS_REJECTED;
                $transcript->rejection_reason = $request->reason;
                $transcript->save();
                $message = 'Transcript request rejected.';
            }

            return response()->json(['status' => 200, 'message' => $message]);
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return response()->json(['status' => 404, 'message' => 'Transcript not found.'], 404);
        } catch (\Exception $e) {
            return response()->json(['status' => 500, 'message' => 'Error: ' . $e->getMessage()], 500);
        }
    }

    public function ApproveNewTranscriptFinal(Request $request)
    {
        $request->validate([
            'id' => 'required|integer',
            'issue_date' => 'required|string',
        ]);

        try {
            $issueDate = \Carbon\Carbon::createFromFormat('d/m/Y', $request->issue_date);
        } catch (\Throwable $e) {
            return response()->json(['status' => 422, 'message' => 'Please enter a valid date of issue (dd/mm/yyyy).'], 422);
        }

        try {
            $transcript = \App\Models\OldTranscript::with('subjects')->findOrFail($request->id);

            if ($transcript->section !== 'new' || $transcript->status !== \App\Models\OldTranscript::STATUS_SUBMITTED) {
                return response()->json(['status' => 422, 'message' => 'This transcript is not waiting for final approval (institute must fill hours and send it first).'], 422);
            }

            // Re-run eligibility defensively before final approval.
            $service = new \App\Services\TranscriptNewService();
            $student = $service->studentFor($transcript->enrollment_no);
            if ($student) {
                $checks = $service->eligibilityChecks($student);
                $failing = array_values(array_filter($checks, fn ($c) => !$c['ok']));
                if (count($failing) > 0) {
                    $labels = array_map(fn ($c) => $c['message'], $failing);
                    return response()->json(['status' => 422, 'message' => 'Eligibility no longer holds: ' . implode(' ', $labels)], 422);
                }
            }

            // Ensure every subject row carries hours before approving.
            $missing = $transcript->subjects->contains(fn ($s) => $s->hoursMissing());
            if ($missing) {
                return response()->json(['status' => 422, 'message' => 'Some subjects are missing theory/practical hours. Ask the institute to fill them.'], 422);
            }

            // Unique transcript number: RAHSC/TR/{approval year}/5 random digits.
            do {
                $transcriptNo = 'RAHSC/TR/' . date('Y') . '/' . str_pad((string) random_int(0, 99999), 5, '0', STR_PAD_LEFT);
            } while (\App\Models\OldTranscript::where('transcript_no', $transcriptNo)->exists());

            $transcript->transcript_no = $transcriptNo;
            $transcript->issue_date = $issueDate->format('Y-m-d');
            $transcript->status = \App\Models\OldTranscript::STATUS_APPROVED;
            $transcript->approved_at = now();
            $transcript->save();

            // Document Authentication: mint the public Auth No. for this newly
            // generated transcript. The section column carries old/22_26/new.
            $docAuth = $this->registerDocumentAuth($transcript, $transcript->section, 'TR');

            // Display rule (§14): 22-26 / new show the registry Document Serial
            // No. in the toast/response — never the legacy transcript_no.
            return response()->json([
                'status' => 200,
                'message' => 'Transcript approved successfully. Serial No: ' . ($docAuth?->document_serial_no ?: '—'),
                'document_serial_no' => $docAuth?->document_serial_no,
            ]);
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return response()->json(['status' => 404, 'message' => 'Transcript not found.'], 404);
        } catch (\Exception $e) {
            return response()->json(['status' => 500, 'message' => 'Error: ' . $e->getMessage()], 500);
        }
    }

    public function FetchNewTranscriptHours($transcriptId)
    {
        try {
            $transcript = \App\Models\OldTranscript::with('subjects')
                ->where('section', 'new')
                ->findOrFail($transcriptId);

            $years = [];
            foreach ($transcript->subjects->groupBy('syllabus_year') as $year => $rows) {
                $years[] = [
                    'year' => $year,
                    'rows' => $rows->values()->map(function ($s) {
                        return [
                            'subject_code' => $s->subject_code,
                            'subject_name' => $s->subject_name,
                            'theory_max_marks' => $s->theory_max_marks,
                            'practical_max_marks' => $s->practical_max_marks,
                            'theory_marks' => $s->theory_marks,
                            'practical_marks' => $s->practical_marks,
                            'grade' => $s->grade,
                            'theory_hours' => $s->theory_hours,
                            'practical_hours' => $s->practical_hours,
                            'course_theory_hours' => $s->course_theory_hours,
                            'course_practical_hours' => $s->course_practical_hours,
                        ];
                    }),
                ];
            }

            return response()->json([
                'status' => 200,
                'data' => [
                    'enrollment_no' => $transcript->enrollment_no,
                    'student_name' => $transcript->student_name,
                    'course' => $transcript->course,
                    'institute_name' => $transcript->institute_name,
                    'status' => $transcript->status,
                    'hours_submitted_at' => $transcript->hours_submitted_at
                        ? $transcript->hours_submitted_at->format('d-m-Y h:i A')
                        : null,
                    'years' => $years,
                ],
            ]);
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return response()->json(['status' => 404, 'message' => 'Transcript not found.'], 404);
        } catch (\Exception $e) {
            return response()->json(['status' => 500, 'message' => 'Error: ' . $e->getMessage()], 500);
        }
    }

    public function ViewNewTranscript($transcriptId)
    {
        $transcript = \App\Models\OldTranscript::with('subjects')
            ->where('section', 'new')
            ->where('status', \App\Models\OldTranscript::STATUS_APPROVED)
            ->findOrFail($transcriptId);

        $data = (new \App\Services\TranscriptNewService())->buildTranscriptViewData($transcript);

        return view('admindashboard.new-student-transcript', $data);
    }

    // ═══════════════════════════════════════════════════════════════════════
    // NEW STUDENT — LOR / MOI / MIGRATION / CONSOLIDATED MARKSHEET (admin)
    // Simplified approvals, identical to the 22-26 documents.
    // ═══════════════════════════════════════════════════════════════════════

    public function FetchNewLors(Request $request) { return $this->newDocAdminLists($request, 'lor'); }
    public function FetchNewMoi(Request $request) { return $this->newDocAdminLists($request, 'moi'); }
    public function FetchNewMigration(Request $request) { return $this->newDocAdminLists($request, 'migration'); }
    public function FetchNewConsolidated(Request $request) { return $this->newDocAdminLists($request, 'consolidated'); }

    /**
     * Shared admin list for the four simple new-student documents.
     */
    private function newDocAdminLists(Request $request, string $type)
    {
        try {
            $tab = $request->get('tab', 'request');

            $model = match ($type) {
                'lor' => \App\Models\LorNew::class,
                'moi' => \App\Models\MoiNew::class,
                'migration' => \App\Models\MigrationNew::class,
                'consolidated' => \App\Models\ConsolidatedMarksheetNew::class,
            };

            $query = $model::query();
            if ($tab === 'request') {
                $query->where('status', $model::STATUS_REQUEST);
            } elseif ($tab === 'approved') {
                $query->where('status', $model::STATUS_APPROVED);
            } else {
                return response()->json(['status' => 422, 'message' => 'Invalid tab.'], 422);
            }

            if ($request->filled('institute')) {
                $query->where('institute_name', $request->institute);
            }

            $service = new \App\Services\TranscriptNewService();
            $feeResolver = match ($type) {
                'lor' => 'resolveLorFee',
                'moi' => 'resolveMoiFee',
                'migration' => 'resolveMigrationFee',
                'consolidated' => 'resolveConsolidatedFee',
            };
            $docNoColumn = match ($type) {
                'lor' => 'lor_no',
                'moi' => 'moi_no',
                'migration' => 'migration_no',
                'consolidated' => 'consolidated_no',
            };

            $perPage = max(1, min(100, (int) $request->get('per_page', 10)));
            $page = max(1, (int) $request->get('page', 1));
            $paged = $query->orderByDesc('id')->paginate($perPage, ['*'], 'page', $page);

            // New-student display rule: registry Document Serial No. only (§14).
            $authSvc = app(\App\Services\DocumentAuthenticationService::class);
            $authCode = ['lor' => 'LR', 'moi' => 'MI', 'migration' => 'MG', 'consolidated' => 'CM'][$type] ?? 'LR';
            $authMap = $authSvc->mapForSources($paged->getCollection(), $authCode);

            $rows = $paged->getCollection()->map(function ($m) use ($tab, $service, $feeResolver, $docNoColumn, $authSvc, $authMap) {
                $row = [
                    'id' => $m->id,
                    'institute_name' => $m->institute_name,
                    'enrollment_no' => $m->enrollment_no,
                    'student_name' => $m->student_name,
                    'course' => $m->course,
                    'status' => $m->status,
                    'document_serial_no' => $authSvc->serialFromMap($authMap, $m),
                    'issue_date' => $m->issue_date ? \Carbon\Carbon::parse($m->issue_date)->format('d-m-Y') : null,
                    'amount' => $m->amount !== null ? (float) $m->amount : null,
                    'rejection_reason' => $m->rejection_reason,
                    'requested_at' => $m->requested_at ? $m->requested_at->format('d-m-Y h:i A') : null,
                    'approved_at' => $m->approved_at ? $m->approved_at->format('d-m-Y h:i A') : null,
                ];

                if ($tab === 'request') {
                    $student = $service->studentFor($m->enrollment_no);
                    $checks = $student ? $service->eligibilityChecks($student) : null;
                    $fee = \App\Models\DocumentFeeNew::$feeResolver(false, $m->mode ?? 'normal');
                    $row['eligible'] = $checks ? collect($checks)->every(fn ($c) => $c['ok']) : false;
                    $row['checks'] = $checks ? array_values($checks) : null;
                    $row['fee'] = $fee;
                    $row['fee_configured'] = $fee > 0;
                    $row['mode'] = $m->mode ?? 'normal';
                }

                return $row;
            })->values();

            return response()->json([
                'status' => 200,
                'data' => $rows,
                'pagination' => [
                    'current_page' => $paged->currentPage(),
                    'per_page' => $paged->perPage(),
                    'total' => $paged->total(),
                    'last_page' => $paged->lastPage(),
                ],
            ]);
        } catch (\Exception $e) {
            return response()->json(['status' => 500, 'message' => 'Error: ' . $e->getMessage()], 500);
        }
    }

    public function ApproveNewLor(Request $request) { return $this->newDocAdminApprove($request, 'lor'); }
    public function ApproveNewMoi(Request $request) { return $this->newDocAdminApprove($request, 'moi'); }
    public function ApproveNewMigration(Request $request) { return $this->newDocAdminApprove($request, 'migration'); }
    public function ApproveNewConsolidated(Request $request) { return $this->newDocAdminApprove($request, 'consolidated'); }

    /**
     * Shared admin approve for the four simple new-student documents:
     * eligibility → fee configured → wallet balance → debit → mint number +
     * unique serial/barcode. Consolidated freezes the approved-years marks.
     */
    private function newDocAdminApprove(Request $request, string $type)
    {
        $request->validate([
            'id' => 'required|integer',
            'issue_date' => 'nullable|string',
        ]);

        // Date of issue the admin picked in the approve modal (dd/mm/yyyy).
        $issueDate = $this->resolveApprovalIssueDate($request);
        if ($issueDate === null) {
            return response()->json(['status' => 422, 'message' => 'Please enter a valid date of issue (dd/mm/yyyy).'], 422);
        }

        try {
            [$model, $label, $feeResolver, $docNoColumn, $prefix] = match ($type) {
                'lor' => [\App\Models\LorNew::class, 'LOR', 'resolveLorFee', 'lor_no', 'RAHSC/LOR/'],
                'moi' => [\App\Models\MoiNew::class, 'MOI', 'resolveMoiFee', 'moi_no', 'RAHSC/MOI/'],
                'migration' => [\App\Models\MigrationNew::class, 'Migration Card', 'resolveMigrationFee', 'migration_no', 'RAHSC/MIG/'],
                'consolidated' => [\App\Models\ConsolidatedMarksheetNew::class, 'Consolidated Marksheet', 'resolveConsolidatedFee', 'consolidated_no', 'RAHSC/CM/'],
            };

            $doc = $model::findOrFail($request->id);

            if ($doc->status !== $model::STATUS_REQUEST) {
                return response()->json(['status' => 422, 'message' => 'This ' . $label . ' request is not awaiting approval.'], 422);
            }

            $service = new \App\Services\TranscriptNewService();
            $student = $service->studentFor($doc->enrollment_no);
            if (!$student) {
                return response()->json(['status' => 422, 'message' => 'New student not found for this enrollment.'], 422);
            }

            $checks = $service->eligibilityChecks($student);
            $failing = array_values(array_filter($checks, fn ($c) => !$c['ok']));
            if (count($failing) > 0) {
                $labels = array_map(fn ($c) => $c['label'] . ': ' . $c['message'], $failing);
                return response()->json(['status' => 'not_eligible', 'message' => 'Cannot approve — ' . implode(' | ', $labels)], 422);
            }

            $fee = \App\Models\DocumentFeeNew::$feeResolver(false, $doc->mode ?? 'normal');
            if ($fee <= 0) {
                return response()->json(['status' => 'fee_not_configured', 'message' => $label . ' fee is not configured in the New Student Document Fee screen. Set it first.'], 422);
            }

            $institute = \App\Models\AddInstitute::find($doc->institute_id);
            if (!$institute) {
                return response()->json(['status' => 422, 'message' => 'Institute not found for this request.'], 422);
            }

            $walletService = new \App\Services\WalletService();
            if (!$walletService->hasSufficientBalance($institute->id, $fee)) {
                $currentBalance = $walletService->getOrCreateWallet($institute->id)->balance;
                return response()->json([
                    'status' => 'insufficient_wallet',
                    'message' => "Institute wallet has insufficient balance. Current: Rs {$currentBalance}, Required: Rs {$fee}. Please top-up first.",
                ], 422);
            }

            try {
                $txn = $walletService->debit(
                    $institute->id,
                    $fee,
                    'student_new_' . $type,
                    $doc->enrollment_no,
                    'admin',
                    Auth::guard('admin')->id(),
                    'New student ' . $label . ' fee for ' . $doc->student_name . ' (' . $doc->enrollment_no . ')',
                    $doc->mode ?? 'normal'
                );
            } catch (\App\Exceptions\InsufficientWalletBalanceException $e) {
                $currentBalance = $walletService->getOrCreateWallet($institute->id)->balance;
                return response()->json([
                    'status' => 'insufficient_wallet',
                    'message' => "Institute wallet has insufficient balance. Current: Rs {$currentBalance}, Required: Rs {$fee}. Approval was not saved.",
                ], 422);
            }

            // Unique document number: {prefix}{approval year}/5 random digits.
            do {
                $docNo = $prefix . date('Y') . '/' . str_pad((string) random_int(0, 99999), 5, '0', STR_PAD_LEFT);
            } while ($model::where($docNoColumn, $docNo)->exists());

            // Site-wide-unique serial + barcode (same discipline as every document).
            $pair = \App\Services\UniqueDocumentNumberService::generatePair();

            $doc->status = $model::STATUS_APPROVED;
            $doc->amount = $fee;
            $doc->wallet_txn_id = $txn->id;
            $doc->{$docNoColumn} = $docNo;
            $doc->serial_no = $pair[0];
            $doc->barcode = $pair[1];
            $doc->issue_date = $issueDate;
            $doc->approved_at = now();
            $doc->rejection_reason = null;

            // Consolidated Marksheet: freeze the approved-years marks at approval
            // so later marksheet changes never alter an issued document.
            if ($type === 'consolidated') {
                $codes = $service->subjectCodesFor($student);
                $yearData = [];
                foreach ($service->approvedSemesterYears($student) as $year) {
                    $rows = [];
                    foreach ($service->marksForYear($doc->enrollment_no, $year, $codes) as $m) {
                        $rows[] = [
                            'subject_code' => $codes[$m->subject_name] ?? $m->subject_code,
                            'subject_name' => $m->subject_name,
                            'theory_max_marks' => $m->theory_max_marks,
                            'practical_max_marks' => $m->practical_max_marks,
                            'theory_marks' => $m->theory_marks,
                            'practical_marks' => $m->practical_marks,
                            'total_marks' => $m->total_marks,
                            'result' => $m->result,
                            'grade' => $m->grade,
                        ];
                    }
                    $yearData[] = ['year' => $year, 'rows' => $rows];
                }
                $doc->year_data_json = $yearData;
            }

            $doc->save();

            // Document Authentication: mint the public Auth No. for this newly
            // generated new-student document.
            $docAuth = $this->registerDocumentAuth($doc, 'new', match ($type) {
                'lor' => 'LR',
                'moi' => 'MI',
                'migration' => 'MG',
                'consolidated' => 'CM',
            });

            return response()->json([
                'status' => 200,
                'message' => $label . ' request approved. Fee Rs ' . number_format($fee, 2) . ' debited from the institute wallet. Serial No: ' . ($docAuth?->document_serial_no ?: '—'),
            ]);
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return response()->json(['status' => 404, 'message' => 'Request not found.'], 404);
        } catch (\Exception $e) {
            return response()->json(['status' => 500, 'message' => 'Error: ' . $e->getMessage()], 500);
        }
    }

    /**
     * Register a freshly generated document in the central Authentication
     * registry (docs/DOCUMENT_AUTHENTICATION_SYSTEM.md).
     *
     * ADDITIVE + idempotent: call only where a NEW document's codes are minted
     * (i.e. at approval). It never re-codes or alters an already-generated row;
     * issue() simply returns the existing registry row if one is present.
     */
    private function registerDocumentAuth($row, string $section, string $docCode, array $extra = []): ?\App\Models\DocumentAuthentication
    {
        try {
            $auth = app(\App\Services\DocumentAuthenticationService::class)->issue(
                $section,
                $row->enrollment_no ?? $row->enrollment_number ?? null,
                $docCode,
                $row->getTable(),
                (int) $row->getKey(),
                array_merge([
                    'student_name' => $row->student_name ?? null,
                    'student_id' => $row->enrollment_no ?? null,
                    'course' => $row->course ?? null,
                    'session' => $row->session ?? null,
                    'issue_date' => $row->issue_date ?? null,
                ], $extra),
                $row->issue_date ? (int) date('Y', strtotime((string) $row->issue_date)) : (int) date('Y')
            );

            return $auth;
        } catch (\Throwable $e) {
            \Illuminate\Support\Facades\Log::warning('Document authentication issue failed: ' . $e->getMessage());

            return null;
        }
    }

    /**
     * Register the Authentication No. for every copy in a just-approved
     * duplicate application. Each copy gets a DP-coded Auth No.; when the
     * ORIGINAL document has a registry row the duplicate is linked to it via
     * original_auth_no (status Duplicate). The original is never touched.
     */
    private function registerDuplicateAuth($app): void
    {
        try {
            $section = match (get_class($app)) {
                \App\Models\Duplicate226Application::class => '22_26',
                \App\Models\DuplicateNewApplication::class => 'new',
                \App\Models\OldDuplicateApplication::class => 'old',
                default => null,
            };
            if ($section === null) {
                return;
            }

            // The logical key is exactly the student_section value (old/22_26/new).
            $sectionKey = $section;

            $service = app(\App\Services\DocumentAuthenticationService::class);

            $codes = [
                'transcript' => 'TR',
                'certificate' => 'PC',
                'provisional' => 'PC',
                'character' => 'CC',
                'bonafide' => 'BC',
                'transfer' => 'TC',
                'course_completion' => 'CT',
                'attendance' => 'AT',
                'attendance_record' => 'AT',
                'lor' => 'LR',
                'moi' => 'MI',
                'migration' => 'MG',
                'consolidated' => 'CM',
            ];

            foreach ($app->documents as $doc) {
                $code = $codes[$doc->doc_type] ?? null;
                $original = $code
                    ? \App\Models\DocumentAuthentication::where('student_section', $sectionKey)
                        ->where('enrollment_no', $app->enrollment_no)
                        ->where('document_code', $code)
                        ->where('document_version', 1)
                        ->first()
                    : null;

                $snapshot = [
                    'enrollment_no' => $app->enrollment_no,
                    'student_name' => $app->student_name ?? null,
                    'course' => $app->course ?? null,
                    'session' => $app->session ?? null,
                    'issue_date' => $doc->date_of_issue ?? null,
                ];

                if ($original) {
                    $service->issueDuplicate($original->auth_no, null, $snapshot, $doc->getTable(), (int) $doc->getKey());
                } else {
                    // Original predates the registry (already-generated doc). The
                    // duplicate still gets its own DP identity, status Duplicate.
                    $row = $service->issue($section, $app->enrollment_no, 'DP', $doc->getTable(), (int) $doc->getKey(), $snapshot, (int) date('Y'));
                    if ($row->status !== \App\Models\DocumentAuthentication::STATUS_DUPLICATE) {
                        $row->status = \App\Models\DocumentAuthentication::STATUS_DUPLICATE;
                        $row->save();
                    }
                }
            }
        } catch (\Throwable $e) {
            \Illuminate\Support\Facades\Log::warning('Document authentication (duplicate) issue failed: ' . $e->getMessage());
        }
    }

    public function RejectNewLor(Request $request) { return $this->newDocAdminReject($request, 'lor'); }
    public function RejectNewMoi(Request $request) { return $this->newDocAdminReject($request, 'moi'); }
    public function RejectNewMigration(Request $request) { return $this->newDocAdminReject($request, 'migration'); }
    public function RejectNewConsolidated(Request $request) { return $this->newDocAdminReject($request, 'consolidated'); }

    private function newDocAdminReject(Request $request, string $type)
    {
        $request->validate(['id' => 'required|integer', 'reason' => 'required|string|max:500']);

        try {
            $model = match ($type) {
                'lor' => \App\Models\LorNew::class,
                'moi' => \App\Models\MoiNew::class,
                'migration' => \App\Models\MigrationNew::class,
                'consolidated' => \App\Models\ConsolidatedMarksheetNew::class,
            };
            $label = match ($type) {
                'lor' => 'LOR',
                'moi' => 'MOI',
                'migration' => 'Migration Card',
                'consolidated' => 'Consolidated Marksheet',
            };

            $doc = $model::findOrFail($request->id);
            if ($doc->status !== $model::STATUS_REQUEST) {
                return response()->json(['status' => 422, 'message' => 'This ' . $label . ' request is not awaiting approval.'], 422);
            }
            $doc->status = $model::STATUS_REJECTED;
            $doc->rejection_reason = trim($request->reason);
            $doc->save();

            return response()->json(['status' => 200, 'message' => $label . ' request rejected.']);
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return response()->json(['status' => 404, 'message' => 'Request not found.'], 404);
        } catch (\Exception $e) {
            return response()->json(['status' => 500, 'message' => 'Error: ' . $e->getMessage()], 500);
        }
    }

    public function ViewNewLor($lorId)
    {
        $lor = \App\Models\LorNew::where('status', 'approved')->findOrFail($lorId);
        return view('institute.new-lor-view', ['lor' => $lor]);
    }

    public function ViewNewMoi($moiId)
    {
        $moi = \App\Models\MoiNew::where('status', 'approved')->findOrFail($moiId);
        return view('institute.new-moi-view', ['moi' => $moi]);
    }

    public function ViewNewMigration($migrationId)
    {
        $migration = \App\Models\MigrationNew::where('status', 'approved')->findOrFail($migrationId);
        return view('institute.new-migration-view', ['migration' => $migration]);
    }

    public function ViewNewConsolidated($consolidatedId)
    {
        $consolidated = \App\Models\ConsolidatedMarksheetNew::where('status', 'approved')->findOrFail($consolidatedId);

        // Admin panel prints the sheet on the official GAHSC design; the
        // institute side keeps its own (institute.new-consolidated-view).
        return view('admindashboard.documents.consolidated-view', [
            'consolidated' => $consolidated,
            'section' => 'new',
        ]);
    }

    // ═══════════════════════════════════════════════════════════════════════
    // NEW STUDENT — CERTIFICATE DOCUMENTS (admin)
    // Provisional / Character / Bonafide / Transfer / Course Completion /
    // Attendance — one config-driven implementation for all six, mirror of
    // the 22-26 certificate admin flow (eligibility badges, mode-aware fee,
    // wallet debit, doc number + serial/barcode minted at approval).
    // ═══════════════════════════════════════════════════════════════════════

    public function FetchNewCerts(Request $request, string $docKey)
    {
        $cfg = \App\Models\CertNew::cfg($docKey);
        $service = new \App\Services\TranscriptNewService();

        try {
            $tab = $request->get('tab', 'request');

            $query = \App\Models\CertNew::for($docKey)->newQuery();
            if ($tab === 'request') {
                // Same as Migration: pending tab shows ONLY awaiting-approval
                // rows. Rejected rows leave the admin panel; the institute's
                // request tab still shows them and "Request Again" revives
                // the SAME row back into this tab.
                $query->where('status', \App\Models\CertNew::STATUS_REQUEST);
            } elseif ($tab === 'approved') {
                $query->where('status', \App\Models\CertNew::STATUS_APPROVED);
            } else {
                return response()->json(['status' => 422, 'message' => 'Invalid tab.'], 422);
            }

            if ($request->filled('institute')) {
                $query->where('institute_name', $request->institute);
            }

            $perPage = max(1, min(100, (int) $request->get('per_page', 10)));
            $page = max(1, (int) $request->get('page', 1));
            $paged = $query->orderByDesc('id')->paginate($perPage, ['*'], 'page', $page);

            // 22-26 / new display rule: registry Document Serial No. only (§14).
            $authSvc = app(\App\Services\DocumentAuthenticationService::class);
            $certAuthCode = ['provisional' => 'PC', 'character' => 'CC', 'bonafide' => 'BC', 'transfer' => 'TC', 'course_completion' => 'CT', 'attendance' => 'AT'][$docKey] ?? 'PC';
            $authMap = $authSvc->mapForSources($paged->getCollection(), $certAuthCode);

            $rows = $paged->getCollection()->map(function ($c) use ($tab, $service, $docKey, $authSvc, $authMap) {
                $row = [
                    'id' => $c->id,
                    'institute_name' => $c->institute_name,
                    'enrollment_no' => $c->enrollment_no,
                    'student_name' => $c->student_name,
                    'course' => $c->course,
                    'status' => $c->status,
                    'mode' => $c->mode ?? 'normal',
                    'document_serial_no' => $authSvc->serialFromMap($authMap, $c),
                    'issue_date' => $c->issue_date ? \Carbon\Carbon::parse($c->issue_date)->format('d-m-Y') : null,
                    'amount' => $c->amount !== null ? (float) $c->amount : null,
                    'rejection_reason' => $c->rejection_reason,
                    'requested_at' => $c->requested_at ? $c->requested_at->format('d-m-Y h:i A') : null,
                    'approved_at' => $c->approved_at ? $c->approved_at->format('d-m-Y h:i A') : null,
                ];

                // Live eligibility + fee preview for the request tab.
                if ($tab === 'request') {
                    $student = $service->studentFor($c->enrollment_no);
                    $checks = $student ? $service->eligibilityChecks($student) : null;
                    $fee = \App\Models\CertNew::resolveFee($docKey, false, $c->mode ?? 'normal');
                    $row['eligible'] = $checks
                        ? collect($checks)->every(fn ($ch) => $ch['ok'])
                        : false;
                    $row['checks'] = $checks ? array_values($checks) : null;
                    $row['fee'] = $fee;
                    $row['fee_configured'] = $fee > 0;
                    $row['has_approved'] = \App\Models\CertNew::hasApproved($docKey, $c->enrollment_no);
                }

                return $row;
            })->values();

            return response()->json([
                'status' => 200,
                'label' => $cfg['label'],
                'data' => $rows,
                'pagination' => [
                    'current_page' => $paged->currentPage(),
                    'per_page' => $paged->perPage(),
                    'total' => $paged->total(),
                    'last_page' => $paged->lastPage(),
                ],
            ]);
        } catch (\Exception $e) {
            return response()->json(['status' => 500, 'message' => 'Error: ' . $e->getMessage()], 500);
        }
    }

    public function ApproveNewCert(Request $request, string $docKey)
    {
        $cfg = \App\Models\CertNew::cfg($docKey);
        $request->validate([
            'id' => 'required|integer',
            'issue_date' => 'nullable|string',
        ]);

        // Date of issue the admin picked in the approve modal (dd/mm/yyyy).
        $issueDate = $this->resolveApprovalIssueDate($request);
        if ($issueDate === null) {
            return response()->json(['status' => 422, 'message' => 'Please enter a valid date of issue (dd/mm/yyyy).'], 422);
        }

        try {
            $cert = \App\Models\CertNew::for($docKey)->newQuery()->findOrFail($request->id);

            if ($cert->status !== \App\Models\CertNew::STATUS_REQUEST) {
                return response()->json(['status' => 422, 'message' => 'This ' . $cfg['label'] . ' request is not awaiting approval.'], 422);
            }

            if (\App\Models\CertNew::hasApproved($docKey, $cert->enrollment_no)) {
                return response()->json(['status' => 422, 'message' => 'A ' . $cfg['label'] . ' is already approved for this student.'], 422);
            }

            $service = new \App\Services\TranscriptNewService();
            $student = $service->studentFor($cert->enrollment_no);
            if (!$student) {
                return response()->json(['status' => 422, 'message' => 'New student not found for this enrollment.'], 422);
            }

            $checks = $service->eligibilityChecks($student);
            $failing = array_values(array_filter($checks, fn ($c) => !$c['ok']));
            if (count($failing) > 0) {
                $labels = array_map(fn ($c) => $c['label'] . ': ' . $c['message'], $failing);
                return response()->json(['status' => 'not_eligible', 'message' => 'Cannot approve — ' . implode(' | ', $labels)], 422);
            }

            $fee = \App\Models\CertNew::resolveFee($docKey, false, $cert->mode ?? 'normal');
            if ($fee <= 0) {
                return response()->json(['status' => 'fee_not_configured', 'message' => $cfg['label'] . ' fee is not configured in the New Student Document Fee screen. Set it first.'], 422);
            }

            $institute = \App\Models\AddInstitute::find($cert->institute_id);
            if (!$institute) {
                return response()->json(['status' => 422, 'message' => 'Institute not found for this request.'], 422);
            }

            $walletService = new \App\Services\WalletService();
            if (!$walletService->hasSufficientBalance($institute->id, $fee)) {
                $currentBalance = $walletService->getOrCreateWallet($institute->id)->balance;
                return response()->json([
                    'status' => 'insufficient_wallet',
                    'message' => "Institute wallet has insufficient balance. Current: Rs {$currentBalance}, Required: Rs {$fee}. Please top-up first.",
                ], 422);
            }

            try {
                $txn = $walletService->debit(
                    $institute->id,
                    $fee,
                    $cfg['purpose'],
                    $cert->enrollment_no,
                    'admin',
                    Auth::guard('admin')->id(),
                    'New student ' . $cfg['label'] . ' fee for ' . $cert->student_name . ' (' . $cert->enrollment_no . ')',
                    $cert->mode ?? 'normal'
                );
            } catch (\App\Exceptions\InsufficientWalletBalanceException $e) {
                $currentBalance = $walletService->getOrCreateWallet($institute->id)->balance;
                return response()->json([
                    'status' => 'insufficient_wallet',
                    'message' => "Institute wallet has insufficient balance. Current: Rs {$currentBalance}, Required: Rs {$fee}. Approval was not saved.",
                ], 422);
            }

            // Unique doc number: {prefix}{year}/{5 random digits}.
            do {
                $certNo = $cfg['prefix'] . date('Y') . '/' . str_pad((string) random_int(0, 99999), 5, '0', STR_PAD_LEFT);
            } while (\App\Models\CertNew::for($docKey)->newQuery()->where('certificate_no', $certNo)->exists());

            // Site-wide-unique serial + barcode (same discipline as every document).
            $pair = \App\Services\UniqueDocumentNumberService::generatePair();

            $cert->status = \App\Models\CertNew::STATUS_APPROVED;
            $cert->amount = $fee;
            $cert->wallet_txn_id = $txn->id;
            $cert->certificate_no = $certNo;
            $cert->serial_no = $pair[0];
            $cert->barcode = $pair[1];
            $cert->issue_date = $issueDate;
            $cert->approved_at = now();
            $cert->rejection_reason = null;
            $cert->save();

            // Document Authentication: mint the public Auth No. for this new
            // New-student certificate document (PC/CC/BC/TC/CT/AT by type).
            $certDocCodes = ['provisional' => 'PC', 'character' => 'CC', 'bonafide' => 'BC', 'transfer' => 'TC', 'course_completion' => 'CT', 'attendance' => 'AT'];
            $docAuth = $this->registerDocumentAuth($cert, 'new', $certDocCodes[$docKey] ?? 'PC');

            return response()->json([
                'status' => 200,
                'message' => $cfg['label'] . ' request approved. Fee Rs ' . number_format($fee, 2) . ' debited from the institute wallet. Serial No: ' . ($docAuth?->document_serial_no ?: '—'),
            ]);
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return response()->json(['status' => 404, 'message' => $cfg['label'] . ' request not found.'], 404);
        } catch (\Exception $e) {
            return response()->json(['status' => 500, 'message' => 'Error: ' . $e->getMessage()], 500);
        }
    }

    public function RejectNewCert(Request $request, string $docKey)
    {
        $cfg = \App\Models\CertNew::cfg($docKey);
        $request->validate(['id' => 'required|integer', 'reason' => 'required|string|max:500']);

        try {
            $cert = \App\Models\CertNew::for($docKey)->newQuery()->findOrFail($request->id);
            if ($cert->status !== \App\Models\CertNew::STATUS_REQUEST) {
                return response()->json(['status' => 422, 'message' => 'This ' . $cfg['label'] . ' request is not awaiting approval.'], 422);
            }

            $cert->status = \App\Models\CertNew::STATUS_REJECTED;
            $cert->rejection_reason = trim((string) $request->reason);
            $cert->save();

            return response()->json(['status' => 200, 'message' => $cfg['label'] . ' request rejected.']);
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return response()->json(['status' => 404, 'message' => $cfg['label'] . ' request not found.'], 404);
        } catch (\Exception $e) {
            return response()->json(['status' => 500, 'message' => 'Error: ' . $e->getMessage()], 500);
        }
    }

    /**
     * Admin view of an approved new-student certificate document.
     */
    public function ViewNewCert(Request $request, string $docKey, $certId)
    {
        $cfg = \App\Models\CertNew::cfg($docKey);
        $cert = \App\Models\CertNew::for($docKey)->newQuery()
            ->where('id', $certId)
            ->where('status', \App\Models\CertNew::STATUS_APPROVED)
            ->firstOrFail();

        // Admin panel prints the certificate on the official GAHSC sheet; the
        // institute side keeps its own design (institute.226-cert-view).
        return view('admindashboard.documents.cert-view', [
            'cert' => $cert,
            'docLabel' => $cfg['label'],
            'docKey' => $docKey,
            'section' => 'new',
            'batchText' => 'New Student',
            'sectionText' => 'NEW STUDENT',
        ]);
    }

    // ═══════════════════════════════════════════════════════════════════════
    // NEW STUDENT — DUPLICATE DOCUMENTS (admin)
    // Mirror of the 22-26 duplicate admin flow: pending/approved tabs,
    // eligibility + wallet at approval, per-document date of issue input,
    // unique DM/CD/TRD duplicate numbers.
    // ═══════════════════════════════════════════════════════════════════════

    public function FetchNewDuplicates(Request $request)
    {
        try {
            $tab = $request->get('tab', 'pending');

            $query = \App\Models\DuplicateNewApplication::with('documents');
            if ($tab === 'pending') {
                $query->where('status', \App\Models\DuplicateNewApplication::STATUS_REQUEST);
            } elseif ($tab === 'approved') {
                $query->where('status', \App\Models\DuplicateNewApplication::STATUS_APPROVED);
            } else {
                return response()->json(['status' => 422, 'message' => 'Invalid tab.'], 422);
            }

            if ($request->filled('institute')) {
                $query->where('institute_name', $request->institute);
            }

            $service = new \App\Services\TranscriptNewService();

            $perPage = max(1, min(100, (int) $request->get('per_page', 10)));
            $page = max(1, (int) $request->get('page', 1));
            $paged = $query->orderByDesc('id')->paginate($perPage, ['*'], 'page', $page);

            // New duplicate display rule: each copy prints its own DP Document
            // Serial No. from the registry, never the legacy duplicate_no (§14).
            $authSvc = app(\App\Services\DocumentAuthenticationService::class);
            $authMap = $authSvc->mapForSources($paged->getCollection()->flatMap->documents, 'DP');

            $rows = $paged->getCollection()->map(function ($app) use ($tab, $service, $authSvc, $authMap) {
                $row = [
                    'id' => $app->id,
                    'institute_name' => $app->institute_name,
                    'enrollment_no' => $app->enrollment_no,
                    'student_name' => $app->student_name,
                    'course' => $app->course,
                    'status' => $app->status,
                    'total_amount' => $app->total_amount !== null ? (float) $app->total_amount : null,
                    'rejection_reason' => $app->rejection_reason,
                    'requested_at' => $app->requested_at ? $app->requested_at->format('d-m-Y h:i A') : null,
                    'approved_at' => $app->approved_at ? $app->approved_at->format('d-m-Y h:i A') : null,
                    'documents' => $app->documents->map(function ($d) use ($authSvc, $authMap) {
                        return [
                            'id' => $d->id,
                            'doc_type' => $d->doc_type,
                            'source_id' => $d->source_id,
                            'label' => $d->doc_type === 'marksheet'
                                ? 'Marksheet (' . ($d->doc_label ?: 'Semester') . ')'
                                : ((($certKey = \App\Models\DuplicateNewDocument::certKeyFor($d->doc_type)) !== null)
                                    ? \App\Models\CertNew::cfg($certKey)['label']
                                    : ucfirst($d->doc_type)),
                            'mode' => $d->mode ?? 'normal',
                            'fee' => (float) $d->fee,
                            'date_of_issue' => $d->date_of_issue ? $d->date_of_issue->format('d-m-Y') : null,
                            'document_serial_no' => $authSvc->serialFromMap($authMap, $d),
                        ];
                    })->values(),
                ];

                if ($tab === 'pending') {
                    $student = $service->studentFor($app->enrollment_no);
                    $checks = $student ? $service->eligibilityChecks($student) : null;
                    $row['eligible'] = $checks ? collect($checks)->every(fn ($c) => $c['ok']) : false;
                    $row['checks'] = $checks ? array_values($checks) : null;
                }

                return $row;
            })->values();

            return response()->json([
                'status' => 200,
                'data' => $rows,
                'pagination' => [
                    'current_page' => $paged->currentPage(),
                    'per_page' => $paged->perPage(),
                    'total' => $paged->total(),
                    'last_page' => $paged->lastPage(),
                ],
            ]);
        } catch (\Exception $e) {
            return response()->json(['status' => 500, 'message' => 'Error: ' . $e->getMessage()], 500);
        }
    }

    public function ApproveNewDuplicate(Request $request)
    {
        $request->validate([
            'id' => 'required|integer',
            'dates' => 'required|array|min:1',
            'dates.*' => 'required|string',
        ]);

        try {
            $app = \App\Models\DuplicateNewApplication::with('documents')->findOrFail($request->id);

            if ($app->status !== \App\Models\DuplicateNewApplication::STATUS_REQUEST) {
                return response()->json(['status' => 422, 'message' => 'This application is not awaiting approval.'], 422);
            }

            $service = new \App\Services\TranscriptNewService();
            $student = $service->studentFor($app->enrollment_no);
            if (!$student) {
                return response()->json(['status' => 422, 'message' => 'New student not found for this enrollment.'], 422);
            }

            // Re-run the full eligibility per document type.
            $options = null;
            foreach ($app->documents as $doc) {
                if ($options === null) {
                    $institute = \App\Models\AddInstitute::find($app->institute_id);
                    $options = (new \App\Http\Controllers\InstituteController())->InstituteNewDuplicateOptionsPublic($student);
                }
                $opt = $options[$doc->doc_type] ?? null;
                if (!$opt || !$opt['enabled']) {
                    return response()->json(['status' => 'not_eligible', 'message' => 'Cannot approve — ' . ucfirst($doc->doc_type) . ': ' . ($opt['reason'] ?? 'no longer eligible.')], 422);
                }
            }

            // Charge the fee configured right now on the New Student Document
            // Fee screen. The per-document fee frozen on the request is only a
            // fallback: a request raised before the admin filled the fee in
            // stores 0, and it must still be approvable once the fee is set.
            $fee = 0.0;
            $docFees = [];
            foreach ($app->documents as $doc) {
                $mode = \App\Models\DocumentFeeNew::sanitizeMode($doc->mode ?? 'normal');
                $current = (float) match (true) {
                    $doc->doc_type === 'marksheet' => \App\Models\DocumentFeeNew::resolveMarksheetDuplicateFee($mode),
                    $doc->doc_type === 'certificate' => \App\Models\DocumentFeeNew::resolveCertificateDuplicateFee($mode),
                    $doc->doc_type === 'transcript' => \App\Models\DocumentFeeNew::resolveTranscriptFee(true, $mode),
                    $doc->doc_type === 'lor' => \App\Models\DocumentFeeNew::resolveLorFee(true, $mode),
                    $doc->doc_type === 'moi' => \App\Models\DocumentFeeNew::resolveMoiFee(true, $mode),
                    $doc->doc_type === 'migration' => \App\Models\DocumentFeeNew::resolveMigrationFee(true, $mode),
                    $doc->doc_type === 'consolidated' => \App\Models\DocumentFeeNew::resolveConsolidatedFee(true, $mode),
                    $doc->doc_type === 'attendance_record' => \App\Models\DocumentFeeNew::resolveAttendanceRecordFee(true, $mode),
                    \App\Models\DuplicateNewDocument::certKeyFor($doc->doc_type) !== null => \App\Models\CertNew::resolveFee($doc->doc_type, true, $mode),
                    default => 0.0,
                };
                $docFees[$doc->id] = $current > 0 ? $current : (float) $doc->fee;
                $fee += $docFees[$doc->id];
            }
            if ($fee <= 0) {
                return response()->json(['status' => 'fee_not_configured', 'message' => 'Duplicate fee is not configured in the New Student Document Fee screen. Set it first.'], 422);
            }

            $institute = \App\Models\AddInstitute::find($app->institute_id);
            if (!$institute) {
                return response()->json(['status' => 422, 'message' => 'Institute not found for this request.'], 422);
            }

            $walletService = new \App\Services\WalletService();
            if (!$walletService->hasSufficientBalance($institute->id, $fee)) {
                $currentBalance = $walletService->getOrCreateWallet($institute->id)->balance;
                return response()->json([
                    'status' => 'insufficient_wallet',
                    'message' => "Institute wallet has insufficient balance. Current: Rs {$currentBalance}, Required: Rs {$fee}. Please top-up first.",
                ], 422);
            }

            try {
                $txn = $walletService->debit(
                    $institute->id,
                    $fee,
                    'student_new_duplicate',
                    $app->enrollment_no,
                    'admin',
                    Auth::guard('admin')->id(),
                    'New student duplicate document fee for ' . $app->student_name . ' (' . $app->enrollment_no . ')',
                    $app->mode ?? 'normal'
                );
            } catch (\App\Exceptions\InsufficientWalletBalanceException $e) {
                $currentBalance = $walletService->getOrCreateWallet($institute->id)->balance;
                return response()->json([
                    'status' => 'insufficient_wallet',
                    'message' => "Institute wallet has insufficient balance. Current: Rs {$currentBalance}, Required: Rs {$fee}. Approval was not saved.",
                ], 422);
            }

            // Stamp each document: date of issue (admin input, dd/mm/yyyy) + a
            // unique duplicate number (DM/CD/{year}/6 digits; TRD for transcripts).
            foreach ($app->documents as $doc) {
                $rawDate = $request->dates[$doc->id] ?? null;
                try {
                    $issueDate = \Carbon\Carbon::createFromFormat('d/m/Y', (string) $rawDate);
                } catch (\Throwable $e) {
                    return response()->json(['status' => 422, 'message' => 'Please enter a valid date of issue (dd/mm/yyyy) for every document.'], 422);
                }

                $year = $issueDate->format('Y');
                if ($doc->doc_type === \App\Models\DuplicateNewDocument::TYPE_TRANSCRIPT) {
                    $studentYear = \App\Services\OldTranscriptService::duplicateTranscriptYear($app->enrollment_no);
                    $year = $studentYear;

                    do {
                        $core = str_pad((string) random_int(0, 99999), 5, '0', STR_PAD_LEFT);
                        $dupNo = 'TR/' . $year . '/' . $core;
                    } while (
                        \App\Models\DuplicateNewDocument::where('duplicate_no', $dupNo)->exists()
                        || \App\Services\UniqueDocumentNumberService::serialTaken($core)
                    );
                } elseif ($doc->doc_type === \App\Models\DuplicateNewDocument::TYPE_MARKSHEET) {
                    $prefix = 'DM/' . $year . '/';
                    do {
                        $dupNo = $prefix . str_pad((string) random_int(0, 999999), 6, '0', STR_PAD_LEFT);
                    } while (\App\Models\DuplicateNewDocument::where('duplicate_no', $dupNo)->exists()
                        || \App\Services\UniqueDocumentNumberService::serialTaken(substr($dupNo, strrpos($dupNo, '/') + 1)));
                } elseif (($certKey = \App\Models\DuplicateNewDocument::certKeyFor($doc->doc_type)) !== null) {
                    // Six certificate documents — dedicated duplicate prefixes.
                    $prefix = match ($certKey) {
                        'provisional' => 'DPV/',
                        'character' => 'DCH/',
                        'bonafide' => 'DBN/',
                        'transfer' => 'DTC/',
                        'course_completion' => 'DCC/',
                        default => 'DAT/',
                    } . $year . '/';
                    do {
                        $dupNo = $prefix . str_pad((string) random_int(0, 999999), 6, '0', STR_PAD_LEFT);
                    } while (\App\Models\DuplicateNewDocument::where('duplicate_no', $dupNo)->exists()
                        || \App\Services\UniqueDocumentNumberService::serialTaken(substr($dupNo, strrpos($dupNo, '/') + 1)));
                } else {
                    $prefix = 'CD/' . $year . '/';
                    do {
                        $dupNo = $prefix . str_pad((string) random_int(0, 999999), 6, '0', STR_PAD_LEFT);
                    } while (\App\Models\DuplicateNewDocument::where('duplicate_no', $dupNo)->exists()
                        || \App\Services\UniqueDocumentNumberService::serialTaken(substr($dupNo, strrpos($dupNo, '/') + 1)));
                }

                $doc->date_of_issue = $issueDate->format('Y-m-d');
                $doc->duplicate_no = $dupNo;
                // Keep the charged amount on the document, even when the
                // request was raised before the fee was configured.
                if (isset($docFees[$doc->id])) {
                    $doc->fee = $docFees[$doc->id];
                }
                $doc->save();
            }

            $app->status = \App\Models\DuplicateNewApplication::STATUS_APPROVED;
            $this->registerDuplicateAuth($app);
            $app->wallet_txn_id = $txn->id;
            $app->total_amount = $fee;
            $app->approved_at = now();
            $app->save();

            return response()->json([
                'status' => 200,
                'message' => 'Duplicate application approved. Fee Rs ' . number_format($fee, 2) . ' debited from the institute wallet.',
            ]);
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return response()->json(['status' => 404, 'message' => 'Application not found.'], 404);
        } catch (\Exception $e) {
            return response()->json(['status' => 500, 'message' => 'Error: ' . $e->getMessage()], 500);
        }
    }

    public function RejectNewDuplicate(Request $request)
    {
        $request->validate(['id' => 'required|integer', 'reason' => 'required|string']);
        try {
            $app = \App\Models\DuplicateNewApplication::findOrFail($request->id);
            if ($app->status !== \App\Models\DuplicateNewApplication::STATUS_REQUEST) {
                return response()->json(['status' => 422, 'message' => 'This application is not awaiting approval.'], 422);
            }
            $app->status = \App\Models\DuplicateNewApplication::STATUS_REJECTED;
            $app->rejection_reason = trim($request->reason);
            $app->save();
            return response()->json(['status' => 200, 'message' => 'Application rejected.']);
        } catch (\Exception $e) {
            return response()->json(['status' => 500, 'message' => 'Error: ' . $e->getMessage()], 500);
        }
    }

    public function AdminViewNewDuplicate($dupId)
    {
        $doc = \App\Models\DuplicateNewDocument::with('application')->findOrFail($dupId);
        if ($doc->application->status !== \App\Models\DuplicateNewApplication::STATUS_APPROVED) {
            abort(404, 'Duplicate not approved.');
        }

        $controller = new \App\Http\Controllers\InstituteController();

        return $controller->renderNewDuplicatePublic($doc, true);
    }

    /**
     * New-student document fee screen — fetch the single global row.
     */
    public function FetchNewDocumentFees(Request $request)
    {
        try {
            $fee = \App\Models\DocumentFeeNew::globalRow();

            return response()->json(['status' => 200, 'data' => [$fee]]);
        } catch (\Exception $e) {
            return response()->json(['status' => 500, 'message' => 'Error: ' . $e->getMessage()], 500);
        }
    }

    /**
     * New-student document fee screen — save the single global row.
     */
    public function SaveNewDocumentFee(Request $request)
    {
        $validated = $request->validate([
            'transcript_new_fee'         => 'required|numeric|min:0',
            'transcript_duplicate_fee'   => 'required|numeric|min:0',
            'marksheet_duplicate_fee'    => 'required|numeric|min:0',
            'certificate_duplicate_fee'  => 'required|numeric|min:0',
            'lor_new_fee'                => 'required|numeric|min:0',
            'lor_duplicate_fee'          => 'required|numeric|min:0',
            'moi_new_fee'                => 'required|numeric|min:0',
            'moi_duplicate_fee'          => 'required|numeric|min:0',
            'consolidated_new_fee'       => 'required|numeric|min:0',
            'consolidated_duplicate_fee' => 'required|numeric|min:0',
            'migration_new_fee'          => 'required|numeric|min:0',
            'migration_duplicate_fee'    => 'required|numeric|min:0',
            // Six certificate documents (provisional/character/bonafide/transfer/
            // course-completion/attendance) — same normal + express fee pair
            'provisional_new_fee'                => 'required|numeric|min:0',
            'provisional_duplicate_fee'          => 'required|numeric|min:0',
            'character_new_fee'                  => 'required|numeric|min:0',
            'character_duplicate_fee'            => 'required|numeric|min:0',
            'bonafide_new_fee'                   => 'required|numeric|min:0',
            'bonafide_duplicate_fee'             => 'required|numeric|min:0',
            'transfer_new_fee'                   => 'required|numeric|min:0',
            'transfer_duplicate_fee'             => 'required|numeric|min:0',
            'course_completion_new_fee'          => 'required|numeric|min:0',
            'course_completion_duplicate_fee'    => 'required|numeric|min:0',
            'provisional_new_fee_express'        => 'required|numeric|min:0',
            'provisional_duplicate_fee_express'  => 'required|numeric|min:0',
            'character_new_fee_express'          => 'required|numeric|min:0',
            'character_duplicate_fee_express'    => 'required|numeric|min:0',
            'bonafide_new_fee_express'           => 'required|numeric|min:0',
            'bonafide_duplicate_fee_express'     => 'required|numeric|min:0',
            'transfer_new_fee_express'           => 'required|numeric|min:0',
            'transfer_duplicate_fee_express'     => 'required|numeric|min:0',
            'course_completion_new_fee_express'       => 'required|numeric|min:0',
            'course_completion_duplicate_fee_express' => 'required|numeric|min:0',
            // The attendance document is now the subject-wise Attendance Record
            // (hours + auto %), priced under attendance_record_*. The old
            // attendance-certificate fee fields (attendance_new_fee etc.) are not
            // offered any more and are not required here.
            'attendance_record_new_fee'         => 'required|numeric|min:0',
            'attendance_record_new_fee_express' => 'required|numeric|min:0',
            'attendance_record_duplicate_fee'         => 'required|numeric|min:0',
            'attendance_record_duplicate_fee_express' => 'required|numeric|min:0',
            // Express mode fees (0 = express not offered for that document)
            'transcript_new_fee_express'         => 'required|numeric|min:0',
            'transcript_duplicate_fee_express'   => 'required|numeric|min:0',
            'marksheet_duplicate_fee_express'    => 'required|numeric|min:0',
            'certificate_duplicate_fee_express'  => 'required|numeric|min:0',
            'lor_new_fee_express'                => 'required|numeric|min:0',
            'lor_duplicate_fee_express'          => 'required|numeric|min:0',
            'moi_new_fee_express'                => 'required|numeric|min:0',
            'moi_duplicate_fee_express'          => 'required|numeric|min:0',
            'consolidated_new_fee_express'       => 'required|numeric|min:0',
            'consolidated_duplicate_fee_express' => 'required|numeric|min:0',
            'migration_new_fee_express'          => 'required|numeric|min:0',
            'migration_duplicate_fee_express'    => 'required|numeric|min:0',
        ],
        [
            'transcript_new_fee.required' => 'Transcript new fee is required.',
            'lor_new_fee.required'        => 'LOR new fee is required.',
            'moi_new_fee.required'        => 'MOI new fee is required.',
            'consolidated_new_fee.required' => 'Consolidated Marksheet new fee is required.',
            'migration_new_fee.required'  => 'Migration Card new fee is required.',
        ]);

        try {
            $fee = \App\Models\DocumentFeeNew::globalRow();
            $fee->update($validated);

            return response()->json(['status' => 200, 'message' => 'New-student document fees saved successfully.']);
        } catch (\Exception $e) {
            return response()->json(['status' => 500, 'message' => 'Error: ' . $e->getMessage()], 500);
        }
    }

    // ─────────────────────────── PLEDGE MANAGEMENT ───────────────────────────

    /**
     * List pledges for the admin panel (filterable by status + search).
     */
    public function FetchPledges(Request $request)
    {
        $query = \App\Models\Pledge::query();

        if ($request->filled('status')) {
            $status = strtolower($request->status);
            if ($status === 'pending') {
                $query->where('status', 'pending');
            } elseif ($status === 'rejected') {
                $query->where('status', 'rejected');
            } else {
                $query->where('status', $status);
            }
        }

        if ($request->filled('search')) {
            $s = $request->search;
            $query->where(function ($q) use ($s) {
                $q->where('pledge_no', 'like', "%{$s}%")
                    ->orWhere('name', 'like', "%{$s}%")
                    ->orWhere('mobile_no', 'like', "%{$s}%");
            });
        }

        $pledges = $query->orderByDesc('id')
            ->get()
            ->map(fn ($p) => [
                'id' => $p->id,
                'pledge_no' => $p->pledge_no,
                'name' => $p->name,
                'father_name' => $p->father_name,
                'mother_name' => $p->mother_name,
                'mobile_no' => $p->mobile_no,
                'email' => $p->email,
                'dob' => $p->dob ? $p->dob->format('d-m-Y') : '',
                'nationality' => $p->nationality,
                'gender' => $p->gender,
                'religion' => $p->religion,
                'address' => trim("Village: {$p->village}, Post: {$p->post}, City: {$p->city}, District: {$p->district}, State: {$p->state} - {$p->pin}", ', '),
                'professional_qualification' => $p->professional_qualification,
                'pledge_field' => $p->pledge_field,
                'profile' => $p->profile_picture,
                'payment_mode' => $p->payment_mode,
                'payment_transaction_id' => $p->payment_transaction_id,
                'payment_document' => $p->payment_document,
                'payment_status' => $p->payment_status,
                'status' => $p->status,
                'rejected_reason' => $p->rejected_reason,
                'created_at' => $p->created_at?->format('d-m-Y H:i'),
            ]);

        return response()->json($pledges);
    }

    /**
     * Approve a pledge — unlocks certificate download for the pledger.
     */
    public function ApprovePledge(Request $request)
    {
        $request->validate(['id' => 'required|integer'], [
            'id.required' => 'Please select pledge id.',
            'id.integer' => 'Pledge id should be integer.',
        ]);

        $pledge = \App\Models\Pledge::find($request->id);
        if (!$pledge) {
            return response()->json(['status' => 404, 'message' => 'Pledge not found.'], 404);
        }

        $pledge->status = 'approved';
        $pledge->approved_at = now();
        $pledge->save();

        \App\Support\FormNotifier::statusChanged('pledge', true, $pledge->email, $pledge->name, $pledge->pledge_no, [],
            null, 'You can now download your pledge certificate from our website using your mobile number.');

        return response()->json(['status' => 200, 'message' => 'Pledge approved successfully! The pledger can now download the certificate with their mobile number.']);
    }

    /**
     * Reject a pledge with a reason. Rejecting frees the mobile number so
     * the person can submit a fresh pledge.
     */
    public function RejectPledge(Request $request)
    {
        $validated = $request->validate(
            ['id' => 'required|integer', 'val' => 'required|string'],
            [
                'id.required' => 'Please select pledge id.',
                'id.integer' => 'Pledge id should be integer.',
                'val.required' => 'Please write the reason for rejecting the pledge.',
                'val.string' => 'Rejection reason should be a string.',
            ],
        );

        $pledge = \App\Models\Pledge::find($validated['id']);
        if (!$pledge) {
            return response()->json(['status' => 404, 'message' => 'Pledge not found.'], 404);
        }

        $pledge->status = 'rejected';
        $pledge->rejected_reason = $validated['val'];
        $pledge->save();

        \App\Support\FormNotifier::statusChanged('pledge', false, $pledge->email, $pledge->name, $pledge->pledge_no, [], $validated['val'],
            'You may submit a new pledge with the same mobile number.');

        return response()->json(['status' => 200, 'message' => 'Pledge rejected successfully!']);
    }

    /**
     * Delete a pledge application.
     */
    public function DeletePledge(Request $request)
    {
        $request->validate(['id' => 'required|integer'], [
            'id.required' => 'Please select pledge id.',
            'id.integer' => 'Pledge id should be integer.',
        ]);

        $pledge = \App\Models\Pledge::find($request->id);
        if (!$pledge) {
            return response()->json(['status' => 404, 'message' => 'Pledge not found.'], 404);
        }

        if ($pledge->profile_picture) {
            Storage::disk('public')->delete($pledge->profile_picture);
        }
        if ($pledge->payment_document) {
            Storage::disk('public')->delete($pledge->payment_document);
        }
        $pledge->delete();

        return response()->json(['status' => 200, 'message' => 'Pledge deleted successfully!']);
    }

    /**
     * Get the global pledge amount (admin view).
     */
    public function GetPledgeSetting(Request $request)
    {
        return response()->json([
            'status' => 200,
            'pledge_amount' => \App\Models\PledgeSetting::amount(),
        ]);
    }

    /**
     * Save the global pledge amount shown on the public pledge form.
     */
    public function SavePledgeSetting(Request $request)
    {
        $validated = $request->validate(
            ['pledge_amount' => 'required|numeric|min:0|max:99999999.99'],
            [
                'pledge_amount.required' => 'Please enter the pledge amount.',
                'pledge_amount.numeric' => 'Pledge amount must be a number.',
                'pledge_amount.min' => 'Pledge amount cannot be negative.',
                'pledge_amount.max' => 'Pledge amount is too large.',
            ],
        );

        \App\Models\PledgeSetting::globalRow()->update([
            'pledge_amount' => $validated['pledge_amount'],
        ]);

        return response()->json(['status' => 200, 'message' => 'Pledge amount saved successfully! It is now shown on the public pledge form.']);
    }

    /**
     * Admin downloads a pledge certificate PDF (approved pledges only) —
     * same PDF as the public download, opened in a new tab.
     */
    public function AdminPledgeCertificate($id)
    {
        $pledge = \App\Models\Pledge::where('id', $id)->where('status', 'approved')->first();
        if (!$pledge) {
            abort(404, 'Approved pledge not found.');
        }

        $logoBase64 = 'data:image/png;base64,' . base64_encode(file_get_contents(public_path('assets/images/logo.png')));

        $photoBase64 = null;
        if ($pledge->profile_picture && Storage::disk('public')->exists($pledge->profile_picture)) {
            $ext = strtolower(pathinfo($pledge->profile_picture, PATHINFO_EXTENSION));
            $mime = in_array($ext, ['jpg', 'jpeg']) ? 'jpeg' : $ext;
            $photoBase64 = 'data:image/' . $mime . ';base64,' . base64_encode(file_get_contents(Storage::disk('public')->path($pledge->profile_picture)));
        }

        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('studentsupport.pledge-certificate-pdf', [
            'pledge' => $pledge,
            'logoBase64' => $logoBase64,
            'photoBase64' => $photoBase64,
            'currentDate' => date('d-m-Y'),
        ]);
        $pdf->setPaper('A4', 'portrait');

        return response($pdf->output(), 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'inline; filename="pledge-certificate-' . $pledge->pledge_no . '.pdf"',
        ]);
    }
    // ═══════════════════════════════════════════════════════════════════
    // ─────────────────────────── ENROLLMENT VERIFICATION MANAGEMENT ───────────────────────────

    /**
     * List enrollment verification requests for the admin panel
     * (filterable by status + search).
     */
    public function FetchEnrollmentVerifications(Request $request)
    {
        $query = \App\Models\EnrollmentVerification::query();

        if ($request->filled('status')) {
            $status = strtolower($request->status);
            if (in_array($status, ['pending', 'approved', 'rejected'], true)) {
                $query->where('status', $status);
            }
        }

        if ($request->filled('search')) {
            $s = $request->search;
            $query->where(function ($q) use ($s) {
                $q->where('application_no', 'like', "%{$s}%")
                    ->orWhere('ref_no', 'like', "%{$s}%")
                    ->orWhere('applicant_name', 'like', "%{$s}%")
                    ->orWhere('candidate_name', 'like', "%{$s}%")
                    ->orWhere('enrollment_no', 'like', "%{$s}%")
                    ->orWhere('mobile_no', 'like', "%{$s}%");
            });
        }

        $verifications = $query->orderByDesc('id')
            ->get()
            ->map(fn ($v) => [
                'id' => $v->id,
                'application_no' => $v->application_no,
                'ref_no' => $v->ref_no,
                'applicant_name' => $v->applicant_name,
                'relationship' => $v->relationship,
                'organisation_name' => $v->organisation_name,
                'designation' => $v->designation,
                'email' => $v->email,
                'verification_for' => $v->verification_for,
                'mobile_no' => $v->mobile_no,
                'candidate_name' => $v->candidate_name,
                'enrollment_no' => $v->enrollment_no,
                'marksheet_degree_no' => $v->marksheet_degree_no,
                'address' => $v->address,
                'send_via_mail' => (bool) $v->send_via_mail,
                'send_via_post' => (bool) $v->send_via_post,
                'verification_document' => $v->verification_document,
                'id_proof' => $v->id_proof,
                'fee_amount' => $v->fee_amount,
                'payment_mode' => $v->payment_mode,
                'payment_transaction_id' => $v->payment_transaction_id,
                'payment_document' => $v->payment_document,
                'payment_status' => $v->payment_status,
                'status' => $v->status,
                'rejected_reason' => $v->rejected_reason,
                'approved_at' => $v->approved_at?->format('d-m-Y H:i'),
                'created_at' => $v->created_at?->format('d-m-Y H:i'),
            ]);

        return response()->json($verifications);
    }

    /**
     * Approve an enrollment verification request.
     */
    public function ApproveEnrollmentVerification(Request $request)
    {
        $request->validate(['id' => 'required|integer'], [
            'id.required' => 'Please select verification id.',
            'id.integer' => 'Verification id should be integer.',
        ]);

        $verification = \App\Models\EnrollmentVerification::find($request->id);
        if (!$verification) {
            return response()->json(['status' => 404, 'message' => 'Enrollment verification not found.'], 404);
        }

        // The reference number is issued the first time a request is approved.
        if (!$verification->ref_no) {
            $verification->ref_no = $this->uniqueEnrollmentVerificationRefNo();
        }
        $verification->status = 'approved';
        $verification->approved_at = now();
        $verification->save();

        \App\Support\FormNotifier::statusChanged('enrollment verification request', true, $verification->email, $verification->applicant_name, $verification->application_no,
            ['Reference no.' => $verification->ref_no, 'Candidate' => $verification->candidate_name]);

        return response()->json(['status' => 200, 'message' => 'Enrollment verification approved successfully! Reference number: ' . $verification->ref_no]);
    }

    /**
     * Reject an enrollment verification request with a reason.
     */
    public function RejectEnrollmentVerification(Request $request)
    {
        $validated = $request->validate(
            ['id' => 'required|integer', 'val' => 'required|string'],
            [
                'id.required' => 'Please select verification id.',
                'id.integer' => 'Verification id should be integer.',
                'val.required' => 'Please write the reason for rejecting the verification.',
                'val.string' => 'Rejection reason should be a string.',
            ],
        );

        $verification = \App\Models\EnrollmentVerification::find($validated['id']);
        if (!$verification) {
            return response()->json(['status' => 404, 'message' => 'Enrollment verification not found.'], 404);
        }

        $verification->status = 'rejected';
        $verification->rejected_reason = $validated['val'];
        $verification->save();

        \App\Support\FormNotifier::statusChanged('enrollment verification request', false, $verification->email, $verification->applicant_name, $verification->application_no,
            ['Candidate' => $verification->candidate_name], $validated['val']);

        return response()->json(['status' => 200, 'message' => 'Enrollment verification rejected successfully!']);
    }

    /**
     * Delete an enrollment verification request (and its uploaded files).
     */
    public function DeleteEnrollmentVerification(Request $request)
    {
        $request->validate(['id' => 'required|integer'], [
            'id.required' => 'Please select verification id.',
            'id.integer' => 'Verification id should be integer.',
        ]);

        $verification = \App\Models\EnrollmentVerification::find($request->id);
        if (!$verification) {
            return response()->json(['status' => 404, 'message' => 'Enrollment verification not found.'], 404);
        }

        foreach (['verification_document', 'id_proof', 'payment_document'] as $fileField) {
            if ($verification->{$fileField}) {
                Storage::disk('public')->delete($verification->{$fileField});
            }
        }
        $verification->delete();

        return response()->json(['status' => 200, 'message' => 'Enrollment verification deleted successfully!']);
    }

    /**
     * Generate a unique reference number issued on approval: EVF + 7 digits.
     */
    private function uniqueEnrollmentVerificationRefNo(): string
    {
        do {
            $no = 'EVF' . random_int(1000000, 9999999);
        } while (\App\Models\EnrollmentVerification::where('ref_no', $no)->exists());

        return $no;
    }

    /**
     * Get the global enrollment verification fee (admin view).
     */
    public function GetEnrollmentVerificationFee(Request $request)
    {
        return response()->json([
            'status' => 200,
            'fee_amount' => \App\Models\EnrollmentVerificationSetting::fee(),
        ]);
    }

    /**
     * Save the global enrollment verification fee. Government applicants are
     * never charged, whatever this value is.
     */
    public function SaveEnrollmentVerificationFee(Request $request)
    {
        $validated = $request->validate(
            ['fee_amount' => 'required|numeric|min:0|max:99999999.99'],
            [
                'fee_amount.required' => 'Please enter the verification fee.',
                'fee_amount.numeric' => 'Verification fee must be a number.',
                'fee_amount.min' => 'Verification fee cannot be negative.',
                'fee_amount.max' => 'Verification fee is too large.',
            ],
        );

        \App\Models\EnrollmentVerificationSetting::globalRow()->update([
            'fee_amount' => $validated['fee_amount'],
        ]);

        return response()->json(['status' => 200, 'message' => 'Verification fee saved successfully! It is now shown on the public enrollment verification form.']);
    }

    // ATTENDANCE RECORDS (22-26 + new) — admin side of the transcript flow.
    // ═══════════════════════════════════════════════════════════════════

    /** Admin attendance lists per tab (both cohorts via ?section=). */
    public function FetchAttendanceRecords(Request $request)
    {
        $request->validate(['section' => 'required|in:22_26,new']);
        $section = $request->section;

        try {
            $tab = $request->get('tab', 'request');
            $service = new \App\Services\AttendanceRecordService();

            $query = \App\Models\AttendanceRecord::where('section', $section);
            if ($tab === 'request') {
                $query->where('status', \App\Models\AttendanceRecord::STATUS_REQUEST);
            } elseif ($tab === 'pending') {
                $query->whereIn('status', [
                    \App\Models\AttendanceRecord::STATUS_PENDING,
                    \App\Models\AttendanceRecord::STATUS_SUBMITTED,
                ]);
            } elseif ($tab === 'approved') {
                $query->where('status', \App\Models\AttendanceRecord::STATUS_APPROVED);
            } else {
                return response()->json(['status' => 422, 'message' => 'Invalid tab.'], 422);
            }

            if ($request->filled('institute')) {
                $query->where('institute_name', $request->institute);
            }

            $perPage = max(1, min(100, (int) $request->get('per_page', 10)));
            $page = max(1, (int) $request->get('page', 1));
            $paged = $query->orderByDesc('id')->paginate($perPage, ['*'], 'page', $page);

            // Attendance certificates exist only for 22-26 / new students, so the
            // registry Document Serial No. always replaces the legacy number (§14).
            // mapForDisplay: an Attendance Record and an Attendance Certificate
            // share code AT, so a record can resolve to the certificate's row —
            // the printed page already resolves source → logical, and this keeps
            // the list in step with it (2 queries, never N+1).
            $authSvc = app(\App\Services\DocumentAuthenticationService::class);
            $authMap = $authSvc->mapForDisplay($paged->getCollection(), 'AT');

            $rows = $paged->getCollection()->map(function ($r) use ($tab, $service, $authSvc, $authMap) {
                $row = [
                    'id' => $r->id,
                    'section' => $r->section,
                    'section_label' => $r->sectionLabel(),
                    'institute_id' => $r->institute_id,
                    'institute_name' => $r->institute_name,
                    'enrollment_no' => $r->enrollment_no,
                    'student_name' => $r->student_name,
                    'course' => $r->course,
                    'status' => $r->status,
                    'document_serial_no' => $authSvc->serialFromMap($authMap, $r),
                    'issue_date' => $r->issue_date ? \Carbon\Carbon::parse($r->issue_date)->format('d-m-Y') : null,
                    'amount' => $r->amount !== null ? (float) $r->amount : null,
                    'total_percentage' => $r->total_percentage !== null ? (float) $r->total_percentage : null,
                    'rejection_reason' => $r->rejection_reason,
                    'requested_at' => $r->requested_at ? $r->requested_at->format('d-m-Y h:i A') : null,
                    'request_approved_at' => $r->request_approved_at ? $r->request_approved_at->format('d-m-Y h:i A') : null,
                    'attendance_submitted_at' => $r->attendance_submitted_at ? $r->attendance_submitted_at->format('d-m-Y h:i A') : null,
                    'approved_at' => $r->approved_at ? $r->approved_at->format('d-m-Y h:i A') : null,
                    'subjects_count' => $r->subjects()->count(),
                    'hours_filled' => $r->subjects()
                        ->whereNotNull('theory_hours')->whereNotNull('practical_hours')->count(),
                ];

                // Live eligibility + fee preview for the request / pending tabs,
                // so admin sees the blockers before clicking approve.
                if ($tab === 'request' || $tab === 'pending') {
                    $student = $service->studentFor($r->enrollment_no, $r->section);
                    $checks = $student ? $service->transcriptServiceFor($r->section)->eligibilityChecks($student) : null;
                    $fee = $service->resolveFee($r->section, $r->mode ?? 'normal');
                    $row['eligible'] = $checks ? collect($checks)->every(fn ($c) => $c['ok']) : false;
                    $row['checks'] = $checks ? array_values($checks) : null;
                    $row['fee'] = $fee;
                    $row['fee_configured'] = $fee > 0;
                    $row['has_approved_record'] = \App\Models\AttendanceRecord::hasApproved($r->enrollment_no, $r->section);
                }

                return $row;
            })->values();

            return response()->json([
                'status' => 200,
                'data' => $rows,
                'pagination' => [
                    'current_page' => $paged->currentPage(),
                    'per_page' => $paged->perPage(),
                    'total' => $paged->total(),
                    'last_page' => $paged->lastPage(),
                ],
            ]);
        } catch (\Exception $e) {
            return response()->json(['status' => 500, 'message' => 'Error: ' . $e->getMessage()], 500);
        }
    }

    /**
     * Approve an attendance REQUEST: eligibility, fee, wallet debit, then freeze
     * the subject rows (with syllabus hour ceilings) for the institute's entry.
     */
    public function ApproveAttendanceRequest(Request $request)
    {
        $request->validate(['id' => 'required|integer']);

        try {
            $record = \App\Models\AttendanceRecord::findOrFail($request->id);

            if ($record->status !== \App\Models\AttendanceRecord::STATUS_REQUEST) {
                return response()->json(['status' => 422, 'message' => 'This attendance record request is not awaiting approval.'], 422);
            }

            if (\App\Models\AttendanceRecord::hasApproved($record->enrollment_no, $record->section)) {
                return response()->json(['status' => 422, 'message' => 'An attendance record is already approved for this student (duplicates are not allowed).'], 422);
            }

            if (\App\Models\AttendanceRecord::where('enrollment_no', $record->enrollment_no)
                ->where('section', $record->section)
                ->whereIn('status', [
                    \App\Models\AttendanceRecord::STATUS_REQUEST,
                    \App\Models\AttendanceRecord::STATUS_PENDING,
                    \App\Models\AttendanceRecord::STATUS_SUBMITTED,
                ])
                ->where('id', '!=', $record->id)
                ->exists()) {
                return response()->json(['status' => 422, 'message' => 'Another attendance record request for this student is already in progress.'], 422);
            }

            $service = new \App\Services\AttendanceRecordService();
            $student = $service->studentFor($record->enrollment_no, $record->section);
            if (!$student) {
                return response()->json(['status' => 422, 'message' => 'Student not found for this enrollment.'], 422);
            }

            $checks = $service->transcriptServiceFor($record->section)->eligibilityChecks($student);
            $failing = array_values(array_filter($checks, fn ($c) => !$c['ok']));
            if (count($failing) > 0) {
                $labels = array_map(fn ($c) => $c['label'] . ': ' . $c['message'], $failing);
                return response()->json(['status' => 'not_eligible', 'message' => 'Cannot approve — ' . implode(' | ', $labels)], 422);
            }

            $fee = $service->resolveFee($record->section, $record->mode ?? 'normal');
            if ($fee <= 0) {
                return response()->json([
                    'status' => 'fee_not_configured',
                    'message' => 'Attendance record fee is not configured in the '
                        . ($record->section === 'new' ? 'New Student' : '22-26')
                        . ' Document Fee screen. Set it first.',
                ], 422);
            }

            $institute = \App\Models\AddInstitute::find($record->institute_id);
            if (!$institute) {
                return response()->json(['status' => 422, 'message' => 'Institute not found for this request.'], 422);
            }

            $walletService = new \App\Services\WalletService();
            if (!$walletService->hasSufficientBalance($institute->id, $fee)) {
                $currentBalance = $walletService->getOrCreateWallet($institute->id)->balance;
                return response()->json([
                    'status' => 'insufficient_wallet',
                    'message' => "Institute wallet has insufficient balance. Current: Rs {$currentBalance}, Required: Rs {$fee}. Please top-up first.",
                ], 422);
            }

            try {
                $txn = $walletService->debit(
                    $institute->id,
                    $fee,
                    $service->purposeFor($record->section),
                    $record->enrollment_no,
                    'admin',
                    Auth::guard('admin')->id(),
                    $service->documentLabel($record->section) . ' fee for '
                        . $record->student_name . ' (' . $record->enrollment_no . ')',
                    $record->mode ?? 'normal'
                );
            } catch (\App\Exceptions\InsufficientWalletBalanceException $e) {
                $currentBalance = $walletService->getOrCreateWallet($institute->id)->balance;
                return response()->json([
                    'status' => 'insufficient_wallet',
                    'message' => "Institute wallet has insufficient balance. Current: Rs {$currentBalance}, Required: Rs {$fee}. Approval was not saved.",
                ], 422);
            }

            // Freeze the subjects + their syllabus hour ceilings. The institute
            // can now enter hours against those ceilings.
            $created = $service->snapshotSubjects($record, $record->enrollment_no, $record->section);
            if ($created === 0) {
                // No approved-year subjects means there is nothing to record;
                // roll the debit back rather than approve an empty document.
                $walletService->credit(
                    $institute->id,
                    $fee,
                    $service->purposeFor($record->section),
                    'Refund: attendance record had no subjects to record',
                    'admin',
                    Auth::guard('admin')->id(),
                    (string) $record->id
                );
                \App\Models\WalletTransaction::where('id', $txn->id)->delete();

                return response()->json([
                    'status' => 422,
                    'message' => 'This student has no approved-year subjects yet, so there is nothing to record attendance against. Approval was not saved and the fee was refunded.',
                ], 422);
            }

            $record->status = \App\Models\AttendanceRecord::STATUS_PENDING;
            $record->amount = $fee;
            $record->wallet_txn_id = $txn->id;
            $record->request_approved_at = now();
            $record->rejection_reason = null;
            $record->save();

            return response()->json([
                'status' => 200,
                'message' => 'Attendance record request approved. Fee Rs ' . number_format($fee, 2)
                    . ' debited from the institute wallet. The institute can now enter subject hours.',
                'subjects' => $created,
            ]);
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return response()->json(['status' => 404, 'message' => 'Attendance record not found.'], 404);
        } catch (\Exception $e) {
            return response()->json(['status' => 500, 'message' => 'Error: ' . $e->getMessage()], 500);
        }
    }

    /**
     * Reject an attendance request outright, or send a submitted record back to
     * the institute with a reason — same two-way semantics as the transcript.
     */
    public function RejectAttendanceRecord(Request $request)
    {
        $request->validate([
            'id' => 'required|integer',
            'reason' => 'required|string|max:500',
        ]);

        try {
            $record = \App\Models\AttendanceRecord::findOrFail($request->id);

            if (!in_array($record->status, [
                \App\Models\AttendanceRecord::STATUS_REQUEST,
                \App\Models\AttendanceRecord::STATUS_SUBMITTED,
            ], true)) {
                return response()->json(['status' => 422, 'message' => 'This attendance record cannot be rejected.'], 422);
            }

            if ($record->status === \App\Models\AttendanceRecord::STATUS_SUBMITTED) {
                $record->status = \App\Models\AttendanceRecord::STATUS_PENDING;
                $record->rejection_reason = $request->reason;
                $record->save();
                $message = 'Attendance record sent back to the institute with the rejection reason.';
            } else {
                $record->status = \App\Models\AttendanceRecord::STATUS_REJECTED;
                $record->rejection_reason = $request->reason;
                $record->save();
                $message = 'Attendance record request rejected.';
            }

            return response()->json(['status' => 200, 'message' => $message]);
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return response()->json(['status' => 404, 'message' => 'Attendance record not found.'], 404);
        } catch (\Exception $e) {
            return response()->json(['status' => 500, 'message' => 'Error: ' . $e->getMessage()], 500);
        }
    }

    /**
     * Final approval: mints the unique attendance number
     * (RAHSC/ATT/{year}/{5 digits}) and the date of issue.
     */
    public function ApproveAttendanceFinal(Request $request)
    {
        $request->validate([
            'id' => 'required|integer',
            'issue_date' => 'required|string',
        ]);

        try {
            $issueDate = \Carbon\Carbon::createFromFormat('d/m/Y', $request->issue_date);
        } catch (\Throwable $e) {
            return response()->json(['status' => 422, 'message' => 'Please enter a valid date of issue (dd/mm/yyyy).'], 422);
        }

        try {
            $record = \App\Models\AttendanceRecord::with('subjects')->findOrFail($request->id);

            if ($record->status !== \App\Models\AttendanceRecord::STATUS_SUBMITTED) {
                return response()->json(['status' => 422, 'message' => 'This attendance record is not waiting for final approval (the institute must fill the hours and send it first).'], 422);
            }

            // Re-run eligibility defensively before final approval.
            $service = new \App\Services\AttendanceRecordService();
            $student = $service->studentFor($record->enrollment_no, $record->section);
            if ($student) {
                $checks = $service->transcriptServiceFor($record->section)->eligibilityChecks($student);
                $failing = array_values(array_filter($checks, fn ($c) => !$c['ok']));
                if (count($failing) > 0) {
                    $labels = array_map(fn ($c) => $c['message'], $failing);
                    return response()->json(['status' => 422, 'message' => 'Eligibility no longer holds: ' . implode(' ', $labels)], 422);
                }
            }

            if ($record->subjects->isEmpty()) {
                return response()->json(['status' => 422, 'message' => 'This attendance record has no subjects.'], 422);
            }

            if ($service->hasMissingHours($record)) {
                return response()->json(['status' => 422, 'message' => 'Some subjects are missing theory/practical hours. Ask the institute to fill them.'], 422);
            }

            do {
                $attendanceNo = 'RAHSC/ATT/' . date('Y') . '/' . str_pad((string) random_int(0, 99999), 5, '0', STR_PAD_LEFT);
            } while (\App\Models\AttendanceRecord::where('attendance_no', $attendanceNo)->exists());

            // Recalculate so the approved percentages always match the approved hours.
            $service->recalculate($record);

            $record->attendance_no = $attendanceNo;
            $record->issue_date = $issueDate->format('Y-m-d');
            $record->status = \App\Models\AttendanceRecord::STATUS_APPROVED;
            $record->approved_at = now();
            $record->save();

            // Document Authentication: mint the public Auth No. for this new
            // Attendance Certificate (section carries old/22_26/new).
            $docAuth = $this->registerDocumentAuth($record, $record->section, 'AT');

            return response()->json([
                'status' => 200,
                'message' => 'Attendance record approved successfully. Serial No: ' . ($docAuth?->document_serial_no ?: '—'),
                'document_serial_no' => $docAuth?->document_serial_no,
            ]);
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return response()->json(['status' => 404, 'message' => 'Attendance record not found.'], 404);
        } catch (\Exception $e) {
            return response()->json(['status' => 500, 'message' => 'Error: ' . $e->getMessage()], 500);
        }
    }

    /** Admin read-only view of the hours the institute entered. */
    public function FetchAttendanceHours($id)
    {
        try {
            $record = \App\Models\AttendanceRecord::with('subjects')
                ->whereIn('status', [
                    \App\Models\AttendanceRecord::STATUS_PENDING,
                    \App\Models\AttendanceRecord::STATUS_SUBMITTED,
                    \App\Models\AttendanceRecord::STATUS_APPROVED,
                ])
                ->findOrFail($id);

            $service = new \App\Services\AttendanceRecordService();

            return response()->json([
                'status' => 200,
                'data' => [
                    'enrollment_no' => $record->enrollment_no,
                    'student_name' => $record->student_name,
                    'course' => $record->course,
                    'institute_name' => $record->institute_name,
                    'section_label' => $record->sectionLabel(),
                    'status' => $record->status,
                    'total_percentage' => $record->total_percentage !== null ? (float) $record->total_percentage : null,
                    'attendance_submitted_at' => $record->attendance_submitted_at
                        ? $record->attendance_submitted_at->format('d-m-Y h:i A')
                        : null,
                    'years' => $service->subjectsByYear($record),
                ],
            ]);
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return response()->json(['status' => 404, 'message' => 'Attendance record not found.'], 404);
        } catch (\Exception $e) {
            return response()->json(['status' => 500, 'message' => 'Error: ' . $e->getMessage()], 500);
        }
    }

    /** Admin printable attendance record page (approved records only). */
    /**
     * Read-only view of an approved attendance record as a printable document on
     * the official GAHSC sheet — the admin panel's design for this document.
     * The institute panel prints its own plain white sheet
     * (institute.226-attendance-record-plain-view).
     */
    public function AdminAttendanceView($id)
    {
        $record = \App\Models\AttendanceRecord::with('subjects')
            ->where('status', \App\Models\AttendanceRecord::STATUS_APPROVED)
            ->findOrFail($id);

        // Subject rows grouped per approved term, plus the overall percentage —
        // the same shape the entry/review screens use.
        $data = (new \App\Services\AttendanceRecordService())->buildViewData($record);

        return view('admindashboard.documents.attendance-record-view', $data);
    }

    public function AdminAttendancePrint($id)
    {
        $record = \App\Models\AttendanceRecord::with('subjects')
            ->where('status', \App\Models\AttendanceRecord::STATUS_APPROVED)
            ->findOrFail($id);

        $data = (new \App\Services\AttendanceRecordService())->buildViewData($record);

        return view('attendance.record-print', $data);
    }

    /**
     * ─── ONLINE AFFILIATION (Institute Zone) ───────────────────────────────
     * The public affiliation form saves an AffiliationApplication. These
     * endpoints back Admin Panel → Institute Zone → online affiliation → form:
     * the applications pane, its list, one application in full, the
     * approve/reject decision and the uploaded documents.
     */
    public function AffiliationApplicationsPage()
    {
        return view('admindashboard.affiliation-applications', [
            'statuses' => \App\Models\AffiliationApplication::STATUSES,
        ]);
    }

    public function FetchAffiliationApplications(Request $request)
    {
        $status = (string) $request->query('status', 'pending');
        $search = trim((string) $request->query('search', ''));

        $query = \App\Models\AffiliationApplication::query()->orderByDesc('id');

        if (isset(\App\Models\AffiliationApplication::STATUSES[$status])) {
            $query->where('status', $status);
        }

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('reference', 'like', '%' . $search . '%')
                    ->orWhere('org_name', 'like', '%' . $search . '%')
                    ->orWhere('email', 'like', '%' . $search . '%')
                    ->orWhere('phone', 'like', '%' . $search . '%');
            });
        }

        $applications = $query->get()->map(function ($application) {
            return [
                'id' => $application->id,
                'reference' => $application->reference,
                'org_name' => $application->org_name,
                'email' => $application->email,
                'phone' => $application->phone,
                'state' => $application->state,
                'head_name' => $application->head_name,
                'status' => $application->status,
                'is_read' => (bool) $application->is_read,
                'submitted_at' => $application->created_at?->timezone('Asia/Kolkata')->format('d M Y, h:i A'),
            ];
        });

        return response()->json([
            'status' => 200,
            'applications' => $applications,
            'counts' => [
                'pending' => \App\Models\AffiliationApplication::where('status', 'pending')->count(),
                'approved' => \App\Models\AffiliationApplication::where('status', 'approved')->count(),
                'rejected' => \App\Models\AffiliationApplication::where('status', 'rejected')->count(),
            ],
        ]);
    }

    public function FetchAffiliationApplication($id)
    {
        $application = \App\Models\AffiliationApplication::find($id);
        if (!$application) {
            return response()->json(['status' => 404, 'message' => 'Application not found.'], 404);
        }

        if (!$application->is_read) {
            $application->is_read = true;
            $application->save();
        }

        return response()->json([
            'status' => 200,
            'application' => $application->reviewPayload(),
            'labels' => \App\Models\AffiliationApplication::fieldLabels(),
            'infra_rows' => \App\Models\AffiliationApplication::infraRows(),
            'infra_cols' => \App\Models\AffiliationApplication::infraCols(),
        ]);
    }

    /**
     * Approve or reject one application. Approving creates the institute (see
     * AffiliationApplication::approve()), so it shows up in View Institute.
     */
    public function UpdateAffiliationApplicationStatus(Request $request)
    {
        $data = $request->validate([
            'id' => 'required|integer',
            'status' => 'required|in:approved,rejected',
            'note' => 'nullable|string|max:2000',
        ]);

        $application = \App\Models\AffiliationApplication::find($data['id']);
        if (!$application) {
            return response()->json(['status' => 404, 'message' => 'Application not found.'], 404);
        }

        if ($data['status'] === 'approved') {
            try {
                $institute = $application->approve($data['note'] ?? null);
            } catch (\RuntimeException $e) {
                return response()->json(['status' => 422, 'message' => $e->getMessage()], 422);
            }

            \App\Support\FormNotifier::statusChanged('affiliation application', true, $application->email, $application->head_name ?: $application->org_name, $application->reference,
                ['Institute' => $institute->institute_name, 'Centre code' => $institute->institute_code],
                null, 'Our office will share your institute panel login details with you separately.');

            return response()->json([
                'status' => 200,
                'message' => 'Application approved. Institute ' . $institute->institute_name
                    . ' was added — centre code ' . $institute->institute_code
                    . ', password ' . $institute->password_show . '.',
                'institute_id' => $institute->id,
            ]);
        }

        $application->reject($data['note'] ?? null);

        \App\Support\FormNotifier::statusChanged('affiliation application', false, $application->email, $application->head_name ?: $application->org_name, $application->reference,
            ['Institute' => $application->org_name], $data['note'] ?? null);

        return response()->json([
            'status' => 200,
            'message' => 'Application rejected.',
        ]);
    }

    public function ToggleAffiliationApplicationRead(Request $request)
    {
        $application = \App\Models\AffiliationApplication::find($request->input('id'));
        if (!$application) {
            return response()->json(['status' => 404, 'message' => 'Application not found.'], 404);
        }

        $application->is_read = !$application->is_read;
        $application->save();

        return response()->json(['status' => 200, 'is_read' => (bool) $application->is_read]);
    }

    /** Download one uploaded document of an application. */
    public function DownloadAffiliationFile($id, $field, $index = 0)
    {
        $application = \App\Models\AffiliationApplication::find($id);
        if (!$application) {
            abort(404);
        }

        $paths = $application->filesFor($field);
        $path = $paths[(int) $index] ?? null;
        if (!$path || !\Illuminate\Support\Facades\Storage::disk('public')->exists($path)) {
            abort(404);
        }

        return \Illuminate\Support\Facades\Storage::disk('public')->download($path);
    }

    /* ─── Online exam form applications (Navbar → Student Support) ──────────
       The public /exam-form form stores ExamFormApplication rows. These
       actions feed the "form" pane: the status tabs, the search, the full
       review of one submission and the approve / reject decision. */

    public function ExamFormApplicationsPage()
    {
        return view('admindashboard.exam-form-applications', [
            'statuses' => \App\Models\ExamFormApplication::STATUSES,
        ]);
    }

    public function FetchExamFormApplications(Request $request)
    {
        $status = (string) $request->query('status', 'pending');
        $search = trim((string) $request->query('search', ''));

        $query = \App\Models\ExamFormApplication::query()->orderByDesc('id');

        if (isset(\App\Models\ExamFormApplication::STATUSES[$status])) {
            $query->where('status', $status);
        }

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('reference', 'like', '%' . $search . '%')
                    ->orWhere('name', 'like', '%' . $search . '%')
                    ->orWhere('email', 'like', '%' . $search . '%')
                    ->orWhere('mobile', 'like', '%' . $search . '%')
                    ->orWhere('enrollment_no', 'like', '%' . $search . '%')
                    ->orWhere('department', 'like', '%' . $search . '%')
                    ->orWhere('course', 'like', '%' . $search . '%');
            });
        }

        $applications = $query->get()->map(function ($application) {
            return [
                'id' => $application->id,
                'reference' => $application->reference,
                'name' => $application->name,
                'email' => $application->email,
                'mobile' => $application->mobile,
                'enrollment_no' => $application->enrollment_no,
                'department' => $application->department,
                'course' => $application->course,
                'status' => $application->status,
                'submitted_at' => $application->created_at?->timezone('Asia/Kolkata')->format('d M Y, h:i A'),
            ];
        });

        return response()->json([
            'status' => 200,
            'applications' => $applications,
            'counts' => [
                'pending' => \App\Models\ExamFormApplication::where('status', 'pending')->count(),
                'approved' => \App\Models\ExamFormApplication::where('status', 'approved')->count(),
                'rejected' => \App\Models\ExamFormApplication::where('status', 'rejected')->count(),
            ],
        ]);
    }

    public function FetchExamFormApplication($id)
    {
        $application = \App\Models\ExamFormApplication::find($id);
        if (!$application) {
            return response()->json(['status' => 404, 'message' => 'Application not found.'], 404);
        }

        return response()->json([
            'status' => 200,
            'application' => $application->reviewPayload(),
            'labels' => \App\Models\ExamFormApplication::fieldLabels(),
            'file_labels' => \App\Models\ExamFormApplication::fileLabels(),
        ]);
    }

    /** Approve or reject one submitted examination form. */
    public function UpdateExamFormApplicationStatus(Request $request)
    {
        $data = $request->validate([
            'id' => 'required|integer',
            'status' => 'required|in:approved,rejected',
            'note' => 'nullable|string|max:2000',
        ]);

        $application = \App\Models\ExamFormApplication::find($data['id']);
        if (!$application) {
            return response()->json(['status' => 404, 'message' => 'Application not found.'], 404);
        }

        if ($data['status'] === 'approved') {
            $application->approve($data['note'] ?? null);

            \App\Support\FormNotifier::statusChanged('examination form', true, $application->email, $application->name, $application->reference,
                ['Course' => $application->course, 'Exam' => trim($application->exam_type . ' ' . $application->term), 'Session' => $application->session],
                null, 'You can download your form any time from the Check Status box on the exam form page.');

            return response()->json([
                'status' => 200,
                'message' => 'Examination form approved.',
            ]);
        }

        $application->reject($data['note'] ?? null);

        \App\Support\FormNotifier::statusChanged('examination form', false, $application->email, $application->name, $application->reference,
            ['Course' => $application->course], $data['note'] ?? null);

        return response()->json([
            'status' => 200,
            'message' => 'Examination form rejected.',
        ]);
    }

    /** Download one uploaded document of a submitted examination form. */
    public function DownloadExamFormFile($id, $field, $index = 0)
    {
        $application = \App\Models\ExamFormApplication::find($id);
        if (!$application) {
            abort(404);
        }

        $paths = $application->filesFor($field);
        $path = $paths[(int) $index] ?? null;
        if (!$path || !\Illuminate\Support\Facades\Storage::disk('public')->exists($path)) {
            abort(404);
        }

        return \Illuminate\Support\Facades\Storage::disk('public')->download($path);
    }
}
