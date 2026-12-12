# RUWAH — Reverse Engineering Inventory

Phase 0 output. Every item is classified as **Verified** (directly observed in supplied owner material), **Inferred** (reasonable reading that still needs confirmation), or **Unknown**.

Repository state at audit: **empty of application code**. No PHP/Laravel/MySQL application, package manifest, Blade files, build pipeline, commerce backend, tests or deployment configuration existed. Only the owner handoff package, reference documents, mockups and HTML snapshots were present.

## 1. Confirmed technology stack

| Item | Value | Status |
|---|---|---|
| Backend | PHP + Laravel | Verified — owner decision (`00_START_HERE/TECH_STACK_DECISION.md`) |
| Database | MySQL | Verified — owner decision |
| Presentation | Laravel Blade | Verified — owner decision (default for new repo) |
| CSS framework | Bootstrap 5.3 | Verified — owner decision |
| Custom UI | Scoped CSS + lightweight vanilla JS | Verified — owner decision |
| Installed PHP | 8.2.29 (CLI, ZTS, VS16 x64) | Verified — environment inspection |
| Installed Composer | 2.8.11 | Verified — environment inspection |
| Installed Node / npm | v24.14.1 / 11.11.0 | Verified — environment inspection |
| Installed MySQL servers | MySQL 8.0 and 9.0 Windows services running | Verified — environment inspection |
| Laravel version created | Laravel 12.0.0 skeleton, framework 12.71.0 | Verified — Composer output |
| Vite | 6.x (Laravel 12 default) | Verified — package install |

Bootstrap 5.3, Sass and the chosen fonts are installed through npm/Vite. Tailwind (present in the Laravel skeleton) was removed to comply with the owner decision.

## 2. Supplied HTML snapshots

All eight files live in `04_REFERENCE_WEBSITE_SOURCE/HTML_PAGE_SNAPSHOTS/` and were treated as read-only. Scripts were not executed. Summary of observed content:

| # | File | Page / route | Title | Observed sections | Source-derived products |
|---|---|---|---|---|---|
| 01 | `01_home.html` | `/` | Ruwah Fragrances – Presence Redefined | Promo hero, collection tiles, quote, best sellers, collection identities, trust strip, footer | AURA (PKR 3,800), FORGE (3,800), IGNITE (4,800), PRIME (4,800), Curated Set (6,000), Discovery Set (1,600), VOGUE (4,800) |
| 02 | `02_cult-series.html` | `/product-category/cult-series/` | Cult Series – Ruwah Fragrances | "Curated Set" listing | Curated Set (PKR 6,000), product ID 1517 |
| 03 | `03_discovery-set.html` | `/product-category/discovery-set/` | Discovery Set – Ruwah Fragrances | "Discovery Set" listing | Discovery Set (PKR 1,600), product ID 1357 |
| 04 | `04_signature-series.html` | `/product-category/signature-series/` | Signature Series – Ruwah Fragrances | "The Signature" listing | IGNITE (PKR 4,800), product ID 1167 |
| 05 | `05_vintage-series.html` | `/product-category/vintage-series/` | Vintage Series – Ruwah Fragrances | "For Him" listing | FORGE (PKR 3,800, ID 1172), PRIME (PKR 4,800, ID 1168) |
| 06 | `06_wild-series.html` | `/product-category/wild-series/` | Wild Series – Ruwah Fragrances | "For Her" listing | AURA (PKR 3,800, ID 1173), VOGUE (PKR 4,800, ID 1174) |
| 07 | `07_the-world-of-ruwah.html` | `/the-world-of-ruwah/` | The World of Ruwah – Ruwah Fragrances | Brand story, name meaning, philosophy, closing statement | — |
| 08 | `08_connect.html` | `/connect/` | Connect – Ruwah Fragrances | Contact intro, inquiries, hours, social links, contact form | — |

### Shared header navigation observed
`The World of Ruwah`, `Collections`, `Vintage Series`, `Wild Series`, `Signature Series`, `Discovery Set`, `Cult Series`, `Journal`, `Connect`. Announcement bar: "RUWAH WILD SERIES COMING SOON".

### Shared footer observed
Quick links: The World of Ruwah, Journal, Terms of Services, Support, Connect, Exchange Policy, Refund Policy, Track Your Order. Contact: WhatsApp `+92 309 5021205`, `info@ruwahfragrances.com`. Social: Facebook, Instagram, TikTok. Copyright © 2026 Ruwah Fragrances. Business hours: Mon–Fri 10 AM–08 PM; Sat–Sun 02 PM–10 PM (home footer); the Connect page states Mon–Fri 10:00–20:00 PKT and Sat 14:00–22:00 PKT (minor inconsistency, recorded in Open Questions).

### Home page copy (verified source copy, usable as editorial)
- "The Fragrance you wear Speaks before you do."
- "Curated by you. Defined by Presence." / "Choose Any 2 Fragrances for PKR 6,000"
- "Discover your Signature." / "Choose Any 3 Fragrances for PKR 1,600." ← inconsistent with Discovery Set listing; **not implemented**
- "The Collection — Five Identities. One World."
- Product taglines: AURA "Refined, elegant, and timeless."; FORGE "Bold, grounded, and dependable."; IGNITE "Confident, magnetic, and unforgettable."; PRIME "Driven, disciplined, and ambitious."; VOGUE "Modern, expressive, and distinctive."
- "Your fragrance is your message, your scented slogan." — Maurice Roucel
- Trust strip: Lasting Performance; Nationwide Delivery; 07-Day Assurance.

### The World of Ruwah copy (verified)
"Some Impressions are made before a single word is Spoken." / "Confidence. Character. Presence." / RUWAH name inspired by Arabic "Rūḥ" (spirit, soul, essence) / philosophy statements / "Presence, Refined."

### Connect details (verified snapshot)
- General inquiries: `info@ruwahfragrances.com`
- Order inquiries: `sales@ruwahfragrances.com`
- Response window: 24–48 hours
- WhatsApp: `+92 309 5021205`
- Hours: Mon–Fri 10:00–20:00 PKT; Sat 14:00–22:00 PKT
- Instagram, TikTok, Facebook links present.
- Form fields: First Name, Last Name, Phone Number, Email, Message.

## 3. Live product-page observations (additional evidence gathered in Phase 0)

The current public site was accessible from the build environment. Product pages were fetched read-only to replace missing snapshot product detail (the snapshots only contain category listings). These facts are **source-observed but still require owner confirmation before production**.

| Product | Collection | Price (PKR) | Source product ID | Description summary | Key notes (source order) | Longevity | Best for | Designed for |
|---|---|---:|---:|---|---|---|---|---|
| AURA | Wild Series | 3,800 | 1173 | Delicate bouquet of luminous florals and sweet fruits; elegance, charm, femininity. | Pear Blossom, Gardenia, Jasmine, Frangipani, Brown Sugar, Patchouli | 6–8 hours | Daytime, Brunch, Spring & Summer, Special Occasions | Women |
| FORGE | Vintage Series | 3,800 | 1172 | Fresh and magnetic; sparkling bergamot, aromatic spices, warm woods. | Bergamot, Pepper, Lavender, Vetiver, Ambroxan, Cedar | 8–10 hours | Daily Wear, Office, Casual Outings, Evening | Men |
| IGNITE | Signature Series | 4,800 | 1167 | Rich blend of warm tobacco, creamy vanilla and exotic spices. | Tobacco Leaf, Vanilla, Tonka Bean, Cacao, Dried Fruits | 08–10 hours | Evening Wear, Winter, Formal Occasions, Date Nights | Unisex |
| PRIME | Vintage Series | 4,800 | 1168 | Fresh citrus, juicy pineapple and smoky woods; leadership. | Bergamot, Pineapple, Blackcurrant, Birch, Oakmoss, Musk | 8–10 hours | Office, Daily Wear, Business Meetings, All Seasons | Men |
| VOGUE | Wild Series | 4,800 | 1174 | Aromatic lavender, orange blossom and smooth vanilla. | Lavender, Orange Blossom, Jasmine Sambac, Vanilla, Cedarwood, Musk | 8–10 hours | Office, Evening, Parties, All Seasons | Women |
| Discovery Set | Discovery Set | 1,600 | 1357 | Curate three 5 ml testers; personal introduction to the house. | — (set) | — | Finding Your Signature, Exploring the Collection, Travel, Gifting | Men, Women, Unisex |
| Curated Set | Cult Series | 6,000 | 1517 | Handpick favourite RUWAH fragrances (excluding Signature Collection). | — (set) | — | Personal Collection, Gifting, Couples, Exploring the House | Everyone |

Primary source pages:
- `https://ruwahfragrances.com/product/aura/`
- `https://ruwahfragrances.com/product/forge/`
- `https://ruwahfragrances.com/product/ignite/`
- `https://ruwahfragrances.com/product/prime/`
- `https://ruwahfragrances.com/product/vogue/`
- `https://ruwahfragrances.com/product/discovery-set/`
- `https://ruwahfragrances.com/product/curated-set/`

The source pages also display "Get Rs. 500 Off on Prepaid Orders" and a "DNA" comparison line per product. Neither is implemented: the discount has no configured rules, and the DNA comparison is omitted pending owner approval.

## 4. Image inventory and product mapping

All media below are **publicly accessible** and were downloaded as bytes. Local optimized derivatives are recorded in `docs/ASSET_SOURCE_INVENTORY.md`.

| Source page | Item | Original image URL | Observed alt | Classification |
|---|---|---|---|---|
| Home / Wild / live product | AURA | `https://ruwahfragrances.com/wp-content/uploads/2026/06/AURA.webp` | AURA | Product packshot |
| Home / Vintage / live product | FORGE | `https://ruwahfragrances.com/wp-content/uploads/2026/06/FORGE.webp` | FORGE | Product packshot |
| Home / Signature / live product | IGNITE | `https://ruwahfragrances.com/wp-content/uploads/2026/06/IGNITE.webp` | IGNITE | Product packshot |
| Home / Vintage / live product | PRIME | `https://ruwahfragrances.com/wp-content/uploads/2026/06/PRIME.webp` | PRIME | Product packshot |
| Home / Wild / live product | VOGUE | `https://ruwahfragrances.com/wp-content/uploads/2026/06/VOGUE.webp` | VOGUE | Product packshot |
| Cult category / live product | Curated Set | `https://ruwahfragrances.com/wp-content/uploads/2026/07/FOR-HIM.webp` | CURATED SET | **Ambiguous** — image visibly depicts FORGE and PRIME bottles, not a distinct set. Recorded as a media-quality gap. |
| Discovery category / live product | Discovery Set | `https://ruwahfragrances.com/wp-content/uploads/2026/07/Testers.webp` | DISCOVERY SET | Product set image (5 ml testers) |
| All pages | RUWAH logo | `https://ruwahfragrances.com/wp-content/uploads/2026/06/ruwah-logo-d-1.svg` | — | Brand logo (SVG, gold + ivory) |
| World page | Editorial image | `https://ruwahfragrances.com/wp-content/uploads/2026/07/World-of-Ruwah-page.webp` | — | Editorial / brand story |
| Live product pages | Box shots | `.../AURA-BOX.webp`, `FORGE-BOX.webp`, `IGNITE-BOX.webp`, `PRIME-BOX.webp`, `VOGUE-BOX.webp` | "<NAME> - Image 2" | Secondary gallery packshot |
| Live Curated Set | Second image | `.../FOR-HER.webp` | CURATED SET - Image 2 | Secondary set image |

No CSS background-image product assets were found beyond the listed `<img>` media. Remote originals are 1254×1254 WebP for packshots. The logo is a 1967.67×503.29 SVG viewBox.

## 5. Commerce behaviour observed

- Markup is WordPress/WooCommerce generated.
- Product/category URLs follow `/product/{slug}/` and `/product-category/{slug}/`.
- Simple products: no variation `<form>` or size selectors were found on the live product pages. The approved mockup's 30/50/100 ml sizes are **illustrative only** and must not be seeded as real variants.
- Product listings expose `instock`, `shipping-taxable`, `purchasable`, `product-type-simple` classes. Current stock quantity is **unknown**.
- Cart is WooCommerce-native; add-to-cart links appear as `?add-to-cart={id}`.
- Payment gateway, COD rules, shipping zones, taxes, coupon rules, account behaviour and order backend are **unknown** — the snapshots cannot prove them.
- The home page contains an apparent offer contradiction ("Choose Any 3 Fragrances for PKR 1,600" vs Discovery Set at PKR 1,600). Not implemented.

## 6. Source coverage gaps

1. No WordPress database, media library, plugin list or admin export.
2. No product-page snapshots (partially mitigated by live product-page fetches above).
3. No verified variants, SKUs, stock quantities or weights.
4. No payment, shipping, tax, coupon or refund configuration.
5. No policy page content (`/terms`, `/support`, `/exchange-policy`, `/refund-policy`, `/track-your-order`, `/journal`).
6. Curated Set primary image is ambiguous.
7. No owner confirmation of current prices or offers.
8. No analytics/consent configuration.
9. No approved high-resolution transparent packshots; downloaded photos have dark studio backgrounds and are used with CSS edge masking.

## 7. Rack references

All five images in `03_UI_MOCKUPS/00_RACK_ASSETS/` were inspected. `05_Classic_Walnut_Heirloom_Cabinet.png` was the historical primary direction (carved dark walnut, arch, warm LED strips, five shelves × three bottles). The PNGs contain a **baked checkerboard pattern**, not true alpha, so the rack photo is not used as a production shell. Rack bottles are never used as product imagery.

**v1.4 supersession (2026-11-30):** the five-shelf cabinet is no longer the approved design. The current showroom uses exactly one floating shelf rendered from `03_UI_MOCKUPS/00_SINGLE_SHELF_ASSETS/01_Desktop_Floating_Gold_Shelf_Transparent.png`, with real product elements kept separate from the shelf artwork.

Approved overlay mockups (`01_APPROVED_GLASS_OVERLAY/`) establish: warm-charcoal translucent panel, champagne-gold edge, dimmed/blurred rack behind, desktop split layout, mobile near-full-screen sheet, gold serif display type.
