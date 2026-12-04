<x-app-layout>
    <div class="space-y-6">
        <div class="flex justify-between items-center">
            <h1 class="text-3xl font-bold text-gray-900">Теги</h1>
            @can('admin')
                <a href="{{ route('tags.create') }}" class="px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white rounded-full text-sm font-medium">
                    + Додати тег
                </a>
            @endcan
        </div>

        <div class="bg-white border border-gray-200 rounded-2xl shadow-sm overflow-hidden">
            @if($tags->isNotEmpty())
                <table class="w-full text-left text-sm">
                    <thead class="bg-gray-50 text-gray-500 uppercase text-xs border-b border-gray-200">
                        <tr>
                            <th class="px-6 py-3">#</th>
                            <th class="px-6 py-3">Назва</th>
                            <th class="px-6 py-3">Альбомів</th>
                            <th class="px-6 py-3 text-right">Дії</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @foreach($tags as $tag)
                            <tr class="hover:bg-gray-50">
                                <td class="px-6 py-4 text-gray-500">{{ $tag->id }}</td>
                                <td class="px-6 py-4 font-semibold text-indigo-600">
                                    <a href="{{ route('tags.albums', $tag) }}">#{{ $tag->name }}</a>
                                </td>
                                <td class="px-6 py-4 text-gray-600">{{ $tag->albums_count }}</td>
                                <td class="px-6 py-4 text-right flex justify-end gap-2">
                                    <a href="{{ route('tags.albums', $tag) }}" class="px-3 py-1 bg-gray-100 hover:bg-gray-200 text-gray-800 rounded-full text-xs">Альбоми</a>
                                    @can('admin')
                                        <a href="{{ route('tags.edit', $tag) }}" class="px-3 py-1 bg-indigo-50 text-indigo-700 hover:bg-indigo-100 rounded-full text-xs">Редагувати</a>
                                        <form method="POST" action="{{ route('tags.destroy', $tag) }}">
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
                <p class="p-8 text-center text-gray-500">Тегів ще немає.</p>
            @endif
        </div>
    </div>
</x-app-layout>