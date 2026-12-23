@php($brand = config('ruwah.brand'))
<footer class="site-footer">
    <nav class="site-footer__links" aria-label="Footer">
        <a href="{{ route('connect') }}#shipping">Shipping &amp; Delivery</a>
        <span aria-hidden="true">·</span>
        <a href="{{ route('connect') }}#returns">Returns &amp; Exchange</a>
        <span aria-hidden="true">·</span>
        <a href="{{ route('connect') }}#faqs">FAQs</a>
        <span aria-hidden="true">·</span>
        <a href="{{ route('connect') }}">Contact</a>
        <span aria-hidden="true">·</span>
        <a class="footer-social" href="{{ $brand['instagram'] }}" target="_blank" rel="noopener noreferrer">Instagram</a>
        <span class="footer-social" aria-hidden="true">·</span>
        <a class="footer-whatsapp" href="{{ $brand['whatsapp_url'] }}" target="_blank" rel="noopener noreferrer">WhatsApp</a>
        <span class="footer-email" aria-hidden="true">·</span>
        <a class="footer-email" href="mailto:{{ $brand['email'] }}">Email</a>
    </nav>
    <p class="site-footer__closing">Presence, Refined. <span aria-hidden="true">|</span> &copy; 2026 RUWAH FRAGRANCES</p>
</footer>
