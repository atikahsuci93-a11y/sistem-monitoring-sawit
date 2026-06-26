@extends('layouts.dashboard')
@section('title', 'Detail Karyawan')
@section('page_title', 'Detail Karyawan')

@section('content')
<div class="mb-6">
  <a href="{{ route('karyawan.index') }}" class="text-emerald-600 hover:text-emerald-700 font-medium flex items-center">
    <i class="fas fa-arrow-left mr-2"></i>Kembali
  </a>
</div>

<div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm p-6">
  <h2 class="text-xl font-bold text-gray-800 dark:text-white mb-6">Informasi Karyawan</h2>
  <div class="space-y-4">
    <div class="flex justify-between border-b border-gray-200 dark:border-gray-700 pb-3">
      <span class="text-gray-500 dark:text-gray-400">Nama</span>
      <span class="font-medium text-gray-800 dark:text-white">{{ $karyawan->nama }}</span>
    </div>
    <div class="flex justify-between border-b border-gray-200 dark:border-gray-700 pb-3">
      <span class="text-gray-500 dark:text-gray-400">No KTP</span>
      <span class="font-medium text-gray-800 dark:text-white">{{ $karyawan->no_ktp ?? '-' }}</span>
    </div>
    <div class="flex justify-between border-b border-gray-200 dark:border-gray-700 pb-3">
      <span class="text-gray-500 dark:text-gray-400">Telepon</span>
      <span class="font-medium text-gray-800 dark:text-white">{{ $karyawan->no_telepon ?? '-' }}</span>
    </div>
    <div class="flex justify-between border-b border-gray-200 dark:border-gray-700 pb-3">
      <span class="text-gray-500 dark:text-gray-400">Jabatan</span>
      <span class="px-3 py-1 bg-emerald-100 dark:bg-emerald-900/30 text-emerald-700 dark:text-emerald-400 text-sm rounded-full">{{ $karyawan->jabatan }}</span>
    </div>
    <div class="flex justify-between border-b border-gray-200 dark:border-gray-700 pb-3">
      <span class="text-gray-500 dark:text-gray-400">Tanggal Masuk</span>
      <span class="font-medium text-gray-800 dark:text-white">{{ $karyawan->tanggal_masuk ? $karyawan->tanggal_masuk->format('d M Y') : '-' }}</span>
    </div>
    <div class="flex justify-between">
      <span class="text-gray-500 dark:text-gray-400">Status</span>
      <span class="px-3 py-1 text-xs font-medium rounded-full @if($karyawan->status == 'Aktif') bg-green-100 text-green-800 dark:bg-green-900/30 dark:text-green-400 @else bg-gray-100 text-gray-800 dark:bg-gray-700 dark:text-gray-300 @endif text-gray-900 dark:text-white">
        {{ $karyawan->status }}
      </span>
    </div>
  </div>
  <div class="mt-6 flex items-center justify-end space-x-4">
    <a href="{{ route('karyawan.edit', $karyawan->id) }}" class="px-6 py-2 bg-emerald-600 hover:bg-emerald-700 text-white rounded-lg font-medium transition-colors"><i class="fas fa-edit mr-2"></i>Edit</a>
  </div>
</div>
@endsection

