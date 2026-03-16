<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class CreateAdminUser extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'stock:create-admin';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Créer un utilisateur administrateur';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('👤 Création d\'un utilisateur administrateur');
        $this->newLine();

        $name = $this->ask('Nom complet');
        $email = $this->ask('Email');

        // Vérifier si l'email existe déjà
        if (User::where('email', $email)->exists()) {
            $this->error('❌ Cet email existe déjà !');
            return Command::FAILURE;
        }

        $password = $this->secret('Mot de passe (min. 8 caractères)');
        $passwordConfirm = $this->secret('Confirmer le mot de passe');

        if ($password !== $passwordConfirm) {
            $this->error('❌ Les mots de passe ne correspondent pas !');
            return Command::FAILURE;
        }

        if (strlen($password) < 8) {
            $this->error('❌ Le mot de passe doit contenir au moins 8 caractères !');
            return Command::FAILURE;
        }

        try {
            $user = User::create([
                'name' => $name,
                'email' => $email,
                'password' => Hash::make($password),
                'role' => 'admin',
                'email_verified_at' => now(),
            ]);

            $this->newLine();
            $this->info('✅ Administrateur créé avec succès !');
            $this->newLine();
            $this->table(
                ['ID', 'Nom', 'Email', 'Rôle'],
                [[$user->id, $user->name, $user->email, $user->role]]
            );

            return Command::SUCCESS;
        } catch (\Exception $e) {
            $this->error('❌ Erreur lors de la création : ' . $e->getMessage());
            return Command::FAILURE;
        }
    }
}
