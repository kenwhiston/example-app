<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ArticuloController;
use App\Http\Controllers\PersonaController;

Route::inertia('/', 'welcome')->name('home');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::inertia('dashboard', 'dashboard')->name('dashboard');
});

Route::get('/articulos', function () {
    $articulos = array('Primero', 'Segundo','Tercero', 'Último');
    return view('articulos',[
                            'nombre' => 'Ane Aranceta',
                            'articulos' => $articulos
                            ]);
});

Route::get('articulos/{id}', [ArticuloController::class, 'show']);

Route::get('/personas', [PersonaController::class, 'index'])->name('personas.index');
Route::get('/personas/crear', [PersonaController::class, 'create'])->name('personas.crear');
Route::post('/personas', [PersonaController::class, 'store'])->name('personas.guardar');
Route::get('/personas/{persona}/editar', [PersonaController::class, 'edit'])->name('personas.editar');
Route::put('/personas/{persona}', [PersonaController::class, 'update'])->name('personas.actualizar');
Route::delete('/personas/{persona}', [PersonaController::class, 'destroy'])->name('personas.eliminar');

require __DIR__.'/settings.php';
