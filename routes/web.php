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
use App\Http\Controllers\Staff\StaffController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/login', [LoginController::class, 'index'])->name('login');
Route::post('/login', [LoginController::class, 'login'])->name('login.post');
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');
Route::get('/register', [RegisterController::class, 'index'])->name('register');

//admin
Route::middleware(['web', 'auth', 'is_admin'])->group(function () {
    Route::get('/admin/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    //progress-5juni-user
    Route::get('/admin/users', [UserController::class, 'index'])->name('users.index');
    Route::delete('/admin/users/{id}', [UserController::class, 'destroy'])->name('users.destroy');
    Route::get('/admin/users/create', [UserController::class, 'create'])->name('users.create');
    Route::post('/admin/users', [UserController::class, 'store'])->name('users.store');
    Route::get('/admin/users/{user}/edit', [UserController::class, 'edit'])->name('users.edit');
    Route::put('/admin/users/{user}', [UserController::class, 'update'])->name('users.update');
    Route::get('/admin/users/download', [UserController::class, 'download'])->name('users.download');
    Route::post('/admin/users/reset-status', [UserController::class, 'resetStatus'])->name('users.resetStatus');

    Route::get('/admin/transactions', [TransactionController::class, 'index'])->name('transactions.index');

    // BUDGET
    Route::get('/admin/budgets', [BudgetController::class, 'index'])->name('budgets.index');
    Route::get('/admin/budgets/create', [BudgetController::class, 'create'])->name('budgets.create');
    // Route::post('budgets/upload', [ProductController::class, 'upload'])->name('budgets.upload');
    // Route::get('/admin/budgets', [BudgetController::class, 'show'])->name('budgets.show');
    // Route::post('/admin/budgets', [ProductController::class, 'store'])->name('budgets.store');
    Route::get('/admin/budgets/edit', [BudgetController::class, 'edit'])->name('budgets.edit');
    // Route::put('/admin/products/{id}', [ProductController::class, 'update'])->name('products.update');
    // Route::delete('/admin/products/{id}', [ProductController::class, 'destroy'])->name('products.destroy');

    // PRODUK
    Route::get('/admin/products', [ProductController::class, 'index'])->name('products.index');
    Route::get('/admin/products/create', [ProductController::class, 'create'])->name('products.create');
    Route::post('products/upload', [ProductController::class, 'upload'])->name('products.upload');
    Route::get('/admin/products/{id}', [ProductController::class, 'show'])->name('products.show');
    Route::post('/admin/products', [ProductController::class, 'store'])->name('products.store');
    Route::get('/admin/products/{id}/edit', [ProductController::class, 'edit'])->name('products.edit');
    Route::put('/admin/products/{id}', [ProductController::class, 'update'])->name('products.update');
    Route::delete('/admin/products/{id}', [ProductController::class, 'destroy'])->name('products.destroy');


    Route::get('/admin/users', [UserController::class, 'index'])->name('users.index');

    Route::get('/admin/vendors', [VendorController::class, 'index'])->name('vendors.index');

    Route::get('/admin/accounts', [AccountController::class, 'index'])->name('accounts.index');

    Route::get('/admin/approvals', [ApprovalController::class, 'index'])->name('approvals.index');

    Route::get('/admin/audit-logs', [AuditLogController::class, 'index'])->name('audit_logs.index');

    Route::get('/admin/journals', [JournalController::class, 'index'])->name('journals');

    Route::get('/admin/journals/entries', [JournalController::class, 'entries'])->name('journals.entries');

    Route::get('/admin/settings', [SettingsController::class, 'index'])->name('settings');
});

Route::middleware(['web', 'auth', 'is_staff'])->group(function () {
    Route::get('/staff/dashboard', [StaffController::class, 'index'])->name('roles.index');
});
