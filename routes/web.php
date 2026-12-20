<?php

use App\Http\Controllers\ClasseController;
use App\Http\Controllers\EtudiantController;
use App\Http\Controllers\FiliereController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('etudiants.index');
});

Route::resource('etudiants', EtudiantController::class);

// Recherche des classes (à placer AVANT Route::resource)
Route::get('/classes/recherche', [ClasseController::class, 'recherche'])
    ->name('classes.recherche');

Route::resource('classes', ClasseController::class)
    ->parameters(['classes' => 'classe']);

Route::get('/filieres', [FiliereController::class, 'index'])->name('filieres.index');