@extends('layouts.dashboard')
@section('title', 'Pengaturan Aplikasi')
@section('page_title', 'Pengaturan Aplikasi')

@section('content')
<div class="max-w-4xl mx-auto">
    @if(session('success'))
    <div class="mb-6 p-4 bg-emerald-100 border border-emerald-400 text-emerald-700 rounded-lg">
        {{ session('success') }}
    </div>
    @endif

    <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm p-8">
        <form action="{{ route('settings.update') }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            
            <div class="space-y-6">
                <!-- App Name -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Nama Website</label>
                    <input type="text" name="app_name" value="{{ $settings['app_name'] ?? '' }}" required
                        class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-emerald-500 dark:bg-gray-700 text-gray-900 dark:text-white">
                </div>

                <!-- App Logo -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Logo Website</label>
                    <div class="flex items-center space-x-6">
                        <div class="w-20 h-20 bg-gray-100 dark:bg-gray-700 rounded-lg flex items-center justify-center overflow-hidden border border-gray-200 dark:border-gray-600">
                            @if(isset($settings['app_logo']) && $settings['app_logo'])
                                <img src="{{ asset('storage/' . $settings['app_logo']) }}" alt="Logo" class="w-full h-full object-contain">
                            @else
                                <i class="fas fa-leaf text-gray-400 text-2xl"></i>
                            @endif
                        </div>
                        <div class="flex-1">
                            <input type="file" name="app_logo" accept="image/*"
                                class="w-full text-sm text-gray-500 dark:text-gray-400 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-emerald-50 file:text-emerald-700 hover:file:bg-emerald-100">
                            <p class="mt-2 text-xs text-gray-500">PNG, JPG, JPEG up to 2MB</p>
                        </div>
                    </div>
                </div>

                <!-- App Theme -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Tema Default</label>
                    <div class="flex items-center space-x-4">
                        <label class="relative flex items-center cursor-pointer">
                            <input type="radio" name="app_theme" value="light" {{ ($settings['app_theme'] ?? 'light') == 'light' ? 'checked' : '' }} class="sr-only peer">
                            <div class="px-4 py-2 bg-gray-100 dark:bg-gray-700 rounded-lg peer-checked:bg-emerald-600 peer-checked:text-white transition-all">
                                <i class="fas fa-sun mr-2"></i> Light Mode
                            </div>
                        </label>
                        <label class="relative flex items-center cursor-pointer">
                            <input type="radio" name="app_theme" value="dark" {{ ($settings['app_theme'] ?? 'light') == 'dark' ? 'checked' : '' }} class="sr-only peer">
                            <div class="px-4 py-2 bg-gray-100 dark:bg-gray-700 rounded-lg peer-checked:bg-emerald-600 peer-checked:text-white transition-all">
                                <i class="fas fa-moon mr-2"></i> Dark Mode
                            </div>
                        </label>
                    </div>
                </div>

                <div class="pt-6 border-t border-gray-200 dark:border-gray-700 flex justify-end">
                    <button type="submit" class="px-6 py-2 bg-emerald-600 hover:bg-emerald-700 text-white rounded-lg font-medium transition-colors">
                        <i class="fas fa-save mr-2"></i> Simpan Perubahan
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection
