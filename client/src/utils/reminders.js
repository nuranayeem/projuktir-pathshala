/* Offers the visitor wants a reminder for, kept in the browser: a list of offer ids */
const KEY = 'pp-remind';

export function readReminders() {
    return JSON.parse(localStorage.getItem(KEY) || '[]');
}

export function saveReminders(offerIds) {
    localStorage.setItem(KEY, JSON.stringify(offerIds));
}
