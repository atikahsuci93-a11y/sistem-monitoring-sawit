<?php

namespace App\Http\Controllers;

use App\Models\Transportasi;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TransportasiController extends Controller
{
    public function __construct()
    {
        // Middleware untuk memeriksa hak akses
        $this->middleware(function ($request, $next) {
            $userId = Auth::id();
            $user = $userId ? User::find($userId) : null;
            if ($user->role !== 'Admin') {
                abort(403, 'Hanya Admin yang memiliki akses untuk memodifikasi data Transportasi.');
            }
            return $next($request);
        })->only(['create', 'store', 'edit', 'update', 'destroy']);
    }

    public function index(Request $request)
    {
        $query = Transportasi::query();

        if ($request->has('search') && $request->search) {
            $query->where('jenis_kendaraan', 'like', '%' . $request->search . '%')
                ->orWhere('plat_nomor', 'like', '%' . $request->search . '%');
        }

        if ($request->has('status') && $request->status) {
            $query->where('status', $request->status);
        }

        $transportasis = $query->orderBy('jenis_kendaraan')->paginate(10);
        return view('transportasi.index', compact('transportasis'));
    }

    public function create()
    {
        return view('transportasi.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'jenis_kendaraan' => 'required|string|max:100',
            'plat_nomor' => 'required|string|max:20|unique:transportasi,plat_nomor',
            'kapasitas' => 'nullable|numeric',
            'status' => 'required|in:Tersedia,Digunakan,Perbaikan',
            'keterangan' => 'nullable|string',
        ]);

        Transportasi::create($validated);

        return redirect()->route('transportasi.index')
            ->with('success', 'Transportasi berhasil ditambahkan');
    }

    public function show(Transportasi $transportasi)
    {
        return view('transportasi.show', compact('transportasi'));
    }

    public function edit(Transportasi $transportasi)
    {
        return view('transportasi.edit', compact('transportasi'));
    }

    public function update(Request $request, Transportasi $transportasi)
    {
        $validated = $request->validate([
            'jenis_kendaraan' => 'required|string|max:100',
            'plat_nomor' => 'required|string|max:20|unique:transportasi,plat_nomor,' . $transportasi->id,
            'kapasitas' => 'nullable|numeric',
            'status' => 'required|in:Tersedia,Digunakan,Perbaikan',
            'keterangan' => 'nullable|string',
        ]);

        $transportasi->update($validated);

        return redirect()->route('transportasi.index')
            ->with('success', 'Transportasi berhasil diperbarui');
    }

    public function destroy(Transportasi $transportasi)
    {
        $transportasi->delete();

        return redirect()->route('transportasi.index')
            ->with('success', 'Transportasi berhasil dihapus');
    }
}
