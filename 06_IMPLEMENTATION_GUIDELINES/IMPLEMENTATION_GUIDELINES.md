# RUWAH Fragrances — Implementation Guidelines

## 1. Purpose

**Mandatory companion specifications:** `STRICT_SHOWROOM_UX_RULES.md` and `UI_UX_DESIGN_GUIDELINES.md` contain the owner-approved single floating shelf layout, one-carousel interactions, desktop/mobile navigation, transparent glass overlay and acceptance tests. Read them before implementation; where generic guidance in this file is looser, the strict rules govern.
Build a polished, responsive ecommerce experience for RUWAH Fragrances, using the supplied requirements, provisional theme book, approved mockups and (when supplied) original website source as evidence/reference. Do not blindly copy the existing WordPress implementation.

## 2. Source-of-truth hierarchy
When materials conflict, apply this order:
1. Explicitly approved decisions in `00_START_HERE/README_FIRST.md` and later direct owner feedback.
2. SRS/SDD and project requirements document.
3. Latest approved single-shelf UI boards in `03_UI_MOCKUPS/01_APPROVED_SINGLE_SHELF_DESIGN/`.
4. Current theme book in `02_DESIGN_SYSTEM/RUWAH_THEME_BOOK_v1.5.md` (visual direction approved; exact brand tokens remain provisional pending official asset/CSS verification).
5. Earlier exploratory mockups for secondary ideas only.
6. Original website source for existing content, product facts, assets, routes, SEO metadata, commerce behaviour and platform clues—not for the new design direction.
7. Coding agent assumptions. Assumptions are last resort and must be recorded.

If two high-priority sources conflict or a business-critical fact is unknown, do not silently invent an answer. Record it in `OPEN_QUESTIONS.md` and use a clearly labelled placeholder in development only.

## 3. What to extract from the original website source
The owner has supplied eight HTML page snapshots in `04_REFERENCE_WEBSITE_SOURCE/HTML_PAGE_SNAPSHOTS/`. Read `SOURCE_AUDIT.md`, then inspect each snapshot read-only first. Build an inventory of:
- All page URLs, page titles, navigation labels and page hierarchy.
- Product names, descriptions, SKUs, variant sizes, prices, stock/availability, categories and image associations.
- Brand logo, favicon, product photography, banners, icons, fonts and other reusable brand assets.
- Contact details, policies, shipping/returns information, social links and footer content.
- Existing ecommerce features and user flows (cart, checkout, payment methods, shipping, account, order confirmation).
- SEO titles/descriptions, canonical URLs, structured data and redirects where available.
- WordPress/WooCommerce plugins or theme clues only insofar as they help understand current behaviour or data migration.

Do not treat minified front-end bundles, generated CSS classes, plugin internals or WordPress templates as a design specification. Do not copy vulnerabilities, unnecessary dependencies, tracking scripts or insecure configuration. Never copy secrets, API keys, credentials, session cookies or personal customer data into the new repository.

The downloaded browser/Inspect source may be incomplete: it may omit server-rendered data, private admin settings, checkout/payment configuration, dynamic API responses, original media files, or backend logic. Report coverage gaps instead of assuming the export is a complete WordPress backup.

## 4. Owner-confirmed technology stack

The required backend/data stack is **PHP + Laravel + MySQL**. The selected CSS framework is **Bootstrap 5.3**. Read `00_START_HERE/TECH_STACK_DECISION.md` for the complete decision and rationale.

- Use Laravel and MySQL for backend logic and persistence. Use Blade as the default presentation layer.
- Use Bootstrap 5.3 for responsive layout, navigation, forms and common UI primitives.
- Use scoped custom CSS and lightweight JavaScript for the single floating shelf, one horizontal product carousel, bottle focus/depth animation and translucent glass overlay.
- Do not add Tailwind alongside Bootstrap. Do not replace PHP/Laravel/MySQL with another stack.
- First inspect exact installed versions and current architecture. Preserve an existing working Laravel application and its conventions. If the repository is empty, choose supported versions and document them.
- Do not introduce React/Vue/Inertia/Livewire solely for visual effects; only use an existing frontend architecture where there is a documented reason.
- Keep pricing, stock, cart totals, order validation and checkout decisions on the Laravel server. MySQL remains the relational source of truth unless repository evidence proves an existing approved commerce integration.

### Why Bootstrap 5.3
Bootstrap is selected because it matches the owner's preference and offers a stable, familiar foundation for a Laravel/Blade application. The immersive shelf is highly bespoke, so its defining visuals should be implemented with custom CSS/JS rather than forcing them into stock Bootstrap components. This gives the project Bootstrap's maintainability without compromising the approved design.

## 5. Visual direction
- Single illuminated floating shelf; brushed champagne-gold/bronze finish, warm underside glow, dark espresso/obsidian showroom background.
- Luxury editorial typography: refined serif display headings paired with a highly legible sans-serif for controls and body copy.
- Use the theme book's candidate palette as a starting point, not immutable brand truth. Candidate tokens: Obsidian `#111111`, Charcoal `#1C1B1A`, Warm Graphite `#34312E`, Champagne Gold `#C6A36A`, Antique Brass `#927447`, Ivory `#F4F0E8`, Soft Taupe `#B8AEA0`, White `#FFFFFF`.
- Keep contrast and legibility ahead of decorative effects. Gold should be an accent, not the main body-text colour.
- Avoid a generic black-and-gold template; preserve the single floating shelf and restrained warm boutique lighting as the recognisable visual signature.

## 6. Showroom layout and interaction

The final owner-approved decision is a single floating shelf showroom: the normal homepage is viewport-fitted with no document-level vertical scroll. The compact desktop footer and mobile fixed bottom navigation remain visible. See `STRICT_SHOWROOM_UX_RULES.md` for exact behaviour.
- Desktop main experience is a full-screen showroom. Avoid ordinary page scrolling in the principal showroom viewport where feasible; account for smaller screens, accessibility zoom, browser chrome and content overflow gracefully.
- One horizontal floating shelf with a single data-driven product carousel. Do not render stacked shelves or a multi-shelf cabinet. Use verified catalogue products only; do not invent products to fill the carousel.
- One horizontal product carousel is attached to the single shelf; touch swipe, drag, arrows and keyboard all update the same state. Provide visible but discreet navigation affordances and keyboard support.
- Active bottle is visually prominent: larger scale, front-facing, brighter shelf focus; adjacent bottles are slightly smaller/receded. Avoid excessive perspective that makes labels unreadable.
- Product selection opens the glass overlay without navigating away from the showroom. Closing it restores the previous filter, selected product and carousel state.
- Add-to-cart should not unexpectedly close the overlay unless the chosen UX explicitly indicates that behaviour. Show clear cart feedback.

## 7. Glass overlay specification
The approved interaction is a translucent overlay, not a fully opaque replacement page. This is a mandatory in-place layer over the existing showroom; do not navigate away or unmount the shelf.
- Keep the single shelf/showroom rendered behind the product details.
- Apply a dark scrim to reduce visual competition; blur the background layer only (never blur the text inside the overlay).
- Starting implementation range: `backdrop-filter: blur(8px–12px)` and a dark translucent panel around 80–88% opacity. Tune visually on actual displays; these are starting values, not hard requirements.
- Use a subtle champagne-gold border, restrained shadow/highlight and 16–22px corner radius where appropriate.
- Desktop: large cinematic bottle visual on the left, product information and purchase controls on the right, within a floating glass panel. Keep close/favourite/share controls discoverable.
- Mobile: near-full-screen glass panel or bottom-sheet-like immersive layer with internal scrolling if necessary. Ensure close/back control and purchase action remain reachable.
- Implement with progressive enhancement: if `backdrop-filter` is unsupported, use a more opaque fallback panel with adequate contrast.
- Do not lower opacity on the entire panel element; use a translucent background colour so text, icons and product image remain crisp.

Example CSS starting point (adapt to the actual stack):
```css
.showroom-backdrop.is-dimmed {
  filter: blur(10px);
  transform: scale(1.015);
}
.product-glass-panel {
  background: rgba(24, 19, 15, 0.84);
  border: 1px solid rgba(198, 163, 106, 0.58);
  border-radius: 20px;
  box-shadow: 0 24px 80px rgba(0, 0, 0, 0.48);
  backdrop-filter: blur(14px) saturate(115%);
  -webkit-backdrop-filter: blur(14px) saturate(115%);
}
```
Prefer `backdrop-filter` on the panel to blur what is behind it. If separately blurring the full showroom layer, avoid double blur and preserve the panel's crisp foreground.

## 8. Motion and accessibility
- Overlay open/close: approximately 300–450ms, with opacity + subtle translate/scale; keep motion smooth and restrained.
- Bottle focus: short scale/depth transition; no distracting continuous animation.
- Respect `prefers-reduced-motion` and provide a reduced-motion path.
- All interactive controls must have accessible names, keyboard focus states and sensible tab order.
- Use semantic buttons/links, proper heading hierarchy, labels for size/quantity controls and meaningful alt text.
- Do not rely on colour alone to indicate selected bottle, size or active category.
- Maintain WCAG-conscious text contrast, including on translucent surfaces.

## 9. Ecommerce and data rules
Preserve or implement real commerce capability: product catalogue, variants/sizes, price, stock, cart, checkout, payment, shipping, order confirmation and order administration/analytics as scoped by the SRS and existing business setup.
- Use a single canonical product/variant data model. A selected size must resolve to the correct variant, price, SKU and stock.
- Price must come from trusted product data, never from the mockup image or hardcoded display filler.
- Validate stock and price on the server at cart/checkout time.
- Keep payment secrets and credentials server-side; never commit them.
- Do not claim a payment gateway, shipping provider or checkout integration is configured until verified.
- Preserve the existing Laravel commerce backend and its established services/data model. Do not migrate to WordPress/WooCommerce or another commerce platform based only on the reference HTML snapshots.
- Never invent fragrance notes, concentration, longevity, ingredients, safety statements, gender/occasion claims or promotional copy. Mark missing fields for owner review.

## 10. Architecture and repository discovery
Before coding:
1. Inspect the repository structure, package manifests, framework versions, existing conventions, environment examples and test commands.
2. Identify the Laravel application structure, exact PHP/Laravel/MySQL versions, Blade usage, Bootstrap 5.3 status, Vite/build pipeline and existing commerce integration. The owner-confirmed target stack is PHP + Laravel + MySQL with Bootstrap 5.3; do not replace it.
3. Document current architecture and proposed changes.
4. Reuse existing stable patterns where sensible; avoid rewriting unrelated systems.
5. Keep secrets out of source control and provide `.env.example` with placeholders only.
6. Do not assume a hosting provider. PHP + Laravel + MySQL and Bootstrap 5.3 are explicit owner/implementation decisions; exact versions and deployment details must be verified from repository evidence.

If the target repository is empty, propose a minimal maintainable architecture and state the assumptions before building the full application. Keep business logic, presentation and data access reasonably separated.

## 11. Performance and responsive behaviour
- Optimise product images; use modern formats where supported, responsive sizes and lazy loading below the fold.
- Preload only genuinely critical hero assets; avoid loading every product image at full resolution immediately.
- Avoid expensive full-screen blur on low-powered mobile devices; reduce blur radius or disable heavy effects on constrained devices while preserving the translucent appearance.
- Prevent layout shift by reserving image dimensions.
- Test at common desktop, tablet and mobile widths, including narrow phones and landscape orientation.
- Do not let the shelf become a static background image that prevents real bottle interaction. The bottles must be separate, data-driven interactive product items layered above the shelf asset.

## 12. SEO, analytics and content
- Maintain meaningful product URLs and metadata even if the showroom opens details in-place. Support direct links/deep links to a product where architecture permits.
- Ensure product pages or structured product data remain indexable as appropriate to the chosen platform.
- Preserve relevant existing URLs or define redirects when routes change.
- Track meaningful events such as showroom_view, carousel_change, product_open, variant_select, add_to_cart, begin_checkout and purchase, subject to privacy/consent requirements and the SRS.
- Avoid duplicating analytics tags found in copied source. Reconfigure intentionally.

## 13. Required coding-agent outputs
The agent must maintain:
- `docs/REVERSE_ENGINEERING_INVENTORY.md` — source website findings and confidence levels.
- `docs/ARCHITECTURE_DECISIONS.md` — selected architecture, integrations and rationale.
- `docs/OPEN_QUESTIONS.md` — unknowns and owner decisions required.
- `docs/IMPLEMENTATION_LOG.md` — completed work, changed files, commands and tests.
- `docs/CONTENT_VERIFICATION.md` — every product/content fact and whether it is verified.

## 14. Definition of done
- Main showroom reflects one floating shelf and one horizontal carousel where product inventory supports it.
- Product selection opens a translucent overlay; the showroom remains visibly present and softly blurred/dimmed behind it.
- Closing the overlay restores the exact previous showroom state.
- Product variants, prices, quantity and cart actions use real data.
- Checkout path works end-to-end in the configured test environment; payment is not falsely represented as live if not configured.
- Responsive desktop/mobile flows are usable, accessible and performant.
- No mockup-only price, fragrance claim or product name is presented as verified fact.
- Automated tests/build/lint checks pass, and manual QA evidence is documented.


## 15. Supplied HTML source snapshots — additional requirements
The package includes eight browser/Inspect HTML snapshots: Home, Cult Series, Discovery Set, Signature Series, Vintage Series, Wild Series, The World of Ruwah and Connect. See `04_REFERENCE_WEBSITE_SOURCE/SOURCE_AUDIT.md` for observed source-derived facts and limitations.

Snapshot-visible product records/prices:
- AURA — PKR 3,800 (Wild Series)
- FORGE — PKR 3,800 (Vintage Series)
- IGNITE — PKR 4,800 (Signature Series)
- PRIME — PKR 4,800 (Vintage Series)
- VOGUE — PKR 4,800 (Wild Series)
- Discovery Set — PKR 1,600
- Curated Set — PKR 6,000

These values are historical/captured page observations only. Before loading into production data, verify names, prices, status, stock, variants and active offers with the business owner or live commerce backend. The homepage contains promotional wording that appears inconsistent for the Discovery Set; flag it for confirmation.

The supplied HTML files reference remote image URLs but do not guarantee local media files are included. Inventory image URLs, inspect accessibility and obtain owner authorization before copying. Prefer high-resolution original product assets. Do not hotlink or depend on remote thumbnail URLs in the final production build unless explicitly approved.

The source snapshots show page-level navigation and front-end WooCommerce-like add-to-cart links, but do not establish payment provider, shipping rules, full cart/checkout implementation, inventory source, authentication, or backend architecture. Treat these as open integration questions.

Do not execute scripts, install plugins, copy the old theme, or import WordPress markup wholesale. Extract content and evidence; rebuild the UI according to the approved new showroom design.


## 16. Generated shelf references and original product image extraction
The current isolated floating shelf asset is provided in `03_UI_MOCKUPS/00_SINGLE_SHELF_ASSETS/`; read `SHELF_ASSET_MANIFEST.md`. The latest single-shelf design boards are in `03_UI_MOCKUPS/01_APPROVED_SINGLE_SHELF_DESIGN/`. Older multi-shelf cabinet concepts are historical only and must not be implemented.

The coding agent must parse the eight supplied HTML snapshots for product media URLs (`img src`, `srcset`, lazy-load attributes, `<picture><source>`, CSS background images and product links). Download suitable source-linked product images when publicly accessible and permitted. Store locally, preserve sensible filenames, record original URLs and map each image to its product/category. Do not hotlink in production without explicit approval. If a media URL is unavailable, record it as a gap and use a clearly labelled development placeholder; do not invent product photography or use a generated shelf bottle as the product image.

## 17. Strict single-page showroom behaviour
Follow `STRICT_SHOWROOM_UX_RULES.md` as the authoritative specification for body-scroll locking, persistent header/footer, single-shelf carousel, overlay state retention, mobile reflow and interaction acceptance. The no-scroll rule applies to the normal showroom shell; an overlay or checkout form may scroll internally when required for accessible completion.


---

# v1.4 — Single Shelf UI Revision (authoritative)

This resource-set revision changes the visual design from a multi-shelf cabinet to **one single floating horizontal shelf**. The underlying functional scope remains unchanged: carousel navigation, bottle focus/rotation, product overlay, collection filters, cart, checkout, payment/shipping, order management, analytics, security, SEO and QA remain required.

## Current design references
- Read `00_START_HERE/PROJECT_DECISIONS.md` first.
- Read `06_IMPLEMENTATION_GUIDELINES/STRICT_SHOWROOM_UX_RULES.md` as the binding interaction specification.
- Read `06_IMPLEMENTATION_GUIDELINES/UI_UX_DESIGN_GUIDELINES.md` for screen composition and visual hierarchy.
- Read `02_DESIGN_SYSTEM/RUWAH_THEME_BOOK_v1.5.md` for palette, typography, shelf, overlay and responsive rules.
- Inspect all current boards in `03_UI_MOCKUPS/01_APPROVED_SINGLE_SHELF_DESIGN/`.
- Inspect `03_UI_MOCKUPS/00_SINGLE_SHELF_ASSETS/SHELF_ASSET_MANIFEST.md` and the isolated shelf render.
- Inspect `03_UI_MOCKUPS/02_UI_ASSET_REFERENCES/ASSET_INDEX.md`; asset boards are collages, not final production components.
- Do not implement anything from `02_PREVIOUS_EXPLORATIONS/` that conflicts with the single-shelf decision.

## Single shelf implementation rules
- Render exactly one floating shelf. Never render a multi-shelf cabinet, five-shelf rack, stacked shelves or separate shelf per collection.
- Attach one reusable carousel controller to this shelf. Use the existing one-position sliding behaviour, click-versus-drag threshold, arrows, touch, keyboard and state restoration.
- The centre/active bottle is larger and forward; adjacent products are smaller/recessed. Desktop hover and keyboard focus preview the front-facing bottle orientation.
- Collection filters are All Collections (default), Discovery Series, Cult Series, Wild Series and Signature Series. They filter the same shelf in place.
- Desktop filters default to a horizontal row below the shelf. Mobile filters are compact chips or a selector.
- Mobile uses fixed bottom navigation Option A (Home, Collections, World, Connect). Desktop uses a compact footer. Both reserve layout space and remain visible.
- Product click opens the approved transparent glass detail overlay. The background shelf remains visible, blurred and dimmed. The overlay foreground remains crisp.
- The normal showroom is viewport-fitted and body-scroll-locked; detail/cart/checkout can scroll internally where needed.

## Preserve existing application and commerce behaviour
Do not rewrite the backend because of this design change. Retain PHP + Laravel + MySQL, Bootstrap 5.3, existing Blade/Vite conventions, product and variant data, pricing, stock, cart, checkout, payment, shipping, orders, admin, analytics and all established integrations. Inspect the repository before modifying dependencies or architecture.

## Product media and asset sourcing
Use real perfume images extracted from the eight supplied HTML snapshots or owner-approved media. Keep bottle images separate from the shelf asset. Record source URL, local path, product mapping, dimensions and permission status in `docs/ASSET_SOURCE_INVENTORY.md`. Never use AI-generated mockup bottle labels or product copy as factual product content.

## v1.5 — Current scope and non-regression rules
### Cross-agent takeover
Before code edits, read `00_START_HERE/AGENT_CONTINUITY_PROTOCOL.md`. The project may have been edited by OpenCode, Qoder or another agent. Inspect their handoff notes if present, Git status/diffs, current code, tests and implementation logs. The resource set may be extracted directly into the Laravel project root. The repository is authoritative; preserve working changes and continue from verified state.

### Product media
Use `08_PRODUCT_ASSETS/PRODUCT_ASSET_MAPPING.md`. Bottle-only product images are shelf packshots. Matching bottle-with-box images are secondary detail-gallery media. Keep original JPEGs. Transparent PNGs are automated draft cut-outs; visually inspect and refine before production. Use stable product IDs/SKUs. Do not guess the three attar product names or invent product content.

### Matte-black styling
Use matte near-black background (`#090909` starting point). Use subtle neutral-grey oval/radial bottle halos, not strong amber bottle spotlights. Keep the existing gold/champagne accents and warm gold shelf underside glow.

### Shelf lock
The corrected slim floating shelf is approved. Do not modify its geometry, dimensions, thickness, fascia, position, z-index, base alignment, responsive sizing or glow. Do not touch the carousel, arrows, drag/swipe, hover/focus, product overlay, filters, header, footer or mobile navigation for this task. Adjust image fit/alignment only.

### Manual bank transfer
Preserve COD unchanged. Add manual Bank Transfer using the existing checkout/order system. Require receipt screenshot upload to private storage, order-linked access control and manual admin verification. Upload does not equal payment. Do not fulfil until verified. Keep bank details configurable and out of public templates/source. Follow `09_PAYMENT_SETUP/MANUAL_BANK_TRANSFER_PAYMENT_FLOW.md`. This is the only requested additive backend flow; avoid broad backend refactors.
