@extends('layouts.app')
@php
    $appName = \App\Models\Setting::get('app_name', 'Kebun Suci Management');
    $appLogo = \App\Models\Setting::get('app_logo');
@endphp
@section('title', 'Login - ' . $appName)

@section('content')
    <div
        class="min-h-screen flex items-center justify-center bg-gradient-to-br from-emerald-500 to-green-700 py-12 px-4 sm:px-6 lg:px-8">
        <div class="max-w-md w-full">
            <div class="text-center mb-8">
                <div
                    class="w-20 h-20 bg-white rounded-2xl mx-auto flex items-center justify-center shadow-xl mb-4 overflow-hidden">
                    @if ($appLogo)
                        <img src="{{ asset('storage/' . $appLogo) }}" alt="Logo" class="w-full h-full object-contain">
                    @else
                        <i class="fas fa-leaf text-emerald-600 text-4xl"></i>
                    @endif
                </div>
                <h1 class="text-3xl font-bold text-white">{{ $appName }}</h1>
                <p class="text-emerald-100 mt-2">Silakan masuk untuk melanjutkan</p>
            </div>

            <div class="bg-white rounded-2xl shadow-2xl p-8">
                @if ($errors->any())
                    <div class="mb-4 p-4 bg-red-50 border border-red-200 rounded-lg">
                        <div class="flex items-center">
                            <i class="fas fa-exclamation-circle text-red-500 mr-2"></i>
                            <span class="text-red-700 text-sm">{{ $errors->first() }}</span>
                        </div>
                    </div>
                @endif

                <form action="{{ route('login') }}" method="POST">
                    @csrf
                    <div class="space-y-5">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Email</label>
                            <div class="relative">
                                <span class="absolute inset-y-0 left-0 pl-3 flex items-center">
                                    <i class="fas fa-envelope text-gray-400"></i>
                                </span>
                                <input type="email" name="email" value="{{ old('email') }}" required
                                    class="w-full pl-10 pr-4 py-3 border text-gray-900  border-gray-300 rounded-xl focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 transition-colors"
                                    placeholder="admin@kebun.com">
                            </div>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Password</label>
                            <div class="relative">
                                <span class="absolute inset-y-0 left-0 pl-3 flex items-center">
                                    <i class="fas fa-lock text-gray-400"></i>
                                </span>
                                <input type="password" name="password" required
                                    class="w-full pl-10 pr-4 py-3 border text-gray-900  border-gray-300 rounded-xl focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 transition-colors"
                                    placeholder="••••••••">
                            </div>
                        </div>

                        <button type="submit"
                            class="w-full bg-emerald-600 hover:bg-emerald-700 text-white font-semibold py-3 px-4 rounded-xl transition-colors shadow-lg hover:shadow-xl">
                            Masuk
                        </button>
                    </div>
                </form>
            </div>

            <p class="text-center text-emerald-100 mt-6 text-sm">
                &copy; {{ date('Y') }} Sistem Manajemen Panen Kebun
            </p>
        </div>
    </div>
@endsection
