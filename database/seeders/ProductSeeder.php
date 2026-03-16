<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;
use App\Models\Category;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $products = [
            // Médicaments
            ['name' => 'Paracétamol 500mg', 'category' => 'Médicaments', 'code_barre' => '3401598763216', 'prix_achat' => 500, 'prix_vente' => 750, 'stock' => 200, 'min' => 50],
            ['name' => 'Ibuprofène 400mg', 'category' => 'Médicaments', 'code_barre' => '3401597186424', 'prix_achat' => 800, 'prix_vente' => 1200, 'stock' => 150, 'min' => 40],
            ['name' => 'Amoxicilline 500mg', 'category' => 'Médicaments', 'code_barre' => '3401596780127', 'prix_achat' => 2000, 'prix_vente' => 3000, 'stock' => 100, 'min' => 30],
            ['name' => 'Doliprane 1000mg', 'category' => 'Médicaments', 'code_barre' => '3401598776526', 'prix_achat' => 1500, 'prix_vente' => 2200, 'stock' => 180, 'min' => 50],
            ['name' => 'Aspirine 500mg', 'category' => 'Médicaments', 'code_barre' => '3401597458237', 'prix_achat' => 600, 'prix_vente' => 900, 'stock' => 120, 'min' => 30],
            ['name' => 'Efferalgan 1g', 'category' => 'Médicaments', 'code_barre' => '3401599874562', 'prix_achat' => 1200, 'prix_vente' => 1800, 'stock' => 5, 'min' => 30], // Stock bas
            ['name' => 'Ciprofloxacine 500mg', 'category' => 'Médicaments', 'code_barre' => '3401596234789', 'prix_achat' => 3500, 'prix_vente' => 5000, 'stock' => 0, 'min' => 20], // Rupture
            ['name' => 'Métronidazole 500mg', 'category' => 'Médicaments', 'code_barre' => '3401598123456', 'prix_achat' => 1800, 'prix_vente' => 2700, 'stock' => 80, 'min' => 25],

            // Parapharmacie
            ['name' => 'Gel douche Nivea', 'category' => 'Parapharmacie', 'code_barre' => '4005808739530', 'prix_achat' => 1500, 'prix_vente' => 2500, 'stock' => 60, 'min' => 20],
            ['name' => 'Savon Dove', 'category' => 'Parapharmacie', 'code_barre' => '8711700959538', 'prix_achat' => 800, 'prix_vente' => 1500, 'stock' => 90, 'min' => 30],
            ['name' => 'Shampoing Head & Shoulders', 'category' => 'Parapharmacie', 'code_barre' => '8001090379528', 'prix_achat' => 2000, 'prix_vente' => 3200, 'stock' => 45, 'min' => 15],
            ['name' => 'Dentifrice Colgate', 'category' => 'Parapharmacie', 'code_barre' => '8714789732688', 'prix_achat' => 1000, 'prix_vente' => 1800, 'stock' => 100, 'min' => 30],

            // Matériel médical
            ['name' => 'Thermomètre digital', 'category' => 'Matériel médical', 'code_barre' => '6942138912345', 'prix_achat' => 3000, 'prix_vente' => 5000, 'stock' => 25, 'min' => 10],
            ['name' => 'Tensiomètre automatique', 'category' => 'Matériel médical', 'code_barre' => '6942138967890', 'prix_achat' => 15000, 'prix_vente' => 22000, 'stock' => 15, 'min' => 5],
            ['name' => 'Bandage élastique', 'category' => 'Matériel médical', 'code_barre' => '5410038612345', 'prix_achat' => 500, 'prix_vente' => 1000, 'stock' => 150, 'min' => 40],
            ['name' => 'Gants latex (boîte)', 'category' => 'Matériel médical', 'code_barre' => '6942139812345', 'prix_achat' => 2500, 'prix_vente' => 4000, 'stock' => 50, 'min' => 15],
            ['name' => 'Masques chirurgicaux (boîte 50)', 'category' => 'Matériel médical', 'code_barre' => '6942139887654', 'prix_achat' => 3000, 'prix_vente' => 5000, 'stock' => 80, 'min' => 20],

            // Vitamines
            ['name' => 'Vitamine C 1000mg', 'category' => 'Vitamines', 'code_barre' => '3401597123456', 'prix_achat' => 2500, 'prix_vente' => 4000, 'stock' => 70, 'min' => 20],
            ['name' => 'Vitamine D3', 'category' => 'Vitamines', 'code_barre' => '3401597234567', 'prix_achat' => 3000, 'prix_vente' => 4500, 'stock' => 2, 'min' => 15], // Stock bas
            ['name' => 'Multivitamines', 'category' => 'Vitamines', 'code_barre' => '3401597345678', 'prix_achat' => 3500, 'prix_vente' => 5500, 'stock' => 55, 'min' => 15],
            ['name' => 'Calcium + Magnésium', 'category' => 'Vitamines', 'code_barre' => '3401597456789', 'prix_achat' => 4000, 'prix_vente' => 6000, 'stock' => 40, 'min' => 10],

            // Bébé
            ['name' => 'Couches Pampers T4', 'category' => 'Bébé', 'code_barre' => '8001090379542', 'prix_achat' => 8000, 'prix_vente' => 12000, 'stock' => 30, 'min' => 10],
            ['name' => 'Lingettes bébé', 'category' => 'Bébé', 'code_barre' => '8001090379559', 'prix_achat' => 1500, 'prix_vente' => 2500, 'stock' => 60, 'min' => 20],
            ['name' => 'Lait infantile 1er âge', 'category' => 'Bébé', 'code_barre' => '7613034626844', 'prix_achat' => 12000, 'prix_vente' => 18000, 'stock' => 25, 'min' => 10],
            ['name' => 'Biberons (lot de 2)', 'category' => 'Bébé', 'code_barre' => '3401597567890', 'prix_achat' => 4000, 'prix_vente' => 6500, 'stock' => 20, 'min' => 8],

            // Cosmétiques
            ['name' => 'Crème hydratante Nivea', 'category' => 'Cosmétiques', 'code_barre' => '4005808739547', 'prix_achat' => 2500, 'prix_vente' => 4000, 'stock' => 40, 'min' => 15],
            ['name' => 'Lotion corporelle Vaseline', 'category' => 'Cosmétiques', 'code_barre' => '8712561123456', 'prix_achat' => 2000, 'prix_vente' => 3500, 'stock' => 50, 'min' => 15],
            ['name' => 'Déodorant Rexona', 'category' => 'Cosmétiques', 'code_barre' => '8711700123456', 'prix_achat' => 1500, 'prix_vente' => 2500, 'stock' => 70, 'min' => 20],

            // Hygiène
            ['name' => 'Mouchoirs en papier', 'category' => 'Hygiène', 'code_barre' => '3401597678901', 'prix_achat' => 300, 'prix_vente' => 500, 'stock' => 200, 'min' => 50],
            ['name' => 'Papier toilette (pack 12)', 'category' => 'Hygiène', 'code_barre' => '3401597789012', 'prix_achat' => 3000, 'prix_vente' => 5000, 'stock' => 100, 'min' => 30],
            ['name' => 'Serviettes hygiéniques', 'category' => 'Hygiène', 'code_barre' => '8001090123456', 'prix_achat' => 1500, 'prix_vente' => 2500, 'stock' => 80, 'min' => 25],
            ['name' => 'Cotons-tiges (boîte)', 'category' => 'Hygiène', 'code_barre' => '3401597890123', 'prix_achat' => 500, 'prix_vente' => 1000, 'stock' => 120, 'min' => 30],
        ];

        foreach ($products as $productData) {
            $category = Category::where('name', $productData['category'])->first();

            if ($category) {
                Product::create([
                    'category_id' => $category->id,
                    'name' => $productData['name'],
                    'code_barre' => $productData['code_barre'],
                    'description' => null,
                    'prix_achat' => $productData['prix_achat'],
                    'prix_vente' => $productData['prix_vente'],
                    'stock_actuel' => $productData['stock'],
                    'stock_minimum' => $productData['min'],
                    'unite' => 'pièce',
                ]);
            }
        }

        $this->command->info('✅ ' . count($products) . ' produits créés avec succès');
        $this->command->warn('⚠️  Certains produits ont un stock bas ou sont en rupture');
    }
}
