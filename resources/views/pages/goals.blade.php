@php
    use App\Services\ReductionMetricsService as Metrics;
    use App\Services\SmokeFreeWindowService as Win;
@endphp
<x-app-layout title="Ziele & Einstellungen">
<div x-data="goalsPage(@js(compact('settings', 'suggestion', 'windows', 'goals')))">
    <header class="mb-5">
        <h1 class="page-title">Ziele &amp; Einstellungen</h1>
        <p class="mt-1 text-ink2">Du bestimmst das Tempo. Alles lässt sich jederzeit ändern.</p>
    </header>

    <div class="card-grid">
        {{-- Start der Reduktion --}}
        <section id="start" class="card" style="grid-column: 1 / -1" aria-labelledby="start-title">
            <h2 id="start-title" class="card-title">Start der Reduktion</h2>
            <p class="mt-1 text-ink2" x-text="startStatus" aria-live="polite"></p>
            <p class="mt-2 text-[15px] text-ink2">Ersparnis, rauchfreie Inseln und „Zeit für dich“ zählen erst ab deinem Start. Deine Einträge bleiben immer erhalten.</p>

            <div class="mt-4 flex flex-wrap items-end gap-3">
                <button type="button" class="btn-pri min-h-[48px]" x-show="!settings.reduction_started" x-on:click="startNow()">Jetzt starten</button>
                <button type="button" class="btn-outline min-h-[48px]" x-show="settings.reduction_started" x-on:click="restartNow()">Neu beginnen ab jetzt</button>
                <form class="flex flex-wrap items-end gap-2" x-on:submit.prevent="planStart()">
                    <div>
                        <label for="start-date" class="label">Oder an einem Tag starten</label>
                        <input id="start-date" type="date" class="input !w-[190px]" x-model="startDate" x-bind:min="today" x-bind:max="maxDate">
                    </div>
                    <button type="submit" class="btn-outline min-h-[48px] disabled:opacity-40" x-bind:disabled="!startDate">Start planen</button>
                </form>
                <button type="button" class="btn-ghost min-h-[48px] !text-ink2" x-show="settings.reduction_started_at" x-on:click="resetStart()">Zurück in die Vorbereitung</button>
            </div>
        </section>

        {{-- Ausgangspunkt --}}
        <x-card title="Mein Ausgangspunkt">
            <div class="mt-4 space-y-4">
                <div class="flex items-center justify-between gap-3">
                    <div><p class="font-semibold">Zigaretten pro Tag</p><p class="text-[14px] text-ink2">früher, vor Atemraum</p></div>
                    <x-stepper label="Zigaretten pro Tag" value="settings.baseline_daily_cigarettes" minus="step('baseline_daily_cigarettes', -1, 1, 40)" plus="step('baseline_daily_cigarettes', 1, 1, 40)"/>
                </div>
                <div class="flex items-center justify-between gap-3">
                    <div><p class="font-semibold">Packungspreis</p><p class="text-[14px] text-ink2">pro Packung</p></div>
                    <x-stepper label="Packungspreis" value="decimal(settings.pack_price) + ' €'" minus="step('pack_price', -0.1, 0.5, 50, 2)" plus="step('pack_price', 0.1, 0.5, 50, 2)"/>
                </div>
                <div class="flex items-center justify-between gap-3">
                    <div><p class="font-semibold">Stück pro Packung</p><p class="text-[14px] text-ink2">meist 19 oder 20</p></div>
                    <x-stepper label="Stück pro Packung" value="settings.cigarettes_per_pack" minus="step('cigarettes_per_pack', -1, 10, 30)" plus="step('cigarettes_per_pack', 1, 10, 30)"/>
                </div>
                <div class="flex items-center justify-between gap-3">
                    <label for="wake" class="font-semibold">Aufstehzeit<span class="block text-[14px] font-normal text-ink2">für „Zeit bis zur ersten Zigarette“</span></label>
                    <input id="wake" type="time" class="input !w-[140px]" x-model="settings.wake_time" x-on:change="pending.wake_time = settings.wake_time; flush()">
                </div>
            </div>
            <p class="tile mt-4 text-[15px] text-ink2">Eine Zigarette kostet dich ca. <strong class="text-ink" x-text="euro(pricePerCigarette)"></strong></p>
            <p class="mt-3 text-[15px] text-ink2">Bisher gespart: <strong class="text-ink">{{ Metrics::formatEuro($totals['money_saved']) }}</strong> · Zeit für dich (geschätzt): <strong class="text-ink">{{ Win::formatDuration($totals['minutes_gained']) }}</strong></p>
            <p class="mt-1 text-[14px] text-ink2">Schätzwert: (Ausgangswert − tatsächlich gerauchte) × Preis pro Zigarette an jedem Tag, an dem du Atemraum genutzt hast; Zeit als grober Richtwert von 5 Min. je ausgelassener Zigarette.</p>
        </x-card>

        {{-- Tageslimit --}}
        <x-card title="Tageslimit">
            <div class="mt-3 flex items-center justify-between gap-3">
                <p class="flex items-baseline gap-2"><span class="text-[52px] font-light leading-none" x-text="settings.daily_limit"></span><span class="text-ink2">pro Tag</span></p>
                <div class="flex gap-2" role="group" aria-label="Tageslimit">
                    <button type="button" class="btn-outline !w-12 !px-0 min-h-[48px]" aria-label="Tageslimit verringern" x-on:click="step('daily_limit', -1, 1, settings.baseline_daily_cigarettes)"><x-app-icon name="minus" size="20"/></button>
                    <button type="button" class="btn-outline !w-12 !px-0 min-h-[48px]" aria-label="Tageslimit erhöhen" x-on:click="step('daily_limit', 1, 1, settings.baseline_daily_cigarettes)"><x-app-icon name="plus" size="20"/></button>
                </div>
            </div>
            <div x-show="suggestion" x-cloak class="mt-4 rounded-[16px] bg-pri-soft p-4">
                <p>Vorschlag für nächste Woche: <strong class="text-pri"><span x-text="suggestion"></span> pro Tag</strong>. Nur, wenn es sich gut anfühlt.</p>
                <div class="mt-3 flex flex-wrap gap-2">
                    <button type="button" class="btn-pri min-h-[48px]" x-on:click="suggestionAction('accept')">Übernehmen</button>
                    <button type="button" class="btn-outline min-h-[48px]" x-on:click="suggestionAction('snooze')">Nicht jetzt</button>
                </div>
            </div>
            <p class="mt-4 text-[15px] text-ink2">An schweren Tagen gibt es einen sanften Puffer von +2 – ohne schlechtes Gewissen.</p>
        </x-card>

        {{-- Rauchfreie Zeitfenster --}}
        <x-card title="Rauchfreie Zeitfenster" subtitle="Diese Inseln möchtest du dir täglich gönnen.">
            <ul class="mt-4 space-y-3">
                <template x-for="w in windows" :key="w.id">
                    <li class="tile flex min-h-[64px] items-center justify-between gap-2">
                        <div class="min-w-0 flex-1">
                            <p class="font-semibold" x-text="w.label"></p>
                            <p class="text-[14px] text-ink2" x-text="w.description"></p>
                        </div>
                        <button type="button" class="btn-ghost !w-[44px] !px-0 !text-ink2" x-on:click="deleteWindow(w)" x-bind:aria-label="'Zeitfenster entfernen: ' + w.label"><x-app-icon name="trash" size="20"/></button>
                        <button type="button" role="switch" class="switch" x-bind:aria-checked="w.is_active ? 'true' : 'false'" x-on:click="toggleWindow(w)" x-bind:aria-label="w.label + ' aktiv'"><span></span></button>
                    </li>
                </template>
            </ul>
            <button type="button" class="btn-ghost mt-3 w-full min-h-[48px] border-[1.5px] border-dashed border-sage" x-on:click="sheet = 'window'">
                <x-app-icon name="plus" size="20"/> Neues Zeitfenster anlegen
            </button>
        </x-card>

        {{-- Darstellung --}}
        <x-card title="Darstellung">
            <div class="segmented mt-4" role="radiogroup" aria-label="Darstellung">
                <button type="button" role="radio" x-bind:aria-checked="settings.theme === 'dark' ? 'true' : 'false'" x-on:click="setTheme('dark')">Dunkel</button>
                <button type="button" role="radio" x-bind:aria-checked="settings.theme === 'light' ? 'true' : 'false'" x-on:click="setTheme('light')">Hell</button>
            </div>
            <p class="mt-4 text-[15px] text-ink2">Dunkel ist voreingestellt – schonend für die Augen am Abend.</p>
            <a href="{{ route('profile.edit') }}" class="link-pri mt-2">Konto &amp; Passwort <x-app-icon name="arrow" size="20"/></a>
        </x-card>

        {{-- Wunsch-Töpfe --}}
        <section id="wunsch-toepfe" class="card" style="grid-column: 1 / -1" aria-labelledby="pots-title">
            <h2 id="pots-title" class="card-title">Wunsch-Töpfe</h2>
            <p class="hint mt-1">Der oberste Topf ist aktiv und wird zuerst gefüllt. Mit den Pfeilen änderst du die Reihenfolge.</p>
            <div class="mt-4 grid gap-3 tablet:grid-cols-2 desk:grid-cols-3">
                <template x-for="(goal, index) in goals" :key="goal.id">
                    <article class="rounded-tile border bg-surface2 p-4" x-bind:class="goal.active ? 'border-pri' : 'border-line'">
                        <div class="flex items-start justify-between gap-2">
                            <div>
                                <h3 class="text-[19px] font-semibold" x-text="goal.title"></h3>
                                <span x-show="goal.active" class="mt-1 inline-flex h-7 items-center rounded-full bg-pri-soft px-3 text-[14px] font-semibold text-pri">Aktiv</span>
                            </div>
                            <div class="flex gap-1.5">
                                <button type="button" class="btn-outline !w-11 !px-0 disabled:opacity-30" x-bind:disabled="index === 0" x-on:click="moveGoal(goal, 'up')" x-bind:aria-label="goal.title + ' nach oben'"><x-app-icon name="up" size="20"/></button>
                                <button type="button" class="btn-outline !w-11 !px-0 disabled:opacity-30" x-bind:disabled="index === goals.length - 1" x-on:click="moveGoal(goal, 'down')" x-bind:aria-label="goal.title + ' nach unten'"><x-app-icon name="down" size="20"/></button>
                            </div>
                        </div>
                        <div class="progress mt-4" style="height: 12px" role="progressbar" x-bind:aria-label="'Fortschritt ' + goal.title" aria-valuemin="0" aria-valuemax="100" x-bind:aria-valuenow="goal.percent">
                            <span class="bg-pri" x-bind:style="'width:' + Math.min(100, goal.percent) + '%'"></span>
                        </div>
                        <div class="mt-2 flex items-center justify-between gap-2">
                            <p><strong x-text="euro(goal.saved)"></strong> <span class="text-ink2">von <span x-text="euro(goal.target)"></span></span></p>
                            <span class="font-semibold text-pri" x-text="goal.percent + ' %'"></span>
                        </div>
                        <button type="button" class="btn-ghost mt-1 !min-h-[44px] !px-2 !text-ink2 text-[15px]" x-on:click="deleteGoal(goal)" x-bind:aria-label="'Wunsch-Topf entfernen: ' + goal.title"><x-app-icon name="trash" size="18"/> Entfernen</button>
                    </article>
                </template>
            </div>
            <p x-show="goals.length === 0" class="mt-2 text-ink2">Noch kein Wunsch-Topf. Was möchtest du dir vom Gesparten gönnen?</p>
            <button type="button" class="btn-ghost mt-4 w-full min-h-[56px] border-[1.5px] border-dashed border-sage text-[17px]" x-on:click="sheet = 'goal'">
                <x-app-icon name="plus" size="20"/> Neuen Wunsch-Topf anlegen
            </button>
        </section>
    </div>

    {{-- Sheet: neuer Wunsch-Topf --}}
    <x-sheet show="sheet === 'goal'" close="sheet = null" title="Neuer Wunsch-Topf" label-id="goal-sheet-title">
        <form x-on:submit.prevent="addGoal()" class="space-y-5">
            <div>
                <label for="goal-title" class="label">Wofür sparst du?</label>
                <input id="goal-title" type="text" maxlength="80" class="input" placeholder="z. B. Konzertkarten" x-model="newGoal.title">
            </div>
            <div class="flex items-center justify-between gap-3">
                <span class="font-semibold">Zielbetrag</span>
                <x-stepper label="Zielbetrag" value="euro(newGoal.target_amount)" minus="stepGoalTarget(-10)" plus="stepGoalTarget(10)" class="[&_output]:min-w-[110px]"/>
            </div>
            <button type="submit" class="btn-pri w-full min-h-[56px] disabled:opacity-40" x-bind:disabled="!newGoal.title.trim()">Topf anlegen</button>
        </form>
    </x-sheet>

    {{-- Sheet: neues Zeitfenster --}}
    <x-sheet show="sheet === 'window'" close="sheet = null" title="Neues rauchfreies Zeitfenster" label-id="window-sheet-title">
        <form x-on:submit.prevent="addWindow()" class="space-y-5">
            <div>
                <label for="win-label" class="label">Name</label>
                <input id="win-label" type="text" maxlength="80" class="input" placeholder="z. B. Mittagspause" x-model="newWindow.label">
            </div>
            <div class="segmented" role="radiogroup" aria-label="Art des Zeitfensters">
                <button type="button" role="radio" x-bind:aria-checked="newWindow.mode === 'time' ? 'true' : 'false'" x-on:click="newWindow.mode = 'time'">Uhrzeit</button>
                <button type="button" role="radio" x-bind:aria-checked="newWindow.mode === 'wake' ? 'true' : 'false'" x-on:click="newWindow.mode = 'wake'">Nach dem Aufstehen</button>
            </div>
            <div x-show="newWindow.mode === 'time'" class="grid grid-cols-2 gap-3">
                <div>
                    <label for="win-start" class="label">Von</label>
                    <input id="win-start" type="time" class="input" x-model="newWindow.start_time">
                </div>
                <div>
                    <label for="win-end" class="label">Bis <span class="font-normal text-ink2">(leer = Schlafengehen)</span></label>
                    <input id="win-end" type="time" class="input" x-model="newWindow.end_time">
                </div>
            </div>
            <div x-show="newWindow.mode === 'wake'">
                <label for="win-wake" class="label">Minuten nach dem Aufstehen</label>
                <input id="win-wake" type="number" min="5" max="240" step="5" class="input" x-model.number="newWindow.after_wake_minutes">
            </div>
            <fieldset>
                <legend class="label">Wochentage</legend>
                <div class="grid grid-cols-7 gap-1.5">
                    <template x-for="[day, short] in weekdays" :key="day">
                        <button type="button" class="min-h-[44px] rounded-chip border-[1.5px] font-semibold"
                                x-bind:class="newWindow.weekdays.includes(day) ? 'bg-pri-soft border-pri text-pri' : 'border-sage text-ink'"
                                x-bind:aria-pressed="newWindow.weekdays.includes(day) ? 'true' : 'false'" x-on:click="toggleWeekday(day)" x-text="short"></button>
                    </template>
                </div>
            </fieldset>
            <button type="submit" class="btn-pri w-full min-h-[56px] disabled:opacity-40" x-bind:disabled="!windowValid">Zeitfenster anlegen</button>
        </form>
    </x-sheet>
</div>
</x-app-layout>
