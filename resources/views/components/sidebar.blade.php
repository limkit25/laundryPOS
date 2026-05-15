<nav id="sidebar" class="sidebar js-sidebar">
	<div class="sidebar-content js-simplebar">
		<a class="sidebar-brand" href="{{ url('/') }}">
			<span class="align-middle">SYSDOS DRY</span>
		</a>
		<ul class="sidebar-nav">
			<li class="sidebar-header">Utama</li>
			<li class="sidebar-item {{ request()->is('/') ? 'active' : '' }}">
				<a class="sidebar-link" href="{{ url('/') }}">
					<i class="align-middle" data-feather="sliders"></i> <span class="align-middle">Dashboard</span>
				</a>
			</li>
			<li class="sidebar-header">Layanan & Transaksi</li>
			<li class="sidebar-item {{ request()->is('transactions/production*') ? 'active' : '' }}">
				<a class="sidebar-link" href="{{ route('transactions.production') }}">
					<i class="align-middle" data-feather="shopping-cart"></i> <span class="align-middle">Order Produksi</span>
				</a>
			</li>
			<li class="sidebar-item {{ request()->is('transactions*') && !request('status') ? 'active' : '' }}">
				<a class="sidebar-link" href="{{ route('transactions.index') }}">
					<i class="align-middle" data-feather="file-text"></i> <span class="align-middle">Rekap Transaksi</span>
				</a>
			</li>
			<li class="sidebar-item {{ request()->is('expenses*') ? 'active' : '' }}">
				<a class="sidebar-link" href="{{ route('expenses.index') }}">
					<i class="align-middle" data-feather="trending-down"></i> <span class="align-middle">Pengeluaran</span>
				</a>
			</li>
			<li class="sidebar-item {{ request()->is('reports*') ? 'active' : '' }}">
				<a class="sidebar-link" href="{{ route('reports.index') }}">
					<i class="align-middle" data-feather="bar-chart-2"></i> <span class="align-middle">Laporan Bisnis</span>
				</a>
			</li>
			<li class="sidebar-header">Manajemen</li>
			<li class="sidebar-item {{ request()->is('services*') ? 'active' : '' }}">
				<a class="sidebar-link" href="{{ route('services.index') }}">
					<i class="align-middle" data-feather="tag"></i> <span class="align-middle">Layanan & Harga</span>
				</a>
			</li>
			<li class="sidebar-item {{ request()->is('membership-packages*') ? 'active' : '' }}">
				<a class="sidebar-link" href="{{ route('membership-packages.index') }}">
					<i class="align-middle" data-feather="package"></i> <span class="align-middle">Paket Membership</span>
				</a>
			</li>
			<li class="sidebar-item {{ request()->is('members*') ? 'active' : '' }}">
				<a class="sidebar-link" href="{{ route('members.index') }}">
					<i class="align-middle" data-feather="users"></i> <span class="align-middle">Member Pelanggan</span>
				</a>
			</li>
			@if(auth()->user()->role === 'superadmin')
			<li class="sidebar-item {{ request()->is('outlets*') ? 'active' : '' }}">
				<a class="sidebar-link" href="{{ route('outlets.index') }}">
					<i class="align-middle" data-feather="home"></i> <span class="align-middle">Pengaturan Outlet</span>
				</a>
			</li>
			<li class="sidebar-item {{ request()->is('users*') ? 'active' : '' }}">
				<a class="sidebar-link" href="{{ route('users.index') }}">
					<i class="align-middle" data-feather="user-plus"></i> <span class="align-middle">Manajemen User</span>
				</a>
			</li>
			@endif
		</ul>
	</div>
</nav>
