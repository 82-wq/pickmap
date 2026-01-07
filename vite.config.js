import {defineConfig} from 'vite';
import laravel from 'laravel-vite-plugin';

export default defineConfig({
    plugins: [
        laravel({
            input: [
                // 'resources/css/app.css',
                'resources/js/app.js',
            ],
            refresh: false,
        }),
    ],
    // server: {
    //     host: 'localhost', // or your actual host
    //     port: 8000,
    //     strictPort: true,
    //     https: false, // set to true if using HTTPS
    // },
});
