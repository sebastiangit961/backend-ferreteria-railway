<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pedidos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users');
            $table->dateTime('fecha_pedido');
            $table->enum('estado', ['Pendiente', 'Procesando', 'Enviado', 'Entregado', 'Cancelado'])->default('Pendiente');
            $table->decimal('total_pedido', 10, 2);
            $table->text('direccion_envio');
            $table->enum('metodo_pago', ['Tarjeta', 'Transferencia', 'Efectivo']);
            $table->enum('estado_pago', ['Pagado', 'Pendiente de pago']);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pedidos');
    }
};