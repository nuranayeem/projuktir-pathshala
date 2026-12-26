import { config } from '../config/env.js';
import { askDashboard, getSubjectName, hasDashboard } from './dashboard.js';
import { readVisit } from './visit.js';

/* The emails to students and teachers. EduEx writes and sends them: dashboard/app/Site/SiteMail.php */

/* The language the visitor has chosen on the website */
export function readLanguage(request) {
    return request.cookies['pp-language'] === 'bn' ? 'bn' : 'en';
}

export function sendWelcome(request, user) {
    const kind = user.role === 'teacher' ? 'welcome-teacher' : 'welcome';
    sendLater(kind, user, { language: readLanguage(request), link: `${config.siteUrl}/dashboard` });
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

/* The visitor does not wait for these, and gets in also when the email can not be sent */
function sendLater(kind, { name, email }, details) {
    if (!hasDashboard) return;
    askDashboard(`/api/site/mail/${kind}`, { name, email, ...details }).catch((error) =>
        console.error(`The email "${kind}" was not sent:`, error.message)
    );
}
