@aware(['fieldId', 'fieldDescribedBy', 'fieldInvalid'])
@php
    $resolvedButtonAttr = $buttonAttrHtml;

    if (! empty($fieldId)) {
        $resolvedButtonAttr = preg_replace('/\sid="[^"]*"/', ' id="' . e($fieldId) . '"', $resolvedButtonAttr, 1);
    }

    if (! empty($fieldDescribedBy)) {
        $resolvedButtonAttr .= ' aria-describedby="' . e($fieldDescribedBy) . '"';
    }

    if (! empty($fieldInvalid)) {
        $resolvedButtonAttr .= ' aria-invalid="true"';
    }

    $modelAttributes = $attributes->filter(
        fn ($value, $key) => is_string($key) && str_starts_with($key, 'wire:model')
    );
@endphp
<div {!! $attributes->except(array_keys($modelAttributes->getAttributes()))->merge($wrapperAttr) !!}
    x-data="combobox(@js($alpineData))"
    x-on:keydown="highlightFirstMatchingOption($event.key)" 
    x-on:keydown.esc.window="isOpen = false, openedWithKeyboard = false"
>
    <div class="relative w-full" x-trap.noautofocus="openedWithKeyboard">
        <div {!! $buttonWrapperAttrHtml !!}>
            <button
                {!! $resolvedButtonAttr !!}
                x-on:click="isOpen = !isOpen; if (!isOpen) openedWithKeyboard = false"
                x-on:keydown.enter.prevent="toggle()"
                x-on:keydown.space.prevent="toggle()"
                x-on:keydown.down.prevent="openWithKeyboard()"
                x-bind:aria-expanded="isOpen || openedWithKeyboard"
            >
                @if($leadingIconComponent)
                    <x-dynamic-component :component="$leadingIconComponent" class="size-5 shrink-0 text-input-icon contrast-more:text-contrast" aria-hidden="true" />
                @endif

                <span class="min-w-0 flex-1 overflow-hidden text-ellipsis whitespace-nowrap text-start text-sm font-regular" x-text="getDisplayText()"></span>

                <x-heroicon-o-chevron-down class="size-5 shrink-0 text-input-chevron contrast-more:text-contrast" aria-hidden="true" />
            </button>

            <input
                id="{{ $inputId }}"
                name="{{ $name !== '' ? $name : $uniqueId }}"
                type="text"
                x-ref="hiddenTextField"
                hidden
                @if($value && !$multiple) value="{{ $value }}" @endif
                {{ $modelAttributes }}
                @if($wireModel !== '' && $modelAttributes->isEmpty()) wire:model.live="{{ $wireModel }}" @endif
            />
        </div>

        <div
            x-ref="optionsList"
                x-cloak
                x-show="isOpen || openedWithKeyboard"
                {!! $listAttrHtml !!}
                x-on:click.outside="isOpen = false, openedWithKeyboard = false"
                x-on:keydown.down.prevent="$focus.wrap().next()"
                x-on:keydown.up.prevent="$focus.wrap().previous()"
                @if($searchable) x-on:keydown="handleKeydownOnOptions($event)" @endif
                x-transition:enter="transition ease-out duration-150 motion-reduce:transition-none"
                x-transition:enter-start="opacity-0"
                x-transition:enter-end="opacity-100"
                x-transition:leave="transition ease-in duration-150 motion-reduce:transition-none"
                x-transition:leave-start="opacity-100"
                x-transition:leave-end="opacity-0"
            >

            @if($searchable)
                <div class="mb-2" x-ref="searchField" x-on:input="const input = $el.querySelector('input'); if (input) getFilteredOptions(input.value)">
                    <x-forms.input type="search" :id="$uniqueId.'-search'" aria-label="{{ __('Search', 'sleak') }}" placeholder="{{ __('Search', 'sleak') }}" :size="$size" leading-icon="magnifying-glass" />
                </div>

                <p class="hidden px-4 py-2 text-sm text-muted rounded-subtle" x-ref="noResultsMessage" role="status">
                    {{ __('No matches found', 'sleak') }}
                </p>
            @endif

            <ul class="flex max-h-80 flex-col overflow-y-auto gap-subtle">
                <template x-for="(item, index) in displayOptions" x-bind:key="item.value">
                    @if($multiple)
                        <li 
                            class="combobox-option"
                        >
                            <label 
                                class="combobox-label-wrapper flex items-center gap-compact cursor-pointer px-4 py-3 hover:bg-page rounded-subtle"
                                x-bind:for="'checkboxOption-' + {{ json_encode($uniqueId) }} + '-' + index">
                                
                                <x-forms.checkbox-radio type="checkbox" :size="$size" :disabled="$disabled" x-bind:id="'checkboxOption-' + {{ json_encode($uniqueId) }} + '-' + index" />

                                <span class="text-sm font-medium text-primary" x-text="item.label"></span>
                            </label>
                        </li>
                    @else
                        <li 
                            class="combobox-option inline-flex justify-between gap-relaxed px-4 py-2 text-sm text-primary hover:bg-page focus-visible:bg-page focus-visible:outline-none cursor-pointer rounded-subtle"
                            :class="selectedOption && selectedOption.value === item.value ? 'bg-subtle hover:bg-subtle' : ''"
                            role="option" 
                            x-on:click="setSelectedOption(item)" 
                            x-on:keydown.enter="setSelectedOption(item)" 
                            x-bind:id="@js($uniqueId . '-option-') + index"
                            tabindex="0"
                        >
                            <span x-bind:class="selectedOption && selectedOption.value === item.value ? 'font-semibold' : null" x-text="item.label"></span>
                            
                            <span class="sr-only" x-text="selectedOption && selectedOption.value === item.value ? 'selected' : null"></span>
                            
                            <x-heroicon-o-check x-cloak x-show="selectedOption && selectedOption.value === item.value" class="size-5 text-current" aria-hidden="true" />
                        </li>
                    @endif
                </template>
            </ul>
        </div>
    </div>
</div>
