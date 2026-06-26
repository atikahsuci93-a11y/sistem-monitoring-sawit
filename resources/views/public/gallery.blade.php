@extends('layouts.app')
@php
    $appName = \App\Models\Setting::get('app_name', 'Kebun Suci Management');
    $appLogo = \App\Models\Setting::get('app_logo');
@endphp
@section('title', 'Gallery - ' . $appName)

@section('content')
    <nav class="bg-white/95 backdrop-blur-sm shadow-md sticky top-0 z-50">

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-16">
                <div class="flex items-center space-x-3">
                    <div
                        class="w-10 h-10 bg-gradient-to-br from-emerald-500 to-green-600 rounded-lg flex items-center justify-center overflow-hidden">
                        @if ($appLogo)
                            <img src="{{ asset('storage/' . $appLogo) }}" alt="Logo" class="w-full h-full object-cover">
                        @else
                            <i class="fas fa-leaf text-white text-lg"></i>
                        @endif
                    </div>
                    <span class="font-bold text-xl text-emerald-700">{{ $appName }}</span>


                </div>
                <div class="hidden md:flex items-center space-x-8">
                    <a href="{{ route('home') }}" class="text-gray-600 hover:text-emerald-500">Beranda</a>
                    <a href="{{ route('public.profil') }}" class="text-gray-600 hover:text-emerald-500">Profil</a>
                    <a href="{{ route('public.gallery') }}"
                        class="text-emerald-700 font-medium hover:text-emerald-500">Gallery</a>
                    @auth
                        <a href="{{ route('dashboard') }}"
                            class="bg-emerald-600 hover:bg-emerald-700 text-white px-5 py-2 rounded-lg font-medium transition-colors">Dashboard</a>
                    @else
                        <a href="{{ route('login') }}"
                            class="bg-emerald-600 hover:bg-emerald-700 text-white px-5 py-2 rounded-lg font-medium transition-colors">Login</a>
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    <section class="relative bg-gradient-to-br from-emerald-600 to-green-800 text-white py-24">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center">
                <h1 class="text-4xl md:text-5xl font-bold mb-4">Gallery Kegiatan</h1>
                <p class="text-emerald-100 text-lg">Dokumentasi kegiatan panen dan perawatan kebun kami</p>
            </div>
        </div>
    </section>

    <section class="py-12 bg-gray-50 dark:bg-gray-900">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-wrap justify-center gap-4 mb-10">
                <a href="{{ route('public.gallery') }}"
                    class="px-6 py-2 rounded-full {{ !request()->kategori ? 'bg-emerald-600 text-white' : 'bg-white dark:bg-gray-800 text-gray-600 dark:text-gray-300 hover:bg-emerald-50 dark:hover:bg-emerald-900/30' }}">
                    Semua
                </a>
                <a href="{{ route('public.gallery', ['kategori' => 'Panen']) }}"
                    class="px-6 py-2 rounded-full {{ request()->kategori == 'Panen' ? 'bg-emerald-600 text-white' : 'bg-white dark:bg-gray-800 text-gray-600 dark:text-gray-300 hover:bg-emerald-50 dark:hover:bg-emerald-900/30' }}">
                    Panen
                </a>
                <a href="{{ route('public.gallery', ['kategori' => 'Kebun']) }}"
                    class="px-6 py-2 rounded-full {{ request()->kategori == 'Kebun' ? 'bg-emerald-600 text-white' : 'bg-white dark:bg-gray-800 text-gray-600 dark:text-gray-300 hover:bg-emerald-50 dark:hover:bg-emerald-900/30' }}">
                    Kebun
                </a>
                <a href="{{ route('public.gallery', ['kategori' => 'Kegiatan']) }}"
                    class="px-6 py-2 rounded-full {{ request()->kategori == 'Kegiatan' ? 'bg-emerald-600 text-white' : 'bg-white dark:bg-gray-800 text-gray-600 dark:text-gray-300 hover:bg-emerald-50 dark:hover:bg-emerald-900/30' }}">
                    Kegiatan
                </a>
            </div>

            @if ($galleries->count() > 0)
                <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
                    @foreach ($galleries as $gallery)
                        <div class="group relative overflow-hidden rounded-xl aspect-square bg-gray-200 dark:bg-gray-700">
                            <img src="{{ Storage::url($gallery->gambar) }}" alt="{{ $gallery->judul }}"
                                class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500"
                                onerror="this.src='https://via.placeholder.com/400x400?text=Gallery'">
                            <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/20 to-transparent opacity-0 group-hover:opacity-100 transition-opacity cursor-pointer"
                                onclick="openModal('{{ Storage::url($gallery->gambar) }}', '{{ $gallery->judul }}', '{{ $gallery->deskripsi ?? '' }}', '{{ $gallery->kategori }}', '{{ $gallery->tanggal ? $gallery->tanggal->format('d M Y') : '' }}')">
                                <div class="absolute bottom-0 left-0 right-0 p-4">
                                    <span
                                        class="px-2 py-1 bg-emerald-600 text-white text-xs rounded-full">{{ $gallery->kategori }}</span>
                                    <h3 class="text-white font-semibold mt-2">{{ $gallery->judul }}</h3>
                                    <p class="text-emerald-300 text-sm">
                                        {{ $gallery->tanggal ? $gallery->tanggal->format('d M Y') : '' }}</p>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

                <div class="mt-12">
                    {{ $galleries->links() }}
                </div>
            @else
                <div class="text-center py-20">
                    <i class="fas fa-images text-gray-300 dark:text-gray-600 text-6xl mb-4"></i>
                    <p class="text-gray-500 dark:text-gray-400">Belum ada gallery dalam kategori ini</p>
                </div>
            @endif
        </div>
    </section>

    <div id="imageModal" class="fixed inset-0 bg-black/90 z-50 hidden items-center justify-center p-4">
        <button onclick="closeModal()"
            class="absolute top-4 right-4 text-white text-3xl hover:text-emerald-400">&times;</button>
        <div class="max-w-4xl w-full">
            <img id="modalImage" src="" alt="" class="w-full max-h-[70vh] object-contain rounded-lg">
            <div class="mt-4 text-white">
                <span id="modalKategori" class="px-3 py-1 bg-emerald-600 text-sm rounded-full"></span>
                <h2 id="modalTitle" class="text-2xl font-bold mt-2"></h2>
                <p id="modalDate" class="text-emerald-300 text-sm mt-1"></p>
                <p id="modalDesc" class="text-gray-300 mt-3"></p>
            </div>
        </div>
    </div>

    <footer class="bg-gray-900 text-gray-300 py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <div class="flex items-center justify-center space-x-3 mb-4">
                <div class="w-10 h-10 bg-emerald-500 rounded-lg flex items-center justify-center overflow-hidden">
                    @if ($appLogo)
                        <img src="{{ asset('storage/' . $appLogo) }}" alt="Logo" class="w-full h-full object-cover">
                    @else
                        <i class="fas fa-leaf text-white"></i>
                    @endif
                </div>
                <span class="font-bold text-xl text-white">{{ $appName }}</span>
            </div>
            <p class="text-sm text-gray-400 mb-6">&copy; {{ date('Y') }} {{ $appName }}. All rights
                reserved.</p>
            <div class="flex justify-center space-x-6">
                <a href="{{ route('home') }}" class="hover:text-emerald-400 transition-colors">Beranda</a>
                <a href="{{ route('public.profil') }}" class="hover:text-emerald-400 transition-colors">Profil</a>
                <a href="{{ route('public.gallery') }}" class="hover:text-emerald-400 transition-colors">Gallery</a>
            </div>
        </div>
    </footer>

@endsection

@push('scripts')
    <script>
        function openModal(image, title, desc, kategori, date) {
            document.getElementById('modalImage').src = image;
            document.getElementById('modalTitle').textContent = title;
            document.getElementById('modalDesc').textContent = desc;
            document.getElementById('modalKategori').textContent = kategori;
            document.getElementById('modalDate').textContent = date;
            document.getElementById('imageModal').classList.remove('hidden');
            document.getElementById('imageModal').classList.add('flex');
        }

        function closeModal() {
            document.getElementById('imageModal').classList.add('hidden');
            document.getElementById('imageModal').classList.remove('flex');
        }

        document.getElementById('imageModal').addEventListener('click', function(e) {
            if (e.target === this) closeModal();
        });
    </script>
@endpush
