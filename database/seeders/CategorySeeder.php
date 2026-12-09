<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
{
    $names = ['Comida', 'Transporte', 'Servicios', 'Ocio', 'Sueldo'];

    foreach ($names as $name) {
        Category::firstOrCreate(['name' => $name]);
    }
}
}
