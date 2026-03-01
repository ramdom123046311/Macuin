<?php

use Illuminate\Support\Facades\Route;

Route::get('/dashboard', function () {
    return view('dashboard');
})->name('dashboard');

Route::get('/usuarios', function () {
    return view('usuarios.index');
})->name('usuarios.index');

Route::get('/inventario', function () {
    return view('inventario.index');
})->name('inventario.index');

Route::get('/inventario/crear', function () {
    return view('inventario.create');
})->name('inventario.create');

Route::get('/inventario/editar/{id}', function ($id) {
    return view('inventario.edit', ['id' => $id]); // Si creas edit
})->name('inventario.edit');

Route::get('/reportes', function () {
    return view('reportes.index');
})->name('reportes.index');

// Ruta por defecto redirige a dashboard
Route::get('/', function () {
    return redirect()->route('dashboard');
});