@extends('layouts.dashboard')
@section('title', 'Edit Transportasi')
@section('page_title', 'Edit Transportasi')

@section('content')
    <div class="mb-6">
        <a href="{{ route('transportasi.index') }}"
            class="text-emerald-600 hover:text-emerald-700 font-medium flex items-center">
            <i class="fas fa-arrow-left mr-2"></i>Kembali
        </a>
    </div>

    <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm p-6">
        <form action="{{ route('transportasi.update', $transportasi->id) }}" method="POST">
            @csrf @method('PUT')
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Jenis Kendaraan *</label>
                    <input type="text" name="jenis_kendaraan"
                        value="{{ old('jenis_kendaraan', $transportasi->jenis_kendaraan) }}" required
                        class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-emerald-500 dark:bg-gray-700 dark:text-white text-gray-900 dark:text-white">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Plat Nomor *</label>
                    <input type="text" name="plat_nomor" value="{{ old('plat_nomor', $transportasi->plat_nomor) }}"
                        required
                        class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-emerald-500 dark:bg-gray-700 dark:text-white font-mono text-gray-900 dark:text-white">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Kapasitas</label>
                    <input type="number" step="0.01" name="kapasitas"
                        value="{{ old('kapasitas', $transportasi->kapasitas) }}"
                        class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-emerald-500 dark:bg-gray-700 dark:text-white text-gray-900 dark:text-white">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Status</label>
                    <select name="status"
                        class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-emerald-500 dark:bg-gray-700 dark:text-white text-gray-900 dark:text-white">
                        <option value="Tersedia" {{ $transportasi->status == 'Tersedia' ? 'selected' : '' }}>Tersedia
                        </option>
                        <option value="Digunakan" {{ $transportasi->status == 'Digunakan' ? 'selected' : '' }}>Digunakan
                        </option>
                        <option value="Perbaikan" {{ $transportasi->status == 'Perbaikan' ? 'selected' : '' }}>Perbaikan
                        </option>
                    </select>
                </div>
                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Keterangan</label>
                    <textarea name="keterangan" rows="3"
                        class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-emerald-500 dark:bg-gray-700 dark:text-white text-gray-900 dark:text-white">{{ old('keterangan', $transportasi->keterangan) }}</textarea>
                </div>
            </div>
            <div class="mt-6 flex items-center justify-end space-x-4">
                <a href="{{ route('transportasi.index') }}"
                    class="px-6 py-2 border border-gray-300 dark:border-gray-600 text-gray-700 dark:text-gray-300 rounded-lg hover:bg-gray-50 dark:hover:bg-gray-700 font-medium transition-colors text-gray-900 dark:text-white">Batal</a>
                <button type="submit"
                    class="px-6 py-2 bg-emerald-600 hover:bg-emerald-700 text-white rounded-lg font-medium transition-colors"><i
                        class="fas fa-save mr-2"></i>Update</button>
            </div>
        </form>
    </div>
@endsection
