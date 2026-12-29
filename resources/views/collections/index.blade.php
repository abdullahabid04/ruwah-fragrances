@extends('layouts.app')

@section('body_class', 'ruwah-page page-collections')
@section('page', 'collections')

@section('content')
    <main class="page-main" id="main-content">
        <section class="collections-hero" aria-label="RUWAH Fragrances Collections">
            <div class="collections-hero__backdrop" aria-hidden="true">
                <img
                    src="{{ asset('images/collections/collections-hero.webp') }}"
                    alt="RUWAH Fragrances — AURA, IGNITE, VOGUE and PRIME"
                    width="1920"
                    height="1080"
                    loading="eager"
                    fetchpriority="high"
                >
                <div class="collections-hero__scrim"></div>
            </div>
            <div class="collections-hero__footer">
                <p class="eyebrow">House of RUWAH</p>
                <h1>Collections</h1>
            </div>
        </section>

        <div class="collections-shell">
            <div class="collections-toolbar" data-collections-toolbar>
                <div class="collections-toolbar__filters" role="group" aria-label="Filter by series">
                    <button type="button" class="collections-pill is-active" data-series-filter="all" aria-pressed="true">
                        All Series <span>{{ $totalProducts }}</span>
                    </button>
                    @foreach ($series as $group)
                        <button type="button" class="collections-pill" data-series-filter="{{ $group['slug'] }}" aria-pressed="false">
                            {{ $group['name'] }} <span>{{ $group['count'] }}</span>
                        </button>
                    @endforeach
                </div>

                <div class="collections-toolbar__meta">
                    <span class="collections-toolbar__count" data-collections-count>{{ $totalProducts }} {{ Str::plural('fragrance', $totalProducts) }}</span>
                    <label class="collections-sort">
                        <span class="sr-only">Sort products</span>
                        <select data-collections-sort aria-label="Sort fragrances">
                            <option value="featured">Sort: Featured</option>
                            <option value="price-asc">Price: Low to High</option>
                            <option value="price-desc">Price: High to Low</option>
                            <option value="name-asc">Name: A to Z</option>
                        </select>
                    </label>
                </div>
            </div>

            @foreach ($series as $group)
                <section class="series-section" data-series-section="{{ $group['slug'] }}" aria-labelledby="series-{{ $group['slug'] }}">
                    <header class="series-section__header">
                        <div>
                            <p class="eyebrow">RUWAH Series</p>
                            <h2 id="series-{{ $group['slug'] }}">{{ $group['name'] }}</h2>
                        </div>
                        <span class="series-section__count">{{ $group['count'] }} {{ Str::plural('creation', $group['count']) }}</span>
                    </header>

                    <div class="collections-grid" data-series-grid>
                        @foreach ($group['products'] as $product)
                            @php
                                $available = $product['variantId'] && $product['stockStatus'] === 'in_stock' && (int) $product['maxQuantity'] > 0;
                                $reviewSummary = $product['reviews'] ?? [];
                                $avg = $reviewSummary['average'] ?? null;
                                $revCount = $reviewSummary['count'] ?? 0;
                                $isPlaceholderReview = (bool) ($reviewSummary['isPlaceholder'] ?? true);
                            @endphp
                            <article
                                class="product-card"
                                data-product-card
                                data-price="{{ (int) $product['price'] }}"
                                data-name="{{ $product['name'] }}"
                                data-order="{{ $loop->index }}"
                            >
                                <a href="{{ route('collections.product', $product['slug']) }}" class="product-card__media">
                                    @if (!empty($product['audience']))
                                        <span class="product-card__badge">{{ $product['audience'] }}</span>
                                    @endif
                                    @if (!empty($product['imageSmall']))
                                        <img
                                            src="{{ asset(ltrim($product['imageSmall'], '/')) }}"
                                            srcset="{{ asset(ltrim($product['imageSmall'], '/')) }} 480w, {{ asset(ltrim($product['image'], '/')) }} 1000w"
                                            sizes="(max-width: 575px) 90vw, (max-width: 991px) 45vw, 23vw"
                                            alt="{{ $product['imageAlt'] }}"
                                            width="480"
                                            height="480"
                                            loading="lazy"
                                        >
                                    @else
                                        <div class="product-card__placeholder" aria-label="{{ $product['name'] }} bottle photography coming soon">
                                            <img src="{{ asset('images/brand/ruwah-logo.svg') }}" alt="" width="120" height="31" class="product-card__placeholder-logo">
                                            <strong>{{ $product['name'] }}</strong>
                                            <span>Photography Coming Soon</span>
                                        </div>
                                    @endif
                                </a>

                                <div class="product-card__body">
                                    <h3 class="product-card__title">
                                        <a href="{{ route('collections.product', $product['slug']) }}">{{ $product['name'] }}</a>
                                    </h3>

                                    @if (!empty($product['notes']))
                                        <p class="product-card__notes">{{ implode(' · ', array_slice($product['notes'], 0, 3)) }}</p>
                                    @elseif (!empty($product['tagline']))
                                        <p class="product-card__notes">{{ $product['tagline'] }}</p>
                                    @endif

                                    <p class="product-card__price">{{ $product['priceFormatted'] }}</p>

                                    <div class="product-card__rating" aria-label="Rating summary">
                                        <span class="product-card__stars" aria-hidden="true">★★★★★</span>
                                        <span class="product-card__rev-count">
                                            {{ $revCount }} {{ Str::plural('review', $revCount) }}
                                            @if ($isPlaceholderReview)
                                                <em>(Preview)</em>
                                            @endif
                                        </span>
                                    </div>

                                    <form method="POST" action="{{ route('cart.store') }}" class="product-card__form" data-collection-add-form>
                                        @csrf
                                        <input type="hidden" name="variant_id" value="{{ $product['variantId'] }}">
                                        <input type="hidden" name="quantity" value="1">
                                        <button type="submit" class="btn-ruwah btn-ruwah--solid product-card__cta" @disabled(! $available)>
                                            {{ $available ? 'Add to Cart' : 'Unavailable' }}
                                        </button>
                                    </form>
                                </div>
                            </article>
                        @endforeach
                    </div>

                    @if (! $loop->last)
                        <hr class="series-separator" aria-hidden="true">
                    @endif
                </section>
            @endforeach
        </div>
    </main>
@endsection
