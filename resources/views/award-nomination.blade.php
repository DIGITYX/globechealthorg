<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="csrf-token" content="{{ csrf_token() }}">
<title>Award Nomination | {{ org_name('Globe Allied Healthcare Skill Council') }}</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="/lib/fonts/fonts.css" rel="stylesheet">
<link rel="stylesheet" href="{{ asset('assets/css/award-nomination.css') }}">
</head>
<body>
@php
    $sec = fn (string $key, string $field = '') => $content[$key][$field] ?? '';
    $items = fn (string $key) => array_map(
        fn ($i) => array_merge(['title' => '', 'text' => '', 'body' => '', 'note' => ''], $i),
        array_values(array_filter(
            $content[$key]['items'] ?? [],
            fn ($i) => trim((string) ($i['title'] ?? '')) !== '' || trim((string) ($i['text'] ?? '')) !== ''
        ))
    );
    $faqPairs = array_map(fn ($i) => [$i['title'], $i['text']], $items('faqs'));
@endphp

<div class="bar"><div class="wrap">
  <a href="{{ url('/') }}" style="display:flex;align-items:center;text-decoration:none;min-width:0;"><img src="{{ brand_asset('assets/images/logo-web.png') }}" alt="{{ org_name('Globe Allied Healthcare Skill Council') }}"><x-org-name variant="ondark" /></a>
  <a class="back" href="{{ route('awards-recognition') }}">&larr; Awards &amp; Recognition</a>
</div></div>

<header class="hero">
  <div class="blob b1"></div><div class="blob b2"></div><div class="ribbon"><i></i><i></i></div>
  <div class="wrap">
    <span class="trophy" aria-hidden="true">📝</span>
    <span class="tag">{{ $sec('hero','subtitle') }}</span>
    <h1>{!! $sec('hero','title') !!}</h1>
    <p>{{ $sec('hero','body') }}</p>
    <div class="acts"><a class="btn p" href="#nominate">Nominate Now</a><a class="btn g" href="{{ route('awards-recognition') }}#categories">View Award Categories</a></div>
    <div class="motto">@foreach($items('motto') as $word)<span>{{ $word['title'] }}</span>@endforeach</div>
  </div>
  <svg class="w" viewBox="0 0 1440 70" preserveAspectRatio="none"><path fill="#fffdee" d="M0 70V35C240 0 480 0 720 26s480 36 720 0v44z"/></svg>
</header>

<section class="s"><div class="wrap">
  <div class="split">
    <div class="rv"><span class="eyebrow">Who Can Submit?</span><h2 class="t">Who Can Submit a Nomination?</h2>
      <p class="lead" style="margin-bottom:14px">Depending on the applicable award category, nominations may be submitted by:</p>
      <ul class="chips" style="justify-content:flex-start" data-list="The candidate themselves, where self-nomination is permitted|{{ org_short('GAHSC') }} members|Students|Faculty members|Professionals|Employers|Institutions|Organisations|Colleagues|Community members|Other eligible persons"></ul>
      <div class="bnote">The nomination process and eligibility may vary according to the specific award.</div></div>
    <div class="rv"><span class="eyebrow">Who Can Be Nominated?</span><h2 class="t">Eligible Candidates</h2>
      <ul class="chips" style="justify-content:flex-start" data-list="Students|Teachers|Faculty members|Trainers|Healthcare professionals|Allied healthcare professionals|Researchers|Consultants|Entrepreneurs|Volunteers|Social workers|Community contributors|Industry professionals|Educational professionals|Institutions|Organisations|Other deserving contributors"></ul></div>
  </div>
  <div class="center rv" style="margin-top:54px"><span class="eyebrow">Areas of Nomination</span><h2 class="t">Candidates May Be Nominated For</h2></div>
  <div class="grid g4" id="areas" style="margin-top:24px"></div>
  <div class="center rv" style="margin-top:54px"><span class="eyebrow">How It Works</span><h2 class="t">Nominate in Four Simple Steps</h2></div>
  <div class="qs rv"><div class="qi"><b>Choose</b>Select nomination type and award category.</div><div class="qi"><b>Fill</b>Complete the online nomination form.</div><div class="qi"><b>Attach</b>Upload genuine supporting evidence.</div><div class="qi"><b>Submit</b>Review, declare and submit to get your reference number.</div></div>
</div></section>

<section class="s alt"><div class="wrap">
  <div class="center rv"><span class="eyebrow">Before You Nominate</span><h2 class="t">Self-Nomination, Third-Party &amp; Institutional</h2></div>
  <div class="grid g3" style="margin-top:28px">
    <div class="card bar4 rv"><div class="ico">🙋</div><h3>Self-Nomination</h3><p style="margin-bottom:6px">Where permitted, an individual may submit their own nomination. The nominee must:</p><ul class="chk" data-list="Provide accurate information|Describe the achievement clearly|Submit relevant evidence|Meet the applicable eligibility requirements|Provide genuine supporting documents"></ul><div class="bnote">Self-nomination does not provide preferential treatment.</div></div>
    <div class="card bar4 rv"><div class="ico">👥</div><h3>Nominating Another Person</h3><p style="margin-bottom:6px">Where third-party nomination is permitted, the nominator should provide:</p><ul class="chk" data-list="Nominee's correct details|Nature of achievement|Reason for nomination|Supporting evidence|Relevant professional/academic information"></ul><div class="bnote">The nominator should not submit false, exaggerated or unverifiable information.</div></div>
    <div class="card bar4 rv"><div class="ico">🏛️</div><h3>Institutional Nomination</h3><p style="margin-bottom:6px">Where applicable, institutions and organisations may nominate:</p><ul class="chk" data-list="Faculty members|Students|Trainers|Professionals|Researchers|Volunteers|Community contributors|Other deserving individuals"></ul><div class="bnote">Institutional nominations should preferably be supported by an authorised representative.</div></div>
  </div>
</div></section>

<section class="s" id="nominate"><div class="wrap">
  <div class="center rv" style="margin-bottom:26px"><span class="eyebrow">Nomination Form</span><h2 class="t">Submit Your Nomination</h2>
    <p class="lead">Fields marked <span style="color:#d33">*</span> are required. Your progress is saved on this device while you fill the form (files are not saved).</p></div>
  <div class="shell">
    <aside class="side rv"><h4>Your Progress</h4><div class="pbar"><i id="pb"></i></div><div class="pct" id="pct"></div><ul class="sl" id="sl"></ul></aside>
    <div class="formcard rv">
      <div class="chosen" id="chosen">Selected award: <b id="chosenName"></b></div>
      <form id="nf" novalidate></form>
      <div class="ok" id="ok">
        <div class="tick"><svg viewBox="0 0 24 24"><path d="M5 13l4 4L19 7"/></svg></div>
        <h3>Nomination Submitted Successfully</h3>
        <p>Thank you for submitting the award nomination. Your nomination has been received successfully.</p>
        <div class="ref">Nomination Reference No.<b id="refno">—</b></div>
        <p>Your submission may undergo eligibility review, document verification and evaluation according to the applicable award category.</p>
        <div class="bnote" style="max-width:560px;margin:14px auto;text-align:left"><b>Important:</b> Submission of a nomination does not guarantee shortlisting or award selection.</div>
        <a class="btn m" href="{{ route('awards-recognition') }}" style="margin-top:8px">Back to Awards &amp; Recognition</a>
      </div>
    </div>
  </div>
</div></section>

<section class="s alt"><div class="wrap">
  <div class="center rv"><span class="eyebrow">After You Submit</span><h2 class="t">What Happens Next?</h2></div>
  <div class="tl" id="tl"></div>
  <div class="center rv" style="margin-top:34px"><h3 style="color:var(--maroon)">How Nominations Are Evaluated</h3>
    <div class="formula"><span>Achievement</span><i>+</i><span>Impact</span><i>+</i><span>Contribution</span><i>+</i><span>Innovation</span><i>+</i><span>Evidence</span><i>+</i><span>Relevance</span></div>
    <p class="lead" style="font-size:13.5px">The exact criteria and weightage may differ according to the award category.</p></div>
  <div class="split" style="margin-top:34px">
    <div class="card rv"><div class="ico">🔍</div><h3>Verification Process</h3><p style="margin-bottom:6px">Where necessary, {{ org_short('GAHSC') }} may verify:</p><ul class="chk two" data-list="Qualifications|Employment/experience|Awards|Publications|Research|Community contribution|Project information|Institutional affiliation|Supporting documents"></ul><div class="bnote">The organisation may contact relevant institutions or persons where verification is appropriate and legally permissible.</div></div>
    <div class="card rv"><div class="ico">⭐</div><h3>Shortlisting</h3><p>Shortlisted candidates may be contacted through the details provided in the application. Shortlisting does not necessarily mean final selection. A shortlisted candidate may be asked to provide:</p><ul class="chk two" style="margin-top:8px" data-list="Additional evidence|Recommendation|Clarification|Interview/presentation, where applicable|Additional documents"></ul></div>
    <div class="card rv"><div class="ico">⚖️</div><h3>Final Selection</h3><p style="margin-bottom:6px">Final selection depends on the applicable award framework. The final decision may consider:</p><ul class="chk two" data-list="Eligibility|Quality of achievement|Evidence|Impact|Contribution|Award-specific criteria|Verification results"></ul></div>
    <div class="card rv"><div class="ico">🏆</div><h3>Award Presentation</h3><p style="margin-bottom:6px">Depending on the programme, recognition may be provided through:</p><ul class="chk two" data-list="Award ceremony|Special event|Certificate presentation|Digital recognition|Institutional communication|Other suitable formats"></ul><div class="bnote">Details will be communicated to selected recipients.</div></div>
  </div>
</div></section>

<section class="s"><div class="wrap">
  <div class="center rv"><span class="eyebrow">Terms &amp; Guidelines</span><h2 class="t">Please Read Before You Submit</h2></div>
  <div class="grid g2" style="margin-top:28px">
    <div class="card bar4 rv"><div class="ico">💳</div><h3>Nomination Fee &amp; Payment</h3><p>If a particular award programme requires a nomination or processing fee, the applicable amount and payment terms are clearly displayed before submission.</p><div class="bnote">A payment, where applicable, does not guarantee award selection.</div></div>
    <div class="card bar4 rv"><div class="ico">↩️</div><h3>Cancellation / Withdrawal</h3><p style="margin-bottom:6px">A nomination may be withdrawn by the nominator or nominee where permitted and subject to the status of the evaluation. {{ org_short('GAHSC') }} may also close a nomination where:</p><ul class="chk" data-list="Information is incomplete|Required documents are not provided|Information cannot be verified|Eligibility requirements are not met|False or misleading information is identified"></ul></div>
    <div class="card bar4 rv"><div class="ico">🚫</div><h3>False or Misleading Information</h3><p style="margin-bottom:6px">Submission of the following may result in rejection and appropriate action under organisational policies:</p><ul class="chk x" data-list="False certificates|Forged documents|Misleading claims|Fabricated achievements|Incorrect professional information"></ul></div>
    <div class="card bar4 rv"><div class="ico">🏷️</div><h3>Use of Recognition</h3><p style="margin-bottom:6px">Recipients may use their recognition in professional profiles only in an accurate and non-misleading manner. An award should not be presented as:</p><ul class="chk x two" data-list="Government approval|Government employment|Statutory registration|Professional licence|University degree|Regulatory approval|Academic equivalence"></ul><div class="bnote">…unless separately established by the competent authority.</div></div>
  </div>
  <div class="notice rv" style="margin-top:34px"><h3>⚠ Important Notice</h3><p>Award nomination is an application for consideration, not a guarantee of recognition.</p>
    <p>All nominations are subject to the applicable eligibility criteria, documentation requirements, verification, evaluation and selection procedure.</p>
    <p>{{ org_short('GAHSC') }} reserves the right to determine whether a nomination meets the applicable requirements for consideration.</p></div>
</div></section>

<section class="s alt" id="faq"><div class="wrap">
  <div class="center rv"><span class="eyebrow">FAQ</span><h2 class="t">Frequently Asked Questions</h2></div>
  <div style="margin-top:28px" id="faqs"></div>
</div></section>

<section class="s"><div class="wrap">
  <div class="cta rv"><h2>{{ $sec('cta','title') }}</h2>
    <p>{{ $sec('cta','body') }}</p>
    <div class="acts"><a class="btn p" href="#nominate">NOMINATE NOW</a></div>
    <div class="motto2">Recognise Excellence. Celebrate Contribution. Inspire the Next Generation.</div></div>
</div></section>

<section class="s alt" id="contact"><div class="wrap">
  <div class="center rv"><span class="eyebrow">Explore More</span><h2 class="t">More Ways to Get Involved</h2></div>
  <div class="grid g5" id="hl" style="margin-top:28px"></div>
  <div class="center rv" style="margin-top:54px"><span class="eyebrow">Contact Us</span><h2 class="t">{{ org_name('Globe Allied Healthcare Skill Council') }} ({{ org_short('GAHSC') }})</h2></div>
  <div class="grid g4 ct" style="margin-top:24px">
    <div class="card rv"><div class="ic">📍</div><h3>Address</h3><p>{{ org_contact('address', ('' . org_contact('address', 'Ground Floor, Right Side Block, 4 No. Debinibas Road, Motijheel, Telipukur, Dumdum') . ', Kolkata – 700074, West Bengal, India')) }}</p></div>
    <div class="card rv"><div class="ic">📞</div><h3>Phone</h3><p><a href="tel:{{ org_contact('phone', '+919432719713') }}">{{ org_contact('phone', '+91 94327 19713') }}</a></p></div>
    <div class="card rv"><div class="ic">✉️</div><h3>Email</h3><p><a href="mailto:{{ org_contact('email', 'globechealth@gmail.com') }}">{{ org_contact('email', 'globechealth@gmail.com') }}</a></p></div>
    <div class="card rv"><div class="ic">🌐</div><h3>Website</h3><p><a href="https://globechealth.ac.in/">globechealth.ac.in</a></p></div>
  </div>
</div></section>
<footer><div style="margin-bottom:6px;display:flex;justify-content:center;"><x-org-name variant="inline" /></div>&copy; 2017-{{ date('Y') }} {{ org_name('Globe Allied Healthcare Skill Council') }}. All rights reserved.<div class="mt-2"><x-digityx-credit variant="light" /></div></footer>

<script>
const $=s=>document.querySelector(s),$$=s=>[...document.querySelectorAll(s)],L=s=>s.split("|");
const AREAS=[["📘","Academic Excellence","Outstanding academic performance or educational contribution."],["💼","Professional Excellence","Meaningful professional achievement or contribution."],["🩺","Healthcare & Allied Healthcare","Contribution to healthcare or allied healthcare education, training, awareness or development."],["🛠️","Skill Development","Contribution to vocational education, training and skill development."],["🔬","Research & Innovation","Research, innovation, new ideas, projects or knowledge contribution."],["👩‍🏫","Education & Training","Contribution to teaching, training, mentoring or educational development."],["🌍","Community Service","Meaningful service to communities."],["🤲","Social Welfare","Contribution to social welfare and public-oriented initiatives."],["❤️","Volunteering","Consistent and meaningful voluntary service."],["🧭","Leadership","Demonstrated leadership and positive impact."],["💡","Entrepreneurship","Entrepreneurial achievement and innovation."],["🚀","Youth Achievement","Noteworthy achievement by eligible young individuals."]];
const FLOW=[["Submission","Nomination is submitted through the applicable form."],["Acknowledgement","A nomination reference number is generated."],["Preliminary Review","The submission may be checked for completeness and basic eligibility."],["Document Verification","Supporting documents may be reviewed where required."],["Evaluation","The nomination may be evaluated against the applicable criteria."],["Shortlisting","Eligible nominations may be shortlisted."],["Final Review","The final selection may be made through the applicable internal process."],["Notification","Selected applicants may be contacted through the registered communication details."]];
const FAQ=@json($faqPairs);
const HL=[["🏆","Awards & Recognition","Explore available awards and recognition programmes.","VIEW AWARDS","{{ route('awards-recognition') }}"],["📝","Award Nomination","Nominate a deserving individual or organisation.","NOMINATE NOW","#nominate"],["🌟","Honorary Awards","Explore honorary recognition opportunities.","VIEW HONORARY AWARDS","{{ route('honorary-awards') }}"],["🤝","Volunteer With Us","Contribute your skills and time to meaningful initiatives.","BECOME A VOLUNTEER","{{ route('become-a-volunteer') }}"],["👥","Membership","Become part of the {{ org_short('GAHSC') }} professional community.","BECOME A MEMBER","{{ route('become-a-member') }}"]];
$$("[data-list]").forEach(el=>el.innerHTML=el.dataset.list.split("|").map(t=>`<li>${t}</li>`).join(""));
$("#areas").innerHTML=AREAS.map(a=>`<article class="card bar4 area rv"><div class="ico">${a[0]}</div><h3>${a[1]}</h3><p>${a[2]}</p></article>`).join("");
$("#tl").innerHTML=FLOW.map(s=>`<div class="ts rv"><b>${s[0]}</b><p>${s[1]}</p></div>`).join("");
$("#faqs").innerHTML=FAQ.map((f,i)=>`<div class="q rv"><button aria-expanded="false">${i+1}. ${f[0]}</button><div class="a">${f[1]}</div></div>`).join("");
$("#hl").innerHTML=HL.map(h=>`<div class="card hl rv"><span class="e">${h[0]}</span><h3>${h[1]}</h3><p>${h[2]}</p><a class="btn m" href="${h[4]}">${h[3]}</a></div>`).join("");

/* ================= FORM ================= */
const STATES=L("Andaman and Nicobar Islands|Andhra Pradesh|Arunachal Pradesh|Assam|Bihar|Chandigarh|Chhattisgarh|Dadra and Nagar Haveli and Daman and Diu|Delhi|Goa|Gujarat|Haryana|Himachal Pradesh|Jammu and Kashmir|Jharkhand|Karnataka|Kerala|Ladakh|Lakshadweep|Madhya Pradesh|Maharashtra|Manipur|Meghalaya|Mizoram|Nagaland|Odisha|Puducherry|Punjab|Rajasthan|Sikkim|Tamil Nadu|Telangana|Tripura|Uttar Pradesh|Uttarakhand|West Bengal|Outside India");
const AWARDS=L("Academic Excellence|Professional Excellence|Healthcare Excellence|Allied Healthcare Excellence|Skill Development Champion|Outstanding Educator|Outstanding Trainer|Research & Innovation|Community Service|Social Welfare Contribution|Volunteer Excellence|Young Achiever|Emerging Professional|Leadership Excellence|Entrepreneurship & Innovation|Industry Contribution|Women Leadership & Achievement|Lifetime Contribution|Institutional Excellence|Special Recognition");
const YN=L("Yes|No"),IMG="image/jpeg,image/png",DOC=".pdf,.jpg,.jpeg,.png,.doc,.docx";
const V=n=>{const e=document.querySelector(`[name="${n}"]:checked`)||document.querySelector(`[name="${n}"]`);return e?e.value:""};
const third=()=>V("ntype")&&V("ntype")!=="Self-Nomination", self=()=>V("ntype")==="Self-Nomination";
const STEPS=[
{n:"Nomination & Award",d:"Tell us who is nominating and for which award.",f:[
 {sec:"Section A – Nomination Type"},
 {k:"ntype",l:"Nomination Type",t:"radio",r:1,w:1,o:L("Self-Nomination|Nomination by Individual|Nomination by Faculty/Educator|Nomination by Professional|Nomination by Institution|Nomination by Organisation|Other")},
 {sec:"Section B – Award Category"},
 {k:"award",l:"Award Category",t:"select",r:1,w:1,o:AWARDS}]},
{n:"Nominee Information",d:"Details of the person or organisation being nominated.",f:[
 {sec:"Section C – Nominee Information"},
 {k:"nName",l:"Nominee Full Name",t:"text",r:1},{k:"nDob",l:"Date of Birth",t:"date"},
 {k:"nGender",l:"Gender",t:"radio",o:L("Male|Female|Other|Prefer not to say")},
 {k:"nPhoto",l:"Profile Photograph",h:"JPG / JPEG / PNG, max 2 MB",t:"file",r:1,acc:IMG,max:2,img:1},
 {k:"nMobile",l:"Mobile Number",t:"tel",r:1},{k:"nEmail",l:"Email Address",t:"email",r:1},
 {k:"nAddr",l:"Communication Address",t:"area",r:1,w:1},
 {k:"nCity",l:"City",t:"text",r:1},{k:"nDistrict",l:"District",t:"text"},
 {k:"nState",l:"State",t:"select",r:1,o:STATES},{k:"nCountry",l:"Country",t:"text",r:1,v:"India"},{k:"nPin",l:"PIN / ZIP Code",t:"text",r:1}]},
{n:"Education & Profession",d:"Nominee's educational and professional background.",f:[
 {sec:"Section D – Nominee Education"},
 {k:"eduLevel",l:"Highest Educational Qualification",t:"select",o:L("Class 10|Class 12|Diploma|Undergraduate|Postgraduate|Doctoral|Professional Qualification|Other")},
 {k:"course",l:"Qualification / Course",t:"text"},{k:"spec",l:"Specialisation",t:"text"},{k:"inst",l:"Institution / University",t:"text"},{k:"yearDone",l:"Year of Completion",t:"number",yr:1},
 {sec:"Section E – Professional Information"},
 {k:"status",l:"Current Professional Status",t:"select",r:1,o:L("Student|Employed|Self-Employed|Entrepreneur|Consultant|Educator|Trainer|Researcher|Healthcare Professional|Allied Healthcare Professional|Volunteer|Retired|Other")},
 {k:"prof",l:"Profession / Occupation",t:"text"},{k:"org",l:"Organisation / Institution",t:"text"},{k:"desig",l:"Designation",t:"text"},
 {k:"exp",l:"Professional Experience",t:"select",o:L("Fresher|Less than 1 Year|1–3 Years|3–5 Years|5–10 Years|10+ Years")}]},
{n:"Achievement & Recommendation",d:"Describe the achievement and why it deserves recognition.",f:[
 {sec:"Section F – Achievement Details"},
 {k:"aTitle",l:"Title of Achievement",t:"text",r:1},{k:"aYear",l:"Year of Achievement",t:"number",r:1,yr:1},
 {k:"aDesc",l:"Achievement Description",h:"Briefly describe the nominee's achievement, contribution, work, project, initiative or accomplishment.",t:"area",r:1,w:1},
 {k:"aNature",l:"Nature of Contribution",t:"area",r:1,w:1},{k:"aImpact",l:"Impact of the Contribution",t:"area",r:1,w:1},
 {k:"aWhy",l:"Why Should This Person/Organisation Be Recognised?",t:"area",r:1,w:1},
 {sec:"Section L – Recommendation"},
 {k:"reco",l:"Recommendation Statement",h:"Explain why you believe the nominee deserves this recognition. Please provide specific examples wherever possible.",t:"area",r:1,w:1}]},
{n:"Evidence & Previous Awards",d:"Upload genuine supporting documents. Only relevant documents should be submitted.",f:[
 {sec:"Section G – Supporting Evidence"},
 {k:"docs",l:"Supporting Documents",h:"Achievement / Educational / Professional / Experience / Award certificate, Research publication, Project report, Recommendation letter, Media or community-service evidence, Portfolio, CV, other. Up to 10 files, max 5 MB each (PDF, JPG, PNG, DOC).",t:"file",multi:1,acc:DOC,max:5,w:1},
 {sec:"Section H – Previous Awards & Recognition"},
 {k:"prevAward",l:"Has the nominee received any previous awards?",t:"radio",o:YN,w:1},
 {k:"paName",l:"Award Name",t:"text",show:()=>V("prevAward")==="Yes"},{k:"paOrg",l:"Awarding Organisation",t:"text",show:()=>V("prevAward")==="Yes"},
 {k:"paYear",l:"Year",t:"number",yr:1,show:()=>V("prevAward")==="Yes"},{k:"paDet",l:"Award Details",t:"area",show:()=>V("prevAward")==="Yes"}]},
{n:"Community & Research",d:"Optional sections. Answer only if relevant.",f:[
 {sec:"Section I – Community & Social Contribution"},
 {k:"comm",l:"Has the nominee participated in community/social activities?",t:"radio",o:YN,w:1},
 {k:"cDesc",l:"Describe the Contribution",t:"area",w:1,show:()=>V("comm")==="Yes"},{k:"cDur",l:"Duration of Contribution",t:"text",show:()=>V("comm")==="Yes"},{k:"cBen",l:"Beneficiary / Community Details",t:"area",show:()=>V("comm")==="Yes"},
 {sec:"Section J – Research & Innovation"},
 {k:"res",l:"Research / Innovation Experience",t:"radio",o:YN,w:1},
 {k:"rTitle",l:"Research / Innovation Title",t:"text",w:1,show:()=>V("res")==="Yes"},{k:"rDesc",l:"Description",t:"area",w:1,show:()=>V("res")==="Yes"},
 {k:"rPub",l:"Publication / Project Details",t:"area",w:1,show:()=>V("res")==="Yes"},{k:"rLink",l:"Supporting Link",t:"url",w:1,show:()=>V("res")==="Yes"}]},
{n:"Nominator Information",d:"Required because this nomination is submitted by someone other than the nominee.",skip:()=>!third(),f:[
 {sec:"Section K – Nominator Information"},
 {k:"rName",l:"Nominator Full Name",t:"text",r:1},
 {k:"rRel",l:"Relationship with Nominee",t:"select",r:1,o:L("Colleague|Teacher|Student|Employer|Friend|Family Member|Institution|Organisation|Professional Associate|Other")},
 {k:"rOrg",l:"Nominator Organisation",t:"text"},{k:"rDes",l:"Nominator Designation",t:"text"},
 {k:"rMob",l:"Nominator Mobile",t:"tel",r:1},{k:"rEmail",l:"Nominator Email",t:"email",r:1},
 {k:"rAddr",l:"Nominator Address",t:"area",w:1}]},
{n:"Consent & Declaration",d:"Almost done. Please confirm and submit.",f:[
 {sec:"Section M – Nominee Consent",show:third},
 {k:"nConsent",t:"consent",w:1,show:third,l:"I confirm that I have authorised/consented to the submission of this nomination, where such consent is required."},
 {note:"Where advance consent is not possible, {{ org_short('GAHSC') }} may contact the nominee for confirmation.",show:third},
 {sec:"Section N – Declaration"},
 {k:"decN",t:"consent",r:1,w:1,show:third,m:"Nominator declaration is required",l:"Nominator Declaration: I declare that the information submitted in this nomination is true and accurate to the best of my knowledge. I understand that {{ org_short('GAHSC') }} may request supporting evidence or verification."},
 {k:"decS",t:"consent",r:1,w:1,show:self,m:"Nominee declaration is required",l:"Nominee Declaration: I confirm that the information provided about my achievements and contributions is accurate and that any documents submitted are genuine."},
 {k:"terms",t:"consent",r:1,w:1,m:"Please accept the Terms & Conditions",l:"I agree to the applicable Award Nomination Terms & Conditions."},
 {k:"priv",t:"consent",r:1,w:1,m:"Privacy acknowledgement is required",l:"I acknowledge the applicable privacy and data-handling provisions relating to this nomination."}]}
];
@if (($fee ?? null) !== null)
@php
    // Payment step, added only once the office sets a fee for this form under
    // Membership -> membership settings. With no fee the form is unchanged.
    $payLines = ['<b>Amount payable: &#8377;' . number_format($fee, 2) . '</b>'];
    if ($intlAmount = \App\Support\IntlFee::amount($fee)) {
        $payLines[] = '<b>Applicants outside India: ' . e($intlAmount) . '</b>';
        $payLines[] = e(\App\Support\IntlFee::note());
    }
    if ($bank) {
        $payLines[] = 'Pay to ' . e($bank->holder_name) . ' (' . e($bank->bank_name) . '), A/c '
            . e($bank->account_number) . ', IFSC ' . e($bank->ifsc_code);
    }
    if (trim((string) ($payNote ?? '')) !== '') {
        $payLines[] = e($payNote);
    }
    $payHtml = implode('<br>', $payLines);
@endphp
STEPS.splice(STEPS.length - 1, 0, {n:"Fee &amp; Payment",d:"A fee applies to this application. Pay it first, then enter the details below.",f:[
 {note:@json($payHtml)},
 {k:"payment_mode",l:"How did you pay?",t:"select",r:1,o:["UPI / QR","Bank transfer"]},
 {k:"payment_reference",l:"UPI / Transaction Reference",t:"text",r:1},
 {k:"payment_date",l:"Date Paid",t:"date",r:1},
 {k:"payment_bank",l:"Bank / UPI App Used",t:"text"},
 {k:"payment_screenshot",l:"Payment Screenshot or Receipt",h:"PDF / JPG / PNG, max 5 MB",t:"file",r:1,acc:".pdf,.jpg,.jpeg,.png",max:5,w:1}]});
@endif
const esc=s=>String(s).replace(/[&<>"]/g,c=>({"&":"&amp;","<":"&lt;",">":"&gt;",'"':"&quot;"}[c]));
let fid=0;const showFns=[];
function field(f){
  if(f.sec||f.note){const i=showFns.push(f.show||null)-1;return f.sec?`<div class="sec cond-s" data-sf="${i}">${f.sec}</div>`:`<div class="bnote full cond-s" data-sf="${i}">${f.note}</div>`}
  const i=showFns.push(f.show||null)-1;
  if(f.t==="consent")return`<div class="fld full" data-sf="${i}" ${f.r?"data-r":""}><label class="cons"><input type="checkbox" name="${f.k}" ${f.r?"data-req":""}><span>${f.l}${f.r?' <span class="rq">*</span>':""}</span></label><div class="em">${f.m||""}</div></div>`;
  const lab=`<label class="lb" for="${f.k}">${f.l}${f.r?' <span class="rq">*</span>':""}${f.h?`<span class="hint">${f.h}</span>`:""}</label>`;let c;
  switch(f.t){
   case"select":c=`<select id="${f.k}" name="${f.k}"><option value="">Select…</option>${f.o.map(o=>`<option>${o}</option>`).join("")}</select>`;break;
   case"area":c=`<textarea id="${f.k}" name="${f.k}"></textarea>`;break;
   case"radio":c=`<div class="opts">${f.o.map(o=>`<label class="opt"><input type="radio" name="${f.k}" value="${o}"><span>${o}</span></label>`).join("")}</div>`;break;
   case"file":c=`<div class="upl" data-max="${f.max}" data-img="${f.img||""}" data-multi="${f.multi||""}"><b>Click to upload</b> or drag &amp; drop${f.multi?" (multiple files)":""}<input type="file" name="${f.k}" id="${f.k}" accept="${f.acc}" ${f.multi?"multiple":""}><div class="fl"></div></div>`;break;
   default:c=`<input type="${f.t}" id="${f.k}" name="${f.k}" ${f.v?`value="${f.v}"`:""} ${f.yr?'min="1950" max="2035"':""} ${f.t==="tel"?'inputmode="tel"':""}>`}
  return`<div class="fld ${f.w?"full":""}" data-sf="${i}" ${f.r?"data-r":""}>${lab}${c}<div class="em"></div></div>`}
$("#nf").innerHTML=STEPS.map((s,i)=>`<section class="step ${i?"":"on"}" data-i="${i}"><h3>${s.n}</h3><p class="sub">${s.d}</p>
 ${s.skip?`<div class="nonote" data-skipnote style="display:none">✓ Not required for self-nomination.</div>`:""}<div class="fgrid">${s.f.map(field).join("")}</div>
 ${i===STEPS.length-1?`<div class="review"><b>Please carefully review all information and supporting documents before submitting the nomination.</b> Incomplete, misleading or unverifiable submissions may not be considered.</div>`:""}
 <div class="nav">${i?`<button type="button" class="btn o" data-prev>← Back</button>`:"<span></span>"}${i<STEPS.length-1?`<button type="button" class="btn m" data-next>Save &amp; Continue →</button>`:`<button type="submit" class="btn m">SUBMIT AWARD NOMINATION</button>`}</div></section>`).join("");
$("#sl").innerHTML=STEPS.map((s,i)=>`<li data-g="${i}"><b>${i+1}</b>${s.n}</li>`).join("");

let cur=0;
const skipped=i=>STEPS[i].skip&&STEPS[i].skip();
const visSteps=()=>STEPS.map((_,i)=>i).filter(i=>!skipped(i));
function applyConds(){
  $$("[data-sf]").forEach(el=>{const fn=showFns[+el.dataset.sf];const on=fn?!!fn():true;el.style.display=on?"":"none";el.dataset.off=on?"":"1";el.querySelectorAll("input,select,textarea").forEach(x=>x.disabled=!on)});
  $$("[data-skipnote]").forEach(n=>n.style.display="none")}
function refresh(){applyConds();const vs=visSteps();
  $$("#sl li").forEach((li,j)=>{li.classList.toggle("skip",skipped(j));li.classList.toggle("on",j===cur);li.classList.toggle("done",vs.indexOf(j)<vs.indexOf(cur)&&!skipped(j))});
  const pos=vs.indexOf(cur);$("#pb").style.width=(pos/vs.length*100)+"%";$("#pct").textContent=`Step ${pos+1} of ${vs.length}`}
function go(i,sc=true){cur=i;$$(".step").forEach((s,j)=>s.classList.toggle("on",j===i));refresh();if(sc)$(".formcard").scrollIntoView({behavior:"smooth",block:"start"})}
function next(){const vs=visSteps();return vs[vs.indexOf(cur)+1]}
function prev(){const vs=visSteps();return vs[vs.indexOf(cur)-1]}
$("#nf").addEventListener("click",e=>{if(e.target.closest("[data-next]")&&validate(cur))go(next());if(e.target.closest("[data-prev]"))go(prev())});
$("#sl").onclick=e=>{const li=e.target.closest("li.done");if(li)go(+li.dataset.g)};
$("#nf").addEventListener("change",()=>{refresh();save()});$("#nf").addEventListener("input",e=>{e.target.closest(".fld")?.classList.remove("err");save()});

/* validation */
const rx={email:v=>/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(v),tel:v=>(d=>/^[6-9]\d{9}$/.test(d.length===12&&d.startsWith("91")?d.slice(2):d.length===11&&d[0]==="0"?d.slice(1):d))(v.replace(/\D/g,"")),url:v=>/^https?:\/\/\S+\.\S+/.test(v)};
function setErr(b,m){b.classList.toggle("err",!!m);const em=b.querySelector(".em");if(em&&m)em.textContent=m}
function validate(i){let ok=true,first=null;
  $$(`.step[data-i="${i}"] .fld`).forEach(b=>{if(b.dataset.off){setErr(b,"");return}
    const el=b.querySelector("input,select,textarea");let m="";
    if(b.querySelector(".cons")){if(el.hasAttribute("data-req")&&!el.checked)m=b.querySelector(".em").textContent||"Required"}
    else if(b.hasAttribute("data-r")){
      if(el.type==="radio"){if(!b.querySelector(":checked"))m="Please select an option"}
      else if(el.type==="file"){if(!el.files.length)m="Please upload this file"}
      else if(!el.value.trim())m="This field is required"}
    if(!m&&el&&el.value&&el.type!=="file"){
      if(el.type==="email"&&!rx.email(el.value))m="Enter a valid email address";
      if(el.type==="tel"&&!rx.tel(el.value))m="Enter a valid 10-digit mobile number";
      if(el.type==="url"&&!rx.url(el.value))m="Enter a full link starting with https://";
      if(el.type==="date"&&new Date(el.value)>new Date())m="Date cannot be in the future";
      if(el.type==="number"&&(el.value<1950||el.value>2035))m="Enter a valid year";
      if(el.name==="nPin"&&$("#nCountry").value.trim().toLowerCase()==="india"&&!/^\d{6}$/.test(el.value))m="Enter a valid 6-digit PIN code"}
    setErr(b,m);if(m){ok=false;first=first||b}});
  if(first)first.scrollIntoView({behavior:"smooth",block:"center"});return ok}

/* uploads (single + multiple) */
const files={};
$$(".upl").forEach(u=>{const inp=u.querySelector("input"),list=u.querySelector(".fl"),max=+u.dataset.max*1048576,multi=!!u.dataset.multi,key=inp.name;files[key]=[];
  const okType=f=>new RegExp("\\.("+inp.accept.replace(/\./g,"").replace(/,/g,"|").replace(/image\/jpeg\|image\/png/,"jpe?g|png")+")$","i").test(f.name);
  const sync=()=>{const dt=new DataTransfer();files[key].forEach(f=>dt.items.add(f));inp.files=dt.files;
    list.innerHTML=files[key].map((f,i)=>`<span>✓ ${esc(f.name)} <button type="button" data-rm="${i}" aria-label="Remove">×</button></span>`).join("");
    u.querySelector("img")?.remove();if(u.dataset.img&&files[key][0]){const im=new Image();im.src=URL.createObjectURL(files[key][0]);u.appendChild(im)}};
  const add=fs=>{const box=u.closest(".fld");let bad="";
    [...fs].forEach(f=>{if(f.size>max)bad=`${f.name} is larger than ${u.dataset.max} MB`;else if(!okType(f))bad=`${f.name}: file type not allowed`;else if(multi){if(files[key].length<10)files[key].push(f);else bad="Maximum 10 files allowed"}else files[key]=[f]});
    setErr(box,bad);sync()};
  u.onclick=e=>{if(e.target===inp||e.target.closest("[data-rm]"))return;inp.click()};
  inp.onchange=()=>{const fs=[...inp.files];add(fs)};
  list.onclick=e=>{const b=e.target.closest("[data-rm]");if(b){files[key].splice(+b.dataset.rm,1);sync()}};
  ["dragover","dragenter"].forEach(ev=>u.addEventListener(ev,e=>{e.preventDefault();u.classList.add("over")}));
  ["dragleave","drop"].forEach(ev=>u.addEventListener(ev,e=>{e.preventDefault();u.classList.remove("over")}));
  u.addEventListener("drop",e=>add(e.dataTransfer.files))});

/* draft autosave (text only) */
const KEY="gahsc_nomination_draft";
function save(){try{const d={};new FormData($("#nf")).forEach((v,k)=>{if(typeof v==="string"&&!/^(decN|decS|terms|priv|nConsent)$/.test(k))(d[k]=d[k]||[]).push(v)});localStorage.setItem(KEY,JSON.stringify(d))}catch(e){}}
function restore(){try{const d=JSON.parse(localStorage.getItem(KEY)||"{}");Object.entries(d).forEach(([k,vals])=>{const els=$$(`[name="${k}"]`);if(!els.length||els[0].type==="file")return;if(els[0].type==="radio"||els[0].type==="checkbox")els.forEach(x=>x.checked=vals.includes(x.value));else els[0].value=vals[0]})}catch(e){}}
restore();

/* pre-select award from ?award=slug */
const slug=s=>s.toLowerCase().replace(/&/g,"and").replace(/[^a-z0-9]+/g,"-").replace(/^-|-$/g,"");
const qa=new URLSearchParams(location.search).get("award");
if(qa){const m=AWARDS.find(a=>slug(qa).startsWith(slug(a)));if(m){$("#award").value=m;$("#chosen").classList.add("show");$("#chosenName").textContent=m+(m.includes("Recognition")?"":" Award");setTimeout(()=>$("#nominate").scrollIntoView(),150)}}
refresh();

/* submit */
const CSRF="{{ csrf_token() }}";
$("#nf").onsubmit=async e=>{e.preventDefault();
  for(const i of visSteps()){if(!validate(i)){go(i);setTimeout(()=>validate(i),60);return}}
  const fd=new FormData($("#nf"));
  try{
    const r=await fetch("{{ route('save-membership-form','award-nomination') }}",{method:"POST",headers:{"X-CSRF-TOKEN":CSRF,"Accept":"application/json"},body:fd});
    const res=await r.json().catch(()=>({}));
    if(!r.ok){const errs=res.errors?Object.values(res.errors).flat():[];throw new Error(errs.length?errs.join(" "):(res.message||"Submission failed."))}
    done(res.reference);
  }catch(err){alert("Submission failed. "+(err.message||"Please check your connection and try again."));}
};
function done(no){try{localStorage.removeItem(KEY)}catch(e){}$("#refno").textContent=no;$("#nf").style.display="none";$("#chosen").style.display="none";$("#ok").style.display="block";$(".side").style.display="none";$(".shell").style.gridTemplateColumns="1fr";$(".formcard").scrollIntoView({behavior:"smooth"})}

$$(".q button").forEach(b=>b.onclick=()=>{const q=b.parentElement,a=q.querySelector(".a"),o=q.classList.toggle("open");a.style.maxHeight=o?a.scrollHeight+"px":0;b.setAttribute("aria-expanded",o)});
const io=new IntersectionObserver(es=>es.forEach(x=>{if(x.isIntersecting){x.target.classList.add("in");io.unobserve(x.target)}}),{threshold:.08});
$$(".rv").forEach((el,i)=>{el.style.transitionDelay=(i%3)*80+"ms";io.observe(el)});
</script>

<x-whatsapp-button />
</body>
</html>
