<div {!! $attributes->merge($wrapperAttr) !!}
    x-data='combobox({!! $alpineDataJson !!})'
    x-on:keydown="highlightFirstMatchingOption($event.key)" 
    x-on:keydown.esc.window="isOpen = false, openedWithKeyboard = false"
>   
    @if($label)
        <x-forms.label for="{{ $inputId }}">
            {!! $label !!}
        </x-forms.label>
    @endif

    <div {!! $buttonWrapperAttrHtml !!}>
        <button 
            {!! $buttonAttrHtml !!}
            x-on:click="isOpen = !isOpen" 
            x-on:keydown.down.prevent="openedWithKeyboard = true" 
            x-on:keydown.enter.prevent="openedWithKeyboard = true" 
            x-on:keydown.space.prevent="openedWithKeyboard = true" 
            x-bind:aria-label="getDisplayText()" 
            x-bind:aria-expanded="isOpen || openedWithKeyboard">
            
            <span class="text-sm w-full font-normal text-start overflow-hidden text-ellipsis whitespace-nowrap" x-text="getDisplayText()"></span>
            
            <x-heroicon-o-chevron-down class="size-5 flex-shrink-0" aria-hidden="true" />
        </button>

        <input 
            id="{{ $inputId }}" 
            name="{{ $inputName ?: $uniqueId }}" 
            type="text" 
            x-ref="hiddenTextField" 
            hidden 
            @if($value && !$multiple) value="{{ $value }}" @endif
        />

        <div 
            x-cloak
            x-show="isOpen || openedWithKeyboard" 
            {!! $listAttrHtml !!}
            x-on:click.outside="isOpen = false, openedWithKeyboard = false" 
            x-on:keydown.down.prevent="$focus.wrap().next()" 
            x-on:keydown.up.prevent="$focus.wrap().previous()" 
            @if($searchable) x-on:keydown="handleKeydownOnOptions($event)" @endif
            x-transition 
            x-trap="openedWithKeyboard">

            @if($searchable)
                <div class="mb-2" x-ref="searchField" x-on:input="const input = $el.querySelector('input'); if (input) getFilteredOptions(input.value)">
                    <x-forms.input
                        type="text"
                        :size="$size"
                        leading-icon="magnifying-glass"
                        placeholder="Search"
                        aria-label="Search"
                    />
                </div>

                <li class="hidden px-4 py-2 text-sm text-gray-500 rounded-md" x-ref="noResultsMessage">
                    <span>{!! __('No matches found', 'sleak') !!}</span>
                </li>
            @endif

            <ul class="flex max-h-44 flex-col overflow-y-auto gap-1">
                <template x-for="(item, index) in displayOptions" x-bind:key="item.value">
                    @if($multiple)
                        <li 
                            role="option" 
                            class="px-4 py-3 hover:bg-gray-50 combobox-option rounded-md"
                            x-on:keydown.enter.prevent="const checkbox = $el.querySelector('input[type=checkbox]'); if (checkbox) { checkbox.checked = !checkbox.checked; handleOptionToggle(item); }"
                            tabindex="0"
                        >
                            <label 
                                class="flex items-center gap-2 cursor-pointer combobox-label-wrapper"
                                x-bind:for="'checkboxOption-' + {{ json_encode($uniqueId) }} + '-' + index">
                                
                                <div 
                                    class="leading-none"
                                    x-init="const checkbox = $el.querySelector('input[type=checkbox]'); if (checkbox) { checkbox.id = 'checkboxOption-' + {{ json_encode($uniqueId) }} + '-' + index; checkbox.value = item.value; checkbox.addEventListener('change', (e) => { handleOptionToggle({value: item.value, checked: e.target.checked}); }); }"
                                    x-effect="const checkbox = $el.querySelector('input[type=checkbox]'); if (checkbox) { checkbox.checked = isSelected(item); }"
                                >
                                    <x-forms.checkbox-radio type="checkbox" :size="$size" :state="$state" id="" />
                                </div>

                                <span class="text-sm font-medium text-gray-900" x-text="item.label"></span>
                            </label>
                        </li>
                    @else
                        <li 
                            class="combobox-option inline-flex justify-between gap-6 px-4 py-2 text-sm text-gray-900 hover:bg-gray-50 focus-visible:bg-gray-50 focus-visible:outline-none cursor-pointer rounded-md"
                            :class="selectedOption && selectedOption.value === item.value ? 'bg-gray-50' : ''"
                            role="option" 
                            x-on:click="setSelectedOption(item)" 
                            x-on:keydown.enter="setSelectedOption(item)" 
                            x-bind:id="'option-' + index" 
                            tabindex="0">
                            
                            <span x-bind:class="selectedOption && selectedOption.value === item.value ? 'font-bold' : null" x-text="item.label"></span>
                            
                            <span class="sr-only" x-text="selectedOption && selectedOption.value === item.value ? 'selected' : null"></span>
                            
                            <x-heroicon-o-check x-cloak x-show="selectedOption && selectedOption.value === item.value" class="size-4 text-primary-500" aria-hidden="true" />
                        </li>
                    @endif
                </template>
            </ul>
        </div>
    </div>
</div>

@if($message && ($state === 'error' || $state === 'success'))
    <p class="mt-1 text-sm {{ $state === 'error' ? 'text-red-600' : 'text-green-600' }}">
        {!! $message !!}
    </p>
@endif
