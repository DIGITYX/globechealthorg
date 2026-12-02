<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Careers | {{ org_name('Globe Allied Healthcare Skill Council') }}</title>
<meta name="description" content="Browse healthcare job openings from {{ org_name('Globe Allied Healthcare Skill Council') }} and partner organizations.">
<meta name="csrf-token" content="{{ csrf_token() }}">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<style>
:root{--maroon:#7a0000;--maroon-d:#4d0000;--green:#4cb54c;--green-d:#2f7d32;--orange:#f59e2c;--cream:#fffdee;--ink:#2a1d1d;--muted:#6f5f5f;--line:#f0e3cf;--r:22px;--shadow:0 16px 44px rgba(122,0,0,.13)}
*{box-sizing:border-box;margin:0;padding:0}
html{scroll-behavior:smooth}
body{font-family:'Poppins',system-ui,sans-serif;background:var(--cream);color:var(--ink);line-height:1.6;overflow-x:hidden}
a{color:inherit;text-decoration:none}button{font-family:inherit}
.wrap{width:min(1180px,92%);margin:auto}

/* top bar + hero */
.bar{position:absolute;inset:0 0 auto 0;z-index:5;padding:18px 0}
.bar .wrap{display:flex;align-items:center;justify-content:space-between}
.bar img{height:54px;background:#fff;border-radius:50%;padding:4px}
.bar a.back{color:#fff;font-weight:500;font-size:14px;border:1px solid rgba(255,255,255,.45);padding:8px 18px;border-radius:30px;transition:.3s}
.bar a.back:hover{background:#fff;color:var(--maroon)}
.hero{position:relative;background:linear-gradient(135deg,var(--maroon),var(--maroon-d));color:#fff;padding:140px 0 170px;text-align:center;overflow:hidden}
.blob{position:absolute;border-radius:50%;filter:blur(60px);opacity:.5;animation:float 12s ease-in-out infinite}
.b1{width:320px;height:320px;background:var(--orange);left:-80px;top:-60px}.b2{width:300px;height:300px;background:var(--green);right:-60px;bottom:-50px;animation-delay:-5s}
@keyframes float{50%{transform:translate(30px,40px) scale(1.12)}}
.ribbon{position:absolute;top:0;right:8%;width:120px;height:90px;transform:skewX(-14deg);display:flex;gap:10px;border-radius:0 0 8px 8px;overflow:hidden}
.ribbon i{flex:1;background:var(--orange)}.ribbon i+i{background:var(--green)}
.tag{display:inline-block;padding:6px 18px;border-radius:30px;background:rgba(255,255,255,.14);border:1px solid rgba(255,255,255,.3);font-size:13px;letter-spacing:2px;text-transform:uppercase;position:relative}
.hero h1{font-size:clamp(32px,5.6vw,58px);font-weight:800;line-height:1.12;margin:18px 0 12px;position:relative}
.hero h1 span{background:linear-gradient(90deg,var(--orange),#ffd98a);-webkit-background-clip:text;background-clip:text;color:transparent}
.hero p{max-width:640px;margin:auto;color:#f3dede;position:relative}
.hero svg{position:absolute;bottom:-1px;left:0;width:100%;height:80px}

/* search */
.search{position:relative;z-index:4;margin-top:-120px;background:#fff;border-radius:26px;box-shadow:var(--shadow);padding:20px;display:grid;grid-template-columns:2fr 1.2fr 1.2fr auto;gap:12px}
.fld{position:relative}
.fld svg{position:absolute;left:14px;top:50%;transform:translateY(-50%);width:18px;height:18px;stroke:var(--orange);fill:none;stroke-width:2.2}
.fld input,.fld select{width:100%;height:52px;border:1.5px solid var(--line);border-radius:14px;padding:0 14px 0 42px;font:400 14.5px Poppins;background:#fffdf8;outline:none;color:var(--ink);transition:.25s;appearance:none}
.fld select{background-image:url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='8'%3E%3Cpath d='M1 1l5 5 5-5' fill='none' stroke='%237a0000' stroke-width='2'/%3E%3C/svg%3E");background-repeat:no-repeat;background-position:right 14px center}
.fld input:focus,.fld select:focus{border-color:var(--orange);box-shadow:0 0 0 4px rgba(245,158,44,.18);background-color:#fff}
.go{height:52px;border:0;border-radius:14px;padding:0 30px;font:600 15px Poppins;color:#fff;background:linear-gradient(135deg,var(--maroon),#b01515);cursor:pointer;transition:.3s}
.go:hover{transform:translateY(-2px);box-shadow:0 10px 22px rgba(122,0,0,.3)}

/* tabs + toolbar */
.tabs{display:flex;gap:10px;flex-wrap:wrap;margin:34px 0 10px;align-items:center}
.tab{border:1.5px solid var(--line);background:#fff;padding:10px 22px;border-radius:30px;font:600 14px Poppins;color:var(--muted);cursor:pointer;transition:.25s;display:flex;gap:8px;align-items:center}
.tab em{font-style:normal;background:var(--cream);color:var(--maroon);border-radius:20px;padding:0 9px;font-size:12px}
.tab:hover{border-color:var(--orange);color:var(--maroon)}
.tab.on{background:var(--maroon);border-color:var(--maroon);color:#fff;transform:scale(1.04)}
.tab.on em{background:rgba(255,255,255,.2);color:#fff}
.tools{margin-left:auto;display:flex;gap:10px;align-items:center;font-size:14px;color:var(--muted)}
.tools select{border:1.5px solid var(--line);border-radius:12px;padding:8px 12px;font:500 13.5px Poppins;background:#fff;color:var(--ink)}
.count{margin:6px 2px 18px;color:var(--muted);font-size:14px}.count b{color:var(--maroon)}

/* job cards */
.jobs{display:grid;grid-template-columns:repeat(2,1fr);gap:22px;margin-bottom:30px}
.job{background:#fff;border-radius:var(--r);padding:26px;box-shadow:0 8px 26px rgba(122,0,0,.08);border:1.5px solid transparent;transition:.3s;position:relative;overflow:hidden;animation:up .5s both}
@keyframes up{from{opacity:0;transform:translateY(24px)}}
.job::before{content:"";position:absolute;left:0;top:0;bottom:0;width:5px;background:var(--green)}
.job.own::before{background:linear-gradient(var(--maroon),var(--orange))}
.job:hover{transform:translateY(-6px);border-color:var(--orange);box-shadow:var(--shadow)}
.jt{display:flex;gap:14px;align-items:flex-start}
.logo{flex:none;width:52px;height:52px;border-radius:15px;display:grid;place-items:center;font-weight:800;color:#fff;background:linear-gradient(135deg,var(--green-d),var(--green));font-size:17px}
.own .logo{background:linear-gradient(135deg,var(--maroon),#b01515)}
.jt h3{font-size:18px;line-height:1.3;color:var(--maroon)}
.jt .org{font-size:13.5px;color:var(--muted);display:flex;gap:8px;align-items:center;flex-wrap:wrap}
.badge{font-size:10.5px;font-weight:700;letter-spacing:.5px;text-transform:uppercase;padding:2px 9px;border-radius:20px;background:#e6f5e6;color:var(--green-d)}
.own .badge{background:#fde9e9;color:var(--maroon)}
.save{margin-left:auto;border:0;background:none;cursor:pointer;color:#c9b9a3;transition:.25s;flex:none}
.save svg{width:24px;height:24px;fill:none;stroke:currentColor;stroke-width:2}
.save:hover{color:var(--orange);transform:scale(1.15)}.save.on{color:var(--orange)}.save.on svg{fill:currentColor}
.meta{display:flex;flex-wrap:wrap;gap:8px;margin:16px 0 12px}
.meta span{font-size:12.5px;background:var(--cream);border:1px solid var(--line);padding:4px 12px;border-radius:20px;color:var(--ink)}
.job p.d{font-size:14px;color:var(--muted);display:-webkit-box;-webkit-line-clamp:2;-webkit-box-orient:vertical;overflow:hidden}
.jf{display:flex;align-items:center;justify-content:space-between;margin-top:18px;gap:10px}
.jf small{color:var(--muted);font-size:12.5px}
.btns{display:flex;gap:8px}
.b{border-radius:12px;padding:10px 18px;font:600 13.5px Poppins;cursor:pointer;transition:.25s;border:1.5px solid var(--maroon)}
.b.o{background:#fff;color:var(--maroon)}.b.o:hover{background:#fff3dc}
.b.p{background:var(--maroon);color:#fff}.b.p:hover{background:var(--orange);border-color:var(--orange);color:var(--maroon-d);transform:translateY(-2px)}
.more{display:block;margin:0 auto 70px;padding:13px 34px;border-radius:30px;border:2px solid var(--maroon);background:#fff;color:var(--maroon);font:600 15px Poppins;cursor:pointer;transition:.25s}
.more:hover{background:var(--maroon);color:#fff}
.empty{grid-column:1/-1;text-align:center;padding:60px 20px;background:#fff;border-radius:var(--r);color:var(--muted)}
.empty h3{color:var(--maroon);margin-bottom:6px}

/* general-apply banner */
.cta{background:linear-gradient(120deg,var(--maroon),var(--maroon-d));color:#fff;border-radius:30px;padding:44px 30px;text-align:center;margin-bottom:60px;position:relative;overflow:hidden}
.cta::after{content:"";position:absolute;right:-60px;top:-60px;width:220px;height:220px;border-radius:50%;background:var(--orange);opacity:.25}
.cta h2{font-size:27px;position:relative}.cta p{color:#f3dede;margin:6px 0 20px;position:relative}
.cta button{background:var(--orange);color:var(--maroon-d);font:700 15px Poppins;padding:13px 32px;border-radius:30px;border:0;cursor:pointer;transition:.3s;position:relative}
.cta button:hover{background:#fff;transform:scale(1.06)}
footer{text-align:center;padding:22px;font-size:13px;color:var(--muted);border-top:1px solid var(--line)}

/* modal */
.ov{position:fixed;inset:0;background:rgba(40,0,0,.6);backdrop-filter:blur(4px);display:none;align-items:center;justify-content:center;z-index:50;padding:16px}
.ov.show{display:flex;animation:fade .25s}
@keyframes fade{from{opacity:0}}
.modal{background:#fff;border-radius:28px;width:min(860px,100%);max-height:92vh;overflow:auto;box-shadow:0 30px 80px rgba(0,0,0,.4);animation:pop .35s;position:relative}
@keyframes pop{from{transform:translateY(30px) scale(.96);opacity:0}}
.mh{background:linear-gradient(120deg,var(--maroon),var(--maroon-d));color:#fff;padding:30px 36px;border-radius:28px 28px 0 0;position:relative;overflow:hidden}
.mh::after{content:"";position:absolute;right:-40px;top:-40px;width:150px;height:150px;border-radius:50%;background:var(--orange);opacity:.3}
.mh h2{font-size:24px;position:relative}.mh p{color:#f3dede;font-size:14px;position:relative}
.x{position:absolute;right:16px;top:14px;z-index:2;width:36px;height:36px;border-radius:50%;border:0;background:rgba(255,255,255,.18);color:#fff;font-size:22px;cursor:pointer;transition:.25s}
.x:hover{background:var(--orange);color:var(--maroon-d);transform:rotate(90deg)}
.mb{padding:28px 36px 36px;display:grid;grid-template-columns:1fr 1fr;gap:34px}
.mb h4{color:var(--maroon);margin:14px 0 6px;font-size:15px}.mb h4:first-child{margin-top:0}
.mb ul{padding-left:18px;color:var(--muted);font-size:14px}.mb li{margin-bottom:4px}.mb p{color:var(--muted);font-size:14px}
.apply{background:var(--cream);border-radius:20px;padding:22px;border:1px solid var(--line)}
.apply h3{color:var(--maroon);margin-bottom:12px;font-size:18px}
.f{position:relative;margin-bottom:14px}
.f input,.f textarea{width:100%;padding:20px 14px 7px;border:1.5px solid var(--line);border-radius:12px;font:400 14.5px Poppins;background:#fff;outline:none;transition:.25s}
.f textarea{min-height:80px;resize:vertical}
.f label{position:absolute;left:14px;top:13px;font-size:13.5px;color:var(--muted);pointer-events:none;transition:.2s}
.f input:focus,.f textarea:focus{border-color:var(--orange);box-shadow:0 0 0 4px rgba(245,158,44,.18)}
.f input:focus+label,.f input:not(:placeholder-shown)+label,.f textarea:focus+label,.f textarea:not(:placeholder-shown)+label{top:4px;font-size:10.5px;color:var(--maroon);font-weight:600}
.f small{display:none;color:#d33;font-size:11.5px;margin:2px 4px 0}.f.err small{display:block}.f.err input,.f.err textarea{border-color:#d33}
.drop{border:2px dashed var(--orange);background:#fff;border-radius:14px;padding:16px;text-align:center;cursor:pointer;font-size:13px;color:var(--muted);transition:.25s;margin-bottom:6px}
.drop:hover,.drop.over{background:#fff3dc}.drop b{color:var(--maroon)}.drop.err{border-color:#d33}
.fn{font-size:12.5px;color:var(--green-d);font-weight:600;margin-bottom:12px;word-break:break-all}
.sub{width:100%;border:0;padding:14px;border-radius:12px;color:#fff;font:600 15px Poppins;background:linear-gradient(135deg,var(--maroon),#b01515);cursor:pointer;transition:.3s}
.sub:hover{transform:translateY(-2px);box-shadow:0 10px 22px rgba(122,0,0,.3)}
.ok{display:none;text-align:center;padding:40px 10px}
.ok .tick{width:78px;height:78px;border-radius:50%;background:var(--green);margin:0 auto 14px;display:grid;place-items:center;animation:pop .5s}
.ok svg{width:40px;height:40px;stroke:#fff;fill:none;stroke-width:3.5}.ok h3{color:var(--maroon)}.ok p{color:var(--muted);font-size:14px}

.rv{opacity:0;transform:translateY(30px);transition:.8s}.rv.in{opacity:1;transform:none}
@media(max-width:900px){.search{grid-template-columns:1fr 1fr}.go{grid-column:1/-1}.jobs{grid-template-columns:1fr}.mb{grid-template-columns:1fr;padding:22px}.tools{margin-left:0;width:100%}}
@media(max-width:560px){.search{grid-template-columns:1fr}.ribbon{display:none}.mh{padding:26px 22px}.jf{flex-direction:column;align-items:stretch}.btns .b{flex:1}}
@media(prefers-reduced-motion:reduce){*{animation:none!important;transition:none!important}}
</style>
</head>
<body>

<div class="bar"><div class="wrap">
  <a href="{{ url('/') }}" style="display:flex;align-items:center;text-decoration:none;min-width:0;"><img src="{{ brand_asset('assets/images/logo-web.png') }}" alt="{{ org_name('Globe Allied Healthcare Skill Council') }}"><x-org-name variant="ondark" /></a>
  <a class="back" href="{{ url('/') }}">&larr; Back to Home</a>
</div></div>

<header class="hero">
  <div class="blob b1"></div><div class="blob b2"></div><div class="ribbon"><i></i><i></i></div>
  <div class="wrap">
    <span class="tag">Careers</span>
    <h1>Find Your Next <span>Healthcare Opportunity</span></h1>
    <p>Openings from {{ org_name('Globe Allied Healthcare Skill Council') }} and our partner organizations. Choose a role and apply in a minute.</p>
  </div>
  <svg viewBox="0 0 1440 80" preserveAspectRatio="none"><path fill="#fffdee" d="M0 80V40C240 0 480 0 720 30s480 40 720 0v50z"/></svg>
</header>

<div class="wrap">
  <form class="search" id="sf" onsubmit="return false">
    <div class="fld"><svg viewBox="0 0 24 24"><circle cx="11" cy="11" r="7"/><path d="M21 21l-4.3-4.3"/></svg><input id="q" placeholder="Job title, skill or organization" autocomplete="off"></div>
    <div class="fld"><svg viewBox="0 0 24 24"><path d="M12 22s7-6.2 7-12a7 7 0 10-14 0c0 5.8 7 12 7 12z"/><circle cx="12" cy="10" r="2.5"/></svg><select id="loc"></select></div>
    <div class="fld"><svg viewBox="0 0 24 24"><rect x="3" y="7" width="18" height="13" rx="2"/><path d="M8 7V5a2 2 0 012-2h4a2 2 0 012 2v2"/></svg><select id="type"></select></div>
    <button class="go" id="go">Search Jobs</button>
  </form>

  <div class="tabs rv" id="tabs">
    <button class="tab on" data-o="all">All Openings <em id="c-all">0</em></button>
    <button class="tab" data-o="own">{{ brand_tenant() ? brand_tenant()->name : 'Globe Allied Healthcare' }} ({{ org_short('GAHSC') }}) <em id="c-own">0</em></button>
    <button class="tab" data-o="partner">Partner Organizations <em id="c-partner">0</em></button>
    <button class="tab" data-o="saved">Saved <em id="c-saved">0</em></button>
    <div class="tools">Sort by
      <select id="sort"><option value="new">Newest</option><option value="title">Job title (A–Z)</option><option value="org">Organization</option></select>
    </div>
  </div>
  <div class="count" id="count"></div>
  <section class="jobs" id="jobs"></section>
  <button class="more" id="more">Load more jobs</button>

  <section class="cta rv"><h2>Don't see the right role?</h2><p>Share your resume with us and we'll contact you when a matching position opens.</p><button id="gen">Submit General Application</button></section>
</div>
<footer><div style="margin-bottom:6px;display:flex;justify-content:center;"><x-org-name variant="inline" /></div>&copy; 2017-{{ date('Y') }} {{ org_name('Globe Allied Healthcare Skill Council') }}. All rights reserved.</footer>

<!-- modal -->
<div class="ov" id="ov"><div class="modal" role="dialog" aria-modal="true" aria-labelledby="mt">
  <button class="x" id="x" aria-label="Close">&times;</button>
  <div class="mh"><h2 id="mt"></h2><p id="ms"></p></div>
  <div class="mb">
    <div id="det"></div>
    <div class="apply">
      <div id="fbox"><h3>Apply for this job</h3>
        <form id="af" novalidate>
          <div class="f"><input id="a-n" placeholder=" " autocomplete="name"><label for="a-n">Full Name</label><small>Please enter your name</small></div>
          <div class="f"><input id="a-e" type="email" placeholder=" " autocomplete="email"><label for="a-e">Email Address</label><small>Enter a valid email</small></div>
          <div class="f"><input id="a-p" placeholder=" " inputmode="tel" autocomplete="tel"><label for="a-p">Phone Number</label><small>Enter a valid 10-digit number</small></div>
          <div class="f"><input id="a-x" placeholder=" "><label for="a-x">Total Experience (e.g. 2 years)</label></div>
          <div class="drop" id="drop"><b>Upload Resume</b><br>PDF, DOC or DOCX · max 2 MB<br>Click or drag &amp; drop here<input type="file" id="file" accept=".pdf,.doc,.docx" hidden></div>
          <div class="fn" id="fn"></div>
          <div class="f"><textarea id="a-m" placeholder=" " maxlength="400"></textarea><label for="a-m">Short note (optional)</label></div>
          <button class="sub" type="submit">Submit Application</button>
        </form>
      </div>
      <div class="ok" id="ok"><div class="tick"><svg viewBox="0 0 24 24"><path d="M5 13l4 4L19 7"/></svg></div>
        <h3>Application Submitted!</h3><p id="okp">Thank you. We will review your profile and contact you soon.</p></div>
    </div>
  </div>
</div></div>

<script>
/* Openings come from the admin panel (Home → Careers); only published jobs
   are sent, newest first. own:true = {{ org_short('GAHSC') }}'s own opening. */
const JOBS=@json($jobs);

const $=id=>document.getElementById(id),PAGE=6;
let state={o:"all",q:"",loc:"All Locations",type:"All Job Types",sort:"new",shown:PAGE,cur:null};
let saved=[];try{saved=JSON.parse(localStorage.getItem("gahsc_saved")||"[]")}catch(e){}
const ini=s=>s.replace(/Sample /,"").split(" ").filter(w=>/^[A-Za-z]/.test(w)).slice(0,2).map(w=>w[0]).join("").toUpperCase();
const ago=d=>d<=1?"Posted today":d<7?`Posted ${d} days ago`:`Posted ${Math.round(d/7)} week${d>=14?"s":""} ago`;
const esc=s=>s.replace(/[&<>"]/g,c=>({"&":"&amp;","<":"&lt;",">":"&gt;",'"':"&quot;"}[c]));

/* filters */
const locs=["All Locations",...new Set(JOBS.map(j=>j.loc))],types=["All Job Types",...new Set(JOBS.map(j=>j.type))];
$("loc").innerHTML=locs.map(l=>`<option>${l}</option>`).join("");$("type").innerHTML=types.map(l=>`<option>${l}</option>`).join("");
function list(){
  let r=JOBS.filter(j=>(state.o==="all"||(state.o==="own"&&j.own)||(state.o==="partner"&&!j.own)||(state.o==="saved"&&saved.includes(j.id)))
    &&(state.loc==="All Locations"||j.loc===state.loc)&&(state.type==="All Job Types"||j.type===state.type)
    &&(!state.q||(j.title+" "+j.org+" "+j.desc+" "+j.loc).toLowerCase().includes(state.q)));
  r.sort((a,b)=>state.sort==="new"?a.days-b.days:state.sort==="title"?a.title.localeCompare(b.title):a.org.localeCompare(b.org));
  return r}
function render(){
  const r=list(),vis=r.slice(0,state.shown);
  $("c-all").textContent=JOBS.length;$("c-own").textContent=JOBS.filter(j=>j.own).length;$("c-partner").textContent=JOBS.filter(j=>!j.own).length;$("c-saved").textContent=saved.length;
  $("count").innerHTML=`Showing <b>${vis.length}</b> of <b>${r.length}</b> openings`;
  $("jobs").innerHTML=vis.length?vis.map((j,i)=>`
   <article class="job ${j.own?"own":""}" style="animation-delay:${i*60}ms">
    <div class="jt"><div class="logo">${ini(j.org)}</div>
      <div><h3>${esc(j.title)}</h3><div class="org">${esc(j.org)} <span class="badge">${j.own?"{{ org_short('GAHSC') }}":"Partner"}</span></div></div>
      <button class="save ${saved.includes(j.id)?"on":""}" data-s="${j.id}" aria-label="Save job"><svg viewBox="0 0 24 24"><path d="M6 3h12v18l-6-4-6 4z"/></svg></button></div>
    <div class="meta"><span>📍 ${j.loc}</span><span>💼 ${j.type}</span><span>🎓 ${j.exp}</span><span>💰 ${j.sal}</span></div>
    <p class="d">${esc(j.desc)}</p>
    <div class="jf"><small>${ago(j.days)}</small><div class="btns"><button class="b o" data-v="${j.id}">View Details</button><button class="b p" data-a="${j.id}">Apply Now</button></div></div>
   </article>`).join(""):`<div class="empty"><h3>No openings found</h3><p>Try changing your filters or search words.</p></div>`;
  $("more").style.display=r.length>state.shown?"block":"none"}
$("q").oninput=e=>{state.q=e.target.value.trim().toLowerCase();state.shown=PAGE;render()};
$("loc").onchange=e=>{state.loc=e.target.value;state.shown=PAGE;render()};
$("type").onchange=e=>{state.type=e.target.value;state.shown=PAGE;render()};
$("sort").onchange=e=>{state.sort=e.target.value;render()};
$("go").onclick=()=>document.querySelector(".tabs").scrollIntoView({behavior:"smooth"});
$("more").onclick=()=>{state.shown+=PAGE;render()};
$("tabs").onclick=e=>{const t=e.target.closest(".tab");if(!t)return;document.querySelectorAll(".tab").forEach(x=>x.classList.remove("on"));t.classList.add("on");state.o=t.dataset.o;state.shown=PAGE;render()};
$("jobs").onclick=e=>{
  const s=e.target.closest("[data-s]"),v=e.target.closest("[data-v]"),a=e.target.closest("[data-a]");
  if(s){const id=+s.dataset.s;saved=saved.includes(id)?saved.filter(x=>x!==id):[...saved,id];try{localStorage.setItem("gahsc_saved",JSON.stringify(saved))}catch(e){}render()}
  if(v||a)openJob(+(v||a).dataset.v||+(v||a).dataset.a)};

/* modal */
function openJob(id,general){
  const j=general?{id:0,title:"General Application",org:"{{ org_name('Globe Allied Healthcare Skill Council') }}",loc:"Any",type:"Any",exp:"",sal:"",desc:"Submit your resume and we will contact you when a suitable opening is available.",req:[],res:[]}:JOBS.find(x=>x.id===id);
  state.cur=j;$("mt").textContent=j.title;$("ms").textContent=general?j.org:`${j.org} · ${j.loc} · ${j.type}`;
  $("det").innerHTML=`<h4>About the role</h4><p>${esc(j.desc)}</p>`+
    (j.res.length?`<h4>Responsibilities</h4><ul>${j.res.map(x=>`<li>${esc(x)}</li>`).join("")}</ul>`:"")+
    (j.req.length?`<h4>Requirements</h4><ul>${j.req.map(x=>`<li>${esc(x)}</li>`).join("")}</ul>`:"")+
    (general?"":`<h4>Job details</h4><ul><li>Experience: ${j.exp}</li><li>Salary: ${j.sal}</li><li>${ago(j.days)}</li></ul>`);
  $("af").reset();$("fn").textContent="";file=null;document.querySelectorAll(".err").forEach(x=>x.classList.remove("err"));
  $("fbox").style.display="block";$("ok").style.display="none";$("ov").classList.add("show");document.body.style.overflow="hidden"}
function closeJob(){$("ov").classList.remove("show");document.body.style.overflow=""}
$("x").onclick=closeJob;$("ov").onclick=e=>{if(e.target===$("ov"))closeJob()};document.addEventListener("keydown",e=>{if(e.key==="Escape")closeJob()});
$("gen").onclick=()=>openJob(0,true);

/* resume upload */
let file=null;
function setFile(f){
  const okType=/\.(pdf|docx?)$/i.test(f.name),okSize=f.size<=2*1024*1024;
  if(!okType||!okSize){$("drop").classList.add("err");$("fn").style.color="#d33";$("fn").textContent=!okType?"Only PDF, DOC or DOCX allowed":"File is larger than 2 MB";file=null;return}
  $("drop").classList.remove("err");$("fn").style.color="";file=f;$("fn").textContent="✓ "+f.name}
$("drop").onclick=()=>$("file").click();$("file").onchange=e=>e.target.files[0]&&setFile(e.target.files[0]);
["dragover","dragenter"].forEach(ev=>$("drop").addEventListener(ev,e=>{e.preventDefault();$("drop").classList.add("over")}));
["dragleave","drop"].forEach(ev=>$("drop").addEventListener(ev,e=>{e.preventDefault();$("drop").classList.remove("over")}));
$("drop").addEventListener("drop",e=>e.dataTransfer.files[0]&&setFile(e.dataTransfer.files[0]));

/* apply form */
const rules={"a-n":v=>v.trim().length>1,"a-e":v=>/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(v),"a-p":v=>/^[6-9]\d{9}$/.test(v.replace(/[\s+\-]|^91/g,""))};
Object.keys(rules).forEach(k=>$(k).addEventListener("input",()=>$(k).parentElement.classList.remove("err")));
$("af").onsubmit=e=>{
  e.preventDefault();let ok=true;
  Object.keys(rules).forEach(k=>{const v=rules[k]($(k).value);$(k).parentElement.classList.toggle("err",!v);if(!v)ok=false});
  if(!file){$("drop").classList.add("err");$("fn").style.color="#d33";$("fn").textContent="Please upload your resume";ok=false}
  if(!ok)return;
  const fd=new FormData();
  fd.append("job_id",state.cur.id);
  fd.append("name",$("a-n").value);fd.append("email",$("a-e").value);fd.append("phone",$("a-p").value);
  fd.append("experience",$("a-x").value);fd.append("note",$("a-m").value);fd.append("resume",file);
  submitApplication(fd);
};

/* Sends the application (resume included) to the server, which stores it for
   the admin panel (Home → Career Applications). */
const applyFields={name:"a-n",email:"a-e",phone:"a-p",note:"a-m"};
async function submitApplication(fd){
  const btn=$("af").querySelector("button[type=submit]"),original=btn.textContent;
  btn.disabled=true;btn.textContent="Submitting...";
  try{
    const res=await fetch("{{ route('save-career-application') }}",{method:"POST",headers:{"Accept":"application/json","X-CSRF-TOKEN":document.querySelector('meta[name="csrf-token"]').content},body:fd});
    const data=await res.json().catch(()=>({}));
    if(res.ok&&data.status==="success"){
      $("okp").textContent=data.message||`Thank you. Your application for "${state.cur.title}" has been received.`;
      $("fbox").style.display="none";$("ok").style.display="block";
      return;
    }
    if(res.status===422&&data.errors){
      Object.keys(data.errors).forEach(key=>{
        if(key==="resume"){$("drop").classList.add("err");$("fn").style.color="#d33";$("fn").textContent=data.errors[key][0];}
        else if(applyFields[key]){const el=$(applyFields[key]);el.parentElement.classList.add("err");const sm=el.parentElement.querySelector("small");if(sm)sm.textContent=data.errors[key][0];}
      });
      return;
    }
    $("fn").style.color="#d33";$("fn").textContent=data.message||"Could not submit your application. Please try again.";
  }catch(err){
    $("fn").style.color="#d33";$("fn").textContent="Could not submit your application. Please check your connection and try again.";
  }finally{
    btn.disabled=false;btn.textContent=original;
  }
}

/* scroll reveal + deep link (?job=5) */
const io=new IntersectionObserver(es=>es.forEach(x=>{if(x.isIntersecting){x.target.classList.add("in");io.unobserve(x.target)}}),{threshold:.12});
document.querySelectorAll(".rv").forEach(el=>io.observe(el));
render();
const dj=+new URLSearchParams(location.search).get("job");if(dj&&JOBS.some(j=>j.id===dj))openJob(dj);
</script>
<x-whatsapp-button />
</body>
</html>
