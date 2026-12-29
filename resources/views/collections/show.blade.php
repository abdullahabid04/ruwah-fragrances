@extends('layouts.app')

@section('body_class', 'ruwah-page page-product-detail')
@section('page', 'product-detail')

@php
    $variants = $product['variants'] ?? [];
    $available = $product['variantId'] && $product['stockStatus'] === 'in_stock' && (int) $product['maxQuantity'] > 0;
    $reviews = $product['reviews'] ?? [];
@endphp

@section('content')
    <main class="page-main" id="main-content">
        <div class="collections-shell">
            <nav class="detail-breadcrumb" aria-label="Breadcrumb">
                <a href="{{ route('showroom') }}">Home</a>
                <span aria-hidden="true">/</span>
                <a href="{{ route('collections.index') }}">Collections</a>
                <span aria-hidden="true">/</span>
                <span>{{ $product['collection'] }}</span>
                <span aria-hidden="true">/</span>
                <span aria-current="page">{{ $product['name'] }}</span>
            </nav>

            <section class="detail-grid" data-product-detail data-variants='@json($variants)'>
                <div class="detail-gallery">
                    <div class="detail-thumbs" role="tablist" aria-label="Product gallery positions">
                        @foreach ($gallerySlots as $slot)
                            <button
                                type="button"
                                class="detail-thumb {{ $loop->first ? 'is-active' : '' }} {{ $slot['isPlaceholder'] ? 'is-placeholder' : '' }}"
                                data-detail-thumb
                                data-is-placeholder="{{ $slot['isPlaceholder'] ? '1' : '0' }}"
                                data-full="{{ $slot['full'] ? asset(ltrim($slot['full'], '/')) : '' }}"
                                data-alt="{{ $slot['alt'] }}"
                                data-placeholder-label="{{ $slot['label'] }}"
                                aria-pressed="{{ $loop->first ? 'true' : 'false' }}"
                            >
                                @if (! $slot['isPlaceholder'])
                                    <img src="{{ asset(ltrim($slot['small'], '/')) }}" alt="{{ $slot['alt'] }}" width="80" height="80" loading="lazy">
                                @else
                                    <span class="detail-thumb__ph">
                                        <strong>0{{ $slot['index'] + 1 }}</strong>
                                        <small>Placeholder</small>
                                    </span>
                                @endif
                            </button>
                        @endforeach
                    </div>

                    <div class="detail-stage">
                        @if (! empty($product['image']))
                            <img
                                src="{{ asset(ltrim($product['image'], '/')) }}"
                                srcset="{{ asset(ltrim($product['imageSmall'], '/')) }} 480w, {{ asset(ltrim($product['image'], '/')) }} 1000w"
                                sizes="(max-width: 991px) 92vw, 44vw"
                                alt="{{ $product['imageAlt'] }}"
                                width="1000"
                                height="1000"
                                data-detail-main-image
                            >
                            <div class="detail-stage__placeholder" data-detail-placeholder hidden>
                                <span class="eyebrow">Temporary Gallery Position</span>
                                <p data-detail-placeholder-text>Additional RUWAH studio photography pending.</p>
                            </div>
                        @else
                            <img src="" alt="{{ $product['name'] }}" width="1000" height="1000" data-detail-main-image hidden>
                            <div class="detail-stage__placeholder" data-detail-placeholder>
                                <span class="eyebrow">{{ $product['collection'] }}</span>
                                <p data-detail-placeholder-text>{{ $product['name'] }} — Official RUWAH bottle photography coming soon.</p>
                            </div>
                        @endif
                    </div>
                </div>

                <div class="detail-info">
                    <p class="eyebrow">{{ $product['collection'] }}</p>
                    <h1 class="detail-info__title">{{ $product['name'] }}</h1>

                    @if (!empty($product['tagline']))
                        <p class="detail-info__tagline">{{ $product['tagline'] }}</p>
                    @endif

                    <a href="#product-reviews" class="detail-rating-link">
                        <span class="detail-rating-link__stars" aria-hidden="true">★★★★★</span>
                        <span>{{ number_format((float) ($reviews['average'] ?? 0), 1) }} · {{ $reviews['count'] ?? 0 }} {{ Str::plural('review', $reviews['count'] ?? 0) }}</span>
                        @if (!empty($reviews['isPlaceholder']))
                            <span class="detail-rating-link__tag">Placeholder Preview</span>
                        @endif
                    </a>

                    <p class="detail-price" data-detail-price>{{ $product['priceFormatted'] }}</p>
                    <p class="detail-stock {{ $available ? '' : 'is-unavailable' }}" data-detail-stock>
                        {{ $available ? 'In stock, ready to ship' : 'Currently unavailable' }}
                    </p>

                    <form method="POST" action="{{ route('cart.store') }}" class="detail-form" data-detail-cart-form>
                        @csrf
                        <input type="hidden" name="variant_id" value="{{ $product['variantId'] }}" data-detail-variant-input>
                        <input type="hidden" name="buy_now" value="0" data-detail-buy-now-input>

                        @if (count($variants) >= 2)
                            <div class="detail-variants" role="radiogroup" aria-label="Select fragrance size">
                                <span class="detail-field-label">Size / Option</span>
                                <div class="detail-variants__row">
                                    @foreach ($variants as $variant)
                                        @php
                                            $optAvail = ($variant['stockStatus'] ?? '') === 'in_stock' && (int) ($variant['maxQuantity'] ?? 0) > 0;
                                        @endphp
                                        <button
                                            type="button"
                                            class="detail-variant-btn {{ (int) $variant['id'] === (int) $product['variantId'] ? 'is-selected' : '' }}"
                                            data-detail-variant-btn="{{ $variant['id'] }}"
                                            @disabled(! $optAvail)
                                            aria-pressed="{{ (int) $variant['id'] === (int) $product['variantId'] ? 'true' : 'false' }}"
                                        >
                                            <span>{{ $variant['volumeMl'] ? $variant['volumeMl'].' ml' : $variant['label'] }}</span>
                                            <small>{{ $variant['priceFormatted'] }}</small>
                                        </button>
                                    @endforeach
                                </div>
                            </div>
                        @else
                            <p class="detail-single-variant" data-detail-variant-label>{{ $product['variantLabel'] }}</p>
                        @endif

                        <div class="detail-qty-row">
                            <span class="detail-field-label">Quantity</span>
                            <div class="qty" data-detail-qty>
                                <button type="button" data-detail-qty-dec aria-label="Decrease quantity" @disabled(! $available)>−</button>
                                <input type="number" name="quantity" value="1" min="1" max="{{ max(1, (int) $product['maxQuantity']) }}" inputmode="numeric" aria-label="Quantity" data-detail-qty-input @disabled(! $available)>
                                <button type="button" data-detail-qty-inc aria-label="Increase quantity" @disabled(! $available)>+</button>
                            </div>
                        </div>

                        <div class="detail-actions">
                            <button type="submit" class="btn-ruwah btn-ruwah--solid btn-block" data-detail-add @disabled(! $available)>Add to Cart</button>
                            <button type="button" class="btn-ruwah btn-ruwah--outline btn-block" data-detail-buy-now @disabled(! $available)>Buy It Now</button>
                        </div>
                    </form>

                    <div class="detail-description">
                        <p>{{ $product['description'] }}</p>
                    </div>

                    @if (!empty($product['notes']))
                        <div class="detail-notes">
                            <span class="detail-field-label">Olfactive Notes</span>
                            <div class="detail-notes__list">
                                @foreach ($product['notes'] as $note)
                                    <span class="note-chip">{{ $note }}</span>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    <dl class="detail-specs">
                        @if (!empty($product['longevity']))
                            <div>
                                <dt>Longevity</dt>
                                <dd>{{ $product['longevity'] }}</dd>
                            </div>
                        @endif
                        @if (!empty($product['audience']))
                            <div>
                                <dt>Designed For</dt>
                                <dd>{{ $product['audience'] }}</dd>
                            </div>
                        @endif
                        @if (!empty($product['bestFor']))
                            <div class="detail-specs__wide">
                                <dt>Best For</dt>
                                <dd>{{ implode(' · ', $product['bestFor']) }}</dd>
                            </div>
                        @endif
                    </dl>

                    @if (!empty($product['longevity']))
                        <p class="detail-longevity-note">*Suggested longevity target for RUWAH's formulation; actual performance should be confirmed through wear testing.</p>
                    @endif

                    <details class="detail-accordion">
                        <summary>Shipping &amp; Payment Information</summary>
                        <p>Available with Cash on Delivery and Manual Bank Transfer. Orders are confirmed by the RUWAH team before dispatch.</p>
                    </details>
                </div>
            </section>

            <section class="detail-reviews" id="product-reviews" aria-labelledby="detail-reviews-heading">
                <header class="detail-reviews__header">
                    <p class="eyebrow">Customer Reviews</p>
                    <h2 id="detail-reviews-heading">What people say about {{ $product['name'] }}</h2>
                    @if (!empty($reviews['notice']))
                        <p class="detail-reviews__notice">{{ $reviews['notice'] }}</p>
                    @endif
                </header>

                <div class="detail-reviews__summary-card">
                    <div class="detail-reviews__score">
                        <span class="detail-reviews__avg">{{ number_format((float) ($reviews['average'] ?? 0), 1) }}</span>
                        <span class="detail-reviews__stars" aria-hidden="true">★★★★★</span>
                        <span class="detail-reviews__count">{{ $reviews['count'] ?? 0 }} {{ Str::plural('review', $reviews['count'] ?? 0) }}</span>
                    </div>

                    <div class="detail-reviews__bars">
                        @foreach (($reviews['distribution'] ?? []) as $row)
                            <div class="glass-reviews__bar-row">
                                <span>{{ $row['stars'] }}★</span>
                                <span class="glass-reviews__bar-track">
                                    <span class="glass-reviews__bar-fill" style="width: {{ (int) $row['percent'] }}%"></span>
                                </span>
                                <span>{{ $row['count'] }}</span>
                            </div>
                        @endforeach
                    </div>

                    <div class="detail-reviews__cta">
                        @if (!empty($reviews['isPlaceholder']))
                            <span class="glass-reviews__badge">Placeholder Preview</span>
                        @endif
                        <button type="button" class="btn-ruwah btn-ruwah--solid" data-detail-review-toggle aria-expanded="false">Write a Review</button>
                    </div>
                </div>

                <form class="glass-card detail-review-form" data-detail-review-form data-reviews-url="{{ $product['reviewsUrl'] }}" hidden novalidate>
                    <h3>Share your impression of {{ $product['name'] }}</h3>
                    <div class="form-grid">
                        <div class="form-field">
                            <label for="detail-review-name">Your name</label>
                            <input id="detail-review-name" name="reviewer_name" type="text" required maxlength="100">
                        </div>
                        <div class="form-field">
                            <label for="detail-review-rating">Rating</label>
                            <select id="detail-review-rating" name="rating" required>
                                <option value="5">5 Stars — Exceptional</option>
                                <option value="4">4 Stars — Very Good</option>
                                <option value="3">3 Stars — Good</option>
                                <option value="2">2 Stars — Fair</option>
                                <option value="1">1 Star — Needs Improvement</option>
                            </select>
                        </div>
                        <div class="form-field form-field--full">
                            <label for="detail-review-title">Headline <span>(optional)</span></label>
                            <input id="detail-review-title" name="title" type="text" maxlength="140">
                        </div>
                        <div class="form-field form-field--full">
                            <label for="detail-review-body">Your review</label>
                            <textarea id="detail-review-body" name="body" rows="3" required minlength="10" maxlength="1200"></textarea>
                        </div>
                    </div>
                    <p class="field-error" data-detail-review-error hidden></p>
                    <p class="form-success" data-detail-review-success hidden></p>
                    <button type="submit" class="btn-ruwah btn-ruwah--solid" data-detail-review-submit>Submit Review</button>
                </form>

                <div class="detail-reviews__grid">
                    @foreach (($reviews['items'] ?? []) as $item)
                        <article class="detail-review-card">
                            <div class="detail-review-card__head">
                                <span class="detail-review-card__stars" aria-label="{{ $item['rating'] }} out of 5 stars">{{ str_repeat('★', (int) $item['rating']) }}{{ str_repeat('☆', max(0, 5 - (int) $item['rating'])) }}</span>
                                <span class="detail-review-card__date">{{ $item['date'] }}</span>
                            </div>
                            <h3>{{ $item['title'] }}</h3>
                            <p>{{ $item['body'] }}</p>
                            <p class="detail-review-card__author">{{ $item['author'] }}</p>
                        </article>
                    @endforeach
                </div>
            </section>
        </div>
    </main>
@endsection
