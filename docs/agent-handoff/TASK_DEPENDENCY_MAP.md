# RUWAH Fragrances — v2.0 Task Dependency Map (`AEH-00`)

## Execution Order & Dependencies

```
AEH-00 (Audit & Baseline)
  └── AEH-01 (Global Design System: Cormorant Garamond + Manrope, Palette Tokens, Shared UI)
        ├── AEH-02 (Homepage Updates: Nav, Hero Copy, Below-Product Metadata, Footer; Shelf Locked)
        │     ├── AEH-03 (Homepage Popup In-Place Reviews Mode + product_reviews Schema)
        │     └── AEH-06 (Editorial / Scent Stories Blog Page — linked from Nav "Editorial")
        ├── AEH-04 (Collections Page Redesign + Product Detail View — reuses product_reviews)
        │     └── AEH-08 (Variant Selection & End-to-End Commerce Consistency across Popup, Collections, Cart, Checkout)
        ├── AEH-05 (The World of RUWAH Brand Story Page — Content Guide DOCX)
        └── AEH-07 (Checkout Visual Upgrade & Manual Bank Transfer Refinement — COD Unchanged)
              └── AEH-09 (Integration, Regression, Accessibility, Visual QA, Production Build & Final Report)
```

## Task-to-Files Plan

| Task | Primary Files to Add / Update | Verification Gate |
| --- | --- | --- |
| **AEH-00** | `docs/agent-handoff/{BASELINE_AUDIT,TASK_DEPENDENCY_MAP,SOURCE_TRACEABILITY}.md` | Read-only audit complete; 32 baseline tests pass |
| **AEH-01** | `package.json` (`@fontsource/manrope`), `resources/js/app.js`, `resources/css/ruwah/_base.scss`, `resources/views/layouts/app.blade.php` | `npm run build`, contrast check, `php artisan test` |
| **AEH-02** | `resources/views/partials/{header,footer,mobile-nav}.blade.php`, `resources/views/showroom.blade.php`, `resources/js/showroom.js`, `resources/css/ruwah/_showroom.scss` (metadata/copy only; shelf untouched) | `npm run build`, homepage feature tests, shelf geometry check |
| **AEH-03** | New migration `create_product_reviews_table`, `app/Models/ProductReview.php`, `app/Http/Controllers/ReviewController.php`, `routes/web.php`, `resources/views/partials/product-overlay.blade.php`, `resources/js/showroom.js`, `resources/css/ruwah/_overlay.scss` | `npm run build`, review API & popup state tests |
| **AEH-04** | `app/Http/Controllers/CollectionController.php`, `routes/web.php`, `resources/views/collections/index.blade.php`, `resources/views/collections/show.blade.php`, `resources/css/ruwah/_collections.scss`, `resources/js/collections.js` | `npm run build`, collections & product detail feature tests |
| **AEH-05** | `resources/views/pages/world.blade.php`, `resources/css/ruwah/_pages.scss` | `npm run build`, World content fidelity feature test |
| **AEH-06** | `config/editorial.php`, `app/Http/Controllers/EditorialController.php`, `routes/web.php`, `resources/views/editorial/index.blade.php`, `resources/views/editorial/show.blade.php`, `resources/css/ruwah/_editorial.scss`, `resources/js/editorial.js` | `npm run build`, Editorial route/filter/draft feature tests |
| **AEH-07** | `config/ruwah.php`, `.env.example`, `resources/views/checkout.blade.php`, `resources/views/payment-instructions.blade.php`, `resources/css/ruwah/_pages.scss`, `resources/js/payment.js`, `app/Http/Controllers/Admin/PaymentReviewController.php` (auth-gated) | `npm run build`, COD regression + Bank Transfer security tests |
| **AEH-08** | `resources/views/partials/product-overlay.blade.php`, `resources/views/collections/show.blade.php`, `resources/js/showroom.js`, `resources/js/collections.js`, `tests/Feature/VariantCommerceTest.php` | `npm run build`, multi-variant (15 ml / 50 ml) end-to-end tests |
| **AEH-09** | Full test suite, `npm run build`, desktop & mobile Puppeteer screenshots, `docs/agent-handoff/FINAL_QA_REPORT.md` | All tests green, build verified, clean git history |
