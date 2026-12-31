import { config } from '../config/env.js';
import { messages } from '../constants/messages.js';
import { Order } from '../models/Order.js';
import { ApiError } from './ApiError.js';
import { getEduexContent } from './eduex.js';
import { listCourses } from './ownedCourses.js';

/* Students and teachers sign in here, and have their dashboard in EduEx. EduEx gets an account for each of
   them, and gives an address that signs them in there once. Its side is app/Site/AccountController.php.
   Both sides have the same secret key. */

const WAIT_FOR = 20 * 1000;

export const hasDashboard = Boolean(config.eduexUrl && config.dashboardKey);

/* The pages that can open right after signing in there. app/Site/AccountController.php has the same names */
const PAGES = ['my-courses', 'certificates', 'settings'];

/* Gives { status, reason, address }
   status   "active", or for a teacher "pending" or "rejected"
   address  signs in there: only once, and only for a minute. A teacher who is not approved finds everything locked
            there, and the form for our team. null before the email address is confirmed
   page     one of PAGES, or nothing for the first page */
export async function openDashboard(user, page) {
    const answer = await ask(user);
    user.isInDashboard = true;
    user.status = answer.status;
    if (user.isModified()) await user.save();
    if (answer.address && PAGES.includes(page)) return { ...answer, address: `${answer.address}?page=${page}` };
    return answer;
}

/* Asks EduEx with the secret key. body may be a promise. Gives { response, answer }, or 503 when EduEx does not answer */
async function callEduex(path, body, headers) {
    try {
        const response = await fetch(`${config.eduexUrl}${path}`, {
            method: 'POST',
            headers: {
                Accept: 'application/json',
                'Content-Type': 'application/json',
                'X-Dashboard-Key': config.dashboardKey,
                ...headers,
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

/* For everything that only works or does not work. headers: more than the usual ones (optional) */
export async function askDashboard(path, body, headers) {
    if (!hasDashboard) throw new ApiError(503, messages.serviceUnavailable);

    const { response, answer } = await callEduex(path, body, headers);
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

async function describe({ id, isInDashboard, role, name, email, phone, subject, experience, mustVerifyEmail }) {
    const account = { isNew: !isInDashboard, role, name, email, phone };

    if (role === 'teacher') {
        return { ...account, subject: await getSubjectName(subject), experience, isVerified: !mustVerifyEmail };
    }

    // The courses the student bought here are in the dashboard too
    const orders = await Order.find({ user: id, status: 'confirmed' }).lean();
    return { ...account, courses: listCourses(orders), orders: orders.map(describePayment) };
}

/* What was paid for the courses of an order: EduEx makes its payments from it (app/Site/OrderPayments.php) */
export function describePayment({ number, total, coupon, items, payment, updatedAt }) {
    return {
        ...{ number, total, coupon, updatedAt },
        items: items.map(({ courseId, price, discount }) => ({ courseId, price, discount })),
        payment: payment && {
            ...{ method: payment.method, transactionId: payment.transactionId },
            ...{ paymentId: payment.paymentId, trxId: payment.trxId, mode: payment.mode, paidAt: payment.paidAt },
        },
    };
}
