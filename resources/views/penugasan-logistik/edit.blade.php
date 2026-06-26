@extends('layouts.dashboard')
@section('title', 'Edit Penugasan Logistik')
@section('page_title', 'Edit Penugasan Logistik')

@section('content')
    <div class="mb-6">
        <a href="{{ route('penugasan-logistik.index') }}"
            class="text-emerald-600 hover:text-emerald-700 font-medium flex items-center">
            <i class="fas fa-arrow-left mr-2"></i>Kembali
        </a>
    </div>

    <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm p-6">
        <h2 class="text-xl font-bold text-gray-800 dark:text-white mb-6">Edit Penugasan Logistik</h2>

        <form action="{{ route('penugasan-logistik.update', $penugasanLogistik->id) }}" method="POST">
            @csrf @method('PUT')
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Driver *</label>
                    <select name="driver_id" id="driver_id" required
                        class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-emerald-500 dark:bg-gray-700 dark:text-white text-gray-900 dark:text-white">
                        @foreach ($drivers as $driver)
                            <option value="{{ $driver->id }}"
                                {{ old('driver_id', $penugasanLogistik->driver_id) == $driver->id ? 'selected' : '' }}>
                                {{ $driver->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Staff Gudang *</label>
                    <select name="staff_gudang_id" id="staff_gudang_id" required
                        class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-emerald-500 dark:bg-gray-700 dark:text-white text-gray-900 dark:text-white">
                        @foreach ($staffGudangs as $staff)
                            <option value="{{ $staff->id }}"
                                {{ old('staff_gudang_id', $penugasanLogistik->staff_gudang_id) == $staff->id ? 'selected' : '' }}>
                                {{ $staff->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Tanggal Tugas *</label>
                    <input type="date" name="tanggal_tugas"
                        value="{{ old('tanggal_tugas', $penugasanLogistik->tanggal_tugas->format('Y-m-d')) }}" required
                        class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-emerald-500 dark:bg-gray-700 dark:text-white text-gray-900 dark:text-white">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Status *</label>
                    <select name="status" required
                        class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-emerald-500 dark:bg-gray-700 dark:text-white text-gray-900 dark:text-white">
                        <option value="Proses" {{ old('status', $penugasanLogistik->status) == 'Proses' ? 'selected' : '' }}>Proses
                        </option>
                        <option value="Selesai" {{ old('status', $penugasanLogistik->status) == 'Selesai' ? 'selected' : '' }}>Selesai
                        </option>
                        <option value="Batal" {{ old('status', $penugasanLogistik->status) == 'Batal' ? 'selected' : '' }}>Batal</option>
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Lokasi Kebun *</label>
                    <select name="lokasi_kebun_id" required
                        class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-emerald-500 dark:bg-gray-700 dark:text-white text-gray-900 dark:text-white">
                        @foreach ($lokasiKebuns as $lokasi)
                            <option value="{{ $lokasi->id }}"
                                {{ old('lokasi_kebun_id', $penugasanLogistik->lokasi_kebun_id) == $lokasi->id ? 'selected' : '' }}>
                                {{ $lokasi->nama_kebun }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Kendaraan *</label>
                    <select name="transportasi_id" id="transportasi_id" required
                        class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-emerald-500 dark:bg-gray-700 dark:text-white text-gray-900 dark:text-white">
                        @foreach ($transportasis as $transport)
                            <option value="{{ $transport->id }}"
                                {{ old('transportasi_id', $penugasanLogistik->transportasi_id) == $transport->id ? 'selected' : '' }}>
                                {{ $transport->jenis_kendaraan }} - {{ $transport->plat_nomor }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Deskripsi</label>
                    <textarea name="deskripsi" rows="3"
                        class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-emerald-500 dark:bg-gray-700 dark:text-white text-gray-900 dark:text-white">{{ old('deskripsi', $penugasanLogistik->deskripsi) }}</textarea>
                </div>
            </div>

            <div class="mt-6 flex items-center justify-end space-x-4">
                <a href="{{ route('penugasan-logistik.index') }}"
                    class="px-6 py-2 border border-gray-300 dark:border-gray-600 text-gray-700 dark:text-gray-300 rounded-lg hover:bg-gray-50 dark:hover:bg-gray-700 font-medium transition-colors text-gray-900 dark:text-white">Batal</a>
                <button type="submit"
                    class="px-6 py-2 bg-emerald-600 hover:bg-emerald-700 text-white rounded-lg font-medium transition-colors">
                    <i class="fas fa-save mr-2"></i>Update
                </button>
            </div>
        </form>
    </div>
@endsection
