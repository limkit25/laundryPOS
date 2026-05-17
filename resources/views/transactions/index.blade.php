@extends('layouts.app')
@section('title', 'Rekap Transaksi - SYSDOS DRY')
@section('content')
<h1 class="h3 mb-3"><strong>Rekap</strong> Seluruh Transaksi</h1>

<div class="mb-3">
    <form action="{{ route('transactions.index') }}" method="GET" class="row g-2 align-items-end">
        <div class="col-auto">
            <label class="form-label small text-muted mb-1">Status</label>
            <select name="status" class="form-select form-select-sm">
                <option value="">-- Semua Status --</option>
                <option value="Received" {{ request('status') == 'Received' ? 'selected' : '' }}>Received (Antrian)</option>
                <option value="Production" {{ request('status') == 'Production' ? 'selected' : '' }}>Production (Proses)</option>
                <option value="Finished" {{ request('status') == 'Finished' ? 'selected' : '' }}>Finished (Selesai)</option>
                <option value="Delivered" {{ request('status') == 'Delivered' ? 'selected' : '' }}>Delivered (Diambil)</option>
                <option value="Cancelled" {{ request('status') == 'Cancelled' ? 'selected' : '' }}>Cancelled (Dibatalkan)</option>
            </select>
        </div>
        <div class="col-auto">
            <label class="form-label small text-muted mb-1">Dari</label>
            <input type="date" name="start_date" class="form-control form-control-sm" value="{{ request('start_date') }}">
        </div>
        <div class="col-auto">
            <label class="form-label small text-muted mb-1">Sampai</label>
            <input type="date" name="end_date" class="form-control form-control-sm" value="{{ request('end_date') }}">
        </div>
        <div class="col-auto">
            <label class="form-label small text-muted mb-1">Cari</label>
            <input type="text" name="search" class="form-control form-control-sm" placeholder="Nama / No. HP / No. Nota" value="{{ request('search') }}">
        </div>
        <div class="col-auto">
            <button type="submit" class="btn btn-primary btn-sm">Filter</button>
            <a href="{{ route('transactions.index') }}" class="btn btn-secondary btn-sm">Reset</a>
        </div>
    </form>
</div>

<div class="card">
    <div class="card-body">
        <table class="table table-hover">
            <thead>
                <tr>
                    <th>No. Nota</th>
                    <th>Outlet</th>
                    <th>Pelanggan</th>
                    <th>Total</th>
                    <th>Status Bayar</th>
                    <th>Status Order</th>
                    <th>Waktu</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($transactions as $trx)
                <tr>
                    <td><strong>#{{ $trx->invoice_number }}</strong></td>
                    <td>{{ $trx->outlet->name ?? '-' }}</td>
                    <td>{{ $trx->customer_name }}</td>
                    <td>Rp {{ number_format($trx->total_amount, 0, ',', '.') }}</td>
                    <td>
                        <span class="badge {{ $trx->payment_status == 'Paid' ? 'bg-success' : 'bg-warning' }}">
                            {{ $trx->payment_status }}
                        </span>
                    </td>
                    <td>
                        @php
                            $color = 'secondary';
                            if($trx->order_status == 'Production') $color = 'warning';
                            if($trx->order_status == 'Finished') $color = 'info';
                            if($trx->order_status == 'Delivered') $color = 'success';
                            if($trx->order_status == 'Membership') $color = 'primary';
                            if($trx->order_status == 'Operational') $color = 'danger';
                            if($trx->order_status == 'Cancelled') $color = 'dark';
                        @endphp
                        <span class="badge bg-{{ $color }}">{{ $trx->order_status }}</span>
                    </td>
                    <td>{{ $trx->created_at->format('d/m/Y H:i') }}</td>
                    <td class="text-end">
                        <a href="{{ route('transactions.show', $trx->id) }}" class="btn btn-sm btn-primary">Detail</a>
                    </td>
                </tr>
                @endforeach
                @if($transactions->isEmpty())
                <tr><td colspan="8" class="text-center py-4">Belum ada transaksi.</td></tr>
                @endif
            </tbody>
        </table>
        <div class="mt-3">{{ $transactions->links() }}</div>
    </div>
</div>
@endsection
