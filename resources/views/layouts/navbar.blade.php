<header class="bg-white dark:bg-gray-800 shadow-sm sticky top-0 z-30">
    <div class="flex items-center justify-between px-6 py-4">
        <div class="flex items-center space-x-4">
            <button @click="sidebarOpen = !sidebarOpen"
                class="text-gray-600 dark:text-gray-300 hover:text-gray-900 dark:hover:text-white focus:outline-none p-2 rounded-lg hover:bg-gray-100 dark:hover:bg-gray-700">
                <i class="fas fa-bars text-xl"></i>
            </button>

            <!-- Theme Toggle -->
            <button @click="toggleTheme()"
                class="p-2 text-gray-600 dark:text-gray-300 hover:text-gray-900 dark:hover:text-white focus:outline-none rounded-lg hover:bg-gray-100 dark:hover:bg-gray-700">
                <template x-if="!$el.closest('html').classList.contains('dark')">
                    <i class="fas fa-moon text-xl"></i>
                </template>
                <template x-if="$el.closest('html').classList.contains('dark')">
                    <i class="fas fa-sun text-xl"></i>
                </template>
            </button>

            <div class="hidden sm:block">
                <h2 class="text-xl font-semibold text-gray-800 dark:text-white">@yield('page_title', 'Dashboard')</h2>
                <p class="text-sm text-gray-500 dark:text-gray-400">{{ now()->format('l, d F Y') }}</p>
            </div>
        </div>

        <div class="flex items-center space-x-4">
            <div class="relative hidden md:block">
                <input type="text" placeholder="Search..."
                    class="pl-10 pr-4 py-2 bg-gray-100 dark:bg-gray-700 border-0 rounded-lg text-sm text-gray-900 dark:text-white focus:ring-2 focus:ring-emerald-500 focus:outline-none w-64">
                <i class="fas fa-search absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400"></i>
            </div>

            <!-- Notification Bell -->
            <div class="relative" x-data="{ open: false }">
                <button @click="open = !open"
                    class="relative p-2 text-gray-600 dark:text-gray-300 hover:text-gray-900 dark:hover:text-white rounded-lg hover:bg-gray-100 dark:hover:bg-gray-700">
                    <i class="fas fa-bell text-xl"></i>
                    @if (Auth::user()->unreadNotifications->count() > 0)
                        <span
                            class="absolute top-0 right-0 inline-flex items-center justify-center px-2 py-1 text-xs font-bold leading-none text-white transform translate-x-1/2 -translate-y-1/2 bg-red-600 rounded-full">{{ Auth::user()->unreadNotifications->count() }}</span>
                    @endif
                </button>

                <!-- Dropdown -->
                <div x-show="open" @click.away="open = false" x-transition
                    class="absolute right-0 mt-2 w-80 bg-white dark:bg-gray-800 rounded-lg shadow-lg overflow-hidden border border-gray-200 dark:border-gray-700 z-50">
                    <div
                        class="px-4 py-3 border-b border-gray-200 dark:border-gray-700 flex items-center justify-between">
                        <h3 class="text-sm font-semibold text-gray-800 dark:text-white">Notifikasi</h3>
                        @if (Auth::user()->unreadNotifications->count() > 0)
                            <form action="{{ route('notifications.markAllAsRead') }}" method="POST" class="inline">
                                @csrf
                                <button type="submit"
                                    class="text-xs text-emerald-600 hover:text-emerald-700 font-medium">Tandai semua
                                    dibaca</button>
                            </form>
                        @endif
                    </div>

                    <div class="max-h-96 overflow-y-auto">
                        @forelse (Auth::user()->notifications()->latest()->take(10)->get() as $notification)
                            <div
                                class="px-4 py-3 border-b border-gray-100 dark:border-gray-700 {{ is_null($notification->read_at) ? 'bg-gray-50 dark:bg-gray-700/50' : '' }}">
                                <div class="flex items-start">
                                    <div class="flex-1">
                                        <p class="text-sm font-medium text-gray-800 dark:text-white">
                                            {{ $notification->data['message'] ?? 'Notifikasi baru' }}
                                        </p>
                                        <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">
                                            {{ $notification->created_at->diffForHumans() }}
                                        </p>
                                    </div>
                                    @if (is_null($notification->read_at))
                                        <form action="{{ route('notifications.markAsRead', $notification->id) }}"
                                            method="POST" class="ml-2">
                                            @csrf
                                            <button type="submit"
                                                class="text-xs text-emerald-600 hover:text-emerald-700">
                                                <i class="fas fa-check-circle"></i>
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </div>
                        @empty
                            <div class="px-4 py-6 text-center text-gray-500 dark:text-gray-400 text-sm">
                                Belum ada notifikasi
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>

            <div class="flex items-center space-x-3">
                <div
                    class="w-10 h-10 bg-emerald-500 rounded-full flex items-center justify-center text-white font-semibold">
                    {{ substr(Auth::user()->name, 0, 1) }}
                </div>
                <div class="hidden md:block">
                    <p class="text-sm font-medium text-gray-800 dark:text-white">{{ Auth::user()->name }}</p>
                    <p class="text-xs text-gray-500 dark:text-gray-400">{{ Auth::user()->role ?? 'User' }}</p>
                </div>
            </div>
        </div>
    </div>
</header>
