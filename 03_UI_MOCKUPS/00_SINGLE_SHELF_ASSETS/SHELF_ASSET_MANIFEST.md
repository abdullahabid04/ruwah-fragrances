# Single Shelf Asset Manifest — v1.4

## Current shelf asset
- `01_Desktop_Floating_Gold_Shelf_Transparent.png` — isolated long floating shelf render with warm gold/bronze finish and underside glow. Use as a decorative shelf layer if its alpha/compositing quality is suitable. It contains no product bottles.

## Responsive usage
- Desktop: use the asset at full shelf width while preserving aspect ratio.
- Mobile: scale the same asset responsively or reproduce it with CSS if the PNG is too wide/heavy. A separate mobile shelf image is not required.
- Keep product bottles as separate data-driven image elements positioned above the shelf. Never bake product images, names, prices or hit areas into the shelf image.

## Interaction requirements
One shelf only, one carousel state, left/right arrow buttons at the outer edges, mouse drag, touch swipe and keyboard navigation. The centre/active bottle is enlarged and brought forward; adjacent bottles are smaller/recessed.

## Important
The shelf render is an AI-generated design asset, not a verified photograph of a physical RUWAH fixture. The UI asset collages are references only; they are not a substitute for individual DOM/CSS components.
