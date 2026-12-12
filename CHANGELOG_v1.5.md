# Changelog — v1.5

## Owner-supplied product media
- Added 10 bottle-only original JPEGs for shelf packshots.
- Added 7 bottle-with-box original JPEGs for product-detail gallery use.
- Added 17 automated transparent PNG draft cut-outs, preserving all originals.
- Added exact product/image mapping for IGNITE, AURA, VOGUE, PRIME, GHOST, BLIND and SHADE.
- Added three attar bottle images with names explicitly left unverified.
- Added contact sheet, processing notes and original source ZIP archives.

## Visual theme refinement
- Main showroom background refined to matte black / near-black (`#090909` starting point).
- Bottle spotlights changed in specification to subtle neutral-grey oval/radial halos.
- Existing gold/champagne accents and warm shelf underside illumination preserved.
- Current slim floating shelf geometry, baseline, fascia, position and interactions are explicitly locked and must not be modified.

## Checkout/payment
- Added a manual Bank Transfer flow with order reference, configured bank details and required payment-proof screenshot upload.
- COD flow remains unchanged.
- Bank transfer proof is stored privately and requires manual admin verification; upload alone does not mark payment paid.
- Added owner-provided bank details screenshot as a private project reference.

## Cross-agent continuity
- Added mandatory protocol for OpenCode, Qoder and future coding-agent switches.
- New agents must inspect repository/Git state, previous agent handoff notes and current implementation before changing code.
- Added preservation/non-regression requirements and continuation status checkpoint.

## Preserved from v1.4
- Same folder structure and approved single floating shelf design.
- PHP + Laravel + MySQL + Bootstrap 5.3 stack.
- Existing carousel, arrows, drag/swipe, hover/focus, product overlay, collection filters, header/footer/mobile nav.
- Existing cart, checkout and COD functionality.
- Eight original HTML snapshots and prior project documentation.

## Implementation status (2026-12-10)

- **Done:** owner media derivatives for AURA / IGNITE / VOGUE / PRIME (bottle-only primary, bottle-with-box secondary), staging of GHOST / BLIND / SHADE derivatives, matte-black `#090909` tokens, neutral grey bottle halos, manual Bank Transfer backend (config, migration, instructions page, proof upload, private storage, token-guarded proof route, `ruwah:payment-review` CLI with audit trail), and 13 new feature tests.
- **Pending:** `npm run build` (new CSS/JS bundle), final desktop/mobile screenshots, deletion of the temporary `public/__run.php` runner.
- **Details:** `docs/CONTINUATION_STATUS.md`, `docs/IMPLEMENTATION_LOG.md` §Phase 7, `07_DELIVERY_AND_QA/ACCEPTANCE_CHECKLIST.md`.
