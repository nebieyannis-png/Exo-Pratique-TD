<?php

namespace Database\Seeders;

use App\Models\VenteModel;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class venteSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // cree des ventes
        VenteModel::create([
            'description' => 'Vente produit A',
            'montant' => 150.00,
        ]);

        VenteModel::create([
            'description' => 'Vente produit B',
            'montant' => 250,
        ]);

        VenteModel::create([
            'description' => 'Vente produit C',
            'montant' => 1000,
        ]);

        VenteModel::create([
            'description' => 'Vente produit D',
            'montant' => 30000,
        ]);

        VenteModel::create([
            'description' => 'Vente produit E',
            'montant' => 175.75,
        ]);
    }
}
