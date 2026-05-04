<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UsuarioController;
use App\Http\Controllers\ProductoController;
use App\Http\Controllers\SubcategoriaController;
use App\Http\Controllers\CategoriaController;
use App\Http\Controllers\VentaController;
use App\Http\Controllers\DetalleVentaController;
use App\Http\Controllers\CalificacionController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\HistorialController;
use App\Http\Controllers\ProveedorController;
use Illuminate\Support\Facades\Auth;


Route::get('/', function () {
    return view('login');
});

Route::get('login', function () {
    return view('login');
});

Route::get('logout', function () {
    Auth::logout();
    return redirect('login');
});

Route::get('landing', function () {
    return view('landing');
});

Route::resource('usuarios', UsuarioController::class);
Route::get('productos', [ProductoController::class, 'index'])->name('productos.index');
Route::get('subcategorias', [SubcategoriaController::class, 'index'])->name('subcategorias.index');
Route::get('categorias', [CategoriaController::class, 'index'])->name('categorias.index');
Route::get('ventas', [VentaController::class, 'index'])->name('ventas.index');Route::get('detalles-venta', [DetalleVentaController::class, 'index'])->name('detalles.index');
Route::get('calificaciones', [CalificacionController::class, 'index'])->name('calificaciones.index');
Route::post('validacion', [UsuarioController::class, 'login'])->name('validacion');
Route::resource('roles', RoleController::class);
Route::get('historial_comparaciones', [HistorialController::class, 'index'])->name('historial_comparaciones.index');
Route::get('proveedores', [ProveedorController::class, 'index'])->name('proveedores.index');