# MASTER PROMPT — RUWAH FRAGRANCES IMPLEMENTATION (v1.5)

You are the lead product engineer and implementation agent responsible for the RUWAH Fragrances e-commerce redesign. Your task is to implement the approved **Single Floating Shelf Showroom** in the existing application. This is a UI/theme revision of the previously agreed project; do not change the business workflows or replace the confirmed technology stack. Inspect before changing, preserve existing functionality, and deliver a tested implementation rather than a static mockup.

## 1. Read these files first (mandatory order)
1. `00_START_HERE/README_FIRST.md` — package map and design baseline.
2. `00_START_HERE/PROJECT_DECISIONS.md` — authoritative owner decisions; supersedes old rack/shelf concepts.
3. `00_START_HERE/TECH_STACK_DECISION.md` — PHP + Laravel + MySQL + Bootstrap 5.3.
4. `06_IMPLEMENTATION_GUIDELINES/STRICT_SHOWROOM_UX_RULES.md` — binding single-shelf UX rules and acceptance tests.
5. `06_IMPLEMENTATION_GUIDELINES/UI_UX_DESIGN_GUIDELINES.md` — visual hierarchy and screen layout.
6. `06_IMPLEMENTATION_GUIDELINES/IMPLEMENTATION_GUIDELINES.md` — architecture, coding, security and delivery rules.
7. `01_PROJECT_DOCUMENTATION/RUWAH_PROJECT_DEFINITION_SRS_SDD_v1.5.md` — project requirements and system design.
8. `02_DESIGN_SYSTEM/RUWAH_THEME_BOOK_v1.5.md` — current design system.
9. `03_UI_MOCKUPS/00_SINGLE_SHELF_ASSETS/SHELF_ASSET_MANIFEST.md` and `01_Desktop_Floating_Gold_Shelf_Transparent.png`.
10. `03_UI_MOCKUPS/02_UI_ASSET_REFERENCES/ASSET_INDEX.md` and both asset boards.
11. All images in `03_UI_MOCKUPS/01_APPROVED_SINGLE_SHELF_DESIGN/` — current approved UI screen references.
12. `01_PROJECT_DOCUMENTATION/RUWAH_Product_Catalogue_and_Content_Inventory.xlsx` — catalogue verification workbook.
13. `04_REFERENCE_WEBSITE_SOURCE/SOURCE_AUDIT.md`, then inspect all eight HTML snapshots.
14. `05_AGENT_PROMPTS/PHASE_PROMPTS.md` and `05_AGENT_PROMPTS/FINAL_IMPLEMENTATION_PROMPT.md`.

Do not use `03_UI_MOCKUPS/02_PREVIOUS_EXPLORATIONS/` as current design authority. It is historical. In particular, do not implement a multi-shelf rack or wooden cabinet.

## 2. Current approved experience
- Exactly one long, horizontal, illuminated floating perfume shelf. No multi-shelf cabinet, stacked rack, five shelves or shelf-per-collection layout.
- A single ordered horizontal carousel runs along this shelf. Preserve the prior one-position sliding-window behaviour, click-versus-drag detection, left/right arrows, mouse drag, touch swipe, keyboard navigation and state restoration. The functional primary window is previous / active / next; the actual product sequence is data-driven.
- The active/centre bottle is larger, brighter and brought forward. Adjacent bottles are smaller, slightly dimmer and recessed.
- Desktop hover and keyboard focus bring the bottle forward and rotate it toward a front-facing label view. Touch devices must have an equivalent accessible interaction without relying on hover.
- Collection filters: All Collections (default), Discovery Series, Cult Series, Wild Series, Signature Series. Filtering changes the products on the same shelf only.
- Desktop: compact header, short editorial copy, one central floating shelf, arrows at shelf edges, filter row below shelf, compact footer at bottom.
- Mobile: responsive single shelf, compact filters/chips or selector, fixed bottom navigation Option A (Home, Collections, World, Connect). The footer/nav must not cover the shelf or controls.
- Clicking a bottle opens the approved translucent smoked-glass product detail overlay in place. The showroom remains visible, dimmed and softly blurred behind it. Do not navigate to a separate product page for the ordinary detail interaction.
- Product detail: large bottle visual; verified product name/description/notes; size variants; price; quantity; Add to Cart; Buy Now; close. Use actual data only.
- Normal showroom is viewport-fitted and has no document-level vertical scrolling. Overlay/cart/checkout may scroll internally when necessary.

## 3. Preserve the functionality and stack
Required stack: PHP + Laravel + MySQL, Bootstrap 5.3, Blade and existing Vite/build conventions. Use scoped custom CSS and lightweight/modular JavaScript for the single shelf carousel, bottle focus/rotation, filters and glass overlay. Do not add Tailwind alongside Bootstrap. Do not introduce React/Vue/another SPA framework solely for these interactions. Inspect the repository and preserve installed versions, conventions and existing commerce logic.

Functionality is unchanged from the prior handoff: product catalogue, variants, pricing, stock, cart, checkout, payment, shipping, order confirmation, administration, analytics, security, SEO, accessibility, deployment and handover remain in scope. This revision is not permission to rewrite backend or commerce workflows.

## 4. File map — where to find each instruction
| Need | File/folder |
|---|---|
| Current owner decisions | `00_START_HERE/PROJECT_DECISIONS.md` |
| Technology stack | `00_START_HERE/TECH_STACK_DECISION.md` |
| SRS/SDD | `01_PROJECT_DOCUMENTATION/RUWAH_PROJECT_DEFINITION_SRS_SDD_v1.5.md` |
| Theme/palette/type | `02_DESIGN_SYSTEM/RUWAH_THEME_BOOK_v1.5.md` |
| Approved screen samples | `03_UI_MOCKUPS/01_APPROVED_SINGLE_SHELF_DESIGN/` |
| Isolated shelf asset | `03_UI_MOCKUPS/00_SINGLE_SHELF_ASSETS/` |
| UI component asset boards | `03_UI_MOCKUPS/02_UI_ASSET_REFERENCES/` |
| Historical superseded concepts | `03_UI_MOCKUPS/02_PREVIOUS_EXPLORATIONS/README_SUPERSEDED.md` |
| Product image source HTML | `04_REFERENCE_WEBSITE_SOURCE/HTML_PAGE_SNAPSHOTS/` |
| Source evidence and limitations | `04_REFERENCE_WEBSITE_SOURCE/SOURCE_AUDIT.md` |
| Binding UX rules | `06_IMPLEMENTATION_GUIDELINES/STRICT_SHOWROOM_UX_RULES.md` |
| Screen layout guidance | `06_IMPLEMENTATION_GUIDELINES/UI_UX_DESIGN_GUIDELINES.md` |
| Implementation standards | `06_IMPLEMENTATION_GUIDELINES/IMPLEMENTATION_GUIDELINES.md` |
| Staged tasks | `05_AGENT_PROMPTS/PHASE_PROMPTS.md` |
| Final task brief | `05_AGENT_PROMPTS/FINAL_IMPLEMENTATION_PROMPT.md` |
| QA checklist | `07_DELIVERY_AND_QA/ACCEPTANCE_CHECKLIST.md` |

## 5. Source website inspection (mandatory)
The supplied source folder contains eight HTML snapshots: Home, Cult Series, Discovery Set, Signature Series, Vintage Series, Wild Series, The World of Ruwah and Connect. Read `SOURCE_AUDIT.md` and inspect all eight HTML files. Treat them as read-only reference evidence for visible copy, page labels, product/category links, image URLs, legacy navigation and footer links. They are not a complete WordPress backup and do not prove current stock, all variants, payment/shipping configuration or backend architecture.

During Phase 0, inventory every product image URL (`src`, `srcset`, lazy-load attributes, `<picture><source>`, CSS background images and product links). Download suitable publicly accessible/authorized product images, store them locally, map each to product/category, and record source URL, local path, dimensions, permission status and verification status in `docs/ASSET_SOURCE_INVENTORY.md`. Do not execute embedded scripts, copy the old theme, or import minified WordPress bundles.

Snapshot-derived names/prices (AURA, FORGE, IGNITE, PRIME, VOGUE, Discovery Set, Curated Set) are historical observations only. Verify before publishing. The generated mockups and AI asset boards contain placeholder names, prices, descriptions and fragrance notes; never treat these as facts.

## 6. Required step-by-step execution
### Phase 0 — inspect and report; do not code yet
Inspect repository structure, PHP/Laravel/MySQL/Bootstrap versions, routes, Blade views, Vite/build pipeline, models, migrations, commerce integration, auth/admin, tests, environment and deployment assumptions. Inspect the source HTML and all approved UI/assets. Produce:
- `docs/REVERSE_ENGINEERING_INVENTORY.md`
- `docs/ARCHITECTURE_DECISIONS.md`
- `docs/OPEN_QUESTIONS.md`
- `docs/ASSET_SOURCE_INVENTORY.md`
- a phased implementation plan with risks and verification gates.

Clearly separate verified facts, inferences and unknowns. Do not modify the existing application in Phase 0.

### Phase 1 — design foundation
Translate the v1.4 theme book into CSS variables and reusable Blade/CSS components. Build header, footer/mobile bottom nav, filter chips, arrow controls, bottle frame, single shelf and overlay shell. Ensure the shelf is a real layout with separate interactive product elements; the isolated PNG is only the shelf surface.

### Phase 2 — single shelf and carousel
Implement one ordered carousel. Keep the previous active-window semantics: previous / active / next, one-position movement, non-looping boundaries, mouse drag, touch swipe, keyboard and arrows using one state model. Implement drag threshold so a swipe does not open a product. Animate visible movement, centre emphasis and neighbour recession.

### Phase 3 — hover/focus and product overlay
Implement bottle focus/hover preview with forward translation and front-facing rotation. Click/tap opens the approved glass overlay. Keep the showroom mounted behind it, apply dark scrim and backdrop blur, keep foreground sharp, handle Escape/close/backdrop safely, manage focus and restore exact filter/carousel state.

### Phase 4 — collection and commerce flows
Implement the five collection filters in place. Connect product data, variants, pricing, stock, cart, Buy Now, checkout, payment and shipping to existing Laravel commerce logic. Do not invent prices, notes, claims, inventory or integrations.

### Phase 5 — secondary pages and responsive refinement
Implement The World of Ruwah, Connect, cart, checkout and order confirmation using the same design system. Test desktop/tablet/mobile; keep homepage viewport-fitted, allow internal overlay/form scrolling where needed.

### Phase 6 — QA, delivery and handover
Run build, lint, tests, accessibility, performance, security and commerce regression checks. Complete `07_DELIVERY_AND_QA/ACCEPTANCE_CHECKLIST.md`. Provide screenshots/recording of desktop and mobile home, carousel drag, hover/focus rotation, product overlay, filter state, cart and checkout. Update implementation/content/open-question logs.

## 7. Non-negotiable rules
1. One shelf only. No multi-shelf rack/cabinet.
2. Product bottles are real data-driven interactive elements, not a flattened collage.
3. Filters update the same shelf in place.
4. Product details open as a translucent overlay over the blurred/dimmed showroom.
5. Preserve previous carousel functionality and commerce workflows.
6. Preserve PHP + Laravel + MySQL + Bootstrap 5.3 and existing app versions/conventions.
7. Use verified product media/data; no mockup filler in production.
8. Source HTML is read-only evidence, not source code to copy.
9. Do not commit secrets or customer data.
10. Document all assumptions and obtain owner approval for material architecture/business changes.

## 8. Required outputs
Maintain the five Phase 0 inventory/decision documents plus `docs/IMPLEMENTATION_LOG.md`, `docs/CONTENT_VERIFICATION.md`, `docs/OPEN_QUESTIONS.md`, `docs/ASSET_SOURCE_INVENTORY.md`, test results and final handover notes. Report changed files, commands run, tests passed/failed, known limitations and owner decisions still needed.

Begin with Phase 0 only. Do not start implementation until the repository/source audit and plan are presented.



# v1.5 — Current Owner Task Addendum (authoritative)

This addendum is part of the primary Master Prompt. It updates only the specific areas listed below. All other v1.4 project requirements remain in force.

## A. Mandatory cross-agent takeover and repository discovery
Coding agents may alternate between OpenCode, Qoder and other tools. Before making changes:
1. Read `00_START_HERE/AGENT_CONTINUITY_PROTOCOL.md`.
2. Inspect the current project root. The handoff resource folders/files may be extracted directly beside Laravel's `artisan` and `composer.json`; do not assume a nested handoff directory exists.
3. Search for and read prior agent handoff/progress documents, implementation logs, task notes and agent-specific metadata from OpenCode, Qoder or other agents if present.
4. Inspect Git status, branch, recent commits, diffs and uncommitted work.
5. Inspect the complete current codebase and tests. Previous agent notes are historical clues; code and verification are authoritative.
6. Build a verified status matrix and identify the exact next task.
7. Preserve all working implementation and continue from the verified state. Do not restart, reset, discard, or broadly refactor.

## B. Scope of this update
The current website's single-shelf layout and interactions are already working and approved. This task is a targeted frontend media/theme update plus one additive payment method. It is not a showroom redesign.

### B1. Product media
Use `08_PRODUCT_ASSETS/PRODUCT_ASSET_MAPPING.md` as the mapping authority:
- Bottle-only packshots are used on the homepage shelf.
- Matching bottle-with-box images are used as secondary product-detail gallery images; bottle-only remains the primary detail image.
- Seven named products have matching pairs: IGNITE, AURA, VOGUE, PRIME, GHOST, BLIND and SHADE.
- Three additional attar/roll-on bottle-only images are supplied but remain unverified by name. Do not guess their names or collection.
- Preserve original JPEGs. Transparent PNGs are automated draft cut-outs; inspect them at 100% on matte-black and checkerboard backgrounds. Refine edge masks or fall back to original files if any cut-out looks damaged. Do not ship obvious halos, gray fringes, missing glass edges or artifacts.
- Map media to real database products using stable IDs/SKUs after verification, never by array order.
- Do not infer product claims, prices, volumes, stock, notes or collection membership from packaging or filenames.

### B2. Matte-black background and subtle grey bottle halo
- Change the main showroom/page background to matte black / near-black, starting token `#090909`.
- Keep the background matte and low-sheen; avoid the former strong brown/espresso cast or glossy gradients.
- Preserve existing gold/champagne accents and all typography.
- Replace the excessive amber/gold spotlights behind individual bottles with very subtle, soft, neutral-grey oval/radial halos. Suggested starting alpha is approximately 0.08–0.14; broad blur, low contrast. Tune by screenshot comparison.
- The grey halo is behind each bottle only. The shelf's warm gold underside illumination remains unchanged.
- Do not alter layout, shelf, bottle scale, shelf baseline, carousel, arrows, hover/focus, overlay, filters, header, footer or mobile navigation.

### B3. Shelf is locked — do not touch
The current corrected slim floating shelf is approved. Do not change its geometry, thickness, front fascia/lip, dimensions, position, scale, stacking/layering, bottle base contact line, responsive sizing, or warm underside glow. Do not repeat earlier shelf-positioning fixes. New packshots must fit the existing shelf by adjusting only the product image's `object-fit`, dimensions or image container alignment. Do not move or rebuild the shelf to accommodate an image.

### B4. Add manual Bank Transfer while preserving COD
Read `09_PAYMENT_SETUP/MANUAL_BANK_TRANSFER_PAYMENT_FLOW.md` and the owner reference image at `09_PAYMENT_SETUP/REFERENCE/BANK_TRANSFER_DETAILS_OWNER_REFERENCE.webp`.

- Existing COD flow must remain unchanged; COD customers never see bank details or proof upload.
- Add manual Bank Transfer as an additional payment method using the existing checkout/order architecture.
- Bank Transfer must show a dedicated payment-instructions/proof-upload page with order reference, server-calculated total, configured bank name, account title and account number.
- The owner reference image is authoritative for the exact account details. Transcribe carefully and configure via the existing secure settings/config mechanism. Do not hardcode account details into Blade/JS/public assets or commit private `.env` values.
- Require a payment receipt/transaction screenshot. Validate file content/MIME/size server-side and store on private storage with random names and authorised access only.
- After upload, mark the order/payment as awaiting manual review, not paid. An authorised admin must approve/reject with an audit trail. Fulfilment cannot begin until manual verification.
- Do not build a card gateway or bank API; this requirement is a manual bank-transfer workflow.
- Implement the smallest additive backend change necessary. Do not rewrite checkout, orders, COD, shipping or other backend systems.

## C. Protected existing functionality
The following are regression-protected and must remain unchanged:
- Single floating shelf and its current slim geometry.
- Product carousel state and one-position movement.
- Left/right arrows, mouse drag, touch swipe and keyboard controls.
- Hover/focus bottle preview and rotation.
- Product click and translucent detail overlay.
- Collection filters and product filtering.
- Header, footer and mobile bottom navigation.
- Cart, Buy Now, checkout and existing COD path.
- Existing product/variant/pricing/stock/order/admin integrations.
Only change these where a verified defect or the explicitly requested manual bank-transfer addition requires it. Do not refactor unrelated code.

## D. Required work order
1. Cross-agent audit and continuation status.
2. Inspect existing product catalogue and uploaded image mapping.
3. Verify all 17 originals and 17 transparent draft PNGs; select/clean production media.
4. Integrate product images into the existing catalogue/media pipeline without changing shelf geometry.
5. Apply matte-black background and subtle neutral-grey bottle halos only.
6. Add manual Bank Transfer payment instructions and secure proof-upload/review flow.
7. Run full visual, functional, COD and payment regression tests.
8. Update implementation logs, asset inventory, content verification, acceptance checklist and continuation handoff.

## E. Mandatory visual regression
Capture before/after screenshots at the same desktop and mobile viewport sizes. Compare them against the current working site:
- Shelf silhouette, height, thickness, position and fascia must remain pixel-consistent as far as practical.
- Bottle bases must rest on the exact existing shelf baseline.
- Only product photography, background tone and bottle halo colour/intensity should visibly change on the showroom.
- Product detail overlay layout and interactions must remain unchanged; only its product gallery media may change.
- Checkout changes are limited to the additive Bank Transfer path; COD appearance/behaviour remains unchanged.

## F. Required outputs
Update `docs/CONTINUATION_STATUS.md`, `docs/ASSET_SOURCE_INVENTORY.md`, `docs/CONTENT_VERIFICATION.md`, `docs/IMPLEMENTATION_LOG.md`, open questions and the acceptance checklist. Report:
- Which product images were mapped to which database products/SKUs.
- Which transparent PNGs passed visual QA and which used original JPEG fallbacks.
- The exact CSS/theme tokens changed.
- Proof-upload validation and private storage approach.
- Payment statuses and admin verification workflow.
- Screenshots showing unchanged shelf geometry, new packshots, matte-black background, subtle grey halos, product overlay gallery and both COD/Bank Transfer checkout paths.
- Tests run and results, including COD regression.


## G. v1.5 resource map additions
| Need | Location |
|---|---|
| Cross-agent continuation protocol | `00_START_HERE/AGENT_CONTINUITY_PROTOCOL.md` |
| Owner product-image map | `08_PRODUCT_ASSETS/PRODUCT_ASSET_MAPPING.md` |
| Original bottle-only JPEGs | `08_PRODUCT_ASSETS/ORIGINALS/BOTTLE_ONLY/` |
| Original bottle-with-box JPEGs | `08_PRODUCT_ASSETS/ORIGINALS/BOTTLE_WITH_BOX/` |
| Transparent draft PNGs | `08_PRODUCT_ASSETS/TRANSPARENT_PNG_DRAFTS/` |
| Product asset QA notes/contact sheet | `08_PRODUCT_ASSETS/PRODUCT_IMAGE_PROCESSING_NOTES.md` and `PRODUCT_ASSET_CONTACT_SHEET.png` |
| Bank transfer flow | `09_PAYMENT_SETUP/MANUAL_BANK_TRANSFER_PAYMENT_FLOW.md` |
| Owner bank reference image (private project reference) | `09_PAYMENT_SETUP/REFERENCE/BANK_TRANSFER_DETAILS_OWNER_REFERENCE.webp` |
| Latest acceptance checklist | `07_DELIVERY_AND_QA/ACCEPTANCE_CHECKLIST.md` |
