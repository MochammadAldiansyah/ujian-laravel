<?php

namespace App\Enums;

/**
 * Defines the available user roles in the medical system.
 */
enum UserRole: string
{
    case Admin   = 'admin';
    case Doctor  = 'doctor';
    case Patient = 'patient';

    /**
     * Get the human-readable label for the role.
     */
    public function label(): string
    {
        return match ($this) {
            self::Admin   => 'Administrator',
            self::Doctor  => 'Doctor',
            self::Patient => 'Patient',
        };
    }

    /**
     * Get the dashboard route name for the role.
     */
    public function dashboardRoute(): string
    {
        return match ($this) {
            self::Admin   => 'admin.dashboard',
            self::Doctor  => 'doctor.dashboard',
            self::Patient => 'patient.dashboard',
        };
    }

    /**
     * Get the badge color class for the role.
     */
    public function color(): string
    {
        return match ($this) {
            self::Admin   => 'red',
            self::Doctor  => 'blue',
            self::Patient => 'green',
        };
    }
}
