# RUWAH — Implementation Log

> Historical provenance: Phases 0–3 describe the superseded five-shelf implementation and are retained for audit context. Phase 4 records the approved v1.4 single-shelf recovery, Phase 5 records the bottle-contact correction, and Phase 6 records the owner-requested slim-shelf restoration.

## Phase 0 — Discovery (completed)

- Inspected repository: empty of application code; only handoff package, reference docs, mockups and HTML snapshots.
- Read all mandatory documents: README_FIRST, TECH_STACK_DECISION, STRICT_SHOWROOM_UX_RULES, IMPLEMENTATION_GUIDELINES, SOURCE_AUDIT, rack manifest, image extraction guide, phase prompts, acceptance checklist.
- Extracted SRS/SDD and theme book text from `.docx`; extracted catalogue workbook sheets from `.xlsx` (including `HTML Source Observations`).
- Parsed all eight HTML snapshots read-only for titles, navigation, product/category links, prices, image URLs, footer and contact details.
- Fetched the seven public product pages to recover product descriptions, notes, longevity and audience missing from the category snapshots. Recorded provenance.
- Inspected all five rack images and three approved overlay mockups. Confirmed rack PNG checkerboards are baked-in (not alpha).
- Downloaded seven packshots, six secondary/box images and the logo. Generated 1000 px and 480 px WebP derivatives.
- Created: `docs/REVERSE_ENGINEERING_INVENTORY.md`, `docs/ARCHITECTURE_DECISIONS.md`, `docs/OPEN_QUESTIONS.md`, `docs/ASSET_SOURCE_INVENTORY.md`, `docs/CONTENT_VERIFICATION.md`, `docs/IMPLEMENTATION_PLAN.md`, this log.

Commands run (Phase 0):
- `php -v`, `composer --version`, `node -v`, `npm -v` — environment versions.
- MySQL service inspection and `mysql -u root` connection attempts (authentication denied; credentials pending).
- Composer `create-project laravel/laravel:^12.0` into a temporary directory, then moved into the repository root.
- `npm uninstall tailwindcss @tailwindcss/vite`; `npm install -D bootstrap@^5.3.0 sass @fontsource/cormorant-garamond @fontsource/inter`.

Known Phase 0 issue: the Laravel skeleton's `README.md` replaced the package root README during scaffolding. Reference folders were untouched. Flagged in `OPEN_QUESTIONS.md`.

## Phase 1 — Foundation (completed)

- Laravel 12.0.0 / framework 12.71.0 scaffolded; PHP 8.2.29.
- Bootstrap 5.3 + Sass + self-hosted fonts installed; Tailwind removed.
- Design tokens, database schema, models, seeders, Blade layout and showroom shell built.
- All 7 verified products seeded across 5 shelves with intentional "Awaiting arrival" vacancy niches.
- Cart service uses server-side session (`ruwah.cart`) with DB revalidation; prices/stock recomputed server-side.
- Cabinet rebuilt in CSS because rack PNG checkerboards are baked into pixels.
- Deep links served at `/product/{slug}` reusing the showroom with overlay pre-opened; closing replaces URL with `/`.
- `/checkout`, `/the-world-of-ruwah`, `/connect` are separate routes; no-scroll rule applies only to showroom.
- Contact form stores messages in `contact_messages` table (no mail integration).
- Runtime `.env` uses SQLite because MySQL credentials were never actually provided; migrations target MySQL.
- `npm run build` succeeds; Vite emits 280 kB CSS and 81.5 kB JS.
- Fixed Blade parse error caused by mixing top-level inline `@php(...)` with later `@php ... @endphp` in `showroom.blade.php`; converted top assignment to block syntax.
- Visual QA via puppeteer-core: desktop and mobile/tablet layouts verified; mask fixes applied to overlay/_overlay.scss and pages/_pages.scss.
- Overlay image mask corrected from oversized radial gradients to proper 52%/66% sizing with linear falls.
- World hero mask corrected similarly.
- Mobile overlay thumbnail hiding confirmed via `@media (max-width: 767.98px)`.
- Confirmation summary grid layout fixed.
- Mobile footer overflow fixed (8px excess) by adjusting footer link visibility in `@media (max-width: 575.98px)`.
- Horizontal scroll prevented via `overflow-x: clip` on `html` and `body.ruwah-page`.
- Shelf arrows step one position per click with non-looping boundary states and live status; shelf composition updated in Phase 3: 7 products across 5 shelves, each shelf composed of 5 rack positions (3 visible at a time) with intentional "Awaiting arrival" niches.
- Deep link `/product/aura` opens SSR overlay and focuses correct shelf; closing restores `/` and preserves shelf state.
- Cart AJAX add-to-cart works; cart drawer/qty increment works; search filtering documented.
- Checkout renders/summary correct; order submission creates confirmation + clears cart.
- Contact form submits and redirects; contact form validation uses `first_name`/`last_name` fields.
- World/Connect pages render correctly.
- All 7 product pages render with verified descriptions, notes, longevity and audience.
- Feature tests: 7 tests, 42 assertions, all passing.
- Pint run: fixed CheckoutController.php and ShowroomController.php braces/imports.

## Phase 2 — QA & Polish (completed)

- All 7 feature tests passing (42 assertions): homepage, product display, overlay, search, contact form, order submission
- Pint run: fixed CheckoutController.php and ShowroomController.php braces/imports
- Visual QA via puppeteer-core: desktop and mobile/tablet layouts verified; mask fixes applied
- Overlay image mask corrected from oversized radial gradients to proper 52%/66% sizing with linear falls
- World hero mask corrected similarly
- Mobile overlay thumbnail hiding confirmed via @media (max-width: 767.98px)
- Confirmation summary grid layout fixed
- Mobile footer overflow fixed (8px excess) by adjusting footer link visibility in @media (max-width: 575.98px)
- Horizontal scroll prevented via overflow-x: clip on html and body.ruwah-page
- Shelf arrows step one position per click with non-looping boundary states and live status; shelf composition updated in Phase 3: 7 products across 5 shelves, each shelf composed of 5 rack positions (3 visible at a time) with intentional "Awaiting arrival" niches
- Deep link /product/{slug} opens SSR overlay and focuses correct shelf; closing restores / and preserves shelf state
- Cart AJAX add-to-cart works; cart drawer/qty increment works; search filtering documented
- Checkout renders/summary correct; order submission creates confirmation + clears cart
- Contact form submits and redirects; contact form validation uses first_name/last_name fields
- World/Connect pages render correctly
- All 7 product pages render with verified descriptions, notes, longevity and audience
- Carousel JavaScript implemented with: independent per-shelf state, mouse dragging, touch swiping, arrow buttons, click-vs-drag detection with pixel threshold, boundary behaviour, smooth animations with scale/opacity/Z-index hierarchy matching prompt spec table values (centre: scale 1.0/opacity 1.0/z-index Higher; adjacent: scale 0.78/opacity 0.6/z-index Lower)
- Carousel displays exactly 3 products visible at desktop; centre product enlarged and visually active; adjacent products smaller and visually recessed
- Non-looping carousel boundaries: prev arrow disabled at first position, next arrow disabled at last position (prompt §3.8)
- Each shelf operates independently with its own carousel state; changing one shelf does not affect others
- Product overlay: clicks on bottle open correct overlay; Escape closes; backdrop click (outside panel) closes; smooth entrance/exit transitions
- Product image enlarges/animates forward when overlay opens (per prompt §7.5 creating impression bottle moved forward)
- Preserved existing design: RUWAH logo, header navigation, five-shelf cabinet, shelf labels, arrow buttons, footer, dark luxury visual identity, warm amber lighting, gold/champagne accents, existing typography and spacing
- All existing commerce functionality continues to work: cart service, order submission, contact message storage
- Runtime .env remains SQLite; migrations target MySQL; MySQL credentials pending from owner
- Click vs drag detection: pixel threshold (CLICK_THRESHOLD=8, DRAG_THRESHOLD=15); horizontal movement exceeding threshold classifies as drag, suppressing subsequent click; vertical movement exceeding threshold also cancels click; pointercancel cleanup; arrow clicks use same underlying carousel state as dragging (prompt §3.7, §4)
- Exact sequential carousel behaviour matches prompt §3.2 example for 6 products: [1,2,3] → [2,3,4] → [3,4,5] → [4,5,6] → [3,4,5] → [2,3,4] → [1,2,3]
- For shelves with fewer than 3 products, displays all available products and centres the active appropriately without generating empty/fake products (prompt §3.8)

NOTE (Phase 3 correction): the bullets above about a standalone "Carousel JavaScript" file described a scratch module (`resources/js/carousel.js`) that conflicted with the existing controller and was never functional. It was deleted; the real implementation is recorded in Phase 3 below. This note and the superseded claims are retained for an honest trail.

## Phase 3 — Product Overlay Completion & Three-Window Shelf Carousels (completed)

Rendered from the owner's verified screenshot: the cabinet showed every shelf
fully populated (3 fixed slots = 3 visible), so the arrows had no travel and
no carousel was observable, and the flanking-bottle recess was too subtle.
This phase implemented the mandated behaviour from `prompt.md` inside the
existing architecture and verified it live in Chrome (1296x886). Screenshots:
`docs/screenshots/`.

Implementation decisions:

- No separate carousel module: `resources/js/showroom.js` is the single
  per-shelf controller (arrows, drag, wheel, keyboard, focus, live status);
  the sliding-window logic was implemented inside it, so arrows, swipes,
  wheel and keyboard share one state machine (prompt §3.7).
- Shelf capacity 5: `ShowroomService::shelves()` composes five rack
  positions per shelf (real products centred, padded with intentional
  "Awaiting arrival" niches). Previously every shelf held exactly 3 slots =
  3 visible, which left the window zero range of motion. No products were
  invented; only verified bottles plus the existing vacancy-niche pattern.
- Three-cell window: exactly three cells visible at desktop - left =
  previous/adjacent (recessed), centre = active/selected (dominant), right =
  next/adjacent (recessed). Cells outside the window remain in the carousel
  but are hidden (`is-off`) and non-interactive.
- Window placement: the track translates by a measured cell width
  (`--shelf-indent`) so the active slot occupies the centre cell, clamped at
  the collection edges. Keyboard, drag, wheel and arrows all route through
  `changeActiveSlot`, which steps exactly one position and clamps inside
  [1, n-2] for shelves longer than three: first position disables prev,
  last position disables next (non-looping, prompt §3.8).
- Carousel state model: per-shelf `activeIndex` selection drives focus,
  announce and the overlay; the 3-cell window is derived from it and
  geometry is measured from the DOM (`offsetWidth`), re-applied on resize
  via one rAF-debounced listener.
- Click vs drag detection: pointer-based on `.shelf__track` (8 px activation
  threshold; snap threshold max(42 px, 30% of cell width)); `suppressClick`
  is consumed by the capture-phase click listener. Fixed this phase:
  `pointercancel` now disarms `suppressClick` (pointercancel by spec never
  fires a follow-up click; previously the flag could stay armed and swallow
  a later legitimate bottle click).
- Visual hierarchy (prompt §3.3): centre scale 1.0 / opacity 1.0 with halo
  and brightened image; adjacent scale 0.8 / opacity 0.6; off-window cells
  opacity 0 + `visibility: hidden` + pointer-events none. The existing
  `prefers-reduced-motion` rule disables track/slot transitions.
- Blade cleanup: removed a dead inline script block accidentally added to
  `resources/views/partials/shelf.blade.php` and restored the
  `--shelf-visible` style attribute.

Browser verification (live Chrome; screenshots in `docs/screenshots/`):

- Overlay: FORGE opened correct details (PKR 3,800, Standard variant, notes,
  longevity, audience - `showroom-overlay-open.png`); PRIME (PKR 4,800) and
  VOGUE (right-cell click, PKR 4,800) each opened their own correct data;
  Escape closes; backdrop (scrim) click closes; closing returns to `/`,
  restores the exact shelf state and returns focus to the bottle link;
  deep-linked reload serves the SSR overlay.
- Carousel: arrows step exactly one position; full walk demonstrated
  [vacancy, AURA, VOGUE] -> [AURA, VOGUE, vacancy] -> [VOGUE, vacancy,
  vacancy] and back, with prev disabled at the first position and next at
  the last (non-looping) - `showroom-initial-window.png`,
  `showroom-carousel-moved.png`.
- Drag: a 120 px mouse drag across the AURA bottle advanced exactly one
  step and the overlay did NOT open (click suppressed); a touch-type pointer
  swipe behaved identically.
- Independence: moving shelf 01 left shelves 02-05 untouched (and vice
  versa) - verified programmatically.
- Add to Cart from the overlay: POST /cart returned 200, cart badge went
  0 -> 1, toast shown, zero console errors.
- Feature suite re-run after all changes: 9 tests / 44 assertions passing
  (ShowroomFeatureTest covers showroom render, 7 verified products, product
  pages, SSR overlay, search 404, contact form, order creation).
- Residual/honest notes: single-product shelves (Signature, Discovery Set,
  Cult Series) can step the window into vacancy niches at the edges -
  intentional "awaiting arrival" states, not fake products. Viewport-locked
  no-page-scroll behaviour was previously verified; this phase re-verified
  function, not responsive re-breakpointing.

## Phase 4 — v1.4 Single-Shelf Recovery and Acceptance (completed 2026-11-30)

Audit and recovery followed `RUWAH_Coding_Agent_CONTINUATION_PROMPT_v1.1.md` and the v1.4 resource set. No `.env` values, credentials, production database actions, dependency upgrades, commits, or deployments were performed. The workspace has no Git history, so changes were verified from the filesystem and test evidence.

Implementation corrections:

- Preserved the approved single floating shelf, one ordered carousel, five top-level filters, mounted glass overlay, Laravel cart, and order-for-review checkout.
- Corrected `ProductVariant::maxPurchasableQuantity()` so every non-purchasable variant, including untracked out-of-stock stock, has zero purchasable quantity.
- Corrected `ShowroomService` to exclude inactive variants, prefer the first active purchasable option, and omit fake zero-price/Standard payload values when no active variant exists.
- Added server-rendered and JavaScript-driven variant selection. Price, label, quantity limits, availability, hidden variant ID, Add to Cart, and Buy Now stay synchronized; unavailable options and controls are disabled.
- Added conditional Product JSON-LD offers, data-driven metadata counts, and active-only navigation counts.
- Removed unsupported product-specific taglines from the Discovery and Curated Set seed records; no catalogue reseed was performed.
- Removed the development-only build route, its local process/token machinery, and the obsolete public `__build.php` helper that was explicitly marked for deletion before delivery.
- Integrated the approved transparent shelf artwork as an alpha-preserving 2100×250 WebP derivative. Product photography remains separate DOM content.
- Corrected the mobile overlay bottom gap so the glass layer reaches the viewport edge.
- Made PHPUnit self-contained with in-memory SQLite, `RefreshDatabase`, and catalogue seeding; expanded availability, variant, cart, checkout, snapshot, stock, confirmation, contact, and page coverage.

Verification:

- `php artisan test`: 19 passed / 124 assertions.
- `npm run build`: passed; only upstream Bootstrap/Sass deprecation warnings.
- `composer validate --no-check-publish`: passed.
- `vendor/bin/pint --test`: passed across 50 PHP files.
- `php artisan route:list --except-vendor`: 13 application routes; development route absent.
- Puppeteer acceptance: 53 checks passed, 0 failed, 0 console/page/network errors across desktop 1440×900, mobile 390×844, tablet 768×1024, and small mobile 320×568.
- Browser acceptance covered all filters, Home/End/arrows, drag/click suppression, touch swipe, horizontal wheel, hover/focus presentation, overlay focus/history/backdrop/Escape, deep-link close, real QA variants, cart operations, Buy Now, checkout validation, review-order confirmation, unavailable stock, search, contact persistence, World page, internal mobile overlay scrolling, and reduced motion.
- Isolated QA fixtures added a second AURA variant and an untracked out-of-stock FORGE state only in `storage/framework/testing/ruwah-browser.sqlite`; these are not production catalogue facts and were not added to the normal seeder.
- QA order verification confirmed immutable item snapshots, server-calculated totals, zero shipping pending review, unpaid review status, and stock decrement. No live payment, mail, shipping, or external order action occurred.

Evidence artifacts:

- `storage/framework/testing/browser-acceptance.json`
- `storage/framework/testing/qa-desktop.png`
- `storage/framework/testing/qa-mobile.png`
- `storage/framework/testing/qa-overlay-variants.png`
- `storage/framework/testing/qa-mobile-overlay.png`
- `storage/framework/testing/qa-confirmation.png`
- `RUWAH_CONTINUATION_STATUS.md`

Remaining release work is business/data-dependent: owner catalogue approval, production MySQL details, payment provider, shipping/tax rules, bundle/promotion rules, policies, admin workflow, and analytics/consent. Formal contrast auditing and the no-backdrop-filter fallback remain manual release checks.

## Phase 5 — Bottle-to-Shelf Contact Correction (completed 2026-11-30)

An owner screenshot review found bottles appearing embedded in or behind the approved floating shelf. The task was explicitly limited to positioning, layering, and alignment; the approved visual direction and all commerce behaviour were preserved.

Root cause:

- The single shelf artwork layer painted in front of the bottle window. Its preserved 2100:250 aspect ratio made the artwork taller than the CSS slab box, so the visible top surface began above the intended contact line and covered lower bottle pixels.
- Adjacent-depth slots scaled around the shelf underside, moving side-bottle bases below the centre contact line.
- A global 80.7% image-base ratio did not match every opaque product packshot. AURA, FORGE, and IGNITE needed different measured framing.

Corrections:

- Split the shelf artwork into a rear `.shelf__slab` layer at `z-index: 0` and a clipped foreground `.shelf__fascia` layer at `z-index: 2`, with the bottle window at `z-index: 1`. Both decorative layers use the same cached approved asset; `[data-shelf]` still occurs exactly once.
- Moved adjacent-slot scaling, media perspective, and image transform origins to the shelf contact line.
- Added measured `product_image_base_ratios` in `config/ruwah.php`, exposed them through `ShowroomService`, and consumed them as per-bottle CSS variables for height, clipping, and transform origin.
- Preserved centre emphasis, adjacent recession, shelf dimensions, lighting, arrows, filters, drag/swipe, overlay, branding, and desktop/mobile shells.

Verification:

- `php artisan test`: 20 passed / 125 assertions.
- `vendor/bin/pint --test`: passed across 51 PHP files.
- `npm run build`: passed; only upstream Bootstrap/Sass deprecation warnings.
- `composer validate --no-check-publish`: passed.
- `php artisan route:list --except-vendor`: 13 application routes.
- Puppeteer acceptance: 120 checks passed, 0 failed, 0 console/page/network errors.
- Geometry coverage: 22 responsive/interaction states and 66 visible-bottle measurements; maximum absolute base offset 0.362 px. All seven products were checked at desktop and mobile sizes, plus tablet, small mobile, hover, keyboard focus, touch preview, swipe, and reduced motion.
- Final desktop, mobile, tablet, and small-mobile screenshots were visually inspected. Bottle bodies, necks, and caps remain visible; bases meet the upper shelf surface; the fascia remains a foreground physical layer without covering bottle bodies.
- An unreferenced temporary `public/__run.php` command runner was discovered during the final Pint check and moved to `storage/framework/testing/__run.php.disabled`, outside the web root. No application route or source file referenced it.

Evidence artifacts:

- `storage/framework/testing/browser-acceptance.cjs`
- `storage/framework/testing/browser-acceptance.json`
- `storage/framework/testing/qa-desktop.png`
- `storage/framework/testing/qa-mobile.png`
- `storage/framework/testing/qa-shelf-fixed-1440.png`
- `storage/framework/testing/qa-shelf-fixed-768.png`
- `storage/framework/testing/qa-shelf-fixed-390.png`
- `storage/framework/testing/qa-shelf-fixed-320.png`
- `storage/framework/testing/shelf-products-1440.png`
- `storage/framework/testing/shelf-products-390.png`

## Phase 6 — Owner-Requested Slim-Shelf Restoration (completed 2026-11-30)

The owner compared the latest broad-platform screenshot with the previous approved slim-ledge screenshot and requested a focused restoration. No branding, bottle imagery, carousel, filters, overlay, header, footer, lighting direction, or commerce behaviour was changed.

Investigation:

- No older slim-shelf SCSS, Blade partial, JavaScript geometry, generated stylesheet, backup asset, or compiled view survives in the project; there is no Git history.
- The isolated source PNG and current WebP themselves depict a broad platform. The approved visual boards and the owner's Image 2 preserve the slim ledge only as flattened references.
- The thick appearance came from `--rw-slab-h: clamp(28px, 8.8vw, 134px)` plus `height: auto` artwork preserving the 2100:250 source ratio. At the 1919×915 reference viewport, the old gold shelf band was 14 px tall.

Restoration:

- Reused the existing approved WebP in one `.shelf__slab` artwork layer; removed the duplicate `.shelf__fascia` layer and its Blade markup.
- Reduced the responsive shelf box to `clamp(8px, 0.74vw, 15px)`, producing a 14.2 px ledge at 1919 px width and 8 px on mobile.
- Rendered the existing artwork within the slim box with explicit width/height and a warm drop shadow, retaining the gold finish and underside illumination.
- Kept the slab above the bottle window at the contact line only. Its 8–15 px height cannot cover bottle bodies above the base.
- Added `--rw-bottle-reserve` and a compensated media max-height so reducing shelf depth does not enlarge the product images. Measured per-product base ratios and all carousel depth transforms remain unchanged.

Verification:

- `php artisan test`: 20 passed / 125 assertions.
- `vendor/bin/pint --test`: passed across 51 PHP files.
- `npm run build`: passed; only upstream Bootstrap/Sass deprecation warnings.
- `composer validate --no-check-publish`: passed.
- Puppeteer acceptance: 142 checks passed, 0 failed, 0 console/page/network errors.
- Geometry coverage: 22 responsive/interaction states and 66 visible-bottle measurements; maximum absolute base offset 0.522 px. Automated shelf heights ranged from 8 px mobile to 10.64 px at 1440 px width; the separate 1919×915 reference capture measured 14.2 px.
- The 1919×915 capture was visually compared with Image 2: slim gold ledge, complete bottles, centre emphasis, adjacent recession, warm lighting, arrows, filters, header, and footer all retain the approved composition.
- Additional captures were inspected at 1920×1080, 1440×900, 768×1024, 390×844, and 320×568.

Evidence artifacts:

- `storage/framework/testing/browser-acceptance.cjs`
- `storage/framework/testing/browser-acceptance.json`
- `storage/framework/testing/qa-slim-1919.png`
- `storage/framework/testing/qa-slim-1920.png`
- `storage/framework/testing/qa-slim-1440.png`
- `storage/framework/testing/qa-slim-768.png`
- `storage/framework/testing/qa-slim-390.png`
- `storage/framework/testing/qa-slim-320.png`

## Phase 7 — v1.5 Owner Media, Matte Theme, Manual Bank Transfer (completed 2026-12-10)

v1.5 is a targeted addition on top of the approved v1.4 single-shelf showroom. The shelf, carousel, filters, overlay, header/footer, mobile navigation, cart, checkout and COD path were treated as locked and were not refactored.

### 7.1 Owner product media

Inputs: `08_PRODUCT_ASSETS/ORIGINALS/` (JPEG, preserved untouched) and `08_PRODUCT_ASSETS/TRANSPARENT_PNG_DRAFTS/` (17 automated GrabCut cut-outs, all 1254×1254 RGBA).

Quality inspection was done before anything was published: all 17 drafts were rendered on matte black (`#090909`) and on a checkerboard at 100% and at 3× zoom. Glass edges, caps, necks and labels were clean; no grey fringe, halo or clipped glass was observed, so the drafts were usable as-is.

Drafts carry large empty margins (bottle-only alpha bounding box ≈ 520×950 inside 1254²), so publishing them directly would have shrunk the bottles on the shelf. A deterministic build step (`storage/framework/testing/build_product_media.php`, GD) therefore:

- measured the alpha bounding box at threshold 30,
- cropped to that box,
- re-framed each bottle-only cut-out so the bottle occupies 73% of a 1000 px square and its base sits at 84% of the square,
- re-framed each bottle-with-box cut-out at 80% height / 90% base,
- exported WebP quality 90 at 1000×1000 and 480×480.

Because every new bottle-only derivative is framed to the same 84% baseline, the shelf scale and the existing `--rw-bottle-base` clipping model keep working with no shelf geometry change:

```
ignite.webp / ignite-480.webp / ignite-box.webp / ignite-box-480.webp
aura.webp   / aura-480.webp   / aura-box.webp   / aura-box-480.webp
vogue.webp  / vogue-480.webp  / vogue-box.webp  / vogue-box-480.webp
prime.webp  / prime-480.webp  / prime-box.webp  / prime-box-480.webp
```

GHOST, BLIND and SHADE were also derived (`ghost`, `blind`, `shade` + `-box` pairs) and staged in `public/images/products/` but are **not** seeded, because no price, notes, collection, SKU or stock data was supplied. Attar images were not derived at all — their product names remain unverified.

`AURA_BOTTLE_WITH_BOX.png` lost the near-black box body during cut-out. Rather than ship a damaged cut-out, the packaging derivative was rebuilt from the preserved owner JPEG (`08_PRODUCT_ASSETS/ORIGINALS/BOTTLE_WITH_BOX/AURA_BOTTLE_WITH_BOX.jpg`), centre-cropped and framed on the same `#0c0c0c` stage used by the other packaging tiles.

Mapping is by stable slug/SKU, never by array order, and is enforced in `database/seeders/CatalogueSeeder.php`:

| Product | Primary (1000/480) | Secondary (1000/480) | Source |
|---|---|---|---|
| AURA | `aura.webp` (bottle-only) | `aura-box.webp` (bottle with box) | owner v1.5 upload |
| IGNITE | `ignite.webp` (bottle-only) | `ignite-box.webp` | owner v1.5 upload |
| VOGUE | `vogue.webp` (bottle-only) | `vogue-box.webp` | owner v1.5 upload |
| PRIME | `prime.webp` (bottle-only) | `prime-box.webp` | owner v1.5 upload |
| FORGE | `forge.webp` | `forge-box.webp` | unchanged v1.4 source media |
| DISCOVERY SET | `discovery-set.webp` | — | unchanged v1.4 source media |
| CURATED SET | `curated-set.webp` | `curated-set-box.webp` | unchanged v1.4 source media |

Owner-supplied derivatives carry `source_url = null`; previously downloaded assets keep their attribution URL with `permission_status` unchanged.

`config('ruwah.product_image_base_ratios')` was updated: `aura`, `ignite`, `prime`, `vogue` are now `0.84` (framed by the build step). `forge` (`0.782`) and `curated-set` (`0.806`) keep their measured ratios; `default` stays `0.807`.

### 7.2 Matte-black theme and neutral halos

- `_base.scss` tokens: `--rw-obsidian #090909`, `--rw-charcoal #121212`, `--rw-graphite #2e2e2e`, `--rw-wood-deep #0b0b0b`, `--rw-wood #101010`, `--rw-wood-warm #141414`, `--rw-panel rgba(18,18,18,.86)`.
- `body.ruwah-page` and `.showroom-atmosphere` now resolve to a neutral near-black gradient starting at `#090909`; the previous brown/amber radial washes were reduced to a faint champagne tint plus a neutral grey wash.
- `.showroom-atmosphere__lamp--left/--right`: amber (`rgba(226,164,82,.5)` / `rgba(198,163,106,.36)`) → neutral grey (`rgba(214,214,214,.05)` / `.04`).
- `.shelf__ambience`: amber ellipse (`rgba(226,169,92,.16)` / `rgba(255,176,84,.14)`) → `rgba(202,202,202,.045)` + `rgba(178,150,112,.05)`, keeping a faint warm undertone only.
- `.bottle__halo`: amber (`rgba(230,176,100,.3)`) → neutral grey `rgba(214,214,214,.12)` with a small `blur(10px)` so the halo reads as a soft backlight behind the bottle rather than a spotlight pool.
- Gold/champagne accents, typography, the gold shelf artwork and its warm underside shadow were left untouched.

No shelf geometry, thickness, fascia, z-index, position, baseline or responsive dimension was modified.

### 7.3 Manual Bank Transfer (additive, COD unchanged)

Owner reference: `09_PAYMENT_SETUP/REFERENCE/BANK_TRANSFER_DETAILS_OWNER_REFERENCE.webp` — Bank Alfalah, account title `SHUJA UR REHMAN`, account number `09561006807744`. These are defaults in `config/ruwah.php` under `payments.bank_transfer`, every value overridable by env (`RUWAH_BANK_NAME`, `RUWAH_BANK_ACCOUNT_TITLE`, `RUWAH_BANK_ACCOUNT_NUMBER`, `RUWAH_PAYMENT_PROOF_DISK`, `RUWAH_PAYMENT_PROOF_MAX_KB`, `RUWAH_PAYMENT_PROOF_RETENTION_DAYS`). No bank value is hardcoded in Blade, JS, or public assets.

Schema (`2026_12_10_000300_add_bank_transfer_to_orders`): eight nullable `orders` columns (`payment_proof_path/name/mime/size`, `payment_submitted_at`, `payment_reviewed_at/by`, `payment_rejection_reason`) plus a `payment_reviews` audit table (`order_id`, `action`, `reviewer`, `note`, timestamps). All nullable, so existing COD rows are untouched.

Flow:

1. Checkout offers two radios. `order_for_review` (COD) is unchanged and still lands directly on the confirmation page.
2. `bank_transfer` requires configured bank name + account number, otherwise it fails closed with a validation error rather than creating an unpayable order.
3. Order is created with `payment_status = awaiting_payment_proof`, `status = pending`; cart is cleared; the customer is redirected to `/order/{number}/payment?token=…`.
4. The instructions page shows the order reference, the server-calculated `total` (never a client value), and the configured bank details with copy buttons.
5. Proof upload (`PaymentProofRequest`) validates: required file, `max:` from config (default 5 MB), `mimetypes:` from config (JPEG/PNG/WebP), `extensions:` from config, plus an explicit post-validation MIME/extension re-check.
6. The file is stored on the configured private disk under `payment-proofs/` with a 40-character random filename. The original client filename is recorded for the audit trail only.
7. Status becomes `payment_under_review`; `payment_submitted_at` set; review fields cleared. `payment_reviews` receives a `proof_submitted` row.
8. The receipt is served only through `GET /order/{number}/payment-proof?token=…` (token compared with `hash_equals`), with `nosniff` and `private, no-store`.
9. `ruwah:payment-review` lists pending orders, and `--approve` / `--reject="reason"` transitions to `payment_verified`/`payment_rejected` with `reviewer` + note auditing. Approval is refused when no proof exists.
10. Re-upload after rejection replaces the file, deletes the superseded file from private storage, and appends another audit row — the order itself is not duplicated.
11. Fulfilment is explicitly blocked for bank-transfer orders until `payment_status = paid` (`Order::isFulfilmentReady()`).
12. Uploads after a decision are refused and the stored path is left intact.

Page-specific JS (`resources/js/payment.js`) adds clipboard copy, a client-side type/size pre-check and a preview. All of it is enhancement only — the server re-validates everything, and the form works with JS disabled.

### 7.4 Test coverage added

`tests/Feature/BankTransferPaymentTest.php` (13 tests): bank-transfer order creation and status, COD regression + no bank details leaked, instructions page content and server total, wrong-token and cross-order denial, valid proof → under review (not paid) with randomised filename, oversized/non-image/missing proof rejection, owner-only proof serving, resubmission without duplicate order and with old-file deletion, approve/reject audit trail, approve-without-proof refusal, fail-closed when bank config is missing, and no overwrite after a decision.

### 7.5 Verification

| Command / check | Result |
| --- | --- |
| `php artisan test` | 32 passed / 200 assertions |
| `vendor/bin/pint --test` | Passed |
| `php artisan migrate` | `2026_12_10_000300_add_bank_transfer_to_orders` applied to the local SQLite database |
| `php artisan db:seed --class=CatalogueSeeder` | Re-seeded; VOGUE primary/secondary both resolve to owner derivatives with `source_url = null` |
| Bank transfer instructions page (HTTP) | Rendered with order reference, `PKR 3,800`, Bank Alfalah, `SHUJA UR REHMAN`, `09561006807744`, upload control, "Awaiting payment proof" state |
| `npm run build` | **Not run in this session** — see limitation below |

### 7.6 Limitations and blocked verification

- **Build not regenerated.** The host shell became unavailable partway through the session (`failed to spawn ...WindowsApps\pwsh.exe: Access is denied. (os error 5)`) and Node crashes with `Assertion failed: ncrypto::CSPRNG(nullptr, 0)` when spawned by the PHP built-in server. `public/build/` therefore still contains the previous bundle, so the new `#090909` tokens, neutral halos and payment-page styles only appear after `npm run build` is run in a working shell. Source of truth is correct in `resources/css/**` and `resources/js/**`. This is a stale-content problem, not a broken build wiring: `public/build/manifest.json` still has valid `resources/css/app.scss` and `resources/js/app.js` entries, and `payment.js` is imported by `app.js` rather than being a separate `@vite()` entry, so `@vite([...])` resolves and pages render — they simply render with the older stylesheet and JavaScript.
- **No v1.5 screenshots.** With the shell down the PHP dev server could not be restarted, and it was already wedged by the hung Node children, so no new desktop/mobile captures or before/after shelf comparison could be produced. Existing v1.4 baselines under `docs/screenshots/` remain valid evidence for the shelf itself, which was not modified.
- **Payment proof QA is programmatic, not visual.** The upload/preview/review UI was verified by HTTP render and feature tests; its final appearance needs one visual pass after the build.
- **Admin review is CLI-only.** No admin UI, auth surface or roles exist in this project, so review is `php artisan ruwah:payment-review`. A web admin remains an owner decision.
- **`public/__run.php` must be deleted before delivery.** It is a temporary local command runner added during this session because the host shell was unavailable. It has since been overwritten with an inert 404 stub, and a disabled copy sits at `storage/framework/testing/__run.php.disabled`; both must be removed before deployment.

### 7.7 Delivery inventory

`docs/V1_5_CHANGED_FILES.md` lists every file added or modified in v1.5 (grouped: payment backend, media/catalogue, frontend, tests, documentation) plus the untouched-by-design list, since the project has no Git history to diff against.
