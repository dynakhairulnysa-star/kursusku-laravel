<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\EnrollmentController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuditLogController;
use App\Http\Controllers\ExportController; // Dipindah ke atas agar rapi

// ==========================================
// RUTE PUBLIK
// ==========================================
Route::get('/', [HomeController::class, 'index'])->name('home');

Route::get('/courses/{course}/availability', function (int $course) {
    $availability = [
        1 => ['course' => 'Web Dasar', 'remaining' => 12],
        2 => ['course' => 'PHP Dasar', 'remaining' => 8],
        3 => ['course' => 'Laravel Dasar', 'remaining' => 4],
    ];
    abort_unless(isset($availability[$course]), 404);
    return response()->json($availability[$course]);
})->name('courses.availability');

Route::resource('courses', CourseController::class);
Route::resource('enrollments', EnrollmentController::class)->only(['index', 'create', 'store']);

// ==========================================
// RUTE AUTENTIKASI
// ==========================================
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
Route::get('/dashboard', [AuthController::class, 'dashboard'])->middleware('auth')->name('dashboard');

// ==========================================
// RUTE PROFIL
// ==========================================
Route::get('/profile', function () {
    return view('auth.profile'); 
})->middleware('auth')->name('profile');

Route::post('/profile/update-password', [AuthController::class, 'updatePassword'])->name('profile.updatePassword')->middleware('auth');

// ==========================================
// RUTE PENDAFTARAN PUBLIK (VISITOR)
// ==========================================
Route::get('/daftar-publik', [EnrollmentController::class, 'publicCreate'])->name('public.register');
Route::post('/daftar-publik', [EnrollmentController::class, 'publicStore'])->name('public.store');

// ==========================================
// RUTE ADMIN / OPERATOR (DATA PESERTA & PENDAFTARAN)
// ==========================================
Route::get('/admin/peserta', [AdminController::class, 'dataPeserta'])->name('admin.peserta');
Route::get('/admin/pendaftaran', [AdminController::class, 'dataPendaftaran'])->name('admin.pendaftaran');

// TAMBAHAN: Rute Edit & Update Peserta (Untuk Pengujian 2)
Route::get('/admin/peserta/{participant}/edit', [AdminController::class, 'editPeserta'])->name('admin.peserta.edit');
Route::put('/admin/peserta/{participant}', [AdminController::class, 'updatePeserta'])->name('admin.peserta.update');

// ==========================================
// RUTE AUDIT LOG (UAS P16)
// ==========================================
Route::get('/audit-logs', [AuditLogController::class, 'index'])->middleware('auth')->name('audit-logs.index');

// ==========================================
// RUTE EXPORT CSV & PDF
// ==========================================
Route::get('/export/enrollment/csv', [ExportController::class, 'exportCsv'])->name('export.enrollment.csv')->middleware('auth');
Route::get('/export/enrollment/pdf', [ExportController::class, 'exportPdf'])->name('export.enrollment.pdf')->middleware('auth');
Route::get('/export/course/csv', [ExportController::class, 'exportCourseCsv'])->name('export.course.csv')->middleware('auth');
Route::get('/export/course/pdf', [ExportController::class, 'exportCoursePdf'])->name('export.course.pdf')->middleware('auth');