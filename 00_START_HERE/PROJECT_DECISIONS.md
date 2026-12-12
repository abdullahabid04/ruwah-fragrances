# Confirmed RUWAH Project Decisions — v1.5

## Product and design decisions
1. **Primary experience:** one single-page, viewport-fitted perfume showroom.
2. **Display structure:** exactly one long, horizontal floating perfume shelf; no multi-shelf rack, cabinet, cabinet wall, or stacked shelves.
3. **Shelf style:** warm champagne-gold / brushed bronze illuminated floating shelf, with a soft warm glow beneath it. Use the isolated shelf asset in `03_UI_MOCKUPS/00_SINGLE_SHELF_ASSETS/` as the starting visual reference.
4. **Bottle arrangement:** product bottles sit on one horizontal line. The active/centre bottle is larger, brighter, and brought forward; adjacent bottles are smaller, slightly recessed and lower emphasis.
5. **Carousel:** one continuous ordered horizontal carousel. Preserve the previously specified three-position active window (previous / active / next) for functional behaviour; desktop mockups may illustrate additional peripheral bottles as visual context, but do not change the tested one-step sliding logic without owner approval.
6. **Controls:** left/right arrows remain visible at the outer left/right edges of the shelf. Mouse drag, touch swipe, trackpad where supported, and keyboard navigation must use the same carousel state.
7. **Bottle hover/focus:** hovering or keyboard focusing a bottle brings it forward, enlarges it, and rotates it toward a front-facing view. On touch devices, tap/focus provides the equivalent preview without requiring hover.
8. **Bottle selection:** clicking/tapping a bottle opens its product details in an in-place translucent smoked-glass overlay. The showroom remains visible, dimmed and softly blurred behind it.
9. **Collections:** five filters: All Collections (default), Discovery Series, Cult Series, Wild Series, Signature Series. Filtering changes the products in the same shelf; it does not create extra shelves or force a conventional category page.
10. **Desktop homepage:** compact header; editorial intro; one prominent floating shelf; collection filters directly beneath the shelf as the primary reference arrangement; compact footer visible at the bottom.
11. **Mobile homepage:** responsive single-shelf presentation; compact filter chips or a compact collection selector; fixed bottom navigation Option A: Home, Collections, World, Connect. The bottom bar must reserve layout space and never cover the shelf or purchase controls.
12. **Navigation:** Home, Collections, The World of Ruwah, Connect. Keep existing source-site labels as the starting vocabulary. Search and bag/cart controls remain in the header.
13. **Product details:** use the owner-provided IGNITE overlay reference as the primary detail layout: large bottle visual on the left (desktop) / upper section (mobile), product info and buying controls alongside/below, translucent panel, blurred showroom background, close control, size, quantity, price, Add to Cart and Buy Now.
14. **Footer:** desktop compact footer at the bottom of the viewport; mobile fixed bottom navigation (Option A). No conventional long footer that appears only after scrolling.
15. **Showroom scrolling:** normal homepage/showroom must fit the viewport without document-level vertical scrolling. Detail overlay, cart, and checkout may scroll internally when content requires it; accessibility takes precedence over a rigid lock.
16. **Other screens:** collections dropdown/filter state, The World of Ruwah, Connect, cart, checkout, order confirmation, loading/empty/error states.
17. **Commerce functionality:** unchanged from the prior approved scope. Preserve catalogue, variants, pricing, stock, cart, checkout, payment, shipping, order confirmation, administration and analytics. This revision changes the visual design, not the business workflows.
18. **Technology:** PHP + Laravel + MySQL; Bootstrap 5.3; Blade and existing Vite/build conventions; scoped CSS and modular/lightweight JavaScript for shelf, hover, carousel and glass overlay.
19. **Original website source:** eight supplied HTML snapshots are read-only reference evidence for content, product image URLs, page labels and legacy behavior. Do not copy the WordPress implementation.
20. **Data integrity:** generated mockup prices, product labels, fragrance notes and claims are illustrative only. Use verified catalogue/backend data.

## Superseded decisions
- Five-shelf / multi-shelf wooden cabinet: **cancelled**.
- Three bottles per each of five shelves: **cancelled**.
- Multiple independently controlled shelf carousels: **cancelled**; there is now one carousel on one shelf.
- Previous five generated cabinet/rack concept images: historical only; do not use as current design references.


## v1.5 owner-approved refinement — authoritative
21. **Shelf is locked:** The currently corrected slim floating shelf is approved. Do not alter its geometry, thickness, front fascia/lip, position, dimensions, z-index/layering, warm underside glow or bottle-base baseline. Do not revisit previous shelf fixes. New packshots must fit the existing shelf baseline; adapt image sizing/object-fit/container alignment, not shelf geometry.
22. **Background:** Change only the main showroom/page background to matte black / near-black (starting token `#090909`). Keep it matte and low-sheen; avoid strong brown/espresso gradients. Gold/champagne brand accents remain.
23. **Bottle halo:** Replace the excessive amber/gold bottle spotlights with very subtle neutral-grey oval/radial glows behind each bottle. Keep the glow diffuse, low-opacity and secondary to the actual packshot. Do not change shelf underglow, which remains warm gold.
24. **Owner product media:** `08_PRODUCT_ASSETS/` contains 10 bottle-only images and 7 matching bottle-with-box images, plus original JPEGs and automated transparent PNG draft cut-outs. Use bottle-only assets on the shelf. In product details, use the matching bottle-only image as primary and bottle-with-box as secondary gallery media. The three attar images remain unverified by name and have no matching box image.
25. **No structural/functional redesign:** The existing single-shelf layout, carousel, arrows, drag/swipe, hover/focus, product overlay, filters, header, footer, mobile navigation and existing ecommerce behaviours are already working/approved. Do not refactor or alter them during this update. This task focuses on product media, matte-black theme, subtle grey bottle halos and the additive manual bank-transfer checkout path.
26. **Payment method addition:** Preserve the current COD flow unchanged. Add a manual Bank Transfer option using the owner reference in `09_PAYMENT_SETUP/REFERENCE/`. The bank-transfer path must show order amount/reference and bank details, require a payment receipt screenshot upload, and hold the order for manual verification. Uploading proof alone must not mark the order paid. See `09_PAYMENT_SETUP/MANUAL_BANK_TRANSFER_PAYMENT_FLOW.md`.
27. **Payment details configuration:** Bank name/account title/account number must be configurable via the existing secure Laravel settings/configuration mechanism. The supplied screenshot is the transcription authority. Do not hardcode bank details into public templates/JavaScript or commit private environment values.
28. **Agent continuity:** Coding agents may alternate (including OpenCode and Qoder). Every new agent must inspect the current repository, Git/working-tree state, previous agent handoff/progress docs if present, and the complete v1.5 handoff before acting. The codebase is the source of truth for what is actually implemented. Preserve completed work and continue from the verified state; never restart or overwrite blindly.
