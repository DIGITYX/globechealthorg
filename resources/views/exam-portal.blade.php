<x-DefaultLayout subheading="Online Examination Form">
    @section('extracss')
    <style>
        /* Exam portal — the supplied design. Only the class names Bootstrap
           also owns (.card, .btn, .nav, .tab) and the body-level rules are
           scoped to .exp so the project header/footer keep their styling. */
        .exp{--maroon:#7a0000;--maroon-d:#4d0000;--green:#4cb54c;--green-d:#2f7d32;--orange:#f59e2c;--gold:#d9a441;--cream:#fffdee;--ink:#2a1d1d;--muted:#6f5f5f;--line:#f0e3cf;--r:22px;--shadow:0 16px 44px rgba(122,0,0,.12);font-family:'Poppins',system-ui,sans-serif;background:var(--cream);color:var(--ink);line-height:1.65;overflow-x:hidden;padding-top:150px}
        .exp *{box-sizing:border-box;margin:0;padding:0}
        .exp ul{list-style:none}
        .exp a{color:inherit;text-decoration:none}
        .exp button{font-family:inherit}
        .exp :focus-visible{outline:3px solid var(--orange);outline-offset:2px}
        .exp .wrap{width:min(1180px,92%);margin:auto}
        .exp section.s{padding:56px 0}.exp .alt{background:linear-gradient(180deg,#fff8e8,var(--cream))}
        .exp .eyebrow{display:inline-block;font-size:12.5px;font-weight:700;letter-spacing:2px;text-transform:uppercase;color:var(--orange);margin-bottom:6px}
        .exp h2.t{font-size:clamp(25px,3.4vw,36px);color:var(--maroon);line-height:1.2;margin-bottom:10px}
        .exp .lead{color:var(--muted);max-width:780px}.exp .center{text-align:center}.exp .center .lead{margin:auto}
        .exp .btn{display:inline-flex;align-items:center;justify-content:center;gap:8px;padding:14px 28px;border-radius:30px;font:600 14.5px Poppins;border:2px solid transparent;cursor:pointer;transition:.3s;line-height:1.2;text-decoration:none}
        .exp .btn.p{background:var(--orange);color:var(--maroon-d)}.exp .btn.p:hover{background:#fff;transform:translateY(-3px);box-shadow:0 12px 26px rgba(0,0,0,.25)}
        .exp .btn.g{color:#fff;border-color:rgba(255,255,255,.5)}.exp .btn.g:hover{background:#fff;color:var(--maroon)}
        .exp .btn.m{background:linear-gradient(135deg,var(--maroon),#b01515);color:#fff}.exp .btn.m:hover{transform:translateY(-3px);box-shadow:0 12px 26px rgba(122,0,0,.3)}
        .exp .btn.o{background:#fff;border-color:var(--maroon);color:var(--maroon)}.exp .btn.o:hover{background:var(--maroon);color:#fff}
        .exp .hero{position:relative;background:linear-gradient(135deg,var(--maroon),var(--maroon-d));color:#fff;padding:110px 0 120px;text-align:center;overflow:hidden}
        .exp .blob{position:absolute;border-radius:50%;filter:blur(60px);opacity:.5;animation:exfloat 12s ease-in-out infinite}
        .exp .b1{width:340px;height:340px;background:var(--orange);left:-90px;top:-60px}.exp .b2{width:300px;height:300px;background:var(--green);right:-60px;bottom:-60px;animation-delay:-5s}
        @keyframes exfloat{50%{transform:translate(30px,40px) scale(1.12)}}
        .exp .ribbon{position:absolute;top:0;right:8%;width:120px;height:90px;transform:skewX(-14deg);display:flex;gap:10px;border-radius:0 0 8px 8px;overflow:hidden}
        .exp .ribbon i{flex:1;background:var(--orange)}.exp .ribbon i+i{background:var(--green)}
        .exp .trophy{font-size:50px;display:block;margin-bottom:6px;animation:exbob 3s ease-in-out infinite;position:relative;filter:drop-shadow(0 8px 14px rgba(0,0,0,.35))}
        @keyframes exbob{50%{transform:translateY(-8px) rotate(-4deg)}}
        .exp .tag{display:inline-block;padding:6px 18px;border-radius:30px;background:rgba(255,255,255,.14);border:1px solid rgba(255,255,255,.3);font-size:13px;letter-spacing:2px;text-transform:uppercase;position:relative}
        .exp .hero h1{font-size:clamp(34px,6vw,62px);font-weight:800;line-height:1.1;margin:16px 0 12px;position:relative}
        .exp .hero h1 span{background:linear-gradient(90deg,var(--orange),#ffd98a);-webkit-background-clip:text;background-clip:text;color:transparent}
        .exp .hero p{max-width:740px;margin:0 auto 26px;color:#f3dede;position:relative}
        .exp .hero .acts{display:flex;gap:12px;justify-content:center;flex-wrap:wrap;position:relative}
        .exp .hero .motto{display:flex;gap:10px;justify-content:center;flex-wrap:wrap;margin-top:28px;position:relative}
        .exp .hero .motto span{padding:6px 20px;border-radius:30px;background:rgba(255,255,255,.12);border:1px solid rgba(255,255,255,.28);font-size:13.5px;font-weight:600;animation:exglow 6s infinite}
        .exp .hero .motto span:nth-child(2){animation-delay:1.5s}.exp .hero .motto span:nth-child(3){animation-delay:3s}
        @keyframes exglow{50%{background:rgba(245,158,44,.35)}}
        .exp .hero svg.w{position:absolute;bottom:-1px;left:0;width:100%;height:70px}
        .exp .grid{display:grid;gap:20px}.exp .g2{grid-template-columns:repeat(2,1fr)}.exp .g3{grid-template-columns:repeat(3,1fr)}.exp .g4{grid-template-columns:repeat(4,1fr)}.exp .g5{grid-template-columns:repeat(5,1fr)}
        .exp .card{display:block;background:#fff;border-radius:var(--r);padding:26px;box-shadow:0 8px 26px rgba(122,0,0,.08);transition:.3s;position:relative;overflow:hidden;border:0}
        .exp .card:hover{transform:translateY(-6px);box-shadow:var(--shadow)}
        .exp .card h3{color:var(--maroon);font-size:18px;line-height:1.3;margin-bottom:6px}.exp .card p{color:var(--muted);font-size:14px}
        .exp .bar4{border-top:5px solid var(--orange)}.exp .bar4:nth-child(3n+2){border-color:var(--green)}.exp .bar4:nth-child(3n){border-color:var(--maroon)}
        .exp .ico{width:54px;height:54px;border-radius:16px;display:grid;place-items:center;font-size:26px;background:linear-gradient(135deg,#fff3dc,#ffe1ad);margin-bottom:14px;transition:.4s}
        .exp .card:hover .ico{transform:rotate(-8deg) scale(1.1);background:linear-gradient(135deg,var(--orange),#ffbf5e)}
        .exp .chk li{position:relative;padding:6px 0 6px 28px;font-size:14px;border-bottom:1px dashed var(--line)}.exp .chk li:last-child{border:0}
        .exp .chk.two{columns:2;column-gap:34px}.exp .chk.two li{break-inside:avoid}
        .exp .chips{display:flex;flex-wrap:wrap;gap:10px;justify-content:center}.exp .chips li{background:#fff;border:1.5px solid var(--line);padding:8px 18px;border-radius:30px;font-size:13.5px;font-weight:500;transition:.25s}.exp .chips li:hover{border-color:var(--orange);background:#fff3dc;transform:translateY(-3px)}
        .exp .bnote{margin-top:12px;font-size:13px;color:var(--muted);background:#fff8ec;border-left:4px solid var(--orange);padding:9px 14px;border-radius:8px}
        .exp .split{display:grid;grid-template-columns:1fr 1fr;gap:34px;align-items:start}.exp .split>*{min-width:0}
        .exp .area{padding:20px}.exp .area h3{font-size:16px}.exp .area p{font-size:13.2px}
        .exp .qs{display:grid;grid-template-columns:repeat(5,1fr);gap:16px;counter-reset:q;margin-top:34px}
        .exp .qi{background:#fff;border-radius:18px;padding:40px 16px 18px;text-align:center;box-shadow:0 8px 22px rgba(122,0,0,.08);position:relative;transition:.3s;font-size:13.5px;margin-top:14px}.exp .qi:hover{transform:translateY(-6px)}
        .exp .qi::before{counter-increment:q;content:counter(q);position:absolute;top:-16px;left:50%;transform:translateX(-50%);width:40px;height:40px;border-radius:50%;background:linear-gradient(135deg,var(--maroon),#b01515);color:#fff;display:grid;place-items:center;font-weight:800;border:4px solid var(--cream)}
        .exp .qi b{display:block;color:var(--maroon);font-size:15px}
        .exp .shell{display:grid;grid-template-columns:270px 1fr;gap:28px;align-items:start}
        .exp .side{position:sticky;top:18px;background:#fff;border-radius:var(--r);padding:22px 18px;box-shadow:var(--shadow)}
        .exp .side h4{color:var(--maroon);font-size:15px;margin-bottom:12px}
        .exp .pbar{height:8px;background:var(--line);border-radius:8px;overflow:hidden;margin-bottom:6px}.exp .pbar i{display:block;height:100%;width:0;background:linear-gradient(90deg,var(--orange),var(--green));transition:.4s}
        .exp .pct{font-size:12px;color:var(--muted);margin-bottom:14px}
        .exp .sl li{display:flex;gap:10px;align-items:center;padding:7px 8px;border-radius:12px;font-size:13px;color:var(--muted);transition:.25s}
        .exp .sl li b{flex:none;width:24px;height:24px;border-radius:50%;display:grid;place-items:center;background:var(--line);font-size:11.5px;color:var(--maroon)}
        .exp .sl li.on{background:#fff3dc;color:var(--maroon);font-weight:600}.exp .sl li.on b{background:var(--maroon);color:#fff}
        .exp .sl li.done b{background:var(--green);color:#fff}.exp .sl li.done{color:var(--ink);cursor:pointer}.exp .sl li.skip{display:none}
        .exp .formcard{background:#fff;border-radius:28px;box-shadow:var(--shadow);padding:38px;position:relative;overflow:hidden}
        .exp .formcard::before{content:"";position:absolute;top:0;left:0;right:0;height:6px;background:linear-gradient(90deg,var(--maroon),var(--orange),var(--green))}
        .exp .chosen{display:none;margin-bottom:18px;background:#fff8ec;border:2px solid var(--orange);border-radius:14px;padding:10px 16px;font-size:13.5px}.exp .chosen.show{display:block}.exp .chosen b{color:var(--maroon)}
        .exp .step{display:none;animation:exfade .4s}.exp .step.on{display:block}@keyframes exfade{from{opacity:0;transform:translateX(18px)}}
        .exp .step h3{color:var(--maroon);font-size:23px}.exp .step .sub{color:var(--muted);font-size:14px;margin:2px 0 22px}
        .exp .fgrid{display:grid;grid-template-columns:repeat(2,1fr);gap:4px 18px}.exp .full{grid-column:1/-1}
        .exp .sec{grid-column:1/-1;margin:8px 0 12px;padding:8px 14px;background:linear-gradient(90deg,#fff3dc,transparent);border-left:4px solid var(--orange);border-radius:6px;font-weight:700;color:var(--maroon);font-size:14px}
        .exp .fld{margin-bottom:16px;min-width:0}
        .exp .fld>label.lb,.exp .fld>.lb{display:block;font-size:13.5px;font-weight:600;margin-bottom:6px}.exp .fld .rq{color:#d33}.exp .fld .hint{font-weight:400;color:var(--muted);font-size:12px;display:block}
        .exp .fld input[type=text],.exp .fld input[type=email],.exp .fld input[type=tel],.exp .fld input[type=date],.exp .fld input[type=url],.exp .fld input[type=number],.exp .fld select,.exp .fld textarea{width:100%;padding:12px 14px;border:1.5px solid var(--line);border-radius:12px;font:400 14.5px Poppins;background:#fffdf8;outline:none;color:var(--ink);transition:.25s}
        .exp .fld textarea{min-height:104px;resize:vertical}
        .exp .fld input:focus,.exp .fld select:focus,.exp .fld textarea:focus{border-color:var(--orange);box-shadow:0 0 0 4px rgba(245,158,44,.18);background:#fff}
        .exp .opts{display:flex;flex-wrap:wrap;gap:8px}.exp .opt{position:relative}.exp .opt input{position:absolute;opacity:0;inset:0;width:100%;height:100%;cursor:pointer}
        .exp .opt span{display:block;padding:8px 16px;border:1.5px solid var(--line);border-radius:30px;font-size:13.5px;background:#fffdf8;transition:.2s;color:var(--muted)}
        .exp .opt:hover span{border-color:var(--orange)}.exp .opt input:checked+span{background:var(--maroon);border-color:var(--maroon);color:#fff;transform:scale(1.03)}
        .exp .opt input:focus-visible+span{box-shadow:0 0 0 3px rgba(245,158,44,.4)}
        .exp .upl{border:2px dashed var(--orange);background:#fffaf1;border-radius:14px;padding:16px;text-align:center;font-size:13px;color:var(--muted);cursor:pointer;transition:.25s}
        .exp .upl:hover,.exp .upl.over{background:#fff3dc}.exp .upl b{color:var(--maroon)}.exp .upl input{display:none}
        .exp .upl img{display:block;margin:8px auto 0;width:74px;height:90px;object-fit:cover;border-radius:10px;border:2px solid var(--orange)}
        .exp .fl{margin-top:8px;display:flex;flex-direction:column;gap:6px;text-align:left}.exp .fl span{display:flex;justify-content:space-between;gap:8px;background:#fff;border:1px solid var(--line);border-radius:10px;padding:5px 12px;font-size:12.5px;color:var(--green-d);font-weight:600;word-break:break-all}
        .exp .fl button{border:0;background:none;color:#d33;font-weight:700;cursor:pointer}
        .exp .cons{display:flex;gap:12px;align-items:flex-start;background:#fffaf1;border:1.5px solid var(--line);border-radius:14px;padding:14px 16px;font-size:13.5px;cursor:pointer;transition:.2s}
        .exp .fld>label.cons{display:flex;font-weight:400;margin-bottom:0}
        .exp .cons input{flex:none;width:20px;height:20px;margin-top:3px;accent-color:var(--maroon)}.exp .cons:hover{border-color:var(--orange)}
        .exp .fld.err input:not([type=checkbox]):not([type=radio]),.exp .fld.err select,.exp .fld.err textarea{border-color:#d33}.exp .fld.err .upl,.exp .fld.err .cons{border-color:#d33}
        .exp .em{display:none;color:#d33;font-size:12px;margin-top:4px}.exp .fld.err .em{display:block}
        .exp .cond{display:none}.exp .cond.show{display:block}
        .exp .nonote{background:#eef8ee;border:1.5px solid #bfe3bf;color:var(--green-d);padding:14px 18px;border-radius:14px;font-size:14px;margin-bottom:12px}
        .exp .nav{display:flex;justify-content:space-between;gap:12px;margin-top:26px;padding-top:20px;border-top:1px dashed var(--line)}
        .exp .review{background:#fff8ec;border:2px solid var(--orange);border-radius:16px;padding:16px 18px;font-size:13.5px;margin:6px 0 10px}
        .exp .ok{display:none;text-align:center;padding:20px 8px}
        .exp .ok .tick{width:92px;height:92px;border-radius:50%;background:var(--green);margin:0 auto 16px;display:grid;place-items:center;animation:expop .5s}@keyframes expop{0%{transform:scale(0)}80%{transform:scale(1.15)}100%{transform:scale(1)}}
        .exp .ok svg{width:48px;height:48px;stroke:#fff;fill:none;stroke-width:3.5}.exp .ok h3{color:var(--maroon);font-size:28px}.exp .ok p{color:var(--muted);max-width:560px;margin:8px auto}
        .exp .ref{display:inline-block;margin:12px 0;padding:12px 28px;border:2px dashed var(--orange);border-radius:16px;background:#fff8ec;font-size:14px}.exp .ref b{color:var(--maroon);font-size:20px;letter-spacing:1px;display:block}
        .exp .tl{position:relative;max-width:820px;margin:30px auto 0;padding-left:34px;counter-reset:t}
        .exp .tl::before{content:"";position:absolute;left:15px;top:6px;bottom:6px;width:3px;background:linear-gradient(var(--orange),var(--green))}
        .exp .ts{position:relative;background:#fff;border-radius:18px;padding:16px 22px;margin-bottom:14px;box-shadow:0 6px 20px rgba(122,0,0,.07);transition:.3s;counter-increment:t}.exp .ts:hover{transform:translateX(8px)}
        .exp .ts::before{content:counter(t);position:absolute;left:-34px;top:14px;width:32px;height:32px;border-radius:50%;background:linear-gradient(135deg,var(--maroon),#b01515);color:#fff;display:grid;place-items:center;font-weight:700;font-size:14px;border:3px solid var(--cream)}
        .exp .ts b{color:var(--maroon);font-size:15px}.exp .ts p{font-size:13.8px;color:var(--muted)}
        .exp .formula{display:flex;flex-wrap:wrap;gap:8px;justify-content:center;align-items:center;margin:14px 0}.exp .formula span{background:#fff;border:2px solid var(--gold);border-radius:30px;padding:6px 16px;font-weight:600;font-size:13.5px;color:var(--maroon)}.exp .formula i{font-style:normal;font-weight:800;color:var(--orange)}
        .exp .tabs{display:flex;gap:10px;justify-content:center;flex-wrap:wrap;margin:24px 0}
        .exp .tab{border:1.5px solid var(--line);background:#fff;padding:10px 22px;border-radius:30px;font:600 14px Poppins;color:var(--muted);cursor:pointer;transition:.25s}.exp .tab:hover{border-color:var(--orange);color:var(--maroon)}.exp .tab.on{background:var(--maroon);border-color:var(--maroon);color:#fff;transform:scale(1.04)}
        .exp .pane{display:none;animation:exfade .4s}.exp .pane.on{display:block}
        .exp .panel{background:#fff;border-radius:28px;padding:30px;box-shadow:var(--shadow);position:relative;overflow:hidden}
        .exp .panel::before{content:"";position:absolute;top:0;left:0;right:0;height:6px;background:linear-gradient(90deg,var(--maroon),var(--orange),var(--green))}
        .exp .q{background:#fff;border-radius:18px;margin:0 auto 12px;max-width:860px;box-shadow:0 6px 20px rgba(122,0,0,.07);overflow:hidden}
        .exp .q button{width:100%;text-align:left;background:none;border:0;padding:19px 24px;font:600 15.5px Poppins;color:var(--ink);cursor:pointer;display:flex;justify-content:space-between;gap:14px;align-items:center}
        .exp .q button::after{content:"+";font-size:26px;color:var(--orange);transition:.3s;flex:none}.exp .q.open button::after{transform:rotate(45deg)}
        .exp .q .a{max-height:0;overflow:hidden;transition:max-height .4s;padding:0 24px;color:var(--muted);font-size:14.5px}.exp .q.open .a{padding-bottom:19px}
        .exp .notice{background:linear-gradient(120deg,#fff3dc,#fff);border:2px solid var(--orange);border-radius:26px;padding:30px 34px}.exp .notice h3{color:var(--maroon);margin-bottom:8px}.exp .notice p{font-size:14.5px;margin-bottom:10px}.exp .notice p:last-child{margin:0}
        .exp .cta{background:linear-gradient(120deg,var(--maroon),var(--maroon-d));color:#fff;border-radius:30px;padding:54px 30px;text-align:center;position:relative;overflow:hidden}
        .exp .cta::after{content:"";position:absolute;right:-60px;top:-60px;width:240px;height:240px;border-radius:50%;background:var(--orange);opacity:.25}
        .exp .cta h2{font-size:clamp(26px,3.6vw,36px);position:relative}.exp .cta p{color:#f3dede;margin:8px 0 22px;position:relative}.exp .cta .motto2{font-weight:700;letter-spacing:1.5px;color:var(--orange);margin-top:20px;font-size:13.5px;position:relative}.exp .cta .acts{position:relative}
        .exp .hl{text-align:center;padding:28px 18px}.exp .hl .e{font-size:36px;display:block;margin-bottom:6px}.exp .hl .btn{margin-top:14px;padding:10px 18px;font-size:12.5px}
        .exp .ct .ic{width:48px;height:48px;border-radius:14px;display:grid;place-items:center;background:linear-gradient(135deg,var(--maroon),#b01515);font-size:20px;margin-bottom:12px}
        .exp .rv{opacity:0;transform:translateY(28px);transition:opacity .8s,transform .8s}.exp .rv.in{opacity:1;transform:none}
        .exp .sp{display:flex;gap:10px;overflow-x:auto;padding:6px 2px 14px;scrollbar-width:thin;margin-top:28px}
        .exp .sn{flex:1;min-width:112px;border:2px solid var(--line);background:#fff;border-radius:18px;padding:14px 8px;cursor:pointer;text-align:center;transition:.3s;font:600 12.5px Poppins;color:var(--muted);position:relative;overflow:hidden}
        .exp .sn b{display:grid;place-items:center;width:34px;height:34px;margin:0 auto 6px;border-radius:50%;background:var(--line);color:var(--maroon);font-size:14px;transition:.3s}
        .exp .sn:hover{border-color:var(--orange)}.exp .sn.on{border-color:var(--maroon);color:var(--maroon);transform:translateY(-4px);box-shadow:var(--shadow)}.exp .sn.on b{background:var(--maroon);color:#fff}.exp .sn.done b{background:var(--green);color:#fff}
        .exp .sn i{position:absolute;left:0;bottom:0;height:4px;width:0;background:var(--orange)}.exp .sn.on.play i{animation:exfillbar 4s linear forwards}@keyframes exfillbar{to{width:100%}}
        .exp .sdet{background:linear-gradient(120deg,var(--maroon),var(--maroon-d));color:#fff;border-radius:22px;padding:26px 30px;display:flex;gap:16px;align-items:center;justify-content:space-between;flex-wrap:wrap;min-height:110px}
        .exp .sdet h3{font-size:21px;color:var(--orange)}.exp .sdet p{color:#f3dede;font-size:14.5px;margin-top:2px}
        .exp .sdet button{border:1.5px solid rgba(255,255,255,.5);background:transparent;color:#fff;font:600 13px Poppins;padding:8px 18px;border-radius:30px;cursor:pointer}.exp .sdet button:hover{background:#fff;color:var(--maroon)}
        .exp .toggle{display:flex;gap:6px;background:#fff;border:1.5px solid var(--line);padding:6px;border-radius:40px;width:fit-content;margin:0 auto 28px;box-shadow:0 8px 22px rgba(122,0,0,.08)}
        .exp .toggle button{border:0;background:transparent;padding:11px 26px;border-radius:30px;font:600 14px Poppins;color:var(--muted);cursor:pointer;transition:.3s}.exp .toggle button.on{background:linear-gradient(135deg,var(--maroon),#b01515);color:#fff;box-shadow:0 8px 18px rgba(122,0,0,.3)}
        .exp .box{display:none;animation:exfade .4s}.exp .box.on{display:block}
        .exp .pform{max-width:960px;margin:0 auto}
        .exp .sbtn{width:100%;border:0;padding:16px;border-radius:14px;color:#fff;font:700 15.5px Poppins;letter-spacing:.5px;background:linear-gradient(135deg,var(--maroon),#b01515);cursor:pointer;transition:.3s;margin-top:8px}.exp .sbtn:hover{transform:translateY(-3px);box-shadow:0 12px 26px rgba(122,0,0,.3)}
        .exp .slogan{font-size:clamp(20px,3vw,30px);font-weight:700;line-height:1.5;position:relative;margin:14px 0 8px}.exp .slogan span{display:block;color:var(--orange)}.exp .slogan span:nth-child(2){color:#ffd98a}.exp .slogan span:nth-child(3){color:#fff}
        .exp .imp{display:grid;grid-template-columns:repeat(3,1fr);gap:12px}.exp .imp span{background:#fff;border:1.5px solid var(--line);border-radius:14px;padding:12px 14px;font-size:13.5px;font-weight:500;transition:.25s;display:flex;gap:8px;align-items:center}.exp .imp span:hover{border-color:var(--orange);background:#fff3dc;transform:translateY(-3px)}.exp .imp span::before{content:"📊";font-size:16px}
        .exp .rrow{position:relative;border:1.5px solid var(--line);border-radius:16px;padding:14px;margin-bottom:12px;background:#fffaf1}.exp .rg{display:grid;grid-template-columns:repeat(3,1fr);gap:10px}.exp .rg input,.exp .rg select{width:100%;padding:11px 12px;border:1.5px solid var(--line);border-radius:12px;font:400 14px Poppins;background:#fff;outline:none;color:var(--ink)}.exp .rg input:focus,.exp .rg select:focus{border-color:var(--orange);box-shadow:0 0 0 4px rgba(245,158,44,.18)}.exp .rm{position:absolute;top:-10px;right:-6px;width:26px;height:26px;border-radius:50%;border:0;background:#d33;color:#fff;cursor:pointer;font-weight:700}
        .exp .fld .upl{display:block}.exp .ts.done::before{background:var(--green)}.exp .ts.cur{outline:2px solid var(--orange)}.exp .ts.pend{opacity:.55}.exp .review b{font-weight:600}#payerr{display:none}
        @media(max-width:1000px){.exp .shell{grid-template-columns:1fr}.exp .side{position:static}.exp .sl{display:none}.exp .g3,.exp .g4{grid-template-columns:repeat(2,1fr)}.exp .g5{grid-template-columns:repeat(3,1fr)}.exp .split{grid-template-columns:1fr}.exp .qs{grid-template-columns:repeat(2,1fr)}.exp .imp{grid-template-columns:repeat(2,1fr)}}
        @media(max-width:640px){.exp section.s{padding:44px 0}.exp .g2,.exp .g3,.exp .g4,.exp .g5,.exp .qs,.exp .fgrid{grid-template-columns:1fr}.exp .chk.two{columns:1}.exp .ribbon{display:none}.exp .formcard{padding:26px 18px}.exp .nav .btn{flex:1;padding:13px 10px}.exp .tl{padding-left:30px}.exp .panel{padding:22px 16px}.exp .rg{grid-template-columns:1fr}.exp .imp{grid-template-columns:1fr}.exp .toggle{width:100%}.exp .toggle button{flex:1;padding:11px 8px;font-size:13px}.exp .sdet{padding:20px}}
        @media(prefers-reduced-motion:reduce){.exp *{animation:none!important;transition:none!important}}
        @media(min-width:992px){.exp{padding-top:185px}}
    </style>
    @endsection

    <x-Navbar />

    <div class="exp">
        <header class="hero">
            <div class="blob b1"></div><div class="blob b2"></div><div class="ribbon"><i></i><i></i></div>
            <div class="wrap">
                <span class="trophy" aria-hidden="true">📝</span>
                <span class="tag">{{ $content['hero']['subtitle'] ?? '' }}</span>
                <h1>Online <span>Examination</span> Portal</h1>
                <p>{{ $content['hero']['body'] ?? '' }}</p>
                <div class="acts"><a class="btn p" href="#join" data-open="form">Fill Examination Form</a><a class="btn g" href="#join" data-open="status">Check Application Status</a></div>
                <div class="motto">
                    @foreach(($content['motto']['items'] ?? []) as $word)
                        <span>{{ $word['title'] }}</span>
                    @endforeach
                </div>
            </div>
            <svg class="w" viewBox="0 0 1440 70" preserveAspectRatio="none"><path fill="#fffdee" d="M0 70V35C240 0 480 0 720 26s480 36 720 0v44z"/></svg>
        </header>

        <section class="s" style="padding-top:30px"><div class="wrap">
            <div class="bnote rv" style="text-align:center;margin:0 auto 36px;max-width:900px"><b>Before you start:</b> {{ $content['notice']['body'] ?? '' }}</div>
            <div class="center rv"><span class="eyebrow">How It Works</span><h2 class="t">Five Simple Steps</h2></div>
            <div class="qs rv" id="qs"></div>
        </div></section>

        <section class="s alt" id="join"><div class="wrap">
            <div class="center rv" style="margin-bottom:22px"><span class="eyebrow">Examination Services</span><h2 class="t">Form Fill-Up, Payment &amp; Status</h2>
                <p class="lead">Fields marked <span style="color:#d33">*</span> are required. Your progress is saved on this device (files and payment details are not saved).</p></div>
            <div class="toggle rv" role="tablist"><button class="on" data-box="form" role="tab">📝 Examination Form</button><button data-box="status" role="tab">🔎 Check Status</button></div>

            <div class="box on" id="b-form">
                <div class="shell">
                    <aside class="side"><h4>Your Progress</h4><div class="pbar"><i id="pb"></i></div><div class="pct" id="pct"></div><ul class="sl" id="sl"></ul></aside>
                    <div class="formcard" id="fc">
                        <div class="chosen" id="chosen"><b id="chv"></b></div>
                        <form id="nf" novalidate></form>
                        <div class="ok" id="ok">
                            <div class="tick"><svg viewBox="0 0 24 24"><path d="M5 13l4 4L19 7"/></svg></div>
                            <h3>Examination Form Submitted</h3>
                            <p id="okmsg"></p>
                            <div class="ref">Application Reference No.<b id="refno">—</b></div>
                            <div id="oksum" style="max-width:520px;margin:6px auto 14px;text-align:left"></div>
                            <p><button class="btn o" type="button" onclick="downloadPdf()">Print / Download PDF</button> <button class="btn m" type="button" id="gostat">Check Status</button></p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="box" id="b-status">
                <div class="formcard pform" style="max-width:860px">
                    <h3 style="color:var(--maroon);font-size:23px">Check Application Status</h3>
                    <p class="lead" style="margin:2px 0 20px;font-size:14px">Enter your application reference number and the mobile number used in the form.</p>
                    <form id="sf" novalidate>
                        <div class="fgrid">
                            <div class="fld" data-k="sref"><label class="lb" for="sref">Application Reference No. <span class="rq">*</span></label><input type="text" id="sref" placeholder="GAHSC-EXM-2026-XXXXXX" autocomplete="off" style="text-transform:uppercase"><div class="em">Enter your reference number</div></div>
                            <div class="fld" data-k="smob"><label class="lb" for="smob">Registered Mobile No. <span class="rq">*</span></label><input type="tel" id="smob" inputmode="tel" autocomplete="off"><div class="em">Enter the mobile number used in the form</div></div>
                        </div>
                        <button class="sbtn" type="submit" id="sbtn">CHECK STATUS</button>
                    </form>
                    <div class="bnote" id="demohint" style="display:none">Demo mode: only applications submitted from this browser can be found. Connect <code>STATUS_ENDPOINT</code> to look up the Council's records.</div>
                    <div id="sres" style="margin-top:26px"></div>
                </div>
            </div>
        </div></section>

        <section class="s" id="fees"><div class="wrap">
            <div class="center rv"><span class="eyebrow">Examination Fee &amp; Payment</span><h2 class="t">{{ $content['fees']['title'] ?? 'Pay Online or Offline' }}</h2><p class="lead">{{ $content['fees']['body'] ?? '' }}</p></div>
            <div class="grid g4" id="feec" style="margin-top:28px"></div>
            <div class="center rv" style="margin-top:40px"><h3 style="color:var(--maroon);font-size:22px">Payment Options</h3></div>
            <ul class="chips rv" style="margin-top:16px" data-list="Online Payment (QR Code)|Bank Transfer (NEFT / IMPS / UPI)"></ul>
            <div class="bnote rv" style="text-align:center;margin-top:18px">Online payments are confirmed instantly. Offline payments are verified by the Council, so your status stays at "payment verification" until then.</div>
        </div></section>

        <section class="s alt" id="faq"><div class="wrap">
            <div class="center rv"><span class="eyebrow">FAQ</span><h2 class="t">Frequently Asked Questions</h2></div>
            <div style="margin-top:28px" id="faqs"></div>
        </div></section>

        <section class="s" id="contact"><div class="wrap">
            <div class="center rv"><span class="eyebrow">Need Help?</span><h2 class="t">{{ org_name('Globe Allied Healthcare Skill Council') }} ({{ org_short('GAHSC') }})</h2></div>
            <div class="grid g4 ct" style="margin-top:24px">
                <div class="card rv"><div class="ic">📍</div><h3>Address</h3><p>{{ org_contact('address', ('' . org_contact('address', 'Ground Floor, Right Side Block, 4 No. Debinibas Road, Motijheel, Telipukur, Dumdum') . ', Kolkata – 700074, West Bengal, India')) }}</p></div>
                <div class="card rv"><div class="ic">📞</div><h3>Phone</h3><p><a href="tel:{{ org_contact('phone', '+919432719713') }}">{{ org_contact('phone', '+91 94327 19713') }}</a></p></div>
                <div class="card rv"><div class="ic">✉️</div><h3>Email</h3><p><a href="mailto:{{ org_contact('email', 'globechealth@gmail.com') }}">{{ org_contact('email', 'globechealth@gmail.com') }}</a></p></div>
                <div class="card rv"><div class="ic">🌐</div><h3>Website</h3><p><a href="https://globechealth.ac.in/">globechealth.ac.in</a></p></div>
            </div>
        </div></section>
    </div>

    {{-- QR enlarge modal — the payment step's QR image opens this, the same
         way the pledge page enlarges its QR code. --}}
    @if(!empty($bank['qr_url']))
    <div class="modal fade" id="examQrModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header" style="background-color:#ffcbc8;">
                    <h5 class="modal-title main-font fw-bold fze"><i class="bi bi-qr-code me-2"></i>Scan QR Code to Pay</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body text-center p-4">
                    <img src="{{ $bank['qr_url'] }}" alt="QR Code" style="max-width:100%; max-height:500px; border:2px solid #ddd; padding:15px; border-radius:12px;">
                    <p class="fze main-font text-muted mt-3 mb-0"><i class="bi bi-phone me-1"></i>Scan with any UPI app to pay</p>
                </div>
            </div>
        </div>
    </div>
    @endif

    <span data-allow-print hidden></span>
    <x-Footer />

    @section('extrajs')
    @if(\App\Support\Razorpay::enabled())<x-razorpay-core />@endif
    <script>
        /* The page script keeps its own scope: no global `$`, so jQuery in the
           layout keeps working for the navbar dropdowns. */
        (function () {
            const $ = (s, r = document) => r.querySelector(s), $$ = (s, r = document) => [...r.querySelectorAll(s)], L = s => s.split("|");
            /* ===== CONFIG (developer) ===== */
            const ENDPOINT = "{{ route('save-exam-form') }}";       /* POST multipart/form-data → { reference }. */
            const STATUS_ENDPOINT = "{{ route('exam-form-status') }}"; /* GET ?ref=&mobile= → record JSON. */
            const PRINT_ENDPOINT = "{{ route('exam-form-print') }}";   /* GET ?ref=&mobile= → PDF download of the form. */
            /* Theory / practical / processing amounts come from the admin's
               fee cards on this page's content — no hardcoded rates here. */
            const FEE = @json($feeRates);
            /* Bank account + QR code shown for the two payment modes (admin →
               Bank Details). Null when the admin has not saved them yet. */
            const BANK = @json($bank);
            const YN = L("Yes|No"), DOC = ".pdf,.jpg,.jpeg", MODES = @json(\App\Http\Controllers\ExamFormController::payModes()), ONLINE_NOW = @json(\App\Http\Controllers\ExamFormController::ONLINE_NOW), RZP_ORDER = @json(\App\Support\Razorpay::enabled() ? route('rzp-exam-order') : null);
            const INR = n => "Rs. " + Number(n).toLocaleString("en-IN");
            const STEPS5 = @json($steps);
            const FAQ = @json($faqs);
            const FEECARDS = @json($feeCards);

            $$("[data-list]").forEach(u => u.innerHTML = L(u.dataset.list).map(x => `<li>${x}</li>`).join(""));
            $("#qs").innerHTML = STEPS5.map(p => `<div class="qi"><b>${p[0]}</b>${p[1]}</div>`).join("");
            $("#feec").innerHTML = FEECARDS.map(f => `<div class="card hl rv"><span class="e">${f[0]}</span><h3>${f[1]}</h3><b style="color:var(--green-d);font-size:20px">${f[2]}</b><p>${f[3]}</p></div>`).join("");
            $("#faqs").innerHTML = FAQ.map(q => `<div class="q rv"><button type="button">${q[0]}</button><div class="a"><p>${q[1]}</p></div></div>`).join("");
            $("#faqs").onclick = e => { const b = e.target.closest("button"); if (!b) return; const q = b.parentNode, a = $(".a", q), o = q.classList.toggle("open"); a.style.maxHeight = o ? a.scrollHeight + "px" : 0 };
            /* ===== form config ===== */
            /* Department → course come from the Academics master, so the list
               always matches the new-student records. */
            const DEPTS = @json($departments);
            const ST = [
                { n: "Exam Details", h: "Department, course and examination details.", f: [
                    { k: "department", l: "Department", t: "select", r: 1, o: DEPTS.map(d => d.name) },
                    { k: "course", l: "Course / Programme", t: "select", r: 1, dyn: 1 }, { k: "course_other", l: "Course Name", t: "text", r: 1, w: 1, s: "course=Other" },
                    { k: "exam_type", l: "Examination Type", t: "select", r: 1, o: L("Regular|Supplementary / Backlog|Improvement") },
                    { k: "term", l: "Semester / Year", h: "e.g. 1st Semester, 2nd Year", t: "text", r: 1 },
                    { k: "session", l: "Examination / Session", h: "e.g. June 2026", t: "text", r: 1 },
                    { k: "enroll", l: "Enrollment / Registration No.", t: "text", r: 1, uc: 1 }, { k: "roll", l: "Roll No. (if allotted)", t: "text" },
                    { k: "center", l: "Study Center Name", t: "text", r: 1, w: 1 }, { k: "center_code", l: "Study Center Code", t: "text" }, { k: "exam_city", l: "Preferred Exam Center City", t: "text" }] },
                { n: "Personal", h: "Candidate details, as per your records.", f: [
                    { k: "name", l: "Candidate's Name", h: "Letters and spaces only", t: "text", r: 1, w: 1, uc: 1 }, { k: "father", l: "Father's Name", h: "Letters and spaces only", t: "text", r: 1, uc: 1 }, { k: "mother", l: "Mother's Name", h: "Letters and spaces only", t: "text", uc: 1 },
                    { k: "dob", l: "Date of Birth", h: "Candidate must be 18 or older", t: "date", r: 1 }, { k: "gender", l: "Gender", t: "radio", r: 1, o: L("Male|Female|Other") },
                    { k: "mobile", l: "Mobile No.", h: "Exactly 10 digits — used for status check", t: "tel", r: 1, mx: 10 }, { k: "email", l: "Email Address", t: "email", r: 1 },
                    { k: "address", l: "Address", t: "area", r: 1, w: 1 }, { k: "city", l: "City", t: "text", r: 1 }, { k: "state", l: "State", t: "text", r: 1 }, { k: "pin", l: "PIN Code", t: "text", r: 1 }] },
                { n: "Papers", h: "Add every paper you will appear for.", f: [
                    { rep: "papers", l: "Papers / Subjects", h: "Add at least one paper. Fee is calculated from paper type.", r: 1, add: "+ Add paper", cols: [["code", "Paper code", "text"], ["name", "Paper name *", "text"], ["type", "Type", ["Theory", "Practical"]]] }] },
                { n: "Documents", h: "Photograph and signature: JPG/JPEG max 100 KB. ID proof and admit card: JPG/JPEG max 100 KB or PDF max 300 KB.", f: [
                    { k: "photo", l: "Passport-size Photograph", h: "JPG/JPEG only, max 100 KB", t: "file", r: 1, acc: ".jpg,.jpeg", img: 1 }, { k: "sign", l: "Signature", h: "JPG/JPEG only, max 100 KB", t: "file", r: 1, acc: ".jpg,.jpeg", img: 1 },
                    { k: "idproof", l: "Photo ID Proof", h: "Aadhaar / Voter ID / PAN / Passport / Driving Licence — JPG/JPEG max 100 KB or PDF max 300 KB", t: "file", r: 1, acc: DOC, w: 1 },
                    { k: "prev", l: "Previous Admit Card / Marksheet (if any)", h: "JPG/JPEG max 100 KB or PDF max 300 KB", t: "file", acc: DOC, w: 1 }] },
                { n: "Fee & Payment", h: "Pay online after submitting, or pay by QR / bank transfer and enter the transaction ID and receipt.", f: [
                    { html: "feebox" },
                    { k: "pay_mode", l: "Payment Mode", t: "radio", r: 1, w: 1, o: MODES },
                    { html: "paybox" },
                    { k: "pay_ref", l: "Transaction ID / UTR Number", h: "As shown in your payment app or bank receipt", t: "text", r: 1, w: 1, s: "pay_mode=Online Payment|Bank Transfer (NEFT/IMPS/UPI)" },
                    { k: "pay_proof", l: "Upload Payment Screenshot / Receipt", h: "JPG/JPEG max 100 KB or PDF max 300 KB", t: "file", r: 1, acc: DOC, w: 1, s: "pay_mode=Online Payment|Bank Transfer (NEFT/IMPS/UPI)" },
                    { note: "Every payment is verified by the Council before your form is approved. Keep the original receipt." }] },
                { n: "Declaration", h: "Review and declare.", f: [{ rev: 1 },
                    { k: "dc1", t: "consent", r: 1, w: 1, l: "I declare that the information provided in this examination form is true, correct and complete." },
                    { k: "dc2", t: "consent", r: 1, w: 1, l: "I confirm that the documents uploaded by me are genuine and belong to me." },
                    { k: "dc3", t: "consent", r: 1, w: 1, l: "I will follow the examination rules and instructions issued by the Council." },
                    { k: "dc4", t: "consent", r: 1, w: 1, l: "I confirm that the payment details provided are correct (or that I will pay online right after submitting) and understand that my form is processed only after the fee is received." }] }];
            const LBL = { papers: "Papers", fee_total: "Total Fee (Rs.)", txn_id: "Transaction ID", pay_state: "Payment Status" };
            ST.forEach(s => s.f.forEach(f => f.k && (LBL[f.k] = f.l)));
            function rowHtml(f, n) { return `<div class="rrow">${n ? '<button type="button" class="rm" aria-label="Remove row">✕</button>' : ""}<div class="rg">${f.cols.map(c => Array.isArray(c[2]) ? `<select name="${f.rep}_${c[0]}" aria-label="${c[1]}">${c[2].map(v => `<option>${v}</option>`).join("")}</select>` : `<input type="${c[2]}" name="${f.rep}_${c[0]}" placeholder="${c[1]}" aria-label="${c[1]}">`).join("")}</div></div>` }
            function repHtml(f) { return `<div class="fld full" data-k="${f.rep}" data-t="rep" data-r="${f.r ? 1 : 0}"><div class="lb">${f.l}${f.r ? ' <span class="rq">*</span>' : ""}<span class="hint">${f.h}</span></div><div class="reps">${rowHtml(f, 0)}</div><button type="button" class="btn o" data-add="${f.rep}" style="padding:9px 18px;font-size:13px">${f.add}</button><div class="em">At least one paper name is required</div></div>` }
            function field(f) {
                if (f.rep) return repHtml(f);
                if (f.html) return `<div class="full" id="${f.html}"></div>`;
                if (f.note) return `<div class="full"><div class="bnote" style="margin:0 0 14px">${f.note}</div></div>`;
                if (f.sec) return `<div class="sec">${f.sec}</div>`;
                if (f.rev) return `<div class="full"><div class="review" id="rev"></div></div>`;
                const c = [f.w ? "full" : "", f.s ? "cond" : ""].join(" "), d = `class="fld ${c}" data-k="${f.k}" data-t="${f.t}" data-r="${f.r ? 1 : 0}"${f.s ? ` data-s="${f.s}"` : ""}`;
                const rq = f.r ? ' <span class="rq">*</span>' : "", h = f.h ? `<span class="hint">${f.h}</span>` : "", o = f.o || [];
                let i;
                if (f.t == "consent") return `<div ${d}><label class="cons"><input type="checkbox" name="${f.k}" value="Yes"><span>${f.l}${rq}</span></label><div class="em">Required</div></div>`;
                if (f.t == "select") i = f.dyn
                    ? `<select name="${f.k}" id="${f.k}"><option value="">Select department first</option></select>`
                    : `<select name="${f.k}" id="${f.k}"><option value="">Select…</option>${o.map(v => `<option>${v}</option>`).join("")}</select>`;
                else if (f.t == "area") i = `<textarea name="${f.k}" id="${f.k}"${f.uc ? ' data-uc="1" style="text-transform:uppercase"' : ""}></textarea>`;
                else if (f.t == "radio" || f.t == "check") i = `<div class="opts">${o.map(v => `<label class="opt"><input type="${f.t == "radio" ? "radio" : "checkbox"}" name="${f.k}" value="${v}"><span>${v}</span></label>`).join("")}</div>`;
                else if (f.t == "file") i = `<label class="upl"><input type="file" name="${f.k}" accept="${f.acc || ""}"${f.multi ? " multiple" : ""}${f.img ? ' data-img="1"' : ""}>📎 <b>Click to upload</b> or drag &amp; drop</label><div class="fl"></div>`;
                else i = `<input type="${f.t == "year" ? "number" : f.t}" name="${f.k}" id="${f.k}"${f.uc ? ' data-uc="1" style="text-transform:uppercase"' : ""}${f.mx ? ' maxlength="' + f.mx + '"' : ""}${f.t == "tel" ? ' inputmode="tel"' : ""}${f.t == "year" ? ' min="1950" max="2100"' : ""}>`;
                const lab = (f.t == "radio" || f.t == "check" || f.t == "file") ? `<div class="lb">${f.l}${rq}${h}</div>` : `<label class="lb" for="${f.k}">${f.l}${rq}${h}</label>`;
                return `<div ${d}>${lab}${i}<div class="em">This field is required</div></div>`
            }
            const NF = $("#nf");
            /* Course options follow the selected department. */
            function fillCourses(keep) {
                const sel = $("[name=course]"); if (!sel) return;
                const dept = $("[name=department]").value, d = DEPTS.find(x => x.name === dept);
                const want = keep !== undefined ? keep : sel.value;
                sel.innerHTML = `<option value="">${d ? "Select…" : "Select department first"}</option>` +
                    (d ? d.courses.concat(["Other"]).map(c => `<option>${c}</option>`).join("") : "");
                if (want && [...sel.options].some(o => o.value === want)) sel.value = want;
            }
            NF.innerHTML = ST.map((s, i) => `<div class="step" data-i="${i}"><h3>${i + 1}. ${s.n}</h3><p class="sub">${s.h}</p><div class="fgrid">${s.f.map(field).join("")}</div></div>`).join("") +
                `<div class="nav"><button type="button" class="btn o" id="bk">← Back</button><button type="button" class="btn m" id="nx">Next →</button></div>`;
            $("#sl").innerHTML = ST.map((s, i) => `<li data-i="${i}"><b>${i + 1}</b>${s.n}</li>`).join("");
            const cond = () => $$("[data-s]").forEach(e => { const [k, v] = e.dataset.s.split("="); e.classList.toggle("show", $$(`[name=${k}]:checked`).some(c => v.split("|").includes(c.value)) || (e.dataset.s.startsWith("course=") && $("[name=course]").value == v)) });
            const VAL = { email: v => /^[^@\s]+@[^@\s]+\.[^@\s]+$/.test(v) || "Enter a valid email address", tel: v => /^[+\d][\d\s()-]{7,16}$/.test(v) || "Enter a valid phone number", url: v => /^https?:\/\/.+\..+/.test(v) || "Enter a full URL starting with http(s)://", year: v => (+v >= 1950 && +v <= new Date().getFullYear()) || "Enter a valid year" };
            /* Field-specific checks: names, mobile, age and the upload limits. */
            const NAME_OK = /^[A-Za-z][A-Za-z ]*$/;
            const ageOk = v => {
                const d = new Date(v); if (isNaN(d.getTime())) return false;
                const t = new Date(); let age = t.getFullYear() - d.getFullYear();
                const m = t.getMonth() - d.getMonth();
                if (m < 0 || (m === 0 && t.getDate() < d.getDate())) age--;
                return age >= 18;
            };
            const KEYVAL = {
                name: v => NAME_OK.test(v) || "Name may contain letters and spaces only",
                father: v => NAME_OK.test(v) || "Father's name may contain letters and spaces only",
                mother: v => NAME_OK.test(v) || "Mother's name may contain letters and spaces only",
                mobile: v => /^[0-9]{10}$/.test(v) || "Enter exactly 10 digits",
                dob: v => ageOk(v) || "Candidate must be at least 18 years old"
            };
            const FILE_RULES = {
                photo: { types: ["jpg", "jpeg"], kb: 100, msg: "Photograph must be a JPG/JPEG of 100 KB or less" },
                sign: { types: ["jpg", "jpeg"], kb: 100, msg: "Signature must be a JPG/JPEG of 100 KB or less" },
                idproof: { types: ["jpg", "jpeg", "pdf"], msg: "ID proof: JPG/JPEG up to 100 KB or PDF up to 300 KB" },
                prev: { types: ["jpg", "jpeg", "pdf"], msg: "Admit card: JPG/JPEG up to 100 KB or PDF up to 300 KB" },
                pay_proof: { types: ["jpg", "jpeg", "pdf"], msg: "Payment proof: JPG/JPEG up to 100 KB or PDF up to 300 KB" }
            };
            function fileOk(key, fs) {
                const rule = FILE_RULES[key]; if (!rule) return [true, ""];
                for (const f of fs) {
                    const ext = (f.name.split(".").pop() || "").toLowerCase();
                    if (!rule.types.includes(ext)) return [false, rule.msg];
                    const cap = rule.kb || (ext == "pdf" ? 300 : 100);
                    if (f.size > cap * 1024) return [false, rule.msg];
                }
                return [true, ""];
            }
            function chk(e) {
                if (e.dataset.s && !e.classList.contains("show")) return true;
                const t = e.dataset.t, req = e.dataset.r == "1", em = $(".em", e); let ok = true, msg = "This field is required";
                if (t == "radio" || t == "check") ok = !req || !!$("input:checked", e);
                else if (t == "consent") ok = !req || $("input", e).checked;
                else if (t == "file") {
                    const fs = [...$("input", e).files];
                    ok = !req || fs.length > 0;
                    const [fo, fm] = fileOk(e.dataset.k, fs);
                    if (!fo) { ok = false; msg = fm }
                }
                else {
                    const v = $("input,select,textarea", e).value.trim();
                    if (!v) ok = !req;
                    else {
                        const kv = KEYVAL[e.dataset.k];
                        if (kv) { const r = kv(v); if (r !== true) { ok = false; msg = r } }
                        else if (VAL[t]) { const r = VAL[t](v); if (r !== true) { ok = false; msg = r } }
                    }
                }
                e.classList.toggle("err", !ok); em.textContent = msg; return ok
            }
            const vstep = i => { let ok = true, first; $$(".fld", $$(".step")[i]).forEach(e => { if (!chk(e)) { ok = false; first = first || e } }); first && first.scrollIntoView({ behavior: "smooth", block: "center" }); return ok };
            let cur = 0; const done = new Set();
            function go(i, scroll = 1) {
                cur = Math.max(0, Math.min(ST.length - 1, i));
                $$(".step").forEach((s, k) => s.classList.toggle("on", k == cur));
                $$("#sl li").forEach((li, k) => { li.classList.toggle("on", k == cur); li.classList.toggle("done", done.has(k) && k != cur) });
                const p = Math.round(done.size / ST.length * 100); $("#pb").style.width = p + "%"; $("#pct").textContent = `Step ${cur + 1} of ${ST.length} · ${p}% complete`;
                $("#bk").style.visibility = cur ? "visible" : "hidden"; $("#nx").textContent = cur == ST.length - 1 ? "SUBMIT EXAMINATION FORM" : "Next →";
                if (cur == ST.length - 1) review(); if (typeof onStep == "function") onStep(cur); if (scroll) $("#fc").scrollIntoView({ behavior: "smooth", block: "start" })
            }
            $("#bk").onclick = () => go(cur - 1);
            $("#nx").onclick = () => { if (!vstep(cur)) return; done.add(cur); cur == ST.length - 1 ? submit() : go(cur + 1) };
            $("#sl").onclick = e => { const li = e.target.closest("li"); if (!li) return; const k = +li.dataset.i; if (k <= cur || done.has(k - 1)) go(k) };
            NF.addEventListener("input", e => { e.target.closest(".fld")?.classList.remove("err"); cond(); sched() });
            NF.addEventListener("change", e => { if (e.target.name == "department") fillCourses(""); cond(); sched(); const u = e.target.closest(".upl"); if (u) files(u) });
            function files(u) {
                const inp = $("input", u), box = u.nextElementSibling, fs = [...inp.files];
                box.innerHTML = fs.map((f, i) => `<span>${f.name} (${Math.round(f.size / 1024)} KB)<button type="button" data-i="${i}" aria-label="Remove">✕</button></span>`).join("");
                const old = $("img", u); old && old.remove();
                if (inp.dataset.img && fs[0] && fs[0].type.startsWith("image/")) { const im = new Image(); im.src = URL.createObjectURL(fs[0]); u.appendChild(im) }
                u.closest(".fld").classList.remove("err")
            }
            NF.addEventListener("click", e => {
                const b = e.target.closest(".fl button"); if (!b) return; const fld = b.closest(".fld"), inp = $("input", fld), dt = new DataTransfer();
                [...inp.files].forEach((f, i) => i != +b.dataset.i && dt.items.add(f)); inp.files = dt.files; files($(".upl", fld))
            });
            ["dragover", "dragleave", "drop"].forEach(ev => NF.addEventListener(ev, e => {
                const u = e.target.closest(".upl"); if (!u) return; e.preventDefault(); u.classList.toggle("over", ev == "dragover");
                if (ev == "drop") { const inp = $("input", u); inp.files = e.dataTransfer.files; files(u) }
            }));
            const papers = () => $$("[data-k=papers] .rrow").map(r => ({ code: $("[name=papers_code]", r).value.trim(), name: $("[name=papers_name]", r).value.trim(), type: $("[name=papers_type]", r).value })).filter(p => p.name);
            function fee() { const p = papers(), t = p.filter(x => x.type == "Theory").length, pr = p.length - t; return { t, pr, total: t * FEE.theory + pr * FEE.practical + FEE.processing } }
            const mode = () => ($("[name=pay_mode]:checked") || {}).value || "";
            function renderFee() {
                const f = fee();
                $("#feebox").innerHTML = `<div class="review"><b style="color:var(--maroon)">Examination Fee Summary</b>
<div style="display:flex;justify-content:space-between;padding:6px 0;border-bottom:1px dashed var(--line)"><span>Theory papers (${f.t} × ${INR(FEE.theory)})</span><b>${INR(f.t * FEE.theory)}</b></div>
<div style="display:flex;justify-content:space-between;padding:6px 0;border-bottom:1px dashed var(--line)"><span>Practical papers (${f.pr} × ${INR(FEE.practical)})</span><b>${INR(f.pr * FEE.practical)}</b></div>
<div style="display:flex;justify-content:space-between;padding:6px 0;border-bottom:1px dashed var(--line)"><span>Processing fee</span><b>${INR(FEE.processing)}</b></div>
<div style="display:flex;justify-content:space-between;padding:10px 0 2px;font-size:17px;color:var(--maroon)"><b>Total Payable</b><b>${INR(f.total)}</b></div></div>`;
                renderPay()
            }
            /* Paying is done outside the form: a QR code for online payment or
               the Council's bank details for a transfer. Both ask for the
               transaction id and a receipt upload below. */
            function renderPay() {
                const f = fee(), m = mode(), box = $("#paybox"); if (!box) return;
                const details = rows => rows.filter(r => r[1]).map(r =>
                    `<div style="display:flex;justify-content:space-between;gap:10px;padding:6px 0;border-bottom:1px dashed var(--line)"><span>${r[0]}</span><b>${esc(r[1])}</b></div>`).join("");
                let h = "";
                if (m == ONLINE_NOW) {
                    h = `<div class="review" style="text-align:center"><b style="color:var(--maroon)">Pay ${INR(f.total)} online</b><p style="font-size:13px;color:var(--muted);margin:8px 0 0">After you submit the form, a secure Razorpay window opens. Pay by UPI, card or net banking — the payment is confirmed instantly. No screenshot or transaction ID is needed.</p></div>`;
                } else if (m == "Online Payment") {
                    h = `<div class="review" style="text-align:center"><b style="color:var(--maroon)">Scan the QR code to pay ${INR(f.total)}</b>` +
                        (BANK && BANK.qr_url
                            ? `<div style="margin:12px 0"><img src="${BANK.qr_url}" alt="Payment QR code" title="Click to enlarge" data-bs-toggle="modal" data-bs-target="#examQrModal" style="max-height:240px;border:2px solid var(--orange);border-radius:12px;padding:8px;background:#fff;cursor:zoom-in"></div><small style="display:block;font-size:12px;color:var(--muted);margin-bottom:6px"><i class="bi bi-zoom-in me-1"></i>Click the QR to enlarge</small><p style="font-size:13px;color:var(--muted)">Scan with any UPI app, then enter the transaction ID / UTR number below.</p>`
                            : `<div class="bnote" style="margin-top:10px">QR code is not available right now. Please use Bank Transfer or contact the Council.</div>`) + `</div>`;
                } else if (m == "Bank Transfer (NEFT/IMPS/UPI)") {
                    h = `<div class="review"><b style="color:var(--maroon)">Bank Transfer Details</b>` +
                        (BANK && (BANK.account || BANK.ifsc)
                            ? details([["Account holder", BANK.holder], ["Account number", BANK.account], ["IFSC code", BANK.ifsc], ["Bank", BANK.bank], ["Branch", BANK.branch]]) +
                              `<p style="font-size:13px;color:var(--muted);margin-top:8px">Transfer ${INR(f.total)}, then enter the transaction ID / UTR number below.</p>`
                            : `<div class="bnote" style="margin-top:10px">Bank details are not available right now. Please use the QR code option or contact the Council.</div>`) + `</div>`;
                }
                box.innerHTML = h;
            }
            function onStep(i) { if (ST[i] && ST[i].n == "Fee & Payment") renderFee() }
            $("#nf").addEventListener("change", e => { if (e.target.name == "pay_mode") renderPay() });
            const SKIP = /^papers_/;
            function data(full) {
                const d = {};
                $$("#nf input,#nf select,#nf textarea").forEach(i => {
                    if (i.type == "file" || i.name.startsWith("dc") || SKIP.test(i.name) || (!full && (i.name == "dob" || i.name.startsWith("pay_"))) || i.closest(".cond:not(.show)")) return;
                    if (i.type == "radio" || i.type == "checkbox") { if (i.checked) d[i.name] = d[i.name] ? d[i.name] + ", " + i.value : i.value } else if (i.value.trim()) d[i.name] = i.value.trim()
                });
                if (full) {
                    const p = papers();
                    if (p.length) d.papers = p.map((x, i) => `${i + 1}) ${[x.code, x.name, x.type].filter(Boolean).join(" – ")}`).join(" | ");
                    d.fee_total = INR(fee().total); d.pay_state = "Pending verification";
                    d.txn_id = ($("[name=pay_ref]") || {}).value || ""
                }
                return d
            }
            const esc = s => String(s).replace(/[&<>]/g, c => ({ "&": "&amp;", "<": "&lt;", ">": "&gt;" }[c]));
            const row = (k, v) => `<div style="display:flex;gap:10px;padding:4px 0;border-bottom:1px dashed var(--line);flex-wrap:wrap"><b style="min-width:170px;color:var(--maroon)">${k}</b><span style="word-break:break-word">${esc(v)}</span></div>`;
            function review() {
                const d = data(1), f = $$("#nf input[type=file]").filter(i => i.files.length).map(i => row(LBL[i.name] || i.name, [...i.files].map(x => x.name).join(", ")));
                $("#rev").innerHTML = `<b style="color:var(--maroon)">Please review your form before submitting</b><div style="max-height:260px;overflow:auto;margin-top:8px">${Object.entries(d).map(([k, v]) => row(LBL[k] || k, v)).join("")}${f.join("")}</div>`
            }
            const KEY = "gahsc_exam_draft"; let tm; const sched = () => { clearTimeout(tm); tm = setTimeout(() => { try { localStorage.setItem(KEY, JSON.stringify(data(0))) } catch (e) { } }, 500) };
            (function () {
                try {
                    const d = JSON.parse(localStorage.getItem(KEY) || "null"); if (!d) return;
                    Object.entries(d).forEach(([k, v]) => $$(`[name=${k}]`).forEach(e => { if (e.type == "radio") e.checked = e.value == v; else if (e.type == "checkbox") e.checked = v.split(", ").includes(e.value); else e.value = v }))
                    if (d.department) fillCourses(d.course || "");
                } catch (e) { }
            })();
            NF.addEventListener("input", e => { if (e.target.dataset.uc) { const p = e.target.selectionStart; e.target.value = e.target.value.toUpperCase(); try { e.target.setSelectionRange(p, p) } catch (x) { } } });
            NF.addEventListener("click", e => {
                const a = e.target.closest("[data-add]");
                if (a) { const f = ST.flatMap(s => s.f).find(x => x.rep == a.dataset.add), box = $(`[data-k=${f.rep}] .reps`); box.insertAdjacentHTML("beforeend", rowHtml(f, 1)); $("input", box.lastElementChild).focus(); return }
                const b = e.target.closest(".rm"); if (b) { b.closest(".rrow").remove(); sched() }
            });
            const RK = "gahsc_exam_records", recs = () => { try { return JSON.parse(localStorage.getItem(RK) || "[]") } catch (e) { return [] } };
            function saveRecord(ref) {
                const d = data(1), r = { ref, mobile: d.mobile, name: d.name, father: d.father, enroll: d.enroll, department: d.department, course: d.course == "Other" ? d.course_other : d.course, exam_type: d.exam_type, term: d.term, session: d.session, center: d.center, papers: papers(), fee_total: fee().total, pay_mode: mode(), pay_state: d.pay_state, txn: d.pay_ref || "", submitted: new Date().toISOString(), stage: 0, status: "Submitted – Payment Verification Pending", remarks: "" };
                try { const a = recs(); a.push(r); localStorage.setItem(RK, JSON.stringify(a)) } catch (e) { } return r
            }
            async function submit() {
                const b = $("#nx"); b.disabled = true; b.textContent = "Submitting…";
                const fd = new FormData(NF);
                fd.append("fee_total", fee().total); fd.append("pay_state", "pending_verification"); fd.append("txn_id", ($("[name=pay_ref]") || {}).value || ""); fd.append("papers_json", JSON.stringify(papers()));
                let ref = "";
                try {
                    if (ENDPOINT) {
                        const r = await fetch(ENDPOINT, {
                            method: "POST",
                            headers: { "X-CSRF-TOKEN": "{{ csrf_token() }}", "Accept": "application/json" },
                            body: fd
                        });
                        const j = await r.json().catch(() => ({}));
                        if (!r.ok) {
                            const errors = j.errors ? Object.values(j.errors).flat() : [];
                            throw new Error(errors.join(" ") || j.message || "Submission failed.");
                        }
                        ref = j.reference; PAYNOW = !!j.pay_online;
                    } else {
                        await new Promise(r => setTimeout(r, 700));
                        ref = "{{ org_short('GAHSC') }}-EXM-" + new Date().getFullYear() + "-" + String(Math.floor(Math.random() * 900000) + 100000);
                    }
                    const rec = saveRecord(ref); try { localStorage.removeItem(KEY) } catch (e) { }
                    LASTREF = ref; LASTMOB = rec.mobile || "";
                    $("#okmsg").textContent = PAYNOW ? "Your examination form has been saved. Complete the online payment below to finish." : "Your examination form has been submitted. Your payment will be verified by the Council.";
                    $("#oksum").innerHTML = [["Candidate", rec.name], ["Enrollment No.", rec.enroll], ["Department", rec.department], ["Course", rec.course], ["Papers", rec.papers.length], ["Total Fee", INR(rec.fee_total)], ["Payment", rec.pay_state]].map(x => row(x[0], x[1])).join("");
                    $("#refno").textContent = ref; NF.style.display = "none"; $("#ok").style.display = "block"; $("#pb").style.width = "100%"; $("#pct").textContent = "Submitted ✓"; $("#fc").scrollIntoView({ behavior: "smooth" });
                    $("#gostat").onclick = () => { box("status"); $("#sref").value = ref; $("#smob").value = rec.mobile || ""; $("#join").scrollIntoView({ behavior: "smooth" }) }
                    if (PAYNOW) { $("#okmsg").insertAdjacentHTML("afterend", payBtn(ref, rec.mobile || "", "okpay")); payNow(ref, rec.mobile || "", "okpay") }
                } catch (e) { alert(e.message && e.message !== "Submission failed." ? e.message : "Submission failed. Please check your connection and try again."); b.disabled = false; b.textContent = "SUBMIT EXAMINATION FORM" }
            }
            let LASTREF = "", LASTMOB = "", PAYNOW = false;
            /* Online payment (Razorpay): the order is made on the server from the saved form's fee. */
            const payBtn = (ref, mob, id) => RZP_ORDER ? `<div id="${id}" style="margin:14px 0;text-align:center"><button type="button" class="btn" data-pay="${esc(ref)}" data-mob="${esc(mob)}">Pay Online Now</button><p class="pmsg" style="font-size:13.5px;margin-top:8px"></p></div>` : "";
            function payNow(ref, mob, id) {
                const w = document.getElementById(id); if (!w || !window.GahscPay) return;
                const b = $("button", w), msg = $(".pmsg", w);
                GahscPay.start(RZP_ORDER, { ref, mobile: mob }, (st, text) => {
                    msg.textContent = text || ""; msg.style.color = st == "ok" ? "var(--green-d)" : st == "error" ? "#d9534f" : "var(--muted)";
                    b.disabled = st == "busy" || st == "ok" || st == "wait";
                    if (st == "ok") { b.style.display = "none"; $("#okmsg") && w.id == "okpay" && ($("#okmsg").textContent = "Your examination form has been submitted and the fee is paid online."); if (w.id == "stpay") setTimeout(() => $("#sf").requestSubmit(), 1200) }
                })
            }
            document.addEventListener("click", e => { const b = e.target.closest("[data-pay]"); if (b) payNow(b.dataset.pay, b.dataset.mob, b.parentElement.id) });
            const STAGES = [["Form Submitted", "Your examination form has been received."], ["Payment Verification", "Your payment is verified by the Council."], ["Form Verification", "Your form details are verified by the Council."], ["Approved", "Your examination form is approved."]];
            const last10 = s => String(s || "").replace(/\D/g, "").slice(-10);
            async function lookup(ref, mob) {
                if (STATUS_ENDPOINT) { const r = await fetch(`${STATUS_ENDPOINT}?ref=${encodeURIComponent(ref)}&mobile=${encodeURIComponent(mob)}`); if (!r.ok) return null; const j = await r.json(); return j && !j.error ? j : null }
                return recs().find(x => x.ref == ref && last10(x.mobile) == last10(mob)) || null
            }
            function showStatus(r) {
                const bad = /correction|reject/i.test(r.status), col = bad ? "#d9534f" : (r.stage >= 3 ? "var(--green-d)" : "var(--maroon)");
                const cur = r.stage + 1, tl = STAGES.map((s, i) => `<div class="ts ${i <= r.stage ? "done" : i == cur ? "cur" : "pend"}"><b>${s[0]}${i <= r.stage ? " ✓" : i == cur ? " — in progress" : ""}</b><p>${s[1]}</p></div>`).join("");
                const pp = (r.papers || []).map(p => `<li>${esc([p.code, p.name].filter(Boolean).join(" – "))} <small>(${p.type})</small></li>`).join("");
                $("#sres").innerHTML = `<div class="card" style="box-shadow:var(--shadow)"><div style="display:flex;justify-content:space-between;gap:12px;flex-wrap:wrap;align-items:center"><div><span class="eyebrow">Application Reference</span><h3 style="font-size:20px">${esc(r.ref)}</h3></div><span style="background:${col};color:#fff;padding:7px 18px;border-radius:30px;font-weight:600;font-size:13.5px">${esc(r.status)}</span></div>
 ${r.remarks ? `<div class="bnote">Remarks: ${esc(r.remarks)}</div>` : ""}
 <div class="grid g2" style="margin-top:16px;gap:0 24px">${[["Candidate", r.name], ["Father's Name", r.father], ["Enrollment No.", r.enroll], ["Department", r.department || "—"], ["Course", r.course], ["Examination", [r.exam_type, r.term, r.session].filter(Boolean).join(" · ")], ["Study Center", r.center], ["Submitted On", new Date(r.submitted).toLocaleString("en-IN")], ["Total Fee", INR(r.fee_total)], ["Payment Mode", r.pay_mode], ["Payment Status", r.pay_state], ["Transaction / Reference", r.txn || "—"]].map(x => row(x[0], x[1] || "—")).join("")}</div>
 <h4 style="color:var(--maroon);margin:16px 0 4px">Papers (${(r.papers || []).length})</h4><ul class="chk two">${pp}</ul>${r.can_pay_online ? payBtn(r.ref, LASTMOB, "stpay") : ""}</div>
 <h4 style="color:var(--maroon);margin:26px 0 0;text-align:center">Application Progress</h4><div class="tl">${tl}</div>
 <div style="text-align:center;margin-top:10px"><button type="button" class="btn o" onclick="downloadPdf()">Print / Download PDF</button></div>`
            }
            $("#sf").onsubmit = async e => {
                e.preventDefault(); const ref = $("#sref").value.trim().toUpperCase(), mob = $("#smob").value.trim(), ok1 = !!ref, ok2 = last10(mob).length == 10;
                LASTREF = ref; LASTMOB = mob;
                $("[data-k=sref]").classList.toggle("err", !ok1); $("[data-k=smob]").classList.toggle("err", !ok2); if (!ok1 || !ok2) return;
                const b = $("#sbtn"); b.disabled = true; b.textContent = "Checking…"; $("#sres").innerHTML = "";
                try { const r = await lookup(ref, mob); r ? showStatus(r) : $("#sres").innerHTML = `<div class="notice"><h3>No record found</h3><p>Please check the reference number and mobile number and try again. If the problem continues, contact the Council.</p></div>` }
                catch (x) { $("#sres").innerHTML = `<div class="notice"><h3>Could not check status</h3><p>Please check your connection and try again.</p></div>` }
                b.disabled = false; b.textContent = "CHECK STATUS"; $("#sres").scrollIntoView({ behavior: "smooth", block: "nearest" })
            };
            function downloadPdf(ref, mob) {
                ref = ref || LASTREF; mob = mob || LASTMOB;
                if (!PRINT_ENDPOINT || !ref || !mob) { window.print(); return; }
                window.location.href = PRINT_ENDPOINT + "?ref=" + encodeURIComponent(ref) + "&mobile=" + encodeURIComponent(mob);
            }
            /* The print buttons are rendered as inline onclick attributes, so the
               handler has to be reachable from the global scope. */
            window.downloadPdf = downloadPdf;
            $("#sf").addEventListener("input", e => e.target.closest(".fld")?.classList.remove("err"));
            $("#demohint").style.display = STATUS_ENDPOINT ? "none" : "block";
            function box(n) { $$(".toggle button").forEach(b => b.classList.toggle("on", b.dataset.box == n)); $$(".box").forEach(b => b.classList.toggle("on", b.id == "b-" + n)) }
            $$(".toggle button").forEach(b => b.onclick = () => box(b.dataset.box));
            $$("[data-open]").forEach(a => a.addEventListener("click", () => box(a.dataset.open)));
            if (location.hash == "#status") { box("status") }
            const io = "IntersectionObserver" in window ? new IntersectionObserver(es => es.forEach(x => { if (x.isIntersecting) { x.target.classList.add("in"); io.unobserve(x.target) } }), { threshold: .1 }) : null;
            $$(".rv").forEach(e => io ? io.observe(e) : e.classList.add("in"));
            cond(); go(0, 0);
        })();
    </script>
    @endsection
</x-DefaultLayout>
