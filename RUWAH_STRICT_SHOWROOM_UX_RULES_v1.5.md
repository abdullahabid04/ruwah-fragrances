# RUWAH Strict Showroom UX Rules — Single Floating Shelf v1.5

**Status:** Mandatory owner-approved requirements. These rules supersede every older five-shelf, multi-shelf, rack or cabinet layout description.

## 1. Non-negotiable design premise
- Build one single-page, viewport-fitted fragrance showroom.
- Display **one single horizontal floating shelf** only. Never render a multi-shelf rack, cabinet with stacked shelves, five-shelf wall, or separate shelf per collection.
- The shelf is a long, illuminated, brushed champagne-gold / bronze floating platform with a warm underside glow.
- Product bottles are independent, real, interactive product elements positioned above the shelf.
- The normal showroom has no document-level vertical scrolling. The header and compact footer/navigation remain visible.

## 2. Desktop homepage layout
- Compact header: RUWAH logo; Home; Collections; The World of Ruwah; Connect; search and bag/cart controls.
- Short editorial hero copy may appear to the left of the shelf; it must not compete with the product display.
- One prominent floating shelf is the central visual.
- Place previous/next arrow controls at the far left and right sides of the shelf region. Keep them visible and accessible.
- Collection filters are a single row directly beneath the shelf in the primary approved composition: All Collections, Discovery Series, Cult Series, Wild Series, Signature Series. All Collections is active by default.
- Compact footer sits at the bottom of the viewport and must not require scrolling to discover.
- Fit the homepage to common desktop viewports; avoid clipping the shelf or controls.

## 3. Mobile homepage layout
- Compact header with hamburger/menu, centered RUWAH logo, search and bag/cart.
- Short hero copy and a single responsive shelf. Do not scale the desktop composition down so far that bottles become unreadable.
- Centre bottle remains the visual focus; adjacent bottles are partially visible/receded to communicate horizontal browsing.
- Keep left/right controls usable where they fit; touch swipe is primary.
- Filters use compact horizontal chips or a compact collection selector. Do not let filters push the shelf below the visible viewport.
- Use fixed bottom navigation **Option A**: Home, Collections, World, Connect. Reserve bottom layout space; the bar must not cover the shelf, arrows, filters or overlay purchase controls.
- The mobile footer is a persistent compact navigation bar, not a long scrolling footer.

## 4. Collection filter rules
- Exactly these filters: All Collections (default), Discovery Series, Cult Series, Wild Series, Signature Series.
- Selecting a filter updates the product sequence on the same single shelf.
- Do not add a second shelf or vertically stack category shelves.
- Keep the selected filter visually obvious and keyboard accessible.
- Empty collection state must be designed and must not fabricate products.

## 5. Single-shelf carousel behaviour
- One ordered product carousel is attached to the single shelf.
- Preserve the existing one-position sliding-window interaction and the prior click-versus-drag detection rules. At minimum, the primary active window is previous / active / next; product count is data-driven.
- Left/right arrow clicks, mouse dragging, trackpad where supported, touch swipes and keyboard navigation must update the same state.
- One gesture moves by one product position; do not jump by an entire viewport unless explicitly approved later.
- Carousel must not loop unexpectedly. Respect first/last boundaries and disable/visually mute unavailable directions.
- Drag must look and feel like actual movement, not instant replacement. Animate horizontal translation, scale, opacity, depth and subtle lighting.
- A normal click/tap opens product details; a horizontal drag must never open the product overlay. Use a movement threshold and suppress the click after a drag.
- Arrow interaction must not bubble into product selection.
- Preserve current index, selected product and filter state when opening/closing the product overlay.

## 6. Bottle focus and hover/rotation behaviour
- Default centre/active bottle: larger, full opacity, brighter, foreground z-index and stronger contact shadow.
- Adjacent bottles: smaller, lower opacity/brightness, recessed in depth but still recognizable.
- Desktop hover and keyboard focus: animate the bottle forward, scale modestly and rotateY toward a front-facing label view.
- Touch devices have no hover; tapping/focusing should provide an equivalent preview, while a deliberate click/tap opens details according to the selected interaction model. Do not make touch users depend on hover.
- Never distort or alter actual package artwork beyond a controlled transform.
- Respect `prefers-reduced-motion`.

## 7. Product details overlay — approved reference is authoritative
- Clicking a bottle opens an in-place translucent glass overlay. Do not navigate to a separate product page for the normal detail action.
- Keep the same showroom and shelf visible behind the overlay; darken and softly blur it.
- Use a translucent smoked espresso/charcoal panel with subtle champagne-gold border, highlights and shadow.
- Use `backdrop-filter` and `-webkit-backdrop-filter` with a readable fallback. Never set opacity on the entire panel; text and controls remain crisp.
- Desktop: large product image on left; product name, verified copy, notes, size/variant, price, quantity, Add to Cart and Buy Now on right.
- Mobile: near-full-screen responsive overlay with bottle visual first and concise purchase details below; allow internal scrolling when required.
- Close button, Escape and safe backdrop click dismiss the overlay. Manage focus and restore focus to the originating bottle.
- Preserve carousel/filter state exactly when closing.

## 8. Header, footer and navigation
- Desktop header remains compact and visible.
- Desktop footer is a compact bottom strip with only useful brand/copyright, policy or secondary links.
- Mobile fixed bottom nav Option A: Home, Collections, World, Connect.
- Navigation labels start from the existing source-site vocabulary: Home, Collections, The World of Ruwah, Connect.
- Collections navigation may open a dropdown/drawer; choosing a collection updates the one shelf in place.

## 9. Other screens and flows
- Product overlay, cart drawer/page, checkout, order confirmation, The World of Ruwah, Connect/contact, loading, empty and error states must use the same single-shelf visual system.
- Cart and checkout may use dedicated routes or existing commerce routes as dictated by the verified Laravel repository. The main showroom remains the single-shelf home experience.
- Detail/cart/checkout content may scroll internally when necessary; do not break usability to force every form into one viewport.

## 10. Assets and product media
- Use `00_SINGLE_SHELF_ASSETS/` for the isolated shelf image and manifest.
- Use `02_UI_ASSET_REFERENCES/` for visual component inventories. These are collages, not production components.
- Use real product images extracted from the eight HTML snapshots or owner-approved media. Map source URLs to product records and store local assets.
- Never treat shelf image or generated collage bottle artwork as real product photography.
- Do not invent catalogue items to fill the carousel.

## 11. Technology and architecture constraints
- PHP + Laravel + MySQL; Bootstrap 5.3; Blade and existing Vite/build conventions.
- Use scoped custom CSS and modular/lightweight JavaScript for the single shelf, bottle hover/rotation, drag/swipe and overlay.
- Do not add Tailwind alongside Bootstrap. Do not introduce a new SPA framework just for these interactions.
- Preserve existing commerce functionality and repository conventions. This is a visual redesign, not a backend rewrite.

## 12. Acceptance tests
1. Homepage renders exactly one shelf and no stacked shelves at desktop and mobile breakpoints.
2. Header, shelf, filters and compact footer/bottom navigation fit the intended viewport without document-level vertical scrolling during normal showroom use.
3. All Collections is active by default.
4. Each of the four collection filters updates products on the same shelf only.
5. Carousel arrows, drag, touch swipe and keyboard all move one product position and share one state.
6. Drag movement is visibly animated; no abrupt product replacement.
7. Centre bottle is emphasized; adjacent bottles recede.
8. Hover/focus previews front-facing bottle orientation; reduced-motion mode remains usable.
9. Normal click opens the correct product overlay; drag does not accidentally open it.
10. Overlay is translucent; showroom remains visible, blurred/dimmed behind it; foreground remains sharp.
11. Closing overlay restores the exact filter, carousel index and active product.
12. Product size, price, stock and cart operations use verified backend data.
13. Mobile fixed bottom navigation does not cover shelf or controls.
14. Cart, checkout and order confirmation preserve existing commerce workflows.
15. No generated mockup placeholder prices/notes/claims appear as production facts.


## v1.5 — Locked shelf, matte-black background and product media
- The currently corrected slim floating shelf is approved and locked. Do not change shelf geometry, thickness, fascia/front lip, position, scale, z-index, bottle-base baseline, responsive shelf dimensions or warm underside glow.
- New product images must be aligned to the existing approved shelf baseline. Adjust only image sizing/object-fit/individual image container alignment when necessary; do not move or rebuild the shelf.
- Main background is matte black / near-black (`#090909` starting point), not a strong espresso/brown gradient.
- Use very subtle neutral-grey oval/radial halos behind individual bottles; remove excessive amber/gold bottle spotlights. Keep the shelf's warm gold underside light.
- Use `08_PRODUCT_ASSETS/PRODUCT_ASSET_MAPPING.md`: bottle-only images on the shelf; matching bottle-with-box images as secondary detail-gallery images. Transparent PNGs are draft cut-outs requiring QA; original JPEGs remain available.
- Do not change existing shelf carousel, arrows, drag/swipe, hover/focus, product overlay, filters, header/footer or mobile navigation as part of this visual asset/theme task.

## v1.5 — Checkout payment addition
- Preserve COD exactly; no bank details or proof upload on COD.
- Add manual Bank Transfer as a separate payment method.
- Show configured Bank Alfalah account details, order reference and server-calculated amount on a dedicated payment instruction/proof page.
- Require a valid payment receipt screenshot upload. Store it privately and link it to the order.
- Set payment/order to awaiting manual review after upload; never auto-mark paid. Authorized admin verification is required before fulfilment.
- Follow `09_PAYMENT_SETUP/MANUAL_BANK_TRANSFER_PAYMENT_FLOW.md`.
