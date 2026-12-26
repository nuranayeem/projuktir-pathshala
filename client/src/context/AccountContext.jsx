import { createContext, useContext, useState } from 'react';
import { callApi } from '../services/api';

const AccountContext = createContext();

/* Keeps who is signed in for the whole website. "user" is null when nobody is.
   startUser: who was already signed in when the website opened */
export function AccountProvider({ startUser, children }) {
    const [user, setUser] = useState(startUser);

    /* form: { login, password, isRemembered } */
    async function signIn(form) {
        const answer = await callApi('POST', '/account/sign-in', form);
        setUser(answer.user);
        return answer.user;
    }

    async function signUp(form) {
        const answer = await callApi('POST', '/account/sign-up', form);
        setUser(answer.user);
        return answer.user;
    }

    /* form: { secret, password }, from the link in the email */
    async function resetPassword(form) {
        const answer = await callApi('POST', '/account/reset-password', form);
        setUser(answer.user);
        return answer.user;
    }

    async function signOut() {
        await callApi('POST', '/account/sign-out');
        setUser(null);
    }

    return (
        <AccountContext.Provider value={{ user, signIn, signUp, resetPassword, signOut }}>
            {children}
        </AccountContext.Provider>
    );
}

export function useAccount() {
    return useContext(AccountContext);
}
