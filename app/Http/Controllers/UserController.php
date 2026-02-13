<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use App\Services\UserService;

class UserController extends Controller
{
    protected $service;

    public function __construct(UserService $service)
    {
        $this->service = $service;
        $this->middleware('auth:sanctum')->except(['index', 'show']);
    }

    /**
     * Listar todos os usuários
     */
    public function index()
    {
        try {
            $users = $this->service->getAllUsers();

            return response()->json([
                'success' => true,
                'data' => $users
            ]);
        } catch (\Throwable $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erro ao buscar usuários',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Mostrar usuário específico
     */
    public function show(string $id)
    {
        try {
            $user = $this->service->getUserById($id);
            return response()->json([
                'success' => true,
                'data' => $user
            ]);
        } catch (\Throwable $e) {
            return response()->json([
                'success' => false,
                'message' => 'Usuário não encontrado',
                'error' => $e->getMessage()
            ], 404);
        }
    }

    /**
     * Atualizar usuário (apenas o próprio usuário)
     */
    public function update(Request $request, string $id)
    {
        $user = $this->service->getUserById($id);

        $this->authorize('update', $user);

        $updatedUser = $this->service->updateUser($user, $request->only(['name', 'email']));

        return response()->json([
            'success' => true,
            'data' => $updatedUser
        ]);
    }

    /**
     * Deletar usuário (apenas o próprio usuário)
     */
    public function destroy(string $id)
    {
        $user = $this->service->getUserById($id);

        $this->authorize('delete', $user);

        $this->service->deleteUser($user);

        return response()->json([
            'success' => true,
            'message' => 'Usuário deletado.'
        ]);
    }
}
