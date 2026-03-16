<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Supplier;

class SupplierSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $suppliers = [
            [
                'name' => 'Pharmacie Centrale CI',
                'contact' => 'Koné Ibrahim',
                'telephone' => '+225 27 20 00 00 00',
                'email' => 'contact@pharmacentrale.ci',
                'adresse' => 'Boulevard Latrille, Abidjan Plateau',
            ],
            [
                'name' => 'UBIPHARM',
                'contact' => 'Kouamé Ange',
                'telephone' => '+225 27 20 11 11 11',
                'email' => 'info@ubipharm.ci',
                'adresse' => 'Zone Industrielle, Yopougon',
            ],
            [
                'name' => 'Sogepharm',
                'contact' => 'Traoré Moussa',
                'telephone' => '+225 27 20 22 22 22',
                'email' => 'sogepharm@aviso.ci',
                'adresse' => 'Rue du Commerce, Treichville',
            ],
            [
                'name' => 'Copharmed',
                'contact' => 'N\'Guessan Marie',
                'telephone' => '+225 27 20 33 33 33',
                'email' => 'contact@copharmed.ci',
                'adresse' => 'Avenue Chardy, Cocody',
            ],
            [
                'name' => 'Laborex CI',
                'contact' => 'Diabaté Seydou',
                'telephone' => '+225 27 20 44 44 44',
                'email' => 'info@laborex.ci',
                'adresse' => 'Boulevard VGE, Marcory',
            ],
        ];

        foreach ($suppliers as $supplier) {
            Supplier::create($supplier);
        }

        $this->command->info('✅ ' . count($suppliers) . ' fournisseurs créés avec succès');
    }
}