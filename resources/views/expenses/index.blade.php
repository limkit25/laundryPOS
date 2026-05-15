@extends('layouts.app')
@section('title', 'Laporan Pengeluaran - SYSDOS DRY')
@section('content')
<h1 class="h3 mb-3"><strong>Laporan</strong> Pengeluaran Operasional</h1>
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
                </tr>
                @endforeach
                @if($expenses->isEmpty())
                <tr><td colspan="5" class="text-center py-4">Belum ada catatan pengeluaran.</td></tr>
                @endif
            </tbody>
        </table>
        <div class="mt-3">{{ $expenses->links() }}</div>
    </div>
</div>
@endsection
