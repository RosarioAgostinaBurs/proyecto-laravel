<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DestinoSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('destinos')->insert([
            [
                'id' => 1,
                'avion_fk' => 2,
                'origen' => 'Buenos Aires',
                'destino' => 'Punta del Este',
                'duracion' => '1h 10m',
                'precio' => 1800,
                'aeropuerto_salida' => 'Aeroparque Jorge Newbery (AEP)',
                'aeropuerto_llegada' => 'Aeropuerto Internacional de Punta del Este (PDP)',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'id' => 2,
                'avion_fk' => 2,
                'origen' => 'Buenos Aires',
                'destino' => 'Bariloche',
                'duracion' => '2h 15m',
                'precio' => 3200,
                'aeropuerto_salida' => 'Aeroparque Jorge Newbery (AEP)',
                'aeropuerto_llegada' => 'Aeropuerto Internacional Teniente Luis Candelaria (BRC)',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'id' => 3,
                'avion_fk' => 3,
                'origen' => 'Buenos Aires',
                'destino' => 'Ciudad de México',
                'duracion' => '8h 30m',
                'precio' => 10800,
                'aeropuerto_salida' => 'Aeropuerto Internacional Ministro Pistarini (EZE)',
                'aeropuerto_llegada' => 'Aeropuerto Internacional Benito Juárez (MEX)',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'id' => 4,
                'avion_fk' => 1,
                'origen' => 'Buenos Aires',
                'destino' => 'Iguazú',
                'duracion' => '1h 40m',
                'precio' => 2200,
                'aeropuerto_salida' => 'Aeropuerto Internacional Ministro Pistarini (EZE)',
                'aeropuerto_llegada' => 'Aeropuerto Internacional Cataratas del Iguazú (IGR)',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'id' => 5,
                'avion_fk' => 3,
                'origen' => 'Buenos Aires',
                'destino' => 'Río de Janeiro',
                'duracion' => '3h 15m',
                'precio' => 6200,
                'aeropuerto_salida' => 'Aeropuerto Internacional Ministro Pistarini (EZE)',
                'aeropuerto_llegada' => 'Aeroporto Internacional do Galeão (GIG)',
                'created_at' => now(),
                'updated_at' => now()
            ]
        ]);
    }
}
