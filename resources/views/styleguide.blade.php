@extends('templates.app')

@section('content')
    <x-organizers.container size="8xl">
        <x-organizers.section size="2xl" theme-color="primary" class="rounded-xl">
            <x-organizers.container size="2xl" text-align="center">
                <x-ui.heading :level="1">Style guide</x-ui.heading>

                <p class="text-center text-gray-700">
                    Sleak is a modern, clean, and responsive theme for WordPress. It is built with Tailwind CSS and Alpine.js, and is designed to be easy to use and customize.
                </p>
            </x-organizers.container>
        </x-organizers.section>
    </x-organizers.container>

    <x-organizers.section>
        <x-organizers.container size="6xl">
            <x-ui.heading :level="2" size="3xl">Alert</x-ui.heading>

            <div class="space-y-4">
                <x-ui.alert type="success">
                    <x-ui.heading :level="5">Success</x-ui.heading>
                    <p>This is a success alert</p>
                </x-ui.alert>

                <x-ui.alert type="warning">
                    <x-ui.heading :level="5">Warning</x-ui.heading>
                    <p>This is a warning alert</p>
                </x-ui.alert>

                <x-ui.alert type="error">
                    <x-ui.heading :level="5">Error</x-ui.heading>
                    <p>This is an error alert</p>
                </x-ui.alert>

                <x-ui.alert type="info">
                    <x-ui.heading :level="5">Info</x-ui.heading>
                    <p>This is an info alert</p>
                </x-ui.alert>
            </div>
        </x-organizers.container>
    </x-organizers.section>

    <x-organizers.section>
        <x-organizers.container size="6xl">
            <x-ui.heading :level="2" size="3xl">Typography</x-ui.heading>

            <!-- Heading Levels -->
            <div class="space-y-6">
                <div class="space-y-3">
                    <x-ui.heading :level="3" size="xl">Heading Levels</x-ui.heading>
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
            <div class="space-y-6">
                <div class="space-y-3">
                    <x-ui.heading :level="3" size="xl">Heading Sizes</x-ui.heading>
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
            <div class="space-y-6">
                <div class="space-y-3">
                    <x-ui.heading :level="3" size="xl">Level and Size Combinations</x-ui.heading>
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
            <div class="space-y-6">
                <div class="space-y-3">
                    <x-ui.heading :level="3" size="xl">Paragraphs</x-ui.heading>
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

    <!-- Colors Section -->
    <x-organizers.section>
        <x-organizers.container size="6xl">
            <x-ui.heading :level="3" size="xl">Colors</x-ui.heading>
        
            <div class="space-y-4">
                <x-ui.heading :level="4" size="sm">Primary</x-ui.heading>
                <x-organizers.grid cols="5" cols-md="11" gap="2">
                    <div class="bg-primary-50 aspect-square rounded-lg flex items-center justify-center text-xs font-medium text-primary-950">50</div>
                    <div class="bg-primary-100 aspect-square rounded-lg flex items-center justify-center text-xs font-medium text-primary-950">100</div>
                    <div class="bg-primary-200 aspect-square rounded-lg flex items-center justify-center text-xs font-medium text-primary-950">200</div>
                    <div class="bg-primary-300 aspect-square rounded-lg flex items-center justify-center text-xs font-medium text-primary-950">300</div>
                    <div class="bg-primary-400 aspect-square rounded-lg flex items-center justify-center text-xs font-medium text-primary-950">400</div>
                    <div class="bg-primary-500 aspect-square rounded-lg flex items-center justify-center text-xs font-medium text-primary-50">500</div>
                    <div class="bg-primary-600 aspect-square rounded-lg flex items-center justify-center text-xs font-medium text-primary-50">600</div>
                    <div class="bg-primary-700 aspect-square rounded-lg flex items-center justify-center text-xs font-medium text-primary-50">700</div>
                    <div class="bg-primary-800 aspect-square rounded-lg flex items-center justify-center text-xs font-medium text-primary-50">800</div>
                    <div class="bg-primary-900 aspect-square rounded-lg flex items-center justify-center text-xs font-medium text-primary-50">900</div>
                    <div class="bg-primary-950 aspect-square rounded-lg flex items-center justify-center text-xs font-medium text-primary-50">950</div>
                </x-organizers.grid>
            </div>

            <div class="space-y-4">
                <x-ui.heading :level="4" size="sm">Secondary</x-ui.heading>
                <x-organizers.grid cols="5" cols-md="11" gap="2">
                    <div class="bg-secondary-50 aspect-square rounded-lg flex items-center justify-center text-xs font-medium text-secondary-950">50</div>
                    <div class="bg-secondary-100 aspect-square rounded-lg flex items-center justify-center text-xs font-medium text-secondary-950">100</div>
                    <div class="bg-secondary-200 aspect-square rounded-lg flex items-center justify-center text-xs font-medium text-secondary-950">200</div>
                    <div class="bg-secondary-300 aspect-square rounded-lg flex items-center justify-center text-xs font-medium text-secondary-950">300</div>
                    <div class="bg-secondary-400 aspect-square rounded-lg flex items-center justify-center text-xs font-medium text-secondary-950">400</div>
                    <div class="bg-secondary-500 aspect-square rounded-lg flex items-center justify-center text-xs font-medium text-secondary-50">500</div>
                    <div class="bg-secondary-600 aspect-square rounded-lg flex items-center justify-center text-xs font-medium text-secondary-50">600</div>
                    <div class="bg-secondary-700 aspect-square rounded-lg flex items-center justify-center text-xs font-medium text-secondary-50">700</div>
                    <div class="bg-secondary-800 aspect-square rounded-lg flex items-center justify-center text-xs font-medium text-secondary-50">800</div>
                    <div class="bg-secondary-900 aspect-square rounded-lg flex items-center justify-center text-xs font-medium text-secondary-50">900</div>
                    <div class="bg-secondary-950 aspect-square rounded-lg flex items-center justify-center text-xs font-medium text-secondary-50">950</div>
                </x-organizers.grid>
            </div>

            <x-ui.heading :level="4" size="sm">General colors</x-ui.heading>

            <div class="space-y-4">
                <x-ui.heading :level="4" size="sm">Green</x-ui.heading>
                <x-organizers.grid cols="5" cols-md="11" gap="2">
                    <div class="bg-green-50 aspect-square rounded-lg flex items-center justify-center text-xs font-bold text-green-950">50</div>
                    <div class="bg-green-100 aspect-square rounded-lg flex items-center justify-center text-xs font-bold text-green-950">100</div>
                    <div class="bg-green-200 aspect-square rounded-lg flex items-center justify-center text-xs font-bold text-green-950">200</div>
                    <div class="bg-green-300 aspect-square rounded-lg flex items-center justify-center text-xs font-bold text-green-950">300</div>
                    <div class="bg-green-400 aspect-square rounded-lg flex items-center justify-center text-xs font-bold text-green-950">400</div>
                    <div class="bg-green-500 aspect-square rounded-lg flex items-center justify-center text-xs font-bold text-green-50">500</div>
                    <div class="bg-green-600 aspect-square rounded-lg flex items-center justify-center text-xs font-bold text-green-50">600</div>
                    <div class="bg-green-700 aspect-square rounded-lg flex items-center justify-center text-xs font-bold text-green-50">700</div>
                    <div class="bg-green-800 aspect-square rounded-lg flex items-center justify-center text-xs font-bold text-green-50">800</div>
                    <div class="bg-green-900 aspect-square rounded-lg flex items-center justify-center text-xs font-bold text-green-50">900</div>
                    <div class="bg-green-950 aspect-square rounded-lg flex items-center justify-center text-xs font-bold text-green-50">950</div>
                </x-organizers.grid>
            </div>

            <div class="space-y-4">
                <x-ui.heading :level="4" size="sm">Orange</x-ui.heading>
                <x-organizers.grid cols="5" cols-md="11" gap="2">
                    <div class="bg-orange-50 aspect-square rounded-lg flex items-center justify-center text-xs font-bold text-orange-950">50</div>
                    <div class="bg-orange-100 aspect-square rounded-lg flex items-center justify-center text-xs font-bold text-orange-950">100</div>
                    <div class="bg-orange-200 aspect-square rounded-lg flex items-center justify-center text-xs font-bold text-orange-950">200</div>
                    <div class="bg-orange-300 aspect-square rounded-lg flex items-center justify-center text-xs font-bold text-orange-950">300</div>
                    <div class="bg-orange-400 aspect-square rounded-lg flex items-center justify-center text-xs font-bold text-orange-950">400</div>
                    <div class="bg-orange-500 aspect-square rounded-lg flex items-center justify-center text-xs font-bold text-orange-50">500</div>
                    <div class="bg-orange-600 aspect-square rounded-lg flex items-center justify-center text-xs font-bold text-orange-50">600</div>
                    <div class="bg-orange-700 aspect-square rounded-lg flex items-center justify-center text-xs font-bold text-orange-50">700</div>
                    <div class="bg-orange-800 aspect-square rounded-lg flex items-center justify-center text-xs font-bold text-orange-50">800</div>
                    <div class="bg-orange-900 aspect-square rounded-lg flex items-center justify-center text-xs font-bold text-orange-50">900</div>
                    <div class="bg-orange-950 aspect-square rounded-lg flex items-center justify-center text-xs font-bold text-orange-50">950</div>
                </x-organizers.grid>
            </div>

            <div class="space-y-4">
                <x-ui.heading :level="4" size="sm">Blue</x-ui.heading>
                <x-organizers.grid cols="5" cols-md="11" gap="2">
                    <div class="bg-blue-50 aspect-square rounded-lg flex items-center justify-center text-xs font-bold text-blue-950">50</div>
                    <div class="bg-blue-100 aspect-square rounded-lg flex items-center justify-center text-xs font-bold text-blue-950">100</div>
                    <div class="bg-blue-200 aspect-square rounded-lg flex items-center justify-center text-xs font-bold text-blue-950">200</div>
                    <div class="bg-blue-300 aspect-square rounded-lg flex items-center justify-center text-xs font-bold text-blue-950">300</div>
                    <div class="bg-blue-400 aspect-square rounded-lg flex items-center justify-center text-xs font-bold text-blue-950">400</div>
                    <div class="bg-blue-500 aspect-square rounded-lg flex items-center justify-center text-xs font-bold text-blue-50">500</div>
                    <div class="bg-blue-600 aspect-square rounded-lg flex items-center justify-center text-xs font-bold text-blue-50">600</div>
                    <div class="bg-blue-700 aspect-square rounded-lg flex items-center justify-center text-xs font-bold text-blue-50">700</div>
                    <div class="bg-blue-800 aspect-square rounded-lg flex items-center justify-center text-xs font-bold text-blue-50">800</div>
                    <div class="bg-blue-900 aspect-square rounded-lg flex items-center justify-center text-xs font-bold text-blue-50">900</div>
                    <div class="bg-blue-950 aspect-square rounded-lg flex items-center justify-center text-xs font-bold text-blue-50">950</div>
                </x-organizers.grid>
            </div>

            <div class="space-y-4">
                <x-ui.heading :level="4" size="sm">Red</x-ui.heading>
                <x-organizers.grid cols="5" cols-md="11" gap="2">
                    <div class="bg-red-50 aspect-square rounded-lg flex items-center justify-center text-xs font-bold text-red-950">50</div>
                    <div class="bg-red-100 aspect-square rounded-lg flex items-center justify-center text-xs font-bold text-red-950">100</div>
                    <div class="bg-red-200 aspect-square rounded-lg flex items-center justify-center text-xs font-bold text-red-950">200</div>
                    <div class="bg-red-300 aspect-square rounded-lg flex items-center justify-center text-xs font-bold text-red-950">300</div>
                    <div class="bg-red-400 aspect-square rounded-lg flex items-center justify-center text-xs font-bold text-red-950">400</div>
                    <div class="bg-red-500 aspect-square rounded-lg flex items-center justify-center text-xs font-bold text-red-50">500</div>
                    <div class="bg-red-600 aspect-square rounded-lg flex items-center justify-center text-xs font-bold text-red-50">600</div>
                    <div class="bg-red-700 aspect-square rounded-lg flex items-center justify-center text-xs font-bold text-red-50">700</div>
                    <div class="bg-red-800 aspect-square rounded-lg flex items-center justify-center text-xs font-bold text-red-50">800</div>
                    <div class="bg-red-900 aspect-square rounded-lg flex items-center justify-center text-xs font-bold text-red-50">900</div>
                    <div class="bg-red-950 aspect-square rounded-lg flex items-center justify-center text-xs font-bold text-red-50">950</div>
                </x-organizers.grid>
            </div>
        </x-organizers.container>
    </x-organizers.section>

    <x-organizers.section>
        <x-organizers.container size="6xl">
            <x-ui.heading :level="2" size="3xl">Buttons</x-ui.heading>
            
            <!-- Theme Colors -->
            <div class="space-y-4">
                <x-ui.heading :level="3" size="xl">Theme Colors</x-ui.heading>
                <x-organizers.grid cols="1" cols-md="2" cols-lg="3" gap="8">
                    <div class="space-y-2">
                        <x-ui.heading :level="4" size="sm">Primary</x-ui.heading>
                        <div class="flex gap-3">
                            <x-ui.button theme-color="primary" :link="['href' => 'https://www.google.com', 'target' => '_blank']">Primary</x-ui.button>
                            <x-ui.button theme-color="primary" theme-type="outline">Primary</x-ui.button>
                        </div>
                    </div>
                    <div class="space-y-2">
                        <x-ui.heading :level="4" size="sm">Secondary</x-ui.heading>
                        <div class="flex gap-3">
                            <x-ui.button theme-color="secondary">Secondary</x-ui.button>
                            <x-ui.button theme-color="secondary" theme-type="outline">Secondary</x-ui.button>
                        </div>
                    </div>
                    <div class="space-y-2">
                        <x-ui.heading :level="4" size="sm">Success</x-ui.heading>
                        <div class="flex gap-3">
                            <x-ui.button theme-color="success">Success</x-ui.button>
                            <x-ui.button theme-color="success" theme-type="outline">Success</x-ui.button>
                        </div>
                    </div>
                    <div class="space-y-2">
                        <x-ui.heading :level="4" size="sm">Danger</x-ui.heading>
                        <div class="flex gap-3">
                            <x-ui.button theme-color="danger">Danger</x-ui.button>
                            <x-ui.button theme-color="danger" theme-type="outline">Danger</x-ui.button>
                        </div>
                    </div>
                    <div class="space-y-2">
                        <x-ui.heading :level="4" size="sm">Warning</x-ui.heading>
                        <div class="flex gap-3">
                            <x-ui.button theme-color="warning">Warning</x-ui.button>
                            <x-ui.button theme-color="warning" theme-type="outline">Warning</x-ui.button>
                        </div>
                    </div>
                    <div class="space-y-2">
                        <x-ui.heading :level="4" size="sm">Default</x-ui.heading>
                        <div class="flex gap-3">
                            <x-ui.button>Default</x-ui.button>
                            <x-ui.button theme-type="outline">Default</x-ui.button>
                        </div>
                    </div>
                </x-organizers.grid>
            </div>

            <!-- Sizes -->
            <div class="space-y-4">
                <x-ui.heading :level="3" size="xl">Sizes</x-ui.heading>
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
            <div class="space-y-4">
                <x-ui.heading :level="3" size="xl">Pill Style</x-ui.heading>
                <div class="flex gap-3">
                    <x-ui.button theme-color="primary" pill>Pill Button</x-ui.button>
                    <x-ui.button theme-color="primary" theme-type="outline" pill>Pill Outline</x-ui.button>
                    <x-ui.button theme-color="success" pill>Success Pill</x-ui.button>
                    <x-ui.button theme-color="danger" theme-type="outline" pill>Danger Pill</x-ui.button>
                </div>
            </div>

            <!-- With Arrow -->
            <div class="space-y-4">
                <x-ui.heading :level="3" size="xl">With Arrow</x-ui.heading>
                <div class="flex gap-3">
                    <x-ui.button theme-color="primary" arrow>
                        Get Started
                    </x-ui.button>

                    <x-ui.button theme-color="primary" theme-type="outline" arrow>
                        Learn More
                    </x-ui.button>
                </div>
            </div>

            <!-- With Icon Slot -->
            <div class="space-y-4">
                <x-ui.heading :level="3" size="xl">With Icon Slot</x-ui.heading>
                <div class="flex gap-3">
                    <x-ui.button theme-color="primary">
                        <x-slot name="icon">
                            <x-heroicon-o-heart class="size-4" />
                        </x-slot>

                        <span>Like</span>
                    </x-ui.button>

                    <x-ui.button theme-color="primary" theme-type="outline">
                        <x-slot name="icon">
                            <x-heroicon-o-star class="size-4" />
                        </x-slot>

                        <span>Favorite</span>
                    </x-ui.button>

                    <x-ui.button theme-color="primary" class="gap-x-2" arrow>
                        <x-slot name="icon">
                            <x-ui.icon size="sm">
                                <x-heroicon-o-home/>
                            </x-ui.icon>
                        </x-slot>

                        <span>Like</span>
                    </x-ui.button>
                </div>
            </div>

            <!-- Link Buttons -->
            <div class="space-y-4">
                <x-ui.heading :level="3" size="xl">Link Buttons</x-ui.heading>
                <div class="flex gap-3">
                    <x-ui.button theme-color="primary" :link="['href' => 'https://example.com']">Link Button</x-ui.button>
                    <x-ui.button theme-color="primary" theme-type="outline" :link="['href' => 'https://example.com', 'target' => '_blank']">External Link</x-ui.button>
                </div>
            </div>

            <!-- Button Types -->
            <div class="space-y-4">
                <x-ui.heading :level="3" size="xl">Button Types</x-ui.heading>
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
            <x-ui.heading :level="2" size="3xl">Links</x-ui.heading>

            <div class="space-y-4">
                <x-ui.heading :level="3" size="xl">Basic Usage</x-ui.heading>
                <div class="flex flex-wrap items-center gap-4">
                    <x-ui.link :link="['href' => '#']">Default Link</x-ui.link>
                    <x-ui.link :link="['href' => '#', 'target' => '_blank']">Opens in New Tab</x-ui.link>
                    <x-ui.link :link="['href' => '#']">Primary Link</x-ui.link>
                    <x-ui.link :link="['href' => '#']">Secondary Link</x-ui.link>
                    <x-ui.link :link="['href' => '#']">Success Link</x-ui.link>
                </div>
            </div>

            <div class="space-y-4">
                <x-ui.heading :level="3" size="xl">Theme Colors</x-ui.heading>
                <div class="flex flex-wrap items-center gap-4">
                    <x-ui.link theme-color="primary" :link="['href' => '#']">Primary Link</x-ui.link>
                    <x-ui.link theme-color="secondary" :link="['href' => 'https://www.google.com', 'target' => '_blank']">Secondary Link</x-ui.link>
                    <x-ui.link theme-color="success" :link="['href' => '#']">Success Link</x-ui.link>
                    <x-ui.link theme-color="warning" :link="['href' => '#']">Warning Link</x-ui.link>
                    <x-ui.link theme-color="danger" :link="['href' => '#']">Danger Link</x-ui.link>
                </div>
            </div>

            <!-- With Arrow -->
            <div class="space-y-4">
                <x-ui.heading :level="3" size="xl">With Arrow</x-ui.heading>
                <div class="flex gap-3">
                    <x-ui.link :link="['href' => 'javascript:void(0)']" arrow="right">Learn More</x-ui.link>
                    <x-ui.link :link="['href' => 'https://www.google.com']" arrow="left">Go Back</x-ui.link>
                </div>
            </div>

            <div class="space-y-4">
                <x-ui.heading :level="3" size="xl">Sizes</x-ui.heading>
                <div class="space-y-2">
                    <div class="flex items-center gap-4">
                        <span class="text-sm font-medium text-gray-700 w-16">XS:</span>
                        <x-ui.link size="xs" :link="['href' => '#']">Extra Small Link</x-ui.link>
                    </div>
                    <div class="flex items-center gap-4">
                        <span class="text-sm font-medium text-gray-700 w-16">SM:</span>
                        <x-ui.link size="sm" :link="['href' => '#']">Small Link</x-ui.link>
                    </div>
                    <div class="flex items-center gap-4">
                        <span class="text-sm font-medium text-gray-700 w-16">MD:</span>
                        <x-ui.link :link="['href' => '#']">Medium Link (Default)</x-ui.link>
                    </div>
                    <div class="flex items-center gap-4">
                        <span class="text-sm font-medium text-gray-700 w-16">LG:</span>
                        <x-ui.link size="lg" :link="['href' => '#']">Large Link</x-ui.link>
                    </div>
                    <div class="flex items-center gap-4">
                        <span class="text-sm font-medium text-gray-700 w-16">XL:</span>
                        <x-ui.link size="xl" :link="['href' => '#']">Extra Large Link</x-ui.link>
                    </div>
                </div>
            </div>
        </x-organizers.container>
    </x-organizers.section>

    <x-organizers.section>
        <x-organizers.container size="6xl" vertical-spacing="8">
            <x-ui.heading :level="2" size="3xl">Icons</x-ui.heading>

            <!-- Boxed Icons -->
            <div class="space-y-6">
                <div class="space-y-3">
                    <x-ui.heading :level="3" size="xl">Boxed Icons</x-ui.heading>
                    <p class="text-sm text-gray-600">Boxed icons with different sizes and theme colors.</p>
                </div>

                <div class="space-y-4">
                    <div class="flex items-center gap-4">
                        <span class="text-sm font-medium text-gray-700 w-16">XS:</span>
                        <div class="flex items-center gap-4">
                            <x-ui.icon size="xs" type="boxed">
                                <x-heroicon-o-home/>
                            </x-ui.icon>
                            <x-ui.icon size="xs" type="boxed" theme="primary">
                                <x-heroicon-o-home/>
                            </x-ui.icon>
                            <x-ui.icon size="xs" type="boxed" theme="secondary">
                                <x-heroicon-o-home/>
                            </x-ui.icon>
                            <x-ui.icon size="xs" type="boxed" theme="success">
                                <x-heroicon-o-home/>
                            </x-ui.icon>
                            <x-ui.icon size="xs" type="boxed" theme="warning">
                                <x-heroicon-o-home/>
                            </x-ui.icon>
                            <x-ui.icon size="xs" type="boxed" theme="danger">
                                <x-heroicon-o-home/>
                            </x-ui.icon>
                        </div>
                    </div>
                    <div class="flex items-center gap-4">
                        <span class="text-sm font-medium text-gray-700 w-16">SM:</span>
                        <div class="flex items-center gap-4">
                            <x-ui.icon size="sm" type="boxed">
                                <x-heroicon-o-home/>
                            </x-ui.icon>
                            <x-ui.icon size="sm" type="boxed" theme="primary">
                                <x-heroicon-o-home/>
                            </x-ui.icon>
                            <x-ui.icon size="sm" type="boxed" theme="secondary">
                                <x-heroicon-o-home/>
                            </x-ui.icon>
                            <x-ui.icon size="sm" type="boxed" theme="success">
                                <x-heroicon-o-home/>
                            </x-ui.icon>
                            <x-ui.icon size="sm" type="boxed" theme="warning">
                                <x-heroicon-o-home/>
                            </x-ui.icon>
                            <x-ui.icon size="sm" type="boxed" theme="danger">
                                <x-heroicon-o-home/>
                            </x-ui.icon>
                        </div> 
                    </div>
                    <div class="flex items-center gap-4">
                        <span class="text-sm font-medium text-gray-700 w-16">MD:</span>
                        <div class="flex items-center gap-4">
                            <x-ui.icon size="md" type="boxed">
                                <x-heroicon-o-home/>
                            </x-ui.icon>
                            <x-ui.icon size="md" type="boxed" theme="primary">
                                <x-heroicon-o-home/>
                            </x-ui.icon>
                            <x-ui.icon size="md" type="boxed" theme="secondary">
                                <x-heroicon-o-home/>
                            </x-ui.icon>
                            <x-ui.icon size="md" type="boxed" theme="success">
                                <x-heroicon-o-home/>
                            </x-ui.icon>
                            <x-ui.icon size="md" type="boxed" theme="warning">
                                <x-heroicon-o-home/>
                            </x-ui.icon>
                            <x-ui.icon size="md" type="boxed" theme="danger">
                                <x-heroicon-o-home/>
                            </x-ui.icon>
                        </div>
                    </div>
                    <div class="flex items-center gap-4">
                        <span class="text-sm font-medium text-gray-700 w-16">LG:</span>
                        <div class="flex items-center gap-4">
                            <x-ui.icon size="lg" type="boxed">
                                <x-heroicon-o-home/>
                            </x-ui.icon>
                            <x-ui.icon size="lg" type="boxed" theme="primary">
                                <x-heroicon-o-home/>
                            </x-ui.icon>
                            <x-ui.icon size="lg" type="boxed" theme="secondary">
                                <x-heroicon-o-home/>
                            </x-ui.icon>
                            <x-ui.icon size="lg" type="boxed" theme="success">
                                <x-heroicon-o-home/>
                            </x-ui.icon>
                            <x-ui.icon size="lg" type="boxed" theme="warning">
                                <x-heroicon-o-home/>
                            </x-ui.icon>
                            <x-ui.icon size="lg" type="boxed" theme="danger">
                                <x-heroicon-o-home/>
                            </x-ui.icon>
                        </div>
                    </div>
                    <div class="flex items-center gap-4">
                        <span class="text-sm font-medium text-gray-700 w-16">XL:</span>
                        <div class="flex items-center gap-4">
                            <x-ui.icon size="xl" type="boxed">
                                <x-heroicon-o-home/>
                            </x-ui.icon>
                            <x-ui.icon size="xl" type="boxed" theme="primary">
                                <x-heroicon-o-home/>
                            </x-ui.icon>
                            <x-ui.icon size="xl" type="boxed" theme="secondary">
                                <x-heroicon-o-home/>
                            </x-ui.icon>
                            <x-ui.icon size="xl" type="boxed" theme="success">
                                <x-heroicon-o-home/>
                            </x-ui.icon>
                            <x-ui.icon size="xl" type="boxed" theme="warning">
                                <x-heroicon-o-home/>
                            </x-ui.icon>
                            <x-ui.icon size="xl" type="boxed" theme="danger">
                                <x-heroicon-o-home/>
                            </x-ui.icon>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Boxed Icons - Pill Style -->
            <div class="space-y-6">
                <div class="space-y-3">
                    <x-ui.heading :level="3" size="xl">Boxed Icons - Pill Style</x-ui.heading>
                    <p class="text-sm text-gray-600">Boxed icons with pill (rounded-full) styling.</p>
                </div>

                <div class="flex flex-wrap gap-3">
                    <x-ui.icon size="md" type="boxed" pill>
                        <x-heroicon-o-home/>
                    </x-ui.icon>
                    <x-ui.icon size="md" type="boxed" theme="primary" pill>
                        <x-heroicon-o-home/>
                    </x-ui.icon>
                    <x-ui.icon size="md" type="boxed" theme="secondary" pill>
                        <x-heroicon-o-square-3-stack-3d/>
                    </x-ui.icon>
                    <x-ui.icon size="md" type="boxed" theme="success" pill>
                        <x-heroicon-o-credit-card/>
                    </x-ui.icon>
                    <x-ui.icon size="md" type="boxed" theme="warning" pill>
                        <x-heroicon-o-exclamation-triangle/>
                    </x-ui.icon>
                    <x-ui.icon size="md" type="boxed" theme="danger" pill>
                        <x-heroicon-o-trash/>
                    </x-ui.icon>
                </div>
            </div>

            <!-- Regular Icons - Sizes -->
            <div class="space-y-6">
                <div class="space-y-3">
                    <x-ui.heading :level="3" size="xl">Regular Icons - Sizes</x-ui.heading>
                    <p class="text-sm text-gray-600">Regular icons without boxed styling in different sizes.</p>
                </div>

                <div class="space-y-4">
                    <div class="flex items-center gap-4">
                        <span class="text-sm font-medium text-gray-700 w-16">XS:</span>
                        <x-ui.icon size="xs">
                            <x-heroicon-o-home/>
                        </x-ui.icon>
                    </div>
                    <div class="flex items-center gap-4">
                        <span class="text-sm font-medium text-gray-700 w-16">SM:</span>
                        <x-ui.icon size="sm">
                            <x-heroicon-o-home/>
                        </x-ui.icon>
                    </div>
                    <div class="flex items-center gap-4">
                        <span class="text-sm font-medium text-gray-700 w-16">MD:</span>
                        <x-ui.icon size="md">
                            <x-heroicon-o-home/>
                        </x-ui.icon>
                    </div>
                    <div class="flex items-center gap-4">
                        <span class="text-sm font-medium text-gray-700 w-16">LG:</span>
                        <x-ui.icon size="lg">
                            <x-heroicon-o-home/>
                        </x-ui.icon>
                    </div>
                    <div class="flex items-center gap-4">
                        <span class="text-sm font-medium text-gray-700 w-16">XL:</span>
                        <x-ui.icon size="xl">
                            <x-heroicon-o-home/>
                        </x-ui.icon>
                    </div>
                </div>
            </div>

            <!-- Regular Icons with Badges -->
            <div class="space-y-6">
                <div class="space-y-3">
                    <x-ui.heading :level="3" size="xl">Regular Icons with Badges</x-ui.heading>
                    <p class="text-sm text-gray-600">Regular icons in large size with badge overlays positioned at the top right.</p>
                </div>

                <div class="flex flex-wrap items-center gap-4">
                    <x-ui.icon size="lg">
                        <x-heroicon-o-envelope/>

                        <x-slot name="badge">
                            <x-ui.badge size="sm" theme-color="danger" pill equilateral>3</x-ui.badge>
                        </x-slot>
                    </x-ui.icon>
                    <x-ui.icon size="lg">
                        <x-heroicon-o-heart/>

                        <x-slot name="badge">
                            <x-ui.badge size="sm" theme-color="primary" pill equilateral>12</x-ui.badge>
                        </x-slot>
                    </x-ui.icon>
                    <x-ui.icon size="lg">
                        <x-heroicon-o-shopping-bag/>

                        <x-slot name="badge">
                            <x-ui.badge size="sm" theme-color="success" pill equilateral>5</x-ui.badge>
                        </x-slot>
                    </x-ui.icon>
                    <x-ui.icon size="lg">
                        <x-heroicon-o-user/>

                        <x-slot name="badge">
                            <x-ui.badge size="sm" theme-color="success" pill equilateral>10</x-ui.badge>
                        </x-slot>
                    </x-ui.icon>
                    <x-ui.icon size="lg">
                        <x-heroicon-o-exclamation-triangle/>

                        <x-slot name="badge">
                            <x-ui.badge size="sm" theme-color="warning" pill equilateral>!</x-ui.badge>
                        </x-slot>
                    </x-ui.icon>
                    <x-ui.icon size="lg">
                        <x-heroicon-o-star/>

                        <x-slot name="badge">
                            <x-ui.badge size="sm" theme-color="secondary" pill equilateral>!</x-ui.badge>
                        </x-slot>
                    </x-ui.icon>
                </div>
            </div>

            <!-- Icons as Buttons and Links -->
            <div class="space-y-6">
                <div class="space-y-3">
                    <x-ui.heading :level="3" size="xl">Icons as Buttons and Links</x-ui.heading>
                    <p class="text-sm text-gray-600">Icons with element="button" or link prop automatically get cursor pointer, hover zoom effect, and focus ring for keyboard accessibility.</p>
                </div>

                <!-- Regular Icons as Buttons -->
                <div class="space-y-4">
                    <div class="space-y-2">
                        <x-ui.heading :level="4" size="lg">Regular Icons as Buttons</x-ui.heading>
                        <div class="flex flex-wrap items-center gap-4">
                            <x-ui.icon size="lg" element="button">
                                <x-heroicon-o-heart/>
                            </x-ui.icon>
                            <x-ui.icon size="lg" element="button">
                                <x-heroicon-o-heart/>
                            </x-ui.icon>
                            <x-ui.icon size="lg" element="button">
                                <x-heroicon-o-star/>
                            </x-ui.icon>
                            <x-ui.icon size="lg" element="button">
                                <x-heroicon-o-trash/>
                            </x-ui.icon>
                            <x-ui.icon size="lg" element="button">
                                <x-heroicon-o-x-mark/>
                            </x-ui.icon>
                        </div>
                    </div>
                </div>

                <!-- Boxed Icons as Buttons -->
                <div class="space-y-4">
                    <div class="space-y-2">
                        <x-ui.heading :level="4" size="lg">Boxed Icons as Buttons</x-ui.heading>
                        <div class="flex flex-wrap items-center gap-4">
                            <x-ui.icon size="lg" element="button" type="boxed" theme="primary">
                                <x-heroicon-o-heart/>
                            </x-ui.icon>
                            <x-ui.icon size="lg" element="button" type="boxed" theme="secondary">
                                <x-heroicon-o-heart/>
                            </x-ui.icon>
                            <x-ui.icon size="lg" element="button" type="boxed" theme="success">
                                <x-heroicon-o-star/>
                            </x-ui.icon>
                            <x-ui.icon size="lg" element="button" type="boxed" theme="danger">
                                <x-heroicon-o-trash/>
                            </x-ui.icon>
                        </div>
                    </div>
                </div>

                <!-- Regular Icons as Links -->
                <div class="space-y-4">
                    <div class="space-y-2">
                        <x-ui.heading :level="4" size="lg">Regular Icons as Links</x-ui.heading>
                        <div class="flex flex-wrap items-center gap-4">
                            <x-ui.icon size="lg" :link="['href' => 'https://example.com']">
                                <x-heroicon-o-home/>
                            </x-ui.icon>
                            <x-ui.icon size="lg" :link="['href' => 'https://example.com']">
                                <x-heroicon-o-home/>
                            </x-ui.icon>
                            <x-ui.icon size="lg" :link="['href' => 'https://example.com', 'target' => '_blank']">
                                <x-heroicon-o-home/>
                            </x-ui.icon>
                            <x-ui.icon size="lg" :link="['href' => 'https://example.com']">
                                <x-heroicon-o-home/>
                            </x-ui.icon>
                        </div>
                    </div>
                </div>

                <!-- Boxed Icons as Links -->
                <div class="space-y-4">
                    <div class="space-y-2">
                        <x-ui.heading :level="4" size="lg">Boxed Icons as Links</x-ui.heading>
                        <div class="flex flex-wrap items-center gap-4">
                            <x-ui.icon size="lg" type="boxed" theme="primary" :link="['href' => 'https://example.com']">
                                <x-heroicon-o-home/>
                            </x-ui.icon>
                            <x-ui.icon size="lg" type="boxed" theme="secondary" :link="['href' => 'https://example.com']">
                                <x-heroicon-o-home/>
                            </x-ui.icon>
                            <x-ui.icon size="lg" type="boxed" theme="success" :link="['href' => 'https://example.com', 'target' => '_blank']">
                                <x-heroicon-o-home/>
                            </x-ui.icon>
                            <x-ui.icon size="lg" type="boxed" theme="warning" :link="['href' => 'https://example.com']">
                                <x-heroicon-o-home/>
                            </x-ui.icon>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Heroicons Examples -->
            <div class="space-y-4">
                <div class="space-y-3">
                    <x-ui.heading :level="3" size="xl">Heroicons Examples</x-ui.heading>
                    <p class="text-sm text-gray-600">Examples of using heroicons with the icon component. Heroicons can be used alongside local SVG icons.</p>
                </div>

                <div class="flex flex-wrap gap-3">
                    <x-ui.icon title="magnifying-glass">
                        <x-heroicon-o-magnifying-glass class="w-full h-full" />
                    </x-ui.icon>
                    <x-ui.icon title="bell">
                        <x-heroicon-o-bell class="w-full h-full" />
                    </x-ui.icon>
                    <x-ui.icon title="user-circle">
                        <x-heroicon-o-user-circle class="w-full h-full" />
                    </x-ui.icon>
                    <x-ui.icon title="heart">
                        <x-heroicon-o-heart class="w-full h-full" />
                    </x-ui.icon>
                    <x-ui.icon title="star">
                        <x-heroicon-o-star class="w-full h-full" />
                    </x-ui.icon>
                    <x-ui.icon title="home">
                        <x-heroicon-o-home class="w-full h-full" />
                    </x-ui.icon>
                    <x-ui.icon title="envelope">
                        <x-heroicon-o-envelope class="w-full h-full" />
                    </x-ui.icon>
                    <x-ui.icon title="shopping-cart">
                        <x-heroicon-o-shopping-cart class="w-full h-full" />
                    </x-ui.icon>
                    <x-ui.icon title="trash">
                        <x-heroicon-o-trash class="w-full h-full" />
                    </x-ui.icon>
                    <x-ui.icon title="cog-6-tooth">
                        <x-heroicon-o-cog-6-tooth class="w-full h-full" />
                    </x-ui.icon>
                </div>

                <div class="space-y-4 mt-8">
                    <x-ui.heading :level="4" size="lg">Heroicons with Boxed Styling</x-ui.heading>
                    <div class="flex flex-wrap gap-3">
                        <x-ui.icon size="md" type="boxed" theme="primary" title="magnifying-glass">
                            <x-heroicon-o-magnifying-glass class="w-full h-full" />
                        </x-ui.icon>
                        <x-ui.icon size="md" type="boxed" theme="secondary" title="bell">
                            <x-heroicon-o-bell class="w-full h-full" />
                        </x-ui.icon>
                        <x-ui.icon size="md" type="boxed" theme="success" title="check-circle">
                            <x-heroicon-o-check-circle class="w-full h-full" />
                        </x-ui.icon>
                        <x-ui.icon size="md" type="boxed" theme="warning" title="exclamation-triangle">
                            <x-heroicon-o-exclamation-triangle class="w-full h-full" />
                        </x-ui.icon>
                        <x-ui.icon size="md" type="boxed" theme="danger" title="x-circle">
                            <x-heroicon-o-x-circle class="w-full h-full" />
                        </x-ui.icon>
                    </div>
                </div>
            </div>
        </x-organizers.container>
    </x-organizers.section>

    <x-organizers.section>
        <x-organizers.container size="6xl">
            <x-ui.heading :level="2" size="3xl">Badge</x-ui.heading>

            <!-- Theme Colors -->
            <div class="space-y-6">
                <div class="space-y-3">
                    <x-ui.heading :level="3" size="xl">Theme Colors</x-ui.heading>
                    <p class="text-sm text-gray-600">Badges with different theme colors using light backgrounds with black text and darker borders.</p>
                </div>

                <x-ui.heading :level="4" size="sm">Solid Theme Colors</x-ui.heading>
                <div class="flex flex-wrap items-center gap-4">
                    <x-ui.badge theme-color="primary">Primary</x-ui.badge>
                    <x-ui.badge theme-color="secondary">Secondary</x-ui.badge>
                    <x-ui.badge theme-color="success">Success</x-ui.badge>
                    <x-ui.badge theme-color="warning">Warning</x-ui.badge>
                    <x-ui.badge theme-color="danger">Danger</x-ui.badge>
                    <x-ui.badge>Default</x-ui.badge>
                </div>

                <x-ui.heading :level="4" size="sm">Light Theme Colors</x-ui.heading>
                <div class="flex flex-wrap items-center gap-4">
                    <x-ui.badge theme-color="primary" theme-type="light">Primary</x-ui.badge>
                    <x-ui.badge theme-color="secondary" theme-type="light">Secondary</x-ui.badge>
                    <x-ui.badge theme-color="success" theme-type="light">Success</x-ui.badge>
                    <x-ui.badge theme-color="warning" theme-type="light">Warning</x-ui.badge>
                    <x-ui.badge theme-color="danger" theme-type="light">Danger</x-ui.badge>
                    <x-ui.badge theme-type="light">Default</x-ui.badge>
                </div>
            </div>

            <!-- Sizes -->
            <div class="space-y-6">
                <div class="space-y-3">
                    <x-ui.heading :level="3" size="xl">Sizes</x-ui.heading>
                    <p class="text-sm text-gray-600">Badges in different sizes.</p>
                </div>

                <div class="space-y-4">
                    <div class="flex items-center gap-4">
                        <span class="text-sm font-medium text-gray-700 w-16">XS:</span>
                        <x-ui.badge size="xs" theme-color="primary">Extra Small</x-ui.badge>
                    </div>
                    <div class="flex items-center gap-4">
                        <span class="text-sm font-medium text-gray-700 w-16">SM:</span>
                        <x-ui.badge size="sm" theme-color="primary">Small</x-ui.badge>
                    </div>
                    <div class="flex items-center gap-4">
                        <span class="text-sm font-medium text-gray-700 w-16">MD:</span>
                        <x-ui.badge size="md" theme-color="primary">Medium (Default)</x-ui.badge>
                    </div>
                    <div class="flex items-center gap-4">
                        <span class="text-sm font-medium text-gray-700 w-16">LG:</span>
                        <x-ui.badge size="lg" theme-color="primary">Large</x-ui.badge>
                    </div>
                    <div class="flex items-center gap-4">
                        <span class="text-sm font-medium text-gray-700 w-16">XL:</span>
                        <x-ui.badge size="xl" theme-color="primary">Extra Large</x-ui.badge>
                    </div>
                </div>
            </div>

            <!-- Pill Style -->
            <div class="space-y-6">
                <div class="space-y-3">
                    <x-ui.heading :level="3" size="xl">Pill Style</x-ui.heading>
                    <p class="text-sm text-gray-600">Badges with pill (rounded-full) styling.</p>
                </div>

                <div class="flex flex-wrap items-center gap-4">
                    <x-ui.badge theme-color="primary" pill>Pill Badge</x-ui.badge>
                    <x-ui.badge theme-color="secondary" pill>Secondary Pill</x-ui.badge>
                    <x-ui.badge theme-color="success" pill>Success Pill</x-ui.badge>
                    <x-ui.badge theme-color="warning" pill>Warning Pill</x-ui.badge>
                    <x-ui.badge theme-color="danger" pill>Danger Pill</x-ui.badge>
                </div>
            </div>

            <!-- Equilateral -->
            <div class="space-y-6">
                <div class="space-y-3">
                    <x-ui.heading :level="3" size="xl">Equilateral Badges</x-ui.heading>
                    <p class="text-sm text-gray-600">Badges with equilateral prop set to true have the same width and height, useful for notification counts or status indicators.</p>
                </div>

                <div class="flex flex-wrap items-center gap-4">
                    <x-ui.badge size="xs" theme-color="primary" pill equilateral>3</x-ui.badge>
                    <x-ui.badge size="sm" theme-color="danger" pill equilateral>12</x-ui.badge>
                    <x-ui.badge size="md" theme-color="success" pill equilateral>5</x-ui.badge>
                    <x-ui.badge size="lg" theme-color="warning" pill equilateral>!</x-ui.badge>
                    <x-ui.badge size="xl" theme-color="secondary" pill equilateral>99</x-ui.badge>
                </div>
            </div>
        </x-organizers.container>
    </x-organizers.section>

    <x-organizers.section>
        <x-organizers.container size="6xl">
            <x-ui.heading :level="2" size="3xl">Form</x-ui.heading>

            <!-- Label -->
            <div class="space-y-4">
                <x-ui.heading :level="3" size="xl">Label</x-ui.heading>
                <div class="space-y-4">
                    <div>
                        <x-forms.label for="input-basic">Basic Label</x-forms.label>
                    </div>
                    <div>
                        <x-forms.label for="input-required">Required Label (default)</x-forms.label>
                    </div>
                    <div>
                        <x-forms.label for="input-optional" optional>Optional Label</x-forms.label>
                    </div>
                </div>
            </div>

            <!-- Input Sizes -->
            <div class="space-y-4">
                <x-ui.heading :level="3" size="xl">Input Sizes</x-ui.heading>
                <div class="space-y-4">
                    <div class="flex items-center gap-4">
                        <span class="text-sm font-medium text-gray-700 w-16">XS:</span>
                        <div class="flex-1 max-w-md">
                            <x-forms.input size="xs" placeholder="Extra small input" />
                        </div>
                    </div>
                    <div class="flex items-center gap-4">
                        <span class="text-sm font-medium text-gray-700 w-16">SM:</span>
                        <div class="flex-1 max-w-md">
                            <x-forms.input size="sm" placeholder="Small input" />
                        </div>
                    </div>
                    <div class="flex items-center gap-4">
                        <span class="text-sm font-medium text-gray-700 w-16">MD:</span>
                        <div class="flex-1 max-w-md">
                            <x-forms.input placeholder="Medium input (default)" />
                        </div>
                    </div>
                    <div class="flex items-center gap-4">
                        <span class="text-sm font-medium text-gray-700 w-16">LG:</span>
                        <div class="flex-1 max-w-md">
                            <x-forms.input size="lg" placeholder="Large input" />
                        </div>
                    </div>
                    <div class="flex items-center gap-4">
                        <span class="text-sm font-medium text-gray-700 w-16">XL:</span>
                        <div class="flex-1 max-w-md">
                            <x-forms.input size="xl" placeholder="Extra large input" />
                        </div>
                    </div>
                </div>
            </div>

            <!-- Input States -->
            <div class="space-y-4">
                <x-ui.heading :level="3" size="xl">Input States</x-ui.heading>
                <x-organizers.grid gap="4">
                    <x-organizers.grid-column size="12" size-md="6">
                        <div class="space-y-2">
                            <x-forms.label for="input-default">Default</x-forms.label>
                            <x-forms.input id="input-default" input-name="input-default" placeholder="Default input state" />
                        </div>
                    </x-organizers.grid-column>
                    <x-organizers.grid-column size="12" size-md="6">
                        <div class="space-y-2">
                            <x-forms.label for="input-error">Error State</x-forms.label>
                            <x-forms.input id="input-error" input-name="input-error" state="error" placeholder="Error input" message="Please provide a valid value" />
                        </div>
                    </x-organizers.grid-column>
                    <x-organizers.grid-column size="12" size-md="6">
                        <div class="space-y-2">
                            <x-forms.label for="input-success">Success State</x-forms.label>
                            <x-forms.input id="input-success" input-name="input-success" state="success" placeholder="Success input" value="Valid value" message="Looks good!" />
                        </div>
                    </x-organizers.grid-column>
                    <x-organizers.grid-column size="12" size-md="6">
                        <div class="space-y-2">
                            <x-forms.label for="input-disabled">Disabled State</x-forms.label>
                            <x-forms.input id="input-disabled" input-name="input-disabled" state="disabled" placeholder="Disabled input" value="Disabled value" />
                        </div>
                    </x-organizers.grid-column>
                </x-organizers.grid>
            </div>

            <!-- Input with Icons -->
            <div class="space-y-4">
                <x-ui.heading :level="3" size="xl">Input with Icons</x-ui.heading>
                <p class="text-sm text-gray-600">Inputs can have leading and trailing icons using heroicons.</p>
                <x-organizers.grid cols="1" cols-md="2" cols-lg="3" gap="4">
                    <x-organizers.grid-column>
                        <div class="space-y-2">
                            <x-forms.label for="input-search">Search Input</x-forms.label>
                            <x-forms.input 
                                id="input-search" 
                                input-name="search" 
                                type="search" 
                                placeholder="Search" 
                                leading-icon="magnifying-glass"
                            />
                        </div>
                    </x-organizers.grid-column>
                    <x-organizers.grid-column>
                        <div class="space-y-2">
                            <x-forms.label for="input-email-icon">Email Input</x-forms.label>
                            <x-forms.input 
                                id="input-email-icon" 
                                input-name="email-icon" 
                                type="email" 
                                placeholder="Enter your email" 
                                leading-icon="envelope"
                            />
                        </div>
                    </x-organizers.grid-column>
                    <x-organizers.grid-column>
                        <div class="space-y-2">
                            <x-forms.label for="input-calendar">Date Input</x-forms.label>
                            <x-forms.input 
                                id="input-calendar" 
                                input-name="date" 
                                type="date" 
                                leading-icon="calendar"
                            />
                        </div>
                    </x-organizers.grid-column>
                </x-organizers.grid>
            </div>

            <!-- Password Fields -->
            <div class="space-y-4">
                <x-ui.heading :level="3" size="xl">Password Fields</x-ui.heading>
                <p class="text-sm text-gray-600">Password inputs automatically include a visibility toggle button. Click the eye icon to show/hide the password.</p>
                <div class="space-y-4 max-w-md">
                    <div class="space-y-2">
                        <x-forms.label for="input-password">Password</x-forms.label>
                        <x-forms.input 
                            id="input-password" 
                            input-name="password"
                            type="password" 
                            placeholder="Enter your password"
                            autocomplete="current-password"
                            leading-icon="key"
                        />
                    </div>
                </div>
            </div>

            <!-- Input Masks -->
            <div class="space-y-4">
                <x-ui.heading :level="3" size="xl">Input Masks</x-ui.heading>
                <p class="text-sm text-gray-600">Input masks use Alpine.js mask plugin to format input values as the user types. Works with any input type.</p>
                <x-organizers.grid cols="1" cols-md="2" cols-lg="3" gap="4">
                    <x-organizers.grid-column>
                        <div class="space-y-2">
                            <x-forms.label for="input-phone-mask">Phone Number</x-forms.label>
                            <x-forms.input 
                                id="input-phone-mask" 
                                input-name="phone-mask" 
                                type="tel" 
                                placeholder="(999) 999-9999"
                                mask="(999) 999-9999"
                                autocomplete="tel-national"
                            />
                            <p class="text-xs text-gray-500">Mask: (999) 999-9999</p>
                        </div>
                    </x-organizers.grid-column>
                    <x-organizers.grid-column>
                        <div class="space-y-2">
                            <x-forms.label for="input-date-mask">Date</x-forms.label>
                            <x-forms.input 
                                id="input-date-mask" 
                                input-name="date-mask" 
                                type="text" 
                                placeholder="MM/DD/YYYY"
                                mask="99/99/9999"
                            />
                            <p class="text-xs text-gray-500">Mask: 99/99/9999</p>
                        </div>
                    </x-organizers.grid-column>
                    <x-organizers.grid-column>
                        <div class="space-y-2">
                            <x-forms.label for="input-credit-card">Credit Card</x-forms.label>
                            <x-forms.input 
                                id="input-credit-card" 
                                input-name="credit-card" 
                                type="text" 
                                placeholder="9999 9999 9999 9999"
                                mask="9999 9999 9999 9999"
                            />
                            <p class="text-xs text-gray-500">Mask: 9999 9999 9999 9999</p>
                        </div>
                    </x-organizers.grid-column>
                    <x-organizers.grid-column>
                        <div class="space-y-2">
                            <x-forms.label for="input-zip-code">ZIP Code</x-forms.label>
                            <x-forms.input 
                                id="input-zip-code" 
                                input-name="zip-code" 
                                type="text" 
                                placeholder="999 99"
                                mask="999 99"
                            />
                            <p class="text-xs text-gray-500">Mask: 999 99</p>
                        </div>
                    </x-organizers.grid-column>
                    <x-organizers.grid-column>
                        <div class="space-y-2">
                            <x-forms.label for="input-time">Time</x-forms.label>
                            <x-forms.input 
                                id="input-time" 
                                input-name="time" 
                                type="text" 
                                placeholder="99:99"
                                mask="99:99"
                            />
                            <p class="text-xs text-gray-500">Mask: 99:99</p>
                        </div>
                    </x-organizers.grid-column>
                </x-organizers.grid>
            </div>

            <!-- Textarea Sizes -->
            <div class="space-y-4">
                <x-ui.heading :level="3" size="xl">Textarea Sizes</x-ui.heading>
                <div class="space-y-4">
                    <div class="flex items-start gap-4">
                        <span class="text-sm font-medium text-gray-700 w-16 pt-3">XS:</span>
                        <div class="flex-1 max-w-md">
                            <x-forms.textarea size="xs" placeholder="Extra small textarea" rows="2" />
                        </div>
                    </div>
                    <div class="flex items-start gap-4">
                        <span class="text-sm font-medium text-gray-700 w-16 pt-3">SM:</span>
                        <div class="flex-1 max-w-md">
                            <x-forms.textarea size="sm" placeholder="Small textarea" rows="2" />
                        </div>
                    </div>
                    <div class="flex items-start gap-4">
                        <span class="text-sm font-medium text-gray-700 w-16 pt-3">MD:</span>
                        <div class="flex-1 max-w-md">
                            <x-forms.textarea placeholder="Medium textarea (default)" rows="3" />
                        </div>
                    </div>
                    <div class="flex items-start gap-4">
                        <span class="text-sm font-medium text-gray-700 w-16 pt-3">LG:</span>
                        <div class="flex-1 max-w-md">
                            <x-forms.textarea size="lg" placeholder="Large textarea" rows="3" />
                        </div>
                    </div>
                    <div class="flex items-start gap-4">
                        <span class="text-sm font-medium text-gray-700 w-16 pt-3">XL:</span>
                        <div class="flex-1 max-w-md">
                            <x-forms.textarea size="xl" placeholder="Extra large textarea" rows="3" />
                        </div>
                    </div>
                </div>
            </div>

            <!-- Textarea States -->
            <div class="space-y-4">
                <x-ui.heading :level="3" size="xl">Textarea States</x-ui.heading>
                <x-organizers.grid gap="4">
                    <x-organizers.grid-column size="12" size-md="6">
                        <div class="space-y-2">
                            <x-forms.label for="textarea-default">Default</x-forms.label>
                            <x-forms.textarea id="textarea-default" input-name="textarea-default" placeholder="Default textarea state" />
                        </div>
                    </x-organizers.grid-column>
                    <x-organizers.grid-column size="12" size-md="6">
                        <div class="space-y-2">
                            <x-forms.label for="textarea-error">Error State</x-forms.label>
                            <x-forms.textarea id="textarea-error" input-name="textarea-error" state="error" placeholder="Error textarea" message="This field is required" />
                        </div>
                    </x-organizers.grid-column>
                    <x-organizers.grid-column size="12" size-md="6">
                        <div class="space-y-2">
                            <x-forms.label for="textarea-success">Success State</x-forms.label>
                            <x-forms.textarea id="textarea-success" input-name="textarea-success" state="success" value="Valid content" message="Perfect!" />
                        </div>
                    </x-organizers.grid-column>
                    <x-organizers.grid-column size="12" size-md="6">
                        <div class="space-y-2">
                            <x-forms.label for="textarea-disabled">Disabled State</x-forms.label>
                            <x-forms.textarea id="textarea-disabled" input-name="textarea-disabled" state="disabled" value="Disabled content" />
                        </div>
                    </x-organizers.grid-column>
                </x-organizers.grid>
            </div>

            <!-- Checkbox Sizes -->
            <div class="space-y-4">
                <x-ui.heading :level="3" size="xl">Checkbox Sizes</x-ui.heading>
                <div class="space-y-4">
                    <div class="flex items-center gap-4">
                        <span class="text-sm font-medium text-gray-700 w-16">XS:</span>
                        <x-forms.checkbox-radio type="checkbox" size="xs" id="checkbox-xs-1" input-name="checkbox-xs" label="Extra small checkbox" />
                    </div>
                    <div class="flex items-center gap-4">
                        <span class="text-sm font-medium text-gray-700 w-16">SM:</span>
                        <x-forms.checkbox-radio type="checkbox" size="sm" id="checkbox-sm-1" input-name="checkbox-sm" label="Small checkbox" />
                    </div>
                    <div class="flex items-center gap-4">
                        <span class="text-sm font-medium text-gray-700 w-16">MD:</span>
                        <x-forms.checkbox-radio type="checkbox" id="checkbox-md-1" input-name="checkbox-md" label="Medium checkbox (default)" />
                    </div>
                    <div class="flex items-center gap-4">
                        <span class="text-sm font-medium text-gray-700 w-16">LG:</span>
                        <x-forms.checkbox-radio type="checkbox" size="lg" id="checkbox-lg-1" input-name="checkbox-lg" label="Large checkbox" />
                    </div>
                    <div class="flex items-center gap-4">
                        <span class="text-sm font-medium text-gray-700 w-16">XL:</span>
                        <x-forms.checkbox-radio type="checkbox" size="xl" id="checkbox-xl-1" input-name="checkbox-xl" label="Extra large checkbox" />
                    </div>
                </div>
            </div>

            <!-- Radio Sizes -->
            <div class="space-y-4">
                <x-ui.heading :level="3" size="xl">Radio Sizes</x-ui.heading>
                <div class="space-y-4">
                    <div class="flex items-center gap-4">
                        <span class="text-sm font-medium text-gray-700 w-16">XS:</span>
                        <x-forms.checkbox-radio type="radio" size="xs" id="radio-xs-1" input-name="radio-size" label="Extra small radio" />
                    </div>
                    <div class="flex items-center gap-4">
                        <span class="text-sm font-medium text-gray-700 w-16">SM:</span>
                        <x-forms.checkbox-radio type="radio" size="sm" id="radio-sm-1" input-name="radio-size" label="Small radio" />
                    </div>
                    <div class="flex items-center gap-4">
                        <span class="text-sm font-medium text-gray-700 w-16">MD:</span>
                        <x-forms.checkbox-radio type="radio" id="radio-md-1" input-name="radio-size" label="Medium radio (default)" />
                    </div>
                    <div class="flex items-center gap-4">
                        <span class="text-sm font-medium text-gray-700 w-16">LG:</span>
                        <x-forms.checkbox-radio type="radio" size="lg" id="radio-lg-1" input-name="radio-size" label="Large radio" />
                    </div>
                    <div class="flex items-center gap-4">
                        <span class="text-sm font-medium text-gray-700 w-16">XL:</span>
                        <x-forms.checkbox-radio type="radio" size="xl" id="radio-xl-1" input-name="radio-size" label="Extra large radio" />
                    </div>
                </div>
            </div>

            <!-- Checkbox/Radio States -->
            <div class="space-y-4">
                <x-ui.heading :level="3" size="xl">Checkbox/Radio States</x-ui.heading>
                <x-organizers.grid gap="4">
                    <x-organizers.grid-column size="12" size-md="6" size-lg="4">
                        <div class="space-y-2">
                            <x-forms.label>Default Checkbox</x-forms.label>
                            <div class="">
                                <x-forms.checkbox-radio type="checkbox" id="checkbox-default" input-name="checkbox-default" label="Default checkbox" />
                            </div>
                        </div>
                    </x-organizers.grid-column>
                    <x-organizers.grid-column size="12" size-md="6" size-lg="4">
                        <div class="space-y-2">
                            <x-forms.label>Checked Checkbox</x-forms.label>
                            <div class="">
                                <x-forms.checkbox-radio type="checkbox" id="checkbox-checked" input-name="checkbox-checked" label="Checked checkbox" checked />
                            </div>
                        </div>
                    </x-organizers.grid-column>
                    <x-organizers.grid-column size="12" size-md="6" size-lg="4">
                        <div class="space-y-2">
                            <x-forms.label>Error Checkbox</x-forms.label>
                            <div class="">
                                <x-forms.checkbox-radio type="checkbox" id="checkbox-error" input-name="checkbox-error" state="error" label="Error checkbox" message="Please accept the terms" />
                            </div>
                        </div>
                    </x-organizers.grid-column>
                    <x-organizers.grid-column size="12" size-md="6" size-lg="4">
                        <div class="space-y-2">
                            <x-forms.label>Success Checkbox</x-forms.label>
                            <div class="">
                                <x-forms.checkbox-radio type="checkbox" id="checkbox-success" input-name="checkbox-success" state="success" label="Success checkbox" checked message="Accepted!" />
                            </div>
                        </div>
                    </x-organizers.grid-column>
                    <x-organizers.grid-column size="12" size-md="6" size-lg="4">
                        <div class="space-y-2">
                            <x-forms.label>Disabled Checkbox</x-forms.label>
                            <div class="">
                                <x-forms.checkbox-radio type="checkbox" id="checkbox-disabled" input-name="checkbox-disabled" state="disabled" label="Disabled checkbox" />
                            </div>
                        </div>
                    </x-organizers.grid-column>
                    <x-organizers.grid-column size="12" size-md="6" size-lg="4">
                        <div class="space-y-2">
                            <x-forms.label>Default Radio</x-forms.label>
                            <div class="">
                                <x-forms.checkbox-radio type="radio" id="radio-default" input-name="radio-default" label="Default radio" />
                            </div>
                        </div>
                    </x-organizers.grid-column>
                    <x-organizers.grid-column size="12" size-md="6" size-lg="4">
                        <div class="space-y-2">
                            <x-forms.label>Checked Radio</x-forms.label>
                            <div class="">
                                <x-forms.checkbox-radio type="radio" id="radio-checked" input-name="radio-checked" label="Checked radio" checked />
                            </div>
                        </div>
                    </x-organizers.grid-column>
                    <x-organizers.grid-column size="12" size-md="6" size-lg="4">
                        <div class="space-y-2">
                            <x-forms.label>Error Radio</x-forms.label>
                            <div class="">
                                <x-forms.checkbox-radio type="radio" id="radio-error" input-name="radio-error" state="error" label="Error radio" message="Please select an option" />
                            </div>
                        </div>
                    </x-organizers.grid-column>
                    <x-organizers.grid-column size="12" size-md="6" size-lg="4">
                        <div class="space-y-2">
                            <x-forms.label>Disabled Radio</x-forms.label>
                            <div class="">
                                <x-forms.checkbox-radio type="radio" id="radio-disabled" input-name="radio-disabled" state="disabled" label="Disabled radio" />
                            </div>
                        </div>
                    </x-organizers.grid-column>
                </x-organizers.grid>
            </div>

            <!-- Combobox -->
            <div class="space-y-4">
                <x-ui.heading :level="3" size="xl">Combobox</x-ui.heading>
                <p class="text-sm text-gray-600">A combobox component that supports single and multi-select modes, with optional search functionality.</p>
                
                <!-- Basic Examples Grid -->
                <div class="space-y-4 mt-8">
                    <x-ui.heading :level="4" size="lg">Basic Examples</x-ui.heading>
                    <x-organizers.grid cols="1" cols-md="3" gap="4">
                        <x-organizers.grid-column>
                            <div class="space-y-2">
                                <x-ui.heading :level="5" size="sm">Simple Combobox</x-ui.heading>
                                <x-forms.combobox 
                                    label="Industry"
                                    input-name="industry"
                                    placeholder="Select an industry"
                                    :options="[
                                        ['value' => 'agriculture', 'label' => 'Agriculture'],
                                        ['value' => 'construction', 'label' => 'Construction'],
                                        ['value' => 'education', 'label' => 'Education'],
                                        ['value' => 'entertainment', 'label' => 'Entertainment'],
                                        ['value' => 'finance', 'label' => 'Finance'],
                                    ]"
                                />
                            </div>
                        </x-organizers.grid-column>
                        <x-organizers.grid-column>
                            <div class="space-y-2">
                                <x-ui.heading :level="5" size="sm">Combobox with Search</x-ui.heading>
                                <x-forms.combobox 
                                    label="Car"
                                    input-name="car"
                                    placeholder="Search for a card"
                                    searchable
                                    :options="[
                                        ['value' => 'peugeot', 'label' => 'Peugeot'],
                                        ['value' => 'porsche', 'label' => 'Porsche'],
                                        ['value' => 'ram', 'label' => 'Ram'],
                                        ['value' => 'renault', 'label' => 'Renault'],
                                        ['value' => 'rolls-royce', 'label' => 'Rolls-Royce'],
                                        ['value' => 'subaru', 'label' => 'Subaru'],
                                        ['value' => 'suzuki', 'label' => 'Suzuki'],
                                        ['value' => 'tesla', 'label' => 'Tesla'],
                                        ['value' => 'toyota', 'label' => 'Toyota'],
                                        ['value' => 'volkswagen', 'label' => 'Volkswagen'],
                                        ['value' => 'volvo', 'label' => 'Volvo'],
                                    ]"
                                />
                            </div>
                        </x-organizers.grid-column>
                        <x-organizers.grid-column>
                            <div class="space-y-2">
                                <x-ui.heading :level="5" size="sm">Multi-Select Combobox</x-ui.heading>
                                <x-forms.combobox 
                                    label="Skills"
                                    input-name="skills"
                                    placeholder="Select skills"
                                    multiple
                                    :options="[
                                        ['value' => 'html', 'label' => 'HTML'],
                                        ['value' => 'css', 'label' => 'CSS'],
                                        ['value' => 'javascript', 'label' => 'JavaScript'],
                                        ['value' => 'php', 'label' => 'PHP'],
                                        ['value' => 'python', 'label' => 'Python'],
                                        ['value' => 'react', 'label' => 'React'],
                                        ['value' => 'vue', 'label' => 'Vue.js'],
                                        ['value' => 'laravel', 'label' => 'Laravel'],
                                        ['value' => 'nodejs', 'label' => 'Node.js'],
                                        ['value' => 'mysql', 'label' => 'MySQL'],
                                    ]"
                                />
                            </div>
                        </x-organizers.grid-column>
                    </x-organizers.grid>
                </div>

                <!-- Multi-Select Combobox with Search -->
                <div class="space-y-4">
                    <x-ui.heading :level="4" size="lg">Multi-Select Combobox with Search</x-ui.heading>
                    <p class="text-sm text-gray-600">Multi-select combobox with search functionality enabled.</p>
                    <div class="space-y-4 max-w-md">
                        <x-forms.combobox 
                            label="Interests"
                            input-name="interests"
                            placeholder="Search and select interests"
                            multiple
                            searchable
                            :options="[
                                ['value' => 'photography', 'label' => 'Photography'],
                                ['value' => 'travel', 'label' => 'Travel'],
                                ['value' => 'cooking', 'label' => 'Cooking'],
                                ['value' => 'reading', 'label' => 'Reading'],
                                ['value' => 'music', 'label' => 'Music'],
                                ['value' => 'sports', 'label' => 'Sports'],
                                ['value' => 'gaming', 'label' => 'Gaming'],
                                ['value' => 'hiking', 'label' => 'Hiking'],
                                ['value' => 'art', 'label' => 'Art'],
                                ['value' => 'dancing', 'label' => 'Dancing'],
                                ['value' => 'yoga', 'label' => 'Yoga'],
                                ['value' => 'writing', 'label' => 'Writing'],
                                ['value' => 'fitness', 'label' => 'Fitness'],
                                ['value' => 'gardening', 'label' => 'Gardening'],
                            ]"
                        />
                    </div>
                </div>

                <!-- Combobox Sizes -->
                <div class="space-y-4">
                    <x-ui.heading :level="4" size="lg">Combobox Sizes</x-ui.heading>
                    <p class="text-sm text-gray-600">Different size variants of the combobox component.</p>
                    <div class="space-y-4 max-w-md">
                        <div class="flex items-center gap-4">
                            <span class="text-sm font-medium text-gray-700 w-16">XS:</span>
                            <div class="flex-1">
                                <x-forms.combobox 
                                    size="xs"
                                    placeholder="Extra small"
                                    :options="[
                                        ['value' => 'option1', 'label' => 'Option 1'],
                                        ['value' => 'option2', 'label' => 'Option 2'],
                                    ]"
                                />
                            </div>
                        </div>
                        <div class="flex items-center gap-4">
                            <span class="text-sm font-medium text-gray-700 w-16">SM:</span>
                            <div class="flex-1">
                                <x-forms.combobox 
                                    size="sm"
                                    placeholder="Small"
                                    :options="[
                                        ['value' => 'option1', 'label' => 'Option 1'],
                                        ['value' => 'option2', 'label' => 'Option 2'],
                                    ]"
                                />
                            </div>
                        </div>
                        <div class="flex items-center gap-4">
                            <span class="text-sm font-medium text-gray-700 w-16">MD:</span>
                            <div class="flex-1">
                                <x-forms.combobox 
                                    size="md"
                                    placeholder="Medium (default)"
                                    :options="[
                                        ['value' => 'option1', 'label' => 'Option 1'],
                                        ['value' => 'option2', 'label' => 'Option 2'],
                                    ]"
                                />
                            </div>
                        </div>
                        <div class="flex items-center gap-4">
                            <span class="text-sm font-medium text-gray-700 w-16">LG:</span>
                            <div class="flex-1">
                                <x-forms.combobox 
                                    size="lg"
                                    placeholder="Large"
                                    :options="[
                                        ['value' => 'option1', 'label' => 'Option 1'],
                                        ['value' => 'option2', 'label' => 'Option 2'],
                                    ]"
                                />
                            </div>
                        </div>
                        <div class="flex items-center gap-4">
                            <span class="text-sm font-medium text-gray-700 w-16">XL:</span>
                            <div class="flex-1">
                                <x-forms.combobox 
                                    size="xl"
                                    placeholder="Extra large"
                                    :options="[
                                        ['value' => 'option1', 'label' => 'Option 1'],
                                        ['value' => 'option2', 'label' => 'Option 2'],
                                    ]"
                                />
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Combobox States -->
                <div class="space-y-4">
                    <x-ui.heading :level="4" size="lg">Combobox States</x-ui.heading>
                    <p class="text-sm text-gray-600">Different state variants of the combobox component.</p>
                    <x-organizers.grid gap="4">
                        <x-organizers.grid-column size="12" size-md="6">
                            <div class="space-y-2">
                                <x-forms.label for="combobox-default">Default</x-forms.label>
                                <x-forms.combobox 
                                    id="combobox-default"
                                    input-name="combobox-default"
                                    placeholder="Default state"
                                    :options="[
                                        ['value' => 'option1', 'label' => 'Option 1'],
                                        ['value' => 'option2', 'label' => 'Option 2'],
                                    ]"
                                />
                            </div>
                        </x-organizers.grid-column>
                        <x-organizers.grid-column size="12" size-md="6">
                            <div class="space-y-2">
                                <x-forms.label for="combobox-error">Error State</x-forms.label>
                                <x-forms.combobox 
                                    id="combobox-error"
                                    input-name="combobox-error"
                                    state="error"
                                    placeholder="Error state"
                                    message="Please select an option"
                                    :options="[
                                        ['value' => 'option1', 'label' => 'Option 1'],
                                        ['value' => 'option2', 'label' => 'Option 2'],
                                    ]"
                                />
                            </div>
                        </x-organizers.grid-column>
                        <x-organizers.grid-column size="12" size-md="6">
                            <div class="space-y-2">
                                <x-forms.label for="combobox-success">Success State</x-forms.label>
                                <x-forms.combobox 
                                    id="combobox-success"
                                    input-name="combobox-success"
                                    state="success"
                                    placeholder="Success state"
                                    value="option1"
                                    message="Selection looks good!"
                                    :options="[
                                        ['value' => 'option1', 'label' => 'Option 1'],
                                        ['value' => 'option2', 'label' => 'Option 2'],
                                    ]"
                                />
                            </div>
                        </x-organizers.grid-column>
                        <x-organizers.grid-column size="12" size-md="6">
                            <div class="space-y-2">
                                <x-forms.label for="combobox-disabled">Disabled State</x-forms.label>
                                <x-forms.combobox 
                                    id="combobox-disabled"
                                    input-name="combobox-disabled"
                                    state="disabled"
                                    placeholder="Disabled state"
                                    :options="[
                                        ['value' => 'option1', 'label' => 'Option 1'],
                                        ['value' => 'option2', 'label' => 'Option 2'],
                                    ]"
                                />
                            </div>
                        </x-organizers.grid-column>
                    </x-organizers.grid>
                </div>
            </div>

            <!-- Segment -->
            <div class="space-y-4">
                <x-ui.heading :level="3" size="xl">Segment</x-ui.heading>
                <p class="text-sm text-gray-600">A segmented control with a sliding thumb for a small set of options (for example language codes). Supports multiple segments, sizes, and a pill shape.</p>

                <div class="space-y-4 mt-8">
                    <x-ui.heading :level="4" size="lg">Default</x-ui.heading>
                    <p class="text-sm text-gray-600">Rounded corners (pill off). Clicking a segment animates the thumb before navigation.</p>
                    <div class="flex flex-wrap items-center gap-4">
                        <x-ui.segment
                            :items="[
                                ['label' => 'sv', 'href' => ''],
                                ['label' => 'en', 'href' => ''],
                            ]"
                            :active-index="0"
                            size="sm"
                            aria-label="Example language toggle"
                        />
                    </div>
                </div>

                <div class="space-y-4">
                    <x-ui.heading :level="4" size="lg">Pill</x-ui.heading>
                    <p class="text-sm text-gray-600">Same as the header language switcher: rounded-full track and thumb.</p>
                    <div class="flex flex-wrap items-center gap-4">
                        <x-ui.segment
                            :items="[
                                ['label' => 'sv', 'href' => ''],
                                ['label' => 'en', 'href' => ''],
                            ]"
                            :active-index="1"
                            size="sm"
                            :pill="true"
                            aria-label="Example pill segment"
                        />
                    </div>
                </div>

                <div class="space-y-4">
                    <x-ui.heading :level="4" size="lg">Segment sizes</x-ui.heading>
                    <p class="text-sm text-gray-600">Size follows the same scale as buttons.</p>
                    <div class="space-y-4 max-w-xl">
                        <div class="flex items-center gap-4">
                            <span class="text-sm font-bold text-gray-700 w-16 shrink-0">XS:</span>
                            <x-ui.segment
                                class="flex-1 min-w-0"
                                size="xs"
                                :pill="true"
                                :items="[
                                    ['label' => 'One', 'href' => ''],
                                    ['label' => 'Two', 'href' => ''],
                                    ['label' => 'Three', 'href' => ''],
                                ]"
                                :active-index="0"
                                aria-label="Extra small segment"
                            />
                        </div>
                        <div class="flex items-center gap-4">
                            <span class="text-sm font-bold text-gray-700 w-16 shrink-0">SM:</span>
                            <x-ui.segment
                                class="flex-1 min-w-0"
                                size="sm"
                                :pill="true"
                                :items="[
                                    ['label' => 'One', 'href' => ''],
                                    ['label' => 'Two', 'href' => ''],
                                    ['label' => 'Three', 'href' => ''],
                                ]"
                                :active-index="0"
                                aria-label="Small segment"
                            />
                        </div>
                        <div class="flex items-center gap-4">
                            <span class="text-sm font-bold text-gray-700 w-16 shrink-0">MD:</span>
                            <x-ui.segment
                                class="flex-1 min-w-0"
                                size="md"
                                :pill="true"
                                :items="[
                                    ['label' => 'One', 'href' => ''],
                                    ['label' => 'Two', 'href' => ''],
                                    ['label' => 'Three', 'href' => ''],
                                ]"
                                :active-index="0"
                                aria-label="Medium segment"
                            />
                        </div>
                        <div class="flex items-center gap-4">
                            <span class="text-sm font-bold text-gray-700 w-16 shrink-0">LG:</span>
                            <x-ui.segment
                                class="flex-1 min-w-0"
                                size="lg"
                                :pill="true"
                                :items="[
                                    ['label' => 'One', 'href' => ''],
                                    ['label' => 'Two', 'href' => ''],
                                    ['label' => 'Three', 'href' => ''],
                                ]"
                                :active-index="0"
                                aria-label="Large segment"
                            />
                        </div>
                        <div class="flex items-center gap-4">
                            <span class="text-sm font-bold text-gray-700 w-16 shrink-0">XL:</span>
                            <x-ui.segment
                                class="flex-1 min-w-0"
                                size="xl"
                                :pill="true"
                                :items="[
                                    ['label' => 'One', 'href' => ''],
                                    ['label' => 'Two', 'href' => ''],
                                    ['label' => 'Three', 'href' => ''],
                                ]"
                                :active-index="0"
                                aria-label="Extra large segment"
                            />
                        </div>
                    </div>
                </div>
            </div>

            <!-- Select -->
            <div class="space-y-4">
                <x-ui.heading :level="3" size="xl">Select</x-ui.heading>
                <p class="text-sm text-gray-600">A regular HTML select component styled like the combobox, with a chevron-down icon on the right.</p>

                <!-- Select Sizes -->
                <div class="space-y-4">
                    <x-ui.heading :level="4" size="lg">Select Sizes</x-ui.heading>
                    <p class="text-sm text-gray-600">Different size variants of the select component.</p>
                    <div class="space-y-4 max-w-md">
                        <div class="flex items-center gap-4">
                            <span class="text-sm font-medium text-gray-700 w-16">XS:</span>
                            <div class="flex-1">
                                <x-forms.select
                                    size="xs"
                                    placeholder="Extra small"
                                    :options="[
                                        ['value' => 'option1', 'label' => 'Option 1'],
                                        ['value' => 'option2', 'label' => 'Option 2'],
                                    ]"
                                />
                            </div>
                        </div>
                        <div class="flex items-center gap-4">
                            <span class="text-sm font-medium text-gray-700 w-16">SM:</span>
                            <div class="flex-1">
                                <x-forms.select
                                    size="sm"
                                    placeholder="Small"
                                    :options="[
                                        ['value' => 'option1', 'label' => 'Option 1'],
                                        ['value' => 'option2', 'label' => 'Option 2'],
                                    ]"
                                />
                            </div>
                        </div>
                        <div class="flex items-center gap-4">
                            <span class="text-sm font-medium text-gray-700 w-16">MD:</span>
                            <div class="flex-1">
                                <x-forms.select
                                    size="md"
                                    placeholder="Medium (default)"
                                    :options="[
                                        ['value' => 'option1', 'label' => 'Option 1'],
                                        ['value' => 'option2', 'label' => 'Option 2'],
                                    ]"
                                />
                            </div>
                        </div>
                        <div class="flex items-center gap-4">
                            <span class="text-sm font-medium text-gray-700 w-16">LG:</span>
                            <div class="flex-1">
                                <x-forms.select
                                    size="lg"
                                    placeholder="Large"
                                    :options="[
                                        ['value' => 'option1', 'label' => 'Option 1'],
                                        ['value' => 'option2', 'label' => 'Option 2'],
                                    ]"
                                />
                            </div>
                        </div>
                        <div class="flex items-center gap-4">
                            <span class="text-sm font-medium text-gray-700 w-16">XL:</span>
                            <div class="flex-1">
                                <x-forms.select
                                    size="xl"
                                    placeholder="Extra large"
                                    :options="[
                                        ['value' => 'option1', 'label' => 'Option 1'],
                                        ['value' => 'option2', 'label' => 'Option 2'],
                                    ]"
                                />
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Select States -->
                <div class="space-y-4">
                    <x-ui.heading :level="4" size="lg">Select States</x-ui.heading>
                    <p class="text-sm text-gray-600">Different state variants of the select component.</p>
                    <x-organizers.grid gap="4">
                        <x-organizers.grid-column size="12" size-md="6">
                            <div class="space-y-2">
                                <x-forms.label for="select-default">Default</x-forms.label>
                                <x-forms.select
                                    id="select-default"
                                    input-name="select-default"
                                    placeholder="Default state"
                                    :options="[
                                        ['value' => 'option1', 'label' => 'Option 1'],
                                        ['value' => 'option2', 'label' => 'Option 2'],
                                    ]"
                                />
                            </div>
                        </x-organizers.grid-column>
                        <x-organizers.grid-column size="12" size-md="6">
                            <div class="space-y-2">
                                <x-forms.label for="select-error">Error State</x-forms.label>
                                <x-forms.select
                                    id="select-error"
                                    input-name="select-error"
                                    state="error"
                                    placeholder="Error state"
                                    message="Please select an option"
                                    :options="[
                                        ['value' => 'option1', 'label' => 'Option 1'],
                                        ['value' => 'option2', 'label' => 'Option 2'],
                                    ]"
                                />
                            </div>
                        </x-organizers.grid-column>
                        <x-organizers.grid-column size="12" size-md="6">
                            <div class="space-y-2">
                                <x-forms.label for="select-success">Success State</x-forms.label>
                                <x-forms.select
                                    id="select-success"
                                    input-name="select-success"
                                    state="success"
                                    placeholder="Success state"
                                    value="option1"
                                    message="Selection looks good!"
                                    :options="[
                                        ['value' => 'option1', 'label' => 'Option 1'],
                                        ['value' => 'option2', 'label' => 'Option 2'],
                                    ]"
                                />
                            </div>
                        </x-organizers.grid-column>
                        <x-organizers.grid-column size="12" size-md="6">
                            <div class="space-y-2">
                                <x-forms.label for="select-disabled">Disabled State</x-forms.label>
                                <x-forms.select
                                    id="select-disabled"
                                    input-name="select-disabled"
                                    state="disabled"
                                    placeholder="Disabled state"
                                    :options="[
                                        ['value' => 'option1', 'label' => 'Option 1'],
                                        ['value' => 'option2', 'label' => 'Option 2'],
                                    ]"
                                />
                            </div>
                        </x-organizers.grid-column>
                    </x-organizers.grid>
                </div>

                <!-- Multiple Selection -->
                <div class="space-y-4">
                    <x-ui.heading :level="4" size="lg">Multiple Selection</x-ui.heading>
                    <p class="text-sm text-gray-600">Select component with multiple selection enabled.</p>
                    <div class="space-y-4 max-w-md">
                        <x-forms.select
                            label="Languages"
                            input-name="languages"
                            placeholder="Select languages"
                            multiple
                            :options="[
                                ['value' => 'en', 'label' => 'English'],
                                ['value' => 'es', 'label' => 'Spanish'],
                                ['value' => 'fr', 'label' => 'French'],
                                ['value' => 'de', 'label' => 'German'],
                                ['value' => 'it', 'label' => 'Italian'],
                                ['value' => 'pt', 'label' => 'Portuguese'],
                            ]"
                        />
                    </div>
                </div>
            </div>

            <!-- Complete Form Example -->
            <div class="space-y-4">
                <x-ui.heading :level="3" size="xl">Complete Form Example</x-ui.heading>
                <div class="max-w-4xl">
                    <x-organizers.grid gap="4">
                        <x-organizers.grid-column size="12" size-md="6">
                            <div class="space-y-2">
                                <x-forms.label for="form-name">Name</x-forms.label>
                                <x-forms.input id="form-name" input-name="name" placeholder="Enter your name" />
                            </div>
                        </x-organizers.grid-column>

                        <x-organizers.grid-column size="12" size-md="6">
                            <div class="space-y-2">
                                <x-forms.label for="form-email">Email</x-forms.label>
                                <x-forms.input id="form-email" input-name="email" type="email" placeholder="Enter your email" state="success" value="user@example.com" message="Email is valid" />
                            </div>
                        </x-organizers.grid-column>

                        <x-organizers.grid-column size="12" size-md="6">
                            <div class="space-y-2">
                                <x-forms.label for="form-phone">Phone</x-forms.label>
                                <x-forms.input id="form-phone" input-name="phone" type="tel" placeholder="Enter your phone number" />
                            </div>
                        </x-organizers.grid-column>

                        <x-organizers.grid-column size="12" size-md="6">
                            <div class="space-y-2">
                                <x-forms.label for="form-company" optional>Company</x-forms.label>
                                <x-forms.input id="form-company" input-name="company" placeholder="Enter your company" />
                            </div>
                        </x-organizers.grid-column>

                        <x-organizers.grid-column size="12">
                            <div class="space-y-2">
                                <x-forms.label for="form-message" optional>Message</x-forms.label>
                                <x-forms.textarea id="form-message" input-name="message" placeholder="Enter your message" rows="4" />
                            </div>
                        </x-organizers.grid-column>

                        <x-organizers.grid-column size="12" size-md="6">
                            <div class="space-y-2">
                                <x-forms.label>Newsletter</x-forms.label>
                                <div class="flex gap-3">
                                    <x-forms.checkbox-radio type="radio" id="newsletter-yes" input-name="newsletter" value="yes" label="Yes, subscribe me" checked />
                                    <x-forms.checkbox-radio type="radio" id="newsletter-no" input-name="newsletter" value="no" label="No, thanks" />
                                </div>
                            </div>
                        </x-organizers.grid-column>

                        <x-organizers.grid-column size="12" size-md="6">
                            <div class="space-y-2">
                                <x-forms.label>Preferences</x-forms.label>
                                <div class="flex gap-3">
                                    <x-forms.checkbox-radio type="checkbox" id="pref-email" input-name="preferences[]" value="email" label="Email updates" checked />
                                    <x-forms.checkbox-radio type="checkbox" id="pref-sms" input-name="preferences[]" value="sms" label="SMS notifications" />
                                </div>
                            </div>
                        </x-organizers.grid-column>

                        <x-organizers.grid-column size="12">
                            <x-forms.checkbox-radio type="checkbox" id="form-terms" input-name="terms" label="I agree to the terms and conditions" />
                        </x-organizers.grid-column>
                        
                        <x-organizers.grid-column size="12">
                            <div class="flex gap-3">
                                <x-ui.button type="submit" theme-color="primary">Submit Form</x-ui.button>
                                <x-ui.button type="reset" theme-type="outline">Reset</x-ui.button>
                            </div>
                        </x-organizers.grid-column>
                    </x-organizers.grid>
                </div>
            </div>
        </x-organizers.container>
    </x-organizers.section>

    <x-organizers.section>
        <x-organizers.container size="6xl">
            <x-ui.heading :level="2" size="3xl">Offcanvas</x-ui.heading>

            <!-- Positions -->
            <div class="space-y-4">
                <x-ui.heading :level="3" size="xl">Positions</x-ui.heading>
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
            <div class="space-y-4">
                <x-ui.heading :level="3" size="xl">Sizes</x-ui.heading>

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
            <div class="space-y-4">
                <x-ui.heading :level="3" size="xl">Without Title</x-ui.heading>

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
            <div class="space-y-4">
                <x-ui.heading :level="3" size="xl">With Footer</x-ui.heading>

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
            <x-ui.heading :level="2" size="3xl">Modal</x-ui.heading>

            <!-- Basic Modal -->
            <div class="space-y-4">
                <x-ui.heading :level="3" size="xl">Basic Modal</x-ui.heading>
                <x-ui.modal size="md" title="Modal Title" data-ref="modal-basic">
                    <x-slot name="trigger">
                        <x-ui.button @click="open = true">Open Modal</x-ui.button>
                    </x-slot>

                    <p class="text-gray-700">This is a basic modal dialog with a title and content.</p>
                </x-ui.modal>
            </div>

            <!-- Sizes -->
            <div class="space-y-4">
                <x-ui.heading :level="3" size="xl">Sizes</x-ui.heading>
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
            <div class="space-y-4">
                <x-ui.heading :level="3" size="xl">Without Title</x-ui.heading>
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
            <div class="space-y-4">
                <x-ui.heading :level="3" size="xl">With Footer</x-ui.heading>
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
            <div class="space-y-4">
                <x-ui.heading :level="3" size="xl">Confirmation Modal</x-ui.heading>
                
                <div class="space-y-6">
                    <!-- Basic Confirmation -->
                    <div>
                        <x-ui.heading :level="4" size="sm">Basic Confirmation</x-ui.heading>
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
                        <x-ui.heading :level="4" size="sm">Custom Button Labels</x-ui.heading>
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
        <x-organizers.container size="6xl" vertical-spacing="8">
            <x-ui.heading :level="2" size="3xl">Accordion</x-ui.heading>

            <div class="space-y-6">
                <div class="space-y-3">
                    <x-ui.heading :level="3" size="xl">Default Boxed</x-ui.heading>
                    <p class="text-sm text-gray-600">Accordion with the default boxed styling and the first item expanded on load.</p>

                    <x-organizers.accordion>
                        <x-organizers.accordion-item title="What browsers are supported?" open>
                            <p>Our front-end targets the latest versions of Chrome, Firefox, Safari, and Edge. Legacy browsers gracefully fall back to basic experiences.</p>
                        </x-organizers.accordion-item>

                        <x-organizers.accordion-item title="How can I contact customer support?">
                            <p>Reach our team at <a href="mailto:support@example.com" class="underline decoration-dotted">support@example.com</a> or call 1-800-123-4567 on weekdays between 9am and 6pm.</p>
                        </x-organizers.accordion-item>

                        <x-organizers.accordion-item title="What is the refund policy?">
                            <p>Refunds are available within 30 days of purchase. Submit a ticket with your order number and our team will help you through the process.</p>
                        </x-organizers.accordion-item>
                    </x-organizers.accordion>
                </div>

                <div class="space-y-3">
                    <x-ui.heading :level="3" size="xl">Single Item Mode</x-ui.heading>
                    <p class="text-sm text-gray-600">Enable single-item mode to ensure only one panel stays open at a time.</p>

                    <x-organizers.accordion :single="true">
                        <x-organizers.accordion-item title="Step 1 — Plan" open>
                            <p>Collect all requirements and draft acceptance criteria for the new feature.</p>
                        </x-organizers.accordion-item>
                        <x-organizers.accordion-item title="Step 2 — Build">
                            <p>Implement the feature in small, reviewable commits and keep automated tests green.</p>
                        </x-organizers.accordion-item>
                        <x-organizers.accordion-item title="Step 3 — Launch">
                            <p>Roll out gradually with monitoring in place, then capture feedback for the next iteration.</p>
                        </x-organizers.accordion-item>
                    </x-organizers.accordion>
                </div>

                <div class="space-y-3">
                    <x-ui.heading :level="3" size="xl">Clean Layout</x-ui.heading>
                    <p class="text-sm text-gray-600">Set <code class="bg-gray-100 px-1 py-0.5 rounded">boxed="false"</code> for a minimal accordion without borders or background.</p>

                    <x-organizers.accordion>
                        <x-organizers.accordion-item title="Can I customise the icons?" :boxed="false" open>
                            <p>Yes, use the <code class="bg-gray-100 px-1 py-0.5 rounded">trigger</code> slot inside each item to provide a fully custom header layout.</p>
                        </x-organizers.accordion-item>
                        <x-organizers.accordion-item title="Does it support rich content?" :boxed="false">
                            <p>Add any markup inside the item slot&mdash;lists, images, forms, and more are supported.</p>
                        </x-organizers.accordion-item>
                    </x-organizers.accordion>
                </div>
            </div>
        </x-organizers.container>
    </x-organizers.section>

    <x-organizers.section>
        <x-organizers.container vertical-spacing="8">
            <x-ui.heading :level="2" size="3xl">Tabs</x-ui.heading>

            <div class="space-y-6">
                <div class="space-y-3">
                    <x-ui.heading :level="3" size="xl">Default</x-ui.heading>
                    <p class="text-sm text-gray-600">Tabs with primary theme color. First tab selected by default.</p>

                    @set($styleguideTabs, [
                       ['id' => 'home', 'label' => 'Home'],
                        ['id' => 'profile', 'label' => 'Profile'],
                        ['id' => 'settings', 'label' => 'Settings'],
                    ])

                    <x-organizers.tabs :tabs="$styleguideTabs" theme-color="primary">
                        <x-organizers.tab-item id="home">
                            <h4 class="mb-2 text-lg font-bold">Welcome to your dashboard</h4>
                            <p class="text-sm leading-relaxed text-gray-700">
                                The Home tab serves as the primary landing page, providing an overview and quick access to the most essential features and information. It typically includes a welcome message, a summary of recent activity, and shortcuts to frequently used functions.
                            </p>
                        </x-organizers.tab-item>

                        <x-organizers.tab-item id="profile">
                            <h4 class="mb-2 text-lg font-bold">Manage your account</h4>
                            <p class="text-sm leading-relaxed text-gray-700">
                                The Profile tab allows you to view and manage your personal information and account settings. Here you can update contact details, change your password, and upload a profile picture.
                            </p>
                        </x-organizers.tab-item>

                        <x-organizers.tab-item id="settings">
                            <h4 class="mb-2 text-lg font-bold">Manage your application</h4>
                            <p class="text-sm leading-relaxed text-gray-700">
                                The Settings tab provides access to configuration options, enabling you to customize your experience. It includes notification settings, privacy options, and application themes.
                            </p>
                        </x-organizers.tab-item>
                    </x-organizers.tabs>
                </div>

                <div class="space-y-3">
                    <x-ui.heading :level="3" size="xl">Theme Colors</x-ui.heading>
                    <p class="text-sm text-gray-600">Tabs support theme colors: primary, secondary, success, warning, danger, gray.</p>

                    <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                        <div>
                            <x-organizers.tabs :tabs="$styleguideTabs" theme-color="primary">
                                <x-organizers.tab-item id="home">
                                    <p class="text-sm text-gray-700">Home content.</p>
                                </x-organizers.tab-item>
                                <x-organizers.tab-item id="profile">
                                    <p class="text-sm text-gray-700">Profile content.</p>
                                </x-organizers.tab-item>
                                <x-organizers.tab-item id="settings">
                                    <p class="text-sm text-gray-700">Settings content.</p>
                                </x-organizers.tab-item>
                            </x-organizers.tabs>
                        </div>

                        <div>
                            <x-organizers.tabs :tabs="$styleguideTabs" theme-color="success">
                                <x-organizers.tab-item id="home">
                                    <p class="text-sm text-gray-700">Home content.</p>
                                </x-organizers.tab-item>
                                <x-organizers.tab-item id="profile">
                                    <p class="text-sm text-gray-700">Profile content.</p>
                                </x-organizers.tab-item>
                                <x-organizers.tab-item id="settings">
                                    <p class="text-sm text-gray-700">Settings content.</p>
                                </x-organizers.tab-item>
                            </x-organizers.tabs>
                        </div>

                        <div>
                            <x-organizers.tabs :tabs="$styleguideTabs" theme-color="warning">
                                <x-organizers.tab-item id="home">
                                    <p class="text-sm text-gray-700">Home content.</p>
                                </x-organizers.tab-item>
                                <x-organizers.tab-item id="profile">
                                    <p class="text-sm text-gray-700">Profile content.</p>
                                </x-organizers.tab-item>
                                <x-organizers.tab-item id="settings">
                                    <p class="text-sm text-gray-700">Settings content.</p>
                                </x-organizers.tab-item>
                            </x-organizers.tabs>
                        </div>
                    </div>
                </div>

                <div class="space-y-3">
                    <x-ui.heading :level="3" size="xl">With Icons</x-ui.heading>
                    <p class="text-sm text-gray-600">Add an <code class="bg-gray-100 px-1 py-0.5 rounded">icon</code> key to each tab in the config. Use Font Awesome icon names (e.g. <code class="bg-gray-100 px-1 py-0.5 rounded">far-home</code>, <code class="bg-gray-100 px-1 py-0.5 rounded">far-user</code>).</p>

                    @set($styleguideTabsWithIcons, [
                        ['id' => 'home', 'label' => 'Home', 'icon' => 'heroicon-o-home'],
                        ['id' => 'profile', 'label' => 'Profile', 'icon' => 'heroicon-o-user'],
                        ['id' => 'settings', 'label' => 'Settings', 'icon' => 'heroicon-o-cog-6-tooth'],
                    ])

                    <x-organizers.tabs :tabs="$styleguideTabsWithIcons" theme-color="primary">
                        <x-organizers.tab-item id="home">
                            <p class="text-sm text-gray-700">Home tab with home icon.</p>
                        </x-organizers.tab-item>
                        <x-organizers.tab-item id="profile">
                            <p class="text-sm text-gray-700">Profile tab with user icon.</p>
                        </x-organizers.tab-item>
                        <x-organizers.tab-item id="settings">
                            <p class="text-sm text-gray-700">Settings tab with gear icon.</p>
                        </x-organizers.tab-item>
                    </x-organizers.tabs>
                </div>

                <div class="space-y-3">
                    <x-ui.heading :level="3" size="xl">Initial Tab</x-ui.heading>
                    <p class="text-sm text-gray-600">Use the <code class="bg-gray-100 px-1 py-0.5 rounded">default-tab</code> prop to open a specific tab on load.</p>

                    <x-organizers.tabs :tabs="$styleguideTabs" default-tab="settings" theme-color="primary">
                        <x-organizers.tab-item id="home">
                            <p class="text-sm text-gray-700">Home content. This tab is not selected by default.</p>
                        </x-organizers.tab-item>
                        <x-organizers.tab-item id="profile">
                            <p class="text-sm text-gray-700">Profile content. This tab is not selected by default.</p>
                        </x-organizers.tab-item>
                        <x-organizers.tab-item id="settings">
                            <p class="text-sm text-gray-700">Settings content. This tab is selected on load via <code class="bg-gray-100 px-1 py-0.5 rounded">default-tab="settings"</code>.</p>
                        </x-organizers.tab-item>
                    </x-organizers.tabs>
                </div>
            </div>
        </x-organizers.container>
    </x-organizers.section>

    <x-organizers.section>
        <x-organizers.container size="6xl">
            @php
                $primaryMenu = [
                    [
                        'label' => 'Main',
                        'items' => [
                            ['label' => 'Dashboard', 'icon' => 'heroicon-o-home', 'link' => ['href' => '#']],
                            ['label' => 'Projects', 'icon' => 'heroicon-o-folder', 'link' => ['href' => '#']],
                            ['label' => 'Calendar', 'icon' => 'heroicon-o-calendar-days', 'link' => ['href' => '#']],
                        ],
                    ],
                    [
                        'label' => 'Teams',
                        'items' => [
                            ['label' => 'Design', 'icon' => 'heroicon-o-square-3-stack-3d', 'link' => ['href' => '#']],
                            ['label' => 'Sales', 'icon' => 'heroicon-o-user', 'link' => ['href' => '#']],
                        ],
                    ],
                    [
                        'items' => [
                            ['label' => 'Help Center', 'icon' => 'heroicon-o-information-circle', 'link' => ['href' => '#']],
                        ],
                    ],
                ];

                $compactMenu = [
                    [
                        'items' => [
                            ['label' => 'Profile', 'icon' => 'heroicon-o-user-circle', 'link' => ['href' => '#']],
                            ['label' => 'Settings', 'icon' => 'heroicon-o-cog-6-tooth', 'link' => ['href' => '#']],
                            ['label' => 'Sign out', 'icon' => 'heroicon-o-arrow-right-on-rectangle', 'link' => ['href' => '#']],
                        ],
                    ],
                ];
            @endphp

            <div class="space-y-6">
                <x-ui.heading :level="2" size="3xl">Dropdown Menu</x-ui.heading>

                <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                    <div class="space-y-3">
                        <x-ui.heading :level="3" size="xl">Default Alignment</x-ui.heading>
                        <p class="text-sm text-gray-600">Trigger uses combobox styling and menu items come from the <code class="bg-gray-100 px-1 py-0.5 rounded">menuItems</code> array.</p>

                        <x-ui.dropdown :menu-items="$primaryMenu" trigger-label="Actions Menu" />
                    </div>

                    <div class="space-y-3">
                        <x-ui.heading :level="3" size="xl">Centered Menu</x-ui.heading>
                        <p class="text-sm text-gray-600">Use the <code class="bg-gray-100 px-1 py-0.5 rounded">align</code> prop to center the dropdown beneath its trigger.</p>

                        <x-ui.dropdown :menu-items="$compactMenu" align="center" trigger-label="Aligned Center" />
                    </div>

                    <div class="space-y-3">
                        <x-ui.heading :level="3" size="xl">Right Alignment</x-ui.heading>
                        <p class="text-sm text-gray-600">Pass <code class="bg-gray-100 px-1 py-0.5 rounded">align="end"</code> when the dropdown should match the right edge of the trigger.</p>

                        <x-ui.dropdown :menu-items="$compactMenu" align="end" trigger-label="Aligned End" />
                    </div>
                </div>

                <div class="space-y-3">
                    <x-ui.heading :level="3" size="xl">Clean Trigger (No Border)</x-ui.heading>
                    <p class="text-sm text-gray-600">Set <code class="bg-gray-100 px-1 py-0.5 rounded">show-border-padding="false"</code> to remove the border and padding from the default trigger button.</p>

                    <x-ui.dropdown :menu-items="$compactMenu" :show-border-padding="false" trigger-label="Account Menu" />
                </div>

                <div class="space-y-3">
                    <x-ui.heading :level="3" size="xl">Custom Trigger &amp; Slot Content</x-ui.heading>
                    <p class="text-sm text-gray-600">Disable the trigger border/padding to wrap the dropdown around buttons and use the default slot to supply fully custom markup.</p>

                    <x-ui.dropdown :menu-items="$compactMenu" :show-border-padding="false">
                        <x-slot name="trigger">
                            <x-ui.button theme-color="primary" theme-type="outline" size="sm" x-on:click="toggle()" x-on:keydown.enter.prevent="openWithKeyboard()" x-on:keydown.space.prevent="openWithKeyboard()">
                                <span>New Item</span>
                                <x-heroicon-o-chevron-down class="size-4 ml-2" />
                            </x-ui.button>
                        </x-slot>

                        <div class="flex flex-col gap-1 py-1.5" role="menu">
                            <div class="px-4 py-2 text-sm text-gray-600">Use the slot to add additional sections, toggles, or descriptive content.</div>
                            <div class="flex items-center justify-between px-4 py-2">
                                <span class="text-sm font-medium text-gray-900">Dark Mode</span>
                                <x-forms.checkbox-radio type="checkbox" size="sm" id="dropdown-darkmode" input-name="dropdown-darkmode" />
                            </div>
                        </div>
                    </x-ui.dropdown>
                </div>
            </div>
        </x-organizers.container>
    </x-organizers.section>

    <x-organizers.section>
        <x-organizers.container size="6xl">
            <x-ui.heading :level="2" size="3xl">Section</x-ui.heading>

            <!-- Theme Colors -->
            <div class="space-y-4">
                <x-ui.heading :level="3" size="xl">Theme Colors</x-ui.heading>
                <div class="space-y-6">
                    <div class="space-y-2">
                        <x-ui.heading :level="4" size="sm">Primary</x-ui.heading>
                        <x-organizers.section theme-color="primary" size="md">
                            <x-organizers.container size="6xl">
                                <div class="border-2 border-dashed border-blue-400 rounded-xl p-8 text-center">
                                    <p class="text-gray-700">Section with primary theme color</p>
                                </div>
                            </x-organizers.container>
                        </x-organizers.section>
                    </div>

                    <div class="space-y-2">
                        <x-ui.heading :level="4" size="sm">Secondary</x-ui.heading>
                        <x-organizers.section theme-color="secondary" size="md">
                            <x-organizers.container size="6xl">
                                <div class="border-2 border-dashed border-blue-400 rounded-xl p-8 text-center">
                                    <p class="text-gray-700">Section with secondary theme color</p>
                                </div>
                            </x-organizers.container>
                        </x-organizers.section>
                    </div>

                    <div class="space-y-2">
                        <x-ui.heading :level="4" size="sm">Dark</x-ui.heading>
                        <x-organizers.section theme-color="dark-gray" class="dark" size="md">
                            <x-organizers.container size="6xl">
                                <div class="border-2 border-dashed border-blue-400 rounded-xl p-8 text-center">
                                    <p class="text-gray-700">Section with dark theme color</p>
                                </div>
                            </x-organizers.container>
                        </x-organizers.section>
                    </div>

                    <div class="space-y-2">
                        <x-ui.heading :level="4" size="sm">Gray</x-ui.heading>
                        <x-organizers.section theme-color="gray" size="md">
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
            <div class="space-y-4">
                <x-ui.heading :level="3" size="xl">Sizes (Padding)</x-ui.heading>
                <div class="space-y-6">
                    <div class="space-y-2">
                        <x-ui.heading :level="4" size="sm">XS (Extra Small)</x-ui.heading>
                        <x-organizers.section size="xs" theme-color="gray">
                            <x-organizers.container size="6xl">
                                <div class="border-2 border-dashed border-blue-400 rounded-xl p-4 text-center">
                                    <p class="text-sm text-gray-700">Extra small padding (py-4)</p>
                                </div>
                            </x-organizers.container>
                        </x-organizers.section>
                    </div>

                    <div class="space-y-2">
                        <x-ui.heading :level="4" size="sm">SM (Small)</x-ui.heading>
                        <x-organizers.section size="sm" theme-color="gray">
                            <x-organizers.container size="6xl">
                                <div class="border-2 border-dashed border-blue-400 rounded-xl p-4 text-center">
                                    <p class="text-sm text-gray-700">Small padding (py-6)</p>
                                </div>
                            </x-organizers.container>
                        </x-organizers.section>
                    </div>

                    <div class="space-y-2">
                        <x-ui.heading :level="4" size="sm">MD (Medium) - Default</x-ui.heading>
                        <x-organizers.section size="md" theme-color="gray">
                            <x-organizers.container size="6xl">
                                <div class="border-2 border-dashed border-blue-400 rounded-xl p-4 text-center">
                                    <p class="text-sm text-gray-700">Medium padding (py-8)</p>
                                </div>
                            </x-organizers.container>
                        </x-organizers.section>
                    </div>

                    <div class="space-y-2">
                        <x-ui.heading :level="4" size="sm">LG (Large)</x-ui.heading>
                        <x-organizers.section size="lg" theme-color="gray">
                            <x-organizers.container size="6xl">
                                <div class="border-2 border-dashed border-blue-400 rounded-xl p-4 text-center">
                                    <p class="text-sm text-gray-700">Large padding (py-12)</p>
                                </div>
                            </x-organizers.container>
                        </x-organizers.section>
                    </div>

                    <div class="space-y-2">
                        <x-ui.heading :level="4" size="sm">XL (Extra Large)</x-ui.heading>
                        <x-organizers.section size="xl" theme-color="gray">
                            <x-organizers.container size="6xl">
                                <div class="border-2 border-dashed border-blue-400 rounded-xl p-4 text-center">
                                    <p class="text-sm text-gray-700">Extra large padding (py-16)</p>
                                </div>
                            </x-organizers.container>
                        </x-organizers.section>
                    </div>

                    <div class="space-y-2">
                        <x-ui.heading :level="4" size="sm">2XL</x-ui.heading>
                        <x-organizers.section size="2xl" theme-color="gray">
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
            <div class="space-y-4">
                <x-ui.heading :level="3" size="xl">Background Images</x-ui.heading>
                <div class="space-y-6">
                    <div class="space-y-2">
                        <x-ui.heading :level="4" size="sm">With Background Image (Cover)</x-ui.heading>
                        <x-organizers.section background-image="https://picsum.photos/1920/800" size="2xl" class="dark" overlay>
                            <x-organizers.container size="6xl">
                                <div class="border-2 border-dashed border-gray-900 rounded-xl p-8 text-center relative z-20">
                                    <p class="text-gray-900 font-semibold">Section with background image and overlay</p>
                                </div>
                            </x-organizers.container>
                        </x-organizers.section>
                    </div>

                    <div class="space-y-2">
                        <x-ui.heading :level="4" size="sm">With Background Image (No Overlay)</x-ui.heading>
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
            <x-ui.heading :level="3" size="xl">Sizes (Max Width)</x-ui.heading>
        </x-organizers.container>

        <!-- Sizes -->
        <div class="space-y-4">
            <div class="space-y-8">
                <div class="space-y-2">
                    <x-organizers.container size="xs">
                        <div class="px-6 py-12 text-center border-2 border-dashed border-gray-500 rounded-xl">
                            <p class="text-sm text-gray-700">Extra small container</p>
                        </div>
                    </x-organizers.container>
                </div>

                <div class="space-y-2">
                    <x-organizers.container size="sm">
                        <div class="px-6 py-12 text-center border-2 border-dashed border-gray-500 rounded-xl">
                            <p class="text-sm text-gray-700">Small container</p>
                        </div>
                    </x-organizers.container>
                </div>

                <div class="space-y-2">
                    <x-organizers.container size="md">
                        <div class="px-6 py-12 text-center border-2 border-dashed border-gray-500 rounded-xl">
                            <p class="text-sm text-gray-700">Medium container</p>
                        </div>
                    </x-organizers.container>
                </div>

                <div class="space-y-2">
                    <x-organizers.container size="lg">
                        <div class="px-6 py-12 text-center border-2 border-dashed border-gray-500 rounded-xl">
                            <p class="text-sm text-gray-700">Large container</p>
                        </div>
                    </x-organizers.container>
                </div>

                <div class="space-y-2">
                    <x-organizers.container size="xl">
                        <div class="px-6 py-12 text-center border-2 border-dashed border-gray-500 rounded-xl">
                            <p class="text-sm text-gray-700">Extra large container</p>
                        </div>
                    </x-organizers.container>
                </div>

                <div class="space-y-2">
                    <x-organizers.container size="2xl">
                        <div class="px-6 py-12 text-center border-2 border-dashed border-gray-500 rounded-xl">
                            <p class="text-sm text-gray-700">2XL container</p>
                        </div>
                    </x-organizers.container>
                </div>

                <div class="space-y-2">
                    <x-organizers.container size="3xl">
                        <div class="px-6 py-12 text-center border-2 border-dashed border-gray-500 rounded-xl">
                            <p class="text-sm text-gray-700">3XL container</p>
                        </div>
                    </x-organizers.container>
                </div>

                <div class="space-y-2">
                    <x-organizers.container size="4xl">
                        <div class="px-6 py-12 text-center border-2 border-dashed border-gray-500 rounded-xl">
                            <p class="text-sm text-gray-700">4XL container</p>
                        </div>
                    </x-organizers.container>
                </div>

                <div class="space-y-2">
                    <x-organizers.container size="5xl">
                        <div class="px-6 py-12 text-center border-2 border-dashed border-gray-500 rounded-xl">
                            <p class="text-sm text-gray-700">5XL container</p>
                        </div>
                    </x-organizers.container>
                </div>

                <div class="space-y-2">
                    <x-organizers.container size="6xl">
                        <div class="px-6 py-12 text-center border-2 border-dashed border-gray-500 rounded-xl">
                            <p class="text-sm text-gray-700">6XL container</p>
                        </div>
                    </x-organizers.container>
                </div>

                <div class="space-y-2">
                    <x-organizers.container size="7xl">
                        <div class="px-6 py-12 text-center border-2 border-dashed border-gray-500 rounded-xl">
                            <p class="text-sm text-gray-700">7XL container (default)</p>
                        </div>
                    </x-organizers.container>
                </div>

                <div class="space-y-2">
                    <x-organizers.container size="8xl">
                        <div class="px-6 py-12 text-center border-2 border-dashed border-gray-500 rounded-xl">
                            <p class="text-sm text-gray-700">8XL container</p>
                        </div>
                    </x-organizers.container>
                </div>

                <div class="space-y-2">
                    <x-organizers.container fluid>
                        <div class="px-6 py-12 text-center border-2 border-dashed border-gray-500 rounded-xl">
                            <p class="text-sm text-gray-700">Fluid container (full width with padding)</p>
                        </div>
                    </x-organizers.container>
                </div>
            </div>
        </div>

        <!-- Text Alignment -->
        <x-organizers.container size="6xl">
            <x-ui.heading :level="3" size="xl">Text Alignment</x-ui.heading>
            <div class="space-y-6">
                <div class="space-y-2">
                    <x-ui.heading :level="4" size="sm">Left</x-ui.heading>
                    
                    <x-organizers.container size="6xl" text-align="left" class="border-2 border-dashed border-gray-500 rounded-xl">
                        <div class="py-6">
                            <p class="text-sm text-gray-700">Container with left-aligned text</p>
                        </div>
                    </x-organizers.container>
                </div>

                <div class="space-y-2">
                    <x-ui.heading :level="4" size="sm">Center</x-ui.heading>
                    
                    <x-organizers.container size="6xl" text-align="center" class="border-2 border-dashed border-gray-500 rounded-xl">
                        <div class="py-6">
                            <p class="text-sm text-gray-700">Container with center-aligned text</p>
                        </div>
                    </x-organizers.container>
                </div>

                <div class="space-y-2">
                    <x-ui.heading :level="4" size="sm">Right</x-ui.heading>
                    
                    <x-organizers.container size="6xl" text-align="right" class="border-2 border-dashed border-gray-500 rounded-xl">
                        <div class="py-6">
                            <p class="text-sm text-gray-700">Container with right-aligned text</p>
                        </div>
                    </x-organizers.container>
                </div>

                <div class="space-y-2">
                    <x-ui.heading :level="4" size="sm">Justify</x-ui.heading>
                    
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
            <x-ui.heading :level="3" size="xl">Vertical Spacing</x-ui.heading>
            <div class="space-y-6">
                <div class="space-y-2">
                    <x-ui.heading :level="4" size="sm">No Vertical Spacing</x-ui.heading>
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

                <div class="space-y-2">
                    <x-ui.heading :level="4" size="sm">Vertical Spacing 2</x-ui.heading>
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

                <div class="space-y-2">
                    <x-ui.heading :level="4" size="sm">Vertical Spacing 4</x-ui.heading>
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

                <div class="space-y-2">
                    <x-ui.heading :level="4" size="sm">Vertical Spacing 6 (Default)</x-ui.heading>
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
            <x-ui.heading :level="3" size="xl">Flexbox Alignment</x-ui.heading>
            <p class="text-sm text-gray-600 mb-4">Note: Container justify/align props require adding <code class="bg-gray-100 px-1 py-0.5 rounded">flex</code> class manually.</p>
            <div class="space-y-6">
                <div class="space-y-2">
                    <x-ui.heading :level="4" size="sm">Justify: Start</x-ui.heading>
                    <x-organizers.container size="6xl" justify="start" :vertical-spacing="0" class="border-2 border-dashed border-gray-500 rounded-xl">
                        <div class="border-2 border-dashed border-blue-400 rounded-xl p-4">
                            <p class="text-sm text-gray-700">Item 1</p>
                        </div>
                        <div class="border-2 border-dashed border-blue-400 rounded-xl p-4">
                            <p class="text-sm text-gray-700">Item 2</p>
                        </div>
                    </x-organizers.container>
                </div>

                <div class="space-y-2">
                    <x-ui.heading :level="4" size="sm">Justify: Center</x-ui.heading>
                    <x-organizers.container size="6xl" justify="center" :vertical-spacing="0" class="border-2 border-dashed border-gray-500 rounded-xl">
                        <div class="border-2 border-dashed border-blue-400 rounded-xl p-4">
                            <p class="text-sm text-gray-700">Item 1</p>
                        </div>
                        <div class="border-2 border-dashed border-blue-400 rounded-xl p-4">
                            <p class="text-sm text-gray-700">Item 2</p>
                        </div>
                    </x-organizers.container>
                </div>

                <div class="space-y-2">
                    <x-ui.heading :level="4" size="sm">Justify: End</x-ui.heading>
                    <x-organizers.container size="6xl" justify="end" :vertical-spacing="0" class="border-2 border-dashed border-gray-500 rounded-xl">
                        <div class="border-2 border-dashed border-blue-400 rounded-xl p-4">
                            <p class="text-sm text-gray-700">Item 1</p>
                        </div>
                        <div class="border-2 border-dashed border-blue-400 rounded-xl p-4">
                            <p class="text-sm text-gray-700">Item 2</p>
                        </div>
                    </x-organizers.container>
                </div>

                <div class="space-y-2">
                    <x-ui.heading :level="4" size="sm">Justify: Between</x-ui.heading>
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
            <x-ui.heading :level="2" size="3xl">Grid</x-ui.heading>

            <!-- Default 12-Column Grid -->
            <div class="space-y-6">
                <div class="space-y-3">
                    <x-ui.heading :level="3" size="xl">Default 12-Column Grid</x-ui.heading>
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
                    <x-ui.heading :level="3" size="xl">Custom Column Counts</x-ui.heading>
                    <p class="text-sm text-gray-600">You can specify a custom number of columns. Child elements will automatically be sized relative to the grid.</p>
                </div>
                <div class="space-y-8">
                    <div class="space-y-2">
                        <x-ui.heading :level="4" size="sm">6-Column Grid</x-ui.heading>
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

                    <div class="space-y-2">
                        <x-ui.heading :level="4" size="sm">4-Column Grid</x-ui.heading>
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

                    <div class="space-y-2">
                        <x-ui.heading :level="4" size="sm">3-Column Grid</x-ui.heading>
                        <x-organizers.grid cols="3" cols-md="" gap="4">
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
                    <x-ui.heading :level="3" size="xl">Responsive Column Counts</x-ui.heading>
                    <p class="text-sm text-gray-600">Change the number of columns at different breakpoints.</p>
                </div>
                <x-organizers.grid cols="1" cols-md="3" cols-lg="6" gap="4">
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
                    <x-ui.heading :level="3" size="xl">Gap Variations</x-ui.heading>
                    <p class="text-sm text-gray-600">Control the spacing between grid items.</p>
                </div>
                
                <div class="space-y-8">
                    <div class="space-y-2">
                        <x-ui.heading :level="4" size="sm">Gap 2 (Small)</x-ui.heading>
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

                    <div class="space-y-2">
                        <x-ui.heading :level="4" size="sm">Gap 4 (Default)</x-ui.heading>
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

                    <div class="space-y-2">
                        <x-ui.heading :level="4" size="sm">Gap 8 (Large)</x-ui.heading>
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
                    <x-ui.heading :level="3" size="xl">GridColumn Size Examples</x-ui.heading>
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
                    <x-ui.heading :level="3" size="xl">GridColumn Start Examples (Offset)</x-ui.heading>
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
                    <x-ui.heading :level="3" size="xl">Responsive GridColumn Sizes</x-ui.heading>
                    <p class="text-sm text-gray-600">Change column spans at different breakpoints.</p>
                </div>
                <x-organizers.grid gap="4">
                    <x-organizers.grid-column size="12" size-md="6" size-lg="4">
                        <div class="p-4 border-2 border-dashed border-cyan-400 rounded-xl text-center text-sm text-gray-700">Full on mobile, half on md, 1/3 on lg</div>
                    </x-organizers.grid-column>
                    <x-organizers.grid-column size="12" size-md="6" size-lg="4">
                        <div class="p-4 border-2 border-dashed border-cyan-400 rounded-xl text-center text-sm text-gray-700">Full on mobile, half on md, 1/3 on lg</div>
                    </x-organizers.grid-column>
                    <x-organizers.grid-column size="12" size-md="12" size-lg="4">
                        <div class="p-4 border-2 border-dashed border-cyan-400 rounded-xl text-center text-sm text-gray-700">Full on mobile and md, 1/3 on lg</div>
                    </x-organizers.grid-column>
                </x-organizers.grid>
            </div>

            <!-- Align Examples -->
            <div class="space-y-6">
                <div class="space-y-3">
                    <x-ui.heading :level="3" size="xl">Align Examples</x-ui.heading>
                    <p class="text-sm text-gray-600">Control vertical alignment of grid items within their grid cells.</p>
                </div>
                <div class="space-y-8">
                    <div class="space-y-2">
                        <x-ui.heading :level="4" size="sm">Align: Start (Default)</x-ui.heading>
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

                    <div class="space-y-2">
                        <x-ui.heading :level="4" size="sm">Align: Center</x-ui.heading>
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

                    <div class="space-y-2">
                        <x-ui.heading :level="4" size="sm">Align: End</x-ui.heading>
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

                    <div class="space-y-2">
                        <x-ui.heading :level="4" size="sm">Align: Stretch</x-ui.heading>
                        <x-organizers.grid gap="4" align="stretch">
                            <x-organizers.grid-column size="4">
                                <div class="p-8 border-2 border-dashed border-purple-400 rounded-xl text-center text-sm text-gray-700 h-full">Tall Item</div>
                            </x-organizers.grid-column>
                            <x-organizers.grid-column size="4">
                                <div class="p-4 border-2 border-dashed border-purple-400 rounded-xl text-center text-sm text-gray-700 h-full">Short Item</div>
                            </x-organizers.grid-column>
                            <x-organizers.grid-column size="4">
                                <div class="p-6 border-2 border-dashed border-purple-400 rounded-xl text-center text-sm text-gray-700 h-full">Medium Item</div>
                            </x-organizers.grid-column>
                        </x-organizers.grid>
                    </div>

                    <div class="space-y-2">
                        <x-ui.heading :level="4" size="sm">Align: Baseline</x-ui.heading>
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
                    <x-ui.heading :level="3" size="xl">Order Examples</x-ui.heading>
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

    <x-organizers.section>
        <x-organizers.container size="6xl">
            <x-ui.heading :level="2" size="3xl">Card</x-ui.heading>

            <!-- Basic Card Examples -->
            <div class="space-y-6">
                <div class="space-y-3">
                    <x-ui.heading :level="3" size="xl">Basic Examples</x-ui.heading>
                    <p class="text-sm text-gray-600">Card component with different slot combinations.</p>
                </div>

                <x-organizers.grid cols="1" cols-md="2" cols-lg="3" gap="4">
                    <x-organizers.grid-column>
                        <x-content.card>
                            <p class="text-gray-700">Basic card with body only. This is the default slot content.</p>
                        </x-content.card>
                    </x-organizers.grid-column>


                </x-organizers.grid>
            </div>

            <!-- Theme Colors -->
            <div class="space-y-6">
                <div class="space-y-3">
                    <x-ui.heading :level="3" size="xl">Theme Colors</x-ui.heading>
                    <p class="text-sm text-gray-600">Card component with different theme color variants.</p>
                </div>

                <x-organizers.grid cols="1" cols-md="2" cols-lg="3" gap="4">
                    <x-organizers.grid-column>
                        <x-content.card theme-color="primary">
                            <x-slot name="header">
                                <x-ui.heading :level="4" size="sm">Primary Card</x-ui.heading>
                            </x-slot>
                            <p class="text-gray-700">Card with primary theme color background.</p>
                        </x-content.card>
                    </x-organizers.grid-column>

                    <x-organizers.grid-column>
                        <x-content.card theme-color="secondary">
                            <x-slot name="header">
                                <x-ui.heading :level="4" size="sm">Secondary Card</x-ui.heading>
                            </x-slot>
                            <p class="text-gray-700">Card with secondary theme color background.</p>
                        </x-content.card>
                    </x-organizers.grid-column>

                    <x-organizers.grid-column>
                        <x-content.card theme-color="green">
                            <x-slot name="header">
                                <x-ui.heading :level="4" size="sm">Green Card</x-ui.heading>
                            </x-slot>
                            <p class="text-gray-700">Card with green theme color background.</p>
                        </x-content.card>
                    </x-organizers.grid-column>

                    <x-organizers.grid-column>
                        <x-content.card theme-color="orange">
                            <x-slot name="header">
                                <x-ui.heading :level="4" size="sm">Orange Card</x-ui.heading>
                            </x-slot>
                            <p class="text-gray-700">Card with orange theme color background.</p>
                        </x-content.card>
                    </x-organizers.grid-column>

                    <x-organizers.grid-column>
                        <x-content.card theme-color="red">
                            <x-slot name="header">
                                <x-ui.heading :level="4" size="sm">Red Card</x-ui.heading>
                            </x-slot>
                            <p class="text-gray-700">Card with red theme color background.</p>
                        </x-content.card>
                    </x-organizers.grid-column>

                    <x-organizers.grid-column>
                        <x-content.card theme-color="blue">
                            <x-slot name="header">
                                <x-ui.heading :level="4" size="sm">Blue Card</x-ui.heading>
                            </x-slot>
                            <p class="text-gray-700">Card with blue theme color background.</p>
                        </x-content.card>
                    </x-organizers.grid-column>
                </x-organizers.grid>
            </div>

            <!-- Image Aspect Ratios -->
            <div class="space-y-6">
                <div class="space-y-3">
                    <x-ui.heading :level="3" size="xl">Image Aspect Ratios</x-ui.heading>
                    <p class="text-sm text-gray-600">Card component with different image aspect ratios.</p>
                </div>

                <x-organizers.grid cols="1" cols-md="2" cols-lg="4" gap="4">
                    <x-organizers.grid-column>
                        <x-content.card image-aspect-ratio="square">
                            <x-slot name="image">
                                <img src="https://picsum.photos/600/600?random=3" alt="Square image" class="w-full h-full object-cover" />
                            </x-slot>
                            <p class="text-gray-700">Square aspect ratio (1:1)</p>
                        </x-content.card>
                    </x-organizers.grid-column>

                    <x-organizers.grid-column>
                        <x-content.card image-aspect-ratio="landscape">
                            <x-slot name="image">
                                <img src="https://picsum.photos/800/450?random=4" alt="Landscape image" class="w-full h-full object-cover" />
                            </x-slot>
                            <p class="text-gray-700">Landscape aspect ratio (16:9)</p>
                        </x-content.card>
                    </x-organizers.grid-column>

                    <x-organizers.grid-column>
                        <x-content.card image-aspect-ratio="portrait">
                            <x-slot name="image">
                                <img src="https://picsum.photos/600/800?random=5" alt="Portrait image" class="w-full h-full object-cover" />
                            </x-slot>
                            <p class="text-gray-700">Portrait aspect ratio (4:3)</p>
                        </x-content.card>
                    </x-organizers.grid-column>

                    <x-organizers.grid-column>
                        <x-content.card image-aspect-ratio="wide">
                            <x-slot name="image">
                                <img src="https://picsum.photos/840/360?random=6" alt="Wide image" class="w-full h-full object-cover" />
                            </x-slot>
                            <p class="text-gray-700">Wide aspect ratio (21:9)</p>
                        </x-content.card>
                    </x-organizers.grid-column>
                </x-organizers.grid>
            </div>

            <!-- Stretch Example -->
            <div class="space-y-6">
                <div class="space-y-3">
                    <x-ui.heading :level="3" size="xl">Stretch in Columns</x-ui.heading>
                    <p class="text-sm text-gray-600">Cards with stretch prop set to true will fill the full height in column layouts.</p>
                </div>

                <x-organizers.grid cols="1" cols-md="3" gap="4">
                    <x-organizers.grid-column>
                        <x-content.card stretch>
                            <x-slot name="header">
                                <x-ui.heading :level="4" size="sm">Stretched Card</x-ui.heading>
                            </x-slot>
                            <p class="text-gray-700">This card has the stretch prop enabled, so it will fill the full height of its container.</p>
                            <x-slot name="footer">
                                <x-ui.button size="sm" theme-color="primary">Action</x-ui.button>
                            </x-slot>
                        </x-content.card>
                    </x-organizers.grid-column>

                    <x-organizers.grid-column>
                        <x-content.card stretch theme-color="primary">
                            <x-slot name="header">
                                <x-ui.heading :level="4" size="sm">Stretched Primary</x-ui.heading>
                            </x-slot>
                            <p class="text-gray-700">This card also stretches to match the height of the tallest card in the row.</p>
                            <x-slot name="footer">
                                <x-ui.button size="sm" theme-type="outline">Action</x-ui.button>
                            </x-slot>
                        </x-content.card>
                    </x-organizers.grid-column>

                    <x-organizers.grid-column>
                        <x-content.card stretch theme-color="green">
                            <x-slot name="header">
                                <x-ui.heading :level="4" size="sm">Stretched Green</x-ui.heading>
                            </x-slot>
                            <p class="text-gray-700">All three cards in this row have the same height because they all have stretch enabled.</p>
                            <x-slot name="footer">
                                <x-ui.button size="sm" theme-color="success">Action</x-ui.button>
                            </x-slot>
                        </x-content.card>
                    </x-organizers.grid-column>
                </x-organizers.grid>
            </div>

            <!-- Stretched Link Examples -->
            <div class="space-y-6">
                <div class="space-y-3">
                    <x-ui.heading :level="3" size="xl">Stretched Links</x-ui.heading>
                    <p class="text-sm text-gray-600">Cards can have stretched links via the after slot, or buttons/links in slots can be stretched.</p>
                </div>

                <x-organizers.grid cols="1" cols-md="2" cols-lg="3" gap="4">
                    <x-organizers.grid-column>
                        <x-content.card clickable>
                            <x-slot name="image">
                                <img src="https://picsum.photos/800/600?random=31" alt="Card image" class="w-full h-full object-cover" />
                            </x-slot>
                            <x-ui.heading :level="4" size="lg">Card with Stretched Link</x-ui.heading>
                            <p class="text-gray-700 ">This card has a stretched link via the after slot that covers the entire card.</p>
                            <x-slot name="after">
                                <a href="https://example.com" class="absolute inset-0" aria-label="View card"></a>
                            </x-slot>
                        </x-content.card>
                    </x-organizers.grid-column>

                    <x-organizers.grid-column>
                        <x-content.card clickable>
                            <x-slot name="image">
                                <img src="https://picsum.photos/800/600?random=32" alt="Card image" class="w-full h-full object-cover" />
                            </x-slot>
                            <x-ui.heading :level="4" size="lg">Stretched Link Example</x-ui.heading>
                            <p class="text-gray-700 ">Another card with stretched link overlay covering the entire card.</p>
                            <x-slot name="after">
                                <a href="https://example.com" class="absolute inset-0" aria-label="View card"></a>
                            </x-slot>
                        </x-content.card>
                    </x-organizers.grid-column>

                    <x-organizers.grid-column>
                        <x-content.card clickable>
                            <x-slot name="image">
                                <img src="https://picsum.photos/800/600?random=33" alt="Card image" class="w-full h-full object-cover" />
                            </x-slot>
                            <x-ui.heading :level="4" size="lg">Link Overlay Card</x-ui.heading>
                            <p class="text-gray-700 ">Third example of card with stretched link via after slot.</p>
                            <x-slot name="after">
                                <a href="https://example.com" class="absolute inset-0" aria-label="View card"></a>
                            </x-slot>
                        </x-content.card>
                    </x-organizers.grid-column>
                </x-organizers.grid>

                <x-organizers.grid cols="1" cols-md="2" cols-lg="3" gap="4">
                    <x-organizers.grid-column>
                        <x-content.card clickable theme-color="primary">
                            <x-slot name="image">
                                <img src="https://picsum.photos/800/600?random=34" alt="Card image" class="w-full h-full object-cover" />
                            </x-slot>
                            <x-ui.heading :level="4" size="lg">Primary with Link</x-ui.heading>
                            <p class="text-gray-700 ">Card with primary theme color and stretched link overlay.</p>
                            <x-slot name="after">
                                <a href="https://example.com" class="absolute inset-0" aria-label="View card"></a>
                            </x-slot>
                        </x-content.card>
                    </x-organizers.grid-column>

                    <x-organizers.grid-column>
                        <x-content.card clickable theme-color="primary">
                            <x-slot name="image">
                                <img src="https://picsum.photos/800/600?random=35" alt="Card image" class="w-full h-full object-cover" />
                            </x-slot>
                            <x-ui.heading :level="4" size="lg">Primary Link Card</x-ui.heading>
                            <p class="text-gray-700 ">Another primary themed card with stretched link.</p>
                            <x-slot name="after">
                                <a href="https://example.com" class="absolute inset-0" aria-label="View card"></a>
                            </x-slot>
                        </x-content.card>
                    </x-organizers.grid-column>

                    <x-organizers.grid-column>
                        <x-content.card clickable theme-color="primary">
                            <x-slot name="image">
                                <img src="https://picsum.photos/800/600?random=36" alt="Card image" class="w-full h-full object-cover" />
                            </x-slot>
                            <x-ui.heading :level="4" size="lg">Primary Stretched Link</x-ui.heading>
                            <p class="text-gray-700 ">Third primary themed card with stretched link example.</p>
                            <x-slot name="after">
                                <a href="https://example.com" class="absolute inset-0" aria-label="View card"></a>
                            </x-slot>
                        </x-content.card>
                    </x-organizers.grid-column>
                </x-organizers.grid>
            </div>
        </x-organizers.container>
    </x-organizers.section>

    <x-organizers.section>
        <x-organizers.container>
            <x-ui.heading :level="2" size="3xl">Image Card</x-ui.heading>

            <!-- Basic Image Card Examples -->
            <div class="space-y-6">
                <div class="space-y-3">
                    <x-ui.heading :level="3" size="xl">Basic Examples</x-ui.heading>
                    <p class="text-sm text-gray-600">Image card component with image positioned behind the content as a background.</p>
                </div>

                <x-organizers.grid cols="1" cols-md="2" cols-lg="3" gap="4">
                    <x-organizers.grid-column>
                        <x-content.image-card>
                            <x-slot name="image">
                                <img src="https://picsum.photos/800/600?random=100" alt="Card image" class="w-full h-full object-cover" />
                            </x-slot>

                            <x-ui.heading :level="4" size="lg">Basic Image Card</x-ui.heading>
                            <p class="line-clamp-2">Image positioned behind the content as a background.</p>
                        </x-content.image-card>
                    </x-organizers.grid-column>

                    <x-organizers.grid-column>
                        <x-content.image-card>
                            <x-slot name="image">
                                <img src="https://picsum.photos/800/600?random=101" alt="Card image" class="w-full h-full object-cover" />
                            </x-slot>

                            <x-ui.heading :level="4" size="lg">Image Background</x-ui.heading>
                            <p class="line-clamp-2">Content appears above the background image with proper z-index layering.</p>
                        </x-content.image-card>
                    </x-organizers.grid-column>

                    <x-organizers.grid-column>
                        <x-content.image-card>
                            <x-slot name="image">
                                <img src="https://picsum.photos/800/600?random=102" alt="Card image" class="w-full h-full object-cover" />
                            </x-slot>
                            
                            <x-ui.heading :level="4" size="lg">No Header/Footer</x-ui.heading>
                            <p class="line-clamp-2">Image card only has body content, no header or footer slots.</p>
                        </x-content.image-card>
                    </x-organizers.grid-column>
                </x-organizers.grid>
            </div>

            <!-- Stretched Links -->
            <div class="space-y-6">
                <div class="space-y-3">
                    <x-ui.heading :level="3" size="xl">Stretched Links</x-ui.heading>
                    <p class="text-sm text-gray-600">Image cards can have stretched links via the after slot.</p>
                </div>

                <x-organizers.grid cols="1" cols-md="2" cols-lg="3" gap="4">
                    <x-organizers.grid-column>
                        <x-content.image-card>
                            <x-slot name="image">
                                <img src="https://picsum.photos/800/600?random=107" alt="Card image" class="w-full h-full object-cover" />
                            </x-slot>

                            <x-ui.heading :level="4" size="lg">Image Card with Stretched Link</x-ui.heading>
                            
                            <p class="line-clamp-2">This image card has a stretched link via the after slot that covers the entire card.</p>
                            
                            <x-slot name="after">
                                <a href="https://example.com" class="pointer-events-auto rounded-lg absolute inset-0 z-20 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-inset focus-visible:ring-primary-200" aria-label="View card"></a>
                            </x-slot>
                        </x-content.image-card>
                    </x-organizers.grid-column>

                    <x-organizers.grid-column>
                        <x-content.image-card>
                            <x-slot name="image">
                                <img src="https://picsum.photos/800/600?random=108" alt="Card image" class="w-full h-full object-cover" />
                            </x-slot>

                            <x-ui.heading :level="4" size="lg">Stretched Link Example</x-ui.heading>
                            
                            <p class="line-clamp-2">Another image card with stretched link overlay covering the entire component.</p>
                            
                            <x-slot name="after">
                                <a href="https://example.com" class="pointer-events-auto rounded-lg absolute inset-0 z-20 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-inset focus-visible:ring-primary-200" aria-label="View card"></a>
                            </x-slot>
                        </x-content.image-card>
                    </x-organizers.grid-column>

                    <x-organizers.grid-column>
                        <x-content.image-card>
                            <x-slot name="image">
                                <img src="https://picsum.photos/800/600?random=109" alt="Card image" class="w-full h-full object-cover" />
                            </x-slot>
                            
                            <x-ui.heading :level="4" size="lg">Link Overlay Image Card</x-ui.heading>
                            
                            <p class="line-clamp-2">Third example of image card with stretched link via after slot.</p>
                            
                            <x-slot name="after">
                                <a href="https://example.com" class="pointer-events-auto rounded-lg absolute inset-0 z-20 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-inset focus-visible:ring-primary-200" aria-label="View card"></a>
                            </x-slot>
                        </x-content.image-card>
                    </x-organizers.grid-column>
                </x-organizers.grid>
            </div>

            <!-- Clickable with Image Zoom -->
            <div class="space-y-6">
                <div class="space-y-3">
                    <x-ui.heading :level="3" size="xl">Clickable with Image Zoom</x-ui.heading>
                    <p class="text-sm text-gray-600">When clickable is enabled, the image zooms on hover instead of scaling the entire card.</p>
                </div>

                <x-organizers.grid cols="1" cols-md="2" cols-lg="3" gap="4">
                    <x-organizers.grid-column>
                        <x-content.image-card clickable>
                            <x-slot name="image">
                                <img src="https://picsum.photos/800/600?random=110" alt="Card image" class="w-full h-full object-cover" />
                            </x-slot>

                            <x-ui.heading :level="4" size="lg">Clickable Image Card</x-ui.heading>
                            
                            <p class="line-clamp-2">Hover to see the image zoom effect. The card itself doesn't scale.</p>
                        </x-content.image-card>
                    </x-organizers.grid-column>

                    <x-organizers.grid-column>
                        <x-content.image-card clickable>
                            <x-slot name="image">
                                <img src="https://picsum.photos/800/600?random=111" alt="Card image" class="w-full h-full object-cover" />
                            </x-slot>

                            <x-ui.heading :level="4" size="lg">Image Zoom Effect</x-ui.heading>
                            
                            <p class="line-clamp-2">The background image scales up on hover while the card container stays the same size.</p>
                        </x-content.image-card>
                    </x-organizers.grid-column>

                    <x-organizers.grid-column>
                        <x-content.image-card clickable>
                            <x-slot name="image">
                                <img src="https://picsum.photos/800/600?random=112" alt="Card image" class="w-full h-full object-cover" />
                            </x-slot>

                            <x-ui.heading :level="4" size="lg">Smooth Transition</x-ui.heading>
                            
                            <p class="line-clamp-2">The zoom effect uses a smooth transition for a polished user experience.</p>
                        </x-content.image-card>
                    </x-organizers.grid-column>
                </x-organizers.grid>
            </div>

            <!-- Stretch Example -->
            <div class="space-y-6">
                <div class="space-y-3">
                    <x-ui.heading :level="3" size="xl">Stretch in Columns</x-ui.heading>
                    <p class="text-sm text-gray-600">Image cards with stretch prop set to true will fill the full height in column layouts.</p>
                </div>

                <x-organizers.grid cols="1" cols-md="3" gap="4">
                    <x-organizers.grid-column>
                        <x-content.image-card stretch>
                            <x-slot name="image">
                                <img src="https://picsum.photos/800/600?random=113" alt="Card image" class="w-full h-full object-cover" />
                            </x-slot>

                            <x-ui.heading :level="4" size="lg">Stretched Image Card</x-ui.heading>
                            
                            <p class="line-clamp-2">This image card has the stretch prop enabled, so it will fill the full height of its container.</p>
                        </x-content.image-card>
                    </x-organizers.grid-column>

                    <x-organizers.grid-column>
                        <x-content.image-card stretch>
                            <x-slot name="image">
                                <img src="https://picsum.photos/800/600?random=114" alt="Card image" class="w-full h-full object-cover" />
                            </x-slot>

                            <x-ui.heading :level="4" size="lg">Stretched Image Card</x-ui.heading>
                            
                            <p class="line-clamp-2">This image card also stretches to match the height of the tallest card in the row. All three cards have the same height.</p>
                        </x-content.image-card>
                    </x-organizers.grid-column>

                    <x-organizers.grid-column>
                        <x-content.image-card stretch>
                            <x-slot name="image">
                                <img src="https://picsum.photos/800/600?random=115" alt="Card image" class="w-full h-full object-cover" />
                            </x-slot>

                            <x-ui.heading :level="4" size="lg">Stretched Image Card</x-ui.heading>
                            
                            <p class="line-clamp-2">All three cards in this row have the same height because they all have stretch enabled.</p>
                        </x-content.image-card>
                    </x-organizers.grid-column>
                </x-organizers.grid>
            </div>
        </x-organizers.container>
    </x-organizers.section>

    <x-organizers.section>
        <x-organizers.container>
            <x-ui.heading :level="2" size="3xl">Video</x-ui.heading>

            <!-- Primary Mode (main content with native controls) -->
            <div class="space-y-6">
                <div class="space-y-3">
                    <x-ui.heading :level="3" size="xl">Primary Mode</x-ui.heading>
                    <p class="text-sm text-gray-600">Video as main content with native controls. No overlay or custom play button.</p>
                </div>

                <x-organizers.grid cols="1" cols-md="2" gap="4">
                    <x-organizers.grid-column>
                        <div class="space-y-2">
                            <span class="text-xs font-mono text-gray-500">MP4 (WordPress media ID)</span>
                            <x-content.video src="https://lorem.video/720p" aspect-ratio="video" poster="https://picsum.photos/800/600?random=116"></x-content.video>
                        </div>
                    </x-organizers.grid-column>

                    <x-organizers.grid-column>
                        <div class="space-y-2">
                            <span class="text-xs font-mono text-gray-500">YouTube (video ID)</span>
                            <x-content.video src="dQw4w9WgXcQ" aspect-ratio="video"></x-content.video>
                        </div>
                    </x-organizers.grid-column>
                </x-organizers.grid>
            </div>

            <!-- Background Mode -->
            <div class="space-y-6">
                <div class="space-y-3">
                    <x-ui.heading :level="3" size="xl">Background Mode</x-ui.heading>
                    <p class="text-sm text-gray-600">Full-bleed video with overlay, slot content, and custom play/pause button.</p>
                </div>

                <x-organizers.grid cols="1" cols-md="2" gap="4">
                    <x-organizers.grid-column>
                        <div class="space-y-2">
                            <span class="text-xs font-mono text-gray-500">MP4 with overlay, autoplay</span>
                            <x-content.video src="https://lorem.video/720p" :background="true" overlay="default" aspect-ratio="video" autoplay>
                                <div class="space-y-2 text-center">
                                    <x-ui.heading :level="4" size="2xl">Background Video</x-ui.heading>
                                    <p>MP4 with overlay and custom play/pause control.</p>
                                </div>
                            </x-content.video>
                        </div>
                    </x-organizers.grid-column>

                    <x-organizers.grid-column>
                        <div class="space-y-2">
                            <span class="text-xs font-mono text-gray-500">YouTube with overlay</span>
                            <x-content.video src="dQw4w9WgXcQ" :background="true" overlay="default" aspect-ratio="video">
                                <div class="space-y-2 text-center">
                                    <x-ui.heading :level="4" size="2xl">YouTube Background</x-ui.heading>
                                    <p>YouTube with overlay and custom play/pause control.</p>
                                </div>
                            </x-content.video>
                        </div>
                    </x-organizers.grid-column>
                </x-organizers.grid>
            </div>

            <!-- Aspect Ratios -->
            <div class="space-y-6">
                <div class="space-y-3">
                    <x-ui.heading :level="3" size="xl">Aspect Ratios</x-ui.heading>
                    <p class="text-sm text-gray-600">Video component with different aspect ratio variants.</p>
                </div>

                <x-organizers.grid cols="1" cols-md="3" gap="4">
                    <x-organizers.grid-column>
                        <div class="space-y-2">
                            <span class="text-xs font-mono text-gray-500">16:9 (video)</span>
                            <x-content.video src="dQw4w9WgXcQ" aspect-ratio="video"></x-content.video>
                        </div>
                    </x-organizers.grid-column>

                    <x-organizers.grid-column>
                        <div class="space-y-2">
                            <span class="text-xs font-mono text-gray-500">4:3</span>
                            <x-content.video src="dQw4w9WgXcQ" aspect-ratio="4/3"></x-content.video>
                        </div>
                    </x-organizers.grid-column>

                    <x-organizers.grid-column>
                        <div class="space-y-2">
                            <span class="text-xs font-mono text-gray-500">Square</span>
                            <x-content.video src="dQw4w9WgXcQ" aspect-ratio="square"></x-content.video>
                        </div>
                    </x-organizers.grid-column>
                </x-organizers.grid>
            </div>

            <!-- YouTube from URL -->
            <div class="space-y-6">
                <div class="space-y-3">
                    <x-ui.heading :level="3" size="xl">YouTube from URL</x-ui.heading>
                    <p class="text-sm text-gray-600">YouTube videos can be loaded from full URLs (youtube.com/watch?v=..., youtu.be/...) in addition to the 11-character ID.</p>
                </div>

                <x-organizers.grid cols="1" cols-md="2" gap="4">
                    <x-organizers.grid-column>
                        <div class="space-y-2">
                            <span class="text-xs font-mono text-gray-500">src with URL</span>
                            <x-content.video src="https://www.youtube.com/watch?v=dQw4w9WgXcQ" aspect-ratio="video"></x-content.video>
                        </div>
                    </x-organizers.grid-column>

                    <x-organizers.grid-column>
                        <div class="space-y-2">
                            <span class="text-xs font-mono text-gray-500">youtu.be short link</span>
                            <x-content.video src="https://youtu.be/dQw4w9WgXcQ" aspect-ratio="video"></x-content.video>
                        </div>
                    </x-organizers.grid-column>
                </x-organizers.grid>
            </div>
        </x-organizers.container>
    </x-organizers.section>

    <x-organizers.section>
        <x-organizers.container size="6xl">
            <x-ui.heading :level="2" size="3xl">Media</x-ui.heading>

            <!-- Basic Media Examples -->
            <div class="space-y-6">
                <div class="space-y-3">
                    <x-ui.heading :level="3" size="xl">Basic Examples</x-ui.heading>
                    <p class="text-sm text-gray-600">Media component with image and body slots.</p>
                </div>

                <x-organizers.grid cols="1" cols-md="2" gap="4">
                    <x-organizers.grid-column>
                        <x-content.media>
                            <x-slot name="image">
                                <img src="https://picsum.photos/300/300?random=7" alt="Media image" class="w-full h-auto rounded-xl" />
                            </x-slot>
                            <div class="space-y-1">
                                <x-ui.heading :level="4" size="lg">Media Card with Left Image</x-ui.heading>
                                <p class="text-gray-700 ">Default unboxed card with rounded image. The image adapts to its natural size.</p>
                            </div>
                        </x-content.media>
                    </x-organizers.grid-column>

                    <x-organizers.grid-column>
                        <x-content.media image-direction="right">
                            <x-slot name="image">
                                <img src="https://picsum.photos/300/300?random=8" alt="Media image" class="w-full h-auto rounded-xl" />
                            </x-slot>
                            <div class="space-y-1">
                                <x-ui.heading :level="4" size="lg">Media Card with Right Image</x-ui.heading>
                                <p class="text-gray-700 ">Unboxed card with image on the right side. The image direction prop controls the layout.</p>
                            </div>
                        </x-content.media>
                    </x-organizers.grid-column>
                </x-organizers.grid>
            </div>

            <!-- Theme Colors -->
            <div class="space-y-6">
                <div class="space-y-3">
                    <x-ui.heading :level="3" size="xl">Theme Colors</x-ui.heading>
                    <p class="text-sm text-gray-600">Media component with different theme color variants.</p>
                </div>

                <x-organizers.grid cols="1" cols-md="2" gap="4">
                    <x-organizers.grid-column>
                        <x-content.media theme-color="primary">
                            <x-slot name="image">
                                <img src="https://picsum.photos/300/300?random=9" alt="Media image" class="w-full h-full object-cover" />
                            </x-slot>
                            <div class="space-y-1">
                                <x-ui.heading :level="4" size="lg">Primary Media Card</x-ui.heading>
                                <p class="text-gray-700 ">Media card with primary theme color background.</p>
                            </div>
                        </x-content.media>
                    </x-organizers.grid-column>

                    <x-organizers.grid-column>
                        <x-content.media theme-color="green" image-direction="right">
                            <x-slot name="image">
                                <img src="https://picsum.photos/300/300?random=10" alt="Media image" class="w-full h-full object-cover" />
                            </x-slot>
                            <div class="space-y-1">
                                <x-ui.heading :level="4" size="lg">Green Media Card</x-ui.heading>
                                <p class="text-gray-700 ">Media card with green theme color background and right image.</p>
                            </div>
                        </x-content.media>
                    </x-organizers.grid-column>

                    <x-organizers.grid-column>
                        <x-content.media theme-color="orange">
                            <x-slot name="image">
                                <img src="https://picsum.photos/300/300?random=11" alt="Media image" class="w-full h-full object-cover" />
                            </x-slot>
                            <div class="space-y-1">
                                <x-ui.heading :level="4" size="lg">Orange Media Card</x-ui.heading>
                                <p class="text-gray-700 ">Media card with orange theme color background.</p>
                            </div>
                        </x-content.media>
                    </x-organizers.grid-column>

                    <x-organizers.grid-column>
                        <x-content.media theme-color="default">
                            <x-slot name="image">
                                <img src="https://picsum.photos/300/300?random=11" alt="Media image" class="w-full h-full object-cover" />
                            </x-slot>
                            <div class="space-y-1">
                                <x-ui.heading :level="4" size="lg">Default Media Card</x-ui.heading>
                                <p class="text-gray-700 ">Media card with default theme color background.</p>
                            </div>
                        </x-content.media>
                    </x-organizers.grid-column>
                </x-organizers.grid>
            </div>

            <!-- Sizes -->
            <div class="space-y-6">
                <div class="space-y-3">
                    <x-ui.heading :level="3" size="xl">Sizes</x-ui.heading>
                    <p class="text-sm text-gray-600">Media component with different size variants. Similar sizes are grouped together in a grid.</p>
                </div>

                <!-- Extra Small Size -->
                <div class="space-y-4">
                    <x-ui.heading :level="4" size="lg">Extra Small (XS)</x-ui.heading>
                    <x-organizers.grid cols="1" cols-md="2" cols-lg="3" gap="5">
                        <x-organizers.grid-column>
                            <x-content.media size="xs">
                                <x-slot name="image">
                                    <img src="https://picsum.photos/200/200?random=12" alt="Media image" class="w-full h-auto rounded-xl" />
                                </x-slot>
                                <div class="space-y-1">
                                    <x-ui.heading :level="5" size="sm">Extra Small Media Card</x-ui.heading>
                                    <p class="text-gray-700 text-xs">Extra small size with minimal padding.</p>
                                </div>
                            </x-content.media>
                        </x-organizers.grid-column>
                        <x-organizers.grid-column>
                            <x-content.media size="xs" theme-color="primary">
                                <x-slot name="image">
                                    <img src="https://picsum.photos/200/200?random=13" alt="Media image" class="w-full h-full object-cover" />
                                </x-slot>
                                <div class="space-y-1">
                                    <x-ui.heading :level="5" size="sm">Primary XS Card</x-ui.heading>
                                    <p class="text-gray-700 text-xs">With primary theme color.</p>
                                </div>
                            </x-content.media>
                        </x-organizers.grid-column>
                        <x-organizers.grid-column>
                            <x-content.media size="xs" image-direction="right">
                                <x-slot name="image">
                                    <img src="https://picsum.photos/200/200?random=14" alt="Media image" class="w-full h-auto rounded-xl" />
                                </x-slot>
                                <div class="space-y-1">
                                    <x-ui.heading :level="5" size="sm">Right Image XS</x-ui.heading>
                                    <p class="text-gray-700 text-xs">Image on the right side.</p>
                                </div>
                            </x-content.media>
                        </x-organizers.grid-column>
                    </x-organizers.grid>
                </div>

                <!-- Small Size -->
                <div class="space-y-4">
                    <x-ui.heading :level="4" size="lg">Small (SM)</x-ui.heading>
                    <x-organizers.grid cols="1" cols-md="2" cols-lg="3" gap="5">
                        <x-organizers.grid-column>
                            <x-content.media size="sm">
                                <x-slot name="image">
                                    <img src="https://picsum.photos/250/250?random=15" alt="Media image" class="w-full h-auto rounded-xl" />
                                </x-slot>
                                <div class="space-y-1">
                                    <x-ui.heading :level="5" size="md">Small Media Card</x-ui.heading>
                                    <p class="text-gray-700 text-sm">Small size with compact padding.</p>
                                </div>
                            </x-content.media>
                        </x-organizers.grid-column>
                        <x-organizers.grid-column>
                            <x-content.media size="sm" theme-color="green">
                                <x-slot name="image">
                                    <img src="https://picsum.photos/250/250?random=16" alt="Media image" class="w-full h-full object-cover" />
                                </x-slot>
                                <div class="space-y-1">
                                    <x-ui.heading :level="5" size="md">Green SM Card</x-ui.heading>
                                    <p class="text-gray-700 text-sm">With green theme color.</p>
                                </div>
                            </x-content.media>
                        </x-organizers.grid-column>
                        <x-organizers.grid-column>
                            <x-content.media size="sm" image-direction="right">
                                <x-slot name="image">
                                    <img src="https://picsum.photos/250/250?random=17" alt="Media image" class="w-full h-auto rounded-xl" />
                                </x-slot>
                                <div class="space-y-1">
                                    <x-ui.heading :level="5" size="md">Right Image SM</x-ui.heading>
                                    <p class="text-gray-700 text-sm">Image on the right side.</p>
                                </div>
                            </x-content.media>
                        </x-organizers.grid-column>
                    </x-organizers.grid>
                </div>

                <!-- Medium Size -->
                <div class="space-y-4">
                    <x-ui.heading :level="4" size="lg">Medium (MD) - Default</x-ui.heading>
                    <x-organizers.grid cols="1" cols-md="2" gap="4">
                        <x-organizers.grid-column>
                            <x-content.media size="md">
                                <x-slot name="image">
                                    <img src="https://picsum.photos/300/300?random=18" alt="Media image" class="w-full h-auto rounded-xl" />
                                </x-slot>
                                <div class="space-y-1">
                                    <x-ui.heading :level="4" size="lg">Medium Media Card</x-ui.heading>
                                    <p class="text-gray-700">Medium size with standard padding. This is the default size.</p>
                                </div>
                            </x-content.media>
                        </x-organizers.grid-column>
                        <x-organizers.grid-column>
                            <x-content.media size="md" image-direction="right">
                                <x-slot name="image">
                                    <img src="https://picsum.photos/300/300?random=20" alt="Media image" class="w-full h-auto rounded-xl" />
                                </x-slot>
                                <div class="space-y-1">
                                    <x-ui.heading :level="4" size="lg">Right Image MD</x-ui.heading>
                                    <p class="text-gray-700 ">Image on the right side with default size.</p>
                                </div>
                            </x-content.media>
                        </x-organizers.grid-column>
                    </x-organizers.grid>
                    <x-organizers.grid cols="1" cols-md="2" gap="4">
                        <x-organizers.grid-column>
                            <x-content.media size="md" theme-color="orange">
                                <x-slot name="image">
                                    <img src="https://picsum.photos/300/300?random=19" alt="Media image" class="w-full h-full object-cover" />
                                </x-slot>
                                <div class="space-y-1">
                                    <x-ui.heading :level="4" size="lg">Orange MD Card</x-ui.heading>
                                    <p class="text-gray-700 ">With orange theme color background.</p>
                                </div>
                            </x-content.media>
                        </x-organizers.grid-column>
                        <x-organizers.grid-column>
                            <x-content.media size="md" theme-color="orange" image-direction="right">
                                <x-slot name="image">
                                    <img src="https://picsum.photos/300/300?random=21" alt="Media image" class="w-full h-full object-cover" />
                                </x-slot>
                                <div class="space-y-1">
                                    <x-ui.heading :level="4" size="lg">Orange MD Right Image</x-ui.heading>
                                    <p class="text-gray-700 ">Orange themed with right image direction.</p>
                                </div>
                            </x-content.media>
                        </x-organizers.grid-column>
                    </x-organizers.grid>
                </div>

                <!-- Large Size -->
                <div class="space-y-4">
                    <x-ui.heading :level="4" size="lg">Large (LG)</x-ui.heading>
                    <x-organizers.grid cols="1" cols-md="2" gap="4">
                        <x-organizers.grid-column>
                            <x-content.media size="lg">
                                <x-slot name="image">
                                    <img src="https://picsum.photos/350/350?random=21" alt="Media image" class="w-full h-auto rounded-xl" />
                                </x-slot>
                                <div class="space-y-1">
                                    <x-ui.heading :level="4" size="xl">Large Media Card</x-ui.heading>
                                    <p class="text-gray-700  text-lg">Large size with generous padding and larger text.</p>
                                </div>
                            </x-content.media>
                        </x-organizers.grid-column>
                        <x-organizers.grid-column>
                            <x-content.media size="lg" image-direction="right">
                                <x-slot name="image">
                                    <img src="https://picsum.photos/350/350?random=22" alt="Media image" class="w-full h-auto rounded-xl" />
                                </x-slot>
                                <div class="space-y-1">
                                    <x-ui.heading :level="4" size="xl">Large Media Right Image</x-ui.heading>
                                    <p class="text-gray-700  text-lg">Large size with right image direction.</p>
                                </div>
                            </x-content.media>
                        </x-organizers.grid-column>
                    </x-organizers.grid>
                    <x-organizers.grid cols="1" cols-md="2" gap="4">
                        <x-organizers.grid-column>
                            <x-content.media size="lg" theme-color="blue">
                                <x-slot name="image">
                                    <img src="https://picsum.photos/350/350?random=24" alt="Media image" class="w-full h-full object-cover" />
                                </x-slot>
                                <div class="space-y-1">
                                    <x-ui.heading :level="4" size="xl">Blue LG Card</x-ui.heading>
                                    <p class="text-gray-700  text-lg">With blue theme color and larger text.</p>
                                </div>
                            </x-content.media>
                        </x-organizers.grid-column>
                        <x-organizers.grid-column>
                            <x-content.media size="lg" theme-color="blue" image-direction="right">
                                <x-slot name="image">
                                    <img src="https://picsum.photos/350/350?random=26" alt="Media image" class="w-full h-full object-cover" />
                                </x-slot>
                                <div class="space-y-1">
                                    <x-ui.heading :level="4" size="xl">Blue LG Right Image</x-ui.heading>
                                    <p class="text-gray-700  text-lg">Blue themed large size with right image direction.</p>
                                </div>
                            </x-content.media>
                        </x-organizers.grid-column>
                    </x-organizers.grid>
                </div>

            </div>

            <!-- Alignment -->
            <div class="space-y-6">
                <div class="space-y-3">
                    <x-ui.heading :level="3" size="xl">Alignment</x-ui.heading>
                    <p class="text-sm text-gray-600">Media component with different vertical alignment options.</p>
                </div>

                <x-organizers.grid cols="1" cols-md="3" gap="4">
                    <x-organizers.grid-column>
                        <x-content.media alignment="start">
                            <x-slot name="image">
                                <img src="https://picsum.photos/300/300?random=17" alt="Media image" class="w-full h-auto rounded-xl" />
                            </x-slot>
                            <div class="space-y-1">
                                <x-ui.heading :level="4" size="lg">Start Alignment</x-ui.heading>
                                <p class="text-gray-700 ">Content aligned to the start (top). This is the default alignment.</p>
                            </div>
                        </x-content.media>
                    </x-organizers.grid-column>

                    <x-organizers.grid-column>
                        <x-content.media alignment="center">
                            <x-slot name="image">
                                <img src="https://picsum.photos/300/300?random=18" alt="Media image" class="w-full h-auto rounded-xl" />
                            </x-slot>
                            <div class="space-y-1">
                                <x-ui.heading :level="4" size="lg">Center Alignment</x-ui.heading>
                                <p class="text-gray-700 ">Content aligned to the center vertically.</p>
                            </div>
                        </x-content.media>
                    </x-organizers.grid-column>

                    <x-organizers.grid-column>
                        <x-content.media alignment="end">
                            <x-slot name="image">
                                <img src="https://picsum.photos/300/300?random=19" alt="Media image" class="w-full h-auto rounded-xl" />
                            </x-slot>
                            <div class="space-y-1">
                                <x-ui.heading :level="4" size="lg">End Alignment</x-ui.heading>
                                <p class="text-gray-700 ">Content aligned to the end (bottom).</p>
                            </div>
                        </x-content.media>
                    </x-organizers.grid-column>
                </x-organizers.grid>
            </div>

            <!-- Stretch Example -->
            <div class="space-y-6">
                <div class="space-y-3">
                    <x-ui.heading :level="3" size="xl">Stretch in Columns</x-ui.heading>
                    <p class="text-sm text-gray-600">Media cards with stretch prop set to true will fill the full height in column layouts.</p>
                </div>

                <x-organizers.grid cols="1" cols-md="2" gap="4">
                    <x-organizers.grid-column>
                        <x-content.media stretch theme-color="primary">
                            <x-slot name="image">
                                <img src="https://picsum.photos/300/300?random=20" alt="Media image" class="w-full h-full object-cover" />
                            </x-slot>
                            <div class="space-y-1">
                                <x-ui.heading :level="4" size="md">Stretched Media Card</x-ui.heading>
                                <p class="text-gray-700 ">This media card has the stretch prop enabled, so it will fill the full height of its container.</p>
                            </div>
                        </x-content.media>
                    </x-organizers.grid-column>

                    <x-organizers.grid-column>
                        <x-content.media stretch theme-color="green" image-direction="right">
                            <x-slot name="image">
                                <img src="https://picsum.photos/300/300?random=21" alt="Media image" class="w-full h-full object-cover" />
                            </x-slot>
                            <div class="space-y-1">
                                <x-ui.heading :level="4" size="md">Stretched Green Media</x-ui.heading>
                                <p class="text-gray-700 ">This media card also stretches to match the height of the tallest card in the row. Both cards have the same height.</p>
                            </div>
                        </x-content.media>
                    </x-organizers.grid-column>
                </x-organizers.grid>
            </div>

            <!-- Stretched Link Examples -->
            <div class="space-y-6">
                <div class="space-y-3">
                    <x-ui.heading :level="3" size="xl">Stretched Links</x-ui.heading>
                    <p class="text-sm text-gray-600">Media components can have stretched links via the after slot, or buttons/links in slots can be stretched.</p>
                </div>

                <x-organizers.grid cols="1" cols-md="2" cols-lg="3" gap="4">
                    <x-organizers.grid-column>
                        <x-content.media size="sm" clickable>
                            <x-slot name="image">
                                <img src="https://picsum.photos/300/300?random=46" alt="Media image" class="w-full h-auto rounded-xl" />
                            </x-slot>
                            <div class="space-y-1">
                                <x-ui.heading :level="4" size="md">Media with Stretched Link</x-ui.heading>
                                <p class="text-gray-700 ">This media component has a stretched link via the after slot that covers the entire component.</p>
                            </div>
                            <x-slot name="after">
                                <a href="https://example.com" class="absolute inset-0" aria-label="View media"></a>
                            </x-slot>
                        </x-content.media>
                    </x-organizers.grid-column>

                    <x-organizers.grid-column>
                        <x-content.media size="sm" clickable>
                            <x-slot name="image">
                                <img src="https://picsum.photos/300/300?random=47" alt="Media image" class="w-full h-auto rounded-xl" />
                            </x-slot>
                            <div class="space-y-1">
                                <x-ui.heading :level="4" size="md">Stretched Link Example</x-ui.heading>
                                <p class="text-gray-700 ">Another media component with stretched link overlay covering the entire component.</p>
                            </div>
                            <x-slot name="after">
                                <a href="https://example.com" class="absolute inset-0" aria-label="View media"></a>
                            </x-slot>
                        </x-content.media>
                    </x-organizers.grid-column>

                    <x-organizers.grid-column>
                        <x-content.media size="sm" clickable>
                            <x-slot name="image">
                                <img src="https://picsum.photos/300/300?random=48" alt="Media image" class="w-full h-auto rounded-xl" />
                            </x-slot>
                            <div class="space-y-1">
                                <x-ui.heading :level="4" size="md">Link Overlay Media</x-ui.heading>
                                <p class="text-gray-700 ">Third example of media component with stretched link via after slot.</p>
                            </div>
                            <x-slot name="after">
                                <a href="https://example.com" class="absolute inset-0" aria-label="View media"></a>
                            </x-slot>
                        </x-content.media>
                    </x-organizers.grid-column>
                </x-organizers.grid>

                <x-organizers.grid cols="1" cols-md="2" cols-lg="3" gap="4">
                    <x-organizers.grid-column>
                        <x-content.media size="sm" clickable theme-color="primary">
                            <x-slot name="image">
                                <img src="https://picsum.photos/300/300?random=49" alt="Media image" class="w-full h-full object-cover" />
                            </x-slot>
                            <div class="space-y-1">
                                <x-ui.heading :level="4" size="md">Primary with Link</x-ui.heading>
                                <p class="text-gray-700 ">Media with primary theme color and stretched link overlay.</p>
                            </div>
                            <x-slot name="after">
                                <a href="https://example.com" class="absolute inset-0" aria-label="View media"></a>
                            </x-slot>
                        </x-content.media>
                    </x-organizers.grid-column>

                    <x-organizers.grid-column>
                        <x-content.media size="sm" clickable theme-color="primary">
                            <x-slot name="image">
                                <img src="https://picsum.photos/300/300?random=50" alt="Media image" class="w-full h-full object-cover" />
                            </x-slot>
                            <div class="space-y-1">
                                <x-ui.heading :level="4" size="md">Primary Link Media</x-ui.heading>
                                <p class="text-gray-700 ">Another primary themed media component with stretched link.</p>
                            </div>
                            <x-slot name="after">
                                <a href="https://example.com" class="absolute inset-0" aria-label="View media"></a>
                            </x-slot>
                        </x-content.media>
                    </x-organizers.grid-column>

                    <x-organizers.grid-column>
                        <x-content.media size="sm" clickable theme-color="primary">
                            <x-slot name="image">
                                <img src="https://picsum.photos/300/300?random=51" alt="Media image" class="w-full h-full object-cover" />
                            </x-slot>
                            <div class="space-y-1">
                                <x-ui.heading :level="4" size="md">Primary Stretched Link</x-ui.heading>
                                <p class="text-gray-700 ">Third primary themed media component with stretched link example.</p>
                            </div>
                            <x-slot name="after">
                                <a href="https://example.com" class="absolute inset-0" aria-label="View media"></a>
                            </x-slot>
                        </x-content.media>
                    </x-organizers.grid-column>
                </x-organizers.grid>

                <div class="space-y-4">
                    <x-ui.heading :level="4" size="lg">Title as Stretched Link</x-ui.heading>
                    <p class="text-sm text-gray-600">Example where the title itself is the stretched link.</p>
                    <x-organizers.grid cols="1" cols-md="2" cols-lg="3" gap="4">
                        <x-organizers.grid-column>
                            <x-content.media size="sm" clickable>
                                <x-slot name="image">
                                    <img src="https://picsum.photos/300/300?random=52" alt="Media image" class="w-full h-auto rounded-xl" />
                                </x-slot>
                                <div class="space-y-1">
                                    <x-ui.heading :level="4" size="md"><a href="https://example.com" class="after:absolute after:inset-0 after:z-30" aria-label="View media">Media Title as Link</a></x-ui.heading>
                                    <p class="text-gray-700 ">This media component has a stretched link making the entire component clickable.</p>
                                </div>
                            </x-content.media>
                        </x-organizers.grid-column>

                        <x-organizers.grid-column>
                            <x-content.media size="sm" clickable theme-color="primary">
                                <x-slot name="image">
                                    <img src="https://picsum.photos/300/300?random=53" alt="Media image" class="w-full h-full object-cover" />
                                </x-slot>
                                <div class="space-y-1">
                                    <x-ui.heading :level="4" size="md"><a href="https://example.com" class="after:absolute after:inset-0 after:z-30" aria-label="View media">Primary Title Link</a></x-ui.heading>
                                    <p class="text-gray-700 ">Primary themed media with title as stretched link.</p>
                                </div>
                            </x-content.media>
                        </x-organizers.grid-column>

                        <x-organizers.grid-column>
                            <x-content.media size="sm" clickable theme-color="green">
                                <x-slot name="image">
                                    <img src="https://picsum.photos/300/300?random=54" alt="Media image" class="w-full h-full object-cover" />
                                </x-slot>
                                <div class="space-y-1">
                                    <x-ui.heading :level="4" size="md"><a href="https://example.com" class="after:absolute after:inset-0 after:z-30" aria-label="View media">Green Title Link</a></x-ui.heading>
                                    <p class="text-gray-700 ">Green themed media with title as stretched link.</p>
                                </div>
                            </x-content.media>
                        </x-organizers.grid-column>
                    </x-organizers.grid>
                </div>
            </div>
        </x-organizers.container>
    </x-organizers.section>

    <x-organizers.section>
        <x-organizers.container size="6xl">
            <x-ui.heading :level="2" size="3xl">Carousel</x-ui.heading>

            <!-- Basic Carousel -->
            <div class="space-y-6">
                <div class="space-y-3">
                    <x-ui.heading :level="3" size="xl">Basic Carousel</x-ui.heading>
                    <p class="text-sm text-gray-600">Default carousel with arrows and dots navigation.</p>
                </div>

                <x-organizers.carousel :options="['loop' => false, 'align' => 'start']">
                    <x-organizers.carousel-slide :size="100">
                        <div class="relative border-2 border-dashed border-gray-300 contrast-more:border-black rounded-lg p-8 text-center">
                            <x-ui.placeholder-pattern />
                            <p class="relative text-gray-600">Slide 1</p>
                        </div>
                    </x-organizers.carousel-slide>
                    <x-organizers.carousel-slide :size="100">
                        <div class="relative border-2 border-dashed border-gray-300 contrast-more:border-black rounded-lg p-8 text-center">
                            <x-ui.placeholder-pattern />
                            <p class="relative text-gray-600">Slide 2</p>
                        </div>
                    </x-organizers.carousel-slide>
                    <x-organizers.carousel-slide :size="100">
                        <div class="relative border-2 border-dashed border-gray-300 contrast-more:border-black rounded-lg p-8 text-center">
                            <x-ui.placeholder-pattern />
                            <p class="relative text-gray-600">Slide 3</p>
                        </div>
                    </x-organizers.carousel-slide>
                    <x-organizers.carousel-slide :size="100">
                        <div class="relative border-2 border-dashed border-gray-300 contrast-more:border-black rounded-lg p-8 text-center">
                            <x-ui.placeholder-pattern />
                            <p class="relative text-gray-600">Slide 4</p>
                        </div>
                    </x-organizers.carousel-slide>
                </x-organizers.carousel>
            </div>

            <!-- Carousel with Offset (Partial Visibility) -->
            <div class="space-y-6">
                <div class="space-y-3">
                    <x-ui.heading :level="3" size="xl">Carousel with Offset</x-ui.heading>
                    <p class="text-sm text-gray-600">Carousel with partial visibility of next items using custom slide widths.</p>
                </div>

                <x-organizers.carousel :options="['containScroll' => 'trimSnaps', 'slidesToScroll' => 1, 'align' => 'start']">
                    <x-organizers.carousel-slide size="offset-100">
                        <div class="relative border-2 border-dashed border-gray-300 contrast-more:border-black rounded-lg p-8 text-center">
                            <x-ui.placeholder-pattern />
                            <p class="relative text-gray-600">Slide 1</p>
                        </div>
                    </x-organizers.carousel-slide>
                    <x-organizers.carousel-slide size="offset-100">
                        <div class="relative border-2 border-dashed border-gray-300 contrast-more:border-black rounded-lg p-8 text-center">
                            <x-ui.placeholder-pattern />
                            <p class="relative text-gray-600">Slide 2</p>
                        </div>
                    </x-organizers.carousel-slide>
                    <x-organizers.carousel-slide size="offset-100">
                        <div class="relative border-2 border-dashed border-gray-300 contrast-more:border-black rounded-lg p-8 text-center">
                            <x-ui.placeholder-pattern />
                            <p class="relative text-gray-600">Slide 3</p>
                        </div>
                    </x-organizers.carousel-slide>
                    <x-organizers.carousel-slide size="offset-100">
                        <div class="relative border-2 border-dashed border-gray-300 contrast-more:border-black rounded-lg p-8 text-center">
                            <x-ui.placeholder-pattern />
                            <p class="relative text-gray-600">Slide 4</p>
                        </div>
                    </x-organizers.carousel-slide>
                    <x-organizers.carousel-slide size="offset-100">
                        <div class="relative border-2 border-dashed border-gray-300 contrast-more:border-black rounded-lg p-8 text-center">
                            <x-ui.placeholder-pattern />
                            <p class="relative text-gray-600">Slide 5</p>
                        </div>
                    </x-organizers.carousel-slide>
                </x-organizers.carousel>
            </div>

            <!-- Carousel with Drag Free -->
            <div class="space-y-6">
                <div class="space-y-3">
                    <x-ui.heading :level="3" size="xl">Carousel with Drag Free</x-ui.heading>
                    <p class="text-sm text-gray-600">Carousel with dragFree enabled, showing 3 slides with partial visibility of next items. Users can freely drag without snapping to specific positions.</p>
                </div>

                <x-organizers.carousel :options="['dragFree' => true, 'containScroll' => 'trimSnaps', 'align' => 'start']">
                    <x-organizers.carousel-slide :size="33">
                        <div class="relative border-2 border-dashed border-gray-300 contrast-more:border-black rounded-lg px-6 py-12 text-center">
                            <x-ui.placeholder-pattern />
                            <p class="relative text-gray-600 text-sm">Slide 1</p>
                        </div>
                    </x-organizers.carousel-slide>
                    <x-organizers.carousel-slide :size="33">
                        <div class="relative border-2 border-dashed border-gray-300 contrast-more:border-black rounded-lg px-6 py-12 text-center">
                            <x-ui.placeholder-pattern />
                            <p class="relative text-gray-600 text-sm">Slide 2</p>
                        </div>
                    </x-organizers.carousel-slide>
                    <x-organizers.carousel-slide :size="33">
                        <div class="relative border-2 border-dashed border-gray-300 contrast-more:border-black rounded-lg px-6 py-12 text-center">
                            <x-ui.placeholder-pattern />
                            <p class="relative text-gray-600 text-sm">Slide 3</p>
                        </div>
                    </x-organizers.carousel-slide>
                    <x-organizers.carousel-slide :size="33">
                        <div class="relative border-2 border-dashed border-gray-300 contrast-more:border-black rounded-lg px-6 py-12 text-center">
                            <x-ui.placeholder-pattern />
                            <p class="relative text-gray-600 text-sm">Slide 4</p>
                        </div>
                    </x-organizers.carousel-slide>
                    <x-organizers.carousel-slide :size="33">
                        <div class="relative border-2 border-dashed border-gray-300 contrast-more:border-black rounded-lg px-6 py-12 text-center">
                            <x-ui.placeholder-pattern />
                            <p class="relative text-gray-600 text-sm">Slide 5</p>
                        </div>
                    </x-organizers.carousel-slide>
                    <x-organizers.carousel-slide :size="33">
                        <div class="relative border-2 border-dashed border-gray-300 contrast-more:border-black rounded-lg px-6 py-12 text-center">
                            <x-ui.placeholder-pattern />
                            <p class="relative text-gray-600 text-sm">Slide 6</p>
                        </div>
                    </x-organizers.carousel-slide>
                </x-organizers.carousel>
            </div>

            <!-- Carousel Alignment -->
            <div class="space-y-6">
                <div class="space-y-3">
                    <x-ui.heading :level="3" size="xl">Carousel Alignment</x-ui.heading>
                    <p class="text-sm text-gray-600">Different alignment options for carousel slides.</p>
                </div>

                <div class="space-y-8">
                    <div class="space-y-2">
                        <x-ui.heading :level="4" size="lg">Align: Start</x-ui.heading>
                        <x-organizers.carousel :options="['align' => 'start', 'loop' => false]">
                            <x-organizers.carousel-slide :size="80">
                                <div class="relative border-2 border-dashed border-gray-300 contrast-more:border-black rounded-lg px-6 py-12 text-center">
                                    <x-ui.placeholder-pattern />
                                    <p class="relative text-gray-600 text-sm">Start aligned slide 1</p>
                                </div>
                            </x-organizers.carousel-slide>
                            <x-organizers.carousel-slide :size="80">
                                <div class="relative border-2 border-dashed border-gray-300 contrast-more:border-black rounded-lg px-6 py-12 text-center">
                                    <x-ui.placeholder-pattern />
                                    <p class="relative text-gray-600 text-sm">Start aligned slide 2</p>
                                </div>
                            </x-organizers.carousel-slide>
                            <x-organizers.carousel-slide :size="80">
                                <div class="relative border-2 border-dashed border-gray-300 contrast-more:border-black rounded-lg px-6 py-12 text-center">
                                    <x-ui.placeholder-pattern />
                                    <p class="relative text-gray-600 text-sm">Start aligned slide 3</p>
                                </div>
                            </x-organizers.carousel-slide>
                        </x-organizers.carousel>
                    </div>

                    <div class="space-y-2">
                        <x-ui.heading :level="4" size="lg">Align: Center</x-ui.heading>
                        <x-organizers.carousel :options="['align' => 'center', 'loop' => false]">
                            <x-organizers.carousel-slide :size="80">
                                <div class="relative border-2 border-dashed border-gray-300 contrast-more:border-black rounded-lg px-6 py-12 text-center">
                                    <x-ui.placeholder-pattern />
                                    <p class="relative text-gray-600 text-sm">Center aligned slide 1</p>
                                </div>
                            </x-organizers.carousel-slide>
                            <x-organizers.carousel-slide :size="80">
                                <div class="relative border-2 border-dashed border-gray-300 contrast-more:border-black rounded-lg px-6 py-12 text-center">
                                    <x-ui.placeholder-pattern />
                                    <p class="relative text-gray-600 text-sm">Center aligned slide 2</p>
                                </div>
                            </x-organizers.carousel-slide>
                            <x-organizers.carousel-slide :size="80">
                                <div class="relative border-2 border-dashed border-gray-300 contrast-more:border-black rounded-lg px-6 py-12 text-center">
                                    <x-ui.placeholder-pattern />
                                    <p class="relative text-gray-600 text-sm">Center aligned slide 3</p>
                                </div>
                            </x-organizers.carousel-slide>
                        </x-organizers.carousel>
                    </div>

                    <div class="space-y-2">
                        <x-ui.heading :level="4" size="lg">Align: End</x-ui.heading>
                        <x-organizers.carousel :options="['align' => 'end', 'loop' => false]">
                            <x-organizers.carousel-slide :size="80">
                                <div class="relative border-2 border-dashed border-gray-300 contrast-more:border-black rounded-lg px-6 py-12 text-center">
                                    <x-ui.placeholder-pattern />
                                    <p class="relative text-gray-600 text-sm">End aligned slide 1</p>
                                </div>
                            </x-organizers.carousel-slide>
                            <x-organizers.carousel-slide :size="80">
                                <div class="relative border-2 border-dashed border-gray-300 contrast-more:border-black rounded-lg px-6 py-12 text-center">
                                    <x-ui.placeholder-pattern />
                                    <p class="relative text-gray-600 text-sm">End aligned slide 2</p>
                                </div>
                            </x-organizers.carousel-slide>
                            <x-organizers.carousel-slide :size="80">
                                <div class="relative border-2 border-dashed border-gray-300 contrast-more:border-black rounded-lg px-6 py-12 text-center">
                                    <x-ui.placeholder-pattern />
                                    <p class="relative text-gray-600 text-sm">End aligned slide 3</p>
                                </div>
                            </x-organizers.carousel-slide>
                        </x-organizers.carousel>
                    </div>
                </div>
            </div>

            <!-- Carousel with Arrows Only -->
            <div class="space-y-6">
                <div class="space-y-3">
                    <x-ui.heading :level="3" size="xl">Carousel with Arrows Only</x-ui.heading>
                    <p class="text-sm text-gray-600">Carousel with navigation arrows but no dot indicators.</p>
                </div>

                <x-organizers.carousel :options="['loop' => false, 'align' => 'start']" :show-dots="false">
                    <x-organizers.carousel-slide :size="100">
                        <div class="relative border-2 border-dashed border-gray-300 contrast-more:border-black rounded-lg p-8 text-center">
                            <x-ui.placeholder-pattern />
                            <p class="relative text-gray-600">Slide 1</p>
                        </div>
                    </x-organizers.carousel-slide>
                    <x-organizers.carousel-slide :size="100">
                        <div class="relative border-2 border-dashed border-gray-300 contrast-more:border-black rounded-lg p-8 text-center">
                            <x-ui.placeholder-pattern />
                            <p class="relative text-gray-600">Slide 2</p>
                        </div>
                    </x-organizers.carousel-slide>
                    <x-organizers.carousel-slide :size="100">
                        <div class="relative border-2 border-dashed border-gray-300 contrast-more:border-black rounded-lg p-8 text-center">
                            <x-ui.placeholder-pattern />
                            <p class="relative text-gray-600">Slide 3</p>
                        </div>
                    </x-organizers.carousel-slide>
                </x-organizers.carousel>
            </div>

            <!-- Carousel with Dots Only -->
            <div class="space-y-6">
                <div class="space-y-3">
                    <x-ui.heading :level="3" size="xl">Carousel with Dots Only</x-ui.heading>
                    <p class="text-sm text-gray-600">Carousel with dot indicators but no navigation arrows.</p>
                </div>

                <x-organizers.carousel :options="['loop' => false, 'align' => 'start']" :show-arrows="false">
                    <x-organizers.carousel-slide :size="100">
                        <div class="relative border-2 border-dashed border-gray-300 contrast-more:border-black rounded-lg p-8 text-center">
                            <x-ui.placeholder-pattern />
                            <p class="relative text-gray-600">Slide 1</p>
                        </div>
                    </x-organizers.carousel-slide>
                    <x-organizers.carousel-slide :size="100">
                        <div class="relative border-2 border-dashed border-gray-300 contrast-more:border-black rounded-lg p-8 text-center">
                            <x-ui.placeholder-pattern />
                            <p class="relative text-gray-600">Slide 2</p>
                        </div>
                    </x-organizers.carousel-slide>
                    <x-organizers.carousel-slide :size="100">
                        <div class="relative border-2 border-dashed border-gray-300 contrast-more:border-black rounded-lg p-8 text-center">
                            <x-ui.placeholder-pattern />
                            <p class="relative text-gray-600">Slide 3</p>
                        </div>
                    </x-organizers.carousel-slide>
                </x-organizers.carousel>
            </div>

            <!-- Carousel with Progress Indicator -->
            <div class="space-y-6">
                <div class="space-y-3">
                    <x-ui.heading :level="3" size="xl">Carousel with Progress Indicator</x-ui.heading>
                    <p class="text-sm text-gray-600">Carousel with a progress bar showing scroll progress instead of dots.</p>
                </div>

                <x-organizers.carousel :options="['loop' => false, 'align' => 'start']" :show-dots="false" :show-progress="true">
                    <x-organizers.carousel-slide :size="100">
                        <div class="relative border-2 border-dashed border-gray-300 contrast-more:border-black rounded-lg p-8 text-center">
                            <x-ui.placeholder-pattern />
                            <p class="relative text-gray-600">Slide 1</p>
                        </div>
                    </x-organizers.carousel-slide>
                    <x-organizers.carousel-slide :size="100">
                        <div class="relative border-2 border-dashed border-gray-300 contrast-more:border-black rounded-lg p-8 text-center">
                            <x-ui.placeholder-pattern />
                            <p class="relative text-gray-600">Slide 2</p>
                        </div>
                    </x-organizers.carousel-slide>
                    <x-organizers.carousel-slide :size="100">
                        <div class="relative border-2 border-dashed border-gray-300 contrast-more:border-black rounded-lg p-8 text-center">
                            <x-ui.placeholder-pattern />
                            <p class="relative text-gray-600">Slide 3</p>
                        </div>
                    </x-organizers.carousel-slide>
                    <x-organizers.carousel-slide :size="100">
                        <div class="relative border-2 border-dashed border-gray-300 contrast-more:border-black rounded-lg p-8 text-center">
                            <x-ui.placeholder-pattern />
                            <p class="relative text-gray-600">Slide 4</p>
                        </div>
                    </x-organizers.carousel-slide>
                    <x-organizers.carousel-slide :size="100">
                        <div class="relative border-2 border-dashed border-gray-300 contrast-more:border-black rounded-lg p-8 text-center">
                            <x-ui.placeholder-pattern />
                            <p class="relative text-gray-600">Slide 5</p>
                        </div>
                    </x-organizers.carousel-slide>
                </x-organizers.carousel>
            </div>

            <!-- Carousel with Progress Indicator -->
            <div class="space-y-6">
                <div class="space-y-3">
                    <x-ui.heading :level="3" size="xl">Carousel with Loop and Progress Indicator</x-ui.heading>
                    <p class="text-sm text-gray-600">Carousel with loop enabled and a progress bar showing scroll progress instead of dots.</p>
                </div>

                <x-organizers.carousel :options="['loop' => true, 'align' => 'start']" :show-dots="false" :show-progress="true">
                    @for($i = 1; $i <= 7; $i++)
                        <x-organizers.carousel-slide :size="25">
                            <div class="relative border-2 border-dashed border-gray-300 contrast-more:border-black rounded-lg p-8 text-center">
                                <x-ui.placeholder-pattern />
                                <p class="relative text-gray-600">Slide {{ $i }}</p>
                            </div>
                        </x-organizers.carousel-slide>
                    @endfor
                </x-organizers.carousel>
            </div>

            <!-- Carousel without Navigation -->
            <div class="space-y-6">
                <div class="space-y-3">
                    <x-ui.heading :level="3" size="xl">Carousel without Navigation</x-ui.heading>
                    <p class="text-sm text-gray-600">Carousel with no navigation controls - users can swipe/drag to navigate.</p>
                </div>

                <x-organizers.carousel :options="['loop' => false, 'align' => 'start', 'draggable' => true]" :show-arrows="false" :show-dots="false">
                    <x-organizers.carousel-slide :size="100">
                        <div class="relative border-2 border-dashed border-gray-300 contrast-more:border-black rounded-lg p-8 text-center">
                            <x-ui.placeholder-pattern />
                            <p class="relative text-gray-600">Slide 1</p>
                        </div>
                    </x-organizers.carousel-slide>
                    <x-organizers.carousel-slide :size="100">
                        <div class="relative border-2 border-dashed border-gray-300 contrast-more:border-black rounded-lg p-8 text-center">
                            <x-ui.placeholder-pattern />
                            <p class="relative text-gray-600">Slide 2</p>
                        </div>
                    </x-organizers.carousel-slide>
                    <x-organizers.carousel-slide :size="100">
                        <div class="relative border-2 border-dashed border-gray-300 contrast-more:border-black rounded-lg p-8 text-center">
                            <x-ui.placeholder-pattern />
                            <p class="relative text-gray-600">Slide 3</p>
                        </div>
                    </x-organizers.carousel-slide>
                </x-organizers.carousel>
            </div>

            <!-- Multiple Slides Visible -->
            <div class="space-y-6">
                <div class="space-y-3">
                    <x-ui.heading :level="3" size="xl">Multiple Slides Visible</x-ui.heading>
                    <p class="text-sm text-gray-600">Show multiple slides at once by adjusting slide widths. Use slidesToScroll to control how many slides scroll at a time.</p>
                </div>

                <div class="space-y-8">
                    <div class="space-y-2">
                        <x-ui.heading :level="4" size="lg">2 Slides Visible, Scroll 1 at a Time</x-ui.heading>
                        <x-organizers.carousel :options="['loop' => false, 'align' => 'start', 'slidesToScroll' => 1]">
                            <x-organizers.carousel-slide :size="50">
                                <div class="relative border-2 border-dashed border-gray-300 contrast-more:border-black rounded-lg px-6 py-12 text-center">
                                    <x-ui.placeholder-pattern />
                                    <p class="relative text-gray-600 text-sm">Slide 1</p>
                                </div>
                            </x-organizers.carousel-slide>
                            <x-organizers.carousel-slide :size="50">
                                <div class="relative border-2 border-dashed border-gray-300 contrast-more:border-black rounded-lg px-6 py-12 text-center">
                                    <x-ui.placeholder-pattern />
                                    <p class="relative text-gray-600 text-sm">Slide 2</p>
                                </div>
                            </x-organizers.carousel-slide>
                            <x-organizers.carousel-slide :size="50">
                                <div class="relative border-2 border-dashed border-gray-300 contrast-more:border-black rounded-lg px-6 py-12 text-center">
                                    <x-ui.placeholder-pattern />
                                    <p class="relative text-gray-600 text-sm">Slide 3</p>
                                </div>
                            </x-organizers.carousel-slide>
                            <x-organizers.carousel-slide :size="50">
                                <div class="relative border-2 border-dashed border-gray-300 contrast-more:border-black rounded-lg px-6 py-12 text-center">
                                    <x-ui.placeholder-pattern />
                                    <p class="relative text-gray-600 text-sm">Slide 4</p>
                                </div>
                            </x-organizers.carousel-slide>
                            <x-organizers.carousel-slide :size="50">
                                <div class="relative border-2 border-dashed border-gray-300 contrast-more:border-black rounded-lg px-6 py-12 text-center">
                                    <x-ui.placeholder-pattern />
                                    <p class="relative text-gray-600 text-sm">Slide 5</p>
                                </div>
                            </x-organizers.carousel-slide>
                        </x-organizers.carousel>
                    </div>

                    <div class="space-y-2">
                        <x-ui.heading :level="4" size="lg">2 Slides Visible, Scroll 2 at a Time</x-ui.heading>
                        <x-organizers.carousel :options="['loop' => false, 'align' => 'start', 'slidesToScroll' => 2]">
                            <x-organizers.carousel-slide :size="50">
                                <div class="relative border-2 border-dashed border-gray-300 contrast-more:border-black rounded-lg px-6 py-12 text-center">
                                    <x-ui.placeholder-pattern />
                                    <p class="relative text-gray-600 text-sm">Slide 1</p>
                                </div>
                            </x-organizers.carousel-slide>
                            <x-organizers.carousel-slide :size="50">
                                <div class="relative border-2 border-dashed border-gray-300 contrast-more:border-black rounded-lg px-6 py-12 text-center">
                                    <x-ui.placeholder-pattern />
                                    <p class="relative text-gray-600 text-sm">Slide 2</p>
                                </div>
                            </x-organizers.carousel-slide>
                            <x-organizers.carousel-slide :size="50">
                                <div class="relative border-2 border-dashed border-gray-300 contrast-more:border-black rounded-lg px-6 py-12 text-center">
                                    <x-ui.placeholder-pattern />
                                    <p class="relative text-gray-600 text-sm">Slide 3</p>
                                </div>
                            </x-organizers.carousel-slide>
                            <x-organizers.carousel-slide :size="50">
                                <div class="relative border-2 border-dashed border-gray-300 contrast-more:border-black rounded-lg px-6 py-12 text-center">
                                    <x-ui.placeholder-pattern />
                                    <p class="relative text-gray-600 text-sm">Slide 4</p>
                                </div>
                            </x-organizers.carousel-slide>
                            <x-organizers.carousel-slide :size="50">
                                <div class="relative border-2 border-dashed border-gray-300 contrast-more:border-black rounded-lg px-6 py-12 text-center">
                                    <x-ui.placeholder-pattern />
                                    <p class="relative text-gray-600 text-sm">Slide 5</p>
                                </div>
                            </x-organizers.carousel-slide>
                            <x-organizers.carousel-slide :size="50">
                                <div class="relative border-2 border-dashed border-gray-300 contrast-more:border-black rounded-lg px-6 py-12 text-center">
                                    <x-ui.placeholder-pattern />
                                    <p class="relative text-gray-600 text-sm">Slide 6</p>
                                </div>
                            </x-organizers.carousel-slide>
                        </x-organizers.carousel>
                    </div>

                    <div class="space-y-2">
                        <x-ui.heading :level="4" size="lg">3 Slides Visible, Scroll 1 at a Time</x-ui.heading>
                        <x-organizers.carousel :options="['loop' => false, 'align' => 'start', 'slidesToScroll' => 1]">
                            <x-organizers.carousel-slide :size="33">
                                <div class="relative border-2 border-dashed border-gray-300 contrast-more:border-black rounded-lg px-6 py-12 text-center">
                                    <x-ui.placeholder-pattern />
                                    <p class="relative text-gray-600 text-sm">Slide 1</p>
                                </div>
                            </x-organizers.carousel-slide>
                            <x-organizers.carousel-slide :size="33">
                                <div class="relative border-2 border-dashed border-gray-300 contrast-more:border-black rounded-lg px-6 py-12 text-center">
                                    <x-ui.placeholder-pattern />
                                    <p class="relative text-gray-600 text-sm">Slide 2</p>
                                </div>
                            </x-organizers.carousel-slide>
                            <x-organizers.carousel-slide :size="33">
                                <div class="relative border-2 border-dashed border-gray-300 contrast-more:border-black rounded-lg px-6 py-12 text-center">
                                    <x-ui.placeholder-pattern />
                                    <p class="relative text-gray-600 text-sm">Slide 3</p>
                                </div>
                            </x-organizers.carousel-slide>
                            <x-organizers.carousel-slide :size="33">
                                <div class="relative border-2 border-dashed border-gray-300 contrast-more:border-black rounded-lg px-6 py-12 text-center">
                                    <x-ui.placeholder-pattern />
                                    <p class="relative text-gray-600 text-sm">Slide 4</p>
                                </div>
                            </x-organizers.carousel-slide>
                            <x-organizers.carousel-slide :size="33">
                                <div class="relative border-2 border-dashed border-gray-300 contrast-more:border-black rounded-lg px-6 py-12 text-center">
                                    <x-ui.placeholder-pattern />
                                    <p class="relative text-gray-600 text-sm">Slide 5</p>
                                </div>
                            </x-organizers.carousel-slide>
                            <x-organizers.carousel-slide :size="33">
                                <div class="relative border-2 border-dashed border-gray-300 contrast-more:border-black rounded-lg px-6 py-12 text-center">
                                    <x-ui.placeholder-pattern />
                                    <p class="relative text-gray-600 text-sm">Slide 6</p>
                                </div>
                            </x-organizers.carousel-slide>
                        </x-organizers.carousel>
                    </div>

                    <div class="space-y-2">
                        <x-ui.heading :level="4" size="lg">3 Slides Visible, Scroll 3 at a Time</x-ui.heading>
                        <x-organizers.carousel :options="['loop' => false, 'align' => 'start', 'slidesToScroll' => 3]">
                            <x-organizers.carousel-slide :size="33">
                                <div class="relative border-2 border-dashed border-gray-300 contrast-more:border-black rounded-lg px-6 py-12 text-center">
                                    <x-ui.placeholder-pattern />
                                    <p class="relative text-gray-600 text-sm">Slide 1</p>
                                </div>
                            </x-organizers.carousel-slide>
                            <x-organizers.carousel-slide :size="33">
                                <div class="relative border-2 border-dashed border-gray-300 contrast-more:border-black rounded-lg px-6 py-12 text-center">
                                    <x-ui.placeholder-pattern />
                                    <p class="relative text-gray-600 text-sm">Slide 2</p>
                                </div>
                            </x-organizers.carousel-slide>
                            <x-organizers.carousel-slide :size="33">
                                <div class="relative border-2 border-dashed border-gray-300 contrast-more:border-black rounded-lg px-6 py-12 text-center">
                                    <x-ui.placeholder-pattern />
                                    <p class="relative text-gray-600 text-sm">Slide 3</p>
                                </div>
                            </x-organizers.carousel-slide>
                            <x-organizers.carousel-slide :size="33">
                                <div class="relative border-2 border-dashed border-gray-300 contrast-more:border-black rounded-lg px-6 py-12 text-center">
                                    <x-ui.placeholder-pattern />
                                    <p class="relative text-gray-600 text-sm">Slide 4</p>
                                </div>
                            </x-organizers.carousel-slide>
                            <x-organizers.carousel-slide :size="33">
                                <div class="relative border-2 border-dashed border-gray-300 contrast-more:border-black rounded-lg px-6 py-12 text-center">
                                    <x-ui.placeholder-pattern />
                                    <p class="relative text-gray-600 text-sm">Slide 5</p>
                                </div>
                            </x-organizers.carousel-slide>
                            <x-organizers.carousel-slide :size="33">
                                <div class="relative border-2 border-dashed border-gray-300 contrast-more:border-black rounded-lg px-6 py-12 text-center">
                                    <x-ui.placeholder-pattern />
                                    <p class="relative text-gray-600 text-sm">Slide 6</p>
                                </div>
                            </x-organizers.carousel-slide>
                        </x-organizers.carousel>
                    </div>
                </div>
            </div>

            <!-- Carousel with Breakpoints -->
            <div class="space-y-6">
                <div class="space-y-3">
                    <x-ui.heading :level="3" size="xl">Carousel with Breakpoints</x-ui.heading>
                    <p class="text-sm text-gray-600">Responsive carousel that changes behavior at different screen sizes using Tailwind breakpoints (sm: 640px, md: 768px, lg: 1024px, xl: 1280px).</p>
                </div>

                <div class="space-y-8">
                    <div class="space-y-2">
                        <x-ui.heading :level="4" size="lg">Responsive Slides Per View</x-ui.heading>
                        <p class="text-sm text-gray-500">1 slide on mobile, 2 on tablet (md), 3 on desktop (lg).</p>
                        <x-organizers.carousel 
                            :options="['loop' => false, 'align' => 'start']"
                            :md="['slidesToScroll' => 2]"
                            :lg="['slidesToScroll' => 3]"
                        >
                            <x-organizers.carousel-slide :size="100" :size-md="50" :size-lg="33">
                                <div class="relative border-2 border-dashed border-gray-300 contrast-more:border-black rounded-lg px-6 py-12 text-center">
                                    <x-ui.placeholder-pattern />
                                    <p class="relative text-gray-600 text-sm">Slide 1</p>
                                </div>
                            </x-organizers.carousel-slide>
                            <x-organizers.carousel-slide :size="100" :size-md="50" :size-lg="33">
                                <div class="relative border-2 border-dashed border-gray-300 contrast-more:border-black rounded-lg px-6 py-12 text-center">
                                    <x-ui.placeholder-pattern />
                                    <p class="relative text-gray-600 text-sm">Slide 2</p>
                                </div>
                            </x-organizers.carousel-slide>
                            <x-organizers.carousel-slide :size="100" :size-md="50" :size-lg="33">
                                <div class="relative border-2 border-dashed border-gray-300 contrast-more:border-black rounded-lg px-6 py-12 text-center">
                                    <x-ui.placeholder-pattern />
                                    <p class="relative text-gray-600 text-sm">Slide 3</p>
                                </div>
                            </x-organizers.carousel-slide>
                            <x-organizers.carousel-slide :size="100" :size-md="50" :size-lg="33">
                                <div class="relative border-2 border-dashed border-gray-300 contrast-more:border-black rounded-lg px-6 py-12 text-center">
                                    <x-ui.placeholder-pattern />
                                    <p class="relative text-gray-600 text-sm">Slide 4</p>
                                </div>
                            </x-organizers.carousel-slide>
                            <x-organizers.carousel-slide :size="100" :size-md="50" :size-lg="33">
                                <div class="relative border-2 border-dashed border-gray-300 contrast-more:border-black rounded-lg px-6 py-12 text-center">
                                    <x-ui.placeholder-pattern />
                                    <p class="relative text-gray-600 text-sm">Slide 5</p>
                                </div>
                            </x-organizers.carousel-slide>
                            <x-organizers.carousel-slide :size="100" :size-md="50" :size-lg="33">
                                <div class="relative border-2 border-dashed border-gray-300 contrast-more:border-black rounded-lg px-6 py-12 text-center">
                                    <x-ui.placeholder-pattern />
                                    <p class="relative text-gray-600 text-sm">Slide 6</p>
                                </div>
                            </x-organizers.carousel-slide>
                        </x-organizers.carousel>
                    </div>

                    <div class="space-y-2">
                        <x-ui.heading :level="4" size="lg">Responsive Loop Behavior</x-ui.heading>
                        <p class="text-sm text-gray-500">Loop disabled on mobile, enabled on tablet (md) and up.</p>
                        <x-organizers.carousel 
                            :options="['loop' => false, 'align' => 'start']"
                            :md="['loop' => true]"
                        >
                            <x-organizers.carousel-slide :size="100">
                                <div class="relative border-2 border-dashed border-gray-300 contrast-more:border-black rounded-lg p-8 text-center">
                                    <x-ui.placeholder-pattern />
                                    <p class="relative text-gray-600">Slide 1</p>
                                </div>
                            </x-organizers.carousel-slide>
                            <x-organizers.carousel-slide :size="100">
                                <div class="relative border-2 border-dashed border-gray-300 contrast-more:border-black rounded-lg p-8 text-center">
                                    <x-ui.placeholder-pattern />
                                    <p class="relative text-gray-600">Slide 2</p>
                                </div>
                            </x-organizers.carousel-slide>
                            <x-organizers.carousel-slide :size="100">
                                <div class="relative border-2 border-dashed border-gray-300 contrast-more:border-black rounded-lg p-8 text-center">
                                    <x-ui.placeholder-pattern />
                                    <p class="relative text-gray-600">Slide 3</p>
                                </div>
                            </x-organizers.carousel-slide>
                        </x-organizers.carousel>
                    </div>

                    <div class="space-y-2">
                        <x-ui.heading :level="4" size="lg">Responsive Alignment</x-ui.heading>
                        <p class="text-sm text-gray-500">Start aligned on mobile, center on tablet (md), end on desktop (lg).</p>
                        <x-organizers.carousel 
                            :options="['loop' => false, 'align' => 'start']"
                            :md="['align' => 'center']"
                            :lg="['align' => 'end']"
                        >
                            <x-organizers.carousel-slide :size="80">
                                <div class="relative border-2 border-dashed border-gray-300 contrast-more:border-black rounded-lg px-6 py-12 text-center">
                                    <x-ui.placeholder-pattern />
                                    <p class="relative text-gray-600 text-sm">Slide 1</p>
                                </div>
                            </x-organizers.carousel-slide>
                            <x-organizers.carousel-slide :size="80">
                                <div class="relative border-2 border-dashed border-gray-300 contrast-more:border-black rounded-lg px-6 py-12 text-center">
                                    <x-ui.placeholder-pattern />
                                    <p class="relative text-gray-600 text-sm">Slide 2</p>
                                </div>
                            </x-organizers.carousel-slide>
                            <x-organizers.carousel-slide :size="80">
                                <div class="relative border-2 border-dashed border-gray-300 contrast-more:border-black rounded-lg px-6 py-12 text-center">
                                    <x-ui.placeholder-pattern />
                                    <p class="relative text-gray-600 text-sm">Slide 3</p>
                                </div>
                            </x-organizers.carousel-slide>
                        </x-organizers.carousel>
                    </div>

                    <div class="space-y-2">
                        <x-ui.heading :level="4" size="lg">Responsive Slides to Scroll</x-ui.heading>
                        <p class="text-sm text-gray-500">Scroll 1 at a time on mobile, 2 on tablet (md), 3 on desktop (lg).</p>
                        <x-organizers.carousel 
                            :options="['loop' => false, 'align' => 'start', 'slidesToScroll' => 1]"
                            :md="['slidesToScroll' => 2]"
                            :lg="['slidesToScroll' => 3]"
                        >
                            <x-organizers.carousel-slide :size="100" :size-md="50" :size-lg="33">
                                <div class="relative border-2 border-dashed border-gray-300 contrast-more:border-black rounded-lg px-6 py-12 text-center">
                                    <x-ui.placeholder-pattern />
                                    <p class="relative text-gray-600 text-sm">Slide 1</p>
                                </div>
                            </x-organizers.carousel-slide>
                            <x-organizers.carousel-slide :size="100" :size-md="50" :size-lg="33">
                                <div class="relative border-2 border-dashed border-gray-300 contrast-more:border-black rounded-lg px-6 py-12 text-center">
                                    <x-ui.placeholder-pattern />
                                    <p class="relative text-gray-600 text-sm">Slide 2</p>
                                </div>
                            </x-organizers.carousel-slide>
                            <x-organizers.carousel-slide :size="100" :size-md="50" :size-lg="33">
                                <div class="relative border-2 border-dashed border-gray-300 contrast-more:border-black rounded-lg px-6 py-12 text-center">
                                    <x-ui.placeholder-pattern />
                                    <p class="relative text-gray-600 text-sm">Slide 3</p>
                                </div>
                            </x-organizers.carousel-slide>
                            <x-organizers.carousel-slide :size="100" :size-md="50" :size-lg="33">
                                <div class="relative border-2 border-dashed border-gray-300 contrast-more:border-black rounded-lg px-6 py-12 text-center">
                                    <x-ui.placeholder-pattern />
                                    <p class="relative text-gray-600 text-sm">Slide 4</p>
                                </div>
                            </x-organizers.carousel-slide>
                            <x-organizers.carousel-slide :size="100" :size-md="50" :size-lg="33">
                                <div class="relative border-2 border-dashed border-gray-300 contrast-more:border-black rounded-lg px-6 py-12 text-center">
                                    <x-ui.placeholder-pattern />
                                    <p class="relative text-gray-600 text-sm">Slide 5</p>
                                </div>
                            </x-organizers.carousel-slide>
                            <x-organizers.carousel-slide :size="100" :size-md="50" :size-lg="33">
                                <div class="relative border-2 border-dashed border-gray-300 contrast-more:border-black rounded-lg px-6 py-12 text-center">
                                    <x-ui.placeholder-pattern />
                                    <p class="relative text-gray-600 text-sm">Slide 6</p>
                                </div>
                            </x-organizers.carousel-slide>
                        </x-organizers.carousel>
                    </div>
                </div>
            </div>

            <!-- Image Component -->
            <div class="space-y-6 mt-16">
                <div class="space-y-3">
                    <x-ui.heading :level="3" size="xl">Images</x-ui.heading>
                    <p class="text-sm text-gray-600">The Image component supports focal point, aspect ratios, captions, links, and rounded corners. Use with attachment ID or URL.</p>
                </div>

                <x-organizers.grid cols="1" cols-md="2" cols-lg="4" gap="6">
                    <div class="space-y-2">
                        <x-ui.heading :level="4" size="lg">By URL (16:9)</x-ui.heading>
                        <x-content.image
                            url="https://picsum.photos/id/237/800/600"
                            alt="Placeholder image"
                            aspect-ratio="16/9"
                            figure-class="w-full"
                        />
                    </div>
                    
                    <div class="space-y-2">
                        <x-ui.heading :level="4" size="lg">Square with caption</x-ui.heading>
                        <x-content.image
                            url="https://picsum.photos/id/1015/800/800"
                            alt="Placeholder image"
                            aspect-ratio="1"
                            caption="A sample caption for the image."
                            figure-class="w-full"
                        />
                    </div>

                    <div class="space-y-2">
                        <x-ui.heading :level="4" size="lg">Rounded</x-ui.heading>
                        <x-content.image
                            url="https://picsum.photos/id/1025/800/600"
                            alt="Placeholder image"
                            aspect-ratio="3/2"
                            :rounded="true"
                            figure-class="w-full"
                        />
                    </div>

                    <div class="space-y-2">
                        <x-ui.heading :level="4" size="lg">Portrait with link</x-ui.heading>
                        <x-content.image
                            url="https://picsum.photos/id/26/600/800"
                            alt="Placeholder image"
                            aspect-ratio="3/4"
                            :link="['href' => 'https://picsum.photos', 'target' => '_blank']"
                            figure-class="w-full"
                        />
                    </div>
                </x-organizers.grid>
            </div>

            <!-- Image Slider -->
            <div class="space-y-6 mt-16">
                <div class="space-y-3">
                    <x-ui.heading :level="3" size="xl">Image Slider</x-ui.heading>
                    <p class="text-sm text-gray-600">Image slider with fade transition, lightbox support, and progress bar. Uses Embla Carousel and lightgallery.</p>
                </div>

                <x-organizers.grid cols="1" cols-lg="3" gap="6">
                    <div class="space-y-2">
                        <x-ui.heading :level="4" size="lg">Landscape</x-ui.heading>
                        <x-content.image-slider
                            :images="[
                                ['src' => 'https://picsum.photos/id/1/800/600', 'full_src' => 'https://picsum.photos/id/1/1920/1280', 'alt' => 'Placeholder image 1'],
                                ['src' => 'https://picsum.photos/id/10/800/600', 'full_src' => 'https://picsum.photos/id/10/1920/1280', 'alt' => 'Placeholder image 2'],
                                ['src' => 'https://picsum.photos/id/15/800/600', 'full_src' => 'https://picsum.photos/id/15/1920/1280', 'alt' => 'Placeholder image 3'],
                                ['src' => 'https://picsum.photos/id/20/800/600', 'full_src' => 'https://picsum.photos/id/20/1920/1280', 'alt' => 'Placeholder image 4'],
                                ['src' => 'https://picsum.photos/id/237/800/600', 'full_src' => 'https://picsum.photos/id/237/1920/1280', 'alt' => 'Placeholder image 5'],
                            ]"
                            aspect-ratio="landscape"
                            effect="fade"
                        />
                    </div>

                    <div class="space-y-2">
                        <x-ui.heading :level="4" size="lg">Aspect Ratio: Auto</x-ui.heading>
                        <x-content.image-slider
                            :images="[
                                ['src' => 'https://picsum.photos/id/1015/800/600', 'full_src' => 'https://picsum.photos/id/1015/1920/1280', 'alt' => 'Placeholder image 1'],
                                ['src' => 'https://picsum.photos/id/1018/800/400', 'full_src' => 'https://picsum.photos/id/1018/1920/1067', 'alt' => 'Placeholder image 2'],
                                ['src' => 'https://picsum.photos/id/1025/800/1200', 'full_src' => 'https://picsum.photos/id/1025/1920/2880', 'alt' => 'Placeholder image 3'],
                            ]"
                            aspect-ratio="auto"
                            effect="fade"
                        />
                    </div>

                    <div class="space-y-2">
                        <x-ui.heading :level="4" size="lg">Pine Needles, slide</x-ui.heading>
                        <x-content.image-slider
                            :images="[
                                ['src' => 'https://picsum.photos/id/26/800/600', 'full_src' => 'https://picsum.photos/id/26/1920/1280', 'alt' => 'Placeholder image 1'],
                                ['src' => 'https://picsum.photos/id/27/800/600', 'full_src' => 'https://picsum.photos/id/27/1920/1280', 'alt' => 'Placeholder image 2'],
                                ['src' => 'https://picsum.photos/id/28/800/600', 'full_src' => 'https://picsum.photos/id/28/1920/1280', 'alt' => 'Placeholder image 3'],
                            ]"
                            aspect-ratio="landscape"
                            effect="slide"
                        />
                    </div>
                </x-organizers.grid>
            </div>
        </x-organizers.container>
    </x-organizers.section>
@endsection
