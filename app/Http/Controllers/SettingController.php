<?php

namespace App\Http\Controllers;

use App\Models\Setting;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class SettingController extends Controller
{
    public function __construct()
    {
        $this->middleware(function ($request, $next) {
            $userId = Auth::id();
            $user = $userId ? User::find($userId) : null;
            if ($user->role !== 'Admin') {
                abort(403, 'Hanya Admin yang memiliki akses ke pengaturan.');
            }
            return $next($request);
        });
    }

    public function index()
    {
        $settings = Setting::all()->pluck('value', 'key');
        return view('settings.index', compact('settings'));
    }

    public function update(Request $request)
    {
        $request->validate([
            'app_name' => 'required|string|max:255',
            'app_logo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'app_theme' => 'required|in:light,dark',
        ]);

        Setting::set('app_name', $request->app_name);
        Setting::set('app_theme', $request->app_theme);

        if ($request->hasFile('app_logo')) {
            $oldLogo = Setting::get('app_logo');
            if ($oldLogo) {
                Storage::disk('public')->delete($oldLogo);
            }
            $path = $request->file('app_logo')->store('settings', 'public');
            Setting::set('app_logo', $path, 'image');
        }

        return redirect()->back()->with('success', 'Pengaturan berhasil diperbarui.');
    }

    public function toggleTheme()
    {
        $current = Setting::get('app_theme', 'light');
        $new = $current === 'light' ? 'dark' : 'light';
        Setting::set('app_theme', $new);
        return response()->json(['theme' => $new]);
    }
}
