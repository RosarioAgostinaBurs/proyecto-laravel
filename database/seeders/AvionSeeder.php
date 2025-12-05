<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class AvionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('aviones')->insert([
            [
                'aviones_id' => 1,
                'modelo' => 'Citation Mustang',
                'fabricante' => 'Cessna',
                'capacidad' => 4,
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'aviones_id' => 2,
                'modelo' => 'King Air 350i',
                'fabricante' => 'Beechcraft',
                'capacidad' => 12,
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'aviones_id' => 3,
                'modelo' => 'EMB-120 Brasilia',
                'fabricante' => 'Embraer',
                'capacidad' => 20,
                'created_at' => now(),
                'updated_at' => now()
            ]
        ]);
    }
}
