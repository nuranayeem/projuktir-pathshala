import assert from 'node:assert/strict';
import { mkdtemp, rm } from 'node:fs/promises';
import { tmpdir } from 'node:os';
import { join } from 'node:path';
import { after } from 'node:test';
import mongoose from 'mongoose';

/* Starts the server for one test file, with its own database and uploads folder.
   Both are emptied at the end. */
export async function startServer(databaseName) {
    const uploadsFolder = await mkdtemp(join(tmpdir(), 'uploads-'));
    process.env.NODE_ENV = 'test';
    process.env.MONGODB_URI = `${process.env.TEST_MONGODB || 'mongodb://127.0.0.1:27017'}/${databaseName}`;
    process.env.JWT_SECRET = 'only for the tests';
    process.env.UPLOADS_FOLDER = uploadsFolder;
    process.env.DASHBOARD_URL = 'http://dashboard.test';

    const { app } = await import('../../src/app.js');
    const { closeDatabase, connectDatabase } = await import('../../src/config/database.js');
    const { fillDatabase } = await import('../../src/seed/fillDatabase.js');
    async function emptyDatabase() {
        assert.equal(mongoose.connection.name, databaseName); // never another database
        await Promise.all(Object.values(mongoose.models).map((model) => model.deleteMany({})));
    }

    await connectDatabase();
    await emptyDatabase();
    await fillDatabase();
    const server = app.listen(0);
    await new Promise((resolve) => server.once('listening', resolve));
    const address = `http://127.0.0.1:${server.address().port}`;

    after(async () => {
        await new Promise((resolve) => server.close(resolve));
        await emptyDatabase();
        await closeDatabase();
        await rm(uploadsFolder, { recursive: true });
    });

    /* A browser that remembers its cookies */
    function openBrowser() {
        const cookies = new Map();

        return async function send(method, path, body) {
            const isForm = body instanceof FormData;
            const response = await fetch(`${address}/api${path}`, {
                method,
                headers: {
                    ...(!isForm && { 'Content-Type': 'application/json' }),
                    Cookie: [...cookies].map(([name, value]) => `${name}=${value}`).join('; '),
                },
                body: isForm ? body : body && JSON.stringify(body),
            });
            for (const cookie of response.headers.getSetCookie()) {
                const [name, value] = cookie.split(';')[0].split('=');
                cookies.set(name, value);
            }
            return { status: response.status, data: await response.json(), headers: response.headers };
        };
    }

    return { address, openBrowser };
}
