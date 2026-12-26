import { config } from '../config/env.js';
import { messages } from '../constants/messages.js';
import { Order } from '../models/Order.js';
import { ApiError } from './ApiError.js';
import { getEduexContent } from './eduex.js';

/* Students and teachers sign in here, and have their dashboard in EduEx. EduEx gets an account for each of
   them, and gives an address that signs them in there once. Its side is app/Site/AccountController.php.
   Both sides have the same secret key. */

const WAIT_FOR = 20 * 1000;

export const hasDashboard = Boolean(config.eduexUrl && config.dashboardKey);

/* Gives { status, reason, address }
   status   "active", or for a teacher "pending" or "rejected"
   address  signs in there: only once, and only for a minute. null when not active */
export async function openDashboard(user) {
    const answer = await ask(user);
    user.isInDashboard = true;
    user.status = answer.status;
    if (user.isModified()) await user.save();
    return answer;
}

/* Asks EduEx with the secret key. body may be a promise. Gives { response, answer }, or 503 when EduEx does not answer */
async function callEduex(path, body) {
    try {
        const response = await fetch(`${config.eduexUrl}${path}`, {
            method: 'POST',
            headers: {
                Accept: 'application/json',
                'Content-Type': 'application/json',
                'X-Dashboard-Key': config.dashboardKey,
            },
            body: JSON.stringify(await body),
            signal: AbortSignal.timeout(WAIT_FOR),
        });
        return { response, answer: await response.json() };
    } catch (error) {
        console.error('EduEx does not answer:', error.message);
        throw new ApiError(503, messages.serviceUnavailable);
    }
}

/* For everything that only works or does not work */
export async function askDashboard(path, body) {
    if (!hasDashboard) throw new ApiError(503, messages.serviceUnavailable);

    const { response, answer } = await callEduex(path, body);
    if (!response.ok) {
        console.error(`EduEx answered ${response.status} to ${path}:`, answer.message);
        throw new ApiError(503, messages.serviceUnavailable);
    }
    return answer;
}

async function ask(user) {
    const { response, answer } = await callEduex(`/api/site/accounts/${user.id}`, describe(user));

    // The admin deleted the account there
    if (response.status === 404 && user.isInDashboard) return { status: 'rejected', reason: '', address: null };
    if (response.status === 409) throw new ApiError(409, messages.wrongFields, { email: messages.emailUsed });
    if (!response.ok) {
        console.error(`EduEx answered ${response.status}:`, answer.message);
        throw new ApiError(503, messages.serviceUnavailable);
    }
    return answer;
}

/* "Web Development", not the id "web" */
export async function getSubjectName(subject) {
    const { courseCategories } = await getEduexContent();
    return courseCategories.find(({ id }) => id === subject)?.name.en ?? subject;
}

async function describe({ id, isInDashboard, role, name, email, phone, subject, experience }) {
    const account = { isNew: !isInDashboard, role, name, email, phone };

    if (role === 'teacher') {
        return { ...account, subject: await getSubjectName(subject), experience };
    }

    // The courses the student bought here are in the dashboard too
    const orders = await Order.find({ user: id, status: 'confirmed' }).select('items').lean();
    const courses = orders.flatMap(({ items }) => items.map(({ courseId }) => courseId));
    return { ...account, courses: [...new Set(courses)] };
}
