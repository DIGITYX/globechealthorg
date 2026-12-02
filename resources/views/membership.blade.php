<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Membership | {{ org_name('Globe Allied Healthcare Skill Council') }}</title>
<meta name="description" content="Join the {{ org_short('GAHSC') }} membership community: connect, learn, participate, contribute and grow.">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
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

    $involveLinks = [route('become-a-member'), '#', '#', '#', '#opportunities', '#'];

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
  <a class="back" href="{{ url('/') }}">&larr; Back to Home</a>
</div></div>

<header class="hero">
  <div class="blob b1"></div><div class="blob b2"></div><div class="ribbon"><i></i><i></i></div>
  <div class="wrap">
    <span class="tag">{{ $sec('hero', 'subtitle') }}</span>
    <h1>{!! $hl($sec('hero', 'title'), 'Growing Professional') !!}</h1>
    <p>{{ $sec('hero', 'body') }}</p>
    <div class="acts"><a class="btn p" href="{{ route('become-a-member') }}">Apply for Membership</a><a class="btn g" href="#categories">Explore Categories</a></div>
    <div class="vflow">
      @foreach($items('hero_tags') as $tag)
        <span>{{ $tag['title'] }}</span>
        @unless($loop->last)<b>→</b>@endunless
      @endforeach
    </div>
  </div>
  <svg viewBox="0 0 1440 70" preserveAspectRatio="none"><path fill="#fffdee" d="M0 70V35C240 0 480 0 720 26s480 36 720 0v44z"/></svg>
</header>

<nav class="sub" id="sub"><div class="wrap">
  <a href="#overview">Overview</a><a href="#categories">Categories</a><a href="#eligibility">Eligibility</a><a href="#process">How to Apply</a>
  <a href="#engage">Engagement</a><a href="#opportunities">Opportunities</a><a href="#terms">Terms</a><a href="#faq">FAQ</a><a href="#contact">Contact</a>
  <a class="apply" href="{{ route('become-a-member') }}">Apply Now</a>
</div></nav>

<section class="s" id="overview"><div class="wrap">
  <div class="grid g2" style="align-items:center;gap:40px">
    <div class="rv"><span class="eyebrow">{{ $sec('overview', 'subtitle') }}</span><h2 class="t">{{ $sec('overview', 'title') }}</h2>
      @foreach($lines($sec('overview', 'body')) as $paragraph)
        <p class="lead" @if(!$loop->last) style="margin-bottom:12px" @endif>{{ $paragraph }}</p>
      @endforeach
    </div>
    <div class="card rv" style="background:linear-gradient(135deg,var(--maroon),var(--maroon-d));color:#fff;padding:36px">
      <span class="eyebrow">{{ $sec('vision', 'subtitle') }}</span>
      <h3 style="color:#fff;font-size:22px;line-height:1.4;margin-bottom:16px">{{ $sec('vision', 'title') }}</h3>
      <ul class="chips" style="justify-content:flex-start">
        @foreach($items('vision_chips') as $chip)<li style="background:rgba(255,255,255,.14);border-color:rgba(255,255,255,.35);color:#fff">{{ $chip['title'] }}</li>@endforeach
      </ul>
    </div>
  </div>
  <div class="center rv" style="margin-top:60px"><span class="eyebrow">{{ $sec('objectives', 'subtitle') }}</span><h2 class="t">{{ $sec('objectives', 'title') }}</h2></div>
  <div class="grid g2 rv" style="margin-top:18px">
    <div class="card"><ul class="chk">@foreach($items('objectives_left') as $item)<li>{{ $item['title'] }}</li>@endforeach</ul></div>
    <div class="card"><ul class="chk">@foreach($items('objectives_right') as $item)<li>{{ $item['title'] }}</li>@endforeach</ul></div>
  </div>
</div></section>

<section class="s alt"><div class="wrap center">
  <div class="rv"><span class="eyebrow">{{ $sec('who', 'subtitle') }}</span><h2 class="t">{{ $sec('who', 'title') }}</h2>
    <p class="lead">{{ $sec('who', 'body') }}</p></div>
  <ul class="chips rv" style="margin-top:26px">
    @foreach($items('who_chips') as $chip)<li>{{ $chip['title'] }}</li>@endforeach
  </ul>
  <p class="lead" style="margin-top:18px;font-size:14px">Membership eligibility may vary according to the selected membership category.</p>
</div></section>

<section class="s" id="categories"><div class="wrap">
  <div class="center rv"><span class="eyebrow">{{ $sec('categories', 'subtitle') }}</span><h2 class="t">{{ $sec('categories', 'title') }}</h2>
    <p class="lead">{{ $sec('categories', 'body') }}</p></div>
  <div class="grid g4" style="margin-top:34px">
    @foreach($items('category_cards') as $i => $card)
    <div class="card cat bar4 rv"><div class="n">{{ $i + 1 }}</div><h3>{{ $card['title'] }}</h3><p>{{ $card['text'] }}</p></div>
    @endforeach
  </div>
  @if(trim($sec('categories_note', 'body')) !== '')
  <div class="note rv">{{ $sec('categories_note', 'body') }}</div>
  @endif
</div></section>

<section class="s alt" id="eligibility"><div class="wrap">
  <div class="grid g2" style="gap:40px;align-items:start">
    <div class="rv"><span class="eyebrow">{{ $sec('eligibility', 'subtitle') }}</span><h2 class="t">{{ $sec('eligibility', 'title') }}</h2>
      <p class="lead">{{ $sec('eligibility', 'body') }}</p></div>
    <div class="card rv"><h3>Depending on the category, eligibility may consider</h3>
      <ul class="chk two">@foreach($items('eligibility_chips') as $chip)<li>{{ $chip['title'] }}</li>@endforeach</ul></div>
  </div>
</div></section>

<section class="s" id="process"><div class="wrap">
  <div class="center rv"><span class="eyebrow">{{ $sec('process', 'subtitle') }}</span><h2 class="t">{{ $sec('process', 'title') }}</h2><p class="lead">{{ $sec('process', 'body') }}</p></div>
  <div class="steps rv" style="margin-top:46px">
    @foreach($items('process_steps') as $step)
    <div class="st"><h4>{{ $step['title'] }}</h4><p>{{ $step['text'] }}</p></div>
    @endforeach
  </div>
  <div class="center rv" style="margin-top:36px"><a class="btn m" href="{{ route('become-a-member') }}">Apply for Membership →</a></div>
</div></section>

<section class="s alt" id="engage"><div class="wrap">
  <div class="center rv"><span class="eyebrow">{{ $sec('engage', 'subtitle') }}</span><h2 class="t">{{ $sec('engage', 'title') }}</h2>
    <p class="lead">{{ $sec('engage', 'body') }}</p></div>
  @php $engageTabs = $items('engagement_tabs'); @endphp
  <div class="tabs" data-tabs style="margin-top:28px">
    @foreach($engageTabs as $i => $tab)<button type="button" class="tab{{ $i === 0 ? ' on' : '' }}">{{ $tab['title'] }}</button>@endforeach
  </div>
  <div class="panel rv">
    @foreach($engageTabs as $i => $tab)
    <div class="pane{{ $i === 0 ? ' on' : '' }}">
      <h3>{{ $tab['title'] }}</h3><p>{{ $tab['text'] }}</p>
      @if($i === 0)
      <ul class="chk two">@foreach($lines($tab['body']) as $line)<li>{{ $line }}</li>@endforeach</ul>
      @else
      <ul class="chips" style="justify-content:flex-start">@foreach($lines($tab['body']) as $line)<li>{{ $line }}</li>@endforeach</ul>
      @endif
      @if(trim($tab['note'] ?? '') !== '')<p style="margin-top:12px">{{ $tab['note'] }}</p>@endif
    </div>
    @endforeach
  </div>
</div></section>

<section class="s"><div class="wrap">
  <div class="grid g2" style="gap:24px">
    @foreach($items('recognition_cards') as $i => $card)
    <div class="card rv">
      <span class="eyebrow">{{ $i === 0 ? 'Recognition' : 'Awards' }}</span><h3>{{ $card['title'] }}</h3>
      <p style="margin-bottom:10px">{{ $card['text'] }}</p>
      @if(count($lines($card['body'] ?? '')))
      <ul class="chk{{ $i === 0 ? ' two' : '' }}">@foreach($lines($card['body']) as $line)<li>{{ $line }}</li>@endforeach</ul>
      @endif
      @if(trim($card['note'] ?? '') !== '')<p style="margin-top:10px">{{ $card['note'] }}</p>@endif
      @if($i === 1)
      <div style="display:flex;gap:8px;flex-wrap:wrap;margin-top:14px">
        <a class="btn o" style="padding:9px 18px;font-size:13px" href="#">Awards &amp; Recognition</a>
        <a class="btn o" style="padding:9px 18px;font-size:13px" href="#">Award Nomination</a>
        <a class="btn o" style="padding:9px 18px;font-size:13px" href="#">Honorary Awards</a>
      </div>
      @endif
    </div>
    @endforeach
  </div>
</div></section>

<section class="s alt" id="opportunities"><div class="wrap">
  <div class="center rv"><span class="eyebrow">{{ $sec('opportunities', 'subtitle') }}</span><h2 class="t">{{ $sec('opportunities', 'title') }}</h2></div>
  @php $opportunityTabs = $items('opportunity_tabs'); @endphp
  <div class="tabs" data-tabs style="margin-top:24px">
    @foreach($opportunityTabs as $i => $tab)<button type="button" class="tab{{ $i === 0 ? ' on' : '' }}">{{ $tab['title'] }}</button>@endforeach
  </div>
  <div class="panel rv">
    @foreach($opportunityTabs as $i => $tab)
    <div class="pane{{ $i === 0 ? ' on' : '' }}">
      <div class="top"><h3>{{ $tab['title'] }}</h3>
        @if($i === 0)<a class="btn m" href="#">Become a Volunteer</a>@elseif($i === 2)<a class="btn m" href="#">Join as a Consultant</a>@endif
      </div>
      <p>{{ $tab['text'] }}</p>
      <ul class="chips" style="justify-content:flex-start">@foreach($lines($tab['body']) as $line)<li>{{ $line }}</li>@endforeach</ul>
      @if(trim($tab['note'] ?? '') !== '')<p style="margin-top:14px">{{ $tab['note'] }}</p>@endif
    </div>
    @endforeach
  </div>
</div></section>

<section class="s"><div class="wrap"><div class="grid g3">
  @foreach($items('achievements') as $card)
  <div class="card bar4 rv"><h3>{{ $card['title'] }}</h3><p style="margin-bottom:8px">{{ $card['text'] }}</p>
    @if(count($lines($card['body'] ?? '')))
    <ul class="chk">@foreach($lines($card['body']) as $line)<li>{{ $line }}</li>@endforeach</ul>
    @endif
    @if(trim($card['note'] ?? '') !== '')<p style="margin-top:8px;font-size:13px">{{ $card['note'] }}</p>@endif
  </div>
  @endforeach
</div></div></section>

<section class="s alt" id="terms"><div class="wrap">
  <div class="center rv"><span class="eyebrow">{{ $sec('terms', 'subtitle') }}</span><h2 class="t">{{ $sec('terms', 'title') }}</h2></div>
  <div class="grid g2" style="margin-top:28px">
    @foreach($items('terms_cards') as $card)
    <div class="card rv"><h3>{{ $card['title'] }}</h3>
      @foreach($lines($card['text'] ?? '') as $line)<p @if(!$loop->last) style="margin-bottom:6px" @else style="margin-bottom:6px" @endif>{{ $line }}</p>@endforeach
      @if(count($lines($card['body'] ?? '')))
      <ul class="chk two">@foreach($lines($card['body']) as $line)<li>{{ $line }}</li>@endforeach</ul>
      @endif
      @if(trim($card['note'] ?? '') !== '')<p style="margin-top:8px;font-size:13.5px">{{ $card['note'] }}</p>@endif
    </div>
    @endforeach
  </div>
  <div class="card rv" style="margin-top:20px"><h3>{{ $sec('privacy', 'title') }}</h3>
    <p style="margin-bottom:8px">{{ $sec('privacy', 'body') }}</p>
    <ul class="chips" style="justify-content:flex-start">@foreach($items('privacy_chips') as $chip)<li>{{ $chip['title'] }}</li>@endforeach</ul>
    <p style="margin-top:12px">Where required, appropriate consent should be obtained for public display of member information.</p></div>
</div></section>

<section class="s"><div class="wrap">
  <div class="center rv"><span class="eyebrow">{{ $sec('get_involved', 'subtitle') }}</span><h2 class="t">{{ $sec('get_involved', 'title') }}</h2>
    <p class="lead">{{ $sec('get_involved', 'body') }}</p></div>
  <div class="grid g3" style="margin-top:30px">
    @foreach($items('involve_cards') as $i => $card)
    @php $icons = ['🤝', '🏆', '❤️', '👨‍💼', '🌱', '🌟']; @endphp
    <a class="card gi bar4 rv" href="{{ $involveLinks[$i] ?? '#' }}"><span class="em">{{ $icons[$i] ?? '🤝' }}</span><h3>{{ $card['title'] }}</h3><p>{{ $card['text'] }}</p></a>
    @endforeach
  </div>
  <div class="center rv" style="margin-top:60px"><span class="eyebrow">{{ $sec('journey', 'subtitle') }}</span><h2 class="t">{{ $sec('journey', 'title') }}</h2></div>
  <div class="jr rv" style="margin-top:24px">
    @foreach($items('journey_steps') as $step)
      <span>{{ $step['title'] }}</span>
      @unless($loop->last)<i>→</i>@endunless
    @endforeach
  </div>
</div></section>

<section class="s alt" id="faq"><div class="wrap">
  <div class="center rv"><span class="eyebrow">{{ $sec('faq', 'subtitle') }}</span><h2 class="t">{{ $sec('faq', 'title') }}</h2></div>
  <div style="margin-top:28px">
    @foreach($items('faqs') as $i => $faq)
    <div class="q rv"><button type="button" aria-expanded="false">Q{{ $i + 1 }}. {{ $faq['title'] }}</button><div class="a">{{ $faq['text'] }}</div></div>
    @endforeach
  </div>
</div></section>

<section class="s" id="contact"><div class="wrap">
  <div class="notice rv"><h3>⚠ {{ $sec('notice', 'title') }}</h3>
    @foreach($lines($sec('notice', 'body')) as $paragraph)<p>{{ $paragraph }}</p>@endforeach
  </div>

  <div class="center rv" style="margin-top:56px"><span class="eyebrow">{{ $sec('contact', 'subtitle') }}</span><h2 class="t">{{ $sec('contact', 'title') }}</h2></div>
  <div class="grid g4 ct" style="margin-top:24px">
    @foreach($contactCards as $card)
    <div class="card rv"><div class="ic">{{ $card[0] }}</div><h3>{{ $card[1] }}</h3><p>@if($card[3])<a href="{{ $card[3] }}">{{ $card[2] }}</a>@else{{ $card[2] }}@endif</p></div>
    @endforeach
  </div>

  <div class="cta rv" style="margin-top:56px"><h2>{{ $sec('cta', 'title') }}</h2>
    <p>{{ $sec('cta', 'body') }}</p>
    <a class="btn p" href="{{ route('become-a-member') }}">APPLY FOR MEMBERSHIP</a></div>
</div></section>
<footer><div style="margin-bottom:6px;display:flex;justify-content:center;"><x-org-name variant="inline" /></div>&copy; 2017-{{ date('Y') }} {{ org_name('Globe Allied Healthcare Skill Council') }}. All rights reserved.</footer>

<script>
const $=s=>document.querySelector(s),$$=s=>[...document.querySelectorAll(s)];
/* FAQ accordion */
$$(".q button").forEach(b=>b.onclick=()=>{const q=b.parentElement,a=q.querySelector(".a"),o=q.classList.toggle("open");b.setAttribute("aria-expanded",o?"true":"false");a.style.maxHeight=o?a.scrollHeight+"px":0});
/* tabs */
$$("[data-tabs]").forEach(t=>{const panes=t.nextElementSibling.querySelectorAll(".pane");t.querySelectorAll(".tab").forEach((b,i)=>b.onclick=()=>{t.querySelectorAll(".tab").forEach(x=>x.classList.remove("on"));b.classList.add("on");panes.forEach((p,j)=>p.classList.toggle("on",i===j))})});
/* reveal */
const io="IntersectionObserver"in window?new IntersectionObserver(es=>es.forEach(x=>{if(x.isIntersecting){x.target.classList.add("in");io.unobserve(x.target)}}),{threshold:.1}):null;
$$(".rv").forEach((el,i)=>{el.style.transitionDelay=(i%4)*70+"ms";io?io.observe(el):el.classList.add("in")});
/* scroll-spy for sticky sub-nav */
const links=$$("#sub a[href^='#']"),secs=links.map(a=>$(a.getAttribute("href")));
const spy="IntersectionObserver"in window?new IntersectionObserver(es=>es.forEach(e=>{if(e.isIntersecting)links.forEach(l=>l.classList.toggle("on",l.getAttribute("href")==="#"+e.target.id))}),{rootMargin:"-45% 0px -50% 0px"}):null;
secs.forEach(s=>s&&spy&&spy.observe(s));
</script>
<x-whatsapp-button />
</body>
</html>
