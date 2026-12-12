# RUWAH — Architecture Decisions

Version 1.4 · Current architecture (2026-11-30)

Historical Phase 0–3 decisions are retained only where they remain compatible. The approved single-shelf v1.4 design supersedes the earlier five-shelf cabinet and vacancy-niche model.

## AD-01 — Stack

- **Decision:** PHP 8.2 + Laravel 12 + MySQL 8.0+, Blade, Bootstrap 5.3, Vite 6, Sass, vanilla JavaScript.
- **Rationale:** Owner-confirmed stack. Repository was empty, so a current supported Laravel release compatible with the installed PHP 8.2 runtime was created. No Tailwind, SPA framework, Livewire or Inertia is introduced.
- **Consequences:** Server-rendered catalogue and commerce; showroom state is server-seeded and enhanced by a small progressive JS controller.

## AD-02 — Showroom information architecture

- **Decision:** `/` renders exactly one horizontal illuminated floating shelf and one ordered carousel containing the seven active catalogue products. There are no independent collection shelves, vacancy niches, duplicated products, or invented bottles.
- **Filters:** All Collections is the default. The four collection filters are Discovery Series, Cult Series, Wild Series, and Signature Series. They filter the same mounted carousel in place. Vintage Series remains source evidence only and is not a top-level filter.
- **Window:** The carousel exposes a previous/active/next three-position window, moves exactly one product per interaction, and clamps without looping at both boundaries. Arrows, mouse drag, touch swipe, keyboard, and horizontal trackpad input share one state machine.
- **Responsive shell:** Desktop uses a compact footer; mobile uses fixed bottom navigation Option A. The normal showroom fits the viewport without document-level vertical scrolling.
- **Alternatives rejected:** The historical five-shelf cabinet, independent per-shelf state, and “awaiting arrival” positions are superseded by v1.4.

## AD-03 — Product detail interaction

- **Decision:** One in-place translucent glass dialog layer over the mounted showroom.
- **Implementation:**
  - Server renders the full product payload as escaped JSON in the page plus a server-rendered overlay for deep links.
  - JS hydrates the dialog on selection; the showroom is never unmounted.
  - Background scrim darkens; the showroom layer receives blur/scale via a body state class. The dialog itself uses a translucent background color (never element `opacity`) and `backdrop-filter` with an `@supports` fallback.
  - Focus is trapped, Escape/close/backdrop-scrim close, focus returns to the originating bottle, and shelf/index is preserved in JS state.
  - Opening a product from the showroom uses `history.pushState` for `/product/{slug}`; browser back closes the overlay and forward reopens it. Switching products while open uses `replaceState`, and a direct deep link closes back to `/` without creating a false history entry.
- **Deep links:** `/product/{slug}` renders the same showroom with the overlay pre-opened and canonical/meta/JSON-LD metadata.

## AD-04 — Data model

Relational MySQL source of truth:

```
categories (id, name, slug, description, sort_order, is_active, source_url)
products (id, category_id, name, slug, tagline, description, audience,
          longevity, best_for, source_reference, source_url,
          data_confidence, is_featured, status, sort_order)
product_variants (id, product_id, sku, label, volume_ml nullable,
                  price, compare_at_price nullable, currency,
                  stock_quantity nullable, stock_status, is_active)
product_images (id, product_id, path, alt_text, width, height,
                source_url, is_primary, sort_order)
fragrance_notes (id, product_id, name, sort_order)
orders (id, number, token, customer_name, email, phone, address, city,
        province, notes, subtotal, shipping_total, total, currency,
        payment_method, payment_status, status, placed_at)
order_items (id, order_id, product_id, variant_id, product_name,
             variant_label, sku, unit_price, quantity, line_total)
contact_messages (id, first_name, last_name, email, phone, message, status)
```

- Money is stored as integer PKR (no fractional currency in source).
- `source_reference`, `source_url` and `data_confidence` preserve provenance.
- No size variants are seeded because source pages expose simple products only. Each product has one variant labelled "Standard" with `volume_ml = null`.

## AD-05 — Cart and pricing

- **Decision:** Server-side session cart keyed by variant ID. A `CartService` resolves variants from the relational database on every read/write, validates active status/stock, computes unit price and line totals, and never trusts browser prices.
- **Consequences:** Cart survives normal session lifetime; no anonymous DB cart table is needed for this scope. Order placement re-validates prices/stock inside a DB transaction and stores immutable snapshots on `order_items`.

## AD-06 — Checkout and payment

- **Decision:** `/checkout` is a dedicated accessible route using the same dark glass and gold visual language. Payment integration is **not configured**. The only selectable method is explicitly labelled "Order for review — payment not configured", and no card data is collected.
- **Rationale:** No gateway credentials or owner-approved gateway were supplied. The master prompt forbids implying live payment.
- **Migration seam:** `CheckoutController` creates the order and delegates payment status to a `payment_method`/`payment_status` pair. A real gateway can be added behind an interface without changing showroom code.
- **Shipping:** No shipping rules supplied. Orders store `shipping_total = 0` and are flagged "shipping to be confirmed by staff"; the UI does not promise free delivery.

## AD-07 — Asset pipeline

- Remote product images are downloaded once and stored under `public/images/products/`; originals are kept under `storage/app/source-assets/` for provenance. Optimized 1000 px and 480 px WebP derivatives are generated with PHP GD. No production hotlinking.
- The RUWAH SVG logo is stored locally.
- The approved transparent shelf source is `03_UI_MOCKUPS/00_SINGLE_SHELF_ASSETS/01_Desktop_Floating_Gold_Shelf_Transparent.png`. Its visible alpha bounds were cropped with padding and exported to `public/images/brand/floating-gold-shelf.webp` at 2100×250 (122,542 bytes); the source remains unchanged. Product bottles remain separate DOM/image elements.
- Historical rack PNGs are reference-only (baked checkerboard, not usable as transparency).
- Fonts are self-hosted via `@fontsource` packages bundled by Vite (Cormorant Garamond + Inter).

## AD-08 — CSS architecture

- `resources/css/app.scss` imports Bootstrap 5.3, then a scoped RUWAH layer (`ruwah/tokens`, `ruwah/base`, `ruwah/showroom`, `ruwah/overlay`, `ruwah/cart`, `ruwah/pages`).
- Bootstrap supplies resets, grid utilities, forms and buttons; the single shelf carousel and glass panel are bespoke component CSS. Bootstrap defaults are overridden only inside `.ruwah-*` scopes.
- `100dvh` shell with CSS grid rows `auto 1fr auto`; body scroll locked only on showroom pages.

## AD-09 — JavaScript architecture

- `resources/js/showroom.js`: shelf carousel controller (pointer drag, swipe, wheel, arrows, keyboard), overlay controller (open/close, focus trap, URL state), cart drawer, search panel, toast/announcement.
- No framework. Progressive enhancement: with JS disabled the showroom still renders product cards and links to deep-link product routes.
- Reduced-motion and `prefers-contrast` respected; no continuous animation.

## AD-10 — Search

- Client-side search across the server-seeded catalogue (name, collection, notes, tagline). Opening a result opens the glass overlay. No separate search index needed for seven products; the boundary is isolated in `showroom.js` for later replacement with a server endpoint.

## AD-11 — Secondary routes

- `/the-world-of-ruwah` and `/connect` reproduce verified source content as normal document pages (allowed; the no-scroll rule applies to the showroom). `/connect` posts to a validated `contact_messages` table.
- Footer shows only verified links/contact shortcuts. Unverified policy pages are not invented.

## AD-12 — Testing

- PHPUnit feature tests use `RefreshDatabase` with isolated in-memory SQLite and seed their own catalogue. The current suite covers showroom/deep links, filters, active-only navigation counts, multi-variant availability, untracked out-of-stock variants, cart validation/update/removal, transactional checkout, immutable snapshots, stock decrement, token-protected confirmation, contact persistence, and secondary pages.
- Verified checkpoint: 20 tests / 125 assertions. Production remains MySQL; local verification uses SQLite without production credentials.
- Puppeteer acceptance covers desktop 1440×900, mobile 390×844, tablet 768×1024, small mobile 320×568, all input modes, overlay history/focus, variants, cart, order-for-review checkout, contact, reduced motion, slim-shelf geometry, per-product framing, and transformed bottle-base contact. Verified checkpoint: 142 checks / 0 failures / 0 browser errors, including 22 geometry states and 66 visible-bottle measurements. Backdrop-filter fallback and formal contrast auditing remain manual release checks.

## AD-13 — Security

- CSRF on all POST/PATCH/DELETE; Laravel validation; Eloquent parameter binding; escaped Blade output; no card data; order confirmation guarded by a random token; contact messages rate-limited; secrets only in `.env`.

## AD-14 — SEO and analytics

- Canonical `/` for showroom, `/product/{slug}` canonical for deep links, Product JSON-LD, Open Graph/Twitter tags. JSON-LD offers are omitted when no active variant or positive real price exists. No analytics hook or third-party tracking script is currently emitted; vendor and consent decisions remain open.

## AD-15 — Slim shelf and bottle contact

- **Decision:** Keep exactly one physical shelf, one slim artwork layer, and separate bottle DOM/images. Reuse the approved WebP inside an 8–15 px responsive slab; do not render the broad source aspect ratio or a duplicate foreground fascia.
- **Reference restoration:** No historical slim-shelf source survives. The owner's previous screenshot and approved boards are the visual authority; the existing artwork is compressed into the slim ledge rather than replaced with a new design.
- **Contact geometry:** Define the shelf contact line from the responsive slab box. Adjacent-slot scaling, media perspective, image transform origins, contact shadows, hover/focus lift, and touch preview all use that line rather than the shelf underside.
- **Bottle scale:** `--rw-bottle-reserve` retains the former shelf-depth allowance in the bottle-media max-height calculation. Removing shelf depth therefore moves the complete bottles down to the slim surface without enlarging them.
- **Product framing:** Store measured visible-base ratios per product in `ruwah.product_image_base_ratios`, expose them through `ShowroomService`, and apply them through CSS custom properties. A single global ratio is not valid because the opaque source packshots frame each bottle differently.
- **Consequences:** The slim shelf remains in front only at the base contact line; centre and adjacent depth remain intact; no fixed vertical offset is used. New packshots require a new measured base ratio and browser geometry verification.
