# RUWAH Fragrances — v2.0 Baseline Audit (`AEH-00`)

**Audit date:** 2026-12-23  
**Repository root:** `D:\PROJECTS\Websites\ruwah-fragrances`  
**Git branch:** `main` (HEAD `0c39cd2`, up to date with `origin/main`)  
**Handoff:** `RUWAH_AEH_Handoff_v2.0` (additive to preserved v1.5 handoff)

---

## 1. Runtime Stack & Build Tooling

| Component | Version / Detail |
| --- | --- |
| PHP | 8.2.29 (CLI, Windows x64) |
| Laravel | `^12.0` |
| Node / npm | Node `v24.14.1`, npm `11.11.0` |
| Frontend bundler | Vite `^6.0.11` + `laravel-vite-plugin ^1.2.0` |
| CSS framework | Bootstrap `^5.3.8` + Dart Sass `^1.108.1` (no Tailwind) |
| Installed fonts | `@fontsource/cormorant-garamond ^5.3.0`, `@fontsource/inter ^5.3.0` (`@fontsource/manrope` to be added in AEH-01) |
| Browser automation | `puppeteer-core ^25.16.0` |
| Test framework | PHPUnit `^11.5.3` (`php artisan test`), Laravel Pint `^1.13` |
| Local DB | SQLite (`database/database.sqlite`); migrations are MySQL-compatible |
| Build artifacts | `/public/build` is intentionally tracked in Git (per `.gitignore`) |

---

## 2. Git Working Tree Baseline

- Branch: `main` (`0c39cd2 Updated gitignore`, `be50083 Added public build folder`, `ae4a4b1 Merge remote GitHub history`, `e63a98b Initial Commit`, `60577d3 Initial commit`).
- Tracked working tree: clean (no uncommitted modifications to tracked files).
- Untracked directory: `RUWAH_AEH_Handoff_v2.0/` (owner handoff package — read-only, preserved untouched).
- Temporary v1.5 files (`public/__run.php`, `storage/framework/testing/__run.php.disabled`): already removed prior to this audit.
- Pre-existing repository issue noted: root `README.md` contains an unresolved Git merge conflict marker (`<<<<<<< HEAD ... >>>>>>>`) from commit `ae4a4b1`. Left untouched during AEH-00.

---

## 3. Current Application Architecture Map

### Routes (`routes/web.php`)
- `GET /` → `ShowroomController@index` (`showroom`)
- `GET /product/{product}` → `ShowroomController@product` (`product.show`) — currently opens showroom with product overlay pre-opened
- `GET /collections/{collection}` → `ShowroomController@collection` (`collection.show`) — currently opens showroom pre-filtered to collection
- `GET /cart`, `POST /cart`, `PATCH /cart/{variantId}`, `DELETE /cart/{variantId}` → `CartController`
- `GET /checkout`, `POST /checkout` → `CheckoutController`
- `GET /order/{order}` → `OrderController@show` (`order.show`, token-guarded)
- `GET /order/{order}/payment`, `POST /order/{order}/payment-proof`, `GET /order/{order}/payment-proof` → `PaymentController` (token-guarded + rate-limited)
- `GET /the-world-of-ruwah` → `PageController@world` (`world`)
- `GET /connect`, `POST /connect` → `PageController@connect`, `ContactController@store` (`connect`, `connect.store`)
- **Missing routes to add in v2.0:** `/collections` (redesigned Collections overview/catalogue page), `/editorial` (Scent Stories blog index + article view), product review submission/fetch endpoints, and admin bank-transfer review routes (if web admin queue added alongside CLI).

### Database Schema (Live SQLite)
Existing tables: `categories`, `products`, `product_variants`, `product_images`, `fragrance_notes`, `orders`, `order_items`, `payment_reviews`, `contact_messages`, `users`, plus Laravel system tables (`cache`, `jobs`, `sessions`, `migrations`).
- **Reviews schema check:** **No `reviews` or `product_reviews` table currently exists.** AEH-03 will add one backward-compatible `product_reviews` table (with moderation status defaulting to `pending`) and reuse it across homepage popup and Collections product details.
- **Blog/Editorial schema check:** **No blog/posts table exists.** AEH-06 can be cleanly driven by a structured `config/editorial.php` or additive `editorial_posts` table (keeping draft/placeholder provenance explicit).

### Live Catalogue & Variants Audit
5 active categories, 7 active products, 1 active `Standard` variant per product (`volume_ml = NULL`):

| Category (Slug) | Product | SKU | Variant Label | Volume (ml) | Price (PKR) | Owner v1.5 Media |
| --- | --- | --- | --- | --- | --- | --- |
| Vintage Series (`vintage-series`) | FORGE | `RUW-FORGE-STD` | Standard | `NULL` | 3,800 | Source packshot + box |
| Vintage Series (`vintage-series`) | PRIME | `RUW-PRIME-STD` | Standard | `NULL` | 4,800 | Owner packshot + box |
| Wild Series (`wild-series`) | AURA | `RUW-AURA-STD` | Standard | `NULL` | 3,800 | Owner packshot + box |
| Wild Series (`wild-series`) | VOGUE | `RUW-VOGUE-STD` | Standard | `NULL` | 4,800 | Owner packshot + box |
| Signature Series (`signature-series`) | IGNITE | `RUW-IGNITE-STD` | Standard | `NULL` | 4,800 | Owner packshot + box |
| Discovery Set (`discovery-set`) | DISCOVERY SET | `RUW-DISCOVERY-SET-STD` | Standard | `NULL` | 1,600 | Source packshot (1 image) |
| Cult Series (`cult-series`) | CURATED SET | `RUW-CURATED-SET-STD` | Standard | `NULL` | 6,000 | Source packshot + box |

**Critical Variant Finding (AEH-08):** No `15 ml` or `50 ml` variants exist in the live database yet. Per owner rules, we must NOT fabricate prices or seed unverified 15 ml / 50 ml variants. We must render only real database variants and ensure the variant selection & price-propagation pipeline works end-to-end whenever multiple variants (e.g. 15 ml & 50 ml) are present, verified with multi-variant automated tests.

**Staged Unseeded Media:** `public/images/products/{ghost,blind,shade}{,-480,-box,-box-480}.webp` exist on disk from v1.5 but are not seeded because product data is unverified. Do not seed them without owner data.

---

## 4. Reference Evidence Audit

- **Owner documents (`RUWAH_AEH_Handoff_v2.0/02_OWNER_DOCUMENTS/`):**
  - `Home Page.docx` — read completely, including **2 embedded PNG images** (`image1.png`: Vogue product overlay details layout; `image2.png`: Checkout + Manual Bank Transfer visual direction).
  - `The World of RUWAH Content_Guide.docx` — read completely (no embedded media).
- **Visual references (`RUWAH_AEH_Handoff_v2.0/03_VISUAL_REFERENCES/`):**
  - All 8 WebP screenshots inspected at full resolution (01–06: Alice Scents collection/product/reviews layout reference; 07–08: Scent & Stories blog layout reference). Treated strictly as layout/interaction inspiration — zero third-party copy, products ("Dark Raven"), prices, images, or reviews imported.
- **Eight earlier HTML snapshots:** **PRESENT** at `04_REFERENCE_WEBSITE_SOURCE/HTML_PAGE_SNAPSHOTS/01_home.html` through `08_connect.html` (read-only historical reference).

---

## 5. Conflicts, Risks & Guardrails

1. **Palette alignment (v1.5 vs v2.0):** v1.5 used `#090909` matte black and `#c6a36a` gold; `Home Page.docx` specifies `#0B0907` near-black, `#17130F` warm charcoal, `#B99655` antique gold, `#F2EEE7` soft ivory, `#B7AEA2` warm grey, `#80643D` muted bronze. **Resolution:** Adopt `Home Page.docx` palette tokens globally while preserving the homepage shelf artwork, neutral grey bottle halos, warm underside glow, and WCAG 2.2 AA contrast (4.5:1 normal / 3:1 large text).
2. **Homepage shelf hard lock:** Geometry, thickness, fascia, position, scale, z-index, bottle baseline, carousel behaviour, arrows, and warm underside glow in `_showroom.scss` and `partials/shelf.blade.php` must NOT be modified.
3. **Homepage below-shelf area:** Currently renders `.shelf-plaque` ABOVE the shelf and `.shelf-filters` BELOW the shelf. AEH-02 requires replacing the collection/category heading area after the products with selected product metadata (name, verified price, main notes, verified audience label) that updates dynamically as the active bottle changes, while preserving filter functionality and shelf geometry.
4. **Collections route compatibility:** Existing route `/collections/{collection}` is tested by `ShowroomFeatureTest` (v1.4/v1.5). Adding `/collections` for the redesigned Collections page (AEH-04) and `/collections/{collection}` or keeping showroom filter routes coherent requires careful route/test alignment without breaking existing showroom deep links.
5. **Payment security:** Existing `PaymentController` + `ReviewBankTransferPayment` CLI already store proofs privately on `local` disk (`payment-proofs/`), validate MIME/extension/size, use token-gated access, and never mark `paid` on upload. AEH-07 will visually upgrade Checkout & Bank Transfer to match `Home Page.docx` `image2.png`, add optional env-configured `iban` support (without hardcoding secrets), and add an authorised admin review interface/guard test coverage while leaving COD byte-for-byte intact.
6. **Footer links:** AEH-02 requires `Shipping & Delivery`, `Returns & Exchange`, `FAQs`, `Contact`, `Instagram`, `WhatsApp`, `Email` and closing `Presence, Refined. | © 2026 RUWAH FRAGRANCES`. Since dedicated policy/FAQ copy is not yet supplied by the owner, policy/FAQ links should point to clean, honest anchor/info destinations (e.g., `/connect#shipping`, `/connect#returns`, `/connect#faqs`) rather than dead `#` links or fabricated legal policies.

---

## 6. Test Baseline (Pre-Modification)

Command: `php artisan test`  
Result: **32 passed (200 assertions)** in 5.02s.
- `Tests\Unit\ExampleTest`: 1 passed
- `Tests\Feature\ExampleTest`: 1 passed
- `Tests\Feature\BankTransferPaymentTest`: 13 passed
- `Tests\Feature\ShowroomFeatureTest`: 17 passed
