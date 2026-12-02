<?php

namespace App\Http\Controllers;

use App\Models\Watchlist;
use Illuminate\Http\Request;

class WatchlistController extends Controller
{
    public function index(Request $request)
    {
        $items = $request->user()->watchlists()->latest()->get();

        return view('watchlist.index', [
            'toWatch' => $items->where('status', 'pending'),
            'watched' => $items->where('status', 'watched'),
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'show_id' => 'required|integer',
            'title'   => 'required|string',
            'image'   => 'nullable|string',
            'summary' => 'nullable|string',
        ]);

        $request->user()->watchlists()->firstOrCreate(
            ['show_id' => $data['show_id']],
            $data
        );

        return back()->with('ok', 'Watchlist-la add aayiduchu!');
    }

    public function update(Request $request, Watchlist $watchlist)
    {
        abort_if($watchlist->user_id !== $request->user()->id, 403);

        $data = $request->validate([
            'status' => 'nullable|in:pending,watched',
            'rating' => 'nullable|integer|min:1|max:5',
        ]);

        $watchlist->update($data);

        return back();
    }

    public function destroy(Request $request, Watchlist $watchlist)
    {
        abort_if($watchlist->user_id !== $request->user()->id, 403);

        $watchlist->delete();

        return back();
    }
}