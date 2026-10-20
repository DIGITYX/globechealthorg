<?php

namespace App\Models;

/**
 * Admin-editable content for the Employer Registration page
 * (Placement → Employer Registration).
 *
 * The page's original static copy lives here as defaults. Saved overrides go
 * into the shared `about_us_contents` table under page = 'employer-registration'
 * (one row per section), so the admin panel edits this page with the same
 * storage, form and reset flow as every other content page on the site.
 *
 * Section shapes used by the page:
 *   heading    – eyebrow + title + lead
 *   paragraph  – one paragraph of body copy
 *   chips      – a title plus an ordered list of short labels
 *   cards      – a title plus titled cards (title + text)
 *   contact    – the four contact tiles
 */
class EmployerRegistrationContent extends AboutUsContent
{
    public const PAGE = 'employer-registration';

    /** Section key => admin label, shape and defaults. */
    public static function sections(): array
    {
        return [
            'hero' => [
                'type' => 'single',
                'label' => 'Hero (top banner)',
                'defaults' => [
                    'title' => 'Employer Registration',
                    'subtitle' => 'Globe Allied Healthcare Skill Council',
                    'body' => 'Hospitals, healthcare organisations, diagnostic centres, laboratories, rehabilitation centres, companies, institutions and other eligible employers can connect with GAHSC for recruitment, internships, industry interaction, skill development, career programmes and professional networking.',
                ],
            ],
            'hero_tags' => [
                'type' => 'items',
                'label' => 'Hero — rotating motto words',
                'fields' => ['title'],
                'defaults' => [
                    'items' => [
                        ['title' => 'Recruit'],
                        ['title' => 'Mentor Interns'],
                        ['title' => 'Collaborate'],
                        ['title' => 'Network'],
                    ],
                ],
            ],
            'overview' => [
                'type' => 'single',
                'label' => 'Overview — what is employer registration',
                'defaults' => [
                    'title' => 'What Is Employer Registration?',
                    'subtitle' => 'Overview',
                    'body' => 'A structured way for organisations to express interest in engaging with suitable candidates and taking part in recruitment, career, internship, training, industry-connect and knowledge-sharing activities. Registered employers may explore:',
                ],
            ],
            'overview_chips' => [
                'type' => 'items',
                'label' => 'Overview — chips list',
                'fields' => ['title'],
                'defaults' => [
                    'items' => [
                        ['title' => 'Candidate sourcing'],
                        ['title' => 'Recruitment interaction'],
                        ['title' => 'Job opportunity communication'],
                        ['title' => 'Internship interaction'],
                        ['title' => 'Employer presentations'],
                        ['title' => 'Career seminars'],
                        ['title' => 'Industry workshops'],
                        ['title' => 'Skill-development discussions'],
                        ['title' => 'Professional networking'],
                        ['title' => 'Industry feedback'],
                        ['title' => 'Knowledge exchange'],
                    ],
                ],
            ],
            'purpose' => [
                'type' => 'single',
                'label' => 'Purpose card',
                'defaults' => [
                    'title' => 'Employer Registration Aims To',
                    'subtitle' => 'Purpose',
                ],
            ],
            'purpose_chips' => [
                'type' => 'items',
                'label' => 'Purpose — aims list',
                'fields' => ['title'],
                'defaults' => [
                    'items' => [
                        ['title' => 'Build a structured employer network'],
                        ['title' => 'Connect employers with suitable candidates'],
                        ['title' => 'Facilitate recruitment-related interaction'],
                        ['title' => 'Support internship opportunities'],
                        ['title' => 'Promote industry–institute collaboration'],
                        ['title' => 'Understand employer skill requirements'],
                        ['title' => 'Facilitate career awareness programmes'],
                        ['title' => 'Encourage professional networking'],
                        ['title' => 'Support industry-oriented skill development'],
                    ],
                ],
            ],
            'engage' => [
                'type' => 'single',
                'label' => 'How would you like to engage — heading',
                'defaults' => [
                    'title' => 'How Would You Like to Engage?',
                    'subtitle' => 'Get Started',
                    'body' => 'Pick an option and the registration form is pre-filled for it.',
                ],
            ],
            'engage_cards' => [
                'type' => 'items',
                'label' => 'Engagement cards',
                'fields' => ['title', 'text'],
                'defaults' => [
                    'items' => [
                        ['title' => 'Register as an Employer', 'text' => 'Join the employer network and explore professional engagement opportunities.'],
                        ['title' => 'Recruitment Opportunities', 'text' => 'Connect with suitable candidates through employer-led selection processes.'],
                        ['title' => 'Internship Opportunities', 'text' => 'Explore opportunities to provide practical exposure to eligible learners.'],
                        ['title' => 'Industry Collaboration', 'text' => 'Participate in workshops, seminars, expert sessions and industry activities.'],
                        ['title' => 'Healthcare Employers', 'text' => 'Connect with learners and professionals across healthcare and allied healthcare areas.'],
                        ['title' => 'International Employers', 'text' => 'Explore potential international professional engagement subject to applicable requirements.'],
                    ],
                ],
            ],
            'who' => [
                'type' => 'single',
                'label' => 'Who can register — heading',
                'defaults' => [
                    'title' => 'Open to Eligible Employers',
                    'subtitle' => 'Who Can Register?',
                    'body' => 'Tap a group to see the organisations it covers.',
                ],
            ],
            'who_cards' => [
                'type' => 'items',
                'label' => 'Who can register — groups',
                'fields' => ['title', 'text'],
                'defaults' => [
                    'items' => [
                        ['title' => 'Healthcare Organisations', 'text' => 'Hospitals, nursing homes, clinics, healthcare centres, healthcare service providers.'],
                        ['title' => 'Diagnostic & Laboratory', 'text' => 'Pathology laboratories, diagnostic centres, imaging centres, laboratory service providers.'],
                        ['title' => 'Allied Healthcare', 'text' => 'Physiotherapy centres, rehabilitation centres, allied healthcare facilities, wellness and support organisations.'],
                        ['title' => 'Other Employers', 'text' => 'Companies, educational institutions, training organisations, healthcare technology organisations, professional service organisations, skill-development organisations and other relevant employers.'],
                    ],
                ],
            ],
            'lifecycle' => [
                'type' => 'single',
                'label' => 'Employer opportunity lifecycle — heading',
                'defaults' => [
                    'title' => 'Register → Verify → Connect → Share → Interact → Select → Develop',
                    'subtitle' => 'Employer Opportunity Lifecycle',
                    'body' => 'Tap a step, or let it play automatically. The exact process may vary by organisation and proposed engagement.',
                ],
            ],
            'lifecycle_steps' => [
                'type' => 'items',
                'label' => 'Lifecycle steps',
                'fields' => ['title', 'text'],
                'defaults' => [
                    'items' => [
                        ['title' => 'Register', 'text' => 'Submit employer information.'],
                        ['title' => 'Verify', 'text' => 'Information may be reviewed: organisation identity, contact information, nature of business, relevance to programmes, job/internship requirements and professional suitability.'],
                        ['title' => 'Connect', 'text' => 'Establish communication with the relevant team.'],
                        ['title' => 'Share', 'text' => 'Submit job, internship or collaboration opportunities.'],
                        ['title' => 'Interact', 'text' => 'Engage with suitable candidates or learners.'],
                        ['title' => 'Select', 'text' => "Conduct the employer's independent selection process."],
                        ['title' => 'Develop', 'text' => 'Continue professional and industry engagement where appropriate.'],
                    ],
                ],
            ],
            'form' => [
                'type' => 'single',
                'label' => 'Registration form — heading',
                'defaults' => [
                    'title' => 'Register Your Organisation',
                    'subtitle' => 'Employer Registration Form',
                    'body' => 'Fields marked * are required. Progress is saved on this device (files are not saved).',
                ],
            ],
            'skills' => [
                'type' => 'single',
                'label' => 'Employer skill requirements — heading',
                'defaults' => [
                    'title' => 'Tell Us the Skills You Expect',
                    'subtitle' => 'Employer Skill Requirements',
                    'body' => 'This information helps inform career-readiness and skill-development activities.',
                ],
            ],
            'skills_cards' => [
                'type' => 'items',
                'label' => 'Skill requirement cards',
                'fields' => ['title', 'text'],
                'defaults' => [
                    'items' => [
                        ['title' => 'Technical Skills', 'text' => 'Role-specific technical competencies.'],
                        ['title' => 'Practical Skills', 'text' => 'Programme-specific practical abilities.'],
                        ['title' => 'Professional Skills', 'text' => 'Communication, teamwork, documentation, time management, workplace discipline.'],
                        ['title' => 'Digital Skills', 'text' => 'Computer literacy, digital documentation, relevant software/tools, online communication.'],
                    ],
                ],
            ],
            'outcomes' => [
                'type' => 'single',
                'label' => 'Registration & outcomes — heading',
                'defaults' => [
                    'title' => 'Registration Is Not a Placement Guarantee',
                    'subtitle' => 'Registration & Outcomes',
                    'body' => 'Internship opportunities depend on employer capacity, available positions, programme relevance, candidate eligibility, supervision, organisational policies, and timing and availability.',
                ],
            ],
            'outcome_cards' => [
                'type' => 'items',
                'label' => 'Registration & outcomes — cards',
                'fields' => ['title', 'text'],
                'defaults' => [
                    'items' => [
                        ['title' => 'Employer Registration', 'text' => 'Creates an opportunity for professional engagement.'],
                        ['title' => 'Recruitment Opportunity', 'text' => 'Provides an available employment opportunity.'],
                        ['title' => 'Candidate Selection', 'text' => "Remains the employer's decision."],
                        ['title' => 'Placement Outcome', 'text' => 'Occurs only when a candidate is selected and accepts/joins the opportunity.'],
                    ],
                ],
            ],
            'responsibilities' => [
                'type' => 'single',
                'label' => 'Responsibilities — heading',
                'defaults' => [
                    'title' => 'Recruit Responsibly',
                    'subtitle' => 'Responsibilities, Safety & Transparency',
                ],
            ],
            'responsibilities_cards' => [
                'type' => 'items',
                'label' => 'Responsibility cards',
                'fields' => ['title', 'text'],
                'defaults' => [
                    'items' => [
                        ['title' => 'Employer Responsibilities', 'text' => 'Provide accurate organisational information, genuine opportunities, clear eligibility requirements and accurate job descriptions; follow employment laws; respect candidate privacy.'],
                        ['title' => 'Employer Verification', 'text' => 'GAHSC may review organisation identity, contact information, nature of business, relevance to programmes, job/internship requirements and professional suitability.'],
                        ['title' => 'Recruitment Transparency', 'text' => 'Be clear about job role and location, working hours, employment type, salary/compensation, responsibilities, qualification and the selection process.'],
                        ['title' => 'Recruitment Fraud Prevention', 'text' => 'Do not misrepresent opportunities or organisations, demand inappropriate candidate payments, publish misleading salary claims or misrepresent overseas employment.'],
                        ['title' => 'Candidate Information & Privacy', 'text' => 'Protect candidate information, avoid unauthorised disclosure and follow applicable data-protection requirements.'],
                        ['title' => 'Code of Professional Conduct', 'text' => 'Maintain professional integrity, transparent communication, fair recruitment, respectful interaction, confidentiality and non-discrimination.'],
                        ['title' => 'Monitoring, Suspension & Removal', 'text' => 'Participation may be reviewed or suspended for false information, misleading advertisements, fraudulent activity, misconduct, candidate complaints or misuse of the Council&rsquo;s name.'],
                    ],
                ],
            ],
            'engagement' => [
                'type' => 'single',
                'label' => 'Industry engagement — heading',
                'defaults' => [
                    'title' => 'Beyond Recruitment',
                    'subtitle' => 'Industry Engagement',
                    'body' => 'Registered employers may be invited, where appropriate, to take part in:',
                ],
            ],
            'engagement_cards' => [
                'type' => 'items',
                'label' => 'Industry engagement cards',
                'fields' => ['title', 'text'],
                'defaults' => [
                    'items' => [
                        ['title' => 'Interaction Programmes', 'text' => 'Employer talks, career seminars, recruitment awareness sessions, expert lectures, industry panels, webinars, workshops, career fairs and networking events.'],
                        ['title' => 'Industry–Institute Collaboration', 'text' => 'Workshops and seminars, expert lectures, industry visits, career sessions, skill-development programmes, knowledge exchange, internship arrangements and research discussions.'],
                        ['title' => 'Skill Development Participation', 'text' => 'Guest lectures, workshops, practical demonstrations, expert sessions, career talks, industry-oriented training and professional mentoring.'],
                        ['title' => 'Employer Feedback & Network', 'text' => 'Feedback on candidate preparedness, skill gaps, technical requirements, communication, workplace behaviour, emerging roles and training needs.'],
                    ],
                ],
            ],
            'commitment' => [
                'type' => 'single',
                'label' => 'Our commitment band',
                'defaults' => [
                    'title' => 'Connect Meaningfully. Recruit Transparently. Grow Together.',
                    'subtitle' => 'Our Commitment',
                    'body' => 'A responsible, professional platform where employers and educational stakeholders connect, while maintaining transparency, professional responsibility and respect for applicable regulatory requirements.',
                ],
            ],
            'disclaimer' => [
                'type' => 'single',
                'label' => 'Important disclaimer',
                'defaults' => [
                    'title' => 'Important Disclaimer',
                    'body' => 'Employer Registration does not automatically mean that an organisation is an approved, accredited, certified, endorsed or government-recognised partner of GAHSC. Registration also does not guarantee candidate recruitment, placement, internship, employment, salary, business collaboration, government approval or professional recognition. For regulated healthcare roles, employers and candidates must comply with applicable qualification, registration, licensing, supervision and professional requirements.',
                ],
            ],
            'contact' => [
                'type' => 'single',
                'label' => 'Contact Us — heading',
                'defaults' => [
                    'title' => 'Globe Allied Healthcare Skill Council (GAHSC)',
                    'subtitle' => 'Contact Us',
                    'body' => 'For Employer Registration, Recruitment, Internship Opportunities, Industry Collaboration, Career Events, Skill Development or Professional Networking, contact the Council.',
                ],
            ],
            'contact_cards' => [
                'type' => 'items',
                'label' => 'Contact tiles (address, phone, email, website)',
                'fields' => ['title', 'text'],
                'defaults' => [
                    'items' => [
                        ['title' => 'Address', 'text' => 'Ground Floor, Right Side Block, 4 No. Debinibas Road, Motijheel, Telipukur, Dumdum, Kolkata – 700074, West Bengal, India'],
                        ['title' => 'Phone', 'text' => '+91 94327 19713'],
                        ['title' => 'Email', 'text' => 'globechealth@gmail.com'],
                        ['title' => 'Website', 'text' => 'https://globechealth.ac.in/'],
                    ],
                ],
            ],
        ];
    }

    public static function pageConfig(): array
    {
        return [
            'nav' => 'employer registration',
            'sections' => static::sections(),
        ];
    }

    /**
     * Saved-over-defaults view of the page, keyed by section. Delegates to the
     * shared AboutUsContent merge so items keep their design slot count.
     */
    public static function content(): array
    {
        return AboutUsContent::map(self::PAGE);
    }

}
