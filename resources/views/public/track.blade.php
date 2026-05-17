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
        .status-delivered { background: #1b5e20; color: #fff; }

        .proof-image {
            width: 100%;
            border-radius: 12px;
            margin-top: 15px;
            border: 1px solid #eee;
        }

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
            content: '✓';
            color: white;
            font-size: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
            box-shadow: 0 0 0 4px var(--primary-light);
        }

        .timeline-item.active:not(:last-child)::after {
            content: '';
            position: absolute;
            left: -21px;
            top: 17px;
            width: 2px;
            height: calc(100% + 13px);
            background: var(--primary);
            z-index: 0;
            transform: translateX(5px);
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
            <h1>SYSDOS DRY V2</h1>
        </div>

        <div class="card">
            <div class="status-badge {{ 
                strtolower($transaction->order_status) == 'received' ? 'status-received' : (
                strtolower($transaction->order_status) == 'production' ? 'status-production' : (
                strtolower($transaction->order_status) == 'finished' ? 'status-finished' : (
                strtolower($transaction->order_status) == 'delivered' ? 'status-delivered' : 'status-received')))
            }}">
                @if(strtolower($transaction->order_status) == 'received')
                    Diterima (Antrian)
                @elseif(strtolower($transaction->order_status) == 'production')
                    Dalam Proses Cuci/Setrika
                @elseif(strtolower($transaction->order_status) == 'finished')
                    Selesai & Siap Diambil
                @elseif(strtolower($transaction->order_status) == 'delivered')
                    Sudah Diambil (Selesai)
                @else
                    {{ $transaction->order_status }}
                @endif
            </div>

            <div class="invoice-info">
                <p>Nomor Nota</p>
                <h2>#{{ $transaction->invoice_number }}</h2>
                <p>{{ $transaction->created_at->translatedFormat('d F Y, H:i') }}</p>
            </div>

            <!-- Live Progress / Countdown Timer -->
            @if(in_array(strtolower($transaction->order_status), ['received', 'production']))
            <div id="countdown-card" style="margin-top: 25px; padding: 15px; background: linear-gradient(135deg, #e6f0eb 0%, #d2e6dc 100%); border-radius: 12px; border: 1px solid #c3e0d2; box-shadow: 0 4px 15px rgba(0,0,0,0.02);">
                <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 8px;">
                    <span style="font-size: 13px; font-weight: 600; color: var(--primary);">Live Tracking Progress:</span>
                    <span id="countdown-timer" style="font-family: monospace; font-size: 14px; font-weight: 700; color: #dc3545; background: #fff; padding: 2px 8px; border-radius: 6px; box-shadow: 0 2px 4px rgba(0,0,0,0.05);">--:--:--</span>
                </div>
                <div style="width: 100%; height: 8px; background: rgba(0, 90, 50, 0.1); border-radius: 100px; overflow: hidden; position: relative;">
                    <div id="countdown-progress" style="width: 30%; height: 100%; background: var(--primary); border-radius: 100px; transition: width 0.5s ease; box-shadow: 0 0 8px rgba(0, 90, 50, 0.4);"></div>
                </div>
                <p style="font-size: 11px; color: var(--text-muted); margin-top: 6px; text-align: center; margin-bottom: 0;">Estimasi pengerjaan standar 24 jam selesai.</p>
            </div>
            @else
            <div style="margin-top: 25px; padding: 15px; background: linear-gradient(135deg, #e8f5e9 0%, #c8e6c9 100%); border-radius: 12px; border: 1px solid #a5d6a7; text-align: center; box-shadow: 0 4px 15px rgba(0,0,0,0.02);">
                <div style="display: flex; align-items: center; justify-content: center; color: #2e7d32; font-weight: 700; font-size: 14px; gap: 6px;">
                    <i data-feather="check-circle" style="width: 18px; height: 18px;"></i>
                    Cucian Selesai Diproses!
                </div>
                <p style="font-size: 11px; color: #4caf50; margin-top: 4px; margin-bottom: 0;">Pakaian siap diambil atau sudah diserahterimakan.</p>
            </div>
            @endif

            <div class="tracking-timeline">
                @php
                    $status = trim(strtolower($transaction->order_status));
                    $steps = [
                        ['id' => 'received', 'label' => 'Order Diterima', 'desc' => 'Pesanan Anda telah kami terima dan masuk antrian.', 'active' => ['received', 'production', 'finished', 'delivered']],
                        ['id' => 'production', 'label' => 'Proses Produksi', 'desc' => 'Pakaian sedang dicuci, dikeringkan, atau disetrika.', 'active' => ['production', 'finished', 'delivered']],
                        ['id' => 'finished', 'label' => 'Selesai', 'desc' => 'Pesanan sudah rapi dan siap untuk Anda ambil.', 'active' => ['finished', 'delivered']],
                        ['id' => 'delivered', 'label' => 'Sudah Diambil', 'desc' => 'Pesanan telah diserahkan kepada pelanggan.', 'active' => ['delivered']],
                    ];
                @endphp

                @foreach($steps as $step)
                <div class="timeline-item {{ in_array($status, $step['active']) ? 'active' : '' }}">
                    <h4>{{ $step['label'] }}</h4>
                    <p>{{ $step['desc'] }}</p>
                </div>
                @endforeach
            </div>

            @if($transaction->intake_image_path)
            <div style="margin-top: 25px; padding-top: 20px; border-top: 1px solid #eee;">
                <h4 style="font-size: 14px; margin-bottom: 10px; color: var(--text-muted);">Foto Kondisi Pakaian Masuk:</h4>
                <img src="{{ asset($transaction->intake_image_path) }}" alt="Foto Pakaian Masuk" class="proof-image">
            </div>
            @endif

            @if($transaction->proof_image_path)
            <div style="margin-top: 25px; padding-top: 20px; border-top: 1px solid #eee;">
                <h4 style="font-size: 14px; margin-bottom: 10px; color: var(--text-muted);">Bukti Serah Terima:</h4>
                <img src="{{ asset($transaction->proof_image_path) }}" alt="Bukti Foto" class="proof-image">
            </div>
            @endif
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
                @if($transaction->discount > 0)
                <div style="display: flex; justify-content: space-between; font-size: 14px; margin-bottom: 8px;">
                    <span style="color: var(--text-muted);">Subtotal</span>
                    <span>Rp {{ number_format($transaction->total_amount + $transaction->discount, 0, ',', '.') }}</span>
                </div>
                <div style="display: flex; justify-content: space-between; font-size: 14px; margin-bottom: 8px; color: #dc3545;">
                    <span>Diskon</span>
                    <span>- Rp {{ number_format($transaction->discount, 0, ',', '.') }}</span>
                </div>
                @endif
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

        @if(in_array(strtolower($transaction->order_status), ['received', 'production']))
        (function() {
            const createdAt = new Date("{{ $transaction->created_at->toIso8601String() }}").getTime();
            const targetTime = new Date("{{ $transaction->created_at->addHours(24)->toIso8601String() }}").getTime();
            const totalDuration = targetTime - createdAt;

            function updateCountdown() {
                const now = new Date().getTime();
                const distance = targetTime - now;

                if (distance < 0) {
                    document.getElementById("countdown-timer").innerHTML = "SEGERA";
                    document.getElementById("countdown-timer").style.color = "var(--primary)";
                    document.getElementById("countdown-progress").style.width = "100%";
                    return;
                }

                const hours = Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
                const minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
                const seconds = Math.floor((distance % (1000 * 60)) / 1000);

                const formatted = 
                    String(hours).padStart(2, '0') + ":" + 
                    String(minutes).padStart(2, '0') + ":" + 
                    String(seconds).padStart(2, '0');

                document.getElementById("countdown-timer").innerHTML = formatted;

                // Progress Bar
                const elapsed = now - createdAt;
                const percentage = Math.min(100, Math.max(0, (elapsed / totalDuration) * 100));
                document.getElementById("countdown-progress").style.width = percentage.toFixed(2) + "%";
            }

            updateCountdown();
            setInterval(updateCountdown, 1000);
        })();
        @endif
    </script>
</body>
</html>
