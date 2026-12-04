<x-app-layout>
    <div class="space-y-6">
        <a href="{{ route('tags.index') }}" class="inline-block px-4 py-2 bg-white border border-gray-300 hover:bg-gray-50 rounded-xl text-sm text-gray-700">
            ← Всі теги
        </a>
        <h1 class="text-3xl font-bold text-gray-900">Альбоми з тегом <span class="text-indigo-600">#{{ $tag->name }}</span></h1>

        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-6">
            @forelse($albums as $album)
                <div class="bg-white border border-gray-200 rounded-2xl shadow-sm overflow-hidden flex flex-col">
                    <img src="{{ $album->cover_url }}" alt="{{ $album->title }}" class="w-full h-48 object-cover">
                    <div class="p-4 flex-1 flex flex-col justify-between space-y-3">
                        <div>
                            <h3 class="font-bold text-gray-900">{{ $album->title }}</h3>
                            <p class="text-xs text-gray-500">{{ $album->artist }} • {{ $album->release_year }}</p>
                        </div>
                        <a href="{{ route('albums.show', $album) }}" class="block text-center py-2 bg-indigo-600 hover:bg-indigo-700 text-white rounded-xl text-xs font-medium">
                            Переглянути
                        </a>
                    </div>
                </div>
            @empty
                <p class="text-gray-500 col-span-4">Немає альбомів з цим тегом.</p>
            @endforelse
        </div>
    </div>
</x-app-layout>