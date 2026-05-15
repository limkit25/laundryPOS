<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tracking Nota #{{ $transaction->invoice_number }} - SYSDOS DRY</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://unpkg.com/feather-icons"></script>
    <style>
        :root {
            --primary: #005a32;
            --primary-light: #e6f0eb;
            --secondary: #222e3c;
            --success: #28a745;
            --warning: #ffc107;
            --bg: #f8f9fa;
            --text: #333;
            --text-muted: #6c757d;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Plus Jakarta Sans', sans-serif;
        }

        body {
            background-color: var(--bg);
            color: var(--text);
            line-height: 1.6;
        }

        .container {
            max-width: 500px;
            margin: 0 auto;
            padding: 20px;
        }

        .header {
            text-align: center;
            margin-bottom: 30px;
            padding-top: 20px;
        }

        .header h1 {
            color: var(--primary);
            font-size: 24px;
            font-weight: 700;
            letter-spacing: -0.5px;
        }

        .card {
            background: #fff;
            border-radius: 20px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.05);
            padding: 25px;
            margin-bottom: 20px;
            border: 1px solid rgba(0,0,0,0.03);
        }

        .status-badge {
            display: inline-block;
            padding: 6px 16px;
            border-radius: 100px;
            font-size: 13px;
            font-weight: 600;
            margin-bottom: 15px;
        }

        .status-received { background: #e3f2fd; color: #0d47a1; }
        .status-production { background: #fff3e0; color: #e65100; }
        .status-finished { background: #e8f5e9; color: #1b5e20; }

        .invoice-info h2 {
            font-size: 20px;
            margin-bottom: 5px;
        }

        .invoice-info p {
            color: var(--text-muted);
            font-size: 14px;
        }

        .tracking-timeline {
            margin-top: 30px;
            position: relative;
            padding-left: 40px;
        }

        .tracking-timeline::before {
            content: '';
            position: absolute;
            left: 19px;
            top: 0;
            bottom: 0;
            width: 2px;
            background: #e9ecef;
        }

        .timeline-item {
            position: relative;
            margin-bottom: 25px;
        }

        .timeline-item::before {
            content: '';
            position: absolute;
            left: -21px;
            top: 5px;
            width: 12px;
            height: 12px;
            border-radius: 50%;
            background: #fff;
            border: 2px solid #dee2e6;
            z-index: 1;
        }

        .timeline-item.active::before {
            background: var(--primary);
            border-color: var(--primary);
            box-shadow: 0 0 0 4px var(--primary-light);
        }

        .timeline-item h4 {
            font-size: 15px;
            font-weight: 600;
        }

        .timeline-item p {
            font-size: 12px;
            color: var(--text-muted);
        }

        .items-list {
            margin-top: 20px;
        }

        .item-row {
            display: flex;
            justify-content: space-between;
            padding: 12px 0;
            border-bottom: 1px dashed #eee;
        }

        .item-row:last-child {
            border-bottom: none;
        }

        .item-name {
            font-weight: 500;
            font-size: 14px;
        }

        .item-price {
            font-weight: 600;
            font-size: 14px;
        }

        .total-section {
            margin-top: 20px;
            padding-top: 15px;
            border-top: 2px solid var(--bg);
        }

        .total-row {
            display: flex;
            justify-content: space-between;
            font-size: 18px;
            font-weight: 700;
            color: var(--primary);
        }

        .outlet-info {
            text-align: center;
            font-size: 13px;
            color: var(--text-muted);
            margin-top: 30px;
        }

        .footer {
            text-align: center;
            margin-top: 40px;
            padding-bottom: 30px;
            font-size: 12px;
            color: var(--text-muted);
        }

        .btn-whatsapp {
            display: flex;
            align-items: center;
            justify-content: center;
            background: #25d366;
            color: #fff;
            text-decoration: none;
            padding: 12px;
            border-radius: 12px;
            font-weight: 600;
            margin-top: 20px;
            transition: opacity 0.2s;
        }

        .btn-whatsapp:hover {
            opacity: 0.9;
        }

        .btn-whatsapp i {
            margin-right: 8px;
            width: 18px;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>SYSDOS DRY</h1>
        </div>

        <div class="card">
            <div class="status-badge {{ strtolower($transaction->order_status) == 'received' ? 'status-received' : (strtolower($transaction->order_status) == 'production' ? 'status-production' : 'status-finished') }}">
                @if(strtolower($transaction->order_status) == 'received')
                    Diterima (Antrian)
                @elseif(strtolower($transaction->order_status) == 'production')
                    Dalam Proses Cuci/Setrika
                @elseif(strtolower($transaction->order_status) == 'finished')
                    Selesai & Siap Diambil
                @else
                    {{ $transaction->order_status }}
                @endif
            </div>

            <div class="invoice-info">
                <p>Nomor Nota</p>
                <h2>#{{ $transaction->invoice_number }}</h2>
                <p>{{ $transaction->created_at->translatedFormat('d F Y, H:i') }}</p>
            </div>

            <div class="tracking-timeline">
                <div class="timeline-item {{ strtolower($transaction->order_status) == 'received' || strtolower($transaction->order_status) == 'production' || strtolower($transaction->order_status) == 'finished' ? 'active' : '' }}">
                    <h4>Order Diterima</h4>
                    <p>Pesanan Anda telah kami terima dan masuk antrian.</p>
                </div>
                <div class="timeline-item {{ strtolower($transaction->order_status) == 'production' || strtolower($transaction->order_status) == 'finished' ? 'active' : '' }}">
                    <h4>Proses Produksi</h4>
                    <p>Pakaian sedang dicuci, dikeringkan, atau disetrika.</p>
                </div>
                <div class="timeline-item {{ strtolower($transaction->order_status) == 'finished' ? 'active' : '' }}">
                    <h4>Selesai</h4>
                    <p>Pesanan sudah rapi dan siap untuk Anda ambil.</p>
                </div>
            </div>
        </div>

        <div class="card">
            <h3 style="font-size: 16px; margin-bottom: 15px;">Rincian Pesanan</h3>
            <div class="items-list">
                @foreach($transaction->items as $item)
                <div class="item-row">
                    <div class="item-name">{{ $item->service->name }} ({{ $item->qty }})</div>
                    <div class="item-price">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</div>
                </div>
                @endforeach
            </div>

            <div class="total-section">
                <div class="total-row">
                    <span>Total Tagihan</span>
                    <span>Rp {{ number_format($transaction->total_amount, 0, ',', '.') }}</span>
                </div>
                <p style="font-size: 12px; text-align: right; margin-top: 5px; color: {{ $transaction->payment_status == 'Paid' ? 'var(--success)' : 'var(--warning)' }}">
                    Status: <strong>{{ $transaction->payment_status == 'Paid' ? 'LUNAS' : 'BELUM BAYAR' }}</strong>
                </p>
            </div>
        </div>

        @if($transaction->outlet)
        <div class="outlet-info">
            <p><strong>{{ $transaction->outlet->name }}</strong></p>
            <p>{{ $transaction->outlet->address }}</p>
            @if($transaction->outlet->phone)
            <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $transaction->outlet->phone) }}" class="btn-whatsapp">
                <i data-feather="message-circle"></i> Hubungi Outlet (WhatsApp)
            </a>
            @endif
        </div>
        @endif

        <div class="footer">
            <p>&copy; {{ date('Y') }} SYSDOS DRY. All rights reserved.</p>
            <p>Laundry Canggih & Terpercaya</p>
        </div>
    </div>

    <script>
        feather.replace();
    </script>
</body>
</html>
