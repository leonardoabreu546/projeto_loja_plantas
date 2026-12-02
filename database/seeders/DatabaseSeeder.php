<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            CategoriaSeeder::class,
            PlantaSeeder::class,
        ]);

        // Create admin user directly (without factory - avoids Faker dependency in production)
        User::firstOrCreate(
            ['email' => 'admin@lojadeplantas.pt'],
            [
                'name' => 'Administrador',
                'email' => 'admin@lojadeplantas.pt',
                'password' => Hash::make('password'),
                'is_admin' => true,
                'email_verified_at' => now(),
            ]
        );
    }
}
