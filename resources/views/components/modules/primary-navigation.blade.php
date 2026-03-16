@if ($items)
    <x-navigation.menu :items="$items" :class="$class" aria-label="{{ __('Main navigation', 'sleak') }}" />
@endif
