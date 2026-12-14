<?php

namespace App\Policies;

use App\Enums\UserRole;
use App\Models\User;

class GuideItemPolicy
{
    /**
     * Only management can edit the accepted-materials list.
     */
    public function manage(User $user): bool
    {
        return $user->hasRole(UserRole::Admin);
    }
}
