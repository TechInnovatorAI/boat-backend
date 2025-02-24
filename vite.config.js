import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
import vue from '@vitejs/plugin-vue';

export default defineConfig({
    server: {
        strictPort: true,
        port: 5173,
        host: '0.0.0.0',
        origin: 'http://localhost:5173',
        hmr: {
            // clientPort: 5173,
            host: 'localhost:6162',
            // protocol: 'ws'
        },
        watch: {
            usePolling: true
        },
    },
    plugins: [
        laravel({
                input: ['resources/css/app.css', 'resources/js/app.js'],
                refresh: true,
        }),
        vue(),
    ],
});