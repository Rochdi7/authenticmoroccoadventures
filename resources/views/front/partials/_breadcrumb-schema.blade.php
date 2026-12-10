{{-- BreadcrumbList JSON-LD. $crumbs: [['name' => 'Home', 'url' => url('/')], ...].
     The last crumb is the current page; Google allows it without an item URL,
     but we keep the URL for consistency. --}}
@if (!empty($crumbs))
    @push('schema')
        @php
            $breadcrumbSchema = [
                '@context'        => 'https://schema.org',
                '@type'           => 'BreadcrumbList',
                'itemListElement' => array_map(fn ($crumb, $i) => [
                    '@type'    => 'ListItem',
                    'position' => $i + 1,
                    'name'     => $crumb['name'],
                    'item'     => $crumb['url'],
                ], array_values($crumbs), array_keys(array_values($crumbs))),
            ];
        @endphp
        <script type="application/ld+json">{!! json_encode($breadcrumbSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
    @endpush
@endif
