# RUWAH v1.5 — Changed File List

No Git repository exists for this project, so there is no diff to derive this list from. It was compiled from the v1.5 session log and every path below was confirmed to exist on disk. Paths are relative to the project root.

Legend: **A** = added in v1.5, **M** = modified in v1.5.

## Backend — payment

| | Path | Purpose |
|---|---|---|
| A | `database/migrations/2026_12_10_000300_add_bank_transfer_to_orders.php` | 8 nullable `orders` columns + `payment_reviews` audit table |
| A | `app/Models/PaymentReview.php` | Audit-row model with action constants |
| M | `app/Models/Order.php` | `METHOD_*`, `PAYMENT_*` constants, `isBankTransfer()`, `paymentStatusLabel()`, `isFulfilmentReady()`, `paymentReviews()` relation |
| A | `app/Http/Controllers/PaymentController.php` | `show()` instructions page, `storeProof()` upload, `proof()` token-guarded private file serving |
| A | `app/Http/Requests/PaymentProofRequest.php` | MIME, extension and size validation plus an explicit post-validation content re-check |
| A | `app/Console/Commands/ReviewBankTransferPayment.php` | `ruwah:payment-review` list / `--approve` / `--reject` with audit trail |
| M | `app/Http/Controllers/Controller.php` | `authorizeOrderToken()` — `hash_equals` token check shared by order and payment routes |
| M | `app/Http/Controllers/CheckoutController.php` | `bank_transfer` branch: fail closed without bank config, `awaiting_payment_proof` status, redirect to the instructions page; COD path unchanged |
| M | `app/Http/Requests/CheckoutRequest.php` | `payment_method` now `in:order_for_review,bank_transfer` |
| M | `routes/web.php` | `order.payment`, `order.payment.proof` (throttle 10/min), `order.payment.proof.show` (throttle 60/min) |
| M | `config/ruwah.php` | `payments.bank_transfer` block (env-overridable) |
| M | `.env.example` | `APP_NAME`, MySQL defaults, `RUWAH_BANK_*`, proof disk/max/retention |

## Backend — media and catalogue

| | Path | Purpose |
|---|---|---|
| M | `config/ruwah.php` | `product_image_base_ratios`: AURA / IGNITE / PRIME / VOGUE → `0.84` |
| M | `database/seeders/CatalogueSeeder.php` | Bottle-only primary + bottle-with-box secondary mapped by slug; `source_url = null` for owner derivatives |
| A | `storage/framework/testing/build_product_media.php` | Reproducible GD build step that produces every derivative from the preserved owner PNG drafts / JPEG |
| A | `public/images/products/aura{,‑480,‑box,‑box‑480}.webp` | Owner derivatives (1000 + 480) |
| A | `public/images/products/ignite{,‑480,‑box,‑box‑480}.webp` | Owner derivatives |
| A | `public/images/products/vogue{,‑480,‑box,‑box‑480}.webp` | Owner derivatives |
| A | `public/images/products/prime{,‑480,‑box,‑box‑480}.webp` | Owner derivatives |
| A | `public/images/products/ghost{,‑480,‑box,‑box‑480}.webp` | Staged, not seeded (no catalogue data) |
| A | `public/images/products/blind{,‑480,‑box,‑box‑480}.webp` | Staged, not seeded |
| A | `public/images/products/shade{,‑480,‑box,‑box‑480}.webp` | Staged, not seeded |

`08_PRODUCT_ASSETS/ORIGINALS/**` was **not** modified — originals are preserved byte-for-byte and are never web-served.

## Frontend

| | Path | Purpose |
|---|---|---|
| A | `resources/views/payment-instructions.blade.php` | Order reference, server total, bank details, copy buttons, proof form, status states |
| M | `resources/views/order-confirmation.blade.php` | Payment-status switch for bank transfers; COD copy untouched |
| M | `resources/views/checkout.blade.php` | Two payment radios (COD default) |
| A | `resources/js/payment.js` | Clipboard copy, client-side type/size pre-check, preview — enhancement only |
| M | `resources/js/app.js` | Imports and boots `initPaymentPage()` |
| M | `resources/css/ruwah/_base.scss` | Matte-black tokens (`--rw-obsidian #090909`, neutral charcoal/graphite), neutralised body background |
| M | `resources/css/ruwah/_showroom.scss` | Neutral grey atmosphere, lamp and ambience; `.bottle__halo` → grey `rgba(214,214,214,.12)` + `blur(10px)` |
| M | `resources/css/ruwah/_overlay.scss` | `.glass-media__glow` amber → neutral grey |
| M | `resources/css/ruwah/_drawers.scss` | `.cart-line__thumb` amber backdrop → neutral grey |
| M | `resources/css/ruwah/_pages.scss` | Bank/payment/proof page styles |

Shelf geometry, thickness, fascia, position, `z-index`, bottle baseline, responsive sizing and the warm underside glow were **not** touched in any of these files.

## Tests

| | Path | Purpose |
|---|---|---|
| A | `tests/Feature/BankTransferPaymentTest.php` | 13 bank-transfer + COD-regression tests |
| D | `tests/Feature/DebugPostTest.php` | Deleted (temporary debug scaffold) |

## Documentation

| | Path | Purpose |
|---|---|---|
| A | `docs/CONTINUATION_STATUS.md` | v1.5 canonical status |
| M | `docs/IMPLEMENTATION_LOG.md` | Phase 7 (§7.1–7.6) |
| M | `docs/ASSET_SOURCE_INVENTORY.md` | v1.5 media block + revised base ratios + optimization policy |
| M | `docs/CONTENT_VERIFICATION.md` | v1.5 media verification matrix + bank-detail provenance |
| M | `docs/OPEN_QUESTIONS.md` | Questions 28–37, payment line updated |
| M | `07_DELIVERY_AND_QA/ACCEPTANCE_CHECKLIST.md` | v1.5 checkboxes + verification-status table |
| M | `RUWAH_CONTINUATION_STATUS.md` | Marked superseded by `docs/CONTINUATION_STATUS.md` |
| M | `CHANGELOG_v1.5.md` | Implementation status |
| A | `docs/V1_5_CHANGED_FILES.md` | This file |

## Local session artifacts — must not ship

| Path | State |
|---|---|
| `public/__run.php` | Overwritten with an inert 404 stub (temporary local command runner; delete before deployment) |
| `storage/framework/testing/__run.php.disabled` | Disabled copy of the same runner; delete before deployment |
| `storage/framework/testing/*.php`, `*.cjs`, `*.png`, `*.json`, `*.sqlite` | v1.4/v1.5 QA evidence and fixtures |

## Not changed, deliberately

- Shelf artwork, geometry and lighting model.
- Carousel, arrows, drag/swipe, keyboard and hover/focus rotation.
- Five filters (`All Collections`, `Discovery Series`, `Cult Series`, `Wild Series`, `Signature Series`).
- Smoked-glass overlay, header, footer, mobile navigation, cart drawer.
- COD order creation, confirmation page and `unpaid` status.
- Header/footer/overlay/cart copy and branding.
- `08_PRODUCT_ASSETS/ORIGINALS/**`.
