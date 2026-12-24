import { randomUUID } from 'node:crypto';
import { safeCookie } from './session.js';

const COOKIE = 'visitor';
const ONE_YEAR = 365 * 24 * 60 * 60 * 1000;

/* The secret number of a browser, so visitors without an account can delete
   their own comments and take back their likes. Undefined for a new visitor. */
export function readVisitor(request) {
    const visitor = request.cookies[COOKIE];
    return typeof visitor === 'string' ? visitor : undefined;
}

/* The same, but a new visitor gets a number */
export function getVisitor(request, response) {
    const visitor = readVisitor(request) || randomUUID();
    response.cookie(COOKIE, visitor, { ...safeCookie, maxAge: ONE_YEAR });
    return visitor;
}
