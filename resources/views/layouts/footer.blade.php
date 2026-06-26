@php
    $appName = \App\Models\Setting::get('app_name', 'Kebun Suci Management');
@endphp
<footer class="bg-white dark:bg-gray-800 border-t border-gray-200 dark:border-gray-700 py-4 px-6 mt-auto">
    <div class="flex flex-col md:flex-row items-center justify-between">
        <p class="text-sm text-gray-500 dark:text-gray-400">
            &copy; {{ date('Y') }} {{ $appName }}. All rights reserved.
        </p>
        <div class="flex items-center space-x-4 mt-2 md:mt-0">
            <a href="{{ route('home') }}" class="text-sm text-emerald-600 dark:text-emerald-400 hover:underline">Home</a>
            <a href="{{ route('public.profil') }}"
                class="text-sm text-emerald-600 dark:text-emerald-400 hover:underline">Profil</a>
            <a href="{{ route('public.gallery') }}"
                class="text-sm text-emerald-600 dark:text-emerald-400 hover:underline">Gallery</a>
        </div>
    </div>
</footer>
