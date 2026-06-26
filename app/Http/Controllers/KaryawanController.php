<?php

namespace App\Http\Controllers;

use App\Models\Karyawan;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

class KaryawanController extends Controller
{
    public function __construct()
    {
        // Middleware untuk memeriksa hak akses
        $this->middleware(function ($request, $next) {
            $userId = Auth::id();
            $user = $userId ? User::find($userId) : null;
            if ($user->role !== 'Admin') {
                abort(403, 'Hanya Admin yang memiliki akses untuk memodifikasi data Karyawan.');
            }
            return $next($request);
        })->only(['create', 'store', 'edit', 'update', 'destroy']);
    }

    public function index(Request $request)
    {
        $query = Karyawan::with('user');

        if ($request->has('search') && $request->search) {
            $query->where('nama', 'like', '%' . $request->search . '%')
                ->orWhere('no_ktp', 'like', '%' . $request->search . '%');
        }

        if ($request->has('jabatan') && $request->jabatan) {
            $query->where('jabatan', $request->jabatan);
        }

        if ($request->has('status') && $request->status) {
            $query->where('status', $request->status);
        }

        $karyawans = $query->orderBy('nama')->paginate(10);
        return view('karyawan.index', compact('karyawans'));
    }

    public function create()
    {
        return view('karyawan.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:100',
            'no_ktp' => 'nullable|string|max:20|unique:karyawan,no_ktp',
            'no_telepon' => 'nullable|string|max:20',
            'alamat' => 'nullable|string',
            'tanggal_lahir' => 'nullable|date',
            'jenis_kelamin' => 'nullable|in:L,P',
            'jabatan' => 'required|in:Pimpinan,Staf,Driver,Staff Gudang',
            'status' => 'required|in:Aktif,Nonaktif,Cuti',
            'tanggal_masuk' => 'nullable|date',
            'foto' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:8',
        ]);


        $karyawan = DB::transaction(function () use ($validated, $request) {
            $role = match ($validated['jabatan']) {
                'Pimpinan' => 'Pimpinan',
                'Driver' => 'Driver',
                'Staff Gudang' => 'Staff_Gudang',
                default => 'Karyawan'
            };

            // Buat User terlebih dahulu
            $user = User::create([
                'name' => $validated['nama'],
                'email' => $validated['email'],
                'password' => Hash::make($validated['password']),
                'role' => $role,
            ]);

            // Siapkan data karyawan dengan user_id
            $karyawanData = $validated;
            $karyawanData['user_id'] = $user->id;

            // Handle upload foto
            if ($request->hasFile('foto')) {
                $karyawanData['foto'] = $request->file('foto')->store('karyawan', 'public');
            }

            // Hapus email dan password dari array karyawanData
            unset($karyawanData['email'], $karyawanData['password']);

            // Buat Karyawan
            return Karyawan::create($karyawanData);
        });

        return redirect()->route('karyawan.index')
            ->with('success', 'Karyawan berhasil ditambahkan dan akun login berhasil dibuat');
    }

    public function show(Karyawan $karyawan)
    {
        return view('karyawan.show', compact('karyawan'));
    }

    public function edit(Karyawan $karyawan)
    {
        return view('karyawan.edit', compact('karyawan'));
    }

    public function update(Request $request, Karyawan $karyawan)
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:100',
            'no_ktp' => 'nullable|string|max:20|unique:karyawan,no_ktp,' . $karyawan->id,
            'no_telepon' => 'nullable|string|max:20',
            'alamat' => 'nullable|string',
            'tanggal_lahir' => 'nullable|date',
            'jenis_kelamin' => 'nullable|in:L,P',
            // PERBAIKAN 1: Sederhanakan opsi validasi jabatan menjadi Pimpinan dan Staf
            'jabatan' => 'required|in:Pimpinan,Staf,Driver,Staff Gudang',
            'status' => 'required|in:Aktif,Nonaktif,Cuti',
            'tanggal_masuk' => 'nullable|date',
            'foto' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        if ($request->hasFile('foto')) {
            // Opsional: Hapus foto lama di storage jika ingin hemat ruang berkas
            $validated['foto'] = $request->file('foto')->store('karyawan', 'public');
        }

        // Update data profil di tabel karyawan
        $karyawan->update($validated);

        // PERBAIKAN 2: Sinkronkan Nama sekaligus Role Akun Login di tabel users
        if ($karyawan->user) {
            // Tentukan role baru berdasarkan perubahan jabatan
            $newRole = match ($validated['jabatan']) {
                'Pimpinan' => 'Pimpinan',
                'Driver' => 'Driver',
                'Staff Gudang' => 'Staff_Gudang',
                default => 'Karyawan'
            };

            $karyawan->user->update([
                'name' => $validated['nama'],
                'role' => $newRole // <--- Otomatis ikut berubah di database users
            ]);
        }

        return redirect()->route('karyawan.index')
            ->with('success', 'Data karyawan dan hak akses login berhasil diperbarui');
    }


    public function destroy(Karyawan $karyawan)
    {
        if ($karyawan->user_id) {
            User::where('id', $karyawan->user_id)->delete();
        }

        $karyawan->delete();

        return redirect()->route('karyawan.index')
            ->with('success', 'Karyawan berhasil dihapus');
    }
}
