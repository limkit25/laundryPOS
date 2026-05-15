@extends('layouts.app')
@section('title', 'Langganan Paket - SYSDOS DRY')
@section('content')
<h1 class="h3 mb-3">Langganan Paket Membership</h1>
<div class="row">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">Pilih Paket untuk <strong>{{ $member->name }}</strong></h5>
            </div>
            <div class="card-body">
                <div class="mb-4">
                    <p class="text-muted">Pilih paket membership yang ingin ditambahkan ke saldo member ini. Pastikan pembayaran telah diterima sebelum memproses.</p>
                    <div class="p-3 bg-light rounded">
                        <div><strong>Saldo Saat Ini:</strong></div>
                        <div class="d-flex gap-3 mt-1">
                            <span><i class="align-middle me-1" data-feather="box"></i> Kiloan: <strong>{{ $member->balance_kiloan }} kg</strong></span>
                            <span><i class="align-middle me-1" data-feather="shopping-bag"></i> Satuan: <strong>{{ $member->balance_satuan }} pcs</strong></span>
                        </div>
                    </div>
                </div>

                <form action="{{ route('members.subscribe.process', $member->id) }}" method="POST">
                    @csrf
                    <div class="mb-4">
                        <label class="form-label">Pilih Paket Membership</label>
                        <select name="package_id" class="form-select form-select-lg" required>
                            <option value="" selected disabled>-- Pilih Paket --</option>
                            @foreach($packages as $package)
                                <option value="{{ $package->id }}">
                                    {{ $package->name }} - Rp {{ number_format($package->price, 0, ',', '.') }} 
                                    ({{ $package->quota }} {{ $package->category == 'Kiloan' ? 'kg' : 'pcs' }})
                                </option>
                            @endforeach
                        </select>
                    </div>
                    
                    <div class="alert alert-info py-2 small">
                        <i class="align-middle me-1" data-feather="info"></i> 
                        Saldo member akan bertambah otomatis sesuai kuota paket setelah Anda klik tombol di bawah.
                    </div>

                    <div class="d-flex justify-content-between mt-4">
                        <a href="{{ route('members.index') }}" class="btn btn-secondary">Batal</a>
                        <button type="submit" class="btn btn-success">Proses Langganan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
