<?php

namespace App\Http\Controllers;

use App\Models\Panen;
use App\Models\LokasiKebun;
use App\Models\TenagaPemanen;
use App\Models\Reward;
use App\Models\User;
use App\Models\PenugasanLogistik;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $karyawanStats = null;
        $driverStats = null;
        $staffGudangStats = null;
        $today = Carbon::today();

        if ($user->role === 'Karyawan') {
            $karyawan = $user->karyawan;
            $tenagaPemanen = $karyawan ? $karyawan->tenagaPemanen : null;

            if ($tenagaPemanen) {
                $karyawanStats = [
                    'active_rewards_count' => Reward::where('tenaga_pemanen_id', $tenagaPemanen->id)
                        ->where('status', 'Aktif')
                        ->count(),
                    'active_rewards_total' => Reward::where('tenaga_pemanen_id', $tenagaPemanen->id)
                        ->where('status', 'Aktif')
                        ->sum('nilai_reward'),
                ];

                $recentPanens = Panen::with(['lokasiKebun', 'tenagaPemanen'])
                    ->where('tenaga_pemanen_id', $tenagaPemanen->id)
                    ->orderBy('tanggal_panen', 'desc')
                    ->limit(5)
                    ->get();
            } else {
                $recentPanens = collect();
            }
        } elseif ($user->role === 'Driver') {
            $penugasanHariIni = PenugasanLogistik::with(['lokasiKebun', 'transportasi'])
                ->where('user_id', $user->id)
                ->whereDate('tanggal_tugas', $today)
                ->first();

            $totalRitSelesai = PenugasanLogistik::where('user_id', $user->id)
                ->where('status', 'Selesai')
                ->count();

            $driverStats = [
                'penugasan_hari_ini' => $penugasanHariIni,
                'total_rit_selesai' => $totalRitSelesai,
            ];
            $recentPanens = collect();
        } elseif ($user->role === 'Staff_Gudang') {
            $penugasanHariIni = PenugasanLogistik::with(['lokasiKebun'])
                ->where('user_id', $user->id)
                ->whereDate('tanggal_tugas', $today)
                ->first();

            $staffGudangStats = [
                'penugasan_hari_ini' => $penugasanHariIni,
            ];
            $recentPanens = collect();
        } else {
            $recentPanens = Panen::with(['lokasiKebun', 'tenagaPemanen'])
                ->orderBy('tanggal_panen', 'desc')
                ->limit(5)
                ->get();
        }

        $stats = [
            'total_kebun' => LokasiKebun::count(),
            'total_panen' => Panen::where('status', 'Selesai')->count(),
            'total_pemanen' => TenagaPemanen::count(),
            'total_rewards' => Reward::count(),
        ];

        $topPemanens = TenagaPemanen::withCount('panens')
            ->addSelect([
                'total_panen' => Panen::selectRaw('sum(jumlah)')
                    ->whereColumn('tenaga_pemanen_id', 'tenaga_pemanen.id')
                    ->where('status', 'Selesai')
            ])
            ->orderByDesc('total_panen')
            ->limit(5)
            ->get();

        $chartData = Panen::selectRaw('MONTH(tanggal_panen) as bulan, SUM(jumlah) as total')
            ->whereYear('tanggal_panen', date('Y'))
            ->where('status', 'Selesai')
            ->groupBy('bulan')
            ->orderBy('bulan')
            ->get();

        return view('dashboard', compact('stats', 'recentPanens', 'topPemanens', 'chartData', 'karyawanStats', 'driverStats', 'staffGudangStats'));
    }
}
