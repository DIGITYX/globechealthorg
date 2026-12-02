{{-- Online Affiliation — Institute Zone page, ported from the standalone
     "gahsc-affiliation" mock:
       maroon hero (tag, heading, intro, apply/procedure buttons)
       → important note + affiliation fees + fee terms
       → affiliation procedure timeline + documents to keep ready
       → the multi-step application form (6 steps, sidebar progress)
       → call to action + contact cards

     The page's text blocks are editable in Admin Panel → Institute Zone →
     online affiliation → page content (AboutUsContent). The form itself is
     generated from AffiliationApplication::steps(), posts to
     AffiliationController::Store, and each submitted application is reviewed
     from Admin Panel → Institute Zone → online affiliation → form. Approving
     one creates the institute, which is why it then appears in View Institute. --}}
@php($af = \App\Models\AboutUsContent::page('institute-zone-online-affiliation'))
@php($afHero = $af['hero'] ?? [])
@php($afNotice = $af['notice'] ?? [])
@php($afFees = $af['fees'] ?? [])
@php($afTerms = $af['terms'] ?? [])
@php($afProcedure = $af['procedure'] ?? [])
@php($afDocuments = $af['documents'] ?? [])
@php($afCta = $af['cta'] ?? [])
@php($afContact = $af['contact'] ?? [])
@php($afSteps = \App\Models\AffiliationApplication::steps())
@php($afTitle = trim((string) ($afHero['title'] ?? 'Application for Affiliation')))
@php($afHead = explode(' ', $afTitle))
@php($afLastWord = array_pop($afHead))
@php($afHeadText = implode(' ', $afHead))

<x-DefaultLayout subheading="Online Affiliation">
    <x-Navbar />

    <header class="af-hero">
        <div class="af-blob af-b1"></div>
        <div class="af-blob af-b2"></div>
        <div class="af-ribbon"><i></i><i></i></div>
        <div class="af-wrap">
            <span class="af-emoji" aria-hidden="true">🏫</span>
            @if(!empty($afHero['subtitle']))
            <span class="af-tag">{{ $afHero['subtitle'] }}</span>
            @endif
            <h1>{!! $afHeadText !== '' ? e($afHeadText) . ' ' : '' !!}<span>{{ $afLastWord }}</span></h1>
            @if(!empty($afHero['body']))
            <p>{{ $afHero['body'] }}</p>
            @endif
            <div class="af-acts">
                <a class="af-btn af-btn-p" href="#af-join">Apply for Affiliation</a>
                <a class="af-btn af-btn-g" href="#af-proc">Affiliation Procedure</a>
            </div>
            <div class="af-motto">
                <span>Apply</span><span>Verify &amp; Inspect</span><span>Get Affiliated</span>
            </div>
        </div>
        {{-- The mock's cream wave closing the hero. --}}
        <svg class="af-wave" viewBox="0 0 1440 70" preserveAspectRatio="none" aria-hidden="true"><path fill="#fffdee" d="M0 70V35C240 0 480 0 720 26s480 36 720 0v44z"/></svg>
    </header>

    <main class="af-main">
        {{-- Important note + fees + fee terms (one section, like the mock) --}}
        <section class="af-s" style="padding-top:30px">
            <div class="af-wrap">
                @if(!empty($afNotice['body']))
                <div class="af-bnote" style="text-align:center;margin:0 auto 40px;max-width:900px">
                    <b>{{ $afNotice['title'] ?? 'Please Note' }}:</b> {{ $afNotice['body'] }}
                </div>
                @endif

                <div class="af-split">
                <div>
                    <span class="af-eyebrow">Fees</span>
                    <h2 class="af-t">Affiliation / Membership Fees</h2>
                    @if(!empty($afFees['body']))
                    <p class="af-lead" style="margin-bottom:16px">{{ $afFees['body'] }}</p>
                    @endif
                    @if(!empty($afFees['items']))
                    @php($afFeeIcons = ['🏫', '🔁', '📝'])
                    <div class="af-grid af-g3" style="gap:14px">
                        @foreach($afFees['items'] as $afFee)
                        <div class="af-card af-hl">
                            <span class="af-hl-e">{{ $afFeeIcons[$loop->index % 3] }}</span>
                            <h3>{{ $afFee['title'] ?? '' }}</h3>
                            <b class="af-hl-amount">{{ $afFee['value'] ?? '' }}</b>
                            @if(!empty($afFee['text']))
                            <p class="af-hl-words">({{ $afFee['text'] }})</p>
                            @endif
                        </div>
                        @endforeach
                    </div>
                    @endif
                </div>
                <div class="af-card">
                    <span class="af-eyebrow">Fee Terms</span>
                    <h3>Please Note</h3>
                    <ul class="af-chk">
                        @foreach($afTerms['items'] ?? [] as $afTerm)
                        <li>{{ $afTerm['text'] ?? '' }}</li>
                        @endforeach
                    </ul>
                </div>
                </div>
            </div>
        </section>

        {{-- Procedure + documents --}}
        <section class="af-s af-alt" id="af-proc">
            <div class="af-wrap">
                <div class="af-center">
                    <span class="af-eyebrow">Affiliation Procedure</span>
                    <h2 class="af-t">From Application to Certificate</h2>
                </div>
                <div class="af-tl">
                    @foreach($afProcedure['items'] ?? [] as $afStep)
                    <div class="af-ts"><b>{{ $afStep['title'] ?? '' }}</b><p>{{ $afStep['text'] ?? '' }}</p></div>
                    @endforeach
                </div>

                <div class="af-center" style="margin-top:46px">
                    <span class="af-eyebrow">List of Documents Enclosed</span>
                    <h2 class="af-t">Keep These Ready</h2>
                    <p class="af-lead">You will upload them in step 5 of the form.</p>
                </div>
                <div class="af-grid af-g3" style="margin-top:24px">
                    @php($afDocIcons = ['📜', '🪪', '🏠', '🗺️', '👤', '📸', '🎓'])
                    @foreach($afDocuments['items'] ?? [] as $afDoc)
                    <div class="af-card">
                        <div class="af-ico">{{ $afDocIcons[$loop->index % 7] }}</div>
                        <h3>{{ $afDoc['title'] ?? '' }}</h3>
                        <p>{{ $afDoc['text'] ?? '' }}</p>
                    </div>
                    @endforeach
                </div>
            </div>
        </section>

        {{-- Application form --}}
        <section class="af-s" id="af-join">
            <div class="af-wrap">
                <div class="af-center" style="margin-bottom:26px">
                    <span class="af-eyebrow">Application Form for Affiliation</span>
                    <h2 class="af-t">Apply Online</h2>
                    <p class="af-lead">Fields marked <span style="color:#d33">*</span> are required. Your progress is saved on this device (files and sensitive personal details are not saved).</p>
                </div>

                <div class="af-shell">
                    <aside class="af-side">
                        <h4>Your Progress</h4>
                        <div class="af-pbar"><i id="af-pb"></i></div>
                        <div class="af-pct" id="af-pct"></div>
                        <ul class="af-sl" id="af-sl">
                            @foreach($afSteps as $afIndex => $afStepCfg)
                            <li data-i="{{ $afIndex }}"><b>{{ $afIndex + 1 }}</b>{{ $afStepCfg['n'] }}</li>
                            @endforeach
                        </ul>
                    </aside>

                    <div class="af-formcard">
                        <form id="af-form" novalidate>
                            @csrf
                            @foreach($afSteps as $afIndex => $afStepCfg)
                            <div class="af-step{{ $loop->first ? ' on' : '' }}" data-i="{{ $afIndex }}">
                                <h3>{{ $afIndex + 1 }}. {{ $afStepCfg['n'] }}</h3>
                                <p class="af-sub">{{ $afStepCfg['h'] }}</p>
                                <div class="af-fgrid">
                                    @foreach($afStepCfg['f'] as $field)
                                    @include('aboutus.partials.affiliation-field', ['field' => $field])
                                    @endforeach
                                </div>
                            </div>
                            @endforeach

                            <div class="af-formnav">
                                <button type="button" class="af-btn af-btn-o" id="af-back">← Back</button>
                                <button type="button" class="af-btn af-btn-m" id="af-next">Next →</button>
                            </div>
                        </form>

                        <div class="af-ok" id="af-ok">
                            <div class="af-tick">
                                <svg viewBox="0 0 24 24"><path d="M5 13l4 4L19 7"/></svg>
                            </div>
                            <h3>Application Submitted</h3>
                            <p>Your Application Form for Affiliation has been received.</p>
                            <div class="af-ref">Affiliation Application Reference<b id="af-ref">—</b></div>
                            <p>The Council will verify all documents and then arrange an inspection of the institute. The affiliation certificate is provided after verification, inspection and receipt of the affiliation fee.</p>
                            {{-- Downloads the application as a PDF (signed link set by
                                 the submit handler) instead of printing the whole page. --}}
                            <a class="af-btn af-btn-o" id="af-ack" href="#">Print Acknowledgement</a>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        {{-- Call to action --}}
        <section class="af-s af-alt">
            <div class="af-wrap">
                <div class="af-cta">
                    <span class="af-eyebrow" style="position:relative">Become an Affiliated Institute</span>
                    @if(!empty($afCta['title']))
                    @php($afCtaLines = array_slice(array_values(array_filter(array_map('trim', preg_split('/(?<=\.)\s+/', (string) $afCta['title'])))), 0, 3))
                    <div class="af-slogan">
                        @foreach($afCtaLines as $afLine)
                        <span>{{ $afLine }}</span>
                        @endforeach
                    </div>
                    @endif
                    @if(!empty($afCta['body']))
                    <p>{{ $afCta['body'] }}</p>
                    @endif
                    <div class="af-acts">
                        <a class="af-btn af-btn-p" href="#af-join">APPLY FOR AFFILIATION</a>
                        <a class="af-btn af-btn-g" href="#af-contact">CONTACT US</a>
                    </div>
                </div>
            </div>
        </section>

        {{-- Contact --}}
        <section class="af-s" id="af-contact">
            <div class="af-wrap">
                <div class="af-center">
                    <span class="af-eyebrow">Contact Us</span>
                    <h2 class="af-t">{{ org_name('Globe Allied Healthcare Skill Council') }} ({{ org_short('GAHSC') }})</h2>
                </div>
                <div class="af-grid af-g4" style="margin-top:24px">
                    @php($afContactIcons = ['📍', '📞', '✉️', '🌐'])
                    @foreach($afContact['items'] ?? [] as $afCard)
                    @php($afText = trim((string) ($afCard['text'] ?? '')))
                    <div class="af-card af-ct">
                        <div class="af-ic">{{ $afContactIcons[$loop->index % 4] }}</div>
                        <h3>{{ $afCard['title'] ?? '' }}</h3>
                        <p>
                            @if($afText !== '' && str_contains($afText, '@'))
                            <a href="mailto:{{ $afText }}">{{ $afText }}</a>
                            @elseif($afText !== '' && preg_match('/^\+?[0-9][0-9\s()-]{6,}$/', $afText))
                            <a href="tel:{{ preg_replace('/[^0-9+]/', '', $afText) }}">{{ $afText }}</a>
                            @elseif($afText !== '' && str_contains($afText, '.'))
                            <a href="https://{{ ltrim($afText, '/') }}" target="_blank" rel="noopener">{{ $afText }}</a>
                            @else
                            {{ $afText }}
                            @endif
                        </p>
                    </div>
                    @endforeach
                </div>
            </div>
        </section>
    </main>

    <x-Footer />

    @section('extracss')
    <style>
        /* The mock's typeface (Poppins), loaded only for this page. */
        @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap');

        /* ── Page shell (mock: body/hero/sections) ── */
        .af-hero {
            position: relative;
            background: linear-gradient(135deg, #7a0000, #4d0000);
            color: #fff;
            padding: 64px 0 74px;
            text-align: center;
            overflow: hidden;
            font-family: 'Poppins', system-ui, sans-serif;
        }

        .af-wrap {
            width: min(1180px, 92%);
            margin: auto;
        }

        .af-blob {
            position: absolute;
            border-radius: 50%;
            filter: blur(60px);
            opacity: .5;
        }

        .af-b1 {
            width: 340px;
            height: 340px;
            background: #f59e2c;
            left: -90px;
            top: -60px;
        }

        .af-b2 {
            width: 300px;
            height: 300px;
            background: #4cb54c;
            right: -60px;
            bottom: -60px;
        }

        .af-ribbon {
            position: absolute;
            top: 0;
            right: 8%;
            width: 120px;
            height: 90px;
            transform: skewX(-14deg);
            display: flex;
            gap: 10px;
            border-radius: 0 0 8px 8px;
            overflow: hidden;
        }

        .af-ribbon i {
            flex: 1;
            background: #f59e2c;
        }

        .af-ribbon i + i {
            background: #4cb54c;
        }

        .af-emoji {
            font-size: 44px;
            display: block;
            margin-bottom: 6px;
            position: relative;
        }

        .af-tag {
            display: inline-block;
            padding: 6px 18px;
            border-radius: 30px;
            background: rgba(255, 255, 255, .14);
            border: 1px solid rgba(255, 255, 255, .3);
            font-size: 12px;
            letter-spacing: 2px;
            text-transform: uppercase;
            position: relative;
        }

        .af-hero h1 {
            font-size: clamp(30px, 6vw, 56px);
            font-weight: 800;
            line-height: 1.1;
            margin: 16px 0 12px;
            position: relative;
        }

        .af-hero h1 span {
            background: linear-gradient(90deg, #f59e2c, #ffd98a);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
        }

        .af-hero p {
            max-width: 740px;
            margin: 0 auto 26px;
            color: #f3dede;
            position: relative;
            font-size: 15.5px;
        }

        .af-acts {
            display: flex;
            gap: 12px;
            justify-content: center;
            flex-wrap: wrap;
            position: relative;
        }

        .af-motto {
            display: flex;
            gap: 10px;
            justify-content: center;
            flex-wrap: wrap;
            margin-top: 26px;
            position: relative;
        }

        .af-motto span {
            padding: 6px 20px;
            border-radius: 30px;
            background: rgba(255, 255, 255, .12);
            border: 1px solid rgba(255, 255, 255, .28);
            font-size: 13.5px;
            font-weight: 600;
        }

        .af-s {
            padding: 56px 0;
            font-family: 'Poppins', system-ui, sans-serif;
        }

        .af-alt {
            background: linear-gradient(180deg, #fff8e8, #fffdee);
        }

        .af-eyebrow {
            display: inline-block;
            font-size: 12.5px;
            font-weight: 700;
            letter-spacing: 2px;
            text-transform: uppercase;
            color: #f59e2c;
            margin-bottom: 6px;
        }

        .af-t {
            font-size: clamp(25px, 3.4vw, 36px);
            color: #7a0000;
            line-height: 1.2;
            margin-bottom: 10px;
            font-weight: 700;
        }

        .af-lead {
            color: #6f5f5f;
            max-width: 780px;
        }

        .af-center {
            text-align: center;
        }

        .af-center .af-lead {
            margin: auto;
        }

        /* ── Buttons ── */
        .af-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            padding: 14px 28px;
            border-radius: 30px;
            font-family: 'Poppins', system-ui, sans-serif;
            font-weight: 600;
            font-size: 14.5px;
            border: 2px solid transparent;
            cursor: pointer;
            transition: .3s;
            text-decoration: none;
        }

        .af-btn-p {
            background: #f59e2c;
            color: #4d0000;
        }

        .af-btn-g {
            color: #fff;
            border-color: rgba(255, 255, 255, .5);
        }

        .af-btn-m {
            background: linear-gradient(135deg, #7a0000, #b01515);
            color: #fff;
        }

        .af-btn-o {
            background: #fff;
            border-color: #7a0000;
            color: #7a0000;
        }

        .af-btn-o:hover {
            background: #7a0000;
            color: #fff;
        }

        .af-btn:focus-visible,
        .af-tabs a:focus-visible,
        .af-upl:focus-within {
            outline: 3px solid #f59e2c;
            outline-offset: 2px;
        }

        /* ── Cards / grids ── */
        .af-grid {
            display: grid;
            gap: 20px;
        }

        .af-g3 {
            grid-template-columns: repeat(3, 1fr);
        }

        .af-g4 {
            grid-template-columns: repeat(4, 1fr);
        }

        .af-card {
            background: #fff;
            border-radius: 22px;
            padding: 24px;
            box-shadow: 0 8px 26px rgba(122, 0, 0, .08);
        }

        .af-card h3 {
            color: #7a0000;
            font-size: 18px;
            line-height: 1.3;
            margin-bottom: 6px;
        }

        .af-card p {
            color: #6f5f5f;
            font-size: 14px;
            margin: 0;
        }

        .af-card a {
            color: #7a0000;
            text-decoration: none;
        }

        .af-ico,
        .af-ic {
            width: 46px;
            height: 46px;
            border-radius: 14px;
            display: grid;
            place-items: center;
            font-size: 20px;
            background: linear-gradient(135deg, #fff3dc, #ffe1ad);
            margin-bottom: 12px;
        }

        .af-ic {
            background: linear-gradient(135deg, #7a0000, #b01515);
        }

        .af-bnote {
            font-size: 13px;
            color: #6f5f5f;
            background: #fff8ec;
            border-left: 4px solid #f59e2c;
            padding: 10px 14px;
            border-radius: 8px;
        }

        .af-split {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 34px;
            align-items: start;
        }

        .af-split > * {
            min-width: 0;
        }

        .af-chk li {
            position: relative;
            padding: 6px 0 6px 28px;
            font-size: 14px;
            border-bottom: 1px dashed #f0e3cf;
        }

        .af-chk li:last-child {
            border: 0;
        }

        .af-chk li::before {
            content: "";
            position: absolute;
            left: 0;
            top: 10px;
            width: 17px;
            height: 17px;
            border-radius: 50%;
            background: #4cb54c url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24'%3E%3Cpath d='M5 13l4 4L19 7' fill='none' stroke='white' stroke-width='3.5'/%3E%3C/svg%3E") center/11px no-repeat;
        }

        /* ── Procedure timeline (mock: .tl / .ts) ── */
        .af-tl {
            position: relative;
            max-width: 820px;
            margin: 30px auto 0;
            padding-left: 34px;
            counter-reset: aft;
        }

        .af-tl::before {
            content: "";
            position: absolute;
            left: 15px;
            top: 6px;
            bottom: 6px;
            width: 3px;
            background: linear-gradient(#f59e2c, #4cb54c);
        }

        .af-ts {
            position: relative;
            background: #fff;
            border-radius: 18px;
            padding: 16px 22px;
            margin-bottom: 14px;
            box-shadow: 0 6px 20px rgba(122, 0, 0, .07);
            counter-increment: aft;
        }

        .af-ts::before {
            content: counter(aft);
            position: absolute;
            left: -34px;
            top: 14px;
            width: 32px;
            height: 32px;
            border-radius: 50%;
            background: linear-gradient(135deg, #7a0000, #b01515);
            color: #fff;
            display: grid;
            place-items: center;
            font-weight: 700;
            font-size: 14px;
            border: 3px solid #fffdee;
        }

        .af-ts b {
            color: #7a0000;
            font-size: 15px;
        }

        .af-ts p {
            font-size: 13.8px;
            color: #6f5f5f;
            margin: 0;
        }

        /* ── Form shell (mock: .shell / .side / .formcard) ── */
        .af-shell {
            display: grid;
            grid-template-columns: 270px 1fr;
            gap: 28px;
            align-items: start;
        }

        .af-side {
            position: sticky;
            top: 18px;
            background: #fff;
            border-radius: 22px;
            padding: 22px 18px;
            box-shadow: 0 16px 44px rgba(122, 0, 0, .12);
        }

        .af-side h4 {
            color: #7a0000;
            font-size: 15px;
            margin-bottom: 12px;
        }

        .af-pbar {
            height: 8px;
            background: #f0e3cf;
            border-radius: 8px;
            overflow: hidden;
            margin-bottom: 6px;
        }

        .af-pbar i {
            display: block;
            height: 100%;
            width: 0;
            background: linear-gradient(90deg, #f59e2c, #4cb54c);
            transition: .4s;
        }

        .af-pct {
            font-size: 12px;
            color: #6f5f5f;
            margin-bottom: 14px;
        }

        .af-sl li {
            display: flex;
            gap: 10px;
            align-items: center;
            padding: 7px 8px;
            border-radius: 12px;
            font-size: 13px;
            color: #6f5f5f;
        }

        .af-sl li b {
            flex: none;
            width: 24px;
            height: 24px;
            border-radius: 50%;
            display: grid;
            place-items: center;
            background: #f0e3cf;
            font-size: 11.5px;
            color: #7a0000;
        }

        .af-sl li.on {
            background: #fff3dc;
            color: #7a0000;
            font-weight: 600;
        }

        .af-sl li.on b {
            background: #7a0000;
            color: #fff;
        }

        .af-sl li.done b {
            background: #4cb54c;
            color: #fff;
        }

        .af-formcard {
            background: #fff;
            border-radius: 28px;
            box-shadow: 0 16px 44px rgba(122, 0, 0, .12);
            padding: 34px;
            position: relative;
            overflow: hidden;
        }

        .af-formcard::before {
            content: "";
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 6px;
            background: linear-gradient(90deg, #7a0000, #f59e2c, #4cb54c);
        }

        .af-step {
            display: none;
        }

        .af-step.on {
            display: block;
        }

        .af-step h3 {
            color: #7a0000;
            font-size: 23px;
            font-weight: 700;
        }

        .af-step .af-sub {
            color: #6f5f5f;
            font-size: 14px;
            margin: 2px 0 20px;
        }

        .af-fgrid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 4px 18px;
        }

        .af-full {
            grid-column: 1 / -1;
        }

        .af-sec {
            grid-column: 1 / -1;
            margin: 8px 0 12px;
            padding: 8px 14px;
            background: linear-gradient(90deg, #fff3dc, transparent);
            border-left: 4px solid #f59e2c;
            border-radius: 6px;
            font-weight: 700;
            color: #7a0000;
            font-size: 14px;
        }

        .af-fld {
            margin-bottom: 16px;
            min-width: 0;
        }

        .af-lb {
            display: block;
            font-size: 13.5px;
            font-weight: 600;
            margin-bottom: 6px;
            color: #2a1d1d;
        }

        .af-rq {
            color: #d33;
        }

        .af-hint {
            font-weight: 400;
            color: #6f5f5f;
            font-size: 12px;
            display: block;
        }

        .af-fld input[type=text],
        .af-fld input[type=email],
        .af-fld input[type=tel],
        .af-fld input[type=date],
        .af-fld input[type=number],
        .af-fld select,
        .af-fld textarea {
            width: 100%;
            padding: 12px 14px;
            border: 1.5px solid #f0e3cf;
            border-radius: 12px;
            font-family: 'Poppins', system-ui, sans-serif;
            font-size: 14.5px;
            background: #fffdf8;
            outline: none;
            color: #2a1d1d;
            transition: .25s;
        }

        .af-fld textarea {
            min-height: 104px;
            resize: vertical;
        }

        .af-fld input:focus,
        .af-fld select:focus,
        .af-fld textarea:focus {
            border-color: #f59e2c;
            box-shadow: 0 0 0 4px rgba(245, 158, 44, .18);
            background: #fff;
        }

        .af-opts {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
        }

        .af-opt {
            position: relative;
        }

        .af-opt input {
            position: absolute;
            opacity: 0;
            inset: 0;
            width: 100%;
            height: 100%;
            cursor: pointer;
        }

        .af-opt span {
            display: block;
            padding: 8px 16px;
            border: 1.5px solid #f0e3cf;
            border-radius: 30px;
            font-size: 13.5px;
            background: #fffdf8;
            color: #6f5f5f;
        }

        .af-opt input:checked + span {
            background: #7a0000;
            border-color: #7a0000;
            color: #fff;
        }

        /* ── Uploads (mock: .upl / .fl) ── */
        .af-upl {
            display: block;
            border: 2px dashed #f59e2c;
            background: #fffaf1;
            border-radius: 14px;
            padding: 16px;
            text-align: center;
            font-size: 13px;
            color: #6f5f5f;
            cursor: pointer;
            transition: .25s;
        }

        .af-upl:hover,
        .af-upl.over {
            background: #fff3dc;
        }

        .af-upl b {
            color: #7a0000;
        }

        .af-upl input {
            display: none;
        }

        .af-upl img {
            display: block;
            margin: 8px auto 0;
            width: 74px;
            height: 90px;
            object-fit: cover;
            border-radius: 10px;
            border: 2px solid #f59e2c;
        }

        .af-fl {
            margin-top: 8px;
            display: flex;
            flex-direction: column;
            gap: 6px;
            text-align: left;
        }

        .af-fl span {
            display: flex;
            justify-content: space-between;
            gap: 8px;
            background: #fff;
            border: 1px solid #f0e3cf;
            border-radius: 10px;
            padding: 5px 12px;
            font-size: 12.5px;
            color: #2f7d32;
            font-weight: 600;
            word-break: break-all;
        }

        .af-fl button {
            border: 0;
            background: none;
            color: #d33;
            font-weight: 700;
            cursor: pointer;
        }

        /* ── Consent + errors ── */
        .af-cons {
            display: flex;
            gap: 12px;
            align-items: flex-start;
            background: #fffaf1;
            border: 1.5px solid #f0e3cf;
            border-radius: 14px;
            padding: 14px 16px;
            font-size: 13.5px;
            cursor: pointer;
            font-weight: 400;
            margin-bottom: 0;
        }

        .af-cons input {
            flex: none;
            width: 20px;
            height: 20px;
            margin-top: 3px;
            accent-color: #7a0000;
        }

        .af-fld.err input:not([type=checkbox]):not([type=radio]),
        .af-fld.err select,
        .af-fld.err textarea {
            border-color: #d33;
        }

        .af-fld.err .af-upl,
        .af-fld.err .af-cons {
            border-color: #d33;
        }

        .af-em {
            display: none;
            color: #d33;
            font-size: 12px;
            margin-top: 4px;
        }

        .af-fld.err .af-em {
            display: block;
        }

        .af-cond {
            display: none;
        }

        .af-cond.show {
            display: block;
        }

        .af-formnav {
            display: flex;
            justify-content: space-between;
            gap: 12px;
            margin-top: 26px;
            padding-top: 20px;
            border-top: 1px dashed #f0e3cf;
        }

        .af-review {
            background: #fff8ec;
            border: 2px solid #f59e2c;
            border-radius: 16px;
            padding: 16px 18px;
            font-size: 13.5px;
            margin: 6px 0 10px;
        }

        /* ── Infrastructure table + repeaters ── */
        .af-tw {
            overflow-x: auto;
            border: 1.5px solid #f0e3cf;
            border-radius: 14px;
        }

        .af-it {
            width: 100%;
            border-collapse: collapse;
            font-size: 14px;
        }

        .af-it th,
        .af-it td {
            border: 1px solid #f0e3cf;
            padding: 8px 10px;
            text-align: center;
        }

        .af-it thead th {
            background: linear-gradient(90deg, #fff3dc, #fffaf1);
            color: #7a0000;
            font-size: 13px;
        }

        .af-it tbody th {
            text-align: left;
            color: #7a0000;
            font-weight: 600;
            background: #fffaf1;
            white-space: nowrap;
        }

        .af-it input {
            width: 100%;
            min-width: 80px;
            padding: 8px 10px;
            border: 1.5px solid #f0e3cf;
            border-radius: 10px;
            font-family: 'Poppins', system-ui, sans-serif;
            font-size: 14px;
            text-align: center;
            background: #fffdf8;
            outline: none;
        }

        .af-rrow {
            position: relative;
            border: 1.5px solid #f0e3cf;
            border-radius: 16px;
            padding: 14px;
            margin-bottom: 12px;
            background: #fffaf1;
        }

        .af-rg {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 10px;
        }

        .af-rg input,
        .af-rg select {
            width: 100%;
            padding: 11px 12px;
            border: 1.5px solid #f0e3cf;
            border-radius: 12px;
            font-family: 'Poppins', system-ui, sans-serif;
            font-size: 14px;
            background: #fff;
            outline: none;
            color: #2a1d1d;
        }

        .af-rm {
            position: absolute;
            top: -10px;
            right: -6px;
            width: 26px;
            height: 26px;
            border-radius: 50%;
            border: 0;
            background: #d33;
            color: #fff;
            cursor: pointer;
            font-weight: 700;
        }

        /* ── Success ── */
        .af-ok {
            display: none;
            text-align: center;
            padding: 20px 8px;
        }

        .af-ok .af-tick {
            width: 92px;
            height: 92px;
            border-radius: 50%;
            background: #4cb54c;
            margin: 0 auto 16px;
            display: grid;
            place-items: center;
        }

        .af-ok svg {
            width: 48px;
            height: 48px;
            stroke: #fff;
            fill: none;
            stroke-width: 3.5;
        }

        .af-ok h3 {
            color: #7a0000;
            font-size: 28px;
            font-weight: 700;
        }

        .af-ok p {
            color: #6f5f5f;
            max-width: 560px;
            margin: 8px auto;
        }

        .af-ref {
            display: inline-block;
            margin: 12px 0;
            padding: 12px 28px;
            border: 2px dashed #f59e2c;
            border-radius: 16px;
            background: #fff8ec;
            font-size: 14px;
        }

        .af-ref b {
            color: #7a0000;
            font-size: 20px;
            letter-spacing: 1px;
            display: block;
        }

        /* ── CTA + contact ── */
        .af-cta {
            background: linear-gradient(120deg, #7a0000, #4d0000);
            color: #fff;
            border-radius: 30px;
            padding: 54px 30px;
            text-align: center;
            position: relative;
            overflow: hidden;
        }

        .af-cta::after {
            content: "";
            position: absolute;
            right: -60px;
            top: -60px;
            width: 240px;
            height: 240px;
            border-radius: 50%;
            background: #f59e2c;
            opacity: .25;
        }

        .af-cta p {
            color: #f3dede;
            margin: 8px 0 22px;
            position: relative;
        }

        .af-slogan {
            font-size: clamp(20px, 3vw, 30px);
            font-weight: 700;
            line-height: 1.5;
            position: relative;
            margin: 14px auto 8px;
        }

        /* ── Mock parity: the exact sizing, motion and flourishes of the
              original design (hero height + wave, big heading, lift on hover,
              fee/document/contact icons, the three-colour slogan). ── */
        .af-main {
            background: #fffdee;
            color: #2a1d1d;
            font-family: 'Poppins', system-ui, sans-serif;
            font-size: 16px;
            line-height: 1.65;
        }

        .af-tag {
            font-size: 13px;
        }

        .af-hero p {
            font-size: 16px;
        }

        .af-bnote {
            padding: 9px 14px;
        }

        .af-ic {
            width: 48px;
            height: 48px;
            border-radius: 14px;
            margin-bottom: 12px;
        }

        /* The site header is fixed, so the hero has to clear it: --af-header is
           measured from the real header at runtime (see the script below) and
           falls back to its desktop height. */
        .af-hero {
            padding: calc(var(--af-header, 318px) + 48px) 0 118px;
            overflow: hidden;
        }

        .af-hero h1 {
            font-size: clamp(34px, 6vw, 62px);
            font-weight: 800;
        }

        .af-emoji {
            font-size: 50px;
            animation: af-bob 3s ease-in-out infinite;
            filter: drop-shadow(0 8px 14px rgba(0, 0, 0, .35));
        }

        .af-blob {
            animation: af-float 12s ease-in-out infinite;
        }

        .af-b2 {
            animation-delay: -5s;
        }

        .af-motto span {
            animation: af-glow 6s infinite;
        }

        .af-motto span:nth-child(2) {
            animation-delay: 1.5s;
        }

        .af-motto span:nth-child(3) {
            animation-delay: 3s;
        }

        .af-wave {
            position: absolute;
            bottom: -1px;
            left: 0;
            width: 100%;
            height: 70px;
        }

        @keyframes af-float {
            50% {
                transform: translate(30px, 40px) scale(1.12);
            }
        }

        @keyframes af-bob {
            50% {
                transform: translateY(-8px) rotate(-4deg);
            }
        }

        @keyframes af-glow {
            50% {
                background: rgba(245, 158, 44, .35);
            }
        }

        /* Buttons — same hover behaviour as the mock. */
        .af-btn-p:hover {
            background: #fff;
            transform: translateY(-3px);
            box-shadow: 0 12px 26px rgba(0, 0, 0, .25);
        }

        .af-btn-g:hover {
            background: #fff;
            color: #7a0000;
        }

        .af-btn-m:hover {
            transform: translateY(-3px);
            box-shadow: 0 12px 26px rgba(122, 0, 0, .3);
        }

        /* Cards lift, and the icon tiles turn to the orange gradient. */
        .af-card {
            transition: .3s;
        }

        .af-card:hover {
            transform: translateY(-6px);
            box-shadow: 0 16px 44px rgba(122, 0, 0, .12);
        }

        .af-ico,
        .af-ic {
            width: 54px;
            height: 54px;
            border-radius: 16px;
            font-size: 26px;
            transition: .4s;
        }

        .af-ic {
            font-size: 20px;
        }

        .af-card:hover .af-ico {
            transform: rotate(-8deg) scale(1.1);
            background: linear-gradient(135deg, #f59e2c, #ffbf5e);
        }

        /* Fee cards (mock: .card.hl / .e). */
        .af-hl {
            padding: 18px 12px !important;
            text-align: center;
        }

        .af-hl-e {
            font-size: 36px;
            display: block;
            margin-bottom: 6px;
        }

        .af-hl h3 {
            font-size: 14px;
        }

        .af-hl-amount {
            color: #2f7d32;
            font-size: 20px;
        }

        .af-hl-words {
            font-size: 11.5px;
        }

        /* Timeline cards nudge right on hover (mock: .ts:hover). */
        .af-ts {
            transition: .3s;
        }

        .af-ts:hover {
            transform: translateX(8px);
        }

        /* Form card padding + step numbers, exactly as the mock. */
        .af-formcard {
            padding: 38px;
            box-shadow: 0 16px 44px rgba(122, 0, 0, .12);
        }

        .af-sl li b {
            width: 24px;
            height: 24px;
            font-size: 11.5px;
        }

        .af-opt input:checked + span {
            transform: scale(1.03);
        }

        .af-upl {
            transition: .25s;
        }

        /* The three-colour slogan lines (mock: .slogan span). */
        .af-slogan span {
            display: block;
            color: #f59e2c;
        }

        .af-slogan span:nth-child(2) {
            color: #ffd98a;
        }

        .af-slogan span:nth-child(3) {
            color: #fff;
        }

        /* Contact cards (mock: .ct .ic). */
        .af-ct p a:hover {
            color: #7a0000;
        }

        @media (max-width: 1000px) {
            .af-shell {
                grid-template-columns: 1fr;
            }

            .af-side {
                position: static;
            }

            .af-sl {
                display: none;
            }

            .af-g3,
            .af-g4 {
                grid-template-columns: repeat(2, 1fr);
            }

            .af-split {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 640px) {
            .af-s {
                padding: 44px 0;
            }

            .af-g3,
            .af-g4,
            .af-fgrid,
            .af-rg {
                grid-template-columns: 1fr;
            }

            .af-ribbon {
                display: none;
            }

            .af-formcard {
                padding: 26px 18px;
            }

            .af-formnav .af-btn {
                flex: 1;
                padding: 13px 10px;
            }

            .af-it thead {
                display: none;
            }

            .af-it,
            .af-it tbody,
            .af-it tr,
            .af-it th,
            .af-it td {
                display: block;
                width: 100%;
            }

            .af-it tr {
                padding: 10px;
                border-bottom: 3px solid #f0e3cf;
            }

            .af-it tbody th {
                border: 0;
                background: none;
                font-size: 15px;
            }

            .af-it td {
                border: 0;
                display: flex;
                align-items: center;
                justify-content: space-between;
                gap: 10px;
                text-align: left;
            }

            .af-it td::before {
                content: attr(data-l);
                font-size: 12.5px;
                color: #6f5f5f;
            }

            .af-it input {
                max-width: 140px;
            }
        }

        @media (prefers-reduced-motion: reduce) {
            .af-btn,
            .af-upl,
            .af-pbar i {
                transition: none;
            }
        }
    </style>
    @endsection

    @section('extrajs')
    <script>
        (function () {
            /* Clear the site's fixed header (notification bar + top bar +
               menu) by publishing its real height to the hero. */
            function sizeHeader() {
                var header = document.querySelector('header.fixed-top');
                if (header) {
                    document.documentElement.style.setProperty('--af-header', header.offsetHeight + 'px');
                }
            }
            sizeHeader();
            window.addEventListener('resize', sizeHeader);

            var form = document.getElementById('af-form');
            if (!form) return;

            var steps = Array.prototype.slice.call(form.querySelectorAll('.af-step'));
            var sideItems = Array.prototype.slice.call(document.querySelectorAll('#af-sl li'));
            var back = document.getElementById('af-back');
            var next = document.getElementById('af-next');
            var ok = document.getElementById('af-ok');
            var bar = document.getElementById('af-pb');
            var pct = document.getElementById('af-pct');
            var current = 0;
            var done = {};

            /* ── conditional fields ("Internet Speed" only when internet = Yes) ── */
            function showConditionals() {
                form.querySelectorAll('.af-cond[data-s]').forEach(function (wrap) {
                    var parts = wrap.getAttribute('data-s').split('=');
                    var checked = form.querySelector('input[name="' + parts[0] + '"]:checked');
                    wrap.classList.toggle('show', !!checked && checked.value === parts[1]);
                });
            }

            /* size cap (KB) per file type — mirrors AffiliationApplication::MAX_KB */
            var SIZE_KB = { jpg: 100, jpeg: 100, pdf: 300 };
            var SIZE_KB_DEFAULT = 300;

            function sizeKb(name) {
                var ext = (name.split('.').pop() || '').toLowerCase();
                return SIZE_KB[ext] || SIZE_KB_DEFAULT;
            }

            function sizeLabel(kb) {
                return kb % 1024 === 0 ? (kb / 1024) + ' MB' : kb + ' KB';
            }

            /* ── validation for one field wrapper ── */
            function checkField(wrap) {
                if (wrap.classList.contains('af-cond') && !wrap.classList.contains('show')) return true;

                var type = wrap.getAttribute('data-t');
                var required = wrap.getAttribute('data-r') === '1';
                var error = wrap.querySelector('.af-em');
                var valid = true;
                var message = 'This field is required';

                /* r_if: required only while another field holds a value */
                var rqIf = wrap.getAttribute('data-rqif');
                if (rqIf) {
                    var gate = form.querySelector('[name="' + rqIf + '"]');
                    if (gate && gate.value && gate.value.trim()) {
                        required = true;
                        if (wrap.getAttribute('data-rmsg')) message = wrap.getAttribute('data-rmsg');
                    }
                }

                if (type === 'rep') {
                    var names = Array.prototype.slice.call(wrap.querySelectorAll('.af-rrow input, .af-rrow select'))
                        .filter(function (el) { return el.name.indexOf('[name]') !== -1; })
                        .map(function (el) { return el.value.trim(); })
                        .filter(Boolean);
                    valid = !required || names.length > 0;
                    if (!valid) message = 'Add at least one entry (name) is required';
                } else if (type === 'consent') {
                    var box = wrap.querySelector('input[type=checkbox]');
                    valid = !required || (box && box.checked);
                    if (!valid) message = 'Please tick this declaration';
                } else if (type === 'radio') {
                    valid = !required || !!wrap.querySelector('input[type=radio]:checked');
                } else if (type === 'file') {
                    var fileInput = wrap.querySelector('input[type=file]');
                    var files = fileInput && fileInput.files ? Array.prototype.slice.call(fileInput.files) : [];
                    valid = !required || files.length > 0;
                    files.forEach(function (f) {
                        var limit = sizeKb(f.name);
                        if (f.size > limit * 1024) {
                            valid = false;
                            message = f.name + ' is ' + Math.round(f.size / 1024) + ' KB — ' +
                                (f.name.split('.').pop() || '').toUpperCase() + ' must be ' + sizeLabel(limit) + ' or smaller';
                        }
                    });
                } else {
                    var input = wrap.querySelector('input, select, textarea');
                    var value = input ? input.value.trim() : '';
                    valid = !required || value !== '';
                    if (valid && value !== '' && input.type === 'email' && !/^[^@\s]+@[^@\s]+\.[^@\s]+$/.test(value)) {
                        valid = false;
                        message = 'Enter a valid email address';
                    }
                }

                wrap.classList.toggle('err', !valid);
                if (error) error.textContent = message;
                return valid;
            }

            function checkStep(index) {
                var fields = Array.prototype.slice.call(steps[index].querySelectorAll('.af-fld'));
                var firstBad = null;
                var valid = true;
                fields.forEach(function (wrap) {
                    if (!checkField(wrap)) {
                        valid = false;
                        firstBad = firstBad || wrap;
                    }
                });
                if (firstBad) firstBad.scrollIntoView({ behavior: 'smooth', block: 'center' });
                return valid;
            }

            /* ── review box on the last step ── */
            function review() {
                var box = document.getElementById('af-review');
                if (!box) return;
                var labels = {};
                form.querySelectorAll('.af-fld[data-k]').forEach(function (wrap) {
                    var label = wrap.querySelector('.af-lb');
                    if (label) labels[wrap.getAttribute('data-k')] = label.textContent.replace(/\*/g, '').trim();
                });

                var rows = '';
                form.querySelectorAll('input, select, textarea').forEach(function (el) {
                    if (!el.name || el.type === 'file' || el.type === 'hidden' || el.name.indexOf('dc') === 0) return;
                    if (el.name.indexOf('st[') === 0 || el.name.indexOf('gb[') === 0 || el.name.indexOf('inf_') === 0) return;
                    if (el.type === 'checkbox' && !el.checked) return;
                    if (el.type === 'radio' && !el.checked) return;
                    if (!el.value || !el.value.trim()) return;
                    var key = el.name.replace(/\[\]$/, '');
                    rows += '<div style="display:flex;gap:10px;padding:4px 0;border-bottom:1px dashed #f0e3cf;flex-wrap:wrap">' +
                        '<b style="min-width:180px;color:#7a0000">' + (labels[key] || key) + '</b>' +
                        '<span style="word-break:break-word">' + el.value.replace(/[&<>]/g, function (c) {
                            return { '&': '&amp;', '<': '&lt;', '>': '&gt;' }[c];
                        }) + '</span></div>';
                });

                box.innerHTML = '<b style="color:#7a0000">Please review your application before submitting</b>' +
                    '<div style="max-height:260px;overflow:auto;margin-top:8px">' + (rows || 'Review your answers in the previous steps.') + '</div>';
            }

            /* ── step navigation ── */
            function go(index) {
                current = Math.max(0, Math.min(steps.length - 1, index));
                steps.forEach(function (step, i) { step.classList.toggle('on', i === current); });
                sideItems.forEach(function (li, i) {
                    li.classList.toggle('on', i === current);
                    li.classList.toggle('done', !!done[i] && i !== current);
                });
                var percent = Math.round(Object.keys(done).length / steps.length * 100);
                if (bar) bar.style.width = percent + '%';
                if (pct) pct.textContent = 'Step ' + (current + 1) + ' of ' + steps.length + ' · ' + percent + '% complete';
                if (back) back.style.visibility = current ? 'visible' : 'hidden';
                if (next) next.textContent = current === steps.length - 1 ? 'SUBMIT AFFILIATION APPLICATION' : 'Next →';
                if (current === steps.length - 1) review();
                showConditionals();
            }

            /* ── repeaters ── */
            function reindex(rep) {
                var wrap = form.querySelector('.af-rep[data-k="' + rep + '"]');
                if (!wrap) return;
                wrap.querySelectorAll('.af-rrow').forEach(function (row, i) {
                    row.querySelectorAll('input, select').forEach(function (el) {
                        el.name = el.name.replace(/^[a-z]+\[\d+\]/, rep + '[' + i + ']');
                    });
                });
            }

            form.addEventListener('click', function (event) {
                var add = event.target.closest('.af-add-row');
                if (add) {
                    var rep = add.getAttribute('data-rep');
                    var wrap = form.querySelector('.af-rep[data-k="' + rep + '"]');
                    var template = wrap.querySelector('.af-row-template');
                    var holder = wrap.querySelector('.af-reps');
                    holder.insertAdjacentHTML('beforeend', template.innerHTML.trim());
                    reindex(rep);
                    var last = holder.lastElementChild.querySelector('input');
                    if (last) last.focus();
                    return;
                }

                var remove = event.target.closest('.af-rm');
                if (remove) {
                    var row = remove.closest('.af-rrow');
                    var repWrap = remove.closest('.af-rep');
                    row.remove();
                    reindex(repWrap.getAttribute('data-k'));
                    return;
                }

                var rmFile = event.target.closest('.af-fl button');
                if (rmFile) {
                    var field = rmFile.closest('.af-fld');
                    var input = field.querySelector('input[type=file]');
                    var index = parseInt(rmFile.getAttribute('data-i'), 10);
                    var transfer = new DataTransfer();
                    Array.prototype.slice.call(input.files).forEach(function (file, i) {
                        if (i !== index) transfer.items.add(file);
                    });
                    input.files = transfer.files;
                    listFiles(field.querySelector('.af-upl'));
                }
            });

            /* ── file list + photo preview + drag & drop ── */
            function listFiles(upl) {
                if (!upl) return;
                var input = upl.querySelector('input[type=file]');
                var field = upl.closest('.af-fld');
                var box = field.querySelector('.af-fl');
                var files = Array.prototype.slice.call(input.files || []);
                if (box) {
                    box.innerHTML = files.map(function (file, i) {
                        return '<span>' + file.name + ' (' + Math.round(file.size / 1024) + ' KB)' +
                            '<button type="button" data-i="' + i + '" aria-label="Remove">✕</button></span>';
                    }).join('');
                }
                var old = upl.querySelector('img');
                if (old) old.remove();
                if (input.getAttribute('data-img') && files[0] && files[0].type.indexOf('image/') === 0) {
                    var img = new Image();
                    img.src = URL.createObjectURL(files[0]);
                    img.alt = 'Selected photo';
                    upl.appendChild(img);
                }
                field.classList.remove('err');
            }

            form.addEventListener('change', function (event) {
                var upl = event.target.closest('.af-upl');
                if (upl) listFiles(upl);
                showConditionals();
            });

            ['dragover', 'dragleave', 'drop'].forEach(function (name) {
                form.addEventListener(name, function (event) {
                    var upl = event.target.closest('.af-upl');
                    if (!upl) return;
                    event.preventDefault();
                    upl.classList.toggle('over', name === 'dragover');
                    if (name === 'drop') {
                        var input = upl.querySelector('input[type=file]');
                        input.files = event.dataTransfer.files;
                        listFiles(upl);
                    }
                });
            });

            /* upper-case fields (block letters as the form asks) */
            form.addEventListener('input', function (event) {
                if (!event.target.getAttribute('data-uc')) return;
                var position = event.target.selectionStart;
                event.target.value = event.target.value.toUpperCase();
                try { event.target.setSelectionRange(position, position); } catch (e) {}
            });

            /* clear the error as soon as the field is touched */
            form.addEventListener('input', function (event) {
                var field = event.target.closest('.af-fld');
                if (field) field.classList.remove('err');
            });

            if (back) back.addEventListener('click', function () { go(current - 1); });

            if (next) {
                next.addEventListener('click', function () {
                    if (!checkStep(current)) return;
                    done[current] = true;

                    if (current !== steps.length - 1) {
                        go(current + 1);
                        return;
                    }

                    submit();
                });
            }

            sideItems.forEach(function (li) {
                li.addEventListener('click', function () {
                    var index = parseInt(li.getAttribute('data-i'), 10);
                    if (index <= current || done[index - 1]) go(index);
                });
            });

            /* ── submit ── */
            function submit() {
                var data = new FormData(form);
                next.disabled = true;
                next.textContent = 'Submitting…';

                fetch('{{ route("save-affiliation-application") }}', {
                    method: 'POST',
                    body: data,
                    headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' }
                }).then(function (response) {
                    return response.json().then(function (body) {
                        return { ok: response.ok, body: body };
                    });
                }).then(function (result) {
                    if (result.ok && result.body.reference) {
                        try { localStorage.removeItem(draftKey); } catch (e) {}
                        document.getElementById('af-ref').textContent = result.body.reference;
                        if (result.body.acknowledgement_url) {
                            document.getElementById('af-ack').href = result.body.acknowledgement_url;
                        }
                        form.style.display = 'none';
                        if (ok) ok.style.display = 'block';
                        if (bar) bar.style.width = '100%';
                        if (pct) pct.textContent = 'Submitted ✓';
                        document.querySelector('.af-formcard').scrollIntoView({ behavior: 'smooth' });
                        return;
                    }

                    showErrors(result.body.errors || {});
                    next.disabled = false;
                    next.textContent = 'SUBMIT AFFILIATION APPLICATION';
                }).catch(function () {
                    alert('Submission failed. Please check your connection and try again.');
                    next.disabled = false;
                    next.textContent = 'SUBMIT AFFILIATION APPLICATION';
                });
            }

            /* Server-side errors: highlight the field and jump to its step. */
            function showErrors(errors) {
                var firstStep = null;
                Object.keys(errors).forEach(function (key) {
                    var base = key.split('.')[0];
                    var field = form.querySelector('.af-fld[data-k="' + base + '"]') ||
                        form.querySelector('[name="' + base + '[]"]')?.closest('.af-fld');
                    if (!field) return;
                    field.classList.add('err');
                    var message = field.querySelector('.af-em');
                    if (message) message.textContent = errors[key][0];
                    var step = field.closest('.af-step');
                    if (step && firstStep === null) firstStep = parseInt(step.getAttribute('data-i'), 10);
                });

                if (firstStep !== null) go(firstStep);
                var firstError = form.querySelector('.af-fld.err');
                if (firstError) firstError.scrollIntoView({ behavior: 'smooth', block: 'center' });
            }

            /* ── draft on this device (files and sensitive fields excluded, as the page says) ── */
            var draftKey = 'gahsc_affiliation_draft';
            var draftSkip = ['dob', 'religion'];
            var draftTimer;

            function draftData() {
                var data = {};
                form.querySelectorAll('input, select, textarea').forEach(function (el) {
                    if (!el.name || el.type === 'file' || draftSkip.indexOf(el.name) !== -1) return;
                    if (el.type === 'checkbox') {
                        if (el.checked) data[el.name] = true;
                        return;
                    }
                    if (el.type === 'radio') {
                        if (el.checked) data[el.name] = el.value;
                        return;
                    }
                    if (el.value.trim()) data[el.name] = el.value.trim();
                });
                return data;
            }

            function saveDraft() {
                clearTimeout(draftTimer);
                draftTimer = setTimeout(function () {
                    try { localStorage.setItem(draftKey, JSON.stringify(draftData())); } catch (e) {}
                }, 500);
            }

            try {
                var savedDraft = JSON.parse(localStorage.getItem(draftKey) || 'null');
                if (savedDraft) {
                    Object.keys(savedDraft).forEach(function (key) {
                        form.querySelectorAll('[name="' + key + '"]').forEach(function (el) {
                            if (el.type === 'radio') el.checked = el.value === savedDraft[key];
                            else if (el.type === 'checkbox') el.checked = !!savedDraft[key];
                            else el.value = savedDraft[key];
                        });
                    });
                }
            } catch (e) {}

            form.addEventListener('input', saveDraft);
            form.addEventListener('change', saveDraft);

            go(0);
            showConditionals();
        })();
    </script>
    @endsection
</x-DefaultLayout>
