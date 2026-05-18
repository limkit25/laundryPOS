<nav id="sidebar" class="sidebar js-sidebar">
    <style>
        /* Stable Dark Theme Collapsible Sidebar */
        #sidebar .sidebar-link[data-bs-toggle="collapse"]::after {
            display: inline-block;
            margin-left: auto;
            vertical-align: 0.255em;
            content: "";
            border-top: 0.3em solid;
            border-right: 0.3em solid transparent;
            border-bottom: 0;
            border-left: 0.3em solid transparent;
            transition: transform 0.2s ease-in-out;
            color: rgba(233, 236, 239, 0.5);
        }
        #sidebar .sidebar-link[aria-expanded="true"]::after {
            transform: rotate(180deg);
        }
    </style>

	<div class="sidebar-content js-simplebar">
		<a class="sidebar-brand d-flex align-items-center justify-content-center" href="{{ url('/') }}" style="padding: 1.2rem 1.5rem;">
			@if(\App\Models\Setting::get('logo_path'))
				<img src="{{ asset(\App\Models\Setting::get('logo_path')) }}" alt="Logo" class="me-2 rounded" style="max-height: 55px; max-width: 220px; object-fit: contain; background: white; padding: 3px; box-shadow: 0 2px 4px rgba(0,0,0,0.08);">
			@else
				<span class="align-middle">{{ \App\Models\Setting::get('app_name', 'SYSDOS DRY') }}</span>
			@endif
		</a>

		<ul class="sidebar-nav">
            <li class="sidebar-header">Monitoring & Laporan</li>
            
			<li class="sidebar-item {{ request()->is('reports*') || request()->is('/') || request()->is('shifts*') ? 'active' : '' }}">
				<a data-bs-target="#monitoring" data-bs-toggle="collapse" class="sidebar-link {{ request()->is('reports*') || request()->is('/') || request()->is('shifts*') ? '' : 'collapsed' }}">
					<i class="align-middle" data-feather="monitor"></i> <span class="align-middle">Dashboard View</span>
				</a>
				<ul id="monitoring" class="sidebar-dropdown list-unstyled collapse {{ request()->is('reports*') || request()->is('/') || request()->is('shifts*') ? 'show' : '' }}" data-bs-parent="#sidebar">
					<li class="sidebar-item {{ request()->is('/') ? 'active' : '' }}">
						<a class="sidebar-link" href="{{ url('/') }}">
							<i class="align-middle me-1" data-feather="grid" style="width: 14px; height: 14px;"></i> Dashboard
						</a>
					</li>
					<li class="sidebar-item {{ request()->is('reports*') ? 'active' : '' }}">
						<a class="sidebar-link" href="{{ route('reports.index') }}">
							<i class="align-middle me-1" data-feather="trending-up" style="width: 14px; height: 14px;"></i> Analisa Bisnis
						</a>
					</li>
					<li class="sidebar-item {{ request()->is('shifts*') ? 'active' : '' }}">
						<a class="sidebar-link" href="{{ route('shifts.index') }}">
							<i class="align-middle me-1" data-feather="clock" style="width: 14px; height: 14px;"></i> Laporan Shift Kasir
						</a>
					</li>
				</ul>
			</li>

			<li class="sidebar-header">Operasional Cabang</li>
			
			<li class="sidebar-item {{ request()->is('transactions*') || request()->is('expenses*') ? 'active' : '' }}">
				<a data-bs-target="#operasional" data-bs-toggle="collapse" class="sidebar-link {{ request()->is('transactions*') || request()->is('expenses*') ? '' : 'collapsed' }}">
					<i class="align-middle" data-feather="activity"></i> <span class="align-middle">Transaksi & Produksi</span>
				</a>
				<ul id="operasional" class="sidebar-dropdown list-unstyled collapse {{ request()->is('transactions*') || request()->is('expenses*') ? 'show' : '' }}" data-bs-parent="#sidebar">
					<li class="sidebar-item {{ request()->is('transactions/production*') ? 'active' : '' }}">
						<a class="sidebar-link" href="{{ route('transactions.production') }}">
							<i class="align-middle me-1" data-feather="play-circle" style="width: 14px; height: 14px;"></i> Antrian Produksi
						</a>
					</li>
					<li class="sidebar-item {{ request()->is('transactions*') && !request('status') ? 'active' : '' }}">
						<a class="sidebar-link" href="{{ route('transactions.index') }}">
							<i class="align-middle me-1" data-feather="database" style="width: 14px; height: 14px;"></i> Riwayat Transaksi
						</a>
					</li>
					<li class="sidebar-item {{ request()->is('expenses*') ? 'active' : '' }}">
						<a class="sidebar-link" href="{{ route('expenses.index') }}">
							<i class="align-middle me-1" data-feather="minus-circle" style="width: 14px; height: 14px;"></i> Biaya Operasional
						</a>
					</li>
				</ul>
			</li>

			<li class="sidebar-header">Data Master</li>

			<li class="sidebar-item {{ request()->is('services*') || request()->is('membership-packages*') || request()->is('members*') || request()->is('payment-methods*') || request()->is('vouchers*') ? 'active' : '' }}">
				<a data-bs-target="#master" data-bs-toggle="collapse" class="sidebar-link {{ request()->is('services*') || request()->is('membership-packages*') || request()->is('members*') || request()->is('payment-methods*') || request()->is('vouchers*') ? '' : 'collapsed' }}">
					<i class="align-middle" data-feather="layers"></i> <span class="align-middle">Katalog Master</span>
				</a>
				<ul id="master" class="sidebar-dropdown list-unstyled collapse {{ request()->is('services*') || request()->is('membership-packages*') || request()->is('members*') || request()->is('payment-methods*') || request()->is('vouchers*') ? 'show' : '' }}" data-bs-parent="#sidebar">
					<li class="sidebar-item {{ request()->is('services*') ? 'active' : '' }}">
						<a class="sidebar-link" href="{{ route('services.index') }}">
							<i class="align-middle me-1" data-feather="tag" style="width: 14px; height: 14px;"></i> Katalog Layanan
						</a>
					</li>
					<li class="sidebar-item {{ request()->is('membership-packages*') ? 'active' : '' }}">
						<a class="sidebar-link" href="{{ route('membership-packages.index') }}">
							<i class="align-middle me-1" data-feather="package" style="width: 14px; height: 14px;"></i> Paket Membership
						</a>
					</li>
					<li class="sidebar-item {{ request()->is('payment-methods*') ? 'active' : '' }}">
						<a class="sidebar-link" href="{{ route('payment-methods.index') }}">
							<i class="align-middle me-1" data-feather="credit-card" style="width: 14px; height: 14px;"></i> Metode Pembayaran
						</a>
					</li>
					<li class="sidebar-item {{ request()->is('vouchers*') ? 'active' : '' }}">
						<a class="sidebar-link" href="{{ route('vouchers.index') }}">
							<i class="align-middle me-1" data-feather="percent" style="width: 14px; height: 14px;"></i> Voucher Promo
						</a>
					</li>
					<li class="sidebar-item {{ request()->is('members*') ? 'active' : '' }}">
						<a class="sidebar-link" href="{{ route('members.index') }}">
							<i class="align-middle me-1" data-feather="user-check" style="width: 14px; height: 14px;"></i> Data Pelanggan
						</a>
					</li>
				</ul>
			</li>

			<li class="sidebar-header">Konfigurasi Sistem</li>
			<li class="sidebar-item {{ request()->is('outlets*') || request()->is('users*') ? 'active' : '' }}">
				<a data-bs-target="#konfigurasi" data-bs-toggle="collapse" class="sidebar-link {{ request()->is('outlets*') || request()->is('users*') ? '' : 'collapsed' }}">
					<i class="align-middle" data-feather="settings"></i> <span class="align-middle">Pengaturan</span>
				</a>
				<ul id="konfigurasi" class="sidebar-dropdown list-unstyled collapse {{ request()->is('outlets*') || request()->is('users*') ? 'show' : '' }}" data-bs-parent="#sidebar">
					@if(auth()->user()->role === 'superadmin')
					<li class="sidebar-item {{ request()->is('outlets*') ? 'active' : '' }}">
						<a class="sidebar-link" href="{{ route('outlets.index') }}">
                            <i class="align-middle me-1" data-feather="map-pin" style="width: 14px; height: 14px;"></i> Kelola Outlet
                        </a>
					</li>
					<li class="sidebar-item {{ request()->is('users*') ? 'active' : '' }}">
						<a class="sidebar-link" href="{{ route('users.index') }}">
                            <i class="align-middle me-1" data-feather="shield" style="width: 14px; height: 14px;"></i> Hak Akses User
                        </a>
					</li>
					<li class="sidebar-item {{ request()->is('settings*') ? 'active' : '' }}">
						<a class="sidebar-link" href="{{ route('settings.index') }}">
                            <i class="align-middle me-1" data-feather="image" style="width: 14px; height: 14px;"></i> Pengaturan Logo & Nama
                        </a>
					</li>
					@endif
					<li class="sidebar-item {{ request()->is('profile*') ? 'active' : '' }}">
						<a class="sidebar-link" href="{{ route('profile') }}">
                            <i class="align-middle me-1" data-feather="user" style="width: 14px; height: 14px;"></i> Profil Saya
                        </a>
					</li>
				</ul>
			</li>
		</ul>
	</div>
</nav>
