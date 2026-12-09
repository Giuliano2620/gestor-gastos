<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class TransactionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
{
    $categories = Category::pluck('id', 'name');

    Transaction::create([
        'category_id' => $categories['Sueldo'],
        'description' => 'Sueldo de diciembre',
        'amount' => 450000,
        'type' => 'income',
        'date' => '2026-12-01',
    ]);

    Transaction::create([
        'category_id' => $categories['Comida'],
        'description' => 'Supermercado',
        'amount' => 38500.50,
        'type' => 'expense',
        'date' => '2026-12-03',
    ]);

    Transaction::create([
        'category_id' => $categories['Transporte'],
        'description' => 'Carga de nafta',
        'amount' => 22000,
        'type' => 'expense',
        'date' => '2026-12-05',
    ]);

    Transaction::create([
        'category_id' => $categories['Ocio'],
        'description' => 'Salida al cine',
        'amount' => 9000,
        'type' => 'expense',
        'date' => '2026-12-07',
    ]);
}
}
