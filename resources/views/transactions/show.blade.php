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
                <hr>
                <div class="mb-3">
                    <label class="form-label text-muted">Nota Online (Share ke Customer)</label>
                    <div class="input-group mb-2">
                        <input type="text" class="form-control form-control-sm" id="trackingLink" value="{{ route('public.track', $transaction->invoice_number) }}" readonly>
                        <button class="btn btn-outline-primary btn-sm" type="button" onclick="copyTrackingLink()">Salin</button>
                    </div>
                    @if($transaction->customer_phone)
                    <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $transaction->customer_phone) }}?text={{ urlencode('Halo ' . $transaction->customer_name . ', ini adalah link nota laundry Anda di SYSDOS DRY: ' . route('public.track', $transaction->invoice_number) . '. Cek status cucian Anda secara real-time di sini. Terima kasih!') }}" 
                       target="_blank" class="btn btn-success btn-sm w-100">
                        <i class="align-middle" data-feather="message-circle"></i> Kirim ke WhatsApp
                    </a>
                    @endif
                </div>
            </div>
        </div>
        <script>
            function copyTrackingLink() {
                var copyText = document.getElementById("trackingLink");
                copyText.select();
                copyText.setSelectionRange(0, 99999);
                navigator.clipboard.writeText(copyText.value);
                alert("Link berhasil disalin!");
            }
        </script>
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
