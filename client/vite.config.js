import { defineConfig } from 'vite';
import react from '@vitejs/plugin-react';

export default defineConfig({
    plugins: [react()],
    server: {
        port: 5173,
        // The "server" folder: the API and the pictures from the dashboard
        proxy: { '/api': 'http://localhost:5000', '/uploads': 'http://localhost:5000' },
    },
});
