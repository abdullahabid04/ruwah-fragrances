# Original Website Source Audit — Browser/Inspect HTML Snapshots

## Scope and limitations
The owner supplied eight saved HTML page snapshots from `ruwahfragrances.com`. They are included unchanged under `HTML_PAGE_SNAPSHOTS/`. These are browser/Inspect-derived HTML documents, not a full WordPress backup or database export.

Included pages:
1. Home
2. Cult Series
3. Discovery Set
4. Signature Series
5. Vintage Series
6. Wild Series
7. The World of Ruwah
8. Connect

The snapshots expose rendered page content, navigation, selected product/category links, image URLs, visible prices, and some WordPress/WooCommerce front-end clues. They do **not** establish full backend behaviour, admin configuration, complete inventory, payment gateway configuration, shipping rules, private plugin settings, or all product detail pages. Some images/styles/scripts are referenced remotely rather than included as local assets.

## Source-derived page and content observations
- **Home** (`/`): Home hero copy; collection navigation; curated/discovery promotional blocks; collection tiles; best-seller cards; footer and policy links.\n- **Cult Series** (`/product-category/cult-series/`): Visible listing: Curated Set, shown at PKR 6,000; product link `/product/curated-set/`.\n- **Discovery Set** (`/product-category/discovery-set/`): Visible listing: Discovery Set, shown at PKR 1,600; product link `/product/discovery-set/`.\n- **Signature Series** (`/product-category/signature-series/`): Visible listing: IGNITE, shown at PKR 4,800; product link `/product/ignite/`; displayed rating 5.00/5.\n- **Vintage Series** (`/product-category/vintage-series/`): Visible listings: FORGE PKR 3,800 and PRIME PKR 4,800; both displayed rating 5.00/5.\n- **Wild Series** (`/product-category/wild-series/`): Visible listings: AURA PKR 3,800 (rating 5.00/5) and VOGUE PKR 4,800 (rating 4.75/5).\n- **The World of Ruwah** (`/the-world-of-ruwah/`): Brand-story page with narrative about RUWAH, presence, identity, and the name's inspiration.\n- **Connect** (`/connect/`): Contact page: general and order inquiry email addresses, stated response window, business hours, contact form fields and social links.\n
## Visible product and offer observations

| Source page | Visible item | Price shown in snapshot | Product/category URL |
|---|---|---:|---|
| Wild Series | AURA | PKR 3,800 | `/product/aura/` |
| Vintage Series | FORGE | PKR 3,800 | `/product/forge/` |
| Signature Series | IGNITE | PKR 4,800 | `/product/ignite/` |
| Vintage Series | PRIME | PKR 4,800 | `/product/prime/` |
| Wild Series | VOGUE | PKR 4,800 | `/product/vogue/` |
| Discovery Set | Discovery Set | PKR 1,600 | `/product/discovery-set/` |
| Cult Series | Curated Set | PKR 6,000 | `/product/curated-set/` |

These are **snapshot observations**, not a guarantee of current prices, stock, variants, or active offers. Re-verify with the live owner-approved catalogue or commerce backend before implementation/publication.

The home snapshot also contains promotional copy referring to choosing any two fragrances for PKR 6,000 and choosing any three fragrances for PKR 1,600. The latter appears inconsistent with the separate Discovery Set listing and should be treated as an ambiguity requiring owner verification, not implemented as a rule.

## Navigation and visible site structure
The captured header navigation includes:
- The World of Ruwah
- Collections
- Vintage Series
- Wild Series
- Signature Series
- Discovery Set
- Cult Series
- Connect

The captured footer includes links for The World of Ruwah, Journal, Terms of Services, Support, Connect, Exchange Policy, Refund Policy, and Track Your Order. The HTML supplied does not include separate snapshots for all these destinations.

## Contact details visible in the supplied Connect snapshot
- General inquiries: `info@ruwahfragrances.com`
- Order inquiries: `sales@ruwahfragrances.com`
- WhatsApp displayed in footer: `+92 309 5021205`
- Stated business hours: Monday–Friday 10:00 AM–8:00 PM PKT; Saturday 2:00 PM–10:00 PM PKT.
- Stated response window: 24–48 hours.

These are copied from the supplied snapshot and must be re-confirmed before production use.

## Technical clues
The snapshots contain WordPress-generated markup and WooCommerce-style product/category and add-to-cart URLs. This indicates a WordPress/WooCommerce-origin storefront, but the snapshots alone do not reveal the full server-side architecture, database schema, active payment/shipping configuration, or plugin configuration.

## Asset handling
The HTML references remote media URLs (including the RUWAH logo and product thumbnails such as AURA, FORGE, IGNITE, PRIME and VOGUE). The source snapshot files themselves do not bundle those remote image bytes. The coding agent should:
1. Extract and inventory all referenced media URLs.
2. Check whether the assets are accessible and whether the owner authorizes reuse.
3. Download/copy only assets needed for the redesign into the new project's managed asset directory, preserving source URL and attribution/provenance notes.
4. Prefer original high-resolution product imagery over 300×300 thumbnail variants.
5. Never use AI-generated mockup bottle artwork as a substitute for actual product photography without owner approval.

## Required agent treatment
- Keep all files in this folder read-only.
- Do not execute scripts from the snapshots.
- Do not copy minified bundles, tracking scripts, plugin code, or old theme implementation into the new application.
- Do not infer missing product descriptions, fragrance notes, volume options, SKUs, stock, longevity, ingredients, delivery promises, or payment methods.
- Generate `docs/REVERSE_ENGINEERING_INVENTORY.md` with source filename, page title, page route, observed sections, links, product records, referenced assets, and confidence/coverage notes.
- Record every unknown/contradiction in `docs/OPEN_QUESTIONS.md`.
