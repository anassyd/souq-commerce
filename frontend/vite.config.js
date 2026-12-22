import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
import { bunny } from 'laravel-vite-plugin/fonts';
import tailwindcss from '@tailwindcss/vite';

// The Laravel app lives in ../backend: built files go to ../backend/public/build,
// where Laravel's @vite() reads them.
export default defineConfig({
    plugins: [
        laravel({
            input: ['css/app.css', 'js/app.js'],
            publicDirectory: '../backend/public',
            buildDirectory: 'build',
            refresh: ['views/**', '../backend/routes/**', '../backend/app/**'],
            fonts: [
                bunny('Poppins', {
                    weights: [400, 500, 600, 700, 800],
                }),
            ],
        }),
        tailwindcss(),
    ],
    server: {
        watch: {
            ignored: ['**/storage/framework/views/**', '**/vendor/**'],
        },
    },
});
