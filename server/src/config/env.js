import { fileURLToPath } from 'node:url';

/* All settings of the server. They come from the .env file */

function readRequired(name) {
    const value = process.env[name];
    if (!value) {
        throw new Error(`${name} is missing. Copy server/.env.example to server/.env and fill it in.`);
    }
    return value;
}

const isOnline = process.env.NODE_ENV === 'production'; // true on the real website
const dashboardUrls = process.env.DASHBOARD_URL || (isOnline ? '' : 'http://localhost:5174');

export const config = {
    port: Number(process.env.PORT) || 5000,
    mysqlUrl: readRequired('MYSQL_URL'),
    jwtSecret: readRequired('JWT_SECRET'),
    siteUrl: (process.env.SITE_URL || 'https://www.projuktirpathshalabd.com').replace(/\/+$/, ''), // for Google
    eduexUrl: (process.env.EDUEX_URL || '').replace(/\/+$/, ''), // the Laravel dashboard (docs/eduex-dashboard.md)
    dashboardKey: process.env.DASHBOARD_KEY || '', // EduEx changes the website with it
    clientFolder: fileURLToPath(new URL('../../../client', import.meta.url)), // the website (Next.js)
    uploadsFolder: process.env.UPLOADS_FOLDER || fileURLToPath(new URL('../../uploads', import.meta.url)),
    dashboardUrls: dashboardUrls.split(',').map((url) => url.trim().replace(/\/+$/, '')), // may use the API
    isOnline,
    epsTestUrl: isOnline ? '' : process.env.EPS_TEST_URL || '', // a small EPS of our own, for the tests
    bkashTestUrl: isOnline ? '' : process.env.BKASH_TEST_URL || '',
    // Only without a dashboard: utils/paymentSettings.js
    eps: {
        mode: process.env.EPS_MODE === 'live' ? 'live' : 'sandbox',
        merchantId: process.env.EPS_MERCHANT_ID,
        storeId: process.env.EPS_STORE_ID,
        username: process.env.EPS_USERNAME,
        password: process.env.EPS_PASSWORD,
        hashKey: process.env.EPS_HASH_KEY,
    },
};
