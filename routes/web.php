<?php

use App\Http\Controllers\MpaController;
use App\Http\Controllers\TableroController;
use Illuminate\Support\Facades\Route;

// --- Módulo Tablero ---
Route::get('/tablero/escribir', [TableroController::class, 'escribir'])->name('tablero.escribir');
Route::post('/tablero/guardar', [TableroController::class, 'guardar'])->name('tablero.guardar');
Route::delete('/tablero/eliminar/{id}', [TableroController::class, 'eliminar'])->name('tablero.eliminar');
Route::get('/tablero/mostrar', [TableroController::class, 'mostrar'])->name('tablero.mostrar');
Route::get('/tablero/datos', [TableroController::class, 'obtenerDatos'])->name('tablero.datos');
Route::put('/tablero/actualizar/{id}', [TableroController::class, 'actualizar'])->name('tablero.actualizar');

// --- Módulo Seguimiento MPA ---
Route::prefix('mpa')->name('mpa.')->group(function () {
    Route::get('/', [MpaController::class, 'index'])->name('index');
    Route::get('/estado', [MpaController::class, 'estado'])->name('estado');
    Route::post('/semestres', [MpaController::class, 'storeSemester'])->name('semestres.store');
    Route::post('/espacios', [MpaController::class, 'storeSpace'])->name('espacios.store');
    Route::post('/espacios/importar', [MpaController::class, 'importSpaces'])->name('espacios.import');
    Route::delete('/espacios/{id}', [MpaController::class, 'destroySpace'])->name('espacios.destroy');
    Route::delete('/espacios-semestre/{semester}', [MpaController::class, 'destroyAllSpaces'])->name('espacios.destroyAll');
    Route::post('/avance', [MpaController::class, 'saveProgress'])->name('avance.store');
    Route::post('/software', [MpaController::class, 'storeSoftware'])->name('software.store');
    Route::delete('/software/{id}', [MpaController::class, 'destroySoftware'])->name('software.destroy');
    Route::post('/pruebas', [MpaController::class, 'storeTest'])->name('pruebas.store');
    Route::delete('/pruebas/{id}', [MpaController::class, 'destroyTest'])->name('pruebas.destroy');
    Route::post('/documentacion', [MpaController::class, 'storeDoc'])->name('docs.store');
    Route::post('/responsables', [MpaController::class, 'storePerson'])->name('people.store');
    Route::patch('/responsables/{id}/toggle', [MpaController::class, 'togglePerson'])->name('people.toggle');
    Route::post('/restaurar', [MpaController::class, 'restoreBackup'])->name('restore');
});