<?php

namespace App\Http\Controllers;

use App\Models\Producto;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class ProductoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $productos = Producto::with('categoria', 'marca')->get();

        return response()->json($productos);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        try {

            $request->validate([
                'categoria_id' => 'required|exists:categorias,id',
                'marca_id' => 'required|exists:marcas,id',
                'nombre' => 'required|string|max:150|unique:productos,nombre',
                'codigo' => 'required|numeric|min:0|unique:productos,codigo',
                'modelo' => 'required|string|max:150',
                'color' => 'required|string|max:50',
                'descripcion' => 'required|string',
                'precio' => 'required|numeric|min:0',
                'stock' => 'required|integer|min:0',
                'url_imagen' => 'nullable|string|max:255',
                'estado' => 'required|in:Activo,Inactivo'
            ]);

            $producto = Producto::create($request->all());

            return response()->json([
                'message' => 'Producto creado correctamente',
                'data' => $producto
            ], 201);
        } catch (\Throwable $e) {

            return response()->json([
                'message' => 'Error al crear el producto',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(int $id)
    {
        $producto = Producto::with('categoria', 'marca')->find($id);

        if (!$producto) {
            return response()->json([
                'message' => 'Producto no encontrado'
            ], 404);
        }

        return response()->json($producto);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Producto $producto)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, int $id)
    {
        try {

            $producto = Producto::find($id);

            if (!$producto) {
                return response()->json([
                    'message' => 'Producto no encontrado'
                ], 404);
            }

            $request->validate([
                'categoria_id' => 'required|exists:categorias,id',
                'marca_id' => 'required|exists:marcas,id',
                'nombre' => 'required|string|max:150',
                'codigo' => 'required|numeric|min:0',
                'modelo' => 'required|string|max:150',
                'color' => 'required|string|max:50',
                'descripcion' => 'required|string',
                'precio' => 'required|numeric|min:0',
                'stock' => 'required|integer|min:0',
                'url_imagen' => 'nullable|string|max:255',
                'estado' => 'required|in:Activo,Inactivo'
            ]);

            $producto->update([
                'categoria_id' => $request->categoria_id,
                'marca_id' =>$request->marca_id,
                'nombre' => $request->nombre,
                'codigo' => $request->codigo,
                'modelo' => $request->modelo,
                'color' => $request->color,
                'descripcion' => $request->descripcion,
                'precio' => $request->precio,
                'stock' => $request->stock,
                'url_imagen' => $request->url_imagen,
                'estado' => $request->estado
            ]);

            return response()->json([
                'message' => 'Producto actualizado correctamente',
                'data' => $producto
            ], 200);
        } catch (\Throwable $e) {

            return response()->json([
                'message' => 'Error al actualizar el producto',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(int $id): JsonResponse
    {
        $producto = Producto::find($id);

        if (!$producto) {
            return response()->json([
                'message' => 'Producto no encontrado'
            ], 404);
        }

        $producto->delete();

        return response()->json([
            'message' => 'Producto eliminado correctamente'
        ], 200);
    }
}
