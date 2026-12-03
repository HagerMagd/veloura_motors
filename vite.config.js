
import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';

export default defineConfig({
    plugins: [
        laravel({
            input: [
                'resources/css/app.css',
                'resources/js/app.js',

                // Veloura Motors - 3D Experience
                'resources/css/veloura-hero.css',
                'resources/js/veloura-hero.js',
            ],
            refresh: true,
        }),
    ],
});
