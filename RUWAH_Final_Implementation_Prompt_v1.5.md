# FINAL IMPLEMENTATION PROMPT — RUWAH SINGLE SHELF SHOWROOM v1.5

Implement the approved RUWAH Fragrances website redesign in the existing repository. This is the final consolidated task prompt. Follow the Master Prompt and all referenced documents.

## Required visual result
Build one single horizontal illuminated floating perfume shelf as the central homepage product stage. Do not build a cabinet, multi-shelf rack, stacked shelves or separate shelves for collections. The shelf is long, shallow, brushed champagne-gold/bronze, with a warm underside glow. Use the isolated shelf image as a decorative layer if suitable; actual perfume product images must be independent interactive elements.

The desktop homepage includes a compact header (logo, Home, Collections, The World of Ruwah, Connect, search and cart), short editorial intro, one central shelf, left/right carousel arrows at the shelf edges, collection filters below the shelf, and a compact footer at the bottom of the viewport. The mobile homepage uses a compact header, responsive single shelf, compact collection chips/selector and fixed bottom navigation Option A (Home, Collections, World, Connect).

## Product carousel
Use one ordered carousel attached to the single shelf. Preserve the previous one-position sliding-window functionality, arrows, mouse drag, touch swipe, keyboard navigation, click-versus-drag detection, non-looping boundaries and state restoration. Centre/active bottle is larger, brighter and forward; adjacent products are smaller and recessed. Animate real movement. Desktop hover and keyboard focus bring the bottle forward and rotate it toward a front-facing view. Touch users must have an equivalent accessible preview.

## Collection filters
Provide All Collections (default), Discovery Series, Cult Series, Wild Series and Signature Series. Selecting a filter updates the products on the same shelf. Do not navigate to a conventional long-scroll category page and do not create additional shelves.

## Product details overlay
Clicking/tapping a product opens an in-place translucent smoked-glass overlay based on the owner-provided IGNITE reference. Keep the shelf/showroom visible behind the overlay, softly blurred and darkened. Use `backdrop-filter` with fallback; do not apply opacity to the whole panel. Desktop: large bottle visual left, details and purchase controls right. Mobile: near-full-screen overlay, bottle visual first and details below, with internal scroll if needed. Show only verified product data. Include size variants, price, quantity, Add to Cart and Buy Now. Close/Escape/safe backdrop click must restore exact filter and carousel state.

## Other screens
Implement collection dropdown/menu, filtered collection state, The World of Ruwah, Connect/contact, cart, checkout and order confirmation. Maintain the same design system. Normal showroom is viewport-fitted and has no document-level vertical scrolling. Overlay/cart/checkout can scroll internally when necessary.

## Preserve existing functionality and stack
PHP + Laravel + MySQL; Bootstrap 5.3; Blade and existing Vite/build conventions. Preserve current catalogue, variants, pricing, stock, cart, checkout, payment, shipping, order management, admin, analytics, SEO, accessibility and security. Do not rewrite backend workflows or upgrade framework versions without a verified need and approval. Do not add Tailwind alongside Bootstrap.

## Source and data rules
Inspect all eight supplied HTML snapshots as read-only reference evidence. Extract permitted product image URLs, download and map real product images, and record provenance. Do not copy WordPress theme code or execute embedded scripts. AI mockup product labels, prices, notes, claims and generated bottle artwork are illustrative only. Never publish them as product facts.

## Required execution and deliverables
1. Complete Phase 0 repository/source audit before coding.
2. Present architecture decisions and open questions; do not fabricate payment/shipping credentials or business facts.
3. Implement in phases 1–6 using `PHASE_PROMPTS.md`.
4. Maintain reverse-engineering inventory, architecture decisions, open questions, asset-source inventory, implementation log and content verification.
5. Complete `07_DELIVERY_AND_QA/ACCEPTANCE_CHECKLIST.md`.
6. Provide desktop/mobile screenshots or a short recording of the single shelf, filters, hover/rotation, swipe/drag, product overlay, cart and checkout.
7. Report changed files, commands, tests, failures, assumptions and remaining owner decisions.

**Acceptance:** Exactly one shelf; real data-driven bottles; one working carousel; all five filters; hover/focus bottle preview; correct click-to-open glass overlay; mobile fixed bottom navigation; existing commerce functions intact; no invented product content.


## v1.5 — Current targeted implementation update
This is a non-regression update. First inspect the current repository and previous OpenCode/Qoder handoff notes. Do not restart or discard existing work.

### Product image replacement
- Use `08_PRODUCT_ASSETS/PRODUCT_ASSET_MAPPING.md`.
- Bottle-only images go on the homepage shelf.
- Matching bottle-with-box images are secondary product-detail gallery media.
- Original JPEGs are retained; transparent PNGs are draft cut-outs and must be visually QA'd before production.
- Map by verified database product ID/SKU, not array index. Do not invent catalogue facts.

### Matte-black theme
- Change main showroom background to matte near-black (`#090909` starting point).
- Use very subtle neutral-grey oval/radial glows behind bottles only.
- Keep gold accents and the warm shelf underside illumination unchanged.

### Shelf lock
The corrected slim floating shelf is approved. Do not alter its geometry, thickness, fascia, position, dimensions, z-index, bottle base baseline, responsive sizing or warm glow. Fit product images to the existing shelf; do not move/rebuild the shelf.

### Manual Bank Transfer
Preserve COD unchanged. Add manual Bank Transfer as a separate checkout option. Show the order reference, server-calculated amount and configured Bank Alfalah account details from the owner reference image. Require payment receipt screenshot upload to private storage. After upload, set status to awaiting manual review. Only authorised admin verification marks payment paid and releases fulfilment. Do not build a card gateway or auto-mark payment successful. See `09_PAYMENT_SETUP/MANUAL_BANK_TRANSFER_PAYMENT_FLOW.md`.

### Deliverables
Update continuation status, product asset inventory, payment flow documentation, acceptance checklist and implementation log. Provide before/after screenshots proving shelf geometry and all existing showroom interactions remain unchanged, plus COD and Bank Transfer test results.
