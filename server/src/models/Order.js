import { model, Schema } from '../database/index.js';
import { required } from './parts.js';

const itemSchema = new Schema(
    {
        courseId: required(Number),
        title: required(String), // the name and the price on the day of the order
        mode: { type: String, enum: ['online', 'offline', 'recorded'], required: true },
        batch: String, // WEB-05, for a course with numbered batches
        price: { type: Number, min: 0, required: true }, // without the coupon
        discount: { type: Number, min: 0 }, // what the coupon takes off this course
        isClosed: { type: Boolean }, // the admin took this course back in the dashboard, the others stay
        version: String, // of the modules and classes on that day, see getVersion in utils/prices.js
    },
    { _id: false }
);

/* cash: paid at the campus. eps, bkash: paid online, see utils/onlinePayments.js.
   The oldest orders have bkash, nagad or rocket with the number of the sender, and no mode */
const paymentSchema = new Schema(
    {
        method: required(String), // id in checkoutPage.paymentMethods
        sender: String,
        transactionId: String, // ours
        paymentId: String, // of bKash
        trxId: String, // of bKash, the student has it in the SMS
        mode: { type: String, enum: ['sandbox', 'live'] }, // sandbox: a test, without real money
        paidAt: Date, // EPS or bKash said that the money is there
    },
    { _id: false }
);

/* A student buys one or more courses.
   pending    waits for the cash, or for the answer of EPS or bKash
   confirmed  the payment is there, the student is in the course
   cancelled  not paid */
const orderSchema = new Schema(
    {
        number: { type: String, required: true, unique: true }, // the student sees it: PP-482913
        user: { type: Schema.Types.ObjectId, ref: 'User', required: true, index: true },
        name: required(String),
        phone: required(String),
        email: required(String),
        language: { type: String, enum: ['bn', 'en'] }, // of the website that day, for the emails about the order
        items: [itemSchema],
        coupon: String,
        discount: { type: Number, default: 0 }, // what the coupon takes off
        total: { type: Number, min: 0, required: true },
        payment: paymentSchema, // a free order has none
        status: { type: String, enum: ['pending', 'confirmed', 'cancelled'], default: 'pending' },
    },
    { timestamps: true }
);

/* One payment is for one order. After "cancelled" the student can use it again */
orderSchema.index(
    { 'payment.method': 1, 'payment.transactionId': 1 },
    {
        unique: true,
        partialFilterExpression: {
            'payment.transactionId': { $exists: true },
            status: { $in: ['pending', 'confirmed'] },
        },
    }
);

export const Order = model('Order', orderSchema);
