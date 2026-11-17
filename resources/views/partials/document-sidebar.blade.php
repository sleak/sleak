<div class="sticky top-26 hidden lg:block">
   <div class="space-y-default">
        @if ($title)
            <x-ui.heading level="3" size="heading-sm" class="ml-2 text-muted">
                {!! $title !!} 
            </x-ui.heading>
        @endif

        <div class="p-4 rounded-large border border-border-subtle contrast-more:border-contrast">
            @if($navigation)
                <x-navigation.table-of-contents :items="$navigation"></x-navigation.table-of-contents>
            @else
                <x-ui.alert>
                    {{ __("This page does not currently have a table of contents", 'sane') }}
                </x-ui.alert>
            @endif
        </div>
    </div>
</div>

<x-ui.offcanvas position="end" size="md" :title="__('Table of contents', 'sleak')" data-ref="offcanvas-document-template">
    @if($navigation)
        <x-navigation.table-of-contents :items="$navigation"></x-navigation.table-of-contents>
    @else
        <x-ui.alert>
            {{ __("This page does not currently have a table of contents", 'sane') }}
        </x-ui.alert>
    @endif
</x-ui.offcanvas>
