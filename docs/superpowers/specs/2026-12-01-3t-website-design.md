# 3T Website — Design

Date: 2026-12-01 · Source of truth: `PROJECT.md` + `Design/*.html` (folder `EST/` is ignored by decision of the owner).

## 1. Intent
Turn the 6 static HTML pages of Thuan Thanh Tech into a dynamic, multilingual, SEO-ready website with a Filament CMS, keeping the existing design, responsive behaviour and animations exactly. Audience: foreign businesses evaluating IT outsourcing in Vietnam, job candidates, and the 3T team (Marketing/HR/Sales) managing content and leads.

## 2. Goals / Non-goals / Anti-goals
- Goals: everything in PROJECT.md §3–§8.
- Non-goals: redesign, drag-and-drop page builder, booking calendar, external CRM/ATS, email marketing tool, SPA/API split.
- Anti-goals: publishing unverified data (names, numbers, projects, clients); admin authorization that only hides menus; a site whose pages render empty in the HTML response (no SSR).

## 3. Decided by the owner
- **Unverified content → seeded as Draft / hidden.** Every item from the HTML that is a placeholder (e.g. `[APPROVED FULL NAME]`, `[APPROVED JOB TITLE]`, counters, case studies, team, offices details not verified, sample blog posts) is seeded unpublished/inactive. Generic content (service descriptions, process steps, FAQ, technologies, industries copy) is seeded Published. Public pages hide a section whose items are all unpublished.
- Folder `EST/` is out of scope.

## 4. Approaches considered
Stack is fixed by PROJECT.md, so only the content-model choice was open:
1. **Fixed-schema JSON sections per page + dedicated tables for business entities (chosen)** — matches PROJECT.md §5; admin edits text/images/order/status per section, schema validated per type.
2. One table per section type — rigid, many migrations, no benefit.
3. Free page builder blocks — explicitly out of scope.

## 5. Design
### Layout & runtime
- Laravel app lives in `website/` (own git repo). Docker Compose services: `app` (PHP 8.4-FPM), `nginx`, `mysql` (8.4), `redis`, `queue` (worker), `scheduler`, `ssr` (Node, `php artisan inertia:start-ssr`), `mailpit` (dev only). Local PHP 8.6 is not used for runtime.
- Packages (versions checked for Laravel 13 compatibility before install, locked): inertiajs/inertia-laravel, tightenco/ziggy, filament/filament, spatie/laravel-permission, spatie/laravel-translatable (+ Filament translatable plugin if compatible, else locale tabs built in forms), mews/purifier (or equivalent) for rich text, pestphp/pest, Playwright.

### Frontend
- `resources/css/app.css` = the shared CSS block common to all 6 files + page-specific rules merged once (deduplicated). Class names kept as in the HTML so visuals stay identical.
- Base64 images/logos extracted to files under `public/images` (logo as SVG if it is SVG).
- Components: `SiteHeader`, `MobileDrawer`, `SiteFooter`, `LangSwitcher`, `Hero`, `SectionHeading`, `ServiceCard`, `TechGrid`, `IndustryList`, `ProcessSteps`, `CaseStudyCard`, `PostCard`, `FaqList`, `CtaBand`, `ContactForm`, `ApplyForm`, `NewsletterForm`, `JobCard`, `TeamCard`, `OfficeCard`, `Pagination`.
- Original inline script → composables: `useReveal` (IntersectionObserver reveal with stagger + reduced-motion), `useCounter`, `useHeaderScroll` (+ hero parallax), `useDrawer` (focus, aria, body scroll lock). SSR-safe (run in onMounted).
- Demo links (`claude.ai/artifact/...`, `#`) replaced by Ziggy named routes with locale param.

### Routing & i18n
- Locales: en (default), vi, ja, ko. Routes under `/{locale}`: `/`, `/services`, `/services/{slug}`, `/products/{slug}`, `/about-us`, `/careers`, `/careers/{slug}`, `/blog`, `/blog/{slug}`, `/contact`, `/privacy-policy`. Any unprefixed URL (incl. `/`) → 301 to `/en/...`.
- UI strings: `lang/{locale}.json`; EN complete. VI/JA/KO UI labels drafted by the builder and flagged for company review (my call).
- Content: translatable JSON columns (Spatie). Each publishable record has `published_locales`. A locale version without published translation falls back to EN content, is served `noindex`, excluded from sitemap and from hreflang.

### Data model
As listed in PROJECT.md §5 Database. Common columns where relevant: `slug` (unique), `status` (draft/published), `is_active`, `is_featured`, `sort_order`, `published_at`, `published_locales`. `page_sections`: `page_id`, `type`, `data` (translatable JSON), `sort_order`, `is_active`; each type has a PHP schema class (Filament form + validation rules) — types: hero, engagement_models, technologies, industries, process, case_studies, featured_posts, cta, faq, company_glance, team, offices, values, job_facts, contact_info, rich_text. `seo_metadata` polymorphic (title, description, og image, canonical override, noindex). `media` own table (disk, path, alt translatable, mime, size, width, height). `settings` key/value (company info, emails for Sales/HR notifications, socials). Menus: `menus` + `menu_items` (label translatable, route name or URL, parent, order).

### Forms
Contact lead, job application (CV: pdf/doc/docx ≤ 5 MB, private disk, download only via authorized controller/Filament action), newsletter (double opt-in skipped; store consent + IP + locale). All: FormRequest validation, honeypot + time-trap, rate limiting per IP, consent stored with timestamp and policy version, UTM/source page/locale hidden fields for contact. After commit → queued Mailables to Sales/HR (`tries=5`, backoff). Inertia flash success/errors.

### Admin (Filament at /admin)
Resources grouped Content / Blog / Recruitment / Business / System per PROJECT.md §4; dashboard widgets (posts, open jobs, new applications, new leads). Roles seeded: Super Admin, Marketing, HR, Sales with permissions; every Resource backed by a Policy using permissions (`Gate::before` for Super Admin). Rich text sanitized on save and on render.

### SEO
Per-page meta from `seo_metadata` with fallbacks; canonical, hreflang (published locales + x-default→en), OG tags, JSON-LD (Organization, WebSite, BreadcrumbList, BlogPosting, JobPosting only for published jobs, FAQPage). `/sitemap.xml` dynamic (cached), `/robots.txt` dynamic (disallow /admin). Eager loading, response/query caching in Redis with cache busting on model save; images lazy + width/height.

### Testing
Pest feature tests: routes/redirects/locale, SSR-independent page props, form validation + rate limit + queued mail, CV authorization, policies per role, sitemap/hreflang. Playwright smoke: 6 pages desktop+mobile, mobile menu, no console errors, forms submit.

## 6. Builder's calls (reviewable)
- **Detail pages** (`/services/{slug}`, `/products/{slug}`, `/blog/{slug}`, `/careers/{slug}`, `/privacy-policy`) are built because PROJECT.md §3 lists them, using only existing CSS/components (hero `.dk2` band + white content section + CTA band) — no new visual language. Privacy policy page exists but is seeded Draft until the company supplies the text.
- **Service = engagement model** (Staff Augmentation, Dedicated Team, Project-Based). Technologies (Java, Front-End, React Native, Shopify, AI, QA) are a separate table. The 4 named products (IET-EDU, 3T-Elib, 3T Elearning, 3T-ERP) are company products, seeded Published.
- **Languages**: supported set fixed in config (en, vi, ja, ko); the `languages` table/admin screen toggles which are enabled and their labels/order — it cannot add arbitrary codes.
- **Slugs** are one per record, shared across locales (`/vi/blog/same-slug`).
- **Admin UI in Vietnamese** (Filament `vi`), statuses/permissions labelled in Vietnamese; README + admin guide in Vietnamese; notification emails in English.

## 6b. Approved design changes (owner feedback 2026-12-01)
- **Language switcher → dropdown.** Header: compact button (globe icon + current code, e.g. `EN ▾`) opening a menu with full names (English, Tiếng Việt, 日本語, 한국어); keyboard accessible (Esc closes, arrow keys, click-outside), links go to the same page in the other locale. Mobile drawer keeps its language chips (short codes). Replaces the inline `EN | 日本語 | 한국어 | VI` text.
- **New typography** (Montserrat/Roboto felt dated): headings **Plus Jakarta Sans** (700/800), body **Inter** (400/500/600), both self-hosted via @fontsource (Vietnamese subsets included, no Google Fonts request). JA/KO pages fall back to Noto Sans JP / Noto Sans KR. Only the `--hf`/`--bf` tokens and font weights change; sizes/layout stay.

## 6c. Design V2 (owner request 2026-12-01)
- Source of truth for visuals is now `Design_V2/*.html` (light theme: white header, navy #0A2A5E, blue #0B4EA2, teal #00639F, red/yellow accents). Content and markup are unchanged from V1; only CSS, section themes (`wh`, `gy`, `nv`), formcard and newsletter button differ.
- Fonts stay Plus Jakarta Sans / Inter and the language dropdown stays (owner decisions in 6b override V2's Montserrat/Roboto and inline language list).
- Legacy themes in stored content are remapped by migration (dk→nv, dk2→gy, bl→nv, rd→nv).

## 7. Left to the builder / cannot be done here
- Real HTTPS deployment needs a server, domain and SMTP from the company: deliverable is production compose, nginx config with TLS (certbot), backup script (mysqldump + storage tar via scheduler), log rotation, healthcheck, and README/admin guide. Actual go-live is done when credentials exist.
