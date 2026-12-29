@php($policyMenu = config('policies.menu', []))
<footer class="site-footer">
    <div class="footer-policies" data-policies-wrapper>
        <button
            type="button"
            class="footer-policies__trigger"
            data-policies-toggle
            aria-expanded="false"
            aria-controls="policies-popup"
            aria-haspopup="true"
        >
            Terms and Policies
        </button>

        <div
            class="policies-popup"
            id="policies-popup"
            role="menu"
            aria-label="Terms and Policies"
            data-policies-popup
            hidden
        >
            @foreach ($policyMenu as $slug => $label)
                <a href="{{ route('policies.show', $slug) }}" class="policies-popup__item" role="menuitem">
                    {{ $label }}
                </a>
            @endforeach
        </div>
    </div>

    <p class="site-footer__closing">Presence, Refined. <span aria-hidden="true">|</span> &copy; 2026 RUWAH FRAGRANCES</p>
</footer>
