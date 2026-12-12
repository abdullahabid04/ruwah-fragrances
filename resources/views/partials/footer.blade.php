@php($brand = config('ruwah.brand'))
<footer class="site-footer">
    <p class="site-footer__copy">&copy; {{ date('Y') }} RUWAH Fragrances</p>
    <p class="site-footer__motto">Presence Redefined</p>
    <nav class="site-footer__links" aria-label="Footer">
        <a href="{{ route('world') }}">The World of Ruwah</a>
        <span aria-hidden="true">·</span>
        <a href="{{ route('connect') }}">Connect</a>
        <span aria-hidden="true">·</span>
        <a class="footer-whatsapp" href="{{ $brand['whatsapp_url'] }}" target="_blank" rel="noopener noreferrer">WhatsApp</a>
        <span class="footer-email" aria-hidden="true">·</span>
        <a class="footer-email" href="mailto:{{ $brand['email'] }}">{{ $brand['email'] }}</a>
    </nav>
</footer>
