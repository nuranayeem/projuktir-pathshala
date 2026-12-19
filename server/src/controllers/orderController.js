import { randomInt } from 'node:crypto';
import { messages } from '../constants/messages.js';
import { getSection } from '../content/sections.js';
import { Order } from '../models/Order.js';
import { ApiError } from '../utils/ApiError.js';
import { checkForm, oneOf, phone, text, transactionId } from '../utils/checkForm.js';
import { readCoupon, readItems } from '../utils/prices.js';

/* GET /api/orders: the orders of the signed in student, the newest first */
export async function getMyOrders(request, response) {
    const orders = await Order.find({ user: request.user._id }).sort({ createdAt: -1 });
    response.json({ orders: orders.map(toPublic) });
}

/* POST /api/orders/coupon  { code, items }: what the coupon takes off */
export async function checkCoupon(request, response) {
    const items = await readItems(request.body?.items);
    response.json(await readCoupon(request.body.code, items));
}

/* POST /api/orders  { items, coupon, total, name, phone, method, sender, transactionId }
   total: what the student saw. When a price has changed since then, nothing is saved */
export async function addOrder(request, response) {
    const { user, body } = request;
    const items = await readItems(body?.items);
    const coupon = body.coupon ? await readCoupon(body.coupon, items) : null;
    const total = items.reduce((sum, { price }) => sum + price, 0) - (coupon?.discount || 0);

    const { paymentMethods } = await getSection('checkoutPage');
    const {
        name,
        phone: mobile,
        ...payment
    } = checkForm(body, {
        name: text(2, 60),
        phone,
        ...(total > 0 && {
            method: oneOf(paymentMethods.map(({ id }) => id)),
            sender: phone,
            transactionId,
        }),
    });
    if (body.total !== total) throw new ApiError(409, messages.priceChanged);
    await checkNotBought(user, items);

    const order = await saveOrder({
        user: user._id,
        name,
        phone: mobile,
        email: user.email,
        items,
        coupon: coupon?.code,
        discount: coupon?.discount,
        total,
        payment: total > 0 ? payment : undefined,
        status: total > 0 ? 'pending' : 'confirmed', // nothing to check in a free order
    });
    response.status(201).json({ order: toPublic(order) });
}

async function checkNotBought(user, items) {
    const orders = await Order.find({ user: user._id }).lean();
    const ids = orders
        .filter(({ status }) => status !== 'cancelled')
        .flatMap((order) => order.items.map(({ courseId }) => courseId));

    if (items.some(({ courseId }) => ids.includes(courseId))) {
        throw new ApiError(409, messages.alreadyBought);
    }
}

async function saveOrder(fields, triesLeft = 5) {
    try {
        return await Order.create({ ...fields, number: `PP-${randomInt(100000, 1000000)}` });
    } catch (error) {
        if (error.code !== 11000) throw error;
        if (error.keyPattern.number && triesLeft > 0) return saveOrder(fields, triesLeft - 1);
        throw new ApiError(409, messages.paymentUsed, { transactionId: messages.paymentUsed });
    }
}

function toPublic({ number, items, coupon, discount, total, payment, status, createdAt }) {
    return { number, items, coupon, discount, total, payment, status, createdAt };
}
