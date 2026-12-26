import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
import { adminFiles, appFiles } from './vite-files.js';

export default defineConfig({
  plugins: [
    laravel({
      input: [...appFiles(), ...adminFiles()],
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
