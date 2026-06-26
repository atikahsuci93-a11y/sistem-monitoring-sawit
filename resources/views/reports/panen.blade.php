@extends('layouts.dashboard')
@section('title', 'Laporan Panen')
@section('page_title', 'Laporan Panen')

@section('content')
    <div class="flex items-center justify-between mb-6">
        <h2 class="text-2xl font-bold text-gray-800 dark:text-white">Laporan Panen</h2>
        <div class="flex items-center space-x-2">
            <a href="{{ route('export.panen.pdf', request()->all()) }}"
                class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-lg font-medium transition-colors">
                <i class="fas fa-file-pdf mr-2"></i>PDF
            </a>
            <a href="{{ route('export.panen.excel', request()->all()) }}"
                class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg font-medium transition-colors">
                <i class="fas fa-file-excel mr-2"></i>Excel
            </a>
            <button onclick="window.print()"
                class="bg-gray-600 hover:bg-gray-700 text-white px-4 py-2 rounded-lg font-medium transition-colors">
                <i class="fas fa-print mr-2"></i>Print
            </button>
        </div>
    </div>

    <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm p-6 mb-6">
        <form method="GET" class="grid grid-cols-1 md:grid-cols-5 gap-4">
            <div>
                <select name="filter"
                    class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-emerald-500 dark:bg-gray-700 dark:text-white text-gray-900 dark:text-white">
                    <option value="daily" {{ $filter == 'daily' ? 'selected' : '' }}>Harian</option>
                    <option value="monthly" {{ $filter == 'monthly' ? 'selected' : '' }}>Bulanan</option>
                    <option value="yearly" {{ $filter == 'yearly' ? 'selected' : '' }}>Tahunan</option>
                </select>
            </div>
            <div>
                <select name="bulan"
                    class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-emerald-500 dark:bg-gray-700 dark:text-white text-gray-900 dark:text-white">
                    @foreach (['01' => 'Januari', '02' => 'Februari', '03' => 'Maret', '04' => 'April', '05' => 'Mei', '06' => 'Juni', '07' => 'Juli', '08' => 'Agustus', '09' => 'September', '10' => 'Oktober', '11' => 'November', '12' => 'Desember'] as $num => $name)
                        <option value="{{ $num }}" {{ sprintf('%02d', $bulan) == $num ? 'selected' : '' }}>
                            {{ $name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <select name="tahun"
                    class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-emerald-500 dark:bg-gray-700 dark:text-white text-gray-900 dark:text-white">
                    @for ($y = date('Y'); $y >= date('Y') - 5; $y--)
                        <option value="{{ $y }}" {{ $tahun == $y ? 'selected' : '' }}>{{ $y }}
                        </option>
                    @endfor
                </select>
            </div>
            <div>
                <select name="lokasi_kebun_id"
                    class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-emerald-500 dark:bg-gray-700 dark:text-white text-gray-900 dark:text-white">
                    <option value="">Semua Kebun</option>
                    @foreach ($lokasiKebuns as $kebun)
                        <option value="{{ $kebun->id }}"
                            {{ request('lokasi_kebun_id') == $kebun->id ? 'selected' : '' }}>{{ $kebun->nama_kebun }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="flex gap-2">
                <button type="submit"
                    class="flex-1 bg-emerald-600 hover:bg-emerald-700 text-white px-4 py-2 rounded-lg font-medium transition-colors"><i
                        class="fas fa-search"></i></button>
                <a href="{{ route('reports.panen') }}"
                    class="bg-gray-400 hover:bg-gray-500 text-white px-4 py-2 rounded-lg font-medium transition-colors"><i
                        class="fas fa-refresh"></i></a>
            </div>
        </form>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
        <div class="bg-gradient-to-br from-emerald-500 to-green-600 rounded-xl p-6 text-white">
            <p class="text-emerald-100 text-sm font-medium">Total Panen</p>
            <p class="text-4xl font-bold mt-2">{{ $panens->count() }}x</p>
        </div>
        <div class="bg-gradient-to-br from-blue-500 to-indigo-600 rounded-xl p-6 text-white">
            <p class="text-blue-100 text-sm font-medium">Total Jumlah</p>
            <p class="text-4xl font-bold mt-2">{{ number_format($totalJumlah, 0) }} Kg</p>
        </div>
        <div class="bg-gradient-to-br from-amber-500 to-orange-600 rounded-xl p-6 text-white">
            <p class="text-amber-100 text-sm font-medium">Total Berat</p>
            <p class="text-4xl font-bold mt-2">{{ number_format($totalBerat ?? 0, 0) }} Kg</p>
        </div>
    </div>

    <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left">
                <thead class="bg-gray-50 dark:bg-gray-700">
                    <tr>
                        <th class="px-4 py-3 text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">No</th>
                        <th class="px-4 py-3 text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">Tanggal</th>
                        <th class="px-4 py-3 text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">Kebun</th>
                        <th class="px-4 py-3 text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">Pemanen</th>
                        <th class="px-4 py-3 text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">Jumlah</th>
                        <th class="px-4 py-3 text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                    @forelse($panens as $index => $panen)
                        <tr class="hover:bg-gray-50 dark:hover:bg-gray-700">
                            <td class="px-4 py-3 text-sm text-gray-800 dark:text-gray-200">{{ $index + 1 }}</td>
                            <td class="px-4 py-3 text-sm text-gray-800 dark:text-gray-200">
                                {{ $panen->tanggal_panen->format('d M Y') }}</td>
                            <td class="px-4 py-3 text-sm text-gray-800 dark:text-gray-200">
                                {{ $panen->lokasiKebun->nama_kebun ?? '-' }}</td>
                            <td class="px-4 py-3 text-sm text-gray-800 dark:text-gray-200">
                                {{ $panen->tenagaPemanen->karyawan->nama ?? '-' }}</td>
                            <td class="px-4 py-3 text-sm text-gray-800 dark:text-gray-200">
                                {{ number_format($panen->jumlah, 2) }} {{ $panen->satuan }}</td>
                            <td class="px-4 py-3">
                                <span
                                    class="px-3 py-1 text-xs font-medium rounded-full @if ($panen->status == 'Selesai') bg-green-100 text-green-800 @elseif($panen->status == 'Proses') bg-yellow-100 text-yellow-800 @else bg-red-100 text-red-800 @endif">
                                    {{ $panen->status }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-4 py-12 text-center text-gray-500 dark:text-gray-400">Tidak ada
                                data</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <style>
        @media print {

            .sidebar,
            header,
            .mb-6 form,
            button,
            a {
                display: none !important;
            }

            .bg-white {
                box-shadow: none !important;
            }
        }
    </style>
@endsection
