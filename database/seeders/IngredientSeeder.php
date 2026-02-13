<?php

namespace Database\Seeders;

use App\Models\Ingredient;
use App\Models\IngredientGroup;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class IngredientSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $ingredients = [
            'Légumes' => ['Carotte', 'Courgette', 'Tomate', 'Oignon', 'Poivron'],
            'Fruits' => ['Pomme', 'Banane', 'Citron'],
            'Féculents' => ['Riz', 'Pâtes', 'Pommes de terre'],
            'Protéines' => ['Poulet', 'Œuf', 'Tofu', 'Saumon'],
            'Produits laitiers' => ['Lait', 'Crème', 'Fromage râpé'],
            'Épices' => ['Sel', 'Poivre', 'Paprika', 'Curry'],
            'Herbes' => ['Persil', 'Basilic', 'Ciboulette'],
            'Sauces' => ['Sauce soja', 'Ketchup', 'Mayonnaise'],
            'Huiles' => ['Huile d’olive', 'Huile de tournesol'],
            'Autres' => ['Chocolat', 'Sucre', 'Farine'],
        ];

        foreach ($ingredients as $groupName => $names) {
            $group = IngredientGroup::firstOrCreate(['name' => $groupName]);

            foreach ($names as $name) {
                Ingredient::firstOrCreate([
                    'name' => $name,
                    'ingredient_group_id' => $group->id,
                ]);
            }
        }
    }
}
