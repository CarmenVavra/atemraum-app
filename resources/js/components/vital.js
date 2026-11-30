import { api, toast, confirmDialog } from '../helpers';

const SERIES_STYLE = {
    sleep_quality: { color: 'rgb(var(--pri))', dash: '' },
    energy_level: { color: 'rgb(var(--acc))', dash: '' },
    breathing_comfort: { color: 'rgb(var(--text2))', dash: '6 5' },
};

export default (initial) => ({
    range: 14,
    series: initial.series,
    active: { sleep_quality: true, energy_level: true, breathing_comfort: true },
    showBp: initial.showBp,
    today: initial.today,
    checkups: initial.checkups,
    questions: initial.questions,
    newQuestion: '',
    bpForm: { systolic_bp: initial.today?.systolic_bp ?? '', diastolic_bp: initial.today?.diastolic_bp ?? '', resting_heart_rate: initial.today?.resting_heart_rate ?? '' },
    bpOpen: false,
    newCheckup: { title: '', description: '', due_date: '' },
    checkupOpen: false,
    editCheckup: null,

    style(key) {
        return SERIES_STYLE[key];
    },

    get current() {
        return this.series[this.range];
    },

    average(key) {
        const avg = this.current[key].average;
        return avg === null ? '–' : String(avg).replace('.', ',');
    },

    /** SVG-Pfad (viewBox 0 0 300 150, Skala 1–5) – Lücken unterbrechen die Linie. */
    path(key) {
        const values = this.current[key].values;
        const n = values.length;
        let d = '';
        let pen = false;
        values.forEach((v, i) => {
            if (v === null) {
                pen = false;
                return;
            }
            const x = n > 1 ? (i / (n - 1)) * 300 : 150;
            const y = 140 - ((v - 1) / 4) * 130;
            d += `${pen ? 'L' : 'M'}${x.toFixed(1)},${y.toFixed(1)} `;
            pen = true;
        });
        return d.trim();
    },

    lastPoint(key) {
        const values = this.current[key].values;
        for (let i = values.length - 1; i >= 0; i--) {
            if (values[i] !== null) {
                return { x: (i / (values.length - 1)) * 300, y: 140 - ((values[i] - 1) / 4) * 130 };
            }
        }
        return null;
    },

    async toggleBp() {
        this.showBp = !this.showBp;
        await api('put', '/settings', { show_blood_pressure: this.showBp });
    },

    async saveBp() {
        const payload = {};
        for (const [k, v] of Object.entries(this.bpForm)) {
            payload[k] = v === '' || v === null ? null : Number(v);
        }
        try {
            const res = await api('put', '/vitals/today', payload);
            this.today = res.data;
            this.bpOpen = false;
            toast('Gespeichert – gut, dass du auf dich achtest.');
            setTimeout(() => window.location.reload(), 900);
        } catch {
            /* Hinweis kommt aus api() */
        }
    },

    checkupLabel(c) {
        return (
            {
                done: 'Erledigt',
                due: `Termin ${c.due_label}`,
                reminder: 'Erinnerung gesetzt',
                open: 'Erinnerung setzen',
            }[c.status] ?? ''
        );
    },

    async checkupAction(c) {
        if (c.status === 'open') {
            Object.assign(c, (await api('patch', `/checkups/${c.id}`, { reminder_set: true })).data);
            toast('Erinnerung gesetzt – du findest sie hier in der Vorsorge.');
            return;
        }
        this.editCheckup = { ...c, due_date: c.due_date ?? '', notes: c.notes ?? '' };
    },

    async saveCheckup() {
        const c = this.editCheckup;
        const res = await api('patch', `/checkups/${c.id}`, { due_date: c.due_date || null, notes: c.notes || null, description: c.description });
        const index = this.checkups.findIndex((x) => x.id === c.id);
        this.checkups[index] = res.data;
        this.editCheckup = null;
        toast('Vorsorge aktualisiert.');
    },

    async markCheckupDone(done) {
        const c = this.editCheckup;
        const res = await api('patch', `/checkups/${c.id}`, { done });
        const index = this.checkups.findIndex((x) => x.id === c.id);
        this.checkups[index] = res.data;
        this.editCheckup = null;
        toast(done ? 'Als erledigt markiert. Gut gemacht.' : 'Wieder offen.');
    },

    async deleteCheckup() {
        const c = this.editCheckup;
        const ok = await confirmDialog({ title: `„${c.title}“ entfernen?`, message: 'Der Eintrag verschwindet aus deiner Vorsorge-Liste.', confirmLabel: 'Entfernen' });
        if (!ok) return;
        await api('delete', `/checkups/${c.id}`);
        this.checkups = this.checkups.filter((x) => x.id !== c.id);
        this.editCheckup = null;
    },

    async addCheckup() {
        if (!this.newCheckup.title.trim()) return;
        const res = await api('post', '/checkups', { ...this.newCheckup, due_date: this.newCheckup.due_date || null });
        this.checkups.push(res.data);
        this.newCheckup = { title: '', description: '', due_date: '' };
        this.checkupOpen = false;
        toast('Vorsorge-Thema hinzugefügt.');
    },

    async addQuestion() {
        const question = this.newQuestion.trim();
        if (!question) return;
        const res = await api('post', '/doctor-questions', { question });
        this.questions.push(res.data);
        this.newQuestion = '';
    },

    async toggleQuestion(q) {
        q.done = !q.done;
        try {
            await api('patch', `/doctor-questions/${q.id}`, { done: q.done });
        } catch {
            q.done = !q.done;
        }
    },

    async deleteQuestion(q) {
        const ok = await confirmDialog({ title: 'Frage entfernen?', message: q.question, confirmLabel: 'Entfernen' });
        if (!ok) return;
        await api('delete', `/doctor-questions/${q.id}`);
        this.questions = this.questions.filter((x) => x.id !== q.id);
    },
});
