<?php

namespace Tests\Feature;

use App\Models\BreathingSession;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TodayActionsTest extends TestCase
{
    use RefreshDatabase;

    public function test_hard_day_switch_opens_buffer(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->putJson('/day-status', ['hard_day' => true])
            ->assertOk()
            ->assertJsonPath('corridor.hard_day', true)
            ->assertJsonPath('corridor.buffer', 2)
            ->assertJsonPath('corridor.badge', 'Schwerer Tag · Puffer');

        $this->assertDatabaseHas('day_statuses', ['user_id' => $user->id, 'date' => now()->toDateString(), 'hard_day' => true]);
    }

    public function test_smoke_free_day_switch(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->putJson('/day-status', ['smoke_free_day' => true])
            ->assertOk()
            ->assertJsonPath('corridor.mode', 'smoke_free');

        $this->actingAs($user)->putJson('/day-status', ['smoke_free_day' => false])
            ->assertJsonPath('corridor.mode', 'gentle');
    }

    public function test_summary_endpoint(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->getJson('/heute/summary')
            ->assertOk()
            ->assertJsonStructure(['corridor' => ['count', 'limit', 'message'], 'island' => ['minutes', 'name', 'next_milestone'], 'savings', 'checkin', 'windows']);
    }

    public function test_breathing_session_is_logged_and_rated(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->postJson('/breathing-sessions', ['planned_seconds' => 120, 'duration_seconds' => 120, 'completed' => true])
            ->assertCreated()
            ->assertJsonPath('summary.corridor.resets', 1);

        $id = $response->json('session.id');
        $this->actingAs($user)->patchJson("/breathing-sessions/{$id}", ['feeling' => 'calmer'])
            ->assertOk()
            ->assertJsonPath('data.feeling', 'calmer');
    }

    public function test_aborted_breathing_session_does_not_count_as_reset(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->postJson('/breathing-sessions', ['planned_seconds' => 60, 'duration_seconds' => 15, 'completed' => false])
            ->assertCreated()
            ->assertJsonPath('summary.corridor.resets', 0);
    }

    public function test_breathing_session_validation_and_ownership(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user)->postJson('/breathing-sessions', ['planned_seconds' => 45, 'duration_seconds' => 45, 'completed' => true])
            ->assertJsonValidationErrors('planned_seconds');

        $foreign = User::factory()->create()->breathingSessions()->create(['planned_seconds' => 60, 'duration_seconds' => 60, 'started_at' => now()]);
        $this->actingAs($user)->patchJson("/breathing-sessions/{$foreign->id}", ['feeling' => 'calmer'])->assertForbidden();
        $this->assertNull(BreathingSession::find($foreign->id)->feeling);
    }

    public function test_mini_check_in_is_upserted_per_day(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->putJson('/vitals/today', ['sleep_quality' => 4])->assertOk()->assertJsonPath('data.sleep_quality', 4);
        $this->actingAs($user)->putJson('/vitals/today', ['energy_level' => 3])->assertOk()
            ->assertJsonPath('data.sleep_quality', 4)
            ->assertJsonPath('data.energy_level', 3);
        $this->actingAs($user)->putJson('/vitals/today', ['sleep_quality' => null])->assertJsonPath('data.sleep_quality', null);

        $this->assertSame(1, $user->vitalLogs()->count());
    }

    public function test_vitals_validation(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->putJson('/vitals/today', ['sleep_quality' => 6, 'systolic_bp' => 20])
            ->assertJsonValidationErrors(['sleep_quality', 'systolic_bp']);
    }
}
