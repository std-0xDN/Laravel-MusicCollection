<x-app-layout>
    <div class="space-y-6">
        <a href="{{ route('home') }}" class="inline-block px-4 py-2 bg-white border border-gray-300 hover:bg-gray-50 rounded-xl text-sm text-gray-700">
            ← Перелік альбомів
        </a>

        <div class="flex flex-wrap items-center gap-2">
            <span class="text-sm font-semibold text-gray-600">Теги:</span>
            @forelse($album->tags as $tag)
                <span class="inline-flex items-center gap-1.5 px-3 py-1 bg-white border border-gray-200 rounded-full text-xs text-gray-800">
                    <a href="{{ route('tags.albums', $tag) }}" class="hover:text-indigo-600">#{{ $tag->name }}</a>
                    @can('admin')
                        <form method="POST" action="{{ route('albums.tags.remove', [$album, $tag]) }}">
                            @csrf @method('DELETE')
                            <button type="submit" class="text-red-500 hover:text-red-700 font-bold">×</button>
                        </form>
                    @endcan
                </span>
            @empty
                <span class="text-xs text-gray-500">Тегів немає</span>
            @endforelse
        </div>

        <div class="bg-white border border-gray-200 rounded-2xl shadow-sm p-6 flex flex-wrap justify-between items-center gap-6">
            <div class="flex items-center gap-5">
                <img src="{{ $album->cover_url }}" alt="{{ $album->title }}" class="w-28 h-28 object-cover rounded-xl border border-gray-200">
                <div>
                    <span class="text-xs uppercase tracking-wider text-indigo-600 font-semibold">Альбом</span>
                    <h1 class="text-3xl font-bold text-gray-900">{{ $album->title }}</h1>
                    <p class="text-gray-600 mt-1">
                        {{ $album->artist }} • {{ $album->release_year ?? '—' }} • {{ $album->duration ?? '?' }} хв • {{ $album->copies }} копій
                    </p>
                </div>
            </div>

            <div class="flex flex-wrap gap-2">
                @can('admin')
                    <a href="{{ route('albums.songs.create', $album) }}" class="px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white rounded-full text-sm font-medium">
                        + Додати пісню
                    </a>

                    <div x-data="{ open: false }" @click.outside="open = false" class="relative">
                        <button type="button" @click="open = !open" class="px-4 py-2 bg-gray-100 hover:bg-gray-200 text-gray-800 rounded-full text-sm font-medium">
                            + Тег
                        </button>
                        <form x-show="open" x-cloak method="POST" action="{{ route('albums.tags.add', $album) }}"
                            class="absolute right-0 mt-2 w-64 bg-white border border-gray-200 p-4 rounded-xl shadow-lg z-30 space-y-3">
                            @csrf
                            <select name="tag_id" class="w-full border-gray-300 rounded-lg text-sm">
                                @foreach($allTags as $t)
                                    <option value="{{ $t->id }}">{{ $t->name }}</option>
                                @endforeach
                            </select>
                            <button type="submit" class="w-full py-2 bg-indigo-600 text-white rounded-lg text-sm font-medium">Додати тег</button>
                        </form>
                    </div>

                    <a href="{{ route('albums.edit', $album) }}" class="px-4 py-2 bg-gray-100 hover:bg-gray-200 text-gray-800 rounded-full text-sm font-medium">
                        Редагувати
                    </a>

                    <form method="POST" action="{{ route('albums.destroy', $album) }}" onsubmit="return confirm('Видалити альбом?')">
                        @csrf @method('DELETE')
                        <button class="px-4 py-2 bg-red-600 hover:bg-red-700 text-white rounded-full text-sm font-medium">Видалити</button>
                    </form>
                @endcan

                @auth
                    <div x-data="{ open: false }" @click.outside="open = false" class="relative">
                        <button type="button" @click="open = !open" class="px-4 py-2 bg-indigo-50 text-indigo-700 hover:bg-indigo-100 border border-indigo-200 rounded-full text-sm font-medium">
                            + До плейлисту
                        </button>
                        <form x-show="open" x-cloak method="POST" action="{{ route('playlists.albums.add') }}"
                            class="absolute right-0 mt-2 w-64 bg-white border border-gray-200 p-4 rounded-xl shadow-lg z-30 space-y-3">
                            @csrf
                            <input type="hidden" name="album_id" value="{{ $album->id }}">
                            @if($userPlaylists->isNotEmpty())
                                <select name="playlist_id" class="w-full border-gray-300 rounded-lg text-sm">
                                    @foreach($userPlaylists as $pl)
                                        <option value="{{ $pl->id }}">{{ $pl->name }}</option>
                                    @endforeach
                                </select>
                                <button type="submit" class="w-full py-2 bg-indigo-600 text-white rounded-lg text-sm font-medium">Додати</button>
                            @else
                                <p class="text-xs text-gray-500">У вас ще немає плейлистів.</p>
                            @endif
                        </form>
                    </div>
                @endauth
            </div>
        </div>

        <div class="flex justify-between items-center">
            <h2 class="text-xl font-bold text-gray-900">Трекліст</h2>
            <form method="GET" class="flex gap-2">
                <input type="search" name="q" value="{{ request('q') }}" placeholder="Пошук пісні або тексту..."
                       class="bg-white border-gray-300 rounded-xl text-sm">
                <button class="px-4 py-2 bg-indigo-600 text-white rounded-xl text-sm">Пошук</button>
            </form>
        </div>

        <div class="bg-white border border-gray-200 rounded-2xl shadow-sm">
            @if($songs->isNotEmpty())
                <table class="w-full text-left text-sm">
                    <thead class="bg-gray-50 text-gray-500 uppercase text-xs border-b border-gray-200">
                        <tr>
                            <th class="px-6 py-3 rounded-tl-2xl">#</th>
                            <th class="px-6 py-3">Назва</th>
                            <th class="px-6 py-3">Тривалість</th>
                            <th class="px-6 py-3 text-right rounded-tr-2xl">Дії</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @foreach($songs as $song)
                            <tr class="hover:bg-gray-50">
                                <td class="px-6 py-4 text-gray-500">{{ $song->id }}</td>
                                <td class="px-6 py-4 font-medium text-gray-900">{{ $song->title }}</td>
                                <td class="px-6 py-4 text-gray-600">{{ $song->duration ? $song->duration . ' хв' : '—' }}</td>
                                <td class="px-6 py-4 text-right flex justify-end items-center gap-2">
                                    <a href="{{ route('albums.songs.show', [$album, $song]) }}" class="px-3 py-1 bg-gray-100 hover:bg-gray-200 text-gray-800 rounded-full text-xs">
                                        Переглянути
                                    </a>

                                    @auth
                                        <div x-data="{ open: false }" @click.outside="open = false" class="relative">
                                            <button type="button" @click="open = !open" class="px-3 py-1 bg-indigo-50 text-indigo-700 hover:bg-indigo-100 rounded-full text-xs font-medium">
                                                + В плейлист
                                            </button>
                                            <form x-show="open" x-cloak method="POST" action="{{ route('playlists.songs.add') }}"
                                                  class="absolute right-0 mt-2 w-60 bg-white border border-gray-200 p-3 rounded-xl shadow-lg z-30 text-left space-y-2">
                                                @csrf
                                                <input type="hidden" name="song_id" value="{{ $song->id }}">
                                                @if($userPlaylists->isNotEmpty())
                                                    <select name="playlist_id" class="w-full border-gray-300 rounded-lg text-xs">
                                                        @foreach($userPlaylists as $pl)
                                                            <option value="{{ $pl->id }}">{{ $pl->name }}</option>
                                                        @endforeach
                                                    </select>
                                                    <button type="submit" class="w-full py-1.5 bg-indigo-600 hover:bg-indigo-700 text-white rounded-lg text-xs font-medium">
                                                        Додати пісню
                                                    </button>
                                                @else
                                                    <p class="text-xs text-gray-500">Спочатку створіть плейлист.</p>
                                                @endif
                                            </form>
                                        </div>
                                    @endauth

                                    @can('admin')
                                        <a href="{{ route('albums.songs.edit', [$album, $song]) }}" class="px-3 py-1 bg-gray-100 hover:bg-gray-200 text-gray-800 rounded-full text-xs">
                                            Редагувати
                                        </a>
                                        <form method="POST" action="{{ route('albums.songs.destroy', [$album, $song]) }}">
                                            @csrf @method('DELETE')
                                            <button class="px-3 py-1 bg-red-50 text-red-600 hover:bg-red-100 rounded-full text-xs">Видалити</button>
                                        </form>
                                    @endcan
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @else
                <p class="p-8 text-center text-gray-500">Пісень у цьому альбомі ще немає.</p>
            @endif
        </div>
    </div>
</x-app-layout>