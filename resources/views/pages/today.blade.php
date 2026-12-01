@php
    $hour = now()->hour;
    $greeting = $hour < 11 ? 'Guten Morgen' : ($hour < 17 ? 'Guten Tag' : 'Guten Abend');
    $checkinRows = ['sleep_quality' => 'Schlaf', 'energy_level' => 'Energie', 'breathing_comfort' => 'Atemgefühl'];
@endphp
<x-app-layout title="Heute">
<div x-data="todayPage(@js(['summary' => $summary, 'openBreathing' => $openBreathing]))">

    {{-- Kopfzeile --}}
    <header class="desk:flex desk:items-start desk:justify-between desk:gap-8 mb-5">
        <div>
            <div class="flex flex-wrap items-center gap-x-3 gap-y-2">
                <p class="text-ink2">{{ now()->locale('de')->translatedFormat('l, j. F') }}</p>
                <span class="inline-flex h-8 items-center gap-2 rounded-full px-3 text-[15px] font-semibold" x-bind:class="badgeClass">
                    <span class="h-2 w-2 rounded-full bg-current" aria-hidden="true"></span>
                    <span x-text="corridor.badge">{{ $summary['corridor']['badge'] }}</span>
                </span>
            </div>
            <h1 class="page-title mt-2">{{ $greeting }}</h1>
        </div>

        {{-- Schalter-Kacheln --}}
        <div class="mt-5 desk:mt-0 grid grid-cols-2 gap-3 desk:w-[460px] desk:shrink-0">
            @foreach(['hard_day' => ['Schwerer Tag', 'Weniger Druck heute'], 'smoke_free_day' => ['Rauchfreier Tag', 'Mein Ziel für heute']] as $field => [$label, $sub])
                <button type="button" role="switch" x-bind:aria-checked="corridor.{{ $field }} ? 'true' : 'false'" x-on:click="toggleDay('{{ $field }}')"
                        class="flex min-h-[72px] items-start justify-between gap-2 rounded-tile border px-[14px] py-[13px] text-left transition-colors"
                        x-bind:class="corridor.{{ $field }} ? 'bg-pri-soft border-pri' : 'bg-surface border-line hover:bg-surface2'">
                    <span>
                        <span class="block font-semibold text-[16px]">{{ $label }}</span>
                        <span class="block text-[15px] text-ink2">{{ $sub }}</span>
                    </span>
                    <span class="flex h-7 w-7 shrink-0 items-center justify-center rounded-full border-[1.5px]"
                          x-bind:class="corridor.{{ $field }} ? 'bg-pri border-pri text-on-pri' : 'border-sage'" aria-hidden="true">
                        <x-app-icon name="check" size="16" stroke="2.6" x-show="corridor.{{ $field }}"/>
                    </span>
                </button>
            @endforeach
        </div>
    </header>

    {{-- Schnell-Eintrag ganz oben: ohne Scrollen erreichbar --}}
    <button type="button" data-quick-log class="mb-5 flex w-full min-h-[72px] items-center gap-4 rounded-tile border-[1.5px] border-acc bg-acc-soft px-4 py-3 text-left text-acc-text hover:brightness-110 disabled:opacity-60" x-on:click="logCigarette()" x-bind:disabled="busy">
        <x-app-icon name="plus" size="28"/>
        <span class="flex-1">
            <span class="block text-[20px] font-semibold text-ink">Zigarette eintragen</span>
            <span class="block text-[15px]">Sofort – ohne Urteil, nur Überblick</span>
        </span>
        <span class="shrink-0 text-[15px] text-ink2" aria-hidden="true"><span x-text="corridor.count"></span> heute</span>
    </button>

    {{-- Vorbereitung: Reduktion noch nicht gestartet --}}
    <section x-show="!s.reduction.started" @if($summary['reduction']['started']) x-cloak @endif class="card mb-5 border-pri" aria-labelledby="prep-title">
        <h2 id="prep-title" class="card-title">Bereit, wenn du es bist</h2>
        <p class="mt-1 text-ink2" x-text="reductionLabel"></p>
        <p class="mt-2 text-[15px] text-ink2">Schau dich in Ruhe um und stell alles ein. Ersparnis, rauchfreie Inseln und „Zeit für dich“ zählen erst ab deinem Start. Einträge kannst du schon jetzt machen.</p>
        <div class="mt-4 flex flex-wrap gap-2">
            <button type="button" class="btn-pri min-h-[48px]" x-on:click="startReduction()">Jetzt starten</button>
            <a href="{{ route('goals') }}#start" class="btn-outline min-h-[48px]">Start planen</a>
        </div>
    </section>

    <div class="card-grid">
        {{-- Status: Tages-Korridor & Rauchfreie Insel --}}
        <section class="card" aria-labelledby="corridor-title">
            <div class="flex items-center justify-between text-ink2">
                <h2 id="corridor-title" class="text-[16px] font-normal">Tages-Korridor</h2>
                <span>Ziel <span x-text="corridor.limit"></span><span x-show="corridor.buffer > 0"> · Puffer bis <span x-text="corridor.limit + corridor.buffer"></span></span></span>
            </div>

            <template x-if="!corridor.smoke_free_day">
                <div>
                    <p class="mt-3 flex items-baseline gap-2" aria-live="polite">
                        <span class="text-[54px] font-light leading-none tracking-[-0.02em]" x-text="corridor.count"></span>
                        <span class="text-[28px] font-light text-ink2">/ <span x-text="corridor.limit"></span></span>
                        <span class="text-[18px] text-ink2">heute</span>
                    </p>
                    <div class="progress mt-5" style="height: 14px" role="img" x-bind:aria-label="corridor.count + ' von ' + corridor.limit + ' heute'">
                        <span class="bg-pri" x-bind:style="'width:' + barPrimary + '%'"></span>
                        <span class="stripes !rounded-none" x-show="corridor.buffer > 0" x-bind:style="'left:' + (corridor.limit / corridor.scale * 100) + '%; width:' + barBuffer + '%'"></span>
                        <span class="bg-acc !rounded-none" x-show="barOver > 0" x-bind:style="'left:' + (corridor.limit / corridor.scale * 100) + '%; width:' + barOver + '%'"></span>
                    </div>
                </div>
            </template>
            <template x-if="corridor.smoke_free_day">
                <div>
                    <p class="mt-3 text-[30px] font-semibold text-pri">Rauchfreier Tag aktiv</p>
                    <div class="progress mt-5" style="height: 14px" role="progressbar" aria-label="Tagesfortschritt" aria-valuemin="0" aria-valuemax="100" x-bind:aria-valuenow="Math.round(dayProgress * 100)">
                        <span class="bg-pri" x-bind:style="'width:' + (dayProgress * 100) + '%'"></span>
                    </div>
                </div>
            </template>

            <p class="mt-4 text-ink2" x-text="corridor.smoke_free_day ? 'Schon ' + Math.round(dayProgress * 100) + ' % des Tages geschafft – Schritt für Schritt.' : corridor.message"></p>

            <div class="mt-4 flex flex-wrap gap-2">
                <span class="pill bg-pri-soft text-pri" x-text="corridor.avoided + ' aufgeschoben'"></span>
                <span class="pill bg-pri-soft text-pri" x-text="corridor.resets + ' Atem-Reset'"></span>
            </div>

            <hr class="my-5 border-line">

            <div class="flex items-center gap-4">
                <div class="relative h-[68px] w-[68px] shrink-0 rounded-full" aria-hidden="true"
                     x-bind:style="'background: conic-gradient(rgb(var(--pri)) ' + ringDegrees + 'deg, rgb(var(--track)) 0)'">
                    <div class="absolute inset-[8px] flex items-center justify-center rounded-full bg-surface">
                        <span class="h-[14px] w-[14px] rounded-full bg-pri"></span>
                    </div>
                </div>
                <div>
                    <p class="text-ink2 text-[15px]">Rauchfreie Insel</p>
                    <p x-show="s.reduction.started" class="text-[22px] font-semibold leading-tight">Seit <span x-text="duration(smokeFreeMinutes)"></span> rauchfrei</p>
                    <p x-show="s.reduction.started" class="text-ink2 text-[15px]" x-text="islandLine"></p>
                    <p x-show="!s.reduction.started" class="text-[18px] font-semibold leading-tight">Beginnt mit deinem Start</p>
                </div>
            </div>

            <p class="tile mt-4 text-[15px] text-ink2">Nächstes Etappenziel: <strong class="text-ink" x-text="duration(milestone)"></strong></p>

            <template x-if="s.windows.length > 0">
                <div class="mt-4">
                    <h3 class="text-[15px] text-ink2 mb-2">Deine rauchfreien Zeitfenster heute</h3>
                    <ul class="space-y-2">
                        <template x-for="w in s.windows" :key="w.id">
                            <li class="flex items-center justify-between gap-3 rounded-[14px] border border-line px-3 py-2.5 text-[15px]">
                                <span class="font-semibold" x-text="w.label"></span>
                                <span class="flex items-center gap-1.5 text-right" x-bind:class="['running','kept'].includes(w.state) ? 'text-pri font-semibold' : 'text-ink2'">
                                    <x-app-icon name="check" size="16" x-show="w.state === 'kept'"/>
                                    <span x-text="windowState(w)"></span>
                                </span>
                            </li>
                        </template>
                    </ul>
                </div>
            </template>
        </section>

        {{-- Aktionen --}}
        <section class="card !p-[18px] tablet:!p-[22px]" aria-labelledby="actions-title">
            <h2 id="actions-title" class="card-title">Aufschieben (5 / 10 Min.)</h2>
            <p class="hint mt-1 !text-[16px]">Erst kurz durchatmen – danach entscheidest du neu.</p>
            <div class="mt-4 grid grid-cols-2 gap-3">
                <button type="button" class="btn-pri !rounded-tile min-h-[64px] text-[21px]" x-on:click="startTimer(5)" aria-label="5 Minuten aufschieben – Timer starten">5 Min.</button>
                <button type="button" class="btn-pri !rounded-tile min-h-[64px] text-[21px]" x-on:click="startTimer(10)" aria-label="10 Minuten aufschieben – Timer starten">10 Min.</button>
            </div>
            <button type="button" class="mt-3 flex w-full min-h-[64px] items-center gap-4 rounded-tile bg-pri-soft px-4 py-2 text-left text-pri hover:brightness-110" x-on:click="openBreath()">
                <x-app-icon name="breath" size="26"/>
                <span class="flex-1">
                    <span class="block text-[19px] font-semibold">Atem-Reset</span>
                    <span class="block text-[15px] text-ink2">60–180 Sek. · sanfte Atemübung</span>
                </span>
                <x-app-icon name="arrow"/>
            </button>
        </section>

        {{-- Mini-Check-in --}}
        <x-card title="Mini-Check-in heute" subtitle="1 = schwach · 5 = sehr gut">
            @foreach($checkinRows as $field => $label)
                <fieldset class="mt-5">
                    <div class="mb-2 flex items-baseline justify-between gap-2">
                        <legend class="font-semibold float-left">{{ $label }}</legend>
                        <span class="text-[14px] text-ink2" x-text="checkinHint('{{ $field }}')"></span>
                    </div>
                    <div class="clear-both flex gap-2">
                        @for($i = 1; $i <= 5; $i++)
                            <button type="button" class="h-12 min-w-[44px] flex-1 rounded-chip border-[1.5px] text-[18px] font-semibold"
                                    x-bind:class="s.checkin.{{ $field }} === {{ $i }} ? 'bg-pri border-pri text-on-pri' : 'border-sage text-ink hover:bg-surface2'"
                                    x-bind:aria-pressed="s.checkin.{{ $field }} === {{ $i }} ? 'true' : 'false'"
                                    x-on:click="setCheckin('{{ $field }}', {{ $i }})"
                                    aria-label="{{ $label }}: {{ $i }} von 5">{{ $i }}</button>
                        @endfor
                    </div>
                </fieldset>
            @endforeach
            <a href="{{ route('vital') }}" class="link-pri mt-4">Verlauf in Vital 50+ ansehen <x-app-icon name="arrow" size="20"/></a>
        </x-card>

        {{-- Belohnung --}}
        <section class="card" aria-labelledby="reward-title">
            <p class="text-ink2">Wunsch-Topf</p>
            <template x-if="s.goal">
                <div>
                    <h2 id="reward-title" class="mt-1 text-[22px] font-semibold" x-text="s.goal.title"></h2>
                    <div class="progress mt-4" style="height: 12px" role="progressbar" aria-label="Fortschritt Wunsch-Topf" aria-valuemin="0" aria-valuemax="100" x-bind:aria-valuenow="s.goal.percent">
                        <span class="bg-pri" x-bind:style="'width:' + Math.min(100, s.goal.percent) + '%'"></span>
                    </div>
                    <p class="mt-3 flex items-baseline justify-between">
                        <span><strong class="text-[24px] font-semibold" x-text="euro(s.goal.saved)"></strong> <span class="text-ink2">von <span x-text="euro(s.goal.target)"></span></span></span>
                        <span class="font-semibold text-pri" x-text="s.goal.percent + ' %'"></span>
                    </p>
                </div>
            </template>
            <template x-if="!s.goal">
                <div>
                    <h2 id="reward-title" class="mt-1 text-[22px] font-semibold">Noch kein Wunsch-Topf</h2>
                    <p class="mt-2 text-ink2">Was möchtest du dir vom Gesparten gönnen? Lege dir einen Topf an.</p>
                </div>
            </template>
            <div class="mt-4 space-y-3">
                <p class="tile flex items-center justify-between gap-3 min-h-[60px]"><span class="text-ink2">Heute gespart</span><strong class="text-[21px]" x-text="euro(s.savings.today)"></strong></p>
                <p class="tile flex items-center justify-between gap-3 min-h-[60px]"><span class="text-ink2">Zeit für dich (geschätzt)</span><strong class="text-[21px] text-right whitespace-nowrap" x-text="duration(s.savings.minutes_gained)"></strong></p>
            </div>
            <a href="{{ route('goals') }}#wunsch-toepfe" class="link-pri mt-3">Alle Wunsch-Töpfe <x-app-icon name="arrow" size="20"/></a>
        </section>
    </div>

    {{-- ================= Overlay: Aufschiebe-Timer ================= --}}
    <div x-cloak x-show="overlay === 'timer'" data-overlay="timer" class="fixed inset-0 z-50 overflow-y-auto bg-bg" role="dialog" aria-modal="true" aria-labelledby="timer-title" x-on:keydown.escape.window="overlay === 'timer' && close()" x-trap="overlay === 'timer'">
        <div class="mx-auto flex min-h-full max-w-[520px] flex-col px-5 py-5">
            <button type="button" class="btn-ghost self-start !px-2" x-on:click="close()"><x-app-icon name="back"/> Zurück</button>
            <h2 id="timer-title" class="mt-4 text-[28px] font-semibold">Erst kurz durchatmen</h2>
            <p class="text-ink2">Danach entscheidest du neu.</p>

            <div class="relative mx-auto my-8 h-[250px] w-[250px]">
                <svg viewBox="0 0 200 200" class="h-full w-full -rotate-90" aria-hidden="true">
                    <circle cx="100" cy="100" r="90" fill="none" stroke="rgb(var(--track))" stroke-width="10"/>
                    <circle cx="100" cy="100" r="90" fill="none" stroke="rgb(var(--pri))" stroke-width="10" stroke-linecap="round"
                            stroke-dasharray="565.49" x-bind:stroke-dashoffset="timerOffset" style="transition: stroke-dashoffset 1s linear"/>
                </svg>
                <div class="absolute inset-0 flex flex-col items-center justify-center" role="timer" aria-live="off">
                    <span class="text-[58px] font-light leading-none" x-text="clock(timerRemaining)"></span>
                    <span class="mt-1 text-ink2">von <span x-text="clock(timerTotal)"></span></span>
                </div>
            </div>

            <p class="text-center text-[17px]" aria-live="polite" x-text="timerDone ? 'Zeit ist um – du hast dir Raum geschaffen. Wie entscheidest du jetzt?' : 'Du musst gerade nichts tun. Atme ruhig weiter – das Verlangen zieht vorbei.'"></p>

            <div class="mt-auto space-y-3 pt-8">
                <button type="button" data-autofocus class="btn-pri w-full min-h-[64px] !rounded-tile text-[19px]" x-on:click="timerResisted()" x-bind:disabled="busy">Geschafft – Verlangen abgewehrt</button>
                <button type="button" class="btn-outline w-full min-h-[60px] !rounded-tile text-[18px]" x-on:click="timerSmoked()" x-bind:disabled="busy">Trotzdem rauchen</button>
            </div>
        </div>
    </div>

    {{-- ================= Overlay: Atem-Reset ================= --}}
    <div x-cloak x-show="overlay === 'breath'" data-overlay="breath" class="fixed inset-0 z-50 overflow-y-auto bg-bg" role="dialog" aria-modal="true" aria-labelledby="breath-title" x-on:keydown.escape.window="overlay === 'breath' && close()" x-trap="overlay === 'breath'">
        <div class="mx-auto flex min-h-full max-w-[520px] flex-col px-5 py-5">
            <button type="button" class="btn-ghost self-start !px-2" x-on:click="close()"><x-app-icon name="back"/> Zurück</button>

            {{-- Schritt 1: Intro --}}
            <div x-show="breathStep === 'intro'" class="flex flex-1 flex-col">
                <h2 id="breath-title" class="mt-4 text-[28px] font-semibold">Atem-Reset</h2>
                <p class="mt-1 text-ink2">4 Sek. einatmen, 6 Sek. ausatmen – mit einem kurzen Impuls für Nacken und Schultern.</p>
                <div class="relative mx-auto my-10 h-[200px] w-[200px]" aria-hidden="true">
                    <span class="absolute inset-0 rounded-full bg-pri/10"></span>
                    <span class="absolute inset-[30px] rounded-full bg-pri/20"></span>
                    <span class="absolute inset-[60px] rounded-full bg-pri/40"></span>
                </div>
                <p id="breath-dur-label" class="mb-2 font-semibold">Dauer</p>
                <div class="segmented" role="radiogroup" aria-labelledby="breath-dur-label">
                    @foreach([60, 120, 180] as $sec)
                        <button type="button" role="radio" class="!min-h-[52px]" x-bind:aria-checked="breathDur === {{ $sec }} ? 'true' : 'false'" x-on:click="breathDur = {{ $sec }}">{{ $sec }} Sek.</button>
                    @endforeach
                </div>
                <button type="button" data-autofocus class="btn-pri mt-auto w-full min-h-[64px] !rounded-tile text-[20px]" x-on:click="startBreath()">Starten</button>
            </div>

            {{-- Schritt 2: läuft --}}
            <div x-show="breathStep === 'run'" class="flex flex-1 flex-col items-center">
                <p class="mt-2 text-ink2">Noch <span class="text-[40px] font-light text-ink" x-text="clock(breathRemaining)"></span></p>
                <div class="relative my-6 h-[280px] w-[280px] max-w-full">
                    <span class="breath-ring absolute inset-0 rounded-full bg-pri/[.13]" x-bind:class="breathPhase === 'in' && 'is-in'" x-bind:style="'transition-duration:' + phaseSeconds + 's; transition-delay: 0s'"></span>
                    <span class="breath-ring absolute inset-[35px] rounded-full bg-pri/[.22]" x-bind:class="breathPhase === 'in' && 'is-in'" x-bind:style="'transition-duration:' + phaseSeconds + 's; transition-delay: .12s'"></span>
                    <span class="breath-ring absolute inset-[70px] rounded-full bg-pri/40" x-bind:class="breathPhase === 'in' && 'is-in'" x-bind:style="'transition-duration:' + phaseSeconds + 's; transition-delay: .24s'"></span>
                    <span class="absolute inset-0 flex items-center justify-center text-[26px] font-semibold" aria-live="polite" x-text="breathPhase === 'in' ? 'Einatmen' : 'Ausatmen'"></span>
                </div>
                <div class="tile w-full" aria-live="polite">
                    <p class="font-semibold">Körper-Impuls · <span x-text="bodyImpulse.title"></span></p>
                    <p class="text-ink2" x-text="bodyImpulse.text"></p>
                </div>
                <button type="button" class="btn-outline mt-auto w-full min-h-[60px] !rounded-tile" x-on:click="finishBreath(false)">Beenden</button>
            </div>

            {{-- Schritt 3: fertig --}}
            <div x-show="breathStep === 'done'" class="flex flex-1 flex-col items-center text-center">
                <span class="mt-10 flex h-[96px] w-[96px] items-center justify-center rounded-full bg-pri-soft text-pri" aria-hidden="true"><x-app-icon name="check" size="44" stroke="2.4"/></span>
                <p class="mt-6 text-[28px] font-semibold">Gut gemacht.</p>
                <p class="text-ink2">Wie fühlt sich dein Atem jetzt an?</p>
                <div class="mt-auto w-full space-y-3 pt-8">
                    <button type="button" class="btn-pri w-full min-h-[60px] !rounded-tile text-[19px]" x-on:click="rateBreath('calmer')">Ruhiger</button>
                    <button type="button" class="btn-outline w-full min-h-[56px] !rounded-tile" x-on:click="rateBreath('unchanged')">Unverändert</button>
                    <button type="button" class="btn-outline w-full min-h-[56px] !rounded-tile" x-on:click="rateBreath('restless')">Noch unruhig</button>
                </div>
            </div>
        </div>
    </div>

    {{-- ================= Sheet: Zigarette eingetragen ================= --}}
    <div data-overlay="log">
        <x-sheet show="overlay === 'log'" close="finishLog()" title="Eingetragen" label-id="log-title">
            <p class="text-ink2" x-text="logText"></p>

            <p id="trigger-label" class="mt-5 font-semibold">Auslöser <span class="font-normal text-ink2">(optional)</span></p>
            <div class="mt-2 flex flex-wrap gap-2" role="group" aria-labelledby="trigger-label">
                @foreach($triggers as $key => $label)
                    <button type="button" class="min-h-[48px] rounded-chip border-[1.5px] px-4 font-semibold"
                            x-bind:class="logTrigger === '{{ $key }}' ? 'bg-pri-soft border-pri text-pri' : 'border-sage text-ink'"
                            x-bind:aria-pressed="logTrigger === '{{ $key }}' ? 'true' : 'false'" x-on:click="toggleTrigger('{{ $key }}')">{{ $label }}</button>
                @endforeach
            </div>

            <p id="intensity-label" class="mt-5 font-semibold">Intensität <span class="font-normal text-ink2">(optional)</span></p>
            <div class="mt-2 grid grid-cols-3 gap-2" role="group" aria-labelledby="intensity-label">
                @foreach([1 => 'Leicht', 2 => 'Mittel', 3 => 'Stark'] as $level => $label)
                    <button type="button" class="min-h-[48px] rounded-chip border-[1.5px] font-semibold"
                            x-bind:class="logIntensity === {{ $level }} ? 'bg-pri-soft border-pri text-pri' : 'border-sage text-ink'"
                            x-bind:aria-pressed="logIntensity === {{ $level }} ? 'true' : 'false'" x-on:click="toggleIntensity({{ $level }})">{{ $label }}</button>
                @endforeach
            </div>

            <button type="button" data-autofocus class="btn-pri mt-6 w-full min-h-[60px] !rounded-tile text-[19px]" x-on:click="finishLog()">Fertig</button>
            <div class="mt-2 grid grid-cols-2 gap-2">
                <button type="button" class="btn-ghost min-h-[48px]" x-on:click="log = null; logTrigger = null; logIntensity = null; close()">Überspringen</button>
                <button type="button" class="btn-ghost min-h-[48px] !text-ink2" x-on:click="undoLog()">Rückgängig</button>
            </div>
        </x-sheet>
    </div>
</div>
</x-app-layout>
