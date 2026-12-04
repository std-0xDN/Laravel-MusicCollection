<x-app-layout>
    <div class="grid grid-cols-1 lg:grid-cols-4 gap-8">
        <div class="lg:col-span-3 space-y-6">
            <div class="flex flex-wrap items-center justify-between gap-4">
                <h1 class="text-3xl font-bold text-gray-900">Альбоми</h1>

                <div class="flex flex-wrap items-center gap-2">
                    @can('admin')
                        <a href="{{ route('albums.create') }}" class="px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-medium rounded-full transition">
                            + Новий альбом
                        </a>
                    @endcan

                    <a href="{{ route('albums.random') }}" class="px-4 py-2 bg-white border border-gray-300 hover:bg-gray-50 text-gray-700 text-sm font-medium rounded-full transition">
                        🎲 Випадковий альбом
                    </a>

                    <div x-data="{ open: false }" class="relative">
                        <button @click="open = !open" @click.outside="open = false"
                                class="px-4 py-2 bg-white border border-gray-300 hover:bg-gray-50 text-gray-700 text-sm font-medium rounded-full inline-flex items-center gap-1">
                            Сортування
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                        </button>
                        <div x-show="open" x-transition class="absolute right-0 mt-2 w-64 bg-white border border-gray-200 rounded-xl shadow-lg py-1 z-30 text-sm text-gray-700">
                            <a href="{{ route('home', array_merge(request()->query(), ['sort' => 'artist', 'direction' => 'asc']), false) }}" class="block px-4 py-2 hover:bg-gray-100">Виконавці (А–Я)</a>
                            <a href="{{ route('home', array_merge(request()->query(), ['sort' => 'artist', 'direction' => 'desc']), false) }}" class="block px-4 py-2 hover:bg-gray-100">Виконавці (Я–А)</a>
                            <a href="{{ route('home', array_merge(request()->query(), ['sort' => 'release_year', 'direction' => 'asc']), false) }}" class="block px-4 py-2 hover:bg-gray-100">Рік релізу (за зростанням)</a>
                            <a href="{{ route('home', array_merge(request()->query(), ['sort' => 'release_year', 'direction' => 'desc']), false) }}" class="block px-4 py-2 hover:bg-gray-100">Рік релізу (за спаданням)</a>
                            <a href="{{ route('home', array_merge(request()->query(), ['sort' => 'duration', 'direction' => 'asc']), false) }}" class="block px-4 py-2 hover:bg-gray-100">Тривалість (коротші)</a>
                            <a href="{{ route('home', array_merge(request()->query(), ['sort' => 'duration', 'direction' => 'desc']), false) }}" class="block px-4 py-2 hover:bg-gray-100">Тривалість (довші)</a>
                        </div>
                    </div>
                </div>
            </div>

            <form method="GET" action="{{ route('home') }}" class="flex gap-2">
                <input type="search" name="q" value="{{ request('q') }}" placeholder="Пошук за виконавцем або назвою альбому..."
                       class="flex-1 bg-white border-gray-300 text-gray-900 rounded-xl focus:border-indigo-500 focus:ring-indigo-500">
                <button type="submit" class="px-5 py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white rounded-xl font-medium">
                    Знайти
                </button>
                @if(request('q'))
                    <a href="{{ route('home') }}" class="px-4 py-2.5 bg-white border border-gray-300 hover:bg-gray-50 rounded-xl text-sm flex items-center">Скинути</a>
                @endif
            </form>

            @if($albums->isNotEmpty())
                <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-6">
                    @foreach($albums as $album)
                        <div class="bg-white border border-gray-200 rounded-2xl shadow-sm overflow-hidden flex flex-col hover:shadow-md transition">
                            <img src="{{ $album->cover_url }}" alt="{{ $album->title }}" class="w-full h-48 object-cover">

                            <div class="p-4 flex-1 flex flex-col justify-between space-y-4">
                                <div>
                                    <h3 class="font-bold text-lg text-gray-900 line-clamp-1">{{ $album->title }}</h3>
                                    <p class="text-sm text-indigo-600 font-medium">{{ $album->artist }}</p>
                                    <p class="text-xs text-gray-500 mt-1">
                                        {{ $album->release_year ?? '—' }} • {{ $album->duration ?? '?' }} хв • {{ $album->copies }} копій
                                    </p>
                                    <div class="flex flex-wrap gap-1.5 mt-3">
                                        @foreach($album->tags as $tag)
                                            <span class="text-[11px] bg-gray-100 text-gray-700 px-2 py-0.5 rounded-full">#{{ $tag->name }}</span>
                                        @endforeach
                                    </div>
                                </div>

                                <a href="{{ route('albums.show', $album) }}"
                                   class="block w-full text-center py-2 bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-medium rounded-xl transition">
                                    Переглянути
                                </a>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="bg-white border border-gray-200 rounded-2xl p-12 text-center text-gray-500">
                    Альбомів не знайдено.
                </div>
            @endif
        </div>

        <aside class="lg:border-l lg:border-gray-200 lg:pl-6 space-y-4">
            <h2 class="text-xl font-bold text-gray-900">Теги</h2>
            <div class="flex flex-wrap gap-2">
                @forelse($tags as $tag)
                    <a href="{{ route('tags.albums', $tag) }}"
                       class="px-3 py-1.5 bg-white hover:bg-indigo-600 border border-gray-200 text-gray-700 hover:text-white text-xs rounded-full transition shadow-xs">
                        #{{ $tag->name }} ({{ $tag->albums_count }})
                    </a>
                @empty
                    <span class="text-sm text-gray-500">Тегів не знайдено</span>
                @endforelse
            </div>
        </aside>
    </div>
</x-app-layout>