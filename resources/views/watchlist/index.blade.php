<x-app-layout>
    <link rel="stylesheet" href="{{ asset('css/movies.css') }}">

    <div class="cine">
        <h2 class="heading">🎬 My Watchlist</h2>

        <div class="board">

            {{-- TO WATCH --}}
            <div>
                <h3 class="column-title">📌 To Watch ({{ $toWatch->count() }})</h3>

                @forelse($toWatch as $item)
                    <div class="row" style="--i: {{ $loop->index }}">
                        <img src="{{ $item->image ?: 'https://placehold.co/100x140?text=No+Poster' }}"
                             alt="{{ $item->title }}">
                        <div>
                            <h4>{{ $item->title }}</h4>

                            <form method="POST" action="{{ route('watchlist.update', $item) }}">
                                @csrf
                                @method('PATCH')
                                <input type="hidden" name="status" value="watched">
                                <button class="btn green">✓ Mark Watched</button>
                            </form>

                            <form method="POST" action="{{ route('watchlist.destroy', $item) }}">
                                @csrf
                                @method('DELETE')
                                <button class="link-del">Remove</button>
                            </form>
                        </div>
                    </div>
                @empty
                    <p class="empty">Edhuvum illa. Movies page poi add pannunga 😊</p>
                @endforelse
            </div>

            {{-- WATCHED --}}
            <div>
                <h3 class="column-title">✅ Watched ({{ $watched->count() }})</h3>

                @forelse($watched as $item)
                    <div class="row" style="--i: {{ $loop->index }}">
                        <img src="{{ $item->image ?: 'https://placehold.co/100x140?text=No+Poster' }}"
                             alt="{{ $item->title }}">
                        <div>
                            <h4>{{ $item->title }}</h4>

                            <form method="POST" action="{{ route('watchlist.update', $item) }}" class="stars">
                                @csrf
                                @method('PATCH')
                                @for($i = 5; $i >= 1; $i--)
                                    <input type="radio" name="rating"
                                           id="s{{ $item->id }}-{{ $i }}" value="{{ $i }}"
                                           {{ $item->rating == $i ? 'checked' : '' }}
                                           onchange="this.form.submit()">
                                    <label for="s{{ $item->id }}-{{ $i }}">★</label>
                                @endfor
                            </form>

                            <form method="POST" action="{{ route('watchlist.destroy', $item) }}">
                                @csrf
                                @method('DELETE')
                                <button class="link-del">Remove</button>
                            </form>
                        </div>
                    </div>
                @empty
                    <p class="empty">Innum edhuvum paakala 🍿</p>
                @endforelse
            </div>

        </div>
    </div>
</x-app-layout>