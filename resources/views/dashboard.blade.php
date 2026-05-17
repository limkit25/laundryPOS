@extends('layouts.app')

@section('title', 'Dashboard - SYSDOS DRY')

@section('content')
<h1 class="h3 mb-3"><strong>Analytics</strong> Dashboard</h1>

<!-- Row 1: Top Metrics Cards -->
<div class="row">
    <div class="col-md-3 col-sm-6">
        <div class="card">
            <div class="card-body">
                <div class="row">
                    <div class="col mt-0">
                        <h5 class="card-title text-muted">Order Selesai Hari Ini</h5>
                    </div>
                    <div class="col-auto">
                        <div class="stat text-primary bg-light-primary">
                            <i class="align-middle" data-feather="shopping-bag"></i>
                        </div>
                    </div>
                </div>
                <h1 class="mt-1 mb-3 font-weight-bold">{{ number_format($ordersToday) }}</h1>
                <div class="mb-0">
                    <span class="text-{{ $orderDiff >= 0 ? 'success' : 'danger' }}"> 
                        <i class="align-middle" data-feather="{{ $orderDiff >= 0 ? 'trending-up' : 'trending-down' }}"></i> {{ ($orderDiff >= 0 ? '+' : '') . $orderDiff }}% 
                    </span>
                    <span class="text-muted ml-1">Dibanding kemarin</span>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-3 col-sm-6">
        <div class="card">
            <div class="card-body">
                <div class="row">
                    <div class="col mt-0">
                        <h5 class="card-title text-muted">Pendapatan Hari Ini</h5>
                    </div>
                    <div class="col-auto">
                        <div class="stat text-success bg-light-success">
                            <i class="align-middle" data-feather="dollar-sign"></i>
                        </div>
                    </div>
                </div>
                <h1 class="mt-1 mb-3 font-weight-bold">Rp {{ number_format($revenueToday, 0, ',', '.') }}</h1>
                <div class="mb-0">
                    <span class="text-{{ $revenueDiff >= 0 ? 'success' : 'danger' }}"> 
                        <i class="align-middle" data-feather="{{ $revenueDiff >= 0 ? 'trending-up' : 'trending-down' }}"></i> {{ ($revenueDiff >= 0 ? '+' : '') . $revenueDiff }}% 
                    </span>
                    <span class="text-muted ml-1">Dibanding kemarin</span>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-3 col-sm-6">
        <div class="card">
            <div class="card-body">
                <div class="row">
                    <div class="col mt-0">
                        <h5 class="card-title text-muted">Pendapatan Bulan Ini</h5>
                    </div>
                    <div class="col-auto">
                        <div class="stat text-info bg-light-info">
                            <i class="align-middle" data-feather="calendar"></i>
                        </div>
                    </div>
                </div>
                <h1 class="mt-1 mb-3 font-weight-bold">Rp {{ number_format($revenueThisMonth, 0, ',', '.') }}</h1>
                <div class="mb-0">
                    <span class="text-success font-weight-semibold">Aktif</span>
                    <span class="text-muted ml-1">Periode Bulan Ini</span>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-3 col-sm-6">
        <div class="card border-start border-warning border-3">
            <div class="card-body">
                <div class="row">
                    <div class="col mt-0">
                        <h5 class="card-title text-muted">Belum Bayar (Piutang)</h5>
                    </div>
                    <div class="col-auto">
                        <div class="stat text-warning bg-light-warning">
                            <i class="align-middle" data-feather="alert-circle"></i>
                        </div>
                    </div>
                </div>
                <h1 class="mt-1 mb-3 font-weight-bold">Rp {{ number_format($unpaidTotal, 0, ',', '.') }}</h1>
                <div class="mb-0">
                    <span class="badge bg-warning text-dark">{{ $unpaidCount }} Nota</span>
                    <span class="text-muted ml-1">menunggu pelunasan</span>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Row 2: Tren Pemesanan Mingguan -->
<div class="row">
    <div class="col-12">
        <div class="card flex-fill w-100">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="card-title mb-0">Tren Pemesanan Mingguan (7 Hari Terakhir)</h5>
            </div>
            <div class="card-body py-3">
                <div class="chart chart-md" style="height: 300px;">
                    <canvas id="chartjs-dashboard-line"></canvas>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Row 3: Tren Pendapatan Bulanan & Layanan Terlaris -->
<div class="row">
    <div class="col-lg-6 col-md-12">
        <div class="card flex-fill w-100">
            <div class="card-header">
                <h5 class="card-title mb-0">Tren Pendapatan Bulanan (6 Bulan Terakhir)</h5>
            </div>
            <div class="card-body py-3">
                <div class="chart chart-sm" style="height: 250px;">
                    <canvas id="chartjs-dashboard-bar"></canvas>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-6 col-md-12">
        <div class="card flex-fill w-100">
            <div class="card-header">
                <h5 class="card-title mb-0">Layanan Paling Laris (Top 5)</h5>
            </div>
            <div class="card-body py-3">
                <div class="chart chart-sm" style="height: 250px;">
                    <canvas id="chartjs-dashboard-doughnut"></canvas>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Row 4: Pelanggan Terbaik / CRM Table -->
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">Pelanggan Terbanyak / Top Spending (CRM)</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover table-striped mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Nama Pelanggan</th>
                                <th>No. HP / Phone</th>
                                <th class="text-center">Total Kunjungan</th>
                                <th class="text-end">Total Pengeluaran Belanja</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($topCustomers as $customer)
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="avatar bg-info text-white rounded-circle p-2 me-2 font-weight-bold" style="width: 32px; height: 32px; display: flex; align-items: center; justify-content: center; font-size: 14px;">
                                            {{ strtoupper(substr($customer->customer_name, 0, 1)) }}
                                        </div>
                                        <strong>{{ $customer->customer_name }}</strong>
                                    </div>
                                </td>
                                <td>{{ $customer->customer_phone ?? '-' }}</td>
                                <td class="text-center"><span class="badge bg-primary rounded-pill">{{ $customer->total_orders }}x</span></td>
                                <td class="text-end text-success font-weight-bold">Rp {{ number_format($customer->total_spending, 0, ',', '.') }}</td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="4" class="text-center text-muted py-3">Belum ada data transaksi pelanggan.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener("DOMContentLoaded", function() {
        // --- 1. Line Chart (Tren Pemesanan Mingguan) ---
        var ctxLine = document.getElementById("chartjs-dashboard-line").getContext("2d");
        var gradientLine = ctxLine.createLinearGradient(0, 0, 0, 225);
        gradientLine.addColorStop(0, "rgba(23, 162, 184, 0.4)");
        gradientLine.addColorStop(1, "rgba(23, 162, 184, 0.0)");
        new Chart(document.getElementById("chartjs-dashboard-line"), {
            type: "line",
            data: {
                labels: @json($weeklyLabels),
                datasets: [{
                    label: "Pesanan",
                    fill: true,
                    backgroundColor: gradientLine,
                    borderColor: "#17a2b8",
                    data: @json($weeklyData),
                    tension: 0.3
                }]
            },
            options: {
                maintainAspectRatio: false,
                legend: { display: false },
                scales: {
                    xAxes: [{ gridLines: { color: "rgba(0,0,0,0.05)" } }],
                    yAxes: [{ display: true, ticks: { beginAtZero: true, stepSize: 1 } }]
                }
            }
        });

        // --- 2. Bar Chart (Tren Pendapatan Bulanan) ---
        new Chart(document.getElementById("chartjs-dashboard-bar"), {
            type: "bar",
            data: {
                labels: @json($monthlyRevenueLabels),
                datasets: [{
                    label: "Pendapatan (Rp)",
                    backgroundColor: "#20c997",
                    borderColor: "#20c997",
                    hoverBackgroundColor: "#198754",
                    hoverBorderColor: "#198754",
                    data: @json($monthlyRevenueData),
                    barPercentage: 0.6
                }]
            },
            options: {
                maintainAspectRatio: false,
                legend: { display: false },
                scales: {
                    xAxes: [{ gridLines: { display: false } }],
                    yAxes: [{ 
                        ticks: {
                            beginAtZero: true,
                            callback: function(value) {
                                return 'Rp ' + value.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".");
                            }
                        }
                    }]
                }
            }
        });

        // --- 3. Doughnut Chart (Layanan Laris) ---
        new Chart(document.getElementById("chartjs-dashboard-doughnut"), {
            type: "doughnut",
            data: {
                labels: @json($topServiceLabels),
                datasets: [{
                    data: @json($topServiceData),
                    backgroundColor: [
                        "#007bff",
                        "#28a745",
                        "#ffc107",
                        "#dc3545",
                        "#6f42c1"
                    ],
                    borderWidth: 5
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                cutoutPercentage: 70,
                legend: {
                    position: "right",
                    labels: {
                        boxWidth: 12
                    }
                }
            }
        });
    });
</script>
@endpush
