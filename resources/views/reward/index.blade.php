@extends('layouts.dashboard')
@section('title', 'Rewards')
@section('page_title', 'Rewards')

@section('content')
    <div class="flex items-center justify-between mb-6">
        <h2 class="text-2xl font-bold text-gray-800 dark:text-white">
            @if (auth()->user()->role === 'Karyawan') Kupon Saya @else Data Rewards @endif
        </h2>
        @if (auth()->user()->role === 'Admin')
            <a href="{{ route('reward.create') }}"
                class="bg-emerald-600 hover:bg-emerald-700 text-white px-4 py-2 rounded-lg font-medium transition-colors">
                <i class="fas fa-plus mr-2"></i>Tambah
            </a>
        @endif
    </div>

    @if (auth()->user()->role === 'Karyawan')
        <!-- Petunjuk Klaim Hadiah -->
        <div class="bg-blue-50 dark:bg-blue-900/30 border border-blue-200 dark:border-blue-700 rounded-xl p-6 mb-6">
            <div class="flex items-start space-x-3">
                <div class="flex-shrink-0">
                    <i class="fas fa-info-circle text-blue-600 dark:text-blue-400 text-2xl"></i>
                </div>
                <div>
                    <h4 class="font-semibold text-blue-900 dark:text-blue-100 mb-2">Petunjuk Klaim Hadiah</h4>
                    <p class="text-blue-800 dark:text-blue-200 text-sm">
                        Tunjukkan kode kupon di atas kepada Admin di kantor untuk mencairkan hadiah fisik Anda secara langsung.
                        Pastikan kode kupon Anda masih berstatus "Aktif" dan belum kadaluarsa.
                    </p>
                </div>
            </div>
        </div>
    @endif

    @if (auth()->user()->role === 'Admin')
        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm p-6 mb-6">
            <h3 class="text-lg font-semibold text-gray-800 dark:text-white mb-4">Validasi / Cairkan Kupon</h3>
            <form method="POST" action="{{ route('reward.klaim') }}" class="grid grid-cols-1 md:grid-cols-3 gap-4">
                @csrf
                <div class="md:col-span-2">
                    <input type="text" name="kode_kupon" required placeholder="Masukkan kode kupon..."
                        class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-emerald-500 dark:bg-gray-700 dark:text-white text-gray-900 font-mono">
                </div>
                <button type="submit"
                    class="bg-emerald-600 hover:bg-emerald-700 text-white px-4 py-2 rounded-lg font-medium transition-colors">
                    <i class="fas fa-check-circle mr-2"></i>Verifikasi & Cairkan
                </button>
            </form>
        </div>

        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm p-6 mb-6">
            <form method="GET" class="grid grid-cols-1 md:grid-cols-4 gap-4">
                <div>
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari kode/nama..."
                        class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-emerald-500 dark:bg-gray-700 dark:text-white text-gray-900 dark:text-white">
                </div>
                <div>
                    <select name="status"
                        class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-emerald-500 dark:bg-gray-700 dark:text-white text-gray-900 dark:text-white">
                        <option value="">Semua Status</option>
                        <option value="Aktif" {{ request('status') == 'Aktif' ? 'selected' : '' }}>Aktif</option>
                        <option value="Digunakan" {{ request('status') == 'Digunakan' ? 'selected' : '' }}>Digunakan</option>
                        <option value="Kadaluarsa" {{ request('status') == 'Kadaluarsa' ? 'selected' : '' }}>Kadaluarsa</option>
                    </select>
                </div>
                <div>
                    <select name="tenaga_pemanen_id"
                        class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-emerald-500 dark:bg-gray-700 dark:text-white text-gray-900 dark:text-white">
                        <option value="">Semua Pemanen</option>
                        @foreach ($pemanens as $pemanen)
                            <option value="{{ $pemanen->id }}" {{ request('tenaga_pemanen_id') == $pemanen->id ? 'selected' : '' }}>
                                {{ $pemanen->nama }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="flex gap-2">
                    <button type="submit"
                        class="flex-1 bg-emerald-600 hover:bg-emerald-700 text-white px-4 py-2 rounded-lg font-medium transition-colors"><i
                            class="fas fa-search"></i></button>
                    <a href="{{ route('reward.index') }}"
                        class="bg-gray-400 hover:bg-gray-500 text-white px-4 py-2 rounded-lg font-medium transition-colors"><i
                            class="fas fa-refresh"></i></a>
                </div>
            </form>
        </div>
    @else
        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm p-6 mb-6">
            <form method="GET" class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <select name="status"
                        class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-emerald-500 dark:bg-gray-700 dark:text-white text-gray-900 dark:text-white">
                        <option value="">Semua Status</option>
                        <option value="Aktif" {{ request('status') == 'Aktif' ? 'selected' : '' }}>Aktif</option>
                        <option value="Digunakan" {{ request('status') == 'Digunakan' ? 'selected' : '' }}>Digunakan</option>
                        <option value="Kadaluarsa" {{ request('status') == 'Kadaluarsa' ? 'selected' : '' }}>Kadaluarsa</option>
                    </select>
                </div>
                <div class="flex gap-2">
                    <button type="submit"
                        class="flex-1 bg-emerald-600 hover:bg-emerald-700 text-white px-4 py-2 rounded-lg font-medium transition-colors"><i
                            class="fas fa-filter"></i>Filter</button>
                    <a href="{{ route('reward.index') }}"
                        class="bg-gray-400 hover:bg-gray-500 text-white px-4 py-2 rounded-lg font-medium transition-colors"><i
                            class="fas fa-refresh"></i></a>
                </div>
            </form>
        </div>
    @endif

    @if (auth()->user()->role === 'Admin')
        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left">
                    <thead class="bg-gray-50 dark:bg-gray-700">
                        <tr>
                            <th class="px-4 py-3 text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">No</th>
                            <th class="px-4 py-3 text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">Kode Kupon</th>
                            <th class="px-4 py-3 text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">Pemanen</th>
                            <th class="px-4 py-3 text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">Jenis</th>
                            <th class="px-4 py-3 text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">Nilai</th>
                            <th class="px-4 py-3 text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">Tanggal</th>
                            <th class="px-4 py-3 text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">Expired</th>
                            <th class="px-4 py-3 text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">Status</th>
                            <th class="px-4 py-3 text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                        @forelse($rewards as $index => $reward)
                            <tr class="hover:bg-gray-50 dark:hover:bg-gray-700">
                                <td class="px-4 py-3 text-sm text-gray-800 dark:text-gray-200">
                                    {{ $index + $rewards->firstItem() }}</td>
                                <td class="px-4 py-3 text-sm text-gray-800 dark:text-gray-200 font-mono">
                                    {{ $reward->kode_kupon }}</td>
                                <td class="px-4 py-3 text-sm text-gray-800 dark:text-gray-200">
                                    {{ $reward->tenagaPemanen->nama ?? '-' }}</td>
                                <td class="px-4 py-3 text-sm text-gray-800 dark:text-gray-200">{{ $reward->jenis_reward }}</td>
                                <td class="px-4 py-3 text-sm text-gray-800 dark:text-gray-200">Rp
                                    {{ number_format($reward->nilai_reward, 0, ',', '.') }}</td>
                                <td class="px-4 py-3 text-sm text-gray-800 dark:text-gray-200">{{ $reward->tanggal_reward ? \Carbon\Carbon::parse($reward->tanggal_reward)->format('d/m/Y') : '-' }}</td>
                                <td class="px-4 py-3 text-sm text-gray-800 dark:text-gray-200">{{ $reward->tanggal_expired ? \Carbon\Carbon::parse($reward->tanggal_expired)->format('d/m/Y') : '-' }}</td>
                                <td class="px-4 py-3">
                                    <span
                                        class="px-3 py-1 text-xs font-medium rounded-full @if ($reward->status == 'Aktif') bg-green-100 text-green-800 dark:bg-green-900/30 dark:text-green-400 @elseif($reward->status == 'Digunakan') bg-blue-100 text-blue-800 dark:bg-blue-900/30 dark:text-blue-400 @else bg-gray-100 text-gray-800 dark:bg-gray-700 dark:text-gray-300 @endif text-gray-900 dark:text-white">
                                        {{ $reward->status }}
                                    </span>
                                </td>
                                <td class="px-4 py-3">
                                    <div class="flex items-center space-x-2">
                                        <a href="{{ route('reward.show', $reward->id) }}"
                                            class="p-2 text-blue-600 hover:bg-blue-50 dark:hover:bg-blue-900/30 rounded-lg"><i
                                                class="fas fa-eye"></i></a>
                                        <a href="{{ route('reward.edit', $reward->id) }}"
                                            class="p-2 text-emerald-600 hover:bg-emerald-50 dark:hover:bg-emerald-900/30 rounded-lg"><i
                                                class="fas fa-edit"></i></a>
                                        <form action="{{ route('reward.destroy', $reward->id) }}" method="POST"
                                            class="inline form-delete">
                                            @csrf @method('DELETE')
                                            <button type="submit"
                                                class="p-2 text-red-600 hover:bg-red-50 dark:hover:bg-red-900/30 rounded-lg"><i
                                                    class="fas fa-trash"></i></button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="9" class="px-4 py-12 text-center text-gray-500 dark:text-gray-400">Belum ada
                                    data rewards</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="px-4 py-3 border-t border-gray-200 dark:border-gray-700">{{ $rewards->links() }}</div>
        </div>
    @else
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @forelse($rewards as $reward)
                <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm overflow-hidden border border-gray-200 dark:border-gray-700">
                    <div class="p-6">
                        <div class="flex justify-between items-start mb-4">
                            <div>
                                <p class="text-xs text-gray-500 dark:text-gray-400 uppercase">Kode Kupon</p>
                                <p class="font-mono text-xl font-bold text-gray-800 dark:text-white">{{ $reward->kode_kupon }}</p>
                            </div>
                            <span
                                class="px-3 py-1 text-xs font-medium rounded-full @if ($reward->status == 'Aktif') bg-green-100 text-green-800 dark:bg-green-900/30 dark:text-green-400 @elseif($reward->status == 'Digunakan') bg-blue-100 text-blue-800 dark:bg-blue-900/30 dark:text-blue-400 @else bg-gray-100 text-gray-800 dark:bg-gray-700 dark:text-gray-300 @endif text-gray-900 dark:text-white">
                                {{ $reward->status }}
                            </span>
                        </div>
                        <h3 class="text-lg font-semibold text-gray-800 dark:text-white mb-2">{{ $reward->jenis_reward }}</h3>
                        <p class="text-3xl font-bold text-emerald-600 dark:text-emerald-400 mb-4">Rp
                            {{ number_format($reward->nilai_reward, 0, ',', '.') }}</p>
                        <div class="space-y-2">
                            <div class="flex justify-between text-sm">
                                <span class="text-gray-500 dark:text-gray-400">Tanggal Diberikan</span>
                                <span class="text-gray-800 dark:text-white">{{ $reward->tanggal_reward ? \Carbon\Carbon::parse($reward->tanggal_reward)->format('d/m/Y') : '-' }}</span>
                            </div>
                            <div class="flex justify-between text-sm">
                                <span class="text-gray-500 dark:text-gray-400">Tanggal Kadaluarsa</span>
                                <span class="text-gray-800 dark:text-white">{{ $reward->tanggal_expired ? \Carbon\Carbon::parse($reward->tanggal_expired)->format('d/m/Y') : '-' }}</span>
                            </div>
                        </div>
                        @if ($reward->keterangan)
                            <div class="mt-4 pt-4 border-t border-gray-200 dark:border-gray-700">
                                <p class="text-xs text-gray-500 dark:text-gray-400">Keterangan</p>
                                <p class="text-sm text-gray-800 dark:text-white">{{ $reward->keterangan }}</p>
                            </div>
                        @endif
                    </div>
                    <div class="px-6 py-4 bg-gray-50 dark:bg-gray-700">
                        <a href="{{ route('reward.show', $reward->id) }}"
                            class="w-full block text-center text-emerald-600 hover:text-emerald-700 font-medium transition-colors">
                            <i class="fas fa-eye mr-2"></i>Detail
                        </a>
                    </div>
                </div>
            @empty
                <div class="col-span-full">
                    <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm p-12 text-center">
                        <i class="fas fa-gift text-gray-300 dark:text-gray-600 text-6xl mb-4"></i>
                        <p class="text-gray-500 dark:text-gray-400">Belum ada kupon reward</p>
                    </div>
                </div>
            @endforelse
        </div>
        <div class="mt-6">
            {{ $rewards->links() }}
        </div>
    @endif
@endsection
