<?php

namespace App\Enums;

enum UserRole: string
{
    case Resident = 'resident';
    case Cleaner = 'cleaner';
    case Verifier = 'verifier';
    case Admin = 'admin';

    public function label(): string
    {
        return match ($this) {
            self::Resident => 'Resident',
            self::Cleaner => 'Cleaner',
            self::Verifier => 'Recycling verifier',
            self::Admin => 'Management',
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
     */
    public function canVerifyRecycling(): bool
    {
        return in_array($this, [self::Verifier, self::Admin], true);
    }

    public function isStaff(): bool
    {
        return $this !== self::Resident;
    }
}
