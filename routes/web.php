<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

/*
|--------------------------------------------------------------------------
| Middleware Import
|--------------------------------------------------------------------------
*/
use App\Http\Middleware\NoCache;

/*
|--------------------------------------------------------------------------
| User Controllers
|--------------------------------------------------------------------------
*/
use App\Http\Controllers\AssessmentController;
use App\Http\Controllers\Auth\GoogleController;
use App\Http\Controllers\ResumeController;
use App\Http\Controllers\EligibilityController;
use App\Http\Controllers\TestController;
use App\Http\Controllers\ResultController;
use App\Http\Controllers\DashboardController; // User Dashboard

/*
|--------------------------------------------------------------------------
| Admin Controllers
|--------------------------------------------------------------------------
*/
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\ExamController;
use App\Http\Controllers\Admin\ResumeController as AdminResumeController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController; // Admin Dashboard
use App\Http\Controllers\Admin\SettingsController;
use App\Http\Controllers\Admin\NotificationController;

/*
|--------------------------------------------------------------------------
| Public Routes
|--------------------------------------------------------------------------
*/
Route::get('/', function () {
    return view('welcome');
});

Route::get('/login', [AssessmentController::class, 'login'])->name('login');
Route::get('/register', [AssessmentController::class, 'reg'])->name('register');

/*
|--------------------------------------------------------------------------
| Google OAuth Routes
|--------------------------------------------------------------------------
*/
Route::get('/auth/google', [GoogleController::class, 'redirect'])->name('auth.google');
Route::get('/auth/google/callback', [GoogleController::class, 'callback']);

/*
|--------------------------------------------------------------------------
| Authenticated Routes (User)
|--------------------------------------------------------------------------
| Apply NoCache middleware to prevent browser caching
*/
Route::middleware(['auth', NoCache::class])->group(function () {

    // User Dashboard
    Route::get('/user/dashboard', [DashboardController::class, 'index'])->name('user.page');

    // Resume Upload
    Route::get('/resume/upload', function () {
        return view('resume');
    })->name('resume.form');
    Route::post('/resume/upload', [ResumeController::class, 'upload'])->name('resume.upload');

    // Eligibility Check
    Route::get('/resume/{id}/eligibility', [EligibilityController::class, 'check'])->name('resume.eligibility');

    // Assessment/Test Routes
    Route::get('/exam/start', [TestController::class, 'start'])->name('test.start');
    Route::post('/exam/submit', [TestController::class, 'submit'])->name('test.submit');

    // Instructions Page
    Route::get('/instructions', [AssessmentController::class, 'instructions'])->name('instructions');

    // Result Summary
    Route::get('/summary/{resultId}', [ResultController::class, 'show'])->name('summary');
    Route::get('/result-summary/{resultId}/download', [ResultController::class, 'downloadPdf'])->name('result.download');
});

/*
|--------------------------------------------------------------------------
| Admin Routes
|--------------------------------------------------------------------------
| Apply NoCache middleware to prevent browser caching
*/
Route::prefix('admin')->middleware(['auth', 'admin', NoCache::class])->group(function () {

    // Admin Dashboard
    Route::get('/', [AdminDashboardController::class, 'index'])->name('admin.dashboard');

    // Users Management (CRUD)
    Route::resource('users', UserController::class);
    Route::get('users/{id}/reset-password', [UserController::class, 'resetPassword'])->name('users.reset-password');

    // Exams / Assessments (CRUD)
    Route::resource('exams', ExamController::class);

    // Resume Management (view, show, delete only)
    Route::resource('resumes', AdminResumeController::class)->only(['index', 'show', 'destroy']);
    Route::get('resumes/{id}/pdf', [AdminResumeController::class, 'downloadPdf'])->name('resumes.pdf');

    // Settings
    Route::get('settings', [SettingsController::class, 'index'])->name('admin.settings');
    Route::post('settings', [SettingsController::class, 'update'])->name('admin.settings.update');

    // Notifications
    Route::get('notifications', [NotificationController::class, 'index'])->name('admin.notifications');
    Route::post('notifications/send', [NotificationController::class, 'send'])->name('admin.notifications.send');
});

/*
|--------------------------------------------------------------------------
| Logout
|--------------------------------------------------------------------------
*/
Route::post('/logout', function () {
    Auth::logout();
    request()->session()->invalidate();
    request()->session()->regenerateToken();

    return redirect('/login');
})->name('logout');
