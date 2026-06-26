@extends('layouts.dashboard')
@section('title', 'Detail Estimasi')
@section('page_title', 'Detail Estimasi')

@section('content')
<div class="mb-6">
  <a href="{{ route('estimasi.index') }}" class="text-emerald-600 hover:text-emerald-700 font-medium flex items-center">
    <i class="fas fa-arrow-left mr-2"></i>Kembali
  </a>
</div>

<div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm p-6">
  <h2 class="text-xl font-bold text-gray-800 dark:text-white mb-6">Informasi Estimasi</h2>
  <div class="space-y-4">
    <div class="flex justify-between border-b border-gray-200 dark:border-gray-700 pb-3">
      <span class="text-gray-500 dark:text-gray-400">Tanggal</span>
      <span class="font-medium text-gray-800 dark:text-white">{{ $estimasi->tanggal_estimasi->format('d M Y') }}</span>
    </div>
    <div class="flex justify-between border-b border-gray-200 dark:border-gray-700 pb-3">
      <span class="text-gray-500 dark:text-gray-400">Kebun</span>
      <span class="font-medium text-gray-800 dark:text-white">{{ $estimasi->lokasiKebun->nama_kebun ?? '-' }}</span>
    </div>
    <div class="flex justify-between border-b border-gray-200 dark:border-gray-700 pb-3">
      <span class="text-gray-500 dark:text-gray-400">Jumlah</span>
      <span class="font-medium text-gray-800 dark:text-white">{{ number_format($estimasi->estimasi_jumlah, 2) }} {{ $estimasi->satuan }}</span>
    </div>
    <div class="flex justify-between">
      <span class="text-gray-500 dark:text-gray-400">Status</span>
      <span class="px-3 py-1 text-xs font-medium rounded-full @if($estimasi->status == 'Diterima') bg-green-100 text-green-800 @elseif($estimasi->status == 'Menunggu') bg-yellow-100 text-yellow-800 @else bg-red-100 text-red-800 @endif">
        {{ $estimasi->status }}
      </span>
    </div>
  </div>
  <div class="mt-6 flex items-center justify-end space-x-4">
    <a href="{{ route('estimasi.edit', $estimasi->id) }}" class="px-6 py-2 bg-emerald-600 hover:bg-emerald-700 text-white rounded-lg font-medium transition-colors"><i class="fas fa-edit mr-2"></i>Edit</a>
  </div>
</div>
@endsection

