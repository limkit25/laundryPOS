<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Keuangan SYSDOS DRY ({{ $startDate->format('d/m/Y') }} - {{ $endDate->format('d/m/Y') }})</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary: #1289CE;
            --success: #28a745;
            --danger: #dc3545;
            --dark: #212529;
            --light-bg: #f8f9fa;
            --border-color: #dee2e6;
        }
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Plus Jakarta Sans', sans-serif;
        }
        body {
            color: var(--dark);
            background-color: #fff;
            padding: 40px;
            font-size: 14px;
            line-height: 1.5;
        }
        .header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            border-bottom: 2px solid var(--primary);
            padding-bottom: 20px;
            margin-bottom: 30px;
        }
        .logo-section h1 {
            color: var(--primary);
            font-size: 28px;
            font-weight: 700;
        }
        .logo-section p {
            color: #6c757d;
            font-size: 13px;
            margin-top: 5px;
        }
        .report-info {
            text-align: right;
        }
        .report-info h2 {
            font-size: 18px;
            font-weight: 600;
            margin-bottom: 5px;
        }
        .report-info p {
            font-size: 12px;
            color: #6c757d;
        }
        .summary-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
            margin-bottom: 30px;
        }
        .summary-card {
            border: 1px solid var(--border-color);
            border-radius: 12px;
            padding: 20px;
            background-color: var(--light-bg);
        }
        .summary-card h3 {
            font-size: 12px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            color: #6c757d;
            margin-bottom: 10px;
        }
        .summary-card p {
            font-size: 22px;
            font-weight: 700;
        }
        .summary-card.revenue p { color: var(--primary); }
        .summary-card.expense p { color: var(--danger); }
        .summary-card.profit p { color: var(--success); }
        
        .section-title {
            font-size: 16px;
            font-weight: 700;
            margin: 25px 0 15px 0;
            padding-bottom: 8px;
            border-bottom: 1px solid var(--border-color);
            color: var(--primary);
        }
        
        .table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 25px;
        }
        .table th, .table td {
            padding: 12px 15px;
            text-align: left;
            border-bottom: 1px solid var(--border-color);
        }
        .table th {
            background-color: var(--light-bg);
            font-weight: 600;
            font-size: 12px;
            text-transform: uppercase;
            color: #495057;
        }
        .table td {
            color: #333;
        }
        .text-right {
            text-align: right !important;
        }
        .fw-bold {
            font-weight: bold;
        }
        
        /* Progress bars for Payment breakdown */
        .payment-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 10px 0;
            border-bottom: 1px dashed var(--border-color);
        }
        .payment-row strong {
            width: 150px;
        }
        .payment-progress {
            flex-grow: 1;
            height: 10px;
            background-color: #e9ecef;
            border-radius: 5px;
            margin: 0 20px;
            overflow: hidden;
        }
        .progress-bar {
            height: 100%;
            background-color: var(--primary);
        }
        .payment-value {
            font-weight: bold;
            width: 200px;
            text-align: right;
        }

        .no-print-area {
            position: fixed;
            bottom: 20px;
            left: 50%;
            transform: translateX(-50%);
            background: rgba(0, 0, 0, 0.8);
            padding: 12px 24px;
            border-radius: 30px;
            display: flex;
            gap: 15px;
            z-index: 9999;
            box-shadow: 0 4px 15px rgba(0,0,0,0.2);
        }
        .btn {
            padding: 8px 20px;
            border: none;
            border-radius: 20px;
            font-weight: 600;
            cursor: pointer;
            font-size: 12px;
            text-decoration: none;
        }
        .btn-print {
            background-color: var(--primary);
            color: white;
        }
        .btn-close {
            background-color: #6c757d;
            color: white;
        }

        @media print {
            body {
                padding: 0;
            }
            .no-print-area {
                display: none;
            }
        }
    </style>
</head>
<body>

    <!-- Header info -->
    <div class="header">
        <div class="logo-section">
            <h1>SYSDOS DRY</h1>
            <p>Laundry Canggih & Terpercaya</p>
        </div>
        <div class="report-info">
            <h2>LAPORAN KEUANGAN & BISNIS</h2>
            <p>Periode: <strong>{{ $startDate->format('d M Y') }}</strong> s/d <strong>{{ $endDate->format('d M Y') }}</strong></p>
            <p style="margin-top: 5px;">Dicetak pada: {{ date('d/m/Y H:i') }}</p>
        </div>
    </div>

    <!-- Summary (Profit & Loss) -->
    <div class="summary-grid">
        <div class="summary-card revenue">
            <h3>Total Pendapatan</h3>
            <p>Rp {{ number_format($revenue, 0, ',', '.') }}</p>
        </div>
        <div class="summary-card expense">
            <h3>Total Pengeluaran</h3>
            <p>Rp {{ number_format($expenses, 0, ',', '.') }}</p>
        </div>
        <div class="summary-card profit">
            <h3>Laba Bersih</h3>
            <p>Rp {{ number_format($profit, 0, ',', '.') }}</p>
        </div>
    </div>

    <!-- Top Services -->
    <div class="section-title">Layanan Terlaris</div>
    <table class="table">
        <thead>
            <tr>
                <th style="width: 50%;">Nama Layanan</th>
                <th class="text-right" style="width: 25%;">Total Kuantitas</th>
                <th class="text-right" style="width: 25%;">Total Order</th>
            </tr>
        </thead>
        <tbody>
            @foreach($topServices as $service)
            <tr>
                <td><strong>{{ $service->item_name }}</strong></td>
                <td class="text-right">{{ number_format($service->total_qty, 1) }}</td>
                <td class="text-right">{{ $service->total_orders }}</td>
            </tr>
            @endforeach
            @if($topServices->isEmpty())
            <tr><td colspan="3" class="text-center py-4">Tidak ada data.</td></tr>
            @endif
        </tbody>
    </table>

    <!-- Payment breakdown -->
    <div class="section-title">Metode Pembayaran</div>
    <div style="margin-bottom: 30px;">
        @foreach($paymentMethods as $method)
        @php
            $percentage = $revenue > 0 ? ($method->total / $revenue) * 100 : 0;
        @endphp
        <div class="payment-row">
            <strong>{{ $method->payment_method ?: 'N/A' }}</strong>
            <div class="payment-progress">
                <div class="progress-bar" style="width: {{ $percentage }}%"></div>
            </div>
            <div class="payment-value">
                Rp {{ number_format($method->total, 0, ',', '.') }} ({{ number_format($percentage, 1) }}%)
            </div>
        </div>
        @endforeach
        @if($paymentMethods->isEmpty())
        <p class="text-center py-4 text-muted">Belum ada data transaksi lunas.</p>
        @endif
    </div>

    <!-- Top Customers -->
    <div class="section-title">Top 5 Pelanggan Terloyal</div>
    <table class="table">
        <thead>
            <tr>
                <th>Nama Pelanggan</th>
                <th>Nomor HP</th>
                <th class="text-right">Frekuensi Order</th>
                <th class="text-right">Total Belanja</th>
            </tr>
        </thead>
        <tbody>
            @foreach($topMembers as $member)
            <tr>
                <td><strong>{{ $member->customer_name }}</strong></td>
                <td>{{ $member->customer_phone ?: '-' }}</td>
                <td class="text-right">{{ $member->total_trx }} Kali</td>
                <td class="text-right fw-bold" style="color: var(--primary);">Rp {{ number_format($member->total_spend, 0, ',', '.') }}</td>
            </tr>
            @endforeach
            @if($topMembers->isEmpty())
            <tr><td colspan="4" class="text-center py-4">Belum ada data pelanggan.</td></tr>
            @endif
        </tbody>
    </table>

    <!-- Stempel & Sign area -->
    <div style="margin-top: 80px; display: flex; justify-content: space-between;">
        <div style="text-align: center; width: 200px;">
            <p>Disetujui Oleh,</p>
            <div style="height: 85px;"></div>
            <p style="border-top: 1px solid var(--dark); padding-top: 5px; font-weight: bold;">( Owner )</p>
        </div>
        <div style="text-align: center; width: 200px;">
            <p>Dibuat Oleh,</p>
            <div style="height: 85px;"></div>
            <p style="border-top: 1px solid var(--dark); padding-top: 5px; font-weight: bold;">( Administrator )</p>
        </div>
    </div>

    <!-- floating print overlay -->
    <div class="no-print-area">
        <button class="btn btn-print" onclick="window.print()">Cetak Laporan</button>
        <button class="btn btn-close" onclick="window.close()">Tutup Tab</button>
    </div>

    <script>
        // Auto-print upon loading
        window.addEventListener('DOMContentLoaded', () => {
            setTimeout(() => {
                window.print();
            }, 500);
        });
    </script>
</body>
</html>
