# RUWAH Fragrances — Project Definition, SRS & SDD v1.5

RUWAH

PRESENCE REDEFINED

Single Floating Shelf Fragrance E-Commerce Showroom — Project Definition, SRS & SDD

Resource revision · Version 1.4 · 13 November 2026 (original project baseline v0.1 retained for provenance)

# Document control

| Field | Value |
| --- | --- |
| Project | RUWAH Fragrances Website Upgrade |
| Document set | Project charter, discovery, BRD, SRS, UX/UI specification, SDD, data/API design, QA and operations |
| Version | v1.4 — UI/UX revision; original project baseline v0.1 retained; business/backend scope unchanged |
| Status | Single-shelf visual direction owner-approved; commercial and integration details remain subject to verification |
| Source website | https://ruwahfragrances.com/ |
| Prepared for | RUWAH Fragrances business stakeholders and implementation team |

# Important discovery limitation

The project owner supplied eight downloaded HTML page snapshots from the existing public website. These snapshots provide useful visible page content, navigation, product/category links, prices shown at capture time, contact details and image URLs. They are not a complete WordPress backup and do not expose the private Laravel repository, database, stock source, full variants, payment/shipping configuration or server-side behaviour. The current visual tokens remain design candidates, not measured samples from official CSS or logo source files.

# 1. Executive summary

RUWAH is to be upgraded from a conventional perfume e-commerce storefront into an immersive, single-screen fragrance showroom. The primary interaction is one single, illuminated floating perfume shelf. A single horizontally navigable product carousel runs along this shelf; the active bottle is larger, forward-facing and visually closer, while neighbouring bottles are reduced and receded in perspective. Selecting a bottle opens an in-place product-detail overlay rather than navigating to a separate product page. Customers can inspect fragrance information, choose a purchasable size/variant, set quantity, add to cart or proceed to checkout.

The redesign must preserve reliable commerce operations: catalogue and variant data, pricing, stock, cart, checkout, payment, shipping, order confirmation, order administration and analytics. The single-screen constraint applies to the browsing/showroom experience; checkout may use a dedicated secure route or the existing commerce checkout.

# 2. Project vision, goals and success measures

| Goal | Description | Proposed measure |
| --- | --- | --- |
| Immersive discovery | Make browsing feel like exploring a premium physical fragrance display. | Usability tests: users can find and inspect a fragrance without assistance. |
| Reduce navigation friction | Keep product discovery and detail inspection in one interface. | No full-page navigation between the single shelf showroom and product details. |
| Preserve commerce reliability | Reuse or integrate the current commerce engine where practical. | Successful test orders across all supported payment/shipping paths. |
| Brand consistency | Retain RUWAH identity while modernizing the presentation. | Stakeholder approval of brand/theme book and visual QA. |
| Responsive experience | Provide equivalent core tasks on desktop, tablet and mobile. | All critical tasks usable at 360px+ viewport width. |
| Performance | Keep the interactive showroom responsive on ordinary devices. | Target LCP <= 2.5s on representative mobile test; interaction response < 100ms where feasible. |

# 3. Scope

## In scope

Brand and website audit; product/content inventory; theme book and design tokens.

Single-screen showroom with fixed header, one floating horizontal shelf, one product carousel, collection filters and product focus states.

Collection filters: All Collections (default), Discovery Series, Cult Series, Wild Series and Signature Series. The older HTML snapshot for Vintage Series remains source evidence only; Vintage is not a current top-level showroom filter unless the owner approves it later.

Same-screen product detail overlay with product media, descriptions, fragrance notes, variants/sizes, pricing, stock status and purchase controls.

Search/filter or collection navigation that does not force conventional page browsing.

Cart access, cart updates, checkout handoff, order confirmation and error states.

Responsive layouts, keyboard accessibility, reduced-motion support and touch gestures.

Commerce integration, analytics events, SEO/social sharing strategy, testing, deployment and handover documentation.

## Out of scope unless separately approved

Rebranding or changing the RUWAH name/logo without approval.

Creating or changing perfume formulations, claims, prices, discounts or product facts.

Building a custom payment processor or storing raw card details.

Replacing fulfilment, courier or accounting systems without a business requirement.

Native mobile applications.

# 4. Stakeholders and user roles

| Role | Needs / responsibilities |
| --- | --- |
| Customer / visitor | Discover scents, compare products, inspect details, purchase confidently. |
| Store administrator | Maintain products, imagery, sizes, pricing, inventory, offers and orders. |
| Customer support | Answer product/order questions and handle order issues. |
| Business owner | Approve brand, content, policies, promotions and business rules. |
| Developer / agency | Implement frontend, commerce integration, security, deployment and maintenance. |

# 5. Existing-state discovery register

| Area | Known from discussion / preliminary review | Verification required |
| --- | --- | --- |
| Brand | RUWAH Fragrances; fragrance/perfume business; slogan/identity mentioned in earlier review. | Exact official spelling, logo files, brand story, approved slogan. |
| Catalogue | Earlier review referenced AURA, FORGE, IGNITE, PRIME and VOGUE. | Full current catalogue, active/sold-out status, SKUs, product photos. |
| Offers | Earlier review referenced curated/discovery bundles. | Current bundle rules, price, eligibility and stock logic. |
| Platform | Owner-confirmed PHP + Laravel + MySQL; Bootstrap 5.3 selected. | Inspect exact repository versions, existing commerce modules, payment/shipping services and deployment. |
| Checkout | Existing shopping/cart path was described. | Payment gateways, COD, shipping zones, taxes, checkout fields and order notifications. |
| Visual identity | Dark luxury, black/gold/warm photography was described preliminarily. | Extract exact CSS/image colors from live website and approved assets. |

# 6. Business requirements (BRD)

| ID | Business requirement |
| --- | --- |
| BR-01 | The website shall present a premium fragrance discovery experience consistent with the approved RUWAH brand. |
| BR-02 | Visitors shall browse products through one floating shelf and a horizontal carousel without conventional vertical page scrolling in the showroom. |
| BR-03 | The single shelf carousel shall support ordered horizontal product selection; the selected centre product shall be visually emphasized. |
| BR-04 | Product details shall open in an overlay/panel on the same showroom route. |
| BR-05 | Customers shall select available product variants/volumes and quantity before purchase. |
| BR-06 | Customers shall add products to cart or initiate Buy Now and complete the configured checkout. |
| BR-07 | Administrators shall manage catalogue, product content, images, variants, pricing, stock and orders through the supported commerce backend. |
| BR-08 | The system shall clearly communicate availability, delivery, returns, privacy and other approved policies. |
| BR-09 | The experience shall work on desktop, tablet and mobile, including touch gestures. |
| BR-10 | The site shall collect privacy-respecting analytics for discovery and purchase funnel measurement. |

# 7. Functional requirements (SRS)

| ID | Feature | Requirement |
| --- | --- | --- |
| FR-01 | Showroom shell | Render persistent brand header, showroom canvas and compact footer/status area. |
| FR-02 | Shelf rendering | Render exactly one floating shelf populated from active catalogue/collection data. |
| FR-03 | Product carousel | The single shelf carousel supports next/previous arrows, swipe/drag and keyboard navigation. |
| FR-04 | Focus state | Selected bottle enlarges, moves forward, faces the user and receives focus styling; neighbours recede. |
| FR-05 | Product selection | Selecting a bottle opens its detail overlay without full-page navigation. |
| FR-06 | Overlay dismissal | Close button, Escape and backdrop click (where safe) dismiss the overlay and restore prior shelf state. |
| FR-07 | Product content | Show name, short description, gallery, fragrance family, notes, concentration, audience and longevity only when verified data exists. |
| FR-08 | Variants | Show available volume/size options with variant-specific price and availability. |
| FR-09 | Quantity | Allow valid quantity selection subject to stock and purchase limits. |
| FR-10 | Add to cart | Add selected variant and quantity; show confirmation and update cart count. |
| FR-11 | Buy Now | Create/prepare cart line and hand off to secure checkout. |
| FR-12 | Cart | View/update/remove cart lines and show subtotal/discount/shipping estimate as supported by commerce engine. |
| FR-13 | Search | Search product name, SKU and approved searchable attributes. |
| FR-14 | Collections | Allow collection/category selection while remaining in the showroom shell. |
| FR-15 | Availability | Prevent purchase of unavailable variants and show accurate stock status. |
| FR-16 | Loading/error states | Provide skeleton/loading, empty, API failure and retry states. |
| FR-17 | Admin data | Use the commerce backend as source of truth for products, variants, prices, stock, carts and orders. |
| FR-18 | SEO/share | Provide canonical product URLs or shareable deep links that reopen the corresponding product overlay. |
| FR-19 | Accessibility | Support keyboard focus, accessible names, contrast, reduced motion and screen-reader announcements. |
| FR-20 | Analytics | Record consent-compliant events for view, carousel change, product open, variant select, add-to-cart, checkout and purchase. |

# 8. Non-functional requirements

| ID | Category | Requirement |
| --- | --- | --- |
| NFR-01 Performance | Optimize image formats/sizes, lazy-load products outside the active carousel window and avoid blocking the first showroom render. |  |
| NFR-02 Responsiveness | Support modern desktop/tablet/mobile browsers; mobile uses a compact shelf layout and touch-first controls. |  |
| NFR-03 Accessibility | Target WCAG 2.2 AA for core journeys; do not communicate state by color alone. |  |
| NFR-04 Security | Use HTTPS, least-privilege admin access, secure session handling, input validation and maintained dependencies. |  |
| NFR-05 Payments | Never store raw payment-card data; delegate payment handling to the configured compliant gateway. |  |
| NFR-06 Reliability | Commerce failures must not silently create duplicate orders or cart lines. |  |
| NFR-07 Maintainability | Separate catalogue integration, showroom state, animation, cart and checkout concerns. |  |
| NFR-08 Compatibility | Define and test a supported browser/device matrix before release. |  |
| NFR-09 Privacy | Use consent controls and a documented retention policy for analytics and customer data. |  |
| NFR-10 Motion safety | Respect prefers-reduced-motion; provide non-animated navigation alternatives. |  |

# 9. UX/UI specification

## 9.1 Core screen model

| Region | Desktop behaviour | Mobile behaviour |
| --- | --- | --- |
| Header | Fixed compact logo, collection navigation, search, account (if enabled), bag. | Compact logo and menu/search/bag controls; preserve touch target sizes. |
| Showroom | One illuminated floating shelf is the central product stage; no additional shelves or stacked display rows. | One responsive floating shelf with centered active bottle and adjacent products partially visible. |
| Shelf | One horizontal product carousel; centre/active bottle is prominent, adjacent bottles are smaller and receded; arrow controls at left and right edges. | Active bottle centered; neighbours partially visible to communicate swipe. |
| Product detail | Overlay/drawer with hero image and structured details beside it. | Full-height overlay sheet with image above or beside concise purchase details. |
| Footer / navigation | Compact bottom strip with brand/copyright and secondary links. | Fixed bottom navigation Option A: Home, Collections, World, Connect; reserve space and never cover the shelf or controls. |

## 9.2 Interaction states

Idle: showroom visible; one active product in the single shelf carousel.

Hover/focus: subtle highlight and accessible product name.

Dragging: the single shelf carousel follows pointer/touch with bounded horizontal movement.

Snap: nearest product settles into active center position.

Selected: bottle scales up, translates forward and rotates toward front; neighbours shrink and recede.

Detail open: backdrop dims/blurs; focus moves into detail panel; background shelf state is retained.

Variant selected: price, availability and SKU update together.

Added: cart count updates and non-blocking confirmation appears.

Checkout handoff: selected line is preserved and secure checkout opens.

## 9.3 Motion guidance

Use CSS perspective and transform for the single shelf carousel and bottle elements: translateZ, scale, rotateY and controlled opacity/shadow. Use a spring/ease-out transition for snap-to-center. Avoid continuous auto-rotation and avoid animating large blur surfaces on low-powered mobile devices. Use Framer Motion or an equivalent animation library only where it materially simplifies orchestration. WebGL/Three.js is not a baseline requirement.

## 9.4 Responsive rule

The non-scrollable requirement applies to the showroom viewport, not necessarily every state on every device. If a product description or checkout form exceeds the available mobile viewport, the detail sheet or checkout may scroll internally. Blocking all scrolling inside a long checkout would harm usability and accessibility.

# 10. Provisional theme book — historical draft, superseded by v1.5 Theme Book

Because the live domain could not be accessed, the following is a proposed direction based on the dark luxury visual description in the earlier project discussion. It is not a measured extraction from the current website. Replace these values after sampling the live CSS, logo and product photography.

| Token | Provisional HEX | Suggested usage |
| --- | --- | --- |
| Obsidian | #111111 | Primary backgrounds, header and dark surfaces |
| Charcoal | #1C1B1A | Secondary surfaces, overlays |
| Warm Graphite | #34312E | Borders, muted panels |
| Champagne Gold | #C6A36A | Primary accent, selected states, fine details |
| Antique Brass | #927447 | Secondary accent, subdued highlights |
| Ivory | #F4F0E8 | Primary text on dark backgrounds / light panels |
| Soft Taupe | #B8AEA0 | Secondary text and metadata |
| Pure White | #FFFFFF | High-contrast text and product cut-outs |

Color usage ratio proposal: 70% dark neutrals, 20% product imagery/neutral surfaces, 8% warm light neutrals and 2% gold accent. Gold should be an accent, not a large text/background fill.

## Typography direction

Provisional pairing: a refined high-contrast serif for brand/editorial headings and a neutral sans-serif for navigation, product specifications and checkout. Candidate families: Cormorant Garamond or Playfair Display for display headings; Inter or Manrope for UI. Final fonts require brand-owner approval and licensing review.

## Design tokens

| Token family | Initial rule |
| --- | --- |
| Spacing | 4px base scale; primary increments 8, 12, 16, 24, 32, 48, 64. |
| Radius | Small 6px; controls 8px; overlay 14px; product media 4–8px. |
| Elevation | Soft layered shadows; selected bottle receives stronger floor/contact shadow. |
| Motion | Fast 160–220ms for controls; 280–420ms for shelf snap; reduced-motion fallback. |
| Focus | Visible 2px focus indicator with adequate contrast. |
| Iconography | Simple thin-line icons; consistent stroke weight; avoid decorative clutter. |

# 11. Proposed information architecture

| Surface / route | Purpose |
| --- | --- |
| / | Single-screen showroom and primary discovery experience. |
| /?product={slug} | Same showroom with a selected product overlay; supports share/deep-link and browser history. |
| /checkout | Secure checkout route, preferably existing commerce checkout. |
| /order-received/{token} | Existing order confirmation route, access-controlled. |
| /privacy, /terms, /shipping, /returns | Policy pages; may open as modal/drawer where appropriate but remain independently addressable. |
| /admin (or existing configured route) | Restricted Laravel administration, only if present or approved. |

# 12. Proposed system architecture

The owner-confirmed target stack is **PHP + Laravel + MySQL with Bootstrap 5.3**. Preserve the existing Laravel repository, installed versions, data models, commerce services, payment/shipping integrations and deployment conventions wherever they exist. Implement the showroom in Laravel Blade with Bootstrap 5.3 and scoped CSS/modular JavaScript unless repository inspection identifies an already-established frontend layer that should be retained.

Do not introduce WordPress/WooCommerce, React/Next.js, Tailwind or a new SPA framework as a replacement for the confirmed stack. The supplied WordPress HTML snapshots are read-only content/media/legacy-behaviour references, not architecture authority. If the existing repository lacks a commerce capability, document the missing service and propose a Laravel-native integration seam before implementing it.

## 12.1 Logical components

Showroom shell and route/deep-link state

Collection and product data adapter

Single-shelf carousel interaction controller

Bottle presentation/animation layer

Product detail overlay

Variant/price/stock selector

Cart adapter and cart state

Checkout handoff

Laravel admin/catalogue system (existing repository or owner-approved admin package)

Analytics/consent layer

Content/policy surfaces

# 13. Data model (logical)

| Entity | Important fields |
| --- | --- |
| Product | id, slug, name, short_description, description, collection_id, status, featured, media[], fragrance_family, gender/audience, concentration, longevity, sillage, season, occasion, notes. |
| ProductVariant | id, product_id, sku, volume_ml, price, sale_price, currency, stock_status, stock_quantity, weight, enabled. |
| Collection | id, name, slug, description, sort_order, active. |
| ProductMedia | id, product_id, url, alt_text, type, sort_order. |
| FragranceNote | id, name, note_level (top/heart/base), product_id. |
| CartLine | variant_id, quantity, unit_price_snapshot, product_snapshot. |
| Order | commerce_order_id, customer, addresses, line_items, totals, payment_status, fulfilment_status, timestamps. |
| Promotion | id, code, eligibility, discount_type, value, start/end, usage_limit, active. |

The owner-confirmed implementation stack is PHP + Laravel + MySQL with Bootstrap 5.3. The existing target repository and commerce data model remain the source of truth where present; do not replace established business logic during this UI-only revision.

# 14. API/integration contract (proposed)

| Operation | Purpose | Notes |
| --- | --- | --- |
| GET catalogue/products | Fetch active products, media and collection data. | Paginated/cacheable; only approved public fields. |
| GET product/{slug} | Fetch product details and available variants. | Return price/stock from source of truth. |
| GET collections | Fetch collection membership and product ordering for the single shelf. | Support sort order and visibility. |
| POST cart/items | Add a selected variant and quantity. | Use commerce platform's native cart/session mechanism. |
| PATCH cart/items/{key} | Update quantity. | Validate stock and quantity limits. |
| DELETE cart/items/{key} | Remove cart line. | Recalculate totals server-side. |
| GET cart | Retrieve current cart and totals. | Do not trust client-calculated totals. |
| POST checkout / checkout handoff | Begin secure checkout. | Use the existing Laravel checkout service and verified payment gateway; exact contract depends on repository evidence. |
| POST analytics events | Send consent-approved events. | Avoid sending personal/payment data. |

# 15. Security, privacy and compliance

HTTPS everywhere; HSTS where hosting supports it.

Admin accounts protected with MFA where available and least-privilege roles.

Do not expose private keys, gateway secrets or admin endpoints in frontend bundles.

Validate and sanitize user inputs; use CSRF protections where applicable.

Payment card handling stays with approved payment gateway; no raw PAN/CVV storage.

Publish accurate privacy, shipping, return/exchange and terms policies approved by the business.

Use consent-aware analytics and avoid unnecessary personal data collection.

Back up database, media and configuration; periodically test restoration.

# 16. QA and acceptance criteria

| Test ID | Scenario | Acceptance criteria |
| --- | --- | --- |
| QA-01 | Initial load | Showroom shell appears without horizontal/vertical page overflow on target desktop viewport. |
| QA-02 | Shelf navigation | Swipe, drag, arrow and keyboard controls select the expected adjacent product. |
| QA-03 | Focus animation | Exactly one active bottle in the single carousel is visually emphasized; reduced-motion mode remains usable. |
| QA-04 | Open details | Product overlay opens without full-page navigation and displays correct product data. |
| QA-05 | Variant change | Volume, SKU, price and stock update consistently. |
| QA-06 | Add to cart | Correct variant/quantity is added once; cart count and totals match backend. |
| QA-07 | Buy now | Checkout receives the correct cart line and server-calculated price. |
| QA-08 | Unavailable stock | Unavailable variant cannot be purchased; clear status is displayed. |
| QA-09 | Mobile | Core browse, detail, variant and purchase journeys work with touch and internal overlay scrolling. |
| QA-10 | Accessibility | Keyboard-only user can browse, open/close details and purchase; focus is managed correctly. |
| QA-11 | Failure handling | API/network errors show actionable messages and do not create duplicate orders. |
| QA-12 | SEO/share | Shared product URL reopens the correct product overlay and provides valid metadata/canonical strategy. |

# 17. Analytics events

| Event | When | Useful properties |
| --- | --- | --- |
| showroom_view | Showroom opens | source, device_class, consent_state |
| carousel_change | Active product changes | collection_id, product_id, direction |
| product_open | Detail overlay opens | product_id, collection_id |
| variant_select | Volume/variant changes | product_id, variant_id, volume_ml |
| add_to_cart | Item added | product_id, variant_id, quantity, currency, value |
| begin_checkout | Checkout begins | cart_value, item_count, currency |
| purchase | Order completes | order_id, value, currency, item_count |

# 18. Risks and mitigations

| Risk | Impact | Mitigation |
| --- | --- | --- |
| Source snapshots incomplete | Incorrect assumptions about brand/catalogue/commerce. | Use owner screenshots/export and inspect the Laravel repository; mark unknowns. |
| 3D effect harms mobile performance | Slow interaction and conversion loss. | Prefer CSS transforms, optimize imagery, reduce motion and test low-end devices. |
| Single-screen conflicts with content volume | Text or checkout becomes cramped/inaccessible. | Keep showroom non-scrollable; allow internal detail/checkout scrolling where necessary. |
| Existing Laravel commerce integration gaps | Cart/checkout/payment failure. | Audit current services, models, routes, gateway and shipping integration before changing anything. |
| Inaccurate product claims | Customer trust/legal risk. | Use owner-approved source data; mark unknown fields as not provided. |
| Large unoptimized product images | Slow first load. | Generate responsive AVIF/WebP sizes and lazy-load non-active products. |

# 19. Delivery phases and gates

| Phase | Work | Exit gate |
| --- | --- | --- |
| P0 Discovery | Live site audit, admin/plugin audit, catalogue export, brand asset collection. | Verified baseline and signed-off assumptions. |
| P1 Brand & UX | Color extraction, theme book, wireframes, interaction prototype. | Owner approves visual direction and mobile behavior. |
| P2 Architecture | Platform decision, API/data mapping, security and hosting plan. | Architecture decision record approved. |
| P3 Build | Showroom, shelf motion, overlay, catalogue integration, cart/checkout. | Feature-complete staging build. |
| P4 QA/UAT | Functional, responsive, accessibility, performance, commerce and regression tests. | Critical defects closed; test orders successful. |
| P5 Launch | Backup, deployment, DNS/cache, analytics, rollback plan. | Business owner signs launch checklist. |
| P6 Handover | Admin guide, technical docs, credentials transfer, support plan. | Owner accepts handover. |

# 20. Required inputs / open questions

| Priority | Input required | Why it matters |
| --- | --- | --- |
| P0 | Access to the Laravel repository and a safe read-only production/source inspection path. | Verify framework versions, products, integrations, checkout and backend. |
| P0 | Product export (CSV) including SKU, prices, sizes, stock and descriptions. | Build accurate catalogue and product data model. |
| P0 | Logo/source brand files and current homepage/product screenshots. | Extract real colors, typography and imagery direction. |
| P0 | Current payment gateway, COD and courier/shipping process. | Preserve live commerce operations. |
| P1 | Approved product claims: notes, longevity, concentration, audience and inspiration references. | Avoid invented fragrance claims. |
| P1 | Policy content: shipping, returns, exchange, privacy, terms. | Display accurate customer-facing information. |
| P1 | Target hosting/platform constraints and access to staging. | Choose implementation architecture and deployment plan. |
| P2 | Analytics and marketing tools currently connected. | Preserve measurement and campaigns. |

# 21. Preliminary product catalogue seed (unverified)

The names below were mentioned in the earlier website review, but must be checked against the current live catalogue and owner export before implementation.

| Product name | Known status | Fields still needed |
| --- | --- | --- |
| AURA | Previously observed; unverified | SKU, exact price, volumes, notes, audience, stock, images |
| FORGE | Previously observed; unverified | SKU, exact price, volumes, notes, audience, stock, images |
| IGNITE | Previously observed; unverified | SKU, variants, stock, final approved notes and claims |
| PRIME | Previously observed; unverified | SKU, exact price, volumes, notes, audience, stock, images |
| VOGUE | Previously observed; unverified | SKU, exact price, volumes, notes, audience, stock, images |
| Curated Set | Previously mentioned; unverified | Bundle composition, pricing, discount and stock rules |
| Discovery Set | Previously mentioned; unverified | Contents, sample volumes, pricing and stock |

# 22. Definition of done

Live site and backend have been audited; assumptions are replaced with verified facts.

Brand theme book contains sampled HEX/RGB values and approved typography/assets.

Product catalogue is complete and approved by business owner.

Showroom interaction works with pointer, touch and keyboard.

Product overlay, variants, cart and checkout pass end-to-end tests.

Responsive and accessibility checks pass for agreed target matrix.

Performance budgets and analytics events are validated.

Backup, deployment, rollback and handover documentation are complete.

Business owner signs UAT and launch approval.

# Appendix A — Reference

Official domain supplied by project owner: https://ruwahfragrances.com/

Research note: exact domain was not retrievable in the current research environment on 10 November 2026. Do not treat provisional observations or candidate palette values as verified website facts.


---

# v1.4 Owner-approved UI revision — authoritative addendum

**This revision changes the visual presentation only. All previously approved functional, commerce, security, data integrity, accessibility, SEO, analytics, deployment and QA requirements remain in force unless explicitly stated below.**

## Current visual structure (supersedes every earlier multi-shelf/rack description)
- The homepage showroom contains **one single horizontal floating perfume shelf only**. There is no five-shelf rack, multi-level cabinet, stacked shelf arrangement or separate shelf per collection.
- One horizontal carousel is mounted on this single shelf. The centre/active bottle is visually dominant; adjacent products are smaller and recessed. The previously approved one-position sliding-window behaviour, arrows, mouse drag, touch swipe, keyboard support, click-versus-drag distinction and state restoration remain unchanged.
- The approved visual boards sometimes illustrate five bottles for composition; functional carousel state and product count must be driven by actual catalogue data. Preserve the established three-position active window (previous / active / next) unless a later explicit owner decision changes the visible count.
- Collection filters are: All Collections (default), Discovery Series, Cult Series, Wild Series, Signature Series. Filtering updates the products in the same shelf and does not create additional shelves or force a conventional category page.
- Desktop uses a compact fixed header and compact footer with the shelf as the central visual. The preferred filter placement is the horizontal row directly beneath the shelf as shown in the approved screen boards; alternative placements are exploration only.
- Mobile uses the same single shelf, compact horizontal collection chips or selector, and the approved fixed bottom navigation Option A (Home, Collections, World, Connect). Reserve space so the bar never obscures content.
- Bottle hover/focus previews the front-facing bottle with a controlled forward/scale/rotation effect. Click/tap opens the approved translucent smoked-glass product details overlay over the still-visible blurred/dimmed showroom.
- Product overlay layout and commerce controls remain unchanged from the previously approved specification.
- Normal showroom browsing is viewport-fitted and has no document-level vertical scrolling. Detail/cart/checkout panels may scroll internally where necessary for accessibility and completion.

## Confirmed technology
PHP + Laravel + MySQL, Bootstrap 5.3, Blade and existing repository conventions. Use custom CSS and modular/lightweight JavaScript for the single shelf carousel, bottle focus/rotation and glass overlay. Do not introduce Tailwind or a new SPA framework without evidence and approval.

## Design reference precedence
Use `03_UI_MOCKUPS/01_APPROVED_SINGLE_SHELF_DESIGN/` and `02_DESIGN_SYSTEM/RUWAH_THEME_BOOK_v1.5.md` as the current design references. Use `03_UI_MOCKUPS/00_SINGLE_SHELF_ASSETS/` and `02_UI_ASSET_REFERENCES/` for the shelf and reusable asset inventory. Older multi-shelf concepts in `02_PREVIOUS_EXPLORATIONS/` are historical only and must not be implemented.

## Product and asset integrity
The isolated shelf image is decorative only. Real perfume bottles must be separate interactive image elements sourced from the supplied eight HTML snapshots or owner-approved product media. Generated bottle labels, product names, prices and fragrance-note text remain illustrative placeholders and must not become production facts.


# v1.5 Owner-Approved Addendum — Product Media, Matte Black Theme & Manual Bank Transfer

This addendum is authoritative for the new v1.5 scope. It does not supersede the existing single-shelf requirements except for the explicitly approved background/bottle-halo refinement. The shelf and its current working interactions are locked.

## A. Existing implementation preservation
- The current single floating shelf, its slim approved geometry, bottle base alignment, dimensions, position, fascia, layering, warm underside glow and responsive behaviour are approved.
- Do not change the shelf structure, shelf CSS geometry, carousel state/logic, arrows, drag/swipe, hover/focus, product overlay, filters, header, footer or mobile navigation as part of this update.
- This revision focuses on product media, the page background and bottle halo styling, plus an additive manual bank-transfer checkout path.
- Inspect the live code before changing it. The current codebase may contain work from multiple agents; verify current state and preserve all completed work.

## B. New product media requirements
- Owner-supplied assets are in `08_PRODUCT_ASSETS/`.
- 10 bottle-only source JPEGs are provided for shelf product packshots. Seven are visibly identified as IGNITE, AURA, VOGUE, PRIME, GHOST, BLIND and SHADE. Three attar/roll-on labels remain unverified and must not be assigned guessed product names.
- Seven matching bottle-with-box images are provided for IGNITE, AURA, VOGUE, PRIME, GHOST, BLIND and SHADE.
- Shelf carousel uses bottle-only product imagery.
- Product detail gallery uses the matching bottle-only image as primary and bottle-with-box as secondary when available.
- Original JPEGs must be retained. Transparent PNG variants are automated draft cut-outs; visually QA before production and refine or fall back to original images if edges/transparency are poor.
- Map images to actual database products using stable product IDs/SKUs after catalogue verification. Do not map by array index.
- Do not infer price, volume, collection, fragrance notes, longevity or claims from image labels/packaging. Use verified catalogue data only.

## C. Matte-black theme refinement
- Main showroom/page background changes to matte black / near-black, starting CSS token `#090909`.
- Keep it matte and low-sheen. Avoid strong brown/espresso gradients or glossy black effects.
- Preserve existing gold/champagne brand accents and the approved warm gold shelf underside illumination.
- Replace excessive amber/gold bottle spotlights with a very subtle neutral-grey oval/radial halo behind each bottle. The halo must be low-opacity, broad, soft and subordinate to the product image. Suggested starting alpha: approximately 0.08–0.14, tuned by screenshot review.
- Do not change the shelf glow to grey. The neutral-grey halo is behind bottle images only; shelf lighting remains warm gold.
- Do not change page layout, spacing, shelf geometry, bottle sizes, carousel behaviour or overlay design.

## D. Manual Bank Transfer checkout requirements
Add manual Bank Transfer as an additional payment method while preserving the existing COD flow unchanged.

### D.1 COD
- Existing Cash on Delivery checkout, order state, notifications, shipping and fulfilment path must remain unchanged.
- COD customers must not see bank details or be required to upload payment proof.

### D.2 Bank Transfer
- Customer selects Bank Transfer at the existing checkout payment-method step.
- Use existing checkout/order services and add the smallest compatible change; do not introduce a parallel checkout system.
- After checkout submission, create an order in an awaiting-payment-proof state and display a dedicated bank-instructions/payment-proof page.
- Display order reference, server-calculated total, bank name, account title and account number from secure configuration/settings.
- Owner reference image: `09_PAYMENT_SETUP/REFERENCE/BANK_TRANSFER_DETAILS_OWNER_REFERENCE.webp`. Bank name shown: Bank Alfalah. Account title shown: SHUJA UR REHMAN. Transcribe the account number exactly from the image; double-check every digit.
- Require customer to upload a payment receipt/transaction screenshot.
- Proof upload must be validated server-side for allowed file type, actual MIME, file size and safe storage. Store privately; use random server-generated filenames; prevent public directory access and executable uploads.
- Link proof to the correct order. Enforce order ownership/authorization, CSRF protection and appropriate rate limiting.
- After upload, mark the order/payment as submitted for manual review, not paid.
- An authorized administrator must inspect the receipt and manually approve/reject. Only after approval may payment become verified/paid and normal fulfilment proceed.
- Keep a review audit trail. Provide a safe resubmission path if rejected.
- Never auto-mark paid or confirm successful payment solely because a screenshot was uploaded.
- Bank details must be configurable. Do not hardcode account details in Blade/JS/public source or commit private `.env` values.

## E. Updated functional requirements
- **FR-PAY-01:** Checkout shall preserve the existing COD option and add a manual Bank Transfer option.
- **FR-PAY-02:** COD checkout shall continue without bank instructions or proof upload.
- **FR-PAY-03:** Bank Transfer checkout shall create/retain an order reference and show the exact server-calculated amount and configured bank instructions.
- **FR-PAY-04:** Bank Transfer orders shall require a payment proof upload before entering the submitted-for-review state.
- **FR-PAY-05:** Payment proof shall be stored privately and accessible only to the owning customer and authorized reviewers.
- **FR-PAY-06:** An authorized reviewer shall be able to approve or reject submitted proof, with reviewer/time/decision recorded.
- **FR-PAY-07:** Bank Transfer orders shall not be marked paid or released for fulfilment until manually verified.
- **FR-PAY-08:** Existing cart, checkout, COD, shipping, order and admin flows shall pass regression tests.

## F. Security and operational notes
- Do not expose the owner bank-details screenshot publicly.
- Keep bank account values in secure configuration/admin settings.
- Do not log proof file contents or expose customer payment receipts.
- Define proof retention with the owner if no current policy exists.
- Use test orders and local/sandbox mode; do not initiate real transfers or customer notifications during development.

## G. Agent continuity
Coding agents may alternate. Read `00_START_HERE/AGENT_CONTINUITY_PROTOCOL.md`. Inspect OpenCode/Qoder handoff notes if present, but verify all claims against the current repository, Git status and tests. The repository is authoritative for implemented state. Preserve completed work, do not restart or overwrite blindly, and record a continuation checkpoint.
