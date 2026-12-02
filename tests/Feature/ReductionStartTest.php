<?php

namespace Tests\Feature;

use App\Models\SmokeLog;
use App\Models\User;
use App\Services\PatternInsightService;
use App\Services\ReductionMetricsService;
use App\Services\SmokeFreeWindowService;
use Carbon\CarbonImmutable;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ReductionStartTest extends TestCase
{
    use RefreshDatabase;

    public function test_new_registration_starts_in_preparation(): void
    {
        $this->post('/register', [
            'name' => 'Neu',
            'email' => 'neu@example.test',
            'password' => 'geheim-passwort-123',
            'password_confirmation' => 'geheim-passwort-123',
        ]);

        $user = User::query()->where('email', 'neu@example.test')->firstOrFail();
        $this->assertNull($user->setting()->reduction_started_at);

        $this->actingAs($user)->get('/heute')->assertOk()->assertSee('Bereit, wenn du es bist');
        $this->actingAs($user)->getJson('/heute/summary')
            ->assertJsonPath('reduction.started', false)
            ->assertJsonPath('island.since', null)
            ->assertJsonPath('island.minutes', 0)
            ->assertJsonPath('savings.total', 0);
    }

    public function test_nothing_is_counted_before_the_start(): void
    {
        $this->travelTo(CarbonImmutable::parse('2026-12-01 18:00'));
        $user = User::factory()->preparing()->create(['created_at' => now()->subDays(5)]);
        SmokeLog::factory()->count(3)->for($user)->at('2026-11-29 09:00:00')->create();

        $totals = app(ReductionMetricsService::class)->totals($user, now());

        $this->assertSame(0.0, $totals['money_saved']);
        $this->assertSame(0, $totals['active_days']);
        $this->assertSame(0, app(SmokeFreeWindowService::class)->currentSmokeFreeMinutes($user, now()));
    }

    public function test_reduction_can_be_started_now_and_counts_from_then(): void
    {
        $this->travelTo(CarbonImmutable::parse('2026-12-01 10:00'));
        $user = User::factory()->preparing()->create();
        $user->setting()->update(['baseline_daily_cigarettes' => 10, 'pack_price' => 10, 'cigarettes_per_pack' => 20]);
        SmokeLog::factory()->count(4)->for($user)->at('2026-12-01 08:00:00')->create();

        $this->actingAs($user)->putJson('/settings/reduction-start', [])
            ->assertOk()
            ->assertJsonPath('settings.reduction_started', true);

        $this->travelTo(CarbonImmutable::parse('2026-12-01 12:00'));
        $summary = $this->actingAs($user)->getJson('/heute/summary')->assertOk();

        // Die vier Zigaretten vor dem Start zählen nicht: 10 × 0,50 € gespart.
        $summary->assertJsonPath('reduction.started', true)
            ->assertJsonPath('island.minutes', 120)
            ->assertJsonPath('savings.total', 5);
    }

    public function test_start_can_be_planned_for_a_later_day(): void
    {
        $this->travelTo(CarbonImmutable::parse('2026-12-01 10:00'));
        $user = User::factory()->preparing()->create();

        $this->actingAs($user)->putJson('/settings/reduction-start', ['date' => '2026-12-07'])
            ->assertOk()
            ->assertJsonPath('settings.reduction_started', false);

        $this->assertSame('2026-12-07 00:00:00', $user->fresh()->setting()->reduction_started_at->format('Y-m-d H:i:s'));
        $this->actingAs($user)->get('/ziele')->assertOk()->assertSee('Start der Reduktion');

        $this->travelTo(CarbonImmutable::parse('2026-12-07 09:00'));
        $this->actingAs($user)->getJson('/heute/summary')
            ->assertJsonPath('reduction.started', true)
            ->assertJsonPath('island.minutes', 540);
    }

    public function test_planned_date_must_be_within_the_next_60_days(): void
    {
        $this->travelTo(CarbonImmutable::parse('2026-12-01 10:00'));
        $user = User::factory()->preparing()->create();

        $this->actingAs($user)->putJson('/settings/reduction-start', ['date' => '2026-11-30'])
            ->assertJsonValidationErrors('date');
        $this->actingAs($user)->putJson('/settings/reduction-start', ['date' => '2027-03-01'])
            ->assertJsonValidationErrors('date');
    }

    public function test_reduction_can_be_reset_to_preparation(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->deleteJson('/settings/reduction-start')
            ->assertOk()
            ->assertJsonPath('settings.reduction_started_at', null)
            ->assertJsonPath('settings.reduction_started', false);
    }

    public function test_radar_shows_no_day_band_for_yesterday_before_the_start(): void
    {
        $this->travelTo(CarbonImmutable::parse('2026-12-02 11:00'));
        $user = User::factory()->preparing()->create(['created_at' => now()->subDays(3)]);
        $user->setting()->update(['reduction_started_at' => '2026-12-02 07:00:00']);

        $this->actingAs($user)->get('/radar')->assertOk()
            ->assertSee('Gestern lag vor deinem Start')
            ->assertDontSee('16 Std. 00 Min.');
    }

    public function test_radar_shows_day_band_once_yesterday_belongs_to_the_reduction(): void
    {
        $this->travelTo(CarbonImmutable::parse('2026-12-02 11:00'));
        $user = User::factory()->preparing()->create(['created_at' => now()->subDays(3)]);
        $user->setting()->update(['reduction_started_at' => '2026-12-01 07:00:00']);
        SmokeLog::factory()->for($user)->at('2026-12-01 12:00:00')->create();

        $this->actingAs($user)->get('/radar')->assertOk()
            ->assertDontSee('Gestern lag vor deinem Start')
            ->assertSee('Längste Insel: ', false);
    }

    public function test_heatmap_and_triggers_ignore_entries_before_the_start_day(): void
    {
        $this->travelTo(CarbonImmutable::parse('2026-12-02 11:00'));
        $user = User::factory()->preparing()->create(['created_at' => now()->subDays(3)]);
        $user->setting()->update(['reduction_started_at' => '2026-12-02 07:30:00']);
        SmokeLog::factory()->for($user)->at('2026-11-30 16:00:00')->create(['trigger' => 'stress']);
        SmokeLog::factory()->count(2)->for($user)->at('2026-12-02 07:00:00')->create();

        $patterns = app(PatternInsightService::class);
        $heatmap = $patterns->heatmap($user, now());

        $this->assertSame(0, $heatmap['cells'][3][0]); // Mo 15–18 Uhr: vor dem Start
        $this->assertSame(2, $heatmap['cells'][0][2]); // Mi 6–9 Uhr: Starttag zählt ganz
        $this->assertSame(0, collect($patterns->triggerDistribution($user, now()))->sum('count'));
    }

    public function test_guests_cannot_change_the_start(): void
    {
        $this->putJson('/settings/reduction-start', [])->assertUnauthorized();
    }
}
