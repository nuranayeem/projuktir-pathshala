import { config } from '../config/env.js';
import { askDashboard, hasDashboard } from './dashboard.js';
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

/* After every sign in: when, where and with what. So nobody uses an account in secret */
export function sendSignedIn(request, user) {
    sendLater('signed-in', user, {
        language: readLanguage(request),
        link: `${config.siteUrl}/sign-in?mode=forgot`,
        visit: readVisit(request),
    });
}

/* The visitor does not wait for these, and gets in also when the email can not be sent */
function sendLater(kind, { name, email }, details) {
    if (!hasDashboard) return;
    askDashboard(`/api/site/mail/${kind}`, { name, email, ...details }).catch((error) =>
        console.error(`The email "${kind}" was not sent:`, error.message)
    );
}
