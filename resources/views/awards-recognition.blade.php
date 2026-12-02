<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="csrf-token" content="{{ csrf_token() }}">
<title>Awards Recognition | {{ org_name('Globe Allied Healthcare Skill Council') }}</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="{{ asset('assets/css/awards-recognition.css') }}">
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
  <a class="back" href="{{ url('/') }}">&larr; Back to Home</a>
</div></div>

<header class="hero">
  <div class="blob b1"></div><div class="blob b2"></div><div class="ribbon"><i></i><i></i></div>
  <div class="wrap">
    <span class="trophy" aria-hidden="true">🏆</span>
    <span class="tag">{{ $sec('hero','subtitle') }}</span>
    <h1>{!! $sec('hero','title') !!}</h1>
    <p>{{ $sec('hero','body') }}</p>
    <div class="acts"><a class="btn p" href="{{ route('award-nomination') }}">Nominate for an Award</a><a class="btn g" href="#categories">View Award Categories</a></div>
    <div class="motto">@foreach($items('motto') as $word)<span>{{ $word['title'] }}</span>@endforeach</div>
  </div>
  <svg class="w" viewBox="0 0 1440 70" preserveAspectRatio="none"><path fill="#fffdee" d="M0 70V35C240 0 480 0 720 26s480 36 720 0v44z"/></svg>
</header>

<nav class="sub" id="sub" aria-label="Page sections"><div class="wrap">
  <a href="#about">About</a><a href="#categories">Categories</a><a href="#nominate">Nomination</a><a href="#evaluation">Evaluation</a><a href="#process">Process</a><a href="#recognition">Who Is Recognised</a><a href="#rules">Terms</a><a href="#faq">FAQ</a><a href="#contact">Contact</a>
  <a class="ap" href="{{ route('award-nomination') }}">Nominate Now</a>
</div></nav>

<section class="s" id="about"><div class="wrap">
  <div class="split">
    <div class="rv"><span class="eyebrow">About Awards &amp; Recognition</span><h2 class="t">A Structured Platform for Appreciation</h2>
      <p class="lead">The initiative provides a structured platform for recognising eligible individuals, professionals, educators, students, institutions, organisations, volunteers and other contributors for their noteworthy achievements and contributions.</p>
      <p class="lead" style="margin:12px 0 14px">Awards and recognition may be considered for achievements in areas such as:</p>
      <ul class="chips" style="justify-content:flex-start" data-list="Education|Healthcare and allied healthcare|Skill development|Professional excellence|Research|Innovation|Training and mentoring|Community service|Social welfare|Volunteering|Entrepreneurship|Leadership|Industry contribution|Youth development|Public awareness|Institutional contribution"></ul>
      <div class="bnote">Recognition may take different forms depending on the programme, category and applicable criteria.</div></div>
    <div class="grid" style="gap:20px">
      <div class="card rv"><span class="eyebrow">Objectives</span><h3>What We Aim to Do</h3>
        <ul class="chk two" data-list="Encourage excellence|Appreciate meaningful contributions|Promote professional development|Motivate students and young professionals|Recognise educators and trainers|Highlight innovative work|Encourage community service|Promote social responsibility|Support a culture of knowledge sharing|Celebrate professional and academic achievements|Encourage continued contribution to society"></ul></div>
    </div>
  </div>
  <div class="center rv" style="margin-top:56px"><span class="eyebrow">Who May Be Considered?</span><h2 class="t">Open to Eligible Contributors</h2><p class="lead">Depending on the particular award category, nominations may be considered from:</p></div>
  <ul class="chips rv" style="margin-top:20px" data-list="Students|Graduates|Professionals|Healthcare professionals|Allied healthcare professionals|Faculty members|Teachers|Trainers|Mentors|Researchers|Consultants|Entrepreneurs|Volunteers|Social contributors|Institutions|Organisations|Industry representatives|Community leaders|Other eligible contributors"></ul>
  <p class="lead center" style="margin-top:14px;font-size:13.5px">Specific eligibility criteria may apply to individual awards.</p>
</div></section>

<section class="s alt" id="categories"><div class="wrap">
  <div class="center rv"><span class="eyebrow">Award Categories</span><h2 class="t">Find the Award That Fits</h2>
    <p class="lead">{{ org_short('GAHSC') }} may introduce or operate different award categories according to its annual recognition framework. Suggested categories include:</p></div>
  <div class="tools rv"><div class="srch"><svg viewBox="0 0 24 24"><circle cx="11" cy="11" r="7"/><path d="M21 21l-4.3-4.3"/></svg><input id="aq" type="search" placeholder="Search awards (e.g. educator, research)" aria-label="Search awards"></div>
    <div class="fil" id="fil" role="group" aria-label="Filter by group"></div></div>
  <div class="count" id="acount" aria-live="polite"></div>
  <div class="grid g4" id="agrid"></div>
  <div class="bnote rv" style="margin-top:24px">Award categories, dates and eligibility requirements may be announced separately and can change from year to year.</div>
</div></section>

<section class="s"><div class="wrap">
  <div class="center rv"><span class="eyebrow">Recognition Types</span><h2 class="t">How Recognition May Be Presented</h2><p class="lead">Depending on the programme, recognition may include:</p></div>
  <div class="types rv" id="types" style="margin-top:28px"></div>
  <p class="lead center" style="margin-top:16px;font-size:13.5px">The exact form of recognition will depend on the particular programme.</p>
</div></section>

<section class="s alt" id="nominate"><div class="wrap">
  <div class="center rv"><span class="eyebrow">Award Nomination</span><h2 class="t">How Nominations Work</h2><p class="lead">Eligible individuals or organisations may be nominated for suitable recognition. The nomination process may vary according to the award category.</p></div>
  <div class="grid g3" style="margin-top:30px">
    <div class="card bar4 rv"><div class="ico">🙋</div><h3>Who Can Nominate</h3><ul class="chk" data-list="Self|{{ org_short('GAHSC') }} members|Faculty|Professionals|Institutions|Organisations|Colleagues|Community members|Other eligible nominators"></ul></div>
    <div class="card bar4 rv"><div class="ico">📝</div><h3>Self-Nomination</h3><p>Where permitted, applicants may nominate themselves. Self-nomination does not provide any advantage in the evaluation process.</p><p style="margin:8px 0 6px">All nominations are expected to meet the applicable:</p><ul class="chk" data-list="Eligibility criteria|Documentation requirements|Submission requirements|Evaluation criteria"></ul></div>
    <div class="card bar4 rv"><div class="ico">👥</div><h3>Third-Party Nomination</h3><p>A person may nominate another eligible individual or organisation where third-party nomination is permitted.</p><p style="margin-top:8px">The nominator should provide genuine and verifiable information. False, misleading or unsupported claims may result in rejection of the nomination.</p></div>
  </div>
  <div class="split" style="margin-top:34px">
    <div class="card rv"><span class="eyebrow">Eligibility</span><h3>Eligibility Criteria</h3><p style="margin-bottom:8px">Eligibility may be based on factors such as:</p>
      <ul class="chk two" data-list="Relevant achievement|Professional contribution|Academic performance|Experience|Community contribution|Innovation|Leadership|Research|Impact|Quality of work|Duration of contribution|Supporting evidence"></ul>
      <div class="bnote">Different awards may have different eligibility requirements.</div></div>
    <div class="card rv"><span class="eyebrow">Documents</span><h3>Supporting Documents</h3><p style="margin-bottom:8px">Depending on the award category, nominees may be asked to provide:</p>
      <ul class="chk two" data-list="Identity proof|Photograph|Educational qualification documents|Professional qualification documents|Experience documents|Achievement certificates|Awards previously received|Publications|Research documents|Project information|Community service evidence|Media/publication references|Organisation documents|Recommendation letters|Portfolio/CV|Other relevant supporting documents"></ul>
      <div class="bnote">Only relevant documents should be submitted.</div></div>
  </div>
</div></section>

<section class="s" id="evaluation"><div class="wrap">
  <div class="center rv"><span class="eyebrow">Evaluation Framework</span><h2 class="t">How Nominations Are Evaluated</h2><p class="lead">Awards may be evaluated using appropriate criteria such as:</p></div>
  <div class="tw rv" style="margin-top:28px"><table><thead><tr><th>Evaluation Area</th><th>Indicative Consideration</th></tr></thead><tbody id="etab"></tbody></table></div>
  <div class="bnote rv">The weightage may vary by award category.</div>
  <div class="grid g2" style="margin-top:34px">
    <div class="card rv"><span class="eyebrow">Fairness</span><h3>Transparency &amp; Fairness</h3><p style="margin-bottom:8px">{{ org_short('GAHSC') }} aims to maintain a fair and structured recognition process. Applicants should understand that:</p>
      <ul class="chk" data-list="Submission does not guarantee selection.|Every nomination may not result in an award.|Incomplete applications may not be considered.|False information may lead to rejection.|Supporting evidence may be requested.|The applicable selection process may vary by award.|The final decision depends on the relevant evaluation process."></ul></div>
    <div class="grid" style="gap:20px">
      <div class="card rv"><span class="eyebrow">Panel</span><h3>Award Selection Committee</h3><p style="margin-bottom:8px">Where applicable, an appropriate review or selection panel may be constituted. The panel may consider:</p>
        <ul class="chips" style="justify-content:flex-start" data-list="Eligibility|Supporting evidence|Achievement|Impact|Contribution|Professional relevance|Award-specific criteria"></ul>
        <div class="bnote">Panel composition may vary according to the nature of the award.</div></div>
      <div class="card rv"><span class="eyebrow">References</span><h3>Recommendation &amp; References</h3><p style="margin-bottom:8px">Certain categories may allow or require recommendations from:</p>
        <ul class="chips" style="justify-content:flex-start" data-list="Faculty members|Employers|Institutions|Professional colleagues|Organisations|Community representatives|Industry professionals"></ul>
        <div class="bnote">Recommendations should be genuine and independently provided.</div></div>
    </div>
  </div>
</div></section>

<section class="s alt" id="process"><div class="wrap">
  <div class="center rv"><span class="eyebrow">Nomination Review Process</span><h2 class="t">From Submission to Recognition</h2></div>
  <div class="tl" id="tl"></div>
</div></section>

<section class="s" id="recognition"><div class="wrap">
  <div class="center rv"><span class="eyebrow">Who Is Recognised</span><h2 class="t">Recognition by Group</h2></div>
  <div class="tabs" id="tabs" role="tablist"></div>
  <div class="panel rv" id="panes"></div>
  <div class="card rv" style="margin-top:26px"><span class="eyebrow">Annual Recognition Programme</span><h3>Periodic &amp; Annual Initiatives</h3><p style="margin-bottom:10px">{{ org_short('GAHSC') }} may organise periodic or annual recognition initiatives. These may include:</p>
    <ul class="chips" style="justify-content:flex-start" data-list="Annual Awards|Member Recognition|Excellence Awards|Special Recognition|Community Contribution Awards|Professional Achievement Recognition"></ul>
    <div class="bnote">Dates, categories and eligibility requirements may be announced separately.</div></div>
</div></section>

<section class="s alt" id="rules"><div class="wrap">
  <div class="center rv"><span class="eyebrow">Terms &amp; Guidelines</span><h2 class="t">Please Read Before You Nominate</h2></div>
  <div class="grid g3" id="rg" style="margin-top:30px"></div>
</div></section>

<section class="s"><div class="wrap">
  <div class="cta rv"><h2>{{ $sec('cta','title') }}</h2>
    <p>{{ $sec('cta','body') }}</p>
    <div class="acts"><a class="btn p" href="{{ route('award-nomination') }}">NOMINATE FOR AN AWARD</a><a class="btn g" href="#categories">VIEW AWARD CATEGORIES</a><a class="btn g" href="{{ route('contact-us') }}">CONTACT US</a></div></div>
</div></section>

<section class="s alt" id="faq"><div class="wrap">
  <div class="center rv"><span class="eyebrow">FAQ</span><h2 class="t">Frequently Asked Questions</h2></div>
  <div style="margin-top:28px" id="faqs"></div>
</div></section>

<section class="s"><div class="wrap">
  <div class="phil rv"><span class="eyebrow">Our Recognition Philosophy</span><h2>Recognise Achievement. Appreciate Contribution. Inspire Excellence.</h2>
    <p>{{ org_short('GAHSC') }} seeks to encourage a culture where genuine achievements and meaningful contributions are appreciated. The objective is not simply to distribute awards, but to encourage individuals and organisations to continue contributing towards:</p>
    <ul class="chips" data-list="Education|Healthcare|Skills|Innovation|Professional Development|Community|Society"></ul></div>
  <div class="notice rv" style="margin-top:34px"><h3>⚠ Important Notice</h3>
    <p>Awards and recognition are subject to the applicable category-specific criteria, verification requirements and selection procedures.</p>
    <p>An award, certificate, trophy or recognition issued under an organisational recognition programme does not automatically constitute government recognition, statutory approval, professional registration, academic equivalence, employment eligibility or a professional licence.</p>
    <p>Applicants should independently verify any regulatory, professional or statutory requirements applicable to their field.</p></div>
</div></section>

<section class="s alt" id="contact"><div class="wrap">
  <div class="center rv"><span class="eyebrow">Explore More</span><h2 class="t">More Ways to Get Involved</h2></div>
  <div class="grid g5" id="hl" style="margin-top:28px"></div>
  <div class="center rv" style="margin-top:56px"><span class="eyebrow">Contact Us</span><h2 class="t">{{ org_name('Globe Allied Healthcare Skill Council') }} ({{ org_short('GAHSC') }})</h2></div>
  <div class="grid g4 ct" style="margin-top:24px">
    <div class="card rv"><div class="ic">📍</div><h3>Address</h3><p>{{ org_contact('address', ('' . org_contact('address', 'Ground Floor, Right Side Block, 4 No. Debinibas Road, Motijheel, Telipukur, Dumdum') . ', Kolkata – 700074, West Bengal, India')) }}</p></div>
    <div class="card rv"><div class="ic">📞</div><h3>Phone</h3><p><a href="tel:{{ org_contact('phone', '+919432719713') }}">{{ org_contact('phone', '+91 94327 19713') }}</a></p></div>
    <div class="card rv"><div class="ic">✉️</div><h3>Email</h3><p><a href="mailto:{{ org_contact('email', 'globechealth@gmail.com') }}">{{ org_contact('email', 'globechealth@gmail.com') }}</a></p></div>
    <div class="card rv"><div class="ic">🌐</div><h3>Website</h3><p><a href="https://globechealth.ac.in/">globechealth.ac.in</a></p></div>
  </div>
</div></section>
<footer><div style="margin-bottom:6px;display:flex;justify-content:center;"><x-org-name variant="inline" /></div>&copy; 2017-{{ date('Y') }} {{ org_name('Globe Allied Healthcare Skill Council') }}. All rights reserved.</footer>

<div class="mob"><a class="btn m" href="{{ route('award-nomination') }}">Nominate Now</a><a class="btn o" href="#categories">Categories</a></div>
<button class="top" id="top" aria-label="Back to top">↑</button>

<script>
const $=s=>document.querySelector(s),$$=s=>[...document.querySelectorAll(s)],L=s=>s.split("|");
/* [emoji, name, description, group] */
const AW=[["📘","Academic Excellence Award","For notable academic achievement.","Education & Training"],["💼","Professional Excellence Award","For significant professional contribution.","Professional & Industry"],["🩺","Healthcare Excellence Award","For eligible contributions in healthcare-related fields.","Healthcare"],["🧪","Allied Healthcare Excellence Award","For contribution to allied healthcare education, services, training or development.","Healthcare"],["🛠️","Skill Development Champion Award","For meaningful contribution to skill development.","Education & Training"],["👩‍🏫","Outstanding Educator Award","For educators demonstrating notable contribution to learning and development.","Education & Training"],["🎯","Outstanding Trainer Award","For trainers contributing to effective skill development and professional learning.","Education & Training"],["🔬","Research & Innovation Award","For notable research, innovation or knowledge-development contributions.","Leadership & Innovation"],["🌍","Community Service Award","For meaningful community-oriented contribution.","Community & Social"],["🤲","Social Welfare Contribution Award","For notable contribution towards social welfare.","Community & Social"],["❤️","Volunteer Excellence Award","For sustained and meaningful voluntary contribution.","Community & Social"],["🚀","Young Achiever Award","For eligible young individuals demonstrating noteworthy achievement.","Youth & Emerging"],["🌱","Emerging Professional Award","For promising professionals showing significant potential and contribution.","Youth & Emerging"],["🧭","Leadership Excellence Award","For demonstrated leadership and positive contribution.","Leadership & Innovation"],["💡","Entrepreneurship & Innovation Award","For entrepreneurial or innovative initiatives.","Leadership & Innovation"],["🏭","Industry Contribution Award","For meaningful contribution to professional or industry development.","Professional & Industry"],["👩‍💼","Women Leadership & Achievement Award","For eligible women demonstrating notable achievement or leadership.","Leadership & Innovation"],["🏅","Lifetime Contribution Recognition","For substantial contribution over an extended period.","Special"],["🏛️","Institutional Excellence Award","For eligible institutions demonstrating notable performance or contribution.","Professional & Industry"],["✨","Special Recognition Award","For exceptional contributions that may not fall within a standard category.","Special"]];
const TYPES=[["🏆","Award"],["📜","Certificate of Recognition"],["📄","Certificate of Appreciation"],["✉️","Appreciation Letter"],["🎁","Memento"],["🪧","Plaque"],["🥇","Trophy"],["🔖","Special Citation"],["💻","Digital Recognition"],["🌟","Member Achievement Feature"],["📢","Official Recognition Announcement"]];
const EVAL=[["Achievement","Quality and significance of achievement"],["Impact","Positive impact created"],["Contribution","Nature and extent of contribution"],["Innovation","Creativity or innovation"],["Professionalism","Professional conduct and quality"],["Leadership","Leadership and initiative"],["Community Value","Benefit to community/society"],["Sustainability","Continuity and long-term contribution"],["Evidence","Quality and verifiability of supporting information"]];
const STEPS=[["Submission","Nomination is submitted through the applicable form."],["Acknowledgement","A nomination reference number may be generated."],["Preliminary Review","The submission may be checked for completeness and basic eligibility."],["Document Verification","Supporting documents may be reviewed where required."],["Evaluation","The nomination may be evaluated against the applicable criteria."],["Shortlisting","Eligible nominations may be shortlisted."],["Final Review","The final selection may be made through the applicable internal process."],["Notification","Selected applicants may be contacted through the registered communication details."],["Recognition","The award or recognition may be presented through the applicable format."]];
const GROUPS=[["Students","Student-related recognition may consider:",L("Academic excellence|Leadership|Innovation|Research|Community service|Volunteering|Skill development|Outstanding projects|Entrepreneurship|Social contribution"),"Students may be required to provide appropriate institutional or academic evidence."],
["Professionals","Professional recognition may consider:",L("Career achievements|Professional contribution|Leadership|Innovation|Training and mentoring|Research|Industry contribution|Community service|Professional development"),""],
["Educators & Trainers","Educators and trainers may be considered based on:",L("Teaching contribution|Training quality|Mentoring|Innovation in education|Student development|Skill-development contribution|Academic contribution|Community education"),""],
["Research & Innovation","Recognition may be considered for:",L("Research projects|Innovative solutions|Educational innovation|Healthcare-related innovation|Skill-development innovation|Technology-based initiatives|Publications|Research contributions"),"Any research-related submission must comply with applicable ethical and intellectual-property requirements."],
["Institutions","Institutions and organisations may be considered based on:",L("Educational contribution|Skill development|Community engagement|Innovation|Professional development|Social responsibility|Industry collaboration|Sustainable initiatives"),""],
["Community","{{ org_short('GAHSC') }} may consider recognition for individuals or organisations contributing to:",L("Education|Healthcare awareness|Skill development|Community development|Social welfare|Volunteer initiatives|Youth development|Awareness programmes|Educational outreach"),"The focus should be on genuine contribution and demonstrable impact."]];
const RULES=[
["🚫","No Guaranteed Award","Participation in a nomination process does not guarantee:",L("Award selection|Shortlisting|Certificate|Trophy|Public recognition|Publication|Media coverage"),"Selection depends on the applicable criteria and review process.",1],
["🔍","Verification of Achievements","{{ org_short('GAHSC') }} may request verification where necessary. This may include:",L("Original documents|Institutional confirmation|Professional registration details|Published work|Recommendation|Project evidence|Other supporting material"),"Providing false or fabricated information may result in disqualification.",0],
["💳","Award Nomination Fee","If any award programme involves an application or processing fee, the applicable fee, payment method and terms are clearly displayed on the relevant award page or nomination form.","","Submission of a nomination should not be interpreted as a guarantee of selection or award.",0],
["🏷️","Use of Award & Recognition","Recipients may mention an award from {{ org_short('GAHSC') }} only in an accurate and non-misleading manner. Recipients should not represent an award as:",L("Government approval|Statutory recognition|Professional licence|Academic degree|University qualification|Regulatory registration"),"…unless separately supported by the competent authority.",1],
["📣","Publicity & Consent","Subject to applicable consent and organisational policy, recipients may be featured through suitable channels. Possible information:",L("Name|Award category|Professional profile|Achievement|Photograph|Organisation|Recognition details"),"Sensitive personal information should not be unnecessarily published.",0],
["↩️","Withdrawal of Recognition","Where serious issues are subsequently established, recognition may be reviewed. Examples:",L("False information|Forged documents|Misrepresentation|Fraud|Serious misconduct|Material breach of applicable terms"),"Any action should follow the applicable organisational procedure.",1],
["©️","Intellectual Property","Nominees must ensure that submitted material does not unlawfully infringe third-party intellectual-property rights:",L("Images|Articles|Research|Presentations|Videos|Documents|Project materials"),"",0],
["🤝","Awards & Membership","{{ org_short('GAHSC') }} membership may provide access to information about applicable recognition opportunities.","","Membership does not automatically qualify a person for an award. Members and non-members may be considered where the particular award programme permits.",0]];
const FAQ=@json($faqPairs);
const HL=[["🏆","Awards & Recognition","Explore available recognition categories and programmes.","VIEW AWARDS","#categories"],["📝","Award Nomination","Nominate yourself or an eligible individual where permitted.","NOMINATE NOW","{{ route('award-nomination') }}"],["🌟","Honorary Awards","Learn about honorary recognition and eligibility.","VIEW HONORARY AWARDS","{{ route('honorary-awards') }}"],["🤝","Volunteer Recognition","Discover opportunities to contribute and be recognised for meaningful service.","VOLUNTEER WITH US","{{ route('become-a-volunteer') }}"],["👤","Member Recognition","Explore ways members may participate in recognition initiatives.","MEMBER RECOGNITION","{{ route('member-engagement') }}"]];

/* ---------- render ---------- */
const lis=(a,c="")=>`<ul class="chk ${c}">${a.map(x=>`<li>${x}</li>`).join("")}</ul>`;
$$("[data-list]").forEach(el=>el.innerHTML=el.dataset.list.split("|").map(t=>`<li>${t}</li>`).join(""));
$("#types").innerHTML=TYPES.map(t=>`<div class="ty"><span>${t[0]}</span>${t[1]}</div>`).join("");
$("#etab").innerHTML=EVAL.map(e=>`<tr><td>${e[0]}</td><td>${e[1]}</td></tr>`).join("");
$("#tl").innerHTML=STEPS.map(s=>`<div class="ts rv"><b>${s[0]}</b><p>${s[1]}</p></div>`).join("");
$("#tabs").innerHTML=GROUPS.map((g,i)=>`<button class="tab ${i?"":"on"}" role="tab">${g[0]}</button>`).join("");
$("#panes").innerHTML=GROUPS.map((g,i)=>`<div class="pane ${i?"":"on"}"><h3>Recognition of ${g[0]}</h3><p>${g[1]}</p>${lis(g[2],"two")}${g[3]?`<div class="bnote">${g[3]}</div>`:""}</div>`).join("");
$("#rg").innerHTML=RULES.map(r=>`<article class="card bar4 rv"><div class="ico">${r[0]}</div><h3>${r[1]}</h3><p style="margin-bottom:6px">${r[2]}</p>${r[3]?lis(r[3],r[5]?"x":""):""}${r[4]?`<div class="bnote">${r[4]}</div>`:""}</article>`).join("");
$("#faqs").innerHTML=FAQ.map((f,i)=>`<div class="q rv"><button aria-expanded="false">${i+1}. ${f[0]}</button><div class="a">${f[1]}</div></div>`).join("");
$("#hl").innerHTML=HL.map(h=>`<div class="card hl rv"><span class="e">${h[0]}</span><h3>${h[1]}</h3><p>${h[2]}</p><a class="btn m" href="${h[4]}">${h[3]}</a></div>`).join("");

/* award finder */
const GRP=["All",...new Set(AW.map(a=>a[3]))];let grp="All",q="";
$("#fil").innerHTML=GRP.map(g=>`<button class="fb ${g==="All"?"on":""}" data-g="${g}">${g}</button>`).join("");
const slug=s=>s.toLowerCase().replace(/[^a-z0-9]+/g,"-").replace(/^-|-$/g,"");
function draw(){
  const r=AW.map((a,i)=>({a,i})).filter(({a})=>(grp==="All"||a[3]===grp)&&(!q||(a[1]+" "+a[2]+" "+a[3]).toLowerCase().includes(q)));
  $("#acount").innerHTML=`Showing <b>${r.length}</b> of <b>${AW.length}</b> award categories`;
  $("#agrid").innerHTML=r.length?r.map(({a,i},k)=>`<article class="card aw" data-n="${String(i+1).padStart(2,"0")}" style="animation-delay:${k*40}ms"><div class="ico">${a[0]}</div><div class="grp">${a[3]}</div><h3>${a[1]}</h3><p>${a[2]}</p><a href="{{ route('award-nomination') }}?award=${slug(a[1])}">Nominate for this award <span aria-hidden="true">→</span></a></article>`).join(""):`<div class="empty"><b>No awards match your search.</b><br>Try a different word or choose "All".</div>`}
$("#fil").onclick=e=>{const b=e.target.closest(".fb");if(!b)return;$$(".fb").forEach(x=>x.classList.remove("on"));b.classList.add("on");grp=b.dataset.g;draw()};
$("#aq").oninput=e=>{q=e.target.value.trim().toLowerCase();draw()};draw();

/* interactions */
$$(".tab").forEach((t,i)=>t.onclick=()=>{$$(".tab").forEach(x=>x.classList.remove("on"));t.classList.add("on");$$(".pane").forEach((p,j)=>p.classList.toggle("on",i===j))});
$$(".q button").forEach(b=>b.onclick=()=>{const q=b.parentElement,a=q.querySelector(".a"),o=q.classList.toggle("open");a.style.maxHeight=o?a.scrollHeight+"px":0;b.setAttribute("aria-expanded",o)});
const io=new IntersectionObserver(es=>es.forEach(x=>{if(x.isIntersecting){x.target.classList.add("in");io.unobserve(x.target)}}),{threshold:.08});
$$(".rv").forEach((el,i)=>{el.style.transitionDelay=(i%3)*80+"ms";io.observe(el)});
const links=$$("#sub a[href^='#']"),secs=links.map(a=>$(a.getAttribute("href")));
const spy=new IntersectionObserver(es=>es.forEach(e=>{if(e.isIntersecting)links.forEach(l=>l.classList.toggle("on",l.getAttribute("href")==="#"+e.target.id))}),{rootMargin:"-45% 0px -50% 0px"});
secs.forEach(s=>s&&spy.observe(s));
const toTop=$("#top");addEventListener("scroll",()=>toTop.classList.toggle("show",scrollY>700),{passive:true});toTop.onclick=()=>scrollTo({top:0,behavior:"smooth"});
</script>

<x-whatsapp-button />
</body>
</html>
