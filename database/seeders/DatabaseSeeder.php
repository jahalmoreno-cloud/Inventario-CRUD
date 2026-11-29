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
            ['email' => 'admin@inventario.com'],
            [
                'name' => 'Administrador Principal',
                'password' => Hash::make('admin123'),
                'role' => 'admin',
            ]
        );

        User::updateOrCreate(
            ['email' => 'vendedor@inventario.com'],
            [
                'name' => 'Vendedor Tienda',
                'password' => Hash::make('vendedor123'),
                'role' => 'vendedor',
            ]
        );
    }
}