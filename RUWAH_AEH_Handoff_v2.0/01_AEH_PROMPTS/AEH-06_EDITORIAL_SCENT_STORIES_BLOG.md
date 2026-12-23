# AEH-06 — Editorial / Scent Stories Blog Page

## Objective
Implement the RUWAH Editorial destination as the Scent Stories blog page, inspired by the last two supplied Scent & Stories screenshots. There is no separate future Editorial page.

## Reference interpretation
Review `03_VISUAL_REFERENCES/02_SCENT_STORIES_EDITORIAL_BLOG/`. Use page composition and layout ideas only. Do not copy third-party articles, images, logo, brand text or product data.

## Requirements
- Header navigation label `Editorial` opens this blog page.
- Page is branded as RUWAH/Scent Stories.
- Create 2–3 relevant placeholder articles for launch scaffolding; label them as editorial placeholders/drafts in admin/content records as appropriate. Examples may cover fragrance education, scent profiles, application or fragrance terminology, but write original RUWAH copy.
- Featured article image for `What is Sillage in Perfume` should be wide and rectangular/landscape, materially wider than the narrow half-page treatment in the reference screenshot. Use a RUWAH-owned/licensed image or a clearly identified temporary image placeholder.
- Move `Explore More` to the very bottom. Under it, place tags and one filter in a single horizontal row. Preserve a single-line presentation where practical; on narrow screens use a controlled horizontal scroller rather than awkward wrapping into multiple rows/columns.
- Otherwise keep the supplied reference's overall editorial structure and restrained visual rhythm.

## Steps
1. Inspect existing blog routes/content models/CMS/admin. Reuse them if present.
2. Review both screenshots and identify page hierarchy, featured post, list/grid and filter placement.
3. Implement Editorial route/nav destination.
4. Build featured article and 2–3 original placeholder cards.
5. Widen featured image region and preserve responsive crop.
6. Place Explore More last; arrange tags/filter in one horizontal row with mobile overflow behaviour.
7. Test route, cards, filter interaction, empty state and mobile layout.

## Acceptance criteria
- [ ] Editorial nav opens Scent Stories.
- [ ] No separate Editorial placeholder page exists.
- [ ] 2–3 original RUWAH-relevant placeholder posts exist and are clearly draft/placeholder.
- [ ] Featured image is landscape/rectangular and visibly wider than reference's narrow half-page presentation.
- [ ] Explore More is at the bottom.
- [ ] Tags and filter are one horizontal row on desktop; controlled overflow on mobile.
- [ ] No third-party content/images/brand assets copied.


## AEH execution contract
- Human defines WHAT; you independently determine HOW.
- Inspect existing code and data before deciding implementation.
- Preserve current working behaviour and user work.
- Plan, implement incrementally, test, debug, document and report evidence.
- Do not ask routine questions. Escalate only a blocking business ambiguity that cannot be resolved from project sources.
- Do not invent product/business facts.
- Record files changed, commands run, tests and outcomes.
