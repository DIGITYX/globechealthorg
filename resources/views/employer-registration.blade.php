<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Employer Registration | {{ org_name('Globe Allied Healthcare Skill Council') }}</title>
<meta name="csrf-token" content="{{ csrf_token() }}">
<meta name="description" content="Register your organisation with {{ org_short('GAHSC') }} for recruitment, internships, industry interaction, skill development and professional networking.">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<style>
:root{--maroon:#7a0000;--maroon-d:#4d0000;--green:#4cb54c;--green-d:#2f7d32;--orange:#f59e2c;--gold:#d9a441;--cream:#fffdee;--ink:#2a1d1d;--muted:#6f5f5f;--line:#f0e3cf;--r:22px;--shadow:0 16px 44px rgba(122,0,0,.12)}
*{box-sizing:border-box;margin:0;padding:0}
html{scroll-behavior:smooth;scroll-padding-top:20px}
body{font-family:'Poppins',system-ui,sans-serif;background:var(--cream);color:var(--ink);line-height:1.65;overflow-x:hidden}
a{color:inherit;text-decoration:none}button{font-family:inherit}ul{list-style:none}
:focus-visible{outline:3px solid var(--orange);outline-offset:2px}
.wrap{width:min(1180px,92%);margin:auto}
section.s{padding:56px 0}.alt{background:linear-gradient(180deg,#fff8e8,var(--cream))}
.eyebrow{display:inline-block;font-size:12.5px;font-weight:700;letter-spacing:2px;text-transform:uppercase;color:var(--orange);margin-bottom:6px}
h2.t{font-size:clamp(25px,3.4vw,36px);color:var(--maroon);line-height:1.2;margin-bottom:10px}
.lead{color:var(--muted);max-width:780px}.center{text-align:center}.center .lead{margin:auto}
.btn{display:inline-flex;align-items:center;justify-content:center;gap:8px;padding:14px 28px;border-radius:30px;font:600 14.5px Poppins;border:2px solid transparent;cursor:pointer;transition:.3s}
.btn.p{background:var(--orange);color:var(--maroon-d)}.btn.p:hover{background:#fff;transform:translateY(-3px);box-shadow:0 12px 26px rgba(0,0,0,.25)}
.btn.g{color:#fff;border-color:rgba(255,255,255,.5)}.btn.g:hover{background:#fff;color:var(--maroon)}
.btn.m{background:linear-gradient(135deg,var(--maroon),#b01515);color:#fff}.btn.m:hover{transform:translateY(-3px);box-shadow:0 12px 26px rgba(122,0,0,.3)}
.btn.o{background:#fff;border-color:var(--maroon);color:var(--maroon)}.btn.o:hover{background:var(--maroon);color:#fff}

.bar{position:absolute;inset:0 0 auto 0;z-index:5;padding:18px 0}
.bar .wrap{display:flex;align-items:center;justify-content:space-between}
.bar img{height:54px;background:#fff;border-radius:50%;padding:4px}
.bar a.back{color:#fff;font-size:14px;border:1px solid rgba(255,255,255,.45);padding:8px 18px;border-radius:30px;transition:.3s}.bar a.back:hover{background:#fff;color:var(--maroon)}
.hero{position:relative;background:linear-gradient(135deg,var(--maroon),var(--maroon-d));color:#fff;padding:150px 0 120px;text-align:center;overflow:hidden}
.blob{position:absolute;border-radius:50%;filter:blur(60px);opacity:.5;animation:float 12s ease-in-out infinite}
.b1{width:340px;height:340px;background:var(--orange);left:-90px;top:-60px}.b2{width:300px;height:300px;background:var(--green);right:-60px;bottom:-60px;animation-delay:-5s}
@keyframes float{50%{transform:translate(30px,40px) scale(1.12)}}
.ribbon{position:absolute;top:0;right:8%;width:120px;height:90px;transform:skewX(-14deg);display:flex;gap:10px;border-radius:0 0 8px 8px;overflow:hidden}
.ribbon i{flex:1;background:var(--orange)}.ribbon i+i{background:var(--green)}
.trophy{font-size:50px;display:block;margin-bottom:6px;animation:bob 3s ease-in-out infinite;position:relative;filter:drop-shadow(0 8px 14px rgba(0,0,0,.35))}
@keyframes bob{50%{transform:translateY(-8px) rotate(-4deg)}}
.tag{display:inline-block;padding:6px 18px;border-radius:30px;background:rgba(255,255,255,.14);border:1px solid rgba(255,255,255,.3);font-size:13px;letter-spacing:2px;text-transform:uppercase;position:relative}
.hero h1{font-size:clamp(34px,6vw,62px);font-weight:800;line-height:1.1;margin:16px 0 12px;position:relative}
.hero h1 span{background:linear-gradient(90deg,var(--orange),#ffd98a);-webkit-background-clip:text;background-clip:text;color:transparent}
.hero p{max-width:740px;margin:0 auto 26px;color:#f3dede;position:relative}
.acts{display:flex;gap:12px;justify-content:center;flex-wrap:wrap;position:relative}
.motto{display:flex;gap:10px;justify-content:center;flex-wrap:wrap;margin-top:28px;position:relative}
.motto span{padding:6px 20px;border-radius:30px;background:rgba(255,255,255,.12);border:1px solid rgba(255,255,255,.28);font-size:13.5px;font-weight:600;animation:glow 6s infinite}.motto span:nth-child(2){animation-delay:1.5s}.motto span:nth-child(3){animation-delay:3s}
@keyframes glow{50%{background:rgba(245,158,44,.35)}}
.hero svg.w{position:absolute;bottom:-1px;left:0;width:100%;height:70px}

.grid{display:grid;gap:20px}.g2{grid-template-columns:repeat(2,1fr)}.g3{grid-template-columns:repeat(3,1fr)}.g4{grid-template-columns:repeat(4,1fr)}.g5{grid-template-columns:repeat(5,1fr)}
.card{background:#fff;border-radius:var(--r);padding:26px;box-shadow:0 8px 26px rgba(122,0,0,.08);transition:.3s;position:relative;overflow:hidden}
.card:hover{transform:translateY(-6px);box-shadow:var(--shadow)}
.card h3{color:var(--maroon);font-size:18px;line-height:1.3;margin-bottom:6px}.card p{color:var(--muted);font-size:14px}
.bar4{border-top:5px solid var(--orange)}.bar4:nth-child(3n+2){border-color:var(--green)}.bar4:nth-child(3n){border-color:var(--maroon)}
.ico{width:54px;height:54px;border-radius:16px;display:grid;place-items:center;font-size:26px;background:linear-gradient(135deg,#fff3dc,#ffe1ad);margin-bottom:14px;transition:.4s}
.card:hover .ico{transform:rotate(-8deg) scale(1.1);background:linear-gradient(135deg,var(--orange),#ffbf5e)}
.chk li{position:relative;padding:6px 0 6px 28px;font-size:14px;border-bottom:1px dashed var(--line)}.chk li:last-child{border:0}
.chk li::before{content:"";position:absolute;left:0;top:10px;width:17px;height:17px;border-radius:50%;background:var(--green) url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24'%3E%3Cpath d='M5 13l4 4L19 7' fill='none' stroke='white' stroke-width='3.5'/%3E%3C/svg%3E") center/11px no-repeat}
.chk.x li::before{background:#d9534f url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24'%3E%3Cpath d='M6 6l12 12M18 6L6 18' stroke='white' stroke-width='3.5'/%3E%3C/svg%3E") center/10px no-repeat}
.chk.two{columns:2;column-gap:34px}.chk.two li{break-inside:avoid}
.chips{display:flex;flex-wrap:wrap;gap:10px;justify-content:center}.chips li{background:#fff;border:1.5px solid var(--line);padding:8px 18px;border-radius:30px;font-size:13.5px;font-weight:500;transition:.25s}.chips li:hover{border-color:var(--orange);background:#fff3dc;transform:translateY(-3px)}
.bnote{margin-top:12px;font-size:13px;color:var(--muted);background:#fff8ec;border-left:4px solid var(--orange);padding:9px 14px;border-radius:8px}
.split{display:grid;grid-template-columns:1fr 1fr;gap:34px;align-items:start}.split>*{min-width:0}
.area{padding:20px}.area h3{font-size:16px}.area p{font-size:13.2px}

/* quick steps */
.qs{display:grid;grid-template-columns:repeat(4,1fr);gap:16px;counter-reset:q;margin-top:34px}
.qi{background:#fff;border-radius:18px;padding:40px 16px 18px;text-align:center;box-shadow:0 8px 22px rgba(122,0,0,.08);position:relative;transition:.3s;font-size:13.5px;margin-top:14px}.qi:hover{transform:translateY(-6px)}
.qi::before{counter-increment:q;content:counter(q);position:absolute;top:-16px;left:50%;transform:translateX(-50%);width:40px;height:40px;border-radius:50%;background:linear-gradient(135deg,var(--maroon),#b01515);color:#fff;display:grid;place-items:center;font-weight:800;border:4px solid var(--cream)}
.qi b{display:block;color:var(--maroon);font-size:15px}

/* form */
.shell{display:grid;grid-template-columns:270px 1fr;gap:28px;align-items:start}
.side{position:sticky;top:18px;background:#fff;border-radius:var(--r);padding:22px 18px;box-shadow:var(--shadow)}
.side h4{color:var(--maroon);font-size:15px;margin-bottom:12px}
.pbar{height:8px;background:var(--line);border-radius:8px;overflow:hidden;margin-bottom:6px}.pbar i{display:block;height:100%;width:0;background:linear-gradient(90deg,var(--orange),var(--green));transition:.4s}
.pct{font-size:12px;color:var(--muted);margin-bottom:14px}
.sl li{display:flex;gap:10px;align-items:center;padding:7px 8px;border-radius:12px;font-size:13px;color:var(--muted);transition:.25s}
.sl li b{flex:none;width:24px;height:24px;border-radius:50%;display:grid;place-items:center;background:var(--line);font-size:11.5px;color:var(--maroon)}
.sl li.on{background:#fff3dc;color:var(--maroon);font-weight:600}.sl li.on b{background:var(--maroon);color:#fff}
.sl li.done b{background:var(--green);color:#fff}.sl li.done{color:var(--ink);cursor:pointer}.sl li.skip{display:none}
.formcard{background:#fff;border-radius:28px;box-shadow:var(--shadow);padding:38px;position:relative;overflow:hidden}
.formcard::before{content:"";position:absolute;top:0;left:0;right:0;height:6px;background:linear-gradient(90deg,var(--maroon),var(--orange),var(--green))}
.chosen{display:none;margin-bottom:18px;background:#fff8ec;border:2px solid var(--orange);border-radius:14px;padding:10px 16px;font-size:13.5px}.chosen.show{display:block}.chosen b{color:var(--maroon)}
.step{display:none;animation:fade .4s}.step.on{display:block}@keyframes fade{from{opacity:0;transform:translateX(18px)}}
.step h3{color:var(--maroon);font-size:23px}.step .sub{color:var(--muted);font-size:14px;margin:2px 0 22px}
.fgrid{display:grid;grid-template-columns:repeat(2,1fr);gap:4px 18px}.full{grid-column:1/-1}
.sec{grid-column:1/-1;margin:8px 0 12px;padding:8px 14px;background:linear-gradient(90deg,#fff3dc,transparent);border-left:4px solid var(--orange);border-radius:6px;font-weight:700;color:var(--maroon);font-size:14px}
.fld{margin-bottom:16px;min-width:0}
.fld>label.lb,.fld>.lb{display:block;font-size:13.5px;font-weight:600;margin-bottom:6px}.fld .rq{color:#d33}.fld .hint{font-weight:400;color:var(--muted);font-size:12px;display:block}
.fld input[type=text],.fld input[type=email],.fld input[type=tel],.fld input[type=date],.fld input[type=url],.fld input[type=number],.fld select,.fld textarea{width:100%;padding:12px 14px;border:1.5px solid var(--line);border-radius:12px;font:400 14.5px Poppins;background:#fffdf8;outline:none;color:var(--ink);transition:.25s}
.fld textarea{min-height:104px;resize:vertical}
.fld input:focus,.fld select:focus,.fld textarea:focus{border-color:var(--orange);box-shadow:0 0 0 4px rgba(245,158,44,.18);background:#fff}
.opts{display:flex;flex-wrap:wrap;gap:8px}.opt{position:relative}.opt input{position:absolute;opacity:0;inset:0;width:100%;height:100%;cursor:pointer}
.opt span{display:block;padding:8px 16px;border:1.5px solid var(--line);border-radius:30px;font-size:13.5px;background:#fffdf8;transition:.2s;color:var(--muted)}
.opt:hover span{border-color:var(--orange)}.opt input:checked+span{background:var(--maroon);border-color:var(--maroon);color:#fff;transform:scale(1.03)}
.opt input:focus-visible+span{box-shadow:0 0 0 3px rgba(245,158,44,.4)}
.upl{border:2px dashed var(--orange);background:#fffaf1;border-radius:14px;padding:16px;text-align:center;font-size:13px;color:var(--muted);cursor:pointer;transition:.25s}
.upl:hover,.upl.over{background:#fff3dc}.upl b{color:var(--maroon)}.upl input{display:none}
.upl img{display:block;margin:8px auto 0;width:74px;height:90px;object-fit:cover;border-radius:10px;border:2px solid var(--orange)}
.fl{margin-top:8px;display:flex;flex-direction:column;gap:6px;text-align:left}.fl span{display:flex;justify-content:space-between;gap:8px;background:#fff;border:1px solid var(--line);border-radius:10px;padding:5px 12px;font-size:12.5px;color:var(--green-d);font-weight:600;word-break:break-all}
.fl button{border:0;background:none;color:#d33;font-weight:700;cursor:pointer}
.cons{display:flex;gap:12px;align-items:flex-start;background:#fffaf1;border:1.5px solid var(--line);border-radius:14px;padding:14px 16px;font-size:13.5px;cursor:pointer;transition:.2s}
.fld>label.cons{display:flex;font-weight:400;margin-bottom:0}
.cons input{flex:none;width:20px;height:20px;margin-top:3px;accent-color:var(--maroon)}.cons:hover{border-color:var(--orange)}
.fld.err input:not([type=checkbox]):not([type=radio]),.fld.err select,.fld.err textarea{border-color:#d33}.fld.err .upl,.fld.err .cons{border-color:#d33}
.em{display:none;color:#d33;font-size:12px;margin-top:4px}.fld.err .em{display:block}
.cond{display:none}.cond.show{display:block}
.nonote{background:#eef8ee;border:1.5px solid #bfe3bf;color:var(--green-d);padding:14px 18px;border-radius:14px;font-size:14px;margin-bottom:12px}
.nav{display:flex;justify-content:space-between;gap:12px;margin-top:26px;padding-top:20px;border-top:1px dashed var(--line)}
.review{background:#fff8ec;border:2px solid var(--orange);border-radius:16px;padding:16px 18px;font-size:13.5px;margin:6px 0 10px}
.ok{display:none;text-align:center;padding:20px 8px}
.ok .tick{width:92px;height:92px;border-radius:50%;background:var(--green);margin:0 auto 16px;display:grid;place-items:center;animation:pop .5s}@keyframes pop{0%{transform:scale(0)}80%{transform:scale(1.15)}100%{transform:scale(1)}}
.ok svg{width:48px;height:48px;stroke:#fff;fill:none;stroke-width:3.5}.ok h3{color:var(--maroon);font-size:28px}.ok p{color:var(--muted);max-width:560px;margin:8px auto}
.ref{display:inline-block;margin:12px 0;padding:12px 28px;border:2px dashed var(--orange);border-radius:16px;background:#fff8ec;font-size:14px}.ref b{color:var(--maroon);font-size:20px;letter-spacing:1px;display:block}

/* after submit timeline */
.tl{position:relative;max-width:820px;margin:30px auto 0;padding-left:34px;counter-reset:t}
.tl::before{content:"";position:absolute;left:15px;top:6px;bottom:6px;width:3px;background:linear-gradient(var(--orange),var(--green))}
.ts{position:relative;background:#fff;border-radius:18px;padding:16px 22px;margin-bottom:14px;box-shadow:0 6px 20px rgba(122,0,0,.07);transition:.3s;counter-increment:t}.ts:hover{transform:translateX(8px)}
.ts::before{content:counter(t);position:absolute;left:-34px;top:14px;width:32px;height:32px;border-radius:50%;background:linear-gradient(135deg,var(--maroon),#b01515);color:#fff;display:grid;place-items:center;font-weight:700;font-size:14px;border:3px solid var(--cream)}
.ts b{color:var(--maroon);font-size:15px}.ts p{font-size:13.8px;color:var(--muted)}
.formula{display:flex;flex-wrap:wrap;gap:8px;justify-content:center;align-items:center;margin:14px 0}.formula span{background:#fff;border:2px solid var(--gold);border-radius:30px;padding:6px 16px;font-weight:600;font-size:13.5px;color:var(--maroon)}.formula i{font-style:normal;font-weight:800;color:var(--orange)}
.tabs{display:flex;gap:10px;justify-content:center;flex-wrap:wrap;margin:24px 0}
.tab{border:1.5px solid var(--line);background:#fff;padding:10px 22px;border-radius:30px;font:600 14px Poppins;color:var(--muted);cursor:pointer;transition:.25s}.tab:hover{border-color:var(--orange);color:var(--maroon)}.tab.on{background:var(--maroon);border-color:var(--maroon);color:#fff;transform:scale(1.04)}
.pane{display:none;animation:fade .4s}.pane.on{display:block}
.panel{background:#fff;border-radius:28px;padding:30px;box-shadow:var(--shadow);position:relative;overflow:hidden}
.panel::before{content:"";position:absolute;top:0;left:0;right:0;height:6px;background:linear-gradient(90deg,var(--maroon),var(--orange),var(--green))}
.q{background:#fff;border-radius:18px;margin:0 auto 12px;max-width:860px;box-shadow:0 6px 20px rgba(122,0,0,.07);overflow:hidden}
.q button{width:100%;text-align:left;background:none;border:0;padding:19px 24px;font:600 15.5px Poppins;color:var(--ink);cursor:pointer;display:flex;justify-content:space-between;gap:14px;align-items:center}
.q button::after{content:"+";font-size:26px;color:var(--orange);transition:.3s;flex:none}.q.open button::after{transform:rotate(45deg)}
.q .a{max-height:0;overflow:hidden;transition:max-height .4s;padding:0 24px;color:var(--muted);font-size:14.5px}.q.open .a{padding-bottom:19px}
.notice{background:linear-gradient(120deg,#fff3dc,#fff);border:2px solid var(--orange);border-radius:26px;padding:30px 34px}.notice h3{color:var(--maroon);margin-bottom:8px}.notice p{font-size:14.5px;margin-bottom:10px}.notice p:last-child{margin:0}
.cta{background:linear-gradient(120deg,var(--maroon),var(--maroon-d));color:#fff;border-radius:30px;padding:54px 30px;text-align:center;position:relative;overflow:hidden}
.cta::after{content:"";position:absolute;right:-60px;top:-60px;width:240px;height:240px;border-radius:50%;background:var(--orange);opacity:.25}
.cta h2{font-size:clamp(26px,3.6vw,36px);position:relative}.cta p{color:#f3dede;margin:8px 0 22px;position:relative}.cta .motto2{font-weight:700;letter-spacing:1.5px;color:var(--orange);margin-top:20px;font-size:13.5px;position:relative}.cta .acts{position:relative}
.hl{text-align:center;padding:28px 18px}.hl .e{font-size:36px;display:block;margin-bottom:6px}.hl .btn{margin-top:14px;padding:10px 18px;font-size:12.5px}
.ct .ic{width:48px;height:48px;border-radius:14px;display:grid;place-items:center;background:linear-gradient(135deg,var(--maroon),#b01515);font-size:20px;margin-bottom:12px}.ct p a:hover{color:var(--maroon)}
footer{text-align:center;padding:24px;font-size:13px;color:var(--muted);border-top:1px solid var(--line);margin-top:56px}
.rv{opacity:0;transform:translateY(28px);transition:opacity .8s,transform .8s}.rv.in{opacity:1;transform:none}

@media(max-width:1000px){.shell{grid-template-columns:1fr}.side{position:static}.sl{display:none}.g3,.g4{grid-template-columns:repeat(2,1fr)}.g5{grid-template-columns:repeat(3,1fr)}.split{grid-template-columns:1fr}.qs{grid-template-columns:repeat(2,1fr)}}
@media(max-width:640px){section.s{padding:44px 0}.g2,.g3,.g4,.g5,.qs,.fgrid{grid-template-columns:1fr}.chk.two{columns:1}.ribbon{display:none}.formcard{padding:26px 18px}.nav .btn{flex:1;padding:13px 10px}.tl{padding-left:30px}.panel{padding:22px 16px}}
@media(prefers-reduced-motion:reduce){*{animation:none!important;transition:none!important}}

.sp{display:flex;gap:10px;overflow-x:auto;padding:6px 2px 14px;scrollbar-width:thin;margin-top:28px}
.sn{flex:1;min-width:112px;border:2px solid var(--line);background:#fff;border-radius:18px;padding:14px 8px;cursor:pointer;text-align:center;transition:.3s;font:600 12.5px Poppins;color:var(--muted);position:relative;overflow:hidden}
.sn b{display:grid;place-items:center;width:34px;height:34px;margin:0 auto 6px;border-radius:50%;background:var(--line);color:var(--maroon);font-size:14px;transition:.3s}
.sn:hover{border-color:var(--orange)}.sn.on{border-color:var(--maroon);color:var(--maroon);transform:translateY(-4px);box-shadow:var(--shadow)}.sn.on b{background:var(--maroon);color:#fff}.sn.done b{background:var(--green);color:#fff}
.sn i{position:absolute;left:0;bottom:0;height:4px;width:0;background:var(--orange)}.sn.on.play i{animation:fillbar 4s linear forwards}@keyframes fillbar{to{width:100%}}
.sdet{background:linear-gradient(120deg,var(--maroon),var(--maroon-d));color:#fff;border-radius:22px;padding:26px 30px;display:flex;gap:16px;align-items:center;justify-content:space-between;flex-wrap:wrap;min-height:110px}
.sdet h3{font-size:21px;color:var(--orange)}.sdet p{color:#f3dede;font-size:14.5px;margin-top:2px}
.sdet button{border:1.5px solid rgba(255,255,255,.5);background:transparent;color:#fff;font:600 13px Poppins;padding:8px 18px;border-radius:30px;cursor:pointer}.sdet button:hover{background:#fff;color:var(--maroon)}
.toggle{display:flex;gap:6px;background:#fff;border:1.5px solid var(--line);padding:6px;border-radius:40px;width:fit-content;margin:0 auto 28px;box-shadow:0 8px 22px rgba(122,0,0,.08)}
.toggle button{border:0;background:transparent;padding:11px 26px;border-radius:30px;font:600 14px Poppins;color:var(--muted);cursor:pointer;transition:.3s}.toggle button.on{background:linear-gradient(135deg,var(--maroon),#b01515);color:#fff;box-shadow:0 8px 18px rgba(122,0,0,.3)}
.box{display:none;animation:fade .4s}.box.on{display:block}
.pform{max-width:960px;margin:0 auto}
.pok{display:none;text-align:center;padding:20px 8px}.pok .tick{width:92px;height:92px;border-radius:50%;background:var(--green);margin:0 auto 16px;display:grid;place-items:center;animation:pop .5s}.pok svg{width:48px;height:48px;stroke:#fff;fill:none;stroke-width:3.5}.pok h3{color:var(--maroon);font-size:28px}.pok p{color:var(--muted);max-width:560px;margin:8px auto}
.sbtn{width:100%;border:0;padding:16px;border-radius:14px;color:#fff;font:700 15.5px Poppins;letter-spacing:.5px;background:linear-gradient(135deg,var(--maroon),#b01515);cursor:pointer;transition:.3s;margin-top:8px}.sbtn:hover{transform:translateY(-3px);box-shadow:0 12px 26px rgba(122,0,0,.3)}
.statusbox{margin-top:22px;padding-top:18px;border-top:1.5px dashed var(--line)}
.statusbox h5{color:var(--maroon);font-size:14px;margin-bottom:6px}.statusbox p{color:var(--muted);font-size:12.5px;line-height:1.5;margin-bottom:10px}
.statusform{display:flex;gap:6px}.statusform input{flex:1;min-width:0;padding:10px 12px;border:1.5px solid var(--line);border-radius:12px;font:500 12.5px Poppins;outline:none}.statusform input:focus{border-color:var(--orange);box-shadow:0 0 0 3px rgba(245,158,44,.18)}
.statusform button{border:0;border-radius:12px;padding:10px 14px;background:var(--maroon);color:#fff;font:700 12.5px Poppins;cursor:pointer}.statusform button:disabled{opacity:.6;cursor:default}
.statusresult{margin-top:12px;font-size:12.5px;line-height:1.55;color:var(--muted)}
.statusresult .card{border:1.5px solid var(--line);border-radius:14px;padding:12px 14px;background:#fff;margin-top:8px}
.statusresult b{color:var(--maroon)}.statusresult .appid{font:700 14px Poppins;color:var(--green-d);word-break:break-all}
.st-pill{display:inline-block;padding:3px 12px;border-radius:30px;font:700 11px Poppins;letter-spacing:.6px;text-transform:uppercase}
.st-pending{background:#fff3dc;color:#8a5b00}.st-approved{background:#e4f7ea;color:#0f7a35}.st-rejected{background:#fdeaea;color:#a00}
.slogan{font-size:clamp(20px,3vw,30px);font-weight:700;line-height:1.5;position:relative;margin:14px 0 8px}.slogan span{display:block;color:var(--orange)}.slogan span:nth-child(2){color:#ffd98a}.slogan span:nth-child(3){color:#fff}
.imp{display:grid;grid-template-columns:repeat(3,1fr);gap:12px}.imp span{background:#fff;border:1.5px solid var(--line);border-radius:14px;padding:12px 14px;font-size:13.5px;font-weight:500;transition:.25s;display:flex;gap:8px;align-items:center}.imp span:hover{border-color:var(--orange);background:#fff3dc;transform:translateY(-3px)}.imp span::before{content:"📊";font-size:16px}
@media(max-width:1000px){.imp{grid-template-columns:repeat(2,1fr)}}@media(max-width:640px){.imp{grid-template-columns:1fr}.toggle{width:100%}.toggle button{flex:1;padding:11px 8px;font-size:13px}.sdet{padding:20px}}

.rrow{position:relative;border:1.5px solid var(--line);border-radius:16px;padding:14px;margin-bottom:12px;background:#fffaf1}.rg{display:grid;grid-template-columns:repeat(3,1fr);gap:10px}.rg input,.rg select{width:100%;padding:11px 12px;border:1.5px solid var(--line);border-radius:12px;font:400 14px Poppins;background:#fff;outline:none}.rg input:focus,.rg select:focus{border-color:var(--orange);box-shadow:0 0 0 4px rgba(245,158,44,.18)}.rm{position:absolute;top:-10px;right:-6px;width:26px;height:26px;border-radius:50%;border:0;background:#d33;color:#fff;cursor:pointer;font-weight:700}.fld .upl{display:block}.hl .btn{padding:11px 18px;font-size:13px}@media(max-width:640px){.rg{grid-template-columns:1fr}}@media print{.bar,.hero,section.s:not(#join),footer{display:none}}
</style>
</head>
<body>
@php
    // Every section below comes from the admin panel (Employer Registration →
    // content). $content is the saved-over-defaults map built by
    // EmployerRegistrationContent, so an unedited page renders the original
    // design word for word.
    $sec = fn (string $key, string $field) => $content[$key][$field] ?? '';
    $items = fn (string $key) => array_values(array_filter(
        $content[$key]['items'] ?? [],
        fn ($i) => trim((string) ($i['title'] ?? '')) !== ''
    ));

    // Card groups keep the design's icons and click actions; only their text
    // is editable, so an admin can rewrite the copy without losing behaviour.
    $engageMeta = [
        ['🏢', 'Register Now', (object) []],
        ['💼', 'Share Job Openings', ['c' => ['Recruitment']]],
        ['🎓', 'Offer Internships', ['c' => ['Internship']]],
        ['🤝', 'Collaborate', ['c' => ['Workshop', 'Expert Session', 'Industry Visit']]],
        ['🏥', 'Register as Healthcare Employer', ['t' => 'Hospital']],
        ['🌐', 'Register as International Employer', ['i' => 1]],
    ];
    $hl = [];
    foreach ($items('engage_cards') as $i => $card) {
        $meta = $engageMeta[$i] ?? ['🏢', 'Register Now', (object) []];
        $hl[] = [$meta[0], $card['title'] ?? '', $card['text'] ?? '', $meta[1], $meta[2]];
    }

    $whoIcons = ['🏥', '🧫', '🦾', '🏢'];
    $who = [];
    foreach ($items('who_cards') as $i => $card) {
        $who[] = [$whoIcons[$i] ?? '🏢', $card['title'] ?? '', $card['text'] ?? ''];
    }

    $skillIcons = ['🔧', '🩺', '🗣️', '💻'];
    $sk = [];
    foreach ($items('skills_cards') as $i => $card) {
        $sk[] = [$skillIcons[$i] ?? '🔧', $card['title'] ?? '', $card['text'] ?? '', []];
    }

    $life = array_map(fn ($s) => [$s['title'] ?? '', $s['text'] ?? ''], $items('lifecycle_steps'));
    $pl = array_map(fn ($s) => [$s['title'] ?? '', $s['text'] ?? ''], $items('outcome_cards'));

    $rsIcons = ['✅', '🔎', '📋', '🛡️', '🔒', '🤝', '⚠️'];
    $rs = [];
    foreach ($items('responsibilities_cards') as $i => $card) {
        $rs[] = [$rsIcons[$i] ?? '✅', $card['title'] ?? '', $card['text'] ?? '', [], '', 0];
    }

    $enIcons = ['🎤', '🏛️', '🧑‍🏫', '💬'];
    $en = [];
    foreach ($items('engagement_cards') as $i => $card) {
        $en[] = [$enIcons[$i] ?? '🎤', $card['title'] ?? '', $card['text'] ?? '', []];
    }

    // Contact tiles are NOT page content: the address, phone, email and
    // website come from Home → Admin Info, the same source the public
    // Contact Us page uses, so the details live in one place only.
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
        $contactCards[] = [
            'icon' => $contactIcons[$i],
            'title' => $contactTitles[$i],
            'text' => $text !== '' ? $text : '—',
            'href' => $href,
        ];
    }

    $slogan = array_values(array_filter(array_map('trim', explode('.', $sec('commitment', 'title')))));

    // "Employer Registration" → the last word takes the design's highlight span.
    $heroTitle = trim($sec('hero', 'title'));
    $heroWords = preg_split('/\s+/', $heroTitle, -1, PREG_SPLIT_NO_EMPTY);
    $heroLast = count($heroWords) ? array_pop($heroWords) : '';
    $heroLead = implode(' ', $heroWords);
@endphp
<div class="bar"><div class="wrap">
  <a href="{{ url('/') }}" style="display:flex;align-items:center;text-decoration:none;min-width:0;"><img src="{{ brand_asset('assets/images/logo-web.png') }}" alt="{{ org_name('Globe Allied Healthcare Skill Council') }}"><x-org-name variant="ondark" /></a>
  <a class="back" href="{{ url('/') }}">&larr; Back to Website</a>
</div></div>

<header class="hero">
  <div class="blob b1"></div><div class="blob b2"></div><div class="ribbon"><i></i><i></i></div>
  <div class="wrap">
    <span class="trophy" aria-hidden="true">🏢</span>
    <span class="tag">{{ $sec('hero', 'subtitle') }}</span>
    <h1>{{ $heroLead }} <span>{{ $heroLast }}</span></h1>
    <p>{{ $sec('hero', 'body') }}</p>
    <div class="acts"><a class="btn p" href="#join">Register as an Employer</a><a class="btn g" href="#life">How It Works</a></div>
    <div class="motto">@foreach($items('hero_tags') as $tag)<span>{{ $tag['title'] }}</span>@endforeach</div>
  </div>
  <svg class="w" viewBox="0 0 1440 70" preserveAspectRatio="none"><path fill="#fffdee" d="M0 70V35C240 0 480 0 720 26s480 36 720 0v44z"/></svg>
</header>

<section class="s" style="padding-top:30px"><div class="wrap">
  <div class="bnote rv" style="text-align:center;margin:0 auto 40px;max-width:860px"><b>Note:</b> Registration and participation are subject to appropriate verification and applicable requirements. Registration does not guarantee recruitment, placement or internship.</div>
  <div class="split">
    <div class="rv"><span class="eyebrow">{{ $sec('overview', 'subtitle') }}</span><h2 class="t">{{ $sec('overview', 'title') }}</h2>
      <p class="lead" style="margin-bottom:14px">{{ $sec('overview', 'body') }}</p>
      <ul class="chips" style="justify-content:flex-start">@foreach($items('overview_chips') as $chip)<li>{{ $chip['title'] }}</li>@endforeach</ul>
      <p class="lead" style="margin-top:12px;font-size:13.5px">Availability of a service or activity depends on the nature of the employer and the specific arrangement.</p></div>
    <div class="card rv"><span class="eyebrow">{{ $sec('purpose', 'subtitle') }}</span><h3>{{ $sec('purpose', 'title') }}</h3>
      <ul class="chk two">@foreach($items('purpose_chips') as $chip)<li>{{ $chip['title'] }}</li>@endforeach</ul></div>
  </div>
</div></section>

<section class="s alt" id="cards"><div class="wrap">
  <div class="center rv"><span class="eyebrow">{{ $sec('engage', 'subtitle') }}</span><h2 class="t">{{ $sec('engage', 'title') }}</h2><p class="lead">{{ $sec('engage', 'body') }}</p></div>
  <div class="grid g3" id="hl" style="margin-top:30px"></div>
</div></section>

<section class="s" id="who"><div class="wrap">
  <div class="center rv"><span class="eyebrow">{{ $sec('who', 'subtitle') }}</span><h2 class="t">{{ $sec('who', 'title') }}</h2><p class="lead">{{ $sec('who', 'body') }}</p></div>
  <div class="tabs" id="wtabs" role="tablist"></div>
  <div class="panel rv" id="wpanes"></div>
</div></section>

<section class="s alt" id="life"><div class="wrap">
  <div class="center rv"><span class="eyebrow">{{ $sec('lifecycle', 'subtitle') }}</span><h2 class="t">{{ $sec('lifecycle', 'title') }}</h2><p class="lead">{{ $sec('lifecycle', 'body') }}</p></div>
  <div class="sp rv" id="sp" role="tablist"></div>
  <div class="sdet rv" aria-live="polite"><div><h3 id="sdt"></h3><p id="sdp"></p></div><button id="splay" type="button">⏸ Pause</button></div>
</div></section>

<section class="s" id="join"><div class="wrap">
  <div class="center rv" style="margin-bottom:26px"><span class="eyebrow">{{ $sec('form', 'subtitle') }}</span><h2 class="t">{{ $sec('form', 'title') }}</h2>
    <p class="lead">{{ $sec('form', 'body') }}</p></div>
  <div class="shell">
    <aside class="side"><h4>Your Progress</h4><div class="pbar"><i id="pb"></i></div><div class="pct" id="pct"></div><ul class="sl" id="sl"></ul>
      <div class="statusbox">
        <h5>Check Application Status</h5>
        <p>Enter the application number you received after submitting to see the current review state.</p>
        <form id="status-form" class="statusform" autocomplete="off">
          <input type="text" id="status-ref" name="reference" placeholder="e.g. GAHSC-EMP-2026-482913" aria-label="Application number" maxlength="40">
          <button type="submit" id="status-btn">Check</button>
        </form>
        <div class="statusresult" id="status-result" aria-live="polite"></div>
      </div>
    </aside>
    <div class="formcard" id="fc">
      <div class="chosen" id="chosen">Interest selected: <b id="chv"></b></div>
      <form id="nf" novalidate></form>
      <div class="bnote" id="sferr" style="display:none;margin-top:14px;color:#a00;border-color:#e3b0b0;background:#fff5f5"></div>
      <div class="ok" id="ok">
        <div class="tick"><svg viewBox="0 0 24 24"><path d="M5 13l4 4L19 7"/></svg></div>
        <h3>Thank You!</h3>
        <p>Your Employer Registration has been submitted successfully.</p>
        <div class="ref">Your Application Number<b id="refno">—</b></div>
        <p style="font-size:13px">Keep this number. Enter it under <b>Your Progress → Check Application Status</b> anytime to see whether the Council has approved or rejected the registration.</p>
        <p>Your information may be reviewed before employer-related activities are facilitated. Registration does not automatically constitute approval, accreditation, certification, endorsement or statutory recognition.</p>
        <button class="btn o" type="button" onclick="window.print()" data-allow-print>Print Acknowledgement</button>
      </div>
    </div>
  </div>
</div></section>

<section class="s alt" id="skills"><div class="wrap">
  <div class="center rv"><span class="eyebrow">{{ $sec('skills', 'subtitle') }}</span><h2 class="t">{{ $sec('skills', 'title') }}</h2><p class="lead">{{ $sec('skills', 'body') }}</p></div>
  <div class="grid g4" id="sk" style="margin-top:28px"></div>
  <div class="center rv" style="margin-top:54px"><span class="eyebrow">{{ $sec('outcomes', 'subtitle') }}</span><h2 class="t">{{ $sec('outcomes', 'title') }}</h2></div>
  <div class="qs rv" id="pl"></div>
  <div class="center rv" style="margin-top:44px"><h3 style="color:var(--maroon);font-size:22px">Internship Opportunities Depend On</h3></div>
  <ul class="chips rv" style="margin-top:16px" data-list="Employer capacity|Available positions|Programme relevance|Candidate eligibility|Supervision|Organisational policies|Timing and availability"></ul>
</div></section>

<section class="s" id="resp"><div class="wrap">
  <div class="center rv"><span class="eyebrow">{{ $sec('responsibilities', 'subtitle') }}</span><h2 class="t">{{ $sec('responsibilities', 'title') }}</h2></div>
  <div class="grid g3" id="rs" style="margin-top:28px"></div>
</div></section>

<section class="s alt" id="eng"><div class="wrap">
  <div class="center rv"><span class="eyebrow">{{ $sec('engagement', 'subtitle') }}</span><h2 class="t">{{ $sec('engagement', 'title') }}</h2><p class="lead">{{ $sec('engagement', 'body') }}</p></div>
  <div class="grid g4" id="en" style="margin-top:28px"></div>
  <div class="bnote rv" style="text-align:center;margin-top:24px">Formal collaborations may be established through appropriate agreements where required.</div>
</div></section>

<section class="s"><div class="wrap">
  <div class="cta rv"><span class="eyebrow" style="position:relative">{{ $sec('commitment', 'subtitle') }}</span>
    <div class="slogan">@foreach($slogan as $line)<span>{{ $line }}.</span>@endforeach</div>
    <p>{{ $sec('commitment', 'body') }}</p>
    <div class="formula" style="position:relative"><span style="background:transparent;color:#fff;border-color:rgba(255,255,255,.4)">Employers</span><i>↔</i><span style="background:transparent;color:#fff;border-color:rgba(255,255,255,.4)">Institute</span><i>↔</i><span style="background:transparent;color:#fff;border-color:rgba(255,255,255,.4)">Students</span><i>↔</i><span style="background:transparent;color:#fff;border-color:rgba(255,255,255,.4)">Professionals</span><i>↔</i><span style="background:transparent;color:#fff;border-color:rgba(255,255,255,.4)">Industry</span><i>↔</i><span style="background:transparent;color:#fff;border-color:rgba(255,255,255,.4)">Career Opportunities</span></div>
    <div class="acts"><a class="btn p" href="#join">REGISTER AS AN EMPLOYER</a><a class="btn g" href="#contact">CONTACT US</a></div></div>
  <div class="notice rv" style="margin-top:34px"><h3>⚠ {{ $sec('disclaimer', 'title') }}</h3>
    <p>{{ $sec('disclaimer', 'body') }}</p></div>
</div></section>

{{-- The Contact Us block is deliberately not editable page content: its
     address, phone, email and website come from Home → Admin Info. --}}
<section class="s alt" id="contact"><div class="wrap">
  <div class="center rv"><span class="eyebrow">Contact Us</span><h2 class="t">{{ org_name('Globe Allied Healthcare Skill Council') }} ({{ org_short('GAHSC') }})</h2><p class="lead">For Employer Registration, Recruitment, Internship Opportunities, Industry Collaboration, Career Events, Skill Development or Professional Networking, contact the Council.</p></div>
  <div class="grid g4 ct" style="margin-top:24px">
    @foreach($contactCards as $card)
    <div class="card rv"><div class="ic">{{ $card['icon'] }}</div><h3>{{ $card['title'] }}</h3><p>@if($card['href'])<a href="{{ $card['href'] }}">{{ $card['text'] }}</a>@else{{ $card['text'] }}@endif</p></div>
    @endforeach
  </div>
</div></section>
<footer><div style="margin-bottom:6px;display:flex;justify-content:center;"><x-org-name variant="inline" /></div>&copy; 2017-{{ date('Y') }} {{ org_name('Globe Allied Healthcare Skill Council') }}. All rights reserved.</footer>
<script>
const $=(s,r=document)=>r.querySelector(s),$$=(s,r=document)=>[...r.querySelectorAll(s)],L=s=>s.split("|");
const ENDPOINT="{{ route('save-employer-registration') }}",CSRF="{{ csrf_token() }}";
const YN=L("Yes|No"),DOC=".pdf,.jpg,.jpeg,.png,.doc,.docx";
/* Section data comes from the admin panel (Employer Registration → content),
   rendered server-side above. Icons and click actions stay in the design. */
const HL=@json($hl),STATUS_ENDPOINT="{{ route('employer-registration-status') }}";
const WHO=@json($who);
const LIFE=@json($life),SK=@json($sk),PL=@json($pl);
/* [icon,title,intro,items,note,isX] */
const RS=@json($rs),EN=@json($en);
/* static render */
$$("[data-list]").forEach(u=>u.innerHTML=L(u.dataset.list).map(x=>`<li>${x}</li>`).join(""));
const ul=(a,x)=>`<ul class="chk ${x?"x":""}">${(Array.isArray(a)?a:[]).map(i=>`<li>${i}</li>`).join("")}</ul>`;
/* Card copy is a single editable paragraph now, so render it as a <p>. */
const cp=(c)=>c[2]?`<p style="margin-bottom:8px">${c[2]}</p>`:"";
$("#hl").innerHTML=HL.map((c,i)=>`<div class="card hl bar4 rv"><span class="e">${c[0]}</span><h3>${c[1]}</h3><p>${c[2]}</p><button type="button" class="btn m" data-h="${i}">${c[3]}</button></div>`).join("");
$("#wtabs").innerHTML=WHO.map((c,i)=>`<button type="button" class="tab${i?"":" on"}" data-i="${i}" role="tab">${c[0]} ${c[1]}</button>`).join("");
$("#wpanes").innerHTML=WHO.map((c,i)=>`<div class="pane${i?"":" on"}"><h3 style="color:var(--maroon);margin-bottom:6px">${c[1]}</h3><p class="lead" style="margin-bottom:12px">${c[2]}</p></div>`).join("");
$("#wtabs").onclick=e=>{const t=e.target.closest(".tab");if(!t)return;const i=+t.dataset.i;$$("#wtabs .tab").forEach((x,k)=>x.classList.toggle("on",k==i));$$("#wpanes .pane").forEach((x,k)=>x.classList.toggle("on",k==i))};
$("#sk").innerHTML=SK.map(c=>`<div class="card rv"><div class="ico">${c[0]}</div><h3>${c[1]}</h3><p>${c[2]}</p></div>`).join("");
$("#pl").innerHTML=PL.map(p=>`<div class="qi"><b>${p[0]}</b>${p[1]}</div>`).join("");
$("#rs").innerHTML=RS.map(c=>`<div class="card rv"><div class="ico">${c[0]}</div><h3>${c[1]}</h3>${cp(c)}</div>`).join("");
$("#en").innerHTML=EN.map(c=>`<div class="card rv"><div class="ico">${c[0]}</div><h3>${c[1]}</h3>${cp(c)}</div>`).join("");
/* lifecycle stepper (tap + autoplay) */
$("#sp").innerHTML=LIFE.map((s,i)=>`<button type="button" class="sn" data-i="${i}" role="tab"><b>${i+1}</b>${s[0]}<i></i></button>`).join("");
let li=0,lt,playing=true;
function life(i){li=i;$$("#sp .sn").forEach((b,k)=>{b.classList.toggle("on",k==i);b.classList.toggle("done",k<i);b.classList.remove("play");if(k==i&&playing){void b.offsetWidth;b.classList.add("play")}});$("#sdt").textContent=LIFE[i][0].toUpperCase();$("#sdp").textContent=LIFE[i][1]}
function tick(){clearInterval(lt);if(playing)lt=setInterval(()=>life((li+1)%LIFE.length),4000)}
$("#sp").onclick=e=>{const b=e.target.closest(".sn");if(!b)return;life(+b.dataset.i);tick()};
$("#splay").onclick=()=>{playing=!playing;$("#splay").textContent=playing?"⏸ Pause":"▶ Play";life(li);tick()};
life(0);tick();
/* ===== form config: {k,l,t,r,w,o,h,s(cond "key=Value"),acc,rep,note} ===== */
const ORG=L("Hospital|Nursing Home|Clinic / Healthcare Centre|Healthcare Service Provider|Pathology Laboratory|Diagnostic / Imaging Centre|Physiotherapy / Rehabilitation Centre|Allied Healthcare Facility|Wellness & Support Organisation|Company|Educational Institution|Training Organisation|Healthcare Technology Organisation|Professional Service Organisation|Skill-Development Organisation|Other");
const ST=[
{n:"Organisation",h:"Tell us about your organisation.",f:[{sec:"Organisation Details"},
{k:"org_name",l:"Organisation Name",t:"text",r:1,w:1},{k:"org_type",l:"Organisation Type",t:"select",r:1,o:ORG},{k:"sector",l:"Industry / Sector",t:"text",r:1},
{k:"intl",l:"Is this an international employer?",t:"radio",w:1,o:YN},
{note:"International recruitment may involve qualification recognition, professional registration, licensing, language proficiency, visa, work permits, immigration and country-specific regulations. Registration does not guarantee international employment or immigration approval.",s:"intl=Yes"},
{sec:"Registered / Business Address"},
{k:"address",l:"Address",t:"area",r:1,w:1},{k:"city",l:"City",t:"text",r:1},{k:"state",l:"State",t:"text",r:1},{k:"country",l:"Country",t:"text",r:1},{k:"pin",l:"PIN / ZIP Code",t:"text"},
{k:"website",l:"Website",t:"url",w:1},
{k:"org_doc",l:"Organisation Proof (optional)",h:"Registration certificate / business proof. PDF or image, max 5 MB.",t:"file",acc:DOC,w:1}]},
{n:"Authorised Contact",h:"Who should {{ org_short('GAHSC') }} contact?",f:[
{k:"contact_name",l:"Contact Person's Name",t:"text",r:1}, {k:"designation",l:"Designation",t:"text",r:1},
{k:"email",l:"Official Email",h:"Use an organisation email address.",t:"email",r:1},{k:"phone",l:"Contact Number",t:"tel",r:1},
{k:"alt_phone",l:"Alternate Number",t:"tel"},{k:"alt_email",l:"Alternate Email",t:"email"}]},
{n:"Collaboration",h:"What would you like to do with {{ org_short('GAHSC') }}?",f:[
{k:"collab",l:"Areas of Collaboration",h:"Select all that apply.",t:"check",r:1,w:1,o:L("Recruitment|Internship|Industry Visit|Expert Session|Workshop|Career Programme|Skill Development|Other Collaboration")},
{k:"collab_other",l:"Other Collaboration — details",t:"text",w:1,s:"collab=Other Collaboration"},
{sec:"Job Requirements"},
{rep:"jobs",l:"Job Openings",h:"Add at least one role. You can add more.",r:1,s:"collab=Recruitment"},
{k:"job_note",l:"Additional Recruitment Information",h:"Responsibilities, working conditions, salary/benefits where disclosed, application process, closing date.",t:"area",w:1,s:"collab=Recruitment"},
{sec:"Internship Information"},
{k:"int_area",l:"Internship Area",t:"text",r:1,s:"collab=Internship"},{k:"int_dur",l:"Duration",t:"text",r:1,s:"collab=Internship"},
{k:"int_elig",l:"Eligibility",t:"text",s:"collab=Internship"},{k:"int_num",l:"Number of Interns",t:"number",s:"collab=Internship"},
{k:"int_loc",l:"Location",t:"text",s:"collab=Internship"},{k:"int_sup",l:"Supervision Arrangements",t:"text",s:"collab=Internship"},
{sec:"Skills & Remarks"},
{k:"skills_req",l:"Skills Expected from Candidates",h:"Technical, practical, professional and digital skills.",t:"area",w:1},
{k:"remarks",l:"Job / Internship Requirements — Remarks",t:"area",w:1}]},
{n:"Declaration",h:"Review and declare.",f:[{rev:1},
{k:"dc1",t:"consent",r:1,w:1,l:"I confirm that the organisational information provided is accurate and up to date."},
{k:"dc2",t:"consent",r:1,w:1,l:"I authorise {{ org_short('GAHSC') }} to review and, where appropriate, verify the information submitted before facilitating employer-related activities."},
{k:"dc3",t:"consent",r:1,w:1,l:"I confirm that opportunities shared will be genuine, will follow applicable employment laws, and that no inappropriate payment will be demanded from candidates."},
{k:"dc4",t:"consent",r:1,w:1,l:"I will use candidate information only for authorised recruitment or internship purposes and protect it in line with applicable data-protection requirements."},
{k:"dc5",t:"consent",r:1,w:1,l:"I understand that registration does not constitute approval, accreditation, endorsement or statutory recognition, and does not guarantee recruitment, placement, internship or employment."}]}];
const LBL={jobs:"Job Openings"};ST.forEach(s=>s.f.forEach(f=>f.k&&(LBL[f.k]=f.l)));
/* repeater (job openings) */
const ROW=[["job_title","Job title *","text"],["job_qual","Required qualification","text"],["job_skills","Required skills","text"],["job_exp","Experience","text"],["job_vac","No. of vacancies","number"],["job_loc","Job location","text"]];
function rowHtml(n){return`<div class="rrow">${n?'<button type="button" class="rm" aria-label="Remove role">✕</button>':""}<div class="rg">${ROW.map(r=>`<input type="${r[2]}" name="${r[0]}" placeholder="${r[1]}" aria-label="${r[1]}"${r[2]=="number"?' min="1"':""}>`).join("")}<select name="job_type" aria-label="Employment type"><option value="">Employment type</option><option>Full-time</option><option>Part-time</option><option>Contract</option><option>Internship</option></select></div></div>`}
function repHtml(f){return`<div class="fld full cond" data-k="${f.rep}" data-t="rep" data-r="${f.r?1:0}" data-s="${f.s}"><div class="lb">${f.l}${f.r?' <span class="rq">*</span>':""}<span class="hint">${f.h}</span></div><div class="reps">${rowHtml(0)}</div><button type="button" class="btn o" id="addrow" style="padding:9px 18px;font-size:13px">+ Add another role</button><div class="em">Job title is required</div></div>`}
/* field renderer */
function field(f){if(f.rep)return repHtml(f);if(f.note)return`<div class="full cond" data-s="${f.s}"><div class="bnote" style="margin:0 0 14px">${f.note}</div></div>`;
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
const cond=()=>$$("[data-s]").forEach(e=>{const[k,v]=e.dataset.s.split("=");e.classList.toggle("show",$$(`[name=${k}]:checked`).some(c=>c.value==v))});
/* validation */
const VAL={email:v=>/^[^@\s]+@[^@\s]+\.[^@\s]+$/.test(v)||"Enter a valid email address",tel:v=>/^[+\d][\d\s()-]{7,16}$/.test(v)||"Enter a valid phone number",url:v=>/^https?:\/\/.+\..+/.test(v)||"Enter a full URL starting with http(s)://",year:v=>(+v>=1950&&+v<=new Date().getFullYear())||"Enter a valid year"};
function chk(e){
 if(e.dataset.s&&!e.classList.contains("show"))return true;
 const t=e.dataset.t,req=e.dataset.r=="1",em=$(".em",e);let ok=true,msg="This field is required";
 if(t=="radio"||t=="check")ok=!req||!!$("input:checked",e);
 else if(t=="consent")ok=!req||$("input",e).checked;
 else if(t=="file"){const fs=[...($("input",e).files||[])];ok=!req||fs.length>0;if(fs.some(f=>f.size>5*1048576)){ok=false;msg="Each file must be 5 MB or smaller"}}
 else if(t=="rep"){ok=!req||$$("input[name=job_title]",e).some(i=>i.value.trim()!=="");if(!ok)msg="Add a job title for at least one role"}
 else{const v=$("input,select,textarea",e).value.trim();if(!v)ok=!req;else if(VAL[t]){const r=VAL[t](v);if(r!==true){ok=false;msg=r}}}
 e.classList.toggle("err",!ok);em.textContent=msg;return ok}
const vstep=i=>{let ok=true,first;$$(".fld",$$(".step")[i]).forEach(e=>{if(!chk(e)){ok=false;first=first||e}});first&&first.scrollIntoView({behavior:"smooth",block:"center"});return ok};
/* navigation */
let cur=0;const done=new Set();
function go(i,scroll=1){cur=Math.max(0,Math.min(ST.length-1,i));
 $$(".step").forEach((s,k)=>s.classList.toggle("on",k==cur));
 $$("#sl li").forEach((li,k)=>{li.classList.toggle("on",k==cur);li.classList.toggle("done",done.has(k)&&k!=cur)});
 const p=Math.round(done.size/ST.length*100);$("#pb").style.width=p+"%";$("#pct").textContent=`Step ${cur+1} of ${ST.length} · ${p}% complete`;
 $("#bk").style.visibility=cur?"visible":"hidden";$("#nx").textContent=cur==ST.length-1?"SUBMIT EMPLOYER REGISTRATION":"Next →";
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
/* ===== data, review, draft ===== */
function data(full){const d={};$$("#nf input,#nf select,#nf textarea").forEach(i=>{if(i.type=="file"||i.name.startsWith("dc")||i.name.startsWith("job_")&&i.name!="job_note"||i.closest(".cond:not(.show)"))return;
 if(i.type=="radio"||i.type=="checkbox"){if(i.checked)d[i.name]=d[i.name]?d[i.name]+", "+i.value:i.value}else if(i.value.trim())d[i.name]=i.value.trim()});
 if(full&&$(".reps").closest(".cond.show")){const r=$$(".rrow").map(w=>$$("input,select",w).map(x=>x.value.trim()).filter(Boolean).join(", ")).filter(Boolean);if(r.length)d.jobs=r.map((x,i)=>`${i+1}) ${x}`).join(" | ")}
 return d}
const esc=s=>String(s).replace(/[&<>]/g,c=>({"&":"&amp;","<":"&lt;",">":"&gt;"}[c]));
const row=(k,v)=>`<div style="display:flex;gap:10px;padding:4px 0;border-bottom:1px dashed var(--line);flex-wrap:wrap"><b style="min-width:170px;color:var(--maroon)">${k}</b><span style="word-break:break-word">${esc(v)}</span></div>`;
function review(){const d=data(1),loc=[d.city,d.state,d.country].filter(Boolean).join(", "),
 pv=[["Organisation Name",d.org_name],["Industry",d.sector],["Location",loc],["Website",d.website],["Contact Person",[d.contact_name,d.designation].filter(Boolean).join(", ")],["Opportunities / Areas of Engagement",d.collab]].filter(x=>x[1]);
 $("#rev").innerHTML=`<div style="background:#fff;border:2px solid var(--green);border-radius:14px;padding:12px 16px;margin-bottom:12px"><b style="color:var(--green-d)">Employer Profile Preview</b><br><small style="color:var(--muted)">Subject to review and consent. Displayed information should be current and verified.</small>${pv.map(x=>row(x[0],x[1])).join("")}</div>
 <b style="color:var(--maroon)">All details you entered</b><div style="max-height:220px;overflow:auto;margin-top:6px">${Object.entries(d).map(([k,v])=>row(LBL[k]||k,v)).join("")}</div>`}
const KEY="gahsc_employer_draft";let tm;const sched=()=>{clearTimeout(tm);tm=setTimeout(()=>{try{localStorage.setItem(KEY,JSON.stringify(data(0)))}catch(e){}},500)};
(function(){try{const d=JSON.parse(localStorage.getItem(KEY)||"null");if(!d)return;Object.entries(d).forEach(([k,v])=>$$(`[name=${k}]`).forEach(e=>{if(e.type=="radio")e.checked=e.value==v;else if(e.type=="checkbox")e.checked=v.split(", ").includes(e.value);else e.value=v}))}catch(e){}})();
/* job rows add/remove */
$("#addrow").onclick=()=>{$(".reps").insertAdjacentHTML("beforeend",rowHtml(1));$(".reps .rrow:last-child input").focus()};
NF.addEventListener("click",e=>{const b=e.target.closest(".rm");if(b)b.closest(".rrow").remove()});
/* highlight cards → preselect */
$("#hl").onclick=e=>{const b=e.target.closest("[data-h]");if(!b)return;const c=HL[+b.dataset.h],o=c[4];
 (o.c||[]).forEach(v=>$$("[name=collab]").forEach(x=>{if(x.value==v)x.checked=true}));
 if(o.t)$("[name=org_type]").value=o.t;
 if(o.i)$$("[name=intl]").forEach(x=>x.checked=x.value=="Yes");
 $("#chv").textContent=c[1];$("#chosen").classList.add("show");cond();sched();go(0,0);$("#join").scrollIntoView({behavior:"smooth"})};
/* submit */
const errBox=(msg)=>{const e=$("#sferr");e.innerHTML=msg;e.style.display=msg?"block":"none"};
function empPayload(){
 const fd=new FormData(NF);
 // Repeated Group B names must be sent as collab[] for Laravel to keep them all.
 fd.delete("collab");$$("[name=collab]:checked").forEach(c=>fd.append("collab[]",c.value));
 // Job openings are a repeater, so send one JSON array the server can store.
 const rows=$$(".rrow").map(w=>{const o={};$$("input,select",w).forEach(x=>o[x.name]=x.value.trim());return o}).filter(o=>o.job_title);
 fd.set("jobs",JSON.stringify(rows));
 return fd}
async function submit(){const b=$("#nx");b.disabled=true;b.textContent="Submitting…";errBox("");
 try{
  const r=await fetch(ENDPOINT,{method:"POST",headers:{"X-CSRF-TOKEN":CSRF,"Accept":"application/json"},body:empPayload()});
  const res=await r.json().catch(()=>({}));
  if(!r.ok){
   const errs=res.errors?Object.values(res.errors).flat():[];
   throw new Error(errs.length?errs.join(" "):(res.message||"Submission failed. Please check your details and try again."))
  }
  try{localStorage.removeItem(KEY)}catch(e){}
  $("#refno").textContent=res.reference||"—";NF.style.display="none";$("#chosen").classList.remove("show");$("#ok").style.display="block";$("#pb").style.width="100%";$("#pct").textContent="Submitted ✓";$("#fc").scrollIntoView({behavior:"smooth"})}
 catch(e){errBox("<b>Submission failed.</b> "+esc(e.message||"Please check your connection and try again."));b.disabled=false;b.textContent="SUBMIT EMPLOYER REGISTRATION";$("#sferr").scrollIntoView({behavior:"smooth",block:"center"})}}
/* ===== status check (Your Progress) ===== */
const SF=$("#status-form"),SR=$("#status-result");
const STATUS_LABEL={pending:"Pending",approved:"Approved",rejected:"Rejected"};
SF.onsubmit=async e=>{
 e.preventDefault();
 const ref=($("#status-ref").value||"").trim();
 if(!ref){SR.innerHTML="<div class=\"card\">Please enter your application number.</div>";return}
 const btn=$("#status-btn");btn.disabled=true;btn.textContent="Checking…";SR.innerHTML="<div class=\"card\">Checking your application…</div>";
 try{
  const r=await fetch(STATUS_ENDPOINT+"?reference="+encodeURIComponent(ref),{headers:{"Accept":"application/json"}});
  const res=await r.json().catch(()=>({}));
  if(!r.ok){SR.innerHTML=`<div class="card">${esc(res.message||"No application found for this number.")}</div>`;return}
  const d=res.data||{},k=d.status||"pending";
  SR.innerHTML=`<div class="card">
   <div><span class="st-pill st-${esc(k)}">${esc(d.status_label||STATUS_LABEL[k]||k)}</span></div>
   <div style="margin-top:8px"><b>${esc(d.organisation||"")}</b><br>Application No: ${esc(d.reference||ref)}</div>
   <div style="margin-top:6px">Submitted: ${esc(d.submitted_at||"—")}</div>
   ${d.employer_id?`<div style="margin-top:6px">Employer ID No: <span class="appid">${esc(d.employer_id)}</span></div>`:""}
   ${d.decided_at?`<div style="margin-top:6px">Reviewed: ${esc(d.decided_at)}</div>`:""}
   ${d.review_note?`<div style="margin-top:6px">Remark: ${esc(d.review_note)}</div>`:""}
   ${k==="pending"?`<div style="margin-top:8px">Your registration is awaiting review. This page shows the decision as soon as the Council records it.</div>`:""}
  </div>`;
 }catch(err){SR.innerHTML="<div class=\"card\">Could not check the status right now. Please try again.</div>"}
 finally{btn.disabled=false;btn.textContent="Check"}
};

/* scroll reveal */
const io="IntersectionObserver"in window?new IntersectionObserver(es=>es.forEach(x=>{if(x.isIntersecting){x.target.classList.add("in");io.unobserve(x.target)}}),{threshold:.1}):null;
$$(".rv").forEach(e=>io?io.observe(e):e.classList.add("in"));
cond();go(0,0);
</script>
<x-whatsapp-button />
</body>
</html>
