<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ArticuloController;
use App\Http\Controllers\CertificadoController;
use App\Http\Controllers\PersonaController;

Route::get('/', function () {
    return redirect()->route('login');
})->name('home');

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

Route::middleware('auth')->group(function () {
    Route::get('/personas', [PersonaController::class, 'index'])->name('personas.index');
    Route::get('/personas/crear', [PersonaController::class, 'create'])->name('personas.crear');
    Route::post('/personas', [PersonaController::class, 'store'])->name('personas.guardar');
    Route::get('/personas/{persona}/editar', [PersonaController::class, 'edit'])->name('personas.editar');
    Route::put('/personas/{persona}', [PersonaController::class, 'update'])->name('personas.actualizar');
    Route::delete('/personas/{persona}', [PersonaController::class, 'destroy'])->name('personas.eliminar');

    Route::prefix('/personas/{persona}/capacitaciones')->name('personas.capacitaciones.')->group(function () {
        Route::get('/', [CertificadoController::class, 'index'])->name('index');
        Route::get('/crear', [CertificadoController::class, 'create'])->name('crear');
        Route::post('/', [CertificadoController::class, 'store'])->name('guardar');
        Route::get('/{certificado}/editar', [CertificadoController::class, 'edit'])->name('editar');
        Route::put('/{certificado}', [CertificadoController::class, 'update'])->name('actualizar');
        Route::delete('/{certificado}', [CertificadoController::class, 'destroy'])->name('eliminar');
    });
});

require __DIR__.'/settings.php';
