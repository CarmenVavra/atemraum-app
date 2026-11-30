import './bootstrap';

import Alpine from 'alpinejs';
import focus from '@alpinejs/focus';
import todayPage from './components/today';
import vitalPage from './components/vital';
import goalsPage from './components/goals';
import { api } from './helpers';

window.Alpine = Alpine;
Alpine.plugin(focus);

Alpine.data('todayPage', todayPage);
Alpine.data('vitalPage', vitalPage);
Alpine.data('goalsPage', goalsPage);

/** Ruhiger Toast unten (4,2 s, role="status"). */
Alpine.data('toaster', () => ({
    message: '',
    visible: false,
    timer: null,
    show(message) {
        this.message = message;
        this.visible = true;
        clearTimeout(this.timer);
        this.timer = setTimeout(() => (this.visible = false), 4200);
    },
}));

/** Eigener Bestätigungsdialog (ersetzt window.confirm). */
Alpine.data('confirmDialog', () => ({
    open: false,
    title: '',
    message: '',
    confirmLabel: 'Ja',
    cancelLabel: 'Abbrechen',
    resolve: null,
    returnFocus: null,
    ask(detail) {
        Object.assign(this, detail);
        this.returnFocus = document.activeElement;
        this.open = true;
        this.$nextTick(() => this.$refs.cancel?.focus());
    },
    answer(value) {
        this.open = false;
        this.resolve?.(value);
        this.resolve = null;
        this.returnFocus?.focus?.();
    },
}));

/** Darstellung (Dunkel/Hell) in der Seitenleiste. */
Alpine.data('themeSwitch', (initial) => ({
    theme: initial,
    async set(theme) {
        this.theme = theme;
        document.documentElement.dataset.theme = theme;
        await api('put', '/settings', { theme });
    },
}));

Alpine.start();

// PWA: Service Worker registrieren
if ('serviceWorker' in navigator && window.isSecureContext) {
    window.addEventListener('load', () => {
        navigator.serviceWorker.register('/sw.js').catch(() => {});
    });
}
