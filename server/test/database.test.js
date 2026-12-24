import assert from 'node:assert/strict';
import { once } from 'node:events';
import { connect, createServer } from 'node:net';
import { after, beforeEach, test } from 'node:test';

/* Between the API and MySQL stands a line that the test can break */
const { hostname, port, username, password } = new URL(process.env.TEST_MYSQL || 'mysql://root@127.0.0.1:3306');
const sockets = new Set();
let isOpen = true;

const line = createServer((toApi) => {
    if (!isOpen) return toApi.destroy();

    const toDatabase = connect(Number(port) || 3306, hostname);
    for (const socket of [toApi, toDatabase]) {
        sockets.add(socket);
        socket.on('error', () => {}); // "close" comes next
        socket.on('close', () => {
            sockets.delete(socket);
            toApi.destroy();
            toDatabase.destroy();
        });
    }
    toApi.pipe(toDatabase).pipe(toApi);
});
await new Promise((resolve) => line.listen(0, '127.0.0.1', resolve));

process.env.TEST_MYSQL = `mysql://${username}:${password}@127.0.0.1:${line.address().port}`;
const { startServer } = await import('./helpers/startServer.js');
const { address } = await startServer('projuktir-pathshala-test-database');
const { default: mongoose } = await import('mongoose');
const { Comment, Message, Order, Section, Subscriber } = mongoose.models;
after(() => line.close());
beforeEach(() => Promise.all([Message, Order, Section, Subscriber].map((model) => model.deleteMany({}))));

async function breakLine() {
    const closed = [...sockets].map((socket) => once(socket, 'close'));
    for (const socket of sockets) socket.destroy();
    await Promise.all(closed);
}

test('a broken connection comes back without a 503', async () => {
    await breakLine();
    const visits = await Promise.all([1, 2, 3].map(() => fetch(`${address}/api/content`)));
    assert.deepEqual(
        visits.map((visit) => visit.status),
        [200, 200, 200]
    );
});

test('without MySQL the answer is 503, and it is good again when MySQL is back', async () => {
    isOpen = false;
    await breakLine();
    const visit = await fetch(`${address}/api/content`);
    isOpen = true;

    assert.equal(visit.status, 503);
    assert.equal(visit.headers.get('retry-after'), '60');
    assert.equal((await fetch(`${address}/api/content`)).status, 200);
});

test('every kind of value comes back as it was', async () => {
    const content = { z: 'অ', a: ["it's \\ \"ok\" `x` ?", 1.5, true, null, { b: [], '10': 'x', 9: 'y' }], emoji: '🎓' };
    await Section.create({ _id: 'values', content });
    const saved = await Section.findById('values').lean();

    assert.equal(JSON.stringify(saved.content), JSON.stringify(content)); // also the order of the fields
    assert.ok(saved.createdAt instanceof Date && Math.abs(saved.createdAt - Date.now()) < 60_000);

    const [parent] = await Comment.find().sort({ time: 1 }).limit(1);
    assert.ok(parent._id instanceof mongoose.Types.ObjectId);
    assert.ok((await Comment.find({ replyTo: parent._id })).every(({ time }) => time > parent.time));
});

test('a text of a visitor is only a text', async () => {
    const message = "'); DROP TABLE messages; -- \\' OR 1=1 #";
    await Message.create({ name: message, phone: '0', subject: message, message });

    assert.equal((await Message.findOne({ name: message })).message, message);
    assert.equal(await Message.countDocuments({ name: "' OR 1=1 -- " }), 0);
    await assert.rejects(Message.deleteMany({ name: { $regex: '.*' } }));
    assert.equal(await Message.countDocuments(), 1);
});

test('capital letters make a difference, and a too long text is not cut off', async () => {
    await Subscriber.create([{ email: 'a@example.com' }, { email: 'A@example.com' }]);
    assert.equal(await Subscriber.countDocuments({ email: 'A@example.com' }), 1);
    await assert.rejects(Subscriber.create({ email: `${'a'.repeat(300)}@example.com` }), { code: 'ER_DATA_TOO_LONG' });
});

test('many at the same moment: nothing is lost, nothing is there twice', async () => {
    const times = Array.from({ length: 20 }, (_, index) => index);
    const comment = await Comment.findOne();

    await Promise.all(
        times.flatMap((time) => [
            Subscriber.updateOne({ email: 'same@example.com' }, { $setOnInsert: { email: 'same@example.com' } }, { upsert: true }),
            Comment.findByIdAndUpdate(comment._id, { $addToSet: { likedBy: `visitor ${time}` } }),
        ])
    );
    assert.equal(await Subscriber.countDocuments(), 1);
    assert.equal((await Comment.findById(comment._id)).likedBy.length, times.length);
});

test('a payment is for one order, until the order is cancelled', async () => {
    const order = (number, status, transactionId = 'ABC12345') => ({
        ...{ number, status, user: new mongoose.Types.ObjectId(), name: 'A', phone: '0', email: 'a@b.cd', total: 1 },
        payment: { method: 'bkash', sender: '0', transactionId },
        items: [{ courseId: 3, title: 'A', mode: 'online', price: 1 }],
    });
    await Order.create([order('1', 'pending'), order('2', 'cancelled'), order('3', 'pending', 'OTHER123')]);

    const isUsed = (error) => error.code === 11000 && 'payment.transactionId' in error.keyPattern;
    await assert.rejects(Order.create(order('4', 'pending')), isUsed);
    await assert.rejects(Order.updateOne({ number: '2' }, { status: 'confirmed' }), isUsed);
    await Order.updateOne({ number: '1' }, { status: 'cancelled' });
    await Order.updateOne({ number: '2' }, { status: 'confirmed' });

    await assert.rejects(Order.create(order('3', 'cancelled')), (error) => 'number' in error.keyPattern);
    assert.ok(await Order.exists({ 'items.courseId': 3 }));
    assert.equal(await Order.exists({ 'items.courseId': 33 }), null);
});
