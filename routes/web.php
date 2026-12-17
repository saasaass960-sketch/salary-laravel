<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\LookupController;
use App\Http\Controllers\MonthSalaryController;
use App\Http\Controllers\SalaryEditorController;
use App\Http\Controllers\SalaryMonthController;
use App\Http\Middleware\RoleMiddleware;
use Illuminate\Support\Facades\Route;

// ---- Public ----------------------------------------------------------------
Route::get('/', [AuthController::class, 'home'])->name('home');
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:8,1')->name('login.submit');
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

// ---- admin + salaryEditor ----------------------------------------------------
Route::middleware(['auth', RoleMiddleware::class . ':admin,salaryEditor'])->group(function () {
    Route::get('/salary-editor', [SalaryEditorController::class, 'index'])->name('salary-editor.index');
    Route::post('/salary-editor', [SalaryEditorController::class, 'save'])->name('salary-editor.save');

    Route::get('/salary-months', [SalaryMonthController::class, 'index'])->name('salary-months.index');
    Route::post('/salary-months', [SalaryMonthController::class, 'store'])->name('salary-months.store');
    Route::patch('/salary-months/{month}/toggle', [SalaryMonthController::class, 'toggle'])->name('salary-months.toggle');
});

// ---- admin only --------------------------------------------------------------
Route::middleware(['auth', RoleMiddleware::class . ':admin'])->group(function () {
    Route::delete('/salary-months/{month}', [SalaryMonthController::class, 'destroy'])->name('salary-months.destroy');

    Route::get('/month-salary', [MonthSalaryController::class, 'index'])->name('month-salary.index');
    Route::get('/month-salary/{month}/export', [MonthSalaryController::class, 'export'])->name('month-salary.export');
    Route::post('/month-salary/{month}/email', [MonthSalaryController::class, 'email'])->name('month-salary.email');

    Route::get('/employees', [EmployeeController::class, 'index'])->name('employees.index');
    Route::post('/employees', [EmployeeController::class, 'store'])->name('employees.store');
    Route::put('/employees/{employee}', [EmployeeController::class, 'update'])->name('employees.update');
    Route::delete('/employees/{employee}', [EmployeeController::class, 'destroy'])->name('employees.destroy');

    // branches / jobs / departments
    Route::prefix('lookups/{type}')->where(['type' => 'branches|jobs|departments'])->group(function () {
        Route::get('/', [LookupController::class, 'index'])->name('lookups.index');
        Route::post('/', [LookupController::class, 'store'])->name('lookups.store');
        Route::put('/{id}', [LookupController::class, 'update'])->whereNumber('id')->name('lookups.update');
        Route::delete('/{id}', [LookupController::class, 'destroy'])->whereNumber('id')->name('lookups.destroy');
    });
});
