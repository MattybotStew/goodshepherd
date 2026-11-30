# AGENTS.md — Good Shepherd Manor

Instructions for any LLM or agent working in this repo or on the production site.

> **Picking this up mid-build?** Read **§Handoff: current build state** first. It lists the page IDs, the generator scripts, the SureForms form IDs, the tooling that lives outside the repo, and the traps that have already cost debugging time.

> **Canonical environment (changed 2026-11-23):** WP Engine **stage is the source of truth**. The dev team works directly on stage; Local is a disposable working copy pulled from it. If Local and stage disagree, stage wins. See §Deployment.

## What this project is

Good Shepherd Manor (GSM) is a residential care community in Momence, IL for men with intellectual and developmental disabilities. This repo is a **wireframe prototype only** (Vite + React). It is not the production frontend.

The production site is **WordPress on WP Engine**: **Astra + Elementor**, built from one official Astra starter template with as little customization as possible.

Agency: CloudMellow. SOW cap: **15 main pages**. Blog posts and newsletter archive items do not count.

## North star

Prefer the starter template’s layout over the React wires.

- The wires decide **what pages exist, what each page says, and which URLs to use**.
- The starter decides **how it looks**.
- If a wire asks for a layout the starter does not already have, **drop the wire**. Do not add custom CSS, custom theme files, or Elementor Theme Builder work to chase the prototype.
- Do not embed, port, or deploy this Vite app on WordPress.

## Locked stack

| Layer | Choice |
|---|---|
| Host | WP Engine (staging first, then production) |
| Theme | Astra (free). Astra Pro is optional. |
| Page builder | Elementor (free). Elementor Pro is optional. |
| Starter | **Non-Profit Organization** — `non-profit-organization-04` (premium) |
| Demo | https://websitedemos.net/non-profit-organization-04/ |
| Listing | https://wpastra.com/templates/non-profit-organization-04/ |

Import the **Elementor** version of Non-Profit Organization 04 on a **clean** WP Engine staging site. One import. Do not mix starters. This starter requires Premium Starter Templates (Astra paid plan).

The React wires in this repo now follow that starter’s section patterns (hero + 01/02/03, about split, impact counters, donate CTA band, story cards, partner row).

### Why Non-Profit Organization 04

Chosen as the production starter. It ships Home, About Us, Our Work, Stories, Donate, and Contact — enough layouts to duplicate for the 15-page SOW without designing new templates.

### Do not use these starters

- `elderly-care-02` — earlier candidate; do not mix it with 04
- `charity-02` — handwritten type, campaign colors, wrong voice
- `communities-02` — donate band on every page
- `general-hospital-04` — clinic/appointment site; Health is one program, not the brand

## Import rules

1. Fresh WP Engine staging. Never import a starter onto a site that already has pages.
2. Install Astra, then Premium Starter Templates. Choose Non-Profit Organization 04 → Elementor.
3. Decline plugins you will not use (SureCart, LatePoint, etc.) unless GSM is actually taking donations or bookings on-site.
4. After import, change only: logo, colors, type, menus, and content.
5. Duplicate existing layouts. Do not design new page templates.

## What goes where

**Astra Customizer (once, site-wide)**

- Colors, typography, container width
- Header: logo + nav + Support GSM button → `/support-gsm`
- Above-header bar: “A Place to Belong. A Life to Thrive. Support our Mission →” `/support-gsm#ways-to-give` (was the “Now Hiring — Direct Service Providers” careers bar; Erin changed it 2026-11-05. Copy is the client-approved Top Banner line from the content document.)
- The above-header bar is restyled by Additional CSS at `max-width: 921px` into a two-line stack with a white pill CTA. The pill is `min-height: 44px` and 14px to match the site's tap-target and type standard — keep both if you touch that block, and reset the bar to the inline underlined link at ≥922px.
- Footer: contact, quick links, newsletter, Facebook, Privacy, Accessibility, copyright
- Sticky header

Do **not** rebuild header or footer in Elementor.

**Elementor (page canvases only)**

- Home, About, Programs landing, four program pages, Support GSM cluster, Events, Newsletters, Careers, Contact
- Reuse imported layouts: Our Work for program pages, Stories for News, Donate for Ways to Give / Endowment, Contact for Careers extras as needed

**WordPress native**

- News & Updates = Posts + category archive (`/news`)
- Jobs = Careers page sections, or posts in a `jobs` category — not a custom plugin unless required
- Contact + newsletter = starter/Elementor forms wired to a real destination
- Privacy = a simple page (does not count against the 15)

**Astra Pro** — buy only for above-header banner, Programs dropdown, or header button if free Astra cannot do them cleanly.

**Elementor Pro** — skip unless Theme Builder or popup forms become necessary. They should not.

## The 15-page SOW (14 pages built)

Canonical source in this repo: `src/pages/SitemapPage.jsx`.

**Vocational Program is gone.** Client direction 2026-11-06: its content now lives inside Community Day Services (the `vocational-classroom` section), so there are 14 main pages — one under the SOW cap. Page 2089 is a **draft** and `/programs/vocational/` 301s to `/programs/community-day-services/#vocational-classroom` (rule in `mu-plugins/gsm-redirects.php`). Do not resurrect the page or re-add it to a menu.

| # | Page | Slug | Notes |
|---|---|---|---|
| 1 | Home | `/` | Gateway |
| 2 | About Us | `/about` | Sections: History; Mission, Vision & Values; Affiliations; Accessibility |
| 3 | Programs & Services | `/programs` | Landing |
| 4 | Community Day Services | `/programs/community-day-services` | Sections: the seven CDS classes + Additional Activities; Digital Den is the `#digital-den` section; absorbs the old Vocational content |
| 5 | Residential Living | `/programs/residential-living` | Sections: personalized support, leadership, staff, comfort/safety, communications, history, closing |
| 6 | Health & Well Being | `/programs/health-well-being` | Sections: supporting health, McAllister Infirmary, nursing, voice in care, consistent support, community care, closing |
| 7 | Community Engagement | `/programs/special-olympics` | Was the Special Olympics page; keeps that locked slug. Special Olympics is now a section. Sections: outings, Special Olympics, arts, outdoors, volunteering, GSM events |
| 8 | Support GSM Foundation | `/support-gsm` | Merged: GSM Foundation + Ways to Give (Erin feedback). Numbered cards + jump bar with sections for Foundation, Ways to Give, Endowment, Events. Memorial/tribute gifts live inside Ways to Give. |
| 9 | Shepherd Endowment Society | `/shepherd-endowment-society` | Real copy in `src/data/endowment.js` (from production site) |
| 10 | Events | `/events` | Real copy. Numbered cards + sections: Fall Festival, Golf Invitational, Brunch Auction, Community & Family Events |
| 11 | News & Updates | `/news` | Blog hub (counts as a page) |
| 12 | Newsletters & Family Resources | `/newsletters` | Real copy: The Messenger signup + Recent Issues archive (3 issues). Contact-guided layout: overlapping quick-links bar, split signup, issue cards, News CTA. PDFs still placeholders |
| 13 | Careers | `/careers` | Real copy. Sections: intro feature, Benefits, Our Culture, Job Openings (DSP + RSD), Apply Today. Images pending (In-Progress) |
| 14 | Contact Us | `/contact` | Real copy. Form, staff directory, map link, Thank a Staff Member. Facebook is the only social profile GSM maintains |

Utility (not in the 14): `/privacy`. Accessibility lives on About (`/about#accessibility`) and in the footer.

Programs is a **parent page** with four children, in this order — Community Day Services, Residential Living, Health & Well Being, Community Engagement — so breadcrumbs read `Home › Programs › Residential Living`. The header dropdown, the program-page sidebar, the Programs landing cards and the homepage cards all use that same order (client direction 2026-11-06). Keep them in sync.

Do **not** publish the React `/sitemap` diagram. It is a project artifact.

### Sections vs pages

These are sections, not extra pages: History, Mission/Values, Affiliations, Accessibility, Digital Den, Health subtopics, event types, job openings/benefits, contact form/directory/map/thank-a-staff.

Phase 2 may promote a section to a page. Keep the original hash when promoting so old links still work.

## Starter page remap

| Imported 04 page | Becomes |
|---|---|
| Home | Home — swap copy and photos only |
| About Us | About Us |
| Our Work | Programs landing, then **duplicate four times** for the four programs |
| Stories | News & Updates |
| Donate | Ways to Give |
| Contact | Contact Us |

Duplicate those same layouts for GSM Foundation, Endowment, Events, Newsletters, and Careers. Do not start blank Elementor canvases.

Homepage spec is **`src/pages/HomePage.jsx`** (Figma `9137:3182`) — *not* the older `9009:2` wire (`design/node-9009-2.png`). Client decision 2026-10-02: the React proto wins; the 9009:2 order below it is superseded. Live page is **315**, built with Elementor.

**Page 315 is generated, not hand-built.** `_tools/build_home_replica.py` emits the page as native Elementor containers + heading / text-editor / button / image widgets (no raw HTML, no custom CSS on the page), so it stays editable in the Elementor editor:

```sh
python3 _tools/build_home_replica.py                 # writes /tmp/home_replica.json
./_tools/apply_elementor.sh 315 /tmp/home_replica.json
```

**Every other content page is generated by `_tools/build_pages.py`**, which shares `_tools/elementor_kit.py` with the home builder:

```sh
python3 _tools/build_pages.py all                    # /tmp/page_<id>.json for all 13
python3 _tools/build_pages.py 2088                   # just Community Day Services
./_tools/apply_elementor.sh 2088 /tmp/page_2088.json
```

Page IDs in the script: 316 About, 317 Programs, 2088 Community Day, 2127 Community Engagement, 2090 Residential, 2091 Health, 2092 Support GSM, 2093 Endowment, 2094 Events, 318 News, 2095 Newsletters, 2096 Careers, 319 Contact. (2089 Vocational is a draft — it has no builder entry.) Copy is read from `_tools/page_data.json` (a JSON dump of `src/data/*.js`); regenerate it when the data files change.

Contact embeds two SureForms forms by ID — **2056** (Simple Contact Form → “Send Message”) and **2370** (Thank a Staff Member → “Send thanks”). The builder references them with the `sureforms_form` widget, so editing a form in SureForms updates the page without touching the script.

Edit the scripts and re-apply when the wire changes, rather than editing pages in Elementor and letting the two diverge. Key conventions baked in: `content_width: 'full'` on anything with a `width`, `flex_*` prefixes for flex settings, `_element_id` for anchors, and responsive `typography_font_size_tablet/mobile` mirroring the wire's `clamp()` scale (h1 64 → 44 → 40; section h2 44/48 → 36).


Section order:

1. Hero — Figma `9046:787` (photo overlay, one CTA). Headline: “A Community of Compassion, Dignity, and Purpose.” CTA: **“Learn more” → `/about`** (the React wire is authoritative; an earlier “Now Hiring! Apply Today” CTA lives in the above-header banner, not the hero). Button uses GSM blue, not 04 lime. **Every page uses the hero header** (transparent at top, white on scroll) — `PageHero` renders the shared `.home-hero` photo-overlay hero, and the slug list is `HERO_HEADER_PATHS` in `src/data/header.js`. The sitemap artifact (`/sitemap`) keeps its own header. Inner spacing matches the wire (`Layout.css`): H1 → lede **20px**, lede → button **32px**. `hero_p` sets Elementor's `paragraph_spacing: 0`; otherwise the theme's 1.6em `<p>` margin stacks on the widget margin and the button drifts 70px away.
2. Intro strip — Figma `9046:813` overlapping the hero (3 cards, white card with 1px dividers, pulled up 160px): 01 Get Involved → `/events` / 02 Donate → `/support-gsm` / 03 News You Can Use → `/news`, Learn more.
3. Our Impact — Figma `9046:948`: “Our Mission & Vision: Serving with Dignity” + mission statement + 4 counters (**55+** years / 100+ men / **2** core programs / 1971 founded). Heading left / statement right, then the counters. No eyebrow label above the h2, no donate band.
4. Our Programs & Services — **4** cards, in client order (2026-11-06): Community Day, Residential Living, Health & Well Being, Community Engagement, + View all. **Community Engagement** is the page at `/programs/special-olympics`; Special Olympics is a section there. Vocational is not a page and not in this row.
5. About Us / Mission — eyebrow → **real `<h2>`** (“…for over 55 years.”) → one paragraph → bordered Read More, staggered 4-image mosaic. The heading must be `header_size: h2`, not `p` — otherwise the section has no heading element at all.
6. Stories — “What's Happening at GSM” + 2 story cards. **Not in the proto; kept by client decision 2026-10-02** for events promotion. Sits above the foundation section.
7. Support GSM Foundation — 4 cards: 01 GSM Foundation → `/support-gsm`, 02 Events → `/events`, 03 Shepherd Endowment Society → `/shepherd-endowment-society`, 04 Memorial or Tribute → `/support-gsm#ways-to-give` (no standalone memorial section). `#fafcfe` background, centered h2.

Home does **not** get `gsm_cta_band`, and the Get Involved (Donate/Volunteer/Careers) block was removed — client decision 2026-10-02. Every other content page keeps `gsm_cta_band`. Do not re-add either to page 315.

Header nav: About, Programs & Services, Support GSM, News & Updates, Careers, Contact + Support GSM button (About and Programs & Services carry dropdowns, as in WordPress).

### Elementor: container width needs `content_width: 'full'`

Elementor only prints `--width` when the container's `content_width` is `'full'` — see the `width` control's `'condition'` in `wp-content/plugins/elementor/includes/elements/container.php`. A card with `width: 20%` and no `content_width` renders at the default `100%` and stacks vertically, silently. Every card in a horizontal row on Home (and any new one) must set `content_width: 'full'`. This cost a full debug cycle on page 315.

### Page JSON must stay host-agnostic

`_tools/elementor_kit.py` and `_tools/build_home_replica.py` emit upload URLs
root-relative (`/wp-content/uploads/...`), never `https://goodshepherd.local/...`.
The same generated JSON is applied to Local **and** to stage, so an absolute URL
bakes the Local domain into the stage pages — the WebP passthru then wraps it a
second time and the background silently dies. If a page's `_elementor_data`
contains `goodshepherd.local` on stage, that page was applied from a stale or
hand-edited file.

The same rule applies to Additional CSS: the hero / CTA / donate backgrounds use
root-relative URLs so one stylesheet serves both hosts.

### Responsive layout: three fixed breakpoint traps

All three were found by resizing real pages, not by the overflow sweep — the
automated check reported "no issues" because none of them widen the document.

| Band | Trap | Fix (already applied) |
|---|---|---|
| any | Elementor's **Sticky** setting on the program sidebar pins it with `position: fixed` and keeps it on top of the newsletter band after the article ends | sidebar carries no Elementor sticky; Additional CSS does `position: sticky` at `min-width: 1025px`, which stops at the article row |
| 768–921 | the program row kept `calc(100% - 296px)` for the article and a 240px sidebar, so the column scrolled away and left a 296px dead gutter with 205px gallery tiles | `flex_direction_tablet: column` on `pg_body`, both columns `width_tablet: 100%` |
| 923–1010 | logo + six nav items + the Support GSM button have a hard minimum of 1008px, so the page scrolled sideways at tablet widths | Additional CSS hides the duplicate header CTA in `923–1024px`; the nav's own Support GSM item covers it |

The nav container does not shrink with its type size — at 13px/5px padding it
still bottomed out at 952px — so shrinking text is not a fix for that band.

### Elementor: flex settings need the `flex_` prefix

Same silent failure, different keys. Flex is a **group control**
(`Group_Control_Flex_Container`, `includes/controls/groups/flex-container.php`) whose
fields are stored with a `flex_` prefix. Elementor accepts the bare names into
`_elementor_data` and then emits no CSS for them at all.

| Dead key | Real key |
|---|---|
| `justify_content` | `flex_justify_content` |
| `align_items` | `flex_align_items` |
| `align_content` | `flex_align_content` |
| `wrap` | `flex_wrap` |
| `gap` (`{unit,size}`) | `flex_gap` (`{unit,size,row,column,isLinked}`) |
| `css_id` | `_element_id` (container.php:1770) |

Symptom: a `space-between` table row renders run-on
(`Member LevelsCurrent GiftDeferred Gift`); a "centred" CTA band hugs the left edge
with the button touching the headline. `flex_direction` was never affected, so rows
still laid out horizontally — which is what makes it easy to miss.

**Do not "fix" the dead keys on Home (315).** `prog_row`, `story_row`, `support_row`
and `support_card_*` carry dead `justify_content`/`gap` and are correct *because* they
are inert: 5 cards at `width:20%` plus a `gap` exceeds 100% and would wrap. Only
`gsm_cta_band` (14 pages) was migrated — see `PLAN.md` §6.7.

## Support GSM Foundation wire (`/support-gsm`)

**Merged page:** GSM Foundation + Ways to Give combined into one page per Erin feedback. The page uses a **tab-style jump bar** that scrolls to **stacked anchor sections**. The `SectionTabs` component renders four jump links labelled from each section's `eyebrow`; clicking smooth-scrolls to the matching `#id` anchor and the active tab highlights via scroll-spy. Content is fully stacked via `SplitSection`. Section data lives in `src/data/getInvolved.js`.

Section order:

1. **Hero** — breadcrumb "Support GSM", title **GSM Foundation** (client content matrix 2026-11-04; the page is still named "Support GSM Foundation" in nav and metadata), real lede about the Foundation founded in 1981. `PageHero` + transparent header.
2. **Numbered cards** — `HomeIntroStrip variant="involved"` with `foundationIntroColumns`: 01 Donate → `#ways-to-give`, 02 Volunteer → `#events`, 03 Make A Lasting Impact → `/shepherd-endowment-society`. Hash targets render as native anchors so they scroll (React Router `Link` does not).
3. **Jump bar** — `SectionTabs` **sticky** just below the header once you scroll. Four scroll-to links: GSM Foundation, Ways to Give, Shepherds Endowment Society, Events. Active link gets a blue underline.
4. **GSM Foundation** — `SplitSection` `#foundation`: copy left, image right. Eyebrow + title "Supporting the Manor for over 45 years" (Foundation founded 1981).
5. **Ways to Give** — `#ways-to-give`, **flipped** (image left). Title "Every gift stays on campus". Copy covers the three signature events, Christmas Appeal, general gifts, Family Donor Program, tribute and memorial gifts, and the Endowment Society. The "Ways to Give →" CTA links to the Qgiv giving form that backs the live Foundation donation page (`https://secure.qgiv.com/for/wdof/`, external, opens in a new tab).
6. **Shepherds Endowment Society** — `#endowment-society`, normal split. Title "Your Legacy. Their Future."; link → `/shepherd-endowment-society`.
7. **Events** — `#events`, **flipped**. Bullets: Fall Festival, Golf Invitational, Brunch Auction, Community & Family Events. Link → `/events`.
8. **Global Support GSM CTA** — `GetInvolvedCta` in `Layout.jsx` (blue band before footer newsletter, title updated to "Support GSM Foundation"). Not duplicated on the page canvas.

**Memorial/Tribute is no longer its own section or tab** (client content matrix 2026-11-04). Memorial and tribute gifts are described inside Ways to Give, so the header dropdown and footer "Memorial or Tribute" links now target `/support-gsm#ways-to-give`.
### Reusable section modules (React wires)

Extracted from About and reused on inner pages — **do not** invent new layout patterns when these fit:

| Component | Use for |
|---|---|
| `PageHero` | Shared photo-overlay hero on all pages in `HERO_HEADER_PATHS` |
| `HomeIntroStrip` | Overlapping 3-card strip (`home` / `about` / `involved` / `page` variants) |
| `AboutMissionSection` | Photo mosaic + copy (About hero overlap; optional eyebrow/title props) |
| `SplitSection` | Eyebrow + h2 + copy + image placeholder; `flip`, `alt`, `softImage`, optional link |
| `SectionTabs` | Sticky tab-style jump bar that scrolls to stacked anchor sections + scroll-spy (Support GSM Foundation landing) |
| `HistoryTimelineSection` | Horizontal scroll timeline (`src/data/history.js`) |
| `AffiliationsSection` | Partner pills split |
| `ProgramsIntroSection` / `ProgramsServicesSection` | Programs landing |
| `ImpactSection` | Home impact counters |
| `GetInvolvedCta` | Site-wide blue CTA band in `Layout` |

Data files: `src/data/getInvolved.js` (Support GSM landing jump-bar sections), `src/data/endowment.js` (Endowment page copy), `src/data/history.js`, `src/data/placeholders.js` (lorem), `src/data/header.js` (nav + hero-header slugs).

## URLs that must not be used

The React prototype has leftover hash URLs. They are wrong. Use the table above.

| Wrong (prototype) | Right |
|---|---|
| `/programs#health` | `/programs/health-well-being` |
| `/programs#community-day` | `/programs/community-day-services` |
| `/programs#vocational` | `/programs/community-day-services#vocational-classroom` (page retired; old URL 301s there) |
| `/programs/special-olympics` (new) | `/programs/special-olympics` |
| `/programs#residential` | `/programs/residential-living` |
| `/support-gsm#events` | `/events` |

## Global chrome

Header nav (6 items): **About** (dropdown → About Us, Mission, Vision & Values, Our History, Affiliations, Accessibility), **Programs & Services** (dropdown → Programs & Services + the five program pages), **Support GSM** (dropdown → GSM Foundation, Events, Shepherd Endowment Society, Memorial or Tribute), **News & Updates** (plain link to `/news` — no dropdown), Careers, Contact. Plus Support GSM button → `/support-gsm`. `/newsletters` is deliberately **not** in the header on either side; it is reached from the footer “Get Involved” column (client call, 2026-11-05; footer link added 2026-11-30).

The header nav and the React wire's `NAV_ITEMS` are kept identical — same labels, same order, same targets — including the `#foundation` / `#ways-to-give` hashes. `_tools/verify_site.php`-style checks aside, when you change one, change the other the same day. Menu item padding is `header-menu1-menu-spacing` desktop `10px` (tablet `12px`); the six items plus the About caret overflow the header and wrap Contact onto a broken second row at ≥1280 when it is left at the Astra default of `16px`.

Footer: phone `(815) 472-3700`, P.O. Box 260, 4129 N. State Route 1-17, Momence, IL 60954; quick links; newsletter (real list, labeled field); Facebook `https://www.facebook.com/goodshepherdmanormomence/` (the client's own legacy `facebook.com/pages/Good-Shepherd-Manor/121959794503212` redirects here — `goodshepherdmanor` is a different, unused page); Privacy; Accessibility; `© 2026 The Good Shepherd Manor`. In WordPress the footer is two columns — free Astra caps it there.

## Design tokens (Astra Customizer only)

Set once. Do not restyle per page in Elementor.

Astra 04 layout, GSM blue as the primary (replace 04 lime in Customizer).

| Token | Astra var | Value |
|---|---|---|
| Accent / buttons | `--ast-global-color-0` | `#0089DF` |
| Accent hover | `--ast-global-color-1` | `#006BB3` |
| Headings | `--ast-global-color-2` | `#002A4E` |
| Body text | `--ast-global-color-3` | `#303336` |
| Alternate background | `--ast-global-color-4` | `#FAFCFE` |
| White / header / footer | `--ast-global-color-5` | `#FFFFFF` |
| Muted | `--ast-global-color-6` | `#C8D4E0` |
| Rules | `--ast-global-color-7` | `#000000` |
| Font | | DM Sans |
| Container | | 1200px |

Home uses Astra’s transparent header over the hero (white type, white logo). Inner pages use a solid white header and navy type. While the mobile menu is open (`body.ast-main-header-nav-open`), Additional CSS forces that header bar solid white and swaps the logo to `gsm-logo-color.svg` so the white logo is not left sitting on the hero photo. Footer columns are the Astra builder; the newsletter band above them is a separate Elementor template (below).

### Contrast: use `#006BB3` for blue text and button fills

`#0089DF` on white is **3.59:1**, and white on `#0089DF` is the same — both fail WCAG AA for body-size text (4.5:1). The React wire therefore keeps `#0089DF` only for decorative fills and graphics, and uses two derived tokens for anything readable:

| Token | Value | Ratio on white |
|---|---|---|
| `--ast-color-link` | `#006BB3` | 5.46:1 |
| `--ast-color-link-hover` | `#004F85` | 7.9:1 |

Applied to: `.text-link`, card/CTA links, eyebrows and labels in the article sidebar, timeline years, breadcrumb hover, primary buttons (`.btn--primary`, `.home-btn--blue`, `.header__donate`), and the skip link (navy background). The above-header banner keeps a light blue `#9FD0FF` (7:1) on navy. The required-field asterisk is `#B42318`.

**When the site moves to WordPress:** set the Astra *button* and *link* colours to `#006BB3` in the Customizer (or accept AA failure). This is a client decision — the brand accent stays `#0089DF` for graphics.

Stage already does this where axe flagged it: header CTA `#006BB3`, program sidebar current item `#006BB3` (in Elementor data so it stays editable), required asterisk `#B42318`, and the nav's active **parent** white over hero pages only (see §Stage fixes 2026-11-13).


## Content sources in this repo

Use these for copy, section order, and IA. Do not treat their CSS as a spec.

| File | Use for |
|---|---|
| `src/pages/SitemapPage.jsx` | 15-page IA, sections, SOW notes |
| `src/pages/HomePage.jsx` | Homepage spec — Figma `9137:3182` (wins over the `9009:2` wire) |
| `design/node-9009-2.png` | Shared homepage wireframe export — **superseded by `HomePage.jsx`** (reference only) |
| `design/figma-node-6-124.png` | Support GSM Foundation wire export (legacy Figma node) |
| `src/pages/FoundationPage.jsx` | Support GSM Foundation merged page (`/support-gsm`) — combined GSM Foundation + Ways to Give |
| `src/pages/*.jsx` | Remaining 15-page wires (About through Contact) |
| `src/data/getInvolved.js` | Support GSM landing split-section content + IDs |
| `src/data/endowment.js` | Shepherd Endowment Society page copy (real) |
| `src/data/history.js` | About timeline entries |
| `src/data/site.js` | Shared stats, program cards, news, jobs |
| `src/data/programs.js` / `src/data/health.js` | Program page copy and section IDs |
| `src/data/header.js` | Nav items, hero-header slug list, active-state helpers |
| `src/styles/starter.css` | Shared 04-style layout classes (not a WP spec) |
| `src/components/Layout.jsx` | Nav labels, footer contact, above-header banner, Donate, `GetInvolvedCta` |
| `src/components/ProgramPage.jsx` | Program page **section order** only |
| `design/sitemap-structure.md` | Figma extract (older; SitemapPage wins on conflicts) |

> **Current state (client review round):** Descriptive body copy is placeholder **lorem ipsum** (Home, About, Support GSM Foundation, news article bodies, and the global CTA band). Keep headings, titles, slugs, eyebrow labels, contact data, structured lists (e.g. Endowment gift methods/levels), and timeline years as-is; only paragraph/body prose is placeholder. Replacing with real copy awaits client review. **Exceptions — fully real copy:** `/shepherd-endowment-society` (sourced 2026-10-02 from the client's own production page `goodshepherdmanor.org/foundation/shepherds-endowment-society/`; `src/data/endowment.js` matches it), `/programs/community-day-services` (client-supplied 2026-11-04; `src/data/programs.js` `communityDay`), `/programs/residential-living` (client-supplied 2026-11-04; `src/data/programs.js` `residential`), `/programs/health-well-being` (client-supplied 2026-11-04; `src/data/health.js`), `/programs/special-olympics` (client-supplied 2026-11-04; `src/data/programs.js` `communityEngagement` — the page is presented as Community Engagement), `/events` (client-supplied 2026-11-04; `src/pages/EventsPage.jsx`), `/careers` (client-supplied 2026-11-04; `src/data/careers.js`), `/newsletters` (client-supplied 2026-11-04; `src/pages/NewslettersPage.jsx`), `/contact` (client-supplied), and the `/news` hub page furniture (client-supplied 2026-11-04; `src/pages/NewsPage.jsx` + `site.js` `newsItems` — article bodies are still lorem). Use those as the reference for other real GSM prose.

Health & Well Being is the first program to build. Its section IDs: `supporting-health`, `mcallister-infirmary`, `nursing`, `voice-in-care`, `consistent-support`, `community-care`, `closing`. These replace the earlier placeholder anchors (`clinic`, `pharmacy`, `supports`, `transportation`); production page 317 still carries those until it is rebuilt from this content.

Community Day Services is fully real copy (client-supplied 2026-11-04). Its section IDs: `economics`, `personal-living-skills`, `digital-den`, `civic-engagement`, `physical-fitness`, `vocational-classroom`, `seniors`, `activities`. The `/news/digital-den-community-day` article keeps `#digital-den` pointing here.

Residential Living is fully real copy (client-supplied 2026-11-04). Its section IDs: `personalized-support`, `leadership`, `our-team`, `comfort-safety`, `staying-connected`, `history`, `making-home-happen`.

Community Engagement is fully real copy (client-supplied 2026-11-04) and lives at the locked `/programs/special-olympics` slug — the home card and nav already label it Community Engagement. Its section IDs: `following-interests`, `special-olympics`, `arts`, `outdoors`, `giving-back`, `gsm-events`. CDS, Community Engagement, Residential, and Health all list their sections in `ArticleSidebar` via `SECTIONS_BY_PATH`; `site.js` `programs` must include a page for its sidebar entry to appear.

## Handoff: current build state (read this first)

**Where things are**

| Thing | Location |
|---|---|
| WordPress site (canonical) | WP Engine stage, `https://goodshephe3dev.wpenginepowered.com` |
| Local working copy | Local by Flywheel, `~/Local Sites/goodshepherd`, https://goodshepherd.local — pull from stage |
| React wire (source of truth for content) | this repo, `src/` |
| Elementor page generators | this repo, `_tools/` |
| WP-CLI wrapper | `~/Local Sites/goodshepherd/_tools/wp.sh` — **outside the repo**, see below |

**All 15 SOW pages plus Privacy are built** in Elementor on stage and mirrored to Local, generated from the React wire. Nothing on the WordPress side is hand-drawn: it is all native containers + heading / text-editor / button / image / icon-list widgets.

```
_tools/elementor_kit.py        shared helpers (px, gap, heading, text, button, image, section)
_tools/build_home_replica.py   page 315
_tools/build_pages.py          every other page (`all`, or a single page ID)
_tools/page_data.json          JSON dump of src/data/*.js — copy source for the generators
_tools/refresh_page_data.sh    regenerates page_data.json from src/data
_tools/apply_elementor.sh      applies a JSON file to a post + clears Elementor caches
```

Rebuild loop. Generate locally to check the JSON, but land the change on **stage** (the canonical site) and pull it back into Local:

```sh
./_tools/refresh_page_data.sh                 # only after editing src/data/*.js
python3 _tools/build_pages.py all             # -> /tmp/page_<id>.json
./_tools/apply_elementor.sh 2088 /tmp/page_2088.json   # Local preview only
# then apply /tmp/page_2088.json to stage via the team's process, and pull stage -> Local
```

**Page IDs:** 315 Home · 316 About · 317 Programs · 2088 Community Day · 2127 Community Engagement · 2090 Residential · 2091 Health · 2092 Support GSM · 2093 Endowment · 2094 Events · 318 News · 2095 Newsletters · 2096 Careers · 319 Contact · 3 Privacy (plain content, not generated) · 2089 Vocational (draft, 301s to CDS).

**Forms** (SureForms, referenced by ID — editing a form updates the page, no rebuild needed):
- **2056** Simple Contact Form → “Send Message”
- **2370** Thank a Staff Member → “Send thanks”
- **2202** Newsletter Signup → “Sign Up”. The site-wide band is the Elementor section template **Newsletter band** (post **2375**, Templates → Saved Templates). Astra’s above-footer HTML (`astra-settings` → `footer-html-1`) is only `[elementor-template id="2375"]`. Edit the heading, lede, and form widget in that template. Do not replace the shortcode with raw HTML (`_tools/wire_forms.php` will not). The glass pill, blue glow, and vertically centered field text are Additional CSS scoped to `.elementor-element-nlband` and `.elementor-element-nlright`. Newsletters embeds form 2202 with a **SureForms Form widget** (`srfm_form_block: 2202`), not a shortcode, so it is editable in Elementor like any other widget.

**Outbound email: `mu-plugins/gsm-mail.php` (source: `_migration/mu-plugins/gsm-mail.php`).**
Stage as built has **no mail transport**: `sendmail_path` points at `/usr/sbin/sendmail`, which does not exist, and nothing listens on `127.0.0.1:25`. PHP `mail()` therefore fails below WordPress — `wp_mail()` returns false with no log line, so password resets, new-user mail and all three SureForms notifications vanish silently. This is a local misconfiguration, **not** a WP Engine platform limit: outbound 465/587 is open and WPE supports `wp_mail()`. The mu-plugin routes PHPMailer over SendGrid SMTP and is **inert until `GSM_SMTP_PASS` is defined in `wp-config.php`** (other constants: `GSM_SMTP_HOST`, `GSM_SMTP_PORT`, `GSM_SMTP_SECURE`, `GSM_SMTP_USER`, `GSM_MAIL_FROM`, `GSM_MAIL_FROM_NAME`, `GSM_SMTP_DEBUG`). It also logs `wp_mail_failed` and defaults the From to `info@goodshepherdmanor.org`. The zone is `SPF … -all` with `DMARC p=quarantine` and already includes `sendgrid.net`, so the From domain must be DKIM-verified in SendGrid or the client's own form notifications get quarantined. Never set `GSM_SMTP_DEBUG` to 2 on stage — it dumps credentials into the log.

**Media:** the client's live media library was imported (209 attachments as of 2026-11-04): program photography, `/dollars-at-work/` set, golf galleries, event flyers, plus four pre-cropped mosaic images (2371–2374) at the wire's ratios. Real GSM photos are used everywhere; the Unsplash stand-ins exist only in the React prototype.

**Tooling that lives outside the repo.** `apply_elementor.sh` expects `~/Local Sites/goodshepherd/_tools/wp.sh`; it is not committed. Recreate it if missing:

```sh
# PHP ships with Local; WP-CLI does not
curl -sSLo ~/Local\ Sites/goodshepherd/_tools/wp-cli.phar \
  https://raw.githubusercontent.com/wp-cli/builds/gh-pages/phar/wp-cli.phar
# wrapper: Local PHP + per-site MySQL socket, see the file itself
```
The socket is `~/Library/Application Support/Local/run/<id>/mysql/mysqld.sock`; the wrapper discovers it.

**Gotchas that already cost time**
- A stray `app/public/.maintenance` file appears after some WP-CLI runs and puts the whole site into a 503. Delete it.
- Elementor caches `_elementor_element_cache`, `_elementor_css` and `uploads/elementor/css/post-<id>.css`. Always apply through `apply_elementor.sh`, never `wp post meta update` directly.
- Additional CSS (`wp_posts` ID 2078, `wp_get_custom_css`) still has a global `.srfm-submit-button { border-radius: 8px !important }`. The newsletter pill wins only because `.elementor-element-nlright .srfm-submit-button` is more specific and also uses `!important`. Old `.gsm-signup` rules are dead; do not add new ones.
- The mobile drawer lives inside `.header` (z-index 100) — the above-header banner must not cover the drawer's close button. In practice the bar sits above the header in normal flow (Additional CSS gives it `z-index: 101`), so they never overlap; measured at 360px and 390px with the menu open, the bar ends at 85px, the close button starts at 109px, a 24px gap. Re-check that gap if you change the bar's padding or stack it further.

**Well-known content gaps (not build bugs)**
- ~~Vocational (2089) is lorem in both React and WordPress — waiting on the client.~~ Resolved 2026-11-06: the page is retired (draft) and its content lives in Community Day Services.
- “Apply for Clinical Service Provider →” under the RSD posting is the client's verbatim text; likely a copy-paste slip, left as supplied.
- Newsletter archive entries are placeholders — the client's site has no 2025/2026 issues.
- Contact has Facebook only. No Instagram or LinkedIn profile exists.
- The map is a “Open in Google Maps” button, not an embedded map (Local has no Maps API key).

**Do not** hand-edit generated pages in Elementor and expect it to survive: change the script and re-apply, or accept the drift and stop using the generator for that page.

**Verifying a change** (the loop used while building these pages):

```sh
# 0. assert the documented state: page IDs/slugs, builder mode, form IDs and
#    recipients, newsletter template + footer slot, the 28 program anchors,
#    /news links, image files on disk. Exits non-zero on any failure.
./_tools/wp.sh eval-file _tools/verify_site.php

# 1. every route returns 200
for p in "" about programs support-gsm events news newsletters careers contact privacy; do
  printf '%-14s ' "/$p"; curl -sk -o /dev/null -w '%{http_code}\n' "https://goodshepherd.local/$p/"
done

# 2. no horizontal scroll at 390 / 1024 / 1440, plus a full-page screenshot
#    (Playwright MCP: contexts need ignoreHTTPSErrors:true for .local)
```

`verify_site.php` finds the repo through `GSM_REPO`, falling back to
`$HOME/Developer/goodshepherd`. Point it elsewhere on another machine.

A page is "done" when it renders at 1440/1024/390 with no horizontal overflow, the H1 is correct, and every image resolves.

The last full pass (2026-11-04) checked all 16 pages at **320 / 360 / 390 / 768 / 921 / 922 / 1024 / 1440** with no overflow anywhere.

## Stage fixes 2026-11-13 (verified) — do not regress

Everything below is live on stage **and** Local, verified by measurement (not by eye), and driven by scripts in `_tools/` so it can be re-applied instead of hand-edited.

### Hero system: content is centred in the *visible* area

The transparent header floats **on top of** the hero, so geometric centring puts the copy one header-height too high. The top padding is therefore `header height + base`, the bottom stays at base, and `justify-content: center` does the rest — any extra hero height then splits evenly and the offset survives.

The header is four different heights, and Elementor only has three breakpoints:

| Viewport | Header | Hero min-height | page hero top / bottom | post hero top / bottom |
|---|---|---|---|---|
| ≥1230 | 176px | 560 | 282 / 134 | 296 / 120 |
| 922–1229 | 151px | 520 | 257 / 134 | 271 / 120 |
| 768–921 | 190px | 520 | 286 / 124 | 300 / 110 |
| ≤767 | 177px | 480 | 259 / 110 | 273 / 96 |

- Elementor carries the `min_height` (and stale desktop/tablet/mobile padding); **Additional CSS** sets every hero's padding per band with `!important`, because the header height does not follow Elementor's breakpoints.
- **Consequence: hero padding is not editable in Elementor.** Changing it there has no effect. Edit the CSS block (`/* GSM hero vertical centring */` in Additional CSS, written by `_tools/hero_centering_css.php`) or re-measure the header first.
- Scripts: `_tools/hero_centering.php` (Elementor values), `_tools/hero_centering_css.php` (all hero padding + nav band fix), `_tools/hero_inner_spacing.php` (H1 → lede gap).
- **Centred by eye, not by box.** Measure from the lowest header ink (logo or nav text) to the H1 cap top, and from the last text baseline or button bottom to the visible hero edge (or the top of the card strip). Every hero, Home included, sits at the same optical offset for a given width: −10 at ≥1230, −5 at 1150, −8 at 1000, −14 at 768–921, −15 at 390, all within 1px (2026-11-13). Page heroes are `header + base − 14` on top and `base + 14` on the bottom. Home is `header + base − 20` / `overlap + base + 20`, because its copy ends on a hard-edged button. Don't re-equalise the boxes.
- **Hero inner spacing matches the wire (`Layout.css`):** H1 → lede **20px**, and no margin under the lede. On Home, lede → button is **32px**. `hero_p` sets Elementor's `paragraph_spacing: 0`, because the theme's 1.6em `<p>` margin otherwise adds ~30px of hidden space under the lede and throws the centring off. The post template hero (eyebrow / title / date, 16 / 16) is separate and keeps its own padding.
- **Card strips that overlap the hero count against the bottom.** Five pages pull a white card strip up over the hero, so "bottom" means the top of the cards, not the hero edge. Bottom padding on those pages is the page-hero bottom plus the overlap, set per page (`.page-id-N`) in the same CSS block:

  | Page | Overlap desktop / tablet / mobile | padding-bottom ≥1025 / 922–1024 / 768–921 / ≤767 |
  |---|---|---|
  | Home 315 (`#home-intro`) | 160 / 96 / 64 | 300 / 236 / 226 / 180 (top 276 / 251 / 280 / 253) |
  | Support GSM 2092, Endowment 2093, Events 2094 (`cards_strip`) | 120 / 80 / 56 | 254 / 214 / 204 / 166 |
  | Contact 319 (`contact_bar`) | 56 / 56 / 56 | 190 / 190 / 180 / 166 |

  If you change a strip's negative margin in `build_pages.py` / `build_home_replica.py`, change these numbers too.

### Header nav wrapped at 1230–1269px

Six nav items plus the Support GSM button overflowed onto a second row in that band (masthead grew to 251px). Additional CSS tightens menu spacing to 5px / 15px and hides the duplicate header CTA between 1230 and 1269. The nav's own Support GSM item covers the CTA there. Re-check this band if nav labels or the logo change.

### CTA band on 13 content pages

`gsm_cta_band` (photo overlay, "Support GSM Foundation" + Donate / Volunteer / Careers) is inserted on every content page **except Home**. `_tools/rebuild_cta_band.py` only *replaces* an existing band — use `_tools/insert_cta_band.php <fragment.json>` to insert one. The fragment must stay host-relative (`/wp-content/uploads/...`), and the card copy is real prose, not lorem.

### News & Events: gradient heroes, no photo

Both pages were reusing the shared `hero.jpg`, so they looked identical to Home with white type over a busy photo. Their `hero` containers now use an Elementor gradient (`#002A4E → #0C4E86`, 160°) with the photo and overlay removed. The news post template's `post_hero` uses the same gradient. Script: `_tools/hero_gradient.php`.

### News hub (`/news`, page 318)

- Hero H1 is **"What's Happening at GSM"** with the learning/connecting lede; the duplicate heading further down was removed.
- The Home "Our Impact" stats block and the navy "Help Make Home Happen" band were removed (the page asked for money twice).
- **Posts are listed automatically** (2026-11-13). One Elementor Pro **Posts** widget, `nw_posts` (Classic skin), lists every published post newest first: 4 columns / 2 at tablet / 1 on mobile, 8 per page, numbered pagination (`/news/page/2/`). Publishing a post is all it takes — no page edit. Widget settings live in `_tools/news_posts_widget.json`, shared by `_tools/news_posts_loop.php` (live page) and `build_pages.py` (generator).
- Card text = date, title, **the post's Excerpt** (Posts › Edit › Excerpt; if empty, the first 30 words), Read More. The four existing posts got the old hand-written card summaries as excerpts, so the page reads the same; WordPress revisions hold the earlier excerpts of 2145 and 2147. No featured images are shown (no post has one).
- Additional CSS block `GSM news hub` (owned by `news_posts_loop.php`): date above title (`order:-1`), equal-height cards with Read More pinned to the bottom and stretched over the card, hover lift, 44px pagination buttons. Selectors carry a doubled class because Elementor Pro prints its Posts CSS later in the page.
- `_tools/fix_news_hub.php` is **superseded** — it targets the removed `nw_card0–3`; do not re-run it.
- `verify_site.php` asserts the widget is present and no static cards remain (49 checks).
- axe flags `role="listitem"` on the widget's `<article>` elements (best-practice, minor) — Elementor Pro markup, accepted.

### News post template (Theme Builder)

`Single Post — News` (elementor_library) gives every post the site template: gradient hero (`#002A4E → #0C4E86`, 160°) with eyebrow + 54px title + date, 904px article column, CTA band, "Back to News & Updates".

- Condition is **`include/singular/post`**. `include/general` renders the template on *every* single page — it once leaked onto `/news/` and produced two H1s, two CTA bands and a stray back-link.
- The condition must be written to **both** `_elementor_conditions` meta **and** the `elementor_pro_theme_builder_conditions` option (`['single' => [<id> => ['include/singular/post']]]`). Meta alone does nothing.
- Script: `_tools/build_post_template.php`.

### Program galleries

`pg_content` (article column) carries 64px bottom padding so the gallery does not run flush into the band below. Script: `_tools/gallery_bottom_padding.php`.

Gallery tiles are **square** (2026-11-14). The image widgets (`gal_0`–`gal_3`) were rendering at each photo's natural aspect ratio, so a 2-up row mixed 444×592 with 444×333. They now use Elementor's own Image Resolution = Custom, **600×600** — a hard-cropped square served from `uploads/elementor/thumbs/`, square at every column width with no CSS, and still editable as an ordinary image widget. 600 rather than 800 because the custom-size path emits one file with no srcset: it is what every viewport downloads, and 600 already covers the 444px desktop and 342px mobile tile at ≥1.35×; four tiles cost ~290KB instead of ~470KB. Rule lives in `_tools/design_patches.json` (`re:^gal_\d+$`), so a rebuild keeps it; the live-page applier is `_tools/square_gallery_images.php` (idempotent, run it on Local and on stage after a push, because each host generates its own crops).

### Footer / newsletter-band depth

`_tools/footer_newsletter_depth.php` owns the footer gradient and the newsletter band's navy gradient + blue bloom (`.elementor-element-nlband::before`). Those three declarations existed **only** in stage's Additional CSS for a while, so the next Local → stage push would have deleted them silently; they are now scripted, and the script strips the old inline copies so both hosts hold exactly one. After it ran, Local and stage Additional CSS were byte-identical (28,822 bytes, same sha1) — use that as the drift check.

`_tools/newsletter_footer_gap.php` removes the 10px white strip under the band on tablet/phone. Astra puts `margin-bottom: 10px` on **every** `.site-footer-section` once the footer stacks (≤921px), and the builder's **empty** `.site-footer-above-section-2` keeps that margin at 0 height, so the strip survives even when section-1's own margin is zeroed — zeroing the right selector matters. Rule: `@media (max-width:921px){.site-above-footer-wrap .site-footer-section{margin-bottom:0!important}.site-above-footer-wrap .site-footer-section:empty{display:none!important}}`. Measured flush (gap 0) on 10 routes at 360 / 390 / 768 / 921 / 922 / 1024 / 1440, Local and stage; Additional CSS is 29,751 bytes on both after it runs.

### Content pulled from the live site

The four `/news` posts were placeholder bodies. `_tools/import_live_news.php` fetches each post from `goodshepherdmanor.org/wp-json/wp/v2/posts`, sideloads its images into the media library, and writes **Gutenberg blocks** (paragraph / heading / image with attachment id) so the client can edit block by block. Image URLs are stored **host-relative**; `_gsm_live_source` marks imported posts, `force` re-imports. The newsletter archive has no source on the live site (only a 2013 PDF), so those stay placeholders.

### Accessibility fixes applied in Additional CSS / Elementor data

| What | Rule | Where |
|---|---|---|
| Header CTA | `#006BB3` (white on `#0089DF` was 3.59:1) | `_tools/ada_contrast_fixes.php` |
| Program sidebar current item | `#006BB3` — set in **Elementor data**, not CSS, so it stays editable | `_tools/ada_contrast_fixes.php` |
| Program sidebar label | `#006BB3` (was 3.72:1) | `_tools/accessibility_css_fixes.php` |
| Required asterisk | `#B42318` (was `#DC2626`, 4.41:1) | `_tools/accessibility_css_fixes.php` |
| Nav parent over hero | `current-menu-parent` / `current-menu-ancestor` were `#006BB3` on navy (~2.4:1) — now white on hero pages only | `_tools/nav_hero_contrast.php` |
| About → Accessibility | section flipped, image left (`row-reverse`), DOM order kept | `_tools/flip_accessibility_image.php` |
| Newsletter band | `STAY CONNECTED` eyebrow added to template 2375 | `_tools/newsletter_eyebrow.php` |
| Placeholder captions | `Placeholder photo — …` widgets deleted | `_tools/remove_placeholder_captions.php` |

### Editability contract

`_tools/audit_editability.php` walks every `_elementor_data` document (14 pages, post template, newsletter band) and must report **0 html widgets, 0 per-element custom CSS, 0 inline `<style>`/`<script>`**. The one allowed shortcode is the TablePress membership table on Endowment (`[table id=1 /]`), reported separately as `allowedShortcode=1`. All other shortcode widgets are findings.

Keep it that way: copy and photos go in heading / text-editor / button / image widgets, styling goes in Additional CSS or the theme, never in raw HTML or Elementor's per-element CSS. Known non-editable-by-design pieces: hero padding (CSS bands), the news card stretch, and the newsletter band being a **global** template (editing it changes every page).

### Design sweep (2026-11-13)

A site-wide design audit (16 routes × 320–1440, automated checks plus a screenshot review) produced the fixes below. They are applied by **`_tools/design_sweep_fixes.php`** (idempotent; on stage, pass the uploaded JSON path as the first argument). The Elementor half lives in **`_tools/design_patches.json`**, which `_tools/design_patches.py` also applies to the output of `build_pages.py` and `build_home_replica.py`, so a rebuild keeps them. Add new layout fixes there rather than hand-editing pages.

| Problem | Fix |
|---|---|
| Above-header banner blank on Privacy and every news post (white text on white) | Astra `hba-header-bg-obj-responsive` → `#002A4E`. Hero pages hid it under the transparent header |
| News posts: ~900px empty body under short content | `.elementor-element-post_content` had `flex:0 1 904px` inside a **column** flex box, so 904px became its *height*. Now `flex:0 0 auto` |
| News posts: Back button 148px left of the article | `post_body_inner` was `content_width: boxed`, so Elementor dropped its 904px width (same trap as §container width). Now `full` |
| Privacy H1 (32px) smaller than its H2s (36px); ~160-character lines | Customizer → Page → Title `ast-dynamic-single-page-title-font-size` 48/40/34; page layout `narrow-width-container` |
| Overlapping card strips ~1416px wide, off the 1200 grid | `max-width:1200px` on `#home-intro`, `#*-cards`, `contact_bar` (wire: `.home-intro__card`) |
| Home About/mosaic copy 24px from the viewport edge | `mis_row` boxed at 1200 |
| Program card icons became full-width bars ≤767px | Elementor prints a container's desktop width only ≥768px; below that `.e-con.e-flex{--width:100%}` wins. Any px-width container now gets `width_mobile` (done automatically by the patch tools) |
| Rows stopping 6–44px short of the grid (`%` widths + px gaps) | `calc()` widths or `space-between`: Home impact/stats, About timeline, program galleries, Programs intro, Contact rows, News grid |
| Home stats wrapped 3 + 1 at 1024 | `calc((100% - 60px) / 4)` |
| CTA band headline 76px (bigger than the 54px H1) | 48 / 40 / 32 |
| Separate paragraph widgets 42px apart vs 26px inside one widget | `.elementor-widget-text-editor:has(+ .elementor-widget-text-editor) p:last-child{margin-bottom:10px}` |
| Program articles ~113 characters per line at 1440, ~122 at 1024 | program copy now uses the full 904px content column (client direction 2026-11-30); Events and Careers keep the 720px cap |
| Misc | two story cards centred; Contact map band centred; Newsletters issue cards bordered (white on white); 12px eyebrows → 13px; footer Facebook target 18 → 34px; mobile hero inset 20 → 24px |

Checked but **not** changed: link buttons look 13–16px tall but the global `::after` rule gives every one a 44px hit area (verified by hit-testing); "Learn more+" is the wire's own label.

The three *Winter/Spring/Fall Newsletter* posts (2153/2155/2157) had a body of "Lorem ipsum" and were set to **draft** on Local and stage (their URLs now 404; nothing linked to them). Publish them only once real issue content exists.

Open (not layout): heading order still skips levels (footer widget titles are `h4`; card titles are `h3` with no `h2` before them on Home and News). Body H2 sizes still vary by page type (30px in articles, 32 on Events, 44 in sections).

### Launch checks (2026-11-13)

Run after the design sweep, on Local (accessibility) and stage (performance, assets):

- **Accessibility:** axe-core 4.14 (WCAG 2.0/2.1/2.2 A+AA plus best-practice) on 17 routes × 1440/390 — **0 violations** on every content page. Fixed on the way: card-strip and News card titles `h3` → `h2` (patch table), footer column titles `h4` → `h2` (`widget_block`; line-height pinned so the look is identical), newsletter email `<label>` changed from `display:none` to visually hidden (it was labelled only by `title`). Remaining: Astra's own 404 template has no `<main>` and an `h3` subtitle — best-practice only, and fixing it means a theme template override, which this build does not do.
- **Assets on stage:** 0 failed requests and 0 console errors on 16 routes × 2 widths after the font fix above.
- **Performance (stage, desktop, unthrottled):** LCP 0.4–1.4s, CLS ≤ 0.04, static assets `max-age=31536000` + br/gzip. Page weight is images: 0.4–2.2MB per page. `hero.jpg` (LCP on six pages) and `cta-greenhouse.jpg` (CTA band, 13 pages) are CSS backgrounds, so they bypass the WebP passthru and responsive sizes; they were re-encoded in place (703 → 437KB, 397 → 213KB, visually identical under the 62% overlay). Originals: `~/Local Sites/goodshepherd/_backups/2026-11-13-originals/`. Throttled mobile numbers were not trustworthy (CDP throttling did not apply) — run Lighthouse before launch.
- **Analytics:** `ga-google-analytics` loads gtag with the placeholder ID **`G-XXXXXXXXXX`** on every page (154KB JS, tracks nothing). Needs the client's real GA4 ID, or deactivate it until then. Also decide on a consent banner if GA stays.
- **Cross-browser:** Chromium, Firefox 160 (the stock app, driven over WebDriver BiDi) and WebKit 27.2 (Safari's engine, via an offscreen `WKWebView`) give **identical measurements on all 16 routes × 1440/1024/390** (48/48 per engine): no overflow, no broken images, DM Sans loads, same hero geometry and grid alignment. Visual spot checks of forms, the glass newsletter pill and mobile Home match. Tools and how to run them: `_tools/xbrowser/`. Not covered: real iOS/Android devices and touch behaviour.

### Verification loop used for all of the above

```sh
# content/copy inventory: no lorem, no placeholder captions, band + eyebrow present
# axe-core WCAG 2.1 AA: 0 violations on 17 routes at 1440 (and 390 for key pages)
# hero geometry: (content top − header height) == (hero bottom − content bottom)
./_tools/wp.sh eval-file _tools/verify_site.php   # 47/47
```

The last pass (2026-11-13) measured **0 axe violations** on all 17 routes, identical hero gaps at 1440/1260/1150/1000/900/768/390, and `verify_site.php` at 47/47.

### Still open (content / ops, not build)

1. **Mail transport** — no `GSM_SMTP_PASS`, so all three forms, password resets and new-user mail fail silently.
2. **Newsletter archive** — three placeholder issues; the live site has no 2025/2026 PDFs to import.
3. ~~**News hub scale**~~ — done 2026-11-13: `/news` lists posts automatically with pagination (see News hub above).
4. **News card imagery** — cards are text-only because no post has a featured image. Setting featured images and switching the widget's `classic_thumbnail` to `top` would add them; the post template hero is now a gradient, so it will not pick the image up.

## Content audit against the client content document (2026-11-14) — Claude's recommendations

Source of truth: `~/Desktop/The Good Shepherd Manor __ Website Content Document .xlsx` (unmarked copy, newest). The `.BACKUP-2026-11-05` copy differs only in Global!D2 (top banner). The copy in `Desktop - Matthew’s MacBook Pro/` is from 2026-10-20 and stale (still has a Vocational sheet and lorem) — do not use it. The user's rule: **the document is truth for what it has.** Cells are cited as `Sheet!Cell`. Ignore pure punctuation/case/whitespace differences, lorem/"Needs Client Copy" cells, image notes, and "(Active)" sidebar markers.

Already applied (commit `2009a8f`): program hero leads for CDS / Residential / Health / Community Engagement (each sheet's D3, via `tagline` in `src/data/programs.js` and `src/data/health.js`), homepage programs lede (Homepage!D21), the accessibility "We welcome your feedback…" sentence (About!D42), and the footer tagline "Compassionate care for men with developmental disabilities" (Global!D22, database only).

### Fix — all seven applied 2026-11-14 (Local, then stage)

Applied by `build_pages.py` (pages 317, 2092) and `_tools/newsletter_underform.php` (template 2375, idempotent). React parity: `ProgramsServicesSection` takes `variant="home" | "programs"`; `SectionTabs` prefers `section.tabLabel` over `eyebrow`. The Programs hero now uses 2428 (the client's background photo). The newsletter line renders as "No spam – just…": WordPress turns a spaced hyphen into an en dash.

| # | Change | Source | Where |
|---|---|---|---|
| 1 | Add "Our Programs & Services" H2 + "Explore the programs and services that bring care, opportunity, and purpose to everyday life." above the cards on the Programs landing | Programs!D7–D8 | `build_pages.py` `page_programs_landing` (page 317) |
| 2 | Programs landing card bodies → Programs sheet copy: CDS "Classes explore vocational skills, economics, personal living skills, technology and more."; Residential "Welcoming homes where personalized support encourages independence, comfort, and belonging."; Health "Personalized nursing, therapy, and wellness services help each man stay healthy, active, and engaged."; Community Engagement "From Special Olympics to everyday shopping, group outings, Mass, and more our men enjoy active and fulfilling lives." | Programs!D9–D12 | `build_pages.py` `cards` in `page_programs_landing`. Not `site.js` — Home keeps the Homepage-sheet wording |
| 3 | Programs landing card link label "Learn more+" → "Learn more →" | Programs!D9–D12 (`Learn more+` is the Homepage label, Homepage!D25) | `build_pages.py` `pl_link{i}` |
| 4 | Programs mosaic uses the client's four GRID photos: 2429 Don C experiment, 2430 birdfeeder, 2431 nursing w Tim K, 2432 staff and Tim new para. 2428 (digital den) is filed as the page **background**, not a grid tile | `Good Shepard Images/Program & Services/` file names; Programs!D6 "4 Image Placeholders" | `build_pages.py` `prog_intro_imgs` + `IMG` keys |
| 5 | Support GSM H1 "Support GSM Foundation" → "GSM Foundation" (nav and metadata keep "Support GSM Foundation") | Get Involved!D2; already stated in this file under §Support GSM Foundation wire | `build_pages.py` `page_support` hero (page 2092) |
| 6 | Support GSM jump-bar **tab** "Shepherds Endowment Society" → "Shepherd Endowment Society". The section **eyebrow** stays plural "Shepherds Endowment Society" | Tab: Get Involved!D7 (singular). Eyebrow: Get Involved!D17 (plural) | `build_pages.py` `section_tabs("sgt", …)`; React needs a separate `tabLabel` in `src/data/getInvolved.js`, because `SectionTabs` labels tabs from `eyebrow` |
| 7 | Add "No spam - just stories worth opening." under the newsletter form | Global!D21 | Newsletter band template 2375 (scripted, like `newsletter_eyebrow.php`) |

### Keep the site as is (document is stale or conflicts)

- **Newsletter lede:** keep Homepage!D49 ("Stay connected with GSM stories, news, and highlights in The Messenger, published twice a year."). Global!D18 ("Our twice-yearly Messenger shares…") conflicts with it and would repeat the eyebrow. Flag D18 to the client as superseded.
- **Social profiles:** Facebook only. Contact!D9 lists Instagram and LinkedIn, but GSM maintains no such profiles; adding them would create dead links.
- **News & Updates sheet:** the "Our Impact" stats, "Help Make Home Happen" band, and old hub lede (News!D3–D13) were removed on purpose on 2026-11-13. Do not restore them.
- **Document typos** — "Afilliations", "Engagment", "Chistmas", "Oympics" — are already correct on the site.
- **Global "Get Involved" lorem block and the "Projects" nav row** (Global!D5–D15) are placeholders, not content.

### Client decisions (all four applied on Local + stage 2026-11-14)

1. **Footer links** — Global!D26 lists "Volunteer"; the site has "Memorial or Tribute" (client direction 2026-11-04). **Keep both; Volunteer → `/support-gsm#events`.** ✅ Applied — `_tools/footer_get_involved.php` updates `widget_block` 16 (rendered) and 17 (unused copy).
2. **Footer column heading** — Global!D25 says "GET INVOLVED"; the site shows "Ways to Give". **Switch to "GET INVOLVED".** ✅ Applied as title case **"Get Involved"** to match the other footer headings ("About Us", "Contact Info"); the document's caps are a label style, not copy.
3. **About › Affiliations buttons** — About!D36–D37 list ARC of Illinois and Intersect For Ability; the site has only ARC, linked to `#`. **Add both, linking to `https://www.thearcofil.org/` and `https://intersectforability.com/` in a new tab** (both return 200, checked 2026-11-14; the `.org` guesses do not resolve). ✅ Applied — page 316 widgets `affiliations_link` + `affiliations_link2`, `is_external: "on"`.
4. **Programs landing card order** — Programs!D9–D12 order is CDS, Community Engagement, Residential, Health. **Keep the 2026-11-06 client order** (CDS, Residential, Health, Community Engagement) used everywhere else. ✅ Non-change, confirmed.

### opencode verification — agreement and implementation notes (2026-11-14)

Method: the same 14-sheet document was extracted cell-by-cell and matched against (a) the Local rendered HTML for all 15 routes, (b) each page's `_elementor_data`, and (c) `src/` + `_tools/`. The raw string diff returned 81 "missing" fragments; after removing the noise Claude named (sidebar "(Active)", SureForms button labels, PDF placeholders, document typos, fragments split by markup) the real set is the seven fixes above. Nothing has been applied yet.

**Agreement:** all seven "Fix" items are confirmed, with the evidence below. The four client decisions are confirmed as Claude recommended, except the partner URLs.

| # | Confirmed finding | Live evidence (Local, 2026-11-14) |
|---|---|---|
| 1 | Programs landing has no catalog H2/intro | `_elementor_data` for 317: `hero` → `prog_intro_sec` ("Building Skills…") → `prog_cards_sec` (`pl_grid`). No "Our Programs & Services" heading or "Explore the programs…" line anywhere on the page. |
| 2 | Programs cards reuse the Homepage copy | `pl_desc0` "Our Community Day Services build skills…" = Homepage!D24; `pl_desc1` "Our 13 CILA homes…" = Homepage!D30; `pl_desc2` "Personalized support helps…" = Homepage!D33; `pl_desc3` "Explore interests and connect…" = Homepage!D26. None of Programs!D9–D12 is present. |
| 3 | Card labels are "Learn more+" | `pl_link{i}`; "Learn more+" is Homepage!D25. |
| 4 | Mosaic uses the wrong four photos | `pi_img1` = 2428 (digital den), `pi_img2` = 2429, `pi_img3` = 2441 `cds_1` (Bill), `pi_img4` = 2410 `ce_2` (Harold/Mike/Josh). 2430 birdfeeder, 2431 nursing w Tim K, 2432 staff and Tim are in the library and unused. |
| 5 | Support GSM hero still says "Support GSM Foundation" | `page_support` hero (`build_pages.py:955`), page 2092. |
| 6 | Jump-bar tab is plural | `build_pages.py:962` and `eyebrow` on the `endowment-society` entry in `src/data/getInvolved.js`. |
| 7 | No under-form line | Template 2375 tree is `nlband › nlin › [nlleft(nl_eyebrow, nlh, nlt), nlright(nllab, nlform)]`; nothing follows `nlform`. The line exists nowhere else. |

**Corrections to the client-decision wording**

1. **Partner URLs.** `arcillinois.org` and `intersectforability.org` (both spellings tried) do not resolve. Use **`https://www.thearcofil.org/`** (ARC of Illinois) and **`https://intersectforability.com/`** (Intersect for Ability). Both open in a new tab. The current ARC pill is `split(..., link=("ARC of Illinois", "#"))` at `build_pages.py:1057`; `split()` only accepts one `link`, so it needs a `links=[(label, url, external)]` list (same change in `src/pages/AboutPage.jsx` + `AffiliationsSection`, which renders a router `Link` even for `#`).
2. **#6 is two different edits.** The React tab label comes from `section.eyebrow`, and the document wants the *section eyebrow* plural (`Get Involved!D17` "SHEPHERDS ENDOWMENT SOCIETY") while the *tab* is singular (`Get Involved!D7`). Add `tabLabel: 'Shepherd Endowment Society'` to the `endowment-society` entry and have `SectionTabs` prefer `section.tabLabel ?? section.eyebrow`. Do **not** change `eyebrow`. In WordPress the tab list is separate (`section_tabs("sgt", …)`), so it is a clean swap.
3. **#7 must be scripted.** Add `_tools/newsletter_underform.php` (idempotent, in the style of `newsletter_eyebrow.php`) that appends a `text-editor` widget `nlnote` to `nlright` after `nlform`, with the "No spam - just stories worth opening." line styled like `nlt` at a smaller size. A hand edit to 2375 would be lost on the next rebuild.
4. **#5 also has a React side.** `src/pages/FoundationPage.jsx` renders the hero title; keep it "GSM Foundation" so the wire and WordPress agree. Page 2092's WordPress `post_title` and the nav stay "Support GSM Foundation".

**Where else the same change must land (so it is "everywhere")**

| Change | WordPress | Repo |
|---|---|---|
| Programs header + card copy + label | `build_pages.py` `page_programs_landing` (317) | `src/components/ProgramsServicesSection.jsx` + `src/pages/ProgramsPage.jsx` — the component is shared with Home, so add a `variant="programs"` prop rather than editing the shared copy. The React Programs page already renders the H2/intro via that component; WordPress is the side missing it. |
| Mosaic photos | `IMG` map + `pi_img1..4` | `src/pages/ProgramsPage.jsx` / `ProgramsIntroSection` image set |
| Support GSM H1 + tab | `page_support` (2092) | `FoundationPage.jsx`, `src/data/getInvolved.js` (`tabLabel`) |
| Newsletter note | template 2375, new script | Newsletter band is WordPress-only; no React equivalent. |
| Footer links/heading | `widget_block` **16** (rendered through `sidebars_widgets['footer-widget-3'] = block-16`); block 17 is an unused older paragraph-style copy of the same column — update both or delete 17. Script: `_tools/footer_get_involved.php` | `src/components/Layout.jsx` footer column |
| About partners | `build_pages.py` About `split` call (316) | `src/pages/AboutPage.jsx` + `AffiliationsSection` |

**Do not run `_tools/fix_footer.php` for the footer change.** It is stale: it writes a lorem tagline, the old `.gsm-signup` HTML band (the band is now Elementor template 2375), and Astra Pro `footer-widget-3/4` keys. Edit the `widget_block` option directly with a small idempotent script instead, or update `fix_footer.php` to current state first.

**Programs card order is a non-change.** The 2026-11-06 order (CDS, Residential, Health, Community Engagement) stays, as everywhere else on the site. Only the copy moves to the Programs sheet wording.

**Application order agreed:** repo generators/data first → rebuild 317 / 2092 / 316 → template 2375 + footer widgets → verify Local → hand stage back to Claude for the push. Do not apply the four client decisions until the user confirms.

## Build order (WordPress)

1. Import Non-Profit Organization 04 on staging
2. Astra globals: colors, type, logo, header, above-header banner, footer, menus
3. Create the 15 pages with the slugs above (empty is fine)
4. Home — swap copy into the imported layout
5. Duplicate Services → Health & Well Being, then the other three programs
6. About, Contact, Careers
7. Support GSM, Ways to Give, Endowment, Events
8. News (posts) + Newsletters
9. Wire forms, real Facebook URL, Accessibility, staging QA
10. 301s on WP Engine if this replaces the current GSM site, then production

## Working in this React repo

This app is a clickable wire. Further React work is optional and should stay thin.

- Keep the 15-page IA and the locked slugs if you add pages.
- Keep visual tokens in `src/styles/tokens.css`. Primary is GSM blue `#0089DF`, not the 04 lime.
- Do not add routes, components, or comments that invent a different sitemap.
- `/sitemap` is for stakeholders. Production will not have it.
- Do not commit `.env` secrets or copy them into docs.

Local: `npm install` then `npm run dev` (default http://localhost:5173). Use `npm run dev -- --port 5174` if the preview is stuck on stale HMR.

## Deployment: stage is canonical

**WPE stage is the source of truth (changed 2026-11-23).** The dev team works
directly on stage, so Local is now a disposable working copy: pull stage → Local
before starting, verify there, and land changes on stage through the team's
process. If Local and stage disagree, **stage wins**. Do not introduce
Local-only content, settings, plugins, or theme changes; they are unmerged work
until they exist on stage.

The older Local-first rules in this file (and in `PLAN.md`) are superseded. The
export/import “push sequence” below is retained only for **disaster recovery** —
rebuilding stage from a Local copy — and needs sign-off.

| Env | URL | Role |
|---|---|---|
| WPE stage | https://goodshephe3dev.wpenginepowered.com | **Canonical** |
| Local | https://goodshepherd.local | Working copy, pulled from stage |

### Small, scripted changes: stage first, then Local

A full export/import replaces users, `admin_email`, object caches and every
option — too much blast radius for one page edit. When the change is a single
generated page or an idempotent option script, apply the same artifact on **stage
first**, then bring it into Local (apply the same file or pull). Stage's result
is canonical; never leave a scripted change only on Local.

```sh
# stage: upload the JSON + scripts over the shell (scp is blocked), then apply
ssh -i "$KEY" goodshephe3dev@goodshephe3dev.ssh.wpengine.net \
  'cat > /sites/goodshephe3dev/gsm-page-316.json' < /tmp/page_316.json
ssh -i "$KEY" goodshephe3dev@goodshephe3dev.ssh.wpengine.net \
  '/usr/local/bin/wp --path=/sites/goodshephe3dev --allow-root eval-file \
     /sites/goodshephe3dev/gsm-stage-apply-page.php 316 /sites/goodshephe3dev/gsm-page-316.json'

# Local: apply the same JSON for a fast local check, or simply pull from stage
./_tools/apply_elementor.sh 316 /tmp/page_316.json
```

`_tools/stage_apply_page.php` is the stage twin of `apply_elementor.sh`: it
refuses data that contains `goodshepherd.local`, rewrites `_elementor_data`,
clears Elementor CSS and **regenerates every builder document** (clearing
without regenerating strips styling from every other page), then flushes the
object cache — which WP Engine needs after any DB write.

Idempotent option scripts (`footer_get_involved.php`, `newsletter_underform.php`,
…) run the same way on both hosts: `wp eval-file <script>`. Run them on stage
first, then apply or pull to Local. Never leave one only on Local.

Use the full pull/rebuild sequence below when the change is structural (menus,
Customizer settings, plugins, templates, media). For normal work, pull stage
into Local; rebuilding stage from Local is exceptional.

### Full rebuild: Local → stage (disaster recovery only)

This sequence is **not** the normal workflow. Only use it when stage has to be
rebuilt from a Local copy, with sign-off. Day to day: pull stage → Local, edit,
verify, and land the change on stage through the team's process.

1. **Export.** `_tools/wp.sh db export` does not work in this environment. `mysqldump` is not on PATH, and once it is, it does not inherit the socket the wrapper sets for PHP — it fails with `Can't connect to local MySQL server through socket '/tmp/mysql.sock'`. Drive Local's own mysqldump with a throwaway client config instead:

   ```sh
   SOCK="$(find "$HOME/Library/Application Support/Local/run" -maxdepth 3 -name mysqld.sock | head -1)"
   DUMP="$(find "$HOME/Library/Application Support/Local/lightning-services" -maxdepth 5 -path '*bin/mysqldump' | head -1)"
   printf '[client]\nsocket=%s\nuser=root\npassword=root\n' "$SOCK" > /tmp/gsm_my.cnf && chmod 600 /tmp/gsm_my.cnf
   "$DUMP" --defaults-extra-file=/tmp/gsm_my.cnf --single-transaction --quick \
     --default-character-set=utf8mb4 local > /tmp/gsm_export.sql
   ```

   Sanity check: the dump is ~24 MB for the current library.

2. **Do NOT sed the dump.** Rewriting `goodshepherd.local` → `goodshephe3dev.wpenginepowered.com` with `sed` **changes string lengths inside serialized option values**, so those arrays stop unserializing. Astra then silently rewrites `astra-settings` from defaults: the option drops from 2,291 keys to the 4 queue keys (`theme-auto-version`, `is_theme_queue_running`, `astra-addon-auto-version`, `is_astra_addon_queue_running`) and the above-header banner, colours, menu spacing and footer social URL all vanish. `theme_mods_astra` gets hollowed out the same way, and the result looks exactly like the object-cache trap below, which is what makes it expensive to find.

   Import the dump **unmodified** and let WP-CLI do a serialization-aware replace on the server, *after* the import:

   ```sh
   wp search-replace 'goodshepherd.local' 'goodshephe3dev.wpenginepowered.com' \
     --all-tables --precise --report-changed-only --allow-root
   wp cache flush --allow-root
   ```

   `--precise` re-serializes every affected value, so no string is left with a stale length. Expect **~2,400 replacements** for the current library (the count is printed at the end) — don't compare against a fixed number. Check `astra-settings` afterwards: `wp eval` it and confirm `count()` is ~2,291 and `header-html-1` is set.

3. `gzip -9 -c /tmp/gsm_export.sql > /tmp/gsm-raw.sql.gz`, then `gzip -t` (~2.6 MB)
4. rsync to `/sites/goodshephe3dev/gsm-raw.sql.gz`. The key is Local's `~/Library/Application Support/Local/ssh/wpe-connect`, used as `goodshephe3dev@goodshephe3dev.ssh.wpengine.net`; no `~/.ssh/config` is needed, just pass `-e "ssh -i \"$KEY\" -o BatchMode=yes"` to rsync.
5. Import with **`gunzip -c gsm-raw.sql.gz | wp db import - --allow-root`**. `wp db import file.sql.gz` does **not** decompress — it feeds gzip bytes to mysql and dies with `ASCII '\0' appeared in the statement`. Delete the dump from the webroot afterwards; it is publicly reachable.
6. Run the `search-replace` from step 2, then **`wp cache flush`**, `wp page-cache flush`, `wp cdn-cache flush`, `wp elementor flush-css`, then verify all 16 routes

### A database push does not carry files (rebuild only)

The import replaces tables only. These live on the filesystem and must already be on stage or be copied separately:

| Not carried | Symptom if missing on stage |
|---|---|
| `mu-plugins/gsm-redirects.php`, `gsm-security.php`, `gsm-seo.php` | `/ways-to-give/` and `/donate/` 404 instead of 301; SureForms URLs return to the sitemap |
| `uploads/elementor/css/post-*.css` | pages serve stale CSS — flush and regenerate after the import |
| `uploads/` media | any photo added locally breaks on stage |
| `wp-content/astra-local-fonts/` (DM Sans, 5 files) | **every page silently falls back to the system sans-serif** — no error, no 404 in the page, only a 404 on the `.woff2`. Stage was missing it until 2026-11-13; rsync it like uploads |
| plugin and theme files | the DB references widgets/options the stage code cannot render |

Before rebuilding, confirm the target stage has the same plugin/theme versions as the Local copy you are exporting (Elementor 4.3.3, Astra 4.14.0, SureForms 2.12.8 at time of writing).

**Stage can be missing whole plugins.** A fresh stage may only carry Elementor, Premium Starter Templates (`astra-pro-sites`) and SureForms — which is not the stack Local runs. Check before importing, because `active_plugins` comes from the dump and WordPress silently skips files that are absent:

```sh
rsync -az --no-perms --no-owner --no-group -e "ssh -i \"$KEY\" -o BatchMode=yes" \
  plugins/<name>/ goodshephe3dev@goodshephe3dev.ssh.wpengine.net:/sites/goodshephe3dev/wp-content/plugins/<name>/
```

Stage's stack is the target (checked 2026-11-23): it is larger than the original baseline and includes `astra-addon`, `elementor`, `elementor-pro`, `webp-converter-for-media`, `seo-by-rank-math`, `ga-google-analytics`, `sureforms`, plus ACF Pro, Gravity Forms, WP Smush Pro, Redirection, Better Search Replace, Solid Security and others. Run `wp plugin list --status=active` on stage before rebuilding rather than trusting this list. Missing `astra-addon` costs you the transparent/sticky header and the above-header banner; missing `webp-converter-for-media` 404s every image that routes through the passthru.

Uploads are a separate rsync of `wp-content/uploads/` (additive, never `--delete`). Compare file counts afterwards with `find … -type f | wc -l` on both sides — stage had 325 files against Local's 1,223 before the last push.

### What an import changes on stage besides content (rebuild only)

- **Users are replaced** by whatever exists on Local — currently a single `develop@cloudmellow.com` administrator. Anyone with a stage login loses it. Have that password to hand, and remember a reset email now goes to `info@goodshepherdmanor.org`, not to you.
- **`admin_email` becomes `info@goodshepherdmanor.org`**, so form submissions and password resets during staging QA reach GSM. Fine if the client expects it; warn them if not.
- **`blog_public` is `0`** on Local, so stage imports as `noindex, nofollow`. Harmless on stage, but **flip it back on production** or the live site ships invisible.

### Environment gotchas (each one cost real debugging time)

- **WP Engine has a persistent object cache. Flush it after every DB import, or stage will silently serve pre-import options.** This is the single most important step. Symptom: the database row is correct when inspected with raw SQL, but `get_option()` returns a stale/short value and the front end renders old markup.
- **WP-CLI is available on stage** at `/usr/local/bin/wp`. Use `wp --path=/sites/goodshephe3dev --allow-root`.
- **`webpc-passthru.php` is generated per site.** WebP Converter for Media's passthru loader bakes an allowlist of `home_url()` prefixes into `wp-content/webpc-passthru.php` (`PassthruLoader::activate_loader()`). Copying the file from Local with the uploads rsync leaves it allowlisting `goodshepherd.local`, so on stage every image that routes through the passthru returns 404 while direct `.jpg` URLs still work. Re-bake it after a domain change with `wp eval 'do_action("webpc_refresh_loader", true, false);'` (or by re-saving the plugin settings), then confirm the allowlist in the file mentions the stage host.
- **`scp` is blocked** for the `local+db+push+` user. Use an ssh config file for rsync (`IdentityFile` must be quoted — the key path has a space), and write remote scratch files over the shell instead of scp.
- **WPE `/tmp` is ephemeral per SSH session.** Anything that must persist goes in `/sites/goodshephe3dev`.
- **`sed` on the dump needs `LC_ALL=C`**, otherwise it dies with "illegal byte sequence".
- **Astra settings live in the `astra-settings` option** (a large serialized array), not `astra_options`. Verify with `count(get_option('astra-settings'))` — a value far below the Local count means a stale cache, not a bad import.
- **Free Astra has no 4-column footer.** The advanced footer (`footer-adv`, `advanced-footer-widget-1..4`) is Astra Pro. Free Astra renders only the small footer, which supports `footer-widget-1` and `footer-widget-2`. The GSM footer is consolidated into those two areas. Do not chase the 04 four-column layout.
- Enable those areas with `footer-sml-section-1` / `footer-sml-section-2` = `widget` and `footer-sml-layout` = `layout-1`.
- **Privacy lives at `/privacy/`**, not `/privacy-policy/`.

## Hard rules

- 15 main pages. No more.
- One starter, one import, one inner-page layout reused.
- No custom Astra child-theme CSS unless a real accessibility or header-offset bug requires a few lines.
- No Elementor Theme Builder header/footer.
- No new plugins without a concrete need (donations, jobs board, events calendar). Events is **one page with sections**, not The Events Calendar, unless the client will run many dated events.
- **TablePress** is the approved exception for client-editable tables. The membership table on Endowment is table ID `1`; edit it under TablePress, not in Elementor. `_tools/tablepress_membership.php` creates it and `_tools/tablepress_membership_css.php` styles it. The only approved shortcode is `[table id=1 /]`.
- Do not invent pages, slugs, or nav items.
- Do not add extra pages beyond 15 or turn dropdown items into extra routes — they are four of the 15 SOW pages plus sections on `/support-gsm`.
- Support GSM Foundation uses a `SectionTabs` jump bar above stacked `SplitSection`s (client direction) — tabs scroll to anchors, all content stays visible. Do not replace the stacked content with hidden tab panels.
- Vocational was the approved scope cut and is now done: the page is a draft, `/programs/vocational/` 301s to the CDS vocational section, and no menu links to it.
- Purge WP Engine cache after Elementor edits.
- Hero padding is owned by the CSS band block (it tracks the transparent header). Do not "fix" it in Elementor — re-measure the header first.
- No raw HTML widgets, no Elementor per-element custom CSS, and no shortcodes except the single TablePress table shortcode on Endowment. `_tools/audit_editability.php` must report `shortcode=0` and at most `allowedShortcode=1`.
- The post template's Display Condition is `include/singular/post`, never `include/general`.

## Conflicts

1. This file wins over chat history.
2. `src/pages/SitemapPage.jsx` wins over `design/sitemap-structure.md`.
3. Locked slugs in this file win over hash links in `HomePage.jsx` / `Layout.jsx`.
4. Non-Profit Organization 04 layout wins over React CSS when building WordPress.


## Figma MCP

Official remote server: `https://mcp.figma.com/mcp`. Read `FIGMA.md` before implementing from a Figma URL.
