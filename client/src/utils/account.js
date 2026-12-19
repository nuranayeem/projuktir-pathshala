/* There is no server yet: the account is saved only in the visitor's own browser,
   and the password is never saved.

   user      who is signed in: { name, email, phone, role, subject }
   account   the last account that was opened with the sign up form */
const USER_KEY = 'pp-user';
const ACCOUNT_KEY = 'pp-account';

function read(storage, key) {
    try {
        return JSON.parse(storage.getItem(key));
    } catch {
        return null;
    }
}

export function readUser() {
    return read(localStorage, USER_KEY) || read(sessionStorage, USER_KEY);
}

/* Without "remember me" the visitor is signed out when the browser is closed */
export function saveUser(user, isRemembered) {
    const storage = isRemembered ? localStorage : sessionStorage;
    storage.setItem(USER_KEY, JSON.stringify(user));
}

export function removeUser() {
    localStorage.removeItem(USER_KEY);
    sessionStorage.removeItem(USER_KEY);
}

export function readAccount() {
    return read(localStorage, ACCOUNT_KEY);
}

export function saveAccount(account) {
    localStorage.setItem(ACCOUNT_KEY, JSON.stringify(account));
}

export function getFirstLetter(name) {
    return ([...name.trim()][0] || '?').toUpperCase();
}
