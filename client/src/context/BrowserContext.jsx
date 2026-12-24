import { createContext, useContext, useEffect, useState } from 'react';
import { SAVED_KEYS } from '../utils/savedKeys';

/* The server draws every page first, then the browser takes it over.
   Both must draw the same page, so the first draw in the browser uses what the server knew:

   - what the visitor chose before (language, cart, wishlist …). The browser keeps it in
     localStorage, and a copy in a cookie, so the server can read it too.
   - the time of the visit.

   After that first draw the browser uses its own values again. */

const BrowserContext = createContext({ cookies: {}, now: 0 });

const ONE_YEAR = 365 * 24 * 60 * 60;

let isTakenOver = false; // true when the browser has taken over the page from the server

/* cookies  { 'pp-language': 'en', … } as the server got them
   now      the time of the visit on the server */
export function BrowserProvider({ cookies, now, children }) {
    useEffect(() => {
        isTakenOver = true;
        SAVED_KEYS.forEach((key) => copyToCookie(key, localStorage.getItem(key))); // older visits
    }, []);

    return <BrowserContext.Provider value={{ cookies, now }}>{children}</BrowserContext.Provider>;
}

function copyToCookie(key, text) {
    document.cookie =
        text === null
            ? `${key}=; path=/; max-age=0; samesite=lax`
            : `${key}=${encodeURIComponent(text)}; path=/; max-age=${ONE_YEAR}; samesite=lax`;
}

/* Keeps a text in the browser: saveItem('pp-view', 'list') */
export function saveItem(key, text) {
    localStorage.setItem(key, text);
    copyToCookie(key, text);
}

/* Where the start value of a component comes from, with the same getItem() as localStorage */
function useStartStorage() {
    const { cookies } = useContext(BrowserContext);
    if (isTakenOver) return localStorage;
    return { getItem: (key) => cookies[key] ?? null };
}

/* useState for something the browser keeps. read(storage) gives the value from the storage:
   const [view, setView] = useBrowserState((storage) => storage.getItem('pp-view') || 'grid'); */
export function useBrowserState(read) {
    const storage = useStartStorage();
    const [value, setValue] = useState(() => read(storage));

    // The cookie can be older than localStorage, for example after a visit in another tab
    useEffect(() => {
        const saved = read(localStorage);
        setValue((old) => (JSON.stringify(old) === JSON.stringify(saved) ? old : saved));
    }, []);

    return [value, setValue];
}

/* The time of this draw, in milliseconds, like Date.now(). The first draw uses the time of the visit,
   so the server and the browser show the same: "open now", "starts in 2 days" … */
export function useNow() {
    const { now } = useContext(BrowserContext);
    return isTakenOver ? Date.now() : now;
}
