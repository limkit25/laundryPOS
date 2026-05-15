@extends('layouts.app')
@section('title', 'Edit Paket - SYSDOS DRY')
@section('content')
<h1 class="h3 mb-3">Edit Paket Membership</h1>
<div class="row">
    <div class="col-md-6">
        <div class="card">
            <div class="card-body">
                <form action="{{ route('membership-packages.update', $membershipPackage->id) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="mb-3">
                        <label class="form-label">Assign ke Outlet (Bisa pilih banyak)</label>
                        <select name="outlet_ids[]" class="form-select" multiple required style="height: 120px;">
                            @php
                                $assignedIds = $membershipPackage->outlets->pluck('id')->toArray();
                            @endphp
                            @foreach($outlets as $outlet)
                                <option value="{{ $outlet->id }}" {{ in_array($outlet->id, $assignedIds) ? 'selected' : '' }}>{{ $outlet->name }}</option>
                            @endforeach
                        </select>
                        <small class="text-muted">Tahan Ctrl/Cmd untuk memilih lebih dari satu.</small>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Nama Paket</label>
                        <input type="text" name="name" class="form-control" value="{{ $membershipPackage->name }}" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Harga (Rp)</label>
                        <input type="number" name="price" class="form-control" value="{{ $membershipPackage->price }}" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Kuota</label>
                        <input type="number" step="0.1" name="quota" class="form-control" value="{{ $membershipPackage->quota }}" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Kategori</label>
                        <select name="category" class="form-select">
                            <option value="Kiloan" {{ $membershipPackage->category == 'Kiloan' ? 'selected' : '' }}>Kiloan</option>
                            <option value="Satuan" {{ $membershipPackage->category == 'Satuan' ? 'selected' : '' }}>Satuan</option>
                        </select>
                    </div>
                    <div class="d-flex justify-content-between">
                        <a href="{{ route('membership-packages.index') }}" class="btn btn-secondary">Batal</a>
                        <button type="submit" class="btn btn-primary">Update Paket</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
