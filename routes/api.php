<?php

use App\Http\Controllers\CategoriaController;
use App\http\Controllers\ProductoController;
use App\Http\Controllers\MarcaController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
Route::get('/saludo', function (Request $request) {
return response()->json(['mensaje' => 'Hola Mundo']);
});

Route::get('/categorias' , [CategoriaController::class, 'index']);
Route::post('/categorias' , [CategoriaController::class, 'store']);
Route::get('/categorias/padre', [CategoriaController::class, 'padres']);
Route::put('/categorias/{id}', [CategoriaController::class, 'update']);
Route::get('/categorias/{id}', [CategoriaController::class, 'show']);
Route::delete('/categorias/{id}', [CategoriaController::class, 'destroy']);

Route::get('/productos', [ProductoController::class, 'index']);
Route::post('/productos', [ProductoController::class, 'store']);
Route::put('/productos/{id}', [ProductoController::class, 'update']);
Route::get('/productos/{id}', [ProductoController::class, 'show']);
Route::delete('/productos/{id}', [ProductoController::class, 'destroy']);

Route::get('/marcas', [MarcaController::class, 'index']);
Route::post('/marcas', [MarcaController::class, 'store']);
Route::get('/marcas/{id}', [MarcaController::class, 'show']);
Route::put('/marcas/{id}', [MarcaController::class, 'update']);
Route::delete('/marcas/{id}', [MarcaController::class, 'destroy']);
