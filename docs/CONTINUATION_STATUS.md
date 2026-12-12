# RUWAH Continuation Status — v1.5

- Checkpoint: `2026-12-10`
- Project root: `D:\PROJECTS\Websites\ruwah-fragrances`
- Governs: `RUWAH_Coding_Agent_MASTER_PROMPT_v1.5.md` + `09_PAYMENT_SETUP/MANUAL_BANK_TRANSFER_PAYMENT_FLOW.md`
- Supersedes: `RUWAH_CONTINUATION_STATUS.md` (v1.4). The v1.4 file is retained as history; its verified v1.4 showroom facts still hold because the showroom was not redesigned.
- Version control: no Git repository, branch, commit or diff is available. All changes are uncommitted filesystem edits.

## 1. Scope actually implemented

v1.5 is a **targeted addition** to the approved v1.4 single-shelf showroom, not a redesign.

| Area | State |
| --- | --- |
| Single floating shelf, geometry, thickness, fascia, position, z-index, baseline, responsive sizing | **Untouched** (locked) |
| Carousel, arrows, drag/swipe, keyboard, hover/focus rotation | Untouched |
| Glass overlay, five filters, header, footer, mobile nav, cart, checkout, COD | Untouched |
| Owner product media (bottle-only primary, bottle-with-box secondary) | Implemented for AURA, IGNITE, VOGUE, PRIME |
| Matte-black background + neutral grey bottle halos | Implemented in source |
| Manual Bank Transfer alongside COD | Implemented |

## 2. Media

- 17 transparent PNG drafts were inspected over matte black (`#090909`) and a checkerboard at 100% and 3× zoom. No fringe, halo, clipped glass or missing label pixels were found, so the drafts were usable.
- Drafts have large empty margins (bottle alpha box ≈ 520×950 inside 1254²). A GD build step cropped each to its alpha bounding box and re-framed it so the bottle sits at 73% height with its base at 84% of a 1000 px square (packaging at 80% / 90%).
- Output: `1000×1000` + `480×480` WebP, quality 90, in `public/images/products/`.
- Published: `ignite`, `aura`, `vogue`, `prime` (+ `-box`) — primary is bottle-only, secondary is bottle-with-box.
- Staged but **not** seeded: `ghost`, `blind`, `shade` (+ `-box`) — media exists, catalogue data does not.
- **Not derived**: 3 attar images — product names unverified.
- `aura-box.webp` was rebuilt from the preserved owner JPEG because the transparent draft lost the near-black box body.
- Originals in `08_PRODUCT_ASSETS/ORIGINALS/` are unchanged and never served.
- `config('ruwah.product_image_base_ratios')` is now `0.84` for AURA/IGNITE/PRIME/VOGUE; FORGE stays `0.782`, CURATED SET `0.806`, default `0.807`.
- Mapping is by slug/SKU in `database/seeders/CatalogueSeeder.php`, never by array order. Owner derivatives store `source_url = null`.

## 3. Theme

- `#090909` is the matte-black base (`--rw-obsidian`), with `#121212` charcoal and neutral `#2e2e2e` graphite replacing the previous warm brown palette.
- Amber bottle spotlights were replaced with neutral grey radial/elliptical halos (`rgba(214,214,214,.12)` behind bottles, `.04–.05` ambience).
- Gold/champagne accents, typography, the gold shelf artwork and its warm underside shadow are preserved.

## 4. Payment

Two methods, both additive:

- **Cash on Delivery** (`order_for_review`) — byte-for-byte the previous behaviour: confirmation page, `unpaid`, no bank details, no proof upload.
- **Bank Transfer** (`bank_transfer`) — order created at `awaiting_payment_proof` → instructions page (`/order/{number}/payment?token=…`) → receipt upload → `payment_under_review` → manual decision → `paid` or `payment_rejected`.

Bank details come from `config/ruwah.php` → `payments.bank_transfer`, defaults from the owner reference: Bank Alfalah / `SHUJA UR REHMAN` / `09561006807744`. All values are env-overridable and documented in `.env.example`. Nothing is hardcoded in Blade, JS or public assets.

Proof handling: server-side MIME + extension + size validation (default 5 MB), stored on the private `local` disk under `payment-proofs/` with a 40-character random filename, served only via a token-checked route with `nosniff` and `private, no-store`.

Review: `php artisan ruwah:payment-review --list`, `… {ORDER} --approve --reviewer=name`, `… {ORDER} --reject="reason" --reviewer=name`. Every action appends to the `payment_reviews` audit table and stamps `payment_reviewed_at/by`. Approval is refused without a proof. Re-upload after rejection replaces the file, deletes the superseded one, and never duplicates the order. Fulfilment is blocked until `paid`.

## 5. Verification

| Check | Result |
| --- | --- |
| `php artisan test` | 32 passed / 200 assertions |
| `vendor/bin/pint --test` | Passed |
| `php artisan migrate` | Bank-transfer migration applied to local SQLite |
| `CatalogueSeeder` | Re-seeded; VOGUE primary/secondary resolve to owner derivatives, `source_url = null` |
| Payment page render | OK — order reference, `PKR 3,800`, Bank Alfalah, title, account number, upload control |
| Cut-out QA | 17 drafts inspected over `#090909` and checkerboard, 100% + 3× |
| `npm run build` | **Blocked** — host shell unavailable; Node crashes with `Assertion failed: ncrypto::CSPRNG(nullptr, 0)` under the PHP server |
| v1.5 screenshots | **Blocked** — needs build + a running server |

## 6. Blockers in this session

1. The host shell stopped spawning: `failed to spawn C:\Users\Abdullah\AppData\Local\Microsoft\WindowsApps\pwsh.exe: Access is denied. (os error 5)`. It affected the `shell` tool, subagents, and scheduled shell automations equally.
2. Attempting a Vite build from PHP left the four PHP built-in-server workers blocked on Node children, so the dev server on `127.0.0.1:8000` stopped answering.
3. Consequence: no `npm run build`, no new screenshots, and no ability to delete the temporary `public/__run.php` runner.

**First action for the next agent, in a working shell:**

```bash
rm public/__run.php                                  # temporary local command runner — must not ship
rm storage/framework/testing/__run.php.disabled      # disabled copy of the same runner
npm run build                                        # regenerates CSS/JS with the v1.5 tokens, halos and payment styles
php artisan serve --host=127.0.0.1 --port=8000
```

`public/__run.php` has already been overwritten with an inert 404 stub, so it is no longer executable even if it ships by mistake. The full changed-file inventory is `docs/V1_5_CHANGED_FILES.md`.

Then capture the required before/after pairs (desktop + mobile) at identical viewports and compare shelf silhouette/baseline against `docs/screenshots/desktop-home.jpg` and the mobile equivalents.

## 7. Owner decisions still needed

1. GHOST / BLIND / SHADE product data (price, notes, collection, SKU, volume, stock) — or discard the staged derivatives.
2. PRIME's collection: source says `Vintage Series`, which is not one of the five mandated filters. PRIME currently appears only under "All Collections".
3. FORGE and both sets have no v1.5 media, so their shelf images won't match the new cut-outs stylistically.
4. Names for the three attar images.
5. Who reviews bank transfers, and whether a web admin / two-person approval is required.
6. Payment-proof retention policy (receipts contain customer bank data).
7. Whether branch / IBAN / account type must appear on the instructions page.
8. Current prices, real variants, stock, shipping, tax, bundle rules, policies, and the contradictory "Choose Any 3 Fragrances for PKR 1,600" promotion.

## 8. Unchanged known limitations

- Catalogue values remain source-observed development data pending owner verification.
- Runtime `.env` uses SQLite; migrations and `.env.example` target MySQL. Production credentials were not supplied.
- No admin web UI, auth surface, roles or MFA exist.
- No analytics/consent, journal, policy pages, or account area.
- The Curated Set primary image (`FOR-HIM.webp`) depicts FORGE + PRIME, not a distinct set.
- The Laravel skeleton overwrote the package root `README.md`.
- The shelf artwork is an AI-generated render, not a verified physical fixture.
