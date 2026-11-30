<?php

namespace App\Enums;

enum SmokeTrigger: string
{
    case Stress = 'stress';
    case CoffeeRoutine = 'coffee_routine';
    case Break = 'break';
    case Boredom = 'boredom';
    case Social = 'social';
    case Other = 'other';

    public function label(): string
    {
        return match ($this) {
            self::Stress => 'Stress',
            self::CoffeeRoutine => 'Kaffee / Routine',
            self::Break => 'Pause',
            self::Boredom => 'Langeweile',
            self::Social => 'Geselligkeit',
            self::Other => 'Anderes',
        };
    }

    /**
     * Ruhiger, konkreter Tipp für den häufigsten Auslöser.
     */
    public function tip(): string
    {
        return match ($this) {
            self::Stress => 'Hier hilft der Atem-Reset am besten – 60 Sekunden reichen oft.',
            self::CoffeeRoutine => 'Vielleicht passt ein kleines neues Ritual zum Kaffee – ein Glas Wasser, ein kurzer Blick aus dem Fenster.',
            self::Break => 'Eine Pause darf auch ein kurzer Gang an der frischen Luft sein – mit Atem-Reset.',
            self::Boredom => 'Ein kurzer Aufschub mit Ablenkung hilft oft – das Verlangen zieht meist nach wenigen Minuten vorbei.',
            self::Social => 'In Gesellschaft hilft ein kleiner Plan vorab – zum Beispiel ein Aufschub von 10 Minuten.',
            self::Other => 'Beobachte einfach weiter – Muster zeigen sich mit der Zeit.',
        };
    }

    /** @return array<string, string> */
    public static function options(): array
    {
        $out = [];
        foreach (self::cases() as $case) {
            $out[$case->value] = $case->label();
        }

        return $out;
    }
}
