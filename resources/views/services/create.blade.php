@extends('layouts.app')

@section('title', 'Tambah Layanan - SYSDOS DRY')

@section('content')
<h1 class="h3 mb-3"><strong>Tambah</strong> Layanan Baru</h1>

<div class="row">
    <div class="col-md-6">
        <div class="card">
            <div class="card-body">
                <form action="{{ route('services.store') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label">Assign ke Outlet (Bisa pilih banyak)</label>
                        <select name="outlet_ids[]" class="form-select" multiple required style="height: 120px;">
                            @foreach($outlets as $outlet)
                            <option value="{{ $outlet->id }}" {{ ($activeOutlet->id ?? '') == $outlet->id ? 'selected' : '' }}>{{ $outlet->name }}</option>
                            @endforeach
                        </select>
                        <small class="text-muted">Tahan Ctrl/Cmd untuk memilih lebih dari satu.</small>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Nama Layanan</label>
                        <input type="text" name="name" class="form-control" placeholder="Cth: Cuci Setrika Kiloan" required>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Kategori</label>
                            <select name="category" class="form-select">
                                <option value="Kiloan">Kiloan</option>
                                <option value="Satuan">Satuan</option>
                                <option value="Karpet">Karpet</option>
                                <option value="Lainnya">Lainnya</option>
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Satuan</label>
                            <input type="text" name="unit" class="form-control" placeholder="kg / pcs / m2" required>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Harga (Rp)</label>
                        <input type="number" name="price" class="form-control" placeholder="Cth: 7000" required>
                    </div>
                    <div class="mt-4">
                        <button type="submit" class="btn btn-primary">Simpan Layanan</button>
                        <a href="{{ route('services.index') }}" class="btn btn-link">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
