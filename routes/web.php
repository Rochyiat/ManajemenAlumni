<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DepartmentController;
use App\Http\Controllers\GraduationYearController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SchoolClassController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    if (auth()->check()) {
        return redirect()->intended(route('dashboard'));
    }

    return redirect()->route('login');
});

Route::middleware(['auth', 'is_active'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::middleware(['auth', 'is_active', 'role:Administrator,Operator', 'permission:view departments'])->prefix('master-data')->name('departments.')->group(function () {
    Route::get('/departments', [DepartmentController::class, 'index'])->name('index');
    Route::get('/departments/create', [DepartmentController::class, 'create'])->name('create')->middleware('permission:create departments');
    Route::post('/departments', [DepartmentController::class, 'store'])->name('store')->middleware('permission:create departments');
    Route::get('/departments/{department}/edit', [DepartmentController::class, 'edit'])->name('edit')->middleware('permission:edit departments');
    Route::put('/departments/{department}', [DepartmentController::class, 'update'])->name('update')->middleware('permission:edit departments');
    Route::delete('/departments/{department}', [DepartmentController::class, 'destroy'])->name('destroy')->middleware('permission:delete departments');
});

Route::middleware(['auth', 'is_active', 'role:Administrator,Operator', 'permission:view graduation years'])->prefix('master-data')->name('graduation-years.')->group(function () {
    Route::get('/graduation-years', [GraduationYearController::class, 'index'])->name('index');
    Route::get('/graduation-years/create', [GraduationYearController::class, 'create'])->name('create')->middleware('permission:create graduation years');
    Route::post('/graduation-years', [GraduationYearController::class, 'store'])->name('store')->middleware('permission:create graduation years');
    Route::get('/graduation-years/{graduation_year}/edit', [GraduationYearController::class, 'edit'])->name('edit')->middleware('permission:edit graduation years');
    Route::put('/graduation-years/{graduation_year}', [GraduationYearController::class, 'update'])->name('update')->middleware('permission:edit graduation years');
    Route::delete('/graduation-years/{graduation_year}', [GraduationYearController::class, 'destroy'])->name('destroy')->middleware('permission:delete graduation years');
});

Route::middleware(['auth', 'is_active', 'role:Administrator,Operator', 'permission:view classes'])->prefix('master-data')->name('classes.')->group(function () {
    Route::get('/classes', [SchoolClassController::class, 'index'])->name('index');
    Route::get('/classes/create', [SchoolClassController::class, 'create'])->name('create')->middleware('permission:create classes');
    Route::post('/classes', [SchoolClassController::class, 'store'])->name('store')->middleware('permission:create classes');
    Route::get('/classes/{class}/edit', [SchoolClassController::class, 'edit'])->name('edit')->middleware('permission:edit classes');
    Route::put('/classes/{class}', [SchoolClassController::class, 'update'])->name('update')->middleware('permission:edit classes');
    Route::delete('/classes/{class}', [SchoolClassController::class, 'destroy'])->name('destroy')->middleware('permission:delete classes');
});

require __DIR__.'/auth.php';
