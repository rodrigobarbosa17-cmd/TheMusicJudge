<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

/**
 * Cliente simples da API pública do Deezer (não exige chave).
 * Todos os métodos devolvem arrays; em caso de erro devolvem array vazio / null.
 */
class DeezerClient
{
    private const BASE_URL = 'https://api.deezer.com';

    public function searchAlbums(string $query, int $limit = 24): array
    {
        $json = $this->get('/search/album', ['q' => $query, 'limit' => $limit]);

        return $json['data'] ?? [];
    }

    public function album(int $id): ?array
    {
        $json = $this->get("/album/{$id}");

        return isset($json['id']) ? $json : null;
    }

    public function albumTracks(int $id): array
    {
        $json = $this->get("/album/{$id}/tracks", ['limit' => 200]);

        return $json['data'] ?? [];
    }

    public function chartAlbums(int $limit = 20): array
    {
        $json = $this->get('/chart/0/albums', ['limit' => $limit]);

        return $json['data'] ?? ($json['albums']['data'] ?? []);
    }

    private function get(string $path, array $query = []): array
    {
        $response = Http::timeout(10)
            ->retry(2, 300, null, false)
            ->acceptJson()
            ->get(self::BASE_URL.$path, $query);

        if ($response->failed()) {
            return [];
        }

        $json = $response->json() ?? [];

        // O Deezer responde 200 com {"error": {...}} quando algo dá errado.
        return isset($json['error']) ? [] : $json;
    }
}
