import mongoose from 'mongoose';
import { config } from './config.js';

export async function connectDatabase() {
    mongoose.set('sanitizeFilter', true); // visitors can not send database commands
    await mongoose.connect(config.mongoUri, { serverSelectionTimeoutMS: 5000 });
    await Promise.all(Object.values(mongoose.models).map((model) => model.init())); // unique emails, phones …
}

export function closeDatabase() {
    return mongoose.disconnect();
}
