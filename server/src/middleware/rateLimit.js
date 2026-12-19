import { rateLimit } from 'express-rate-limit';
import { messages } from '../constants/messages.js';

/* Stops robots: limit(10, 15) allows 10 requests in 15 minutes from one visitor */
export function limit(requests, minutes) {
    return rateLimit({
        windowMs: minutes * 60 * 1000,
        limit: requests,
        standardHeaders: 'draft-8',
        legacyHeaders: false,
        skip: () => process.env.NODE_ENV === 'test',
        handler: (request, response) => response.status(429).json({ message: messages.tooMany }),
    });
}
