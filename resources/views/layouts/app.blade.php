<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Início') · The Music Judge</title>
    <link rel="stylesheet" href="{{ asset('css/vitrola.css') }}">
</head>
<body>
<header class="topbar">
    <a class="brand" href="{{ route('home') }}">The Music Judge</a>

    <form class="search" action="{{ route('search') }}" method="GET">
        <input type="search" name="q" value="{{ request('q') }}" placeholder="Buscar álbum ou artista..." required>
        <button type="submit">Buscar</button>
    </form>

    <nav>
        @auth
            <a href="{{ route('library') }}">Biblioteca</a>
            <a href="{{ route('recommendations.index') }}">Recomendações</a>
            <a href="{{ route('profile.show', auth()->user()) }}">{{ auth()->user()->name }}</a>
            <form action="{{ route('logout') }}" method="POST" class="inline">
                @csrf
                <button type="submit" class="link">Sair</button>
            </form>
        @else
            <a href="{{ route('login') }}">Entrar</a>
            <a href="{{ route('register') }}" class="btn">Criar conta</a>
        @endauth
    </nav>
</header>

<main class="container">
    @if (session('status'))
        <div class="flash ok">{{ session('status') }}</div>
    @endif

    @if ($errors->any())
        <div class="flash err">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @yield('content')
</main>

<footer class="footer">The Music Judge</footer>
</body>
</html>
