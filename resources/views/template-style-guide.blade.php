{{--
    Template Name: Style guide
--}}

@extends('templates.app')

@section('content')
    <x-organizers.container size="8xl">
        <x-organizers.section size="2xl" theme-color="primary" class="rounded-xl">
            <x-organizers.container size="2xl" text-align="center">
                @include('partials.page-header')

                <p class="text-center text-gray-700">
                    Sleak is a modern, clean, and responsive theme for WordPress. It is built with Tailwind CSS and Alpine.js, and is designed to be easy to use and customize.
                </p>
            </x-organizers.container>
        </x-organizers.section>
    </x-organizers.container>

    <x-organizers.section>
        <x-organizers.container size="6xl">
            <x-ui.heading :level="2" size="3xl" class="text-gray-900 mb-8">Alert</x-ui.heading>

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
        </x-organizers.container>
    </x-organizers.section>

    <x-organizers.section>
        <x-organizers.container size="6xl">
            <x-ui.heading :level="2" size="3xl" class="text-gray-900 mb-8">Typography</x-ui.heading>

            <!-- Heading Levels -->
            <div class="space-y-6">
                <div class="space-y-3">
                    <x-ui.heading :level="3" size="xl" class="font-medium text-gray-900">Heading Levels</x-ui.heading>
                    <p class="text-sm text-gray-600">Default heading styles for each level (h1-h6).</p>
                </div>
                
                <div class="space-y-4">
                    <div>
                        <span class="text-xs font-mono text-gray-500">h1</span>
                        <x-ui.heading :level="1">Heading Level 1</x-ui.heading>
                    </div>
                    <div>
                        <span class="text-xs font-mono text-gray-500">h2</span>
                        <x-ui.heading :level="2">Heading Level 2</x-ui.heading>
                    </div>
                    <div>
                        <span class="text-xs font-mono text-gray-500">h3</span>
                        <x-ui.heading :level="3">Heading Level 3</x-ui.heading>
                    </div>
                    <div>
                        <span class="text-xs font-mono text-gray-500">h4</span>
                        <x-ui.heading :level="4">Heading Level 4</x-ui.heading>
                    </div>
                    <div>
                        <span class="text-xs font-mono text-gray-500">h5</span>
                        <x-ui.heading :level="5">Heading Level 5</x-ui.heading>
                    </div>
                    <div>
                        <span class="text-xs font-mono text-gray-500">h6</span>
                        <x-ui.heading :level="6">Heading Level 6</x-ui.heading>
                    </div>
                </div>
            </div>

            <!-- Heading Sizes -->
            <div class="space-y-6 mt-12">
                <div class="space-y-3">
                    <x-ui.heading :level="3" size="xl" class="font-medium text-gray-900">Heading Sizes</x-ui.heading>
                    <p class="text-sm text-gray-600">All available sizes applied to h2 level. You can combine any level with any size.</p>
                </div>
                
                <div class="space-y-4">
                    <div class="flex items-center gap-4">
                        <span class="text-sm font-medium text-gray-700 w-25 shrink-0">XS:</span>
                        <x-ui.heading :level="2" size="xs">Extra Small Heading</x-ui.heading>
                    </div>
                    <div class="flex items-center gap-4">
                        <span class="text-sm font-medium text-gray-700 w-25 shrink-0">SM:</span>
                        <x-ui.heading :level="2" size="sm">Small Heading</x-ui.heading>
                    </div>
                    <div class="flex items-center gap-4">
                        <span class="text-sm font-medium text-gray-700 w-25 shrink-0">MD:</span>
                        <x-ui.heading :level="2" size="md">Medium Heading</x-ui.heading>
                    </div>
                    <div class="flex items-center gap-4">
                        <span class="text-sm font-medium text-gray-700 w-25 shrink-0">LG:</span>
                        <x-ui.heading :level="2" size="lg">Large Heading</x-ui.heading>
                    </div>
                    <div class="flex items-center gap-4">
                        <span class="text-sm font-medium text-gray-700 w-25 shrink-0">XL:</span>
                        <x-ui.heading :level="2" size="xl">Extra Large Heading</x-ui.heading>
                    </div>
                    <div class="flex items-center gap-4">
                        <span class="text-sm font-medium text-gray-700 w-25 shrink-0">2XL:</span>
                        <x-ui.heading :level="2" size="2xl">2XL Heading</x-ui.heading>
                    </div>
                    <div class="flex items-center gap-4">
                        <span class="text-sm font-medium text-gray-700 w-25 shrink-0">3XL:</span>
                        <x-ui.heading :level="2" size="3xl">3XL Heading</x-ui.heading>
                    </div>
                    <div class="flex items-center gap-4">
                        <span class="text-sm font-medium text-gray-700 w-25 shrink-0">4XL:</span>
                        <x-ui.heading :level="2" size="4xl">4XL Heading</x-ui.heading>
                    </div>
                    <div class="flex items-center gap-4">
                        <span class="text-sm font-medium text-gray-700 w-25 shrink-0">5XL:</span>
                        <x-ui.heading :level="2" size="5xl">5XL Heading</x-ui.heading>
                    </div>
                    <div class="flex items-center gap-4">
                        <span class="text-sm font-medium text-gray-700 w-25 shrink-0">6XL:</span>
                        <x-ui.heading :level="2" size="6xl">6XL Heading</x-ui.heading>
                    </div>
                </div>
            </div>

            <!-- Level and Size Combinations -->
            <div class="space-y-6 mt-12">
                <div class="space-y-3">
                    <x-ui.heading :level="3" size="xl" class="font-medium text-gray-900">Level and Size Combinations</x-ui.heading>
                    <p class="text-sm text-gray-600">Examples of combining different heading levels with custom sizes.</p>
                </div>
                
                <div class="space-y-4">
                    <div class="flex items-center gap-4">
                        <span class="text-sm font-medium text-gray-700 w-25 shrink-0">h1 + 2XL:</span>
                        <x-ui.heading :level="1" size="2xl">H1 with 2XL Size</x-ui.heading>
                    </div>
                    <div class="flex items-center gap-4">
                        <span class="text-sm font-medium text-gray-700 w-25 shrink-0">h3 + XL:</span>
                        <x-ui.heading :level="3" size="xl">H3 with XL Size</x-ui.heading>
                    </div>
                    <div class="flex items-center gap-4">
                        <span class="text-sm font-medium text-gray-700 w-25 shrink-0">h4 + LG:</span>
                        <x-ui.heading :level="4" size="lg">H4 with Large Size</x-ui.heading>
                    </div>
                    <div class="flex items-center gap-4">
                        <span class="text-sm font-medium text-gray-700 w-25 shrink-0">h6 + XS:</span>
                        <x-ui.heading :level="6" size="xs">H6 with Extra Small Size</x-ui.heading>
                    </div>
                </div>
            </div>

            <!-- Paragraphs -->
            <div class="space-y-6 mt-12">
                <div class="space-y-3">
                    <x-ui.heading :level="3" size="xl" class="font-medium text-gray-900">Paragraphs</x-ui.heading>
                    <p class="text-sm text-gray-600">Standard paragraph styles and text sizes.</p>
                </div>
                
                <div class="space-y-4">
                    <div class="flex items-start gap-4">
                        <span class="text-sm font-medium text-gray-700 w-25 shrink-0">Default:</span>
                        <p class="text-gray-700">This is a default paragraph. It demonstrates the standard text styling used throughout the theme. The text is readable and well-spaced, providing a comfortable reading experience for users.</p>
                    </div>
                    
                    <div class="flex items-start gap-4">
                        <span class="text-sm font-medium text-gray-700 w-25 shrink-0">SM:</span>
                        <p class="text-sm text-gray-700">This is a small paragraph using the text-sm class. It's useful for captions, footnotes, or secondary information that doesn't need as much visual weight as the main content.</p>
                    </div>
                    
                    <div class="flex items-start gap-4">
                        <span class="text-sm font-medium text-gray-700 w-25 shrink-0">LG:</span>
                        <p class="text-lg text-gray-700">This is a large paragraph using the text-lg class. It can be used to emphasize important content or create visual hierarchy within a section of text.</p>
                    </div>
                    
                    <div class="flex items-start gap-4">
                        <span class="text-sm font-medium text-gray-700 w-25 shrink-0">XL:</span>
                        <p class="text-xl text-gray-700">This is an extra large paragraph using the text-xl class. It's great for lead paragraphs or introductory text that needs to stand out.</p>
                    </div>
                    
                    <div class="flex items-start gap-4">
                        <span class="text-sm font-medium text-gray-700 w-25 shrink-0">Multiple:</span>
                        <div class="space-y-4">
                            <p class="text-gray-700">This is the first paragraph in a series. It demonstrates how multiple paragraphs work together to create readable content blocks.</p>
                            <p class="text-gray-700">This is the second paragraph. It shows proper spacing between paragraphs, making the content easy to scan and read.</p>
                            <p class="text-gray-700">This is the third paragraph. Together, these paragraphs form a cohesive text block that's both visually appealing and functional.</p>
                        </div>
                    </div>
                </div>
            </div>
        </x-organizers.container>
    </x-organizers.section>

    <x-organizers.section>
        <x-organizers.container size="6xl">
            <x-ui.heading :level="2" size="3xl" class="text-gray-900 mb-8">{!! __('Buttons', 'sleak') !!}</x-ui.heading>
            
            <!-- Theme Colors -->
            <div>
                <x-ui.heading :level="3" size="xl" class="font-medium text-gray-900 mb-6">Theme Colors</x-ui.heading>
                <x-organizers.grid cols="1" colsMd="2" colsLg="3" gap="8">
                    <x-organizers.grid-column size="4">
                        <x-ui.heading :level="4" size="sm" class="font-medium text-gray-700 mb-4">Primary</x-ui.heading>
                        <div class="flex gap-3">
                            <x-ui.button theme-color="primary" :link="['href' => 'https://www.google.com', 'target' => '_blank']">Primary Button</x-ui.button>
                            <x-ui.button theme-color="primary" theme-type="outline">Primary Outline</x-ui.button>
                        </div>
                    </x-organizers.grid-column>
                    <x-organizers.grid-column size="4">
                        <x-ui.heading :level="4" size="sm" class="font-medium text-gray-700 mb-4">Secondary</x-ui.heading>
                        <div class="flex gap-3">
                            <x-ui.button theme-color="secondary">Secondary Button</x-ui.button>
                            <x-ui.button theme-color="secondary" theme-type="outline">Secondary Outline</x-ui.button>
                        </div>
                    </x-organizers.grid-column>
                    <x-organizers.grid-column size="4">
                        <x-ui.heading :level="4" size="sm" class="font-medium text-gray-700 mb-4">Success</x-ui.heading>
                        <div class="flex gap-3">
                            <x-ui.button theme-color="success">Success Button</x-ui.button>
                            <x-ui.button theme-color="success" theme-type="outline">Success Outline</x-ui.button>
                        </div>
                    </x-organizers.grid-column>
                    <x-organizers.grid-column size="4">
                        <x-ui.heading :level="4" size="sm" class="font-medium text-gray-700 mb-4">Danger</x-ui.heading>
                        <div class="flex gap-3">
                            <x-ui.button theme-color="danger">Danger Button</x-ui.button>
                            <x-ui.button theme-color="danger" theme-type="outline">Danger Outline</x-ui.button>
                        </div>
                    </x-organizers.grid-column>
                    <x-organizers.grid-column size="4">
                        <x-ui.heading :level="4" size="sm" class="font-medium text-gray-700 mb-4">Warning</x-ui.heading>
                        <div class="flex gap-3">
                            <x-ui.button theme-color="warning">Warning Button</x-ui.button>
                            <x-ui.button theme-color="warning" theme-type="outline">Warning Outline</x-ui.button>
                        </div>
                    </x-organizers.grid-column>
                    <x-organizers.grid-column size="4">
                        <x-ui.heading :level="4" size="sm" class="font-medium text-gray-700 mb-4">Default</x-ui.heading>
                        <div class="flex gap-3">
                            <x-ui.button>Default Button</x-ui.button>
                            <x-ui.button theme-type="outline">Default Outline</x-ui.button>
                        </div>
                    </x-organizers.grid-column>
                </x-organizers.grid>
            </div>

            <!-- Sizes -->
            <div>
                <x-ui.heading :level="3" size="xl" class="font-medium text-gray-900 mb-6">Sizes</x-ui.heading>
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
                <x-ui.heading :level="3" size="xl" class="font-medium text-gray-900 mb-6">Pill Style</x-ui.heading>
                <div class="flex gap-3">
                    <x-ui.button theme-color="primary" pill>Pill Button</x-ui.button>
                    <x-ui.button theme-color="primary" theme-type="outline" pill>Pill Outline</x-ui.button>
                    <x-ui.button theme-color="success" pill>Success Pill</x-ui.button>
                    <x-ui.button theme-color="danger" theme-type="outline" pill>Danger Pill</x-ui.button>
                </div>
            </div>

            <!-- With Chevron -->
            <div>
                <x-ui.heading :level="3" size="xl" class="font-medium text-gray-900 mb-6">With Chevron</x-ui.heading>
                <div class="flex gap-3">
                    <x-ui.button theme-color="primary" chevron>
                        Get Started
                    </x-ui.button>

                    <x-ui.button theme-color="primary" theme-type="outline" chevron>
                        Learn More
                    </x-ui.button>

                    <x-ui.button theme-color="primary" chevron chevron-dir="left">
                        Back
                    </x-ui.button>
                </div>
            </div>

            <!-- Link Buttons -->
            <div>
                <x-ui.heading :level="3" size="xl" class="font-medium text-gray-900 mb-6">Link Buttons</x-ui.heading>
                <div class="flex gap-3">
                    <x-ui.button theme-color="primary" link="https://example.com">Link Button</x-ui.button>
                    <x-ui.button theme-color="primary" theme-type="outline" link="https://example.com" target="_blank">External Link</x-ui.button>
                </div>
            </div>

            <!-- Button Types -->
            <div>
                <x-ui.heading :level="3" size="xl" class="font-medium text-gray-900 mb-6">Button Types</x-ui.heading>
                <div class="flex gap-3">
                    <x-ui.button type="button" theme-color="primary">Button Type</x-ui.button>
                    <x-ui.button type="submit" theme-color="success">Submit Type</x-ui.button>
                    <x-ui.button type="reset" theme-color="secondary">Reset Type</x-ui.button>
                </div>
            </div>
        </x-organizers.container>
    </x-organizers.section>

    <x-organizers.section>
        <x-organizers.container size="6xl">
            <x-ui.heading :level="2" size="3xl" class="text-gray-900 mb-8">Offcanvas</x-ui.heading>

            <!-- Positions -->
            <div>
                <x-ui.heading :level="3" size="xl" class="font-medium text-gray-900 mb-6">Positions</x-ui.heading>
                <div class="space-y-4">
                    <div class="flex items-start gap-4">
                        <span class="text-sm font-medium text-gray-700 w-25 shrink-0">End:</span>
                        <div class="flex-1">
                            <x-ui.offcanvas position="end" size="md" title="Offcanvas End" data-ref="offcanvas-end">
                                <x-slot name="trigger">
                                    <x-ui.button @click="open = true">Open End</x-ui.button>
                                </x-slot>

                                <p class="text-gray-700">This is an offcanvas that slides in from the end (right side).</p>
                            </x-ui.offcanvas>
                        </div>
                    </div>

                    <div class="flex items-start gap-4">
                        <span class="text-sm font-medium text-gray-700 w-25 shrink-0">Start:</span>
                        <div class="flex-1">
                            <x-ui.offcanvas position="start" size="md" title="Offcanvas Start" data-ref="offcanvas-start">
                                <x-slot name="trigger">
                                    <x-ui.button @click="open = true">Open Start</x-ui.button>
                                </x-slot>

                                <p class="text-gray-700">This is an offcanvas that slides in from the start (left side).</p>
                            </x-ui.offcanvas>
                        </div>
                    </div>

                    <div class="flex items-start gap-4">
                        <span class="text-sm font-medium text-gray-700 w-25 shrink-0">Top:</span>
                        <div class="flex-1">
                            <x-ui.offcanvas position="top" title="Offcanvas Top" data-ref="offcanvas-top">
                                <x-slot name="trigger">
                                    <x-ui.button @click="open = true">Open Top</x-ui.button>
                                </x-slot>

                                <p class="text-gray-700">This is an offcanvas that slides down from the top.</p>
                            </x-ui.offcanvas>
                        </div>
                    </div>

                    <div class="flex items-start gap-4">
                        <span class="text-sm font-medium text-gray-700 w-25 shrink-0">Bottom:</span>
                        <div class="flex-1">
                            <x-ui.offcanvas position="bottom" title="Offcanvas Bottom" data-ref="offcanvas-bottom">
                                <x-slot name="trigger">
                                    <x-ui.button @click="open = true">Open Bottom</x-ui.button>
                                </x-slot>

                                <p class="text-gray-700">This is an offcanvas that slides up from the bottom.</p>
                            </x-ui.offcanvas>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Sizes -->
            <div>
                <x-ui.heading :level="3" size="xl" class="font-medium text-gray-900 mb-6">Sizes</x-ui.heading>

                <div class="space-y-4">
                    <div class="flex items-start gap-4">
                        <span class="text-sm font-medium text-gray-700 w-25 shrink-0">XS:</span>
                        <div class="flex-1">
                            <x-ui.offcanvas position="end" size="xs" title="Small Offcanvas" data-ref="offcanvas-xs">
                                <x-slot name="trigger">
                                    <x-ui.button size="sm" @click="open = true">Open XS</x-ui.button>
                                </x-slot>

                                <p class="text-sm text-gray-700">Extra small size offcanvas.</p>
                            </x-ui.offcanvas>
                        </div>
                    </div>

                    <div class="flex items-start gap-4">
                        <span class="text-sm font-medium text-gray-700 w-25 shrink-0">SM:</span>
                        <div class="flex-1">
                            <x-ui.offcanvas position="end" size="sm" title="Small Offcanvas" data-ref="offcanvas-sm">
                                <x-slot name="trigger">
                                    <x-ui.button size="sm" @click="open = true">Open SM</x-ui.button>
                                </x-slot>

                                <p class="text-sm text-gray-700">Small size offcanvas.</p>
                            </x-ui.offcanvas>
                        </div>
                    </div>

                    <div class="flex items-start gap-4">
                        <span class="text-sm font-medium text-gray-700 w-25 shrink-0">MD:</span>
                        <div class="flex-1">
                            <x-ui.offcanvas position="end" size="md" title="Medium Offcanvas" data-ref="offcanvas-md">
                                <x-slot name="trigger">
                                    <x-ui.button size="sm" @click="open = true">Open MD</x-ui.button>
                                </x-slot>

                                <p class="text-sm text-gray-700">Medium size offcanvas (default).</p>
                            </x-ui.offcanvas>
                        </div>
                    </div>

                    <div class="flex items-start gap-4">
                        <span class="text-sm font-medium text-gray-700 w-25 shrink-0">LG:</span>
                        <div class="flex-1">
                            <x-ui.offcanvas position="end" size="lg" title="Large Offcanvas" data-ref="offcanvas-lg">
                                <x-slot name="trigger">
                                    <x-ui.button size="sm" @click="open = true">Open LG</x-ui.button>
                                </x-slot>

                                <p class="text-sm text-gray-700">Large size offcanvas.</p>
                            </x-ui.offcanvas>
                        </div>
                    </div>

                    <div class="flex items-start gap-4">
                        <span class="text-sm font-medium text-gray-700 w-25 shrink-0">XL:</span>
                        <div class="flex-1">
                            <x-ui.offcanvas position="end" size="xl" title="Extra Large Offcanvas" data-ref="offcanvas-xl">
                                <x-slot name="trigger">
                                    <x-ui.button size="sm" @click="open = true">Open XL</x-ui.button>
                                </x-slot>

                                <p class="text-sm text-gray-700">Extra large size offcanvas.</p>
                            </x-ui.offcanvas>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Without Title -->
            <div>
                <x-ui.heading :level="3" size="xl" class="font-medium text-gray-900 mb-6">Without Title</x-ui.heading>

                <x-ui.offcanvas position="end" size="md" data-ref="offcanvas-no-title">
                    <x-slot name="trigger">
                        <x-ui.button @click="open = true">Open Without Title</x-ui.button>
                    </x-slot>

                    <div class="space-y-4">
                        <x-ui.heading :level="3" size="lg" class="font-semibold text-gray-900">Custom Header</x-ui.heading>
                        <p class="text-gray-700">This offcanvas doesn't have a title prop, so you can create your own header structure.</p>
                    </div>
                </x-ui.offcanvas>
            </div>

            <!-- With Footer -->
            <div>
                <x-ui.heading :level="3" size="xl" class="font-medium text-gray-900 mb-6">With Footer</x-ui.heading>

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
        </x-organizers.container>
    </x-organizers.section>

    <x-organizers.section>
        <x-organizers.container size="6xl">
            <x-ui.heading :level="2" size="3xl" class="text-gray-900 mb-8">Modal</x-ui.heading>

            <!-- Basic Modal -->
            <div>
                <x-ui.heading :level="3" size="xl" class="font-medium text-gray-900 mb-6">Basic Modal</x-ui.heading>
                <x-ui.modal size="md" title="Modal Title" data-ref="modal-basic">
                    <x-slot name="trigger">
                        <x-ui.button @click="open = true">Open Modal</x-ui.button>
                    </x-slot>

                    <p class="text-gray-700">This is a basic modal dialog with a title and content.</p>
                </x-ui.modal>
            </div>

            <!-- Sizes -->
            <div>
                <x-ui.heading :level="3" size="xl" class="font-medium text-gray-900 mb-6">Sizes</x-ui.heading>
                <div class="space-y-4">
                    <div class="flex items-start gap-4">
                        <span class="text-sm font-medium text-gray-700 w-25 shrink-0">XS:</span>
                        <div class="flex-1">
                            <x-ui.modal size="xs" title="Small Modal" data-ref="modal-xs">
                                <x-slot name="trigger">
                                    <x-ui.button size="sm" @click="open = true">Open XS</x-ui.button>
                                </x-slot>
                                <p class="text-sm text-gray-700">Extra small size modal.</p>
                            </x-ui.modal>
                        </div>
                    </div>

                    <div class="flex items-start gap-4">
                        <span class="text-sm font-medium text-gray-700 w-25 shrink-0">SM:</span>
                        <div class="flex-1">
                            <x-ui.modal size="sm" title="Small Modal" data-ref="modal-sm">
                                <x-slot name="trigger">
                                    <x-ui.button size="sm" @click="open = true">Open SM</x-ui.button>
                                </x-slot>
                                <p class="text-sm text-gray-700">Small size modal.</p>
                            </x-ui.modal>
                        </div>
                    </div>

                    <div class="flex items-start gap-4">
                        <span class="text-sm font-medium text-gray-700 w-25 shrink-0">MD:</span>
                        <div class="flex-1">
                            <x-ui.modal size="md" title="Medium Modal" data-ref="modal-md">
                                <x-slot name="trigger">
                                    <x-ui.button size="sm" @click="open = true">Open MD</x-ui.button>
                                </x-slot>
                                <p class="text-sm text-gray-700">Medium size modal (default).</p>
                            </x-ui.modal>
                        </div>
                    </div>

                    <div class="flex items-start gap-4">
                        <span class="text-sm font-medium text-gray-700 w-25 shrink-0">LG:</span>
                        <div class="flex-1">
                            <x-ui.modal size="lg" title="Large Modal" data-ref="modal-lg">
                                <x-slot name="trigger">
                                    <x-ui.button size="sm" @click="open = true">Open LG</x-ui.button>
                                </x-slot>
                                <p class="text-sm text-gray-700">Large size modal.</p>
                            </x-ui.modal>
                        </div>
                    </div>

                    <div class="flex items-start gap-4">
                        <span class="text-sm font-medium text-gray-700 w-25 shrink-0">XL:</span>
                        <div class="flex-1">
                            <x-ui.modal size="xl" title="Extra Large Modal" data-ref="modal-xl">
                                <x-slot name="trigger">
                                    <x-ui.button size="sm" @click="open = true">Open XL</x-ui.button>
                                </x-slot>
                                <p class="text-sm text-gray-700">Extra large size modal.</p>
                            </x-ui.modal>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Without Title -->
            <div>
                <x-ui.heading :level="3" size="xl" class="font-medium text-gray-900 mb-6">Without Title</x-ui.heading>
                <x-ui.modal size="md" data-ref="modal-no-title">
                    <x-slot name="trigger">
                        <x-ui.button @click="open = true">Open Without Title</x-ui.button>
                    </x-slot>

                    <div class="space-y-4">
                        <x-ui.heading :level="3" size="lg" class="font-semibold text-gray-900">Custom Header</x-ui.heading>
                        <p class="text-gray-700">This modal doesn't have a title prop, so you can create your own header structure.</p>
                    </div>
                </x-ui.modal>
            </div>

            <!-- With Footer -->
            <div>
                <x-ui.heading :level="3" size="xl" class="font-medium text-gray-900 mb-6">With Footer</x-ui.heading>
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
                <x-ui.heading :level="3" size="xl" class="font-medium text-gray-900 mb-6">Confirmation Modal</x-ui.heading>
                
                <div class="space-y-6">
                    <!-- Basic Confirmation -->
                    <div>
                        <x-ui.heading :level="4" size="sm" class="font-medium text-gray-700 mb-4">Basic Confirmation</x-ui.heading>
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
                        <x-ui.heading :level="4" size="sm" class="font-medium text-gray-700 mb-4">Custom Button Labels</x-ui.heading>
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
        </x-organizers.container>
    </x-organizers.section>

    <x-organizers.section>
        <x-organizers.container size="6xl">
            <x-ui.heading :level="2" size="3xl" class="text-gray-900 mb-8">Section</x-ui.heading>

            <!-- Theme Colors -->
            <div>
                <x-ui.heading :level="3" size="xl" class="font-medium text-gray-900 mb-6">Theme Colors</x-ui.heading>
                <div class="space-y-6">
                    <div>
                        <x-ui.heading :level="4" size="sm" class="font-medium text-gray-700 mb-2">Primary</x-ui.heading>
                        <x-organizers.section theme-color="primary" size="md">
                            <x-organizers.container size="6xl">
                                <div class="border-2 border-dashed border-blue-400 rounded-xl p-8 text-center">
                                    <p class="text-gray-700">Section with primary theme color</p>
                                </div>
                            </x-organizers.container>
                        </x-organizers.section>
                    </div>

                    <div>
                        <x-ui.heading :level="4" size="sm" class="font-medium text-gray-700 mb-2">Secondary</x-ui.heading>
                        <x-organizers.section theme-color="secondary" size="md">
                            <x-organizers.container size="6xl">
                                <div class="border-2 border-dashed border-blue-400 rounded-xl p-8 text-center">
                                    <p class="text-gray-700">Section with secondary theme color</p>
                                </div>
                            </x-organizers.container>
                        </x-organizers.section>
                    </div>

                    <div>
                        <x-ui.heading :level="4" size="sm" class="font-medium text-gray-700 mb-2">Dark</x-ui.heading>
                        <x-organizers.section theme-color="dark" class="dark" size="md">
                            <x-organizers.container size="6xl">
                                <div class="border-2 border-dashed border-blue-400 rounded-xl p-8 text-center">
                                    <p class="text-gray-700">Section with dark theme color</p>
                                </div>
                            </x-organizers.container>
                        </x-organizers.section>
                    </div>

                    <div>
                        <x-ui.heading :level="4" size="sm" class="font-medium text-gray-700 mb-2">Light</x-ui.heading>
                        <x-organizers.section theme-color="light" size="md">
                            <x-organizers.container size="6xl">
                                <div class="border-2 border-dashed border-blue-400 rounded-xl p-8 text-center">
                                    <p class="text-gray-700">Section with light theme color</p>
                                </div>
                            </x-organizers.container>
                        </x-organizers.section>
                    </div>
                </div>
            </div>

            <!-- Sizes -->
            <div>
                <x-ui.heading :level="3" size="xl" class="font-medium text-gray-900 mb-6 mt-12">Sizes (Padding)</x-ui.heading>
                <div class="space-y-6">
                    <div>
                        <x-ui.heading :level="4" size="sm" class="font-medium text-gray-700 mb-2">XS (Extra Small)</x-ui.heading>
                        <x-organizers.section size="xs" theme-color="light">
                            <x-organizers.container size="6xl">
                                <div class="border-2 border-dashed border-blue-400 rounded-xl p-4 text-center">
                                    <p class="text-sm text-gray-700">Extra small padding (py-4)</p>
                                </div>
                            </x-organizers.container>
                        </x-organizers.section>
                    </div>

                    <div>
                        <x-ui.heading :level="4" size="sm" class="font-medium text-gray-700 mb-2">SM (Small)</x-ui.heading>
                        <x-organizers.section size="sm" theme-color="light">
                            <x-organizers.container size="6xl">
                                <div class="border-2 border-dashed border-blue-400 rounded-xl p-4 text-center">
                                    <p class="text-sm text-gray-700">Small padding (py-6)</p>
                                </div>
                            </x-organizers.container>
                        </x-organizers.section>
                    </div>

                    <div>
                        <x-ui.heading :level="4" size="sm" class="font-medium text-gray-700 mb-2">MD (Medium) - Default</x-ui.heading>
                        <x-organizers.section size="md" theme-color="light">
                            <x-organizers.container size="6xl">
                                <div class="border-2 border-dashed border-blue-400 rounded-xl p-4 text-center">
                                    <p class="text-sm text-gray-700">Medium padding (py-8)</p>
                                </div>
                            </x-organizers.container>
                        </x-organizers.section>
                    </div>

                    <div>
                        <x-ui.heading :level="4" size="sm" class="font-medium text-gray-700 mb-2">LG (Large)</x-ui.heading>
                        <x-organizers.section size="lg" theme-color="light">
                            <x-organizers.container size="6xl">
                                <div class="border-2 border-dashed border-blue-400 rounded-xl p-4 text-center">
                                    <p class="text-sm text-gray-700">Large padding (py-12)</p>
                                </div>
                            </x-organizers.container>
                        </x-organizers.section>
                    </div>

                    <div>
                        <x-ui.heading :level="4" size="sm" class="font-medium text-gray-700 mb-2">XL (Extra Large)</x-ui.heading>
                        <x-organizers.section size="xl" theme-color="light">
                            <x-organizers.container size="6xl">
                                <div class="border-2 border-dashed border-blue-400 rounded-xl p-4 text-center">
                                    <p class="text-sm text-gray-700">Extra large padding (py-16)</p>
                                </div>
                            </x-organizers.container>
                        </x-organizers.section>
                    </div>

                    <div>
                        <x-ui.heading :level="4" size="sm" class="font-medium text-gray-700 mb-2">2XL</x-ui.heading>
                        <x-organizers.section size="2xl" theme-color="light">
                            <x-organizers.container size="6xl">
                                <div class="border-2 border-dashed border-blue-400 rounded-xl p-4 text-center">
                                    <p class="text-sm text-gray-700">2XL padding (py-20)</p>
                                </div>
                            </x-organizers.container>
                        </x-organizers.section>
                    </div>
                </div>
            </div>

            <!-- Background Images -->
            <div>
                <x-ui.heading :level="3" size="xl" class="font-medium text-gray-900 mb-6 mt-12">Background Images</x-ui.heading>
                <div class="space-y-6">
                    <div>
                        <x-ui.heading :level="4" size="sm" class="font-medium text-gray-700 mb-2">With Background Image (Cover)</x-ui.heading>
                        <x-organizers.section background-image="https://picsum.photos/1920/800" size="2xl" class="dark" overlay>
                            <x-organizers.container size="6xl">
                                <div class="border-2 border-dashed border-gray-900 rounded-xl p-8 text-center relative z-20">
                                    <p class="text-gray-900 font-semibold">Section with background image and overlay</p>
                                </div>
                            </x-organizers.container>
                        </x-organizers.section>
                    </div>

                    <div>
                        <x-ui.heading :level="4" size="sm" class="font-medium text-gray-700 mb-2">With Background Image (No Overlay)</x-ui.heading>
                        <x-organizers.section background-image="https://picsum.photos/1920/600?random=2" size="2xl" class="dark">
                            <x-organizers.container size="6xl">
                                <div class="border-2 border-dashed border-gray-900 rounded-xl p-8 text-center">
                                    <p class="text-gray-900 font-semibold">Section with background image (no overlay)</p>
                                </div>
                            </x-organizers.container>
                        </x-organizers.section>
                    </div>
                </div>
            </div>
        </x-organizers.container>
    </x-organizers.section>

    <x-organizers.section>
        <x-organizers.container size="6xl">
            <x-ui.heading :level="2" size="3xl" class="text-gray-900">Container</x-ui.heading>
            <x-ui.heading :level="3" size="xl" class="font-medium text-gray-900">Sizes (Max Width)</x-ui.heading>
        </x-organizers.container>

        <!-- Sizes -->
        <div>
            <div class="space-y-8">
                <div>
                    <x-organizers.container size="xs">
                        <div class="p-6 text-center border-2 border-dashed border-gray-500 rounded-xl">
                            <p class="text-sm text-gray-700">Extra small container</p>
                        </div>
                    </x-organizers.container>
                </div>

                <div>
                    <x-organizers.container size="sm">
                        <div class="p-6 text-center border-2 border-dashed border-gray-500 rounded-xl">
                            <p class="text-sm text-gray-700">Small container</p>
                        </div>
                    </x-organizers.container>
                </div>

                <div>
                    <x-organizers.container size="md">
                        <div class="p-6 text-center border-2 border-dashed border-gray-500 rounded-xl">
                            <p class="text-sm text-gray-700">Medium container</p>
                        </div>
                    </x-organizers.container>
                </div>

                <div>
                    <x-organizers.container size="lg">
                        <div class="p-6 text-center border-2 border-dashed border-gray-500 rounded-xl">
                            <p class="text-sm text-gray-700">Large container</p>
                        </div>
                    </x-organizers.container>
                </div>

                <div>
                    <x-organizers.container size="xl">
                        <div class="p-6 text-center border-2 border-dashed border-gray-500 rounded-xl">
                            <p class="text-sm text-gray-700">Extra large container</p>
                        </div>
                    </x-organizers.container>
                </div>

                <div>
                    <x-organizers.container size="2xl">
                        <div class="p-6 text-center border-2 border-dashed border-gray-500 rounded-xl">
                            <p class="text-sm text-gray-700">2XL container</p>
                        </div>
                    </x-organizers.container>
                </div>

                <div>
                    <x-organizers.container size="3xl">
                        <div class="p-6 text-center border-2 border-dashed border-gray-500 rounded-xl">
                            <p class="text-sm text-gray-700">3XL container</p>
                        </div>
                    </x-organizers.container>
                </div>

                <div>
                    <x-organizers.container size="4xl">
                        <div class="p-6 text-center border-2 border-dashed border-gray-500 rounded-xl">
                            <p class="text-sm text-gray-700">4XL container</p>
                        </div>
                    </x-organizers.container>
                </div>

                <div>
                    <x-organizers.container size="5xl">
                        <div class="p-6 text-center border-2 border-dashed border-gray-500 rounded-xl">
                            <p class="text-sm text-gray-700">5XL container</p>
                        </div>
                    </x-organizers.container>
                </div>

                <div>
                    <x-organizers.container size="6xl">
                        <div class="p-6 text-center border-2 border-dashed border-gray-500 rounded-xl">
                            <p class="text-sm text-gray-700">6XL container</p>
                        </div>
                    </x-organizers.container>
                </div>

                <div>
                    <x-organizers.container size="7xl">
                        <div class="p-6 text-center border-2 border-dashed border-gray-500 rounded-xl">
                            <p class="text-sm text-gray-700">7XL container (default)</p>
                        </div>
                    </x-organizers.container>
                </div>

                <div>
                    <x-organizers.container size="8xl">
                        <div class="p-6 text-center border-2 border-dashed border-gray-500 rounded-xl">
                            <p class="text-sm text-gray-700">8XL container</p>
                        </div>
                    </x-organizers.container>
                </div>

                <div>
                    <x-organizers.container fluid>
                        <div class="p-6 text-center border-2 border-dashed border-gray-500 rounded-xl">
                            <p class="text-sm text-gray-700">Fluid container (full width with padding)</p>
                        </div>
                    </x-organizers.container>
                </div>
            </div>
        </div>

        <!-- Text Alignment -->
        <x-organizers.container size="6xl">
            <x-ui.heading :level="3" size="xl" class="font-medium text-gray-900 mb-6 mt-12">Text Alignment</x-ui.heading>
            <div class="space-y-6">
                <div>
                    <x-ui.heading :level="4" size="sm" class="font-medium text-gray-700 mb-2">Left</x-ui.heading>
                    
                    <x-organizers.container size="6xl" text-align="left" class="border-2 border-dashed border-gray-500 rounded-xl">
                        <div class="py-6">
                            <p class="text-sm text-gray-700">Container with left-aligned text</p>
                        </div>
                    </x-organizers.container>
                </div>

                <div>
                    <x-ui.heading :level="4" size="sm" class="font-medium text-gray-700 mb-2">Center</x-ui.heading>
                    
                    <x-organizers.container size="6xl" text-align="center" class="border-2 border-dashed border-gray-500 rounded-xl">
                        <div class="py-6">
                            <p class="text-sm text-gray-700">Container with center-aligned text</p>
                        </div>
                    </x-organizers.container>
                </div>

                <div>
                    <x-ui.heading :level="4" size="sm" class="font-medium text-gray-700 mb-2">Right</x-ui.heading>
                    
                    <x-organizers.container size="6xl" text-align="right" class="border-2 border-dashed border-gray-500 rounded-xl">
                        <div class="py-6">
                            <p class="text-sm text-gray-700">Container with right-aligned text</p>
                        </div>
                    </x-organizers.container>
                </div>

                <div>
                    <x-ui.heading :level="4" size="sm" class="font-medium text-gray-700 mb-2">Justify</x-ui.heading>
                    
                    <x-organizers.container size="6xl" text-align="justify" class="border-2 border-dashed border-gray-500 rounded-xl">
                        <div class="py-6">
                            <p class="text-sm text-gray-700">Container with justified text. This is a longer paragraph to demonstrate how justified text alignment works within the container component. The text will be spread evenly across the width of the container.</p>
                        </div>
                    </x-organizers.container>
                </div>
            </div>
        </x-organizers.container>

        <!-- Vertical Spacing -->
        <x-organizers.container size="6xl">
            <x-ui.heading :level="3" size="xl" class="font-medium text-gray-900 mb-6 mt-12">Vertical Spacing</x-ui.heading>
            <div class="space-y-6">
                <div>
                    <x-ui.heading :level="4" size="sm" class="font-medium text-gray-700 mb-2">No Vertical Spacing</x-ui.heading>
                    <x-organizers.container size="6xl" no-vertical-spacing class="border-2 border-dashed border-gray-500 rounded-xl">
                        <div class="border-2 border-dashed border-blue-400 rounded-xl p-4">
                            <p class="text-sm text-gray-700">First item</p>
                        </div>
                        <div class="border-2 border-dashed border-blue-400 rounded-xl p-4">
                            <p class="text-sm text-gray-700">Second item (no spacing)</p>
                        </div>
                        <div class="border-2 border-dashed border-blue-400 rounded-xl p-4">
                            <p class="text-sm text-gray-700">Third item</p>
                        </div>
                    </x-organizers.container>
                </div>

                <div>
                    <x-ui.heading :level="4" size="sm" class="font-medium text-gray-700 mb-2">Vertical Spacing 2</x-ui.heading>
                    <x-organizers.container size="6xl" :vertical-spacing="2" class="border-2 border-dashed border-gray-500 rounded-xl">
                        <div class="border-2 border-dashed border-blue-400 rounded-xl p-4">
                            <p class="text-sm text-gray-700">First item</p>
                        </div>
                        <div class="border-2 border-dashed border-blue-400 rounded-xl p-4">
                            <p class="text-sm text-gray-700">Second item (space-y-2)</p>
                        </div>
                        <div class="border-2 border-dashed border-blue-400 rounded-xl p-4">
                            <p class="text-sm text-gray-700">Third item</p>
                        </div>
                    </x-organizers.container>
                </div>

                <div>
                    <x-ui.heading :level="4" size="sm" class="font-medium text-gray-700 mb-2">Vertical Spacing 4</x-ui.heading>
                    <x-organizers.container size="6xl" :vertical-spacing="4" class="border-2 border-dashed border-gray-500 rounded-xl">
                        <div class="border-2 border-dashed border-blue-400 rounded-xl p-4">
                            <p class="text-sm text-gray-700">First item</p>
                        </div>
                        <div class="border-2 border-dashed border-blue-400 rounded-xl p-4">
                            <p class="text-sm text-gray-700">Second item (space-y-4)</p>
                        </div>
                        <div class="border-2 border-dashed border-blue-400 rounded-xl p-4">
                            <p class="text-sm text-gray-700">Third item</p>
                        </div>
                    </x-organizers.container>
                </div>

                <div>
                    <x-ui.heading :level="4" size="sm" class="font-medium text-gray-700 mb-2">Vertical Spacing 6 (Default)</x-ui.heading>
                    <x-organizers.container size="6xl" :vertical-spacing="6" class="border-2 border-dashed border-gray-500 rounded-xl">
                        <div class="border-2 border-dashed border-blue-400 rounded-xl p-4">
                            <p class="text-sm text-gray-700">First item</p>
                        </div>
                        <div class="border-2 border-dashed border-blue-400 rounded-xl p-4">
                            <p class="text-sm text-gray-700">Second item (space-y-6, default)</p>
                        </div>
                        <div class="border-2 border-dashed border-blue-400 rounded-xl p-4">
                            <p class="text-sm text-gray-700">Third item</p>
                        </div>
                    </x-organizers.container>
                </div>
            </div>
        </x-organizers.container>

        <!-- Flexbox Alignment -->
        <x-organizers.container size="6xl">
            <x-ui.heading :level="3" size="xl" class="font-medium text-gray-900 mb-6 mt-12">Flexbox Alignment</x-ui.heading>
            <p class="text-sm text-gray-600 mb-4">Note: Container justify/align props require adding <code class="bg-gray-100 px-1 py-0.5 rounded">flex</code> class manually.</p>
            <div class="space-y-6">
                <div>
                    <x-ui.heading :level="4" size="sm" class="font-medium text-gray-700 mb-2">Justify: Start</x-ui.heading>
                    <x-organizers.container size="6xl" justify="start" :vertical-spacing="0" class="border-2 border-dashed border-gray-500 rounded-xl">
                        <div class="border-2 border-dashed border-blue-400 rounded-xl p-4">
                            <p class="text-sm text-gray-700">Item 1</p>
                        </div>
                        <div class="border-2 border-dashed border-blue-400 rounded-xl p-4">
                            <p class="text-sm text-gray-700">Item 2</p>
                        </div>
                    </x-organizers.container>
                </div>

                <div>
                    <x-ui.heading :level="4" size="sm" class="font-medium text-gray-700 mb-2">Justify: Center</x-ui.heading>
                    <x-organizers.container size="6xl" justify="center" :vertical-spacing="0" class="border-2 border-dashed border-gray-500 rounded-xl">
                        <div class="border-2 border-dashed border-blue-400 rounded-xl p-4">
                            <p class="text-sm text-gray-700">Item 1</p>
                        </div>
                        <div class="border-2 border-dashed border-blue-400 rounded-xl p-4">
                            <p class="text-sm text-gray-700">Item 2</p>
                        </div>
                    </x-organizers.container>
                </div>

                <div>
                    <x-ui.heading :level="4" size="sm" class="font-medium text-gray-700 mb-2">Justify: End</x-ui.heading>
                    <x-organizers.container size="6xl" justify="end" :vertical-spacing="0" class="border-2 border-dashed border-gray-500 rounded-xl">
                        <div class="border-2 border-dashed border-blue-400 rounded-xl p-4">
                            <p class="text-sm text-gray-700">Item 1</p>
                        </div>
                        <div class="border-2 border-dashed border-blue-400 rounded-xl p-4">
                            <p class="text-sm text-gray-700">Item 2</p>
                        </div>
                    </x-organizers.container>
                </div>

                <div>
                    <x-ui.heading :level="4" size="sm" class="font-medium text-gray-700 mb-2">Justify: Between</x-ui.heading>
                    <x-organizers.container size="6xl" justify="between" :vertical-spacing="0" class="border-2 border-dashed border-gray-500 rounded-xl">
                        <div class="border-2 border-dashed border-blue-400 rounded-xl p-4">
                            <p class="text-sm text-gray-700">Item 1</p>
                        </div>
                        <div class="border-2 border-dashed border-blue-400 rounded-xl p-4">
                            <p class="text-sm text-gray-700">Item 2</p>
                        </div>
                    </x-organizers.container>
                </div>
            </div>
        </x-organizers.container>
    </x-organizers.section>

    <x-organizers.section>
        <x-organizers.container size="6xl" vertical-spacing="8">
            <x-ui.heading :level="2" size="3xl" class="text-gray-900 mb-8">Grid</x-ui.heading>

            <!-- Default 12-Column Grid -->
            <div class="space-y-6">
                <div class="space-y-3">
                    <x-ui.heading :level="3" size="xl" class="font-medium text-gray-900">Default 12-Column Grid</x-ui.heading>
                    <p class="text-sm text-gray-600">By default, the grid uses 12 columns. Each column can span 1-12 columns.</p>
                </div>
                
                <x-organizers.grid gap="4">
                    <x-organizers.grid-column size="12">
                        <div class="p-4 border-2 border-dashed border-blue-400 rounded-xl text-center text-sm text-gray-700">Full width (12 columns)</div>
                    </x-organizers.grid-column>
                    <x-organizers.grid-column size="6">
                        <div class="p-4 border-2 border-dashed border-blue-400 rounded-xl text-center text-sm text-gray-700">Half width (6 columns)</div>
                    </x-organizers.grid-column>
                    <x-organizers.grid-column size="6">
                        <div class="p-4 border-2 border-dashed border-blue-400 rounded-xl text-center text-sm text-gray-700">Half width (6 columns)</div>
                    </x-organizers.grid-column>
                    <x-organizers.grid-column size="4">
                        <div class="p-4 border-2 border-dashed border-blue-400 rounded-xl text-center text-sm text-gray-700">4 columns</div>
                    </x-organizers.grid-column>
                    <x-organizers.grid-column size="4">
                        <div class="p-4 border-2 border-dashed border-blue-400 rounded-xl text-center text-sm text-gray-700">4 columns</div>
                    </x-organizers.grid-column>
                    <x-organizers.grid-column size="4">
                        <div class="p-4 border-2 border-dashed border-blue-400 rounded-xl text-center text-sm text-gray-700">4 columns</div>
                    </x-organizers.grid-column>
                    <x-organizers.grid-column size="3">
                        <div class="p-4 border-2 border-dashed border-blue-400 rounded-xl text-center text-sm text-gray-700">3 columns</div>
                    </x-organizers.grid-column>
                    <x-organizers.grid-column size="3">
                        <div class="p-4 border-2 border-dashed border-blue-400 rounded-xl text-center text-sm text-gray-700">3 columns</div>
                    </x-organizers.grid-column>
                    <x-organizers.grid-column size="3">
                        <div class="p-4 border-2 border-dashed border-blue-400 rounded-xl text-center text-sm text-gray-700">3 columns</div>
                    </x-organizers.grid-column>
                    <x-organizers.grid-column size="3">
                        <div class="p-4 border-2 border-dashed border-blue-400 rounded-xl text-center text-sm text-gray-700">3 columns</div>
                    </x-organizers.grid-column>
                </x-organizers.grid>
            </div>

            <!-- Custom Column Counts -->
            <div class="space-y-6">
                <div class="space-y-3">
                    <x-ui.heading :level="3" size="xl" class="font-medium text-gray-900">Custom Column Counts</x-ui.heading>
                    <p class="text-sm text-gray-600">You can specify a custom number of columns. Child elements will automatically be sized relative to the grid.</p>
                </div>
                <div class="space-y-8">
                    <div>
                        <x-ui.heading :level="4" size="sm" class="font-medium text-gray-700 mb-2">6-Column Grid</x-ui.heading>
                        <x-organizers.grid cols="6" gap="4">
                            <x-organizers.grid-column size="2">
                                <div class="p-4 border-2 border-dashed border-green-400 rounded-xl text-center text-sm text-gray-700">2/6 columns</div>
                            </x-organizers.grid-column>
                            <x-organizers.grid-column size="2">
                                <div class="p-4 border-2 border-dashed border-green-400 rounded-xl text-center text-sm text-gray-700">2/6 columns</div>
                            </x-organizers.grid-column>
                            <x-organizers.grid-column size="2">
                                <div class="p-4 border-2 border-dashed border-green-400 rounded-xl text-center text-sm text-gray-700">2/6 columns</div>
                            </x-organizers.grid-column>
                        </x-organizers.grid>
                    </div>

                    <div>
                        <x-ui.heading :level="4" size="sm" class="font-medium text-gray-700 mb-2">4-Column Grid</x-ui.heading>
                        <x-organizers.grid cols="4" gap="4">
                            <x-organizers.grid-column size="1">
                                <div class="p-4 border-2 border-dashed border-purple-400 rounded-xl text-center text-sm text-gray-700">1/4 columns</div>
                            </x-organizers.grid-column>
                            <x-organizers.grid-column size="1">
                                <div class="p-4 border-2 border-dashed border-purple-400 rounded-xl text-center text-sm text-gray-700">1/4 columns</div>
                            </x-organizers.grid-column>
                            <x-organizers.grid-column size="1">
                                <div class="p-4 border-2 border-dashed border-purple-400 rounded-xl text-center text-sm text-gray-700">1/4 columns</div>
                            </x-organizers.grid-column>
                            <x-organizers.grid-column size="1">
                                <div class="p-4 border-2 border-dashed border-purple-400 rounded-xl text-center text-sm text-gray-700">1/4 columns</div>
                            </x-organizers.grid-column>
                        </x-organizers.grid>
                    </div>

                    <div>
                        <x-ui.heading :level="4" size="sm" class="font-medium text-gray-700 mb-2">3-Column Grid</x-ui.heading>
                        <x-organizers.grid cols="3" colsMd="" gap="4">
                            <x-organizers.grid-column size="1">
                                <div class="p-4 border-2 border-dashed border-yellow-400 rounded-xl text-center text-sm text-gray-700">1/3 columns</div>
                            </x-organizers.grid-column>
                            <x-organizers.grid-column size="1">
                                <div class="p-4 border-2 border-dashed border-yellow-400 rounded-xl text-center text-sm text-gray-700">1/3 columns</div>
                            </x-organizers.grid-column>
                            <x-organizers.grid-column size="1">
                                <div class="p-4 border-2 border-dashed border-yellow-400 rounded-xl text-center text-sm text-gray-700">1/3 columns</div>
                            </x-organizers.grid-column>
                        </x-organizers.grid>
                    </div>
                </div>
            </div>

            <!-- Responsive Column Counts -->
            <div class="space-y-6">
                <div class="space-y-3">
                    <x-ui.heading :level="3" size="xl" class="font-medium text-gray-900">Responsive Column Counts</x-ui.heading>
                    <p class="text-sm text-gray-600">Change the number of columns at different breakpoints.</p>
                </div>
                <x-organizers.grid cols="1" colsMd="3" colsLg="6" gap="4">
                    <x-organizers.grid-column size="1">
                        <div class="p-4 border-2 border-dashed border-indigo-400 rounded-xl text-center text-sm text-gray-700">1 column on mobile, 1/3 on md, 1/6 on lg</div>
                    </x-organizers.grid-column>
                    <x-organizers.grid-column size="1">
                        <div class="p-4 border-2 border-dashed border-indigo-400 rounded-xl text-center text-sm text-gray-700">1 column on mobile, 1/3 on md, 1/6 on lg</div>
                    </x-organizers.grid-column>
                    <x-organizers.grid-column size="1">
                        <div class="p-4 border-2 border-dashed border-indigo-400 rounded-xl text-center text-sm text-gray-700">1 column on mobile, 1/3 on md, 1/6 on lg</div>
                    </x-organizers.grid-column>
                    <x-organizers.grid-column size="1">
                        <div class="p-4 border-2 border-dashed border-indigo-400 rounded-xl text-center text-sm text-gray-700">1 column on mobile, 1/3 on md, 1/6 on lg</div>
                    </x-organizers.grid-column>
                    <x-organizers.grid-column size="1">
                        <div class="p-4 border-2 border-dashed border-indigo-400 rounded-xl text-center text-sm text-gray-700">1 column on mobile, 1/3 on md, 1/6 on lg</div>
                    </x-organizers.grid-column>
                    <x-organizers.grid-column size="1">
                        <div class="p-4 border-2 border-dashed border-indigo-400 rounded-xl text-center text-sm text-gray-700">1 column on mobile, 1/3 on md, 1/6 on lg</div>
                    </x-organizers.grid-column>
                </x-organizers.grid>
            </div>

            <!-- Gap Variations -->
            <div class="space-y-6">
                <div class="space-y-3">
                    <x-ui.heading :level="3" size="xl" class="font-medium text-gray-900">Gap Variations</x-ui.heading>
                    <p class="text-sm text-gray-600">Control the spacing between grid items.</p>
                </div>
                
                <div class="space-y-8">
                    <div>
                        <x-ui.heading :level="4" size="sm" class="font-medium text-gray-700 mb-2">Gap 2 (Small)</x-ui.heading>
                        <x-organizers.grid gap="2">
                            <x-organizers.grid-column size="4">
                                <div class="p-4 border-2 border-dashed border-pink-400 rounded-xl text-center text-sm text-gray-700">Column 1</div>
                            </x-organizers.grid-column>
                            <x-organizers.grid-column size="4">
                                <div class="p-4 border-2 border-dashed border-pink-400 rounded-xl text-center text-sm text-gray-700">Column 2</div>
                            </x-organizers.grid-column>
                            <x-organizers.grid-column size="4">
                                <div class="p-4 border-2 border-dashed border-pink-400 rounded-xl text-center text-sm text-gray-700">Column 3</div>
                            </x-organizers.grid-column>
                        </x-organizers.grid>
                    </div>

                    <div>
                        <x-ui.heading :level="4" size="sm" class="font-medium text-gray-700 mb-2">Gap 4 (Default)</x-ui.heading>
                        <x-organizers.grid gap="4">
                            <x-organizers.grid-column size="4">
                                <div class="p-4 border-2 border-dashed border-pink-400 rounded-xl text-center text-sm text-gray-700">Column 1</div>
                            </x-organizers.grid-column>
                            <x-organizers.grid-column size="4">
                                <div class="p-4 border-2 border-dashed border-pink-400 rounded-xl text-center text-sm text-gray-700">Column 2</div>
                            </x-organizers.grid-column>
                            <x-organizers.grid-column size="4">
                                <div class="p-4 border-2 border-dashed border-pink-400 rounded-xl text-center text-sm text-gray-700">Column 3</div>
                            </x-organizers.grid-column>
                        </x-organizers.grid>
                    </div>

                    <div>
                        <x-ui.heading :level="4" size="sm" class="font-medium text-gray-700 mb-2">Gap 8 (Large)</x-ui.heading>
                        <x-organizers.grid gap="8">
                            <x-organizers.grid-column size="4">
                                <div class="p-4 border-2 border-dashed border-pink-400 rounded-xl text-center text-sm text-gray-700">Column 1</div>
                            </x-organizers.grid-column>
                            <x-organizers.grid-column size="4">
                                <div class="p-4 border-2 border-dashed border-pink-400 rounded-xl text-center text-sm text-gray-700">Column 2</div>
                            </x-organizers.grid-column>
                            <x-organizers.grid-column size="4">
                                <div class="p-4 border-2 border-dashed border-pink-400 rounded-xl text-center text-sm text-gray-700">Column 3</div>
                            </x-organizers.grid-column>
                        </x-organizers.grid>
                    </div>
                </div>
            </div>

            <!-- GridColumn Size Examples -->
            <div class="space-y-6">
                <div class="space-y-3">
                    <x-ui.heading :level="3" size="xl" class="font-medium text-gray-900">GridColumn Size Examples</x-ui.heading>
                    <p class="text-sm text-gray-600">Control how many columns each grid item spans.</p>
                </div>
                <x-organizers.grid gap="4">
                    <x-organizers.grid-column size="12">
                        <div class="p-4 border-2 border-dashed border-teal-400 rounded-xl text-center text-sm text-gray-700">Full width (size="12")</div>
                    </x-organizers.grid-column>
                    <x-organizers.grid-column size="8">
                        <div class="p-4 border-2 border-dashed border-teal-400 rounded-xl text-center text-sm text-gray-700">8 columns (size="8")</div>
                    </x-organizers.grid-column>
                    <x-organizers.grid-column size="4">
                        <div class="p-4 border-2 border-dashed border-teal-400 rounded-xl text-center text-sm text-gray-700">4 columns (size="4")</div>
                    </x-organizers.grid-column>
                    <x-organizers.grid-column size="6">
                        <div class="p-4 border-2 border-dashed border-teal-400 rounded-xl text-center text-sm text-gray-700">6 columns (size="6")</div>
                    </x-organizers.grid-column>
                    <x-organizers.grid-column size="3">
                        <div class="p-4 border-2 border-dashed border-teal-400 rounded-xl text-center text-sm text-gray-700">3 columns (size="3")</div>
                    </x-organizers.grid-column>
                    <x-organizers.grid-column size="3">
                        <div class="p-4 border-2 border-dashed border-teal-400 rounded-xl text-center text-sm text-gray-700">3 columns (size="3")</div>
                    </x-organizers.grid-column>
                </x-organizers.grid>
            </div>

            <!-- GridColumn Start Examples (Offset) -->
            <div class="space-y-6">
                <div class="space-y-3">
                    <x-ui.heading :level="3" size="xl" class="font-medium text-gray-900">GridColumn Start Examples (Offset)</x-ui.heading>
                    <p class="text-sm text-gray-600">Use the start prop to offset columns or position them at specific grid lines.</p>
                </div>
                <x-organizers.grid gap="4">
                    <x-organizers.grid-column size="4" start="1">
                        <div class="p-4 border-2 border-dashed border-orange-400 rounded-xl text-center text-sm text-gray-700">Starts at column 1</div>
                    </x-organizers.grid-column>
                    <x-organizers.grid-column size="4" start="5">
                        <div class="p-4 border-2 border-dashed border-orange-400 rounded-xl text-center text-sm text-gray-700">Starts at column 5</div>
                    </x-organizers.grid-column>
                    <x-organizers.grid-column size="4" start="9">
                        <div class="p-4 border-2 border-dashed border-orange-400 rounded-xl text-center text-sm text-gray-700">Starts at column 9</div>
                    </x-organizers.grid-column>
                    <x-organizers.grid-column size="6" start="2">
                        <div class="p-4 border-2 border-dashed border-orange-400 rounded-xl text-center text-sm text-gray-700">6 columns starting at column 2</div>
                    </x-organizers.grid-column>
                    <x-organizers.grid-column size="3" start="9">
                        <div class="p-4 border-2 border-dashed border-orange-400 rounded-xl text-center text-sm text-gray-700">3 columns starting at column 9</div>
                    </x-organizers.grid-column>
                </x-organizers.grid>
            </div>

            <!-- Responsive GridColumn Sizes -->
            <div class="space-y-6">
                <div class="space-y-3">
                    <x-ui.heading :level="3" size="xl" class="font-medium text-gray-900">Responsive GridColumn Sizes</x-ui.heading>
                    <p class="text-sm text-gray-600">Change column spans at different breakpoints.</p>
                </div>
                <x-organizers.grid gap="4">
                    <x-organizers.grid-column size="12" sizeMd="6" sizeLg="4">
                        <div class="p-4 border-2 border-dashed border-cyan-400 rounded-xl text-center text-sm text-gray-700">Full on mobile, half on md, 1/3 on lg</div>
                    </x-organizers.grid-column>
                    <x-organizers.grid-column size="12" sizeMd="6" sizeLg="4">
                        <div class="p-4 border-2 border-dashed border-cyan-400 rounded-xl text-center text-sm text-gray-700">Full on mobile, half on md, 1/3 on lg</div>
                    </x-organizers.grid-column>
                    <x-organizers.grid-column size="12" sizeMd="12" sizeLg="4">
                        <div class="p-4 border-2 border-dashed border-cyan-400 rounded-xl text-center text-sm text-gray-700">Full on mobile and md, 1/3 on lg</div>
                    </x-organizers.grid-column>
                </x-organizers.grid>
            </div>

            <!-- Align Examples -->
            <div class="space-y-6">
                <div class="space-y-3">
                    <x-ui.heading :level="3" size="xl" class="font-medium text-gray-900">Align Examples</x-ui.heading>
                    <p class="text-sm text-gray-600">Control vertical alignment of grid items within their grid cells.</p>
                </div>
                <div class="space-y-8">
                    <div>
                        <x-ui.heading :level="4" size="sm" class="font-medium text-gray-700 mb-2">Align: Start (Default)</x-ui.heading>
                        <x-organizers.grid gap="4" align="start">
                            <x-organizers.grid-column size="4">
                                <div class="p-8 border-2 border-dashed border-purple-400 rounded-xl text-center text-sm text-gray-700">Tall Item</div>
                            </x-organizers.grid-column>
                            <x-organizers.grid-column size="4">
                                <div class="p-4 border-2 border-dashed border-purple-400 rounded-xl text-center text-sm text-gray-700">Short Item</div>
                            </x-organizers.grid-column>
                            <x-organizers.grid-column size="4">
                                <div class="p-6 border-2 border-dashed border-purple-400 rounded-xl text-center text-sm text-gray-700">Medium Item</div>
                            </x-organizers.grid-column>
                        </x-organizers.grid>
                    </div>

                    <div>
                        <x-ui.heading :level="4" size="sm" class="font-medium text-gray-700 mb-2">Align: Center</x-ui.heading>
                        <x-organizers.grid gap="4" align="center">
                            <x-organizers.grid-column size="4">
                                <div class="p-8 border-2 border-dashed border-purple-400 rounded-xl text-center text-sm text-gray-700">Tall Item</div>
                            </x-organizers.grid-column>
                            <x-organizers.grid-column size="4">
                                <div class="p-4 border-2 border-dashed border-purple-400 rounded-xl text-center text-sm text-gray-700">Short Item</div>
                            </x-organizers.grid-column>
                            <x-organizers.grid-column size="4">
                                <div class="p-6 border-2 border-dashed border-purple-400 rounded-xl text-center text-sm text-gray-700">Medium Item</div>
                            </x-organizers.grid-column>
                        </x-organizers.grid>
                    </div>

                    <div>
                        <x-ui.heading :level="4" size="sm" class="font-medium text-gray-700 mb-2">Align: End</x-ui.heading>
                        <x-organizers.grid gap="4" align="end">
                            <x-organizers.grid-column size="4">
                                <div class="p-8 border-2 border-dashed border-purple-400 rounded-xl text-center text-sm text-gray-700">Tall Item</div>
                            </x-organizers.grid-column>
                            <x-organizers.grid-column size="4">
                                <div class="p-4 border-2 border-dashed border-purple-400 rounded-xl text-center text-sm text-gray-700">Short Item</div>
                            </x-organizers.grid-column>
                            <x-organizers.grid-column size="4">
                                <div class="p-6 border-2 border-dashed border-purple-400 rounded-xl text-center text-sm text-gray-700">Medium Item</div>
                            </x-organizers.grid-column>
                        </x-organizers.grid>
                    </div>

                    <div>
                        <x-ui.heading :level="4" size="sm" class="font-medium text-gray-700 mb-2">Align: Stretch</x-ui.heading>
                        <x-organizers.grid gap="4" align="stretch">
                            <x-organizers.grid-column size="4">
                                <div class="p-8 border-2 border-dashed border-purple-400 rounded-xl text-center text-sm text-gray-700">Tall Item</div>
                            </x-organizers.grid-column>
                            <x-organizers.grid-column size="4">
                                <div class="p-4 border-2 border-dashed border-purple-400 rounded-xl text-center text-sm text-gray-700">Short Item</div>
                            </x-organizers.grid-column>
                            <x-organizers.grid-column size="4">
                                <div class="p-6 border-2 border-dashed border-purple-400 rounded-xl text-center text-sm text-gray-700">Medium Item</div>
                            </x-organizers.grid-column>
                        </x-organizers.grid>
                    </div>

                    <div>
                        <x-ui.heading :level="4" size="sm" class="font-medium text-gray-700 mb-2">Align: Baseline</x-ui.heading>
                        <x-organizers.grid gap="4" align="baseline">
                            <x-organizers.grid-column size="4">
                                <div class="p-8 border-2 border-dashed border-purple-400 rounded-xl text-center text-sm text-gray-700">Tall Item</div>
                            </x-organizers.grid-column>
                            <x-organizers.grid-column size="4">
                                <div class="p-4 border-2 border-dashed border-purple-400 rounded-xl text-center text-sm text-gray-700">Short Item</div>
                            </x-organizers.grid-column>
                            <x-organizers.grid-column size="4">
                                <div class="p-6 border-2 border-dashed border-purple-400 rounded-xl text-center text-sm text-gray-700">Medium Item</div>
                            </x-organizers.grid-column>
                        </x-organizers.grid>
                    </div>
                </div>
            </div>

            <!-- Order Examples -->
            <div class="space-y-6">
                <div class="space-y-3">
                    <x-ui.heading :level="3" size="xl" class="font-medium text-gray-900">Order Examples</x-ui.heading>
                    <p class="text-sm text-gray-600">Change the visual order of grid items without changing the HTML structure.</p>
                </div>

                <x-organizers.grid gap="4">
                    <x-organizers.grid-column size="4" order="3">
                        <div class="p-4 border-2 border-dashed border-violet-400 rounded-xl text-center text-sm text-gray-700">Item 1 (order="3")</div>
                    </x-organizers.grid-column>
                    <x-organizers.grid-column size="4" order="1">
                        <div class="p-4 border-2 border-dashed border-violet-400 rounded-xl text-center text-sm text-gray-700">Item 2 (order="1")</div>
                    </x-organizers.grid-column>
                    <x-organizers.grid-column size="4" order="2">
                        <div class="p-4 border-2 border-dashed border-violet-400 rounded-xl text-center text-sm text-gray-700">Item 3 (order="2")</div>
                    </x-organizers.grid-column>
                </x-organizers.grid>
            </div>
        </x-organizers.container>
    </x-organizers.section>
@endsection
