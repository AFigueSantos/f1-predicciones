<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PrediccionController;
use App\Http\Controllers\ResultadoController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\RankingController;
use App\Http\Controllers\CarreraController;
use App\Http\Controllers\ParticipanteController;

Route::get('/', function () {
    return redirect()->route('dashboard');
})->name('welcome');

// Grupo de rutas que requieren autenticación
Route::middleware(['auth', 'verified'])->group(function () {
    // Redirige /dashboard a la página de creación de predicciones
    Route::get('/dashboard', function () {
        return redirect()->route('predicciones.create');
    })->name('dashboard');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::get('/ranking', [RankingController::class, 'index'])->name('ranking.index');
    Route::resource('predicciones', PrediccionController::class);
    Route::resource('carreras', CarreraController::class);
    Route::resource('participantes', ParticipanteController::class);

    // Rutas para gestionar los resultados de las carreras
        Route::resource('resultados', ResultadoController::class)->only(['index', 'create', 'store', 'edit', 'update']);

    // Ruta para comparar predicciones vs resultado real de una carrera
    Route::get('/resultados/comparar/{carrera}', [ResultadoController::class, 'comparar'])->name('resultados.comparar');

    // Ruta para la llamada AJAX que busca la próxima carrera
    Route::get('/predicciones/proxima-carrera-ajax', [PrediccionController::class, 'getProximaCarreraAjax'])->name('predicciones.proximaCarreraAjax');

    // Ruta para la llamada AJAX que devuelve la vista de "no hay carreras"
    Route::get('/predicciones/no-race-available', function () {
        return view('predicciones._no_race');
    })->name('predicciones.noRaceAvailable');

    Route::get('/predicciones/all', [PrediccionController::class, 'all'])->name('predicciones.all');
});

require __DIR__ . '/auth.php';
