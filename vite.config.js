import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
import { bunny } from 'laravel-vite-plugin/fonts';
import tailwindcss from '@tailwindcss/vite';

export default defineConfig({
    plugins: [
        laravel({
            input: ['resources/css/app.css', 'resources/js/app.js'],
            refresh: true,
            fonts: [
                bunny('Fraunces', {
                    alias: 'display',
                    weights: [400, 600, 700],
                    subsets: ['latin'],
                    display: 'swap',
                    optimizedFallbacks: false,
                    fallbacks: ['Georgia', 'serif'],
                }),
                bunny('Plus Jakarta Sans', {
                    alias: 'sans',
                    weights: [400, 500, 600, 700],
                    subsets: ['latin'],
                    display: 'swap',
                    optimizedFallbacks: false,
                    fallbacks: ['system-ui', 'sans-serif'],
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
