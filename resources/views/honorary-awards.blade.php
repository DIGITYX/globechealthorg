<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="csrf-token" content="{{ csrf_token() }}">
<title>Honorary Awards | {{ org_name('Globe Allied Healthcare Skill Council') }}</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="/lib/fonts/fonts.css" rel="stylesheet">
<link rel="stylesheet" href="{{ asset('assets/css/honorary-awards.css') }}">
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
    <span class="trophy" aria-hidden="true">🎖️</span>
    <span class="tag">{{ $sec('hero','subtitle') }}</span>
    <h1>{!! $sec('hero','title') !!}</h1>
    <p>{{ $sec('hero','body') }}</p>
    <div class="acts"><a class="btn p" href="#apply">Apply / Nominate Now</a><a class="btn g" href="#categories">View Categories</a></div>
    <div class="motto">@foreach($items('motto') as $word)<span>{{ $word['title'] }}</span>@endforeach</div>
  </div>
  <svg class="w" viewBox="0 0 1440 70" preserveAspectRatio="none"><path fill="#fffdee" d="M0 70V35C240 0 480 0 720 26s480 36 720 0v44z"/></svg>
</header>

<section class="s" style="padding-top:30px"><div class="wrap">
  <div class="note-hero rv"><div class="ic">ℹ️</div><p><b>Please note:</b> Honorary recognition is intended to appreciate meaningful contribution and achievement, rather than being treated as an academic qualification or professional licence. <a href="#degree" style="color:var(--maroon);font-weight:600;text-decoration:underline">Read the important distinction →</a></p></div>
  <div class="split" style="margin-top:50px">
    <div class="rv"><span class="eyebrow">About Honorary Awards</span><h2 class="t">A Form of Special Recognition</h2>
      <p class="lead" style="margin-bottom:14px">An Honorary Award is a form of special recognition that may be considered for an individual who has demonstrated notable contribution in an eligible field. Possible areas include:</p>
      <ul class="chips" style="justify-content:flex-start" data-list="Education|Healthcare|Allied healthcare|Skill development|Research|Innovation|Professional development|Training and mentoring|Social welfare|Community service|Humanitarian activities|Entrepreneurship|Leadership|Public awareness|Industry development|Youth development|Other meaningful contributions"></ul></div>
    <div class="card rv"><span class="eyebrow">Purpose</span><h3>Purpose of Honorary Recognition</h3>
      <ul class="chk two" data-list="Appreciate distinguished contribution|Recognise exceptional service|Encourage social responsibility|Honour educational contribution|Celebrate professional excellence|Recognise innovation and leadership|Encourage community development|Promote knowledge and skill development|Inspire future generations|Highlight individuals making meaningful contributions to society"></ul></div>
  </div>
  <div class="center rv" style="margin-top:54px"><span class="eyebrow">Who May Be Considered?</span><h2 class="t">Distinguished Individuals</h2><p class="lead">Depending on the applicable recognition programme, honorary recognition may be considered for:</p></div>
  <ul class="chips rv" style="margin-top:20px" data-list="Distinguished educators|Teachers and academic leaders|Healthcare professionals|Allied healthcare professionals|Researchers|Scientists|Trainers|Skill-development professionals|Social workers|Community contributors|Entrepreneurs|Industry professionals|Humanitarian contributors|Public-awareness contributors|Cultural or community contributors|Philanthropic contributors|Other distinguished individuals"></ul>
  <p class="lead center" style="margin-top:14px;font-size:13.5px">Eligibility will depend on the specific honorary recognition criteria.</p>
</div></section>

<section class="s alt" id="categories"><div class="wrap">
  <div class="center rv"><span class="eyebrow">Honorary Recognition Categories</span><h2 class="t">Find the Category That Fits</h2><p class="lead">{{ org_short('GAHSC') }} may introduce suitable honorary recognition categories based on the nature of the contribution. Choose "Apply in this category" to start your application.</p></div>
  <div class="grid g4" id="catg" style="margin-top:30px"></div>
</div></section>

<section class="s"><div class="wrap">
  <div class="center rv"><span class="eyebrow">Routes &amp; Eligibility</span><h2 class="t">How Recognition May Be Considered</h2></div>
  <div class="grid g2" style="margin-top:28px">
    <div class="card bar4 rv"><div class="ico">🛤️</div><h3>Nomination-Based Recognition</h3><p style="margin-bottom:6px">Honorary recognition may be considered through:</p><ul class="chk two" data-list="Self-nomination, where permitted|Third-party nomination|Institutional recommendation|Organisational recommendation|Internal recommendation|Special recognition process"></ul><div class="bnote">The applicable route may vary according to the nature of the recognition.</div></div>
    <div class="card bar4 rv"><div class="ico">🤝</div><h3>Who Can Recommend a Candidate?</h3><ul class="chk two" data-list="Educational institutions|Professional organisations|Employers|Industry representatives|Academic professionals|Healthcare professionals|{{ org_short('GAHSC') }} members|Community organisations|Colleagues|Other eligible persons"></ul><div class="bnote">A recommendation does not guarantee honorary recognition.</div></div>
    <div class="card bar4 rv"><div class="ico">⚖️</div><h3>Eligibility Considerations</h3><p style="margin-bottom:6px">The following may be considered:</p><ul class="chk two" data-list="Nature of contribution|Duration of contribution|Professional achievement|Educational contribution|Social impact|Research or innovation|Leadership|Community benefit|Public benefit|Professional reputation|Supporting evidence|Overall significance of contribution"></ul><div class="bnote">Different honorary recognition categories may have different criteria.</div></div>
    <div class="card bar4 rv"><div class="ico">📏</div><h3>Minimum Contribution Requirement</h3><p style="margin-bottom:6px">Where applicable, a particular Honorary Award may specify minimum:</p><ul class="chk two" data-list="Years of experience|Professional contribution|Research contribution|Community service|Educational service|Leadership experience|Achievement level"></ul><div class="bnote">Such requirements should be clearly mentioned in the relevant award announcement.</div></div>
  </div>
</div></section>

<section class="s alt" id="apply"><div class="wrap">
  <div class="center rv" style="margin-bottom:26px"><span class="eyebrow">Application / Recommendation Form</span><h2 class="t">Apply or Recommend a Distinguished Person</h2>
    <p class="lead">Fields marked <span style="color:#d33">*</span> are required. Your progress is saved on this device while you fill the form (files are not saved).</p></div>
  <div class="shell">
    <aside class="side rv"><h4>Your Progress</h4><div class="pbar"><i id="pb"></i></div><div class="pct" id="pct"></div><ul class="sl" id="sl"></ul></aside>
    <div class="formcard rv" id="fc">
      <form id="nf" novalidate></form>
      <div class="ok" id="ok">
        <div class="tick"><svg viewBox="0 0 24 24"><path d="M5 13l4 4L19 7"/></svg></div>
        <h3>Honorary Award Application Submitted Successfully</h3>
        <p>Thank you for submitting the Honorary Award application/recommendation.</p>
        <div class="ref">Application Reference<b id="refno">—</b></div>
        <p>Your application may undergo the following review stages:</p>
        <div class="formula"><span>Preliminary Review</span><i>→</i><span>Eligibility Review</span><i>→</i><span>Verification</span><i>→</i><span>Evaluation</span><i>→</i><span>Final Decision</span></div>
        <p>You may be contacted if additional information or documentation is required.</p>
        <div class="bnote" style="max-width:560px;margin:14px auto;text-align:left"><b>Note:</b> Submission does not guarantee honorary recognition.</div>
        <a class="btn m" href="{{ route('awards-recognition') }}" style="margin-top:8px">Back to Awards &amp; Recognition</a>
      </div>
    </div>
  </div>
</div></section>

<section class="s" id="process"><div class="wrap">
  <div class="center rv"><span class="eyebrow">Selection Process</span><h2 class="t">From Application to Recognition</h2><p class="lead">Honorary recognition may follow these steps. Tap a step to see what happens, or let it play automatically.</p></div>
  <div class="sp rv" id="sp" role="tablist"></div>
  <div class="sdet rv" aria-live="polite"><div><h3 id="sdt"></h3><p id="sdp"></p></div><button id="splay" type="button">⏸ Pause</button></div>
  <div class="split" style="margin-top:40px">
    <div class="rv"><h3 style="color:var(--maroon);margin-bottom:10px">Evaluation Framework</h3><p style="color:var(--muted);font-size:14px;margin-bottom:12px">A suitable honorary recognition framework may consider:</p>
      <div class="tw"><table><thead><tr><th>Criteria</th><th>Consideration</th></tr></thead><tbody id="etab"></tbody></table></div><div class="bnote">The actual criteria and weightage may vary by programme.</div></div>
    <div class="card rv"><div class="ico">🔍</div><h3>Verification</h3><p style="margin-bottom:6px">{{ org_short('GAHSC') }} may request verification of:</p><ul class="chk two" data-list="Professional experience|Academic qualifications|Research|Publications|Awards|Community work|Institutional affiliation|Projects|Other claimed achievements"></ul><div class="bnote">Where appropriate, supporting organisations or institutions may be contacted for verification.</div></div>
  </div>
</div></section>

<section class="s alt" id="degree"><div class="wrap">
  <div class="center rv"><span class="eyebrow">Terms &amp; Guidelines</span><h2 class="t">Important Terms Before You Apply</h2></div>
  <div class="grid g3" style="margin-top:28px">
    <div class="card bar4 rv" style="border-top-color:#d9534f"><div class="ico">🎓</div><h3>Honorary Recognition is Not an Academic Degree</h3><p style="margin-bottom:6px">An honorary recognition issued under an organisational recognition programme should not be represented as a regular academic qualification or degree. It should not be used to claim:</p><ul class="chk x" data-list="Completion of a university programme|Academic qualification|Professional licence|Statutory registration|Government appointment|Professional practice authorisation"></ul><div class="bnote">Any academic degree or regulated professional qualification must be obtained through the appropriate recognised educational or regulatory route.</div></div>
    <div class="card bar4 rv"><div class="ico">🏷️</div><h3>Use of Honorary Title / Designation</h3><p>If an honorary recognition includes any title or designation, recipients must use it only in the exact form officially communicated by {{ org_short('GAHSC') }} and should not represent it as a statutory professional qualification.</p><div class="bnote">Recipients should avoid using honorary recognition in a way that could mislead students, clients, employers, regulators or the public.</div></div>
    <div class="card bar4 rv" style="border-top-color:#d9534f"><div class="ico">🚫</div><h3>No Guaranteed Professional Benefit</h3><p style="margin-bottom:6px">Honorary recognition does not automatically provide:</p><ul class="chk x two" data-list="Employment|Promotion|Salary|Professional registration|Government recognition|Clinical practice rights|Academic equivalence|Immigration benefits|Visa benefits|Professional licensing"></ul><div class="bnote">Any professional or regulatory benefit must be independently established by the competent authority.</div></div>
    <div class="card bar4 rv"><div class="ico">👥</div><h3>Recognition &amp; Membership</h3><p>A person does not necessarily need to be a {{ org_short('GAHSC') }} member unless a particular recognition programme specifies membership as an eligibility requirement.</p><div class="bnote">Likewise, membership does not automatically qualify a person for an Honorary Award.</div></div>
    <div class="card bar4 rv"><div class="ico">📣</div><h3>Public Recognition</h3><p style="margin-bottom:6px">Where appropriate and subject to applicable consent, selected recipients may be featured through:</p><ul class="chk two" data-list="{{ org_short('GAHSC') }} website|Official announcements|Award events|Recognition pages|Organisational publications|Social media communication"></ul><div class="bnote">Information published should be relevant to the recognition and handled according to applicable privacy requirements.</div></div>
    <div class="card bar4 rv"><div class="ico">↩️</div><h3>Withdrawal / Review of Recognition</h3><p style="margin-bottom:6px">Recognition may be reviewed if substantial evidence subsequently establishes:</p><ul class="chk" data-list="False information|Forged documents|Material misrepresentation|Fraudulent claims|Serious misconduct|Other significant issues affecting the basis of the recognition"></ul><div class="bnote">Any such action should follow the applicable organisational process.</div></div>
  </div>
  <div class="card bar4 rv" style="margin-top:20px"><div class="ico">💳</div><h3>Fees</h3><p>If a particular honorary recognition programme involves any administrative, event, documentation or other applicable fee, the fee and terms should be clearly disclosed before payment.</p><div class="bnote">No payment should be represented as a guarantee of honorary recognition.</div></div>
</div></section>

<section class="s" id="faq"><div class="wrap">
  <div class="center rv"><span class="eyebrow">FAQ</span><h2 class="t">Frequently Asked Questions</h2></div>
  <div style="margin-top:28px" id="faqs"></div>
</div></section>

<section class="s alt"><div class="wrap">
  <div class="cta rv"><h2>{{ $sec('cta','title') }}</h2>
    <p>{{ $sec('cta','body') }}</p>
    <div class="acts"><a class="btn p" href="#apply">APPLY / NOMINATE NOW</a><a class="btn g" href="#categories">VIEW AWARD CATEGORIES</a><a class="btn g" href="{{ route('contact-us') }}">CONTACT US</a></div></div>
  <div class="notice rv" style="margin-top:34px"><h3>⚠ Important Notice</h3>
    <p>Honorary recognition is intended to acknowledge distinguished contribution, achievement or service.</p>
    <p>It does not automatically constitute a government award, statutory recognition, academic degree, professional licence, professional registration, employment entitlement or regulatory approval.</p>
    <p>All applications are subject to applicable eligibility requirements, verification and evaluation.</p></div>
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
const CATS=[["📘","Excellence in Education","For distinguished educational contribution.","Education"],["🩺","Healthcare Contribution","For meaningful contribution to healthcare-related development, education or awareness.","Healthcare"],["🧪","Allied Healthcare Contribution","For notable contribution to allied healthcare education, training or development.","Allied Healthcare"],["🛠️","Skill Development","For significant contribution towards skill development and vocational learning.","Skill Development"],["🔬","Research & Innovation","For notable research, innovation or knowledge-development contribution.","Research & Innovation"],["🤲","Social Service","For meaningful social and community contribution.","Social Service"],["🕊️","Humanitarian Contribution","For notable humanitarian or public-oriented service.","Humanitarian Contribution"],["🧭","Leadership","For distinguished leadership and positive impact.","Leadership"],["💡","Entrepreneurship","For notable entrepreneurial achievement and innovation.","Entrepreneurship"],["🏘️","Community Development","For sustained contribution towards community development.","Community Development"],["💼","Professional Excellence","For distinguished professional contribution.","Professional Excellence"],["✨","Special Honorary Recognition","For exceptional contributions that may not fit within a standard category.","Special Honorary Recognition"]];
const SEL=[["Application / Recommendation","Candidate is proposed."],["Preliminary Review","Basic information is checked."],["Documentation Review","Supporting documents are reviewed."],["Verification","Claims may be verified."],["Evaluation","Contribution is evaluated."],["Recommendation","Eligible candidates may be recommended for final consideration."],["Final Decision","The applicable authority/panel makes the final decision."],["Recognition","Selected candidates are informed and recognition is issued through the applicable process."]];
const EVAL=[["Distinguished Contribution","Importance and quality of contribution"],["Impact","Positive impact created"],["Experience","Relevant experience"],["Leadership","Leadership and initiative"],["Innovation","Creativity and innovation"],["Social Value","Benefit to society/community"],["Professional Excellence","Quality of professional contribution"],["Evidence","Verifiability of claims"],["Sustainability","Continuity of contribution"]];
const FAQ=@json($faqPairs);
$$("[data-list]").forEach(el=>el.innerHTML=el.dataset.list.split("|").map(t=>`<li>${t}</li>`).join(""));
$("#catg").innerHTML=CATS.map((c,i)=>`<article class="card hc rv" data-n="${String(i+1).padStart(2,"0")}"><div class="ico">${c[0]}</div><h3>Honorary Recognition for ${c[1]}</h3><p>${c[2]}</p><button type="button" data-cat="${c[3]}">Apply in this category →</button></article>`).join("");
$("#etab").innerHTML=EVAL.map(e=>`<tr><td>${e[0]}</td><td>${e[1]}</td></tr>`).join("");
$("#faqs").innerHTML=FAQ.map((f,i)=>`<div class="q rv"><button aria-expanded="false">${i+1}. ${f[0]}</button><div class="a">${f[1]}</div></div>`).join("");

/* interactive selection-process stepper (auto-plays, click to jump) */
$("#sp").innerHTML=SEL.map((s,i)=>`<button class="sn" role="tab" data-s="${i}"><b>${i+1}</b>${s[0]}<i></i></button>`).join("");
let si=0,timer=null,playing=true;
const reduce=matchMedia("(prefers-reduced-motion: reduce)").matches;
function showStep(i){si=i;$$(".sn").forEach((n,j)=>{n.classList.toggle("on",j===i);n.classList.toggle("done",j<i);n.classList.toggle("play",j===i&&playing);n.setAttribute("aria-selected",j===i)});$("#sdt").textContent=`${i+1}. ${SEL[i][0]}`;$("#sdp").textContent=SEL[i][1]}
function tick(){clearTimeout(timer);if(playing)timer=setTimeout(()=>{showStep((si+1)%SEL.length);tick()},4000)}
$("#sp").onclick=e=>{const b=e.target.closest(".sn");if(!b)return;playing=false;$("#splay").textContent="▶ Play";showStep(+b.dataset.s);clearTimeout(timer)};
$("#splay").onclick=()=>{playing=!playing;$("#splay").textContent=playing?"⏸ Pause":"▶ Play";showStep(si);tick()};
if(reduce)playing=false;showStep(0);tick();

/* ================= FORM ================= */
const STATES=L("Andaman and Nicobar Islands|Andhra Pradesh|Arunachal Pradesh|Assam|Bihar|Chandigarh|Chhattisgarh|Dadra and Nagar Haveli and Daman and Diu|Delhi|Goa|Gujarat|Haryana|Himachal Pradesh|Jammu and Kashmir|Jharkhand|Karnataka|Kerala|Ladakh|Lakshadweep|Madhya Pradesh|Maharashtra|Manipur|Meghalaya|Mizoram|Nagaland|Odisha|Puducherry|Punjab|Rajasthan|Sikkim|Tamil Nadu|Telangana|Tripura|Uttar Pradesh|Uttarakhand|West Bengal|Outside India");
const YN=L("Yes|No"),IMG="image/jpeg,image/png",DOC=".pdf,.jpg,.jpeg,.png,.doc,.docx";
const V=n=>{const e=document.querySelector(`[name="${n}"]:checked`)||document.querySelector(`[name="${n}"]`);return e?e.value:""};
const self=()=>V("hType")==="Self-Nomination", rec=()=>!!V("hType")&&!["Self-Nomination","{{ org_short('GAHSC') }} Recommendation"].includes(V("hType"));
const rifFns=[];
const STEPS=[
{n:"Application Type & Category",d:"Tell us how this application is being made and for which category.",f:[
 {sec:"Section A – Application Type"},
 {k:"hType",l:"Application Type",t:"radio",r:1,w:1,o:L("Self-Nomination|Third-Party Nomination|Institutional Recommendation|Organisational Recommendation|{{ org_short('GAHSC') }} Recommendation|Other")},
 {sec:"Section B – Honorary Recognition Category"},
 {k:"hcat",l:"Category",t:"select",r:1,w:1,o:L("Education|Healthcare|Allied Healthcare|Skill Development|Research & Innovation|Social Service|Humanitarian Contribution|Leadership|Entrepreneurship|Community Development|Professional Excellence|Special Honorary Recognition|Other")}]},
{n:"Candidate Information",d:"Details of the person being considered for honorary recognition.",f:[
 {sec:"Section C – Candidate Information"},
 {k:"nName",l:"Full Name",t:"text",r:1},{k:"nDob",l:"Date of Birth",t:"date"},
 {k:"nGender",l:"Gender",t:"radio",o:L("Male|Female|Other|Prefer not to say")},
 {k:"nPhoto",l:"Photograph",h:"JPG / JPEG / PNG, max 2 MB",t:"file",r:1,acc:IMG,max:2,img:1},
 {k:"nMobile",l:"Mobile Number",t:"tel",r:1},{k:"nEmail",l:"Email Address",t:"email",r:1},
 {k:"nAddr",l:"Address",t:"area",r:1,w:1},
 {k:"nCity",l:"City",t:"text",r:1},{k:"nDistrict",l:"District",t:"text"},
 {k:"nState",l:"State",t:"select",r:1,o:STATES},{k:"nCountry",l:"Country",t:"text",r:1,v:"India"},{k:"nPin",l:"PIN / ZIP Code",t:"text",r:1}]},
{n:"Education & Profession",d:"Educational background and professional profile.",f:[
 {sec:"Section D – Educational Background"},
 {k:"eduLevel",l:"Highest Qualification",t:"select",o:L("Class 10|Class 12|Diploma|Undergraduate|Postgraduate|Doctoral|Professional Qualification|Other")},
 {k:"qDet",l:"Qualification Details",t:"text"},{k:"inst",l:"Institution / University",t:"text"},{k:"spec",l:"Specialisation",t:"text"},
 {sec:"Section E – Professional Profile"},
 {k:"prof",l:"Current Profession",t:"text",r:1},{k:"org",l:"Organisation / Institution",t:"text"},{k:"desig",l:"Designation",t:"text"},
 {k:"exp",l:"Total Professional Experience",t:"select",o:L("Less than 1 Year|1–3 Years|3–5 Years|5–10 Years|10–15 Years|15–20 Years|20+ Years")},
 {k:"expertise",l:"Area of Expertise",t:"text",w:1}]},
{n:"Distinguished Contribution",d:"Describe the contribution for which honorary recognition is being requested.",f:[
 {sec:"Section F – Distinguished Contribution"},
 {k:"cTitle",l:"Title of Contribution",t:"text",r:1,w:1},
 {k:"cDet",l:"Detailed Contribution",h:"Describe the candidate's major achievements, service, professional contribution, research, innovation, leadership or other work for which honorary recognition is being requested.",t:"area",r:1,w:1},
 {k:"cDur",l:"Duration of Contribution",t:"text",w:1},{k:"cImpact",l:"Impact of Contribution",t:"area",r:1,w:1},{k:"cMajor",l:"Major Achievements",t:"area",w:1}]},
{n:"Community & Research",d:"Optional sections. Fill in only what is relevant.",f:[
 {sec:"Section G – Social / Community Contribution"},
 {k:"gComm",l:"Community Contribution",t:"area",w:1},{k:"gSoc",l:"Social Welfare Activities",t:"area",w:1},{k:"gHum",l:"Humanitarian Activities",t:"area",w:1},{k:"gBen",l:"Beneficiary / Community Information",t:"area",w:1},
 {sec:"Section H – Research & Innovation"},
 {k:"res",l:"Research / Innovation Experience",t:"radio",o:YN,w:1},
 {k:"rDet",l:"Research / Innovation Details",t:"area",w:1,show:()=>V("res")==="Yes"},{k:"rPub",l:"Publications / Projects",t:"area",w:1,show:()=>V("res")==="Yes"},{k:"rLink",l:"Relevant Link",t:"url",w:1,show:()=>V("res")==="Yes"}]},
{n:"Previous Recognition & Documents",d:"Upload genuine supporting documents. Only relevant documents should be submitted.",f:[
 {sec:"Section I – Previous Recognition"},
 {k:"prev",l:"Has the candidate previously received any awards or recognition?",t:"radio",o:YN,w:1},
 {k:"pName",l:"Award / Recognition Name",t:"text",show:()=>V("prev")==="Yes"},{k:"pOrg",l:"Awarding Organisation",t:"text",show:()=>V("prev")==="Yes"},
 {k:"pYear",l:"Year",t:"number",yr:1,show:()=>V("prev")==="Yes"},{k:"pDet",l:"Details",t:"area",show:()=>V("prev")==="Yes"},
 {sec:"Section J – Supporting Documents"},
 {k:"docs",l:"Supporting Documents",h:"Identity proof, CV/Resume, qualification, experience and registration documents, achievement certificates, awards, research publications, project documents, recommendation letters, community service evidence, media/publications, portfolio, other. Up to 10 files, max 5 MB each (PDF, JPG, PNG, DOC).",t:"file",multi:1,acc:DOC,max:5,w:1}]},
{n:"Recommender Details",d:"Required for third-party, institutional or organisational recommendations.",skip:()=>!rec()&&!!V("hType"),f:[
 {sec:"Section K – Recommender Details"},
 {k:"rName",l:"Recommender Name",t:"text",r:1},{k:"rOrg",l:"Organisation",t:"text"},{k:"rDes",l:"Designation",t:"text"},
 {k:"rRel",l:"Relationship with Candidate",t:"text",r:1},{k:"rMob",l:"Mobile Number",t:"tel",r:1},{k:"rEmail",l:"Email",t:"email",r:1},
 {k:"rStmt",l:"Recommendation Statement",h:"Why do you believe this candidate deserves honorary recognition?",t:"area",r:1,w:1}]},
{n:"Statement & Declaration",d:"Almost done. Please confirm and submit.",f:[
 {sec:"Section L – Candidate Statement"},
 {k:"cStmt",l:"Candidate Statement",h:"Briefly describe your professional journey, contribution and the reason you believe your work may be considered for honorary recognition. Required for self-nomination; optional for third-party nominations.",t:"area",w:1,rif:self},
 {sec:"Section M – Declaration & Consent"},
 {k:"decC",t:"consent",r:1,w:1,m:"Candidate declaration is required",l:"Candidate Declaration: I declare that the information submitted in this application is accurate and complete to the best of my knowledge."},
 {k:"decD",t:"consent",r:1,w:1,m:"Document declaration is required",l:"Document Declaration: I confirm that the documents submitted are genuine and relate to the candidate/application."},
 {k:"decV",t:"consent",r:1,w:1,m:"Verification consent is required",l:"Verification Consent: I understand that {{ org_short('GAHSC') }} may request additional information or verify the submitted information where appropriate."},
 {k:"terms",t:"consent",r:1,w:1,m:"Please accept the Terms & Conditions",l:"I agree to the applicable Honorary Awards Terms & Conditions."},
 {k:"priv",t:"consent",r:1,w:1,m:"Privacy acknowledgement is required",l:"I acknowledge the applicable privacy and data-handling provisions."}]}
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
  return`<div class="fld ${f.w?"full":""}" data-sf="${i}" ${f.r?"data-r":""} ${f.rif?`data-rif="${rifFns.push(f.rif)-1}"`:""}>${lab}${c}<div class="em"></div></div>`}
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
    else if(b.hasAttribute("data-r")||(b.dataset.rif&&rifFns[+b.dataset.rif]())){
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
const KEY="gahsc_honorary_draft";
function save(){try{const d={};new FormData($("#nf")).forEach((v,k)=>{if(typeof v==="string"&&!/^(decC|decD|decV|terms|priv)$/.test(k))(d[k]=d[k]||[]).push(v)});localStorage.setItem(KEY,JSON.stringify(d))}catch(e){}}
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
    const r=await fetch("{{ route('save-membership-form','honorary-award') }}",{method:"POST",headers:{"X-CSRF-TOKEN":CSRF,"Accept":"application/json"},body:fd});
    const res=await r.json().catch(()=>({}));
    if(!r.ok){const errs=res.errors?Object.values(res.errors).flat():[];throw new Error(errs.length?errs.join(" "):(res.message||"Submission failed."))}
    done(res.reference);
  }catch(err){alert("Submission failed. "+(err.message||"Please check your connection and try again."));}
};
function done(no){try{localStorage.removeItem(KEY)}catch(e){}$("#refno").textContent=no;$("#nf").style.display="none";$("#ok").style.display="block";$(".side").style.display="none";$(".shell").style.gridTemplateColumns="1fr";$(".formcard").scrollIntoView({behavior:"smooth"})}

$$(".q button").forEach(b=>b.onclick=()=>{const q=b.parentElement,a=q.querySelector(".a"),o=q.classList.toggle("open");a.style.maxHeight=o?a.scrollHeight+"px":0;b.setAttribute("aria-expanded",o)});
const io=new IntersectionObserver(es=>es.forEach(x=>{if(x.isIntersecting){x.target.classList.add("in");io.unobserve(x.target)}}),{threshold:.08});
$$(".rv").forEach((el,i)=>{el.style.transitionDelay=(i%3)*80+"ms";io.observe(el)});

$("#catg").addEventListener("click",e=>{const b=e.target.closest("[data-cat]");if(!b)return;$("#hcat").value=b.dataset.cat;save();$("#apply").scrollIntoView({behavior:"smooth"});$("#fc").classList.remove("flash");void $("#fc").offsetWidth;$("#fc").classList.add("flash");go(0,false)});
</script>

<x-whatsapp-button />
</body>
</html>
