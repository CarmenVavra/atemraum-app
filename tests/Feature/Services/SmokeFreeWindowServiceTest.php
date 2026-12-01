<?php

namespace Tests\Feature\Services;

use App\Models\SmokeLog;
use App\Models\User;
use App\Services\SmokeFreeWindowService;
use Carbon\CarbonImmutable;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SmokeFreeWindowServiceTest extends TestCase
{
    use RefreshDatabase;

    private SmokeFreeWindowService $service;

    protected function setUp(): void
    {
        parent::setUp();
        $this->service = app(SmokeFreeWindowService::class);
        CarbonImmutable::setTestNow('2026-11-30 11:00:00');
        $this->travelTo(CarbonImmutable::now());
    }

    public function test_current_smoke_free_minutes_are_measured_from_last_cigarette(): void
    {
        $user = User::factory()->create(['created_at' => now()->subDays(10)]);
        SmokeLog::factory()->for($user)->at(now()->subHours(5))->create();
        SmokeLog::factory()->for($user)->at(now()->subMinutes(135))->create();
        SmokeLog::factory()->for($user)->resisted()->at(now()->subMinutes(10))->create();

        $this->assertSame(135, $this->service->currentSmokeFreeMinutes($user, now()));
    }

    public function test_without_any_cigarette_the_island_starts_at_registration(): void
    {
        $user = User::factory()->create(['created_at' => now()->subHours(3)]);

        $this->assertSame(180, $this->service->currentSmokeFreeMinutes($user, now()));
    }

    public function test_next_milestone_and_progress(): void
    {
        $this->assertSame(20, $this->service->nextMilestone(0));
        $this->assertSame(180, $this->service->nextMilestone(135));
        $this->assertSame(1440, $this->service->nextMilestone(800));
        $this->assertSame(2880, $this->service->nextMilestone(1500));
        $this->assertEqualsWithDelta(0.75, $this->service->milestoneProgress(135), 0.001);
    }

    public function test_island_name_and_end_follow_time_of_day(): void
    {
        $this->assertSame('Vormittags-Insel', $this->service->islandName(CarbonImmutable::parse('2026-11-30 09:41')));
        $this->assertSame('12:00', $this->service->islandEnd(CarbonImmutable::parse('2026-11-30 09:41'))->format('H:i'));
        // weniger als 30 Minuten bis zur Grenze → nächster Abschnitt
        $this->assertSame('17:00', $this->service->islandEnd(CarbonImmutable::parse('2026-11-30 11:45'))->format('H:i'));
        $this->assertSame('Nacht-Insel', $this->service->islandName(CarbonImmutable::parse('2026-11-30 23:10')));
        $this->assertSame('2026-12-01 06:00', $this->service->islandEnd(CarbonImmutable::parse('2026-11-30 23:10'))->format('Y-m-d H:i'));
    }

    public function test_minutes_to_first_cigarette_after_wake_time(): void
    {
        $user = User::factory()->create();
        $user->setting()->update(['wake_time' => '06:30']);
        SmokeLog::factory()->for($user)->at('2026-11-30 07:17:00')->create();
        SmokeLog::factory()->for($user)->at('2026-11-30 09:00:00')->create();

        $this->assertSame(47, $this->service->minutesToFirstCigarette($user->fresh(), CarbonImmutable::parse('2026-11-30')));
        $this->assertNull($this->service->minutesToFirstCigarette($user->fresh(), CarbonImmutable::parse('2026-11-29')));
    }

    public function test_first_cigarette_trend_returns_weekly_averages(): void
    {
        $user = User::factory()->create();
        $user->setting()->update(['wake_time' => '07:00']);
        SmokeLog::factory()->for($user)->at('2026-11-30 07:40:00')->create(); // diese Woche: 40
        SmokeLog::factory()->for($user)->at('2026-11-28 07:20:00')->create(); // diese Woche: 20
        SmokeLog::factory()->for($user)->at('2026-10-06 07:10:00')->create(); // vor 8 Wochen: 10

        $trend = $this->service->firstCigaretteTrend($user->fresh(), now(), 8);

        $this->assertCount(8, $trend);
        $this->assertSame(30, $trend[7]);
        $this->assertSame(10, $trend[0]);
        $this->assertNull($trend[3]);
    }

    public function test_smoke_free_days_count_only_finished_active_days_without_smoking(): void
    {
        $user = User::factory()->create(['created_at' => now()->subDays(30)]);
        // aktiv & rauchfrei
        $user->dayStatuses()->create(['date' => '2026-11-28', 'smoke_free_day' => true]);
        SmokeLog::factory()->for($user)->resisted()->at('2026-11-27 10:00:00')->create();
        // aktiv mit Zigarette
        SmokeLog::factory()->for($user)->at('2026-11-29 10:00:00')->create();
        // heute zählt noch nicht
        $user->dayStatuses()->create(['date' => '2026-11-30', 'smoke_free_day' => true]);

        $this->assertSame(2, $this->service->smokeFreeDaysCount($user, now()));
    }

    public function test_day_band_finds_islands_and_longest_island(): void
    {
        $user = User::factory()->create();
        foreach (['07:50', '09:40', '11:35', '13:10', '15:20', '20:00', '21:15'] as $time) {
            SmokeLog::factory()->for($user)->at("2026-11-29 $time:00")->create();
        }

        $band = $this->service->dayBand($user, CarbonImmutable::parse('2026-11-29'));

        $this->assertCount(7, $band['ticks']);
        $this->assertSame(280, $band['longest']['minutes']); // 15:20 → 20:00
        $this->assertTrue(collect($band['islands'])->every(fn ($i) => $i['minutes'] >= 90));
        $this->assertSame('am Nachmittag', $this->service->partOfDayLabel($band['longest']['start'] + 60));
    }

    public function test_windows_for_day_report_neutral_states(): void
    {
        $user = User::factory()->create();
        $user->setting()->update(['wake_time' => '07:00']);
        $user->smokeFreeWindows()->createMany([
            ['label' => 'Morgens', 'after_wake_minutes' => 30, 'weekdays' => [1, 2, 3, 4, 5, 6, 7]],
            ['label' => 'Vormittags', 'start_time' => '09:00', 'end_time' => '12:00', 'weekdays' => [1, 2, 3, 4, 5]],
            ['label' => 'Abends', 'start_time' => '20:00', 'end_time' => null, 'weekdays' => [1, 2, 3, 4, 5, 6, 7]],
            ['label' => 'Wochenende', 'start_time' => '09:00', 'end_time' => '12:00', 'weekdays' => [6, 7]],
            ['label' => 'Inaktiv', 'start_time' => '09:00', 'end_time' => '12:00', 'weekdays' => [1], 'is_active' => false],
        ]);
        SmokeLog::factory()->for($user)->at('2026-11-30 09:30:00')->create();

        $states = collect($this->service->windowsForDay($user->fresh(), now()))->pluck('state', 'label')->all();

        $this->assertSame(['Morgens' => 'kept', 'Vormittags' => 'different', 'Abends' => 'upcoming'], $states);
    }
}
