<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->command->info('');
        $this->command->info('🌱 DÉMARRAGE DU SEEDING...');
        $this->command->info('━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━');
        $this->command->info('');

        // Ordre important : respecter les dépendances
        $this->call([
            UserSeeder::class,
            CategorySeeder::class,
            SupplierSeeder::class,
            ProductSeeder::class,
        ]);

        $this->command->info('');
        $this->command->info('━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━');
        $this->command->info('✅ SEEDING TERMINÉ AVEC SUCCÈS !');
        $this->command->info('');
        $this->command->info('📝 COMPTES DE TEST CRÉÉS:');
        $this->command->info('');
        $this->command->table(
            ['Rôle', 'Email', 'Mot de passe'],
            [
                ['Admin', 'admin@gestionstock.com', 'password123'],
                ['Gestionnaire', 'gestionnaire@gestionstock.com', 'password123'],
                ['Caissier', 'caissier1@gestionstock.com', 'password123'],
                ['Caissier', 'caissier2@gestionstock.com', 'password123'],
            ]
        );
        $this->command->info('');
        $this->command->info('🚀 Vous pouvez maintenant vous connecter !');
        $this->command->info('');
    }
}
