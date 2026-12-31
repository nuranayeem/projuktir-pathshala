import mongoose from '../database/index.js';
import { Order } from '../models/Order.js';
import { sendOrderNotice } from './emails.js';
import { onlinePayments } from './onlinePayments.js';

/* The orders paid with EPS or bKash. Only the answer of EPS or bKash changes them, never what stands in an address */

const MINUTE = 60 * 1000;
const DAY = 24 * 60 * MINUTE;
const CHECK_EVERY = 2 * MINUTE;
const LOOK_BACK = 3 * DAY; // a payment is not there later than that

/* Asks about the payment and saves the answer: "paid", "waiting", "failed" or "wrong", null when nobody
   answers. A payment that failed cancels the order, and with isOver also one that still waits: the
   student left the page to pay. When the money comes after all, watchPayments finds it */
export async function askAboutPayment(order, isOver = false) {
    const payment = { ...readFields(order.payment), mode: order.payment.mode ?? 'sandbox' }; // the first ones had none
    let answer;
    let trxId;
    try {
        ({ answer, trxId } = await onlinePayments[payment.method].readPayment({ ...payment, total: order.total }));
    } catch {
        return null;
    }
    if (answer === 'paid') {
        order.set('payment', { ...payment, ...(trxId && { trxId }), paidAt: new Date() }); // our database only saves whole fields
        order.status = 'confirmed';
    } else if (order.status === 'pending' && (answer === 'failed' || (isOver && answer === 'waiting'))) {
        order.status = 'cancelled';
    } else {
        return answer;
    }
    await order.save();
    if (answer === 'paid') sendOrderNotice(order);
    return answer;
}

function readFields({ method, transactionId, paymentId, mode }) {
    return { method, transactionId, ...(paymentId && { paymentId }), mode };
}

/* A student can pay and close the browser, or pay on an old page of EPS that was still open. Nobody comes
   back then, so the server asks by itself: often in the first hour, later less and less */
export async function checkOpenPayments(lastAsked = new Map()) {
    const now = Date.now();
    const orders = await Order.find({
        $or: Object.keys(onlinePayments).map((method) => ({ 'payment.method': method })),
        createdAt: mongoose.trusted({ $gte: new Date(now - LOOK_BACK) }),
    });

    for (const order of orders) {
        const { paidAt, sender } = order.payment; // sender: an old order, our team looks for the money
        if (paidAt || sender || order.status === 'confirmed') continue;
        const age = now - order.createdAt;
        if (now - (lastAsked.get(order.number) ?? 0) < age / 10) continue;

        lastAsked.set(order.number, now);
        const wasCancelled = order.status === 'cancelled';
        const answer = await askAboutPayment(order, age > DAY);
        if (answer === 'paid' && wasCancelled) {
            console.log(`${order.payment.method}: the order ${order.number} was cancelled, but it is paid. It is confirmed now`);
        }
    }
}

export function watchPayments() {
    const lastAsked = new Map();
    let isBusy = false;

    async function check() {
        if (isBusy) return;
        isBusy = true;
        await checkOpenPayments(lastAsked).catch((error) => console.error('Open payments:', error.message));
        isBusy = false;
    }
    setInterval(check, CHECK_EVERY).unref();
    check();
}
