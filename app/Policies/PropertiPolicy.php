<?php

namespace App\Policies;

use App\Models\Properti;
use App\Models\User;

class PropertiPolicy
{
    public function update(User $user, Properti $properti): bool
    {
        return (int) $properti->owner_id === (int) $user->id;
    }

    public function delete(User $user, Properti $properti): bool
    {
        return $this->update($user, $properti);
    }
}