@extends('layouts.dashboard')
@section('title', 'Estimasi')
@section('page_title', 'Estimasi')

@section('content')
<div class="flex items-center justify-between mb-6">
  <h2 class="text-2xl font-bold text-gray-800 dark:text-white">Data Estimasi</h2>
  <a href="{{ route('estimasi.create') }}" class="bg-emerald-600 hover:bg-emerald-700 text-white px-4 py-2 rounded-lg font-medium transition-colors">
    <i class="fas fa-plus mr-2"></i>Tambah
  </a>
</div>

<div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm overflow-hidden">
  <div class="overflow-x-auto">
    <table class="w-full text-left">
      <thead class="bg-gray-50 dark:bg-gray-700">
        <tr>
          <th class="px-4 py-3 text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">No</th>
          <th class="px-4 py-3 text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">Tanggal</th>
          <th class="px-4 py-3 text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">Kebun</th>
          <th class="px-4 py-3 text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">Jumlah</th>
          <th class="px-4 py-3 text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">Status</th>
          <th class="px-4 py-3 text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">Aksi</th>
        </tr>
      </thead>
      <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
        @forelse($estimasis as $index => $estimasi)
        <tr class="hover:bg-gray-50 dark:hover:bg-gray-700">
          <td class="px-4 py-3 text-sm text-gray-800 dark:text-gray-200">{{ $index + $estimasis->firstItem() }}</td>
          <td class="px-4 py-3 text-sm text-gray-800 dark:text-gray-200">{{ $estimasi->tanggal_estimasi->format('d M Y') }}</td>
          <td class="px-4 py-3 text-sm text-gray-800 dark:text-gray-200">{{ $estimasi->lokasiKebun->nama_kebun ?? '-' }}</td>
          <td class="px-4 py-3 text-sm text-gray-800 dark:text-gray-200">{{ number_format($estimasi->estimasi_jumlah, 2) }} {{ $estimasi->satuan }}</td>
          <td class="px-4 py-3">
            <span class="px-3 py-1 text-xs font-medium rounded-full @if($estimasi->status == 'Diterima') bg-green-100 text-green-800 @elseif($estimasi->status == 'Menunggu') bg-yellow-100 text-yellow-800 @else bg-red-100 text-red-800 @endif">
              {{ $estimasi->status }}
            </span>
          </td>
          <td class="px-4 py-3">
            <div class="flex items-center space-x-2">
              <a href="{{ route('estimasi.show', $estimasi->id) }}" class="p-2 text-blue-600 hover:bg-blue-50 rounded-lg"><i class="fas fa-eye"></i></a>
              @if(auth()->user()->role === 'Admin')
                <a href="{{ route('estimasi.edit', $estimasi->id) }}" class="p-2 text-emerald-600 hover:bg-emerald-50 rounded-lg"><i class="fas fa-edit"></i></a>
                <form action="{{ route('estimasi.destroy', $estimasi->id) }}" method="POST" class="inline form-delete">
                  @csrf @method('DELETE')
                  <button type="submit" class="p-2 text-red-600 hover:bg-red-50 rounded-lg"><i class="fas fa-trash"></i></button>
                </form>
              @endif
            </div>
          </td>
        </tr>
        @empty
        <tr><td colspan="6" class="px-4 py-12 text-center text-gray-500 dark:text-gray-400">Belum ada data estimasi</td></tr>
        @endforelse
      </tbody>
    </table>
  </div>
  <div class="px-4 py-3 border-t border-gray-200 dark:border-gray-700">{{ $estimasis->links() }}</div>
</div>
@endsection

