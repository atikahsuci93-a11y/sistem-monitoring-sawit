@extends('layouts.dashboard')
@section('title', 'Detail Gallery')
@section('page_title', 'Detail Gallery')

@section('content')
<div class="mb-6">
  <a href="{{ route('gallery.index') }}" class="text-emerald-600 hover:text-emerald-700 font-medium flex items-center">
    <i class="fas fa-arrow-left mr-2"></i>Kembali
  </a>
</div>

<div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
  <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm overflow-hidden">
    <img src="{{ Storage::url($gallery->gambar) }}" alt="{{ $gallery->judul }}" class="w-full h-96 object-cover" onerror="this.src='https://via.placeholder.com/800x400?text=Gallery'">
  </div>

  <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm p-6">
    <h2 class="text-xl font-bold text-gray-800 dark:text-white mb-6">{{ $gallery->judul }}</h2>
    <div class="space-y-4">
      <div class="flex justify-between border-b border-gray-200 dark:border-gray-700 pb-3">
        <span class="text-gray-500 dark:text-gray-400">Kategori</span>
        <span class="px-3 py-1 bg-emerald-100 dark:bg-emerald-900/30 text-emerald-700 dark:text-emerald-400 text-sm rounded-full">{{ $gallery->kategori }}</span>
      </div>
      <div class="flex justify-between border-b border-gray-200 dark:border-gray-700 pb-3">
        <span class="text-gray-500 dark:text-gray-400">Tanggal</span>
        <span class="font-medium text-gray-800 dark:text-white">{{ $gallery->tanggal ? $gallery->tanggal->format('d M Y') : '-' }}</span>
      </div>
      <div class="flex justify-between border-b border-gray-200 dark:border-gray-700 pb-3">
        <span class="text-gray-500 dark:text-gray-400">Lokasi Kebun</span>
        <span class="font-medium text-gray-800 dark:text-white">{{ $gallery->lokasiKebun->nama_kebun ?? '-' }}</span>
      </div>
      <div class="flex justify-between">
        <span class="text-gray-500 dark:text-gray-400">Status</span>
        <span class="px-3 py-1 text-xs font-medium rounded-full {{ $gallery->is_active ? 'bg-green-100 text-green-800 dark:bg-green-900/30 dark:text-green-400' : 'bg-gray-100 text-gray-800 dark:bg-gray-700 dark:text-gray-300' }} text-gray-900 dark:text-white">
          {{ $gallery->is_active ? 'Aktif' : 'Nonaktif' }}
        </span>
      </div>
      @if($gallery->deskripsi)
      <div class="pt-4">
        <p class="text-gray-500 dark:text-gray-400 text-sm mb-1">Deskripsi:</p>
        <p class="text-gray-800 dark:text-white">{{ $gallery->deskripsi }}</p>
      </div>
      @endif
    </div>
    <div class="mt-6 flex items-center justify-end space-x-4">
      <a href="{{ route('gallery.edit', $gallery->id) }}" class="px-6 py-2 bg-emerald-600 hover:bg-emerald-700 text-white rounded-lg font-medium transition-colors">
        <i class="fas fa-edit mr-2"></i>Edit
      </a>
    </div>
  </div>
</div>
@endsection

