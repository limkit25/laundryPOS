@extends('layouts.app')
@section('title', 'Laporan Shift Kasir - SYSDOS DRY')
@section('content')
<h1 class="h3 mb-3"><strong>Laporan</strong> Shift Kasir</h1>

<!-- Shift Overview Cards -->
<div class="row">
    <div class="col-md-3">
        <div class="card bg-light-primary text-primary">
            <div class="card-body">
                <div class="row">
                    <div class="col mt-0">
                        <h5 class="card-title text-primary-50">Total Shift</h5>
                    </div>
                </div>
                <h2 class="mt-1 mb-2 font-weight-bold">{{ $totalShifts }} Shift</h2>
                <div class="mb-0 text-muted small">
                    Periode Terfilter
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card">
            <div class="card-body">
                <div class="row">
                    <div class="col mt-0">
                        <h5 class="card-title text-muted">Total Modal Awal</h5>
                    </div>
                </div>
                <h2 class="mt-1 mb-2 font-weight-bold text-info">Rp {{ number_format($totalStartingCash, 0, ',', '.') }}</h2>
                <div class="mb-0 text-muted small">
                    Kas Laci Awal
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card">
            <div class="card-body">
                <div class="row">
                    <div class="col mt-0">
                        <h5 class="card-title text-muted">Total Penjualan Tunai</h5>
                    </div>
                </div>
                <h2 class="mt-1 mb-2 font-weight-bold text-success">Rp {{ number_format($totalSoldCash, 0, ',', '.') }}</h2>
                <div class="mb-0 text-muted small">
                    Non-Tunai: Rp {{ number_format($totalSoldNonCash, 0, ',', '.') }}
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card">
            <div class="card-body">
                <div class="row">
                    <div class="col mt-0">
                        <h5 class="card-title text-muted">Total Selisih Kas</h5>
                    </div>
                </div>
                <h2 class="mt-1 mb-2 font-weight-bold {{ $totalDiscrepancy < 0 ? 'text-danger' : ($totalDiscrepancy > 0 ? 'text-warning' : 'text-success') }}">
                    Rp {{ number_format($totalDiscrepancy, 0, ',', '.') }}
                </h2>
                <div class="mb-0 text-muted small">
                    Selisih Fisik Laci
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Filters -->
<div class="card mb-3">
    <div class="card-body py-2">
        <form action="{{ route('shifts.index') }}" method="GET" class="row g-2 align-items-end">
            <div class="col-auto">
                <label class="form-label small text-muted mb-1">Kasir</label>
                <input type="text" name="cashier_name" class="form-control form-control-sm" placeholder="Nama Kasir" value="{{ request('cashier_name') }}">
            </div>
            <div class="col-auto">
                <label class="form-label small text-muted mb-1">Status</label>
                <select name="status" class="form-select form-select-sm">
                    <option value="">-- Semua --</option>
                    <option value="open" {{ request('status') == 'open' ? 'selected' : '' }}>Aktif (Open)</option>
                    <option value="closed" {{ request('status') == 'closed' ? 'selected' : '' }}>Selesai (Closed)</option>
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
                <button type="submit" class="btn btn-primary btn-sm">Filter</button>
                <a href="{{ route('shifts.index') }}" class="btn btn-secondary btn-sm">Reset</a>
            </div>
        </form>
    </div>
</div>

<!-- Shift Table -->
<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>Outlet</th>
                        <th>Nama Kasir</th>
                        <th>Status</th>
                        <th>Waktu Mulai</th>
                        <th>Waktu Selesai</th>
                        <th>Modal Awal</th>
                        <th>Penjualan Tunai</th>
                        <th>Penjualan Non-Tunai</th>
                        <th>Diharapkan</th>
                        <th>Fisik Aktual</th>
                        <th>Selisih</th>
                        <th>Keterangan</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($shifts as $shift)
                    <tr>
                        <td>{{ $shift->outlet->name ?? '-' }}</td>
                        <td><strong>{{ $shift->cashier_name }}</strong></td>
                        <td>
                            <span class="badge bg-{{ $shift->status == 'open' ? 'success' : 'secondary' }}">
                                {{ strtoupper($shift->status) }}
                            </span>
                        </td>
                        <td>{{ $shift->start_time ? $shift->start_time->format('d/m/Y H:i') : '-' }}</td>
                        <td>{{ $shift->end_time ? $shift->end_time->format('d/m/Y H:i') : '-' }}</td>
                        <td>Rp {{ number_format($shift->starting_cash, 0, ',', '.') }}</td>
                        <td>Rp {{ number_format($shift->sold_cash, 0, ',', '.') }}</td>
                        <td>Rp {{ number_format($shift->sold_non_cash, 0, ',', '.') }}</td>
                        <td>Rp {{ number_format($shift->expected_closing_cash, 0, ',', '.') }}</td>
                        <td>
                            @if($shift->actual_closing_cash !== null)
                            Rp {{ number_format($shift->actual_closing_cash, 0, ',', '.') }}
                            @else
                            -
                            @endif
                        </td>
                        <td>
                            @if($shift->status === 'closed')
                                @if($shift->difference == 0)
                                <span class="badge bg-success">Pas</span>
                                @elseif($shift->difference < 0)
                                <span class="badge bg-danger" title="Kurang Rp {{ abs($shift->difference) }}">
                                    - Rp {{ number_format(abs($shift->difference), 0, ',', '.') }}
                                </span>
                                @else
                                <span class="badge bg-warning text-dark" title="Lebih Rp {{ $shift->difference }}">
                                    + Rp {{ number_format($shift->difference, 0, ',', '.') }}
                                </span>
                                @endif
                            @else
                            -
                            @endif
                        </td>
                        <td><small class="text-muted">{{ $shift->notes ?? '-' }}</small></td>
                    </tr>
                    @endforeach
                    @if($shifts->isEmpty())
                    <tr><td colspan="12" class="text-center py-4">Belum ada riwayat shift yang tersinkronisasi.</td></tr>
                    @endif
                </tbody>
            </table>
        </div>
        <div class="mt-3">{{ $shifts->links() }}</div>
    </div>
</div>
@endsection
