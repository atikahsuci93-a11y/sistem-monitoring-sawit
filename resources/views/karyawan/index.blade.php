@extends('layouts.dashboard')
@section('title', 'Karyawan')
@section('page_title', 'Karyawan')

@section('content')
    <div class="flex items-center justify-between mb-6">
        <h2 class="text-2xl font-bold text-gray-800 dark:text-white">Data Karyawan</h2>
        @if (auth()->user()->role === 'Admin')
            <a href="{{ route('karyawan.create') }}"
                class="bg-emerald-600 hover:bg-emerald-700 text-white px-4 py-2 rounded-lg font-medium transition-colors">
                <i class="fas fa-plus mr-2"></i>Tambah
            </a>
        @endif
    </div>

    <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm p-6 mb-6">
        <form method="GET" class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <div>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama atau KTP..."
                    class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-emerald-500 dark:bg-gray-700 dark:text-white text-gray-900">
            </div>
            <div>
                <select name="jabatan"
                    class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-emerald-500 dark:bg-gray-700 dark:text-white text-gray-900">
                    <option value="">Semua Jabatan</option>
                    <option value="Pimpinan" {{ request('jabatan') == 'Pimpinan' ? 'selected' : '' }}>Pimpinan</option>
                    <option value="Staf" {{ request('jabatan') == 'Staf' ? 'selected' : '' }}>Staf</option>
                </select>
            </div>
            <div class="flex gap-2">
                <button type="submit"
                    class="flex-1 bg-emerald-600 hover:bg-emerald-700 text-white px-4 py-2 rounded-lg font-medium transition-colors"><i
                        class="fas fa-search"></i></button>
                <a href="{{ route('karyawan.index') }}"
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
                        <th class="px-4 py-3 text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">Jabatan</th>
                        <th class="px-4 py-3 text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">Telepon</th>
                        <th class="px-4 py-3 text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">Status</th>
                        <th class="px-4 py-3 text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                    @forelse($karyawans as $index => $karyawan)
                        <tr class="hover:bg-gray-50 dark:hover:bg-gray-700">
                            <td class="px-4 py-3 text-sm text-gray-800 dark:text-gray-200">
                                {{ $index + $karyawans->firstItem() }}</td>
                            <td class="px-4 py-3 text-sm text-gray-800 dark:text-gray-200 font-medium">{{ $karyawan->nama }}
                            </td>
                            <td class="px-4 py-3 text-sm text-gray-800 dark:text-gray-200">{{ $karyawan->jabatan }}</td>
                            <td class="px-4 py-3 text-sm text-gray-800 dark:text-gray-200">
                                {{ $karyawan->no_telepon ?? '-' }}</td>
                            <td class="px-4 py-3">
                                <span
                                    class="px-3 py-1 text-xs font-medium rounded-full @if ($karyawan->status == 'Aktif') bg-green-100 text-green-800 dark:bg-green-900/30 dark:text-green-400 @else bg-gray-100 text-gray-800 dark:bg-gray-700 dark:text-gray-300 @endif text-gray-900 dark:text-white">
                                    {{ $karyawan->status }}
                                </span>
                            </td>
                            <td class="px-4 py-3">
                                <div class="flex items-center space-x-2">
                                    <a href="{{ route('karyawan.show', $karyawan->id) }}"
                                        class="p-2 text-blue-600 hover:bg-blue-50 rounded-lg"><i class="fas fa-eye"></i></a>
                                    @if (auth()->user()->role === 'Admin')
                                        <a href="{{ route('karyawan.edit', $karyawan->id) }}"
                                            class="p-2 text-emerald-600 hover:bg-emerald-50 rounded-lg"><i
                                                class="fas fa-edit"></i></a>
                                        <form action="{{ route('karyawan.destroy', $karyawan->id) }}" method="POST"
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
                                data karyawan</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="px-4 py-3 border-t border-gray-200 dark:border-gray-700">{{ $karyawans->links() }}</div>
    </div>
@endsection
