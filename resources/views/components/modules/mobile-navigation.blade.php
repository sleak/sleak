@if ($items)
    <x-navigation.vertical-menu :items="$items" :class="$class" aria-label="{{ __('Mobile navigation', 'sleak') }}" />
@endif
