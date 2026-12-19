import { existsSync } from 'node:fs';
import { fileURLToPath } from 'node:url';
import express from 'express';
import cookieParser from 'cookie-parser';
import helmet from 'helmet';
import { config } from './config/env.js';
import { handleErrors, notFound } from './middleware/errorHandler.js';
import { accountRoutes } from './routes/accountRoutes.js';
import { commentRoutes } from './routes/commentRoutes.js';
import { contentRoutes } from './routes/contentRoutes.js';
import { messageRoutes } from './routes/messageRoutes.js';
import { subscriberRoutes } from './routes/subscriberRoutes.js';

export const app = express();

/* Online the hosting stands between the visitor and this server. This gives the real address of
   every visitor, so the limits in middleware/rateLimit.js count each visitor alone */
if (config.isOnline) app.set('trust proxy', 1);

app.use(
    helmet({
        contentSecurityPolicy: false, // photos, fonts and videos come from other websites
        referrerPolicy: { policy: 'strict-origin-when-cross-origin' }, // YouTube and the map need it
    })
);
app.use(express.json({ limit: '50kb' }));
app.use(cookieParser());

/* One line for each part of the API */
app.use('/api/content', contentRoutes);
app.use('/api/account', accountRoutes);
app.use('/api/comments', commentRoutes);
app.use('/api/messages', messageRoutes);
app.use('/api/subscribers', subscriberRoutes);
app.use('/api', notFound);

/* Online the same server also shows the React website, after "npm run build" */
const clientFolder = fileURLToPath(new URL('../../client/dist', import.meta.url));

if (config.isOnline && existsSync(clientFolder)) {
    app.use(express.static(clientFolder));
    app.get('/{*path}', (request, response) => response.sendFile('index.html', { root: clientFolder }));
}

app.use(handleErrors);
