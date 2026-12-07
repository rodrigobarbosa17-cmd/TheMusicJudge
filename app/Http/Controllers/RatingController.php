<?php

namespace App\Http\Controllers;

use App\Models\Album;
use App\Models\Rating;
use App\Models\Track;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class RatingController extends Controller
{
    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'type' => ['required', 'in:album,track'],
            'id' => ['required', 'integer'],
            'score' => ['required', 'integer', 'between:1,10'], // 1 a 10 = 0,5 a 5 estrelas
            'review' => ['nullable', 'string', 'max:2000'],
        ]);

        $item = $data['type'] === 'album'
            ? Album::findOrFail($data['id'])
            : Track::findOrFail($data['id']);

        $item->ratings()->updateOrCreate(
            ['user_id' => $request->user()->id],
            ['score' => $data['score'], 'review' => $data['review'] ?? null]
        );

        return back()->with('status', 'Avaliação salva!');
    }

    public function destroy(Request $request, Rating $rating): RedirectResponse
    {
        abort_unless($rating->user_id === $request->user()->id, 403);

        $rating->delete();

        return back()->with('status', 'Avaliação removida.');
    }
}
