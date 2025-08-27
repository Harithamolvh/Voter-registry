<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Voter;

class VoterPolicy
{
    /**
     * Create a new policy instance.
     */
    public function __construct()
    {
        //
    }

    public function viewAny(User $user)
    {
        return true;
    }

    public function view(User $user, Voter $voter)
    {
        return $user->id === $voter->user_id;
    }

    public function create(User $user)
    {
        return true;
    }

    public function update(User $user, Voter $voter)
    {
        return $user->id === $voter->user_id;
    }

    public function delete(User $user, Voter $voter)
    {
        return $user->id === $voter->user_id;
    }

    public function restore(User $user, Voter $voter)
    {
        return $user->id === $voter->user_id;
    }

    public function forceDelete(User $user, Voter $voter)
    {
        return $user->id === $voter->user_id;
    }
}
