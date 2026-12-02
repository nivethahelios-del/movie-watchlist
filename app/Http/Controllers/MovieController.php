<?php

namespace App\Http\Controllers;

use App\Services\TmdbService;
use Illuminate\Http\Request;

class MovieController extends Controller
{
    public function index(Request $request, TmdbService $tmdb)
    {
        $q = $request->query('q');

        $movies = $q ? $tmdb->search($q) : $tmdb->trending();

       $savedIds = $request->user()->watchlists()->pluck('show_id')->toArray();

        return view('movies.index', compact('movies', 'q', 'savedIds'));
    }
}