# RUWAH UI Screen Inventory — v1.4

This inventory identifies the screen/state set to implement from the approved single-shelf design. It is a visual/navigation inventory; commerce workflows remain governed by the SRS and existing Laravel application.

## Desktop screens and states
| ID | Screen/state | Key elements |
|---|---|---|
| D01 | Homepage — All Collections | Header, editorial intro, single floating shelf, active bottle, arrows, filter row, compact footer |
| D02 | Homepage — Discovery Series | Same homepage shell; Discovery filter active; same shelf shows filtered products |
| D03 | Homepage — Cult Series | Same shell; Cult filter active |
| D04 | Homepage — Wild Series | Same shell; Wild filter active |
| D05 | Homepage — Signature Series | Same shell; Signature filter active |
| D06 | Collections dropdown | Header dropdown with All Collections and four series |
| D07 | Bottle hover/focus | Bottle moves forward, enlarges and rotates toward front-facing view |
| D08 | Carousel drag/swipe/arrow | One-position horizontal slide; previous/active/next focus window |
| D09 | Product details overlay | Translucent glass panel, bottle image left, verified information/actions right |
| D10 | Cart | Existing cart lines, quantities, subtotal and checkout action |
| D11 | Checkout | Existing secure checkout flow, address/contact/shipping/payment states |
| D12 | Order confirmation | Order success, reference and next actions |
| D13 | The World of Ruwah | Brand/story content, imagery and CTA |
| D14 | Connect | Contact channels and contact form/details |
| D15 | Loading/empty/error | Loading state, empty filtered collection, image/API error and retry |

## Mobile screens and states
| ID | Screen/state | Key elements |
|---|---|---|
| M01 | Homepage — All Collections | Compact header, single responsive shelf, arrows/swipe, compact filters, fixed bottom navigation Option A |
| M02 | Collections menu | Drawer/panel with All Collections and four series |
| M03 | Filtered collection | Same single shelf with selected filter |
| M04 | Bottle focus/preview | Touch-friendly preview state; do not depend on hover |
| M05 | Product details overlay | Near-full-screen glass panel, bottle first, details/actions below, internal scroll if needed |
| M06 | Cart | Mobile cart summary and quantity controls |
| M07 | Checkout | Responsive checkout steps/forms; internal scrolling permitted |
| M08 | Order confirmation | Compact success state and continue-shopping action |
| M09 | The World of Ruwah | Responsive story page/panel using shared visual system |
| M10 | Connect | Contact links/form, responsive controls |
| M11 | Loading/empty/error | Mobile loading, empty and error states |

## Navigation model
- Header vocabulary: Home, Collections, The World of Ruwah, Connect; search and bag/cart controls.
- Collection filters: All Collections (default), Discovery Series, Cult Series, Wild Series, Signature Series.
- Mobile fixed bottom navigation Option A: Home, Collections, World, Connect.
- Collection selection filters the same shelf in place.
- Product selection opens an overlay, not a normal separate detail page.
- Cart/checkout/order confirmation retain the existing Laravel commerce flow.

## Viewport and scrolling
Normal showroom browsing is viewport-fitted and has no document-level vertical scroll. Product overlay, cart and checkout may scroll internally when needed. Accessibility, legibility and successful form completion take priority over a rigid scroll lock.

## v1.5 payment addition
- Manual Bank Transfer instructions and payment-proof upload screen.
- Payment-proof submitted / awaiting manual review state.
- Payment-proof rejected / resubmission state.
- Payment verified acknowledgement.
- Existing COD checkout and confirmation screens remain unchanged.
