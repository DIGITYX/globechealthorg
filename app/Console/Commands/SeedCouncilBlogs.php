<?php

namespace App\Console\Commands;

use App\Models\BlogsContent;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Storage;

/**
 * Writes the Council's own guidance posts for the Latest Blogs section.
 *
 * Every post describes only how this website and the Council's own process
 * actually work, or gives general study guidance. Nothing here claims a
 * recognition, a statistic or a student's words: those are the office's to
 * publish. Each post is matched by its exact title, so running the command
 * twice changes nothing, and a post the office has since edited is left alone.
 */
class SeedCouncilBlogs extends Command
{
    protected $signature = 'content:council-blogs {--dry-run} {--force : rewrite the body of a post that already exists}';

    protected $description = 'Add the Council guidance posts to Latest Blogs (idempotent)';

    /** Cover artwork: a brand-coloured card with the post name. No stock photos. */
    private const COVERS = [
        'admission' => ['#7a0202', '#fbd13a', 'Admission'],
        'choose'    => ['#1f4e46', '#f6c453', 'Choosing a course'],
        'verify'    => ['#2a3d66', '#ffd86b', 'Verification'],
        'study'     => ['#5b2333', '#f2b880', 'Study skills'],
    ];

    public function handle(): int
    {
        $dry = (bool) $this->option('dry-run');
        $force = (bool) $this->option('force');
        $added = 0;
        $kept = 0;
        $rewritten = 0;

        foreach ($this->posts() as $post) {
            $existing = BlogsContent::where('blog_title', $post['title'])->first();

            if ($existing && ! $force) {
                $this->line("  kept (already there): {$post['title']}");
                $kept++;
                continue;
            }

            $image = $existing->blog_image ?? null;
            if (! $image || ! Storage::disk('public')->exists($image)) {
                $image = 'landingblogs/council-' . $post['cover'] . '.svg';
                if (! $dry) {
                    Storage::disk('public')->put($image, $this->cover($post['cover'], $post['title']));
                }
            }

            if ($dry) {
                $this->line(($existing ? '  would rewrite: ' : '  would add: ') . $post['title']);
                $existing ? $rewritten++ : $added++;
                continue;
            }

            if ($existing) {
                $existing->update(['blog_content' => $post['body'], 'blog_image' => $image]);
                $this->line("  rewritten: {$post['title']}");
                $rewritten++;
            } else {
                BlogsContent::create([
                    'blog_title'   => $post['title'],
                    'blog_content' => $post['body'],
                    'blog_image'   => $image,
                ]);
                $this->line("  added: {$post['title']}");
                $added++;
            }
        }

        $this->newLine();
        $this->info("added $added · rewritten $rewritten · kept $kept · total posts now " . BlogsContent::count());
        $this->line('Every post can be edited or removed from Admin → Blogs.');

        return self::SUCCESS;
    }

    /** A flat brand-coloured cover with the section name. Scales to any card. */
    private function cover(string $key, string $title): string
    {
        [$bg, $accent, $label] = self::COVERS[$key];
        $label = htmlspecialchars($label, ENT_QUOTES | ENT_XML1);
        $words = htmlspecialchars(mb_strtoupper(mb_substr($title, 0, 1)), ENT_QUOTES | ENT_XML1);

        return <<<SVG
<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 800 450" width="800" height="450" role="img" aria-label="{$label}">
  <defs>
    <linearGradient id="g" x1="0" y1="0" x2="1" y2="1">
      <stop offset="0" stop-color="{$bg}"/>
      <stop offset="1" stop-color="{$bg}" stop-opacity=".82"/>
    </linearGradient>
  </defs>
  <rect width="800" height="450" fill="url(#g)"/>
  <circle cx="690" cy="70" r="150" fill="{$accent}" opacity=".16"/>
  <circle cx="110" cy="400" r="110" fill="{$accent}" opacity=".12"/>
  <rect x="60" y="300" width="72" height="8" rx="4" fill="{$accent}"/>
  <text x="60" y="270" font-family="Montserrat, Segoe UI, sans-serif" font-size="150" font-weight="800" fill="{$accent}" opacity=".9">{$words}</text>
  <text x="60" y="350" font-family="Montserrat, Segoe UI, sans-serif" font-size="30" font-weight="700" fill="#ffffff">{$label}</text>
  <text x="60" y="385" font-family="Montserrat, Segoe UI, sans-serif" font-size="17" font-weight="500" fill="#ffffff" opacity=".8">Globe Allied Healthcare Skill Council</text>
</svg>
SVG;
    }

    /** @return array<int, array{title: string, cover: string, body: string}> */
    private function posts(): array
    {
        return [
            [
                'title' => 'How to apply online for admission, step by step',
                'cover' => 'admission',
                'body'  => <<<'HTML'
<p>The whole admission application is done on this website. It is one form in four steps, and you can stop after any step and come back later with your application number. Here is what each step asks for, so you can keep the papers ready before you start.</p>

<h3>Before you begin</h3>
<p>Keep these ready as clear photographs or PDF files, each under 2&nbsp;MB:</p>
<ul>
  <li>A passport photograph and your signature.</li>
  <li>Your Aadhaar card. Only the last four digits are kept on your record.</li>
  <li>Your Class 10 mark sheet, and Class 12 or any later mark sheet if the course asks for it.</li>
  <li>The payment receipt or screenshot, once you have paid.</li>
</ul>
<p>Fill in your name exactly as it appears on your Birth Certificate or Class 10 mark sheet. That is the name printed on your admission form, your mark sheet and your certificate, and changing it afterwards is not simple.</p>

<h3>Step 1 — Application form</h3>
<p>Choose the department first, then the course. As soon as you pick a course the form shows its minimum eligibility, its duration and its fees, including how much is payable now and how much after approval. Then give your personal details and your full postal address.</p>
<p>If you are applying through a study centre, select that centre here. When you save this step you are given an <strong>application number</strong>. Write it down — it is how you return to an unfinished application and how you check your status later.</p>

<h3>Step 2 — Academic qualification</h3>
<p>Enter your examination details and marks, and upload the mark sheets. The form checks these against the minimum eligibility of the course you chose in step 1.</p>

<h3>Step 3 — Payment details</h3>
<p>Pay the amount shown in step 1 by UPI, QR or bank transfer, then enter the transaction reference and the date and upload the receipt. Nothing is charged on this website itself; you pay into the Council's account and submit the proof.</p>

<h3>Step 4 — Status check</h3>
<p>Use your application number on the status page to see where your application stands and to download a copy of your completed admission form. Once it is approved you will be given your enrollment number, and you can sign in to the student portal with it.</p>

<h3>If something goes wrong</h3>
<p>An application that is missing a step stays as <em>pending</em> until you finish it. If you cannot upload a document, try a smaller file or a clearer photograph. If you are stuck, write to the Council from the Contact page with your application number.</p>
HTML,
            ],
            [
                'title' => 'Certificate, diploma or advanced diploma — which course length suits you',
                'cover' => 'choose',
                'body'  => <<<'HTML'
<p>The courses on this website run from three months to two years. The name tells you the depth, and the duration tells you the commitment. Neither is better than the other; they answer different questions.</p>

<h3>What the names mean here</h3>
<ul>
  <li><strong>Certificate courses</strong> are the shortest. They teach one role well enough to start work in it, and they assume no earlier training in the subject.</li>
  <li><strong>Diploma courses</strong> run longer, cover the supporting science and practical work in more detail, and are usually assessed over semesters or years.</li>
  <li><strong>Advanced diploma and higher courses</strong> build on a diploma or on work experience and go further into specialised practice.</li>
</ul>
<p>Two courses can share a name and differ in duration — a three-month and a six-month version of the same role, for example. They are separate courses with separate fees and separate syllabuses. Always read the duration next to the name.</p>

<h3>Four questions worth answering first</h3>
<ol>
  <li><strong>What job do you want at the end?</strong> Start from the role, not the certificate. Open the course page and read what it prepares you for.</li>
  <li><strong>Do you meet the minimum eligibility?</strong> Every course page states it. Applying below it wastes your fee and your time.</li>
  <li><strong>How many months can you actually give it?</strong> A course you cannot finish helps nobody. A shorter course completed beats a longer one abandoned.</li>
  <li><strong>What does it cost in total?</strong> The course page shows admission fees, registration fees and the semester or yearly fees separately. Add them up before you decide.</li>
</ol>

<h3>Starting short is not starting badly</h3>
<p>A short certificate gets you into the field, into a workplace and into the habit of study. Many students take a longer course afterwards, and do better in it for having worked first. If you are unsure, the shorter course is usually the safer first step.</p>

<h3>Where to look</h3>
<p>Every course listed on this site has its own page with the eligibility, the duration, the fees and the syllabus. Compare two or three of them side by side before you fill in the admission form.</p>
HTML,
            ],
            [
                'title' => 'How to check that a mark sheet or certificate is genuine',
                'cover' => 'verify',
                'body'  => <<<'HTML'
<p>Every mark sheet and certificate the Council issues can be checked on this website by anyone — a student, a parent, an employer or a hospital's human resources office. You do not need an account to check one.</p>

<h3>Two ways to check</h3>
<ul>
  <li><strong>Scan the QR code</strong> printed on the document. It opens the verification page for that exact document on this website.</li>
  <li><strong>Type the number</strong> into the verification page on this site — the enrollment number, certificate number or mark sheet number printed on the document.</li>
</ul>

<h3>What a genuine result looks like</h3>
<p>The page shows the student's name, the course, the session and the document's own number, and it shows them as the Council's own records hold them. Check every line against the paper in your hand, not only the name:</p>
<ul>
  <li>the spelling of the name,</li>
  <li>the course name <em>and</em> its duration,</li>
  <li>the session or year,</li>
  <li>the certificate or mark sheet number.</li>
</ul>
<p>A document whose number is not found is not verified. A number that is found but whose details do not match the paper is not verified either — that is the more common problem and the easier one to miss.</p>

<h3>If a check fails</h3>
<p>Before concluding anything, check the number again character by character; a 0 read as an O, or a missing prefix, is enough to fail a lookup. If it still does not match, write to the Council from the Contact page with a photograph of the document. Do not pay anyone who offers to "fix" a verification result.</p>

<h3>A note for students</h3>
<p>Keep your enrollment number somewhere safe and separate from the document itself. It is how you sign in to the student portal, how you check your result, and how the office finds your record if your certificate is ever lost.</p>
HTML,
            ],
            [
                'title' => 'Studying for a healthcare course while you work',
                'cover' => 'study',
                'body'  => <<<'HTML'
<p>Most people taking these courses are not full-time students. They have a shift, a family, a commute. That is normal, and it does not have to mean a worse result — but it does mean studying differently from the way school taught you to.</p>

<h3>Short and often beats long and rare</h3>
<p>Forty minutes on five days teaches you more than one four-hour Sunday. Pick the same two or three slots every week and guard them. The aim is not to find more hours; it is to stop renegotiating with yourself about when to start.</p>

<h3>Read the syllabus first, not last</h3>
<p>Your course's syllabus is on this website, unit by unit. Read the whole of it in the first week, before you understand any of it. You are not learning it then — you are building a map, so that every later chapter has somewhere to sit.</p>

<h3>Recite, do not re-read</h3>
<p>Re-reading a page feels like studying and is mostly not. Close the notes and say the answer aloud, or write it from memory, then check. The places where you stumble are the only places worth spending the next hour on. Anatomy, physiology and drug names reward this far more than they reward highlighting.</p>

<h3>Use the practical work as study, not as a chore</h3>
<p>If you already work in a hospital, clinic or lab, you are surrounded by the syllabus. Each time you meet a term you have read about, stop for thirty seconds and recall what the notes said. That link between the page and the ward is the thing an examiner can hear in an answer.</p>

<h3>Ask early</h3>
<p>Ask your faculty or your study centre the moment a unit stops making sense, not a week before the examination. A question asked in week three takes five minutes; the same question in the last week takes the whole week.</p>

<h3>Before the examination</h3>
<p>Know the practical dates, the documents you must carry and your enrollment number. Check your admit card as soon as it is issued and tell your centre at once if anything on it is wrong — a detail corrected before the examination is a small matter, and after it is not.</p>
HTML,
            ],
        ];
    }
}
