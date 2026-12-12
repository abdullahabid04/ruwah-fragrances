# RUWAH — Implementation Plan

## Milestones

| # | Milestone | Deliverable | Exit criteria |
|---|---|---|---|
| 0 | Discovery & architecture | `docs/*` inventory, decisions, open questions, asset provenance | Evidence separated from assumptions; gaps logged |
| 1 | Foundation | Laravel 12 + MySQL schema, seed catalogue, Bootstrap 5.3/Vite, design tokens, Blade layout, header/footer | `npm run build` succeeds; showroom route renders seeded products |
| 2 | Showroom v1.4 | One approved floating shelf, one ordered three-position carousel, five filters, arrows/drag/touch/keyboard/trackpad, desktop footer and mobile bottom navigation | Viewport-locked; no body scroll; one shared non-looping carousel state |
| 3 | Glass overlay | Translucent dialog over mounted showroom, desktop split / mobile sheet, visible variant selection, focus trap, pushState/back/forward deep links, reduced motion | Showroom visible/blurred behind; content crisp; close restores shelf/filter/focus and URL |
| 4 | Commerce | Session cart, server-side pricing/stock, cart drawer, checkout, order transaction, confirmation, contact form | Server recalculates totals; invalid/absent stock rejected; order stored once |
| 5 | QA | Feature tests, build, manual desktop/tablet/mobile, a11y/reduced-motion/fallback, docs | Tests pass; known gaps documented |

## Risks and mitigations

| Risk | Impact | Mitigation |
|---|---|---|
| Only 7 source-observed products | Pressure to invent catalogue items or filler positions | One ordered shelf with real products only; filters reduce the same sequence; no vacancies or duplicates |
| No size variants in source | Mockup implies variants | Single "Standard" variant with null volume in the normal seeder; real multi-variant support is implemented and tested only with isolated QA fixtures |
| No payment/shipping config | Cannot claim live checkout | Explicit "payment not configured" order-for-review; provider seam documented |
| Unverified prices/stock | Wrong commerce data | Provenance fields + `CONTENT_VERIFICATION.md`; owner sign-off required |
| Curated/Discovery set composition | Cannot add correct items to cart | Sold as catalogue items for now; bundle selection flagged P0 |
| Large product images | Slow first load | 1000/480 WebP derivatives, width/height, lazy loading where safe |
| Baked checkerboard rack PNGs | Broken transparency if used | Historical PNGs remain reference-only; v1.4 uses the approved transparent single-shelf asset |
| Backdrop-filter support | Glass unreadable on old browsers | `@supports` opaque fallback with high contrast |
| Mobile height constraints | Shelf or controls overlap | Compact shelf geometry, internal overlay scroll, fixed bottom navigation, viewport-locked showroom |
| MySQL credentials absent | Cannot run local MySQL yet | `.env.example` placeholders; migrations portable; tests use in-memory SQLite; owner to supply credentials |

## Scope boundaries

In: showroom, glass overlay, product/deep-link routes, cart, checkout order flow, order confirmation, contact form, world-of-ruwah page, responsive/a11y, tests, docs.

Out (documented): live payment gateway, shipping integration, tax engine, bundle builders, customer accounts, full admin UI, analytics vendor, policy/legal content, blog/journal.
