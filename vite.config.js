import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
import { bunny } from 'laravel-vite-plugin/fonts';
import tailwindcss from '@tailwindcss/vite';

export default defineConfig({
    plugins: [
        laravel({
            input: ['resources/css/normalize.css', 'resources/css/app.css', 'resources/js/app.js',
                'resources/css/test-vite.css', 'resources/js/test-vite.js'],
            refresh: true,
            fonts: [
                // Polices de la page 404 (hors charte pour l'instant)
                bunny('Instrument Sans', {
                    weights: [400],
                }),
                bunny('Pixelify Sans', {
                    weights: [600, 700],
                }),
                bunny('Redacted Script', {
                    weights: [400],
                }),
            ],
        }),
        tailwindcss(),
    ],
    server: {
        watch: {
            ignored: ['**/storage/framework/views/**'],
        },
    },
});
