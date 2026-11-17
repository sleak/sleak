<textarea {!! $attributes->merge($attr) !!}>{!! $value !!}</textarea>
    
@if($message && ($state === 'error' || $state === 'success'))
    <p class="mt-1 text-interface {{ $state === 'error' ? 'text-brand-error-deep' : 'text-brand-success-deep' }}">
        {!! $message !!}
    </p>
@endif
