<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Contact Us | {{ org_name('Globe Allied Healthcare Skill Council') }}</title>
<meta name="description" content="Get in touch with {{ org_name('Globe Allied Healthcare Skill Council') }}, Kolkata.">
<meta name="csrf-token" content="{{ csrf_token() }}">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<style>
:root{--maroon:#7a0000;--maroon-d:#4d0000;--green:#4cb54c;--green-d:#2f7d32;--orange:#f59e2c;--cream:#fffdee;--ink:#2a1d1d;--muted:#6f5f5f;--card:#fff;--line:#f0e3cf;--r:22px;--shadow:0 18px 50px rgba(122,0,0,.14)}
*{box-sizing:border-box;margin:0;padding:0}
html{scroll-behavior:smooth}
body{font-family:'Poppins',system-ui,sans-serif;background:var(--cream);color:var(--ink);line-height:1.6;overflow-x:hidden}
a{color:inherit;text-decoration:none}
.wrap{width:min(1180px,92%);margin:auto}

/* top bar */
.bar{position:absolute;inset:0 0 auto 0;z-index:5;padding:18px 0}
.bar .wrap{display:flex;align-items:center;justify-content:space-between}
.bar img{height:54px;background:#fff;border-radius:50%;padding:4px}
.bar a.back{color:#fff;font-weight:500;font-size:14px;border:1px solid rgba(255,255,255,.45);padding:8px 18px;border-radius:30px;transition:.3s}
.bar a.back:hover{background:#fff;color:var(--maroon)}

/* hero */
.hero{position:relative;background:linear-gradient(135deg,var(--maroon) 0%,var(--maroon-d) 100%);color:#fff;padding:150px 0 190px;overflow:hidden;text-align:center}
.blob{position:absolute;border-radius:50%;filter:blur(60px);opacity:.55;animation:float 12s ease-in-out infinite}
.b1{width:340px;height:340px;background:var(--orange);left:-90px;top:-60px}
.b2{width:300px;height:300px;background:var(--green);right:-60px;bottom:-40px;animation-delay:-5s}
@keyframes float{50%{transform:translate(30px,40px) scale(1.12)}}
.ribbon{position:absolute;top:0;right:8%;width:120px;height:100%;transform:skewX(-14deg);opacity:.9;display:flex;gap:10px}
.ribbon i{flex:1;background:var(--orange)}.ribbon i+i{background:var(--green)}
.ribbon{height:90px;border-radius:0 0 8px 8px}
.hero .tag{display:inline-block;padding:6px 18px;border-radius:30px;background:rgba(255,255,255,.14);border:1px solid rgba(255,255,255,.3);font-size:13px;letter-spacing:2px;text-transform:uppercase;position:relative}
.hero h1{font-size:clamp(34px,6vw,64px);font-weight:800;line-height:1.1;margin:18px 0 14px;position:relative}
.hero h1 span{background:linear-gradient(90deg,var(--orange),#ffd98a);-webkit-background-clip:text;background-clip:text;color:transparent}
.hero p{max-width:620px;margin:auto;color:#f3dede;position:relative}
.status{display:inline-flex;align-items:center;gap:8px;margin-top:22px;padding:8px 18px;border-radius:30px;background:rgba(0,0,0,.25);font-size:14px;position:relative}
.dot{width:10px;height:10px;border-radius:50%;background:#888}
.status.open .dot{background:var(--green);box-shadow:0 0 0 0 rgba(76,181,76,.7);animation:pulse 1.8s infinite}
.status.closed .dot{background:var(--orange)}
@keyframes pulse{70%{box-shadow:0 0 0 10px rgba(76,181,76,0)}100%{box-shadow:0 0 0 0 rgba(76,181,76,0)}}
.hero svg{position:absolute;bottom:-1px;left:0;width:100%;height:80px}

/* info cards */
.cards{margin-top:-110px;position:relative;z-index:3;display:grid;grid-template-columns:repeat(4,1fr);gap:20px}
.ic{background:var(--card);border-radius:var(--r);padding:28px 22px;box-shadow:var(--shadow);border-bottom:4px solid var(--orange);transition:.35s;position:relative;overflow:hidden}
.ic:nth-child(2){border-color:var(--green)}.ic:nth-child(3){border-color:var(--maroon)}.ic:nth-child(4){border-color:var(--green-d)}
.ic:hover{transform:translateY(-10px)}
.ico{width:54px;height:54px;border-radius:16px;display:grid;place-items:center;background:linear-gradient(135deg,var(--maroon),#a81212);color:#fff;margin-bottom:16px;transition:.4s}
.ic:hover .ico{transform:rotate(-8deg) scale(1.08);background:linear-gradient(135deg,var(--orange),#ffbf5e)}
.ico svg{width:26px;height:26px;fill:none;stroke:currentColor;stroke-width:2;stroke-linecap:round;stroke-linejoin:round}
.ic h3{font-size:17px;color:var(--maroon);margin-bottom:6px}
.ic p,.ic a{font-size:14px;color:var(--muted);display:block}
.ic a:hover{color:var(--maroon)}
.copy{margin-top:12px;border:1px dashed var(--orange);background:#fff8ec;color:var(--maroon);font:600 12px Poppins;padding:5px 12px;border-radius:20px;cursor:pointer;transition:.25s}
.copy:hover{background:var(--orange);color:#fff}

/* main grid */
.main{display:grid;grid-template-columns:1.15fr .85fr;gap:34px;margin:70px auto;align-items:start}
.panel{background:var(--card);border-radius:28px;box-shadow:var(--shadow);padding:42px;position:relative;overflow:hidden}
.panel::before{content:"";position:absolute;top:0;left:0;right:0;height:6px;background:linear-gradient(90deg,var(--maroon),var(--orange),var(--green))}
.panel h2{font-size:28px;color:var(--maroon);line-height:1.2}
.panel .sub{color:var(--muted);margin:6px 0 22px;font-size:14.5px}
.chips{display:flex;flex-wrap:wrap;gap:8px;margin-bottom:22px}
.chip{border:1.5px solid var(--line);background:#fff;padding:7px 16px;border-radius:30px;font:500 13px Poppins;color:var(--muted);cursor:pointer;transition:.25s}
.chip:hover{border-color:var(--orange);color:var(--maroon)}
.chip.on{background:var(--maroon);border-color:var(--maroon);color:#fff;transform:scale(1.04)}
.row{display:grid;grid-template-columns:1fr 1fr;gap:16px}
.f{position:relative;margin-bottom:18px}
.f input,.f textarea{width:100%;padding:22px 16px 8px;border:1.5px solid var(--line);border-radius:14px;font:400 15px Poppins;background:#fffdf8;color:var(--ink);outline:none;transition:.25s}
.f textarea{min-height:130px;resize:vertical}
.f label{position:absolute;left:16px;top:15px;font-size:14px;color:var(--muted);pointer-events:none;transition:.2s}
.f input:focus,.f textarea:focus{border-color:var(--orange);box-shadow:0 0 0 4px rgba(245,158,44,.18);background:#fff}
.f input:focus+label,.f input:not(:placeholder-shown)+label,.f textarea:focus+label,.f textarea:not(:placeholder-shown)+label{top:5px;font-size:11px;color:var(--maroon);font-weight:600}
.f.err input,.f.err textarea{border-color:#d33}
.f small{position:absolute;right:12px;bottom:-16px;font-size:11px;color:#d33;display:none}
.f.err small{display:block}
.cnt{text-align:right;font-size:11px;color:var(--muted);margin:-12px 4px 14px}
.btn{width:100%;border:0;cursor:pointer;padding:16px;border-radius:14px;font:600 16px Poppins;color:#fff;background:linear-gradient(135deg,var(--maroon),#b01515);display:flex;justify-content:center;align-items:center;gap:10px;position:relative;overflow:hidden;transition:.3s}
.btn::after{content:"";position:absolute;top:0;left:-70%;width:50%;height:100%;background:linear-gradient(90deg,transparent,rgba(255,255,255,.35),transparent);transform:skewX(-20deg);transition:.6s}
.btn:hover{transform:translateY(-3px);box-shadow:0 12px 26px rgba(122,0,0,.3)}.btn:hover::after{left:130%}
.btn svg{width:20px;height:20px;fill:none;stroke:#fff;stroke-width:2}
.ok{display:none;text-align:center;padding:50px 10px}
.ok .tick{width:84px;height:84px;margin:0 auto 16px;border-radius:50%;background:var(--green);display:grid;place-items:center;animation:pop .5s}
.ok .tick svg{width:44px;height:44px;stroke:#fff;fill:none;stroke-width:3.5}
@keyframes pop{0%{transform:scale(0)}80%{transform:scale(1.15)}100%{transform:scale(1)}}
.ok h3{color:var(--maroon);font-size:24px}.ok p{color:var(--muted)}

/* side */
.side{display:flex;flex-direction:column;gap:26px}
.map{border-radius:28px;overflow:hidden;box-shadow:var(--shadow);border:6px solid #fff;height:300px}
.map iframe{width:100%;height:100%;border:0}
.hours li{list-style:none;display:flex;justify-content:space-between;padding:10px 0;border-bottom:1px dashed var(--line);font-size:14.5px}
.hours li:last-child{border:0}.hours b{color:var(--maroon)}
.hours li.today{background:linear-gradient(90deg,#fff3dc,transparent);padding-left:10px;border-radius:8px}
.social{display:flex;gap:10px;flex-wrap:wrap;margin-top:6px}
.social a{padding:8px 16px;border-radius:30px;background:#fff6e8;color:var(--maroon);font-size:13px;font-weight:600;transition:.25s}
.social a:hover{background:var(--maroon);color:#fff;transform:translateY(-3px)}

/* faq */
.faq{margin-bottom:80px}
.faq h2{text-align:center;font-size:32px;color:var(--maroon);margin-bottom:8px}
.faq .sub{text-align:center;color:var(--muted);margin-bottom:30px}
.q{background:#fff;border-radius:18px;margin:0 auto 12px;max-width:820px;box-shadow:0 6px 20px rgba(122,0,0,.07);overflow:hidden}
.q button{width:100%;text-align:left;background:none;border:0;padding:20px 24px;font:600 15.5px Poppins;color:var(--ink);cursor:pointer;display:flex;justify-content:space-between;gap:14px;align-items:center}
.q button::after{content:"+";font-size:24px;color:var(--orange);transition:.3s}
.q.open button::after{transform:rotate(45deg)}
.q .a{max-height:0;overflow:hidden;transition:max-height .4s;padding:0 24px;color:var(--muted);font-size:14.5px}
.q.open .a{padding-bottom:20px}

/* cta + footer */
.cta{background:linear-gradient(120deg,var(--maroon),var(--maroon-d));color:#fff;border-radius:30px;padding:46px 30px;text-align:center;margin-bottom:60px;position:relative;overflow:hidden}
.cta::after{content:"";position:absolute;right:-60px;top:-60px;width:220px;height:220px;border-radius:50%;background:var(--orange);opacity:.25}
.cta h2{font-size:28px;position:relative}.cta p{color:#f3dede;margin:6px 0 20px;position:relative}
.cta a{display:inline-block;background:var(--orange);color:var(--maroon-d);font-weight:700;padding:13px 32px;border-radius:30px;transition:.3s;position:relative}
.cta a:hover{background:#fff;transform:scale(1.06)}
footer{text-align:center;padding:22px;font-size:13px;color:var(--muted);border-top:1px solid var(--line)}

/* reveal */
.rv{opacity:0;transform:translateY(34px);transition:opacity .8s,transform .8s}.rv.in{opacity:1;transform:none}

@media(max-width:1000px){.cards{grid-template-columns:repeat(2,1fr)}.main{grid-template-columns:1fr}}
@media(max-width:560px){.cards{grid-template-columns:1fr}.row{grid-template-columns:1fr}.panel{padding:28px 20px}.ribbon{display:none}}
@media(prefers-reduced-motion:reduce){*{animation:none!important;transition:none!important}}
</style>
</head>
<body>

{{-- Contact details, office hours and FAQs below all come from Admin Info
     (Home menu → Admin Info); nothing on this page is hardcoded. --}}
<div class="bar"><div class="wrap">
  <a href="{{ url('/') }}" style="display:flex;align-items:center;text-decoration:none;min-width:0;"><img src="{{ brand_asset('assets/images/logo-web.png') }}" alt="{{ org_name('Globe Allied Healthcare Skill Council') }}"><x-org-name variant="ondark" /></a>
  <a class="back" href="{{ url('/') }}">&larr; Back to Home</a>
</div></div>

<header class="hero">
  <div class="blob b1"></div><div class="blob b2"></div><div class="ribbon"><i></i><i></i></div>
  <div class="wrap">
    <span class="tag">Contact Us</span>
    <h1>Let's Build Your <span>Healthcare Career</span> Together</h1>
    <p>Questions about courses, admission, study-centre affiliation or verification? Our team is happy to guide you.</p>
    {{-- Open/closed comes from today's saved office hours, judged in the
         office's own timezone (IST) on the server, so every visitor sees the
         same answer regardless of their device clock. --}}
    <div class="status {{ $openNow['is_open'] ? 'open' : 'closed' }}" id="status"><span class="dot"></span><span id="stxt">{{ $openNow['is_open'] ? "We're open now — until " . $openNow['closes_at'] : "We're currently closed — leave a message and we'll reply soon" }}</span></div>
  </div>
  <svg viewBox="0 0 1440 80" preserveAspectRatio="none"><path fill="#fffdee" d="M0 80V40C240 0 480 0 720 30s480 40 720 0v50z"/></svg>
</header>

<div class="wrap">
  <section class="cards">
    <div class="ic rv"><div class="ico"><svg viewBox="0 0 24 24"><path d="M12 22s7-6.2 7-12a7 7 0 10-14 0c0 5.8 7 12 7 12z"/><circle cx="12" cy="10" r="2.5"/></svg></div>
      <h3>Head Office</h3><p>{{ $info->address ?? '—' }}</p></div>
    <div class="ic rv"><div class="ico"><svg viewBox="0 0 24 24"><path d="M22 16.9v3a2 2 0 01-2.2 2 19.8 19.8 0 01-8.6-3.1 19.5 19.5 0 01-6-6A19.8 19.8 0 012.1 4.2 2 2 0 014.1 2h3a2 2 0 012 1.7c.1 1 .4 1.9.7 2.8a2 2 0 01-.5 2.1L8.1 9.9a16 16 0 006 6l1.3-1.3a2 2 0 012.1-.4c.9.3 1.8.6 2.8.7a2 2 0 011.7 2z"/></svg></div>
      @php $phoneDigits = preg_replace('/[^0-9+]/', '', (string) ($info->phone ?? '')); @endphp
      <h3>Call Us</h3><a href="tel:{{ $phoneDigits }}">{{ $info->phone ?: '—' }}</a><button class="copy" data-copy="{{ $info->phone ?? '' }}">Copy number</button></div>
    <div class="ic rv"><div class="ico"><svg viewBox="0 0 24 24"><rect x="2" y="4" width="20" height="16" rx="3"/><path d="M2 7l10 7 10-7"/></svg></div>
      <h3>Email Us</h3><a href="mailto:{{ $info->email ?? '' }}">{{ $info->email ?: '—' }}</a><button class="copy" data-copy="{{ $info->email ?? '' }}">Copy email</button></div>
    <div class="ic rv"><div class="ico"><svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><path d="M2 12h20M12 2a15 15 0 010 20M12 2a15 15 0 000 20"/></svg></div>
      @php $siteUrl = trim((string) ($info->website ?? '')); @endphp
      <h3>Website</h3><a href="{{ $siteUrl }}">{{ $siteUrl !== '' ? preg_replace('#^https?://#', '', rtrim($siteUrl, '/')) : '—' }}</a><button class="copy" data-copy="{{ $siteUrl }}">Copy link</button></div>
  </section>

  <section class="main">
    <div class="panel rv" id="formPanel">
      <div id="formBox">
        <h2>Send Us a Message</h2>
        <p class="sub">Pick a topic and tell us how we can help. We'll get back to you as soon as possible.</p>
        <div class="chips" id="chips">
          <button type="button" class="chip on">Admission</button><button type="button" class="chip">Course Details</button>
          <button type="button" class="chip">Study Centre Affiliation</button><button type="button" class="chip">Certificate Verification</button>
          <button type="button" class="chip">Other</button>
        </div>
        <form id="cf" novalidate>
          <div class="row">
            <div class="f"><input id="nm" name="name" placeholder=" " autocomplete="name" maxlength="100"><label for="nm">Full Name</label><small>Please enter your name</small></div>
            <div class="f"><input id="ph" name="phone" placeholder=" " inputmode="tel" autocomplete="tel" maxlength="15"><label for="ph">Phone Number</label><small>Enter a valid 10-digit number</small></div>
          </div>
          <div class="f"><input id="em" name="email" type="email" placeholder=" " autocomplete="email" maxlength="150"><label for="em">Email Address</label><small>Enter a valid email</small></div>
          <div class="f"><textarea id="ms" name="message" maxlength="500" placeholder=" "></textarea><label for="ms">Your Message</label><small>Please write a short message</small></div>
          <div class="cnt"><span id="cn">0</span>/500</div>
          <div id="cfErr" class="f-err" role="alert" style="display:none;margin-bottom:14px;padding:12px 16px;border-radius:12px;background:#fdecec;color:#a11212;font-size:14px"></div>
          <button class="btn" type="submit">Send Message <svg viewBox="0 0 24 24"><path d="M22 2L11 13M22 2l-7 20-4-9-9-4z"/></svg></button>
        </form>
      </div>
      <div class="ok" id="ok"><div class="tick"><svg viewBox="0 0 24 24"><path d="M5 13l4 4L19 7"/></svg></div>
        <h3>Thank you!</h3><p id="okMsg">Your message has been received. Our team will contact you shortly.</p>
        <button class="copy" id="again" style="margin-top:18px">Send another message</button></div>
    </div>

    <aside class="side">
      <div class="map rv"><iframe title="{{ org_name('Globe Allied Healthcare Skill Council') }} location" loading="lazy" referrerpolicy="no-referrer-when-downgrade"
        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3682.8788119123624!2d88.408240576!3d22.621000231193452!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3a02753f09f54a6f%3A0x8914b87f94089b60!2sGLOBE%20ALLIED%20HEALTHCARE%20SKILL%20COUNCIL!5e0!3m2!1sen!2sin!4v1739424644964!5m2!1sen!2sin"></iframe></div>
      <div class="panel rv">
        <h2 style="font-size:22px">Office Hours</h2>
        <ul class="hours" id="hours" style="margin-top:12px">
          @foreach($days as $day)
          @php $slot = $schedule[$day] ?? null; @endphp
          <li class="{{ $day === $openNow['day'] ? 'today' : '' }}"><span class="text-capitalize">{{ $day }}</span><b>{{ $slot ? $slot['label'] : 'Closed' }}</b></li>
          @endforeach
        </ul>
      </div>
      <div class="panel rv">
        <h2 style="font-size:22px">Follow Us</h2>
        <div class="social">
          @forelse($socials as $social)
          <a href="{{ $social['url'] }}" target="_blank" rel="noopener">{{ $social['label'] }}</a>
          @empty
          <span class="fze text-muted">No social links added yet.</span>
          @endforelse
        </div>
      </div>
    </aside>
  </section>

  @if(count($faqs))
  <section class="faq rv">
    <h2>Quick Answers</h2><p class="sub">Common questions before you reach out</p>
    @foreach($faqs as $faq)
    <div class="q"><button>{{ $faq['question'] }}</button><div class="a">{{ $faq['answer'] }}</div></div>
    @endforeach
  </section>
  @endif

  <section class="cta rv"><h2>Ready to start your journey?</h2><p>Explore our healthcare and paramedical courses and apply online today.</p><a href="{{ route('online-application') }}">Apply Now</a></section>
</div>

<footer><div style="margin-bottom:6px;display:flex;justify-content:center;"><x-org-name variant="inline" /></div>&copy; 2017-{{ date('Y') }} {{ org_name('Globe Allied Healthcare Skill Council') }}. All rights reserved.</footer>

<script>
/* Office hours and the open/closed badge are rendered by the server from
   Admin Info (per-day timings), on the office's own clock — no client clock. */

/* reveal on scroll */
const io=new IntersectionObserver(e=>e.forEach(x=>{if(x.isIntersecting){x.target.classList.add("in");io.unobserve(x.target)}}),{threshold:.12});
document.querySelectorAll(".rv").forEach((el,i)=>{el.style.transitionDelay=(i%4)*90+"ms";io.observe(el)});

/* copy buttons */
document.querySelectorAll(".copy[data-copy]").forEach(b=>b.onclick=()=>{navigator.clipboard&&navigator.clipboard.writeText(b.dataset.copy);const o=b.textContent;b.textContent="Copied ✓";setTimeout(()=>b.textContent=o,1500)});

/* topic chips */
let topic="Admission";
document.querySelectorAll("#chips .chip").forEach(c=>c.onclick=()=>{document.querySelectorAll("#chips .chip").forEach(x=>x.classList.remove("on"));c.classList.add("on");topic=c.textContent});

/* faq */
document.querySelectorAll(".q button").forEach(b=>b.onclick=()=>{const q=b.parentElement,a=q.querySelector(".a"),o=q.classList.toggle("open");a.style.maxHeight=o?a.scrollHeight+"px":0});

/* counter + validation */
const $=id=>document.getElementById(id);
$("ms").oninput=()=>$("cn").textContent=$("ms").value.length;
const rules={nm:v=>v.trim().length>1,ph:v=>/^[6-9]\d{9}$/.test(v.replace(/[\s+\-]|^91/g,"")),em:v=>/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(v),ms:v=>v.trim().length>5};
Object.keys(rules).forEach(k=>$(k).addEventListener("input",()=>$(k).parentElement.classList.remove("err")));
/* Submitting stores the message in `contact_messages`; the admin reads it
   under Home → Contact Messages in the admin panel. */
const cf=$("cf"), cfBtn=cf.querySelector("button[type=submit]"), cfErr=$("cfErr");
const fieldIds={name:"nm",phone:"ph",email:"em",message:"ms"};
function showCfError(text){cfErr.textContent=text;cfErr.style.display="block"}
function hideCfError(){cfErr.style.display="none";cfErr.textContent=""}
cf.onsubmit=async e=>{
  e.preventDefault();hideCfError();let ok=true;
  Object.keys(rules).forEach(k=>{const v=rules[k]($(k).value);$(k).parentElement.classList.toggle("err",!v);if(!v)ok=false});
  if(!ok)return;
  const payload={topic,name:$("nm").value.trim(),phone:$("ph").value.trim(),email:$("em").value.trim(),message:$("ms").value.trim()};
  const original=cfBtn.innerHTML;
  cfBtn.disabled=true;cfBtn.style.opacity=".7";cfBtn.textContent="Sending...";
  try{
    const res=await fetch("{{ route('save-contact-message') }}",{method:"POST",headers:{"Content-Type":"application/json","Accept":"application/json","X-CSRF-TOKEN":document.querySelector('meta[name="csrf-token"]').content},body:JSON.stringify(payload)});
    const data=await res.json().catch(()=>({}));
    if(res.ok&&data.status==="success"){
      $("okMsg").textContent=data.message||"Your message has been received. Our team will contact you shortly.";
      $("formBox").style.display="none";$("ok").style.display="block";
      return;
    }
    if(res.status===422&&data.errors){
      Object.keys(data.errors).forEach(k=>{const el=fieldIds[k]?$(fieldIds[k]):null;if(el){const box=el.parentElement;box.classList.add("err");const small=box.querySelector("small");if(small)small.textContent=data.errors[k][0];}});
      showCfError("Please check the highlighted fields and try again.");
    }else if(res.status===419){
      showCfError("Your session expired. Please reload the page and try again.");
    }else{
      showCfError(data.message||"We could not send your message right now. Please try again.");
    }
  }catch(err){
    showCfError("We could not send your message. Please check your connection and try again.");
  }finally{
    cfBtn.disabled=false;cfBtn.style.opacity="";cfBtn.innerHTML=original;
  }
};
$("again").onclick=()=>{$("cf").reset();$("cn").textContent=0;hideCfError();document.querySelectorAll("#cf .f.err").forEach(x=>x.classList.remove("err"));$("ok").style.display="none";$("formBox").style.display="block"};
</script>
<x-whatsapp-button />
</body>
</html>
