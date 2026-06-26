@extends('layouts.dashboard')
@section('title', 'Laporan Pemanen')
@section('page_title', 'Laporan Pemanen')

@section('content')
<div class="flex items-center justify-between mb-6">
  <h2 class="text-2xl font-bold text-gray-800 dark:text-white">Laporan Pemanen</h2>
  <div class="flex items-center space-x-2">
    <a href="{{ route('export.pemanen.pdf', request()->all()) }}" class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-lg font-medium transition-colors">
      <i class="fas fa-file-pdf mr-2"></i>PDF
    </a>
    <a href="{{ route('export.pemanen.excel', request()->all()) }}" class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg font-medium transition-colors">
      <i class="fas fa-file-excel mr-2"></i>Excel
    </a>
    <button onclick="window.print()" class="bg-gray-600 hover:bg-gray-700 text-white px-4 py-2 rounded-lg font-medium transition-colors">
      <i class="fas fa-print mr-2"></i>Print
    </button>
  </div>
</div>

<div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm p-6 mb-6">
  <form method="GET" class="grid grid-cols-1 md:grid-cols-3 gap-4">
    <div>
      <select name="filter" class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-emerald-500 dark:bg-gray-700 dark:text-white text-gray-900 dark:text-white">
        <option value="daily" {{ $filter == 'daily' ? 'selected' : '' }}>Harian</option>
        <option value="monthly" {{ $filter == 'monthly' ? 'selected' : '' }}>Bulanan</option>
        <option value="yearly" {{ $filter == 'yearly' ? 'selected' : '' }}>Tahunan</option>
      </select>
    </div>
    <div>
      <select name="bulan" class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-emerald-500 dark:bg-gray-700 dark:text-white text-gray-900 dark:text-white">
        @foreach(['01'=>'Januari','02'=>'Februari','03'=>'Maret','04'=>'April','05'=>'Mei','06'=>'Juni','07'=>'Juli','08'=>'Agustus','09'=>'September','10'=>'Oktober','11'=>'November','12'=>'Desember'] as $num=>$name)
        <option value="{{ $num }}" {{ sprintf('%02d', $bulan) == $num ? 'selected' : '' }}>{{ $name }}</option>
        @endforeach
      </select>
    </div>
    <div>
      <select name="tahun" class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-emerald-500 dark:bg-gray-700 dark:text-white text-gray-900 dark:text-white">
        @for($y = date('Y'); $y >= date('Y') - 5; $y--)
        <option value="{{ $y }}" {{ $tahun == $y ? 'selected' : '' }}>{{ $y }}</option>
        @endfor
      </select>
    </div>
  </form>
</div>

<div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm overflow-hidden">
  <div class="overflow-x-auto">
    <table class="w-full text-left">
      <thead class="bg-gray-50 dark:bg-gray-700">
        <tr>
          <th class="px-4 py-3 text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">No</th>
          <th class="px-4 py-3 text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">Nama</th>
          <th class="px-4 py-3 text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">No KTP</th>
          <th class="px-4 py-3 text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">Total Panen</th>
          <th class="px-4 py-3 text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">Total Jumlah</th>
          <th class="px-4 py-3 text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">Status</th>
        </tr>
      </thead>
      <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
        @forelse($pemanens as $index => $pemanen)
        <tr class="hover:bg-gray-50 dark:hover:bg-gray-700">
          <td class="px-4 py-3 text-sm text-gray-800 dark:text-gray-200">{{ $index + 1 }}</td>
          <td class="px-4 py-3 text-sm text-gray-800 dark:text-gray-200 font-medium">{{ $pemanen->nama }}</td>
          <td class="px-4 py-3 text-sm text-gray-800 dark:text-gray-200">{{ $pemanen->no_ktp ?? '-' }}</td>
          <td class="px-4 py-3 text-sm text-gray-800 dark:text-gray-200">{{ $pemanen->total_panen }}x</td>
          <td class="px-4 py-3 text-sm text-gray-800 dark:text-gray-200">{{ number_format($pemanen->total_jumlah, 0) }} Kg</td>
          <td class="px-4 py-3">
            <span class="px-3 py-1 text-xs font-medium rounded-full @if($pemanen->status == 'Aktif') bg-green-100 text-green-800 @else bg-gray-100 text-gray-800 @endif text-gray-900 dark:text-white">
              {{ $pemanen->status }}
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

