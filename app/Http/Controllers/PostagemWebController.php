<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Postagem;
use App\Models\Categoria;
use App\Services\PostagemService;

class PostagemWebController extends Controller
{
    protected PostagemService $postagemService;

    public function __construct(PostagemService $postagemService)
    {
        $this->postagemService = $postagemService;
    }

    public function index(Request $request)
    {
        $query = Postagem::with(['categoria', 'user']);

        if ($request->filled('titulo')) {
            $query->where('titulo', 'like', "%{$request->titulo}%");
        }

        if ($request->filled('categoria')) {
            $query->where('categoria_id', $request->categoria); 
        }

        if ($request->filled('tag')) {
            $query->where('tag', 'like', "%{$request->tag}%");
        }

        $postagens = $query->paginate(5);

        $categorias = Categoria::all();

        return view('postagens.index', [
            'postagens' => $postagens,
            'categorias' => $categorias,
            'filtros' => $request->all()
        ]);
    }

    public function show($id)
    {
        $postagem = Postagem::with(['categoria', 'user'])->findOrFail($id);
        return view('postagens.show', compact('postagem'));
    }

    public function create()
    {
        $categorias = Categoria::all();
        return view('postagens.create', compact('categorias'));
    }

   public function store(Request $request)
    {
        $data = $request->only(['titulo', 'conteudo', 'categoria', 'tag', 'resumo']);

        $userId = auth()->id(); 

        $postagem = $this->postagemService->criar($data, $userId);

        return redirect()
            ->route('postagens.show', $postagem->id)
            ->with('success', 'Postagem criada com sucesso!');
    }

    public function edit(int $id)
    {
        $postagem = Postagem::findOrFail($id);
        $this->authorize('update', $postagem);

        return view('postagens.edit', compact('postagem'));
    }

    public function update(Request $request, int $id)
    {
        $postagem = Postagem::findOrFail($id);
        $this->authorize('update', $postagem);

        $data = $request->only(['titulo', 'conteudo', 'categoria', 'tag', 'resumo']);

        $postagem = $this->postagemService->atualizar($postagem, $data);

        return redirect()
            ->route('postagens.show', $postagem->id)
            ->with('success', 'Postagem atualizada com sucesso!');
    }

    public function destroy(int $id)
    {
        $postagem = Postagem::findOrFail($id);
        $this->authorize('delete', $postagem);

        $this->postagemService->deletar($postagem);

        return redirect()->route('postagens.index')
                         ->with('success', 'Postagem deletada com sucesso!');
    }
}
