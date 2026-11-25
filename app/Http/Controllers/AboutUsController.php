<?php

namespace App\Http\Controllers;

use App\Models\LandingContents;
use Illuminate\Http\Request;

class AboutUsController extends Controller
{
    public function WhoWeAre()
    {
        $headline = LandingContents::select('landing_headline')->get();
        return view("aboutus.aboutus", compact('headline'));
    }
    public function OurVissionMission()
    {
        return view("aboutus.ourvissionmission");
    }

    /**
     * Footer Quick Links content pages. Each is a fixed-design page (shared
     * shell: hero + client-side TOC + card + print) whose body is the
     * admin-editable Description (HTML) stored via AboutUsContent — exactly
     * the pattern Privacy Policy established. The views are thin wrappers
     * around aboutus/footer-content-page.blade.php; the wrapper only picks
     * the footer slug (+ hero tagline where one exists).
     */
    public function DigitalLibrary()
    {
        return view("aboutus.digital-library");
    }

    /**
     * Student's Welfare — footer Quick Links content page. The former
     * bespoke layout (hardcoded services array + custom hero/masonry/
     * stepper/contact design) was retired; its full content is preserved as
     * the seeded Description default in
     * AboutUsContent::defaultStudentsWelfareDescription() and is now
     * admin-editable like every other footer page.
     */
    public function StudentsWelfare()
    {
        return view("aboutus.students-welfare");
    }

    public function PrivacyPolicy()
    {
        return view("aboutus.privacy-policy");
    }

    public function Disclaimer()
    {
        return view("aboutus.disclaimer");
    }

    public function CertificationVerification()
    {
        return view("aboutus.certification-verification");
    }

    public function CodeOfConduct()
    {
        return view("aboutus.code-of-conduct");
    }

    public function PoliciesGuidelines()
    {
        return view("aboutus.policies-guidelines");
    }

    public function TermsConditions()
    {
        return view("aboutus.terms-conditions");
    }

    public function FaqsSupport()
    {
        return view("aboutus.faqs-support");
    }

    public function RefundCancellationPolicy()
    {
        return view("aboutus.refund-cancellation-policy");
    }

    /**
     * Footer Activities content pages — same fixed-design shell and
     * admin-editable Description as the Quick Links pages above, kept as a
     * parallel 'activity-' group (see AboutUsContent::activityPages()).
     * The views are thin wrappers around
     * aboutus/footer-content-page.blade.php; the wrapper only picks the
     * activity page key.
     */
    public function WorkshopsTraining()
    {
        return view("aboutus.workshops-training");
    }

    public function SeminarsWebinars()
    {
        return view("aboutus.seminars-webinars");
    }

    public function IndustryCollaborations()
    {
        return view("aboutus.industry-collaborations");
    }

    public function ResearchInnovation()
    {
        return view("aboutus.research-innovation");
    }

    public function CommunityOutreachPrograms()
    {
        return view("aboutus.community-outreach-programs");
    }

    public function SocialWelfareActivities()
    {
        return view("aboutus.social-welfare-activities");
    }

    public function SkillDevelopmentCamps()
    {
        return view("aboutus.skill-development-camps");
    }

    public function CulturalSportsActivities()
    {
        return view("aboutus.cultural-sports-activities");
    }

    public function AwarenessPrograms()
    {
        return view("aboutus.awareness-programs");
    }

    public function AnnualEventsCelebrations()
    {
        return view("aboutus.annual-events-celebrations");
    }

    /**
     * Navbar Academics content pages — same fixed-design shell and
     * admin-editable Description as the footer pages above, kept as a
     * parallel 'navbar-' group (see AboutUsContent::navbarPages()).
     * The views are thin wrappers around
     * aboutus/footer-content-page.blade.php; the wrapper only picks the
     * navbar page key. NOTE: Researchinnovation uses /researchinnovation
     * because /research-innovation is taken by the footer Activities page.
     */
    public function AdmissionProcess()
    {
        return view("aboutus.admission-process");
    }

    public function InternationalizationStrategy()
    {
        return view("aboutus.internationalization-strategy");
    }

    public function FacultyMentors()
    {
        return view("aboutus.faculty-mentors");
    }

    public function GlobalConnect()
    {
        return view("aboutus.global-connect");
    }

    public function InternshipsPracticalTraining()
    {
        return view("aboutus.internships-practical-training");
    }

    // NOTE: named NavbarResearchInnovation, not Researchinnovation, because
    // PHP method names are case-insensitive and would collide with the
    // footer Activities ResearchInnovation() above.
    public function NavbarResearchInnovation()
    {
        return view("aboutus.researchinnovation");
    }

    public function StudentResources()
    {
        return view("aboutus.student-resources");
    }

    public function CertificationsExaminations()
    {
        return view("aboutus.certifications-examinations");
    }

    public function AlumniNetwork()
    {
        return view("aboutus.alumni-network");
    }

    public function DirecterMessage()
    {
        return view("aboutus.directormessage");
    }

    public function WhyChooseUs()
    {
        return view("aboutus.whychooseus");
    }
    public function AccreditationsAffiliations()
    {
        return view("aboutus.accreditations-affiliations");
    }
    public function StudentSuccessStory()
    {
        return view("aboutus.studentstory");
    }
    public function OurFacilites()
    {
        return view("aboutus.ourFacilites");
    }
    public function QualityPolicy()
    {
        return view("aboutus.qualitypolicy");
    }
     public function SocialResponsibility()
    {
        return view("aboutus.social-responsibility");
    }
     public function CarrierOpportunites()
    {
        return view("aboutus.carrier-opportunites");
    }

    /**
     * Navbar Student Support dropdown content pages — same fixed-design shell
     * and admin-editable Description as the navbar Academics pages above,
     * kept as a parallel 'support-' group (see
     * AboutUsContent::supportPages()). The views are thin wrappers around
     * aboutus/footer-content-page.blade.php; the wrapper only picks the
     * support page key. Each page lives under the /student-support/<slug>
     * prefix so its slugs never collide with any other group.
     */
    public function StudentSupportAcademicGuidance()
    {
        return view("aboutus.academic-guidance-career-advisor");
    }

    public function StudentSupportEarnWhileYouLearn()
    {
        return view("aboutus.earn-while-you-learn");
    }

    public function StudentSupportInternshipsPlacements()
    {
        return view("aboutus.internships-placements");
    }

    public function StudentSupportScholarshipsFinancialAid()
    {
        return view("aboutus.scholarships-financial-aid");
    }

    public function StudentSupportAntiRaggingPolicy()
    {
        return view("aboutus.anti-ragging-policy");
    }

    public function StudentSupportHealthWellbeingServices()
    {
        return view("aboutus.health-wellbeing-services");
    }

    public function StudentSupportGrievances()
    {
        return view("aboutus.grievances");
    }

    public function StudentSupportFaqsHelpCenter()
    {
        return view("aboutus.faqs-help-center");
    }

    /**
     * Navbar Placement dropdown content pages — same fixed-design shell and
     * admin-editable Description as the navbar Student Support pages above,
     * kept as a parallel 'placement-' group (see
     * AboutUsContent::placementPages()). The views are thin wrappers around
     * aboutus/footer-content-page.blade.php; the wrapper only picks the
     * placement page key. Each page lives under the /placement/<slug> prefix
     * so its slugs never collide with any other group. Description-only — no
     * image upload (that is the separate Media group).
     */
    public function PlacementCareerOpportunities()
    {
        return view("aboutus.placement-career-opportunities");
    }

    public function PlacementPlacementProcess()
    {
        return view("aboutus.placement-placement-process");
    }

    public function PlacementCapacityDevelopmentSkillEnhancement()
    {
        return view("aboutus.placement-capacity-development-skill-enhancement");
    }

    public function PlacementHiringPartnersHospitals()
    {
        return view("aboutus.placement-hiring-partners-hospitals");
    }

    public function PlacementIndustriesInstitutePartnershipCell()
    {
        return view("aboutus.placement-industries-institute-partnership-cell");
    }

    public function PlacementPlacementStatistics()
    {
        return view("aboutus.placement-placement-statistics");
    }

    public function PlacementInternshipPrograms()
    {
        return view("aboutus.placement-internship-programs");
    }

    public function PlacementEntrepreneurshipDevelopmentCell()
    {
        return view("aboutus.placement-entrepreneurship-development-cell");
    }

    public function PlacementSuccessStories()
    {
        return view("aboutus.placement-success-stories");
    }

    public function PlacementIndustryConnectNetworking()
    {
        return view("aboutus.placement-industry-connect-networking");
    }

    public function PlacementInternationalJobOpportunities()
    {
        return view("aboutus.placement-international-job-opportunities");
    }

    /**
     * Navbar Media dropdown content pages — same fixed-design shell (with the
     * activity image gallery) and admin-editable Description as the footer
     * Activities pages, kept as a parallel 'media-' group (see
     * AboutUsContent::mediaPages()). The views are thin wrappers around
     * aboutus/footer-content-page.blade.php; each page lives under the
     * /media/<slug> prefix so its slugs never collide with another group.
     */
    public function MediaLatestNewsAnnouncements()
    {
        // Not a description page: the page lists the latest_news notifications
        // the admin manages from Home menu → latest notifications (which also
        // feed the landing page strip). Same selection as the landing strip:
        // active notifications only, newest first.
        $news = \App\Models\LatestNews::where('is_active', true)
            ->orderBy('created_at', 'desc')
            ->orderBy('id', 'desc')
            ->get();

        return view("aboutus.latest-news-announcements", compact('news'));
    }

    public function MediaVideoGallery()
    {
        return view("aboutus.video-gallery");
    }

    public function MediaPhotoGallery()
    {
        return view("aboutus.photo-gallery");
    }

    public function MediaPressMediaCoverage()
    {
        return view("aboutus.press-media-coverage");
    }

    public function MediaLiveEventsWebinars()
    {
        return view("aboutus.live-events-webinars");
    }

    /**
     * Public Notices & Circulars — not an About Us content page: its list is
     * the notices the admin manages from Home menu → notices (NoticeContent:
     * the notice text, its PDF and the "new badge until" date), so both the
     * landing notice strip and this page always show the same circulars.
     */
    public function MediaPublicNoticesCirculars()
    {
        $notices = \App\Models\NoticeContent::orderBy('created_at', 'desc')
            ->get()
            ->map(function ($notice) {
                // Same "New" rule as the landing notices endpoint.
                $notice->is_new = $notice->new_until
                    && \Carbon\Carbon::parse($notice->new_until)->gte(now()->startOfDay());
                return $notice;
            });

        return view("aboutus.public-notices-circulars", compact('notices'));
    }

    public function MediaPublicationsResearchPapers()
    {
        return view("aboutus.publications-research-papers");
    }

    public function MediaSocialMediaHighlights()
    {
        return view("aboutus.social-media-highlights");
    }

    public function MediaInfographicsReports()
    {
        return view("aboutus.infographics-reports");
    }

    public function MediaStudentAlumniSpotlight()
    {
        return view("aboutus.student-alumni-spotlight");
    }

    /**
     * Navbar Institute Zone dropdown content pages — same fixed-design shell
     * and admin-editable Description as the navbar Student Support / Media
     * pages above, kept as a parallel 'institute-zone-' group (see
     * AboutUsContent::instituteZonePages()). The views are thin wrappers
     * around aboutus/footer-content-page.blade.php; each page lives under the
     * /institute-zone/<slug> prefix so its slugs never collide with another
     * group.
     */
    /**
     * Online affiliation — a design page of its own (hero, fees, procedure,
     * documents, the multi-step application form, CTA and contact). Its
     * editable blocks come from AboutUsContent::instituteZonePages(); the form
     * posts to AffiliationController::Store.
     */
    public function InstituteZoneOnlineAffiliation()
    {
        return view("aboutus.online-affiliation");
    }

    public function InstituteZoneAccreditationsRecognitions()
    {
        return view("aboutus.institute-zone-accreditations-recognitions");
    }

    public function InstituteZoneAffiliationProcess()
    {
        return view("aboutus.institute-zone-affiliation-process");
    }

    public function InstituteZoneCampusFacilities()
    {
        return view("aboutus.institute-zone-campus-facilities");
    }

    public function InstituteZoneResearchDevelopment()
    {
        return view("aboutus.institute-zone-research-development");
    }

    public function InstituteZoneGovernancePolicies()
    {
        return view("aboutus.institute-zone-governance-policies");
    }

    public function InstituteZoneIndustryCollaborations()
    {
        return view("aboutus.institute-zone-industry-collaborations");
    }

    public function InstituteZoneInnovationIncubationCenter()
    {
        return view("aboutus.institute-zone-innovation-incubation-center");
    }

    public function InstituteZoneEventsConferences()
    {
        return view("aboutus.institute-zone-events-conferences");
    }
}
