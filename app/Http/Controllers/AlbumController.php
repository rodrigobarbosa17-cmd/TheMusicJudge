<?php

namespace App\Http\Controllers;

use App\Models\Album;
use App\Models\ListeningStatus;
use App\Models\Rating;
use App\Models\Track;
use App\Services\CatalogService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AlbumController extends Controller
{
    /** Importa o álbum do Deezer (se ainda não existir) e vai para a página dele. */
    public function import(int $deezerId, CatalogService $catalog): RedirectResponse
    {
        $album = $catalog->importAlbum($deezerId);

        abort_if(! $album, 404, 'Não foi possível carregar esse álbum agora. Tente novamente.');

        return redirect()->route('albums.show', $album);
    }

    public function show(Request $request, Album $album): View
    {
        $album->load(['artist', 'genres', 'tracks']);
        $user = $request->user();

        $average = $album->ratings()->avg('score');
        $ratingsCount = $album->ratings()->count();

        $reviews = $album->ratings()
            ->with('user')
            ->whereNotNull('review')
            ->latest()
            ->limit(20)
            ->get();

        $myRating = $user
            ? $album->ratings()->where('user_id', $user->id)->first()
            : null;

        $myStatus = $user
            ? $album->listeningStatuses()->where('user_id', $user->id)->first()
            : null;

        $trackIds = $album->tracks->pluck('id');

        $trackAverages = Rating::where('rateable_type', Track::class)
            ->whereIn('rateable_id', $trackIds)
            ->selectRaw('rateable_id, avg(score) as avg_score')
            ->groupBy('rateable_id')
            ->pluck('avg_score', 'rateable_id');

        $myTrackRatings = $user
            ? Rating::where('user_id', $user->id)
                ->where('rateable_type', Track::class)
                ->whereIn('rateable_id', $trackIds)
                ->pluck('score', 'rateable_id')
            : collect();

        $myTrackStatuses = $user
            ? ListeningStatus::where('user_id', $user->id)
                ->where('listenable_type', Track::class)
                ->whereIn('listenable_id', $trackIds)
                ->pluck('status', 'listenable_id')
            : collect();

        return view('albums.show', compact(
            'album', 'average', 'ratingsCount', 'reviews', 'myRating', 'myStatus',
            'trackAverages', 'myTrackRatings', 'myTrackStatuses'
        ));
    }
}
