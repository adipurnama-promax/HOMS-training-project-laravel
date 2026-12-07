<?php

use App\Http\Controllers\AreaController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DepartmentController;
use App\Http\Controllers\IncidentController;
use App\Http\Controllers\PublicReportController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\WorkOrderController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => auth()->check() ? redirect()->route('dashboard') : redirect()->route('login'));
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:10,1')->name('login.store');
});
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

// Public QR report form: the area token is the capability URL.
Route::get('/report/{token}', [PublicReportController::class, 'create'])->middleware('throttle:30,1')->name('public.report.show');
Route::post('/report/{token}', [PublicReportController::class, 'store'])->middleware('throttle:10,1')->name('public.report.store');
Route::get('/report-success/{number}', [PublicReportController::class, 'success'])->name('public.report.success');

Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', DashboardController::class)->name('dashboard');

    Route::get('/incidents/export/csv', [IncidentController::class, 'export'])->middleware('role:admin,manager,supervisor')->name('incidents.export');
    Route::get('/incidents', [IncidentController::class, 'index'])->middleware('role:admin,manager,supervisor,petugas,pegawai')->name('incidents.index');
    Route::get('/incidents/{incident}', [IncidentController::class, 'show'])->middleware('role:admin,manager,supervisor,petugas,pegawai')->name('incidents.show');
    Route::post('/incidents/{incident}/verify', [IncidentController::class, 'verify'])->middleware('role:admin,supervisor')->name('incidents.verify');
    Route::post('/incidents/{incident}/reject', [IncidentController::class, 'reject'])->middleware('role:admin,supervisor')->name('incidents.reject');
    Route::post('/incidents/{incident}/work-orders', [WorkOrderController::class, 'store'])->middleware('role:admin,supervisor')->name('work-orders.store');

    Route::resource('areas', AreaController::class)->except(['show'])->middleware('role:admin,manager,supervisor');
    Route::resource('departments', DepartmentController::class)->except(['show'])->middleware('role:admin,manager');
    Route::resource('categories', CategoryController::class)->except(['show'])->middleware('role:admin,manager,supervisor');
    Route::resource('users', UserController::class)->except(['show'])->middleware('role:admin');

    Route::get('/work-orders', [WorkOrderController::class, 'index'])->middleware('role:admin,manager,supervisor,petugas')->name('work-orders.index');
    Route::get('/work-orders/{workOrder}', [WorkOrderController::class, 'show'])->middleware('role:admin,manager,supervisor,petugas')->name('work-orders.show');
    Route::post('/work-orders/{workOrder}/accept', [WorkOrderController::class, 'accept'])->middleware('role:petugas,admin,supervisor')->name('work-orders.accept');
    Route::post('/work-orders/{workOrder}/progress', [WorkOrderController::class, 'addProgress'])->middleware('role:petugas,admin,supervisor')->name('work-orders.progress');
    Route::post('/work-orders/{workOrder}/complete', [WorkOrderController::class, 'complete'])->middleware('role:petugas,admin,supervisor')->name('work-orders.complete');
    Route::post('/work-orders/{workOrder}/verify', [WorkOrderController::class, 'verify'])->middleware('role:admin,supervisor')->name('work-orders.verify');
});
