<div class="bg-white rounded-lg shadow-md overflow-hidden hover:shadow-lg transition-shadow">
    @if($recipe->image)
        <div class="relative h-48 overflow-hidden">
            <img src="{{ $recipe->image }}" alt="{{ $recipe->title }}"/>
        </div>
    @endif

    <div class="p-5">
        <h3 class="text-xl font-semibold text-gray-900 mb-1">{{ $recipe->title }}</h3>
        @if($recipe->subtitle)
            <p class="text-sm text-gray-600 mb-3">{{ $recipe->subtitle }}</p>
        @endif

        <div class="flex items-center text-gray-600 mb-3">
            @svg('heroicon-o-clock', ['width' => 18, 'height' => 18, 'class' => 'mr-2'])
            <span class="text-sm">{{ $recipe->time_min }} - {{ $recipe->time_max }} min</span>
        </div>

        @if(count($recipe->tags) > 0)
            <div class="flex flex-wrap gap-2">
                @foreach($recipe->tags as $tag)
                    <span
                        class="px-3 py-1 rounded-full text-xs font-medium text-white"
                        style="background-color: {{ $tag->color }}">
                        {{ $tag->name }}
                    </span>
                @endforeach
            </div>
        @endif
    </div>
</div>
