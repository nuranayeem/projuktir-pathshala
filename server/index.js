import express from 'express';
import { app as api } from './src/app.js';
import { connectDatabase } from './src/config/database.js';
import { messages } from './src/constants/messages.js';
import { fillDatabase } from './src/seed/fillDatabase.js';

/* Only for Vercel: it runs the whole API as one function and finds it here (index.js).
   On a computer or a normal server "npm start" runs src/index.js instead.
   See docs/deploy-vercel.md */

const app = express();
let database = null;

/* FILL_EMPTY_DATABASE=1 in the Vercel settings does what "npm run seed" does on a computer:
   it puts the first courses, posts, mentors … into the collections that are empty.
   Remove it once the content is there, or a collection you empty fills again. */
async function connect() {
    await connectDatabase();
    if (process.env.FILL_EMPTY_DATABASE !== '1') return;

    for (const { name, isEmpty, count } of await fillDatabase()) {
        console.log(`${isEmpty ? 'added' : 'kept'} ${name}: ${count}`);
    }
}

/* The first request of a new function instance connects to MongoDB, the next ones reuse it */
app.use(async (request, response, next) => {
    try {
        database ||= connect();
        await database;
        next();
    } catch (error) {
        database = null;
        console.error(`MongoDB is not available: ${error.message}`);
        response.status(503).json({ message: messages.serverError });
    }
});

app.use(api);

export default app;
