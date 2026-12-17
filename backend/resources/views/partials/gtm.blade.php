{{-- Google Tag Manager. Include twice: ['part' => 'head'] high in <head>, ['part' => 'body'] right after <body>.
     Production only. On a page whose URL holds a secret (e.g. /semak/{token}) pass a clean 'page' URL as well:
     it is pushed to the dataLayer as page_location before GTM loads, and the GA4 tag in GTM reads it from there
     (Data Layer Variable "page_location", default {{Page URL}}). Such a page must also set
     <meta name="referrer" content="strict-origin"> so the next page doesn't report the secret as its referrer. --}}
@php $gtm = app()->isProduction() ? config('cucikarpet.gtm_id') : null; @endphp
@if ($gtm && ($part ?? 'head') === 'head')
@isset($page)
<script>window.dataLayer=window.dataLayer||[];dataLayer.push(@json(['page_location' => $page, 'page_title' => $pageTitle ?? null]));</script>
@endisset
<script>(function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':
new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],
j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src=
'https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);
})(window,document,'script','dataLayer',@json($gtm));</script>
@elseif ($gtm)
<noscript><iframe src="https://www.googletagmanager.com/ns.html?id={{ $gtm }}"
height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>
@endif
