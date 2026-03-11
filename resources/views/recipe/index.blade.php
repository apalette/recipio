@extends('layouts.app')

@section('content')
    <div class="min-h-screen bg-gray-50">
        @include('sections.topbar')

        <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
            <div class="mb-8">
                <h2 class="text-3xl font-bold text-gray-900 mb-2">Mes Recettes</h2>
                <p class="text-gray-600">Voici votre sélection de recettes</p>
            </div>

            <div class="mb-4">
                <x-blocks.tabs :items="$categories"/>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach($recipes as $recipe)
                    <x-recipe :recipe="$recipe"/>
                @endforeach
            </div>
        </main>
    </div>
@endsection
