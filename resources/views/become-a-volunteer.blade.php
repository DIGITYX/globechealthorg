<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="csrf-token" content="{{ csrf_token() }}">
<title>Become a Volunteer | {{ org_name('Globe Allied Healthcare Skill Council') }}</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="/lib/fonts/fonts.css" rel="stylesheet">
<link rel="stylesheet" href="{{ asset('assets/css/become-a-volunteer.css') }}">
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
  <a class="back" href="{{ route('member-engagement') }}">&larr; Member Engagement</a>
</div></div>

<header class="hero">
  <div class="blob b1"></div><div class="blob b2"></div><div class="ribbon"><i></i><i></i></div>
  <div class="wrap">
    <span class="trophy" aria-hidden="true">🙌</span>
    <span class="tag">{{ $sec('hero','subtitle') }}</span>
    <h1>{!! $sec('hero','title') !!}</h1>
    <p>{{ $sec('hero','body') }}</p>
    <div class="acts"><a class="btn p" href="#apply">Apply as a Volunteer</a><a class="btn g" href="#areas">Explore Volunteer Areas</a></div>
    <div class="motto">@foreach($items('motto') as $word)<span>{{ $word['title'] }}</span>@endforeach</div>
  </div>
  <svg class="w" viewBox="0 0 1440 70" preserveAspectRatio="none"><path fill="#fffdee" d="M0 70V35C240 0 480 0 720 26s480 36 720 0v44z"/></svg>
</header>

<section class="s"><div class="wrap">
  <div class="split">
    <div class="rv"><span class="eyebrow">About Volunteering</span><h2 class="t">Meaningful Participation</h2>
      <p class="lead" style="margin-bottom:14px">{{ org_short('GAHSC') }} volunteering may involve participation in suitable:</p>
      <ul class="chips" style="justify-content:flex-start" data-list="Educational initiatives|Skill-development activities|Healthcare awareness programmes|Community outreach|Social welfare initiatives|Student support|Event support|Awareness campaigns|Digital activities|Administrative support|Knowledge-sharing activities|Professional networking initiatives"></ul>
      <div class="bnote">Volunteer opportunities may vary according to organisational requirements and programme availability.</div></div>
    <div class="rv"><span class="eyebrow">Who Can Volunteer?</span><h2 class="t">Open to Eligible Individuals</h2>
      <p class="lead" style="margin-bottom:14px">Depending on the activity, volunteers may include:</p>
      <ul class="chips" style="justify-content:flex-start" data-list="Students|Members|Professionals|Educators|Trainers|Healthcare professionals|Allied healthcare professionals|Researchers|Consultants|Entrepreneurs|Community contributors|Retired professionals|Other interested individuals"></ul>
      <div class="bnote">Specific activities may have additional eligibility requirements.</div></div>
  </div>
  <div class="center rv" style="margin-top:56px"><span class="eyebrow">Why Volunteer With {{ org_short('GAHSC') }}?</span><h2 class="t">What You Can Gain &amp; Give</h2><p class="lead">Volunteering can provide opportunities to:</p></div>
  <div class="grid g4" id="whyg" style="margin-top:26px"></div>
  <div class="bnote rv" style="text-align:center;margin-top:22px">Volunteer participation does not guarantee employment or paid engagement.</div>
</div></section>

<section class="s alt" id="areas"><div class="wrap">
  <div class="center rv"><span class="eyebrow">Volunteer Areas</span><h2 class="t">Where You Can Make a Difference</h2><p class="lead">Tap an area to see the kinds of activities involved.</p></div>
  <div class="tabs" id="atabs" role="tablist"></div>
  <div class="panel rv" id="apanes"></div>
</div></section>

<section class="s"><div class="wrap">
  <div class="center rv"><span class="eyebrow">Volunteer Categories</span><h2 class="t">Choose Your Volunteer Type</h2><p class="lead">{{ org_short('GAHSC') }} may organise volunteer participation into suitable categories.</p></div>
  <div class="grid g4" id="cats" style="margin-top:28px"></div>
</div></section>

<section class="s alt" id="match"><div class="wrap">
  <div class="center rv"><span class="eyebrow">Volunteer Matching</span><h2 class="t">How Your Skills Fit</h2><p class="lead">{{ org_short('GAHSC') }} may match volunteers according to:</p>
    <div class="formula"><span>Skills</span><i>+</i><span>Interest</span><i>+</i><span>Availability</span><i>+</i><span>Location</span><i>+</i><span>Activity Requirement</span></div></div>
  <div class="mt rv"><div><h3 style="color:var(--maroon);margin-bottom:12px">Pick a skill to see possible engagement</h3><div class="sk" id="sk"></div></div>
    <div class="res" id="res" aria-live="polite"><small>Possible Engagement</small><h3 id="rt">Select a skill</h3><p id="rp">Choose a skill on the left to see how it may be used.</p></div></div>
  <div class="bnote rv" style="margin-top:22px">Participation remains subject to suitability and authorisation.</div>
</div></section>

<section class="s" id="process"><div class="wrap">
  <div class="center rv"><span class="eyebrow">Application Process</span><h2 class="t">From Application to Recognition</h2></div>
  <div class="tl" id="tl"></div>
</div></section>

<section class="s alt" id="apply"><div class="wrap">
  <div class="center rv" style="margin-bottom:26px"><span class="eyebrow">Volunteer Registration</span><h2 class="t">Volunteer Online Application Form</h2>
    <p class="lead">Fields marked <span style="color:#d33">*</span> are required. Your progress is saved on this device while you fill the form (files are not saved).</p></div>
  <div class="shell">
    <aside class="side rv"><h4>Your Progress</h4><div class="pbar"><i id="pb"></i></div><div class="pct" id="pct"></div><ul class="sl" id="sl"></ul></aside>
    <div class="formcard rv" id="fc">
      <form id="nf" novalidate></form>
      <div class="ok" id="ok">
        <div class="tick"><svg viewBox="0 0 24 24"><path d="M5 13l4 4L19 7"/></svg></div>
        <h3>Volunteer Application Submitted Successfully</h3>
        <p>Thank you for your interest in volunteering with {{ org_short('GAHSC') }}. Your application has been successfully received.</p>
        <div class="ref">Volunteer Reference No.<b id="refno">—</b></div>
        <p>Your skills and interests may be reviewed for suitable volunteer opportunities. You may be contacted when a relevant opportunity becomes available.</p>
        <a class="btn m" href="{{ route('member-engagement') }}" style="margin-top:8px">View Member Engagement</a>
      </div>
    </div>
  </div>
</div></section>

<section class="s"><div class="wrap">
  <div class="grid g2">
    <div class="card bar4 rv"><div class="ico">🎒</div><h3>Volunteer Orientation</h3><p style="margin-bottom:6px">Certain activities may require an orientation or briefing covering:</p><ul class="chk two" data-list="Activity objectives|Volunteer responsibilities|Code of conduct|Safety requirements|Confidentiality|Communication procedures|Reporting requirements|Appropriate use of organisational resources|Photography/media guidelines|Escalation procedures"></ul></div>
    <div class="card bar4 rv"><div class="ico">🌍</div><h3>Community &amp; Social Responsibility</h3><p style="margin-bottom:6px">Volunteers may contribute towards initiatives focused on:</p><ul class="chk two" data-list="Education|Skill development|Healthcare awareness|Community development|Social welfare|Youth development|Public awareness|Social responsibility"></ul><div class="bnote">The specific activities available will depend on organisational programmes.</div></div>
  </div>
  <div class="vs" style="margin-top:20px">
    <div class="card rv" style="border-top:5px solid var(--green)"><div class="ico">✅</div><h3>Volunteer Responsibilities</h3><p style="margin-bottom:6px">Volunteers are expected to:</p><ul class="chk" data-list="Be punctual|Follow instructions|Maintain professional conduct|Respect beneficiaries and participants|Protect confidential information|Avoid discrimination or harassment|Use organisational resources responsibly|Avoid unauthorised commitments|Report issues promptly|Complete assigned responsibilities properly"></ul></div>
    <div class="card rv" style="border-top:5px solid #d9534f"><div class="ico">⛔</div><h3>Volunteer Restrictions</h3><p style="margin-bottom:6px">Volunteers should not:</p><ul class="chk x" data-list="Misrepresent themselves as employees or authorised officials|Use the {{ org_short('GAHSC') }} name/logo without permission|Make unauthorised public statements on behalf of {{ org_short('GAHSC') }}|Collect money without written authorisation|Access confidential systems without permission|Share confidential information|Provide regulated healthcare services without appropriate qualification/authorisation|Make promises to beneficiaries or participants on behalf of {{ org_short('GAHSC') }} without approval"></ul></div>
  </div>
</div></section>

<section class="s alt"><div class="wrap">
  <div class="center rv"><span class="eyebrow">Terms &amp; Guidelines</span><h2 class="t">Employment, Certificates &amp; Conduct</h2></div>
  <div class="grid g3" style="margin-top:28px">
    <div class="card bar4 rv"><div class="ico">💼</div><h3>Volunteer &amp; Employment</h3><p style="margin-bottom:6px">Volunteering does not automatically establish an employment relationship, and does not guarantee:</p><ul class="chk x two" data-list="Salary|Stipend|Employment|Internship|Placement|Consultancy|Promotion"></ul><div class="bnote">If a separate paid position becomes available, it will be subject to its own recruitment or engagement process.</div></div>
    <div class="card bar4 rv"><div class="ico">📜</div><h3>Volunteer &amp; Certificate</h3><p style="margin-bottom:6px">Where appropriate, {{ org_short('GAHSC') }} may consider issuing:</p><ul class="chk" data-list="Volunteer Participation Certificate|Appreciation Certificate|Letter of Appreciation|Volunteer Recognition|Special Recognition"></ul><div class="bnote">Issuance depends on the nature and completion of the relevant activity.</div></div>
    <div class="card bar4 rv"><div class="ico">🏆</div><h3>Volunteer Recognition</h3><p style="margin-bottom:6px">Meaningful volunteer contribution may be considered for:</p><ul class="chk" data-list="Volunteer of the Month|Volunteer Excellence Recognition|Community Contribution Recognition|Certificate of Appreciation|Special Volunteer Recognition"></ul><div class="bnote">Such recognition is not automatic and may depend on applicable criteria.</div></div>
    <div class="card bar4 rv"><div class="ico">🔒</div><h3>Privacy &amp; Confidentiality</h3><p style="margin-bottom:6px">Volunteers may receive access to information necessary for their assigned activity. Volunteers must:</p><ul class="chk" data-list="Keep confidential information private|Not share participant information without permission|Not copy or misuse confidential documents|Follow applicable data-handling instructions|Return or delete organisational information when instructed"></ul></div>
    <div class="card bar4 rv"><div class="ico">📸</div><h3>Photography &amp; Media</h3><p>Some activities may involve photographs, videos or other media. Where applicable, separate consent should be obtained for identifiable participant images or public use.</p><div class="bnote">Volunteers should not independently publish organisational or participant photographs without appropriate permission.</div></div>
    <div class="card bar4 rv"><div class="ico">👋</div><h3>Volunteer Withdrawal</h3><p>A volunteer may request withdrawal from an activity by informing the designated coordinator.</p><div class="bnote">Where possible, advance notice should be provided so that alternative arrangements can be made.</div></div>
  </div>
  <div class="card bar4 rv" style="margin-top:20px;border-top-color:#d9534f"><div class="ico">⚠️</div><h3>Suspension / Removal</h3><p style="margin-bottom:6px">Volunteer participation may be suspended or discontinued in cases such as:</p><ul class="chk x two" data-list="Serious misconduct|Repeated violation of instructions|Misrepresentation|Unauthorised use of organisational resources|Confidentiality breach|Harassment|Fraudulent activity|Unlawful activity|Conduct creating significant risk to participants or the organisation"></ul></div>
</div></section>

<section class="s" id="faq"><div class="wrap">
  <div class="center rv"><span class="eyebrow">FAQ</span><h2 class="t">Frequently Asked Questions</h2></div>
  <div style="margin-top:28px" id="faqs"></div>
</div></section>

<section class="s alt"><div class="wrap">
  <div class="cta rv"><h2>{{ $sec('cta','title') }}</h2>
    <p>{{ $sec('cta','body') }}</p>
    <div class="acts"><a class="btn p" href="#apply">APPLY AS A VOLUNTEER</a><a class="btn g" href="{{ route('member-engagement') }}">VIEW MEMBER ENGAGEMENT</a><a class="btn g" href="{{ route('become-a-member') }}">BECOME A MEMBER</a></div></div>
  <div class="notice rv" style="margin-top:34px"><h3>⚠ Important Notice</h3>
    <p>Volunteer opportunities are subject to organisational requirements, programme availability, eligibility, safety considerations and applicable policies.</p>
    <p>Volunteering does not by itself constitute employment, professional appointment, clinical authorisation, statutory registration or professional licensing.</p></div>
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
const WHY=[["🌍","Contribute to society"],["📚","Support educational initiatives"],["🛠️","Develop practical experience"],["🗣️","Improve communication skills"],["🤝","Develop teamwork"],["🧭","Strengthen leadership abilities"],["🔗","Expand professional networks"],["💡","Share knowledge"],["🏘️","Support community activities"],["🎯","Participate in meaningful projects"],["🏢","Gain exposure to organisational activities"],["✨","Contribute according to your skills and interests"]];
const AREAS=[["🎓","Educational Support","Volunteers may assist with suitable:",L("Student support activities|Educational awareness|Learning initiatives|Academic events|Knowledge-sharing programmes"),""],
["🛠️","Skill Development","Possible activities include:",L("Skill-development campaigns|Training support|Workshop assistance|Awareness activities|Learning-resource support"),""],
["🩺","Healthcare Awareness","Where appropriate and legally permissible, volunteers may support:",L("Healthcare awareness|Public education|Health-related awareness campaigns|Community information activities"),"Volunteers must not independently provide regulated healthcare services unless appropriately qualified, authorised and permitted to do so."],
["🌍","Community Outreach","Volunteers may support:",L("Community programmes|Outreach activities|Educational campaigns|Awareness initiatives|Social-support activities"),""],
["🤲","Social Welfare","Possible areas include:",L("Educational support|Community assistance|Social-awareness activities|Support for vulnerable communities|Welfare-oriented initiatives"),""],
["🎪","Event Support","Volunteers may assist with:",L("Registration|Event coordination|Participant support|Venue assistance|Documentation|Digital support|Communication support"),""],
["💻","Digital & Technology Support","Individuals with relevant skills may support:",L("Website-related activities|Digital communication|Social media support|Graphic design|Documentation|Data/technology support|Online event assistance"),"Specific access to organisational systems will be granted only where authorised."]];
const CATS=[["🎒","Student Volunteer","For eligible students interested in educational and community activities."],["🏘️","Community Volunteer","For individuals interested in social and community initiatives."],["💼","Professional Volunteer","For professionals willing to contribute their expertise."],["🎪","Event Volunteer","For individuals assisting with events and programmes."],["💻","Digital Volunteer","For individuals with digital, technology, design or communication skills."],["📘","Academic Volunteer","For eligible educators, trainers and academic contributors."],["🩺","Healthcare Awareness Volunteer","For appropriately qualified or authorised persons supporting suitable awareness initiatives."]];
const MATCH=[["Graphic Design","Event/social media design support"],["Digital Marketing","Digital communication support"],["Healthcare Knowledge","Appropriate awareness activities"],["Teaching","Educational support"],["Event Management","Event coordination"],["IT / Technology","Digital/technical support"],["Research","Research support"],["Communication","Outreach and awareness"],["Administration","Event/documentation support"]];
const STEPS_P=[["Submit Application","Complete the online Volunteer Registration Form."],["Application Review","The submitted information may be reviewed."],["Skill & Interest Matching","Your skills and interests may be matched with suitable activities."],["Communication","{{ org_short('GAHSC') }} may contact you regarding relevant opportunities."],["Orientation","Certain activities may require orientation or briefing."],["Volunteer Participation","Selected volunteers participate according to the activity requirements."],["Completion","Participation may be recorded where appropriate."],["Recognition","Eligible contributions may be considered for appropriate appreciation or recognition."]];
const FAQ=@json($faqPairs);
$$("[data-list]").forEach(el=>el.innerHTML=el.dataset.list.split("|").map(t=>`<li>${t}</li>`).join(""));
const lis=(a,c="")=>`<ul class="chk ${c}">${a.map(x=>`<li>${x}</li>`).join("")}</ul>`;
$("#whyg").innerHTML=WHY.map(w=>`<div class="card rv" style="text-align:center;padding:22px 16px"><div class="ico" style="margin:0 auto 10px">${w[0]}</div><p style="color:var(--ink);font-weight:500">${w[1]}</p></div>`).join("");
$("#atabs").innerHTML=AREAS.map((a,i)=>`<button class="tab ${i?"":"on"}" role="tab">${a[0]} ${a[1]}</button>`).join("");
$("#apanes").innerHTML=AREAS.map((a,i)=>`<div class="pane ${i?"":"on"}"><h3>${a[1]}</h3><p>${a[2]}</p>${lis(a[3],"two")}${a[4]?`<div class="bnote">${a[4]}</div>`:""}</div>`).join("");
$("#cats").innerHTML=CATS.map(c=>`<article class="card bar4 rv"><div class="ico">${c[0]}</div><h3>${c[1]}</h3><p>${c[2]}</p></article>`).join("");
$("#sk").innerHTML=MATCH.map((m,i)=>`<button class="skb" data-m="${i}" type="button">${m[0]}</button>`).join("");
$("#sk").onclick=e=>{const b=e.target.closest(".skb");if(!b)return;$$(".skb").forEach(x=>x.classList.remove("on"));b.classList.add("on");const m=MATCH[+b.dataset.m];$("#rt").textContent=m[1];$("#rp").textContent=`With ${m[0].toLowerCase()} skills, you may be matched to this kind of activity, subject to suitability and authorisation.`;const r=$("#res");r.classList.remove("pop");void r.offsetWidth;r.classList.add("pop")};
$("#tl").innerHTML=STEPS_P.map(s=>`<div class="ts rv"><b>${s[0]}</b><p>${s[1]}</p></div>`).join("");
$("#faqs").innerHTML=FAQ.map((f,i)=>`<div class="q rv"><button aria-expanded="false">${i+1}. ${f[0]}</button><div class="a">${f[1]}</div></div>`).join("");
$$("#atabs .tab").forEach((t,i)=>t.onclick=()=>{$$("#atabs .tab").forEach(x=>x.classList.remove("on"));t.classList.add("on");$$("#apanes .pane").forEach((p,j)=>p.classList.toggle("on",i===j))});

/* ================= FORM ================= */
const STATES=L("Andaman and Nicobar Islands|Andhra Pradesh|Arunachal Pradesh|Assam|Bihar|Chandigarh|Chhattisgarh|Dadra and Nagar Haveli and Daman and Diu|Delhi|Goa|Gujarat|Haryana|Himachal Pradesh|Jammu and Kashmir|Jharkhand|Karnataka|Kerala|Ladakh|Lakshadweep|Madhya Pradesh|Maharashtra|Manipur|Meghalaya|Mizoram|Nagaland|Odisha|Puducherry|Punjab|Rajasthan|Sikkim|Tamil Nadu|Telangana|Tripura|Uttar Pradesh|Uttarakhand|West Bengal|Outside India");
const YN=L("Yes|No"),IMG="image/jpeg,image/png",DOC=".pdf,.jpg,.jpeg,.png,.doc,.docx";
const V=n=>{const e=document.querySelector(`[name="${n}"]:checked`)||document.querySelector(`[name="${n}"]`);return e?e.value:""};
const STEPS=[
{n:"Applicant Information",d:"Tell us a little about yourself.",f:[
 {sec:"Section A – Applicant Information"},
 {k:"name",l:"Full Name",t:"text",r:1},{k:"dob",l:"Date of Birth",t:"date"},
 {k:"gender",l:"Gender",t:"radio",o:L("Male|Female|Other|Prefer not to say")},
 {k:"photo",l:"Profile Photograph",h:"Optional. JPG / JPEG / PNG, max 2 MB",t:"file",acc:IMG,max:2,img:1},
 {sec:"Section C – Applicant Type"},
 {k:"atype",l:"Applicant Type",t:"select",r:1,w:1,o:L("Student|Professional|Educator|Trainer|Healthcare Professional|Allied Healthcare Professional|Researcher|Consultant|Entrepreneur|Community Contributor|Retired Professional|Other")}]},
{n:"Contact Details",d:"How we can reach you about volunteer opportunities.",f:[
 {sec:"Section B – Contact Details"},
 {k:"mobile",l:"Mobile Number",t:"tel",r:1},{k:"whatsapp",l:"WhatsApp Number",t:"tel"},
 {k:"email",l:"Email Address",t:"email",r:1},{k:"altEmail",l:"Alternate Email",t:"email"},
 {k:"addr",l:"Address",t:"area",r:1,w:1},
 {k:"city",l:"City",t:"text",r:1},{k:"district",l:"District",t:"text"},
 {k:"state",l:"State",t:"select",r:1,o:STATES},{k:"nCountry",l:"Country",t:"text",r:1,v:"India"},{k:"nPin",l:"PIN / ZIP Code",t:"text",r:1}]},
{n:"Education & Profession",d:"Your educational and professional background.",f:[
 {sec:"Section D – Education"},
 {k:"edu",l:"Highest Qualification",t:"select",o:L("Class 10|Class 12|Diploma|Undergraduate|Postgraduate|Doctoral|Professional Qualification|Other")},
 {k:"course",l:"Qualification / Course",t:"text"},{k:"spec",l:"Specialisation",t:"text"},{k:"inst",l:"Institution / University",t:"text"},{k:"yearDone",l:"Year of Completion",t:"number",yr:1},
 {sec:"Section E – Professional Information"},
 {k:"prof",l:"Profession / Occupation",t:"text"},{k:"org",l:"Organisation / Institution",t:"text"},{k:"desig",l:"Designation",t:"text"},
 {k:"exp",l:"Professional Experience",t:"select",o:L("Fresher|Less than 1 Year|1–3 Years|3–5 Years|5–10 Years|10+ Years")},
 {k:"expertise",l:"Area of Expertise",t:"text",w:1}]},
{n:"Interests & Skills",d:"Where would you like to help, and what can you bring?",f:[
 {sec:"Section F – Volunteer Interests"},
 {k:"areas",l:"Which areas would you like to support?",h:"Select all applicable",t:"check",w:1,o:L("Education|Skill Development|Healthcare Awareness|Allied Healthcare Awareness|Community Outreach|Social Welfare|Student Support|Event Support|Training Support|Digital Support|Graphic Design|Website/Technology Support|Social Media Support|Documentation|Research Support|Public Awareness|Fundraising Support, where applicable|Other")},
 {sec:"Section G – Skills & Expertise"},
 {k:"skills",l:"Key Skills",t:"area",r:1,w:1},{k:"skExp",l:"Area of Expertise",t:"text"},
 {k:"langs",l:"Languages Known",t:"check",o:L("Bengali|Hindi|English|Other")},
 {k:"addSkills",l:"Additional Skills",t:"area",w:1}]},
{n:"Experience & Availability",d:"Your past volunteering and when you can help.",f:[
 {sec:"Section H – Previous Volunteer Experience"},
 {k:"prev",l:"Have you volunteered previously?",t:"radio",o:YN,w:1},
 {k:"pOrg",l:"Organisation / Initiative Name",t:"text",show:()=>V("prev")==="Yes"},{k:"pRole",l:"Volunteer Role",t:"text",show:()=>V("prev")==="Yes"},
 {k:"pDur",l:"Duration",t:"text",show:()=>V("prev")==="Yes"},{k:"pDesc",l:"Description of Experience",t:"area",w:1,show:()=>V("prev")==="Yes"},
 {sec:"Section I – Availability"},
 {k:"avail",l:"Preferred Availability",t:"radio",o:L("Weekdays|Weekends|Both|Flexible"),w:1},
 {k:"time",l:"Preferred Time",t:"radio",o:L("Morning|Afternoon|Evening|Flexible"),w:1},
 {k:"mode",l:"Preferred Participation Mode",t:"radio",o:L("Online|Offline|Hybrid|Any"),w:1},
 {sec:"Section J – Volunteer Commitment"},
 {k:"freq",l:"How frequently can you participate?",t:"radio",o:L("One-time|Occasionally|Monthly|Regularly|As required|Flexible"),w:1},
 {k:"hours",l:"Approximate Time You Can Contribute",t:"radio",o:L("Less than 2 hours|2–5 hours|5–10 hours|10+ hours|Flexible"),w:1}]},
{n:"Motivation & Documents",d:"Tell us why you want to volunteer. Only relevant documents should be uploaded.",f:[
 {sec:"Section K – Motivation"},
 {k:"why",l:"Why do you want to volunteer with {{ org_short('GAHSC') }}?",t:"area",r:1,w:1},{k:"contrib",l:"What contribution can you make?",t:"area",r:1,w:1},{k:"pref",l:"Preferred Volunteer Activity",t:"area",w:1},
 {sec:"Section L – Supporting Documents (where applicable)"},
 {k:"docs",l:"Supporting Documents",h:"Identity proof, educational or professional qualification, experience certificate, volunteer certificate, CV/Resume, portfolio, other. Up to 10 files, max 5 MB each (PDF, JPG, PNG, DOC).",t:"file",multi:1,acc:DOC,max:5,w:1}]},
{n:"Emergency Contact",d:"Optional. This information is collected only where genuinely necessary for the relevant volunteer activity.",f:[
 {sec:"Section M – Emergency Contact"},
 {k:"ecName",l:"Emergency Contact Name",t:"text"},{k:"ecRel",l:"Relationship",t:"text"},{k:"ecNum",l:"Emergency Contact Number",t:"tel",w:1}]},
{n:"Declaration & Consent",d:"Almost done. Please confirm and submit.",f:[
 {sec:"Section N – Declaration & Consent"},
 {k:"decA",t:"consent",r:1,w:1,m:"Applicant declaration is required",l:"Applicant Declaration: I declare that the information provided by me is true and accurate to the best of my knowledge."},
 {k:"conduct",t:"consent",r:1,w:1,m:"Please accept the volunteer conduct requirement",l:"Volunteer Conduct: I agree to follow applicable {{ org_short('GAHSC') }} policies, instructions, safety requirements and professional conduct standards while participating in volunteer activities."},
 {k:"actc",t:"consent",r:1,w:1,m:"Activity consent is required",l:"Activity Consent: I understand that volunteer participation depends on availability, suitability and organisational requirements."},
 {k:"priv",t:"consent",r:1,w:1,m:"Privacy acknowledgement is required",l:"Privacy Consent: I acknowledge the applicable privacy and data-handling provisions."},
 {k:"commc",t:"consent",w:1,l:"Communication Consent: I agree to receive relevant volunteer opportunity updates. (Optional)"}]}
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
const KEY="gahsc_volunteer_draft";
function save(){try{const d={};new FormData($("#nf")).forEach((v,k)=>{if(typeof v==="string"&&!/^(decA|conduct|actc|priv|commc)$/.test(k))(d[k]=d[k]||[]).push(v)});localStorage.setItem(KEY,JSON.stringify(d))}catch(e){}}
function restore(){try{const d=JSON.parse(localStorage.getItem(KEY)||"{}");Object.entries(d).forEach(([k,vals])=>{const els=$$(`[name="${k}"]`);if(!els.length||els[0].type==="file")return;if(els[0].type==="radio"||els[0].type==="checkbox")els.forEach(x=>x.checked=vals.includes(x.value));else els[0].value=vals[0]})}catch(e){}}
restore();


refresh();

refresh();

/* submit */
const CSRF="{{ csrf_token() }}";
$("#nf").onsubmit=async e=>{e.preventDefault();
  for(const i of visSteps()){if(!validate(i)){go(i);setTimeout(()=>validate(i),60);return}}
  const fd=new FormData($("#nf"));
  try{
    const r=await fetch("{{ route('save-membership-form','volunteer') }}",{method:"POST",headers:{"X-CSRF-TOKEN":CSRF,"Accept":"application/json"},body:fd});
    const res=await r.json().catch(()=>({}));
    if(!r.ok){const errs=res.errors?Object.values(res.errors).flat():[];throw new Error(errs.length?errs.join(" "):(res.message||"Submission failed."))}
    done(res.reference);
  }catch(err){alert("Submission failed. "+(err.message||"Please check your connection and try again."));}
};
function done(no){try{localStorage.removeItem(KEY)}catch(e){}$("#refno").textContent=no;$("#nf").style.display="none";$("#ok").style.display="block";$(".side").style.display="none";$(".shell").style.gridTemplateColumns="1fr";$(".formcard").scrollIntoView({behavior:"smooth"})}

$$(".q button").forEach(b=>b.onclick=()=>{const q=b.parentElement,a=q.querySelector(".a"),o=q.classList.toggle("open");a.style.maxHeight=o?a.scrollHeight+"px":0;b.setAttribute("aria-expanded",o)});
const io=new IntersectionObserver(es=>es.forEach(x=>{if(x.isIntersecting){x.target.classList.add("in");io.unobserve(x.target)}}),{threshold:.08});
$$(".rv").forEach((el,i)=>{el.style.transitionDelay=(i%3)*80+"ms";io.observe(el)});
</script>

<x-whatsapp-button />
</body>
</html>
