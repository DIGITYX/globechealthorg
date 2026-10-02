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
}
