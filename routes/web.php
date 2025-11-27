<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\FechasSubtemasController;
use App\Models\FechasSubtemas;

Route::get('/',function(){
    return view ('layouts.app2');
});
// Página principal -> listado
Route::get('/', [FechasSubtemasController::class, 'index'])->name('home');

// CRUD para fechas_subtemas
Route::resource('fechassubtemas', FechasSubtemasController::class);

// Rutas para Unidades Temáticas
// Nota: Usamos dos parámetros porque tenemos llave compuesta
Route::get('/fechassubtemas', [FechasSubtemasController::class, 'index'])
    ->name('fechassubtemas.index');

Route::post('/fechassubtemas/create', [FechasSubtemasController::class, 'create'])
    ->name('fechassubtemas.create');

Route::post('/fechassubtemas', [FechasSubtemasController::class, 'store'])
    ->name('fechassubtemas.store');

Route::get('/fechassubtemas/{no_de_unidad}/{materia}', [FechasSubtemasController::class, 'show'])
    ->name('fechassubtemas.show');

Route::put('/fechassubtemas/{id}', [FechasSubtemasController::class, 'update'])
    ->name('fechassubtemas.update');

Route::put('/fechassubtemas/{no_de_unidad}/{materia}', [FechasSubtemasController::class, 'update'])
    ->name('fechassubtemas.update');

Route::delete('/fechassubtemas/{no_de_unidad}/{materia}', [FechasSubtemasController::class, 'destroy'])
    ->name('fechassubtemas.destroy');



