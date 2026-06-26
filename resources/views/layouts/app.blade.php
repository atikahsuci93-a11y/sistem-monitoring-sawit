@php
    $appName = \App\Models\Setting::get('app_name', 'Kebun Suci Management');
@endphp
<!DOCTYPE html>
<html lang="id" class="dark">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', $appName)</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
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

<body class="bg-gray-50 dark:bg-gray-900 text-gray-900 dark:text-gray-100">
    @yield('content')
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
