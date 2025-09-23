<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::factory(10)->create();    // crea 10 usuarios de prueba

        User::factory()->create([      // crea un usuario fijo
            'name' => 'Test User',
            'email' => 'test@example.com',
        ]);
    }
}
