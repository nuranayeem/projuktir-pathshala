import '../models/index.js'; // every model has a table
import mongoose from '../database/index.js';
import { config } from './env.js';

/* Opens MySQL, and makes the tables that are not there yet: src/database */
export async function connectDatabase() {
    mongoose.set('sanitizeFilter', true); // visitors can not send database commands
    await mongoose.connect(config.mysqlUrl);
}

export function closeDatabase() {
    return mongoose.disconnect();
}
