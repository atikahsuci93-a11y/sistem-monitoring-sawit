@extends('layouts.dashboard')
@section('title', 'Edit Pemanen')
@section('page_title', 'Edit Pemanen')

@section('content')
    <div class="mb-6">
        <a href="{{ route('tenaga_pemanen.index') }}"
            class="text-emerald-600 hover:text-emerald-700 font-medium flex items-center">
            <i class="fas fa-arrow-left mr-2"></i>Kembali
        </a>
    </div>

    <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm p-6">
        <h2 class="text-xl font-bold text-gray-800 dark:text-white mb-6">Edit Tenaga Pemanen</h2>

        <form action="{{ route('tenaga_pemanen.update', $tenagaPemanen->id) }}" method="POST">
            @csrf @method('PUT')
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Pilih Karyawan *</label>
                    <select name="karyawan_id" required
                        class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-emerald-500 dark:bg-gray-700 dark:text-white text-gray-900">
                        <option value="">Pilih Karyawan</option>
                        @foreach ($availableKaryawans as $karyawan)
                            <option value="{{ $karyawan->id }}"
                                {{ old('karyawan_id', $tenagaPemanen->karyawan_id) == $karyawan->id ? 'selected' : '' }}>
                                {{ $karyawan->nama }} - {{ $karyawan->jabatan }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Upah per Kg *</label>
                    <input type="number" step="0.01" name="upah_per_kg"
                        value="{{ old('upah_per_kg', $tenagaPemanen->upah_per_kg) }}" required
                        class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-emerald-500 dark:bg-gray-700 dark:text-white text-gray-900">
                </div>
            </div>

            <div class="mt-6 flex items-center justify-end space-x-4">
                <a href="{{ route('tenaga_pemanen.index') }}"
                    class="px-6 py-2 border border-gray-300 dark:border-gray-600 text-gray-700 dark:text-gray-300 rounded-lg hover:bg-gray-50 dark:hover:bg-gray-700 font-medium transition-colors">Batal</a>
                <button type="submit"
                    class="px-6 py-2 bg-emerald-600 hover:bg-emerald-700 text-white rounded-lg font-medium transition-colors">
                    <i class="fas fa-save mr-2"></i>Update
                </button>
            </div>
        </form>
    </div>
@endsection
