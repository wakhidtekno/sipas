<?php

namespace App\Policies;

use App\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class DisposisiPolicy
{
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
}
