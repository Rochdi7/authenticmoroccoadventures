# Notes — "Morocco in September" blog post

Live URL: `/blog/best-places-to-visit-in-morocco-in-september` (published).
Files here: `article.md` (body), `article.html` / `article-styled.html` (paste-ready HTML).

## SEO

| Field | Value |
|---|---|
| Primary keyword | morocco weather september (UK 2,400 / US 320) — changed 2026-11 from "best places to visit in morocco in september" |
| Secondary | marrakech weather september (UK 1,300), morocco in september |
| Title / H1 / meta | Set in `config/seo_pages.php` (code overrides the DB title) |
| Category / tags | Travel Guides · Morocco travel, Morocco in September, Sahara Desert, Marrakech, Atlas Mountains, Morocco weather |
| Schema | `BlogPosting` is output by `blog/post-details.blade.php`. No FAQPage markup (Google limits FAQ rich results) |

## Internal links — to fix in the admin

The article was written before the November slug changes. 301s cover these, but update the DB body:

| Old link in article | Replace with |
|---|---|
| `/tours/merzouga-desert-tour-from-marrakech-2-days` | `/tours/2-day-desert-tour-from-marrakech-to-merzouga` |
| `/tours/marrakech-desert-tour-3-days-to-merzouga-dunes` | `/tours/3-day-desert-tour-from-marrakech-to-merzouga-dunes` |
| `/tours/sahara-desert-tour-from-marrakech-3-days-to-chigaga` | `/tours/3-day-sahara-desert-tour-from-marrakech-to-chigaga` |
| `/tours?tour_category_slug=tours-from-{city}` | `/tours/multi-day/from/{city}-morocco` |

All other links (≈25 tours, activities, treks, `/contact`) point to real slugs.
Gaps: no 10-day tour, no Taghazout page, no location pages for Merzouga/Essaouira.

## Planned expansion (not done)

Add a "Weather at a glance" table by region (high/low, rain days, sea temp), a "Marrakech
weather in September" H2, desert night temps, and FAQs (How hot is Marrakech? Does it rain?
Is the Sahara too hot? Sea temperature?). Use only sourced figures.

## Sources (checked 2026-07-16)

Weather Spark (Marrakech, Fes) · weather-and-climate.com (Merzouga) · Climates to Travel (Essaouira) ·
kimkim (Sahara) · Responsible Travel + Bucket List Co. (Atlas/Toubkal) · chauen.info (Chefchaouen) ·
UNESCO (Aït Benhaddou, whc.unesco.org/en/list/444).
Festival/Mawlid dates were left out on purpose (they change every year).

## Images

Hero: `best-places-morocco-september-hero.webp` (Todra Gorge + title overlay).
One image per section, filename pattern `{place}-{subject}.webp`, e.g. `jemaa-el-fna-marrakech-evening.webp`,
`camel-trek-erg-chebbi-merzouga.webp`, `chefchaouen-blue-medina-alley.webp`. Alt text describes the scene;
use original or licensed photos only.
