import { existsSync } from 'node:fs';
import express from 'express';
import cookieParser from 'cookie-parser';
import helmet from 'helmet';
import { config } from './config/env.js';
import { showHomePage, showLegalPage, showSeminarPage } from './controllers/seoController.js';
import { allowDashboard } from './middleware/allowDashboard.js';
import { handleErrors, notFound } from './middleware/errorHandler.js';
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

/* The API of the dashboard: docs/dashboard-api.md */
app.use('/api', allowDashboard);
app.use('/api/admin', adminRoutes, notFound);
if (!config.isOnline) app.use('/api/docs', docsRoutes);

app.use(express.json({ limit: '50kb' }));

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

/* Online the same server also shows the React website, after "npm run build" */
if (config.isOnline && existsSync(config.clientFolder)) {
    app.get('/', showHomePage);
    app.use(express.static(config.clientFolder));
    app.get('/legal/:id', showLegalPage);
    app.get('/seminars/:id', showSeminarPage);
    app.get('/{*path}', (request, response) => {
        response.sendFile('index.html', { root: config.clientFolder });
    });
}

app.use(handleErrors);
