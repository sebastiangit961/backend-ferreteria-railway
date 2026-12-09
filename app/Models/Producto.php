<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Producto extends Model
{
    protected $fillable = [
        'categoria_id',
        'marca_id',
        'nombre',
        'codigo',
        'modelo',
        'color',
        'descripcion',
        'precio',
        'stock',
        'url_imagen',
        'estado'
    ];

    protected function casts(): array
    {
        return ['precio' => 'float', 'stock' => 'integer'];
    }

    public function categoria()
    {
        return $this->belongsTo(Categoria::class);
    }

    public function marca()
    {
        return $this->belongsTo(Marca::class);
    }
}
