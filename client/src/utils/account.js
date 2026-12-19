import { callApi } from '../services/api';

/* user: { id, name, email, phone, role, status, subject }, or null when nobody is signed in.
   The browser keeps a secret cookie that only the server can read. */
export async function loadUser() {
    const { user } = await callApi('GET', '/account');
    return user;
}

export function getFirstLetter(name) {
    return ([...name.trim()][0] || '?').toUpperCase();
}
