<?php

namespace App\Http\Controllers;

use App\Models\Marca;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class MarcaController extends Controller
{
    public function index(): JsonResponse
    {
        $marcas = Marca::all();

        return response()->json($marcas);
    }

    public function store(Request $request): JsonResponse
    {
        try {

            $request->validate([
                'nombre' => 'required|string|max:100|unique:marcas,nombre'
            ]);

            $marca = Marca::create($request->all());

            return response()->json([
                'message' => 'Marca creada correctamente',
                'data' => $marca
            ], 201);

        } catch (\Throwable $e) {

            return response()->json([
                'message' => 'Error al crear la marca',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function show(int $id): JsonResponse
    {
        $marca = Marca::find($id);

        if (!$marca) {
            return response()->json([
                'message' => 'Marca no encontrada'
            ], 404);
        }

        return response()->json($marca);
    }

    public function update(Request $request, int $id): JsonResponse
    {
        try {

            $marca = Marca::find($id);

            if (!$marca) {
                return response()->json([
                    'message' => 'Marca no encontrada'
                ], 404);
            }

            $request->validate([
                'nombre' => 'required|string|max:100|unique:marcas,nombre,' . $id
            ]);

            $marca->update([
                'nombre' => $request->nombre
            ]);

            return response()->json([
                'message' => 'Marca actualizada correctamente',
                'data' => $marca
            ], 200);

        } catch (\Throwable $e) {

            return response()->json([
                'message' => 'Error al actualizar la marca',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function destroy(int $id): JsonResponse
    {
        $marca = Marca::find($id);

        if (!$marca) {
            return response()->json([
                'message' => 'Marca no encontrada'
            ], 404);
        }

        $marca->delete();

        return response()->json([
            'message' => 'Marca eliminada correctamente'
        ], 200);
    }
}