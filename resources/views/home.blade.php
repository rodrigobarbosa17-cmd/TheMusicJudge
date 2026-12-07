@extends('layouts.app')

@section('title', 'Início')

@section('content')
<section class="hero">
    <h1>O IMDb das músicas</h1>
    <p class="muted">Avalie álbuns e faixas, acompanhe o que está ouvindo e descubra música nova.</p>
</section>

@if ($forYou && $forYou['albums']->isNotEmpty())
    <section>
        <h2>Para você</h2>
        @if ($forYou['genres']->isNotEmpty())
            <p class="muted">Porque você gostou de: {{ $forYou['genres']->pluck('name')->join(', ') }}</p>
        @endif
        <div class="grid">
            @foreach ($forYou['albums'] as $album)
                <x-album-card :album="$album" />
            @endforeach
        </div>
        <p><a href="{{ route('recommendations.index') }}">Ver todas as recomendações →</a></p>
    </section>
@endif

<section>
    <h2>Mais bem avaliados</h2>
    @if ($topAlbums->isEmpty())
        <p class="muted">Ainda não há avaliações. Busque um álbum e seja o primeiro!</p>
    @else
        <div class="grid">
            @foreach ($topAlbums as $album)
                <x-album-card :album="$album" />
            @endforeach
        </div>
    @endif
</section>

<section>
    <h2>Adicionados recentemente</h2>
    @if ($recentAlbums->isEmpty())
        <p class="muted">O catálogo está vazio. Use a busca ou rode <code>php artisan vitrola:importar-populares</code>.</p>
    @else
        <div class="grid">
            @foreach ($recentAlbums as $album)
                <x-album-card :album="$album" />
            @endforeach
        </div>
    @endif
</section>

@if ($recentReviews->isNotEmpty())
    <section>
        <h2>Resenhas recentes</h2>
        @foreach ($recentReviews as $rating)
            <div class="review">
                <strong>
                    <a href="{{ route('profile.show', $rating->user) }}">{{ $rating->user->name }}</a>
                    em
                    @if ($rating->rateable)
                        <a href="{{ route('albums.show', $rating->rateable) }}">{{ $rating->rateable->title }}</a>
                    @endif
                </strong>
                <span class="score">★ {{ number_format($rating->score / 2, 1, ',', '') }}</span>
                <p>{{ $rating->review }}</p>
            </div>
        @endforeach
    </section>
@endif
@endsection
