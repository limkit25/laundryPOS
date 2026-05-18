<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Login - {{ \App\Models\Setting::get('app_name', 'SYSDOS DRY') }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #f8f9fa; height: 100vh; display: flex; align-items: center; justify-content: center; font-family: 'Inter', sans-serif; }
        .login-card { width: 100%; max-width: 400px; padding: 2.5rem 2rem; border-radius: 1rem; border: none; box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.1); background: white; }
        .btn-primary { background-color: #1289CE; border: none; padding: 0.75rem; font-weight: 600; }
        .btn-primary:hover { background-color: #0d6efd; }
        .brand-text { color: #1289CE; font-weight: 900; letter-spacing: 2px; text-align: center; margin-bottom: 0px; }
    </style>
</head>
<body>
    <div class="login-card">
        <div class="text-center mb-4">
            @if(\App\Models\Setting::get('logo_path'))
                <img src="{{ asset(\App\Models\Setting::get('logo_path')) }}" alt="Logo" class="img-fluid rounded mb-2" style="max-height: 60px; object-fit: contain;">
            @else
                <h2 class="brand-text">{{ \App\Models\Setting::get('app_name', 'SYSDOS DRY') }}</h2>
            @endif
        </div>
        <h5 class="text-center mb-4 text-muted small">Silakan masuk ke akun Anda</h5>

        @if($errors->any())
            <div class="alert alert-danger">
                @foreach($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        @endif

        <form action="{{ route('login') }}" method="POST">
            @csrf
            <div class="mb-3">
                <label class="form-label">Email</label>
                <input type="email" name="email" class="form-control" required autofocus placeholder="email@contoh.com">
            </div>
            <div class="mb-4">
                <label class="form-label">Password</label>
                <input type="password" name="password" class="form-control" required placeholder="••••••••">
            </div>
            <button type="submit" class="btn btn-primary w-100 mb-3">MASUK</button>
            <p class="text-center text-muted small mb-0">&copy; 2026 SYSDOS Laundry POS</p>
        </form>
    </div>
</body>
</html>
