<?php

namespace App\Http\Controllers;

use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;

class SettingController extends Controller
{
    public function index()
    {
        // Restriction: Only superadmin can access settings
        if (auth()->user()->role !== 'superadmin') {
            return redirect('/')->with('error', 'Hanya Superadmin yang dapat mengakses pengaturan sistem.');
        }

        $appName = Setting::get('app_name', 'SYSDOS DRY');
        $logoPath = Setting::get('logo_path');

        return view('settings.index', compact('appName', 'logoPath'));
    }

    public function update(Request $request)
    {
        // Restriction: Only superadmin can change settings
        if (auth()->user()->role !== 'superadmin') {
            return redirect('/')->with('error', 'Hanya Superadmin yang dapat mengubah pengaturan sistem.');
        }

        $request->validate([
            'app_name' => 'required|string|max:255',
            'logo' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);

        Setting::set('app_name', $request->app_name);

        if ($request->hasFile('logo')) {
            // Delete old logo if exists
            $oldLogo = Setting::get('logo_path');
            if ($oldLogo && File::exists(public_path($oldLogo))) {
                File::delete(public_path($oldLogo));
            }

            $file = $request->file('logo');
            $filename = 'logo_' . time() . '.' . $file->getClientOriginalExtension();
            
            // Move file directly to public/uploads directory for maximum reliability
            $file->move(public_path('uploads'), $filename);
            
            Setting::set('logo_path', 'uploads/' . $filename);
        }

        return redirect()->route('settings.index')->with('success', 'Pengaturan web berhasil diperbarui!');
    }

    public function deleteLogo()
    {
        // Restriction: Only superadmin
        if (auth()->user()->role !== 'superadmin') {
            return redirect('/')->with('error', 'Unauthorized');
        }

        $logoPath = Setting::get('logo_path');
        if ($logoPath && File::exists(public_path($logoPath))) {
            File::delete(public_path($logoPath));
        }

        Setting::set('logo_path', null);

        return redirect()->route('settings.index')->with('success', 'Logo berhasil dihapus, menggunakan nama teks default.');
    }
}
