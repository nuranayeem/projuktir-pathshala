import { config } from '../config/env.js';
import mongoose from '../database/index.js';
import { User } from '../models/User.js';
import { askDashboard } from './dashboard.js';
import { makeHash, makeSecret } from './passwordReset.js';

/* A new teacher first opens a link in an email. Until then our team does not look at the application and the
   dashboard stays closed. The link is made like the one of "Forgot password": it works once, only the newest one,
   and only its hash is saved. */

const LINK_HOURS = 24;

export async function sendEmailCheck(user, language) {
    const secret = makeSecret();
    user.verifyHash = makeHash(secret);
    user.verifyUntil = new Date(Date.now() + LINK_HOURS * 60 * 60 * 1000);
    await user.save();

    await askDashboard('/api/site/mail/verify-email', {
        name: user.name,
        email: user.email,
        language,
        minutes: LINK_HOURS * 60,
        link: `${config.siteUrl}/sign-in?mode=verify#${secret}`,
    });
}

/* The user whose email is real now, or null when the link is wrong, too old or used */
export async function confirmEmail(secret) {
    if (typeof secret !== 'string' || !/^[\w-]{43}$/.test(secret)) return null;

    return User.findOneAndUpdate(
        { verifyHash: makeHash(secret), verifyUntil: mongoose.trusted({ $gt: new Date() }) },
        { $set: { mustVerifyEmail: false }, $unset: { verifyHash: 1, verifyUntil: 1 } },
        { returnDocument: 'after' }
    );
}
