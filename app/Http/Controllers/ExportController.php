<?php

namespace App\Http\Controllers;

use App\Models\Panen;
use App\Models\TenagaPemanen;
use Illuminate\Http\Request;
use Rap2hpoutre\FastExcel\FastExcel;

class ExportController extends Controller
{
    public function exportExcelPanen(Request $request)
    {
        $query = Panen::with(['lokasiKebun', 'tenagaPemanen.karyawan']);

        if ($request->lokasi_kebun_id) {
            $query->where('lokasi_kebun_id', $request->lokasi_kebun_id);
        }

        $data = $query->get()->map(function ($p) {
            return [
                'Tanggal' => $p->tanggal_panen->format('d-m-Y'),
                'Kebun'   => $p->lokasiKebun->nama_kebun ?? '-',
                'Pemanen' => $p->tenagaPemanen->nama ?? '-',
                'Jumlah'  => $p->jumlah . ' ' . $p->satuan,
                'Status'  => $p->status
            ];
        });

        return (new FastExcel($data))->download('laporan_panen_' . date('Ymd') . '.xlsx');
    }

    public function exportExcelPemanen(Request $request)
    {
        $data = TenagaPemanen::with('karyawan')->get()->map(function ($p) {
            return [
                'Nama'         => $p->nama,
                'Telepon'      => $p->no_telepon ?? '-',
                'Status'       => $p->status,
                'Total Panen'  => $p->total_panen . ' Kg',
                'Total Reward' => 'Rp ' . number_format($p->total_rewards, 0, ',', '.')
            ];
        });

        return (new FastExcel($data))->download('laporan_pemanen_' . date('Ymd') . '.xlsx');
    }
}
