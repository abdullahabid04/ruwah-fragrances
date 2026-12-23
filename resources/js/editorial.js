export function initEditorialPage() {
    const explore = document.querySelector('[data-editorial-explore]');
    if (!explore) return;

    const items = Array.from(document.querySelectorAll('[data-editorial-item]'));
    const tagButtons = Array.from(explore.querySelectorAll('[data-editorial-tag]'));
    const categorySelect = explore.querySelector('[data-editorial-category]');
    const emptyState = document.querySelector('[data-editorial-empty]');
    const resetBtn = document.querySelector('[data-editorial-reset]');

    let activeTag = 'all';
    let activeCategory = 'all';

    const applyFilters = () => {
        let visible = 0;

        items.forEach((item) => {
            const tags = (item.dataset.tags || '').split(',').filter(Boolean);
            const category = item.dataset.category || '';
            const matchesTag = activeTag === 'all' || tags.includes(activeTag);
            const matchesCategory = activeCategory === 'all' || category === activeCategory;
            const show = matchesTag && matchesCategory;
            item.hidden = !show;
            if (show) visible++;
        });

        tagButtons.forEach((btn) => {
            const isSel = btn.dataset.editorialTag === activeTag;
            btn.classList.toggle('is-active', isSel);
            btn.setAttribute('aria-pressed', isSel ? 'true' : 'false');
        });

        if (emptyState) {
            emptyState.hidden = visible > 0;
        }
    };

    tagButtons.forEach((btn) => {
        btn.addEventListener('click', () => {
            activeTag = btn.dataset.editorialTag || 'all';
            applyFilters();
        });
    });

    categorySelect?.addEventListener('change', () => {
        activeCategory = categorySelect.value || 'all';
        applyFilters();
    });

    resetBtn?.addEventListener('click', () => {
        activeTag = 'all';
        activeCategory = 'all';
        if (categorySelect) categorySelect.value = 'all';
        applyFilters();
    });
}
