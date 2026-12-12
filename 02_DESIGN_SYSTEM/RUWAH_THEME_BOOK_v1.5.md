# RUWAH Fragrances — Theme Book & Design System v1.5

**Status:** Owner-approved visual direction; detailed tokens remain provisional until sampled from official brand files/live CSS.
**Revision:** v1.5 adds owner-supplied product photography, matte-black showroom background, subtle neutral-grey bottle halos and manual bank-transfer checkout guidance. The shelf geometry and all existing interactions remain locked. The v1.4 change replaces the previous multi-shelf cabinet concept with the approved single floating shelf showroom. Existing functionality and COD are preserved; manual Bank Transfer with proof review is an additive checkout path.

## 1. Brand experience
RUWAH should feel like a premium fragrance boutique presented through a cinematic, minimal product stage. The homepage is not a conventional product grid or a multi-shelf cabinet. It is a focused showroom built around one long, illuminated floating shelf and a horizontal sequence of real perfume products.

## 2. Visual direction
- Matte-black / near-black background with restrained neutral-grey bottle halos and warm gold shelf illumination.
- Single brushed champagne-gold / bronze floating shelf with a subtle warm underside glow.
- Product bottles remain the main source of colour and visual attention.
- v1.5 background update: use a matte-black near-black base, with only subtle tonal variation. Do not materially alter the approved layout, shelf, navigation, filter placement or overlay.
- Fine gold outlines and controls; avoid excessive gold-filled surfaces.
- Soft smoky gradients and carefully controlled reflections.
- Translucent smoked-glass product panel with backdrop blur; foreground text and controls remain crisp.
- Desktop and mobile share the same design language, but layout and control density adapt to the viewport.

## 3. Provisional colour tokens
These values are design candidates, not values extracted from the production site. Keep them centralized as CSS variables and replace only after brand-owner approval.

| Token | Candidate HEX | Usage |
|---|---|---|
| Matte Black / Obsidian | `#090909` | Main showroom background; matte, low-sheen near-black |
| Espresso | `#11100F` | Secondary dark surface; use only subtle warmth, not a brown-heavy page background |
| Charcoal | `#1C1B1A` | Overlay and secondary panels |
| Warm Graphite | `#34312E` | Borders and muted surfaces |
| Champagne Gold | `#C6A36A` | Active states, buttons, shelf highlights |
| Warm Gold | `#DDAF57` | Primary CTA and selected accents |
| Antique Brass | `#927447` | Secondary accent and fine lines |
| Ivory | `#F4F0E8` | Primary text |
| Soft Taupe | `#B8AEA0` | Secondary text and metadata |
| White | `#FFFFFF` | High-contrast text / clean product cut-outs |

Suggested balance: 70–80% dark neutral surfaces, 10–20% product imagery and warm illumination, 3–8% warm neutral text/surfaces, and a restrained gold accent.

## 4. Typography
| Role | Candidate | Use |
|---|---|---|
| Brand / display headings | Playfair Display or Cormorant Garamond | RUWAH wordmark pairing, hero headline, product names |
| UI / body | Inter or Manrope | Navigation, controls, descriptions, checkout |
| Numeric | Inter tabular numerals | Prices, quantities, order totals |

Use locally licensed or approved font assets. Do not invent a custom wordmark from body text if official logo files exist.

## 5. Homepage composition
### Desktop
- Compact header: logo left; Home, Collections, The World of Ruwah, Connect; search and bag/cart icons.
- Editorial intro can sit to the left of the shelf, as in the approved boards. Keep it short and visually subordinate.
- One central floating shelf, horizontally spanning the showroom.
- One active product carousel with left/right arrows at the outer edges.
- Collection filters sit directly below the shelf in the primary reference composition: All Collections, Discovery Series, Cult Series, Wild Series, Signature Series. All Collections is active by default.
- Compact footer is visible at the bottom of the viewport.

### Mobile
- Compact header with menu, centered logo, search and bag/cart.
- Short hero copy; do not let copy push the shelf out of view.
- Single responsive shelf with a centered active bottle and smaller adjacent bottles; arrow controls remain usable and touch swipe is primary.
- Collection filters use compact horizontally scrollable chips or a compact selector when space is constrained.
- Fixed bottom navigation Option A: Home, Collections, World, Connect. Reserve space so it never covers the shelf or controls.

## 6. Single-shelf component styling
- Use the isolated transparent shelf render in `03_UI_MOCKUPS/00_SINGLE_SHELF_ASSETS/01_Desktop_Floating_Gold_Shelf_Transparent.png` as a visual/asset reference.
- Desktop shelf may be wide and shallow; mobile uses the same asset responsively scaled or a CSS-built equivalent.
- Product bottles must be separate real product-image elements layered above the shelf, not baked into the shelf artwork.
- Keep product images at natural aspect ratio; use `object-fit: contain`.
- Centre bottle: scale 1.0–1.12, full opacity, foreground z-index, stronger contact shadow/glow.
- v1.5 bottle halo: use a restrained, soft neutral-grey oval/radial glow behind each bottle, low opacity and broad blur. The bottle halo must not be the previous strong amber/gold spotlight. Keep the shelf's existing warm gold underside illumination unchanged.
- Adjacent bottles: scale approximately 0.78–0.88, slightly reduced opacity/brightness and lower z-index.
- Hover/focus: smoothly translate forward and rotateY toward a front-facing angle; do not permanently distort product packaging.
- Avoid heavy 3D/WebGL unless later approved; CSS transforms are the default.

## 7. Product-details glass overlay
- Use a translucent warm charcoal/espresso panel, not an opaque page.
- Suggested panel background: `rgba(24, 17, 13, 0.80–0.88)`; gold border at low opacity.
- Use `backdrop-filter: blur(10–16px) saturate(110–120%)` with a darker fallback.
- Never apply opacity to the entire panel; text, controls and bottle image must remain crisp.
- Desktop: large product hero on left; name, verified copy, notes, variants, price, quantity and purchase actions on right.
- Mobile: near-full-screen overlay; bottle visual first, details and purchase controls below; allow internal scrolling if needed.
- Preserve showroom and carousel state behind the overlay.

## 8. Controls and component tokens
| Token | Rule |
|---|---|
| Base spacing | 4px; common steps 8, 12, 16, 24, 32, 48 |
| Control height | 44–48px minimum touch target |
| Filter chip radius | Pill / 999px |
| Button radius | 8–14px |
| Overlay radius | 16–22px desktop; adapt on mobile |
| Control transition | 160–220ms |
| Bottle focus transition | 240–360ms |
| Carousel snap | 280–420ms ease-out |
| Overlay open/close | 300–450ms |
| Focus outline | Visible 2px contrast-safe outline |

## 9. Iconography
Use a consistent thin-line icon family for search, bag/cart, menu, arrows, close, home, collections, world, connect, WhatsApp, email and social channels. Fragrance-note icons may be used only when the corresponding note data is verified.

## 10. Image and asset rules
- Product images: extract from the supplied source HTML or use owner-provided product packshots; record source URL and product mapping.
- Shelf image: decorative support only; product bottles remain independent interactive elements.
- Background textures: use sparingly; keep text contrast high.
- Asset collages in `03_UI_MOCKUPS/02_UI_ASSET_REFERENCES/` are visual inventories, not individual production components.
- Do not crop UI mockup boards into production components unless the exact asset is deliberately isolated and approved.
- AI-generated sample bottle labels, names, prices and fragrance claims are not real product data.

## 11. Accessibility and motion
Respect `prefers-reduced-motion`; keep keyboard focus visible; do not rely on colour alone; ensure all carousel arrows and bottle controls have accessible labels. Avoid large blur or 3D effects that degrade low-power mobile performance.

## 12. v1.5 owner-approved visual refinement
- Main showroom background: matte black / near-black, recommended starting token `#090909`. Keep the surface matte; avoid glossy gradients or strong brown/espresso cast. A very subtle black-to-charcoal variation is acceptable for depth.
- Product halo: each displayed bottle may have a very subtle, soft, oval neutral-grey glow behind it. Keep it low-intensity and diffuse (starting point: neutral grey around `rgba(160, 160, 160, 0.08–0.14)` with a broad radial/elliptical falloff). Tune by visual QA; do not use a strong amber halo behind bottles.
- Shelf: **locked and approved**. Do not alter its geometry, thickness, front lip/fascia, position, scale, layering, baseline or warm underside glow. The prior slim floating shelf correction is approved.
- Product assets: use the owner-supplied bottle-only packshots for shelf items and matching bottle-with-box images as secondary product detail gallery media. See `08_PRODUCT_ASSETS/PRODUCT_ASSET_MAPPING.md`.
- Product transparent PNGs are automated draft cut-outs; visually QA them and use the untouched JPEG originals if a cut-out is imperfect.
- Checkout: the new manual bank-transfer/proof-upload path is specified in `09_PAYMENT_SETUP/MANUAL_BANK_TRANSFER_PAYMENT_FLOW.md`. COD is unchanged.

## 13. Approval status
The single floating shelf direction, collection set, product overlay treatment and mobile fixed bottom navigation Option A are the current approved design direction. Exact brand colours, font licensing, logo files, product packshots and all product facts still require source/owner verification.
