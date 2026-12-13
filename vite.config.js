import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';

export default defineConfig({
    plugins: [
        laravel({
            input: [
                'resources/css/app.css',
                'resources/css/cinematic.css',
                'resources/js/app.js',
                'resources/css/home-story.css',
                'resources/js/home-story.js',
                'resources/js/cinematic-pages.js',
            ],
            refresh: true,
        }),
    ],

    // Share GSAP across the independently loaded homepage and inner-page engines.
    build: {
        rollupOptions: {
            output: {
                manualChunks: {
                    gsap: ['gsap'],
                },
            },
        },
    },
});
