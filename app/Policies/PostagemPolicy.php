<?php

namespace App\Policies;

use App\Models\Postagem;
use App\Models\User;

class PostagemPolicy
{

    public function create(User $user)
    {
        return $user !== null;
    }

    public function update(User $user, Postagem $postagem)
    {
        return $user->id === $postagem->user_id;
    }

    public function delete(User $user, Postagem $postagem)
    {
        return $user->id === $postagem->user_id;
    }

}
