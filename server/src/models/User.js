import { model, Schema } from 'mongoose';

const userSchema = new Schema(
    {
        name: { type: String, required: true },
        email: { type: String, required: true, unique: true },
        phone: { type: String, required: true, unique: true }, // always 01XXXXXXXXX
        passwordHash: { type: String, required: true, select: false },
        role: { type: String, enum: ['student', 'teacher', 'admin'], default: 'student' },

        // Only for teachers. Our team checks them: "pending" becomes "active"
        status: { type: String, enum: ['active', 'pending'], default: 'active' },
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
