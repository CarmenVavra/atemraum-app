<?php

namespace App\Http\Controllers;

use App\Http\Requests\LimitSuggestionRequest;
use App\Http\Requests\UpdateSettingsRequest;
use App\Http\Resources\SettingsResource;
use App\Services\ReductionMetricsService;

class SettingsController extends Controller
{
    public function __construct(private readonly ReductionMetricsService $metrics) {}

    public function update(UpdateSettingsRequest $request): SettingsResource
    {
        $settings = $request->user()->setting();
        $settings->fill($request->validated());

        // Das Tageslimit bleibt sanft unter oder gleich dem Ausgangswert.
        $settings->daily_limit = min($settings->daily_limit, $settings->baseline_daily_cigarettes);
        $settings->save();

        return new SettingsResource($settings);
    }

    public function limitSuggestion(LimitSuggestionRequest $request): SettingsResource
    {
        $user = $request->user();
        $settings = $user->setting();
        $suggestion = $this->metrics->limitSuggestion($user, now());

        if ($request->validated('action') === 'accept' && $suggestion !== null) {
            $settings->daily_limit = $suggestion;
        }
        // Nach einer Entscheidung eine Woche Ruhe vor dem nächsten Vorschlag.
        $settings->limit_suggestion_snoozed_until = now()->addDays(7)->startOfDay();
        $settings->save();

        return new SettingsResource($settings);
    }
}
