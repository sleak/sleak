{{--
    Template Name: Style guide
--}}

@extends('templates.app')

@section('content')
    <x-container size="8xl">
        <x-section size="2xl" theme-color="primary" class="rounded-xl">
            <x-container size="2xl" text-align="center">
                @include('partials.page-header')

                <p class="text-center text-gray-700">
                    Sleak is a modern, clean, and responsive theme for WordPress. It is built with Tailwind CSS and Alpine.js, and is designed to be easy to use and customize.
                </p>
            </x-container>
        </x-section>
    </x-container>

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

    <x-section>
        <x-container size="6xl">
            <h2 class="text-3xl font-semibold text-gray-900 mb-8">Section</h2>

            <!-- Theme Colors -->
            <div>
                <h3 class="text-xl font-medium text-gray-900 mb-6">Theme Colors</h3>
                <div class="space-y-6">
                    <div>
                        <h4 class="text-sm font-medium text-gray-700 mb-2">Primary</h4>
                        <x-section theme-color="primary" size="md">
                            <x-container size="6xl">
                                <div class="border-2 border-dashed border-blue-400 rounded-xl p-8 text-center">
                                    <p class="text-gray-700">Section with primary theme color</p>
                                </div>
                            </x-container>
                        </x-section>
                    </div>

                    <div>
                        <h4 class="text-sm font-medium text-gray-700 mb-2">Secondary</h4>
                        <x-section theme-color="secondary" size="md">
                            <x-container size="6xl">
                                <div class="border-2 border-dashed border-blue-400 rounded-xl p-8 text-center">
                                    <p class="text-gray-700">Section with secondary theme color</p>
                                </div>
                            </x-container>
                        </x-section>
                    </div>

                    <div>
                        <h4 class="text-sm font-medium text-gray-700 mb-2">Dark</h4>
                        <x-section theme-color="dark" class="dark" size="md">
                            <x-container size="6xl">
                                <div class="border-2 border-dashed border-blue-400 rounded-xl p-8 text-center">
                                    <p class="text-gray-700">Section with dark theme color</p>
                                </div>
                            </x-container>
                        </x-section>
                    </div>

                    <div>
                        <h4 class="text-sm font-medium text-gray-700 mb-2">Light</h4>
                        <x-section theme-color="light" size="md">
                            <x-container size="6xl">
                                <div class="border-2 border-dashed border-blue-400 rounded-xl p-8 text-center">
                                    <p class="text-gray-700">Section with light theme color</p>
                                </div>
                            </x-container>
                        </x-section>
                    </div>
                </div>
            </div>

            <!-- Sizes -->
            <div>
                <h3 class="text-xl font-medium text-gray-900 mb-6 mt-12">Sizes (Padding)</h3>
                <div class="space-y-6">
                    <div>
                        <h4 class="text-sm font-medium text-gray-700 mb-2">XS (Extra Small)</h4>
                        <x-section size="xs" theme-color="light">
                            <x-container size="6xl">
                                <div class="border-2 border-dashed border-blue-400 rounded-xl p-4 text-center">
                                    <p class="text-sm text-gray-700">Extra small padding (py-4)</p>
                                </div>
                            </x-container>
                        </x-section>
                    </div>

                    <div>
                        <h4 class="text-sm font-medium text-gray-700 mb-2">SM (Small)</h4>
                        <x-section size="sm" theme-color="light">
                            <x-container size="6xl">
                                <div class="border-2 border-dashed border-blue-400 rounded-xl p-4 text-center">
                                    <p class="text-sm text-gray-700">Small padding (py-6)</p>
                                </div>
                            </x-container>
                        </x-section>
                    </div>

                    <div>
                        <h4 class="text-sm font-medium text-gray-700 mb-2">MD (Medium) - Default</h4>
                        <x-section size="md" theme-color="light">
                            <x-container size="6xl">
                                <div class="border-2 border-dashed border-blue-400 rounded-xl p-4 text-center">
                                    <p class="text-sm text-gray-700">Medium padding (py-8)</p>
                                </div>
                            </x-container>
                        </x-section>
                    </div>

                    <div>
                        <h4 class="text-sm font-medium text-gray-700 mb-2">LG (Large)</h4>
                        <x-section size="lg" theme-color="light">
                            <x-container size="6xl">
                                <div class="border-2 border-dashed border-blue-400 rounded-xl p-4 text-center">
                                    <p class="text-sm text-gray-700">Large padding (py-12)</p>
                                </div>
                            </x-container>
                        </x-section>
                    </div>

                    <div>
                        <h4 class="text-sm font-medium text-gray-700 mb-2">XL (Extra Large)</h4>
                        <x-section size="xl" theme-color="light">
                            <x-container size="6xl">
                                <div class="border-2 border-dashed border-blue-400 rounded-xl p-4 text-center">
                                    <p class="text-sm text-gray-700">Extra large padding (py-16)</p>
                                </div>
                            </x-container>
                        </x-section>
                    </div>

                    <div>
                        <h4 class="text-sm font-medium text-gray-700 mb-2">2XL</h4>
                        <x-section size="2xl" theme-color="light">
                            <x-container size="6xl">
                                <div class="border-2 border-dashed border-blue-400 rounded-xl p-4 text-center">
                                    <p class="text-sm text-gray-700">2XL padding (py-20)</p>
                                </div>
                            </x-container>
                        </x-section>
                    </div>
                </div>
            </div>

            <!-- Background Images -->
            <div>
                <h3 class="text-xl font-medium text-gray-900 mb-6 mt-12">Background Images</h3>
                <div class="space-y-6">
                    <div>
                        <h4 class="text-sm font-medium text-gray-700 mb-2">With Background Image (Cover)</h4>
                        <x-section background-image="https://picsum.photos/1920/800" size="2xl" class="dark" overlay>
                            <x-container size="6xl">
                                <div class="border-2 border-dashed border-gray-900 p-8 text-center relative z-20">
                                    <p class="text-gray-900 font-semibold">Section with background image and overlay</p>
                                </div>
                            </x-container>
                        </x-section>
                    </div>

                    <div>
                        <h4 class="text-sm font-medium text-gray-700 mb-2">With Background Image (No Overlay)</h4>
                        <x-section background-image="https://picsum.photos/1920/600?random=2" size="2xl" class="dark">
                            <x-container size="6xl">
                                <div class="border-2 border-dashed border-gray-900 p-8 text-center">
                                    <p class="text-gray-900 font-semibold">Section with background image (no overlay)</p>
                                </div>
                            </x-container>
                        </x-section>
                    </div>
                </div>
            </div>
        </x-container>
    </x-section>

    <x-section>
        <x-container size="6xl">
            <h2 class="text-3xl font-semibold text-gray-900">Container</h2>
            <h3 class="text-xl font-medium text-gray-900">Sizes (Max Width)</h3>
        </x-container>

        <!-- Sizes -->
        <div>
            <div class="space-y-8">
                <div>
                    <x-container size="xs">
                        <div class="p-6 text-center border-2 border-dashed border-gray-500 rounded-xl">
                            <p class="text-sm text-gray-700">Extra small container</p>
                        </div>
                    </x-container>
                </div>

                <div>
                    <x-container size="sm">
                        <div class="p-6 text-center border-2 border-dashed border-gray-500 rounded-xl">
                            <p class="text-sm text-gray-700">Small container</p>
                        </div>
                    </x-container>
                </div>

                <div>
                    <x-container size="md">
                        <div class="p-6 text-center border-2 border-dashed border-gray-500 rounded-xl">
                            <p class="text-sm text-gray-700">Medium container</p>
                        </div>
                    </x-container>
                </div>

                <div>
                    <x-container size="lg">
                        <div class="p-6 text-center border-2 border-dashed border-gray-500 rounded-xl">
                            <p class="text-sm text-gray-700">Large container</p>
                        </div>
                    </x-container>
                </div>

                <div>
                    <x-container size="xl">
                        <div class="p-6 text-center border-2 border-dashed border-gray-500 rounded-xl">
                            <p class="text-sm text-gray-700">Extra large container</p>
                        </div>
                    </x-container>
                </div>

                <div>
                    <x-container size="2xl">
                        <div class="p-6 text-center border-2 border-dashed border-gray-500 rounded-xl">
                            <p class="text-sm text-gray-700">2XL container</p>
                        </div>
                    </x-container>
                </div>

                <div>
                    <x-container size="3xl">
                        <div class="p-6 text-center border-2 border-dashed border-gray-500 rounded-xl">
                            <p class="text-sm text-gray-700">3XL container</p>
                        </div>
                    </x-container>
                </div>

                <div>
                    <x-container size="4xl">
                        <div class="p-6 text-center border-2 border-dashed border-gray-500 rounded-xl">
                            <p class="text-sm text-gray-700">4XL container</p>
                        </div>
                    </x-container>
                </div>

                <div>
                    <x-container size="5xl">
                        <div class="p-6 text-center border-2 border-dashed border-gray-500 rounded-xl">
                            <p class="text-sm text-gray-700">5XL container</p>
                        </div>
                    </x-container>
                </div>

                <div>
                    <x-container size="6xl">
                        <div class="p-6 text-center border-2 border-dashed border-gray-500 rounded-xl">
                            <p class="text-sm text-gray-700">6XL container</p>
                        </div>
                    </x-container>
                </div>

                <div>
                    <x-container size="7xl">
                        <div class="p-6 text-center border-2 border-dashed border-gray-500 rounded-xl">
                            <p class="text-sm text-gray-700">7XL container (default)</p>
                        </div>
                    </x-container>
                </div>

                <div>
                    <x-container size="8xl">
                        <div class="p-6 text-center border-2 border-dashed border-gray-500 rounded-xl">
                            <p class="text-sm text-gray-700">8XL container</p>
                        </div>
                    </x-container>
                </div>

                <div>
                    <x-container fluid>
                        <div class="p-6 text-center border-2 border-dashed border-gray-500 rounded-xl">
                            <p class="text-sm text-gray-700">Fluid container (full width with padding)</p>
                        </div>
                    </x-container>
                </div>
            </div>
        </div>

        <!-- Text Alignment -->
        <x-container size="6xl">
            <h3 class="text-xl font-medium text-gray-900 mb-6 mt-12">Text Alignment</h3>
            <div class="space-y-6">
                <div>
                    <h4 class="text-sm font-medium text-gray-700 mb-2">Left</h4>
                    
                    <x-container size="6xl" text-align="left" class="border-2 border-dashed border-gray-500 rounded-xl">
                        <div class="py-6">
                            <p class="text-sm text-gray-700">Container with left-aligned text</p>
                        </div>
                    </x-container>
                </div>

                <div>
                    <h4 class="text-sm font-medium text-gray-700 mb-2">Center</h4>
                    
                    <x-container size="6xl" text-align="center" class="border-2 border-dashed border-gray-500 rounded-xl">
                        <div class="py-6">
                            <p class="text-sm text-gray-700">Container with center-aligned text</p>
                        </div>
                    </x-container>
                </div>

                <div>
                    <h4 class="text-sm font-medium text-gray-700 mb-2">Right</h4>
                    
                    <x-container size="6xl" text-align="right" class="border-2 border-dashed border-gray-500 rounded-xl">
                        <div class="py-6">
                            <p class="text-sm text-gray-700">Container with right-aligned text</p>
                        </div>
                    </x-container>
                </div>

                <div>
                    <h4 class="text-sm font-medium text-gray-700 mb-2">Justify</h4>
                    
                    <x-container size="6xl" text-align="justify" class="border-2 border-dashed border-gray-500 rounded-xl">
                        <div class="py-6">
                            <p class="text-sm text-gray-700">Container with justified text. This is a longer paragraph to demonstrate how justified text alignment works within the container component. The text will be spread evenly across the width of the container.</p>
                        </div>
                    </x-container>
                </div>
            </div>
        </x-container>

        <!-- Vertical Spacing -->
        <x-container size="6xl">
            <h3 class="text-xl font-medium text-gray-900 mb-6 mt-12">Vertical Spacing</h3>
            <div class="space-y-6">
                <div>
                    <h4 class="text-sm font-medium text-gray-700 mb-2">No Vertical Spacing</h4>
                    <x-container size="6xl" no-vertical-spacing class="border-2 border-dashed border-gray-500 rounded-xl">
                        <div class="border-2 border-dashed border-blue-400 rounded-xl p-4">
                            <p class="text-sm text-gray-700">First item</p>
                        </div>
                        <div class="border-2 border-dashed border-blue-400 rounded-xl p-4">
                            <p class="text-sm text-gray-700">Second item (no spacing)</p>
                        </div>
                        <div class="border-2 border-dashed border-blue-400 rounded-xl p-4">
                            <p class="text-sm text-gray-700">Third item</p>
                        </div>
                    </x-container>
                </div>

                <div>
                    <h4 class="text-sm font-medium text-gray-700 mb-2">Vertical Spacing 2</h4>
                    <x-container size="6xl" :vertical-spacing="2" class="border-2 border-dashed border-gray-500 rounded-xl">
                        <div class="border-2 border-dashed border-blue-400 rounded-xl p-4">
                            <p class="text-sm text-gray-700">First item</p>
                        </div>
                        <div class="border-2 border-dashed border-blue-400 rounded-xl p-4">
                            <p class="text-sm text-gray-700">Second item (space-y-2)</p>
                        </div>
                        <div class="border-2 border-dashed border-blue-400 rounded-xl p-4">
                            <p class="text-sm text-gray-700">Third item</p>
                        </div>
                    </x-container>
                </div>

                <div>
                    <h4 class="text-sm font-medium text-gray-700 mb-2">Vertical Spacing 4</h4>
                    <x-container size="6xl" :vertical-spacing="4" class="border-2 border-dashed border-gray-500 rounded-xl">
                        <div class="border-2 border-dashed border-blue-400 rounded-xl p-4">
                            <p class="text-sm text-gray-700">First item</p>
                        </div>
                        <div class="border-2 border-dashed border-blue-400 rounded-xl p-4">
                            <p class="text-sm text-gray-700">Second item (space-y-4)</p>
                        </div>
                        <div class="border-2 border-dashed border-blue-400 rounded-xl p-4">
                            <p class="text-sm text-gray-700">Third item</p>
                        </div>
                    </x-container>
                </div>

                <div>
                    <h4 class="text-sm font-medium text-gray-700 mb-2">Vertical Spacing 6 (Default)</h4>
                    <x-container size="6xl" :vertical-spacing="6" class="border-2 border-dashed border-gray-500 rounded-xl">
                        <div class="border-2 border-dashed border-blue-400 rounded-xl p-4">
                            <p class="text-sm text-gray-700">First item</p>
                        </div>
                        <div class="border-2 border-dashed border-blue-400 rounded-xl p-4">
                            <p class="text-sm text-gray-700">Second item (space-y-6, default)</p>
                        </div>
                        <div class="border-2 border-dashed border-blue-400 rounded-xl p-4">
                            <p class="text-sm text-gray-700">Third item</p>
                        </div>
                    </x-container>
                </div>
            </div>
        </x-container>

        <!-- Flexbox Alignment -->
        <x-container size="6xl">
            <h3 class="text-xl font-medium text-gray-900 mb-6 mt-12">Flexbox Alignment</h3>
            <p class="text-sm text-gray-600 mb-4">Note: Container justify/align props require adding <code class="bg-gray-100 px-1 py-0.5 rounded">flex</code> class manually.</p>
            <div class="space-y-6">
                <div>
                    <h4 class="text-sm font-medium text-gray-700 mb-2">Justify: Start</h4>
                    <x-container size="6xl" justify="start" :vertical-spacing="0" class="border-2 border-dashed border-gray-500 rounded-xl">
                        <div class="border-2 border-dashed border-blue-400 rounded-xl p-4">
                            <p class="text-sm text-gray-700">Item 1</p>
                        </div>
                        <div class="border-2 border-dashed border-blue-400 rounded-xl p-4">
                            <p class="text-sm text-gray-700">Item 2</p>
                        </div>
                    </x-container>
                </div>

                <div>
                    <h4 class="text-sm font-medium text-gray-700 mb-2">Justify: Center</h4>
                    <x-container size="6xl" justify="center" :vertical-spacing="0" class="border-2 border-dashed border-gray-500 rounded-xl">
                        <div class="border-2 border-dashed border-blue-400 rounded-xl p-4">
                            <p class="text-sm text-gray-700">Item 1</p>
                        </div>
                        <div class="border-2 border-dashed border-blue-400 rounded-xl p-4">
                            <p class="text-sm text-gray-700">Item 2</p>
                        </div>
                    </x-container>
                </div>

                <div>
                    <h4 class="text-sm font-medium text-gray-700 mb-2">Justify: End</h4>
                    <x-container size="6xl" justify="end" :vertical-spacing="0" class="border-2 border-dashed border-gray-500 rounded-xl">
                        <div class="border-2 border-dashed border-blue-400 rounded-xl p-4">
                            <p class="text-sm text-gray-700">Item 1</p>
                        </div>
                        <div class="border-2 border-dashed border-blue-400 rounded-xl p-4">
                            <p class="text-sm text-gray-700">Item 2</p>
                        </div>
                    </x-container>
                </div>

                <div>
                    <h4 class="text-sm font-medium text-gray-700 mb-2">Justify: Between</h4>
                    <x-container size="6xl" justify="between" :vertical-spacing="0" class="border-2 border-dashed border-gray-500 rounded-xl">
                        <div class="border-2 border-dashed border-blue-400 rounded-xl p-4">
                            <p class="text-sm text-gray-700">Item 1</p>
                        </div>
                        <div class="border-2 border-dashed border-blue-400 rounded-xl p-4">
                            <p class="text-sm text-gray-700">Item 2</p>
                        </div>
                    </x-container>
                </div>
            </div>
        </x-container>
    </x-section>
@endsection
