<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AboutUsContent extends Model
{
    protected $fillable = [
        'page',
        'section',
        'title',
        'subtitle',
        'body',
        'description',
        'items',
        'items_exact',
        'sort_order',
        'images',
    ];

    protected $casts = [
        'items' => 'array',
        'items_exact' => 'boolean',
        'images' => 'array',
    ];

    /**
     * All About Us pages with their sections and the hardcoded frontend
     * defaults. Admin-saved rows override these; anything not saved yet
     * renders exactly as today.
     *
     * Every section uses the same defaults shape:
     *   'defaults' => ['title' => .., 'subtitle' => .., 'body' => .., 'items' => [..]]
     * A field key is only present when the page design actually has a slot
     * for it, so the admin form renders exactly the fields the design shows.
     */
    public static function pages(): array
    {
        return [
            'who-we-are' => [
                'nav' => 'Who We Are',
                'sections' => [
                    'intro' => ['type' => 'single', 'label' => 'Intro Band (green headline line)', 'defaults' => [
                        'title' => '',
                    ]],
                    'about_block' => ['type' => 'single', 'label' => 'About Block (heading + text)', 'defaults' => [
                        'title' => 'About Us', 'subtitle' => org_name('Globe Allied Healthcare Skill Council'), 'body' => ('' . org_name('Globe Allied Healthcare Skill Council') . ' (' . org_short('GAHSC') . ') is a pioneering organization dedicated to enhancing healthcare skills and vocational training. Our mission is to bridge the gap between industry demand and skilled professionals by offering specialized courses in healthcare, paramedical sciences, and allied medical fields.'),
                    ]],
                    'mission' => ['type' => 'single', 'label' => 'Our Mission', 'defaults' => [
                        'title' => 'Our Mission', 'body' => 'We strive to develop a skilled workforce equipped with practical knowledge and hands-on experience in various healthcare domains. Our programs focus on producing competent professionals ready to contribute effectively to hospitals, clinics, and healthcare institutions.',
                    ]],
                    'vision' => ['type' => 'single', 'label' => 'Our Vision', 'defaults' => [
                        'title' => 'Our Vission', 'body' => 'To become a globally recognized healthcare skill development council that provides high-quality training, fosters innovation, and supports employment opportunities in the healthcare sector.',
                    ]],
                    'why_pills' => ['type' => 'items', 'label' => 'Why Choose Us — Pills (title + text, 2 lines each) — fixed 5, top to bottom', 'fields' => ['title', 'text'], 'defaults' => [
                        'items' => [
                            ['title' => 'Industry-Oriented Training', 'text' => 'Curriculum aligned with industry standards.'],
                            ['title' => 'Practical Exposure', 'text' => 'Hands-on training in well-equipped labs and hospitals.'],
                            ['title' => 'Expert Faculty', 'text' => 'Experienced professionals from the healthcare sector.'],
                            ['title' => 'Recognized Certification', 'text' => 'Enhancing employability and career growth.'],
                            ['title' => 'Placement Support', 'text' => 'Guidance for internships and job opportunities.'],
                        ],
                    ]],
                    'courses_heading' => ['type' => 'single', 'label' => 'Our Courses — Section Heading', 'defaults' => [
                        'title' => 'Our Courses',
                    ]],
                    'courses' => ['type' => 'items', 'label' => 'Our Courses Cards (title + text) — fixed 8, left to right', 'fields' => ['title', 'text'], 'defaults' => [
                        'items' => [
                            ['title' => 'Diploma in Medical Laboratory Technology (DMLT)', 'text' => 'Comprehensive training in medical laboratory techniques and diagnostics.'],
                            ['title' => 'B.Voc in Medical Image Technology', 'text' => 'Advanced training in medical imaging and radiology technology.'],
                            ['title' => 'B.Voc in Pharmaceutical Chemistry', 'text' => 'Specialized education in pharmaceutical sciences and chemistry.'],
                            ['title' => 'Nursing Assistant Training', 'text' => 'Professional training for nursing assistants in healthcare settings.'],
                            ['title' => 'Diploma in Cardiology Technician', 'text' => 'Specialized training in cardiac care and technology.'],
                            ['title' => 'Diploma in ICU Technician', 'text' => 'Intensive care unit technology and patient management training.'],
                            ['title' => 'Diploma in Health & Sanitary Inspector', 'text' => 'Training in health inspection and sanitation management.'],
                            ['title' => 'And many more...', 'text' => 'Explore our full range of healthcare programs.'],
                        ],
                    ]],
                    'why2_heading' => ['type' => 'single', 'label' => 'Why Choose Us? — Section Heading', 'defaults' => [
                        'title' => 'Why Choose Us?',
                    ]],
                    'why2' => ['type' => 'items', 'label' => 'Why Choose Us? Cards (title + text) — fixed 5, left to right', 'fields' => ['title', 'text'], 'defaults' => [
                        'items' => [
                            ['title' => 'Industry-Oriented<br>Training', 'text' => 'Curriculum aligned with industry standards.'],
                            ['title' => 'Practical<br>Exposure', 'text' => 'Hands-on training in well-equipped labs and hospitals.'],
                            ['title' => 'Expert<br>Faculty', 'text' => 'Experienced professionals from the healthcare sector.'],
                            ['title' => 'Recognized<br>Certification', 'text' => 'Enhancing employability and career growth.'],
                            ['title' => 'Placement<br>Support', 'text' => 'Guidance for internships and job opportunities.'],
                        ],
                    ]],
                    'services_heading' => ['type' => 'single', 'label' => 'Our Services — Section Heading', 'defaults' => [
                        'title' => 'Our Services',
                    ]],
                    'services' => ['type' => 'items', 'label' => 'Our Services Cards (title only) — fixed 4, left to right', 'fields' => ['title'], 'defaults' => [
                        'items' => [
                            ['title' => 'Skill-Based<br>Certification Programs'],
                            ['title' => 'Career Counseling<br>& Guidance'],
                            ['title' => 'Workshops<br>& Seminars'],
                            ['title' => 'Internship<br>& Placement Assistance'],
                        ],
                    ]],
                ],
            ],
            'our-vision-mission' => [
                'nav' => 'Our Vision & Mission',
                'sections' => [
                    'intro' => ['type' => 'single', 'label' => 'Intro Card (heading + paragraph)', 'defaults' => [
                        'title' => org_name('Globe Allied Healthcare Skill Council'), 'body' => ('' . org_name('Globe Allied Healthcare Skill Council') . ' (' . org_short('GAHSC') . ') is a pioneering organization dedicated to enhancing healthcare skills and vocational training. Our mission is to bridge the gap between industry demand and skilled professionals by offering specialized courses in healthcare, paramedical sciences, and allied medical fields.'),
                    ]],
                    'top_cards' => ['type' => 'items', 'label' => 'Top 3 Cards (title + text) — fixed 3, left to right', 'fields' => ['title', 'text'], 'defaults' => [
                        'items' => [
                            ['title' => 'Our Mission', 'text' => 'We strive to develop a skilled workforce equipped with practical knowledge and hands-on experience in various healthcare domains. Our programs focus on producing competent professionals ready to contribute effectively to hospitals, clinics, and healthcare institutions.'],
                            ['title' => 'Our Mission Goals', 'text' => 'Innovative Learning Approach – To integrate modern technology, research-driven curricula, and digital learning methodologies. Healthcare Accessibility – To contribute to the healthcare sector by producing highly skilled professionals who can serve in hospitals, clinics, and community healthcare settings.'],
                            ['title' => 'Our Vision', 'text' => 'To be a globally recognized leader in healthcare skill development, empowering individuals with industry-relevant expertise, fostering innovation in medical education, and bridging the gap between demand and skilled professionals. Our vision is to create a sustainable ecosystem where healthcare professionals are equipped with the necessary competencies to enhance patient care, promote well-being, and contribute to the global healthcare sector.'],
                        ],
                    ]],
                    'pillars' => ['type' => 'items', 'label' => 'Mission Pillars (title + text) — fixed 7, left to right', 'fields' => ['title', 'text'], 'defaults' => [
                        'items' => [
                            ['title' => 'Quality Skill Development', 'text' => 'To provide world-class skill training in healthcare, ensuring competency-based education and hands-on practice for aspiring professionals.'],
                            ['title' => 'Industry Collaboration', 'text' => 'To establish strong industry partnerships that facilitate real-world learning, internship opportunities, and employment placements.'],
                            ['title' => 'Innovative Learning Approach', 'text' => 'To integrate modern technology, research-driven curricula, and digital learning methodologies for comprehensive skill enhancement.'],
                            ['title' => 'Healthcare Accessibility', 'text' => 'To contribute to the healthcare sector by producing highly skilled professionals who can serve in hospitals, clinics, and community healthcare settings.'],
                            ['title' => 'Global Standards', 'text' => 'To align with international healthcare education standards and certifications, making skilled professionals globally competitive.'],
                            ['title' => 'Inclusive Education', 'text' => 'To promote accessible learning opportunities for students from diverse backgrounds, including rural and underprivileged communities.'],
                            ['title' => 'Sustainable Growth', 'text' => 'To continuously upgrade our training programs based on industry trends and healthcare advancements, ensuring long-term career growth for professionals.'],
                        ],
                    ]],
                ],
            ],
            'director-message' => [
                'nav' => 'Director Message',
                'sections' => [
                    'message' => ['type' => 'single', 'label' => 'Signature (name + designation)', 'defaults' => [
                        'title' => 'Mr. Prasenjit N Sahu', 'subtitle' => ('Director, ' . org_name('Globe Allied Healthcare Skill Council') . ''),
                    ]],
                    'paras' => ['type' => 'items', 'label' => 'Message Paragraphs (text only) — fixed 5, in order', 'fields' => ['text'], 'defaults' => [
                        'items' => [
                            ['text' => ('Welcome to the ' . org_name('Globe Allied Healthcare Skill Council') . ' (' . org_short('GAHSC') . '), where we are committed to shaping the future of healthcare by equipping aspiring professionals with industry-relevant skills and knowledge.')],
                            ['text' => ('The healthcare sector is rapidly evolving, demanding skilled individuals who can contribute effectively to patient care and medical advancements. At ' . org_short('GAHSC') . ', we bridge the gap between academic learning and practical expertise.')],
                            ['text' => ('At ' . org_short('GAHSC') . ', we bridge the gap between academic learning and practical expertise through our high-quality vocational training programs. Our diverse range of courses, from nursing assistance to advanced medical technology, ensures that learners gain the necessary competencies to excel in the healthcare industry.')],
                            ['text' => 'Our mission is to empower students with hands-on training, modern infrastructure, and expert mentorship. With affiliations to top healthcare institutions and real-world exposure through internships and practical training, we prepare candidates to be job-ready from day one.'],
                            ['text' => 'We invite students, healthcare aspirants, and professionals to join us in revolutionizing healthcare education. Together, we can create a skilled workforce dedicated to providing quality medical services to society.'],
                        ],
                    ]],
                    'highlights' => ['type' => 'items', 'label' => 'Highlights (title + text) — fixed 3, left to right', 'fields' => ['title', 'text'], 'defaults' => [
                        'items' => [
                            ['title' => 'Academia Meets Industry', 'text' => ('' . org_short('GAHSC') . ' provides vocational training, bridging academia and industry to develop skilled healthcare professionals through our diverse range of courses.')],
                            ['title' => 'Job-Ready Empowerment', 'text' => ('' . org_short('GAHSC') . ' empowers students with hands-on training, modern infrastructure, and expert mentorship, ensuring they are job-ready from day one.')],
                            ['title' => 'Healthcare Revolution', 'text' => 'We invite students, healthcare aspirants, and professionals to join us in revolutionizing healthcare education. Together, we can create a skilled workforce dedicated to providing quality medical services to society.'],
                        ],
                    ]],
                ],
            ],
            'why-choose-us' => [
                'nav' => 'Why Choose Us',
                'sections' => [
                    'intro' => ['type' => 'single', 'label' => 'Intro (heading + paragraph)', 'defaults' => [
                        'title' => 'Why Choose Us', 'body' => ('' . org_name('Globe Allied Healthcare Skill Council') . ' (' . org_short('GAHSC') . ') prepares students for real healthcare jobs. Our courses follow an industry-aligned curriculum, most of the practical training happens in hospitals and clinical settings, and our team supports every student from admission through to placement.'),
                    ]],
                    'stats' => ['type' => 'items', 'label' => 'Stat Card (value + label) — fixed 1', 'fields' => ['value', 'title'], 'defaults' => [
                        'items' => [
                            ['value' => '+20', 'title' => 'Years of Experience'],
                        ],
                    ]],
                    'features' => ['type' => 'items', 'label' => 'Feature Cards (title + text) — fixed 3, left to right', 'fields' => ['title', 'text'], 'defaults' => [
                        'items' => [
                            ['title' => 'Industry-Aligned Curriculum', 'text' => 'Courses are designed around what hospitals, laboratories and clinics expect from allied healthcare staff, and are updated as practice changes.'],
                            ['title' => 'Hands-On Clinical Training', 'text' => 'Students learn in the classroom and then practise their skills in hospitals and healthcare settings under experienced professionals.'],
                            ['title' => 'Career & Placement Support', 'text' => 'Career guidance, interview preparation and placement assistance help students take their first step into a healthcare career.'],
                        ],
                    ]],
                    'product' => ['type' => 'single', 'label' => 'Detail Block (heading + sub + paragraph)', 'defaults' => [
                        'title' => org_name('Globe Allied Healthcare Skill Council'), 'subtitle' => 'Why Choose Us', 'body' => 'Our industry-aligned courses, led by experienced healthcare professionals, combine practical training, career guidance, and affordable education. With hands-on learning, clinical internships, and diverse healthcare programs, we prepare students for successful careers in the medical field.',
                    ]],
                ],
            ],
            'accreditations-affiliations' => [
                'nav' => 'Accreditations & Affiliations',
                'sections' => [
                    'intro' => ['type' => 'single', 'label' => 'Recognitions & Approvals (heading + paragraph)', 'defaults' => [
                        'title' => 'Recognitions & Approvals', 'body' => ('' . org_name('Globe Allied Healthcare Skill Council') . ' (' . org_short('GAHSC') . ') is recognized and approved by leading authorities. We are empowering healthcare professionals with authentic and industry-recognized certifications. Our programs meet industry standards and regulatory requirements.'),
                    ]],
                    'stats' => ['type' => 'items', 'label' => 'Stats (value + label) — fixed 3, left to right', 'fields' => ['value', 'title'], 'defaults' => [
                        'items' => [
                            ['value' => '100+', 'title' => 'Partner Healthcare Institutions'],
                            ['value' => '5000+', 'title' => 'Skilled Professionals Trained'],
                            ['value' => '80%', 'title' => 'Successful Placement Rate'],
                        ],
                    ]],
                    'groups' => ['type' => 'items', 'label' => 'Affiliation Groups (title + paragraph) — fixed 7 to match the tab buttons', 'fields' => ['title', 'text'], 'defaults' => [
                        'items' => [
                            ['title' => 'Government & Regulatory Recognitions', 'text' => 'Approved by relevant Government Bodies. Compliant with applicable National Skill Development Guidelines. Recognized under Healthcare Education & Training Regulations.'],
                            ['title' => 'Affiliations & Collaborations', 'text' => 'Associated with National/International Healthcare Councils. Partnership with Hospitals, Medical Colleges, and Training Centers. Industry tie-ups with Leading Healthcare Brands.'],
                            ['title' => 'International Recognitions', 'text' => 'Certified by Global Healthcare Organizations. Compliance with WHO, ISO, and Other International Standards. Global acceptance of our certifications.'],
                            ['title' => 'Accreditations & Certifications', 'text' => 'Certified Skill Development Partner. Quality-Assured Certification Standards. Recognized under vocational and skill-based education initiatives.'],
                            ['title' => 'Memberships & Alliances', 'text' => 'Member of Healthcare Training Networks. Collaboration with Vocational Training & Skill Development Boards. Partnership with Government & Private Skill Development Organizations.'],
                            ['title' => 'Hospitals & Healthcare Centers', 'text' => 'Our affiliations with leading hospitals and healthcare centers provide students with hands-on practical exposure and internships.'],
                            ['title' => 'Development & Training Partners', 'text' => ('' . org_short('GAHSC') . ' is associated with multiple skill development partners, ensuring the best training resources and methodologies.')],
                        ],
                    ]],
                ],
            ],
            'students-success-story' => [
                'nav' => 'Student Success Stories',
                'sections' => [
                    'banner' => ['type' => 'single', 'label' => 'Banner (heading + 2 paragraphs)', 'defaults' => [
                        'title' => ('' . org_short('GAHSC') . ' provides world-class healthcare training with hands-on experience for career success.'),
                        'subtitle' => ('' . org_name('Globe Allied Healthcare Skill Council') . ' is dedicated to delivering world-class education an hands-on practical training to aspiring healthcare professionals.'),
                        'body' => 'We also provide 100% placement support, ensuring our students achieve successful careers. Join us today and become part of our ever-growing family of accomplished alumni!',
                    ]],
                    'story_card' => ['type' => 'single', 'label' => 'Story Card (heading + text)', 'defaults' => [
                        'title' => 'Student Success Story',
                        'body' => ('' . org_name('Globe Allied Healthcare Skill Council') . ' offers world-class education, hands-on training, and guaranteed placement support for aspiring healthcare professionals.'),
                    ]],
                    'infra' => ['type' => 'single', 'label' => 'Infrastructure (heading + paragraph)', 'defaults' => [
                        'title' => 'State-of-the-Art Infrastructure',
                        'body' => 'Equipped with smart boards, projectors, and ergonomic seating for an enhanced learning experience.Well-equipped labs for medical, diagnostic, and allied healthcare training, including:',
                    ]],
                    'quote' => ['type' => 'single', 'label' => 'Quote (paragraph)', 'defaults' => [
                        'body' => ('At ' . org_name('Globe Allied Healthcare Skill Council') . ' (' . org_short('GAHSC') . '), we are committed to social responsibility by fostering healthcare education, improving community well-being, and enhancing skill development for a healthier society.'),
                    ]],
                ],
            ],
            'our-facilites' => [
                'nav' => 'Our Facilities',
                'sections' => [
                    'intro' => ['type' => 'single', 'label' => 'Intro (heading + paragraph)', 'defaults' => [
                        'title' => 'Our Facilities', 'body' => 'We offer modern classrooms, a well-stocked library, advanced laboratories, secure hostel accommodation, a hygienic cafeteria, sports and recreation facilities, campus-wide Wi-Fi, and 24/7 security to ensure a safe and enriching learning environment.',
                    ]],
                    'banner' => ['type' => 'single', 'label' => 'Banner (left heading + right paragraph)', 'defaults' => [
                        'title' => ('' . org_name('Globe Allied Healthcare Skill Council') . ' (' . org_short('GAHSC') . ') offers world-class training and skill development in healthcare.'), 'subtitle' => ('' . org_name('Globe Allied Healthcare Skill Council') . ' (' . org_short('GAHSC') . ') offers world-class training and skill development in healthcare, supportive learning environment for aspiring professionals.'),
                    ]],
                    'facilities' => ['type' => 'items', 'label' => 'Facility Cards (title + paragraph 1 + paragraph 2) — fixed 3', 'fields' => ['title', 'text', 'body'], 'defaults' => [
                        'items' => [
                            ['title' => 'Career Prospects in Healthcare', 'text' => 'We strive to provide high-quality healthcare education and training to individuals from diverse backgrounds, including underprivileged and rural communities.'],
                            ['title' => 'Library & Research Facilities', 'text' => '1.Medical Library – Extensive collection of books, journals, and digital resources for healthcare and medical studies.', 'body' => '2.E-Library & Online Learning Portals – Access to digital content, e-books, research papers, and video lectures.'],
                            ['title' => 'Research & Development Center', 'text' => '1.Expert Faculty & Mentors: Qualified doctors, healthcare professionals, and industry experts.', 'body' => '2.Personalized Guidance: Mentorship and career support. Modern Hostel: Separate facilities for boys & girls with 24/7 security.'],
                        ],
                    ]],
                ],
            ],
            'quality-policy' => [
                'nav' => 'Quality Policy',
                'sections' => [
                    'intro' => ['type' => 'single', 'label' => 'Intro (heading + paragraphs — blank line between paragraphs)', 'defaults' => [
                        'title' => ('Quality Policy of ' . org_name('Globe Allied Healthcare Skill Council') . ''), 'body' => ("At " . org_name('Globe Allied Healthcare Skill Council') . " (" . org_short('GAHSC') . "), we are committed to providing high-quality healthcare skill education that meets national and international standards. Our goal is to equip healthcare professionals with the knowledge, skills, and ethical values needed to excel in their respective fields.\n\nOur quality policy is centered around excellence, continuous improvement, and industry-relevant training to ensure that our students meet the highest standards of healthcare practice."),
                    ]],
                    'points' => ['type' => 'items', 'label' => 'Policy Cards (title + text) — fixed 6', 'fields' => ['title', 'text'], 'defaults' => [
                        'items' => [
                            ['title' => 'Skill-Based Learning', 'text' => 'Ensure industry-aligned curriculum that focuses on practical, hands-on training. Regular updates to course content based on advancements in medical science and technology.'],
                            ['title' => 'Expert Faculty', 'text' => 'Engage highly qualified medical educators and industry experts. Continuous professional development for trainers to maintain teaching excellence.'],
                            ['title' => 'Modern Training Facilities', 'text' => 'Provide modern training facilities, including simulation labs, medical equipment, and e-learning platforms. Maintain hygienic, safe, and well-equipped learning environments.'],
                            ['title' => 'Continuous Improvement', 'text' => 'Implement a quality management system (QMS) for regular audits and improvements. Gather student feedback and employer insights to enhance training effectiveness.'],
                            ['title' => 'Regulatory Compliance', 'text' => 'Adhere to national healthcare education standards and regulatory requirements. Maintain compliance with health and safety protocols for practical training.'],
                            ['title' => 'Ethical & Professional Values', 'text' => 'Promote a culture of integrity, responsibility, and patient safety. Emphasize professional ethics and compassionate healthcare practices.'],
                        ],
                    ]],
                    'student' => ['type' => 'single', 'label' => 'Student-Centric Block (heading)', 'defaults' => [
                        'title' => 'Student-Centric Approach',
                    ]],
                    'student_cards' => ['type' => 'items', 'label' => 'Student-Centric Cards (title + text) — fixed 2', 'fields' => ['title', 'text'], 'defaults' => [
                        'items' => [
                            ['title' => 'Interactive Learning', 'text' => 'Encourage interactive learning, critical thinking, and problem-solving skills among students.'],
                            ['title' => 'Career Counseling', 'text' => 'Provide career counseling and placement assistance to ensure employability and professional growth.'],
                        ],
                    ]],
                ],
            ],
            'social-responsibility' => [
                'nav' => 'Social Responsibility',
                'sections' => [
                    'main' => ['type' => 'single', 'label' => 'Main Block (small line + effective date + heading)', 'defaults' => [
                        'title' => ('Social Responsibility at ' . org_short('GAHSC') . ''), 'subtitle' => 'Our Commitment', 'body' => 'Healthcare Skills for a Healthier Community',
                    ]],
                    'points' => ['type' => 'single_with_items', 'label' => 'Intro Paragraph + Bullet Points — fixed 4 bullets', 'fields' => ['text'], 'defaults' => [
                        'body' => ('At ' . org_name('Globe Allied Healthcare Skill Council') . ' (' . org_short('GAHSC') . '), we believe skilled healthcare workers make communities healthier. Alongside our courses, we work to bring health awareness, basic care and training opportunities to the people who need them most.'),
                        'items' => [
                            ['text' => 'Health awareness and screening camps'],
                            ['text' => 'Skill training for rural and underprivileged youth'],
                            ['text' => 'Support for community health workers'],
                            ['text' => 'Hygiene, nutrition and wellness programmes'],
                        ],
                    ]],
                    'mini_cards' => ['type' => 'items', 'label' => 'Mini Cards (stat + label) — fixed 4', 'fields' => ['value', 'title'], 'defaults' => [
                        'items' => [
                            ['value' => 'Health Camps', 'title' => 'Screening & awareness'],
                            ['value' => 'Skill Training', 'title' => 'For rural youth'],
                            ['value' => 'Community Health', 'title' => 'Support for health workers'],
                            ['value' => 'Wellness', 'title' => 'Hygiene & nutrition'],
                        ],
                    ]],
                    'quotes' => ['type' => 'items', 'label' => 'Quote Cards (text) — fixed 3', 'fields' => ['text'], 'defaults' => [
                        'items' => [
                            ['text' => 'Good healthcare starts with trained people. Every student we train adds one more skilled pair of hands to the community.'],
                            ['text' => 'We take healthcare education beyond the classroom, to villages, schools and neighbourhoods where awareness matters most.'],
                            ['text' => 'Skill development opens doors to dignified work, especially for young people from rural and underprivileged backgrounds.'],
                        ],
                    ]],
                ],
            ],
            'carrier-opportunites' => [
                'nav' => 'Careers & Opportunities',
                'sections' => [
                    'cards' => ['type' => 'items', 'label' => 'Info Cards (stat line + heading + text) — fixed 3', 'fields' => ['value', 'title', 'text'], 'defaults' => [
                        'items' => [
                            ['value' => 'Hospitals & Clinics', 'title' => 'Patient Care Roles', 'text' => 'Work alongside doctors and nurses in hospitals, nursing homes and clinics, supporting patient care every day.'],
                            ['value' => 'Labs & Diagnostics', 'title' => 'Technical Roles', 'text' => 'Join pathology labs, blood collection centres and diagnostic units as a trained technician or associate.'],
                            ['value' => 'Community & Beyond', 'title' => 'Wider Healthcare Roles', 'text' => 'Build a career in community health, healthcare administration or your own healthcare services.'],
                        ],
                    ]],
                    'cta' => ['type' => 'single', 'label' => 'Bottom CTA (heading + paragraph)', 'defaults' => [
                        'title' => ('Start Your Healthcare Career With ' . org_short('GAHSC') . ''),
                        'body' => 'Choose a course, train with experienced professionals and get support all the way to your first job. Apply online today or contact us to find the right course for you.',
                    ]],
                ],
            ],
        ];
    }

    /**
     * Footer content (separate from the About Us pages so it gets its own
     * admin menu). Same config shape as pages(), stored in the same table
     * with page = 'footer'.
     *
     * Every footer link is a real internal content page now: the footer's
     * Quick Links list links to its fixed route, the page renders the shared
     * fixed shell (aboutus/footer-content-page.blade.php — hero, TOC, card,
     * print button) around the admin-editable Description (HTML), and the
     * admin form shows only the Description box (title/URL are fixed, hence
     * not editable fields).
     */
    public static function footerPages(): array
    {
        // NOTE (Digital Library): this link previously pointed straight at the
        // external NDL site (https://ndl.iitkgp.ac.in/). It now opens an
        // internal /digital-library page whose body content links out to the
        // NDL resource, so footer click-through changes from "immediately
        // leave the site" to "show our page first".
        $links = [
            'digital-library' => ['Digital Library', '/digital-library'],
            'students-welfare' => ["Student's Welfare", '/students-welfare'],
            'privacy-policy' => ['Privacy Policy', '/privacy-policy'],
            'disclaimer' => ['Disclaimer', '/disclaimer'],
            'certification-verification' => ['Certification Verification', '/certification-verification'],
            'code-of-conduct' => ['Code of Conduct', '/code-of-conduct'],
            'policies-guidelines' => ['Policies & Guidelines', '/policies-guidelines'],
            'terms-conditions' => ['Terms & Conditions', '/terms-conditions'],
            'faqs-support' => ['FAQs & Support', '/faqs-support'],
            'refund-cancellation-policy' => ['Refund & Cancellation Policy', '/refund-cancellation-policy'],
        ];

        $pages = [];
        foreach ($links as $slug => [$label, $url]) {
            $pages['footer-' . $slug] = [
                'nav' => $label,
                'sections' => [
                    'link' => ['type' => 'single', 'label' => $label . ' — Footer Link', 'defaults' => [
                        'title' => $label,
                        'body' => $url,
                        // The Description (HTML) key is what flips the admin
                        // form into rich-text-only mode (no Title/Paragraph
                        // inputs). Empty for pages with no content yet — the
                        // admin writes those; we don't invent legal text.
                        'description' => '',
                    ]],
                ],
            ];
        }

        // Seeded starting content for the pages that have real content today:
        // Privacy Policy (the original policy text) plus Student's Welfare and
        // Digital Library (their existing page content, converted to plain
        // semantic HTML — Quill-safe: h2/h3/p/ul/ol/a/strong only). These
        // render until the admin saves their own version and come back on
        // "reset to default".
        $pages['footer-privacy-policy']['sections']['link']['defaults']['description'] =
            \App\Support\PolicyTextFormatter::toHtml(self::defaultPrivacyPolicyText())['html'];
        $pages['footer-students-welfare']['sections']['link']['defaults']['description'] =
            self::defaultStudentsWelfareDescription();
        $pages['footer-digital-library']['sections']['link']['defaults']['description'] =
            self::defaultDigitalLibraryDescription();

        return $pages;
    }

    /**
     * Footer "Activities" content — a parallel group to footerPages() above
     * (same config shape, same table, page = 'activity'). Each activity is a
     * real internal content page: the footer's Activities list links to its
     * fixed route, the page renders the same shared fixed shell
     * (aboutus/footer-content-page.blade.php) around the admin-editable
     * Description (HTML), and the admin form shows only the Description box
     * (title/URL are fixed, hence not editable fields).
     */
    public static function activityPages(): array
    {
        $links = [
            'workshops-training' => 'Workshops & Training',
            'seminars-webinars' => 'Seminars & Webinars',
            'industry-collaborations' => 'Industry Collaborations',
            'research-innovation' => 'Research & Innovation',
            'community-outreach-programs' => 'Community Outreach Programs',
            'social-welfare-activities' => 'Social Welfare Activities',
            'skill-development-camps' => 'Skill Development Camps',
            'cultural-sports-activities' => 'Cultural & Sports Activities',
            'awareness-programs' => 'Awareness Programs',
            'annual-events-celebrations' => 'Annual Events & Celebrations',
        ];

        $pages = [];
        foreach ($links as $slug => $label) {
            $pages['activity-' . $slug] = [
                'nav' => $label,
                'sections' => [
                    'link' => ['type' => 'single', 'label' => $label . ' — Activity', 'defaults' => [
                        'title' => $label,
                        // The activity's own fixed internal route.
                        'body' => '/' . $slug,
                        // The Description (HTML) key is what flips the admin
                        // form into rich-text-only mode (no Title/Paragraph
                        // inputs). Empty for pages with no content yet — the
                        // admin writes these; we don't invent activity copy.
                        'description' => '',
                        // Activity images — supports 1 or multiple uploads.
                        // Stored as JSON array of storage paths.
                        'images' => [],
                    ]],
                ],
            ];
        }

        return $pages;
    }

    /**
     * Navbar "Academics" dropdown content — parallel group to footerPages()
     * and activityPages() above (same config shape, same table, page =
     * 'navbar'). Each link is a real internal content page: the navbar
     * Academics dropdown links to its fixed route, the page renders the same
     * shared fixed shell (aboutus/footer-content-page.blade.php) around the
     * admin-editable Description (HTML), and the admin form shows only the
     * Description box (title/URL are fixed, hence not editable fields).
     *
     * NOTE: "Research & Innovation" already exists as a footer Activities
     * page (/research-innovation), so this navbar page deliberately uses the
     * free route path /researchinnovation instead.
     */
    public static function navbarPages(): array
    {
        $links = [
            'admission-process' => 'admission process',
            'internationalization-strategy' => 'Internationalization Strategy',
            'faculty-mentors' => 'faculty & mentors',
            'global-connect' => 'Global Connect',
            'internships-practical-training' => 'internships & practical training',
            'researchinnovation' => 'Research & Innovation',
            'student-resources' => 'Student Resources',
            'certifications-examinations' => 'certifications & examinations',
            'alumni-network' => 'alumni network',
        ];

        $pages = [];
        foreach ($links as $slug => $label) {
            $pages['navbar-' . $slug] = [
                'nav' => $label,
                'sections' => [
                    'link' => ['type' => 'single', 'label' => $label . ' — Navbar Link', 'defaults' => [
                        'title' => $label,
                        // The page's own fixed internal route.
                        'body' => '/' . $slug,
                        // The Description (HTML) key is what flips the admin
                        // form into rich-text-only mode (no Title/Paragraph
                        // inputs). Empty for pages with no content yet — the
                        // admin writes these; we don't invent navbar copy.
                        'description' => '',
                    ]],
                ],
            ];
        }

        return $pages;
    }

    /**
     * Navbar "Student Support" dropdown content — parallel group to
     * navbarPages() above (same config shape, same table, page = 'support').
     * Each link is a real internal content page: the navbar Student Support
     * dropdown links to its fixed route (/student-support/<slug>), the page
     * renders the same shared fixed shell
     * (aboutus/footer-content-page.blade.php) around the admin-editable
     * Description (HTML), and the admin form shows only the Description box
     * (title/URL are fixed, hence not editable fields).
     */
    public static function supportPages(): array
    {
        $links = [
            'academic-guidance-career-advisor' => 'academic guidance & career advisor',
            'earn-while-you-learn' => 'earn while you learn',
            'internships-placements' => 'internships & placements',
            'scholarships-financial-aid' => 'scholarships & financial aid',
            'anti-ragging-policy' => 'anti ragging policy',
            'health-wellbeing-services' => 'health & wellbeing services',
            'grievances' => 'grievances',
            'faqs-help-center' => 'faqs & help center',
        ];

        $descriptions = self::defaultSupportDescriptions();

        $pages = [];
        foreach ($links as $slug => $label) {
            $pages['support-' . $slug] = [
                'nav' => $label,
                'sections' => [
                    'link' => ['type' => 'single', 'label' => $label . ' — Student Support', 'defaults' => [
                        'title' => $label,
                        // The page's own fixed internal route.
                        'body' => '/student-support/' . $slug,
                        // Seeded starting Description (HTML). Admin-editable
                        // like every other content page; comes back on reset.
                        'description' => $descriptions[$slug] ?? '',
                    ]],
                ],
            ];
        }

        return $pages;
    }

    /**
     * Seeded starting content for the navbar Student Support pages, written
     * as plain semantic HTML (Quill-safe: h2/h3/p/ul/ol/a/strong only) so the
     * pages render with real content until the admin saves their own version.
     */
    private static function defaultSupportDescriptions(): array
    {
        return [
            'academic-guidance-career-advisor' => <<<'HTML'
<h2>Academic Guidance &amp; Career Advisor</h2>
<p>Our Academic Guidance &amp; Career Advisor service helps every student choose the right path and stay on track throughout their programme.</p>
<h3>What we offer</h3>
<ul>
<li>One-to-one academic counselling and study planning</li>
<li>Guidance on selecting the right course and specialisation</li>
<li>Career mapping and employability advice</li>
<li>Support with examinations, assignments and practical work</li>
<li>Referrals to internships and placement opportunities</li>
</ul>
<p>Students can reach out to the concerned academic team or their authorised study centre at any time for assistance.</p>
HTML,
            'earn-while-you-learn' => <<<'HTML'
<h2>Earn While You Learn</h2>
<p>Our Earn While You Learn initiative lets students gain real-world experience and a stipend while completing their healthcare programme.</p>
<h3>How it works</h3>
<ul>
<li>Work alongside experienced professionals at partner hospitals and healthcare centres</li>
<li>Earn a monthly stipend during your training period</li>
<li>Build practical skills that make you job-ready from day one</li>
<li>Gain mentorship and industry exposure while you study</li>
</ul>
<p>Ask your study centre about the Earn While You Learn opportunities available for your course.</p>
HTML,
            'internships-placements' => <<<'HTML'
<h2>Internships &amp; Placements</h2>
<p>We provide structured internship and placement support so students move smoothly from classroom learning to professional practice.</p>
<h3>Internships</h3>
<ul>
<li>Clinical and practical training at affiliated hospitals and centres</li>
<li>Supervised, hands-on experience aligned with your course</li>
</ul>
<h3>Placements</h3>
<ul>
<li>Resume and interview preparation</li>
<li>Access to our hiring-partner network</li>
<li>Placement drives and dedicated career support</li>
</ul>
HTML,
            'scholarships-financial-aid' => <<<'HTML'
<h2>Scholarships &amp; Financial Aid</h2>
<p>We believe financial constraints should never stand in the way of a healthcare career. Several scholarships and financial-aid options are available to deserving students.</p>
<ul>
<li>Merit-based scholarships for high-performing students</li>
<li>Support for students from economically weaker sections</li>
<li>Fee concessions and instalment facilities</li>
<li>Guidance on government and institutional scholarship schemes</li>
</ul>
<p>Contact the admissions team to check your eligibility and apply.</p>
HTML,
            'anti-ragging-policy' => org_text(<<<'HTML'
<h2>Anti Ragging Policy</h2>
<p>Globe Allied Healthcare Skill Council maintains a strict zero-tolerance approach towards ragging and any form of harassment or bullying.</p>
<h3>Our commitment</h3>
<ul>
<li>A safe, respectful and inclusive environment for every student</li>
<li>Clear reporting channels and a responsive Anti-Ragging Committee</li>
<li>Prompt and confidential action on every complaint</li>
<li>Strict disciplinary consequences for offenders</li>
</ul>
<p>Any student experiencing or witnessing ragging should report it immediately to the Anti-Ragging Committee or campus authorities.</p>
HTML),
            'health-wellbeing-services' => <<<'HTML'
<h2>Health &amp; Wellbeing Services</h2>
<p>Student wellbeing is at the heart of our approach. We offer support that helps students stay healthy, balanced and focused.</p>
<ul>
<li>Access to health check-ups and medical assistance</li>
<li>Guidance on nutrition, hygiene and preventive care</li>
<li>Mental-health and stress-management support</li>
<li>Wellness programmes and awareness sessions</li>
</ul>
HTML,
            'grievances' => <<<'HTML'
<h2>Grievances</h2>
<p>We are committed to addressing every student concern fairly, transparently and without delay.</p>
<h3>How to raise a grievance</h3>
<ol>
<li>Submit your concern in writing to the Grievance Redressal Committee or your study centre.</li>
<li>Receive an acknowledgement and a reference number.</li>
<li>Our committee reviews the matter and responds within a defined timeframe.</li>
<li>If unresolved, the grievance is escalated to the appropriate higher authority.</li>
</ol>
<p>All grievances are treated with strict confidentiality.</p>
HTML,
            'faqs-help-center' => <<<'HTML'
<h2>FAQs &amp; Help Center</h2>
<p>Find quick answers to the questions students ask us most.</p>
<h3>Admissions</h3>
<p><strong>How do I apply?</strong> Use the Online Admission link on our website, or contact the admissions team for guidance.</p>
<h3>Courses &amp; Exams</h3>
<p><strong>How are examinations conducted?</strong> Examinations follow the academic calendar and datesheets are published in advance.</p>
<h3>Documents &amp; Verification</h3>
<p><strong>How do I verify my certificate?</strong> Use the Certificate Verification link in the footer to validate any document we issue.</p>
<p>Still need help? Reach out to our support team through the contact details listed in the footer.</p>
HTML,
        ];
    }

    /**
     * Navbar "Media" dropdown content — parallel group to activityPages()
     * above (same config shape, same table, page = 'media'). Each link is a
     * real internal content page: the navbar Media dropdown links to its
     * fixed route (/media/<slug>), the page renders the same shared fixed
     * shell (aboutus/footer-content-page.blade.php) with the activity image
     * gallery around the admin-editable Description (HTML), and the admin
     * form shows the Description box plus the image upload field, exactly
     * like the footer Activities pages.
     */
    public static function mediaPages(): array
    {
        $links = [
            'latest-news-announcements' => 'Latest News & Announcements',
            'video-gallery' => 'Video Gallery',
            'photo-gallery' => 'Photo Gallery',
            'press-media-coverage' => 'Press & Media Coverage',
            'live-events-webinars' => 'Live Events & Webinars',
            'public-notices-circulars' => 'Public Notices & Circulars',
            'publications-research-papers' => 'Publications & Research Papers',
            'social-media-highlights' => 'Social Media Highlights',
            'infographics-reports' => 'Infographics & Reports',
            'student-alumni-spotlight' => 'Student & Alumni Spotlight',
        ];

        $descriptions = self::defaultMediaDescriptions();

        $pages = [];
        foreach ($links as $slug => $label) {
            $pages['media-' . $slug] = [
                'nav' => $label,
                'sections' => [
                    'link' => ['type' => 'single', 'label' => $label . ' — Media', 'defaults' => [
                        'title' => $label,
                        // The page's own fixed internal route.
                        'body' => '/media/' . $slug,
                        // Seeded starting Description (HTML). Admin-editable
                        // like every other content page; comes back on reset.
                        'description' => $descriptions[$slug] ?? '',
                        // Media images — supports 1 or multiple uploads.
                        // Stored as JSON array of storage paths.
                        'images' => [],
                    ]],
                ],
            ];
        }

        // Video Gallery is its own design: a grid of cinematic video cards, so
        // it is a CRUD list rather than a Description + gallery page. Every
        // item is one card — a text (its title) plus one .mp4 — stored in the
        // section's `items`, and the admin form can add, edit and remove rows
        // freely (see aboutus/video-gallery.blade.php for the rendering).
        $pages['media-video-gallery'] = [
            'nav' => $links['video-gallery'],
            'sections' => [
                'link' => [
                    'type' => 'video_crud',
                    'label' => $links['video-gallery'] . ' — Media',
                    'defaults' => [
                        'title' => '',
                        // The page's own fixed internal route.
                        'body' => '/media/video-gallery',
                        'items' => [],
                        'images' => [],
                        'accept' => '.mp4',
                        'video' => true,
                    ],
                ],
            ],
        ];

        // Photo Gallery follows the same CRUD shape as the Video Gallery, one
        // card per photo: a text (its caption) plus one image upload, held in
        // the section's `items`. Rendered by aboutus/photo-gallery.blade.php.
        $pages['media-photo-gallery'] = [
            'nav' => $links['photo-gallery'],
            'sections' => [
                'link' => [
                    'type' => 'photo_crud',
                    'label' => $links['photo-gallery'] . ' — Media',
                    'defaults' => [
                        'title' => '',
                        // The page's own fixed internal route.
                        'body' => '/media/photo-gallery',
                        'items' => [],
                        'images' => [],
                        'accept' => '.png,.jpg,.jpeg',
                    ],
                ],
            ],
        ];

        // Social Media Highlights — the same CRUD list as the galleries, one
        // post per card: the social platform it belongs to, the post text, the
        // post's own link and one image. Rendered by
        // aboutus/social-media-highlights.blade.php.
        $pages['media-social-media-highlights'] = [
            'nav' => $links['social-media-highlights'],
            'sections' => [
                'link' => [
                    'type' => 'social_crud',
                    'label' => $links['social-media-highlights'] . ' — Media',
                    'defaults' => [
                        'title' => '',
                        // The page's own fixed internal route.
                        'body' => '/media/social-media-highlights',
                        'items' => [],
                        'images' => [],
                        'accept' => '.png,.jpg,.jpeg',
                    ],
                ],
            ],
        ];

        // Live Events & Webinars — not a description page: a CRUD list of
        // sessions, one card per event (title, kind, start date & time and an
        // optional registration link). Rendered by
        // aboutus/live-events-webinars.blade.php, which counts down to each
        // start and moves past sessions to an "ended" state.
        $pages['media-live-events-webinars'] = [
            'nav' => $links['live-events-webinars'],
            'sections' => [
                'link' => [
                    'type' => 'events_crud',
                    'label' => $links['live-events-webinars'] . ' — Media',
                    'defaults' => [
                        'title' => '',
                        // The page's own fixed internal route.
                        'body' => '/media/live-events-webinars',
                        'items' => [],
                        'images' => [],
                    ],
                ],
            ],
        ];

        // Press & Media Coverage — a CRUD list of coverage items, one card per
        // article: headline, publication, date/year, an optional photo and the
        // link to the article. Rendered by
        // aboutus/press-media-coverage.blade.php as the mock's timeline.
        $pages['media-press-media-coverage'] = [
            'nav' => $links['press-media-coverage'],
            'sections' => [
                'link' => [
                    'type' => 'press_crud',
                    'label' => $links['press-media-coverage'] . ' — Media',
                    'defaults' => [
                        'title' => '',
                        // The page's own fixed internal route.
                        'body' => '/media/press-media-coverage',
                        'items' => [],
                        'images' => [],
                    ],
                ],
            ],
        ];

        // Publications & Research Papers — a CRUD list of papers, one card per
        // paper: the title (on its cover), the publishing cell/year line and an
        // optional link to the paper. Rendered by
        // aboutus/publications-research-papers.blade.php.
        $pages['media-publications-research-papers'] = [
            'nav' => $links['publications-research-papers'],
            'sections' => [
                'link' => [
                    'type' => 'publication_crud',
                    'label' => $links['publications-research-papers'] . ' — Media',
                    'defaults' => [
                        'title' => '',
                        // The page's own fixed internal route.
                        'body' => '/media/publications-research-papers',
                        'items' => [],
                        'images' => [],
                    ],
                ],
            ],
        ];

        // Infographics & Reports — impact stat tiles + progress bars + the
        // annual report PDF. The stat tiles are NOT this page's content: they
        // are fed by the same landing statistics the admin home menu manages
        // (LandingStatistic: static value or live DB count, per stat). This
        // page only edits the bars (one label + one percent each) and the
        // report file. Rendered by aboutus/infographics-reports.blade.php.
        $pages['media-infographics-reports'] = [
            'nav' => $links['infographics-reports'],
            'sections' => [
                'link' => [
                    'type' => 'report_crud',
                    'label' => $links['infographics-reports'] . ' — Media',
                    'defaults' => [
                        'title' => '',
                        // The page's own fixed internal route.
                        'body' => '/media/infographics-reports',
                        'items' => [],
                        'images' => [],
                        'accept' => '.pdf',
                        'report' => true,
                    ],
                ],
            ],
        ];

        // Public Notices & Circulars — nothing to edit here: the page lists
        // the notices added from Home menu → notices (NoticeContent), so the
        // admin pane only explains where they come from. The section still
        // holds the page's fixed route (/media/public-notices-circulars) that
        // the navbar Media dropdown and the page's own tabs strip link to.
        $pages['media-public-notices-circulars'] = [
            'nav' => $links['public-notices-circulars'],
            'sections' => [
                'link' => [
                    'type' => 'notices_info',
                    'label' => $links['public-notices-circulars'] . ' — Media',
                    'defaults' => [
                        'title' => '',
                        // The page's own fixed internal route.
                        'body' => '/media/public-notices-circulars',
                    ],
                ],
            ],
        ];

        // Student & Alumni Spotlight — the same CRUD list as the galleries,
        // one profile card each: a photo, the person's name, a second line for
        // their position/company/location and their message, held in the
        // section's `items`. Rendered by
        // aboutus/student-alumni-spotlight.blade.php.
        $pages['media-student-alumni-spotlight'] = [
            'nav' => $links['student-alumni-spotlight'],
            'sections' => [
                'link' => [
                    'type' => 'spotlight_crud',
                    'label' => $links['student-alumni-spotlight'] . ' — Media',
                    'defaults' => [
                        'title' => '',
                        // The page's own fixed internal route.
                        'body' => '/media/student-alumni-spotlight',
                        'items' => [],
                        'images' => [],
                        'accept' => '.png,.jpg,.jpeg',
                    ],
                ],
            ],
        ];

        return $pages;
    }

    /**
     * Navbar "Placement" dropdown content — parallel group to
     * supportPages()/mediaPages()/instituteZonePages() above (same config
     * shape, same table, page = 'placement-<slug>'). Each link is a real
     * internal content page: the navbar Placement dropdown links to its fixed
     * route (/placement/<slug>), the page renders the same shared fixed shell
     * (aboutus/footer-content-page.blade.php) around the admin-editable
     * Description (HTML), and the admin form shows only the Description box
     * (title/URL are fixed, hence not editable fields). Description-only:
     * no image upload — that is the separate Media group.
     */
    public static function placementPages(): array
    {
        $links = [
            'career-opportunities' => 'career opportunities',
            'placement-process' => 'placement process',
            'capacity-development-skill-enhancement' => 'capacity development & skill enhancement initiatives',
            'hiring-partners-hospitals' => 'hiring partners & hospitals',
            'industries-institute-partnership-cell' => 'industries institute partnership cell',
            'placement-statistics' => 'placement statistics',
            'internship-programs' => 'internship programs',
            'entrepreneurship-development-cell' => 'entrepreneurship development cell',
            'success-stories' => 'success stories',
            'industry-connect-networking' => 'industry connect & networking',
            'international-job-opportunities' => 'international job opportunities',
        ];

        $pages = [];
        foreach ($links as $slug => $label) {
            $pages['placement-' . $slug] = [
                'nav' => $label,
                'sections' => [
                    'link' => ['type' => 'single', 'label' => $label . ' — Placement', 'defaults' => [
                        'title' => $label,
                        // The page's own fixed internal route.
                        'body' => '/placement/' . $slug,
                        // Seeded starting Description (HTML). Admin-editable
                        // like every other content page.
                        'description' => '',
                    ]],
                ],
            ];
        }

        // Hiring Partners & Hospitals follows the Media flow: in addition to the
        // Description it accepts 1 or many image uploads (stored as a JSON array
        // of storage paths), and the frontend shows them in the shared gallery.
        // The `images` key is what turns on the admin image field and the
        // frontend gallery for this one page.
        $pages['placement-hiring-partners-hospitals']['sections']['link']['defaults']['images'] = [];

        return $pages;
    }

    /**
     * Navbar "Institute Zone" dropdown content — parallel group to
     * supportPages()/mediaPages()/placementPages() above (same config
     * shape, same table, page = 'institute-zone-'). Each link is a real
     * internal content page: the navbar Institute Zone dropdown links to its
     * fixed route (/institute-zone/<slug>), the page renders the same shared
     * fixed shell (aboutus/footer-content-page.blade.php) around the
     * admin-editable Description (HTML), and the admin form shows only the
     * Description box (title/URL are fixed, hence not editable fields).
     */
    public static function instituteZonePages(): array
    {
        $links = [
            'accreditations-recognitions' => 'accreditations & recognitions',
            // Not a Description page: this one is the online affiliation
            // application (see the override after the loop below).
            'online-affiliation' => 'online affiliation',
            'affiliation-process' => 'affiliation process',
            'campus-facilities' => 'campus & facilities',
            'research-development' => 'research & development',
            'governance-policies' => 'governance & policies',
            'industry-collaborations' => 'industry collaborations',
            'innovation-incubation-center' => 'innovation & incubation center',
            'events-conferences' => 'events & conferences',
        ];

        $descriptions = self::defaultInstituteZoneDescriptions();

        $pages = [];
        foreach ($links as $slug => $label) {
            $pages['institute-zone-' . $slug] = [
                'nav' => $label,
                'sections' => [
                    'link' => ['type' => 'single', 'label' => $label . ' — Institute Zone', 'defaults' => [
                        'title' => $label,
                        // The page's own fixed internal route.
                        'body' => '/institute-zone/' . $slug,
                        // Seeded starting Description (HTML). Admin-editable
                        // like every other content page; comes back on reset.
                        'description' => $descriptions[$slug] ?? '',
                    ]],
                ],
            ];
        }

        // Online Affiliation is a design page of its own (hero, fees, procedure,
        // documents, the multi-step application form, CTA and contact), not the
        // shared Description shell. Its editable blocks are the ones below; the
        // form itself is fixed and posts to AffiliationController. The
        // applications it receives live in the affiliation_applications table
        // (admin: Institute Zone → online affiliation → form).
        $pages['institute-zone-online-affiliation'] = [
            'nav' => $links['online-affiliation'],
            'sections' => [
                'link' => ['type' => 'single', 'label' => 'Page link (menu label + fixed route)', 'defaults' => [
                    'title' => $links['online-affiliation'],
                    'body' => '/institute-zone/online-affiliation',
                ]],
                'hero' => ['type' => 'single', 'label' => 'Hero — tag, heading and intro', 'defaults' => [
                    'title' => 'Application for Affiliation',
                    'subtitle' => org_tagline('An Autonomous Council Registered by Government of India'),
                    'body' => ('Institutes and colleges can apply to become affiliated with ' . org_name('Globe Allied Healthcare Skill Council') . '. Submit your institute, centre head, infrastructure, staff and governing body details online, with supporting documents.'),
                ]],
                'notice' => ['type' => 'single', 'label' => 'Important note above the fees (heading + text)', 'defaults' => [
                    'title' => 'Please Note',
                    'body' => ('The “For Head Office Use Only” section of the paper form (date of approval, study centre code, fees received, receipt/draft/cheque no.) is completed by ' . org_short('GAHSC') . ' and is not part of this online form.'),
                ]],
                'fees' => ['type' => 'single_with_items', 'label' => 'Affiliation Fees — intro paragraph + fee cards (name, amount, amount in words)', 'fields' => ['title', 'value', 'text'], 'defaults' => [
                    'body' => ('As per norms of the Council. Payable in Cash / DD / Cheque / NEFT / Online Payment in favour of “' . org_name('Globe Allied Healthcare Skill Council') . '”, payable at Kolkata.'),
                    'items' => [
                        ['title' => 'Affiliation Fee', 'value' => 'Rs. 30,000', 'text' => 'Thirty Thousand'],
                        ['title' => 'Renewal (every 5 years)', 'value' => 'Rs. 10,000', 'text' => 'Ten Thousand'],
                        ['title' => 'Re-affiliation Fee', 'value' => 'Rs. 19,000', 'text' => 'Nineteen Thousand'],
                    ],
                ]],
                'terms' => ['type' => 'items', 'label' => 'Fee Terms — bullet list', 'fields' => ['text'], 'defaults' => [
                    'items' => [
                        ['text' => 'Affiliation fee will not be returned in any form, nor adjusted in any other way'],
                        ['text' => 'Affiliation Certificate, Admission Form and Prospectus are provided only after receiving the affiliation fee'],
                        ['text' => 'Affiliation is for lifetime'],
                        ['text' => 'Renewal is compulsory every five years'],
                        ['text' => 'If not renewed, the association will end'],
                        ['text' => 'Re-affiliation requires a new form and the re-affiliation fee'],
                    ],
                ]],
                'procedure' => ['type' => 'items', 'label' => 'Affiliation Procedure — steps (title + text)', 'fields' => ['title', 'text'], 'defaults' => [
                    'items' => [
                        ['title' => 'Submit Form & Documents', 'text' => 'Submit the affiliation form with all required documents.'],
                        ['title' => 'Verification & Inspection', 'text' => 'The Council verifies all documents and goes to the institute for inspection.'],
                        ['title' => 'Affiliation Certificate', 'text' => ('After verification and inspection, ' . org_name('Globe Allied Healthcare Skill Council') . ' provides the affiliation certificate.')],
                        ['title' => 'Follow Council Rules', 'text' => 'The affiliated institution/college follows the rules of the Council.'],
                        ['title' => 'Promote Training', 'text' => 'The institution works for the promotion, development, teaching and training of Globe Allied / paramedical.'],
                    ],
                ]],
                'documents' => ['type' => 'items', 'label' => 'Documents to keep ready (title + text)', 'fields' => ['title', 'text'], 'defaults' => [
                    'items' => [
                        ['title' => 'Registration Certificate', 'text' => 'Trust / Society / Company / Any Others.'],
                        ['title' => 'PAN Card', 'text' => 'Of the Institute / College (if available).'],
                        ['title' => 'Address Proof of Institution', 'text' => 'Lease Deed / Rent Agreement / Sale Deed / Ownership Documents.'],
                        ['title' => 'Floor Plan / Layout Map', 'text' => 'Of the Institution.'],
                        ['title' => 'Photo ID & Address Proof', 'text' => 'Of Head Management.'],
                        ['title' => 'Facility Photographs', 'text' => 'Theory Classroom, Practical Classroom, Laboratory, Conference Room, Library, Reception & Building Front View.'],
                        ['title' => 'Staff & Governing Body Documents', 'text' => 'Self-attested qualification, Aadhaar photo copy and 3 passport size photos of all teaching, non-teaching staff and all governing body members.'],
                    ],
                ]],
                'cta' => ['type' => 'single', 'label' => 'Call to action — heading and text', 'defaults' => [
                    'title' => 'Promote Allied Healthcare Education. Train Skilled Paramedical Professionals. Grow With the Council.',
                    'body' => 'The affiliated institution/college will follow the rules of the Council and work for the promotion, development, teaching and training of Globe Allied / paramedical.',
                ]],
                'contact' => ['type' => 'items', 'label' => 'Contact cards (title + text)', 'fields' => ['title', 'text'], 'defaults' => [
                    'items' => [
                        ['title' => 'Address', 'text' => ('' . org_contact('address', ('' . org_contact('address', 'Ground Floor, Right Side Block, 4 No. Debinibas Road, Motijheel, Telipukur, Dumdum') . ', Kolkata – 700074, West Bengal, India')))],
                        ['title' => 'Phone', 'text' => org_contact('phone', '+91 94327 19713')],
                        ['title' => 'Email', 'text' => org_contact('email', 'globechealth@gmail.com')],
                        ['title' => 'Website', 'text' => 'globechealth.ac.in'],
                    ],
                ]],
            ],
        ];

        return $pages;
    }

    /**
     * Seeded starting content for the navbar Institute Zone pages, written as
     * plain semantic HTML (Quill-safe: h2/h3/p/ul/ol/a/strong only) so the
     * pages render with real content until the admin saves their own version.
     */
    private static function defaultInstituteZoneDescriptions(): array
    {
        return [
            'accreditations-recognitions' => org_text(<<<'HTML'
<h2>Accreditations &amp; Recognitions</h2>
<p>Globe Allied Healthcare Skill Council is recognised and approved by leading authorities, and our programmes meet applicable industry and regulatory standards.</p>
<ul>
<li>Government and regulatory recognitions</li>
<li>Affiliations with healthcare councils and training networks</li>
<li>International recognitions and quality standards</li>
<li>Industry tie-ups with leading healthcare brands</li>
</ul>
HTML),
            'affiliation-process' => org_text(<<<'HTML'
<h2>Affiliation Process</h2>
<p>Institutes can partner with Globe Allied Healthcare Skill Council through a simple, transparent affiliation process.</p>
<ol>
<li>Submit the online affiliation enquiry with your institute details.</li>
<li>Our team reviews the application and verifies the documents.</li>
<li>Complete the agreement and pay the applicable affiliation fee.</li>
<li>Receive your affiliation certificate and centre code.</li>
<li>Begin enrolling and training students under GAHSC programmes.</li>
</ol>
<p>For assistance at any step, contact the affiliation team.</p>
HTML),
            'campus-facilities' => <<<'HTML'
<h2>Campus &amp; Facilities</h2>
<p>Our campuses offer modern classrooms, well-equipped laboratories, libraries, digital learning resources and a safe, supportive learning environment.</p>
<ul>
<li>Smart classrooms and seminar halls</li>
<li>Medical and diagnostic training laboratories</li>
<li>Library and e-learning resources</li>
<li>Hostel, cafeteria and campus-wide connectivity</li>
</ul>
HTML,
            'research-development' => <<<'HTML'
<h2>Research &amp; Development</h2>
<p>We encourage research, innovation and continuous improvement across healthcare education and skill development.</p>
<ul>
<li>Faculty and student research projects</li>
<li>Collaborations with hospitals and industry partners</li>
<li>Publication of research papers and reports</li>
<li>Adoption of emerging medical technologies</li>
</ul>
HTML,
            'governance-policies' => org_text(<<<'HTML'
<h2>Governance &amp; Policies</h2>
<p>Globe Allied Healthcare Skill Council is governed by established policies that ensure quality, transparency and accountability.</p>
<ul>
<li>Academic and examination policies</li>
<li>Code of conduct and anti-ragging policy</li>
<li>Quality assurance and compliance framework</li>
<li>Grievance redressal mechanism</li>
</ul>
HTML),
            'industry-collaborations' => <<<'HTML'
<h2>Industry Collaborations</h2>
<p>We partner with hospitals, healthcare institutions and industry leaders to keep our training current and our students job-ready.</p>
<ul>
<li>Clinical and practical training partnerships</li>
<li>Internships and placement tie-ups</li>
<li>Joint workshops, seminars and certification programmes</li>
<li>Curriculum development with industry experts</li>
</ul>
HTML,
            'innovation-incubation-center' => <<<'HTML'
<h2>Innovation &amp; Incubation Center</h2>
<p>Our Innovation &amp; Incubation Center supports students and faculty in developing healthcare ideas into practical, real-world solutions.</p>
<ul>
<li>Mentorship for healthcare start-ups and projects</li>
<li>Access to laboratories, tools and resources</li>
<li>Industry and investor networking</li>
<li>Support for prototypes and pilot programmes</li>
</ul>
HTML,
            'events-conferences' => <<<'HTML'
<h2>Events &amp; Conferences</h2>
<p>We regularly host conferences, seminars, workshops and webinars that bring together healthcare professionals, faculty and students.</p>
<p>Upcoming events and registration details are published here.</p>
HTML,
        ];
    }

    /**
     * Seeded starting content for the navbar Media pages, written as plain
     * semantic HTML (Quill-safe: h2/h3/p/ul/ol/a/strong only) so the pages
     * render with real content until the admin saves their own version.
     */
    private static function defaultMediaDescriptions(): array
    {
        return [
            'latest-news-announcements' => org_text(<<<'HTML'
<h2>Latest News &amp; Announcements</h2>
<p>Stay up to date with the latest news, notices and announcements from Globe Allied Healthcare Skill Council.</p>
<p>Admissions, examination schedules, results, events and important circulars are published here as they are released.</p>
HTML),
            'video-gallery' => org_text(<<<'HTML'
<h2>Video Gallery</h2>
<p>Explore our video gallery for campus tours, classroom sessions, laboratory demonstrations, student testimonials and event highlights.</p>
<p>Each video gives you an inside look at life and learning at GAHSC.</p>
HTML),
            'photo-gallery' => <<<'HTML'
<h2>Photo Gallery</h2>
<p>A visual glimpse of our campus, classrooms, laboratories, workshops, convocations and student activities.</p>
HTML,
            'press-media-coverage' => org_text(<<<'HTML'
<h2>Press &amp; Media Coverage</h2>
<p>Read the latest coverage of Globe Allied Healthcare Skill Council in newspapers, magazines and online media.</p>
HTML),
            'live-events-webinars' => <<<'HTML'
<h2>Live Events &amp; Webinars</h2>
<p>Join our live webinars, guest lectures and online events featuring healthcare experts, faculty and industry leaders.</p>
<p>Upcoming event links and schedules are posted here.</p>
HTML,
            'public-notices-circulars' => org_text(<<<'HTML'
<h2>Public Notices &amp; Circulars</h2>
<p>Official notices and circulars issued by Globe Allied Healthcare Skill Council are published here for students, institutes and the public.</p>
HTML),
            'publications-research-papers' => <<<'HTML'
<h2>Publications &amp; Research Papers</h2>
<p>Browse research papers, articles and publications contributed by our faculty, students and collaborators.</p>
HTML,
            'social-media-highlights' => <<<'HTML'
<h2>Social Media Highlights</h2>
<p>Follow us on social media for the latest updates, achievements and campus moments.</p>
HTML,
            'infographics-reports' => <<<'HTML'
<h2>Infographics &amp; Reports</h2>
<p>Explore infographics and annual reports that present our programmes, outcomes and impact at a glance.</p>
HTML,
            'student-alumni-spotlight' => <<<'HTML'
<h2>Student &amp; Alumni Spotlight</h2>
<p>Celebrating the achievements of our students and alumni who are making a difference in the healthcare sector.</p>
HTML,
        ];
    }

    /**
     * Student's Welfare's original page content (20 support services, the
     * grievance steps and the contact block) converted to plain semantic HTML
     * as the starting Description. Only the presentation changed — the old
     * bespoke hero/masonry/stepper layout was retired in favour of the shared
     * fixed shell; every sentence and list item is preserved.
     */
    private static function defaultStudentsWelfareDescription(): string
    {
        return org_text(<<<'HTML'
<h2>About Student Welfare at GAHSC</h2>
<p>At Globe Allied Healthcare Skill Council (GAHSC), we believe that student development goes beyond classroom education. A successful healthcare professional needs not only academic knowledge and technical skills but also proper guidance, practical exposure, career support, a safe learning environment, emotional well-being, and opportunities for personal and professional growth.</p>
<p>Our Student Welfare Programme is designed to support learners throughout their academic journey and help them become confident, skilled, responsible, and employable healthcare professionals.</p>
<p>We are committed to creating a supportive and inclusive academic environment where every student can learn, develop, participate, raise concerns, and prepare for a successful career in the healthcare sector.</p>

<h2>1. Academic Guidance &amp; Support</h2>
<ul>
<li>Course and programme orientation</li>
<li>Academic counselling</li>
<li>Subject-related guidance</li>
<li>Examination guidance</li>
<li>Practical learning support</li>
<li>Attendance and academic progress guidance</li>
<li>Study planning</li>
<li>Learning resources and digital resources</li>
<li>Guidance regarding assignments and academic activities</li>
<li>Support for academic-related queries</li>
</ul>
<p><strong>Students are encouraged to approach the concerned academic team or authorised study centre whenever they require academic assistance.</strong></p>

<h2>2. Career Guidance &amp; Counselling</h2>
<ul>
<li>Career opportunities in allied healthcare</li>
<li>Different healthcare job roles</li>
<li>Employment sectors</li>
<li>Skill requirements for specific positions</li>
<li>Internship opportunities</li>
<li>Professional development pathways</li>
<li>Higher education opportunities</li>
<li>Interview preparation</li>
<li>Resume/CV preparation</li>
<li>Workplace communication and professional behaviour</li>
</ul>
<p><strong>Students are encouraged to understand their interests, skills and career objectives before choosing their professional pathway.</strong></p>

<h2>3. Internship &amp; Practical Training Support</h2>
<p>Healthcare education requires practical exposure along with theoretical knowledge.</p>
<p>Where applicable and subject to programme requirements and institutional arrangements, students may receive guidance regarding:</p>
<ul>
<li>Clinical/practical training</li>
<li>Hospital exposure</li>
<li>Laboratory exposure</li>
<li>Healthcare facility-based learning</li>
<li>Internship opportunities</li>
<li>Practical skill development</li>
<li>Workplace discipline</li>
<li>Professional ethics</li>
<li>Patient-care related professional conduct</li>
</ul>
<p><strong>The availability, duration and eligibility for internship or practical training may vary according to the programme, applicable academic requirements and institutional arrangements.</strong></p>

<h2>4. Placement &amp; Employment Support</h2>
<ul>
<li>Job opportunity updates</li>
<li>Career counselling</li>
<li>Resume/CV guidance</li>
<li>Interview preparation</li>
<li>Employer interaction</li>
<li>Recruitment drives</li>
<li>Industry interaction</li>
<li>Job-related information</li>
<li>Guidance on professional communication</li>
<li>Employment-oriented skill development</li>
</ul>
<p><strong>Placement assistance does not mean a guaranteed job. Selection and employment depend on the eligibility, skills, performance and recruitment requirements of the respective employer.</strong></p>
<p><em>Our website currently highlights placement support and maintains training/placement partner relationships as part of its student-focused ecosystem.</em></p>

<h2>5. Earn While You Learn</h2>
<p>Students may be guided towards suitable opportunities that can help them gain practical exposure while continuing their education.</p>
<p>The initiative may include:</p>
<ul>
<li>Skill-based opportunities</li>
<li>Internship opportunities</li>
<li>Part-time learning-related opportunities</li>
<li>Practical exposure</li>
<li>Industry interaction</li>
<li>Career-oriented projects</li>
<li>Professional skill development</li>
</ul>
<p><strong>Any such opportunity will be subject to eligibility, availability, institutional arrangements and applicable terms and conditions.</strong></p>

<h2>6. Scholarships &amp; Financial Assistance</h2>
<p>We understand that financial circumstances may sometimes create challenges for students pursuing education.</p>
<p>Where applicable, students may receive information and guidance regarding:</p>
<ul>
<li>Available scholarship opportunities</li>
<li>Merit-based assistance</li>
<li>Need-based assistance</li>
<li>Government scholarship schemes</li>
<li>Educational support schemes</li>
<li>Fee-related guidance</li>
<li>Financial assistance opportunities available through relevant authorities or institutions</li>
</ul>
<p><strong>Scholarship or financial assistance is subject to the eligibility criteria, documentation requirements and approval of the concerned authority/institution.</strong></p>

<h2>7. Student Health &amp; Well-being</h2>
<p>The health and well-being of our students are important aspects of a healthy learning environment.</p>
<p>Students are encouraged to maintain:</p>
<ul>
<li>Physical health</li>
<li>Mental and emotional well-being</li>
<li>Healthy study habits</li>
<li>Proper work-life balance</li>
<li>Safe and responsible behaviour</li>
<li>Healthy communication</li>
<li>Professional conduct</li>
</ul>
<p><strong>Where appropriate, students may be guided towards relevant health and wellness resources or professional support services.</strong></p>
<p><em>Emergency medical situations should always be addressed by contacting appropriate emergency medical services or the nearest healthcare facility.</em></p>

<h2>8. Anti-Ragging &amp; Safe Learning Environment</h2>
<p>Globe Allied Healthcare Skill Council is committed to maintaining a safe, respectful and dignified learning environment.</p>
<p>Ragging, bullying, harassment, intimidation, threats, discrimination or any form of inappropriate behaviour is not acceptable within the academic environment.</p>
<p>Students are encouraged to immediately report any such incident through the appropriate grievance/reporting mechanism.</p>
<p>Complaints will be handled according to applicable institutional policies and procedures.</p>

<h2>9. Student Grievance Redressal</h2>
<p>Every student has the right to raise a genuine academic, administrative or student-related concern.</p>
<p>Students may submit grievances relating to matters such as:</p>
<ul>
<li>Academic issues</li>
<li>Examination-related matters</li>
<li>Certification-related concerns</li>
<li>Admission-related issues</li>
<li>Study centre-related concerns</li>
<li>Internship/practical training concerns</li>
<li>Fee-related issues</li>
<li>Behavioural concerns</li>
<li>Harassment or discrimination</li>
<li>Student services</li>
<li>Administrative difficulties</li>
<li>Other legitimate student concerns</li>
</ul>

<h2>10. Student Portal &amp; Digital Services</h2>
<p>Students can use the available digital facilities to access relevant academic and student services.</p>
<p>Depending on programme and system availability, digital services may include:</p>
<ul>
<li>Student login</li>
<li>Academic information</li>
<li>Examination-related information</li>
<li>Notices and announcements</li>
<li>Certification/enrollment verification</li>
<li>Digital learning resources</li>
<li>Online academic support</li>
<li>Important student updates</li>
</ul>
<p><strong>The website currently provides a dedicated Student Login/Student Portal within its student-support structure.</strong></p>

<h2>11. Enrollment &amp; Certification Verification</h2>
<p>Students, institutions and other authorised stakeholders may verify relevant enrollment or certification information through the applicable verification facility.</p>
<p>Students are advised to ensure that:</p>
<ul>
<li>Their personal details are correct.</li>
<li>Their enrollment information is accurate.</li>
<li>Name, date of birth and other academic records are properly maintained.</li>
<li>Any discrepancy is reported promptly.</li>
</ul>
<p><strong>For verification-related assistance, students should use the prescribed verification/support channel.</strong></p>

<h2>12. Examination Support</h2>
<p>Students may receive guidance regarding examination-related academic processes, including:</p>
<ul>
<li>Examination notifications</li>
<li>Examination schedules</li>
<li>Examination forms</li>
<li>Eligibility requirements</li>
<li>Practical examinations</li>
<li>Internal/academic requirements</li>
<li>Examination preparation</li>
<li>Result-related information</li>
<li>Examination-related queries</li>
</ul>
<p><strong>Students should regularly check official notifications and remain in contact with their concerned academic/study centre for important examination updates.</strong></p>

<h2>13. Digital Library &amp; Learning Resources</h2>
<p>Access to appropriate learning resources is an important part of academic development.</p>
<p>Students may be encouraged to use:</p>
<ul>
<li>Digital learning materials</li>
<li>Academic reference resources</li>
<li>E-books</li>
<li>Journals and publications</li>
<li>Educational videos</li>
<li>Online learning resources</li>
<li>Subject-related reference materials</li>
</ul>
<p><strong>The GAHSC website also provides a Digital Library link as part of its student resources.</strong></p>

<h2>14. Student Counselling &amp; Personal Guidance</h2>
<p>Students may sometimes require guidance beyond academics.</p>
<p>Our student-support approach encourages students to seek appropriate guidance regarding:</p>
<ul>
<li>Academic difficulties</li>
<li>Career decisions</li>
<li>Course progression</li>
<li>Professional development</li>
<li>Internship concerns</li>
<li>Workplace preparation</li>
<li>Communication skills</li>
<li>Personal challenges affecting academic progress</li>
</ul>
<p><strong>Students are encouraged to communicate their concerns at an early stage rather than allowing difficulties to affect their academic journey.</strong></p>

<h2>15. Equal Opportunity &amp; Inclusive Education</h2>
<p>We believe that every learner should have a fair opportunity to pursue education and develop professional skills.</p>
<p>We promote an environment based on:</p>
<ul>
<li>Respect</li>
<li>Equality</li>
<li>Dignity</li>
<li>Inclusion</li>
<li>Non-discrimination</li>
<li>Professional behaviour</li>
<li>Academic integrity</li>
</ul>
<p><strong>Students are expected to respect the rights, dignity and diversity of fellow students, faculty members, staff and healthcare professionals.</strong></p>

<h2>16. Student Safety &amp; Professional Ethics</h2>
<p>Healthcare professionals work in environments where responsibility, confidentiality, discipline and ethical conduct are extremely important.</p>
<p>Students are therefore encouraged to develop:</p>
<ul>
<li>Professional discipline</li>
<li>Punctuality</li>
<li>Appropriate communication</li>
<li>Respectful behaviour</li>
<li>Patient dignity</li>
<li>Confidentiality awareness</li>
<li>Workplace safety awareness</li>
<li>Teamwork</li>
<li>Responsibility</li>
<li>Ethical professional conduct</li>
</ul>
<p><strong>These qualities are important for building a successful career in the healthcare sector.</strong></p>

<h2>17. Student Feedback</h2>
<p>Student feedback helps us understand the learning experience and identify areas requiring improvement.</p>
<p>Students may provide feedback regarding:</p>
<ul>
<li>Teaching and academic support</li>
<li>Practical training</li>
<li>Study centre facilities</li>
<li>Student services</li>
<li>Digital services</li>
<li>Examination support</li>
<li>Internship experience</li>
<li>Placement support</li>
<li>Administrative services</li>
</ul>
<p><strong>Students are encouraged to provide constructive and factual feedback so that appropriate improvements can be considered.</strong></p>

<h2>18. Student Responsibilities</h2>
<p>Student welfare is a shared responsibility.</p>
<p>Every student is expected to:</p>
<ul>
<li>Attend classes and practical sessions regularly.</li>
<li>Maintain required attendance.</li>
<li>Follow academic instructions.</li>
<li>Complete assignments and academic activities on time.</li>
<li>Follow examination rules.</li>
<li>Maintain discipline.</li>
<li>Respect faculty, staff and fellow students.</li>
<li>Follow safety guidelines.</li>
<li>Protect institutional property.</li>
<li>Maintain professional behaviour.</li>
<li>Provide accurate information and documents.</li>
<li>Keep their contact information updated.</li>
<li>Regularly check official notices and communications.</li>
<li>Report genuine concerns through the appropriate channels.</li>
</ul>

<h2>19. Important Student Communication</h2>
<p>Students should regularly check the official communication channels of Globe Allied Healthcare Skill Council for:</p>
<ul>
<li>Admission updates</li>
<li>Academic notices</li>
<li>Class schedules</li>
<li>Examination notifications</li>
<li>Fee-related notices</li>
<li>Internship information</li>
<li>Placement opportunities</li>
<li>Important announcements</li>
<li>Student welfare updates</li>
<li>Policy updates</li>
</ul>
<p><strong>Students should not rely solely on unofficial social media messages or information circulated by third parties.</strong></p>

<h2>20. Student Support: Our Commitment</h2>
<p>At Globe Allied Healthcare Skill Council, student welfare is an integral part of our educational approach.</p>
<ul>
<li>Learn → Practise → Develop Skills → Receive Guidance → Build Confidence → Prepare for Careers</li>
</ul>
<p><strong>We remain committed to supporting our students throughout their educational journey through academic guidance, career support, practical exposure, student services and a safe and respectful learning environment.</strong></p>

<h2>How to Raise a Grievance</h2>
<ol>
<li>Clearly describe the issue.</li>
<li>Provide relevant details such as student/enrollment number, programme, study centre and supporting documents, where applicable.</li>
<li>Submit the grievance through the prescribed grievance mechanism.</li>
<li>Keep the acknowledgement/reference number for future communication.</li>
<li>Allow reasonable time for review and response.</li>
</ol>
<p><strong>Students are encouraged to provide accurate information and supporting evidence while submitting a grievance.</strong></p>

<h2>Need Help? Contact Student Support</h2>
<p>If you are a student and need assistance regarding your academic programme, examination, internship, placement, certification, student portal, grievance or any other student-related matter, please contact the appropriate department or authorised study centre.</p>
<p><strong>Student Support</strong><br>Globe Allied Healthcare Skill Council<br>Ground Floor, Right Side Block, 4 No. Debinibas Road, Motijheel, Telipukur, Dumdum, Kolkata – 700074, West Bengal, India</p>
<p>Phone: <a href="tel:+919432719713">+91 9432 719 713</a><br>Email: <a href="mailto:globechealth@gmail.com">globechealth@gmail.com</a><br>Student Portal: Available through the official website.</p>
HTML);
    }

    /**
     * Digital Library's starting Description. The footer link used to point
     * straight at the external NDL site; now it opens this internal page,
     * which preserves that external resource as a link inside the body.
     */
    private static function defaultDigitalLibraryDescription(): string
    {
        return org_text(<<<'HTML'
<h2>About the Digital Library</h2>
<p>Access to appropriate learning resources is an important part of academic development at Globe Allied Healthcare Skill Council (GAHSC). The Digital Library brings together digital learning materials and online references that students can use alongside their academic programme.</p>

<h2>What You Will Find</h2>
<ul>
<li>Digital learning materials</li>
<li>Academic reference resources</li>
<li>E-books</li>
<li>Journals and publications</li>
<li>Educational videos</li>
<li>Online learning resources</li>
<li>Subject-related reference materials</li>
</ul>

<h2>National Digital Library of India (NDL)</h2>
<p>GAHSC also directs students to the National Digital Library of India — a national repository of learning resources covering a wide range of disciplines and education levels.</p>
<p>Visit the NDL at <a href="https://ndl.iitkgp.ac.in/" target="_blank" rel="noopener">https://ndl.iitkgp.ac.in/</a>.</p>
HTML);
    }

    /**
     * The original Privacy Policy text, converted to HTML once as the
     * starting value for the admin's "Description" box (and the fallback
     * if that box is ever cleared). See app/Support/PolicyTextFormatter.
     */
    private static function defaultPrivacyPolicyText(): string
    {
        return org_text(<<<'TEXT'
Effective Date: 30 September 2026
At Globe Allied Healthcare Skill Council (GAHSC), we respect the privacy of our students, applicants, learners, parents/guardians, visitors, employees, partners and other users of our website.
This Privacy Policy explains how we collect, use, store, protect and handle information when you visit or use our website:
https://globechealth.ac.in/
By accessing or using our website and voluntarily submitting your information through our forms, applications, enquiry channels or other services, you acknowledge that you have read and understood this Privacy Policy.

1. About Globe Allied Healthcare Skill Council
Globe Allied Healthcare Skill Council (GAHSC) provides educational, training, skill-development, academic-support and related services in the allied healthcare and vocational education sector.
For the purpose of this Privacy Policy, references to:

* "GAHSC"
* "we"
* "us"
* "our"

mean Globe Allied Healthcare Skill Council.
References to:

* "you"
* "user"
* "student"
* "learner"

mean any person accessing or using our website or voluntarily providing information to us.

2. Information We May Collect
Depending on the services or features you use, we may collect information such as:
A. Personal Information

* Full name
* Date of birth
* Gender, where required
* Father's/Mother's/Guardian's name
* Residential address
* Email address
* Mobile/telephone number
* Photograph
* Identification/document details where required
* Educational qualifications
* Academic records
* Enrollment/application information

B. Student & Academic Information
For students and learners, we may collect:

* Enrollment/application number
* Course/programme details
* Admission information
* Study centre information
* Attendance information
* Examination-related information
* Academic records
* Internship/practical training information
* Certification-related information
* Student communication records

C. Documents
Where required for admission, verification, examination, certification or other legitimate academic purposes, we may receive copies of documents such as:

* Educational certificates
* Mark sheets
* Identity documents
* Photographs
* Address proof
* Application forms
* Other supporting documents

Users should provide only the documents and information that are required for the relevant purpose.

3. Information Collected Through Website Forms
When you submit information through our website, including:

* Admission enquiry forms
* Contact forms
* Course enquiry forms
* Student support forms
* Grievance forms
* Application forms
* Other online forms

we may collect the information you voluntarily provide.
This information may include your name, mobile number, email address, course of interest, message and other details necessary to respond to your request.

4. Information Automatically Collected
When you visit our website, certain technical information may be automatically collected through standard web technologies.
This may include:

* IP address
* Browser type
* Device type
* Operating system
* Website pages visited
* Date and time of access
* Referring website
* Approximate usage information
* Technical/log information

Such information may be used for website operation, security, troubleshooting, analytics and improvement of our services.

5. How We Use Your Information
We may use collected information for legitimate educational, administrative, operational and service-related purposes, including:
Admission & Enquiry

* Processing admission enquiries
* Responding to course enquiries
* Contacting applicants
* Providing course information
* Processing applications

Academic Administration

* Student enrollment
* Maintaining academic records
* Providing student services
* Examination-related activities
* Certification-related activities
* Internship/practical training coordination
* Student verification

Communication
We may use your contact details to communicate with you regarding:

* Admission
* Classes
* Examinations
* Fees
* Academic activities
* Important notices
* Student services
* Certificates
* Internship opportunities
* Placement-related information
* Other services you have requested

Website & Security
Information may also be used to:

* Maintain website functionality
* Detect technical problems
* Prevent misuse
* Protect website security
* Investigate suspicious activity
* Improve website performance
* Understand website usage

6. Legal Basis / Consent
Where consent is required, we will seek consent in an appropriate manner before processing personal information for the relevant purpose.
Where permitted by applicable law, information may also be processed for legitimate purposes connected with services requested by the individual, contractual or administrative requirements, legal obligations, security, fraud prevention or other lawful purposes.
The Digital Personal Data Protection Act, 2023 provides for processing personal data for lawful purposes based on consent or certain legitimate uses.

7. Use of Information for Communication
If you submit an enquiry or request information about a course or service, our authorised representatives may contact you using the contact details provided by you.
Communication may take place through:

* Telephone
* SMS
* Email
* WhatsApp
* Other communication channels provided by you

Such communication may relate to your enquiry, admission, academic services or other information requested by you.

8. Cookies
Our website may use cookies and similar technologies to improve website functionality and user experience.
Cookies may be used for:

* Essential website functionality
* Security
* User preferences
* Website analytics
* Performance monitoring
* Improving website experience

You may configure your browser to block or delete cookies. However, disabling certain cookies may affect the functionality of some website features.

9. Third-Party Services
Our website may use third-party services or technologies for purposes such as:

* Website hosting
* Website analytics
* Security
* Communication
* Payment processing, where applicable
* Maps
* Embedded content
* Social media
* Technical support

Such third-party services may process information in accordance with their respective privacy policies and terms.
We recommend that users review the privacy policies of third-party services before providing information through such services.

10. Data Sharing
We do not intend to sell or commercially trade personal information submitted through our website.
Information may, however, be shared with authorised persons, service providers, institutions, authorities or other parties where reasonably necessary for:

* Admission processing
* Academic administration
* Examination
* Certification
* Student verification
* Internship/practical training
* Placement-related services
* Website/IT services
* Legal compliance
* Government or regulatory requirements
* Fraud prevention and security
* Services specifically requested by the user

Information will be shared only to the extent reasonably necessary for the relevant purpose or as permitted/required by applicable law.

11. Student and Academic Records
Student and academic information may need to be retained for legitimate academic, administrative, verification, certification, regulatory or record-keeping purposes.
Such records may include:

* Admission records
* Enrollment information
* Academic records
* Examination records
* Certification records
* Internship records
* Communication records
* Supporting documents

Retention periods may vary depending on the nature of the record and applicable requirements.

12. Data Security
We take reasonable measures to protect personal information against:

* Unauthorised access
* Unauthorised disclosure
* Accidental loss
* Misuse
* Alteration
* Destruction

Security measures may include appropriate administrative, technical and organisational safeguards.
However, no internet transmission or electronic storage system can be guaranteed to be completely secure.
Therefore, users should avoid sending unnecessary sensitive information through unsecured communication channels.

13. Data Retention
We retain information only for as long as reasonably necessary for the purpose for which it was collected, or for legitimate academic, administrative, legal, regulatory, security or record-keeping requirements.
When information is no longer reasonably required, it may be deleted, anonymised or otherwise handled in accordance with applicable requirements.

14. Accuracy of Information
Users are responsible for providing accurate and complete information.
Students and applicants should promptly inform us if there is any change or error in their:

* Name
* Date of birth
* Address
* Mobile number
* Email address
* Educational information
* Other relevant records

We may request supporting documents where necessary to verify or correct information.

15. Children's / Minor's Information
Our services may involve students who are minors or otherwise require parental/guardian involvement.
Where applicable, personal information relating to a child will be handled in accordance with applicable law and appropriate consent or authorisation requirements.
Parents or lawful guardians may contact us regarding information relating to a minor where they are legally entitled to do so.

16. Your Rights
Subject to applicable law and the applicable implementation of the relevant data-protection framework, individuals may have rights relating to their personal data, including rights concerning:

* Access to information
* Correction/update of information
* Withdrawal of consent where consent is the basis for processing
* Grievance redressal
* Deletion/erasure where applicable
* Other rights provided under applicable law

The DPDP framework specifically provides mechanisms relating to consent, withdrawal of consent and data-principal rights.
Requests may be submitted using the contact details provided below.

17. Withdrawal of Consent
Where processing is based on consent, you may request withdrawal of your consent, subject to applicable law and legitimate requirements for which processing may continue.
Withdrawal of consent will not necessarily affect processing that was lawfully carried out before the withdrawal.
Requests may be made through our official contact channels.

18. Grievance / Privacy Complaint
If you have any concern regarding the collection or use of your personal information, you may contact us.
Please include:

* Your full name
* Contact details
* Nature of the concern
* Relevant student/application/enrollment number, where applicable
* Supporting documents, if necessary

We will review the grievance and take appropriate action in accordance with applicable policies and law.

19. External Links
Our website may contain links to external websites, portals, institutions, organisations or third-party services.
We are not responsible for the privacy practices, content, security or policies of external websites.
Users should review the privacy policy of any external website before submitting personal information.

20. Social Media
We may maintain official social media pages or provide links to social media platforms.
Information shared publicly on social media platforms may be visible to others and may be governed by the privacy policies of those platforms.
Users should exercise appropriate caution before publicly sharing personal information.

21. Email & Electronic Communication
When you communicate with us through email or other electronic channels, we may retain the communication and related information for:

* Responding to your enquiry
* Providing requested services
* Maintaining records
* Resolving complaints
* Administrative purposes
* Legal or regulatory requirements

22. Changes to This Privacy Policy
We may update this Privacy Policy from time to time to reflect:

* Changes in our services
* Changes in website functionality
* Changes in technology
* Changes in applicable laws or regulations
* Changes in our data-processing practices

The updated version will be published on this page with the revised Effective Date.
Users are encouraged to periodically review this Privacy Policy.

23. No Guarantee of Absolute Security
Although we take reasonable security measures, no website, server, electronic communication or data transmission over the internet can be guaranteed to be completely secure.
Accordingly, users should exercise reasonable caution when sharing information online.

24. Contact Us
For questions, requests, corrections or privacy-related concerns, please contact:
Globe Allied Healthcare Skill Council
Address:
Ground Floor, Right Side Block,
[4 No. Debinibas Road](https://www.google.com/maps/search/4+No.+Debinibas+Road?entry=gmail&source=g), Motijheel,
Telipukur, Dumdum, Kolkata – 700074,
West Bengal, India
Email: [globechealth@gmail.com](mailto:globechealth@gmail.com)
Phone: [+91 94327 19713](tel:+91%2094327%2019713)
Website:
[globechealth.ac.in](https://globechealth.ac.in/?utm_source=chatgpt.com)

25. Acceptance of This Privacy Policy
By accessing and using our website, submitting an enquiry, registering for a programme or voluntarily providing information to us, you acknowledge that you have read and understood this Privacy Policy.
Where applicable, specific consent or additional notices may be provided at the point of data collection.
TEXT);
    }

    /**
     * Every editable page config: About Us pages plus the footer Quick
     * Links, footer Activities and navbar Academics (parallel groups, see
     * footerPages()/activityPages()/navbarPages()).
     */
    public static function allPages(): array
    {
        return self::pages() + self::footerPages() + self::activityPages() + self::navbarPages() + self::supportPages() + self::mediaPages() + self::placementPages() + self::instituteZonePages() + self::employerRegistrationPages() + self::membershipPages() + self::examFormPages();
    }

    /**
     * Online examination form page (Student Support → online exam form
     * fill up). Its sections live in ExamFormContent so that page's copy
     * and defaults stay in one place; storage/merge behaviour is this
     * table's, so the admin edits it like any other content page.
     */
    public static function examFormPages(): array
    {
        return [
            \App\Models\ExamFormContent::PAGE => \App\Models\ExamFormContent::pageConfig(),
        ];
    }

    /**
     * Membership pages (landing, application, benefits, engagement). Their
     * section defaults live in MembershipContent; storage and merge behaviour
     * are this table's, so the admin edits them with the same form and reset
     * flow as every other content page.
     */
    public static function membershipPages(): array
    {
        return \App\Models\MembershipContent::pageConfigs();
    }

    /**
     * Placement → Employer Registration page. Its sections live in
     * EmployerRegistrationContent so that page's copy and defaults stay in
     * one place; the storage/merge behaviour is this table's, so the admin
     * panel edits it like any other content page.
     */
    public static function employerRegistrationPages(): array
    {
        return [
            \App\Models\EmployerRegistrationContent::PAGE => \App\Models\EmployerRegistrationContent::pageConfig(),
        ];
    }

    /**
     * Saved-or-defaults view of a page, keyed by section. This is what the
     * website pages render: a saved section's fields override the defaults
     * one-for-one, and item lists are merged by position so the design's
     * fixed number of cards/tiles/paragraphs never collapses. Sections that
     * were never saved (or were reset) return exactly the hardcoded defaults.
     */
    /**
     * Content for an information page shown to visitors. Another institute's page
     * that its admin has not saved yet is not filled with GAHSC's text (which carries
     * GAHSC's own accreditations and claims): ContentNotReady shows "being prepared".
     */
    /** All saved rows, read once per request (header, footer and page share them). */
    private static array $rowsMemo = [];

    public static function rowsFor(string $page): \Illuminate\Support\Collection
    {
        $key = (string) \Illuminate\Support\Facades\DB::connection()->getDatabaseName();
        if (!isset(self::$rowsMemo[$key])) {
            self::$rowsMemo = [$key => self::query()->orderBy('id')->get()->groupBy('page')];
        }

        return self::$rowsMemo[$key][$page] ?? new \Illuminate\Database\Eloquent\Collection();
    }

    public static function forgetRows(): void
    {
        self::$rowsMemo = [];
    }

    protected static function booted(): void
    {
        static::saved(fn () => self::forgetRows());
        static::deleted(fn () => self::forgetRows());
    }

    public static function page(string $page): array
    {
        if (function_exists('brand_tenant') && brand_tenant() && self::rowsFor($page)->isEmpty()) {
            $cfg = self::allPages()[$page] ?? [];
            throw new \App\Exceptions\ContentNotReady((string) ($cfg['nav'] ?? $cfg['label'] ?? ucwords(str_replace('-', ' ', $page))));
        }

        // Other institutes: only what their admin saved, never GAHSC's default text.
        return self::map($page, !(function_exists('brand_tenant') && brand_tenant()));
    }

    public static function map(string $page, bool $withDefaults = true): array
    {
        $sections = self::allPages()[$page]['sections'] ?? [];

        $rows = self::rowsFor($page)->groupBy('section');

        $map = [];
        foreach ($sections as $section => $cfg) {
            $defaults = $withDefaults ? ($cfg['defaults'] ?? []) : [];
            $row = isset($rows[$section]) ? $rows[$section]->sortByDesc('id')->first() : null;

            // Items: saved rows are merged over the default rows by position,
            // so e.g. editing item 2 of 5 keeps the other 4 design slots.
            // Once an admin has added or removed rows (items_exact), the saved
            // list is authoritative — otherwise a removed FAQ would come back.
            $savedItems = $row->items ?? null;
            if (is_array($savedItems)) {
                $savedItems = array_values(array_filter($savedItems, fn ($v) => is_array($v)));
            }
            $defaultItems = $defaults['items'] ?? [];
            $exactItems = $savedItems !== null && (bool) ($row->items_exact ?? false);
            if ($savedItems === null && $defaultItems === []) {
                $items = $withDefaults ? null : [];
            } elseif ($exactItems) {
                $items = [];
                foreach ($savedItems as $i => $item) {
                    $items[] = array_replace($defaultItems[$i] ?? [], $item);
                }
            } else {
                $items = [];
                $count = max(count($savedItems ?? []), count($defaultItems));
                for ($i = 0; $i < $count; $i++) {
                    $items[] = array_replace($defaultItems[$i] ?? [], $savedItems[$i] ?? []);
                }
            }

            $map[$section] = [
                'title' => $row->title ?? ($defaults['title'] ?? null),
                'subtitle' => $row->subtitle ?? ($defaults['subtitle'] ?? null),
                'body' => $row->body ?? ($defaults['body'] ?? null),
                'description' => $row->description ?? ($defaults['description'] ?? null),
                'items' => $items,
                // Image gallery: saved uploads if any, else the design default
                // (empty for sections that have no image slot). Always an array
                // so the frontend can safely @foreach it.
                'images' => $row && is_array($row->images) ? $row->images : ($defaults['images'] ?? []),
            ];
        }

        return $map;
    }

    /**
     * Only the saved rows for a page, keyed by section — used by the admin
     * pane to know which sections are customized and what was actually typed.
     */
    public static function mapRaw(string $page): array
    {
        $rows = self::rowsFor($page)->groupBy('section');

        $map = [];
        foreach ($rows as $section => $group) {
            $row = $group->sortByDesc('id')->first();
            $items = $row->items;
            if (is_array($items)) {
                $items = array_values(array_filter($items, fn ($v) => is_array($v)));
            }
            $map[$section] = [
                'title' => $row->title,
                'subtitle' => $row->subtitle,
                'body' => $row->body,
                'description' => $row->description,
                'items' => $items,
                'images' => is_array($row->images) ? $row->images : [],
            ];
        }

        return $map;
    }
}
