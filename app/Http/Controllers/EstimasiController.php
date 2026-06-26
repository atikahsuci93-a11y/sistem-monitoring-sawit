<?php

namespace App\Http\Controllers;

use App\Models\Estimasi;
use App\Models\LokasiKebun;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class EstimasiController extends Controller
{
    public function __construct()
    {
        $this->middleware(function ($request, $next) {
            $userId = Auth::id();
            $user = $userId ? User::find($userId) : null;
            if ($user->role !== 'Admin') {
                abort(403, 'Hanya Admin yang memiliki akses untuk memodifikasi data Estimasi.');
            }
            return $next($request);
        })->only(['create', 'store', 'edit', 'update', 'destroy']);
    }

    public function index(Request $request)
    {
        $query = Estimasi::with('lokasiKebun');

        if ($request->has('search') && $request->search) {
            $query->whereHas('lokasiKebun', function ($q) use ($request) {
                $q->where('nama_kebun', 'like', '%' . $request->search . '%');
            });
        }

        if ($request->has('status') && $request->status) {
            $query->where('status', $request->status);
        }

        if ($request->has('bulan') && $request->bulan) {
            $query->whereMonth('tanggal_estimasi', $request->bulan);
        }

        if ($request->has('tahun') && $request->tahun) {
            $query->whereYear('tanggal_estimasi', $request->tahun);
        }

        $estimasis = $query->orderBy('tanggal_estimasi', 'desc')->paginate(10);
        return view('estimasi.index', compact('estimasis'));
    }

    public function create()
    {
        $lokasiKebuns = LokasiKebun::where('status', 'Aktif')->orderBy('nama_kebun')->get();
        return view('estimasi.create', compact('lokasiKebuns'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'lokasi_kebun_id' => 'required|exists:lokasi_kebun,id',
            'tanggal_estimasi' => 'required|date',
            'estimasi_jumlah' => 'required|numeric',
            'satuan' => 'required|in:Kg,Ton',
            'status' => 'required|in:Menunggu,Diterima,Dibatalkan',
            'keterangan' => 'nullable|string',
        ]);

        Estimasi::create($validated);

        return redirect()->route('estimasi.index')
            ->with('success', 'Estimasi berhasil ditambahkan');
    }

    public function show(Estimasi $estimasi)
    {
        return view('estimasi.show', compact('estimasi'));
    }

    public function edit(Estimasi $estimasi)
    {
        $lokasiKebuns = LokasiKebun::where('status', 'Aktif')->orderBy('nama_kebun')->get();
        return view('estimasi.edit', compact('estimasi', 'lokasiKebuns'));
    }

    public function update(Request $request, Estimasi $estimasi)
    {
        $validated = $request->validate([
            'lokasi_kebun_id' => 'required|exists:lokasi_kebun,id',
            'tanggal_estimasi' => 'required|date',
            'estimasi_jumlah' => 'required|numeric',
            'satuan' => 'required|in:Kg,Ton',
            'status' => 'required|in:Menunggu,Diterima,Dibatalkan',
            'keterangan' => 'nullable|string',
        ]);

        $estimasi->update($validated);

        return redirect()->route('estimasi.index')
            ->with('success', 'Estimasi berhasil diperbarui');
    }

    public function destroy(Estimasi $estimasi)
    {
        $estimasi->delete();

        return redirect()->route('estimasi.index')
            ->with('success', 'Estimasi berhasil dihapus');
    }
}
