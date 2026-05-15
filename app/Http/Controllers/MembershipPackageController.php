<?php

namespace App\Http\Controllers;

use App\Models\MembershipPackage;
use Illuminate\Http\Request;

class MembershipPackageController extends Controller
{
    public function index()
    {
        $outletIds = auth()->user()->activeOutletIds();
        $packages = MembershipPackage::whereHas('outlets', function($q) use ($outletIds) {
            $q->whereIn('outlets.id', $outletIds);
        })->get();
        return view('membership_packages.index', compact('packages'));
    }

    public function create()
    {
        $outlets = \App\Models\Outlet::all();
        $activeOutlet = auth()->user()->activeOutlet();
        return view('membership_packages.create', compact('outlets', 'activeOutlet'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'outlet_ids' => 'required|array',
            'name' => 'required', 
            'price' => 'required|numeric', 
            'quota' => 'required|numeric'
        ]);
        
        $package = MembershipPackage::create($request->all());
        $package->outlets()->sync($request->outlet_ids);
        
        return redirect()->route('membership-packages.index')->with('success', 'Paket berhasil dibuat dan ditugaskan!');
    }

    public function edit(MembershipPackage $membershipPackage)
    {
        $outlets = \App\Models\Outlet::all();
        return view('membership_packages.edit', compact('membershipPackage', 'outlets'));
    }

    public function update(Request $request, MembershipPackage $membershipPackage)
    {
        $request->validate([
            'outlet_ids' => 'required|array',
            'name' => 'required', 
            'price' => 'required|numeric', 
            'quota' => 'required|numeric'
        ]);
        
        $membershipPackage->update($request->all());
        $membershipPackage->outlets()->sync($request->outlet_ids);
        
        return redirect()->route('membership-packages.index')->with('success', 'Paket diperbarui!');
    }

    public function destroy(MembershipPackage $membershipPackage)
    {
        $membershipPackage->delete();
        return redirect()->route('membership-packages.index')->with('success', 'Paket dihapus!');
    }
}
