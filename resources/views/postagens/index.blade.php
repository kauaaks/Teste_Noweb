@extends('layouts.app')

@section('title', 'Postagens')

@section('content')
<h1>Postagens</h1>

<!-- Filtros -->
<form method="GET" action="{{ route('postagens.index') }}" class="mb-3">
    <div class="row g-2">
        <div class="col">
            <input type="text" name="titulo" class="form-control" placeholder="Pesquisar por título" value="{{ $filtros['titulo'] ?? '' }}">
        </div>
        <div class="col">
            <input type="text" name="tag" class="form-control" placeholder="Pesquisar por tag" value="{{ $filtros['tag'] ?? '' }}">
        </div>
        <div class="col">
            <select name="categoria" class="form-select">
                <option value="">Todas as categorias</option>
                @foreach($categorias as $cat)
                    <option value="{{ $cat->id }}" 
                        @if(($filtros['categoria'] ?? '') == $cat->id) selected @endif>
                        {{ $cat->nome }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="col">
            <button type="submit" class="btn btn-primary">Filtrar</button>
            <a href="{{ route('postagens.index') }}" class="btn btn-secondary">Limpar</a>
        </div>
    </div>
</form>

<a href="{{ route('postagens.create') }}" class="btn btn-success mb-3">Nova Postagem</a>

<table class="table table-bordered">
    <thead>
        <tr>
            <th>Título</th>
            <th>Categoria</th>
            <th>Tag</th>
            <th>Autor</th>
            <th>Ações</th>
        </tr>
    </thead>
    <tbody>
        @foreach($postagens as $post)
        <tr>
            <td>{{ $post->titulo }}</td>
            <td>{{ $post->categoria->nome }}</td>
            <td>{{ $post->tag }}</td>
            <td>{{ $post->user->name }}</td>
            <td>
                <a href="{{ route('postagens.show', $post->id) }}" class="btn btn-info btn-sm">Ver</a>
                @can('update', $post)
                    <a href="{{ route('postagens.edit', $post->id) }}" class="btn btn-warning btn-sm">Editar</a>
                @endcan
                @can('delete', $post)
                    <form action="{{ route('postagens.destroy', $post->id) }}" method="POST" style="display:inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Deseja deletar?')">Deletar</button>
                    </form>
                @endcan
            </td>
        </tr>
        @endforeach
    </tbody>
</table>

{{ $postagens->withQueryString()->links() }}

@endsection
