<?php

namespace App\Console\Commands;

use App\Models\Activity;
use App\Models\Location;
use App\Models\Post;
use App\Models\Tour;
use App\Models\Trekking;
use Carbon\Carbon;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\URL as UrlFacade;
use Spatie\Sitemap\Sitemap;
use Spatie\Sitemap\Tags\Url;

class GenerateSitemap extends Command
{
    protected $signature = 'sitemap:generate';

    protected $description = 'Generate public/sitemap.xml from live tours, activities, treks, locations and blog posts';

    /**
     * Canonical production domain. The sitemap must always advertise this host,
     * regardless of the local APP_URL used while generating.
     */
    private const BASE_URL = 'https://www.authenticmoroccoadventures.com';

    public function handle(): int
    {
        // Force route() to build absolute URLs against the production domain,
        // so a local/staging APP_URL never leaks into the published sitemap.
        UrlFacade::forceRootUrl(self::BASE_URL);
        UrlFacade::forceScheme('https');

        $sitemap = Sitemap::create();

        // Static pages
        $sitemap
            ->add(Url::create(route('home'))->setPriority(1.0)->setChangeFrequency(Url::CHANGE_FREQUENCY_WEEKLY))
            ->add(Url::create(route('front.tours.index'))->setLastModificationDate($this->lastModified('listings', '|'))->setPriority(0.9)->setChangeFrequency(Url::CHANGE_FREQUENCY_WEEKLY))
            ->add(Url::create(route('front.activities.index'))->setLastModificationDate($this->lastModified('pages', 'activities'))->setPriority(0.9)->setChangeFrequency(Url::CHANGE_FREQUENCY_WEEKLY))
            ->add(Url::create(route('front.trekking.index'))->setLastModificationDate($this->lastModified('pages', 'trekking'))->setPriority(0.9)->setChangeFrequency(Url::CHANGE_FREQUENCY_WEEKLY))
            ->add(Url::create(route('front.locations.index'))->setPriority(0.8))
            ->add(Url::create(route('blog.index'))->setPriority(0.8)->setChangeFrequency(Url::CHANGE_FREQUENCY_WEEKLY))
            ->add(Url::create(route('front.about'))->setPriority(0.6))
            ->add(Url::create(route('front.contact'))->setPriority(0.6))
            ->add(Url::create(route('front.help-center'))->setPriority(0.4))
            ->add(Url::create(route('front.terms'))->setPriority(0.3))
            ->add(Url::create(route('front.privacy'))->setPriority(0.3));

        // Tour listing landing pages (/tours/multi-day, /tours/day-trips/from/{city}, ...).
        // Taken from config/seo_pages.php so the sitemap lists exactly the listing
        // pages that have their own SEO text; noindexed ones are left out.
        foreach (config('seo_pages.listings', []) as $key => $seo) {
            if ($this->isNoindex($seo)) {
                continue;
            }

            [$type, $locationSlug] = array_pad(explode('|', $key, 2), 2, '');
            $url = $this->listingUrl($type, $locationSlug);

            if ($url !== null) {
                $sitemap->add(
                    Url::create($url)
                        ->setLastModificationDate($this->lastModified('listings', $key))
                        ->setPriority(0.8)
                        ->setChangeFrequency(Url::CHANGE_FREQUENCY_WEEKLY)
                );
            }
        }

        // Curated collections (/tours/luxury).
        if (! $this->isNoindex(config('seo_pages.collections.luxury', []))) {
            $sitemap->add(
                Url::create(route('front.tours.luxury'))
                    ->setLastModificationDate($this->lastModified('collections', 'luxury'))
                    ->setPriority(0.8)
                    ->setChangeFrequency(Url::CHANGE_FREQUENCY_WEEKLY)
            );
        }

        // Tours
        Tour::query()->select(['slug', 'updated_at'])->cursor()->each(function (Tour $tour) use ($sitemap) {
            $sitemap->add(
                Url::create(route('front.tours.show', $tour->slug))
                    ->setLastModificationDate($this->lastModified('tours', $tour->slug, $tour->updated_at))
                    ->setPriority(0.8)
                    ->setChangeFrequency(Url::CHANGE_FREQUENCY_WEEKLY)
            );
        });

        // Activities
        Activity::query()->select(['slug', 'updated_at'])->cursor()->each(function (Activity $activity) use ($sitemap) {
            $sitemap->add(
                Url::create(route('front.activities.show', $activity->slug))
                    ->setLastModificationDate($this->lastModified('activities', $activity->slug, $activity->updated_at))
                    ->setPriority(0.8)
                    ->setChangeFrequency(Url::CHANGE_FREQUENCY_WEEKLY)
            );
        });

        // Trekking
        Trekking::query()->select(['slug', 'updated_at'])->cursor()->each(function (Trekking $trek) use ($sitemap) {
            $sitemap->add(
                Url::create(route('front.trekking.show', $trek->slug))
                    ->setLastModificationDate($this->lastModified('trekking', $trek->slug, $trek->updated_at))
                    ->setPriority(0.8)
                    ->setChangeFrequency(Url::CHANGE_FREQUENCY_WEEKLY)
            );
        });

        // Locations
        Location::query()->select(['slug', 'updated_at'])->cursor()->each(function (Location $location) use ($sitemap) {
            // Skip locations kept out of the index (e.g. the generic "morocco" page).
            if ($this->isNoindex(config('seo_pages.locations.' . $location->slug, []))) {
                return;
            }

            $sitemap->add(
                Url::create(route('front.locations.show', $location->slug))
                    ->setLastModificationDate($this->lastModified('locations', $location->slug, $location->updated_at))
                    ->setPriority(0.7)
            );
        });

        // Blog posts (published only)
        Post::query()->where('status', 'published')->select(['slug', 'updated_at'])->cursor()->each(function (Post $post) use ($sitemap) {
            $sitemap->add(
                Url::create(route('blog.show', $post->slug))
                    ->setLastModificationDate($this->lastModified('posts', $post->slug, $post->updated_at))
                    ->setPriority(0.6)
            );
        });

        $sitemap->writeToFile(public_path('sitemap.xml'));

        $this->info('sitemap.xml generated at '.public_path('sitemap.xml'));

        return self::SUCCESS;
    }

    /**
     * <lastmod> = the later of the record's updated_at and the date its visible SEO text
     * last changed (config/seo_pages.php: the entry's 'updated', else the group default
     * in 'last_modified'). Titles/H1s live in config, so updated_at alone misses those
     * changes (all 77 products still carried the July 2026 import date).
     */
    private function lastModified(string $group, string $key, $updatedAt = null): Carbon
    {
        $entryKey = $group === 'tours' ? config('seo_pages.aliases.tours.' . $key, $key) : $key;
        $entry = config("seo_pages.$group.$entryKey");

        $configDate = null;
        if (is_array($entry)) {
            $date = $entry['updated'] ?? config("seo_pages.last_modified.$group");
            $configDate = $date ? Carbon::parse($date) : null;
        }

        $recordDate = $updatedAt ? Carbon::parse($updatedAt) : null;

        if ($configDate && $recordDate) {
            return $configDate->greaterThan($recordDate) ? $configDate : $recordDate;
        }

        // Neither known (should not happen: records have timestamps): the group date.
        return $configDate ?? $recordDate ?? Carbon::parse(config("seo_pages.last_modified.$group", '2026-11-12'));
    }

    private function isNoindex(array $seo): bool
    {
        return str_contains(strtolower($seo['robots'] ?? ''), 'noindex');
    }

    /** Absolute URL of a listing key from config/seo_pages.php, or null if it has no clean route. */
    private function listingUrl(string $type, string $locationSlug): ?string
    {
        return match (true) {
            $type === '' && $locationSlug === ''  => null, // /tours itself is already listed above
            $type === 'multi_day' && $locationSlug === '' => route('front.tours.multiDay'),
            $type === 'day_trip' && $locationSlug === ''  => route('front.tours.dayTrips'),
            $type === 'multi_day' => route('front.tours.multiDayFrom', $locationSlug),
            $type === 'day_trip'  => route('front.tours.dayTripsFrom', $locationSlug),
            default => null,
        };
    }
}
