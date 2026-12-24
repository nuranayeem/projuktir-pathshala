/* Settings of Next.js: https://nextjs.org/docs/app/api-reference/config/next-config-js */

// Our API server (the "server" folder). Online it is the same server, see server/src/index.js
const API_URL = (process.env.API_URL || 'http://127.0.0.1:5000').replace(/\/+$/, '');

// The server of the dashboard (EduEx). The dashboard has the address of the website: /ppi-admin, /admin, /student ...
// Its side is app/Site/OneDomain.php
const isDevelopment = process.env.NODE_ENV === 'development';
const DASHBOARD_URL = (process.env.DASHBOARD_URL || (isDevelopment ? 'http://localhost:8011' : '')).replace(/\/+$/, '');

// The first word of its addresses. /courses, /blog, /contact ... are pages of the website
const DASHBOARD_PAGES = [
    ...['ppi-admin', 'admin', 'instructor', 'student', 'site-door', 'site-language', 'license'],
    ...['login', 'logout', 'register', 'forgot-password', 'reset-password', 'two-factor-challenge', 'user', 'email'],
    ...['payment', 'enrollment', 'coupons', 'subscriptions', 'bundles', 'events', 'verify-certificate'],
    ...['become-instructor', 'instructors', 'testimonials', 'faq', 'pages', 'terms-conditions', 'newsletter'],
    ...['sanctum', 'cron', 'storage', 'assets', 'packages', 'themes', 'OneSignalSDKWorker.js'],
].join('|');

// The addresses under /api that our API has. All others belong to the apps of the dashboard
const OUR_API = 'admin|content|account|comments|messages|orders|registrations|subscribers|docs';

const dashboardAddresses = [
    // Two lines: with :path* Vercel asks for "/admin/", and the server sends that on to its own address
    { source: `/:page(${DASHBOARD_PAGES})`, destination: '/:page' },
    { source: `/:page(${DASHBOARD_PAGES})/:path+`, destination: '/:page/:path+' },
    { source: '/courses/:id/checkout', destination: '/courses/:id/checkout' },
    { source: '/courses/:id/reviews', destination: '/courses/:id/reviews' },
    { source: '/courses/:id/reviews/:path+', destination: '/courses/:id/reviews/:path+' },
    { source: `/api/:part((?!(?:${OUR_API})(?:/|$)).+)`, destination: '/api/:part' },
    // Both have /api/messages: the website sends a message there, the app of the dashboard signs in with a token
    { source: '/api/messages/:path+', destination: '/api/messages/:path+' },
    { source: '/api/messages', has: [{ type: 'header', key: 'authorization' }], destination: '/api/messages' },
];

/** @type {import('next').NextConfig} */
const nextConfig = {
    turbopack: { root: import.meta.dirname }, // this folder, not the project folder above it

    // Pages of a person: never kept by Vercel for the next visitor
    async headers() {
        const headers = [{ key: 'x-vercel-enable-rewrite-caching', value: '0' }];
        return DASHBOARD_URL ? dashboardAddresses.map(({ source, has }) => ({ source, has, headers })) : [];
    },

    // The API, the pictures from the dashboard, robots.txt and sitemap.xml come from the API server
    async rewrites() {
        return {
            beforeFiles: [
                ...(DASHBOARD_URL ? dashboardAddresses : []).map(({ destination, ...address }) => ({
                    ...address,
                    destination: DASHBOARD_URL + destination,
                })),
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
