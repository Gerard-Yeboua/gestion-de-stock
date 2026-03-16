<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            [
                'name' => 'Médicaments',
                'description' => 'Produits pharmaceutiques et médicaments',
            ],
            [
                'name' => 'Parapharmacie',
                'description' => 'Produits de soin et d\'hygiène',
            ],
            [
                'name' => 'Matériel médical',
                'description' => 'Équipements et matériel médical',
            ],
            [
                'name' => 'Alimentation',
                'description' => 'Produits alimentaires et boissons',
            ],
            [
                'name' => 'Hygiène',
                'description' => 'Produits d\'hygiène personnelle',
            ],
            [
                'name' => 'Cosmétiques',
                'description' => 'Produits de beauté et cosmétiques',
            ],
            [
                'name' => 'Bébé',
                'description' => 'Produits pour bébé et enfants',
            ],
            [
                'name' => 'Vitamines',
                'description' => 'Compléments alimentaires et vitamines',
            ],
            [
                'name' => 'Équipement',
                'description' => 'Matériel et équipement divers',
            ],
            [
                'name' => 'Autres',
                'description' => 'Produits divers',
            ],
        ];

        foreach ($categories as $category) {
            Category::create($category);
        }

        $this->command->info('✅ ' . count($categories) . ' catégories créées avec succès');
    }
}
