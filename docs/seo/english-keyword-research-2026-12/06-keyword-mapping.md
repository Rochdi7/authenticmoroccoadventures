# 06 — English keyword map

**Master file: `data/06-keyword-map.csv`.** It has 134 keywords in 16 clusters. Each row gives:
- US / UK volume and KD, CA and AU volume, intent and US CPC;
- AMA's current position and ranking URL (if any);
- the target URL, action, priority and business value;
- an owner-decision flag, the top competitors where a SERP was checked, a note, and the metric source and date.

## Rules applied

- **One primary per URL.** The one exception is deliberate: `/tours/day-trips/from/marrakech-morocco` carries "marrakech excursions" and "day trips from marrakech" as co-primaries. They are the same intent in 2 phrasings, and the UK uses the second more.
- **No keyword goes to 2 URLs.** Checked by script.
- **Roles:**
  - *Primary*: title, H1, intro;
  - *Secondary*: H2s and copy;
  - *Long-tail*: copy or FAQ;
  - *Do not target*: stays off the site.
- **Business value ≠ volume.** "High" means a person searching it is looking to book a private tour that AMA sells.
- **Owner decisions are not overridden.** 10 keywords conflict with the decisions of 2026-11-10. They are marked *Decision needed* and are not counted as recommendations.

## Map by cluster (primaries; secondaries are in the CSV)

| Cluster | Primary keyword → target URL | Action | Priority |
|---|---|---|---|
| Operator | private morocco tours → `/` | Optimize (deeper homepage copy) | Critical |
| About | morocco tour guide → `/about` | Leave | Medium |
| Catalogue | morocco tours → `/tours` | Leave (done 12-10) | Critical |
| Desert | morocco desert tours → `/tours/multi-day` | Leave; add Merzouga wording | Critical |
| Desert from Marrakech | marrakech desert tours → `/tours/multi-day/from/marrakech-morocco` | **Optimize** (deepen; 6 secondaries incl. sahara desert tour from marrakech KD 17) | Critical |
| | marrakech to merzouga → 3-day Merzouga tour | Optimize (route detail) | High |
| | zagora desert tour → 2-day Zagora · erg chigaga → 3-day Chigaga · marrakech to fes desert tour → 3-day | Leave | Medium–High |
| Desert from Fes | desert tours from fes → Fes multi-day hub | Optimize (copy) | Medium |
| | fes to marrakech desert tour → **3-day** Fes→Marrakech | **Fix cannibalization** with the 4-day | High |
| | fes to merzouga → 3-day Fes→Merzouga | Leave | Medium |
| Luxury | morocco luxury tours → `/tours/luxury` | Add UK "luxury morocco holidays" (480) | Critical |
| | luxury sahara desert tour from marrakech → 5-day luxury · agafay luxury camp → Agafay camp | Leave | High–Critical |
| Day trips | morocco private excursions → `/tours/day-trips` | Leave | Medium |
| | marrakech excursions + day trips from marrakech → Marrakech day-trips hub | **Optimize title** ("day trips") | Critical |
| | atlas mountains day trip from marrakech → **Ourika Valley day trip** | Optimize (title/intro) | High |
| | agafay desert tour → Agafay day trip · essaouira day trip from marrakech → Essaouira · ait ben haddou tour → Aït Benhaddou | Leave | High–Medium |
| | day trips from fes → Fes day hub · day trips from casablanca → Casablanca day hub | Optimize (copy) | Medium–High |
| | volubilis tour → Volubilis · fes to chefchaouen → Fes→Chefchaouen day trip | Leave / fix cannibalization | Medium |
| Activities | marrakech activities → `/activities` + 8 activity primaries (hammam, balloon, quad, camel ride, food tour, cooking class, Chez Ali, medina tour) | Leave | High–Critical |
| Trekking | atlas mountain trekking → `/trekking` · toubkal trek → 3-day summit | Leave | High |
| Itineraries | spain and morocco tours → 15-day Spain & Morocco | **Optimize** | High |
| | chefchaouen to marrakech → 6-day (#17 UK) | Optimize (route paragraph) | High |
| | tangier to chefchaouen → 2-day Tangier | Leave | High |
| | morocco imperial cities tour → 7-day imperial cities | Optimize | Medium |
| | 14 day morocco itinerary · 12 day · 8 day · 5 day morocco tour · morocco grand tour → matching products | Leave | Low–Medium |
| Destinations | places to visit in morocco → `/locations` · marrakech tours → Marrakech · fez tours → Fes · casablanca tours → Casablanca · things to do in agadir / chefchaouen / tangier → their pages | Optimize (expand; "things to do" secondaries) | High–Medium |
| Guides (new) | things to do in morocco · best time to visit morocco | **Create** (owner decisions 6 and 4) | High |
| Guides (existing) | morocco weather september → September article | Paste the prepared update | Medium |

## Decisions needed from you (10 keywords)

> **Owner decision 2026-12-14:** all 10 stay **excluded**: custom → LMT, 7-day → LMT (also on the 7-day product), USA and family → LMT, itinerary not revisited. The "recommendation" column below is superseded. Details: `11-implementation-preparation.md` §1.

| Keyword(s) | Volume | Would go to | Conflicting decision (2026-11-10) | My recommendation |
|---|---|---|---|---|
| morocco custom tours, custom tours of morocco, tailor made morocco holidays | US 50 / US 50 / UK 50 (custom tours CPC $18) | `/` (secondary) | Custom/tailor-made led by LMT | **Allow as homepage secondaries.** AMA already builds custom itineraries on request; no new page |
| tours to morocco from usa | US 1,300 (KD 32) | `/tours` (secondary) | USA landing led by LMT | Keep LMT-led; no AMA page |
| morocco 7 day tour, 7 days in morocco | US 70 / 70 (KD 9–10) | 7-day imperial cities tour | 7-day itinerary led by LMT | Allow on the **product** (transactional); leave the itinerary *guide* to LMT |
| morocco itinerary, 10 days in morocco | US 720 / 110 | new itineraries guide | Itinerary content led by LMT | Decide after the 2 approved guides exist. ("how many days in morocco", US 140 KD 12, belongs here too; moroccotours.org ranks #6) |
| morocco family holidays, morocco family tours | UK 480 / US 210 | none | Family led by LMT | Keep LMT-led; at most a family FAQ on `/tours`. ("morocco with kids", US 140, same intent, not mapped) |
