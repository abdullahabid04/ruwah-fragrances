# RUWAH Fragrances — New AEH Coding-Agent Handoff v2.0

**Target agent:** Google Antigravity  
**Method:** Autonomous Engineering Handoff (AEH)  
**Purpose:** Implement the newly approved RUWAH website updates as a continuation of the existing codebase.  
**Supersedes:** Nothing. This is a new, additive handoff; do not modify or replace the previous v1.5 handoff.

## Start here
1. Read `00_START_HERE/AEH_MASTER_PROMPT.md` completely.
2. Read the two owner documents in `02_OWNER_DOCUMENTS/`.
3. Review all eight screenshots in `03_VISUAL_REFERENCES/`. They are reference evidence, not production assets.
4. Execute the task prompts in dependency order from `01_AEH_PROMPTS/`. The master prompt coordinates them.

## Package contents
- One overarching AEH Master Prompt for Antigravity.
- Ten separate AEH task prompts, each with context, objective, discovery, plan, implementation steps, risks, tests, and measurable acceptance criteria.
- The exact two newly supplied owner documents.
- All eight screenshots supplied with the latest design discussion, retained as original WebP images and grouped by reference website/topic.
- A reference manifest with original upload filenames and intended interpretation.

## Key owner decisions captured
- Homepage single slim floating shelf is approved and locked. No redesign of the shelf.
- Collections page is the primary visual redesign, inspired by the first six Alice Scents screenshots; use RUWAH data, assets and brand only.
- The two Scent & Stories screenshots inspire RUWAH's Editorial blog page. **Editorial is the Scent Stories blog destination**, not a separate future page.
- The World of RUWAH page follows the supplied brand-content guide.
- Homepage popup receives an in-place Reviews view without page navigation/reload; left gallery remains visible.
- Checkout receives the supplied visual direction and a secure manual bank-transfer flow; COD remains unchanged.
- Cormorant Garamond + Manrope is the owner's final font choice. Existing black-and-gold palette remains.
- Product variants are expected to be 15 ml and 50 ml, but the agent must verify actual catalogue/database availability before implementing or displaying them.

## Important boundaries
- Do not copy Alice Scents / Scent & Stories product names, copy, prices, reviews, images, source code, or brand identity into RUWAH. These screenshots are layout/interaction references only.
- Do not use the Alice Scents example product “Dark Raven” in RUWAH.
- Do not invent fragrance notes, prices, variant availability, founder facts, reviews, shipping terms, bank details, or product claims.
- Do not change the approved homepage shelf geometry, thickness, fascia, placement, baseline, scale, layering, or warm underside glow.
- Preserve existing Laravel/PHP/MySQL/Bootstrap/Vite architecture and all working commerce/admin functions unless repository evidence proves a necessary, minimal change.
- Inspect the live repository, previous handoff, agent notes, git status and current implementation before changing anything. Do not reset, overwrite, or discard existing work.

## Suggested execution order
`AEH-00` Repository/source audit → `AEH-01` Shared design system → `AEH-02` Homepage → `AEH-03` Homepage popup reviews → `AEH-04` Collections page → `AEH-05` World of RUWAH → `AEH-06` Editorial blog → `AEH-07` Checkout/payment → `AEH-08` Variant/cart/checkout integration → `AEH-09` Regression, accessibility, responsive QA and delivery.

The master prompt is the orchestration authority. Task prompts are independently usable, but must be executed in the dependency order unless repository evidence justifies a documented adjustment.
