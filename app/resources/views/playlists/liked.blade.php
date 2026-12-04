<x-app-layout>
    <div class="space-y-6">
        <div class="flex justify-between items-center">
            <h1 class="text-3xl font-bold text-gray-900">Вподобані плейлисти</h1>
            <a href="{{ route('playlists.index') }}" class="px-4 py-2 bg-white border border-gray-300 hover:bg-gray-50 text-gray-700 rounded-full text-sm font-medium">
                Усі плейлисти
            </a>
        </div>

        <div class="bg-white border border-gray-200 rounded-2xl shadow-sm overflow-hidden">
            @if($playlists->isNotEmpty())
                <table class="w-full text-left text-sm">
                    <thead class="bg-gray-50 text-gray-500 uppercase text-xs border-b border-gray-200">
                        <tr>
                            <th class="px-6 py-3">#</th>
                            <th class="px-6 py-3">Назва</th>
                            <th class="px-6 py-3">Автор</th>
                            <th class="px-6 py-3">Елементів</th>
                            <th class="px-6 py-3 text-right">Дії</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @foreach($playlists as $playlist)
                            <tr class="hover:bg-gray-50">
                                <td class="px-6 py-4 text-gray-500">{{ $playlist->id }}</td>
                                <td class="px-6 py-4 font-semibold text-gray-900">
                                    <a href="{{ route('playlists.show', $playlist) }}" class="hover:text-indigo-600">
                                        {{ $playlist->name }}
                                    </a>
                                </td>
                                <td class="px-6 py-4 text-gray-600">{{ $playlist->user->name }}</td>
                                <td class="px-6 py-4 text-gray-500">{{ $playlist->playlist_items_count }}</td>
                                <td class="px-6 py-4 text-right flex justify-end items-center gap-2">
                                    <form method="POST" action="{{ route('playlists.like', $playlist) }}">
                                        @csrf
                                        <button class="px-3 py-1 rounded-full text-xs border bg-red-50 border-red-200 text-red-600 hover:bg-red-100">
                                            ❤️ {{ $playlist->likes_count }}
                                        </button>
                                    </form>

                                    <a href="{{ route('playlists.show', $playlist) }}" class="px-3 py-1 bg-gray-100 hover:bg-gray-200 text-gray-800 rounded-full text-xs">
                                        Перегляд
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @else
                <div class="p-10 text-center space-y-3">
                    <p class="text-gray-500 text-sm">Ви ще не вподобали жодного плейлисту.</p>
                    <a href="{{ route('playlists.index') }}" class="inline-block px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white rounded-full text-xs font-medium">
                        Переглянути плейлисти
                    </a>
                </div>
            @endif
        </div>
    </div>
</x-app-layout>