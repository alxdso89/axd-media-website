# Phase 2: pre-deployment baseline and rollback procedure

Captured 29 December 2026, before any Phase 2 change reached axdmedia.com.

## 1. SEO and performance baseline (live site)

### Search visibility
- No Google Search Console or Bing Webmaster verification tag on the site, and no Google tag. Search Console has no history yet.
- Web searches for "axdmedia.com AXD Media technology consulting" and for "AXD Media" South Florida AI consulting Power BI returned no axdmedia.com results.
- Sitemap: 42 URLs (17 pages, 14 projects and 11 project-category archives). No page is set to noindex.
- Internal links: 41 checked, 0 broken.

### Key pages

| Page | Words | Search title (characters) |
|---|---|---|
| Home | 565 | AXD Media \| Technology. Intelligence. Innovation. (49) |
| AI Consulting & Strategy | 561 | AI Consulting & Strategy \| AXD Media (36) |
| Data Analytics & BI | 424 | Data Analytics & Business Intelligence \| AXD Media (50) |
| Custom Applications | 448 | Custom Applications & Automation \| AXD Media (44) |
| Websites | 416 | Websites & Digital Solutions \| AXD Media (40) |
| IT Strategy | 303 | IT Strategy, Cloud & Security \| AXD Media (41) |
| Healthcare | 318 | Healthcare \| AXD Media (22) |
| Nonprofits | 391 | Nonprofits \| AXD Media (22) |
| Legal | 332 | Legal \| AXD Media (17) |
| Our Work | 525 | Our Work \| AXD Media (20) |
| About Us | 494 | About Us \| AXD Media (20) |
| Team | 9 | Team \| AXD Media (16) |

Other figures:
- Projects average 143 words.
- 5 page titles are over 60 characters.
- Every page has a meta description.
- Structured data in place: Organization, WebSite, Service and BreadcrumbList.

### Lighthouse (mobile, live)

| Page | Performance | Accessibility | Best practices | SEO | LCP | CLS | TBT |
|---|---|---|---|---|---|---|---|
| Home | 87 | 100 | 100 | 92 | 3.6 s | 0 | 0 ms |
| AI Consulting | 82 | 100 | 100 | 92 | 4.3 s | 0 | 0 ms |
| Healthcare | 82 | 100 | 100 | 92 | 4.3 s | 0 | 0 ms |
| Our Work | 72 | 100 | 100 | 92 | 4.4 s | 0 | 0 ms |

Lighthouse scores vary by a few points from run to run.

### Traffic (Independent Analytics overview, exported 29 Dec 2026)

**Last 90 days:**
- Tracking starts around 8 November; there is no data before then.
- Weekly views peaked at about 205 (about 55 visitors) in mid-November.
- They have since settled at about 70 to 130 views and 45 to 75 visitors a week.

**Last 7 days:**

| Metric | Value | Change vs. previous 7 days |
|---|---|---|
| Visitors | 22 | -63% |
| Views | 32 | -63% |
| Sessions | 27 | -60% |
| Bounce rate | 89% | |
| Views per session | 1.19 | |
| Average session | 9:45 | |
| Clicks | 0 | |

- **Traffic sources:** 100% direct. There are no search, social or referral visitors.
- **Top pages:** Home (14 visitors), Alex Dueso business card (4), then single visits to a few category and industry pages.

**Last 30 days:**
- Devices: 92% desktop, 8% mobile.
- Sessions: 79% new, 21% returning.

**Conversions:** none recorded. Form submissions were not tracked before Phase 2.

**Caveat:** the small totals include the owner's own visits and the site checks during the redesign, so real visitor numbers are likely lower. To keep future figures clean, exclude administrators in Independent Analytics → Settings → "Block by user role".

## 2. Backups

| Backup | Who | Contents |
|---|---|---|
| UpdraftPlus "Backup Now" | Owner, before uploading | Database, plugins, themes, uploads and other files: the authoritative full backup |
| REST content export | Claude, done | All 17 pages, 14 projects, both category lists, templates, template parts, navigation, settings, media list, plugin list (`axd-phase2-content-backup.zip`) |
| Previous versions | Claude, done | `axd-media-1.0.19-rollback.zip`, `axd-support-desk-1.0.1-rollback.zip` |

## 3. Rollback procedure

Use the smallest step that fixes the problem.

1. **Single page looks wrong.** Claude restores that page from the content backup. Page revisions in WordPress also work: Edit page → Revisions → previous version.
2. **Theme problem** (layout, header, redirects, SEO tags). Appearance → Themes → Add New → Upload `axd-media-1.0.19-rollback.zip` → "Replace active with uploaded". Then clear the cache: Settings → WP Super Cache → Delete Cache.
3. **Form problem.** Plugins → Add New → Upload `axd-support-desk-1.0.1-rollback.zip` → "Replace current with uploaded". Submissions already received are kept, because they are stored in the database.
4. **Full content rollback.** Claude runs `restore2.py`. It restores every page, project and category exactly as backed up and moves the new pages to the trash. Do steps 2 and 3 as well.
5. **Last resort.** UpdraftPlus → Existing backups → choose the pre-Phase 2 backup → Restore (database, themes, plugins).

Notes:
- Nothing in Phase 2 changes WordPress settings, users, media files, Wordfence, Independent Analytics or the digital business card page.
- The NFC address /team/alex-dueso/ is untouched in every step.

## 4. Deployment results (29 Dec 2026)

Deployed theme 1.0.20 and Support Desk 1.0.2:
- 11 pages updated and 4 pages created.
- Project categories tidied; Workflow Automation merged into Automation & Integration.
- Confidential-client labels added.
- Grant & Program Reporting merged into the FHJP project.

| Check | Result |
|---|---|
| 20 pages × desktop, tablet, phone | 0 errors, 0 broken images, 0 PHP messages, 0 sideways scrolling |
| Search titles, descriptions, canonicals, share images | All key pages correct, titles 37–57 characters |
| Structured data | FAQPage on 9 pages, Person on Leadership, Service on the 5 solution pages, BreadcrumbList |
| Indexing | Category archives, thank-you pages and old Team page are noindex; sitemap has 18 pages and 13 projects |
| Redirects | /team/ → /leadership/; grant project → FHJP project; old category archives → /our-work/; older redirects intact |
| Business card and NFC | /team/alex-dueso/ loads (200); vCard downloads with the correct details |
| Navigation | Header and footer: 17 links, 0 broken; new Industries item present |
| Hero | Animating; brand statement unchanged |
| Our Work filters | Desktop and phone; combined filters work |
| Contact form (live) | Lands on thank-you page; refresh doesn't re-count |
| Support form (live) | Case AXD-261229-0006 created; refresh doesn't re-count |
| Lighthouse after (mobile) | Home 84, AI 80, Healthcare 85, Our Work 81, Business 88, Leadership 88; accessibility and best practices 100; SEO 92 |
| Site Health | Loopback, HTTPS, page cache and background updates all good |
