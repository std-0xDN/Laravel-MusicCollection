<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Загальна статистика MusicCollection
        </h2>
    </x-slot>

    <div class="py-10 max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-8">
        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-4">
            <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-200">
                <p class="text-xs uppercase text-gray-500 font-semibold">Альбомів</p>
                <p class="text-3xl font-bold text-indigo-600 mt-1">{{ $stats['albums'] }}</p>
            </div>
            <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-200">
                <p class="text-xs uppercase text-gray-500 font-semibold">Пісень</p>
                <p class="text-3xl font-bold text-gray-900 mt-1">{{ $stats['songs'] }}</p>
            </div>
            <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-200">
                <p class="text-xs uppercase text-gray-500 font-semibold">Тегів</p>
                <p class="text-3xl font-bold text-gray-900 mt-1">{{ $stats['tags'] }}</p>
            </div>
            <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-200">
                <p class="text-xs uppercase text-gray-500 font-semibold">Плейлистів</p>
                <p class="text-3xl font-bold text-gray-900 mt-1">{{ $stats['playlists'] }}</p>
            </div>
            <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-200">
                <p class="text-xs uppercase text-gray-500 font-semibold">Лайків</p>
                <p class="text-3xl font-bold text-rose-600 mt-1">{{ $stats['likes'] }}</p>
            </div>
            <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-200">
                <p class="text-xs uppercase text-gray-500 font-semibold">Користувачів</p>
                <p class="text-3xl font-bold text-emerald-600 mt-1">{{ $stats['users'] }}</p>
            </div>
        </div>

        <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-200 flex justify-between items-center">
                <h3 class="font-bold text-gray-800">Останні альбоми у базі</h3>
                <a href="{{ route('albums.create') }}" class="text-sm text-indigo-600 hover:underline font-medium">
                    + Додати новий альбом
                </a>
            </div>
            <table class="w-full text-left text-sm">
                <thead class="bg-gray-50 text-gray-500 text-xs uppercase">
                    <tr>
                        <th class="px-6 py-3">#</th>
                        <th class="px-6 py-3">Назва</th>
                        <th class="px-6 py-3">Виконавець</th>
                        <th class="px-6 py-3">Рік</th>
                        <th class="px-6 py-3">Пісень</th>
                        <th class="px-6 py-3 text-right">Дія</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @forelse($latestAlbums as $album)
                        <tr class="hover:bg-gray-50">
                            <td class="px-6 py-3 text-gray-500">{{ $album->id }}</td>
                            <td class="px-6 py-3 font-medium text-gray-900">{{ $album->title }}</td>
                            <td class="px-6 py-3 text-gray-600">{{ $album->artist }}</td>
                            <td class="px-6 py-3 text-gray-500">{{ $album->release_year ?? '—' }}</td>
                            <td class="px-6 py-3 text-gray-500">{{ $album->songs_count }}</td>
                            <td class="px-6 py-3 text-right">
                                <a href="{{ route('albums.show', $album) }}" class="text-indigo-600 hover:underline">Переглянути</a>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="px-6 py-6 text-center text-gray-500">Записів немає.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-200 flex justify-between items-center">
                <h3 class="font-bold text-gray-800">Останні фонові задачі</h3>
                <span class="text-xs text-gray-500">Автопошук обкладинок та текстів</span>
            </div>
            <table class="w-full text-left text-sm">
                <thead class="bg-gray-50 text-gray-500 text-xs uppercase">
                    <tr>
                        <th class="px-6 py-3">#</th>
                        <th class="px-6 py-3">Тип події</th>
                        <th class="px-6 py-3">Об'єкт</th>
                        <th class="px-6 py-3">Статус</th>
                        <th class="px-6 py-3">Деталі</th>
                        <th class="px-6 py-3 text-right">Час</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @forelse($latestTasks as $task)
                        <tr class="hover:bg-gray-50">
                            <td class="px-6 py-3 text-gray-500">{{ $task->id }}</td>
                            <td class="px-6 py-3 font-medium text-gray-800">
                                {{ $task->type === 'cover_search' ? 'Пошук обкладинки' : 'Пошук тексту' }}
                            </td>
                            <td class="px-6 py-3 text-gray-700">{{ $task->target }}</td>
                            <td class="px-6 py-3">
                                @php
                                    $badges = [
                                        'queued' => 'bg-gray-100 text-gray-700',
                                        'processing' => 'bg-blue-100 text-blue-700',
                                        'completed' => 'bg-green-100 text-green-800',
                                        'not_found' => 'bg-amber-100 text-amber-800',
                                        'failed' => 'bg-red-100 text-red-700',
                                    ];
                                    $labels = [
                                        'queued' => 'В черзі',
                                        'processing' => 'Виконується',
                                        'completed' => 'Успішно',
                                        'not_found' => 'Не знайдено',
                                        'failed' => 'Помилка',
                                    ];
                                @endphp
                                <span class="px-2.5 py-0.5 rounded-full text-xs font-medium {{ $badges[$task->status] ?? 'bg-gray-100' }}">
                                    {{ $labels[$task->status] ?? $task->status }}
                                </span>
                            </td>
                            <td class="px-6 py-3 text-gray-600 text-xs">{{ $task->details }}</td>
                            <td class="px-6 py-3 text-right text-gray-400 text-xs">{{ $task->created_at->diffForHumans() }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="px-6 py-6 text-center text-gray-500">Фонових задач ще не запускалося.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</x-app-layout>