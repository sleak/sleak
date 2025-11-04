{{--
    Template Name: Style guide
--}}

@extends('templates.app')

@section('content')
    <x-section>
        <x-container size="6xl">
            @include('partials.page-header')
        </x-container>
    </x-section>

    <x-section>
        <x-container size="6xl">
            <h2 class="text-3xl font-semibold text-gray-900 mb-8">Alert</h2>

            <div class="space-y-4">
                <x-ui.alert type="success">
                    <p>This is a success alert</p>
                </x-ui.alert>

                <x-ui.alert type="warning">
                    <p>This is a warning alert</p>
                </x-ui.alert>

                <x-ui.alert type="error">
                    <p>This is an error alert</p>
                </x-ui.alert>

                <x-ui.alert type="info">
                    <p>This is an info alert</p>
                </x-ui.alert>
            </div>
        </x-container>
    </x-section>

    <x-section>
        <x-container size="6xl">
            <h2 class="text-3xl font-semibold text-gray-900 mb-8">{!! __('Buttons', 'sleak') !!}</h2>
            
            <!-- Theme Colors -->
            <div>
                <h3 class="text-xl font-medium text-gray-900 mb-6">Theme Colors</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                    <div>
                        <h4 class="text-sm font-medium text-gray-700 mb-4">Primary</h4>
                        <div class="flex gap-3">
                            <x-ui.button theme-color="primary" :link="['href' => 'https://www.google.com', 'target' => '_blank']">Primary Button</x-ui.button>
                            <x-ui.button theme-color="primary" theme-type="outline">Primary Outline</x-ui.button>
                        </div>
                    </div>
                    <div>
                        <h4 class="text-sm font-medium text-gray-700 mb-4">Secondary</h4>
                        <div class="flex gap-3">
                            <x-ui.button theme-color="secondary">Secondary Button</x-ui.button>
                            <x-ui.button theme-color="secondary" theme-type="outline">Secondary Outline</x-ui.button>
                        </div>
                    </div>
                    <div>
                        <h4 class="text-sm font-medium text-gray-700 mb-4">Success</h4>
                        <div class="flex gap-3">
                            <x-ui.button theme-color="success">Success Button</x-ui.button>
                            <x-ui.button theme-color="success" theme-type="outline">Success Outline</x-ui.button>
                        </div>
                    </div>
                    <div>
                        <h4 class="text-sm font-medium text-gray-700 mb-4">Danger</h4>
                        <div class="flex gap-3">
                            <x-ui.button theme-color="danger">Danger Button</x-ui.button>
                            <x-ui.button theme-color="danger" theme-type="outline">Danger Outline</x-ui.button>
                        </div>
                    </div>
                    <div>
                        <h4 class="text-sm font-medium text-gray-700 mb-4">Warning</h4>
                        <div class="flex gap-3">
                            <x-ui.button theme-color="warning">Warning Button</x-ui.button>
                            <x-ui.button theme-color="warning" theme-type="outline">Warning Outline</x-ui.button>
                        </div>
                    </div>
                    <div>
                        <h4 class="text-sm font-medium text-gray-700 mb-4">Default</h4>
                        <div class="flex gap-3">
                            <x-ui.button>Default Button</x-ui.button>
                            <x-ui.button theme-type="outline">Default Outline</x-ui.button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Sizes -->
            <div>
                <h3 class="text-xl font-medium text-gray-900 mb-6">Sizes</h3>
                <div class="space-y-4">
                    <div class="flex items-center gap-4">
                        <span class="text-sm font-medium text-gray-700 w-16">XS:</span>
                        <x-ui.button size="xs" theme-color="primary">Extra Small</x-ui.button>
                    </div>
                    <div class="flex items-center gap-4">
                        <span class="text-sm font-medium text-gray-700 w-16">SM:</span>
                        <x-ui.button size="sm" theme-color="primary">Small</x-ui.button>
                    </div>
                    <div class="flex items-center gap-4">
                        <span class="text-sm font-medium text-gray-700 w-16">MD:</span>
                        <x-ui.button theme-color="primary">Medium (Default)</x-ui.button>
                    </div>
                    <div class="flex items-center gap-4">
                        <span class="text-sm font-medium text-gray-700 w-16">LG:</span>
                        <x-ui.button size="lg" theme-color="primary">Large</x-ui.button>
                    </div>
                    <div class="flex items-center gap-4">
                        <span class="text-sm font-medium text-gray-700 w-16">XL:</span>
                        <x-ui.button size="xl" theme-color="primary">Extra Large</x-ui.button>
                    </div>
                </div>
            </div>

            <!-- Pill Style -->
            <div>
                <h3 class="text-xl font-medium text-gray-900 mb-6">Pill Style</h3>
                <div class="flex gap-3">
                    <x-ui.button theme-color="primary" pill>Pill Button</x-ui.button>
                    <x-ui.button theme-color="primary" theme-type="outline" pill>Pill Outline</x-ui.button>
                    <x-ui.button theme-color="success" pill>Success Pill</x-ui.button>
                    <x-ui.button theme-color="danger" theme-type="outline" pill>Danger Pill</x-ui.button>
                </div>
            </div>

            <!-- With Chevron -->
            <div>
                <h3 class="text-xl font-medium text-gray-900 mb-6">With Chevron</h3>
                <div class="flex gap-3">
                    <x-ui.button theme-color="primary" chevron>
                        Get Started
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                        </svg>
                    </x-ui.button>

                    <x-ui.button theme-color="primary" theme-type="outline" chevron>
                        Learn More
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                        </svg>
                    </x-ui.button>
                </div>
            </div>

            <!-- Link Buttons -->
            <div>
                <h3 class="text-xl font-medium text-gray-900 mb-6">Link Buttons</h3>
                <div class="flex gap-3">
                    <x-ui.button theme-color="primary" link="https://example.com">Link Button</x-ui.button>
                    <x-ui.button theme-color="primary" theme-type="outline" link="https://example.com" target="_blank">External Link</x-ui.button>
                </div>
            </div>

            <!-- Button Types -->
            <div>
                <h3 class="text-xl font-medium text-gray-900 mb-6">Button Types</h3>
                <div class="flex gap-3">
                    <x-ui.button type="button" theme-color="primary">Button Type</x-ui.button>
                    <x-ui.button type="submit" theme-color="success">Submit Type</x-ui.button>
                    <x-ui.button type="reset" theme-color="secondary">Reset Type</x-ui.button>
                </div>
            </div>
        </x-container>
    </x-section>

    <x-section>
        <x-container size="6xl">
            <h2 class="text-3xl font-semibold text-gray-900 mb-8">Offcanvas</h2>

            <!-- Positions -->
            <div>
                <h3 class="text-xl font-medium text-gray-900 mb-6">Positions</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div class="space-y-4">
                        <h4 class="text-sm font-medium text-gray-700 mb-4">End (Right)</h4>

                        <x-ui.offcanvas position="end" size="md" title="Offcanvas End" data-ref="offcanvas-end">
                            <x-slot name="trigger">
                                <x-ui.button @click="open = true">Open End</x-ui.button>
                            </x-slot>

                            <p class="text-gray-700">This is an offcanvas that slides in from the end (right side).</p>
                        </x-ui.offcanvas>
                    </div>

                    <div class="space-y-4">
                        <h4 class="text-sm font-medium text-gray-700 mb-4">Start (Left)</h4>

                        <x-ui.offcanvas position="start" size="md" title="Offcanvas Start" data-ref="offcanvas-start">
                            <x-slot name="trigger">
                                <x-ui.button @click="open = true">Open Start</x-ui.button>
                            </x-slot>

                            <p class="text-gray-700">This is an offcanvas that slides in from the start (left side).</p>
                        </x-ui.offcanvas>
                    </div>

                    <div class="space-y-4">
                        <h4 class="text-sm font-medium text-gray-700 mb-4">Top</h4>

                        <x-ui.offcanvas position="top" title="Offcanvas Top" data-ref="offcanvas-top">
                            <x-slot name="trigger">
                                <x-ui.button @click="open = true">Open Top</x-ui.button>
                            </x-slot>

                            <p class="text-gray-700">This is an offcanvas that slides down from the top.</p>
                        </x-ui.offcanvas>
                    </div>

                    <div class="space-y-4">
                        <h4 class="text-sm font-medium text-gray-700 mb-4">Bottom</h4>

                        <x-ui.offcanvas position="bottom" title="Offcanvas Bottom" data-ref="offcanvas-bottom">
                            <x-slot name="trigger">
                                <x-ui.button @click="open = true">Open Bottom</x-ui.button>
                            </x-slot>

                            <p class="text-gray-700">This is an offcanvas that slides up from the bottom.</p>
                        </x-ui.offcanvas>
                    </div>
                </div>
            </div>

            <!-- Sizes -->
            <div>
                <h3 class="text-xl font-medium text-gray-900 mb-6">Sizes</h3>

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    <div class="space-y-4">
                        <h4 class="text-sm font-medium text-gray-700 mb-4">XS (Extra Small)</h4>

                        <x-ui.offcanvas position="end" size="xs" title="Small Offcanvas" data-ref="offcanvas-xs">
                            <x-slot name="trigger">
                                <x-ui.button size="sm" @click="open = true">Open XS</x-ui.button>
                            </x-slot>

                            <p class="text-sm text-gray-700">Extra small size offcanvas.</p>
                        </x-ui.offcanvas>
                    </div>

                    <div class="space-y-4">
                        <h4 class="text-sm font-medium text-gray-700 mb-4">SM (Small)</h4>

                        <x-ui.offcanvas position="end" size="sm" title="Small Offcanvas" data-ref="offcanvas-sm">
                            <x-slot name="trigger">
                                <x-ui.button size="sm" @click="open = true">Open SM</x-ui.button>
                            </x-slot>

                            <p class="text-sm text-gray-700">Small size offcanvas.</p>
                        </x-ui.offcanvas>
                    </div>

                    <div class="space-y-4">
                        <h4 class="text-sm font-medium text-gray-700 mb-4">MD (Medium)</h4>

                        <x-ui.offcanvas position="end" size="md" title="Medium Offcanvas" data-ref="offcanvas-md">
                            <x-slot name="trigger">
                                <x-ui.button size="sm" @click="open = true">Open MD</x-ui.button>
                            </x-slot>

                            <p class="text-sm text-gray-700">Medium size offcanvas (default).</p>
                        </x-ui.offcanvas>
                    </div>

                    <div class="space-y-4">
                        <h4 class="text-sm font-medium text-gray-700 mb-4">LG (Large)</h4>

                        <x-ui.offcanvas position="end" size="lg" title="Large Offcanvas" data-ref="offcanvas-lg">
                            <x-slot name="trigger">
                                <x-ui.button size="sm" @click="open = true">Open LG</x-ui.button>
                            </x-slot>

                            <p class="text-sm text-gray-700">Large size offcanvas.</p>
                        </x-ui.offcanvas>
                    </div>

                    <div class="space-y-4">
                        <h4 class="text-sm font-medium text-gray-700 mb-4">XL (Extra Large)</h4>

                        <x-ui.offcanvas position="end" size="xl" title="Extra Large Offcanvas" data-ref="offcanvas-xl">
                            <x-slot name="trigger">
                                <x-ui.button size="sm" @click="open = true">Open XL</x-ui.button>
                            </x-slot>

                            <p class="text-sm text-gray-700">Extra large size offcanvas.</p>
                        </x-ui.offcanvas>
                    </div>
                </div>
            </div>

            <!-- Without Title -->
            <div>
                <h3 class="text-xl font-medium text-gray-900 mb-6">Without Title</h3>

                <x-ui.offcanvas position="end" size="md" data-ref="offcanvas-no-title">
                    <x-slot name="trigger">
                        <x-ui.button @click="open = true">Open Without Title</x-ui.button>
                    </x-slot>

                    <div class="space-y-4">
                        <h3 class="text-lg font-semibold text-gray-900">Custom Header</h3>
                        <p class="text-gray-700">This offcanvas doesn't have a title prop, so you can create your own header structure.</p>
                    </div>
                </x-ui.offcanvas>
            </div>

            <!-- With Footer -->
            <div>
                <h3 class="text-xl font-medium text-gray-900 mb-6">With Footer</h3>

                <x-ui.offcanvas position="end" size="md" title="Offcanvas with Footer" data-ref="offcanvas-footer">
                    <x-slot name="trigger">
                        <x-ui.button @click="open = true">Open Offcanvas with Footer</x-ui.button>
                    </x-slot>

                    <p class="text-gray-700">This offcanvas has a footer with action buttons.</p>

                    <x-slot name="footer">
                        <x-ui.button theme-type="outline" @click="open = false">Cancel</x-ui.button>
                        <x-ui.button theme-color="primary" @click="open = false">Apply</x-ui.button>
                    </x-slot>
                </x-ui.offcanvas>
            </div>
        </x-container>
    </x-section>

    <x-section>
        <x-container size="6xl">
            <h2 class="text-3xl font-semibold text-gray-900 mb-8">Modal</h2>

            <!-- Basic Modal -->
            <div>
                <h3 class="text-xl font-medium text-gray-900 mb-6">Basic Modal</h3>
                <x-ui.modal size="md" title="Modal Title" data-ref="modal-basic">
                    <x-slot name="trigger">
                        <x-ui.button @click="open = true">Open Modal</x-ui.button>
                    </x-slot>

                    <p class="text-gray-700">This is a basic modal dialog with a title and content.</p>
                </x-ui.modal>
            </div>

            <!-- Sizes -->
            <div>
                <h3 class="text-xl font-medium text-gray-900 mb-6">Sizes</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    <div class="space-y-4">
                        <h4 class="text-sm font-medium text-gray-700 mb-4">XS (Extra Small)</h4>
                        <x-ui.modal size="xs" title="Small Modal" data-ref="modal-xs">
                            <x-slot name="trigger">
                                <x-ui.button size="sm" @click="open = true">Open XS</x-ui.button>
                            </x-slot>
                            <p class="text-sm text-gray-700">Extra small size modal.</p>
                        </x-ui.modal>
                    </div>

                    <div class="space-y-4">
                        <h4 class="text-sm font-medium text-gray-700 mb-4">SM (Small)</h4>
                        <x-ui.modal size="sm" title="Small Modal" data-ref="modal-sm">
                            <x-slot name="trigger">
                                <x-ui.button size="sm" @click="open = true">Open SM</x-ui.button>
                            </x-slot>
                            <p class="text-sm text-gray-700">Small size modal.</p>
                        </x-ui.modal>
                    </div>

                    <div class="space-y-4">
                        <h4 class="text-sm font-medium text-gray-700 mb-4">MD (Medium)</h4>
                        <x-ui.modal size="md" title="Medium Modal" data-ref="modal-md">
                            <x-slot name="trigger">
                                <x-ui.button size="sm" @click="open = true">Open MD</x-ui.button>
                            </x-slot>
                            <p class="text-sm text-gray-700">Medium size modal (default).</p>
                        </x-ui.modal>
                    </div>

                    <div class="space-y-4">
                        <h4 class="text-sm font-medium text-gray-700 mb-4">LG (Large)</h4>
                        <x-ui.modal size="lg" title="Large Modal" data-ref="modal-lg">
                            <x-slot name="trigger">
                                <x-ui.button size="sm" @click="open = true">Open LG</x-ui.button>
                            </x-slot>
                            <p class="text-sm text-gray-700">Large size modal.</p>
                        </x-ui.modal>
                    </div>

                    <div class="space-y-4">
                        <h4 class="text-sm font-medium text-gray-700 mb-4">XL (Extra Large)</h4>
                        <x-ui.modal size="xl" title="Extra Large Modal" data-ref="modal-xl">
                            <x-slot name="trigger">
                                <x-ui.button size="sm" @click="open = true">Open XL</x-ui.button>
                            </x-slot>
                            <p class="text-sm text-gray-700">Extra large size modal.</p>
                        </x-ui.modal>
                    </div>
                </div>
            </div>

            <!-- Without Title -->
            <div>
                <h3 class="text-xl font-medium text-gray-900 mb-6">Without Title</h3>
                <x-ui.modal size="md" data-ref="modal-no-title">
                    <x-slot name="trigger">
                        <x-ui.button @click="open = true">Open Without Title</x-ui.button>
                    </x-slot>

                    <div class="space-y-4">
                        <h3 class="text-lg font-semibold text-gray-900">Custom Header</h3>
                        <p class="text-gray-700">This modal doesn't have a title prop, so you can create your own header structure.</p>
                    </div>
                </x-ui.modal>
            </div>

            <!-- With Footer -->
            <div>
                <h3 class="text-xl font-medium text-gray-900 mb-6">With Footer</h3>
                <x-ui.modal size="md" title="Modal with Footer" data-ref="modal-footer">
                    <x-slot name="trigger">
                        <x-ui.button @click="open = true">Open Modal with Footer</x-ui.button>
                    </x-slot>

                    <p class="text-gray-700">This modal has a footer with action buttons.</p>

                    <x-slot name="footer">
                        <x-ui.button theme-type="outline" @click="open = false">Cancel</x-ui.button>
                        <x-ui.button theme-color="primary" @click="open = false">Save Changes</x-ui.button>
                    </x-slot>
                </x-ui.modal>
            </div>

            <!-- Confirmation Modal -->
            <div>
                <h3 class="text-xl font-medium text-gray-900 mb-6">Confirmation Modal</h3>
                
                <div class="space-y-6">
                    <!-- Basic Confirmation -->
                    <div>
                        <h4 class="text-sm font-medium text-gray-700 mb-4">Basic Confirmation</h4>
                        <p class="text-sm text-gray-600 mb-4">A confirmation modal with default Accept/Cancel buttons centered at the bottom.</p>
                        
                        <x-ui.modal 
                            confirmation 
                            size="md" 
                            title="Confirm Action" 
                            data-ref="modal-confirm-basic"
                        >
                            <p class="text-gray-700">Are you sure you want to proceed with this action?</p>
                        </x-ui.modal>

                        <x-ui.button 
                            onclick="confirmModal('modal-confirm-basic').then(accepted => { if(accepted) { console.log('Action confirmed!'); } else { console.log('Action cancelled.'); } })"
                        >
                            Open Confirmation Modal
                        </x-ui.button>
                    </div>

                    <!-- Custom Labels -->
                    <div>
                        <h4 class="text-sm font-medium text-gray-700 mb-4">Custom Button Labels</h4>
                        <p class="text-sm text-gray-600 mb-4">Confirmation modal with custom accept and reject button labels.</p>
                        
                        <x-ui.modal 
                            confirmation 
                            size="md" 
                            title="Delete Item" 
                            accept-label="Yes, delete it"
                            reject-label="Keep it"
                            data-ref="modal-confirm-custom"
                        >
                            <p class="text-gray-700">Are you sure you want to delete this item? This action cannot be undone.</p>
                        </x-ui.modal>

                        <x-ui.button 
                            onclick="confirmModal('modal-confirm-custom').then(accepted => { if(accepted) { console.log('Item deleted!'); } else { console.log('Item kept.'); } })"
                        >
                            Delete Item
                        </x-ui.button>
                    </div>
                </div>
            </div>
        </x-container>
    </x-section>
@endsection
