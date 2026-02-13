<?php

namespace App\Policies;

use App\Models\User;

class UserPolicy
{
    /**
     * Determina se o usuário pode atualizar outro usuário.
     * Só permite atualizar a si próprio.
     */
    public function update(User $authUser, User $user)
    {
        return $authUser->id === $user->id;
    }

    /**
     * Determina se o usuário pode deletar outro usuário.
     * Só permite deletar a si próprio.
     */
    public function delete(User $authUser, User $user)
    {
        return $authUser->id === $user->id;
    }
}
