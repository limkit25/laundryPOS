@extends('layouts.app')

@section('title', 'Edit Layanan - SYSDOS DRY')

@section('content')
<h1 class="h3 mb-3"><strong>Edit</strong> Layanan</h1>

<div class="row">
    <div class="col-md-6">
        <div class="card">
            <div class="card-body">
                <form action="{{ route('services.update', $service->id) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="mb-3">
                        <label class="form-label">Assign ke Outlet (Bisa pilih banyak)</label>
                        <select name="outlet_ids[]" class="form-select" multiple required style="height: 120px;">
                            @php
                                $assignedIds = $service->outlets->pluck('id')->toArray();
                            @endphp
                            @foreach($outlets as $outlet)
                            <option value="{{ $outlet->id }}" {{ in_array($outlet->id, $assignedIds) ? 'selected' : '' }}>
                                {{ $outlet->name }}
                            </option>
                            @endforeach
                        </select>
                        <small class="text-muted">Tahan Ctrl/Cmd untuk memilih lebih dari satu.</small>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Nama Layanan</label>
                        <input type="text" name="name" class="form-control" value="{{ $service->name }}" required>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Kategori</label>
                            <select name="category" class="form-select">
                                <option value="Kiloan" {{ $service->category == 'Kiloan' ? 'selected' : '' }}>Kiloan</option>
                                <option value="Satuan" {{ $service->category == 'Satuan' ? 'selected' : '' }}>Satuan</option>
                                <option value="Karpet" {{ $service->category == 'Karpet' ? 'selected' : '' }}>Karpet</option>
                                <option value="Lainnya" {{ $service->category == 'Lainnya' ? 'selected' : '' }}>Lainnya</option>
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Satuan</label>
                            <input type="text" name="unit" class="form-control" value="{{ $service->unit }}" required>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Harga (Rp)</label>
                        <input type="number" name="price" class="form-control" value="{{ $service->price }}" required>
                    </div>
                    <div class="mt-4">
                        <button type="submit" class="btn btn-primary">Update Layanan</button>
                        <a href="{{ route('services.index') }}" class="btn btn-link">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
