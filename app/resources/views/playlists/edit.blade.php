<x-app-layout>
    <div class="max-w-md mx-auto space-y-6">
        <a href="{{ route('playlists.show', $playlist) }}" class="inline-block px-4 py-2 bg-white border border-gray-300 hover:bg-gray-50 rounded-xl text-sm text-gray-700">← Назад до плейлисту</a>
        <div class="bg-white border border-gray-200 rounded-2xl shadow-sm p-6">
            <h1 class="text-2xl font-bold text-gray-900 mb-6">Редагування плейлисту</h1>
            <form method="POST" action="{{ route('playlists.update', $playlist) }}" class="space-y-4">
                @csrf @method('PUT')
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Назва</label>
                    <input type="text" name="name" value="{{ old('name', $playlist->name) }}" required class="w-full border-gray-300 rounded-xl">
                </div>
                <button class="w-full py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white rounded-xl font-medium">Зберегти</button>
            </form>
        </div>
    </div>
</x-app-layout>