<?php

namespace App\Http\Controllers;

use App\Models\Panen;
use App\Models\LokasiKebun;
use App\Models\TenagaPemanen;
use App\Models\Transportasi;
use App\Models\Estimasi;
use App\Models\Reward;
use App\Models\User; // WAJIB DIIMPORT UNTUK PROSES FIND
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class PanenController extends Controller
{
    public function __construct()
    {
        // Middleware untuk memeriksa hak akses
        $this->middleware(function ($request, $next) {
            $userId = Auth::id();
            $user = $userId ? User::find($userId) : null;

            // Driver dan Staff_Gudang tidak boleh mengakses Panen
            if ($user && in_array($user->role, ['Driver', 'Staff_Gudang'])) {
                abort(403, 'Anda tidak memiliki akses ke halaman ini.');
            }

            // Pimpinan tidak boleh create/edit/destroy
            if ($user && $user->role === 'Pimpinan' && in_array($request->route()->getName(), ['panen.create', 'panen.store', 'panen.edit', 'panen.update', 'panen.destroy'])) {
                abort(403, 'Pimpinan tidak memiliki akses untuk memodifikasi data.');
            }
            return $next($request);
        });
    }

    public function index(Request $request)
    {
        $query = Panen::with(['lokasiKebun', 'tenagaPemanen.karyawan', 'transportasi']);

        $userId = Auth::id();
        $user = $userId ? User::find($userId) : null;

        // Filter hanya menampilkan data panen yang relevan jika user adalah Karyawan:
        if ($user && $user->role === 'Karyawan') {
            $karyawan = $user->karyawan;
            $tenagaPemanen = $karyawan ? $karyawan->tenagaPemanen : null;

            if ($tenagaPemanen) {
                $query->where('tenaga_pemanen_id', $tenagaPemanen->id);
            } else {
                $query->whereNull('id'); // Mengosongkan data jika akun karyawan belum terikat ke pemanen
            }
        }

        if ($request->has('search') && $request->search) {
            $query->whereHas('tenagaPemanen.karyawan', function ($q) use ($request) {
                $q->where('nama', 'like', '%' . $request->search . '%');
            });
        }

        if ($request->has('lokasi_kebun_id') && $request->lokasi_kebun_id) {
            $query->where('lokasi_kebun_id', $request->lokasi_kebun_id);
        }

        if ($request->has('status') && $request->status) {
            $query->where('status', $request->status);
        }

        if ($request->has('bulan') && $request->bulan) {
            $query->whereMonth('tanggal_panen', $request->bulan);
        }

        if ($request->has('tahun') && $request->tahun) {
            $query->whereYear('tanggal_panen', $request->tahun);
        }

        $panens = $query->orderBy('tanggal_panen', 'desc')->paginate(10);
        $lokasiKebuns = LokasiKebun::where('status', 'Aktif')->orderBy('nama_kebun')->get();

        return view('panen.index', compact('panens', 'lokasiKebuns'));
    }

    public function create()
    {
        $userId = Auth::id();
        $user = $userId ? User::find($userId) : null;

        // Validasi awal agar jika karyawan belum terdaftar, form tidak bisa diisi
        if ($user && $user->role === 'Karyawan') {
            $karyawan = $user->karyawan;
            if (!$karyawan || !$karyawan->tenagaPemanen) {
                return redirect()->route('panen.index')
                    ->with('error', 'Akun Anda belum terdaftar sebagai Tenaga Pemanen di database. Hubungi Admin!');
            }
        }

        $lokasiKebuns = LokasiKebun::where('status', 'Aktif')->orderBy('nama_kebun')->get();
        $tenagaPemanens = collect();

        if ($user && $user->role === 'Admin') {
            $tenagaPemanens = TenagaPemanen::select('tenaga_pemanen.*')
                ->join('karyawan', 'tenaga_pemanen.karyawan_id', '=', 'karyawan.id')
                ->where('karyawan.status', 'Aktif')
                ->orderBy('karyawan.nama', 'asc')
                ->with('karyawan')
                ->get();
        }

        return view('panen.create', compact('lokasiKebuns', 'tenagaPemanens'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'lokasi_kebun_id' => 'required|exists:lokasi_kebun,id',
            'tenaga_pemanen_id' => 'nullable|exists:tenaga_pemanen,id',
            'tanggal_panen' => 'required|date',
            'jumlah' => 'required|numeric',
            'status' => 'required|in:Proses,Selesai,Batal',
            'keterangan' => 'nullable|string',
        ]);

        $userId = Auth::id();
        $user = $userId ? User::find($userId) : null;

        if ($user && $user->role === 'Karyawan') {
            $karyawan = $user->karyawan;
            $tenagaPemanen = $karyawan ? $karyawan->tenagaPemanen : null;

            if (!$tenagaPemanen) {
                return redirect()->route('panen.index')
                    ->with('error', 'Gagal menyimpan. Profil Anda belum terdaftar sebagai Tenaga Pemanen!');
            }
            $validated['tenaga_pemanen_id'] = $tenagaPemanen->id;
        } else {
            // Jika Admin, pilihan dropdown pemanen wajib diisi manual
            $request->validate(['tenaga_pemanen_id' => 'required|exists:tenaga_pemanen,id']);
            $validated['tenaga_pemanen_id'] = $request->tenaga_pemanen_id;
        }

        Panen::create($validated);

        return redirect()->route('panen.index')
            ->with('success', 'Panen berhasil ditambahkan');
    }

    public function show(Panen $panen)
    {
        $userId = Auth::id();
        $user = $userId ? User::find($userId) : null;

        if ($user && $user->role === 'Karyawan') {
            $karyawan = $user->karyawan;
            $tenagaPemanen = $karyawan ? $karyawan->tenagaPemanen : null;

            if (!$tenagaPemanen || $panen->tenaga_pemanen_id !== $tenagaPemanen->id) {
                abort(403, 'Anda tidak memiliki izin melihat data ini');
            }
        }

        $panen->load(['lokasiKebun', 'tenagaPemanen.karyawan', 'rewards']);
        return view('panen.show', compact('panen'));
    }

    public function edit(Panen $panen)
    {
        $userId = Auth::id();
        $user = $userId ? User::find($userId) : null;

        if ($user && $user->role === 'Karyawan') {
            $karyawan = $user->karyawan;
            $tenagaPemanen = $karyawan ? $karyawan->tenagaPemanen : null;

            if (!$tenagaPemanen || $panen->tenaga_pemanen_id !== $tenagaPemanen->id) {
                abort(403, 'Anda tidak memiliki akses mengedit data ini.');
            }
        }

        $lokasiKebuns = LokasiKebun::where('status', 'Aktif')->orderBy('nama_kebun')->get();
        $tenagaPemanens = collect();

        if ($user && $user->role === 'Admin') {
            $tenagaPemanens = TenagaPemanen::select('tenaga_pemanen.*')
                ->join('karyawan', 'tenaga_pemanen.karyawan_id', '=', 'karyawan.id')
                ->where('karyawan.status', 'Aktif')
                ->orderBy('karyawan.nama', 'asc')
                ->with('karyawan')
                ->get();
        }

        return view('panen.edit', compact('panen', 'lokasiKebuns', 'tenagaPemanens'));
    }

    public function update(Request $request, Panen $panen)
    {
        $validated = $request->validate([
            'lokasi_kebun_id' => 'required|exists:lokasi_kebun,id',
            'tenaga_pemanen_id' => 'nullable|exists:tenaga_pemanen,id',
            'tanggal_panen' => 'required|date',
            'jumlah' => 'required|numeric',
            'status' => 'required|in:Proses,Selesai,Batal',
            'keterangan' => 'nullable|string',
        ]);

        $userId = Auth::id();
        $user = $userId ? User::find($userId) : null;

        if ($user && $user->role === 'Karyawan') {
            $karyawan = $user->karyawan;
            $tenagaPemanen = $karyawan ? $karyawan->tenagaPemanen : null;

            if (!$tenagaPemanen) {
                abort(403, 'Profil Tenaga Pemanen Tidak Ditemukan.');
            }
            $validated['tenaga_pemanen_id'] = $tenagaPemanen->id;
        } else {
            $request->validate(['tenaga_pemanen_id' => 'required|exists:tenaga_pemanen,id']);
            $validated['tenaga_pemanen_id'] = $request->tenaga_pemanen_id;
        }
        $panen->update($validated);
        return redirect()->route('panen.index')
            ->with('success', 'Panen berhasil diperbarui');
    }
    public function destroy(Panen $panen)
    {
        $panen->delete();
        return redirect()->route('panen.index')
            ->with('success', 'Panen berhasil dihapus');
    }
}
