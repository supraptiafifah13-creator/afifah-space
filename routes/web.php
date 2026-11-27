<?php

use App\Http\Controllers\Admin\ActivityController;
use App\Http\Controllers\Admin\AchievementController;
use App\Http\Controllers\Admin\AnalyticsController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Admin\CompetencyController;
use App\Http\Controllers\Admin\ExperienceController;
use App\Http\Controllers\Admin\PortfolioAdminController;
use App\Http\Controllers\Admin\PortfolioProfileController;
use App\Http\Controllers\Admin\ProjectController;
use App\Http\Controllers\PortfolioController;
use Illuminate\Support\Facades\Route;

// Halaman utama portfolio
Route::get('/', [PortfolioController::class, 'index'])->name('portfolio.home');

// Auth Admin (tanpa register)
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.attempt');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

// Halaman Admin
Route::middleware('auth')->prefix('admin')->name('admin.')->group(function () {

    // Dashboard Admin
    Route::get('/', [PortfolioAdminController::class, 'index'])->name('dashboard');
    Route::get('/analytics', [AnalyticsController::class, 'index'])->name('analytics.index');

    // 1. Portfolio Profile (CRUD via Modal)
    Route::get('/profile', [PortfolioProfileController::class, 'index'])->name('profile.index');
    Route::post('/profile', [PortfolioProfileController::class, 'store'])->name('profile.store');
    Route::put('/profile/{profile}', [PortfolioProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile/{profile}', [PortfolioProfileController::class, 'destroy'])->name('profile.destroy');

    // 2. Experience
    Route::get('/experiences', [ExperienceController::class, 'index'])->name('experiences.index');
    Route::post('/experiences', [ExperienceController::class, 'store'])->name('experiences.store');
    Route::put('/experiences/{experience}', [ExperienceController::class, 'update'])->name('experiences.update');
    Route::delete('/experiences/{experience}', [ExperienceController::class, 'destroy'])->name('experiences.destroy');
    
    // 3. Project Experience
    Route::get('/projects', [ProjectController::class, 'index'])->name('projects.index');
    Route::post('/projects', [ProjectController::class, 'store'])->name('projects.store');
    Route::put('/projects/{project}', [ProjectController::class, 'update'])->name('projects.update');
    Route::delete('/projects/{project}', [ProjectController::class, 'destroy'])->name('projects.destroy');
    
    // 4. Competencies
    Route::get('/competencies', [CompetencyController::class, 'index'])->name('competencies.index');
    Route::post('/competencies', [CompetencyController::class, 'store'])->name('competencies.store');
    Route::put('/competencies/{competency}', [CompetencyController::class, 'update'])->name('competencies.update');
    Route::delete('/competencies/{competency}', [CompetencyController::class, 'destroy'])->name('competencies.destroy');
    
    // 5. Achievements & Certifications
    Route::get('/achievements', [AchievementController::class, 'index'])->name('achievements.index');
    Route::post('/achievements', [AchievementController::class, 'store'])->name('achievements.store');
    Route::put('/achievements/{achievement}', [AchievementController::class, 'update'])->name('achievements.update');
    Route::delete('/achievements/{achievement}', [AchievementController::class, 'destroy'])->name('achievements.destroy');

    // 6. Activities / Kegiatan (CRUD via Modal)
    Route::get('/activities', [ActivityController::class, 'index'])->name('activities.index');
    Route::post('/activities', [ActivityController::class, 'store'])->name('activities.store');
    Route::put('/activities/{activity}', [ActivityController::class, 'update'])->name('activities.update');
    Route::delete('/activities/{activity}', [ActivityController::class, 'destroy'])->name('activities.destroy');
    });