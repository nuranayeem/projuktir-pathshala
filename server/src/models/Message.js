import { model, Schema } from '../database/index.js';

/* From the form on the contact page */
const messageSchema = new Schema(
    {
        name: { type: String, required: true },
        phone: { type: String, required: true },
        email: String,
        subject: { type: String, required: true },
        message: { type: String, required: true },
        isRead: { type: Boolean, default: false },
    },
    { timestamps: true }
);

export const Message = model('Message', messageSchema);
