@extends('layouts.app')

@section('title', 'Tambah Metode Pembayaran')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h3 mb-0 text-gray-800">Tambah Metode Pembayaran</h1>
    <a href="{{ route('payment-methods.index') }}" class="btn btn-secondary shadow-sm">
        <i class="fas fa-arrow-left fa-sm text-white-50"></i> Kembali
    </a>
</div>

<div class="row">
    <div class="col-lg-8">
        <div class="card shadow mb-4 border-0">
            <div class="card-header py-3 bg-white">
                <h6 class="m-0 font-weight-bold text-primary">Detail Metode Pembayaran</h6>
            </div>
            <div class="card-body">
                <form action="{{ route('payment-methods.store') }}" method="POST">
                    @csrf
                    
                    @if(auth()->user()->role === 'superadmin')
                    <div class="mb-3">
                        <label class="form-label fw-bold">Outlet (Opsional)</label>
                        <select class="form-select @error('outlet_id') is-invalid @enderror" name="outlet_id">
                            <option value="">-- Berlaku untuk Semua Outlet (Global) --</option>
                            @foreach($outlets as $outlet)
                                <option value="{{ $outlet->id }}" {{ old('outlet_id') == $outlet->id ? 'selected' : '' }}>{{ $outlet->name }}</option>
                            @endforeach
                        </select>
                        <small class="text-muted">Biarkan kosong jika metode ini berlaku untuk semua outlet.</small>
                        @error('outlet_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    @endif

                    <div class="mb-3">
                        <label class="form-label fw-bold">Nama Metode <span class="text-danger">*</span></label>
                        <input type="text" class="form-control @error('name') is-invalid @enderror" name="name" value="{{ old('name') }}" placeholder="Contoh: Transfer BCA, GOPAY, Tunai Laci 1" required>
                        @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold">Tipe Kategori <span class="text-danger">*</span></label>
                        <select class="form-select @error('type') is-invalid @enderror" name="type" required>
                            <option value="Tunai" {{ old('type') == 'Tunai' ? 'selected' : '' }}>Tunai (Cash)</option>
                            <option value="Transfer" {{ old('type') == 'Transfer' ? 'selected' : '' }}>Transfer Bank</option>
                            <option value="QRIS" {{ old('type') == 'QRIS' ? 'selected' : '' }}>QRIS / E-Wallet</option>
                            <option value="Membership" {{ old('type') == 'Membership' ? 'selected' : '' }}>Membership</option>
                            <option value="Lainnya" {{ old('type') == 'Lainnya' ? 'selected' : '' }}>Lainnya</option>
                        </select>
                        <small class="text-muted">Pilih tipe agar dikategorikan dengan benar di laporan keuangan.</small>
                        @error('type')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-4 form-check form-switch mt-4">
                        <input class="form-check-input" type="checkbox" role="switch" id="isActiveSwitch" name="is_active" value="1" {{ old('is_active', true) ? 'checked' : '' }}>
                        <label class="form-check-label fw-bold" for="isActiveSwitch">Aktifkan Metode Ini</label>
                    </div>

                    <div class="d-grid">
                        <button type="submit" class="btn btn-primary btn-lg"><i class="fas fa-save me-2"></i> Simpan Metode Pembayaran</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="card shadow mb-4 bg-light border-0">
            <div class="card-body">
                <h5 class="fw-bold"><i class="fas fa-info-circle text-primary me-2"></i> Informasi</h5>
                <p class="text-muted mb-0">Metode pembayaran yang Anda tambahkan di sini akan otomatis disinkronkan dan muncul di aplikasi Android POS kasir saat mereka memproses pembayaran transaksi.</p>
            </div>
        </div>
    </div>
</div>
@endsection
