# AEH-04 — Collections Page Redesign (Alice Scents Visual Reference)

## Objective
Build the separate RUWAH Collections page using the first six supplied screenshots as layout/interaction inspiration. This is the primary visual redesign. Do not apply it to the homepage.

## Reference interpretation
Review `03_VISUAL_REFERENCES/01_ALICE_SCENTS_COLLECTION_PRODUCT/`. Screens show a hero, collection listing/grid, product detail with gallery, and reviews. These are not RUWAH content or assets.

## Required layout
- Collections hero image at top. Collection headings and product cards must be visible immediately below the hero on initial load; avoid an oversized hero or blank gap that pushes content below the fold.
- Desktop: four product cards per row maximum. Group by RUWAH series. Each series: heading, one row of up to four products, separator, next series. Show actual count available per series (2, 3, 4 etc.).
- Use only verified RUWAH series/product data.
- Card Add to Cart adds directly using correct variant/default rules. Product click opens product details.
- Product details should reflect reference interaction and show verified description/details, gallery, available size variants, variant price, quantity, Add to Cart, Buy Now and reviews.
- Gallery target may visually support five image positions. RUWAH currently has two genuine poses per perfume: use the two real photos and three visibly temporary placeholders only if needed for layout; never use third-party images.
- Review placeholders must be explicitly marked until genuine RUWAH reviews are available.

## Steps
1. Audit collection/product data and current routes.
2. Map series and product counts from database, not assumptions.
3. Build compact hero with content visible at top.
4. Build series sections with responsive product cards (four columns desktop; fewer at smaller widths).
5. Implement card Add to Cart and product detail interaction using existing commerce services.
6. Build image gallery with genuine RUWAH assets plus clearly labelled placeholders if required.
7. Add product details/reviews, preserving placeholder provenance.
8. Test responsive layout, empty series, 1–4 products, and long product names.

## Guardrails
Never import Alice Scents/Dark Raven product name, image, price, reviews, copy, or code. Do not change homepage shelf.

## Acceptance criteria
- [ ] Collections page is distinct from homepage.
- [ ] Hero does not push collection headings/cards out of initial viewport unnecessarily.
- [ ] Desktop grid is four columns maximum and series grouped with separators.
- [ ] Actual product counts and series mapping are database-driven.
- [ ] Add to Cart works and adds correct RUWAH product/variant.
- [ ] Product click opens correct product details.
- [ ] Gallery uses RUWAH images only; placeholders are visibly temporary.
- [ ] Reviews are genuine or clearly labelled placeholders.
- [ ] Responsive grid and accessible controls verified.


## AEH execution contract
- Human defines WHAT; you independently determine HOW.
- Inspect existing code and data before deciding implementation.
- Preserve current working behaviour and user work.
- Plan, implement incrementally, test, debug, document and report evidence.
- Do not ask routine questions. Escalate only a blocking business ambiguity that cannot be resolved from project sources.
- Do not invent product/business facts.
- Record files changed, commands run, tests and outcomes.
