<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('productos', function (Blueprint $table) {
            $table->id();

            $table->foreignId('categoria_id')->constrained('categorias')->onDelete('cascade');
            $table->foreignId('marca_id')->constrained('marcas')->onDelete('cascade');
            $table->string('nombre', 150);
            $table->unsignedInteger('codigo')->unique();
            $table->string('modelo', 150);
            $table->string('color', 50);
            $table->text('descripcion');
            $table->decimal('precio', 10, 2);
            // stock: INT >= 0 (Usamos unsigned para garantizar que no sea negativo) 
            $table->unsignedInteger('stock');
            $table->string('url_imagen', 255)->nullable();
            $table->enum('estado', ['Activo', 'Inactivo']);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('productos');
    }
};
