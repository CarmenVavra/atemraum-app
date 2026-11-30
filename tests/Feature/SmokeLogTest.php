<?php

namespace Tests\Feature;

use App\Models\SmokeLog;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SmokeLogTest extends TestCase
{
    use RefreshDatabase;

    public function test_one_tap_logging_of_a_cigarette_updates_summary_immediately(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->postJson('/smoke-logs', ['type' => 'smoked'])
            ->assertCreated()
            ->assertJsonPath('log.type', 'smoked')
            ->assertJsonPath('summary.corridor.count', 1)
            ->assertJsonPath('summary.island.minutes', 0);

        $this->assertDatabaseHas('smoke_logs', ['user_id' => $user->id, 'type' => 'smoked', 'id' => $response->json('log.id')]);
    }

    public function test_postpone_timer_success_logs_delay_and_counts_as_avoided(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->postJson('/smoke-logs', ['type' => 'postponed_success', 'delay_minutes' => 5])
            ->assertCreated()
            ->assertJsonPath('log.delay_minutes', 5)
            ->assertJsonPath('summary.corridor.avoided', 1)
            ->assertJsonPath('summary.corridor.count', 0);
    }

    public function test_smoked_after_timer_keeps_delay(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->postJson('/smoke-logs', ['type' => 'smoked', 'delay_minutes' => 10])
            ->assertCreated()
            ->assertJsonPath('log.delay_minutes', 10);
    }

    public function test_trigger_and_intensity_can_be_added_afterwards(): void
    {
        $user = User::factory()->create();
        $log = SmokeLog::factory()->for($user)->create();

        $this->actingAs($user)->patchJson("/smoke-logs/{$log->id}", ['trigger' => 'coffee_routine', 'intensity' => 2])
            ->assertOk()
            ->assertJsonPath('log.trigger', 'coffee_routine')
            ->assertJsonPath('log.intensity', 2);
    }

    public function test_undo_removes_the_entry(): void
    {
        $user = User::factory()->create();
        $log = SmokeLog::factory()->for($user)->create();

        $this->actingAs($user)->deleteJson("/smoke-logs/{$log->id}")
            ->assertOk()
            ->assertJsonPath('summary.corridor.count', 0);

        $this->assertModelMissing($log);
    }

    public function test_validation_rejects_unknown_values(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->postJson('/smoke-logs', ['type' => 'vaped', 'trigger' => 'weather', 'intensity' => 5])
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['type', 'trigger', 'intensity']);
    }

    public function test_entries_of_other_users_cannot_be_changed_or_deleted(): void
    {
        $owner = User::factory()->create();
        $other = User::factory()->create();
        $log = SmokeLog::factory()->for($owner)->create();

        $this->actingAs($other)->patchJson("/smoke-logs/{$log->id}", ['intensity' => 1])->assertForbidden();
        $this->actingAs($other)->deleteJson("/smoke-logs/{$log->id}")->assertForbidden();
        $this->assertModelExists($log);
    }

    public function test_guests_cannot_log(): void
    {
        $this->postJson('/smoke-logs', ['type' => 'smoked'])->assertUnauthorized();
    }
}
