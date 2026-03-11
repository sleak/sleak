@php
    $namedSlots = $namedSlots ?? [];
    $structureAttributes = $structureAttributes ?? [];
@endphp
@foreach($structure as $key => $element)
    @if($shouldRenderElement($key, $structure))
        @php
            $propSlot = $element['propSlot'] ?? null;
            $propSlotContent = $propSlot ? (($namedSlots ?? [])[$propSlot] ?? null) : null;
            $isSlot = $element['slot'] && ($key === $slotElement || ($element['path'] ?? null) === $slotElement);
            $component = $element['component'] ?? null;
            $componentRef = $element['componentRef'] ?? null;
            $richText = $element['richText'] ?? null;
            $children = $element['children'] ?? null;
            $isFragment = $element['fragment'] ?? false;
            $elementAttributes = $element['attributes'] ?? [];
            
            // Build attributes string
            $attrString = '';
            if (!empty($elementAttributes)) {
                $attrArray = [];
                foreach ($elementAttributes as $attrKey => $attrValue) {
                    if (is_bool($attrValue)) {
                        if ($attrValue) {
                            $attrArray[] = $attrKey;
                        }
                    } else {
                        $attrArray[] = $attrKey . '="' . htmlspecialchars($attrValue, ENT_QUOTES, 'UTF-8') . '"';
                    }
                }
                $attrString = !empty($attrArray) ? ' ' . implode(' ', $attrArray) : '';
            }
            
            // Prepare include data for children
            $includeData = [
                'structure' => $children ?? [],
                'slotElement' => $slotElement,
                'slot' => $slot ?? null,
                'namedSlots' => $namedSlots ?? [],
                'structureAttributes' => $structureAttributes ?? [],
                'shouldRenderElement' => $shouldRenderElement,
            ];
        @endphp
        
        @if($propSlot && !$propSlotContent)
            {{-- propSlot defined but no content provided -- skip entire element --}}
        @elseif($propSlot && $propSlotContent)
            @if(!$isFragment)
                <{{ $element['element'] }} class="{!! $element['classes'] !!}" {!! $attrString !!}>
            @endif
            {!! $propSlotContent !!}
            @if(!$isFragment)
                </{{ $element['element'] }}>
            @endif
        @else
            @if(!$isFragment)
                <{{ $element['element'] }} class="{!! $element['classes'] !!}" {!! $attrString !!}>
            @endif

            @if($richText)
                {{-- RichText is Gutenberg-specific, in Blade just render slot content --}}
                {!! $slot ?? '' !!}
            @elseif($isSlot && !$children)
                {!! $slot ?? '' !!}
            @elseif($componentRef && ($element['componentMapping'] ?? null))
                @php
                    $bladeComponentMap = [
                        'icon' => 'ui.icon',
                        'button' => 'ui.button',
                        'badge' => 'ui.badge',
                    ];
                    $bladeComponent = $bladeComponentMap[$componentRef] ?? null;
                    $mappingKey = $element['componentMappingKey'] ?? null;
                    $attrValue = $mappingKey ? ($structureAttributes[$mappingKey] ?? null) : null;
                    $mappedValue = $attrValue !== null ? ($element['componentMapping'][$attrValue] ?? null) : null;
                @endphp
                @if($bladeComponent && $mappedValue)
                    <x-dynamic-component :component="$bladeComponent" :class="$element['componentClass'] ?? null">
                        @svg($mappedValue)
                    </x-dynamic-component>
                @else
                    <x-dynamic-component :component="$component" :class="$element['componentClass'] ?? null"/>
                @endif
            @elseif($component)
                <x-dynamic-component :component="$component" :class="$element['componentClass'] ?? null"/>
            @endif

            @if($children && is_array($children))
                @include('dsl.component-structure', $includeData)
            @endif

            @if(!$isFragment)
                </{{ $element['element'] }}>
            @endif
        @endif
    @endif
@endforeach

