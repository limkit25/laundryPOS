@extends('layouts.app')

@section('title', 'Edit User - SYSDOS DRY')

@section('content')
<div class="mb-3">
    <h1 class="h3 d-inline align-middle"><strong>Edit</strong> User</h1>
</div>

<div class="row">
    <div class="col-12 col-xl-6">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title">Edit Informasi: {{ $user->name }}</h5>
                <h6 class="card-subtitle text-muted">Kosongkan password jika tidak ingin menggantinya.</h6>
            </div>
            <div class="card-body">
                @if($errors->any())
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('users.update', $user->id) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="mb-3">
                        <label class="form-label">Nama Lengkap</label>
                        <input type="text" name="name" class="form-control" required value="{{ old('name', $user->name) }}">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Email</label>
                        <input type="email" name="email" class="form-control" required value="{{ old('email', $user->email) }}">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Password Baru</label>
                        <input type="password" name="password" class="form-control" placeholder="Isi hanya jika ingin ganti password">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Role</label>
                        <select name="role" class="form-select" required>
                            <option value="superadmin" {{ old('role', $user->role) == 'superadmin' ? 'selected' : '' }}>Superadmin</option>
                            <option value="manager" {{ old('role', $user->role) == 'manager' ? 'selected' : '' }}>Manager</option>
                            <option value="kasir" {{ old('role', $user->role) == 'kasir' ? 'selected' : '' }}>Kasir</option>
                        </select>
                    </div>
                    <div class="mb-3" id="outlet_selection">
                        <label class="form-label">Outlet Assignment (Bisa pilih lebih dari satu)</label>
                        <select name="outlet_ids[]" class="form-select" multiple style="height: 150px;">
                            @php
                                $assignedIds = old('outlet_ids', $user->outlets->pluck('id')->toArray());
                            @endphp
                            @foreach($outlets as $outlet)
                                <option value="{{ $outlet->id }}" {{ in_array($outlet->id, $assignedIds) ? 'selected' : '' }}>{{ $outlet->name }}</option>
                            @endforeach
                        </select>
                        <small class="text-muted text-info">Tahan tombol <strong>Ctrl</strong> (Windows) atau <strong>Command</strong> (Mac) untuk memilih lebih dari satu outlet.</small>
                    </div>
                    <div class="mt-4">
                        <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                        <a href="{{ route('users.index') }}" class="btn btn-secondary">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
