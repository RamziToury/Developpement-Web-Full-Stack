<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Ajoute quelques produits de démonstration.
     * Commande : php artisan db:seed
     */
    public function run(): void
    {
        Product::create(['name' => 'Ordinateur portable', 'price' => 6500, 'quantity' => 8]);
        Product::create(['name' => 'Souris', 'price' => 80, 'quantity' => 15]);
        Product::create(['name' => 'Clavier', 'price' => 150, 'quantity' => 3]);
        Product::create(['name' => 'Ecran 24 pouces', 'price' => 1800, 'quantity' => 0]);
    }
}
