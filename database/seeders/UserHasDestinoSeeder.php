<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class UserHasDestinoSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('users_have_destinos')->insert([
            [
                'user_fk' => 2,
                'destino_fk' => 5
            ],
            [
                'user_fk' => 2,
                'destino_fk' => 2
            ],
            [
                'user_fk' => 2,
                'destino_fk' => 4
            ],
            [
                'user_fk' => 3,
                'destino_fk' => 1
            ],
            [
                'user_fk' => 4,
                'destino_fk' => 3
            ],
            [
                'user_fk' => 4,
                'destino_fk' => 1
            ],
            [
                'user_fk' => 4,
                'destino_fk' => 2
            ],
        ]);
    }
}
