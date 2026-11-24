<section id="{{ $entry['id'] }}" class="flex scroll-mt-28 flex-col gap-relaxed">
    <div class="flex flex-col gap-subtle">
        <h2 class="text-heading-lg text-primary">{{ $entry['title'] }}</h2>
        <p class="text-secondary">{{ $entry['description'] }}</p>
    </div>

    <x-styleguide.example>
        @include($entry['partial'])
    </x-styleguide.example>

    @if ($entry['props'])
        <details class="rounded-large border border-border-subtle bg-page p-default">
            <summary class="cursor-pointer text-sm font-semibold text-primary">{{ __('Props', 'sleak') }}</summary>
            <div class="mt-default overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="text-muted">
                        <tr>
                            <th class="py-2 pr-4 font-medium">{{ __('Name', 'sleak') }}</th>
                            <th class="py-2 pr-4 font-medium">{{ __('Type', 'sleak') }}</th>
                            <th class="py-2 pr-4 font-medium">{{ __('Default', 'sleak') }}</th>
                            <th class="py-2 pr-4 font-medium">{{ __('Values', 'sleak') }}</th>
                            <th class="py-2 font-medium">{{ __('Description', 'sleak') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($entry['props'] as $prop)
                            <tr class="border-t border-border-subtle align-top">
                                <td class="py-2 pr-4 font-medium text-primary">{{ $prop['name'] }}</td>
                                <td class="py-2 pr-4 text-secondary">{{ $prop['type'] }}</td>
                                <td class="py-2 pr-4 text-secondary">{{ $prop['default'] === null ? '' : (is_scalar($prop['default']) ? var_export($prop['default'], true) : json_encode($prop['default'])) }}</td>
                                <td class="py-2 pr-4 text-secondary">{{ implode(', ', $prop['values']) }}</td>
                                <td class="py-2 text-secondary">{{ $prop['description'] }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </details>
    @endif
</section>
