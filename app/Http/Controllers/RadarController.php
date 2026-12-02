<?php

namespace App\Http\Controllers;

use App\Services\PatternInsightService;
use App\Services\SmokeFreeWindowService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class RadarController extends Controller
{
    public function __construct(
        private readonly SmokeFreeWindowService $windows,
        private readonly PatternInsightService $patterns,
    ) {}

    public function index(Request $request): View
    {
        $user = $request->user();
        $now = now();
        $yesterday = $now->copy()->subDay();

        $firstCigaretteTrend = $this->windows->firstCigaretteTrend($user, $now);
        $trendValues = array_values(array_filter($firstCigaretteTrend, fn ($v) => $v !== null));
        $firstCigarette = [
            'current' => $trendValues === [] ? null : end($trendValues),
            'oldest' => $trendValues[0] ?? null,
            'weeks' => $firstCigaretteTrend,
            'max' => max([1, ...$trendValues]),
        ];

        $smokeFreeDays = $this->windows->smokeFreeDaysCount($user, $now);
        // Tage vor dem Reduktionsstart haben keine Einträge – ohne Daten wäre das ganze Band fälschlich eine Insel.
        $band = $this->windows->dayIsTracked($user, $yesterday) ? $this->windows->dayBand($user, $yesterday) : null;
        $bandPart = $band !== null && $band['longest'] ? $this->windows->partOfDayLabel($band['longest']['start'] + intdiv($band['longest']['minutes'], 2)) : null;

        $heatmap = $this->patterns->heatmap($user, $now);
        $heatmap['levels'] = array_map(
            fn (array $row) => array_map(fn (int $v) => $this->patterns->level($v, $heatmap['max']), $row),
            $heatmap['cells'],
        );
        $heatmapSummary = $this->patterns->heatmapSummary($heatmap['peak']);
        $triggers = $this->patterns->triggerDistribution($user, $now);

        return view('pages.radar', compact('firstCigarette', 'smokeFreeDays', 'band', 'bandPart', 'heatmap', 'heatmapSummary', 'triggers'));
    }
}
