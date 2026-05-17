@extends('layouts.app')
@section('title', 'Detail Transaksi - SYSDOS DRY')
@section('content')
<div class="mb-3">
    <a href="{{ route('transactions.index') }}" class="btn btn-secondary btn-sm"> Kembali</a>
</div>
<h1 class="h3 mb-3">Detail Nota <strong>#{{ $transaction->invoice_number }}</strong></h1>

@if(session('success'))
<div class="alert alert-success alert-dismissible fade show" role="alert">
    {{ session('success') }}
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
</div>
@endif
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
                <p><strong>Metode Pembayaran:</strong> <span class="badge bg-info">{{ $transaction->payment_method ?? '-' }}</span></p>
                @if($transaction->estimation_date)
                <p><strong>Estimasi Selesai:</strong> {{ \Carbon\Carbon::parse($transaction->estimation_date)->translatedFormat('d M Y, H:i') }}</p>
                @endif
                @if($transaction->discount > 0)
                <p><strong>Diskon:</strong> <span class="text-danger">- Rp {{ number_format($transaction->discount, 0, ',', '.') }}</span></p>
                @endif
                @if($transaction->notes)
                <p><strong>Catatan:</strong> <em>{{ $transaction->notes }}</em></p>
                @endif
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
        <!-- Kelola Status Pesanan -->
        <div class="card mt-3">
            <div class="card-header"><h5 class="card-title mb-0">Kelola Status Pesanan</h5></div>
            <div class="card-body">
                <form action="{{ route('transactions.update-status', $transaction->id) }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label for="order_status" class="form-label text-muted">Ubah Status</label>
                        <select name="order_status" id="order_status" class="form-select">
                            <option value="Received" {{ $transaction->order_status == 'Received' ? 'selected' : '' }}>Diterima (Antrian)</option>
                            <option value="Production" {{ $transaction->order_status == 'Production' ? 'selected' : '' }}>Dalam Proses</option>
                            <option value="Finished" {{ $transaction->order_status == 'Finished' ? 'selected' : '' }}>Selesai</option>
                            <option value="Delivered" {{ $transaction->order_status == 'Delivered' ? 'selected' : '' }}>Sudah Diambil (Arsip)</option>
                            <option value="Cancelled" {{ $transaction->order_status == 'Cancelled' ? 'selected' : '' }}>Dibatalkan</option>
                        </select>
                    </div>
                    <button type="submit" class="btn btn-primary w-100">Perbarui Status</button>
                </form>
            </div>
        </div>

        @if($transaction->intake_image_path)
        <div class="card mt-3">
            <div class="card-header"><h5 class="card-title mb-0">Foto Kondisi Pakaian Masuk</h5></div>
            <div class="card-body text-center">
                <img src="{{ asset($transaction->intake_image_path) }}" class="img-fluid rounded" alt="Foto Pakaian Masuk">
            </div>
        </div>
        @endif

        @if($transaction->proof_image_path)
        <div class="card mt-3">
            <div class="card-header"><h5 class="card-title mb-0">Bukti Serah Terima</h5></div>
            <div class="card-body text-center">
                <img src="{{ asset($transaction->proof_image_path) }}" class="img-fluid rounded" alt="Bukti">
            </div>
        </div>
        @endif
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
@endsection
