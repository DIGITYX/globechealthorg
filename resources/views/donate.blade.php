<x-DefaultLayout subheading="Donate">
    @section('extracss')
    <style>
        /* Donate page — the supplied design, scoped to .dnt so the project
           header (navbar) and footer keep their own styling. */
        .dnt {
            --maroon: #7a0000;
            --maroon2: #5a0000;
            --cream: #f8eec8;
            --paper: #fffdf6;
            --ink: #2a1a1a;
            --line: #e6d9a8;
            --ok: #1d6b3a;
            --bg: #fffdf6;
            --card: #fff;
            font: 16px/1.55 Montserrat, "Segoe UI", system-ui, sans-serif;
            background: var(--bg);
            color: var(--ink);
            /* The project navbar is fixed, so the page starts below it. */
            padding-top: 210px;
            padding-bottom: env(safe-area-inset-bottom, 0px);
        }
        @media (prefers-color-scheme: dark) {
            .dnt:not([data-theme="light"]) {
                --bg: #1c1212;
                --card: #2a1b1b;
                --ink: #f6ecd0;
                --line: #4a3030;
                --cream: #3a2a1a;
                --maroon: #e8a0a0;
                --paper: #1c1212;
            }
        }
        .dnt[data-theme="dark"] {
            --bg: #1c1212;
            --card: #2a1b1b;
            --ink: #f6ecd0;
            --line: #4a3030;
            --cream: #3a2a1a;
            --maroon: #e8a0a0;
            --paper: #1c1212;
        }
        .dnt * { box-sizing: border-box; }
        .dnt :focus-visible { outline: 3px solid #c28a00; outline-offset: 2px; }
        .dnt main { max-width: 1100px; margin: auto; padding: 24px 16px 60px; }
        .dnt h1 { color: var(--maroon); font-size: clamp(26px, 5vw, 38px); margin: 0 0 6px; }
        .dnt .sub { margin: 0 0 22px; max-width: 62ch; opacity: .85; }
        .dnt .grid { display: grid; grid-template-columns: 1.4fr 1fr; gap: 22px; }
        @media(max-width:820px){ .dnt .grid { grid-template-columns: 1fr; } }
        /* Bootstrap's .card is a flex column; the design's cards are plain blocks. */
        .dnt .card { display: block; flex-direction: row; background: var(--card); border: 1px solid var(--line); border-radius: 10px; padding: 18px; }
        .dnt .card h2 { font-size: 17px; margin: 0 0 12px; color: var(--maroon); }
        .dnt .opts { display: grid; grid-template-columns: repeat(auto-fill, minmax(150px, 1fr)); gap: 8px; }
        .dnt .opt { border: 1.5px solid var(--line); border-radius: 8px; padding: 10px; background: var(--bg); cursor: pointer; text-align: left; font: inherit; color: inherit; }
        .dnt .opt b { display: block; font-size: 14px; }
        .dnt .opt span { font-size: 12px; opacity: .75; }
        .dnt .opt.on { border-color: var(--maroon); background: var(--cream); box-shadow: inset 0 0 0 1px var(--maroon); }
        .dnt .row { display: flex; gap: 8px; flex-wrap: wrap; margin: 8px 0; }
        /* Bootstrap forces .row > * to full width with gutters; the design keeps
           the currency toggle and the amount chips inline, at their own width. */
        .dnt .row > * { width: auto; max-width: none; flex: 0 0 auto; margin: 0; padding: 0; }
        .dnt label { display: block; font-size: 13px; font-weight: 600; margin: 12px 0 4px; }
        .dnt input, .dnt select { width: 100%; padding: 10px; border: 1.5px solid var(--line); border-radius: 7px; font: inherit; background: var(--bg); color: var(--ink); }
        .dnt .chip { padding: 8px 14px; border: 1.5px solid var(--maroon); border-radius: 20px; background: none; color: var(--maroon); font-weight: 600; cursor: pointer; font: inherit; }
        .dnt .chip.on { background: var(--maroon); color: #fff; }
        .dnt .pay { width: 100%; margin-top: 16px; padding: 14px; border: 0; border-radius: 8px; background: var(--maroon); color: #fff; font: 700 16px inherit; font-family: inherit; cursor: pointer; }
        .dnt .pay:disabled { opacity: .6; cursor: wait; }
        .dnt .sec { font-size: 13px; display: grid; gap: 8px; }
        .dnt .sec div { padding-left: 22px; position: relative; }
        .dnt .sec div:before { content: "\2713"; position: absolute; left: 0; color: var(--ok); font-weight: 700; }
        .dnt .msg { margin-top: 12px; padding: 10px; border-radius: 7px; font-size: 14px; display: none; }
        .dnt .msg.err { display: block; background: #fde8e8; color: #8a0000; }
        .dnt .msg.ok { display: block; background: #e4f5ea; color: #155a2e; }
        .dnt .hp { position: absolute; left: -9999px; height: 0; overflow: hidden; }
        .dnt .tools { display: flex; gap: 10px; margin-bottom: 16px; flex-wrap: wrap; }
        .dnt .tools input { max-width: 320px; }
        .dnt .items { display: grid; grid-template-columns: repeat(auto-fill, minmax(250px, 1fr)); gap: 14px; }
        .dnt .it { background: var(--card); border: 1px solid var(--line); border-top: 4px solid var(--maroon); border-radius: 8px; padding: 14px; }
        .dnt .it h3 { margin: 0 0 4px; font-size: 15px; }
        .dnt .it p { margin: 6px 0 0; font-size: 13px; opacity: .8; }
        .dnt .it time { font-size: 12px; color: var(--maroon); font-weight: 600; }
        .dnt .empty { padding: 30px; text-align: center; opacity: .7; border: 1.5px dashed var(--line); border-radius: 8px; }
        .dnt .mtabs { display: flex; gap: 4px; flex-wrap: wrap; margin-bottom: 18px; }
        .dnt .tab { color: var(--maroon); text-decoration: none; padding: 7px 12px; border-radius: 6px; font-weight: 600; font-size: 14px; border: 0; background: none; cursor: pointer; font-family: inherit; }
        .dnt .tab.on { background: var(--maroon); color: #fff; }
        .dnt .mtabs .tab { border: 1px solid var(--line); }
        @media (prefers-reduced-motion: no-preference) {
            .dnt .pay { transition: filter .15s; }
            .dnt .pay:hover { filter: brightness(1.12); }
        }
        @media (max-width: 991.98px) { .dnt { padding-top: 150px; } }
        @media (max-width: 575.98px) { .dnt { padding-top: 170px; } }
    </style>
    @endsection

    <x-Navbar />

    <div class="dnt">
        <main id="app"></main>
    </div>

    <x-Footer />

    @section('extrajs')
    <script>
        /* Everything here is wrapped in its own scope: the page must not
           declare a global `$`, because that would shadow jQuery for the
           layout's own scripts and break the navbar dropdowns. */
        (function () {
            /* ===== CONFIG: edit here ===== */
            const CFG = {
                api: "/api/donations", // backend endpoint that creates a gateway order (server-side)
                national: [["Razorpay", "UPI, cards, netbanking, wallets"], ["PayU", "UPI, cards, netbanking"], ["CCAvenue", "Cards, netbanking, wallets"]],
                international: [["Stripe", "Visa, Mastercard, Amex"], ["PayPal", "PayPal balance, cards"]],
                campaigns: @json($campaigns),
                amounts: { INR: [500, 1000, 2500, 5000], USD: [10, 25, 50, 100] },
                colors: ["#7a0000", "#2f6f5e", "#b3261e", "#a63a1a", "#3a4f7a", "#8a4b00", "#5a2d6b"]
            };
            /* Admin → Donate → page content: the four "How we protect your payment" lines. */
            const SEC = @json($security);
            const MEDIA = {
                news: ["Latest News & Announcements", [["Listed on AISHE Portal", "AISHE Code S-26428 confirmed for the Council.", "2026"], ["New admissions open", "Online admission now live for allied health courses.", "2026"]]],
                video: ["Video Gallery", [["Campus tour", "Walkthrough of labs and classrooms.", "2026"], ["Student stories", "Graduates share their placement journeys.", "2026"]]],
                photo: ["Photo Gallery", [["Hospital clinical training", "60% of training happens in hospitals.", "2026"], ["Annual events", "Celebrations and award days.", "2025"]]],
                press: ["Press & Media Coverage", [["Council in the press", "Coverage of skill development work in West Bengal.", "2026"]]],
                events: ["Live Events & Webinars", [["Career talk: allied health", "Live session with hiring partners.", "Upcoming"], ["Phlebotomy workshop", "Hands-on skills webinar.", "Upcoming"]]],
                notices: ["Public Notices & Circulars", [["Admission circular", "Eligibility, fees and dates.", "2026"], ["Examination notice", "Schedule for certification exams.", "2026"]]],
                pubs: ["Publications & Research Papers", [["Skill gap in allied health", "Research summary.", "2025"]]],
                social: ["Social Media Highlights", [["Follow @globechealth", "Latest posts from Facebook, Instagram, X and YouTube.", "Ongoing"]]],
                info: ["Infographics & Reports", [["Impact at a glance", "113 courses, 5000 students, 1000 placements.", "2026"], ["Annual report", "Activities and outcomes.", "2025"]]],
                spot: ["Student & Alumni Spotlight", [["Alumni in hospitals", "Graduates working with partner hospitals.", "2026"]]]
            };
            const q = s => document.querySelector(s);
            const esc = s => String(s).replace(/[&<>"']/g, c => ({ "&": "&amp;", "<": "&lt;", ">": "&gt;", '"': "&quot;", "'": "&#39;" }[c]));
            const S = { camp: 0, cur: "INR", amt: 1000, custom: "", scope: "national", gw: 0, busy: false };
            let draft = { nm: "", em: "", ph: "" };

            function keep() { ["nm", "em", "ph"].forEach(k => { const e = q("#" + k); if (e) draft[k] = e.value }) }

            function donate() {
                const sym = S.cur == "INR" ? "\u20B9" : "$", gws = CFG[S.scope];
                q("#app").innerHTML = `<h1>Donate: ${esc(CFG.campaigns[S.camp][0])}</h1><p class="sub">${esc(CFG.campaigns[S.camp][1])}. Choose an amount and pay securely.</p>
 <div class="grid"><div class="card"><h2>1. Choose a cause</h2><div class="opts">${CFG.campaigns.map((c, i) => `<button class="opt ${S.camp == i ? "on" : ""}" data-c="${i}"><b>${esc(c[0])}</b><span>${esc(c[1])}</span></button>`).join("")}</div>
 <h2 style="margin-top:20px">2. Amount</h2><div class="row"><button class="chip ${S.cur == "INR" ? "on" : ""}" data-cur="INR">INR (\u20B9)</button><button class="chip ${S.cur == "USD" ? "on" : ""}" data-cur="USD">USD ($)</button></div>
 <div class="row">${CFG.amounts[S.cur].map(a => `<button class="chip ${!S.custom && S.amt == a ? "on" : ""}" data-a="${a}">${sym}${a.toLocaleString()}</button>`).join("")}</div>
 <label for="cu">Other amount</label><input id="cu" inputmode="decimal" placeholder="Enter amount" value="${esc(S.custom)}">
 <h2 style="margin-top:20px">3. Your details</h2>
 <label for="nm">Full name</label><input id="nm" autocomplete="name" maxlength="80">
 <label for="em">Email (for receipt)</label><input id="em" type="email" autocomplete="email" maxlength="120">
 <label for="ph">Phone (optional)</label><input id="ph" type="tel" autocomplete="tel" maxlength="20">
 <div class="hp" aria-hidden="true"><label>Leave empty<input id="hp" tabindex="-1" autocomplete="off"></label></div>
 </div>
 <div><div class="card"><h2>4. Payment gateway</h2><div class="row"><button class="chip ${S.scope == "national" ? "on" : ""}" data-s="national">India (national)</button><button class="chip ${S.scope == "international" ? "on" : ""}" data-s="international">International</button></div>
 <div class="opts" style="grid-template-columns:1fr">${gws.map((g, i) => `<button class="opt ${S.gw == i ? "on" : ""}" data-g="${i}"><b>${esc(g[0])}</b><span>${esc(g[1])}</span></button>`).join("")}</div>
 <button class="pay" id="pay">Donate ${sym}${(S.custom || S.amt)}</button><div class="msg" id="msg" role="status"></div></div>
 <div class="card" style="margin-top:16px"><h2>How we protect your payment</h2><div class="sec">${SEC.map(x => `<div>${esc(x)}</div>`).join("")}</div></div></div></div>`;
                q("#app").style.setProperty("--maroon", CFG.colors[S.camp % CFG.colors.length]);
                document.querySelectorAll("[data-c]").forEach(b => b.onclick = () => { S.camp = +b.dataset.c; keep(); donate() });
                document.querySelectorAll("[data-cur]").forEach(b => b.onclick = () => { S.cur = b.dataset.cur; S.amt = CFG.amounts[S.cur][1]; S.custom = ""; S.scope = S.cur == "USD" ? "international" : "national"; S.gw = 0; keep(); donate() });
                document.querySelectorAll("[data-a]").forEach(b => b.onclick = () => { S.amt = +b.dataset.a; S.custom = ""; keep(); donate() });
                document.querySelectorAll("[data-s]").forEach(b => b.onclick = () => { S.scope = b.dataset.s; S.gw = 0; keep(); donate() });
                document.querySelectorAll("[data-g]").forEach(b => b.onclick = () => { S.gw = +b.dataset.g; keep(); donate() });
                q("#cu").oninput = e => { S.custom = e.target.value.replace(/[^\d.]/g, ""); q("#pay").textContent = `Donate ${sym}${S.custom || S.amt}`; document.querySelectorAll("[data-a]").forEach(b => b.classList.remove("on")) };
                q("#pay").onclick = submitDonation;
            }

            async function submitDonation() {
                const sym = S.cur == "INR" ? "\u20B9" : "$", amt = parseFloat(S.custom || S.amt), m = q("#msg"), nm = q("#nm").value.trim(), em = q("#em").value.trim();
                const min = S.cur == "INR" ? 10 : 1, max = S.cur == "INR" ? 500000 : 10000;
                const err = !(amt >= min && amt <= max) ? `Enter an amount between ${sym}${min} and ${sym}${max.toLocaleString()}.` : nm.length < 2 ? "Enter your full name." : !/^[^@\s]+@[^@\s]+\.[^@\s]+$/.test(em) ? "Enter a valid email address." : q("#hp").value ? "Request blocked." : "";
                if (err) { m.className = "msg err"; m.textContent = err; return }
                const b = q("#pay"); b.disabled = true; m.className = "msg ok"; m.textContent = "Creating secure payment...";
                const body = { campaign: CFG.campaigns[S.camp][0], currency: S.cur, amount: amt, gateway: CFG[S.scope][S.gw][0], name: nm, email: em, phone: q("#ph").value.trim() };
                try {
                    const r = await fetch(CFG.api, { method: "POST", headers: { "Content-Type": "application/json" }, body: JSON.stringify(body) });
                    if (!r.ok) throw 0; const d = await r.json(); if (d.redirect_url) location.href = d.redirect_url; else { m.textContent = "Order created. Complete payment in the gateway window." }
                } catch (e) { m.className = "msg err"; m.textContent = "Payment backend is not connected yet. Set CFG.api to your server endpoint that creates the gateway order." }
                b.disabled = false
            }

            function mediaPage(key) {
                const k = MEDIA[key] ? key : "news", [title, items] = MEDIA[k];
                q("#app").innerHTML = `<h1>${esc(title)}</h1><p class="sub">Updates from {{ org_name('Globe Allied Healthcare Skill Council') }}.</p>
 <div class="mtabs" role="tablist">${Object.keys(MEDIA).map(x => `<a class="tab ${x == k ? "on" : ""}" href="#/media/${x}">${esc(MEDIA[x][0])}</a>`).join("")}</div>
 <div class="tools"><input id="q" type="search" placeholder="Search ${esc(title)}" aria-label="Search"></div><div class="items" id="list"></div>`;
                const draw = term => {
                    const f = items.filter(i => (i[0] + i[1]).toLowerCase().includes(term.toLowerCase()));
                    q("#list").innerHTML = f.length ? f.map(i => `<article class="it"><time>${esc(i[2])}</time><h3>${esc(i[0])}</h3><p>${esc(i[1])}</p></article>`).join("") : `<div class="empty" style="grid-column:1/-1">No results. Try a different search.</div>`
                };
                draw(""); q("#q").oninput = e => draw(e.target.value)
            }

            function initDonate() { donate(); scrollTo(0, 0) }
            addEventListener("hashchange", initDonate);
            initDonate();
        })();
    </script>
    @endsection
</x-DefaultLayout>
