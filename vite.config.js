import path from 'node:path'
import { fileURLToPath } from 'node:url'
import { defineConfig } from 'vite'
import tailwindcss from '@tailwindcss/vite';
import laravel from 'laravel-vite-plugin'
import { wordpressPlugin, wordpressThemeJson } from '@roots/vite-plugin';

const themeDir = path.dirname(fileURLToPath(import.meta.url))

// Set APP_URL if it doesn't exist for Laravel Vite plugin
if (! process.env.APP_URL) {
    process.env.APP_URL = 'https://sleak.test';
}

export default defineConfig({
    base: '/app/themes/sleak/public/build/',
    plugins: [
        tailwindcss(),
        laravel({
            input: [
                'resources/css/app.css',
                'resources/js/app.js',
                'resources/css/editor.css',
                'resources/css/editor-overrides.scss',
                'resources/js/editor.js',
                'resources/js/editor-iframe.js',
                'resources/css/admin.scss',
                'resources/js/admin.js',
                'resources/css/_admin/color-profiles/sleak/sleak.scss',
            ],
            refresh: true,
        }),

        wordpressPlugin(),

        // Generate the theme.json file in the public/build/assets directory
        // based on the Tailwind config and the theme.json file from base theme folder
        wordpressThemeJson({
            disableTailwindColors: false,
            disableTailwindFonts: false,
            disableTailwindFontSizes: false,
            disableTailwindBorderRadius: false,
        }),
    ],
    resolve: {
        alias: {
            '@scripts': '/resources/js',
            '@styles': '/resources/css',
            '@fonts': '/resources/fonts',
            '@images': '/resources/images',
            '@svg': '/resources/svg',
            '@utilities': '/resources/js/utilities',
            // More specific @sprout/* aliases must win over any @sprout prefix.
            '@sprout/runtime': path.resolve(themeDir, 'vendor/adamalexandersson/sprout/resources/js/editor/runtime.js'),
            '@sprout/components': path.resolve(themeDir, 'resources/js/sprout/components.js'),
            '@gutenberg': '/resources/js/gutenberg',
            '@components': '/resources/js/components',
            '@layouts': '/resources/js/layouts',
            '@features': '/resources/js/features',
            '@core': '/resources/js/core',
        },
    },
})
