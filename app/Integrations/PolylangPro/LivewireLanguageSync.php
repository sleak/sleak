<?php

namespace App\Integrations\PolylangPro;

use Livewire\Livewire;

/**
 * Keeps Polylang's current language in sync with the referring page for
 * Livewire update requests.
 *
 * Livewire component updates are POSTed to `/livewire/update`, which has no
 * language prefix in its URL. Polylang's URL-based language detection
 * therefore falls back to the default language and filters every WP_Query
 * against it, stripping results in other languages regardless of any
 * tax_query added in a component.
 *
 * We listen to Livewire's global `request` event and resolve the language
 * from the Referer URL (the page that triggered the request) using
 * Polylang's own link model, then switch the global language context via
 * the WPML compatibility hook so components behave exactly as they do on a
 * full page load without any per-component code.
 */
class LivewireLanguageSync
{
    /**
     * Register the Livewire request hook on instantiation so this class can
     * be booted via `$this->app->make()` from a service provider.
     */
    public function __construct()
    {
        if (! class_exists(Livewire::class)) {
            return;
        }

        Livewire::listen('request', function () {
            $this->syncFromReferer();
        });
    }

    /**
     * Resolve the language from the request's Referer URL and switch
     * Polylang's current language to it.
     *
     * @return void
     */
    protected function syncFromReferer(): void
    {
        if (! function_exists('PLL') || ! PLL() || empty(PLL()->links_model) || empty(PLL()->model)) {
            return;
        }

        $request = request();
        if (! $request) {
            return;
        }

        $referer = (string) $request->header('Referer');
        if ($referer === '') {
            return;
        }

        $refererPath = (string) parse_url($referer, PHP_URL_PATH);
        if ($refererPath === '') {
            return;
        }

        // Polylang reads $_SERVER['REQUEST_URI'] to detect the language from
        // URL. Temporarily swap it with the Referer path so its own model
        // resolves the slug, then restore it.
        $previousUri = $_SERVER['REQUEST_URI'] ?? null;
        $_SERVER['REQUEST_URI'] = $refererPath;

        try {
            $slug = PLL()->links_model->get_language_from_url();
        } finally {
            if ($previousUri === null) {
                unset($_SERVER['REQUEST_URI']);
            } else {
                $_SERVER['REQUEST_URI'] = $previousUri;
            }
        }

        $language = is_string($slug) && $slug !== ''
            ? PLL()->model->get_language($slug)
            : PLL()->model->get_default_language();

        if (! $language instanceof \PLL_Language) {
            return;
        }

        do_action('wpml_switch_language', $language->slug, false);
    }
}
