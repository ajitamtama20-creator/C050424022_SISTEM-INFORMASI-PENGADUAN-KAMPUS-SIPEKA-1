<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\AdminController;

Route::get('/', [ReportController::class, 'showForm'])->name('landing');
Route::post('/reports', [ReportController::class, 'store'])->name('reports.store');

Auth::routes(['verify' => true]);

use App\Http\Middleware\IsAdmin;

Route::middleware(['auth', IsAdmin::class])->prefix('admin')->group(function () {
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('admin.dashboard');
    Route::post('/reports/{id}/status', [AdminController::class, 'updateStatus'])->name('admin.reports.status');
    Route::post('/reports/{id}/respond', [AdminController::class, 'respond'])->name('admin.reports.respond');
    // Additional admin pages
    Route::get('/users', [AdminController::class, 'users'])->name('admin.users');
    // Users management
    Route::get('/users/create', [AdminController::class, 'createUser'])->name('admin.users.create');
    Route::post('/users', [AdminController::class, 'storeUser'])->name('admin.users.store');
    Route::delete('/users/{id}', [AdminController::class, 'destroyUser'])->name('admin.users.destroy');
    Route::get('/tickets', [AdminController::class, 'tickets'])->name('admin.tickets');
    // Tickets (reports) management
    Route::get('/tickets/create', [AdminController::class, 'createTicket'])->name('admin.tickets.create');
    Route::post('/tickets', [AdminController::class, 'storeTicket'])->name('admin.tickets.store');
    Route::delete('/tickets/{id}', [AdminController::class, 'destroyTicket'])->name('admin.tickets.destroy');
    Route::get('/reports', [AdminController::class, 'reports'])->name('admin.reports');
    Route::get('/reports/create', [AdminController::class, 'createReport'])->name('admin.reports.create');
    Route::post('/reports', [AdminController::class, 'storeReport'])->name('admin.reports.store');
    Route::delete('/reports/{id}', [AdminController::class, 'destroyReport'])->name('admin.reports.destroy');
    Route::get('/password', [AdminController::class, 'changePassword'])->name('admin.password');
});
