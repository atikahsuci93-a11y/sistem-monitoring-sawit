@extends('layouts.dashboard')
@section('title', 'Tambah Pengajuan')
@section('page_title', 'Tambah Pengajuan')

@section('content')
    <div class="mb-6">
        <a href="{{ route('pengajuan.index') }}"
            class="text-emerald-600 hover:text-emerald-700 font-medium flex items-center">
            <i class="fas fa-arrow-left mr-2"></i>Kembali
        </a>
    </div>

    <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm p-6">
        <form action="{{ route('pengajuan.store') }}" method="POST">
            @csrf
            <div class="grid grid-cols-1 gap-6">
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Judul
                        Pengajuan *</label>
                    <input type="text" name="judul" value="{{ old('judul') }}" required
                        class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-emerald-500 dark:bg-gray-700 dark:text-white text-gray-900">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Kategori *</label>
                    <select name="kategori" required
                        class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-emerald-500 dark:bg-gray-700 dark:text-white text-gray-900">
                        <option value="Pengadaan" {{ old('kategori') == 'Pengadaan' ? 'selected' : '' }}>Pengadaan</option>
                        <option value="Perbaikan" {{ old('kategori') == 'Perbaikan' ? 'selected' : '' }}>Perbaikan</option>
                        <option value="Bonus" {{ old('kategori') == 'Bonus' ? 'selected' : '' }}>Bonus</option>
                        <option value="Lainnya" {{ old('kategori') == 'Lainnya' ? 'selected' : '' }}>Lainnya</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Deskripsi *</label>
                    <textarea name="deskripsi" rows="5" required
                        class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-emerald-500 dark:bg-gray-700 dark:text-white text-gray-900">{{ old('deskripsi') }}</textarea>
                </div>
            </div>
            <div class="mt-6 flex items-center justify-end space-x-4">
                <a href="{{ route('pengajuan.index') }}"
                    class="px-6 py-2 border border-gray-300 dark:border-gray-600 text-gray-700 dark:text-gray-300 rounded-lg hover:bg-gray-50 dark:hover:bg-gray-700 font-medium transition-colors">Batal</a>
                <button type="submit"
                    class="px-6 py-2 bg-emerald-600 hover:bg-emerald-700 text-white rounded-lg font-medium transition-colors"><i
                        class="fas fa-paper-plane mr-2"></i>Kirim</button>
            </div>
        </form>
    </div>
@endsection
