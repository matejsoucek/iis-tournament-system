<?php

namespace App\Enum;

enum TournamentType: string
{
    case Individual = 'individual';
    case Team = 'team';

    public function label(): string
    {
        return match ($this) {
            self::Individual => 'Jednotlivci',
            self::Team => 'Týmy',
        };
    }
}
