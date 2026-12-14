<?php

namespace App\Enums;

enum RecyclingStatus: string
{
    case Pending = 'pending';
    case Verified = 'verified';
    case Rejected = 'rejected';

    public function label(): string
    {
        return match ($this) {
            self::Pending => 'Awaiting verification',
            self::Verified => 'Verified',
            self::Rejected => 'Rejected',
        };
    }

    /**
     * Badge style used by the status-badge component (see .badge-* in app.css).
     */
    public function tone(): string
    {
        return match ($this) {
            self::Pending => 'pending',
            self::Verified => 'done',
            self::Rejected => 'rejected',
        };
    }
}
