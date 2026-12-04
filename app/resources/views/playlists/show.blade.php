<x-app-layout>
    <div class="space-y-8">
        <div class="flex flex-wrap justify-between items-center gap-4">
            <div>
                <a href="{{ route('playlists.index') }}" class="inline-block px-4 py-2 bg-white border border-gray-300 hover:bg-gray-50 rounded-xl text-sm text-gray-700">← Назад до плейлистів</a>
                <h1 class="text-3xl font-bold text-gray-900 mt-2">Плейлист: {{ $playlist->name }}</h1>
                <p class="text-sm text-gray-500">Автор: {{ $playlist->user->name }}</p>
            </div>

            @can('manage-playlist', $playlist)
                <div class="flex gap-2">
                    <a href="{{ route('playlists.edit', $playlist) }}" class="px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white rounded-full text-sm font-medium">
                        Редагувати
                    </a>
                    <form method="POST" action="{{ route('playlists.destroy', $playlist) }}">
                        @csrf @method('DELETE')
                        <button class="px-4 py-2 bg-red-600 hover:bg-red-700 text-white rounded-full text-sm font-medium">Видалити</button>
                    </form>
                </div>
            @endcan
        </div>

        <div class="space-y-3">
            <h2 class="text-xl font-bold text-gray-900">Альбоми в плейлисті</h2>
            <div class="bg-white border border-gray-200 rounded-2xl shadow-sm overflow-hidden">
                @if($albumItems->isNotEmpty())
                    <table class="w-full text-left text-sm">
                        <thead class="bg-gray-50 text-gray-500 text-xs uppercase border-b border-gray-200">
                            <tr>
                                <th class="px-6 py-3">Альбом</th>
                                <th class="px-6 py-3">Виконавець</th>
                                <th class="px-6 py-3 text-right">Дії</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                            @foreach($albumItems as $item)
                                <tr>
                                    <td class="px-6 py-4 font-medium text-gray-900">{{ $item->album->title }}</td>
                                    <td class="px-6 py-4 text-gray-600">{{ $item->album->artist }}</td>
                                    <td class="px-6 py-4 text-right flex justify-end gap-2">
                                        <a href="{{ route('albums.show', $item->album) }}" class="px-3 py-1 bg-gray-100 hover:bg-gray-200 text-gray-800 rounded-full text-xs">Переглянути</a>
                                        @can('manage-playlist', $playlist)
                                            <form method="POST" action="{{ route('playlists.albums.remove', [$playlist, $item->album]) }}">
                                                @csrf @method('DELETE')
                                                <button class="px-3 py-1 bg-red-50 text-red-600 hover:bg-red-100 rounded-full text-xs">Прибрати</button>
                                            </form>
                                        @endcan
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                @else
                    <p class="p-6 text-sm text-gray-500">В плейлисті відсутні альбоми.</p>
                @endif
            </div>
        </div>

        <div class="space-y-3">
            <h2 class="text-xl font-bold text-gray-900">Пісні в плейлисті</h2>
            <div class="bg-white border border-gray-200 rounded-2xl shadow-sm overflow-hidden">
                @if($songItems->isNotEmpty())
                    <table class="w-full text-left text-sm">
                        <thead class="bg-gray-50 text-gray-500 text-xs uppercase border-b border-gray-200">
                            <tr>
                                <th class="px-6 py-3">Пісня</th>
                                <th class="px-6 py-3">Альбом</th>
                                <th class="px-6 py-3">Виконавець</th>
                                <th class="px-6 py-3 text-right">Дії</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                            @foreach($songItems as $item)
                                <tr>
                                    <td class="px-6 py-4 font-medium text-gray-900">{{ $item->song->title }}</td>
                                    <td class="px-6 py-4 text-gray-600">{{ $item->song->album->title }}</td>
                                    <td class="px-6 py-4 text-gray-600">{{ $item->song->album->artist }}</td>
                                    <td class="px-6 py-4 text-right flex justify-end gap-2">
                                        <a href="{{ route('albums.songs.show', [$item->song->album, $item->song]) }}" class="px-3 py-1 bg-gray-100 hover:bg-gray-200 text-gray-800 rounded-full text-xs">Переглянути</a>
                                        @can('manage-playlist', $playlist)
                                            <form method="POST" action="{{ route('playlists.songs.remove', [$playlist, $item->song]) }}">
                                                @csrf @method('DELETE')
                                                <button class="px-3 py-1 bg-red-50 text-red-600 hover:bg-red-100 rounded-full text-xs">Прибрати</button>
                                            </form>
                                        @endcan
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                @else
                    <p class="p-6 text-sm text-gray-500">В плейлисті відсутні пісні.</p>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>