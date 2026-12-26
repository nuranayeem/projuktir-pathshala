import express from 'express';
import cookieParser from 'cookie-parser';
import helmet from 'helmet';
import { config } from './config/env.js';
import { allowDashboard } from './middleware/allowDashboard.js';
import { handleErrors, notFound } from './middleware/errorHandler.js';
import { needDatabase } from './middleware/needDatabase.js';
import { accountRoutes } from './routes/accountRoutes.js';
import { adminRoutes } from './routes/adminRoutes.js';
import { commentRoutes } from './routes/commentRoutes.js';
import { contentRoutes } from './routes/contentRoutes.js';
import { docsRoutes } from './routes/docsRoutes.js';
import { messageRoutes } from './routes/messageRoutes.js';
import { orderRoutes } from './routes/orderRoutes.js';
import { registrationRoutes } from './routes/registrationRoutes.js';
import { seoRoutes } from './routes/seoRoutes.js';
import { subscriberRoutes } from './routes/subscriberRoutes.js';
import { tellVisit } from './utils/visit.js';

export const app = express();

/* Online the hosting stands between the visitor and this server. This gives the real address of
   every visitor, so the limits in middleware/rateLimit.js count each visitor alone */
if (config.isOnline) app.set('trust proxy', 1);

app.use(
    helmet({
        contentSecurityPolicy: false, // photos, fonts and videos come from other websites
        crossOriginResourcePolicy: { policy: 'cross-origin' }, // the dashboard shows our pictures
        referrerPolicy: { policy: 'strict-origin-when-cross-origin' }, // YouTube and the map need it
    })
);
app.use(cookieParser());

/* The other addresses under /api belong to the dashboard (EduEx). The website hands them over:
   client/next.config.mjs has the same list */
const OUR_API = /^\/api(\/(admin|content|account|comments|orders|registrations|subscribers|docs)(\/|$)|\/?$)/;

function isForEduex({ path, headers }) {
    if (path === '/api/messages') return Boolean(headers.authorization); // both have it: next.config.mjs
    return path.startsWith('/api/') && !OUR_API.test(path);
}

app.use((request, response, next) => {
    if (!showWebsite) return next();
    tellVisit(request);
    return isForEduex(request) ? showWebsite(request, response) : next();
});

/* The API of the dashboard: docs/dashboard-api.md */
app.use('/api', allowDashboard);
app.use('/api', needDatabase); // 503 while the database is not connected
app.use('/api/admin', adminRoutes, notFound);
if (!config.isOnline) app.use('/api/docs', docsRoutes);

app.use('/api', express.json({ limit: '50kb' })); // not for the pages of EduEx: they need what was sent as it is

/* One line for each part of the API */
app.use('/api/content', contentRoutes);
app.use('/api/account', accountRoutes);
app.use('/api/comments', commentRoutes);
app.use('/api/messages', messageRoutes);
app.use('/api/orders', orderRoutes);
app.use('/api/registrations', registrationRoutes);
app.use('/api/subscribers', subscriberRoutes);
app.use('/api', notFound);

/* Pictures and videos from the dashboard. A file never changes, a new one gets a new name */
app.use('/uploads', express.static(config.uploadsFolder, { maxAge: '30d', immutable: true }), notFound);

/* robots.txt and sitemap.xml for Google */
app.use(seoRoutes);

/* Online the same server also shows the website (Next.js), after "npm run build": see website.js */
let showWebsite = null;

export function setWebsite(handler) {
    showWebsite = handler;
}

app.use((request, response, next) => (showWebsite ? showWebsite(request, response) : next()));

app.use(handleErrors);
