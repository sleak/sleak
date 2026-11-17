<div {!! $wrapperAttrHtml !!}>
    @if($leadingIconComponent)
        <div class="absolute left-2.5 top-1/2 -translate-y-1/2 text-muted contrast-more:text-contrast">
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
                class="absolute right-2.5 top-1/2 -translate-y-1/2 text-secondary contrast-more:text-contrast" 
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
        <div class="absolute right-2.5 top-1/2 -translate-y-1/2 text-muted">
            <x-dynamic-component :component="$trailingIconComponent" class="size-5" />
        </div>
    @endif
</div>
    
@if($message && ($state === 'error' || $state === 'success'))
    <p class="mt-1 text-interface {{ $state === 'error' ? 'text-brand-error-deep' : 'text-brand-success-deep' }}">
        {!! $message !!}
    </p>
@endif
