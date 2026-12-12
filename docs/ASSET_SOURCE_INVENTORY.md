# RUWAH — Asset Source Inventory

Product and logo assets were downloaded during Phase 0 from the public RUWAH website. The approved v1.4 shelf artwork is owner-supplied in the handoff package. Originals are retained in `storage/app/source-assets/` or the handoff asset folder (not web-served). Optimized derivatives live in `public/images/products/` and `public/images/brand/`.

| Local file | Source page(s) | Product / category | Original URL | Original dimensions | HTTP | Local dimensions | Type | Notes |
|---|---|---|---|---|---|---|---|---|
| `public/images/brand/ruwah-logo.svg` | All 8 snapshots | Brand logo | `https://ruwahfragrances.com/wp-content/uploads/2026/06/ruwah-logo-d-1.svg` | 1967.67 × 503.29 viewBox | 200 | SVG | Logo | Gold `#BD8E31` + ivory `#FAF1DD`; used in header/footer |
| `public/images/products/aura.webp` / `-480.webp` | Home, Wild Series, live product | AURA (Wild Series) | `https://ruwahfragrances.com/wp-content/uploads/2026/06/AURA.webp` | 1254 × 1254 | 200 | 1000 × 1000 / 480 × 480 | Product packshot | Dark studio background; edge-masked in CSS |
| `public/images/products/aura-box.webp` / `-480.webp` | Live product gallery | AURA secondary | `https://ruwahfragrances.com/wp-content/uploads/2026/06/AURA-BOX.webp` | 1254 × 1254 | 200 | 1000 × 1000 / 480 × 480 | Product packshot | Gallery image 2 |
| `public/images/products/forge.webp` / `-480.webp` | Home, Vintage Series, live product | FORGE (Vintage Series) | `https://ruwahfragrances.com/wp-content/uploads/2026/06/FORGE.webp` | 1254 × 1254 | 200 | 1000 × 1000 / 480 × 480 | Product packshot | Dark studio background |
| `public/images/products/forge-box.webp` / `-480.webp` | Live product gallery | FORGE secondary | `https://ruwahfragrances.com/wp-content/uploads/2026/06/FORGE-BOX.webp` | 1254 × 1254 | 200 | 1000 × 1000 / 480 × 480 | Product packshot | Gallery image 2 |
| `public/images/products/ignite.webp` / `-480.webp` | Home, Signature Series, live product | IGNITE (Signature Series) | `https://ruwahfragrances.com/wp-content/uploads/2026/06/IGNITE.webp` | 1254 × 1254 | 200 | 1000 × 1000 / 480 × 480 | Product packshot | Dark studio background |
| `public/images/products/ignite-box.webp` / `-480.webp` | Live product gallery | IGNITE secondary | `https://ruwahfragrances.com/wp-content/uploads/2026/06/IGNITE-BOX.webp` | 1254 × 1254 | 200 | 1000 × 1000 / 480 × 480 | Product packshot | Gallery image 2 |
| `public/images/products/prime.webp` / `-480.webp` | Home, Vintage Series, live product | PRIME (Vintage Series) | `https://ruwahfragrances.com/wp-content/uploads/2026/06/PRIME.webp` | 1254 × 1254 | 200 | 1000 × 1000 / 480 × 480 | Product packshot | Dark studio background |
| `public/images/products/prime-box.webp` / `-480.webp` | Live product gallery | PRIME secondary | `https://ruwahfragrances.com/wp-content/uploads/2026/06/PRIME-BOX.webp` | 1254 × 1254 | 200 | 1000 × 1000 / 480 × 480 | Product packshot | Gallery image 2 |
| `public/images/products/vogue.webp` / `-480.webp` | Home, Wild Series, live product | VOGUE (Wild Series) | `https://ruwahfragrances.com/wp-content/uploads/2026/06/VOGUE.webp` | 1254 × 1254 | 200 | 1000 × 1000 / 480 × 480 | Product packshot | Dark studio background |
| `public/images/products/vogue-box.webp` / `-480.webp` | Live product gallery | VOGUE secondary | `https://ruwahfragrances.com/wp-content/uploads/2026/06/VOGUE-BOX.webp` | 1254 × 1254 | 200 | 1000 × 1000 / 480 × 480 | Product packshot | Gallery image 2 |
| `public/images/products/discovery-set.webp` / `-480.webp` | Home, Discovery Set page, live product | Discovery Set | `https://ruwahfragrances.com/wp-content/uploads/2026/07/Testers.webp` | 1254 × 1254 | 200 | 1000 × 1000 / 480 × 480 | Product packshot | Depicts five 5 ml testers |
| `public/images/products/curated-set.webp` / `-480.webp` | Cult Series page, live product | Curated Set | `https://ruwahfragrances.com/wp-content/uploads/2026/07/FOR-HIM.webp` | 1254 × 1254 | 200 | 1000 × 1000 / 480 × 480 | Product packshot | **Ambiguous** — visibly depicts FORGE + PRIME, not a distinct gift set. Owner asset needed. |
| `public/images/products/curated-set-box.webp` / `-480.webp` | Live product gallery | Curated Set secondary | `https://ruwahfragrances.com/wp-content/uploads/2026/07/FOR-HER.webp` | 1254 × 1254 | 200 | 1000 × 1000 / 480 × 480 | Product packshot | Second image labelled CURATED SET - Image 2 |

## Owner-supplied v1.5 product media

Source of truth: `08_PRODUCT_ASSETS/`. Originals are preserved byte-for-byte and are never served. All production derivatives below were generated with GD from the owner-supplied transparent PNG drafts.

| Draft (transparent PNG, 1254×1254) | Production derivatives | Dimensions | Used for |
|---|---|---|---|
| `BOTTLE_ONLY/AURA_BOTTLE.png` | `aura.webp`, `aura-480.webp` | 1000×1000 / 480×480 | AURA shelf + gallery primary |
| `BOTTLE_WITH_BOX/AURA_BOTTLE_WITH_BOX.png` | `aura-box.webp`, `aura-box-480.webp` | 1000×1000 / 480×480 | AURA gallery secondary (rebuilt from the preserved JPEG — see note) |
| `BOTTLE_ONLY/IGNITE_BOTTLE.png` | `ignite.webp`, `ignite-480.webp` | 1000×1000 / 480×480 | IGNITE shelf + gallery primary |
| `BOTTLE_WITH_BOX/IGNITE_BOTTLE_WITH_BOX.png` | `ignite-box.webp`, `ignite-box-480.webp` | 1000×1000 / 480×480 | IGNITE gallery secondary |
| `BOTTLE_ONLY/VOGUE_BOTTLE.png` | `vogue.webp`, `vogue-480.webp` | 1000×1000 / 480×480 | VOGUE shelf + gallery primary |
| `BOTTLE_WITH_BOX/VOGUE_BOTTLE_WITH_BOX.png` | `vogue-box.webp`, `vogue-box-480.webp` | 1000×1000 / 480×480 | VOGUE gallery secondary |
| `BOTTLE_ONLY/PRIME_BOTTLE.png` | `prime.webp`, `prime-480.webp` | 1000×1000 / 480×480 | PRIME shelf + gallery primary |
| `BOTTLE_WITH_BOX/PRIME_BOTTLE_WITH_BOX.png` | `prime-box.webp`, `prime-box-480.webp` | 1000×1000 / 480×480 | PRIME gallery secondary |
| `BOTTLE_ONLY/GHOST_BOTTLE.png` | `ghost.webp`, `ghost-480.webp` | 1000×1000 / 480×480 | **Staged, not published** — no catalogue data |
| `BOTTLE_WITH_BOX/GHOST_BOTTLE_WITH_BOX.png` | `ghost-box.webp`, `ghost-box-480.webp` | 1000×1000 / 480×480 | **Staged, not published** |
| `BOTTLE_ONLY/BLIND_BOTTLE.png` | `blind.webp`, `blind-480.webp` | 1000×1000 / 480×480 | **Staged, not published** — no catalogue data |
| `BOTTLE_WITH_BOX/BLIND_BOTTLE_WITH_BOX.png` | `blind-box.webp`, `blind-box-480.webp` | 1000×1000 / 480×480 | **Staged, not published** |
| `BOTTLE_ONLY/SHADE_BOTTLE.png` | `shade.webp`, `shade-480.webp` | 1000×1000 / 480×480 | **Staged, not published** — no catalogue data |
| `BOTTLE_WITH_BOX/SHADE_BOTTLE_WITH_BOX.png` | `shade-box.webp`, `shade-box-480.webp` | 1000×1000 / 480×480 | **Staged, not published** |
| 3 × attar images | none | — | **Not derived** — product names unverified |

Derivative framing (deterministic, see `docs/IMPLEMENTATION_LOG.md` §7.1):

- alpha bounding box measured at threshold 30, cropped to content;
- bottle-only derivatives framed to 73% canvas height with the bottle base at 84%;
- bottle-with-box derivatives framed to 80% canvas height with the base at 90%;
- exported as WebP quality 90 (original JPEGs and PNG drafts untouched).

**AURA packaging note:** the transparent draft lost the near-black box body during cut-out, so `aura-box.webp` was rebuilt from the preserved owner JPEG instead of shipping a damaged cut-out.

Staged GHOST / BLIND / SHADE derivatives exist so the owner can enable them immediately after supplying price, notes, collection, SKU and stock. They are deliberately absent from `CatalogueSeeder`.

Attar images remain unused. Their filenames do not establish a product name, collection or claim, and no catalogue record was invented for them.

## Approved single-shelf asset (v1.4)

| Local file | Source | Original dimensions | Processing | Local dimensions | Notes |
|---|---|---|---|---|---|
| `public/images/brand/floating-gold-shelf.webp` | `03_UI_MOCKUPS/00_SINGLE_SHELF_ASSETS/01_Desktop_Floating_Gold_Shelf_Transparent.png` | 2172×724 RGBA PNG, 783 KB | Thresholded alpha bounds `(48, 277, 2124, 503)`, cropped with padding to `(36, 265, 2136, 515)`, exported with alpha | 2100×250 WebP, 122,542 bytes | Current showroom shelf; source unchanged; bottles remain separate DOM/images; existing artwork is rendered in one owner-approved slim ledge layer |

## Slim shelf and product framing

- The shelf WebP is 2100×250 RGBA. Measured alpha bounds are approximately `(11, 0, 2090, 250)` at alpha 255 and `(14, 15, 2086, 228)` at alpha 16.
- The source artwork depicts a broad platform. The owner's previous screenshot and approved boards instead require a slim floating ledge, so the existing WebP is rendered inside one `clamp(8px, 0.74vw, 15px)` slab with explicit width/height. No duplicate foreground layer is used.
- At the 1919×915 reference viewport, the restored ledge measures 14.2 px; the older reference's gold band measured 14 px. Bottle media height compensates for the removed shelf depth so product scale remains stable.
- Product WebPs and their 480 px derivatives are fully opaque square images; there is no transparent padding to compensate for. Their visible bottle-base positions differ, so clipping and transform origins use measured per-product ratios.

| Product slug | Measured visible-base ratio |
| --- | --- |
| `aura` | 0.84 |
| `forge` | 0.782 |
| `ignite` | 0.84 |
| `prime` | 0.84 |
| `vogue` | 0.84 |
| `curated-set` | 0.806 |
| `discovery-set` | 0.807 |

AURA, IGNITE, PRIME and VOGUE now carry the owner-supplied bottle-only derivatives, which the media build step frames to a 0.84 base. FORGE and the two sets still use the original v1.4 source media and their measured ratios. These ratios are presentation metadata in `config/ruwah.php`; they do not alter catalogue facts, prices, variants, or source images.

## Not used in production

| Asset | Reason |
|---|---|
| `World-of-Ruwah-page.webp` | Downloaded? No — editorial only; not required for the showroom. Could be added later. |
| All five `03_UI_MOCKUPS/00_RACK_ASSETS/*.png` | Reference only. Checkerboard is baked into pixels (no usable alpha), and depicted bottles are not RUWAH catalogue products. Cabinet is rebuilt in CSS. |
| WordPress theme CSS/JS, Elementor/Swiper bundles, plugins | Not copied. Old presentation and minified code are prohibited. |
| Remote URLs in `<img src>` | Not hotlinked in production; local derivatives are used. |

## Optimization policy

- Source 1254 px WebP → 1000 px (detail/gallery) and 480 px (shelf/card) WebP at quality 84 with GD.
- Owner transparent PNG drafts → alpha-cropped, re-framed 1000 px and 480 px WebP at quality 90 with GD; no halo, fringe or clipping artifacts observed at 100% over matte black and checkerboard.
- Width/height attributes are always provided to prevent layout shift.
- All catalogue images are local; no third-party request is needed to render the showroom.
