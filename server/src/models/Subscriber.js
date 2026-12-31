import { model, Schema } from '../database/index.js';

/* Who wants new blog posts by email */
const subscriberSchema = new Schema(
    {
        email: { type: String, required: true, unique: true },
        isRead: { type: Boolean, default: false }, // in the dashboard
    },
    { timestamps: true }
);

export const Subscriber = model('Subscriber', subscriberSchema);
