# Notes — "Morocco in September" blog post

Live URL: `/blog/best-places-to-visit-in-morocco-in-september` (published).
Files here:
- `article.html` — **the version to paste in the admin.** It is the live article (copied from the site on
  2026-12-02) with only the 2026-12-02 edits applied. 4,070 words.
- `article.md` — the original, longer July draft (kept for its sourced figures and FAQ wording).

## SEO

| Field | Value |
|---|---|
| Primary keyword | morocco weather september (UK 2,400 / US 320) — changed 2026-11 from "best places to visit in morocco in september" |
| Secondary | marrakech weather september (UK 1,900, rising — monitor), morocco temperature september (UK 210), morocco in september |
| Title / H1 / meta | Set in `config/seo_pages.php` (code overrides the DB title) |
| Category / tags | Travel Guides · Morocco travel, Morocco in September, Sahara Desert, Marrakech, Atlas Mountains, Morocco weather |
| Schema | `BlogPosting` is output by `blog/post-details.blade.php`. No FAQPage markup (Google limits FAQ rich results) |

## Admin update (2026-12-02) — what `article.html` changes vs the live article

The live article had **no temperature figures** (the editor's rewrite dropped them), so the
"temperature" searches it ranks for (#33 UK) were not answered. Changes (+107 words, nothing removed):
- H2 "Morocco Weather in September: What to Expect" → "Morocco Weather in September: Temperatures by Region"
- One sourced temperature sentence each in Inland Cities, Atlantic Coast, Sahara Desert and High Atlas
- H2 "1. Marrakech: Culture, Food and Late-Summer Energy" → "1. Marrakech in September: Weather, Food and Culture",
  plus a short "Marrakech weather in September" paragraph
- The 7 link replacements below. The live article already links to the 6-day Chefchaouen → Marrakech tour.

## Internal links — replaced in `article.html`

The article was written before the November slug changes. 301s cover these, but update the DB body:

| Old link in article | Replace with |
|---|---|
| `/tours/merzouga-desert-tour-from-marrakech-2-days` | `/tours/2-day-desert-tour-from-marrakech-to-merzouga` |
| `/tours/marrakech-desert-tour-3-days-to-merzouga-dunes` | `/tours/3-day-desert-tour-from-marrakech-to-merzouga-dunes` |
| `/tours/sahara-desert-tour-from-marrakech-3-days-to-chigaga` | `/tours/3-day-sahara-desert-tour-from-marrakech-to-chigaga` |
| `/tours?tour_category_slug=tours-from-{city}` (Marrakech, Fes, Casablanca) | `/tours/multi-day/from/{city}-morocco` |
| `/tours?tour_category_slug=tours-from-ouarzazate` | `/locations/ouarzazate-morocco` (its filter page is noindexed) |

All other links (≈25 tours, activities, treks, `/contact`) point to real slugs.
Gaps: no 10-day tour, no Taghazout page, no location pages for Merzouga/Essaouira.

## Possible later expansion

Numbers in the "September at a Glance" table (high/low by region), and FAQs on sea temperature.
Use only sourced figures. Re-check rankings before adding more length (the article is already 4,000+ words).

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
