<?php

namespace App\Http\Controllers;

use App\Dto\Tab;
use App\Models\Category;

class RecipeController extends Controller
{
    public function index(?Category $category = null)
    {
        $recipes = collect([
            (object)[
                'title' => 'Poulet aux légumes colorés',
                'subtitle' => 'Rapide et sain pour 2 personnes',
                'image' => 'https://images.pexels.com/photos/1640777/pexels-photo-1640777.jpeg',
                'time_min' => 20,
                'time_max' => 35,
                'categories' => ['Rapide', 'Nutri +'],
                'tags' => [
                    (object)['name' => 'Healthy', 'color' => '#84cc16'],
                    (object)['name' => 'Économique', 'color' => '#22c55e']
                ],
                'ingredients' => [
                    ['name' => 'Poulet', 'quantity' => 200, 'unit' => 'g'],
                    ['name' => 'Carotte', 'quantity' => 100, 'unit' => 'g', 'note' => 'en rondelles'],
                    ['name' => 'Courgette', 'quantity' => 100, 'unit' => 'g', 'note' => 'en dés'],
                ],
                'steps' => [
                    ['position' => 1, 'content' => ['Couper les légumes', 'Découper le poulet']],
                    ['position' => 2, 'content' => ['Faire revenir l’oignon', 'Ajouter poulet']],
                    ['position' => 3, 'content' => ['Ajouter légumes', 'Cuire 10 min']],
                ],
            ],
            (object)[
                'title' => 'Salade de quinoa et pois chiches',
                'subtitle' => 'Végétarienne et rapide',
                'image' => 'https://images.pexels.com/photos/1640773/pexels-photo-1640773.jpeg',
                'time_min' => 10,
                'time_max' => 15,
                'categories' => ['Rapide', 'Végétarien'],
                'tags' => [
                    (object)['name' => 'Healthy', 'color' => '#84cc16'],
                    (object)['name' => 'Économique', 'color' => '#22c55e']
                ],
                'ingredients' => [
                    ['name' => 'Quinoa', 'quantity' => 100, 'unit' => 'g'],
                    ['name' => 'Pois chiches', 'quantity' => 150, 'unit' => 'g'],
                    ['name' => 'Tomate', 'quantity' => 50, 'unit' => 'g', 'note' => 'en dés'],
                ],
                'steps' => [
                    ['position' => 1, 'content' => ['Cuire le quinoa']],
                    ['position' => 2, 'content' => ['Mélanger quinoa et pois chiches']],
                    ['position' => 3, 'content' => ['Ajouter légumes et assaisonnement']],
                ],
            ],
            (object)[
                'title' => 'Pâtes au saumon et crème',
                'subtitle' => 'Confort food rapide',
                'image' => 'https://images.pexels.com/photos/1279330/pexels-photo-1279330.jpeg',
                'time_min' => 15,
                'time_max' => 25,
                'categories' => ['Rapide', 'Nutri +'],
                'tags' => [
                    (object)['name' => 'Healthy', 'color' => '#84cc16'],
                    (object)['name' => 'Économique', 'color' => '#22c55e']
                ],
                'ingredients' => [
                    ['name' => 'Pâtes', 'quantity' => 150, 'unit' => 'g'],
                    ['name' => 'Saumon', 'quantity' => 100, 'unit' => 'g'],
                    ['name' => 'Crème', 'quantity' => 50, 'unit' => 'ml'],
                ],
                'steps' => [
                    ['position' => 1, 'content' => ['Cuire les pâtes']],
                    ['position' => 2, 'content' => ['Faire revenir le saumon']],
                    ['position' => 3, 'content' => ['Ajouter crème et mélanger']],
                ],
            ],
        ]);

        $categories = Category::all()
            ->map(function ($cat) use ($category) {
                return new Tab(
                    $cat->name,
                    route('recipe.index', $cat),
                    $category?->id === $cat->id
                );
            })
            ->prepend(
                new Tab(
                    'Toutes',
                    '/',
                    $category === null
                )
            );

        return view('recipe.index', compact('recipes', 'categories'));
    }
}
