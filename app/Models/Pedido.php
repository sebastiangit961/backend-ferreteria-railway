<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pedido extends Model
{
    protected $fillable = [
        'user_id', 'fecha_pedido', 'estado', 'total_pedido',
        'direccion_envio', 'metodo_pago', 'estado_pago',
    ];

    protected function casts(): array
    {
        return ['fecha_pedido' => 'datetime', 'total_pedido' => 'float'];
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function detalles()
    {
        return $this->hasMany(DetallePedido::class);
    }
}