# RUWAH — Open Questions

Items that need an owner/business decision. None of these were silently invented in code.

## Blocking for production (P0)

1. **MySQL credentials / hosting** — Local MySQL 8.0 and 9.0 servers are running but the root password was not supplied. The app is configured for MySQL and migrations are ready; `.env` must be completed. No credentials are committed.
2. **Current catalogue and prices** — Snapshot/live observations are used as seed data: AURA 3,800; FORGE 3,800; IGNITE 4,800; PRIME 4,800; VOGUE 4,800; Discovery Set 1,600; Curated Set 6,000. Confirm these are current and approved for publication.
3. **Variants/sizes** — Source listings and live product pages expose simple products only. No size/volume variants were found. The mockups show 30/50/100 ml, but these are illustrative. Confirm whether real variants exist and their prices/SKUs/stock.
4. **Stock** — Listings show `instock`, but quantities are unknown. Current seed treats products as in stock and untracked. Provide stock quantities or a stock-management policy.
5. **Payment** — No card gateway, credentials or automated provider was supplied, so none is integrated. v1.5 adds the owner-approved **manual Bank Transfer** path (Bank Alfalah details from the owner reference) alongside the unchanged COD order-for-review path. Card/prepaid payment remains undecided; see v1.5 questions 32–35.
6. **Shipping and fulfilment** — No zones, rates, courier, lead times or free-shipping threshold were supplied. Orders record shipping as "to be confirmed".
7. **Taxes** — No tax configuration supplied.
8. **Curated Set offer rules** — "Select Any Fragrances of Your Choice (Excluding Signature Collection)" requires a real bundle builder and eligibility rule. The current implementation sells the set as a single catalogue item; the composition must be captured at checkout or via a separate flow.
9. **Discovery Set composition** — "Select Any 3 × 5 ml Fragrances" likewise needs tester selection. Currently sold as a single item; confirm whether selection at purchase is required.
10. **Homepage promotion contradiction** — "Choose Any 3 Fragrances for PKR 1,600" conflicts with the Discovery Set price. Confirm the intended offer. It is **not implemented**.
11. **"Get Rs. 500 Off on Prepaid Orders"** — Observed on live product pages. No prepaid flow or discount rules are configured. Not implemented.
12. **Policies** — Terms, exchange, refund, shipping, privacy, support and track-order content are not in the supplied material. Footer links to these are omitted rather than invented.

## Product content (P1)

13. **Product "DNA" comparison lines** (e.g. "DNA: Gucci Flora Gorgeous Gardenia") are visible on the live site. They are not surfaced in the new UI pending owner approval because they are comparative brand claims.
14. **Concentration/EDP** — The mockup labels products "Eau de Parfum"; live pages do not state concentration in the captured description. Not displayed.
15. **Curated Set image** — `FOR-HIM.webp` is used as the primary Curated Set image on the source site, but it visibly depicts FORGE and PRIME bottles. Provide a correct set packshot.
16. **Transparent packshots** — Current images have dark studio backgrounds. Confirm whether transparent/high-resolution packshots are available for cleaner cabinet compositing.
17. **Business hours inconsistency** — Home footer says Sat–Sun 02 PM–10 PM; Connect page says Saturday only 14:00–22:00. The Connect page wording is used. Confirm.
18. **Official logo/favicon** — The supplied SVG logo is used. No separate favicon/monochrome variants were supplied.

## Experience (P1/P2)

19. **Mobile navigation preference** — v1.4 implements the approved single shelf with fixed bottom navigation Option A. Any alternate mobile navigation pattern would be a new design decision, not a return to the superseded cabinet.
20. **Account/authentication** — No account area is requested in the approved mockups. Header omits account; confirm if customer accounts are required.
21. **Admin** — No admin UI is implemented beyond Artisan access. Confirm required order-management workflow, roles and MFA expectations.
22. **Analytics/consent** — No consent platform or analytics IDs supplied. No analytics hook or external tracking script is currently emitted.
23. **Journal** — Source header links to "Journal" but no snapshot exists. Omitted from primary navigation.
24. **Collections landing page** — `/collections/` is linked on the source site but not supplied. Collection navigation is handled inside the showroom instead.

## Known implementation deviations

25. **No live payment** — checkout is a verified order-creation flow with explicit "payment not configured" labelling. It is not claimed to be production checkout.
26. **Catalogue depth** — Only seven source-observed sellable items exist. The v1.4 shelf renders those products without filler, duplicate bottles, or “awaiting arrival” positions. Additional products require verified owner data.
27. **Root README** — The original handoff `README.md` at repository root was overwritten by the Laravel skeleton during scaffolding (the reference package folders were untouched). A project README should be supplied/restored by the owner if the original wording is required.

## v1.5 questions

28. **GHOST / BLIND / SHADE catalogue data** — v1.5 supplied media for these three names, but no price, notes, collection, SKU, volume or stock. Transparent derivatives are staged in `public/images/products/` (`ghost`, `blind`, `shade` + `-box`) but not seeded. Supply the product data to publish them, or say they should be discarded.
29. **PRIME collection** — Source observation places PRIME in `Vintage Series`, which is not one of the five mandated top-level filters. PRIME currently appears only under "All Collections". Which of Discovery / Cult / Wild / Signature should PRIME belong to, or should a filter be added?
30. **FORGE and the two sets have no v1.5 media** — Their shelf images are still the v1.4 dark-studio packshots, so they will read differently from the new bottle-only cut-outs on the same shelf. Supply owner cut-outs (or a decision to keep them) before visual sign-off.
31. **Three attar images** — Product names, collection, price and description are unverified. They were deliberately not derived or seeded. Confirm the names if they are real products.
32. **Bank transfer reviewer roles** — `ruwah:payment-review` records a free-text `reviewer` value and requires CLI access to the server. Confirm who reviews payments, whether a web admin is required, and whether two-person approval is needed for high-value orders. No authentication, roles or MFA exist yet.
33. **Payment proof retention** — `RUWAH_PAYMENT_PROOF_RETENTION_DAYS` is unset, which means proofs are kept indefinitely. Confirm a retention/deletion policy (receipts contain customer bank data).
34. **Bank details beyond the reference** — The owner reference supplies bank name, account title and account number only. Branch, IBAN and account type were not supplied and are not displayed. Confirm nothing else is needed on the instructions page.
35. **Verification-window copy** — No "we verify within N hours" copy was invented. Provide the real verification window if the page should state one.
36. **Rebuild required before visual sign-off** — The v1.5 visual layer (`#090909` tokens, neutral grey halos, payment-page styles) exists only in `resources/css` / `resources/js`. `npm run build` must be run in a working shell before screenshots or owner review. See `docs/IMPLEMENTATION_LOG.md` §7.6.
37. **Temporary local runner** — `public/__run.php` (now an inert 404 stub) and `storage/framework/testing/__run.php.disabled` are leftovers from the session where the host shell was unavailable. Both must be deleted before delivery. Verification of the changed-file inventory is in `docs/V1_5_CHANGED_FILES.md`.
