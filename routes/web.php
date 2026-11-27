<?php

use App\Http\Controllers\AppSchoolController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\SiteController;
use Illuminate\Support\Facades\Route;

// ─── Public site (navbar + footer) ───────────────────────────
Route::get('/', [SiteController::class, 'home'])->name('home');
Route::get('/cursos', [SiteController::class, 'courses'])->name('courses');
Route::get('/sobre', [SiteController::class, 'about'])->name('about');
Route::get('/contato', [SiteController::class, 'contact'])->name('contact');

// ─── Auth (guest only, blank layout) ─────────────────────────
Route::middleware('guest.mock')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.submit');
    Route::get('/registro', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/registro', [AuthController::class, 'register'])->name('register.submit');
    Route::get('/esqueci-senha', [AuthController::class, 'showForgotPassword'])->name('password.request');
});

Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// ─── Office app (auth-gated, sidebar + topbar) ───────────────
Route::middleware('auth.mock')->group(function () {
    Route::get('/app', [AppSchoolController::class, 'dashboard'])->name('dashboard');
    Route::get('/app/alunos', [AppSchoolController::class, 'students'])->name('app.students');
    Route::get('/app/turmas', [AppSchoolController::class, 'classes'])->name('app.classes');
    Route::get('/app/notas', [AppSchoolController::class, 'grades'])->name('app.grades');
    Route::get('/app/frequencia', [AppSchoolController::class, 'attendance'])->name('app.attendance');
    Route::get('/app/professores', [AppSchoolController::class, 'teachers'])->name('app.teachers');
    Route::get('/app/financeiro', [AppSchoolController::class, 'finance'])->name('app.finance');
    Route::get('/app/configuracoes', [AppSchoolController::class, 'settings'])->name('app.settings');
});

// ─── Fallback 404 ────────────────────────────────────────────
Route::fallback(fn () => response()->view('pages.not-found', ['pageTitle' => '404'], 404));
