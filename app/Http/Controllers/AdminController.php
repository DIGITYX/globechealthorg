<?php

namespace App\Http\Controllers;

use App\Models\AddInstitute;
use App\Models\AddSign;
use App\Models\Admin;
use App\Models\BlogsContent;
use App\Models\CampusContents;
use App\Models\CourseContent;
use App\Models\CreateCourse;
use App\Models\CreateDepartment;
use App\Models\InstituteStudentPersonalDetails;
use App\Models\LandingContents;
use App\Models\MarksheetSubmit;
use App\Models\MemberContent;
use App\Models\NoticeContent;
use App\Models\OldMarksheetSubmit;
use App\Models\OldStudentfromInstituteNew;
use App\Models\OldStudentfromNew;
use App\Models\OldStudents;
use App\Models\OnlineApplication;
use App\Models\PlacementpartnerContent;
use App\Models\studentacademicdetails;
use App\Models\StudentAcademicPgDetails;
use App\Models\StudentOfflinePayment;
use App\Models\StudentOnlinePayment;
use App\Models\StudentPersonalDetails;
use App\Models\Syllabus;
use App\Models\YoutubeContent;
use Exception;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;
use Illuminate\Validation\ValidationException;

class AdminController extends Controller
{

    public function __construct()
    {
        $this->middleware('auth:admin');
    }

    public function index()
    {
        $onlineApplications = OnlineApplication::with('academicDetails')->get();
        $allDepartments = CreateDepartment::all();
        $institutesdata = AddInstitute::all();
        $adminStudents = StudentPersonalDetails::all();
        $allSyllabuses = Syllabus::all();
        $oldstudents = OldStudents::all();
        $newoldStudents = OldStudentfromNew::all();
        $signdata = AddSign::all();
        $institutestudents = InstituteStudentPersonalDetails::all();
        $instituteOldStudents = OldStudentfromInstituteNew::all();
        $submittedEnrollments = MarksheetSubmit::pluck('enrollment_no')->toArray();
        return view('admindashboard.dashboard', compact('onlineApplications', 'allDepartments', 'institutesdata', 'adminStudents', 'allSyllabuses', 'oldstudents', 'newoldStudents', 'signdata', 'institutestudents', 'instituteOldStudents', 'submittedEnrollments'));
    }

    public function UpdateLandingContent(Request $request)
    {
        $getData = $request->validate([
            'website-headline' => 'required|min:2',
            'website-video-tagline' => 'required',
            'website-video' => 'required|mimes:mp4,avi,mkv|max:1000'
        ], [
            'website-headline.required' => 'The headline is required!',
            'website-headline.min' => 'The headline must be at least 2 characters long!',
            'website-video-tagline.required' => 'The video tagline is required!',
            'website-video.required' => 'A video file is required!',
            'website-video.mimes' => 'The video must be an MP4, AVI, or MKV file!',
            'website-video.max' => 'The video file size must not exceed 1000 KB!',

        ]);

        $matchData = [
            'landing_headline' => $getData['website-headline'],
            'landing_videotagline' => $getData['website-video-tagline'],
        ];

        if ($request->hasFile('website-video')) {
            $matchData['landing_videofile'] = $request->file('website-video')->store('landingvideo', 'public');
        }

        $landingData = LandingContents::find(6);
        $landingData->update($matchData);

        return response()->json([
            'status' => 'success',
            'message' => 'Landing content updated successfully!'
        ]);
    }

    public function CreateCampusContent(Request $request)
    {
        $getData = $request->validate([
            'website-campus-images-tagline' => 'required|min:2',
            'website-campus-images' => 'required|mimes:png,jpg,jpeg|max:300'
        ], [
            'website-campus-images-tagline.required' => 'The campus images tagline is required!',
            'website-campus-images-tagline.min' => 'The campus images tagline must be at least 2 characters long!',
            'website-campus-images.required' => 'A Img file is required!',
            'website-campus-images.mimes' => 'The file must be an png, jpg, or jpeg file!',
            'website-campus-images.max' => 'The Img file size must not exceed 300 KB!',

        ]);

        $matchData = [
            'img_tag' => $getData['website-campus-images-tagline'],
        ];

        if ($request->hasFile('website-campus-images')) {
            $matchData['campus_img'] = $request->file('website-campus-images')->store('landingcampus', 'public');
        }

        CampusContents::create($matchData);

        return response()->json([
            'status' => 'success',
            'message' => 'Campus image added successfully!'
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
                return response()->json(['message' => 'Campus content not found.']);
            }
            $deleteCampuscontent->delete();
            return response()->json(['message' => 'Campus content deleted successfully.']);
        } catch (\Exception $e) {
            return response()->json(['message' => 'An error occurred while deleting the content.']);
        }
    }

    public function UpdateCampusContent($id)
    {
        try {
            $updateCampusContent = CampusContents::find($id);

            if (!$updateCampusContent) {
                return response()->json(['message' => 'Campus content not found.']);
            } else {
                $getData = request()->validate([
                    'update-campus-modal-firstinput' => 'nullable|min:2',
                    'update-campus-modal-secondinput' => 'nullable|mimes:png,jpg,jpeg|max:300',
                ], [
                    'update-campus-modal-firstinput.min' => 'The campus images tagline must be at least 2 characters long!',
                    'update-campus-modal-secondinput.mimes' => 'The file must be an png, jpg, or jpeg file!',
                    'update-campus-modal-secondinput.max' => 'The Img file size must not exceed 300 KB!',
                ]);
                $matchData = [
                    'img_tag' => $getData['update-campus-modal-firstinput'],
                ];

                if (request()->hasFile('update-campus-modal-secondinput')) {
                    if ($updateCampusContent->campus_img) {
                        $oldFilePath = public_path('storage/app/public/' . $updateCampusContent->campus_img);
                        if (file_exists($oldFilePath)) {
                            unlink($oldFilePath);
                        }
                    }

                    $matchData['campus_img'] = request()->file('update-campus-modal-secondinput')->store('landingcampus', 'public');
                }

                $updateCampusContent->update($matchData);
                return response()->json([
                    'status' => 'success',
                    'message' => 'Campus img updated successfully!'
                ]);
            }
        } catch (\Exception $e) {
            return response()->json(['message' => 'An error occurred while updating the img.']);
        }
    }


    public function CreatenoticeContent(Request $request)
    {
        $getData = $request->validate([
            'website-notices-content' => 'required|min:2',
            'website-notices-file' => 'required|mimes:pdf'
        ], [
            'website-notices-content.required' => 'The notices content tagline is required!',
            'website-notices-content.min' => 'The notices content tagline must be at least 2 characters long!',
            'website-notices-file.required' => 'A notices file is required!',
            'website-notices-file.mimes' => 'The file must be an PDF file!',

        ]);

        $matchData = [
            'notice_content' => $getData['website-notices-content'],
        ];

        if ($request->hasFile('website-notices-file')) {
            $matchData['notice_file'] = $request->file('website-notices-file')->store('landingnotice', 'public');
        }

        NoticeContent::create($matchData);

        return response()->json([
            'status' => 'success',
            'message' => 'Notice added successfully!'
        ]);
    }

    public function DeleteNoticeContent($id)
    {
        try {
            $deleteNoticecontent = NoticeContent::find($id);
            if (!$deleteNoticecontent) {
                return response()->json(['message' => 'Campus content not found.']);
            }
            $deleteNoticecontent->delete();
            return response()->json(['message' => 'Campus content deleted successfully.']);
        } catch (\Exception $e) {
            return response()->json(['message' => 'An error occurred while deleting the content.']);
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
                return response()->json(['message' => 'Notice not found.']);
            } else {
                $getData = request()->validate([
                    'update-notice-modal-firstinput' => 'nullable|min:2',
                    'update-notice-modal-secondinput' => 'nullable|mimes:pdf',
                ], [
                    'update-notice-modal-firstinput.min' => 'The notice content must be at least 2 characters long!',
                    'update-notice-modal-secondinput.mimes' => 'The file must be a pdf file!',
                ]);
                $matchData = [
                    'notice_content' => $getData['update-notice-modal-firstinput'],
                ];

                if (request()->hasFile('update-notice-modal-secondinput')) {
                    if ($updateNoticeContent->notice_file) {
                        $oldFilePath = public_path('storage/app/public/' . $updateNoticeContent->notice_file);
                        if (file_exists($oldFilePath)) {
                            unlink($oldFilePath);
                        }
                    }

                    $matchData['notice_file'] = request()->file('update-notice-modal-secondinput')->store('landingnotice', 'public');
                }

                $updateNoticeContent->update($matchData);
                return response()->json([
                    'status' => 'success',
                    'message' => 'Notice updated successfully!'
                ]);
            }
        } catch (\Exception $e) {
            return response()->json(['message' => 'An error occurred while updating the notice.']);
        }
    }

    public function CreatecourseContent(Request $request)
    {
        $getData = $request->validate([
            'website-course-about' => 'required|min:2',
            'website-course-image-tags' => 'required',
            'website-course-image' => 'required|mimes:png,jpg,jpeg|max:300'
        ], [
            'website-course-about.required' => 'The course content is required!',
            'website-course-about.min' => 'The course content must be at least 2 characters long!',
            'website-course-image-tags.required' => 'The course img tags are required!',
            'website-course-image.required' => 'A course img file is required!',
            'website-course-image.mimes' => 'The course img must be an PNG, JPG, JPEG file!',
            'website-course-image.max' => 'The course Img file size must not exceed 300 KB!',

        ]);

        $matchData = [
            'about_course' => $getData['website-course-about'],
            'course_img_tags' => $getData['website-course-image-tags'],
        ];

        if ($request->hasFile('website-course-image')) {
            $matchData['course_img'] = $request->file('website-course-image')->store('landingcourse', 'public');
        }

        CourseContent::create($matchData);

        return response()->json([
            'status' => 'success',
            'message' => 'Course added successfully!'
        ]);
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
                return response()->json(['message' => 'Course content not found.']);
            }
            $deleteCoursecontent->delete();
            return response()->json(['message' => 'Course content deleted successfully.']);
        } catch (\Exception $e) {
            return response()->json(['message' => 'An error occurred while deleting the content.']);
        }
    }

    public function UpdateCourseContent($id)
    {
        try {
            $updateCourseContent = CourseContent::find($id);

            if (!$updateCourseContent) {
                return response()->json(['message' => 'Course not found.']);
            } else {
                $getData = request()->validate([
                    'update-course-modal-firstinput' => 'nullable|min:2',
                    'update-course-modal-thirdinput' => 'nullable|min:2',
                    'update-course-modal-secondinput' => 'nullable|mimes:png,jpg,jpeg|max:300',
                ], [
                    'update-course-modal-firstinput.min' => 'About course must be at least 2 characters long!',
                    'update-course-modal-thirdinput.min' => 'Course image tags must be at least 2 characters long!',
                    'update-course-modal-secondinput.mimes' => 'Course image must be a png jpg or jpeg file!',
                ]);
                $matchData = [
                    'about_course' => $getData['update-course-modal-firstinput'],
                    'course_img_tags' => $getData['update-course-modal-thirdinput'],
                ];

                if (request()->hasFile('update-course-modal-secondinput')) {
                    if ($updateCourseContent->course_img) {
                        $oldFilePath = public_path('storage/app/public/' . $updateCourseContent->course_img);
                        if (file_exists($oldFilePath)) {
                            unlink($oldFilePath);
                        }
                    }

                    $matchData['course_img'] = request()->file('update-course-modal-secondinput')->store('landingcourse', 'public');
                }

                $updateCourseContent->update($matchData);
                return response()->json([
                    'status' => 'success',
                    'message' => 'Course updated successfully!'
                ]);
            }
        } catch (\Exception $e) {
            return response()->json(['message' => 'An error occurred while updating the course content.']);
        }
    }

    public function CreatevideoContent(Request $request)
    {
        $getData = $request->validate([
            'website-youtube-videos-images-tags' => 'required|min:2',
            'website-youtube-videos-url' => 'required|min:2|url',
            'website-video-image' => 'required|mimes:png,jpg,jpeg|max:300'
        ], [
            'website-youtube-videos-images-tags.required' => 'The video content is required!',
            'website-youtube-videos-images-tags.min' => 'The video content must be at least 2 characters long!',
            'website-youtube-videos-url.required' => 'The video url is required!',
            'website-youtube-videos-url.min' => 'The video url must be at least 2 characters long!',
            'website-youtube-videos-url.url' => 'The video url must be valid url!',
            'website-video-image.required' => 'A video img file is required!',
            'website-video-image.mimes' => 'The video img must be an PNG, JPG, JPEG file!',
            'website-video-image.max' => 'The video Img file size must not exceed 300 KB!',

        ]);

        $matchData = [
            'video_img_tag' => $getData['website-youtube-videos-images-tags'],
            'video_url' => $getData['website-youtube-videos-url'],
        ];

        if ($request->hasFile('website-video-image')) {
            $matchData['video_img'] = $request->file('website-video-image')->store('landingyoutubevideos', 'public');
        }

        YoutubeContent::create($matchData);

        return response()->json([
            'status' => 'success',
            'message' => 'Video added successfully!'
        ]);
    }

    public function FetchVideoContent()
    {
        $fetchVideocontent = YoutubeContent::all();
        return response()->json($fetchVideocontent);
    }

    public function DeleteVideoContent($id)
    {
        try {
            $deleteVideoscontent = YoutubeContent::find($id);
            if (!$deleteVideoscontent) {
                return response()->json(['message' => 'Youtube content not found.']);
            }
            $deleteVideoscontent->delete();
            return response()->json(['message' => 'Youtube content deleted successfully.']);
        } catch (\Exception $e) {
            return response()->json(['message' => 'An error occurred while deleting the content.']);
        }
    }

    public function UpdateVideosContent($id)
    {
        try {
            $updateVideosContent = YoutubeContent::find($id);

            if (!$updateVideosContent) {
                return response()->json(['message' => 'Video content not found.']);
            } else {
                $getData = request()->validate([
                    'update-youtube-modal-firstinput' => 'nullable|min:2',
                    'update-youtube-modal-thirdinput' => 'nullable|min:2',
                    'update-youtube-modal-secondinput' => 'nullable|mimes:png,jpg,jpeg|max:300',
                ], [
                    'update-youtube-modal-firstinput.min' => 'About course must be at least 2 characters long!',
                    'update-youtube-modal-thirdinput.min' => 'Course image tags must be at least 2 characters long!',
                    'update-youtube-modal-secondinput.mimes' => 'Course image must be a png jpg or jpeg file!',
                ]);
                $matchData = [
                    'video_img_tag' => $getData['update-youtube-modal-firstinput'],
                    'video_url' => $getData['update-youtube-modal-thirdinput'],
                ];

                if (request()->hasFile('update-youtube-modal-secondinput')) {
                    if ($updateVideosContent->course_img) {
                        $oldFilePath = public_path('storage/app/public/' . $updateVideosContent->course_img);
                        if (file_exists($oldFilePath)) {
                            unlink($oldFilePath);
                        }
                    }

                    $matchData['video_img'] = request()->file('update-youtube-modal-secondinput')->store('landingyoutubevideos', 'public');
                }

                $updateVideosContent->update($matchData);
                return response()->json([
                    'status' => 'success',
                    'message' => 'Video content updated successfully!'
                ]);
            }
        } catch (\Exception $e) {
            return response()->json(['message' => 'An error occurred while updating the video content.']);
        }
    }

    public function CreatepartnerContent(Request $request)
    {
        $getData = $request->validate([
            'website-partner-name' => 'required|min:2',
            'website-partner-image' => 'required|mimes:png,jpg,jpeg|max:250'
        ], [
            'website-partner-name.required' => 'The partner name is required!',
            'website-partner-name.min' => 'The partner name must be at least 2 characters long!',
            'website-partner-image.required' => 'A partner img file is required!',
            'website-partner-image.mimes' => 'The partner img must be an PNG, JPG, JPEG file!',
            'website-partner-image.max' => 'The partner Img file size must not exceed 250 KB!',

        ]);

        $matchData = [
            'partner_name' => $getData['website-partner-name'],
        ];

        if ($request->hasFile('website-partner-image')) {
            $matchData['partner_img'] = $request->file('website-partner-image')->store('landingpartner', 'public');
        }

        PlacementpartnerContent::create($matchData);

        return response()->json([
            'status' => 'success',
            'message' => 'Partner added successfully!'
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
                return response()->json(['message' => 'Partner not found.']);
            } else {
                $getData = request()->validate([
                    'update-placement-modal-firstinput' => 'nullable|min:2',
                    'update-placement-modal-secondinput' => 'nullable|mimes:png,jpg,jpeg',
                ], [
                    'update-placement-modal-firstinput.min' => 'The partner name must be at least 2 characters long!',
                    'update-placement-modal-secondinput.mimes' => 'The image must be a PNG, JPG, JPEG file!',
                ]);
                $matchData = [
                    'partner_name' => $getData['update-placement-modal-firstinput'],
                ];

                if (request()->hasFile('update-placement-modal-secondinput')) {
                    if ($updatePartnerContent->notice_file) {
                        $oldFilePath = public_path('storage/app/public/' . $updatePartnerContent->partner_img);
                        if (file_exists($oldFilePath)) {
                            unlink($oldFilePath);
                        }
                    }

                    $matchData['partner_img'] = request()->file('update-placement-modal-secondinput')->store('landingpartner', 'public');
                }

                $updatePartnerContent->update($matchData);
                return response()->json([
                    'status' => 'success',
                    'message' => 'Partner updated successfully!'
                ]);
            }
        } catch (\Exception $e) {
            return response()->json(['message' => 'An error occurred while updating the partner.']);
        }
    }

    public function DeletePlacementContent($id)
    {
        try {
            $deletePartnerscontent = PlacementpartnerContent::find($id);
            if (!$deletePartnerscontent) {
                return response()->json(['message' => 'Partner content not found.']);
            }
            $deletePartnerscontent->delete();
            return response()->json(['message' => 'Partner content deleted successfully.']);
        } catch (\Exception $e) {
            return response()->json(['message' => 'An error occurred while deleting the content.']);
        }
    }

    public function CreatememberContent(Request $request)
    {
        $getData = $request->validate([
            'website-member-name' => 'required|min:2',
            'website-member-image' => 'required|mimes:png,jpg,jpeg|max:250'
        ], [
            'website-member-name.required' => 'The member name is required!',
            'website-member-name.min' => 'The member name must be at least 2 characters long!',
            'website-member-image.required' => 'A member img file is required!',
            'website-member-image.mimes' => 'The member img must be an PNG, JPG, JPEG file!',
            'website-member-image.max' => 'The member Img file size must not exceed 250 KB!',

        ]);

        $matchData = [
            'member_name' => $getData['website-member-name'],
        ];

        if ($request->hasFile('website-member-image')) {
            $matchData['member_img'] = $request->file('website-member-image')->store('landingmember', 'public');
        }

        MemberContent::create($matchData);

        return response()->json([
            'status' => 'success',
            'message' => 'Member added successfully!'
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
                return response()->json(['message' => 'Member content not found.']);
            }
            $deleteMemberscontent->delete();
            return response()->json(['message' => 'Member content deleted successfully.']);
        } catch (\Exception $e) {
            return response()->json(['message' => 'An error occurred while deleting the content.']);
        }
    }

    public function UpdateMemberContent($id)
    {
        try {
            $updateMemberContent = MemberContent::find($id);

            if (!$updateMemberContent) {
                return response()->json(['message' => 'Member not found.']);
            } else {
                $getData = request()->validate([
                    'update-member-modal-firstinput' => 'nullable|min:2',
                    'update-member-modal-secondinput' => 'nullable|mimes:png,jpg,jpeg',
                ], [
                    'update-member-modal-firstinput.min' => 'The member name must be at least 2 characters long!',
                    'update-member-modal-secondinput.mimes' => 'The image must be a PNG, JPG, JPEG file!',
                ]);
                $matchData = [
                    'member_name' => $getData['update-member-modal-firstinput'],
                ];

                if (request()->hasFile('update-member-modal-secondinput')) {
                    if ($updateMemberContent->notice_file) {
                        $oldFilePath = public_path('storage/app/public/' . $updateMemberContent->member_img);
                        if (file_exists($oldFilePath)) {
                            unlink($oldFilePath);
                        }
                    }

                    $matchData['member_img'] = request()->file('update-member-modal-secondinput')->store('landingmember', 'public');
                }

                $updateMemberContent->update($matchData);
                return response()->json([
                    'status' => 'success',
                    'message' => 'Partner updated successfully!'
                ]);
            }
        } catch (\Exception $e) {
            return response()->json(['message' => 'An error occurred while updating the partner.']);
        }
    }

    public function CreateblogContent(Request $request)
    {
        $getData = $request->validate([
            'website-blog-title' => 'required|min:2',
            'website-blog-content' => 'required|min:2',
            'website-blog-image' => 'required|mimes:png,jpg,jpeg|max:250'
        ], [
            'website-blog-title.required' => 'The member name is required!',
            'website-blog-title.min' => 'The member name must be at least 2 characters long!',
            'website-blog-content.required' => 'The member name is required!',
            'website-blog-content.min' => 'The member name must be at least 2 characters long!',
            'website-blog-image.required' => 'A member img file is required!',
            'website-blog-image.mimes' => 'The member img must be an PNG, JPG, JPEG file!',
            'website-blog-image.max' => 'The member Img file size must not exceed 250 KB!',

        ]);

        $matchData = [
            'blog_title' => $getData['website-blog-title'],
            'blog_content' => $getData['website-blog-content'],
        ];

        if ($request->hasFile('website-blog-image')) {
            $matchData['blog_image'] = $request->file('website-blog-image')->store('landingblogs', 'public');
        }

        BlogsContent::create($matchData);

        return response()->json([
            'status' => 'success',
            'message' => 'Blog added successfully!'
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
                return response()->json(['message' => 'Blogs content not found.']);
            }
            $deleteBlogscontent->delete();
            return response()->json(['message' => 'Blogs content deleted successfully.']);
        } catch (\Exception $e) {
            return response()->json(['message' => 'An error occurred while deleting the content.']);
        }
    }

    public function UpdateBlogContent($id)
    {
        try {
            $updateBlogContent = BlogsContent::find($id);

            if (!$updateBlogContent) {
                return response()->json(['message' => 'Blog not found.']);
            } else {
                $getData = request()->validate([
                    'update-blog-modal-firstinput' => 'nullable|min:2',
                    'update-blog-modal-thirdinput' => 'nullable|min:2',
                    'update-blog-modal-secondinput' => 'nullable|mimes:png,jpg,jpeg|max:300',
                ], [
                    'update-blog-modal-firstinput.min' => 'Blog title must be at least 2 characters long!',
                    'update-blog-modal-thirdinput.min' => 'Blog content must be at least 2 characters long!',
                    'update-blog-modal-secondinput.mimes' => 'Blog image must be a png jpg or jpeg file!',
                ]);
                $matchData = [
                    'blog_title' => $getData['update-blog-modal-firstinput'],
                    'blog_content' => $getData['update-blog-modal-thirdinput'],
                ];

                if (request()->hasFile('update-blog-modal-secondinput')) {
                    if ($updateBlogContent->notice_file) {
                        $oldFilePath = public_path('storage/app/public/' . $updateBlogContent->member_img);
                        if (file_exists($oldFilePath)) {
                            unlink($oldFilePath);
                        }
                    }

                    $matchData['member_img'] = request()->file('update-blog-modal-secondinput')->store('landingblogs', 'public');
                }

                $updateBlogContent->update($matchData);
                return response()->json([
                    'status' => 'success',
                    'message' => 'Blog updated successfully!'
                ]);
            }
        } catch (\Exception $e) {
            return response()->json(['message' => 'An error occurred while updating the blog.']);
        }
    }

    public function AddStudentPersonalDetails(Request $request)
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
            'serial_no' => rand(10000, 99999),
            'certificate_no' => rand(10000, 99999),
            'barcode_no' => rand(100000000000, 999999999999),
        ];

        if ($request->hasFile('applicant-profile-img')) {
            $matchData['applicant_profile'] = $request->file('applicant-profile-img')->store('studentdetails', 'public');
        }

        if ($request->hasFile('applicant-aadhaar-img')) {
            $matchData['applicant_aadhaar'] = $request->file('applicant-aadhaar-img')->store('studentdetails', 'public');
        }

        $result = StudentPersonalDetails::create($matchData);
        if ($result) {
            return response()->json([
                'status' => 'success',
                'message' => 'Student personal details added successfully!',
                'enrollment_no' => $result->applicant_enrollment_no,
            ]);
        }
    }

    public function AddStudentAcademicBasicDetails(Request $request)
    {
        $getData = $request->validate(
            [
                'applicant-class-tenschoolorinstitution' => 'required|min:2',
                'applicant-class-tenboardorcouncil' => 'required|min:2',
                'applicant-class-tenfullmarks' => 'required|numeric',
                'applicant-class-tenmarksobtained' => 'required|numeric',
                'applicant-class-tensupporteddocument' => 'required|mimes:png,jpg,jpeg,pdf|max:300',
                'applicant-class-twschoolinstitution' => 'required|min:2',
                'applicant-class-twboardorcouncil' => 'required|min:2',
                'applicant-class-twfullmarks' => 'required|numeric',
                'applicant-class-twmarksobtained' => 'required|numeric',
                'applicant-class-twsupporteddocument' => 'required|mimes:png,jpg,jpeg,pdf|max:300',
                'student_enrollment_no_one' => 'required',
            ],
            [
                'applicant-class-tenschoolorinstitution.required' => 'Please enter student 10th institution name.',
                'applicant-class-tenschoolorinstitution.min' => 'Student institution name should be at least 2 characters.',
                'applicant-class-tenboardorcouncil.required' => 'Please enter student 10th board or council name.',
                'applicant-class-tenboardorcouncil.min' => 'Student 10th board or council name should be at least 2 characters.',
                'applicant-class-tenfullmarks.required' => 'Please enter students 10th full marks.',
                'applicant-class-tenfullmarks.numeric' => 'Student 10th full marks should be numeric.',
                'applicant-class-tenmarksobtained.required' => 'Please enter students 10th marks obtained.',
                'applicant-class-tenmarksobtained.numeric' => 'Student 10th marks obtained should be numeric.',
                'applicant-class-tensupporteddocument.required' => 'Please attached student 10th supported document.',
                'applicant-class-tensupporteddocument.mimes' => 'Attached document should be in png, jpg, jpeg, pdf format.',
                'applicant-class-tensupporteddocument.max' => 'Attached document size should not be more than 300 KB.',
                'applicant-class-twschoolinstitution.required' => 'Please enter student 12th institution name.',
                'applicant-class-twschoolinstitution.min' => 'Student institution name should be at least 2 characters.',
                'applicant-class-twboardorcouncil.required' => 'Please enter student 12th board or council name.',
                'applicant-class-twboardorcouncil.min' => 'Student 12th board or council name should be at least 2 characters.',
                'applicant-class-twfullmarks.required' => 'Please enter students 12th full marks.',
                'applicant-class-twfullmarks.numeric' => 'Student 12th full marks should be numeric.',
                'applicant-class-twmarksobtained.required' => 'Please enter student 12th marks obtained.',
                'applicant-class-twmarksobtained.numeric' => 'Student 12th marks obtained should be numeric.',
                'applicant-class-twsupporteddocument.required' => 'Please attach student 12th supported document.',
                'applicant-class-twsupporteddocument.mimes' => 'Attached document should be in png, jpg, jpeg, pdf format.',
                'student_enrollment_no_one.required' => 'Please fillup the personal details first.',
            ]
        );

        $matchData = [
            'class-ten-school-institution' => $getData['applicant-class-tenschoolorinstitution'],
            'class-ten-board-council' => $getData['applicant-class-tenboardorcouncil'],
            'class-ten-full-marks' => $getData['applicant-class-tenfullmarks'],
            'class-ten-marks-obtained' => $getData['applicant-class-tenmarksobtained'],
            'class-tw-school-institution' => $getData['applicant-class-twschoolinstitution'],
            'class-tw-board-council' => $getData['applicant-class-twboardorcouncil'],
            'class-tw-full-marks' => $getData['applicant-class-twfullmarks'],
            'class-tw-marks-obtained' => $getData['applicant-class-twmarksobtained'],
            'student_enrollment_no_one' => $getData['student_enrollment_no_one'],
        ];

        if ($request->hasFile('applicant-class-tensupporteddocument')) {
            $matchData['class-ten-supported-document'] = $request->file('applicant-class-tensupporteddocument')->store('studentdetails', 'public');
        }

        if ($request->hasFile('applicant-class-twsupporteddocument')) {
            $matchData['class-tw-supported-document'] = $request->file('applicant-class-twsupporteddocument')->store('studentdetails', 'public');
        }

        studentacademicdetails::create($matchData);
        return response()->json([
            'status' => 'success',
            'message' => 'Student basic academic details added successfully!'
        ]);
    }

    public function AddStudentAcademicPgDetails(Request $request)
    {
        $getData = $request->validate(
            [
                'applicant-class-professionalinstitution' => 'required|min:2',
                'applicant-class-professionalboard' => 'required|min:2',
                'applicant-class-professionalfullmarks' => 'required|numeric',
                'applicant-class-professionalmarksobtained' => 'required|numeric',
                'applicant-class-professionalsupporteddocument' => 'required|mimes:png,jpg,jpeg,pdf|max:300',
                'student_enrollment_no_two' => 'required',
            ],
            [
                'applicant-class-professionalinstitution.required' => 'Please enter student 10th institution name.',
                'applicant-class-professionalinstitution.min' => 'Student institution name should be at least 2 characters.',
                'applicant-class-professionalboard.required' => 'Please enter student 10th board or council name.',
                'applicant-class-professionalboard.min' => 'Student 10th board or council name should be at least 2 characters.',
                'applicant-class-professionalfullmarks.required' => 'Please enter students 10th full marks.',
                'applicant-class-professionalfullmarks.numeric' => 'Student 10th full marks should be numeric.',
                'applicant-class-professionalmarksobtained.required' => 'Please enter students 10th marks obtained.',
                'applicant-class-professionalmarksobtained.numeric' => 'Student 10th marks obtained should be numeric.',
                'applicant-class-professionalsupporteddocument.required' => 'Please attached student 10th supported document.',
                'applicant-class-professionalsupporteddocument.mimes' => 'Attached document should be in png, jpg, jpeg, pdf format.',
                'applicant-class-professionalsupporteddocument.max' => 'Attached document size should not be more than 300 KB.',
                'student_enrollment_no_two.required' => 'Please fillup the personal details first..',
            ]
        );

        $matchData = [
            'professionalinstitution' => $getData['applicant-class-professionalinstitution'],
            'professionalboard' => $getData['applicant-class-professionalboard'],
            'professionalfullmarks' => $getData['applicant-class-professionalfullmarks'],
            'professionalmarksobtained' => $getData['applicant-class-professionalmarksobtained'],
            'student_enrollment_no_two' => $getData['student_enrollment_no_two'],
        ];

        if ($request->hasFile('applicant-class-professionalsupporteddocument')) {
            $matchData['professionalsupporteddocument'] = $request->file('applicant-class-professionalsupporteddocument')->store('studentdetails', 'public');
        }

        StudentAcademicPgDetails::create($matchData);
        return response()->json([
            'status' => 'success',
            'message' => 'Student Pg academic details added successfully!'
        ]);
    }

    public function AddapplicantonlinePaymentDetails(Request $request)
    {
        $getData = $request->validate(
            [
                'applicant-transaction-id' => 'required|min:2',
                'applicant-transaction-supported-document' => 'required|mimes:png,jpg,jpeg,pdf|max:300',
                'student_enrollment_no_three' => 'required',
            ],
            [
                'applicant-transaction-id.required' => 'Please enter transaction id.',
                'applicant-transaction-id.min' => 'Transaction id should be at least 2 characters.',
                'applicant-transaction-supported-document.required' => 'Please attached supported document.',
                'applicant-transaction-supported-document.mimes' => 'Attached document should be in png, jpg, jpeg, pdf format.',
                'applicant-transaction-supported-document.max' => 'Attached document size should not be more than 300 KB.',
                'student_enrollment_no_three.required' => 'Please fillup the personal details first..',
            ]
        );

        $matchData = [
            'online-tr-id' => $getData['applicant-transaction-id'],
            'student_enrollment_no_three' => $getData['student_enrollment_no_three'],
        ];

        if ($request->hasFile('applicant-transaction-supported-document')) {
            $matchData['online-tr-supported-document'] = $request->file('applicant-transaction-supported-document')->store('studentpaymentdetails', 'public');
        }

        StudentOnlinePayment::create($matchData);
        return response()->json([
            'status' => 'success',
            'message' => 'Student online payment details added successfully!'
        ]);
    }

    public function AddapplicantofflinePaymentDetails(Request $request)
    {
        $getData = $request->validate(
            [
                'applicant-transaction-supported-document-offline' => 'required|mimes:png,jpg,jpeg,pdf|max:300',
                'student_enrollment_no_four' => 'required',
            ],
            [
                'applicant-transaction-supported-document-offline.required' => 'Please attached supported document.',
                'applicant-transaction-supported-document-offline.mimes' => 'Attached document should be in png, jpg, jpeg, pdf format.',
                'applicant-transaction-supported-document-offline.max' => 'Attached document size should not be more than 300 KB.',
                'student_enrollment_no_four.required' => 'Please fillup the personal details first..',
            ]
        );

        $matchData = [
            'student_enrollment_no_four' => $getData['student_enrollment_no_four'],
        ];

        if ($request->hasFile('applicant-transaction-supported-document-offline')) {
            $matchData['supported-document'] = $request->file('applicant-transaction-supported-document-offline')->store('studentpaymentdetails', 'public');
        }

        StudentOfflinePayment::create($matchData);
        return response()->json([
            'status' => 'success',
            'message' => 'Student offline payment details added successfully!'
        ]);
    }

    public function destroy(Request $request)
    {
        Auth::guard('admin')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('Adminlogin')->withHeaders([
            'Cache-Control' => 'no-store, no-cache, must-revalidate, max-age=0',
            'Cache-Control' => 'post-check=0, pre-check=0',
            'Pragma' => 'no-cache'
        ])->with('adminLogout', 'Admin logout successfully!');
    }

    public function ApproveonlineAdmission(Request $request)
    {
        $request->validate([
            'id' => 'required|integer',
        ], [
            'id.required' => 'Please select student id.',
            'id.integer' => 'Student id should be integer.',
        ]);

        $status = OnlineApplication::where('online_applicant_applicstion_no', $request['id'])->first();
        if (!$status) {
            $status = StudentPersonalDetails::where('application_no', $request['id'])->first();
        }
        $status->status = 'approved';
        $status->save();

        return response()->json([
            'status' => 200,
            'message' => 'Student online admission approved successfully!'
        ]);
    }

    public function RejectonlineAdmission(Request $request)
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

        $application = OnlineApplication::where('online_applicant_applicstion_no', $validated['id'])->first();
        if (!$application) {
            $application = StudentPersonalDetails::where('application_no', $validated['id'])->first();
        }
        $application->status = 'reject';
        $application->rejected_reason = $validated['val'];
        $application->save();

        return response()->json([
            'status' => 200,
            'message' => 'Student online admission rejected successfully!'
        ]);
    }

    public function DeleteonlineAdmission(Request $request)
    {
        $request->validate([
            'id' => 'required|integer',
        ], [
            'id.required' => 'Please select student id.',
            'id.integer' => 'Student id should be integer.',
        ]);

        $status = OnlineApplication::where('online_applicant_applicstion_no', $request['id'])->first();
        if (!$status) {
            $status = StudentPersonalDetails::where('application_no', $request['id'])->first();
        }
        $status->delete();

        return response()->json([
            'status' => 200,
            'message' => 'Student online admission deleted successfully!'
        ]);
    }

    public function AddCourse(Request $request)
    {
        $request->validate([
            'choose-course' => 'required',
            'academic-course-name' => 'required',
            'academic-course-short-name' => 'required',
            'choose-eligibility' => 'required',
            'choose-duration' => 'required',
            'choose-sem-or-year' => 'required',
            'choose-sem-or-year-count' => 'required',
            'academic-admission-fees' => 'required',
            'academic-registration-fees' => 'required',
            'academic-semoryearly-fees' => 'required',
            'academic-total-fees' => 'required',
        ], [
            'choose-course.required' => 'Please select course.',
            'academic-course-name.required' => 'Please enter course name.',
            'academic-course-short-name.required' => 'Please enter course short name.',
            'choose-eligibility.required' => 'Please select eligibility.',
            'choose-duration.required' => 'Please select duration.',
            'choose-sem-or-year.required' => 'Please select semester/year.',
            'choose-sem-or-year-count.required' => 'Please select semester/year count.',
            'academic-admission-fees.required' => 'Please enter admission fees.',
            'academic-registration-fees.required' => 'Please enter registration fees.',
            'academic-semoryearly-fees.required' => 'Please enter semester/year fees.',
            'academic-total-fees.required' => 'Please enter total fees.',
        ]);

        $matchData = [
            'choose_course' => $request['choose-course'],
            'academic_course_name' => $request['academic-course-name'],
            'academic_course_short_name' => $request['academic-course-short-name'],
            'choose_eligibility' => $request['choose-eligibility'],
            'choose_duration' => $request['choose-duration'],
            'choose_sem_or_year' => $request['choose-sem-or-year'],
            'choose_sem_or_year_count' => $request['choose-sem-or-year-count'],
            'academic_admission_fees' => $request['academic-admission-fees'],
            'academic_registration_fees' => $request['academic-registration-fees'],
            'academic_semoryearly_fees' => $request['academic-semoryearly-fees'],
            'academic_total_fees' => $request['academic-total-fees'],
        ];

        $result = CreateCourse::create($matchData);
        if ($result) {
            return response()->json([
                'status' => 200,
                'message' => 'Course added successfully',
            ]);
        }
    }

    public function AddDepartment(Request $request)
    {
        $request->validate([
            'academic-department-name' => 'required',
            'academic-department-content' => 'required',
        ], [
            'academic-department-name.required' => 'Please enter department name.',
            'academic-department-content.required' => 'Please enter department content.',
        ]);

        $matchData = [
            'academic_department_name' => $request['academic-department-name'],
            'academic_department_content' => $request['academic-department-content'],
        ];

        $result = CreateDepartment::create($matchData);

        if ($result) {
            return response()->json([
                'status' => 200,
                'message' => 'Department added successfully',
            ]);
        }
    }

    public function updateDepartment(Request $request)
    {
        $validated = $request->validate([
            'id' => 'required|integer',
            'department-name' => 'required|string',
            'department-description' => 'required|string',
        ], [
            'id.required' => 'Please enter department id.',
            'department-name.required' => 'Please enter department name.',
            'department-description.required' => 'Please enter department description.',
        ]);

        $department = CreateDepartment::updateOrCreate(
            ['id' => $validated['id']],
            [
                'academic_department_name' => $validated['department-name'],
                'academic_department_content' => $validated['department-description']
            ]
        );
        if ($department) {
            return response()->json([
                'status' => 200,
                'message' => 'Department saved successfully.',
            ]);
        } else {
            return response()->json([
                'status' => 500,
                'message' => 'Somthing went wrong.',
            ]);
        }
    }

    public function DeleteDepartment(Request $request)
    {
        $request->validate([
            'id' => 'required|integer',
        ], [
            'id.required' => 'Please enter department id.',
        ]);

        $department = CreateDepartment::where('id', $request['id'])->delete();
        if ($department) {
            return response()->json([
                'status' => 200,
                'message' => 'Department deleted successfully.',
            ]);
        } else {
            return response()->json([
                'status' => 500,
                'message' => 'Somthing went wrong.',
            ]);
        }
    }

    public function CourseFetch(Request $request)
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

    public function DurationFetch(Request $request)
    {
        $request->validate([
            'department' => 'required',
        ]);

        $result = CreateCourse::where('academic_course_name', $request->department)->get();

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

    public function AddSyllabus(Request $request)
    {
        $validated = $request->validate([
            'choose-syllabus-department' => 'required|string',
            'choose-syllabus-course' => 'required|string',
            'syllbus-choose-year' => 'array',
            'syllbus-choose-year.*' => 'nullable|string',
            'syllabus-choose-semester' => 'array',
            'syllabus-choose-semester.*' => 'nullable|string',
            'syllabus-subject-name' => 'required|array',
            'syllabus-subject-name.*' => 'required|string',
            'syllabus-theory-max-marks' => 'required|array',
            'syllabus-theory-max-marks.*' => 'required|numeric',
            'syllabus-theory-max-hours' => 'required|array',
            'syllabus-theory-max-hours.*' => 'required|numeric',
            'syllabus-practical-max-marks' => 'required|array',
            'syllabus-practical-max-marks.*' => 'required|numeric',
            'syllabus-practical-max-hours' => 'required|array',
            'syllabus-practical-max-hours.*' => 'required|numeric',
            'syllabus-topic' => 'required|array',
            'syllabus-topic.*' => 'nullable|string',
        ]);

        $count = count($validated['syllabus-subject-name']);

        for ($i = 0; $i < $count; $i++) {
            Syllabus::create([
                'department' => $validated['choose-syllabus-department'],
                'course' => $validated['choose-syllabus-course'],
                'year' => $validated['syllbus-choose-year'][$i] ?? null,
                'semester' => $validated['syllabus-choose-semester'][$i] ?? null,
                'subject_name' => $validated['syllabus-subject-name'][$i],
                'theory_max_marks' => $validated['syllabus-theory-max-marks'][$i],
                'theory_max_hours' => $validated['syllabus-theory-max-hours'][$i],
                'practical_max_marks' => $validated['syllabus-practical-max-marks'][$i],
                'practical_max_hours' => $validated['syllabus-practical-max-hours'][$i],
                'topic' => $validated['syllabus-topic'][$i],
            ]);
        }

        return response()->json([
            'message' => 'Syllabus added successfully',
        ]);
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

    public function Addinstitute(Request $request)
    {
        $request->validate([
            'institute-name' => 'required|string',
            'institute-email' => 'required|email',
            'institute-date' => 'required|date',
            'institute-end-date' => 'required|date|after:institute-date',
            'institute-code' => 'required',
        ], [
            'institute-name.required' => 'Please enter institute name',
            'institute-email.required' => 'Please enter institute email',
            'institute-email.email' => 'Please enter valid email',
            'institute-date.required' => 'Please enter institute date',
            'institute-date.date' => 'Please enter valid date',
            'institute-end-date.required' => 'Please enter institute end date',
            'institute-end-date.date' => 'Please enter valid date',
            'institute-end-date.after' => 'Please enter valid date',
            'institute-code.required' => 'Please enter institute code',
        ]);

        $plainPassword = $this->generateStrongPassword(8);

        $matchData = [
            'institute_name' => $request['institute-name'],
            'institute_email' => $request['institute-email'],
            'institute_date' => $request['institute-date'],
            'institute_end_date' => $request['institute-end-date'],
            'password' => Hash::make($plainPassword),
            'password_show' => $plainPassword,
            'institute_code' => $request['institute-code'],
        ];

        $result = AddInstitute::create($matchData);
        if ($result) {
            return response()->json([
                'status' => 200,
                'message' => 'Institute added successfully',
            ]);
        } else {
            return response()->json([
                'status' => 500,
                'message' => 'Something Went Wrong!',
            ]);
        }
    }

    public function fetchByDepartmentwiseCourse(Request $request)
    {
        $validated = $request->validate([
            'department' => 'required|string',
        ], [
            'department.required' => 'Please enter department',
        ]);

        $data = CreateCourse::where('choose_course', $validated['department'])->get();

        if ($data->isEmpty()) {
            return response()->json([
                'status' => 404,
                'message' => 'No courses found for the selected department.',
            ]);
        }

        return response()->json([
            'status' => 200,
            'data' => $data,
        ]);
    }

    public function DeleteAcadmicCourse(Request $request)
    {
        try {
            $request->validate(
                [
                    'id' => 'required|integer',
                ],
                [
                    'id.required' => 'Please enter course id',
                ]
            );

            $course = CreateCourse::findOrFail($request->id);

            $course->delete();

            return response()->json([
                'status' => 200,
                'message' => 'Course deleted successfully!',
            ]);
        } catch (ValidationException $e) {
            return response()->json([
                'status' => 422,
                'message' => $e->getMessage(),
                'errors' => $e->errors(),
            ]);
        } catch (ModelNotFoundException $e) {
            return response()->json([
                'status' => 404,
                'message' => 'Course not found.',
            ]);
        } catch (Exception $e) {
            Log::error('Course deletion error: ' . $e->getMessage());

            return response()->json([
                'status' => 500,
                'message' => 'An unexpected error occurred while deleting the course.',
            ]);
        }
    }

    public function UpdateAcademicCourse(Request $request)
    {
        $validated = $request->validate([
            'id' => 'required|integer',
            'department-name' => 'required|string',
            'course-name' => 'required|string',
            'short-name' => 'required|string',
            'choose-eligibility' => 'required|string',
            'choose-duration' => 'required|string',
            'choose-sem-or-year' => 'required|string',
            'choose-sem-or-year-count' => 'required|string',
            'academic-admission-fees' => 'required|numeric',
            'academic-registration-fees' => 'required|numeric',
            'academic-semoryearly-fees' => 'required|numeric',
            'academic-total-fees' => 'required|numeric',
        ], [
            'id.required' => 'Please enter course id',
            'id.integer' => 'Please enter valid course id',
            'department-name.required' => 'Please enter department name',
            'department-name.string' => 'Please enter valid department name',
            'course-name.required' => 'Please enter course name',
            'course-name.string' => 'Please enter valid course name',
            'short-name.required' => 'Please enter short name',
            'short-name.string' => 'Please enter valid short name',
            'choose-eligibility.required' => 'Please enter choose eligibility',
            'choose-eligibility.string' => 'Please enter valid choose eligibility',
            'choose-duration.required' => 'Please enter choose duration',
            'choose-duration.string' => 'Please enter valid choose duration',
            'choose-sem-or-year.required' => 'Please enter choose sem or year',
            'choose-sem-or-year.string' => 'Please enter valid choose sem or year',
            'choose-sem-or-year-count.required' => 'Please enter choose sem or year count',
            'choose-sem-or-year-count.string' => 'Please enter valid choose sem or year count',
            'academic-admission-fees.required' => 'Please enter academic admission fees',
            'academic-admission-fees.numeric' => 'Please enter valid academic admission fees',
            'academic-registration-fees.required' => 'Please enter academic registration fees',
            'academic-registration-fees.numeric' => 'Please enter valid academic registration fees',
            'academic-semoryearly-fees.required' => 'Please enter academic sem or year fees',
            'academic-semoryearly-fees.numeric' => 'Please enter valid academic sem or year fees',
            'academic-total-fees.required' => 'Please enter academic total fees',
            'academic-total-fees.numeric' => 'Please enter valid academic total fees',
        ]);

        try {
            $course = CreateCourse::findOrFail($validated['id']);

            $course->update([
                'choose_course' => $validated['department-name'],
                'academic_course_name' => $validated['course-name'],
                'academic_course_short_name' => $validated['short-name'],
                'choose_eligibility' => $validated['choose-eligibility'],
                'choose_duration' => $validated['choose-duration'],
                'choose_sem_or_year' => $validated['choose-sem-or-year'],
                'choose_sem_or_year_count' => $validated['choose-sem-or-year-count'],
                'academic_admission_fees' => $validated['academic-admission-fees'],
                'academic_registration_fees' => $validated['academic-registration-fees'],
                'academic_semoryearly_fees' => $validated['academic-semoryearly-fees'],
                'academic_total_fees' => $validated['academic-total-fees'],
            ]);

            return response()->json([
                'status' => 200,
                'message' => 'Course updated successfully!',
            ]);
        } catch (ModelNotFoundException $e) {
            return response()->json([
                'status' => 404,
                'message' => 'Course not found.',
            ]);
        } catch (\Exception $e) {
            Log::error('Error updating course: ' . $e->getMessage());

            return response()->json([
                'status' => 500,
                'message' => 'An error occurred while updating the course.',
            ]);
        }
    }

    public function EditMarksheet(string $enrollmentno)
    {
        $studentDetails = StudentPersonalDetails::where('applicant_enrollment_no', $enrollmentno)->first();
        if (!$studentDetails) {
            $studentDetails = OnlineApplication::where('online_applicant_enrollment_no', $enrollmentno)->first();
        }
        $enrollmentNo = $studentDetails->applicant_enrollment_no ?? $studentDetails->online_applicant_enrollment_no;

        $previousResult = MarksheetSubmit::where('enrollment_no', $enrollmentNo)->get();
        $data = StudentPersonalDetails::where('applicant_enrollment_no', $enrollmentno)->first();
        if (!$data) {
            $data = OnlineApplication::where('online_applicant_enrollment_no', $enrollmentno)->first();
        }
        $courses = Syllabus::where('course', $data->applicant_course ?? $data->online_applicant_chcourse)
            ->orderBy('year')
            ->orderBy('semester')
            ->get()
            ->groupBy('semester');
        return view('admindashboard.marksheet-edit-page', compact('data', 'courses', 'previousResult'));
    }

    public function StudentIdCard($enrollmentno)
    {
        $StudentDetails = StudentPersonalDetails::where('application_no', $enrollmentno)->first();
        if (!$StudentDetails) {
            $StudentDetails = OnlineApplication::where('online_applicant_applicstion_no', $enrollmentno)->first();
        }
        return view('admindashboard.idCard', compact('StudentDetails'));
    }

    public function MarksheetEntry(Request $request)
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

    public function marksheet($enrollmentno)
    {
        $students = MarksheetSubmit::where('enrollment_no', $enrollmentno)->get();
        $studentsprofile = StudentPersonalDetails::where('applicant_enrollment_no', $enrollmentno)->first();
        if (!$studentsprofile) {
            $studentsprofile = OnlineApplication::where('online_applicant_enrollment_no', $enrollmentno)->first();
        }
        $groupedByYear = $students->groupBy('syllabus_year');
        $course = CreateCourse::where('academic_course_name', $studentsprofile->applicant_course)->first();
        $student = $students->first();
        $sign = AddSign::first();
        return view('admindashboard.marksheet', compact('groupedByYear', 'student', 'studentsprofile', 'course', 'sign'));
    }

    public function marksheetsecond($enrollmentno)
    {
        $students = MarksheetSubmit::where('enrollment_no', $enrollmentno)->get();
        $studentsprofile = StudentPersonalDetails::where('applicant_enrollment_no', $enrollmentno)->first();
        if (!$studentsprofile) {
            $studentsprofile = OnlineApplication::where('online_applicant_enrollment_no', $enrollmentno)->first();
        }
        $groupedByYear = $students->groupBy('syllabus_year');
        $course = CreateCourse::where('academic_course_name', $studentsprofile->applicant_course)->first();
        $student = $students->first();
        $sign = AddSign::first();
        return view('admindashboard.marksheet-second-year', compact('groupedByYear', 'student', 'studentsprofile', 'course', 'sign'));
    }

    public function marksheetthird($enrollmentno)
    {
        $students = MarksheetSubmit::where('enrollment_no', $enrollmentno)->get();
        $studentsprofile = StudentPersonalDetails::where('applicant_enrollment_no', $enrollmentno)->first();
        if (!$studentsprofile) {
            $studentsprofile = OnlineApplication::where('online_applicant_enrollment_no', $enrollmentno)->first();
        }
        $groupedByYear = $students->groupBy('syllabus_year');
        $course = CreateCourse::where('academic_course_name', $studentsprofile->applicant_course)->first();
        $student = $students->first();
        $sign = AddSign::first();
        return view('admindashboard.marksheet-third-year', compact('groupedByYear', 'student', 'studentsprofile', 'course', 'sign'));
    }

    public function marksheetfourth($enrollmentno)
    {
        $students = MarksheetSubmit::where('enrollment_no', $enrollmentno)->get();
        $studentsprofile = StudentPersonalDetails::where('applicant_enrollment_no', $enrollmentno)->first();
        if (!$studentsprofile) {
            $studentsprofile = OnlineApplication::where('online_applicant_enrollment_no', $enrollmentno)->first();
        }
        $groupedByYear = $students->groupBy('syllabus_year');
        $course = CreateCourse::where('academic_course_name', $studentsprofile->applicant_course)->first();
        $student = $students->first();
        $sign = AddSign::first();
        return view('admindashboard.marksheet-fourth-year', compact('groupedByYear', 'student', 'studentsprofile', 'course', 'sign'));
    }

    public function AddSignature(Request $request)
    {
        $request->validate([
            'examination-controller' => 'required|image|mimes:png|max:200',
            'prepared-by' => 'required|image|mimes:png|max:200',
            'checked-by' => 'required|image|mimes:png|max:200',
        ], [
            'examination-controller.required' => 'Please upload Examination Controller Signature',
            'examination-controller.image' => 'Uploaded image must be in valid image format.',
            'examination-controller.mimes' => 'Uploaded image must be in PNG format.',
            'examination-controller.max' => 'Uploaded image size must be less than 200KB.',
            'prepared-by.required' => 'Please upload Prepared By Signature',
            'prepared-by.image' => 'Uploaded image must be in valid image format.',
            'prepared-by.mimes' => 'Uploaded image must be in PNG format.',
            'prepared-by.max' => 'Uploaded image size must be less than 200KB.',
            'checked-by.required' => 'Please upload Checked By Signature',
            'checked-by.image' => 'Uploaded image must be in valid image format.',
            'checked-by.mimes' => 'Uploaded image must be in PNG format.',
            'checked-by.max' => 'Uploaded image size must be less than 200KB.',
        ]);

        if ($request->hasFile('examination-controller')) {
            $matchData['examination_controller'] = $request->file('examination-controller')->store('admindetails', 'public');
        }
        if ($request->hasFile('prepared-by')) {
            $matchData['prepared_by'] = $request->file('prepared-by')->store('admindetails', 'public');
        }
        if ($request->hasFile('checked-by')) {
            $matchData['checked_by'] = $request->file('checked-by')->store('admindetails', 'public');
        }

        $result = AddSign::updateOrCreate(
            ['id' => 1],
            $matchData
        );

        if ($result) {
            return response()->json([
                'status' => 200,
                'message' => 'Signature Stored Successfully',
            ]);
        } else {
            return response()->json([
                'status' => 500,
                'message' => 'Something went wrong!',
            ]);
        }
    }

    public function AdminPasschange()
    {
        return view('admindashboard.password-change');
    }

    public function AdminPasswordSave(Request $request)
    {
        $request->validate([
            'admin-email-id' => 'required|email',
            'admin-password' => 'required',
        ], [
            'admin-email-id.required' => 'Please enter Admin Email ID',
            'admin-email-id.email' => 'Please enter valid email address',
            'admin-password.required' => 'Please enter Admin Password',
        ]);

        $admin = Admin::find(2);
        if (!$admin) {
            return back()->with('error', 'Admin not found!');
        }

        $admin->adminemail = $request->input('admin-email-id');
        $admin->password = bcrypt($request->input('admin-password'));
        $admin->save();

        return back()->with('success', 'Password Changed Successfully');
    }

    public function OldStudentAdmission(Request $request)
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

        $result = OldStudentfromNew::create($matchData);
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

    public function certificate($enrollmentno)
    {
        $studentDetails = MarksheetSubmit::where('enrollment_no', $enrollmentno)->first();
        $studentPersonalDetails = StudentPersonalDetails::where('applicant_enrollment_no', $enrollmentno)->first();
        if (!$studentPersonalDetails) {
            $studentPersonalDetails = OnlineApplication::where('online_applicant_enrollment_no', $enrollmentno)->first();
        }
        $sign = AddSign::first();
        $dates = MarksheetSubmit::where('enrollment_no', $enrollmentno)->first();

        return view('admindashboard.certificate', compact('studentDetails', 'studentPersonalDetails', 'sign', 'dates'));
    }

    public function EditOldMarksheet(string $enrollmentno)
    {
        $previousResult = OldMarksheetSubmit::where('enrollment_no', $enrollmentno)->get();
        $data = OldStudentfromNew::where('enrollment_no', $enrollmentno)->first();
        if (!$data) {
            $data = OldStudentfromInstituteNew::where('enrollment_no', $enrollmentno)->first();
        }
        $courses = Syllabus::where('course', $data->old_course)
            ->orderBy('year')
            ->orderBy('semester')
            ->get()
            ->groupBy('semester');
        return view('admindashboard.old-marksheet-edit-page', compact('data', 'courses', 'previousResult'));
    }

    public function OldMarksheetEntry(Request $request)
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

    public function Oldmarksheet($enrollmentno)
    {
        $students = OldMarksheetSubmit::where('enrollment_no', $enrollmentno)->get();
        $studentsprofile = OldStudentfromNew::where('enrollment_no', $enrollmentno)->first();
        if (!$studentsprofile) {
            $studentsprofile = OldStudentfromInstituteNew::where('enrollment_no', $enrollmentno)->first();
        }
        $institutecode = AddInstitute::where('institute_name', $studentsprofile->old_centre)->first();
        $groupedByYear = $students->groupBy('syllabus_year');
        $course = CreateCourse::where('academic_course_name', $studentsprofile->old_course)->first();
        $student = $students->first();
        $sign = AddSign::first();
        return view('admindashboard.old-marksheet-first', compact('groupedByYear', 'student', 'studentsprofile', 'course', 'sign', 'institutecode'));
    }

    public function Oldmarksheetsecond($enrollmentno)
    {
        $students = OldMarksheetSubmit::where('enrollment_no', $enrollmentno)->get();
        $studentsprofile = OldStudentfromNew::where('enrollment_no', $enrollmentno)->first();
        if (!$studentsprofile) {
            $studentsprofile = OldStudentfromInstituteNew::where('enrollment_no', $enrollmentno)->first();
        }
        $institutecode = AddInstitute::where('institute_name', $studentsprofile->old_centre)->first();
        $groupedByYear = $students->groupBy('syllabus_year');
        $course = CreateCourse::where('academic_course_name', $studentsprofile->old_course)->first();
        $student = $students->first();
        $sign = AddSign::first();
        return view('admindashboard.old-marksheet-second', compact('groupedByYear', 'student', 'studentsprofile', 'course', 'sign', 'institutecode'));
    }

    public function Oldmarksheetthird($enrollmentno)
    {
        $students = OldMarksheetSubmit::where('enrollment_no', $enrollmentno)->get();
        $studentsprofile = OldStudentfromNew::where('enrollment_no', $enrollmentno)->first();
        if (!$studentsprofile) {
            $studentsprofile = OldStudentfromInstituteNew::where('enrollment_no', $enrollmentno)->first();
        }
        $institutecode = AddInstitute::where('institute_name', $studentsprofile->old_centre)->first();
        $groupedByYear = $students->groupBy('syllabus_year');
        $course = CreateCourse::where('academic_course_name', $studentsprofile->old_course)->first();
        $student = $students->first();
        $sign = AddSign::first();
        return view('admindashboard.old-marksheet-first', compact('groupedByYear', 'student', 'studentsprofile', 'course', 'sign', 'institutecode'));
    }

    public function OldCertificate($enrollmentno)
    {
        $studentData = OldStudentfromNew::where('enrollment_no', $enrollmentno)->first();
        if (!$studentData) {
            $studentData = OldStudentfromInstituteNew::where('enrollment_no', $enrollmentno)->first();
        }
        $sign = AddSign::first();
        $students = OldMarksheetSubmit::where('enrollment_no', $enrollmentno)->first();
        $duration = CreateCourse::where('academic_course_name', $students->course_name)->first();
        $institutecode = AddInstitute::where('institute_name', $studentData->old_centre)->first();
        return view('admindashboard.old-certificate', compact('studentData', 'sign', 'students', 'duration', 'institutecode'));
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
            'id' => 'required',
            'val' => 'required|string',
        ], [
            'id.required' => 'Please select student id.',
            'val.required' => 'Please select reason for rejecting student online admission.',
            'val.string' => 'Reason for rejecting student online admission should be string.',
        ]);

        $application = InstituteStudentPersonalDetails::where('application_no', $validated['id'])->first();

        if (!$application) {
            $application = OldStudentfromInstituteNew::where('enrollment_no', $validated['id'])->first();
        }

        if (!$application) {
            return response()->json([
                'status' => 404,
                'message' => 'Student application not found.',
            ], 404);
        }

        $application->status = 'reject';

        if (Schema::hasColumn($application->getTable(), 'rejected_reason')) {
            $application->rejected_reason = $validated['val'];
        } elseif (Schema::hasColumn($application->getTable(), 'reject_reason')) {
            $application->reject_reason = $validated['val'];
        }

        $application->save();

        return response()->json([
            'status' => 200,
            'message' => 'Student admission rejected successfully!',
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

    public function DateentryEditMarksheetInstitute(string $enrollmentno)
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
        return view('admindashboard.marksheet-edit-page', compact('data', 'courses', 'previousResult'));
    }

    public function Institutemarksheetview($enrollmentno)
    {
        $students = MarksheetSubmit::where('enrollment_no', $enrollmentno)->get();
        $studentsprofile = InstituteStudentPersonalDetails::where('applicant_enrollment_no', $enrollmentno)->first();
        $groupedByYear = $students->groupBy('syllabus_year');
        $course = CreateCourse::where('academic_course_name', $studentsprofile->applicant_course)->first();
        $student = $students->first();
        $sign = AddSign::first();
        return view('admindashboard.marksheet-institute', compact('groupedByYear', 'student', 'studentsprofile', 'course', 'sign'));
    }

    public function Institutemarksheetsecondview($enrollmentno)
    {
        $students = MarksheetSubmit::where('enrollment_no', $enrollmentno)->get();
        $studentsprofile = InstituteStudentPersonalDetails::where('applicant_enrollment_no', $enrollmentno)->first();
        $groupedByYear = $students->groupBy('syllabus_year');
        $course = CreateCourse::where('academic_course_name', $studentsprofile->applicant_course)->first();
        $student = $students->first();
        $sign = AddSign::first();
        return view('admindashboard.marksheet-second-year-institute', compact('groupedByYear', 'student', 'studentsprofile', 'course', 'sign'));
    }

    public function Institutemarksheetthirdview($enrollmentno)
    {
        $students = MarksheetSubmit::where('enrollment_no', $enrollmentno)->get();
        $studentsprofile = InstituteStudentPersonalDetails::where('applicant_enrollment_no', $enrollmentno)->first();
        $groupedByYear = $students->groupBy('syllabus_year');
        $course = CreateCourse::where('academic_course_name', $studentsprofile->applicant_course)->first();
        $student = $students->first();
        $sign = AddSign::first();
        return view('admindashboard.marksheet-third-year-institute', compact('groupedByYear', 'student', 'studentsprofile', 'course', 'sign'));
    }

    public function Institutemarksheetfourthview($enrollmentno)
    {
        $students = MarksheetSubmit::where('enrollment_no', $enrollmentno)->get();
        $studentsprofile = InstituteStudentPersonalDetails::where('applicant_enrollment_no', $enrollmentno)->first();
        $groupedByYear = $students->groupBy('syllabus_year');
        $course = CreateCourse::where('academic_course_name', $studentsprofile->applicant_course)->first();
        $student = $students->first();
        $sign = AddSign::first();
        return view('admindashboard.marksheet-fourth-year-institute', compact('groupedByYear', 'student', 'studentsprofile', 'course', 'sign'));
    }

    public function ApproveOldStudent(Request $request)
    {
        $request->validate([
            'enroll' => 'required',
        ], [
            'enroll.required' => 'Please select enrollment number',
        ]);

        $data = OldStudentfromInstituteNew::where('enrollment_no', $request['enroll'])->first();
        $data->status = 'approved';
        $data->save();

        return response()->json([
            'status' => 200,
            'message' => 'Student approved successfully',
        ]);
    }
}
