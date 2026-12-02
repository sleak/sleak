import { existsSync, readdirSync, statSync, utimesSync } from 'node:fs';
import { basename, dirname, join, relative } from 'node:path';
import { fileURLToPath } from 'node:url';
import { defineConfig } from 'vite'
import tailwindcss from '@tailwindcss/vite';
import laravel from 'laravel-vite-plugin'
import { wordpressPlugin, wordpressThemeJson } from '@roots/vite-plugin';
import parity from './vendor/sleak/parity/vite.js';
import gutenberg from './vendor/sleak/gutenberg/vite.js';

const themeRoot = dirname(fileURLToPath(import.meta.url));
const themeDirectory = basename(themeRoot);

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

/**
 * Import co-located CSS into the CSS entries, so a style file never has to be
 * listed by hand.
 *
 * - `app/View/Components/{Category}/{Name}/{tag}.css` goes into app.css and
 *   editor.css, so a component looks the same on the page and in the editor.
 * - `resources/css/features/**.css` goes into app.css.
 *
 * Files are imported in path order, components before features. Adding or
 * removing a file while `npm run dev` runs rebuilds the entries.
 */
function colocatedStyles() {
    const componentsDir = join(themeRoot, 'app/View/Components');
    const featuresDir = join(themeRoot, 'resources/css/features');
    const marker = 'sleak-colocated-styles';

    const entries = {
        [join(themeRoot, 'resources/css/app.css')]: [componentsDir, featuresDir],
        [join(themeRoot, 'resources/css/editor.css')]: [componentsDir],
    };

    const isWatched = (file) => file.endsWith('.css')
        && [componentsDir, featuresDir].some((directory) => file.startsWith(directory + '/'));

    return {
        name: 'sleak-colocated-styles',
        enforce: 'pre',
        transform(code, id) {
            const entry = id.split('?')[0];
            const directories = entries[entry];

            if (! directories || code.includes(marker)) {
                return null;
            }

            const imports = directories
                .flatMap((directory) => collectCssFiles(directory))
                .map((file) => `@import "./${relative(dirname(entry), file).split('\\').join('/')}";`);

            if (imports.length === 0) {
                return null;
            }

            return {
                code: `/* ${marker} */\n${imports.join('\n')}\n${code}`,
                map: null,
            };
        },
        configureServer(server) {
            // Tailwind rebuilds an entry only when a file it already tracks
            // changes. A new or deleted file is not tracked yet, so bump the
            // entries' mtime (content stays the same) to make Vite and Tailwind
            // pick up the new import list.
            const reloadEntries = (file) => {
                if (! isWatched(file)) {
                    return;
                }

                const now = new Date();

                Object.keys(entries).forEach((entry) => utimesSync(entry, now, now));
            };

            server.watcher.on('add', reloadEntries);
            server.watcher.on('unlink', reloadEntries);
        },
    };
}

// Bedrock serves the theme at /app/themes/<directory>/. Renaming the folder
// updates the public asset path. APP_URL is the dev server origin.
if (! process.env.APP_URL) {
    process.env.APP_URL = 'https://sleak.test';
}

export default defineConfig({
    base: `/app/themes/${themeDirectory}/public/build/`,
    plugins: [
        colocatedStyles(),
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
                'resources/css/admin/scheme.css',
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
            '@gutenberg': '/resources/js/gutenberg',
            '@features': '/resources/js/features',
            '@layouts': '/resources/js/layouts',
            '@core': '/resources/js/core',
        },
    },
})
