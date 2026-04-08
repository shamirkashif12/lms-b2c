<?php

use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\CategoryManagementController;
use App\Http\Controllers\Admin\UserManagementController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\Manager\CourseController as ManagerCourseController;
use App\Http\Controllers\Manager\LectureController as ManagerLectureController;
use App\Http\Controllers\Manager\ManagerDashboardController;
use App\Http\Controllers\Manager\QuizController as ManagerQuizController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Student\CourseController;
use App\Http\Controllers\Student\EnrollmentController;
use App\Http\Controllers\Student\LearningController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');

Route::get('/courses', [CourseController::class, 'index'])->name('courses.index');
Route::get('/courses/{course}', [CourseController::class, 'show'])->name('courses.show');

Route::get('/dashboard', DashboardController::class)->middleware(['auth'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::post('/courses/{course}/enroll', [EnrollmentController::class, 'store'])->name('courses.enroll');
    Route::get('/checkout/{course}', [CheckoutController::class, 'show'])->name('checkout.show');
    Route::post('/checkout/{course}/success', [CheckoutController::class, 'success'])->name('checkout.success');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::middleware(['auth', 'role:super_admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminController::class, 'index'])->name('dashboard');
    Route::get('/users', [UserManagementController::class, 'index'])->name('users.index');
    Route::post('/users', [UserManagementController::class, 'store'])->name('users.store');
    Route::delete('/users/{user}', [UserManagementController::class, 'destroy'])->name('users.destroy');
    Route::get('/categories', [CategoryManagementController::class, 'index'])->name('categories.index');
    Route::post('/categories', [CategoryManagementController::class, 'store'])->name('categories.store');
    Route::delete('/categories/{category}', [CategoryManagementController::class, 'destroy'])->name('categories.destroy');
});

Route::middleware(['auth', 'role:manager'])->prefix('manager')->name('manager.')->group(function () {
    Route::get('/dashboard', ManagerDashboardController::class)->name('dashboard');

    Route::resource('courses', ManagerCourseController::class)->except(['show']);

    Route::get('/courses/{course}/lectures', [ManagerLectureController::class, 'index'])->name('lectures.index');
    Route::get('/courses/{course}/lectures/create', [ManagerLectureController::class, 'create'])->name('lectures.create');
    Route::post('/courses/{course}/lectures', [ManagerLectureController::class, 'store'])->name('lectures.store');
    Route::get('/courses/{course}/lectures/{lecture}/edit', [ManagerLectureController::class, 'edit'])->name('lectures.edit');
    Route::put('/courses/{course}/lectures/{lecture}', [ManagerLectureController::class, 'update'])->name('lectures.update');
    Route::delete('/courses/{course}/lectures/{lecture}', [ManagerLectureController::class, 'destroy'])->name('lectures.destroy');

    Route::get('/lectures/{lecture}/quiz', [ManagerQuizController::class, 'index'])->name('quiz.index');
    Route::post('/lectures/{lecture}/quiz', [ManagerQuizController::class, 'store'])->name('quiz.store');
    Route::post('/lectures/{lecture}/quiz/auto-generate', [ManagerQuizController::class, 'autoGenerate'])->name('quiz.auto-generate');
    Route::delete('/quiz/questions/{question}', [ManagerQuizController::class, 'destroy'])->name('quiz.destroy');
});

Route::middleware(['auth', 'role:student'])->prefix('student')->name('student.')->group(function () {
    Route::get('/dashboard', [LearningController::class, 'dashboard'])->name('dashboard');
    Route::get('/learn/{course}', [LearningController::class, 'course'])->name('learn.course');
    Route::get('/learn/{course}/lecture/{lecture}', [LearningController::class, 'lecture'])->name('learn.lecture');
    Route::post('/learn/{course}/lecture/{lecture}/submit', [LearningController::class, 'submitQuiz'])->name('learn.submit');
});

require __DIR__.'/auth.php';
