@extends('layouts.dashboard')
@section('title', 'Edit Reward')
@section('page_title', 'Edit Reward')

@section('content')
<div class="mb-6">
  <a href="{{ route('reward.index') }}" class="text-emerald-600 hover:text-emerald-700 font-medium flex items-center">
    <i class="fas fa-arrow-left mr-2"></i>Kembali
  </a>
</div>

<div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm p-6">
  <form action="{{ route('reward.update', $reward->id) }}" method="POST">
    @csrf @method('PUT')
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
      <div>
        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Pemanen *</label>
        <select name="tenaga_pemanen_id" required class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-emerald-500 dark:bg-gray-700 dark:text-white text-gray-900 dark:text-white">
          @foreach($pemanens as $pemanen)
          <option value="{{ $pemanen->id }}" {{ $reward->tenaga_pemanen_id == $pemanen->id ? 'selected' : '' }}>{{ $pemanen->nama }}</option>
          @endforeach
        </select>
      </div>
      <div>
        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Kode Kupon *</label>
        <input type="text" name="kode_kupon" value="{{ old('kode_kupon', $reward->kode_kupon) }}" required class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-emerald-500 dark:bg-gray-700 dark:text-white font-mono text-gray-900 dark:text-white">
      </div>
      <div>
        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Jenis Reward *</label>
        <input type="text" name="jenis_reward" value="{{ old('jenis_reward', $reward->jenis_reward) }}" required class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-emerald-500 dark:bg-gray-700 dark:text-white text-gray-900 dark:text-white">
      </div>
      <div>
        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Nilai Reward *</label>
        <input type="number" step="0.01" name="nilai_reward" value="{{ old('nilai_reward', $reward->nilai_reward) }}" required class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-emerald-500 dark:bg-gray-700 dark:text-white text-gray-900 dark:text-white">
      </div>
      <div>
        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Status</label>
        <select name="status" class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-emerald-500 dark:bg-gray-700 dark:text-white text-gray-900 dark:text-white">
          <option value="Aktif" {{ $reward->status == 'Aktif' ? 'selected' : '' }}>Aktif</option>
          <option value="Digunakan" {{ $reward->status == 'Digunakan' ? 'selected' : '' }}>Digunakan</option>
          <option value="Kadaluarsa" {{ $reward->status == 'Kadaluarsa' ? 'selected' : '' }}>Kadaluarsa</option>
        </select>
      </div>
      <div class="md:col-span-2">
        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Keterangan</label>
        <textarea name="keterangan" rows="3" class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-emerald-500 dark:bg-gray-700 dark:text-white text-gray-900 dark:text-white">{{ old('keterangan', $reward->keterangan) }}</textarea>
      </div>
    </div>
    <div class="mt-6 flex items-center justify-end space-x-4">
      <a href="{{ route('reward.index') }}" class="px-6 py-2 border border-gray-300 dark:border-gray-600 text-gray-700 dark:text-gray-300 rounded-lg hover:bg-gray-50 dark:hover:bg-gray-700 font-medium transition-colors text-gray-900 dark:text-white">Batal</a>
      <button type="submit" class="px-6 py-2 bg-emerald-600 hover:bg-emerald-700 text-white rounded-lg font-medium transition-colors"><i class="fas fa-save mr-2"></i>Update</button>
    </div>
  </form>
</div>
@endsection

