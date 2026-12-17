# Kami Catering — UI Design & Implementation Guide
**Version:** 1.0 | **Companion:** `PRD.md` | **Target:** Laravel Blade + Bootstrap + custom CSS, Indonesian UI

## 1. Visual direction

Create a clean, predominantly white, contemporary catering marketplace with a calm, trustworthy business feel. It should be equally comfortable for individual customers, office purchasing teams and home-based merchants. Prioritize usability, readable food/price information, transparent transaction status and reliable task completion rather than visual spectacle.

- White surfaces dominate all portals. Use a softly tinted neutral page background only to distinguish content regions, thin borders, restrained shadows, dark charcoal type and one muted deep-green accent.
- Use realistic, appetizing catering photographs in the marketplace and menu cards (real supplied, licensed or generated photos). Crop consistently; don't use decorative abstract illustrations, synthetic icons representing food photos, or large unrelated stock office photos. If no photo exists, show a neutral, intentional “Foto belum tersedia” placeholder. Keep uploaded menu photos editable by merchants.
- Public pages feel inviting and product-oriented; authenticated dashboards feel practical and calm. Reuse one visual language across customer, merchant and administrator.
- No gradients, glass effects, neon colors, dark page backgrounds, oversized rounded panels, excessive cards, decorative numbered badges, unnecessary headings, or dense text. Avoid excessive saturation; use color primarily for actions, active navigation and meaningful status.
- Do not copy a proprietary site, use real company logos as demo merchant assets, or introduce an unrelated visual brand. Use a simple text wordmark “Kami Catering” with optional modest food/utensil icon, not a complicated logo. Do not create dummy navigation, links, buttons or metrics that pretend to work.

## 2. Design tokens (single source)

Declare these CSS custom properties in the app stylesheet; map Bootstrap variables/utilities when compatible with the installed version. All pages use the same tokens. A 4px base scale and medium-radius cards keep the visual system consistent.

```css
:root {
    --kc-white: #FFFFFF;
    --kc-page: #F7F8F7;
    --kc-surface: #FFFFFF;
    --kc-surface-muted: #F2F5F3;
    --kc-text: #19251F;
    --kc-text-secondary: #4B5C52;
    --kc-text-muted: #637369;
    --kc-border: #DFE5E0;
    --kc-border-input: #A6B2A9;
    --kc-primary: #236B49;
    --kc-primary-hover: #195338;
    --kc-primary-soft: #E8F3EC;
    --kc-focus: #2E8058;
    --kc-info: #1D4F91;
    --kc-info-bg: #EAF1FB;
    --kc-danger: #B42318;
    --kc-danger-bg: #FDECEB;
    --kc-warning: #87520A;
    --kc-warning-bg: #FFF4DB;
    --kc-success: #236B49;
    --kc-success-bg: #E8F3EC;
    --kc-radius-sm: 6px;
    --kc-radius: 10px;
    --kc-radius-lg: 14px;
    --kc-shadow-sm: 0 2px 10px rgba(25, 37, 31, .045);
    --kc-font: system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
}
```

| Element | Specification |
|---|---|
| Body | System sans-serif, 14–16 px, 1.5 line-height, weight 400 |
| Main public headline | 36–44 px desktop, 28–34 px mobile, weight 650–700 |
| Page title | 26–30 px desktop, 22–24 px mobile, weight 650–700 |
| Section heading | 18–20 px weight 600–650 |
| Card title / key labels | 16 px weight 600 |
| Secondary/metadata | 13–14 px; use muted text, not low contrast |
| Large monetary/KPI figures | 24–28 px, 600–700; tabular numerals |
| Buttons / inputs | 14–16 px, min 44 px touch height; visible focus |
| Spacing | 4, 8, 12, 16, 24, 32, 40, 48, 64 px; sections use 24–48px gap |
| Cards | White, 1px border, radius 10–14px; light shadow only for hover or raised layers |
| Images | Menu/merchant cards: 4:3 or 16:10 object-fit cover; details use responsive gallery |
| Icons | Simple outline icons, consistent 16–20px, accompanied by text for important actions; no external icon JS dependency required |

Use white backgrounds and green for primary calls-to-action; never use color alone to encode status. Do not style the entire sidebar or header green. Verified legal badge is blue with check and label “Terverifikasi”; operationally active is a separate status. Currency in Indonesian convention: Rp10.000, Rp1.500.000 (no unnecessary decimals). Dates: 17 Des 2026, 10.00 WIB; full schedule dates where important.

## 3. Layout and navigation

### Public/customer marketplace shell

- Desktop: 64–72px white header with wordmark left, navigation (“Jelajahi Katering”, “Bantuan”), account controls on right; logged-in customer gets link to dashboard/orders and notification indicator. Guest sees “Masuk” outline/text and “Daftar” primary. Clear active state.
- Content max-width 1200–1280px, centered with 24–32px horizontal padding; mobile padding 16px. Header can remain sticky if it does not hide anchor/keyboard content. Footer simple: product name, help and relevant terms/about links; all visible destinations must function.
- Home: brief benefit headline, large single search input, optional location selector, primary “Cari katering” button. Use one quality food photo in a right-hand hero on desktop (optional if unavailable); keep it compact so merchant listings appear early. Avoid a giant full-viewport hero or filler stats. Below: global category chips (actual accessible filters), merchant results/cards. If location not provided, show “Aktifkan lokasi” nearby; browsing still works.
- Search/results: row with keyword, location/category filters, price/distance sorting and result count. Desktop filters inline or compact left panel; mobile filter drawer/stacked controls. Grid 3–4 cards on desktop, 2 tablet, 1 narrow mobile; prioritize photo, merchant name, location/distance, starting price, required minimum portions and legal badge if valid. Do not show star ratings, review counts or fictitious discounts.
- Merchant detail: name, photos, description, address/location/distance, minimum portions, active/closed status, legal badge. Each price package groups menu variations with photos and descriptions. First select package then one menu combination. Clearly offer “Pesan sekali” and “Ajukan langganan” (for subscription, choose package first, menu selected in weekly allocation). Avoid presenting a cart across multiple merchants. Closed/suspended seller may be displayed only as permitted by PRD with unavailable action and reason. No fake active merchants.

### Authenticated portal shell (Customer, Merchant, Admin)

- Desktop layout: 232–248px white sidebar, 1px right border, wordmark and role label; topbar 64px with current section/breadcrumb if useful, notifications, account menu and optional marketplace return. Main content on neutral or white canvas with max-width around 1440px and padding 24–32px. Use whitespace, not multiple nested panels.
- Sidebar nav grouped by work area. Active item pale green surface + dark green text; other items quiet dark gray. Do not display links to unavailable or unauthorized pages. Desktop sidebar persists, not fixed over content. Mobile topbar with a menu button opens a labeled accessible offcanvas sidebar; main content full width. Close drawer after navigation.
- Page header: meaningful title left, optional short essential status/description and right primary action (only when needed). Follow with filters, metric summary if useful, and the main data table/cards/form.
- Dashboard cards only for actionable, real database counts or financial values (pending requests, upcoming services, active contracts, open complaints, funds held). Show zero or empty state when no data; do not show fake charts, vanity metrics, fabricated percentages or random numbers.
- Keep breadcrumbs only for deeper views. Details have visible “Kembali” navigation. Preserve filters with paginator/query strings.

| Role | Sidebar suggested navigation |
|---|---|
| Customer | Ringkasan, Jelajahi Katering, Pesanan, Langganan, Tagihan & Pembayaran, Komplain, Notifikasi, Profil & Alamat, Bantuan |
| Merchant | Ringkasan, Profil & Verifikasi, Paket & Menu, Kalender Operasional, Pesanan Masuk, Langganan & Jadwal, Keuangan, Komplain, Notifikasi, Bantuan |
| Admin | Ringkasan, Pengguna & Bisnis, Merchant & Verifikasi, Kategori & Paket Langganan, Pesanan, Langganan, Transaksi Keuangan, Komplain & Investigasi, Bantuan, Log Aktivitas, Pengumuman & Pengaturan |

Navigation terminology may be shortened to fit, but do not change the underlying capabilities/permissions from PRD. Do not show admin-only mutations inside ordinary tables; show specific review actions only when authorized.

## 4. Reusable UI components

Implement Blade layouts/components manually; Bootstrap is a styling/layout utility, not a CRUD builder. Define one shared style/component for each recurring pattern. Use markup with associated labels, real form submit/CSRF and server error messages. Keep JS progressive enhancement; the actual state remains server-authoritative.

| Component | Design & behavior |
|---|---|
| Primary button | Solid primary green, white label, 40–44px minimum desktop, 44px mobile, slight radius. One main action per view or action region. |
| Secondary/tertiary | White/outline subtle border, or text link. Destructive actions red outline/text or red confirmation button; never primary green for destructive action. |
| Inputs | White, visible input border, label above, hint only if necessary, placeholder as example not label. Inline error and aria association; old input preserved safely after server validation. Focus ring 2–3px. |
| Form grouping | Related fields in sections; desktop two columns for short independent fields, full width for descriptions/address; mobile one column. Required marker and meaningful explanatory text. |
| Cards | White surfaces with restrained border. Click target and action understandable; clickable title links, avoid nested interactive hit areas. Food image accessible alt. |
| Tables | White surface, header tinted/light, subtle row boundaries, left-aligned text, right-aligned IDR totals, useful column headings, status + primary contextual action. Paginate server-side; support filters/clear. Mobile: turn compact public/order rows into grouped cards or use a clearly indicated scrollable table for dense finance/admin data. No whole-page overflow. |
| Status badges | 12–13px text, small radius/pill, light semantic background + contrast text; words always visible. Differentiate service/payment/complaint states (never one ambiguous badge). |
| Alerts | Inline green/info/amber/red tinted alert; title/body/action where needed; field-level errors; role/status appropriate. Use aria-live for transient feedback. |
| Modal / confirmation | Only simple decisions; include order/contract reference, effect, money impact and explicit action. Return focus when closed. Prefer separate page for multi-step cases/payment. |
| Date/time / calendar | WIB, disabled out-of-term dates and already reserved/locked dates with explanations, selected dates visually clear, date + time controls accessible. Do not disable based only on optimistic UI; server validates. |
| Timeline | Vertical list of actual events with label and timestamp; actor/reason when relevant. Do not claim events that haven't occurred. |
| Summary panel | Itemized price, quantity, catering base, installment/DP, applicable tax, shipping, total due, paid amount and deadline. Merchant sees admin fee deduction and net entitlement separately. No fee double-count to customer. |
| Empty state | Plain concise explanation plus legitimate next step (“Belum ada pesanan”, “Cari katering”); no decorative numbering, fake metrics or irrelevant illustration. Search no-result offers reset filters. |
| Loading/error | Inline spinner/disabled submit and status text; avoid double submits; use skeleton only for predictable loading; server validation, safe 403/404, network and retry feedback; no blank screen or raw exception. |
| File upload | Label accepted type/size, preview existing public image or permitted private evidence, progress/error, remove/replace only where allowed. No public evidence URL. |
| Notification | Unread mark + actual timestamp and event context; link only to authorized related entity; mark read. |

### Status vocabulary (Indonesian)

Use clear mapping from actual server states:
- Request: “Menunggu persetujuan” (amber), “Disetujui” (green), “Ditolak” / “Kedaluwarsa” / “Dibatalkan” (neutral/red as appropriate).
- Payment: “Menunggu pembayaran” (amber), “Sedang diproses” (info), “Lunas” (green), “Gagal” (red), “Kedaluwarsa” (neutral).
- Service: “Terkonfirmasi”, “Diproses”, “Bukti dikirim”, “Selesai”. Separate from payment and reimbursement badge.
- Contract: “Aktif”, “Pembatalan terjadwal”, “Berakhir”, “Dibatalkan”. Allocation: “Draf”, “Menunggu pembayaran/konfirmasi”, “Terkunci”, “Berjalan”, “Selesai”, “Kedaluwarsa”.
- Complaint: “Laporan diterima”, “Dalam pemeriksaan”, “Menunggu bukti”, “Disetujui”, “Ditolak”. Show separate settlement/refund state e.g. “Dana ditahan”, “Layak dicairkan”, “Pengembalian diproses”, “Dicairkan”.
- Merchant: “Profil belum lengkap”, “Menunggu verifikasi”, “Aktif”, “Tutup sementara”, “Ditangguhkan”. “Terverifikasi” legal badge must not be confused with operational approval.
- Simulated payment/delivery: small clear “Simulasi” label adjacent to actual demo action/receipt; no claim of real transfer, bank payout or courier booking.

## 5. Page-by-page requirements

### 5.1 Authentication and profile

- Desktop auth: simple centered white form card max-width 420–460px with wordmark; no distracting sidebar/marketing photo. Heading “Masuk” or “Buat akun”. Registration displays a two-option role switch “Customer” / “Merchant” (localized labels can be “Pelanggan” / “Merchant”), selected state clear; switch updates relevant inputs. Guest cannot choose Admin or Business. Login shared.
- Name, email, password, password confirmation and any required legitimate fields; password visibility if implemented, errors and reset link. Guest redirects to intended protected screen after authentication when safe. On mobile use full-width content with generous tap targets.
- Customer profile shows personal details, address, type “Individu” or verified “Bisnis”, and action “Ajukan akun bisnis” if eligible. Business request form organization, PIC, contact/address and configurable document upload; pending/rejected state and reason. Verified Business address list supports defaults and multiple entries. Profile updates don't alter existing invoices; invoice snapshot shown separately.

### 5.2 Customer — one-time ordering and finance

**Order application:** desktop main form + right sticky order summary (width ~320px); mobile summary below details with normal page flow. Show merchant/package/menu photo and snapshot, portion selector with min, date (H-2) + time, delivery radio cards: “Ambil sendiri” (gratis), “Diantar katering”, “Kurir pihak ketiga” (simulasi); address when delivery. Unknown merchant delivery charge labeled “Menunggu perhitungan merchant”; do not show misleading final total. Submit label “Ajukan pesanan”, explicit message after submission cannot edit and waits 1×24 hours for merchant. Do not show pay button before acceptance.

**Order details:** reference, state and actual deadlines, selected menu snapshot, portions, schedule, delivery/address, timeline, invoice/receipt actions, evidence, permitted next action. Pending approval shows status/remaining time or merchant decline reason; rejected/expired shows new-request link (never edit). After approval show final invoice, 5h deadline and “Bayar (simulasi)” button. Server checks expiry even if displayed timer stale. Before payment cancel with no cost; after payment confirmation clearly states “Pembatalan tidak mendapatkan pengembalian dana.” Evidence submission starts 24h complaint window; complaint button exists only if eligible and shows deadline. Show verified remedies separately.

**Invoice & payment receipt:** one shared printable layout with Kami Catering wordmark, document title/ref, issued/due/paid timestamp, merchant and purchaser billing identity (business + purchaser when applicable), catering line items and totals, separately displayed delivery and tax, payment status. Receipt generated only on success, with actual simulated payment ref. Print-friendly white background and readable black text; optionally print through browser without requiring PDF library. Merchant accesses same commercial invoice plus own entitlement breakdown.

### 5.3 Customer — subscription application and weekly calendar

**Apply:** show selected merchant and price package (not one-time menu selection); fixed daily portions and platform plan cards “50 hari / 3 bulan”, “100 hari / 6 bulan”, “200 hari / 1 tahun”; payment mode cards “50% uang muka + pembayaran mingguan” and “100% di awal”. Show total contract value, initial due and explanation of chosen mode. No subscription-to-platform language, custom quota or monthly renew button. Submit “Ajukan langganan” waits for merchant approval; initial invoice appears only after approval. 
   
**Contract details:** top section reference, contract status, merchant, dates and fixed portions/day; four meaningful counters “Total hari”, “Tersedia”, “Dipesan”, “Terpakai” plus expired/restored as applicable, showing quota units in days (not portions). Progress indicator proportional to valid counters; never imply weekly quota. Present weekly history/calendar, paid invoices, proof and complaints; show next Friday deadline and eligible “Atur jadwal minggu depan”. Payment mode fixed, contracted price and fixed portions shown read-only; cancellation effect and refund consequence explicit.

**Allocate next week:** show seven-day week (Mon–Sun) with selectable date tiles, selected count and availability; on mobile stack days as rows to avoid tiny calendar targets. For each selected day choose date/time and exactly one available combination in contracted package. Show same fixed portion count each day. Choose one fulfillment method for week; merchant quote required before pay when applicable. Summary shows selected days × fixed portions × contract price, 50% remaining catering due (staged) or Rp0 catering due (prepaid), shipping, applicable tax and total actual payment. When zero due, CTA “Konfirmasi jadwal”, not “Bayar Rp0”; paid/confirmed week locked, no edit. Draft may adjust until payment/confirmation; missed Friday cutoff shows release and no next-week order. No allocation/no charge state naturally supported. If quota restored or funded credit applied, show it as a separate line; never silently bill same entitlement.

**Cancel/complaint:** show end date/effective week, committed week stays active, unused amounts forfeited for voluntary cancellation. Verified complaint workflow separately displays remedy options only if case eligible/approved, exact refund or quota restoration outcome. Evidence and case status timeline useful; no arbitrary refund amount input.

### 5.4 Merchant portal

- **Dashboard:** action-first counts (pending requests, today's/upcoming services, active contracts, held funds), followed by requests requiring response and weekly schedule. Real data and timestamps, links to details; no fake revenue charts. Onboarding progress/banner links to complete profile/catalog/review; legal badge optional, separate.
- **Profile & verification:** business name, contact, address/location coordinates, bio and optional legal documents. Minimum portions input configurable. Clearly differentiate operational review from optional legal “Terverifikasi”; display status and reason. Do not force NIB.
- **Catalog:** package list/card/table includes price per portion, menu count, active state, edit/archive action. Create/edit package then manage menu combinations with photo, description, categories picker from global values. Confirm archive with note historical orders/contracts unchanged. Merchant never edits global categories. Menu management simple manual CRUD, no automatic builder.
- **Availability calendar:** show existing obligations and scheduled closure, from/to calendar, reopen early when permitted; H-2 rule and closure notice “Pesanan dan langganan yang sudah diterima tetap harus dipenuhi.” Suspension reason and affected capabilities separate; show access to existing work.
- **Incoming requests:** filter pending/accepted/rejected/expired, reference, customer identity, type, portions/date, response deadline, action “Lihat detail”. On detail render requested immutable snapshot. Merchant enters delivery charge if required, reviews totals, buttons “Terima” and “Tolak”; no replacement menu feature. For subscription show fixed price/portions, plan, term and payment mode. Customer pays only after acceptance. Confirmation protects decision and timeout.
- **Service orders and calendar:** next-week/day list, status, delivery and address, expected time and portion/menu snapshot; daily rows generated from confirmed contract allocation. Proof upload action only for eligible confirmed order. Show fulfillment method, evidence timestamp, complaint deadline/status; no direct paid-order cancellation action. For contract scheduled cancellation show minimum lead time, last committed week, expected compensation (calculated, read-only), submit for review. 
- **Finance:** accessible summary “Dana ditahan”, “Layak dicairkan”, “Dicairkan”, not an editable wallet. Transaction list with reference, customer, period, actual collected catering, platform fee/tax/delivery components, merchant entitlement, held/refunded/paid status. Drill down to actual original payment, allocation and payout history; no manual arbitrary withdrawal or negative balance. Show partial/full refund rationale and dispute hold.
- **Complaints & support:** case list, customer explanation, private proof and admin request; merchant responds with explanation/extra evidence; time remaining and decision shown. Support has own threads and statuses.

### 5.5 Administrator portal

- **Dashboard:** real counts of pending verifications, orders/contracts requiring attention, open complaints, held funds, refunds/payouts, scheduler failures and recent activity. Filtered tables/lists with drill-down. Prefer actual tables with clear empty states to decorative graphs. 
- **Customer/Business & Merchant verification:** queue by type/status, relevant profile and privately authorized evidence; review detail with approve/reject + reason; optional legal badge independently verified. No direct impersonation or arbitrary role edits. Sanction investigation separate, both parties' explanations, effective date/reason, clear restriction applies to **new** commitments. Preserve prior obligations.
- **Global catalog/configuration:** manual CRUD categories, duration plans with predefined 50/100/200 day rule, versioned fee/tax configuration and announcements. No retroactive changes to historical snapshots. Explain effective date and audited changes. Do not add controls to arbitrarily change contract-specific fee or quota.
- **Transaction monitoring:** filter/search reference, parties, type, state, date and amount; read-only order, contract, week, invoice, receipt, proof, ledger, settlement or refund detail. No generic “Edit transaksi”, “Mark paid”, or amount field. Show fund provenance and status; admin decision acts via permitted complaint/verification service only.
- **Complaint resolution:** two-column evidence review desktop (customer report vs merchant explanation) with case summary/deadline and fund hold, responsive stacked mobile. Request explanation/additional evidence, choose policy-permitted verified remedy with automatically calculated financial/ quota outcome, reasons and confirmation. Reject case when evidence supports merchant. Show subsequent refund status, not instant completion. Sanctions require verified decision; log history.
- **Logs/support/maintenance:** filter logs by actor/resource/action/time/result; read safe detail only (no passwords, bank secrets, full personal payloads). Support ticket response with status, announcements and system settings. Publish maintenance/closure notice with date and scope. Permanent closure notice H-60 according to PRD.

## 6. Interaction and accessibility rules

- All UI text in Bahasa Indonesia except recognizable proper names and technical reference IDs. Use plain direct wording: “Ajukan”, “Terima pesanan”, “Tolak”, “Bayar”, “Konfirmasi jadwal”, “Unggah bukti”, “Laporkan masalah”. Avoid mixed-language filler and decorative copy.
- Show current action and why an unavailable action is disabled/hidden (e.g. deadline passed, catalog not eligible, invoice unpaid). Permission checks remain backend. Never provide a form to change an immutable order, paid allocation, balance, fee snapshot or previous menu. No visible dashboard “builder” branding. Error messages near input, preserve safe values, no raw stack traces.
- Dates and monetary amounts use identical formatting across portal views; each participant sees same invoice and service snapshots, real permission-limited financial details. All buttons and filters work, links resolve, deadlines sourced from DB with WIB. Use status countdown only as enhancement; server remains authoritative.
- Semantic main/nav/header/footer and proper heading order. Accessible names, native buttons/links, field labels, keyboard navigation, visible focus, modal focus/restoration, meaningful icon labels and alt text. Ensure normal text meets at least WCAG AA contrast where applicable; important actions at least 44px touch target; don't rely on color only.
- Design breakpoints: narrow mobile 320–575 (test 360/390), tablet 576–991 (test 768), desktop ≥992 (test 1280/1440). CSS responsive grid + media queries; adapt data tables with internal horizontal scrolling or mobile cards. Content must not overflow page, clip long merchant names or amounts, or collide with fixed nav. Avoid fixed heights for text-heavy cards, tiny font, or horizontal form controls on narrow screens. 
- All loading, empty, error, pending, expired, denied, success and disabled states present wherever conditions apply. Prefer inline substantive feedback over dozens of toasts. Confirm consequential cancellations/payment/refund decisions, preserve click target focus. Only show toast success after backend success.
- Use responsive images with dimensions/aspect ratio and lazy loading below fold; no remote requests to untrusted images or dependencies to render core application. Source/credit photos as required; demo assets clearly synthetic or licensed. Reuse local assets, keep upload validation in backend.

## 7. Implementation file convention (adapt to existing repo)

```text
resources/
  css/app.css                   # Bootstrap entry + token overrides + custom UI
  js/app.js                     # search/filter, drawers, previews, calendar enhancement
  views/
    layouts/                    # public, auth, portal (role-aware nav)
    components/                 # buttons, field, alert, badge, card, table, pagination,
                                # invoice, timeline, empty state, sidebar, summary
    auth/                       # login, register, password reset
    marketplace/                # home, results, merchant detail
    customer/                   # profile, orders, subscriptions, invoices, complaints
    merchant/                   # profile, catalog, orders, schedule, finance, complaints
    admin/                      # reviews, monitor, cases, settings, logs
```

Use Bootstrap grid/forms/offcanvas/modal or equivalent manually composed markup. Reuse existing Vite/asset setup; if Bootstrap not installed, choose compatible minimal dependency and build locally, no runtime-only CDN required to function. Native Blade components and Laravel pagination styles; no automatic feature/CRUD generation. Do not invent a new SPA/API architecture. Keep CSS tokens centralized; don't copy/paste page styles or add competing component libraries. JS supports interactions only; server-rendered state and validated requests decide all business actions. No secrets or private data in HTML/JS.

## 8. UI acceptance checklist

- [ ] Header and white/green visual tokens consistent across all portals; true white majority, subtle borders and minimalist hierarchy.
- [ ] Registration role switch, login and correct portal navigation work; no public admin registration.
- [ ] Marketplace search, filters, result cards, distance fallback, categories and package/menu selection are linked to actual data.
- [ ] Both order paths have correct summary, allowed actions, status/deadline, invoices and receipts visible to authorized parties.
- [ ] Subscription clearly shows fixed plan/portions, remaining day quota, next-week selection, staged/prepaid payment differences, locked schedule.
- [ ] Merchant catalog, profile, availability, order acceptance, proof, finance and case screens function; legal badge independent.
- [ ] Admin can monitor/verify and decide cases; no arbitrary edit of order/contract or payments.
- [ ] Error, empty, loading, success, disabled and irreversible confirmation states usable.
- [ ] Test responsive pages at 360, 768 and 1440 px; text readable, no body horizontal overflow; keyboard focus and accessible form errors.
- [ ] Invoice print layout legible; no fake ratings/metrics, unsupported checkout methods, false transaction success or unmarked simulation.
- [ ] Every delivered screen maps back to PRD and uses secure backend authorization. Features not implemented are reported honestly, not simulated by inert controls.
