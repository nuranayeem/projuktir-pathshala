import { model, Schema } from '../database/index.js';

const userSchema = new Schema(
    {
        name: { type: String, required: true },
        email: { type: String, required: true, unique: true },
        phone: { type: String, unique: true }, // always 01XXXXXXXXX. Only a student the admin added in EduEx can have none
        passwordHash: { type: String, required: true, select: false },
        passwordChangedAt: Date, // who signed in before it has to sign in again
        resetHash: { type: String, select: false }, // of the link in the email, see utils/passwordReset.js
        resetUntil: { type: Date, select: false },
        role: { type: String, enum: ['student', 'teacher', 'admin'], default: 'student' },

        // Only for teachers. The admin checks them in the dashboard: "pending" becomes "active" or "rejected"
        status: { type: String, enum: ['active', 'pending', 'rejected'], default: 'active' },
        mustVerifyEmail: { type: Boolean, default: false }, // a new teacher, see utils/emailCheck.js
        verifyHash: { type: String, select: false }, // of the link in that email
        verifyUntil: { type: Date, select: false },
        isInDashboard: { type: Boolean, default: false }, // EduEx has an account for this user
        subject: { type: String, default: '' },
        experience: { type: String, default: '' },

        wishlist: { type: [Number], default: [] }, // ids of courses, only for students
    },
    { timestamps: true }
);

/* What the browser may know about the user */
userSchema.methods.toPublic = function () {
    const { id, name, email, phone = '', role, subject } = this;
    const status = this.mustVerifyEmail ? 'unverified' : this.status;
    return { id, name, email, phone, role, status, subject, wishlist: [...(this.wishlist ?? [])] };
};

export const User = model('User', userSchema);
