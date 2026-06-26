@php
    $appName = \App\Models\Setting::get('app_name', 'Kebun Suci Management');
    $appLogo = \App\Models\Setting::get('app_logo');
@endphp
<aside class="w-64 bg-white dark:bg-gray-800 shadow-xl fixed h-full z-40 transition-all duration-300 transform"
    :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'">
    <div class="p-6 flex items-center justify-between">
        <div class="flex items-center space-x-3">
            <div
                class="w-10 h-10 bg-gradient-to-br from-emerald-500 to-green-600 rounded-lg flex items-center justify-center overflow-hidden">
                @if ($appLogo)
                    <img src="{{ asset('storage/' . $appLogo) }}" alt="Logo" class="w-full h-full object-cover">
                @else
                    <i class="fas fa-leaf text-white text-lg"></i>
                @endif
            </div>
            <div>
                <h1 class="font-bold text-lg text-emerald-700 dark:text-emerald-400 leading-tight">{{ $appName }}
                </h1>
            </div>
        </div>
        <!-- Close button for mobile -->
        <button @click="sidebarOpen = false"
            class="lg:hidden text-gray-500 hover:text-gray-700 dark:text-gray-400 dark:hover:text-white">
            <i class="fas fa-times text-xl"></i>
        </button>
    </div>

    <div class="flex flex-col h-[calc(100%-88px)]">
        <nav class="flex-1 mt-4 px-4 overflow-y-auto custom-scrollbar">
            <div class="mb-4">
                <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider px-3 mb-2">Main Menu</p>
                <a href="{{ route('dashboard') }}"
                    class="flex items-center space-x-3 px-4 py-3 rounded-lg {{ request()->routeIs('dashboard') ? 'bg-emerald-50 dark:bg-emerald-900/30 text-emerald-700 dark:text-emerald-400 font-semibold' : 'text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700' }}">
                    <i class="fas fa-home w-5"></i>
                    <span>Dashboard</span>
                </a>
            </div>

            @if (!in_array(auth()->user()->role, ['Driver', 'Staff_Gudang']))
                <div class="mb-4">
                    <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider px-3 mb-2">Panen</p>
                    <a href="{{ route('panen.index') }}"
                        class="flex items-center space-x-3 px-4 py-3 rounded-lg {{ request()->routeIs('panen.*') ? 'bg-emerald-50 dark:bg-emerald-900/30 text-emerald-700 dark:text-emerald-400 font-semibold' : 'text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700' }}">
                        <i class="fas fa-seedling w-5"></i>
                        <span>Data Panen</span>
                    </a>
                    @if (auth()->user()->role === 'Admin')
                        <a href="{{ route('tenaga_pemanen.index') }}"
                            class="flex items-center space-x-3 px-4 py-3 rounded-lg {{ request()->routeIs('tenaga_pemanen.*') ? 'bg-emerald-50 dark:bg-emerald-900/30 text-emerald-700 dark:text-emerald-400 font-semibold' : 'text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700' }}">
                            <i class="fas fa-users w-5"></i>
                            <span>Tenaga Pemanen</span>
                        </a>
                    @endif
                    @if (in_array(auth()->user()->role, ['Admin', 'Pimpinan']))
                        <a href="{{ route('tracking') }}"
                            class="flex items-center space-x-3 px-4 py-3 rounded-lg {{ request()->routeIs('tracking') ? 'bg-emerald-50 dark:bg-emerald-900/30 text-emerald-700 dark:text-emerald-400 font-semibold' : 'text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700' }}">
                            <i class="fas fa-search w-5"></i>
                            <span>Tracking Pemanen</span>
                        </a>
                    @endif
                    @if (auth()->user()->role === 'Admin')
                        <a href="{{ route('lokasi_kebun.index') }}"
                            class="flex items-center space-x-3 px-4 py-3 rounded-lg {{ request()->routeIs('lokasi_kebun.*') ? 'bg-emerald-50 dark:bg-emerald-900/30 text-emerald-700 dark:text-emerald-400 font-semibold' : 'text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700' }}">
                            <i class="fas fa-map-marker-alt w-5"></i>
                            <span>Lokasi Kebun</span>
                        </a>
                    @endif
                    @if (auth()->user()->role === 'Admin')
                        <a href="{{ route('gallery.index') }}"
                            class="flex items-center space-x-3 px-4 py-3 rounded-lg {{ request()->routeIs('gallery.*') ? 'bg-emerald-50 dark:bg-emerald-900/30 text-emerald-700 dark:text-emerald-400 font-semibold' : 'text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700' }}">
                            <i class="fas fa-images w-5"></i>
                            <span>Gallery</span>
                        </a>
                    @endif
                </div>
            @endif

            <div class="mb-4">
                <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider px-3 mb-2">Logistik</p>
                <a href="{{ route('penugasan-logistik.index') }}"
                    class="flex items-center space-x-3 px-4 py-3 rounded-lg {{ request()->routeIs('penugasan-logistik.*') ? 'bg-emerald-50 dark:bg-emerald-900/30 text-emerald-700 dark:text-emerald-400 font-semibold' : 'text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700' }}">
                    <i class="fas fa-clipboard-check w-5"></i>
                    <span>Penugasan Logistik</span>
                </a>
            </div>

            @if (in_array(auth()->user()->role, ['Admin', 'Pimpinan']))
                <div class="mb-4">
                    <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider px-3 mb-2">Pengajuan</p>
                    <a href="{{ route('pengajuan.index') }}"
                        class="flex items-center space-x-3 px-4 py-3 rounded-lg {{ request()->routeIs('pengajuan.*') ? 'bg-emerald-50 dark:bg-emerald-900/30 text-emerald-700 dark:text-emerald-400 font-semibold' : 'text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700' }}">
                        <i class="fas fa-clipboard-list w-5"></i>
                        <span>Data Pengajuan</span>
                    </a>
                </div>
            @endif

            <!-- Blok Khusus Menu Admin Utama -->
            @if (auth()->user()->role === 'Admin')
                <div class="mb-4">
                    <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider px-3 mb-2">Master Data</p>
                    <a href="{{ route('transportasi.index') }}"
                        class="flex items-center space-x-3 px-4 py-3 rounded-lg {{ request()->routeIs('transportasi.*') ? 'bg-emerald-50 dark:bg-emerald-900/30 text-emerald-700 dark:text-emerald-400 font-semibold' : 'text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700' }}">
                        <i class="fas fa-truck w-5"></i> <span>Transportasi</span>
                    </a>
                    <a href="{{ route('karyawan.index') }}"
                        class="flex items-center space-x-3 px-4 py-3 rounded-lg {{ request()->routeIs('karyawan.*') ? 'bg-emerald-50 dark:bg-emerald-900/30 text-emerald-700 dark:text-emerald-400 font-semibold' : 'text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700' }}">
                        <i class="fas fa-user-tie w-5"></i> <span>Manajemen Pengguna</span>
                    </a>
                    <a href="{{ route('settings.index') }}"
                        class="flex items-center space-x-3 px-4 py-3 rounded-lg {{ request()->routeIs('settings.*') ? 'bg-emerald-50 dark:bg-emerald-900/30 text-emerald-700 dark:text-emerald-400 font-semibold' : 'text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700' }}">
                        <i class="fas fa-cog w-5"></i> <span>Pengaturan</span>
                    </a>
                </div>
            @endif

            <!-- Blok Menu Akses Gabungan Admin & Karyawan -->
            @if (in_array(auth()->user()->role, ['Admin', 'Karyawan']))
                <div class="mb-4">
                    <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider px-3 mb-2">Apresiasi Kerja
                    </p>
                    <a href="{{ route('reward.index') }}"
                        class="flex items-center space-x-3 px-4 py-3 rounded-lg {{ request()->routeIs('reward.*') ? 'bg-emerald-50 dark:bg-emerald-900/30 text-emerald-700 dark:text-emerald-400 font-semibold' : 'text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700' }}">
                        <i class="fas fa-gift w-5"></i>
                        <span>{{ auth()->user()->role === 'Admin' ? 'Manajemen Reward' : 'Cek Reward Saya' }}</span>
                    </a>
                </div>
            @endif


            @if (in_array(auth()->user()->role, ['Admin', 'Pimpinan']))
                <div class="mb-4">
                    <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider px-3 mb-2">Laporan</p>
                    <a href="{{ route('reports.panen') }}"
                        class="flex items-center space-x-3 px-4 py-3 rounded-lg {{ request()->routeIs('reports.*') ? 'bg-emerald-50 dark:bg-emerald-900/30 text-emerald-700 dark:text-emerald-400 font-semibold' : 'text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700' }}">
                        <i class="fas fa-chart-bar w-5"></i>
                        <span>Laporan Panen</span>
                    </a>
                </div>
            @endif
        </nav>

        <!-- Bagian Form Logout di Sidebar Anda -->
        <div class="p-4 border-t border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-800">
            <!-- TAMBAHKAN ID PADA FORM -->
            <form action="{{ route('logout') }}" method="POST" id="form-logout">
                @csrf
                <!-- UBAH TYPE MENJADI BUTTON DAN TAMBAHKAN CLASS btn-logout -->
                <button type="button"
                    class="btn-logout w-full flex items-center justify-center space-x-3 px-4 py-3 bg-red-50 dark:bg-red-900/30 text-red-600 dark:text-red-400 rounded-lg hover:bg-red-100 dark:hover:bg-red-900/50 transition-colors font-medium">
                    <i class="fas fa-sign-out-alt"></i>
                    <span>Logout</span>
                </button>
            </form>
        </div>

    </div>
</aside>

<style>
    .custom-scrollbar::-webkit-scrollbar {
        width: 4px;
    }

    .custom-scrollbar::-webkit-scrollbar-track {
        background: transparent;
    }

    .custom-scrollbar::-webkit-scrollbar-thumb {
        background: #e2e8f0;
        border-radius: 10px;
    }

    .dark .custom-scrollbar::-webkit-scrollbar-thumb {
        background: #4b5563;
    }
</style>

<script>
    document.addEventListener('DOMContentLoaded', function() {

        // ... (Script Flash Session Success/Error Anda yang kemarin tetap biarkan di sini) ...

        // ... (Script Global Delete Form Anda yang kemarin tetap biarkan di sini) ...


        // 3. LOGIKA TAMBAHAN: Handle Konfirmasi Logout Global
        const logoutBtn = document.querySelector('.btn-logout');
        if (logoutBtn) {
            logoutBtn.addEventListener('click', function(e) {
                e.preventDefault();

                const swalWithTailwind = Swal.mixin({
                    customClass: {
                        popup: 'rounded-2xl shadow-xl border border-gray-100 p-6 dark:bg-gray-800 dark:border-gray-700',
                        title: 'text-xl font-bold text-gray-800 dark:text-white pt-2',
                        htmlContainer: 'text-gray-500 dark:text-gray-400 text-sm mt-2',
                        // Tombol konfirmasi logout menggunakan warna emerald/hijau yang aman dan tidak menempel
                        confirmButton: 'bg-emerald-600 hover:bg-emerald-700 text-white font-medium px-5 py-2.5 rounded-lg mx-1.5 focus:ring-4 focus:ring-emerald-300 transition-all',
                        cancelButton: 'bg-white hover:bg-gray-100 text-gray-700 border border-gray-300 font-medium px-5 py-2.5 rounded-lg mx-1.5 focus:ring-4 focus:ring-gray-200 transition-all dark:bg-gray-700 dark:hover:bg-gray-600 dark:text-gray-300 dark:border-gray-600'
                    },
                    buttonsStyling: false
                });

                swalWithTailwind.fire({
                    title: 'Ingin keluar aplikasi?',
                    text: "Anda harus memasukkan email dan password kembali untuk login.",
                    icon: 'question', // Menggunakan ikon tanya (question) agar lebih sesuai untuk logout
                    showCancelButton: true,
                    confirmButtonText: 'Ya, Keluar',
                    cancelButtonText: 'Batal',
                    reverseButtons: true
                }).then((result) => {
                    if (result.isConfirmed) {
                        // Eksekusi form logout jika user memilih keluar
                        document.getElementById('form-logout').submit();
                    }
                });
            });
        }
    });
</script>
