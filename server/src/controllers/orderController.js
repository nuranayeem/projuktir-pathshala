import { randomInt } from 'node:crypto';
import { messages } from '../constants/messages.js';
import { config } from '../config/env.js';
import { Order } from '../models/Order.js';
import { ApiError } from '../utils/ApiError.js';
import { checkForm, oneOf, phone, text } from '../utils/checkForm.js';
import { readLanguage, sendOrderNotice } from '../utils/emails.js';
import { makeTransactionId } from '../utils/eps.js';
import { oneAtATime } from '../utils/oneAtATime.js';
import { isOnlinePayment, onlinePayments } from '../utils/onlinePayments.js';
import { askAboutPayment } from '../utils/paymentOrders.js';
import { findMode, isCashOn } from '../utils/paymentSettings.js';
import { MAX_ITEMS, readCoupon, readItems } from '../utils/prices.js';
import { findSignedInUser } from '../utils/session.js';

const METHODS = ['cash', ...Object.keys(onlinePayments)]; // the ids in checkoutPage.paymentMethods

/* GET /api/orders: the orders of the signed in student, the newest first.
   An online payment that did not work is no order for the student */
export async function getMyOrders(request, response) {
    const orders = await Order.find({ user: request.user._id }).sort({ createdAt: -1 });
    await Promise.all(orders.filter(isWaitingOnline).map((order) => askAboutPayment(order)));
    const isShown = ({ status, payment }) => status !== 'cancelled' || !isOnlinePayment(payment) || payment.sender || payment.paidAt;
    response.json({ orders: orders.filter(isShown).map(toPublic) });
}

/* GET /api/orders/methods: { methods, tests }, how this student can pay now. tests: the ones without real money */
export async function getMethods(request, response) {
    const modes = { cash: (await isCashOn()) ? 'live' : null };
    for (const method of Object.keys(onlinePayments)) modes[method] = await findMode(method, request.user);
    response.json({
        methods: METHODS.filter((method) => modes[method]),
        tests: METHODS.filter((method) => modes[method] === 'sandbox'),
    });
}

/* POST /api/orders/coupon  { code, items }: what the coupon takes off */
export async function checkCoupon(request, response) {
    const items = await readItems(request.body?.items);
    const { code, discount } = await readCoupon(request.body.code, items, await findSignedInUser(request));
    response.json({ code, discount });
}

/* POST /api/orders  { items, coupon, total, name, phone, method }
   total: what the student saw. When a price has changed since then, nothing is saved.
   Gives { order }, for an online payment also payUrl: the page where the student pays */
export async function addOrder(request, response) {
    // Also one at a time for each course: two students can not take the last seat of a batch
    const sent = Array.isArray(request.body?.items) ? request.body.items.slice(0, MAX_ITEMS) : [];
    const courses = [...new Set(sent.map((item) => item?.courseId).filter(Number.isInteger))].sort((a, b) => a - b);
    const work = [request.user.id, ...courses].reduceRight(
        (next, key) => () => oneAtATime(key, next),
        () => makeOrder(request, response, courses)
    );
    await work();
}

async function makeOrder(request, response, courses) {
    const { user, body } = request;
    await endOldPayments(user, courses); // first: the old order may hold the last seat
    const items = await readItems(body?.items);
    const coupon = body.coupon ? await readCoupon(body.coupon, items, user) : null;
    const total = items.reduce((sum, { price }) => sum + price, 0) - (coupon?.discount || 0);

    const { name, phone: mobile, method } = checkForm(body, {
        name: text(2, 60),
        phone,
        ...(total > 0 && { method: oneOf(METHODS) }),
    });
    if (body.total !== total) throw new ApiError(409, messages.priceChanged);
    const online = total > 0 ? onlinePayments[method] : undefined;
    const mode = online && (await findMode(method, user));
    if (online && !mode) throw new ApiError(503, messages.onlineOff);
    if (method === 'cash' && !(await isCashOn())) throw new ApiError(503, messages.cashOff);
    await checkNotBought(user, items);

    const transactionId = online && makeTransactionId();
    const { payUrl, paymentId } = online
        ? await online.startPayment({ mode, transactionId, total, name, phone: mobile, email: user.email, items })
        : {};

    const order = await saveOrder({
        user: user._id,
        name,
        phone: mobile,
        email: user.email,
        language: readLanguage(request),
        items: coupon ? items.map((item, index) => ({ ...item, discount: coupon.discounts[index] })) : items,
        coupon: coupon?.code,
        discount: coupon?.discount,
        total,
        payment: total > 0 ? { method, ...(online && { transactionId, mode }), ...(paymentId && { paymentId }) } : undefined,
        status: total > 0 ? 'pending' : 'confirmed', // nothing to check in a free order
    });
    if (!online) sendOrderNotice(order); // for the others when the money is there: paymentOrders.js
    response.status(201).json({ order: toPublic(order), ...(payUrl && { payUrl }) });
}

/* /api/orders/eps/<transactionId>, or with /back at the end when the student did not pay: EPS sends the
   student back here. What stands in the address does not count for the money, we ask EPS */
export async function finishEps(request, response) {
    const order = await findPayment('eps', request);
    if (order && !order.payment.paidAt) await askAboutPayment(order, request.params.result === 'back');
    showResult(order, response);
}

/* /api/orders/bkash/<transactionId>?paymentID=…&status=success, failure or cancel: bKash sends the student back here.
   The money only moves when we take it now, so nobody pays for an order that was cancelled in the meantime */
export async function finishBkash(request, response) {
    const order = await oneAtATime(`bkash ${request.params.transactionId}`, async () => {
        const found = await findPayment('bkash', request);
        if (!found || found.payment.paidAt) return found;

        const { paymentId, mode } = found.payment;
        if (request.query.paymentID !== paymentId) return found; // not from bKash
        const isTaken =
            request.query.status === 'success' &&
            found.status === 'pending' &&
            (await onlinePayments.bkash.takePayment({ paymentId, mode }));
        await askAboutPayment(found, !isTaken);
        return found;
    });
    showResult(order, response);
}

function findPayment(method, { params }) {
    return Order.findOne({ 'payment.method': method, 'payment.transactionId': String(params.transactionId) });
}

function showResult(order, response) {
    const isOpen = order && order.status !== 'cancelled';
    response.redirect(303, `${config.siteUrl}${isOpen ? `/orders?new=${order.number}` : '/checkout?payment=failed'}`);
}

function isWaitingOnline({ status, payment }) {
    return status === 'pending' && isOnlinePayment(payment) && Boolean(payment.transactionId) && !payment.sender;
}

/* The student left the page to pay and tries again. The old payment may be there after all */
async function endOldPayments(user, courses) {
    const orders = await Order.find({ user: user._id, status: 'pending' });
    const isAgain = (order) => order.items.some(({ courseId }) => courses.includes(courseId));
    for (const order of orders.filter(isWaitingOnline).filter(isAgain)) await askAboutPayment(order, true);
}

/* A course is bought once. Again only when its modules or classes have changed since the confirmed order */
async function checkNotBought(user, items) {
    const orders = await Order.find({ user: user._id });
    const active = orders.filter(({ status }) => status !== 'cancelled');
    const titles = [];

    for (const { courseId, title, version } of items) {
        const isSame = active
            .flatMap((order) => order.items.filter((item) => item.courseId === courseId && !item.isClosed).map((item) => ({ order, item })))
            // Not paid yet, bought in this version, or from the time before the versions
            .some(({ order, item }) => order.status === 'pending' || !item.version || item.version === version);
        if (isSame) titles.push(title);
    }
    if (titles.length === 0) return;

    await rememberVersions(active, items);
    throw new ApiError(409, fillTitles(messages.alreadyBought, titles.join(', ')));
}

/* An older order without a version gets the one of today, so the next change counts */
async function rememberVersions(orders, items) {
    for (const order of orders.filter((order) => order.items.some(({ version }) => !version) && hasCourse(order, items))) {
        order.items = order.items.map((item) => {
            const now = items.find(({ courseId }) => courseId === item.courseId);
            return { ...item.toObject(), version: item.version ?? now?.version };
        });
        await order.save();
    }
}

function fillTitles({ bn, en }, titles) {
    return { bn: bn.replace('{titles}', () => titles), en: en.replace('{titles}', () => titles) };
}

function hasCourse(order, items) {
    return order.items.some((bought) => items.some(({ courseId }) => courseId === bought.courseId));
}

async function saveOrder(fields, triesLeft = 5) {
    try {
        return await Order.create({ ...fields, number: `PP-${randomInt(100000, 1000000)}` });
    } catch (error) {
        if (error.code !== 11000) throw error;
        if (error.keyPattern.number && triesLeft > 0) return saveOrder(fields, triesLeft - 1);
        throw new ApiError(409, messages.paymentUsed);
    }
}

function toPublic({ number, items, coupon, discount, total, payment, status, createdAt }) {
    return { number, items, coupon, discount, total, payment, status, createdAt };
}
