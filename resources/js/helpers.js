import axios from 'axios';

/**
 * Kleiner JSON-Helfer für die Alpine-Komponenten. CSRF läuft über das XSRF-TOKEN-Cookie (axios).
 */
export async function api(method, url, data = undefined) {
    try {
        const response = await axios({ method, url, data, headers: { Accept: 'application/json' } });
        return response.data;
    } catch (error) {
        const status = error?.response?.status;
        if (status === 419 || status === 401) {
            toast('Deine Sitzung ist abgelaufen – bitte melde dich kurz neu an.');
            setTimeout(() => window.location.assign('/login'), 1800);
        } else if (!navigator.onLine) {
            toast('Gerade keine Verbindung. Versuche es gleich noch einmal.');
        } else {
            toast('Das hat gerade nicht geklappt. Versuche es gleich noch einmal.');
        }
        throw error;
    }
}

/** Ruhiger Hinweis unten am Bildschirm (role="status"). */
export function toast(message) {
    window.dispatchEvent(new CustomEvent('toast', { detail: message }));
}

/** Eigener Bestätigungs-Dialog statt window.confirm(). Gibt ein Promise<boolean> zurück. */
export function confirmDialog({ title, message = '', confirmLabel = 'Ja', cancelLabel = 'Abbrechen' }) {
    return new Promise((resolve) => {
        window.dispatchEvent(
            new CustomEvent('confirm-dialog', { detail: { title, message, confirmLabel, cancelLabel, resolve } }),
        );
    });
}

const euroFormat = new Intl.NumberFormat('de-DE', { style: 'currency', currency: 'EUR' });
const numberFormat = new Intl.NumberFormat('de-DE', { minimumFractionDigits: 2, maximumFractionDigits: 2 });

export const euro = (value) => euroFormat.format(Number(value) || 0);
export const decimal = (value) => numberFormat.format(Number(value) || 0);

/** 135 → „2 Std. 15 Min.“, 47 → „47 Min.“, 1600 → „1 Tag 2 Std.“ */
export function duration(minutes) {
    minutes = Math.max(0, Math.floor(minutes));
    const days = Math.floor(minutes / 1440);
    const h = Math.floor((minutes % 1440) / 60);
    const m = minutes % 60;
    if (days > 0) {
        return `${days} ${days === 1 ? 'Tag' : 'Tage'}${h > 0 ? ` ${h} Std.` : ''}`;
    }
    if (h === 0) {
        return `${m} Min.`;
    }
    return `${h} Std. ${String(m).padStart(2, '0')} Min.`;
}

/** Sekunden → „m:ss“ */
export function clock(seconds) {
    seconds = Math.max(0, Math.ceil(seconds));
    return `${Math.floor(seconds / 60)}:${String(seconds % 60).padStart(2, '0')}`;
}

export const MILESTONES = [20, 60, 120, 180, 240, 360, 480, 720, 1440];

export function nextMilestone(minutes) {
    for (const m of MILESTONES) {
        if (minutes < m) return m;
    }
    return (Math.floor(minutes / 1440) + 1) * 1440;
}

export function islandName(date) {
    const h = date.getHours();
    if (h >= 5 && h < 9) return 'Morgen-Insel';
    if (h >= 9 && h < 12) return 'Vormittags-Insel';
    if (h >= 12 && h < 17) return 'Nachmittags-Insel';
    if (h >= 17 && h < 22) return 'Abend-Insel';
    return 'Nacht-Insel';
}

export function islandEnd(date) {
    const soon = new Date(date.getTime() + 30 * 60000);
    for (const hour of [9, 12, 17, 22]) {
        const candidate = new Date(date);
        candidate.setHours(hour, 0, 0, 0);
        if (candidate >= soon) return candidate;
    }
    const morning = new Date(date);
    morning.setHours(6, 0, 0, 0);
    if (morning < soon) morning.setDate(morning.getDate() + 1);
    return morning;
}

export const hhmm = (date) => `${String(date.getHours()).padStart(2, '0')}:${String(date.getMinutes()).padStart(2, '0')}`;

/** Datum lesbar auf Deutsch, z. B. „Montag, 7. Dezember“. */
export function longDate(iso) {
    return new Date(iso).toLocaleDateString('de-DE', { weekday: 'long', day: 'numeric', month: 'long' });
}

/** Reduktion sofort starten – nach ruhiger Rückfrage. Gibt die neuen Einstellungen zurück oder null. */
export async function startReductionNow() {
    const ok = await confirmDialog({
        title: 'Reduktion jetzt starten?',
        message: 'Ab jetzt zählen Ersparnis, rauchfreie Inseln und Zeit für dich. Du kannst den Start jederzeit neu setzen.',
        confirmLabel: 'Jetzt starten',
    });
    if (!ok) return null;
    const res = await api('put', '/settings/reduction-start', {});
    toast('Schön, dass du startest. In deinem Tempo.');
    return res.settings;
}
