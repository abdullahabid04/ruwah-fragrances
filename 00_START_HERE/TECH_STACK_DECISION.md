# RUWAH Technology Stack Decision — v1.4 — UI design revision only

## Owner-confirmed stack

The implementation stack is **PHP + Laravel + MySQL**. This is the established project stack and must be retained. Do not replace it with Node/Next.js, React-only, a Python backend, or another platform.

- **Backend:** PHP with the Laravel version already present in the target repository. If the repository is new, choose a currently supported Laravel release compatible with the deployment PHP version and document the exact version. Do not upgrade an existing Laravel application without a clear compatibility need and owner approval.
- **Database:** MySQL. Use Laravel migrations, Eloquent models, validation, policies and transactions where appropriate.
- **Presentation:** Laravel Blade for server-rendered pages/components unless the existing repository already has a justified frontend architecture.
- **CSS framework:** **Bootstrap 5.3** is the selected default. The owner prefers Bootstrap, and it is suitable for Laravel/Blade, responsive layout primitives, forms, navigation, modals and familiar maintainable conventions.
- **Showroom-specific UI:** Bootstrap is the foundation, not a visual straightjacket. Build the single floating shelf, 3D-like bottle depth, one product carousel, transitions and translucent glass overlay with scoped custom CSS and lightweight JavaScript. Use CSS transforms, pointer/touch events and accessible controls.
- **JavaScript:** Use the repository's existing build pipeline (normally Vite in modern Laravel). Prefer vanilla JavaScript or the existing frontend tooling. Do not add a large SPA framework solely for the carousel/overlay.
- **Commerce:** Preserve the existing Laravel commerce logic and data if present. If the repository is a new Laravel implementation, build catalogue/variant/cart/order functionality in Laravel and document payment/shipping integrations as explicit decisions. Never assume that the public HTML snapshots reveal the backend.

## Bootstrap vs Tailwind decision

Use **Bootstrap 5.3**, not Tailwind, for this project. It aligns with the owner's preference, integrates cleanly with Blade, is well understood, and supplies dependable responsive utilities and accessible component patterns. The bespoke showroom visual language will rely on custom component-level CSS rather than forcing the rack/overlay into generic Bootstrap components.

Do not install both Bootstrap and Tailwind. Avoid duplicate utility systems and CSS bloat. If the target repository already has one framework configured, inspect it first; do not rip it out blindly. Because Bootstrap is the owner-selected direction, migrate only if the repository is genuinely a clean/new frontend or if the existing setup is demonstrably unsuitable. Record the evidence and migration plan before changing an established app.

## Suggested Laravel organisation

Adapt to the repository's conventions; this is a guide, not permission for a broad rewrite:

- `routes/web.php` — showroom, collection/category, cart and checkout routes.
- `app/Models` — Product, ProductVariant, Category, Cart/CartItem, Order/OrderItem as needed.
- `app/Http/Controllers` — focused storefront, cart and checkout controllers.
- `app/Http/Requests` — validated request classes.
- `app/Services` — cart pricing, stock checks, checkout/payment integration boundaries.
- `resources/views` — Blade layouts, showroom, single-shelf showroom, product carousel and glass-overlay partials.
- `resources/css` — Bootstrap imports plus scoped RUWAH design tokens and showroom styles.
- `resources/js` — shelf carousel, bottle selection, overlay state and cart interactions.
- `database/migrations` and `database/seeders` — schema and clearly labelled development-only sample data.

## Implementation safeguards

1. Phase 0 must identify the exact PHP, Laravel, MySQL and Bootstrap versions in the repository (or propose versions if it is empty).
2. Keep credentials in `.env`; commit only `.env.example` placeholders.
3. Validate prices, variants, stock and totals on the server; never trust browser-submitted totals.
4. Use CSRF protection, Laravel validation, authorization and safe output escaping.
5. Use database transactions for order placement and stock updates where appropriate.
6. Do not store payment card data. Use a verified payment provider integration if/when supplied.
7. Do not build a SPA or introduce React/Vue/Inertia/Livewire unless repository evidence and a documented technical need justify it.
8. Do not let Bootstrap defaults override the approved single floating shelf and glass-overlay visual direction.

## Owner decision summary

**Confirmed:** PHP, Laravel, MySQL.
**Selected by implementation recommendation:** Bootstrap 5.3.
**Custom layer:** Scoped CSS + lightweight JavaScript for the single-shelf showroom interactions.
**Still subject to repository inspection:** exact PHP/Laravel versions, existing frontend build tooling, payment provider, shipping integration and deployment environment.
