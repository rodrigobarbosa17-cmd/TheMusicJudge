@extends('layouts.app')

@section('title', $user->name)

@section('content')
<h1>{{ $user->name }}</h1>
<p class="muted">
    {{ $total }} {{ $total === 1 ? 'avaliação' : 'avaliações' }}
    @if ($average) · nota média ★ {{ number_format($average / 2, 1, ',', '') }} @endif
</p>

@forelse ($ratings as $rating)
    @php
        $item = $rating->rateable;
        $isAlbum = $item instanceof \App\Models\Album;
        $albumId = $isAlbum ? $item?->id : $item?->album_id;
    @endphp
    <div class="review">
        @if ($item)
            <a href="{{ route('albums.show', $albumId) }}"><strong>{{ $item->title }}</strong></a>
            @unless ($isAlbum) <span class="muted">(faixa)</span> @endunless
        @endif
        <span class="score">★ {{ number_format($rating->score / 2, 1, ',', '') }}</span>
        @if ($rating->review) <p>{{ $rating->review }}</p> @endif
    </div>
@empty
    <p class="muted">Este usuário ainda não avaliou nada.</p>
@endforelse

@if ($ratings->hasPages())
    <p class="pager">
        @if ($ratings->previousPageUrl())
            <a href="{{ $ratings->previousPageUrl() }}">← Anteriores</a>
        @endif
        <span class="muted">Página {{ $ratings->currentPage() }} de {{ $ratings->lastPage() }}</span>
        @if ($ratings->nextPageUrl())
            <a href="{{ $ratings->nextPageUrl() }}">Próximas →</a>
        @endif
    </p>
@endif

@endsection
