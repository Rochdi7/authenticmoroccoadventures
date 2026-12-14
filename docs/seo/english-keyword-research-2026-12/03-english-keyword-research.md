# 03 — English keyword research

**Data:** `data/03-keyword-research-master.csv` (1,435 keyword × market rows). Metrics are Semrush estimates, not Google data. Each row has its source and date:
- `AMA API call` = bought for AMA on 2026-11-10, 12-02, 12-10 or 12-13;
- `market data file 2026-11-09` = an earlier Semrush pull. It is market data only and is reused read-only.

Volume = monthly average searches. KD = Semrush difficulty 0–100. Shown as US / UK unless stated.

## A. The business (verified on the live site and in the code, 2026-12-13)

| Aspect | Facts |
|---|---|
| Services | **Private** tours only (no group departures): 62 tours (49 multi-day, 13 day trips), 12 Marrakech activities, 3 Atlas treks, a 5-tour luxury collection |
| Starting cities | Marrakech (most), Fes, Casablanca, Tangier, Agadir, Chefchaouen, Ouarzazate. One 15-day Spain + Morocco tour |
| Destinations covered | Sahara (Merzouga, Erg Chigaga, Zagora), Agafay, Atlas (Imlil/Toubkal, Ourika), imperial cities, Chefchaouen, Essaouira, Atlantic coast |
| Booking model | "Contact for price" on every product. Per-tour reservation form (date, travellers, "20% deposit", "free cancellation up to 24h", "instant confirmation"). Requests are emailed; nothing is confirmed instantly. WhatsApp float, contact form |
| Unique angles | Private driver-guide; the luxury desert products; Marrakech activities that can be booked; destination pages |
| Not offered (so not targeted) | Group/escorted departures, honeymoon packages, flights + hotel packages, published prices |
| Target customer (inferred from products, not from data) | English-speaking couples, families and small private groups who want a private guide |

## B. Method

1. Reused every recovered keyword (1,380 rows) first.
2. Checked the brief's ~75 seed keywords per market. 85 market cells had no data.
3. Bought only what was missing:
   - US: 45 keywords, plus a 22-keyword re-pull for KD and intent;
   - UK: 30 keywords, including the "holidays" phrasing;
   - CA and AU: 15 head terms each.
4. Checked who ranks: 15 SERPs (from earlier) plus competitor keyword lists (see 04).
5. Rejected keywords that the business cannot satisfy.

## C. Market findings

| Market | Finding |
|---|---|
| **US** | Largest demand for commercial "tour" phrasing: morocco tours 2,900, marrakech desert tours 720, morocco private tours 480. KD is mostly 17–40 |
| **UK** | Similar commercial demand, often with **lower KD** (morocco tours KD 25, morocco desert tour KD 14). UK searchers say **"holidays"**: luxury morocco holidays **480** (KD 23), morocco family holidays 480. Very strong for Marrakech activities (hot air balloon 1,600, hammam 1,300, agafay luxury camp 1,300) and day trips (day trips from marrakech **1,000**, marrakech excursions 880) |
| **CA** | Real demand only for head terms: morocco tours 1,000 (KD 19), best time to visit morocco 1,300, things to do in morocco 1,300, hammam marrakech 1,300. Long-tail tour terms: 10–30 a month |
| **AU** | Same pattern: morocco tours 1,600 (KD 17), best time to visit morocco 590. Long-tail 10–30 |

**Conclusion:**
- Target **US + UK** with page-level keywords.
- CA and AU come for free with the head terms: no separate pages and no hreflang (all English, one site).

## D. Clusters (summary; full list in `data/06-keyword-map.csv`)

| Cluster | Best keywords (US / UK, KD) | Intent | Business value |
|---|---|---|---|
| Operator / private | morocco private tours 480/110 (38/28) · private morocco tours 260/90 (31) · private tour morocco 140/30 (23) · morocco tour companies 110 (20) · private driver morocco 110/50 (31) | Commercial | High |
| Catalogue | **morocco tours 2,900/1,900 (40/25)** · tours in morocco 590/210 · morocco guided tours 590/320 · morocco tour 880/720 · tours of morocco 390/390 | Commercial/Info | High |
| Desert (all) | morocco desert tours 390/390 (31/27) · **morocco desert tour 390/390 (35/14)** · sahara desert tour 480/210 · merzouga desert tours 140 (47) · **merzouga tours 90 (7)** | Commercial | High |
| Desert from Marrakech | marrakech desert tours 720/390 (32/31) · desert tour marrakech 720 (24) · desert tours marrakech 590 (20) · **sahara desert tour from marrakech 260/140 (17/18)** · marrakech to merzouga 140/210 (20/22) | Commercial | High |
| Luxury | morocco luxury tours 390/90 (26) · luxury morocco tours 320/110 (24/22) · **luxury morocco holidays 50/480 (19/23)** · luxury desert camp morocco 140/70 (38) · merzouga luxury camp 390/260 (43/19) | Commercial | High |
| Day trips | **day trips from marrakech 480/1,000 (30/29)** · marrakech excursions 140/880 · **atlas mountains day trip from marrakech 110/260 (7/22)** · day trips from casablanca 110 (10) · day trips from fes 40/50 (5) · essaouira day trip from marrakech 70 (7) | Commercial | High |
| Marrakech activities | hammam marrakech 480/1,300 · marrakech hot air balloon 110/1,600 (UK KD 12) · agafay luxury camp 880/1,300 · quad biking marrakech 40/480 · chez ali marrakech 170/260 | Commercial | High |
| Itineraries / routes | **spain and morocco tours 210 (8–21)** · chefchaouen to marrakech 210/210 · tangier to chefchaouen 390/480 (mixed transport intent) · erg chigaga 260/210 · 5 day morocco tour 140 (5) · 14 day morocco itinerary 40 (9) · 2 weeks in morocco 50 (10) | Commercial/Info | High–Medium |
| 7 / 10-day | morocco 7 day tour 70 (10) · 7 days in morocco 70 (9) · 10 days in morocco 110 (21) | Info | Medium (**owner decision 5**) |
| Custom / tailor-made | morocco custom tours 50 (26, CPC $18) · custom tours of morocco 50 · tailor made morocco holidays UK 50 | Commercial | High (**owner decision §4.2**) |
| Family | morocco family holidays UK 480 (18) · morocco family tours 210 (20) · morocco family vacation 140 · morocco with kids 140 | Info | Medium (**owner decision §4.2**) |
| Destinations | **things to do in marrakech 3,600/6,600 (40/20)** · **things to do in casablanca 2,400/880 (22/17)** · things to do in agadir UK 4,400 (34) · things to do in fes 480/210 (12/11) · marrakech tours 590/720 · places to visit in morocco 1,000/1,000 | Info/Commercial | Medium |
| Guides | **things to do in morocco 5,400/2,900 (13/23)** · **best time to visit morocco 4,400/1,900 (16/26)** · morocco itinerary 720/260 (18/29) · morocco weather september UK 2,400 | Info | Medium (traffic, links, remarketing) |
| Destination terms near products | agafay desert 2,900/4,400 (32/22) · ourika valley 1,000/2,900 (35/19) · ouzoud waterfalls 1,000/2,400 | Info | Medium |

## E. New findings of this round (2026-12-13)

- **luxury morocco holidays, UK 480 / KD 23**: larger than any luxury term found before. It belongs on `/tours/luxury`.
- **atlas mountains day trip from marrakech, US KD 7 / UK 260**: AMA's Ourika Valley trip *is* this product.
- **sahara desert tour from marrakech, KD 17/18** and **fes to marrakech desert tour, KD 13**: low difficulty, high intent.
- **merzouga tours, KD 7**, and merzouga desert tours (140): there is no Merzouga-specific page.
- **spain and morocco tours, KD 8** (Dec): AMA sells this exact product.
- **day trips from marrakech** has more volume than "marrakech excursions", especially in the UK.
- **morocco tours from uk 260 (KD 22)** and **tours to morocco from usa 1,300 (KD 32)**: market-specific catalogue searches.

## F. Rejected keywords

| Keyword | Reason |
|---|---|
| morocco group tours 170/210 · morocco escorted tours UK 260 | AMA sells private tours only |
| morocco holidays UK 18,100 | Flights + hotel package intent (TUI, Jet2) |
| morocco travel / vacation packages | US trend near zero in 9 of 12 months (Nov finding) |
| authentic morocco tours | Competitor brand (authentic-morocco.com) |
| riad (9,900) · berber people · souks | Informational, no booking path. Competitors get traffic from them, but they bring few clients |
| cheap / price modifiers | The site shows "Contact for price" |
| morocco honeymoon | Not a marketed service |
| morocco desert itinerary · morocco cultural tour · tailor made morocco holidays (US) | 0 volume |

## G. Limitations

- The SERPs of the new findings in §E were **not** checked. Re-check "things to do in marrakech", "agafay desert" and "atlas mountains day trip from marrakech" before writing for them (about 100 units each).
- KD changes between pulls, so both values are shown where they differ.
- Volumes are 12-month averages. Several luxury and family terms show strong seasonality in their trend data.
