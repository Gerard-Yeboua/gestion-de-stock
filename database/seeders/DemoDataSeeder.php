<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Category;
use App\Models\Product;
use App\Models\StockMovement;
use App\Models\Sale;
use Illuminate\Support\Facades\Hash;

class DemoDataSeeder extends Seeder
{
    public function run()
    {
        // ════════════════════════════════════════════════════════
        // 1. RÉCUPÉRER UN UTILISATEUR EXISTANT
        // ════════════════════════════════════════════════════════

        $admin = User::where('role', 'admin')->first();

        if (!$admin) {
            $this->command->error('❌ Aucun utilisateur admin trouvé. Créez d\'abord un utilisateur admin.');
            return;
        }

        $this->command->info('👤 Utilisation de l\'utilisateur : ' . $admin->name);

        // ════════════════════════════════════════════════════════
        // 2. CRÉER DES CATÉGORIES
        // ════════════════════════════════════════════════════════

        $categories = [
            ['name' => 'Électronique', 'description' => 'Appareils électroniques et accessoires'],
            ['name' => 'Vêtements', 'description' => 'Habits et accessoires de mode'],
            ['name' => 'Alimentation', 'description' => 'Produits alimentaires'],
            ['name' => 'Maison', 'description' => 'Articles pour la maison'],
            ['name' => 'Sports', 'description' => 'Équipements sportifs'],
        ];

        $categoriesCreated = [];
        foreach ($categories as $catData) {
            $categoriesCreated[] = Category::firstOrCreate(['name' => $catData['name']], $catData);
        }

        // ════════════════════════════════════════════════════════
        // 3. CRÉER DES PRODUITS
        // ════════════════════════════════════════════════════════

        $products = [
            // Électronique
            ['name' => 'iPhone 15 Pro', 'category_id' => $categoriesCreated[0]->id, 'prix_achat' => 450000, 'prix_vente' => 650000, 'stock_actuel' => 15, 'stock_minimum' => 5],
            ['name' => 'Samsung Galaxy S24', 'category_id' => $categoriesCreated[0]->id, 'prix_achat' => 380000, 'prix_vente' => 550000, 'stock_actuel' => 20, 'stock_minimum' => 5],
            ['name' => 'MacBook Air M3', 'category_id' => $categoriesCreated[0]->id, 'prix_achat' => 800000, 'prix_vente' => 1200000, 'stock_actuel' => 8, 'stock_minimum' => 3],
            ['name' => 'AirPods Pro', 'category_id' => $categoriesCreated[0]->id, 'prix_achat' => 120000, 'prix_vente' => 180000, 'stock_actuel' => 30, 'stock_minimum' => 10],

            // Vêtements
            ['name' => 'Jean Levis 501', 'category_id' => $categoriesCreated[1]->id, 'prix_achat' => 25000, 'prix_vente' => 45000, 'stock_actuel' => 50, 'stock_minimum' => 15],
            ['name' => 'T-Shirt Nike', 'category_id' => $categoriesCreated[1]->id, 'prix_achat' => 8000, 'prix_vente' => 15000, 'stock_actuel' => 80, 'stock_minimum' => 20],
            ['name' => 'Basket Adidas', 'category_id' => $categoriesCreated[1]->id, 'prix_achat' => 35000, 'prix_vente' => 60000, 'stock_actuel' => 25, 'stock_minimum' => 10],

            // Alimentation
            ['name' => 'Riz 25kg', 'category_id' => $categoriesCreated[2]->id, 'prix_achat' => 12000, 'prix_vente' => 18000, 'stock_actuel' => 100, 'stock_minimum' => 30],
            ['name' => 'Huile 5L', 'category_id' => $categoriesCreated[2]->id, 'prix_achat' => 8000, 'prix_vente' => 12000, 'stock_actuel' => 60, 'stock_minimum' => 20],
            ['name' => 'Sucre 1kg', 'category_id' => $categoriesCreated[2]->id, 'prix_achat' => 800, 'prix_vente' => 1200, 'stock_actuel' => 150, 'stock_minimum' => 50],

            // Maison
            ['name' => 'Micro-ondes Samsung', 'category_id' => $categoriesCreated[3]->id, 'prix_achat' => 60000, 'prix_vente' => 90000, 'stock_actuel' => 12, 'stock_minimum' => 5],
            ['name' => 'Ventilateur', 'category_id' => $categoriesCreated[3]->id, 'prix_achat' => 15000, 'prix_vente' => 25000, 'stock_actuel' => 18, 'stock_minimum' => 8],

            // Sports
            ['name' => 'Ballon Football', 'category_id' => $categoriesCreated[4]->id, 'prix_achat' => 5000, 'prix_vente' => 8000, 'stock_actuel' => 40, 'stock_minimum' => 15],
            ['name' => 'Raquette Tennis', 'category_id' => $categoriesCreated[4]->id, 'prix_achat' => 25000, 'prix_vente' => 40000, 'stock_actuel' => 10, 'stock_minimum' => 5],
        ];

        $productsCreated = [];
        foreach ($products as $productData) {
            $productsCreated[] = Product::firstOrCreate(
                ['name' => $productData['name']],
                $productData
            );
        }

        // ════════════════════════════════════════════════════════
        // 4. CRÉER DES MOUVEMENTS DE STOCK (7 derniers jours)
        // ════════════════════════════════════════════════════════

        for ($i = 6; $i >= 0; $i--) {
            $date = now()->subDays($i);

            // Entrées (2-5 par jour)
            for ($j = 0; $j < rand(2, 5); $j++) {
                $product = $productsCreated[array_rand($productsCreated)];
                $quantiteAvant = $product->stock_actuel;
                $quantiteMouvement = rand(5, 20);

                StockMovement::create([
                    'product_id' => $product->id,
                    'user_id' => $admin->id,
                    'type_mouvement' => 'entree',
                    'quantite_avant' => $quantiteAvant,
                    'quantite_mouvement' => $quantiteMouvement,
                    'quantite_apres' => $quantiteAvant + $quantiteMouvement,
                    'created_at' => $date,
                    'updated_at' => $date,
                ]);

                // Mettre à jour le stock du produit
                $product->stock_actuel += $quantiteMouvement;
                $product->save();
            }

            // Sorties (1-3 par jour)
            for ($j = 0; $j < rand(1, 3); $j++) {
                $product = $productsCreated[array_rand($productsCreated)];
                $quantiteAvant = $product->stock_actuel;
                $quantiteMouvement = rand(1, min(10, $quantiteAvant)); // Ne pas sortir plus que le stock

                if ($quantiteMouvement > 0) {
                    StockMovement::create([
                        'product_id' => $product->id,
                        'user_id' => $admin->id,
                        'type_mouvement' => 'sortie',
                        'quantite_avant' => $quantiteAvant,
                        'quantite_mouvement' => $quantiteMouvement,
                        'quantite_apres' => $quantiteAvant - $quantiteMouvement,
                        'created_at' => $date,
                        'updated_at' => $date,
                    ]);

                    // Mettre à jour le stock du produit
                    $product->stock_actuel -= $quantiteMouvement;
                    $product->save();
                }
            }
        }

        // ════════════════════════════════════════════════════════
        // 5. CRÉER DES VENTES (7 derniers jours)
        // ════════════════════════════════════════════════════════

        $this->command->info('💰 Création des ventes...');

        for ($i = 6; $i >= 0; $i--) {
            $date = now()->subDays($i);

            // 3-8 ventes par jour
            for ($j = 0; $j < rand(3, 8); $j++) {
                // Calculer le montant total pour cette vente
                $nbItems = rand(1, 4); // 1 à 4 articles par vente
                $totalAmount = 0;

                // Calculer le montant total
                for ($k = 0; $k < $nbItems; $k++) {
                    $product = $productsCreated[array_rand($productsCreated)];
                    $quantity = rand(1, 3);
                    $totalAmount += $product->prix_vente * $quantity;
                }

                try {
                    Sale::create([
                        'cashier_id' => $admin->id,
                        'customer_name' => 'Client ' . rand(1, 100),
                        'customer_phone' => '0' . rand(100000000, 999999999),
                        'total_amount' => $totalAmount,
                        'items_count' => $nbItems,
                        'created_at' => $date,
                        'updated_at' => $date,
                    ]);
                } catch (\Exception $e) {
                    $this->command->warn('⚠️  Erreur création vente : ' . $e->getMessage());
                }
            }
        }

        $this->command->info('✅ Données de démonstration créées avec succès !');
        $this->command->info('📦 ' . count($categoriesCreated) . ' catégories');
        $this->command->info('📊 ' . count($productsCreated) . ' produits');
        $this->command->info('🔄 ' . StockMovement::count() . ' mouvements de stock');
        $this->command->info('💰 ' . Sale::count() . ' ventes');
    }
}
