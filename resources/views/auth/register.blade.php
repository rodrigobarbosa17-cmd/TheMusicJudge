@extends('layouts.app')

@section('title', 'Criar conta')

@section('content')
<div class="panel narrow">
    <h1>Criar conta</h1>
    <form method="POST" action="{{ route('register') }}" class="stack">
        @csrf
        <label>Nome
            <input type="text" name="name" value="{{ old('name') }}" required autofocus>
        </label>
        <label>E-mail
            <input type="email" name="email" value="{{ old('email') }}" required>
        </label>
        <label>Senha (mínimo 8 caracteres)
            <input type="password" name="password" required>
        </label>
        <label>Confirmar senha
            <input type="password" name="password_confirmation" required>
        </label>
        <button type="submit" class="btn">Criar conta</button>
    </form>
    <p class="muted">Já tem conta? <a href="{{ route('login') }}">Entrar</a>.</p>
</div>
@endsection
