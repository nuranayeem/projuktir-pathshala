import { model, Schema } from '../database/index.js';

const userSchema = new Schema(
    {
        name: { type: String, required: true },
        email: { type: String, required: true, unique: true },
        phone: { type: String, required: true, unique: true }, // always 01XXXXXXXXX
        passwordHash: { type: String, required: true, select: false },
        passwordChangedAt: Date, // who signed in before it has to sign in again
        resetHash: { type: String, select: false }, // of the link in the email, see utils/passwordReset.js
        resetUntil: { type: Date, select: false },
        role: { type: String, enum: ['student', 'teacher', 'admin'], default: 'student' },

        // Only for teachers. The admin checks them in the dashboard: "pending" becomes "active" or "rejected"
        status: { type: String, enum: ['active', 'pending', 'rejected'], default: 'active' },
        isInDashboard: { type: Boolean, default: false }, // EduEx has an account for this user
        subject: { type: String, default: '' },
        experience: { type: String, default: '' },
    },
    { timestamps: true }
);

/* What the browser may know about the user */
userSchema.methods.toPublic = function () {
    const { id, name, email, phone, role, status, subject } = this;
    return { id, name, email, phone, role, status, subject };
};

export const User = model('User', userSchema);
