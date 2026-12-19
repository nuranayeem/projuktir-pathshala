/* Offers the visitor wants a reminder for, kept in the browser: a list of offer ids */
import { saveItem } from '../context/BrowserContext';

const KEY = 'pp-remind';

export function readReminders(storage = localStorage) {
    return JSON.parse(storage.getItem(KEY) || '[]');
}

export function saveReminders(offerIds) {
    saveItem(KEY, JSON.stringify(offerIds));
}
