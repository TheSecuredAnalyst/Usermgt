<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Visitor;

class VisitorPolicy
{
    /**
     * Officers may only view/update visitors assigned to them; admins may act on any visitor.
     */
    public function view(User $user, Visitor $visitor): bool
    {
        return $user->isAdmin() || $visitor->assigned_officer_id === $user->id;
    }

    public function update(User $user, Visitor $visitor): bool
    {
        return $user->isAdmin() || $visitor->assigned_officer_id === $user->id;
    }

    public function logOutreach(User $user, Visitor $visitor): bool
    {
        return $user->isAdmin() || $visitor->assigned_officer_id === $user->id;
    }
}
