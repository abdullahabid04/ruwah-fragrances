# AEH-08 — Product Size Variants and End-to-End Commerce Consistency

## Objective
Ensure size/variant selection and variant-specific pricing remain consistent across homepage popup, Collections details, cart, checkout and order records.

## Owner direction
Expected sizes are 15 ml and 50 ml. The owner clarified that a 40 ml mention was a mistake. However, actual availability must be confirmed against the live RUWAH catalogue/database before display.

## Steps
1. Inspect product variants, SKU/stock/prices and historical order representation.
2. Verify which products truly have 15 ml and/or 50 ml variants. Do not create variants or prices based on assumption.
3. Confirm selected variant state on homepage popup and Collections detail.
4. Ensure Add to Cart and Buy Now submit product ID + variant ID and server validates availability/price.
5. Ensure cart lines distinguish variants and display correct variant price.
6. Ensure checkout totals and order records preserve selected variant and server-calculated price.
7. Test changing size after quantity selection, removing/updating cart lines, out-of-stock variants and stale client prices.

## Guardrails
Do not trust client price. Do not rewrite historical order lines. Do not silently alter existing SKU/stock. Do not show unavailable sizes.

## Acceptance criteria
- [ ] Variant availability verified from source data.
- [ ] Only available variants displayed.
- [ ] Variant selection updates displayed price.
- [ ] Add to Cart/Buy Now carry selected variant.
- [ ] Cart line identity includes correct variant.
- [ ] Checkout/order total is server-calculated and correct.
- [ ] Historical orders remain intact.
- [ ] Tests cover valid, unavailable and tampered variant/price requests.


## AEH execution contract
- Human defines WHAT; you independently determine HOW.
- Inspect existing code and data before deciding implementation.
- Preserve current working behaviour and user work.
- Plan, implement incrementally, test, debug, document and report evidence.
- Do not ask routine questions. Escalate only a blocking business ambiguity that cannot be resolved from project sources.
- Do not invent product/business facts.
- Record files changed, commands run, tests and outcomes.
