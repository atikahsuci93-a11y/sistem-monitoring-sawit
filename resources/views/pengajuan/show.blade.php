@extends('layouts.dashboard')
@section('title', 'Detail Pengajuan')
@section('page_title', 'Detail Pengajuan')

@section('content')
    <div class="mb-6">
        <a href="{{ route('pengajuan.index') }}"
            class="text-emerald-600 hover:text-emerald-700 font-medium flex items-center">
            <i class="fas fa-arrow-left mr-2"></i>Kembali
        </a>
    </div>

    <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm p-6">
        <h2 class="text-xl font-bold text-gray-800 dark:text-white mb-6">Informasi Pengajuan</h2>
        <div class="space-y-4">
            @if (auth()->user()->role === 'Admin')
                <div class="flex justify-between border-b border-gray-200 dark:border-gray-700 pb-3">
                    <span class="text-gray-500 dark:text-gray-400">Diajukan Oleh</span>
                    <span class="font-medium text-gray-800 dark:text-white">{{ $pengajuan->user->name }}</span>
                </div>
            @endif
            <div class="flex justify-between border-b border-gray-200 dark:border-gray-700 pb-3">
                <span class="text-gray-500 dark:text-gray-400">Judul</span>
                <span class="font-medium text-gray-800 dark:text-white">{{ $pengajuan->judul }}</span>
            </div>
            <div class="flex justify-between border-b border-gray-200 dark:border-gray-700 pb-3">
                <span class="text-gray-500 dark:text-gray-400">Kategori</span>
                <span class="font-medium text-gray-800 dark:text-white">{{ $pengajuan->kategori }}</span>
            </div>
            <div class="border-b border-gray-200 dark:border-gray-700 pb-3">
                <span class="text-gray-500 dark:text-gray-400 block mb-2">Deskripsi</span>
                <p class="text-gray-800 dark:text-white">{{ $pengajuan->deskripsi }}</p>
            </div>
            <div class="flex justify-between border-b border-gray-200 dark:border-gray-700 pb-3">
                <span class="text-gray-500 dark:text-gray-400">Tanggal Pengajuan</span>
                <span
                    class="font-medium text-gray-800 dark:text-white">{{ $pengajuan->created_at->format('d M Y H:i') }}</span>
            </div>
            <div class="flex justify-between">
                <span class="text-gray-500 dark:text-gray-400">Status</span>
                <span
                    class="px-3 py-1 text-xs font-medium rounded-full @if ($pengajuan->status == 'Pending') bg-yellow-100 text-yellow-800 dark:bg-yellow-900/30 dark:text-yellow-400 @elseif($pengajuan->status == 'Disetujui') bg-green-100 text-green-800 dark:bg-green-900/30 dark:text-green-400 @else bg-red-100 text-red-800 dark:bg-red-900/30 dark:text-red-400 @endif text-gray-900 dark:text-white">
                    {{ $pengajuan->status }}
                </span>
            </div>
        </div>
        @if (auth()->user()->role === 'Admin' && $pengajuan->status === 'Pending')
            <div class="mt-6 flex items-center justify-end space-x-4">
                <form action="{{ route('pengajuan.updateStatus', $pengajuan->id) }}" method="POST" class="inline">
                    @csrf
                    @method('PUT')
                    <input type="hidden" name="status" value="Disetujui">
                    <button type="submit"
                        class="px-6 py-2 bg-green-600 hover:bg-green-700 text-white rounded-lg font-medium transition-colors"><i
                            class="fas fa-check mr-2"></i>Setujui</button>
                </form>
                <form action="{{ route('pengajuan.updateStatus', $pengajuan->id) }}" method="POST" class="inline">
                    @csrf
                    @method('PUT')
                    <input type="hidden" name="status" value="Ditolak">
                    <button type="submit"
                        class="px-6 py-2 bg-red-600 hover:bg-red-700 text-white rounded-lg font-medium transition-colors"><i
                            class="fas fa-times mr-2"></i>Tolak</button>
                </form>
            </div>
        @endif
    </div>
@endsection
