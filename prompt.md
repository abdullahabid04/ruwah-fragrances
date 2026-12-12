# Implementation Task: Functional Perfume Product Overlay & Interactive Shelf Carousels — RUWAH Fragrances

## 1. Objective

Implement and fix two core interactive features in the existing RUWAH Fragrances Laravel e-commerce showroom:

1. Functional perfume bottle selection and product-details overlay.
2. Fully interactive, independently controlled, horizontally swipeable perfume carousels on every rack shelf.

**Important:** This is an implementation task, not a design exploration task. Work directly in the existing project and implement the functionality.

Use the attached current showroom screenshot as the visual reference for the existing design.

Preserve the current visual identity, cabinet design, layout, typography, colours, navigation, header, footer, and overall composition. Do not unnecessarily redesign or replace the existing interface.

---

# 2. Feature One: Functional Product Details Overlay

## Current problem

Perfume bottles are displayed inside the rack, but clicking a bottle does not open its product-details interface.

This interaction is mandatory and must be implemented.

## Expected behaviour

Whenever a user clicks a perfume bottle:

1. Identify the selected product.
2. Open its product-details overlay without navigating to another page.
3. Keep the existing showroom underneath the overlay.
4. Apply a subtle darkening and blur effect to the showroom background.
5. Display the selected product information in a translucent glass-style panel.
6. Allow the user to close the overlay and return to the exact previous showroom state.

## Overlay appearance

The overlay must follow the previously approved glassmorphism concept.

- Semi-transparent dark charcoal or smoked-glass background.
- Visible background blur using `backdrop-filter`.
- Subtle champagne-gold border and highlights.
- Elegant rounded corners.
- Smooth entrance and exit transitions.
- Premium typography consistent with the existing RUWAH identity.

The background showroom must remain partially visible through the overlay.

**Important:** Do not apply opacity to the entire overlay container, because that would also make its text and controls transparent. Use an appropriately translucent background colour instead.

## Product information

Display the actual selected product's information, including:

- Product image.
- Product name.
- Product description.
- Available bottle sizes / volume variants.
- Price.
- Fragrance notes, when available.
- Quantity selector.
- Add to Cart.
- Buy Now.
- Close button.

Use actual product information from the existing database and verified catalogue data. Do not invent fragrance notes, prices, product descriptions, or other commercial information.

If an attribute is unavailable, handle it gracefully rather than displaying fabricated content.

## Product image presentation

The selected perfume should receive a prominent visual presentation.

It may enlarge slightly or animate forward when the overlay opens, creating the impression that the selected bottle has moved forward from its position on the shelf.

## Overlay interactions

- Clicking the close button closes the overlay.
- Pressing Escape closes the overlay.
- Clicking the backdrop may close the overlay, provided the click is outside the actual product panel.
- Clicking inside the panel must not close it.
- Prevent background interaction while the overlay is open.
- Restore the showroom to its previous shelf positions and selections when the overlay closes.

Add appropriate focus management and accessible dialog semantics.

## Cart and purchase actions

Connect Add to Cart and Buy Now to the existing Laravel commerce implementation.

Do not create fake purchase buttons or purely decorative interactions.

Preserve the existing cart, product variants, stock validation and checkout workflows.

---

# 3. Feature Two: Independent Horizontal Carousel on Every Shelf

## Core requirement

Every perfume shelf must have its own horizontally swipeable carousel.

Each shelf must operate independently.

For example, moving the first shelf must not move the second, third, fourth or fifth shelf.

The current design already includes left and right arrow buttons on each shelf. Keep these arrows. They are visually useful and must remain part of the interface.

However, the arrows must operate the same carousel interaction as mouse dragging, touch swiping and trackpad interaction.

## 3.1 Three products visible at a time

At desktop viewport sizes, display exactly three primary carousel positions at a time:

- Left product: Previous / inactive product.
- Centre product: Active / selected product.
- Right product: Next / inactive product.

Products outside these three positions must remain available in the carousel but outside the visible three-product window.

The number of products must not be hardcoded to three.

A shelf may contain 3, 4, 5, 6, 7 or more products.

The carousel must calculate its visible products dynamically based on the total number of products and the current position.

## 3.2 Exact example: Six products

Consider a shelf containing these six products:

`[1, 2, 3, 4, 5, 6]`

Initially, display:

<pre>
[ 1 ]    [ 2 ]    [ 3 ]
 Previous  ACTIVE    Next
</pre>

Product 2 is the centre-selected product.

### First left swipe

When the user swipes left:

<pre>
[ 2 ]    [ 3 ]    [ 4 ]
 Previous  ACTIVE    Next
</pre>

Product 1 moves out of the visible window.

Product 4 enters from the right.

Product 3 becomes the new active centre product.

### Second left swipe

<pre>
[ 3 ]    [ 4 ]    [ 5 ]
 Previous  ACTIVE    Next
</pre>

Product 2 disappears from the visible window.

Product 5 enters.

Product 4 becomes active.

### Third left swipe

<pre>
[ 4 ]    [ 5 ]    [ 6 ]
 Previous  ACTIVE    Next
</pre>

Product 6 becomes the rightmost visible product.

Product 5 becomes active.

### First right swipe

The carousel returns to:

<pre>
[ 3 ]    [ 4 ]    [ 5 ]
 Previous  ACTIVE    Next
</pre>

### Second right swipe

<pre>
[ 2 ]    [ 3 ]    [ 4 ]
 Previous  ACTIVE    Next
</pre>

### Third right swipe

<pre>
[ 1 ]    [ 2 ]    [ 3 ]
 Previous  ACTIVE    Next
</pre>

This exact sequential behaviour is mandatory.

The carousel must not jump randomly, skip products, or simply swap the positions of three static bottles.

It must maintain a proper ordered sliding window through the complete product collection.

## 3.3 Centre product visual treatment

The centre product must always be visually dominant.

Implement the following visual hierarchy:

**Centre product:**
- Larger scale.
- Full opacity.
- More prominent lighting or subtle glow.
- Higher visual depth / foreground position.
- Clear product name and price.
- Stronger visual focus.

**Left and right products:**
- Slightly smaller scale.
- Reduced visual emphasis.
- Slightly reduced opacity.
- Recessed appearance.
- Positioned visually behind the centre product.

Suggested starting values:

| Property | Centre | Adjacent |
|---|---:|---:|
| Scale | 1.0 | 0.72–0.82 |
| Opacity | 1.0 | 0.55–0.70 |
| Z-index | Higher | Lower |
| Brightness | Normal | Slightly reduced |

These are initial design values. Fine-tune them to match the existing showroom and rack dimensions.

The transition between active and inactive positions must be animated smoothly.

## 3.4 Actual movement animation

This is particularly important.

I do not want products to disappear and instantly reappear in different positions.

The user must clearly see that the products are moving horizontally.

When the user swipes left:

- The left product moves out of the visible area.
- The centre product moves toward the left.
- The right product moves toward the centre.
- The next hidden product enters from the right.
- The new centre product enlarges smoothly.
- The previous centre product becomes smaller as it moves away from the centre.

Reverse the complete movement when swiping right.

Use smooth transitions for:

- Horizontal translation.
- Scale.
- Opacity.
- Z-index / depth.
- Optional subtle lighting changes.

Avoid abrupt transitions, flashing, sudden jumps or flickering.

The animation should feel like browsing physical perfume bottles arranged on a premium display shelf.

## 3.5 Mouse dragging

Desktop users must be able to click and drag horizontally across a shelf.

Expected behaviour:

1. User presses and holds the mouse button over the carousel.
2. User moves the pointer horizontally.
3. The carousel follows the pointer naturally.
4. Once the swipe threshold is reached, the carousel advances or reverses.
5. On release, the carousel settles smoothly into the nearest valid position.

The carousel should provide clear visual feedback while dragging.

Do not make the user depend exclusively on the arrow buttons.

## 3.6 Touch gestures

On mobile and touchscreen devices:

- Support natural left and right finger swipes.
- Detect horizontal movement without interfering unnecessarily with vertical browser gestures.
- Keep the interaction responsive.
- Prevent accidental product selection when the user is actually swiping.
- Support touch release and smooth snapping.

Use appropriate pointer/touch event handling and CSS `touch-action` behaviour.

## 3.7 Arrow buttons

Keep the existing arrow buttons on every shelf.

They must:

- Advance exactly one product position.
- Move the carousel smoothly.
- Update the centre-selected product.
- Respect the beginning and end of the product collection.
- Provide disabled or appropriate visual states when movement is unavailable.

Arrow clicks and direct swipe gestures must use the same underlying carousel state and movement logic.

Do not create separate, inconsistent implementations for arrows and dragging.

## 3.8 Carousel boundaries

Use a predictable, non-looping carousel by default.

At the first position, the previous arrow must be disabled.

At the last position, the next arrow must be disabled.

Do not create unexpected infinite wrapping.

For a shelf with fewer than three products, display all available products and centre the active product appropriately without generating empty or fake products.

---

# 4. Product Click Versus Swipe Detection

This is a critical implementation detail.

Because bottles must be clickable and draggable, the two interactions must not conflict.

Expected behaviour:

- A normal click on a bottle opens its product-details overlay.
- A horizontal drag moves the carousel.
- A swipe must never accidentally open the product overlay.
- A click must never accidentally advance the carousel.

Implement a movement threshold to distinguish clicks from drags.

For example:

- Record pointer-down coordinates.
- Track horizontal pointer movement.
- If movement exceeds an appropriate threshold, classify the interaction as a drag.
- Suppress the subsequent click event for that drag.
- If movement remains below the threshold, treat it as a normal click.

Handle pointer release, pointer cancellation, mouse interactions and touch interactions correctly.

Also ensure that arrow clicks do not trigger product selection.

---

# 5. Independent State Management

Every shelf must maintain its own state.

For example:

- Shelf 1: Current carousel index.
- Shelf 2: Current carousel index.
- Shelf 3: Current carousel index.
- Shelf 4: Current carousel index.
- Shelf 5: Current carousel index.

Changing one shelf must not modify another shelf's carousel position.

The selected product must be tracked separately from the shelf's carousel position where appropriate.

When a product is selected:

- Identify its actual product ID.
- Open the correct product overlay.
- Display the correct image and product data.
- Do not accidentally open the product currently selected in another shelf.

Use stable product IDs rather than relying only on array positions or product names.

---

# 6. Existing Showroom Must Be Preserved

Use the current screenshot as the baseline.

Preserve:

- Existing RUWAH logo.
- Header navigation.
- Home, Collections, The World of Ruwah and Connect navigation.
- Existing five-shelf cabinet.
- Existing shelf labels.
- Existing arrow-button design.
- Existing footer.
- Dark luxury visual identity.
- Warm amber lighting.
- Gold/champagne accents.
- Existing typography and spacing.

Do not replace the current cabinet with a different design.

Do not introduce a conventional vertically scrolling product catalogue.

Do not move product details to a separate product page.

The product overlay must open in the existing showroom.

---

# 7. Technical Requirements

The existing project uses:

- PHP.
- Laravel.
- MySQL.
- Bootstrap 5.3 as the selected styling framework.
- Laravel Blade templates.
- Custom CSS.
- Lightweight JavaScript for interactive showroom behaviour.

Before implementation:

1. Inspect the current repository.
2. Identify the existing frontend structure.
3. Inspect the current rack and carousel implementation.
4. Identify why bottle clicks currently fail.
5. Inspect product models, routes, controllers and existing commerce functionality.
6. Reuse the existing architecture and installed dependencies.

Do not replace working backend functionality.

Do not introduce React, Vue, Alpine, Livewire or another framework merely to implement these two interactions. First determine whether the existing project already uses any of them. Prefer the project's existing architecture.

Use modular, maintainable JavaScript.

Avoid duplicating carousel code for each shelf. Implement one reusable carousel component or controller and instantiate it independently for each shelf.

Use Bootstrap for general layout and controls, but implement the rack's custom appearance and animations using dedicated CSS.

---

# 8. Performance and Accessibility

The implementation must:

- Avoid unnecessarily re-rendering every shelf when one shelf changes.
- Keep drag interactions smooth.
- Avoid excessive event listeners.
- Clean up listeners where appropriate.
- Support keyboard-accessible arrow controls.
- Provide accessible labels for product buttons.
- Respect reduced-motion preferences.
- Avoid layout shifts when images load.
- Maintain appropriate image dimensions and aspect ratios.

Ensure the showroom remains usable on desktop, tablet and mobile.

On smaller screens, adapt the layout while preserving the same three-product carousel concept wherever practical. If the viewport is too narrow, scale the presentation appropriately rather than allowing products to overlap.

---

# 9. Mandatory Testing Scenarios

Do not consider this task complete until all these scenarios work.

### Product overlay tests

1. Click the first product on a shelf. The correct product overlay opens.
2. Click the centre product. Its correct details open.
3. Click the right product. Its correct details open.
4. Close the overlay. The showroom returns to its previous state.
5. Press Escape. The overlay closes.
6. Open two different products sequentially. Each must display the correct product data.
7. Verify that Add to Cart and Buy Now use the actual product and selected variant.

### Carousel tests

Use a shelf containing six products: 1, 2, 3, 4, 5, 6.

1. Initial state: 1, 2, 3.
2. Swipe left: 2, 3, 4.
3. Swipe left: 3, 4, 5.
4. Swipe left: 4, 5, 6.
5. Swipe right: 3, 4, 5.
6. Swipe right: 2, 3, 4.
7. Swipe right: 1, 2, 3.
8. Verify that the centre product is always visually dominant.
9. Verify that left and right products are smaller and recessed.
10. Verify that the movement is visibly animated.

### Interaction tests

11. Drag using a desktop mouse.
12. Swipe using a touchscreen.
13. Use the left arrow.
14. Use the right arrow.
15. Click a bottle without moving the pointer.
16. Drag across a bottle and verify that its overlay does not open accidentally.
17. Click an arrow and verify that the product overlay does not open.
18. Verify that each shelf moves independently.
19. Test shelves with 3, 4, 6 and 7 products.
20. Verify the beginning and ending boundary behaviour.

---

# 10. Final Acceptance Criteria

The task is complete only when:

- Clicking any visible perfume bottle opens its correct product-details overlay.
- The overlay is translucent and the background showroom remains visible with blur.
- Every shelf has its own working horizontal carousel.
- Exactly three products are displayed at a time on desktop when the shelf has at least three products.
- The centre product is enlarged and visually active.
- Adjacent products are smaller and visually recessed.
- Mouse dragging works.
- Touch swiping works.
- Existing arrow buttons work.
- Horizontal movement is smooth and visually apparent.
- Click and drag interactions are correctly distinguished.
- Each shelf operates independently.
- The existing design remains intact.
- All existing commerce functionality continues to work.

## 11. Implementation Deliverables

After implementation:

1. Provide a concise summary of the changes.
2. List all modified and newly created files.
3. Explain the carousel state-management approach.
4. Explain how click-versus-drag detection works.
5. Identify any outstanding issues.
6. Provide test results for the mandatory scenarios.
7. Include screenshots or a short recording demonstrating:
    - Initial three-product state.
    - Left and right carousel movement.
    - Centre-product enlargement.
    - Product-details overlay opening.
    - Overlay closing and showroom restoration.

**Final instruction:** Implement these features in the existing RUWAH project. Do not merely create another mockup or static visual representation. The required outcome is working, tested functionality.
