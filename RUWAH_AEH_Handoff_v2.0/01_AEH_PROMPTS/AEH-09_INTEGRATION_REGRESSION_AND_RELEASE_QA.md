# AEH-09 — Integration, Regression, Accessibility and Release QA

## Objective
Validate the completed handoff as one coherent RUWAH experience and prove that existing functionality was preserved. This task is not a substitute for the focused tests in earlier tasks; it is the final integration gate.

## Test matrix
- Homepage: exact copy, nav, metadata, footer, shelf lock, carousel/filter state.
- Navigation: Editorial opens blog; World opens brand page; Collections opens redesigned collection page.
- Popup: Read Reviews changes only right side; gallery remains; Back restores details; no reload/URL change.
- Collections: hero-to-grid fold, four-column desktop grouping, actual series counts, product detail, gallery placeholders, Add to Cart.
- World: all guide sections, correct order and quote.
- Editorial: 2–3 draft posts, wide featured image, Explore More bottom, one-row tags/filter.
- Variants: 15/50 ml only where present, correct price propagation to cart/checkout/order.
- Checkout: COD unchanged; manual bank transfer pending state, private proof, admin approval/rejection and access control.
- Responsive: mobile/tablet/desktop, keyboard, touch, focus, reduced motion.
- Security/performance: no secrets, no public proof URLs, no console errors, image optimisation, layout stability.

## Steps
1. Run all focused tests from AEH-01 through AEH-08.
2. Run full automated test suite and production build.
3. Perform manual end-to-end journeys with test data.
4. Compare homepage shelf before/after at matching viewport dimensions.
5. Verify no third-party content or imagery was imported.
6. Review database migrations and rollback strategy.
7. Review git diff for secrets, unrelated files and generated artifacts.
8. Update docs, changelog, task board and deployment checklist.
9. Capture screenshots for all major desktop/mobile states.

## Acceptance criteria
- [ ] All prior task acceptance criteria pass or have a documented, evidence-backed blocker.
- [ ] Existing COD and admin workflows pass regression.
- [ ] Homepage shelf remains unchanged.
- [ ] Editorial navigation and blog route are correct.
- [ ] No Alice Scents/Scent & Stories content is presented as RUWAH content.
- [ ] Tests/build results are real and recorded.
- [ ] No secret, unsafe file permission, public proof exposure or destructive migration introduced.
- [ ] Visual evidence captured at desktop and mobile sizes.
- [ ] Git diff reviewed; no unrelated/destructive changes.
- [ ] Final report includes changed files, test matrix, limitations and safe deployment steps.


## AEH execution contract
- Human defines WHAT; you independently determine HOW.
- Inspect existing code and data before deciding implementation.
- Preserve current working behaviour and user work.
- Plan, implement incrementally, test, debug, document and report evidence.
- Do not ask routine questions. Escalate only a blocking business ambiguity that cannot be resolved from project sources.
- Do not invent product/business facts.
- Record files changed, commands run, tests and outcomes.
