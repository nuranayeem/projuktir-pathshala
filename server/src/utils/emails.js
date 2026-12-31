import { config } from '../config/env.js';
import { askDashboard, describePayment, getSubjectName, hasDashboard } from './dashboard.js';
import { readVisit } from './visit.js';

/* The emails to students and teachers. EduEx writes and sends them: dashboard/app/Site/SiteMail.php */

/* The language the visitor has chosen on the website */
export function readLanguage(request) {
    return request.cookies['pp-language'] === 'bn' ? 'bn' : 'en';
}

export function sendWelcome(request, user) {
    const kind = user.role === 'teacher' ? 'welcome-teacher' : 'welcome';
    sendLater(kind, user, {
        language: readLanguage(request),
        link: `${config.siteUrl}/dashboard`,
        visit: readVisit(request), // for the notice to the office
    });
}

/* After every sign in: congratulations, with the time, place and device. A teacher also sees the course */
export async function sendSignedIn(request, user) {
    const visit = readVisit(request);
    if (user.role === 'teacher') visit.course = await getSubjectName(user.subject).catch(() => user.subject);

    sendLater(`signed-in-${user.role}`, user, {
        language: readLanguage(request),
        link: config.siteUrl + (user.role === 'admin' ? '/ppi-admin' : '/dashboard'),
        visit,
    });
}

/* To the office and the student: a new cash order or free order, or an online order as soon as it is paid. EduEx
   knows the address of the office, and opens a confirmed course */
export function sendOrderNotice(order) {
    const { number, user, name, phone, email, language, items, total, payment, status } = order;
    if (!hasDashboard) return;
    const courses = items.map(({ title, mode, batch }) => `${title} (${batch ? `${mode}, ${batch}` : mode})`);
    const method = payment?.method ?? 'free';
    askDashboard('/api/site/orders', {
        ...{ number, name, phone, email, courses, total, method, status },
        account: String(user),
        courseIds: items.map(({ courseId }) => courseId),
        places: items.map(({ courseId, mode, batch }) => ({ courseId, mode, batch })),
        language: language ?? 'en',
        ...(status === 'confirmed' && { paid: describePayment(order) }),
    }).catch((error) => console.error(`There was no email about the order ${number}:`, error.message));
}

/* Somebody wrote in the form of the contact page: the office gets it, and who wrote it a thank you */
export function sendMessageNotice(request, { name, phone, email, subject, message }) {
    const language = readLanguage(request);
    if (!hasDashboard) return;
    askDashboard('/api/site/messages', { name, phone, email: email || null, subject, message, language }).catch((error) =>
        console.error('There was no email about a message:', error.message)
    );
}

/* The visitor does not wait for these, and gets in also when the email can not be sent */
function sendLater(kind, { name, email }, details) {
    if (!hasDashboard) return;
    askDashboard(`/api/site/mail/${kind}`, { name, email, ...details }).catch((error) =>
        console.error(`The email "${kind}" was not sent:`, error.message)
    );
}
