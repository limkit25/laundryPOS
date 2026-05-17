@extends('layouts.app')

@section('title', 'Edit Voucher Promo')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h3 mb-0 text-gray-800">Edit Voucher Promo</h1>
    <a href="{{ route('vouchers.index') }}" class="btn btn-secondary shadow-sm">
        <i class="fas fa-arrow-left fa-sm text-white-50"></i> Kembali
    </a>
</div>

<div class="row">
    <div class="col-lg-8">
        <div class="card shadow mb-4 border-0">
            <div class="card-header py-3 bg-white">
                <h6 class="m-0 font-weight-bold text-primary">Pengaturan Detail Voucher</h6>
            </div>
            <div class="card-body">
                <form action="{{ route('vouchers.update', $voucher) }}" method="POST">
                    @csrf
                    @method('PUT')
                    
                    @if(auth()->user()->role === 'superadmin')
                    <div class="mb-3">
                        <label class="form-label fw-bold">Berlaku di Outlet</label>
                        <select class="form-select @error('outlet_id') is-invalid @enderror" name="outlet_id">
                            <option value="">-- Semua Outlet (Global Promo) --</option>
                            @foreach($outlets as $outlet)
                                <option value="{{ $outlet->id }}" {{ (old('outlet_id') ?? $voucher->outlet_id) == $outlet->id ? 'selected' : '' }}>{{ $outlet->name }}</option>
                            @endforeach
                        </select>
                        <small class="text-muted">Biarkan kosong jika voucher berlaku secara nasional di semua cabang.</small>
                    </div>
                    @endif

                    <div class="mb-4">
                        <label class="form-label fw-bold text-dark">Kode Voucher (Unik) <span class="text-danger">*</span></label>
                        <input type="text" class="form-control form-control-lg text-uppercase @error('code') is-invalid @enderror" name="code" value="{{ old('code', $voucher->code) }}" placeholder="Contoh: MERDEKA45, HEMAT20" required style="letter-spacing: 2px; font-weight: bold;">
                        <small class="text-muted">Gunakan kombinasi huruf dan angka tanpa spasi.</small>
                        @error('code')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Tipe Diskon <span class="text-danger">*</span></label>
                            <select class="form-select @error('discount_type') is-invalid @enderror" name="discount_type" required>
                                <option value="percentage" {{ old('discount_type', $voucher->discount_type) == 'percentage' ? 'selected' : '' }}>Persentase (%)</option>
                                <option value="fixed" {{ old('discount_type', $voucher->discount_type) == 'fixed' ? 'selected' : '' }}>Nominal Rupiah (Rp)</option>
                            </select>
                            @error('discount_type')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Nilai Diskon <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <input type="number" step="0.01" class="form-control @error('discount_value') is-invalid @enderror" name="discount_value" value="{{ old('discount_value', $voucher->discount_value) }}" placeholder="Misal: 10 atau 15000" required>
                            </div>
                            <small class="text-muted">Masukkan angka saja. Misal: 15 untuk 15% atau 20000 untuk Rp 20.000.</small>
                            @error('discount_value')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold">Minimal Transaksi (Opsional)</label>
                        <div class="input-group">
                            <span class="input-group-text">Rp</span>
                            <input type="number" class="form-control @error('min_transaction') is-invalid @enderror" name="min_transaction" value="{{ old('min_transaction', $voucher->min_transaction) }}">
                        </div>
                        <small class="text-muted">Syarat minimal belanja agar voucher bisa dipakai. Isi 0 jika tanpa minimal.</small>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Tanggal Mulai Berlaku</label>
                            <input type="date" class="form-control @error('start_date') is-invalid @enderror" name="start_date" value="{{ old('start_date', $voucher->start_date) }}">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Tanggal Kedaluwarsa</label>
                            <input type="date" class="form-control @error('end_date') is-invalid @enderror" name="end_date" value="{{ old('end_date', $voucher->end_date) }}">
                        </div>
                        <div class="col-12 mt-1">
                            <small class="text-muted">Kosongkan kedua tanggal ini jika voucher berlaku selamanya.</small>
                        </div>
                    </div>

                    <div class="mb-4 form-check form-switch mt-4">
                        <input class="form-check-input" type="checkbox" role="switch" id="isActiveSwitch" name="is_active" value="1" {{ old('is_active', $voucher->is_active) ? 'checked' : '' }}>
                        <label class="form-check-label fw-bold" for="isActiveSwitch">Aktifkan Voucher Ini Sekarang</label>
                    </div>

                    <div class="d-grid">
                        <button type="submit" class="btn btn-warning btn-lg"><i class="fas fa-save me-2"></i> Update Voucher Promo</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
