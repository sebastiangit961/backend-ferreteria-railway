<?php

namespace App\Http\Controllers;

use App\Models\categoria;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class CategoriaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $categoria = categoria::all();
        return response()->json($categoria);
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
                'nombre' => 'required|string|max:50|unique:categorias,nombre',
                'descripcion' => 'nullable|string',
                'categoria_id' => 'nullable|exists:categorias,id'
            ]);
            $categoria = Categoria::create($request->all());
            return response()->json([
                'message' => 'categoria creado correctamente',
                'data' => $categoria
            ], 201);
        } catch (\Throwable $e) {
            return response()->json($e->getMessage(), 500);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(int $id)
    {
        $categoria = Categoria::find($id);

        if (!$categoria) {
            return response()->json("no se encontro la categoria", 404);
        }
        return response()->json($categoria);
    }


    public function edit(categoria $categoria)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, int $id)
    {
        try {
            $categoria = Categoria::find($id);
            if (!$categoria) {
                return response()->json(['message' => 'Categoría no encontrada'], 404);
            }
            $request->validate([
                'nombre' => 'required|string|max:50|unique:categorias,nombre,' . $id,
                'descripcion' => 'nullable|string',
                'categoria_id' => 'nullable|exists:categorias,id'
            ]);
            $categoria->update([
                'nombre' => $request->nombre,
                'descripcion' => $request->descripcion,
                'categoria_id' => $request->categoria_id
            ]);
            return response()->json([
                'message' => 'categoría actualizada correctamente',
                'data' => $categoria
            ], 201);
        } catch (\Throwable $e) {
            return response()->json($e->getMessage(), 500);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(int $id): JsonResponse
    {
        $categoria = Categoria::find($id);
        if (!$categoria) {
            return response()->json(['message' => 'Categoría no encontrada'], 404);
        }
        $categoria->delete();
        return response()->json(["categoria eliminada correctamente"], 204);
    }
}
