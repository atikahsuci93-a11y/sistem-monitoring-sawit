@extends('layouts.dashboard')
@section('title', 'Detail Panen')
@section('page_title', 'Detail Panen')

@section('content')
    <div class="mb-6">
        <a href="{{ route('panen.index') }}" class="text-emerald-600 hover:text-emerald-700 font-medium flex items-center">
            <i class="fas fa-arrow-left mr-2"></i>Kembali
        </a>
    </div>

    <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm p-6">
        <h2 class="text-xl font-bold text-gray-800 dark:text-white mb-6">Informasi Panen</h2>
        <div class="space-y-4">
            <div class="flex justify-between border-b border-gray-200 dark:border-gray-700 pb-3">
                <span class="text-gray-500 dark:text-gray-400">Tanggal Panen</span>
                <span class="font-medium text-gray-800 dark:text-white">{{ $panen->tanggal_panen->format('d M Y') }}</span>
            </div>
            <div class="flex justify-between border-b border-gray-200 dark:border-gray-700 pb-3">
                <span class="text-gray-500 dark:text-gray-400">Lokasi Kebun</span>
                <span class="font-medium text-gray-800 dark:text-white">{{ $panen->lokasiKebun->nama_kebun ?? '-' }}</span>
            </div>
            <div class="flex justify-between border-b border-gray-200 dark:border-gray-700 pb-3">
                <span class="text-gray-500 dark:text-gray-400">Tenaga Pemanen</span>
                <span class="font-medium text-gray-800 dark:text-white">{{ $panen->tenagaPemanen->nama ?? '-' }}</span>
            </div>
            <div class="flex justify-between border-b border-gray-200 dark:border-gray-700 pb-3">
                <span class="text-gray-500 dark:text-gray-400">Jumlah</span>
                <span class="font-medium text-gray-800 dark:text-white">{{ number_format($panen->jumlah, 2) }}
                    {{ $panen->satuan }}</span>
            </div>
            <div class="flex justify-between border-b border-gray-200 dark:border-gray-700 pb-3">
                <span class="text-gray-500 dark:text-gray-400">Berat Total</span>
                <span
                    class="font-medium text-gray-800 dark:text-white">{{ $panen->berat_total ? number_format($panen->berat_total, 2) . ' Kg' : '-' }}</span>
            </div>
            <div class="flex justify-between border-b border-gray-200 dark:border-gray-700 pb-3">
                <span class="text-gray-500 dark:text-gray-400">Transportasi</span>
                <span class="font-medium text-gray-800 dark:text-white">{{ $panen->transportasi->jenis_kendaraan ?? '-' }}
                    ({{ $panen->transportasi->plat_nomor ?? '-' }})</span>
            </div>
            <div class="flex justify-between">
                <span class="text-gray-500 dark:text-gray-400">Status</span>
                <span
                    class="px-3 py-1 text-xs font-medium rounded-full @if ($panen->status == 'Selesai') bg-green-100 text-green-800 dark:bg-green-900/30 dark:text-green-400 @elseif($panen->status == 'Proses') bg-yellow-100 text-yellow-800 dark:bg-yellow-900/30 dark:text-yellow-400 @else bg-red-100 text-red-800 dark:bg-red-900/30 dark:text-red-400 @endif">
                    {{ $panen->status }}
                </span>
            </div>
        </div>
        @if ($panen->keterangan)
            <div class="mt-4 pt-4 border-t border-gray-200 dark:border-gray-700">
                <p class="text-gray-500 dark:text-gray-400 text-sm">Keterangan:</p>
                <p class="text-gray-800 dark:text-white mt-1">{{ $panen->keterangan }}</p>
            </div>
        @endif
    </div>

    <div class="mt-6 flex items-center justify-end space-x-4">
        <a href="{{ route('panen.edit', $panen->id) }}"
            class="px-6 py-2 bg-emerald-600 hover:bg-emerald-700 text-white rounded-lg font-medium transition-colors">
            <i class="fas fa-edit mr-2"></i>Edit
        </a>
    </div>
@endsection
