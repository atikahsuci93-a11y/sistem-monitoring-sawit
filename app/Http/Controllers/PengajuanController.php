<?php

namespace App\Http\Controllers;

use App\Models\Pengajuan;
use App\Models\User;
use App\Notifications\NewPengajuanNotification;
use App\Notifications\PengajuanStatusUpdatedNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PengajuanController extends Controller
{
    public function __construct()
    {
        $this->middleware(function ($request, $next) {
            $userId = Auth::id();
            $user = $userId ? User::find($userId) : null;
            if ($user->role !== 'Admin') {
                abort_if(in_array($request->route()->getName(), ['pengajuan.edit', 'pengajuan.update', 'pengajuan.destroy']), 403);
            }
            return $next($request);
        });
    }

    public function index(Request $request)
    {
        $query = Pengajuan::with('user');

        $userId = Auth::id();
        $user = $userId ? User::find($userId) : null;

        if ($user && $user->role === 'Pimpinan') {
            $query->where('user_id', $userId);
        }

        if ($request->has('status') && $request->status) {
            $query->where('status', $request->status);
        }

        $pengajuans = $query->orderBy('created_at', 'desc')->paginate(10);
        return view('pengajuan.index', compact('pengajuans'));
    }

    public function create()
    {
        return view('pengajuan.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'judul' => 'required|string|max:255',
            'kategori' => 'required|string|max:100',
            'deskripsi' => 'required|string',
        ]);

        $validated['user_id'] = Auth::id();

        $pengajuan = Pengajuan::create($validated);

        $admins = User::where('role', 'Admin')->get();
        foreach ($admins as $admin) {
            $admin->notify(new NewPengajuanNotification($pengajuan));
        }

        return redirect()->route('pengajuan.index')->with('success', 'Pengajuan berhasil dikirim!');
    }

    public function show(Pengajuan $pengajuan)
    {
        return view('pengajuan.show', compact('pengajuan'));
    }

    public function updateStatus(Request $request, Pengajuan $pengajuan)
    {
        $request->validate([
            'status' => 'required|in:Disetujui,Ditolak',
        ]);

        $pengajuan->update([
            'status' => $request->status,
        ]);

        $pengajuan->user->notify(new PengajuanStatusUpdatedNotification($pengajuan));

        return redirect()->route('pengajuan.index')->with('success', 'Status pengajuan berhasil diupdate!');
    }
}

