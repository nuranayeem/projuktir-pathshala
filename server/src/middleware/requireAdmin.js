import { createHash, timingSafeEqual } from 'node:crypto';
import { config } from '../config/env.js';
import { messages } from '../constants/messages.js';
import { ApiError } from '../utils/ApiError.js';
import { findSignedInUser } from '../utils/session.js';

/* An admin: signed in on the website, or EduEx with the secret key of the settings */
export async function requireAdmin(request, response, next) {
    if (request.get('X-Dashboard-Key')) {
        if (!isDashboardKey(request.get('X-Dashboard-Key'))) throw new ApiError(401, messages.notSignedIn);
        return next();
    }

    const user = await findSignedInUser(request);

    if (!user) throw new ApiError(401, messages.notSignedIn);
    if (user.role !== 'admin') throw new ApiError(403, messages.onlyAdmin);

    request.user = user;
    next();
}

/* A short key could be guessed, so it does not count */
function isDashboardKey(sent) {
    const hash = (text) => createHash('sha256').update(text).digest();
    return config.dashboardKey.length >= 32 && timingSafeEqual(hash(sent), hash(config.dashboardKey));
}
