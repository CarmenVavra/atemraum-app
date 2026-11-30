<?php

namespace App\Actions;

use App\Models\RewardGoal;
use Illuminate\Support\Facades\DB;

/**
 * Verschiebt einen Wunsch-Topf in der Priorität um eine Stelle nach oben oder unten.
 */
class MoveRewardGoal
{
    public function handle(RewardGoal $goal, string $direction): void
    {
        DB::transaction(function () use ($goal, $direction) {
            $goals = RewardGoal::query()
                ->where('user_id', $goal->user_id)
                ->orderBy('position')
                ->orderBy('id')
                ->lockForUpdate()
                ->get()
                ->values();

            $index = $goals->search(fn (RewardGoal $g) => $g->id === $goal->id);
            $target = $direction === 'up' ? $index - 1 : $index + 1;

            if ($index === false || $target < 0 || $target >= $goals->count()) {
                return;
            }

            $ordered = $goals->all();
            [$ordered[$index], $ordered[$target]] = [$ordered[$target], $ordered[$index]];

            foreach ($ordered as $position => $item) {
                if ($item->position !== $position) {
                    $item->update(['position' => $position]);
                }
            }
        });
    }
}
