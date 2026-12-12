# RUWAH Fragrances — Coding Agent Handoff v1.5

This is the updated implementation handoff for the approved **Single Floating Shelf Showroom**. The previous resource-set structure is retained so the owner can replace only updated files in an existing workspace. This version updates owner-supplied product media and a small matte-black/grey-halo visual refinement while preserving the approved shelf and all existing showroom interactions. It adds a manual Bank Transfer proof workflow; the existing COD path and technology stack remain unchanged.

## Mandatory reading order
1. `RUWAH_Coding_Agent_MASTER_PROMPT_v1.5.md` — primary coding-agent instructions.
2. `00_START_HERE/AGENT_CONTINUITY_PROTOCOL.md` — cross-agent takeover procedure for OpenCode/Qoder/other agents.
3. `00_START_HERE/PROJECT_DECISIONS.md` — latest owner-approved decisions.
4. `06_IMPLEMENTATION_GUIDELINES/STRICT_SHOWROOM_UX_RULES.md` — binding single-shelf rules and locked shelf constraints.
5. `06_IMPLEMENTATION_GUIDELINES/IMPLEMENTATION_GUIDELINES.md` — implementation, preservation and security rules.
6. `01_PROJECT_DOCUMENTATION/RUWAH_PROJECT_DEFINITION_SRS_SDD_v1.5.md` — project requirements and system design.
7. `02_DESIGN_SYSTEM/RUWAH_THEME_BOOK_v1.5.md` — matte-black theme and visual tokens.
8. `08_PRODUCT_ASSETS/PRODUCT_ASSET_MAPPING.md` and `PRODUCT_IMAGE_PROCESSING_NOTES.md` — product media mapping and transparent PNG QA.
9. `09_PAYMENT_SETUP/MANUAL_BANK_TRANSFER_PAYMENT_FLOW.md` and `09_PAYMENT_SETUP/REFERENCE/` — bank transfer proof flow and owner reference.
10. `03_UI_MOCKUPS/01_APPROVED_SINGLE_SHELF_DESIGN/` and shelf asset manifests — current approved design.
11. `03_UI_MOCKUPS/02_PREVIOUS_EXPLORATIONS/README_SUPERSEDED.md` — historical concepts not to implement.
12. `01_PROJECT_DOCUMENTATION/RUWAH_Product_Catalogue_and_Content_Inventory.xlsx` — structured catalogue verification workbook.
13. `04_REFERENCE_WEBSITE_SOURCE/SOURCE_AUDIT.md`, then all eight HTML snapshots — read-only legacy content/media reference.
14. `05_AGENT_PROMPTS/PHASE_PROMPTS.md` and `RUWAH_Final_Implementation_Prompt_v1.5.md` — staged execution and final task.

## Current visual baseline
- One illuminated floating horizontal shelf; no cabinet and no stacked shelves. The current slim shelf geometry is locked and must not be altered.
- Matte-black near-black showroom background with very subtle neutral-grey oval bottle halos; gold accents and warm shelf underside glow remain.
- One horizontal bottle carousel, left/right arrows at the shelf edges, mouse/touch/keyboard support.
- Centre/active bottle larger, brighter and forward; adjacent bottles smaller and recessed.
- Hover/focus previews bottle orientation; click/tap opens product details.
- Product details use the approved translucent glass overlay over a dimmed/blurred showroom.
- Filters: All Collections (default), Discovery Series, Cult Series, Wild Series, Signature Series.
- Desktop compact footer; mobile fixed bottom navigation Option A.
- Main showroom is viewport-fitted and does not use conventional document-level vertical scrolling. Internal detail/cart/checkout scrolling is allowed when necessary.

## Functionality remains unchanged
Preserve the existing commerce/application scope and COD flow. Add only the specified manual Bank Transfer proof-upload and admin-verification path. Do not rewrite the backend or change unrelated business workflows.

## Markdown policy
All project documentation, design specifications, implementation guides and prompts are supplied as Markdown (`.md`). The catalogue workbook remains `.xlsx` for structured data entry; source website snapshots remain `.html`; visual references/assets remain `.png`. No DOCX or PDF files are included. Owner product originals, transparent PNG draft cut-outs and the owner bank reference image are included in their dedicated resource folders.

## Data integrity
The supplied HTML snapshots expose some historical page content and image URLs, but do not prove current prices, inventory, variants, payment/shipping setup or backend configuration. Generated mockup labels, prices and fragrance notes are placeholders. Verify every commercial fact before publishing.


## v1.5 current update scope
- Matte-black showroom background; preserve the gold brand accents.
- Very subtle neutral-grey oval/radial bottle halos; remove excessive amber bottle spotlights. Keep the shelf's warm gold underside glow.
- Use owner-supplied bottle-only images for shelf packshots and matching bottle-with-box images in product detail galleries.
- The currently approved slim floating shelf is locked. Do not change its dimensions, position, thickness, fascia, baseline, layering or interactions.
- Add manual Bank Transfer with payment-proof upload and manual verification. COD remains unchanged.
- The rest of the current structure and functionality must be preserved.

## Agent changes / continuation
The project may be worked on by different coding agents. Read `AGENT_CONTINUITY_PROTOCOL.md`, inspect current code/Git state and previous agent handoff notes (including OpenCode and Qoder notes if present) before editing. The actual repository is authoritative; do not restart or overwrite blindly.
