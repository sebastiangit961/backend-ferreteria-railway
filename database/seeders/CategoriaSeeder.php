<?php

namespace Database\Seeders;

use App\Models\Categoria;
use Illuminate\Database\Seeder;

class CategoriaSeeder extends Seeder
{
    public function run(): void
    {
        $estructura = [
            'Herramientas Manuales'   => ['Martillos', 'Destornilladores', 'Llaves'],
            'Herramientas Eléctricas' => ['Taladros', 'Amoladoras'],
            'Electricidad'            => ['Cables', 'Iluminación'],
        ];

        foreach ($estructura as $padre => $hijas) {
            $p = Categoria::firstOrCreate(['nombre' => $padre, 'parent_id' => null]);
            foreach ($hijas as $hija) {
                Categoria::firstOrCreate(['nombre' => $hija, 'parent_id' => $p->id]);
            }
        }
    }
}