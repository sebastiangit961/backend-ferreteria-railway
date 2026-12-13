<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CategoriaController;
use App\Http\Controllers\MarcaController;
use App\Http\Controllers\PedidoController;
use App\Http\Controllers\ProductoController;
use App\Http\Controllers\UsuarioController;
use App\Http\Controllers\DashboardController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
// --- Rutas Públicas --- Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);
Route::post('/register', [AuthController::class, 'register']);

Route::get('/categorias', [CategoriaController::class, 'index']);
Route::get('/categorias/padre', [CategoriaController::class, 'padres']);
Route::get('/categorias/{id}', [CategoriaController::class, 'show']);

Route::get('/marcas', [MarcaController::class, 'index']);
Route::get('/marcas/{id}', [MarcaController::class, 'show']);

Route::get('/productos', [ProductoController::class, 'index']);
Route::get('/productos/{id}', [ProductoController::class, 'show']);
// --- Rutas Protegidas (Requieren Token) --- Route::middleware('auth:sanctum')->group(function () {
// Info del usuario actual

Route::middleware('auth:sanctum')->group(function () {
    Route::get('/user', fn(Request $request) => $request->user());
    Route::post('/logout', [AuthController::class, 'logout']);

    Route::put('/perfil/direccion', [AuthController::class, 'actualizarDireccion']);

    // Cliente
    Route::post('/pedidos', [PedidoController::class, 'store']);
    Route::get('/mis-pedidos', [PedidoController::class, 'misPedidos']);
    Route::get('/pedidos/{id}', [PedidoController::class, 'show']);

    // Administrador
    Route::middleware('role:Administrador')->group(function () {

        Route::get('/usuarios', [UsuarioController::class, 'index']);
        Route::get('/dashboard/resumen', [DashboardController::class, 'resumen']);
        Route::get('/dashboard/buscar', [DashboardController::class, 'buscar']);
        Route::get('/pedidos', [PedidoController::class, 'index']);
        Route::put('/pedidos/{id}/estado', [PedidoController::class, 'actualizarEstado']);

        Route::post('/categorias', [CategoriaController::class, 'store']);
        Route::put('/categorias/{id}', [CategoriaController::class, 'update']);
        Route::delete('/categorias/{id}', [CategoriaController::class, 'destroy']);

        Route::post('/productos', [ProductoController::class, 'store']);
        Route::put('/productos/{id}', [ProductoController::class, 'update']);
        Route::delete('/productos/{id}', [ProductoController::class, 'destroy']);
        Route::patch('/productos/{id}/estado', [ProductoController::class, 'cambiarEstado']);

        Route::post('/marcas', [MarcaController::class, 'store']);
        Route::put('/marcas/{id}', [MarcaController::class, 'update']);
        Route::delete('/marcas/{id}', [MarcaController::class, 'destroy']);
    });
});
