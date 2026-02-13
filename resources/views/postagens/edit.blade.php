@extends('layouts.app')

@section('title', 'Editar Postagem')

@section('content')
<div class="card">
    <div class="card-header">
        <h3>Editar Postagem</h3>
    </div>

    <div class="card-body">

        <form action="{{ route('postagens.update', $postagem->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label class="form-label">Título</label>
                <input type="text" name="titulo" class="form-control" value="{{ $postagem->titulo }}" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Conteúdo</label>
                <textarea name="conteudo" class="form-control" rows="5" required>{{ $postagem->conteudo }}</textarea>
            </div>

            <div class="mb-3">
                <label class="form-label">Categoria</label>
                <input type="text" name="categoria" class="form-control" value="{{ $categoriaNome ?? '' }}" required>
                <small class="text-muted">Digite uma palavra. Se não existir, será criada automaticamente.</small>
            </div>

            <div class="mb-3">
                <label class="form-label">Tag</label>
                <input type="text" name="tag" class="form-control" value="{{ $postagem->tag }}">
            </div>

            <div class="mb-3">
                <label class="form-label">Resumo</label>
                <input type="text" name="resumo" class="form-control" value="{{ $postagem->resumo }}" required>
            </div>

            <button class="btn btn-primary">Salvar Alterações</button>
            <a href="{{ route('postagens.index') }}" class="btn btn-secondary">Voltar</a>
        </form>

    </div>
</div>
@endsection
