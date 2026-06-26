<?php

namespace App\Http\Controllers;

use App\Models\Gallery;
use App\Models\LokasiKebun;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class GalleryController extends Controller
{
    public function __construct()
    {
        $this->middleware(function ($request, $next) {
            $userId = Auth::id();
            $user = $userId ? User::find($userId) : null;
            if ($user->role !== 'Admin') {
                abort(403, 'Hanya Admin yang memiliki akses untuk memodifikasi data Gallery.');
            }
            return $next($request);
        })->only(['create', 'store', 'edit', 'update', 'destroy']);
    }

    public function index(Request $request)
    {
        $query = Gallery::with('lokasiKebun');

        if ($request->has('search') && $request->search) {
            $query->where('judul', 'like', '%' . $request->search . '%');
        }

        if ($request->has('kategori') && $request->kategori) {
            $query->where('kategori', $request->kategori);
        }

        if ($request->has('is_active')) {
            $query->where('is_active', $request->is_active);
        }

        $galleries = $query->orderBy('tanggal', 'desc')->paginate(12);
        return view('gallery.index', compact('galleries'));
    }

    public function create()
    {
        $lokasiKebuns = LokasiKebun::where('status', 'Aktif')->orderBy('nama_kebun')->get();
        return view('gallery.create', compact('lokasiKebuns'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'judul' => 'required|string|max:200',
            'deskripsi' => 'nullable|string',
            'gambar' => 'required|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'lokasi_kebun_id' => 'nullable|exists:lokasi_kebun,id',
            'kategori' => 'required|in:Panen,Kebun,Kegiatan,Lainnya',
            'tanggal' => 'nullable|date',
            'is_active' => 'boolean',
        ]);

        if ($request->hasFile('gambar')) {
            $validated['gambar'] = $request->file('gambar')->store('gallery', 'public');
        }

        Gallery::create($validated);

        return redirect()->route('gallery.index')
            ->with('success', 'Gallery berhasil ditambahkan');
    }

    public function show(Gallery $gallery)
    {
        return view('gallery.show', compact('gallery'));
    }

    public function edit(Gallery $gallery)
    {
        $lokasiKebuns = LokasiKebun::where('status', 'Aktif')->orderBy('nama_kebun')->get();
        return view('gallery.edit', compact('gallery', 'lokasiKebuns'));
    }

    public function update(Request $request, Gallery $gallery)
    {
        $validated = $request->validate([
            'judul' => 'required|string|max:200',
            'deskripsi' => 'nullable|string',
            'gambar' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'lokasi_kebun_id' => 'nullable|exists:lokasi_kebun,id',
            'kategori' => 'required|in:Panen,Kebun,Kegiatan,Lainnya',
            'tanggal' => 'nullable|date',
            'is_active' => 'boolean',
        ]);

        if ($request->hasFile('gambar')) {
            if ($gallery->gambar && Storage::disk('public')->exists($gallery->gambar)) {
                Storage::disk('public')->delete($gallery->gambar);
            }
            $validated['gambar'] = $request->file('gambar')->store('gallery', 'public');
        }

        $gallery->update($validated);

        return redirect()->route('gallery.index')
            ->with('success', 'Gallery berhasil diperbarui');
    }

    public function destroy(Gallery $gallery)
    {
        if ($gallery->gambar && Storage::disk('public')->exists($gallery->gambar)) {
            Storage::disk('public')->delete($gallery->gambar);
        }

        $gallery->delete();

        return redirect()->route('gallery.index')
            ->with('success', 'Gallery berhasil dihapus');
    }
}
