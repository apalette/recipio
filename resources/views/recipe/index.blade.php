@extends('layouts.app')

@section('content')
    <div class="min-h-screen bg-gray-50">
        <nav class="bg-white shadow-sm border-b border-gray-200">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex items-center justify-between h-16">
                    <div class="flex items-center space-x-8">
                        <h1 class="text-2xl font-bold text-gray-900">Recipio</h1>
                        <div class="flex space-x-4">
                            <a
                                href="#recettes"
                                class="px-4 py-2 rounded-md bg-gray-900 text-white hover:bg-gray-800 transition-colors"
                            >
                                Recettes
                            </a>
                            <a
                                href="#menu"
                                class="px-4 py-2 rounded-md text-gray-700 hover:bg-gray-100 transition-colors"
                            >
                                Menu
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </nav>

        <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
            <div class="mb-8">
                <h2 class="text-3xl font-bold text-gray-900 mb-2">Mes Recettes</h2>
                <p class="text-gray-600">Voici votre sélection de recettes</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach($recipes as $recipe)
                    <x-recipe :recipe="$recipe"/>
                @endforeach
            </div>
        </main>
    </div>
@endsection
