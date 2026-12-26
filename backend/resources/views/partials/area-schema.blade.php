{{-- Structured data for one service area. Points at the Organization on the home page (partials/schema). --}}
@php
    $home = rtrim(config('app.url'), '/').'/';
    $page = $home.'cuci-karpet-'.$slug;
    $schema = ['@context' => 'https://schema.org', '@graph' => [
        [
            '@type' => 'Service',
            '@id' => $page.'#service',
            'name' => 'Cuci karpet '.$area['name'],
            'serviceType' => 'Cuci karpet',
            'description' => $area['description'],
            'url' => $page,
            'provider' => ['@type' => 'Organization', '@id' => $home.'#organization', 'name' => 'cucikarpet.co', 'url' => $home],
            'areaServed' => ['@type' => $area['type'], 'name' => $area['name']],
        ],
        [
            '@type' => 'BreadcrumbList',
            'itemListElement' => [
                ['@type' => 'ListItem', 'position' => 1, 'name' => 'Laman utama', 'item' => $home],
                ['@type' => 'ListItem', 'position' => 2, 'name' => 'Cuci karpet '.$area['name'], 'item' => $page],
            ],
        ],
    ]];
@endphp
<script type="application/ld+json">{!! json_encode($schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) !!}</script>
