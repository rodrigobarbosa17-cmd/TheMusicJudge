<?php

namespace App\Services;

use App\Models\Album;
use App\Models\Genre;
use App\Models\ListeningStatus;
use App\Models\Rating;
use App\Models\User;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

/**
 * Recomendação por gênero:
 *  1. pega os álbuns que o usuário avaliou com 4 estrelas ou mais (nota >= 8);
 *  2. descobre os gêneros mais frequentes entre eles;
 *  3. sugere álbuns desses gêneros que ele ainda não avaliou nem salvou;
 *  4. ordena pela nota média da comunidade.
 *
 * Sem avaliações altas, devolve os álbuns mais bem avaliados do site.
 */
class RecommendationService
{
    public const MIN_LIKED_SCORE = 8;

    /**
     * @return array{albums: Collection, genres: Collection}
     */
    public function forUser(User $user, int $limit = 12): array
    {
        $likedAlbumIds = Rating::where('user_id', $user->id)
            ->where('rateable_type', Album::class)
            ->where('score', '>=', self::MIN_LIKED_SCORE)
            ->pluck('rateable_id');

        $genreIds = collect();
        if ($likedAlbumIds->isNotEmpty()) {
            $genreIds = DB::table('album_genre')
                ->whereIn('album_id', $likedAlbumIds)
                ->select('genre_id', DB::raw('count(*) as total'))
                ->groupBy('genre_id')
                ->orderByDesc('total')
                ->limit(3)
                ->pluck('genre_id');
        }

        $ratedIds = Rating::where('user_id', $user->id)
            ->where('rateable_type', Album::class)
            ->pluck('rateable_id');

        $savedIds = ListeningStatus::where('user_id', $user->id)
            ->where('listenable_type', Album::class)
            ->pluck('listenable_id');

        $seenIds = $ratedIds->merge($savedIds)->unique()->values();

        $query = Album::with(['artist', 'genres'])
            ->withAvg('ratings', 'score')
            ->whereNotIn('id', $seenIds);

        if ($genreIds->isNotEmpty()) {
            $query->whereHas('genres', fn ($q) => $q->whereIn('genres.id', $genreIds));
        }

        $albums = $query->orderByDesc('ratings_avg_score')
            ->orderByDesc('id')
            ->limit($limit)
            ->get();

        return [
            'albums' => $albums,
            'genres' => $genreIds->isNotEmpty()
                ? Genre::whereIn('id', $genreIds)->get()
                : collect(),
        ];
    }
}
