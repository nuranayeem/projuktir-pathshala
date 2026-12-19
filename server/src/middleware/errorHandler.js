import { messages } from '../constants/messages.js';
import { ApiError } from '../utils/ApiError.js';

export function notFound() {
    throw new ApiError(404, messages.notFound);
}

/* Every error of the API ends here */
export function handleErrors(error, request, response, next) {
    if (response.headersSent) return next(error);

    if (error instanceof ApiError) {
        return response.status(error.status).json({ message: error.text, fields: error.fields });
    }

    // Wrong JSON, a too big request or a wrong filter in the address
    if ((error.status >= 400 && error.status < 500) || error.name === 'CastError') {
        return response.status(error.status || 400).json({ message: messages.wrongFields });
    }

    // Our own mistake: the details are only for the developer
    console.error(error);
    response.status(500).json({ message: messages.serverError });
}
