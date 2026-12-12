@php
    $total = count($products);
@endphp
<section
    class="shelf"
    data-shelf
    data-active-index="{{ $initialActive }}"
    data-total="{{ $total }}"
    aria-label="RUWAH fragrance shelf"
    aria-roledescription="carousel"
>
    <div class="shelf__ambience" aria-hidden="true"></div>

    <div class="shelf__window">
        <div class="shelf__track" data-shelf-track>
            @foreach ($products as $index => $product)
                <div
                    class="shelf__slot {{ $index === $initialActive ? 'is-active' : '' }}"
                    data-slot
                    data-slot-index="{{ $index }}"
                    data-collection="{{ $product['collectionSlug'] }}"
                >
                    <a
                        href="{{ route('product.show', $product['slug']) }}"
                        class="bottle"
                        data-bottle
                        data-product-id="{{ $product['id'] }}"
                        style="--rw-bottle-base: {{ $product['imageBaseRatio'] * 100 }}%; --rw-bottle-base-ratio: {{ $product['imageBaseRatio'] }}"
                        aria-label="{{ $product['name'] }} — {{ $product['collection'] }}{{ $product['priceFormatted'] ? ' — '.$product['priceFormatted'] : '' }}. Open product details."
                    >
                        <span class="bottle__halo" aria-hidden="true"></span>
                        <span class="bottle__media">
                            <img
                                src="{{ asset(ltrim($product['image'], '/')) }}"
                                srcset="{{ asset(ltrim($product['imageSmall'], '/')) }} 480w, {{ asset(ltrim($product['image'], '/')) }} 1000w"
                                sizes="(max-width: 767px) 46vw, 26vw"
                                width="480"
                                height="480"
                                alt="{{ $product['imageAlt'] }}"
                                loading="eager"
                                decoding="async"
                                draggable="false"
                            >
                        </span>
                    </a>
                </div>
            @endforeach
        </div>
    </div>

    <button type="button" class="shelf__arrow shelf__arrow--prev" data-shelf-prev aria-label="Previous fragrance">
        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M15 5l-7 7 7 7" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
    </button>

    <button type="button" class="shelf__arrow shelf__arrow--next" data-shelf-next aria-label="Next fragrance">
        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M9 5l7 7-7 7" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
    </button>

    <div class="shelf__slab" aria-hidden="true">
        <img src="{{ asset('images/brand/floating-gold-shelf.webp').'?v='.filemtime(public_path('images/brand/floating-gold-shelf.webp')) }}" width="2100" height="250" alt="" draggable="false" decoding="async" fetchpriority="high">
    </div>

    <p class="shelf__empty" data-shelf-empty hidden>No creations in this collection yet.</p>
</section>
