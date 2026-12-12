# RUWAH Continuation Status

> **Superseded for v1.5.** The current checkpoint is `docs/CONTINUATION_STATUS.md`. This file documents the v1.4 delivery and remains accurate for the showroom, carousel, overlay, filters, cart and COD behaviour, all of which were preserved unchanged in v1.5.

- Audit checkpoint: `2026-11-29T23:29:52+05:00`
- Recovery and verification completed: `2026-11-30`
- Targeted bottle/shelf correction completed: `2026-11-30`
- Slim-shelf restoration completed: `2026-11-30`
- Project root: `D:\PROJECTS\Websites\ruwah-fragrances`
- Resource version: v1.4
- Continuation prompt: v1.1
- Version control: no Git repository, branch, commit history, or working-tree diff is available.
- Credential handling: no `.env` values were read or reproduced. Configuration was reviewed through `.env.example`, source structure, and non-secret runtime facts. No credentials or customer data are included in this report.

## Audit Summary

The Laravel application and complete v1.4 handoff resource set coexist at the project root. The previous implementation had already migrated the showroom from the superseded five-shelf cabinet to one floating shelf and a three-position carousel while preserving the Eloquent catalogue, session cart, server-side price/stock validation, and transactional order backend.

The recovery audit found unfinished variant availability, test isolation, approved shelf-art integration, mobile overlay geometry, development-route cleanup, and documentation. Those implementation gaps have now been corrected and verified locally. The approved v1.4 single-shelf experience is complete for the existing showroom, cart, order-for-review checkout, and contact scope.

A subsequent owner screenshot review found the bottles visually sinking into the shelf. The cause was the full shelf artwork painting in front of the bottle window, combined with a single image-base ratio and adjacent-depth scaling pivoted at the shelf underside. Per-product measured base ratios and a shared contact line corrected bottle placement, but the preserved broad artwork still rendered as a thick platform.

The owner then supplied the previous approved slim-ledge screenshot as the target. No older slim-shelf CSS or asset survives in the project, and the isolated source PNG itself depicts the broad platform. The current implementation therefore reuses the same approved WebP in one slim artwork layer, removes the duplicate foreground fascia, and reduces the responsive shelf box to 8–15 px. Bottle media height is compensated by the removed shelf depth so product scale remains stable while the complete bottles sit on the slim upper surface. At the 1919×915 reference viewport, the ledge measures 14.2 px and the bottle base aligns within 0.02 px of its contact line. No branding, layout, imagery, carousel, filter, overlay, or commerce behaviour was redesigned.

Commercial catalogue values remain source-observed development data pending owner verification. No production-approved SKU catalogue, real stock quantities, volume variants, bundle rules, payment provider, shipping/tax rules, production MySQL details, or admin workflow were supplied.

## Verified Runtime

| Item | Result |
| --- | --- |
| PHP | 8.2.29 |
| Composer | 2.8.11; manifest validation passed |
| Laravel | 12.71.0 |
| Bootstrap | 5.3.8 |
| Vite | 6.4.6 |
| Node.js / npm | v24.14.1 / 11.11.0 |
| Local verification database | SQLite, isolated under `storage/framework/testing` |
| Intended production database | MySQL; production connection details unavailable |
| PHPUnit configuration | In-memory SQLite with `RefreshDatabase` and self-contained catalogue seeding |

## Task-Status Matrix

| Requirement | Status | Evidence / Remaining Work |
| --- | --- | --- |
| v1.4 resource review | Verified complete | Required prompts, decisions, design references, catalogue workbook, source snapshots, manifests, and acceptance materials reviewed. |
| Runtime and dependencies | Verified complete | Required stack installed; Composer validation and production build pass. |
| Single-shelf structure | Verified complete | One physical shelf, one slim artwork layer, and one track at desktop/mobile/tablet/small-mobile; no document-level showroom scrolling. |
| Slim-shelf restoration | Verified complete | Approved WebP reused in one 8–15 px responsive ledge; oversized platform and duplicate fascia removed; 1919×915 reference ledge measures 14.2 px. |
| Bottle-to-shelf contact and layering | Verified complete | Every visible bottle base aligns to the slim shelf upper surface; the shelf remains in front only at the contact line across all products, responsive sizes, hover/focus, touch, and reduced motion. |
| Three-position carousel | Verified complete | Arrows, Home/End/Arrow keys, mouse drag, touch swipe, horizontal wheel, one-position movement, boundaries, and click suppression pass. |
| Five top-level filters | Verified complete | All Collections default plus Discovery, Cult, Wild, and Signature filters return correct counts and preserve state. |
| Glass product overlay | Verified complete | Open/close, mounted blurred background, desktop/mobile layout, focus trap/restoration, Escape, backdrop, pushState/back/forward, and deep-link close pass. |
| No-backdrop-filter fallback | Implemented, not verified | Fallback CSS exists; manual legacy-browser check remains. |
| Variant/size selection | Verified complete | SSR and JavaScript expose real active variants and synchronize submitted ID, price, label, stock, and quantity limits. |
| Inactive-variant filtering | Verified complete | Service excludes inactive options and feature tests cover the no-active-variant case. |
| Stock display accuracy | Verified complete | Untracked out-of-stock variants now have zero purchasable quantity; unavailable purchase controls are disabled. |
| Empty active-variant display | Verified complete | No fake `PKR 0` or fake Standard payload; JSON-LD offers are conditional. |
| Approved shelf asset | Verified complete | Approved transparent PNG remains the source of the 2100×250 alpha-preserving WebP; the existing artwork is compressed into one slim ledge layer rather than replaced; desktop/mobile visually inspected. |
| Mobile overlay geometry | Verified complete | 390×844 glass layer ends at 844; panel ends at approximately 831; details scroll internally. |
| Session cart | Verified complete | Server pricing/stock, selected variant, increment, decrement, removal, and post-order clearing pass. |
| Checkout and orders | Verified complete | Validation, transactional review order, immutable snapshots, stock decrement, zero shipping pending review, unpaid status, and token-protected confirmation pass. |
| Contact form | Verified complete | Browser submission and isolated database persistence pass; no email is sent. |
| Navigation product counts | Verified complete | Inactive products are excluded and regression-tested. |
| Product-specific set taglines | Verified complete | Unsupported Discovery/Curated Set taglines removed from the normal seeder. |
| Metadata product count | Verified complete | Showroom description uses the real active product count. |
| Development route/helper cleanup | Verified complete | `/__dev/build`, `public/__build.php`, and the unreferenced public `__run.php` command runner removed from the web root; route audit shows 13 application routes. |
| Test isolation and coverage | Verified complete | 20 tests / 125 assertions pass using in-memory SQLite. |
| Browser acceptance | Verified complete | 142 checks pass with 0 console/page/network errors across four viewport sizes; 22 shelf-geometry states and 66 visible-bottle base measurements pass. |
| Documentation accuracy | Verified complete | Architecture, plan, open questions, implementation log, content verification, asset inventory, acceptance checklist, and this status are current. |
| Formal contrast audit | Implemented, not verified | Focus and reduced-motion checks pass; formal contrast measurement remains manual. |
| Production MySQL connection | Blocked | Production connection details and hosting were not supplied. |
| Catalogue owner verification | Blocked | Prices, claims, set composition, stock, volumes, and SKUs require owner approval. |
| Payment gateway | Blocked | No provider decision, business rules, or credentials supplied. |
| Shipping, tax, and delivery rules | Blocked | No approved rules supplied; shipping remains zero pending review. |
| Bundle builders and promotions | Not implemented | No approved eligibility rules; source promotions are contradictory. |
| Admin operations UI | Not implemented | No admin routes, tables, or views supplied. |
| Analytics and consent integration | Not implemented | No vendor/configuration supplied; no tracking hook or third-party script is emitted. |

## Previous Stopping Point

Evidence showed that the previous agent completed the historical five-shelf application and began the v1.4 single-shelf migration. It stopped before visible variant selection, approved asset integration, self-contained tests, development cleanup, documentation correction, and comprehensive acceptance verification. The earlier five-shelf phases remain in `docs/IMPLEMENTATION_LOG.md` as historical provenance only.

## Implementation Summary

- Corrected active/purchasable variant selection and untracked out-of-stock quantity limits.
- Added SSR and JavaScript variant controls with accurate availability, price, label, limits, and submitted variant ID.
- Added conditional JSON-LD offers, data-driven metadata counts, and active-only navigation counts.
- Removed unsupported set taglines without reseeding the application database.
- Removed the development build route and obsolete public build helper.
- Integrated the approved transparent shelf artwork through an optimized WebP derivative while keeping bottles as separate DOM/images.
- Restored the owner-approved slim ledge by reusing that WebP in one 8–15 px layer and removing the broad platform/fascia treatment.
- Added measured per-product image-base ratios and anchored slot scaling, perspective, hover/focus lift, and touch preview to the shelf contact line.
- Compensated bottle media height for the removed shelf depth so complete bottles retain their prior scale on the slim surface.
- Corrected the mobile overlay bottom gap.
- Moved an unreferenced temporary public command runner out of the web root.
- Made PHPUnit self-contained and expanded catalogue, variant, cart, checkout, stock, confirmation, and contact coverage.
- Updated all stale v1.4 documentation and acceptance evidence.

## Changed Files

### Application and tests

- `app/Models/ProductVariant.php`
- `app/Services/ShowroomService.php`
- `app/Http/Controllers/ShowroomController.php`
- `app/Providers/AppServiceProvider.php`
- `config/ruwah.php`
- `database/seeders/CatalogueSeeder.php`
- `routes/web.php`
- `phpunit.xml`
- `tests/Feature/ExampleTest.php`
- `tests/Feature/ShowroomFeatureTest.php`

### Views, JavaScript, and styles

- `resources/views/partials/product-overlay.blade.php`
- `resources/views/partials/shelf.blade.php`
- `resources/views/showroom.blade.php`
- `resources/js/showroom.js`
- `resources/css/ruwah/_overlay.scss`
- `resources/css/ruwah/_showroom.scss`

### Assets and generated build

- `public/images/brand/floating-gold-shelf.webp` — new optimized derivative; source PNG unchanged.
- `public/build/manifest.json` and hashed assets under `public/build/assets/` — regenerated by Vite.

### Removed from the public web root

- `public/__build.php` — obsolete temporary helper explicitly marked for deletion before delivery.
- `public/__run.php` — unreferenced temporary command runner; moved to `storage/framework/testing/__run.php.disabled` for quarantine.

### Documentation

- `RUWAH_CONTINUATION_STATUS.md`
- `docs/ARCHITECTURE_DECISIONS.md`
- `docs/IMPLEMENTATION_PLAN.md`
- `docs/OPEN_QUESTIONS.md`
- `docs/IMPLEMENTATION_LOG.md`
- `docs/REVERSE_ENGINEERING_INVENTORY.md`
- `docs/CONTENT_VERIFICATION.md`
- `docs/ASSET_SOURCE_INVENTORY.md`
- `07_DELIVERY_AND_QA/ACCEPTANCE_CHECKLIST.md`

### Temporary QA evidence

- `storage/framework/testing/browser-acceptance.cjs`
- `storage/framework/testing/browser-acceptance.json`
- `storage/framework/testing/qa-server.cjs`
- `storage/framework/testing/qa-desktop.png`
- `storage/framework/testing/qa-mobile.png`
- `storage/framework/testing/qa-overlay-variants.png`
- `storage/framework/testing/qa-mobile-overlay.png`
- `storage/framework/testing/qa-confirmation.png`
- `storage/framework/testing/qa-shelf-fixed-1440.png`
- `storage/framework/testing/qa-shelf-fixed-768.png`
- `storage/framework/testing/qa-shelf-fixed-390.png`
- `storage/framework/testing/qa-shelf-fixed-320.png`
- `storage/framework/testing/qa-slim-1919.png`
- `storage/framework/testing/qa-slim-1920.png`
- `storage/framework/testing/qa-slim-1440.png`
- `storage/framework/testing/qa-slim-768.png`
- `storage/framework/testing/qa-slim-390.png`
- `storage/framework/testing/qa-slim-320.png`
- `storage/framework/testing/shelf-products-1440.png`
- `storage/framework/testing/shelf-products-390.png`
- `storage/framework/testing/ruwah-browser.sqlite` — isolated QA data only; not production catalogue data.

## Verification Report

| Command / check | Result |
| --- | --- |
| `php artisan test` | 20 passed / 125 assertions |
| `vendor/bin/pint --test` | Passed across 51 PHP files |
| `npm run build` | Passed; only upstream Bootstrap/Sass deprecation warnings |
| `composer validate --no-check-publish` | Passed |
| `php artisan route:list --except-vendor` | 13 application routes; development route absent |
| Puppeteer browser acceptance | 142 checks passed / 0 failed / 0 browser errors |
| Shelf contact geometry | 22 states / 66 visible-bottle measurements; maximum absolute base offset 0.522 px |
| Slim shelf geometry | 8 px on mobile, 10.64 px at 1440 px width, and 14.2 px at the 1919×915 reference viewport |
| Desktop 1440×900 | One slim shelf, three visible positions, compact footer, no document scroll; all seven products aligned |
| Mobile 390×844 | One shelf, fixed bottom navigation, no document scroll, overlay reaches viewport bottom; all seven products aligned |
| Tablet 768×1024 and small mobile 320×568 | No document overflow; visible bottle bases aligned |
| Hover, keyboard focus, touch preview, reduced motion | Bottle base contact retained; centre/adjacent depth and interaction poses preserved |
| Isolated QA order | Correct immutable item snapshot, server total, unpaid review status, zero shipping, stock decrement, and cart clearing |
| Isolated QA contact | Message persisted; no mail sent |

The normal seeder still creates one Standard variant per product with `volume_ml = null`. The second AURA variant and modified FORGE availability used in browser QA exist only in the isolated QA database and must not be published as catalogue facts.

## Source and Content Decisions

- The approved design is exactly one floating shelf. Historical five-shelf artwork is superseded except for compatible glass-overlay composition.
- Top-level filters are All Collections, Discovery Series, Cult Series, Wild Series, and Signature Series. Vintage remains source evidence only.
- Mockup prices, sizes, claims, notes, and longevity values are not production-approved catalogue facts.
- The approved shelf asset may scale responsively, but product bottles remain separate DOM/image elements. The owner-approved slim ledge uses one compressed artwork layer; the broad platform and duplicate fascia are not part of the current design.
- Bottle framing uses measured per-product visible-base ratios. Adjacent scaling, perspective, and preview transforms pivot at the shelf contact line rather than the shelf underside. Bottle media height compensates for removed shelf depth so product scale stays stable.
- Checkout remains “order for review”; no payment is taken. Shipping is zero pending later confirmation.
- Contradictory bundle/prepaid promotions, missing policies, and unverified commercial data must not be converted into production behavior without owner decisions.

## Blockers

1. Owner verification of catalogue facts and commercial rules.
2. Production MySQL connection details and hosting.
3. Payment provider selection, rules, and credentials.
4. Shipping, tax, and delivery policy decisions.
5. Verified bundle-selection and promotion rules.
6. Policy-page content and legal review.
7. Admin order-management workflow and access controls.
8. Analytics/consent requirements.
9. Manual no-backdrop-filter fallback and formal contrast checks.

None of these blockers prevents local use of the existing Laravel showroom, cart, order-for-review checkout, or contact flows.

## Run Instructions

### Automated verification

```bash
composer validate --no-check-publish
vendor/bin/pint --test
php artisan test
npm run build
php artisan route:list --except-vendor
```

`php artisan test` uses isolated in-memory SQLite and does not require the application database to be seeded.

### Local application startup

Use an owner-approved development database only. MySQL remains the intended production database; SQLite is supported for local verification.

```bash
composer install
npm ci
cp .env.example .env
php artisan key:generate
# Configure the approved development DB_CONNECTION and DB_DATABASE values.
php artisan migrate --seed
npm run build
php artisan serve
```

Do not run migrations, seeders, or destructive database commands against production. Do not commit `.env`, credentials, customer data, or the isolated QA database.

## Next-Agent Handoff

The v1.4 implementation and local acceptance are complete. Start with owner/data decisions rather than reopening the single-shelf architecture. If new real variants, stock quantities, bundle rules, payment, shipping, tax, policies, or admin requirements arrive, implement them behind the existing Eloquent services and add regression/browser coverage. Re-run the full verification commands after any change. Keep test-only QA fixtures out of the normal seeder and production catalogue.
