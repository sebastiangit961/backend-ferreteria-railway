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
            ['Martillos', 'Stanley', 'Martillo Carpintero 16oz', 'STHT51459', 'Amarillo', 12500, 40, 'martillo-una.jpg'],
            ['Martillos', 'Tramontina', 'Maza de Goma 450g', '42501', 'Negro', 8900, 25, 'maza-goma.jpg'],
            ['Destornilladores', 'Stanley', 'Set Destornilladores x6', 'STHT60', 'Amarillo', 15800, 30, 'set-destornilladores.jpg'],
            ['Destornilladores', 'Bosch', 'Destornillador Eléctrico GO', 'GO 2', 'Azul', 54900, 12, 'destornillador-electrico.jpg'],
            ['Llaves', 'Tramontina', 'Juego Llaves Combinadas x8', '44800', 'Plateado', 32000, 18, 'llaves-combinadas.jpg'],
            ['Taladros', 'Bosch', 'Taladro Percutor 650W', 'GSB 650', 'Azul', 89900, 15, 'taladro-percutor.jpg'],
            ['Taladros', 'Dewalt', 'Taladro Atornillador 20V', 'DCD771', 'Amarillo', 189000, 8, 'taladro-atornillador.jpg'],
            ['Amoladoras', 'Makita', 'Amoladora Angular 4 1/2 pulgadas', '9553NB', 'Celeste', 98500, 10, 'amoladora-makita.jpg'],
            ['Amoladoras', 'Dewalt', 'Amoladora 850W', 'DWE4120', 'Amarillo', 87000, 0, 'amoladora-dewalt.jpg'],
            ['Cables', 'Pirelli', 'Cable Unipolar 2.5mm x100m', 'Atenas', 'Rojo', 45000, 20, 'cable-unipolar.jpg'],
            ['Iluminación', 'Philips', 'Lámpara LED 12W', 'LED12', 'Blanco', 2800, 100, 'lampara-led.jpg'],
        ];

        foreach ($items as $i => [$cat, $marca, $nombre, $modelo, $color, $precio, $stock, $imagen]) {
            Producto::updateOrCreate(['codigo' => 1001 + $i], [
                'categoria_id' => Categoria::where('nombre', $cat)->value('id'),
                'marca_id'     => Marca::where('nombre', $marca)->value('id'),
                'nombre'       => $nombre,
                'modelo'       => $modelo,
                'color'        => $color,
                'descripcion'  => "$nombre de la marca $marca. Ideal para uso doméstico y profesional.",
                'precio'       => $precio,
                'stock'        => $stock,
                'url_imagen'   => "/img/productos/$imagen",
                'estado'       => 'Activo',
            ]);
        }
    }
}