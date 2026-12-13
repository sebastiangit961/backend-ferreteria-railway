<?php

namespace App\Http\Controllers;

use App\Models\Categoria;
use App\Models\Marca;
use App\Models\Pedido;
use App\Models\Producto;
use App\Models\User;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    private const UMBRAL_STOCK_BAJO = 5;

    public function resumen()
    {
        return response()->json([
            'pedidos_pendientes' => Pedido::where('estado', 'Pendiente')->count(),
            'productos_agotados' => Producto::where('stock', 0)->count(),
            'usuarios_nuevos_semana' => User::where('created_at', '>=', now()->subDays(7))->count(),
            'total_categorias' => Categoria::count(),
            'total_marcas' => Marca::count(),
            'total_productos' => Producto::count(),
            'umbral_stock_bajo' => self::UMBRAL_STOCK_BAJO,
            'stock_bajo' => Producto::where('stock', '<', self::UMBRAL_STOCK_BAJO)
                ->orderBy('stock')
                ->get(['id', 'nombre', 'stock']),
        ]);
    }

    public function buscar(Request $request)
    {
        $q = trim((string) $request->query('q', ''));

        if ($q === '') {
            return response()->json(['pedidos' => [], 'productos' => [], 'clientes' => []]);
        }

        $pedidos = Pedido::with('user:id,name,email')
            ->where(function ($w) use ($q) {
                if (ctype_digit($q)) {
                    $w->orWhere('id', (int) $q);
                }
                $w->orWhereHas('user', fn($u) => $u->where('email', 'like', "%$q%"));
            })
            ->orderByDesc('id')->limit(5)
            ->get(['id', 'user_id', 'estado', 'total_pedido']);

        $productos = Producto::where('nombre', 'like', "%$q%")
            ->limit(5)->get(['id', 'nombre', 'stock']);

        $clientes = User::where('email', 'like', "%$q%")
            ->orWhere('name', 'like', "%$q%")
            ->limit(5)->get(['id', 'name', 'email']);

        return response()->json([
            'pedidos' => $pedidos,
            'productos' => $productos,
            'clientes' => $clientes,
        ]);
    }
}