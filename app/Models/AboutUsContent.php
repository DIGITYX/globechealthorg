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
        'items',
        'sort_order',
    ];

    protected $casts = [
        'items' => 'array',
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
                        'title' => 'About Us', 'subtitle' => 'Globe Allied Healthcare Skill Council', 'body' => 'Globe Allied Healthcare Skill Council (GAHSC) is a pioneering organization dedicated to enhancing healthcare skills and vocational training. Our mission is to bridge the gap between industry demand and skilled professionals by offering specialized courses in healthcare, paramedical sciences, and allied medical fields.',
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
                        'title' => 'Globe Allied Healthcare Skill Council', 'body' => 'Globe Allied Healthcare Skill Council (GAHSC) is a pioneering organization dedicated to enhancing healthcare skills and vocational training. Our mission is to bridge the gap between industry demand and skilled professionals by offering specialized courses in healthcare, paramedical sciences, and allied medical fields.',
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
                        'title' => 'Mr. Prasenjit N Sahu', 'subtitle' => 'Director, Globe Allied Healthcare Skill Council',
                    ]],
                    'paras' => ['type' => 'items', 'label' => 'Message Paragraphs (text only) — fixed 5, in order', 'fields' => ['text'], 'defaults' => [
                        'items' => [
                            ['text' => 'Welcome to the Globe Allied Healthcare Skill Council (GAHSC), where we are committed to shaping the future of healthcare by equipping aspiring professionals with industry-relevant skills and knowledge.'],
                            ['text' => 'The healthcare sector is rapidly evolving, demanding skilled individuals who can contribute effectively to patient care and medical advancements. At GAHSC, we bridge the gap between academic learning and practical expertise.'],
                            ['text' => 'At GAHSC, we bridge the gap between academic learning and practical expertise through our high-quality vocational training programs. Our diverse range of courses, from nursing assistance to advanced medical technology, ensures that learners gain the necessary competencies to excel in the healthcare industry.'],
                            ['text' => 'Our mission is to empower students with hands-on training, modern infrastructure, and expert mentorship. With affiliations to top healthcare institutions and real-world exposure through internships and practical training, we prepare candidates to be job-ready from day one.'],
                            ['text' => 'We invite students, healthcare aspirants, and professionals to join us in revolutionizing healthcare education. Together, we can create a skilled workforce dedicated to providing quality medical services to society.'],
                        ],
                    ]],
                    'highlights' => ['type' => 'items', 'label' => 'Highlights (title + text) — fixed 3, left to right', 'fields' => ['title', 'text'], 'defaults' => [
                        'items' => [
                            ['title' => 'Academia Meets Industry', 'text' => 'GAHSC provides vocational training, bridging academia and industry to develop skilled healthcare professionals through our diverse range of courses.'],
                            ['title' => 'Job-Ready Empowerment', 'text' => 'GAHSC empowers students with hands-on training, modern infrastructure, and expert mentorship, ensuring they are job-ready from day one.'],
                            ['title' => 'Healthcare Revolution', 'text' => 'We invite students, healthcare aspirants, and professionals to join us in revolutionizing healthcare education. Together, we can create a skilled workforce dedicated to providing quality medical services to society.'],
                        ],
                    ]],
                ],
            ],
            'why-choose-us' => [
                'nav' => 'Why Choose Us',
                'sections' => [
                    'intro' => ['type' => 'single', 'label' => 'Intro (heading + paragraph)', 'defaults' => [
                        'title' => 'Why Choose Us', 'body' => 'Lorem ipsum dolor sit amet, consectetur adipisicing elit. Aspernatur voluptas totam nesciunt sapiente, doloribus culpa nulla adipisci porro ducimus iure dolorum, perferendis debitis! Tenetur excepturi iste ex quaerat illo fugiat.',
                    ]],
                    'stats' => ['type' => 'items', 'label' => 'Stat Card (value + label) — fixed 1', 'fields' => ['value', 'title'], 'defaults' => [
                        'items' => [
                            ['value' => '+20', 'title' => 'Years of Experience'],
                        ],
                    ]],
                    'features' => ['type' => 'items', 'label' => 'Feature Cards (title + text) — fixed 3, left to right', 'fields' => ['title', 'text'], 'defaults' => [
                        'items' => [
                            ['title' => 'Experience & Expertise', 'text' => "Some quick example text to build on the card title and make up the bulk of the card's content."],
                            ['title' => 'Experience & Expertise', 'text' => "Some quick example text to build on the card title and make up the bulk of the card's content."],
                            ['title' => 'Experience & Expertise', 'text' => "Some quick example text to build on the card title and make up the bulk of the card's content."],
                        ],
                    ]],
                    'product' => ['type' => 'single', 'label' => 'Detail Block (heading + sub + paragraph)', 'defaults' => [
                        'title' => 'Globe Allied Healthcare Skill Council', 'subtitle' => 'Why Choose Us', 'body' => 'Our industry-aligned courses, led by experienced healthcare professionals, combine practical training, career guidance, and affordable education. With hands-on learning, clinical internships, and diverse healthcare programs, we prepare students for successful careers in the medical field.',
                    ]],
                ],
            ],
            'accreditations-affiliations' => [
                'nav' => 'Accreditations & Affiliations',
                'sections' => [
                    'intro' => ['type' => 'single', 'label' => 'Recognitions & Approvals (heading + paragraph)', 'defaults' => [
                        'title' => 'Recognitions & Approvals', 'body' => 'Globe Allied Healthcare Skill Council (GAHSC) is recognized and approved by leading authorities. We are empowering healthcare professionals with authentic and industry-recognized certifications. Our programs meet industry standards and regulatory requirements.',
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
                            ['title' => 'Development & Training Partners', 'text' => 'GAHSC is associated with multiple skill development partners, ensuring the best training resources and methodologies.'],
                        ],
                    ]],
                ],
            ],
            'students-success-story' => [
                'nav' => 'Student Success Stories',
                'sections' => [
                    'banner' => ['type' => 'single', 'label' => 'Banner (heading + 2 paragraphs)', 'defaults' => [
                        'title' => 'GAHSC provides world-class healthcare training with hands-on experience for career success.',
                        'subtitle' => 'Globe Allied Healthcare Skill Council is dedicated to delivering world-class education an hands-on practical training to aspiring healthcare professionals.',
                        'body' => 'We also provide 100% placement support, ensuring our students achieve successful careers. Join us today and become part of our ever-growing family of accomplished alumni!',
                    ]],
                    'story_card' => ['type' => 'single', 'label' => 'Story Card (heading + text)', 'defaults' => [
                        'title' => 'Student Success Story',
                        'body' => 'Globe Allied Healthcare Skill Council offers world-class education, hands-on training, and guaranteed placement support for aspiring healthcare professionals.',
                    ]],
                    'infra' => ['type' => 'single', 'label' => 'Infrastructure (heading + paragraph)', 'defaults' => [
                        'title' => 'State-of-the-Art Infrastructure',
                        'body' => 'Equipped with smart boards, projectors, and ergonomic seating for an enhanced learning experience.Well-equipped labs for medical, diagnostic, and allied healthcare training, including:',
                    ]],
                    'quote' => ['type' => 'single', 'label' => 'Quote (paragraph)', 'defaults' => [
                        'body' => 'At Globe Allied Healthcare Skill Council (GAHSC), we are committed to social responsibility by fostering healthcare education, improving community well-being, and enhancing skill development for a healthier society.',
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
                        'title' => 'Globe Allied Healthcare Skill Council (GAHSC) offers world-class training and skill development in healthcare.', 'subtitle' => 'Globe Allied Healthcare Skill Council (GAHSC) offers world-class training and skill development in healthcare, supportive learning environment for aspiring professionals.',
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
                        'title' => 'Quality Policy of Globe Allied Healthcare Skill Council', 'body' => "At Globe Allied Healthcare Skill Council (GAHSC), we are committed to providing high-quality healthcare skill education that meets national and international standards. Our goal is to equip healthcare professionals with the knowledge, skills, and ethical values needed to excel in their respective fields.\n\nOur quality policy is centered around excellence, continuous improvement, and industry-relevant training to ensure that our students meet the highest standards of healthcare practice.",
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
                        'title' => 'Effective Date: [Insert Date]', 'subtitle' => 'hjjhjjkkklk', 'body' => 'Build a Meaningful Career in Holistic Healthcare & Wellness',
                    ]],
                    'points' => ['type' => 'single_with_items', 'label' => 'Intro Paragraph + Bullet Points — fixed 4 bullets', 'fields' => ['text'], 'defaults' => [
                        'body' => 'Lorem ipsum dolor sit, amet consectetur adipisicing elit. Totam repellat officia cumque voluptas quaerat quisquam accusamus temporibus, fugiat dolor alias!',
                        'items' => [
                            ['text' => 'ipsum dolor sit, amet consectetur'],
                            ['text' => 'ipsum dolor sit, amet consectetur.'],
                            ['text' => 'ipsum dolor sit,'],
                            ['text' => 'ipsum dolor sit,'],
                        ],
                    ]],
                    'mini_cards' => ['type' => 'items', 'label' => 'Mini Cards (stat + label) — fixed 4', 'fields' => ['value', 'title'], 'defaults' => [
                        'items' => [
                            ['value' => 'lorem', 'title' => 'lorem ipsum'],
                            ['value' => 'lorem', 'title' => 'lorem ipsum'],
                            ['value' => 'lorem ipsum', 'title' => 'lorem ipsum'],
                            ['value' => 'lorem', 'title' => 'lorem ipsum'],
                        ],
                    ]],
                    'progress_cards' => ['type' => 'items', 'label' => 'Progress Cards (title + bar width e.g. w-75) — fixed 3', 'fields' => ['title', 'value'], 'defaults' => [
                        'items' => [
                            ['title' => 'Lorem ipsum dolor sit amet.', 'value' => 'w-75'],
                            ['title' => 'Lorem ipsum dolor sit amet.', 'value' => 'w-50'],
                            ['title' => 'Lorem ipsum dolor sit amet.', 'value' => 'w-75'],
                        ],
                    ]],
                    'quotes' => ['type' => 'items', 'label' => 'Quote Cards (text) — fixed 3', 'fields' => ['text'], 'defaults' => [
                        'items' => [
                            ['text' => 'Lorem ipsum dolor sit amet consectetur adipisicing elit. Veniam soluta aut id voluptatum culpa repudiandae nobis totam ipsam. Numquam, nobis! Architecto distinctio fuga ratione at id earum animi numquam eum!'],
                            ['text' => 'Lorem ipsum dolor sit amet consectetur adipisicing elit. Veniam soluta aut id voluptatum culpa repudiandae nobis totam ipsam. Numquam, nobis! Architecto distinctio fuga ratione at id earum animi numquam eum!'],
                            ['text' => 'Lorem ipsum dolor sit amet consectetur adipisicing elit. Veniam soluta aut id voluptatum culpa repudiandae nobis totam ipsam. Numquam, nobis! Architecto distinctio fuga ratione at id earum animi numquam eum!'],
                        ],
                    ]],
                ],
            ],
            'carrier-opportunites' => [
                'nav' => 'Careers & Opportunities',
                'sections' => [
                    'cards' => ['type' => 'items', 'label' => 'Info Cards (stat line + heading + text) — fixed 3', 'fields' => ['value', 'title', 'text'], 'defaults' => [
                        'items' => [
                            ['value' => 'Lorem ipsum', 'title' => 'Lorem ipsum dolor sit amet.', 'text' => 'Lorem ipsum dolor sit amet consectetur adipisicing elit. Amet accusamus, rem eligendi esse nulla animi?'],
                            ['value' => 'Lorem ipsum', 'title' => 'Lorem ipsum dolor sit amet.', 'text' => 'Lorem ipsum dolor sit amet consectetur adipisicing elit. Amet accusamus, rem eligendi esse nulla animi?'],
                            ['value' => 'Lorem ipsum', 'title' => 'Lorem ipsum dolor sit amet.', 'text' => 'Lorem ipsum dolor sit amet consectetur adipisicing elit. Amet accusamus, rem eligendi esse nulla animi?'],
                        ],
                    ]],
                    'cta' => ['type' => 'single', 'label' => 'Bottom CTA (heading + paragraph)', 'defaults' => [
                        'title' => 'Lorem ipsum dolor sit amet consectetur',
                        'body' => 'Lorem ipsum dolor sit amet consectetur, adipisicing elit. Ad quasi neque nostrum necessitatibus veniam quo, nesciunt recusandae dolores iure expedita culpa, vel maxime maiores voluptas minus nulla fugit temporibus nemo!',
                    ]],
                ],
            ],
        ];
    }

    /**
     * Saved-or-defaults view of a page, keyed by section. This is what the
     * website pages render: a saved section's fields override the defaults
     * one-for-one, and item lists are merged by position so the design's
     * fixed number of cards/tiles/paragraphs never collapses. Sections that
     * were never saved (or were reset) return exactly the hardcoded defaults.
     */
    public static function map(string $page): array
    {
        $sections = self::pages()[$page]['sections'] ?? [];

        $rows = self::query()
            ->where('page', $page)
            ->get()
            ->groupBy('section');

        $map = [];
        foreach ($sections as $section => $cfg) {
            $defaults = $cfg['defaults'] ?? [];
            $row = isset($rows[$section]) ? $rows[$section]->sortByDesc('id')->first() : null;

            // Items: saved rows are merged over the default rows by position,
            // so e.g. editing item 2 of 5 keeps the other 4 design slots.
            $savedItems = $row->items ?? null;
            if (is_array($savedItems)) {
                $savedItems = array_filter($savedItems, fn ($v) => is_array($v));
            }
            $defaultItems = $defaults['items'] ?? [];
            if ($savedItems === null && $defaultItems === []) {
                $items = null;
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
                'items' => $items,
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
        $rows = self::query()
            ->where('page', $page)
            ->get()
            ->groupBy('section');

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
                'items' => $items,
            ];
        }

        return $map;
    }
}
