<?php

namespace Database\Seeders;

use App\Actions\SetUpNewUser;
use App\Enums\SmokeLogType;
use App\Enums\SmokeTrigger;
use App\Models\User;
use Carbon\CarbonImmutable;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

/**
 * Demo-Daten für die lokale Entwicklung.
 * Login: demo@atemraum.test / atemraum-demo
 */
class DatabaseSeeder extends Seeder
{
    public const DEMO_EMAIL = 'demo@atemraum.test';

    public const DEMO_PASSWORD = 'atemraum-demo';

    public function run(): void
    {
        mt_srand(42);

        DB::transaction(function () {
            $now = CarbonImmutable::now();

            $user = User::query()->updateOrCreate(['email' => self::DEMO_EMAIL], [
                'name' => 'Demo',
                'password' => self::DEMO_PASSWORD,
                'email_verified_at' => $now,
            ]);
            $user->forceFill(['created_at' => $now->subDays(60)])->save();

            (new SetUpNewUser)->handle($user);
            $user->setting()->update(['baseline_daily_cigarettes' => 15, 'pack_price' => 8.20, 'cigarettes_per_pack' => 20, 'daily_limit' => 8, 'wake_time' => '06:45', 'reduction_started_at' => $now->subDays(60)]);
            $user->smokeFreeWindows()->where('label', 'Vormittags')->update(['is_active' => true]);

            $this->seedLogs($user, $now);
            $this->seedVitals($user, $now);

            $user->checkups()->where('title', 'Lunge')->update(['due_date' => $now->addDays(43)->toDateString()]);
            $user->checkups()->where('title', 'Herz-Kreislauf')->update(['due_date' => $now->addDays(65)->toDateString()]);
            $user->checkups()->where('title', 'Blutbild')->update(['done_at' => $now->subDays(47)->toDateString(), 'description' => 'Letzte Kontrolle']);

            $user->doctorQuestions()->createMany([
                ['question' => 'Atemnot beim Treppensteigen – normal beim Reduzieren?'],
                ['question' => 'Blutdruck morgens höher: wann am besten messen?'],
                ['question' => 'Wie oft sollte die Lunge kontrolliert werden?', 'done' => true],
            ]);

            $user->rewardGoals()->createMany([
                ['title' => 'Wellness-Auszeit', 'target_amount' => 180, 'position' => 0],
                ['title' => 'Neue Wanderschuhe', 'target_amount' => 120, 'position' => 1],
                ['title' => 'Wochenende an der Ostsee', 'target_amount' => 350, 'initial_amount' => 60, 'position' => 2],
            ]);
        });
    }

    private function seedLogs(User $user, CarbonImmutable $now): void
    {
        $triggers = [
            SmokeTrigger::Stress, SmokeTrigger::Stress, SmokeTrigger::Stress,
            SmokeTrigger::CoffeeRoutine, SmokeTrigger::CoffeeRoutine,
            SmokeTrigger::Break, SmokeTrigger::Boredom, SmokeTrigger::Social, null,
        ];
        $rows = [];

        for ($daysAgo = 56; $daysAgo >= 1; $daysAgo--) {
            $day = $now->subDays($daysAgo)->startOfDay();
            // Rauchfreie Tage dazwischen
            if (in_array($daysAgo, [3, 9, 15, 20, 26, 31, 38, 44, 50], true)) {
                $user->dayStatuses()->create(['date' => $day->toDateString(), 'smoke_free_day' => true]);
                $rows[] = $this->row($user, SmokeLogType::Resisted, $day->setTime(16, 10), SmokeTrigger::Stress);

                continue;
            }
            if ($daysAgo % 6 === 0) {
                $user->dayStatuses()->create(['date' => $day->toDateString(), 'hard_day' => true]);
            }

            $count = (int) round(8 + $daysAgo / 11) + mt_rand(-1, 1);
            $firstAfterWake = 18 + (int) ((56 - $daysAgo) / 56 * 30) + mt_rand(-4, 4);
            $times = [$day->setTime(6, 45)->addMinutes($firstAfterWake)];
            $minute = 8 * 60 + 30;
            for ($i = 1; $i < $count; $i++) {
                $minute += mt_rand(50, 120);
                if ($minute > 23 * 60 + 30) {
                    break;
                }
                $times[] = $day->addMinutes($minute);
            }
            foreach ($times as $time) {
                $rows[] = $this->row($user, SmokeLogType::Smoked, $time, $triggers[mt_rand(0, count($triggers) - 1)], mt_rand(1, 3));
            }
            for ($p = 0; $p < mt_rand(1, 3); $p++) {
                $rows[] = $this->row($user, SmokeLogType::PostponedSuccess, $day->setTime(mt_rand(14, 18), mt_rand(0, 59)), SmokeTrigger::Stress, 2, 5);
            }
        }

        // Heute: bis jetzt ein paar Einträge, letzte Zigarette vor gut 2 Stunden
        foreach ([-6 * 60, -4 * 60, -135] as $offset) {
            $time = $now->addMinutes($offset);
            if ($time->isSameDay($now)) {
                $rows[] = $this->row($user, SmokeLogType::Smoked, $time, SmokeTrigger::CoffeeRoutine, 2);
            }
        }
        $rows[] = $this->row($user, SmokeLogType::PostponedSuccess, $now->subMinutes(60), SmokeTrigger::Stress, 2, 10);

        foreach (array_chunk($rows, 200) as $chunk) {
            DB::table('smoke_logs')->insert($chunk);
        }

        $user->breathingSessions()->create(['planned_seconds' => 120, 'duration_seconds' => 120, 'completed' => true, 'feeling' => 'calmer', 'started_at' => $now->subMinutes(90)]);
    }

    /** @return array<string, mixed> */
    private function row(User $user, SmokeLogType $type, CarbonImmutable $at, ?SmokeTrigger $trigger = null, ?int $intensity = null, ?int $delay = null): array
    {
        return [
            'user_id' => $user->id,
            'type' => $type->value,
            'trigger' => $trigger?->value,
            'intensity' => $intensity,
            'delay_minutes' => $delay,
            'logged_at' => $at->toDateTimeString(),
            'created_at' => $at->toDateTimeString(),
            'updated_at' => $at->toDateTimeString(),
        ];
    }

    private function seedVitals(User $user, CarbonImmutable $now): void
    {
        for ($daysAgo = 30; $daysAgo >= 1; $daysAgo--) {
            $trend = (30 - $daysAgo) / 30;
            $user->vitalLogs()->create([
                'date' => $now->subDays($daysAgo)->toDateString(),
                'sleep_quality' => max(1, min(5, (int) round(3 + $trend + mt_rand(-1, 1) * 0.6))),
                'energy_level' => max(1, min(5, (int) round(3 + $trend * 0.8 + mt_rand(-1, 1) * 0.6))),
                'breathing_comfort' => max(1, min(5, (int) round(2.8 + $trend + mt_rand(-1, 1) * 0.5))),
                'systolic_bp' => $daysAgo % 2 === 0 ? 136 - (int) ($trend * 8) + mt_rand(-3, 3) : null,
                'diastolic_bp' => $daysAgo % 2 === 0 ? 86 - (int) ($trend * 4) + mt_rand(-2, 2) : null,
                'resting_heart_rate' => $daysAgo % 2 === 0 ? 72 - (int) ($trend * 4) + mt_rand(-2, 2) : null,
            ]);
        }
    }
}
