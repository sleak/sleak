<div class="flex max-w-xl flex-col gap-default">
    <x-ui.heading :level="3" size="heading-sm" id="form-example">Complete form</x-ui.heading>
    @include('forms.contactform', [
        'form' => (object) [
            'ID' => 'styleguide',
            'attributes' => ['class' => 'space-y-default'],
        ],
    ])
</div>
