@extends('layouts.app')

@section('title', 'Entrar')

@section('content')
<div class="panel narrow">
    <h1>Entrar</h1>
    <form method="POST" action="{{ route('login') }}" class="stack">
        @csrf
        <label>E-mail
            <input type="email" name="email" value="{{ old('email') }}" required autofocus>
        </label>
        <label>Senha
            <input type="password" name="password" required>
        </label>
        <label class="check">
            <input type="checkbox" name="remember" value="1"> Manter conectado
        </label>
        <button type="submit" class="btn">Entrar</button>
    </form>
    <p class="muted">Ainda não tem conta? <a href="{{ route('register') }}">Cadastre-se</a>.</p>
</div>
@endsection
