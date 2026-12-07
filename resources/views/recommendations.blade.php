@extends('layouts.app')

@section('title', 'Recomendações')

@section('content')
<h1>Recomendações</h1>

<section>
    <h2>Para você</h2>
    @if ($automatic['genres']->isNotEmpty())
        <p class="muted">Baseado nos gêneros dos álbuns que você avaliou com 4 estrelas ou mais:
            {{ $automatic['genres']->pluck('name')->join(', ') }}.</p>
    @else
        <p class="muted">Você ainda não avaliou nenhum álbum com 4 estrelas ou mais, então mostramos os mais bem avaliados do site.
            Avalie alguns álbuns para recomendações personalizadas!</p>
    @endif

    @if ($automatic['albums']->isEmpty())
        <p class="muted">Nenhuma sugestão por enquanto. Importe mais álbuns pela busca.</p>
    @else
        <div class="grid">
            @foreach ($automatic['albums'] as $album)
                <x-album-card :album="$album" />
            @endforeach
        </div>
    @endif
</section>

<section>
    <h2>Recebidas de amigos</h2>
    @forelse ($received as $rec)
        @php
            $item = $rec->recommendable;
            $isAlbum = $item instanceof \App\Models\Album;
            $albumId = $isAlbum ? $item?->id : $item?->album_id;
        @endphp
        <div class="review {{ $newIds->contains($rec->id) ? 'new' : '' }}">
            <strong>{{ $rec->from->name }}</strong> recomendou
            @if ($item)
                <a href="{{ route('albums.show', $albumId) }}">{{ $item->title }}</a>
                @unless ($isAlbum) <span class="muted">(faixa)</span> @endunless
            @endif
            @if ($newIds->contains($rec->id)) <span class="tag">nova</span> @endif
            @if ($rec->message)
                <p>“{{ $rec->message }}”</p>
            @endif
        </div>
    @empty
        <p class="muted">Nenhuma recomendação recebida ainda. Peça para um amigo indicar algo!</p>
    @endforelse
</section>

<section>
    <h2>Enviadas por você</h2>
    @forelse ($sent as $rec)
        @php
            $item = $rec->recommendable;
            $albumId = $item instanceof \App\Models\Album ? $item?->id : $item?->album_id;
        @endphp
        <div class="review">
            Para <strong>{{ $rec->to->name }}</strong>:
            @if ($item)
                <a href="{{ route('albums.show', $albumId) }}">{{ $item->title }}</a>
            @endif
            @if ($rec->message) <p>“{{ $rec->message }}”</p> @endif
        </div>
    @empty
        <p class="muted">Você ainda não recomendou nada. Abra um álbum e use “Recomendar a um amigo”.</p>
    @endforelse
</section>
@endsection
