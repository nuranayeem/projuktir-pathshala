import jwt from 'jsonwebtoken';
import { config } from '../config/env.js';
import { User } from '../models/User.js';

const COOKIE = 'account';
const ONE_DAY = 24 * 60 * 60 * 1000;

/* JavaScript in the browser can not read these cookies */
export const safeCookie = { httpOnly: true, sameSite: 'lax', secure: config.isOnline };

/* Without "remember me" the visitor is signed out when the browser is closed */
export function startSession(response, user, isRemembered) {
    const days = isRemembered ? 30 : 1;
    const token = jwt.sign({ userId: user.id }, config.jwtSecret, { expiresIn: `${days}d` });

    response.cookie(COOKIE, token, isRemembered ? { ...safeCookie, maxAge: days * ONE_DAY } : safeCookie);
}

export function endSession(response) {
    response.clearCookie(COOKIE, safeCookie);
}

/* The user who sent the request, or null */
export async function findSignedInUser(request) {
    try {
        const { userId, iat } = jwt.verify(request.cookies[COOKIE], config.jwtSecret, { algorithms: ['HS256'] });
        const user = await User.findById(userId);
        const changedAt = Math.floor((user?.passwordChangedAt?.getTime() ?? 0) / 1000);
        return iat >= changedAt ? user : null; // signed in with the old password
    } catch (error) {
        if (error instanceof jwt.JsonWebTokenError) return null; // no cookie, or an old one
        throw error;
    }
}
