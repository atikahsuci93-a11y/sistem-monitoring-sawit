<?php

namespace App\Http\Controllers;

use App\Models\TenagaPemanen;
use App\Models\Karyawan;
use App\Models\Panen;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class TenagaPemanenController extends Controller
{
    public function __construct()
    {
        $this->middleware(function ($request, $next) {
            $userId = Auth::id();
            $user = $userId ? User::find($userId) : null;
            if ($user->role !== 'Admin') {
                abort(403, 'Hanya Admin yang memiliki akses untuk memodifikasi data Tenaga Pemanen.');
            }
            return $next($request);
        })->only(['create', 'store', 'edit', 'update', 'destroy']);
    }

    public function index(Request $request)
    {
        // Gunakan select() untuk menghindari tabrakan kolom ID antara kedua tabel saat JOIN
        $query = TenagaPemanen::select('tenaga_pemanen.*')->with('karyawan');

        if ($request->has('search') && $request->search) {
            $query->whereHas('karyawan', function ($q) use ($request) {
                $q->where('nama', 'like', '%' . $request->search . '%')
                    ->orWhere('no_ktp', 'like', '%' . $request->search . '%');
            });
        }

        if ($request->has('status') && $request->status) {
            $query->whereHas('karyawan', function ($q) use ($request) {
                $q->where('status', $request->status);
            });
        }

        if ($request->has('bulan') && $request->bulan) {
            $query->whereHas('panens', function ($q) use ($request) {
                $q->whereMonth('tanggal_panen', $request->bulan)
                    ->whereYear('tanggal_panen', $request->tahun ?? date('Y'));
            });
        }

        // PERBAIKAN: Sorting Berdasarkan Nama Karyawan Relasional
        if ($request->has('sort')) {
            $sort = $request->sort;
            if ($sort === 'nama') {
                $query->join('karyawan', 'tenaga_pemanen.karyawan_id', '=', 'karyawan.id')
                    ->orderBy('karyawan.nama', 'asc');
            } elseif ($sort === 'total_panen') {
                $query->withCount(['panens as total_panen_count' => function ($q) {
                    $q->select(DB::raw('SUM(jumlah)'))->where('status', 'Selesai');
                }])->orderByDesc('total_panen_count');
            }
        } else {
            // Default sorting join ke tabel karyawan
            $query->join('karyawan', 'tenaga_pemanen.karyawan_id', '=', 'karyawan.id')
                ->orderBy('karyawan.nama', 'asc');
        }

        $tenagaPemanens = $query->paginate(10);

        return view('tenaga_pemanen.index', compact('tenagaPemanens'));
    }

    public function create()
    {
        // Ambil karyawan aktif yang belum terdaftar sebagai tenaga pemanen
        $availableKaryawans = Karyawan::where('status', 'Aktif')
            ->whereDoesntHave('tenagaPemanen')
            ->orderBy('nama')
            ->get();

        return view('tenaga_pemanen.create', compact('availableKaryawans'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'karyawan_id' => 'required|exists:karyawan,id|unique:tenaga_pemanen,karyawan_id',
            'upah_per_kg' => 'required|numeric',
        ]);

        TenagaPemanen::create($validated);

        return redirect()->route('tenaga_pemanen.index')
            ->with('success', 'Tenaga pemanen berhasil ditambahkan');
    }

    public function show(TenagaPemanen $tenagaPemanen)
    {
        $tenagaPemanen->load('karyawan');

        $panens = $tenagaPemanen->panens()
            ->with('lokasiKebun')
            ->orderBy('tanggal_panen', 'desc')
            ->paginate(10);

        $totalPanen = $tenagaPemanen->panens()->where('status', 'Selesai')->sum('jumlah');
        $totalRewards = $tenagaPemanen->rewards()->where('status', 'Aktif')->sum('nilai_reward');

        return view('tenaga_pemanen.show', compact('tenagaPemanen', 'panens', 'totalPanen', 'totalRewards'));
    }

    public function edit(TenagaPemanen $tenagaPemanen)
    {
        $tenagaPemanen->load('karyawan');

        // Ambil karyawan yang tersedia (termasuk yang dipilih saat ini)
        $availableKaryawans = Karyawan::where('status', 'Aktif')
            ->where(function ($q) use ($tenagaPemanen) {
                $q->whereDoesntHave('tenagaPemanen')
                    ->orWhere('id', $tenagaPemanen->karyawan_id);
            })
            ->orderBy('nama')
            ->get();

        return view('tenaga_pemanen.edit', compact('tenagaPemanen', 'availableKaryawans'));
    }

    public function update(Request $request, TenagaPemanen $tenagaPemanen)
    {
        $validated = $request->validate([
            'karyawan_id' => 'required|exists:karyawan,id|unique:tenaga_pemanen,karyawan_id,' . $tenagaPemanen->id,
            'upah_per_kg' => 'required|numeric',
        ]);

        $tenagaPemanen->update($validated);

        return redirect()->route('tenaga_pemanen.index')
            ->with('success', 'Tenaga pemanen berhasil diperbarui');
    }

    public function destroy(TenagaPemanen $tenagaPemanen)
    {
        $tenagaPemanen->delete();

        return redirect()->route('tenaga_pemanen.index')
            ->with('success', 'Tenaga pemanen berhasil dihapus');
    }

    public function tracking(Request $request)
    {
        $query = Panen::with(['tenagaPemanen.karyawan', 'lokasiKebun']);

        if ($request->has('pemanen_id') && $request->pemanen_id) {
            $query->where('tenaga_pemanen_id', $request->pemanen_id);
        }

        if ($request->has('bulan') && $request->bulan) {
            $query->whereMonth('tanggal_panen', $request->bulan);
        }

        if ($request->has('tahun') && $request->tahun) {
            $query->whereYear('tanggal_panen', $request->tahun);
        }

        if ($request->has('sort')) {
            if ($request->sort === 'tanggal') {
                $query->orderBy('tanggal_panen', 'desc');
            } elseif ($request->sort === 'jumlah') {
                $query->orderBy('jumlah', 'desc');
            }
        } else {
            $query->orderBy('tanggal_panen', 'desc');
        }

        $panens = $query->paginate(20);

        // PERBAIKAN UTAMA: Ambil data dropdown tracking dengan melakukan JOIN ke tabel karyawan agar bisa diurutkan (orderBy) berdasarkan nama asli
        $pemanens = TenagaPemanen::select('tenaga_pemanen.*')
            ->join('karyawan', 'tenaga_pemanen.karyawan_id', '=', 'karyawan.id')
            ->orderBy('karyawan.nama', 'asc')
            ->with('karyawan')
            ->get();

        $summary = $query->get()->groupBy('tenaga_pemanen_id')->map(function ($item, $key) {
            return [
                'total_panen' => $item->count(),
                'total_jumlah' => $item->sum('jumlah'),
            ];
        });

        return view('tenaga_pemanen.tracking', compact('panens', 'pemanens', 'summary'));
    }
}
