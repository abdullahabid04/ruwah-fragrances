# Original HTML media extraction workflow

The eight HTML files in `04_REFERENCE_WEBSITE_SOURCE/HTML_PAGE_SNAPSHOTS/` are read-only reference snapshots. Parse them for image URLs from `img[src]`, `img[srcset]`, `data-src`, `data-lazy-src`, `<picture><source>`, CSS `background-image`, product-card anchors and WooCommerce product image wrappers. Resolve relative URLs against `https://ruwahfragrances.com/`.

For every candidate asset, record: source page, associated product/category, original URL, HTTP result, dimensions, format, local filename, and whether the image is a product photo, logo, banner, icon or decorative media. Prefer the largest available source variant; avoid tiny thumbnails when a larger source is linked. Preserve original media where permitted and do not crop/retouch product labels in a way that changes the product.

Download only publicly accessible media and respect ownership/usage permissions. Do not download admin-only content or attempt to bypass access controls. Do not execute scripts embedded in the snapshots. Do not copy tracking pixels, third-party ads, analytics scripts or unrelated theme assets.

The downloaded HTML snapshots are incomplete browser/Inspect captures, not a full WordPress backup. Missing images or product data must be logged as gaps and referred to the owner. Do not assume a URL found in markup is still live, current, or the correct variant image until visually checked.
