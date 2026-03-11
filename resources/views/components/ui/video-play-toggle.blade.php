<x-ui.icon
    size="xs"
    type="boxed-outline"
    element="button"
    pill="true"
    x-on:click="$dispatch('video-toggle')"
    x-bind:aria-label="videoPlaying ? '{{ __('Pause video', 'sleak') }}' : '{{ __('Play video', 'sleak') }}'"
    {{ $attributes }}
>
    <span x-show="videoPlaying" x-cloak>
        <x-heroicon-s-pause class="size-5" />
    </span>
    <span x-show="!videoPlaying">
        <x-heroicon-s-play class="size-5" />
    </span>
</x-ui.icon>