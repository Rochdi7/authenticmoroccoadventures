<?php

namespace Tests\Feature;

use Tests\TestCase;

/**
 * SEO behaviour added with config/seo_pages.php and config/tour_slug_redirects.php.
 * Read-only GET requests against the configured database (no data is written).
 */
class SeoPagesTest extends TestCase
{
    private function titleOf(string $html): string
    {
        preg_match('/<title>(.*?)<\/title>/s', $html, $m);
        return html_entity_decode(trim($m[1] ?? ''), ENT_QUOTES);
    }

    private function metaRobots(string $html): string
    {
        preg_match('/<meta name="robots" content="([^"]*)"/', $html, $m);
        return $m[1] ?? '';
    }

    private function canonical(string $html): string
    {
        preg_match('/<link rel="canonical" href="([^"]*)"/', $html, $m);
        return html_entity_decode($m[1] ?? '', ENT_QUOTES);
    }

    public function test_config_titles_are_unique_and_short(): void
    {
        $titles = [];
        foreach (['tours', 'activities', 'trekking', 'locations', 'posts', 'listings', 'collections'] as $group) {
            foreach (config("seo_pages.$group") as $key => $entry) {
                if (isset($entry['title'])) {
                    $this->assertLessThanOrEqual(60, mb_strlen($entry['title']), "$group/$key title too long");
                    $titles[] = $entry['title'];
                }
                if (isset($entry['description'])) {
                    $this->assertLessThanOrEqual(160, mb_strlen($entry['description']), "$group/$key description too long");
                }
            }
        }
        $this->assertSame(count($titles), count(array_unique($titles)), 'Duplicate SEO titles in config/seo_pages.php');
    }

    public function test_redirect_map_has_no_chains_or_loops(): void
    {
        $map = config('tour_slug_redirects');
        $this->assertCount(5, $map);
        foreach ($map as $old => $new) {
            $this->assertNotSame($old, $new, "Redirect loop for $old");
            $this->assertArrayNotHasKey($new, $map, "Redirect chain: $new is also an old slug");
        }
    }

    public function test_missing_legacy_slug_301s_to_its_replacement(): void
    {
        config(['tour_slug_redirects.legacy-test-slug-for-phpunit' => 'agafay-desert-tour-from-marrakech']);

        $this->get('/tours/legacy-test-slug-for-phpunit')
            ->assertStatus(301)
            ->assertRedirect(route('front.tours.show', 'agafay-desert-tour-from-marrakech'));
    }

    public function test_unknown_tour_slug_is_404(): void
    {
        $this->get('/tours/this-tour-does-not-exist-xyz')->assertStatus(404);
    }

    public function test_unknown_url_is_a_real_404(): void
    {
        $this->get('/this-page-does-not-exist-xyz')->assertStatus(404);
    }

    public function test_city_listing_pages_have_unique_seo(): void
    {
        $urls = [
            '/tours'                                   => '|',
            '/tours/multi-day'                         => 'multi_day|',
            '/tours/day-trips'                         => 'day_trip|',
            '/tours/multi-day/from/marrakech-morocco'  => 'multi_day|marrakech-morocco',
            '/tours/day-trips/from/marrakech-morocco'  => 'day_trip|marrakech-morocco',
            '/tours/multi-day/from/fes-morocco'        => 'multi_day|fes-morocco',
            '/tours/day-trips/from/fes-morocco'        => 'day_trip|fes-morocco',
            '/tours/multi-day/from/casablanca-morocco' => 'multi_day|casablanca-morocco',
            '/tours/day-trips/from/casablanca-morocco' => 'day_trip|casablanca-morocco',
            '/tours/multi-day/from/tangier-morocco'    => 'multi_day|tangier-morocco',
        ];
        $seen = [];
        foreach ($urls as $url => $key) {
            $html = $this->get($url)->assertOk()->getContent();
            $this->assertSame(config("seo_pages.listings.$key.title"), $this->titleOf($html), $url);
            $this->assertStringContainsString(e(config("seo_pages.listings.$key.h1")), $html, "$url H1");
            $this->assertSame('index, follow', $this->metaRobots($html), $url);
            $this->assertSame(url($url), $this->canonical($html), "$url canonical");
            $seen[] = $this->titleOf($html);
        }
        $this->assertSame(count($seen), count(array_unique($seen)));
    }

    public function test_thin_and_empty_listings_are_noindexed(): void
    {
        foreach (['/tours/multi-day/from/agadir-morocco', '/tours/multi-day/from/chefchaouen-morocco',
                  '/tours/multi-day/from/ouarzazate-morocco', '/tours/multi-day/from/morocco',
                  '/tours/day-trips/from/tangier-morocco'] as $url) {
            $html = $this->get($url)->assertOk()->getContent();
            $this->assertSame('noindex, follow', $this->metaRobots($html), $url);
        }
    }

    public function test_unknown_city_listing_is_404(): void
    {
        $this->get('/tours/multi-day/from/not-a-real-city')->assertStatus(404);
    }

    public function test_filtered_listing_is_noindexed_with_clean_canonical(): void
    {
        $html = $this->get('/tours?sort_by=price_low_high')->assertOk()->getContent();
        $this->assertSame('noindex, follow', $this->metaRobots($html));
        $this->assertSame(url('/tours'), $this->canonical($html));
    }

    public function test_pagination_has_self_canonical_and_page_title(): void
    {
        $html = $this->get('/tours?page=2')->assertOk()->getContent();
        $this->assertSame('index, follow', $this->metaRobots($html));
        $this->assertSame(url('/tours') . '?page=2', $this->canonical($html));
        $this->assertStringContainsString('Page 2', $this->titleOf($html));
    }

    public function test_product_pages_use_config_seo(): void
    {
        $cases = [
            ['/tours/agafay-desert-tour-from-marrakech', 'tours.agafay-desert-tour-from-marrakech'],
            ['/activities/agafay-desert-tour-from-marrakech-luxury-camp', 'activities.agafay-desert-tour-from-marrakech-luxury-camp'],
            ['/trekking/3-days-berber-villages-trek', 'trekking.3-days-berber-villages-trek'],
        ];
        foreach ($cases as [$url, $key]) {
            $html = $this->get($url)->assertOk()->getContent();
            $this->assertSame(config("seo_pages.$key.title"), $this->titleOf($html), $url);
            $this->assertStringContainsString(e(config("seo_pages.$key.h1")), $html, "$url H1");
        }
        // The two Agafay pages must not share a title any more.
        $this->assertNotSame(
            config('seo_pages.tours.agafay-desert-tour-from-marrakech.title'),
            config('seo_pages.activities.agafay-desert-tour-from-marrakech-luxury-camp.title')
        );
    }

    public function test_location_pages_use_config_seo_and_catch_all_is_noindexed(): void
    {
        $html = $this->get('/locations/agadir-morocco')->assertOk()->getContent();
        $this->assertSame(config('seo_pages.locations.agadir-morocco.title'), $this->titleOf($html));

        $html = $this->get('/locations/morocco')->assertOk()->getContent();
        $this->assertSame('noindex, follow', $this->metaRobots($html));
    }

    /* ------------------------------------------------ 2026-12-10 additions */

    /** All JSON-LD blocks of a page, decoded. Fails on invalid JSON. */
    private function jsonLd(string $html): array
    {
        preg_match_all('/<script type="application\/ld\+json">(.*?)<\/script>/s', $html, $m);

        return array_map(function ($json) {
            $data = json_decode($json, true);
            $this->assertIsArray($data, 'Invalid JSON-LD: ' . substr($json, 0, 120));
            return $data;
        }, $m[1]);
    }

    private function schemaOfType(string $html, string $type): ?array
    {
        foreach ($this->jsonLd($html) as $block) {
            if (($block['@type'] ?? null) === $type) {
                return $block;
            }
        }
        return null;
    }

    public function test_keyword_changes_are_live_on_tours_and_multi_day(): void
    {
        $html = $this->get('/tours')->assertOk()->getContent();
        $this->assertSame('Morocco Tours | Private Guided Tours & Day Trips', $this->titleOf($html));
        $this->assertStringContainsString('Morocco Tours: Private Guided Tours &amp; Day Trips', $html);
        $this->assertStringContainsString('tours in Morocco', $html, '"tours in morocco" kept as secondary');

        // 2026-12-23: reverted to "sahara desert tours" (proposal P-4) — "morocco desert
        // tours" is LMT's own primary on its desert hub, so the 2026-12-10 swap created a
        // cross-domain duplicate. Kept as secondary instead.
        $html = $this->get('/tours/multi-day')->assertOk()->getContent();
        $this->assertSame('Sahara Desert Tours | Multi-Day Morocco Trips', $this->titleOf($html));
        $this->assertStringContainsString('Multi-Day Sahara Desert Tours in Morocco', $html);
        $this->assertStringContainsString('Morocco desert tours', $html, '"morocco desert tours" kept as secondary');
    }

    public function test_listing_hubs_show_copy_faq_and_schema_on_page_one_only(): void
    {
        $hubs = [
            '/tours'                                  => 'listings.|',
            '/tours/multi-day'                        => 'listings.multi_day|',
            '/tours/multi-day/from/marrakech-morocco' => 'listings.multi_day|marrakech-morocco',
            '/tours/day-trips'                        => 'listings.day_trip|',
            '/tours/day-trips/from/marrakech-morocco' => 'listings.day_trip|marrakech-morocco',
            '/activities'                             => 'pages.activities',
            '/trekking'                               => 'pages.trekking',
        ];
        foreach ($hubs as $url => $key) {
            $content = config("seo_content.$key");
            $this->assertNotEmpty($content, "no copy configured for $url");
            $html = $this->get($url)->assertOk()->getContent();

            foreach ($content['sections'] as $section) {
                $this->assertStringContainsString(e($section['h2']), $html, "$url missing H2 {$section['h2']}");
            }

            $faq = $this->schemaOfType($html, 'FAQPage');
            $this->assertNotNull($faq, "$url FAQPage");
            $this->assertCount(count($content['faq']), $faq['mainEntity']);
            foreach ($content['faq'] as $item) {
                // FAQ markup must match visible text.
                $this->assertStringContainsString(e($item['q']), $html);
            }

            $crumbs = $this->schemaOfType($html, 'BreadcrumbList');
            $this->assertNotNull($crumbs, "$url BreadcrumbList");
            $this->assertSame('Home', $crumbs['itemListElement'][0]['name']);

            // ?page=2 must not repeat the copy (duplicate content) nor the FAQ schema.
            $page2 = $this->get($url . '?page=2')->getContent();
            $this->assertStringNotContainsString(e($content['sections'][0]['h2']), $page2, "$url?page=2 repeats copy");
            $this->assertNull($this->schemaOfType($page2, 'FAQPage'));
        }
    }

    public function test_luxury_page_is_a_real_indexable_landing_page(): void
    {
        $html = $this->get('/tours/luxury')->assertOk()->getContent();

        $this->assertSame(config('seo_pages.collections.luxury.title'), $this->titleOf($html));
        $this->assertStringContainsString(e(config('seo_pages.collections.luxury.h1')), $html);
        $this->assertSame('index, follow', $this->metaRobots($html));
        $this->assertSame(url('/tours/luxury'), $this->canonical($html));

        // At least the explicitly luxury products are listed (old local slugs resolve via aliases).
        $this->assertGreaterThanOrEqual(3, substr_count($html, 'class="tourCard -type-1'), 'too few tours on /tours/luxury');

        // Substantial original copy, not a keyword stub.
        $copy = collect(config('seo_content.luxury.sections'))
            ->flatMap(fn ($s) => array_merge($s['p'] ?? [], $s['list'] ?? [], $s['p_after'] ?? []))
            ->implode(' ');
        $this->assertGreaterThan(700, str_word_count(\App\Support\SeoText::plain($copy)), 'luxury copy too thin');

        $this->assertNotNull($this->schemaOfType($html, 'FAQPage'));
        $this->assertNotNull($this->schemaOfType($html, 'BreadcrumbList'));

        // Query-string variants are not indexable.
        $this->assertSame('noindex, follow', $this->metaRobots($this->get('/tours/luxury?sort_by=price_low_high')->getContent()));
    }

    public function test_location_cards_show_new_tour_instead_of_empty_rating(): void
    {
        $html = $this->get('/locations/marrakech-morocco')->assertOk()->getContent();
        $text = preg_replace('/\s+/', ' ', strip_tags($html));

        $this->assertDoesNotMatchRegularExpression('/0\.0 \(0\)/', $text, '"0.0 (0)" still rendered');
        $this->assertStringContainsString('New tour', $text);
    }

    public function test_location_pages_show_destination_copy_and_breadcrumbs(): void
    {
        foreach (array_keys(config('seo_content.locations')) as $slug) {
            $html = $this->get("/locations/$slug")->assertOk()->getContent();
            $this->assertStringContainsString(e(config("seo_content.locations.$slug.sections.0.h2")), $html, $slug);
            $this->assertNotNull($this->schemaOfType($html, 'BreadcrumbList'), "$slug BreadcrumbList");
        }
    }

    public function test_product_pages_have_breadcrumb_schema(): void
    {
        foreach (['/tours/agafay-desert-tour-from-marrakech', '/activities/agafay-desert-tour-from-marrakech-luxury-camp',
                  '/trekking/3-days-berber-villages-trek'] as $url) {
            $crumbs = $this->schemaOfType($this->get($url)->assertOk()->getContent(), 'BreadcrumbList');
            $this->assertNotNull($crumbs, $url);
            $this->assertCount(3, $crumbs['itemListElement'], $url);
        }
    }

    /**
     * Every link in config/seo_content.php must point at a page that exists in
     * production: a configured product/location slug or a configured listing.
     * (The local DB uses some old slugs, so this checks the config, not the DB.)
     */
    public function test_seo_content_links_point_at_known_production_urls(): void
    {
        $known = ['/tours', '/tours/multi-day', '/tours/day-trips', '/tours/luxury', '/activities', '/trekking', '/locations'];
        foreach (['tours', 'activities', 'trekking', 'locations'] as $group) {
            foreach (array_keys(config("seo_pages.$group")) as $slug) {
                $known[] = "/$group/$slug";
            }
        }
        foreach (array_keys(config('seo_pages.listings')) as $key) {
            [$type, $city] = explode('|', $key);
            if ($type !== '' && $city !== '') {
                $known[] = '/tours/' . ($type === 'day_trip' ? 'day-trips' : 'multi-day') . "/from/$city";
            }
        }

        $strings = [];
        $config = config('seo_content');
        array_walk_recursive($config, function ($v) use (&$strings) {
            if (is_string($v)) {
                $strings[] = $v;
            }
        });

        $paths = collect($strings)->flatMap(fn ($s) => \App\Support\SeoText::paths($s))->unique();
        $this->assertGreaterThan(40, $paths->count());
        foreach ($paths as $path) {
            $this->assertContains($path, $known, "Dead or unknown link in config/seo_content.php: $path");
        }
    }

    public function test_seo_text_markup_is_escaped_and_internal_only(): void
    {
        $html = (string) \App\Support\SeoText::html('<script>x</script> **bold** [ok](/tours) [bad](https://evil.example) [js](javascript:alert(1))');
        $this->assertStringNotContainsString('<script>', $html);
        $this->assertStringContainsString('<strong>bold</strong>', $html);
        $this->assertStringContainsString('href="' . url('/tours') . '"', $html);
        $this->assertStringNotContainsString('href="https://evil.example"', $html);
        $this->assertStringNotContainsString('href="javascript', $html);
    }
}
