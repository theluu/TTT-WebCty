import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
import vue from '@vitejs/plugin-vue';

export default defineConfig({
    plugins: [
        laravel({
            input: ['resources/js/app.js', 'resources/css/fonts-ja.css', 'resources/css/fonts-ko.css'],
            ssr: 'resources/js/ssr.js',
            refresh: true,
        }),
        vue({
            template: { transformAssetUrls: { base: null, includeAbsolute: false } },
        }),
    ],
    // Bundle all dependencies into bootstrap/ssr so the production image needs no node_modules.
    ssr: { noExternal: true },
    server: {
        watch: { ignored: ['**/storage/framework/views/**'] },
    },
});
