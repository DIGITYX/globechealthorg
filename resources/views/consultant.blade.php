<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="csrf-token" content="{{ csrf_token() }}">
<title>Consultant | {{ org_name('Globe Allied Healthcare Skill Council') }}</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="/lib/fonts/fonts.css" rel="stylesheet">
<link rel="stylesheet" href="{{ asset('assets/css/consultant.css') }}">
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
  <a class="back" href="{{ url('/') }}">&larr; Back to Website</a>
</div></div>

<header class="hero">
  <div class="blob b1"></div><div class="blob b2"></div><div class="ribbon"><i></i><i></i></div>
  <div class="wrap">
    <span class="trophy" aria-hidden="true">🤝</span>
    <span class="tag">{{ $sec('hero','subtitle') }}</span>
    <h1>{!! $sec('hero','title') !!}</h1>
    <p>{{ $sec('hero','body') }}</p>
    <div class="acts"><a class="btn p" href="#join">Apply as a Consultant</a><a class="btn g" href="#process">How It Works</a></div>
    <div class="motto">@foreach($items('motto') as $word)<span>{{ $word['title'] }}</span>@endforeach</div>
  </div>
  <svg class="w" viewBox="0 0 1440 70" preserveAspectRatio="none"><path fill="#fffdee" d="M0 70V35C240 0 480 0 720 26s480 36 720 0v44z"/></svg>
</header>

<section class="s" style="padding-top:30px"><div class="wrap">
  <div class="bnote rv" style="text-align:center;margin:0 auto 40px;max-width:860px"><b>Important:</b> Submission of a Consultant Application does not guarantee appointment, consultancy work, payment, project allocation or any specific engagement.</div>
  <div class="split">
    <div class="rv"><span class="eyebrow">About</span><h2 class="t">Consultant Engagement</h2>
      <p class="lead" style="margin-bottom:14px">Engagement is based on expertise, qualification, experience, suitability, programme requirements and organisational approval. Who can apply:</p>
      <ul class="chips" style="justify-content:flex-start" data-list="Experienced professionals|Healthcare professionals|Allied healthcare professionals|Faculty members|Educators|Trainers|Researchers|Industry experts|Subject Matter Experts|Entrepreneurs|Technology professionals|Management professionals|Career professionals|Retired professionals|Other qualified experts"></ul></div>
    <div class="card rv"><span class="eyebrow">Consultancy May Include</span><h3>Depending on the requirement</h3>
      <ul class="chk two" data-list="Academic consultancy|Healthcare-related educational consultancy|Allied healthcare consultancy|Skill-development consultancy|Training &amp; capacity development|Career guidance|Curriculum &amp; academic support|Research support|Industry interaction|Professional development|Digital &amp; technology consultancy|Marketing &amp; communication|International education/career guidance|Quality &amp; process improvement"></ul></div>
  </div>
</div></section>

<section class="s alt" id="cats"><div class="wrap">
  <div class="center rv"><span class="eyebrow">Consultant Categories</span><h2 class="t">Find Where You Fit</h2><p class="lead">Tap a category to select it in the application form.</p></div>
  <div class="grid g4" id="catg" style="margin-top:30px"></div>
</div></section>

<section class="s" id="process"><div class="wrap">
  <div class="center rv"><span class="eyebrow">Application Process</span><h2 class="t">Eight Simple Steps</h2><p class="lead">From online application to consultant onboarding.</p></div>
  <div class="qs rv" id="qs"></div>
</div></section>

<section class="s alt" id="join"><div class="wrap">
  <div class="center rv" style="margin-bottom:26px"><span class="eyebrow">Consultant Application</span><h2 class="t">Apply Online</h2>
    <p class="lead">Fields marked <span style="color:#d33">*</span> are required. Progress is saved on this device (files are not saved).</p></div>
  <div class="shell">
    <aside class="side"><h4>Your Progress</h4><div class="pbar"><i id="pb"></i></div><div class="pct" id="pct"></div><ul class="sl" id="sl"></ul></aside>
    <div class="formcard" id="fc">
      <div class="chosen" id="chosen">Selected category: <b id="chv"></b></div>
      <form id="nf" novalidate></form>
      <div class="ok" id="ok">
        <div class="tick"><svg viewBox="0 0 24 24"><path d="M5 13l4 4L19 7"/></svg></div>
        <h3>Consultant Application Submitted Successfully</h3>
        <p>Thank you for applying to join the {{ org_short('GAHSC') }} Consultant Network. Your application has been successfully received.</p>
        <div class="ref">Consultant Application Reference<b id="refno">—</b></div>
        <p>Your profile may be reviewed against current or future consultancy requirements. If your expertise matches a suitable requirement, {{ org_short('GAHSC') }} may contact you. Submission does not guarantee consultant appointment or assignment.</p>
        <button class="btn o" type="button" onclick="window.print()" data-allow-print>Print Acknowledgement</button>
      </div>
    </div>
  </div>
</div></section>

<section class="s" id="assign"><div class="wrap">
  <div class="center rv"><span class="eyebrow">Consultancy Assignment Process</span><h2 class="t">From Requirement to Review</h2>
    <div class="formula"><span>Qualification</span><i>+</i><span>Experience</span><i>+</i><span>Expertise</span><i>+</i><span>Suitability</span><i>+</i><span>Availability</span><i>+</i><span>Assignment Requirement</span></div>
    <p class="lead">Approval to join the Consultant Network does not necessarily mean an immediate assignment.</p></div>
  <div class="tl rv" id="tl"></div>
</div></section>

<section class="s alt" id="terms"><div class="wrap">
  <div class="center rv"><span class="eyebrow">Terms &amp; Responsible Conduct</span><h2 class="t">Engage Professionally</h2></div>
  <div class="grid g3" id="trm" style="margin-top:28px"></div>
</div></section>

<section class="s" id="faq"><div class="wrap">
  <div class="center rv"><span class="eyebrow">FAQ</span><h2 class="t">Frequently Asked Questions</h2></div>
  <div style="margin-top:28px" id="faqs"></div>
</div></section>

<section class="s alt"><div class="wrap">
  <div class="cta rv"><span class="eyebrow" style="position:relative">Become a {{ org_short('GAHSC') }} Consultant</span>
    <div class="slogan"><span>Your Expertise Can Create Value.</span><span>Your Experience Can Guide Learners.</span><span>Your Knowledge Can Build Careers.</span></div>
    <p>{{ $sec('cta','body') }}</p>
    <div class="acts"><a class="btn p" href="#join">APPLY AS A CONSULTANT</a><a class="btn g" href="https://globechealth.ac.in/member-login">MEMBERSHIP</a><a class="btn g" href="#contact">CONTACT US</a></div></div>
  <div class="notice rv" style="margin-top:34px"><h3>⚠ Important Notice</h3>
    <p>Submission of a Consultant Application or inclusion in a consultant database does not guarantee appointment, consultancy assignment, employment, payment, contract, professional recognition or any particular opportunity.</p>
    <p>All consultancy activities are subject to qualification, experience, suitability, availability, assignment requirements and applicable professional, legal and regulatory requirements. For regulated professions, consultants must independently maintain all required licences, registrations and permissions.</p></div>
</div></section>

<section class="s" id="contact"><div class="wrap">
  <div class="center rv"><span class="eyebrow">Contact Us</span><h2 class="t">{{ org_name('Globe Allied Healthcare Skill Council') }} ({{ org_short('GAHSC') }})</h2></div>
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
const ENDPOINT="{{ route('save-membership-form','consultant') }}";
const YN=L("Yes|No"),DOC=".pdf,.jpg,.jpeg,.png,.doc,.docx";
const CATS=[["🎓","Academic Consultant","Relevant academic knowledge and experience."],["🩺","Healthcare Consultant","Appropriately qualified healthcare professionals."],["🧪","Allied Healthcare Consultant","Relevant allied healthcare expertise."],["🛠️","Skill Development Consultant","Vocational education, training and skill development."],["🧑‍🏫","Training Consultant","Experienced trainers and professional educators."],["🧭","Career Consultant","Career guidance and counselling experience."],["🔬","Research Consultant","Researchers and subject experts."],["🏭","Industry Consultant","Experienced industry professionals."],["💻","Digital & Technology Consultant","IT, software, digital and technology experts."],["📣","Marketing & Communication Consultant","Marketing, branding, communication, digital media."],["🌍","International Education & Career Consultant","International education or career experience."],["🗂️","Management / Operations Consultant","Organisational systems, administration, operations."],["📚","Subject Matter Expert","Specialised expertise in a subject or domain."],["⭐","Other Specialist Consultant","Expertise outside the above categories."]];
const PROC=[["Apply Online","Complete the Consultant Application Form."],["Profile Review","{{ org_short('GAHSC') }} reviews your qualifications, experience and expertise."],["Document Verification","Supporting documents requested or verified where necessary."],["Expertise Assessment","Profile assessed against available requirements."],["Discussion / Interview","Online or offline discussion where appropriate."],["Selection","Shortlisted for specific consultancy requirements."],["Engagement Terms","Scope, duration and commercial terms communicated separately."],["Onboarding","Approved consultants receive onboarding information."]];
const TL=[["Requirement Identified","A consultancy requirement is identified."],["Expertise Matching","Suitable consultant profiles are reviewed."],["Shortlisting","One or more consultants may be shortlisted."],["Discussion","Scope and requirements are discussed."],["Commercial Terms","Fees and payment terms agreed where applicable."],["Engagement Documentation","Appropriate agreement documentation may be executed."],["Assignment","Consultant performs the agreed responsibilities."],["Completion & Review","Completion and feedback may be recorded."]];
const TRM=[["💰","Professional Fees","Fees may depend on:",L("Expertise|Experience|Assignment scope|Duration|Complexity|Deliverables|Mode of engagement"),"Fees are mutually agreed before a paid assignment begins."],
["📝","Scope of Assignment","Every assignment should ideally define:",L("Objective & scope of work|Deliverables & timeline|Responsibilities & reporting|Professional fees & payment terms|Confidentiality & IP|Termination provisions"),""],
["🤝","Code of Conduct","Consultants should:",L("Provide accurate information|Maintain professional integrity|Respect confidentiality|Avoid conflicts of interest|Deliver agreed responsibilities|Respect intellectual property|Follow applicable laws"),""],
["🔒","Confidentiality","Consultants should not:",L("Share confidential documents|Disclose personal information|Use confidential data for personal purposes|Share passwords or system access|Publish confidential project information"),"A separate confidentiality agreement may be used where required.",1],
["©️","Intellectual Property","Assignments may involve:",L("Reports|Training materials|Curriculum inputs|Research|Designs|Software|Presentations|Digital assets"),"Ownership and permitted use are defined in the engagement agreement."],
["⚖️","Licensing & Employment","Please note:",L("{{ org_short('GAHSC') }} approval does not replace statutory registration or licence|Consultant ID is not a government registration|Joining the network does not create employment|Engagement may be project, advisory, contractual or part-time"),"Consultants remain responsible for maintaining all required registrations."],
["🌐","International Consultancy","Additional requirements may apply:",L("Country-specific regulations|Professional licensing|Tax requirements|Immigration requirements|Contract & data protection|Cross-border payments"),"Consultants must meet requirements applicable to their jurisdiction."],
["⚠️","Conflict of Interest","Disclose any material conflict, such as:",L("Competing assignments|Financial interests|Existing contractual restrictions|Personal interests|Relationships affecting impartiality"),""],
["🚫","Suspension / Removal","Status may be reviewed or suspended for:",L("False information|Forged documents|Serious misconduct|Confidentiality breach|Conflict of interest|Unauthorised representation|Repeated failure to meet responsibilities|Fraudulent activity"),"",1]];
const FAQ=@json($faqPairs);
/* static render */
$$("[data-list]").forEach(u=>u.innerHTML=L(u.dataset.list).map(x=>`<li>${x}</li>`).join(""));
$("#catg").innerHTML=CATS.map((c,i)=>`<button type="button" class="card area bar4 rv" data-c="${i}" style="text-align:left;border:0;font:inherit;cursor:pointer"><div class="ico">${c[0]}</div><h3>${c[1]}</h3><p>${c[2]}</p></button>`).join("");
$("#qs").innerHTML=PROC.map(p=>`<div class="qi"><b>${p[0]}</b>${p[1]}</div>`).join("");
$("#tl").innerHTML=TL.map(p=>`<div class="ts"><b>${p[0]}</b><p>${p[1]}</p></div>`).join("");
$("#trm").innerHTML=TRM.map(c=>`<div class="card rv"><div class="ico">${c[0]}</div><h3>${c[1]}</h3><p style="margin-bottom:8px">${c[2]}</p><ul class="chk ${c[5]?"x":""}">${c[3].map(x=>`<li>${x}</li>`).join("")}</ul>${c[4]?`<div class="bnote">${c[4]}</div>`:""}</div>`).join("");
$("#faqs").innerHTML=FAQ.map(q=>`<div class="q rv"><button type="button">${q[0]}</button><div class="a"><p>${q[1]}</p></div></div>`).join("");
$("#faqs").onclick=e=>{const b=e.target.closest("button");if(!b)return;const q=b.parentNode,a=$(".a",q),o=q.classList.toggle("open");a.style.maxHeight=o?a.scrollHeight+"px":0};
/* ===== form config: {k,l,t,r,w,o,h,s(cond "key=Yes"),multi,acc} ===== */
const ref=n=>["Name","Organisation","Designation","Relationship","Email","Mobile"].map((l,i)=>({k:`r${n}_${l.toLowerCase()}`,l,t:i==4?"email":i==5?"tel":"text"}));
const AREAS=L("Academic Consultancy|Healthcare|Allied Healthcare|Skill Development|Training|Curriculum / Academic Support|Career Guidance|Research|Innovation|Industry Connect|Entrepreneurship|Digital / Technology|Software / IT|Digital Marketing|Marketing & Communication|Management / Operations|Quality & Process Improvement|International Education|International Career|Professional Development|Other");
const ST=[
{n:"Applicant",h:"Tell us who you are.",f:[{sec:"Applicant Type"},
{k:"category",l:"Consultant Category",t:"select",r:1,o:CATS.map(c=>c[1])},
{k:"applicant_type",l:"Applicant Type",t:"select",r:1,o:L("Individual Professional|Faculty / Educator|Trainer|Healthcare Professional|Allied Healthcare Professional|Researcher|Industry Expert|Subject Matter Expert|Entrepreneur|Technology Professional|Management Professional|Existing {{ org_short('GAHSC') }} Member|Other")},
{sec:"Personal Information"},{k:"full_name",l:"Full Name",t:"text",r:1},{k:"dob",l:"Date of Birth",t:"date"},
{k:"gender",l:"Gender",t:"radio",w:1,o:L("Male|Female|Other|Prefer not to say")},
{k:"photo",l:"Profile Photograph",h:"JPG or PNG, max 5 MB",t:"file",acc:"image/*",w:1,img:1}]},
{n:"Contact",h:"How can we reach you?",f:[
{k:"mobile",l:"Mobile Number",t:"tel",r:1},{k:"whatsapp",l:"WhatsApp Number",t:"tel"},{k:"email",l:"Email Address",t:"email",r:1},{k:"alt_email",l:"Alternate Email",t:"email"},
{k:"address",l:"Address",t:"area",r:1,w:1},{k:"city",l:"City",t:"text",r:1},{k:"district",l:"District",t:"text"},{k:"state",l:"State",t:"text",r:1},{k:"country",l:"Country",t:"text",r:1},{k:"pin",l:"PIN / ZIP Code",t:"text",r:1}]},
{n:"Education",h:"Membership and qualifications.",f:[{sec:"Membership Information"},
{k:"member",l:"Are you a {{ org_short('GAHSC') }} Member?",h:"Membership is not mandatory unless a specific opportunity requires it.",t:"radio",w:1,o:YN},
{k:"member_no",l:"Membership Number",t:"text",s:"member=Yes"},{k:"member_cat",l:"Membership Category",t:"text",s:"member=Yes"},
{sec:"Educational Qualifications"},
{k:"qual",l:"Highest Educational Qualification",t:"select",r:1,o:L("Class 10|Class 12|Diploma|Undergraduate|Postgraduate|Doctoral|Professional Qualification|Other")},
{k:"degree",l:"Degree / Diploma / Qualification Name",t:"text",r:1},{k:"spec",l:"Specialisation",t:"text",r:1},{k:"inst",l:"Institution / University",t:"text",r:1},{k:"year",l:"Year of Completion",t:"year",r:1},
{k:"extra_q",l:"Additional Qualifications",t:"area",w:1}]},
{n:"Professional",h:"Your current professional profile.",f:[
{k:"profession",l:"Profession / Occupation",t:"text",r:1},{k:"org",l:"Current Organisation",t:"text"},{k:"desig",l:"Designation",t:"text"},
{k:"exp",l:"Total Professional Experience",t:"select",r:1,o:L("Fresher|1–3 Years|3–5 Years|5–10 Years|10–15 Years|15–20 Years|20+ Years")},
{k:"prof_spec",l:"Professional Specialisation",t:"text",r:1,w:1},{k:"role",l:"Current Professional Role",t:"area",w:1},
{sec:"Professional Registration"},
{k:"reg",l:"Do you hold a professional registration / licence?",h:"Collected only where relevant to the consultancy role.",t:"radio",w:1,o:L("Yes|No|Not Applicable")},
{k:"reg_no",l:"Registration Number",t:"text",s:"reg=Yes"},{k:"reg_auth",l:"Registration Authority",t:"text",s:"reg=Yes"},{k:"reg_valid",l:"Registration Validity",t:"date",s:"reg=Yes"},
{k:"reg_doc",l:"Registration Document",h:"PDF or image, max 5 MB",t:"file",acc:DOC,s:"reg=Yes"}]},
{n:"Expertise",h:"What you are expert in.",f:[
{k:"areas",l:"Consultancy Areas",h:"Select all that apply",t:"check",r:1,w:1,o:AREAS},
{k:"primary",l:"Primary Area of Expertise",t:"text",r:1},{k:"secondary",l:"Secondary Areas of Expertise",t:"text"},
{k:"skills",l:"Key Skills",t:"area",r:1,w:1},{k:"domain",l:"Subject / Domain Expertise",t:"area",w:1},
{k:"summary",l:"Professional Profile Summary",h:"Briefly describe your background, expertise, experience and the consultancy contribution you can provide.",t:"area",r:1,w:1}]},
{n:"Experience",h:"Experience, teaching, research and links.",f:[
{k:"rel_exp",l:"Total Years of Relevant Experience",t:"select",r:1,o:L("0–1|1–3|3–5|5–10|10–15|15–20|20+")},{k:"prev_orgs",l:"Previous Organisations",t:"text"},
{k:"resp",l:"Major Professional Responsibilities",t:"area",w:1},{k:"ach",l:"Major Achievements",t:"area",w:1},{k:"cons_exp",l:"Consultancy Experience",t:"area",w:1},
{sec:"Training & Teaching"},{k:"train",l:"Have you provided training / teaching previously?",t:"radio",w:1,o:YN},
{k:"train_exp",l:"Training / Teaching Experience",t:"area",w:1,s:"train=Yes"},{k:"train_topics",l:"Subjects / Topics Delivered",t:"text",s:"train=Yes"},{k:"learners",l:"Approx. Learners / Participants Reached",t:"text",s:"train=Yes"},
{sec:"Research & Publications"},{k:"research",l:"Research Experience",t:"radio",w:1,o:YN},
{k:"res_det",l:"Research Details",t:"area",w:1,s:"research=Yes"},{k:"pubs",l:"Publications",t:"area",w:1,s:"research=Yes"},{k:"res_link",l:"Research / Publication Link",t:"url",w:1,s:"research=Yes"},
{sec:"Portfolio & Professional Links"},
{k:"linkedin",l:"LinkedIn Profile",t:"url"},{k:"website",l:"Professional Website",t:"url"},{k:"portfolio",l:"Portfolio",t:"url"},{k:"other_link",l:"Other Professional Profile",t:"url"}]},
{n:"Preferences",h:"Engagement, availability and fees.",f:[{sec:"Engagement Preference"},
{k:"engage",l:"Preferred Engagement Type",t:"check",w:1,o:L("Project-Based|Short-Term|Long-Term|Part-Time|Full-Time, where applicable|Advisory|Training Assignment|Academic Assignment|Research Assignment|Remote|Offline|Hybrid")},
{sec:"Availability"},{k:"avail",l:"Availability",t:"check",w:1,o:L("Weekdays|Weekends|Both|Flexible")},{k:"time",l:"Preferred Time",t:"check",w:1,o:L("Morning|Afternoon|Evening|Flexible")},
{k:"mode",l:"Preferred Mode",t:"check",w:1,o:L("Online|Offline|Hybrid|Any")},{k:"pref_loc",l:"Preferred Location",t:"text",w:1},
{sec:"Expected Consultancy Scope"},{k:"work",l:"Type of consultancy work you are interested in",t:"area",w:1},{k:"value",l:"What value can you bring to {{ org_short('GAHSC') }}?",t:"area",w:1},
{k:"proj_type",l:"Preferred Project / Assignment Type",t:"area",w:1},{k:"addl",l:"Additional Information",t:"area",w:1},
{sec:"Professional Fees / Commercial Terms"},
{k:"model",l:"Preferred Engagement Model",t:"select",o:L("Per Project|Per Session|Per Day|Monthly|Contract-Based|Negotiable|To Be Discussed")},{k:"fee",l:"Expected Professional Fee (optional)",t:"text"},
{k:"fee_rem",l:"Fee / Commercial Remarks",h:"Fees are discussed and agreed separately based on scope, duration and expertise.",t:"area",w:1}]},
{n:"Documents",h:"Supporting documents and references.",f:[{sec:"Supporting Documents"},
{k:"d_cv",l:"Updated CV / Resume",h:"PDF/DOC, max 5 MB",t:"file",r:1,acc:DOC,w:1},
{k:"d_id",l:"Identity Proof (where required)",t:"file",acc:DOC},{k:"d_edu",l:"Educational Qualification",t:"file",acc:DOC},{k:"d_prof",l:"Professional Qualification",t:"file",acc:DOC},{k:"d_exp",l:"Experience Certificate",t:"file",acc:DOC},
{k:"d_train",l:"Training Certificate",t:"file",acc:DOC},{k:"d_res",l:"Research / Publication Evidence",t:"file",acc:DOC},{k:"d_port",l:"Portfolio",t:"file",acc:DOC+",.zip"},
{k:"d_oth",l:"Other Supporting Documents",h:"Only documents relevant to the proposed consultancy",t:"file",multi:1,acc:DOC+",.zip",w:1},
{sec:"Professional Reference 1"},...ref(1),{sec:"Professional Reference 2"},...ref(2)]},
{n:"Declaration",h:"Review and declare.",f:[{rev:1},
{k:"dc1",t:"consent",r:1,w:1,l:"I declare that the information provided in this application is true, accurate and complete to the best of my knowledge."},
{k:"dc2",t:"consent",r:1,w:1,l:"I confirm that the documents and professional information submitted by me are genuine."},
{k:"dc3",t:"consent",r:1,w:1,l:"I authorise {{ org_short('GAHSC') }} to review and, where appropriate, verify the information submitted for consultancy consideration."},
{k:"dc4",t:"consent",r:1,w:1,l:"I agree to comply with applicable {{ org_short('GAHSC') }} policies, professional standards, confidentiality requirements and assignment-specific instructions."},
{k:"dc5",t:"consent",r:1,w:1,l:"I understand that I remain responsible for complying with all applicable professional, statutory, regulatory and legal requirements relevant to my field."},
{k:"dc6",t:"consent",r:1,w:1,l:"I acknowledge the applicable privacy and data-handling provisions."}]}];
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
ST.splice(ST.length - 1, 0, {n:"Fee &amp; Payment",h:"A fee applies to this application. Pay it first, then enter the details below.",f:[
 {sec:@json($payHtml)},
 {k:"payment_mode",l:"How did you pay?",t:"select",r:1,o:["UPI / QR","Bank transfer"]},
 {k:"payment_reference",l:"UPI / Transaction Reference",t:"text",r:1},
 {k:"payment_date",l:"Date Paid",t:"date",r:1},
 {k:"payment_bank",l:"Bank / UPI App Used",t:"text"},
 {k:"payment_screenshot",l:"Payment Screenshot or Receipt",h:"PDF / JPG / PNG, max 5 MB",t:"file",r:1,acc:".pdf,.jpg,.jpeg,.png",max:5,w:1}]});
@endif
const LBL={};ST.forEach(s=>s.f.forEach(f=>f.k&&(LBL[f.k]=f.l)));
/* field renderer */
function field(f){
 if(f.sec)return`<div class="sec">${f.sec}</div>`;
 if(f.rev)return`<div class="full"><div class="review" id="rev"></div></div>`;
 const c=[f.w?"full":"",f.s?"cond":""].join(" "),d=`class="fld ${c}" data-k="${f.k}" data-t="${f.t}" data-r="${f.r?1:0}"${f.s?` data-s="${f.s}"`:""}`;
 const rq=f.r?' <span class="rq">*</span>':"",h=f.h?`<span class="hint">${f.h}</span>`:"",o=f.o||[];
 let i;
 if(f.t=="consent")return`<div ${d}><label class="cons"><input type="checkbox" name="${f.k}" value="Yes"><span>${f.l}${rq}</span></label><div class="em">Required</div></div>`;
 if(f.t=="select")i=`<select name="${f.k}" id="${f.k}"><option value="">Select…</option>${o.map(v=>`<option>${v}</option>`).join("")}</select>`;
 else if(f.t=="area")i=`<textarea name="${f.k}" id="${f.k}"></textarea>`;
 else if(f.t=="radio"||f.t=="check")i=`<div class="opts">${o.map(v=>`<label class="opt"><input type="${f.t=="radio"?"radio":"checkbox"}" name="${f.k}" value="${v}"><span>${v}</span></label>`).join("")}</div>`;
 else if(f.t=="file")i=`<label class="upl"><input type="file" name="${f.k}" accept="${f.acc||""}"${f.multi?" multiple":""}${f.img?' data-img="1"':""}>📎 <b>Click to upload</b> or drag &amp; drop</label><div class="fl"></div>`;
 else i=`<input type="${f.t=="year"?"number":f.t}" name="${f.k}" id="${f.k}"${f.t=="tel"?' inputmode="tel"':""}${f.t=="year"?' min="1950" max="2100"':""}>`;
 const lab=(f.t=="radio"||f.t=="check"||f.t=="file")?`<div class="lb">${f.l}${rq}${h}</div>`:`<label class="lb" for="${f.k}">${f.l}${rq}${h}</label>`;
 return`<div ${d}>${lab}${i}<div class="em">This field is required</div></div>`}
const NF=$("#nf");
NF.innerHTML=ST.map((s,i)=>`<div class="step" data-i="${i}"><h3>${i+1}. ${s.n}</h3><p class="sub">${s.h}</p><div class="fgrid">${s.f.map(field).join("")}</div></div>`).join("")+
`<div class="nav"><button type="button" class="btn o" id="bk">← Back</button><button type="button" class="btn m" id="nx">Next →</button></div>`;
$("#sl").innerHTML=ST.map((s,i)=>`<li data-i="${i}"><b>${i+1}</b>${s.n}</li>`).join("");
/* conditional */
const cond=()=>$$("[data-s]").forEach(e=>{const[k,v]=e.dataset.s.split("="),c=$(`[name=${k}]:checked`);e.classList.toggle("show",!!c&&c.value==v)});
/* validation */
const VAL={email:v=>/^[^@\s]+@[^@\s]+\.[^@\s]+$/.test(v)||"Enter a valid email address",tel:v=>/^[+\d][\d\s()-]{7,16}$/.test(v)||"Enter a valid phone number",url:v=>/^https?:\/\/.+\..+/.test(v)||"Enter a full URL starting with http(s)://",year:v=>(+v>=1950&&+v<=new Date().getFullYear())||"Enter a valid year"};
function chk(e){
 if(e.dataset.s&&!e.classList.contains("show"))return true;
 const t=e.dataset.t,req=e.dataset.r=="1",em=$(".em",e);let ok=true,msg="This field is required";
 if(t=="radio"||t=="check")ok=!req||!!$("input:checked",e);
 else if(t=="consent")ok=!req||$("input",e).checked;
 else if(t=="file"){const fs=[...$("input",e).files];ok=!req||fs.length>0;if(fs.some(f=>f.size>5*1048576)){ok=false;msg="Each file must be 5 MB or smaller"}}
 else{const v=$("input,select,textarea",e).value.trim();if(!v)ok=!req;else if(VAL[t]){const r=VAL[t](v);if(r!==true){ok=false;msg=r}}}
 e.classList.toggle("err",!ok);em.textContent=msg;return ok}
const vstep=i=>{let ok=true,first;$$(".fld",$$(".step")[i]).forEach(e=>{if(!chk(e)){ok=false;first=first||e}});first&&first.scrollIntoView({behavior:"smooth",block:"center"});return ok};
/* navigation */
let cur=0;const done=new Set();
function go(i,scroll=1){cur=Math.max(0,Math.min(ST.length-1,i));
 $$(".step").forEach((s,k)=>s.classList.toggle("on",k==cur));
 $$("#sl li").forEach((li,k)=>{li.classList.toggle("on",k==cur);li.classList.toggle("done",done.has(k)&&k!=cur)});
 const p=Math.round(done.size/ST.length*100);$("#pb").style.width=p+"%";$("#pct").textContent=`Step ${cur+1} of ${ST.length} · ${p}% complete`;
 $("#bk").style.visibility=cur?"visible":"hidden";$("#nx").textContent=cur==ST.length-1?"SUBMIT CONSULTANT APPLICATION":"Next →";
 if(cur==ST.length-1)review();if(scroll)$("#fc").scrollIntoView({behavior:"smooth",block:"start"})}
$("#bk").onclick=()=>go(cur-1);
$("#nx").onclick=()=>{if(!vstep(cur))return;done.add(cur);cur==ST.length-1?submit():go(cur+1)};
$("#sl").onclick=e=>{const li=e.target.closest("li");if(!li)return;const k=+li.dataset.i;if(k<=cur||done.has(k-1))go(k)};
NF.addEventListener("input",e=>{e.target.closest(".fld")?.classList.remove("err");cond();sched()});
NF.addEventListener("change",e=>{cond();sched();const u=e.target.closest(".upl");if(u)files(u)});
/* uploads: list, remove, preview, drag-drop */
function files(u){const inp=$("input",u),box=u.nextElementSibling,fs=[...inp.files];
 box.innerHTML=fs.map((f,i)=>`<span>${f.name} (${Math.round(f.size/1024)} KB)<button type="button" data-i="${i}" aria-label="Remove">✕</button></span>`).join("");
 const old=$("img",u);old&&old.remove();
 if(inp.dataset.img&&fs[0]&&fs[0].type.startsWith("image/")){const im=new Image();im.src=URL.createObjectURL(fs[0]);u.appendChild(im)}
 u.closest(".fld").classList.remove("err")}
NF.addEventListener("click",e=>{const b=e.target.closest(".fl button");if(!b)return;const fld=b.closest(".fld"),inp=$("input",fld),dt=new DataTransfer();
 [...inp.files].forEach((f,i)=>i!=+b.dataset.i&&dt.items.add(f));inp.files=dt.files;files($(".upl",fld))});
["dragover","dragleave","drop"].forEach(ev=>NF.addEventListener(ev,e=>{const u=e.target.closest(".upl");if(!u)return;e.preventDefault();u.classList.toggle("over",ev=="dragover");
 if(ev=="drop"){const inp=$("input",u);inp.files=e.dataTransfer.files;files(u)}}));
/* review + data */
function data(){const d={};$$("#nf input,#nf select,#nf textarea").forEach(i=>{if(i.type=="file"||i.name.startsWith("dc")||i.closest(".cond:not(.show)"))return;
 if(i.type=="radio"||i.type=="checkbox"){if(i.checked)d[i.name]=d[i.name]?d[i.name]+", "+i.value:i.value}else if(i.value.trim())d[i.name]=i.value.trim()});return d}
const esc=s=>String(s).replace(/[&<>]/g,c=>({"&":"&amp;","<":"&lt;",">":"&gt;"}[c]));
function review(){const d=data(),r=Object.entries(d).map(([k,v])=>`<div style="display:flex;gap:10px;padding:4px 0;border-bottom:1px dashed var(--line);flex-wrap:wrap"><b style="min-width:170px;color:var(--maroon)">${LBL[k]||k}</b><span style="word-break:break-word">${esc(v)}</span></div>`).join("");
 $("#rev").innerHTML=`<b style="color:var(--maroon)">Please review your details before submitting</b><div style="max-height:240px;overflow:auto;margin-top:8px">${r}</div>`}
/* draft save/restore */
const KEY="gahsc_consultant_draft";let tm;const sched=()=>{clearTimeout(tm);tm=setTimeout(()=>{try{localStorage.setItem(KEY,JSON.stringify(data()))}catch(e){}},500)};
function setCat(v){const s=$("[name=category]");s.value=v;$("#chv").textContent=v;$("#chosen").classList.add("show")}
(function(){try{const d=JSON.parse(localStorage.getItem(KEY)||"null");if(!d)return;Object.entries(d).forEach(([k,v])=>$$(`[name=${k}]`).forEach(e=>{if(e.type=="radio")e.checked=e.value==v;else if(e.type=="checkbox")e.checked=v.split(", ").includes(e.value);else e.value=v}));if(d.category)setCat(d.category)}catch(e){}})();
/* category cards → preselect */
const AMAP={0:"Academic Consultancy",1:"Healthcare",2:"Allied Healthcare",3:"Skill Development",4:"Training",5:"Career Guidance",6:"Research",7:"Industry Connect",8:"Digital / Technology",9:"Marketing & Communication",10:"International Education",11:"Management / Operations"};
$("#catg").onclick=e=>{const c=e.target.closest("[data-c]");if(!c)return;const i=+c.dataset.c;setCat(CATS[i][1]);
 const a=AMAP[i];a&&$$("[name=areas]").forEach(x=>{if(x.value==a)x.checked=true});sched();go(0,0);$("#join").scrollIntoView({behavior:"smooth"})};
/* submit */
async function submit(){const b=$("#nx");b.disabled=true;b.textContent="Submitting…";
 const fd=new FormData(NF);let id="";
 try{
  const r=await fetch(ENDPOINT,{method:"POST",headers:{"X-CSRF-TOKEN":"{{ csrf_token() }}","Accept":"application/json"},body:fd});
  const res=await r.json().catch(()=>({}));
  if(!r.ok){const errs=res.errors?Object.values(res.errors).flat():[];throw new Error(errs.length?errs.join(" "):(res.message||"Submission failed."))}
  id=res.reference||"";
  try{localStorage.removeItem(KEY)}catch(e){}
  $("#refno").textContent=id;NF.style.display="none";$("#chosen").classList.remove("show");$("#ok").style.display="block";$("#pb").style.width="100%";$("#pct").textContent="Submitted ✓";$("#fc").scrollIntoView({behavior:"smooth"})}
 catch(e){alert("Submission failed. "+(e.message||"Please check your connection and try again."));b.disabled=false;b.textContent="SUBMIT CONSULTANT APPLICATION"}}
/* scroll reveal */
const io="IntersectionObserver"in window?new IntersectionObserver(es=>es.forEach(x=>{if(x.isIntersecting){x.target.classList.add("in");io.unobserve(x.target)}}),{threshold:.1}):null;
$$(".rv").forEach(e=>io?io.observe(e):e.classList.add("in"));
cond();go(0,0);
</script>

<x-whatsapp-button />
</body>
</html>
