<?php

use App\Http\Controllers\ArticuloController;
use App\Http\Controllers\ClienteController;
use App\Http\Controllers\ConsultaController;
use App\Http\Controllers\DevolucionController;
use App\Http\Controllers\FacturaController;
use App\Http\Controllers\ProveedorController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/facturas');

// Clientes: registro, búsqueda y lista
Route::resource('clientes', ClienteController::class)
    ->parameters(['clientes' => 'cliente'])
    ->except(['show', 'destroy']);

// Proveedores: registro y lista
Route::resource('proveedores', ProveedorController::class)
    ->parameters(['proveedores' => 'proveedor'])
    ->except(['show', 'destroy']);

// Artículos: registro, lista y actualización de stock
Route::resource('articulos', ArticuloController::class)
    ->parameters(['articulos' => 'articulo'])
    ->except(['show', 'destroy']);
Route::get('articulos/{articulo}/stock', [ArticuloController::class, 'editStock'])->name('articulos.stock');
Route::put('articulos/{articulo}/stock', [ArticuloController::class, 'updateStock'])->name('articulos.stock.update');

// Facturación (venta)
Route::resource('facturas', FacturaController::class)->only(['index', 'create', 'store', 'show']);
Route::get('facturas/{factura}/pdf', [FacturaController::class, 'pdf'])->name('facturas.pdf');

// Devoluciones
Route::resource('devoluciones', DevolucionController::class)->only(['index', 'create', 'store']);

// Consultas / reportes
Route::get('consultas', [ConsultaController::class, 'index'])->name('consultas.index');