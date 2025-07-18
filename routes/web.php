<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Modules\DashboardController;
use App\Http\Controllers\Modules\JournalEntriesController;
use App\Http\Controllers\Modules\TransactionController;
use App\Http\Controllers\Modules\BudgetController;
use App\Http\Controllers\Modules\BudgetExternalController;
use App\Http\Controllers\Modules\ProjectController;
use App\Http\Controllers\Modules\UserController;
use App\Http\Controllers\Modules\VendorController;
use App\Http\Controllers\Modules\AccountController;
use App\Http\Controllers\Modules\ApprovalController;
use App\Http\Controllers\Modules\AuditLogController;
use App\Http\Controllers\Modules\JournalController;
use App\Http\Controllers\Modules\SettingsController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Staff\StaffController;
use App\Http\Controllers\Modules\ReportController;
use App\Http\Controllers\Modules\ReceivableController;
use App\Http\Controllers\Modules\PayableController;
use App\Http\Controllers\Modules\ProjectRequestController;
use App\Http\Controllers\Modules\SalaryController;
use App\Http\Controllers\Modules\LoanController;
use App\Exports\IncomeReportExport;
use Maatwebsite\Excel\Facades\Excel;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/login', [LoginController::class, 'index'])->name('login');
Route::post('/login', [LoginController::class, 'login'])->name('login.post');
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');
Route::get('/register', [RegisterController::class, 'index'])->name('register');

//admin
Route::middleware(['web', 'auth', 'is_admin'])->name('admin.')->group(function () {

    Route::get('admin/export/income-report', function () {return Excel::download(new IncomeReportExport, 'income-report.xlsx');})->name('report.export');
    Route::get('admin/entries/export', [JournalEntriesController::class, 'export'])->name('entries.export');
    Route::get('/admin/reports/income', [ReportController::class, 'incomeSummary'])->name('reports.income');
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
    Route::post('/admin/budgets', [BudgetController::class, 'store'])->name('budgets.store');
    Route::put('/admin/budgets/{id}', [BudgetController::class, 'update'])->name('budgets.update');
    Route::delete('/admin/budgets/{id}', [BudgetController::class, 'destroy'])->name('budgets.destroy');
    Route::post('/admin/budgets', [BudgetController::class, 'store'])->name('budgets.store');
    Route::post('/admin/budgets/{id}/approve', [BudgetController::class, 'approve'])->name('budgets.approve');

    Route::get('/admin/budgets-external', [BudgetExternalController::class, 'index'])->name('budgets_external.index');
    Route::get('/admin/budgets-external/create', [BudgetExternalController::class, 'create'])->name('budgets_external.create');
    Route::get('/admin/budgets-external/{id}/edit', [BudgetExternalController::class, 'edit'])->name('budgets_external.edit');
    Route::get('/admin/budgets-external/{id}', [BudgetExternalController::class, 'show'])->name('budgets_external.show');
    Route::post('/admin/budgets-external', [BudgetExternalController::class, 'store'])->name('budgets_external.store');
    Route::put('/admin/budgets-external/{id}', [BudgetExternalController::class, 'update'])->name('budgets_external.update');
    Route::delete('/admin/budgets-external/{id}', [BudgetExternalController::class, 'destroy'])->name('budgets_external.destroy');
    Route::post('/admin/budgets', [BudgetExternalController::class, 'store'])->name('budgets.store');
    Route::post('/admin/budgets/{id}/approve', [BudgetExternalController::class, 'approve'])->name('budgets.approve');

    // PROJECT
    Route::get('/admin/Projects', [ProjectController::class, 'index'])->name('projects.index');
    Route::get('/admin/Projects/create', [ProjectController::class, 'create'])->name('projects.create');
    Route::post('/admin/projects/upload', [ProjectController::class, 'upload'])->name('projects.upload');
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
    Route::post('/project_requests/{id}/approve', [ProjectRequestController::class, 'approve'])->name('project_requests.approve');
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
    Route::get('/admin/payables/{id}/edit', [PayableController::class, 'edit'])->name('payables.edit'); // ✅ Fixed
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

//staff
Route::middleware(['web', 'auth', 'is_staff'])->name('staff.')->group(function () {
    Route::get('/staff/reports/income', [ReportController::class, 'incomeSummary'])->name('reports.income');
    Route::get('/export/income-report', function () {return Excel::download(new IncomeReportExport, 'income-report.xlsx');})->name('report.export');
    Route::get('/entries/export', [JournalEntriesController::class, 'export'])->name('entries.export');
    // Route::get('/admin/reports/income', [ReportController::class, 'incomeSummary'])->name('reports.income');
    Route::get('/staff/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    // USER
    Route::get('/staff/users', [UserController::class, 'index'])->name('users.index');
    Route::delete('/staff/users/{id}', [UserController::class, 'destroy'])->name('users.destroy');
    Route::get('/staff/users/create', [UserController::class, 'create'])->name('users.create');
    Route::post('/staff/users', [UserController::class, 'store'])->name('users.store');
    Route::get('/staff/users/{user}/edit', [UserController::class, 'edit'])->name('users.edit');
    Route::put('/staff/users/{user}', [UserController::class, 'update'])->name('users.update');
    Route::get('/staff/users/download', [UserController::class, 'download'])->name('users.download');
    Route::post('/staff/users/reset-status', [UserController::class, 'resetStatus'])->name('users.resetStatus');

    // BUDGET
    Route::get('/staff/budgets', [BudgetController::class, 'index'])->name('budgets.index');
    Route::get('/staff/budgets/create', [BudgetController::class, 'create'])->name('budgets.create');
    Route::get('/staff/budgets/{id}/edit', [BudgetController::class, 'edit'])->name('budgets.edit');
    Route::get('/staff/budgets/{id}', [BudgetController::class, 'show'])->name('budgets.show');
    Route::post('/staff/budgets', [BudgetController::class, 'store'])->name('budgets.store');
    Route::put('/staff/budgets/{id}', [BudgetController::class, 'update'])->name('budgets.update');
    Route::delete('/staff/budgets/{id}', [BudgetController::class, 'destroy'])->name('budgets.destroy');

    Route::get('/staff/budgets-external', [BudgetExternalController::class, 'index'])->name('budgets_external.index');
    Route::get('/staff/budgets-external/create', [BudgetExternalController::class, 'create'])->name('budgets_external.create');
    Route::get('/staff/budgets-external/{id}/edit', [BudgetExternalController::class, 'edit'])->name('budgets_external.edit');
    Route::get('/staff/budgets-external/{id}', [BudgetExternalController::class, 'show'])->name('budgets_external.show');
    Route::post('/staff/budgets-external', [BudgetExternalController::class, 'store'])->name('budgets_external.store');
    Route::put('/staff/budgets-external/{id}', [BudgetExternalController::class, 'update'])->name('budgets_external.update');
    Route::delete('/staff/budgets-external/{id}', [BudgetExternalController::class, 'destroy'])->name('budgets_external.destroy');
    Route::post('/staff/budgets', [BudgetExternalController::class, 'store'])->name('budgets.store');
    Route::post('/staff/budgets/{id}/approve', [BudgetExternalController::class, 'approve'])->name('budgets.approve');

    // PROJECT
    Route::get('/staff/Projects', [ProjectController::class, 'index'])->name('projects.index');
    Route::get('/staff/Projects/create', [ProjectController::class, 'create'])->name('projects.create');
    Route::post('Projects/upload', [ProjectController::class, 'upload'])->name('projects.upload');
    Route::post('/staff/project_requests/{id}/approve', [ProjectRequestController::class, 'approve'])->name('project_requests.approve');
    Route::get('/staff/Projects/{id}', [ProjectController::class, 'show'])->name('projects.show');
    Route::post('/staff/Projects', [ProjectController::class, 'store'])->name('projects.store');
    Route::get('/staff/Projects/{id}/edit', [ProjectController::class, 'edit'])->name('projects.edit');
    Route::put('/staff/Projects/{id}', [ProjectController::class, 'update'])->name('projects.update');
    Route::delete('/staff/Projects/{id}', [ProjectController::class, 'destroy'])->name('projects.destroy');

    // PARTNER / VENDOR / CLIENT
    Route::get('/staff/vendors', [VendorController::class, 'index'])->name('vendors.index');
    Route::get('/staff/vendors/create', [VendorController::class, 'create'])->name('vendors.create');
    Route::get('/staff/vendors/edit/{id}', [VendorController::class, 'edit'])->name('vendors.edit');
    Route::post('/staff/vendors', [VendorController::class, 'store'])->name('vendors.store');
    Route::put('/staff/vendors/{id}', [VendorController::class, 'update'])->name('vendors.update');
    Route::delete('/staff/vendors/{id}', [VendorController::class, 'destroy'])->name('vendors.destroy');

    // TRANSAKSI
    Route::get('/staff/transactions', [TransactionController::class, 'index'])->name('transactions.index');
    Route::get('/staff/transactions/create', [TransactionController::class, 'create'])->name('transactions.create');
    Route::get('/staff/transactions/{id}', [TransactionController::class, 'show'])->name('transactions.show');
    Route::post('/staff/transactions', [TransactionController::class, 'store'])->name('transactions.store');
    Route::get('/staff/transactions/{id}/edit', [TransactionController::class, 'edit'])->name('transactions.edit');
    Route::put('/staff/transactions/{id}', [TransactionController::class, 'update'])->name('transactions.update');
    Route::delete('/staff/transactions/{id}', [TransactionController::class, 'destroy'])->name('transactions.destroy');

    // JOURNAL / PEMBUKUAN
    Route::get('/staff/journals', [JournalController::class, 'index'])->name('journals.index');
    Route::get('/staff/journals/create', [JournalController::class, 'create'])->name('journals.create');
    Route::post('/staff/journals', [JournalController::class, 'store'])->name('journals.store');
    Route::get('/staff/journals/edit', [JournalController::class, 'edit'])->name('journals.edit');
    Route::put('/staff/journals/update', [JournalController::class, 'update'])->name('journals.update');
    Route::delete('/staff/journals/delete', [JournalController::class, 'destroy'])->name('journals.destroy');
    Route::get('/staff/journals/show', [JournalController::class, 'show'])->name('journals.show');

    // JOURNAL ENTRIES
    Route::get('/staff/entries', [JournalEntriesController::class, 'index'])->name('entries.index');
    Route::get('/staff/entries/create', [JournalEntriesController::class, 'create'])->name('entries.create');
    Route::get('/staff/entries/{id}', [JournalEntriesController::class, 'show'])->name('entries.show');
    Route::get('/staff/entries/{id}/edit', [JournalEntriesController::class, 'edit'])->name('entries.edit');
    Route::post('/staff/entries', [JournalEntriesController::class, 'store'])->name('entries.store');
    Route::put('/staff/entries/{id}', [JournalEntriesController::class, 'update'])->name('entries.update');
    Route::delete('/staff/entries/{id}', [JournalEntriesController::class, 'destroy'])->name('entries.destroy');

    // REQUEST
    Route::get('/staff/requests', [ProjectRequestController::class, 'index'])->name('requests.index');
    Route::get('/staff/requests/create', [ProjectRequestController::class, 'create'])->name('requests.create');
    Route::post('/staff/requests', [ProjectRequestController::class, 'store'])->name('requests.store');
    Route::get('/staff/requests/{id}/edit', [ProjectRequestController::class, 'edit'])->name('requests.edit');
    Route::put('/staff/requests/{id}', [ProjectRequestController::class, 'update'])->name('requests.update');
    Route::delete('/staff/requests/{id}', [ProjectRequestController::class, 'destroy'])->name('requests.destroy');
    Route::get('/staff/requests/{id}', [ProjectRequestController::class, 'show'])->name('requests.show');

    // PAY PROJECT
    Route::get('/staff/payables', [PayableController::class, 'index'])->name('payables.index');
    Route::get('/staff/payables/create', [PayableController::class, 'create'])->name('payables.create');
    Route::post('/staff/payables', [PayableController::class, 'store'])->name('payables.store');
    Route::get('/staff/payables/edit', [PayableController::class, 'edit'])->name('payables.edit');
    Route::put('/staff/payables/{id}', [PayableController::class, 'update'])->name('payables.update');
    Route::delete('/staff/payables/{id}', [PayableController::class, 'destroy'])->name('payables.destroy');
    Route::get('/staff/payables/{id}', [PayableController::class, 'show'])->name('payables.show');

    // RECEIVABLES
    Route::get('/staff/receivables', [ReceivableController::class, 'index'])->name('receivables.index');
    Route::get('/staff/receivables/create', [ReceivableController::class, 'create'])->name('receivables.create');
    Route::post('/staff/receivables', [ReceivableController::class, 'store'])->name('receivables.store');
    Route::get('/staff/receivables/edit', [ReceivableController::class, 'edit'])->name('receivables.edit');
    Route::put('/staff/receivables/{id}', [ReceivableController::class, 'update'])->name('receivables.update');
    Route::delete('/staff/receivables/{id}', [ReceivableController::class, 'destroy'])->name('receivables.destroy');
    Route::get('/staff/receivables/show', [ReceivableController::class, 'show'])->name('receivables.show');

    // PAYROLL / SALARY
    // Route::prefix('payroll')->name('payroll.')->group(function() {});
    Route::get('/staff/salaries', [SalaryController::class, 'index'])->name('salaries.index');
    Route::get('/staff/salaries/create', [SalaryController::class, 'create'])->name('salaries.create');
    Route::post('/staff/salaries', [SalaryController::class, 'store'])->name('salaries.store');
    Route::get('/staff/salaries/edit', [SalaryController::class, 'edit'])->name('salaries.edit');
    Route::put('/staff/salaries/{id}', [SalaryController::class, 'update'])->name('salaries.update');
    Route::delete('/staff/salaries/{id}', [SalaryController::class, 'destroy'])->name('salaries.destroy');
    Route::get('/staff/salaries/show', [SalaryController::class, 'show'])->name('salaries.show');

    // LOANS
    Route::get('/staff/loans', [LoanController::class, 'index'])->name('loans.index');
    Route::get('/staff/loans/create', [LoanController::class, 'create'])->name('loans.create');
    Route::post('/staff/loans', [LoanController::class, 'store'])->name('loans.store');
    Route::get('/staff/loans/edit', [LoanController::class, 'edit'])->name('loans.edit');
    Route::put('/staff/loans/{id}', [LoanController::class, 'update'])->name('loans.update');
    Route::delete('/staff/loans/{id}', [LoanController::class, 'destroy'])->name('loans.destroy');
    Route::get('/staff/loans/show', [LoanController::class, 'show'])->name('loans.show');

    // ACCOUNTS
    Route::get('/staff/accounts', [AccountController::class, 'index'])->name('accounts.index');
    Route::get('/staff/accounts/create', [AccountController::class, 'create'])->name('accounts.create');
    Route::post('/staff/accounts', [AccountController::class, 'store'])->name('accounts.store');
    Route::get('/staff/accounts/{id}/edit', [AccountController::class, 'edit'])->name('accounts.edit');
    Route::put('/staff/accounts/{id}', [AccountController::class, 'update'])->name('accounts.update');
    Route::delete('/staff/accounts/{id}', [AccountController::class, 'destroy'])->name('accounts.destroy');

    // APPROVALS
    Route::get('/staff/approvals', [ApprovalController::class, 'index'])->name('approvals.index');
    Route::get('/staff/approvals/{id}/edit', [ApprovalController::class, 'edit'])->name('approvals.edit');
    Route::put('/staff/approvals/{id}', [ApprovalController::class, 'update'])->name('approvals.update');
    Route::delete('/staff/approvals/{id}', [ApprovalController::class, 'destroy'])->name('approvals.destroy');

    Route::get('/staff/settings', [SettingsController::class, 'index'])->name('settings');
    Route::get('/staff/audit-logs', [AuditLogController::class, 'index'])->name('audit_logs.index');
});
