<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\RoleController;
use App\Http\Controllers\Admin\TransactionController;
use App\Http\Controllers\Admin\BudgetController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\VendorController;
use App\Http\Controllers\Admin\AccountController;
use App\Http\Controllers\Admin\ApprovalController;
use App\Http\Controllers\Admin\AuditLogController;
use App\Http\Controllers\Admin\JournalController;
use App\Http\Controllers\Admin\SettingsController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/login', [LoginController::class, 'index'])->name('login');
Route::post('/login', [LoginController::class, 'login'])->name('login.post');
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');
Route::get('/register', [RegisterController::class, 'index'])->name('register');

// Protect dengan middleware 'auth' & 'is_admin'
Route::middleware(['web', 'auth', 'is_admin'])->group(function () {
    // Dashboard utama
    Route::get('/admin/dashboard', [DashboardController::class, 'index'])->name('dashboard');

   
    Route::middleware(['web', 'auth', 'is_admin'])->group(function () {
    Route::get('/admin/roles', [RoleController::class, 'index'])->name('roles.index');
    Route::delete('/admin/roles/{id}', [RoleController::class, 'destroy'])->name('roles.destroy');
    Route::get('/admin/users/create', [UserController::class, 'create'])->name('users.create');
    Route::post('/admin/users', [UserController::class, 'store'])->name('users.store');
    });

    // Transactions
    Route::get('/admin/transactions', [TransactionController::class, 'index'])->name('transactions.index');

    // Budgets
    Route::get('/admin/budgets', [BudgetController::class, 'index'])->name('budgets.index');

    // Products
    Route::get('/admin/products', [ProductController::class, 'index'])->name('products.index');

    // Users
    Route::get('/admin/users', [UserController::class, 'index'])->name('users.index');

    // Vendors/Clients
    Route::get('/admin/vendors', [VendorController::class, 'index'])->name('vendors.index');

    // Accounts
    Route::get('/admin/accounts', [AccountController::class, 'index'])->name('accounts.index');

    // Approvals
    Route::get('/admin/approvals', [ApprovalController::class, 'index'])->name('approvals.index');

    // Audit Logs
    Route::get('/admin/audit-logs', [AuditLogController::class, 'index'])->name('audit_logs.index');

    // Halaman utama journals
    Route::get('/admin/journals', [JournalController::class, 'index'])->name('journals');

    // Halaman daftar entri jurnal
    Route::get('/admin/journals/entries', [JournalController::class, 'entries'])->name('journals.entries');

    // Settings
    Route::get('/admin/settings', [SettingsController::class, 'index'])->name('settings');
});
