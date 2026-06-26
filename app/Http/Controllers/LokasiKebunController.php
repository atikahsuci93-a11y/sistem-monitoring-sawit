<?php

namespace App\Http\Controllers;

use App\Models\LokasiKebun;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LokasiKebunController extends Controller
{
    public function __construct()
    {
        $this->middleware(function ($request, $next) {
            $userId = Auth::id();
            $user = $userId ? User::find($userId) : null;
            if ($user->role !== 'Admin') {
                abort(403, 'Hanya Admin yang memiliki akses untuk memodifikasi data Lokasi Kebun.');
            }
            return $next($request);
        })->only(['create', 'store', 'edit', 'update', 'destroy']);
    }

    public function index(Request $request)
    {
        $query = LokasiKebun::query();

        if ($request->has('search') && $request->search) {
            $query->where('nama_kebun', 'like', '%' . $request->search . '%')
                ->orWhere('lokasi', 'like', '%' . $request->search . '%');
        }

        if ($request->has('status') && $request->status) {
            $query->where('status', $request->status);
        }

        if ($request->has('jenis_tanaman') && $request->jenis_tanaman) {
            $query->where('jenis_tanaman', $request->jenis_tanaman);
        }

        $lokasiKebuns = $query->orderBy('nama_kebun')->paginate(10);
        return view('lokasi_kebun.index', compact('lokasiKebuns'));
    }

    public function create()
    {
        return view('lokasi_kebun.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_kebun' => 'required|string|max:100',
            'lokasi' => 'required|string|max:200',
            'luas' => 'nullable|numeric',
            'jenis_tanaman' => 'required|in:Karet,Kelapa Sawit,Kakao,Kopi,Teh,Lainnya',
            'deskripsi' => 'nullable|string',
            'status' => 'required|in:Aktif,Tidak Aktif,Pemeliharaan',
        ]);

        LokasiKebun::create($validated);

        return redirect()->route('lokasi_kebun.index')
            ->with('success', 'Lokasi kebun berhasil ditambahkan');
    }

    public function show(LokasiKebun $lokasiKebun)
    {
        return view('lokasi_kebun.show', compact('lokasiKebun'));
    }

    public function edit(LokasiKebun $lokasiKebun)
    {
        return view('lokasi_kebun.edit', compact('lokasiKebun'));
    }

    public function update(Request $request, LokasiKebun $lokasiKebun)
    {
        $validated = $request->validate([
            'nama_kebun' => 'required|string|max:100',
            'lokasi' => 'required|string|max:200',
            'luas' => 'nullable|numeric',
            'jenis_tanaman' => 'required|in:Karet,Kelapa Sawit,Kakao,Kopi,Teh,Lainnya',
            'deskripsi' => 'nullable|string',
            'status' => 'required|in:Aktif,Tidak Aktif,Pemeliharaan',
        ]);

        $lokasiKebun->update($validated);

        return redirect()->route('lokasi_kebun.index')
            ->with('success', 'Lokasi kebun berhasil diperbarui');
    }

    public function destroy(LokasiKebun $lokasiKebun)
    {
        $lokasiKebun->delete();

        return redirect()->route('lokasi_kebun.index')
            ->with('success', 'Lokasi kebun berhasil dihapus');
    }
}
