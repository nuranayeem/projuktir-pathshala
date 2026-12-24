import mongoose from '../database/index.js';
import { messages } from '../constants/messages.js';
import { ApiError } from '../utils/ApiError.js';

/* For addresses with :id. A wrong id is "not found" */
export function checkId(request, response, next) {
    if (!mongoose.isValidObjectId(request.params.id)) throw new ApiError(404, messages.notFound);
    next();
}
