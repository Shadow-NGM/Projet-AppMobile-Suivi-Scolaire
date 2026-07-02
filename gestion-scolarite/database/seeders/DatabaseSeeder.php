<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema; 

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Création du compte Gestionnaire
        User::create([
            'name' => 'Nonguerma',
            'prenom' => 'Yoan',
            'email' => 'gestion@ecole.bf',
            'password' => Hash::make('password123'), // Sera haché automatiquement
            'role' => 'gestionnaire',
        ]);

        // 2. Création du compte Enseignant
        User::create([
            'name' => 'Kaboré',
            'prenom' => 'Ali',
            'email' => 'enseignant@ecole.bf',
            'password' => Hash::make('password123'),
            'role' => 'enseignant',
        ]);
        // 3. Création du compte parent
        User::create([
            'name' => 'Guenguéré',
            'prenom' => 'Josué',
            'email' => 'josue@gmail.com',
            'password' => Hash::make('josue123@'),
            'role' => 'parent',
        ]);

    }

}