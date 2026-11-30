<div class="space-y-relaxed">
    <div class="space-y-default">
        <x-ui.heading :level="3" size="heading-sm" id="theme-switcher-default">Default</x-ui.heading>
        <p class="text-sm text-muted">Light, system, and dark. The brand pill slides to the active theme, then the page cross-fades to it. Every switcher on the page follows the same theme.</p>
        <x-ui.theme-switcher />
    </div>

    <div class="space-y-default">
        <x-ui.heading :level="3" size="heading-sm" id="theme-switcher-track">White track</x-ui.heading>
        <p class="text-sm text-muted"><code class="bg-subtle px-1 py-0.5 rounded-subtle">track="page"</code> gives a white track, for use on a grey surface. The pill keeps the brand color.</p>
        <div class="inline-flex rounded-large bg-subtle p-default">
            <x-ui.theme-switcher track="page" />
        </div>
    </div>
</div>
