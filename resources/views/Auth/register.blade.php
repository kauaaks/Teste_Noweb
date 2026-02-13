@extends('layouts.app')

@section('title', 'Registrar')

@section('content')

<div class="row justify-content-center">
    <div class="col-md-6">

        <h2 class="mb-4 text-center">Criar Conta</h2>

        @if ($errors->any())
            <div class="alert alert-danger">
                <strong>Erro ao registrar:</strong><br>
                <ul class="mb-0 mt-2">
                    @foreach ($errors->all() as $erro)
                        <li>{{ $erro }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('register') }}">
            @csrf

            <div class="mb-3">
                <label class="form-label">Nome completo</label>
                <input type="text" name="name" class="form-control"
                       value="{{ old('name') }}" required>
            </div>

            <div class="mb-3">
                <label class="form-label">E-mail</label>
                <input type="email" name="email" class="form-control"
                       value="{{ old('email') }}" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Senha</label>
                <input type="password" name="password" class="form-control" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Confirmar senha</label>
                <input type="password" name="password_confirmation" class="form-control" required>
            </div>

            <button type="submit" class="btn btn-success w-100">Criar Conta</button>

            <p class="mt-3 text-center">
                Já tem uma conta?
                <a href="{{ route('login') }}">Entrar</a>
            </p>

        </form>

    </div>
</div>

@endsection
