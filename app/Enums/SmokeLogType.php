<?php

namespace App\Enums;

enum SmokeLogType: string
{
    case Smoked = 'smoked';
    case Resisted = 'resisted';
    case PostponedSuccess = 'postponed_success';

    public function label(): string
    {
        return match ($this) {
            self::Smoked => 'Geraucht',
            self::Resisted => 'Verlangen abgewehrt',
            self::PostponedSuccess => 'Erfolgreich aufgeschoben',
        };
    }
}
