<nav class="navbar navbar-expand navbar-light navbar-bg">
	<a class="sidebar-toggle js-sidebar-toggle">
		<i class="hamburger align-self-center"></i>
	</a>
	<div class="navbar-collapse collapse">
		<ul class="navbar-nav navbar-align">
			@php
				$activeOutlet = auth()->user()->activeOutlet();
				$availableOutlets = auth()->user()->role === 'superadmin' ? \App\Models\Outlet::all() : auth()->user()->outlets;
			@endphp
			
			@if($availableOutlets->count() > 1 || auth()->user()->role === 'superadmin')
			<li class="nav-item dropdown me-2">
				<a class="nav-link dropdown-toggle d-none d-sm-inline-block text-primary fw-bold" href="#" data-bs-toggle="dropdown">
					<i class="align-middle me-1" data-feather="home"></i>
					<span class="text-dark">
						@if(session('active_outlet_id') == 'all')
							Semua Outlet
						@else
							{{ $activeOutlet->name ?? 'Pilih Outlet' }}
						@endif
					</span>
				</a>
				<div class="dropdown-menu dropdown-menu-end" style="max-height: 300px; overflow-y: auto;">
					<h6 class="dropdown-header">Ganti Outlet</h6>
					<form action="{{ route('outlets.switch') }}" method="POST">
						@csrf
						<input type="hidden" name="outlet_id" value="all">
						<button type="submit" class="dropdown-item {{ session('active_outlet_id') == 'all' ? 'active' : '' }}">
							<i class="align-middle me-1" data-feather="grid"></i> Semua Outlet
						</button>
					</form>
					<div class="dropdown-divider"></div>
					@foreach($availableOutlets as $outlet)
					<form action="{{ route('outlets.switch') }}" method="POST">
						@csrf
						<input type="hidden" name="outlet_id" value="{{ $outlet->id }}">
						<button type="submit" class="dropdown-item {{ session('active_outlet_id') == $outlet->id ? 'active' : '' }}">
							{{ $outlet->name }}
						</button>
					</form>
					@endforeach
				</div>
			</li>
			@elseif($activeOutlet)
			<li class="nav-item d-none d-md-inline-block me-3">
				<span class="text-muted small">Outlet:</span> <span class="fw-bold">{{ $activeOutlet->name }}</span>
			</li>
			@endif

			<li class="nav-item dropdown">
				<a class="nav-icon dropdown-toggle d-inline-block d-sm-none" href="#" data-bs-toggle="dropdown">
					<i class="align-middle" data-feather="settings"></i>
				</a>
				<a class="nav-link dropdown-toggle d-none d-sm-inline-block" href="#" data-bs-toggle="dropdown">
					<img src="https://ui-avatars.com/api/?name={{ auth()->user()->name }}&background=1289CE&color=fff" class="avatar img-fluid rounded me-1" alt="{{ auth()->user()->name }}" /> <span class="text-dark">{{ auth()->user()->name }}</span>
				</a>
				<div class="dropdown-menu dropdown-menu-end">
					<a class="dropdown-item" href="#"><i class="align-middle me-1" data-feather="user"></i> Profil</a>
					<div class="dropdown-divider"></div>
					<form action="{{ route('logout') }}" method="POST">
						@csrf
						<button type="submit" class="dropdown-item">Logout</button>
					</form>
				</div>
			</li>
		</ul>
	</div>
</nav>
