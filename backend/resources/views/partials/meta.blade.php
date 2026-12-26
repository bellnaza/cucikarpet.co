{{-- Icons + social share card. Images are built by resources/brand/build.sh. --}}
@php
    $en = ($lang ?? 'ms') === 'en';
    $title ??= $en ? 'Carpet & Rug Cleaning KL & Selangor | cucikarpet.co' : 'Cuci Karpet KL & Selangor: Pickup & Hantar | cucikarpet.co';
    $description ??= $en
        ? 'Rug and portable carpet cleaning in KL & Selangor from RM2 per sq ft. We pick up, clean and deliver back in 5–7 working days. Get a price and book online.'
        : 'Cuci karpet gulung di KL & Selangor dari RM2 sekaki persegi. Kami ambil, cuci & hantar balik, siap 5–7 hari bekerja. Kira harga & tempah online.';
    // Always the one real address (APP_URL), never the host in the request: www. or /index.php would
    // otherwise claim to be the original.
    $base = rtrim(config('app.url'), '/');
    $canonical = $base.'/'.ltrim(request()->path(), '/');
    $v = '?v=1';
@endphp
<link rel="icon" href="{{ asset('favicon.ico') }}{{ $v }}" sizes="32x32">
<link rel="icon" href="{{ asset('favicon.svg') }}{{ $v }}" type="image/svg+xml">
<link rel="apple-touch-icon" href="{{ asset('apple-touch-icon.png') }}{{ $v }}">
<link rel="manifest" href="{{ asset('site.webmanifest') }}">
<meta name="theme-color" content="#082C80">
@unless ($noindex ?? false)
<title>{{ $title }}</title>
<meta name="description" content="{{ $description }}">
<link rel="canonical" href="{{ $canonical }}">
@if ($translated ?? true)
{{-- The same page in the other language. Each must name both, or Google ignores the pair. --}}
<link rel="alternate" hreflang="ms" href="{{ $base }}/">
<link rel="alternate" hreflang="en" href="{{ $base }}/en">
<link rel="alternate" hreflang="x-default" href="{{ $base }}/">
<meta property="og:locale:alternate" content="{{ $en ? 'ms_MY' : 'en_MY' }}">
@endif
<meta property="og:type" content="website">
<meta property="og:site_name" content="cucikarpet.co">
<meta property="og:locale" content="{{ $en ? 'en_MY' : 'ms_MY' }}">
<meta property="og:url" content="{{ $canonical }}">
<meta property="og:title" content="{{ $title }}">
<meta property="og:description" content="{{ $description }}">
<meta property="og:image" content="{{ asset('og-image.png') }}{{ $v }}">
<meta property="og:image:type" content="image/png">
<meta property="og:image:width" content="1200">
<meta property="og:image:height" content="630">
<meta property="og:image:alt" content="{{ $en ? 'cucikarpet.co: we pick up, clean & deliver your rug back. From RM2 per sq ft, KL & Selangor.' : 'cucikarpet.co: kami ambil, cuci & hantar balik karpet anda. Dari RM2 sekaki persegi, KL & Selangor.' }}">
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="{{ $title }}">
<meta name="twitter:description" content="{{ $description }}">
<meta name="twitter:image" content="{{ asset('og-image.png') }}{{ $v }}">
@endunless
