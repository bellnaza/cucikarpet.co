@php
    use App\Enums\DepositStatus;
    use App\Enums\OrderStatus;
    $rm = fn ($v) => 'RM'.number_format((float) $v, 2);
    $date = fn ($d) => $d ? $d->locale('ms')->translatedFormat('l, j F Y') : '—';
    $dateEn = fn ($d) => $d ? $d->locale('en')->translatedFormat('l, j F Y') : '—';
    // Steps shown to the customer (the workshop steps are grouped as one).
    $steps = [
        ['Diterima', 'Received', [OrderStatus::Baru]],
        ['Disahkan', 'Confirmed', [OrderStatus::Disahkan, OrderStatus::Pickup]],
        ['Diambil', 'Picked up', [OrderStatus::Diambil]],
        ['Dicuci', 'Cleaning', [OrderStatus::Cucian, OrderStatus::Kering, OrderStatus::Qc, OrderStatus::Sedia]],
        ['Dihantar', 'Delivering', [OrderStatus::Hantar]],
        ['Selesai', 'Done', [OrderStatus::Selesai]],
    ];
    $current = -1;
    if ($order) {
        foreach ($steps as $i => $s) {
            if (in_array($order->status, $s[2], true)) { $current = $i; }
        }
    }
@endphp
<!doctype html>
<html lang="ms">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1,viewport-fit=cover">
<meta name="robots" content="noindex">
<meta name="referrer" content="strict-origin">
@include('partials.gtm', ['part' => 'head', 'page' => route('track.form'), 'pageTitle' => 'Semak tempahan · cucikarpet.co'])
<title>{{ $order ? $order->number.' · ' : '' }}Semak tempahan · cucikarpet.co</title>
@include('partials.meta', ['noindex' => true])
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Lexend:wght@400;500;600;700&family=Figtree:wght@400;500;600;700&display=swap">
<style>
:root{--bg:#F4F7FC;--surface:#FFFFFF;--fg:#0B1A3A;--muted:#55648A;--line:#D8E1F0;--brand:#0B3BA8;--brand-deep:#082C80;--on-brand:#FFFFFF;--sky:#BFE4FF;--sky-soft:#E6F3FF;--accent:#0B3BA8;--ok:#128C4A;--warn-bg:#FFF3C4;--warn-fg:#6B4E00;--bad-bg:#FDE7E7;--bad-fg:#8A1C1C;
  --f-display:"Lexend",ui-rounded,"Segoe UI",system-ui,sans-serif;--f-body:"Figtree",system-ui,-apple-system,"Segoe UI",sans-serif;--r:14px;color-scheme:light}
@media (prefers-color-scheme:dark){:root{--bg:#060F24;--surface:#0C1A3A;--fg:#E7EDFA;--muted:#9AA9CC;--line:#1E2E57;--brand:#0A2F88;--brand-deep:#061E5C;--sky:#9FD4FF;--sky-soft:#12264F;--accent:#7DB2FF;--ok:#3CCB7F;--warn-bg:#4A3A08;--warn-fg:#FFE48A;--bad-bg:#4A1212;--bad-fg:#FFB4B4;color-scheme:dark}}
*{box-sizing:border-box}
body{margin:0;background:var(--bg);color:var(--fg);font-family:var(--f-body);font-size:16px;line-height:1.6}
html[lang="en"] .ms, html:not([lang="en"]) .en{display:none!important}
h1,h2,h3{font-family:var(--f-display);line-height:1.2;margin:0;letter-spacing:-.01em}
p{margin:0}
a{color:var(--accent)}
:focus-visible{outline:3px solid var(--sky);outline-offset:2px;border-radius:6px}
.wrap{max-width:760px;margin-inline:auto;padding-inline:max(16px,env(safe-area-inset-left,0px))}
header{background:var(--brand-deep);color:var(--on-brand)}
header .wrap{display:flex;align-items:center;gap:12px;padding-block:10px}
header .logo{height:38px;width:auto;display:block}
@media (max-width:640px){header .logo{height:32px}}
header nav{margin-left:auto;display:flex;gap:8px;align-items:center}
header nav a{color:var(--on-brand);text-decoration:none;font-size:.9rem;opacity:.9}
.seg{display:inline-flex;border:1px solid rgba(255,255,255,.35);border-radius:999px;padding:2px}
.seg button{all:unset;cursor:pointer;font-size:.8rem;font-weight:600;padding:4px 10px;border-radius:999px;color:var(--on-brand)}
.seg button[aria-pressed="true"]{background:var(--on-brand);color:var(--brand-deep)}
main{padding-block:28px 56px;display:grid;gap:16px}
.card{background:var(--surface);border:1px solid var(--line);border-radius:var(--r);padding:20px;display:grid;gap:12px}
.eyebrow{font-family:var(--f-display);font-size:.75rem;font-weight:500;letter-spacing:.12em;text-transform:uppercase;color:var(--muted)}
.muted{color:var(--muted)}
.small{font-size:.88rem}
.num{font-family:ui-monospace,SFMono-Regular,Menlo,monospace;font-weight:700}
.tnum{font-variant-numeric:tabular-nums}
.badge{display:inline-block;font-size:.8rem;font-weight:600;padding:3px 10px;border-radius:999px;background:var(--sky-soft);color:var(--accent)}
.badge.bad{background:var(--bad-bg);color:var(--bad-fg)}
.badge.warn{background:var(--warn-bg);color:var(--warn-fg)}
.note{border-radius:10px;padding:12px 14px;font-size:.93rem}
.note.ok{background:var(--sky-soft);border:1.5px solid var(--accent)}
.note.warn{background:var(--warn-bg);color:var(--warn-fg)}
.note.bad{background:var(--bad-bg);color:var(--bad-fg)}
.note ul{margin:4px 0 0;padding-left:18px}
.btn{display:inline-flex;align-items:center;justify-content:center;gap:8px;font:600 1rem var(--f-display);border-radius:12px;padding:12px 20px;border:0;cursor:pointer;text-decoration:none;background:var(--brand);color:var(--on-brand);justify-self:start}
.manual{border:1.5px solid var(--line, rgba(127,127,127,.35));border-radius:12px;padding:12px 14px}
.manual summary{cursor:pointer;font-weight:600}
.manual ol{margin:10px 0;padding-left:20px;display:grid;gap:4px}
.manual img{display:block;width:min(240px,100%);height:auto;border-radius:12px;margin:10px 0}
.manual .acct{margin:8px 0 12px;line-height:1.5}
.btn.ghost{background:transparent;color:var(--bad-fg);border:1.5px solid currentColor}
.btn.plain{background:transparent;color:var(--accent);border:1.5px solid currentColor}
.steps{list-style:none;margin:0;padding:0;display:grid;grid-template-columns:repeat(6,1fr);gap:6px;counter-reset:s}
.steps li{display:grid;gap:6px;font-size:.8rem;color:var(--muted);text-align:center}
.steps li::before{content:"";height:6px;border-radius:999px;background:var(--line)}
.steps li.done::before{background:var(--accent)}
.steps li.now{color:var(--fg);font-weight:700}
.steps li.now::before{background:var(--accent);box-shadow:0 0 0 3px var(--sky)}
@media (max-width:520px){.steps{grid-template-columns:repeat(3,1fr);row-gap:12px}}
dl{display:grid;grid-template-columns:auto 1fr;gap:6px 16px;margin:0}
dt{color:var(--muted)}dd{margin:0}
table{width:100%;border-collapse:collapse;font-size:.92rem}
th,td{text-align:left;padding:7px 4px;border-bottom:1px solid var(--line);vertical-align:top}
td.r,th.r{text-align:right;white-space:nowrap}
tr.sum td{border-bottom:0;padding-block:4px}
tr.big td{font-family:var(--f-display);font-size:1.15rem;font-weight:600}
label.f{display:grid;gap:4px;font-size:.92rem}
input[type=text],input[type=tel],textarea{font:inherit;font-size:.95rem;color:var(--fg);background:var(--bg);border:1px solid var(--line);border-radius:10px;padding:9px 10px;width:100%}
textarea{min-height:72px;resize:vertical}
details summary{cursor:pointer;font-weight:600}
details[open] summary{margin-bottom:10px}
.row{display:flex;gap:10px;align-items:center;flex-wrap:wrap}
.help{font-size:.88rem;color:var(--muted);text-align:center}
</style>
</head>
<body>
@include('partials.gtm', ['part' => 'body'])
<header><div class="wrap">
  <a href="{{ url('/') }}" data-home><img class="logo" src="{{ asset('assets/cucikarpet-logo.png') }}" alt="cucikarpet.co"></a>
  <nav>
    <a href="{{ url('/') }}#tempah" data-home="#tempah"><span class="ms">Tempah</span><span class="en">Book</span></a>
    <div class="seg" role="group" aria-label="Bahasa / Language">
      <button type="button" id="lang-ms" aria-pressed="true">BM</button>
      <button type="button" id="lang-en" aria-pressed="false">EN</button>
    </div>
  </nav>
</div></header>

<main class="wrap">
@if (! $order)
  <form class="card" method="post" action="{{ route('track.find') }}">
    @csrf
    <div class="eyebrow"><span class="ms">Semak tempahan</span><span class="en">Track your booking</span></div>
    <h1><span class="ms">Di mana karpet saya?</span><span class="en">Where is my rug?</span></h1>
    <p class="muted"><span class="ms">Masukkan no. order (dalam emel anda) dan nombor telefon yang digunakan semasa tempah.</span><span class="en">Enter your order number (in your email) and the phone number you booked with.</span></p>
    @if ($errors->any())<div class="note bad" role="alert">{{ $errors->first() }}</div>@endif
    <label class="f"><span><span class="ms">No. order</span><span class="en">Order number</span></span><input type="text" name="number" required maxlength="20" value="{{ old('number') }}" placeholder="CK-2612-0001" autocapitalize="characters"></label>
    <label class="f"><span><span class="ms">Telefon</span><span class="en">Phone</span></span><input type="tel" name="phone" required maxlength="30" value="{{ old('phone') }}" placeholder="012-345 6789" autocomplete="tel"></label>
    <button class="btn" type="submit"><span class="ms">Semak</span><span class="en">Check</span></button>
  </form>
@else
  @if (session('paid'))
    <div class="note ok" role="status"><b><span class="ms">Deposit diterima. Terima kasih!</span><span class="en">Deposit received. Thank you!</span></b>
      <span class="ms">Kami akan sahkan tempahan anda dan hantar emel.</span><span class="en">We will confirm your booking and email you.</span></div>
  @elseif (session('unpaid') && $order->status === OrderStatus::Deposit)
    <div class="note warn" role="status"><span class="ms">Bayaran belum berjaya. Anda boleh cuba sekali lagi di bawah.</span><span class="en">The payment did not go through. You can try again below.</span></div>
  @elseif (session('cancelled'))
    <div class="note ok" role="status"><span class="ms">Tempahan dibatalkan.</span><span class="en">Booking cancelled.</span></div>
  @endif
  @if ($errors->any())
    <div class="note bad" role="alert"><ul>@foreach ($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div>
  @endif

  <section class="card">
    <div class="row" style="justify-content:space-between">
      <div>
        <div class="eyebrow"><span class="ms">Tempahan</span><span class="en">Booking</span></div>
        <h1 class="num">{{ $order->number }}</h1>
      </div>
      <span class="badge {{ $order->status === OrderStatus::Batal ? 'bad' : ($order->status === OrderStatus::Deposit ? 'warn' : '') }}">{{ $order->status->getLabel() }}</span>
    </div>
    <p class="muted small"><span class="ms">Salam</span><span class="en">Hi</span> {{ $order->customer->name }}</p>

    @if ($order->awaitsDeposit())
      <div class="note warn">
        <b><span class="ms">Bayar deposit {{ $rm($order->deposit_amount) }} untuk menempah slot ini.</span><span class="en">Pay the {{ $rm($order->deposit_amount) }} deposit to hold this slot.</span></b><br>
        @if ($order->status === OrderStatus::Deposit)
        <span class="ms">Slot disimpan sehingga {{ $order->created_at->addMinutes(config('cucikarpet.deposit_hold_minutes'))->format('g:i a') }}. Deposit ditolak daripada jumlah akhir.</span>
        <span class="en">The slot is held until {{ $order->created_at->addMinutes(config('cucikarpet.deposit_hold_minutes'))->format('g:i a') }}. The deposit comes off your final bill.</span>
        @else
        <span class="ms">Deposit ditolak daripada jumlah akhir. Baki dibayar semasa hantar.</span>
        <span class="en">The deposit comes off your final bill. Pay the balance on delivery.</span>
        @endif
      </div>
      <form method="post" action="{{ route('track.pay', $order->tracking_token) }}">@csrf
        <button class="btn" type="submit"><span class="ms">Bayar deposit {{ $rm($order->deposit_amount) }}</span><span class="en">Pay {{ $rm($order->deposit_amount) }} deposit</span></button>
        <p class="small muted" style="margin-top:6px">FPX online banking · SecurePay</p>
      </form>
      @php
        $md = config('cucikarpet.manual_deposit');
        $qr = filled($md['qr'] ?? null) && is_file(public_path($md['qr'])) ? asset($md['qr']) : null;
      @endphp
      @if ($qr || filled($md['account'] ?? null))
        <details class="manual">
          <summary><span class="ms">Tak boleh guna FPX? Bayar dengan DuitNow QR atau pindahan bank</span><span class="en">Can't use FPX? Pay by DuitNow QR or bank transfer</span></summary>
          <ol>
            <li><span class="ms">Imbas QR dengan app bank atau e-wallet anda, atau pindah ke akaun di bawah. Jumlah:</span><span class="en">Scan the QR with your bank or e-wallet app, or transfer to the account below. Amount:</span> <b>{{ $rm($order->deposit_amount) }}</b></li>
            <li><span class="ms">Tulis rujukan:</span><span class="en">Use the reference:</span> <b>{{ $order->number }}</b></li>
            <li><span class="ms">WhatsApp resit kepada kami. Kami sahkan deposit secepat mungkin.</span><span class="en">WhatsApp us the receipt. We confirm the deposit as soon as we can.</span></li>
          </ol>
          @if ($qr)<img src="{{ $qr }}" alt="DuitNow QR" width="240" loading="lazy">@endif
          @if (filled($md['account'] ?? null))
            <p class="acct">{{ $md['bank'] }}<br><b>{{ $md['account'] }}</b><br>{{ $md['holder'] }}</p>
          @endif
          @if ($order->status === OrderStatus::Deposit)
            <p class="small"><span class="ms">Hantar resit sebelum {{ $order->created_at->addMinutes(config('cucikarpet.deposit_hold_minutes'))->format('g:i a') }} supaya slot anda kekal.</span><span class="en">Send the receipt before {{ $order->created_at->addMinutes(config('cucikarpet.deposit_hold_minutes'))->format('g:i a') }} to keep your slot.</span></p>
          @endif
          <a class="btn" href="{{ route('whatsapp', ['text' => 'Salam, ini resit deposit '.$rm($order->deposit_amount).' untuk order '.$order->number]) }}" target="_blank" rel="noopener"><span class="ms">Hantar resit melalui WhatsApp</span><span class="en">Send the receipt on WhatsApp</span></a>
        </details>
      @endif
    @elseif ($order->status === OrderStatus::Batal)
      <div class="note bad">
        <span class="ms">Tempahan ini telah dibatalkan{{ $order->cancel_reason ? ' ('.$order->cancel_reason.')' : '' }}.</span><span class="en">This booking was cancelled.</span>
        @if ($order->deposit_status === DepositStatus::RefundDue)
          <br><span class="ms">Deposit {{ $rm($order->deposit_amount) }} akan dipulangkan ke akaun bank anda dalam 7 hari bekerja.</span><span class="en">Your {{ $rm($order->deposit_amount) }} deposit will be refunded to your bank account within 7 working days.</span>
        @elseif ($order->deposit_status === DepositStatus::Refunded)
          <br><span class="ms">Deposit telah dipulangkan pada {{ $order->refunded_at?->format('j M Y') }}.</span><span class="en">Your deposit was refunded on {{ $order->refunded_at?->format('j M Y') }}.</span>
        @elseif ($order->deposit_status === DepositStatus::Forfeited)
          <br><span class="ms">Pembatalan kurang {{ config('cucikarpet.refund_cutoff_hours') }} jam sebelum pickup: deposit tidak dipulangkan.</span><span class="en">Cancelled less than {{ config('cucikarpet.refund_cutoff_hours') }} hours before pickup: the deposit is not refunded.</span>
        @endif
      </div>
    @else
      <ol class="steps" aria-label="Status">
        @foreach ($steps as $i => [$ms, $en])
          <li class="{{ $i < $current ? 'done' : ($i === $current ? 'now' : '') }}" @if ($i === $current) aria-current="step" @endif><span class="ms">{{ $ms }}</span><span class="en">{{ $en }}</span></li>
        @endforeach
      </ol>
      @if ($order->status === OrderStatus::Baru)
        <p class="small muted"><span class="ms">Kami sedang menyemak tempahan anda dan akan hantar emel pengesahan.</span><span class="en">We are reviewing your booking and will email you a confirmation.</span></p>
      @endif
    @endif

    <dl>
      <dt>Pickup</dt><dd><span class="ms">{{ $date($order->pickup_date) }}</span><span class="en">{{ $dateEn($order->pickup_date) }}</span>{{ $order->pickup_slot ? ' · '.$order->pickup_slot : '' }}</dd>
      @if ($order->delivery_date)<dt><span class="ms">Hantar</span><span class="en">Delivery</span></dt><dd><span class="ms">{{ $date($order->delivery_date) }}</span><span class="en">{{ $dateEn($order->delivery_date) }}</span></dd>@endif
      <dt><span class="ms">Alamat</span><span class="en">Address</span></dt><dd>{{ $order->customer->address }}</dd>
    </dl>
  </section>

  <section class="card">
    <h2 style="font-size:1.1rem"><span class="ms">Karpet &amp; harga</span><span class="en">Rugs &amp; price</span></h2>
    <table>
      <thead><tr><th>Tag</th><th><span class="ms">Karpet</span><span class="en">Rug</span></th><th class="r"><span class="ms">Harga</span><span class="en">Price</span></th></tr></thead>
      <tbody>
      @foreach ($order->items as $item)
        <tr><td class="num">{{ $item->tag }}</td><td>{{ $item->carpetType->name }}<br><span class="small muted">{{ (float) $item->width_ft }} × {{ (float) $item->length_ft }} <span class="ms">kaki</span><span class="en">ft</span> · {{ (float) $item->sqft }} sqft</span></td><td class="r tnum">{{ $rm($item->amount) }}</td></tr>
      @endforeach
      <tr class="sum"><td></td><td><span class="ms">Pickup &amp; hantar</span><span class="en">Pickup &amp; delivery</span></td><td class="r tnum">{{ (float) $order->pickup_fee > 0 ? $rm($order->pickup_fee) : 'Percuma' }}</td></tr>
      <tr class="sum big"><td></td><td><span class="ms">Jumlah</span><span class="en">Total</span></td><td class="r tnum">{{ $rm($order->total) }}</td></tr>
      @if ($order->depositCredit() > 0)
        <tr class="sum"><td></td><td><span class="ms">Deposit dibayar</span><span class="en">Deposit paid</span></td><td class="r tnum">−{{ $rm($order->depositCredit()) }}</td></tr>
      @endif
      @if ($order->status !== OrderStatus::Batal)
        <tr class="sum big"><td></td><td>{!! $order->isPaid() ? '<span class="ms">Dibayar penuh</span><span class="en">Paid in full</span>' : '<span class="ms">Baki semasa hantar</span><span class="en">Balance on delivery</span>' !!}</td><td class="r tnum">{{ $order->isPaid() ? '✓' : $rm($order->balanceDue()) }}</td></tr>
      @endif
      </tbody>
    </table>
    @if ($order->status !== OrderStatus::Batal && $order->status->position() < OrderStatus::Diambil->position())
      <p class="small muted"><span class="ms">Harga akhir disahkan selepas karpet diukur semasa pickup. Baki dibayar semasa hantar: tunai, DuitNow QR atau pindahan bank.</span><span class="en">The final price is confirmed after measuring at pickup. Pay the balance on delivery: cash, DuitNow QR or bank transfer.</span></p>
    @endif
  </section>

  @if (! in_array($order->status, [OrderStatus::Deposit, OrderStatus::Batal], true) && $order->customer->referral_code)
    @php $share = \App\Support\Referral::url($order->customer->referral_code); @endphp
    <section class="card" id="kongsi">
      <h2 style="font-size:1.1rem"><span class="ms">Kongsi dengan kawan</span><span class="en">Share with a friend</span></h2>
      <p class="small muted"><span class="ms">Ada kawan atau keluarga yang perlu cuci karpet? Hantar pautan anda kepada mereka.</span><span class="en">Know someone whose rugs need a wash? Send them your link.</span></p>
      <label class="f"><span><span class="ms">Pautan anda</span><span class="en">Your link</span></span><input type="text" id="share-url" readonly value="{{ $share }}"></label>
      <div class="row">
        <a class="btn" href="https://wa.me/?text={{ rawurlencode('Saya hantar cuci karpet dengan cucikarpet.co. Mereka ambil dan hantar balik ke rumah: '.$share) }}" target="_blank" rel="noopener"><span class="ms">Kongsi di WhatsApp</span><span class="en">Share on WhatsApp</span></a>
        <button class="btn plain" type="button" id="share-copy"><span class="ms">Salin pautan</span><span class="en">Copy link</span></button>
        <span class="small muted" id="share-done" role="status"></span>
      </div>
    </section>
  @endif

  @if ($order->canBeCancelledByCustomer())
    <section class="card">
      <details @if ($errors->has('refund_details') || $errors->has('confirm')) open @endif>
        <summary><span class="ms">Batalkan tempahan</span><span class="en">Cancel booking</span></summary>
        <form method="post" action="{{ route('track.cancel', $order->tracking_token) }}" style="display:grid;gap:12px">@csrf
          @if ($outcome === DepositStatus::RefundDue)
            <p class="small"><span class="ms">Anda membatalkan sekurang-kurangnya {{ config('cucikarpet.refund_cutoff_hours') }} jam sebelum pickup, jadi deposit {{ $rm($order->deposit_amount) }} akan dipulangkan melalui pindahan bank dalam 7 hari bekerja.</span><span class="en">You are cancelling at least {{ config('cucikarpet.refund_cutoff_hours') }} hours before pickup, so the {{ $rm($order->deposit_amount) }} deposit will be refunded by bank transfer within 7 working days.</span></p>
            <label class="f"><span><span class="ms">Bank, no. akaun &amp; nama pemegang akaun</span><span class="en">Bank, account number &amp; account holder</span></span>
              <textarea name="refund_details" maxlength="300" required placeholder="Maybank · 1234 5678 9012 · Aminah binti Ali">{{ old('refund_details') }}</textarea></label>
          @elseif ($outcome === DepositStatus::Forfeited)
            <p class="note warn small"><span class="ms">Pickup kurang {{ config('cucikarpet.refund_cutoff_hours') }} jam lagi. Jika dibatalkan sekarang, deposit {{ $rm($order->deposit_amount) }} tidak dipulangkan.</span><span class="en">Pickup is less than {{ config('cucikarpet.refund_cutoff_hours') }} hours away. If you cancel now, the {{ $rm($order->deposit_amount) }} deposit is not refunded.</span></p>
          @endif
          <label class="row small"><input type="checkbox" name="confirm" value="1" required> <span><span class="ms">Ya, batalkan tempahan {{ $order->number }}.</span><span class="en">Yes, cancel booking {{ $order->number }}.</span></span></label>
          <button class="btn ghost" type="submit"><span class="ms">Batalkan</span><span class="en">Cancel booking</span></button>
        </form>
      </details>
    </section>
  @endif
@endif

  <p class="help"><span class="ms">Ada soalan?</span><span class="en">Questions?</span>
    <a href="{{ route('whatsapp', $order ? ['text' => 'Salam, order '.$order->number] : []) }}" target="_blank" rel="noopener">WhatsApp {{ config('cucikarpet.whatsapp_display') }}</a></p>
</main>

<script>
(function(){
  var lang = "ms";
  try { var s = localStorage.getItem("ck-lang"); if (s === "en" || s === "ms") lang = s; } catch (e) {}
  function setLang(l){
    document.documentElement.lang = l;
    document.getElementById("lang-ms").setAttribute("aria-pressed", l !== "en");
    document.getElementById("lang-en").setAttribute("aria-pressed", l === "en");
    try { localStorage.setItem("ck-lang", l); } catch (e) {}
    document.querySelectorAll("[data-home]").forEach(function(a){
      a.href = (l === "en" ? @json(url('/en')) : @json(url('/'))) + a.getAttribute("data-home");
    });
  }
  document.getElementById("lang-ms").addEventListener("click", function(){ setLang("ms"); });
  document.getElementById("lang-en").addEventListener("click", function(){ setLang("en"); });
  setLang(lang);
  var copy = document.getElementById("share-copy"), url = document.getElementById("share-url");
  if (copy) copy.addEventListener("click", function(){
    var done = function(){ document.getElementById("share-done").textContent = document.documentElement.lang === "en" ? "Copied" : "Disalin"; };
    url.select();
    // The selected text is copied straight away; the newer API is only for browsers that dropped execCommand.
    if (document.execCommand("copy")) done();
    else if (navigator.clipboard) navigator.clipboard.writeText(url.value).then(done, function(){});
  });
})();
</script>
</body>
</html>
