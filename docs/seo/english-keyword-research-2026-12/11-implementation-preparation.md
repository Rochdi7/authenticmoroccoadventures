# 11 — Implementation preparation (2026-12-14)

**Follows the owner's approval of 01–10 (2026-12-14).**
- **Nothing here is implemented or deployed.** Every change below needs approval first.
- No Semrush units were used: 0 this stage; the balance is still 47,550.

## 1. Keyword ownership: confirmed rules

| Rule (owner, 2026-12-14) | Source of the original decision | Effect on 06 |
|---|---|---|
| Custom / tailor-made → LMT | Archive `DOMAIN-SEO-STRATEGY.md` §4.2 (approved 2026-11-10) | 3 keywords stay excluded |
| 7-day itinerary → LMT | Decision 5 (2026-11-10) | "morocco 7 day tour" and "7 days in morocco" stay excluded, **including on the 7-day product**. This replaces my 06 recommendation |
| USA → LMT | §4.2: "Morocco from USA, family, Christmas, B2B/DMC → LMT (LMT-only pages and services)" | "tours to morocco from usa" stays excluded. The family terms stay excluded under the same row |
| No price / cheap / affordable targeting | §0 factual correction (2026-11-10): removed because the pages say "Contact for price" | Map checked: **0** such keywords in `data/06-keyword-map.csv` |
| No identical multi-day circuit targets on both domains | Decision 2 (LMT leads multi-day circuits) | Read-only collision check below |

### Collision check against the LMT keyword map

**Method.**
- Exact keyword match against LMT's `KEYWORD_TO_URL_MAPPING.csv` (2026-12), English rows, primary and secondary columns.
- Read-only. Keyword names only; no LMT content or data was reused.

| Proposed AMA target | LMT use | Verdict |
|---|---|---|
| sahara desert tour from marrakech | none | Free |
| marrakech desert tours | secondary on its hub | Allowed: documented as a legitimate both-domains case in the archive §3 |
| **morocco desert tours** | **primary** on its desert hub | **Conflict.** It became AMA's `/tours/multi-day` primary on 2026-12-10 (approved then); the archive §3 had it as an AMA *secondary*. Decision needed (§5, P-4) |
| **spain and morocco tour** | **primary** | **Conflict**: identical multi-day primary. No new targeting proposed |
| **chefchaouen to marrakech** | **primary** (6-day) | **Conflict**: identical multi-day primary. No new targeting proposed |
| fes to marrakech desert tour (3 / 4 days) | primary on its 3-, 4- and 5-day pages | Pre-existing overlap (one of the 44 accepted in November). The proposal *reduces* it (P-9) |
| day trips from marrakech | primary on its day-trips hub | Not multi-day. Depends on decision 3 (day trips → AMA, **not yet confirmed**) |
| atlas mountains day trip from marrakech | secondary on its Ourika page | Not multi-day. Depends on decision 3 |
| luxury morocco holidays, morocco luxury tours, private tour morocco, private driver morocco, things to do in morocco, best time to visit morocco | none | Free |

## 2. Tripadvisor badge and partner logos: evidence (checked 2026-12-14)

**Where the claims appear:**
- Footer `_footer.blade.php:22-35` and `_footer2.blade.php:24-36`: the Travelers' Choice badge, on every page.
- "Trusted by the World's Leading Travel Brands" with 6 logos: `_footer.blade.php:70-86`, `_footer2.blade.php:~96-112` and `about.blade.php:564-630`.
- Tripadvisor link (listing `d6868602`): `_header` ×2, `_header2` ×2 and both footers.
- The homepage has an "Award-Winning Support" feature (`index.blade.php:2014-2017`).

| Claim | Evidence found | Status |
|---|---|---|
| Tripadvisor listing `d6868602` | Added 2026-07-05 in commit `9726f0c` ("update trip advisor"). The Wayback Machine shows this ID in 2019 as **"Trek Sahara Morocco"**. The URL slug "Authentic_Morocco_Adventures" is free text (Tripadvisor ignores it). The live page returns 403 to every automated check (curl, fetch agent) | **Unverified.** The listing exists; its current name and owner are unknown |
| Travelers' Choice 2026 badge | The image is Tripadvisor's generic badge art; nothing ties it to a listing. Web searches found no award for this business name. It can't be checked against the listing (403) | **Unverified** |
| Trustpilot | Profile `trustpilot.com/review/authenticmoroccoadventures.com` exists: **claimed July 2026, 0 reviews, TrustScore 0** | **Genuine listing, but not an endorsement** |
| TourRadar | `tourradar.com/o/authentic-morocco-adventures` returns **410**, the same as a made-up slug (a real operator returns 200). No search results | **No evidence** |
| Tourhub | Guessed operator URL: 404. No search results | **No evidence** |
| Viator | No search results for the business name | **No evidence** |
| Bókun | Booking software used by operators; it has no public directory. Using software is not an endorsement | **No evidence**; the "trusted by" wording is wrong either way |
| Tripadvisor logo (in the brands row) | As for the listing above | **Unverified** |

**Proposed changes (not applied):**
- **R1 Travelers' Choice badge.** Remove the badge block from both footers; keep the image file. Put it back only with proof from Tripadvisor Management Center (the award certificate for the listing named Authentic Morocco Adventures), or replace it with Tripadvisor's official widget, which shows only for real winners.
- **R2 "Trusted by…" rows** (both footers and About). Remove the heading and the Bókun, Tourhub, TourRadar, Viator and Tripadvisor logos.
  - Keep the Trustpilot link, relabelled "Review us on Trustpilot".
  - A logo comes back only with a working public profile URL (for example a Viator supplier page or a TourRadar operator page), under a heading such as "Find our tours on", linking to that profile.
- **R3 Tripadvisor links.** Keep them **only if** the owner confirms they manage listing `d6868602` and that it now shows "Authentic Morocco Adventures" (a Management Center screenshot). Otherwise remove all 6 links.
- **R4 "Award-Winning Support"** (homepage). Reword to "Local Support, 7 Days a Week" if R1 is removed. This waits for the uncommitted homepage edit to be committed first, so the 2 edits don't get mixed.
- **Docs.** CLAUDE.md §10 is out of date: it still says the Tripadvisor links are generic. Update it after R3 is decided.

## 3. Google Search Console: Domain property and access

DNS for the domain is at **Hostinger** (`ns1/ns2.dns-parking.com`). The only TXT record today is SPF. The existing non-www URL-prefix property was most likely verified through the GA4 tag (there's no verification file or meta tag in the repo).

1. Open Search Console → property menu → **Add property** → **Domain** → enter `authenticmoroccoadventures.com` → copy the `google-site-verification=…` value.
2. In hPanel → **Domains** → authenticmoroccoadventures.com → **DNS / Nameservers** → add a record:
   - Type **TXT**, Name **@**, Value = the copied string, default TTL.
   - **Add a new record; don't edit the SPF record.**
3. In Search Console, click **Verify**. DNS can take minutes to a few hours.
4. **Sitemaps** → submit `https://www.authenticmoroccoadventures.com/sitemap.xml`.
5. **Settings → Users and permissions → Add user** → `claude-seo@claude-seo-509618.iam.gserviceaccount.com` → permission **Restricted**.
6. Keep the old non-www property; don't delete it.

**After access, comparison plan (free; no Semrush units):**
- Domain property (all hosts) vs the non-www property, 3 and 16 months: clicks, impressions, queries, pages, and how the hosts split.
- URL Inspection on the 9 priority URLs and the 2 guides once they exist.
- Page indexing report and sitemap status.
- The result replaces the "Missing" rows in 02 and 10.

## 4. Bingbot 403

**Findings (2026-12-14, from outside, non-Microsoft IP):**

| Test | Result |
|---|---|
| Any user-agent containing `bingbot` (any case; also inside another string; also `adidxbot`, whose UA contains the bingbot URL) | **403** on every path, **including `/robots.txt` and `/sitemap.xml`** |
| Googlebot, DuckDuckBot, YandexBot, OAI-SearchBot, AhrefsBot, SemrushBot, BingPreview, msnbot, Chrome, curl | 200 |
| The 403 page | Hostinger's server error page (`platform: hostinger`, `panel: hpanel`). Laravel isn't reached |
| `public/.htaccess` | No user-agent or bot rules. The security headers on the 403 come from `Header always set` |
| robots.txt content | `Allow: /` for all agents; nothing Bing-specific |
| CDN | No CDN headers; requests go straight to Hostinger |
| Bing index | `site:authenticmoroccoadventures.com` on bing.com: **"There are no results"** |
| Server logs | **Not checked**: no SSH access to this hosting from here |

**Interpretation.** The block is a platform rule matching the text "bingbot". From an outside IP we can't tell between 2 cases:
- **(A) Fake-bot protection.** Only *unverified* Bingbot is blocked; the real one passes.
- **(B) A blanket block.** Real Bingbot is blocked too.

Zero pages in Bing's index, about 5 months after launch, points to **(B)**. (Googlebot was also 403 on 12-10 and is 200 now, so Hostinger's rules change.)

**Verification (read-only, owner):**
1. In Bing Webmaster Tools, import the site from Search Console (after §3), then **URL Inspection → Live URL** on `/` and `/robots.txt`. A 403 or "blocked" result confirms (B).
2. Access logs, in hPanel or over SSH. Find the log with `find ~ -maxdepth 4 -name "*access*log*" 2>/dev/null`, then:
   - `grep -i bingbot <log> | awk '{print $1, $9}' | sort | uniq -c | sort -rn | head -20` lists IPs and status codes.
   - Then run `host <ip>` for the top IPs: real Bingbot resolves to `*.search.msn.com`.
   - Real-Bingbot IPs with status 403 confirm (B).

**Smallest safe fix (only if (B) is confirmed, and after approval):**
- Open a Hostinger support ticket: "Allow verified Bingbot for authenticmoroccoadventures.com (reverse DNS `*.search.msn.com`, IP list at `https://www.bing.com/toolbox/bingbot.json`). Any request whose user-agent contains 'bingbot' currently gets a server-level 403, including robots.txt."
- If hPanel has a per-site bot or crawler setting, allow Bing only.
- **Don't disable the firewall or the bot protection globally.**
- An `.htaccess` rule can't override a block applied before `.htaccess` runs, so no repo change helps here.
- After the fix: submit the sitemap in Bing Webmaster Tools. IndexNow is optional and needs a key file, so it needs approval.

## 5. First SEO implementation (proposal)

**Constraints:**
- Titles ≤ 60 characters; metas 70–160.
- URLs unchanged; no prices.
- Files: `config/seo_pages.php` and `config/seo_content.php`, then `php artisan view:clear`.
- The homepage (`index.blade.php`) and its uncommitted edit aren't touched by P-1 to P-9.

| # | Page | Proposal | Status |
|---|---|---|---|
| P-1 | Marrakech desert hub `multi_day\|marrakech-morocco` | Keep the title, H1 and meta. Add 1 comparison block from existing product facts (Zagora 2d · Merzouga 2/3/4d · Erg Chigaga 3d · luxury 5d: nights in camp, main stops) and 1 FAQ: "Can I do a Sahara desert tour from Marrakech in 2 days?" Targets "sahara desert tour from marrakech" (free) | **Done 2026-12-23** |
| P-2 | Marrakech day-trips hub `day_trip\|marrakech-morocco` | If decision 3 is confirmed: title **"Day Trips from Marrakech \| Private Excursions"** (45), H1 **"Private Day Trips & Excursions from Marrakech"** (45). The meta stays. Otherwise no change | **Done 2026-12-23** — decision 3 confirmed: AMA leads day trips |
| P-3 | `/tours/luxury` | Meta: **"Morocco luxury tours and luxury Morocco holidays, run privately: a 5-day luxury Sahara tour, Erg Chigaga luxury tents, an Agafay camp and grand tours."** (150). Add an H2, "Planning a luxury Morocco holiday", reusing the existing copy. Add `/tours/luxury` to the Tours menu (a link only, no design change) | **Done 2026-12-23** |
| P-4 | `/tours/multi-day` | No new targeting. **Decide:** (a) keep "morocco desert tours" as primary (a cross-domain duplicate of LMT's hub primary), or (b) go back to the pre-12-10 lead: title **"Sahara Desert Tours \| Multi-Day Morocco Trips"** (45), with "morocco desert tours" as a secondary, as in the archive §3. **I recommend (b)** to follow the new rule | **Done 2026-12-23** — decided (b), per this doc's own recommendation |
| P-5 | Homepage | Keep the primary "private morocco tours". Add "private tour morocco" and "private driver morocco" (free) to the hard-coded meta in `layouts/app.blade.php`, not `index.blade.php` | **Done 2026-12-23** — "A private tour of Morocco with your own private driver-guide: …" |
| P-6 | Ourika day trip | If decision 3 is confirmed: title **"Atlas Mountains Day Trip from Marrakech \| Ourika"** (48), meta **"Private Atlas Mountains day trip from Marrakech to the Ourika Valley and Setti Fatma: a waterfall walk and Berber lunch, with hotel pick-up."** (facts from the live itinerary) | **Done 2026-12-23** — decision 3 confirmed |
| P-7 | 15-day Spain & Morocco | **No change.** Identical LMT primary in the multi-day family LMT leads | Held — **confirmed correct 2026-12-23, not a bug.** `DOMAIN-SEO-STRATEGY.md §4.1` (owner-approved 2026-11-10): both domains deliberately keep identical primaries on the 44 product pages selling the same itinerary under its natural name — "inventing variants would not help." "LMT leads" means link-building priority only, not exclusivity. Do not re-flag this as a duplicate to fix |
| P-8 | 6-day Chefchaouen → Marrakech | **No change.** The route paragraph from 09 task 7 is dropped: identical LMT primary | Held — same as P-7, see note above |
| P-9 | Fes → Marrakech 3-day vs 4-day | **4-day:** title **"4 Day Fes to Marrakech Tour \| Full Day in Merzouga"** (50); H1 override **"4-Day Fes to Marrakech Tour with a Full Day in Merzouga"**; meta **"Private 4-day Fes to Marrakech tour with a full day around Merzouga: Rissani souk, Gnaoua music in Khamlia, an Erg Chebbi camel ride and camp."** **3-day:** title and H1 unchanged (it keeps "fes to marrakech desert tour"); meta **"Private 3-day Fes to Marrakech desert tour, the quickest crossing: one desert-camp night in Merzouga, the Todra and Dades gorges and Aït Benhaddou."** 5-day: unchanged | **Done 2026-12-23** |

**2026-12-23 implementation note:** P-1, P-2, P-3, P-5, P-6 and P-9 are implemented in `config/seo_pages.php`, `config/seo_content.php`, `layouts/app.blade.php` and the Tours nav partials, and committed locally. **Not yet deployed to Hostinger** (no SSH access from this session) — follow the deploy procedure in `docs/seo.md` §"Deploy (after approval)". P-7 and P-8 remain untouched (identical LMT primaries). Test suite green (`tests/Feature/SeoPagesTest.php` updated for the P-4 reversion).

**Why P-9 works.**
- The live itineraries differ: the 3-day has **1** Merzouga night (camp) and goes straight on. The 4-day has **2** Merzouga nights (a hotel, then an Erg Chebbi camp) and a full desert day (Rissani souk, Hassilabiad, Gnaoua music in Khamlia).
- The new 4-day title targets that "full day in the desert" intent. It also drops the exact phrase LMT uses as its 4-day primary, so it cuts both the internal and the cross-domain overlap.
- URLs stay the same.

**The 2 approved guides (drafts go to `content-drafts/` first; publishing needs approval):**

| Guide | Primary (US / UK, KD) | Outline | Links to |
|---|---|---|---|
| Things to do in Morocco | things to do in morocco (5,400 / 2,900, KD 13 / 23) | By region: Marrakech · the Sahara · the Atlas · Fes & the north · the coast; experiences (hammam, balloon, desert camp, cooking class); how to combine them | Destination pages, activities, desert hubs |
| Best time to visit Morocco | best time to visit morocco (4,400 / 1,900, KD 16 / 26) | Season by season, then month by month; by region (coast, cities, desert, mountains); Ramadan; what to pack | September post, desert hub, trekking |

**Not proposed:** prices, new collection pages (Merzouga, itineraries), and any page in the custom, 7-day, USA or family families.

## 6. Blockers

1. Search Console access (§3): the owner adds the TXT record and the user.
2. Bing: the owner runs the Bing Webmaster Tools Live URL check or pulls the logs (§4); then a Hostinger ticket if (B) is confirmed.
3. Trust claims: proof for R1 and R3, or approval to remove (R1–R4).
4. ~~Decision 3 (day trips → AMA) for P-2 and P-6; the P-4 choice.~~ **Resolved 2026-12-23**: AMA leads day trips; P-4 decided (b).
5. ~~Approval to implement P-1, P-3, P-5 and P-9~~ — **done 2026-12-23**, plus P-2 and P-6 (unblocked by #4). Drafting the 2 guides is still open.
6. The homepage edit has to be committed or discarded by its owner before R4 or any `index.blade.php` change. (Unrelated to #5: P-1–P-9 deliberately left `index.blade.php` untouched.)
7. **New:** deploy the 2026-12-23 commit to Hostinger (no SSH access from this session) — see `docs/seo.md`.
