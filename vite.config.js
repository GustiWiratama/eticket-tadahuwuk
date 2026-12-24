import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
import { bunny } from 'laravel-vite-plugin/fonts';
import tailwindcss from '@tailwindcss/vite';

export default defineConfig({
    plugins: [
        laravel({
input: [
    'resources/css/app.css',
    'resources/js/app.js',
    'resources/css/filament/tadahuwuk-petugas/theme.css',
    'resources/css/filament/tadahuwuk-pengelola/theme.css',
],
            refresh: true,
            fonts: [
                bunny('Instrument Sans', {
                    weights: [400, 500, 600],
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

laravel({
    input: [
        'resources/css/app.css',
        'resources/js/app.js',
        'resources/js/create.js',
    ],
    refresh: true,
});

laravel({
    input: [
        'resources/css/app.css',
        'resources/js/app.js',
        'resources/js/detail-pemesanan.js',
    ],
    refresh: true,
});

