@php
    $appName = \App\Models\Setting::get('app_name', 'Kebun Suci Management');
    $appTheme = \App\Models\Setting::get('app_theme', 'light');
@endphp
<!DOCTYPE html>
<html lang="id" class="{{ $appTheme }}">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard') - {{ $appName }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <!-- SweetAlert2 CDN -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    colors: {
                        primary: '#059669',
                        secondary: '#10B981',
                    }
                }
            }
        }
    </script>
    @stack('styles')
</head>

<body class="bg-gray-50 dark:bg-gray-900 text-gray-900 dark:text-gray-100" x-data="{
    sidebarOpen: window.innerWidth > 1024,
    toggleTheme() {
        fetch('{{ route('settings.toggle-theme') }}', {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Content-Type': 'application/json'
                }
            })
            .then(res => res.json())
            .then(data => {
                if (data.theme === 'dark') {
                    document.documentElement.classList.add('dark');
                } else {
                    document.documentElement.classList.remove('dark');
                }
            });
    }
}">
    <div class="min-h-screen flex">
        @auth
            @include('layouts.sidebar')
            <!-- Backdrop for mobile -->
            <div x-show="sidebarOpen" x-transition:enter="transition ease-out duration-300"
                x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
                x-transition:leave="transition ease-in duration-200" x-transition:leave-start="opacity-100"
                x-transition:leave-end="opacity-0" @click="sidebarOpen = false"
                class="fixed inset-0 bg-black bg-opacity-50 z-30 lg:hidden">
            </div>
        @endauth

        <div class="flex-1 flex flex-col min-w-0 transition-all duration-300"
            :class="{ 'lg:ml-64': sidebarOpen, 'lg:ml-0': !sidebarOpen }">
            @auth
                @include('layouts.navbar')
            @endauth

            <main class="flex-1 p-4 md:p-6 overflow-x-hidden">
                @yield('content')
            </main>
        </div>
    </div>

    @include('layouts.footer')
    @stack('scripts')

    <!-- SweetAlert2 Global Script -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // 1. Handle Flash Session Success/Error
            @if (session('success'))
                Swal.fire({
                    icon: 'success',
                    title: 'Berhasil!',
                    text: "{{ session('success') }}",
                    timer: 3000,
                    showConfirmButton: false,
                    customClass: {
                        popup: 'rounded-2xl shadow-xl border border-gray-100 p-6 dark:bg-gray-800 dark:border-gray-700',
                        title: 'text-xl font-bold text-gray-800 dark:text-white pt-2',
                        htmlContainer: 'text-gray-500 dark:text-gray-400 text-sm mt-2',
                        icon: 'text-emerald-600'
                    }
                });
            @endif

            @if (session('error'))
                Swal.fire({
                    icon: 'error',
                    title: 'Gagal!',
                    text: "{{ session('error') }}",
                    timer: 3000,
                    showConfirmButton: false,
                    customClass: {
                        popup: 'rounded-2xl shadow-xl border border-gray-100 p-6 dark:bg-gray-800 dark:border-gray-700',
                        title: 'text-xl font-bold text-gray-800 dark:text-white pt-2',
                        htmlContainer: 'text-gray-500 dark:text-gray-400 text-sm mt-2',
                        icon: 'text-red-600'
                    }
                });
            @endif

            // 2. Handle Global Delete Form
            const deleteForms = document.querySelectorAll('.form-delete');
            deleteForms.forEach(form => {
                form.addEventListener('submit', function(e) {
                    e.preventDefault();

                    const swalWithTailwind = Swal.mixin({
                        customClass: {
                            popup: 'rounded-2xl shadow-xl border border-gray-100 p-6 dark:bg-gray-800 dark:border-gray-700',
                            title: 'text-xl font-bold text-gray-800 dark:text-white pt-2',
                            htmlContainer: 'text-gray-500 dark:text-gray-400 text-sm mt-2',
                            // MENGGUNAKAN mx-1.5 AGAR KEDUA TOMBOL MEMILIKI JARAK AMAN DI TENGAH
                            confirmButton: 'bg-red-600 hover:bg-red-700 text-white font-medium px-5 py-2.5 rounded-lg mx-1.5 focus:ring-4 focus:ring-red-300 transition-all',
                            cancelButton: 'bg-white hover:bg-gray-100 text-gray-700 border border-gray-300 font-medium px-5 py-2.5 rounded-lg mx-1.5 focus:ring-4 focus:ring-gray-200 transition-all dark:bg-gray-700 dark:hover:bg-gray-600 dark:text-gray-300 dark:border-gray-600'
                        },
                        buttonsStyling: false
                    });

                    swalWithTailwind.fire({
                        title: 'Apakah Anda yakin?',
                        text: "Data yang dihapus tidak dapat dikembalikan!",
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonText: 'Ya, Hapus!',
                        cancelButtonText: 'Batal',
                        reverseButtons: true
                    }).then((result) => {
                        if (result.isConfirmed) {
                            form.submit();
                        }
                    });
                });
            });
        });
    </script>

</body>

</html>
