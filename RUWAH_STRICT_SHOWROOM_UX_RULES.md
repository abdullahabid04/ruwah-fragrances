# RUWAH — STRICT SHOWROOM UX & INTERACTION RULES

**Status:** Owner-approved product-experience direction. These rules are mandatory unless the owner explicitly changes them.

## 1. Core experience: one-page, viewport-locked showroom
- Build the primary shopping experience as **one single-page showroom application**, not a conventional multi-section scrolling storefront.
- The main document/body must not vertically scroll during normal showroom use. On desktop, the showroom should fit the available viewport (`100dvh` where supported), accounting for browser chrome and safe areas.
- Do not stack the homepage content vertically and do not place the footer after a long page.
- Keep the showroom mounted while product details, cart and navigation states are opened. Product selection must not trigger a full-page navigation.
- Internal state changes may update the URL/query/hash for deep linking, but should preserve the single-page experience.
- Do not use a large background image as a substitute for the rack: each visible perfume position must be an actual interactive product item backed by catalogue data.

## 2. Header and footer
- Header remains visible at the top of the viewport at all times.
- Use the existing website's current top-level navigation labels as the initial menu: inspect the supplied Home and Connect snapshots and source audit rather than inventing new labels. The known legacy page set includes Home, Cult Series, Discovery Set, Signature Series, Vintage Series, Wild Series, The World of Ruwah and Connect; decide how these are exposed in the header/menu based on the source evidence.
- Header should be compact, elegant and consistent with the wooden luxury showroom. Logo/brand mark left or centred; navigation and search/account/cart actions should remain clear.
- Footer is **always visible as a compact fixed strip at the bottom of the same viewport**. It must not require scrolling to reach. Keep it visually quiet and short: copyright/brand line and only the most useful source-verified links or social/contact shortcuts.
- Header and footer must not overlap rack shelves or critical controls. Reserve their actual heights in the central showroom layout.

## 3. Rack composition and assets
- Approved structural target: **five horizontal shelves, three bottle positions per shelf** (15 positions maximum).
- Use the supplied rack concepts in `03_UI_MOCKUPS/00_RACK_ASSETS/` as visual references for cabinet construction, proportions, lighting, wood grain, arch, trim and shelf spacing. The closest primary visual direction is `05_Classic_Walnut_Heirloom_Cabinet.png`; other rack images are alternate material explorations, not permission to abandon the classic wooden-cabinet direction.
- The rack must be responsive and composed of independently interactive bottle/product elements. Prefer layered DOM/CSS or a scene/component architecture that supports real hit targets, keyboard focus and responsive layout. If a generated rack image is used as a cabinet shell, overlay actual product image elements and controls in calibrated positions; do not bake product labels or product facts into a non-interactive image.
- Use real perfume product imagery extracted from the supplied HTML source image URLs where accessible and authorized. The rack images are cabinet references, not the authoritative product photography.
- Never invent products to fill 15 slots. If fewer than 15 verified sellable products exist, show only verified items and use intentional empty/featured positions or a documented layout adaptation.

## 4. Horizontal shelf browsing — left/right interaction
- Each shelf is a **left-to-right / right-to-left horizontal carousel**. It must support mouse drag/trackpad where appropriate, touch swipe on mobile, visible previous/next affordances and keyboard navigation.
- A horizontal swipe moves the shelf's product sequence; it must not cause the whole page to scroll vertically.
- Use sensible snap points so a bottle settles into a clear position. Keep the active/selected bottle visually prominent (scale/depth/lighting), with adjacent bottles slightly smaller/receded while keeping labels readable.
- Each shelf maintains its own independent carousel index. Moving one shelf must not unexpectedly move every other shelf unless a clearly documented synchronized mode is deliberately chosen.
- Provide discreet shelf labels/indicators and clear active-state feedback. Controls must have accessible names and focus states.
- Desktop: support drag/trackpad plus arrow buttons and keyboard. Mobile: support natural horizontal touch swipe with sufficient gesture area; do not hijack vertical gestures outside the shelf.
- On product open/close, preserve the exact shelf, active item and carousel index.

## 5. Product detail overlay — transparent glass, not opaque page
- Clicking a bottle opens an **in-place translucent glass overlay** above the still-mounted showroom. Never navigate to a separate product page for the normal detail interaction.
- Dim and softly blur the showroom behind the overlay; the cabinet and other bottles must remain perceptible through the glass.
- Use a smoked warm-charcoal/brown translucent panel with subtle champagne-gold edge, restrained highlights and shadows. Use `backdrop-filter` / `-webkit-backdrop-filter` with a sensible blur (starting point 8–12px) and a dark scrim.
- Do not set opacity on the entire panel or its parent: only the panel background should be translucent so product imagery, text and controls stay crisp. Provide a readable fallback if backdrop blur is unsupported.
- Desktop composition: large product image/presentation on the left; product name, verified description, notes, size/variant selector, price, quantity and purchase actions on the right. The panel should feel like a premium floating layer, not a replacement page.
- Mobile composition: near-full-screen glass panel or carefully designed glass sheet. It may use **internal panel scrolling only if required by small viewport/content height**; the document behind it remains locked and non-scrollable. Keep close/back and primary purchase controls reachable.
- Closing via close button, Escape, or permitted backdrop click returns to the unchanged showroom state. Do not lose shelf selection.

## 6. Navigation and page labels
- Preserve the existing site's current menu/page names as the initial navigation vocabulary. The new UI may present them as compact header navigation, a drawer, category filter or collection selector, but must not silently rename the brand's existing collections.
- The main showroom remains the primary home state. Selecting a collection changes the products shown within the showroom rather than taking the user to a conventional long-scrolling category page, unless a separately approved route is required for SEO/deep links.
- Keep Home, collection/category destinations and Connect/contact access discoverable. The exact header labels and order must be verified from supplied HTML snapshots.

## 7. Content composition
- Layout microcopy, editorial intro, shelf captions and decorative supporting copy may be authored to fit the showroom, but factual claims must be source-verified.
- Product names, images, prices, sizes, SKUs, availability, notes, concentration, longevity, ingredients, gender/occasion claims, discounts, shipping and payment promises must come from the source HTML/live owner-approved catalogue/backend.
- Generated UI mockups and rack imagery are visual guidance only. Their embedded text, product labels and sample prices are not factual catalogue records.

## 8. Cart, checkout and auxiliary panels
- Cart may open as a compact drawer/overlay above the showroom, preserving the single-page context.
- Checkout may be a dedicated route only if required by the verified commerce integration; otherwise present it as an in-place step flow. In either case, do not introduce a conventional long homepage scroll.
- Any checkout form may scroll internally when necessary for usability, but the main showroom shell remains locked. Do not sacrifice accessibility or form completion to force all checkout fields into one tiny screen.

## 9. Responsive, accessibility and performance rules
- Desktop, tablet and mobile must all preserve the showroom-first concept. Reflow the cabinet and shelf browsing rather than shrinking desktop content until it becomes unusable.
- Mobile must keep header, current shelf/rack focus, compact footer and essential controls visible without document-level vertical scrolling during normal showroom browsing. Where screen height is constrained, use an intentional compact rack viewport or internal overlay scroll, not body scroll.
- Support keyboard operation, visible focus, semantic controls, screen-reader labels, sufficient contrast, reduced-motion preferences and zoom. Accessibility requirements take precedence over a literal no-scroll lock if a user agent/accessibility setting requires reflow; document the exception.
- Avoid heavy full-screen blur on low-power devices; gracefully reduce blur while retaining a translucent glass effect.

## 10. Required interaction acceptance tests
1. Main showroom loads within the viewport with header, five-shelf rack region and compact footer visible; no normal body vertical scrollbar.
2. Each shelf responds independently to left/right swipe, drag, arrows and keyboard.
3. Horizontal gestures do not trigger unwanted page-level vertical movement.
4. Selecting a bottle opens the transparent glass overlay; the rack remains visible and blurred/dimmed behind it.
5. Overlay content remains sharp and readable; fallback works without backdrop-filter.
6. Closing overlay restores the exact previously active shelf and bottle position.
7. Product image, title, variants, price, stock and purchase actions map to verified product/variant data.
8. Header navigation uses source-verified legacy labels; footer remains compact and fixed in the viewport.
9. Mobile showroom is usable without ordinary page scrolling; any necessary scrolling is confined to an overlay/form region.
10. Cart/checkout actions preserve real commerce integrity and show accurate success/error states.
