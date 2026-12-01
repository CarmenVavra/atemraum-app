import { api, toast, duration, clock, nextMilestone, islandName, islandEnd, hhmm, euro, longDate, startReductionNow } from '../helpers';

const BODY_IMPULSES = [
    { title: 'Nacken', text: 'Schultern beim Einatmen sanft heben, beim Ausatmen fallen lassen.' },
    { title: 'Kiefer', text: 'Zähne leicht auseinander, Zunge locker – der Kiefer darf weich werden.' },
    { title: 'Hände', text: 'Hände kurz ausschütteln und dann ruhig auf die Oberschenkel legen.' },
];

const CHECKIN_HINTS = {
    sleep_quality: ['sehr unruhig geschlafen', 'eher unruhig', 'okay geschlafen', 'gut geschlafen', 'sehr gut geschlafen'],
    energy_level: ['sehr müde', 'eher müde', 'mittel', 'gute Energie', 'viel Energie'],
    breathing_comfort: ['Atem fühlt sich schwer an', 'etwas eng', 'okay', 'frei', 'sehr frei'],
};

export default (initial) => ({
    s: initial.summary,
    now: Date.now(),
    overlay: null, // 'timer' | 'breath' | 'log'
    returnFocus: null,

    // Aufschiebe-Timer
    timerTotal: 300,
    timerStart: null,

    // Zigarette eintragen
    log: null,
    logTrigger: null,
    logIntensity: null,
    logContext: 'default',
    busy: false,

    // Atem-Reset
    inhale: 4,
    exhale: 6,
    breathStep: 'intro',
    breathDur: 60,
    breathStart: null,
    breathPhase: 'in',
    breathTimeout: null,
    breathSession: null,
    breathSaving: false,

    init() {
        this.ticker = setInterval(() => {
            this.now = Date.now();
            if (this.overlay === 'breath' && this.breathStep === 'run' && this.breathRemaining <= 0) {
                this.finishBreath(true);
            }
        }, 1000);
        if (initial.openBreathing) {
            this.$nextTick(() => this.openBreath());
        }
    },

    destroy() {
        clearInterval(this.ticker);
        clearTimeout(this.breathTimeout);
    },

    // ---------- Hilfen ----------
    euro,
    duration,
    clock,

    // ---------- Status & Korridor ----------
    get corridor() {
        return this.s.corridor;
    },

    get barPrimary() {
        const c = this.corridor;
        return (Math.min(c.count, c.limit) / c.scale) * 100;
    },

    get barOver() {
        const c = this.corridor;
        return (Math.max(0, c.count - c.limit) / c.scale) * 100;
    },

    get barBuffer() {
        const c = this.corridor;
        return (c.buffer / c.scale) * 100;
    },

    get dayProgress() {
        const d = new Date(this.now);
        return Math.max(0.03, Math.min(1, (d.getHours() + d.getMinutes() / 60 - 6) / 16));
    },

    get smokeFreeMinutes() {
        if (!this.s.island.since) return this.s.island.minutes;
        return Math.max(0, Math.floor((this.now - new Date(this.s.island.since).getTime()) / 60000));
    },

    get milestone() {
        return nextMilestone(this.smokeFreeMinutes);
    },

    get ringDegrees() {
        return Math.min(1, this.smokeFreeMinutes / this.milestone) * 360;
    },

    // ---------- Reduktionsstart ----------
    get reductionLabel() {
        const r = this.s.reduction;
        if (r.started) return '';
        return r.starts_at ? `Dein Start ist geplant für ${longDate(r.starts_at)}.` : 'Du bist in der Vorbereitung – noch nicht gestartet.';
    },

    async startReduction() {
        const settings = await startReductionNow();
        if (!settings) return;
        this.s = await api('get', '/heute/summary');
        this.now = Date.now();
    },

    get islandLine() {
        const end = islandEnd(new Date(this.now));
        // Name nach dem Abschnitt, in dem die Insel endet (z. B. 11:45 → „Nachmittags-Insel … bis 17:00“)
        return `${islandName(new Date(end.getTime() - 60000))} aktiv bis ${hhmm(end)}`;
    },

    get badgeClass() {
        if (this.corridor.smoke_free_day) return 'bg-pri text-on-pri';
        if (this.corridor.hard_day) return 'bg-surface2 text-ink';
        return 'bg-pri-soft text-pri';
    },

    windowState(w) {
        return (
            {
                upcoming: `ab ${w.start}`,
                running: `läuft bis ${w.end}`,
                kept: 'geschafft',
                different: 'heute anders – ist okay',
            }[w.state] ?? ''
        );
    },

    async toggleDay(field) {
        const value = !this.corridor[field];
        this.corridor[field] = value;
        try {
            this.s = await api('put', '/day-status', { [field]: value });
            if (value) {
                toast(
                    field === 'hard_day'
                        ? 'Sanfter Puffer aktiv – heute zählt jeder kleine Schritt.'
                        : 'Rauchfreier Tag gestartet. Du schaffst das in deinem Tempo.',
                );
            }
        } catch {
            this.corridor[field] = !value;
        }
    },

    // ---------- Mini-Check-in ----------
    checkinHint(field) {
        const v = this.s.checkin[field];
        return v ? CHECKIN_HINTS[field][v - 1] : 'Tippe zum Wählen';
    },

    async setCheckin(field, value) {
        const previous = this.s.checkin[field];
        const next = previous === value ? null : value;
        this.s.checkin[field] = next;
        try {
            await api('put', '/vitals/today', { [field]: next });
        } catch {
            this.s.checkin[field] = previous;
        }
    },

    // ---------- Overlays ----------
    open(name) {
        this.returnFocus = document.activeElement;
        this.overlay = name;
        document.documentElement.classList.add('overflow-hidden');
        this.$nextTick(() => {
            const target = this.$root.querySelector(`[data-overlay="${name}"] [data-autofocus]`);
            target?.focus();
        });
    },

    close() {
        if (this.overlay === 'breath') {
            this.stopBreathCycle();
        }
        this.overlay = null;
        document.documentElement.classList.remove('overflow-hidden');
        this.returnFocus?.focus?.();
    },

    // ---------- Aufschiebe-Timer ----------
    startTimer(minutes) {
        this.timerTotal = minutes * 60;
        this.timerStart = Date.now();
        this.open('timer');
    },

    get timerElapsed() {
        return this.timerStart ? Math.min(this.timerTotal, (this.now - this.timerStart) / 1000) : 0;
    },

    get timerRemaining() {
        return Math.max(0, this.timerTotal - this.timerElapsed);
    },

    get timerDone() {
        return this.timerRemaining <= 0;
    },

    get timerOffset() {
        const circumference = 2 * Math.PI * 90;
        return circumference * (this.timerElapsed / this.timerTotal);
    },

    get delayMinutes() {
        return Math.max(1, Math.round(this.timerElapsed / 60));
    },

    async timerResisted() {
        if (this.busy) return;
        this.busy = true;
        try {
            const res = await api('post', '/smoke-logs', { type: 'postponed_success', delay_minutes: this.delayMinutes });
            this.s = res.summary;
            this.close();
            toast('Geschafft – das Verlangen ist vorbei. Das zählt.');
        } finally {
            this.busy = false;
        }
    },

    async timerSmoked() {
        await this.logCigarette('after_timer', this.delayMinutes);
    },

    // ---------- Zigarette eintragen ----------
    async logCigarette(context = 'default', delay = null) {
        if (this.busy) return;
        this.busy = true;
        try {
            const res = await api('post', '/smoke-logs', { type: 'smoked', delay_minutes: delay });
            this.log = res.log;
            this.s = res.summary;
            this.logTrigger = null;
            this.logIntensity = null;
            this.logContext = this.corridor.smoke_free_day ? 'smoke_free' : context;
            this.overlay = null;
            this.open('log');
        } finally {
            this.busy = false;
        }
    },

    get logText() {
        return (
            {
                smoke_free: 'Ein Ausrutscher beendet deinen rauchfreien Tag nicht. Du kannst jederzeit neu ansetzen.',
                after_timer: 'Kein Problem. Du hast dir Zeit genommen – und bleibst im Gespräch mit dir selbst.',
            }[this.logContext] ?? 'Du behältst den Überblick – mehr braucht es nicht.'
        );
    },

    toggleTrigger(key) {
        this.logTrigger = this.logTrigger === key ? null : key;
    },

    toggleIntensity(level) {
        this.logIntensity = this.logIntensity === level ? null : level;
    },

    async finishLog() {
        if (this.log && (this.logTrigger || this.logIntensity)) {
            await api('patch', `/smoke-logs/${this.log.id}`, { trigger: this.logTrigger, intensity: this.logIntensity });
        }
        this.log = null;
        this.close();
    },

    async undoLog() {
        if (!this.log) return this.close();
        const res = await api('delete', `/smoke-logs/${this.log.id}`);
        this.s = res.summary;
        this.log = null;
        this.close();
        toast('Eintrag zurückgenommen.');
    },

    // ---------- Atem-Reset ----------
    openBreath() {
        this.breathStep = 'intro';
        this.breathSession = null;
        this.open('breath');
    },

    startBreath() {
        this.breathStep = 'run';
        this.breathStart = Date.now();
        this.now = Date.now();
        this.breathPhase = 'out';
        this.$nextTick(() => requestAnimationFrame(() => this.cycleBreath('in')));
    },

    cycleBreath(phase) {
        this.breathPhase = phase;
        const ms = (phase === 'in' ? this.inhale : this.exhale) * 1000;
        this.breathTimeout = setTimeout(() => {
            if (this.breathStep === 'run') this.cycleBreath(phase === 'in' ? 'out' : 'in');
        }, ms);
    },

    stopBreathCycle() {
        clearTimeout(this.breathTimeout);
        this.breathTimeout = null;
    },

    get breathElapsed() {
        return this.breathStart ? (this.now - this.breathStart) / 1000 : 0;
    },

    get breathRemaining() {
        return Math.max(0, this.breathDur - this.breathElapsed);
    },

    get bodyImpulse() {
        return BODY_IMPULSES[Math.floor(this.breathElapsed / 20) % BODY_IMPULSES.length];
    },

    get phaseSeconds() {
        return this.breathPhase === 'in' ? this.inhale : this.exhale;
    },

    async finishBreath(completed) {
        if (this.breathSaving || this.breathStep !== 'run') return;
        this.breathSaving = true;
        this.stopBreathCycle();
        const duration = Math.min(this.breathDur, Math.round(this.breathElapsed));
        this.breathStep = 'done';
        try {
            const res = await api('post', '/breathing-sessions', {
                planned_seconds: this.breathDur,
                duration_seconds: duration,
                completed,
            });
            this.breathSession = res.session;
            this.s = res.summary;
        } finally {
            this.breathSaving = false;
        }
    },

    async rateBreath(feeling) {
        if (this.breathSession) {
            await api('patch', `/breathing-sessions/${this.breathSession.id}`, { feeling });
        }
        this.close();
        toast('Danke – dein Körper hat kurz Pause gemacht.');
    },
});
