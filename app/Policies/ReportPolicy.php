<?php

namespace App\Policies;

use App\Enums\ReportStatus;
use App\Models\Report;
use App\Models\User;

class ReportPolicy
{
    /**
     * Residents see their own reports; cleaners and management see every report.
     */
    public function view(User $user, Report $report): bool
    {
        return $user->role->canHandleReports() || $report->user_id === $user->id;
    }

    public function create(User $user): bool
    {
        return true;
    }

    public function updateStatus(User $user, Report $report): bool
    {
        return $user->role->canHandleReports();
    }

    /**
     * Residents may withdraw a report while nobody has started on it yet.
     */
    public function delete(User $user, Report $report): bool
    {
        return $report->user_id === $user->id && $report->status === ReportStatus::Pending;
    }
}
