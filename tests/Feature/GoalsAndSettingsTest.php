<?php

namespace Tests\Feature;

use App\Models\SmokeLog;
use App\Models\User;
use Carbon\CarbonImmutable;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class GoalsAndSettingsTest extends TestCase
{
    use RefreshDatabase;

    public function test_settings_can_be_updated_and_limit_stays_below_baseline(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->putJson('/settings', ['baseline_daily_cigarettes' => 10, 'daily_limit' => 14, 'pack_price' => 9.1, 'theme' => 'light'])
            ->assertOk()
            ->assertJsonPath('settings.baseline_daily_cigarettes', 10)
            ->assertJsonPath('settings.daily_limit', 10)
            ->assertJsonPath('settings.price_per_cigarette', 0.46)
            ->assertJsonPath('settings.theme', 'light');

        $this->actingAs($user)->get('/heute')->assertSee('data-theme="light"', false);
    }

    public function test_settings_validation(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->putJson('/settings', ['theme' => 'neon', 'daily_limit' => 0, 'wake_time' => '25:99'])
            ->assertJsonValidationErrors(['theme', 'daily_limit', 'wake_time']);
    }

    public function test_limit_suggestion_can_be_accepted_or_snoozed(): void
    {
        $this->travelTo(CarbonImmutable::parse('2026-11-30 10:00'));
        $user = User::factory()->create(['created_at' => now()->subDays(30)]);
        $user->setting()->update(['daily_limit' => 8, 'baseline_daily_cigarettes' => 15]);
        foreach (['2026-11-25', '2026-11-26', '2026-11-27'] as $date) {
            SmokeLog::factory()->count(5)->for($user)->at("$date 09:00:00")->create();
        }

        $this->actingAs($user)->get('/ziele')->assertSee('Vorschlag für nächste Woche');
        $this->actingAs($user)->postJson('/settings/limit-suggestion', ['action' => 'accept'])
            ->assertOk()->assertJsonPath('settings.daily_limit', 7);

        // Danach eine Woche Ruhe
        $this->actingAs($user)->postJson('/settings/limit-suggestion', ['action' => 'accept'])
            ->assertJsonPath('settings.daily_limit', 7);
    }

    public function test_smoke_free_windows_can_be_created_toggled_and_removed(): void
    {
        $user = User::factory()->create();

        $id = $this->actingAs($user)->postJson('/smoke-free-windows', ['label' => 'Mittags', 'start_time' => '12:00', 'end_time' => '13:30', 'weekdays' => [1, 2, 3, 4, 5]])
            ->assertCreated()
            ->assertJsonPath('data.description', '12:00–13:30 · Mo–Fr')
            ->json('data.id');

        $this->actingAs($user)->postJson('/smoke-free-windows', ['label' => 'Nach dem Aufstehen', 'after_wake_minutes' => 45, 'weekdays' => [1, 2, 3, 4, 5, 6, 7]])
            ->assertCreated()
            ->assertJsonPath('data.description', 'Erste 45 Minuten · täglich');

        $this->actingAs($user)->patchJson("/smoke-free-windows/{$id}", ['is_active' => false])->assertJsonPath('data.is_active', false);
        $this->actingAs($user)->deleteJson("/smoke-free-windows/{$id}")->assertOk();
        $this->assertSame(1, $user->smokeFreeWindows()->count());
    }

    public function test_smoke_free_windows_of_others_are_protected(): void
    {
        $window = User::factory()->create()->smokeFreeWindows()->create(['label' => 'Privat', 'start_time' => '09:00', 'end_time' => '10:00', 'weekdays' => [1]]);
        $intruder = User::factory()->create();

        $this->actingAs($intruder)->patchJson("/smoke-free-windows/{$window->id}", ['is_active' => false])->assertForbidden();
        $this->actingAs($intruder)->deleteJson("/smoke-free-windows/{$window->id}")->assertForbidden();
        $this->actingAs($intruder)->patchJson("/reward-goals/{$window->id}", ['title' => 'x'])->assertNotFound();
        $this->assertTrue($window->fresh()->is_active);
    }

    public function test_smoke_free_window_validation(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->postJson('/smoke-free-windows', ['label' => 'Falsch', 'start_time' => '14:00', 'end_time' => '13:00', 'weekdays' => []])
            ->assertJsonValidationErrors(['end_time', 'weekdays']);
    }

    public function test_reward_goals_can_be_created_prioritised_and_removed(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->postJson('/reward-goals', ['title' => 'Wellness-Auszeit', 'target_amount' => 180])->assertCreated();
        $goals = $this->actingAs($user)->postJson('/reward-goals', ['title' => 'Wanderschuhe', 'target_amount' => 120])
            ->assertCreated()
            ->json('goals');

        $this->assertSame(['Wellness-Auszeit', 'Wanderschuhe'], array_column($goals, 'title'));
        $this->assertTrue($goals[0]['active']);

        $second = $goals[1]['id'];
        $moved = $this->actingAs($user)->postJson("/reward-goals/{$second}/move", ['direction' => 'up'])->assertOk()->json('goals');
        $this->assertSame(['Wanderschuhe', 'Wellness-Auszeit'], array_column($moved, 'title'));
        $this->assertTrue($moved[0]['active']);

        // Ganz oben → weiter nach oben ändert nichts
        $same = $this->actingAs($user)->postJson("/reward-goals/{$second}/move", ['direction' => 'up'])->json('goals');
        $this->assertSame('Wanderschuhe', $same[0]['title']);

        $after = $this->actingAs($user)->deleteJson("/reward-goals/{$second}")->assertOk()->json('goals');
        $this->assertSame(['Wellness-Auszeit'], array_column($after, 'title'));
    }

    public function test_reward_goal_validation_and_ownership(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user)->postJson('/reward-goals', ['title' => '', 'target_amount' => 0])
            ->assertJsonValidationErrors(['title', 'target_amount']);

        $foreign = User::factory()->create()->rewardGoals()->create(['title' => 'Fremd', 'target_amount' => 50]);
        $this->actingAs($user)->postJson("/reward-goals/{$foreign->id}/move", ['direction' => 'down'])->assertForbidden();
        $this->actingAs($user)->deleteJson("/reward-goals/{$foreign->id}")->assertForbidden();
    }
}
