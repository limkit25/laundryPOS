<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Outlet;

class OutletSwitcherController extends Controller
{
    public function switch(Request $request)
    {
        $outletId = $request->outlet_id;
        $user = auth()->user();

        if ($outletId === 'all') {
            session(['active_outlet_id' => 'all']);
            return back()->with('success', 'Sekarang menampilkan data dari semua cabang.');
        }

        // Security check
        if ($user->role === 'superadmin') {
            session(['active_outlet_id' => $outletId]);
        } else {
            $hasAccess = $user->outlets()->where('outlets.id', $outletId)->exists();
            if ($hasAccess) {
                session(['active_outlet_id' => $outletId]);
            }
        }

        return back()->with('success', 'Outlet berhasil diganti.');
    }
}
