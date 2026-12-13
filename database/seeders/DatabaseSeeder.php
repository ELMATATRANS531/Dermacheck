<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@dermacheck.com'],
            [
                'name' => 'Administrador DermaCheck',
                'password' => Hash::make('Admin1234'),
                'rol' => 'administrador',
            ]
        );

        User::updateOrCreate(
            ['email' => 'juan.martinez@dermacheck.com'],
            [
                'name' => 'Dr. Juan Martínez',
                'password' => Hash::make('Derma1234'),
                'rol' => 'dermatologo',
            ]
        );
    }
}
