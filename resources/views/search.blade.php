@extends('layouts.app')

@section('title', 'Busca')

@section('content')
<h1>Busca</h1>

@if ($q === '')
    <p class="muted">Digite o nome de um álbum ou artista na barra acima.</p>
@elseif (empty($results))
    <p class="muted">Nenhum resultado para “{{ $q }}”. Tente outro termo (ou o Deezer pode estar fora do ar).</p>
@else
    <p class="muted">{{ count($results) }} resultados para “{{ $q }}”</p>
    <div class="grid">
        @foreach ($results as $item)
            @php $local = $imported->get($item['id']); @endphp
            <a class="card" href="{{ route('albums.import', $item['id']) }}">
                @if (! empty($item['cover_big'] ?? $item['cover_medium'] ?? null))
                    <img src="{{ $item['cover_big'] ?? $item['cover_medium'] }}" alt="Capa de {{ $item['title'] }}" loading="lazy">
                @else
                    <div class="noimg">♫</div>
                @endif
                <strong>{{ $item['title'] }}</strong>
                <span class="muted">{{ $item['artist']['name'] ?? '' }}</span>
                @if ($local && $local->ratings_avg_score)
                    <span class="score">★ {{ number_format($local->ratings_avg_score / 2, 1, ',', '') }}</span>
                @endif
            </a>
        @endforeach
    </div>
@endif
@endsection
