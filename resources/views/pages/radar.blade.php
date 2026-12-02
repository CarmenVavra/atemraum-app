@php
    use App\Services\SmokeFreeWindowService as Win;
    $current = $firstCigarette['current'];
    $diff = ($current !== null && $firstCigarette['oldest'] !== null) ? $current - $firstCigarette['oldest'] : null;
    $weeksCount = count($firstCigarette['weeks']);
    $hourLabels = [6, 10, 14, 18, 22];
@endphp
<x-app-layout title="Radar">
    <header class="mb-5">
        <h1 class="page-title">Radar</h1>
        <p class="mt-1 text-ink2">Deine Muster – ohne Bewertung.</p>
    </header>

    <div class="card-grid">
        {{-- Rauchfreie Inseln --}}
        <x-card title="Rauchfreie Inseln">
            <div class="tile mt-4 !p-4">
                <p class="text-ink2 text-[15px]">Zeit bis zur ersten Zigarette am Morgen</p>
                <p class="mt-1 text-[38px] font-light">{{ $current !== null ? Win::formatDuration($current) : '–' }}</p>
                @if($diff !== null && $diff > 0)
                    <p class="text-[15px] font-semibold text-pri">↗ {{ Win::formatDuration($diff) }} mehr als vor {{ $weeksCount }} Wochen</p>
                @elseif($current === null)
                    <p class="text-[15px] text-ink2">Sobald du Zigaretten einträgst, siehst du hier deinen Verlauf.</p>
                @else
                    <p class="text-[15px] text-ink2">Wochen-Durchschnitt, gemessen ab deiner Aufstehzeit.</p>
                @endif
                <div class="mt-4 flex h-[56px] items-end gap-1.5" role="img"
                     aria-label="Wochen-Durchschnitt der letzten {{ $weeksCount }} Wochen: {{ collect($firstCigarette['weeks'])->map(fn ($v) => $v === null ? 'keine Daten' : $v.' Minuten')->implode(', ') }}">
                    @foreach($firstCigarette['weeks'] as $i => $value)
                        <span class="flex-1 rounded-[6px] {{ $i === $weeksCount - 1 ? 'bg-pri' : 'bg-pri-deep' }} {{ $value === null ? 'opacity-30' : '' }}"
                              style="height: {{ $value === null ? 8 : max(8, round($value / $firstCigarette['max'] * 56)) }}px"></span>
                    @endforeach
                </div>
                <div class="mt-1.5 flex justify-between text-[14px] text-ink2"><span>vor {{ $weeksCount }} Wochen</span><span>jetzt</span></div>
            </div>
            <div class="mt-3 grid gap-3">
                <div class="rounded-[16px] bg-pri-soft p-4">
                    <p class="text-ink2 text-[15px]">Rauchfreie Tage</p>
                    <p class="text-[30px] font-semibold text-pri">{{ $smokeFreeDays }}</p>
                    <p class="text-ink2 text-[15px]">bisher geschafft</p>
                </div>
                <div class="rounded-[16px] bg-pri-soft p-4">
                    <p class="text-ink2 text-[15px]">Längste Insel</p>
                    <p class="text-[22px] font-semibold text-pri">{{ $band !== null && $band['longest'] ? Win::formatDuration($band['longest']['minutes']) : '–' }}</p>
                    <p class="text-ink2 text-[15px]">gestern (06–22 Uhr)</p>
                </div>
            </div>
        </x-card>

        {{-- Gestern im Tagesband --}}
        <x-card title="Gestern im Tagesband" subtitle="Jede grüne Spanne ist eine Insel.">
            @if($band === null)
            <p class="tile mt-4 text-ink2">Gestern lag vor deinem Start – ab dem ersten vollen Tag siehst du hier deine Inseln.</p>
            @else
            <div class="relative mt-4 h-16 overflow-hidden rounded-[14px] bg-surface2" role="img"
                 aria-label="Tagesband gestern von 6 bis 22 Uhr: {{ count($band['ticks']) }} Zigaretten, {{ count($band['islands']) }} rauchfreie Inseln ab 90 Minuten">
                @foreach($band['islands'] as $island)
                    <span class="absolute top-2 bottom-2 rounded-[10px] {{ $island['longest'] ? 'bg-pri' : 'bg-pri-soft border-[1.5px] border-pri/60' }}"
                          style="left: calc({{ $island['start'] / $band['span'] * 100 }}% + 3px); width: calc({{ $island['minutes'] / $band['span'] * 100 }}% - 6px)"></span>
                @endforeach
                @foreach($band['ticks'] as $tick)
                    <span class="absolute top-3 bottom-3 w-1 -translate-x-1/2 rounded-full bg-acc" style="left: {{ $tick / $band['span'] * 100 }}%"></span>
                @endforeach
            </div>
            <div class="relative mt-2 h-5 text-[14px] text-ink2" aria-hidden="true">
                @foreach($hourLabels as $h)
                    <span class="absolute -translate-x-1/2 {{ $loop->first ? '!translate-x-0' : '' }} {{ $loop->last ? '!-translate-x-full' : '' }}" style="left: {{ ($h - 6) / 16 * 100 }}%">{{ $h }}{{ $loop->last ? ' Uhr' : '' }}</span>
                @endforeach
            </div>
            <div class="mt-4 flex flex-wrap gap-x-5 gap-y-2 text-[15px] text-ink2">
                <span class="inline-flex items-center gap-2"><span class="h-3 w-5 rounded-[4px] border-[1.5px] border-pri/60 bg-pri-soft" aria-hidden="true"></span> Rauchfreie Spanne</span>
                <span class="inline-flex items-center gap-2"><span class="h-4 w-1 rounded-full bg-acc" aria-hidden="true"></span> Zigarette</span>
            </div>
            <p class="mt-4">
                @if($band['longest'])
                    Längste Insel: <strong class="text-pri">{{ Win::formatDuration($band['longest']['minutes']) }}</strong> {{ $bandPart }} – stark.
                @else
                    Gestern gab es keine Spanne ab 90 Minuten. Heute ist ein neuer Tag – vielleicht mit einer kleinen Insel.
                @endif
            </p>
            @endif
        </x-card>

        {{-- Heatmap --}}
        <x-card title="Wann das Verlangen kommt" subtitle="Letzte 7 Tage · Anzahl pro Zeitfenster">
            <div class="mt-4 overflow-x-auto">
                <table class="w-full border-separate" style="border-spacing: 4px">
                    <caption class="sr-only">Verlangen (geraucht, abgewehrt oder aufgeschoben) nach Wochentag und Uhrzeit</caption>
                    <thead>
                        <tr>
                            <th scope="col" class="w-12"><span class="sr-only">Uhrzeit</span></th>
                            @foreach($heatmap['weekdays'] as $day)
                                <th scope="col" class="text-[14px] font-medium text-ink2">{{ $day }}</th>
                            @endforeach
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($heatmap['cells'] as $s => $row)
                            <tr>
                                <th scope="row" class="whitespace-nowrap pr-1 text-left text-[14px] font-medium text-ink2">{{ $heatmap['slots'][$s] }}</th>
                                @foreach($row as $d => $value)
                                    @php
                                        $level = $heatmap['levels'][$s][$d];
                                        $alpha = [0.06, 0.16, 0.30, 0.55, 0.80][$level];
                                        $strong = $level >= 3;
                                    @endphp
                                    <td class="h-10 rounded-[10px] text-center text-[15px] font-semibold"
                                        style="background: rgb(var(--heat) / {{ $alpha }}); {{ $strong ? 'color: var(--heat-strong-text)' : '' }}"
                                        @if($strong) data-strong @endif>{{ $value }}</td>
                                @endforeach
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="mt-3 flex items-center gap-3 text-[14px] text-ink2" aria-hidden="true">
                <span>seltener</span>
                <span class="h-2 flex-1 rounded-full" style="background: linear-gradient(90deg, rgb(var(--heat) / .06), rgb(var(--heat) / .8))"></span>
                <span>häufiger</span>
            </div>
            <p class="mt-4 rounded-[16px] bg-acc-soft p-4">{{ $heatmapSummary }}</p>
        </x-card>

        {{-- Auslöser --}}
        <x-card title="Auslöser" subtitle="Verteilung der letzten 30 Tage">
            @if($triggers['total'] === 0)
                <p class="mt-4 text-ink2">Noch keine Auslöser eingetragen. Beim Eintragen einer Zigarette kannst du optional einen Auslöser wählen.</p>
            @else
                <ul class="mt-4 space-y-4">
                    @foreach($triggers['items'] as $item)
                        <li>
                            <div class="flex justify-between"><span class="font-semibold">{{ $item['label'] }}</span><span class="text-ink2">{{ $item['percent'] }} %</span></div>
                            <div class="progress mt-1.5" style="height: 10px" role="img" aria-label="{{ $item['label'] }}: {{ $item['percent'] }} Prozent">
                                <span class="{{ $item['top'] ? 'bg-acc' : 'bg-sage/70' }}" style="width: {{ $item['percent'] }}%"></span>
                            </div>
                        </li>
                    @endforeach
                </ul>
                <div class="mt-5 rounded-[16px] bg-surface2 p-4">
                    <p>{{ $triggers['top']['label'] }} ist aktuell dein häufigster Auslöser ({{ $triggers['top']['percent'] }} %). Gut zu wissen. {{ $triggers['top']['tip'] }}</p>
                    <a href="{{ route('today', ['atem' => 1]) }}" class="btn-pri mt-4 min-h-[48px]">Atem-Reset ausprobieren</a>
                </div>
            @endif
        </x-card>
    </div>
</x-app-layout>
