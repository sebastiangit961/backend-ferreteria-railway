<?php

namespace Database\Seeders;

use App\Models\Categoria;
use App\Models\Marca;
use App\Models\Producto;
use Illuminate\Database\Seeder;

class ProductoSeeder extends Seeder
{
    public function run(): void
    {
        $items = [
            ['Martillos', 'Stanley', 'Martillo de Uña 16oz', 'STHT51459', 'Amarillo', 12500, 40],
            ['Martillos', 'Tramontina', 'Maza de Goma 450g', '42501', 'Negro', 8900, 25],
            ['Destornilladores', 'Stanley', 'Set Destornilladores x6', 'STHT60', 'Amarillo', 15800, 30],
            ['Destornilladores', 'Bosch', 'Destornillador Eléctrico GO', 'GO 2', 'Azul', 54900, 12],
            ['Llaves', 'Tramontina', 'Juego Llaves Combinadas x8', '44800', 'Plateado', 32000, 18],
            ['Taladros', 'Bosch', 'Taladro Percutor 650W', 'GSB 650', 'Azul', 89900, 15],
            ['Taladros', 'Dewalt', 'Taladro Atornillador 20V', 'DCD771', 'Amarillo', 189000, 8],
            ['Amoladoras', 'Makita', 'Amoladora Angular 4 1/2"', '9553NB', 'Celeste', 98500, 10],
            ['Amoladoras', 'Dewalt', 'Amoladora 850W', 'DWE4120', 'Amarillo', 87000, 0],
            ['Cables', 'Pirelli', 'Cable Unipolar 2.5mm x100m', 'Atenas', 'Rojo', 45000, 20],
            ['Iluminación', 'Philips', 'Lámpara LED 12W', 'LED12', 'Blanco', 2800, 100],
        ];

        foreach ($items as $i => [$cat, $marca, $nombre, $modelo, $color, $precio, $stock]) {
            Producto::updateOrCreate(['codigo' => 1001 + $i], [
                'categoria_id' => Categoria::where('nombre', $cat)->value('id'),
                'marca_id'     => Marca::where('nombre', $marca)->value('id'),
                'nombre'       => $nombre,
                'modelo'       => $modelo,
                'color'        => $color,
                'descripcion'  => "$nombre de la marca $marca. Ideal para uso doméstico y profesional.",
                'precio'       => $precio,
                'stock'        => $stock,
                'url_imagen'   => "https://picsum.photos/seed/prod{$i}/600/450",
                'estado'       => 'Activo',
            ]);
        }
    }
}