<?php

namespace Database\Seeders;

use App\Models\Marca;
use Illuminate\Database\Seeder;

class MarcaSeeder extends Seeder
{
    public function run(): void
    {
        foreach (['Bosch', 'Dewalt', 'Makita', 'Stanley', 'Tramontina', 'Philips', 'Pirelli'] as $nombre) {
            Marca::firstOrCreate(['nombre' => $nombre]);
        }
    }
}