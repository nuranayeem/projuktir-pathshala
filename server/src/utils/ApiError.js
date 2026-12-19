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
