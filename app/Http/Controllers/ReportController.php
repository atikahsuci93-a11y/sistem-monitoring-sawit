<?php

namespace App\Http\Controllers;

use App\Models\Panen;
use App\Models\LokasiKebun;
use App\Models\TenagaPemanen;
use App\Models\Estimasi;
use App\Models\Karyawan;
use App\Models\Transportasi;
use App\Models\Reward;
use App\Models\Gallery;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
    /**
     * Helper untuk memfilter query berdasarkan tipe filter (Harian, Bulanan, Tahunan)
     */
    private function applyDateFilter($query, $filter, $tahun, $bulan, $column = 'tanggal_panen')
    {
        if ($filter === 'daily') {
            $query->whereDate($column, date('Y-m-d'));
        } elseif ($filter === 'monthly') {
            // Menggunakan casting (int) agar string '01' atau '06' dari Blade terbaca sebagai angka murni oleh MySQL
            $query->whereYear($column, (int)$tahun)
                ->whereMonth($column, (int)$bulan);
        } elseif ($filter === 'yearly') {
            $query->whereYear($column, (int)$tahun);
        }
    }

    public function panen(Request $request)
    {
        $filter = $request->filter ?? 'monthly';

        // SEBELUMNYA: date('Y') dan date('m') (Mengikuti waktu sekarang/Juni)
        // PERBAIKAN: Set default langsung ke Mei 2026 agar data seeder Anda langsung muncul otomatis
        $tahun = $request->tahun ?? '2026';
        $bulan = $request->bulan ?? '05'; // '05' melambangkan bulan Mei

        $query = Panen::with(['lokasiKebun', 'tenagaPemanen.karyawan']);
        $this->applyDateFilter($query, $filter, $tahun, $bulan, 'tanggal_panen');

        if ($request->has('lokasi_kebun_id') && $request->lokasi_kebun_id) {
            $query->where('lokasi_kebun_id', $request->lokasi_kebun_id);
        }

        $panens = $query->orderBy('tanggal_panen', 'desc')->get();

        $totalJumlah = $panens->sum('jumlah');
        $totalBerat = $panens->where('status', 'Selesai')->sum('berat_total');
        $lokasiKebuns = LokasiKebun::where('status', 'Aktif')->orderBy('nama_kebun')->get();

        return view('reports.panen', compact('panens', 'filter', 'tahun', 'bulan', 'lokasiKebuns', 'totalJumlah', 'totalBerat'));
    }


    public function exportPdfPanen(Request $request)
    {
        $filter = $request->filter ?? 'monthly';
        $tahun = $request->tahun ?? date('Y');
        $bulan = $request->bulan ?? date('m');

        $query = Panen::with(['lokasiKebun', 'tenagaPemanen.karyawan']);
        $this->applyDateFilter($query, $filter, $tahun, $bulan, 'tanggal_panen');

        if ($request->has('lokasi_kebun_id') && $request->lokasi_kebun_id) {
            $query->where('lokasi_kebun_id', $request->lokasi_kebun_id);
        }

        $panens = $query->orderBy('tanggal_panen', 'desc')->get();

        $pdf = Pdf::loadView('exports.panen_pdf', compact('panens', 'filter', 'tahun', 'bulan'));
        $pdf->setPaper('A4', 'landscape');
        return $pdf->download('laporan_panen_' . date('Ymd') . '.pdf');
    }

    public function pemanen(Request $request)
    {
        $filter = $request->filter ?? 'monthly';
        $tahun = $request->tahun ?? date('Y');
        $bulan = $request->bulan ?? date('m');

        // Menerapkan filter tanggal dinamis ke dalam sub-query relasi panens
        $pemanens = TenagaPemanen::with(['karyawan', 'panens' => function ($query) use ($filter, $tahun, $bulan) {
            $this->applyDateFilter($query, $filter, $tahun, $bulan, 'tanggal_panen');
        }])->get()->map(function ($pemanen) {
            $pemanen->total_panen = $pemanen->panens->count();
            $pemanen->total_jumlah = $pemanen->panens->sum('jumlah');
            return $pemanen;
        }); // Menghapus fungsi ->filter() agar daftar nama pemanen dari Seeder tidak hilang dari tabel

        return view('reports.pemanen', compact('pemanens', 'filter', 'tahun', 'bulan'));
    }

    public function exportPdfPemanen(Request $request)
    {
        $filter = $request->filter ?? 'monthly';
        $tahun = $request->tahun ?? date('Y');
        $bulan = $request->bulan ?? date('m');

        $pemanens = TenagaPemanen::with(['karyawan', 'panens' => function ($query) use ($filter, $tahun, $bulan) {
            $this->applyDateFilter($query, $filter, $tahun, $bulan, 'tanggal_panen');
        }])->get()->map(function ($pemanen) {
            $pemanen->total_panen = $pemanen->panens->count();
            $pemanen->total_jumlah = $pemanen->panens->sum('jumlah');
            return $pemanen;
        });

        $pdf = Pdf::loadView('exports.pemanen_pdf', compact('pemanens', 'filter', 'tahun', 'bulan'));
        $pdf->setPaper('A4', 'portrait');
        return $pdf->download('laporan_pemanen_' . date('Ymd') . '.pdf');
    }

    public function lokasiKebun(Request $request)
    {
        $filter = $request->filter ?? 'monthly';
        $tahun = $request->tahun ?? date('Y');
        $bulan = $request->bulan ?? date('m');

        $lokasiKebuns = LokasiKebun::with(['panens' => function ($query) use ($filter, $tahun, $bulan) {
            $this->applyDateFilter($query, $filter, $tahun, $bulan, 'tanggal_panen');
        }])->get()->map(function ($kebun) {
            $kebun->total_panen = $kebun->panens->count();
            $kebun->total_jumlah = $kebun->panens->sum('jumlah');
            return $kebun;
        });

        return view('reports.lokasi_kebun', compact('lokasiKebuns', 'filter', 'tahun', 'bulan'));
    }

    public function estimasi(Request $request)
    {
        $filter = $request->filter ?? 'monthly';
        $tahun = $request->tahun ?? date('Y');
        $bulan = $request->bulan ?? date('m');

        $query = Estimasi::with('lokasiKebun')->orderBy('tanggal_estimasi', 'desc');
        $this->applyDateFilter($query, $filter, $tahun, $bulan, 'tanggal_estimasi');

        $estimasis = $query->get();
        return view('reports.estimasi', compact('estimasis', 'filter', 'tahun', 'bulan'));
    }

    public function reward(Request $request)
    {
        $filter = $request->filter ?? 'monthly';
        $tahun = $request->tahun ?? date('Y');
        $bulan = $request->bulan ?? date('m');

        $query = Reward::with(['tenagaPemanen.karyawan', 'panen'])->orderBy('tanggal_reward', 'desc');
        $this->applyDateFilter($query, $filter, $tahun, $bulan, 'tanggal_reward');

        $rewards = $query->get();
        $totalNilai = $rewards->sum('nilai_reward');

        return view('reports.reward', compact('rewards', 'filter', 'tahun', 'bulan', 'totalNilai'));
    }

    public function transportasi(Request $request)
    {
        $transportasis = Transportasi::with('panens')
            ->orderBy('jenis_kendaraan')
            ->get()
            ->map(function ($transport) {
                $transport->total_pengiriman = $transport->panens->count();
                return $transport;
            });

        return view('reports.transportasi', compact('transportasis'));
    }

    public function karyawan(Request $request)
    {
        $karyawans = Karyawan::with('user')
            ->orderBy('nama')
            ->get();

        return view('reports.karyawan', compact('karyawans'));
    }

    public function gallery(Request $request)
    {
        $filter = $request->filter ?? 'monthly';
        $tahun = $request->tahun ?? date('Y');
        $bulan = $request->bulan ?? date('m');

        $query = Gallery::with('lokasiKebun')->where('is_active', true);
        $this->applyDateFilter($query, $filter, $tahun, $bulan, 'tanggal');

        if ($request->has('kategori') && $request->kategori) {
            $query->where('kategori', $request->kategori);
        }

        $galleries = $query->orderBy('tanggal', 'desc')->get();

        return view('reports.gallery', compact('galleries', 'filter', 'tahun', 'bulan'));
    }
}
