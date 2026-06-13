<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\Admin\ScheduleController;
use App\Http\Controllers\Admin\AttendanceController as AdminAttendanceController;
use App\Http\Controllers\Admin\EmployeeController;
use App\Http\Controllers\Admin\PayrollController;
use App\Http\Controllers\Admin\SettingController;
use App\Http\Controllers\Employee\AttendanceController as EmpAttendanceController;
use App\Http\Controllers\Employee\AttendanceHistoryController;
use App\Http\Controllers\Employee\ScheduleController as EmpScheduleController;
use App\Http\Controllers\Employee\PayrollController as EmpPayrollController;
use App\Http\Controllers\Manager\TeamController;
use Illuminate\Support\Facades\Route;
use Barryvdh\DomPDF\Facade\Pdf;


Route::get('/privacy', fn() => view('privacy'))->name('privacy');
Route::get('/terms', fn() => view('terms'))->name('terms');
Route::get('/guide', fn() => view('guide'))->name('guide');
Route::get('/rules', fn() => view('rules'))->name('rules');
Route::get('/rules/pdf', function () {
    $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('rules-pdf')
        ->setPaper('a4', 'portrait')
        ->setOptions(['isHtml5ParserEnabled' => true, 'isRemoteEnabled' => true]);
    return $pdf->download('Aturan-Absensi-Selfie-VITA.pdf');
})->name('rules.pdf');

// Route untuk menampilkan gambar selfie dari folder publik
Route::get('/storage/{path}', function ($path) {
    $fullPath = public_path('storage/' . $path);
    if (!file_exists($fullPath)) {
        abort(404);
    }
    return response()->file($fullPath);
})->where('path', '.*')->name('storage.image');

Route::get('/', fn() => redirect()->route('login'));

Route::middleware('auth')->group(function () {

    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Riwayat absensi karyawan
    Route::get('/my-attendance-history', [AttendanceHistoryController::class, 'index'])
        ->name('employee.attendance.history');

    // Profile
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // ---------------- KARYAWAN ----------------
    Route::prefix('attendance')->name('employee.attendance.')->group(function () {
        Route::get('/', [EmpAttendanceController::class, 'index'])->name('index');
        Route::post('/clock-in', [EmpAttendanceController::class, 'clockIn'])->name('clock-in');
        Route::post('/clock-out', [EmpAttendanceController::class, 'clockOut'])->name('clock-out');
    });

    Route::get('/my-schedule', [EmpScheduleController::class, 'index'])->name('employee.schedules.index');

    Route::prefix('my-payslips')->name('employee.payroll.')->group(function () {
        Route::get('/', [EmpPayrollController::class, 'index'])->name('index');
        Route::get('/{detail}', [EmpPayrollController::class, 'show'])->name('show');
    });

    // Overtime routes (karyawan)
    Route::post('/overtime/start', [EmpAttendanceController::class, 'startOvertime'])
        ->name('employee.overtime.start');
    Route::post('/overtime/end/{overtime}', [EmpAttendanceController::class, 'endOvertime'])
        ->name('employee.overtime.end');
    Route::get('/my-overtime-history', [EmpAttendanceController::class, 'overtimeHistory'])->name('employee.overtime.history');

    // ---------------- ADMIN & MANAJER ----------------
    Route::middleware(['role:super-admin|manager'])->prefix('admin')->name('admin.')->group(function () {
        // Schedule
        Route::get('/schedules', [ScheduleController::class, 'index'])->name('schedules.index');
        Route::post('/schedules/generate', [ScheduleController::class, 'generate'])->name('schedules.generate');
        Route::get('/schedules/{user}/edit', [ScheduleController::class, 'edit'])->name('schedules.edit');
        Route::put('/schedules/{user}/update', [ScheduleController::class, 'update'])->name('schedules.update');
        Route::get('/schedules/bulk', [ScheduleController::class, 'bulk'])->name('schedules.bulk');
        Route::post('/schedules/bulk', [ScheduleController::class, 'bulkUpdate'])->name('schedules.bulkUpdate');
        Route::get('/attendance-dashboard', [App\Http\Controllers\Admin\AttendanceDashboardController::class, 'index'])
    ->name('attendance.dashboard');

        // Attendance
        Route::get('/attendance', [AdminAttendanceController::class, 'index'])->name('attendance.index');
        Route::get('/attendance/export-pdf', [AdminAttendanceController::class, 'exportPdf'])->name('attendance.export-pdf');
        Route::get('/attendance/export-excel', [AdminAttendanceController::class, 'exportExcel'])->name('attendance.export-excel');

       
        // Employees – full access untuk super-admin & manager
        Route::get('admin/employees/{employee}', [App\Http\Controllers\Admin\EmployeeController::class, 'show'])
    ->name('admin.employees.show');
        Route::resource('employees', EmployeeController::class);
        

        // Settings (only super-admin)
        Route::middleware('role:super-admin')->group(function () {
            Route::get('/settings', [SettingController::class, 'index'])->name('settings.index');
            Route::post('/settings', [SettingController::class, 'update'])->name('settings.update');
        });

        // Payroll – aksi khusus super‑admin
        Route::middleware('role:super-admin')->group(function () {
            Route::post('/payroll/generate', [PayrollController::class, 'generate'])->name('payroll.generate');
            Route::delete('/payroll/{period}', [PayrollController::class, 'destroy'])->name('payroll.destroy');
            Route::post('/payroll/{period}/finalize', [PayrollController::class, 'finalize'])->name('payroll.finalize');
            Route::post('/payroll/{period}/employee/{employee}/generate', [PayrollController::class, 'generateSingle'])->name('payroll.generate-single');
            Route::post('/payroll/{period}/detail/{detail}/approve', [PayrollController::class, 'approveDetail'])->name('payroll.approve-detail');
            Route::post('/payroll/{period}/approve-all', [PayrollController::class, 'approveAll'])->name('payroll.approve-all');
            Route::post('/payroll/{period}/employee/{employee}/bonus/add', [PayrollController::class, 'addBonus'])->name('payroll.add-bonus');
            Route::delete('/payroll/{period}/employee/{employee}/bonus/{bonus}', [PayrollController::class, 'deleteBonus'])->name('payroll.delete-bonus');
            Route::get('/emergency-attendance', [AdminAttendanceController::class, 'emergencyForm'])->name('attendance.emergency-form');
            Route::post('/emergency-attendance', [AdminAttendanceController::class, 'emergencyStore'])->name('attendance.emergency-store');
        });

        // Overtime approvals – bisa diakses super-admin dan manager
        Route::get('/overtime-approvals', [PayrollController::class, 'overtimeApprovals'])
            ->name('overtime.approvals');

        // Approve / reject lembur – bisa diakses super-admin & manager
        Route::post('/overtime/{overtime}/approve', [PayrollController::class, 'approveOvertime'])
            ->name('overtime.approve');
        Route::post('/overtime/{overtime}/reject', [PayrollController::class, 'rejectOvertime'])
            ->name('overtime.reject');

        Route::get('/overtime-history', [PayrollController::class, 'overtimeHistoryAll'])->name('overtime.history');

        // Payroll – lihat saja (manager & super-admin)
        Route::get('/payroll', [PayrollController::class, 'index'])->name('payroll.index');
        Route::get('/payroll/{period}', [PayrollController::class, 'show'])->name('payroll.show');
        Route::get('/payroll/{period}/employee/{employee}', [PayrollController::class, 'employeeDetail'])->name('payroll.employee-detail');
        Route::get('/payroll/{period}/employee/{employee}/pdf', [PayrollController::class, 'exportPdf'])->name('payroll.export-pdf');
        Route::get('/payroll/{period}/employee/{employee}/excel', [PayrollController::class, 'exportExcel'])->name('payroll.export-excel');
    });

    // Manager Team Monitoring
    Route::middleware('role:manager')->prefix('manager')->name('manager.')->group(function () {
        Route::get('/team', [TeamController::class, 'index'])->name('team.index');
        Route::get('/team/{employee}', [TeamController::class, 'show'])->name('team.show');
    });
});


require __DIR__.'/auth.php';