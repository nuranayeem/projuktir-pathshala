import { messages } from '../constants/messages.js';
import { ApiError } from '../utils/ApiError.js';
import { findSignedInUser } from '../utils/session.js';

export async function requireUser(request, response, next) {
    request.user = await findSignedInUser(request);
    if (!request.user) throw new ApiError(401, messages.notSignedIn);
    next();
}
