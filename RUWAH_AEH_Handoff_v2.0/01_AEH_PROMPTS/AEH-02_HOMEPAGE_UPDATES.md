# AEH-02 — Homepage Content, Navigation, Product Metadata and Footer

## Objective
Implement only the explicitly approved homepage content and navigation updates. Preserve the existing showroom and shelf exactly.

## Requirements
### Navigation
Home · Collections · World of RUWAH · Editorial · Connect. Editorial links to the Scent Stories blog page implemented in AEH-06.

### Hero copy
Use exact copy from Home Page.docx while retaining current layout: eyebrow `THE RUWAH SHOWROOM`; headline `Ruwah Fragrances`; supporting line `More than a fragrance. An expression of who you are.`; instruction `SELECT A FRAGRANCE TO DISCOVER ITS STORY`.

### Product metadata after the shelf/products
Replace the current collection/category heading area with the currently selected product's name, verified price, main notes and verified audience/gender label if available. The sample `Floral · Warm · Feminine for Females` is not universal. Pull all values from verified RUWAH product records. Update metadata as the selected product changes.

### Footer
Include Shipping & Delivery, Returns & Exchange, FAQs, Contact, Instagram, WhatsApp and Email. Closing line: `Presence, Refined. | © 2026 RUWAH FRAGRANCES`. Use actual configured contact URLs/addresses; do not fabricate.

## Steps
1. Audit existing homepage template/component/state and source data.
2. Map each nav destination; verify Editorial route resolves to Scent Stories.
3. Update copy only; preserve hero dimensions/positioning.
4. Replace only the below-product metadata area with data-bound product metadata.
5. Update compact footer links and responsive layout.
6. Verify desktop/mobile and selected-product state changes.

## Hard lock
Do not change shelf thickness, geometry, position, scale, z-index, warm glow, bottle baseline, carousel count/behaviour, arrows, filters or popup structure in this task.

## Acceptance criteria
- [ ] Navigation labels and destinations are correct; Editorial opens blog.
- [ ] Exact supplied hero copy is used.
- [ ] Existing hero composition remains intact.
- [ ] Metadata reflects the active product and verified data only.
- [ ] Notes/audience differ by product where the data says so.
- [ ] Footer includes all seven requested link categories and exact closing phrase.
- [ ] Shelf before/after geometry comparison shows no unintended change.
- [ ] Mobile footer/navigation do not overlap the shelf or controls.


## AEH execution contract
- Human defines WHAT; you independently determine HOW.
- Inspect existing code and data before deciding implementation.
- Preserve current working behaviour and user work.
- Plan, implement incrementally, test, debug, document and report evidence.
- Do not ask routine questions. Escalate only a blocking business ambiguity that cannot be resolved from project sources.
- Do not invent product/business facts.
- Record files changed, commands run, tests and outcomes.
