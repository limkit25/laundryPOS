@extends('layouts.app')
@section('title', 'Laporan Pengeluaran - SYSDOS DRY')
@section('content')
<div class="row mb-3">
    <div class="col-md-6">
        <h1 class="h3 mb-0"><strong>Laporan</strong> Pengeluaran Operasional</h1>
    </div>
    <div class="col-md-6 text-md-end">
        <a href="{{ route('expenses.create') }}" class="btn btn-sm btn-primary">
            <i class="align-middle me-1" data-feather="plus-circle"></i> Tambah Pengeluaran
        </a>
    </div>
</div>

<div class="card mb-3">
    <div class="card-body py-2">
        <form action="{{ route('expenses.index') }}" method="GET" class="row g-2 align-items-end">
            <div class="col-auto">
                <label class="form-label small text-muted mb-1">Kategori</label>
                <select name="category" class="form-select form-select-sm">
                    <option value="">-- Semua --</option>
                    @foreach($categories as $cat)
                    <option value="{{ $cat }}" {{ request('category') == $cat ? 'selected' : '' }}>{{ $cat }}</option>
                    @endforeach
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
                <a href="{{ route('expenses.index') }}" class="btn btn-secondary btn-sm">Reset</a>
            </div>
        </form>
    </div>
</div>

<div class="card">
    <div class="card-body">
        <table class="table table-hover">
            <thead>
                <tr>
                    <th>Outlet</th>
                    <th>Kategori</th>
                    <th>Keterangan</th>
                    <th>Jumlah (IDR)</th>
                    <th>Tanggal</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($expenses as $exp)
                <tr>
                    <td>{{ $exp->outlet->name ?? '-' }}</td>
                    <td><span class="badge bg-danger">{{ $exp->category }}</span></td>
                    <td>{{ $exp->notes ?? '-' }}</td>
                    <td><strong>Rp {{ number_format($exp->amount, 0, ',', '.') }}</strong></td>
                    <td>{{ \Carbon\Carbon::parse($exp->date)->format('d/m/Y') }}</td>
                    <td class="text-end">
                        <form action="{{ route('expenses.destroy', $exp->id) }}" method="POST" style="display: inline;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-outline-danger btn-delete" title="Hapus">
                                <i class="align-middle" data-feather="trash-2" style="width: 14px; height: 14px;"></i>
                            </button>
                        </form>
                    </td>
                </tr>
                @endforeach
                @if($expenses->isEmpty())
                <tr><td colspan="6" class="text-center py-4">Belum ada catatan pengeluaran.</td></tr>
                @endif
            </tbody>
        </table>
        <div class="mt-3">{{ $expenses->links() }}</div>
    </div>
</div>
@endsection
