<?php

namespace App\Http\Controllers;

use App\Models\Pedido;
use App\Models\Producto;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class PedidoController extends Controller
{
    private const TRANSICIONES = [
        'Pendiente'  => ['Procesando', 'Cancelado'],
        'Procesando' => ['Enviado', 'Cancelado'],
        'Enviado'    => ['Entregado'],
        'Entregado'  => [],
        'Cancelado'  => [],
    ];

    // Cliente: confirmar compra
    public function store(Request $request)
    {
        $data = $request->validate([
            'direccion_envio' => 'required|string|max:255',
            'metodo_pago' => 'required|in:Tarjeta,Transferencia,Efectivo',
            'numero_tarjeta' => 'required_if:metodo_pago,Tarjeta|nullable|string|min:12|max:19',
            'items' => 'required|array|min:1',
            'items.*.producto_id' => 'required|integer|exists:productos,id',
            'items.*.cantidad' => 'required|integer|min:1',
        ]);

        // Pago simulado: esta tarjeta siempre es rechazada
        if ($data['metodo_pago'] === 'Tarjeta'
            && preg_replace('/\D/', '', $data['numero_tarjeta']) === '4000000000000002') {
            return response()->json([
                'message' => 'Transaccion rechazada. Por favor, intenta con otro metodo de pago.'
            ], 422);
        }

        $pedido = DB::transaction(function () use ($data, $request) {
            $cantidades = [];
            foreach ($data['items'] as $item) {
                $cantidades[$item['producto_id']] = ($cantidades[$item['producto_id']] ?? 0) + $item['cantidad'];
            }

            $productos = Producto::whereIn('id', array_keys($cantidades))
                ->lockForUpdate()->get()->keyBy('id');

            $total = 0;
            foreach ($cantidades as $id => $cantidad) {
                $p = $productos[$id];
                if ($p->estado !== 'Activo') {
                    throw ValidationException::withMessages([
                        'items' => "El producto {$p->nombre} ya no esta disponible."
                    ]);
                }
                if ($p->stock < $cantidad) {
                    throw ValidationException::withMessages([
                        'items' => "Stock insuficiente de {$p->nombre}. Quedan {$p->stock} unidades."
                    ]);
                }
                $total += $p->precio * $cantidad;
            }

            $pedido = Pedido::create([
                'user_id' => $request->user()->id,
                'fecha_pedido' => now(),
                'estado' => 'Pendiente',
                'total_pedido' => round($total, 2),
                'direccion_envio' => $data['direccion_envio'],
                'metodo_pago' => $data['metodo_pago'],
                'estado_pago' => $data['metodo_pago'] === 'Tarjeta' ? 'Pagado' : 'Pendiente de pago',
            ]);

            foreach ($cantidades as $id => $cantidad) {
                $p = $productos[$id];
                $pedido->detalles()->create([
                    'producto_id' => $id,
                    'cantidad' => $cantidad,
                    'precio_unitario_al_comprar' => $p->precio,
                ]);
                $p->decrement('stock', $cantidad);
            }

            return $pedido;
        });

        $instrucciones = match ($pedido->metodo_pago) {
            'Transferencia' => 'Transferi el total a la cuenta CBU 0000000000000000000000 (alias ferreteseba.pagos) e informa el numero de pedido.',
            'Efectivo' => 'Abona en efectivo al recibir el pedido o al retirarlo en el local.',
            default => null,
        };

        return response()->json([
            'message' => 'Pedido confirmado correctamente',
            'instrucciones' => $instrucciones,
            'data' => $pedido->load('detalles.producto'),
        ], 201);
    }

    // Cliente: su historial
    public function misPedidos(Request $request)
    {
        return response()->json(
            Pedido::with('detalles.producto')
                ->where('user_id', $request->user()->id)
                ->orderByDesc('id')->get()
        );
    }

    // Cliente (el suyo) o Admin (cualquiera)
    public function show(Request $request, int $id)
    {
        $pedido = Pedido::with('detalles.producto', 'user:id,name,email')->find($id);

        if (!$pedido) {
            return response()->json(['message' => 'Pedido no encontrado'], 404);
        }
        if (!$request->user()->hasRole('Administrador') && $pedido->user_id !== $request->user()->id) {
            return response()->json(['message' => 'No autorizado'], 403);
        }

        return response()->json($pedido);
    }

    // Admin: todos los pedidos, con filtro por estado y busqueda por ID o cliente
    public function index(Request $request)
    {
        $query = Pedido::with('user:id,name,email');

        if ($request->filled('estado')) {
            $query->where('estado', $request->estado);
        }

        if ($request->filled('search')) {
            $s = $request->search;
            $query->where(function ($q) use ($s) {
                $q->where('id', $s)
                    ->orWhereHas('user', fn($u) => $u->where('name', 'like', "%$s%")->orWhere('email', 'like', "%$s%"));
            });
        }

        return response()->json($query->orderByDesc('id')->get());
    }

    // Admin: cambiar estado (valida transiciones y puede reintegrar stock al cancelar)
    public function actualizarEstado(Request $request, int $id)
    {
        $data = $request->validate([
            'estado' => 'required|in:Pendiente,Procesando,Enviado,Entregado,Cancelado',
            'reintegrar_stock' => 'nullable|boolean',
        ]);

        return DB::transaction(function () use ($id, $data) {
            $pedido = Pedido::with('detalles')->lockForUpdate()->find($id);

            if (!$pedido) {
                return response()->json(['message' => 'Pedido no encontrado'], 404);
            }

            if (!in_array($data['estado'], self::TRANSICIONES[$pedido->estado])) {
                return response()->json([
                    'message' => "No se puede pasar de {$pedido->estado} a {$data['estado']}."
                ], 422);
            }

            if ($data['estado'] === 'Cancelado' && ($data['reintegrar_stock'] ?? true)) {
                foreach ($pedido->detalles as $d) {
                    Producto::where('id', $d->producto_id)->increment('stock', $d->cantidad);
                }
            }

            $pedido->update(['estado' => $data['estado']]);

            return response()->json([
                'message' => 'Estado actualizado correctamente',
                'data' => $pedido->load('user:id,name,email'),
            ]);
        });
    }
}