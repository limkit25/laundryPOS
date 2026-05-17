<?php

namespace App\Http\Controllers;

use App\Models\PaymentMethod;
use App\Models\Outlet;
use Illuminate\Http\Request;

class PaymentMethodController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        if ($user->role === 'kasir') abort(403);

        $methods = PaymentMethod::when($user->role === 'manager', function ($q) use ($user) {
            $q->whereNull('outlet_id')->orWhere('outlet_id', $user->outlet_id);
        })->get();

        return view('payment_methods.index', compact('methods'));
    }

    public function create()
    {
        $user = auth()->user();
        if ($user->role === 'kasir') abort(403);

        $outlets = $user->role === 'superadmin' ? Outlet::all() : [];
        return view('payment_methods.create', compact('outlets'));
    }

    public function store(Request $request)
    {
        $user = auth()->user();
        if ($user->role === 'kasir') abort(403);

        $request->validate([
            'name' => 'required|string|max:255',
            'type' => 'required|string',
            'is_active' => 'boolean'
        ]);

        PaymentMethod::create([
            'name' => $request->name,
            'type' => $request->type,
            'outlet_id' => $user->role === 'superadmin' ? $request->outlet_id : $user->outlet_id,
            'is_active' => $request->has('is_active'),
        ]);

        return redirect()->route('payment-methods.index')->with('success', 'Metode Pembayaran berhasil ditambahkan.');
    }

    public function edit(PaymentMethod $paymentMethod)
    {
        $user = auth()->user();
        if ($user->role === 'kasir') abort(403);
        if ($user->role === 'manager' && $paymentMethod->outlet_id !== $user->outlet_id && $paymentMethod->outlet_id !== null) abort(403);

        $outlets = $user->role === 'superadmin' ? Outlet::all() : [];
        return view('payment_methods.edit', compact('paymentMethod', 'outlets'));
    }

    public function update(Request $request, PaymentMethod $paymentMethod)
    {
        $user = auth()->user();
        if ($user->role === 'kasir') abort(403);
        if ($user->role === 'manager' && $paymentMethod->outlet_id !== $user->outlet_id && $paymentMethod->outlet_id !== null) abort(403);

        $request->validate([
            'name' => 'required|string|max:255',
            'type' => 'required|string',
            'is_active' => 'boolean'
        ]);

        $paymentMethod->update([
            'name' => $request->name,
            'type' => $request->type,
            'outlet_id' => $user->role === 'superadmin' ? $request->outlet_id : $user->outlet_id,
            'is_active' => $request->has('is_active'),
        ]);

        return redirect()->route('payment-methods.index')->with('success', 'Metode Pembayaran berhasil diperbarui.');
    }

    public function destroy(PaymentMethod $paymentMethod)
    {
        $user = auth()->user();
        if ($user->role === 'kasir') abort(403);
        if ($user->role === 'manager' && $paymentMethod->outlet_id !== $user->outlet_id) abort(403);

        $paymentMethod->delete();
        return redirect()->route('payment-methods.index')->with('success', 'Metode Pembayaran berhasil dihapus.');
    }
}
