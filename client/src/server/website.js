import { cache } from 'react';
import { cookies, headers } from 'next/headers';
import { FIRST_LANGUAGE } from '../utils/firstLanguage';
import { LANGUAGE_KEY, SAVED_KEYS } from '../utils/savedKeys';

/* Only for the server side of Next.js (the files in src/app).
   It gets the content and the signed in user from our API server (the "server" folder). */

const API_URL = (process.env.API_URL || 'http://127.0.0.1:5000').replace(/\/+$/, '');

/* The address of the real website. Google gets the links of the pages with it */
export const SITE_URL = (process.env.SITE_URL || 'https://www.projuktirpathshalabd.com').replace(/\/+$/, '');

async function askApi(path, options) {
    const response = await fetch(`${API_URL}/api${path}`, { cache: 'no-store', ...options });
    if (!response.ok) throw new Error(`GET /api${path}: ${response.status}`);
    return response.json();
}

/* GET /api/content: once for each visit, also when the page and its title both need it */
export const loadContent = cache(() => askApi('/content'));

/* The signed in visitor, or null. The browser sent its secret cookie with the visit. */
export const loadUser = cache(async () => {
    const cookie = (await headers()).get('cookie');
    const { user } = await askApi('/account', { headers: cookie ? { cookie } : {} });
    return user;
});

/* What the browser keeps for the visitor, from the cookies: { 'pp-language': 'en', … } */
export const loadSaved = cache(async () => {
    const cookieStore = await cookies();
    const saved = {};

    for (const key of SAVED_KEYS) {
        const value = cookieStore.get(key)?.value;
        if (value === undefined) continue;
        try {
            saved[key] = decodeURIComponent(value);
        } catch {
            saved[key] = value;
        }
    }
    return saved;
});

/* The language of the visitor: 'bn' or 'en' */
export async function loadLanguage() {
    return (await loadSaved())[LANGUAGE_KEY] || FIRST_LANGUAGE;
}
