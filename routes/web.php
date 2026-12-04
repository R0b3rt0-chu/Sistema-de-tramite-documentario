<?php

use App\Http\Controllers\ClienteController;
use App\Http\Controllers\OficinaController;
use App\Http\Controllers\TramiteController;
use App\Http\Controllers\DocumentoController;
use App\Http\Controllers\PerfilController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

// Ruta de Inicio
Route::get('/', function () {
    return view('home');
})->name('inicio')->middleware('auth');

Route::middleware(['auth'])->group(function () {
    
// Módulo Clientes
Route::get('/clientes', [ClienteController::class, 'index'])->name('clientes');
Route::get('/clientes/crear', [ClienteController::class, 'create'])->name('clientes.create');
Route::post('/clientes', [ClienteController::class, 'store'])->name('clientes.store');
Route::get('/clientes/{cliente}/editar', [ClienteController::class, 'edit'])->name('clientes.edit');
Route::put('/clientes/{cliente}', [ClienteController::class, 'update'])->name('clientes.update');
Route::delete('/clientes/{cliente}', [ClienteController::class, 'destroy'])->name('clientes.destroy');

// Módulo Oficinas
Route::get('/oficinas', [OficinaController::class, 'index'])->name('oficinas');
Route::get('/oficinas/crear', [OficinaController::class, 'create'])->name('oficinas.create');
Route::post('/oficinas', [OficinaController::class, 'store'])->name('oficinas.store');
Route::get('/oficinas/{oficina}/editar', [OficinaController::class, 'edit'])->name('oficinas.edit');
Route::put('/oficinas/{oficina}', [OficinaController::class, 'update'])->name('oficinas.update');
Route::delete('/oficinas/{oficina}', [OficinaController::class, 'destroy'])->name('oficinas.destroy');

// Módulo Trámites
Route::get('/tramites', [TramiteController::class, 'index'])->name('tramites');
Route::get('/tramites/crear', [TramiteController::class, 'create'])->name('tramites.create');
Route::post('/tramites', [TramiteController::class, 'store'])->name('tramites.store');

// Módulo Documentos
Route::get('/documentos', [DocumentoController::class, 'index'])->name('documentos');
Route::post('/documentos/{id}/derivar', [DocumentoController::class, 'derivar'])->name('documentos.derivar');
Route::post('/documentos/{id}/finalizar', [DocumentoController::class, 'finalizar'])->name('documentos.finalizar');

// Usuarios del Sistema
Route::get('/usuarios', [UserController::class, 'index'])->name('usuarios');
Route::get('/usuarios/crear', [UserController::class, 'create'])->name('usuarios.create');
Route::post('/usuarios', [UserController::class, 'store'])->name('usuarios.store');
Route::get('/usuarios/{usuario}/editar', [UserController::class, 'edit'])->name('usuarios.edit');
Route::put('/usuarios/{usuario}', [UserController::class, 'update'])->name('usuarios.update');
Route::delete('/usuarios/{usuario}', [UserController::class, 'destroy'])->name('usuarios.destroy');

// Módulo Perfil
Route::get('/perfil', [PerfilController::class, 'index'])->name('perfil');
Route::put('/perfil', [PerfilController::class, 'update'])->name('perfil.update');

});