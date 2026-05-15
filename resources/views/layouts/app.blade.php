<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="utf-8">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
	<title>@yield('title', 'SYSDOS DRY - Admin')</title>
	<link href="{{ asset('css/app.css') }}" rel="stylesheet">
	<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600&display=swap" rel="stylesheet">
</head>
<body>
	<div class="wrapper">
		@include('components.sidebar')
		<div class="main">
			@include('components.navbar')
			<main class="content">
				<div class="container-fluid p-0">
					@yield('content')
				</div>
			</main>
			@include('components.footer')
		</div>
	</div>
	<script src="{{ asset('js/app.js') }}"></script>
	<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
	<script>
		// Global success message from session
		@if(session('success'))
			Swal.fire({
				title: 'Berhasil!',
				text: "{{ session('success') }}",
				icon: 'success',
				confirmButtonText: 'OK',
				timer: 3000,
				timerProgressBar: true
			});
		@endif

		@if(session('error'))
			Swal.fire({
				title: 'Gagal!',
				text: "{{ session('error') }}",
				icon: 'error',
				confirmButtonText: 'Tutup'
			});
		@endif

		// Global delete confirmation
		document.addEventListener('click', function(e) {
			if (e.target && (e.target.classList.contains('btn-delete') || e.target.closest('.btn-delete'))) {
				e.preventDefault();
				const form = e.target.closest('form') || e.target.nextElementSibling;
				
				Swal.fire({
					title: 'Apakah Anda yakin?',
					text: "Data yang dihapus tidak dapat dikembalikan!",
					icon: 'warning',
					showCancelButton: true,
					confirmButtonColor: '#d33',
					cancelButtonColor: '#3085d6',
					confirmButtonText: 'Ya, Hapus!',
					cancelButtonText: 'Batal'
				}).then((result) => {
					if (result.isConfirmed) {
						if (form) form.submit();
						else if (e.target.tagName === 'A') window.location.href = e.target.href;
					}
				});
			}
		});
	</script>
	@stack('scripts')
</body>
</html>
