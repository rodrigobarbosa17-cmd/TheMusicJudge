@extends('layouts.app')

@section('title', $album->title)

@section('content')
<div class="album-header">
    @if ($album->cover_url)
        <img src="{{ $album->cover_url }}" alt="Capa de {{ $album->title }}">
    @else
        <div class="noimg big">♫</div>
    @endif

    <div>
        <h1>{{ $album->title }}</h1>
        <p class="muted">
            {{ $album->artist->name }}
            @if ($album->release_date) · {{ $album->release_date->format('Y') }} @endif
            @if ($album->tracks->isNotEmpty()) · {{ $album->tracks->count() }} faixas @endif
        </p>
        <p>
            @foreach ($album->genres as $genre)
                <span class="tag">{{ $genre->name }}</span>
            @endforeach
        </p>

        <p class="big-score">
            @if ($average)
                ★ {{ number_format($average / 2, 1, ',', '') }}
                <small class="muted">({{ $ratingsCount }} {{ $ratingsCount === 1 ? 'avaliação' : 'avaliações' }})</small>
            @else
                <span class="muted">Ainda sem avaliações</span>
            @endif
        </p>
    </div>
</div>

@auth
<div class="two-cols">
    {{-- Avaliação --}}
    <section class="panel">
        <h2>Sua avaliação</h2>
        <form method="POST" action="{{ route('ratings.store') }}" class="stack">
            @csrf
            <input type="hidden" name="type" value="album">
            <input type="hidden" name="id" value="{{ $album->id }}">
            <x-score-select :selected="$myRating?->score" />
            <textarea name="review" rows="4" maxlength="2000" placeholder="Escreva uma resenha (opcional)">{{ old('review', $myRating?->review) }}</textarea>
            <button type="submit" class="btn">Salvar avaliação</button>
        </form>
        @if ($myRating)
            <form method="POST" action="{{ route('ratings.destroy', $myRating) }}" class="inline">
                @csrf
                @method('DELETE')
                <button type="submit" class="link">Remover minha avaliação</button>
            </form>
        @endif
    </section>

    {{-- Progresso de escuta --}}
    <section class="panel">
        <h2>Progresso de escuta</h2>
        <form method="POST" action="{{ route('status.store') }}" class="stack">
            @csrf
            <input type="hidden" name="type" value="album">
            <input type="hidden" name="id" value="{{ $album->id }}">
            <select name="status" required>
                @foreach (\App\Models\ListeningStatus::LABELS as $key => $label)
                    <option value="{{ $key }}" @selected($myStatus?->status === $key)>{{ $label }}</option>
                @endforeach
            </select>
            <label>Faixas ouvidas (de {{ $album->tracks->count() }})
                <input type="number" name="progress" min="0" max="{{ $album->tracks->count() }}" value="{{ $myStatus?->progress ?? 0 }}">
            </label>
            <button type="submit" class="btn">Atualizar progresso</button>
        </form>
        @if ($myStatus)
            <form method="POST" action="{{ route('status.destroy', $myStatus) }}" class="inline">
                @csrf
                @method('DELETE')
                <button type="submit" class="link">Remover da biblioteca</button>
            </form>
        @endif
    </section>

    {{-- Recomendar --}}
    <section class="panel">
        <h2>Recomendar a um amigo</h2>
        <form method="POST" action="{{ route('recommendations.store') }}" class="stack">
            @csrf
            <input type="hidden" name="type" value="album">
            <input type="hidden" name="id" value="{{ $album->id }}">
            <input type="email" name="email" value="{{ old('email') }}" placeholder="E-mail do amigo no The Music Judge" required>
            <input type="text" name="message" maxlength="280" value="{{ old('message') }}" placeholder="Por que ele deveria ouvir? (opcional)">
            <button type="submit" class="btn">Enviar recomendação</button>
        </form>
    </section>
</div>
@else
    <p class="panel"><a href="{{ route('login') }}">Entre</a> ou <a href="{{ route('register') }}">crie uma conta</a> para avaliar, acompanhar sua escuta e recomendar este álbum.</p>
@endauth

<h2>Faixas</h2>
@if ($album->tracks->isEmpty())
    <p class="muted">Nenhuma faixa disponível.</p>
@else
    <table class="tracks">
        <thead>
        <tr>
            <th>#</th>
            <th>Título</th>
            <th>Duração</th>
            <th>Média</th>
            @auth <th>Sua nota</th><th></th> @endauth
        </tr>
        </thead>
        <tbody>
        @foreach ($album->tracks as $track)
            <tr>
                <td>{{ $track->position }}</td>
                <td>{{ $track->title }}</td>
                <td>{{ gmdate('i:s', $track->duration) }}</td>
                <td>
                    @if ($trackAverages->has($track->id))
                        ★ {{ number_format($trackAverages[$track->id] / 2, 1, ',', '') }}
                    @else
                        —
                    @endif
                </td>
                @auth
                    <td>
                        <form method="POST" action="{{ route('ratings.store') }}" class="row">
                            @csrf
                            <input type="hidden" name="type" value="track">
                            <input type="hidden" name="id" value="{{ $track->id }}">
                            <x-score-select :selected="$myTrackRatings[$track->id] ?? null" />
                            <button type="submit" class="small">OK</button>
                        </form>
                    </td>
                    <td>
                        @if (($myTrackStatuses[$track->id] ?? null) === 'listened')
                            <span class="tag">✓ ouvida</span>
                        @else
                            <form method="POST" action="{{ route('status.store') }}" class="inline">
                                @csrf
                                <input type="hidden" name="type" value="track">
                                <input type="hidden" name="id" value="{{ $track->id }}">
                                <input type="hidden" name="status" value="listened">
                                <button type="submit" class="small">Marcar como ouvida</button>
                            </form>
                        @endif
                    </td>
                @endauth
            </tr>
        @endforeach
        </tbody>
    </table>
@endif

<h2>Resenhas</h2>
@forelse ($reviews as $rating)
    <div class="review">
        <strong><a href="{{ route('profile.show', $rating->user) }}">{{ $rating->user->name }}</a></strong>
        <span class="score">★ {{ number_format($rating->score / 2, 1, ',', '') }}</span>
        <small class="muted">{{ $rating->updated_at->diffForHumans() }}</small>
        <p>{{ $rating->review }}</p>
    </div>
@empty
    <p class="muted">Ainda não há resenhas para este álbum.</p>
@endforelse
@endsection
