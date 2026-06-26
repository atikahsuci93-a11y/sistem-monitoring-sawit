@extends('layouts.dashboard')
@section('title', 'Detail Transportasi')
@section('page_title', 'Detail Transportasi')

@section('content')
<div class="mb-6">
  <a href="{{ route('transportasi.index') }}" class="text-emerald-600 hover:text-emerald-700 font-medium flex items-center">
    <i class="fas fa-arrow-left mr-2"></i>Kembali
  </a>
</div>

<div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm p-6">
  <h2 class="text-xl font-bold text-gray-800 dark:text-white mb-6">Informasi Transportasi</h2>
  <div class="space-y-4">
    <div class="flex justify-between border-b border-gray-200 dark:border-gray-700 pb-3">
      <span class="text-gray-500 dark:text-gray-400">Kendaraan</span>
      <span class="font-medium text-gray-800 dark:text-white">{{ $transportasi->jenis_kendaraan }}</span>
    </div>
    <div class="flex justify-between border-b border-gray-200 dark:border-gray-700 pb-3">
      <span class="text-gray-500 dark:text-gray-400">Plat Nomor</span>
      <span class="font-mono font-medium text-gray-800 dark:text-white">{{ $transportasi->plat_nomor }}</span>
    </div>
    <div class="flex justify-between border-b border-gray-200 dark:border-gray-700 pb-3">
      <span class="text-gray-500 dark:text-gray-400">Driver</span>
      <span class="font-medium text-gray-800 dark:text-white">{{ $transportasi->driver ?? '-' }}</span>
    </div>
    <div class="flex justify-between border-b border-gray-200 dark:border-gray-700 pb-3">
      <span class="text-gray-500 dark:text-gray-400">Kapasitas</span>
      <span class="font-medium text-gray-800 dark:text-white">{{ $transportasi->kapasitas ? $transportasi->kapasitas . ' Kg' : '-' }}</span>
    </div>
    <div class="flex justify-between">
      <span class="text-gray-500 dark:text-gray-400">Status</span>
      <span class="px-3 py-1 text-xs font-medium rounded-full @if($transportasi->status == 'Tersedia') bg-green-100 text-green-800 dark:bg-green-900/30 dark:text-green-400 @elseif($transportasi->status == 'Digunakan') bg-blue-100 text-blue-800 dark:bg-blue-900/30 dark:text-blue-400 @else bg-red-100 text-red-800 dark:bg-red-900/30 dark:text-red-400 @endif">
        {{ $transportasi->status }}
      </span>
    </div>
  </div>
  <div class="mt-6 flex items-center justify-end space-x-4">
    <a href="{{ route('transportasi.edit', $transportasi->id) }}" class="px-6 py-2 bg-emerald-600 hover:bg-emerald-700 text-white rounded-lg font-medium transition-colors"><i class="fas fa-edit mr-2"></i>Edit</a>
  </div>
</div>
@endsection

