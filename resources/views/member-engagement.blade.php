<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Member Engagement | {{ org_name('Globe Allied Healthcare Skill Council') }}</title>
<meta name="csrf-token" content="{{ csrf_token() }}">
<meta name="description" content="Connect, participate, contribute and grow with {{ org_short('GAHSC') }} member engagement activities.">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="/lib/fonts/fonts.css" rel="stylesheet">
<link rel="stylesheet" href="{{ asset('assets/css/membership.css') }}">
</head>
<body>
@php
    $sec = fn (string $key, string $field = '') => $content[$key][$field] ?? '';
    $items = fn (string $key) => array_map(
        fn ($i) => array_merge(['title' => '', 'text' => '', 'body' => '', 'note' => ''], $i),
        array_values(array_filter(
            $content[$key]['items'] ?? [],
            fn ($i) => trim((string) ($i['title'] ?? '')) !== '' || trim((string) ($i['body'] ?? '')) !== '' || trim((string) ($i['text'] ?? '')) !== ''
        ))
    );
    $lines = fn ($text) => array_values(array_filter(array_map('trim', preg_split('/\r?\n/', (string) $text)), fn ($v) => $v !== ''));
    $hl = function (string $text, string $phrase): string {
        $safe = e($text);
        $phrase = e($phrase);
        return $phrase !== '' && str_contains($safe, $phrase)
            ? str_replace($phrase, '<span>' . $phrase . '</span>', $safe)
            : $safe;
    };

    $areaIcons = ['🎓', '💼', '🛠️', '🔬', '🌱', '❤️'];
    $wayIcons = ['💡', '🤝', '👥', '🧭', '❤️', '👨‍💼', '📅'];
    $guideIcons = ['🗂️', '🏆', '🤝', '©️', '🔒', '⚠️'];
    $journeyIcons = ['🪪', '🧭', '🎟️', '💡', '🔗', '🌱', '🏅'];

    $contactIcons = ['📍', '📞', '✉️', '🌐'];
    $contactTitles = ['Address', 'Phone', 'Email', 'Website'];
    $contactValues = [
        trim((string) ($adminInfo->address ?? '')),
        trim((string) ($adminInfo->phone ?? '')),
        trim((string) ($adminInfo->email ?? '')),
        trim((string) ($adminInfo->website ?? '')),
    ];
    $contactCards = [];
    foreach ($contactValues as $i => $text) {
        $href = null;
        if ($i === 1 && $text !== '') {
            $href = 'tel:' . preg_replace('/[^+\d]/', '', $text);
        } elseif ($i === 2 && $text !== '') {
            $href = 'mailto:' . $text;
        } elseif ($i === 3 && $text !== '') {
            $href = preg_match('#^https?://#i', $text) ? $text : 'https://' . $text;
        }
        $contactCards[] = [$contactIcons[$i], $contactTitles[$i], $text !== '' ? $text : '—', $href];
    }
@endphp
<div class="bar"><div class="wrap">
  <a href="{{ url('/') }}" style="display:flex;align-items:center;text-decoration:none;min-width:0;"><img src="{{ brand_asset('assets/images/logo-web.png') }}" alt="{{ org_name('Globe Allied Healthcare Skill Council') }}"><x-org-name variant="ondark" /></a>
  <a class="back" href="{{ route('membership') }}">&larr; Back to Membership</a>
</div></div>

<header class="hero">
  <div class="blob b1"></div><div class="blob b2"></div><div class="ribbon"><i></i><i></i></div>
  <div class="wrap">
    <span class="tag">{{ $sec('hero', 'subtitle') }}</span>
    <h1>{!! $hl($sec('hero', 'title'), 'Engagement') !!}</h1>
    <p>{{ $sec('hero', 'body') }}</p>
    <div class="acts"><a class="btn p" href="#interest">Register Your Interest</a><a class="btn g" href="#levels">Explore Participation Levels</a></div>
    <div class="motto">@foreach($items('motto') as $word)<span>{{ $word['title'] }}</span>@endforeach</div>
  </div>
  <svg viewBox="0 0 1440 70" preserveAspectRatio="none"><path fill="#fffdee" d="M0 70V35C240 0 480 0 720 26s480 36 720 0v44z"/></svg>
</header>

<nav class="sub" id="sub"><div class="wrap">
  <a href="#what">Overview</a><a href="#areas">Areas</a><a href="#ways">Ways to Engage</a><a href="#levels">Levels</a><a href="#journey">Journey</a><a href="#interest">Interest Form</a><a href="#rules">Guidelines</a><a href="#faq">FAQ</a><a href="#contact">Contact</a>
  <a class="ap" href="#interest">Register Interest</a>
</div></nav>

<section class="s" id="what"><div class="wrap">
  <div class="split">
    <div class="rv"><span class="eyebrow">{{ $sec('what', 'subtitle') }}</span><h2 class="t">{{ $sec('what', 'title') }}</h2>
      <p class="lead">{{ $sec('what', 'body') }}</p>
      <p class="lead" style="margin-top:12px">Members may participate according to their:</p>
      <ul class="chips" style="justify-content:flex-start;margin-top:14px">@foreach($items('participate_chips') as $chip)<li>{{ $chip['title'] }}</li>@endforeach</ul></div>
    <div class="card rv"><span class="eyebrow">{{ $sec('objectives', 'subtitle') }}</span><h3>{{ $sec('objectives', 'title') }}</h3>
      <ul class="chk two">@foreach($items('objective_items') as $item)<li>{{ $item['title'] }}</li>@endforeach</ul></div>
  </div>
  <div class="center rv" style="margin-top:56px"><span class="eyebrow">{{ $sec('who', 'subtitle') }}</span><h2 class="t">{{ $sec('who', 'title') }}</h2></div>
  <ul class="chips rv" style="margin-top:18px">@foreach($items('who_chips') as $chip)<li>{{ $chip['title'] }}</li>@endforeach</ul>
  <p class="lead center" style="margin-top:14px;font-size:13.5px">Specific activities may have additional eligibility requirements.</p>
</div></section>

<section class="s alt" id="areas"><div class="wrap">
  <div class="center rv"><span class="eyebrow">{{ $sec('areas', 'subtitle') }}</span><h2 class="t">{{ $sec('areas', 'title') }}</h2><p class="lead">{{ $sec('areas', 'body') }}</p></div>
  <div class="grid g3" style="margin-top:32px">
    @foreach($items('area_cards') as $i => $card)
    <article class="card bar4 rv"><div class="ico">{{ $areaIcons[$i] ?? '🎓' }}</div><h3>{{ $card['title'] }}</h3>
      <ul class="chk">@foreach($lines($card['body'] ?? '') as $line)<li>{{ $line }}</li>@endforeach</ul></article>
    @endforeach
  </div>
</div></section>

<section class="s" id="ways"><div class="wrap">
  <div class="center rv"><span class="eyebrow">{{ $sec('ways', 'subtitle') }}</span><h2 class="t">{{ $sec('ways', 'title') }}</h2></div>
  <div class="grid g3" style="margin-top:32px">
    @foreach($items('way_cards') as $i => $card)
    <article class="card bar4 rv"><div class="ico">{{ $wayIcons[$i] ?? '💡' }}</div><h3>{{ $card['title'] }}</h3>
      <p style="margin-bottom:8px">{{ $card['text'] ?? '' }}</p>
      <ul class="chk">@foreach($lines($card['body'] ?? '') as $line)<li>{{ $line }}</li>@endforeach</ul>
      @if(trim($card['note'] ?? '') !== '')<div class="bnote">{{ $card['note'] }}</div>@endif</article>
    @endforeach
  </div>
</div></section>

<section class="s alt" id="levels"><div class="wrap">
  <div class="center rv"><span class="eyebrow">{{ $sec('levels', 'subtitle') }}</span><h2 class="t">{{ $sec('levels', 'title') }}</h2><p class="lead">{{ $sec('levels', 'body') }}</p></div>
  <div class="stairs rv">
    @foreach($items('level_cards') as $i => $level)
    <div class="lv"><b>Level {{ $i + 1 }}</b><h4>{{ $level['title'] }}</h4><p>{{ $level['text'] }}</p></div>
    @endforeach
  </div>
</div></section>

<section class="s" id="journey"><div class="wrap">
  <div class="center rv"><span class="eyebrow">{{ $sec('journey', 'subtitle') }}</span><h2 class="t">{{ $sec('journey', 'title') }}</h2></div>
  <div class="ejr rv">
    @foreach($items('journey_steps') as $i => $step)
    <div class="js"><div class="dot">{{ $journeyIcons[$i] ?? '🪪' }}</div><h4>{{ $step['title'] }}</h4><p>{{ $step['text'] }}</p></div>
    @endforeach
  </div>
</div></section>

<section class="s alt" id="interest"><div class="wrap">
  <div class="center rv"><span class="eyebrow">{{ $sec('form', 'subtitle') }}</span><h2 class="t">{{ $sec('form', 'title') }}</h2><p class="lead">{{ $sec('form', 'body') }}</p></div>
  <div class="formcard rv">
    <form id="ef" novalidate></form>
    <div class="bnote" id="eferr" style="display:none;margin-top:14px;color:#a00;border-color:#e3b0b0;background:#fff5f5"></div>
    <div class="ok" id="ok"><div class="tick"><svg viewBox="0 0 24 24"><path d="M5 13l4 4L19 7"/></svg></div>
      <h3>Engagement Interest Submitted Successfully</h3>
      <p>Thank you for expressing your interest in participating in {{ org_short('GAHSC') }} activities. Your engagement request has been received successfully.</p>
      <div class="ref">Reference No.<b id="refno">—</b></div>
      <p>Our team may review your information and contact you regarding suitable opportunities.</p>
      <div class="bnote" style="max-width:560px;margin:14px auto;text-align:left"><b>Note:</b> Submission of this form does not guarantee selection, appointment, consultancy, volunteering, participation in a specific programme or any other engagement opportunity.</div>
      <a class="btn m" href="{{ route('membership') }}" style="margin-top:8px">Return to Membership</a></div>
  </div>
</div></section>

<section class="s" id="rules"><div class="wrap">
  <div class="center rv"><span class="eyebrow">{{ $sec('guidelines', 'subtitle') }}</span><h2 class="t">{{ $sec('guidelines', 'title') }}</h2></div>
  <div class="grid g2" style="margin-top:30px">
    @foreach($items('guideline_cards') as $i => $card)
    <article class="card bar4 rv"><div class="ico">{{ $guideIcons[$i] ?? '🗂️' }}</div><h3>{{ $card['title'] }}</h3>
      <p style="margin-bottom:8px">{{ $card['text'] ?? '' }}</p>
      <ul class="chk two{{ $i === 5 ? ' x' : '' }}">@foreach($lines($card['body'] ?? '') as $line)<li>{{ $line }}</li>@endforeach</ul>
      @if(trim($card['note'] ?? '') !== '')<div class="bnote">{{ $card['note'] }}</div>@endif</article>
    @endforeach
  </div>
</div></section>

<section class="s alt" id="faq"><div class="wrap">
  <div class="center rv"><span class="eyebrow">{{ $sec('faq', 'subtitle') }}</span><h2 class="t">{{ $sec('faq', 'title') }}</h2></div>
  <div style="margin-top:28px">
    @foreach($items('faqs') as $i => $faq)
    <div class="q rv"><button type="button" aria-expanded="false">{{ $i + 1 }}. {{ $faq['title'] }}</button><div class="a">{{ $faq['text'] }}</div></div>
    @endforeach
  </div>
</div></section>

<section class="s" id="contact"><div class="wrap">
  <div class="cta rv"><h2>{{ $sec('cta', 'title') }}</h2><p>{{ $sec('cta', 'body') }}</p>
    <div class="flow">JOIN → PARTICIPATE → CONTRIBUTE → COLLABORATE → GROW</div>
    <div class="acts"><a class="btn p" href="{{ route('become-a-member') }}">BECOME A MEMBER</a><a class="btn g" href="#">JOIN AS A VOLUNTEER</a><a class="btn g" href="#">JOIN AS A CONSULTANT</a><a class="btn g" href="#">AWARDS &amp; RECOGNITION</a><a class="btn g" href="{{ route('contact-us') }}">CONTACT US</a></div></div>
  <div class="center rv" style="margin-top:56px"><span class="eyebrow">{{ $sec('contact', 'subtitle') }}</span><h2 class="t">{{ $sec('contact', 'title') }}</h2></div>
  <div class="grid g4 ct" style="margin-top:24px">
    @foreach($contactCards as $card)
    <div class="card rv"><div class="ic">{{ $card[0] }}</div><h3>{{ $card[1] }}</h3><p>@if($card[3])<a href="{{ $card[3] }}">{{ $card[2] }}</a>@else{{ $card[2] }}@endif</p></div>
    @endforeach
  </div>
</div></section>
<footer><div style="margin-bottom:6px;display:flex;justify-content:center;"><x-org-name variant="inline" /></div>&copy; 2017-{{ date('Y') }} {{ org_name('Globe Allied Healthcare Skill Council') }}. All rights reserved.<div class="mt-2"><x-digityx-credit variant="light" /></div></footer>

<script>
const $=s=>document.querySelector(s),$$=s=>[...document.querySelectorAll(s)],L=s=>s.split("|");
const ENDPOINT="{{ route('save-member-engagement') }}",CSRF="{{ csrf_token() }}";
const AREAS=[],WAYS=[],LEVELS=[],JOURNEY=[]; /* server-rendered */
const CATS=L("Student Member|Individual Member|Associate Member|Professional Member|Faculty / Educator Member|Consultant Member|Institutional Member|Corporate / Industry Member");
const F=[
{sec:"Section A – Membership Details"},
{k:"memNo",l:"Membership Number",t:"text",r:1},{k:"name",l:"Full Name",t:"text",r:1},
{k:"cat",l:"Membership Category",t:"select",r:1,o:CATS},{k:"email",l:"Email Address",t:"email",r:1},
{k:"mobile",l:"Mobile Number",t:"tel",r:1},{k:"city",l:"City",t:"text",r:1},{k:"state",l:"State",t:"text",r:1},{k:"country",l:"Country",t:"text",r:1,v:"India"},
{sec:"Section B – Areas of Interest"},
{k:"interest",l:"Areas of Interest",h:"Select all applicable",t:"check",w:1,o:L("Academic Activities|Professional Networking|Skill Development|Training|Mentoring|Research|Innovation|Entrepreneurship|Industry Interaction|Community Service|Social Welfare|Volunteering|Healthcare Awareness|Educational Support|Digital/Technology Support|International Engagement|Awards & Recognition|Other")},
{k:"how",l:"How Would You Like to Participate?",t:"check",w:1,o:L("Attend Programmes|Volunteer|Share Knowledge|Conduct Training|Become a Mentor|Participate as an Expert|Support Events|Participate in Research|Support Community Activities|Support Digital Activities|Industry Networking|Entrepreneurship Activities|Other")},
{sec:"Skills & Expertise"},
{k:"skills",l:"Key Skills",t:"text",r:1},{k:"expertise",l:"Area of Expertise",t:"text",r:1},
{k:"experience",l:"Professional Experience",t:"text",w:1},{k:"extra",l:"Additional Information",t:"area",w:1},
{sec:"Availability & Communication"},
{k:"avail",l:"Preferred Availability",t:"radio",o:L("Weekdays|Weekends|Both|Flexible")},{k:"mode",l:"Preferred Participation Mode",t:"radio",o:L("Online|Offline|Hybrid|Any")},
{k:"comm",l:"Preferred Communication",t:"radio",o:L("Email|Phone|WhatsApp|Any")},{k:"lang",l:"Preferred Language",t:"radio",o:L("English|Bengali|Hindi|Other")},
{sec:"Contribution Statement"},
{k:"contrib",l:"How would you like to contribute to {{ org_short('GAHSC') }}?",t:"area",w:1,ph:"Please briefly describe how your knowledge, skills, experience or professional network could contribute to {{ org_short('GAHSC') }} activities."},
{sec:"Member Engagement Consent"},
{k:"c1",t:"consent",r:1,w:1,l:"I confirm that the information provided by me is accurate and I am interested in participating in suitable {{ org_short('GAHSC') }} member engagement activities. I understand that participation is subject to eligibility, availability, programme requirements and organisational approval."},
{k:"c2",t:"consent",r:1,w:1,l:"I agree to follow applicable {{ org_short('GAHSC') }} policies, professional conduct requirements and programme-specific guidelines."}];
@if (($fee ?? null) !== null)
@php
    // Payment step, added only once the office sets a fee for this form under
    // Membership -> membership settings. With no fee the form is unchanged.
    $payLines = ['<b>Fee &amp; Payment &mdash; amount payable: &#8377;' . number_format($fee, 2) . '</b>'];
    if ($bank) {
        $payLines[] = 'Pay to ' . e($bank->holder_name) . ' (' . e($bank->bank_name) . '), A/c '
            . e($bank->account_number) . ', IFSC ' . e($bank->ifsc_code);
    }
    if (trim((string) ($payNote ?? '')) !== '') {
        $payLines[] = e($payNote);
    }
    $payHtml = implode('<br>', $payLines);
@endphp
/* Fee & payment fields, placed just before the consent block. */
(function(){
  const at=F.findIndex(f=>f.sec&&f.sec.indexOf("Consent")>-1);
  F.splice(at<0?F.length:at, 0,
    {sec:@json($payHtml)},
    {k:"payment_mode",l:"How did you pay?",t:"select",r:1,o:["UPI / QR","Bank transfer"]},
    {k:"payment_reference",l:"UPI / Transaction Reference",t:"text",r:1},
    {k:"payment_date",l:"Date Paid",t:"date",r:1},
    {k:"payment_bank",l:"Bank / UPI App Used",t:"text"},
    {k:"payment_screenshot",l:"Payment Screenshot or Receipt",h:"PDF / JPG / PNG, max 5 MB",t:"file",r:1,w:1});
})();
@endif
const fld=f=>{if(f.sec)return`<div class="sec">${f.sec}</div>`;
 if(f.t==="consent")return`<div class="fld full"><label class="cons"><input type="checkbox" name="${f.k}" data-req><span>${f.l} <span class="rq" style="color:#d33">*</span></span></label><div class="em">This confirmation is required</div></div>`;
 const lab=`<label class="lb" for="${f.k}">${f.l}${f.r?' <span class="rq">*</span>':""}${f.h?`<span class="hint">${f.h}</span>`:""}</label>`;let c;
 if(f.t==="select")c=`<select id="${f.k}" name="${f.k}"><option value="">Select…</option>${f.o.map(o=>`<option>${o}</option>`).join("")}</select>`;
 else if(f.t==="area")c=`<textarea id="${f.k}" name="${f.k}" ${f.ph?`placeholder="${f.ph}"`:""}></textarea>`;
 else if(f.t==="check"||f.t==="radio")c=`<div class="opts">${f.o.map(o=>`<label class="opt"><input type="${f.t}" name="${f.k}" value="${o}"><span>${o}</span></label>`).join("")}</div>`;
 else c=`<input type="${f.t}" id="${f.k}" name="${f.k}" ${f.v?`value="${f.v}"`:""}>`;
 return`<div class="fld ${f.w?"full":""}" ${f.r?"data-r":""}>${lab}${c}<div class="em"></div></div>`};

$$(".q button").forEach(b=>b.onclick=()=>{const q=b.parentElement,a=q.querySelector(".a"),o=q.classList.toggle("open");b.setAttribute("aria-expanded",o?"true":"false");a.style.maxHeight=o?a.scrollHeight+"px":0});
$("#ef").innerHTML=`<div class="fgrid">${F.map(fld).join("")}</div><button class="sbtn" type="submit">SUBMIT ENGAGEMENT INTEREST</button>`;

const rx={email:v=>/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(v),tel:v=>/^[6-9]\d{9}$/.test(v.replace(/[\s+\-]|^91/g,""))};
$("#ef").addEventListener("input",e=>e.target.closest(".fld")?.classList.remove("err"));
$("#ef").onsubmit=e=>{
  e.preventDefault();let ok=true,first=null;
  $$("#ef .fld").forEach(b=>{let msg="";const el=b.querySelector("input,select,textarea");
    if(b.querySelector(".cons")){if(!el.checked)msg="This confirmation is required"}
    else{if(b.hasAttribute("data-r")&&!el.value.trim())msg="This field is required";
      if(!msg&&el.value&&el.type==="email"&&!rx.email(el.value))msg="Enter a valid email address";
      if(!msg&&el.value&&el.type==="tel"&&!rx.tel(el.value))msg="Enter a valid 10-digit mobile number"}
    b.classList.toggle("err",!!msg);if(msg){b.querySelector(".em").textContent=msg;ok=false;first=first||b}});
  if(!ok){first.scrollIntoView({behavior:"smooth",block:"center"});return}
  submitEngagement(e.target)};

function groupedFormData(form){
  const fd=new FormData(form),out=new FormData(),counts={};
  for(const [k,v] of fd.entries()){
    if(!counts[k]){counts[k]=1;out.append(k,v);continue}
    if(counts[k]===1){const prev=out.get(k);out.delete(k);out.append(k+"[]",prev)}
    out.append(k+"[]",v);counts[k]++;
  }
  return out;
}
const esc=s=>String(s).replace(/[&<>]/g,c=>({"&":"&amp;","<":"&lt;",">":"&gt;"}[c]));
async function submitEngagement(form){
  const btn=form.querySelector('button[type="submit"]');
  if(btn){btn.disabled=true;btn.textContent="Submitting…"}
  const err=$("#eferr");err.style.display="none";
  try{
    const r=await fetch(ENDPOINT,{method:"POST",headers:{"X-CSRF-TOKEN":CSRF,"Accept":"application/json"},body:groupedFormData(form)});
    const res=await r.json().catch(()=>({}));
    if(!r.ok){const errs=res.errors?Object.values(res.errors).flat():[];throw new Error(errs.length?errs.join(" "):(res.message||"Submission failed. Please try again."))}
    done(res.reference);
  }catch(ex){
    err.innerHTML="<b>Submission failed.</b> "+esc(ex.message||"Please check your connection and try again.");err.style.display="block";err.scrollIntoView({behavior:"smooth",block:"center"});
    if(btn){btn.disabled=false;btn.textContent="SUBMIT ENGAGEMENT INTEREST"}
  }
}
function done(no){$("#refno").textContent=no||"—";$("#ef").style.display="none";$("#ok").style.display="block";$("#interest").scrollIntoView({behavior:"smooth"})}

const io="IntersectionObserver"in window?new IntersectionObserver(es=>es.forEach(x=>{if(x.isIntersecting){x.target.classList.add("in");io.unobserve(x.target)}}),{threshold:.08}):null;
$$(".rv").forEach((el,i)=>{el.style.transitionDelay=(i%3)*80+"ms";io?io.observe(el):el.classList.add("in")});
const links=$$("#sub a[href^='#']"),secs=links.map(a=>$(a.getAttribute("href")));
const spy="IntersectionObserver"in window?new IntersectionObserver(es=>es.forEach(e=>{if(e.isIntersecting)links.forEach(l=>l.classList.toggle("on",l.getAttribute("href")==="#"+e.target.id))}),{rootMargin:"-45% 0px -50% 0px"}):null;
secs.forEach(s=>s&&spy&&spy.observe(s));
</script>
<x-whatsapp-button />
</body>
</html>
