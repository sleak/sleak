@props([
    'name' => null,
    'inactive' => 'text-gray-900',
    'active' => 'text-primary-600',
])

@php($menu = Navi::build($name))

@if ($menu->isNotEmpty())
    <div {{ $attributes->merge(['class' => 'hidden lg:flex lg:gap-x-6']) }}>
        @foreach ($menu->all() as $item)
            @if ($item->children)
                <div class="relative flex">
                    <button 
                        type="button" 
                        :aria-expanded="dropdownMenuOpen ? 'true' : 'false'"
                        @click="dropdownMenuOpen = !dropdownMenuOpen"
                        @click.away="dropdownMenuOpen = false"
                        @class([
                            'flex items-center gap-x-1 text-sm/6 font-semibold',
                            $item->classes,
                            $inactive => ! $item->active,
                            $active => $item->active,
                        ])
                    >
                        {{ $item->label }}
                        
                        <svg 
                            class="size-5 flex-none text-gray-400 transition-transform duration-200" 
                            :class="{ 'rotate-180': dropdownMenuOpen }"
                            viewBox="0 0 20 20" 
                            fill="currentColor" 
                            aria-hidden="true" 
                            data-slot="icon"
                        >
                            <path fill-rule="evenodd" d="M5.22 8.22a.75.75 0 0 1 1.06 0L10 11.94l3.72-3.72a.75.75 0 1 1 1.06 1.06l-4.25 4.25a.75.75 0 0 1-1.06 0L5.22 9.28a.75.75 0 0 1 0-1.06Z" clip-rule="evenodd" />
                        </svg>
                    </button>

                    <div 
                        x-show="dropdownMenuOpen"
                        x-transition:enter="transition ease-out duration-200"
                        x-transition:enter-start="opacity-0 translate-y-1"
                        x-transition:enter-end="opacity-100 translate-y-0"
                        x-transition:leave="transition ease-in duration-150"
                        x-transition:leave-start="opacity-100 translate-y-0"
                        x-transition:leave-end="opacity-0 translate-y-1"
                        class="absolute top-full -right-8 z-50 mt-3 w-screen max-w-xs overflow-hidden rounded-3xl bg-white shadow-lg ring-1 ring-gray-900/5"
                        x-cloak
                    >
                        <div class="p-4">
                            @foreach ($item->children as $child)
                                <div class="group relative flex items-center gap-x-6 rounded-lg p-4 text-sm/6 hover:bg-gray-50">
                                    <div class="flex-auto">
                                        <a href="{{ $child->url }}" @class([
                                            'block text-md font-semibold',
                                            $child->classes,
                                            $inactive => ! $child->active,
                                            $active => $child->active,
                                        ])>
                                            {{ $child->label }}
                                            <span class="absolute inset-0"></span>
                                        </a>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            @else
                <a 
                    @class([
                        'flex items-center gap-x-1 text-sm/6 font-semibold',
                        $item->classes,
                        $inactive => ! $item->active,
                        $active => $item->active,
                    ])
                    href="{{ $item->url }}"
                >
                    {{ $item->label }}
                </a>
            @endif
        @endforeach
    </div>
@endif
