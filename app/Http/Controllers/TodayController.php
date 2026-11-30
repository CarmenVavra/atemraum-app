<?php

namespace App\Http\Controllers;

use App\Enums\SmokeTrigger;
use App\Http\Resources\TodaySummaryResource;
use App\Services\TodayOverviewService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TodayController extends Controller
{
    public function __construct(private readonly TodayOverviewService $overview) {}

    public function index(Request $request): View
    {
        $summary = $this->overview->summary($request->user(), now());
        $triggers = SmokeTrigger::options();
        unset($triggers[SmokeTrigger::Other->value]);
        $openBreathing = $request->boolean('atem');

        return view('pages.today', compact('summary', 'triggers', 'openBreathing'));
    }

    public function summary(Request $request): TodaySummaryResource
    {
        return new TodaySummaryResource($this->overview->summary($request->user(), now()));
    }
}
