<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Tarifa;

class TarifaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Tarifa::create(['nombre' => 'XS', 'precio' => 7.00]);
        Tarifa::create(['nombre' => 'S', 'precio' => 8.00]);
        Tarifa::create(['nombre' => 'M', 'precio' => 8.00]);
        Tarifa::create(['nombre' => 'L', 'precio' => 9.00]);
        Tarifa::create(['nombre' => 'XL', 'precio' => 10.00]);


    }
}
