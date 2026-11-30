import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';

export default defineConfig({
    plugins: [
        laravel({
            input: ['resources/css/resume.css', 'resources/js/resume.js'],
            refresh: true,
        }),
    ],
    resolve: {
        // Bundle a single jQuery: jquery.terminal ships its own copy otherwise.
        dedupe: ['jquery'],
    },
    server: {
        watch: {
            ignored: ['**/storage/framework/views/**'],
        },
    },
});
