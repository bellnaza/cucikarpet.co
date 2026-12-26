{{-- One service area, e.g. /cuci-karpet-shah-alam. Text in config/areas.php, prices from the admin. Malay only. --}}
@php
    $name = $area['name'];
    $title = "Cuci Karpet {$name}: Pickup & Hantar | cucikarpet.co";
    $book = url('/').'#kira';
    $chat = route('whatsapp', ['text' => "Salam, saya nak cuci karpet di {$name}."]);
@endphp
<!doctype html>
<html lang="ms">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1,viewport-fit=cover">
@include('partials.meta', ['title' => $title, 'description' => $area['description'], 'translated' => false])
@include('partials.gtm', ['part' => 'head'])
@include('partials.area-schema')
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Lexend:wght@400;500;600;700&family=Figtree:wght@400;500;600;700&display=swap">
<style>
:root{--bg:#F4F7FC;--surface:#FFFFFF;--fg:#0B1A3A;--muted:#55648A;--line:#D8E1F0;--brand:#0B3BA8;--brand-deep:#082C80;--on-brand:#FFFFFF;--sky:#BFE4FF;--sky-soft:#E6F3FF;--accent:#0B3BA8;
  --f-display:"Lexend",ui-rounded,"Segoe UI",system-ui,sans-serif;--f-body:"Figtree",system-ui,-apple-system,"Segoe UI",sans-serif;--r:14px;color-scheme:light}
@media (prefers-color-scheme:dark){:root{--bg:#060F24;--surface:#0C1A3A;--fg:#E7EDFA;--muted:#9AA9CC;--line:#1E2E57;--brand:#0A2F88;--brand-deep:#061E5C;--sky:#9FD4FF;--sky-soft:#12264F;--accent:#7DB2FF;color-scheme:dark}}
*{box-sizing:border-box}
body{margin:0;background:var(--bg);color:var(--fg);font-family:var(--f-body);font-size:16px;line-height:1.6}
h1,h2,h3{font-family:var(--f-display);line-height:1.15;letter-spacing:-.01em;text-wrap:balance;margin:0;font-weight:600}
h2{font-size:clamp(1.5rem,3vw,2.1rem)}
p,ul,ol{margin:0}
a{color:var(--accent)}
:focus-visible{outline:3px solid var(--sky);outline-offset:2px;border-radius:6px}
.wrap{max-width:1120px;margin-inline:auto;padding-left:max(16px,env(safe-area-inset-left,0px));padding-right:max(16px,env(safe-area-inset-right,0px))}
.muted{color:var(--muted)}
.tnum{font-variant-numeric:tabular-nums}
header{background:var(--brand-deep)}
header .wrap{display:flex;align-items:center;gap:8px 16px;padding-block:10px}
.logo{height:38px;width:auto;display:block}
header nav{margin-left:auto;display:flex;gap:4px}
header nav a{color:var(--on-brand);text-decoration:none;font-size:.92rem;padding:10px;border-radius:8px}
header nav a:hover{background:rgba(255,255,255,.1)}
@media (max-width:640px){.logo{height:32px}header nav a.opt{display:none}}
.btn{display:inline-flex;align-items:center;font-family:var(--f-display);font-weight:600;padding:12px 20px;border-radius:999px;text-decoration:none;line-height:1.2}
.btn-sky{background:var(--sky);color:#082C80}
.btn-white{background:#fff;color:#082C80}
.hero{background:var(--brand);color:var(--on-brand)}
.hero .wrap{display:grid;grid-template-columns:1.15fr .85fr;gap:40px;align-items:center;padding-block:28px 60px}
.crumb{grid-column:1/-1;font-size:.88rem;opacity:.85}
.crumb a{color:inherit}
.hero h1{font-size:clamp(2.1rem,5vw,3.4rem)}
.hero h1 em{font-style:normal;color:var(--sky)}
.hero .sub{margin-top:16px;font-size:1.1rem;max-width:50ch;opacity:.93}
.ctas{display:flex;flex-wrap:wrap;gap:12px;margin-top:26px}
/* worked example, drawn like the tag we tie to each rug */
.tag{position:relative;background:#fff;color:#0B1A3A;border-radius:10px 10px 22px 22px;padding:48px 22px 22px;display:grid;gap:12px}
.tag::before{content:"";position:absolute;top:14px;left:50%;width:14px;height:14px;margin-left:-7px;border-radius:50%;background:var(--brand)}
.tag h2{font-size:1.05rem}
.tag dl{margin:0;display:grid;grid-template-columns:1fr auto;gap:8px 16px;font-size:.95rem;border-top:1.5px dashed #C4D2EA;padding-top:14px}
.tag dt small{display:block;color:#55648A}
.tag dd{margin:0;text-align:right;font-weight:600}
.tag .sum{border-top:1px solid #D8E1F0;padding-top:10px;font-family:var(--f-display);font-weight:600}
.tag dd.sum{font-size:1.5rem;color:#0B3BA8;line-height:1.1}
.tag p{font-size:.85rem;color:#55648A}
section.blk{padding-block:60px}
section.alt{background:var(--sky-soft)}
.two{display:grid;grid-template-columns:1fr 1.4fr;gap:20px 48px;align-items:start}
.tips{padding:0;list-style:none;display:grid;gap:18px;counter-reset:t}
.tips li{display:grid;grid-template-columns:32px 1fr;gap:12px;counter-increment:t}
.tips li::before{content:counter(t);font-family:var(--f-display);font-weight:600;color:var(--accent);font-size:1.25rem;line-height:1.3}
.prices{width:100%;border-collapse:collapse;background:var(--surface);border:1px solid var(--line);border-radius:var(--r);overflow:hidden}
.prices th,.prices td{text-align:left;padding:13px 16px;border-bottom:1px solid var(--line);font-weight:400}
.prices tr:last-child>*{border-bottom:0}
.prices thead th{font-size:.85rem;color:var(--muted)}
.prices td{text-align:right;white-space:nowrap}
.prices thead th+th{text-align:right}
.prices tbody th{font-weight:600}
.note{margin-top:14px;font-size:.92rem;color:var(--muted);max-width:65ch}
.places{list-style:none;padding:0;display:flex;flex-wrap:wrap;gap:8px}
.places li{background:var(--surface);border:1px solid var(--line);border-radius:999px;padding:5px 14px;font-size:.94rem}
.faq details{border-bottom:1px solid var(--line);padding-block:16px}
.faq summary{cursor:pointer;font-family:var(--f-display);font-weight:500;font-size:1.05rem}
.faq p{margin-top:10px;color:var(--muted);max-width:65ch}
.near{display:flex;flex-wrap:wrap;gap:6px 20px;margin-top:14px}
.near a{padding-block:8px}
footer{background:var(--brand-deep);color:var(--on-brand);font-size:.9rem}
footer .wrap{display:flex;flex-wrap:wrap;gap:16px;justify-content:space-between;padding-block:26px}
footer a{color:inherit}
@media (max-width:860px){.hero .wrap,.two{grid-template-columns:1fr}.hero .wrap{gap:28px;padding-bottom:44px}section.blk{padding-block:44px}}
</style>
</head>
<body>
@include('partials.gtm', ['part' => 'body'])
<header><div class="wrap">
  <a href="{{ url('/') }}" aria-label="cucikarpet.co"><img class="logo" src="{{ asset('assets/cucikarpet-logo.png') }}" alt="cucikarpet.co" width="853" height="204"></a>
  <nav aria-label="Utama">
    <a class="opt" href="#harga">Harga</a>
    <a class="opt" href="#soalan">Soalan</a>
    <a href="{{ route('track.form') }}">Semak order</a>
  </nav>
</div></header>

<main>
  <section class="hero"><div class="wrap">
    <nav class="crumb" aria-label="Laluan"><a href="{{ url('/') }}">Laman utama</a> › Cuci karpet {{ $name }}</nav>
    <div>
      <h1>Cuci karpet <em>{{ $name }}</em>, kami ambil &amp; hantar</h1>
      <p class="sub">{{ $area['intro'] }}</p>
      <div class="ctas">
        <a class="btn btn-sky" href="{{ $book }}">Kira harga &amp; tempah</a>
        <a class="btn btn-white" href="{{ $chat }}" rel="nofollow">Tanya di WhatsApp</a>
      </div>
    </div>
    <aside class="tag" aria-labelledby="eg">
      <h2 id="eg">Contoh harga</h2>
      <dl class="tnum">
      @foreach ($example['lines'] as $l)
        <dt>{{ $l['name'] }} {{ $l['w'] }} × {{ $l['l'] }} kaki<small>{{ $l['sqft'] }} sqft × {{ $rm($l['rate']) }}</small></dt><dd>{{ $rm($l['amount']) }}</dd>
      @endforeach
        <dt>Pickup &amp; hantar</dt><dd>{{ $example['fee'] > 0 ? $rm($example['fee']) : 'Percuma' }}</dd>
        <dt class="sum">Anggaran</dt><dd class="sum">{{ $rm($example['total']) }}</dd>
      </dl>
      <p>Harga akhir disahkan selepas karpet diukur semasa pickup.</p>
    </aside>
  </div></section>

  <section class="blk"><div class="wrap two">
    <h2>{{ $area['topic'][0] }}</h2>
    <div>
      <ol class="tips">@foreach ($area['topic'][1] as $tip)<li><p>{{ $tip }}</p></li>@endforeach</ol>
      @isset($area['source'])<p class="note">Sumber: <a href="{{ $area['source'][1] }}" rel="noopener" target="_blank">{{ $area['source'][0] }}</a></p>@endisset
    </div>
  </div></section>

  <section class="blk alt" id="harga"><div class="wrap two">
    <div>
      <h2>Harga cuci karpet di {{ $name }}</h2>
      <p class="note">Lebar × panjang dalam kaki, didarab dengan kadar jenis karpet. Pickup dan penghantaran percuma dari {{ $rm(config('cucikarpet.free_pickup_from')) }}; di bawah jumlah itu, caj {{ $rm(config('cucikarpet.pickup_fee')) }}.</p>
    </div>
    <table class="prices tnum">
      <thead><tr><th scope="col">Jenis karpet</th><th scope="col">Sekaki persegi</th><th scope="col">5 × 7 kaki</th></tr></thead>
      <tbody>@foreach ($types as $t)<tr><th scope="row">{{ $t['ms'] }}</th><td>{{ $rm($t['rate']) }}</td><td>{{ $rm($t['rate'] * 35) }}</td></tr>@endforeach</tbody>
    </table>
  </div></section>

  <section class="blk"><div class="wrap two">
    <h2>Kawasan pickup di {{ $name }}</h2>
    <div>
      <ul class="places">@foreach ($area['places'] as $p)<li>{{ $p }}</li>@endforeach</ul>
      <p class="note">Kawasan anda tiada dalam senarai? <a href="{{ $chat }}" rel="nofollow">Tanya kami di WhatsApp</a>. Karpet siap dalam 5–7 hari bekerja dari pickup, bergantung pada cuaca dan jenis karpet.</p>
    </div>
  </div></section>

  <section class="blk alt" id="soalan"><div class="wrap two">
    <h2>Soalan lazim</h2>
    <div class="faq">
    @foreach ($area['faq'] as [$q, $a])
      <details @if ($loop->first) open @endif><summary>{{ $q }}</summary><p>{{ $a }}</p></details>
    @endforeach
    </div>
  </div></section>

  <section class="blk"><div class="wrap two">
    <h2>Kami juga ambil karpet di kawasan ini</h2>
    <div>
      <nav class="near" style="margin-top:0" aria-label="Kawasan lain">@foreach ($others as $s => $n)<a href="{{ route('area', $s) }}">Cuci karpet {{ $n }}</a>@endforeach</nav>
    </div>
  </div></section>

  <section class="hero"><div class="wrap" style="padding-block:44px">
    <h2>Kira harga karpet anda, kemudian pilih slot pickup.</h2>
    <div class="ctas" style="margin:0"><a class="btn btn-sky" href="{{ $book }}">Kira harga &amp; tempah</a></div>
  </div></section>
</main>

<footer><div class="wrap">
  <div>Ada soalan? <a href="{{ $chat }}" rel="nofollow">WhatsApp {{ config('cucikarpet.whatsapp_display') }}</a></div>
  <div>© 2026 cucikarpet.co</div>
</div></footer>
</body>
</html>
