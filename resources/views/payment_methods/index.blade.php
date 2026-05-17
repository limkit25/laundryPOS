@extends('layouts.app')

@section('title', 'Master Metode Pembayaran')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h3 mb-0 text-gray-800">Master Metode Pembayaran</h1>
    <a href="{{ route('payment-methods.create') }}" class="btn btn-primary shadow-sm">
        <i class="fas fa-plus fa-sm text-white-50"></i> Tambah Metode Pembayaran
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
        <h6 class="m-0 font-weight-bold text-primary"><i class="fas fa-wallet me-2"></i>Daftar Metode Pembayaran</h6>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th>No</th>
                        <th>Nama Metode</th>
                        <th>Tipe</th>
                        <th>Status</th>
                        <th>Outlet</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($methods as $method)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td class="fw-bold">{{ $method->name }}</td>
                        <td>
                            @if($method->type == 'Tunai')
                                <span class="badge bg-success"><i class="fas fa-money-bill-wave me-1"></i> Tunai</span>
                            @elseif($method->type == 'QRIS')
                                <span class="badge bg-info"><i class="fas fa-qrcode me-1"></i> QRIS</span>
                            @elseif($method->type == 'Transfer')
                                <span class="badge bg-primary"><i class="fas fa-exchange-alt me-1"></i> Transfer</span>
                            @else
                                <span class="badge bg-secondary"><i class="fas fa-credit-card me-1"></i> {{ $method->type }}</span>
                            @endif
                        </td>
                        <td>
                            @if($method->is_active)
                                <span class="badge bg-success rounded-pill px-3">Aktif</span>
                            @else
                                <span class="badge bg-danger rounded-pill px-3">Nonaktif</span>
                            @endif
                        </td>
                        <td>
                            @if($method->outlet)
                                <span class="badge bg-primary">{{ $method->outlet->name }}</span>
                            @else
                                <span class="badge bg-secondary">Global (Semua Outlet)</span>
                            @endif
                        </td>
                        <td class="text-center">
                            <a href="{{ route('payment-methods.edit', $method) }}" class="btn btn-sm btn-warning">
                                <i class="fas fa-edit"></i> Edit
                            </a>
                            <form action="{{ route('payment-methods.destroy', $method) }}" method="POST" class="d-inline" onsubmit="return confirm('Apakah Anda yakin ingin menghapus metode pembayaran ini?');">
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
                            <i class="fas fa-wallet fs-2 mb-3 d-block text-gray-300"></i>
                            Belum ada metode pembayaran yang ditambahkan.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
