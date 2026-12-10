{{-- Long-form copy + FAQ from config/seo_content.php (listing hubs, luxury, locations).
     $content: ['sections' => [['h2', 'p' => [], 'list' => [], 'p_after' => []]], 'faq' => [['q', 'a']]] ('p'/'p_after' may also be a single string)
     Uses theme classes only (text-30, mt-20, ulList, accordion -simple, line). --}}
@if (!empty($content['sections']) || !empty($content['faq']))
    <div class="line mt-60 mb-60"></div>

    <div>
        @foreach ($content['sections'] ?? [] as $section)
            <h2 class="text-30 {{ $loop->first ? '' : 'mt-40' }}">{{ $section['h2'] }}</h2>

            @foreach ((array) ($section['p'] ?? []) as $paragraph)
                <p class="mt-20">{{ \App\Support\SeoText::html($paragraph) }}</p>
            @endforeach

            @if (!empty($section['list']))
                <ul class="ulList mt-20">
                    @foreach ($section['list'] as $item)
                        <li class="mt-10">{{ \App\Support\SeoText::html($item) }}</li>
                    @endforeach
                </ul>
            @endif

            @foreach ((array) ($section['p_after'] ?? []) as $paragraph)
                <p class="mt-20">{{ \App\Support\SeoText::html($paragraph) }}</p>
            @endforeach
        @endforeach

        @if (!empty($content['faq']))
            <h2 class="text-30 mt-40">Frequently asked questions</h2>

            <div class="accordion -simple row y-gap-20 mt-30 js-accordion">
                @foreach ($content['faq'] as $faq)
                    <div class="col-12">
                        <div class="accordion__item px-20 py-15 border-1 rounded-12">
                            <div class="accordion__button d-flex items-center justify-between">
                                <div class="button text-16 text-dark-1">{{ $faq['q'] }}</div>

                                <div class="accordion__icon size-30 flex-center bg-light-2 rounded-full">
                                    <i class="icon-plus" aria-hidden="true"></i>
                                    <i class="icon-minus" aria-hidden="true"></i>
                                </div>
                            </div>

                            <div class="accordion__content">
                                <div class="pt-20">
                                    <p>{{ \App\Support\SeoText::html($faq['a']) }}</p>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            @push('schema')
                @php
                    $faqSchema = [
                        '@context'   => 'https://schema.org',
                        '@type'      => 'FAQPage',
                        'mainEntity' => array_map(fn ($faq) => [
                            '@type'          => 'Question',
                            'name'           => $faq['q'],
                            'acceptedAnswer' => ['@type' => 'Answer', 'text' => \App\Support\SeoText::plain($faq['a'])],
                        ], $content['faq']),
                    ];
                @endphp
                <script type="application/ld+json">{!! json_encode($faqSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
            @endpush
        @endif
    </div>
@endif
