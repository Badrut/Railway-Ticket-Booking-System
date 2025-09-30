<?php

use App\Http\Controllers\AdminDashboardController;
use App\Http\Controllers\AdminUserController;
use App\Http\Controllers\TrainController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CarriageController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\ScheduleController;
use App\Http\Controllers\TransaksiController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/register', [AuthController::class, 'register'])->name('register');
Route::get('/login', [AuthController::class, 'login'])->name('login');
Route::get('/logout', [AuthController::class, 'logout'])->name('logout');
Route::post('/register', [AuthController::class, 'registerPost'])->name('register.post');
Route::post('/login', [AuthController::class, 'loginPost'])->name('login.post');

Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/admin/dashboard', [AdminDashboardController::class, 'index']);
    Route::get('/admin/users', [AdminUserController::class, 'index'])->name('admin.users.index');
    Route::get('/admin/users/create', [AdminUserController::class, 'create'])->name('admin.users.create');
    Route::post('/admin/users', [AdminUserController::class, 'store'])->name('admin.users.store');
    Route::get('/admin/users/{user}/edit', [AdminUserController::class, 'edit'])->name('admin.users.edit');
    Route::put('/admin/users/{user}', [AdminUserController::class, 'update'])->name('admin.users.update');
    Route::get('/admin/users/{user}', [AdminUserController::class, 'create'])->name('admin.users.destroy');

    Route::get('/admin/trains', [TrainController::class, 'index'])->name('admin.trains.index');
    Route::get('/admin/trains/create', [TrainController::class, 'create'])->name('admin.trains.create');
    Route::post('/admin/trains', [TrainController::class, 'store'])->name('admin.trains.store');
    Route::get('/admin/trains/{train}/edit', [TrainController::class, 'edit'])->name('admin.trains.edit');
    Route::put('/admin/trains/{train}', [TrainController::class, 'update'])->name('admin.trains.update');
    Route::delete('/admin/trains/{train}', [TrainController::class, 'destroy'])->name('admin.trains.destroy');

    Route::get('/admin/schedules', [ScheduleController::class, 'index'])->name('admin.schedules.index');
    Route::get('/admin/schedules/create', [ScheduleController::class, 'create'])->name('admin.schedules.create');
    Route::post('/admin/schedules', [ScheduleController::class, 'store'])->name('admin.schedules.store');
    Route::get('/admin/schedules/{schedules}/edit', [ScheduleController::class, 'edit'])->name('admin.schedules.edit');
    Route::put('/admin/schedules/{schedules}', [ScheduleController::class, 'update'])->name('admin.schedules.update');
    Route::delete('/admin/schedules/{schedules}', [ScheduleController::class, 'delete'])->name('admin.schedules.destroy');
    Route::get('/admin/schedules/{schedules}', [ScheduleController::class, 'show'])->name('admin.schedules.show');
    Route::get('schedules/{schedule}', [ScheduleController::class, 'addCarriages'])->name('admin.schedules.carriages.index');
    Route::get('schedules/{schedule}/add-carriages', [ScheduleController::class, 'addCarriages'])->name('admin.schedules.carriages.create');
    Route::post('schedules/{schedule}/add-carriages', [ScheduleController::class, 'storeCarriages'])->name('admin.schedules.carriages.store');
    Route::get('/admin/schedules/{schedule}/carriages', [ScheduleController::class, 'showCarriages'])->name('admin.schedules.show_carriages');
    Route::delete('/admin/schedules/{schedule}', [ScheduleController::class, 'destroy'])->name('admin.schedules.carriages.destroy');

    Route::get('/admin/reports', [ReportController::class, 'reports'])->name('admin.reports');
    Route::get('/admin/reports/{id}/pdf', [ReportController::class, 'exportPdf'])
        ->name('admin.reports.generate');
    Route::get('/admin/reports/excel', [ReportController::class, 'exportExcel'])
        ->name('admin.reports.generates');
    Route::get('/admin/reports/{report}', [ReportController::class, 'show'])->name('admin.reports.show');

    Route::get('/admin/transaksi', [TransaksiController::class ,'index'])->name('admin.transaction.index');

    Route::get('/admin/carriages', [CarriageController::class, 'index'])->name('admin.carriages.index');
    Route::get('/admin/carriages/create', [CarriageController::class, 'create'])->name('admin.carriages.create');
    Route::post('/admin/carriages', [CarriageController::class, 'store'])->name('admin.carriages.store');

    Route::get('/admin/carriages/{carriages}/edit', [CarriageController::class, 'edit'])->name('admin.carriages.edit');
    Route::put('/admin/carriages/{carriage}', [CarriageController::class, 'update'])->name('admin.carriages.update');
    Route::delete('/admin/carriages/{carriage}', [CarriageController::class, 'delete'])->name('admin.carriages.destroy');

    Route::post('/admin/transaksi/store', [TransaksiController::class, 'store'])->name('admin.transaction.store');
});

Route::middleware(['auth', 'role:officer'])->group(function () {
    Route::get('/officer/dashboard', function () {
        return view('officer.dashboard');
    });
});


Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', function () {
        return view('dashboard');
    });
});
