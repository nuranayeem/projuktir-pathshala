import { createContext, useContext, useState } from 'react';
import { readUser, removeUser, saveUser } from '../utils/account';

const AccountContext = createContext();

/* Keeps who is signed in for the whole website. "user" is null when nobody is. */
export function AccountProvider({ children }) {
    const [user, setUser] = useState(readUser);

    function signIn(newUser, isRemembered) {
        saveUser(newUser, isRemembered);
        setUser(newUser);
    }

    function signOut() {
        removeUser();
        setUser(null);
    }

    return <AccountContext.Provider value={{ user, signIn, signOut }}>{children}</AccountContext.Provider>;
}

export function useAccount() {
    return useContext(AccountContext);
}
