/**
 * Manual bank-transfer page: copy helpers and client-side receipt pre-checks.
 * Server-side validation remains authoritative.
 */

const ALLOWED_TYPES = ['image/jpeg', 'image/png', 'image/webp'];

function initCopyButtons() {
    document.querySelectorAll('[data-copy]').forEach((button) => {
        button.addEventListener('click', async () => {
            const row = button.closest('dd');
            const source = row?.querySelector('[data-copy-value]');
            const value = button.dataset.copyText || source?.textContent?.trim() || '';

            if (!value) {
                return;
            }

            try {
                await navigator.clipboard.writeText(value);
                const original = button.textContent;
                button.textContent = 'Copied';
                button.classList.add('is-copied');
                window.setTimeout(() => {
                    button.textContent = original;
                    button.classList.remove('is-copied');
                }, 1600);
            } catch {
                button.textContent = 'Select & copy';
            }
        });
    });
}

function initProofForm() {
    const form = document.querySelector('[data-proof-form]');
    const input = document.querySelector('[data-proof-input]');
    if (!form || !input) {
        return;
    }

    const error = document.querySelector('[data-proof-error]');
    const preview = document.querySelector('[data-proof-preview]');
    const image = document.querySelector('[data-proof-image]');
    const name = document.querySelector('[data-proof-name]');
    const submit = document.querySelector('[data-proof-submit]');
    let objectUrl = null;

    const clearPreview = () => {
        if (objectUrl) {
            URL.revokeObjectURL(objectUrl);
            objectUrl = null;
        }
        if (preview) {
            preview.hidden = true;
        }
        if (image) {
            image.removeAttribute('src');
        }
    };

    const showError = (message) => {
        if (!error) {
            return;
        }
        error.textContent = message;
        error.hidden = message === '';
    };

    input.addEventListener('change', () => {
        const file = input.files?.[0];
        clearPreview();
        showError('');
        input.classList.remove('is-invalid');

        if (!file) {
            return;
        }

        const maxBytes = Number(input.dataset.maxBytes || 0);

        if (!ALLOWED_TYPES.includes(file.type)) {
            input.value = '';
            input.classList.add('is-invalid');
            showError('Choose a JPEG, PNG or WebP image of your receipt.');
            return;
        }

        if (maxBytes && file.size > maxBytes) {
            input.value = '';
            input.classList.add('is-invalid');
            showError(`That image is larger than ${(maxBytes / 1024 / 1024).toFixed(1)} MB. Choose a smaller file.`);
            return;
        }

        if (name) {
            name.textContent = file.name;
        }

        if (image && preview) {
            objectUrl = URL.createObjectURL(file);
            image.src = objectUrl;
            preview.hidden = false;
        }
    });

    form.addEventListener('submit', () => {
        if (!input.files?.length || !error?.hidden) {
            return;
        }
        if (submit) {
            submit.disabled = true;
            submit.textContent = 'Uploading…';
        }
    });
}

export function initPaymentPage() {
    if (!document.querySelector('.page-payment')) {
        return;
    }

    initCopyButtons();
    initProofForm();
}
