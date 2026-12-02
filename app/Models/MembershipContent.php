<?php

namespace App\Models;

/**
 * Admin-editable content for the four public Membership pages:
 *
 *   /membership               -> Membership landing page
 *   /become-a-member          -> online membership application
 *   /membership-benefits      -> membership benefits
 *   /member-engagement        -> member engagement + interest form
 *
 * The original copy shipped with the designs lives here as defaults. Saved
 * overrides go into the shared `about_us_contents` table (one row per
 * section, page = one of the constants below), so every Membership page is
 * edited with the same form/save/reset flow as every other content page.
 *
 * Item sections use four optional fields:
 *   title – card/tab/step/question heading
 *   text  – intro paragraph
 *   body  – one list item per line (rendered as a bullet list)
 *   note  – footnote shown under the card (also one paragraph per line)
 */
class MembershipContent extends AboutUsContent
{
    public const PAGE_MEMBERSHIP = 'membership';
    public const PAGE_BECOME = 'become-a-member';
    public const PAGE_BENEFITS = 'membership-benefits';
    public const PAGE_ENGAGEMENT = 'member-engagement';
    public const PAGE_AWARDS = 'awards-recognition';
    public const PAGE_NOMINATION = 'award-nomination';
    public const PAGE_HONORARY = 'honorary-awards';
    public const PAGE_COMMUNITY = 'social-community-engagement';
    public const PAGE_CONSULTANT = 'consultant';
    public const PAGE_VOLUNTEER = 'become-a-volunteer';
    public const PAGE_DONATE = 'donate';

    public const PAGES = [
        self::PAGE_MEMBERSHIP => 'Membership',
        self::PAGE_BECOME => 'Become a Member',
        self::PAGE_BENEFITS => 'Membership Benefits',
        self::PAGE_ENGAGEMENT => 'Member Engagement',
        self::PAGE_AWARDS => 'Awards & Recognition',
        self::PAGE_NOMINATION => 'Award Nomination',
        self::PAGE_HONORARY => 'Honorary Awards',
        self::PAGE_COMMUNITY => 'Social & Community Engagement',
        self::PAGE_CONSULTANT => 'Join as a Consultant',
        self::PAGE_VOLUNTEER => 'Become a Volunteer',
    ];

    /**
     * Which submitted form each page drives, or null when the page is
     * content-only. The admin Membership submenu only lists a "form" entry
     * for pages that actually have a form to review, so this map is the
     * single source of truth for that.
     */
    public const PAGE_FORMS = [
        self::PAGE_MEMBERSHIP => null,
        self::PAGE_BECOME => MembershipSubmission::TYPE_MEMBERSHIP,
        self::PAGE_BENEFITS => null,
        self::PAGE_ENGAGEMENT => MembershipSubmission::TYPE_ENGAGEMENT,
        self::PAGE_AWARDS => null,
        self::PAGE_NOMINATION => MembershipSubmission::TYPE_NOMINATION,
        self::PAGE_HONORARY => MembershipSubmission::TYPE_HONORARY,
        self::PAGE_COMMUNITY => MembershipSubmission::TYPE_COMMUNITY,
        self::PAGE_CONSULTANT => MembershipSubmission::TYPE_CONSULTANT,
        self::PAGE_VOLUNTEER => MembershipSubmission::TYPE_VOLUNTEER,
        self::PAGE_DONATE => null,
    ];

    /** Submission type collected by the page, or null for content-only pages. */
    public static function pageForm(string $page): ?string
    {
        return self::PAGE_FORMS[$page] ?? null;
    }

    /** Build an item list from positional rows. */
    private static function r(array $rows, array $fields = ['title', 'text']): array
    {
        $items = [];
        foreach ($rows as $row) {
            $item = [];
            foreach ($fields as $i => $field) {
                $item[$field] = $row[$i] ?? '';
            }
            $items[] = $item;
        }

        return ['items' => $items];
    }

    /** One list item per line, as stored in an item's `body`. */
    private static function lines(array $lines): string
    {
        return implode("\n", $lines);
    }

    public static function pageConfigs(): array
    {
        $configs = [
            self::PAGE_MEMBERSHIP => [
                'nav' => 'membership',
                'sections' => self::membershipSections(),
            ],
            self::PAGE_BECOME => [
                'nav' => 'become a member',
                'sections' => self::becomeMemberSections(),
            ],
            self::PAGE_BENEFITS => [
                'nav' => 'membership benefits',
                'sections' => self::benefitsSections(),
            ],
            self::PAGE_ENGAGEMENT => [
                'nav' => 'member engagement',
                'sections' => self::engagementSections(),
            ],
            self::PAGE_DONATE => [
                'nav' => 'donate',
                'sections' => self::donateSections(),
            ],
        ];

        // Awards, nomination, honorary awards, social & community engagement
        // and consultant pages keep their designs; their hero, motto, FAQ and
        // closing CTA defaults live in MembershipSubContent.
        return $configs + MembershipSubContent::pages();
    }

    public static function pageConfig(string $page): array
    {
        return self::pageConfigs()[$page] ?? ['nav' => $page, 'sections' => []];
    }

    /** Saved-over-defaults view of one page, keyed by section. */
    public static function content(string $page): array
    {
        // The donation form is a working form; the other pages describe GAHSC's own programmes.
        return $page === self::PAGE_DONATE ? AboutUsContent::map($page) : AboutUsContent::page($page);
    }

    // ─────────────────────────── /donate ───────────────────────────

    private static function donateSections(): array
    {
        return [
            // Only the copy the Donate page actually shows is editable:
            // the cause cards of the donation form and the four payment-safety
            // lines. Everything else on that page is fixed design.
            'cause_cards' => ['type' => 'items', 'label' => 'Donate page — “Choose a cause” cards (title + text) — fixed 7, left to right', 'fields' => ['title', 'text'], 'defaults' => self::r([
                ['Scholarship Fund', 'Fee support for deserving students.'],
                ['Free Health Camps', 'Screening and checkups.'],
                ['Blood Donation Drive', 'Collection and awareness.'],
                ['Cardiac Care Training', 'Train cardiac care associates.'],
                ['Medical Lab Training', 'Pathology and lab skills.'],
                ['Community Outreach', 'Awareness in rural areas.'],
                ['Where needed most', 'Council decides.'],
            ])],
            'security_cards' => ['type' => 'items', 'label' => 'Donate page — “How we protect your payment” lines — fixed 4, top to bottom', 'fields' => ['text'], 'defaults' => self::r([
                ['Card and UPI details go straight to the gateway. We never see or store them.'],
                ['HTTPS, bot checks and rate limits guard every request.'],
                ['Each payment is verified server-side before a receipt is sent.'],
                ['Suspicious patterns are flagged for review before funds are confirmed.'],
            ], ['text'])],
        ];
    }

    // ─────────────────────────── /membership ───────────────────────────

    private static function membershipSections(): array
    {
        return [
            'hero' => ['type' => 'single', 'label' => 'Hero banner', 'defaults' => [
                'subtitle' => ('' . org_short('GAHSC') . ' Membership'),
                'title' => 'Become Part of a Growing Professional Community',
                'body' => 'Connect, learn, participate, contribute and grow with students, professionals, educators, consultants and organisations.',
            ]],
            'hero_tags' => ['type' => 'items', 'label' => 'Hero — journey words', 'fields' => ['title'], 'defaults' => self::r([
                ['Membership'], ['Engagement'], ['Networking'], ['Contribution'], ['Recognition'], ['Growth'],
            ])],
            'overview' => ['type' => 'single', 'label' => 'Overview', 'defaults' => [
                'subtitle' => 'Overview',
                'title' => 'A Community Built on Connection & Contribution',
                'body' => ("The Membership Programme of " . org_name('Globe Allied Healthcare Skill Council') . " (" . org_short('GAHSC') . ") gives eligible individuals, professionals, educators, organisations and other relevant stakeholders an opportunity to become part of a growing professional and educational community.\n\nMembership encourages professional networking, knowledge sharing, participation, recognition, community engagement, skill development and collaborative initiatives, helping members connect with like-minded individuals and organisations."),
            ]],
            'vision' => ['type' => 'single', 'label' => 'Vision card', 'defaults' => [
                'subtitle' => 'Our Vision',
                'title' => 'To build an active and inclusive professional community where members can Connect, Learn, Participate, Contribute and Grow.',
            ]],
            'vision_chips' => ['type' => 'items', 'label' => 'Vision chips', 'fields' => ['title'], 'defaults' => self::r([
                ['Connect'], ['Learn'], ['Participate'], ['Contribute'], ['Grow'],
            ])],
            'objectives' => ['type' => 'single', 'label' => 'Objectives heading', 'defaults' => [
                'subtitle' => 'Objectives',
                'title' => 'Objectives of Membership',
            ]],
            'objectives_left' => ['type' => 'items', 'label' => 'Objectives — first card', 'fields' => ['title'], 'defaults' => self::r([
                ['Build a professional and educational community.'],
                ['Encourage networking among members.'],
                ['Facilitate knowledge exchange.'],
                ['Promote professional engagement.'],
                ['Encourage participation in suitable Council activities.'],
            ])],
            'objectives_right' => ['type' => 'items', 'label' => 'Objectives — second card', 'fields' => ['title'], 'defaults' => self::r([
                ['Provide opportunities for recognition.'],
                ['Encourage volunteering and community participation.'],
                ['Support continuous learning and professional development.'],
                ['Connect members with relevant professional opportunities.'],
                ['Encourage responsible contribution to society.'],
            ])],
            'who' => ['type' => 'single', 'label' => 'Who can join — heading', 'defaults' => [
                'subtitle' => 'Who Can Join',
                'title' => 'Who Can Become a Member?',
                'body' => 'Depending on the applicable membership category and eligibility requirements, membership may be open to:',
            ]],
            'who_chips' => ['type' => 'items', 'label' => 'Who can join — chips', 'fields' => ['title'], 'defaults' => self::r([
                ['Students'], ['Graduates'], ['Healthcare professionals'], ['Allied healthcare professionals'],
                ['Educators'], ['Trainers'], ['Researchers'], ['Consultants'], ['Industry professionals'],
                ['Entrepreneurs'], ['Healthcare organisations'], ['Educational institutions'],
                ['Professional organisations'], ['Social workers'], ['Community volunteers'],
                ['Other eligible individuals or organisations'],
            ])],
            'categories' => ['type' => 'single', 'label' => 'Categories — heading', 'defaults' => [
                'subtitle' => 'Categories',
                'title' => 'Membership Categories',
                'body' => ('' . org_short('GAHSC') . ' may offer different membership categories based on the nature, qualification, professional background and intended engagement of the applicant.'),
            ]],
            'category_cards' => ['type' => 'items', 'label' => 'Membership category cards', 'fields' => ['title', 'text'], 'defaults' => self::r([
                ['Student Member', 'For eligible students currently pursuing education or training.'],
                ['Individual Member', "For individuals interested in participating in the Council's professional and educational activities."],
                ['Professional Member', 'For qualified professionals and practitioners in relevant fields.'],
                ['Associate Member', 'For individuals who wish to participate in appropriate educational, professional, networking or community activities.'],
                ['Faculty / Educator Member', 'For teachers, trainers, faculty members, academic professionals and educators.'],
                ['Consultant Member', 'For eligible consultants and subject-matter professionals.'],
                ['Institutional Member', 'For eligible educational, professional, healthcare or other organisations.'],
                ['Corporate / Industry Member', 'For eligible companies, employers, healthcare organisations and industry stakeholders.'],
            ])],
            'categories_note' => ['type' => 'single', 'label' => 'Categories — note', 'defaults' => [
                'body' => ("Note: Final membership categories, eligibility criteria, fees, validity, rights and privileges are defined by " . org_short('GAHSC') . "'s applicable membership policy."),
            ]],
            'eligibility' => ['type' => 'single', 'label' => 'Eligibility — heading', 'defaults' => [
                'subtitle' => 'Eligibility',
                'title' => 'Membership Eligibility',
                'body' => ('Applicants may be required to meet the eligibility criteria applicable to their selected category. ' . org_short('GAHSC') . ' may request supporting documents where necessary.'),
            ]],
            'eligibility_chips' => ['type' => 'items', 'label' => 'Eligibility factors', 'fields' => ['title'], 'defaults' => self::r([
                ['Educational qualification'], ['Professional background'], ['Current occupation'],
                ['Organisation affiliation'], ['Experience'], ['Student status'], ['Professional interest'],
                ['Relevant skills'], ['Purpose of membership'],
            ])],
            'process' => ['type' => 'single', 'label' => 'Application process — heading', 'defaults' => [
                'subtitle' => 'How to Apply',
                'title' => 'Membership Application Process',
                'body' => 'The general process may be:',
            ]],
            'process_steps' => ['type' => 'items', 'label' => 'Application process steps', 'fields' => ['title', 'text'], 'defaults' => self::r([
                ['Select Membership Category', 'Choose the appropriate membership type.'],
                ['Complete Application', 'Submit the online membership application with accurate information.'],
                ['Upload Documents', 'Provide supporting documents where applicable.'],
                ['Review', 'The submitted information may be reviewed by the appropriate authority.'],
                ['Membership Decision', 'The application may be accepted, kept pending for clarification, or declined based on the applicable criteria.'],
                ['Membership Confirmation', 'Approved applicants may receive membership confirmation and applicable membership information.'],
            ])],
            'engage' => ['type' => 'single', 'label' => 'Engagement — heading', 'defaults' => [
                'subtitle' => 'Engagement',
                'title' => 'More Than a Registration Status',
                'body' => 'Membership is intended to provide opportunities for active participation.',
            ]],
            'engagement_tabs' => ['type' => 'items', 'label' => 'Engagement tabs', 'fields' => ['title', 'text', 'body', 'note'], 'defaults' => self::r([
                ['Membership Engagement', 'Members may, where applicable:', self::lines([
                    'Participate in suitable activities.', 'Attend professional programmes.',
                    'Participate in networking initiatives.', 'Contribute knowledge and expertise.',
                    'Volunteer for suitable initiatives.', 'Submit nominations.',
                    'Participate in community initiatives.', 'Share professional achievements.',
                    'Explore consultant opportunities.', 'Participate in member engagement activities.',
                ]), 'Participation will depend on eligibility, availability, programme requirements and applicable policies.'],
                ['Professional Networking', 'Members may have opportunities to connect with:', self::lines([
                    'Other members', 'Healthcare professionals', 'Allied healthcare professionals', 'Educators',
                    'Trainers', 'Industry representatives', 'Entrepreneurs', 'Consultants', 'Researchers',
                    'Community contributors',
                ]), 'The purpose is to encourage responsible professional networking and knowledge exchange.'],
                ['Knowledge Sharing', 'Members may contribute to knowledge-sharing activities through appropriate channels. Possible contributions:', self::lines([
                    'Expert opinions', 'Educational presentations', 'Articles', 'Professional discussions',
                    'Workshops', 'Webinars', 'Knowledge-sharing sessions', 'Academic contributions',
                    'Professional experiences',
                ]), 'Any contribution remains subject to applicable editorial, professional, confidentiality and institutional requirements.'],
            ], ['title', 'text', 'body', 'note'])],
            'recognition' => ['type' => 'single', 'label' => 'Recognition — heading', 'defaults' => [
                'subtitle' => 'Recognition',
            ]],
            'recognition_cards' => ['type' => 'items', 'label' => 'Recognition cards', 'fields' => ['title', 'text', 'body', 'note'], 'defaults' => self::r([
                ['Member Recognition', ('' . org_short('GAHSC') . ' may recognise eligible members for appropriate achievements and contributions relating to:'), self::lines([
                    'Professional achievement', 'Educational contribution', 'Community contribution',
                    'Leadership', 'Innovation', 'Voluntary service', 'Skill development', 'Social contribution',
                ]), 'Recognition is subject to applicable criteria and review.'],
                ['Awards & Nominations', 'Members may be able to participate in appropriate:', self::lines([
                    'Award programmes', 'Recognition initiatives', 'Achievement recognition',
                    'Professional nominations', 'Honorary recognition processes',
                ]), 'Details of specific awards and nomination procedures will be published separately.'],
            ], ['title', 'text', 'body', 'note'])],
            'opportunities' => ['type' => 'single', 'label' => 'Opportunities — heading', 'defaults' => [
                'subtitle' => 'Opportunities',
                'title' => 'Volunteer, Engage & Consult',
            ]],
            'opportunity_tabs' => ['type' => 'items', 'label' => 'Opportunity tabs', 'fields' => ['title', 'text', 'body', 'note'], 'defaults' => self::r([
                ['Volunteer Opportunities', 'Members interested in social and community participation may have opportunities to volunteer in suitable initiatives. Possible areas:', self::lines([
                    'Community service', 'Educational support', 'Healthcare awareness', 'Social initiatives',
                    'Skill-development activities', 'Outreach activities', 'Event support', 'Digital support',
                    'Other suitable activities',
                ]), 'Volunteer participation is subject to availability and activity-specific requirements.'],
                ['Community Engagement', 'Members may also participate in appropriate community-oriented initiatives. Possible engagement areas:', self::lines([
                    'Community awareness', 'Educational outreach', 'Health and wellness awareness',
                    'Social welfare activities', 'Skill-development initiatives', 'Community support',
                    'Social initiatives',
                ]), 'Detailed programme information may be available under the Social & Community Engagement section.'],
                ['Consultant Opportunities', 'Members with suitable qualifications and professional experience may express interest in working as consultants. Potential areas:', self::lines([
                    'Academic consultancy', 'Healthcare consultancy', 'Skill-development consultancy',
                    'Training consultancy', 'Career consultancy', 'Industry consultancy', 'Research consultancy',
                    'Digital/technology consultancy', 'Marketing consultancy', 'International career consultancy',
                ]), 'Consultant engagement is subject to qualification, experience, requirement, review and applicable terms.'],
            ], ['title', 'text', 'body', 'note'])],
            'achievements' => ['type' => 'items', 'label' => 'Achievements / stories / communication cards', 'fields' => ['title', 'text', 'body', 'note'], 'defaults' => self::r([
                ['Member Achievements', 'Members may be invited to share appropriate professional or educational achievements.', self::lines([
                    'Academic achievements', 'Professional achievements', 'Awards', 'Certifications',
                    'Research contributions', 'Entrepreneurship', 'Community service', 'Innovation', 'Leadership',
                ]), 'Selected achievements may be featured on the website or in Council communications, subject to verification and consent.'],
                ['Member Success Stories', ('' . org_short('GAHSC') . ' may feature selected member journeys to highlight:'), self::lines([
                    'Educational growth', 'Professional development', 'Career progression', 'Entrepreneurship',
                    'Community contribution', 'Innovation', 'Skill development',
                ]), 'Publication will be subject to appropriate verification and consent.'],
                ['Member Communication', 'Members may receive information relating to applicable:', self::lines([
                    'Programmes', 'Events', 'Professional activities', 'Networking opportunities',
                    'Recognition initiatives', 'Volunteer opportunities', 'Community activities',
                    'Skill-development activities', 'Other relevant announcements',
                ]), 'Channels may include email, phone, website notifications or other appropriate channels.'],
            ], ['title', 'text', 'body', 'note'])],
            'terms' => ['type' => 'single', 'label' => 'Terms — heading', 'defaults' => [
                'subtitle' => 'Terms & Clarifications',
                'title' => 'Please Read Carefully',
            ]],
            'terms_cards' => ['type' => 'items', 'label' => 'Terms cards', 'fields' => ['title', 'text', 'body', 'note'], 'defaults' => self::r([
                ['Member Responsibilities', 'Members are expected to:', self::lines([
                    'Provide accurate information.', 'Maintain professional conduct.', 'Respect other members.',
                    'Follow applicable Council policies.', 'Protect confidential information.',
                    'Respect intellectual property.', 'Avoid misleading representation.',
                    'Use membership responsibly.', 'Follow applicable laws and regulations.',
                ]), ''],
                ['Membership Does Not Mean Professional Licence', ('Membership of ' . org_short('GAHSC') . ' should not automatically be interpreted as:'), self::lines([
                    'Government employment', 'Professional licence', 'Statutory registration',
                    'Professional registration', 'Government recognition', 'Academic degree',
                    'Qualification equivalence', 'Permission to practise a regulated profession',
                ]), 'Where a profession requires registration, licence, qualification or other statutory permission, members must independently satisfy the requirements of the competent authority.'],
                ['Membership & Employment', 'Membership does not guarantee:', self::lines([
                    'Employment', 'Placement', 'Internship', 'Salary', 'Recruitment', 'Promotion',
                    'Overseas employment', 'Business opportunities',
                ]), 'However, members may participate in appropriate career, networking, employer, internship and professional activities where available.'],
                ['Membership & Awards', "Membership may provide opportunities to participate in relevant recognition initiatives, subject to eligibility and selection criteria.\n\nBeing a member does not automatically qualify an individual for an award or honorary award. All awards and recognition remain subject to the relevant criteria, nomination process, review and decision-making procedure.", '', ''],
                ['Membership Validity', ('Membership validity, renewal requirements, applicable fees, category-specific conditions and other terms will be determined according to the applicable ' . org_short('GAHSC') . ' membership policy. Members may be required to renew their membership where applicable.'), '', ''],
                ['Suspension or Termination', 'Membership may be reviewed, suspended or terminated in accordance with applicable policy where there are serious concerns relating to:', self::lines([
                    'False information', 'Misrepresentation', 'Serious misconduct', 'Misuse of membership',
                    'Violation of applicable policies', ('Unauthorised use of ' . org_short('GAHSC') . ' identity'),
                    'Other serious breaches of applicable terms',
                ]), 'Any action will be subject to the relevant policy and circumstances.'],
            ], ['title', 'text', 'body', 'note'])],
            'privacy' => ['type' => 'single', 'label' => 'Membership information & privacy', 'defaults' => [
                'title' => 'Membership Information & Privacy',
                'body' => 'Information submitted during membership application or engagement should be handled responsibly. Applicants and members should avoid submitting unnecessary sensitive personal information. Member information may be used for legitimate purposes such as:',
            ]],
            'privacy_chips' => ['type' => 'items', 'label' => 'Privacy — purposes', 'fields' => ['title'], 'defaults' => self::r([
                ['Membership administration'], ['Communication'], ['Verification'],
                ['Programme participation'], ['Recognition'], ['Member services'],
            ])],
            'get_involved' => ['type' => 'single', 'label' => 'Get involved — heading', 'defaults' => [
                'subtitle' => 'Get Involved',
                'title' => 'Membership Is Only the Beginning',
                'body' => 'Members may explore additional opportunities:',
            ]],
            'involve_cards' => ['type' => 'items', 'label' => 'Get involved cards', 'fields' => ['title', 'text'], 'defaults' => self::r([
                ['Become a Member', ('Join the ' . org_short('GAHSC') . ' community.')],
                ['Seek Recognition', 'Participate in suitable awards and recognition initiatives.'],
                ['Volunteer', 'Contribute your time and skills to suitable initiatives.'],
                ['Become a Consultant', 'Share your professional expertise where appropriate.'],
                ['Community Engagement', 'Participate in suitable social and community initiatives.'],
                ['Share Your Achievement', 'Tell us about your professional or educational achievement.'],
            ])],
            'journey' => ['type' => 'single', 'label' => 'Membership journey — heading', 'defaults' => [
                'subtitle' => 'Membership Journey',
                'title' => ('Your Path With ' . org_short('GAHSC') . ''),
            ]],
            'journey_steps' => ['type' => 'items', 'label' => 'Membership journey steps', 'fields' => ['title'], 'defaults' => self::r([
                ['Explore Membership'], ['Choose Category'], ['Apply Online'], ['Application Review'],
                ['Membership Confirmation'], ['Connect'], ['Participate'], ['Contribute'],
                ['Get Recognised'], ['Grow with the Community'],
            ])],
            'faq' => ['type' => 'single', 'label' => 'FAQ heading', 'defaults' => [
                'subtitle' => 'FAQ',
                'title' => 'Frequently Asked Questions',
            ]],
            'faqs' => ['type' => 'items', 'label' => 'FAQ questions', 'fields' => ['title', 'text'], 'defaults' => self::r([
                ['Who can apply for membership?', 'Eligible students, professionals, educators, consultants, organisations, industry representatives and other relevant individuals may apply depending on the membership category.'],
                ['Is membership available online?', 'Yes, an online membership application process may be provided.'],
                ['Does membership guarantee a job?', 'No. Membership does not guarantee employment or placement.'],
                ['Can members participate in social activities?', 'Where suitable opportunities are available, members may participate in volunteer and community-oriented activities.'],
                ['Can members apply for awards?', 'Members may participate in applicable award or nomination processes if they meet the relevant criteria.'],
                ['Can members apply for Honorary Awards?', 'Honorary Award applications/nominations are subject to the separate eligibility and nomination process.'],
                ['Can I work as a consultant?', 'Eligible professionals may express interest through the Join as a Consultant process. Selection depends on qualifications, experience, requirements and applicable terms.'],
                ['Can organisations become members?', 'Where an institutional/corporate membership category is available, eligible organisations may apply.'],
                ['Is membership the same as professional registration?', 'No. Membership and statutory/professional registration are separate matters.'],
                ['Can I become a volunteer without becoming a member?', "This depends on the Council's volunteer policy. Both members and non-members may be considered as volunteers, subject to eligibility and screening."],
            ])],
            'notice' => ['type' => 'single', 'label' => 'Important notice', 'defaults' => [
                'title' => 'Important Notice',
                'body' => org_text("Membership applications are subject to the applicable eligibility criteria, review process, membership terms and organisational requirements.\n\nSubmission of an application does not automatically confirm membership.\n\nGAHSC reserves the right to request additional information or supporting documents where necessary.\n\nMembership does not automatically confer any government recognition, statutory authority, professional licence, academic qualification, employment, placement or professional registration."),
            ]],
            'contact' => ['type' => 'single', 'label' => 'Contact heading', 'defaults' => [
                'subtitle' => 'Contact Us',
                'title' => ('' . org_name('Globe Allied Healthcare Skill Council') . ' (' . org_short('GAHSC') . ')'),
            ]],
            'cta' => ['type' => 'single', 'label' => 'Closing call to action', 'defaults' => [
                'title' => 'Become a Member',
                'body' => 'Choose your category → Complete the application → Upload documents → Submit → Review → Membership confirmation',
            ]],
        ];
    }

    // ─────────────────────── /become-a-member ───────────────────────

    private static function becomeMemberSections(): array
    {
        return [
            'hero' => ['type' => 'single', 'label' => 'Hero banner', 'defaults' => [
                'subtitle' => 'Online Membership Registration',
                'title' => ('Join the ' . org_short('GAHSC') . ' Community'),
                'body' => ('Apply for membership of ' . org_name('Globe Allied Healthcare Skill Council') . ' and take part in suitable professional, educational, networking, recognition, volunteer and community-engagement initiatives.'),
            ]],
            'who' => ['type' => 'single', 'label' => 'Who can apply — heading', 'defaults' => [
                'subtitle' => 'Who Can Apply?',
                'title' => 'Open to Eligible Individuals & Organisations',
                'body' => 'Applicants are requested to provide accurate information and select the membership category that best represents their background and intended engagement.',
            ]],
            'who_chips' => ['type' => 'items', 'label' => 'Who can apply — chips', 'fields' => ['title'], 'defaults' => self::r([
                ['Students'], ['Graduates'], ['Healthcare professionals'], ['Allied healthcare professionals'],
                ['Educators and faculty members'], ['Trainers'], ['Researchers'], ['Consultants'],
                ['Industry professionals'], ['Entrepreneurs'], ['Social/community contributors'],
                ['Healthcare organisations'], ['Educational institutions'], ['Professional organisations'],
                ['Companies and other eligible organisations'],
            ])],
            'process' => ['type' => 'single', 'label' => 'Application process — heading', 'defaults' => [
                'subtitle' => 'Process',
                'title' => 'Membership Application Process',
            ]],
            'process_steps' => ['type' => 'items', 'label' => 'Application process steps', 'fields' => ['title'], 'defaults' => self::r([
                ['Select Membership Category'], ['Complete Online Form'], ['Upload Supporting Documents'],
                ['Declaration & Consent'], ['Submit Application'], ['Application Review'],
                ['Additional Information, if Required'], ['Membership Confirmation'],
            ])],
            'form' => ['type' => 'single', 'label' => 'Application form heading', 'defaults' => [
                'subtitle' => 'Application Form',
                'title' => 'Online Membership Application',
                'body' => 'Fields marked * are required. Your progress is saved on this device while you fill the form.',
            ]],
            'help' => ['type' => 'single', 'label' => 'Support band', 'defaults' => [
                'title' => 'Have Questions?',
                'body' => 'Our membership support team is happy to help you choose the right category.',
            ]],
        ];
    }

    // ─────────────────────── /membership-benefits ───────────────────────

    private static function benefitsSections(): array
    {
        return [
            'hero' => ['type' => 'single', 'label' => 'Hero banner', 'defaults' => [
                'subtitle' => org_name('Globe Allied Healthcare Skill Council'),
                'title' => 'Membership Benefits',
                'body' => ('Membership of ' . org_short('GAHSC') . ' gives students, professionals, educators, trainers, consultants, researchers, institutions and other eligible individuals a place in a professional and educational community, built for networking, knowledge sharing, skill development, community participation, recognition and meaningful engagement.'),
            ]],
            'motto' => ['type' => 'items', 'label' => 'Hero motto words', 'fields' => ['title'], 'defaults' => self::r([
                ['Build Connections.'], ['Share Knowledge.'], ['Grow Together.'],
            ])],
            'disclaimer' => ['type' => 'single', 'label' => 'Disclaimer bar', 'defaults' => [
                'title' => 'Please note:',
                'body' => 'Membership is not a professional licence, statutory registration, employment guarantee, government appointment or automatic professional recognition. Any regulated professional activity remains subject to applicable qualification, registration, licensing and legal requirements.',
            ]],
            'why' => ['type' => 'single', 'label' => 'Why join — heading', 'defaults' => [
                'subtitle' => 'Why Join?',
                'title' => ('Why Become a ' . org_short('GAHSC') . ' Member?'),
                'body' => 'Becoming a member can help eligible individuals and organisations:',
            ]],
            'why_chips' => ['type' => 'items', 'label' => 'Why join — chips', 'fields' => ['title'], 'defaults' => self::r([
                ['Connect with like-minded professionals'], ['Participate in educational and professional activities'],
                ['Share knowledge and experience'], ['Develop professional networks'],
                ['Participate in workshops, seminars and knowledge sessions'], ['Explore volunteering opportunities'],
                ['Participate in community and social initiatives'], ['Contribute to skill development activities'],
                ['Receive information about relevant programmes and activities'],
                ['Participate in recognition and award-related activities'],
                ['Explore mentoring and knowledge-sharing opportunities'],
                ['Connect with educational and professional communities'],
                ['Contribute to research, innovation and development initiatives'],
            ])],
            'benefits' => ['type' => 'single', 'label' => 'Key benefits — heading', 'defaults' => [
                'subtitle' => 'Key Membership Benefits',
                'title' => 'Opportunities Built Around Participation',
                'body' => 'Explore what membership can offer. Availability depends on the nature of each programme and applicable eligibility requirements.',
            ]],
            'benefit_cards' => ['type' => 'items', 'label' => 'Benefit cards', 'fields' => ['title', 'text', 'body', 'note'], 'defaults' => self::r([
                ['Professional Networking', 'Members may get opportunities to connect with:', self::lines(['Students', 'Educators', 'Trainers', 'Healthcare and allied healthcare professionals', 'Researchers', 'Consultants', 'Entrepreneurs', 'Institutions', 'Industry representatives', 'Community contributors']), 'Networking may support professional learning, collaboration and exchange of ideas.'],
                ['Knowledge Sharing', ('Members can contribute their knowledge and experience through appropriate ' . org_short('GAHSC') . ' activities. Possible opportunities:'), self::lines(['Knowledge-sharing sessions', 'Expert interactions', 'Academic discussions', 'Professional presentations', 'Training support', 'Mentoring', 'Educational content contribution', 'Workshops and seminars', 'Research discussions']), 'Participation depends on the nature of the programme and applicable eligibility requirements.'],
                ['Skill Development Opportunities', 'Members may participate in suitable:', self::lines(['Training programmes', 'Skill-development activities', 'Workshops', 'Seminars', 'Webinars', 'Awareness programmes', 'Professional development sessions', 'Capacity-building initiatives']), 'The availability of programmes may vary from time to time.'],
                ['Academic Engagement', 'Students, educators and academic professionals may participate in appropriate academic activities such as:', self::lines(['Academic discussions', 'Knowledge-sharing sessions', 'Student engagement activities', 'Faculty interactions', 'Educational workshops', 'Mentoring activities', 'Research-oriented discussions', 'Academic networking']), ''],
                ['Professional Development', 'Membership may support continuous professional development through exposure to:', self::lines(['Industry knowledge', 'Professional discussions', 'Expert sessions', 'Skill-development activities', 'Career awareness', 'Networking', 'Mentoring', 'Knowledge exchange']), 'Members are encouraged to take an active role rather than treating membership as only a certificate or identity.'],
                ['Community Engagement', 'Members may participate in appropriate social and community-oriented initiatives. Possible areas:', self::lines(['Community education', 'Healthcare awareness', 'Social welfare', 'Educational support', 'Skill-development initiatives', 'Awareness campaigns', 'Community volunteering', 'Outreach activities', 'Youth engagement', 'Social responsibility activities']), 'Participation may be voluntary and subject to programme-specific requirements.'],
                ['Volunteer Opportunities', ('Interested members may express their willingness to volunteer in suitable ' . org_short('GAHSC') . ' initiatives:'), self::lines(['Event support', 'Community outreach', 'Educational support', 'Awareness activities', 'Digital support', 'Skill-development programmes', 'Social welfare initiatives', 'Administrative/event assistance', 'Knowledge-sharing support']), ('Volunteer participation does not automatically create an employment relationship with ' . org_short('GAHSC') . '.')],
                ['Recognition & Awards', 'Eligible members may have opportunities to participate in appropriate:', self::lines(['Recognition programmes', 'Member appreciation activities', 'Achievement showcases', 'Award nominations', 'Professional recognition initiatives', 'Community contribution recognition']), 'Selection, nomination and award decisions are based on applicable criteria and organisational processes. Membership does not guarantee an award or recognition.'],
                ['Member Achievement Showcase', ('Subject to consent and verification, ' . org_short('GAHSC') . ' may highlight suitable member achievements through appropriate organisational platforms, such as:'), self::lines(['Academic achievements', 'Professional achievements', 'Research work', 'Community contributions', 'Volunteer activities', 'Entrepreneurship', 'Innovation', 'Professional milestones', 'Awards received from other organisations']), 'Members should provide accurate information and supporting documentation where requested.'],
                ['Mentoring & Guidance', 'Where suitable programmes are available, members may participate in mentoring and guidance in:', self::lines(['Academic guidance', 'Career awareness', 'Skill development', 'Professional development', 'Industry exposure', 'Entrepreneurship', 'Research guidance', 'Peer learning']), 'Mentoring availability depends on the programme, mentor expertise and organisational arrangements.'],
                ['Industry & Professional Connect', ('' . org_short('GAHSC') . ' membership may provide opportunities to engage with relevant professional and industry communities through:'), self::lines(['Industry interaction', 'Professional networking', 'Knowledge sessions', 'Expert discussions', 'Career awareness activities', 'Institutional interaction', 'Professional events']), 'Such activities are intended to promote learning and professional exposure.'],
                ['Research & Innovation Engagement', 'Members interested in research and innovation may participate in suitable activities such as:', self::lines(['Research discussions', 'Knowledge exchange', 'Innovation activities', 'Research presentations', 'Academic collaboration', 'Professional discussions', 'Project-oriented activities']), 'Any research collaboration is subject to applicable academic, ethical, institutional and intellectual-property requirements.'],
                ['Consultant Engagement Opportunities', 'Members with relevant expertise may express interest in working as consultants. Possible areas:', self::lines(['Academic consultancy', 'Training', 'Skill development', 'Healthcare and allied healthcare', 'Research', 'Career guidance', 'Industry engagement', 'Digital technology', 'Marketing', 'Professional development']), 'Consultant engagement is separate from ordinary membership and may require a separate application, qualification verification and approval.'],
                ['Digital & Online Engagement', 'Members may receive information about suitable online activities such as:', self::lines(['Webinars', 'Online discussions', 'Expert sessions', 'Digital learning activities', 'Online networking', 'Virtual knowledge-sharing programmes']), 'Participation may require separate registration.'],
                ['Membership Communication', 'Members may receive relevant organisational communication through approved channels. Depending on consent and relevance:', self::lines(['Programme announcements', 'Membership updates', 'Events', 'Workshops', 'Training opportunities', 'Recognition activities', 'Volunteer opportunities', 'Community initiatives', 'Important organisational notices']), 'Members may be provided with appropriate communication preferences.'],
                ['Membership Certificate / Identity', 'Where applicable, approved members may receive a membership-related:', self::lines(['Membership Number', 'Membership Certificate', 'Digital Membership Record', 'Membership Card/Identity document, if introduced']), 'The exact format and availability may depend on the membership category and organisational process.'],
            ], ['title', 'text', 'body', 'note'])],
            'benefits_note' => ['type' => 'single', 'label' => 'Key benefits — note', 'defaults' => [
                'body' => 'Membership benefits are activity-based. They are opportunities for participation and engagement, not guaranteed services. Availability of events, training, networking, recognition, consultancy, volunteering, mentoring and research activities may change according to organisational plans, resources, eligibility and programme requirements.',
            ]],
            'categories' => ['type' => 'single', 'label' => 'Categories — heading', 'defaults' => [
                'subtitle' => 'Categories',
                'title' => 'Membership Categories & Indicative Benefits',
            ]],
            'category_rows' => ['type' => 'items', 'label' => 'Categories table rows', 'fields' => ['title', 'text'], 'defaults' => self::r([
                ['Student Member', 'Academic engagement, networking, learning activities'],
                ['Individual Member', 'Professional networking and community engagement'],
                ['Professional Member', 'Professional interaction, knowledge sharing and development'],
                ['Faculty / Educator Member', 'Academic networking, mentoring and knowledge sharing'],
                ['Consultant Member', 'Professional expertise and consultancy-related engagement'],
                ['Associate Member', 'General professional and community engagement'],
                ['Institutional Member', 'Institutional networking and collaborative activities'],
                ['Corporate / Industry Member', 'Industry interaction and engagement opportunities'],
            ])],
            'categories_note' => ['type' => 'single', 'label' => 'Categories — note', 'defaults' => [
                'body' => 'Note: Actual benefits may vary according to membership category, programme availability and applicable terms.',
            ]],
            'path' => ['type' => 'single', 'label' => 'Engagement pathway — heading', 'defaults' => [
                'subtitle' => 'Engagement Pathway',
                'title' => 'Join → Connect → Participate → Contribute → Grow → Get Recognised',
            ]],
            'path_steps' => ['type' => 'items', 'label' => 'Engagement pathway steps', 'fields' => ['title', 'text'], 'defaults' => self::r([
                ['Join', 'Complete the membership application.'],
                ['Connect', 'Become part of the relevant professional and educational community.'],
                ['Participate', 'Take part in suitable activities.'],
                ['Contribute', 'Share knowledge, skills, experience or community support.'],
                ['Grow', 'Develop professional connections and learning opportunities.'],
                ['Get Recognised', 'Eligible contributions and achievements may be considered for appropriate recognition.'],
            ])],
            'for' => ['type' => 'single', 'label' => 'Benefits for you — heading', 'defaults' => [
                'subtitle' => 'Benefits for You',
                'title' => 'Find the Benefits That Fit Your Profile',
            ]],
            'for_tabs' => ['type' => 'items', 'label' => 'Profile benefit tabs', 'fields' => ['title', 'text', 'body', 'note'], 'defaults' => self::r([
                ['Students', 'Student members may benefit from opportunities related to:', self::lines(['Academic networking', 'Skill development', 'Professional awareness', 'Expert interaction', 'Workshops', 'Seminars', 'Career awareness', 'Mentoring', 'Volunteering', 'Community engagement']), 'Membership should complement, not replace, formal academic education and professional qualification requirements.'],
                ['Professionals', 'Professional members may use membership to:', self::lines(['Expand professional networks', 'Share expertise', 'Participate in knowledge sessions', 'Support mentoring', 'Participate in community initiatives', 'Explore collaboration opportunities', 'Participate in professional events', 'Contribute to skill development']), ''],
                ['Faculty & Educators', 'Faculty and educators may participate in:', self::lines(['Academic networking', 'Knowledge sharing', 'Mentoring', 'Training support', 'Expert sessions', 'Educational discussions', 'Research-related activities', 'Professional development initiatives']), ''],
                ['Consultants & Experts', 'Experienced professionals and subject-matter experts may explore opportunities for:', self::lines(['Consultancy', 'Training', 'Mentoring', 'Expert sessions', 'Curriculum-related inputs', 'Professional guidance', 'Research collaboration', 'Industry engagement']), 'A separate consultant application may be required.'],
                ['Institutions & Organisations', 'Institutional and organisational members may explore:', self::lines(['Professional networking', 'Academic collaboration', 'Knowledge exchange', 'Industry interaction', 'Community initiatives', 'Skill-development activities', 'Joint events', 'Research and innovation engagement']), 'Specific collaboration is subject to separate discussion and organisational approval.'],
            ], ['title', 'text', 'body', 'note'])],
            'limits' => ['type' => 'single', 'label' => 'Important clarifications — heading', 'defaults' => [
                'subtitle' => 'Good to Know',
                'title' => 'Important Clarifications',
            ]],
            'limit_cards' => ['type' => 'items', 'label' => 'Clarification cards', 'fields' => ['title', 'text', 'body', 'note'], 'defaults' => self::r([
                ['Membership Does Not Guarantee Employment', ('Membership of ' . org_short('GAHSC') . ' does not guarantee:'), self::lines(['Employment', 'Placement', 'Salary', 'Internship', 'Promotion', 'Government employment', 'Professional registration', 'Professional licence', 'Visa', 'Migration', 'Overseas employment', 'Admission to any institution']), 'Any employment or professional opportunity depends on the concerned employer, institution, authority and applicable eligibility requirements.'],
                ['Not Automatic Professional Recognition', 'Membership should not be interpreted as:', self::lines(['A government licence', 'Statutory registration', 'Professional council registration', 'Clinical practice authorisation', 'University degree', 'Academic equivalence', 'Government employment eligibility']), 'Members must independently satisfy all applicable legal, professional, academic and regulatory requirements.'],
                ['Member Responsibilities', 'Members are expected to:', self::lines(['Provide accurate information', 'Maintain professional conduct', 'Respect other members', ('Follow applicable ' . org_short('GAHSC') . ' policies'), 'Respect confidentiality', 'Avoid misleading claims', ('Avoid misuse of ' . org_short('GAHSC') . ' name or identity'), ('Avoid unauthorised representation of ' . org_short('GAHSC') . ''), 'Follow event/programme rules', 'Respect intellectual property', 'Provide genuine supporting documents when requested']), ''],
                ['Misuse of Membership', 'Membership may be reviewed, suspended or terminated where there is evidence of:', self::lines(['False information', 'Forged documents', 'Misrepresentation', 'Fraudulent activity', 'Misuse of membership identity', ('Unauthorised use of ' . org_short('GAHSC') . ' name/logo'), 'Serious misconduct', 'Harassment', 'Unlawful activity', 'Conduct that materially harms the organisation or its members']), 'Action will depend on the circumstances and applicable organisational procedures.'],
                ['Privacy & Personal Information', 'Information submitted during membership registration may be processed for legitimate membership-related purposes, including:', self::lines(['Application processing', 'Identity verification', 'Membership administration', 'Communication', 'Programme participation', 'Record maintenance', 'Recognition activities where consent is applicable']), "Personal information will be handled according to the organisation's applicable privacy practices."],
            ], ['title', 'text', 'body', 'note'])],
            'how' => ['type' => 'single', 'label' => 'How to join — heading', 'defaults' => [
                'subtitle' => 'How to Join',
                'title' => 'How to Become a Member',
            ]],
            'how_steps' => ['type' => 'items', 'label' => 'How to join steps', 'fields' => ['title'], 'defaults' => self::r([
                ['Visit the Membership section.'], ['Select Become a Member.'],
                ['Complete the online application form.'], ['Upload required documents, where applicable.'],
                ['Review and submit your application.'], ['Receive your application/reference number.'],
                [('' . org_short('GAHSC') . ' may review the submitted information and documents.')],
                ['If approved, membership details will be communicated through the applicable channel.'],
            ])],
            'cta' => ['type' => 'single', 'label' => 'Closing call to action', 'defaults' => [
                'title' => 'Ready to Become a Member?',
                'body' => 'Become part of a community focused on: Learning • Networking • Knowledge Sharing • Skill Development • Professional Engagement • Community Contribution',
            ]],
            'faq' => ['type' => 'single', 'label' => 'FAQ heading', 'defaults' => [
                'subtitle' => 'FAQ',
                'title' => 'Frequently Asked Questions',
            ]],
            'faqs' => ['type' => 'items', 'label' => 'FAQ questions', 'fields' => ['title', 'text'], 'defaults' => self::r([
                [('Who can become a ' . org_short('GAHSC') . ' member?'), 'Eligible students, professionals, educators, trainers, consultants, researchers, institutions, organisations and other suitable applicants may apply, depending on the membership category.'],
                ['Is membership available to students?', 'Yes, a Student Member category may be available.'],
                ['Can a professional become a member?', 'Yes, eligible professionals may apply under the relevant membership category.'],
                ['Can an organisation become a member?', 'Institutional and Corporate/Industry membership categories may be available.'],
                ['Does membership guarantee employment?', 'No.'],
                ['Does membership provide a professional licence?', 'No. Membership does not replace statutory registration, licensing or other legal requirements.'],
                ['Can members volunteer?', 'Yes, interested members may express their interest in volunteering.'],
                ['Can members become consultants?', 'Eligible members may separately apply for consultant opportunities where available.'],
                ['Can members receive awards?', 'Members may participate in eligible recognition or award processes, but membership does not guarantee an award.'],
                ['Can I participate in community activities?', 'Yes, eligible members may participate in suitable community and social engagement activities.'],
                ['Is membership permanent?', 'Membership validity depends on the applicable membership category and terms communicated at the time of approval.'],
                ['Can my membership be cancelled?', 'Membership may be suspended or terminated in accordance with applicable terms, policies and procedures.'],
            ])],
            'explore' => ['type' => 'single', 'label' => 'Explore more — heading', 'defaults' => [
                'subtitle' => 'Explore More',
                'title' => ('Get Involved With ' . org_short('GAHSC') . ''),
            ]],
            'explore_cards' => ['type' => 'items', 'label' => 'Explore more cards', 'fields' => ['title', 'text'], 'defaults' => self::r([
                ['Become a Member', ('Join the ' . org_short('GAHSC') . ' professional and educational community.')],
                ['Member Engagement', 'Explore ways to participate, contribute and connect.'],
                ['Awards & Recognition', 'Explore opportunities for member recognition.'],
                ['Volunteer With Us', 'Contribute your time, skills and knowledge to meaningful initiatives.'],
                ['Join as a Consultant', 'Share your professional expertise through suitable consultancy opportunities.'],
            ])],
            'notice' => ['type' => 'single', 'label' => 'Important notice', 'defaults' => [
                'title' => 'Important Notice',
                'body' => ("Membership of " . org_name('Globe Allied Healthcare Skill Council') . " (" . org_short('GAHSC') . ") is intended to facilitate educational, professional, networking, knowledge-sharing and community engagement opportunities.\n\nMembership does not by itself constitute government recognition, statutory professional registration, a professional licence, employment, placement, academic equivalence or permission to undertake any regulated activity.\n\nApplicants and members are responsible for complying with all applicable laws, regulations, professional registration requirements and institutional requirements."),
            ]],
            'contact' => ['type' => 'single', 'label' => 'Contact heading', 'defaults' => [
                'subtitle' => 'Contact Us',
                'title' => ('' . org_name('Globe Allied Healthcare Skill Council') . ' (' . org_short('GAHSC') . ')'),
            ]],
        ];
    }

    // ─────────────────────── /member-engagement ───────────────────────

    private static function engagementSections(): array
    {
        return [
            'hero' => ['type' => 'single', 'label' => 'Hero banner', 'defaults' => [
                'subtitle' => org_name('Globe Allied Healthcare Skill Council'),
                'title' => 'Member Engagement',
                'body' => 'Membership becomes more meaningful when members actively take part in educational, professional, networking and community-oriented activities. This framework helps you share your interests, contribute your knowledge and skills, and build meaningful professional connections.',
            ]],
            'motto' => ['type' => 'items', 'label' => 'Hero motto words', 'fields' => ['title'], 'defaults' => self::r([
                ['Connect'], ['Participate'], ['Contribute'], ['Grow'],
            ])],
            'what' => ['type' => 'single', 'label' => 'What is member engagement', 'defaults' => [
                'subtitle' => 'What is Member Engagement?',
                'title' => 'Active Participation, Your Way',
                'body' => ('Member Engagement refers to the active participation of ' . org_short('GAHSC') . ' members in suitable organisational, educational, professional, community and knowledge-sharing activities.'),
            ]],
            'participate_chips' => ['type' => 'items', 'label' => 'Members may participate according to', 'fields' => ['title'], 'defaults' => self::r([
                ['Qualification'], ['Professional background'], ['Skills'], ['Experience'],
                ['Area of interest'], ['Availability'], ['Membership category'], ['Programme-specific eligibility'],
            ])],
            'objectives' => ['type' => 'single', 'label' => 'Objectives heading', 'defaults' => [
                'subtitle' => 'Objectives',
                'title' => 'Objectives of Member Engagement',
            ]],
            'objective_items' => ['type' => 'items', 'label' => 'Objectives list', 'fields' => ['title'], 'defaults' => self::r([
                ['Encourage active participation'], ['Promote professional networking'],
                ['Facilitate knowledge sharing'], ['Encourage volunteering'],
                ['Support mentoring and guidance'], ['Encourage community participation'],
                ['Promote skill development'], ['Connect members with suitable activities'],
                ['Encourage research and innovation'], ['Create opportunities for professional contribution'],
                ['Recognise meaningful member contributions'],
            ])],
            'who' => ['type' => 'single', 'label' => 'Who can participate — heading', 'defaults' => [
                'subtitle' => 'Who Can Participate?',
                'title' => 'Open to All Membership Categories',
            ]],
            'who_chips' => ['type' => 'items', 'label' => 'Who can participate — categories', 'fields' => ['title'], 'defaults' => self::r([
                ['Student Members'], ['Individual Members'], ['Associate Members'], ['Professional Members'],
                ['Faculty / Educator Members'], ['Consultant Members'], ['Institutional Members'],
                ['Corporate / Industry Members'],
            ])],
            'areas' => ['type' => 'single', 'label' => 'Areas — heading', 'defaults' => [
                'subtitle' => 'Areas of Engagement',
                'title' => 'Choose Where You Want to Make an Impact',
                'body' => 'Members may express interest in one or more of the following areas:',
            ]],
            'area_cards' => ['type' => 'items', 'label' => 'Engagement area cards', 'fields' => ['title', 'body'], 'defaults' => self::r([
                ['Academic Engagement', self::lines(['Academic discussions', 'Student support', 'Knowledge sharing', 'Educational activities', 'Mentoring'])],
                ['Professional Engagement', self::lines(['Professional networking', 'Expert interaction', 'Industry discussions', 'Career awareness', 'Professional development'])],
                ['Skill Development', self::lines(['Training support', 'Workshops', 'Skill-sharing', 'Capacity-building activities'])],
                ['Research & Innovation', self::lines(['Research discussions', 'Innovation activities', 'Knowledge exchange', 'Academic collaboration'])],
                ['Community Engagement', self::lines(['Community awareness', 'Educational support', 'Social initiatives', 'Outreach activities'])],
                ['Volunteering', self::lines(['Event support', 'Digital support', 'Community activities', 'Awareness initiatives'])],
            ], ['title', 'body'])],
            'ways' => ['type' => 'single', 'label' => 'Ways to engage — heading', 'defaults' => [
                'subtitle' => 'Ways to Engage',
                'title' => 'Share, Connect, Learn & Support',
            ]],
            'way_cards' => ['type' => 'items', 'label' => 'Ways to engage cards', 'fields' => ['title', 'text', 'body', 'note'], 'defaults' => self::r([
                ['Knowledge Sharing', 'Members with relevant knowledge and experience may contribute through:', self::lines(['Presentations', 'Expert sessions', 'Knowledge-sharing programmes', 'Articles and educational content', 'Workshops', 'Seminars', 'Webinars', 'Mentoring sessions']), 'All contributions may be reviewed for suitability before publication or inclusion in an official programme.'],
                ['Professional Networking', ('' . org_short('GAHSC') . ' may facilitate opportunities for members to connect with other members and relevant professionals. Networking may support:'), self::lines(['Experience sharing', 'Professional discussions', 'Collaboration', 'Peer learning', 'Industry interaction', 'Academic interaction', 'Professional development']), 'Networking does not guarantee employment, business contracts or professional appointments.'],
                ['Member-to-Member Learning', 'Members may contribute to peer learning by sharing:', self::lines(['Professional experiences', 'Academic knowledge', 'Practical insights', 'Skill-based knowledge', 'Career experiences', 'Research interests', 'Industry perspectives']), 'Such interactions should remain respectful, accurate and professionally appropriate.'],
                ['Mentoring Opportunities', 'Experienced members may express interest in mentoring suitable participants in:', self::lines(['Academic development', 'Career awareness', 'Skill development', 'Professional development', 'Entrepreneurship', 'Research', 'Industry awareness']), 'Mentoring arrangements may be subject to separate approval and availability.'],
                ['Volunteer Engagement', 'Members interested in volunteering may participate in suitable activities:', self::lines(['Community support', 'Educational support', 'Healthcare awareness', 'Skill-development activities', 'Event assistance', 'Outreach', 'Digital support', 'Social welfare activities']), 'Indicate your volunteer interest through the Volunteer With Us section.'],
                ['Consultant Engagement', 'Members with relevant qualifications and experience may express interest in consultancy opportunities:', self::lines(['Academic consultancy', 'Healthcare and allied healthcare', 'Training', 'Skill development', 'Career guidance', 'Research', 'Digital technology', 'Industry', 'Marketing', 'Professional development']), 'Consultancy engagement requires a separate application and does not automatically follow from membership.'],
                ['Events & Programmes', 'Members may participate in suitable:', self::lines(['Workshops', 'Seminars', 'Webinars', 'Conferences', 'Training sessions', 'Awareness programmes', 'Professional interaction sessions', 'Community initiatives', 'Knowledge-sharing programmes']), 'Programme availability may vary from time to time.'],
            ], ['title', 'text', 'body', 'note'])],
            'levels' => ['type' => 'single', 'label' => 'Participation levels — heading', 'defaults' => [
                'subtitle' => 'Participation Levels',
                'title' => 'Grow Your Involvement Step by Step',
                'body' => 'To make engagement easier, members may participate at different levels.',
            ]],
            'level_cards' => ['type' => 'items', 'label' => 'Participation levels', 'fields' => ['title', 'text'], 'defaults' => self::r([
                ['Participant', 'Attend and participate in available activities.'],
                ['Contributor', 'Share knowledge, ideas or professional experience.'],
                ['Volunteer', 'Support suitable organisational or community initiatives.'],
                ['Mentor / Expert', 'Provide appropriate guidance or expert knowledge.'],
                ['Collaborator', 'Participate in suitable projects, research, training or professional initiatives.'],
            ])],
            'journey' => ['type' => 'single', 'label' => 'Journey — heading', 'defaults' => [
                'subtitle' => 'Your Journey',
                'title' => 'Member Engagement Journey',
            ]],
            'journey_steps' => ['type' => 'items', 'label' => 'Journey steps', 'fields' => ['title', 'text'], 'defaults' => self::r([
                ['JOIN', 'Become an approved member.'],
                ['EXPLORE', 'Select areas of interest.'],
                ['PARTICIPATE', 'Attend suitable programmes.'],
                ['CONTRIBUTE', 'Share skills, knowledge or experience.'],
                ['COLLABORATE', 'Connect with other members and organisations.'],
                ['GROW', 'Develop knowledge, skills and professional networks.'],
                ['RECOGNISE', 'Eligible contributions may be considered for appropriate recognition.'],
            ])],
            'form' => ['type' => 'single', 'label' => 'Interest form heading', 'defaults' => [
                'subtitle' => 'Interest Registration',
                'title' => 'Member Engagement Interest Form',
                'body' => 'Tell us how you would like to take part. Fields marked * are required.',
            ]],
            'guidelines' => ['type' => 'single', 'label' => 'Guidelines — heading', 'defaults' => [
                'subtitle' => 'Guidelines',
                'title' => 'Records, Recognition & Responsible Participation',
            ]],
            'guideline_cards' => ['type' => 'items', 'label' => 'Guideline cards', 'fields' => ['title', 'text', 'body', 'note'], 'defaults' => self::r([
                ['Member Engagement Record', ('' . org_short('GAHSC') . ' may maintain an internal participation record for members, where appropriate. Possible records:'), self::lines(['Programme attended', 'Volunteer activity', 'Knowledge-sharing activity', 'Training participation', 'Mentoring activity', 'Community contribution', 'Research participation', 'Event participation', 'Recognition received']), 'This can help maintain an organised record of member involvement.'],
                ['Recognition of Member Contribution', 'Meaningful contributions may be considered for appropriate:', self::lines(['Appreciation', 'Certificates', 'Member recognition', 'Achievement showcases', 'Awards', 'Special acknowledgements']), 'Recognition depends on applicable criteria and organisational decisions. Participation does not automatically qualify a member for recognition or an award.'],
                ['Professional Conduct During Engagement', ('Members participating in ' . org_short('GAHSC') . ' activities should:'), self::lines(['Maintain professional behaviour', 'Respect other participants', 'Avoid discrimination or harassment', 'Provide accurate information', 'Respect confidentiality', 'Follow event instructions', 'Respect intellectual property', ('Avoid unauthorised representation of ' . org_short('GAHSC') . ''), 'Avoid misleading professional claims']), ''],
                ['Intellectual Property', 'Where members contribute:', self::lines(['Presentations', 'Articles', 'Training materials', 'Research content', 'Images', 'Videos', 'Educational resources', 'Other intellectual property']), 'Ownership and permitted use should be clearly established where required. Members should not submit material that infringes the rights of another person or organisation.'],
                ['Privacy & Data Protection', 'Information submitted through the form may be used for:', self::lines(['Processing the engagement request', 'Contacting the member', 'Identifying suitable activities', 'Maintaining engagement records', 'Programme administration', 'Internal coordination']), "Any public use of a member's personal profile, photograph, achievement or contribution is handled according to applicable consent and organisational policy."],
                ['Important Clarification', 'Member Engagement creates opportunities for participation and contribution. It does not automatically create:', self::lines(['Employment', 'Consultancy', 'Partnership', 'Agency', 'Professional appointment', 'Government appointment', 'Clinical authorisation', 'Professional registration', 'Financial entitlement']), 'Any separate engagement requires appropriate approval and documentation where applicable.'],
            ], ['title', 'text', 'body', 'note'])],
            'faq' => ['type' => 'single', 'label' => 'FAQ heading', 'defaults' => [
                'subtitle' => 'FAQ',
                'title' => 'Frequently Asked Questions',
            ]],
            'faqs' => ['type' => 'items', 'label' => 'FAQ questions', 'fields' => ['title', 'text'], 'defaults' => self::r([
                ['Is Member Engagement compulsory?', 'No. Engagement is generally voluntary unless a specific programme states otherwise.'],
                ['Can students participate?', 'Yes, subject to the requirements of the particular activity.'],
                ['Can I volunteer?', 'Yes. Members can express their interest through the Volunteer With Us section.'],
                ['Can I become a mentor?', 'Members with suitable knowledge and experience may express interest in mentoring.'],
                ['Can I conduct a workshop?', 'Potentially, subject to suitability, expertise, programme requirements and organisational approval.'],
                ['Can I participate in research?', 'Suitable members may express interest in research-related activities.'],
                ['Does participation guarantee an award?', 'No.'],
                ['Does engagement guarantee employment?', 'No.'],
                ['Can non-members participate?', 'Some public activities may be open to non-members, while member-specific activities may require active membership.'],
                ['Can I change my areas of interest later?', 'Yes, where the organisation provides an option to update member information.'],
            ])],
            'cta' => ['type' => 'single', 'label' => 'Closing call to action', 'defaults' => [
                'title' => 'Become an Active Member',
                'body' => 'Membership is the beginning. Your knowledge, experience, skills and time can create greater value when you actively participate.',
            ]],
            'contact' => ['type' => 'single', 'label' => 'Contact heading', 'defaults' => [
                'subtitle' => 'Contact',
                'title' => ('' . org_name('Globe Allied Healthcare Skill Council') . ' (' . org_short('GAHSC') . ')'),
            ]],
        ];
    }
}
