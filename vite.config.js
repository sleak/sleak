import { existsSync, readdirSync, statSync } from 'node:fs';
import { dirname, join, relative } from 'node:path';
import { fileURLToPath } from 'node:url';
import { defineConfig } from 'vite'
import tailwindcss from '@tailwindcss/vite';
import laravel from 'laravel-vite-plugin'
import { wordpressPlugin, wordpressThemeJson } from '@roots/vite-plugin';
import parity from './vendor/sleak/parity/vite.js';
import gutenberg from './vendor/sleak/gutenberg/vite.js';

const themeRoot = dirname(fileURLToPath(import.meta.url));

function collectCssFiles(directory) {
    if (! existsSync(directory)) {
        return [];
    }

    const files = [];

    for (const entry of readdirSync(directory)) {
        const path = join(directory, entry);

        if (statSync(path).isDirectory()) {
            files.push(...collectCssFiles(path));

            continue;
        }

        if (entry.endsWith('.css')) {
            files.push(path);
        }
    }

    return files.sort();
}

function featureStyles() {
    const featuresDir = join(themeRoot, 'resources/css/features');
    const appCss = join(themeRoot, 'resources/css/app.css');

    return {
        name: 'sleak-feature-styles',
        enforce: 'pre',
        transform(code, id) {
            if (id.split('?')[0] !== appCss || code.includes('sleak-feature-styles')) {
                return null;
            }

            const imports = collectCssFiles(featuresDir).map((featureFile) => {
                const fromCss = relative(dirname(appCss), featureFile).split('\\').join('/');

                return `@import "./${fromCss}";`;
            });

            if (imports.length === 0) {
                return null;
            }

            return {
                code: `/* sleak-feature-styles */\n${imports.join('\n')}\n${code}`,
                map: null,
            };
        },
    };
}

// Set APP_URL if it doesn't exist for Laravel Vite plugin
if (! process.env.APP_URL) {
    process.env.APP_URL = 'https://sleak.test';
}

export default defineConfig({
    base: '/app/themes/sleak/public/build/',
    plugins: [
        featureStyles(),
        parity(),
        gutenberg(),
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
            assets: ['resources/images/**', 'resources/fonts/**'],
        }),

        wordpressPlugin(),

        // Generate the theme.json file in the public/build/assets directory
        // based on the Tailwind config and the theme.json file from base theme folder
        wordpressThemeJson({
            disableTailwindColors: true,
            disableTailwindFonts: true,
            disableTailwindFontSizes: true,
            disableTailwindBorderRadius: true,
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
            '@gutenberg': '/resources/js/gutenberg',
            '@components': '/resources/js/components',
            '@layouts': '/resources/js/layouts',
            '@features': '/resources/js/features',
            '@core': '/resources/js/core',
        },
    },
})
