import {
    defineConfig
} from 'vite';
import laravel from 'laravel-vite-plugin';
import tailwindcss from "@tailwindcss/vite";

export default defineConfig({
    plugins: [
        laravel({
            input: [
                // Public site (TailwindCSS v4)
                'resources/css/app.css',
                'resources/js/app.js',
                'resources/js/site-booking.js',
                'resources/js/site-alpine.js',
                // Visitor analytics beacon — public layout only
                'resources/js/analytics.js',
                // Design language v1 — scoped to layouts that opt in
                'resources/css/auth.css',
                'resources/js/auth-alpine.js',
                // Admin panel (Bootstrap 5 + AdminLTE 4)
                'resources/css/admin.css',
                'resources/js/admin.js',
            ],
            refresh: true,
        }),
        tailwindcss(),
    ],
    server: {
        cors: true,
        watch: {
            ignored: ['**/storage/framework/views/**'],
        },
    },
});
