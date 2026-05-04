<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\DishController;
use App\Http\Controllers\ReservationController;
use App\Http\Controllers\LanguageController;
use Illuminate\Support\Facades\Route;

Route::get('lang/{lang}', [LanguageController::class, 'switch'])->name('lang.switch');

Route::get('/', function () {
    return view('welcome');
})->name('home');

Route::get('/carta', [DishController::class, 'menu'])->name('carta');

// Rutas públicas de cliente (hacer reserva)
Route::get('reservas/create', [ReservationController::class, 'create'])->name('reservas.create');
Route::post('reservas', [ReservationController::class, 'store'])->name('reservas.store');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/dashboard', function () {
        if (auth()->user()->role === 'admin') {
            $reservationsCount = \App\Models\Reservation::count();
            $suggestionsCount = \App\Models\DishSuggestion::count();
            $jobsCount = \App\Models\JobApplication::count();
            return view('dashboard', compact('reservationsCount', 'suggestionsCount', 'jobsCount'));
        }
        return view('dashboard');
    })->name('dashboard');

    // Mis reservas
    Route::get('reservas', [ReservationController::class, 'index'])->name('reservas.index');

    // Portal de empleo y sugerencias para usuarios
    Route::get('sugerencias', [\App\Http\Controllers\SuggestionController::class, 'create'])->name('sugerencias.create');
    Route::post('sugerencias', [\App\Http\Controllers\SuggestionController::class, 'store'])->name('sugerencias.store');
    
    Route::get('empleo', [\App\Http\Controllers\JobApplicationController::class, 'create'])->name('empleo.create');
    Route::post('empleo', [\App\Http\Controllers\JobApplicationController::class, 'store'])->name('empleo.store');

    // Rutas de administrador
    Route::middleware('can:admin')->group(function () {
        Route::resource('platos', DishController::class)->except(['show']);
        Route::get('admin/sugerencias', [\App\Http\Controllers\SuggestionController::class, 'index'])->name('sugerencias.index');
        Route::get('admin/empleo', [\App\Http\Controllers\JobApplicationController::class, 'index'])->name('empleo.index');
    });

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Ruta temporal para instalar la BD en el hosting (BORRAR DESPUÉS)
Route::get('/instalar-bd', function () {
    \Illuminate\Support\Facades\Artisan::call('migrate:fresh', ['--force' => true]);
    \Illuminate\Support\Facades\Artisan::call('db:seed', ['--force' => true]);
    return 'Base de datos creada correctamente en el hosting.';
});

require __DIR__.'/auth.php';
