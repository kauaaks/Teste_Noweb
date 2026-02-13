@extends('layouts.app')

@section('title', 'Login')

@section('content')

<div class="row justify-content-center">
    <div class="col-md-5">

        <h2 class="mb-4 text-center">Login</h2>

        @if ($errors->any())
            <div class="alert alert-danger">
                <strong>Erro:</strong> Verifique suas credenciais.<br>
                <ul class="mb-0 mt-2">
                    @foreach ($errors->all() as $erro)
                        <li>{{ $erro }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('login') }}">
            @csrf

            <div class="mb-3">
                <label class="form-label">E-mail</label>
                <input type="email" name="email" class="form-control"
                       value="{{ old('email') }}" required autofocus>
            </div>

            <div class="mb-3">
                <label class="form-label">Senha</label>
                <input type="password" name="password" class="form-control" required>
            </div>

            <button type="submit" class="btn btn-primary w-100">Entrar</button>

            <p class="mt-3 text-center">
                Não tem conta?
                <a href="{{ route('register') }}">Registrar-se</a>
            </p>
        </form>

    </div>
</div>

@endsection
