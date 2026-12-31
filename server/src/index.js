import http from 'node:http';
import net from 'node:net';
import { app, setWebsite } from './app.js';
import { config } from './config/env.js';
import { connectDatabase } from './config/database.js';
import { watchPayments } from './utils/paymentOrders.js';
import { chooseStoriesForHome } from './utils/storiesOnHome.js';
import { startWebsite } from './website.js';

/* Starts the server: first the database, then the website. On cPanel app.cjs starts this file */
try {
    await connectDatabase();
    await chooseStoriesForHome();
} catch (error) {
    console.error('MySQL is not available. Is it running, and is MYSQL_URL in .env correct?');
    console.error(error.message);
    process.exit(1);
}

if (config.isOnline) {
    try {
        const website = await startWebsite(await openInnerDoor());
        if (website) setWebsite(website);
    } catch (error) {
        console.error(`The website could not start: ${error.message}`);
        process.exit(1);
    }
}

const server = app.listen(config.port, () => {
    console.log(`Server: http://localhost:${config.port}`);
    watchPayments();
});

server.on('error', (error) => {
    console.error(`The server could not start: ${error.message}`);
    process.exit(1);
});

/* The website asks the API for its content at this address, which only this computer can reach.
   The hosting (LiteSpeed on cPanel) changes "listen" of http.Server and allows it only once, for the
   visitors, so this is the "listen" of net.Server below it. */
async function openInnerDoor() {
    const door = http.createServer(app);
    await new Promise((resolve, reject) => {
        door.once('listening', resolve).once('error', reject);
        net.Server.prototype.listen.call(door, 0, '127.0.0.1');
    });
    return `http://127.0.0.1:${net.Server.prototype.address.call(door).port}`;
}
