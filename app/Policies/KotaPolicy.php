<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Kota;
use Illuminate\Auth\Access\HandlesAuthorization;

class KotaPolicy
{
    use HandlesAuthorization;

    public function create(User $user)
    {
        return $user->id > 0;
    }

    public function update(User $user, Kota $kota)
    {
        return $user->id === $kota->user_id;
    }

    public function delete(User $user, Kota $kota)
    {
        return $user->id === $kota->user_id;
    }
}
