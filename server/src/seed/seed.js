import { closeDatabase, connectDatabase } from '../config/database.js';
import { fillDatabase } from './fillDatabase.js';

/* npm run seed: puts the first courses, posts, mentors … into an empty database.
   It is safe to run it again: what is already there is not changed. */
await import('../app.js'); // all models
await connectDatabase();

for (const { name, isEmpty, count } of await fillDatabase()) {
    console.log(`${isEmpty ? 'added  ' : 'kept   '} ${name}: ${count}`);
}

await closeDatabase();
