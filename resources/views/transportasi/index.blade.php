@extends('layouts.dashboard')
@section('title', 'Transportasi')
@section('page_title', 'Transportasi')

@section('content')
    <div class="flex items-center justify-between mb-6">
        <h2 class="text-2xl font-bold text-gray-800 dark:text-white">Data Transportasi</h2>
        @if (auth()->user()->role === 'Admin')
            <a href="{{ route('transportasi.create') }}"
                class="bg-emerald-600 hover:bg-emerald-700 text-white px-4 py-2 rounded-lg font-medium transition-colors">
                <i class="fas fa-plus mr-2"></i>Tambah
            </a>
        @endif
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
                        <th class="px-4 py-3 text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">Status</th>
                        <th class="px-4 py-3 text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                    @forelse($transportasis as $index => $transport)
                        <tr class="hover:bg-gray-50 dark:hover:bg-gray-700">
                            <td class="px-4 py-3 text-sm text-gray-800 dark:text-gray-200">
                                {{ $index + $transportasis->firstItem() }}</td>
                            <td class="px-4 py-3 text-sm text-gray-800 dark:text-gray-200">{{ $transport->jenis_kendaraan }}
                            </td>
                            <td class="px-4 py-3 text-sm text-gray-800 dark:text-gray-200 font-mono">
                                {{ $transport->plat_nomor }}</td>
                            <td class="px-4 py-3 text-sm text-gray-800 dark:text-gray-200">{{ $transport->driver ?? '-' }}
                            </td>
                            <td class="px-4 py-3">
                                <span
                                    class="px-3 py-1 text-xs font-medium rounded-full @if ($transport->status == 'Tersedia') bg-green-100 text-green-800 dark:bg-green-900/30 dark:text-green-400 @elseif($transport->status == 'Digunakan') bg-blue-100 text-blue-800 dark:bg-blue-900/30 dark:text-blue-400 @else bg-red-100 text-red-800 dark:bg-red-900/30 dark:text-red-400 @endif">
                                    {{ $transport->status }}
                                </span>
                            </td>
                            <td class="px-4 py-3">
                                <div class="flex items-center space-x-2">
                                    <a href="{{ route('transportasi.show', $transport->id) }}"
                                        class="p-2 text-blue-600 hover:bg-blue-50 rounded-lg"><i class="fas fa-eye"></i></a>
                                    @if (auth()->user()->role === 'Admin')
                                        <a href="{{ route('transportasi.edit', $transport->id) }}"
                                            class="p-2 text-emerald-600 hover:bg-emerald-50 rounded-lg"><i
                                                class="fas fa-edit"></i></a>
                                        <form action="{{ route('transportasi.destroy', $transport->id) }}" method="POST"
                                            class="inline form-delete">
                                            @csrf @method('DELETE')
                                            <button type="submit" class="p-2 text-red-600 hover:bg-red-50 rounded-lg"><i
                                                    class="fas fa-trash"></i></button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-4 py-12 text-center text-gray-500 dark:text-gray-400">Belum ada
                                data transportasi</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="px-4 py-3 border-t border-gray-200 dark:border-gray-700">{{ $transportasis->links() }}</div>
    </div>
@endsection
