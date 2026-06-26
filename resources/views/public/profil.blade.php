@extends('layouts.app')
@php
    $appName = \App\Models\Setting::get('app_name', 'Kebun Suci Management');
    $appLogo = \App\Models\Setting::get('app_logo');
@endphp
@section('title', 'Profil - ' . $appName)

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
                    <a href="{{ route('public.profil') }}"
                        class="text-emerald-700 font-medium hover:text-emerald-500">Profil</a>
                    <a href="{{ route('public.gallery') }}" class="text-gray-600 hover:text-emerald-500">Gallery</a>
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
                <h1 class="text-4xl md:text-5xl font-bold mb-4">Profil Perusahaan</h1>
                <p class="text-emerald-100 text-lg">Mengenal lebih dekat dengan Sistem Manajemen Panen Kebun</p>
            </div>
        </div>
    </section>

    <section class="py-20 bg-gray-50 dark:bg-gray-900">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid md:grid-cols-2 gap-12 items-center mb-20">
                <div>
                    <div
                        class="inline-block bg-emerald-100 dark:bg-emerald-900/30 text-emerald-700 dark:text-emerald-400 px-4 py-2 rounded-full text-sm font-medium mb-4">
                        Tentang Kami
                    </div>
                    <h2 class="text-3xl md:text-4xl font-bold text-gray-800 dark:text-white mb-6">
                        Kami committed untuk Hasil Panen Terbaik
                    </h2>
                    <p class="text-gray-600 dark:text-gray-300 mb-6 leading-relaxed">
                        Sistem Manajemen Panen Kebun adalah platform terintegrasi yang dirancang untuk mengoptimalkan
                        seluruh proses pengelolaan data panen, mulai dari perencanaan estimasi, penugasan tenaga pemanen,
                        hingga pelaporan hasil kerja secara real-time.
                    </p>
                    <p class="text-gray-600 dark:text-gray-300 leading-relaxed">
                        Dengan pengalaman bertahun-tahun dalam industri perkebunan, kami memahami tantangan yang dihadapi
                        para petani dan pengelola kebun. Oleh karena itu, kami mengembangkan sistem ini untuk memberikan
                        solusi yang efisien, akurat, dan mudah digunakan.
                    </p>
                </div>
                <div class="relative">
                    <div
                        class="bg-gradient-to-br from-emerald-400 to-green-600 rounded-2xl h-80 flex items-center justify-center">
                        <i class="fas fa-seedling text-white text-8xl opacity-50"></i>
                    </div>
                    <div
                        class="absolute -bottom-6 -left-6 w-32 h-32 bg-amber-400 rounded-xl flex items-center justify-center">
                        <div class="text-center">
                            <p class="text-3xl font-bold text-white">10+</p>
                            <p class="text-xs text-white/80">Tahun<br>Pengalaman</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="grid md:grid-cols-3 gap-8 mb-20">
                <div class="bg-white dark:bg-gray-800 rounded-2xl p-8 shadow-lg text-center">
                    <div
                        class="w-16 h-16 bg-emerald-100 dark:bg-emerald-900/30 rounded-2xl mx-auto mb-6 flex items-center justify-center">
                        <i class="fas fa-bullseye text-emerald-600 text-2xl"></i>
                    </div>
                    <h3 class="text-xl font-bold text-gray-800 dark:text-white mb-3">Visi</h3>
                    <p class="text-gray-600 dark:text-gray-300">Menjadi perusahaan perkebunan modern yang menghasilkan
                        produk berkualitas tinggi dengan pengelolaan yang berkelanjutan dan ramah lingkungan.</p>
                </div>
                <div class="bg-white dark:bg-gray-800 rounded-2xl p-8 shadow-lg text-center">
                    <div
                        class="w-16 h-16 bg-emerald-100 dark:bg-emerald-900/30 rounded-2xl mx-auto mb-6 flex items-center justify-center">
                        <i class="fas fa-flag text-emerald-600 text-2xl"></i>
                    </div>
                    <h3 class="text-xl font-bold text-gray-800 dark:text-white mb-3">Misi</h3>
                    <p class="text-gray-600 dark:text-gray-300">Mengembangkan sistem pertanian terpadu yang meningkatkan
                        produktivitas dan kesejahteraan para petani serta pemangku kepentingan lainnya.</p>
                </div>
                <div class="bg-white dark:bg-gray-800 rounded-2xl p-8 shadow-lg text-center">
                    <div
                        class="w-16 h-16 bg-emerald-100 dark:bg-emerald-900/30 rounded-2xl mx-auto mb-6 flex items-center justify-center">
                        <i class="fas fa-handshake text-emerald-600 text-2xl"></i>
                    </div>
                    <h3 class="text-xl font-bold text-gray-800 dark:text-white mb-3">Nilai</h3>
                    <p class="text-gray-600 dark:text-gray-300">Integritas, Inovasi, Kolaborasi, dan Keberlanjutan menjadi
                        dasar dalam setiap operasional dan pengambilan keputusan kami.</p>
                </div>
            </div>

            <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-lg p-8">
                <h3 class="text-2xl font-bold text-gray-800 dark:text-white mb-8 text-center">Struktur Organisasi</h3>
                <div class="flex flex-col items-center space-y-8">
                    <div class="bg-emerald-100 dark:bg-emerald-900/30 px-8 py-4 rounded-xl text-center">
                        <p class="font-bold text-emerald-700 dark:text-emerald-400">Pimpinan</p>
                        <p class="text-sm text-gray-600 dark:text-gray-300">Penanggung Jawab Utama</p>
                    </div>
                    <div class="w-px h-8 bg-gray-300 dark:bg-gray-600"></div>
                    <div class="flex flex-wrap justify-center gap-4">
                        <div class="bg-blue-100 dark:bg-blue-900/30 px-6 py-3 rounded-xl text-center">
                            <p class="font-bold text-blue-700 dark:text-blue-400">Admin</p>
                            <p class="text-xs text-gray-600 dark:text-gray-300">Pengelola Sistem</p>
                        </div>
                        <div class="bg-purple-100 dark:bg-purple-900/30 px-6 py-3 rounded-xl text-center">
                            <p class="font-bold text-purple-700 dark:text-purple-400">Karyawan</p>
                            <p class="text-xs text-gray-600 dark:text-gray-300">Staff Operasional</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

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
