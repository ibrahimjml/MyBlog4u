import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';

export default defineConfig({
  plugins: [
    laravel({
      input: ['resources/css/app.css', 
              'resources/js/app.js',
              'resources/js/prism.js',
              'resources/js/editor/tinymce.js',
              'resources/js/post/post.js',
              'resources/js/post/tags.js',
              'resources/js/medium-zoom.js',
              'resources/js/profile-card.js',
              'resources/js/blog-filter.js',
              'resources/js/dashboard/stats.js',
              'resources/js/twofactor/twofactor.js',
              'resources/js/timezone/timezone.js',
              'resources/js/notifications/notification.js',
              'resources/js/comments/comment.js',
              'resources/css/custom/auth-animate.css'
              ],
      refresh: true,
        }),
      ],
      server: {
            host: '0.0.0.0',
            port: 5173,
            hmr: {
                host: 'localhost',
                clientPort: 5173,
            },
        },
});
