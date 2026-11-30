<?php

namespace Database\Factories;

use App\Enums\SmokeLogType;
use App\Models\SmokeLog;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<SmokeLog>
 */
class SmokeLogFactory extends Factory
{
    protected $model = SmokeLog::class;

    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'type' => SmokeLogType::Smoked,
            'trigger' => null,
            'intensity' => null,
            'delay_minutes' => null,
            'logged_at' => now(),
        ];
    }

    public function at(string|\DateTimeInterface $time): static
    {
        return $this->state(['logged_at' => $time]);
    }

    public function resisted(): static
    {
        return $this->state(['type' => SmokeLogType::Resisted]);
    }

    public function postponed(int $minutes = 5): static
    {
        return $this->state(['type' => SmokeLogType::PostponedSuccess, 'delay_minutes' => $minutes]);
    }
}
