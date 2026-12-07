@props(['album'])

<a class="card" href="{{ route('albums.show', $album) }}">
    @if ($album->cover_url)
        <img src="{{ $album->cover_url }}" alt="Capa de {{ $album->title }}" loading="lazy">
    @else
        <div class="noimg">♫</div>
    @endif
    <strong>{{ $album->title }}</strong>
    <span class="muted">{{ $album->artist->name ?? '' }}</span>
    @if ($album->ratings_avg_score)
        <span class="score">★ {{ number_format($album->ratings_avg_score / 2, 1, ',', '') }}</span>
    @endif
</a>
