@extends('layouts.app')
@section('title', 'Laporan Bisnis - SYSDOS DRY')
@section('content')
<div class="row mb-3">
    <div class="col-md-5">
        <h1 class="h3 mb-3"><strong>Laporan</strong> Bisnis</h1>
    </div>
    <div class="col-md-7">
        <div class="d-flex justify-content-md-end gap-2 align-items-center flex-wrap">
            <form action="{{ route('reports.index') }}" method="GET" class="d-flex gap-2 align-items-center">
                <input type="date" name="start_date" class="form-control form-control-sm" value="{{ $startDate->format('Y-m-d') }}" style="width: auto;">
                <span class="text-muted">s/d</span>
                <input type="date" name="end_date" class="form-control form-control-sm" value="{{ $endDate->format('Y-m-d') }}" style="width: auto;">
                <button type="submit" class="btn btn-sm btn-primary"><i class="align-middle" data-feather="filter"></i></button>
            </form>
            <a href="{{ route('reports.export', ['start_date' => $startDate->format('Y-m-d'), 'end_date' => $endDate->format('Y-m-d')]) }}" target="_blank" class="btn btn-sm btn-success">
                <i class="align-middle me-1" data-feather="printer"></i> Cetak PDF
            </a>
            <a href="{{ route('reports.csv', ['start_date' => $startDate->format('Y-m-d'), 'end_date' => $endDate->format('Y-m-d')]) }}" class="btn btn-sm btn-info">
                <i class="align-middle me-1" data-feather="download"></i> Unduh Excel / CSV
            </a>
        </div>
    </div>
</div>

<!-- Summary Cards (Profit & Loss) -->
<div class="row">
    <div class="col-md-4">
        <div class="card bg-primary text-white">
            <div class="card-body">
                <div class="row">
                    <div class="col mt-0">
                        <h5 class="card-title text-white">Total Pendapatan</h5>
                    </div>
                    <div class="col-auto">
                        <div class="stat text-primary bg-white">
                            <i class="align-middle" data-feather="dollar-sign"></i>
                        </div>
                    </div>
                </div>
                <h1 class="mt-1 mb-3 text-white">Rp {{ number_format($revenue, 0, ',', '.') }}</h1>
                <div class="mb-0">
                    <span class="text-white-50"> <i class="mdi mdi-arrow-bottom-right"></i> Total uang masuk lunas </span>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card bg-danger text-white">
            <div class="card-body">
                <div class="row">
                    <div class="col mt-0">
                        <h5 class="card-title text-white">Total Pengeluaran</h5>
                    </div>
                    <div class="col-auto">
                        <div class="stat text-danger bg-white">
                            <i class="align-middle" data-feather="trending-down"></i>
                        </div>
                    </div>
                </div>
                <h1 class="mt-1 mb-3 text-white">Rp {{ number_format($expenses, 0, ',', '.') }}</h1>
                <div class="mb-0">
                    <span class="text-white-50"> <i class="mdi mdi-arrow-bottom-right"></i> Operasional & biaya lainnya </span>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card bg-success text-white">
            <div class="card-body">
                <div class="row">
                    <div class="col mt-0">
                        <h5 class="card-title text-white">Estimasi Laba Bersih</h5>
                    </div>
                    <div class="col-auto">
                        <div class="stat text-success bg-white">
                            <i class="align-middle" data-feather="activity"></i>
                        </div>
                    </div>
                </div>
                <h1 class="mt-1 mb-3 text-white">Rp {{ number_format($profit, 0, ',', '.') }}</h1>
                <div class="mb-0">
                    <span class="text-white-50"> <i class="mdi mdi-arrow-bottom-right"></i> Pendapatan - Pengeluaran </span>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <!-- Top Services -->
    <div class="col-12 col-lg-6 col-xxl-6 d-flex">
        <div class="card flex-fill">
            <div class="card-header">
                <h5 class="card-title mb-0">Layanan Terlaris (Berdasarkan Qty)</h5>
            </div>
            <table class="table table-hover my-0">
                <thead>
                    <tr>
                        <th>Nama Layanan</th>
                        <th class="d-none d-xl-table-cell">Total Qty</th>
                        <th class="d-none d-xl-table-cell">Jumlah Order</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($topServices as $service)
                    <tr>
                        <td>{{ $service->item_name }}</td>
                        <td class="d-none d-xl-table-cell text-end">{{ number_format($service->total_qty, 1) }}</td>
                        <td class="d-none d-xl-table-cell text-end">{{ $service->total_orders }}</td>
                        <td><span class="badge bg-success">Populer</span></td>
                    </tr>
                    @endforeach
                    @if($topServices->isEmpty())
                    <tr><td colspan="4" class="text-center py-4">Tidak ada data layanan.</td></tr>
                    @endif
                </tbody>
            </table>
        </div>
    </div>

    <!-- Payment Methods -->
    <div class="col-12 col-lg-6 col-xxl-6 d-flex">
        <div class="card flex-fill w-100">
            <div class="card-header">
                <h5 class="card-title mb-0">Breakdown Metode Pembayaran</h5>
            </div>
            <div class="card-body">
                @foreach($paymentMethods as $method)
                @php
                    $percentage = $revenue > 0 ? ($method->total / $revenue) * 100 : 0;
                    $color = 'primary';
                    if($method->payment_method == 'Tunai') $color = 'success';
                    if($method->payment_method == 'QRIS') $color = 'info';
                    if($method->payment_method == 'Membership') $color = 'warning';
                @endphp
                <div class="mb-4">
                    <div class="d-flex justify-content-between mb-1">
                        <strong>{{ $method->payment_method ?: 'N/A' }}</strong>
                        <span>Rp {{ number_format($method->total, 0, ',', '.') }} ({{ number_format($percentage, 1) }}%)</span>
                    </div>
                    <div class="progress progress-sm">
                        <div class="progress-bar bg-{{ $color }}" role="progressbar" style="width: {{ $percentage }}%" aria-valuenow="{{ $percentage }}" aria-valuemin="0" aria-valuemax="100"></div>
                    </div>
                </div>
                @endforeach
                @if($paymentMethods->isEmpty())
                <div class="text-center py-4 text-muted">Belum ada transaksi lunas.</div>
                @endif
            </div>
        </div>
    </div>
</div>

<div class="row">
    <!-- Top Members -->
    <div class="col-12 col-lg-12 col-xxl-12 d-flex">
        <div class="card flex-fill">
            <div class="card-header">
                <h5 class="card-title mb-0">Top 5 Pelanggan (Loyalitas)</h5>
            </div>
            <table class="table table-hover my-0">
                <thead>
                    <tr>
                        <th>Nama Pelanggan</th>
                        <th>Nomor HP</th>
                        <th class="d-none d-xl-table-cell text-end">Total Transaksi</th>
                        <th class="text-end">Total Belanja</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($topMembers as $member)
                    <tr>
                        <td><strong>{{ $member->customer_name }}</strong></td>
                        <td>{{ $member->customer_phone ?: '-' }}</td>
                        <td class="d-none d-xl-table-cell text-end">{{ $member->total_trx }} Nota</td>
                        <td class="text-end fw-bold text-primary">Rp {{ number_format($member->total_spend, 0, ',', '.') }}</td>
                    </tr>
                    @endforeach
                    @if($topMembers->isEmpty())
                    <tr><td colspan="4" class="text-center py-4">Belum ada data pelanggan.</td></tr>
                    @endif
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
