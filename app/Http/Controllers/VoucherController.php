<?php

namespace App\Http\Controllers;

use App\Models\Voucher;
use App\Models\Outlet;
use Illuminate\Http\Request;

class VoucherController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        if ($user->role === 'kasir') abort(403);

        $vouchers = Voucher::when($user->role === 'manager', function ($q) use ($user) {
            $q->whereNull('outlet_id')->orWhere('outlet_id', $user->outlet_id);
        })->get();

        return view('vouchers.index', compact('vouchers'));
    }

    public function create()
    {
        $user = auth()->user();
        if ($user->role === 'kasir') abort(403);

        $outlets = $user->role === 'superadmin' ? Outlet::all() : [];
        return view('vouchers.create', compact('outlets'));
    }

    public function store(Request $request)
    {
        $user = auth()->user();
        if ($user->role === 'kasir') abort(403);

        $request->validate([
            'code' => 'required|string|unique:vouchers,code|max:50',
            'discount_type' => 'required|in:percentage,fixed',
            'discount_value' => 'required|numeric|min:0',
            'min_transaction' => 'nullable|numeric|min:0',
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
            'is_active' => 'boolean'
        ]);

        Voucher::create([
            'code' => strtoupper($request->code),
            'discount_type' => $request->discount_type,
            'discount_value' => $request->discount_value,
            'min_transaction' => $request->min_transaction ?? 0,
            'start_date' => $request->start_date,
            'end_date' => $request->end_date,
            'outlet_id' => $user->role === 'superadmin' ? $request->outlet_id : $user->outlet_id,
            'is_active' => $request->has('is_active'),
        ]);

        return redirect()->route('vouchers.index')->with('success', 'Voucher Promo berhasil ditambahkan.');
    }

    public function edit(Voucher $voucher)
    {
        $user = auth()->user();
        if ($user->role === 'kasir') abort(403);
        if ($user->role === 'manager' && $voucher->outlet_id !== $user->outlet_id && $voucher->outlet_id !== null) abort(403);

        $outlets = $user->role === 'superadmin' ? Outlet::all() : [];
        return view('vouchers.edit', compact('voucher', 'outlets'));
    }

    public function update(Request $request, Voucher $voucher)
    {
        $user = auth()->user();
        if ($user->role === 'kasir') abort(403);
        if ($user->role === 'manager' && $voucher->outlet_id !== $user->outlet_id && $voucher->outlet_id !== null) abort(403);

        $request->validate([
            'code' => 'required|string|max:50|unique:vouchers,code,' . $voucher->id,
            'discount_type' => 'required|in:percentage,fixed',
            'discount_value' => 'required|numeric|min:0',
            'min_transaction' => 'nullable|numeric|min:0',
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
            'is_active' => 'boolean'
        ]);

        $voucher->update([
            'code' => strtoupper($request->code),
            'discount_type' => $request->discount_type,
            'discount_value' => $request->discount_value,
            'min_transaction' => $request->min_transaction ?? 0,
            'start_date' => $request->start_date,
            'end_date' => $request->end_date,
            'outlet_id' => $user->role === 'superadmin' ? $request->outlet_id : $user->outlet_id,
            'is_active' => $request->has('is_active'),
        ]);

        return redirect()->route('vouchers.index')->with('success', 'Voucher Promo berhasil diperbarui.');
    }

    public function destroy(Voucher $voucher)
    {
        $user = auth()->user();
        if ($user->role === 'kasir') abort(403);
        if ($user->role === 'manager' && $voucher->outlet_id !== $user->outlet_id) abort(403);

        $voucher->delete();
        return redirect()->route('vouchers.index')->with('success', 'Voucher Promo berhasil dihapus.');
    }
}
