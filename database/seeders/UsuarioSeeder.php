<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UsuarioSeeder extends Seeder
{
    public function run(): void
    {
        // firstOrCreate: se puede ejecutar varias veces sin duplicar el usuario.
        User::firstOrCreate(
            ['email' => 'admin@botica.test'],
            ['name' => 'Administrador', 'password' => Hash::make('Botica2026')]
        );
    }
}
