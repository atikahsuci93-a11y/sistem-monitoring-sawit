@extends('layouts.dashboard')
@section('title', 'Edit Gallery')
@section('page_title', 'Edit Gallery')

@section('content')
<div class="mb-6">
  <a href="{{ route('gallery.index') }}" class="text-emerald-600 hover:text-emerald-700 font-medium flex items-center">
    <i class="fas fa-arrow-left mr-2"></i>Kembali
  </a>
</div>

<div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm p-6">
  <h2 class="text-xl font-bold text-gray-800 dark:text-white mb-6">Edit Gallery</h2>

  <form action="{{ route('gallery.update', $gallery->id) }}" method="POST" enctype="multipart/form-data">
    @csrf @method('PUT')
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
      <div>
        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Judul *</label>
        <input type="text" name="judul" value="{{ old('judul', $gallery->judul) }}" required class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-emerald-500 dark:bg-gray-700 dark:text-white text-gray-900 dark:text-white">
      </div>
      <div>
        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Kategori *</label>
        <select name="kategori" required class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-emerald-500 dark:bg-gray-700 dark:text-white text-gray-900 dark:text-white">
          <option value="Panen" {{ $gallery->kategori == 'Panen' ? 'selected' : '' }}>Panen</option>
          <option value="Kebun" {{ $gallery->kategori == 'Kebun' ? 'selected' : '' }}>Kebun</option>
          <option value="Kegiatan" {{ $gallery->kategori == 'Kegiatan' ? 'selected' : '' }}>Kegiatan</option>
          <option value="Lainnya" {{ $gallery->kategori == 'Lainnya' ? 'selected' : '' }}>Lainnya</option>
        </select>
      </div>
      <div>
        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Lokasi Kebun</label>
        <select name="lokasi_kebun_id" class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-emerald-500 dark:bg-gray-700 dark:text-white text-gray-900 dark:text-white">
          <option value="">Pilih Kebun</option>
          @foreach($lokasiKebuns as $kebun)
          <option value="{{ $kebun->id }}" {{ $gallery->lokasi_kebun_id == $kebun->id ? 'selected' : '' }}>{{ $kebun->nama_kebun }}</option>
          @endforeach
        </select>
      </div>
      <div>
        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Tanggal</label>
        <input type="date" name="tanggal" value="{{ old('tanggal', $gallery->tanggal ? $gallery->tanggal->format('Y-m-d') : '') }}" class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-emerald-500 dark:bg-gray-700 dark:text-white text-gray-900 dark:text-white">
      </div>
      <div class="md:col-span-2">
        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Gambar</label>
        <input type="file" name="gambar" accept="image/*" class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-emerald-500 dark:bg-gray-700 dark:text-white text-gray-900 dark:text-white">
        <p class="text-sm text-gray-500 mt-1">Biarkan kosong jika tidak ingin mengganti gambar</p>
      </div>
      <div class="md:col-span-2">
        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Deskripsi</label>
        <textarea name="deskripsi" rows="3" class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-emerald-500 dark:bg-gray-700 dark:text-white text-gray-900 dark:text-white">{{ old('deskripsi', $gallery->deskripsi) }}</textarea>
      </div>
    </div>

    <div class="mt-6 flex items-center justify-end space-x-4">
      <a href="{{ route('gallery.index') }}" class="px-6 py-2 border border-gray-300 dark:border-gray-600 text-gray-700 dark:text-gray-300 rounded-lg hover:bg-gray-50 dark:hover:bg-gray-700 font-medium transition-colors text-gray-900 dark:text-white">Batal</a>
      <button type="submit" class="px-6 py-2 bg-emerald-600 hover:bg-emerald-700 text-white rounded-lg font-medium transition-colors">
        <i class="fas fa-save mr-2"></i>Update
      </button>
    </div>
  </form>
</div>
@endsection

