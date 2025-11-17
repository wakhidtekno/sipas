<?php

namespace App\Policies;

use App\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class SuratPolicy
{
    /**
     * Create a new policy instance.
     */
    use HandlesAuthorization;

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
        return $user->role !== 'user';
    }
    public function trash(User $user)
    {
        return $user->role == 'superadmin';
    }
    public function emptyTrash(User $user)
    {
        return $user->role == 'superadmin';
    }
    public function restore(User  $user)
    {
        return $user->role == 'superadmin';
    }

}
