<div {!! $wrapperAttr !!}>
    <div class="relative">
        <input {!! $attributes->merge($attr) !!}>
        <div class="{{ $customClasses }}"></div>
        
        @if($type === 'checkbox')
            <x-heroicon-o-check class="absolute left-1/2 top-1/2 -translate-x-1/2 -translate-y-1/2 w-[70%] h-[70%] text-on-inverse pointer-events-none opacity-0 transition-opacity duration-200 peer-checked:opacity-100" stroke-width="3" aria-hidden="true" />
        @elseif($type === 'radio')
            <div class="absolute inset-0 flex items-center justify-center opacity-0 transition-opacity duration-200 peer-checked:opacity-100 pointer-events-none">
                <div class="w-1/2 h-1/2 rounded-pill bg-page"></div>
            </div>
        @endif
    </div>

    @if($label)
        <label @if($id) for="{{ $id }}" @endif class="text-interface {{ $state === 'error' ? 'text-brand-error-deep' : ($state === 'success' ? 'text-brand-success-deep' : 'text-secondary') }} {{ $state === 'disabled' ? 'opacity-50 cursor-not-allowed' : 'cursor-pointer' }}">
            {!! $label !!}
        </label>
    @endif
</div>

@if($message && ($state === 'error' || $state === 'success'))
    <p class="mt-1 text-interface {{ $state === 'error' ? 'text-brand-error-deep' : 'text-brand-success-deep' }}">
        {!! $message !!}
    </p>
@endif

