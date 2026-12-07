import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';

export default defineConfig({
    plugins: [
        laravel({
            input: ['resources/css/site.css', 'resources/css/shop.css', 'resources/js/site.js', 'resources/js/shop.js', 'resources/css/admin.css'],
            refresh: true,
        }),
    ],
    server: { watch: { ignored: ['**/storage/framework/views/**'] } },
});
