<?php

use App\Http\Controllers\CourseController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\EnrollmentController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ParticipantController;
use App\Http\Controllers\RegistrationController;
use App\Http\Controllers\StaffController;
use App\Models\Course;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| PUBLIK (tanpa login)
|--------------------------------------------------------------------------
*/
Route::get('/', [HomeController::class, 'index'])->name('home');

// Pendaftaran Visitor ke Course (UAS Project 15 - bagian 2)
Route::get('/pendaftaran', [RegistrationController::class, 'create'])->name('registration.create');
Route::post('/pendaftaran', [RegistrationController::class, 'store'])
    ->middleware('throttle:10,1')
    ->name('registration.store');

Route::get('/availability/{course}', function (Course $course) {
    return response()->json([
        'id' => $course->id,
        'code' => $course->code,
        'name' => $course->name,
        'quota' => $course->quota,
        'status' => $course->status,
    ]);
})->name('courses.availability');

/*
|--------------------------------------------------------------------------
| STAFF: Admin dan Operator (UAS Project 15 - bagian 1)
|--------------------------------------------------------------------------
| Dapat: dashboard, lihat/tambah/edit Course & Participant, tambah Enrollment.
*/
Route::middleware(['auth', 'role:admin,operator'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::resource('courses', CourseController::class)->except(['destroy']);
    Route::resource('participants', ParticipantController::class)->except(['show', 'destroy']);

    Route::resource('enrollments', EnrollmentController::class)
        ->only(['index', 'create', 'store']);
});

/*
|--------------------------------------------------------------------------
| KHUSUS ADMIN
|--------------------------------------------------------------------------
| Delete Course & Participant, serta kelola akun Admin / Operator.
| Operator yang membuka URL ini mendapat 403.
*/
Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::delete('courses/{course}', [CourseController::class, 'destroy'])->name('courses.destroy');
    Route::delete('participants/{participant}', [ParticipantController::class, 'destroy'])->name('participants.destroy');

    Route::resource('staff', StaffController::class)
        ->except(['show'])
        ->parameters(['staff' => 'user']);
});
