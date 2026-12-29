import axios from 'axios';

const qs = (selector, root = document) => root.querySelector(selector);
const qsa = (selector, root = document) => Array.from(root.querySelectorAll(selector));

const config = {
    routes: {
        cart: '/cart',
        cartStore: '/cart',
        cartUpdate: '/cart',
        checkout: '/checkout',
        showroom: '/',
    },
    products: new Map(),
    shelves: [],
    cart: null,
    overlayOpen: false,
    overlayProductId: null,
    overlayHistoryPushed: false,
    overlayDeepLinked: false,
    activeLayer: null,
};

const hideTimers = new WeakMap();
let toastTimer = null;
let toastHideTimer = null;
let imageSwapToken = 0;

/* ------------------------------------------------------------------ Helpers */

function parseJson(id) {
    const element = document.getElementById(id);

    if (!element) {
        return null;
    }

    try {
        return JSON.parse(element.textContent || 'null');
    } catch {
        return null;
    }
}

function assetUrl(path) {
    if (!path) {
        return '';
    }

    if (/^(https?:)?\/\//.test(path) || path.startsWith('data:')) {
        return path;
    }

    return path.startsWith('/') ? path : `/${path}`;
}

function normalize(value) {
    return (value || '')
        .toString()
        .toLowerCase()
        .normalize('NFD')
        .replace(/[\u0300-\u036f]/g, '')
        .trim();
}

function prefersReducedMotion() {
    return window.matchMedia('(prefers-reduced-motion: reduce)').matches;
}

function closest(event, selector) {
    return event.target instanceof Element ? event.target.closest(selector) : null;
}

function element(tag, className, text) {
    const node = document.createElement(tag);

    if (className) {
        node.className = className;
    }

    if (text !== undefined) {
        node.textContent = text;
    }

    return node;
}

function getFocusable(panel) {
    return qsa(
        'a[href], button:not([disabled]), input:not([disabled]), select:not([disabled]), textarea:not([disabled]), [tabindex]:not([tabindex="-1"])',
        panel,
    ).filter((node) => {
        return !node.hidden && node.getClientRects().length > 0 && node.getAttribute('aria-hidden') !== 'true';
    });
}

/* ------------------------------------------------------------------ Layers */

function revealLayer(node) {
    if (!node) {
        return;
    }

    const timer = hideTimers.get(node);

    if (timer) {
        window.clearTimeout(timer);
    }

    node.hidden = false;
    window.requestAnimationFrame(() => node.classList.add('is-open'));
}

function concealLayer(node) {
    if (!node) {
        return;
    }

    node.classList.remove('is-open');
    const timer = window.setTimeout(() => {
        if (!node.classList.contains('is-open')) {
            node.hidden = true;
        }
    }, prefersReducedMotion() ? 10 : 340);

    hideTimers.set(node, timer);
}

function setLayer(name, panel, close, returnFocus) {
    const previous = config.activeLayer;
    config.activeLayer = null;

    if (previous && previous.name !== name) {
        previous.close({ restoreFocus: false });
    }

    config.activeLayer = {
        name,
        panel,
        close,
        returnFocus,
        productId: null,
    };
}

function releaseLayer(name, restoreFocus = true) {
    const layer = config.activeLayer;

    if (!layer || layer.name !== name) {
        return;
    }

    config.activeLayer = null;

    if (restoreFocus && layer.returnFocus && document.contains(layer.returnFocus)) {
        try {
            layer.returnFocus.focus({ preventScroll: true });
        } catch {
            /* The trigger may have been removed from the document. */
        }
    }
}

/* ------------------------------------------------------------------ Toast */

function showToast(message) {
    const toast = qs('#ruwah-toast');
    const output = qs('[data-toast-message]', toast || document);

    if (!toast || !output || !message) {
        return;
    }

    output.textContent = message;
    toast.hidden = false;
    window.requestAnimationFrame(() => toast.classList.add('is-visible'));

    window.clearTimeout(toastHideTimer);
    window.clearTimeout(toastTimer);
    toastTimer = window.setTimeout(() => {
        toast.classList.remove('is-visible');
        toastHideTimer = window.setTimeout(() => {
            toast.hidden = true;
        }, 260);
    }, 3000);
}

function showApiError(error) {
    const errors = error?.response?.data?.errors;
    let message = '';

    if (errors && typeof errors === 'object') {
        const first = Object.values(errors)[0];
        message = Array.isArray(first) ? first[0] : first;
    }

    if (!message) {
        message = error?.response?.data?.message;
    }

    if (error?.response?.status === 419) {
        message = 'Your session expired. Please refresh the page and try again.';
    }

    showToast(message || 'Something went wrong. Please try again.');
}

/* ------------------------------------------------------------------ Dropdown */

function closeDropdowns() {
    qsa('[data-dropdown]').forEach((dropdown) => {
        dropdown.classList.remove('is-open');
        const toggle = qs('[data-dropdown-toggle]', dropdown);
        const menu = qs('[data-dropdown-menu]', dropdown);

        if (toggle) {
            toggle.setAttribute('aria-expanded', 'false');
        }

        if (menu) {
            menu.hidden = true;
        }
    });
}

function toggleDropdown(toggle) {
    const dropdown = toggle.closest('[data-dropdown]');
    const menu = qs('[data-dropdown-menu]', dropdown);
    const isOpen = toggle.getAttribute('aria-expanded') === 'true';

    closeDropdowns();

    if (isOpen || !dropdown || !menu) {
        return;
    }

    dropdown.classList.add('is-open');
    toggle.setAttribute('aria-expanded', 'true');
    menu.hidden = false;
}

/* ------------------------------------------------------------------ Cart */

function checkoutLink() {
    return qs('[data-cart-checkout]');
}

function applyCart(cart, focusSelector) {
    if (!cart) {
        return;
    }

    config.cart = cart;
    const count = Number(cart.count) || 0;

    qsa('[data-cart-count]').forEach((node) => {
        node.textContent = String(count);
        node.hidden = count === 0;
    });

    qsa('[data-cart-open]').forEach((node) => {
        node.setAttribute('aria-label', `Open cart, ${count} ${count === 1 ? 'item' : 'items'}`);
    });

    qsa('[data-cart-drawer-count]').forEach((node) => {
        node.textContent = String(count);
    });

    qsa('[data-cart-subtotal]').forEach((node) => {
        node.textContent = cart.subtotal_formatted || '';
    });

    const link = checkoutLink();

    if (link) {
        if (cart.items.length === 0) {
            link.setAttribute('aria-disabled', 'true');
            link.setAttribute('tabindex', '-1');
        } else {
            link.removeAttribute('aria-disabled');
            link.removeAttribute('tabindex');
        }
    }

    renderCartBody(cart);

    if (focusSelector) {
        const target = qs(focusSelector);

        if (target) {
            target.focus({ preventScroll: true });
        }
    }
}

function renderCartBody(cart) {
    const body = qs('[data-cart-body]');

    if (!body) {
        return;
    }

    body.textContent = '';

    if (!cart.items || cart.items.length === 0) {
        const empty = element('div', 'cart-empty');
        const mark = element('span', 'cart-empty__mark');
        mark.setAttribute('aria-hidden', 'true');
        mark.textContent = 'R';
        const copy = element('p', '', 'Your cart is waiting.');
        const browse = element('button', 'btn-ruwah btn-ruwah--outline', 'Explore the shelf');
        browse.type = 'button';
        browse.setAttribute('data-cart-close', '');
        empty.append(mark, copy, browse);
        body.append(empty);
        return;
    }

    const list = element('ul', 'cart-lines');

    cart.items.forEach((item) => {
        const line = element('li', 'cart-line');
        line.dataset.cartLine = String(item.variant_id);

        if (item.image) {
            const image = document.createElement('img');
            image.src = assetUrl(item.image);
            image.alt = item.image_alt || item.name;
            image.width = 72;
            image.height = 72;
            image.loading = 'lazy';
            line.append(image);
        }

        const info = element('div', 'cart-line__info');
        info.append(element('p', 'cart-line__name', item.name));

        const meta = [item.collection, item.variant_label].filter(Boolean).join(' · ');
        info.append(element('p', 'cart-line__meta', meta));
        info.append(element('p', 'cart-line__price', item.unit_price_formatted));
        line.append(info);

        const controls = element('div', 'cart-line__controls');
        const quantity = element('div', 'qty qty--small');
        const decrease = element('button', '', '−');
        decrease.type = 'button';
        decrease.setAttribute('data-cart-dec', String(item.variant_id));
        decrease.setAttribute('aria-label', `Decrease quantity for ${item.name}`);
        const value = element('span', '', String(item.quantity));
        const increase = element('button', '', '+');
        increase.type = 'button';
        increase.setAttribute('data-cart-inc', String(item.variant_id));
        increase.setAttribute('aria-label', `Increase quantity for ${item.name}`);
        quantity.append(decrease, value, increase);

        const remove = element('button', 'cart-line__remove', 'Remove');
        remove.type = 'button';
        remove.setAttribute('data-cart-remove', String(item.variant_id));

        controls.append(quantity, remove);
        line.append(controls);
        list.append(line);
    });

    body.append(list);
}

function currentCartQuantity(variantId) {
    const item = config.cart?.items?.find((entry) => String(entry.variant_id) === String(variantId));

    if (item) {
        return item.quantity;
    }

    const line = qs(`[data-cart-line="${variantId}"]`);
    const value = line ? qs('.qty span', line) : null;
    const parsed = Number.parseInt(value?.textContent || '1', 10);

    return Number.isFinite(parsed) ? parsed : 1;
}

function maximumCartQuantity(variantId) {
    const item = config.cart?.items?.find((entry) => String(entry.variant_id) === String(variantId));

    return item?.max_quantity ?? 10;
}

function refreshCart() {
    if (!config.routes.cart) {
        return;
    }

    axios
        .get(config.routes.cart)
        .then((response) => applyCart(response.data))
        .catch(() => {
            /* The server-rendered drawer is still usable. */
        });
}

async function changeCartQuantity(variantId, delta) {
    const current = currentCartQuantity(variantId);
    const maximum = maximumCartQuantity(variantId);
    const next = Math.min(Math.max(current + delta, 0), maximum);

    if (next === current) {
        if (delta > 0) {
            showToast(`Only ${maximum} of this item can be added.`);
        }

        return;
    }

    if (next === 0) {
        await removeCartLine(variantId);
        return;
    }

    const line = qs(`[data-cart-line="${variantId}"]`);
    line?.querySelectorAll('button').forEach((button) => {
        button.disabled = true;
    });

    try {
        const response = await axios.patch(`${config.routes.cartUpdate}/${variantId}`, {
            quantity: next,
        });

        applyCart(response.data.cart, `[data-cart-inc="${variantId}"]`);

        if (document.body.dataset.page === 'checkout') {
            window.location.reload();
        }
    } catch (error) {
        showApiError(error);
        line?.querySelectorAll('button').forEach((button) => {
            button.disabled = false;
        });
    }
}

async function removeCartLine(variantId) {
    try {
        const response = await axios.delete(`${config.routes.cartUpdate}/${variantId}`);
        applyCart(response.data.cart);

        if (response.data.cart?.items?.length === 0) {
            qs('[data-cart-close]')?.focus({ preventScroll: true });
        }

        if (document.body.dataset.page === 'checkout') {
            window.location.reload();
        }
    } catch (error) {
        showApiError(error);
    }
}

/* ------------------------------------------------------------------ Drawers */

function openCart() {
    const drawer = qs('#cart-drawer');

    if (!drawer) {
        return;
    }

    closeProduct({ restoreFocus: false });
    closeNav({ restoreFocus: false });
    closeSearch({ restoreFocus: false });

    const returnFocus = document.activeElement;
    const panel = qs('[data-drawer-panel]', drawer);

    revealLayer(drawer);
    document.body.classList.add('is-drawer-open');
    setLayer('cart', panel, () => closeCart(), returnFocus);
    panel?.focus({ preventScroll: true });
    refreshCart();
}

function closeCart({ restoreFocus = true } = {}) {
    const drawer = qs('#cart-drawer');

    if (!drawer) {
        releaseLayer('cart', restoreFocus);
        return;
    }

    concealLayer(drawer);

    if (config.activeLayer?.name === 'cart') {
        document.body.classList.remove('is-drawer-open');
    }

    releaseLayer('cart', restoreFocus);
}

function openNav() {
    const drawer = qs('#mobile-nav');

    if (!drawer) {
        return;
    }

    closeProduct({ restoreFocus: false });
    closeCart({ restoreFocus: false });
    closeSearch({ restoreFocus: false });

    const returnFocus = document.activeElement;
    const panel = qs('[data-drawer-panel]', drawer);
    const toggle = qs('[data-nav-open]');

    revealLayer(drawer);
    document.body.classList.add('is-drawer-open');
    toggle?.setAttribute('aria-expanded', 'true');
    setLayer('nav', panel, () => closeNav(), returnFocus);
    panel?.focus({ preventScroll: true });
}

function closeNav({ restoreFocus = true } = {}) {
    const drawer = qs('#mobile-nav');

    if (!drawer) {
        releaseLayer('nav', restoreFocus);
        return;
    }

    concealLayer(drawer);
    qs('[data-nav-open]')?.setAttribute('aria-expanded', 'false');

    if (config.activeLayer?.name === 'nav') {
        document.body.classList.remove('is-drawer-open');
    }

    releaseLayer('nav', restoreFocus);
}

/* ------------------------------------------------------------------ Search */

function filterSearch() {
    const input = qs('[data-search-input]');

    if (!input) {
        return;
    }

    const terms = normalize(input.value).split(/\s+/).filter(Boolean);
    let matches = 0;

    qsa('[data-search-item]').forEach((item) => {
        const haystack = normalize(item.dataset.searchText || '');
        const isMatch = terms.every((term) => haystack.includes(term));
        item.hidden = !isMatch;

        if (isMatch) {
            matches += 1;
        }
    });

    const empty = qs('[data-search-empty]');

    if (empty) {
        empty.hidden = matches > 0 || terms.length === 0;
    }
}

function openSearch() {
    const panel = qs('#search-panel');

    if (!panel) {
        window.location.assign(config.routes.showroom || '/');
        return;
    }

    closeProduct({ restoreFocus: false });
    closeCart({ restoreFocus: false });
    closeNav({ restoreFocus: false });

    const returnFocus = document.activeElement;
    const dialog = qs('[data-search-dialog]', panel);

    revealLayer(panel);
    document.body.classList.add('is-drawer-open');
    qs('[data-search-open]')?.setAttribute('aria-expanded', 'true');
    setLayer('search', dialog, () => closeSearch(), returnFocus);
    filterSearch();
    window.setTimeout(() => qs('[data-search-input]')?.focus({ preventScroll: true }), prefersReducedMotion() ? 0 : 90);
}

function closeSearch({ restoreFocus = true } = {}) {
    const panel = qs('#search-panel');

    if (!panel) {
        releaseLayer('search', restoreFocus);
        return;
    }

    concealLayer(panel);
    qs('[data-search-open]')?.setAttribute('aria-expanded', 'false');

    if (config.activeLayer?.name === 'search') {
        document.body.classList.remove('is-drawer-open');
    }

    releaseLayer('search', restoreFocus);
}

/* ------------------------------------------------------------------ Product overlay */

function setText(selector, value) {
    const node = qs(selector);

    if (node) {
        node.textContent = value ?? '';
    }
}

function setMetaRow(key, value) {
    const row = qs(`[data-meta-row="${key}"]`);

    if (!row) {
        return;
    }

    const hasValue = Boolean(value && String(value).trim());
    row.hidden = !hasValue;

    if (hasValue) {
        const output = qs('dd', row);

        if (output) {
            output.textContent = value;
        }
    }
}

function setMainImage(image, immediate = false) {
    const main = qs('[data-overlay-image]');

    if (!main) {
        return;
    }

    imageSwapToken += 1;
    const token = imageSwapToken;

    const apply = () => {
        if (token !== imageSwapToken) {
            return;
        }

        if (!image?.full) {
            main.hidden = true;
            main.removeAttribute('src');
            main.removeAttribute('srcset');
            return;
        }

        const full = assetUrl(image.full);
        const small = image.small ? assetUrl(image.small) : '';
        main.hidden = false;
        main.src = full;
        main.srcset = small ? `${small} 480w, ${full} 1000w` : '';
        main.alt = image.alt || '';
        main.classList.remove('is-swapping');
    };

    if (immediate || prefersReducedMotion()) {
        apply();
        return;
    }

    main.classList.add('is-swapping');
    window.setTimeout(apply, 140);
}

function renderGallery(product) {
    const thumbs = qs('[data-overlay-thumbs]');

    if (!thumbs) {
        return;
    }

    thumbs.textContent = '';
    const gallery = Array.isArray(product.gallery) ? product.gallery : [];
    thumbs.hidden = gallery.length < 2;

    gallery.forEach((image, index) => {
        const button = element('button', `glass-thumb${index === 0 ? ' is-active' : ''}`);
        button.type = 'button';
        button.setAttribute('data-overlay-thumb', '');
        button.setAttribute('aria-label', `View ${image.alt || product.name}`);
        button.setAttribute('aria-pressed', index === 0 ? 'true' : 'false');

        const thumbnail = document.createElement('img');
        thumbnail.src = assetUrl(image.small || image.full);
        thumbnail.alt = '';
        thumbnail.width = 72;
        thumbnail.height = 72;
        thumbnail.loading = 'lazy';
        button.append(thumbnail);

        button.addEventListener('click', () => {
            qsa('[data-overlay-thumb]', thumbs).forEach((other) => {
                other.classList.toggle('is-active', other === button);
                other.setAttribute('aria-pressed', other === button ? 'true' : 'false');
            });

            setMainImage(image);
        });

        thumbs.append(button);
    });
}

function updateQtyLimits(variant) {
    const maximum = Math.max(0, Number(variant?.maxQuantity) || 0);
    const input = qs('#overlay-qty');
    const hidden = qs('#overlay-quantity-input');

    if (input) {
        input.max = String(Math.max(1, maximum));
        input.value = '1';
    }

    if (hidden) {
        hidden.value = '1';
    }
}

function renderVariantOptions(product) {
    const picker = qs('#overlay-variant-picker');
    const select = qs('#overlay-variant-select');
    const variants = Array.isArray(product.variants) ? product.variants : [];

    if (!select) {
        return;
    }

    select.replaceChildren();

    variants.forEach((variant) => {
        const available = variant.stockStatus === 'in_stock' && Number(variant.maxQuantity) > 0;
        const option = document.createElement('option');
        const volume = variant.volumeMl ? ` · ${variant.volumeMl} ml` : '';

        option.value = String(variant.id);
        option.textContent = `${variant.label || 'Standard'}${volume} — ${variant.priceFormatted}${available ? '' : ' · Unavailable'}`;
        option.disabled = !available;
        select.append(option);
    });

    const preferred = variants.find(
        (variant) => String(variant.id) === String(product.variantId)
            && variant.stockStatus === 'in_stock'
            && Number(variant.maxQuantity) > 0,
    );
    const selected = preferred ?? variants.find(
        (variant) => variant.stockStatus === 'in_stock' && Number(variant.maxQuantity) > 0,
    ) ?? variants[0];

    if (selected) {
        select.value = String(selected.id);
    }

    select.disabled = variants.length === 0;

    if (picker) {
        picker.hidden = variants.length < 2;
    }
}

function syncOverlayVariant(product) {
    const variants = Array.isArray(product.variants) ? product.variants : [];
    const select = qs('#overlay-variant-select');
    const hidden = qs('#overlay-variant');
    const variant = variants.find((option) => String(option.id) === select?.value) ?? null;
    const available = Boolean(variant)
        && variant.stockStatus === 'in_stock'
        && Number(variant.maxQuantity) > 0;

    if (hidden) {
        hidden.value = variant ? String(variant.id) : '';
    }

    setText('#overlay-price', variant?.priceFormatted || '');
    setText('#overlay-variant-label', variant?.label || '');
    setText('#overlay-stock', available ? 'In stock' : 'Currently unavailable');
    qs('#overlay-stock')?.classList.toggle('is-unavailable', !available);
    updateQtyLimits(variant);

    const form = qs('#overlay-form');

    form?.querySelectorAll('button[type="submit"], [data-buy-now]').forEach((button) => {
        button.disabled = !available;
    });
    form?.querySelectorAll('[data-qty-control] button, #overlay-qty').forEach((control) => {
        control.disabled = !available;
    });
}

function populateOverlay(product) {
    setText('#overlay-collection', product.collection || '');
    setText('#overlay-title', product.name || '');
    setText('#overlay-tagline', product.tagline || '');
    setText('#overlay-description', product.description || '');

    const notes = qs('#overlay-notes');

    if (notes) {
        notes.textContent = '';

        (product.notes || []).forEach((note) => {
            notes.append(element('span', 'note-chip', note));
        });
    }

    setMetaRow('longevity', product.longevity);
    setMetaRow('audience', product.audience);
    setMetaRow('bestfor', Array.isArray(product.bestFor) && product.bestFor.length ? product.bestFor.join(' · ') : '');

    renderVariantOptions(product);
    syncOverlayVariant(product);
    renderGallery(product);
    setMainImage((product.gallery || [])[0] || null, true);

    const form = qs('#overlay-form');

    if (form) {
        form.dataset.productId = String(product.id);
    }

    renderOverlayReviews(product);
    setOverlayView('details', { focus: false });
}

let overlayReviewIndex = 0;
let overlayReviewItems = [];
let overlayWheelLocked = false;

function starGlyphs(rating) {
    const filled = Math.max(0, Math.min(5, Math.round(Number(rating) || 0)));
    return '★'.repeat(filled) + '☆'.repeat(5 - filled);
}

function setOverlayView(mode, { focus = true } = {}) {
    const detailsPane = qs('[data-overlay-view="details"]');
    const reviewsPane = qs('[data-overlay-view="reviews"]');
    const detailsScroller = qs('[data-overlay-details]');

    if (!detailsPane || !reviewsPane) {
        return;
    }

    const showReviews = mode === 'reviews';
    detailsPane.hidden = showReviews;
    reviewsPane.hidden = !showReviews;

    if (detailsScroller) {
        detailsScroller.scrollTop = 0;
    }

    if (focus) {
        const target = showReviews
            ? qs('[data-overlay-reviews-back]', reviewsPane)
            : qs('[data-overlay-reviews-open]', detailsPane);
        target?.focus({ preventScroll: true });
    }
}

function updateOverlayReviewStep() {
    const list = qs('[data-reviews-list]');
    const step = qs('[data-reviews-step]');
    const prev = qs('[data-reviews-prev]');
    const next = qs('[data-reviews-next]');
    const total = overlayReviewItems.length;

    if (step) {
        step.textContent = total ? `${overlayReviewIndex + 1} / ${total}` : '0 / 0';
    }
    if (prev) {
        prev.disabled = overlayReviewIndex <= 0;
    }
    if (next) {
        next.disabled = overlayReviewIndex >= total - 1;
    }

    if (list) {
        const cards = qsa('[data-review-card]', list);
        cards.forEach((card, idx) => {
            card.classList.toggle('is-active', idx === overlayReviewIndex);
        });
        const activeCard = cards[overlayReviewIndex];
        if (activeCard) {
            activeCard.scrollIntoView({
                behavior: prefersReducedMotion() ? 'auto' : 'smooth',
                block: 'nearest',
            });
        }
    }
}

function stepOverlayReview(delta) {
    if (!overlayReviewItems.length) {
        return;
    }
    const next = Math.min(Math.max(overlayReviewIndex + delta, 0), overlayReviewItems.length - 1);
    if (next !== overlayReviewIndex) {
        overlayReviewIndex = next;
        updateOverlayReviewStep();
    }
}

function renderOverlayReviews(product) {
    const summary = product.reviews || {};
    const items = Array.isArray(summary.items) ? summary.items : [];
    overlayReviewItems = items;
    overlayReviewIndex = 0;

    setText('[data-reviews-heading]', `What people say about ${product.name || 'this fragrance'}`);
    setText('[data-reviews-avg]', summary.average ? Number(summary.average).toFixed(1) : '—');
    setText('[data-reviews-stars]', starGlyphs(summary.average || 0));
    setText('[data-reviews-count]', `${summary.count || 0} ${(summary.count || 0) === 1 ? 'review' : 'reviews'}`);

    const badge = qs('[data-reviews-placeholder-badge]');
    if (badge) {
        badge.hidden = !summary.isPlaceholder;
    }

    const notice = qs('[data-reviews-notice]');
    if (notice) {
        notice.textContent = summary.notice || '';
        notice.hidden = !summary.notice;
    }

    const bars = qs('[data-reviews-bars]');
    if (bars) {
        bars.replaceChildren();
        (summary.distribution || []).forEach((row) => {
            const line = element('div', 'glass-reviews__bar-row');
            const label = element('span', 'glass-reviews__bar-label', `${row.stars}★`);
            const track = element('span', 'glass-reviews__bar-track');
            const fill = element('span', 'glass-reviews__bar-fill');
            fill.style.width = `${Math.max(0, Math.min(100, Number(row.percent) || 0))}%`;
            track.append(fill);
            const count = element('span', 'glass-reviews__bar-count', String(row.count ?? 0));
            line.append(label, track, count);
            bars.append(line);
        });
    }

    const list = qs('[data-reviews-list]');
    if (list) {
        list.replaceChildren();
        items.forEach((item, index) => {
            const card = element('article', `glass-review-card${index === 0 ? ' is-active' : ''}`);
            card.dataset.reviewCard = String(index);

            const head = element('div', 'glass-review-card__head');
            const stars = element('span', 'glass-review-card__stars', starGlyphs(item.rating));
            stars.setAttribute('aria-label', `${item.rating} out of 5 stars`);
            const date = element('span', 'glass-review-card__date', item.date || '');
            head.append(stars, date);

            const title = element('h4', 'glass-review-card__title', item.title || '');
            const body = element('p', 'glass-review-card__body', item.body || '');
            const author = element('p', 'glass-review-card__author', item.author || '');

            card.append(head, title, body, author);
            list.append(card);
        });
    }

    const form = qs('[data-review-form]');
    const toggle = qs('[data-review-form-toggle]');
    if (form) {
        form.hidden = true;
        form.reset();
        form.dataset.reviewsUrl = product.reviewsUrl || `/product/${product.slug}/reviews`;
        const err = qs('[data-review-form-error]', form);
        const ok = qs('[data-review-form-success]', form);
        if (err) err.hidden = true;
        if (ok) ok.hidden = true;
    }
    if (toggle) {
        toggle.setAttribute('aria-expanded', 'false');
    }

    updateOverlayReviewStep();
}

function openProduct(productId, { push = true, focus = true, returnFocus, deepLink = false } = {}) {
    const overlay = qs('#product-overlay');
    const product = config.products.get(String(productId));

    if (!overlay || !product) {
        return;
    }

    const panel = qs('[data-overlay-panel]', overlay);
    const wasOpen = config.overlayOpen;

    closeCart({ restoreFocus: false });
    closeNav({ restoreFocus: false });
    closeSearch({ restoreFocus: false });

    populateOverlay(product);

    if (!wasOpen) {
        revealLayer(overlay);
        document.body.classList.add('is-overlay-open');
        config.overlayOpen = true;
        setLayer('overlay', panel, () => closeProduct(), returnFocus || document.activeElement);
    } else if (config.activeLayer?.name === 'overlay') {
        config.activeLayer.productId = product.id;
    }

    config.overlayProductId = product.id;

    if (!wasOpen && push) {
        window.history.pushState({ ruwahOverlay: true, productId: product.id }, '', product.url);
        config.overlayHistoryPushed = true;
    } else if (wasOpen) {
        const hadPushedState = Boolean(window.history.state?.ruwahOverlay);
        window.history.replaceState(
            { ...(window.history.state || {}), ruwahOverlay: hadPushedState, productId: product.id },
            '',
            product.url,
        );
        config.overlayHistoryPushed = hadPushedState;
    }

    if (deepLink) {
        config.overlayDeepLinked = true;
    }

    if (focus) {
        panel?.focus({ preventScroll: true });
    }
}

function closeProduct({ restoreFocus = true, fromHistory = false } = {}) {
    const overlay = qs('#product-overlay');

    if (!config.overlayOpen) {
        releaseLayer('overlay', restoreFocus);
        return;
    }

    concealLayer(overlay);
    document.body.classList.remove('is-overlay-open');
    config.overlayOpen = false;
    config.overlayProductId = null;

    const wasPushed = config.overlayHistoryPushed;
    const wasDeepLinked = config.overlayDeepLinked;
    config.overlayHistoryPushed = false;
    config.overlayDeepLinked = false;

    releaseLayer('overlay', restoreFocus);

    if (fromHistory) {
        return;
    }

    if (wasPushed && window.history.state?.ruwahOverlay) {
        window.history.back();
    } else if (wasDeepLinked) {
        window.history.replaceState(null, '', config.routes.showroom || '/');
    }
}

/* ------------------------------------------------------------------ Shelves */

/* The carousel always shows exactly three cells: left (previous) / centre
   (active) / right (next). The window slides along the shelf; cell geometry
   is measured from the DOM. */
const SLIDE_VISIBLE = 3;

function shelfBounds(shelf) {
    const count = shelf.slots.length;

    // Every bottle can take the spotlight. At the two ends the window clamps
    // against the shelf edge instead of looping, and the arrow for the
    // unavailable direction is muted.
    return {
        count,
        minStep: 0,
        maxStep: Math.max(count - 1, 0),
    };
}

function shelfCellWidth(shelf) {
    const first = shelf.slots[0];

    if (first && first.offsetWidth > 0) {
        return first.offsetWidth;
    }

    return shelf.track ? shelf.track.clientWidth / SLIDE_VISIBLE : 0;
}

/**
 * Place the three-cell window so the active slot sits in the centre cell.
 * When three or more bottles exist the window is clamped at the boundaries so
 * it never shows empty space; with one or two bottles the single row is
 * centred instead, so the active bottle always occupies the middle cell.
 */
function applyShelfWindow(shelf) {
    const count = shelf.slots.length;
    const start = count >= SLIDE_VISIBLE
        ? Math.min(Math.max(shelf.activeIndex - 1, 0), count - SLIDE_VISIBLE)
        : Math.min(shelf.activeIndex - 1, 0);
    const cell = shelfCellWidth(shelf);

    if (shelf.track && cell > 0) {
        shelf.track.style.setProperty('--shelf-indent', `${-start * cell}px`);
    }

    shelf.slots.forEach((slot, slotIndex) => {
        const inWindow = slotIndex >= start && slotIndex < start + SLIDE_VISIBLE;

        slot.classList.toggle('is-off', !inWindow);
    });

    const { minStep, maxStep } = shelfBounds(shelf);
    const prev = qs('[data-shelf-prev]', shelf.el);
    const next = qs('[data-shelf-next]', shelf.el);

    if (prev) {
        prev.disabled = shelf.activeIndex <= minStep;
        prev.setAttribute('aria-disabled', prev.disabled ? 'true' : 'false');
    }

    if (next) {
        next.disabled = shelf.activeIndex >= maxStep;
        next.setAttribute('aria-disabled', next.disabled ? 'true' : 'false');
    }

    updatePlaque(shelf);
}

function shelfForElement(node) {
    return config.shelves.find((shelf) => shelf.el.contains(node));
}

function activeFilterLabel(shelf) {
    const button = qs(`[data-filter="${shelf.filter}"]`);
    return button?.querySelector('.filter-chip__label')?.textContent?.trim() || 'All Collections';
}

function activeSlotProduct(shelf) {
    const id = shelf.slots[shelf.activeIndex]?.querySelector('[data-bottle]')?.dataset.productId;
    return id ? config.products.get(String(id)) : null;
}

/**
 * The shelf carries no per-bottle text, so the active selection is named on a
 * single plaque directly above the shelf.
 */
function updatePlaque(shelf) {
    const metaName = qs('[data-meta-name]');
    const metaCollection = qs('[data-meta-collection]');
    const metaPrice = qs('[data-meta-price]');
    const metaNotes = qs('[data-meta-notes]');
    const metaAudience = qs('[data-meta-audience]');

    const product = activeSlotProduct(shelf);

    if (metaName) {
        metaName.textContent = product?.name || '';
    }
    if (metaCollection) {
        metaCollection.textContent = product?.collection || '';
        metaCollection.hidden = !product?.collection;
    }
    if (metaPrice) {
        metaPrice.textContent = product?.priceFormatted || '';
    }
    if (metaNotes) {
        const notes = Array.isArray(product?.notes) ? product.notes.slice(0, 4) : [];
        const hasNotes = notes.length > 0;
        metaNotes.textContent = hasNotes ? `Main Notes: ${notes.join(' · ')}` : '\u00A0';
        metaNotes.classList.toggle('is-empty', !hasNotes);
        metaNotes.setAttribute('aria-hidden', hasNotes ? 'false' : 'true');
        metaNotes.hidden = false;
    }
    if (metaAudience) {
        const audience = product?.audience || '';
        metaAudience.textContent = audience ? `For ${audience}` : '';
        metaAudience.hidden = !audience;
    }
}

function announceShelf(shelf) {
    const status = qs('[data-shelf-status]');

    if (!status) {
        return;
    }

    const label = activeFilterLabel(shelf);

    if (!shelf.slots.length) {
        status.textContent = `${label}: no creations available.`;
        return;
    }

    const product = activeSlotProduct(shelf);
    status.textContent = `${label}, ${shelf.activeIndex + 1} of ${shelf.slots.length}${product ? `: ${product.name}` : ''}`;
}

/**
 * Apply a collection filter in place. The shelf stays mounted; only the
 * matching bottles remain in the carousel. The active bottle is kept when it
 * belongs to the new filter, otherwise the shelf re-centres. The URL is left
 * untouched so overlay state can restore cleanly.
 */
function applyFilter(shelf, slug, { announce = true } = {}) {
    const previousProduct = shelf.slots[shelf.activeIndex]
        ?.querySelector('[data-bottle]')?.dataset.productId;

    shelf.filter = slug;
    shelf.slots = shelf.allSlots.filter(
        (slot) => slug === 'all' || slot.dataset.collection === slug,
    );

    shelf.allSlots.forEach((slot) => {
        slot.hidden = !shelf.slots.includes(slot);
    });

    shelf.slots.forEach((slot, index) => {
        slot.dataset.slotIndex = String(index);
    });

    qsa('[data-filter]').forEach((button) => {
        const active = button.dataset.filter === slug;
        button.classList.toggle('is-active', active);
        button.setAttribute('aria-pressed', active ? 'true' : 'false');
    });

    const empty = qs('[data-shelf-empty]', shelf.el);

    if (empty) {
        empty.hidden = shelf.slots.length > 0;
    }

    const centre = shelf.slots.length ? Math.floor((shelf.slots.length - 1) / 2) : 0;
    const preserved = previousProduct
        ? shelf.slots.findIndex(
            (slot) => slot.querySelector('[data-bottle]')?.dataset.productId === previousProduct,
        )
        : -1;

    shelf.el.classList.add('no-slide');
    setActiveSlot(shelf, preserved >= 0 ? preserved : centre, { announce: false, focus: false });
    requestAnimationFrame(() => {
        requestAnimationFrame(() => shelf.el.classList.remove('no-slide'));
    });

    if (announce) {
        announceShelf(shelf);
    }
}

function focusSlot(shelf, index) {
    const slot = shelf.slots[index];

    if (!slot) {
        return;
    }

    const link = slot.querySelector('[data-bottle]');

    if (link) {
        link.focus({ preventScroll: true });
        return;
    }

    shelf.el.setAttribute('tabindex', '-1');
    shelf.el.focus({ preventScroll: true });
}

function setActiveSlot(shelf, index, { announce = true, focus = false } = {}) {
    if (!shelf.slots.length) {
        return;
    }

    const next = Math.min(Math.max(index, 0), shelf.slots.length - 1);
    shelf.activeIndex = next;
    shelf.el.dataset.activeIndex = String(next);
    shelf.allSlots.forEach((slot) => slot.classList.remove('is-active'));
    shelf.slots[next]?.classList.add('is-active');
    shelf.track?.style.setProperty('--shelf-shift', '0px');
    applyShelfWindow(shelf);

    if (announce) {
        announceShelf(shelf);
    }

    if (focus) {
        focusSlot(shelf, next);
    }
}

/**
 * Move the carousel by exactly one position, clamped to the carousel range.
 * The first window position disables "previous"; the last disables "next".
 */
function changeActiveSlot(shelf, direction, options = {}) {
    const { minStep, maxStep } = shelfBounds(shelf);
    const next = Math.min(Math.max(shelf.activeIndex + direction, minStep), maxStep);

    if (next === shelf.activeIndex) {
        return;
    }

    setActiveSlot(shelf, next, options);
}

function initShelf(shelf, index) {
    shelf.index = index;
    shelf.track = qs('[data-shelf-track]', shelf.el);
    shelf.allSlots = qsa('[data-slot]', shelf.el);
    shelf.slots = shelf.allSlots;
    shelf.activeIndex = Number(shelf.el.dataset.activeIndex) || 0;
    shelf.filter = 'all';
    shelf.name = 'RUWAH shelf';

    // Apply the initial window without animating from the default position.
    shelf.el.classList.add('no-slide');
    setActiveSlot(shelf, shelf.activeIndex, { announce: false, focus: false });
    requestAnimationFrame(() => {
        requestAnimationFrame(() => shelf.el.classList.remove('no-slide'));
    });

    qs('[data-shelf-prev]', shelf.el)?.addEventListener('click', () => {
        changeActiveSlot(shelf, -1, { announce: true });
    });

    qs('[data-shelf-next]', shelf.el)?.addEventListener('click', () => {
        changeActiveSlot(shelf, 1, { announce: true });
    });

    shelf.el.addEventListener('focusin', (event) => {
        const slot = closest(event, '[data-slot]');

        if (slot && shelf.el.contains(slot)) {
            const slotIndex = Number(slot.dataset.slotIndex);

            if (slotIndex !== shelf.activeIndex) {
                setActiveSlot(shelf, slotIndex, { announce: true, focus: false });
            }
        }
    });

    shelf.el.addEventListener('keydown', (event) => {
        if (event.defaultPrevented || closest(event, 'input, textarea, select')) {
            return;
        }

        if (event.key === 'ArrowLeft') {
            event.preventDefault();
            changeActiveSlot(shelf, -1, { announce: true, focus: true });
        } else if (event.key === 'ArrowRight') {
            event.preventDefault();
            changeActiveSlot(shelf, 1, { announce: true, focus: true });
        } else if (event.key === 'Home') {
            event.preventDefault();
            setActiveSlot(shelf, shelfBounds(shelf).minStep, { announce: true, focus: true });
        } else if (event.key === 'End') {
            event.preventDefault();
            setActiveSlot(shelf, shelfBounds(shelf).maxStep, { announce: true, focus: true });
        }
    });

    if (!shelf.track) {
        return;
    }

    let pointerId = null;
    let startX = 0;
    let startY = 0;
    let lastX = 0;
    let dragging = false;
    let suppressClick = false;
    let wheelLock = 0;

    shelf.track.addEventListener('dragstart', (event) => event.preventDefault());

    shelf.track.addEventListener('pointerdown', (event) => {
        if (event.pointerType === 'mouse' && event.button !== 0) {
            return;
        }

        pointerId = event.pointerId;
        startX = event.clientX;
        startY = event.clientY;
        lastX = event.clientX;
        dragging = false;
        suppressClick = false;
    });

    shelf.track.addEventListener('pointermove', (event) => {
        if (pointerId === null || event.pointerId !== pointerId) {
            return;
        }

        lastX = event.clientX;
        const deltaX = event.clientX - startX;
        const deltaY = event.clientY - startY;

        if (!dragging && Math.abs(deltaX) > 8 && Math.abs(deltaX) > Math.abs(deltaY)) {
            dragging = true;
            shelf.el.classList.add('is-dragging');

            // Capture only once a real drag starts: capturing on pointerdown
            // would retarget the follow-up click to the track, so a plain tap
            // on a bottle would never reach the anchor.
            try {
                shelf.track.setPointerCapture(event.pointerId);
            } catch {
                /* Pointer capture is optional. */
            }
        }

        if (!dragging) {
            return;
        }

        event.preventDefault();
        const travel = shelfCellWidth(shelf) * 0.4;
        const shift = Math.max(-travel, Math.min(travel, deltaX * 0.16));
        shelf.track.style.setProperty('--shelf-shift', `${shift}px`);
    });

    const endDrag = (event) => {
        if (pointerId === null) {
            return;
        }

        const deltaX = (event.clientX ?? lastX) - startX;

        if (event.type === 'pointercancel') {
            // pointercancel never fires a follow-up click (e.g. the browser
            // takes over for touch scrolling), so the flag must not stay armed.
            suppressClick = false;
        } else if (dragging) {
            shelf.track.style.setProperty('--shelf-shift', '0px');

            if (Math.abs(deltaX) > Math.max(42, shelfCellWidth(shelf) * 0.3)) {
                changeActiveSlot(shelf, deltaX < 0 ? 1 : -1, { announce: true });
            }

            suppressClick = Math.abs(deltaX) > 8;
        } else if (Math.abs(deltaX) > 8) {
            suppressClick = true;
        }

        shelf.el.classList.remove('is-dragging');
        pointerId = null;
        dragging = false;

        try {
            shelf.track.releasePointerCapture(event.pointerId);
        } catch {
            /* The pointer may already be released. */
        }
    };

    shelf.track.addEventListener('pointerup', endDrag);
    shelf.track.addEventListener('pointercancel', endDrag);

    shelf.track.addEventListener(
        'click',
        (event) => {
            if (suppressClick) {
                event.preventDefault();
                event.stopPropagation();
                suppressClick = false;
            }
        },
        true,
    );

    shelf.track.addEventListener(
        'wheel',
        (event) => {
            const horizontal = Math.abs(event.deltaX) > Math.abs(event.deltaY) * 1.1;
            const shifted = event.shiftKey && !horizontal;

            if (!horizontal && !shifted) {
                return;
            }

            const delta = horizontal ? event.deltaX : event.deltaY;

            if (Math.abs(delta) < 6) {
                return;
            }

            event.preventDefault();
            const now = Date.now();

            if (now - wheelLock < 380) {
                return;
            }

            wheelLock = now;
            changeActiveSlot(shelf, delta > 0 ? 1 : -1, { announce: true });
        },
        { passive: false },
    );
}

function initShowroom() {
    const data = parseJson('showroom-data');

    if (!data) {
        return;
    }

    config.products = new Map((data.products || []).map((product) => [String(product.id), product]));

    config.shelves = qsa('[data-shelf]').map((shelf, index) => ({
        el: shelf,
        index,
    }));

    config.shelves.forEach((shelf, index) => initShelf(shelf, index));

    const shelf = config.shelves[0] || null;

    if (shelf) {
        applyFilter(shelf, data.initialFilter || 'all', { announce: false });

        /* A collection deep link can leave the active chip scrolled out of the
           horizontally scrolling mobile row, so bring it back into view. */
        requestAnimationFrame(() => {
            const activeChip = qs('[data-filter-row] .filter-chip.is-active');

            activeChip?.scrollIntoView({ block: 'nearest', inline: 'center' });
        });
    }

    let resizeFrame = 0;

    window.addEventListener('resize', () => {
        if (resizeFrame) {
            return;
        }

        resizeFrame = requestAnimationFrame(() => {
            resizeFrame = 0;
            config.shelves.forEach(applyShelfWindow);
        });
    });

    qsa('[data-filter]').forEach((button) => {
        button.addEventListener('click', () => {
            if (!shelf) {
                return;
            }

            applyFilter(shelf, button.dataset.filter || 'all', { announce: true });
        });
    });

    qs('[data-collections-jump]')?.addEventListener('click', () => {
        const row = qs('[data-filter-row]');
        const target = row?.querySelector('.filter-chip.is-active') || row?.querySelector('.filter-chip');

        row?.scrollIntoView({
            behavior: prefersReducedMotion() ? 'auto' : 'smooth',
            block: 'nearest',
            inline: 'center',
        });
        target?.focus({ preventScroll: true });
    });

    const overlayForm = qs('#overlay-form');

    overlayForm?.addEventListener('submit', (event) => {
        event.preventDefault();
        const buyNow = qs('#overlay-buy-now')?.value === '1';
        const hiddenBuyNow = qs('#overlay-buy-now');

        if (hiddenBuyNow) {
            hiddenBuyNow.value = '0';
        }

        submitAddToCart(Boolean(buyNow));
    });

    qs('[data-buy-now]')?.addEventListener('click', () => {
        const hiddenBuyNow = qs('#overlay-buy-now');

        if (hiddenBuyNow) {
            hiddenBuyNow.value = '1';
        }

        overlayForm?.requestSubmit();
    });

    qs('#overlay-variant-select')?.addEventListener('change', () => {
        const product = config.products.get(String(config.overlayProductId));

        if (product) {
            syncOverlayVariant(product);
        }
    });

    const quantity = qs('#overlay-qty');
    const hiddenQuantity = qs('#overlay-quantity-input');

    const applyQuantity = (value) => {
        if (!quantity) {
            return;
        }

        const maximum = Math.max(1, Number(quantity.max) || 1);
        const next = Math.min(Math.max(value, 1), maximum);
        quantity.value = String(next);

        if (hiddenQuantity) {
            hiddenQuantity.value = String(next);
        }
    };

    qs('[data-qty-dec]')?.addEventListener('click', () => {
        applyQuantity((Number(quantity?.value) || 1) - 1);
    });

    qs('[data-qty-inc]')?.addEventListener('click', () => {
        applyQuantity((Number(quantity?.value) || 1) + 1);
    });

    quantity?.addEventListener('change', () => {
        applyQuantity(Number(quantity.value) || 1);
    });

    document.addEventListener('click', (event) => {
        const bottle = closest(event, '[data-bottle]');

        if (!bottle || event.defaultPrevented) {
            return;
        }

        if (event.button !== 0 || event.metaKey || event.ctrlKey || event.shiftKey || event.altKey) {
            return;
        }

        if (!config.products.has(String(bottle.dataset.productId))) {
            return;
        }

        event.preventDefault();
        const slot = bottle.closest('[data-slot]');
        const shelf = shelfForElement(bottle);

        if (shelf && slot) {
            setActiveSlot(shelf, Number(slot.dataset.slotIndex), { announce: false, focus: false });
        }

        openProduct(bottle.dataset.productId, { push: true, returnFocus: bottle });
    });

    if (data.initialProductId !== null && data.initialProductId !== undefined) {
        const bottle = qs(`[data-bottle][data-product-id="${data.initialProductId}"]`);
        const initialShelf = bottle ? shelfForElement(bottle) : null;
        const slot = bottle?.closest('[data-slot]');

        if (initialShelf && slot) {
            setActiveSlot(initialShelf, Number(slot.dataset.slotIndex), { announce: false, focus: false });
        }

        openProduct(data.initialProductId, {
            push: false,
            focus: true,
            returnFocus: bottle || undefined,
            deepLink: true,
        });
    }
}

function submitAddToCart(buyNow) {
    const form = qs('#overlay-form');
    const variant = Number(qs('#overlay-variant')?.value);

    if (!form || !variant) {
        showToast('This product is not available yet.');
        return;
    }

    const quantityInput = qs('#overlay-qty');
    const maximum = Math.max(1, Number(quantityInput?.max) || 1);
    const quantity = Math.min(Math.max(1, Number(quantityInput?.value) || 1), maximum);
    const buttons = qsa('button[type="submit"], [data-buy-now]', form);

    if (quantityInput) {
        quantityInput.value = String(quantity);
    }

    const hiddenQuantity = qs('#overlay-quantity-input');

    if (hiddenQuantity) {
        hiddenQuantity.value = String(quantity);
    }

    buttons.forEach((button) => {
        button.disabled = true;
    });

    form.setAttribute('aria-busy', 'true');

    axios
        .post(config.routes.cartStore, {
            variant_id: variant,
            quantity,
            buy_now: buyNow ? 1 : 0,
        })
        .then((response) => {
            applyCart(response.data.cart);
            showToast(response.data.message || 'Added to your cart.');

            if (buyNow && response.data.redirect) {
                window.location.assign(response.data.redirect);
            }
        })
        .catch(showApiError)
        .finally(() => {
            form.removeAttribute('aria-busy');
            const product = config.products.get(String(config.overlayProductId));
            const selected = product?.variants?.find((option) => String(option.id) === qs('#overlay-variant')?.value);
            const available = selected?.stockStatus === 'in_stock' && Number(selected?.maxQuantity) > 0;
            buttons.forEach((button) => {
                button.disabled = !available;
            });
        });
}

/* ------------------------------------------------------------------ Chrome */

export function initChrome() {
    const shared = parseJson('ruwah-config');
    const showroom = parseJson('showroom-data');

    if (shared?.routes) {
        Object.assign(config.routes, shared.routes);
    }

    if (showroom?.routes) {
        Object.assign(config.routes, showroom.routes);
    }

    const token = qs('meta[name="csrf-token"]')?.content;

    if (token) {
        axios.defaults.headers.common['X-CSRF-TOKEN'] = token;
    }

    axios.defaults.headers.common['X-Requested-With'] = 'XMLHttpRequest';

    qs('[data-search-input]')?.addEventListener('input', filterSearch);

    qs('[data-search-input]')?.addEventListener('keydown', (event) => {
        if (event.key === 'Enter') {
            const first = qsa('[data-search-item]').find((item) => !item.hidden)?.querySelector('[data-search-select]');

            if (first) {
                event.preventDefault();
                first.click();
            }
        } else if (event.key === 'ArrowDown') {
            const first = qsa('[data-search-item]').find((item) => !item.hidden)?.querySelector('[data-search-select]');

            if (first) {
                event.preventDefault();
                first.focus();
            }
        }
    });

    document.addEventListener('click', (event) => {
        const target = event.target instanceof Element ? event.target : null;

        if (!target) {
            return;
        }

        const dropdownToggle = target.closest('[data-dropdown-toggle]');

        if (dropdownToggle) {
            event.preventDefault();
            toggleDropdown(dropdownToggle);
            return;
        }

        if (!target.closest('[data-dropdown]')) {
            closeDropdowns();
        }

        if (target.closest('[data-cart-open]')) {
            event.preventDefault();
            openCart();
            return;
        }

        if (target.closest('[data-cart-close]')) {
            event.preventDefault();
            closeCart();
            return;
        }

        if (target.closest('[data-nav-open]')) {
            event.preventDefault();
            openNav();
            return;
        }

        if (target.closest('[data-nav-close]')) {
            event.preventDefault();
            closeNav();
            return;
        }

        if (target.closest('[data-search-open]')) {
            event.preventDefault();
            openSearch();
            return;
        }

        if (target.closest('[data-search-close]')) {
            event.preventDefault();
            closeSearch();
            return;
        }

        if (target.closest('[data-overlay-close]') || target.closest('[data-overlay-scrim]')) {
            event.preventDefault();
            closeProduct();
            return;
        }

        if (target.closest('[data-overlay-reviews-open]')) {
            event.preventDefault();
            setOverlayView('reviews');
            return;
        }

        if (target.closest('[data-overlay-reviews-back]')) {
            event.preventDefault();
            setOverlayView('details');
            return;
        }

        if (target.closest('[data-reviews-prev]')) {
            event.preventDefault();
            stepOverlayReview(-1);
            return;
        }

        if (target.closest('[data-reviews-next]')) {
            event.preventDefault();
            stepOverlayReview(1);
            return;
        }

        const reviewToggle = target.closest('[data-review-form-toggle]');
        if (reviewToggle) {
            event.preventDefault();
            const form = qs('[data-review-form]');
            if (form) {
                const opening = form.hidden;
                form.hidden = !opening;
                reviewToggle.setAttribute('aria-expanded', opening ? 'true' : 'false');
                if (opening) {
                    qs('#overlay-review-name', form)?.focus({ preventScroll: true });
                }
            }
            return;
        }

        const searchSelection = target.closest('[data-search-select]');

        if (searchSelection) {
            event.preventDefault();
            const returnFocus = qs('[data-search-open]') || document.activeElement;
            closeSearch({ restoreFocus: false });
            openProduct(searchSelection.dataset.searchSelect, { push: true, returnFocus });
            return;
        }

        const decrease = target.closest('[data-cart-dec]');

        if (decrease) {
            event.preventDefault();
            changeCartQuantity(decrease.dataset.cartDec, -1);
            return;
        }

        const increase = target.closest('[data-cart-inc]');

        if (increase) {
            event.preventDefault();
            changeCartQuantity(increase.dataset.cartInc, 1);
            return;
        }

        const remove = target.closest('[data-cart-remove]');

        if (remove) {
            event.preventDefault();
            removeCartLine(remove.dataset.cartRemove);
            return;
        }

        const policiesToggle = target.closest('[data-policies-toggle]');
        if (policiesToggle) {
            event.preventDefault();
            const popup = qs('[data-policies-popup]');
            if (popup) {
                const opening = popup.hidden;
                popup.hidden = !opening;
                policiesToggle.setAttribute('aria-expanded', opening ? 'true' : 'false');
            }
            return;
        }

        const policiesPopup = qs('[data-policies-popup]');
        if (policiesPopup && !policiesPopup.hidden) {
            if (target.closest('.policies-popup__item') || !target.closest('[data-policies-wrapper]')) {
                policiesPopup.hidden = true;
                qs('[data-policies-toggle]')?.setAttribute('aria-expanded', 'false');
            }
        }
    });

    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape') {
            const policiesPopup = qs('[data-policies-popup]');
            if (policiesPopup && !policiesPopup.hidden) {
                policiesPopup.hidden = true;
                const trigger = qs('[data-policies-toggle]');
                trigger?.setAttribute('aria-expanded', 'false');
                trigger?.focus({ preventScroll: true });
                return;
            }

            if (config.activeLayer) {
                event.preventDefault();
                config.activeLayer.close();
                return;
            }

            closeDropdowns();
            return;
        }

        if (event.key !== 'Tab' || !config.activeLayer?.panel) {
            return;
        }

        const panel = config.activeLayer.panel;

        if (!document.contains(panel)) {
            return;
        }

        const focusable = getFocusable(panel);

        if (focusable.length === 0) {
            event.preventDefault();
            panel.focus({ preventScroll: true });
            return;
        }

        const first = focusable[0];
        const last = focusable[focusable.length - 1];
        const active = document.activeElement;

        if (!panel.contains(active)) {
            event.preventDefault();
            first.focus({ preventScroll: true });
            return;
        }

        if (event.shiftKey && (active === first || active === panel)) {
            event.preventDefault();
            last.focus({ preventScroll: true });
        } else if (!event.shiftKey && active === last) {
            event.preventDefault();
            first.focus({ preventScroll: true });
        }
    });

    window.addEventListener('popstate', (event) => {
        if (event.state?.ruwahOverlay) {
            openProduct(event.state.productId, { push: false, focus: true });
            config.overlayHistoryPushed = true;
            return;
        }

        if (config.overlayOpen) {
            closeProduct({ fromHistory: true, restoreFocus: true });
        }
    });
}

export function initShowroomPage() {
    initShowroom();

    const reviewsList = qs('[data-reviews-list]');
    if (reviewsList) {
        reviewsList.addEventListener('wheel', (event) => {
            if (!overlayReviewItems.length || Math.abs(event.deltaY) < 6) {
                return;
            }
            event.preventDefault();
            if (overlayWheelLocked) {
                return;
            }
            overlayWheelLocked = true;
            stepOverlayReview(event.deltaY > 0 ? 1 : -1);
            window.setTimeout(() => {
                overlayWheelLocked = false;
            }, 320);
        }, { passive: false });

        reviewsList.addEventListener('keydown', (event) => {
            if (event.key === 'ArrowDown' || event.key === 'ArrowRight') {
                event.preventDefault();
                stepOverlayReview(1);
            } else if (event.key === 'ArrowUp' || event.key === 'ArrowLeft') {
                event.preventDefault();
                stepOverlayReview(-1);
            }
        });
    }

    const reviewForm = qs('[data-review-form]');
    if (reviewForm) {
        reviewForm.addEventListener('submit', async (event) => {
            event.preventDefault();
            const url = reviewForm.dataset.reviewsUrl;
            const err = qs('[data-review-form-error]', reviewForm);
            const ok = qs('[data-review-form-success]', reviewForm);
            const submit = qs('[data-review-form-submit]', reviewForm);

            if (!url) {
                return;
            }
            if (err) err.hidden = true;
            if (ok) ok.hidden = true;
            if (submit) submit.disabled = true;

            try {
                const payload = Object.fromEntries(new FormData(reviewForm).entries());
                const response = await axios.post(url, payload);
                if (ok) {
                    ok.textContent = response.data?.message || 'Thank you. Your review is awaiting moderation.';
                    ok.hidden = false;
                }
                reviewForm.reset();
            } catch (error) {
                const errors = error?.response?.data?.errors;
                const first = errors ? Object.values(errors)[0] : null;
                const message = Array.isArray(first) ? first[0] : (error?.response?.data?.message || 'Please check your review details and try again.');
                if (err) {
                    err.textContent = message;
                    err.hidden = false;
                }
            } finally {
                if (submit) submit.disabled = false;
            }
        });
    }
}
