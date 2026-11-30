<?php

namespace App\Http\Controllers;

use App\Actions\MoveRewardGoal;
use App\Http\Requests\MoveRewardGoalRequest;
use App\Http\Requests\StoreRewardGoalRequest;
use App\Http\Requests\UpdateRewardGoalRequest;
use App\Http\Resources\GoalsOverviewResource;
use App\Models\RewardGoal;
use App\Services\ReductionMetricsService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class RewardGoalController extends Controller
{
    public function __construct(private readonly ReductionMetricsService $metrics) {}

    public function store(StoreRewardGoalRequest $request): JsonResponse
    {
        $user = $request->user();
        $user->rewardGoals()->create([
            ...$request->validated(),
            'initial_amount' => $request->validated('initial_amount') ?? 0,
            'position' => (int) $user->rewardGoals()->max('position') + 1,
        ]);

        return $this->overview($request)->response()->setStatusCode(201);
    }

    public function update(UpdateRewardGoalRequest $request, RewardGoal $rewardGoal): GoalsOverviewResource
    {
        $rewardGoal->update($request->validated());

        return $this->overview($request);
    }

    public function move(MoveRewardGoalRequest $request, RewardGoal $rewardGoal, MoveRewardGoal $move): GoalsOverviewResource
    {
        $move->handle($rewardGoal, $request->validated('direction'));

        return $this->overview($request);
    }

    public function destroy(Request $request, RewardGoal $rewardGoal): GoalsOverviewResource
    {
        Gate::authorize('own', $rewardGoal);
        $rewardGoal->delete();

        return $this->overview($request);
    }

    private function overview(Request $request): GoalsOverviewResource
    {
        return new GoalsOverviewResource($this->metrics->goalProgress($request->user(), now()));
    }
}
