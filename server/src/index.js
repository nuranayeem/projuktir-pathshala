import { app, setWebsite } from './app.js';
import { config } from './config/env.js';
import { connectDatabase } from './config/database.js';
import { startWebsite } from './website.js';

/* Starts the server: first the database, then the website */
try {
    await connectDatabase();
} catch (error) {
    console.error('MongoDB is not available. Is it running, and is MONGODB_URI in .env correct?');
    console.error(error.message);
    process.exit(1);
}

if (config.isOnline) {
    try {
        const website = await startWebsite();
        if (website) setWebsite(website);
    } catch (error) {
        console.error(`The website could not start: ${error.message}`);
        process.exit(1);
    }
}

const server = app.listen(config.port, () => {
    console.log(`Server: http://localhost:${config.port}`);
});

server.on('error', (error) => {
    console.error(`The server could not start: ${error.message}`);
    process.exit(1);
});
