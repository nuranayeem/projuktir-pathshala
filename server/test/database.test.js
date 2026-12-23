import assert from 'node:assert/strict';
import { once } from 'node:events';
import { connect, createServer } from 'node:net';
import { after, test } from 'node:test';

/* Between the API and MongoDB stands a line that the test can break */
const { hostname, port } = new URL(process.env.TEST_MONGODB || 'mongodb://127.0.0.1:27017');
const sockets = new Set();
let isOpen = true;

const line = createServer((toApi) => {
    if (!isOpen) return toApi.destroy();

    const toDatabase = connect(Number(port) || 27017, hostname);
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

process.env.TEST_MONGODB = `mongodb://127.0.0.1:${line.address().port}`;
const { startServer } = await import('./helpers/startServer.js');
const { address } = await startServer('projuktir-pathshala-test-database');
after(() => line.close());

test('a broken connection comes back without a 503', async () => {
    const { default: mongoose } = await import('mongoose');

    const isBroken = once(mongoose.connection, 'disconnected');
    isOpen = false;
    for (const socket of sockets) socket.destroy();
    await isBroken;
    isOpen = true;

    const visits = await Promise.all([1, 2, 3].map(() => fetch(`${address}/api/content`)));
    assert.deepEqual(
        visits.map((visit) => visit.status),
        [200, 200, 200]
    );
});
