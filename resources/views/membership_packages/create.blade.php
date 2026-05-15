@extends('layouts.app')
@section('title', 'Tambah Paket - SYSDOS DRY')
@section('content')
<h1 class="h3 mb-3">Tambah Paket Membership</h1>
<div class="row"><div class="col-md-6"><div class="card"><div class="card-body">
<form action="{{ route('membership-packages.store') }}" method="POST">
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
    <div class="mb-3"><label class="form-label">Nama Paket</label><input type="text" name="name" class="form-control" placeholder="Paket 50kg" required></div>
    <div class="mb-3"><label class="form-label">Harga (Rp)</label><input type="number" name="price" class="form-control" required></div>
    <div class="mb-3"><label class="form-label">Kuota</label><input type="number" step="0.1" name="quota" class="form-control" required></div>
    <div class="mb-3"><label class="form-label">Kategori</label><select name="category" class="form-select"><option value="Kiloan">Kiloan</option><option value="Satuan">Satuan</option></select></div>
    <button type="submit" class="btn btn-primary">Simpan</button>
</form>
</div></div></div></div>
@endsection
