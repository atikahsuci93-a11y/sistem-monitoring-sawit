<?php

namespace App\Http\Controllers;

use App\Models\Reward;
use App\Models\TenagaPemanen;
use App\Models\User;
use App\Notifications\NewRewardNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class RewardController extends Controller
{
    public function __construct()
    {
        // Middleware untuk memeriksa hak akses
        $this->middleware(function ($request, $next) {
            $userId = Auth::id();
            $user = $userId ? User::find($userId) : null;

            // Driver dan Staff_Gudang tidak boleh mengakses Reward
            if ($user && in_array($user->role, ['Driver', 'Staff_Gudang'])) {
                abort(403, 'Anda tidak memiliki akses ke halaman ini.');
            }

            // Hanya Admin yang boleh create/edit/destroy
            if ($user && $user->role !== 'Admin' && in_array($request->route()->getName(), ['reward.create', 'reward.store', 'reward.edit', 'reward.update', 'reward.destroy'])) {
                abort(403, 'Hanya Admin yang memiliki akses untuk memodifikasi data Reward.');
            }
            return $next($request);
        });
    }

    public function index(Request $request)
    {
        // Expired Checker Global
        Reward::where('status', 'Aktif')
            ->whereNotNull('tanggal_expired')
            ->where('tanggal_expired', '<', Carbon::now()->format('Y-m-d'))
            ->update(['status' => 'Kadaluarsa']);

        $query = Reward::with(['tenagaPemanen.karyawan', 'panen']);

        $userId = Auth::id();
        $user = $userId ? User::find($userId) : null;

        if ($user && $user->role === 'Karyawan') {
            $karyawan = $user->karyawan;
            $tenagaPemanen = $karyawan ? $karyawan->tenagaPemanen : null;

            if ($tenagaPemanen) {
                $query->where('tenaga_pemanen_id', $tenagaPemanen->id);
            } else {
                $query->whereNull('id');
            }
        }

        // PERBAIKAN: Cari nama pemanen di tabel karyawan lewat relasi
        if ($request->has('search') && $request->search) {
            $query->where(function ($q) use ($request) {
                $q->whereHas('tenagaPemanen.karyawan', function ($qk) use ($request) {
                    $qk->where('nama', 'like', '%' . $request->search . '%');
                })->orWhere('kode_kupon', 'like', '%' . $request->search . '%');
            });
        }

        // Ini memfilter status dari data REWARD (Aktif, Digunakan, Kadaluarsa)
        if ($request->has('status') && $request->status) {
            $query->where('status', $request->status);
        }

        if ($request->has('tenaga_pemanen_id') && $request->tenaga_pemanen_id) {
            $query->where('tenaga_pemanen_id', $request->tenaga_pemanen_id);
        }

        $rewards = $query->orderBy('tanggal_reward', 'desc')->paginate(10);

        // PERBAIKAN UTAMA: Mengambil dropdown pemanen aktif yang diurutkan dari nama di tabel karyawan
        $pemanens = TenagaPemanen::select('tenaga_pemanen.*')
            ->join('karyawan', 'tenaga_pemanen.karyawan_id', '=', 'karyawan.id')
            ->where('karyawan.status', 'Aktif')
            ->orderBy('karyawan.nama', 'asc')
            ->with('karyawan')
            ->get();

        return view('reward.index', compact('rewards', 'pemanens'));
    }

    public function klaimKupon(Request $request)
    {
        $request->validate([
            'kode_kupon' => 'required|string|max:50',
        ]);

        $reward = Reward::where('kode_kupon', $request->kode_kupon)->first();

        if (!$reward) {
            return redirect()->route('reward.index')->with('error', 'Kode kupon tidak valid!');
        }

        if ($reward->status === 'Digunakan') {
            return redirect()->route('reward.index')->with('error', 'Gagal! Kupon ini sudah pernah dicairkan sebelumnya.');
        }

        if ($reward->status === 'Kadaluarsa' || ($reward->tanggal_expired && Carbon::now()->format('Y-m-d') > $reward->tanggal_expired)) {
            return redirect()->route('reward.index')->with('error', 'Gagal! Kupon sudah kedaluwarsa dan tidak bisa digunakan.');
        }

        if ($reward->status === 'Aktif') {
            $reward->update(['status' => 'Digunakan']);
            return redirect()->route('reward.index')->with('success', 'Berhasil! Kupon sah, silakan serahkan hadiah fisik kepada petugas.');
        }

        return redirect()->route('reward.index')->with('error', 'Terjadi kesalahan.');
    }

    public function create()
    {
        // PERBAIKAN UTAMA: Dropdown pemanen untuk form tambah reward
        $pemanens = TenagaPemanen::select('tenaga_pemanen.*')
            ->join('karyawan', 'tenaga_pemanen.karyawan_id', '=', 'karyawan.id')
            ->where('karyawan.status', 'Aktif')
            ->orderBy('karyawan.nama', 'asc')
            ->with('karyawan')
            ->get();

        return view('reward.create', compact('pemanens'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'tenaga_pemanen_id' => 'required|exists:tenaga_pemanen,id',
            'panen_id' => 'nullable|exists:panen,id',
            'kode_kupon' => 'required|string|max:50|unique:rewards,kode_kupon',
            'jenis_reward' => 'required|string|max:100',
            'nilai_reward' => 'required|numeric',
            'status' => 'required|in:Aktif,Dibayar,Kadaluarsa',
            'tanggal_reward' => 'required|date',
            'tanggal_expired' => 'nullable|date',
            'keterangan' => 'nullable|string',
        ]);

        $reward = Reward::create($validated);

        // Send notification to the karyawan (user)
        $tenagaPemanen = $reward->tenagaPemanen;
        if ($tenagaPemanen && $tenagaPemanen->karyawan && $tenagaPemanen->karyawan->user) {
            $tenagaPemanen->karyawan->user->notify(new NewRewardNotification($reward));
        }

        return redirect()->route('reward.index')
            ->with('success', 'Reward berhasil ditambahkan');
    }

    public function show(Reward $reward)
    {
        $reward->load(['tenagaPemanen.karyawan', 'panen']);
        return view('reward.show', compact('reward'));
    }

    public function edit(Reward $reward)
    {
        // PERBAIKAN UTAMA: Dropdown pemanen untuk form edit reward
        $pemanens = TenagaPemanen::select('tenaga_pemanen.*')
            ->join('karyawan', 'tenaga_pemanen.karyawan_id', '=', 'karyawan.id')
            ->where('karyawan.status', 'Aktif')
            ->orderBy('karyawan.nama', 'asc')
            ->with('karyawan')
            ->get();

        return view('reward.edit', compact('reward', 'pemanens'));
    }

    public function update(Request $request, Reward $reward)
    {
        $validated = $request->validate([
            'tenaga_pemanen_id' => 'required|exists:tenaga_pemanen,id',
            'panen_id' => 'nullable|exists:panen,id',
            'kode_kupon' => 'required|string|max:50|unique:rewards,kode_kupon,' . $reward->id,
            'jenis_reward' => 'required|string|max:100',
            'nilai_reward' => 'required|numeric',
            'status' => 'required|in:Aktif,Digunakan,Kadaluarsa',
            'tanggal_reward' => 'required|date',
            'tanggal_expired' => 'nullable|date',
            'keterangan' => 'nullable|string',
        ]);

        $reward->update($validated);

        return redirect()->route('reward.index')
            ->with('success', 'Reward berhasil diperbarui');
    }

    public function destroy(Reward $reward)
    {
        $reward->delete();

        return redirect()->route('reward.index')
            ->with('success', 'Reward berhasil dihapus');
    }
}
