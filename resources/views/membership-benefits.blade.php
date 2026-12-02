<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Membership Benefits | {{ org_name('Globe Allied Healthcare Skill Council') }}</title>
<meta name="description" content="Explore the benefits of {{ org_short('GAHSC') }} membership: networking, knowledge sharing, skill development, community engagement and recognition.">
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

    $benefitIcons = ['🤝', '💡', '🎓', '📚', '📈', '🌱', '❤️', '🏆', '🌟', '🧭', '🏭', '🔬', '👨‍💼', '💻', '📣', '🪪'];
    $exploreBtns = [
        ['APPLY NOW', route('become-a-member')],
        ['ENGAGE WITH US', route('member-engagement')],
        ['VIEW RECOGNITION', '#'],
        ['VOLUNTEER', '#'],
        ['APPLY AS CONSULTANT', '#'],
    ];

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
    <h1>{!! $hl($sec('hero', 'title'), 'Benefits') !!}</h1>
    <p>{{ $sec('hero', 'body') }}</p>
    <div class="acts"><a class="btn p" href="{{ route('become-a-member') }}">Become a Member</a><a class="btn g" href="#categories">View Membership Categories</a></div>
    <div class="motto">@foreach($items('motto') as $word)<span>{{ $word['title'] }}</span>@endforeach</div>
  </div>
  <svg viewBox="0 0 1440 70" preserveAspectRatio="none"><path fill="#fffdee" d="M0 70V35C240 0 480 0 720 26s480 36 720 0v44z"/></svg>
</header>

<nav class="sub" id="sub"><div class="wrap">
  <a href="#why">Why Join</a><a href="#benefits">Key Benefits</a><a href="#categories">Categories</a><a href="#path">Pathway</a><a href="#for">For You</a><a href="#limits">Good to Know</a><a href="#how">How to Join</a><a href="#faq">FAQ</a><a href="#contact">Contact</a>
  <a class="ap" href="{{ route('become-a-member') }}">Apply Now</a>
</div></nav>

<div class="wrap">
  <div class="disc rv"><div class="ic">ℹ️</div><p><b>{{ $sec('disclaimer', 'title') }}</b> {{ $sec('disclaimer', 'body') }}</p></div>
</div>

<section class="s" id="why"><div class="wrap center">
  <div class="rv"><span class="eyebrow">{{ $sec('why', 'subtitle') }}</span><h2 class="t">{{ $sec('why', 'title') }}</h2><p class="lead">{{ $sec('why', 'body') }}</p></div>
  <ul class="chips rv" style="margin-top:26px">@foreach($items('why_chips') as $chip)<li>{{ $chip['title'] }}</li>@endforeach</ul>
</div></section>

<section class="s alt" id="benefits"><div class="wrap">
  <div class="center rv"><span class="eyebrow">{{ $sec('benefits', 'subtitle') }}</span><h2 class="t">{{ $sec('benefits', 'title') }}</h2><p class="lead">{{ $sec('benefits', 'body') }}</p></div>
  <div class="grid g3" style="margin-top:34px">
    @foreach($items('benefit_cards') as $i => $card)
    @php $list = $lines($card['body'] ?? ''); $extra = max(0, count($list) - 5); @endphp
    <article class="card bc rv" data-n="{{ str_pad((string) ($i + 1), 2, '0', STR_PAD_LEFT) }}">
      <div class="ico">{{ $benefitIcons[$i] ?? '🤝' }}</div><h3>{{ $card['title'] }}</h3>
      <p style="margin-bottom:8px">{{ $card['text'] }}</p>
      <ul class="chk">@foreach($list as $j => $line)<li class="{{ $j >= 5 ? 'hid' : '' }}">{{ $line }}</li>@endforeach</ul>
      @if($extra > 0)<button class="more" type="button">+ {{ $extra }} more</button>@endif
      @if(trim($card['note'] ?? '') !== '')<div class="bnote">{{ $card['note'] }}</div>@endif
    </article>
    @endforeach
  </div>
  @if(trim($sec('benefits_note', 'body')) !== '')
  <div class="bnote rv" style="margin-top:26px;font-size:13.5px">{{ $sec('benefits_note', 'body') }}</div>
  @endif
</div></section>

<section class="s" id="categories"><div class="wrap">
  <div class="center rv"><span class="eyebrow">{{ $sec('categories', 'subtitle') }}</span><h2 class="t">{{ $sec('categories', 'title') }}</h2></div>
  <div class="tw rv" style="margin-top:28px"><table><thead><tr><th>Membership Category</th><th>Possible Benefits</th></tr></thead><tbody>
    @foreach($items('category_rows') as $row)<tr><td>{{ $row['title'] }}</td><td>{{ $row['text'] }}</td></tr>@endforeach
  </tbody></table></div>
  @if(trim($sec('categories_note', 'body')) !== '')
  <div class="bnote rv">{{ $sec('categories_note', 'body') }}</div>
  @endif
</div></section>

<section class="s alt" id="path"><div class="wrap">
  <div class="center rv"><span class="eyebrow">{{ $sec('path', 'subtitle') }}</span><h2 class="t">{{ $sec('path', 'title') }}</h2></div>
  <div class="path rv" style="margin-top:44px">
    @foreach($items('path_steps') as $step)<div class="ps"><h4>{{ $step['title'] }}</h4><p>{{ $step['text'] }}</p></div>@endforeach
  </div>
</div></section>

<section class="s" id="for"><div class="wrap">
  <div class="center rv"><span class="eyebrow">{{ $sec('for', 'subtitle') }}</span><h2 class="t">{{ $sec('for', 'title') }}</h2></div>
  @php $profileTabs = $items('for_tabs'); @endphp
  <div class="tabs" data-tabs>
    @foreach($profileTabs as $i => $tab)<button type="button" class="tab{{ $i === 0 ? ' on' : '' }}">{{ $tab['title'] }}</button>@endforeach
  </div>
  <div class="panel rv">
    @foreach($profileTabs as $i => $tab)
    <div class="pane{{ $i === 0 ? ' on' : '' }}"><h3>Benefits for {{ $tab['title'] }}</h3><p>{{ $tab['text'] }}</p>
      <ul class="chk two">@foreach($lines($tab['body']) as $line)<li>{{ $line }}</li>@endforeach</ul>
      @if(trim($tab['note'] ?? '') !== '')<div class="bnote">{{ $tab['note'] }}</div>@endif
    </div>
    @endforeach
  </div>
</div></section>

<section class="s alt" id="limits"><div class="wrap">
  <div class="center rv"><span class="eyebrow">{{ $sec('limits', 'subtitle') }}</span><h2 class="t">{{ $sec('limits', 'title') }}</h2></div>
  <div class="grid g2" style="margin-top:28px">
    @foreach($items('limit_cards') as $i => $card)
    <article class="card rv"><h3>{{ $card['title'] }}</h3><p style="margin-bottom:6px">{{ $card['text'] }}</p>
      <ul class="chk two{{ in_array($i, [0, 1, 3], true) ? ' x' : '' }}">@foreach($lines($card['body']) as $line)<li>{{ $line }}</li>@endforeach</ul>
      @if(trim($card['note'] ?? '') !== '')<div class="bnote">{{ $card['note'] }}</div>@endif
    </article>
    @endforeach
  </div>
</div></section>

<section class="s" id="how"><div class="wrap">
  <div class="center rv"><span class="eyebrow">{{ $sec('how', 'subtitle') }}</span><h2 class="t">{{ $sec('how', 'title') }}</h2></div>
  <div class="hw rv" style="margin-top:30px">
    @foreach($items('how_steps') as $step)<div class="hs"><p>{{ $step['title'] }}</p></div>@endforeach
  </div>
</div></section>

<section class="s alt"><div class="wrap">
  <div class="cta rv"><h2>{{ $sec('cta', 'title') }}</h2><p>{{ $sec('cta', 'body') }}</p>
    <div class="acts"><a class="btn p" href="{{ route('become-a-member') }}">BECOME A MEMBER</a><a class="btn g" href="{{ route('membership') }}#categories">VIEW MEMBERSHIP CATEGORIES</a><a class="btn g" href="{{ route('contact-us') }}">CONTACT US</a></div></div>
</div></section>

<section class="s" id="faq"><div class="wrap">
  <div class="center rv"><span class="eyebrow">{{ $sec('faq', 'subtitle') }}</span><h2 class="t">{{ $sec('faq', 'title') }}</h2></div>
  <div style="margin-top:28px">
    @foreach($items('faqs') as $i => $faq)
    <div class="q rv"><button type="button" aria-expanded="false">{{ $i + 1 }}. {{ $faq['title'] }}</button><div class="a">{{ $faq['text'] }}</div></div>
    @endforeach
  </div>
</div></section>

<section class="s alt"><div class="wrap">
  <div class="center rv"><span class="eyebrow">{{ $sec('explore', 'subtitle') }}</span><h2 class="t">{{ $sec('explore', 'title') }}</h2></div>
  <div class="grid g5" style="margin-top:28px">
    @foreach($items('explore_cards') as $i => $card)
    @php $eIcons = ['🤝', '💬', '🏆', '❤️', '👨‍💼']; $btn = $exploreBtns[$i] ?? ['LEARN MORE', '#']; @endphp
    <div class="card hl rv"><span class="e">{{ $eIcons[$i] ?? '🤝' }}</span><h3>{{ $card['title'] }}</h3><p>{{ $card['text'] }}</p><a class="btn m" href="{{ $btn[1] }}">{{ $btn[0] }}</a></div>
    @endforeach
  </div>
</div></section>

<section class="s" id="contact"><div class="wrap">
  <div class="notice rv"><h3>⚠ {{ $sec('notice', 'title') }}</h3>
    @foreach($lines($sec('notice', 'body')) as $paragraph)<p>{{ $paragraph }}</p>@endforeach
  </div>
  <div class="center rv" style="margin-top:50px"><span class="eyebrow">{{ $sec('contact', 'subtitle') }}</span><h2 class="t">{{ $sec('contact', 'title') }}</h2></div>
  <div class="grid g4 ct" style="margin-top:24px">
    @foreach($contactCards as $card)
    <div class="card rv"><div class="ic">{{ $card[0] }}</div><h3>{{ $card[1] }}</h3><p>@if($card[3])<a href="{{ $card[3] }}">{{ $card[2] }}</a>@else{{ $card[2] }}@endif</p></div>
    @endforeach
  </div>
</div></section>
<footer><div style="margin-bottom:6px;display:flex;justify-content:center;"><x-org-name variant="inline" /></div>&copy; 2017-{{ date('Y') }} {{ org_name('Globe Allied Healthcare Skill Council') }}. All rights reserved.</footer>

<script>
const $=s=>document.querySelector(s),$$=s=>[...document.querySelectorAll(s)];
$$(".more").forEach(b=>b.onclick=()=>{const card=b.closest(".card"),open=b.dataset.o!=="1";card.querySelectorAll("li.hid, li.sh").forEach(li=>{li.classList.toggle("hid",!open);li.classList.toggle("sh",open)});b.dataset.o=open?"1":"0";b.textContent=open?"Show less":`+ ${card.querySelectorAll("li.hid, li.sh").length} more`});
$$("[data-tabs]").forEach(t=>{const panes=t.nextElementSibling.querySelectorAll(".pane");t.querySelectorAll(".tab").forEach((b,i)=>b.onclick=()=>{t.querySelectorAll(".tab").forEach(x=>x.classList.remove("on"));b.classList.add("on");panes.forEach((p,j)=>p.classList.toggle("on",i===j))})});
$$(".q button").forEach(b=>b.onclick=()=>{const q=b.parentElement,a=q.querySelector(".a"),o=q.classList.toggle("open");b.setAttribute("aria-expanded",o?"true":"false");a.style.maxHeight=o?a.scrollHeight+"px":0});
const io="IntersectionObserver"in window?new IntersectionObserver(es=>es.forEach(x=>{if(x.isIntersecting){x.target.classList.add("in");io.unobserve(x.target)}}),{threshold:.08}):null;
$$(".rv").forEach((el,i)=>{el.style.transitionDelay=(i%3)*80+"ms";io?io.observe(el):el.classList.add("in")});
const links=$$("#sub a[href^='#']"),secs=links.map(a=>$(a.getAttribute("href")));
const spy="IntersectionObserver"in window?new IntersectionObserver(es=>es.forEach(e=>{if(e.isIntersecting)links.forEach(l=>l.classList.toggle("on",l.getAttribute("href")==="#"+e.target.id))}),{rootMargin:"-45% 0px -50% 0px"}):null;
secs.forEach(s=>s&&spy&&spy.observe(s));
</script>
<x-whatsapp-button />
</body>
</html>
