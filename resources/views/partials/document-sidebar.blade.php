<div class="sticky top-26 hidden lg:block">
   <div class="space-y-3">
        @if ($title)
            <x-ui.heading level="h3" size="xl" class="ml-2 text-zinc-500">
                {!! $title !!} 
            </x-ui.heading>
        @endif

        <div class="p-4 rounded-xl border border-gray-200 contrast-more:border-black">
            @if($navigation)
                <x-navigation.vertical-menu :items="$navigation" id="on-page-navigation" type="table-of-contents"></x-navigation.vertical-menu>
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
        <x-navigation.vertical-menu :items="$navigation" id="on-page-navigation" type="table-of-contents"></x-navigation.vertical-menu>
    @else
        <x-ui.alert>
            {{ __("This page does not currently have a table of contents", 'sane') }}
        </x-ui.alert>
    @endif
</x-ui.offcanvas>
