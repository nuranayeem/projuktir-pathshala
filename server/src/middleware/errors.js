import { messages } from '../messages.js';

/* An error the visitor may read.

   throw new ApiError(400, messages.wrongFields, { email: messages.email });

   status   400 wrong data, 401 not signed in, 404 not found …
   message  { bn, en }
   fields   the message for every wrong field of a form (optional) */
export class ApiError extends Error {
    constructor(status, message, fields) {
        super(message.en);
        this.status = status;
        this.text = message;
        this.fields = fields;
    }
}

export function notFound() {
    throw new ApiError(404, messages.notFound);
}

/* Every error of the API ends here */
export function handleErrors(error, request, response, next) {
    if (response.headersSent) return next(error);

    if (error instanceof ApiError) {
        return response.status(error.status).json({ message: error.text, fields: error.fields });
    }

    // Wrong JSON or a too big request
    if (error.status >= 400 && error.status < 500) {
        return response.status(error.status).json({ message: messages.wrongFields });
    }

    // Our own mistake: the details are only for the developer
    console.error(error);
    response.status(500).json({ message: messages.serverError });
}
