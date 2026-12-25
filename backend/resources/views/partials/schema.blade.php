{{-- Structured data for Google: who we are, the service, its area and prices. Only facts shown on the page:
     no address (we have no public shop), no ratings. --}}
@php
    $en = $lang === 'en';
    $home = rtrim(config('app.url'), '/').'/';
    $schema = ['@context' => 'https://schema.org', '@graph' => [
        [
            '@type' => 'Organization',
            '@id' => $home.'#organization',
            'name' => 'cucikarpet.co',
            'url' => $home,
            'logo' => $home.'icon-512.png',
            'contactPoint' => [
                '@type' => 'ContactPoint',
                'contactType' => 'customer service',
                'telephone' => '+'.config('cucikarpet.whatsapp'),
                'availableLanguage' => ['ms', 'en'],
            ],
        ],
        [
            '@type' => 'WebSite',
            '@id' => $home.'#website',
            'name' => 'cucikarpet.co',
            'url' => $home,
            'inLanguage' => ['ms-MY', 'en-MY'],
            'publisher' => ['@id' => $home.'#organization'],
        ],
        [
            '@type' => 'Service',
            '@id' => $home.'#service',
            'name' => $en ? 'Carpet & rug cleaning with pickup & delivery' : 'Cuci karpet dengan pickup & hantar',
            'serviceType' => $en ? 'Carpet cleaning' : 'Cuci karpet',
            'description' => $en
                ? 'Rugs and portable carpets are picked up from your home, washed, dried and delivered back.'
                : 'Karpet gulung dan portable diambil dari rumah, dicuci, dikeringkan dan dihantar balik.',
            'provider' => ['@id' => $home.'#organization'],
            'areaServed' => [
                ['@type' => 'City', 'name' => 'Kuala Lumpur'],
                ['@type' => 'State', 'name' => 'Selangor'],
            ],
            'hasOfferCatalog' => [
                '@type' => 'OfferCatalog',
                'name' => $en ? 'Rug cleaning prices' : 'Harga cuci karpet',
                'itemListElement' => array_map(fn ($t) => [
                    '@type' => 'Offer',
                    'itemOffered' => [
                        '@type' => 'Service',
                        'name' => $en ? $t['en'].' rug cleaning' : 'Cuci karpet '.$t['ms'],
                        'description' => $en ? $t['den'] : $t['dms'],
                    ],
                    'priceSpecification' => [
                        '@type' => 'UnitPriceSpecification',
                        'price' => number_format($t['rate'], 2, '.', ''),
                        'priceCurrency' => 'MYR',
                        'unitText' => $en ? 'square foot' : 'kaki persegi',
                    ],
                ], $types),
            ],
        ],
    ]];
@endphp
<script type="application/ld+json">{!! json_encode($schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) !!}</script>
