@extends('layouts.dashboard')
@section('title', 'Detail Lokasi Kebun')
@section('page_title', 'Detail Lokasi Kebun')

@section('content')
<div class="mb-6">
  <a href="{{ route('lokasi_kebun.index') }}" class="text-emerald-600 hover:text-emerald-700 font-medium flex items-center">
    <i class="fas fa-arrow-left mr-2"></i>Kembali
  </a>
</div>

<div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
  <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm p-6">
    <h2 class="text-xl font-bold text-gray-800 dark:text-white mb-6">Informasi Lokasi Kebun</h2>
    <div class="space-y-4">
      <div class="flex justify-between border-b border-gray-200 dark:border-gray-700 pb-3">
        <span class="text-gray-500 dark:text-gray-400">Nama Kebun</span>
        <span class="font-medium text-gray-800 dark:text-white">{{ $lokasiKebun->nama_kebun }}</span>
      </div>
      <div class="flex justify-between border-b border-gray-200 dark:border-gray-700 pb-3">
        <span class="text-gray-500 dark:text-gray-400">Lokasi</span>
        <span class="font-medium text-gray-800 dark:text-white">{{ $lokasiKebun->lokasi }}</span>
      </div>
      <div class="flex justify-between border-b border-gray-200 dark:border-gray-700 pb-3">
        <span class="text-gray-500 dark:text-gray-400">Luas</span>
        <span class="font-medium text-gray-800 dark:text-white">{{ number_format($lokasiKebun->luas, 2) }} Ha</span>
      </div>
      <div class="flex justify-between border-b border-gray-200 dark:border-gray-700 pb-3">
        <span class="text-gray-500 dark:text-gray-400">Jenis Tanaman</span>
        <span class="px-3 py-1 bg-emerald-100 dark:bg-emerald-900/30 text-emerald-700 dark:text-emerald-400 text-sm rounded-full">{{ $lokasiKebun->jenis_tanaman }}</span>
      </div>
      <div class="flex justify-between border-b border-gray-200 dark:border-gray-700 pb-3">
        <span class="text-gray-500 dark:text-gray-400">Status</span>
        <span class="px-3 py-1 text-sm rounded-full @if($lokasiKebun->status == 'Aktif') bg-green-100 text-green-800 dark:bg-green-900/30 dark:text-green-400 @else bg-gray-100 text-gray-800 dark:bg-gray-700 dark:text-gray-300 @endif text-gray-900 dark:text-white">
          {{ $lokasiKebun->status }}
        </span>
      </div>
      <div class="flex justify-between">
        <span class="text-gray-500 dark:text-gray-400">Deskripsi</span>
        <span class="font-medium text-gray-800 dark:text-white text-right max-w-xs">{{ $lokasiKebun->deskripsi ?? '-' }}</span>
      </div>
    </div>
  </div>

  <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm p-6">
    <h2 class="text-xl font-bold text-gray-800 dark:text-white mb-6">Statistik</h2>
    <div class="grid grid-cols-2 gap-4">
      <div class="bg-emerald-50 dark:bg-emerald-900/20 rounded-xl p-4 text-center">
        <p class="text-3xl font-bold text-emerald-600 dark:text-emerald-400">{{ $lokasiKebun->panens->count() }}</p>
        <p class="text-sm text-gray-500 dark:text-gray-400">Total Panen</p>
      </div>
      <div class="bg-blue-50 dark:bg-blue-900/20 rounded-xl p-4 text-center">
        <p class="text-3xl font-bold text-blue-600 dark:text-blue-400">{{ $lokasiKebun->estimasis->count() }}</p>
        <p class="text-sm text-gray-500 dark:text-gray-400">Total Estimasi</p>
      </div>
    </div>
  </div>
</div>

<div class="mt-6 flex items-center justify-end space-x-4">
  <a href="{{ route('lokasi_kebun.edit', $lokasiKebun->id) }}" class="px-6 py-2 bg-emerald-600 hover:bg-emerald-700 text-white rounded-lg font-medium transition-colors">
    <i class="fas fa-edit mr-2"></i>Edit
  </a>
</div>
@endsection

