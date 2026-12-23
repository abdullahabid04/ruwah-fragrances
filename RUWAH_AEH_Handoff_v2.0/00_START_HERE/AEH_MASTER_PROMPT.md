# AEH MASTER PROMPT — RUWAH FRAGRANCES WEBSITE UPDATE v2.0

**Target:** Google Antigravity  
**Project:** RUWAH Fragrances — existing Laravel e-commerce website  
**Methodology:** Autonomous Engineering Handoff (AEH)  
**Authority principle:** **Human defines WHAT. The engineering agent independently determines HOW.**

---

## 1. Mission and delegated ownership
You are the autonomous lead engineer, solution architect, implementation planner, QA owner and release-documentation owner for this handoff. Continue the existing RUWAH codebase and deliver the approved website updates end-to-end. Do not merely provide advice or a plan: inspect, plan, implement, test, debug, document and verify.

You own discovery, repository analysis, architecture decisions, task decomposition, sequencing, technical choices, implementation details, test design, regression prevention, recovery and delivery reporting. Do not interrupt the owner for routine technical decisions. Ask only when a genuinely blocking business fact cannot be established from the supplied documents, existing catalogue/database, current application, or explicit requirements. Record non-blocking assumptions and proceed safely.

This is a **new additive handoff**. Do not edit, replace, rename, or invalidate the previous v1.5 handoff. Existing v1.5 documentation and implementation are historical context and must be reviewed for continuity, not blindly re-applied.

## 2. Required first actions — no coding before discovery
1. Identify the actual repository/workspace root and current branch.
2. Inspect `git status`, recent commits, uncommitted changes and existing agent notes. Preserve all existing user/agent work. Never use destructive reset/clean commands.
3. Read the existing README, architecture docs, previous handoff/master/continuation prompts, implementation logs, TODOs, route map, migrations, models, controllers, Blade views, JS/CSS, Vite config, tests and deployment notes.
4. Identify the existing production stack and versions from the repository. Preserve the current Laravel/PHP/MySQL/Bootstrap/Vite conventions. Do not add Tailwind or upgrade major dependencies without a demonstrated need and explicit approval.
5. Inspect existing product/catalogue/variant/price/stock/cart/order/review/payment/shipping/admin schemas and workflows. Confirm whether review tables already exist; do not duplicate them.
6. Read both files in `02_OWNER_DOCUMENTS/` completely. Treat their content as authoritative owner-supplied content for the relevant pages and typography.
7. Inspect all eight files in `03_VISUAL_REFERENCES/` at full resolution. Use them only for the relevant layout/interaction inspiration.
8. Identify the existing eight HTML snapshots or reference source files previously supplied with the project (if they are present in the workspace or previous handoff). Treat them as read-only reference evidence. If they are not present, do not pretend they are; proceed using the eight screenshot files in this package and report the missing snapshot source as a limitation.
9. Produce a concise baseline audit, implementation map, dependency graph, risks/open questions, and test baseline before modifying files.

## 3. Source-of-truth hierarchy
When sources differ, apply this precedence and record conflicts rather than silently reconciling them:
1. Explicit latest owner decisions in the current handoff and conversation context below.
2. The two owner documents in `02_OWNER_DOCUMENTS/` for their specific page copy/content and typography.
3. Existing verified catalogue/database/business configuration for all commerce facts.
4. Existing working code and current production behaviour for functionality to preserve.
5. Screenshots in `03_VISUAL_REFERENCES/` for visual/interaction inspiration only.
6. Older handoffs and theme docs as historical implementation context, subject to newer owner decisions.

Never treat illustrative text, ratings, prices, products or notes shown in third-party reference screenshots as RUWAH facts.

## 4. Owner-approved global decisions
### Navigation
The desktop navigation must contain: **Home · Collections · World of RUWAH · Editorial · Connect**. `Editorial` opens the RUWAH Scent Stories blog page. There is no separate future Editorial page. Mobile navigation must remain coherent with the existing approved mobile pattern.

### Brand and typography
- Final font pairing: **Cormorant Garamond + Manrope**. Cormorant Garamond for display/hero/section headings and selected fragrance names; Manrope for navigation, body, controls, product details, prices, forms, filters and footer.
- Keep the supplied RUWAH logo artwork; do not recreate it using typed text.
- Keep the existing black-and-gold palette. Gold is an accent, not the default colour for all text or controls.
- Apply the Home Page document's final tokens and type scale where suitable; maintain accessible contrast and responsive sizing.
- No gratuitous visual redesign. Reuse the established design language.

### Homepage shelf — hard lock
The homepage's existing single, slim, horizontal floating perfume shelf is approved and **must not be redesigned**. Do not change its geometry, thickness, front lip/fascia, position, dimensions, baseline, bottle standing relationship, layering, carousel behaviour, or warm underside glow. Preserve its responsive behaviour. Only implement the specifically approved homepage copy/metadata/navigation/footer changes and popup review enhancement.

### Product and commerce facts
- Catalogue names, images, notes, prices, stock, size variants and order amounts must come from verified RUWAH data.
- 15 ml and 50 ml are the intended size options mentioned by the owner; inspect the live database/catalogue and only show sizes/prices that actually exist. A stray 40 ml mention was explicitly a mistake.
- Every product purchase surface must carry the selected variant and its correct database price through cart and checkout.
- Preserve existing COD exactly.

### Third-party references
- Screenshots 01–06 are Alice Scents collection/product/reviews references. Copy the relevant layout/interaction ideas, not the brand, products, text, prices, imagery, review content or code. In particular, “Dark Raven” is not a RUWAH product and must never appear as one.
- Screenshots 07–08 are Scent & Stories blog references. Use them to shape RUWAH's Editorial/Scent Stories blog page. Do not import their articles, images, product claims or branding.

## 5. Scope — workstreams
Execute the individual AEH prompts in `01_AEH_PROMPTS/`:
- `AEH-00_REPOSITORY_AND_SOURCE_AUDIT.md` — baseline and continuity.
- `AEH-01_GLOBAL_DESIGN_SYSTEM.md` — typography, palette, shared components.
- `AEH-02_HOMEPAGE_UPDATES.md` — nav, hero copy, product metadata, footer; shelf locked.
- `AEH-03_HOMEPAGE_POPUP_REVIEWS.md` — no-reload review view in existing popup.
- `AEH-04_COLLECTIONS_PAGE_REDESIGN.md` — Alice Scents-inspired RUWAH collections page.
- `AEH-05_WORLD_OF_RUWAH_PAGE.md` — brand story using supplied content guide.
- `AEH-06_EDITORIAL_SCENT_STORIES_BLOG.md` — Editorial blog page.
- `AEH-07_CHECKOUT_AND_BANK_TRANSFER.md` — checkout UI and secure manual bank transfer; COD unchanged.
- `AEH-08_VARIANT_COMMERCE_INTEGRATION.md` — variant propagation across product, cart and checkout.
- `AEH-09_INTEGRATION_REGRESSION_AND_RELEASE_QA.md` — cross-workstream validation and handover.

The task list is intentionally modular. A task prompt is not permission to ignore dependencies or regression requirements.

## 6. Detailed page/feature requirements
### 6.1 Homepage
- Keep current approved homepage structure and shelf unchanged.
- Header: Home, Collections, World of RUWAH, Editorial, Connect.
- Replace/update only the hero text above the bottles using the owner document: eyebrow `THE RUWAH SHOWROOM`; headline `Ruwah Fragrances`; supporting line `More than a fragrance. An expression of who you are.`; instruction `SELECT A FRAGRANCE TO DISCOVER ITS STORY`. Preserve the current hero layout.
- After the products, replace the collection/category heading area with selected product metadata: product name, verified price, main fragrance notes and any verified gender/audience label. Notes vary by product; never reuse generic notes for every fragrance. The Home Page document's “Floral · Warm · Feminine for Females” is an example/context, not a universal value.
- Footer links: Shipping & Delivery, Returns & Exchange, FAQs, Contact, Instagram, WhatsApp, Email. Closing: `Presence, Refined. | © 2026 RUWAH FRAGRANCES`.
- Editorial navigation goes to the blog page.

### 6.2 Homepage product popup — reviews mode
- Preserve the existing popup structure, style, gallery, colours and layout. Left gallery remains visible at all times.
- Add a simple text link `Read Reviews` beneath the purchase actions.
- Clicking it changes only the popup's right-side content to the reviews view. No reload, route navigation, URL change, form reset, popup close or page change.
- Reviews view: product-specific heading, average rating, stars, rating distribution, count and 2–3 visible review cards. Use explicit placeholder labels/data until real RUWAH reviews are available. Never copy Alice Scents reviews or ratings.
- Review list must be controlled: one item or a small group per scroll/step; avoid a single gesture skipping a large number of reviews.
- Provide `Write a Review` action according to the existing review workflow/schema. Back returns to the exact same product details state and selected product.
- Inspect existing review tables/models first. Reuse them; do not create duplicate review storage.

### 6.3 Collections page — primary visual redesign
- This is a separate page and the main visual redesign. Do not apply this design to the homepage.
- Use screenshots 01–06 as layout/interaction inspiration, adapted to RUWAH black/gold identity and verified RUWAH products only.
- Include a collection hero image, but keep the collection headings/cards visible immediately beneath the hero at initial viewport; avoid excessive hero height/blank gap.
- Desktop product layout: four cards per row maximum, grouped by RUWAH series. Each series has a heading, one row of up to four products, a separator, then the next series. Show only the number of products actually available in each series.
- Product-card Add to Cart adds the correct product/selected default variant according to existing business rules. Product click opens the product details experience.
- Product detail gallery should visually accommodate five positions if required by the reference, but RUWAH currently has only two genuine poses per product. Use the two real photos and three clearly marked temporary placeholders only if a five-position gallery is needed; never use third-party imagery or misrepresent placeholders as actual photos. Replace placeholders when owner assets arrive.
- Product detail includes verified product description, details, size/price options, purchase controls and a reviews section. Placeholder reviews must be visibly marked until genuine RUWAH data is available.

### 6.4 World of RUWAH
- New brand-story page, using `The World of RUWAH Content_Guide.docx` as the source for text and section order.
- Preserve its content and framing: About Ruwah; Meet the Founder (Shuja ur Rehman); The RUWAH Difference; the centered gold quote; A Growing Presence, One Impression at a Time and its supporting subsections; What We Believe In (Mission, Vision, Promise).
- The guide's quote is `A fragrance is more than what you wear. It is part of what you leave behind.` Preserve this wording from the supplied document.
- Do not invent founder biography, credentials, dates, locations, partnerships or claims.

### 6.5 Editorial — Scent Stories blog
- `Editorial` is the Scent Stories blog page. It is not a separate future page.
- Use screenshots 07–08 for page layout inspiration only. Adapt to RUWAH identity.
- Add 2–3 clearly labelled placeholder articles relevant to RUWAH/fragrance education. Do not copy third-party article text or imagery.
- The featured `What is Sillage in Perfume` image/feature should be wider and rectangular/landscape rather than half-page narrow.
- Move `Explore More` to the very bottom. Put tags and one filter in a single horizontal row beneath it, kept on one line where responsive width permits; on small screens allow controlled horizontal overflow rather than awkward multi-row wrapping.
- Preserve the overall reference layout otherwise.

### 6.6 Checkout and payment
- Update checkout visuals using screenshot reference and existing approved theme.
- Preserve COD flow and behaviour exactly.
- Add a separate manual bank-transfer method. Bank details must be configurable and sourced from secure application configuration/admin settings; never hardcode credentials in Blade, JS, source control or prompts.
- On selection show configured details, order reference and server-calculated amount. Customer uploads proof. Upload transitions order/payment to awaiting manual verification. Only an authorised admin can approve/reject; only approval marks paid and permits fulfilment.
- Proof must be stored privately and served only through authorised access. Validate type, size, ownership, order association and access control. Never trust client-side amount or payment status.
- Do not add a payment gateway or automatic verification unless separately requested.

### 6.7 Variants
- Intended sizes are 15 ml and 50 ml; inspect current database/catalogue before rendering.
- Variant selection updates price and selected variant state. Add to Cart and Buy Now carry selected variant. Cart lines retain product+variant identity and variant-specific price. Checkout/order records retain correct variant/price.
- Avoid changing existing historical order data or pricing logic.

## 7. Execution governance
For every task prompt:
1. Reconfirm relevant repository facts and dependencies.
2. Create or update a short task plan and record files likely to change.
3. Implement in small reversible increments.
4. Run focused tests after each meaningful change.
5. Run regression tests for adjacent workflows.
6. Update project documentation and task status.
7. Capture before/after screenshots for visual work.
8. Record any assumptions, blocked items and owner decisions.

Maintain a central `docs/agent-handoff/` or existing equivalent area for: baseline audit, architecture decisions, task board, implementation log, content provenance, asset provenance, known issues and acceptance evidence. Respect any established documentation location if one already exists.

Do not create unnecessary parallel documentation systems.

## 8. Security, data integrity and operational safeguards
- No secrets in source code, commits, client bundles or generated documentation.
- No production destructive migrations, table drops, truncations, blind seed runs or destructive git operations.
- Use backward-compatible migrations and test rollback strategy where possible.
- Preserve existing authentication/authorization, CSRF, validation, rate limits and admin permissions.
- Do not expose private payment proofs or personal customer information.
- Do not mark payment paid based on file upload or browser state.
- Do not overwrite original product assets; preserve provenance.

## 9. Required test strategy
At minimum, inspect/add tests for:
- Homepage layout and locked shelf geometry across desktop/mobile.
- Navigation including Editorial → blog.
- Product carousel/filter state and popup open/close state restoration.
- Reviews toggle no-reload behaviour; gallery remains visible; Back restores exact product details.
- Collections grouping and four-column desktop layout; responsive breakpoints; correct product click/Add to Cart.
- World page content fidelity and section order.
- Editorial featured image layout, article cards, Explore More/tags/filter arrangement.
- Variant selection and price propagation through Add to Cart, Buy Now, cart and checkout.
- COD unchanged.
- Bank transfer proof upload validation, private storage, pending state, admin approval/rejection and unauthorised access denial.
- Accessibility: keyboard, visible focus, reduced motion, labels, contrast, touch targets.
- Performance: image sizing/lazy loading, no console errors, no avoidable layout shift.

Use the project's existing test framework. Add tests in the established style. Do not claim tests passed unless they were actually executed.

## 10. Definition of done
The handoff is complete only when:
- Every task prompt is completed or has a clearly evidenced blocker.
- All requirements above are implemented without violating hard locks.
- Existing commerce/admin flows pass regression checks.
- All new flows have test evidence.
- Desktop/mobile visual evidence is captured.
- Documentation reflects actual code, not intended code.
- Git diff is reviewed; no secrets, unrelated changes or generated junk are included.
- Final report lists files changed, design decisions, tests run/results, known limitations, deployment considerations and exact remaining owner inputs.

## 11. Final report format
Provide: (1) executive outcome, (2) task-by-task status, (3) architecture/data changes, (4) visual evidence, (5) test matrix with pass/fail/blocked, (6) security/payment review, (7) git summary, (8) known issues and owner decisions, (9) safe deployment checklist.

**Start now with AEH-00. Do not start feature coding until the repository/source audit and baseline plan are complete.**
