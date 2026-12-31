import * as bkash from './bkash.js';
import * as eps from './eps.js';

/* The ways to pay online, by the id in checkoutPage.paymentMethods. Each has
   startPayment(order)   { payUrl, paymentId }: the page where the student pays
   takePayment(payment)  only bKash: the money moves with this, after the student came back
   readPayment(payment)  { answer, trxId }: "paid", "waiting", "failed" or "wrong" */
export const onlinePayments = { bkash, eps };

export const isOnlinePayment = (payment) => Boolean(payment && Object.hasOwn(onlinePayments, payment.method));
