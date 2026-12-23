import './bootstrap';

import '@fontsource/cormorant-garamond/latin-400.css';
import '@fontsource/cormorant-garamond/latin-400-italic.css';
import '@fontsource/cormorant-garamond/latin-500.css';
import '@fontsource/cormorant-garamond/latin-600.css';
import '@fontsource/manrope/latin-400.css';
import '@fontsource/manrope/latin-500.css';
import '@fontsource/manrope/latin-600.css';
import '@fontsource/manrope/latin-700.css';

import { initChrome, initShowroomPage } from './showroom';
import { initPaymentPage } from './payment';
import { initCollectionsPage } from './collections';
import { initEditorialPage } from './editorial';

function boot() {
    initChrome();
    initShowroomPage();
    initPaymentPage();
    initCollectionsPage();
    initEditorialPage();
}

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', boot, { once: true });
} else {
    boot();
}
