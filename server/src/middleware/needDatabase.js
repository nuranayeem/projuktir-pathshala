import mongoose from 'mongoose';
import { messages } from '../constants/messages.js';

/* When the database is not connected (it stopped, or the connection broke),
   the API answers 503 "Service Unavailable" at once, in place of waiting and then failing.
   The website then shows its 503 page (client/src/layout/ServerError). */
export function needDatabase(request, response, next) {
    if (mongoose.connection.readyState === mongoose.ConnectionStates.connected) return next();

    response.set('Retry-After', '60'); // seconds: try again in a minute
    response.status(503).json({ message: messages.serviceUnavailable });
}
