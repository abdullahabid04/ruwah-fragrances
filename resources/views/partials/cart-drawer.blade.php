@php($cart = $globalCart)
<div class="drawer-layer" id="cart-drawer" data-cart-drawer hidden>
    <div class="drawer-scrim" data-cart-close></div>
    <aside class="drawer-panel drawer-panel--cart" role="dialog" aria-modal="true" aria-labelledby="cart-drawer-title" tabindex="-1" data-drawer-panel>
        <header class="drawer-panel__header">
            <div>
                <p class="eyebrow">Your selection</p>
                <h2 id="cart-drawer-title">My Cart <span class="drawer-count" data-cart-drawer-count>{{ $cart['count'] }}</span></h2>
            </div>
            <button type="button" class="icon-button glass-close" data-cart-close aria-label="Close cart">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M5 5l14 14M19 5L5 19" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/></svg>
            </button>
        </header>

        <div class="drawer-panel__body" data-cart-body>
            @if ($cart['items'] === [])
                <div class="cart-empty">
                    <span class="cart-empty__mark" aria-hidden="true">R</span>
                    <p>Your cart is waiting.</p>
                    <button type="button" class="btn-ruwah btn-ruwah--outline" data-cart-close>Explore the shelf</button>
                </div>
            @else
                <ul class="cart-lines">
                    @foreach ($cart['items'] as $item)
                        <li class="cart-line" data-cart-line="{{ $item['variant_id'] }}">
                            @if ($item['image'])
                                <span class="cart-line__thumb">
                                    <img src="{{ asset($item['image']) }}" alt="{{ $item['image_alt'] }}" width="72" height="72" loading="lazy">
                                </span>
                            @endif
                            <div class="cart-line__info">
                                <p class="cart-line__name">{{ $item['name'] }}</p>
                                <p class="cart-line__meta">{{ $item['collection'] }} · {{ $item['variant_label'] }}</p>
                                <p class="cart-line__price">{{ $item['unit_price_formatted'] }}</p>
                            </div>
                            <div class="cart-line__controls">
                                <div class="qty qty--small">
                                    <button type="button" data-cart-dec="{{ $item['variant_id'] }}" aria-label="Decrease quantity for {{ $item['name'] }}">−</button>
                                    <span>{{ $item['quantity'] }}</span>
                                    <button type="button" data-cart-inc="{{ $item['variant_id'] }}" aria-label="Increase quantity for {{ $item['name'] }}">+</button>
                                </div>
                                <button type="button" class="cart-line__remove" data-cart-remove="{{ $item['variant_id'] }}">Remove</button>
                            </div>
                        </li>
                    @endforeach
                </ul>
            @endif
        </div>

        <footer class="drawer-panel__footer">
            <div class="cart-total">
                <span>Subtotal</span>
                <strong data-cart-subtotal>{{ $cart['subtotal_formatted'] }}</strong>
            </div>
            <p class="drawer-note">Shipping and payment are confirmed by our team after your order is reviewed.</p>
            <a href="{{ route('checkout') }}" class="btn-ruwah btn-ruwah--solid btn-block" data-cart-checkout @if ($cart['items'] === []) aria-disabled="true" tabindex="-1" @endif>Proceed to checkout</a>
        </footer>
    </aside>
</div>
