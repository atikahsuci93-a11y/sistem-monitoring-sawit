@extends('layouts.dashboard')
@section('title', 'Tracking Pemanen')
@section('page_title', 'Tracking Pemanen')

@section('content')
<div class="flex items-center justify-between mb-6">
  <div>
    <h2 class="text-2xl font-bold text-gray-800 dark:text-white">Tracking Performa Pemanen</h2>
    <p class="text-gray-500 dark:text-gray-400">Lacak performa pemanen berdasarkan periode</p>
  </div>
</div>

<div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm p-6 mb-6">
  <form method="GET" class="grid grid-cols-1 md:grid-cols-4 gap-4">
    <div>
      <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Pemanen</label>
      <select name="pemanen_id" class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-emerald-500 dark:bg-gray-700 dark:text-white text-gray-900 dark:text-white">
        <option value="">Semua Pemanen</option>
        @foreach($pemanens as $pemanen)
        <option value="{{ $pemanen->id }}" {{ request('pemanen_id') == $pemanen->id ? 'selected' : '' }}>{{ $pemanen->nama }}</option>
        @endforeach
      </select>
    </div>
    <div>
      <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Bulan</label>
      <select name="bulan" class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-emerald-500 dark:bg-gray-700 dark:text-white text-gray-900 dark:text-white">
        <option value="">Semua Bulan</option>
        @foreach(['01'=>'Januari','02'=>'Februari','03'=>'Maret','04'=>'April','05'=>'Mei','06'=>'Juni','07'=>'Juli','08'=>'Agustus','09'=>'September','10'=>'Oktober','11'=>'November','12'=>'Desember'] as $num=>$name)
        <option value="{{ $num }}" {{ (request('bulan') ?? date('m')) == $num ? 'selected' : '' }}>{{ $name }}</option>
        @endforeach
      </select>
    </div>
    <div>
      <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Tahun</label>
      <select name="tahun" class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-emerald-500 dark:bg-gray-700 dark:text-white text-gray-900 dark:text-white">
        @for($y = date('Y'); $y >= date('Y') - 5; $y--)
        <option value="{{ $y }}" {{ (request('tahun') ?? date('Y')) == $y ? 'selected' : '' }}>{{ $y }}</option>
        @endfor
      </select>
    </div>
    <div class="flex items-end gap-2">
      <button type="submit" class="flex-1 bg-emerald-600 hover:bg-emerald-700 text-white px-4 py-2 rounded-lg font-medium transition-colors"><i class="fas fa-search mr-2"></i>Filter</button>
      <a href="{{ route('tracking') }}" class="bg-gray-400 hover:bg-gray-500 text-white px-4 py-2 rounded-lg font-medium transition-colors"><i class="fas fa-refresh"></i></a>
    </div>
  </form>
</div>

@if(request('pemanen_id'))
<div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
  @php
    $selectedPemanen = $pemanens->find(request('pemanen_id'));
    $pemanenPanens = $panens->where('tenaga_pemanen_id', request('pemanen_id'));
    $totalJumlah = $pemanenPanens->sum('jumlah');
    $totalPanen = $pemanenPanens->count();
  @endphp
  <div class="bg-gradient-to-br from-emerald-500 to-green-600 rounded-xl p-6 text-white">
    <p class="text-emerald-100 text-sm font-medium">Total Panen</p>
    <p class="text-4xl font-bold mt-2">{{ $totalPanen }}x</p>
  </div>
  <div class="bg-gradient-to-br from-blue-500 to-indigo-600 rounded-xl p-6 text-white">
    <p class="text-blue-100 text-sm font-medium">Total Jumlah</p>
    <p class="text-4xl font-bold mt-2">{{ number_format($totalJumlah, 0) }} Kg</p>
  </div>
  <div class="bg-gradient-to-br from-amber-500 to-orange-600 rounded-xl p-6 text-white">
    <p class="text-amber-100 text-sm font-medium">Estimasi Upah</p>
    <p class="text-4xl font-bold mt-2">Rp {{ number_format($totalJumlah * ($selectedPemanen->upah_per_kg ?? 0), 0, ',', '.') }}</p>
  </div>
</div>
@endif

<div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm overflow-hidden">
  <div class="overflow-x-auto">
    <table class="w-full text-left">
      <thead class="bg-gray-50 dark:bg-gray-700">
        <tr>
          <th class="px-4 py-3 text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">No</th>
          <th class="px-4 py-3 text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">Tanggal</th>
          <th class="px-4 py-3 text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">Pemanen</th>
          <th class="px-4 py-3 text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">Kebun</th>
          <th class="px-4 py-3 text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">Jumlah</th>
          <th class="px-4 py-3 text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">Status</th>
        </tr>
      </thead>
      <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
        @forelse($panens as $index => $panen)
        <tr class="hover:bg-gray-50 dark:hover:bg-gray-700">
          <td class="px-4 py-3 text-sm text-gray-800 dark:text-gray-200">{{ $index + $panens->firstItem() }}</td>
          <td class="px-4 py-3 text-sm text-gray-800 dark:text-gray-200">{{ $panen->tanggal_panen->format('d M Y') }}</td>
          <td class="px-4 py-3 text-sm text-gray-800 dark:text-gray-200">{{ $panen->tenagaPemanen->nama ?? '-' }}</td>
          <td class="px-4 py-3 text-sm text-gray-800 dark:text-gray-200">{{ $panen->lokasiKebun->nama_kebun ?? '-' }}</td>
          <td class="px-4 py-3 text-sm text-gray-800 dark:text-gray-200 font-medium">{{ number_format($panen->jumlah, 2) }} {{ $panen->satuan }}</td>
          <td class="px-4 py-3">
            <span class="px-3 py-1 text-xs font-medium rounded-full @if($panen->status == 'Selesai') bg-green-100 text-green-800 dark:bg-green-900/30 dark:text-green-400 @elseif($panen->status == 'Proses') bg-yellow-100 text-yellow-800 dark:bg-yellow-900/30 dark:text-yellow-400 @else bg-red-100 text-red-800 dark:bg-red-900/30 dark:text-red-400 @endif">
              {{ $panen->status }}
            </span>
          </td>
        </tr>
        @empty
        <tr><td colspan="6" class="px-4 py-12 text-center text-gray-500 dark:text-gray-400">Tidak ada data tracking</td></tr>
        @endforelse
      </tbody>
    </table>
  </div>
  <div class="px-4 py-3 border-t border-gray-200 dark:border-gray-700">{{ $panens->links() }}</div>
</div>
@endsection

