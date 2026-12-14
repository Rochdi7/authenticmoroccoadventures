# 05 — Website page inventory and cannibalization

**Data:** `data/05-page-inventory.csv`, one row per indexable URL (the 106 sitemap URLs, crawled live on 2026-12-13). Columns:
- title, meta description and their lengths;
- H1 and H1 count;
- status, robots and canonical;
- schema types;
- visible words (header and footer excluded; includes cards and filters);
- internal inlinks;
- primary keyword and its source (documented or inferred);
- secondary keywords;
- recommended action.

Indexing status per URL is **not available** without the correct GSC property (see 02).

## 1. Inventory summary

| Page type | Count | Notes |
|---|---:|---|
| Homepage | 1 | Primary: private morocco tours |
| Hubs (`/tours`, `/tours/multi-day`, `/tours/day-trips`, `/activities`, `/trekking`, `/locations`, `/blog`) | 7 | Copy + FAQ on 5 since 2026-12-10; `/locations` and `/blog` are cards only |
| City listing hubs (`/tours/{type}/from/{city}`) | 7 | Copy on the 2 Marrakech hubs; **Fes ×2, Casablanca ×2, Tangier still 1 sentence** |
| Collection landing (`/tours/luxury`) | 1 | New 2026-12-10, 994 words of copy |
| Tour / activity / trek products | 62 / 12 / 3 | 550–1,050 unique words each (2026-12-10 measure); itinerary, FAQ, map |
| Destination pages | 7 | +172–228 words each since 2026-12-10 (still short) |
| Blog article | 1 | September weather (the best-ranking page) |
| Utility | 5 | About, contact, help, terms, privacy |

**Technical checks (all 106 URLs):**
- every URL returns 200, is `index, follow` and is self-canonical;
- exactly 1 H1 per page;
- titles are all ≤ 60 characters and unique;
- meta descriptions are all 70–160 characters and unique;
- BreadcrumbList is on every page except the homepage, utility pages, `/locations`, `/blog` and the blog article.

The primary keyword is **documented** for 53 URLs, inferred from the November-built title for 48, and 5 are not keyword targets.

## 2. Problems found

| Type | Pages | Evidence | Action |
|---|---|---|---|
| **Keyword cannibalization** | `/tours/3-day-fes-to-marrakech-desert-tour-via-sahara` and `/tours/4-day-fes-to-marrakech-desert-tour-via-merzouga` | Identical title head "Fes to Marrakech Desert Tour" (110 / KD 13) | Keep the head term on the 3-day page. Retitle the 4-day around "via Merzouga" / "4 days" |
| Cannibalization risk | `/tours/fes-to-chefchaouen-day-trip` vs `/tours/2-days-fes-to-chefchaouen` | Both "Fes to Chefchaouen" | Separate them by "day trip" vs "2 days" in title and H1 |
| Cannibalization risk | `/tours/casablanca-to-marrakech-day-trip` vs `/tours/2-days-casablanca-to-marrakech` | Same route | Same fix. The head term "casablanca to marrakech" (1,000) is transport intent: do not target it |
| Similar products | 2-, 3-, 4-day Marrakech → Merzouga | Duration differentiates them | Fine. Put "marrakech to merzouga" on the 3-day only |
| Weak internal links | `/tours/luxury` (2 inlinks), September article (2), Ouarzazate (4), Agadir (5), Chefchaouen (6), Tangier (8) destination pages | Crawl | Add to the menu/footer and add contextual links (09, P5) |
| Thin hubs | `/tours/multi-day/from/{fes,casablanca,tangier}`, `/tours/day-trips/from/{fes,casablanca}`, `/locations` | 1 sentence of copy | Add copy (low KD targets: day trips from casablanca KD 10, day trips from fes KD 5) |
| Short destination pages | 7 `/locations/*` | 172–228 words of copy | Expand Marrakech, Casablanca and Fes into real "things to do" guides (UK 6,600 / US 2,400 / 480) |
| Titles missing a strong term | `/locations/casablanca-morocco` (no "things to do"), Marrakech day-trips hub (no "day trips"), Ourika product (no "Atlas Mountains day trip") | Map | Title edits (09, P2) |
| Pages with no meaningful keyword | 7 niche itinerary products (e.g. 2-day Agadir & Essaouira) | Nov: under 20 searches after research | Leave. They earn traffic through hubs |
| Missing pages | "Things to do in Morocco", "Best time to visit Morocco" | Owner decisions 4 and 6 | Create (09, P4) |

## 3. Improve, don't replace

No existing page should be removed, merged or redirected. Of the 134 keywords in the map:
- 119 go to 54 existing pages;
- 6 go to new guides (2 already approved by you, 1 pending your decision);
- 9 have no page: 6 are deliberately not targeted and 3 are family terms awaiting your decision.

The only new commercial page considered is a **Merzouga collection**, and it is not needed yet (see 07).
