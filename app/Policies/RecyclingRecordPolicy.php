<?php

namespace App\Policies;

use App\Enums\RecyclingStatus;
use App\Models\RecyclingRecord;
use App\Models\User;

class RecyclingRecordPolicy
{
    public function view(User $user, RecyclingRecord $recyclingRecord): bool
    {
        return $user->role->canVerifyRecycling() || $recyclingRecord->user_id === $user->id;
    }

    /**
     * Only the designated verifier (or management) can confirm a weight, and never their own drop-off.
     */
    public function verify(User $user, RecyclingRecord $recyclingRecord): bool
    {
        return $user->role->canVerifyRecycling()
            && $recyclingRecord->user_id !== $user->id
            && $recyclingRecord->status === RecyclingStatus::Pending;
    }

    public function delete(User $user, RecyclingRecord $recyclingRecord): bool
    {
        return $recyclingRecord->user_id === $user->id && $recyclingRecord->status === RecyclingStatus::Pending;
    }
}
