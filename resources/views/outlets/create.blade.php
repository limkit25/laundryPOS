@extends('layouts.app')

@section('title', 'Tambah Outlet - SYSDOS DRY')

@section('content')
<h1 class="h3 mb-3"><strong>Tambah</strong> Outlet Baru</h1>

<div class="row">
    <div class="col-md-6">
        <div class="card">
            <div class="card-body">
                <form action="{{ route('outlets.store') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label">Nama Outlet</label>
                        <input type="text" name="name" class="form-control" placeholder="Cth: Cabang Mawar" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Alamat</label>
                        <textarea name="address" class="form-control" rows="3" placeholder="Alamat lengkap cabang"></textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">No. Telepon</label>
                        <input type="text" name="phone" class="form-control" placeholder="0812xxxx">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Pesan Kaki Nota (Footer)</label>
                        <textarea name="receipt_footer" class="form-control" rows="2" placeholder="Pesan di bawah struk"></textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Access Token (API Key)</label>
                        <div class="input-group">
                            <input type="text" name="access_token" id="access_token" class="form-control" placeholder="Token untuk sinkronisasi Android" readonly>
                            <button class="btn btn-outline-secondary" type="button" onclick="generateToken()">Generate</button>
                        </div>
                        <small class="text-muted">Gunakan token ini di aplikasi Android untuk sinkronisasi.</small>
                    </div>

                    <script>
                    function generateToken() {
                        const charset = "ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz0123456789";
                        let token = "";
                        for (let i = 0; i < 32; i++) {
                            token += charset.charAt(Math.floor(Math.random() * charset.length));
                        }
                        document.getElementById('access_token').value = token;
                    }
                    </script>
                    <div class="mt-4">
                        <button type="submit" class="btn btn-primary">Simpan Outlet</button>
                        <a href="{{ route('outlets.index') }}" class="btn btn-link">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
