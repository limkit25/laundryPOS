<nav id="sidebar" class="sidebar js-sidebar">
	<div class="sidebar-content js-simplebar">
		<a class="sidebar-brand" href="{{ url('/') }}">
			<span class="align-middle">SYSDOS DRY</span>
		</a>
		<ul class="sidebar-nav">
			<li class="sidebar-header">Monitoring & Laporan</li>
			<li class="sidebar-item {{ request()->is('/') ? 'active' : '' }}">
				<a class="sidebar-link" href="{{ url('/') }}">
					<i class="align-middle" data-feather="grid"></i> <span class="align-middle">Dashboard View</span>
				</a>
			</li>
			<li class="sidebar-item {{ request()->is('reports*') ? 'active' : '' }}">
				<a class="sidebar-link" href="{{ route('reports.index') }}">
					<i class="align-middle" data-feather="trending-up"></i> <span class="align-middle">Analisa Bisnis</span>
				</a>
			</li>

			<li class="sidebar-header">Operasional Cabang</li>
			<li class="sidebar-item {{ request()->is('transactions/production*') ? 'active' : '' }}">
				<a class="sidebar-link" href="{{ route('transactions.production') }}">
					<i class="align-middle" data-feather="play-circle"></i> <span class="align-middle">Antrian Produksi</span>
				</a>
			</li>
			<li class="sidebar-item {{ request()->is('transactions*') && !request('status') ? 'active' : '' }}">
				<a class="sidebar-link" href="{{ route('transactions.index') }}">
					<i class="align-middle" data-feather="database"></i> <span class="align-middle">Riwayat Transaksi</span>
				</a>
			</li>
			<li class="sidebar-item {{ request()->is('expenses*') ? 'active' : '' }}">
				<a class="sidebar-link" href="{{ route('expenses.index') }}">
					<i class="align-middle" data-feather="minus-circle"></i> <span class="align-middle">Biaya Operasional</span>
				</a>
			</li>

			<li class="sidebar-header">Data Master</li>
			<li class="sidebar-item {{ request()->is('services*') ? 'active' : '' }}">
				<a class="sidebar-link" href="{{ route('services.index') }}">
					<i class="align-middle" data-feather="tag"></i> <span class="align-middle">Katalog Layanan</span>
				</a>
			</li>
			<li class="sidebar-item {{ request()->is('membership-packages*') ? 'active' : '' }}">
				<a class="sidebar-link" href="{{ route('membership-packages.index') }}">
					<i class="align-middle" data-feather="package"></i> <span class="align-middle">Paket Membership</span>
				</a>
			</li>
			<li class="sidebar-item {{ request()->is('members*') ? 'active' : '' }}">
				<a class="sidebar-link" href="{{ route('members.index') }}">
					<i class="align-middle" data-feather="user-check"></i> <span class="align-middle">Data Pelanggan</span>
				</a>
			</li>

			<li class="sidebar-header">Konfigurasi</li>
			@if(auth()->user()->role === 'superadmin')
			<li class="sidebar-item {{ request()->is('outlets*') ? 'active' : '' }}">
				<a class="sidebar-link" href="{{ route('outlets.index') }}">
					<i class="align-middle" data-feather="map-pin"></i> <span class="align-middle">Kelola Outlet</span>
				</a>
			</li>
			<li class="sidebar-item {{ request()->is('users*') ? 'active' : '' }}">
				<a class="sidebar-link" href="{{ route('users.index') }}">
					<i class="align-middle" data-feather="shield"></i> <span class="align-middle">Hak Akses User</span>
				</a>
			</li>
			@endif
			<li class="sidebar-item">
				<a class="sidebar-link" href="#">
					<i class="align-middle" data-feather="settings"></i> <span class="align-middle">Pengaturan Profil</span>
				</a>
			</li>
		</ul>
	</div>
</nav>
