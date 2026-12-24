import bcrypt from 'bcryptjs';
import { messages } from '../constants/messages.js';

const MAX_BYTES = 72; // bcrypt does not read more

/* Gives an error message, or null when the password is correct */
export function checkPassword(password) {
    if (typeof password !== 'string' || password.length < 6) return messages.shortPassword;
    return Buffer.byteLength(password) > MAX_BYTES ? messages.tooLong : null;
}

/* Only this hash is saved. Nobody can read the password from it */
export function hashPassword(password) {
    return bcrypt.hash(password, 12);
}

// Compared when there is no such account, so that takes just as long
const emptyHash = await hashPassword('no account');

export async function isPasswordCorrect(password, hash) {
    const isSame = await bcrypt.compare(String(password ?? ''), hash || emptyHash);
    return Boolean(hash) && isSame;
}
