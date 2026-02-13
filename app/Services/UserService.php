<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Database\Eloquent\Collection;

class UserService
{
    /**
     * Retorna todos os usuários.
     */
    public function getAllUsers(): Collection
    {
        return User::select('id', 'name', 'email', 'email_verified_at', 'created_at', 'updated_at')->get();
    }

    /**
     * Retorna um usuário pelo ID.
     */
    public function getUserById(string $id): User
    {
        return User::findOrFail($id);
    }

    /**
     * Atualiza um usuário com os dados fornecidos.
     */
    public function updateUser(User $user, array $data): User
    {
        $user->update($data);
        return $user;
    }

    /**
     * Deleta um usuário.
     */
    public function deleteUser(User $user): void
    {
        $user->delete();
    }
}
