@extends('layouts.dashboard')
@section('title', 'Penugasan Logistik')
@section('page_title', 'Penugasan Logistik')

@section('content')
    @if (in_array(auth()->user()->role, ['Driver', 'Staff_Gudang']))
        {{-- View untuk Driver dan Staff Gudang --}}
        <div class="flex items-center justify-between mb-6">
            <div>
                <h2 class="text-2xl font-bold text-gray-800 dark:text-white">Tugas Hari Ini</h2>
                <p class="text-gray-500 dark:text-gray-400">{{ \Illuminate\Support\Carbon::today()->format('d M Y') }}</p>
            </div>
        </div>

        @if ($penugasanHariIni)
            <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm p-6">
                <div class="flex items-center justify-between mb-6">
                    <h3 class="text-xl font-bold text-gray-800 dark:text-white">Detail Tugas</h3>
                    <span
                        class="px-3 py-1 text-xs font-medium rounded-full @if ($penugasanHariIni->status == 'Selesai') bg-green-100 text-green-800 dark:bg-green-900/30 dark:text-green-400 @elseif($penugasanHariIni->status == 'Proses') bg-yellow-100 text-yellow-800 dark:bg-yellow-900/30 dark:text-yellow-400 @else bg-red-100 text-red-800 dark:bg-red-900/30 dark:text-red-400 @endif">
                        {{ $penugasanHariIni->status }}
                    </span>
                </div>

                <div class="space-y-4 mb-8">
                    <div class="flex justify-between border-b border-gray-200 dark:border-gray-700 pb-3">
                        <span class="text-gray-500 dark:text-gray-400">Driver</span>
                        <span
                            class="font-medium text-gray-800 dark:text-white">{{ $penugasanHariIni->driver->name ?? '-' }}</span>
                    </div>
                    <div class="flex justify-between border-b border-gray-200 dark:border-gray-700 pb-3">
                        <span class="text-gray-500 dark:text-gray-400">Staff Gudang</span>
                        <span
                            class="font-medium text-gray-800 dark:text-white">{{ $penugasanHariIni->staffGudang->name ?? '-' }}</span>
                    </div>
                    <div class="flex justify-between border-b border-gray-200 dark:border-gray-700 pb-3">
                        <span class="text-gray-500 dark:text-gray-400">Lokasi Kebun</span>
                        <span
                            class="font-medium text-gray-800 dark:text-white">{{ $penugasanHariIni->lokasiKebun->nama_kebun ?? '-' }}</span>
                    </div>
                    <div class="flex justify-between border-b border-gray-200 dark:border-gray-700 pb-3">
                        <span class="text-gray-500 dark:text-gray-400">Kendaraan</span>
                        <span
                            class="font-medium text-gray-800 dark:text-white">{{ $penugasanHariIni->transportasi->jenis_kendaraan ?? '-' }}
                            ({{ $penugasanHariIni->transportasi->plat_nomor ?? '-' }})</span>
                    </div>
                    @if ($penugasanHariIni->deskripsi)
                        <div class="pt-3 border-t border-gray-200 dark:border-gray-700">
                            <p class="text-gray-500 dark:text-gray-400 text-sm mb-1">Deskripsi</p>
                            <p class="text-gray-800 dark:text-white">{{ $penugasanHariIni->deskripsi }}</p>
                        </div>
                    @endif
                </div>

                <div class="flex justify-end">
                    <a href="{{ route('penugasan-logistik.show', $penugasanHariIni->id) }}"
                        class="bg-emerald-600 hover:bg-emerald-700 text-white px-6 py-2 rounded-lg font-medium transition-colors">
                        <i class="fas fa-camera mr-2"></i>Unggah Bukti Foto
                    </a>
                </div>
            </div>
        @else
            {{-- Tidak ada tugas hari ini --}}
            <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm p-12 text-center">
                <div class="text-gray-400 mb-4">
                    <i class="fas fa-clipboard-list text-5xl"></i>
                </div>
                <h3 class="text-xl font-semibold text-gray-800 dark:text-white mb-2">Tidak ada penugasan aktif untuk Anda
                    hari ini.</h3>
                <p class="text-gray-500 dark:text-gray-400">Silakan hubungi admin jika ada pertanyaan.</p>
            </div>
        @endif
    @else
        {{-- View untuk Admin dan Pimpinan --}}
        <div class="flex items-center justify-between mb-6">
            <div>
                <h2 class="text-2xl font-bold text-gray-800 dark:text-white">Monitoring Logistik</h2>
                <p class="text-gray-500 dark:text-gray-400">Pantau pergerakan buah sawit dari kebun ke pabrik</p>
            </div>
            @if (auth()->user()->role === 'Admin')
                <a href="{{ route('penugasan-logistik.create') }}"
                    class="bg-emerald-600 hover:bg-emerald-700 text-white px-4 py-2 rounded-lg font-medium transition-colors">
                    <i class="fas fa-plus mr-2"></i>Tambah Penugasan
                </a>
            @endif
        </div>

        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm p-6 mb-6">
            <form method="GET" class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div>
                    <select name="status"
                        class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-emerald-500 dark:bg-gray-700 dark:text-white text-gray-900 dark:text-white">
                        <option value="">Semua Status</option>
                        <option value="Proses" {{ request('status') == 'Proses' ? 'selected' : '' }}>Proses</option>
                        <option value="Selesai" {{ request('status') == 'Selesai' ? 'selected' : '' }}>Selesai</option>
                        <option value="Batal" {{ request('status') == 'Batal' ? 'selected' : '' }}>Batal</option>
                    </select>
                </div>
                <div class="flex gap-2">
                    <button type="submit"
                        class="flex-1 bg-emerald-600 hover:bg-emerald-700 text-white px-4 py-2 rounded-lg font-medium transition-colors">
                        <i class="fas fa-search"></i>
                    </button>
                    <a href="{{ route('penugasan-logistik.index') }}"
                        class="bg-gray-400 hover:bg-gray-500 text-white px-4 py-2 rounded-lg font-medium transition-colors">
                        <i class="fas fa-refresh"></i>
                    </a>
                </div>
            </form>
        </div>

        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left">
                    <thead class="bg-gray-50 dark:bg-gray-700">
                        <tr>
                            <th class="px-4 py-3 text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">No</th>
                            <th class="px-4 py-3 text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">Tanggal
                                Tugas</th>
                            <th class="px-4 py-3 text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">Lokasi
                                Kebun</th>
                            <th class="px-4 py-3 text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">Nama Driver
                            </th>
                            <th class="px-4 py-3 text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">Nama Staff
                                Gudang</th>
                            <th class="px-4 py-3 text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">Plat Nomor
                            </th>
                            <th class="px-4 py-3 text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">Status</th>
                            <th class="px-4 py-3 text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">Bukti Foto
                            </th>
                            <th class="px-4 py-3 text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                        @forelse($penugasanLogistiks as $index => $penugasan)
                            <tr class="hover:bg-gray-50 dark:hover:bg-gray-700">
                                <td class="px-4 py-3 text-sm text-gray-800 dark:text-gray-200">
                                    {{ $index + $penugasanLogistiks->firstItem() }}</td>
                                <td class="px-4 py-3 text-sm text-gray-800 dark:text-gray-200">
                                    {{ $penugasan->tanggal_tugas->format('d M Y') }}</td>
                                <td class="px-4 py-3 text-sm text-gray-800 dark:text-gray-200">
                                    {{ $penugasan->lokasiKebun->nama_kebun ?? '-' }}</td>
                                <td class="px-4 py-3 text-sm text-gray-800 dark:text-gray-200">{{ $penugasan->driver->name ?? '-' }}
                                </td>
                                <td class="px-4 py-3 text-sm text-gray-800 dark:text-gray-200">
                                    {{ $penugasan->staffGudang->name ?? '-' }}</td>
                                <td class="px-4 py-3 text-sm text-gray-800 dark:text-gray-200">{{ $penugasan->transportasi->plat_nomor ?? '-' }}
                                </td>
                                <td class="px-4 py-3">
                                    <span
                                        class="px-3 py-1 text-xs font-medium rounded-full @if ($penugasan->status == 'Selesai') bg-green-100 text-green-800 dark:bg-green-900/30 dark:text-green-400 @elseif($penugasan->status == 'Proses') bg-yellow-100 text-yellow-800 dark:bg-yellow-900/30 dark:text-yellow-400 @else bg-red-100 text-red-800 dark:bg-red-900/30 dark:text-red-400 @endif">
                                        {{ $penugasan->status }}
                                    </span>
                                </td>
                                <td class="px-4 py-3">
                                    <button type="button"
                                        class="p-2 text-blue-600 hover:bg-blue-50 dark:hover:bg-blue-900/30 rounded-lg"
                                        onclick="openFotoModal({{ $penugasan->id }}, '{{ $penugasan->foto_pengambilan ? asset('storage/' . $penugasan->foto_pengambilan) : '' }}', '{{ $penugasan->foto_pengantaran ? asset('storage/' . $penugasan->foto_pengantaran) : '' }}', '{{ $penugasan->foto_drop_barang ? asset('storage/' . $penugasan->foto_drop_barang) : '' }}', '{{ $penugasan->foto_pengemasan ? asset('storage/' . $penugasan->foto_pengemasan) : '' }}', '{{ $penugasan->foto_proses_pengantaran ? asset('storage/' . $penugasan->foto_proses_pengantaran) : '' }}', '{{ $penugasan->foto_selesai ? asset('storage/' . $penugasan->foto_selesai) : '' }}')">
                                        <i class="fas fa-images"></i> Lihat Foto
                                    </button>
                                </td>
                                <td class="px-4 py-3">
                                    <div class="flex items-center space-x-2">
                                        <a href="{{ route('penugasan-logistik.show', $penugasan->id) }}"
                                            class="p-2 text-blue-600 hover:bg-blue-50 dark:hover:bg-blue-900/30 rounded-lg"><i
                                                class="fas fa-eye"></i></a>
                                        @if (auth()->user()->role === 'Admin')
                                            <a href="{{ route('penugasan-logistik.edit', $penugasan->id) }}"
                                                class="p-2 text-emerald-600 hover:bg-emerald-50 dark:hover:bg-emerald-900/30 rounded-lg"><i
                                                    class="fas fa-edit"></i></a>
                                            <form action="{{ route('penugasan-logistik.destroy', $penugasan->id) }}"
                                                method="POST" class="inline form-delete">
                                                @csrf @method('DELETE')
                                                <button type="submit"
                                                    class="p-2 text-red-600 hover:bg-red-50 dark:hover:bg-red-900/30 rounded-lg"><i
                                                        class="fas fa-trash"></i></button>
                                            </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="9" class="px-4 py-12 text-center text-gray-500 dark:text-gray-400">Belum ada
                                    data penugasan logistik</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="px-4 py-3 border-t border-gray-200 dark:border-gray-700">{{ $penugasanLogistiks->links() }}</div>
        </div>

        {{-- Modal untuk melihat foto bukti --}}
        <div id="fotoModal" class="fixed inset-0 bg-black bg-opacity-50 hidden items-center justify-center z-50">
            <div class="bg-white dark:bg-gray-800 rounded-xl shadow-2xl max-w-4xl w-full mx-4 max-h-[90vh] overflow-y-auto">
                <div class="flex items-center justify-between p-6 border-b border-gray-200 dark:border-gray-700">
                    <h3 class="text-xl font-bold text-gray-800 dark:text-white">Bukti Foto Lapangan</h3>
                    <button type="button" onclick="closeFotoModal()"
                        class="p-2 text-gray-400 hover:text-gray-600 dark:hover:bg-gray-100 dark:hover:bg-gray-700 rounded-lg">
                        <i class="fas fa-times text-xl"></i>
                    </button>
                </div>
                <div class="p-6 grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div id="foto-pengambilan" class="hidden">
                        <h4 class="text-sm font-semibold text-gray-800 dark:text-white mb-2">Foto Pengambilan</h4>
                        <img id="img-foto-pengambilan" class="w-full rounded-lg shadow" alt="Foto Pengambilan">
                    </div>
                    <div id="foto-pengantaran" class="hidden">
                        <h4 class="text-sm font-semibold text-gray-800 dark:text-white mb-2">Foto Pengantaran</h4>
                        <img id="img-foto-pengantaran" class="w-full rounded-lg shadow" alt="Foto Pengantaran">
                    </div>
                    <div id="foto-drop_barang" class="hidden">
                        <h4 class="text-sm font-semibold text-gray-800 dark:text-white mb-2">Foto Drop Barang</h4>
                        <img id="img-foto-drop_barang" class="w-full rounded-lg shadow" alt="Foto Drop Barang">
                    </div>
                    <div id="foto-pengemasan" class="hidden">
                        <h4 class="text-sm font-semibold text-gray-800 dark:text-white mb-2">Foto Pengemasan</h4>
                        <img id="img-foto-pengemasan" class="w-full rounded-lg shadow" alt="Foto Pengemasan">
                    </div>
                    <div id="foto-proses_pengantaran" class="hidden">
                        <h4 class="text-sm font-semibold text-gray-800 dark:text-white mb-2">Foto Proses Pengantaran</h4>
                        <img id="img-foto-proses_pengantaran" class="w-full rounded-lg shadow" alt="Foto Proses Pengantaran">
                    </div>
                    <div id="foto-selesai" class="hidden">
                        <h4 class="text-sm font-semibold text-gray-800 dark:text-white mb-2">Foto Selesai</h4>
                        <img id="img-foto-selesai" class="w-full rounded-lg shadow" alt="Foto Selesai">
                    </div>
                </div>
            </div>
        </div>

        <script>
            function openFotoModal(id, pengambilan, pengantaran, drop_barang, pengemasan, proses_pengantaran, selesai) {
                const modal = document.getElementById('fotoModal');
                modal.classList.remove('hidden');
                modal.classList.add('flex');

                const fotoSources = {
                    pengambilan: pengambilan,
                    pengantaran: pengantaran,
                    drop_barang: drop_barang,
                    pengemasan: pengemasan,
                    proses_pengantaran: proses_pengantaran,
                    selesai: selesai
                };

                Object.keys(fotoSources).forEach(type => {
                    const div = document.getElementById(`foto-${type}`);
                    const img = document.getElementById(`img-foto-${type}`);
                    const src = fotoSources[type];
                    if (src) {
                        div.classList.remove('hidden');
                        img.src = src;
                    } else {
                        div.classList.add('hidden');
                    }
                });
            }

            function closeFotoModal() {
                const modal = document.getElementById('fotoModal');
                modal.classList.add('hidden');
                modal.classList.remove('flex');
            }

            // Close modal when clicking outside
            document.getElementById('fotoModal').addEventListener('click', function(e) {
                if (e.target === this) {
                    closeFotoModal();
                }
            });
        </script>
    @endif
@endsection
