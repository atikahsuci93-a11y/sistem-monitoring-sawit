@extends('layouts.dashboard')
@section('title', 'Laporan Reward')
@section('page_title', 'Laporan Reward')

@section('content')
<div class="flex items-center justify-between mb-6">
  <h2 class="text-2xl font-bold text-gray-800 dark:text-white">Laporan Reward</h2>
  <button onclick="window.print()" class="bg-gray-600 hover:bg-gray-700 text-white px-4 py-2 rounded-lg font-medium transition-colors">
    <i class="fas fa-print mr-2"></i>Print
  </button>
</div>

<div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
  <div class="bg-gradient-to-br from-emerald-500 to-green-600 rounded-xl p-6 text-white">
    <p class="text-emerald-100 text-sm font-medium">Total Rewards</p>
    <p class="text-4xl font-bold mt-2">{{ $rewards->count() }}</p>
  </div>
  <div class="bg-gradient-to-br from-amber-500 to-orange-600 rounded-xl p-6 text-white">
    <p class="text-amber-100 text-sm font-medium">Total Nilai</p>
    <p class="text-4xl font-bold mt-2">Rp {{ number_format($totalNilai, 0, ',', '.') }}</p>
  </div>
</div>

<div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm overflow-hidden">
  <div class="overflow-x-auto">
    <table class="w-full text-left">
      <thead class="bg-gray-50 dark:bg-gray-700">
        <tr>
          <th class="px-4 py-3 text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">No</th>
          <th class="px-4 py-3 text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">Kode</th>
          <th class="px-4 py-3 text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">Pemanen</th>
          <th class="px-4 py-3 text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">Jenis</th>
          <th class="px-4 py-3 text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">Nilai</th>
          <th class="px-4 py-3 text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">Status</th>
        </tr>
      </thead>
      <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
        @forelse($rewards as $index => $reward)
        <tr class="hover:bg-gray-50 dark:hover:bg-gray-700">
          <td class="px-4 py-3 text-sm text-gray-800 dark:text-gray-200">{{ $index + 1 }}</td>
          <td class="px-4 py-3 text-sm text-gray-800 dark:text-gray-200 font-mono">{{ $reward->kode_kupon }}</td>
          <td class="px-4 py-3 text-sm text-gray-800 dark:text-gray-200">{{ $reward->tenagaPemanen->nama ?? '-' }}</td>
          <td class="px-4 py-3 text-sm text-gray-800 dark:text-gray-200">{{ $reward->jenis_reward }}</td>
          <td class="px-4 py-3 text-sm text-gray-800 dark:text-gray-200">Rp {{ number_format($reward->nilai_reward, 0, ',', '.') }}</td>
          <td class="px-4 py-3">
            <span class="px-3 py-1 text-xs font-medium rounded-full @if($reward->status == 'Aktif') bg-green-100 text-green-800 @else bg-gray-100 text-gray-800 @endif text-gray-900 dark:text-white">
              {{ $reward->status }}
            </span>
          </td>
        </tr>
        @empty
        <tr><td colspan="6" class="px-4 py-12 text-center text-gray-500 dark:text-gray-400">Tidak ada data</td></tr>
        @endforelse
      </tbody>
    </table>
  </div>
</div>
@endsection

