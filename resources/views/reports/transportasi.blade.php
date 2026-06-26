@extends('layouts.dashboard')
@section('title', 'Laporan Transportasi')
@section('page_title', 'Laporan Transportasi')

@section('content')
<div class="flex items-center justify-between mb-6">
  <h2 class="text-2xl font-bold text-gray-800 dark:text-white">Laporan Transportasi</h2>
  <button onclick="window.print()" class="bg-gray-600 hover:bg-gray-700 text-white px-4 py-2 rounded-lg font-medium transition-colors">
    <i class="fas fa-print mr-2"></i>Print
  </button>
</div>

<div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm overflow-hidden">
  <div class="overflow-x-auto">
    <table class="w-full text-left">
      <thead class="bg-gray-50 dark:bg-gray-700">
        <tr>
          <th class="px-4 py-3 text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">No</th>
          <th class="px-4 py-3 text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">Kendaraan</th>
          <th class="px-4 py-3 text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">Plat No</th>
          <th class="px-4 py-3 text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">Driver</th>
          <th class="px-4 py-3 text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">Total Kiriman</th>
          <th class="px-4 py-3 text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">Status</th>
        </tr>
      </thead>
      <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
        @forelse($transportasis as $index => $transport)
        <tr class="hover:bg-gray-50 dark:hover:bg-gray-700">
          <td class="px-4 py-3 text-sm text-gray-800 dark:text-gray-200">{{ $index + 1 }}</td>
          <td class="px-4 py-3 text-sm text-gray-800 dark:text-gray-200">{{ $transport->jenis_kendaraan }}</td>
          <td class="px-4 py-3 text-sm text-gray-800 dark:text-gray-200 font-mono">{{ $transport->plat_nomor }}</td>
          <td class="px-4 py-3 text-sm text-gray-800 dark:text-gray-200">{{ $transport->driver ?? '-' }}</td>
          <td class="px-4 py-3 text-sm text-gray-800 dark:text-gray-200">{{ $transport->total_pengiriman }}x</td>
          <td class="px-4 py-3">
            <span class="px-3 py-1 text-xs font-medium rounded-full @if($transport->status == 'Tersedia') bg-green-100 text-green-800 @elseif($transport->status == 'Digunakan') bg-blue-100 text-blue-800 @else bg-red-100 text-red-800 @endif">
              {{ $transport->status }}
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

