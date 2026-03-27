<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\LabourController;
use App\Http\Controllers\LabourCategoryController;
use App\Http\Controllers\AttendanceController;
use App\Http\Controllers\WageController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\AdvanceController;
use App\Http\Controllers\SalaryController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\ExpenseController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ThemeController;
use App\Http\Controllers\BillController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('login');
});

// Authentication Routes
Route::get('/login', [LoginController::class , 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class , 'login']);
Route::post('/logout', [LoginController::class , 'logout'])->name('logout');

Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', [DashboardController::class , 'index'])->name('dashboard');

    // Company Info / Single Contractor settings can go here if needed

    // Labour CRUD - Accessible by Admin & Supervisor (with role-based filtering in controller)
    Route::resource('labours', LabourController::class);
    Route::resource('labour-categories', LabourCategoryController::class);
    Route::resource('projects', ProjectController::class);
    // Attendance
    Route::get('/attendance', [AttendanceController::class , 'index'])->name('attendance.index');
    Route::post('/attendance/mark', [AttendanceController::class , 'mark'])->name('attendance.mark');
    Route::post('/attendance/bulk', [AttendanceController::class , 'bulkStore'])->name('attendance.bulk');

    // Wages
    Route::resource('wages', WageController::class);

    // Advances
    Route::resource('advances', AdvanceController::class);

    // Salaries
    Route::get('/salaries', [SalaryController::class , 'index'])->name('salaries.index');
    Route::get('/salaries/{labour}', [SalaryController::class , 'show'])->name('salaries.show');
    Route::get('/salaries/{labour}/pdf', [SalaryController::class , 'downloadPdf'])->name('salaries.pdf');

    // Reports
    Route::get('/reports', [ReportController::class , 'index'])->name('reports.index');
    Route::get('/reports/attendance', [ReportController::class , 'attendanceReport'])->name('reports.attendance');
    Route::get('/reports/contractor-labours', [ReportController::class , 'contractorLabourList'])->name('reports.contractor_labours');
    Route::get('/reports/wages', [ReportController::class , 'wageReport'])->name('reports.wages');

    // Expenses
    Route::get('/expenses/export', [ExpenseController::class , 'export'])->name('expenses.export');
    Route::resource('expenses', ExpenseController::class);

    // Bills
    Route::resource('bills', BillController::class);

    // User Management (Admin only)
    Route::middleware(['role:admin'])->group(function () {
            Route::patch('/users/{user}/toggle-status', [UserController::class , 'toggleStatus'])->name('users.toggle_status');
            Route::resource('users', UserController::class);

            // Theme Settings
            Route::get('/theme-settings', [ThemeController::class , 'index'])->name('theme.index');
            Route::post('/theme-settings', [ThemeController::class , 'update'])->name('theme.update');

            // Permission Management
            Route::get('/permissions', [\App\Http\Controllers\RolePermissionController::class, 'index'])->name('permissions.index');
            Route::get('/permissions/{role}/edit', [\App\Http\Controllers\RolePermissionController::class, 'edit'])->name('permissions.edit');
            Route::put('/permissions/{role}', [\App\Http\Controllers\RolePermissionController::class, 'update'])->name('permissions.update');
        }
        );    });
