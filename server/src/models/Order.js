import { model, Schema } from '../database/index.js';
import { required } from './parts.js';

const itemSchema = new Schema(
    {
        courseId: required(Number),
        title: required(String), // the name and the price on the day of the order
        mode: { type: String, enum: ['online', 'offline', 'recorded'], required: true },
        price: { type: Number, min: 0, required: true }, // without the coupon
    },
    { _id: false }
);

/* The student sends the money first and writes the Transaction ID here */
const paymentSchema = new Schema(
    {
        method: required(String), // id in checkoutPage.paymentMethods
        sender: required(String), // always 01XXXXXXXXX
        transactionId: required(String),
    },
    { _id: false }
);

/* A student buys one or more courses.
   pending    our team has to look for the payment
   confirmed  the payment is there, the student is in the course
   cancelled  the payment was not found */
const orderSchema = new Schema(
    {
        number: { type: String, required: true, unique: true }, // the student sees it: PP-482913
        user: { type: Schema.Types.ObjectId, ref: 'User', required: true, index: true },
        name: required(String),
        phone: required(String),
        email: required(String),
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
