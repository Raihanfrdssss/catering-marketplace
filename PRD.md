# Kami Catering — Product Requirements Document (PRD)
**Version:** 1.0 | **Baseline:** Phase 1–5 | **Purpose:** Implementation reference for coding agents  
**Companion:** `designme.md` (UI design system and page specifications)  
**Product language:** Indonesian | **Currency:** IDR | **Business timezone:** Asia/Jakarta (WIB)

## 0. Coding test rules — mandatory, not optional

- Use **PHP Laravel** as the primary web application framework. Use the existing Laravel project and compatible installed PHP/Composer versions rather than replacing or upgrading the project unnecessarily.
- **Do not use Filament, Laravel Nova, Backpack, admin-panel generators, low-code builders, prebuilt CRUD modules, or any external library that automatically builds CRUD or features.** Implement migrations, models, validation, controllers, policies, services, routes and Blade forms/views manually. Standard Laravel framework capabilities (Eloquent, routing, authentication primitives, validation, Artisan, queues, scheduling, testing) are allowed; native Artisan class scaffolds are permitted only for empty/boilerplate classes, not generated feature implementations. Bootstrap CSS/JS and ordinary presentation utilities are allowed; no CRUD/feature builder.
- Include both original assignment portals: Merchant registration/login, profile, menu management (description, image, price), incoming orders and invoices; Customer registration/login, catering search by location/food, purchase (menu, portions, service date), invoice available to both parties. Additional agreed Kami Catering features augment rather than replace these minimum requirements.
- Apply secure authentication, appropriate data structures, clear functions, server-side validation, error handling, intuitive responsive UI, and verified business logic.
- Submission: publicly accessible GitHub repository containing Laravel source, migrations, seeders, a MySQL `.sql` export of the demo schema/data, README with reproducible setup/test instructions, `.env.example` and relevant documentation. A ZIP/tarball may be supplementary, not a substitute for the required public repository. Never commit real credentials, real personal data, `.env`, private uploaded evidence, production dumps or dependency directories.
- For this implementation, real payment/refund/payout and third-party delivery are **simulated** via interchangeable adapters. Do not request live credentials or send real money/bookings. Mark simulated actions clearly in demo UI and release notes. Email use a configurable mail transport (log/local mail catcher by default for safe demonstration). No paid API is required to run the demo.
- Do not regenerate the Laravel project, reset existing databases, force-push, delete prior work, broaden permissions, or add dependencies without justification. Inspect current files, git status, composer.json and package.json first; preserve existing work. No fabricated tests, transaction outcomes or implementation status.

## 1. Product intent and release scope

Kami Catering is a two-sided catering marketplace that links home-based and registered catering providers to Individuals, offices, companies and institutions. It reduces fragmented catering discovery, manual order/contract administration, and uncertainty around service fulfillment, invoices and payments. The platform mediates and administers transactions; merchants prepare and fulfill the food.

Two equally core order types:
- **One-Time Order:** customer submits a request for one service date/menu/quantity; merchant accepts/rejects; the customer pays after approval.
- **Subscription Order:** a medium-/long-term catering contract between customer and merchant, with fixed portions/day and a finite quota of service days. Either a 50% DP plus weekly installments or 100% upfront payment. It is NOT a subscription to the platform, and merchants pay no platform subscription fee.

Platform revenue is a 5% transaction admin fee deducted from the merchant entitlement, inclusive of gateway service cost. Invoices are customer-facing; per-payment fee/tax, held funds, refunds, and payout are separately accounted. No actual payment or tax remittance is authorized in demo.

MVP includes registration, discovery, catalog, both order flows, schedule, invoices/receipts, simulated financial and delivery workflows, evidence, dispute verification, notifications, and admin monitoring. Exclude ratings/reviews, promotions, loyalty, real-time chat, native mobile app, multi-branch merchants, advanced recommendations/analytics, and paid merchant plans. Do not silently defer either order model. Baseline documents control business rules: most recent confirmed Phase 4 (SADD v1.0) supersedes earlier alternatives, and Phase 5 sets implementation order. UI choices in designme.md are not business-rule changes.

### 1.1 Roles and route access

| Role | Allowed operations |
|---|---|
| Guest | Browse marketplace, merchant profile/catalog/search, register/log in; no transaction creation. |
| Customer (Individual by default) | Own profile/address, new order/contract, payment, weekly schedule, history/evidence, invoice, receipt, cancellation/complaint, support. |
| Customer (verified Business) | Same customer role and access, with organization/PIC data, multiple addresses and combined organization/purchaser invoice identity. Upgrade only through admin verification. |
| Merchant | Own profile, catalog, calendar, verification submissions, acceptance/rejection, fulfillment/proof, contract schedule, finance, case response, support; no other merchant's data. |
| Admin | Single seeded administrator role for the whole system; verifications, global settings, case decisions, monitoring and logs. No direct edit of orders, transaction amounts, schedule, payment or ownership. |
| System/worker | Validated provider events, deadlines, quota/finance services, notification and scheduler actions. |

Only customer/merchant are available on public registration. Admin created securely by seeder/config for demo, not self-registration. Implement server-side role middleware and record-level policies in addition to hiding unauthorized UI. Define actions by role + ownership + state + deadline; do not trust IDs, prices, roles or statuses submitted by the browser.

## 2. Critical implementation rules and end-to-end workflows

### 2.1 Accounts, merchant eligibility and catalog

- Register customer/merchant through one screen with role switch; one shared login and role-specific redirect. Customer defaults Individual. Business is customer subtype, not a separate auth role. Password reset; email verification does not block MVP. Store only hashed passwords.
- Merchant completes name, description, address, contact, one geocoded operational location, minimum portions and usable catalog. As defined in SADD, operational approval gates accepting new transactions; optional NIB/legal review controls a separate Verified badge. Do not use legal documents as an obligatory registration condition. Incomplete merchant sees onboarding and can edit profile/catalog to qualify.
- Keep merchant availability, review and legal verification independent. Temporary closure scheduled H-2 calendar days and can reopen early. Suspensions require investigation/decision; closure/suspension blocks new commitments only, never existing orders/subscriptions or access required to fulfill, dispute or receive payouts.
- Merchant manages own packages with price per portion, description and active/archive state. A package has multiple menu combinations, each with title, description, photo, global food categories. All portions on one service day use the same combination. Merchant can edit anytime without admin review; capture price/menu/address/identity snapshots at the appropriate request/contract/allocation to protect prior transactions. Archive rather than delete referenced records.
- Guest marketplace displays eligible merchants automatically. Search merchant name, location or menu, filter available categories/location and sort price/distance. With permission, use browser/saved coordinates to calculate Haversine straight-line distance (never driving distance or courier price); if unavailable, location matching or randomized browsing. Location permission is optional. One merchant location only.

### 2.2 One-Time Order (vertical slice)

1. Customer selects one merchant, package, one menu combination, total portions, planned service date/time, fulfillment method and address when required. Validate price and menu server-side; quantity meets merchant's minimum, no automatic maximum; request at least two calendar days before service date. Example: for service Wednesday, last submission day Monday.
2. Submit once, snapshot and lock the request; no editing, whether before or after payment. No negotiation or replacement menu. Merchant has 24 hours to accept/reject; rejection/timeout ends request, no payable invoice. Customer can make a new request.
3. Merchant accepts with any merchant delivery charge finalized; pickup is free, courier quote is simulated and snapshotted (see 2.4). Issue unique invoice only after acceptance and required charges determined. Customer sees menu, portions, all amounts and deadline.
4. Customer pays 100% within 5 hours of invoice issuance. Authoritative simulation success marks invoice paid, creates receipt and funds, confirms order; failed/pending attempt does not confirm. Expiry cancels unpaid order. Customer may cancel before payment without charge; after payment customer can still cancel, but **no refund**. Display irreversible consequence before action. Merchant cannot voluntarily cancel a paid order; report inability to fulfill through verified failure/complaint handling, not ordinary CRUD.
5. Merchant processes confirmed service, uploads private fulfillment evidence. Customer has 24 hours after upload to complain; otherwise auto-complete and make eligible funds releasable. Verified merchant failure offers reschedule or full refund; evidence-backed missing portions can justify partial refund. Record verified sanctions where applicable; approved remedy may create new dated service commitment without editing original commercial snapshot. Do not infer complaint success from allegation alone.

### 2.3 Subscription Order (not a membership)

| Plan | Quota | Calendar term |
|---|---:|---|
| 3 months | 50 service days | 3 calendar months |
| 6 months | 100 service days | 6 calendar months |
| 1 year | 200 service days | 12 calendar months |

- Customer selects merchant, package, a plan, daily portions (fixed throughout contract) and payment mode (50% DP / 100% upfront). Service dates must fit the contract term; day quota is not portion count, no weekly quota cap, and no custom plan duration. Merchant explicitly approves/rejects within 24 hours. Only approved request issues initial invoice. Successful initial payment activates contract once and grants full quota. Initial-subscription invoice expiry is a configurable MVP default of five hours, not a confirmed separate business SLA.
- Quota counters must balance and be derived from events, not manually edited. Reserve dates in draft (avoid duplicates/oversubscription); lock/commit when the week is paid or confirmed; consume through the chosen single documented lifecycle event; release uncommitted reservations on expiry; restore only verified failed service entitlement; forfeit unused quota on ordinary expiry/cancellation. Never charge a restored already-funded entitlement twice. A unique active service date per contract and one allocation per contract/service week are mandatory.
- Allocate for the **following Monday–Sunday week**; customer chooses eligible dates, time, menu combination on the same contracted price package, and one delivery method for the entire week. Portions and package price remain fixed. No dates are mandatory and no invoice for catering if no dates are allocated. While unpaid/unconfirmed, customer may adjust dates/menu; invalidate and recalculate any obsolete invoice/quote safely. After successful payment/confirmation, the week is immutable.
- Friday cutoff for next week (proposed Friday 23:59:59 WIB); only paid or zero-due confirmed allocations lock. At cutoff auto-expire unconfirmed drafts, release reservation, create no orders; skipping a week does not cancel contract. On Saturday notify confirmed schedule to merchant/customer. Generate daily orders exactly once from locked allocation; same single-menu/quantity snapshot per day.
- Staged plan: customer pays 50% of catering value upfront; weekly installment is only the remaining HALF of catering value for allocated days, not full weekly catering charge. 100% plan: still allocate weekly, catering balance due is zero; delivery where applicable separately billed, otherwise explicit confirm button locks the week without fake cash payment/receipt.
- Merchant must fulfill all confirmed service days and upload evidence. Service considered final on last day of service week; customer may complain through Tuesday of following week (proposed 23:59:59 WIB). Settlement only after complaint window and no unresolved affected case, on Friday/Saturday of following service week, with approved refunds/holds respected.
- Normal expiry: time-limited, unused days and unused prepaid entitlement forfeited, no refund; do not extend automatically. Customer's voluntary cancellation takes effect from next uncommitted week. Current paid/confirmed week remains obligatory; no refund, including upfront balance. Do not charge unallocated future weeks. Preserve record access for both parties.
- Scheduled merchant cancellation: whole contract only, minimum two-week lead time, admin verification; all interim committed obligations honored. Example request Friday week 1 -> effective start week 3, week 2 still fulfilled. Return unused quota prepaid principal proportionally (DP remainder for staged) and 50% of final weekly payment/virtual installment component as compensation, outside remaining prepaid entitlement. Merchant receives only eligible remainder. 
- Verified breach reported by customer: offer restoration of affected quota or cancellation of entire contract. On verified cancellation return unused prepaid entitlement proportionally and 100% of affected weekly actual/virtual installment payment component. Apply verified suspension for new commitments; unrelated customer obligations still apply. A complaint affects associated transaction funds only. Use original payment allocations to prevent duplicate refunds. No arbitrary extra fine from unrelated funds, no negative balance.

### 2.4 Delivery and evidence

- Pickup = Rp0, merchant delivery = merchant enters accepted shipping charge, third-party courier = simulated system quote, no markup. For one-time select method at application; finalize fee during merchant acceptance. For subscriptions select method during weekly allocation, one method for entire week, one final invoice with the applicable weekly delivery detail (including per-delivery charges if quoted). Merchant delivery requires a recorded quote before weekly payment/confirmation; use controlled merchant quote action rather than allowing customer to invent price. This quote step is an implementation convention, not a menu negotiation.
- Store quote and actual charge independently. Provider cost greater than accepted quote is platform responsibility; lower cost doesn't automatically refund difference. Do not use straight-line distance as actual delivery price or claim real bookings from the simulator. Evidence photo/file access limited to authorized participants and reviewing admin; private storage and content/size validation.

### 2.5 Financial model — non-negotiable correctness

All arithmetic server-side in integer IDR, or fixed-precision decimals with one documented rounding rule; no JS floating-point totals trusted. P = contract price per portion, Q = fixed daily portions, D = plan days, d = allocated weekly days. 
- Contract catering base = P × Q × D; per service-day base = P × Q; weekly service base = P × Q × d.
- Staged: DP = 50% of contract catering base; weekly catering collection = 50% of weekly base. Upfront: 100% of contract base collected once; allocate an equivalent 50% DP component and 50% prepaid installment component to days for equivalent compensation accounting, never create additional payment. If an odd rupiah must be split, use a deterministic residual convention ensuring full totals; document and test.
- Actual invoice total = currently collectible catering principal + configured applicable tax + delivery. Calculate/snapshot platform fee 5% of eligible actual transaction base BEFORE PBJT, deducted from merchant's entitlement (not an extra customer charge). Gateway fee included. Fee and tax calculated per actual payment; internal allocation/confirmation does not charge again. Track pass-through courier, tax, and catering components separately. Demo default: PBJT configurable/off and fee base catering principal (exclude courier pass-through/tax; delivery treatment to be confirmed for live operation), with versioned config. Do not imply legal applicability, universal tax rate or validated live accounting. Reversals reference original snapshot and configured policy.
- Example P=10,000, Q=100, D=100, no tax/delivery: total Rp100,000,000; DP Rp50,000,000 fee Rp2,500,000; a five-day week has service base Rp5,000,000, customer installment Rp2,500,000, fee Rp125,000, plus Rp2,500,000 DP principal already allocated. Full utilization = Rp100,000,000 gross catering collected, Rp5,000,000 total fee and Rp95,000,000 pre-remedy merchant entitlement. Prepaid mode collects Rp100,000,000 + applicable tax once, with Rp5,000,000 fee on base; next week's catering due Rp0.
- Separate invoice, payment attempt, verification, receipt, fund allocation, financial movements, dispute hold, refund, settlement and payout records. Track funds per originating payment/service obligation; no pooled merchant wallet that can become negative. Back all refunds and payouts by eligible originating funds; lock affected rows in one DB transaction, preserve append-only ledger, unique source/idempotency keys. Refuse overspend, double capture, duplicate fee/receipt/refund/payout or cross-customer funds. Use provider callback/status as authority (simulator included), not client-side redirect. Reject amount/currency/reference mismatch. If valid remedy cannot be funded from original eligible allocations, flag reconciliation exception for admin review; no arbitrary deduction from other contracts.
- Scheduled merchant cancellation: if last weekly payment base is Rp1,000,000, refund compensation Rp500,000 PLUS unused DP portion. Confirmed breach cancels and refunds whole affected installment Rp1,000,000 PLUS unused DP portion. Prepaid uses equivalent installment and return of unused prepaid component; apply applicable actual paid weekly components under same 50%/100% policy, no duplicated principal. Refund tax/fee/delivery reversal per original components and configured policy, show calculation. No additional fine beyond held applicable merchant entitlement; retain audit.
- Complaint opens hold immediately; never release affected funds until resolution. One-time payout after proof + 24 hours if undisputed; subscription payout following Fri/Sat after Tuesday cutoff. Refund SLA 3 days from approval; simulation tracks pending/processing/succeeded/failed as real states. Keep customer refund entitlement distinct from merchant net, so the system records platform/tax reversals accurately rather than displaying negative merchant ledger.

### 2.6 Complaint, verification and administrative behavior

- One complaint per one-time order within 24h after evidence; subscription consolidates service-day evidence within weekly case, through following Tuesday. Customer submits reason/evidence of non-fulfillment, including proven partial quantity shortage. Support ticket is different from transactional complaint and has no financial hold.
- System notifies admin/merchant and holds affected funds atomically. Admin requests merchant explanation; both may submit more evidence, compare reports, and record review decision and reasons. Merchant non-response to complaint is treated as admission once the case response deadline (configurable) has passed; not a blanket rule for separate disciplinary investigation.
- If evidence favors merchant, reject complaint and release hold for normal settlement. If supported, apply only permitted remedies (one-time full/partial refund or reschedule; contract quota restoration or full termination/refund). No administrator free-text payment edit, schedule mutation, arbitrary credits or unilateral transaction cancellation. Admin triggers controlled policy service decisions with audit and source links.
- Admin can verify Business/merchant/legal badge, review sanctions, maintain categories/plans/versioned fee and tax config, monitor all order/finance/support statuses, activity logs and announcements. Suspension or permanent closure affects new commitments only; existing obligations remain. A verified related breach may terminate only affected contract. Platform permanent closure announcement H-60, settle outstanding obligations.
- Send essential emails and in-app notices for submissions, acceptance/rejection, payment/expiry, weekly schedule, fulfillment, complaints, refund and payout. Queue, deduplicate and log failures. No WhatsApp dependency.

## 3. Functional requirements (normative checklist)

Stable IDs retained from Phase 4. Use these rows as implementation/acceptance checklist; mark done only when implemented and verified. The workflow rules above clarify details, not authorize expanding the baseline.

### 3.1 Authentication and account management

| ID | Requirement |
|---|---|
| FR-AUTH-001 | Provide a common registration page with a Customer/Merchant selection and validate mandatory identity fields and unique email. |
| FR-AUTH-002 | Register customers as Individual by default. Merchant registration creates a merchant profile and access to onboarding. |
| FR-AUTH-003 | Provide a shared login, secure session, logout and password reset. Route authenticated users to the appropriate portal according to role. |
| FR-AUTH-004 | Enforce role and record-level permissions for every protected action; reject unauthenticated and unauthorized access. |
| FR-AUTH-005 | Allow users to update permitted account and contact details and change their passwords. Email verification is not a blocking requirement for the MVP. |
| FR-CUS-001 | Allow customers to maintain their personal profile and delivery information. |
| FR-CUS-002 | Allow an Individual customer to request Business status; record the application and its outcome. |
| FR-CUS-003 | Require administrator verification before enabling Business privileges; rejected applications remain Individual. |
| FR-CUS-004 | Allow verified Business customers to maintain organization information and multiple delivery addresses. |
| FR-CUS-005 | Preserve the billing and delivery identity used by an order; later profile/address changes do not modify historical invoices. |

Business application fields: organization name, organization type, address, responsible contact name, telephone and organizational email. Legal/tax documents may be supplied when available; the exact acceptable document list remains configurable. Suggested required-field configuration is a design assumption, not a statutory requirement.

### 3.2 Merchant onboarding and operational management

| ID | Requirement |
|---|---|
| FR-MER-001 | Allow merchant registration and onboarding without requiring NIB or other business registration documents. |
| FR-MER-002 | Collect merchant company/business name, description, contact, address and one operational location with latitude/longitude. |
| FR-MER-003 | Require a completed profile, usable catalog and administrator operational approval before accepting new orders. |
| FR-MER-004 | Allow merchants to submit optional legal documents for independent verification. Display a Verified badge only while verification is valid. |
| FR-MER-005 | Store operational approval, legal verification and availability as separate concepts. Missing legal certification alone does not block an otherwise eligible home-based merchant. |
| FR-MER-006 | Allow an eligible merchant to set a minimum number of portions for new orders. Do not impose automatic maximum capacity; the merchant decides whether to accept. |
| FR-MER-007 | Allow temporary closure to be scheduled with at least H-2 calendar-day notice and early reopening. |
| FR-MER-008 | Prevent new orders/applications requiring a closed service period and block new orders while suspended or permanently closed. Preserve all accepted orders and active subscription obligations. |
| FR-MER-009 | Keep the merchant's relevant operational and financial access available until existing orders, active subscriptions, disputes and payouts have been resolved. |
| FR-MER-010 | Record verified sanctions, dates, reasons and investigation references. Warnings, temporary and permanent suspension follow administrator review. |

The effective ability to accept an application is derived from onboarding approval, availability and sanctions. A label on the public profile does not itself authorize acceptance. Temporary closure or suspension cannot be used to cancel existing orders.

### 3.3 Catalog and marketplace discovery

| ID | Requirement |
|---|---|
| FR-CAT-001 | Allow merchants to create, update, deactivate and archive their own price packages with a fixed price per portion. |
| FR-CAT-002 | Allow each package to contain multiple menu combinations; each combination includes name, description, photo and global category association. |
| FR-CAT-003 | Allow a customer to choose one package and one menu combination per service day/order, shared by all portions on that day. |
| FR-CAT-004 | Allow merchant catalog changes without administrator approval and log the changes. Existing applications and obligations retain their snapshots. |
| FR-CAT-005 | Prevent archived or unavailable offerings from being selected in new applications. Preserve historical references. |
| FR-CAT-006 | Allow the administrator to maintain global food categories; merchants select from those categories rather than create their own. |
| FR-DIS-001 | Display eligible merchants automatically in the marketplace without manual promotion placement. |
| FR-DIS-002 | Provide search by merchant name, location and menu; allow relevant category/location filters. |
| FR-DIS-003 | Display location, package prices, menu descriptions, photos and Verified badge where applicable. |
| FR-DIS-004 | With permission, use customer coordinates or a selected address to display straight-line distance to the merchant; use location or randomized listing when distance is unavailable. |
| FR-DIS-005 | Support sorting by distance and package price. Do not claim estimated road distance, route guidance, or delivery fee from the straight-line distance. |

Distance is calculated by the Haversine formula using coordinates in decimal degrees. Location permission is voluntary and denied permission must not prevent browsing. Only one merchant operational location is supported initially.

### 3.4 One-Time Order management

| ID | Requirement |
|---|---|
| FR-ORD-001 | Allow an authenticated customer to select one merchant, one package, one menu combination, portions, service date/time, address where required and fulfillment method. |
| FR-ORD-002 | Enforce the merchant's minimum portion quantity and submission at least H-2 calendar days before the service date. |
| FR-ORD-003 | Capture an immutable order snapshot at submission. No edits are allowed after submission, whether before or after payment. |
| FR-ORD-004 | Notify the merchant and allow only accept or reject within 1 × 24 hours. No replacement-menu negotiations are supported. |
| FR-ORD-005 | Cancel requests automatically after the response deadline or on rejection. A customer wishing to proceed submits a new request. |
| FR-ORD-006 | Allow a merchant to provide the delivery charge during acceptance when applicable; include it in the finalized invoice. |
| FR-ORD-007 | Issue the invoice and enable payment only when merchant approval and all charge details are finalized. |
| FR-ORD-008 | Require payment of 100% of the final invoice within five hours of issuance. Cancel an unpaid order at expiry. |
| FR-ORD-009 | Allow customer cancellation before payment without charge and after payment without refund. Cancellation is final and audited. |
| FR-ORD-010 | Allow merchants to view and process their confirmed orders and update permitted fulfillment states. |
| FR-ORD-011 | Require merchant proof of completion and begin a 1 × 24-hour complaint window when proof is uploaded. |
| FR-ORD-012 | Mark an order Completed automatically if no complaint is lodged within the window. Hold the related funds if a complaint is lodged. |
| FR-ORD-013 | Where verified merchant failure occurs, offer the customer an eligible reschedule or full refund; for evidenced partial failure, allow a proportional refund. Administrative verification controls the decision and sanctions. |
| FR-ORD-014 | Provide customer and merchant order details, status history, cancellation reason, invoices and payment records. |

Customer-initiated cancellation after payment is non-refundable. Merchant failure is not an ordinary voluntary cancellation: it follows the verified failure workflow, with refund/suspension where applicable. A remedy-based reschedule is a new explicitly recorded service commitment; the original commercial snapshot is not edited.

### 3.5 Subscription management

| ID | Requirement |
|---|---|
| FR-SUB-001 | Allow customers to choose a merchant and a price package, fixed portions per service day, a platform plan and payment mode. |
| FR-SUB-002 | Offer 50 service days over 3 calendar months, 100 service days over 6 calendar months, or 200 service days over 1 calendar year. |
| FR-SUB-003 | Use days as the quota unit. Preserve the fixed daily portion count throughout the contract. |
| FR-SUB-004 | Notify merchants of subscription applications; require accept/reject within 1 × 24 hours. Cancel rejected or expired requests. |
| FR-SUB-005 | Issue an initial invoice only after approval; activate the contract and grant the full day quota upon successful required initial payment. |
| FR-SUB-006 | Support 50% down payment with the remaining half paid by weekly allocation, and 100% upfront with equivalent accounting components. |
| FR-SUB-007 | Display contract period, original quota, available, reserved, used and expired day counts and financial history to both parties. |
| FR-SUB-008 | Permit flexible allocation of remaining quota to eligible days within the contract period; no fixed weekly quota or change to daily portions. |
| FR-SUB-009 | Allow selection of date/time and one currently offered menu combination for each allocated day; retain the contract price. |
| FR-SUB-010 | Select one fulfillment method for the entire service week. Apply the appropriate delivery fee to the weekly invoice. |
| FR-SUB-011 | Permit changes to the allocation only before payment/confirmation. Reserve provisional days and prevent duplicate dates or over-allocation. |
| FR-SUB-012 | Generate weekly catering installments only for allocated days under the 50% model. No allocation means no catering installment. |
| FR-SUB-013 | Require allocation and necessary payment by Friday for the following week; send the confirmed schedule to the merchant on Saturday. |
| FR-SUB-014 | Expire unpaid allocations at the Friday cutoff, release reserved days, and generate no orders for the next week. Do not cancel the whole contract merely because a week is skipped. |
| FR-SUB-015 | For 100% upfront contracts, still require weekly allocation; do not collect catering value again. Charge applicable delivery separately and lock the allocation upon confirmation/payment. |
| FR-SUB-016 | Materialize locked weekly allocations into daily service orders with a traceable relationship to the contract and service week. |
| FR-SUB-017 | Allow merchant fulfillment, evidence upload and customer reporting for each affected service day. |
| FR-SUB-018 | Allow eligible customer complaints up to Tuesday of the week following service; hold related funds during the investigation. |
| FR-SUB-019 | Allow a customer to cancel the subscription, effective from the next unpaid/uncommitted week; honor the current paid/confirmed week. Voluntary cancellation has no refund. |
| FR-SUB-020 | Allow a merchant to request cancellation of the entire contract with a minimum two-week lead time; require administrator verification and retain interim obligations. |
| FR-SUB-021 | For verified scheduled merchant termination, calculate the proportional refund for unused quota and compensation of 50% of the final weekly installment/payment component. |
| FR-SUB-022 | For verified merchant non-fulfillment, allow the customer to restore affected quota or cancel the entire subscription. |
| FR-SUB-023 | For verified breach cancellation, refund the remaining prepaid quota entitlement and the entire affected week's installment/payment component; apply the verified sanction and hold affected period funds. |
| FR-SUB-024 | Expire remaining quota at the contract end without refund for unused quota in the normal expiry or voluntary-cancellation case. |
| FR-SUB-025 | Preserve record access after expiry/cancellation until all services, cases and financial obligations are resolved. |

Service dates are limited by the calendar term, not a weekly quota cap. A confirmed prepaid week is treated as committed even when its catering charge is zero. Weekly allocation is required regardless of payment mode.

### 3.6 Fulfillment

| ID | Requirement |
|---|---|
| FR-FUL-001 | Provide Customer Self-Pickup, Merchant Delivery and Third-Party Courier as fulfillment options. |
| FR-FUL-002 | Customer Self-Pickup has zero shipping charge. |
| FR-FUL-003 | Merchant Delivery uses a merchant-provided charge at the relevant approval/weekly allocation stage. |
| FR-FUL-004 | Third-Party Courier uses the provider quote without markup. Snapshot the customer-accepted amount. |
| FR-FUL-005 | Support a replaceable courier integration and booking status tracking; initial release demonstrates the interface through simulation. |
| FR-FUL-006 | Require a photo or other relevant fulfillment evidence and record the upload time, actor and service order. |
| FR-FUL-007 | Restrict evidence and delivery details to authorized parties. Fulfillment provider failure is escalated without silently changing the customer's confirmed charge. |

If the actual third-party booking charge exceeds the accepted customer quote, the platform bears the difference. A lower actual charge does not result in a difference refund. Exact live booking retries and provider service coverage require validation before activation.

### 3.7 Invoice, payment, refund and settlement

| ID | Requirement |
|---|---|
| FR-PAY-001 | Generate unique invoices containing customer/merchant identity, relevant line items, due date, catering price, tax and delivery charge. |
| FR-PAY-002 | Calculate the 5% transaction admin fee before PBJT, deducting it from the merchant's eligible entitlement; gateway service cost is included in that fee. |
| FR-PAY-003 | Calculate and snapshot fee and applicable tax per actual payment; retain separate accounting components and avoid charging the same catering value twice. |
| FR-PAY-004 | Support an interchangeable payment provider, payment attempts, successful/failed/expired states and verified callback handling. |
| FR-PAY-005 | Update payment status and activate related obligations only after authoritative success; do not treat a client redirect as proof of payment. |
| FR-PAY-006 | Generate a payment receipt after verified success. Allow both parties to view invoices and receipts for their own transactions. |
| FR-PAY-007 | Allocate received funds to the relevant payment, contract and service period. Distinguish held, refunded, released and paid-out amounts. |
| FR-PAY-008 | Hold affected funds whenever an eligible complaint is active. Prevent settlement or duplicate refund while the related funds are held. |
| FR-PAY-009 | Execute verified full or partial refunds from the related available funds; track refund attempts, amounts, processing status and evidence. |
| FR-PAY-010 | Process approved refunds within three days of approval; expose processing/failure states without claiming completion before confirmation. |
| FR-PAY-011 | Release subscription payouts on Friday/Saturday of the following service week, only if the complaint period has closed and no related dispute remains open. |
| FR-PAY-012 | Release eligible One-Time Order funds after the complaint window and resolution of any case. Use transaction-level settlement records. |
| FR-PAY-013 | Provide merchant financial transaction, held fund, refund and payout history; provide administration monitoring and reconciliation views. |
| FR-PAY-014 | Enforce atomic, idempotent payment/refund/settlement processing; cumulative allocation, refund and payout cannot exceed the applicable funded amount. |
| FR-PAY-015 | Allow versioned tax/fee configuration for future transactions; do not retrospectively alter issued invoice calculations. |

### 3.8 Complaint, investigation and general support

| ID | Requirement |
|---|---|
| FR-CMP-001 | Accept order-related complaints only in the appropriate window, against the relevant merchant obligation and with supporting explanation/evidence. |
| FR-CMP-002 | Permit one complaint per One-Time Order. For subscriptions, consolidate related service-day evidence within the relevant weekly case. |
| FR-CMP-003 | Hold affected transaction funds upon case creation; notify administrator and merchant. |
| FR-CMP-004 | Administrator requests a merchant explanation after receiving a customer report; both parties may provide additional evidence. |
| FR-CMP-005 | Record the administrator's decision, assessed evidence, reason and eligible remedy. Merchant non-response to a complaint is treated as admission for that complaint. |
| FR-CMP-006 | Reject unsupported complaints where evidence favors the merchant; resume normal settlement once the case is closed. |
| FR-CMP-007 | For supported complaints, apply the eligible refund, quota restoration, reschedule, or contract cancellation via controlled system actions. |
| FR-CMP-008 | Record sanction investigations separately; do not impose suspension on an allegation alone. Retain explanations, evidence and reasons. |
| FR-CMP-009 | Allow authorized parties to view case progress, outcome and related financial status. |
| FR-SUP-001 | Provide general support tickets for account or platform issues that are not order-specific complaints. |
| FR-SUP-002 | Permit both parties and administrators to exchange support responses and view ticket status. |

For disciplinary investigations distinct from the order-related complaint, the administrator considers available evidence and both parties' explanations. No blanket automatic conclusion is made solely because a party does not respond to a broader investigation.

### 3.9 Notification, administration and reporting

| ID | Requirement |
|---|---|
| FR-NOT-001 | Send essential email notifications for requests, decisions, payment status, upcoming service, expiration, complaints, refunds and settlement status. |
| FR-NOT-002 | Maintain in-app notification history and read state; avoid duplicate notices for the same event. |
| FR-NOT-003 | Queue notification delivery, track failures, and allow retry. WhatsApp is an optional later channel subject to provider access and costs. |
| FR-ADM-001 | Provide a single administrative portal for accounts, onboarding approval, Business verification and legal-document review. |
| FR-ADM-002 | Provide read-only operational views of orders, subscription contracts, invoices, payments, fulfillment, refunds and settlement. |
| FR-ADM-003 | Allow administrator verification decisions and sanction decisions, but not arbitrary changes to order data, price, schedule or payment records. |
| FR-ADM-004 | Maintain global categories, duration plans and versioned financial configuration within agreed business policies. |
| FR-ADM-005 | Provide dashboards and filters for merchant status, orders, subscriptions, transactions, disputes, held funds and logs. |
| FR-ADM-006 | Record actor, action, resource, timestamp, result and safe before/after values for critical events. Mask secrets and sensitive data. |
| FR-ADM-007 | Support announcements regarding maintenance and platform closure; permanent closure requires at least H-60 notice and completion of outstanding obligations. |

## 4. State machine and deadlines

Never model money movements solely through an order status. Separate state dimensions for order, fulfillment, payment, complaint, quota, refund and payout; compare current stored state, caller, ownership and deadline before transitions. Only authorized actions may mutate records. Use the states below as logical labels; map to explicit enum-like constants and Indonesian UI labels. A complaint can hold funds even though fulfillment has ended.

State dimensions are kept separate so that a completed service may still have a pending refund or payout. Status labels below are logical values, not final database enums.

| Entity | Principal states and transitions |
|---|---|
| Merchant operational review | Onboarding → Pending review → Approved or Rejected. Rejected may return to review; legal verification and availability are independent. |
| Availability | Open → Scheduled closure → Closed → Open. Suspension is a separate sanction; accepted services persist. |
| One-Time Order | Requested → Accepted → Awaiting payment → Confirmed → In fulfillment → Proof submitted → Completed. Rejected/Expired/Cancelled are terminal for that request. Disputed branches to verified resolution. |
| Subscription | Requested → Accepted/Awaiting initial payment → Active → Cancellation scheduled or Disputed → Terminated/Expired. Active without weekly allocation is valid. |
| Weekly allocation | Draft/Reserved → Awaiting payment or confirmation → Locked → In service → Service ended → Closed. Unconfirmed allocations expire and release reservation. |
| Invoice/payment | Invoice Issued → Paid/Expired/Cancelled. Payment attempt Pending → Succeeded/Failed/Expired; reconcile uncertain responses before any financial side effect. |
| Complaint | Submitted → Under review → Awaiting evidence → Resolved (upheld/rejected). Refund fulfillment has its own status. |
| Refund/settlement | Pending/Approved → Processing → Succeeded/Failed; retry safely. Settlement eligibility and fund hold are independent of provider execution. |

Status transition authorization must be checked against the current stored state, actor, deadline and record ownership. Duplicate scheduler runs or simultaneous user actions shall not produce additional invoices, financial movements or quota deductions.

### 4.1 Time and quota policies

| Rule ID | Rule |
|---|---|
| BR-TIME-01 | One-time application cutoff: H-2 calendar days. |
| BR-TIME-02 | Merchant response window: 1 × 24 hours for both order models. |
| BR-TIME-03 | One-time payment window: 5 hours after invoice issuance. |
| BR-TIME-04 | Temporary merchant closure notice: at least H-2 calendar days. |
| BR-TIME-05 | Weekly allocation/payment cutoff: Friday; confirmed schedule notification: Saturday. |
| BR-TIME-06 | One-time complaint period: 24 hours after evidence upload. Subscription complaint period: through Tuesday following the service week. |
| BR-TIME-07 | Scheduled merchant subscription cancellation: minimum two weeks' notice. |
| BR-TIME-08 | Subscription settlement: Friday/Saturday of the week following the service week, subject to no unresolved dispute. |
| BR-TIME-09 | Approved refund processing: within three days of approval. |
| BR-TIME-10 | Permanent platform closure announcement: at least H-60 days. |

The implementation baseline proposes Monday–Sunday service weeks, Friday 23:59:59 WIB allocation/payment cutoff and Tuesday 23:59:59 WIB complaint cutoff. Precise scheduler execution times and initial subscription invoice expiry are configurable technical defaults rather than new approved business conditions. Initial subscription applications are not automatically subject to the one-time H-2 requirement.

Quota is a ledger of service days: available = granted − reserved − consumed − forfeited/expired, adjusted by verified restoration. Reservation is not consumption. A service date must be unique within the contract, daily portions do not vary, and the total calendar duration never extends because unused weeks exist.

## 5. Data requirements and migrations

Use normalized MySQL, Laravel Eloquent, snake_case plural tables, primary keys, FKs, index eligible search/deadline/ownership/status fields, and immutable commercial snapshots. Use standard Laravel `users.password` hashed column (logical `password_hash` below), so native auth works. Store timestamps consistently (prefer UTC instants internally, convert to WIB for deadlines/display); date-only service dates are business local dates. Use unique public order/invoice references separate from internal IDs. No hard delete of financial or historically referenced rows. Implement explicit timestamps/indices and composite constraints, including transaction-level lock/unique idempotency for active dates, complaint scopes and financial movement. Auxiliary tables are permitted when needed for correct normalized allocations or provider events; no needless schema duplication.

The following table dictionary preserves the Phase 4 logical model. Use actual Laravel-compatible migration column types and naming; preserve relationships and constraints rather than treating the descriptive field list as literal SQL.

### 5.1 Identity, merchant and availability

The dictionary identifies key fields and constraints rather than exhaustive migration column types. PK means primary key and FK means foreign key. Each listed entity includes an id PK unless explicitly composite.

| Table | Key fields and design constraints |
|---|---|
| roles | code (unique: customer, merchant, admin); name. |
| users | role_id FK; name; email unique; password_hash; account_status; last_login_at. No public secret fields. |
| customer_profiles | user_id FK unique; account_type; telephone; profile details. Defaults to Individual. |
| customer_addresses | customer_id FK; label; full_address; latitude; longitude; is_default. Business supports multiple records. |
| business_profiles | customer_id FK unique; organization_name; type; address; PIC name/phone; company_email; verified_at. |
| business_verifications | customer_id FK; submitted_data snapshot; review_status; reviewer_id FK; reason; submitted_at; decided_at. |
| merchant_profiles | user_id FK unique; business name; address; latitude; longitude; contact; description; minimum_portions; operational_review_status. One location. |
| merchant_documents | merchant_id FK; document_type; private file_path; issued/expiry dates; verification status. |
| merchant_verifications | merchant_id FK; review_type (operational/legal); document_id optional FK; status; reviewer_id; decision_reason; decided_at. |
| merchant_closures | merchant_id FK; start_date; end_date; created_at; reopened_at; status; enforce notice and date consistency. |
| merchant_suspensions | merchant_id FK; complaint/investigation reference; reason; starts_at; ends_at optional; state; reviewer_id FK. |
| merchant_bank_accounts | merchant_id FK; bank identifier; protected account number; owner_name; status. Never expose private data publicly. |

### 5.2 Catalog, contract and order

| Table | Key fields and design constraints |
|---|---|
| categories | name; slug unique; active flag. Administrator maintained global entries. |
| packages | merchant_id FK; name; price_per_portion; description; active flag; archived_at. Positive price. |
| menus | package_id FK; name; description; active flag; archived_at. One row represents a selectable combination. |
| menu_images | menu_id FK; file_path; display_order; upload timestamp. |
| menu_categories | menu_id FK; category_id FK; unique composite pair. |
| subscription_plans | duration_months; quota_days; name; active flag; version. Existing contracts reference a fixed version. |
| subscriptions | customer_id, merchant_id, package_id, plan_id FKs; price_snapshot; fixed_portions; total_days; starts_on; ends_on; payment_mode; status; contract_snapshot. |
| weekly_allocations | subscription_id FK; week_start; week_end; fulfillment_method; charge snapshot; status; locked_at; due_at. Unique subscription/week. |
| weekly_allocation_days | allocation_id FK; service_date; time; menu_id FK; menu_snapshot; reserved status. Unique active subscription/service date, enforced transactionally. |
| orders | customer_id, merchant_id FKs; weekly_allocation_id nullable FK; type; reference unique; service_date/time; fulfillment/address snapshot; state; approved_at; response_due_at. |
| order_items | order_id FK; package/menu reference; price snapshot; menu description snapshot; portions; line amount. One menu per order/day initially. |
| order_status_histories | order_id FK; previous_status; new_status; actor_id nullable; reason; occurred_at. Append-only. |
| subscription_quota_histories | subscription_id FK; allocation_day_id/order_id optional; event_type; signed day change; reason; source event unique; occurred_at. |
| subscription_status_histories | subscription_id FK; previous/new status; actor; reason; occurred_at. |
| subscription_cancellations | subscription_id FK; initiator_id; reason/type; requested_at; effective_date; review status; resolution reference. |

### 5.3 Fulfillment, finance and support

| Table | Key fields and design constraints |
|---|---|
| fulfillments | order_id FK unique; method; delivery_provider_id optional; address snapshot; quoted_cost; actual_cost; external_reference; state. |
| delivery_providers | code unique; display_name; active; adapter configuration reference (no secrets stored in plain text). |
| delivery_status_histories | fulfillment_id FK; status; provider event reference; occurred_at. |
| fulfillment_evidences | order_id FK; uploaded_by FK; private file_path; evidence_type; submitted_at. |
| invoices | reference unique; order_id/subscription_id/weekly_allocation_id exclusive FKs; purpose; issued_at; due_at; total; currency; status; billing_snapshot. |
| invoice_items | invoice_id FK; type (catering, tax, delivery, other authorized component); amount; quantity; rate snapshot; description. |
| payments | invoice_id FK; provider; attempt/reference unique; amount; currency; state; confirmed_at; idempotency key. |
| fund_allocations | payment_id FK; linked contract/order/week; component type; gross amount; fee/tax snapshots; entitlement; held amount/status. Immutable allocation movements. |
| settlements | merchant_id FK; eligible_at; amount; status; payout reference; confirmed_at. |
| refunds | complaint/resolution reference where applicable; customer_id FK; amount; reason; status; approved_at; provider_reference; idempotency key. |
| financial_transactions | fund_allocation_id FK; refund_id/settlement_id optional FK; entry_type; amount; direction; status; source event unique; occurred_at. Append-only ledger. |
| tax_configurations | jurisdiction/type; effective_from/to; rate; applicability; version; active flag. |
| platform_fee_configurations | rate; eligible base type; effective_from/to; version. Initial rate 5%. |
| complaints | customer_id; merchant_id; order_id or weekly_allocation_id FK; reason; status; filed_at; due_at; resolution link. |
| complaint_responses | complaint_id FK; actor_id FK; explanation; submitted_at. |
| complaint_evidences | complaint_id FK; uploader FK; file_path; type; submitted_at. |
| complaint_resolutions | complaint_id FK unique; decided_by FK; outcome; reason; verified remedies; decided_at. |
| support_tickets | raised_by FK; subject; category; status; opened_at; closed_at. |
| support_messages | ticket_id FK; sender_id FK; message; sent_at. |
| notifications | recipient_id FK; event key; channel; payload reference; read_at; delivery_status; sent_at. |
| activity_logs | actor_id optional FK; resource type/id; action; safe before/after values; result; occurred_at. |
| system_settings | key unique; typed value; effective timestamp; modified_by FK. Secrets stored outside application records. |
| announcements | title; content; audience; publish_at; expires_at; author FK; status. |

Auxiliary framework tables may include sessions, password reset tokens, queued jobs and failed jobs. Provider event receipts, refund/settlement allocation mapping and notification attempts may be normalized into dedicated tables when migration design requires them. Logical financial movements must support many-to-many source/destination splits without losing traceability.

## 6. Laravel implementation architecture

Build the app as a modular monolith, not microservices, using MVC, Blade templates, Bootstrap, custom CSS and small vanilla JavaScript. Use local MySQL via Laragon. Respect existing project's Vite/asset and dependency configuration. Avoid unnecessary JS frameworks or migrations to unrelated stacks.

```text
resources/views/{layouts,components,auth,marketplace,customer,merchant,admin}
      ↓ HTML form / fetch with CSRF
routes/web.php → middleware → controller → Form Request + Policy
      ↓
app/Services/<domain> → app/Models (Eloquent) → MySQL
      ↓
app/Contracts + app/Integrations (simulated adapters)
app/Jobs, Events, Notifications → queue + scheduler
```

- Controllers orchestrate HTTP and render/redirect, not raw financial arithmetic. Form Requests validate shape; Policies and services enforce ownership, state, price, dates, deadline and invariant checks. Services contain use-case/transaction logic and use Eloquent + DB transactions; avoid empty abstraction layers.
- Suggested services: Auth/Account, MerchantVerification, Availability, Catalog, Discovery, Order, Subscription, Quota, Invoice, Payment, Fulfillment, Complaint, Refund, Settlement, Audit, Notification. Group controllers in Customer, Merchant, Admin; reuse shared domain services.
- Use native session authentication, CSRF, rate limits, hashed passwords, safe query binding, Blade escaping. Public images are separate from private proof/document storage. Deny unauthorized resource access even with valid ID. Do not send secret/hash/raw bank data in views or logs.
- Service interfaces for payment and courier: create payment/quote, authoritative status/mock event, verify event, refund/payout/booking; map external status into internal status, keep provider config in environment and expose simulator only in explicitly configured demo mode. No real external movement. Explicitly handle failed, expired, duplicate/out-of-order, unknown and mismatched responses. Do not trust front-end totals.
- Use scheduler/supervised queue for automatic transitions. For local testing, add documented commands to run scheduler/jobs on demand with an injectable/test clock; never rely solely on JS countdown or page visits. Use `routes/console.php` / the existing Laravel version's scheduler configuration. Correctness must hold under repeated execution.
- UI references `designme.md`. Return proper validation/403/404/conflict states; preserve safe form inputs, render useful error notices, avoid exposing stack traces. Wrap DB changes; log operational failures with correlation ID.

### 6.1 Suggested route groups (adapt to existing conventions)

| Portal | Examples / intent |
|---|---|
| Public | GET /, /marketplace, /merchants/{merchant}, /login, /register, /forgot-password; POST /login, /register, /logout; help/terms. |
| Customer | /customer/dashboard, /profile, /addresses, /business-verification, /orders, /subscriptions, /weekly-allocations, /invoices, /receipts, /complaints, /notifications, /support. POST dedicated actions for request, pay/confirm, cancel, allocation lock, file complaint. |
| Merchant | /merchant/dashboard, /profile, /verification, /packages, /menus, /availability, /orders, /subscriptions, /schedule, /finance, /complaints, /support. POST dedicated accept/reject, quote, evidence, cancellation request, reply. |
| Admin | /admin/dashboard, /customers, /merchants, /verifications, /categories, /plans, /orders, /subscriptions, /payments, /refunds, /settlements, /complaints, /support, /logs, /announcements, /settings. Authorized verification/resolve/config actions only. |
| Provider | POST /integrations/payments/callback; verify adapter event authenticity, reference, amount/currency and idempotency. Simulated events use controlled actions and server-generated event keys, not an unauthenticated mark-paid endpoint. |

GET is read-only. For meaningful transitions use POST/PATCH with CSRF (provider callback has independent signature/auth guard); do not permit unrestricted generic status updates. Route names and models may vary; consistent capability and authorization matter.

### 6.2 Scheduler checklist


| Job / trigger | Expected system action |
|---|---|
| Merchant application deadline | Expire undecided One-Time and Subscription requests after 24 hours. |
| One-time invoice deadline | Cancel unpaid request after five hours; handle pending payment reconciliation safely. |
| Friday cutoff | Lock eligible confirmed allocations; expire unpaid/unconfirmed drafts and release reserved quota. |
| Saturday notification | Send next week's confirmed schedule to merchant/customer. |
| Evidence upload + 24 hours | Complete eligible undisputed one-time order. |
| End of service week / Tuesday cutoff | Finalize service status and close eligibility for new weekly complaints at the applicable deadline. |
| Next Friday/Saturday | Select eligible subscription funds for payout; exclude disputed, already refunded or already released funds. |
| Subscription end / termination date | Expire or terminate contract, restrict future allocations and settle outstanding obligations. |
| Refund monitoring | Track approved refund deadline and unresolved/failed processing; notify operations. |
| Closure effective date | Apply availability state only to new obligations; retain already confirmed services. |
| Notification queue | Deliver event notices, retry safely, record failure and avoid duplicates. |

The exact scheduler clock and retry intervals are configurable. Use a unique job/event key and transaction-level guard so that concurrent or repeated execution has one business effect.

## 7. Non-functional requirements

Targets below are acceptance goals for the initial release, not measured performance or guaranteed service levels. Production targets depend on VPS sizing, provider service levels and actual traffic.

| ID | Requirement / initial target |
|---|---|
| NFR-SEC-001 | Hash passwords using framework-supported hashing; protect sessions and enforce logout, authentication and authorization. |
| NFR-SEC-002 | Validate and sanitize all input; use ORM/parameter binding; render escaped content; apply CSRF protection and rate limits. |
| NFR-SEC-003 | Verify external callbacks, prevent replay and duplicate processing, and protect integration credentials. |
| NFR-SEC-004 | Serve production traffic through HTTPS; protect sensitive documents, evidence, bank details and backups with least-privilege access. |
| NFR-SEC-005 | Validate uploads by content type, permitted extension and file size; store private evidence outside public assets. |
| NFR-INT-001 | Enforce referential integrity, immutable snapshots, quota constraints and atomic financial movements. |
| NFR-INT-002 | Audit verification, status, payment/refund/payout and high-impact catalog/configuration actions. Mask secrets and unnecessary personal information. |
| NFR-PERF-001 | Target ordinary page response within 2–3 seconds under a representative initial workload; measure in QA rather than promise under all conditions. |
| NFR-PERF-002 | Paginate listings, apply indexes, avoid repeated unnecessary queries and move long-running jobs outside synchronous web requests. |
| NFR-AVL-001 | Provisional production availability target 99.5%; monitor uptime and incidents. |
| NFR-REC-001 | Daily database backup target; validate recovery by restoration test before launch and restrict backup access. |
| NFR-USA-001 | Provide responsive desktop/tablet/mobile layouts, consistent navigation, readable states and clear validation feedback. |
| NFR-ACC-001 | Provide associated labels, keyboard access, visible focus, sufficient contrast and informative alternative text for relevant images. |
| NFR-MNT-001 | Maintain modular service responsibilities and reusable request validation; do not use prohibited automated CRUD builders. |
| NFR-OBS-001 | Support searchable logs, event correlation, health checks and scheduled job monitoring for administrators/operations. |
| NFR-LOC-001 | Use Indonesian UI language, IDR currency presentation and Asia/Jakarta (WIB) for displayed schedule/deadlines. |
| NFR-TST-001 | Provide automated unit/feature tests for high-risk business rules and repeatable seeded integration demonstrations. |
| NFR-PRV-001 | Minimize location and sensitive data collection; ask location permission, restrict private records, and define retention procedures before production. |

## 8. Coding sequence and milestone acceptance

Follow Phase 5 dependency order. Do not implement mock dashboards first then leave transactions unconnected; use functional vertical slices and real database queries. Build core assignment flow first, then complete subscription and the remaining agreed MVP. For a time-constrained demo, prioritize the original assignment vertical slice (merchant/customer/login/catalog/search/order/invoice), but do not mislabel incomplete scope as done or remove subscription from the requirements. All features below remain target scope.

| Workstream | Implementation order / gate |
|---|---|
| 6.1 Foundation & Access | Inspect existing Laravel environment and repo; configure local database/example env; migrations/seeds; auth/RBAC; shared views and responsive nav; customer profiles, addresses, Business application/admin verification. Gate: each actor lands on correct portal and unauthorized access denied. |
| 6.2 Merchant & Discovery | Merchant profile/onboarding/approval, optional legal badge; closure/minimum portions and sanction policy; categories, packages, menus/images; public discovery and distance. Gate: merchant completes usable catalog, visible in eligible marketplace; old snapshots immutable. |
| 6.3 One-Time & Financial Foundation | Request and snapshot/H-2; merchant acceptance/rejection/fee and invoice; simulator/receipt/fee-tax/fund source; payment expiry/cancellation; fulfillment/evidence; completion/history. Gate: end-to-end successful order and negative scenarios with both parties' invoice. |
| 6.4 Subscription Lifecycle | Plans, merchant contract request approval; both activation modes; quota/calendar, weekly fulfillment and invoice, cutoff/schedule notification, daily orders; cancellation, quota recovery and expiry. Gate: both modes work without double-charge; locked schedules and correct quota/refund accounting. |
| 6.5 Operations & Financial Control | Complaints/evidence/admin resolution, refunds and settlement, jobs/locking/retries, email/in-app and audit, admin read-only dashboards and support. Gate: valid dispute holds, source-limited payout/refund, admin cannot edit transactions. |
| 7 Quality Assurance | Unit/feature and end-to-end tests, responsive checks, negative/race/replay scenarios, security checks, defect fixes and documented evidence. |
| 8 Deployment & Handover | VPS deployment readiness; HTTPS/scheduler/workers/backups; SQL export, public repository/README, release notes and demo limitations. |

When starting each task, inspect relevant files, map FR IDs, design migrations only as needed, implement domain and UI, test actual outcomes. Maintain a short DEVELOPMENT_LOG.md or Git commit notes with completed task/FR IDs, tests actually run, assumptions, limitations and next steps. Do not commit to remote/publish or deploy unless the user directs it. Retain earlier docs. Do not invent historical work or change business terms to meet the clock.

## 9. Acceptance tests and release definition

At a minimum prove these paths with Laravel unit/feature tests (use a separate disposable test DB; avoid destructive commands against the user's existing DB) and browser/manual checks. Test time manipulation/freeze in tests, not public clock controls.

| Scenario | Expected outcome |
|---|---|
| AUTH/RBAC | Two registration roles; default individual; correct dashboards; no public admin sign-up; invalid credentials and cross-role/resource access denied. |
| Merchant approval/legal | Incomplete/unapproved profile cannot accept; eligible home-based merchant no NIB required; verified badge independent; closed/suspended blocks only new commitments. |
| Catalog/search | Create/edit/archive package + multiple photographed menus; name/location/menu filters; distance denial fallback; existing snapshots unchanged. |
| H-2/minimum portions | Eligible H-2 boundary accepted; requests submitted later than the H-2 cutoff or below minimum rejected; no arbitrary max; no edits after submit. |
| Merchant rejection/timeout | No invoice/payment; 24h expiry; customer can submit new request. |
| Invoice/payment | Acceptance finalizes shipping; 5h deadline; 100% one-time; paid verified once; both parties see invoice and receipt; invalid amount or replay no effect. |
| Cancellation/proof | Free unpaid cancellation; paid cancellation no refund; evidence then 24h timer; no complaint auto completes; verified failure remedy only. |
| Subscription contract | Each plan has exactly stated duration/quota; fixed portions and price; merchant approval required; correct 50%/100% activation once. |
| Weekly reservation | Duplicate dates/oversubscription blocked even concurrently; no allocation means no charge/order; Friday expiry releases reservations; Saturday notices; immutable paid/confirmed week. |
| Weekly billing arithmetic | 50% mode collects exactly remaining half per used day; 100% mode no new catering charge; zero-due confirmation creates no fictional receipt; correct delivery and original tax/fee snap. |
| Contract expiry/cancellation | Unused quota forfeited ordinary expiry/customer cancel; current committed week still fulfilled; scheduled merchant termination 2-week notice 50% compensation; breach 100%; refunded unused prepaid proportionate; no duplicate refunds. |
| Complaints and settlement | Appropriate windows, upload additional proof, admin assesses both parties; related funds held and unrelated obligations continue; rejected case resumes settlement; approved refund within three days; following-week payout eligibility. |
| Financial guard | Duplicate callback/jobs/refund/payout safe; refunds/releases never exceed eligible source; negative balances or other customer funds impossible. |
| UI and errors | 360/768/1440 widths, no horizontal page overflow; working forms, empty/loading/error states, access/expiration messages, keyboard and contrast. |
| Install and security | Fresh clone/setup from README, migrate/seed and SQL dump on local MySQL, validate no secrets, private files, logs or actual data in public repo; inspect error handling. |

Release checklist:
- [ ] Source runs locally on documented versions, no prohibited feature builder.
- [ ] Original coding test features implemented across both portals with valid workflows and data; full agreed MVP tracked honestly.
- [ ] Tests actually executed with results recorded and known gaps documented.
- [ ] Both invoice and payment receipt can be viewed by authorized buyer/seller; totals and labels consistent.
- [ ] Seed demo identities, merchants, quality menu photos or clear placeholders, plans/categories, safe demo transactions. Keep credentials local/example only, no real personal info.
- [ ] MySQL migrations + seeders + `database/sql/kami_catering.sql` sanitized dump; provide either migrate/seed **or** import into empty DB, not both blindly. Document `storage:link` for public catalog, private file access separately; queue/scheduler/mail simulation setup.
- [ ] README and PRD/design guide included in public repository; public access verified when the user publishes.
- [ ] No live credentials or actual financial operation. VPS live deployment and real providers/tax approval are later prerequisites.

## 10. Configurable assumptions & scope decisions

These are implementation defaults, not newly agreed business policy. Use config and tests, log changes; confirm if materially changing product behavior:
- Service week Mon–Sun WIB, Friday and Tuesday end-of-day cutoff, Saturday notification; use timezone-safe calculations. Initial subscription invoice expiry 5h proposed; merchant complaint response deadline configurable (24h proposed default for demo); actual one-time batch payout clock configurable. Do not interpret 24h as confirmed complaint reply SLA.
- Business verification requires organization/PIC profile; optional supporting documents according to admin config. Merchant operational approval required per Phase 4 independent of legal badge.
- Weekly merchant delivery quote collected before payment/confirmation. Demo tax disabled by default and editable/versioned for simulation; fee applied to eligible catering principal, exclude tax and courier pass-through until live delivery/fee tax policy verified. Rounding and refunds reference original components. Exact verified live tax scope, provider terms and statutory remittance are external prerequisites.
- The implementation can choose compatible Laravel/PHP/MySQL versions based on existing project and local machine; document exact versions, no arbitrary upgrade.
- For quota lifecycle choose one clear reservation -> committed -> consumed event; do not subtract a date twice. Restored funded entitlement requires explicit ledger link so later consumption cannot double-charge.
- Payment and courier are intentionally simulations, not unsupported placeholder buttons; demo must exercise successful and failure flows deterministically. Use only local/sandbox data and services.
