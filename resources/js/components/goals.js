import { api, toast, confirmDialog, euro, decimal, longDate, startReductionNow } from '../helpers';

const isoDay = (date) => {
    const pad = (n) => String(n).padStart(2, '0');
    return `${date.getFullYear()}-${pad(date.getMonth() + 1)}-${pad(date.getDate())}`;
};

const WEEKDAYS = [
    [1, 'Mo'],
    [2, 'Di'],
    [3, 'Mi'],
    [4, 'Do'],
    [5, 'Fr'],
    [6, 'Sa'],
    [7, 'So'],
];

export default (initial) => ({
    settings: initial.settings,
    suggestion: initial.suggestion,
    windows: initial.windows,
    goals: initial.goals,
    saveTimer: null,
    pending: {},
    euro,
    decimal,
    weekdays: WEEKDAYS,

    sheet: null, // 'goal' | 'window'
    newGoal: { title: '', target_amount: 100 },
    newWindow: { label: '', mode: 'time', start_time: '20:00', end_time: '', after_wake_minutes: 30, weekdays: [1, 2, 3, 4, 5, 6, 7] },

    // ---------- Start der Reduktion ----------
    startDate: '',
    today: isoDay(new Date()),
    maxDate: isoDay(new Date(Date.now() + 60 * 86400000)),

    get startStatus() {
        const at = this.settings.reduction_started_at;
        if (!at) return 'Du bist in der Vorbereitung – noch nicht gestartet. Du entscheidest, wann es losgeht.';
        return this.settings.reduction_started
            ? `Gestartet am ${longDate(at)}.`
            : `Dein Start ist geplant für ${longDate(at)}.`;
    },

    // Nach einer Änderung neu laden, damit Ersparnis & Töpfe frisch berechnet werden.
    reloadSoon() {
        setTimeout(() => window.location.reload(), 900);
    },

    async startNow() {
        const settings = await startReductionNow();
        if (!settings) return;
        this.settings = settings;
        this.reloadSoon();
    },

    async restartNow() {
        const ok = await confirmDialog({
            title: 'Ab jetzt neu beginnen?',
            message: 'Ersparnis und rauchfreie Inseln zählen dann ab jetzt. Deine bisherigen Einträge bleiben erhalten.',
            confirmLabel: 'Neu beginnen',
        });
        if (!ok) return;
        this.settings = (await api('put', '/settings/reduction-start', {})).settings;
        toast('Neuer Anfang – in deinem Tempo.');
        this.reloadSoon();
    },

    async planStart() {
        if (!this.startDate) return;
        this.settings = (await api('put', '/settings/reduction-start', { date: this.startDate })).settings;
        this.startDate = '';
        toast(this.settings.reduction_started ? 'Gestartet. In deinem Tempo.' : 'Dein Start ist geplant.');
        this.reloadSoon();
    },

    async resetStart() {
        const ok = await confirmDialog({
            title: 'Zurück in die Vorbereitung?',
            message: 'Ersparnis und Inseln pausieren, bis du wieder startest. Deine Einträge bleiben erhalten.',
            confirmLabel: 'Zurück in die Vorbereitung',
        });
        if (!ok) return;
        this.settings = (await api('delete', '/settings/reduction-start')).settings;
        toast('Alles in Ruhe – du startest, wann du möchtest.');
        this.reloadSoon();
    },

    get pricePerCigarette() {
        return this.settings.cigarettes_per_pack > 0 ? this.settings.pack_price / this.settings.cigarettes_per_pack : 0;
    },

    step(field, delta, min, max, decimals = 0) {
        const factor = 10 ** decimals;
        let value = Math.round((Number(this.settings[field]) + delta) * factor) / factor;
        value = Math.min(max, Math.max(min, value));
        this.settings[field] = value;
        if (field === 'baseline_daily_cigarettes' && this.settings.daily_limit > value) {
            this.settings.daily_limit = value;
            this.pending.daily_limit = value;
        }
        this.pending[field] = value;
        clearTimeout(this.saveTimer);
        this.saveTimer = setTimeout(() => this.flush(), 500);
    },

    async flush() {
        const payload = { ...this.pending };
        this.pending = {};
        if (Object.keys(payload).length === 0) return;
        const res = await api('put', '/settings', payload);
        this.settings = res.settings;
    },

    async suggestionAction(action) {
        const res = await api('post', '/settings/limit-suggestion', { action });
        this.settings = res.settings;
        if (action === 'accept') {
            toast(`Neues Tageslimit: ${this.settings.daily_limit} pro Tag. In deinem Tempo.`);
        }
        this.suggestion = null;
    },

    async setTheme(theme) {
        this.settings.theme = theme;
        document.documentElement.dataset.theme = theme;
        window.dispatchEvent(new CustomEvent('theme-changed', { detail: theme }));
        await api('put', '/settings', { theme });
    },

    // ---------- Zeitfenster ----------
    async toggleWindow(w) {
        w.is_active = !w.is_active;
        try {
            Object.assign(w, (await api('patch', `/smoke-free-windows/${w.id}`, { is_active: w.is_active })).data);
        } catch {
            w.is_active = !w.is_active;
        }
    },

    toggleWeekday(day) {
        const list = this.newWindow.weekdays;
        this.newWindow.weekdays = list.includes(day) ? list.filter((d) => d !== day) : [...list, day].sort();
    },

    get windowValid() {
        const w = this.newWindow;
        if (!w.label.trim() || w.weekdays.length === 0) return false;
        if (w.mode === 'time') return !!w.start_time && (!w.end_time || w.end_time > w.start_time);
        return w.after_wake_minutes >= 5;
    },

    async addWindow() {
        if (!this.windowValid) return;
        const w = this.newWindow;
        const payload = { label: w.label.trim(), weekdays: w.weekdays, is_active: true };
        if (w.mode === 'time') {
            payload.start_time = w.start_time;
            payload.end_time = w.end_time || null;
        } else {
            payload.after_wake_minutes = Number(w.after_wake_minutes);
        }
        const res = await api('post', '/smoke-free-windows', payload);
        this.windows.push(res.data);
        this.newWindow = { label: '', mode: 'time', start_time: '20:00', end_time: '', after_wake_minutes: 30, weekdays: [1, 2, 3, 4, 5, 6, 7] };
        this.sheet = null;
        toast('Neue rauchfreie Insel angelegt.');
    },

    async deleteWindow(w) {
        const ok = await confirmDialog({ title: `„${w.label}“ entfernen?`, message: 'Du kannst das Zeitfenster jederzeit neu anlegen.', confirmLabel: 'Entfernen' });
        if (!ok) return;
        await api('delete', `/smoke-free-windows/${w.id}`);
        this.windows = this.windows.filter((x) => x.id !== w.id);
    },

    // ---------- Wunsch-Töpfe ----------
    async moveGoal(goal, direction) {
        const res = await api('post', `/reward-goals/${goal.id}/move`, { direction });
        this.goals = res.goals;
    },

    async addGoal() {
        if (!this.newGoal.title.trim()) return;
        const res = await api('post', '/reward-goals', { title: this.newGoal.title.trim(), target_amount: this.newGoal.target_amount });
        this.goals = res.goals;
        this.newGoal = { title: '', target_amount: 100 };
        this.sheet = null;
        toast('Neuer Wunsch-Topf angelegt. Schön!');
    },

    async deleteGoal(goal) {
        const ok = await confirmDialog({ title: `„${goal.title}“ entfernen?`, message: 'Das Gesparte fließt dann in den nächsten Topf.', confirmLabel: 'Entfernen' });
        if (!ok) return;
        const res = await api('delete', `/reward-goals/${goal.id}`);
        this.goals = res.goals;
    },

    stepGoalTarget(delta) {
        this.newGoal.target_amount = Math.max(10, Math.min(100000, this.newGoal.target_amount + delta));
    },
});
