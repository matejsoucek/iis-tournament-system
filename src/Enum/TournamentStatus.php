<?php

namespace App\Enum;

enum TournamentStatus: string
{
    case Pending = 'pending';
    case Rejected = 'rejected';
    case Registration = 'registration';
    case Running = 'running';
    case Finished = 'finished';

    public function label(): string
    {
        return match ($this) {
            self::Pending => 'Čeká na schválení',
            self::Rejected => 'Zamítnutý',
            self::Registration => 'Registrace',
            self::Running => 'Probíhá',
            self::Finished => 'Ukončený',
        };
    }

    public function color(): string
    {
        return match ($this) {
            self::Pending => 'warning',
            self::Rejected => 'danger',
            self::Registration => 'primary',
            self::Running => 'success',
            self::Finished => 'secondary',
        };
    }

    public static function public(): array
    {
        return [self::Registration, self::Running, self::Finished];
    }
}
