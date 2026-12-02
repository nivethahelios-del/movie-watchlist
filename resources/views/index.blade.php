<x-app-layout>
    <link rel="stylesheet" href="{{ asset('css/movies.css') }}">

    <div class="cine">

        @if(session('ok'))
            <div class="toast">{{ session('ok') }}</div>
        @endif

        <form method="GET" action="{{ route('movies.index') }}" class="search">
            <input type="text" name="q" value="{{ $q }}" placeholder="🔍 Show name type pannunga...">
        </form>

        <h2 class="heading">{{ $q ? 'Results for: ' . $q : '🔥 Trending This Week' }}</h2>

        <div class="grid">
            @forelse($movies as $movie)
                <div class="card" style="--i: {{ $loop->index % 10 }}">
                    <img src="{{ $movie['image']['medium'] ?? 'https://placehold.co/210x295?text=No+Poster' }}"
                         alt="{{ $movie['name'] }}">

                    <div class="info">
                        <h3>{{ $movie['name'] }}</h3>
                        <small>⭐ {{ $movie['rating']['average'] ?? 'N/A' }}</small>
                        <p>{{ \Illuminate\Support\Str::limit(strip_tags($movie['summary'] ?? ''), 100) }}</p>

                        @if(in_array($movie['id'], $savedIds))
                            <button disabled class="btn added">✓ Added</button>
                        @else
                            <form method="POST" action="{{ route('watchlist.store') }}">
                                @csrf
                                <input type="hidden" name="show_id" value="{{ $movie['id'] }}">
                                <input type="hidden" name="title" value="{{ $movie['name'] }}">
                                <input type="hidden" name="image" value="{{ $movie['image']['medium'] ?? '' }}">
                                <input type="hidden" name="summary" value="{{ strip_tags($movie['summary'] ?? '') }}">
                                <button class="btn">+ Watchlist</button>
                            </form>
                        @endif
                    </div>
                </div>
            @empty
                <p>Edhuvum kedaikala bro 😅</p>
            @endforelse
        </div>

    </div>
</x-app-layout>