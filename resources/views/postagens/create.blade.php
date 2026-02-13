@extends('layouts.app')

@section('title', 'Criar Postagem')

@section('content')
<div class="card">
    <div class="card-header">
        <h3>Criar Postagem</h3>
    </div>

    <div class="card-body">

        <form action="{{ route('postagens.store') }}" method="POST">
            @csrf

            <div class="mb-3">
                <label class="form-label">Título</label>
                <input type="text" name="titulo" class="form-control" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Conteúdo</label>
                <textarea name="conteudo" class="form-control" rows="5" required></textarea>
            </div>

            <div class="mb-3">
                <label class="form-label">Categoria (digite uma palavra)</label>
                <input type="text" name="categoria" class="form-control" placeholder="ex: Tecnologia" required>
                <small class="text-muted">Se não existir, será criada automaticamente.</small>
            </div>

            <div class="mb-3">
                <label class="form-label">Tag</label>
                <input type="text" name="tag" class="form-control" placeholder="ex: PHP">
            </div>

            <div class="mb-3">
                <label class="form-label">Resumo</label>
                <input type="text" name="resumo" class="form-control" placeholder="Resumo do post" required>
            </div>

            <button class="btn btn-success">Criar</button>
            <a href="{{ route('postagens.index') }}" class="btn btn-secondary">Voltar</a>
        </form>

    </div>
</div>
@endsection
