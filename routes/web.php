<?php

use App\Http\Controllers\ActivityLogController;
use App\Http\Controllers\AnalyticsApiController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DocumentPdfController;
use App\Http\Controllers\ExpenseController;
use App\Http\Controllers\InvoiceController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\ProgramController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

// Penukar Bahasa Dwibahasa (BM | EN)
Route::get('/locale/{locale}', [AuthController::class, 'switchLocale'])->name('locale.switch');

// Pintu Masuk Utama
Route::get('/', function () {
    return Auth::check()
        ? redirect()->route('dashboard')
        : redirect()->route('login');
});

// Laluan Pelawat (Guest)
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.submit');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.submit');
});

// Laluan Pengguna Log Masuk (Admin & Ibu Bapa)
Route::middleware(['auth', 'role:admin,parent'])->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/profile', [AuthController::class, 'profile'])->name('profile.show');
    Route::get('/profile/card-pdf', [DocumentPdfController::class, 'userCard'])->name('profile.card-pdf');
    Route::put('/profile/password', [AuthController::class, 'updatePassword'])->name('profile.password');

    // Direktori Murid & Senarai Invois (dikawal ikut peranan dalam controller)
    Route::get('/students', [StudentController::class, 'index'])->name('students.index');
    Route::get('/invoices', [InvoiceController::class, 'index'])->name('invoices.index');
    Route::get('/invoices/{invoice}', [InvoiceController::class, 'show'])
        ->whereNumber('invoice')
        ->name('invoices.show');

    // Cetakan Invois Yuran & Resit Rasmi PDF (DomPDF + Kod QR)
    Route::get('/invoices/{invoice}/invoice-pdf', [DocumentPdfController::class, 'invoice'])
        ->whereNumber('invoice')
        ->name('invoices.pdf');
    Route::get('/invoices/{invoice}/receipt-pdf', [DocumentPdfController::class, 'receipt'])
        ->whereNumber('invoice')
        ->name('invoices.receipt-pdf');

    // Muat Naik Bukti Bayaran Yuran
    Route::post('/invoices/{invoice}/payments', [PaymentController::class, 'store'])
        ->whereNumber('invoice')
        ->name('payments.store');

    // Endpoint JSON API Analitik Carta & Livetime Polling
    Route::prefix('api/analytics')->name('api.analytics.')->group(function () {
        Route::get('/summary', [AnalyticsApiController::class, 'summary'])->name('summary');
        Route::get('/live-pulse', [AnalyticsApiController::class, 'livePulse'])->name('pulse');
    });
});

// Laluan Khas Pentadbir (Admin Sahaja - Disekat 403 bagi Ibu Bapa)
Route::middleware(['auth', 'role:admin'])->group(function () {
    // Pengurusan Pakej Program
    Route::get('/programs', [ProgramController::class, 'index'])->name('programs.index');
    Route::post('/programs', [ProgramController::class, 'store'])->name('programs.store');
    Route::put('/programs/{program}', [ProgramController::class, 'update'])->name('programs.update');
    Route::delete('/programs/{program}', [ProgramController::class, 'destroy'])->name('programs.destroy');

    // Pengurusan Murid + Soft Deletes & Restore
    Route::post('/students', [StudentController::class, 'store'])->name('students.store');
    Route::put('/students/{student}', [StudentController::class, 'update'])->name('students.update');
    Route::delete('/students/{student}', [StudentController::class, 'destroy'])->name('students.destroy');
    Route::patch('/students/{id}/restore', [StudentController::class, 'restore'])
        ->whereNumber('id')
        ->name('students.restore');

    // Pengurusan Invois Yuran (Manual + Pukal Satu Klik + Soft Deletes & Restore)
    Route::post('/invoices', [InvoiceController::class, 'store'])->name('invoices.store');
    Route::post('/invoices/generate-bulk', [InvoiceController::class, 'generateBulk'])->name('invoices.generate-bulk');
    Route::put('/invoices/{invoice}', [InvoiceController::class, 'update'])->name('invoices.update');
    Route::delete('/invoices/{invoice}', [InvoiceController::class, 'destroy'])->name('invoices.destroy');
    Route::patch('/invoices/{id}/restore', [InvoiceController::class, 'restore'])
        ->whereNumber('id')
        ->name('invoices.restore');

    // Pengesahan & Kelulusan Resit Bayaran
    Route::patch('/payments/{payment}/approve', [PaymentController::class, 'approve'])->name('payments.approve');
    Route::patch('/payments/{payment}/reject', [PaymentController::class, 'reject'])->name('payments.reject');

    // Pengurusan Perbelanjaan Operasi + Kotak Kategori Bajet + Soft Deletes & Restore
    Route::get('/expenses', [ExpenseController::class, 'index'])->name('expenses.index');
    Route::post('/expenses', [ExpenseController::class, 'store'])->name('expenses.store');
    Route::post('/expenses/categories', [ExpenseController::class, 'storeCategory'])->name('expenses.categories.store');
    Route::put('/expenses/categories/{category}', [ExpenseController::class, 'updateCategory'])
        ->whereNumber('category')
        ->name('expenses.categories.update');
    Route::delete('/expenses/categories/{category}', [ExpenseController::class, 'destroyCategory'])
        ->whereNumber('category')
        ->name('expenses.categories.destroy');
    Route::put('/expenses/{expense}', [ExpenseController::class, 'update'])
        ->whereNumber('expense')
        ->name('expenses.update');
    Route::delete('/expenses/{expense}', [ExpenseController::class, 'destroy'])
        ->whereNumber('expense')
        ->name('expenses.destroy');
    Route::patch('/expenses/{id}/restore', [ExpenseController::class, 'restore'])
        ->whereNumber('id')
        ->name('expenses.restore');

    // Laporan Kewangan Untung/Rugi 12 Bulan + Eksport PDF & CSV
    Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
    Route::get('/reports/export-pdf', [ReportController::class, 'exportPdf'])->name('reports.export-pdf');
    Route::get('/reports/export-csv', [ReportController::class, 'exportCsv'])->name('reports.export-csv');

    // Pengurusan Pengguna, Cetakan Kad QR Pengguna & Jejak Audit
    Route::get('/users', [UserController::class, 'index'])->name('users.index');
    Route::post('/users', [UserController::class, 'store'])->name('users.store');
    Route::get('/users/{user}', [UserController::class, 'show'])->name('users.show');
    Route::get('/users/{user}/card-pdf', [DocumentPdfController::class, 'userCard'])->name('users.card-pdf');
    Route::put('/users/{user}', [UserController::class, 'update'])->name('users.update');
    Route::patch('/users/{user}/toggle-status', [UserController::class, 'toggleStatus'])->name('users.toggle-status');
    Route::delete('/users/{user}', [UserController::class, 'destroy'])->name('users.destroy');

    Route::get('/activity-logs', [ActivityLogController::class, 'index'])->name('logs.index');
});
