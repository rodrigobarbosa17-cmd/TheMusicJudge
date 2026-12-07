<?php

namespace App\Http\Controllers;

use App\Models\Album;
use App\Models\Rating;
use App\Services\RecommendationService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function __invoke(Request $request, RecommendationService $recommendations): View
    {
        $topAlbums = Album::with('artist')
            ->withAvg('ratings', 'score')
            ->withCount('ratings')
            ->whereHas('ratings')
            ->orderByDesc('ratings_avg_score')
            ->limit(12)
            ->get();

        $recentAlbums = Album::with('artist')
            ->withAvg('ratings', 'score')
            ->latest('id')
            ->limit(12)
            ->get();

        $recentReviews = Rating::with(['user', 'rateable'])
            ->where('rateable_type', Album::class)
            ->whereNotNull('review')
            ->latest()
            ->limit(6)
            ->get();

        $forYou = $request->user()
            ? $recommendations->forUser($request->user(), 6)
            : null;

        return view('home', compact('topAlbums', 'recentAlbums', 'recentReviews', 'forYou'));
    }
}
