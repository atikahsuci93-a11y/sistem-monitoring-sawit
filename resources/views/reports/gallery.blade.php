@extends('layouts.dashboard')
@section('title', 'Laporan Gallery')
@section('page_title', 'Laporan Gallery')

@section('content')
<div class="flex items-center justify-between mb-6">
  <h2 class="text-2xl font-bold text-gray-800 dark:text-white">Laporan Gallery</h2>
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
          <th class="px-4 py-3 text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">Judul</th>
          <th class="px-4 py-3 text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">Kategori</th>
          <th class="px-4 py-3 text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">Kebun</th>
          <th class="px-4 py-3 text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">Tanggal</th>
        </tr>
      </thead>
      <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
        @forelse($galleries as $index => $gallery)
        <tr class="hover:bg-gray-50 dark:hover:bg-gray-700">
          <td class="px-4 py-3 text-sm text-gray-800 dark:text-gray-200">{{ $index + 1 }}</td>
          <td class="px-4 py-3 text-sm text-gray-800 dark:text-gray-200">{{ $gallery->judul }}</td>
          <td class="px-4 py-3 text-sm text-gray-800 dark:text-gray-200">{{ $gallery->kategori }}</td>
          <td class="px-4 py-3 text-sm text-gray-800 dark:text-gray-200">{{ $gallery->lokasiKebun->nama_kebun ?? '-' }}</td>
          <td class="px-4 py-3 text-sm text-gray-800 dark:text-gray-200">{{ $gallery->tanggal ? $gallery->tanggal->format('d M Y') : '-' }}</td>
        </tr>
        @empty
        <tr><td colspan="5" class="px-4 py-12 text-center text-gray-500 dark:text-gray-400">Tidak ada data</td></tr>
        @endforelse
      </tbody>
    </table>
  </div>
</div>
@endsection

