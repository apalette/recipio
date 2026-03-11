<?php

use App\Http\Controllers\RecipeController;
use Illuminate\Support\Facades\Route;

Route::get('/{category?}', [RecipeController::class, 'index'])->name('recipe.index');
