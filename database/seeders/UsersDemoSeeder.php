<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;

class UsersDemoSeeder extends Seeder
{
    public function run(): void
    {
        // Evita erro quando mundail_matches tem FK para users (em alguns MySQL configs)
        User::query()->delete();


        User::create([
            'name' => 'João',
            'email' => 'joao@example.com',
            'password' => bcrypt('password'),
        ]);

        User::create([
            'name' => 'Maria',
            'email' => 'maria@example.com',
            'password' => bcrypt('password'),
        ]);

        User::create([
            'name' => 'Pedro',
            'email' => 'pedro@example.com',
            'password' => bcrypt('password'),
        ]);
    }
}

