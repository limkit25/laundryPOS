@extends('layouts.app')

@section('title', 'Edit Outlet - SYSDOS DRY')

@section('content')
<h1 class="h3 mb-3"><strong>Edit</strong> Outlet</h1>

<div class="row">
    <div class="col-md-6">
        <div class="card">
            <div class="card-body">
                <form action="{{ route('outlets.update', $outlet->id) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="mb-3">
                        <label class="form-label">Nama Outlet</label>
                        <input type="text" name="name" class="form-control" value="{{ $outlet->name }}" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Alamat</label>
                        <textarea name="address" class="form-control" rows="3">{{ $outlet->address }}</textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">No. Telepon</label>
                        <input type="text" name="phone" class="form-control" value="{{ $outlet->phone }}">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Pesan Kaki Nota (Footer)</label>
                        <textarea name="receipt_footer" class="form-control" rows="2">{{ $outlet->receipt_footer }}</textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Access Token (API Key)</label>
                        <div class="input-group">
                            <input type="text" name="access_token" id="access_token" class="form-control" value="{{ $outlet->access_token }}" readonly>
                            <button class="btn btn-outline-secondary" type="button" onclick="generateToken()">Regenerate</button>
                        </div>
                        <small class="text-muted">Token ini digunakan aplikasi Android untuk menghubungkan data ke cabang ini.</small>
                    </div>

                    <script>
                    function generateToken() {
                        if (!confirm("Regenerate token akan memutus koneksi aplikasi Android yang menggunakan token lama. Lanjutkan?")) return;
                        const charset = "ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz0123456789";
                        let token = "";
                        for (let i = 0; i < 32; i++) {
                            token += charset.charAt(Math.floor(Math.random() * charset.length));
                        }
                        document.getElementById('access_token').value = token;
                    }
                    </script>
                    <div class="mt-4">
                        <button type="submit" class="btn btn-primary">Update Outlet</button>
                        <a href="{{ route('outlets.index') }}" class="btn btn-link">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
