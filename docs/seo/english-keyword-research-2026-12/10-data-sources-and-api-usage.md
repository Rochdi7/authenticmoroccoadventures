# 10 — Data sources and API usage

## Labels used in these documents

| Label | Meaning |
|---|---|
| **Verified** | Pulled or checked by us on the stated date (API response, live `curl`, repo file) |
| **Historical** | Pulled earlier (Nov 9–10, Dec 2, Dec 10), recovered from raw API logs, not re-pulled |
| **Estimate** | A third-party model value. All Semrush volume, KD, CPC and traffic numbers are estimates, not Google data |
| **Recommendation** | Our proposal; not implemented |
| **Missing** | Not available; listed below |

## Sources

| Source | What | Date | Label | Where |
|---|---|---|---|---|
| Semrush API `phrase_these` (AMA calls) | Volume, KD, CPC, intent, trend; US/UK/CA/AU | 2026-11-10, 12-02, 12-13 | Historical / Verified · Estimate | `data/03-keyword-research-master.csv` (`source`, `date` columns) |
| Semrush market data file (read-only, market metrics only; no content or mapping reused) | Volume/KD for us/uk/ca/au | 2026-11-09 | Historical · Estimate | same file, source "market data file" |
| Semrush `resource_organic` / `phrase_organic` | AMA rankings; competitor keywords; SERP top 10 | 2026-12-10, 12-13 | Verified · Estimate | `data/02-…`, `data/04-…` |
| Semrush `domain_rank` | Competitor size (US) | 2026-12-13 | Verified · Estimate | `data/04-competitor-overview.csv` |
| Semrush backlinks | AS, referring domains (AMA + 3 competitors) | 2026-12-10 | Historical · Estimate | `04-competitor-analysis.md` |
| Google Search Console | Non-www property screenshot from the owner: 0 clicks, 20 impressions, position 22.3 (3 months) | before 2026-12-10 | Verified (screenshot) | `02-…md` |
| Live site (`curl`) | Redirects, robots, sitemap, UA tests, crawl of 106 URLs | 2026-12-13 | Verified | `05-…`, `08-…`, `data/05-page-inventory.csv` |
| Repository | Routes, config, views, git history | 2026-12-13 | Verified | file paths cited in each doc |
| Archive `../../Clients/LocalMoroccoTours/Devis & Rapport/99_Archive/2026-11_AMA_etude_mots-cles/` | Owner decisions 2026-11-10, earlier strategy | 2026-11-10 | Historical | `01-…md` |
| Claude session logs | Raw API responses for recovery of lost Nov 10 CSVs | 2026-11 → 12 | Historical | not copied to the repo |

**Not used:**
- Ahrefs: not connected (needs authorization).
- GSC API: no access to AMA properties (see 02).
- GA4 data: not pulled.
- SE Ranking and DataForSEO: available, but not needed (Semrush covered all calls).

## Semrush API usage

| Date | Units | Purpose |
|---|---:|---|
| 2026-11-10 | 3,520 | November keyword study (archived) |
| 2026-12-02 | 560 | Re-validation |
| 2026-12-10 | 1,800 | Traffic investigation |
| 2026-12-10 | 4,140 | Implementation + backlinks |
| **2026-12-13 (this study)** | **2,450** | 1,230 keyword metrics (US 640, UK 290, CA 150, AU 150) + 70 domain_rank + 1,150 competitor keywords |
| **Total to date** | **12,470** | |

The account balance after this study is **47,550 units**. Itemized calls are in `data/10-api-usage-log.csv`.

**Saving measures:**
- Reused 1,435 already-paid keyword rows before pulling.
- Pulled only keywords that were missing.
- Kept CA/AU to head terms.
- `display_limit` of 25–40 with branded filtering.
- No new SERP or backlink pulls.

One waste: the first US call (420 units) lacked `export_columns`, so 220 units were re-spent to get KD and intent.

## Missing information (and the cost to fill it)

| Gap | How to fill | Cost |
|---|---|---|
| Real www clicks, queries, pages, index coverage | GSC Domain property + service-account access | Free (owner action) |
| Leads and conversions | GA4 key events | Free |
| Core Web Vitals | PSI / Lighthouse (quota exceeded 12-10) | Free |
| Bing crawl status | Bing Webmaster Tools after fixing the 403 | Free |
| AMA Authority Score refresh | Semrush `backlinks_overview` | ~40 units |
| SERPs for new findings (sahara desert tour from marrakech UK, atlas mountains day trip, luxury morocco holidays, spain and morocco tours) | Semrush `phrase_organic` | ~100 units each |
| The Nov 10 keyword-map CSVs | Lost (never committed). Rebuilt as `data/06-keyword-map.csv` | — |
| Ahrefs cross-check | Authorize the Ahrefs connector | Ahrefs plan |
