<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CategoriaController;
use App\Http\Controllers\ProductoController;
use App\Http\Controllers\MarcaController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
// --- Rutas Públicas --- Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);
Route::post('/register', [AuthController::class, 'register']);

Route::get('/categorias', [CategoriaController::class, 'index']);
Route::get('/categorias/padre', [CategoriaController::class, 'show']);
Route::get('/categorias/{id}', [CategoriaController::class, 'show']);
// --- Rutas Protegidas (Requieren Token) --- Route::middleware('auth:sanctum')->group(function () {
// Info del usuario actual


//rutas publicas

Route::middleware('auth:sanctum')->group(function () {
    Route::get('/user', function (Request $request) {
        return $request->user();
    });

    Route::post('/logout', [AuthController::class, 'logout']);

    Route::middleware('role:Administrador|Cliente')->group(function () {

        Route::get('/categorias', [CategoriaController::class, 'index']);
        Route::get('/categorias/padre', [CategoriaController::class, 'show']);
        Route::get('/categorias/{id}', [CategoriaController::class, 'show']);

        Route::get('/productos', [ProductoController::class, 'index']);
        Route::get('/productos/{id}', [ProductoController::class, 'show']);

        Route::get('/marcas', [MarcaController::class, 'index']);
        Route::get('/marcas/{id}', [MarcaController::class, 'show']);
    });

    Route::middleware('role:Administrador')->group(function () {

        Route::post('/categorias', [CategoriaController::class, 'store']);
        Route::put('/categorias/{id}', [CategoriaController::class, 'update']);
        Route::delete('/categorias/{id}', [CategoriaController::class, 'destroy']);

        Route::post('/productos', [ProductoController::class, 'store']);
        Route::put('/productos/{id}', [ProductoController::class, 'update']);
        Route::delete('/productos/{id}', [ProductoController::class, 'destroy']);

        Route::post('/marcas', [MarcaController::class, 'store']);
        Route::put('/marcas/{id}', [MarcaController::class, 'update']);
        Route::delete('/marcas/{id}', [MarcaController::class, 'destroy']);
    });






});
