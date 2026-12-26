# 01 — Previous work recovery

**Project:** Authentic Morocco Adventures (AMA) only · **Recovered:** 2026-12-13
**Sources read:** `CLAUDE.md`, memory, `docs/seo.md`, git history (`git log`), the client reports in `../../Clients/LocalMoroccoTours/Devis & Rapport/03_Rapports_Authentic_Morocco_Adventures/`, the archived November study in `../../Clients/LocalMoroccoTours/Devis & Rapport/99_Archive/2026-11_AMA_etude_mots-cles/`, `config/seo_pages.php`, `config/seo_content.php`, and the raw Semrush API responses saved in the Claude session logs on this machine.

## 1. What was lost and how it was recovered

| Item | Status |
|---|---|
| November keyword data files: `04-keyword-mapping.csv` (113 rows), `04b-keyword-mapping-long.csv`, `06-priorities.csv` (343 scored keywords), `raw/*.csv`, `api-usage-log.csv` | **LOST.** They were written to `docs/seo/keyword-research/`, never committed, and removed when docs were consolidated on 2026-12-01 (commit `b329919`) |
| November strategy and decisions | **Survived**: `DOMAIN-SEO-STRATEGY.md`, `IMPLEMENTATION-PLAN.md`, `01-project-comparison.md` (archive folder) |
| The final page → keyword mapping | **Survived in code**: titles, H1s and descriptions in `config/seo_pages.php` were built from it (commit `0b57fa8`, 2026-11-12) |
| Raw Semrush responses (Nov 10, Dec 1, Dec 2, Dec 10) | **Recovered at zero API cost** from the session logs: 116 calls, of which 152 keyword rows and 15 SERPs were reusable |
| Semrush market data of 2026-11-09 | Re-read (read-only): 1,332 rows of volume/KD/CPC for US, UK, CA, AU. These figures do not depend on any website. The November AMA study already reused them. **No mapping, page, content or file of any other project was used or changed** |

All recovered and new data is merged in `data/03-keyword-research-master.csv` (1,435 keyword × market rows, each with its source and date).

## 2. Timeline of AMA SEO work

| Date | Work | Units | Status |
|---|---|---:|---|
| 2026-07 | Site launched on the new brand | – | Live |
| 2026-08-26/27 | Technical audit and fixes; non-www → www 301 (commit `b3273dd`); health score 63 → 89 | – | Deployed |
| 2026-11-10 | Keyword study: 110 URLs mapped, 1 primary each, 0 duplicates; 1,139 reused + 165 new keywords; **8 owner decisions** (below) | 3,520 | Done |
| 2026-11-12 | Keyword-based titles, metas and H1s on all pages; listing SEO; 5 301 redirects; sitemap | – | Deployed |
| 2026-12-01 | Client report Sept–Nov (14 search terms visible) | – | Sent |
| 2026-12-02 | Revalidation: 0 primaries replaced; sitemap lists 9 city pages | 560 | Deployed |
| 2026-12-10 | Investigation: GSC property is the non-www one; causes = authority, thin hubs, no prices/reviews | 1,800 | Done |
| 2026-12-10 | Implementation: `/tours` → "morocco tours", `/tours/multi-day` → "morocco desert tours", new `/tours/luxury`, copy + FAQ on 7 hubs and 7 destinations, breadcrumbs, sitemap lastmod, GA4 lead events | 4,140 | **Deployed and verified live** (`3fea9bf`, `f3e3bd8`) |
| 2026-12-13 | This research (missing keywords, CA/AU, competitors) | 2,450 | Research only |

## 3. Owner decisions of 2026-11-10 (still in force unless you change them)

| # | Decision | Effect on this research |
|---|---|---|
| 1 | AMA leads Marrakech activities, Agafay and luxury desert | Respected |
| 2 | LMT leads multi-day Morocco circuits | **Partly superseded**: on 2026-12-10 you approved "morocco desert tours" as AMA's `/tours/multi-day` primary |
| 3 | Day trips: AMA recommended | Respected |
| 4 | AMA owns "best time to visit Morocco" (guide) | Guide still not created |
| 5 | LMT owns the 7-day Morocco itinerary | **Conflicts with this brief** ("7 days in Morocco itinerary") → flagged *Decision needed* |
| 6 | AMA owns "things to do in Morocco" (guide) | Guide still not created |
| 7 | AMA keeps the September weather article | Respected |
| 8 | AMA owns luxury Morocco holidays | Done 2026-12-10 (`/tours/luxury`) |
| §4.2 | Custom/tailor-made, family, USA, Christmas, B2B led by LMT | **Conflicts with this brief** (custom tours, family tours) → flagged *Decision needed* |

Your new brief says AMA is an independent project. That may mean these splits no longer apply. I did not assume so: every affected keyword is researched and mapped, but marked `owner_decision_flag` in `data/06-keyword-map.csv`.

## 4. Keywords selected before (still valid)

The full current list is `data/06-keyword-map.csv`. Primaries confirmed in November, December 2 or December 10 include: private morocco tours (`/`), morocco tours (`/tours`), morocco desert tours (`/tours/multi-day`), marrakech desert tours, marrakech excursions, morocco private excursions, marrakech activities, atlas mountain trekking, morocco luxury tours (`/tours/luxury`), agafay luxury camp, hammam marrakech, marrakech hot air balloon, erg chigaga, marrakech to fes desert tour, tangier to chefchaouen, chefchaouen to marrakech, toubkal trek, morocco weather september, plus 29 product primaries changed in round 2 (archive §7).

## 5. Unfinished items carried forward

| Item | Owner | Since |
|---|---|---|
| GSC Domain property (or www property) + sitemap submission | Client | 2026-11-10 |
| Mark `generate_lead` / `whatsapp_click` as GA4 key events | Client | 2026-12-10 |
| Paste the prepared September article | Admin | 2026-12-02 |
| Replace 2 "LocalMorocco Tours" image captions on `/trekking` | Admin | 2026-12-10 |
| Real prices and reviews | Client | 2026-11-10 |
| "Instant confirmation" wording vs emailed requests | Decision | 2026-11-10 |
| Guides: "Things to do in Morocco", "Best time to visit Morocco" | Content | 2026-11-10 |
| Hub copy for Fes, Casablanca and Tangier city listings | Content | 2026-12-10 |
| Contextual product → hub links | Dev | 2026-12-10 |
| Luxury page details (camp facilities, upgrades, prices) | Client | 2026-12-10 |
| Semrush Position Tracking project | Approval | 2026-12-10 |
| Local DB out of sync with production | Dev | 2026-11-10 |

## 6. Data to refresh, and data that does not need refreshing

| Data | Age | Refresh? |
|---|---|---|
| AMA rankings (Semrush) | 2026-12-10 | Mid-January 2027 (the changes of 10 Dec need 4–8 weeks) |
| Volumes of the November market file | 2026-11-09 | No. Semrush volumes are 12-month averages |
| KD values | Nov–Dec | Optional. KD moves a few points between pulls (e.g. "spain and morocco tours" 21 in Nov, 8 in Dec); shown with their date |
| Backlink profile | 2026-12-10 | Quarterly |
| GSC data | none for www | **Blocked: needs the correct property** (see 02) |
