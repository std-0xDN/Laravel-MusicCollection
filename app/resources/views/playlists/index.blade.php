<x-app-layout>
    <div class="space-y-6">
        <div class="flex justify-between items-center">
            <h1 class="text-3xl font-bold text-gray-900">Плейлисти</h1>
            @auth
                <a href="{{ route('playlists.create') }}" class="px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white rounded-full text-sm font-medium">
                    + Створити плейлист
                </a>
            @endauth
        </div>

        <div class="bg-white border border-gray-200 rounded-2xl shadow-sm overflow-hidden">
            @if($playlists->isNotEmpty())
                <table class="w-full text-left text-sm">
                    <thead class="bg-gray-50 text-gray-500 uppercase text-xs border-b border-gray-200">
                        <tr>
                            <th class="px-6 py-3">#</th>
                            <th class="px-6 py-3">Назва</th>
                            <th class="px-6 py-3">Автор</th>
                            <th class="px-6 py-3 text-right">Дії</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @foreach($playlists as $playlist)
                            <tr class="hover:bg-gray-50">
                                <td class="px-6 py-4 text-gray-500">{{ $playlist->id }}</td>
                                <td class="px-6 py-4 font-semibold text-gray-900">{{ $playlist->name }}</td>
                                <td class="px-6 py-4 text-gray-600">{{ $playlist->user->name }}</td>
                                <td class="px-6 py-4 text-right flex justify-end items-center gap-2">
                                    @auth
                                        @php $liked = in_array($playlist->id, $likedIds); @endphp
                                        <form method="POST" action="{{ route('playlists.like', $playlist) }}">
                                            @csrf
                                            <button class="px-3 py-1 rounded-full text-xs border {{ $liked ? 'bg-red-50 border-red-200 text-red-600' : 'border-gray-300 text-gray-600 hover:bg-gray-100' }}">
                                                {{ $liked ? '❤️' : '🤍' }} {{ $playlist->likes_count }}
                                            </button>
                                        </form>
                                    @else
                                        <span class="px-3 py-1 rounded-full text-xs border border-gray-200 text-gray-500">
                                            🤍 {{ $playlist->likes_count }}
                                        </span>
                                    @endauth

                                    <a href="{{ route('playlists.show', $playlist) }}" class="px-3 py-1 bg-gray-100 hover:bg-gray-200 text-gray-800 rounded-full text-xs">
                                        Перегляд
                                    </a>

                                    @can('manage-playlist', $playlist)
                                        <a href="{{ route('playlists.edit', $playlist) }}" class="px-3 py-1 bg-indigo-50 text-indigo-700 hover:bg-indigo-100 rounded-full text-xs">
                                            Редагувати
                                        </a>
                                        <form method="POST" action="{{ route('playlists.destroy', $playlist) }}">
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
                <p class="p-8 text-center text-gray-500">Плейлистів ще немає.</p>
            @endif
        </div>
    </div>
</x-app-layout>