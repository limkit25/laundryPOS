<?php

namespace App\Http\Controllers;

use App\Models\Service;
use App\Models\Outlet;
use Illuminate\Http\Request;

class ServiceController extends Controller
{
    public function index()
    {
        $outletIds = auth()->user()->activeOutletIds();
        $services = Service::whereHas('outlets', function($q) use ($outletIds) {
            $q->whereIn('outlets.id', $outletIds);
        })->with('outlets')->get();
        return view('services.index', compact('services'));
    }

    public function create()
    {
        $outlets = Outlet::all();
        $activeOutlet = auth()->user()->activeOutlet();
        return view('services.create', compact('outlets', 'activeOutlet'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'outlet_ids' => 'required|array',
            'name' => 'required',
            'category' => 'required',
            'price' => 'required|numeric',
            'unit' => 'required',
        ]);

        $service = Service::create($request->all());
        $service->outlets()->sync($request->outlet_ids);

        return redirect()->route('services.index')->with('success', 'Layanan berhasil ditambahkan ke outlet terpilih!');
    }

    public function edit(Service $service)
    {
        $outlets = Outlet::all();
        return view('services.edit', compact('service', 'outlets'));
    }

    public function update(Request $request, Service $service)
    {
        $request->validate([
            'outlet_ids' => 'required|array',
            'name' => 'required',
            'category' => 'required',
            'price' => 'required|numeric',
            'unit' => 'required',
        ]);

        $service->update($request->all());
        $service->outlets()->sync($request->outlet_ids);

        return redirect()->route('services.index')->with('success', 'Layanan berhasil diperbarui!');
    }

    public function destroy(Service $service)
    {
        $service->delete();
        return redirect()->route('services.index')->with('success', 'Layanan berhasil dihapus!');
    }
}
