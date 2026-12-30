<?php

use App\Http\Controllers\Admin\CorsoController;
use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Route;

// Route principale
Route::get('/', function () {
    return view('welcome');
});

// Rotte dedicate all'autenticazione degli utenti:
// registrazione e accesso all'applicazione.
Route::middleware('guest')->group(function () {

    Route::get('/register', [AuthController::class, 'showRegister'])
        ->name('register');

    Route::post('/register', [AuthController::class, 'register'])
        ->name('register.store');

    Route::get('/login', [AuthController::class, 'showLogin'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'login'])
        ->middleware('throttle:5,1')
        ->name('login.store');
});

// Rotta riservata agli utenti autenticati per la disconnessione.
Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

// Rotte riservate agli amministratori per la gestione dei corsi.
Route::middleware(['auth', 'admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        Route::resource('corsi', CorsoController::class)
            ->parameters(['corsi' => 'corso']);
    });
