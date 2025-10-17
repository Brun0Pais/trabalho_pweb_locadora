<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\FilmeController;
use App\Http\Controllers\ClienteController;
use App\Http\Controllers\CategoriaController;
use App\Http\Controllers\LocacaoController;

Route::get('/', function () {
    return view('welcome');
});


Route::get('/filme', [FilmeController::class, 'index'])->name('filme.index');
Route::get('/filme/create', [FilmeController::class, 'create'])->name('filme.create');
Route::post('/filme', [FilmeController::class, 'store'])->name('filme.store');
Route::get('/filme/edit/{id}', [FilmeController::class, 'edit'])->name('filme.edit');
Route::put('/filme/update/{id}', [FilmeController::class, 'update'])->name('filme.update');
Route::post('/filme/search', [FilmeController::class, 'search'])->name('filme.search');
Route::delete('/filme/{id}', [FilmeController::class, 'destroy'])->name('filme.destroy');


Route::get('/cliente', [ClienteController::class, 'index'])->name('cliente.index');
Route::get('/cliente/create', [ClienteController::class, 'create'])->name('cliente.create');
Route::post('/cliente', [ClienteController::class, 'store'])->name('cliente.store');
Route::get('/cliente/edit/{id}', [ClienteController::class, 'edit'])->name('cliente.edit');
Route::put('/cliente/update/{id}', [ClienteController::class, 'update'])->name('cliente.update');
Route::post('/cliente/search', [ClienteController::class, 'search'])->name('cliente.search');
Route::delete('/cliente/{id}', [ClienteController::class, 'destroy'])->name('cliente.destroy');


Route::resource('categoria', CategoriaController::class);
Route::post('/categoria/search', [CategoriaController::class, 'search'])->name('categoria.search');


Route::resource('locacao', LocacaoController::class);
Route::post('/locacao/search', [LocacaoController::class, 'search'])->name('locacao.search');
Route::post('/locacao/devolver/{id}', [LocacaoController::class, 'devolver'])->name('locacao.devolver');

