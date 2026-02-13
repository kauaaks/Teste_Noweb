<?php

namespace App\Services;

use App\Models\Postagem;
use App\Models\Categoria;
use Illuminate\Http\Request;

class PostagemService
{

    public function listar(array $filtros = [], $perPage = 5)
    {
        $query = Postagem::with(['categoria', 'user']);

        if (!empty($filtros['categoria'])) {
            $query->whereHas('categoria', function ($q) use ($filtros) {
                $q->where('nome', $filtros['categoria']);
            });
        }

        if (!empty($filtros['titulo'])) {
            $query->where('titulo', 'like', '%'.$filtros['titulo'].'%');
        }

        if (!empty($filtros['tag'])) {
            $query->where('tag', 'like', '%' . $filtros['tag'] . '%');
        }

        return $query->paginate($perPage);
    }

    public function criar(array $data, int $userId): Postagem
    {
        try {
            $categoria = Categoria::firstOrCreate(
                ['nome' => $data['categoria']]
            );

             $postagem = Postagem::create([
                'titulo' => $data['titulo'],
                'conteudo' => $data['conteudo'],
                'resumo' => $data['resumo'],  
                'tag' => $data['tag'] ?? null, 
                'user_id' => $userId,
                'categoria_id' => $categoria->id,
            ]);

            return $postagem->load(['categoria', 'user']);
        } catch (\Throwable $e) {
            throw new \Exception('Erro ao criar a postagem: ' . $e->getMessage());
    }
    }

    public function atualizar(Postagem $postagem, array $dados)
    {
        if (!empty($dados['categoria'])) {
            $categoria = Categoria::firstOrCreate(['nome' => $dados['categoria']]);
            $postagem->categoria_id = $categoria->id;
        }

        $postagem->fill([
            'titulo' => $dados['titulo'] ?? $postagem->titulo,
            'conteudo' => $dados['conteudo'] ?? $postagem->conteudo,
            'resumo' => $dados['resumo'] ?? $postagem->resumo,
            'tag' => $dados['tag'] ?? $postagem->tag,
        ]);

        $postagem->save();

        return $postagem->load(['categoria', 'user']);
    }

    public function deletar(Postagem $postagem)
    {
        $postagem->delete();
        return true;
    }
}
