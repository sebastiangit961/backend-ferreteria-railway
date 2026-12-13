<?php

namespace App\Http\Controllers;

use App\Models\Producto;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use App\Models\Categoria;

class ProductoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Producto::with('categoria', 'marca');

        if ($request->filled('search')) {
            $s = $request->search;
            $query->where(fn($q) => $q->where('nombre', 'like', "%$s%")
                ->orWhere('descripcion', 'like', "%$s%"));
        }

        if ($request->filled('estado')) {
            $query->where('estado', $request->estado);
        }

        if ($request->boolean('con_stock')) {
            $query->where('stock', '>', 0);
        }

        if ($request->filled('categoria_id')) {
            $ids = Categoria::where('id', $request->categoria_id)
                ->orWhere('parent_id', $request->categoria_id)
                ->pluck('id');
            $query->whereIn('categoria_id', $ids);
        }

        if ($request->filled('marca_id')) {
            $query->where('marca_id', $request->marca_id);
        }

        if ($request->filled('precio_min')) {
            $query->where('precio', '>=', $request->precio_min);
        }

        if ($request->filled('precio_max')) {
            $query->where('precio', '<=', $request->precio_max);
        }

        match ($request->orden) {
            'precio_asc'  => $query->orderBy('precio', 'asc'),
            'precio_desc' => $query->orderBy('precio', 'desc'),
            'nombre_asc'  => $query->orderBy('nombre', 'asc'),
            'nombre_desc' => $query->orderBy('nombre', 'desc'),
            default       => $query->orderBy('id', 'desc'),
        };

        // Con ?page=N devuelve paginado; sin page devuelve todo
        if ($request->filled('page')) {
            $porPagina = min((int) $request->query('per_page', 8), 50);
            return response()->json($query->paginate($porPagina));
        }

        return response()->json($query->get());
    }

    public function cambiarEstado(int $id)
    {
        $producto = Producto::find($id);

        if (!$producto) {
            return response()->json(['message' => 'Producto no encontrado'], 404);
        }

        $producto->update(['estado' => $producto->estado === 'Activo' ? 'Inactivo' : 'Activo']);
        $accion = $producto->estado === 'Activo' ? 'activado' : 'desactivado';

        return response()->json([
            'message' => "Producto $accion correctamente",
            'data' => $producto,
        ]);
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

    protected function casts(): array
    {
        return ['precio' => 'float', 'stock' => 'integer'];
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
                'precio' => 'required|numeric|gt:0',
                'stock' => 'required|integer|min:0',
                'url_imagen' => 'nullable|string|max:255',
                'estado' => 'required|in:Activo,Inactivo'
            ]);

            $producto->update([
                'categoria_id' => $request->categoria_id,
                'marca_id' => $request->marca_id,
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
