# RUWAH UI Asset Index — v1.4

## Included asset references
| File | Category | Intended use | Production note |
|---|---|---|---|
| `01_UI_Asset_Pack_Overview.png` | UI asset board | Overview of shelf, bottle states, filter buttons, arrows, overlay, note icons, footer and backgrounds | Reference collage only; do not use as a single UI image |
| `02_Luxury_UI_Asset_Components.png` | UI asset board | Refined component inventory and state variations | Reference collage only; recreate controls as real UI components |
| `../00_SINGLE_SHELF_ASSETS/01_Desktop_Floating_Gold_Shelf_Transparent.png` | Isolated shelf | Decorative shelf layer for desktop and responsive use | Product bottles must be separate interactive elements |

## Required asset sourcing by coding agent
1. Inspect all eight HTML snapshots under `04_REFERENCE_WEBSITE_SOURCE/HTML_PAGE_SNAPSHOTS/`.
2. Extract image references from `src`, `srcset`, lazy-load attributes, `<picture><source>`, inline CSS and product links.
3. Download publicly accessible and permitted original perfume product images; map each file to product/category and record source URL, local filename, dimensions and verification status.
4. Keep official logo files if discoverable in the source; otherwise request them. Do not recreate the official logo from a screenshot unless approved.
5. Implement glass blur, glows, shadows, gradients, buttons, icons and filters as CSS/SVG/component assets where possible. Do not crop these elements from a collage.
6. Do not use AI-generated placeholder bottle imagery as actual catalogue photography.

## Asset inventory to produce during Phase 0
Create `docs/ASSET_SOURCE_INVENTORY.md` with asset name, type, source URL/path, product mapping, dimensions, format, license/permission status, local destination and verified/unverified status.
