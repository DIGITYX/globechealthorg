<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Become a Member | {{ org_name('Globe Allied Healthcare Skill Council') }}</title>
<meta name="csrf-token" content="{{ csrf_token() }}">
<meta name="description" content="Apply online for membership of {{ org_name('Globe Allied Healthcare Skill Council') }} ({{ org_short('GAHSC') }}).">
<link href="/lib/fonts/fonts.css" rel="stylesheet">
<link rel="stylesheet" href="{{ asset('assets/css/membership.css') }}?v=20261228a">
</head>
<body>
@php
    $sec = fn (string $key, string $field = '') => $content[$key][$field] ?? '';
    $items = fn (string $key) => array_map(
        fn ($i) => array_merge(['title' => '', 'text' => '', 'body' => '', 'note' => ''], $i),
        array_values(array_filter(
            $content[$key]['items'] ?? [],
            fn ($i) => trim((string) ($i['title'] ?? '')) !== ''
        ))
    );
    $hl = function (string $text, string $phrase): string {
        $safe = e($text);
        $phrase = e($phrase);
        return $phrase !== '' && str_contains($safe, $phrase)
            ? str_replace($phrase, '<span>' . $phrase . '</span>', $safe)
            : $safe;
    };
@endphp
<div class="bar"><div class="wrap">
  <a href="{{ url('/') }}" style="display:flex;align-items:center;text-decoration:none;min-width:0;"><img src="{{ brand_asset('assets/images/logo-web.png') }}" alt="{{ org_name('Globe Allied Healthcare Skill Council') }}"><x-org-name variant="ondark" /></a>
  <a class="back" href="{{ route('membership') }}">&larr; Back to Membership</a>
</div></div>

<header class="hero">
  <div class="blob b1"></div><div class="blob b2"></div><div class="ribbon"><i></i><i></i></div>
  <div class="wrap">
    <span class="tag">{{ $sec('hero', 'subtitle') }}</span>
    <h1>{!! $hl($sec('hero', 'title'), org_short('GAHSC')) !!}</h1>
    <p>{{ $sec('hero', 'body') }}</p>
    <div class="acts"><a class="btn green" href="#apply">Apply for Membership</a><a class="btn blue" href="{{ route('membership-benefits') }}">Membership Benefits</a><a class="btn orange" href="{{ route('contact-us') }}">Have Questions?</a></div>
  </div>
  <svg viewBox="0 0 1440 70" preserveAspectRatio="none"><path fill="#fffdee" d="M0 70V35C240 0 480 0 720 26s480 36 720 0v44z"/></svg>
</header>

<section class="s"><div class="wrap center">
  <div class="rv"><span class="eyebrow">{{ $sec('who', 'subtitle') }}</span><h2 class="t">{{ $sec('who', 'title') }}</h2>
    <p class="lead">{{ $sec('who', 'body') }}</p></div>
  <ul class="chips rv" style="margin:24px 0 16px">
    @foreach($items('who_chips') as $chip)<li>{{ $chip['title'] }}</li>@endforeach
  </ul>
  <p class="lead" style="font-size:13.5px">Membership approval remains subject to the applicable eligibility criteria and review process.</p>
  <div class="rv" style="margin-top:46px"><span class="eyebrow">{{ $sec('process', 'subtitle') }}</span><h2 class="t">{{ $sec('process', 'title') }}</h2></div>
  <div class="flow rv">
    @foreach($items('process_steps') as $step)<div class="fl">{{ $step['title'] }}</div>@endforeach
  </div>
</div></section>

<section class="s" id="apply" style="padding-top:20px"><div class="wrap">
  <div class="center rv" style="margin-bottom:28px"><span class="eyebrow">{{ $sec('form', 'subtitle') }}</span><h2 class="t">{{ $sec('form', 'title') }}</h2>
  <p class="lead">{{ $sec('form', 'body') }}</p></div>
  <div class="shell">
    <aside class="side rv"><h4>Your Progress</h4><div class="pbar"><i id="pb"></i></div><div class="pct" id="pct">Step 1 of 10</div><ul class="sl" id="sl"></ul>
      <div class="statusbox">
        <h5>Check Application Status</h5>
        <p>Already applied? Enter your reference number and the mobile number you applied with to see where the review has got to.</p>
        <form id="status-form" class="statusform" autocomplete="off">
          <input type="text" id="status-ref" name="reference" placeholder="e.g. {{ org_short('GAHSC') }}-MEM-{{ date('Y') }}-482913" aria-label="Application reference number" maxlength="40">
          <input type="tel" id="status-mobile" name="mobile" placeholder="Mobile number used on the form" aria-label="Mobile number" maxlength="20" inputmode="tel">
          <button type="submit" id="status-btn">Check</button>
        </form>
        <div class="statusresult" id="status-result" aria-live="polite"></div>
      </div>
    </aside>
    <div class="formcard rv">
      <form id="mf" novalidate></form>
      <div class="bnote" id="sferr" style="display:none;margin-top:14px;color:#a00;border-color:#e3b0b0;background:#fff5f5"></div>
      <div class="ok" id="ok">
        <div class="tick"><svg viewBox="0 0 24 24"><path d="M5 13l4 4L19 7"/></svg></div>
        <h3>Application Submitted Successfully</h3>
        <p>Thank you for applying for membership of {{ org_name('Globe Allied Healthcare Skill Council') }} ({{ org_short('GAHSC') }}). Your membership application has been successfully received.</p>
        <div class="ref">Application Reference No.<b id="refno">—</b></div>
        <p>Our team may review the information and documents submitted by you. If additional information or clarification is required, you may be contacted using the contact details provided in your application.</p>
        <h4 style="color:var(--maroon);margin-top:18px">What happens next?</h4>
        <div class="next"><span>Application Received</span><i>→</i><span>Review</span><i>→</i><span>Verification, if required</span><i>→</i><span>Decision</span><i>→</i><span>Membership Confirmation</span></div>
        <p style="font-size:13.5px">Please keep your Application Reference Number for future communication. You can check the progress of your application any time under <b>Your Progress &rarr; Check Application Status</b>, using this reference number and the mobile number you applied with.</p>
        <a class="btn m" href="{{ route('membership') }}" style="margin-top:12px">Return to Membership</a>
      </div>
    </div>
  </div>

  <div class="help rv"><h2>{{ $sec('help', 'title') }}</h2><p>{{ $sec('help', 'body') }}</p>
    <div class="acts"><a class="btn orange" href="{{ route('contact-us') }}">Contact Membership Support</a><a class="btn o" href="{{ route('membership-benefits') }}" style="background:transparent;color:#fff;border-color:rgba(255,255,255,.5)">Membership Benefits</a></div></div>
</div></section>
<footer><div style="margin-bottom:6px;display:flex;justify-content:center;"><x-org-name variant="inline" /></div>&copy; 2017-{{ date('Y') }} {{ org_name('Globe Allied Healthcare Skill Council') }}. All rights reserved.<div class="mt-2"><x-digityx-credit variant="light" /></div></footer>

<script>
const $=s=>document.querySelector(s),$$=s=>[...document.querySelectorAll(s)];
const ENDPOINT="{{ route('save-membership-application') }}",CSRF="{{ csrf_token() }}";
const WHO=[]; /* who chips are server-rendered */
const FLOW=[]; /* process steps are server-rendered */

/* ================= FORM DEFINITION =================
   t: text|email|tel|date|url|number|select|radio|check|file|area|tags|consent
   r: required, o: options, w: grid width ("full"), show: [fieldName, value] (conditional)  */
const L=s=>s.split("|");
const IMG="image/jpeg,image/png",DOC=".pdf,.jpg,.jpeg,.png";
/* Fees per category, set by the office. A category with no fee shows no payment
   step at all, so the form behaves exactly as it did before any fee existed. */
const FEES=@json($fees ?? []);
@php
    // The same fees doubled and quoted in dollars, worked out on the server so
    // the Council's rate stays in one place (Membership -> membership settings).
    $intlFees = [];
    foreach (($fees ?? []) as $cat => $amt) {
        $intlFees[$cat] = \App\Support\IntlFee::amount($amt);
    }
@endphp
const FEES_INTL=@json($intlFees);
const INTL_NOTE=@json(\App\Support\IntlFee::note());
const PAY_NOTE=@json($payNote ?? '');
@php
    // Built here rather than inline in @json: Blade's directive parser truncates an
    // argument that mixes nested arrays with a ternary, which silently produced
    // broken JavaScript.
    $bankJs = $bank ? [
        'holder' => $bank->holder_name,
        'bank' => $bank->bank_name,
        'ifsc' => $bank->ifsc_code,
        'account' => $bank->account_number,
        'qr' => $bank->qr_image ? asset('storage/' . $bank->qr_image) : '',
    ] : null;
@endphp
const BANK=@json($bankJs);
const feeNow=()=>{const c=document.querySelector('[name=category]');const f=c?FEES[c.value]:null;return (f===null||f===undefined||f==="")?null:Number(f)};
const feeDue=()=>{const f=feeNow();return (f!==null&&f>0)?f:null};

const STEPS=[
{n:"Applicant & Category",d:"Tell us who you are and which membership suits you.",f:[
 {k:"applicantType",l:"Applicant Type",t:"select",r:1,o:L("Individual|Student|Professional|Faculty / Educator|Trainer|Consultant|Researcher|Entrepreneur|Volunteer / Community Contributor|Organisation / Institution|Corporate / Industry|Other")},
 {k:"category",l:"Membership Category",t:"select",r:1,o:L("Student Member|Individual Member|Associate Member|Professional Member|Faculty / Educator Member|Consultant Member|Institutional Member|Corporate / Industry Member")},
 {k:"why",l:"Why do you want to become a member?",h:"Select one or more",t:"check",r:1,w:"full",o:L("Professional Networking|Knowledge Sharing|Career Development|Skill Development|Community Engagement|Volunteering|Professional Recognition|Academic Engagement|Industry Connect|Entrepreneurship|Research & Innovation|Other")}]},
{n:"Personal Information",d:"Please enter details as they appear on your identity document.",f:[
 {k:"name",l:"Full Name",t:"text",r:1,ac:"name"},{k:"father",l:"Father's / Guardian's Name",t:"text"},{k:"mother",l:"Mother's Name",t:"text"},
 {k:"dob",l:"Date of Birth",t:"date",r:1},{k:"gender",l:"Gender",t:"radio",o:L("Male|Female|Other|Prefer not to say")},
 {k:"photo",l:"Profile Photograph",h:"JPG / JPEG / PNG, max 2 MB. Recommended: recent professional photograph.",t:"file",r:1,acc:IMG,max:2,img:1}]},
{n:"Contact Information",d:"We will use these details to contact you about your application.",f:[
 {k:"mobile",l:"Mobile Number",t:"tel",r:1,ac:"tel"},{k:"whatsapp",l:"WhatsApp Number",t:"tel"},
 {k:"email",l:"Email Address",t:"email",r:1,ac:"email"},{k:"altEmail",l:"Alternate Email",t:"email"},
 {k:"address",l:"Communication Address",t:"area",r:1,w:"full"},
 {k:"city",l:"City",t:"text",r:1},{k:"district",l:"District",t:"text"},{k:"state",l:"State",t:"text",r:1},
 {k:"country",l:"Country",t:"text",r:1,v:"India"},{k:"pin",l:"PIN / ZIP Code",t:"text",r:1}]},
{n:"Educational Qualification",d:"Your highest completed or ongoing qualification.",f:[
 {k:"highestQual",l:"Highest Educational Qualification",t:"select",r:1,o:L("Class 10|Class 12|Diploma|Undergraduate|Postgraduate|Doctoral|Professional Qualification|Other")},
 {k:"course",l:"Qualification / Course Name",t:"text",r:1},{k:"spec",l:"Specialisation / Subject",t:"text"},
 {k:"institution",l:"Institution / University Name",t:"text",r:1},{k:"yearDone",l:"Year of Completion",t:"number",r:1},
 {k:"regNo",l:"Registration / Roll / Certificate Number",h:"Optional, where applicable",t:"text"}]},
{n:"Professional Information",d:"Tell us about your current work or study status.",f:[
 {k:"status",l:"Current Professional Status",t:"select",r:1,o:L("Student|Employed|Self-Employed|Entrepreneur|Consultant|Freelancer|Educator|Healthcare Professional|Allied Healthcare Professional|Researcher|Retired|Job Seeker|Other")},
 {k:"profession",l:"Profession / Occupation",t:"text",r:1},{k:"org",l:"Organisation / Institution Name",t:"text"},{k:"designation",l:"Designation",t:"text"},
 {k:"exp",l:"Years of Professional Experience",t:"select",o:L("Fresher|Less than 1 Year|1–3 Years|3–5 Years|5–10 Years|10+ Years")},
 {k:"profSpec",l:"Professional Specialisation",t:"text"},
 {k:"licNo",l:"Professional Registration / Licence Number",h:"Where applicable",t:"text"},{k:"licAuth",l:"Professional Registration Authority",h:"Where applicable",t:"text"}]},
{n:"Interests & Participation",d:"Help us understand how you would like to engage.",f:[
 {k:"areas",l:"Areas in Which You Would Like to Engage",h:"Select all that apply",t:"check",r:1,w:"full",o:L("Academic Activities|Healthcare & Allied Healthcare|Skill Development|Professional Development|Career Development|Industry Connect|Research|Innovation|Entrepreneurship|Community Service|Social Welfare|Volunteer Activities|Awareness Activities|Training & Mentoring|International Engagement|Awards & Recognition|Other")},
 {k:"participate",l:"How would you like to participate?",h:"Select all applicable",t:"check",w:"full",o:L("Attend Programmes|Participate in Workshops|Knowledge Sharing|Expert Sessions|Professional Networking|Volunteer Activities|Community Initiatives|Mentoring|Training|Research Activities|Industry Interaction|Entrepreneurship Activities|Award / Recognition Activities|Other")}]},
{n:"Skills & Experience",d:"All fields on this page are optional.",f:[
 {k:"skills",l:"Key Skills",h:"Type a skill and press Enter, or tap a suggestion",t:"tags",w:"full",o:L("Healthcare|Laboratory|Physiotherapy|Teaching|Training|Research|Digital Marketing|IT|Administration|Management|Communication|Counselling|Entrepreneurship|Social Work")},
 {k:"expertise",l:"Area of Expertise",t:"text"},{k:"languages",l:"Languages Known",t:"check",o:L("Bengali|Hindi|English|Other")},
 {k:"otherSkills",l:"Other Professional Skills",t:"text",w:"full"},
 {k:"achieve",l:"Professional / Academic Achievements",t:"area"},{k:"awards",l:"Awards / Recognition Received",t:"area"},
 {k:"community",l:"Community / Social Work Experience",t:"area"},{k:"volExp",l:"Volunteer Experience",t:"area"},
 {k:"research",l:"Research / Publication Experience",t:"area"},{k:"business",l:"Entrepreneurship / Business Experience",t:"area"}]},
{n:"Documents & Online Profile",d:"Required documents depend on your membership category. PDF, JPG or PNG, max 5 MB each.",f:[
 {k:"idType",l:"Identity Proof Type",t:"select",r:1,o:L("Aadhaar Card|Passport|Driving Licence|Voter ID|Other valid ID")},
 {k:"idFile",l:"Identity Proof Document",t:"file",r:1,acc:DOC,max:5},
 {k:"eduDoc",l:"Educational Qualification Document",h:"Where applicable",t:"file",acc:DOC,max:5},
 {k:"profDoc",l:"Professional Qualification / Registration Document",h:"Where applicable",t:"file",acc:DOC,max:5},
 {k:"expDoc",l:"Experience Certificate",h:"Where applicable",t:"file",acc:DOC,max:5},
 {k:"cv",l:"CV / Resume",h:"Recommended for professional / consultant applications",t:"file",acc:DOC,max:5},
 {k:"otherDoc",l:"Other Supporting Document",h:"Optional",t:"file",acc:DOC,max:5},
 {sec:"Online Profile (optional)"},
 {k:"linkedin",l:"LinkedIn Profile",t:"url"},{k:"website",l:"Personal / Professional Website",t:"url"},
 {k:"portfolio",l:"Portfolio / Professional Profile",t:"url"},{k:"social",l:"Social / Professional Profile",t:"url"},
 {note:"Please avoid submitting unnecessary personal or sensitive information through public-profile fields."}]},
{n:"Contribution, Volunteer & Consultant",d:"How would you like to give back to the community?",f:[
 {k:"contribute",l:"How can you contribute to {{ org_short('GAHSC') }}?",h:"Select one or more",t:"check",w:"full",o:L("Knowledge Sharing|Training|Mentoring|Professional Expertise|Community Service|Volunteering|Industry Networking|Career Guidance|Research|Innovation|Entrepreneurship|Event Support|Digital/Technology Support|Other")},
 {k:"contribDesc",l:"Please describe how you would like to contribute",t:"area",w:"full"},
 {k:"volunteer",l:"Are you interested in volunteering?",t:"radio",o:L("Yes|No|Maybe in future"),w:"full"},
 {k:"volAreas",l:"Preferred Volunteer Areas",t:"check",w:"full",show:["volunteer","Yes"],o:L("Community Service|Educational Support|Healthcare Awareness|Social Welfare|Skill Development|Event Support|Digital Support|Outreach Activities|Other")},
 {k:"availability",l:"Availability",t:"radio",w:"full",show:["volunteer","Yes"],o:L("Weekdays|Weekends|Both|Flexible")},
 {k:"consultant",l:"Are you interested in working with {{ org_short('GAHSC') }} as a Consultant?",t:"radio",o:L("Yes|No|Maybe in future"),w:"full"},
 {k:"consultAreas",l:"Area of Consultancy",t:"check",w:"full",show:["consultant","Yes"],o:L("Academic|Healthcare|Allied Healthcare|Skill Development|Training|Career|Industry|Research|Digital / Technology|Marketing|International Career / Education|Legal / Compliance|Other")},
 {k:"consultProfile",l:"Consultant Profile / Experience",t:"area",w:"full",show:["consultant","Yes"]},
 {note:"Detailed consultant application should be submitted through the separate Join as a Consultant form.",show:["consultant","Yes"]}]},
{n:"Payment & Declaration",d:"Almost done. Please confirm and submit.",f:[
 {sec:"Membership Fee"},
 {payinfo:1},
 {k:"payment_mode",l:"How did you pay?",t:"radio",r:1,w:"full",showFee:1,ov:[["qr","UPI / QR"],["bank_transfer","Bank transfer"]]},
 {k:"payment_reference",l:"UPI / Transaction reference number",t:"text",r:1,showFee:1},
 {k:"payment_date",l:"Date of payment",t:"date",r:1,showFee:1},
 {k:"payment_bank",l:"Bank / UPI app used",t:"text",showFee:1},
 {k:"payment_screenshot",l:"Payment screenshot or receipt",h:"PDF / JPG / JPEG / PNG, max 5 MB.",t:"file",r:1,showFee:1,acc:DOC,max:5},
 {sec:"Declaration & Consent"},
 {k:"commPref",l:"Preferred Communication Method",t:"radio",o:L("Email|Phone|WhatsApp|Any of the above")},
 {k:"prefLang",l:"Preferred Language",t:"radio",o:L("English|Bengali|Hindi|Other")},
 {k:"decl",t:"consent",r:1,w:"full",l:"I hereby declare that the information provided by me in this membership application is true, accurate, and complete to the best of my knowledge. I understand that {{ org_short('GAHSC') }} may request supporting documents or clarification for verification purposes.",m:"Please accept the declaration"},
 {k:"terms",t:"consent",r:1,w:"full",l:"I have read and agree to the applicable Membership Terms & Conditions, policies, and requirements of {{ org_name('Globe Allied Healthcare Skill Council') }}.",m:"Please accept the Terms & Conditions"},
 {k:"privacy",t:"consent",r:1,w:"full",l:"I consent to the processing and use of the information submitted by me for membership administration, verification, communication, and relevant member-related activities, subject to the applicable privacy policy.",m:"Privacy consent is required"},
 {k:"commConsent",t:"consent",w:"full",l:"I agree to receive relevant communications regarding membership, programmes, activities, opportunities, recognition initiatives, and other applicable {{ org_short('GAHSC') }} updates. (Optional)"},
 {sec:"Applicant Confirmation"},
 {k:"signName",l:"Applicant Name",t:"text",r:1},{k:"signDate",l:"Date",t:"date",r:1},{k:"place",l:"Place",t:"text",r:1}]}
];

/* ================= RENDER ================= */
const esc=s=>String(s).replace(/[&<>"]/g,c=>({"&":"&amp;","<":"&lt;",">":"&gt;",'"':"&quot;"}[c]));
function field(f){
  if(f.sec)return`<div class="sec">${f.sec}</div>`;
  if(f.note)return`<div class="note full cond-wrap" ${f.show?`data-show="${f.show[0]}|${f.show[1]}"`:""}>${f.note}</div>`;
  if(f.payinfo)return`<div class="note full cond-wrap" data-show-fee="1" id="payinfo"></div>`;
  const cond=f.show?` cond" data-show="${f.show[0]}|${f.show[1]}`:(f.showFee?` cond" data-show-fee="1`:"");
  const lab=`<label class="lb" for="${f.k}">${f.l||""}${f.r?' <span class="rq">*</span>':""}${f.h?`<span class="hint">${f.h}</span>`:""}</label>`;
  let c="";
  switch(f.t){
   case"select":c=`<select id="${f.k}" name="${f.k}"><option value="">Select…</option>${f.o.map(o=>`<option>${o}</option>`).join("")}</select>`;break;
   case"area":c=`<textarea id="${f.k}" name="${f.k}"></textarea>`;break;
   case"radio":c=`<div class="opts">${(f.ov||f.o.map(o=>[o,o])).map(([v,lb])=>`<label class="opt"><input type="radio" name="${f.k}" value="${v}"><span>${lb}</span></label>`).join("")}</div>`;break;
   case"check":c=`<div class="opts">${f.o.map(o=>`<label class="opt"><input type="checkbox" name="${f.k}" value="${o}"><span>${o}</span></label>`).join("")}</div>`;break;
   case"file":c=`<div class="upl" data-max="${f.max}" data-img="${f.img||""}"><b>Click to upload</b> or drag &amp; drop<span class="fn"></span><input type="file" name="${f.k}" id="${f.k}" accept="${f.acc}"></div>`;break;
   case"tags":c=`<div class="tagbox" id="tb_${f.k}"><input type="text" id="${f.k}" placeholder="Add a skill and press Enter"></div><div class="sugg">${f.o.map(o=>`<button type="button" data-tag="${o}">+ ${o}</button>`).join("")}</div><input type="hidden" name="${f.k}">`;break;
   case"consent":return`<div class="fld ${f.w||""}${cond}"><label class="cons"><input type="checkbox" name="${f.k}" ${f.r?"data-req":""}><span>${f.l}</span></label><div class="em">${f.m||""}</div></div>`;
   default:c=`<input type="${f.t}" id="${f.k}" name="${f.k}" ${f.v?`value="${f.v}"`:""} ${f.ac?`autocomplete="${f.ac}"`:""} ${f.t==="tel"?'inputmode="tel"':""}>`;
  }
  return`<div class="fld ${f.w||""}${cond}" data-k="${f.k}" ${f.r?"data-r":""}>${lab}${c}<div class="em"></div></div>`}
$("#mf").innerHTML=STEPS.map((s,i)=>`<section class="step ${i?"":"on"}" data-i="${i}"><h3>${s.n}</h3><p class="sub">${s.d}</p><div class="grid">${s.f.map(field).join("")}</div>
 ${i===STEPS.length-1?`<div class="review" style="margin-top:12px"><b>Please review all information carefully before submitting your application.</b> Once submitted, certain information may not be editable without contacting the membership administration team.</div>`:""}
 <div class="nav">${i?`<button type="button" class="btn o" data-prev>← Back</button>`:"<span></span>"}${i<STEPS.length-1?`<button type="button" class="btn m" data-next>Save &amp; Continue →</button>`:`<button type="submit" class="btn m">SUBMIT MEMBERSHIP APPLICATION</button>`}</div></section>`).join("");
$("#sl").innerHTML=STEPS.map((s,i)=>`<li data-g="${i}"><b>${i+1}</b>${s.n}</li>`).join("");
$("#signDate").value=new Date().toISOString().slice(0,10);

/* ================= BEHAVIOUR ================= */
let cur=0;
function show(i,sc=true){cur=i;$$(".step").forEach((s,j)=>s.classList.toggle("on",j===i));
  $$("#sl li").forEach((li,j)=>{li.classList.toggle("on",j===i);li.classList.toggle("done",j<i)});
  $("#pb").style.width=(i/(STEPS.length)*100)+"%";$("#pct").textContent=`Step ${i+1} of ${STEPS.length}`;
  if(sc)$(".formcard").scrollIntoView({behavior:"smooth",block:"start"})}
function cond(){$$("[data-show]").forEach(el=>{const[k,v]=el.dataset.show.split("|"),ch=document.querySelector(`[name=${k}]:checked`);const on=ch&&ch.value===v;el.classList.toggle("show",!!on);if(el.classList.contains("cond-wrap"))el.style.display=on?"block":"none";el.querySelectorAll("input,select,textarea").forEach(x=>x.disabled=!on)});
  // Payment fields follow the fee for the chosen category, not a radio button.
  const due=feeDue();
  $$("[data-show-fee]").forEach(el=>{
    el.classList.toggle("show",due!==null);
    if(el.classList.contains("cond-wrap"))el.style.display=due!==null?"block":"none";
    el.querySelectorAll("input,select,textarea").forEach(x=>x.disabled=due===null);
  });
  const pi=$("#payinfo");
  if(pi&&due!==null){
    const amt=due.toLocaleString("en-IN",{minimumFractionDigits:2,maximumFractionDigits:2});
    const c=document.querySelector('[name=category]'),intl=c?FEES_INTL[c.value]:null;
    pi.innerHTML=`<b>Membership fee for this category: &#8377;${amt}</b>`
      +(intl?`<div style="margin-top:8px"><b>Applicants outside India: ${esc(intl)}</b><br><span style="opacity:.75">${esc(INTL_NOTE)}</span></div>`:"")
      +(BANK?`<div style="margin-top:8px">Pay by UPI / QR or bank transfer, then fill in the details below and upload the receipt.</div>`
        +`<div style="margin-top:8px">${BANK.qr?`<img src="${esc(BANK.qr)}" alt="Payment QR code" style="max-height:200px;border:1px solid #e6d8c2;border-radius:12px;padding:6px;background:#fff">`:""}</div>`
        +`<div style="margin-top:8px"><b>Account holder:</b> ${esc(BANK.holder||"—")}<br><b>Bank:</b> ${esc(BANK.bank||"—")}<br><b>IFSC:</b> ${esc(BANK.ifsc||"—")}<br><b>Account no:</b> ${esc(BANK.account||"—")}</div>`
        :`<div style="margin-top:8px">Payment details are not published yet. Please contact the Council office before paying.</div>`)
      +(PAY_NOTE?`<div style="margin-top:8px">${esc(PAY_NOTE)}</div>`:"");
  }
  $$(".cond-wrap").forEach(el=>{if(!el.dataset.show&&!el.dataset.showFee)el.style.display="block"})}
$("#mf").addEventListener("change",e=>{cond();save()});$("#mf").addEventListener("input",save);cond();
$("#mf").addEventListener("click",e=>{
  if(e.target.closest("[data-next]")){if(validate(cur))show(cur+1)}
  if(e.target.closest("[data-prev]"))show(cur-1);
});
$("#sl").onclick=e=>{const li=e.target.closest("li.done");if(li)show(+li.dataset.g)};

/* validation */
const rx={email:v=>/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(v),tel:v=>/^[6-9]\d{9}$/.test(v.replace(/[\s+\-]|^91/g,"")),url:v=>/^https?:\/\/\S+\.\S+/.test(v)};
function setErr(box,msg){box.classList.toggle("err",!!msg);const em=box.querySelector(".em");if(em&&msg)em.textContent=msg}
function validate(i){
  let ok=true,first=null;
  $$(`.step[data-i="${i}"] .fld`).forEach(box=>{
    if(box.classList.contains("cond")&&!box.classList.contains("show")){setErr(box,"");return}
    const inp=box.querySelectorAll("input,select,textarea"),el=inp[0];let msg="";
    if(box.querySelector(".cons")){const cb=box.querySelector("input");if(cb.hasAttribute("data-req")&&!cb.checked)msg=box.querySelector(".em").textContent||"Required"}
    else if(box.hasAttribute("data-r")){
      const t=el.type;
      if(t==="radio"||t==="checkbox"){if(!box.querySelector(":checked"))msg="Please select at least one option"}
      else if(t==="file"){if(!el.files.length)msg="Please upload this document"}
      else if(!el.value.trim())msg="This field is required"}
    if(!msg&&el&&el.value&&el.type!=="file"){
      if(el.type==="email"&&!rx.email(el.value))msg="Enter a valid email address";
      if(el.type==="tel"&&!rx.tel(el.value))msg="Enter a valid 10-digit mobile number";
      if(el.type==="url"&&!rx.url(el.value))msg="Enter a full link starting with https://";
      if(el.name==="dob"&&new Date(el.value)>new Date())msg="Date of birth cannot be in the future";
      if(el.name==="yearDone"&&(el.value<1950||el.value>2035))msg="Enter a valid year";
      if(el.name==="pin"&&$("#country").value.trim().toLowerCase()==="india"&&!/^\d{6}$/.test(el.value))msg="Enter a valid 6-digit PIN code"}
    setErr(box,msg);if(msg){ok=false;first=first||box}});
  if(first)first.scrollIntoView({behavior:"smooth",block:"center"});return ok}
$("#mf").addEventListener("input",e=>{const b=e.target.closest(".fld");b&&b.classList.remove("err")});

/* file upload */
$$(".upl").forEach(u=>{const inp=u.querySelector("input"),fn=u.querySelector(".fn"),max=+u.dataset.max*1048576;
  const set=f=>{const box=u.closest(".fld");
    if(f.size>max){inp.value="";fn.textContent="";setErr(box,`File is larger than ${u.dataset.max} MB`);return}
    if(!new RegExp("\\.("+inp.accept.replace(/\./g,"").replace(/,/g,"|").replace(/image\/jpeg\|image\/png/,"jpe?g|png")+")$","i").test(f.name)){inp.value="";fn.textContent="";setErr(box,"This file type is not allowed");return}
    setErr(box,"");fn.textContent="✓ "+f.name;u.querySelector("img")?.remove();
    if(u.dataset.img){const im=new Image();im.src=URL.createObjectURL(f);u.appendChild(im)}};
  u.onclick=e=>{if(e.target!==inp)inp.click()};inp.onchange=()=>inp.files[0]&&set(inp.files[0]);
  ["dragover","dragenter"].forEach(ev=>u.addEventListener(ev,e=>{e.preventDefault();u.classList.add("over")}));
  ["dragleave","drop"].forEach(ev=>u.addEventListener(ev,e=>{e.preventDefault();u.classList.remove("over")}));
  u.addEventListener("drop",e=>{const f=e.dataTransfer.files[0];if(f){const dt=new DataTransfer();dt.items.add(f);inp.files=dt.files;set(f)}})});

/* skill tags */
let tags=[];function drawTags(){const tb=$("#tb_skills");tb.querySelectorAll(".tg").forEach(x=>x.remove());tags.forEach(t=>{const s=document.createElement("span");s.className="tg";s.innerHTML=`${esc(t)}<button type="button" aria-label="Remove">×</button>`;s.querySelector("button").onclick=()=>{tags=tags.filter(x=>x!==t);drawTags();save()};tb.insertBefore(s,$("#skills"))});document.querySelector("[name=skills][type=hidden]").value=tags.join(", ")}
function addTag(v){v=v.trim();if(v&&!tags.some(t=>t.toLowerCase()===v.toLowerCase())){tags.push(v);drawTags();save()}}
$("#skills").addEventListener("keydown",e=>{if(e.key==="Enter"||e.key===","){e.preventDefault();addTag(e.target.value);e.target.value=""}});
$("#skills").addEventListener("blur",e=>{addTag(e.target.value);e.target.value=""});
$$("[data-tag]").forEach(b=>b.onclick=()=>addTag(b.dataset.tag));

/* draft autosave (text fields only, never files) */
const KEY="gahsc_member_draft";
function save(){try{const d={};new FormData($("#mf")).forEach((v,k)=>{if(typeof v==="string"&&!/^(decl|terms|privacy)$/.test(k)){(d[k]=d[k]||[]).push(v)}});localStorage.setItem(KEY,JSON.stringify(d))}catch(e){}}
function restore(){try{const d=JSON.parse(localStorage.getItem(KEY)||"{}");Object.entries(d).forEach(([k,vals])=>{const els=$$(`[name="${k}"]`);if(!els.length)return;
  if(els[0].type==="radio"||els[0].type==="checkbox")els.forEach(x=>x.checked=vals.includes(x.value));
  else if(els[0].type==="hidden"&&k==="skills"){tags=vals[0]?vals[0].split(", "):[];drawTags()}
  else if(els[0].type!=="file")els[0].value=vals[0]});cond()}catch(e){}}
restore();

/* submit: group repeated checkbox names into key[] so Laravel keeps all values */
function groupedFormData(form){
  const fd=new FormData(form),out=new FormData(),counts={};
  for(const [k,v] of fd.entries()){
    if(typeof v!=="string"){out.append(k,v);continue}
    if(!counts[k]){counts[k]=1;out.append(k,v);continue}
    if(counts[k]===1){const prev=out.get(k);out.delete(k);out.append(k+"[]",prev)}
    out.append(k+"[]",v);counts[k]++;
  }
  return out;
}
const errBox=msg=>{const e=$("#sferr");e.innerHTML=msg;e.style.display=msg?"block":"none"};
$("#mf").onsubmit=async e=>{
  e.preventDefault();
  for(let i=0;i<STEPS.length;i++){if(!validate(i)){show(i);setTimeout(()=>validate(i),50);return}}
  const btn=e.target.querySelector('button[type="submit"]');
  if(btn){btn.disabled=true;btn.textContent="Submitting…"}
  errBox("");
  try{
    const r=await fetch(ENDPOINT,{method:"POST",headers:{"X-CSRF-TOKEN":CSRF,"Accept":"application/json"},body:groupedFormData(e.target)});
    const res=await r.json().catch(()=>({}));
    if(!r.ok){
      const errs=res.errors?Object.values(res.errors).flat():[];
      throw new Error(errs.length?errs.join(" "):(res.message||"Submission failed. Please check your details and try again."))
    }
    try{localStorage.removeItem(KEY)}catch(err){}
    showDone(res.reference);
  }catch(err){
    errBox("<b>Submission failed.</b> "+esc(err.message||"Please check your connection and try again."));
    if(btn){btn.disabled=false;btn.textContent="SUBMIT MEMBERSHIP APPLICATION"}
    $("#sferr").scrollIntoView({behavior:"smooth",block:"center"});
  }
};
function showDone(no){$("#refno").textContent=no||"—";$("#mf").style.display="none";$("#ok").style.display="block";$("#sl").style.display="none";$("#pb").style.width="100%";$("#pct").textContent="Submitted \u2713";if(no){$("#status-ref").value=no}$(".formcard").scrollIntoView({behavior:"smooth"})}

/* ===== status check (Your Progress) ===== */
const STATUS_ENDPOINT="{{ route('membership-application-status') }}";
const SF=$("#status-form"),SR=$("#status-result");
SF.onsubmit=async e=>{
 e.preventDefault();
 const ref=($("#status-ref").value||"").trim(),mob=($("#status-mobile").value||"").trim();
 if(!ref||!mob){SR.innerHTML='<div class="scard">Please enter both your reference number and your mobile number.</div>';return}
 const btn=$("#status-btn");btn.disabled=true;btn.textContent="Checking\u2026";SR.innerHTML='<div class="scard">Checking your application\u2026</div>';
 try{
  const r=await fetch(STATUS_ENDPOINT+"?reference="+encodeURIComponent(ref)+"&mobile="+encodeURIComponent(mob),{headers:{"Accept":"application/json"}});
  const res=await r.json().catch(()=>({}));
  if(!r.ok){SR.innerHTML=`<div class="scard">${esc(res.message||"No application found for that reference number and mobile number.")}</div>`;return}
  const d=res.data||{},k=d.status||"pending";
  SR.innerHTML=`<div class="scard">
   <div><span class="st-pill st-${esc(k)}">${esc(d.status_label||k)}</span></div>
   <div style="margin-top:8px"><b>${esc(d.name||"")}</b><br>${esc(d.type_label||"")}${d.category?" &middot; "+esc(d.category):""}</div>
   <div style="margin-top:6px">Reference: ${esc(d.reference||ref)}</div>
   <div style="margin-top:6px">Submitted: ${esc(d.submitted_at||"\u2014")}</div>
   ${d.membership_no?`<div style="margin-top:6px">Membership No: <span class="appid">${esc(d.membership_no)}</span></div>`:""}
   ${d.decided_at?`<div style="margin-top:6px">Reviewed: ${esc(d.decided_at)}</div>`:""}
   ${d.certificate_url?`<div style="margin-top:10px"><a href="${esc(d.certificate_url)}" target="_blank" rel="noopener" style="display:inline-block;background:var(--maroon);color:#fff;padding:8px 14px;border-radius:10px;font-weight:700;text-decoration:none">View / print certificate</a></div>`:""}
   ${d.review_note?`<div style="margin-top:6px">Remark: ${esc(d.review_note)}</div>`:""}
   ${k==="pending"?`<div style="margin-top:8px">Your application is awaiting review. This box shows the decision as soon as the Council records it.</div>`:""}
  </div>`;
 }catch(err){SR.innerHTML='<div class="scard">Could not check the status right now. Please try again.</div>'}
 finally{btn.disabled=false;btn.textContent="Check"}
};

/* reveal */
const io="IntersectionObserver"in window?new IntersectionObserver(es=>es.forEach(x=>{if(x.isIntersecting){x.target.classList.add("in");io.unobserve(x.target)}}),{threshold:.08}):null;
$$(".rv").forEach(el=>io?io.observe(el):el.classList.add("in"));show(0,false);
</script>
<x-whatsapp-button />
</body>
</html>
