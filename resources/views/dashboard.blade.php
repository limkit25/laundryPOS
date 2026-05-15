@extends('layouts.app')

@section('title', 'Dashboard - SYSDOS DRY')

@section('content')
<h1 class="h3 mb-3"><strong>Analytics</strong> Dashboard</h1>
<div class="row">
	<div class="col-xl-6 col-xxl-5 d-flex">
		<div class="w-100">
			<div class="row">
				<div class="col-sm-6">
					<div class="card">
						<div class="card-body">
							<div class="row">
								<div class="col mt-0">
									<h5 class="card-title">Order Selesai Hari Ini</h5>
								</div>
								<div class="col-auto">
									<div class="stat text-primary">
										<i class="align-middle" data-feather="shopping-bag"></i>
									</div>
								</div>
							</div>
							<h1 class="mt-1 mb-3">142</h1>
							<div class="mb-0">
								<span class="text-success"> <i class="mdi mdi-arrow-bottom-right"></i> +3.65% </span>
								<span class="text-muted">Dibanding kemarin</span>
							</div>
						</div>
					</div>
				</div>
				<div class="col-sm-6">
					<div class="card">
						<div class="card-body">
							<div class="row">
								<div class="col mt-0">
									<h5 class="card-title">Pendapatan Hari Ini</h5>
								</div>
								<div class="col-auto">
									<div class="stat text-primary">
										<i class="align-middle" data-feather="dollar-sign"></i>
									</div>
								</div>
							</div>
							<h1 class="mt-1 mb-3">Rp 2.150.000</h1>
							<div class="mb-0">
								<span class="text-success"> <i class="mdi mdi-arrow-bottom-right"></i> +6.65% </span>
								<span class="text-muted">Dibanding kemarin</span>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
	<div class="col-xl-6 col-xxl-7">
		<div class="card flex-fill w-100">
			<div class="card-header">
				<h5 class="card-title mb-0">Tren Pemesanan Mingguan</h5>
			</div>
			<div class="card-body py-3">
				<div class="chart chart-sm">
					<canvas id="chartjs-dashboard-line"></canvas>
				</div>
			</div>
		</div>
	</div>
</div>
@endsection

@push('scripts')
<script>
	document.addEventListener("DOMContentLoaded", function() {
		var ctx = document.getElementById("chartjs-dashboard-line").getContext("2d");
		var gradient = ctx.createLinearGradient(0, 0, 0, 225);
		gradient.addColorStop(0, "rgba(215, 227, 244, 1)");
		gradient.addColorStop(1, "rgba(215, 227, 244, 0)");
		new Chart(document.getElementById("chartjs-dashboard-line"), {
			type: "line",
			data: {
				labels: ["Senin", "Selasa", "Rabu", "Kamis", "Jumat", "Sabtu", "Minggu"],
				datasets: [{
					label: "Pesanan",
					fill: true,
					backgroundColor: gradient,
					borderColor: window.theme.primary,
					data: [21, 15, 18, 19, 15, 25, 34]
				}]
			},
			options: {
				maintainAspectRatio: false,
				legend: { display: false },
				tooltips: { intersect: false },
				hover: { intersect: true },
				plugins: { filler: { propagate: false } },
				scales: {
					xAxes: [{ reverse: true, gridLines: { color: "rgba(0,0,0,0.0)" } }],
					yAxes: [{ ticks: { stepSize: 5 }, display: true, borderDash: [3, 3], gridLines: { color: "rgba(0,0,0,0.0)" } }]
				}
			}
		});
	});
</script>
@endpush
