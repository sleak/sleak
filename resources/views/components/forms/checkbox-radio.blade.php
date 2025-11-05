<div class="{{ $wrapperClasses }}">
    <div class="relative">
        <input {!! $attributes->merge($attr) !!}>
        <div class="{{ $customClasses }}"></div>
        
        @if($type === 'checkbox')
            {{-- Checkmark for checkbox when checked - positioned as sibling for peer-checked to work --}}
            <svg class="absolute inset-0 w-full h-full text-white pointer-events-none opacity-0 transition-opacity duration-200 peer-checked:opacity-100" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path>
            </svg>
        @elseif($type === 'radio')
            {{-- Filled circle for radio when checked - positioned as sibling for peer-checked to work --}}
            <div class="absolute inset-0 flex items-center justify-center opacity-0 transition-opacity duration-200 peer-checked:opacity-100 pointer-events-none">
                <div class="w-1/2 h-1/2 rounded-full bg-white"></div>
            </div>
        @endif
    </div>

    @if($label)
        <label @if($id) for="{{ $id }}" @endif class="text-sm {{ $state === 'error' ? 'text-red-600' : ($state === 'success' ? 'text-green-600' : 'text-gray-700') }} {{ $state === 'disabled' ? 'opacity-50 cursor-not-allowed' : 'cursor-pointer' }}">
            {!! $label !!}
        </label>
    @endif
</div>

@if($message && ($state === 'error' || $state === 'success'))
    <p class="mt-1 text-sm {{ $state === 'error' ? 'text-red-600' : 'text-green-600' }}">
        {!! $message !!}
    </p>
@endif

