@extends('layouts.app')

@section('title', 'Biblioteca')

@section('content')
<h1>Minha biblioteca</h1>

@if ($groups->isEmpty())
    <p class="muted">Sua biblioteca está vazia. Abra um álbum e marque como “Quero ouvir” ou “Ouvindo”.</p>
@endif

@foreach (\App\Models\ListeningStatus::LABELS as $key => $label)
    @php $items = $groups->get($key, collect()); @endphp
    @if ($items->isNotEmpty())
        <section>
            <h2>{{ $label }} <small class="muted">({{ $items->count() }})</small></h2>
            <ul class="list">
                @foreach ($items as $status)
                    @php $item = $status->listenable; @endphp
                    @continue(! $item)
                    <li>
                        @if ($item instanceof \App\Models\Album)
                            <a href="{{ route('albums.show', $item) }}"><strong>{{ $item->title }}</strong></a>
                            <span class="muted">— {{ $item->artist->name }}</span>
                            @if (in_array($key, ['listening', 'dropped'], true))
                                <span class="tag">{{ $status->progress ?? 0 }} de {{ $item->tracks()->count() }} faixas</span>
                            @endif
                        @else
                            <a href="{{ route('albums.show', $item->album_id) }}"><strong>{{ $item->title }}</strong></a>
                            <span class="muted">— faixa de {{ $item->album->title }}</span>
                        @endif
                    </li>
                @endforeach
            </ul>
        </section>
    @endif
@endforeach
@endsection
