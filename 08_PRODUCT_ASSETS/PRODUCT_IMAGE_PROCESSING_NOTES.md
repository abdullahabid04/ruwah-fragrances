# Product Image Processing Notes — v1.5

## Deliverables
- 17 original owner-supplied JPEG images, retained unchanged.
- 17 transparent-background PNG draft variants.
- `PRODUCT_ASSET_CONTACT_SHEET.png` for quick visual review.
- `PRODUCT_ASSET_MAPPING.md` for product matching and intended placement.
- Both original uploaded ZIP archives retained for provenance.

## Background removal
The transparent variants were created with an automated OpenCV GrabCut segmentation workflow, followed by connected-component cleanup and light edge feathering. This is a first-pass cut-out, not a human-retouched master.

### Required agent QA
1. Inspect all 17 PNGs at 100% zoom.
2. Composite them over the site's matte-black background and a neutral checkerboard.
3. Check glass edges, cap highlights, clear bottle walls, labels, box edges and detached reflections.
4. Remove any residual gray/white background fringe or accidental holes.
5. Preserve transparent glass appearance; do not make the bottle interior opaque.
6. Keep the original JPEG untouched as fallback.
7. If an asset cannot be cleaned convincingly, use the original only in a designed image frame or ask for a better source; do not ship an obviously damaged cut-out.
8. Optimise production derivatives (WebP/AVIF where supported) only after visual QA; retain PNG masters.

## File mapping
See `PRODUCT_ASSET_MAPPING.md`. Bottle-only files are for shelf packshots. Matching bottle-with-box images are secondary product-detail gallery media. The three attar/roll-on images are not matched to a verified product name.
