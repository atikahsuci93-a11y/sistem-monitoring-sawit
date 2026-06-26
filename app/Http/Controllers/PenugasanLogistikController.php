<?php

namespace App\Http\Controllers;

use App\Models\PenugasanLogistik;
use App\Models\User;
use App\Models\LokasiKebun;
use App\Models\Transportasi;
use App\Notifications\NewPenugasanNotification;
use App\Notifications\LogistikSelesaiNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Carbon;

class PenugasanLogistikController extends Controller
{
    public function __construct()
    {
        // Middleware untuk memeriksa hak akses Admin untuk create/edit/destroy
        $this->middleware(function ($request, $next) {
            $userId = Auth::id();
            $user = $userId ? User::find($userId) : null;
            if ($user && $user->role !== 'Admin') {
                abort(403, 'Hanya Admin yang memiliki akses ini.');
            }
            return $next($request);
        })->only(['create', 'store', 'edit', 'update', 'destroy']);
    }

    public function index(Request $request)
    {
        $userId = Auth::id();
        $user = $userId ? User::find($userId) : null;
        $today = Carbon::today();

        // Jika Driver atau Staff Gudang: hanya tampilkan tugas hari ini
        if ($user && in_array($user->role, ['Driver', 'Staff_Gudang'])) {
            $query = PenugasanLogistik::with(['driver', 'staffGudang', 'lokasiKebun', 'transportasi'])
                ->whereDate('tanggal_tugas', $today);

            if ($user->role === 'Driver') {
                $query->where('driver_id', $userId);
            } else {
                $query->where('staff_gudang_id', $userId);
            }

            $penugasanHariIni = $query->first();

            return view('penugasan-logistik.index', compact('penugasanHariIni'));
        }

        // Untuk Admin dan Pimpinan: semua penugasan
        $query = PenugasanLogistik::with(['driver', 'staffGudang', 'lokasiKebun', 'transportasi']);

        if ($request->has('status') && $request->status) {
            $query->where('status', $request->status);
        }

        $penugasanLogistiks = $query->orderBy('tanggal_tugas', 'desc')->paginate(10);

        return view('penugasan-logistik.index', compact('penugasanLogistiks'));
    }

    public function create()
    {
        $drivers = User::where('role', 'Driver')->get();
        $staffGudangs = User::where('role', 'Staff_Gudang')->get();
        $lokasiKebuns = LokasiKebun::where('status', 'Aktif')->get();
        $transportasis = Transportasi::where('status', 'Tersedia')->get();
        return view('penugasan-logistik.create', compact('drivers', 'staffGudangs', 'lokasiKebuns', 'transportasis'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'driver_id' => 'required|exists:users,id',
            'staff_gudang_id' => 'required|exists:users,id',
            'tanggal_tugas' => 'required|date',
            'lokasi_kebun_id' => 'required|exists:lokasi_kebun,id',
            'transportasi_id' => 'required|exists:transportasi,id',
            'deskripsi' => 'nullable|string',
            'status' => 'required|in:Proses,Selesai,Batal',
        ]);

       $validated['user_id'] = Auth::id();

$penugasan = PenugasanLogistik::create($validated);


        $penugasan->load(['driver', 'staffGudang', 'lokasiKebun', 'transportasi']);

        // Kirim notifikasi ke Driver dan Staff Gudang
        $driver = User::find($validated['driver_id']);
        $staffGudang = User::find($validated['staff_gudang_id']);

        if ($driver) {
            $driver->notify(new NewPenugasanNotification($penugasan, 'driver'));
        }
        if ($staffGudang) {
            $staffGudang->notify(new NewPenugasanNotification($penugasan, 'staff_gudang'));
        }

        return redirect()->route('penugasan-logistik.index')
            ->with('success', 'Penugasan Logistik berhasil ditambahkan dan notifikasi dikirim');
    }

    public function show(PenugasanLogistik $penugasanLogistik)
    {
        $userId = Auth::id();
        $user = $userId ? User::find($userId) : null;

        // Cek akses untuk Driver/Staff Gudang
        if ($user && in_array($user->role, ['Driver', 'Staff_Gudang'])) {
            $authorized = ($user->role === 'Driver' && $penugasanLogistik->driver_id === $userId) ||
                          ($user->role === 'Staff_Gudang' && $penugasanLogistik->staff_gudang_id === $userId);
            if (!$authorized) {
                abort(403, 'Anda tidak memiliki izin melihat data ini');
            }
        }

        $penugasanLogistik->load(['driver', 'staffGudang', 'lokasiKebun', 'transportasi']);
        return view('penugasan-logistik.show', compact('penugasanLogistik'));
    }

    public function edit(PenugasanLogistik $penugasanLogistik)
    {
        $drivers = User::where('role', 'Driver')->get();
        $staffGudangs = User::where('role', 'Staff_Gudang')->get();
        $lokasiKebuns = LokasiKebun::where('status', 'Aktif')->get();
        $transportasis = Transportasi::all();
        return view('penugasan-logistik.edit', compact('penugasanLogistik', 'drivers', 'staffGudangs', 'lokasiKebuns', 'transportasis'));
    }

    public function update(Request $request, PenugasanLogistik $penugasanLogistik)
    {
        $validated = $request->validate([
            'driver_id' => 'required|exists:users,id',
            'staff_gudang_id' => 'required|exists:users,id',
            'tanggal_tugas' => 'required|date',
            'lokasi_kebun_id' => 'required|exists:lokasi_kebun,id',
            'transportasi_id' => 'required|exists:transportasi,id',
            'deskripsi' => 'nullable|string',
            'status' => 'required|in:Proses,Selesai,Batal',
        ]);

        $penugasanLogistik->update($validated);

        return redirect()->route('penugasan-logistik.index')
            ->with('success', 'Penugasan Logistik berhasil diperbarui');
    }

    public function destroy(PenugasanLogistik $penugasanLogistik)
    {
        $penugasanLogistik->delete();

        return redirect()->route('penugasan-logistik.index')
            ->with('success', 'Penugasan Logistik berhasil dihapus');
    }

    public function uploadFoto(Request $request, PenugasanLogistik $penugasanLogistik)
    {
        $userId = Auth::id();
        $user = $userId ? User::find($userId) : null;

        // Pastikan yang upload adalah pemilik penugasan
        $authorized = ($user->role === 'Driver' && $penugasanLogistik->driver_id === $userId) ||
                      ($user->role === 'Staff_Gudang' && $penugasanLogistik->staff_gudang_id === $userId);
        if (!$authorized) {
            abort(403, 'Anda tidak memiliki izin mengunggah foto ini');
        }

        $validated = [];
        $folder = 'logistik';
        $statusSebelumnya = $penugasanLogistik->status;

        if ($user->role === 'Driver') {
            $validated = $request->validate([
                'foto_pengambilan' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
                'foto_pengantaran' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
                'foto_drop_barang' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            ]);

            foreach (['foto_pengambilan', 'foto_pengantaran', 'foto_drop_barang'] as $field) {
                if ($request->hasFile($field)) {
                    $validated[$field] = $request->file($field)->store($folder, 'public');
                }
            }

            // Jika Driver upload foto_drop_barang, update status ke Selesai
            if ($request->hasFile('foto_drop_barang') && $statusSebelumnya !== 'Selesai') {
                $validated['status'] = 'Selesai';
            }
        } elseif ($user->role === 'Staff_Gudang') {
            $validated = $request->validate([
                'foto_pengemasan' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
                'foto_proses_pengantaran' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
                'foto_selesai' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            ]);

            foreach (['foto_pengemasan', 'foto_proses_pengantaran', 'foto_selesai'] as $field) {
                if ($request->hasFile($field)) {
                    $validated[$field] = $request->file($field)->store($folder, 'public');
                }
            }

            // Jika Staff Gudang upload foto_selesai, update status ke Selesai
            if ($request->hasFile('foto_selesai') && $statusSebelumnya !== 'Selesai') {
                $validated['status'] = 'Selesai';
            }
        }

        $penugasanLogistik->update($validated);

        // Jika status berubah menjadi Selesai, kirim notifikasi ke Admin dan Pimpinan
        if ($statusSebelumnya !== 'Selesai' && $penugasanLogistik->status === 'Selesai') {
            $penugasanLogistik->load(['lokasiKebun', 'transportasi']);
            $adminsPimpinan = User::whereIn('role', ['Admin', 'Pimpinan'])->get();
            foreach ($adminsPimpinan as $penerima) {
                $penerima->notify(new LogistikSelesaiNotification($penugasanLogistik));
            }
        }

        return back()->with('success', 'Foto berhasil diunggah');
    }
}
