@php
    $p = $overlayProduct;
    $overlayVariants = $p['variants'] ?? [];
    $overlayAvailable = $p && $p['variantId'] && ($p['stockStatus'] ?? null) === 'in_stock' && (int) ($p['maxQuantity'] ?? 0) > 0;
@endphp
<div class="glass-layer {{ $p ? 'is-open' : '' }}" id="product-overlay" data-overlay @if (! $p) hidden @endif>
    <div class="glass-layer__scrim" data-overlay-scrim></div>

    <div class="glass-panel" role="dialog" aria-modal="true" aria-labelledby="overlay-title" tabindex="-1" data-overlay-panel>
        <button type="button" class="glass-close" data-overlay-close aria-label="Close product details">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M5 5l14 14M19 5L5 19" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/></svg>
        </button>

        <div class="glass-layout">
            <div class="glass-media">
                <div class="glass-media__stage">
                    <span class="glass-media__glow" aria-hidden="true"></span>
                    @if ($p)
                        <img
                            id="overlay-image"
                            src="{{ asset(ltrim($p['image'], '/')) }}"
                            srcset="{{ asset(ltrim($p['imageSmall'], '/')) }} 480w, {{ asset(ltrim($p['image'], '/')) }} 1000w"
                            sizes="(max-width: 900px) 80vw, 42vw"
                            width="1000"
                            height="1000"
                            alt="{{ $p['imageAlt'] }}"
                            data-overlay-image
                        >
                    @else
                        <img id="overlay-image" src="" alt="" width="1000" height="1000" data-overlay-image hidden>
                    @endif
                </div>

                <div class="glass-media__thumbs" id="overlay-thumbs" data-overlay-thumbs>
                    @if ($p)
                        @foreach ($p['gallery'] as $i => $image)
                            <button
                                type="button"
                                class="glass-thumb {{ $i === 0 ? 'is-active' : '' }}"
                                data-overlay-thumb
                                data-full="{{ asset(ltrim($image['full'], '/')) }}"
                                data-small="{{ asset(ltrim($image['small'], '/')) }}"
                                aria-label="View {{ $image['alt'] }}"
                                aria-pressed="{{ $i === 0 ? 'true' : 'false' }}"
                            >
                                <img src="{{ asset(ltrim($image['small'], '/')) }}" alt="" width="72" height="72" loading="lazy">
                            </button>
                        @endforeach
                    @endif
                </div>
            </div>

            <div class="glass-details" data-overlay-details>
                <p class="eyebrow" id="overlay-collection">{{ $p['collection'] ?? '' }}</p>
                <h2 id="overlay-title">{{ $p['name'] ?? '' }}</h2>
                <p class="glass-tagline" id="overlay-tagline">{{ $p['tagline'] ?? '' }}</p>
                <p class="glass-description" id="overlay-description">{{ $p['description'] ?? '' }}</p>

                <div class="glass-notes" id="overlay-notes">
                    @if ($p && $p['notes'] !== [])
                        @foreach ($p['notes'] as $note)
                            <span class="note-chip">{{ $note }}</span>
                        @endforeach
                    @endif
                </div>

                <dl class="glass-meta">
                    <div data-meta-row="longevity">
                        <dt>Longevity</dt>
                        <dd id="overlay-longevity">{{ $p['longevity'] ?? '—' }}</dd>
                    </div>
                    <div data-meta-row="audience">
                        <dt>Designed for</dt>
                        <dd id="overlay-audience">{{ $p['audience'] ?? '—' }}</dd>
                    </div>
                    <div class="glass-meta__wide" data-meta-row="bestfor">
                        <dt>Best for</dt>
                        <dd id="overlay-bestfor">{{ $p ? implode(' · ', $p['bestFor']) : '—' }}</dd>
                    </div>
                </dl>

                <form id="overlay-form" class="glass-form" method="POST" action="{{ route('cart.store') }}" data-add-form>
                    @csrf
                    <input type="hidden" id="overlay-variant" value="{{ $p['variantId'] ?? '' }}">
                    <input type="hidden" name="quantity" id="overlay-quantity-input" value="1">
                    <input type="hidden" name="buy_now" id="overlay-buy-now" value="0">

                    <div class="glass-variant-picker" id="overlay-variant-picker" @if (count($overlayVariants) < 2) hidden @endif>
                        <label for="overlay-variant-select">Size / option</label>
                        <select id="overlay-variant-select" name="variant_id" aria-describedby="overlay-stock" @disabled($overlayVariants === [])>
                            @foreach ($overlayVariants as $option)
                                @php($optionAvailable = ($option['stockStatus'] ?? null) === 'in_stock' && (int) ($option['maxQuantity'] ?? 0) > 0)
                                <option
                                    value="{{ $option['id'] }}"
                                    @selected((int) $option['id'] === (int) ($p['variantId'] ?? 0))
                                    @disabled(! $optionAvailable)
                                >
                                    {{ $option['label'] }}{{ $option['volumeMl'] ? ' · '.$option['volumeMl'].' ml' : '' }} — {{ $option['priceFormatted'] }}{{ $optionAvailable ? '' : ' · Unavailable' }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="glass-commerce">
                        <div>
                            <p class="glass-price" id="overlay-price">{{ $p['priceFormatted'] ?? '' }}</p>
                            <p class="glass-variant" id="overlay-variant-label">{{ $p['variantLabel'] ?? '' }}</p>
                        </div>
                        <div class="qty" data-qty-control>
                            <button type="button" data-qty-dec aria-label="Decrease quantity" @disabled(! $overlayAvailable)>−</button>
                            <input id="overlay-qty" type="number" min="1" max="{{ max(1, (int) ($p['maxQuantity'] ?? 0)) }}" value="1" inputmode="numeric" aria-label="Quantity" @disabled(! $overlayAvailable)>
                            <button type="button" data-qty-inc aria-label="Increase quantity" @disabled(! $overlayAvailable)>+</button>
                        </div>
                    </div>

                    <div class="glass-actions">
                        <button type="submit" class="btn-ruwah btn-ruwah--solid" @disabled(! $overlayAvailable)>
                            <svg width="17" height="17" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M5.5 8h13l-1 12h-11l-1-12z" stroke="currentColor" stroke-width="1.5" stroke-linejoin="round"/><path d="M9 8V6.5a3 3 0 016 0V8" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/></svg>
                            Add to cart
                        </button>
                        <button type="button" class="btn-ruwah btn-ruwah--outline" data-buy-now @disabled(! $overlayAvailable)>Buy now</button>
                    </div>

                    <p class="glass-stock {{ $overlayAvailable ? '' : 'is-unavailable' }}" id="overlay-stock">
                        {{ $overlayAvailable ? 'In stock' : ($p ? 'Currently unavailable' : '') }}
                    </p>
                    <p class="glass-note">Checkout is for order review — online payment is not yet configured.</p>
                </form>
            </div>
        </div>
    </div>
</div>
