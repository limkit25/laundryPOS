<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\OutletController;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\MembershipPackageController;
use App\Http\Controllers\MemberController;
use App\Http\Controllers\TransactionController;
use App\Http\Controllers\ExpenseController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\WebAuthController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PublicTransactionController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ShiftReportController;
use App\Http\Controllers\PaymentMethodController;
use App\Http\Controllers\VoucherController;
use App\Http\Controllers\SettingController;

Route::get('/track/{invoice_number}', [PublicTransactionController::class, 'track'])->name('public.track');

Route::get('/login', [WebAuthController::class, 'showLogin'])->name('login');
Route::post('/login', [WebAuthController::class, 'login']);
Route::post('/logout', [WebAuthController::class, 'logout'])->name('logout');

// Route sementara untuk membuat user pertama (HAPUS SETELAH BERHASIL LOGIN)
Route::get('/setup-admin', function () {
    try {
        \Illuminate\Support\Facades\Artisan::call('migrate', ['--force' => true]);
    } catch (\Exception $e) {
        // Silently fail if already migrated or other issues
    }
    
    $user = \App\Models\User::updateOrCreate(
        ['email' => 'admin@sysdos.com'],
        [
            'name' => 'Super Admin',
            'password' => \Illuminate\Support\Facades\Hash::make('password'),
            'role' => 'superadmin',
            'outlet_id' => null,
        ]
    );
    return "User Admin berhasil dibuat/diperbarui: admin@sysdos.com / password. Silakan login.";
});

Route::get('/debug-user', function () {
    if (!auth()->check()) return "Belum login.";
    return [
        'id' => auth()->id(),
        'name' => auth()->user()->name,
        'email' => auth()->user()->email,
        'role' => auth()->user()->role,
        'outlet_id' => auth()->user()->outlet_id,
    ];
});

Route::middleware(['auth'])->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    Route::resource('outlets', OutletController::class);
    Route::resource('services', ServiceController::class);
    Route::resource('membership-packages', MembershipPackageController::class);
    Route::resource('payment-methods', PaymentMethodController::class);
    Route::resource('vouchers', VoucherController::class);
    
    Route::get('members/{member}/subscribe', [MemberController::class, 'subscribe'])->name('members.subscribe');
    Route::post('members/{member}/subscribe', [MemberController::class, 'processSubscribe'])->name('members.subscribe.process');
    Route::resource('members', MemberController::class);
    
    Route::get('transactions/production', [TransactionController::class, 'production'])->name('transactions.production');
    Route::get('transactions', [TransactionController::class, 'index'])->name('transactions.index');
    Route::get('transactions/{transaction}', [TransactionController::class, 'show'])->name('transactions.show');
    Route::post('transactions/{transaction}/update-status', [TransactionController::class, 'updateStatus'])->name('transactions.update-status');
    
    Route::get('reports/export', [ReportController::class, 'export'])->name('reports.export');
    Route::get('reports/csv', [ReportController::class, 'exportCsv'])->name('reports.csv');
    Route::get('reports', [ReportController::class, 'index'])->name('reports.index');
    
    Route::get('expenses', [ExpenseController::class, 'index'])->name('expenses.index');
    Route::get('expenses/create', [ExpenseController::class, 'create'])->name('expenses.create');
    Route::post('expenses', [ExpenseController::class, 'store'])->name('expenses.store');
    Route::delete('expenses/{expense}', [ExpenseController::class, 'destroy'])->name('expenses.destroy');
    Route::resource('users', UserController::class);

    Route::post('switch-outlet', [\App\Http\Controllers\OutletSwitcherController::class, 'switch'])->name('outlets.switch');

    Route::get('shifts', [ShiftReportController::class, 'index'])->name('shifts.index');

    Route::get('profile', [ProfileController::class, 'index'])->name('profile');
    Route::put('profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::put('profile/password', [ProfileController::class, 'updatePassword'])->name('profile.password');

    // Settings (Superadmin only)
    Route::get('settings', [SettingController::class, 'index'])->name('settings.index');
    Route::post('settings', [SettingController::class, 'update'])->name('settings.update');
    Route::post('settings/delete-logo', [SettingController::class, 'deleteLogo'])->name('settings.delete-logo');
});
