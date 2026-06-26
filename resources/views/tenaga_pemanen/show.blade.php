@extends('layouts.dashboard')
@section('title', 'Detail Pemanen')
@section('page_title', 'Detail Pemanen')

@section('content')
<div class="mb-6">
  <a href="{{ route('tenaga_pemanen.index') }}" class="text-emerald-600 hover:text-emerald-700 font-medium flex items-center">
    <i class="fas fa-arrow-left mr-2"></i>Kembali
  </a>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
  <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm p-6">
    <h2 class="text-xl font-bold text-gray-800 dark:text-white mb-6">Informasi Pemanen</h2>
    <div class="space-y-4">
      <div class="flex justify-between border-b border-gray-200 dark:border-gray-700 pb-3">
        <span class="text-gray-500 dark:text-gray-400">Nama</span>
        <span class="font-medium text-gray-800 dark:text-white">{{ $tenagaPemanen->nama }}</span>
      </div>
      <div class="flex justify-between border-b border-gray-200 dark:border-gray-700 pb-3">
        <span class="text-gray-500 dark:text-gray-400">No KTP</span>
        <span class="font-medium text-gray-800 dark:text-white">{{ $tenagaPemanen->no_ktp ?? '-' }}</span>
      </div>
      <div class="flex justify-between border-b border-gray-200 dark:border-gray-700 pb-3">
        <span class="text-gray-500 dark:text-gray-400">Telepon</span>
        <span class="font-medium text-gray-800 dark:text-white">{{ $tenagaPemanen->no_telepon ?? '-' }}</span>
      </div>
      <div class="flex justify-between border-b border-gray-200 dark:border-gray-700 pb-3">
        <span class="text-gray-500 dark:text-gray-400">Upah/kg</span>
        <span class="font-medium text-emerald-600 dark:text-emerald-400">Rp {{ number_format($tenagaPemanen->upah_per_kg, 0, ',', '.') }}</span>
      </div>
      <div class="flex justify-between">
        <span class="text-gray-500 dark:text-gray-400">Status</span>
        <span class="px-3 py-1 text-xs font-medium rounded-full @if($tenagaPemanen->status == 'Aktif') bg-green-100 text-green-800 dark:bg-green-900/30 dark:text-green-400 @else bg-gray-100 text-gray-800 dark:bg-gray-700 dark:text-gray-300 @endif text-gray-900 dark:text-white">
          {{ $tenagaPemanen->status }}
        </span>
      </div>
    </div>
  </div>

  <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm p-6">
    <h2 class="text-xl font-bold text-gray-800 dark:text-white mb-6">Statistik</h2>
    <div class="grid grid-cols-2 gap-4">
      <div class="bg-emerald-50 dark:bg-emerald-900/20 rounded-xl p-4 text-center">
        <p class="text-3xl font-bold text-emerald-600 dark:text-emerald-400">{{ $totalPanen }}</p>
        <p class="text-sm text-gray-500 dark:text-gray-400">Total Panen</p>
      </div>
      <div class="bg-blue-50 dark:bg-blue-900/20 rounded-xl p-4 text-center">
        <p class="text-3xl font-bold text-blue-600 dark:text-blue-400">Rp {{ number_format($totalRewards, 0, ',', '.') }}</p>
        <p class="text-sm text-gray-500 dark:text-gray-400">Total Rewards</p>
      </div>
    </div>
  </div>

  <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm p-6">
    <h2 class="text-xl font-bold text-gray-800 dark:text-white mb-6">Riwayat Panen</h2>
    <div class="space-y-3 max-h-48 overflow-y-auto">
      @forelse($panens as $panen)
      <div class="flex justify-between items-center p-3 bg-gray-50 dark:bg-gray-700 rounded-lg">
        <div>
          <p class="font-medium text-gray-800 dark:text-white">{{ $panen->lokasiKebun->nama_kebun ?? '-' }}</p>
          <p class="text-xs text-gray-500 dark:text-gray-400">{{ $panen->tanggal_panen->format('d M Y') }}</p>
        </div>
        <span class="font-medium text-emerald-600 dark:text-emerald-400">{{ number_format($panen->jumlah, 0) }} {{ $panen->satuan }}</span>
      </div>
      @empty
      <p class="text-center text-gray-500 dark:text-gray-400 py-4">Belum ada riwayat</p>
      @endforelse
    </div>
  </div>
</div>

<div class="mt-6 flex items-center justify-end space-x-4">
  <a href="{{ route('tenaga_pemanen.edit', $tenagaPemanen->id) }}" class="px-6 py-2 bg-emerald-600 hover:bg-emerald-700 text-white rounded-lg font-medium transition-colors">
    <i class="fas fa-edit mr-2"></i>Edit
  </a>
</div>
@endsection

