<textarea {!! $attributes->merge($attr) !!}>{!! $value !!}</textarea>
    
@if($message && ($state === 'error' || $state === 'success'))
    <p class="mt-1 text-sm {{ $state === 'error' ? 'text-red-600' : 'text-green-600' }}">
        {!! $message !!}
    </p>
@endif
