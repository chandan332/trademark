import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
import { bunny } from 'laravel-vite-plugin/fonts';
import tailwindcss from '@tailwindcss/vite';

export default defineConfig({
    plugins: [
        laravel({
            input: ['resources/css/app.css', 'resources/js/app.js', 'resources/js/admin.js'],
            assets: ['resources/images/**', 'resources/fonts/**'],
            refresh: true,
            fonts: [
                bunny('Unbounded', {
                    weights: [500, 700],
                }),
                bunny('Hanken Grotesk', {
                    weights: [400, 500, 600, 700],
                }),
            ],
        }),
        tailwindcss(),
    ],
    server: {
        host: '0.0.0.0',
        port: 3000,
        strictPort: true,
        hmr: {
            host: 'localhost',
        },
        watch: {
            // File events from a Windows folder mounted into Docker do not reach
            // the container, so poll for changes instead.
            usePolling: true,
            interval: 500,
            ignored: ['**/storage/**', '**/vendor/**', '**/node_modules/**'],
        },
    },
});
