@extends('layouts.dashboard')
@section('title', 'Dashboard')
@section('page_title', 'Dashboard')

@section('content')
    @php
        $user = auth()->user();
    @endphp

    @if ($user->role === 'Driver' && isset($driverStats))
        <!-- TAMPILAN KHUSUS DRIVER -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
            <!-- Kartu 1: Tugas Hari Ini -->
            <div class="bg-gradient-to-br from-blue-500 to-indigo-600 rounded-xl p-6 text-white shadow-lg">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-blue-100 text-sm font-medium">Tugas Hari Ini</p>
                        <p class="text-lg font-bold mt-1">
                            @if ($driverStats['penugasan_hari_ini'])
                                Kebun:
                                {{ $driverStats['penugasan_hari_ini']->lokasiKebun->nama_kebun ?? 'Tidak ditentukan' }}
                            @else
                                Tidak ada tugas
                            @endif
                        </p>
                        @if ($driverStats['penugasan_hari_ini'] && $driverStats['penugasan_hari_ini']->transportasi)
                            <p class="text-sm text-blue-100 mt-1">
                                Kendaraan: {{ $driverStats['penugasan_hari_ini']->transportasi->jenis_kendaraan }} -
                                {{ $driverStats['penugasan_hari_ini']->transportasi->plat_nomor }}
                            </p>
                        @endif
                    </div>
                    <div class="w-14 h-14 bg-white/20 rounded-xl flex items-center justify-center">
                        <i class="fas fa-truck text-2xl"></i>
                    </div>
                </div>
            </div>

            <!-- Kartu 2: Status Perjalanan -->
            <div class="bg-gradient-to-br from-amber-500 to-orange-600 rounded-xl p-6 text-white shadow-lg">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-amber-100 text-sm font-medium">Status Perjalanan</p>
                        <p class="text-lg font-bold mt-1">
                            @if ($driverStats['penugasan_hari_ini'])
                                {{ $driverStats['penugasan_hari_ini']->status }}
                            @else
                                -
                            @endif
                        </p>
                    </div>
                    <div class="w-14 h-14 bg-white/20 rounded-xl flex items-center justify-center">
                        <i class="fas fa-clock text-2xl"></i>
                    </div>
                </div>
            </div>

            <!-- Kartu 3: Total Rit Angkutan -->
            <div class="bg-gradient-to-br from-emerald-500 to-green-600 rounded-xl p-6 text-white shadow-lg">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-emerald-100 text-sm font-medium">Total Rit Selesai</p>
                        <p class="text-3xl font-bold mt-1">{{ $driverStats['total_rit_selesai'] }}</p>
                    </div>
                    <div class="w-14 h-14 bg-white/20 rounded-xl flex items-center justify-center">
                        <i class="fas fa-check-circle text-2xl"></i>
                    </div>
                </div>
            </div>
        </div>

        <!-- Tombol Shortcut -->
        @if ($driverStats['penugasan_hari_ini'])
            <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm p-6">
                <a href="{{ route('penugasan-logistik.show', $driverStats['penugasan_hari_ini']->id) }}"
                    class="block w-full text-center bg-emerald-600 hover:bg-emerald-700 text-white px-6 py-4 rounded-lg font-medium transition-colors text-lg">
                    <i class="fas fa-camera mr-2"></i>Mulai Tugas & Upload Foto Bukti
                </a>
            </div>
        @else
            <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm p-12 text-center">
                <div class="text-gray-400 mb-4">
                    <i class="fas fa-clipboard-list text-5xl"></i>
                </div>
                <h3 class="text-xl font-semibold text-gray-800 dark:text-white mb-2">Tidak ada penugasan aktif hari ini</h3>
                <p class="text-gray-500 dark:text-gray-400">Silakan hubungi admin jika ada pertanyaan.</p>
            </div>
        @endif
    @elseif ($user->role === 'Staff_Gudang' && isset($staffGudangStats))
        <!-- TAMPILAN KHUSUS STAFF GUDANG -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
            <!-- Kartu 1: Penempatan Blok -->
            <div class="bg-gradient-to-br from-teal-500 to-cyan-600 rounded-xl p-6 text-white shadow-lg">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-teal-100 text-sm font-medium">Penempatan Gudang</p>
                        <p class="text-lg font-bold mt-1">
                            @if ($staffGudangStats['penugasan_hari_ini'])
                                {{ $staffGudangStats['penugasan_hari_ini']->lokasiKebun->nama_kebun ?? 'Tidak ditentukan' }}
                            @else
                                Tidak ada penugasan
                            @endif
                        </p>
                    </div>
                    <div class="w-14 h-14 bg-white/20 rounded-xl flex items-center justify-center">
                        <i class="fas fa-warehouse text-2xl"></i>
                    </div>
                </div>
            </div>

            <!-- Kartu 2: Status Kerja -->
            <div class="bg-gradient-to-br from-purple-500 to-violet-600 rounded-xl p-6 text-white shadow-lg">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-purple-100 text-sm font-medium">Status Kerja</p>
                        <p class="text-lg font-bold mt-1">
                            @if ($staffGudangStats['penugasan_hari_ini'])
                                {{ $staffGudangStats['penugasan_hari_ini']->status }}
                            @else
                                -
                            @endif
                        </p>
                    </div>
                    <div class="w-14 h-14 bg-white/20 rounded-xl flex items-center justify-center">
                        <i class="fas fa-tasks text-2xl"></i>
                    </div>
                </div>
            </div>
        </div>

        <!-- Tombol Shortcut -->
        @if ($staffGudangStats['penugasan_hari_ini'])
            <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm p-6">
                <a href="{{ route('penugasan-logistik.show', $staffGudangStats['penugasan_hari_ini']->id) }}"
                    class="block w-full text-center bg-emerald-600 hover:bg-emerald-700 text-white px-6 py-4 rounded-lg font-medium transition-colors text-lg">
                    <i class="fas fa-box mr-2"></i>Kelola Stok Gudang & Upload Foto Packing
                </a>
            </div>
        @else
            <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm p-12 text-center">
                <div class="text-gray-400 mb-4">
                    <i class="fas fa-clipboard-list text-5xl"></i>
                </div>
                <h3 class="text-xl font-semibold text-gray-800 dark:text-white mb-2">Tidak ada penugasan aktif hari ini</h3>
                <p class="text-gray-500 dark:text-gray-400">Silakan hubungi admin jika ada pertanyaan.</p>
            </div>
        @endif
    @else
        <!-- TAMPILAN DEFAULT (ADMIN, PIMPINAN, KARYAWAN) -->
        <!-- CONTAINER RINGKASAN METRIK ATAS -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
            @if ($user->role === 'Admin' || $user->role === 'Pimpinan')
                <!-- TAMPILAN MANAGEMENT GLOBAL (Hanya Admin & Pimpinan yang bisa melihat total keseluruhan) -->
                <div class="bg-gradient-to-br from-emerald-500 to-green-600 rounded-xl p-6 text-white shadow-lg">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-emerald-100 text-sm font-medium">Total Kebun</p>
                            <p class="text-3xl font-bold mt-1">{{ $stats['total_kebun'] }}</p>
                        </div>
                        <div class="w-14 h-14 bg-white/20 rounded-xl flex items-center justify-center">
                            <i class="fas fa-map-marker-alt text-2xl"></i>
                        </div>
                    </div>
                </div>

                <div class="bg-gradient-to-br from-blue-500 to-indigo-600 rounded-xl p-6 text-white shadow-lg">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-blue-100 text-sm font-medium">Total Panen Kebun</p>
                            <p class="text-3xl font-bold mt-1">{{ $stats['total_panen'] }}</p>
                        </div>
                        <div class="w-14 h-14 bg-white/20 rounded-xl flex items-center justify-center">
                            <i class="fas fa-seedling text-2xl"></i>
                        </div>
                    </div>
                </div>

                <div class="bg-gradient-to-br from-amber-500 to-orange-600 rounded-xl p-6 text-white shadow-lg">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-amber-100 text-sm font-medium">Total Pemanen</p>
                            <p class="text-3xl font-bold mt-1">{{ $stats['total_pemanen'] }}</p>
                        </div>
                        <div class="w-14 h-14 bg-white/20 rounded-xl flex items-center justify-center">
                            <i class="fas fa-users text-2xl"></i>
                        </div>
                    </div>
                </div>

                <div class="bg-gradient-to-br from-purple-500 to-violet-600 rounded-xl p-6 text-white shadow-lg">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-purple-100 text-sm font-medium">Total Rewards</p>
                            <p class="text-3xl font-bold mt-1">{{ $stats['total_rewards'] }}</p>
                        </div>
                        <div class="w-14 h-14 bg-white/20 rounded-xl flex items-center justify-center">
                            <i class="fas fa-gift text-2xl"></i>
                        </div>
                    </div>
                </div>
            @elseif ($user->role === 'Karyawan')
                <!-- TAMPILAN PERSONAL KHUSUS KARYAWAN / PETUGAS (Data disembunyikan & diganti dengan hak milik pribadi) -->
                <div
                    class="bg-gradient-to-br from-emerald-500 to-green-600 rounded-xl p-6 text-white shadow-lg md:col-span-2 lg:col-span-2">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-emerald-100 text-sm font-medium">Total Hasil Panen Saya</p>
                            <p class="text-3xl font-bold mt-1">
                                {{ number_format($user->karyawan?->tenagaPemanen?->panens()->where('status', 'Selesai')->sum('jumlah') ?? 0, 2) }}
                                Kg
                            </p>
                        </div>
                        <div class="w-14 h-14 bg-white/20 rounded-xl flex items-center justify-center">
                            <i class="fas fa-weight text-2xl"></i>
                        </div>
                    </div>
                </div>

                <div
                    class="bg-gradient-to-br from-purple-500 to-violet-600 rounded-xl p-6 text-white shadow-lg md:col-span-2 lg:col-span-2">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-purple-100 text-sm font-medium">Kupon Reward Aktif Saya</p>
                            <p class="text-3xl font-bold mt-1">
                                {{ $user->karyawan?->tenagaPemanen?->rewards()->where('status', 'Aktif')->count() ?? 0 }}
                                Kupon
                            </p>
                        </div>
                        <div class="w-14 h-14 bg-white/20 rounded-xl flex items-center justify-center">
                            <i class="fas fa-gift text-2xl"></i>
                        </div>
                    </div>
                </div>
            @endif
        </div>

        <!-- GRAFIK DAN DATA TOP PEMANEN HANYA UNTUK MANAGEMENT (ADMIN & PIMPINAN) -->
        @if ($user->role === 'Admin' || $user->role === 'Pimpinan')
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
                <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm p-6">
                    <h3 class="text-lg font-semibold text-gray-800 dark:text-white mb-4">Grafik Panen {{ date('Y') }}
                    </h3>
                    <canvas id="panenChart" height="200"></canvas>
                </div>

                <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm p-6">
                    <h3 class="text-lg font-semibold text-gray-800 dark:text-white mb-4">Top Pemanen</h3>
                    <div class="space-y-4">
                        @forelse($topPemanens as $index => $pemanen)
                            <div class="flex items-center justify-between p-3 bg-gray-50 dark:bg-gray-700 rounded-lg">
                                <div class="flex items-center space-x-3">
                                    <div
                                        class="w-8 h-8 bg-emerald-500 rounded-full flex items-center justify-center text-white text-sm font-bold">
                                        {{ $index + 1 }}
                                    </div>
                                    <div>
                                        <p class="font-medium text-gray-800 dark:text-white">{{ $pemanen->nama }}</p>
                                        <p class="text-xs text-gray-500 dark:text-gray-400">
                                            {{ number_format($pemanen->panens_count ?? 0, 0) }} kali panen
                                        </p>
                                    </div>
                                </div>
                                <div class="text-right">
                                    <p class="font-semibold text-emerald-600 dark:text-emerald-400">
                                        {{ number_format($pemanen->total_panen ?? 0, 0) }} Kg
                                    </p>
                                </div>
                            </div>
                        @empty
                            <p class="text-gray-500 dark:text-gray-400 text-center py-4">Belum ada data pemanen</p>
                        @endforelse
                    </div>
                </div>
            </div>
        @endif

        <!-- TABEL RECENT PANEN (BISA DILIHAT SEMUA ROLE KECUALI DRIVER & STAFF GUDANG) -->
        @if ($recentPanens->count() > 0)
            <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm p-6">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-lg font-semibold text-gray-800 dark:text-white">Panen Terbaru</h3>
                    @if ($user->role !== 'Driver' && $user->role !== 'Staff_Gudang')
                        <a href="{{ route('panen.index') }}"
                            class="text-emerald-600 dark:text-emerald-400 hover:underline text-sm">Lihat Semua</a>
                    @endif
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-left">
                        <thead class="bg-gray-50 dark:bg-gray-700">
                            <tr>
                                <th class="px-4 py-3 text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">
                                    Tanggal</th>
                                <th class="px-4 py-3 text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">Kebun
                                </th>
                                <th class="px-4 py-3 text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">
                                    Pemanen</th>
                                <th class="px-4 py-3 text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">Jumlah
                                </th>
                                <th class="px-4 py-3 text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">Status
                                </th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                            @foreach ($recentPanens as $panen)
                                <tr class="hover:bg-gray-50 dark:hover:bg-gray-700">
                                    <td class="px-4 py-3 text-sm text-gray-800 dark:text-gray-200">
                                        {{ $panen->tanggal_panen->format('d M Y') }}
                                    </td>
                                    <td class="px-4 py-3 text-sm text-gray-800 dark:text-gray-200">
                                        {{ $panen->lokasiKebun->nama_kebun ?? '-' }}
                                    </td>
                                    <td class="px-4 py-3 text-sm text-gray-800 dark:text-gray-200">
                                        {{ $panen->tenagaPemanen->karyawan->nama ?? '-' }}
                                    </td>
                                    <td class="px-4 py-3 text-sm text-gray-800 dark:text-gray-200">
                                        {{ number_format($panen->jumlah, 2) }} {{ $panen->satuan }}
                                    </td>
                                    <td class="px-4 py-3">
                                        <span
                                            class="px-2 py-1 text-xs font-medium rounded-full @if ($panen->status == 'Selesai') bg-green-100 text-green-800 dark:bg-green-900/30 dark:text-green-400 @elseif($panen->status == 'Proses') bg-yellow-100 text-yellow-800 dark:bg-yellow-900/30 dark:text-yellow-400 @else bg-red-100 text-red-800 dark:bg-red-900/30 dark:text-red-400 @endif">
                                            {{ $panen->status }}
                                        </span>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        @endif
    @endif
@endsection

@if ($user->role === 'Admin' || $user->role === 'Pimpinan')
    @push('scripts')
        <script>
            const canvas = document.getElementById('panenChart');
            const chartData = @json($chartData ?? []);
            if (canvas) {
                const ctx = canvas.getContext('2d');
                const labels = [];
                const data = [];
                const months = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];

                for (let i = 1; i <= 12; i++) {
                    labels.push(months[i - 1]);
                    const found = chartData.find(d => d.bulan == i);
                    data.push(found ? parseFloat(found.total) : 0);
                }

                new Chart(ctx, {
                    type: 'bar',
                    data: {
                        labels: labels,
                        datasets: [{
                            label: 'Jumlah Panen (Kg)',
                            data: data,
                            backgroundColor: 'rgba(16, 185, 129, 0.8)',
                            borderRadius: 8,
                        }],
                    },
                    options: {
                        responsive: true,
                        plugins: {
                            legend: {
                                display: false
                            }
                        },
                        scales: {
                            y: {
                                beginAtZero: true
                            }
                        }
                    }
                });
            }
        </script>
    @endpush
@endif
