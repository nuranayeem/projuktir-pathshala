import { model, Schema } from '../database/index.js';

/* Who wants new blog posts by email */
const subscriberSchema = new Schema(
    { email: { type: String, required: true, unique: true } },
    { timestamps: true }
);

export const Subscriber = model('Subscriber', subscriberSchema);
