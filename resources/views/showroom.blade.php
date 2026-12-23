@extends('layouts.app')

@section('body_class', $overlayProduct ? 'showroom-body is-overlay-open' : 'showroom-body')
@section('page', 'showroom')

@push('head')
    @if ($overlayProduct)
        @php
            $structuredData = [
                '@context' => 'https://schema.org',
                '@type' => 'Product',
                'name' => $overlayProduct['name'],
                'description' => $overlayProduct['description'],
                'brand' => ['@type' => 'Brand', 'name' => 'RUWAH Fragrances'],
            ];

            if ($overlayProduct['image']) {
                $structuredData['image'] = [asset(ltrim($overlayProduct['image'], '/'))];
            }

            if ($overlayProduct['sku']) {
                $structuredData['sku'] = $overlayProduct['sku'];
            }

            if ($overlayProduct['variantId'] && $overlayProduct['price'] > 0) {
                $structuredData['offers'] = [
                    '@type' => 'Offer',
                    'url' => $meta['canonical'],
                    'priceCurrency' => 'PKR',
                    'price' => $overlayProduct['price'],
                    'availability' => $overlayProduct['stockStatus'] === 'in_stock' && $overlayProduct['maxQuantity'] > 0
                        ? 'https://schema.org/InStock'
                        : 'https://schema.org/OutOfStock',
                ];
            }
        @endphp
        <script type="application/ld+json">
            {!! json_encode($structuredData, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT) !!}
        </script>
    @endif
@endpush

@section('content')
    <main class="showroom-main" id="main-content">
        <div class="showroom-atmosphere" aria-hidden="true">
            <span class="showroom-atmosphere__lamp showroom-atmosphere__lamp--left"></span>
            <span class="showroom-atmosphere__lamp showroom-atmosphere__lamp--right"></span>
            <span class="showroom-atmosphere__vignette"></span>
        </div>

        <div class="showroom-stage">
            <header class="showroom-intro">
                <p class="eyebrow">THE RUWAH SHOWROOM</p>
                <h1>Ruwah Fragrances</h1>
                <p class="showroom-intro__copy">More than a fragrance. An expression of who you are.</p>
                <p class="showroom-intro__hint">
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M8 12h8M12 8l4 4-4 4" stroke="currentColor" stroke-width="1.4" stroke-linecap="round" stroke-linejoin="round"/></svg>
                    SELECT A FRAGRANCE TO DISCOVER ITS STORY
                </p>
            </header>

            @php $activeProduct = $products[$initialActive] ?? ($products[0] ?? null); @endphp

            <div class="shelf-unit">
                <p class="shelf-plaque" data-shelf-plaque>
                    <span class="shelf-plaque__name" data-plaque-name>{{ $activeProduct['name'] ?? '' }}</span>
                    <span class="shelf-plaque__collection" data-plaque-collection>{{ $activeProduct['collection'] ?? '' }}</span>
                    <span class="shelf-plaque__price" data-plaque-price>{{ $activeProduct['priceFormatted'] ?? '' }}</span>
                </p>

                @include('partials.shelf', ['products' => $products, 'initialActive' => $initialActive])
            </div>

            <nav class="shelf-filters" aria-label="Active fragrance details and collection filters" data-filters>
                <div class="shelf-active-meta" data-active-product-meta>
                    <div class="shelf-active-meta__primary">
                        <span class="shelf-active-meta__name" data-meta-name>{{ $activeProduct['name'] ?? '' }}</span>
                        <span class="shelf-active-meta__sep" aria-hidden="true">·</span>
                        <span class="shelf-active-meta__price" data-meta-price>{{ $activeProduct['priceFormatted'] ?? '' }}</span>
                        <span class="shelf-active-meta__audience" data-meta-audience @if(empty($activeProduct['audience'])) hidden @endif>{{ !empty($activeProduct['audience']) ? 'For '.$activeProduct['audience'] : '' }}</span>
                    </div>
                    <p class="shelf-active-meta__notes" data-meta-notes @if(empty($activeProduct['notes'])) hidden @endif>
                        @if(!empty($activeProduct['notes']))
                            Main Notes: {{ implode(' · ', array_slice($activeProduct['notes'], 0, 4)) }}
                        @endif
                    </p>
                </div>
                <div class="shelf-filters__row" data-filter-row>
                    @foreach ($filters as $filter)
                        <button
                            type="button"
                            class="filter-chip {{ $filter['slug'] === $initialFilter ? 'is-active' : '' }}"
                            data-filter="{{ $filter['slug'] }}"
                            aria-pressed="{{ $filter['slug'] === $initialFilter ? 'true' : 'false' }}"
                        >
                            <span class="filter-chip__label">{{ $filter['label'] }}</span>
                            <span class="filter-chip__count">{{ str_pad((string) $filter['count'], 2, '0', STR_PAD_LEFT) }}</span>
                        </button>
                    @endforeach
                </div>
            </nav>

            <p class="sr-only" aria-live="polite" data-shelf-status></p>
        </div>
    </main>

    <nav class="mobile-tabbar" aria-label="Mobile primary navigation">
        <a href="{{ route('showroom') }}" class="mobile-tabbar__item is-current" aria-current="page">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M4 11l8-7 8 7v8a1 1 0 01-1 1h-5v-6h-4v6H5a1 1 0 01-1-1v-8z" stroke="currentColor" stroke-width="1.4" stroke-linejoin="round"/></svg>
            <span>Home</span>
        </a>
        <button type="button" class="mobile-tabbar__item" data-collections-jump aria-label="Browse collections">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M4 7h16M4 12h16M4 17h10" stroke="currentColor" stroke-width="1.4" stroke-linecap="round"/></svg>
            <span>Collections</span>
        </button>
        <a href="{{ route('world') }}" class="mobile-tabbar__item">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" aria-hidden="true"><circle cx="12" cy="12" r="8" stroke="currentColor" stroke-width="1.4"/><path d="M4 12h16M12 4c2.2 2.2 3.3 5 3.3 8s-1.1 5.8-3.3 8c-2.2-2.2-3.3-5-3.3-8s1.1-5.8 3.3-8z" stroke="currentColor" stroke-width="1.2"/></svg>
            <span>World</span>
        </a>
        <a href="{{ route('connect') }}" class="mobile-tabbar__item">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M4 6.5A1.5 1.5 0 015.5 5h13A1.5 1.5 0 0120 6.5v11a1.5 1.5 0 01-1.5 1.5h-13A1.5 1.5 0 014 17.5v-11z" stroke="currentColor" stroke-width="1.4"/><path d="M4.5 7l7.5 6 7.5-6" stroke="currentColor" stroke-width="1.4" stroke-linecap="round" stroke-linejoin="round"/></svg>
            <span>Connect</span>
        </a>
    </nav>

    @include('partials.product-overlay', ['overlayProduct' => $overlayProduct])

    <div class="search-layer" id="search-panel" data-search-panel hidden>
        <div class="search-layer__scrim" data-search-close></div>
        <div class="search-panel" role="dialog" aria-modal="true" aria-labelledby="search-title" tabindex="-1" data-search-dialog>
            <header class="search-panel__header">
                <div class="search-panel__field">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" aria-hidden="true"><circle cx="11" cy="11" r="7" stroke="currentColor" stroke-width="1.6"/><path d="M16.5 16.5L21 21" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"/></svg>
                    <label class="sr-only" for="showroom-search">Search the RUWAH collection</label>
                    <input id="showroom-search" type="search" placeholder="Search a fragrance, note or collection…" autocomplete="off" data-search-input>
                </div>
                <button type="button" class="icon-button" data-search-close aria-label="Close search">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M5 5l14 14M19 5L5 19" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/></svg>
                </button>
            </header>
            <h2 class="sr-only" id="search-title">Search results</h2>
            <ul class="search-results" data-search-results>
                @foreach ($products as $product)
                    @php
                        $haystack = Str::lower($product['name'].' '.$product['collection'].' '.implode(' ', $product['notes']).' '.($product['tagline'] ?? ''));
                    @endphp
                    <li data-search-item data-search-text="{{ $haystack }}">
                        <button type="button" class="search-result" data-search-select="{{ $product['id'] }}">
                            <img src="{{ asset(ltrim($product['imageSmall'], '/')) }}" alt="" width="56" height="56" loading="lazy">
                            <span class="search-result__meta">
                                <span class="search-result__name">{{ $product['name'] }}</span>
                                <span class="search-result__collection">{{ $product['collection'] }}</span>
                            </span>
                            <span class="search-result__price">{{ $product['priceFormatted'] }}</span>
                        </button>
                    </li>
                @endforeach
            </ul>
            <p class="search-empty" data-search-empty hidden>No fragrance matches that search. Try a note, collection or name.</p>
            <p class="search-panel__hint">Search by name, collection or a note such as bergamot, vanilla or jasmine.</p>
        </div>
    </div>

    <script type="application/json" id="showroom-data">
        {!! json_encode([
            'products' => $products,
            'filters' => $filters,
            'initialProductId' => $initialProductId,
            'initialFilter' => $initialFilter,
            'routes' => [
                'cart' => route('cart.index'),
                'cartStore' => route('cart.store'),
                'cartUpdate' => url('/cart'),
                'checkout' => route('checkout'),
                'showroom' => route('showroom'),
            ],
        ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT) !!}
    </script>
@endsection
