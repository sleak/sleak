<div {!! $wrapperAttrHtml !!}>
    @if($leadingIconComponent)
        <div class="absolute left-2.5 top-1/2 -translate-y-1/2 text-gray-500 contrast-more:text-black">
            <x-dynamic-component :component="$leadingIconComponent" class="size-5" />
        </div>
    @endif

    @if($hasPasswordToggle)
        <div x-data="{ showPassword: false }" class="contents">
            <input 
                x-bind:type="showPassword ? 'text' : 'password'"
                {!! $inputAttrHtml !!}
            >
            <button 
                type="button" 
                x-on:click="showPassword = !showPassword" 
                class="absolute right-2.5 top-1/2 -translate-y-1/2 text-gray-700 contrast-more:text-black" 
                aria-label="{!!  __('Toggle password visibility', 'sleak') !!}"
            >
                <x-heroicon-o-eye x-show="!showPassword" class="size-5" />
                <x-heroicon-o-eye-slash x-show="showPassword" class="size-5" />
            </button>
        </div>
    @elseif($hasMask)
        <div x-data class="contents">
            <input {!! $attributes->merge($attr) !!} x-mask="{!! e($mask) !!}">
        </div>
    @else
        <input {!! $attributes->merge($attr) !!}>
    @endif

    @if($trailingIconComponent && !$hasPasswordToggle)
        <div class="absolute right-2.5 top-1/2 -translate-y-1/2 text-gray-500 dark:text-gray-400">
            <x-dynamic-component :component="$trailingIconComponent" class="size-5" />
        </div>
    @endif
</div>
    
@if($message && ($state === 'error' || $state === 'success'))
    <p class="mt-1 text-sm {{ $state === 'error' ? 'text-red-600' : 'text-green-600' }}">
        {!! $message !!}
    </p>
@endif
