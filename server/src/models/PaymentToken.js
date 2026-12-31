import { model, Schema } from '../database/index.js';

/* The sign in at bKash, see utils/bkash.js. It is in the database because bKash allows only two in an hour, also
   when the server starts again */
const paymentTokenSchema = new Schema({
    _id: String, // made from the account, which stays secret
    token: String,
    until: { type: Date, required: true }, // of the token, or of the time to wait after a refusal
    problem: String, // why bKash refused
});

export const PaymentToken = model('PaymentToken', paymentTokenSchema);
