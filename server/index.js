import express from 'express';
import { app as api } from './src/app.js';
import { connectDatabase } from './src/config/database.js';
import { messages } from './src/constants/messages.js';

/* Only for Vercel: it runs the whole API as one function and finds it here (index.js).
   On a computer or a normal server "npm start" runs src/index.js instead.
   See docs/deploy-vercel.md */

const app = express();
let database = null;

/* The first request of a new function instance connects to MongoDB, the next ones reuse it */
app.use(async (request, response, next) => {
    try {
        database ||= connectDatabase();
        await database;
        next();
    } catch (error) {
        database = null;
        console.error(`MongoDB is not available: ${error.message}`);
        response.set('Retry-After', '60');
        response.status(503).json({ message: messages.serviceUnavailable });
    }
});

app.use(api);

export default app;
