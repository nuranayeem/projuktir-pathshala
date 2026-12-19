import { messages } from '../constants/messages.js';
import { ApiError } from '../utils/ApiError.js';
import { findSignedInUser } from '../utils/session.js';

export async function requireAdmin(request, response, next) {
    const user = await findSignedInUser(request);

    if (!user) throw new ApiError(401, messages.notSignedIn);
    if (user.role !== 'admin') throw new ApiError(403, messages.onlyAdmin);

    request.user = user;
    next();
}
