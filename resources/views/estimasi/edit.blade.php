@extends('layouts.dashboard')
@section('title', 'Edit Estimasi')
@section('page_title', 'Edit Estimasi')

@section('content')
<div class="mb-6">
  <a href="{{ route('estimasi.index') }}" class="text-emerald-600 hover:text-emerald-700 font-medium flex items-center">
    <i class="fas fa-arrow-left mr-2"></i>Kembali
  </a>
</div>

<div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm p-6">
  <form action="{{ route('estimasi.update', $estimasi->id) }}" method="POST">
    @csrf @method('PUT')
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
      <div>
        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Lokasi Kebun *</label>
        <select name="lokasi_kebun_id" required class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-emerald-500 dark:bg-gray-700 dark:text-white text-gray-900 dark:text-white">
          @foreach($lokasiKebuns as $kebun)
          <option value="{{ $kebun->id }}" {{ $estimasi->lokasi_kebun_id == $kebun->id ? 'selected' : '' }}>{{ $kebun->nama_kebun }}</option>
          @endforeach
        </select>
      </div>
      <div>
        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Tanggal *</label>
        <input type="date" name="tanggal_estimasi" value="{{ old('tanggal_estimasi', $estimasi->tanggal_estimasi->format('Y-m-d')) }}" required class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-emerald-500 dark:bg-gray-700 dark:text-white text-gray-900 dark:text-white">
      </div>
      <div>
        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Jumlah *</label>
        <input type="number" step="0.01" name="estimasi_jumlah" value="{{ old('estimasi_jumlah', $estimasi->estimasi_jumlah) }}" required class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-emerald-500 dark:bg-gray-700 dark:text-white text-gray-900 dark:text-white">
      </div>
      <div>
        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Satuan *</label>
        <select name="satuan" required class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-emerald-500 dark:bg-gray-700 dark:text-white text-gray-900 dark:text-white">
          <option value="Kg" {{ $estimasi->satuan == 'Kg' ? 'selected' : '' }}>Kg</option>
          <option value="Ton" {{ $estimasi->satuan == 'Ton' ? 'selected' : '' }}>Ton</option>
        </select>
      </div>
      <div>
        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Status</label>
        <select name="status" class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-emerald-500 dark:bg-gray-700 dark:text-white text-gray-900 dark:text-white">
          <option value="Menunggu" {{ $estimasi->status == 'Menunggu' ? 'selected' : '' }}>Menunggu</option>
          <option value="Diterima" {{ $estimasi->status == 'Diterima' ? 'selected' : '' }}>Diterima</option>
          <option value="Dibatalkan" {{ $estimasi->status == 'Dibatalkan' ? 'selected' : '' }}>Dibatalkan</option>
        </select>
      </div>
      <div class="md:col-span-2">
        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Keterangan</label>
        <textarea name="keterangan" rows="3" class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-emerald-500 dark:bg-gray-700 dark:text-white text-gray-900 dark:text-white">{{ old('keterangan', $estimasi->keterangan) }}</textarea>
      </div>
    </div>
    <div class="mt-6 flex items-center justify-end space-x-4">
      <a href="{{ route('estimasi.index') }}" class="px-6 py-2 border border-gray-300 dark:border-gray-600 text-gray-700 dark:text-gray-300 rounded-lg hover:bg-gray-50 dark:hover:bg-gray-700 font-medium transition-colors text-gray-900 dark:text-white">Batal</a>
      <button type="submit" class="px-6 py-2 bg-emerald-600 hover:bg-emerald-700 text-white rounded-lg font-medium transition-colors"><i class="fas fa-save mr-2"></i>Update</button>
    </div>
  </form>
</div>
@endsection

