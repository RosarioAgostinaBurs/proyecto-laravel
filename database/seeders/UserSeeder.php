<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('users')->insert([
            [
                'id' => 1,
                'name' => 'Rosario',
                'email' => 'rosario@gmail.com',
                'password' => Hash::make('1234'),
                'rol' => 'Admin'
            ],
            [
                'id' => 2,
                'name' => 'Maria',
                'email' => 'maria@gmail.com',
                'password' => Hash::make('1234'),
                'rol' => 'Usuario'
            ],
            [
                'id' => 3,
                'name' => 'Fernando',
                'email' => 'fernando@gmail.com',
                'password' => Hash::make('12345'),
                'rol' => 'Usuario'
            ],
            [
                'id' => 4,
                'name' => 'José',
                'email' => 'jose@gmail.com',
                'password' => Hash::make('12345'),
                'rol' => 'Usuario'
            ]
        ]);
    }
}
