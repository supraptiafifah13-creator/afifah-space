import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
import tailwindcss from '@tailwindcss/vite';

export default defineConfig({
    plugins: [
        laravel({
            input: [
                'resources/css/app.css',
                'resources/css/admin-experience.css',
                'resources/css/admin-profile.css',
                'resources/css/admin-analytics.css',
                'resources/css/admin-project.css',
                'resources/css/admin-competency.css',
                'resources/css/admin-achievement.css',
                'resources/css/admin-activity.css',
                'resources/css/portfolio-achievements.css',
                'resources/css/portfolio-hero-stats.css',
                'resources/js/app.js',
                'resources/js/admin.js',
            ],
            refresh: true,
        }),
        tailwindcss(),
    ],
});
