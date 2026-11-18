@php
    $entryComponent = \App\View\EntryResolver::component(
        $entity->type ?? (function_exists('get_post_type') ? get_post_type() : null),
        $variant ?? 'default'
    );
@endphp

@if($entryComponent)
    <x-dynamic-component
        :component="$entryComponent"
        :entity="$entity"
        :element="$element ?? 'div'"
    />
@endif
