@extends('layouts.app')

@section('title', 'Master Voucher Promo')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h3 mb-0 text-gray-800">Master Voucher Promo</h1>
    <a href="{{ route('vouchers.create') }}" class="btn btn-primary shadow-sm">
        <i class="fas fa-plus fa-sm text-white-50"></i> Tambah Voucher Baru
    </a>
</div>

@if (session('success'))
<div class="alert alert-success border-left-success alert-dismissible fade show shadow-sm" role="alert">
    {{ session('success') }}
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
</div>
@endif

<div class="card shadow mb-4 border-0">
    <div class="card-header py-3 bg-white d-flex align-items-center">
        <h6 class="m-0 font-weight-bold text-primary"><i class="fas fa-ticket-alt me-2"></i>Daftar Voucher & Promo Aktif</h6>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th>Kode Promo</th>
                        <th>Nilai Diskon</th>
                        <th>Min. Transaksi</th>
                        <th>Masa Berlaku</th>
                        <th>Status</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($vouchers as $voucher)
                    <tr>
                        <td>
                            <span class="badge bg-dark fs-6 px-3 py-2 text-monospace shadow-sm">{{ $voucher->code }}</span>
                            @if($voucher->outlet)
                                <div class="mt-1"><small class="text-muted"><i class="fas fa-store"></i> {{ $voucher->outlet->name }}</small></div>
                            @endif
                        </td>
                        <td>
                            @if($voucher->discount_type == 'percentage')
                                <h5 class="mb-0 text-success fw-bold">{{ $voucher->discount_value }}%</h5>
                            @else
                                <h5 class="mb-0 text-primary fw-bold">Rp {{ number_format($voucher->discount_value, 0, ',', '.') }}</h5>
                            @endif
                        </td>
                        <td>
                            @if($voucher->min_transaction > 0)
                                Rp {{ number_format($voucher->min_transaction, 0, ',', '.') }}
                            @else
                                <span class="text-muted fst-italic">Tanpa minimal</span>
                            @endif
                        </td>
                        <td>
                            @if($voucher->start_date && $voucher->end_date)
                                {{ \Carbon\Carbon::parse($voucher->start_date)->format('d M Y') }} s/d <br>
                                <strong>{{ \Carbon\Carbon::parse($voucher->end_date)->format('d M Y') }}</strong>
                            @else
                                <span class="badge bg-secondary">Berlaku Selamanya</span>
                            @endif
                        </td>
                        <td>
                            @if($voucher->is_active)
                                @if($voucher->end_date && \Carbon\Carbon::parse($voucher->end_date)->isPast())
                                    <span class="badge bg-warning text-dark rounded-pill px-3">Kedaluwarsa</span>
                                @else
                                    <span class="badge bg-success rounded-pill px-3">Aktif</span>
                                @endif
                            @else
                                <span class="badge bg-danger rounded-pill px-3">Nonaktif</span>
                            @endif
                        </td>
                        <td class="text-center">
                            <a href="{{ route('vouchers.edit', $voucher) }}" class="btn btn-sm btn-warning">
                                <i class="fas fa-edit"></i> Edit
                            </a>
                            <form action="{{ route('vouchers.destroy', $voucher) }}" method="POST" class="d-inline" onsubmit="return confirm('Menghapus voucher ini tidak akan memengaruhi transaksi lama, namun tidak bisa dipakai lagi ke depannya. Yakin hapus?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger">
                                    <i class="fas fa-trash"></i> Hapus
                                </button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center py-4 text-muted">
                            <i class="fas fa-ticket-alt fs-2 mb-3 d-block text-gray-300"></i>
                            Belum ada voucher promo yang dibuat.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
