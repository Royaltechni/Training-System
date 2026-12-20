<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\SuperAdminController;
use App\Http\Controllers\TrainerController;
use App\Http\Controllers\SchoolAdminController;
use App\Http\Controllers\TeacherController;
use App\Http\Controllers\InquiryController;

// Public Routes
Route::get('/', function () {
    try {
        $courses = \App\Models\Course::with('trainer')->take(6)->get();
    } catch (\Exception $e) {
        $courses = collect();
    }
    return view('landing', compact('courses'));
})->name('landing');

Route::get('/lang/{locale}', function ($locale) {
    if (in_array($locale, ['ar', 'en'])) {
        session(['locale' => $locale]);
    }
    return back();
})->name('lang.switch');

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Public Course inquiry submissions
Route::post('/course-inquiry', [InquiryController::class, 'store'])->name('inquiry.store');

// Public Certificate Verification
Route::get('/verify-certificate/{code}', [TeacherController::class, 'verifyCertificatePublic'])->name('certificate.verify');

// Authenticated Routes
Route::middleware(['auth'])->group(function () {

    // 1. Super Admin Dashboard & Management
    Route::middleware(['role:super_admin'])->prefix('admin')->group(function () {
        Route::get('/dashboard', [SuperAdminController::class, 'dashboard'])->name('admin.dashboard');
        
        // Schools CRUD
        Route::get('/schools', [SuperAdminController::class, 'schools'])->name('admin.schools');
        Route::post('/schools', [SuperAdminController::class, 'storeSchool'])->name('admin.schools.store');
        Route::get('/schools/{school}/edit', [SuperAdminController::class, 'editSchool'])->name('admin.schools.edit');
        Route::post('/schools/{school}', [SuperAdminController::class, 'updateSchool'])->name('admin.schools.update');
        Route::post('/schools/{school}/delete', [SuperAdminController::class, 'deleteSchool'])->name('admin.schools.delete');

        // Users CRUD
        Route::get('/users', [SuperAdminController::class, 'users'])->name('admin.users');
        Route::post('/users', [SuperAdminController::class, 'storeUser'])->name('admin.users.store');
        Route::get('/users/{user}/edit', [SuperAdminController::class, 'editUser'])->name('admin.users.edit');
        Route::post('/users/{user}', [SuperAdminController::class, 'updateUser'])->name('admin.users.update');
        Route::post('/users/{user}/delete', [SuperAdminController::class, 'deleteUser'])->name('admin.users.delete');

        // Course Assignment
        Route::get('/courses', [SuperAdminController::class, 'courses'])->name('admin.courses');
        Route::post('/courses/assign', [SuperAdminController::class, 'assignCourse'])->name('admin.courses.assign');
        Route::post('/courses/unassign', [SuperAdminController::class, 'unassignCourse'])->name('admin.courses.unassign');

        // Permissions Panel
        Route::get('/permissions', [SuperAdminController::class, 'permissions'])->name('admin.permissions');
        Route::post('/permissions/toggle', [SuperAdminController::class, 'togglePermission'])->name('admin.permissions.toggle');

        // Branding Settings
        Route::get('/branding', [SuperAdminController::class, 'brandingSettings'])->name('admin.branding');
        Route::post('/branding', [SuperAdminController::class, 'storeBrandingSettings'])->name('admin.branding.store');

        // Certificate Settings
        Route::get('/certificate-settings', [SuperAdminController::class, 'certificateSettings'])->name('admin.certificate-settings');
        Route::post('/certificate-settings', [SuperAdminController::class, 'storeCertificateSettings'])->name('admin.certificate-settings.store');

        // Course Inquiries
        Route::get('/inquiries', [SuperAdminController::class, 'inquiries'])->name('admin.inquiries');
        Route::post('/inquiries/{inquiry}/toggle-status', [SuperAdminController::class, 'toggleInquiryStatus'])->name('admin.inquiries.toggle-status');
        Route::post('/inquiries/{inquiry}/delete', [SuperAdminController::class, 'deleteInquiry'])->name('admin.inquiries.delete');
    });

    // 2. Trainer Dashboard & Content Creation
    Route::middleware(['role:trainer'])->prefix('trainer')->group(function () {
        Route::get('/dashboard', [TrainerController::class, 'dashboard'])->name('trainer.dashboard');
        
        // Course Management
        Route::post('/courses', [TrainerController::class, 'storeCourse'])->name('trainer.courses.store');
        Route::get('/courses/{course}/edit', [TrainerController::class, 'editCourse'])->name('trainer.courses.edit');
        Route::get('/videos/{video}/preview', [\App\Http\Controllers\BunnyVideoController::class, 'preview'])->name('trainer.videos.preview');
        Route::post('/courses/{course}', [TrainerController::class, 'updateCourse'])->name('trainer.courses.update');

        // Video Uploads (Guarded by dynamic permission upload_videos)
        Route::middleware(['permission:upload_videos'])->group(function() {
            Route::post('/courses/{course}/bunny-videos', [\App\Http\Controllers\BunnyVideoController::class, 'store'])->middleware('throttle:20,1')->name('trainer.bunny.store');
            Route::get('/bunny-videos/{video}/status', [\App\Http\Controllers\BunnyVideoController::class, 'status'])->middleware('throttle:60,1')->name('trainer.bunny.status');
            Route::post('/courses/{course}/videos', [TrainerController::class, 'storeVideo'])->name('trainer.videos.store');
            Route::post('/videos/{video}/delete', [TrainerController::class, 'deleteVideo'])->name('trainer.videos.delete');
        });

        // Quiz Builder (Guarded by dynamic permission create_quizzes)
        Route::middleware(['permission:create_quizzes'])->group(function() {
            Route::post('/courses/{course}/quiz', [TrainerController::class, 'storeQuiz'])->name('trainer.quizzes.store');
            Route::post('/quizzes/{quiz}/questions', [TrainerController::class, 'storeQuestion'])->name('trainer.questions.store');
            Route::post('/questions/{question}/delete', [TrainerController::class, 'deleteQuestion'])->name('trainer.questions.delete');
        });
    });

    // 3. School Admin Dashboard & Reports
    Route::middleware(['role:school_admin'])->prefix('school')->group(function () {
        Route::get('/dashboard', [SchoolAdminController::class, 'dashboard'])->name('school.dashboard');
        
        // View Teacher and Progress (Guarded by dynamic permission view_teachers)
        Route::middleware(['permission:view_teachers'])->group(function() {
            Route::get('/teachers/{teacher}', [SchoolAdminController::class, 'teacherDetails'])->name('school.teachers.show');
            Route::post('/teachers/{teacher}/assign-courses', [SchoolAdminController::class, 'assignCourses'])->name('school.teachers.assign-courses');
        });
    });

    // 4. Teacher Dashboard & Quiz
    Route::middleware(['role:teacher'])->prefix('teacher')->group(function () {
        Route::get('/payment-simulation', [\App\Http\Controllers\PaymentSimulationController::class, 'index'])->name('teacher.payment-simulation');
        Route::post('/payment-simulation/courses/{course}', [\App\Http\Controllers\PaymentSimulationController::class, 'start'])->name('teacher.payment-simulation.start');
        Route::get('/payment-simulation/{reference}', [\App\Http\Controllers\PaymentSimulationController::class, 'checkout'])->name('teacher.payment-simulation.checkout');
        Route::post('/payment-simulation/{reference}', [\App\Http\Controllers\PaymentSimulationController::class, 'complete'])->name('teacher.payment-simulation.complete');
        Route::get('/dashboard', [TeacherController::class, 'dashboard'])->name('teacher.dashboard');
        
        // Watch Course & Videos (Guarded by dynamic permission watch_videos)
        Route::middleware(['permission:watch_videos'])->group(function() {
            Route::get('/courses/{course}', [TeacherController::class, 'showCourse'])->name('teacher.course');
            Route::post('/courses/{course}/videos/{video}/complete', [TeacherController::class, 'completeVideo'])->name('teacher.video.complete');
        });

        // Take Quiz (Guarded by dynamic permission take_quizzes)
        Route::middleware(['permission:take_quizzes'])->group(function() {
            Route::get('/courses/{course}/quiz', [TeacherController::class, 'showQuiz'])->name('teacher.quiz');
            Route::post('/courses/{course}/quiz', [TeacherController::class, 'submitQuiz'])->name('teacher.quiz.submit');
        });

        // View Certificate (Guarded by dynamic permission view_certificates)
        Route::middleware(['permission:view_certificates'])->group(function() {
            Route::get('/certificates/{certificate}', [TeacherController::class, 'viewCertificate'])->name('teacher.certificate');
        });
    });

});
