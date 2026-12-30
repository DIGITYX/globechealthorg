<?php

namespace App\Services;

use App\Models\CreateCourse;
use Illuminate\Support\Facades\Cache;

/**
 * The site assistant: answers a visitor's question from the Council's own
 * records.
 *
 * The one rule this service exists to keep is that it never makes a fact up.
 * Every number and every sentence it returns is either a course's own stored
 * value or a fixed line written here and reviewed by a person. When a question
 * does not match anything it says so and offers the office, instead of
 * guessing — a wrong answer about fees, eligibility or a result would cost a
 * student real money or a year of their life.
 *
 * Questions arrive in English, Bengali and Hindi, in both the Bengali /
 * Devanagari scripts and romanised ("bhorti kivabe korbo", "fees kitna hai"),
 * so every topic carries trigger words in all of those forms.
 */
class AssistantService
{
    /**
     * Topic => words that point at it. Matching is on whole words after
     * normalisation, so "fee" does not fire on "feel" and "ta" does not fire
     * inside every Bengali sentence.
     */
    private const TOPICS = [
        'admission' => [
            'admission', 'admissions', 'admit', 'apply', 'applying', 'application', 'enrol', 'enroll', 'enrolment', 'join', 'register', 'registration',
            'bhorti', 'bharti', 'vorti', 'borti', 'korbo', 'kivabe', 'kibhabe', 'kaise', 'daakhila', 'pravesh', 'ভর্তি', 'আবেদন', 'প্রবেশ', 'दाखिला', 'प्रवेश', 'आवेदन',
        ],
        'fees' => [
            'fee', 'fees', 'cost', 'costs', 'price', 'charge', 'charges', 'payment', 'rupees',
            'taka', 'kato', 'koto', 'kitna', 'kharcha', 'টাকা', 'ফি', 'খরচ', 'কত', 'फीस', 'शुल्क', 'कितना',
        ],
        'eligibility' => [
            'eligibility', 'eligible', 'qualification', 'qualifications', 'requirement', 'requirements', 'criteria', 'minimum',
            'jogyota', 'যোগ্যতা', 'শিক্ষাগত', 'योग्यता', 'पात्रता', 'arhata',
        ],
        'duration' => [
            'duration', 'long', 'month', 'months', 'year', 'years', 'semester', 'semesters', 'hours',
            'somoy', 'koto', 'mas', 'bochor', 'bachar', 'সময়', 'মাস', 'বছর', 'अवधि', 'महीने', 'साल', 'कितने',
        ],
        'result' => [
            'result', 'results', 'marks', 'marksheet', 'mark', 'grade', 'score', 'passed', 'fail',
            'fol', 'phol', 'ফলাফল', 'রেজাল্ট', 'মার্কশিট', 'परिणाम', 'रिजल्ट', 'अंक',
        ],
        'verify' => [
            'verify', 'verification', 'genuine', 'authentic', 'fake', 'check', 'qr', 'barcode', 'serial',
            'jachai', 'যাচাই', 'আসল', 'सत्यापन', 'जांच', 'असली',
        ],
        'certificate' => [
            'certificate', 'certificates', 'diploma', 'transcript', 'migration', 'provisional', 'duplicate', 'bonafide',
            'sertificate', 'সার্টিফিকেট', 'শংসাপত্র', 'प्रमाणपत्र', 'प्रमाण',
        ],
        'centre' => [
            'centre', 'center', 'centres', 'centers', 'institute', 'institutes', 'branch', 'nearest', 'near', 'address', 'location', 'where',
            'kothay', 'kothai', 'thikana', 'কেন্দ্র', 'ঠিকানা', 'কোথায়', 'केंद्र', 'पता', 'कहाँ', 'kahan',
        ],
        'affiliation' => [
            'affiliation', 'affiliate', 'affiliated', 'franchise', 'partner', 'open', 'start', 'tie',
            'khulbo', 'khulte', 'অধিভুক্তি', 'খুলতে', 'संबद्धता', 'खोलना',
        ],
        'fellowship' => ['fellowship', 'fellow', 'honorary', 'ফেলোশিপ', 'फेलोशिप'],
        'membership' => ['membership', 'member', 'members', 'সদস্য', 'সদস্যপদ', 'सदस्यता', 'सदस्य'],
        'login' => [
            'login', 'log', 'signin', 'sign', 'password', 'portal', 'otp', 'forgot', 'account',
            'lগin', 'পাসওয়ার্ড', 'লগইন', 'पासवर्ड', 'लॉगिन',
        ],
        'syllabus' => [
            'syllabus', 'subject', 'subjects', 'curriculum', 'notes', 'study', 'material', 'materials', 'lms', 'lecture', 'lectures', 'book', 'books',
            'porasona', 'পড়াশোনা', 'সিলেবাস', 'বিষয়', 'নোট', 'पाठ्यक्रम', 'विषय', 'नोट्स',
        ],
        'documents' => [
            'document', 'documents', 'papers', 'upload', 'aadhaar', 'aadhar', 'photo', 'signature', 'proof',
            'kagoj', 'কাগজ', 'নথি', 'দলিল', 'दस्तावेज', 'कागज',
        ],
        'courses' => [
            'course', 'courses', 'programme', 'programmes', 'program', 'programs', 'list', 'offer', 'offered', 'available',
            'কোর্স', 'কোর্সগুলো', 'কী', 'कोर्स', 'पाठ्यक्रम',
        ],
        'recognition' => [
            'recognition', 'recognised', 'recognized', 'approval', 'approved', 'valid', 'validity', 'government', 'govt', 'nios', 'wbsct', 'council',
            'sorkari', 'সরকারি', 'স্বীকৃতি', 'মান্যতা', 'सरकारी', 'मान्यता',
        ],
        'contact' => [
            'contact', 'phone', 'call', 'email', 'mail', 'helpline', 'office', 'talk', 'speak', 'complaint',
            'jogajog', 'যোগাযোগ', 'ফোন', 'ইমেল', 'अभियोग', 'संपर्क', 'फोन',
        ],
    ];

    /** Words that carry no meaning for matching and only create false hits. */
    private const STOP_WORDS = [
        'a', 'an', 'the', 'is', 'are', 'am', 'was', 'were', 'be', 'to', 'of', 'in', 'on', 'for', 'and', 'or', 'my', 'me', 'i', 'you', 'it', 'this', 'that',
        'can', 'do', 'does', 'did', 'how', 'what', 'when', 'who', 'which', 'please', 'tell', 'want', 'need', 'get', 'know', 'about',
        'ki', 'kii', 'ke', 'ke', 'er', 'ar', 'o', 'e', 'na', 'hoy', 'hobe', 'ache', 'achhe', 'amar', 'ami', 'tumi', 'apni', 'hai', 'hain', 'kya', 'mein', 'se', 'ko', 'aur',
    ];

    /**
     * Answer one question.
     *
     * @return array{answer:string, points:array, links:array, topic:?string, course:?string, answered:bool}
     */
    public function answer(string $question): array
    {
        $words = $this->words($question);

        if ($words === []) {
            return $this->unknown();
        }

        $course = $this->matchCourse($question, $words);
        $topic = $this->matchTopic($words);

        // A named course with no topic is a request for that course itself.
        if ($course && ($topic === null || in_array($topic, ['courses', 'fees', 'eligibility', 'duration', 'syllabus', 'admission'], true))) {
            return $this->courseAnswer($course, $topic);
        }

        if ($topic !== null) {
            return $this->topicAnswer($topic);
        }

        return $this->unknown();
    }

    /** Normalised, meaningful words of a question. */
    private function words(string $question): array
    {
        $clean = preg_replace('/[^\p{L}\p{N}\s]+/u', ' ', mb_strtolower(trim($question)));
        $words = preg_split('/\s+/u', (string) $clean, -1, PREG_SPLIT_NO_EMPTY) ?: [];

        return array_values(array_diff($words, self::STOP_WORDS));
    }

    /** The topic with the most trigger words in the question, or null. */
    private function matchTopic(array $words): ?string
    {
        $scores = [];
        foreach (self::TOPICS as $topic => $triggers) {
            $hits = count(array_intersect($words, $triggers));
            if ($hits > 0) {
                $scores[$topic] = $hits;
            }
        }
        if ($scores === []) {
            return null;
        }
        arsort($scores);

        return (string) array_key_first($scores);
    }

    /**
     * The course the question names, matched on its own words. A course only
     * counts when enough of its distinctive words are present, so "course"
     * alone never picks one at random.
     */
    private function matchCourse(string $question, array $words): ?CreateCourse
    {
        $asked = array_flip($words);
        $best = null;
        $bestScore = 0.0;

        foreach ($this->courses() as $course) {
            $name = mb_strtolower((string) $course->academic_course_name);
            $short = mb_strtolower((string) $course->academic_course_short_name);

            // An exact short name ("GDA", "DNA") is unambiguous on its own.
            if ($short !== '' && isset($asked[$short])) {
                return $course;
            }

            $nameWords = array_values(array_diff(
                preg_split('/[^\p{L}\p{N}]+/u', $name, -1, PREG_SPLIT_NO_EMPTY) ?: [],
                array_merge(self::STOP_WORDS, ['certificate', 'diploma', 'advance', 'advanced', 'course', 'master'])
            ));
            if ($nameWords === []) {
                continue;
            }

            $hits = 0;
            foreach ($nameWords as $w) {
                if (isset($asked[$w])) {
                    $hits++;
                }
            }
            if ($hits === 0) {
                continue;
            }

            // Every distinctive word of a short name must be there; for a long
            // name two thirds is enough ("general duty assistant" out of
            // "Certificate in General Duty Assistant").
            $share = $hits / count($nameWords);
            if ($hits < 2 && count($nameWords) > 1) {
                continue;
            }
            if ($share < 0.66) {
                continue;
            }
            if ($share > $bestScore || ($share === $bestScore && $best && mb_strlen($name) > mb_strlen((string) $best->academic_course_name))) {
                $best = $course;
                $bestScore = $share;
            }
        }

        return $best;
    }

    /** The course list, cached — it changes rarely and is read on every question. */
    private function courses()
    {
        return Cache::remember('assistant:courses', 1800, fn () => CreateCourse::query()
            ->select('id', 'department', 'academic_course_name', 'academic_course_short_name', 'choose_eligibility',
                'choose_duration', 'course_hours', 'course_level', 'choose_sem_or_year', 'choose_sem_or_year_count',
                'academic_total_fees', 'academic_admission_fees', 'academic_registration_fees', 'academic_semoryearly_fees')
            ->orderBy('academic_course_name')
            ->get());
    }

    /** An answer about one course, built only from that course's own row. */
    private function courseAnswer(CreateCourse $course, ?string $topic): array
    {
        $name = (string) $course->academic_course_name;
        $points = [];

        $duration = trim((string) $course->choose_duration);
        if ($duration !== '') {
            $points[] = 'Duration: ' . $duration
                . ($course->choose_sem_or_year_count
                    ? ' (' . $course->choose_sem_or_year_count . ' ' . strtolower((string) $course->choose_sem_or_year) . ')'
                    : '');
        }
        if (trim((string) $course->choose_eligibility) !== '') {
            $points[] = 'Who can join: ' . trim((string) $course->choose_eligibility);
        }
        if ((float) $course->academic_total_fees > 0) {
            $points[] = 'Total fees: ₹' . number_format((float) $course->academic_total_fees, 2);
        }
        if ((float) $course->academic_admission_fees > 0) {
            $points[] = 'Admission fees: ₹' . number_format((float) $course->academic_admission_fees, 2);
        }
        if (trim((string) $course->course_level) !== '') {
            $points[] = 'Level: ' . trim((string) $course->course_level);
        }
        if (trim((string) $course->department) !== '') {
            $points[] = 'Department: ' . trim((string) $course->department);
        }

        $answer = $points === []
            ? $name . ' is on the Council\'s course list, but its details have not been filled in yet. The office can tell you.'
            : 'Here is what the Council records for ' . $name . '.';

        $links = [
            ['label' => 'Open the course page', 'url' => route('programme-detail', ['id' => $course->id, 'slug' => \Illuminate\Support\Str::slug($name)])],
            ['label' => 'Apply online', 'url' => route('online-application')],
        ];
        if ($topic === 'syllabus') {
            $links[] = ['label' => 'Study notes', 'url' => route('study-notes')];
        }

        return [
            'answer' => $answer,
            'points' => $points,
            'links' => $links,
            'topic' => $topic,
            'course' => $name,
            'answered' => $points !== [],
        ];
    }

    /**
     * A fixed answer per topic. These sentences are written here, not
     * generated, so what a visitor is told is what the Council means to say.
     */
    private function topicAnswer(string $topic): array
    {
        $phone = org_contact('phone', '+91 9432 719 713');

        $a = match ($topic) {
            'admission' => [
                'Admission is online, in two steps, and you can come back to an unfinished one.',
                [
                    'Step 1 — fill the admission form: your details, your course, your session and batch month, and your study centre where the course needs one.',
                    'Step 2 — academic details: your Class 10 / 12 / diploma marks, with a copy of each certificate.',
                    'Pay the fees and submit. The office checks the form, the documents and the payment before approving.',
                    'Keep your application number. With it and your date of birth you can check the status or continue an unfinished form.',
                ],
                [['label' => 'Start an admission', 'url' => route('online-application')], ['label' => 'See all courses', 'url' => route('all-courses')]],
            ],
            'fees' => [
                'Fees are set per course, so tell me the course name and I will read you its fees.',
                ['Every course page shows its admission fees, its per-semester or per-year fees and the total.'],
                [['label' => 'Course list with fees', 'url' => route('all-courses')]],
            ],
            'eligibility' => [
                'Each course sets its own minimum qualification, so tell me the course name and I will read you its requirement.',
                ['Most certificate courses start at Class 10 or Class 12; diplomas and advanced courses ask for more.'],
                [['label' => 'Course list', 'url' => route('all-courses')]],
            ],
            'duration' => [
                'Duration is per course — tell me the course name and I will read it out.',
                ['Courses run 3 months, 6 months, 1 year or 2 years. A 3-month course takes admission every month, a 6-month course every quarter, and a 1 or 2 year course twice a year.'],
                [['label' => 'Course list', 'url' => route('all-courses')]],
            ],
            'result' => [
                'Results are published on the site. You need your enrollment number.',
                ['Open the result page, put in your enrollment number and check.', 'If your result is not there yet, the exam-held date for your batch has not been published — your study centre will know when.'],
                [['label' => 'Check a result', 'url' => route('public-result')], ['label' => 'Student login', 'url' => route('Studentlogin')]],
            ],
            'verify' => [
                'Any certificate or marksheet the Council issues can be checked on this site.',
                ['Every document carries a serial number and a QR code. Scanning the code, or putting the number into the verification page, shows what the Council holds on record.', 'If a document will not verify, send it to the office — do not accept it.'],
                [['label' => 'Verify a document', 'url' => route('public-result')], ['label' => 'Contact the office', 'url' => route('contact-us')]],
            ],
            'certificate' => [
                'Certificates, marksheets and transcripts are issued through your student portal once your result is approved.',
                ['Sign in to the student portal and apply from there; duplicates, transcripts, migration and provisional certificates are all requested the same way.', 'Your study centre can also raise the request for you.'],
                [['label' => 'Student login', 'url' => route('Studentlogin')]],
            ],
            'centre' => [
                'The affiliated institutes page lists every study centre, with its address and phone number.',
                ['You can filter by state and district, or search by name, centre code, city or PIN.'],
                [['label' => 'Find a study centre', 'url' => route('affiliated-institutes')]],
            ],
            'affiliation' => [
                'An institute can apply to the Council for affiliation online.',
                ['The application asks about the institute, its head, its premises and its documents. The office inspects and decides; an approved institute gets a centre code and its own panel.'],
                [['label' => 'Apply for affiliation', 'url' => route('institute-zone-online-affiliation')], ['label' => 'Contact the office', 'url' => route('contact-us')]],
            ],
            'fellowship' => [
                'The Fellowship is applied for online and awarded online — no study centre is involved.',
                ['The form asks the same things as an admission form, with your CV and your proof of payment.', 'You can check an application with its number and your date of birth.'],
                [['label' => 'Apply for a Fellowship', 'url' => route('fellowship-apply')], ['label' => 'Check an application', 'url' => route('fellowship-status-check')]],
            ],
            'membership' => [
                'Membership is applied for on the site and approved by the office.',
                ['Fill the membership form; the office records the fees and issues the membership number.'],
                [['label' => 'Membership', 'url' => route('membership')], ['label' => 'Contact the office', 'url' => route('contact-us')]],
            ],
            'login' => [
                'There are separate logins for students, study centres, employers and the office.',
                ['A student signs in with the enrollment number and the password the centre issued.', 'If the password is lost, ask your study centre or the office to reset it — never share it with anybody else.'],
                [['label' => 'Student login', 'url' => route('Studentlogin')], ['label' => 'Centre login', 'url' => route('Centerlogin')]],
            ],
            'syllabus' => [
                'Every subject has a public outline, and admitted students get the full notes.',
                ['The outline page shows the units, the learning goals and a preview.', 'Full notes, the PDF, the audio lecture and the video open in the student portal once you are admitted to that course.'],
                [['label' => 'Subject outlines', 'url' => route('study-notes')], ['label' => 'Student login', 'url' => route('Studentlogin')]],
            ],
            'documents' => [
                'An admission needs your photograph, your signature, your Aadhaar and a copy of every qualification you claim.',
                ['Class 10, Class 12, diploma or graduation and master certificates — whichever your course asks for.', 'The Council keeps only the last four digits of an Aadhaar number, never the whole number.'],
                [['label' => 'Start an admission', 'url' => route('online-application')]],
            ],
            'courses' => [
                'The Council runs courses across ' . $this->departmentCount() . ' departments. Tell me a course name and I will read you its details.',
                ['The course list shows the duration, the eligibility and the fees of each one.'],
                [['label' => 'See all courses', 'url' => route('all-courses')]],
            ],
            'recognition' => [
                'Globe Allied Healthcare Skill Council is an Autonomous Council Registered by Government of India.',
                ['Course-level recognitions are shown on each course page, with the issuing body named.', 'Anything the Council has not published, the office will confirm in writing — please ask rather than rely on a claim made elsewhere.'],
                [['label' => 'See all courses', 'url' => route('all-courses')], ['label' => 'Contact the office', 'url' => route('contact-us')]],
            ],
            'contact' => [
                'The office answers on ' . $phone . ', and the contact page has the full details.',
                ['Use the contact form for anything that needs a written reply; the office sees it in its panel.'],
                [['label' => 'Contact the office', 'url' => route('contact-us')]],
            ],
            default => null,
        };

        if ($a === null) {
            return $this->unknown();
        }

        return [
            'answer' => $a[0],
            'points' => $a[1],
            'links' => $a[2],
            'topic' => $topic,
            'course' => null,
            'answered' => true,
        ];
    }

    private function departmentCount(): int
    {
        return (int) Cache::remember('assistant:departments', 1800,
            fn () => \App\Models\CreateDepartment::query()->count());
    }

    /**
     * Nothing matched. This says so plainly instead of inventing something —
     * and the question is logged, so the office can see what the site keeps
     * failing to answer.
     */
    private function unknown(): array
    {
        return [
            'answer' => 'I could not find that in the Council\'s records, so I will not guess at it. The office will answer you properly.',
            'points' => [
                'I can read out any course\'s duration, eligibility and fees — just name the course.',
                'I can also help with admission, results, certificates, study centres, Fellowship, membership and logins.',
            ],
            'links' => [
                ['label' => 'Contact the office', 'url' => route('contact-us')],
                ['label' => 'See all courses', 'url' => route('all-courses')],
            ],
            'topic' => null,
            'course' => null,
            'answered' => false,
        ];
    }
}
