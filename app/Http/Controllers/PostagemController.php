<?php

namespace App\Http\Controllers;

use App\Models\Postagem;
use Illuminate\Http\Request;
use App\Services\PostagemService;
use App\Http\Requests\StorePostagemRequest;

class PostagemController extends Controller
{
    protected $postagemService;

    public function __construct(PostagemService $postagemService)
    {
        $this->middleware('auth:sanctum')->except(['index']);
        $this->postagemService = $postagemService;
    }

    /**
     * Listar todas as postagens (público)
     */
    public function index()
    {
        $posts = $this->postagemService->listar();
        return response()->json($posts);
    }

    /**
     * Criar uma nova postagem (somente usuário logado)
     */
   public function store(StorePostagemRequest $request)
    {   
        try {
            $postagem = $this->postagemService->criar($request->validated(), $request->user()->id);

            return response()->json([
                'success' => true,
                'data' => $postagem
            ], 201);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Atualizar postagem (somente dono)
     */
    public function update(Request $request, Postagem $postagem)
    {
        $this->authorize('update', $postagem);

        $request->validate([
            'titulo' => 'sometimes|string|max:255',
            'conteudo' => 'sometimes|string',
            'categoria' => 'nullable|string|max:255',
        ]);

        $dados = $request->only(['titulo', 'conteudo', 'categoria']);

        $postagem = $this->postagemService->atualizar($postagem, $dados);

        return response()->json($postagem, 200);
    }

    /**
     * Deletar postagem (somente dono)
     */
    public function destroy(Postagem $postagem)
    {
        $this->authorize('delete', $postagem);

        $this->postagemService->deletar($postagem);

        return response()->json(['message' => 'Postagem deletada'], 200);
    }
}
