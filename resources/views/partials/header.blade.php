@php
    $cartCount = $globalCart['count'] ?? 0;
    $current = request()->routeIs('showroom')
        ? 'home'
        : (request()->routeIs('collections.*', 'collection.show')
            ? 'collections'
            : (request()->routeIs('world')
                ? 'world'
                : (request()->routeIs('editorial.*')
                    ? 'editorial'
                    : (request()->routeIs('connect') ? 'connect' : null))));
@endphp
<header class="site-header" data-site-header>
    <div class="site-header__inner">
        <a href="{{ route('showroom') }}" class="brand" aria-label="RUWAH Fragrances — home">
            <img src="{{ asset('images/brand/ruwah-logo.svg') }}" alt="RUWAH Fragrances" width="1967" height="503">
        </a>

        <nav class="primary-nav" aria-label="Primary navigation">
            <a href="{{ route('showroom') }}" class="primary-nav__link {{ $current === 'home' ? 'is-current' : '' }}" @if($current === 'home') aria-current="page" @endif>Home</a>
            <a href="{{ route('collections.index') }}" class="primary-nav__link {{ $current === 'collections' ? 'is-current' : '' }}" @if($current === 'collections') aria-current="page" @endif>Collections</a>
            <a href="{{ route('world') }}" class="primary-nav__link {{ $current === 'world' ? 'is-current' : '' }}" @if($current === 'world') aria-current="page" @endif>World of RUWAH</a>
            <a href="{{ route('editorial.index') }}" class="primary-nav__link {{ $current === 'editorial' ? 'is-current' : '' }}" @if($current === 'editorial') aria-current="page" @endif>Editorial</a>
            <a href="{{ route('connect') }}" class="primary-nav__link {{ $current === 'connect' ? 'is-current' : '' }}" @if($current === 'connect') aria-current="page" @endif>Connect</a>
        </nav>

        <div class="header-actions">
            <button type="button" class="icon-button" data-search-open aria-label="Search fragrances" aria-haspopup="dialog">
                <svg width="19" height="19" viewBox="0 0 24 24" fill="none" aria-hidden="true"><circle cx="11" cy="11" r="7" stroke="currentColor" stroke-width="1.6"/><path d="M16.5 16.5L21 21" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"/></svg>
            </button>

            <button type="button" class="icon-button icon-button--bag" data-cart-open aria-label="Open cart, {{ $cartCount }} {{ Str::plural('item', $cartCount) }}" aria-haspopup="dialog">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M5.5 8h13l-1 12h-11l-1-12z" stroke="currentColor" stroke-width="1.5" stroke-linejoin="round"/><path d="M9 8V6.5a3 3 0 016 0V8" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/></svg>
                <span class="cart-count" data-cart-count @if($cartCount === 0) hidden @endif>{{ $cartCount }}</span>
            </button>

            <button type="button" class="icon-button nav-toggle" data-nav-open aria-label="Open menu" aria-expanded="false" aria-controls="mobile-nav" aria-haspopup="dialog">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M3 6h18M3 12h18M3 18h18" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"/></svg>
            </button>
        </div>
    </div>
</header>
