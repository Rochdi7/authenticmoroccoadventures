# 02 — Google Search Console investigation

**Checked:** 2026-12-13/14 · Labels: **VERIFIED** (checked live or in data) · **HYPOTHESIS** (likely, not yet provable)

## 1. The screenshot

| Metric | Value |
|---|---:|
| Clicks | 0 |
| Impressions | 20 |
| CTR | 0% |
| Average position | 22.3 |
| Period | 3 months |

This matches the property seen on 2026-12-10: the **URL-prefix property `https://authenticmoroccoadventures.com/` (no www)**. The figures then were 23 impressions and position 20.3.

## 2. Canonical version and redirects — VERIFIED (live, 2026-12-13)

| Request | Result |
|---|---|
| `http://authenticmoroccoadventures.com/` | 301 → `https://authenticmoroccoadventures.com/` → 301 → `https://www.…/` (**2 hops**) |
| `https://authenticmoroccoadventures.com/` | 301 → `https://www.authenticmoroccoadventures.com/` |
| `http://www.…/` | 301 → `https://www.…/` |
| Any non-www deep URL (e.g. `/tours/luxury`) | 301 to the same path on www |
| `https://www.…/tours/` (trailing slash) | 301 → `/tours` |
| `https://www.…/index.php` | 200, canonical → `https://www.…/` (harmless) |
| Canonical tags | All 106 sitemap URLs are self-canonical on `https://www.` |
| `robots.txt` | `Allow: /`; blocks only admin, login, profile, search and `/test-mail`; points to the www sitemap |
| `noindex` | None on the 106 sitemap URLs |
| Sitemap | `https://www.…/sitemap.xml`: 106 URLs, all 200, regenerated nightly at 03:00 |

**Preferred version: `https://www.authenticmoroccoadventures.com/`.** No canonical, robots or noindex problem blocks indexing. There was no domain migration other than the www redirect of 2026-08-27.

## 3. Why the property shows almost nothing — VERIFIED

- A URL-prefix property only reports URLs that start with exactly that prefix.
- Every non-www URL redirects to www, so Google indexes the www URLs. They are reported in a www or Domain property, **not** in this one.
- "0 indexed / 105 discovered" in the earlier screenshot is exactly what a redirecting host looks like.
- The 20 impressions (HYPOTHESIS) are left over from before Google finished moving to the www URLs. The earlier screenshot showed impressions only between 9 Sep and about 8 Nov.

**This property cannot tell you whether the site gets traffic.** Do not read it as "zero traffic".

## 4. Is Google indexing the www version?

| Evidence | Result |
|---|---|
| Semrush rankings (2026-12-10) | 15 ranking rows on 7 different **www** URLs (`data/02-ama-rankings-semrush.csv`). Google can only rank pages it has indexed. **VERIFIED: at least 7 www pages are indexed** |
| Rankings growth (Semrush, US) | Keywords: Aug 4 → Sep 5 → Oct 7 → Nov 10 → Dec 12 |
| Exact number of indexed pages | **Unknown.** Needs the Pages report of a www/Domain property |
| Bot access | A browser user-agent and `Google-InspectionTool` get 200. On 2026-12-13 a spoofed `Googlebot` user-agent also got 200 (it got 403 on 2026-12-10). A spoofed `bingbot` still gets **403**. This is probably Hostinger blocking fake bots from non-Google/Bing IPs. **HYPOTHESIS: real Bing crawling may be affected.** Check in Bing Webmaster Tools |

## 5. Access — what exists and what is missing

| Access | Status |
|---|---|
| Service account `claude-seo@claude-seo-509618.iam.gserviceaccount.com` (configured on this machine) | Works, but can read only 2 other properties. **No access to any AMA property** |
| GSC exports for www/Domain | None found in the repo, reports or archive |
| Bing Webmaster Tools | Not set up (as far as the files show) |

**What I need from you (5 minutes):**
1. In Search Console, add the **Domain property** `authenticmoroccoadventures.com` (TXT record in Hostinger DNS; steps in the December implementation report §8).
2. In that property, go to Settings → Users and permissions → **Add user** `claude-seo@claude-seo-509618.iam.gserviceaccount.com` with **Restricted** permission.

Then I can pull, without any Semrush units:
- the real queries, clicks, impressions and positions per page;
- index coverage;
- URL Inspection results for the key pages;
- sitemap status.

## 6. Comparison of properties

| | Non-www URL prefix (screenshot) | www URL prefix | Domain property |
|---|---|---|---|
| Exists | Yes | Unknown (not visible to us) | Unknown (not visible to us) |
| Can show real traffic | **No** (only redirects) | Yes | Yes (all hosts and protocols) |
| Recommended | Keep, ignore | Acceptable fallback | **Yes** |

## 7. Conclusion

- There is no technical indexing or canonical problem. VERIFIED.
- The "0 clicks" report comes from **measuring the wrong property**. VERIFIED.
- Real traffic is still very low. Semrush estimates 0 visits a month and shows only 1 keyword in the top 20 (US). That is a ranking problem, not an indexing problem, and is explained in `00-executive-summary.md`.
