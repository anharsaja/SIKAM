<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\MapenalinkController;
use App\Http\Controllers\RegisterFController;
use App\Http\Controllers\RegisterHController;
use App\Http\Controllers\AccountController;
use App\Http\Controllers\UserManagementController;

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.store');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.store');
});

Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

Route::middleware('auth')->group(function () {
    Route::get('/', function () {
        return auth()->user()->isAdmin()
            ? redirect()->route('dashboard')
            : redirect()->route('register-f.history');
    });

    Route::get('/dashboard', [DashboardController::class, 'index'])->middleware('admin')->name('dashboard');

    Route::get('/mapenalink', [MapenalinkController::class, 'index'])->name('mapenalink.index');
    Route::get('/mapenalink/history', [MapenalinkController::class, 'history'])->name('mapenalink.history');
    Route::delete('/mapenalink/history/{id}', [MapenalinkController::class, 'destroyHistory'])->name('mapenalink.history.destroy');
    Route::get('/mapenalink/create', [MapenalinkController::class, 'create'])->name('mapenalink.create');
    Route::post('/mapenalink', [MapenalinkController::class, 'store'])->name('mapenalink.store');
    Route::get('/mapenalink/{id}/edit', [MapenalinkController::class, 'edit'])->name('mapenalink.edit');
    Route::put('/mapenalink/{id}', [MapenalinkController::class, 'update'])->name('mapenalink.update');
    Route::delete('/mapenalink/{id}', [MapenalinkController::class, 'destroy'])->name('mapenalink.destroy');

    Route::get('/register-f', [RegisterFController::class, 'index'])->name('register-f.index');
    Route::get('/register-f/history', [RegisterFController::class, 'history'])->name('register-f.history');
    Route::get('/register-f/history/{id}', [RegisterFController::class, 'showHistory'])->name('register-f.history.show');
    Route::delete('/register-f/history/{id}', [RegisterFController::class, 'destroyHistory'])->name('register-f.history.destroy');
    Route::get('/register-f/create', [RegisterFController::class, 'create'])->name('register-f.create');
    Route::post('/register-f', [RegisterFController::class, 'store'])->name('register-f.store');
    Route::get('/register-f/{id}/edit', [RegisterFController::class, 'edit'])->name('register-f.edit');
    Route::put('/register-f/{id}', [RegisterFController::class, 'update'])->name('register-f.update');
    Route::delete('/register-f/{id}', [RegisterFController::class, 'destroy'])->name('register-f.destroy');
    Route::get('/register-f/{id}', [RegisterFController::class, 'show'])->name('register-f.show');

    Route::prefix('register-h')->name('register-h.')->controller(RegisterHController::class)->group(function () {
        Route::get('/', 'index')->name('index');
        Route::get('/history', 'history')->name('history');
        Route::get('/history/{id}', 'showHistory')->name('history.show');
        Route::delete('/history/{id}', 'destroyHistory')->name('history.destroy');
        Route::get('/create', 'create')->name('create');
        Route::post('/', 'store')->name('store');
        Route::get('/{id}/edit', 'edit')->name('edit');
        Route::put('/{id}', 'update')->name('update');
        Route::delete('/{id}', 'destroy')->name('destroy');
        Route::get('/{id}', 'show')->name('show');
    });

    Route::get('/settings/account', [AccountController::class, 'edit'])->name('settings.account');
    Route::put('/settings/account', [AccountController::class, 'update'])->name('settings.account.update');

    Route::prefix('admin')->middleware('admin')->group(function () {
        Route::get('/users', [UserManagementController::class, 'index'])->name('users.index');
        Route::post('/users', [UserManagementController::class, 'store'])->name('users.store');
        Route::put('/users/{id}', [UserManagementController::class, 'update'])->name('users.update');
        Route::delete('/users/{id}', [UserManagementController::class, 'destroy'])->name('users.destroy');
    });
});
