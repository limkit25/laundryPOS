@extends('layouts.app')

@section('title', 'Tambah User - SYSDOS DRY')

@section('content')
<div class="mb-3">
    <h1 class="h3 d-inline align-middle"><strong>Tambah</strong> User Baru</h1>
</div>

<div class="row">
    <div class="col-12 col-xl-6">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title">Informasi User</h5>
                <h6 class="card-subtitle text-muted">Pastikan email yang dimasukkan valid untuk login.</h6>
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

                <form action="{{ route('users.store') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label">Nama Lengkap</label>
                        <input type="text" name="name" class="form-control" required placeholder="Misal: Ahmad Kasir" value="{{ old('name') }}">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Email</label>
                        <input type="email" name="email" class="form-control" required placeholder="email@contoh.com" value="{{ old('email') }}">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Password</label>
                        <input type="password" name="password" class="form-control" required placeholder="Minimal 8 karakter">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Role</label>
                        <select name="role" class="form-select" required>
                            <option value="kasir" {{ old('role') == 'kasir' ? 'selected' : '' }}>Kasir</option>
                            <option value="manager" {{ old('role') == 'manager' ? 'selected' : '' }}>Manager</option>
                            <option value="superadmin" {{ old('role') == 'superadmin' ? 'selected' : '' }}>Superadmin</option>
                        </select>
                    </div>
                    <div class="mb-3" id="outlet_selection">
                        <label class="form-label">Outlet Assignment (Bisa pilih lebih dari satu)</label>
                        <select name="outlet_ids[]" class="form-select" multiple style="height: 150px;">
                            @foreach($outlets as $outlet)
                                <option value="{{ $outlet->id }}" {{ (is_array(old('outlet_ids')) && in_array($outlet->id, old('outlet_ids'))) ? 'selected' : '' }}>{{ $outlet->name }}</option>
                            @endforeach
                        </select>
                        <small class="text-muted text-info">Tahan tombol <strong>Ctrl</strong> (Windows) atau <strong>Command</strong> (Mac) untuk memilih lebih dari satu outlet.</small>
                    </div>
                    <div class="mt-4">
                        <button type="submit" class="btn btn-primary">Simpan User</button>
                        <a href="{{ route('users.index') }}" class="btn btn-secondary">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
