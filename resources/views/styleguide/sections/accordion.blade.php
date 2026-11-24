
            <div class="space-y-relaxed">
                <div class="space-y-default">
                    <x-ui.heading :level="3" size="heading-sm" id="accordion-default-boxed">Default Boxed</x-ui.heading>
                    <p class="text-sm text-muted">Accordion with the default boxed styling and the first item expanded on load.</p>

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

                <div class="space-y-default">
                    <x-ui.heading :level="3" size="heading-sm" id="accordion-single-item-mode">Single Item Mode</x-ui.heading>
                    <p class="text-sm text-muted">Enable single-item mode to ensure only one panel stays open at a time.</p>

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

                <div class="space-y-default">
                    <x-ui.heading :level="3" size="heading-sm" id="accordion-clean-layout">Clean Layout</x-ui.heading>
                    <p class="text-sm text-muted">Set <code class="bg-subtle px-1 py-0.5 rounded-subtle">boxed="false"</code> for a minimal accordion without borders or background.</p>

                    <x-organizers.accordion>
                        <x-organizers.accordion-item title="Can I customise the icons?" :boxed="false" open>
                            <p>Yes, use the <code class="bg-subtle px-1 py-0.5 rounded-subtle">trigger</code> slot inside each item to provide a fully custom header layout.</p>
                        </x-organizers.accordion-item>
                        <x-organizers.accordion-item title="Does it support rich content?" :boxed="false">
                            <p>Add any markup inside the item slot&mdash;lists, images, forms, and more are supported.</p>
                        </x-organizers.accordion-item>
                    </x-organizers.accordion>
                </div>
            </div>
