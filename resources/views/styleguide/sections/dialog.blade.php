
            <!-- Basic Dialog -->
            <div class="space-y-default">
                <x-ui.heading :level="3" size="heading-sm" id="dialog-basic-dialog">Basic Dialog</x-ui.heading>
                <x-ui.dialog size="md" title="Dialog Title" data-ref="dialog-basic">
                    <x-slot name="trigger">
                        <x-ui.button @click="open = true">Open Dialog</x-ui.button>
                    </x-slot>

                    <p class="text-secondary">This is a basic dialog with a title and content.</p>
                </x-ui.dialog>
            </div>

            <!-- Sizes -->
            <div class="space-y-default">
                <x-ui.heading :level="3" size="heading-sm" id="dialog-sizes">Sizes</x-ui.heading>
                <div class="space-y-default">
                    <div class="flex items-start gap-default">
                        <span class="text-sm font-medium text-secondary w-25 shrink-0">XS:</span>
                        <div class="flex-1">
                            <x-ui.dialog size="xs" title="Small Dialog" data-ref="dialog-xs">
                                <x-slot name="trigger">
                                    <x-ui.button size="sm" @click="open = true">Open XS</x-ui.button>
                                </x-slot>
                                <p class="text-sm text-secondary">Extra small size dialog.</p>
                            </x-ui.dialog>
                        </div>
                    </div>

                    <div class="flex items-start gap-default">
                        <span class="text-sm font-medium text-secondary w-25 shrink-0">SM:</span>
                        <div class="flex-1">
                            <x-ui.dialog size="sm" title="Small Dialog" data-ref="dialog-sm">
                                <x-slot name="trigger">
                                    <x-ui.button size="sm" @click="open = true">Open SM</x-ui.button>
                                </x-slot>
                                <p class="text-sm text-secondary">Small size dialog.</p>
                            </x-ui.dialog>
                        </div>
                    </div>

                    <div class="flex items-start gap-default">
                        <span class="text-sm font-medium text-secondary w-25 shrink-0">MD:</span>
                        <div class="flex-1">
                            <x-ui.dialog size="md" title="Medium Dialog" data-ref="dialog-md">
                                <x-slot name="trigger">
                                    <x-ui.button size="sm" @click="open = true">Open MD</x-ui.button>
                                </x-slot>
                                <p class="text-sm text-secondary">Medium size dialog (default).</p>
                            </x-ui.dialog>
                        </div>
                    </div>

                    <div class="flex items-start gap-default">
                        <span class="text-sm font-medium text-secondary w-25 shrink-0">LG:</span>
                        <div class="flex-1">
                            <x-ui.dialog size="lg" title="Large Dialog" data-ref="dialog-lg">
                                <x-slot name="trigger">
                                    <x-ui.button size="sm" @click="open = true">Open LG</x-ui.button>
                                </x-slot>
                                <p class="text-sm text-secondary">Large size dialog.</p>
                            </x-ui.dialog>
                        </div>
                    </div>

                    <div class="flex items-start gap-default">
                        <span class="text-sm font-medium text-secondary w-25 shrink-0">XL:</span>
                        <div class="flex-1">
                            <x-ui.dialog size="xl" title="Extra Large Dialog" data-ref="dialog-xl">
                                <x-slot name="trigger">
                                    <x-ui.button size="sm" @click="open = true">Open XL</x-ui.button>
                                </x-slot>
                                <p class="text-sm text-secondary">Extra large size dialog.</p>
                            </x-ui.dialog>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Without Title -->
            <div class="space-y-default">
                <x-ui.heading :level="3" size="heading-sm" id="dialog-without-title">Without Title</x-ui.heading>
                <x-ui.dialog size="md" data-ref="dialog-no-title">
                    <x-slot name="trigger">
                        <x-ui.button @click="open = true">Open Without Title</x-ui.button>
                    </x-slot>

                    <div class="space-y-default">
                        <x-ui.heading :level="3" size="preamble" class="font-semibold text-primary" id="dialog-custom-header">Custom Header</x-ui.heading>
                        <p class="text-secondary">This dialog doesn't have a title prop, so you can create your own header structure.</p>
                    </div>
                </x-ui.dialog>
            </div>

            <!-- With Footer -->
            <div class="space-y-default">
                <x-ui.heading :level="3" size="heading-sm" id="dialog-with-footer">With Footer</x-ui.heading>
                <x-ui.dialog size="md" title="Dialog with Footer" data-ref="dialog-footer">
                    <x-slot name="trigger">
                        <x-ui.button @click="open = true">Open Dialog with Footer</x-ui.button>
                    </x-slot>

                    <p class="text-secondary">This dialog has a footer with action buttons.</p>

                    <x-slot name="footer">
                        <x-ui.button variant="outline" @click="open = false">Cancel</x-ui.button>
                        <x-ui.button color="primary" @click="open = false">Save Changes</x-ui.button>
                    </x-slot>
                </x-ui.dialog>
            </div>

            <!-- Confirmation Dialog -->
            <div class="space-y-default">
                <x-ui.heading :level="3" size="heading-sm" id="dialog-confirmation-dialog">Confirmation Dialog</x-ui.heading>
                
                <div class="space-y-relaxed">
                    <!-- Basic Confirmation -->
                    <div class="flex flex-col gap-default">
                        <x-ui.heading :level="4" size="heading-sm">Basic Confirmation</x-ui.heading>
                        <p class="text-sm text-muted">A confirmation dialog with default Accept/Cancel buttons centered at the bottom.</p>
                        
                        <x-ui.dialog 
                            confirmation 
                            size="md" 
                            title="Confirm Action" 
                            data-ref="dialog-confirm-basic"
                        >
                            <p class="text-secondary">Are you sure you want to proceed with this action?</p>
                        </x-ui.dialog>

                        <div>
                            <x-ui.button 
                                onclick="confirmDialog('dialog-confirm-basic').then(accepted => { if(accepted) { console.log('Action confirmed!'); } else { console.log('Action cancelled.'); } })"
                            >
                                Open Confirmation Dialog
                            </x-ui.button>
                        </div>
                    </div>

                    <!-- Custom Labels -->
                    <div class="flex flex-col gap-default">
                        <x-ui.heading :level="4" size="heading-sm">Custom Button Labels</x-ui.heading>
                        <p class="text-sm text-muted">Confirmation dialog with custom accept and reject button labels.</p>
                        
                        <x-ui.dialog 
                            confirmation 
                            size="md" 
                            title="Delete Item" 
                            accept-label="Yes, delete it"
                            reject-label="Keep it"
                            data-ref="dialog-confirm-custom"
                        >
                            <p class="text-secondary">Are you sure you want to delete this item? This action cannot be undone.</p>
                        </x-ui.dialog>

                        <div>
                            <x-ui.button 
                                onclick="confirmDialog('dialog-confirm-custom').then(accepted => { if(accepted) { console.log('Item deleted!'); } else { console.log('Item kept.'); } })"
                            >
                                Delete Item
                            </x-ui.button>
                        </div>
                    </div>
                </div>
            </div>
