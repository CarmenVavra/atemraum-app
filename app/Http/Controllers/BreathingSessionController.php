<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreBreathingSessionRequest;
use App\Http\Requests\UpdateBreathingSessionRequest;
use App\Http\Resources\BreathingSessionResource;
use App\Http\Resources\TodaySummaryResource;
use App\Models\BreathingSession;
use App\Services\TodayOverviewService;
use Illuminate\Http\JsonResponse;

class BreathingSessionController extends Controller
{
    public function __construct(private readonly TodayOverviewService $overview) {}

    public function store(StoreBreathingSessionRequest $request): JsonResponse
    {
        $data = $request->validated();
        $session = $request->user()->breathingSessions()->create([
            ...$data,
            'started_at' => now()->subSeconds($data['duration_seconds']),
        ]);

        return response()->json([
            'session' => new BreathingSessionResource($session),
            'summary' => new TodaySummaryResource($this->overview->summary($request->user(), now())),
        ], 201);
    }

    public function update(UpdateBreathingSessionRequest $request, BreathingSession $breathingSession): BreathingSessionResource
    {
        $breathingSession->update($request->validated());

        return new BreathingSessionResource($breathingSession);
    }
}
