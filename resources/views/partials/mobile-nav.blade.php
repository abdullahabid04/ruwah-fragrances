<div class="drawer-layer" id="mobile-nav" data-nav-drawer hidden>
    <div class="drawer-scrim" data-nav-close></div>
    <aside class="drawer-panel drawer-panel--nav" role="dialog" aria-modal="true" aria-labelledby="mobile-nav-title" tabindex="-1" data-drawer-panel>
        <header class="drawer-panel__header">
            <div>
                <p class="eyebrow">RUWAH Fragrances</p>
                <h2 id="mobile-nav-title">Menu</h2>
            </div>
            <button type="button" class="icon-button glass-close" data-nav-close aria-label="Close menu">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M5 5l14 14M19 5L5 19" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/></svg>
            </button>
        </header>

        <nav class="mobile-nav__links" aria-label="Mobile navigation">
            <a href="{{ route('showroom') }}">Home</a>
            <a href="{{ route('collections.index') }}">Collections</a>
            <p class="mobile-nav__label">Series</p>
            @foreach ($navCollections as $collection)
                <a href="{{ route('collection.show', $collection['slug']) }}" data-collection-link="{{ $collection['slug'] }}">{{ $collection['label'] }}</a>
            @endforeach
            <span class="mobile-nav__divider" aria-hidden="true"></span>
            <a href="{{ route('world') }}">World of RUWAH</a>
            <a href="{{ route('editorial.index') }}">Editorial</a>
            <a href="{{ route('connect') }}">Connect</a>
        </nav>

        @php($brand = config('ruwah.brand'))
        <div class="mobile-nav__contact">
            <a href="mailto:{{ $brand['email'] }}">{{ $brand['email'] }}</a>
            <a href="{{ $brand['whatsapp_url'] }}" target="_blank" rel="noopener noreferrer">WhatsApp {{ $brand['whatsapp'] }}</a>
        </div>
    </aside>
</div>
