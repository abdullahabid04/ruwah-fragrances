# RUWAH UI/UX Design & Interaction Guidelines — v1.4

## 1. Design intent
Implement the approved single floating shelf showroom from the latest reference boards. Do not revive the previous multi-shelf cabinet concept. The page should feel like a premium fragrance boutique: dark warm background, illuminated floating gold shelf, real bottle packshots, restrained editorial copy and a transparent product overlay.

## 2. Reference map and authority
| Reference | Path | Use | Authority |
|---|---|---|---|
| Complete UI/UX overview | `03_UI_MOCKUPS/01_APPROVED_SINGLE_SHELF_DESIGN/01_Complete_UI_UX_Overview.png` | Overall desktop/mobile system | Primary |
| Complete screen inventory | `03_UI_MOCKUPS/01_APPROVED_SINGLE_SHELF_DESIGN/02_Complete_Screen_Inventory.png` | Page/state coverage | Primary |
| Desktop/mobile experience | `03_UI_MOCKUPS/01_APPROVED_SINGLE_SHELF_DESIGN/03_Desktop_and_Mobile_Experience.png` | Responsive composition | Primary |
| Full responsive flow | `.../04_Full_Responsive_User_Flow.png` | Navigation and commerce journey | Primary |
| Desktop filter placement | `.../05_Desktop_Home_Filter_Placement_Options.png` | Filter placement; use below-shelf row as current default | Supporting |
| Mobile footer options | `.../06_Mobile_Home_Footer_Placement_Options.png` | Mobile nav; Option A fixed bottom bar selected | Supporting |
| Product overlay | User-provided IGNITE overlay screenshot (also described in SRS/theme book) | Product detail panel composition | Highest for overlay |
| Shelf render | `03_UI_MOCKUPS/00_SINGLE_SHELF_ASSETS/01_Desktop_Floating_Gold_Shelf_Transparent.png` | Shelf visual material and proportions | Asset |
| UI asset boards | `03_UI_MOCKUPS/02_UI_ASSET_REFERENCES/` | Reusable component inventory | Supporting |

## 3. Homepage content hierarchy
1. Compact header and brand navigation.
2. Optional short hero statement (“Presence, Redefined.” is the current mockup copy; confirm owner approval before treating as permanent brand copy).
3. Single horizontal floating shelf with one active product carousel.
4. Left/right carousel arrows at shelf edges.
5. Collection filter row below shelf on desktop; compact chips/selector on mobile.
6. Compact desktop footer / fixed mobile bottom navigation.

## 4. Product interaction states
- Rest: bottles are visible, active centre product is prominent.
- Hover/focus: hovered/focused bottle moves forward, scales modestly and rotates toward front view.
- Drag/swipe: shelf carousel tracks horizontal pointer/touch motion, then snaps one position.
- Selected: click/tap opens the product detail overlay.
- Overlay open: shelf remains mounted behind translucent glass and blur.
- Overlay close: restore exact carousel/filter state.

## 5. Collection filters
Use All Collections (default), Discovery Series, Cult Series, Wild Series, Signature Series. Active, hover, focus and disabled states must be designed. Filtering updates the one shelf; it never creates multiple category shelves.

## 6. Mobile footer and navigation
Use Option A fixed bottom navigation with Home, Collections, World, Connect. Keep labels legible and touch targets at least 44px. Reserve content space; never overlay the shelf or primary purchase controls. The mobile header retains menu, logo, search and cart/bag.

## 7. Product detail overlay
Follow the supplied IGNITE overlay screenshot: large bottle on a warm rock/grounded visual stage; details, fragrance notes, size variants, quantity, price and purchase buttons in a translucent panel. Product notes and claims are displayed only when verified. The background shelf must remain perceptible through blur and darkening.

## 8. Visual quality checks
- Do not render a multi-shelf cabinet.
- Do not use the whole collage as the website background. Rebuild it as HTML/CSS components.
- Avoid overcrowding the shelf; maintain bottle spacing and legibility.
- Maintain dark/amber lighting and restrained gold accents.
- Avoid inconsistent icon styles, random gradients, or excessive glow.
- Preserve responsive hierarchy and contrast.

## v1.5 — Matte-black product-media refinement (approved)
- Main showroom background: matte black / near-black (`#090909` starting point). Keep it low-sheen and visually quiet.
- Bottle halos: subtle, soft, neutral-grey oval/radial glow behind each product image only. Start very low (approximately 8–14% opacity) and use a broad blur. The bottle should remain the focus; no strong gold/amber spotlight behind bottles.
- Preserve champagne-gold accents and the warm gold shelf underside illumination.
- Product-only shelf packshots: `08_PRODUCT_ASSETS/ORIGINALS/BOTTLE_ONLY/` or visually approved transparent variants in `08_PRODUCT_ASSETS/TRANSPARENT_PNG_DRAFTS/BOTTLE_ONLY/`.
- Product details gallery: bottle-only primary image, matching bottle-with-box secondary image where supplied. Use `08_PRODUCT_ASSETS/PRODUCT_ASSET_MAPPING.md`.
- The transparent PNGs are automated drafts. QA glass edges and labels; use originals if a cut-out is visibly damaged.

## v1.5 — Shelf is locked
The current slim floating shelf is approved. Do not change its width, height, thickness, front fascia/lip, position, z-index, baseline, warm underside glow or responsive geometry. New product media must fit the existing shelf. Do not alter the shelf to compensate for image dimensions.

## v1.5 — Checkout payment UI
The existing COD checkout remains unchanged. The new manual Bank Transfer path uses a dedicated payment instructions/proof upload page, with clear order reference, total, configurable bank details and receipt upload. Follow `09_PAYMENT_SETUP/MANUAL_BANK_TRANSFER_PAYMENT_FLOW.md`. This is a checkout addition, not a redesign of the showroom.
