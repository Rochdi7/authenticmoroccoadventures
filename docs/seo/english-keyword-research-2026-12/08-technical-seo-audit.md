# 08 — Technical SEO audit (2026-12-13)

**Method.**
- Live `curl` checks of redirects, robots.txt, the sitemap and crawler user-agents.
- A crawl of all 106 sitemap URLs (raw output kept outside the repo; results in `data/05-page-inventory.csv`).
- Reading the Blade views.

Nothing was changed. **Verdict: no indexing blocker. The site is technically clean.** The problems are trust, depth and links, not crawlability.

## Passed (verified 2026-12-13)

| Check | Result |
|---|---|
| Status codes | All 106 sitemap URLs return 200 |
| Indexability | All `index, follow`; all self-canonical to `https://www.` |
| Titles / metas | Unique; titles ≤ 60 chars; metas 70–160 chars |
| H1 | Exactly 1 per page |
| Host / protocol | https non-www → www (301); http www → https (301); deep non-www paths keep their path |
| Trailing slash / index.php | `/tours/` → `/tours` (301); `/index.php` returns 200 with canonical `/` (safe) |
| robots.txt | Allows `/`; blocks admin, login, register, password, profile, blog search, test-mail; points to the www sitemap |
| Sitemap | 106 URLs, `lastmod` set, regenerated nightly 03:00, noindex pages excluded |
| Googlebot UA | 200 (it was 403 on 12-10; now fixed). Google-InspectionTool: 200 |
| Schema | TourGuide sitewide; BreadcrumbList on hubs and products; FAQPage where FAQs exist |
| Login pages | noindex + robots-disallowed (double; harmless) |
| `/test-mail` | 302 to login (fixed 12-10) |

## Issues (proposed fixes; none implemented)

| # | Issue | Evidence | Impact | Proposed fix | Priority |
|---|---|---|---|---|---|
| T1 | **bingbot gets 403** | `curl -A bingbot` → 403 | Bing, DuckDuckGo, Yahoo and ChatGPT search (which uses Bing's index) may not crawl | Check Hostinger "bot protection" / hPanel security; register Bing Webmaster Tools and test with its live URL tool | High |
| T2 | http non-www → https www takes **2 hops** | http→https→www | Minor link-equity and crawl cost | One rule: any non-canonical → `https://www.` in 1 hop (`.htaccess`) | Low |
| T3 | **Unverified trust claims** | Footer of every page (`_footer.blade.php:23-32`, `_footer2.blade.php:24-31`): "Tripadvisor Travelers' Choice 2026" badge; "Trusted by the World's Leading Travel Brands" logos (footer + `about.blade.php:568`) | If AMA has no Tripadvisor listing (CLAUDE.md §10 says none yet), this is a misleading claim. It's a risk for Google's quality raters, Tripadvisor trademark use and customers | **Owner to confirm** the award and partner listings; remove whatever can't be proven | High |
| T4 | "Instant confirmation" wording | `activities-details.blade.php:1256` | Bookings are request-by-email, so the promise doesn't match the process | Change to "Confirmation within 24 hours" (or the real SLA) | Medium |
| T5 | No prices anywhere | "Contact for price" on all cards and details | Lower CTR and conversions; no `offers` in schema, so no price rich results | Show "from €X per person" once the owner gives prices | High (P7) |
| T6 | No visible reviews | Products show "New tour" | Weak E-E-A-T; no review rich results | Collect Google, Tripadvisor and Trustpilot reviews first; add Review schema only for reviews hosted on the site | High |
| T7 | Cannibalization: 3-day vs 4-day Fes→Marrakech | Identical title heads | Google picks one at random | Differentiate titles (see 06) | High |
| T8 | Cannibalization risk: Fes→Chefchaouen day trip vs 2-day; Casablanca→Marrakech day trip vs 2-day | Overlapping titles | Split signals | Make the duration lead the title | Medium |
| T9 | Weak internal links to new or important pages | Inlinks: `/tours/luxury` 2, September post 2, Ouarzazate 4, Agadir 5, Chefchaouen 6, Tangier 8 (products and hubs get ~106 via the menu) | Slow discovery; low internal PageRank | Add `/tours/luxury` to the Tours menu; contextual links from the homepage, `/tours`, the desert hubs and destination pages | High |
| T10 | Missing BreadcrumbList | `/`, `/locations`, `/blog`, utility pages, blog post | Small: no breadcrumb rich result there | Add the existing `_breadcrumb-schema` partial | Low |
| T11 | Core Web Vitals not measured | PSI quota exceeded 12-10; no CrUX data (too little traffic) | Unknown | Run PSI / Lighthouse for `/`, `/tours`, 1 product, 1 hub | Medium |
| T12 | GA4 key events not marked | Events fire (`generate_lead`, `whatsapp_click`, `phone_click`, `email_click`) | Conversions aren't reported | GA4 Admin → Events → mark as key events | High (5 min) |
| T13 | Homepage sitemap `<loc>` has no trailing slash; canonical has one | `…com` vs `…com/` | None (Google treats them as equal) | Optional alignment | Low |
| T14 | Old brand name in hidden media text | Full scan of 106 URLs (2026-12-13): only `/trekking` contains it, in a `display:none` block of image caption/description ("Owner of LocalMorocco Tours…", "…with LocalMorocco Tours, guided…"). `/about` only matched the normal phrase "local Morocco tour guide" | Brand mixing (breaks the project rule) plus hidden text | Edit those media custom properties in admin (trekking cover images) | Medium |
| T15 | GSC property: only non-www URL-prefix verified; no AMA API access | See 02 | No query and page data, so it looks like "no traffic" | Add a Domain property; grant the service account Restricted access | **Critical** |

## Not checked (missing information)

- Real index coverage (needs GSC). Only `site:`-style evidence exists: at least 7 www URLs rank in Semrush.
- Server logs (Googlebot crawl frequency).
- Mobile rendering screenshots.
- Hreflang: not needed, since the site is English-only.
