<?php

namespace App\Http\Controllers;

use App\Models\LokasiKebun;
use App\Models\Gallery;
use App\Models\Panen;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $lokasiKebuns = LokasiKebun::where('status', 'Aktif')->limit(6)->get();
        $galleries = Gallery::where('is_active', true)->orderBy('tanggal', 'desc')->limit(8)->get();

        $stats = [
            'total_kebun' => LokasiKebun::where('status', 'Aktif')->count(),
            'total_panen' => Panen::where('status', 'Selesai')->count(),
            'total_gallery' => Gallery::where('is_active', true)->count(),
        ];

        return view('public.home', compact('lokasiKebuns', 'galleries', 'stats'));
    }

    public function profil()
    {
        return view('public.profil');
    }

    public function gallery(Request $request)
    {
        $query = Gallery::with('lokasiKebun')->where('is_active', true);

        if ($request->has('kategori') && $request->kategori) {
            $query->where('kategori', $request->kategori);
        }

        $galleries = $query->orderBy('tanggal', 'desc')->paginate(12);
        return view('public.gallery', compact('galleries'));
    }
}
