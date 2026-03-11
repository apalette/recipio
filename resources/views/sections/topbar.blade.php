@php
    use Filament\Facades\Filament;
@endphp

<nav class="bg-white shadow-sm border-b border-gray-200">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between h-16">
            <div class="flex items-center space-x-8">
                <h1 class="text-2xl font-bold text-gray-900">Recipio</h1>
                <div class="flex space-x-4">
                    <a
                        href="{{ route('recipe.index') }}"
                        class="px-4 py-2 rounded-md {{ request()->routeIs('recipe.index') ? 'bg-gray-900 text-white hover:bg-gray-800' : 'text-gray-700 hover:bg-gray-100' }} transition-colors"
                    >
                        Recettes
                    </a>
                    <a
                        href="#menu"
                        class="px-4 py-2 rounded-md text-gray-700 hover:bg-gray-100 transition-colors"
                    >
                        Menu
                    </a>
                    <a
                        href="{{ Filament::getPanel('admin')->getUrl() }}"
                        class="px-4 py-2 rounded-md {{ Str::startsWith('admin', request()->route()->uri()) ? 'bg-gray-900 text-white hover:bg-gray-800' : 'text-gray-700 hover:bg-gray-100' }} transition-colors"
                    >
                        Administration
                    </a>
                </div>
            </div>
        </div>
    </div>
</nav>
