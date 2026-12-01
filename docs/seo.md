# SEO — Authentic Morocco Adventures

One-page summary of all SEO work on authenticmoroccoadventures.com.
Client-facing reports (PDF/DOCX) live outside the repo in
`../Devis & Rapport/03_Rapports_Authentic_Morocco_Adventures/`.

## Timeline

| Date | Work | Result |
|---|---|---|
| 2026-08-26 | Technical audit + fixes (deployed) | Health score 63 → 89. Privacy page (was HTTP 500) created; H1 added to 85 pages; duplicate titles/descriptions removed; `TouristTrip` JSON-LD on 77 products; product → location links 13 → 90; `public/llms.txt` added |
| 2026-11-10 | Keyword research + mapping (Semrush, 3,520 units) | 110 URLs mapped, 1 primary each, 0 duplicates. 1,139 reused keywords + 165 new |
| 2026-11-12 | Implementation (commit `0b57fa8`) | Keyword-based titles/metas/H1s, listing SEO, 301s, sitemap. See below |
| 2026-12-01 | Client report Sept–Nov | Visible on 14 search terms (US+UK), up from 7 |

## How SEO is wired in code

- `config/seo_pages.php` — title, meta description, H1 per page (62 tours, 12 activities,
  3 treks, 7 locations, the September post, 14 listing URLs). Views fall back to DB text.
- `config/tour_slug_redirects.php` — 5 old tour slugs → 301 to new slugs (only when the old slug no longer exists).
- `FrontTourController@index` — unique SEO per `/tours/{type}/from/{city}`; unknown city → 404;
  thin/empty/filtered variants → `noindex,follow`; pagination is self-canonical.
- Blog category/tag/search, `/locations/morocco`, 404 page → `noindex`. `BlogPosting` JSON-LD on posts.
- Fallback route returns a real 404. `public/sitemap.xml` = 105 URLs.
- Tests: `tests/Feature/SeoPagesTest.php`.
- Titles ≤ 60 chars; brand suffix " | Authentic Morocco Adventures" added only when it fits.

## Keyword strategy (owner decisions, 2026-11-10)

AMA and Local Morocco Tours (LMT) are **separate sites** selling the same 77 products.
No keyword is mapped across domains; nothing is redirected or canonicalized between them.

| Intent | Lead site |
|---|---|
| Marrakech activities, Agafay, luxury desert, luxury holidays | **AMA** |
| Day trips (Marrakech, Fes, Casablanca) | **AMA** (recommended; revisit after 90 days of GSC data) |
| "Things to do in Morocco", "Best time to visit Morocco" guides | **AMA** (pages not created yet) |
| Multi-day circuits, 7-day itinerary, custom/family/USA/B2B, Toubkal | **LMT** |

Key AMA primaries (US vol / KD):
- `/` private morocco tours 260 (31) · morocco travel specialists 720 (24)
- `/tours` tours in morocco 590 (29) · `/tours/day-trips` morocco private excursions 140 (45)
- `/tours/multi-day/from/marrakech-morocco` marrakech desert tours 720 (32)
- `/activities/agafay-…-luxury-camp` agafay luxury camp 880 / UK 1,300
- `/trekking` atlas mountain trekking 480 (33)
- September post: morocco weather september UK 2,400 (26)

Rules: no price keywords ("cheap", "price") — the site shows "Contact for price".
Avoid "authentic morocco" phrases (competitor brand authentic-morocco.com).

## Open items

| # | Item | Owner |
|---|---|---|
| 1 | Verify the site in Google Search Console (Domain property via DNS) and submit the sitemap | Client |
| 2 | Real prices (`base_price` is 0) and real reviews → unlocks price/star rich results | Client |
| 3 | "Instant confirmation" text on tour/activity/trek pages, but bookings are emailed requests | Decision |
| 4 | `/test-mail` is a public GET route that sends an email — remove or put behind `auth` | Dev |
| 5 | New pages: "Things to do in Morocco" (5,400), "Best time to visit Morocco" (4,400), luxury landing (390) | Content |
| 6 | September article body (DB) still links to old slugs and `?tour_category_slug=` URLs (301s cover them) | Admin |
| 7 | Local DB is out of sync with production (slugs, posts) | Dev |
| 8 | Auth page titles show the admin theme name | Dev |
