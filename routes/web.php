<?php

use App\Http\Controllers\AccountRequestController;
use App\Http\Controllers\AdmissionController;
use App\Http\Controllers\ContactInquiryController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\QuickInquiryController;
use App\Http\Controllers\StudentAuthController;
use App\Http\Controllers\StudentPasswordResetController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PageController::class, 'home'])->name('home');

Route::get('/about', [PageController::class, 'about'])->name('about');

Route::get('/academics', [PageController::class, 'academics'])->name('academics');

Route::get('/contact', [PageController::class, 'contact'])->name('contact');

Route::get('/admission', [PageController::class, 'admission'])->name('admission');

// Form submissions
Route::post('/admission/store', [AdmissionController::class, 'store'])->name('admission.store');

Route::post('/quickInquiry/store', [QuickInquiryController::class, 'store'])->name('quickInquiry.store');

Route::post('/accountreq/store', [AccountRequestController::class, 'store'])->name('accountreq.store');

Route::post('/contactInquiry/store', [ContactInquiryController::class, 'store'])->name('contactInquiry.store');

// Content routes
Route::get('/notices/{id}', [PageController::class, 'noticeshow'])->name('notices.show');
Route::get('/blog-updates', [PageController::class, 'blog'])->name('blog.updates');
Route::get('/blogs/{id}', [PageController::class, 'blogshow'])->name('blog.show');
Route::get('/category/{slug}', [PageController::class, 'categoryshow'])->name('category.show');

// ---------------- Student Auth ----------------

// Login page (guest only — redirect if already logged in)
Route::get('/student/login', [PageController::class, 'login'])
    ->middleware('guest:student')
    ->name('student.login');

Route::post('/student/login', [StudentAuthController::class, 'login'])
    ->middleware('throttle:5,1')
    ->name('student.login.submit');

Route::post('/student/logout', [StudentAuthController::class, 'logout'])
    ->middleware('auth:student')
    ->name('student.logout');

    Route::get('/student/results/{result}/report-card', [PageController::class, 'reportCard'])->name('student.results.report-card');

// Account request form
Route::get('/student/request', [PageController::class, 'requestacc'])->name('student.request');

// ---------------- Password Reset (email channel) ----------------

Route::middleware('guest:student')->group(function () {
    // Request reset link form
    Route::get('/student/forgot-password', [StudentPasswordResetController::class, 'showRequestForm'])
        ->name('student.password.request');

    // Send reset link (email with token)
    Route::post('/student/forgot-password', [StudentPasswordResetController::class, 'sendResetLink'])
        ->middleware('throttle:3,1')
        ->name('student.password.email');

    // Reset form (uses token from email)
    Route::get('/student/reset-password/{token}', [StudentPasswordResetController::class, 'showResetForm'])
        ->name('student.password.reset');

    // Submit new password
    Route::post('/student/reset-password', [StudentPasswordResetController::class, 'reset'])
        ->name('student.password.update');
});

// ---------------- Dashboard (protected) ----------------
Route::post('/student/homework/{homework}/toggle', function (\App\Models\Homework $homework) {
    $student = auth('student')->user();


    \App\Models\HomeworkCompletion::updateOrCreate(
        ['homework_id' => $homework->id, 'student_id' => $student->id],
        ['completed_at' => now()],
    );

    return back();
})->middleware('auth:student')->name('student.homework.toggle');

Route::middleware('auth:student')->group(function () {
    Route::prefix('student')->name('student.')->group(function () {
        Route::get('/', [PageController::class, 'dashboard'])->name('dashboard');
        Route::get('/fees', [PageController::class, 'fees'])->name('fees');
        Route::get('/fees/{fee}/invoice', [PageController::class, 'invoice'])->name('fees.invoice');
        Route::get('/profile', [PageController::class, 'profile'])->name('profile');
        Route::get('/change-password', [PageController::class, 'changePassword'])->name('password.change');
        Route::post('/change-password', [StudentAuthController::class, 'updatePassword'])->name('password.update-profile');
    });
});
