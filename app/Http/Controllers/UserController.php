<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Outlet;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function index()
    {
        // Hanya Superadmin yang bisa akses management user
        if (auth()->user()->role !== 'superadmin') {
            return redirect('/')->with('error', 'Unauthorized');
        }

        $users = User::with('outlets')->get();
        $outlets = Outlet::all();
        return view('users.index', compact('users', 'outlets'));
    }

    public function create()
    {
        $outlets = Outlet::all();
        return view('users.create', compact('outlets'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8',
            'role' => 'required|in:superadmin,manager,kasir',
            'outlet_ids' => 'required_if:role,manager,kasir|array',
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => $request->role,
        ]);

        if ($request->role !== 'superadmin') {
            $user->outlets()->sync($request->outlet_ids);
        }

        return redirect()->route('users.index')->with('success', 'User berhasil ditambahkan');
    }

    public function edit(User $user)
    {
        $outlets = Outlet::all();
        return view('users.edit', compact('user', 'outlets'));
    }

    public function update(Request $request, User $user)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,' . $user->id,
            'role' => 'required|in:superadmin,manager,kasir',
            'outlet_ids' => 'required_if:role,manager,kasir|array',
        ]);

        $data = [
            'name' => $request->name,
            'email' => $request->email,
            'role' => $request->role,
        ];

        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }

        $user->update($data);

        if ($request->role !== 'superadmin') {
            $user->outlets()->sync($request->outlet_ids);
        } else {
            $user->outlets()->detach();
        }

        return redirect()->route('users.index')->with('success', 'User berhasil diperbarui');
    }

    public function destroy(User $user)
    {
        $user->delete();
        return redirect()->back()->with('success', 'User berhasil dihapus');
    }
}
