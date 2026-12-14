<?php

namespace App\Enums;

enum UserRole: string
{
    case Resident = 'resident';
    case Cleaner = 'cleaner';
    case Admin = 'admin';

    public function label(): string
    {
        return match ($this) {
            self::Resident => __('Resident'),
            self::Cleaner => __('Cleaner'),
            self::Admin => __('Management'),
        };
    }

    /**
     * Whether this role can triage and resolve waste reports.
     */
    public function canHandleReports(): bool
    {
        return in_array($this, [self::Cleaner, self::Admin], true);
    }

    /**
     * Whether this role can verify recycling drop-off weights.
     * Management weighs drop-offs at the collection point.
     */
    public function canVerifyRecycling(): bool
    {
        return $this === self::Admin;
    }

    public function isStaff(): bool
    {
        return $this !== self::Resident;
    }
}
