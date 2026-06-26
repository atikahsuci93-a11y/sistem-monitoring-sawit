@extends('layouts.dashboard')
@section('title', 'Pengajuan')
@section('page_title', 'Pengajuan')

@section('content')
    <div class="flex items-center justify-between mb-6">
        <h2 class="text-2xl font-bold text-gray-800 dark:text-white">Data Pengajuan</h2>
        @if (auth()->user()->role === 'Pimpinan')
            <a href="{{ route('pengajuan.create') }}"
                class="bg-emerald-600 hover:bg-emerald-700 text-white px-4 py-2 rounded-lg font-medium transition-colors">
                <i class="fas fa-plus mr-2"></i>Tambah Pengajuan
            </a>
        @endif
    </div>

    <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm p-6 mb-6">
        <form method="GET" class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <select name="status"
                    class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-emerald-500 dark:bg-gray-700 dark:text-white text-gray-900">
                    <option value="">Semua Status</option>
                    <option value="Pending" {{ request('status') == 'Pending' ? 'selected' : '' }}>Pending</option>
                    <option value="Disetujui" {{ request('status') == 'Disetujui' ? 'selected' : '' }}>Disetujui</option>
                    <option value="Ditolak" {{ request('status') == 'Ditolak' ? 'selected' : '' }}>Ditolak</option>
                </select>
            </div>
            <div class="flex gap-2">
                <button type="submit"
                    class="flex-1 bg-emerald-600 hover:bg-emerald-700 text-white px-4 py-2 rounded-lg font-medium transition-colors"><i
                        class="fas fa-search"></i></button>
                <a href="{{ route('pengajuan.index') }}"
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
                        @if (auth()->user()->role === 'Admin')
                            <th class="px-4 py-3 text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">Diajukan
                                Oleh</th>
                        @endif
                        <th class="px-4 py-3 text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">Judul</th>
                        <th class="px-4 py-3 text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">Kategori</th>
                        <th class="px-4 py-3 text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">Status</th>
                        <th class="px-4 py-3 text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">Tanggal</th>
                        <th class="px-4 py-3 text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                    @forelse($pengajuans as $index => $pengajuan)
                        <tr class="hover:bg-gray-50 dark:hover:bg-gray-700">
                            <td class="px-4 py-3 text-sm text-gray-800 dark:text-gray-200">
                                {{ $index + $pengajuans->firstItem() }}</td>
                            @if (auth()->user()->role === 'Admin')
                                <td class="px-4 py-3 text-sm text-gray-800 dark:text-gray-200 font-medium">
                                    {{ $pengajuan->user->name }}</td>
                            @endif
                            <td class="px-4 py-3 text-sm text-gray-800 dark:text-gray-200 font-medium">
                                {{ $pengajuan->judul }}</td>
                            <td class="px-4 py-3 text-sm text-gray-800 dark:text-gray-200">{{ $pengajuan->kategori }}
                            </td>
                            <td class="px-4 py-3">
                                <span
                                    class="px-3 py-1 text-xs font-medium rounded-full @if ($pengajuan->status == 'Pending') bg-yellow-100 text-yellow-800 dark:bg-yellow-900/30 dark:text-yellow-400 @elseif($pengajuan->status == 'Disetujui') bg-green-100 text-green-800 dark:bg-green-900/30 dark:text-green-400 @else bg-red-100 text-red-800 dark:bg-red-900/30 dark:text-red-400 @endif text-gray-900 dark:text-white">
                                    {{ $pengajuan->status }}
                                </span>
                            </td>
                            <td class="px-4 py-3 text-sm text-gray-800 dark:text-gray-200">
                                {{ $pengajuan->created_at->format('d/m/Y H:i') }}</td>
                            <td class="px-4 py-3">
                                <div class="flex items-center space-x-2">
                                    <a href="{{ route('pengajuan.show', $pengajuan->id) }}"
                                        class="p-2 text-blue-600 hover:bg-blue-50 rounded-lg"><i class="fas fa-eye"></i></a>
                                    @if (auth()->user()->role === 'Admin' && $pengajuan->status === 'Pending')
                                        <form action="{{ route('pengajuan.updateStatus', $pengajuan->id) }}" method="POST"
                                            class="inline">
                                            @csrf
                                            @method('PUT')
                                            <input type="hidden" name="status" value="Disetujui">
                                            <button type="submit"
                                                class="p-2 text-green-600 hover:bg-green-50 rounded-lg"
                                                title="Setujui"><i class="fas fa-check"></i></button>
                                        </form>
                                        <form action="{{ route('pengajuan.updateStatus', $pengajuan->id) }}" method="POST"
                                            class="inline">
                                            @csrf
                                            @method('PUT')
                                            <input type="hidden" name="status" value="Ditolak">
                                            <button type="submit" class="p-2 text-red-600 hover:bg-red-50 rounded-lg"
                                                title="Tolak"><i class="fas fa-times"></i></button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="{{ auth()->user()->role === 'Admin' ? '7' : '6' }}"
                                class="px-4 py-12 text-center text-gray-500 dark:text-gray-400">Belum ada data pengajuan
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="px-4 py-3 border-t border-gray-200 dark:border-gray-700">{{ $pengajuans->links() }}</div>
    </div>
@endsection
