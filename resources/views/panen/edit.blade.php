@extends('layouts.dashboard')
@section('title', 'Edit Panen')
@section('page_title', 'Edit Panen')

@section('content')
    <div class="mb-6">
        <a href="{{ route('panen.index') }}" class="text-emerald-600 hover:text-emerald-700 font-medium flex items-center">
            <i class="fas fa-arrow-left mr-2"></i>Kembali
        </a>
    </div>

    <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm p-6">
        <h2 class="text-xl font-bold text-gray-800 dark:text-white mb-6">Edit Panen</h2>

        <form action="{{ route('panen.update', $panen->id) }}" method="POST">
            @csrf @method('PUT')
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Lokasi Kebun *</label>
                    <select name="lokasi_kebun_id" required
                        class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-emerald-500 dark:bg-gray-700 dark:text-white text-gray-900 dark:text-white">
                        @foreach ($lokasiKebuns as $kebun)
                            <option value="{{ $kebun->id }}"
                                {{ $panen->lokasi_kebun_id == $kebun->id ? 'selected' : '' }}>{{ $kebun->nama_kebun }}
                            </option>
                        @endforeach
                    </select>
                </div>

                @if (auth()->user()->role === 'Admin')
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Nama Petugas
                            *</label>
                        <select name="tenaga_pemanen_id" required
                            class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-emerald-500 dark:bg-gray-700 dark:text-white text-gray-900 dark:text-white">
                            @foreach ($tenagaPemanens as $pemanen)
                                <option value="{{ $pemanen->id }}"
                                    {{ $panen->tenaga_pemanen_id == $pemanen->id ? 'selected' : '' }}>{{ $pemanen->nama }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                @endif

                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Tanggal Panen *</label>
                    <input type="date" name="tanggal_panen"
                        value="{{ old('tanggal_panen', $panen->tanggal_panen->format('Y-m-d')) }}" required
                        class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-emerald-500 dark:bg-gray-700 dark:text-white text-gray-900 dark:text-white">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Jumlah *</label>
                    <input type="number" step="0.01" name="jumlah" value="{{ old('jumlah', $panen->jumlah) }}" required
                        class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-emerald-500 dark:bg-gray-700 dark:text-white text-gray-900 dark:text-white">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Status *</label>
                    <select name="status" required
                        class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-emerald-500 dark:bg-gray-700 dark:text-white text-gray-900 dark:text-white">
                        <option value="Proses" {{ $panen->status == 'Proses' ? 'selected' : '' }}>Proses</option>
                        <option value="Selesai" {{ $panen->status == 'Selesai' ? 'selected' : '' }}>Selesai</option>
                        <option value="Batal" {{ $panen->status == 'Batal' ? 'selected' : '' }}>Batal</option>
                    </select>
                </div>

                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Keterangan</label>
                    <textarea name="keterangan" rows="3"
                        class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-emerald-500 dark:bg-gray-700 dark:text-white text-gray-900 dark:text-white">{{ old('keterangan', $panen->keterangan) }}</textarea>
                </div>
            </div>

            <div class="mt-6 flex items-center justify-end space-x-4">
                <a href="{{ route('panen.index') }}"
                    class="px-6 py-2 border border-gray-300 dark:border-gray-600 text-gray-700 dark:text-gray-300 rounded-lg hover:bg-gray-50 dark:hover:bg-gray-700 font-medium transition-colors text-gray-900 dark:text-white">Batal</a>
                <button type="submit"
                    class="px-6 py-2 bg-emerald-600 hover:bg-emerald-700 text-white rounded-lg font-medium transition-colors">
                    <i class="fas fa-save mr-2"></i>Update
                </button>
            </div>
        </form>
    </div>
@endsection
