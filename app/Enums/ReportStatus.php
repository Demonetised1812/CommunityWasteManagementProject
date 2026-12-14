<?php

namespace App\Enums;

enum ReportStatus: string
{
    case Pending = 'pending';
    case InProgress = 'in_progress';
    case Resolved = 'resolved';

    public function label(): string
    {
        return match ($this) {
            self::Pending => 'Pending',
            self::InProgress => 'In progress',
            self::Resolved => 'Resolved',
        };
    }

    /**
     * Visual tone used by the status badge component.
     */
    public function tone(): string
    {
        return match ($this) {
            self::Pending => 'amber',
            self::InProgress => 'sky',
            self::Resolved => 'emerald',
        };
    }

    public function isOpen(): bool
    {
        return $this !== self::Resolved;
    }
}
