<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Color;

class ColorSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Color::create(['color' => 'Verde']);
        Color::create(['color' => 'Negro']);
        Color::create(['color' => 'Azul']);
        Color::create(['color' => 'Rojo']);
        Color::create(['color' => 'Amarillo']);
    }
}
