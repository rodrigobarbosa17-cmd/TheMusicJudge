<?php

namespace App\Services;

use App\Models\Album;
use App\Models\Artist;
use App\Models\Genre;
use App\Models\Track;
use Illuminate\Support\Facades\DB;

/**
 * Traz álbuns do Deezer para o nosso banco de dados (artista, gêneros e faixas).
 * Um álbum só é buscado na API uma vez; depois disso usamos a cópia local.
 */
class CatalogService
{
    public function __construct(private DeezerClient $deezer)
    {
    }

    public function importAlbum(int $deezerId): ?Album
    {
        $existing = Album::where('deezer_id', $deezerId)->first();
        if ($existing) {
            return $existing;
        }

        $data = $this->deezer->album($deezerId);
        if (! $data || empty($data['artist']['id'])) {
            return null;
        }

        $tracks = $this->deezer->albumTracks($deezerId);

        return DB::transaction(function () use ($data, $tracks) {
            $artist = Artist::updateOrCreate(
                ['deezer_id' => $data['artist']['id']],
                [
                    'name' => $data['artist']['name'] ?? 'Artista desconhecido',
                    'picture_url' => $data['artist']['picture_xl']
                        ?? $data['artist']['picture_medium']
                        ?? null,
                ]
            );

            $album = Album::updateOrCreate(
                ['deezer_id' => $data['id']],
                [
                    'artist_id' => $artist->id,
                    'title' => $data['title'] ?? 'Sem título',
                    'cover_url' => $data['cover_xl'] ?? $data['cover_big'] ?? $data['cover'] ?? null,
                    'release_date' => $this->parseDate($data['release_date'] ?? null),
                    'record_type' => $data['record_type'] ?? null,
                ]
            );

            $genreIds = [];
            foreach ($data['genres']['data'] ?? [] as $g) {
                if (empty($g['id'])) {
                    continue;
                }
                $genreIds[] = Genre::updateOrCreate(
                    ['deezer_id' => $g['id']],
                    ['name' => $g['name'] ?? 'Sem gênero']
                )->id;
            }
            $album->genres()->sync($genreIds);

            foreach (array_values($tracks) as $index => $t) {
                if (empty($t['id'])) {
                    continue;
                }
                Track::updateOrCreate(
                    ['deezer_id' => $t['id']],
                    [
                        'album_id' => $album->id,
                        'title' => $t['title'] ?? 'Faixa '.($index + 1),
                        'position' => $index + 1,
                        'duration' => (int) ($t['duration'] ?? 0),
                    ]
                );
            }

            return $album;
        });
    }

    private function parseDate(?string $date): ?string
    {
        if (! $date || str_starts_with($date, '0000')) {
            return null;
        }

        return strtotime($date) ? $date : null;
    }
}
