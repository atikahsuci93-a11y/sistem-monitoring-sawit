@extends('layouts.dashboard')
@section('title', 'Lokasi Kebun')
@section('page_title', 'Lokasi Kebun')

@section('content')
    <div class="flex items-center justify-between mb-6">
        <div>
            <h2 class="text-2xl font-bold text-gray-800 dark:text-white">Data Lokasi Kebun</h2>
            <p class="text-gray-500 dark:text-gray-400">Kelola data lokasi kebun</p>
        </div>
        @if(auth()->user()->role === 'Admin')
            <a href="{{ route('lokasi_kebun.create') }}"
                class="bg-emerald-600 hover:bg-emerald-700 text-white px-4 py-2 rounded-lg font-medium transition-colors">
                <i class="fas fa-plus mr-2"></i>Tambah
            </a>
        @endif
    </div>

    <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm p-6 mb-6">
        <form method="GET" class="grid grid-cols-1 md:grid-cols-4 gap-4">
            <div>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama/lokasi..."
                    class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 dark:bg-gray-700 dark:text-white text-gray-900 dark:text-white">
            </div>
            <div>
                <select name="status"
                    class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-emerald-500 dark:bg-gray-700 dark:text-white text-gray-900 dark:text-white">
                    <option value="">Semua Status</option>
                    <option value="Aktif" {{ request('status') == 'Aktif' ? 'selected' : '' }}>Aktif</option>
                    <option value="Tidak Aktif" {{ request('status') == 'Tidak Aktif' ? 'selected' : '' }}>Tidak Aktif
                    </option>
                    <option value="Pemeliharaan" {{ request('status') == 'Pemeliharaan' ? 'selected' : '' }}>Pemeliharaan
                    </option>
                </select>
            </div>
            <div>
                <select name="jenis_tanaman"
                    class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-emerald-500 dark:bg-gray-700 dark:text-white text-gray-900 dark:text-white">
                    <option value="">Semua Tanaman</option>
                    <option value="Karet" {{ request('jenis_tanaman') == 'Karet' ? 'selected' : '' }}>Karet</option>
                    <option value="Kelapa Sawit" {{ request('jenis_tanaman') == 'Kelapa Sawit' ? 'selected' : '' }}>Kelapa
                        Sawit</option>
                    <option value="Kakao" {{ request('jenis_tanaman') == 'Kakao' ? 'selected' : '' }}>Kakao</option>
                    <option value="Kopi" {{ request('jenis_tanaman') == 'Kopi' ? 'selected' : '' }}>Kopi</option>
                    <option value="Teh" {{ request('jenis_tanaman') == 'Teh' ? 'selected' : '' }}>Teh</option>
                </select>
            </div>
            <div class="flex gap-2">
                <button type="submit"
                    class="flex-1 bg-emerald-600 hover:bg-emerald-700 text-white px-4 py-2 rounded-lg font-medium transition-colors">
                    <i class="fas fa-search mr-2"></i>Filter
                </button>
                <a href="{{ route('lokasi_kebun.index') }}"
                    class="bg-gray-400 hover:bg-gray-500 text-white px-4 py-2 rounded-lg font-medium transition-colors">
                    <i class="fas fa-refresh"></i>
                </a>
            </div>
        </form>
    </div>

    <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left">
                <thead class="bg-gray-50 dark:bg-gray-700">
                    <tr>
                        <th class="px-6 py-4 text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">No</th>
                        <th class="px-6 py-4 text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">Nama Kebun</th>
                        <th class="px-6 py-4 text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">Lokasi</th>
                        <th class="px-6 py-4 text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">Jenis Tanaman
                        </th>
                        <th class="px-6 py-4 text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">Luas</th>
                        <th class="px-6 py-4 text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">Status</th>
                        <th class="px-6 py-4 text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                    @forelse($lokasiKebuns as $index => $kebun)
                        <tr class="hover:bg-gray-50 dark:hover:bg-gray-700">
                            <td class="px-6 py-4 text-sm text-gray-800 dark:text-gray-200">
                                {{ $index + $lokasiKebuns->firstItem() }}</td>
                            <td class="px-6 py-4 text-sm text-gray-800 dark:text-gray-200 font-medium">
                                {{ $kebun->nama_kebun }}</td>
                            <td class="px-6 py-4 text-sm text-gray-800 dark:text-gray-200">{{ $kebun->lokasi }}</td>
                            <td class="px-6 py-4 text-sm text-gray-800 dark:text-gray-200">{{ $kebun->jenis_tanaman }}</td>
                            <td class="px-6 py-4 text-sm text-gray-800 dark:text-gray-200">
                                {{ number_format($kebun->luas, 2) }} Ha</td>
                            <td class="px-6 py-4">
                                <span
                                    class="px-3 py-1 text-xs font-medium rounded-full @if ($kebun->status == 'Aktif') bg-green-100 text-green-800 dark:bg-green-900/30 dark:text-green-400 @elseif($kebun->status == 'Tidak Aktif') bg-red-100 text-red-800 dark:bg-red-900/30 dark:text-red-400 @else bg-yellow-100 text-yellow-800 dark:bg-yellow-900/30 dark:text-yellow-400 @endif">
                                    {{ $kebun->status }}
                                </span>
                            </td>
                            <td class="px-6 py-4">
                                <div class="flex items-center space-x-2">
                                    <a href="{{ route('lokasi_kebun.show', $kebun->id) }}"
                                        class="p-2 text-blue-600 hover:bg-blue-50 dark:hover:bg-blue-900/30 rounded-lg">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    <a href="{{ route('lokasi_kebun.edit', $kebun->id) }}"
                                        class="p-2 text-emerald-600 hover:bg-emerald-50 dark:hover:bg-emerald-900/30 rounded-lg">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <form action="{{ route('lokasi_kebun.destroy', $kebun->id) }}" method="POST"
                                        class="inline form-delete">
                                        @csrf @method('DELETE')
                                        <button type="submit"
                                            class="p-2 text-red-600 hover:bg-red-50 dark:hover:bg-red-900/30 rounded-lg">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-6 py-12 text-center text-gray-500 dark:text-gray-400">Belum ada
                                data lokasi kebun</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="px-6 py-4 border-t border-gray-200 dark:border-gray-700">
            {{ $lokasiKebuns->links() }}
        </div>
    </div>
@endsection
