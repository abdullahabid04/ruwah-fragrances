<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="theme-color" content="#0b0705">

    <title>{{ $meta['title'] ?? 'RUWAH Fragrances — Presence Redefined' }}</title>
    <meta name="description" content="{{ $meta['description'] ?? 'One illuminated shelf. Discover the RUWAH fragrance collections.' }}">
    <link rel="canonical" href="{{ $meta['canonical'] ?? url()->current() }}">
    <meta name="robots" content="{{ $meta['robots'] ?? 'index,follow' }}">

    <meta property="og:type" content="{{ $meta['type'] ?? 'website' }}">
    <meta property="og:site_name" content="RUWAH Fragrances">
    <meta property="og:title" content="{{ $meta['title'] ?? 'RUWAH Fragrances' }}">
    <meta property="og:description" content="{{ $meta['description'] ?? 'Presence, redefined.' }}">
    <meta property="og:url" content="{{ $meta['canonical'] ?? url()->current() }}">
    @if (! empty($meta['image']))
        <meta property="og:image" content="{{ $meta['image'] }}">
        <meta name="twitter:image" content="{{ $meta['image'] }}">
    @endif
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="{{ $meta['title'] ?? 'RUWAH Fragrances' }}">
    <meta name="twitter:description" content="{{ $meta['description'] ?? 'Presence, redefined.' }}">

    <link rel="icon" type="image/svg+xml" href="{{ asset('images/brand/ruwah-logo.svg') }}">

    @vite(['resources/css/app.scss', 'resources/js/app.js'])
    @stack('head')
</head>
<body class="@yield('body_class', 'ruwah-page')" data-page="@yield('page', 'page')">
    <a class="skip-link" href="#main-content">Skip to content</a>

    @include('partials.header')

    @yield('content')

    @include('partials.footer')

    @include('partials.mobile-nav')
    @include('partials.cart-drawer')

    <div class="ruwah-toast" id="ruwah-toast" role="status" aria-live="polite" hidden>
        <span data-toast-message></span>
    </div>

    <script type="application/json" id="ruwah-config">
        {!! json_encode([
            'routes' => [
                'cart' => route('cart.index'),
                'cartStore' => route('cart.store'),
                'cartUpdate' => url('/cart'),
                'checkout' => route('checkout'),
                'showroom' => route('showroom'),
            ],
        ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT) !!}
    </script>

    @stack('scripts')
</body>
</html>
