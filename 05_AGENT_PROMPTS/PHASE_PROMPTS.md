# RUWAH Coding Agent — Phase Prompts v1.5

Use these prompts after the master prompt. Execute in order and do not skip the exit gates.

## Phase 0 — Repository and source audit (no implementation edits)
Read `00_START_HERE/README_FIRST.md`, `PROJECT_DECISIONS.md`, the SRS/SDD, Theme Book, Strict UX Rules, UI/UX Guidelines and Master Prompt. Inspect the existing Laravel repository and report exact PHP/Laravel/MySQL/Bootstrap versions, Blade/Vite structure, routes, models, migrations, commerce integrations, tests and deployment conventions. Inspect all eight HTML snapshots and the approved single-shelf mockups/assets. Produce `docs/REVERSE_ENGINEERING_INVENTORY.md`, `docs/ARCHITECTURE_DECISIONS.md`, `docs/OPEN_QUESTIONS.md`, `docs/ASSET_SOURCE_INVENTORY.md` and an implementation plan. Do not edit application code or change dependencies in this phase.

## Phase 1 — Design tokens and shell
Implement the v1.4 theme book in centralized CSS variables. Build the responsive header, desktop compact footer, mobile fixed bottom navigation Option A, hero copy region, filter controls, arrow controls and single floating shelf shell. Use Bootstrap 5.3 with Blade and scoped custom CSS. Do not build a multi-shelf rack or conventional product grid. Preserve existing app conventions. Exit gate: desktop and mobile shell match the approved boards and fit the viewport.

## Phase 2 — Product carousel and bottle focus
Implement exactly one ordered product carousel on the single shelf. Preserve previous functionality: one-position slide, previous/active/next active window, left/right arrows, mouse drag, touch swipe, keyboard, non-looping boundaries and click-versus-drag threshold. Use a shared state model. Animate actual bottle translation/scale/opacity/depth so the user can see movement. Centre product is larger and forward; adjacent products recede. Add desktop hover and keyboard-focus forward/rotate-to-front preview. Ensure touch users have an accessible equivalent. Exit gate: all carousel acceptance tests pass.

## Phase 3 — Product details overlay
Implement the approved transparent smoked-glass product details overlay. The showroom remains mounted, visible, blurred and darkened. Use a translucent background, not parent opacity. Desktop: product image left, details/purchase controls right. Mobile: responsive near-full-screen overlay with internal scrolling if necessary. Close, Escape, safe backdrop dismissal, focus management and exact carousel/filter state restoration are required. Exit gate: all overlay tests pass.

## Phase 4 — Collection filtering and commerce
Implement All Collections (default), Discovery Series, Cult Series, Wild Series and Signature Series. Filtering changes the products in the same shelf; never create more shelves. Connect real Laravel product/variant data, size, price, stock, quantity, Add to Cart, Buy Now and checkout. Preserve current payment/shipping/cart/order logic. Never publish generated placeholder content. Exit gate: verified product-to-variant and purchase tests pass.

## Phase 5 — Secondary screens and responsive details
Implement Collections menu/dropdown, The World of Ruwah, Connect, cart, checkout, order confirmation, loading/empty/error states, and mobile navigation flows using the approved design system. Do not introduce a long-scroll homepage. Checkout/detail forms may scroll internally when needed. Exit gate: all desktop/mobile screens in the screen inventory are usable.

## Phase 6 — QA, performance and handover
Run build, lint, automated tests, responsive tests, keyboard/accessibility checks, reduced-motion checks, product image optimization, security checks and commerce regression. Verify no page-level scroll in the normal showroom at target breakpoints; ensure fixed bottom navigation does not cover content. Update `docs/IMPLEMENTATION_LOG.md`, `docs/CONTENT_VERIFICATION.md`, `docs/ASSET_SOURCE_INVENTORY.md`, `docs/OPEN_QUESTIONS.md` and the acceptance checklist. Supply screenshots or recording for homepage, filters, hover/focus, swipe, overlay, cart and checkout.

## Global rule for every phase
The current design is **one single floating shelf**. Any old documentation or mockup mentioning five shelves, multiple shelves, cabinet racks or one shelf per category is superseded and must not be implemented. Functionality and technology remain unchanged from the previous owner-approved scope.


## v1.5 — Cross-agent continuation and targeted update
Before Phase 0, read `00_START_HERE/AGENT_CONTINUITY_PROTOCOL.md` and the root `RUWAH_Coding_Agent_MASTER_PROMPT_v1.5.md`. The owner may switch between OpenCode, Qoder and other agents. Search for their handoff/progress notes if present, inspect Git and the full current codebase, verify all notes against code, and continue without restarting or overwriting completed work. The handoff contents may be extracted directly into the Laravel project root.

### Phase 0A — Cross-agent recovery audit
Inspect current project state, previous agent notes, Git diffs, tests and logs. Produce/update `docs/CONTINUATION_STATUS.md`. Establish exactly what is complete, partial, broken, not started or blocked. Do not edit application code until this audit is complete.

### Phase 1A — Product media mapping and integration
Inspect `08_PRODUCT_ASSETS/PRODUCT_ASSET_MAPPING.md`, all original JPEGs, all transparent draft PNGs and the contact sheet. Verify the mapping against current database product IDs/SKUs. Use bottle-only media on the shelf; use matching bottle-with-box media as secondary product detail gallery media. Preserve original images and visually QA cut-outs. Do not invent names for three unverified attar images. Do not change shelf geometry or carousel behaviour.

### Phase 1B — Matte-black and grey halo refinement
Apply matte-black near-black background (`#090909` starting point). Add subtle neutral-grey oval/radial halos behind individual bottles only. Remove strong amber bottle spotlights. Keep the shelf's existing warm gold underside glow and all other theme elements. Do not redesign layout.

### Shelf non-regression gate
The current slim floating shelf is approved and locked. Do not alter shelf dimensions, thickness, fascia, position, stacking, baseline, responsive sizing or glow. Compare before/after screenshots at identical viewports. Any unintended shelf change is a regression and must be reverted.

### Phase 4A — Manual Bank Transfer proof workflow
Read `09_PAYMENT_SETUP/MANUAL_BANK_TRANSFER_PAYMENT_FLOW.md` and owner reference image. Preserve COD unchanged. Add manual Bank Transfer as a separate path, using existing checkout/order services. Require secure private proof upload; after upload, set awaiting manual review, not paid. Only authorised admin verification marks payment paid. No new card gateway or broad backend rewrite. Test COD and Bank Transfer independently.

### Phase 6A — v1.5 regression and handoff
Update asset inventory, content verification, implementation log, continuation status and acceptance checklist. Provide screenshots for product-only shelf images, bottle+box detail gallery, matte-black background, grey halo, unchanged slim shelf, overlay, COD and Bank Transfer proof flow. Report transparent assets that failed QA and were replaced with originals.
