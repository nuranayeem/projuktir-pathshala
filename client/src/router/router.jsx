'use client';

import { createContext, useContext, useEffect, useRef, useState } from 'react';
import NextLink from 'next/link';
import {
    redirect,
    useParams as useNextParams,
    usePathname,
    useRouter,
    useSearchParams as useNextSearchParams,
} from 'next/navigation';

/* The pages move between each other with the Next.js router. This file gives them the same small
   set of tools they had before (Link, useNavigate, useLocation …), so every page works as it did:

   - a link opens the new page at the top, /#seminar goes to that section (layout/ScrollToPlace)
   - a link can carry "state" to the next page, also after the back button or a reload
   - every visit gets a new location.key, also when the same address is opened again
   - a change of ?filters on the same page does not ask the server again */

const LocationContext = createContext(null);
const NavigateContext = createContext(null);

const STATE_KEY = 'ppState'; // our part of window.history.state
const KEY_KEY = 'ppKey';

let nextNavigation = null; // { url, state, type, key }: set just before the location changes
let isBackOrForward = false; // the back or forward button of the browser was used

function createKey() {
    return Math.random().toString(36).slice(2, 10);
}

/* '/courses?cat=web#list' gives ['/courses?cat=web', '#list'] */
function splitHash(url) {
    const index = url.indexOf('#');
    return index === -1 ? [url, ''] : [url.slice(0, index), url.slice(index)];
}

/* The same address is written the same way: '/blog?search=এসইও' and '/blog?search=%E0%A6%8F…' */
function normalize(address) {
    const url = new URL(address, 'http://localhost');
    const query = new URLSearchParams(url.search).toString();
    return url.pathname + (query ? `?${query}` : '');
}

function browserAddress() {
    return window.location.pathname + window.location.search;
}

/* The location the browser history remembers for the open page */
function readHistory(location) {
    const historyState = window.history.state || {};
    return {
        ...location,
        hash: window.location.hash,
        state: historyState[STATE_KEY] ?? null,
        key: historyState[KEY_KEY] || createKey(),
    };
}

/* Keeps the location of the open page for the whole website */
export function LocationProvider({ children }) {
    const router = useRouter();
    const pathname = usePathname();
    const searchParams = useNextSearchParams();
    const [visit, setVisit] = useState(0); // goes up when the page itself changes the location

    const query = searchParams.toString();
    const search = query ? `?${query}` : '';
    const address = pathname + search;
    const id = `${address} ${visit}`;

    // A new location only when the address changes, or when navigate() or the history says so
    const current = useRef(null);
    if (!current.current) {
        const location = { pathname, search, hash: '', state: null, key: 'default' };
        current.current = { id, location, type: 'POP' };
    } else if (current.current.id !== id) {
        const base = { pathname, search };
        let location;
        let type;

        if (nextNavigation && normalize(splitHash(nextNavigation.url)[0]) === normalize(address)) {
            const [, hash] = splitHash(nextNavigation.url);
            const key = nextNavigation.key || createKey();
            location = { ...base, hash, state: nextNavigation.state ?? null, key };
            type = nextNavigation.type;
        } else if (isBackOrForward) {
            location = readHistory(base);
            type = 'POP';
        } else {
            location = { ...base, hash: window.location.hash, state: null, key: createKey() };
            type = 'PUSH';
        }

        nextNavigation = null;
        isBackOrForward = false;
        current.current = { id, location, type };
    }

    const { location, type } = current.current;

    // The history entry remembers the key and the state, for the back button and a reload
    useEffect(() => {
        if (type === 'POP') return;
        window.history.replaceState(
            { ...window.history.state, [STATE_KEY]: location.state, [KEY_KEY]: location.key },
            ''
        );
    }, [location.key]);

    useEffect(() => {
        /* The location from the browser history: the same page, with its #section and state */
        function showHistory() {
            const historyState = window.history.state || {};
            nextNavigation = {
                url: browserAddress() + window.location.hash,
                state: historyState[STATE_KEY],
                key: historyState[KEY_KEY],
                type: 'POP',
            };
            setVisit((number) => number + 1);
        }

        // After a reload the history still has the state, and the address its #section.
        // Not when the page already goes to another one, such as /orders to /sign-in
        const historyState = window.history.state || {};
        if (!nextNavigation && (window.location.hash || historyState[STATE_KEY] != null)) showHistory();

        function handlePopState() {
            const { pathname, search } = current.current.location;

            if (normalize(browserAddress()) === normalize(pathname + search)) {
                showHistory(); // only the #section changed: Next.js keeps the page as it is
            } else {
                isBackOrForward = true; // Next.js opens the other page, see above
            }
        }

        window.addEventListener('popstate', handlePopState);
        return () => window.removeEventListener('popstate', handlePopState);
    }, []);

    /* navigate('/orders', { replace: true, state: { newOrder: 12 } }). navigate(-1) goes back. */
    function navigate(to, { replace = false, state } = {}) {
        if (typeof to === 'number') {
            window.history.go(to);
            return;
        }

        const [target, hash] = splitHash(to);
        const targetAddress = target || browserAddress(); // "#faq" stays on this page
        const url = targetAddress + hash;
        const method = replace ? 'replaceState' : 'pushState';

        nextNavigation = { url, state, type: replace ? 'REPLACE' : 'PUSH' };

        if (normalize(targetAddress) === normalize(browserAddress())) {
            // The same page again: only the #section of the address can change
            if (hash !== window.location.hash) {
                window.history[method](window.history.state, '', url);
            }
            setVisit((number) => number + 1);
        } else if (normalize(targetAddress).split('?')[0] === window.location.pathname) {
            // Only the ?filters change: the browser changes the address, the server is not asked
            window.history[method](null, '', url);
        } else {
            router[replace ? 'replace' : 'push'](url, { scroll: false });
        }
    }

    // The same values while nothing changes, so the pages do not draw again for nothing
    const locationValue = useRef({});
    if (locationValue.current.location !== location || locationValue.current.type !== type) {
        locationValue.current = { location, type };
    }

    return (
        <NavigateContext.Provider value={navigate}>
            <LocationContext.Provider value={locationValue.current}>{children}</LocationContext.Provider>
        </NavigateContext.Provider>
    );
}

/* { pathname, search, hash, state, key } of the open page */
export function useLocation() {
    return useContext(LocationContext).location;
}

/* 'PUSH' after a link, 'REPLACE' when the page was replaced, 'POP' after back or forward */
export function useNavigationType() {
    return useContext(LocationContext).type;
}

export function useNavigate() {
    return useContext(NavigateContext);
}

/* On /courses/:id it gives { id: '3' } */
export function useParams() {
    const params = useNextParams() || {};
    const decoded = {};

    for (const [name, value] of Object.entries(params)) {
        const text = Array.isArray(value) ? value.join('/') : value;
        try {
            decoded[name] = decodeURIComponent(text);
        } catch {
            decoded[name] = text;
        }
    }
    return decoded;
}

/* const [address, setAddress] = useSearchParams();
   setAddress({ category: 'web' }, { replace: true }) */
export function useSearchParams() {
    const location = useLocation();
    const navigate = useNavigate();
    const params = new URLSearchParams(location.search);

    function setParams(newParams, options) {
        const query = new URLSearchParams(newParams).toString();
        navigate(`${location.pathname}${query ? `?${query}` : ''}`, options);
    }

    return [params, setParams];
}

/* useMatch('/blog/:id') gives { params: { id } } on a post, null on every other page */
export function useMatch(pattern) {
    const { pathname } = useLocation();
    const patternParts = pattern.split('/').filter(Boolean);
    const pathParts = pathname.split('/').filter(Boolean);

    if (patternParts.length !== pathParts.length) return null;

    const params = {};
    for (let index = 0; index < patternParts.length; index += 1) {
        const part = patternParts[index];
        if (part.startsWith(':')) params[part.slice(1)] = pathParts[index];
        else if (part !== pathParts[index]) return null;
    }
    return { params, pathname };
}

/* A link to a page of this website. state goes with it (optional).
   A link to the page that is already open replaces it, like before. */
export function Link({ to, state, replace, onClick, children, ...rest }) {
    const location = useLocation();
    const navigate = useNavigate();

    function handleClick(event) {
        onClick?.(event);
        if (event.defaultPrevented) return;

        // A new tab, a new window or a download: the browser does it
        const isPlainClick =
            event.button === 0 && !event.metaKey && !event.altKey && !event.ctrlKey && !event.shiftKey;
        if (!isPlainClick || (rest.target && rest.target !== '_self')) return;

        event.preventDefault();
        const [target, hash] = splitHash(to);
        const isOpenPage =
            normalize(target || location.pathname + location.search) ===
                normalize(location.pathname + location.search) && hash === location.hash;
        navigate(to, { replace: replace ?? isOpenPage, state });
    }

    return (
        <NextLink href={to} scroll={false} onClick={handleClick} {...rest}>
            {children}
        </NextLink>
    );
}

/* Goes to another page in place of this one. With state it goes when the page is in the browser. */
export function Navigate({ to, replace = false, state }) {
    const navigate = useNavigate();
    const hasState = state !== undefined;

    useEffect(() => {
        if (hasState) navigate(to, { replace, state });
    }, []);

    if (!hasState) redirect(to);
    return null;
}
