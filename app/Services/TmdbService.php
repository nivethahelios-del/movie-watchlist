<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

class TmdbService
{
    public function trending(): array
    {
        $shows = Http::get('https://api.tvmaze.com/shows', ['page' => 0])->json() ?? [];

        usort($shows, fn($a, $b) => ($b['rating']['average'] ?? 0) <=> ($a['rating']['average'] ?? 0));

        return array_slice($shows, 0, 20);
    }
    public function search(string $q): array
    {
        $results = Http::get('https://api.tvmaze.com/search/shows', ['q' => $q])->json() ?? [];

        return array_map(fn($r) => $r['show'], $results);
    }
}
