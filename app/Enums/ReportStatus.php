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
            self::Pending => __('Pending'),
            self::InProgress => __('In progress'),
            self::Resolved => __('Resolved'),
        };
    }

    /**
     * Badge style used by the status-badge component (see .badge-* in app.css).
     */
    public function tone(): string
    {
        return match ($this) {
            self::Pending => 'pending',
            self::InProgress => 'progress',
            self::Resolved => 'done',
        };
    }

    public function isOpen(): bool
    {
        return $this !== self::Resolved;
    }
}
