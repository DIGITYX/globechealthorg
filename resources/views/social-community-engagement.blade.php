<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="csrf-token" content="{{ csrf_token() }}">
<title>Social Community Engagement | {{ org_name('Globe Allied Healthcare Skill Council') }}</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="/lib/fonts/fonts.css" rel="stylesheet">
<link rel="stylesheet" href="{{ asset('assets/css/social-community-engagement.css') }}">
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
    <span class="trophy" aria-hidden="true">🌱</span>
    <span class="tag">{{ $sec('hero','subtitle') }}</span>
    <h1>{!! $sec('hero','title') !!}</h1>
    <p>{{ $sec('hero','body') }}</p>
    <div class="acts"><a class="btn p" href="#join">Join Community Engagement</a><a class="btn g" href="#join" data-open="prop">Propose an Initiative</a></div>
    <div class="motto">@foreach($items('motto') as $word)<span>{{ $word['title'] }}</span>@endforeach</div>
  </div>
  <svg class="w" viewBox="0 0 1440 70" preserveAspectRatio="none"><path fill="#fffdee" d="M0 70V35C240 0 480 0 720 26s480 36 720 0v44z"/></svg>
</header>

<section class="s" style="padding-top:30px"><div class="wrap">
  <div class="bnote rv" style="text-align:center;margin:0 auto 40px;max-width:860px"><b>Note:</b> This page focuses on the engagement framework. Specific programmes, campaigns, events and activities may be announced separately.</div>
  <div class="split">
    <div class="rv"><span class="eyebrow">About</span><h2 class="t">What Is Social &amp; Community Engagement?</h2>
      <p class="lead" style="margin-bottom:14px">Participation in activities designed to create meaningful educational, social, professional or community-oriented value. Possible areas include:</p>
      <ul class="chips" style="justify-content:flex-start" data-list="Community education|Healthcare awareness|Skill development|Educational support|Youth development|Social awareness|Community outreach|Volunteer activities|Digital awareness|Professional knowledge sharing|Social responsibility initiatives"></ul></div>
    <div class="card rv"><span class="eyebrow">Objectives</span><h3>The Initiative Aims To</h3>
      <ul class="chk two" data-list="Encourage social responsibility|Promote community participation|Support educational awareness|Encourage knowledge sharing|Develop volunteerism|Promote skill development|Support community learning|Encourage professional contribution|Connect members with meaningful initiatives|Encourage youth participation|Promote responsible citizenship|Create opportunities for collaboration"></ul></div>
  </div>
  <div class="center rv" style="margin-top:54px"><span class="eyebrow">Who Can Participate?</span><h2 class="t">Open to Eligible Participants</h2><p class="lead">Depending on the programme, participation may be open to:</p></div>
  <ul class="chips rv" style="margin-top:20px" data-list="{{ org_short('GAHSC') }} Members|Students|Professionals|Educators|Trainers|Healthcare professionals|Allied healthcare professionals|Volunteers|Researchers|Consultants|Institutions|Organisations|Community contributors|Other eligible participants"></ul>
  <p class="lead center" style="margin-top:14px;font-size:13.5px">Individual programmes may have separate eligibility requirements.</p>
</div></section>

<section class="s alt" id="areas"><div class="wrap">
  <div class="center rv"><span class="eyebrow">Key Areas of Engagement</span><h2 class="t">Where You Can Contribute</h2><p class="lead">Tap an area to see what it involves.</p></div>
  <div class="tabs" id="atabs" role="tablist"></div>
  <div class="panel rv" id="apanes"></div>
  <div class="grid g3" id="more" style="margin-top:30px"></div>
</div></section>

<section class="s" id="model"><div class="wrap">
  <div class="center rv"><span class="eyebrow">Community Engagement Model</span><h2 class="t">Identify → Connect → Understand → Plan → Participate → Evaluate</h2><p class="lead">Tap a step, or let it play automatically.</p></div>
  <div class="sp rv" id="sp" role="tablist"></div>
  <div class="sdet rv" aria-live="polite"><div><h3 id="sdt"></h3><p id="sdp"></p></div><button id="splay" type="button">⏸ Pause</button></div>
  <div class="center rv" style="margin-top:50px"><span class="eyebrow">Types of Participation</span><h2 class="t">Ways to Take Part</h2></div>
  <div class="grid g3" id="types" style="margin-top:24px"></div>
</div></section>

<section class="s alt" id="join"><div class="wrap">
  <div class="center rv" style="margin-bottom:22px"><span class="eyebrow">Get Involved</span><h2 class="t">Join or Propose</h2>
    <p class="lead">Fields marked <span style="color:#d33">*</span> are required. Your progress on the interest form is saved on this device (files are not saved).</p></div>
  <div class="toggle rv" role="tablist"><button class="on" data-box="join" role="tab">🙋 Community Engagement Interest</button><button data-box="prop" role="tab">💡 Propose an Initiative</button></div>

  <div class="box on" id="b-join">
    <div class="shell">
      <aside class="side"><h4>Your Progress</h4><div class="pbar"><i id="pb"></i></div><div class="pct" id="pct"></div><ul class="sl" id="sl"></ul></aside>
      <div class="formcard" id="fc">
        <form id="nf" novalidate></form>
        <div class="ok" id="ok">
          <div class="tick"><svg viewBox="0 0 24 24"><path d="M5 13l4 4L19 7"/></svg></div>
          <h3>Thank You!</h3>
          <p>Your Social &amp; Community Engagement Interest Form has been submitted successfully.</p>
          <div class="ref">Reference No.<b id="refno">—</b></div>
          <p>Your information may be reviewed for suitable community engagement opportunities.</p>
          <a class="btn m" href="{{ route('become-a-volunteer') }}" style="margin-top:8px">Volunteer With Us</a>
        </div>
      </div>
    </div>
  </div>

  <div class="box" id="b-prop">
    <div class="formcard pform">
      <div id="pwrap"><h3 style="color:var(--maroon);font-size:23px">Community Initiative Proposal</h3>
        <p class="lead" style="margin:2px 0 20px;font-size:14px">Members or organisations may submit a proposal for a community-oriented initiative. Submission of a proposal does not mean automatic approval.</p>
        <form id="pf" novalidate></form></div>
      <div class="pok" id="pok"><div class="tick"><svg viewBox="0 0 24 24"><path d="M5 13l4 4L19 7"/></svg></div>
        <h3>Proposal Submitted</h3><p>Thank you for submitting your community initiative proposal. It may be reviewed for relevance, community need, feasibility, safety and organisational suitability.</p>
        <div class="ref">Proposal Reference No.<b id="prefno">—</b></div>
        <div class="bnote" style="max-width:520px;margin:12px auto;text-align:left">Submission of a proposal does not mean automatic approval.</div></div>
    </div>
  </div>
</div></section>

<section class="s"><div class="wrap">
  <div class="center rv"><span class="eyebrow">Proposals &amp; Partners</span><h2 class="t">How Initiatives Are Reviewed &amp; Supported</h2></div>
  <div class="grid g3" id="rev" style="margin-top:28px"></div>
</div></section>

<section class="s alt" id="safety"><div class="wrap">
  <div class="center rv"><span class="eyebrow">Safety, Privacy &amp; Responsible Conduct</span><h2 class="t">Engage Responsibly</h2></div>
  <div class="grid g3" id="saf" style="margin-top:28px"></div>
</div></section>

<section class="s"><div class="wrap">
  <div class="center rv"><span class="eyebrow">Impact &amp; Feedback</span><h2 class="t">Measuring What Matters</h2><p class="lead">Where appropriate, {{ org_short('GAHSC') }} may record indicators such as:</p></div>
  <div class="imp rv" style="margin-top:24px" id="imp"></div>
  <div class="bnote rv" style="text-align:center">The purpose is to understand activity outcomes and improve future initiatives.</div>
  <div class="center rv" style="margin-top:46px"><h3 style="color:var(--maroon);font-size:24px">Share Your Feedback</h3><p class="lead" style="margin-top:6px">Participants and volunteers may be invited to provide feedback on activity quality, organisation, relevance, learning, community benefit and suggestions for improvement.</p></div>
  <div class="formcard pform rv" style="margin-top:24px"><form id="ff" novalidate></form>
    <div class="pok" id="fok"><div class="tick"><svg viewBox="0 0 24 24"><path d="M5 13l4 4L19 7"/></svg></div><h3>Thank You for Your Feedback</h3><p>Your feedback helps us understand outcomes and improve future initiatives.</p></div></div>
</div></section>

<section class="s alt"><div class="wrap">
  <div class="grid g3" id="rec"></div>
</div></section>

<section class="s" id="faq"><div class="wrap">
  <div class="center rv"><span class="eyebrow">FAQ</span><h2 class="t">Frequently Asked Questions</h2></div>
  <div style="margin-top:28px" id="faqs"></div>
</div></section>

<section class="s alt"><div class="wrap">
  <div class="cta rv"><span class="eyebrow" style="position:relative">Join the Community Engagement Network</span>
    <div class="slogan"><span>Your Knowledge Can Educate.</span><span>Your Skills Can Empower.</span><span>Your Time Can Make a Difference.</span></div>
    <p>{{ $sec('cta','body') }}</p>
    <div class="acts"><a class="btn p" href="#join">JOIN COMMUNITY ENGAGEMENT</a><a class="btn g" href="{{ route('become-a-volunteer') }}">VOLUNTEER WITH US</a><a class="btn g" href="{{ route('become-a-member') }}">BECOME A MEMBER</a><a class="btn g" href="#join" data-open="prop">PROPOSE AN INITIATIVE</a></div></div>
  <div class="notice rv" style="margin-top:34px"><h3>⚠ Important Notice</h3>
    <p>Social and Community Engagement activities are subject to programme availability, eligibility, organisational approval, safety requirements and applicable laws.</p>
    <p>Community participation should not be interpreted as professional licensing, employment, government appointment, statutory authority or permission to undertake regulated activities.</p></div>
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
const lis=(a,c="")=>`<ul class="chk ${c}">${a.map(x=>`<li>${x}</li>`).join("")}</ul>`;
const TABS=[["📘","Educational Community Engagement","Possible activities may include:",L("Educational awareness|Student support|Learning-resource distribution|Academic awareness|Career awareness|Skill-development awareness|Knowledge-sharing activities"),""],
["🩺","Healthcare Awareness","Suitable awareness initiatives may focus on:",L("General health awareness|Preventive-health education|Healthy lifestyle awareness|Basic healthcare information|Community health education"),"Healthcare-related activities must remain within the applicable professional, legal and regulatory framework. Volunteers should not diagnose, prescribe or independently provide regulated healthcare services unless appropriately qualified and authorised."],
["🧪","Allied Healthcare Awareness","Where appropriate, activities may promote awareness regarding allied healthcare fields, including:",L("Physiotherapy|Medical laboratory services|Optometry|Dialysis support|Radiology-related education|Healthcare assistance|Other relevant allied healthcare areas"),"Such activities are educational and awareness-oriented unless separately authorised."]];
const MORE=[["🛠️","Skill Development & Employability Awareness","Community engagement may include awareness regarding:",L("Vocational education|Skill development|Career opportunities|Professional skills|Digital skills|Soft skills|Entrepreneurship|Workplace readiness"),"The objective is to help communities understand available learning and development pathways."],
["🧑‍🎓","Youth Engagement","Young people may participate in suitable initiatives relating to:",L("Education|Career awareness|Skill development|Leadership|Volunteering|Entrepreneurship|Digital literacy|Social responsibility"),"Youth participation should be organised with appropriate safeguards and programme-specific requirements."],
["🎒","Student Engagement","Students may contribute through:",L("Volunteering|Awareness activities|Educational support|Peer learning|Event assistance|Digital activities|Community outreach"),"Participation can help students develop communication, teamwork, leadership, organisation, responsibility and community awareness."],
["💼","Professional Contribution","Professionals may contribute their expertise through suitable:",L("Knowledge sessions|Mentoring|Awareness programmes|Training support|Career guidance|Community education|Professional interaction"),"Any regulated professional service must be undertaken only by appropriately qualified and authorised persons."],
["🏘️","Community Outreach","Community outreach may involve engaging with:",L("Local communities|Educational groups|Youth groups|Students|Community organisations|Social organisations|Professional communities|Other eligible groups"),"Activities should be planned according to the needs and suitability of the target community."],
["🌍","Social Responsibility","{{ org_short('GAHSC') }} encourages members and volunteers to contribute towards responsible community participation through:",L("Education|Awareness|Skill development|Volunteering|Community support|Knowledge sharing|Responsible digital engagement"),""]];
const MODEL=[["Identify","Identify an appropriate community need or engagement opportunity."],["Connect","Connect with relevant community representatives."],["Understand","Understand the activity's purpose, requirements and limitations."],["Plan","Develop an appropriate activity plan."],["Participate","Conduct the activity through authorised participants."],["Evaluate","Review participation, outcomes and learning."]];
const TYPES=[["📢","Awareness-Based Participation","Sharing appropriate educational and awareness information."],["📚","Educational Participation","Supporting learning and educational activities."],["🧰","Skill-Based Participation","Contributing professional or technical skills."],["🙌","Volunteer Participation","Supporting suitable community initiatives."],["🎓","Professional Participation","Providing appropriate professional knowledge or guidance."],["🏛️","Institutional Participation","Supporting initiatives through eligible institutions or organisations."]];
/* [icon,title,intro,items,note,isX] */
const REV=[["🔎","Community Initiative Review","Proposals may be reviewed based on:",L("Relevance|Community need|Feasibility|Safety|Educational/social value|Available resources|Legal and regulatory considerations|Organisational suitability"),"Submission of a proposal does not mean automatic approval.",0],
["🤝","Community Partner Engagement","Where appropriate, {{ org_short('GAHSC') }} may engage with:",L("Educational institutions|Community organisations|NGOs|Professional organisations|Healthcare organisations|Skill-development organisations|Local groups|Other suitable organisations"),"Any formal partnership should be separately documented where required.",0],
["📋","Volunteer Coordination","Community initiatives may involve volunteers for:",L("Registration|Participant support|Documentation|Awareness activities|Educational assistance|Event support|Digital communication|Community outreach"),"Volunteers should only perform tasks within their assigned responsibilities.",0]];
const SAF=[["🛡️","Community Safety","All community activities should consider:",L("Participant safety|Volunteer safety|Venue suitability|Child and vulnerable-person safeguards where applicable|Emergency arrangements|Appropriate supervision|Privacy|Responsible communication"),"Activities involving children or vulnerable persons should follow applicable safeguarding requirements.",0],
["🩺","Healthcare-Related Activities","Healthcare-related community activities require particular care. {{ org_short('GAHSC') }} volunteers and participants should not:",L("Diagnose individuals|Prescribe medicines|Claim to cure diseases|Perform restricted procedures without authorisation|Represent awareness activities as clinical treatment"),"Where healthcare professionals are involved, they must operate within their applicable qualifications, registration and legal scope of practice.",1],
["🔒","Community Data & Privacy","Only information genuinely required for the activity should be collected. Where applicable:",L("Inform participants about data use|Obtain appropriate consent|Limit access|Protect records|Avoid unnecessary publication|Follow applicable privacy requirements"),"",0],
["📸","Photography & Video","Before publicly publishing identifiable images, appropriate consent should be considered, particularly for:",L("Children|Vulnerable individuals|Patients|Beneficiaries|Sensitive community situations"),"Volunteers should not independently publish community-related content on behalf of {{ org_short('GAHSC') }} without authorisation.",0],
["🎭","Responsible Representation","Participants must not claim that they:",L("Represent {{ org_short('GAHSC') }} without authorisation|Are government representatives|Are statutory authorities|Can provide regulatory approval|Can issue government certificates|Can guarantee employment or professional registration"),"Any official representation must be specifically authorised.",1],
["⛔","Prohibited Conduct","Community participants must not engage in:",L("Harassment|Discrimination|Fraud|Misrepresentation|Political campaigning on behalf of {{ org_short('GAHSC') }} without authorisation|Unauthorised fundraising|Unauthorised collection of money|Misuse of participant information|Unauthorised photography/publication|Unauthorised healthcare practice|Any unlawful activity"),"",1]];
const IMPACT=L("Number of participants|Number of volunteers|Activities conducted|Educational sessions|Awareness sessions|Communities reached|Learning resources distributed|Volunteer participation|Feedback received");
const REC=[["🏆","Recognition for Community Contribution","Meaningful contributions may be considered for appropriate:",L("Certificate of Appreciation|Volunteer Recognition|Community Contribution Recognition|Special Recognition|Awards & Recognition programmes"),"Recognition is not automatic and will depend on applicable criteria.",0],
["💼","Does Not Guarantee Employment","Participation does not automatically provide:",L("Employment|Salary|Internship|Placement|Consultancy|Professional registration|Government appointment"),"Any separate engagement will be governed by its own terms.",1]];
const FAQ=@json($faqPairs);
const card=(c,i)=>`<article class="card bar4 rv"${c[5]?' style="border-top-color:#d9534f"':""}><div class="ico">${c[0]}</div><h3>${c[1]}</h3><p style="margin-bottom:6px">${c[2]}</p>${lis(c[3],(c[5]?"x ":"")+(c[3].length>6?"two":""))}${c[4]?`<div class="bnote">${c[4]}</div>`:""}</article>`;
$$("[data-list]").forEach(el=>el.innerHTML=el.dataset.list.split("|").map(t=>`<li>${t}</li>`).join(""));
$("#atabs").innerHTML=TABS.map((a,i)=>`<button class="tab ${i?"":"on"}" role="tab">${a[0]} ${a[1]}</button>`).join("");
$("#apanes").innerHTML=TABS.map((a,i)=>`<div class="pane ${i?"":"on"}"><h3>${a[1]}</h3><p>${a[2]}</p>${lis(a[3],"two")}${a[4]?`<div class="bnote">${a[4]}</div>`:""}</div>`).join("");
$$("#atabs .tab").forEach((t,i)=>t.onclick=()=>{$$("#atabs .tab").forEach(x=>x.classList.remove("on"));t.classList.add("on");$$("#apanes .pane").forEach((p,j)=>p.classList.toggle("on",i===j))});
$("#more").innerHTML=MORE.map(m=>card([m[0],m[1],m[2],m[3],m[4],0])).join("");
$("#types").innerHTML=TYPES.map(t=>`<article class="card bar4 rv"><div class="ico">${t[0]}</div><h3>${t[1]}</h3><p>${t[2]}</p></article>`).join("");
$("#rev").innerHTML=REV.map(card).join("");$("#saf").innerHTML=SAF.map(card).join("");$("#rec").innerHTML=REC.map(card).join("");
$("#imp").innerHTML=IMPACT.map(i=>`<span>${i}</span>`).join("");
$("#faqs").innerHTML=FAQ.map((f,i)=>`<div class="q rv"><button aria-expanded="false">${i+1}. ${f[0]}</button><div class="a">${f[1]}</div></div>`).join("");
/* interactive model stepper */
$("#sp").innerHTML=MODEL.map((s,i)=>`<button class="sn" role="tab" data-s="${i}"><b>${i+1}</b>${s[0]}<i></i></button>`).join("");
let si=0,timer=null,playing=!matchMedia("(prefers-reduced-motion: reduce)").matches;
function showStep(i){si=i;$$(".sn").forEach((n,j)=>{n.classList.toggle("on",j===i);n.classList.toggle("done",j<i);n.classList.toggle("play",j===i&&playing);n.setAttribute("aria-selected",j===i)});$("#sdt").textContent=`${i+1}. ${MODEL[i][0]}`;$("#sdp").textContent=MODEL[i][1];$("#splay").textContent=playing?"⏸ Pause":"▶ Play"}
function tick(){clearTimeout(timer);if(playing)timer=setTimeout(()=>{showStep((si+1)%MODEL.length);tick()},4000)}
$("#sp").onclick=e=>{const b=e.target.closest(".sn");if(!b)return;playing=false;clearTimeout(timer);showStep(+b.dataset.s)};
$("#splay").onclick=()=>{playing=!playing;showStep(si);tick()};showStep(0);tick();
/* form switcher */
function openBox(n){$$(".toggle button").forEach(b=>b.classList.toggle("on",b.dataset.box===n));$("#b-join").classList.toggle("on",n==="join");$("#b-prop").classList.toggle("on",n==="prop")}
$(".toggle").onclick=e=>{const b=e.target.closest("button");if(b)openBox(b.dataset.box)};
$$("[data-open]").forEach(a=>a.addEventListener("click",()=>openBox(a.dataset.open)));

/* ================= FORM ================= */
const STATES=L("Andaman and Nicobar Islands|Andhra Pradesh|Arunachal Pradesh|Assam|Bihar|Chandigarh|Chhattisgarh|Dadra and Nagar Haveli and Daman and Diu|Delhi|Goa|Gujarat|Haryana|Himachal Pradesh|Jammu and Kashmir|Jharkhand|Karnataka|Kerala|Ladakh|Lakshadweep|Madhya Pradesh|Maharashtra|Manipur|Meghalaya|Mizoram|Nagaland|Odisha|Puducherry|Punjab|Rajasthan|Sikkim|Tamil Nadu|Telangana|Tripura|Uttar Pradesh|Uttarakhand|West Bengal|Outside India");
const V=n=>{const e=document.querySelector(`[name="${n}"]:checked`)||document.querySelector(`[name="${n}"]`);return e?e.value:""};
const DOC=".pdf,.jpg,.jpeg,.png,.doc,.docx";
const STEPS=[
{n:"Participant Information",d:"Tell us who you are and how to reach you.",f:[
 {sec:"Section A – Participant Information"},
 {k:"name",l:"Full Name",t:"text",r:1},
 {k:"atype",l:"Applicant Type",t:"select",r:1,o:L("{{ org_short('GAHSC') }} Member|Student|Professional|Educator|Trainer|Healthcare Professional|Allied Healthcare Professional|Volunteer|Researcher|Consultant|Institution|Organisation|Community Contributor|Other")},
 {k:"memNo",l:"Membership Number, if applicable",t:"text"},{k:"mobile",l:"Mobile Number",t:"tel",r:1},
 {k:"email",l:"Email",t:"email",r:1,w:1},{k:"addr",l:"Address",t:"area",r:1,w:1},
 {k:"city",l:"City",t:"text",r:1},{k:"district",l:"District",t:"text"},
 {k:"state",l:"State",t:"select",r:1,o:STATES},{k:"nCountry",l:"Country",t:"text",r:1,v:"India"},{k:"nPin",l:"PIN / ZIP Code",t:"text",r:1}]},
{n:"Participation Type",d:"What would you like to take part in?",f:[
 {sec:"Section B – Participation Type"},
 {k:"ptype",l:"What type of engagement are you interested in?",h:"Select all applicable",t:"check",w:1,o:L("Educational Support|Healthcare Awareness|Allied Healthcare Awareness|Skill Development|Career Awareness|Youth Development|Community Outreach|Social Welfare|Volunteer Activities|Digital Awareness|Professional Knowledge Sharing|Mentoring|Event Support|Research / Community Study|Other")},
 {sec:"Section D – Preferred Community Activities"},
 {k:"pact",l:"Select preferred activities",t:"check",w:1,o:L("Educational Awareness|Career Awareness|Skill Awareness|Healthcare Awareness|Community Learning|Youth Engagement|Volunteer Support|Digital Support|Event Support|Community Outreach|Other")}]},
{n:"Skills & Experience",d:"All fields on this page are optional.",f:[
 {sec:"Section C – Skills & Expertise"},
 {k:"skills",l:"Key Skills",t:"area",w:1},{k:"expertise",l:"Professional Expertise",t:"area",w:1},
 {k:"langs",l:"Languages Known",t:"check",w:1,o:L("Bengali|Hindi|English|Other")},
 {k:"prevExp",l:"Previous Community Experience",t:"area",w:1}]},
{n:"Availability & Location",d:"When and where you can take part.",f:[
 {sec:"Section E – Availability"},
 {k:"avail",l:"Availability",t:"radio",w:1,o:L("Weekdays|Weekends|Both|Flexible")},
 {k:"mode",l:"Participation Mode",t:"radio",w:1,o:L("Offline|Online|Hybrid|Any")},
 {k:"freq",l:"Participation Frequency",t:"radio",w:1,o:L("One-Time|Occasional|Monthly|Regular|As Required")},
 {sec:"Section F – Community Location Preference"},
 {k:"prefArea",l:"Preferred Area",t:"text"},{k:"prefCity",l:"City / District",t:"text"},
 {k:"prefState",l:"State",t:"select",o:STATES},{k:"travel",l:"Willing to Travel for Activities?",t:"radio",o:L("Yes|No|Depending on Activity")}]},
{n:"Contribution Proposal",d:"Tell us how you would like to contribute.",f:[
 {sec:"Section G – Contribution Proposal"},
 {k:"how",l:"How would you like to contribute?",t:"area",w:1},{k:"support",l:"What type of community activity would you like to support?",t:"area",w:1},{k:"suggest",l:"Additional Suggestions",t:"area",w:1}]},
{n:"Declaration",d:"Almost done. Please confirm and submit.",f:[
 {sec:"Section H – Declaration"},
 {k:"d1",t:"consent",r:1,w:1,m:"Please confirm this declaration",l:"I confirm that the information provided by me is accurate."},
 {k:"d2",t:"consent",r:1,w:1,m:"Please confirm this declaration",l:"I agree to follow applicable {{ org_short('GAHSC') }} policies and instructions during participation."},
 {k:"d3",t:"consent",r:1,w:1,m:"Please confirm this declaration",l:"I understand that participation is subject to programme availability, eligibility and organisational approval."},
 {k:"d4",t:"consent",r:1,w:1,m:"Please confirm this declaration",l:"I understand that participation does not automatically constitute employment or professional appointment."},
 {k:"d5",t:"consent",r:1,w:1,m:"Privacy acknowledgement is required",l:"I acknowledge the applicable privacy provisions."}]}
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
  $$((typeof i==="string"?i:`.step[data-i="${i}"]`)+" .fld").forEach(b=>{if(b.dataset.off){setErr(b,"");return}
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
      
      if(el.type==="number"&&el.hasAttribute("min")&&(el.value<1950||el.value>2035))m="Enter a valid year";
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
const KEY="gahsc_community_draft";
function save(){try{const d={};new FormData($("#nf")).forEach((v,k)=>{if(typeof v==="string"&&!/^(d1|d2|d3|d4|d5)$/.test(k))(d[k]=d[k]||[]).push(v)});localStorage.setItem(KEY,JSON.stringify(d))}catch(e){}}
function restore(){try{const d=JSON.parse(localStorage.getItem(KEY)||"{}");Object.entries(d).forEach(([k,vals])=>{const els=$$(`[name="${k}"]`);if(!els.length||els[0].type==="file")return;if(els[0].type==="radio"||els[0].type==="checkbox")els.forEach(x=>x.checked=vals.includes(x.value));else els[0].value=vals[0]})}catch(e){}}
restore();


refresh();

refresh();

/* submit */
const CSRF="{{ csrf_token() }}",FORM_URL="{{ route('save-membership-form','community-engagement') }}";
$("#nf").onsubmit=async e=>{e.preventDefault();
  for(const i of visSteps()){if(!validate(i)){go(i);setTimeout(()=>validate(i),60);return}}
  const fd=new FormData($("#nf"));
  try{
    const r=await fetch(FORM_URL,{method:"POST",headers:{"X-CSRF-TOKEN":CSRF,"Accept":"application/json"},body:fd});
    const res=await r.json().catch(()=>({}));
    if(!r.ok){const errs=res.errors?Object.values(res.errors).flat():[];throw new Error(errs.length?errs.join(" "):(res.message||"Submission failed."))}
    done(res.reference);
  }catch(err){alert("Submission failed. "+(err.message||"Please check your connection and try again."));}
};
function done(no){try{localStorage.removeItem(KEY)}catch(e){}$("#refno").textContent=no;$("#nf").style.display="none";$("#ok").style.display="block";$(".side").style.display="none";$(".shell").style.gridTemplateColumns="1fr";$(".formcard").scrollIntoView({behavior:"smooth"})}

$$(".q button").forEach(b=>b.onclick=()=>{const q=b.parentElement,a=q.querySelector(".a"),o=q.classList.toggle("open");a.style.maxHeight=o?a.scrollHeight+"px":0;b.setAttribute("aria-expanded",o)});
const io=new IntersectionObserver(es=>es.forEach(x=>{if(x.isIntersecting){x.target.classList.add("in");io.unobserve(x.target)}}),{threshold:.08});
$$(".rv").forEach((el,i)=>{el.style.transitionDelay=(i%3)*80+"ms";io.observe(el)});

/* ===== proposal + feedback forms (reuse the same field renderer & validator) ===== */
const PROP=[
 {k:"p_name",l:"Proposed Initiative Name",t:"text",r:1,w:1},{k:"p_loc",l:"Proposed Location",t:"text",r:1},
 {k:"p_type",l:"Proposed Activity Type",t:"select",r:1,o:L("Educational Support|Healthcare Awareness|Allied Healthcare Awareness|Skill Development|Career Awareness|Youth Development|Community Outreach|Social Welfare|Digital Awareness|Professional Knowledge Sharing|Other")},
 {k:"p_target",l:"Community / Target Group",t:"text",r:1,w:1},{k:"p_obj",l:"Objective",t:"area",r:1,w:1},
 {k:"p_date",l:"Proposed Date",t:"date"},{k:"p_exp",l:"Expected Participants",t:"number"},
 {k:"p_acts",l:"Proposed Activities",t:"area",r:1,w:1},{k:"p_res",l:"Required Resources",t:"area",w:1},
 {k:"p_vol",l:"Volunteer Requirement",t:"text"},{k:"p_partner",l:"Partner Organisation, if applicable",t:"text"},
 {k:"p_out",l:"Expected Outcome",t:"area",r:1,w:1},{k:"p_budget",l:"Estimated Budget, if applicable",t:"text",w:1},
 {k:"p_docs",l:"Supporting Documents",h:"Up to 10 files, max 5 MB each (PDF, JPG, PNG, DOC)",t:"file",multi:1,acc:DOC,max:5,w:1},
 {sec:"Proposal Contact"},
 {k:"p_contact",l:"Proposal Contact Person",t:"text",r:1,w:1},{k:"p_mobile",l:"Mobile",t:"tel",r:1},{k:"p_email",l:"Email",t:"email",r:1}];
const FB=[
 {k:"f_name",l:"Name",t:"text"},{k:"f_act",l:"Activity Name",t:"text"},{k:"f_date",l:"Date",t:"date"},
 {k:"f_ptype",l:"Participant Type",t:"select",o:L("Participant|Volunteer|Student|Professional|Institution / Organisation|Other")},
 {k:"f_exp",l:"Overall Experience",t:"radio",r:1,w:1,o:L("Excellent|Good|Average|Poor")},
 {k:"f_use",l:"What was useful?",t:"area",w:1},{k:"f_imp",l:"What can be improved?",t:"area",w:1},{k:"f_sug",l:"Suggestions",t:"area",w:1},
 {k:"f_cons",t:"consent",w:1,l:"I consent to publication of my feedback, if applicable. (Optional)"}];
$("#pf").innerHTML=`<div class="fgrid">${PROP.map(field).join("")}</div><button class="sbtn" type="submit">SUBMIT INITIATIVE PROPOSAL</button>`;
$("#ff").innerHTML=`<div class="fgrid">${FB.map(field).join("")}</div><button class="sbtn" type="submit">SUBMIT FEEDBACK</button>`;
$("#pf").onsubmit=async e=>{e.preventDefault();if(!validate("#pf"))return;const fd=new FormData($("#pf"));
  fd.append("form","initiative-proposal");
  try{
    const r=await fetch(FORM_URL,{method:"POST",headers:{"X-CSRF-TOKEN":CSRF,"Accept":"application/json"},body:fd});
    const res=await r.json().catch(()=>({}));
    if(!r.ok)throw new Error(res.message||"Submission failed.");
    $("#prefno").textContent=res.reference;$("#pwrap").style.display="none";$("#pok").style.display="block";
  }catch(err){alert("Submission failed. "+(err.message||""));}
};
$("#ff").onsubmit=async e=>{e.preventDefault();if(!validate("#ff"))return;const fd=new FormData($("#ff"));
  fd.append("form","feedback");
  try{
    const r=await fetch(FORM_URL,{method:"POST",headers:{"X-CSRF-TOKEN":CSRF,"Accept":"application/json"},body:fd});
    const res=await r.json().catch(()=>({}));
    if(!r.ok)throw new Error(res.message||"Submission failed.");
    $("#ff").style.display="none";$("#fok").style.display="block";
  }catch(err){alert("Submission failed. "+(err.message||""));}
};
$("#pf").addEventListener("input",e=>e.target.closest(".fld")?.classList.remove("err"));$("#ff").addEventListener("input",e=>e.target.closest(".fld")?.classList.remove("err"));
</script>

<x-whatsapp-button />
</body>
</html>
