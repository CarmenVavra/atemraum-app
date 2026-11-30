@php
    use App\Services\SmokeFreeWindowService as Win;
    $spark = function (array $values, int $w = 110, int $h = 36): string {
        if (count($values) < 2) {
            return '';
        }
        $min = min($values) - 2;
        $max = max($values) + 2;
        $n = count($values);
        return collect($values)->map(fn ($v, $i) => round($i / ($n - 1) * $w, 1).','.round($h - ($v - $min) / max(1, $max - $min) * $h, 1))->implode(' ');
    };
    $bp = $bloodPressure;
    $initial = [
        'series' => $series,
        'showBp' => $settings->show_blood_pressure,
        'today' => $today ? (new \App\Http\Resources\VitalLogResource($today))->resolve() : null,
        'checkups' => $checkups,
        'questions' => $questions,
    ];
@endphp
<x-app-layout title="Vital 50+">
<div x-data="vitalPage(@js($initial))">
    <header class="mb-5">
        <h1 class="page-title">Vital 50+</h1>
        <p class="mt-1 text-ink2">Wie dein Körper sich erholt – und was ansteht.</p>
    </header>

    <div class="card-grid">
        {{-- Verlauf --}}
        <section class="card" style="grid-column: 1 / -1" aria-labelledby="trend-title">
            <div class="flex flex-wrap items-center justify-between gap-3">
                <h2 id="trend-title" class="card-title">Verlauf</h2>
                <div class="segmented w-[220px]" role="group" aria-label="Zeitraum">
                    <button type="button" x-bind:aria-pressed="range === 14 ? 'true' : 'false'" x-on:click="range = 14">14 Tage</button>
                    <button type="button" x-bind:aria-pressed="range === 30 ? 'true' : 'false'" x-on:click="range = 30">30 Tage</button>
                </div>
            </div>
            <div class="mt-4 flex flex-wrap gap-2" role="group" aria-label="Linien ein- und ausblenden">
                <template x-for="key in ['sleep_quality', 'energy_level', 'breathing_comfort']" :key="key">
                    <button type="button" class="inline-flex min-h-[44px] items-center gap-2 rounded-chip border-[1.5px] px-3 font-semibold"
                            x-bind:class="active[key] ? 'border-sage text-ink' : 'border-line text-ink2 opacity-70'"
                            x-bind:aria-pressed="active[key] ? 'true' : 'false'" x-on:click="active[key] = !active[key]">
                        <svg width="22" height="6" aria-hidden="true"><line x1="1" y1="3" x2="21" y2="3" stroke-width="2.5" stroke-linecap="round" x-bind:stroke="style(key).color" x-bind:stroke-dasharray="style(key).dash"/></svg>
                        <span x-text="current[key].label"></span>
                        <span class="font-normal text-ink2">Ø <span x-text="average(key)"></span></span>
                    </button>
                </template>
            </div>
            <div class="mt-4 flex gap-2">
                <div class="flex h-[190px] flex-col justify-between py-[3px] text-[14px] text-ink2" aria-hidden="true"><span>5</span><span>3</span><span>1</span></div>
                <svg viewBox="0 0 300 150" preserveAspectRatio="none" class="h-[190px] flex-1 overflow-visible" role="img"
                     x-bind:aria-label="'Verlauf der letzten ' + range + ' Tage. Durchschnitt Schlaf ' + average('sleep_quality') + ', Energie ' + average('energy_level') + ', Atemgefühl ' + average('breathing_comfort')">
                    <line x1="0" y1="10" x2="300" y2="10" stroke="rgb(var(--line))" stroke-width="1" vector-effect="non-scaling-stroke"/>
                    <line x1="0" y1="75" x2="300" y2="75" stroke="rgb(var(--line))" stroke-width="1" vector-effect="non-scaling-stroke"/>
                    <line x1="0" y1="140" x2="300" y2="140" stroke="rgb(var(--line))" stroke-width="1" vector-effect="non-scaling-stroke"/>
                    {{-- Alpine x-for funktioniert nicht innerhalb von SVG – daher je Serie ein eigener Pfad --}}
                    @foreach(['breathing_comfort', 'energy_level', 'sleep_quality'] as $key)
                        <path x-show="active.{{ $key }}" fill="none" stroke-width="2.5" stroke-linejoin="round" stroke-linecap="round" vector-effect="non-scaling-stroke"
                              x-bind:d="path('{{ $key }}')" x-bind:stroke="style('{{ $key }}').color" x-bind:stroke-dasharray="style('{{ $key }}').dash"/>
                    @endforeach
                </svg>
            </div>
            <div class="ml-6 mt-1 flex justify-between text-[14px] text-ink2"><span x-text="'vor ' + range + ' Tagen'"></span><span>heute</span></div>
            <p class="mt-4 rounded-[16px] bg-pri-soft p-4">{{ $trendSentence }}</p>
        </section>

        {{-- Regeneration --}}
        <x-card title="Regeneration">
            <p class="hint mt-1">Aktuelle Insel: <strong class="text-ink">{{ Win::formatDuration($islandMinutes) }}</strong></p>
            <ul class="mt-4 space-y-5">
                @foreach($milestones as $m)
                    @php($reached = $islandMinutes >= $m['minutes'])
                    <li class="flex gap-3">
                        <span class="mt-0.5 flex h-8 w-8 shrink-0 items-center justify-center rounded-full border-[1.5px] {{ $reached ? 'bg-pri border-pri text-on-pri' : 'border-sage' }}" aria-hidden="true">
                            @if($reached)<x-app-icon name="check" size="18" stroke="2.6"/>@endif
                        </span>
                        <div class="flex-1">
                            <div class="flex flex-wrap justify-between gap-x-2"><strong>{{ $m['label'] }}</strong><span class="text-[14px] text-ink2">{{ $reached ? 'erreicht' : 'noch '.Win::formatDuration($m['minutes'] - $islandMinutes) }}</span></div>
                            <p class="text-[15px] text-ink2">{{ $m['text'] }}</p>
                            <x-progress class="mt-2" :height="8" :percent="min(100, $islandMinutes / $m['minutes'] * 100)" :label="$m['label'].' – Fortschritt'"/>
                        </div>
                    </li>
                @endforeach
            </ul>
            <p class="mt-5 text-[14px] text-ink2">Allgemeine Orientierung für rauchfreie Spannen – kein medizinischer Rat.</p>
        </x-card>

        {{-- Blutdruck & Ruhepuls --}}
        <x-card title="Blutdruck & Ruhepuls" subtitle="Optional – nur wenn du magst.">
            <x-slot:action>
                <button type="button" role="switch" class="switch" x-bind:aria-checked="showBp ? 'true' : 'false'" x-on:click="toggleBp()" aria-label="Blutdruck & Ruhepuls anzeigen"><span></span></button>
            </x-slot:action>
            <div x-show="showBp" x-cloak>
                <div class="mt-4 grid gap-3">
                    <div class="tile flex items-center justify-between gap-3 !p-4">
                        <div>
                            <p class="text-[15px] text-ink2">Blutdruck</p>
                            <p class="text-[26px] font-semibold">{{ $bp['latest']['systolic'] ?? '–' }} / {{ $bp['latest']['diastolic'] ?? '–' }}</p>
                            <p class="text-[14px] text-ink2">mmHg · zuletzt gemessen{{ $bp['latest'] ? ' am '.\Illuminate\Support\Carbon::parse($bp['latest']['date'])->locale('de')->translatedFormat('j. M') : '' }}</p>
                        </div>
                        @if(count($bp['systolic']) > 1)
                            <svg width="110" height="40" viewBox="-2 -2 114 40" aria-hidden="true">
                                <polyline fill="none" stroke="rgb(var(--acc))" stroke-width="2" points="{{ $spark($bp['systolic']) }}"/>
                                <polyline fill="none" stroke="rgb(var(--text2))" stroke-width="2" stroke-dasharray="4 3" points="{{ $spark($bp['diastolic']) }}"/>
                            </svg>
                        @endif
                    </div>
                    <div class="tile flex items-center justify-between gap-3 !p-4">
                        <div>
                            <p class="text-[15px] text-ink2">Ruhepuls</p>
                            <p class="text-[26px] font-semibold">{{ $bp['latest']['pulse'] ?? '–' }}</p>
                            <p class="text-[14px] text-ink2">Schläge pro Minute</p>
                        </div>
                        @if(count($bp['pulse']) > 1)
                            <svg width="110" height="40" viewBox="-2 -2 114 40" aria-hidden="true">
                                <polyline fill="none" stroke="rgb(var(--pri))" stroke-width="2" points="{{ $spark($bp['pulse']) }}"/>
                            </svg>
                        @endif
                    </div>
                </div>
                <button type="button" class="btn-outline mt-4 w-full min-h-[48px]" x-on:click="bpOpen = true">Werte von heute eintragen</button>
                <p class="mt-4 text-[14px] text-ink2">Diese Werte dienen deinem Überblick, nicht der Diagnose. Besprich sie mit deinem Ärzteteam.</p>
            </div>
        </x-card>

        {{-- Vorsorge --}}
        <x-card title="Vorsorge">
            <ul class="mt-4 space-y-3">
                <template x-for="c in checkups" :key="c.id">
                    <li class="tile flex min-h-[68px] items-center justify-between gap-3">
                        <div class="min-w-0">
                            <p class="font-semibold" x-text="c.title"></p>
                            <p class="text-[15px] text-ink2" x-text="c.status === 'done' && c.done_label ? (c.description ? c.description + ' · ' : '') + 'erledigt am ' + c.done_label : c.description"></p>
                            <p class="text-[14px] text-ink2 italic" x-show="c.notes" x-text="c.notes"></p>
                        </div>
                        <button type="button" class="min-h-[44px] shrink-0 rounded-chip border-[1.5px] px-3 text-[15px] font-semibold"
                                x-bind:class="c.status === 'due' ? 'border-pri text-pri bg-pri-soft' : (c.status === 'done' ? 'border-line text-ink2' : 'border-sage text-ink')"
                                x-on:click="checkupAction(c)" x-text="checkupLabel(c)"
                                x-bind:aria-label="c.title + ': ' + checkupLabel(c) + ' – bearbeiten'"></button>
                    </li>
                </template>
            </ul>
            <button type="button" class="btn-ghost mt-3 w-full min-h-[48px] border-[1.5px] border-dashed border-sage" x-on:click="checkupOpen = true">
                <x-app-icon name="plus" size="20"/> Vorsorge-Thema hinzufügen
            </button>
        </x-card>

        {{-- Fragen an das Ärzteteam --}}
        <x-card title="Fragen an das Ärzteteam" subtitle="Notiere, was du beim nächsten Termin klären willst.">
            <ul class="mt-4 space-y-1">
                <template x-for="q in questions" :key="q.id">
                    <li class="flex items-center gap-2">
                        <button type="button" role="checkbox" class="flex min-h-[44px] flex-1 items-center gap-3 rounded-chip px-1 text-left"
                                x-bind:aria-checked="q.done ? 'true' : 'false'" x-on:click="toggleQuestion(q)">
                            <span class="flex h-[30px] w-[30px] shrink-0 items-center justify-center rounded-[8px] border-[1.5px]"
                                  x-bind:class="q.done ? 'bg-pri border-pri text-on-pri' : 'border-sage'" aria-hidden="true">
                                <x-app-icon name="check" size="18" stroke="2.6" x-show="q.done"/>
                            </span>
                            <span x-bind:class="q.done && 'line-through text-ink2'" x-text="q.question"></span>
                        </button>
                        <button type="button" class="btn-ghost !w-[44px] !px-0 !text-ink2" x-on:click="deleteQuestion(q)" x-bind:aria-label="'Frage entfernen: ' + q.question">
                            <x-app-icon name="trash" size="20"/>
                        </button>
                    </li>
                </template>
            </ul>
            <form class="mt-4 flex gap-2" x-on:submit.prevent="addQuestion()">
                <label for="new-question" class="sr-only">Neue Frage</label>
                <input id="new-question" type="text" class="input flex-1" maxlength="500" placeholder="Neue Frage notieren …" x-model="newQuestion">
                <button type="submit" class="btn-pri min-h-[48px] disabled:opacity-40" x-bind:disabled="!newQuestion.trim()">Hinzufügen</button>
            </form>
        </x-card>
    </div>

    {{-- Sheet: Blutdruck eintragen --}}
    <x-sheet show="bpOpen" close="bpOpen = false" title="Werte von heute" label-id="bp-title">
        <form x-on:submit.prevent="saveBp()" class="space-y-4">
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label for="sys" class="label">Systolisch</label>
                    <input id="sys" type="number" inputmode="numeric" min="60" max="260" class="input" x-model="bpForm.systolic_bp" placeholder="z. B. 128">
                </div>
                <div>
                    <label for="dia" class="label">Diastolisch</label>
                    <input id="dia" type="number" inputmode="numeric" min="30" max="160" class="input" x-model="bpForm.diastolic_bp" placeholder="z. B. 82">
                </div>
            </div>
            <div>
                <label for="pulse" class="label">Ruhepuls (Schläge pro Minute)</label>
                <input id="pulse" type="number" inputmode="numeric" min="30" max="220" class="input" x-model="bpForm.resting_heart_rate" placeholder="z. B. 68">
            </div>
            <button type="submit" class="btn-pri w-full min-h-[56px]">Speichern</button>
        </form>
    </x-sheet>

    {{-- Sheet: Vorsorge bearbeiten --}}
    <x-sheet show="editCheckup !== null" close="editCheckup = null" title="Vorsorge" label-id="checkup-edit-title">
        <template x-if="editCheckup">
            <form x-on:submit.prevent="saveCheckup()" class="space-y-4">
                <p class="text-[19px] font-semibold" x-text="editCheckup.title"></p>
                <div>
                    <label for="c-desc" class="label">Beschreibung</label>
                    <input id="c-desc" type="text" maxlength="255" class="input" x-model="editCheckup.description">
                </div>
                <div>
                    <label for="c-date" class="label">Termin</label>
                    <input id="c-date" type="date" class="input" x-model="editCheckup.due_date">
                </div>
                <div>
                    <label for="c-notes" class="label">Notizen für das Gespräch</label>
                    <textarea id="c-notes" rows="3" maxlength="2000" class="input py-3" x-model="editCheckup.notes"></textarea>
                </div>
                <button type="submit" class="btn-pri w-full min-h-[56px]">Speichern</button>
                <div class="grid grid-cols-2 gap-2">
                    <button type="button" class="btn-outline min-h-[48px]" x-on:click="markCheckupDone(editCheckup.status !== 'done')" x-text="editCheckup.status === 'done' ? 'Wieder öffnen' : 'Als erledigt markieren'"></button>
                    <button type="button" class="btn-ghost min-h-[48px] !text-ink2" x-on:click="deleteCheckup()">Entfernen</button>
                </div>
            </form>
        </template>
    </x-sheet>

    {{-- Sheet: neue Vorsorge --}}
    <x-sheet show="checkupOpen" close="checkupOpen = false" title="Vorsorge-Thema hinzufügen" label-id="checkup-new-title">
        <form x-on:submit.prevent="addCheckup()" class="space-y-4">
            <div>
                <label for="n-title" class="label">Thema</label>
                <input id="n-title" type="text" maxlength="120" class="input" placeholder="z. B. Augenarzt" x-model="newCheckup.title">
            </div>
            <div>
                <label for="n-desc" class="label">Beschreibung <span class="font-normal text-ink2">(optional)</span></label>
                <input id="n-desc" type="text" maxlength="255" class="input" x-model="newCheckup.description">
            </div>
            <div>
                <label for="n-date" class="label">Termin <span class="font-normal text-ink2">(optional)</span></label>
                <input id="n-date" type="date" class="input" x-model="newCheckup.due_date">
            </div>
            <button type="submit" class="btn-pri w-full min-h-[56px] disabled:opacity-40" x-bind:disabled="!newCheckup.title.trim()">Hinzufügen</button>
        </form>
    </x-sheet>
</div>
</x-app-layout>
