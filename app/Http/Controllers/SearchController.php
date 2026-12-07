<?php

namespace App\Http\Controllers;

use App\Models\Album;
use App\Services\DeezerClient;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SearchController extends Controller
{
    public function index(Request $request, DeezerClient $deezer): View
    {
        $q = trim((string) $request->query('q', ''));

        $results = [];
        $imported = collect();

        if ($q !== '') {
            $results = $deezer->searchAlbums($q);

            // Marca quais resultados já existem no nosso banco (têm página própria).
            $imported = Album::whereIn('deezer_id', array_column($results, 'id'))
                ->withAvg('ratings', 'score')
                ->get()
                ->keyBy('deezer_id');
        }

        return view('search', compact('q', 'results', 'imported'));
    }
}
