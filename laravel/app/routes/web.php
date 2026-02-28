<?php

use Illuminate\Support\Facades\Route;

Route::get('/dashboard', function () {
    return view('dashboard');
})->name('dashboard');

Route::get('/usuarios', function () {
    return view('usuarios.indexusuarios');
})->name('usuarios.index');

Route::get('/inventario', function () {
    return view('inventario.indexinventario');
})->name('inventario.index');

Route::get('/inventario/crear', function () {
    return view('inventario.createinventario');
})->name('inventario.create');

Route::get('/inventario/editar/{id}', function ($id) {
    // Si luego creas una vista de edición, descomenta:
    // return view('inventario.editinventario', ['id' => $id]);
    return "Editar producto $id - Vista pendiente";
})->name('inventario.edit');

Route::get('/reportes', function () {
    return view('reportes.indexreportes');
})->name('reportes.index');

// Ruta por defecto redirige a dashboard
Route::get('/', function () {
    return redirect()->route('dashboard');
});