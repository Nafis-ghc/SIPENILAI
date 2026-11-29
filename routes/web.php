<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\{
    AuthController,
    DashboardController,
    StudentController,
    TeacherController,
    SubjectController,
    AssessmentController,
    GradebookController,
    AttitudeController,
    WeightController,
    ReportController,
    MonitoringController,
    PortalController,
    PeriodLockController,
    AuditCenterController
};

Route::get('/', fn() => redirect()->route('login'));

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::middleware('auth')->group(function () {
    // Yayasan, Kepala Sekolah, and Guru dashboard & academic features
    Route::middleware('role:yayasan,kepala,guru')->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

        Route::resource('students', StudentController::class)->except(['show']);
        Route::get('teachers', [TeacherController::class, 'index'])->name('teachers.index');
        Route::post('teachers', [TeacherController::class, 'store'])->name('teachers.store');
        Route::get('subjects', [SubjectController::class, 'index'])->name('subjects.index');
        Route::post('subjects', [SubjectController::class, 'store'])->name('subjects.store');

        Route::resource('assessments', AssessmentController::class)->only(['index', 'create', 'store', 'edit', 'destroy']);
        Route::post('assessments/{assessment}/scores', [AssessmentController::class, 'updateScores'])->name('assessments.scores');
        Route::post('assessments/{assessment}/submit',  [AssessmentController::class, 'submit'])->name('assessments.submit');
        Route::post('assessments/{assessment}/approve', [AssessmentController::class, 'approve'])->name('assessments.approve');
        Route::post('assessments/{assessment}/lock',    [AssessmentController::class, 'lock'])->name('assessments.lock');
        Route::post('assessments/{assessment}/reopen',  [AssessmentController::class, 'reopen'])->name('assessments.reopen');

        Route::get('gradebook', [GradebookController::class, 'index'])->name('gradebook');
        Route::get('attitudes', [AttitudeController::class, 'index'])->name('attitudes.index');
        Route::post('attitudes', [AttitudeController::class, 'store'])->name('attitudes.store');
        Route::get('weights', [WeightController::class, 'index'])->name('weights.index');
        Route::post('weights', [WeightController::class, 'store'])->name('weights.store');
        Route::get('reports', [ReportController::class, 'index'])->name('reports.index');
        Route::get('reports/csv', [ReportController::class, 'csv'])->name('reports.csv');
        Route::get('reports/{student}', [ReportController::class, 'show'])->name('reports.show');
        Route::post('reports/{student}/finalize', [ReportController::class, 'finalize'])->name('reports.finalize');

        // Period locks & audit log (kepala + yayasan, but accessible to guru read-only via controller guard)
        Route::get('period-locks', [PeriodLockController::class, 'index'])->name('period_locks.index');
        Route::post('period-locks', [PeriodLockController::class, 'store'])->name('period_locks.store');
        Route::delete('period-locks/{periodLock}', [PeriodLockController::class, 'destroy'])->name('period_locks.destroy');
        Route::get('audit-data', [AuditCenterController::class, 'index'])->name('audit.index');
    });

    // Yayasan-only monitoring
    Route::middleware('role:yayasan')->group(function () {
        Route::get('/monitoring', [MonitoringController::class, 'index'])->name('monitoring');
    });

    // Siswa portal
    Route::middleware('role:siswa')->group(function () {
        Route::get('/siswa', [PortalController::class, 'student'])->name('student.portal');
    });

    // Wali Siswa portal
    Route::middleware('role:wali')->group(function () {
        Route::get('/wali', [PortalController::class, 'parent'])->name('parent.portal');
    });
});
