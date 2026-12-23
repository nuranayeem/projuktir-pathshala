import mongoose from 'mongoose';
import { messages } from '../constants/messages.js';

/* When the database can not be reached, the API answers 503 "Service Unavailable".
   The website then shows its 503 page (client/src/layout/ServerError).

   A broken connection alone is not a reason for it: Vercel stops a function that has no visitors,
   and the connection breaks in that time. The ping connects again, or fails after 5 seconds
   (serverSelectionTimeoutMS in config/database.js). */
export async function needDatabase(request, response, next) {
    const { connection } = mongoose;

    try {
        if (connection.readyState !== mongoose.ConnectionStates.connected) await connection.db.admin().ping();
    } catch (error) {
        console.error(`MongoDB is not available: ${error.message}`);
        response.set('Retry-After', '60'); // seconds: try again in a minute
        return response.status(503).json({ message: messages.serviceUnavailable });
    }
    next();
}
