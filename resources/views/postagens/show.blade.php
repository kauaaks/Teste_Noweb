@extends('layouts.app')

@section('title', $postagem->titulo)

@section('content')
<h1>{{ $postagem->titulo }}</h1>
<p><strong>Categoria:</strong> {{ $postagem->categoria->nome }}</p>
<p><strong>Tag:</strong> {{ $postagem->tag }}</p>
<p><strong>Autor:</strong> {{ $postagem->user->name }}</p>
<p>{{ $postagem->conteudo }}</p>

<a href="{{ route('postagens.index') }}" class="btn btn-secondary">Voltar</a>
@can('update', $postagem)
    <a href="{{ route('postagens.edit', $postagem->id) }}" class="btn btn-warning">Editar</a>
@endcan
@can('delete', $postagem)
    <form action="{{ route('postagens.destroy', $postagem->id) }}" method="POST" style="display:inline">
        @csrf
        @method('DELETE')
        <button type="submit" class="btn btn-danger" onclick="return confirm('Deseja deletar?')">Deletar</button>
    </form>
@endcan
@endsection
