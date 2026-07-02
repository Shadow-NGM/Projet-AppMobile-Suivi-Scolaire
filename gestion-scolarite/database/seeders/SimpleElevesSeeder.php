<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;

class SimpleElevesSeeder extends Seeder
{
    public function run(): void
    {
        // Désactiver les contraintes
        Schema::disableForeignKeyConstraints();

        // Nettoyer les tables concernées
        DB::table('parent_eleves')->truncate();
        DB::table('eleves')->truncate();
        DB::table('ecole_classes')->truncate();
        DB::table('users')->where('role', 'parent')->delete();

        // 1. CRÉER 3 CLASSES
        $classe1 = DB::table('ecole_classes')->insertGetId([
            'nom' => 'CP1',
            'frais_scolarite' => 50000,
            'annee_scolaire' => '2025-2026',
            'created_at' => now(),
            'updated_at' => now()
        ]);

        $classe2 = DB::table('ecole_classes')->insertGetId([
            'nom' => 'CE1',
            'frais_scolarite' => 60000,
            'annee_scolaire' => '2025-2026',
            'created_at' => now(),
            'updated_at' => now()
        ]);

        $classe3 = DB::table('ecole_classes')->insertGetId([
            'nom' => 'CM1',
            'frais_scolarite' => 75000,
            'annee_scolaire' => '2025-2026',
            'created_at' => now(),
            'updated_at' => now()
        ]);

        // 2. CRÉER 2 PARENTS
        $parent1 = DB::table('users')->insertGetId([
            'name' => 'DIALLO',
            'prenom' => 'Mamadou',
            'email' => 'diallo@test.com',
            'password' => Hash::make('password'),
            'telephone' => '70112233',
            'role' => 'parent',
            'password_changed' => true,
            'created_at' => now(),
            'updated_at' => now()
        ]);

        $parent2 = DB::table('users')->insertGetId([
            'name' => 'TRAORE',
            'prenom' => 'Fatoumata',
            'email' => 'traore@test.com',
            'password' => Hash::make('password'),
            'telephone' => '70112244',
            'role' => 'parent',
            'password_changed' => true,
            'created_at' => now(),
            'updated_at' => now()
        ]);

        // 3. CRÉER DES ÉLÈVES
        $eleves = [
            [
                'nom' => 'DIALLO',
                'prenom' => 'Ali',
                'date_naissance' => '2016-05-10',
                'sexe' => 'M',
                'ecole_classe_id' => $classe1,
                'parent_id' => $parent1
            ],
            [
                'nom' => 'DIALLO',
                'prenom' => 'Aminata',
                'date_naissance' => '2015-08-15',
                'sexe' => 'F',
                'ecole_classe_id' => $classe2,
                'parent_id' => $parent1
            ],
            [
                'nom' => 'TRAORE',
                'prenom' => 'Ibrahim',
                'date_naissance' => '2014-12-20',
                'sexe' => 'M',
                'ecole_classe_id' => $classe2,
                'parent_id' => $parent2
            ],
            [
                'nom' => 'TRAORE',
                'prenom' => 'Mariam',
                'date_naissance' => '2013-03-25',
                'sexe' => 'F',
                'ecole_classe_id' => $classe3,
                'parent_id' => $parent2
            ],
            [
                'nom' => 'DIALLO',
                'prenom' => 'Oumar',
                'date_naissance' => '2017-07-30',
                'sexe' => 'M',
                'ecole_classe_id' => $classe1,
                'parent_id' => $parent1
            ],
        ];

        $eleveIds = [];
        foreach ($eleves as $eleve) {
            $parentId = $eleve['parent_id'];
            unset($eleve['parent_id']);
            
            $eleveId = DB::table('eleves')->insertGetId(array_merge($eleve, [
                'statut_scolaire' => 'actif',
                'redouble' => false,
                'created_at' => now(),
                'updated_at' => now()
            ]));
            
            $eleveIds[] = $eleveId;

            // Lier parent-enfant
            DB::table('parent_eleves')->insert([
                'parent_id' => $parentId,
                'eleve_id' => $eleveId,
                'lien' => ['pere', 'mere', 'tuteur'][rand(0, 2)],
                'created_at' => now(),
                'updated_at' => now()
            ]);
        }

        // Réactiver les contraintes
        Schema::enableForeignKeyConstraints();

        // Afficher le résumé
        $this->command->info('✅ ' . count($eleves) . ' élèves créés avec succès !');
        $this->command->info('👤 Parents: DIALLO Mamadou et TRAORE Fatoumata');
        $this->command->info('🏫 Classes: CP1, CE1, CM1');
    }
}