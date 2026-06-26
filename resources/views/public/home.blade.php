@extends('layouts.app')
@php
    $appName = \App\Models\Setting::get('app_name', 'Kebun Suci Management');
    $appLogo = \App\Models\Setting::get('app_logo');
@endphp
@section('title', 'Beranda - ' . $appName)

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
                    <a href="{{ route('home') }}" class="text-emerald-700 font-medium hover:text-emerald-500">Beranda</a>
                    <a href="{{ route('public.profil') }}" class="text-gray-600 hover:text-emerald-500">Profil</a>
                    <a href="{{ route('public.gallery') }}" class="text-gray-600 hover:text-emerald-500">Gallery</a>
                    @auth
                        <a href="{{ route('dashboard') }}"
                            class="bg-emerald-600 hover:bg-emerald-700 text-white px-5 py-2 rounded-lg font-medium transition-colors">
                            Dashboard
                        </a>
                    @else
                        <a href="{{ route('login') }}"
                            class="bg-emerald-600 hover:bg-emerald-700 text-white px-5 py-2 rounded-lg font-medium transition-colors">
                            Login
                        </a>
                    @endauth
                </div>

                <button id="mobileMenuBtn" class="md:hidden text-gray-600">
                    <i class="fas fa-bars text-xl"></i>
                </button>
            </div>
        </div>
    </nav>

    <section class="relative bg-gradient-to-br from-emerald-600 via-emerald-700 to-green-800 text-white overflow-hidden">
        <div class="absolute inset-0 opacity-10">
            <div class="absolute inset-0"
                style="background-image: url('data:image/svg+xml,%3Csvg width=\'60\' height=\'60\' viewBox=\'0 0 60 60\' xmlns=\'http://www.w3.org/2000/svg\'%3E%3Cg fill=\'none\' fill-rule=\'evenodd\'%3E%3Cg fill=\'%23ffffff\' fill-opacity=\'0.4\'%3E%3Cpath d=\'M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z\'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E');">
            </div>
        </div>
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-24 md:py-32">
            <div class="grid md:grid-cols-2 gap-12 items-center">
                <div class="space-y-8">
                    <div class="inline-block bg-white/20 backdrop-blur-sm px-4 py-2 rounded-full">
                        <span class="text-sm font-medium">Sistem Manajemen Modern</span>
                    </div>
                    <h1 class="text-4xl md:text-5xl lg:text-6xl font-bold leading-tight">
                        Kelola Panen<br>Kebun Anda<br>dengan <span class="text-amber-400">Efisien</span>
                    </h1>
                    <p class="text-lg text-emerald-100 max-w-lg">
                        Platform lengkap untuk mengelola data panen, tenaga pemanen, lokasi kebun, dan laporan secara
                        terintegrasi.
                    </p>
                    <div class="flex flex-wrap gap-4">
                        @auth
                            <a href="{{ route('dashboard') }}"
                                class="bg-white text-emerald-700 px-8 py-4 rounded-xl font-semibold hover:bg-emerald-50 transition-colors shadow-lg">
                                Buka Dashboard
                            </a>
                        @else
                            <a href="{{ route('login') }}"
                                class="bg-white text-emerald-700 px-8 py-4 rounded-xl font-semibold hover:bg-emerald-50 transition-colors shadow-lg">
                                Mulai Sekarang
                            </a>
                        @endauth
                        <a href="{{ route('public.gallery') }}"
                            class="border-2 border-white text-white px-8 py-4 rounded-xl font-semibold hover:bg-white/10 transition-colors">
                            Lihat Gallery
                        </a>
                    </div>
                </div>
                <div class="hidden md:block">
                    <div class="relative">
                        <div
                            class="absolute -top-4 -left-4 w-72 h-72 bg-emerald-400 rounded-full mix-blend-multiply filter blur-3xl opacity-30 animate-pulse">
                        </div>
                        <div
                            class="absolute -bottom-8 -right-4 w-72 h-72 bg-green-400 rounded-full mix-blend-multiply filter blur-3xl opacity-30 animate-pulse">
                        </div>
                        <div class="relative bg-white/10 backdrop-blur-sm rounded-2xl p-8 border border-white/20">
                            <div class="grid grid-cols-2 gap-4">
                                <div class="bg-white/20 rounded-xl p-4 text-center">
                                    <p class="text-3xl font-bold">{{ $stats['total_kebun'] }}</p>
                                    <p class="text-sm text-emerald-100">Kebun Aktif</p>
                                </div>
                                <div class="bg-white/20 rounded-xl p-4 text-center">
                                    <p class="text-3xl font-bold">{{ $stats['total_panen'] }}</p>
                                    <p class="text-sm text-emerald-100">Total Panen</p>
                                </div>
                                <div class="bg-white/20 rounded-xl p-4 text-center">
                                    <p class="text-3xl font-bold">{{ $stats['total_gallery'] }}</p>
                                    <p class="text-sm text-emerald-100">Gallery</p>
                                </div>
                                <div class="bg-white/20 rounded-xl p-4 text-center">
                                    <p class="text-3xl font-bold">24/7</p>
                                    <p class="text-sm text-emerald-100">Online</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="py-20 bg-gray-50 dark:bg-gray-900">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <h2 class="text-3xl md:text-4xl font-bold text-gray-800 dark:text-white mb-4">Lokasi Kebun Kami</h2>
                <p class="text-gray-600 dark:text-gray-300 max-w-2xl mx-auto">Kami mengelola beberapa lokasi kebun dengan
                    berbagai jenis tanaman untuk hasil panen yang optimal</p>
            </div>

            <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
                @forelse($lokasiKebuns as $kebun)
                    <div
                        class="bg-white dark:bg-gray-800 rounded-2xl shadow-lg overflow-hidden hover:shadow-xl transition-shadow">
                        <div class="h-48 bg-gradient-to-br from-emerald-400 to-green-600 flex items-center justify-center">
                            <i class="fas fa-tree text-white text-6xl opacity-50"></i>
                        </div>
                        <div class="p-6">
                            <div class="flex items-center justify-between mb-3">
                                <span
                                    class="px-3 py-1 bg-emerald-100 dark:bg-emerald-900/30 text-emerald-700 dark:text-emerald-400 text-xs font-medium rounded-full">
                                    {{ $kebun->jenis_tanaman }}
                                </span>
                                <span
                                    class="px-3 py-1 {{ $kebun->status == 'Aktif' ? 'bg-green-100 dark:bg-green-900/30 text-green-700 dark:text-green-400' : 'bg-gray-100 dark:bg-gray-700 text-gray-600 dark:text-gray-400' }} text-xs font-medium rounded-full text-gray-900 dark:text-white">
                                    {{ $kebun->status }}
                                </span>
                            </div>
                            <h3 class="text-xl font-bold text-gray-800 dark:text-white mb-2">{{ $kebun->nama_kebun }}</h3>
                            <p class="text-gray-600 dark:text-gray-300 text-sm mb-3">
                                <i class="fas fa-map-marker-alt mr-1"></i> {{ $kebun->lokasi }}
                            </p>
                            <p class="text-gray-500 dark:text-gray-400 text-sm line-clamp-2">
                                {{ $kebun->deskripsi ?? 'Deskripsi tidak tersedia' }}</p>
                        </div>
                    </div>
                @empty
                    <div class="col-span-3 text-center py-12">
                        <p class="text-gray-500 dark:text-gray-400">Belum ada data lokasi kebun</p>
                    </div>
                @endforelse
            </div>
        </div>
    </section>

    <section class="py-20 bg-white dark:bg-gray-800">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <h2 class="text-3xl md:text-4xl font-bold text-gray-800 dark:text-white mb-4">Gallery Kegiatan</h2>
                <p class="text-gray-600 dark:text-gray-300 max-w-2xl mx-auto">Dokumentasi kegiatan panen dan perawatan kebun
                    kami</p>
            </div>

            <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                @forelse($galleries as $gallery)
                    <div class="group relative overflow-hidden rounded-xl aspect-square">
                        <img src="{{ Storage::url($gallery->gambar) }}" alt="{{ $gallery->judul }}"
                            class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500"
                            onerror="this.src='https://via.placeholder.com/400x400?text=Gallery'">
                        <div
                            class="absolute inset-0 bg-gradient-to-t from-black/70 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition-opacity">
                            <div class="absolute bottom-0 left-0 right-0 p-4">
                                <p class="text-white font-medium">{{ $gallery->judul }}</p>
                                <p class="text-emerald-300 text-sm">{{ $gallery->kategori }}</p>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-span-4 text-center py-12">
                        <p class="text-gray-500 dark:text-gray-400">Belum ada gallery</p>
                    </div>
                @endforelse
            </div>

            <div class="text-center mt-10">
                <a href="{{ route('public.gallery') }}"
                    class="inline-flex items-center space-x-2 bg-emerald-600 hover:bg-emerald-700 text-white px-8 py-4 rounded-xl font-semibold transition-colors">
                    <span>Lihat Semua Gallery</span>
                    <i class="fas fa-arrow-right"></i>
                </a>
            </div>
        </div>
    </section>

    <section class="py-20 bg-emerald-600 text-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center">
                <h2 class="text-3xl md:text-4xl font-bold mb-4">Tertarik dengan Sistem Kami?</h2>
                <p class="text-emerald-100 mb-8 max-w-2xl mx-auto">Bergabunglah dengan kami untuk mengelola panen kebun
                    Anda secara modern dan efisien</p>
                @auth
                    <a href="{{ route('dashboard') }}"
                        class="inline-flex items-center space-x-2 bg-white text-emerald-700 px-8 py-4 rounded-xl font-semibold hover:bg-emerald-50 transition-colors">
                        <span>Buka Dashboard</span>
                        <i class="fas fa-arrow-right"></i>
                    </a>
                @else
                    <a href="{{ route('login') }}"
                        class="inline-flex items-center space-x-2 bg-white text-emerald-700 px-8 py-4 rounded-xl font-semibold hover:bg-emerald-50 transition-colors">
                        <span>Mulai Sekarang</span>
                        <i class="fas fa-arrow-right"></i>
                    </a>
                @endauth
            </div>
        </div>
    </section>

    <footer class="bg-gray-900 text-gray-300 py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid md:grid-cols-4 gap-8">
                <div>
                    <div class="flex items-center space-x-3 mb-4">
                        <div class="w-10 h-10 bg-emerald-500 rounded-lg flex items-center justify-center overflow-hidden">
                            @if ($appLogo)
                                <img src="{{ asset('storage/' . $appLogo) }}" alt="Logo"
                                    class="w-full h-full object-cover">
                            @else
                                <i class="fas fa-leaf text-white"></i>
                            @endif
                        </div>
                        <span class="font-bold text-xl text-white">{{ $appName }}</span>
                    </div>
                    <p class="text-sm text-gray-400">Sistem manajemen panen kebun modern dan efisien untuk hasil yang
                        optimal.</p>
                </div>
                <div>
                    <h4 class="font-semibold text-white mb-4">Menu</h4>
                    <ul class="space-y-2 text-sm">
                        <li><a href="{{ route('home') }}" class="hover:text-emerald-400 transition-colors">Beranda</a>
                        </li>
                        <li><a href="{{ route('public.profil') }}"
                                class="hover:text-emerald-400 transition-colors">Profil</a></li>
                        <li><a href="{{ route('public.gallery') }}"
                                class="hover:text-emerald-400 transition-colors">Gallery</a></li>
                    </ul>
                </div>
                <div>
                    <h4 class="font-semibold text-white mb-4">Kontak</h4>
                    <ul class="space-y-2 text-sm">
                        <li><i class="fas fa-phone mr-2"></i> (021) 123-4567</li>
                        <li><i class="fas fa-envelope mr-2"></i> info@kebunsuci.com</li>
                        <li><i class="fas fa-map-marker-alt mr-2"></i> Jakarta, Indonesia</li>
                    </ul>
                </div>
                <div>
                    <h4 class="font-semibold text-white mb-4">Ikuti Kami</h4>
                    <div class="flex space-x-4">
                        <a href="#"
                            class="w-10 h-10 bg-gray-800 rounded-lg flex items-center justify-center hover:bg-emerald-600 transition-colors">
                            <i class="fab fa-facebook-f"></i>
                        </a>
                        <a href="#"
                            class="w-10 h-10 bg-gray-800 rounded-lg flex items-center justify-center hover:bg-emerald-600 transition-colors">
                            <i class="fab fa-instagram"></i>
                        </a>
                        <a href="#"
                            class="w-10 h-10 bg-gray-800 rounded-lg flex items-center justify-center hover:bg-emerald-600 transition-colors">
                            <i class="fab fa-twitter"></i>
                        </a>
                    </div>
                </div>
            </div>
            <div class="border-t border-gray-800 mt-8 pt-8 text-center text-sm">
                <p>&copy; {{ date('Y') }} {{ $appName }}. All rights reserved.</p>
            </div>
        </div>
    </footer>
@endsection
