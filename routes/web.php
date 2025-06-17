<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\JournalEntriesController;
use App\Http\Controllers\Admin\TransactionController;
use App\Http\Controllers\Admin\BudgetController;
use App\Http\Controllers\Admin\ProjectController;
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
use App\Http\Controllers\Admin\ReceivableController;
use App\Http\Controllers\Admin\PayableController;
use App\Http\Controllers\Admin\ProjectRequestController;
use App\Http\Controllers\Admin\SalaryController;
use App\Http\Controllers\Admin\LoanController;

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

    // USER
    Route::get('/admin/users', [UserController::class, 'index'])->name('users.index');
    Route::delete('/admin/users/{id}', [UserController::class, 'destroy'])->name('users.destroy');
    Route::get('/admin/users/create', [UserController::class, 'create'])->name('users.create');
    Route::post('/admin/users', [UserController::class, 'store'])->name('users.store');
    Route::get('/admin/users/{user}/edit', [UserController::class, 'edit'])->name('users.edit');
    Route::put('/admin/users/{user}', [UserController::class, 'update'])->name('users.update');
    Route::get('/admin/users/download', [UserController::class, 'download'])->name('users.download');
    Route::post('/admin/users/reset-status', [UserController::class, 'resetStatus'])->name('users.resetStatus');

    // BUDGET
    Route::get('/admin/budgets', [BudgetController::class, 'index'])->name('budgets.index');
    Route::get('/admin/budgets/create', [BudgetController::class, 'create'])->name('budgets.create');
    Route::get('/admin/budgets/{id}/edit', [BudgetController::class, 'edit'])->name('budgets.edit');
    Route::get('/admin/budgets/{id}', [BudgetController::class, 'show'])->name('budgets.show');
    Route::delete('/admin/budgets/{id}', [BudgetController::class, 'destroy'])->name('budgets.destroy');

    // PROJECT
    Route::get('/admin/Projects', [ProjectController::class, 'index'])->name('projects.index');
    Route::get('/admin/Projects/create', [ProjectController::class, 'create'])->name('projects.create');
    Route::post('Projects/upload', [ProjectController::class, 'upload'])->name('projects.upload');
    Route::get('/admin/Projects/{id}', [ProjectController::class, 'show'])->name('projects.show');
    Route::post('/admin/Projects', [ProjectController::class, 'store'])->name('projects.store');
    Route::get('/admin/Projects/{id}/edit', [ProjectController::class, 'edit'])->name('projects.edit');
    Route::put('/admin/Projects/{id}', [ProjectController::class, 'update'])->name('projects.update');
    Route::delete('/admin/Projects/{id}', [ProjectController::class, 'destroy'])->name('projects.destroy');

    // PARTNER / VENDOR / CLIENT
    Route::get('/admin/vendors', [VendorController::class, 'index'])->name('vendors.index');
    Route::get('/admin/vendors/create', [VendorController::class, 'create'])->name('vendors.create');
    Route::get('/admin/vendors/edit/{id}', [VendorController::class, 'edit'])->name('vendors.edit');
    Route::post('/admin/vendors', [VendorController::class, 'store'])->name('vendors.store');
    Route::put('/admin/vendors/{id}', [VendorController::class, 'update'])->name('vendors.update');
    Route::delete('/admin/vendors/{id}', [VendorController::class, 'destroy'])->name('vendors.destroy');

    // TRANSAKSI
    Route::get('/admin/transactions', [TransactionController::class, 'index'])->name('transactions.index');
    Route::get('/admin/transactions/create', [TransactionController::class, 'create'])->name('transactions.create');
    Route::get('/admin/transactions/{id}', [TransactionController::class, 'show'])->name('transactions.show');
    Route::post('/admin/transactions', [TransactionController::class, 'store'])->name('transactions.store');
    Route::get('/admin/transactions/{id}/edit', [TransactionController::class, 'edit'])->name('transactions.edit');
    Route::put('/admin/transactions/{id}', [TransactionController::class, 'update'])->name('transactions.update');
    Route::delete('/admin/transactions/{id}', [TransactionController::class, 'destroy'])->name('transactions.destroy');

    // JOURNAL / PEMBUKUAN
    Route::get('/admin/journals', [JournalController::class, 'index'])->name('journals.index');
    Route::get('/admin/journals/create', [JournalController::class, 'create'])->name('journals.create');
    Route::post('/admin/journals', [JournalController::class, 'store'])->name('journals.store');
    Route::get('/admin/journals/edit', [JournalController::class, 'edit'])->name('journals.edit');
    Route::put('/admin/journals/update', [JournalController::class, 'update'])->name('journals.update');
    Route::delete('/admin/journals/delete', [JournalController::class, 'destroy'])->name('journals.destroy');
    Route::get('/admin/journals/show', [JournalController::class, 'show'])->name('journals.show');

    // JOURNAL ENTRIES
    Route::get('/admin/entries', [JournalEntriesController::class, 'index'])->name('entries.index');
    Route::get('/admin/entries/create', [JournalEntriesController::class, 'create'])->name('entries.create');
    Route::get('/admin/entries/{id}', [JournalEntriesController::class, 'show'])->name('entries.show');
    Route::get('/admin/entries/{id}/edit', [JournalEntriesController::class, 'edit'])->name('entries.edit');
    Route::post('/admin/entries', [JournalEntriesController::class, 'store'])->name('entries.store');
    Route::put('/admin/entries/{id}', [JournalEntriesController::class, 'update'])->name('entries.update');
    Route::delete('/admin/entries/{id}', [JournalEntriesController::class, 'destroy'])->name('entries.destroy');

    // REQUEST
    Route::get('/admin/requests', [ProjectRequestController::class, 'index'])->name('requests.index');
    Route::get('/admin/requests/create', [ProjectRequestController::class, 'create'])->name('requests.create');
    Route::post('/admin/requests', [ProjectRequestController::class, 'store'])->name('requests.store');
    Route::get('/admin/requests/{id}/edit', [ProjectRequestController::class, 'edit'])->name('requests.edit');
    Route::put('/admin/requests/{id}', [ProjectRequestController::class, 'update'])->name('requests.update');
    Route::delete('/admin/requests/{id}', [ProjectRequestController::class, 'destroy'])->name('requests.destroy');
    Route::get('/admin/requests/{id}', [ProjectRequestController::class, 'show'])->name('requests.show');

    // PAY PROJECT
    Route::get('/admin/payables', [PayableController::class, 'index'])->name('payables.index');
    Route::get('/admin/payables/create', [PayableController::class, 'create'])->name('payables.create');
    Route::post('/admin/payables', [PayableController::class, 'store'])->name('payables.store');
    Route::get('/admin/payables/edit', [PayableController::class, 'edit'])->name('payables.edit');
    Route::put('/admin/payables/{id}', [PayableController::class, 'update'])->name('payables.update');
    Route::delete('/admin/payables/{id}', [PayableController::class, 'destroy'])->name('payables.destroy');
    Route::get('/admin/payables/{id}', [PayableController::class, 'show'])->name('payables.show');

    // RECEIVABLES
    Route::get('/admin/receivables', [ReceivableController::class, 'index'])->name('receivables.index');
    Route::get('/admin/receivables/create', [ReceivableController::class, 'create'])->name('receivables.create');
    Route::post('/admin/receivables', [ReceivableController::class, 'store'])->name('receivables.store');
    Route::get('/admin/receivables/edit', [ReceivableController::class, 'edit'])->name('receivables.edit');
    Route::put('/admin/receivables/{id}', [ReceivableController::class, 'update'])->name('receivables.update');
    Route::delete('/admin/receivables/{id}', [ReceivableController::class, 'destroy'])->name('receivables.destroy');
    Route::get('/admin/receivables/show', [ReceivableController::class, 'show'])->name('receivables.show');

    // PAYROLL / SALARY
    // Route::prefix('payroll')->name('payroll.')->group(function() {});
    Route::get('/admin/salaries', [SalaryController::class, 'index'])->name('salaries.index');
    Route::get('/admin/salaries/create', [SalaryController::class, 'create'])->name('salaries.create');
    Route::post('/admin/salaries', [SalaryController::class, 'store'])->name('salaries.store');
    Route::get('/admin/salaries/edit', [SalaryController::class, 'edit'])->name('salaries.edit');
    Route::put('/admin/salaries/{id}', [SalaryController::class, 'update'])->name('salaries.update');
    Route::delete('/admin/salaries/{id}', [SalaryController::class, 'destroy'])->name('salaries.destroy');
    Route::get('/admin/salaries/show', [SalaryController::class, 'show'])->name('salaries.show');

    // LOANS
    Route::get('/admin/loans', [LoanController::class, 'index'])->name('loans.index');
    Route::get('/admin/loans/create', [LoanController::class, 'create'])->name('loans.create');
    Route::post('/admin/loans', [LoanController::class, 'store'])->name('loans.store');
    Route::get('/admin/loans/edit', [LoanController::class, 'edit'])->name('loans.edit');
    Route::put('/admin/loans/{id}', [LoanController::class, 'update'])->name('loans.update');
    Route::delete('/admin/loans/{id}', [LoanController::class, 'destroy'])->name('loans.destroy');
    Route::get('/admin/loans/show', [LoanController::class, 'show'])->name('loans.show');

    // ACCOUNTS
    Route::get('/admin/accounts', [AccountController::class, 'index'])->name('accounts.index');
    Route::get('/admin/accounts/create', [AccountController::class, 'create'])->name('accounts.create');
    Route::post('/admin/accounts', [AccountController::class, 'store'])->name('accounts.store');
    Route::get('/admin/accounts/{id}/edit', [AccountController::class, 'edit'])->name('accounts.edit');
    Route::put('/admin/accounts/{id}', [AccountController::class, 'update'])->name('accounts.update');
    Route::delete('/admin/accounts/{id}', [AccountController::class, 'destroy'])->name('accounts.destroy');

    // APPROVALS
    Route::get('/admin/approvals', [ApprovalController::class, 'index'])->name('approvals.index');
    Route::get('/admin/approvals/{id}/edit', [ApprovalController::class, 'edit'])->name('approvals.edit');
    Route::put('/admin/approvals/{id}', [ApprovalController::class, 'update'])->name('approvals.update');
    Route::delete('/admin/approvals/{id}', [ApprovalController::class, 'destroy'])->name('approvals.destroy');

    Route::get('/admin/settings', [SettingsController::class, 'index'])->name('settings');
    Route::get('/admin/audit-logs', [AuditLogController::class, 'index'])->name('audit_logs.index');
});

Route::middleware(['web', 'auth', 'is_staff'])->group(function () {
    Route::get('/staff/dashboard', [StaffController::class, 'index'])->name('roles.index');
});
