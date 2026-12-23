# AEH-03 — In-Place Reviews View in Existing Homepage Product Popup

## Objective
Add a Reviews mode to the existing homepage product popup while preserving its structure, styling, gallery and current product state.

## Behaviour contract
- Add a simple text link `Read Reviews` below Add to Cart / Buy Now. It must not look like a primary button.
- On click, change only the right-hand content panel to the review view. No reload, navigation, URL change, page change, form reset or popup close.
- Left-side product gallery/images remain visible and unchanged.
- Include product-specific heading, average rating, stars, distribution bars, review count and 2–3 review cards.
- Until real RUWAH reviews are available, use clearly labelled placeholder content; never copy third-party reviews or present placeholders as real customer statements.
- Review browsing is controlled: one review or a small group per step/scroll. Avoid large gestures skipping many cards.
- Include `Write a Review` using existing review capability.
- Back returns to the same product details view and same selected product/variant/quantity.

## Discovery and steps
1. Inspect popup DOM/component and state management.
2. Inspect review migrations, models, moderation/admin workflow, routes and authorization. Reuse existing review system; do not duplicate schema.
3. Define explicit details/reviews view state scoped to the currently open product.
4. Implement accessible text link, transition, review summary and controlled list.
5. Implement Back state restoration.
6. Connect genuine reviews only where approved/available; otherwise keep placeholders clearly identified.
7. Test mouse, touch, keyboard and reduced motion.

## Acceptance criteria
- [ ] Popup opens and closes exactly as before.
- [ ] Read Reviews does not reload, navigate, change URL or close popup.
- [ ] Left gallery remains visible and unchanged.
- [ ] Only right panel changes to reviews.
- [ ] Rating summary and cards are product-specific; placeholder data is visibly marked.
- [ ] Controlled scrolling/step behaviour prevents skipping many reviews.
- [ ] Back restores same product details and selected state.
- [ ] Existing review schema/workflow reused; no duplicate table.
- [ ] Keyboard and mobile interaction work.


## AEH execution contract
- Human defines WHAT; you independently determine HOW.
- Inspect existing code and data before deciding implementation.
- Preserve current working behaviour and user work.
- Plan, implement incrementally, test, debug, document and report evidence.
- Do not ask routine questions. Escalate only a blocking business ambiguity that cannot be resolved from project sources.
- Do not invent product/business facts.
- Record files changed, commands run, tests and outcomes.
