/* Settings of Next.js: https://nextjs.org/docs/app/api-reference/config/next-config-js */

// Our API server (the "server" folder). Online it is the same server, see server/src/index.js
const API_URL = (process.env.API_URL || 'http://127.0.0.1:5000').replace(/\/+$/, '');

// The dashboard (EduEx). /ppi-admin of the website goes to its page to sign in
const isDevelopment = process.env.NODE_ENV === 'development';
const DASHBOARD_URL = (process.env.DASHBOARD_URL || (isDevelopment ? 'http://localhost:8011' : '')).replace(/\/+$/, '');

/** @type {import('next').NextConfig} */
const nextConfig = {
    turbopack: { root: import.meta.dirname }, // this folder, not the project folder above it

    async redirects() {
        if (!DASHBOARD_URL) return [];
        return [{ source: '/ppi-admin', destination: `${DASHBOARD_URL}/ppi-admin`, permanent: false }];
    },

    // The API, the pictures from the dashboard, robots.txt and sitemap.xml come from the API server
    async rewrites() {
        return {
            beforeFiles: [
                { source: '/api/:path*', destination: `${API_URL}/api/:path*` },
                { source: '/uploads/:path*', destination: `${API_URL}/uploads/:path*` },
                { source: '/robots.txt', destination: `${API_URL}/robots.txt` },
                { source: '/sitemap.xml', destination: `${API_URL}/sitemap.xml` },
                // The browser asks for it by itself: the logo, the icon of the website (app/layout.jsx)
                { source: '/favicon.ico', destination: '/images/logo.png' },
            ],
        };
    },
};

export default nextConfig;
