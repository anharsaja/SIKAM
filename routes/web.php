<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\MapenalinkController;
use App\Http\Controllers\RegisterFController;
use App\Http\Controllers\RegisterHController;
use App\Http\Controllers\AuthController;


/*
|--------------------------------------------------------------------------
| AUTHENTICATION & REGISTRATION
|--------------------------------------------------------------------------
*/

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.store');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.store');
});

Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');


/*
|--------------------------------------------------------------------------
| DASHBOARD
|--------------------------------------------------------------------------
*/


Route::get(
    '/',
    function () {
        if (! auth()->check()) {
            return redirect()->route('login');
        }

        return auth()->user()->isAdmin()
            ? redirect()->route('dashboard')
            : redirect()->route('register-f.history');
    }
);


Route::get(
    '/dashboard',
    [DashboardController::class, 'index']
)
->name('dashboard');



/*
|--------------------------------------------------------------------------
| MAPENALINK
|--------------------------------------------------------------------------
*/


/*
|--------------------------------------------------------------------------
| INDEX MAPENALINK
|--------------------------------------------------------------------------
*/

Route::get(
    '/mapenalink',
    [MapenalinkController::class, 'index']
)
->name('mapenalink.index');



/*
|--------------------------------------------------------------------------
| HISTORY MAPENALINK
|--------------------------------------------------------------------------
*/

Route::get(
    '/mapenalink/history',
    [MapenalinkController::class, 'history']
)
->name('mapenalink.history');



/*
|--------------------------------------------------------------------------
| HAPUS HISTORY MAPENALINK
|--------------------------------------------------------------------------
*/

Route::delete(
    '/mapenalink/history/{id}',
    [MapenalinkController::class, 'destroyHistory']
)
->name('mapenalink.history.destroy');



/*
|--------------------------------------------------------------------------
| CREATE MAPENALINK
|--------------------------------------------------------------------------
*/

Route::get(
    '/mapenalink/create',
    [MapenalinkController::class, 'create']
)
->name('mapenalink.create');



/*
|--------------------------------------------------------------------------
| STORE MAPENALINK
|--------------------------------------------------------------------------
*/

Route::post(
    '/mapenalink',
    [MapenalinkController::class, 'store']
)
->name('mapenalink.store');



/*
|--------------------------------------------------------------------------
| EDIT MAPENALINK
|--------------------------------------------------------------------------
*/

Route::get(
    '/mapenalink/{id}/edit',
    [MapenalinkController::class, 'edit']
)
->name('mapenalink.edit');



/*
|--------------------------------------------------------------------------
| UPDATE MAPENALINK
|--------------------------------------------------------------------------
*/

Route::put(
    '/mapenalink/{id}',
    [MapenalinkController::class, 'update']
)
->name('mapenalink.update');



/*
|--------------------------------------------------------------------------
| DELETE MAPENALINK
|--------------------------------------------------------------------------
*/

Route::delete(
    '/mapenalink/{id}',
    [MapenalinkController::class, 'destroy']
)
->name('mapenalink.destroy');



/*
|--------------------------------------------------------------------------
| REGISTER F
|--------------------------------------------------------------------------
*/


/*
|--------------------------------------------------------------------------
| INDEX REGISTER F
|--------------------------------------------------------------------------
*/

Route::get(
    '/register-f',
    [RegisterFController::class, 'index']
)
->name('register-f.index');



/*
|--------------------------------------------------------------------------
| HISTORY REGISTER F
|--------------------------------------------------------------------------
|
| Route history HARUS diletakkan sebelum:
|
| /register-f/{id}
|
| supaya "history" tidak dianggap sebagai ID.
|
|--------------------------------------------------------------------------
*/

Route::get(
    '/register-f/history',
    [RegisterFController::class, 'history']
)
->name('register-f.history');



/*
|--------------------------------------------------------------------------
| DETAIL HISTORY REGISTER F
|--------------------------------------------------------------------------
*/

Route::get(
    '/register-f/history/{id}',
    [RegisterFController::class, 'showHistory']
)
->name('register-f.history.show');



/*
|--------------------------------------------------------------------------
| HAPUS HISTORY REGISTER F
|--------------------------------------------------------------------------
*/

Route::delete(
    '/register-f/history/{id}',
    [RegisterFController::class, 'destroyHistory']
)
->name('register-f.history.destroy');



/*
|--------------------------------------------------------------------------
| CREATE REGISTER F
|--------------------------------------------------------------------------
*/

Route::get(
    '/register-f/create',
    [RegisterFController::class, 'create']
)
->name('register-f.create');



/*
|--------------------------------------------------------------------------
| STORE REGISTER F
|--------------------------------------------------------------------------
*/

Route::post(
    '/register-f',
    [RegisterFController::class, 'store']
)
->name('register-f.store');



/*
|--------------------------------------------------------------------------
| EDIT REGISTER F
|--------------------------------------------------------------------------
*/

Route::get(
    '/register-f/{id}/edit',
    [RegisterFController::class, 'edit']
)
->name('register-f.edit');



/*
|--------------------------------------------------------------------------
| UPDATE REGISTER F
|--------------------------------------------------------------------------
*/

Route::put(
    '/register-f/{id}',
    [RegisterFController::class, 'update']
)
->name('register-f.update');



/*
|--------------------------------------------------------------------------
| DELETE REGISTER F
|--------------------------------------------------------------------------
*/

Route::delete(
    '/register-f/{id}',
    [RegisterFController::class, 'destroy']
)
->name('register-f.destroy');



/*
|--------------------------------------------------------------------------
| DETAIL REGISTER F
|--------------------------------------------------------------------------
|
| Route ini PALING BAWAH karena menggunakan {id} dinamis.
|
|--------------------------------------------------------------------------
*/

Route::get(
    '/register-f/{id}',
    [RegisterFController::class, 'show']
)
->name('register-f.show');


/*
|--------------------------------------------------------------------------
| REGISTER H (PELANGGARAN RINGAN / SEDANG)
|--------------------------------------------------------------------------
*/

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


/*
|--------------------------------------------------------------------------
| AUTHENTICATED APPLICATION
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->group(function () {


Route::get(
    '/',
    function () {
        if (! auth()->check()) {
            return redirect()->route('login');
        }

        return auth()->user()->isAdmin()
            ? redirect()->route('dashboard')
            : redirect()->route('register-f.history');
    }
);


Route::get(
    '/dashboard',
    [DashboardController::class, 'index']
)
->name('dashboard');



/*
|--------------------------------------------------------------------------
| MAPENALINK
|--------------------------------------------------------------------------
*/


/*
|--------------------------------------------------------------------------
| INDEX MAPENALINK
|--------------------------------------------------------------------------
*/

Route::get(
    '/mapenalink',
    [MapenalinkController::class, 'index']
)
->name('mapenalink.index');



/*
|--------------------------------------------------------------------------
| HISTORY MAPENALINK
|--------------------------------------------------------------------------
*/

Route::get(
    '/mapenalink/history',
    [MapenalinkController::class, 'history']
)
->name('mapenalink.history');



/*
|--------------------------------------------------------------------------
| HAPUS HISTORY MAPENALINK
|--------------------------------------------------------------------------
*/

Route::delete(
    '/mapenalink/history/{id}',
    [MapenalinkController::class, 'destroyHistory']
)
->name('mapenalink.history.destroy');



/*
|--------------------------------------------------------------------------
| CREATE MAPENALINK
|--------------------------------------------------------------------------
*/

Route::get(
    '/mapenalink/create',
    [MapenalinkController::class, 'create']
)
->name('mapenalink.create');



/*
|--------------------------------------------------------------------------
| STORE MAPENALINK
|--------------------------------------------------------------------------
*/

Route::post(
    '/mapenalink',
    [MapenalinkController::class, 'store']
)
->name('mapenalink.store');



/*
|--------------------------------------------------------------------------
| EDIT MAPENALINK
|--------------------------------------------------------------------------
*/

Route::get(
    '/mapenalink/{id}/edit',
    [MapenalinkController::class, 'edit']
)
->name('mapenalink.edit');



/*
|--------------------------------------------------------------------------
| UPDATE MAPENALINK
|--------------------------------------------------------------------------
*/

Route::put(
    '/mapenalink/{id}',
    [MapenalinkController::class, 'update']
)
->name('mapenalink.update');



/*
|--------------------------------------------------------------------------
| DELETE MAPENALINK
|--------------------------------------------------------------------------
*/

Route::delete(
    '/mapenalink/{id}',
    [MapenalinkController::class, 'destroy']
)
->name('mapenalink.destroy');



/*
|--------------------------------------------------------------------------
| REGISTER F
|--------------------------------------------------------------------------
*/


/*
|--------------------------------------------------------------------------
| INDEX REGISTER F
|--------------------------------------------------------------------------
*/

Route::get(
    '/register-f',
    [RegisterFController::class, 'index']
)
->name('register-f.index');



/*
|--------------------------------------------------------------------------
| HISTORY REGISTER F
|--------------------------------------------------------------------------
|
| Route history HARUS diletakkan sebelum:
|
| /register-f/{id}
|
| supaya "history" tidak dianggap sebagai ID.
|
|--------------------------------------------------------------------------
*/

Route::get(
    '/register-f/history',
    [RegisterFController::class, 'history']
)
->name('register-f.history');



/*
|--------------------------------------------------------------------------
| DETAIL HISTORY REGISTER F
|--------------------------------------------------------------------------
*/

Route::get(
    '/register-f/history/{id}',
    [RegisterFController::class, 'showHistory']
)
->name('register-f.history.show');



/*
|--------------------------------------------------------------------------
| HAPUS HISTORY REGISTER F
|--------------------------------------------------------------------------
*/

Route::delete(
    '/register-f/history/{id}',
    [RegisterFController::class, 'destroyHistory']
)
->name('register-f.history.destroy');



/*
|--------------------------------------------------------------------------
| CREATE REGISTER F
|--------------------------------------------------------------------------
*/

Route::get(
    '/register-f/create',
    [RegisterFController::class, 'create']
)
->name('register-f.create');



/*
|--------------------------------------------------------------------------
| STORE REGISTER F
|--------------------------------------------------------------------------
*/

Route::post(
    '/register-f',
    [RegisterFController::class, 'store']
)
->name('register-f.store');



/*
|--------------------------------------------------------------------------
| EDIT REGISTER F
|--------------------------------------------------------------------------
*/

Route::get(
    '/register-f/{id}/edit',
    [RegisterFController::class, 'edit']
)
->name('register-f.edit');



/*
|--------------------------------------------------------------------------
| UPDATE REGISTER F
|--------------------------------------------------------------------------
*/

Route::put(
    '/register-f/{id}',
    [RegisterFController::class, 'update']
)
->name('register-f.update');



/*
|--------------------------------------------------------------------------
| DELETE REGISTER F
|--------------------------------------------------------------------------
*/

Route::delete(
    '/register-f/{id}',
    [RegisterFController::class, 'destroy']
)
->name('register-f.destroy');



/*
|--------------------------------------------------------------------------
| DETAIL REGISTER F
|--------------------------------------------------------------------------
|
| Route ini PALING BAWAH karena menggunakan {id} dinamis.
|
|--------------------------------------------------------------------------
*/

Route::get(
    '/register-f/{id}',
    [RegisterFController::class, 'show']
)
->name('register-f.show');


/*
|--------------------------------------------------------------------------
| REGISTER H (PELANGGARAN RINGAN / SEDANG)
|--------------------------------------------------------------------------
*/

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
});
