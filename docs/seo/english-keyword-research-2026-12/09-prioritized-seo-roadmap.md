# 09 — Prioritized SEO roadmap

Everything here is a **proposal**: nothing has been implemented or deployed. Page and keyword targets come from `data/06-keyword-map.csv`. **Owner** shows who acts: *AMA* is the business owner; *Dev* means code or admin changes.

## Priorities

| P | Theme | Why |
|---|---|---|
| **P1** | Measurement | Without GSC data for www, we can't see real clicks, queries or indexing. Everything else is guesswork |
| **P2** | Trust and technical fixes | Unverified badges, the bingbot block and cannibalization undermine the rest |
| **P3** | Optimize existing money pages | The pages exist. Rankings #17–#60 and KD 7–25 targets are the fastest wins |
| **P4** | Internal links | New and destination pages get 2–8 inlinks |
| **P5** | New content (approved only) | 2 guides capture the large informational demand (5,400 + 4,400 US/month) and feed the product pages |
| **P6** | Authority (off-page) | AS 2 and 0 real referring domains vs 2,000+ for the winners. This is the biggest gap |
| **P7** | Conversion | Traffic is worthless if visitors can't see a price or proof. Fix before the traffic arrives |

## Days 1–30

| # | Task | P | Owner | Effort |
|---|---|---|---|---|
| 1 | Add a GSC **Domain** property (DNS TXT at Hostinger); submit the www sitemap; grant `claude-seo@…` Restricted access | P1 | AMA | 15 min |
| 2 | Bing Webmaster Tools: import from GSC, then fix the **bingbot 403** (Hostinger security) | P1/P2 | AMA + Dev | 1 h |
| 3 | Mark GA4 key events: `generate_lead`, `whatsapp_click`, `phone_click`, `email_click` | P1 | AMA | 5 min |
| 4 | Confirm or remove the Tripadvisor Travelers' Choice badge and "Trusted by" logos | P2 | AMA → Dev | 30 min |
| 5 | Remove the old brand from the `/trekking` media captions | P2 | Admin | 15 min |
| 6 | Title/meta fixes per `11-implementation-preparation.md` §5: 4-day Fes→Marrakech (P-9), luxury meta (P-3); Marrakech day-trips hub (P-2) and Ourika (P-6) only after decision 3. *Spain & Morocco dropped 2026-12-14: identical LMT multi-day primary* | P3 | Dev (`config/seo_pages.php`) | 2 h |
| 7 | ~~"Chefchaouen to Marrakech" route paragraph~~ dropped 2026-12-14: identical LMT multi-day primary (rule: no duplicate multi-day circuit targets) | — | — | — |
| 8 | Paste the prepared September article update | P3 | Admin | 30 min |
| 9 | Add `/tours/luxury` to the Tours menu; contextual links to Ouarzazate, Agadir, Chefchaouen and Tangier | P4 | Dev | 2 h |
| 10 | Create a Google Business Profile (service-area business, Marrakech) and a Tripadvisor listing | P6 | AMA | 2 h |
| 11 | Change "Instant confirmation" to the real response time | P7 | Dev | 10 min |
| 12 | Mid-January rank check (Semrush `domain_organic` US/UK, about 500 units) | P1 | SEO | — |

## Days 31–60

| # | Task | P | Owner |
|---|---|---|---|
| 13 | Deepen the **Marrakech desert hub**: Zagora vs Merzouga vs Chigaga comparison, 2/3/4-day table, "from" prices, FAQ (targets "sahara desert tour from marrakech", KD 17) | P3/P7 | Dev + AMA (prices) |
| 14 | Hub copy for the Fes, Casablanca and Tangier day-trip hubs (300–500 words, like Marrakech) | P3 | Dev |
| 15 | Expand the Marrakech, Casablanca and Fes destination pages with "things to do" sections | P3 | Dev |
| 16 | Write and publish the **Things to do in Morocco** guide (approved); link it to destinations and products | P5 | Dev |
| 17 | Ask every past client for a Google / Tripadvisor / Trustpilot review (target: 15 by day 60) | P6/P7 | AMA |
| 18 | List the main products on GetYourGuide and Viator (they rank top 3 for desert terms; a listing = visibility + reviews) | P6 | AMA |
| 19 | Show **"from" prices** on cards and products; add `offers` to the schema | P7 | AMA + Dev |
| 20 | Add a "Plan my custom trip" CTA (WhatsApp/form), within the owner decision on custom pages | P7 | Dev |

## Days 61–90

| # | Task | P | Owner |
|---|---|---|---|
| 21 | Write and publish the **Best time to visit Morocco** guide (approved); link the September post to it | P5 | Dev |
| 22 | Owner decisions: custom, family, 7-day, USA, itinerary (see 06) | — | AMA |
| 23 | Re-check the Merzouga collection idea against GSC queries; create it only if the data supports it | P5 | SEO |
| 24 | Outreach for earned links: Moroccan travel bloggers, guest guides, local tourism directories, partners (camps, riads). **No paid links** | P6 | AMA |
| 25 | Measure PSI / Core Web Vitals on 4 templates; fix only if poor | P2 | Dev |
| 26 | 90-day review: GSC clicks and impressions (www), GA4 leads, Semrush ranks vs the 2026-12-13 baseline (`data/02-ama-rankings-semrush.csv`) | P1 | SEO |

## KPIs at day 90 (targets, not forecasts)

- GSC (www) shows impressions for 20+ mapped primary keywords.
- 5+ commercial keywords in the top 20 (baseline: 1).
- 10+ referring domains that aren't spam (baseline: 0).
- 15+ public reviews.
- GA4 key events tracked weekly.
