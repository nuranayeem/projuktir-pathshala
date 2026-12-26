import assert from 'node:assert/strict';
import { test } from 'node:test';
import mongoose from 'mongoose';
import { startServer } from './helpers/startServer.js';

/* Tests of buying courses */
const { openBrowser } = await startServer('projuktir-pathshala-test-orders');
const { Offer, User } = mongoose.models;
const buyer = { name: 'Test Buyer', phone: '01733333333' };
let students = 0;

async function openStudent() {
    const send = openBrowser();
    students += 1;
    const { status } = await send('POST', '/account/sign-up', {
        role: 'student',
        name: 'Test Student',
        email: `student.nr${students}@gmail.com`,
        phone: `0171122334${students}`,
        password: 'test-password',
    });
    assert.equal(status, 201);
    return send;
}

/* Course 1 online costs 4990 */
function makeOrder(changes) {
    return {
        ...buyer,
        method: 'bkash',
        sender: '01711111111',
        transactionId: `TRX${Math.random().toString().slice(2, 10)}`,
        items: [{ courseId: 1, mode: 'online' }],
        total: 4990,
        ...changes,
    };
}

test('only a signed in student can buy', async () => {
    const visitor = openBrowser();
    assert.equal((await visitor('POST', '/orders', makeOrder())).status, 401);
    assert.equal((await visitor('GET', '/orders')).status, 401);
});

test('every way to learn has its own price', async () => {
    const student = await openStudent();
    const { status, data } = await student(
        'POST',
        '/orders',
        makeOrder({
            transactionId: ' abc1234567 ',
            items: [
                { courseId: 1, mode: 'recorded' }, // 40% less than 4990
                { courseId: 10, mode: 'offline' }, // 1000 more than 2990
                { courseId: 3, mode: 'online' },
                { courseId: 14, mode: 'recorded' }, // always recorded: its own price
            ],
            total: 2990 + 3990 + 5990 + 1990,
        })
    );

    assert.equal(status, 201);
    assert.equal(data.order.status, 'pending');
    assert.equal(data.order.payment.transactionId, 'ABC1234567');
    assert.match(data.order.number, /^PP-\d{6}$/);
    assert.equal((await student('GET', '/orders')).data.orders.length, 1);
    assert.equal((await (await openStudent())('GET', '/orders')).data.orders.length, 0);
});

test('wrong orders are not saved', async () => {
    const student = await openStudent();
    const wrongItems = [
        undefined,
        [],
        [null],
        [{ courseId: 999, mode: 'online' }],
        [{ courseId: { $gt: 0 }, mode: 'online' }],
        [{ courseId: 14, mode: 'online' }], // only recorded
        [{ courseId: 1, mode: 'free' }],
        [
            { courseId: 1, mode: 'online' },
            { courseId: 1, mode: 'offline' },
        ],
    ];
    for (const items of wrongItems) {
        assert.equal((await student('POST', '/orders', makeOrder({ items }))).status, 400);
    }

    const wrongPayment = makeOrder({ method: 'cash', sender: '1', transactionId: 'a b' });
    const { data } = await student('POST', '/orders', wrongPayment);
    assert.deepEqual(Object.keys(data.fields), ['method', 'sender', 'transactionId']);

    assert.equal((await student('POST', '/orders', makeOrder({ total: 1 }))).status, 409);
    assert.equal((await student('GET', '/orders')).data.orders.length, 0);
});

test('a course and a payment can be used once', async () => {
    const [first, second] = [await openStudent(), await openStudent()];
    const order = makeOrder();

    assert.equal((await first('POST', '/orders', order)).status, 201);
    assert.equal((await first('POST', '/orders', makeOrder())).status, 409);
    assert.ok((await second('POST', '/orders', order)).data.fields.transactionId);
});

test('a coupon counts from the regular price, only while its offer runs', async () => {
    const student = await openStudent();
    const items = [
        { courseId: 1, mode: 'online' }, // 30% off 5500
        { courseId: 2, mode: 'offline' }, // 10% off 6500
        { courseId: 3, mode: 'recorded' }, // nothing
    ];
    const check = (code) => student('POST', '/orders/coupon', { code, items });

    await Offer.updateOne({ _id: 'winter' }, { everyYear: { start: '01-01', end: '12-31' } });
    assert.deepEqual((await check(' pp26 ')).data, { code: 'PP26', discount: 1140 + 140 });

    const withCoupon = makeOrder({ coupon: 'PP26' });
    assert.equal((await student('POST', '/orders', withCoupon)).status, 409); // 4990 is not right now
    const { data } = await student('POST', '/orders', { ...withCoupon, total: 3850 });
    assert.equal(data.order.discount, 1140);

    await Offer.updateOne({ _id: 'winter' }, { dates: [{ start: '2020-01-01', end: '2020-01-02' }] });
    for (const code of ['PP26', 'NOTHING', undefined, { $ne: 1 }]) {
        assert.equal((await check(code)).status, 400);
    }
});

test('a free course needs no payment', async () => {
    const student = await openStudent();
    const order = { ...buyer, items: [{ courseId: 7, mode: 'recorded' }], total: 0 };
    const { data } = await student('POST', '/orders', order);

    assert.equal(data.order.status, 'confirmed');
    assert.equal('payment' in data.order, false);
});

test('an admin confirms or cancels an order', async () => {
    const [admin, student] = [await openStudent(), await openStudent()];
    await User.updateOne({ email: `student.nr${students - 1}@gmail.com` }, { role: 'admin' });
    const order = makeOrder();
    const { number } = (await student('POST', '/orders', order)).data.order;

    assert.ok((await admin('GET', '/admin/summary')).data.pendingOrders > 0);
    const { items } = (await admin('GET', '/admin/orders?status=pending')).data;
    const path = `/admin/orders/${items.find((item) => item.number === number).id}`;

    assert.equal((await student('PUT', path, { status: 'confirmed' })).status, 403);
    assert.equal((await admin('PUT', path, { status: 'paid' })).status, 400);
    assert.equal((await admin('PUT', path, { status: 'confirmed' })).data.item.status, 'confirmed');
    assert.equal((await student('GET', '/orders')).data.orders[0].status, 'confirmed');

    // After "cancelled" the student can use the payment again, but it never counts for two orders
    await admin('PUT', path, { status: 'cancelled' });
    assert.equal((await student('POST', '/orders', order)).status, 201);
    assert.equal((await admin('PUT', path, { status: 'confirmed' })).status, 409);
});
