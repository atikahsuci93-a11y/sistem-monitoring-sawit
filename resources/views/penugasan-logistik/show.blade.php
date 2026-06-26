@extends('layouts.dashboard')
@section('title', 'Detail Penugasan Logistik')
@section('page_title', 'Detail Penugasan Logistik')

@section('content')
    <div class="mb-6">
        <a href="{{ route('penugasan-logistik.index') }}"
            class="text-emerald-600 hover:text-emerald-700 font-medium flex items-center">
            <i class="fas fa-arrow-left mr-2"></i>Kembali
        </a>
    </div>

    <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm p-6">
        <h2 class="text-xl font-bold text-gray-800 dark:text-white mb-6">Informasi Penugasan</h2>
        <div class="space-y-4">
            <div class="flex justify-between border-b border-gray-200 dark:border-gray-700 pb-3">
                <span class="text-gray-500 dark:text-gray-400">Tanggal Tugas</span>
                <span
                    class="font-medium text-gray-800 dark:text-white">{{ $penugasanLogistik->tanggal_tugas->format('d M Y') }}</span>
            </div>
            <div class="flex justify-between border-b border-gray-200 dark:border-gray-700 pb-3">
                <span class="text-gray-500 dark:text-gray-400">Driver</span>
                <span class="font-medium text-gray-800 dark:text-white">{{ $penugasanLogistik->driver->name ?? '-' }}</span>
            </div>
            <div class="flex justify-between border-b border-gray-200 dark:border-gray-700 pb-3">
                <span class="text-gray-500 dark:text-gray-400">Staff Gudang</span>
                <span
                    class="font-medium text-gray-800 dark:text-white">{{ $penugasanLogistik->staffGudang->name ?? '-' }}</span>
            </div>
            <div class="flex justify-between border-b border-gray-200 dark:border-gray-700 pb-3">
                <span class="text-gray-500 dark:text-gray-400">Lokasi Kebun</span>
                <span
                    class="font-medium text-gray-800 dark:text-white">{{ $penugasanLogistik->lokasiKebun->nama_kebun ?? '-' }}</span>
            </div>
            <div class="flex justify-between border-b border-gray-200 dark:border-gray-700 pb-3">
                <span class="text-gray-500 dark:text-gray-400">Kendaraan</span>
                <span
                    class="font-medium text-gray-800 dark:text-white">{{ $penugasanLogistik->transportasi->jenis_kendaraan ?? '-' }}
                    ({{ $penugasanLogistik->transportasi->plat_nomor ?? '-' }})</span>
            </div>
            <div class="flex justify-between">
                <span class="text-gray-500 dark:text-gray-400">Status</span>
                <span
                    class="px-3 py-1 text-xs font-medium rounded-full @if ($penugasanLogistik->status == 'Selesai') bg-green-100 text-green-800 dark:bg-green-900/30 dark:text-green-400 @elseif($penugasanLogistik->status == 'Proses') bg-yellow-100 text-yellow-800 dark:bg-yellow-900/30 dark:text-yellow-400 @else bg-red-100 text-red-800 dark:bg-red-900/30 dark:text-red-400 @endif">
                    {{ $penugasanLogistik->status }}
                </span>
            </div>
        </div>
        @if ($penugasanLogistik->deskripsi)
            <div class="mt-4 pt-4 border-t border-gray-200 dark:border-gray-700">
                <p class="text-gray-500 dark:text-gray-400 text-sm">Deskripsi:</p>
                <p class="text-gray-800 dark:text-white mt-1">{{ $penugasanLogistik->deskripsi }}</p>
            </div>
        @endif
    </div>

    @if (in_array(auth()->user()->role, ['Driver', 'Staff_Gudang']))
        <div class="mt-6 bg-white dark:bg-gray-800 rounded-xl shadow-sm p-6">
            <h2 class="text-xl font-bold text-gray-800 dark:text-white mb-6">Unggah Bukti Foto</h2>
            <form action="{{ route('penugasan-logistik.upload-foto', $penugasanLogistik->id) }}" method="POST"
                enctype="multipart/form-data">
                @csrf
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    @if (auth()->user()->role === 'Driver')
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Foto Pengambilan
                                Buah</label>
                            @if ($penugasanLogistik->foto_pengambilan)
                                <div class="mb-2">
                                    <img src="{{ asset('storage/' . $penugasanLogistik->foto_pengambilan) }}"
                                        alt="Foto Pengambilan" class="max-w-xs rounded-lg shadow-md">
                                    <p class="text-xs text-gray-500 mt-1">Sudah diunggah</p>
                            @endif
                            <input type="file" name="foto_pengambilan" accept="image/*"
                                class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-emerald-500 dark:bg-gray-700 dark:text-white text-gray-900 dark:text-white">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Foto
                                Pengantaran</label>
                            @if ($penugasanLogistik->foto_pengantaran)
                                <div class="mb-2">
                                    <img src="{{ asset('storage/' . $penugasanLogistik->foto_pengantaran) }}"
                                        alt="Foto Pengantaran" class="max-w-xs rounded-lg shadow-md">
                                    <p class="text-xs text-gray-500 mt-1">Sudah diunggah</p>
                            @endif
                            <input type="file" name="foto_pengantaran" accept="image/*"
                                class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-emerald-500 dark:bg-gray-700 dark:text-white text-gray-900 dark:text-white">
                        </div>
                        <div class="md:col-span-2">
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Foto Drop Barang
                                (Bongkar Muat Pabrik)</label>
                            @if ($penugasanLogistik->foto_drop_barang)
                                <div class="mb-2">
                                    <img src="{{ asset('storage/' . $penugasanLogistik->foto_drop_barang) }}"
                                        alt="Foto Drop Barang" class="max-w-xs rounded-lg shadow-md">
                                    <p class="text-xs text-gray-500 mt-1">Sudah diunggah</p>
                            @endif
                            <input type="file" name="foto_drop_barang" accept="image/*"
                                class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-emerald-500 dark:bg-gray-700 dark:text-white text-gray-900 dark:text-white">
                        </div>
                    @elseif (auth()->user()->role === 'Staff_Gudang')
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Foto Pengemasan
                                (Packing)</label>
                            @if ($penugasanLogistik->foto_pengemasan)
                                <div class="mb-2">
                                    <img src="{{ asset('storage/' . $penugasanLogistik->foto_pengemasan) }}"
                                        alt="Foto Pengemasan" class="max-w-xs rounded-lg shadow-md">
                                    <p class="text-xs text-gray-500 mt-1">Sudah diunggah</p>
                            @endif
                            <input type="file" name="foto_pengemasan" accept="image/*"
                                class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-emerald-500 dark:bg-gray-700 dark:text-white text-gray-900 dark:text-white">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Foto Loading ke
                                Truk</label>
                            @if ($penugasanLogistik->foto_proses_pengantaran)
                                <div class="mb-2">
                                    <img src="{{ asset('storage/' . $penugasanLogistik->foto_proses_pengantaran) }}"
                                        alt="Foto Proses Pengantaran" class="max-w-xs rounded-lg shadow-md">
                                    <p class="text-xs text-gray-500 mt-1">Sudah diunggah</p>
                            @endif
                            <input type="file" name="foto_proses_pengantaran" accept="image/*"
                                class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-emerald-500 dark:bg-gray-700 dark:text-white text-gray-900 dark:text-white">
                        </div>
                        <div class="md:col-span-2">
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Foto Status
                                Selesai</label>
                            @if ($penugasanLogistik->foto_selesai)
                                <div class="mb-2">
                                    <img src="{{ asset('storage/' . $penugasanLogistik->foto_selesai) }}"
                                        alt="Foto Selesai" class="max-w-xs rounded-lg shadow-md">
                                    <p class="text-xs text-gray-500 mt-1">Sudah diunggah</p>
                            @endif
                            <input type="file" name="foto_selesai" accept="image/*"
                                class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-emerald-500 dark:bg-gray-700 dark:text-white text-gray-900 dark:text-white">
                        </div>
                    @endif
                </div>

                <div class="mt-6 flex items-center justify-end space-x-4">
                    <button type="submit"
                        class="px-6 py-2 bg-emerald-600 hover:bg-emerald-700 text-white rounded-lg font-medium transition-colors">
                        <i class="fas fa-upload mr-2"></i>Unggah Foto
                    </button>
                </div>
            </form>
        </div>
    @endif

    @if (auth()->user()->role === 'Admin')
        <div class="mt-6 flex items-center justify-end space-x-4">
            <a href="{{ route('penugasan-logistik.edit', $penugasanLogistik->id) }}"
                class="px-6 py-2 bg-emerald-600 hover:bg-emerald-700 text-white rounded-lg font-medium transition-colors">
                <i class="fas fa-edit mr-2"></i>Edit
            </a>
        </div>
    @endif
@endsection
