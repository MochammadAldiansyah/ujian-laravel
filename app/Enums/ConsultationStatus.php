<?php

namespace App\Enums;

/**
 * Status lifecycle for consultations (chat sessions).
 */
enum ConsultationStatus: string
{
    case Active    = 'active';
    case Completed = 'completed';
    case Closed    = 'closed';

    public function label(): string
    {
        return match ($this) {
            self::Active    => 'Active',
            self::Completed => 'Completed',
            self::Closed    => 'Closed',
        };
    }

    public function color(): string
    {
        return match ($this) {
            self::Active    => 'green',
            self::Completed => 'blue',
            self::Closed    => 'gray',
        };
    }
}
