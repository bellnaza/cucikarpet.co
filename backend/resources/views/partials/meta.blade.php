{{-- Icons + social share card. Images are built by resources/brand/build.sh. --}}
@php
    $title ??= 'cucikarpet.co · Cuci karpet gulung KL & Selangor';
    $description ??= 'Cuci karpet gulung & portable di Kuala Lumpur & Selangor. Kami ambil, cuci & hantar balik. Dari RM2 sekaki persegi. Tempah online.';
    $v = '?v=1';
@endphp
<link rel="icon" href="{{ asset('favicon.ico') }}{{ $v }}" sizes="32x32">
<link rel="icon" href="{{ asset('favicon.svg') }}{{ $v }}" type="image/svg+xml">
<link rel="apple-touch-icon" href="{{ asset('apple-touch-icon.png') }}{{ $v }}">
<link rel="manifest" href="{{ asset('site.webmanifest') }}">
<meta name="theme-color" content="#082C80">
@unless ($noindex ?? false)
<link rel="canonical" href="{{ url()->current() }}">
<meta property="og:type" content="website">
<meta property="og:site_name" content="cucikarpet.co">
<meta property="og:locale" content="ms_MY">
<meta property="og:url" content="{{ url()->current() }}">
<meta property="og:title" content="{{ $title }}">
<meta property="og:description" content="{{ $description }}">
<meta property="og:image" content="{{ asset('og-image.png') }}{{ $v }}">
<meta property="og:image:type" content="image/png">
<meta property="og:image:width" content="1200">
<meta property="og:image:height" content="630">
<meta property="og:image:alt" content="cucikarpet.co: kami ambil, cuci &amp; hantar balik karpet anda. Dari RM2 sekaki persegi, KL &amp; Selangor.">
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="{{ $title }}">
<meta name="twitter:description" content="{{ $description }}">
<meta name="twitter:image" content="{{ asset('og-image.png') }}{{ $v }}">
@endunless
