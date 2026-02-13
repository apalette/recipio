<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Ingredient;
use App\Models\Recipe;
use App\Models\RecipeIngredient;
use App\Models\RecipeStep;
use App\Models\Tag;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class RecipeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // On vérifie si la recette existe
        $recipeTitle = 'Poulet aux légumes colorés';
        $recipe = Recipe::where('title', $recipeTitle)->first();

        if (!$recipe) {
            // On crée la recette
            $recipe = Recipe::create([
                'title' => $recipeTitle,
                'subtitle' => 'Une recette rapide et saine pour 2 personnes',
                'time_min' => 20,
                'time_max' => 35,
                'photo_path' => null,
            ]);

            // On associe des catégories
            $categories = Category::whereIn('name', ['Rapide', 'Healthy'])->get();
            $recipe->categories()->attach($categories);

            // On associe des tags
            $tags = Tag::whereIn('name', ['Peu de vaisselle', 'Rapide'])->get();
            $recipe->tags()->attach($tags);

            // On associe des ingrédients
            $ingredientsData = [
                ['name' => 'Poulet', 'quantity' => 200, 'unit' => 'g', 'note' => null],
                ['name' => 'Carotte', 'quantity' => 100, 'unit' => 'g', 'note' => 'en rondelles'],
                ['name' => 'Courgette', 'quantity' => 100, 'unit' => 'g', 'note' => 'en dés'],
                ['name' => 'Oignon', 'quantity' => 50, 'unit' => 'g', 'note' => 'émincé'],
                ['name' => 'Huile d’olive', 'quantity' => 1, 'unit' => 'c.à.s', 'note' => null],
                ['name' => 'Sel', 'quantity' => null, 'unit' => null, 'note' => null],
                ['name' => 'Poivre', 'quantity' => null, 'unit' => null, 'note' => null],
            ];

            foreach ($ingredientsData as $data) {
                $ingredient = Ingredient::where('name', $data['name'])->first();
                if ($ingredient) {
                    RecipeIngredient::firstOrCreate([
                        'recipe_id' => $recipe->id,
                        'ingredient_id' => $ingredient->id,
                    ], [
                        'quantity' => $data['quantity'],
                        'unit' => $data['unit'],
                        'note' => $data['note'],
                        'position' => 0,
                    ]);
                }
            }

            // On ajoute les étapes
            $steps = [
                [
                    'content' => [
                        'Couper les carottes, courgettes et oignon.',
                        'Découper le poulet en morceaux.'
                    ],
                    'photo_path' => null
                ],
                [
                    'content' => [
                        'Faire chauffer l’huile d’olive dans une poêle.',
                        'Faire revenir l’oignon 2 min.'
                    ],
                    'photo_path' => null
                ],
                [
                    'content' => [
                        'Ajouter le poulet et cuire 5 min.',
                        'Ajouter les légumes et cuire encore 10 min.'
                    ],
                    'photo_path' => null
                ],
                [
                    'content' => [
                        'Assaisonner avec sel et poivre.',
                        'Servir chaud.'
                    ],
                    'photo_path' => null
                ],
            ];

            foreach ($steps as $index => $stepData) {
                RecipeStep::firstOrCreate([
                    'recipe_id' => $recipe->id,
                    'position' => $index + 1,
                ], [
                    'content' => json_encode($stepData['content']),
                    'photo_path' => $stepData['photo_path'],
                ]);
            }
        }
    }
}
