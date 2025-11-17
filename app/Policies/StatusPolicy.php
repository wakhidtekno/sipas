<?php

namespace App\Policies;

use App\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class StatusPolicy
{
    use HandlesAuthorization;

    public function viewAny(User  $user)
    {
        return $user->role !== 'user';
    }
    public function view(User  $user)
    {
        return $user->role !== 'user';
    }
    public function create(User  $user)
    {
        return $user->role !== 'user';
    }

    public function update(User  $user)
    {
        return $user->role !== 'user';
    }

    public function delete(User  $user)
    {
        return $user->role === 'superadmin';
    }
        public function restore(User  $user)
    {
        return $user->role == 'superadmin';
    }
}
