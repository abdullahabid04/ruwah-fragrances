# RUWAH Fragrances — Theme Book & Design System v1.4

**Status:** Owner-approved visual direction; detailed tokens remain provisional until sampled from official brand files/live CSS.
**Revision:** The v1.4 change replaces the previous multi-shelf cabinet concept with the approved single floating shelf showroom. Functionality and commerce scope are unchanged.

## 1. Brand experience
RUWAH should feel like a premium fragrance boutique presented through a cinematic, minimal product stage. The homepage is not a conventional product grid or a multi-shelf cabinet. It is a focused showroom built around one long, illuminated floating shelf and a horizontal sequence of real perfume products.

## 2. Visual direction
- Dark espresso/obsidian background with restrained warm amber light.
- Single brushed champagne-gold / bronze floating shelf with a subtle warm underside glow.
- Product bottles remain the main source of colour and visual attention.
- Fine gold outlines and controls; avoid excessive gold-filled surfaces.
- Soft smoky gradients and carefully controlled reflections.
- Translucent smoked-glass product panel with backdrop blur; foreground text and controls remain crisp.
- Desktop and mobile share the same design language, but layout and control density adapt to the viewport.

## 3. Provisional colour tokens
These values are design candidates, not values extracted from the production site. Keep them centralized as CSS variables and replace only after brand-owner approval.

| Token | Candidate HEX | Usage |
|---|---|---|
| Obsidian | `#0B0908` | Main showroom background |
| Espresso | `#17100C` | Warm dark surface / background gradient |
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

## 12. Approval status
The single floating shelf direction, collection set, product overlay treatment and mobile fixed bottom navigation Option A are the current approved design direction. Exact brand colours, font licensing, logo files, product packshots and all product facts still require source/owner verification.
