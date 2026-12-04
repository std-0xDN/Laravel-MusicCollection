<x-app-layout>
    <div class="max-w-3xl mx-auto space-y-6">
        <a href="{{ route('albums.show', $album) }}" class="inline-block px-4 py-2 bg-white border border-gray-300 hover:bg-gray-50 rounded-xl text-sm text-gray-700">
            ← Назад до альбому
        </a>

        <div class="bg-white border border-gray-200 rounded-2xl shadow-sm p-6 space-y-6">
            <div class="flex flex-wrap items-center justify-between gap-4">
                <div class="flex items-center gap-4">
                    <img src="{{ $album->cover_url }}" alt="{{ $album->title }}" class="w-20 h-20 object-cover rounded-xl border border-gray-200">
                    <div>
                        <p class="text-sm text-indigo-600 font-medium">Альбом: {{ $album->title }} ({{ $album->artist }})</p>
                        <h1 class="text-2xl font-bold text-gray-900">{{ $song->title }}</h1>
                        <p class="text-xs text-gray-500">Тривалість: {{ $song->duration ?? '—' }} хв</p>
                    </div>
                </div>

                @auth
                    <div x-data="{ open: false }" @click.outside="open = false" class="relative">
                        <button type="button" @click="open = !open"
                                class="px-4 py-2 bg-indigo-50 text-indigo-700 hover:bg-indigo-100 border border-indigo-200 rounded-full text-sm font-medium">
                            + В плейлист
                        </button>
                        <form x-show="open" x-cloak method="POST" action="{{ route('playlists.songs.add') }}"
                              class="absolute right-0 mt-2 w-64 bg-white border border-gray-200 p-4 rounded-xl shadow-lg z-30 space-y-3">
                            @csrf
                            <input type="hidden" name="song_id" value="{{ $song->id }}">
                            @if($userPlaylists->isNotEmpty())
                                <select name="playlist_id" class="w-full border-gray-300 rounded-lg text-sm">
                                    @foreach($userPlaylists as $pl)
                                        <option value="{{ $pl->id }}">{{ $pl->name }}</option>
                                    @endforeach
                                </select>
                                <button type="submit" class="w-full py-2 bg-indigo-600 hover:bg-indigo-700 text-white rounded-lg text-sm font-medium">
                                    Додати пісню
                                </button>
                            @else
                                <p class="text-xs text-gray-500">У вас ще немає плейлистів.</p>
                            @endif
                        </form>
                    </div>
                @endauth
            </div>

            <div class="border-t border-gray-200 pt-4">
                <h2 class="text-xs font-semibold uppercase tracking-wider text-gray-500 mb-3">Текст пісні</h2>
                @if($song->lyrics)
                    <div class="whitespace-pre-line text-gray-800 leading-relaxed bg-gray-50 p-5 rounded-xl border border-gray-200">
                        {{ $song->lyrics }}
                    </div>
                @else
                    <p class="text-gray-500 text-sm">Текст не знайдено.</p>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>