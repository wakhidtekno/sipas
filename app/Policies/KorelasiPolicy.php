<?php

namespace App\Policies;

use App\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class KorelasiPolicy
{
    /**
     * Create a new policy instance.
     */
    use HandlesAuthorization;

    public function create(User  $user)
    {
        return $user->role !== 'user';
    }

    public function delete(User  $user)
    {
        return $user->role !== 'user';
    }
}
