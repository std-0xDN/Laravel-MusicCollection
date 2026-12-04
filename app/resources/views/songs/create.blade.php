<x-app-layout>
    <div class="max-w-xl mx-auto space-y-6">
        <a href="{{ route('albums.show', $album) }}" class="inline-block px-4 py-2 bg-white border border-gray-300 hover:bg-gray-50 rounded-xl text-sm text-gray-700">
            ← Назад до альбому
        </a>

        <div class="bg-white border border-gray-200 rounded-2xl shadow-sm p-6">
            <p class="text-sm text-indigo-600 font-medium">Альбом: {{ $album->title }}</p>
            <h1 class="text-2xl font-bold text-gray-900 mb-6">Нова пісня</h1>

            <form method="POST" action="{{ route('albums.songs.store', $album) }}" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Назва</label>
                    <input type="text" name="title" value="{{ old('title') }}" required class="w-full border-gray-300 rounded-xl">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Тривалість (хв)</label>
                    <input type="number" name="duration" value="{{ old('duration') }}" class="w-full border-gray-300 rounded-xl">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">
                        Текст пісні
                        <span class="px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-700">
                            Автопошук
                        </span>
                    </label>
                    <textarea name="lyrics" rows="5" class="w-full border-gray-300 rounded-xl">{{ old('lyrics') }}</textarea>
                </div>
                <button class="w-full py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white rounded-xl font-medium">Створити пісню</button>
            </form>
        </div>
    </div>
</x-app-layout>