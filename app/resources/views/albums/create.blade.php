<x-app-layout>
    <div class="max-w-xl mx-auto space-y-6">
        <a href="{{ route('albums.index') }}" class="inline-block px-4 py-2 bg-white border border-gray-300 hover:bg-gray-50 rounded-xl text-sm text-gray-700">
            ← Перелік альбомів
        </a>

        <div class="bg-white border border-gray-200 rounded-2xl shadow-sm p-6">
            <h1 class="text-2xl font-bold text-gray-900 mb-6">Новий альбом</h1>

            <form method="POST" action="{{ route('albums.store') }}" enctype="multipart/form-data" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Виконавець</label>
                    <input type="text" name="artist" value="{{ old('artist') }}" required class="w-full border-gray-300 rounded-xl">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Назва</label>
                    <input type="text" name="title" value="{{ old('title') }}" required class="w-full border-gray-300 rounded-xl">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">
                        Зображення
                        <span class="px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-700">
                            Автопошук
                        </span>
                    </label>
                    <input type="file" name="image" accept="image/*" class="w-full text-sm text-gray-600 bg-white border border-gray-300 rounded-xl p-1.5 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100 cursor-pointer">
                </div>
                <div class="grid grid-cols-3 gap-3">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Дата виходу</label>
                        <input type="number" name="release_year" value="{{ old('release_year') }}" class="w-full border-gray-300 rounded-xl">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Тривалість (хв)</label>
                        <input type="number" name="duration" value="{{ old('duration') }}" class="w-full border-gray-300 rounded-xl">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Кількість копій</label>
                        <input type="number" name="copies" value="{{ old('copies', 1) }}" required class="w-full border-gray-300 rounded-xl">
                    </div>
                </div>
                <button class="w-full py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white rounded-xl font-medium">Створити альбом</button>
            </form>
        </div>
    </div>
</x-app-layout>