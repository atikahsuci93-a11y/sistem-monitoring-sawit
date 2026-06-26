@extends('layouts.dashboard')
@section('title', 'Tenaga Pemanen')
@section('page_title', 'Tenaga Pemanen')

@section('content')
    <div class="flex items-center justify-between mb-6">
        <div>
            <h2 class="text-2xl font-bold text-gray-800 dark:text-white">Data Tenaga Pemanen</h2>
            <p class="text-gray-500 dark:text-gray-400">Kelola data tenaga pemanen</p>
        </div>
        <div class="flex items-center space-x-2">
            <a href="{{ route('tracking') }}"
                class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg font-medium transition-colors">
                <i class="fas fa-search mr-2"></i>Tracking
            </a>
            <a href="{{ route('tenaga_pemanen.create') }}"
                class="bg-emerald-600 hover:bg-emerald-700 text-white px-4 py-2 rounded-lg font-medium transition-colors">
                <i class="fas fa-plus mr-2"></i>Tambah
            </a>
        </div>
    </div>

    <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm p-6 mb-6">
        <form method="GET" class="grid grid-cols-1 md:grid-cols-4 gap-4">
            <div>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama/ktp..."
                    class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-emerald-500 dark:bg-gray-700 dark:text-white text-gray-900 dark:text-white">
            </div>
            <div>
                <select name="status"
                    class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-emerald-500 dark:bg-gray-700 dark:text-white text-gray-900 dark:text-white">
                    <option value="">Semua Status</option>
                    <option value="Aktif" {{ request('status') == 'Aktif' ? 'selected' : '' }}>Aktif</option>
                    <option value="Nonaktif" {{ request('status') == 'Nonaktif' ? 'selected' : '' }}>Nonaktif</option>
                    <option value="Cuti" {{ request('status') == 'Cuti' ? 'selected' : '' }}>Cuti</option>
                </select>
            </div>
            <div>
                <select name="bulan"
                    class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-emerald-500 dark:bg-gray-700 dark:text-white text-gray-900 dark:text-white">
                    <option value="">Semua Bulan</option>
                    @foreach (['01' => 'Januari', '02' => 'Februari', '03' => 'Maret', '04' => 'April', '05' => 'Mei', '06' => 'Juni', '07' => 'Juli', '08' => 'Agustus', '09' => 'September', '10' => 'Oktober', '11' => 'November', '12' => 'Desember'] as $num => $name)
                        <option value="{{ $num }}" {{ request('bulan') == $num ? 'selected' : '' }}>
                            {{ $name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="flex gap-2">
                <button type="submit"
                    class="flex-1 bg-emerald-600 hover:bg-emerald-700 text-white px-4 py-2 rounded-lg font-medium transition-colors"><i
                        class="fas fa-search"></i></button>
                <a href="{{ route('tenaga_pemanen.index') }}"
                    class="bg-gray-400 hover:bg-gray-500 text-white px-4 py-2 rounded-lg font-medium transition-colors"><i
                        class="fas fa-refresh"></i></a>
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
                        <th class="px-4 py-3 text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">Telepon</th>
                        <th class="px-4 py-3 text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">Upah/kg</th>
                        <th class="px-4 py-3 text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">Status</th>
                        <th class="px-4 py-3 text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                    @forelse($tenagaPemanens as $index => $pemanen)
                        <tr class="hover:bg-gray-50 dark:hover:bg-gray-700">
                            <td class="px-4 py-3 text-sm text-gray-800 dark:text-gray-200">
                                {{ $index + $tenagaPemanens->firstItem() }}</td>
                            <td class="px-4 py-3 text-sm text-gray-800 dark:text-gray-200 font-medium">{{ $pemanen->nama }}
                            </td>
                            <td class="px-4 py-3 text-sm text-gray-800 dark:text-gray-200">{{ $pemanen->no_ktp ?? '-' }}
                            </td>
                            <td class="px-4 py-3 text-sm text-gray-800 dark:text-gray-200">
                                {{ $pemanen->no_telepon ?? '-' }}</td>
                            <td class="px-4 py-3 text-sm text-gray-800 dark:text-gray-200">Rp
                                {{ number_format($pemanen->upah_per_kg, 0, ',', '.') }}</td>
                            <td class="px-4 py-3">
                                <span
                                    class="px-3 py-1 text-xs font-medium rounded-full @if ($pemanen->status == 'Aktif') bg-green-100 text-green-800 dark:bg-green-900/30 dark:text-green-400 @elseif($pemanen->status == 'Cuti') bg-yellow-100 text-yellow-800 dark:bg-yellow-900/30 dark:text-yellow-400 @else bg-gray-100 text-gray-800 dark:bg-gray-700 dark:text-gray-300 @endif text-gray-900 dark:text-white">
                                    {{ $pemanen->status }}
                                </span>
                            </td>
                            <td class="px-4 py-3">
                                <div class="flex items-center space-x-2">
                                    <a href="{{ route('tenaga_pemanen.show', $pemanen->id) }}"
                                        class="p-2 text-blue-600 hover:bg-blue-50 dark:hover:bg-blue-900/30 rounded-lg"><i
                                            class="fas fa-eye"></i></a>
                                    @if(auth()->user()->role === 'Admin')
                                        <a href="{{ route('tenaga_pemanen.edit', $pemanen->id) }}"
                                            class="p-2 text-emerald-600 hover:bg-emerald-50 dark:hover:bg-emerald-900/30 rounded-lg"><i
                                                class="fas fa-edit"></i></a>
                                        <form action="{{ route('tenaga_pemanen.destroy', $pemanen->id) }}" method="POST"
                                            class="inline form-delete">
                                            @csrf @method('DELETE')
                                            <button type="submit"
                                                class="p-2 text-red-600 hover:bg-red-50 dark:hover:bg-red-900/30 rounded-lg"><i
                                                    class="fas fa-trash"></i></button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-4 py-12 text-center text-gray-500 dark:text-gray-400">Belum ada
                                data tenaga pemanen</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="px-4 py-3 border-t border-gray-200 dark:border-gray-700">{{ $tenagaPemanens->links() }}</div>
    </div>
@endsection
