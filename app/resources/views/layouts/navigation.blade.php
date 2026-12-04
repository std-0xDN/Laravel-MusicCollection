<nav x-data="{ open: false }" class="bg-white border-b border-gray-200 sticky top-0 z-40">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
            <div class="flex items-center gap-6">
                <a href="{{ route('home') }}" class="text-lg font-bold text-indigo-600">
                    MusicCollection
                </a>

                <div class="hidden sm:flex items-center gap-2">
                    <a href="{{ route('home') }}" class="px-3 py-2 rounded-lg text-sm font-medium transition {{ request()->routeIs('home', 'albums.*') ? 'bg-indigo-50 text-indigo-700' : 'text-gray-600 hover:text-gray-900 hover:bg-gray-100' }}">
                        Альбоми
                    </a>
                    <a href="{{ route('tags.index') }}" class="px-3 py-2 rounded-lg text-sm font-medium transition {{ request()->routeIs('tags.*') ? 'bg-indigo-50 text-indigo-700' : 'text-gray-600 hover:text-gray-900 hover:bg-gray-100' }}">
                        Теги
                    </a>
                    <a href="{{ route('playlists.index') }}" class="px-3 py-2 rounded-lg text-sm font-medium transition {{ request()->routeIs('playlists.*') && !request()->routeIs('playlists.liked') ? 'bg-indigo-50 text-indigo-700' : 'text-gray-600 hover:text-gray-900 hover:bg-gray-100' }}">
                        Плейлисти
                    </a>

                    @auth
                        <a href="{{ route('playlists.liked') }}" class="px-3 py-2 rounded-lg text-sm font-medium transition {{ request()->routeIs('playlists.liked') ? 'bg-indigo-50 text-indigo-700' : 'text-gray-600 hover:text-gray-900 hover:bg-gray-100' }}">
                            Вподобані
                        </a>
                    @endauth
                    @can('admin')
                        <a href="{{ route('dashboard') }}" class="px-3 py-2 rounded-lg text-sm font-medium transition {{ request()->routeIs('dashboard') ? 'bg-purple-100 text-purple-800' : 'text-purple-700 hover:bg-purple-50' }}">
                            Dashboard
                        </a>
                    @endcan
                </div>
            </div>

            <div class="hidden sm:flex items-center gap-3">
                @auth
                    <span class="text-xs px-2.5 py-1 rounded-full {{ auth()->user()->isAdmin() ? 'bg-purple-100 text-purple-800' : 'bg-gray-100 text-gray-700' }}">
                        {{ auth()->user()->name }}
                    </span>
                    <a href="{{ route('profile.edit') }}" class="text-sm text-gray-600 hover:text-gray-900 px-2 py-1">
                        Профіль
                    </a>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="text-sm text-red-600 hover:text-red-800 px-2 py-1 font-medium">
                            Вийти
                        </button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="text-sm text-gray-700 hover:text-gray-900 px-3 py-1.5">
                        Увійти
                    </a>
                    <a href="{{ route('register') }}" class="text-sm bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-1.5 rounded-full font-medium">
                        Реєстрація
                    </a>
                @endauth
            </div>

            <!-- Мобільне меню -->
            <div class="flex items-center sm:hidden">
                <button @click="open = ! open" class="p-2 rounded-md text-gray-500 hover:text-gray-700 hover:bg-gray-100">
                    <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                        <path :class="{'hidden': open, 'inline-flex': ! open }" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        <path :class="{'hidden': ! open, 'inline-flex': open }" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <div x-show="open" class="sm:hidden border-t border-gray-200 px-4 pt-2 pb-4 space-y-1 bg-white">
        <a href="{{ route('home') }}" class="block px-3 py-2 rounded-md text-gray-700 hover:bg-gray-100">Альбоми</a>
        <a href="{{ route('tags.index') }}" class="block px-3 py-2 rounded-md text-gray-700 hover:bg-gray-100">Теги</a>
        <a href="{{ route('playlists.index') }}" class="block px-3 py-2 rounded-md text-gray-700 hover:bg-gray-100">Плейлисти</a>
        @can('admin')
            <a href="{{ route('dashboard') }}" class="block px-3 py-2 rounded-md text-purple-700 hover:bg-purple-50">Dashboard</a>
        @endcan
        @auth
            <a href="{{ route('profile.edit') }}" class="block px-3 py-2 rounded-md text-gray-700 hover:bg-gray-100">Профіль</a>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="w-full text-left px-3 py-2 rounded-md text-red-600 hover:bg-gray-100">Вийти</button>
            </form>
        @else
            <a href="{{ route('login') }}" class="block px-3 py-2 rounded-md text-gray-700 hover:bg-gray-100">Увійти</a>
            <a href="{{ route('register') }}" class="block px-3 py-2 rounded-md text-indigo-600 hover:bg-gray-100">Реєстрація</a>
        @endauth
    </div>
</nav>