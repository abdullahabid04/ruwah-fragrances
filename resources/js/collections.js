import axios from 'axios';

function syncHeaderCartCount(count) {
    const badge = document.querySelector('[data-cart-count]');
    if (!badge) return;
    const numeric = Number(count) || 0;
    badge.textContent = String(numeric);
    badge.hidden = numeric === 0;
}

function showPageToast(message) {
    const toast = document.getElementById('ruwah-toast');
    const output = toast?.querySelector('[data-toast-message]');
    if (!toast || !output || !message) return;
    output.textContent = message;
    toast.hidden = false;
    requestAnimationFrame(() => toast.classList.add('is-visible'));
    window.setTimeout(() => {
        toast.classList.remove('is-visible');
        window.setTimeout(() => { toast.hidden = true; }, 260);
    }, 2800);
}

export function initCollectionsPage() {
    // 1. Series filter & sort on /collections
    const toolbar = document.querySelector('[data-collections-toolbar]');
    if (toolbar) {
        const filterButtons = Array.from(toolbar.querySelectorAll('[data-series-filter]'));
        const sortSelect = toolbar.querySelector('[data-collections-sort]');
        const countEl = toolbar.querySelector('[data-collections-count]');
        const sections = Array.from(document.querySelectorAll('[data-series-section]'));

        const applyFilter = (slug) => {
            let visibleProducts = 0;
            sections.forEach((section) => {
                const match = slug === 'all' || section.dataset.seriesSection === slug;
                section.hidden = !match;
                if (match) {
                    visibleProducts += section.querySelectorAll('[data-product-card]').length;
                }
            });
            filterButtons.forEach((btn) => {
                const active = btn.dataset.seriesFilter === slug;
                btn.classList.toggle('is-active', active);
                btn.setAttribute('aria-pressed', active ? 'true' : 'false');
            });
            if (countEl) {
                countEl.textContent = `${visibleProducts} ${visibleProducts === 1 ? 'fragrance' : 'fragrances'}`;
            }
        };

        filterButtons.forEach((btn) => {
            btn.addEventListener('click', () => applyFilter(btn.dataset.seriesFilter));
        });

        sortSelect?.addEventListener('change', () => {
            const mode = sortSelect.value;
            sections.forEach((section) => {
                const grid = section.querySelector('[data-series-grid]');
                if (!grid) return;
                const cards = Array.from(grid.querySelectorAll('[data-product-card]'));
                cards.sort((a, b) => {
                    if (mode === 'price-asc') return Number(a.dataset.price) - Number(b.dataset.price);
                    if (mode === 'price-desc') return Number(b.dataset.price) - Number(a.dataset.price);
                    if (mode === 'name-asc') return (a.dataset.name || '').localeCompare(b.dataset.name || '');
                    return Number(a.dataset.order) - Number(b.dataset.order);
                });
                cards.forEach((card) => grid.appendChild(card));
            });
        });

        // Direct Add to Cart from product cards
        document.querySelectorAll('[data-collection-add-form]').forEach((form) => {
            form.addEventListener('submit', async (event) => {
                event.preventDefault();
                const btn = form.querySelector('button[type="submit"]');
                if (btn) btn.disabled = true;
                try {
                    const data = Object.fromEntries(new FormData(form).entries());
                    const res = await axios.post(form.action, data);
                    syncHeaderCartCount(res.data?.cart?.count);
                    document.querySelector('[data-cart-open]')?.click();
                } catch (err) {
                    const msg = err?.response?.data?.message || 'Could not add item to cart.';
                    showPageToast(msg);
                } finally {
                    if (btn) btn.disabled = false;
                }
            });
        });
    }

    // 2. Product detail gallery, variants, quantity, Add to Cart / Buy Now, Reviews
    const detail = document.querySelector('[data-product-detail]');
    if (!detail) return;

    const mainImage = detail.querySelector('[data-detail-main-image]');
    const placeholderBox = detail.querySelector('[data-detail-placeholder]');
    const placeholderText = detail.querySelector('[data-detail-placeholder-text]');
    const thumbs = Array.from(detail.querySelectorAll('[data-detail-thumb]'));

    thumbs.forEach((thumb) => {
        thumb.addEventListener('click', () => {
            thumbs.forEach((t) => {
                t.classList.toggle('is-active', t === thumb);
                t.setAttribute('aria-pressed', t === thumb ? 'true' : 'false');
            });
            const isPh = thumb.dataset.isPlaceholder === '1';
            if (isPh) {
                if (mainImage) mainImage.hidden = true;
                if (placeholderBox) placeholderBox.hidden = false;
                if (placeholderText) {
                    placeholderText.textContent = `${thumb.dataset.placeholderLabel || 'Temporary Placeholder'} — genuine RUWAH studio photography will replace this slot.`;
                }
            } else {
                if (placeholderBox) placeholderBox.hidden = true;
                if (mainImage) {
                    mainImage.hidden = false;
                    mainImage.src = thumb.dataset.full || '';
                    mainImage.removeAttribute('srcset');
                    mainImage.alt = thumb.dataset.alt || '';
                }
            }
        });
    });

    // Variant selection
    let variants = [];
    try {
        variants = JSON.parse(detail.dataset.variants || '[]');
    } catch {
        variants = [];
    }

    const variantInput = detail.querySelector('[data-detail-variant-input]');
    const priceEl = detail.querySelector('[data-detail-price]');
    const stockEl = detail.querySelector('[data-detail-stock]');
    const qtyInput = detail.querySelector('[data-detail-qty-input]');
    const addBtn = detail.querySelector('[data-detail-add]');
    const buyNowBtn = detail.querySelector('[data-detail-buy-now]');
    const variantBtns = Array.from(detail.querySelectorAll('[data-detail-variant-btn]'));

    variantBtns.forEach((btn) => {
        btn.addEventListener('click', () => {
            const vid = Number(btn.dataset.detailVariantBtn);
            const selected = variants.find((v) => Number(v.id) === vid);
            if (!selected) return;

            variantBtns.forEach((b) => {
                const isSel = b === btn;
                b.classList.toggle('is-selected', isSel);
                b.setAttribute('aria-pressed', isSel ? 'true' : 'false');
            });

            if (variantInput) variantInput.value = String(selected.id);
            if (priceEl) priceEl.textContent = selected.priceFormatted || '';
            const avail = selected.stockStatus === 'in_stock' && Number(selected.maxQuantity) > 0;
            if (stockEl) {
                stockEl.textContent = avail ? 'In stock, ready to ship' : 'Currently unavailable';
                stockEl.classList.toggle('is-unavailable', !avail);
            }
            if (qtyInput) {
                qtyInput.max = String(Math.max(1, Number(selected.maxQuantity) || 1));
                if (Number(qtyInput.value) > Number(qtyInput.max)) {
                    qtyInput.value = qtyInput.max;
                }
                qtyInput.disabled = !avail;
            }
            if (addBtn) addBtn.disabled = !avail;
            if (buyNowBtn) buyNowBtn.disabled = !avail;
        });
    });

    // Quantity stepper
    const decBtn = detail.querySelector('[data-detail-qty-dec]');
    const incBtn = detail.querySelector('[data-detail-qty-inc]');
    decBtn?.addEventListener('click', () => {
        if (!qtyInput) return;
        qtyInput.value = String(Math.max(1, (Number(qtyInput.value) || 1) - 1));
    });
    incBtn?.addEventListener('click', () => {
        if (!qtyInput) return;
        const max = Number(qtyInput.max) || 10;
        qtyInput.value = String(Math.min(max, (Number(qtyInput.value) || 1) + 1));
    });

    // Add to Cart & Buy Now
    const detailForm = detail.querySelector('[data-detail-cart-form]');
    const buyNowInput = detail.querySelector('[data-detail-buy-now-input]');

    const submitDetailCart = async (goCheckout = false) => {
        if (!detailForm) return;
        if (buyNowInput) buyNowInput.value = goCheckout ? '1' : '0';
        if (addBtn) addBtn.disabled = true;
        if (buyNowBtn) buyNowBtn.disabled = true;
        try {
            const payload = Object.fromEntries(new FormData(detailForm).entries());
            const res = await axios.post(detailForm.action, payload);
            syncHeaderCartCount(res.data?.cart?.count);
            if (goCheckout) {
                window.location.href = '/checkout';
                return;
            }
            document.querySelector('[data-cart-open]')?.click();
        } catch (err) {
            const errors = err?.response?.data?.errors;
            const first = errors ? Object.values(errors)[0] : null;
            showPageToast(Array.isArray(first) ? first[0] : (err?.response?.data?.message || 'Unable to add item.'));
        } finally {
            if (addBtn) addBtn.disabled = false;
            if (buyNowBtn) buyNowBtn.disabled = false;
        }
    };

    detailForm?.addEventListener('submit', (e) => {
        e.preventDefault();
        submitDetailCart(false);
    });
    buyNowBtn?.addEventListener('click', () => submitDetailCart(true));

    // Inline Write a Review on Product Detail
    const revToggle = document.querySelector('[data-detail-review-toggle]');
    const revForm = document.querySelector('[data-detail-review-form]');
    revToggle?.addEventListener('click', () => {
        if (!revForm) return;
        const opening = revForm.hidden;
        revForm.hidden = !opening;
        revToggle.setAttribute('aria-expanded', opening ? 'true' : 'false');
    });

    revForm?.addEventListener('submit', async (e) => {
        e.preventDefault();
        const url = revForm.dataset.reviewsUrl;
        const err = revForm.querySelector('[data-detail-review-error]');
        const ok = revForm.querySelector('[data-detail-review-success]');
        const submit = revForm.querySelector('[data-detail-review-submit]');
        if (!url) return;
        if (err) err.hidden = true;
        if (ok) ok.hidden = true;
        if (submit) submit.disabled = true;
        try {
            const payload = Object.fromEntries(new FormData(revForm).entries());
            const res = await axios.post(url, payload);
            if (ok) {
                ok.textContent = res.data?.message || 'Thank you. Your review is awaiting moderation.';
                ok.hidden = false;
            }
            revForm.reset();
        } catch (error) {
            const errors = error?.response?.data?.errors;
            const first = errors ? Object.values(errors)[0] : null;
            if (err) {
                err.textContent = Array.isArray(first) ? first[0] : (error?.response?.data?.message || 'Please check your review.');
                err.hidden = false;
            }
        } finally {
            if (submit) submit.disabled = false;
        }
    });
}
