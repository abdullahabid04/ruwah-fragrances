# RUWAH Acceptance Checklist — Single Shelf v1.4

## Visual / homepage
- [ ] Exactly one floating horizontal shelf is rendered.
- [ ] No multi-shelf rack, cabinet, stacked shelves or separate collection shelves.
- [ ] Desktop header, single shelf, arrows, filters and compact footer fit the viewport.
- [ ] Mobile header, single shelf, filters and fixed bottom navigation Option A fit without overlap.
- [ ] All Collections is selected by default.
- [ ] Four collection filters update the same shelf in place.

## Carousel / bottle interaction
- [ ] One ordered carousel supports left/right arrows, mouse drag, touch swipe and keyboard.
- [ ] One-position sliding and non-looping boundary behaviour work.
- [ ] Centre/active bottle is larger and forward; adjacent bottles are smaller/recessed.
- [ ] Hover/focus previews front-facing bottle orientation.
- [ ] Drag and click are distinguished; a swipe does not open product details.
- [ ] Carousel state and collection filter are preserved when overlay closes.

## Product details overlay
- [ ] Product click opens in-place translucent glass overlay.
- [ ] Showroom remains visible behind it, dimmed and blurred.
- [ ] Overlay content remains crisp; fallback works without backdrop-filter.
- [ ] Desktop uses large product visual left and details/actions right.
- [ ] Mobile uses a responsive near-full-screen panel with internal scrolling as needed.
- [ ] Close, Escape, safe backdrop dismissal and focus restoration work.

## Product and commerce
- [ ] Product images and details use verified source/backend data.
- [ ] Variant/size updates SKU, price and stock correctly.
- [ ] Quantity validation works.
- [ ] Add to Cart and Buy Now use existing Laravel commerce services.
- [ ] Cart totals and stock are validated server-side.
- [ ] Checkout, payment, shipping, order confirmation and order administration work as configured.
- [ ] No mockup filler, generated product labels or invented claims appear in production.

## Engineering / release
- [ ] PHP + Laravel + MySQL and Bootstrap 5.3 are preserved.
- [ ] Existing repository conventions and integrations are respected.
- [ ] No Tailwind added alongside Bootstrap.
- [ ] Build/lint/tests pass or failures are documented.
- [ ] Keyboard, focus, contrast and reduced-motion requirements pass.
- [ ] Images are optimized and layout shift controlled.
- [ ] Secrets/customer data are not committed.
- [ ] Implementation log, content verification, asset inventory and open questions are current.
- [ ] Desktop/mobile screenshots or recording supplied.

## v1.5 — Product media and theme
- [ ] 10 bottle-only originals retained and mapped; 7 bottle-with-box originals retained and mapped.
- [ ] Product mapping verified against actual catalogue IDs/SKUs.
- [ ] Three attar image names remain unverified until owner/catalogue confirmation.
- [ ] Transparent PNG cut-outs visually inspected over matte-black and checkerboard; defects corrected or original fallback used.
- [ ] Homepage shelf uses bottle-only product images.
- [ ] Product detail gallery uses matching bottle-only primary and bottle-with-box secondary images where available.
- [ ] Main background is matte black / near-black.
- [ ] Bottle halos are subtle neutral-grey ovals/radials; strong amber bottle spotlights removed.
- [ ] Existing gold accents and warm shelf underside glow remain.

## v1.5 — Shelf and interaction non-regression
- [ ] Existing slim shelf geometry, thickness, fascia, position, z-index, baseline and responsive dimensions remain unchanged.
- [ ] No shelf redesign or new shelf offset introduced to accommodate new packshots.
- [ ] Carousel, arrows, drag/swipe, hover/focus, product click, overlay, filters, header, footer and mobile nav remain working and unchanged.
- [ ] Before/after screenshots at identical desktop and mobile viewport sizes prove shelf geometry is preserved.

## v1.5 — Manual Bank Transfer
- [x] Existing COD path remains unchanged and does not request proof.
- [x] Bank Transfer is offered as a separate payment method.
- [x] Dedicated instructions page shows order reference, server-calculated amount and configured bank details.
- [x] Payment screenshot is required for Bank Transfer proof submission.
- [x] Upload is validated server-side and stored privately.
- [x] Proof access is restricted to order owner via token; reviewers use CLI/private storage.
- [x] Upload moves order/payment to awaiting manual review, not paid.
- [x] Admin approval/rejection is auditable (`payment_reviews` + `reviewed_by`/`reviewed_at`).
- [x] Fulfilment is blocked until manual payment verification (`Order::isFulfilmentReady()`).
- [x] COD and existing commerce regression tests pass.

## v1.5 — Verification status (2026-12-10)

Evidence: `php artisan test` → 32 passed / 200 assertions; `vendor/bin/pint --test` → passed; bank-transfer instructions page rendered over HTTP for order `RUW-20261210-DEMO01` showing order reference, `PKR 3,800`, Bank Alfalah, `SHUJA UR REHMAN`, `09561006807744` and the receipt upload control.

| Item | Status |
| --- | --- |
| Owner bottle-only / bottle-with-box derivatives generated and QA'd over matte black + checkerboard | Done |
| Media mapped to AURA, IGNITE, VOGUE, PRIME by slug; base ratios re-measured | Done |
| GHOST / BLIND / SHADE derivatives staged but not seeded (no catalogue data) | Done — owner decision pending |
| Attar images not derived (names unverified) | Done — owner decision pending |
| Matte-black tokens and neutral grey halos applied in source | Done |
| Bank Transfer backend, upload, storage, review command, audit trail | Done |
| Automated regression coverage | Done |
| `npm run build` (new CSS/JS bundle) | **Pending — host shell unavailable, Node CSPRNG failure** |
| Desktop/mobile before/after screenshots incl. shelf geometry comparison | **Pending — requires the build and a running server** |
| Visual pass on payment page styling and client-side preview | **Pending — requires the build** |
| Delete `public/__run.php` temporary runner | **Pending — requires a working shell** |

Do not sign v1.5 off as visually complete until the three pending rows above are resolved. The shelf itself is unchanged, so the existing v1.4 baselines in `docs/screenshots/` remain valid evidence for non-regression of shelf geometry, carousel, overlay and filters.
