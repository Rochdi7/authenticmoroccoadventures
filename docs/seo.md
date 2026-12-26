# SEO — Authentic Morocco Adventures

One-page summary of all SEO work on authenticmoroccoadventures.com.
Client-facing reports (PDF/DOCX) live outside the repo in
`../../Clients/LocalMoroccoTours/Devis & Rapport/03_Rapports_Authentic_Morocco_Adventures/`.

## Timeline

| Date | Work | Result |
|---|---|---|
| 2026-08-26 | Technical audit + fixes (deployed) | Health score 63 → 89. Privacy page (was HTTP 500) created; H1 added to 85 pages; duplicate titles/descriptions removed; `TouristTrip` JSON-LD on 77 products; product → location links 13 → 90; `public/llms.txt` added |
| 2026-11-10 | Keyword research + mapping (Semrush, 3,520 units) | 110 URLs mapped, 1 primary each, 0 duplicates. 1,139 reused keywords + 165 new |
| 2026-11-12 | Implementation (commit `0b57fa8`) | Keyword-based titles/metas/H1s, listing SEO, 301s, sitemap. See below |
| 2026-12-01 | Client report Sept–Nov | Visible on 14 search terms (US+UK), up from 7 |
| 2026-12-02 | Keyword revalidation (560 units) + small fixes | 0 primaries replaced, 1 secondary removed, 3 added; sitemap script fixed. See below |
| 2026-12-10 | Traffic investigation (1,800 units), no changes made | GSC "0 indexed" = wrong property (non-www URL-prefix; site 301s to www). Real causes: AS 2 / spam links, thin hubs, no prices/reviews. Proposals await approval. Report: `../../Clients/LocalMoroccoTours/Devis & Rapport/03_…/2026-12_December_SEO_Investigation_EN.md` |
| 2026-12-10 | Approved fixes implemented and **deployed 2026-12-10** (commits `3fea9bf`, `f3e3bd8`; 4,140 units) | 2 primaries changed, `/tours/luxury` created, copy + FAQ on 7 hubs + luxury, copy on 7 destinations, breadcrumb schema, sitemap lastmod, GA4 lead events, `/test-mail` gated, login pages noindexed. See below. Report: `../../Clients/LocalMoroccoTours/Devis & Rapport/03_…/2026-12_December_SEO_Implementation_EN.md` |
| 2026-12-13 | English keyword research & traffic recovery study (2,450 units), research only, no site changes | 134-keyword map (US/UK/CA/AU), competitor gap, technical audit, 30/60/90 roadmap. New: bingbot 403, unverified Tripadvisor badge, old brand in `/trekking` media text. Folder: `docs/seo/english-keyword-research-2026-12/` (start with `00-executive-summary.md`). 2026-12-14: research approved; trust evidence, Bing 403, GSC steps and the implementation proposal in `11-implementation-preparation.md` (nothing implemented) |
| 2026-12-23 | Implemented proposals P-1, P-2, P-3, P-5, P-6, P-9 from `11-implementation-preparation.md` (0 Semrush units — reused the 12-13 research), committed locally, **not yet deployed** | Decision 3 confirmed (AMA leads day trips) unlocked P-2/P-6. P-4 decided: reverted `/tours/multi-day` to "sahara desert tours" (was "morocco desert tours", a cross-domain duplicate of LMT's own hub primary) — "morocco desert tours" kept as secondary. P-7/P-8 stay held (identical LMT primaries). Changes: `/tours/multi-day/from/marrakech-morocco` comparison block + FAQ; day-trips hub co-primary title; `/tours/luxury` meta + H2 rename + added to Tours nav menu; homepage meta adds "private tour morocco"/"private driver morocco"; Ourika day trip retargeted to "atlas mountains day trip from marrakech"; Fes↔Marrakech 3-day/4-day cannibalization fixed. `tests/Feature/SeoPagesTest.php` updated for the P-4 reversion; full suite green except the pre-existing `ToursDataParserTest` failure. |

## How SEO is wired in code

- `config/seo_pages.php` — title, meta description, H1 per page (62 tours, 12 activities,
  3 treks, 7 locations, the September post, 14 listing URLs). Views fall back to DB text.
- `config/tour_slug_redirects.php` — 5 old tour slugs → 301 to new slugs (only when the old slug no longer exists).
- `FrontTourController@index` — unique SEO per `/tours/{type}/from/{city}`; unknown city → 404;
  thin/empty/filtered variants → `noindex,follow`; pagination is self-canonical.
- Blog category/tag/search, `/locations/morocco`, 404 page → `noindex`. `BlogPosting` JSON-LD on posts.
- Fallback route returns a real 404.
- `public/sitemap.xml` is rebuilt nightly (03:00) by `php artisan sitemap:generate`. Since 2026-12-02 it
  includes the indexable listing pages from `config/seo_pages.php` and skips anything marked `noindex`.
- `config/seo_content.php` — long-form copy (+ FAQ, except on locations) shown under the cards on page 1 of `/tours`, `/tours/multi-day`,
  `/tours/day-trips`, the Marrakech desert and excursion hubs, `/tours/luxury`, `/activities`, `/trekking` and 7 `/locations/*` pages. Markup: `[text](/path)` (internal only) and
  `**bold**`, rendered by `App\Support\SeoText` + `partials/_seo-content` (FAQPage JSON-LD only for these unique FAQs).
- `partials/_breadcrumb-schema` — BreadcrumbList on listings, destinations and all product pages.
- Sitemap `lastmod` = the later of the record's `updated_at` and the SEO date in `config/seo_pages.php`
  (`last_modified` group dates, or an entry's `updated`). **When you change SEO text, bump that date.**
- Tests: `tests/Feature/SeoPagesTest.php`.
- Titles ≤ 60 chars; brand suffix " | Authentic Morocco Adventures" added only when it fits. Descriptions ≤ 160.

## Keyword strategy (owner decisions, 2026-11-10)

AMA and Local Morocco Tours (LMT) are **separate sites** selling the same 77 products.
No keyword is mapped across domains; nothing is redirected or canonicalized between them.

| Intent | Lead site |
|---|---|
| Marrakech activities, Agafay, luxury desert, luxury holidays | **AMA** |
| Day trips (Marrakech, Fes, Casablanca) | **AMA** (recommended; revisit after 90 days of GSC data) |
| "Things to do in Morocco", "Best time to visit Morocco" guides | **AMA** (pages not created yet) |
| Multi-day circuits, 7-day itinerary, custom/family/USA/B2B, Toubkal hub, "atlas mountains trek" | **LMT** |

Rules: no price keywords ("cheap", "price") — the site shows "Contact for price".
Avoid "authentic morocco" phrases (competitor brand authentic-morocco.com).

## Revalidation — 2026-12-02

**Data labels.** *Nov* = Semrush, cached from 2026-11-09/10. *Dec* = Semrush, pulled 2026-12-02 (verified).
*Pos.* = Semrush organic snapshot, late Nov 2026 (no Search Console access). Volumes are monthly averages;
the 12-month trend was used to spot spikes. Format: US / UK.

| Keyword | Page | Nov | Dec (verified) | KD now | Pos. | Lead value | Decision |
|---|---|---|---|---|---|---|---|
| private morocco tours | `/` | 260 / 90 | 260 / – | 31 | – | High | KEEP |
| morocco private tours | `/` (sec.) | 480 / 110 | 480 / – | 38 | – | High | KEEP |
| morocco travel specialists | `/` (sec.) | 720 / – | 720 / – | 19 | – | Low | **REMOVE** — trend ≈ 0 in 9 of 12 months (2-month spike). Homepage copy left unchanged |
| tours in morocco | `/tours` | 590 / 210 | 590 / – | 29 | – | High | KEEP |
| sahara desert tours | `/tours/multi-day` | 260 / 110 | 260 / – | 38 | – | Med | KEEP (erratic trend, monitor) |
| morocco private excursions | `/tours/day-trips` | 140 / – | 140 / – | 45 | – | Med | KEEP |
| marrakech desert tours | Marrakech multi-day | 720 / 390 | 720 / – | 32→27 | – | High | KEEP (easier now) |
| marrakech excursions | Marrakech day trips | 140 / 880 | 140 / 880 | 22 / 24 | – | High | KEEP |
| marrakech activities | `/activities` | 70 / 390 | – / 390 | 22 | – | Med | KEEP |
| agafay luxury camp | Agafay camp | 880 / 1,300 | 880 / 1,300 | 30 / 25 | – | High | KEEP |
| hammam marrakech | Hammam | 480 / 1,300 | 480 / 1,300 | 27 / 23 | – | High | KEEP |
| marrakech hot air balloon | Balloon | 110 / 1,600 | 110 / 1,300 | 23 / 12→34 | – | High | KEEP (UK harder now) |
| quad biking marrakech | Quad | 40 / 480 | – / 480 | 25 | – | Med | KEEP |
| marrakech camel ride | Camel ride | 140 / 320 | 140 / – | 21→14 | #38 US* | Med | KEEP |
| marrakech food tour | Food tour | 140 / 140 | 140 / – | 25 | #60 US | Med | KEEP |
| marrakech to fes desert tour | 3-day tour | 210 / 90 | 210 / – | 19 | – | High | KEEP |
| erg chigaga | 3-day Chigaga | 260 / 210 | 260 / – | 19 | – | Med | KEEP |
| tangier to chefchaouen | 2-day Tangier | 390 / 480 | 390 / – | 14 | – | Med | KEEP |
| chefchaouen to marrakech | 6-day Chefchaouen | 210 / 210 | 210 / 210 | 15→9 / 22 | **#17 UK*** | Med | KEEP — closest to page 1 |
| toubkal trek | 3-day summit trek | 210 / 590 | 170 / 590 | 10 / 38 | – | High | KEEP (US −19%: normal variation) |
| atlas mountain trekking | `/trekking` | 480 / 320 | 480 / 320 | 36 / 31 | – | Med | KEEP — US figure is one Nov-2025 spike, but UK demand is steady |
| trekking in morocco | `/trekking` (sec.) | – | 90 / 320 (steady) | 20 / 25 | – | Med | **ADD** |
| morocco hiking tours | `/trekking` (sec.) | – | 170 / 90 (steady) | 18 / 12 | – | High | **ADD** |
| morocco weather september | Sept. post | 320 / 2,400 | 320 / 2,400 | 20 / 26 | – | Low–Med | KEEP |
| marrakech weather september | Sept. post (sec.) | 50 / 1,300 | – / **1,900** | 29 | – | Low–Med | KEEP, promoted to its own H2 |
| morocco temperature september | Sept. post (sec.) | – | – / 210 | 24 | #33 UK | Low–Med | **ADD** (already ranking) |
| september weather in morocco / morocco in september | Sept. post | – / 320 | 170 / 320 | 15–18 | #23 US, #56–72 | Low–Med | KEEP |

\* Ranks for a close variant: "camel excursion marrakech" (US 50), "chefchaouen morocco to marrakech" (UK 140).
Also ranking: "agafay desert tours from marrakech" #60 US (Agafay day trip), "adventure morocco tours" #81 UK (`/tours`).

**Not re-checked:** the other ~70 product/location primaries. Their Nov data is 3 weeks old and Semrush
volumes are 12-month averages, so a re-pull would only cost units. **No primary keyword was replaced**: none
lost meaningful volume, and 3 weeks after go-live is too early to judge rankings (Google needs 4–8 weeks).

### Semrush usage (2026-12-02)

| Call | Units |
|---|---:|
| `resource_organic` US (10 rows) + UK (4 rows): current rankings | 140 |
| `phrase_these` US (20 keywords) + UK (10): top commercial primaries | 300 |
| `phrase_these` US + UK (6 each): `/trekking` alternatives after the spike finding | 120 |
| **Total** | **560** (Nov research: 3,520). Balance left: 41,970 |

### Ranking opportunities (in order)

1. **September post** — ranks #23–72 for 5 weather queries (UK 2,400 + 1,900 + 320 + 210).
   Updated `content-drafts/morocco-in-september/article.html` → paste in the admin (see `notes.md`).
2. **6-day Chefchaouen → Marrakech tour** — #17 UK, KD down to 9 (US). The live article already links to it.
   Admin: add a route paragraph to the overview (drive stages, distances), because the query is partly "how to get there".
3. **9 city listing pages** — were being dropped from the sitemap every night (fixed, needs deploy).
4. Camel ride / food tour / Agafay — ranking 38–80; no change, wait for re-crawl.
5. **Authority** — a new domain with no measured backlinks; KD 25–38 terms need links: Google Business
   Profile, Tripadvisor listing, a few travel directories.

### Implemented 2026-12-02 — deployed 2026-12-02 (commit `ea1713b`)

**Verified live after deploy:** sitemap valid XML, 105 URLs, all 105 return 200 with no `noindex`; 9 listing pages present; `/locations/morocco` and the thin filter pages excluded (still 200 + `noindex, follow`); new `/trekking` and September meta descriptions live.

| File | Change |
|---|---|
| `app/Console/Commands/GenerateSitemap.php` | Adds the 9 indexable listing pages; skips `noindex` locations (`/locations/morocco`). Verified locally |
| `resources/views/front/trekking/trekking-list.blade.php` | Meta/OG description adds "hiking tours" (151 chars). Title/H1 unchanged |
| `config/seo_pages.php` | September post description mentions "temperatures" + "best places to visit" (152 chars) |
| `content-drafts/morocco-in-september/article.html` | Paste-ready copy of the **live** article (it had no temperature figures) with: H2s "…Temperatures by Region" and "Marrakech in September: Weather, Food and Culture"; 4 sourced temperature sentences + a Marrakech weather paragraph (+107 words, nothing removed); 7 old/query links fixed. Needs a manual paste in the admin |

**Live baseline before deploy (2026-12-02):** all key pages 200; live sitemap had 97 URLs, none of the 9
listing pages, and still listed the noindexed `/locations/morocco`.

**Deploy procedure (Hostinger, password SSH via PuTTY):** app in `~/domains/authenticmoroccoadventures.com/ama-app`,
a git clone of `main`. The server has local edits (`tours-data.md`, `public/sitemap.xml`, storage `.gitignore`s,
Google verification file) that no deployed commit touches, so `git pull --ff-only` is safe. No composer or migration step needed.

Tests: 47 passed, 1 failed — `ToursDataParserTest` expects 61 programs with images, but `tours-data.md`
now has 77 (changed in commit `44f5951`). Already failing before this work; unrelated to SEO.

## Implemented 2026-12-10 — deployed 2026-12-10

**Verified live after deploy:** sitemap 106 URLs, all 200 (16 lastmod 2026-12-10, 81 2026-11-12); `/tours/luxury` 200 with 5 tours;
new titles/H1s + BreadcrumbList/FAQPage on the 7 hubs and luxury; Marrakech destination shows "New tour", no "0.0 (0)";
`/login` noindex + brand title; GA4 click tracking present; `/test-mail` → 302 to login.

Backup: tag + branch `backup/pre-seo-2026-12-10` (= `034ee19`). Work on `seo/2026-12-approved-fixes`, uncommitted.

| Page | Before | After |
|---|---|---|
| `/tours` | Primary *tours in morocco*. Title "Tours in Morocco \| Private Guided Tours & Day Trips", H1 "Private Guided Tours in Morocco" | Primary **morocco tours** (2,900 / 1,900, KD 38 / 25), *tours in morocco* kept as secondary. Title "Morocco Tours \| Private Guided Tours & Day Trips", H1 "Morocco Tours: Private Guided Tours & Day Trips". +466 words, FAQ |
| `/tours/multi-day` | Primary *sahara desert tours*. Title "Sahara Desert Tours & Multi-Day Morocco Trips" | Primary **morocco desert tours** (390 / 390, KD 31 / 27), *sahara desert tours* kept. Title "Morocco Desert Tours \| Multi-Day Sahara Trips", H1 "Multi-Day Morocco Desert Tours to the Sahara". +487 words, FAQ |
| `/tours/multi-day/from/marrakech-morocco` | Primary unchanged (*marrakech desert tours*) | Description leads with *Sahara desert tours from Marrakech*. +751 words, FAQ |
| `/tours/luxury` (new) | – | Primary **morocco luxury tours** (390 / 50, KD 26). 5 curated private tours, +994 words, FAQ. Linked from `/tours` and `/tours/multi-day` copy; in sitemap |
| `/tours/day-trips`, Marrakech excursions, `/activities`, `/trekking` | 1–2 intro sentences | Keywords unchanged. +326–367 words each, FAQ, BreadcrumbList |
| 7 `/locations/*` | 24–42 unique words; tour cards showed "0.0 (0)" | +172–228 words each (things to do, getting there, how long to stay); "New tour" label when there are no reviews |
| 5-day luxury tour | – | Description adds *luxury Morocco desert tour* |
| All products | No breadcrumb schema | BreadcrumbList |

Old values are kept as comments in `config/seo_pages.php`. Every fact in the copy comes from the product pages.
Not added: FAQPage on product pages (same 8 questions on every product).

**Search intent (Semrush SERPs, 10 Dec):** "morocco tours" = operator catalogue pages (matches `/tours`);
"morocco desert tours" = small Moroccan operators' desert-tour listings (matches `/tours/multi-day`).

**Backlinks (10 Dec):** 142 referring domains, AS 2. They are **unsolicited automated spam**: link-seller ad anchors
("proven contextual link placements for authenticmoroccoadventures.com…", "…with fiverr"), casino/escort/gift-card `.shop/.online` sites,
growth Jul 14 → Nov 142 domains. No sign of a paid PBN or package. **No disavow** (Google ignores these); revisit only on a manual action.

**Also fixed:** `/test-mail` now needs login (was a public GET sending mail; URL kept). Login/register/password pages: title "… | Authentic Morocco Adventures", `noindex`, template description removed. GA4: `generate_lead` after a successful reservation/contact form (controllers flash `lead_submitted`), plus `whatsapp_click` / `phone_click` / `email_click` (`partials/_analytics-events`). **In GA4 Admin → Events, mark `generate_lead` and `whatsapp_click` as key events.**

**Tests:** SEO 20/20 + `SiteHygieneTest` 3/3. Full suite: only the pre-existing `ToursDataParserTest` failure. Local sitemap
generated OK (luxury included, lastmods correct); `public/sitemap.xml` restored afterwards.

**Semrush 10 Dec:** 300 (3 SERPs) + 1,000 (AMA referring domains) + 600 (anchors) + 240 (history) + 2,000 (2 competitors'
referring domains) = **4,140**. Balance: 32,600. No Position Tracking project exists yet.

**Deploy (after approval):** merge to `main`, push; on Hostinger `git pull --ff-only`, `php artisan config:clear`,
`php artisan view:clear`, `php artisan sitemap:generate`. If the deploy date is not 2026-12-10, update the `updated` /
`last_modified` dates first. Then GSC: URL Inspection → Request indexing for `/tours`, `/tours/multi-day`, `/tours/luxury`.

## Open items

| # | Item | Owner |
|---|---|---|
| 1 | ~~Deploy the 2026-12-02 changes + `sitemap:generate`~~ — done and verified 2026-12-02 | Done |
| 2 | Paste the updated September article in the admin (headings, Marrakech paragraph, fixed links) | Admin |
| 3 | Verify the site in Google Search Console (Domain property via DNS) and submit the sitemap. **2026-12-10: a non-www URL-prefix property was created instead — it can only show redirects. Add the Domain (or `https://www.`) property** | Client |
| 4 | Real prices (`base_price` is 0) and real reviews → unlocks price/star rich results | Client |
| 5 | "Instant confirmation" text on tour/activity/trek pages, but bookings are emailed requests | Decision |
| 6 | ~~`/test-mail` public~~ — behind `auth` since 2026-12-10 | Done |
| 7 | New pages: "Things to do in Morocco" (5,400), "Best time to visit Morocco" (4,400). ~~Luxury landing~~ built 2026-12-10 | Content |
| 8 | Local DB is out of sync with production (slugs, posts) | Dev |
| 9 | ~~Auth page titles show the admin theme name~~ — fixed + `noindex` 2026-12-10 (admin-only layouts behind login unchanged) | Done |
| 10 | Re-check rankings mid-January (one `resource_organic` call per country ≈ 150–300 units), or a Position Tracking project if approved | SEO |
| 11 | ~~Deploy the 2026-12-10 branch~~ — done and verified 2026-12-10 | Done |
| 12 | Confirm for the luxury page: camp facilities (private bathroom, heating), hotel/riad upgrade options; then add prices and reviews | Client |
| 13 | Legitimate links: Google Business Profile, Tripadvisor operator listing, GetYourGuide/Viator, Trustpilot/ProvenExpert, Morocco travel press | Client + SEO |
