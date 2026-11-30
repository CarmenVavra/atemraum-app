<?php

namespace App\Models;

use Carbon\CarbonInterface;
use Database\Factories\UserFactory;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

/**
 * E-Mail-Bestätigung wird angeboten (sichert „Passwort vergessen“ ab), blockiert aber keine Bereiche.
 */
class User extends Authenticatable implements MustVerifyEmail
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
    ];

    /**
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    /** @return HasOne<UserSetting, $this> */
    public function settings(): HasOne
    {
        return $this->hasOne(UserSetting::class);
    }

    /** @return HasMany<DayStatus, $this> */
    public function dayStatuses(): HasMany
    {
        return $this->hasMany(DayStatus::class);
    }

    /** @return HasMany<SmokeLog, $this> */
    public function smokeLogs(): HasMany
    {
        return $this->hasMany(SmokeLog::class);
    }

    /** @return HasMany<BreathingSession, $this> */
    public function breathingSessions(): HasMany
    {
        return $this->hasMany(BreathingSession::class);
    }

    /** @return HasMany<VitalLog, $this> */
    public function vitalLogs(): HasMany
    {
        return $this->hasMany(VitalLog::class);
    }

    /** @return HasMany<Checkup, $this> */
    public function checkups(): HasMany
    {
        return $this->hasMany(Checkup::class);
    }

    /** @return HasMany<DoctorQuestion, $this> */
    public function doctorQuestions(): HasMany
    {
        return $this->hasMany(DoctorQuestion::class);
    }

    /** @return HasMany<SmokeFreeWindow, $this> */
    public function smokeFreeWindows(): HasMany
    {
        return $this->hasMany(SmokeFreeWindow::class);
    }

    /** @return HasMany<RewardGoal, $this> */
    public function rewardGoals(): HasMany
    {
        return $this->hasMany(RewardGoal::class)->orderBy('position')->orderBy('id');
    }

    /**
     * Einstellungen holen – werden bei Bedarf mit ruhigen Standardwerten angelegt.
     */
    public function setting(): UserSetting
    {
        $settings = $this->relationLoaded('settings') ? $this->settings : null;
        $settings ??= $this->settings()->firstOrCreate([]);
        $this->setRelation('settings', $settings);

        return $settings;
    }

    public function dayStatusFor(CarbonInterface $date): DayStatus
    {
        return $this->dayStatuses()->firstOrNew(['date' => $date->toDateString()], [
            'hard_day' => false,
            'smoke_free_day' => false,
        ]);
    }
}
