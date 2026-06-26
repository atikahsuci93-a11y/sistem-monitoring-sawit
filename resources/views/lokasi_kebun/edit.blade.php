@extends('layouts.dashboard')
@section('title', 'Edit Lokasi Kebun')
@section('page_title', 'Edit Lokasi Kebun')

@section('content')
<div class="mb-6">
  <a href="{{ route('lokasi_kebun.index') }}" class="text-emerald-600 hover:text-emerald-700 font-medium flex items-center">
    <i class="fas fa-arrow-left mr-2"></i>Kembali
  </a>
</div>

<div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm p-6">
  <h2 class="text-xl font-bold text-gray-800 dark:text-white mb-6">Edit Lokasi Kebun</h2>

  <form action="{{ route('lokasi_kebun.update', $lokasiKebun->id) }}" method="POST">
    @csrf @method('PUT')
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
      <div>
        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Nama Kebun *</label>
        <input type="text" name="nama_kebun" value="{{ old('nama_kebun', $lokasiKebun->nama_kebun) }}" required
          class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-emerald-500 dark:bg-gray-700 dark:text-white text-gray-900 dark:text-white">
      </div>

      <div>
        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Lokasi *</label>
        <input type="text" name="lokasi" value="{{ old('lokasi', $lokasiKebun->lokasi) }}" required
          class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-emerald-500 dark:bg-gray-700 dark:text-white text-gray-900 dark:text-white">
      </div>

      <div>
        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Luas (Ha)</label>
        <input type="number" step="0.01" name="luas" value="{{ old('luas', $lokasiKebun->luas) }}"
          class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-emerald-500 dark:bg-gray-700 dark:text-white text-gray-900 dark:text-white">
      </div>

      <div>
        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Jenis Tanaman *</label>
        <select name="jenis_tanaman" required
          class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-emerald-500 dark:bg-gray-700 dark:text-white text-gray-900 dark:text-white">
          <option value="Karet" {{ $lokasiKebun->jenis_tanaman == 'Karet' ? 'selected' : '' }}>Karet</option>
          <option value="Kelapa Sawit" {{ $lokasiKebun->jenis_tanaman == 'Kelapa Sawit' ? 'selected' : '' }}>Kelapa Sawit</option>
          <option value="Kakao" {{ $lokasiKebun->jenis_tanaman == 'Kakao' ? 'selected' : '' }}>Kakao</option>
          <option value="Kopi" {{ $lokasiKebun->jenis_tanaman == 'Kopi' ? 'selected' : '' }}>Kopi</option>
          <option value="Teh" {{ $lokasiKebun->jenis_tanaman == 'Teh' ? 'selected' : '' }}>Teh</option>
          <option value="Lainnya" {{ $lokasiKebun->jenis_tanaman == 'Lainnya' ? 'selected' : '' }}>Lainnya</option>
        </select>
      </div>

      <div>
        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Status *</label>
        <select name="status" required
          class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-emerald-500 dark:bg-gray-700 dark:text-white text-gray-900 dark:text-white">
          <option value="Aktif" {{ $lokasiKebun->status == 'Aktif' ? 'selected' : '' }}>Aktif</option>
          <option value="Tidak Aktif" {{ $lokasiKebun->status == 'Tidak Aktif' ? 'selected' : '' }}>Tidak Aktif</option>
          <option value="Pemeliharaan" {{ $lokasiKebun->status == 'Pemeliharaan' ? 'selected' : '' }}>Pemeliharaan</option>
        </select>
      </div>

      <div class="md:col-span-2">
        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Deskripsi</label>
        <textarea name="deskripsi" rows="3" class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-emerald-500 dark:bg-gray-700 dark:text-white text-gray-900 dark:text-white">{{ old('deskripsi', $lokasiKebun->deskripsi) }}</textarea>
      </div>
    </div>

    <div class="mt-6 flex items-center justify-end space-x-4">
      <a href="{{ route('lokasi_kebun.index') }}" class="px-6 py-2 border border-gray-300 dark:border-gray-600 text-gray-700 dark:text-gray-300 rounded-lg hover:bg-gray-50 dark:hover:bg-gray-700 font-medium transition-colors text-gray-900 dark:text-white">Batal</a>
      <button type="submit" class="px-6 py-2 bg-emerald-600 hover:bg-emerald-700 text-white rounded-lg font-medium transition-colors">
        <i class="fas fa-save mr-2"></i>Update
      </button>
    </div>
  </form>
</div>
@endsection

