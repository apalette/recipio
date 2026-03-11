@props(['items' => []])

<div>
    {{-- Mobile --}}
    <div class="grid grid-cols-1 sm:hidden">
        <select aria-label="Select a tab"
                onchange="if (this.value) window.location.href = this.value"
                class="col-start-1 row-start-1 w-full appearance-none rounded-md bg-white py-2 pl-3 pr-8 text-base text-gray-900 outline outline-1 -outline-offset-1 outline-gray-300 focus:outline focus:outline-2 focus:-outline-offset-2 focus:outline-indigo-600">

            @foreach ($items as $item)
                <option value="{{ $item->url }}" @selected($item->current)>
                    {{ $item->name }}
                </option>
            @endforeach

        </select>

        <svg viewBox="0 0 16 16" fill="currentColor" aria-hidden="true"
             class="pointer-events-none col-start-1 row-start-1 mr-2 size-5 self-center justify-self-end fill-gray-500">
            <path
                d="M4.22 6.22a.75.75 0 0 1 1.06 0L8 8.94l2.72-2.72a.75.75 0 1 1 1.06 1.06l-3.25 3.25a.75.75 0 0 1-1.06 0L4.22 7.28a.75.75 0 0 1 0-1.06Z"
                clip-rule="evenodd" fill-rule="evenodd"/>
        </svg>
    </div>

    {{-- Desktop --}}
    <div class="hidden sm:block">
        <nav aria-label="Tabs" class="flex space-x-4">
            @foreach ($items as $item)
                <a href="{{ $item->url }}"
                   @if($item->current) aria-current="page" @endif
                   class="rounded-md px-3 py-2 text-sm font-medium
                        {{ $item->current ?
                            'bg-gray-800 text-white'
                            : 'text-gray-500 hover:text-gray-700' }}">
                    {{ $item->name }}
                </a>
            @endforeach
        </nav>
    </div>
</div>
