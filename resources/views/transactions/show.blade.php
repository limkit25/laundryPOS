@extends('layouts.app')
@section('title', 'Detail Transaksi - SYSDOS DRY')
@section('content')
<div class="mb-3">
    <a href="{{ route('transactions.index') }}" class="btn btn-secondary btn-sm"> Kembali</a>
</div>
<h1 class="h3 mb-3">Detail Nota <strong>#{{ $transaction->invoice_number }}</strong></h1>
<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header"><h5 class="card-title mb-0">Item Laundry</h5></div>
            <div class="card-body">
                <table class="table">
                    <thead><tr><th>Layanan</th><th>Qty</th><th>Subtotal</th></tr></thead>
                    <tbody>
                        @foreach($transaction->items as $item)
                        <tr>
                            <td>{{ $item->service->name ?? '-' }}</td>
                            <td>{{ $item->qty }}</td>
                            <td>Rp {{ number_format($item->subtotal, 0, ',', '.') }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                    <tfoot>
                        <tr><th colspan="2" class="text-end">Total</th><th>Rp {{ number_format($transaction->total_amount, 0, ',', '.') }}</th></tr>
                    </tfoot>
                </table>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card">
            <div class="card-header"><h5 class="card-title mb-0">Informasi Pelanggan</h5></div>
            <div class="card-body">
                <p><strong>Nama:</strong> {{ $transaction->customer_name }}</p>
                <p><strong>HP:</strong> {{ $transaction->customer_phone }}</p>
                <p><strong>Outlet:</strong> {{ $transaction->outlet->name ?? '-' }}</p>
                <hr>
                <p><strong>Status Bayar:</strong> {{ $transaction->payment_status }}</p>
                <p><strong>Status Order:</strong> {{ $transaction->order_status }}</p>
            </div>
        </div>
        @if($transaction->proof_image_path)
        <div class="card">
            <div class="card-header"><h5 class="card-title mb-0">Bukti Serah Terima</h5></div>
            <div class="card-body text-center">
                <img src="{{ asset('storage/' . $transaction->proof_image_path) }}" class="img-fluid rounded" alt="Bukti">
            </div>
        </div>
        @endif
    </div>
</div>
@endsection
