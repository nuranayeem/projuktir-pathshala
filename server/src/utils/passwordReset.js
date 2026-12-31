import { createHash, randomBytes } from 'node:crypto';
import { config } from '../config/env.js';
import mongoose from '../database/index.js';
import { User } from '../models/User.js';
import { askDashboard } from './dashboard.js';
import { hashPassword } from './password.js';

/* "Forgot password": the visitor gets an email with a link, and chooses a new password there.

   The link has a secret text. We only save its hash, so nobody can make a link from the database.
   It works once, for an hour, and only the newest one. EduEx sends the email: the admin writes the
   settings of the email account there (Settings > SMTP). */

export const LINK_MINUTES = 60;

export async function sendResetLink(email, language) {
    const secret = makeSecret();
    const user = await User.findOneAndUpdate(
        { email },
        { resetHash: makeHash(secret), resetUntil: new Date(Date.now() + LINK_MINUTES * 60 * 1000) }
    );
    if (!user) return;

    // After "#" the secret stays in the browser: it is never in the list of visits of a server
    await askDashboard('/api/site/mail/reset-password', {
        name: user.name,
        email,
        language,
        minutes: LINK_MINUTES,
        link: `${config.siteUrl}/sign-in?mode=reset#${secret}`,
    });
}

/* The user with the new password, or null when the link is wrong, too old or used */
export async function changePassword(secret, password) {
    if (typeof secret !== 'string' || !/^[\w-]{43}$/.test(secret)) return null;

    return User.findOneAndUpdate(
        { resetHash: makeHash(secret), resetUntil: mongoose.trusted({ $gt: new Date() }) },
        {
            // The link came by email, so the address is real
            $set: { passwordHash: await hashPassword(password), passwordChangedAt: new Date(), mustVerifyEmail: false },
            $unset: { resetHash: 1, resetUntil: 1 },
        },
        { returnDocument: 'after' }
    );
}

export function makeSecret() {
    return randomBytes(32).toString('base64url');
}

export function makeHash(secret) {
    return createHash('sha256').update(secret).digest('hex');
}
