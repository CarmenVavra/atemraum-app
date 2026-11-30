<?php

namespace App\Http\Controllers;

use App\Http\Resources\SettingsResource;
use App\Http\Resources\SmokeFreeWindowResource;
use App\Services\ReductionMetricsService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class GoalsController extends Controller
{
    public function __construct(private readonly ReductionMetricsService $metrics) {}

    public function index(Request $request): View
    {
        $user = $request->user();
        $now = now();

        $settings = (new SettingsResource($user->setting()))->resolve();
        $suggestion = $this->metrics->limitSuggestion($user, $now);
        $windows = SmokeFreeWindowResource::collection($user->smokeFreeWindows()->orderBy('id')->get())->resolve();
        $goals = $this->metrics->goalProgress($user, $now);
        $totals = $this->metrics->totals($user, $now);

        return view('pages.goals', compact('settings', 'suggestion', 'windows', 'goals', 'totals'));
    }
}
