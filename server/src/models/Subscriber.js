import { model, Schema } from 'mongoose';

/* Who wants new blog posts by email */
const subscriberSchema = new Schema(
    { email: { type: String, required: true, unique: true } },
    { timestamps: true }
);

export const Subscriber = model('Subscriber', subscriberSchema);
