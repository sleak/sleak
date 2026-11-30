@if (! empty($items))
    <{{ $isNavigation ? 'nav' : 'div' }} {{ $attributes->merge($navAttr) }} @keydown="onSegmentKeydown($event)">
        <div {!! $trackAttrHtml !!}>
            <div {!! $listAttrHtml !!}>
                <span {!! $thumbAttrHtml !!} aria-hidden="true"></span>

                @foreach ($preparedItems as $index => $row)
                    @if ($row['hasHref'])
                        <a
                            {!! $row['linkAttrHtml'] !!}
                            :class="isActive({{ $index }}) ? 'text-primary' : 'text-secondary hover:text-primary'"
                            x-bind:aria-current="isActive({{ $index }}) ? 'page' : null"
                            @click="select({{ $index }}, @js($row['href']), $event)"
                        >{{ $row['label'] }}</a>
                    @else
                        <button
                            {!! $row['buttonAttrHtml'] !!}
                            :class="isActive({{ $index }}) ? 'text-primary' : 'text-secondary hover:text-primary'"
                            x-bind:aria-pressed="isActive({{ $index }}) ? 'true' : 'false'"
                            x-bind:tabindex="isActive({{ $index }}) ? 0 : -1"
                            @click="select({{ $index }}, '', $event)"
                        >{{ $row['label'] }}</button>
                    @endif
                @endforeach
            </div>
        </div>
    </{{ $isNavigation ? 'nav' : 'div' }}>
@endif
