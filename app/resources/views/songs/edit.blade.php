<x-app-layout>
    <div class="max-w-xl mx-auto space-y-6">
        <a href="{{ route('albums.show', $album) }}" class="inline-block px-4 py-2 bg-white border border-gray-300 hover:bg-gray-50 rounded-xl text-sm text-gray-700">
            ← Назад до альбому
        </a>

        <div class="bg-white border border-gray-200 rounded-2xl shadow-sm p-6">
            <p class="text-sm text-indigo-600 font-medium">Альбом: {{ $album->title }}</p>
            <h1 class="text-2xl font-bold text-gray-900 mb-6">Редагування пісні</h1>

            <form method="POST" action="{{ route('albums.songs.update', [$album, $song]) }}" class="space-y-4">
                @csrf @method('PUT')
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Назва</label>
                    <input type="text" name="title" value="{{ old('title', $song->title) }}" required class="w-full border-gray-300 rounded-xl">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Тривалість (хв)</label>
                    <input type="number" name="duration" value="{{ old('duration', $song->duration) }}" class="w-full border-gray-300 rounded-xl">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Текст пісні</label>
                    <textarea name="lyrics" rows="5" class="w-full border-gray-300 rounded-xl">{{ old('lyrics', $song->lyrics) }}</textarea>
                </div>
                <button class="w-full py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white rounded-xl font-medium">Зберегти</button>
            </form>
        </div>
    </div>
</x-app-layout>