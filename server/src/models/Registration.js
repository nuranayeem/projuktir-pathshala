import { model, Schema } from '../database/index.js';

/* Who comes to a free seminar */
const registrationSchema = new Schema(
    {
        seminar: { type: String, ref: 'Seminar', required: true },
        seminarDate: { type: Date, required: true }, // the same page is used again for the next date
        name: { type: String, required: true },
        phone: { type: String, required: true },
        email: String,
        isRead: { type: Boolean, default: false }, // in the dashboard
    },
    { timestamps: true }
);

registrationSchema.index({ seminar: 1, seminarDate: 1, phone: 1 }, { unique: true });

export const Registration = model('Registration', registrationSchema);
