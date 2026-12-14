# 07 — Keyword gap analysis

Sources:
- Semrush `domain_rank` / `domain_organic` for AMA and competitors (US, UK; 2026-12-10 and 2026-12-13);
- Semrush SERP top-10 for 15 keywords (2026-12-10 / 13);
- the keyword DB in `data/03-keyword-research-master.csv`.

Competitor rows are in `data/04-competitor-keywords.csv`. Volumes are Semrush monthly estimates.

## 1. Competitors rank, AMA doesn't (and AMA has or should have the page)

| Keyword | US / UK vol (KD) | Who ranks top 10 | AMA page | Gap type |
|---|---|---|---|---|
| sahara desert tour from marrakech | 260 / 140 (17/18) | moroccanjourneys, GetYourGuide, Tripadvisor | Marrakech desert hub | Copy/title — easy |
| marrakech desert tours, desert tour marrakech | 720 / 390 (32/31) | GetYourGuide, marrakech-desert-trips, moroccanjourneys | Marrakech desert hub | Depth + authority |
| morocco desert tours | 390 / 390 (31/27) | excursion-desert-maroc (#1), Tripadvisor | `/tours/multi-day` | Authority; page now targeted (12-10) |
| morocco private tours, private tour morocco, private driver morocco | 390 (38) / 140 (23–36) / 110 (31) | authentic-morocco (#1 for both private terms), TourRadar; private driver SERP not checked | `/` and `/tours` | Copy (secondary) + trust |
| spain and morocco tours | 210 (8–21) | moroccotours.org (#7); full SERP not checked | 15-day Spain & Morocco | Title + copy — easy |
| how many days in morocco, morocco itinerary | 140 / 720 (US) | moroccotours.org (#6 for "how many days"); itinerary SERP not checked | none | **Decision needed** (itinerary led by LMT) |
| riad / Berber / souk guides | not pulled | not checked | none | Not worth it now (informational; not researched further) |

## 2. Weak positions (AMA already ranks; 2026-12-10 Semrush)

| Keyword | Pos. | URL | Fix |
|---|---|---|---|
| chefchaouen morocco to marrakech (UK) | 17 | 6-day Chefchaouen tour | Add a route paragraph and H2 "Chefchaouen to Marrakech" |
| september weather in morocco (+5 variants US/UK) | 23–72 | September post | Paste the prepared article update (`content-drafts/`) |
| camel excursion marrakech | 38 | camel ride activity | Leave; gains from internal links |
| marrakech food tour / food tour marrakech | 60–80 | food tour activity | Add itinerary detail and stops |
| agafay desert tours from marrakech | 60 | Agafay day trip | Add "from Marrakech" logistics block |
| adventure morocco tours (UK) | 81 | `/` | No action (brand-like term) |

## 3. Improve existing pages (no new URL needed)

| Page | Missing keyword(s) | Proposed change (not implemented) |
|---|---|---|
| Marrakech desert hub | sahara desert tour from marrakech, merzouga desert tours | Comparison table (2/3/4-day, Zagora vs Merzouga vs Chigaga), "from" prices, FAQ |
| Marrakech day-trips hub | day trips from marrakech | Title: "Day Trips from Marrakech — Private Excursions" |
| `/tours/luxury` | luxury morocco holidays (UK 480, KD 23) | H2 plus copy using "holidays" |
| Ourika Valley day trip | atlas mountains day trip from marrakech (US 110 KD 7, UK 260 KD 22) | Title/intro lead with "Atlas Mountains Day Trip" |
| 15-day Spain & Morocco | spain and morocco tours | Title starts "Spain and Morocco Tour — 15 Days" |
| Casablanca destination | things to do in casablanca (2,400 / 880; KD 22/17) | Expand into a "things to do" section |
| Fes / Casablanca day-trip hubs | day trips from fes (40, KD 5), day trips from casablanca (110, KD 10) | 300–500 words of hub copy (like Marrakech) |
| 3- vs 4-day Fes→Marrakech | fes to marrakech desert tour (110, KD 13) | Differentiate titles: the 3-day stays primary, the 4-day gets "via Merzouga & Dades" |

## 4. New pages

| Page | Keywords | Status |
|---|---|---|
| Guide: Things to do in Morocco | things to do in morocco (US 5,400 KD 13; UK 2,900; CA 1,300; AU 390) | **Approved** (owner decision 6) |
| Guide: Best time to visit Morocco | best time to visit morocco (US 4,400 KD 16; UK 1,900; CA 1,300; AU 590) + monthly weather terms | **Approved** (owner decision 4); links to the September post |
| Merzouga collection page | merzouga desert tours (140, KD 47), merzouga tours (90, KD 7) | Not justified yet: the hubs + 3 products cover it. Re-check in 90 days |
| Itinerary guide | morocco itinerary, how many days in morocco | **Owner decision** (conflicts with decision 5) |

## 5. Too hard or not relevant now

- **"morocco holidays", "morocco packages", "morocco all inclusive":** SERPs held by big operators and marketplaces (the "morocco tours" SERPs checked show Intrepid, Gate 1, TourRadar and Viator); not realistic at AS 2.
- **"morocco group tours", "morocco escorted tours":** the intent is group departures, which AMA doesn't sell.
- **"riad marrakech", hotel terms:** accommodation intent.
- **Head informational terms** ("morocco", "marrakech", "sahara desert"): not winnable with AS 2.
- **"authentic morocco tours"** (#13 US): a competitor's brand name (authentic-morocco.com). Don't target it; see 04.
