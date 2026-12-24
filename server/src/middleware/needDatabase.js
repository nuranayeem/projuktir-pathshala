import { messages } from '../constants/messages.js';
import mongoose from '../database/index.js';

/* When MySQL can not be reached, the API answers 503 "Service Unavailable".
   The website then shows its 503 page (client/src/layout/ServerError).
   A connection that broke in the meantime is no reason for it: the question opens a new one. */
export async function needDatabase(request, response, next) {
    try {
        await mongoose.connection.db.admin().ping();
    } catch (error) {
        console.error(`MySQL is not available: ${error.message}`);
        response.set('Retry-After', '60'); // seconds: try again in a minute
        return response.status(503).json({ message: messages.serviceUnavailable });
    }
    next();
}
